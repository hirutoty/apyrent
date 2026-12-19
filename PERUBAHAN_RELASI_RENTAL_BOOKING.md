# PERUBAHAN RELASI RENTAL-BOOKING: 1:1 → Many:1

**Tanggal:** 19 Desember 2026  
**Status:** ✅ SELESAI - Siap Testing

---

## 📌 RINGKASAN PERUBAHAN

### Sebelumnya (1:1)
- **2 Rental** → **2 Booking** (terpisah)
- Setiap rental punya booking sendiri
- Total biaya dihitung per booking individual
- Relasi: `Booking belongsTo Rental` via `rental_id`

### Sekarang (Many:1)
- **2 Rental** → **1 Booking** (digabung)
- Satu booking mencakup banyak rental
- Total biaya di booking = **SUM dari semua rental** terkait
- Relasi: `Booking hasMany Rentals` via `no_rental`

---

## 🗂️ FILE YANG BERUBAH

### 1. Database Migration
**File:** `database/migrations/2026_12_19_044928_change_bookings_to_many_to_one_rental_relationship.php`

**Perubahan:**
- ❌ Drop `rental_id` foreign key dari tabel `bookings`
- ✅ Gunakan `no_rental` sebagai grouping key
- ✅ Index `no_rental` untuk performa query

**Command untuk run:**
```bash
php artisan migrate
```

**Rollback (jika diperlukan):**
```bash
php artisan migrate:rollback --step=1
```

---

### 2. Model Rental
**File:** `app/Models/Rental.php`

**Perubahan Relasi:**
```php
// SEBELUM (1:1)
public function booking()
{
    return $this->hasOne(Booking::class, 'rental_id');
}

// SESUDAH (Many:1)
public function booking()
{
    return $this->belongsTo(Booking::class, 'no_rental', 'no_rental');
}
```

**Cara Pakai:**
```php
$rental = Rental::find(1);
$booking = $rental->booking; // Dapat booking yang sama dengan rental lain yang punya no_rental sama
```

---

### 3. Model Booking
**File:** `app/Models/Booking.php`

**Perubahan:**

#### A. Relasi Baru
```php
// BARU: Satu booking punya banyak rentals
public function rentals()
{
    return $this->hasMany(Rental::class, 'no_rental', 'no_rental');
}

// BACKWARD COMPATIBILITY: Untuk code lama
public function rental()
{
    return $this->rentals()->first();
}
```

#### B. Method Aggregate Baru
```php
// Recalculate total dari semua rentals
$booking->recalculateFromRentals();

// Accessor otomatis (tidak perlu dipanggil manual)
$booking->subtotal;      // Auto-sum dari rentals
$booking->total_biaya;   // Auto-sum dari rentals
$booking->ppn_nominal;   // Auto-calculate
$booking->pph_nominal;   // Auto-calculate
```

#### C. Fillable
- ❌ Removed: `'rental_id'`
- ✅ Tetap: `'no_rental'` (sebagai grouping key)

---

### 4. RentalController
**File:** `app/Http/Controllers/Admin/RentalController.php`

**Method:** `store()`

**Perubahan Logic:**

#### SEBELUM (Buat N bookings)
```php
foreach ($rentalDataTemp as $data) {
    // 1. Buat rental
    $rental = Rental::create([...]);
    
    // 2. Buat booking untuk rental ini
    Booking::create([
        'rental_id' => $rental->id,
        'no_rental' => $noRental,
        'subtotal' => $data['total_biaya_item'],
        'total_biaya' => $totalBiayaFinal,
        ...
    ]);
}
// HASIL: N rentals → N bookings
```

#### SESUDAH (Buat 1 booking dulu)
```php
// 1. BUAT 1 BOOKING DULU (aggregate dari semua rentals)
$booking = Booking::create([
    'no_rental' => $noRental,
    'biaya_kendaraan' => $subtotalSebelumPajak, // SUM
    'biaya_driver' => array_sum(...),             // SUM
    'subtotal' => $subtotalSebelumPajak,          // SUM
    'ppn_nominal' => $ppnNominalGlobal,           // Global
    'pph_nominal' => $pphNominalGlobal,           // Global
    'total_biaya' => $grandTotal,                 // Grand Total
    ...
]);

// 2. LOOP RENTALS (linked via no_rental)
foreach ($rentalDataTemp as $data) {
    $rental = Rental::create([
        'no_rental' => $noRental, // Link ke booking
        'subtotal' => $data['total_biaya_item'],
        'total_biaya' => $totalBiayaFinal,
        ...
    ]);
    // ❌ TIDAK BUAT BOOKING LAGI!
}
// HASIL: N rentals → 1 booking
```

