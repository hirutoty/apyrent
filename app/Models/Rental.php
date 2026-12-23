<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pelanggan;

class Rental extends Model
{
    use HasFactory;

    protected $table = 'rentals';

    protected $fillable = [
        'no_rental',
        'user_id',
        'kendaraan_id',
        'pelanggan_id',

        'tanggal_mulai',
        'tanggal_selesai',
        'tujuan',
        'tujuan_perjalanan',
        'alamat_pengantaran',
        'alamat_penjemputan',

        'durasi_bulan',
        'durasi_jam',
        'durasi_hari',
        'durasi_tahun',

        // ✅ ADDED: Tipe rental & biaya per kendaraan
        'tipe_rental', // 'harian', 'bulanan', 'tahunan'
        'biaya_perkendaraan', // Rate per periode (editable)

        'biaya_dasar',
        'biaya_tambahan_total',
        'subtotal', // Subtotal = biaya murni sebelum PPN & PPH
        'total_biaya',
        
        // PPN dan PPH (dalam persentase)
        'ppn',
        'pph',
        
        // Rekening PPN
        'nama_bank_ppn',
        'no_rekening_ppn',
        'nama_pemilik_ppn',

        'metode_pembayaran',
        'jenis_pembayaran',

        'nominal_dp',

        'nama_driver',
        'kontak_driver',
        'biaya_driver',

        'bukti_lunas',
        'bukti_dp',
        'bukti_pelunasan',
        'nominal_pelunasan',

        'kelayakan',
        'invoice',

        'status_pembayaran',
        'status',
        
        // New fields for sopir feature
        'status_kunci',
        'sopir_id',
        'status_sopir',
        'status_pembookingan',
        'biaya_sopir_aktif',
        'zona',
        'harga_zona',
        'biaya_bensin',
        'biaya_toll',
        'biaya_parkir',
        'uang_makan',
        'total_biaya_sopir',
        'tarif_sopir',
        'lampiran_sopir',
        'tf_sopir',
        'bukti_tf_sopir',
        'harga_akomodasi',
    ];

    /*
    | CASTS
    */
    protected $casts = [
        // ✅ Decimal types
        'biaya_perkendaraan' => 'decimal:2',
        'biaya_dasar' => 'decimal:2',
        'total_biaya' => 'decimal:2',
        'subtotal' => 'decimal:2',
        
        // ✅ Date types
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        
        // ✅ Array/JSON types
        'lampiran' => 'array',
        'lampiran_sopir' => 'array',
        
        // ✅ String types
        'tujuan_perjalanan' => 'string',
    ];

    /*
    | RELASI
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class)->withTrashed();
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function biayaTambahans()
    {
        return $this->belongsToMany(BiayaTambahan::class, 'rental_biaya_tambahan')
            ->withPivot('jumlah', 'subtotal');
    }


    /*
    | HITUNG TOTAL
    */

    public function hitungTotal()
    {
        $k = $this->kendaraan;

        $dasar = ($this->durasi_hari * $k->harga_sewa_per_hari)
            + ($this->durasi_jam * $k->harga_sewa_per_bulan);

        $tambahan = $this->biayaTambahans->sum('pivot.subtotal');

        return [
            'biaya_dasar' => $dasar,
            'biaya_tambahan_total' => $tambahan,
            'total' => $dasar + $tambahan
        ];
    }

    public function deposit()
    {
        return $this->hasOne(DepositCustomer::class);
    }

    public function dendas()
    {
        return $this->hasMany(DendaRental::class);
    }

    /**
     * Relasi ke Sopir
     */
    public function sopir()
    {
        return $this->belongsTo(Sopir::class, 'sopir_id');
    }

    /**
     * Relasi ke Batas Zona (one to many)
     */
    public function batasZonas()
    {
        return $this->hasMany(BatasZona::class, 'rental_id');
    }

    /**
     * Relasi ke Pembayaran Sopir
     */
    public function pembayaranSopir()
    {
        return $this->hasOne(PembayaranSopir::class, 'rental_id');
    }

