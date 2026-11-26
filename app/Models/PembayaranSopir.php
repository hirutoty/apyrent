<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranSopir extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_sopirs';

    protected $fillable = [
        'sopir_id',
        'rental_id',
        'nama_sopir',
        'alamat',
        'nama_bank',
        'no_rekening',
        'jumlah_bayar',
        'bukti_transfer',
        'status',
        'tanggal_pembayaran',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'date',
    ];

    /**
     * Relasi ke Sopir
     */
    public function sopir()
    {
        return $this->belongsTo(Sopir::class, 'sopir_id');
    }

    /**
     * Relasi ke Rental
     */
    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }
}
