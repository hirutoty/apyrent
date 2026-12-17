<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AsuransiKendaraan extends Model
{
    use HasFactory;

    protected $table = 'asuransi_kendaraan';

    protected $fillable = [
        'purchase_order_id',
        'kendaraan_id',
        'asuransi_id',
        'jenis_asuransi_id',
        'status_aktif',
        'tgl_mulai',
        'tgl_berakhir',
        'durasi_bulan',
        'biaya',
        'bukti_bayar',
        'tanggal_bayar',
        'tanggal_buat',
        'pembayaran_id',
        'persetujuan',
        'tanggal_approval',
        'nama_rekening',
        'nama_bank',
        'no_rekening',
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_berakhir' => 'date',
        'tanggal_bayar' => 'date',
        'tanggal_buat' => 'date',
        'biaya' => 'decimal:2',
        'tanggal_approval' => 'datetime',  // ← Cast sebagai datetime
    ];

    /**
     * Relasi ke kendaraan
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class)->withTrashed();
    }

    /**
     * Relasi ke asuransi
     */
    public function asuransi()
    {
        return $this->belongsTo(Asuransi::class);
    }

    public function jenisAsuransi()
    {
        return $this->belongsTo(JenisAsuransi::class, 'jenis_asuransi_id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'relation_id')
            ->where('relation_type', 'asuransi');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(\App\Models\PurchaseOrder::class, 'purchase_order_id');
    }

    public function pembayaran()
    {
        return $this->belongsTo(\App\Models\Pembayaran::class, 'pembayaran_id');
    }
}
