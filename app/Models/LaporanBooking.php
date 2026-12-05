<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanBooking extends Model
{
    use HasFactory;

    protected $table = 'laporan_bookings';

    protected $fillable = [
        'rental_id',
        'kendaraan_id',
        'tanggal',
        'jumlah_laporan',
        'saldo',
        'lampiran',
        'pengeluaran',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'lampiran' => 'array',
        'saldo' => 'decimal:2',
        'pengeluaran' => 'decimal:2',
    ];

    /**
     * Relasi ke Rental
     */
    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }

    /**
     * Relasi ke Kendaraan
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }
}
