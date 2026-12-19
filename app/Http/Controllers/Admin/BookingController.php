<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Rental;
use App\Models\Keuangan;
use App\Models\Bukubesar;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    /**
     * Display booking detail by no_rental
     * Menampilkan semua rental dengan no_rental yang sama
     */
    public function showBooking($no_rental)
    {
        // Get all rentals with same no_rental (load penawaranItem relationship)
        // ✅ FILTER: Tidak tampilkan rental dengan status 'batal'
        $rentals = Rental::where('no_rental', $no_rental)
            ->with(['kendaraan', 'member', 'sopir', 'penawaranItem.penawaran', 'pembayaranSopir'])
            ->where('status', '!=', 'batal')
            ->with(['kendaraan', 'member', 'sopir', 'penawaranItem.penawaran'])
            ->orderBy('id', 'asc')
            ->get();

        // Check if rentals exist
        if ($rentals->isEmpty()) {
            return redirect()->route('rental.index')
                ->with('error', 'Data rental dengan nomor ' . $no_rental . ' tidak ditemukan.');
        }

        // Get first rental for common data (pelanggan, tanggal)
        $firstRental = $rentals->first();

        // Hitung total dari semua rental dengan no_rental yang sama
        // GUNAKAN total_biaya karena sudah include semua (biaya_dasar + driver + ppn - pph)
        $totalBiayaKendaraan = $rentals->sum('biaya_dasar');
        $totalBiayaDriver = $rentals->sum(function($rental) {
            $biayaSopir = 0;
            if ($rental->status_kunci === 'dengan_sopir') {
                // Hitung biaya sopir berdasarkan status_pembookingan
                if ($rental->status_pembookingan === 'include') {
                    // INCLUDE: 6 komponen (TANPA tarif_sopir)
                    $biayaSopir = ($rental->harga_zona ?? 0) + 
                                  ($rental->harga_akomodasi ?? 0) + 
                                  ($rental->biaya_bensin ?? 0) + 
                                  ($rental->biaya_toll ?? 0) + 
                                  ($rental->biaya_parkir ?? 0) + 
                                  ($rental->uang_makan ?? 0);
                } else {
                    // EXCLUDE: Hanya zona
                    $biayaSopir = ($rental->harga_zona ?? 0);
                }
            }
            return $biayaSopir;
        });

        // Get booking data if exists (untuk PPN/PPH dan dokumen) - MOVED UP
        $booking = Booking::where('no_rental', $no_rental)->first();

        // CEK APAKAH BOOKING BERASAL DARI PENAWARAN
        // Gunakan relationship penawaranItem → penawaran dari rental (sama seperti RentalController)
        $hasPenawaran = false;
        $penawaran = null;
        
        if ($rentals->isNotEmpty()) {
            // Ambil penawaran dari rental pertama (semua rental dalam 1 booking punya penawaran yang sama)
            $firstRentalPenawaran = $rentals->first()->getPenawaran();
            if ($firstRentalPenawaran) {
                $penawaran = $firstRentalPenawaran;
                $hasPenawaran = true;
                
                // Update booking dengan id_penawaran jika belum ada
                if ($booking && !$booking->id_penawaran) {
                    $booking->id_penawaran = $penawaran->id;
                    $booking->save();
                }
            }
        }

        // PPN dan PPH untuk BOOKING: Ambil dari DB jika ada, default 0
        // TIDAK ambil dari rental individual (rental punya PPN/PPH sendiri)
        $ppnPersen = $booking ? floatval($booking->ppn_persen ?? 0) : 0;
        $pphPersen = $booking ? floatval($booking->pph_persen ?? 0) : 0;

        // Hitung subtotal sebelum pajak
        $subtotal = $totalBiayaKendaraan + $totalBiayaDriver;

        // Hitung PPN dan PPH (dengan default 0, nominal juga 0)
        $ppnNominal = round($subtotal * $ppnPersen / 100);
        $afterPpn = $subtotal + $ppnNominal;
        $pphNominal = round($afterPpn * $pphPersen / 100);
        $totalBiaya = $afterPpn - $pphNominal;
        
        // UNTUK DISPLAY: Subtotal Kendaraan = sum dari semua rental->total_biaya
        $totalBiayaKendaraanDisplay = $rentals->sum('total_biaya');

        // Hitung total DP dan pelunasan
        // LOGIKA BARU: Jika ada DP di Booking, gunakan DP Booking saja (tidak tambahkan DP Rental)
        // DP Rental hanya dihitung jika TIDAK ada DP di Booking
        $totalDpRentals = $rentals->sum('nominal_dp');
        $totalDpBooking = $booking ? ($booking->nominal_dp ?? 0) : 0;
        
        // Jika ada DP Booking, JANGAN tambahkan DP Rental (karena duplikasi)
        // Jika tidak ada DP Booking, gunakan DP Rental
        $totalDp = $totalDpBooking > 0 ? $totalDpBooking : $totalDpRentals;
        
        // Pelunasan: Hitung dari nominal_pelunasan ATAU total_biaya jika lunas langsung
        $totalPelunasanRentals = $rentals->sum(function($rental) {
            // Jika rental bayar lunas langsung, hitung total_biaya sebagai pelunasan
            if ($rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas) {
                return $rental->total_biaya ?? 0;
            }
            // Jika bukan lunas langsung, hitung dari nominal_pelunasan
            return $rental->nominal_pelunasan ?? 0;
        });
        $totalPelunasanBooking = $booking ? ($booking->nominal_pelunasan ?? 0) : 0;
        
        // Jika ada Pelunasan Booking, JANGAN tambahkan Pelunasan Rental
        $totalPelunasan = $totalPelunasanBooking > 0 ? $totalPelunasanBooking : $totalPelunasanRentals;
        
        // ✅ TAMBAHAN: Cek apakah pembayaran LUNAS langsung
        $isLunasLangsung = false;
        if ($booking && $booking->jenis_pembayaran == 'lunas' && $booking->bukti_lunas) {
            $isLunasLangsung = true;
        }
        
        // ✅ TAMBAHAN: Hitung total payment dari invoice (via method di model Booking)
        $totalInvoicePayments = 0;
        $invoicePaymentBreakdown = [];
        if ($booking) {
            $invoicePaymentBreakdown = $booking->getInvoicePaymentSummary();
            // ✅ FIX: Gunakan 'total_paid' untuk pengurangan sisa tagihan (subtotal tanpa PPN/PPH)
            // tapi simpan juga grand_total untuk display di UI
            $totalInvoicePayments = collect($invoicePaymentBreakdown)->sum('total_paid');
            $totalInvoicePaymentsDisplay = collect($invoicePaymentBreakdown)->sum('grand_total_paid');
        }
        
        // ✅ PATOKAN LUNAS: Bulanan/Tahunan pakai SUBTOTAL, Harian pakai TOTAL_BIAYA
        $firstRentalTipe = $firstRental->tipe_rental ?? 'harian';
        $baseAmount = in_array($firstRentalTipe, ['bulanan', 'tahunan']) ? $subtotal : $totalBiaya;
        
        // Sisa tagihan - jika lunas langsung, sisa = 0
        if ($isLunasLangsung) {
            $sisaTagihan = 0;
        } else {
            $sisaTagihan = max(0, $baseAmount - $totalDp - $totalPelunasan - $totalInvoicePayments);
        }

        return view('admin.booking.show_booking', compact(
            'rentals',
            'no_rental',
            'firstRental',
            'totalBiayaKendaraan',
            'totalBiayaKendaraanDisplay',
            'totalBiayaDriver',
            'ppnPersen',
            'pphPersen',
            'ppnNominal',
            'pphNominal',
            'subtotal',
            'totalBiaya',
            'totalDp',
            'totalDpRentals',
            'totalDpBooking',
            'totalPelunasan',
            'totalPelunasanRentals',
            'totalPelunasanBooking',
            'isLunasLangsung',
            'totalInvoicePayments',
            'totalInvoicePaymentsDisplay',
            'invoicePaymentBreakdown',
            'sisaTagihan',
            'baseAmount',
            'booking',
            'hasPenawaran',
            'penawaran'
        ));
    }

    /**
     * Update pembayaran & dokumen booking
     */
    public function updatePembayaranDokumen(Request $request, $no_rental)
    {
        // Validasi input
        $request->validate([
            'metode_pembayaran' => 'nullable|in:tunai,transfer',
            'jenis_pembayaran' => 'nullable|in:lunas,dp',
            'nominal_dp' => 'nullable|numeric|min:0',
            'nominal_pelunasan' => 'nullable|numeric|min:0',
            'bukti_lunas' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'bukti_dp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'bukti_pelunasan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'invoice' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'kelayakan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Get or create booking record
        $booking = Booking::firstOrNew(['no_rental' => $no_rental]);

        // ❌ REMOVED: rental_id tidak dipakai lagi (relasi via no_rental)
        // Jika record baru, langsung set no_rental
        if (!$booking->exists) {
            $firstRental = Rental::where('no_rental', $no_rental)
                ->where('status', '!=', 'batal')
                ->first();
            if (!$firstRental) {
                return back()->with('error', 'Rental tidak ditemukan');
            }
            // ✅ Set no_rental untuk booking baru
            $booking->no_rental = $no_rental;
        }
        
        // **HITUNG DAN SIMPAN BREAKDOWN BIAYA KE DATABASE**
        $rentals = Rental::where('no_rental', $no_rental)
            ->where('status', '!=', 'batal')
            ->get();
        
        // 1. Biaya Kendaraan = sum biaya_dasar
        $booking->biaya_kendaraan = $rentals->sum('biaya_dasar');
        
        // 2. Biaya Driver = sum total_biaya_sopir
        $booking->biaya_driver = $rentals->sum(function($rental) {
            $biayaSopir = 0;
            if ($rental->status_kunci === 'dengan_sopir' && $rental->total_biaya_sopir) {
                if ($rental->status_pembookingan === 'include') {
                    $biayaSopir = $rental->total_biaya_sopir ?? 0;
                } else {
                    // EXCLUDE: Hanya zona masuk ke total
                    $biayaSopir = ($rental->harga_zona ?? 0);
                }
            }
            return $biayaSopir;
        });
        
        // 3. Ambil PPN dan PPH dari rental pertama
        $firstRental = $rentals->first();
        $booking->ppn_persen = floatval($firstRental->ppn ?? 0);
        $booking->pph_persen = floatval($firstRental->pph ?? 0);
        
        // 4. Hitung Subtotal sebelum pajak
        $booking->subtotal = $booking->biaya_kendaraan + $booking->biaya_driver;
        
        // 5. Hitung PPN dan PPH nominal
        $booking->ppn_nominal = round($booking->subtotal * $booking->ppn_persen / 100);
        $afterPpn = $booking->subtotal + $booking->ppn_nominal;
        $booking->pph_nominal = round($afterPpn * $booking->pph_persen / 100);
        
        // 6. Total Biaya Akhir
        $booking->total_biaya = $afterPpn - $booking->pph_nominal;
        
        // 7. Hitung Sisa Tagihan
        // ✅ PERBAIKAN: Gunakan SATU SUMBER saja (booking DP ATAU rental DP, tidak dijumlah)
        // - Jika DP diinput di booking: gunakan booking->nominal_dp (akan didistribusikan ke rentals)
        // - Jika DP diinput di rental: gunakan sum dari rentals->nominal_dp
        $dpBooking = $booking->nominal_dp ?? 0;
        $dpRentals = $rentals->sum('nominal_dp');
        
        // Gunakan DP booking jika ada, jika tidak gunakan DP rentals
        $totalDp = $dpBooking > 0 ? $dpBooking : $dpRentals;
        
        // ✅ PERBAIKAN: Pelunasan juga gunakan SATU SUMBER (sama seperti DP)
        $pelunasanBooking = $booking->nominal_pelunasan ?? 0;
        $pelunasanRentals = $rentals->sum('nominal_pelunasan');
        
        // Gunakan Pelunasan booking jika ada, jika tidak gunakan Pelunasan rentals
        $totalPelunasan = $pelunasanBooking > 0 ? $pelunasanBooking : $pelunasanRentals;
        
        $booking->sisa_tagihan = max(0, $booking->total_biaya - $totalDp - $totalPelunasan);

        // Update metode pembayaran (hanya jika belum ada)
        if (!$booking->metode_pembayaran && $request->metode_pembayaran) {
            $booking->metode_pembayaran = $request->metode_pembayaran;
        }

        // Update jenis pembayaran dan nominal DP
        if ($request->jenis_pembayaran) {
            $booking->jenis_pembayaran = $request->jenis_pembayaran;
            
            // Update nominal DP jika ada
            if ($request->nominal_dp) {
                $dpOld = $booking->nominal_dp ?? 0;
                $booking->nominal_dp = $request->nominal_dp;
                
                // ✅ AUTO-DISTRIBUTE DP jika ada perubahan atau baru pertama kali
                if ($request->nominal_dp > 0 && $request->nominal_dp != $dpOld) {
                    // Save booking dulu sebelum distribute
                    $booking->user_id = auth()->id();
                    $booking->save();
                    $booking->distributeDpToRentals();
                    $booking->refresh(); // Refresh setelah distribusi
                }
            }
        }

        // Upload files (hanya jika belum ada)
        if ($request->hasFile('bukti_lunas') && !$booking->bukti_lunas) {
            $path = $request->file('bukti_lunas')->store('uploads/booking/bukti_lunas', 'public');
            $booking->bukti_lunas = 'storage/' . $path;
            
            // Save booking dulu sebelum catat ke cashflow
            $booking->user_id = auth()->id();
            $booking->save();
            
            // **CATAT PEMBAYARAN LUNAS KE CASHFLOW**
            // Hitung total biaya dari semua rental (kecuali yang batal)
            $rentals = Rental::where('no_rental', $no_rental)
                ->where('status', '!=', 'batal')
                ->get();
            $totalBiaya = $rentals->sum('total_biaya');
            $this->catatPembayaranKeKeuangan($booking, 'lunas', $totalBiaya);
        }

        if ($request->hasFile('bukti_dp') && !$booking->bukti_dp) {
            $path = $request->file('bukti_dp')->store('uploads/booking/bukti_dp', 'public');
            $booking->bukti_dp = 'storage/' . $path;
            
            // ✅ SET nominal_dp dari request jika ada
            $dpOld = $booking->nominal_dp ?? 0;
            if ($request->nominal_dp) {
                $booking->nominal_dp = $request->nominal_dp;
            }
            
            // Save booking dulu
            $booking->user_id = auth()->id();
            $booking->save();
            
            // ✅ CATAT DP KE CASHFLOW DULU (SEBELUM distribusi, ambil dari booking.nominal_dp)
            if ($booking->nominal_dp > 0) {
                \Log::info('🟢 CATAT DP KE CASHFLOW (SEBELUM DISTRIBUSI)', [
                    'no_rental' => $booking->no_rental,
                    'nominal_dp_booking' => $booking->nominal_dp
                ]);
                $this->catatPembayaranKeKeuangan($booking, 'dp', $booking->nominal_dp);
            }
            
            // ✅ AUTO-DISTRIBUTE DP (setelah catat cashflow)
            if ($booking->nominal_dp > 0 && $booking->nominal_dp != $dpOld) {
                $booking->distributeDpToRentals();
                $booking->refresh(); // Refresh setelah distribusi (nominal_dp akan jadi 0)
            }
        }

        if ($request->hasFile('bukti_pelunasan')) {
            $path = $request->file('bukti_pelunasan')->store('uploads/booking/bukti_pelunasan', 'public');
            $booking->bukti_pelunasan = 'storage/' . $path;
            
            $pelunasanOld = $booking->nominal_pelunasan ?? 0;
            
            if ($request->nominal_pelunasan) {
                $booking->nominal_pelunasan = $request->nominal_pelunasan;
                
                // Save booking dulu
                $booking->user_id = auth()->id();
                $booking->save();
                
                // LOG DEBUG
                \Log::info('Pelunasan SEBELUM distribusi', [
                    'no_rental' => $booking->no_rental,
                    'nominal_pelunasan' => $booking->nominal_pelunasan,
                    'pelunasanOld' => $pelunasanOld,
                ]);
                
                // ✅ URUTAN PENTING: Catat Cashflow DULU sebelum distribusi
                // Karena setelah distribusi, nominal_pelunasan akan di-reset ke 0
                // Tapi sekarang pelunasan sudah didistribusi, jadi ambil SUM dari rentals
                
                // ✅ AUTO-DISTRIBUTE Pelunasan jika ada perubahan
                if ($request->nominal_pelunasan > 0 && $request->nominal_pelunasan != $pelunasanOld) {
                    \Log::info('Memanggil distributePelunasanToRentals()');
                    
                    // ✅ CATAT KE CASHFLOW DULU (SEBELUM distribusi, karena setelah distribusi nominal_pelunasan = 0)
                    $this->catatPembayaranKeKeuangan($booking, 'pelunasan', $request->nominal_pelunasan);
                    
                    $result = $booking->distributePelunasanToRentals();
                    
                    \Log::info('Hasil distribusi Pelunasan', [
                        'success' => $result,
                        'no_rental' => $booking->no_rental,
                    ]);
                    
                    $booking->refresh(); // Refresh setelah distribusi (nominal_pelunasan akan jadi 0)
                }
            }
        }

        if ($request->hasFile('invoice') && !$booking->invoice) {
            $path = $request->file('invoice')->store('uploads/booking/invoice', 'public');
            $booking->invoice = 'storage/' . $path;
        }

        if ($request->hasFile('kelayakan') && !$booking->kelayakan) {
            $path = $request->file('kelayakan')->store('uploads/booking/kelayakan', 'public');
            $booking->kelayakan = 'storage/' . $path;
        }

        // Update status pembayaran
        if ($booking->jenis_pembayaran === 'lunas' && $booking->bukti_lunas) {
            $booking->status_pembayaran = 'lunas';
        } elseif ($booking->jenis_pembayaran === 'dp' && $booking->bukti_dp) {
            if ($booking->bukti_pelunasan) {
                $booking->status_pembayaran = 'lunas';
            } else {
                $booking->status_pembayaran = 'dp';
            }
        }

        // Update status dokumen
        $allFilled = $booking->metode_pembayaran && $booking->jenis_pembayaran && 
                     ($booking->bukti_lunas || $booking->bukti_dp) && 
                     $booking->invoice && $booking->kelayakan;
        $booking->status_dokumen = $allFilled ? 'lengkap' : 'belum_lengkap';

        // Set user
        $booking->user_id = auth()->id();

        // Save
        $booking->save();
        
        // ✅ AUTO-UPDATE: Cek semua rental (kecuali batal), kalau semua lunas, set booking jadi lunas
        $rentals = \App\Models\Rental::where('no_rental', $booking->no_rental)
            ->where('status', '!=', 'batal')
            ->get();
        $allRentalsLunas = $rentals->isNotEmpty() && $rentals->every(function($rental) {
            $totalDibayar = ($rental->nominal_dp ?? 0) + ($rental->nominal_pelunasan ?? 0);
            return $totalDibayar >= $rental->total_biaya;
        });
        
        if ($allRentalsLunas && $booking->status_pembayaran !== 'lunas') {
            $booking->status_pembayaran = 'lunas';
            $booking->save();
            \Log::info('🟢 Booking status auto-updated to LUNAS', [
                'no_rental' => $booking->no_rental,
                'all_rentals_lunas' => true
            ]);
        }

        return back()->with('success', 'Data pembayaran & dokumen berhasil disimpan dan tercatat di Cashflow');
    }

    /**
     * Update pelunasan booking (form terpisah)
     * ✅ LOGIKA FINAL SEDERHANA: 
     * - Ambil nominal_pelunasan dari bookings (sudah ada di DB)
     * - Distribute otomatis ke rentals.nominal_pelunasan sesuai proporsi sisa tagihan
     * - Upload bukti pelunasan
     * - Catat ke cashflow
     */
    public function updatePelunasan(Request $request, $no_rental)
    {
        // Validasi input - hanya butuh bukti pelunasan
        $request->validate([
            'bukti_pelunasan' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Get booking record
        $booking = Booking::where('no_rental', $no_rental)->firstOrFail();

        // Validasi: harus ada DP sebelum bisa upload pelunasan
        if ($booking->jenis_pembayaran !== 'dp' || !$booking->bukti_dp) {
            return back()->with('error', 'Pelunasan hanya bisa diupload setelah DP dikonfirmasi');
        }

        // Validasi: pelunasan belum ada
        if ($booking->bukti_pelunasan) {
            return back()->with('error', 'Pelunasan sudah pernah diupload sebelumnya');
        }

        // ✅ HITUNG OTOMATIS: Nominal pelunasan = Total Sisa Tagihan dari semua rental
        // PENTING: Gunakan PPN/PPH dari BOOKING (bukan dari rental) untuk konsistensi
        $rentals = \App\Models\Rental::where('no_rental', $no_rental)
            ->where('status', '!=', 'batal')
            ->get();
        $nominalPelunasanBooking = 0;
        
        // Ambil PPN/PPH dari booking (yang baru saja diedit user)
        $ppnPct = floatval($booking->ppn_persen ?? 0);
        $pphPct = floatval($booking->pph_persen ?? 0);
        
        // ✅ FALLBACK: Jika booking.ppn_persen kosong, ambil dari rental pertama
        if ($ppnPct == 0 && $pphPct == 0 && $rentals->isNotEmpty()) {
            $firstRental = $rentals->first();
            $ppnPct = floatval($firstRental->ppn ?? 0);
            $pphPct = floatval($firstRental->pph ?? 0);
            
            \Log::info('PPN/PPH diambil dari rental (booking kosong)', [
                'ppn' => $ppnPct,
                'pph' => $pphPct,
            ]);
        }
        
        \Log::info('PPN/PPH yang digunakan', [
            'ppn_persen' => $ppnPct,
            'pph_persen' => $pphPct,
            'source' => ($booking->ppn_persen > 0 || $booking->pph_persen > 0) ? 'booking' : 'rental'
        ]);
        
        foreach ($rentals as $rental) {
            // Hitung biaya sopir untuk rental ini
            $biayaSopir = 0;
            if ($rental->status_kunci === 'dengan_sopir') {
                if ($rental->status_pembookingan === 'include') {
                    $biayaSopir = $rental->total_biaya_sopir ?? 0;
                } elseif ($rental->status_pembookingan === 'exclude') {
                    $biayaSopir = $rental->harga_zona ?? 0; // HANYA ZONA
                }
            }
            
            // Hitung subtotal rental (biaya_dasar + sopir)
            $subtotalRental = ($rental->biaya_dasar ?? 0) + $biayaSopir;
            
            // Hitung PPN & PPH dengan nilai dari BOOKING (atau rental jika booking kosong)
            $ppnNominal = round($subtotalRental * $ppnPct / 100);
            $afterPpn = $subtotalRental + $ppnNominal;
            $pphNominal = round($afterPpn * $pphPct / 100);
            
            // Total biaya final rental (dengan PPN/PPH)
            $totalBiayaFinal = $subtotalRental + $ppnNominal - $pphNominal;
            
            \Log::info("Rental #{$rental->id} calculation", [
                'biaya_dasar' => $rental->biaya_dasar,
                'biaya_sopir' => $biayaSopir,
                'subtotal' => $subtotalRental,
                'ppn_nominal' => $ppnNominal,
                'pph_nominal' => $pphNominal,
                'total_biaya_final' => $totalBiayaFinal,
                'nominal_dp' => $rental->nominal_dp ?? 0,
                'nominal_pelunasan' => $rental->nominal_pelunasan ?? 0,
            ]);
            
            // Hitung sisa tagihan rental ini
            $sisaTagihan = max(0, $totalBiayaFinal - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0));
            $nominalPelunasanBooking += $sisaTagihan;
        }
        
        \Log::info('Total pelunasan yang akan didistribusikan', [
            'nominal_pelunasan_booking' => $nominalPelunasanBooking,
            'jumlah_rental' => $rentals->count(),
        ]);
        
        if ($nominalPelunasanBooking <= 0) {
            return back()->with('error', 'Tidak ada sisa tagihan untuk dilunasi. Semua rental sudah lunas.');
        }
        
        // Set nominal pelunasan ke booking
        $booking->nominal_pelunasan = $nominalPelunasanBooking;

        // Upload bukti pelunasan
        $path = $request->file('bukti_pelunasan')->store('uploads/booking/bukti_pelunasan', 'public');
        $booking->bukti_pelunasan = 'storage/' . $path;

        // Update status pembayaran menjadi lunas
        $booking->status_pembayaran = 'lunas';

        // Update user
        $booking->user_id = auth()->id();

        // Save
        $booking->save();

        // **CATAT PELUNASAN KE CASHFLOW** (SEBELUM distribusi)
        $this->catatPembayaranKeKeuangan($booking, 'pelunasan', $nominalPelunasanBooking);
        
        // **DISTRIBUSIKAN PELUNASAN KE RENTAL-RENTAL berdasarkan sisa tagihan**
        $this->distributePelunasanToRentals($booking);

        return back()->with('success', 'Pelunasan booking berhasil didistribusikan ke rental, diupload, dan dicatat ke Cashflow. Status pembayaran: LUNAS');
    }

    /**
     * Update ringkasan biaya (PPN, PPH, DP & Pelunasan) booking
     */
    public function updateRingkasanBooking(Request $request, $no_rental)
    {
        // Validasi input - SEMUA 8 FIELD DAPAT DIEDIT
        $request->validate([
            'biaya_kendaraan' => 'nullable|numeric|min:0',
            'biaya_driver' => 'nullable|numeric|min:0',
            'subtotal' => 'nullable|numeric|min:0',
            'ppn_persen' => 'nullable|numeric|min:0|max:100',
            'pph_persen' => 'nullable|numeric|min:0|max:100',
            'nominal_dp' => 'nullable|numeric|min:0',
            'nominal_pelunasan' => 'nullable|numeric|min:0',
            'total_biaya' => 'nullable|numeric|min:0',
        ]);

        // Get or create booking record
        $booking = Booking::firstOrNew(['no_rental' => $no_rental]);

        // ❌ REMOVED: rental_id tidak dipakai lagi (relasi via no_rental)
        // Jika record baru, langsung set no_rental
        if (!$booking->exists) {
            $firstRental = Rental::where('no_rental', $no_rental)->first();
            if (!$firstRental) {
                return back()->with('error', 'Rental tidak ditemukan');
            }
            // ✅ Set no_rental untuk booking baru
            $booking->no_rental = $no_rental;
        }

        // Simpan SEMUA input dari user (user bebas edit semua field)
        // 1. Biaya Kendaraan (user input)
        $booking->biaya_kendaraan = $request->biaya_kendaraan ?? 0;
        
        // 2. Biaya Driver (user input)
        $booking->biaya_driver = $request->biaya_driver ?? 0;
        
        // 3. Subtotal (calculated on client-side, tapi tetap simpan)
        $booking->subtotal = $request->subtotal ?? 0;
        
        // 4. PPN Persen (user input)
        $ppnPersenOld = $booking->ppn_persen ?? 0;
        $ppnPersenNew = $request->ppn_persen ?? 0;
        $booking->ppn_persen = $ppnPersenNew;
        
        // 5. PPH Persen (user input)
        $pphPersenOld = $booking->pph_persen ?? 0;
        $pphPersenNew = $request->pph_persen ?? 0;
        $booking->pph_persen = $pphPersenNew;
        
        // Hitung ulang PPN & PPH nominal di server (untuk safety)
        $booking->ppn_nominal = round($booking->subtotal * $booking->ppn_persen / 100);
        $afterPpn = $booking->subtotal + $booking->ppn_nominal;
        $booking->pph_nominal = round($afterPpn * $booking->pph_persen / 100);
        
        // ✅ UPDATE PPN/PPH KE SEMUA RENTAL jika ada perubahan
        if ($ppnPersenNew != $ppnPersenOld || $pphPersenNew != $pphPersenOld) {
            $rentals = Rental::where('no_rental', $no_rental)->get();
            
            foreach ($rentals as $rental) {
                // Update PPN & PPH persen
                $rental->ppn = $ppnPersenNew;
                $rental->pph = $pphPersenNew;
                
                // Recalculate total_biaya dengan PPN/PPH baru
                $biayaSopir = 0;
                if ($rental->status_kunci === 'dengan_sopir') {
                    if ($rental->status_pembookingan === 'include') {
                        $biayaSopir = $rental->total_biaya_sopir ?? 0;
                    } elseif ($rental->status_pembookingan === 'exclude') {
                        $biayaSopir = $rental->zona_harga ?? 0;
                    }
                }
                
                $subtotalRental = ($rental->biaya_dasar ?? 0) + $biayaSopir;
                $ppnNominal = round($subtotalRental * $ppnPersenNew / 100);
                $afterPpnRental = $subtotalRental + $ppnNominal;
                $pphNominal = round($afterPpnRental * $pphPersenNew / 100);
                
                $rental->total_biaya = $subtotalRental + $ppnNominal - $pphNominal;
                $rental->save();
            }
            
            \Log::info('PPN/PPH updated to all rentals', [
                'no_rental' => $no_rental,
                'ppn_old' => $ppnPersenOld,
                'ppn_new' => $ppnPersenNew,
                'pph_old' => $pphPersenOld,
                'pph_new' => $pphPersenNew,
            ]);
        }
        
        // 6. DP Booking (user input)
        $dpBookingOld = $booking->nominal_dp ?? 0;
        $dpBookingNew = $request->nominal_dp ?? 0;
        $booking->nominal_dp = $dpBookingNew;
        
        // 7. Pelunasan Booking (user input)
        $pelunasanBookingOld = $booking->nominal_pelunasan ?? 0;
        $pelunasanBookingNew = $request->nominal_pelunasan ?? 0;
        $booking->nominal_pelunasan = $pelunasanBookingNew;
        
        // 8. Total Biaya (calculated on client-side, tapi tetap simpan)
        $booking->total_biaya = $request->total_biaya ?? 0;
        
        // Set user
        $booking->user_id = auth()->id();

        // Save booking first
        $booking->save();

        // ✅ AUTO-DISTRIBUTE DP jika ada perubahan
        if ($dpBookingNew > 0 && $dpBookingNew != $dpBookingOld) {
            $booking->distributeDpToRentals();
            $booking->refresh(); // Refresh booking setelah distribusi (nominal_dp akan jadi 0)
        }

        // ✅ AUTO-DISTRIBUTE Pelunasan jika ada perubahan
        if ($pelunasanBookingNew > 0 && $pelunasanBookingNew != $pelunasanBookingOld) {
            $booking->distributePelunasanToRentals();
            $booking->refresh(); // Refresh booking setelah distribusi (nominal_pelunasan akan jadi 0)
        }

        // Hitung Sisa Tagihan setelah distribusi
        $rentals = Rental::where('no_rental', $no_rental)->get();
        $totalDp = ($booking->nominal_dp ?? 0) + $rentals->sum('nominal_dp');
        $totalPelunasan = ($booking->nominal_pelunasan ?? 0) + $rentals->sum('nominal_pelunasan');
        $booking->sisa_tagihan = max(0, $booking->total_biaya - $totalDp - $totalPelunasan);
        $booking->save();

        return back()->with('success', 'Ringkasan biaya berhasil diupdate! DP dan Pelunasan telah didistribusikan ke rentals.');
    }

    /**
     * Update status BULK untuk semua rental dengan no_rental yang sama
     */
    public function updateStatusBulk(Request $request, $no_rental)
    {
        $request->validate([
            'status' => 'required|in:Pending,booking,aktif,selesai,batal',
        ]);

        try {
            $result = DB::transaction(function () use ($request, $no_rental) {
                // Get all rentals dengan no_rental yang sama (load penawaranItem)
                $rentals = Rental::where('no_rental', $no_rental)
                    ->with('penawaranItem.penawaran')
                    ->get();

                if ($rentals->isEmpty()) {
                    throw new \Exception('Rental dengan nomor ' . $no_rental . ' tidak ditemukan.');
                }

                $newStatus = $request->status;

                // ✅ VALIDASI KELENGKAPAN DOKUMEN SEBELUM SELESAI
                // ⚠️ BYPASS validasi jika rental dari penawaran
                if ($newStatus === 'selesai') {
                    $firstRental = $rentals->first();
                    
                    // Cek dari data booking
                    $booking = Booking::where('no_rental', $no_rental)->first();
                    
                    // Cek apakah booking dari penawaran
                    $isFromPenawaran = false;
                    if ($booking && $booking->id_penawaran) {
                        $penawaran = \App\Models\InvPenawaran::find($booking->id_penawaran);
                        $isFromPenawaran = $penawaran !== null;
                    }
                    
                    // Jika bukan dari penawaran, cek dari rental pertama
                    if (!$isFromPenawaran && $firstRental) {
                        $penawaranFromRental = $firstRental->getPenawaran();
                        $isFromPenawaran = !is_null($penawaranFromRental);
                    }
                    
                    // Hanya validasi jika BUKAN dari penawaran
                    if (!$isFromPenawaran) {
                        $errors = [];
                        $bookingDokumenLengkap = false;
                        $allRentalsDokumenLengkap = true;

                        // CEK 1: Dokumen di BOOKING level
                        if (!$booking) {
                            $errors[] = 'Data booking tidak ditemukan';
                        } else {
                            $bookingErrors = [];
                            
                            // Cek metode pembayaran & jenis pembayaran
                            if (!$booking->metode_pembayaran) {
                                $bookingErrors[] = 'Metode pembayaran belum diisi';
                            }
                            if (!$booking->jenis_pembayaran) {
                                $bookingErrors[] = 'Jenis pembayaran belum diisi';
                            }

                            // Cek bukti pembayaran sesuai jenis
                            if ($booking->jenis_pembayaran === 'lunas' && !$booking->bukti_lunas) {
                                $bookingErrors[] = 'Bukti pembayaran lunas belum diupload';
                            }
                            if ($booking->jenis_pembayaran === 'dp') {
                                if (!$booking->bukti_dp) {
                                    $bookingErrors[] = 'Bukti DP belum diupload';
                                }
                                if (!$booking->bukti_pelunasan) {
                                    $bookingErrors[] = 'Bukti pelunasan belum diupload';
                                }
                            }

                            // Cek invoice & kelayakan
                            if (!$booking->invoice) {
                                $bookingErrors[] = 'Invoice belum diupload';
                            }
                            if (!$booking->kelayakan) {
                                $bookingErrors[] = 'Surat kelayakan belum diupload';
                            }
                            
                            $bookingDokumenLengkap = count($bookingErrors) === 0;
                        }

                        // CEK 2: Dokumen di RENTAL level (per kendaraan)
                        foreach ($rentals as $r) {
                            $rentalErrors = [];
                            
                            if (!$r->metode_pembayaran) {
                                $rentalErrors[] = 'Metode pembayaran belum diisi';
                            }
                            if (!$r->jenis_pembayaran) {
                                $rentalErrors[] = 'Jenis pembayaran belum diisi';
                            }
                            
                            // Cek bukti pembayaran sesuai jenis
                            if ($r->jenis_pembayaran === 'lunas' && !$r->bukti_lunas) {
                                $rentalErrors[] = 'Bukti pembayaran lunas belum diupload';
                            }
                            if ($r->jenis_pembayaran === 'dp') {
                                if (!$r->bukti_dp) {
                                    $rentalErrors[] = 'Bukti DP belum diupload';
                                }
                                if (!$r->bukti_pelunasan) {
                                    $rentalErrors[] = 'Bukti pelunasan belum diupload';
                                }
                            }
                            
                            // Cek invoice & kelayakan - FALLBACK ke BOOKING jika rental kosong
                            $hasInvoice = !empty($r->invoice) || (!empty($booking) && !empty($booking->invoice));
                            $hasKelayakan = !empty($r->kelayakan) || (!empty($booking) && !empty($booking->kelayakan));
                            
                            if (!$hasInvoice) {
                                $rentalErrors[] = 'Invoice belum diupload';
                            }
                            if (!$hasKelayakan) {
                                $rentalErrors[] = 'Surat kelayakan belum diupload';
                            }
                            
                            // Log detail per rental untuk debug
                            \Log::info('Rental Document Check - Detail', [
                                'rental_id' => $r->id,
                                'kendaraan' => $r->kendaraan->nopol ?? 'N/A',
                                'metode_pembayaran' => $r->metode_pembayaran,
                                'jenis_pembayaran' => $r->jenis_pembayaran,
                                'bukti_dp' => $r->bukti_dp,
                                'bukti_pelunasan' => $r->bukti_pelunasan,
                                'bukti_lunas' => $r->bukti_lunas,
                                'invoice_rental' => $r->invoice,
                                'invoice_booking' => $booking->invoice ?? null,
                                'kelayakan_rental' => $r->kelayakan,
                                'kelayakan_booking' => $booking->kelayakan ?? null,
                                'hasInvoice' => $hasInvoice,
                                'hasKelayakan' => $hasKelayakan,
                                'errors' => $rentalErrors
                            ]);
                            
                            if (count($rentalErrors) > 0) {
                                $allRentalsDokumenLengkap = false;
                                break;
                            }
                        }

                        // FINAL: Dokumen dianggap lengkap jika BOOKING lengkap ATAU SEMUA RENTAL lengkap
                        if (!$bookingDokumenLengkap && !$allRentalsDokumenLengkap) {
                            // Jika keduanya tidak lengkap, baru throw error dengan detail dari BOOKING
                            $errorParts = [];
                            
                            if (!$booking) {
                                $errorParts[] = 'Data booking tidak ditemukan';
                            } else {
                                // Cek metode pembayaran & jenis pembayaran
                                if (!$booking->metode_pembayaran) {
                                    $errorParts[] = 'Metode pembayaran belum diisi';
                                }
                                if (!$booking->jenis_pembayaran) {
                                    $errorParts[] = 'Jenis pembayaran belum diisi';
                                }

                                // Cek bukti pembayaran sesuai jenis
                                if ($booking->jenis_pembayaran === 'lunas' && !$booking->bukti_lunas) {
                                    $errorParts[] = 'Bukti pembayaran lunas belum diupload';
                                }
                                if ($booking->jenis_pembayaran === 'dp') {
                                    if (!$booking->bukti_dp) {
                                        $errorParts[] = 'Bukti DP belum diupload';
                                    }
                                    if (!$booking->bukti_pelunasan) {
                                        $errorParts[] = 'Bukti pelunasan belum diupload';
                                    }
                                }

                                // Cek invoice & kelayakan
                                if (!$booking->invoice) {
                                    $errorParts[] = 'Invoice belum diupload';
                                }
                                if (!$booking->kelayakan) {
                                    $errorParts[] = 'Surat kelayakan belum diupload';
                                }
                            }
                            
                            throw new \Exception('Rental belum bisa diselesaikan. Kelengkapan dokumen: ' . implode(', ', $errorParts) . '. Silakan lengkapi dokumen di halaman detail booking ATAU lengkapi dokumen di setiap detail rental (per kendaraan).');
                        }
                        
                        // Debug: Log status checking (optional - bisa dihapus nanti)
                        \Log::info('Bulk Status Update - Document Check', [
                            'no_rental' => $no_rental,
                            'bookingDokumenLengkap' => $bookingDokumenLengkap,
                            'allRentalsDokumenLengkap' => $allRentalsDokumenLengkap,
                            'isValid' => ($bookingDokumenLengkap || $allRentalsDokumenLengkap)
                        ]);
                    }
                }

                // Loop semua rental dan update statusnya
                foreach ($rentals as $rental) {
                    $rental->status = $newStatus;
                    $rental->save();

                    // Update status kendaraan
                    $kendaraan = \App\Models\Kendaraan::find($rental->kendaraan_id);
                    if ($kendaraan) {
                        if ($newStatus === 'aktif') {
                            $kendaraan->status_kendaraan = 'disewa';
                        }
                        if (in_array($newStatus, ['selesai', 'batal'])) {
                            $kendaraan->status_kendaraan = 'tersedia';
                        }
                        $kendaraan->save();
                    }

                    // Update status_aktif sopir (sopir sedang bekerja atau tidak)
                    if ($rental->sopir_id) {
                        $sopir = \App\Models\Sopir::find($rental->sopir_id);
                        if ($sopir) {
                            // Jika status rental selesai atau batal, cek apakah sopir masih ada rental aktif/booking lain
                            if (in_array($newStatus, ['selesai', 'batal'])) {
                                $hasActiveRental = Rental::where('sopir_id', $rental->sopir_id)
                                    ->where('id', '!=', $rental->id)
                                    ->whereIn('status', ['booking', 'aktif'])
                                    ->exists();
                                
                                // Jika tidak ada rental aktif lain, ubah status_aktif ke 'free'
                                if (!$hasActiveRental) {
                                    $sopir->status_aktif = 'free';
                                    $sopir->save();
                                }
                            }
                            // Jika status booking atau aktif, set status_aktif ke 'aktif'
                            elseif (in_array($newStatus, ['booking', 'aktif'])) {
                                $sopir->status_aktif = 'aktif';
                                $sopir->save();
                            }
                        }
                    }
                }

                return [
                    'success' => true,
                    'message' => 'Status berhasil diubah untuk ' . $rentals->count() . ' kendaraan',
                    'count' => $rentals->count(),
                ];
            });

            return back()->with('success', $result['message']);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update rekening PPN untuk booking
     */
    public function updateRekeningPpn(Request $request, $no_rental)
    {
        try {
            $validated = $request->validate([
                'nama_bank_ppn' => 'nullable|string|max:255',
                'no_rekening_ppn' => 'nullable|string|max:255',
                'nama_pemilik_ppn' => 'nullable|string|max:255',
            ]);

            DB::transaction(function () use ($no_rental, $validated) {
                $updated = Rental::where('no_rental', $no_rental)
                    ->update([
                        'nama_bank_ppn' => $validated['nama_bank_ppn'],
                        'no_rekening_ppn' => $validated['no_rekening_ppn'],
                        'nama_pemilik_ppn' => $validated['nama_pemilik_ppn'],
                    ]);

                if ($updated === 0) {
                    throw new \Exception('Rental dengan nomor ' . $no_rental . ' tidak ditemukan.');
                }
            });

            return back()->with('success', 'Rekening PPN berhasil diperbarui');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Generate Invoice PDF untuk seluruh booking (multiple vehicles)
     */
    public function invoiceBookingPdf($no_rental)
    {
        // Get all rentals with same no_rental
        $rentals = Rental::where('no_rental', $no_rental)
            ->with(['kendaraan', 'member', 'sopir'])
            ->orderBy('id', 'asc')
            ->get();

        if ($rentals->isEmpty()) {
            return redirect()->route('rental.index')
                ->with('error', 'Data rental tidak ditemukan');
        }

        // ✅ PERBAIKAN: Gunakan rental PERTAMA sebagai template (sama seperti invoicePdf rental)
        $rental = $rentals->first();

        // Get setting
        $setting = Setting::first();

        // ✅ Generate PDF menggunakan template yang SAMA dengan rental invoice (invoice-pdf-v2)
        $pdf = Pdf::loadView('admin.rental.invoice-pdf-v2', [
            'rental' => $rental,
            'setting' => $setting,
        ]);

        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->stream("Invoice-Booking-{$no_rental}.pdf");
    }

    /**
     * Helper: Convert number to Indonesian words
     */
    private function terbilang($angka)
    {
        $angka = abs($angka);
        $huruf = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
        $temp = "";

        if ($angka < 12) {
            $temp = " " . $huruf[$angka];
        } elseif ($angka < 20) {
            $temp = $this->terbilang($angka - 10) . " Belas";
        } elseif ($angka < 100) {
            $temp = $this->terbilang($angka / 10) . " Puluh" . $this->terbilang($angka % 10);
        } elseif ($angka < 200) {
            $temp = " Seratus" . $this->terbilang($angka - 100);
        } elseif ($angka < 1000) {
            $temp = $this->terbilang($angka / 100) . " Ratus" . $this->terbilang($angka % 100);
        } elseif ($angka < 2000) {
            $temp = " Seribu" . $this->terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            $temp = $this->terbilang($angka / 1000) . " Ribu" . $this->terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            $temp = $this->terbilang($angka / 1000000) . " Juta" . $this->terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            $temp = $this->terbilang($angka / 1000000000) . " Milyar" . $this->terbilang(fmod($angka, 1000000000));
        } elseif ($angka < 1000000000000000) {
            $temp = $this->terbilang($angka / 1000000000000) . " Trilyun" . $this->terbilang(fmod($angka, 1000000000000));
        }

        return $temp;
    }

    /**
     * Helper: Catat pembayaran booking ke Cashflow (Keuangan & Buku Besar)
     */
    /**
     * Distribusikan pelunasan booking ke rental-rental
     */
    private function distributePelunasanToRentals($booking)
    {
        \Log::info('=== DISTRIBUSI PELUNASAN BOOKING START ===', [
            'no_rental' => $booking->no_rental,
            'nominal_pelunasan' => $booking->nominal_pelunasan,
        ]);

        // Ambil semua rental yang terkait dengan booking ini (kecuali yang batal)
        $rentals = \App\Models\Rental::where('no_rental', $booking->no_rental)
            ->where('status', '!=', 'batal')
            ->get();

        if ($rentals->isEmpty()) {
            \Log::warning('Tidak ada rental untuk booking ini', ['no_rental' => $booking->no_rental]);
            return;
        }

        // Hitung total yang harus dibayar dari semua rental (setelah dikurangi DP)
        $totalSisaTagihan = 0;
        foreach ($rentals as $rental) {
            $sisaTagihan = $rental->total_biaya - ($rental->nominal_dp ?? 0);
            $totalSisaTagihan += $sisaTagihan;
        }

        \Log::info('Total sisa tagihan semua rental', [
            'total_sisa_tagihan' => $totalSisaTagihan,
            'jumlah_rental' => $rentals->count()
        ]);

        // Jika tidak ada sisa tagihan, skip
        if ($totalSisaTagihan <= 0) {
            \Log::warning('Total sisa tagihan = 0, distribusi dibatalkan');
            return;
        }

        // Distribusikan pelunasan secara proporsional ke setiap rental
        $pelunasanBooking = $booking->nominal_pelunasan;

        foreach ($rentals as $rental) {
            $sisaTagihan = $rental->total_biaya - ($rental->nominal_dp ?? 0);
            
            // Hitung proporsi pelunasan untuk rental ini
            $proporsi = $sisaTagihan / $totalSisaTagihan;
            $nominalPelunasanRental = $pelunasanBooking * $proporsi;

            \Log::info('Distribusi pelunasan ke rental', [
                'rental_id' => $rental->id,
                'sisa_tagihan' => $sisaTagihan,
                'proporsi' => $proporsi,
                'nominal_pelunasan' => $nominalPelunasanRental
            ]);

            // Update rental dengan pelunasan
            $rental->nominal_pelunasan = $nominalPelunasanRental;
            
            // Cek apakah rental sudah lunas
            $totalDibayar = ($rental->nominal_dp ?? 0) + $nominalPelunasanRental;
            if ($totalDibayar >= $rental->total_biaya) {
                $rental->status_pembayaran = 'lunas';
            } else {
                $rental->status_pembayaran = 'partial';
            }

            $rental->save();

            \Log::info('Rental updated', [
                'rental_id' => $rental->id,
                'nominal_pelunasan' => $nominalPelunasanRental,
                'status_pembayaran' => $rental->status_pembayaran,
                'total_dibayar' => $totalDibayar,
                'total_biaya' => $rental->total_biaya
            ]);
        }

        \Log::info('=== DISTRIBUSI PELUNASAN BOOKING SUCCESS ===');
    }

    private function catatPembayaranKeKeuangan($booking, $jenis, $nominal)
    {
        // Get all rentals untuk informasi detail (kecuali yang batal)
        $rentals = \App\Models\Rental::where('no_rental', $booking->no_rental)
            ->where('status', '!=', 'batal')
            ->get();
        $jumlahKendaraan = $rentals->count();
        
        // Buat keterangan detail: Merk Kendaraan (Nopol) dengan/tanpa sopir
        $keteranganDetail = [];
        foreach ($rentals as $rental) {
            $kendaraanInfo = ($rental->kendaraan->merk ?? 'Unknown') . ' (' . ($rental->kendaraan->nopol ?? '-') . ')';
            
            // Tentukan status sopir
            $statusSopir = ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir') 
                ? 'dengan sopir' 
                : 'tanpa sopir';
            
            $keteranganDetail[] = $kendaraanInfo . ' ' . $statusSopir;
        }
        $keteranganKendaraan = implode(', ', $keteranganDetail);

        // Tentukan kode jurnal dan keterangan
        if ($jenis === 'lunas') {
            $kodeJurnal = 'PYM-BKG-' . $booking->no_rental;
            $keterangan = 'Pembayaran Lunas Booking #' . $booking->no_rental . ' (' . $jumlahKendaraan . ' kendaraan) - ' . $keteranganKendaraan;
        } elseif ($jenis === 'dp') {
            $kodeJurnal = 'DP-BKG-' . $booking->no_rental;
            $keterangan = 'DP Booking #' . $booking->no_rental . ' (' . $jumlahKendaraan . ' kendaraan) - ' . $keteranganKendaraan;
        } else { // pelunasan
            $kodeJurnal = 'PLS-BKG-' . $booking->no_rental;
            $keterangan = 'Pelunasan Booking #' . $booking->no_rental . ' (' . $jumlahKendaraan . ' kendaraan) - ' . $keteranganKendaraan;
        }

        // Cek apakah sudah pernah dicatat (hindari duplikasi)
        if (\App\Models\Keuangan::where('reference', $kodeJurnal)->exists()) {
            return; // Sudah pernah dicatat, skip
        }

        try {
            \DB::beginTransaction();

            // 1. Catat ke Keuangan (Cashflow)
            $lastSaldo = (float) \DB::table('keuangans')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            \App\Models\Keuangan::create([
                'tanggal'     => now()->toDateString(),
                'reference'   => $kodeJurnal,
                'user_id'     => auth()->id(),
                'divisi'      => 'Keuangan',
                'kategori'    => 'Pemasukan',
                'metode'      => ucfirst($booking->metode_pembayaran ?? 'Cash'),
                'keterangan'  => $keterangan,
                'pemasukan'   => $nominal,
                'pengeluaran' => 0,
                'saldo'       => $lastSaldo + $nominal,
                'sumber'      => 'auto',
            ]);

            // 2. Catat ke Buku Besar
            $saldoBBTerakhir = (float) \DB::table('bukubesars')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            \App\Models\Bukubesar::create([
                'kode_jurnal' => $kodeJurnal,
                'transaksi'   => $keterangan,
                'kategori'    => 'Pendapatan',
                'tanggal'     => now()->toDateString(),
                'debit'       => 0,
                'kredit'      => $nominal,
                'saldo'       => $saldoBBTerakhir + $nominal,
                'aktivitas'   => 'Operasi',
                'keterangan'  => 'Booking ' . strtoupper($jenis) . ' - ' . $jumlahKendaraan . ' kendaraan: ' . $keteranganKendaraan,
            ]);

            \DB::commit();
            \Log::info('Pembayaran Booking ke Cashflow Success', [
                'no_rental' => $booking->no_rental,
                'jenis' => $jenis,
                'nominal' => $nominal,
                'kode_jurnal' => $kodeJurnal
            ]);
        } catch (\Exception $e) {
            \DB::rollback();
            \Log::error('Pembayaran Booking ke Cashflow Failed', [
                'no_rental' => $booking->no_rental,
                'jenis' => $jenis,
                'error' => $e->getMessage()
            ]);
            // Tidak throw exception, biar proses simpan booking tetap jalan
        }
    }
}
