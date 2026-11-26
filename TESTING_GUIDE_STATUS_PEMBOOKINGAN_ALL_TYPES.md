# 🧪 TESTING GUIDE: Status Pembookingan untuk Semua Tipe Rental

## 📋 PERUBAHAN YANG DILAKUKAN

### 1. Form Create (_form_multi_vehicle.blade.php)
- ✅ **BEFORE:** Include/Exclude hanya muncul untuk rental **HARIAN** dengan sopir
- ✅ **AFTER:** Include/Exclude muncul untuk **SEMUA tipe rental** (Harian, Bulanan, Tahunan) dengan sopir

### 2. Controller (RentalController.php)
- ✅ **BEFORE:** status_pembookingan hanya disimpan untuk rental harian
- ✅ **AFTER:** status_pembookingan disimpan untuk semua tipe rental dengan sopir

### 3. Detail Page (show.blade.php)
- ✅ **BEFORE:** Detail biaya sopir selalu ditampilkan
- ✅ **AFTER:** Detail biaya sopir **DI-HIDE** untuk rental **BULANAN/TAHUNAN + EXCLUDE**

---

## 🎯 TEST CASES

### TEST CASE #1: Form Create - Rental HARIAN dengan Sopir
**Expected:** ✅ Include/Exclude muncul (seperti sebelumnya)

**Steps:**
1. Buka halaman Rental → Klik "Tambah Rental"
2. Klik "Tambah Kendaraan"
3. Isi data kendaraan
4. **Pilih Tipe Rental: "Per Hari"**
5. **Pilih Status Kunci: "Dengan Sopir"**
6. Pilih sopir dari dropdown

**Expected Result:**
- ✅ Section "Status Pembookingan Sopir" **MUNCUL**
- ✅ Ada 2 pilihan radio button:
  - ⭕ **Include** (hijau) - "Biaya sopir masuk ke total"
  - ⭕ **Exclude** (kuning) - "Biaya sopir hanya laporan"

---

### TEST CASE #2: Form Create - Rental BULANAN dengan Sopir ⭐ NEW
**Expected:** ✅ Include/Exclude muncul (fitur baru)

**Steps:**
1. Buka halaman Rental → Klik "Tambah Rental"
2. Klik "Tambah Kendaraan"
3. Isi data kendaraan
4. **Pilih Tipe Rental: "Per Bulan"**
5. **Pilih Status Kunci: "Dengan Sopir"**
6. Pilih sopir dari dropdown

**Expected Result:**
- ✅ Section "Status Pembookingan Sopir" **MUNCUL**
- ✅ Ada 2 pilihan radio button:
  - ⭕ **Include** (hijau)
  - ⭕ **Exclude** (kuning)

---

### TEST CASE #3: Form Create - Rental TAHUNAN dengan Sopir ⭐ NEW
**Expected:** ✅ Include/Exclude muncul (fitur baru)

**Steps:**
1. Buka halaman Rental → Klik "Tambah Rental"
2. Klik "Tambah Kendaraan"
3. Isi data kendaraan
4. **Pilih Tipe Rental: "Per Tahun"**
5. **Pilih Status Kunci: "Dengan Sopir"**
6. Pilih sopir dari dropdown

**Expected Result:**
- ✅ Section "Status Pembookingan Sopir" **MUNCUL**
- ✅ Ada 2 pilihan radio button:
  - ⭕ **Include** (hijau)
  - ⭕ **Exclude** (kuning)

---

### TEST CASE #4: Form Create - Rental dengan Lepas Kunci
**Expected:** ❌ Include/Exclude TIDAK muncul

**Steps:**
1. Buka halaman Rental → Klik "Tambah Rental"
2. Klik "Tambah Kendaraan"
3. Isi data kendaraan
4. Pilih tipe rental apapun (Hari/Bulan/Tahun)
5. **Pilih Status Kunci: "Lepas Kunci"**

**Expected Result:**
- ❌ Section "Status Pembookingan Sopir" **TIDAK MUNCUL**
- ❌ Section "Data Sopir" juga tidak muncul

---

