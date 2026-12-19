<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        // Existing fields
        'nama_pelanggan',
        'kontak_pelanggan',
        'no_ktp',
        'email_pelanggan',
        'alamat',
        'jenis_pelanggan',
        
        // 1. RELASI
        'company_id',
        'branch_id',
        'user_id',
        
        // 2. IDENTITAS
        'kode_customer',
        'nama_panggilan',
        'nama_perusahaan',
        'jabatan',
        
        // 3. DOKUMEN IDENTITAS
        'id_card',
        'sim',
        'npwp',
        'foto_dengan_ktp',
        'kk',
        'copy_pbb',
        'surat_sewa_tempat',
        'copy_rekening_listrik',
        'nib',
        'nomor_akta',
        'nomor_siup',
        'nomor_nib',
        
        // 4. KONTAK
        'no_whatsapp',
        'website',
        
        // 5. ALAMAT
        'province_id',
        'city_id',
        'kode_pos',
        'negara',
        
        // 6. INFORMASI KEUANGAN
        'limit_kredit',
        'saldo_piutang',
        'termin_pembayaran',
        'metode_pembayaran',
        
        // 7. INFORMASI TAMBAHAN
        'sumber_customer',
        'catatan',
        'dokumen_tambahan',
        
        // 8. STATUS
        'status',
    ];

    public function memberKendaraan()
    {
        return $this->hasMany(MemberKendaraan::class, 'pelanggan_id');
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'pelanggan_id');
    }

    public function agingAr()
    {
        return $this->hasMany(AgingAr::class, 'pelanggan_id');
    }
}
