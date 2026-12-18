# Migration Guide: PO & Pembayaran Split System

## Overview
Sistem PO (Purchase Order) dan Pembayaran telah direfactor dari **multi-item** menjadi **split-item** (1 PO = 1 item).

**Tujuan:**
- Simplifikasi approval flow (tidak ada partial approval)
- Tracking lebih baik per item
- Status progression yang lebih jelas
- Linked records dibuat immediately (dengan status progresif)

---

## Breaking Changes

### 1. Database Schema Changes

#### `purchase_orders` Table
**Added Fields:**
- `batch_id` VARCHAR(50) - Grouping untuk PO dari submission yang sama
- `linked_record_id` BIGINT - ID record yang terhubung (GPS/Pajak/etc)
- `linked_record_type` VARCHAR(100) - Tipe model linked record

**Removed Fields:**
- `total_barang` - Tidak diperlukan karena 1 PO = 1 item

#### `pembayarans` Table
**Added Fields:**
- `linked_record_id` BIGINT - ID record yang terhubung
- `linked_record_type` VARCHAR(100) - Tipe model linked record

#### Linked Records Tables (gps_kendaraan, pajak_kendaraan, dll)
**Added Fields:**
- `purchase_order_id` BIGINT UNSIGNED nullable - FK ke `purchase_orders.id`

**Modified Enum:**
```sql
-- Enum `persetujuan` diperluas:
'Pending', 'Menunggu Approve PO', 'Diajukan ke Pembayaran', 
'Menunggu Approve Pembayaran', 'Disetujui', 'Ditolak', 'Ditolak Pembayaran'
```

---

## Status Flow Comparison

### Before (Multi-item)
```
Submit Form (N items)
  ↓
1 PO created (status: Pending)
  ↓
Approve beberapa items (partial approval)
  ↓
1 Pembayaran created (hanya untuk approved items)
  ↓
Rejected items bisa di-resubmit (kompleks dengan locked_approved_idx)
```

### After (Split-item)
```
Submit Form (N items)
  ↓
N POs created (1 per item, batch_id sama)
N Linked Records created (status: Menunggu Approve PO)
  ↓
Approve PO #1
  ↓
Linked Record #1 → Menunggu Approve Pembayaran
Pembayaran #1 created
  ↓
Approve Pembayaran #1
  ↓
Linked Record #1 → Disetujui (activated)
```

---

## Code Migration

### Service Layer

#### OLD (Deprecated)
```php
// Multi-item approval dengan partial support
$approvalService->approve($po, [
    'item_decisions' => [...],
    'catatan' => '...'
]);

// Resubmit dengan tracking locked items
$approvalService->resubmit($po, $newData, $request);
```

#### NEW (Recommended)
```php
// Simple approval (1 PO = 1 item)
$pembayaran = $approvalService->approveSimple($po, 'catatan opsional');

// Simple reject
$approvalService->rejectSimple($po, 'alasan penolakan');

// Simple resubmit
$po = $approvalService->resubmitSimple($po, $newData, $request);
```

### Controller Layer

#### Creating POs (Form Submission)

**OLD:**
```php
// Manual PO creation
$po = PurchaseOrder::create([
    'source_data' => $data,
    'total_barang' => count($data['gps_items']),
    // ...
]);
```

**NEW:**
```php
// Use interceptor service untuk auto-split
$interceptor = app(PengeluaranInterceptorService::class);
$pos = $interceptor->saveToPurchaseOrderSplit($data, 'gps');
// Returns array of POs (1 per item)
```

#### Linked Record Creation

**OLD:**
```php
// Record dibuat setelah PO approved
// (triggered in PurchaseOrderApprovalService::updateLinkedRecord)
```

**NEW:**
```php
// Record dibuat immediately saat form submit
GpsKendaraan::create([
    'kendaraan_id' => ...,
    'purchase_order_id' => $po->id,
    'persetujuan' => 'Menunggu Approve PO',
    // ... data lainnya
]);
```

---

## View Layer

### Status Badge Component

**Usage:**
```blade
{{-- Default size --}}
<x-status-badge :status="$record->persetujuan" />

{{-- Small size (untuk tabel detail) --}}
<x-status-badge :status="$part->persetujuan" size="sm" />

{{-- Large size --}}
<x-status-badge :status="$record->persetujuan" size="lg" />
```

**Supported Statuses:**
- `Menunggu Approve PO` (purple)
- `Menunggu Approve Pembayaran` (indigo)
- `Diajukan ke Pembayaran` (blue)
- `Disetujui` (green)
- `Ditolak` (red)
- `Ditolak Pembayaran` (orange)
- `Pending` (yellow)

### PO Index View

**New Columns:**
- **PO Number** - Display `po_id` dengan tanggal
- **Batch ID** - Display badge untuk grouping
- **Linked Record** - Display tipe + ID + status record terhubung

---

## Legacy Code Support

### Deprecated Methods (Still Available)

**PurchaseOrderApprovalService:**
- `approve()` - Use `approveSimple()` instead
- `resubmit()` - Use `resubmitSimple()` instead

**Note:** Legacy methods tetap available untuk backward compatibility dengan data PO lama (multi-item). Jangan hapus sampai semua PO lama selesai diproses.

### Legacy Fields (Safe to Ignore for New Code)

**purchase_orders.source_data:**
- `item_decisions` - Tracking partial approval (tidak perlu untuk split system)
- `locked_approved_idx` - Tracking approved items di partial resubmit (tidak perlu)
- `total_barang_locked` - Counter untuk locked items (tidak perlu)
- `nominal_approved_locked` - Nominal dari locked items (tidak perlu)

---

## Testing Checklist

### End-to-End Flow

- [ ] Submit form multi-item (GPS/Pajak/KIR/Service)
- [ ] Verify N POs created dengan `batch_id` sama
- [ ] Verify N linked records created dengan status `Menunggu Approve PO`
- [ ] Approve 1 PO → linked record status jadi `Menunggu Approve Pembayaran`
- [ ] Pembayaran created untuk PO tersebut
- [ ] Approve Pembayaran → linked record status jadi `Disetujui`
- [ ] Linked record activated (status_aktif, dll)
- [ ] Reject PO → linked record status jadi `Ditolak`
- [ ] Resubmit PO → linked record status kembali `Menunggu Approve PO`

### Filter & Display

- [ ] Filter persetujuan di GPS index
- [ ] Filter persetujuan di Pajak index
- [ ] Filter persetujuan di KIR index
- [ ] Status badge display consistent di semua view
- [ ] PO index menampilkan batch_id dan linked record

---

## Rollback Strategy

Jika perlu rollback:

1. **Database:** Jalankan migration rollback untuk 4 migration terakhir
2. **Code:** Revert commit yang menambahkan split system
3. **Data:** PO lama (multi-item) tetap compatible karena method legacy masih ada

**Migrations to rollback:**
```bash
php artisan migrate:rollback --step=4
```

Files:
- `2026_12_17_234158_add_batch_tracking_to_purchase_orders.php`
- `2026_12_17_234224_add_linked_record_to_pembayarans.php`
- `2026_12_17_235000_fix_purchase_order_foreign_keys.php`
- `2026_12_18_000428_add_approval_statuses_to_persetujuan_enum.php`

---

## Support

**Questions?** Contact development team atau baca dokumentasi lengkap di:
- `ANALISIS_ALUR_PENAWARAN_KONTRAK.md`
- `ANALISIS_DATABASE_RENTAL.md`

**Last Updated:** December 2026