**Success Message Update:**
```
✅ Berhasil membuat 1 BOOKING dengan No. Rental: RNT-20261219-001
📦 Total 2 kendaraan dalam booking ini
━━━━━━━━━━━━━━━━━━━━━━━
Subtotal: Rp 2.000.000
PPN (11%): +Rp 220.000
PPH (2%): -Rp 44.400
━━━━━━━━━━━━━━━━━━━━━━━
💰 Grand Total: Rp 2.175.600
```

---

### 5. BookingController
**File:** `app/Http/Controllers/Admin/BookingController.php`

**Methods yang Diupdate:**

#### A. `updateBooking()`
```php
// SEBELUM
if (!$booking->exists) {
    $booking->rental_id = $firstRental->id; // ❌
}

// SESUDAH
if (!$booking->exists) {
    $booking->no_rental = $no_rental; // ✅
}
```

#### B. `updateRingkasanBooking()`
- Sama seperti di atas, `rental_id` dihapus

#### C. Methods Lain (Sudah Compatible)
- ✅ `showBooking()` - Query via `no_rental`
- ✅ `updatePelunasan()` - Query via `no_rental`
- ✅ `distributeDpToRentals()` - Query via `no_rental`
- ✅ `distributePelunasanToRentals()` - Query via `no_rental`
- ✅ `catatPembayaranKeKeuangan()` - Query via `no_rental`

---

## 🧪 TESTING CHECKLIST

### Sebelum Testing
- [x] Review semua perubahan code
- [x] Pastikan tidak ada syntax error
- [ ] **RUN MIGRATION** ⚠️

### Test Cases

#### ✅ Test 1: Create Rental Baru dengan 2+ Kendaraan
**Expected Result:**
- 2 rentals dibuat ✅
- **1 booking dibuat** (bukan 2) ✅
- Total di booking = SUM dari kedua rentals ✅

**Steps:**
1. Buka `/admin/rental/create`
2. Pilih 2 kendaraan
3. Set tanggal, tipe rental, biaya
4. Submit form
5. Check database:
   ```sql
   -- Harus ada 2 rentals
   SELECT * FROM rentals WHERE no_rental = 'RNT-YYYYMMDD-XXX';
   
   -- Harus ada 1 booking
   SELECT * FROM bookings WHERE no_rental = 'RNT-YYYYMMDD-XXX';
   
   -- Total booking = sum rentals
   SELECT 
       b.total_biaya as booking_total,
       SUM(r.total_biaya) as rentals_total
   FROM bookings b
   JOIN rentals r ON r.no_rental = b.no_rental
   WHERE b.no_rental = 'RNT-YYYYMMDD-XXX'
   GROUP BY b.no_rental;
   ```

#### ✅ Test 2: View Detail Booking (showBooking)
**Expected Result:**
- Tampil semua rentals dalam 1 booking
- Total biaya di summary = aggregate dari semua rentals

**Steps:**
1. Buka `/admin/booking/show/{no_rental}`
2. Verifikasi:
   - List semua kendaraan tampil
   - Subtotal = sum biaya_dasar
   - Grand total sesuai perhitungan

#### ✅ Test 3: Update Pembayaran di Booking
**Expected Result:**
- Input DP di booking → distribusi ke semua rentals
- Status pembayaran update untuk semua rentals

**Steps:**
1. Buka detail booking
2. Input DP (misal: Rp 500.000)
3. Upload bukti DP
4. Submit
5. Check: Semua rentals dapat DP proporsional

#### ✅ Test 4: Backward Compatibility - Data Lama
**Expected Result:**
- Data rental/booking lama masih bisa dibuka
- Tidak error meskipun struktur berbeda