    /**
     * Relasi ke Booking (Many-to-One via no_rental)
     * 
     * ✅ PERUBAHAN: Dari hasOne (1:1) ke belongsTo via no_rental
     * - Multiple rentals bisa punya booking yang sama
     * - Grouping berdasarkan no_rental (bukan rental_id)
     * - Booking akan meng-aggregate total dari semua rentals dengan no_rental sama
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'no_rental', 'no_rental');
    }

    /**
     * Relasi ke InvPenawaranItem (untuk cek apakah rental ini dari penawaran)
     */
    public function penawaranItem()
    {
        return $this->hasOne(InvPenawaranItem::class, 'rental_id');
    }

    /**
     * Helper method: Cek apakah rental ini berasal dari penawaran
     */
    public function hasPenawaran()
    {
        return $this->penawaranItem()->exists();
    }

    /**
     * Helper method: Ambil data penawaran terkait
     */
    public function getPenawaran()
    {
        return $this->penawaranItem ? $this->penawaranItem->penawaran : null;
    }

    /**
     * Calculate subtotal (biaya murni sebelum PPN & PPH)
     * Subtotal = biaya_dasar + biaya_tambahan_total
     */
    public function calculateSubtotal()
    {
        return ($this->biaya_dasar ?? 0) + ($this->biaya_tambahan_total ?? 0);
    }

    /**
     * Calculate total_biaya dengan PPN & PPH
     * Total = Subtotal + PPN - PPH
     */
    public function calculateTotalBiaya()
    {
        $subtotal = $this->calculateSubtotal();
        $ppnPersen = floatval($this->ppn ?? 0);
        $pphPersen = floatval($this->pph ?? 0);
        
        // PPN ditambahkan ke subtotal
        $ppnNominal = round($subtotal * $ppnPersen / 100);
        $afterPpn = $subtotal + $ppnNominal;
        
        // PPH dikurangkan dari (subtotal + PPN)
        $pphNominal = round($afterPpn * $pphPersen / 100);
        
        return $afterPpn - $pphNominal;
    }

    /**
     * Auto-calculate dan update subtotal + total_biaya
     * Call method ini setiap kali biaya_dasar, biaya_tambahan, PPN, atau PPH berubah
     */
    public function recalculateBiaya()
    {
        $this->subtotal = $this->calculateSubtotal();
        $this->total_biaya = $this->calculateTotalBiaya();
        return $this;
    }

    /**
     * Sync DP Rental ke Booking
     * Ketika DP diinput di Detail Rental, kurangi total_biaya Booking
     * Logic: Booking total_biaya = (Booking subtotal - Total DP dari semua rentals) + PPN - PPH
     */
    public function syncDpToBooking()
    {
        // Cari booking berdasarkan no_rental
        $booking = Booking::where('no_rental', $this->no_rental)->first();
        
        if (!$booking) {
            return false; // Booking tidak ditemukan
        }

        // Ambil semua rentals dalam booking yang sama
        $allRentals = self::where('no_rental', $this->no_rental)->get();
        
        // Total DP dari semua rentals (hanya subtotal/biaya murni, bukan dengan PPN/PPH)
        $totalDpRentals = $allRentals->sum(function($rental) {
            return $rental->nominal_dp ?? 0;
        });

        // Recalculate booking total_biaya
        // 1. Subtotal (biaya murni)
        $subtotal = $booking->subtotal ?? $booking->total_biaya;
        
        // 2. Kurangi total DP dari subtotal
        $subtotalAfterDp = $subtotal - $totalDpRentals;
        
        // 3. Tambahkan PPN
        $ppnPersen = floatval($booking->ppn_persen ?? 0);
        $ppnNominal = round($subtotalAfterDp * $ppnPersen / 100);
        $afterPpn = $subtotalAfterDp + $ppnNominal;
        
        // 4. Kurangi PPH
        $pphPersen = floatval($booking->pph_persen ?? 0);
        $pphNominal = round($afterPpn * $pphPersen / 100);
        
        // 5. Total akhir
        $booking->total_biaya = $afterPpn - $pphNominal;
        $booking->save();

        return true;
    }

