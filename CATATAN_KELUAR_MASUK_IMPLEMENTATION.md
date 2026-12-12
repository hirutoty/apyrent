# Implementasi Catatan Keluar & Catatan Masuk - Serah Terima

## 📋 Overview
Mengganti field `catatan` (tunggal) menjadi 2 field terpisah:
- `catatan_keluar` - untuk catatan saat kendaraan keluar
- `catatan_masuk` - untuk catatan saat kendaraan masuk

## 🗃️ Database Changes

### Migration File
**File**: `database/migrations/2026_12_12_120000_replace_catatan_with_catatan_keluar_masuk.php`

**Actions**:
1. Drop column `catatan` dari tabel `serahterima_book`
2. Drop column `catatan` dari tabel `serahterima_kontrak`
3. Add column `catatan_keluar` (text, nullable) ke kedua tabel
4. Add column `catatan_masuk` (text, nullable) ke kedua tabel

**Run Migration**:
```bash
php artisan migrate
```

**Rollback** (jika diperlukan):
```bash
php artisan migrate:rollback --step=1
```

---

## 🎯 Backend Changes

### 1. Models

#### File: `app/Models/SerahterimaBook.php`
**Status**: ✅ Already Updated

```php
protected $fillable = [
    // ... fields lainnya
    'catatan_masuk',    // ✅ NEW
    'catatan_keluar',   // ✅ NEW
];
```

**Removed**: `'catatan'` ❌

---

#### File: `app/Models/SerahterimaKontrak.php`
**Status**: ✅ Already Updated

```php
protected $fillable = [
    // ... fields lainnya
    'catatan_masuk',    // ✅ NEW
    'catatan_keluar',   // ✅ NEW
];
```

**Removed**: `'catatan'` ❌

---

### 2. Controller

#### File: `app/Http/Controllers/Admin/SerahterimaController.php`

**Changes in 4 Methods**:

1. **storeBooking()** ✅
2. **updateBooking()** ✅
3. **storeKontrak()** ✅
4. **updateKontrak()** ✅

**Validation Updated**:
```php
// OLD ❌
'catatan' => 'nullable|string',

// NEW ✅
'catatan_keluar' => 'nullable|string',
'catatan_masuk' => 'nullable|string',
```

**Data Processing Updated**:
```php
$data = $request->only([
    // ... fields lainnya
    'catatan_keluar',  // ✅ NEW
    'catatan_masuk',   // ✅ NEW
]);
```

**Removed**: `'catatan'` dari validation & data processing ❌

---

## 🎨 Frontend Changes

### 1. Form Tambah/Edit Booking

#### File: `resources/views/admin/serahterima/index.blade.php`

**Location**: Modal `#modalBooking`

#### A. Data Kendaraan Keluar Section
**Added**:
```html
<div class="md:col-span-2">
    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Keluar</label>
    <textarea name="catatan_keluar" id="catatan_keluar_booking" rows="2"
        placeholder="Catatan saat kendaraan keluar..."
        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
</div>
```

#### B. Data Kendaraan Masuk Section (Hidden)
**Added**:
```html
<div class="md:col-span-2">
    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Masuk</label>
    <textarea name="catatan_masuk" id="catatan_masuk_booking" rows="2"
        placeholder="Catatan saat kendaraan masuk..."
        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
</div>
```

#### C. Standalone Catatan Section
**Removed**: ❌
```html
{{-- SECTION: CATATAN --}}
<div class="bg-gradient-to-r from-purple-50 to-purple-100 border border-purple-200 rounded-xl p-4">
    <h3>...</h3>
    <textarea name="catatan" id="catatan_booking">...</textarea>
</div>
```

---

### 2. Form Tambah/Edit Kontrak

#### Location: Modal `#modalKontrak`

**Changes**: Sama seperti form booking
- Catatan keluar di section "Data Kendaraan Keluar"
- Catatan masuk di section "Data Kendaraan Masuk" (hidden)
- Standalone catatan section dihapus

---

### 3. Data Attributes pada Edit Button

#### Booking Table Edit Button
**Updated**:
```html
<button class="btn-edit-booking"
    data-catatan_keluar="{{ $d->catatan_keluar }}"
    data-catatan_masuk="{{ $d->catatan_masuk }}"
    ...>
```

**Removed**: `data-catatan="{{ $d->catatan }}"` ❌

#### Kontrak Table Edit Button
**Updated**: Sama seperti booking button

---

### 4. JavaScript Edit Handlers

#### A. Edit Booking Handler
**Location**: Around line 828

**Updated**:
```javascript
document.querySelectorAll('.btn-edit-booking').forEach(btn => {
    btn.addEventListener('click', function () {
        // ... other fields
        document.getElementById('catatan_keluar_booking').value = this.dataset.catatan_keluar || '';
        document.getElementById('catatan_masuk_booking').value = this.dataset.catatan_masuk || '';
    });
});
```

**Removed**: `document.getElementById('catatan_booking').value = ...` ❌

---

#### B. Edit Kontrak Handler
**Location**: Around line 885

**Updated**: Sama seperti booking handler
```javascript
document.getElementById('catatan_keluar_kontrak').value = this.dataset.catatan_keluar || '';
document.getElementById('catatan_masuk_kontrak').value = this.dataset.catatan_masuk || '';
```

**Removed**: `document.getElementById('catatan_kontrak').value = ...` ❌

---

## 🎯 UI/UX Flow

### Workflow:
1. **Input Keluar**: User input data keluar + `catatan_keluar` (visible)
2. **Input Masuk**: Via edit, user input data masuk + `catatan_masuk` (hidden di form tambah, visible saat edit)

