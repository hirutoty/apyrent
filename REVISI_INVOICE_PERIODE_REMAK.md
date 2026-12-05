# REVISI FORM TAMBAH INVOICE KEUANGAN: Periode & Remark

**Tanggal:** 29 November 2026  
**Status:** ✅ SELESAI - Auto-Populate + Edit Ready

---

## 📋 OVERVIEW

Revisi SEKSI 2 form tambah invoice keuangan:
- **OLD:** Kendaraan readonly (dari kontrak)
- **NEW:** Periode & Remark editable dengan 2 tombol:
  - **Tambah Periode**: Membuat periode baru (dengan tanggal awal & akhir)
  - **Tambah Remark**: Menambahkan item remark dalam periode (isi, qty, harga, subtotal)

**✨ FITUR BARU:**
- **Auto-populate** periode pertama dari data penawaran/kontrak
- **Edit & Delete** setiap remark
- **Tambah manual** periode & remark tambahan
- Format sama dengan penawaran (list kendaraan + harga)

---

## 🎯 USER FLOW

### Skenario 1: Auto-Populate Default
1. User pilih **No Kontrak** dari dropdown
2. System **auto-create periode pertama** dari data penawaran:
   ```
   Periode November 2026 (01 Nov - 30 Nov)
   - Toyota Avanza AA 1011 BE  | 1 × Rp 5.000.000 | Rp 5.000.000
   - Toyota Innova AB 1022 CF  | 1 × Rp 6.000.000 | Rp 6.000.000
   - Driver: John Doe          | 1 × Rp   500.000 | Rp   500.000
   Subtotal Periode: Rp 11.500.000
   ```
3. User bisa **edit** qty/harga remark existing
4. User bisa **hapus** remark yang tidak diperlukan

### Skenario 2: Tambah Periode Manual
1. User klik **"Tambah Periode"**
2. Input tanggal awal & akhir
3. Periode baru muncul di list (kosong)
4. User klik **"+ Remark"** untuk isi periode baru

### Skenario 3: Edit Remark
1. Klik icon **Edit (✏️)** di samping remark
2. Modal muncul dengan data existing
3. Update qty/harga → Subtotal auto-calculate
4. Simpan → Periode list ter-update

---

## 🗂️ DATABASE CHANGES

### Migration: `2026_11_29_000001_alter_invoice_periodes_remaks_for_new_ui.php`

**Table: `invoice_periodes`**
- **ADD:** `periode_name` VARCHAR(255) NULLABLE — nama periode (opsional)
- **ADD:** `status` ENUM('draft','active','completed') DEFAULT 'draft'
- **RENAME:** `periode_awal` → `start_date` (DATE)
- **RENAME:** `periode_akhir` → `end_date` (DATE NULLABLE)

**Table: `invoice_remaks`**
- **ADD:** `description` TEXT NULLABLE — deskripsi detail remark
- **ADD:** `subtotal` DECIMAL(15,2) DEFAULT 0.00 — qty × price (auto-calculated)
- **RENAME:** `remaks` → `item_name` (VARCHAR 255)

**Existing Relationships:**
- `invoice_periodes` → `invoices` (belongsTo)
- `invoice_remaks` → `invoice_periodes` (belongsTo)
- One invoice → Many periodes → Many remaks (nested structure)

---

## 🛠️ BACKEND CHANGES

### 1. Models Updated

**File:** `app/Models/InvoicePeriode.php`
```php
protected $fillable = [
    'invoice_id',
    'periode_name',    // NEW
    'start_date',      // RENAMED from periode_awal
    'end_date',        // RENAMED from periode_akhir
    'status',          // NEW
];

protected $casts = [
    'start_date' => 'date',
    'end_date' => 'date',
];
```

**File:** `app/Models/InvoiceRemak.php`
```php
protected $fillable = [
    'invoice_id',
    'periode_id',
    'item_name',      // RENAMED from remaks
    'description',    // NEW
    'qty',
    'price',
    'subtotal',       // NEW
];
```

---

## 🎨 FRONTEND CHANGES

### 1. SEKSI 2 Kendaraan → Periode & Remark

**File:** `resources/views/admin/invoice/index.blade.php`

**UI Display Format:**
```
┌─────────────────────────────────────────────────┐
│ 🗓️ Periode November 2026 (01-30 Nov)    [+ Remark] [🗑️] │
├─────────────────────────────────────────────────┤
│ Remark              │ Qty │ Harga   │ Subtotal │ Aksi │
│ Toyota Avanza       │  1  │ 5000000 │ 5000000  │ ✏️ ❌ │
│ Toyota Innova       │  1  │ 6000000 │ 6000000  │ ✏️ ❌ │
│ Driver: John        │  1  │  500000 │  500000  │ ✏️ ❌ │
│                        Subtotal Periode: 11.500.000 │
└─────────────────────────────────────────────────┘
[+ Tambah Periode]
```

### 2. Auto-Populate Logic

**Function:** `doLookupKontrak(no)`

**Flow:**
1. Fetch kontrak data via AJAX
2. Extract `rental_details[0]` (periode pertama)
3. Build remaks array dari:
   - `remak_items[]` → Kendaraan + harga
   - `biaya_driver` → Driver (jika ada)
4. Create periode object:
   ```javascript
   {
     id: -1,
     name: "Periode November 2026",
     start: "2026-11-01",
     end: "2026-11-30",
     remaks: [
       { id: -2, name: "Toyota Avanza", qty: 1, price: 5000000, subtotal: 5000000 },
       { id: -3, name: "Driver: John", qty: 1, price: 500000, subtotal: 500000 }
     ]
   }
   ```
5. Push to `window._periodeState.list`
6. Call `renderPeriodeList()` → Display automatically

### 3. Edit Remark Feature

