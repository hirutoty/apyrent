<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ServiceHistory;
use App\Models\Pelanggan;

class Kendaraan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kendaraan'; // ⚠️ sesuaikan dengan migrasi

    protected $fillable = [
        'user_id',
        'jenis_id',
        'member_id',

        'nopol',
        'foto',
        'foto_masalah',    // JSON array path foto masalah
        'catatan_masalah',
        'nama_pemilik',
        'alamat',
        'merk',
        'karoseri',

        'tahun_pembuatan',
        'tahun_perakitan',

        'isi_silinder',
        'warna',

        'no_rangka',
        'no_mesin',
        'no_bpkb', // ⚠️ sesuaikan migrasi (bukan no_bpkb)

        'warna_tnkb',
        'bahan_bakar',

        'kode_lokasi',
        'no_urut_pendaftaran',

        // 💰 biaya rental
        'harga_sewa_per_hari',
        'harga_sewa_per_bulan',
        'batas_biaya',

        'dokumen',
        'masa_berlaku',

        'kilometer_sekarang',
        'limit_km_service',
        'limit_biaya_bulanan_service',
        'limit_biaya_tahunan_service',
        'km_terakhir_service',

        'tanggal_terakhir_service',

        'status_service',
        'status_kendaraan',
    ];

    /*
    | RELASI
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenis()
    {
        return $this->belongsTo(Jenis::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function biayaTambahan()
    {
        return $this->hasMany(BiayaTambahan::class);
    }

    public function biayaTambahans()
    {
        return $this->hasMany(BiayaTambahan::class);
    }

    public function serviceHistory()
    {
        return $this->hasMany(ServiceHistory::class);
    }

    public function gpsKendaraan()
    {
        return $this->hasMany(GpsKendaraan::class);
    }

    public function asuransiKendaraan()
    {
        return $this->hasMany(AsuransiKendaraan::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function biayaOperasional()
    {
        return $this->hasMany(BiayaOperasionalKendaraan::class);
    }

    public function pajaks()
    {
        return $this->hasMany(PajakKendaraan::class);
    }

    public function kir()
    {
        return $this->hasOne(Kir::class);
    }

    public function serviceHistories()
    {
        return $this->hasMany(ServiceHistory::class);
    }

    public function ceklistKondisi()
    {
        return $this->hasMany(CeklistKondisi::class)->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc');
    }

    /**
     * Semua part yang terpasang di kendaraan ini (dari semua service history)
     */
    public function serviceParts()
    {
        return $this->hasMany(ServicePart::class);
    }

    /**
     * Part dengan status Terpasang
     */
    public function partsTerpasang()
    {
        return $this->hasMany(ServicePart::class)->where('status', 'Terpasang');
    }

    /**
     * Part dengan status Limit
     */
    public function partsLimit()
    {
        return $this->hasMany(ServicePart::class)->where('status', 'Limit');
    }

    /*
    | CASTING
    */

    protected $casts = [
        'tahun_pembuatan' => 'integer',
        'tahun_perakitan' => 'integer',

        'harga_sewa_per_hari' => 'integer',
        'harga_sewa_per_bulan' => 'integer',
        'batas_biaya' => 'integer',

        'kilometer_sekarang' => 'integer',
        'limit_km_service' => 'integer',
        'limit_biaya_bulanan_service' => 'integer',
        'limit_biaya_tahunan_service' => 'integer',
        'km_terakhir_service' => 'integer',

        'masa_berlaku' => 'date',
        'tanggal_terakhir_service' => 'date',
        'foto_masalah' => 'array',
    ];

    /*
    | HELPER METHODS
    */

    /**
     * Cek apakah tombol Ceklist Kondisi harus ditampilkan
     * 
     * LOGIKA BARU:
     * Tampil HANYA jika ada part yang PEMBAYARANNYA sudah di-approve
     * DAN belum ada ceklist setelah approval tersebut
     * 
     * Tidak tampil jika:
     * - Belum ada part yang pembayarannya di-approve
     * - Sudah isi ceklist setelah approval terakhir
     * - Hanya approve PO (tanggal_approval masih NULL)
     * 
     * Catatan: tanggal_approval di-set saat PEMBAYARAN di-approve, bukan saat PO di-approve
     */
    public function shouldShowCeklistButton()
    {
        // Cari part dengan pembayaran paling baru yang sudah di-approve
        $latestApprovedPayment = $this->serviceParts()
            ->where('persetujuan', 'Disetujui')
            ->whereNotNull('tanggal_approval') // Harus ada tanggal_approval (pembayaran sudah di-approve)
            ->orderBy('tanggal_approval', 'desc')
            ->first();

        // Jika tidak ada part yang pembayarannya di-approve, JANGAN tampilkan tombol
        if (!$latestApprovedPayment) {
            return false;
        }

        // Cek apakah sudah ada ceklist SETELAH approval terakhir
        $lastCeklist = $this->ceklistKondisi()->first();

        // Jika belum ada ceklist sama sekali, tampilkan tombol
        if (!$lastCeklist) {
            return true;
        }

        // Tampilkan tombol jika approval lebih baru dari ceklist terakhir
        return $latestApprovedPayment->tanggal_approval > $lastCeklist->created_at;
    }
}
