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
}