### TEST CASE #5: Simpan Rental BULANAN + Dengan Sopir + INCLUDE
**Expected:** ✅ Data tersimpan dengan status_pembookingan = 'include'

**Steps:**
1. Buat rental baru (Test Case #2)
2. Pilih **Include**
3. Submit form

**Expected Result:**
- ✅ Rental berhasil dibuat
- ✅ Di database, check field `status_pembookingan` = `'include'`
- ✅ Redirect ke halaman detail rental

**Database Check:**
```sql
SELECT id, no_rental, durasi_bulan, status_kunci, sopir_id, status_pembookingan 
FROM rentals 
WHERE id = [ID_RENTAL_BARU]
ORDER BY id DESC LIMIT 1;

-- Expected:
-- durasi_bulan: NOT NULL (misal: 3)
-- status_kunci: 'dengan_sopir'
-- sopir_id: NOT NULL
-- status_pembookingan: 'include'
```

---

### TEST CASE #6: Simpan Rental TAHUNAN + Dengan Sopir + EXCLUDE
**Expected:** ✅ Data tersimpan dengan status_pembookingan = 'exclude'

**Steps:**
1. Buat rental baru (Test Case #3)
2. Pilih **Exclude**
3. Submit form

**Expected Result:**
- ✅ Rental berhasil dibuat
- ✅ Di database, check field `status_pembookingan` = `'exclude'`

**Database Check:**
```sql
SELECT id, no_rental, durasi_tahun, status_kunci, sopir_id, status_pembookingan 
FROM rentals 
WHERE id = [ID_RENTAL_BARU]
ORDER BY id DESC LIMIT 1;

-- Expected:
-- durasi_tahun: NOT NULL (misal: 1)
-- status_kunci: 'dengan_sopir'
-- sopir_id: NOT NULL
-- status_pembookingan: 'exclude'
```

---

### TEST CASE #7: Detail Page - Rental HARIAN + EXCLUDE ⭐ NEW BEHAVIOR
**Expected:** ✅ Detail biaya sopir TETAP DITAMPILKAN (tidak di-hide)

**Steps:**
1. Buka detail rental HARIAN dengan status_pembookingan = 'exclude'
2. Scroll ke section "Data Biaya Sopir"

**Expected Result:**
- ✅ Section "Data Biaya Sopir" **TERLIHAT**
- ✅ Grid biaya (Zona, Bensin, Tol, Parkir, Makan) **TERLIHAT**
- ✅ Total Biaya Sopir **TERLIHAT**
- ✅ Form edit biaya sopir **TERLIHAT** (jika belum lunas)

**Reason:** Rental harian tetap menampilkan detail karena biaya per trip penting untuk tracking

---

### TEST CASE #8: Detail Page - Rental BULANAN + INCLUDE ⭐ NEW BEHAVIOR
**Expected:** ✅ Detail biaya sopir TETAP DITAMPILKAN

**Steps:**
1. Buka detail rental BULANAN dengan status_pembookingan = 'include'
2. Scroll ke section "Data Biaya Sopir"

**Expected Result:**
- ✅ Section "Data Biaya Sopir" **TERLIHAT**
- ✅ Grid biaya **TERLIHAT**
- ✅ Total Biaya Sopir **TERLIHAT**
- ✅ Form edit **TERLIHAT** (jika belum lunas)

---

### TEST CASE #9: Detail Page - Rental BULANAN + EXCLUDE ⭐ KEY TEST
**Expected:** ❌ Detail biaya sopir DI-HIDE, tampil pesan info

**Steps:**
1. Buka detail rental BULANAN dengan status_pembookingan = 'exclude'
2. Scroll ke section "Data Biaya Sopir"

**Expected Result:**
- ❌ Grid biaya (Zona, Bensin, Tol, Parkir, Makan) **TIDAK TERLIHAT**
- ❌ Total Biaya Sopir **TIDAK TERLIHAT**
- ❌ Form edit biaya sopir **TIDAK TERLIHAT**
- ✅ Tampil pesan **AMBER/KUNING** dengan teks:
  ```
  Status Pembookingan: EXCLUDE
  
  Untuk rental BULANAN dengan status Exclude, 
  detail biaya sopir tidak ditampilkan karena sifatnya 
  hanya untuk laporan internal.
  ```

**Visual:**
```
┌─────────────────────────────────────────────────────────┐
│ 📋 Data Biaya Sopir                        [Badge]      │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  ⚠️  Status Pembookingan: EXCLUDE                      │
│                                                         │
│  Untuk rental BULANAN dengan status Exclude,           │
│  detail biaya sopir tidak ditampilkan karena           │
│  sifatnya hanya untuk laporan internal.                │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

### TEST CASE #10: Detail Page - Rental TAHUNAN + EXCLUDE ⭐ KEY TEST
**Expected:** ❌ Detail biaya sopir DI-HIDE, tampil pesan info

**Steps:**
1. Buka detail rental TAHUNAN dengan status_pembookingan = 'exclude'
2. Scroll ke section "Data Biaya Sopir"

**Expected Result:**
- ❌ Grid biaya **TIDAK TERLIHAT**
- ❌ Total Biaya Sopir **TIDAK TERLIHAT**
- ❌ Form edit **TIDAK TERLIHAT**
- ✅ Tampil pesan AMBER dengan teks:
  ```
  Status Pembookingan: EXCLUDE
  
  Untuk rental TAHUNAN dengan status Exclude, 
  detail biaya sopir tidak ditampilkan karena sifatnya 
  hanya untuk laporan internal.
  ```

---

### TEST CASE #11: Toggle Tipe Rental di Form
**Expected:** ✅ Include/Exclude tetap muncul saat ganti tipe rental (jika dengan sopir)

**Steps:**
1. Buka form tambah rental → Tambah kendaraan
2. Pilih "Dengan Sopir" → Pilih sopir
3. Pilih "Per Hari" → ✅ Include/Exclude muncul
4. Ganti ke "Per Bulan" → ✅ Include/Exclude **TETAP MUNCUL**
5. Ganti ke "Per Tahun" → ✅ Include/Exclude **TETAP MUNCUL**
6. Ganti ke "Lepas Kunci" → ❌ Section sopir & include/exclude **HILANG**

---

## 🎯 SUMMARY MATRIX

| Tipe Rental | Status Kunci | Form: Include/Exclude? | Detail: Biaya Sopir (Exclude)? |
|-------------|-------------|----------------------|-------------------------------|
| **Harian** | Lepas Kunci | ❌ Tidak | N/A |
| **Harian** | Dengan Sopir | ✅ **Muncul** | ✅ **TAMPIL** (tetap perlu tracking) |
| **Bulanan** | Lepas Kunci | ❌ Tidak | N/A |
| **Bulanan** | Dengan Sopir + Include | ✅ **Muncul** | ✅ **TAMPIL** |
| **Bulanan** | Dengan Sopir + Exclude | ✅ **Muncul** | ❌ **HIDE** ⭐ NEW |
| **Tahunan** | Lepas Kunci | ❌ Tidak | N/A |
| **Tahunan** | Dengan Sopir + Include | ✅ **Muncul** | ✅ **TAMPIL** |
| **Tahunan** | Dengan Sopir + Exclude | ✅ **Muncul** | ❌ **HIDE** ⭐ NEW |

---

## 🐛 POTENTIAL ISSUES TO CHECK

### Issue #1: Required Validation
**Check:** Apakah radio button Include/Exclude required?

**Expected:** ✅ Yes, user WAJIB pilih salah satu

**Test:** Submit form tanpa pilih Include/Exclude → harus error validation

---

### Issue #2: Data Konsistensi
**Check:** Apakah status_pembookingan tersimpan di database?

**Test:** 
```sql
-- Setelah buat rental bulanan dengan exclude:
SELECT status_pembookingan FROM rentals WHERE id = [NEW_ID];
-- Expected: 'exclude'
```

---

### Issue #3: Badge di Header Section
**Check:** Apakah badge "Exclude/Include" muncul di header section "Data Biaya Sopir"?

**Expected:** ✅ Yes, tampil badge sesuai status

**Visual:**
```
📋 Data Biaya Sopir    [✓ Lunas] [⚠️ Exclude]
```

---

## 📝 CHECKLIST TESTING

### FORM CREATE
- [ ] Test Case #1: Harian + Sopir → Include/Exclude muncul
- [ ] Test Case #2: Bulanan + Sopir → Include/Exclude muncul ⭐
- [ ] Test Case #3: Tahunan + Sopir → Include/Exclude muncul ⭐
- [ ] Test Case #4: Lepas Kunci → Include/Exclude TIDAK muncul
- [ ] Test Case #5: Simpan Bulanan + Include → Sukses
- [ ] Test Case #6: Simpan Tahunan + Exclude → Sukses
- [ ] Test Case #11: Toggle tipe rental → Include/Exclude tetap muncul

### DETAIL PAGE
- [ ] Test Case #7: Harian + Exclude → Biaya sopir TAMPIL
- [ ] Test Case #8: Bulanan + Include → Biaya sopir TAMPIL
- [ ] Test Case #9: Bulanan + Exclude → Biaya sopir HIDE, pesan muncul ⭐
- [ ] Test Case #10: Tahunan + Exclude → Biaya sopir HIDE, pesan muncul ⭐

### POTENTIAL ISSUES
- [ ] Issue #1: Required validation berfungsi
- [ ] Issue #2: Data tersimpan di database
- [ ] Issue #3: Badge muncul di header (jika sudah implementasi badge)

---

## 🚀 QUICK TEST FLOW

### Flow 1: Rental Bulanan Exclude (MAIN FEATURE)
```
1. Buat Rental Baru
   → Pilih kendaraan
   → Tipe: Per Bulan, Durasi: 3
   → Dengan Sopir → Pilih sopir
   → Status Pembookingan: EXCLUDE ✓
   → Submit

2. Check Database
   → status_pembookingan = 'exclude' ✓

3. Buka Detail Page
   → Section "Data Biaya Sopir" ada
   → Detail biaya (zona, bensin, dll) TIDAK ADA ✓
   → Pesan amber "Status Pembookingan: EXCLUDE" muncul ✓
```

### Flow 2: Rental Tahunan Exclude (MAIN FEATURE)
```
1. Buat Rental Baru
   → Tipe: Per Tahun, Durasi: 1
   → Dengan Sopir + EXCLUDE
   → Submit

2. Buka Detail
   → Detail biaya sopir HIDE ✓
   → Pesan "TAHUNAN dengan status Exclude" muncul ✓
```

---

## ✅ SUCCESS CRITERIA

**Feature dianggap BERHASIL jika:**

1. ✅ Form create menampilkan Include/Exclude untuk **SEMUA tipe rental** (hari, bulan, tahun) dengan sopir
2. ✅ Data status_pembookingan tersimpan ke database
3. ✅ Detail page rental **bulanan exclude** tidak menampilkan detail biaya sopir
4. ✅ Detail page rental **tahunan exclude** tidak menampilkan detail biaya sopir
5. ✅ Detail page rental **harian exclude** TETAP menampilkan detail biaya sopir
6. ✅ Pesan info amber muncul untuk bulanan/tahunan exclude
7. ✅ Tidak ada error JavaScript di console
8. ✅ Tidak ada error PHP/Laravel

---

## 🎯 FILES MODIFIED

1. ✅ `resources/views/admin/rental/_form_multi_vehicle.blade.php`
   - Remove kondisi `tipe === 'hari'` dari `toggleSopirSection()`
   - Remove kondisi `tipe === 'hari'` dari `toggleDurasiFields()`

2. ✅ `app/Http/Controllers/Admin/RentalController.php`
   - Remove kondisi `&& $tipeRental === 'hari'` dari store method

3. ✅ `resources/views/admin/rental/show.blade.php`
   - Add kondisi `@if(!$shouldHideBiayaSopir)` untuk hide detail biaya sopir
   - Add pesan amber untuk bulanan/tahunan exclude

---

**Status:** Ready for Testing ✅  
**Last Updated:** 2026-11-12