**Function:** `editRemak(periodeIdx, remakIdx)`

**Flow:**
1. Store indices: `window._activeRemakEditIdx = remakIdx`
2. Fill modal dengan data existing
3. User update data
4. Save → **UPDATE** existing remark (bukan create new)

**Handler Update:**
```javascript
// Save Remark (support edit mode)
if (editIdx !== undefined) {
    // UPDATE existing
    periodes[idx].remaks[editIdx] = { id: existing.id, name, qty, price, subtotal };
} else {
    // CREATE new
    periodes[idx].remaks.push({ id: newId--, name, qty, price, subtotal });
}
```

---

## 📊 DATA STRUCTURE

### JavaScript State Management

```javascript
window._periodeState = {
    list: [
        {
            id: -1,                    // Temporary ID (negative)
            name: "Periode November 2026",
            start: "2026-11-01",
            end: "2026-11-30",
            remaks: [
                {
                    id: -2,
                    name: "Toyota Avanza AA 1011 BE",
                    qty: 1,
                    price: 5000000,
                    subtotal: 5000000  // Auto-calculated
                },
                {
                    id: -3,
                    name: "Driver: John Doe",
                    qty: 1,
                    price: 500000,
                    subtotal: 500000
                }
            ]
        }
    ],
    nextTempId: -4  // Auto-increment untuk ID temporary
};

// Active indices for edit mode
window._activeRemakPeriodeIdx = 0;     // Current periode index
window._activeRemakEditIdx = undefined; // Remark index (undefined = create mode)
```

---

## ✅ TESTING CHECKLIST

### Database
- [x] Migration created & ready
- [ ] Run: `php artisan migrate`
- [ ] Check columns: `invoice_periodes` (periode_name, start_date, end_date, status)
- [ ] Check columns: `invoice_remaks` (item_name, description, subtotal)

### Backend
- [x] Models updated (InvoicePeriode, InvoiceRemak)
- [ ] Controller store method (handle nested periodes/remaks)

### Frontend
- [x] SEKSI 2 replaced with Periode & Remark UI
- [x] Modal Tambah Periode created
- [x] Modal Tambah Remark created
- [x] JavaScript state management implemented
- [x] renderPeriodeList() function
- [x] **Auto-populate from rental_details** ✨
- [x] **Edit remark feature** ✨
- [x] Delete buttons (periode & remark)
- [x] Auto-calculate subtotal
- [ ] Form submission integration

### User Flow Testing
- [ ] ✅ **Auto-Populate:** Pilih kontrak → Periode & remark tampil otomatis
- [ ] ✅ **Edit Remark:** Klik Edit → Update qty/harga → Save → List ter-update
- [ ] ✅ **Delete Remark:** Klik X → Confirm → Remark hilang
- [ ] ✅ **Tambah Periode Manual:** Klik "Tambah Periode" → Input tanggal → Save
- [ ] ✅ **Tambah Remark Manual:** Klik "+ Remark" → Input data → Save
- [ ] ✅ **Reset Form:** Close modal → State ter-reset, empty state tampil
- [ ] Submit form → Data tersimpan ke DB (backend integration needed)

---

## 🚀 NEXT STEPS

1. **Run Migration:**
   ```bash
   php artisan migrate
   ```

2. **Test Frontend:**
   - Buka `/admin/invoices`
   - Klik "Tambah Invoice"
   - **Pilih No Kontrak** → Periode & remark otomatis muncul ✨
   - Test Edit, Delete, Tambah Manual

3. **Backend Integration:**
   - Update `InvoiceController@store`
   - Handle nested periodes/remaks creation
   - Implement AJAX endpoints:
     - `POST /admin/invoices/{id}/periodes`
     - `POST /admin/invoices/{id}/periodes/{pid}/remaks`

4. **Final Testing:**
   - Create invoice with auto-populated data
   - Edit qty/harga remark
   - Add new periode + remaks
   - Verify data saved correctly to DB

---

## 🎁 FITUR YANG SUDAH JADI

### ✅ Completed Features:
1. **Auto-Populate Periode Pertama** dari rental_details kontrak
2. **Display List Kendaraan** dengan format penawaran (kendaraan + harga)
3. **Edit Remark** dengan modal (qty, harga, subtotal auto-calculate)
4. **Delete Remark & Periode** dengan confirmation
5. **Tambah Manual** periode & remark baru
6. **State Management** persistent (tidak hilang saat re-render)
7. **Reset Form** saat modal ditutup
8. **UI Responsive** dengan Tailwind CSS

### 🔄 Integration Needed:
- Backend controller untuk save periodes/remaks ke database
- Form submission handler (kirim `_periodeState.list` via AJAX)

---

## 📝 CATATAN PENTING

1. **Keep Existing Data:** Migration ALTER table, tidak drop data lama
2. **invoice_kendaraans pivot:** Tidak disentuh, biarkan (untuk kompatibilitas backward)
3. **UI Design:** Simple table format dengan Edit/Delete per row
4. **Database:** One periode = container, multiple remaks inside periode
5. **Auto-Populate:** Ambil periode PERTAMA dari `rental_details[0]`
6. **Edit Mode:** Gunakan `_activeRemakEditIdx` untuk distinguish create vs update
7. **Subtotal:** Auto-calculated di frontend: `qty × price`

---

**Files Modified:**
- ✅ `database/migrations/2026_11_29_000001_alter_invoice_periodes_remaks_for_new_ui.php`
- ✅ `app/Models/InvoicePeriode.php`
- ✅ `app/Models/InvoiceRemak.php`
- ✅ `resources/views/admin/invoice/index.blade.php` (auto-populate + edit feature)

**Status:** ✨ **Auto-Populate & Edit Ready!** Tinggal backend integration. 🎉
