<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $table = 'purchase_orders';

    protected $fillable = [
        'po_id',
        'batch_id',
        'tanggal_po',
        'vendor',
        'pemohon',
        'departemen',
        'terkait_rfq',
        'total_harga',
        'status_po',
        'tanggal_kirim',
        'tanggal_terima',
        'catatan',
        'keterangan',
        // Approval workflow fields
        'source_type',
        'source_data',
        'status',
        'disetujui_oleh',
        'tanggal_persetujuan',
        'catatan_approval',
        'pembayaran_id',
        'linked_record_id',
        'linked_record_type',
        'can_edit',
        'terakhir_diajukan',
    ];

    protected $casts = [
        'tanggal_po'          => 'date',
        'tanggal_kirim'       => 'date',
        'tanggal_terima'      => 'date',
        'total_harga'         => 'integer',
        'source_data'         => 'array',
        'tanggal_persetujuan' => 'datetime',
        'terakhir_diajukan'   => 'datetime',
        'can_edit'            => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        // Generate po_id otomatis dengan format: 
        // - Single PO: PO-YYYY-XXX (PO-2026-001)
        // - Batch PO: PO-YYYY-XXX-A, PO-YYYY-XXX-B (dengan suffix A/B/C untuk item dalam batch yang sama)
        static::creating(function ($model) {
            if (empty($model->po_id)) {
                $year = now()->year;
                $prefix = "PO-{$year}-";
                
                // Get base number
                $last = self::where('po_id', 'like', $prefix . '%')
                    ->orderBy('id', 'desc')
                    ->first();

                $lastNumber = 0;
                if ($last && preg_match('/PO-\d{4}-(\d+)/', $last->po_id, $m)) {
                    $lastNumber = (int) $m[1];
                }

                $nextNumber = $lastNumber + 1;
                $basePoId = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                
                // If this PO is part of a batch, add suffix (A, B, C, ...)
                if (!empty($model->batch_id)) {
                    // Count how many POs already exist in this batch
                    $batchCount = self::where('batch_id', $model->batch_id)->count();
                    
                    // Generate suffix: 0=A, 1=B, 2=C, ...
                    $suffix = chr(65 + $batchCount); // 65 = 'A'
                    $model->po_id = $basePoId . '-' . $suffix;
                } else {
                    // Single PO without batch
                    $model->po_id = $basePoId;
                }
            }
        });
    }

    /**
     * Relation to User (approver)
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    /**
     * Relation to Pembayaran (created after PO approved)
     */
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    /**
     * Get all POs in the same batch
     */
    public function batchPOs()
    {
        if (empty($this->batch_id)) {
            return collect([$this]);
        }
        
        return self::where('batch_id', $this->batch_id)
            ->orderBy('po_id', 'asc')
            ->get();
    }

    /**
     * Check if this PO is part of a batch
     */
    public function isPartOfBatch(): bool
    {
        return !empty($this->batch_id);
    }

    /**
     * Get the linked record (GPS, Pajak, Asuransi, KIR, Service, etc.)
     */
    public function linkedRecord()
    {
        return $this->morphTo(__FUNCTION__, 'linked_record_type', 'linked_record_id');
    }

    /**
     * Ambil linked record secara langsung (non-relationship, untuk akses manual)
     */
    public function getLinkedRecordInstance()
    {
        $morphMap = [
            'gps_kendaraan'      => \App\Models\GpsKendaraan::class,
            'pajak_kendaraan'    => \App\Models\PajakKendaraan::class,
            'asuransi_kendaraan' => \App\Models\AsuransiKendaraan::class,
            'kir'                => \App\Models\Kir::class,
            'stnk'               => \App\Models\Stnk::class,
            'service_history'    => \App\Models\ServiceHistory::class,
            'service_part'       => \App\Models\ServicePart::class,
            'service_asuransi'   => \App\Models\ServiceAsuransi::class,
            'service_incident'   => \App\Models\ServiceIncident::class,
        ];

        if (empty($this->linked_record_type) || empty($this->linked_record_id)) {
            return null;
        }

        $modelClass = $morphMap[$this->linked_record_type] ?? null;

        if (!$modelClass || !class_exists($modelClass)) {
            return null;
        }

        return $modelClass::find($this->linked_record_id);
    }

    /**
     * Check if PO is pending approval
     */
    public function isPending(): bool
    {
        return $this->status === 'Pending';
    }

    /**
     * Check if PO is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'Disetujui';
    }

    /**
     * Check if PO is rejected
     */
    public function isRejected(): bool
    {
        if ($this->status === 'Ditolak') return true;

        $sd = is_array($this->source_data) ? $this->source_data : (json_decode($this->source_data ?? '{}', true) ?? []);

        // Partial approval: status Disetujui tapi ada item_decisions dengan action=rejected
        if ($this->status === 'Disetujui'
            && !empty(array_filter($sd['item_decisions'] ?? [], fn($d) => ($d['action'] ?? '') === 'rejected'))) {
            return true;
        }

        // PO Pending setelah resubmit partial: item_decisions sudah dikosongkan tapi
        // locked_approved_idx masih ada → masih ada item yang perlu diajukan ulang
        if ($this->status === 'Pending' && !empty($sd['locked_approved_idx'] ?? [])) {
            return true;
        }

        return false;
    }

}