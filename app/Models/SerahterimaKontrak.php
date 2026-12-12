<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SerahTerimaKontrak extends Model
{
    use HasFactory;

    protected $table = 'serahterima_kontrak';

    protected $fillable = [
        'idkontrak',
        'id_rental',
        'jam_keluar',
        'jam_masuk',
        'kondisi_kendaraan_keluar',
        'kondisi_kendaraan_masuk',
        'kilometer_keluar',
        'kilometer_masuk',
        'indikator_bbm_keluar',
        'indikator_bbm_masuk',
        'nama_penerima_keluar',
        'nama_penerima_masuk',
        'nama_penyerah_keluar',
        'nama_penyerah_masuk',
        'no_telp',
        'tanggal_keluar',
        'tanggal_masuk',
        'file_masuk',
        'file_keluar',
        'catatan_masuk',
        'catatan_keluar',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tanggal_keluar' => 'date',
        'tanggal_masuk' => 'date',
    ];

    public function kontrak()
    {
        return $this->belongsTo(InvKontrak::class, 'idkontrak');
    }

    public function rental()
    {
        return $this->belongsTo(Rental::class, 'id_rental');
    }
}
