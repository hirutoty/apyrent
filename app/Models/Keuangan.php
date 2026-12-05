<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    use HasFactory;

    protected $table = 'keuangans'; // ✅ FIX: Nama tabel sebenarnya di database adalah 'keuangans'

    protected $fillable = [
        'tanggal',
        'reference',
        'user_id',
        'divisi',
        'kategori',
        'metode',
        'keterangan',
        'pemasukan',
        'pengeluaran',
        'saldo',
        'sumber',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'pemasukan' => 'decimal:2',
        'pengeluaran' => 'decimal:2',
    ];

    /**
     * Relationship: Keuangan belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
