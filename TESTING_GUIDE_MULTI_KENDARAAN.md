# 🧪 TESTING GUIDE - MULTI-KENDARAAN BOOKING FORM

## 📋 **PRE-REQUISITES**

### **1. Database Setup**
Pastikan migration `no_rental` sudah dijalankan:
```bash
php artisan migrate
```

### **2. Test Data**
Pastikan ada minimal 3 kendaraan di database:
```sql
SELECT id, merk, nopol, status_kendaraan, harga_sewa_per_hari, harga_sewa_per_bulan 
FROM kendaraan 
WHERE status_kendaraan = 'tersedia'
LIMIT 5;
```

### **3. Clear Cache (jika perlu)**
```bash
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

---

## 🎯 **TEST SCENARIOS**

### **TEST 1: Form Modal Open/Close**

#### **Steps:**
1. Buka halaman `/rental` di browser
2. Klik tombol **"Tambah Rental"** (pojok kanan atas)
3. ✅ Modal harus muncul dengan judul "Tambah Rental"
4. ✅ Form sudah ada 1 row kendaraan (default)
5. Klik tombol **"Batal"** atau icon **X**
6. ✅ Modal harus tertutup

#### **Expected Result:**
- Modal muncul smooth dengan backdrop blur
- Form kosong dengan 1 row kendaraan default
- Modal tertutup tanpa error

---

### **TEST 2: Data Pelanggan - Autocomplete**

#### **Steps:**
1. Buka modal "Tambah Rental"
2. Ketik nama pelanggan yang sudah ada di database
3. ✅ Dropdown autocomplete muncul dengan suggestions
4. Klik salah satu suggestion
5. ✅ Field kontak, alamat, email auto-terisi
6. ✅ Hidden field `member_id` terisi

#### **Test Case A: Existing Customer**
```
Input: "PT ABC" (existing)
Expected: Autocomplete shows "PT ABC", auto-fill kontak/alamat
```

#### **Test Case B: New Customer**
```
Input: "Budi Santoso" (new)
Expected: No autocomplete, manual fill required
```

#### **Expected Result:**
- Autocomplete works smoothly
- Data auto-fill untuk existing customer
- Manual input untuk new customer

---

### **TEST 3: Add/Remove Kendaraan Rows**

#### **Steps:**
1. Buka modal
2. Klik tombol **"Tambah Kendaraan"** (hijau, pojok kanan)
3. ✅ Row baru muncul dengan label "Kendaraan #2"
4. ✅ Dropdown kendaraan di row baru kosong
5. Tambah 2 row lagi (total 4 rows)
6. Klik tombol **"Hapus"** pada row ke-2
7. ✅ Row ke-2 hilang
8. ✅ Label row otomatis update ("Kendaraan #1, #2, #3")
9. Coba hapus semua row sampai tinggal 1
10. ✅ Tombol "Hapus" disabled/hidden pada row terakhir

#### **Expected Result:**
- Bisa tambah row unlimited
- Bisa hapus row (kecuali terakhir)
- Label auto-update
- Minimal 1 row always exist

---

### **TEST 4: Prevent Duplicate Kendaraan Selection**

#### **Steps:**
1. Tambah 2 row kendaraan
2. Di row #1, pilih kendaraan "Avanza - AA 1234 BC"
3. ✅ Di row #2, kendaraan "Avanza - AA 1234 BC" disabled (greyed out)
4. Pilih kendaraan lain di row #2
5. Tambah row #3
6. ✅ Kedua kendaraan yang sudah dipilih disabled di row #3

#### **Expected Result:**
- Kendaraan yang sudah dipilih disabled di row lain
- Tidak bisa double booking kendaraan yang sama
- Select dropdown auto-update saat ada perubahan

---

### **TEST 5: Date Picker with Blocked Dates**

#### **Steps:**
1. Buat rental baru (via form lama atau database) dengan:
   - Kendaraan: Avanza - AA 1234 BC
   - Tanggal: 2026-11-15 s/d 2026-11-20
2. Refresh halaman rental, buka modal "Tambah Rental"
3. Pilih kendaraan "Avanza - AA 1234 BC"
4. Klik field "Tanggal Mulai"
5. ✅ Flatpickr calendar muncul
6. ✅ Tanggal 15-20 November **merah/disabled dengan line-through**
7. Coba klik tanggal 16 November
8. ✅ Tidak bisa dipilih (disabled)
9. Pilih tanggal 10 November (available)
10. ✅ Tanggal terisi dengan format "2026-11-10"

#### **Expected Result:**
- Flatpickr shows calendar
- Blocked dates tampil merah dengan strikethrough
- Tidak bisa klik blocked dates
- Available dates bisa dipilih normal

---

### **TEST 6: Tipe Rental & Auto-Calculate**

#### **Scenario A: Per Bulan (Default)**

**Steps:**
1. Pilih kendaraan dengan `harga_sewa_per_bulan = 5,000,000`
2. Tanggal mulai: 2026-11-10
3. Tipe rental: **Per Bulan** (active by default - biru)
4. Durasi: **3** bulan
5. ✅ Tanggal selesai: **2027-02-10** (auto-calculate)
6. ✅ Biaya dasar: **Rp 15,000,000** (3 × 5jt)

#### **Scenario B: Per Hari**

**Steps:**
1. Klik tombol **"Hari"**
2. ✅ Label berubah "Durasi (hari)"
3. ✅ Tombol "Hari" jadi biru (active)
4. Input durasi: **7** hari
5. ✅ Tanggal selesai: **2026-11-17** (10 + 7 hari)
6. ✅ Biaya dasar: **Rp 700,000** (7 × 100rb, asumsi harga_per_hari = 100rb)

#### **Scenario C: Per Tahun**

**Steps:**
1. Klik tombol **"Tahun"**
2. ✅ Label berubah "Durasi (tahun)"
3. Input durasi: **2** tahun
4. ✅ Tanggal selesai: **2028-11-10** (10 Nov 2026 + 2 tahun)
5. ✅ Biaya dasar: **Rp 120,000,000** (2 × 12 × 5jt)

#### **Expected Result:**
- Button toggle works (only 1 active at time)
- Label update sesuai tipe
- Tanggal selesai auto-calculate accurate
- Biaya dasar auto-calculate accurate

---

### **TEST 7: Multi-Kendaraan Calculation & Summary**

#### **Steps:**
1. Tambah 3 row kendaraan
2. **Row #1:**
   - Kendaraan: Avanza (Rp 5,000,000/bulan)
   - Tanggal: 10 Nov - 3 bulan
   - Biaya: Rp 15,000,000
3. **Row #2:**
   - Kendaraan: Innova (Rp 7,000,000/bulan)
   - Tanggal: 10 Nov - 2 bulan
   - Biaya: Rp 14,000,000
4. **Row #3:**
   - Kendaraan: Alphard (Rp 12,000,000/bulan)
   - Tanggal: 15 Nov - 1 bulan
   - Biaya: Rp 12,000,000
5. ✅ **Summary Section:**
   - Total Kendaraan: **3**
   - Biaya Dasar: **Rp 41,000,000**
   - Total Biaya: **Rp 41,000,000**

#### **Expected Result:**
- Summary auto-update setiap ada perubahan
- Total kendaraan = jumlah row
- Total biaya = sum dari semua biaya_dasar

---

### **TEST 8: Form Validation**

#### **Test Case A: Empty Pelanggan**

**Steps:**
1. Kosongkan field "Nama Pelanggan"
2. Isi semua kendaraan lengkap
3. Klik "Simpan Booking"
4. ✅ Browser validation error: "Nama Pelanggan wajib diisi"

#### **Test Case B: Empty Kendaraan**

**Steps:**
1. Isi data pelanggan lengkap
2. Biarkan dropdown kendaraan kosong ("-- Pilih Kendaraan --")
3. Klik "Simpan Booking"
4. ✅ Browser validation error: "Kendaraan wajib dipilih"

#### **Test Case C: Empty Tanggal**

**Steps:**
1. Isi semua field kecuali tanggal mulai
2. Klik "Simpan Booking"
3. ✅ Browser validation error: "Tanggal Mulai wajib diisi"

#### **Test Case D: Zero Kendaraan**

**Steps:**
1. Hapus semua row kendaraan (tidak seharusnya bisa, tapi coba force via console)
2. Klik "Simpan Booking"
3. ✅ JavaScript alert: "Minimal 1 kendaraan harus ditambahkan!"

#### **Expected Result:**
- Browser HTML5 validation works
- JavaScript custom validation works
- User tidak bisa submit form incomplete

---

### **TEST 9: Form Submit & Server Response**

#### **Steps:**
1. Isi form dengan 2 kendaraan:
   - **Kendaraan #1:** Avanza, 10 Nov, 3 bulan
   - **Kendaraan #2:** Innova, 10 Nov, 2 bulan
2. Klik "Simpan Booking"
3. ✅ Button disabled + text "Menyimpan..." + spinner icon
4. ✅ Server redirect ke `/rental` index
5. ✅ Success message: "Berhasil membuat booking dengan No. Rental: RNT-2611-0001"

#### **Check Database:**
```sql
SELECT id, no_rental, kendaraan_id, tanggal_mulai, tanggal_selesai, status, biaya_dasar
FROM rentals
WHERE no_rental = 'RNT-2611-0001'
ORDER BY id;
```

**Expected:**
- 2 rows dengan `no_rental` sama
- `status = 'booking'`
- `status_pembayaran = 'belum_bayar'`
- Tanggal & biaya sesuai input

#### **Check Kendaraan Status:**
```sql
SELECT id, nopol, status_kendaraan
FROM kendaraan
WHERE id IN (1, 2);
```

**Expected:**
- `status_kendaraan = 'tersedia'` (TETAP tersedia, belum disewa!)

---

### **TEST 10: Conflict Detection (Backend)**

#### **Steps:**
1. Buat booking pertama:
   - Kendaraan: Avanza (#1)
   - Tanggal: 10-20 Nov 2026
2. Submit ✅ Success
3. Buat booking kedua (conflict):
   - Kendaraan: Avanza (#1) - **SAMA**
   - Tanggal: 15-25 Nov 2026 - **OVERLAP!**
4. Submit
5. ✅ Error message: "Kendaraan Avanza (AA 1234 BC) sudah dibooking di tanggal tersebut"
6. ✅ Redirect back to form dengan data tetap terisi (via `withInput()`)

#### **Test Overlap Cases:**

| Existing Booking | New Request | Expected |
|------------------|-------------|----------|
| 10-20 Nov | 15-25 Nov | ❌ Conflict (overlap) |
| 10-20 Nov | 5-12 Nov | ❌ Conflict (start overlap) |
| 10-20 Nov | 18-25 Nov | ❌ Conflict (end overlap) |
| 10-20 Nov | 5-25 Nov | ❌ Conflict (wrap around) |
| 10-20 Nov | 21-30 Nov | ✅ OK (no overlap) |
| 10-20 Nov | 1-9 Nov | ✅ OK (no overlap) |

#### **Expected Result:**
- Backend validation detects all overlap cases
- Clear error message with kendaraan details
- Form data preserved (no data loss)

---

## 🐛 **COMMON ISSUES & TROUBLESHOOTING**

### **Issue 1: Modal tidak muncul**

**Symptoms:**
- Klik "Tambah Rental" tidak ada response
- Console error: "openModal is not defined"

**Solution:**
```javascript
// Check in browser console:
console.log(typeof openModal); // Should be "function"

