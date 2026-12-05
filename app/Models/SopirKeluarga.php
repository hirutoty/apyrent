<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopirKeluarga extends Model
{
    use HasFactory;

    protected $table = 'sopir_keluargas';

    protected $fillable = [
        'sopir_id',
        'nama_keluarga',
        'hubungan_keluarga',
        'jk_keluarga',
        'tempat_lahir',
        'tanggal_lahir',
        'nik',
        'no_hp',
        'alamat_keluarga',
        'file_attachments',
    ];

    protected $casts = [
        'file_attachments' => 'array',
        'tanggal_lahir'    => 'date',
        'jk_keluarga'      => 'string',
    ];

    /**
     * Relasi ke Sopir
     */
    public function sopir()
    {
        return $this->belongsTo(Sopir::class, 'sopir_id');
    }
}
