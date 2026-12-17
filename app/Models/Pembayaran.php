<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'no_pr',
        'tanggal',
        'departemen',
        'tipe_pembayaran',
        'pemohon',
        'supplier_id',
        'barang_jasa',
        'kode_barang',
        'qty',
        'satuan',
        'alasan_permintaan',
        'keterangan',
        'nominal',
        'nominal_original',
        'status',
        'disetujui_oleh',
        'tanggal_persetujuan',
        'catatan',
        'terakhir_diajukan',
        // Service fields
        'kendaraan_id',
        'tanggal_service',
        'kilometer',
        'keluhan',
        'bukti_pembayaran',
        'lampiran_tambahan',
        'nama_penerima',
        'nama_bank',
        'no_rekening',
        // Approval system fields
        'source_type',
        'source_data',
        'target_id',
        'linked_record_id',
        'linked_record_type',
        'can_edit',
        // Rekening & informasi tambahan
        'nama_rekening',
        'informasi',
    ];

    protected $casts = [
        'terakhir_diajukan' => 'datetime',
        'tanggal_service'   => 'date',
        'kilometer'         => 'integer',
        'source_data'       => 'array',
        'can_edit'          => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        // no_pr di-generate manual di store() untuk multi-item
    }

    /**
     * Cek apakah pembayaran ini tipe service
     */
    public function isService(): bool
    {
        return $this->tipe_pembayaran === 'service';
    }

    /**
     * Relation to Supplier
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relation to Kendaraan (untuk pembayaran tipe service)
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    /**
     * Accessor untuk nama supplier
     */
    public function getSupplierNameAttribute()
    {
        return $this->supplier ? $this->supplier->nama_supplier : null;
    }

    /**
     * Relation to items (multiple items per PR — untuk tipe belanja)
     */
    public function items()
    {
        return $this->hasMany(PembayaranItem::class);
    }

    /**
     * Relation to service parts (untuk tipe service)
     */
    public function serviceParts()
    {
        return $this->hasMany(PembayaranServicePart::class);
    }

    /**
     * Accessor for total_nominal
     */
    public function getTotalNominalAttribute()
    {
        if ($this->tipe_pembayaran === 'service') {
            if ($this->serviceParts && $this->serviceParts->isNotEmpty()) {
                return $this->serviceParts->sum('biaya');
            }

            $nominal = (float) ($this->attributes['nominal'] ?? 0);

            // Jika nominal = 0 dan ada source_data, hitung dari source_data
            // (handle data lama GPS/pajak/asuransi yang nominal-nya belum tersimpan)
            if ($nominal == 0 && !empty($this->attributes['source_data'])) {
                $sourceData = is_string($this->attributes['source_data'])
                    ? json_decode($this->attributes['source_data'], true)
                    : $this->source_data;

                $sourceType = $this->source_type;

                if (in_array($sourceType, ['gps', 'gps_perpanjang'])) {
                    $gpsItems = $sourceData['gps_items'] ?? [];
                    if (!empty($gpsItems)) {
                        return collect($gpsItems)->sum(fn($i) => (float) ($i['biaya_sewa'] ?? 0));
                    }
                } elseif ($sourceType === 'service_part') {
                    $parts = $sourceData['parts'] ?? [];
                    if (!empty($parts)) {
                        return collect($parts)->sum(fn($p) => (float) ($p['biaya'] ?? 0));
                    }
                } elseif (in_array($sourceType, ['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'])) {
                    return (float) ($sourceData['premi'] ?? $sourceData['biaya'] ?? 0);
                } elseif (in_array($sourceType, ['pajak', 'pajak_perpanjang'])) {
                    return (float) ($sourceData['nominal'] ?? 0);
                } elseif (in_array($sourceType, ['kir', 'kir_perpanjang', 'stnk'])) {
                    return (float) ($sourceData['biaya'] ?? 0);
                }
            }

            return $nominal;
        }

        if ($this->items && $this->items->isNotEmpty()) {
            return $this->items->sum('subtotal');
        }

        return $this->attributes['nominal'] ?? 0;
    }

    /**
     * Relation to approval history
     */
    public function approvals()
    {
        return $this->hasMany(PembayaranApproval::class)->orderBy('created_at', 'desc');
    }

    /**
     * Relation to latest approval
     */
    public function latestApproval()
    {
        return $this->hasOne(PembayaranApproval::class)->latestOfMany();
    }

    /**
     * Check apakah ini pengeluaran (bukan belanja)
     */
    public function isPengeluaran(): bool
    {
        return !empty($this->source_type);
    }

    /**
     * Check apakah bisa diedit (status Ditolak dan can_edit = true)
     */
    public function canBeEdited(): bool
    {
        return $this->can_edit && $this->status === 'Ditolak';
    }

    /**
     * Check apakah pending approval
     */
    public function isPending(): bool
    {
        return $this->status === 'Pending';
    }

    /**
     * Check apakah sudah disetujui
     */
    public function isApproved(): bool
    {
        return $this->status === 'Disetujui';
    }

    /**
     * Check apakah ditolak
     */
    public function isRejected(): bool
    {
        return $this->status === 'Ditolak';
    }

    /**
     * Get decoded source data with defaults
     */
    public function getSourceDataDecodedAttribute(): array
    {
        return $this->source_data ?? [];
    }

    /**
     * Get human-readable source type name
     */
    public function getSourceTypeNameAttribute(): string
    {
        return match($this->source_type) {
            'asuransi_kendaraan'            => 'Asuransi Kendaraan',
            'asuransi_kendaraan_perpanjang' => 'Perpanjangan Asuransi',
            'pajak'                         => 'Pajak Kendaraan',
            'pajak_perpanjang'              => 'Perpanjangan Pajak',
            'service_part'                  => 'Service Part',
            'gps'                           => 'GPS Kendaraan',
            'gps_perpanjang'                => 'Perpanjangan GPS',
            'kir'                           => 'KIR',
            'kir_perpanjang'                => 'Perpanjangan KIR',
            'stnk'                          => 'STNK',
            'service_asuransi'              => 'Service Asuransi',
            'service_incident'              => 'Service Incident',
            'purchase_order'                => 'Purchase Order',
            default => $this->tipe_pembayaran ?? 'Belanja',
        };
    }

    /**
     * Sync nominal dengan source_data biaya untuk pembayaran perpanjangan dokumen
     * Digunakan untuk KIR, Pajak, Asuransi, GPS, STNK yang hanya punya 1 item
     * 
     * @param float|int $biaya Biaya baru yang akan di-set
     * @return void
     */
    public function syncNominalWithBiaya($biaya): void
    {
        // Daftar source_type yang hanya punya 1 item dan perlu sync nominal
        $singleItemTypes = [
            'kir',
            'kir_perpanjang',
            'pajak',
            'pajak_perpanjang',
            'asuransi_kendaraan',
            'asuransi_kendaraan_perpanjang',
            'stnk',
        ];

        if (!in_array($this->source_type, $singleItemTypes)) {
            return; // Skip jika bukan tipe single-item
        }

        $sourceData = $this->source_data ?? [];
        
        // Update biaya di source_data
        if (in_array($this->source_type, ['pajak', 'pajak_perpanjang'])) {
            $sourceData['nominal'] = $biaya; // Pajak pakai field 'nominal'
        } elseif (in_array($this->source_type, ['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'])) {
            $sourceData['premi'] = $biaya;   // Asuransi pakai field 'premi'
            $sourceData['biaya'] = $biaya;   // Tapi juga simpan di 'biaya' untuk consistency
        } else {
            $sourceData['biaya'] = $biaya;   // KIR, STNK, dll pakai 'biaya'
        }

        // Update kedua field sekaligus
        $this->source_data = $sourceData;
        $this->nominal = $biaya;
    }

    /**
     * Update source_data dan auto-sync nominal untuk perpanjangan dokumen
     * 
     * @param array $newSourceData Array berisi update untuk source_data
     * @return void
     */
    public function updateSourceDataWithSync(array $newSourceData): void
    {
        $sourceData = array_merge($this->source_data ?? [], $newSourceData);
        
        // Extract biaya from new source data if exists
        $biaya = null;
        if (in_array($this->source_type, ['pajak', 'pajak_perpanjang'])) {
            $biaya = $newSourceData['nominal'] ?? null;
        } elseif (in_array($this->source_type, ['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'])) {
            $biaya = $newSourceData['premi'] ?? $newSourceData['biaya'] ?? null;
        } else {
            $biaya = $newSourceData['biaya'] ?? null;
        }

        $this->source_data = $sourceData;
        
        // Sync nominal if biaya is provided
        if ($biaya !== null) {
            $this->syncNominalWithBiaya($biaya);
        }
    }
}