// If undefined, check if script loaded:
console.log(kendaraanData); // Should show array of kendaraan
```

---

### **Issue 2: Flatpickr tidak tampil**

**Symptoms:**
- Klik field tanggal, tidak ada calendar popup
- Console error: "flatpickr is not defined"

**Solution:**
1. Check CDN loaded:
```html
<!-- In browser dev tools → Network tab -->
flatpickr.min.css - Status 200 ✅
flatpickr.js - Status 200 ✅
```

2. Force reload:
```
Ctrl + Shift + R (hard refresh)
```

---

### **Issue 3: Blocked dates tidak merah**

**Symptoms:**
- Flatpickr muncul tapi tanggal blocked tidak tampil beda
- Semua tanggal bisa diklik

**Solution:**
1. Check CSS loaded:
```css
/* Should exist in <style> tag */
.flatpickr-day.disabled {
    background: #fee2e2 !important;
    color: #dc2626 !important;
}
```

2. Check bookedDates variable:
```javascript
console.log(bookedDates);
// Output: {"1": [{"mulai": "2026-11-15", "selesai": "2026-11-20"}], ...}
```

---

### **Issue 4: Kendaraan dropdown kosong**

**Symptoms:**
- Dropdown "-- Pilih Kendaraan --" tapi tidak ada pilihan
- Atau error: "kendaraanData is not defined"

**Solution:**
1. Check controller passing data:
```php
// In RentalController@index
return view('admin.rental.index', [
    'kendaraans' => Kendaraan::all(), // ✅ Must exist
    'bookedDates' => $bookedDates,
]);
```

2. Check in browser console:
```javascript
console.log(kendaraanData);
// Should show: [{id: 1, merk: "Avanza", nopol: "AA 1234 BC", ...}, ...]
```

---

### **Issue 5: Submit button tidak disabled**

**Symptoms:**
- Klik "Simpan Booking" multiple times
- Double submit ke server

**Solution:**
Add to form submit handler:
```javascript
document.getElementById('rentalStoreForm').addEventListener('submit', function(e) {
    const btnSubmit = document.getElementById('btnSubmit');
    btnSubmit.disabled = true; // ← Prevent double submit
    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
});
```

---

### **Issue 6: Calculation tidak update**

**Symptoms:**
- Ubah durasi/tipe rental, biaya tidak berubah
- Summary tetap Rp 0

**Solution:**
Check function calls:
```javascript
// Function harus dipanggil saat:
// 1. Durasi change
onchange="updateRowCalculation('${rowId}')"

