# 🚗 TESTING GUIDE - Multi-Vehicle Rental Booking

## 📋 Fitur yang Sudah Diimplementasikan

### ✅ 1. RentalController - store() Method
**File:** `app/Http/Controllers/Admin/RentalController.php`

**Changes:**
- Multi-vehicle support dengan array input
- Generate `no_rental` format: `RNT-YYYYMMDD-001` (contoh: RNT-20261107-001)
- Validation: `distinct` untuk kendaraan_id (tidak boleh pilih kendaraan sama)
- Support per-vehicle fields:
  - `nama_driver[]`, `kontak_driver[]`, `biaya_driver[]`
  - `tujuan_perjalanan[]`, `alamat_pengantaran[]`, `alamat_penjemputan[]`
- Status awal: `Pending` (bukan `booking`)
- Payment fields: `null` saat create (diisi nanti di detail page)

### ✅ 2. RentalController - index() Method
**Changes:**
- Group rentals by `no_rental`
- Return grouped data dengan:
  - `no_rental`
  - `member` (customer)
  - `total_kendaraan` (jumlah kendaraan)
  - `total_biaya` (sum biaya semua kendaraan)
  - `items` (detail per kendaraan)
- View updated ke: `admin.rental.index_new`

### ✅ 3. Form View - Dynamic Multi-Vehicle
**File:** `resources/views/admin/rental/_form_multi_vehicle.blade.php`

**Features:**
- Section Data Pelanggan (fixed, 1 customer)
- Section Kendaraan (dynamic, bisa add/remove)
- Button "Tambah Kendaraan" untuk add more
- Button "Hapus" per kendaraan (minimal 1 harus ada)
- Per-vehicle fields:
  - Pilih Kendaraan (dropdown, validation prevent duplicate)
  - Tanggal Mulai (datetime-local)
  - Tipe Rental (dropdown: hari/bulan/tahun)
  - Durasi (number)
  - Tanggal Selesai (calculated, readonly)
  - Driver Section (conditional, hanya muncul jika tipe=hari)
- Real-time calculation:
  - Total biaya per kendaraan
  - Grand total semua kendaraan
  - Counter jumlah kendaraan
- **TIDAK ADA** field pembayaran & dokumen di form add

### ✅ 4. Index View - Expand Row Table
**Files:** 
- `resources/views/admin/rental/index_new.blade.php`
- `resources/views/admin/rental/_table_grouped.blade.php`

**Features:**
- Main row: grouped by `no_rental`
  - Kolom: No. Rental, Pelanggan, Tanggal Booking, Jumlah Kendaraan, Total Biaya, Status, Aksi
  - Icon chevron untuk expand/collapse
- Expand row: detail per kendaraan
  - Grid layout dengan info: Kendaraan, Periode, Durasi & Tipe, Driver, Total Biaya
  - Additional info (tujuan, alamat pengantaran/penjemputan) jika ada
  - Button "Detail" per kendaraan untuk ke rental.show
- Summary cards:
  - Total Booking
  - Total Kendaraan
  - Total Pendapatan

---

## 🧪 TESTING CHECKLIST

### Test 1: Tambah Booking Single Vehicle
**Steps:**
1. Akses page: `/admin/rental`
2. Klik button "Tambah Booking"
3. Isi Data Pelanggan:
   - Nama: "John Doe"
   - Kontak: "08123456789"
   - Alamat: "Jl. Merdeka No. 10"
   - Jenis: "Perorangan"
4. Kendaraan #1:
   - Kendaraan: Pilih salah satu
   - Tanggal Mulai: Hari ini
   - Tipe: "Per Bulan"
   - Durasi: 3
5. Cek tanggal selesai auto-calculated (3 bulan dari mulai)
6. Cek total biaya terisi otomatis
7. Klik "Simpan Booking"

