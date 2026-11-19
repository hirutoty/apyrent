<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'rental_id',
        'no_rental',
        
        // Ringkasan Biaya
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
        
        // Pembayaran & Dokumen
        'metode_pembayaran',
        'jenis_pembayaran',
        'bukti_lunas',
        'bukti_dp',
        'bukti_pelunasan',
        'invoice',
        'kelayakan',
        'status_pembayaran',
        'status_dokumen',
        
        // Metadata
        'user_id',
        'catatan',
    ];

    protected $casts = [
        'biaya_kendaraan' => 'integer',
        'biaya_driver' => 'integer',
        'biaya_tambahan' => 'integer',
        'ppn_persen' => 'decimal:2',
        'pph_persen' => 'decimal:2',
        'ppn_nominal' => 'integer',
        'pph_nominal' => 'integer',
        'subtotal' => 'integer',
        'total_biaya' => 'integer',
        'nominal_dp' => 'integer',
        'nominal_pelunasan' => 'integer',
        'sisa_tagihan' => 'integer',
    ];

    /**
     * Relasi ke Rental
     */
    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }

    /**
     * Relasi ke User (creator)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Hitung sisa tagihan otomatis
     */
    public function hitungSisaTagihan()
    {
        $sudahBayar = ($this->nominal_dp ?? 0) + ($this->nominal_pelunasan ?? 0);
        $this->sisa_tagihan = max(0, $this->total_biaya - $sudahBayar);
        return $this->sisa_tagihan;
    }

    /**
     * Check apakah dokumen lengkap
     */
    public function checkKelengkapanDokumen()
    {
        $isMetodeLengkap = !empty($this->metode_pembayaran);
        $isJenisLengkap = !empty($this->jenis_pembayaran);
        
        $isBuktiLengkap = false;
        if ($this->jenis_pembayaran === 'lunas') {
            $isBuktiLengkap = !empty($this->bukti_lunas);
        } elseif ($this->jenis_pembayaran === 'dp') {
            $isBuktiLengkap = !empty($this->bukti_dp);
        }
        
        $isInvoiceLengkap = !empty($this->invoice);
        $isKelayakanLengkap = !empty($this->kelayakan);
        
        $isLengkap = $isMetodeLengkap && $isJenisLengkap && $isBuktiLengkap && $isInvoiceLengkap && $isKelayakanLengkap;
        
        $this->status_dokumen = $isLengkap ? 'lengkap' : 'belum_lengkap';
        return $isLengkap;
    }

    /**
     * Accessor: Format currency
     */
    public function getFormattedTotalBiayaAttribute()
    {
        return 'Rp ' . number_format($this->total_biaya, 0, ',', '.');
    }

    public function getFormattedSisaTagihanAttribute()
    {
        return 'Rp ' . number_format($this->sisa_tagihan, 0, ',', '.');
    }
}