    /**
     * Get all invoices yang terkait dengan rental ini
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
     * Get payment summary untuk 1 rental (1 kendaraan)
     * Format: [
     *   ['invoice_no' => 'INV-001', 'total_paid' => 60000, 'per_vehicle' => 20000, 'vehicle_count' => 3],
     *   ...
     * ]
     * @return array
     */
    /**
     * Get payment summary untuk ringkasan biaya RENTAL INI SAJA
     * Hanya tampilkan invoice yang ada kendaraan rental ini
     * Dan limit sesuai durasi (durasi_bulan atau durasi_tahun)
     * Tampilkan biaya_perkendaraan dari rental ini (bukan dibagi rata)
     * Vehicle count dihitung dari remaks qty periode PERTAMA dari setiap invoice
     * Format: [
     *   ['invoice_no' => 'INV-001', 'total_paid' => 30000, 'vehicle_count' => 2, 'vehicle_name' => 'Wuling'],
     *   ...
     * ]
     * @return array
     */
    public function getInvoicePaymentSummary()
    {
        $invoices = $this->getInvoices();
        $summary = [];
        
        // Tentukan limit invoice berdasarkan durasi
        $durasiLimit = 0;
        if ($this->durasi_tahun > 0) {
            $durasiLimit = $this->durasi_tahun * 12; // Tahun ke bulan
        } elseif ($this->durasi_bulan > 0) {
            $durasiLimit = $this->durasi_bulan;
        }
        
        // Jika tidak ada durasi (harian), tidak tampilkan invoice
        if ($durasiLimit == 0) {
            return [];
        }
        
        $count = 0;
        foreach ($invoices as $invoice) {
            // Check apakah invoice ini ada kendaraan rental ini
            $hasThisVehicle = $invoice->kendaraans->contains('id', $this->kendaraan_id);
            
            if (!$hasThisVehicle) {
                continue; // Skip invoice yang tidak ada kendaraan rental ini
            }
            
            // Check limit durasi
            if ($count >= $durasiLimit) {
                break; // Sudah cukup sesuai durasi
            }
            
            // ⚠️ PENTING: Reload payments tanpa filter cache
            $invoice->load(['payments' => function($q) {
                $q->whereIn('status', ['Verified', 'Paid']);
            }]);
            
            $totalPaid = $invoice->payments->whereIn('status', ['Verified', 'Paid'])->sum('amount');
            
            \Log::info('Rental Invoice Payment Debug', [
                'rental_id' => $this->id,
                'invoice_no' => $invoice->invoice_no,
                'payments_count' => $invoice->payments->count(),
                'total_paid' => $totalPaid,
            ]);
            
            if ($totalPaid > 0) {
                // Hitung berapa periode yang ada di invoice ini (untuk semua kendaraan)
                $periodeCount = $invoice->periodes()->count();
                
                // Fallback ke 1 periode jika tidak ada periodes
                if ($periodeCount == 0) {
                    $periodeCount = 1;
                }
                
                // Ambil periode PERTAMA dari invoice ini (periode awal)
                $firstPeriode = $invoice->periodes()->orderBy('start_date')->first();
                
                $vehicleCount = 0;
                if ($firstPeriode) {
                    // Hitung total qty dari remaks untuk periode pertama ini
                    $vehicleCount = \DB::table('invoice_remaks')
                        ->where('invoice_id', $invoice->id)
                        ->where('periode_id', $firstPeriode->id)
                        ->sum('qty');
                }
                
                // Fallback ke total kendaraan di invoice jika tidak ada remaks
                if ($vehicleCount == 0) {
                    $vehicleCount = $invoice->kendaraans->count();
                }
                
                // ✅ FIX: Payment untuk kendaraan ini = biaya_perkendaraan × jumlah periode
                // Hitung subtotal (untuk pengurangan sisa tagihan) dan grand total (untuk display)
                $subtotalForThisVehicle = ($this->biaya_perkendaraan ?? 0) * $periodeCount;
                
                \Log::info('Rental Payment Calculation', [
                    'rental_id' => $this->id,
                    'invoice_no' => $invoice->invoice_no,
                    'biaya_perkendaraan' => $this->biaya_perkendaraan,
                    'periode_count' => $periodeCount,
                    'subtotal_for_vehicle' => $subtotalForThisVehicle,
                    'vehicle_count' => $vehicleCount,
                ]);
                
                // Hitung proporsi PPN/PPH untuk kendaraan ini berdasarkan invoice
                $invoiceSubtotal = $invoice->getSubtotalForRental();
                $invoiceGrandTotal = $invoice->computeTotal();
                
                // Grand total = subtotal + proporsi PPN (tapi PPH tidak dikurangi di sini)
                $ppnPercentage = $invoiceGrandTotal > 0 && $invoiceSubtotal > 0 
                    ? ($invoiceGrandTotal / $invoiceSubtotal) 
                    : 1;
                
                $grandTotalForThisVehicle = round($subtotalForThisVehicle * $ppnPercentage);
                
                $summary[] = [
                    'invoice_no' => $invoice->invoice_no ?? 'N/A',
                    'total_paid' => $subtotalForThisVehicle, // ✅ Subtotal untuk pengurangan sisa tagihan
                    'grand_total_paid' => $grandTotalForThisVehicle, // ✅ Grand total untuk display
                    'per_vehicle_display' => $grandTotalForThisVehicle, // ✅ Per vehicle untuk display
                    'grand_total_invoice' => $totalPaid, // Total payment invoice (untuk info)
                    'vehicle_count' => $vehicleCount, // Jumlah kendaraan dari remaks qty periode pertama
                    'vehicle_name' => $this->kendaraan->merk ?? 'N/A',
                    'invoice' => $invoice,
                ];
                
                $count++;
            }
        }

        return $summary;
    }