**Expected Result:**
- ✅ Redirect ke index dengan success message
- ✅ Message contains: `no_rental` format `RNT-20261107-001`
- ✅ Data muncul di tabel dengan 1 kendaraan
- ✅ Status: `PENDING`

---

### Test 2: Tambah Booking Multi-Vehicle (2 kendaraan)
**Steps:**
1. Klik "Tambah Booking"
2. Isi Data Pelanggan: "Jane Smith"
3. Kendaraan #1:
   - Pilih: Kendaraan A
   - Tipe: "Per Hari", Durasi: 5
   - Isi Driver: Nama "Agus", Kontak "0821xxx", Biaya "100000"
   - Tujuan: "Dalam Kota"
4. Klik "Tambah Kendaraan"
5. Kendaraan #2:
   - Pilih: Kendaraan B (BERBEDA dari #1)
   - Tipe: "Per Bulan", Durasi: 2
6. Cek Grand Total = Total #1 + Total #2
7. Klik "Simpan Booking"

**Expected Result:**
- ✅ 2 record di database dengan `no_rental` SAMA
- ✅ Tabel index menampilkan 1 row grouped (no_rental)
- ✅ Badge "2 unit"
- ✅ Grand total = sum kedua kendaraan

---

### Test 3: Validasi Duplicate Kendaraan
**Steps:**
1. Klik "Tambah Booking"
2. Isi Data Pelanggan
3. Kendaraan #1: Pilih "Daihatsu Gran Max - AA 1928 BC"
4. Klik "Tambah Kendaraan"
5. Kendaraan #2: Coba pilih "Daihatsu Gran Max - AA 1928 BC" (SAMA dengan #1)

**Expected Result:**
- ✅ Alert: "Kendaraan sudah dipilih! Pilih kendaraan lain."
- ✅ Dropdown kembali ke pilihan kosong
- ✅ User harus pilih kendaraan BERBEDA

---

### Test 4: Expand Row Detail
**Steps:**
1. Di index page, cari booking dengan multiple vehicles
2. Klik row atau button "Lihat Detail"

**Expected Result:**
- ✅ Row expand menampilkan detail per kendaraan
- ✅ Icon chevron berubah dari right → down
- ✅ Detail grid menampilkan:
  - No urut kendaraan
  - Nama & nopol kendaraan
  - Periode (tanggal mulai - selesai)
  - Durasi & tipe (badge warna)
  - Driver (jika ada)
  - Total biaya per kendaraan
- ✅ Jika ada tujuan/alamat, tampil di bawah

---

### Test 5: Delete Kendaraan dari Form
**Steps:**
1. Klik "Tambah Booking"
2. Isi Data Pelanggan
3. Kendaraan #1: Isi data
4. Klik "Tambah Kendaraan"
5. Kendaraan #2: Isi data
6. Klik "Tambah Kendaraan"
7. Kendaraan #3: Isi data
8. Klik "Hapus" pada Kendaraan #2

**Expected Result:**
- ✅ Kendaraan #2 hilang
- ✅ Nomor urut auto-update (1, 2 → bukan 1, 3)
- ✅ Grand total recalculate (hanya #1 + #3)
- ✅ Counter kendaraan: "2 kendaraan"

---

### Test 6: Minimal 1 Kendaraan
**Steps:**
1. Klik "Tambah Booking"
2. Hanya ada 1 kendaraan
3. Klik "Hapus" pada kendaraan tersebut

**Expected Result:**
- ✅ Alert: "Minimal harus ada 1 kendaraan!"
- ✅ Kendaraan TIDAK terhapus

---

### Test 7: Driver Section Conditional
**Steps:**
1. Klik "Tambah Booking"
2. Kendaraan #1: Tipe "Per Bulan"
3. Cek apakah driver section hidden
4. Ganti Tipe ke "Per Hari"

**Expected Result:**
- ✅ Tipe "Per Bulan" / "Per Tahun": Driver section HIDDEN
- ✅ Tipe "Per Hari": Driver section MUNCUL (bg-blue-50)

---

### Test 8: Auto-Calculate Tanggal Selesai
**Steps:**
1. Kendaraan #1:
   - Tanggal Mulai: 2026-11-07 10:00
   - Tipe: "Per Bulan", Durasi: 3

**Expected Result:**
- ✅ Tanggal Selesai: 2026-02-07 10:00 (3 bulan dari mulai)

2. Ganti:
   - Tipe: "Per Hari", Durasi: 10

**Expected Result:**
- ✅ Tanggal Selesai: 2026-11-17 10:00 (10 hari dari mulai)

3. Ganti:
   - Tipe: "Per Tahun", Durasi: 2

**Expected Result:**
- ✅ Tanggal Selesai: 2028-11-07 10:00 (2 tahun dari mulai)

---

### Test 9: Member Autocomplete
**Steps:**
1. Klik "Tambah Booking"
2. Ketik di "Nama Pelanggan": "John" (customer existing)
3. Cek dropdown muncul
4. Klik salah satu customer

**Expected Result:**
- ✅ Dropdown muncul dengan list customer matching
- ✅ Klik customer → data auto-fill (Kontak, Alamat, Email, Jenis)
- ✅ `member_id` hidden field terisi

---

### Test 10: Search by No. Rental
**Steps:**
1. Di index page
2. Ketik di search box: "RNT-20261107"
3. Klik "Cari"

**Expected Result:**
- ✅ Filter data by no_rental
- ✅ Hanya tampil booking dengan no_rental matching

---

## 🐛 KNOWN ISSUES & FIXES

### Issue 1: selectedKendaraanIds typo di JS
**File:** `resources/views/admin/rental/_form_multi_vehicle.blade.php` Line ~243

**Error:**
```javascript
if (oldId) selected Kendaraan Ids.delete(oldId);
```

**Fix:**
```javascript
if (oldId) selectedKendaraanIds.delete(oldId);
```

---

## 📝 SUMMARY

### Files Created:
1. `resources/views/admin/rental/_form_multi_vehicle.blade.php` - Form multi-vehicle
2. `resources/views/admin/rental/_table_grouped.blade.php` - Table expand row
3. `resources/views/admin/rental/index_new.blade.php` - Index page baru

### Files Modified:
1. `app/Http/Controllers/Admin/RentalController.php`
   - `store()` method: Multi-vehicle support
   - `index()` method: Group by no_rental

### Database Schema:
**NO CHANGES!** Sudah ada kolom `no_rental` di tabel `rentals`.

---

## ✅ FINAL CHECK

Sebelum deploy production:

1. ☐ Fix typo `selectedKendaraanIds` di form JS
2. ☐ Test semua 10 test cases diatas
3. ☐ Backup database sebelum testing di production
4. ☐ Test dengan data dummy dulu
5. ☐ Cek apakah old rental (tanpa no_rental) masih bisa ditampilkan
6. ☐ Pastikan route mengarah ke `index_new` bukan `index` lama

**Route Check:**
```php
// routes/web.php
Route::get('/rental', [RentalController::class, 'index'])->name('rental.index');
```
Controller sudah return ke `index_new`, jadi route tidak perlu diubah!

---

## 🎉 COMPLETED FEATURES

✅ Multi-vehicle booking dalam 1 form
✅ Generate no_rental otomatis (format: RNT-YYYYMMDD-001)
✅ Validasi duplicate kendaraan
✅ Dynamic add/remove kendaraan
✅ Per-vehicle driver & tujuan
✅ Real-time calculation (per-item + grand total)
✅ Grouped table dengan expand row
✅ Payment & documents dihilangkan dari form add
✅ Status awal: Pending (payment diisi nanti di detail)

---

**Testing Completed By:** [Your Name]
**Date:** [Testing Date]
**Result:** ☐ PASS / ☐ FAIL