// 2. Tipe rental change
onclick="setTipeRental('${rowId}', 'bulan')"

// 3. Kendaraan change
onchange="onKendaraanChange('${rowId}')"
```

---

## ✅ **CHECKLIST FINAL**

Sebelum deploy ke production, pastikan semua pass:

- [ ] Modal open/close works
- [ ] Autocomplete pelanggan works
- [ ] Add/remove kendaraan rows works
- [ ] Prevent duplicate kendaraan selection works
- [ ] Flatpickr date picker appears
- [ ] Blocked dates tampil merah & disabled
- [ ] Tipe rental toggle (Tahun/Bulan/Hari) works
- [ ] Auto-calculate tanggal selesai accurate
- [ ] Auto-calculate biaya dasar accurate
- [ ] Summary totals update real-time
- [ ] Form validation works (browser + JS)
- [ ] Submit button disable after click
- [ ] Server receives correct data format
- [ ] Database insert 2+ rows dengan same `no_rental`
- [ ] Kendaraan status tetap `tersedia` after create
- [ ] Backend conflict detection works
- [ ] Error messages clear & helpful
- [ ] Success redirect & message works

---

## 📸 **EXPECTED UI SCREENSHOTS**

### **1. Form Empty State:**
```
┌──────────────────────────────────────────────────┐
│ Tambah Rental                                [X] │
├──────────────────────────────────────────────────┤
│                                                   │
│ 📦 Data Pelanggan                                │
│ [Nama] [Kontak] [Alamat] [Email] [Jenis]        │
│                                                   │
│ 🚗 Data Kendaraan           [+ Tambah Kendaraan]│
│                                                   │
│ ┌─ Kendaraan #1 ─────────────────────────────┐  │
│ │ [Dropdown] [Tanggal] [Tahun|Bulan|Hari]    │  │
│ │ [Durasi] [Tgl Selesai] [Biaya: Rp 0]       │  │
│ └─────────────────────────────────────────────┘  │
│                                                   │
│ 📊 Ringkasan Booking                             │
│ Total: 0 kendaraan | Biaya: Rp 0                │
│                                                   │
│                      [Batal] [Simpan Booking]   │
└──────────────────────────────────────────────────┘
```

### **2. Form with 3 Kendaraan:**
```
┌──────────────────────────────────────────────────┐
│ 🚗 Data Kendaraan           [+ Tambah Kendaraan]│
│                                                   │
│ ┌─ Kendaraan #1 ─────────────────────[Hapus]─┐  │
│ │ Avanza - AA 1234 | 10 Nov | Bulan           │  │
│ │ 3 bulan | 10 Feb 2027 | Rp 15,000,000       │  │
│ └─────────────────────────────────────────────┘  │
│                                                   │
│ ┌─ Kendaraan #2 ─────────────────────[Hapus]─┐  │
│ │ Innova - AB 5678 | 10 Nov | Bulan           │  │
│ │ 2 bulan | 10 Jan 2027 | Rp 14,000,000       │  │
│ └─────────────────────────────────────────────┘  │
│                                                   │
│ ┌─ Kendaraan #3 ─────────────────────[Hapus]─┐  │
│ │ Alphard - AC 9012 | 15 Nov | Bulan          │  │
│ │ 1 bulan | 15 Des 2026 | Rp 12,000,000       │  │
│ └─────────────────────────────────────────────┘  │
│                                                   │
│ 📊 Ringkasan Booking                             │
│ Total: 3 kendaraan | Biaya: Rp 41,000,000       │
└──────────────────────────────────────────────────┘
```

### **3. Flatpickr with Blocked Dates:**
```
┌─ November 2026 ──────┐
│ Su Mo Tu We Th Fr Sa │
│  1  2  3  4  5  6  7 │
│  8  9 10 11 12 13 14 │
│ 15 16 17 18 19 20 21 │ ← 15-20 RED with strikethrough
│ 22 23 24 25 26 27 28 │
│ 29 30                │
└──────────────────────┘
```

---

## 🚀 **NEXT STEPS AFTER TESTING**

1. ✅ Test all scenarios
2. ✅ Fix any bugs found
3. 🔜 Implement index view with expand/collapse by `no_rental`
4. 🔜 Update detail view for multi-kendaraan
5. 🔜 Test end-to-end flow (create → payment → aktif → selesai)

---

**Good luck testing!** 🎉