    /**
     * Calculate sisa tagihan untuk rental ini saja (1 kendaraan)
     * @return int
     */
    public function calculateSisaTagihan()
    {
        $totalBiaya = $this->total_biaya ?? 0;
        $totalPaid = $this->getTotalPaidForThisRental();
        return max(0, $totalBiaya - $totalPaid);
    }

    /**
     * Get total paid untuk rental ini saja (dibagi rata per kendaraan)
     * @return int
     */
    public function getTotalPaidForThisRental()
    {
        $invoices = $this->getInvoices();
        $total = 0;

        foreach ($invoices as $invoice) {
            $totalPaid = $invoice->payments->whereIn('status', ['Verified', 'Paid'])->sum('amount');
            $vehicleCount = $invoice->kendaraans->count();
            
            if ($vehicleCount > 0) {
                $total += round($totalPaid / $vehicleCount);
            }
        }

        return $total;
    }

    /**
     * Get payment status untuk rental ini: 'unpaid', 'partial', 'paid'
     * Compare with SUBTOTAL (without PPN/PPH) for payments from invoice (via Keuangan)
     * @return string
     */
    public function getPaymentStatus()
    {
        $subtotal = $this->subtotal ?? 0;
        $totalPaid = $this->getTotalPaidForThisRental();

        if ($totalPaid == 0) {
            return 'unpaid';
        } elseif ($totalPaid >= $subtotal) {
            return 'paid';
        } else {
            return 'partial';
        }
    }

    /**
     * Get payment status untuk pembayaran langsung (di Detail Rental)
     * Compare with TOTAL_BIAYA (with PPN/PPH) for direct payments
     * @return string
     */
    public function getDirectPaymentStatus()
    {
        // Total bayar langsung: DP + Pelunasan dari Detail Rental
        $dpRental = $this->nominal_dp ?? 0;
        $pelunasanRental = $this->nominal_pelunasan ?? 0;
        $totalPaidDirect = $dpRental + $pelunasanRental;
        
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
