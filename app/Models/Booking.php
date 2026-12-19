<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        // 'rental_id', // ❌ REMOVED: Tidak dipakai lagi (relasi via no_rental)
        'id_penawaran',
        'no_rental',
        'biaya_kendaraan',
        'biaya_driver',
        'biaya_tambahan',
        'ppn_persen',
        'pph_persen',
        'ppn_nominal',
        'pph_nominal',
        'subtotal',
        'total_biaya',
        'nominal_dp',
        'nominal_pelunasan',
        'sisa_tagihan',
        'metode_pembayaran',
        'jenis_pembayaran',
        'bukti_lunas',
        'bukti_dp',
        'bukti_pelunasan',
        'invoice',
        'kelayakan',
        'status_pembayaran',
        'status_dokumen',
        'user_id',
        'catatan',
    ];

    protected $casts = [
        'ppn_persen' => 'decimal:2',
        'pph_persen' => 'decimal:2',
        'ppn_nominal' => 'integer',
        'pph_nominal' => 'integer',
        'biaya_kendaraan' => 'integer',
        'biaya_driver' => 'integer',
        'biaya_tambahan' => 'integer',
        'subtotal' => 'integer',
        'total_biaya' => 'integer',
        'nominal_dp' => 'integer',
        'nominal_pelunasan' => 'integer',
        'sisa_tagihan' => 'integer',
    ];

    /**
     * Relationship: Booking belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Booking has many Rentals (One-to-Many via no_rental)
     * 
     * ✅ PERUBAHAN: Dari belongsTo (1:1) ke hasMany via no_rental
     * - Satu booking bisa punya banyak rentals dengan no_rental sama
     * - Total biaya di booking = SUM dari semua rentals
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'no_rental', 'no_rental');
    }

    /**
     * BACKWARD COMPATIBILITY: Alias untuk rental() tunggal
     * Untuk code lama yang masih pakai ->rental (singular)
     * Ini akan return rental pertama dari collection
     */
    public function rental()
    {
        return $this->rentals()->first();
    }

    /*
    |--------------------------------------------------------------------------
    | AGGREGATE METHODS - Hitung Total dari Semua Rentals
    |--------------------------------------------------------------------------
    | Booking sekarang meng-aggregate data dari banyak rentals dengan no_rental sama
    | Methods ini menghitung SUM dari semua rentals untuk:
    | - subtotal (biaya murni sebelum PPN/PPH)
    | - ppn_nominal
    | - pph_nominal  
    | - total_biaya (grand total setelah PPN/PPH)
    */

    /**
     * Recalculate dan update semua field aggregate dari rentals
     * Call method ini setiap kali ada perubahan di rentals (create/update/delete)
     * 
     * @return $this
     */
    public function recalculateFromRentals()
    {
        $rentals = $this->rentals;
        
        if ($rentals->isEmpty()) {
            // Jika tidak ada rental, set semua ke 0
            $this->biaya_kendaraan = 0;
            $this->biaya_driver = 0;
            $this->biaya_tambahan = 0;
            $this->subtotal = 0;
            $this->ppn_nominal = 0;
            $this->pph_nominal = 0;
            $this->total_biaya = 0;
            $this->sisa_tagihan = 0;
            return $this;
        }

        // Aggregate biaya dari semua rentals
        $this->biaya_kendaraan = $rentals->sum('biaya_dasar');
        
        // Biaya driver (dari field lama + sopir baru)
        $this->biaya_driver = $rentals->sum(function($rental) {
            $biayaDriver = $rental->biaya_driver ?? 0;
            
            // Tambahkan biaya sopir jika dengan sopir
            if ($rental->status_kunci === 'dengan_sopir') {
                if ($rental->status_pembookingan === 'include') {
                    $biayaDriver += $rental->total_biaya_sopir ?? 0;
                } elseif ($rental->status_pembookingan === 'exclude') {
                    $biayaDriver += $rental->harga_zona ?? 0;
                }
            }
            
            return $biayaDriver;
        });
        
        $this->biaya_tambahan = $rentals->sum('biaya_tambahan_total');
        
        // Subtotal = SUM semua biaya murni (tanpa PPN/PPH)
        $this->subtotal = $rentals->sum('subtotal');
        
        // PPN & PPH: Ambil persen dari rental pertama (asumsi sama semua)
        $firstRental = $rentals->first();
        $ppnPersen = floatval($firstRental->ppn ?? 0);
        $pphPersen = floatval($firstRental->pph ?? 0);
        
        // Simpan persen untuk referensi
        $this->ppn_persen = $ppnPersen;
        $this->pph_persen = $pphPersen;
        
        // Hitung nominal PPN & PPH dari subtotal
        $this->ppn_nominal = round($this->subtotal * $ppnPersen / 100);
        $afterPpn = $this->subtotal + $this->ppn_nominal;
        $this->pph_nominal = round($afterPpn * $pphPersen / 100);
        
        // Total biaya final = Subtotal + PPN - PPH
        $this->total_biaya = $afterPpn - $this->pph_nominal;
        
        // Sisa tagihan = Total - Total Paid
        $totalDp = $rentals->sum('nominal_dp');
        $totalPelunasan = $rentals->sum('nominal_pelunasan');
        $this->sisa_tagihan = max(0, $this->total_biaya - $totalDp - $totalPelunasan);
        
        return $this;
    }

    /**
     * Get subtotal (tanpa PPN/PPH) - Sum dari semua rentals
     * 
     * @return int
     */
    public function getSubtotalAttribute()
    {
        // Jika sudah ada di database, gunakan itu
        if (isset($this->attributes['subtotal']) && $this->attributes['subtotal'] > 0) {
            return $this->attributes['subtotal'];
        }
        
        // Fallback: hitung dari rentals
        return $this->rentals->sum('subtotal');
    }

    /**
     * Get total biaya (dengan PPN/PPH) - Sum dari semua rentals
     * 
     * @return int
     */
    public function getTotalBiayaAttribute()
    {
        // Jika sudah ada di database, gunakan itu
        if (isset($this->attributes['total_biaya']) && $this->attributes['total_biaya'] > 0) {
            return $this->attributes['total_biaya'];
        }
        
        // Fallback: hitung dari rentals
        return $this->rentals->sum('total_biaya');
    }

    /**
     * Get PPN nominal - Sum dari semua rentals
     * 
     * @return int
     */
    public function getPpnNominalAttribute()
    {
        // Jika sudah ada di database, gunakan itu
        if (isset($this->attributes['ppn_nominal']) && $this->attributes['ppn_nominal'] > 0) {
            return $this->attributes['ppn_nominal'];
        }
        
        // Fallback: hitung dari subtotal × ppn_persen
        $subtotal = $this->subtotal ?? 0;
        $ppnPersen = $this->ppn_persen ?? 0;
        return round($subtotal * $ppnPersen / 100);
    }

    /**
     * Get PPH nominal - Sum dari semua rentals
     * 
     * @return int
     */
    public function getPphNominalAttribute()
    {
        // Jika sudah ada di database, gunakan itu
        if (isset($this->attributes['pph_nominal']) && $this->attributes['pph_nominal'] > 0) {
            return $this->attributes['pph_nominal'];
        }
        
        // Fallback: hitung dari (subtotal + PPN) × pph_persen
        $subtotal = $this->subtotal ?? 0;
        $ppnNominal = $this->ppn_nominal ?? 0;
        $afterPpn = $subtotal + $ppnNominal;
        $pphPersen = $this->pph_persen ?? 0;
        return round($afterPpn * $pphPersen / 100);
    }

    /*
    |--------------------------------------------------------------------------
    | END AGGREGATE METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Distribute DP Booking ke semua Rentals (dibagi sama rata)
     * Ketika DP diinput di Detail Booking, akan didistribusikan ke semua kendaraan
     * ✅ PERBAIKAN: Set nominal_dp per rental, lalu reset booking->nominal_dp = 0
     * Ini mencegah double count karena:
     * - DP Booking akan diset 0
     * - DP Rental akan berisi distribusi DP yang sudah dibagi rata
     * - Di showBooking, jika DP Booking = 0, akan gunakan sum DP Rental
     */
    public function distributeDpToRentals()
    {
        // Ambil semua rentals dalam booking yang sama
        $rentals = Rental::where('no_rental', $this->no_rental)->get();
        
        if ($rentals->isEmpty()) {
            return false; // Tidak ada rental
        }

        // Simpan DP booking sebelum direset
        $dpBookingTotal = $this->nominal_dp ?? 0;
        
        if ($dpBookingTotal <= 0) {
            return false; // Tidak ada DP untuk didistribusikan
        }

        // DP booking dibagi sama rata ke semua rentals
        $jumlahRentals = $rentals->count();
        $dpPerRental = round($dpBookingTotal / $jumlahRentals);

        foreach ($rentals as $rental) {
            // ✅ Set nominal_dp per rental
            $rental->nominal_dp = $dpPerRental;
            $rental->save();
        }

        // ✅ PENTING: Reset DP booking ke 0 agar tidak double count
        // Setelah distribusi, DP ada di rentals, bukan di booking
        $this->nominal_dp = 0;
        $this->save();

        return true;
    }

    /**
     * Distribute Pelunasan Booking ke semua Rentals (berdasarkan SISA TAGIHAN masing-masing)
     * ✅ LOGIKA BARU: Pelunasan didistribusikan sesuai sisa tagihan per rental, bukan dibagi rata
     * Ketika booking LUNAS, semua rental juga LUNAS
     * 
     * ✅ UPDATED: Hitung total_biaya dengan PPN dan PPH jika belum tersimpan di database
     * 
     * Contoh:
     * - Rental 1: Total 150k, DP 50k, Sisa 100k
     * - Rental 2: Total 100k, DP 50k, Sisa 50k
     * - Total Sisa: 150k
     * - Pelunasan Booking: 150k
     * - Maka: Rental 1 dapat 100k (lunas), Rental 2 dapat 50k (lunas)
     */
    public function distributePelunasanToRentals()
    {
        \Log::info('distributePelunasanToRentals() DIPANGGIL', [
            'booking_id' => $this->id,
            'no_rental' => $this->no_rental,
            'nominal_pelunasan' => $this->nominal_pelunasan,
        ]);
        
        // Ambil semua rentals dalam booking yang sama
        $rentals = Rental::where('no_rental', $this->no_rental)->get();
        
        if ($rentals->isEmpty()) {
            \Log::warning('distributePelunasanToRentals: Tidak ada rental ditemukan');
            return false; // Tidak ada rental
        }

        \Log::info('Jumlah rental ditemukan', ['count' => $rentals->count()]);

        // Simpan Pelunasan booking sebelum direset
        $pelunasanBookingTotal = $this->nominal_pelunasan ?? 0;
        
        if ($pelunasanBookingTotal <= 0) {
            \Log::warning('distributePelunasanToRentals: Pelunasan booking = 0');
            return false; // Tidak ada Pelunasan untuk didistribusikan
        }

        // Hitung sisa tagihan per rental dan total sisa
        // ✅ PENTING: Gunakan PPN/PPH dari BOOKING (bukan dari rental) untuk konsistensi
        $ppnPct = floatval($this->ppn_persen ?? 0);
        $pphPct = floatval($this->pph_persen ?? 0);
        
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
        
        $rentalSisaTagihan = [];
        $totalSisaTagihan = 0;
        
        foreach ($rentals as $rental) {
            // Hitung biaya sopir untuk rental ini
            $biayaSopir = 0;
            if ($rental->status_kunci === 'dengan_sopir') {
                if ($rental->status_pembookingan === 'include') {
                    $biayaSopir = $rental->total_biaya_sopir ?? 0;
                } elseif ($rental->status_pembookingan === 'exclude') {
                    $biayaSopir = $rental->zona_harga ?? 0;
                }
            }
            
            // Hitung subtotal rental (biaya_dasar + sopir)
            $subtotalRental = ($rental->biaya_dasar ?? 0) + $biayaSopir;
            
            // Hitung PPN & PPH dengan nilai dari BOOKING
            $ppnNominal = round($subtotalRental * $ppnPct / 100);
            $afterPpn = $subtotalRental + $ppnNominal;
            $pphNominal = round($afterPpn * $pphPct / 100);
            
            // Total biaya final rental (dengan PPN/PPH dari booking)
            $totalBiayaFinal = $subtotalRental + $ppnNominal - $pphNominal;
            
            // Hitung sisa tagihan
            $sisaRental = max(0, $totalBiayaFinal - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0));
            $rentalSisaTagihan[$rental->id] = $sisaRental;
            $totalSisaTagihan += $sisaRental;
            
            \Log::info("Rental #{$rental->id} detail", [
                'biaya_dasar' => $rental->biaya_dasar,
                'biaya_sopir' => $biayaSopir,
                'subtotal' => $subtotalRental,
                'ppn' => $ppnNominal,
                'pph' => $pphNominal,
                'total_biaya_final' => $totalBiayaFinal,
                'dp' => $rental->nominal_dp ?? 0,
                'pelunasan_existing' => $rental->nominal_pelunasan ?? 0,
                'sisa' => $sisaRental,
            ]);
        }

        \Log::info('Total sisa tagihan semua rental', ['total' => $totalSisaTagihan]);

        // Jika tidak ada sisa tagihan, tidak perlu distribusi
        if ($totalSisaTagihan == 0) {
            \Log::warning('distributePelunasanToRentals: Total sisa tagihan = 0');
            return false;
        }

        // Distribusikan pelunasan sesuai proporsi sisa tagihan
        foreach ($rentals as $rental) {
            $sisaRental = $rentalSisaTagihan[$rental->id];
            
            if ($sisaRental > 0) {
                // Hitung proporsi sisa rental terhadap total sisa
                $proporsi = $sisaRental / $totalSisaTagihan;
                
                // Alokasi pelunasan berdasarkan proporsi
                $pelunasanUntukRental = round($pelunasanBookingTotal * $proporsi);
                
                // Pastikan tidak melebihi sisa tagihan rental
                $pelunasanUntukRental = min($pelunasanUntukRental, $sisaRental);
                
                \Log::info("Rental #{$rental->id} mendapat pelunasan", [
                    'proporsi' => $proporsi,
                    'nominal' => $pelunasanUntukRental,
                ]);
                
                // ✅ PERBAIKAN: Hitung bagian sopir dari pelunasan ini
                if ($rental->status_kunci === 'dengan_sopir' && $rental->sopir_id) {
                    // Hitung total biaya sopir untuk rental ini
                    $totalBiayaSopir = 0;
                    if ($rental->status_pembookingan === 'include') {
                        $totalBiayaSopir = $rental->total_biaya_sopir ?? 0;
                    } elseif ($rental->status_pembookingan === 'exclude') {
                        $totalBiayaSopir = $rental->harga_zona ?? 0;
                    }
                    
                    // Hitung total biaya rental (biaya_dasar + biaya_sopir)
                    $biayaDasar = $rental->biaya_dasar ?? 0;
                    $totalBiayaRental = $biayaDasar + $totalBiayaSopir;
                    
                    // Hitung proporsi biaya sopir dari total biaya rental
                    if ($totalBiayaRental > 0 && $totalBiayaSopir > 0) {
                        $proporsiSopir = $totalBiayaSopir / $totalBiayaRental;
                        
                        // Hitung nominal untuk sopir dari pelunasan ini
                        $pelunasanUntukSopir = round($pelunasanUntukRental * $proporsiSopir);
                        
                        \Log::info("✅ Rental #{$rental->id} - BAGIAN SOPIR dari Pelunasan", [
                            'sopir_id' => $rental->sopir_id,
                            'nama_sopir' => $rental->sopir->nama ?? 'Unknown',
                            'total_biaya_sopir' => $totalBiayaSopir,
                            'total_biaya_rental' => $totalBiayaRental,
                            'proporsi_sopir' => number_format($proporsiSopir * 100, 2) . '%',
                            'pelunasan_total_rental' => $pelunasanUntukRental,
                            'pelunasan_untuk_sopir' => $pelunasanUntukSopir,
                            'catatan' => 'Nominal Rp ' . number_format($pelunasanUntukSopir, 0, ',', '.') . ' harus dibayarkan ke sopir ' . ($rental->sopir->nama ?? 'Unknown'),
                        ]);
                    }
                }
                
                // Update nominal_pelunasan rental (tambahkan ke pelunasan existing jika ada)
                $rental->nominal_pelunasan = ($rental->nominal_pelunasan ?? 0) + $pelunasanUntukRental;
                $rental->save();
            }
        }

        // ✅ PENTING: Reset Pelunasan booking ke 0
        $this->nominal_pelunasan = 0;
        $this->save();
        
        \Log::info('distributePelunasanToRentals: Distribusi SELESAI');

        return true;
    }

    /**
     * Get all invoices yang terkait dengan booking ini
     * @return \Illuminate\Support\Collection
     */
    public function getInvoices()
    {
        return Invoice::where('no_rental', $this->no_rental)
            ->with(['payments' => function($q) {
                $q->whereIn('status', ['Verified', 'Paid']);
            }, 'kendaraans'])
            ->get();
    }

    /**
     * Get payment summary untuk ringkasan biaya
     * Vehicle count diambil dari qty periode PERTAMA di invoice_remaks
     * Format: [
     *   ['invoice_no' => 'INV-001', 'total_paid' => 60000, 'vehicle_count' => 3],
     *   ...
     * ]
     * @return array
     */
    public function getInvoicePaymentSummary()
    {
        $invoices = $this->getInvoices();
        $summary = [];

        foreach ($invoices as $invoice) {
            // Hitung total payment yang verified ATAU paid
            // ⚠️ PENTING: Reload payments tanpa filter cache
            $invoice->load(['payments' => function($q) {
                $q->whereIn('status', ['Verified', 'Paid']);
            }]);
            
            $totalPaymentGrandTotal = $invoice->payments->whereIn('status', ['Verified', 'Paid'])->sum('amount');
            
            \Log::info('Invoice Payment Debug', [
                'invoice_no' => $invoice->invoice_no,
                'payments_count' => $invoice->payments->count(),
                'payments' => $invoice->payments->map(function($p) {
                    return ['id' => $p->id, 'amount' => $p->amount, 'status' => $p->status];
                })->toArray(),
                'total' => $totalPaymentGrandTotal
            ]);
            
            // Hanya tampilkan invoice yang ada paymentnya
            if ($totalPaymentGrandTotal > 0) {
                // ✅ PERBAIKAN: Hitung subtotal (tanpa PPN/PPH) untuk dikurangi dari Rental
                // Jika invoice punya PPN 11%, maka:
                // - Customer bayar: Rp 111.000 (grand total)
                // - Yang dikurangi dari Rental: Rp 100.000 (subtotal)
                // - Yang masuk cashflow: Rp 111.000 (grand total)
                
                $subtotalForRental = $invoice->getSubtotalForRental();
                
                // Hitung proporsi payment terhadap grand total invoice
                $grandTotal = $invoice->computeTotal();
                $paymentPercentage = $grandTotal > 0 ? ($totalPaymentGrandTotal / $grandTotal) : 0;
                
                // Apply proporsi yang sama ke subtotal
                $subtotalPaidForRental = round($subtotalForRental * $paymentPercentage);
                
                // ✅ PERBAIKAN: Hitung vehicle count dari SEMUA periode yang terbayar (bukan hanya periode pertama)
                // Jika user bayar 2 periode sekaligus, hitung total qty dari semua periode
                $totalVehicleCount = 0;
                
                // Ambil semua periode dari invoice ini
                $periodes = $invoice->periodes()->orderBy('start_date')->get();
                
                foreach ($periodes as $periode) {
                    // Hitung qty dari remaks untuk periode ini
                    $periodeQty = \DB::table('invoice_remaks')
                        ->where('invoice_id', $invoice->id)
                        ->where('periode_id', $periode->id)
                        ->sum('qty');
                    
                    $totalVehicleCount += $periodeQty;
                }
                
                // Fallback ke total kendaraan di invoice jika tidak ada remaks
                if ($totalVehicleCount == 0) {
                    $totalVehicleCount = $invoice->kendaraans->count();
                }
                
                $summary[] = [
                    'invoice_no' => $invoice->invoice_no ?? 'N/A',
                    'total_paid' => $subtotalPaidForRental, // ✅ Subtotal untuk Rental (tanpa PPN/PPH)
                    'grand_total_paid' => $totalPaymentGrandTotal, // Grand total untuk display/cashflow
                    'vehicle_count' => $totalVehicleCount, // ✅ Total dari SEMUA periode yang terbayar
                    'periode_count' => $periodes->count(), // Jumlah periode
                    'invoice' => $invoice,
                ];
            }
        }

        return $summary;
    }

    /**
     * Calculate sisa tagihan untuk booking (semua kendaraan)
     * @return int
     */
    public function calculateSisaTagihan()
    {
        $totalBiaya = $this->total_biaya ?? 0;
        $totalPaid = $this->getTotalPaidFromInvoices();
        return max(0, $totalBiaya - $totalPaid);
    }

    /**
     * Get total paid from all invoices
     * @return int
     */
    public function getTotalPaidFromInvoices()
    {
        $invoices = $this->getInvoices();
        $total = 0;

        foreach ($invoices as $invoice) {
            $total += $invoice->payments->whereIn('status', ['Verified', 'Paid'])->sum('amount');
        }

        return $total;
    }

    /**
     * Get payment status: 'unpaid', 'partial', 'paid'
     * Compare with SUBTOTAL (without PPN/PPH) for payments from invoice (via Keuangan)
     * @return string
     */
    public function getPaymentStatus()
    {
        $subtotal = $this->subtotal ?? 0;
        $totalPaid = $this->getTotalPaidFromInvoices();

        if ($totalPaid == 0) {
            return 'unpaid';
        } elseif ($totalPaid >= $subtotal) {
            return 'paid';
        } else {
            return 'partial';
        }
    }

    /**
     * Get payment status untuk pembayaran langsung (di Detail Booking/Rental)
     * Compare with TOTAL_BIAYA (with PPN/PPH) for direct payments
     * @return string
     */
    public function getDirectPaymentStatus()
    {
        // Hitung total bayar langsung (DP + Pelunasan dari Detail Booking/Rental)
        $dpBooking = $this->nominal_dp ?? 0;
        $pelunasanBooking = $this->nominal_pelunasan ?? 0;
        
        // Total DP dari rentals
        $rentals = Rental::where('no_rental', $this->no_rental)->get();
        $totalDpRentals = $rentals->sum('nominal_dp');
        $totalPelunasanRentals = $rentals->sum('nominal_pelunasan');
        
        $totalPaidDirect = $dpBooking + $pelunasanBooking + $totalDpRentals + $totalPelunasanRentals;
        $totalBiaya = $this->total_biaya ?? 0;

        if ($totalPaidDirect == 0) {
            return 'unpaid';
        } elseif ($totalPaidDirect >= $totalBiaya) {
            return 'paid';
        } else {
            return 'partial';
        }
    }
}
