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
        // Get all rentals with same no_rental
        $rentals = Rental::where('no_rental', $no_rental)
            ->with(['kendaraan', 'member', 'sopir'])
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
                // Hitung ulang SEMUA 7 komponen biaya sopir
                $biayaSopir = ($rental->tarif_sopir ?? 0) + 
                              ($rental->harga_zona ?? 0) + 
                              ($rental->akomodasi ?? 0) + 
                              ($rental->biaya_bensin ?? 0) + 
                              ($rental->biaya_toll ?? 0) + 
                              ($rental->biaya_parkir ?? 0) + 
                              ($rental->uang_makan ?? 0);
            }
            return $biayaSopir;
        });

        // Ambil PPN dan PPH dari rental pertama (asumsi sama untuk satu no_rental)
        $ppnPersen = floatval($firstRental->ppn ?? 0);
        $pphPersen = floatval($firstRental->pph ?? 0);

        // Hitung subtotal sebelum pajak
        $subtotal = $totalBiayaKendaraan + $totalBiayaDriver;

        // Hitung PPN dan PPH
        $ppnNominal = round($subtotal * $ppnPersen / 100);
        $afterPpn = $subtotal + $ppnNominal;
        $pphNominal = round($afterPpn * $pphPersen / 100);
        $totalBiaya = $afterPpn - $pphNominal;
        
        // UNTUK DISPLAY: Subtotal Kendaraan = sum dari semua rental->total_biaya
        $totalBiayaKendaraanDisplay = $rentals->sum('total_biaya');

        // Get booking data if exists (untuk dokumen dan status) - PINDAHKAN KE ATAS
        $booking = Booking::where('no_rental', $no_rental)->first();

        // Hitung total DP dan pelunasan
        // DP dari rental individual + DP dari booking (jika ada)
        $totalDpRentals = $rentals->sum('nominal_dp');
        $totalDpBooking = $booking ? ($booking->nominal_dp ?? 0) : 0;
        $totalDp = $totalDpRentals + $totalDpBooking;
        
        $totalPelunasanRentals = $rentals->sum('nominal_pelunasan');
        $totalPelunasanBooking = $booking ? ($booking->nominal_pelunasan ?? 0) : 0;
        $totalPelunasan = $totalPelunasanRentals + $totalPelunasanBooking;
        
        $sisaTagihan = max(0, $totalBiaya - $totalDp - $totalPelunasan);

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
            'sisaTagihan',
            'booking'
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

        // Jika record baru, ambil data dari rental pertama
        if (!$booking->exists) {
            $firstRental = Rental::where('no_rental', $no_rental)->first();
            if (!$firstRental) {
                return back()->with('error', 'Rental tidak ditemukan');
            }
            $booking->rental_id = $firstRental->id;
        }
        
        // **HITUNG DAN SIMPAN BREAKDOWN BIAYA KE DATABASE**
        $rentals = Rental::where('no_rental', $no_rental)->get();
        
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
        $totalDp = ($booking->nominal_dp ?? 0) + $rentals->sum('nominal_dp');
        $totalPelunasan = ($booking->nominal_pelunasan ?? 0) + $rentals->sum('nominal_pelunasan');
        $booking->sisa_tagihan = max(0, $booking->total_biaya - $totalDp - $totalPelunasan);

        // Update metode pembayaran (hanya jika belum ada)
        if (!$booking->metode_pembayaran && $request->metode_pembayaran) {
            $booking->metode_pembayaran = $request->metode_pembayaran;
        }

        // Update jenis pembayaran (hanya jika belum ada)
        if (!$booking->jenis_pembayaran && $request->jenis_pembayaran) {
            $booking->jenis_pembayaran = $request->jenis_pembayaran;
            
            // Update nominal sesuai jenis
            if ($request->jenis_pembayaran === 'dp' && $request->nominal_dp) {
                $booking->nominal_dp = $request->nominal_dp;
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
            // Hitung total biaya dari semua rental
            $rentals = Rental::where('no_rental', $no_rental)->get();
            $totalBiaya = $rentals->sum('total_biaya');
            $this->catatPembayaranKeKeuangan($booking, 'lunas', $totalBiaya);
        }

        if ($request->hasFile('bukti_dp') && !$booking->bukti_dp) {
            $path = $request->file('bukti_dp')->store('uploads/booking/bukti_dp', 'public');
            $booking->bukti_dp = 'storage/' . $path;
            
            // Save booking dulu
            $booking->user_id = auth()->id();
            $booking->save();
            
            // **CATAT DP KE CASHFLOW**
            $this->catatPembayaranKeKeuangan($booking, 'dp', $booking->nominal_dp ?? 0);
        }

        if ($request->hasFile('bukti_pelunasan')) {
            $path = $request->file('bukti_pelunasan')->store('uploads/booking/bukti_pelunasan', 'public');
            $booking->bukti_pelunasan = 'storage/' . $path;
            if ($request->nominal_pelunasan) {
                $booking->nominal_pelunasan = $request->nominal_pelunasan;
                
                // Save booking dulu
                $booking->user_id = auth()->id();
                $booking->save();
                
                // **CATAT PELUNASAN KE CASHFLOW** (dipanggil dari form utama)
                $this->catatPembayaranKeKeuangan($booking, 'pelunasan', $request->nominal_pelunasan);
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

        return back()->with('success', 'Data pembayaran & dokumen berhasil disimpan dan tercatat di Cashflow');
    }

    /**
     * Update pelunasan booking (form terpisah)
     */
    public function updatePelunasan(Request $request, $no_rental)
    {
        // Validasi input
        $request->validate([
            'bukti_pelunasan' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'nominal_pelunasan' => 'required|numeric|min:0',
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

        // Upload bukti pelunasan
        $path = $request->file('bukti_pelunasan')->store('uploads/booking/bukti_pelunasan', 'public');
        $booking->bukti_pelunasan = 'storage/' . $path;
        $booking->nominal_pelunasan = $request->nominal_pelunasan;

        // Update status pembayaran menjadi lunas
        $booking->status_pembayaran = 'lunas';

        // Update user
        $booking->user_id = auth()->id();

        // Save
        $booking->save();

        // **CATAT PELUNASAN KE CASHFLOW**
        $this->catatPembayaranKeKeuangan($booking, 'pelunasan', $request->nominal_pelunasan);

        return back()->with('success', 'Pelunasan booking berhasil diupload dan dicatat ke Cashflow. Status pembayaran: LUNAS');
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
                // Get all rentals dengan no_rental yang sama
                $rentals = Rental::where('no_rental', $no_rental)->get();

                if ($rentals->isEmpty()) {
                    throw new \Exception('Rental dengan nomor ' . $no_rental . ' tidak ditemukan.');
                }

                $newStatus = $request->status;

                // ✅ VALIDASI KELENGKAPAN DOKUMEN SEBELUM SELESAI
                if ($newStatus === 'selesai') {
                    $firstRental = $rentals->first();
                    $errors = [];

                    // Cek dari data booking
                    $booking = Booking::where('no_rental', $no_rental)->first();
                    
                    if (!$booking) {
                        $errors[] = 'Data booking tidak ditemukan';
                    } else {
                        // Cek metode pembayaran & jenis pembayaran
                        if (!$booking->metode_pembayaran) {
                            $errors[] = 'Metode pembayaran belum diisi';
                        }
                        if (!$booking->jenis_pembayaran) {
                            $errors[] = 'Jenis pembayaran belum diisi';
                        }

                        // Cek bukti pembayaran sesuai jenis
                        if ($booking->jenis_pembayaran === 'lunas' && !$booking->bukti_lunas) {
                            $errors[] = 'Bukti pembayaran lunas belum diupload';
                        }
                        if ($booking->jenis_pembayaran === 'dp') {
                            if (!$booking->bukti_dp) {
                                $errors[] = 'Bukti DP belum diupload';
                            }
                            if (!$booking->bukti_pelunasan) {
                                $errors[] = 'Bukti pelunasan belum diupload';
                            }
                        }

                        // Cek invoice & kelayakan
                        if (!$booking->invoice) {
                            $errors[] = 'Invoice belum diupload';
                        }
                        if (!$booking->kelayakan) {
                            $errors[] = 'Surat kelayakan belum diupload';
                        }
                    }

                    if (count($errors) > 0) {
                        throw new \Exception('Rental belum bisa diselesaikan. Kelengkapan dokumen: ' . implode(', ', $errors) . '. Silakan lengkapi di halaman detail.');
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

        // Get booking data
        $booking = Booking::where('no_rental', $no_rental)->first();
        
        if (!$booking) {
            // Buat booking baru jika belum ada
            $firstRental = $rentals->first();
            $booking = new Booking();
            $booking->no_rental = $no_rental;
            $booking->rental_id = $firstRental->id;
        }

        // Get setting
        $setting = Setting::first();

        // Logo
        $logoSrc = null;
        if ($setting && $setting->logo_instansi) {
            $logoPath = public_path($setting->logo_instansi);
            if (file_exists($logoPath)) {
                $ext = pathinfo($logoPath, PATHINFO_EXTENSION);
                $logoData = base64_encode(file_get_contents($logoPath));
                $logoSrc = "data:image/{$ext};base64,{$logoData}";
            }
        }

        // Hitung total untuk terbilang
        $grandSubTotal = 0;
        foreach ($rentals as $rental) {
            $biayaDasar = (float) ($rental->biaya_dasar ?? 0);
            $totalBiayaSopir = 0;
            
            $hasDriver = $rental->nama_driver || $rental->sopir_id || ($rental->biaya_driver ?? 0) > 0;
            if ($hasDriver) {
                $totalBiayaSopir = ($rental->harga_zona ?? 0) + 
                                  ($rental->akomodasi ?? 0) + 
                                  ($rental->uang_makan ?? 0) + 
                                  ($rental->biaya_bensin ?? 0) + 
                                  ($rental->biaya_toll ?? 0) + 
                                  ($rental->biaya_parkir ?? 0);
            }
            
            $grandSubTotal += $biayaDasar + $totalBiayaSopir;
        }

        // Nominal DP
        $nominalDp = (float) ($booking->nominal_dp ?? 0);
        $grand = $grandSubTotal - $nominalDp;

        // Terbilang
        $terbilang = $this->terbilang($grand) . ' Rupiah';

        // Generate PDF
        $pdf = Pdf::loadView('admin.booking.invoice-booking-all', [
            'booking' => $booking,
            'rentals' => $rentals,
            'setting' => $setting,
            'logoSrc' => $logoSrc,
            'terbilang' => $terbilang,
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
    private function catatPembayaranKeKeuangan($booking, $jenis, $nominal)
    {
        // Get all rentals untuk informasi detail
        $rentals = \App\Models\Rental::where('no_rental', $booking->no_rental)->get();
        $jumlahKendaraan = $rentals->count();
        
        // Buat keterangan detail
        $keteranganDetail = [];
        foreach ($rentals as $rental) {
            $kendaraanInfo = ($rental->kendaraan->merk ?? 'Unknown') . ' (' . ($rental->kendaraan->nopol ?? '-') . ')';
            $statusSopir = ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir') 
                ? 'Dengan Sopir' 
                : 'Tanpa Sopir';
            $keteranganDetail[] = $kendaraanInfo . ' - ' . $statusSopir;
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
