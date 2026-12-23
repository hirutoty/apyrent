# ✅ SUMMARY: Rename `harga_sewa_per_bulan` → `harga_sewa_per_bulan`

## 📋 **Status: COMPLETED**

Tanggal: 23 Desember 2026
Task: Rename kolom `harga_sewa_per_bulan` menjadi `harga_sewa_per_bulan` di seluruh codebase

---

## 🎯 **Alasan Perubahan**

**MASALAH:**
- Kolom `harga_sewa_per_bulan` di tabel `kendaraan` **SEBENARNYA menyimpan harga per BULAN**, bukan per jam
- Naming yang misleading menyebabkan kebingungan developer
- Inkonsistensi antara nama kolom dengan penggunaannya di kode

**SOLUSI:**
- Rename kolom database dari `harga_sewa_per_bulan` → `harga_sewa_per_bulan`
- Update semua reference di Models, Controllers, Views, dan Dokumentasi

---

## 📁 **FILE YANG DIUPDATE**

### **1. DATABASE MIGRATION** ✅
- `database/migrations/2026_05_09_070800_create_kendaraans_table.php`
  - Line 48: `harga_sewa_per_bulan` → `harga_sewa_per_bulan`

### **2. MODELS** ✅
- `app/Models/Kendaraan.php`
  - Line 49 (fillable): `harga_sewa_per_bulan` → `harga_sewa_per_bulan`
  - Line 174 (casts): `harga_sewa_per_bulan` → `harga_sewa_per_bulan`

- `app/Models/Rental.php`
  - Line 148: `$k->harga_sewa_per_bulan` → `$k->harga_sewa_per_bulan`

### **3. CONTROLLERS** ✅

#### **A. KendaraanController.php**
- Line 221: `harga_sewa_per_bulan` → `harga_sewa_per_bulan` (store method)
- Line 310: `harga_sewa_per_bulan` → `harga_sewa_per_bulan` (update method)

#### **B. RentalController.php**
- Line 613: `harga_sewa_per_bulan` → `harga_sewa_per_bulan` (manual kendaraan input)
- Line 672: `harga_sewa_per_bulan` → `harga_sewa_per_bulan` (hitung biaya bulanan)
- Line 673: `harga_sewa_per_bulan` → `harga_sewa_per_bulan` (hitung biaya tahunan)

#### **C. InvPenawaranController.php**
- Line 71: `harga_sewa_per_bulan` → `harga_sewa_per_bulan` (kendaraan JSON)

### **4. VIEWS (BLADE TEMPLATES)** ✅

#### **A. resources/views/admin/kendaraan/index.blade.php**
- Line 605-607: Input field `name="harga_sewa_per_bulan"` → `name="harga_sewa_per_bulan"`
- Line 912-913: Edit modal field `name="harga_sewa_per_bulan"` → `name="harga_sewa_per_bulan"`
- Line 1603: JavaScript fields array

#### **B. resources/views/admin/kendaraan/show.blade.php**
- Line 340: data attribute `data-harga_jam` → `data-harga_bulan`
- Line 375: data attribute `data-harga_sewa_per_bulan` → `data-harga_sewa_per_bulan`
- Line 926-927: Input field (create modal)
- Line 1178-1179: Input field (edit modal)
- Line 1805: JavaScript fields array

#### **C. resources/views/admin/rental/invoice.blade.php**
- Line 153, 159, 162: `harga_sewa_per_bulan` → `harga_sewa_per_bulan`

### **5. COMPILED VIEWS (storage/framework/views)** ✅
- `storage/framework/views/9ae6e3ec04b7d53bec18ecb16f3b4de5.php` (kendaraan/show compiled)
- `storage/framework/views/a581fcb95b0e7ef578c66244d81c0ed4.php` (kendaraan/index compiled)

### **6. SEEDERS** ✅
- `database/seeders/TestRentalSeeder.php`
  - Line 104: `harga_sewa_per_bulan` → `harga_sewa_per_bulan`

### **7. DOKUMENTASI FILES** ✅
- `BOOKING_FLOW_ANALYSIS.md`
  - Line 108: Struktur tabel
  - Line 132: Key points (removed bug warning)
  - Line 299: Contoh kalkulasi
  - Line 1213-1223: Problem section (updated to resolved)
  - Line 1406: Issues priority table
  - Line 1422: Inconsistent naming section
  - Line 1449: Phase 3 roadmap

- `ANALISIS_FORM_TAMBAH_RENTAL_MANUAL_KENDARAAN.md`
  - Line 33, 51, 64, 137: Default values dan struktur

- `CHANGELOG_TIPE_RENTAL_BIAYA.md`
  - Line 94-95, 136-137: Contoh kalkulasi

- `QUICK_START_TIPE_RENTAL.md`
  - Line 87, 102, 134-135: Rate auto-fill examples