### Field Placement:
```
📦 Data Kendaraan Keluar (Blue Section)
   ├── Tanggal Keluar
   ├── Jam Keluar
   ├── Nama Penerima Keluar
   ├── Nama Penyerah Keluar
   ├── Indikator BBM Keluar
   └── 📝 Catatan Keluar ✅ NEW

🚫 Data Kendaraan Masuk (Green Section - HIDDEN)
   ├── Tanggal Masuk
   ├── Jam Masuk
   ├── Indikator BBM Masuk
   └── 📝 Catatan Masuk ✅ NEW

🚗 Kondisi & Detail Kendaraan (Amber Section)
   ├── Kilometer
   ├── No. Telepon
   └── Kondisi Kendaraan

❌ Catatan Tambahan (Purple Section) - REMOVED
```

---

## ✅ Checklist Implementasi

### Database
- [x] Migration dibuat: `2026_12_12_120000_replace_catatan_with_catatan_keluar_masuk.php`
- [ ] Migration dijalankan: `php artisan migrate`

### Backend
- [x] Model SerahterimaBook updated (fillable)
- [x] Model SerahterimaKontrak updated (fillable)
- [x] Controller storeBooking() updated (validation + data)
- [x] Controller updateBooking() updated (validation + data)
- [x] Controller storeKontrak() updated (validation + data)
- [x] Controller updateKontrak() updated (validation + data)

### Frontend - Form Booking
- [x] Tambah catatan_keluar di section keluar
- [x] Tambah catatan_masuk di section masuk (hidden)
- [x] Hapus standalone catatan section
- [x] Update edit button data-attributes
- [x] Update JavaScript edit handler

### Frontend - Form Kontrak
- [x] Tambah catatan_keluar di section keluar
- [x] Tambah catatan_masuk di section masuk (hidden)
- [x] Hapus standalone catatan section
- [x] Update edit button data-attributes
- [x] Update JavaScript edit handler

---

## 🚀 Testing Steps

1. **Test Form Tambah Booking**:
   - Buka form tambah serah terima booking
   - Pastikan field "Catatan Keluar" muncul di section biru (Data Keluar)
   - Pastikan field "Catatan Masuk" hidden
   - Pastikan standalone section catatan (purple) tidak ada
   - Isi form dan submit
   - Verify data tersimpan di database

2. **Test Form Edit Booking**:
   - Klik edit pada serah terima booking existing
   - Pastikan `catatan_keluar` dan `catatan_masuk` ter-populate dengan benar
   - Edit data dan submit
   - Verify perubahan tersimpan

3. **Test Form Tambah Kontrak**:
   - Sama seperti test booking

4. **Test Form Edit Kontrak**:
   - Sama seperti test booking

5. **Test Migration Rollback**:
   ```bash
   php artisan migrate:rollback --step=1
   ```
   - Verify column catatan kembali
   - Verify catatan_keluar & catatan_masuk terhapus

---

## 📊 Database Schema (After Migration)

### Table: `serahterima_book`
```sql
+------------------------+--------+----------+
| Column                 | Type   | Nullable |
+------------------------+--------+----------+
| catatan_keluar         | text   | YES      | ✅ NEW
| catatan_masuk          | text   | YES      | ✅ NEW
+------------------------+--------+----------+
```

### Table: `serahterima_kontrak`
```sql
+------------------------+--------+----------+
| Column                 | Type   | Nullable |
+------------------------+--------+----------+
| catatan_keluar         | text   | YES      | ✅ NEW
| catatan_masuk          | text   | YES      | ✅ NEW
+------------------------+--------+----------+
```

**Removed Column**: `catatan` ❌

---

## 🔄 Migration Commands

### Run Migration
```bash
# Run single migration
php artisan migrate

# Run with specific migration
php artisan migrate --path=/database/migrations/2026_12_12_120000_replace_catatan_with_catatan_keluar_masuk.php
```

### Rollback Migration
```bash
# Rollback last migration batch
php artisan migrate:rollback

# Rollback specific step
php artisan migrate:rollback --step=1

# Refresh all migrations (WARNING: drops all data)
php artisan migrate:fresh
```

### Check Migration Status
```bash
php artisan migrate:status
```

---

## 🎓 Key Benefits

1. **Separation of Concerns**: Catatan keluar dan masuk terpisah sesuai workflow
2. **Better UX**: User tidak bingung catatan untuk keluar atau masuk
3. **Data Integrity**: Catatan keluar/masuk tidak overwrite satu sama lain
4. **Cleaner UI**: Catatan terintegrasi dengan section keluar/masuk (tidak standalone)

---

## 📝 Notes

- Field `catatan_keluar` visible di form (section biru - keluar)
- Field `catatan_masuk` hidden di form tambah (section hijau - masuk hidden)
- Saat edit, kedua field bisa diisi
- Migration bersifat **destructive** (hapus column `catatan` lama)
- Pastikan backup database sebelum run migration di production

---

## 🔗 Related Files

### Database
- `database/migrations/2026_12_12_120000_replace_catatan_with_catatan_keluar_masuk.php`

### Models
- `app/Models/SerahterimaBook.php`
- `app/Models/SerahterimaKontrak.php`

### Controllers
- `app/Http/Controllers/Admin/SerahterimaController.php`

### Views
- `resources/views/admin/serahterima/index.blade.php`

---

**Last Updated**: 2026-12-12  
**Status**: ✅ Implementation Complete (Migration not yet run)
