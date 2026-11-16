<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sopir extends Model
{
    use HasFactory;

    protected $table = 'sopirs';

    protected $fillable = [
        'nama',
        'nik',
        'kk',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'alamat',
        'no_telepon',
        'sim',
        'jenis_sim',
        'masa_berlaku_sim',
        'tanggal_bergabung',
        'tarif',
        'nama_bank',
        'no_rekening',
        'status_aktif',
        'status_kerja',
        'status_bayar',
        'file_attachments',
    ];

    protected $casts = [
        'file_attachments'    => 'array',
        'status_bayar'        => 'string',
        'status_aktif'        => 'string',
        'status_kerja'        => 'string',
        'jenis_kelamin'       => 'string',
        'tanggal_lahir'       => 'date',
        'masa_berlaku_sim'    => 'date',
        'tanggal_bergabung'   => 'date',
        'tarif'               => 'decimal:2',
    ];

    /**
     * Relasi ke Rental
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'sopir_id');
    }

    /**
     * Relasi ke Pembayaran Sopir
     */
    public function pembayaranSopir()
    {
        return $this->hasMany(PembayaranSopir::class, 'sopir_id');
    }

    /**
     * Relasi ke Keluarga Sopir
     */
    public function keluargas()
    {
        return $this->hasMany(SopirKeluarga::class, 'sopir_id');
    }

    /**
     * Get rental yang sedang aktif/booking (sopir sedang bekerja)
     */
    public function rentalAktif()
    {
        return $this->hasOne(Rental::class, 'sopir_id')
            ->whereIn('status', ['booking', 'aktif'])
            ->latest();
    }

    /**
     * Cek apakah sopir sedang aktif bekerja
     */
    public function isAktif()
    {
        return $this->rentals()
            ->whereIn('status', ['booking', 'aktif'])
            ->exists();
    }

    /**
     * Auto update status_aktif berdasarkan rental aktif
     * - Jika ada rental dengan status 'booking' atau 'aktif' → status_aktif = 'aktif'
     * - Jika tidak ada rental aktif → status_aktif = 'free'
     */
    public function updateStatusAktif()
    {
        $hasActiveRental = $this->rentals()
            ->whereIn('status', ['booking', 'aktif'])
            ->exists();
        
        $this->status_aktif = $hasActiveRental ? 'aktif' : 'free';
        $this->save();
    }

    /**
     * DEPRECATED: Gunakan updateStatusAktif() untuk backward compatibility
     */
    public function updateStatusKerja()
    {
        return $this->updateStatusAktif();
    }
}