- `BOOKING_FLOW_COMPLETE_ANALYSIS.md`
  - Line 51, 205, 207: Struktur dan kalkulasi

- `COMMANDS_TIPE_RENTAL.md`
  - Line 158, 372-373: SQL queries dan mapping

- `CHANGELOG_PENAWARAN_PRICE_FROM_RENTAL.md`
  - Line 199-200: Penawaran price calculation

---

## 🔧 **CARA MENJALANKAN MIGRATION**

Karena Anda akan `migrate:fresh`, tidak perlu migration terpisah. Cukup:

```bash
# 1. Backup database dulu (PENTING!)
php artisan db:backup  # atau manual backup

# 2. Drop & recreate database
php artisan migrate:fresh --seed

# 3. Verify hasil
php artisan tinker
>>> \App\Models\Kendaraan::first()
>>> # Check kolom harga_sewa_per_bulan ada
```

---

## ✅ **VERIFICATION CHECKLIST**

### **Database:**
- [ ] Kolom `harga_sewa_per_bulan` ada di tabel `kendaraan`
- [ ] Kolom `harga_sewa_per_bulan` sudah tidak ada

### **Code:**
- [x] Semua reference di Models sudah diupdate
- [x] Semua reference di Controllers sudah diupdate
- [x] Semua reference di Views sudah diupdate
- [x] Semua reference di Seeders sudah diupdate

### **UI:**
- [x] Form input label sudah benar ("Harga Sewa / Bulan")
- [x] Field name sudah benar (`name="harga_sewa_per_bulan"`)
- [x] JavaScript array fields sudah diupdate

### **Dokumentasi:**
- [x] Semua markdown files sudah diupdate
- [x] Comment di kode sudah dihapus

---

## 🔍 **TESTING PLAN**

Setelah migration, test:

1. **Create Kendaraan Baru**
   - Isi form → input harga sewa per bulan
   - Save → check database value

2. **Edit Kendaraan Existing**
   - Open edit modal
   - Verify field terpopulate dengan benar
   - Save changes

3. **Create Rental Bulanan**
   - Pilih kendaraan
   - Verify rate auto-fill dari `harga_sewa_per_bulan`
   - Check kalkulasi total

4. **Create Rental Tahunan**
   - Verify rate = `harga_sewa_per_bulan × 12`

5. **Invoice Generation**
   - Generate invoice untuk rental bulanan/tahunan
   - Verify harga satuan correct

---

## 📊 **IMPACT ANALYSIS**

### **Breaking Changes:**
- ❌ Database schema change (kolom direnamed)
- ❌ API response structure (jika ada API yang expose field ini)

### **Non-Breaking:**
- ✅ Frontend logic tetap sama
- ✅ Kalkulasi biaya tetap sama
- ✅ User experience tidak berubah

### **Benefits:**
- ✅ Code clarity meningkat
- ✅ Maintainability lebih baik
- ✅ No more confusion untuk developer baru

---

## 🚨 **CATATAN PENTING**

1. **Backup Database Mandatory:**
   ```bash
   mysqldump -u root -p apyrent2 > backup_before_rename_$(date +%Y%m%d).sql
   ```

2. **Migration Fresh:**
   - Karena ini rename di migration file yang sudah ada
   - HARUS menggunakan `migrate:fresh` bukan `migrate`
   - Semua data lama akan hilang (pastikan sudah backup!)

3. **Production Deployment:**
   - Jika sudah ada data production, perlu migration terpisah:
   ```sql
   ALTER TABLE kendaraan 
   CHANGE COLUMN harga_sewa_per_bulan harga_sewa_per_bulan BIGINT NOT NULL DEFAULT 0;
   ```

4. **Cache Clear:**
   ```bash
   php artisan cache:clear
   php artisan view:clear
   php artisan config:clear
   php artisan route:clear
   ```

---

## ✨ **NEXT STEPS**

1. Run `php artisan migrate:fresh --seed`
2. Test semua fitur yang terkait kendaraan & rental
3. Verify UI di browser
4. Update API documentation (jika ada)
5. Inform team tentang perubahan ini

---

## 👨‍💻 **Developer Notes**

**Before:**
```php
// ❌ Misleading - actually monthly rate
$kendaraan->harga_sewa_per_bulan
```

**After:**
```php
// ✅ Clear - monthly rate
$kendaraan->harga_sewa_per_bulan
```

**Kalkulasi:**
```php
match($tipeRental) {
    'harian'  => $kendaraan->harga_sewa_per_hari,
    'bulanan' => $kendaraan->harga_sewa_per_bulan,  // ✅ Clear!
    'tahunan' => $kendaraan->harga_sewa_per_bulan * 12,
}
```

---

**Status:** ✅ **READY FOR MIGRATE:FRESH**

Semua file sudah diupdate. Tinggal jalankan migration dan test!
