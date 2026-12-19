<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class ServicePart extends Model
{
    use HasFactory;

    protected $table = 'service_parts';

    protected $fillable = [
        'purchase_order_id',
        'service_history_id',
        'supplier_id',
        'kendaraan_id',
        'category_id',
        'nama_part',
        'part_number',
        'serial_number',
        'posisi',
        'tgl_pasang',
        'kilometer_pasang',
        'kondisi',
        'status',
        'interval_nilai',
        'interval_satuan',
        'tanggal_limit',
        'biaya',
        'status_pengeluaran',
        'bukti',
        'keterangan_limit',
        'replaced_at',
        'replaced_by_part_id',
        // 'replace_part_id', // REMOVED: Column doesn't exist in database, use replaced_by_part_id instead
        'is_request',
        'status_approval',
        'approval_by',
        'approval_at',
        'persetujuan',
        'tanggal_approval',
        'nama_rekening',
        'nama_bank',
        'no_rekening',
        'bukti_pembayaran',
        'pembayaran_id',
    ];

    protected $casts = [
        'tgl_pasang'        => 'date',
        'tanggal_limit'     => 'date',
        'kilometer_pasang'  => 'integer',
        'biaya'             => 'integer',
        'interval_nilai'    => 'integer',
        'bukti'             => 'array',
        'bukti_pembayaran'  => 'array',
        'replaced_at'       => 'datetime',
        'is_request'        => 'boolean',
        'approval_at'       => 'datetime',
        'tanggal_approval'  => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function supplier()
    {
        return $this->belongsTo(\App\Models\Supplier::class, 'supplier_id');
    }

    public function serviceHistory()
    {
        return $this->belongsTo(ServiceHistory::class, 'service_history_id');
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(\App\Models\PurchaseOrder::class, 'purchase_order_id');
    }

    public function pembayaran()
    {
        return $this->belongsTo(\App\Models\Pembayaran::class, 'pembayaran_id');
    }

    public function reminder()
    {
        return $this->hasOne(ReminderService::class, 'service_part_id');
    }

    public function replacedBy()
    {
        return $this->belongsTo(ServicePart::class, 'replaced_by_part_id');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Hitung tanggal limit berdasarkan tgl_pasang + interval.
     */
    public function hitungTanggalLimit(): Carbon
    {
        $tanggal = Carbon::parse($this->tgl_pasang);

        return match ($this->interval_satuan) {
            'hari'   => $tanggal->addDays($this->interval_nilai),
            'minggu' => $tanggal->addWeeks($this->interval_nilai),
            'bulan'  => $tanggal->addMonths($this->interval_nilai),
            'tahun'  => $tanggal->addYears($this->interval_nilai),
            default  => $tanggal->addMonths($this->interval_nilai),
        };
    }

    /**
     * Cek apakah part sudah melewati tanggal limit.
     */
    public function isLimit(): bool
    {
        if (!$this->tanggal_limit) {
            return false;
        }
        return Carbon::today()->gte(Carbon::parse($this->tanggal_limit));
    }

    /**
     * Sisa hari hingga limit (negatif = sudah lewat).
     */
    public function sisaHari(): int
    {
        if (!$this->tanggal_limit) return 0;
        return (int) Carbon::today()->diffInDays(
            Carbon::parse($this->tanggal_limit),
            false
        );
    }
}
