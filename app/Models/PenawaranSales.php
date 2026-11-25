<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenawaranSales extends Model
{
    use HasFactory;
    protected $table = 'penawarans';
    protected $fillable = [
        'no_rental', // Link to rental/booking
        'no_quotation',
        'tanggal',
        'pelanggan',
        'produk_jasa',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'status',
        'valid_sampai',
        'catatan',
    ];
}