**Steps:**
1. Buka rental lama (sebelum migrasi)
2. Pastikan tidak error
3. Data tetap tampil normal

#### ✅ Test 5: Relasi Model
**Test di Tinker:**
```php
php artisan tinker

// Test 1: Rental → Booking
$rental = Rental::latest()->first();
$booking = $rental->booking; // Harus dapat booking
echo $booking->no_rental; // Harus sama dengan $rental->no_rental

// Test 2: Booking → Rentals (hasMany)
$booking = Booking::latest()->first();
$rentals = $booking->rentals; // Harus dapat collection rentals
echo $rentals->count(); // Harus > 0

// Test 3: Aggregate Methods
$booking->recalculateFromRentals();
echo $booking->subtotal; // Harus = SUM rentals->subtotal
echo $booking->total_biaya; // Harus = SUM rentals->total_biaya
```

---

## ⚠️ CATATAN PENTING

### Data Lama (Sebelum Migrasi)
- **TIDAK PERLU** dikonversi/dimigrasi
- Data lama tetap bisa diakses
- Migration hanya ubah struktur, tidak modify data existing

### Kolom di Rentals
- Semua kolom pembayaran (`nominal_dp`, `bukti_lunas`, dll) **tetap dipakai**
- Ini untuk detail per rental
- Booking hanya aggregate summary

### DP & Pelunasan Distribution
- Method `distributeDpToRentals()` dan `distributePelunasanToRentals()` **masih dipakai**
- Logic tetap sama: bagi rata atau proporsional
- Hanya perbedaan: sekarang 1 booking ke N rentals (bukan 1:1)

### Invoice & Pembayaran
- Invoice tetap per booking
- Payment calculation tetap via `no_rental` grouping

---

## 🔄 ROLLBACK PLAN

Jika ada masalah setelah deployment:

### Option 1: Rollback Migration
```bash
php artisan migrate:rollback --step=1
```

Ini akan:
- Restore kolom `rental_id` di tabel `bookings`
- Tapi data booking yang baru (many:1) akan error!

### Option 2: Fix Forward
Jika sudah ada data baru (many:1), lebih baik fix forward:
1. Debug error spesifik
2. Update code yang error
3. Jangan rollback migration (karena data sudah beda)

---

## 📊 DIAGRAM RELASI

### SEBELUM (1:1)
```
Rental #1 ──────> Booking #1
  |                   |
  ├─ no_rental: RNT-001
  └─ total: 1.000.000  └─ total: 1.000.000

Rental #2 ──────> Booking #2
  |                   |
  ├─ no_rental: RNT-002
  └─ total: 1.500.000  └─ total: 1.500.000
```

### SESUDAH (Many:1)
```
Rental #1 ────┐
  |           │
  ├─ no_rental: RNT-001   ┌──> Booking #1
  └─ total: 1.000.000     │      |
                          │      ├─ no_rental: RNT-001
Rental #2 ────┘           │      └─ total: 2.500.000 (SUM)
  |                       │
  ├─ no_rental: RNT-001 ──┘
  └─ total: 1.500.000
```

---

## 🎯 MANFAAT PERUBAHAN INI

### 1. **Simplifikasi Data**
- 1 booking untuk semua kendaraan dalam satu transaksi
- Lebih mudah track pembayaran

### 2. **Konsistensi Total**
- Total di booking = pasti SUM dari rentals
- Tidak ada inkonsistensi data

### 3. **Efisiensi Query**
- Grouping by `no_rental` lebih cepat
- Index pada `no_rental` meningkatkan performa

### 4. **UX Lebih Baik**
- User lihat 1 booking untuk semua kendaraan
- Invoice lebih clean (1 invoice, N kendaraan)

---

## ✅ STATUS: SIAP TESTING

**Next Step:**
1. ⚠️ **RUN MIGRATION** di development dulu
2. Test semua flow create rental
3. Test view booking detail
4. Test update pembayaran
5. Jika OK → deploy ke production

---

**Dibuat oleh:** Kiro AI  
**Review oleh:** [Nama Developer]  
**Approved oleh:** [Nama PM/Tech Lead]
