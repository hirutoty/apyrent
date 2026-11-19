<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pelanggan;

class Rental extends Model
{
    use HasFactory;

    protected $table = 'rentals';

    protected $fillable = [
        'no_rental',
        'user_id',
        'kendaraan_id',
        'member_id',

        'tanggal_mulai',
        'tanggal_selesai',
        'tujuan',
        'tujuan_perjalanan',
        'alamat_pengantaran',
        'alamat_penjemputan',

        'durasi_bulan',
        'durasi_jam',
        'durasi_hari',
        'durasi_tahun',

        'biaya_dasar',
        'biaya_tambahan_total',
        'total_biaya',
        
        // PPN dan PPH (dalam persentase)
        'ppn',
        'pph',

        'metode_pembayaran',
        'jenis_pembayaran',

        'nominal_dp',

        'nama_driver',
        'kontak_driver',
        'biaya_driver',

        'bukti_lunas',
        'bukti_dp',
        'bukti_pelunasan',
        'nominal_pelunasan',

        'kelayakan',
        'invoice',

        'status_pembayaran',
        'status',
        
        // New fields for sopir feature
        'status_kunci',
        'sopir_id',
        'status_sopir',
        'status_pembookingan',
        'biaya_sopir_aktif',
        'zona',
        'harga_zona',
        'biaya_bensin',
        'biaya_toll',
        'biaya_parkir',
        'uang_makan',
        'total_biaya_sopir',
        'tarif_sopir',
        'lampiran_sopir',
    ];

    /*
    | RELASI
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class)->withTrashed();
    }

    public function member()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function biayaTambahans()
    {
        return $this->belongsToMany(BiayaTambahan::class, 'rental_biaya_tambahan')
            ->withPivot('jumlah', 'subtotal');
    }


    /*
    | HITUNG TOTAL
    */

    public function hitungTotal()
    {
        $k = $this->kendaraan;

        $dasar = ($this->durasi_hari * $k->harga_sewa_per_hari)
            + ($this->durasi_jam * $k->harga_sewa_per_jam);

        $tambahan = $this->biayaTambahans->sum('pivot.subtotal');

        return [
            'biaya_dasar' => $dasar,
            'biaya_tambahan_total' => $tambahan,
            'total' => $dasar + $tambahan
        ];
    }

    public function deposit()
    {
        return $this->hasOne(DepositCustomer::class);
    }

    public function dendas()
    {
        return $this->hasMany(DendaRental::class);
    }

    /**
     * Relasi ke Sopir
     */
    public function sopir()
    {
        return $this->belongsTo(Sopir::class, 'sopir_id');
    }

    /**
     * Relasi ke Batas Zona (one to many)
     */
    public function batasZonas()
    {
        return $this->hasMany(BatasZona::class, 'rental_id');
    }

    /**
     * Relasi ke Pembayaran Sopir
     */
    public function pembayaranSopir()
    {
        return $this->hasOne(PembayaranSopir::class, 'rental_id');
    }

    /**
     * Relasi ke Booking
     */
    public function booking()
    {
        return $this->hasOne(Booking::class, 'rental_id');
    }

    /**
     * Cast lampiran sebagai array (JSON)
     */
    protected $casts = [
        'lampiran' => 'array',
        'lampiran_sopir' => 'array',
        'tujuan_perjalanan' => 'string',
    ];
}
