<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatasZona extends Model
{
    use HasFactory;

    protected $table = 'batas_zonas';

    protected $fillable = [
        'rental_id',
        'batas_zona',
        'harga',
        'bukti',
    ];

    /**
     * Relasi ke Rental
     */
    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }
}
