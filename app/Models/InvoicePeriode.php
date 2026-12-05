<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoicePeriode extends Model
{
    use HasFactory;

    protected $table = 'invoice_periodes';

    protected $fillable = [
        'invoice_id',
        'periode_name',   // ✅ Sesuai database
        'start_date',     // ✅ Sesuai database
        'end_date',       // ✅ Sesuai database
        'status',         // ✅ Sesuai database
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function remaks()
    {
        return $this->hasMany(InvoiceRemak::class, 'periode_id');
    }
}
