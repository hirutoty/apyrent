# ANALISIS STRUKTUR DATABASE BOOKING & RENTAL
## Alur Data ke Ringkasan Biaya

---

## 📋 OVERVIEW

Sistem menggunakan 2 tabel utama:
1. **`rentals`** - Data per kendaraan (1 rental = 1 kendaraan)
2. **`bookings`** - Ringkasan biaya per rental (1 booking = 1 kendaraan, 1:1 dengan rental)

### Hubungan Tabel
```
no_rental (Group Key)
├── Rental #1 (Kendaraan A)
│   └── Booking #1 → Ringkasan Biaya Kendaraan A
├── Rental #2 (Kendaraan B)
│   └── Booking #2 → Ringkasan Biaya Kendaraan B
└── Rental #3 (Kendaraan C)
    └── Booking #3 → Ringkasan Biaya Kendaraan C
```

**Key Point:**
- **NO_RENTAL** = Group ID yang sama untuk semua kendaraan dalam 1 booking
- Setiap rental memiliki 1 booking sebagai "ringkasan biaya" kendaraan tersebut
- Relasi: `bookings.rental_id` → `rentals.id` (1:1)

---

## 🗄️ STRUKTUR DATABASE

### 1. TABEL `rentals`
Menyimpan data detail per kendaraan yang dirental.

#### Kolom Utama:
```php
// IDENTIFIKASI
id                  → Primary Key
no_rental           → Group ID (sama untuk semua kendaraan dalam 1 booking)
                     Format: RNT-YYYYMMDD-001
user_id             → User yang membuat
kendaraan_id        → Kendaraan yang dirental
member_id           → Pelanggan/Member

// PERIODE RENTAL
tanggal_mulai       → Tanggal mulai sewa
tanggal_selesai     → Tanggal selesai sewa
durasi_hari         → Durasi (untuk tipe harian)
durasi_bulan        → Durasi (untuk tipe bulanan)
durasi_tahun        → Durasi (untuk tipe tahunan)
tipe_rental         → 'harian', 'bulanan', 'tahunan'

// BIAYA KENDARAAN
biaya_perkendaraan  → Rate per periode (per hari/bulan/tahun) - EDITABLE
biaya_dasar         → Total biaya kendaraan (biaya_perkendaraan × durasi)
                     Bisa diedit manual oleh user
biaya_driver        → Biaya driver (DEPRECATED, gunakan sopir)
biaya_tambahan_total → Biaya tambahan lainnya

// BIAYA SOPIR (BARU)
status_kunci        → 'lepas_kunci', 'dengan_sopir'
sopir_id            → ID Sopir (jika dengan_sopir)
status_pembookingan → 'include', 'exclude'
                     - include: biaya sopir masuk ke total
                     - exclude: biaya sopir bayar sendiri (zona)
biaya_bensin        → Bensin sopir
biaya_toll          → Tol
biaya_parkir        → Parkir
uang_makan          → Uang makan sopir
total_biaya_sopir   → Total biaya sopir (sum dari 4 di atas)

// PAJAK & TOTAL
ppn                 → PPN dalam persen (%) - GLOBAL untuk semua kendaraan
pph                 → PPH dalam persen (%) - GLOBAL untuk semua kendaraan
subtotal            → Biaya murni sebelum PPN & PPH
                     = biaya_dasar + biaya_driver + biaya_sopir
total_biaya         → Total akhir setelah PPN & PPH
                     = subtotal + PPN - PPH

// PEMBAYARAN LANGSUNG (di Detail Rental)
nominal_dp          → DP yang dibayar langsung
nominal_pelunasan   → Pelunasan yang dibayar langsung
metode_pembayaran   → 'tunai', 'transfer'
jenis_pembayaran    → 'lunas', 'dp'
bukti_dp            → File bukti DP
bukti_pelunasan     → File bukti pelunasan
bukti_lunas         → File bukti lunas

// STATUS
status              → 'Pending', 'booking', 'aktif', 'selesai', 'batal'
status_pembayaran   → 'belum_bayar', 'dp', 'partial', 'lunas'
```

---

### 2. TABEL `bookings`
Ringkasan biaya per kendaraan (1:1 dengan rental).

#### Kolom Utama:
```php
// IDENTIFIKASI
id                  → Primary Key
rental_id           → FK ke rentals.id (1:1 relationship)
no_rental           → Group ID (sama dengan rental.no_rental)
user_id             → User yang update booking

// RINGKASAN BIAYA (SUMMARY)
biaya_kendaraan     → Biaya sewa kendaraan (dari rental.biaya_dasar)
biaya_driver        → Total biaya driver/sopir
                     = rental.biaya_driver + rental.total_biaya_sopir
biaya_tambahan      → Biaya tambahan lainnya

// PAJAK (GLOBAL)
ppn_persen          → PPN dalam persen (%) - SAMA untuk semua rental
pph_persen          → PPH dalam persen (%) - SAMA untuk semua rental
ppn_nominal         → Nominal PPN yang ditambahkan
                     = subtotal × ppn_persen / 100
pph_nominal         → Nominal PPH yang dikurangkan
                     = (subtotal + ppn_nominal) × pph_persen / 100

// TOTAL & PEMBAYARAN
subtotal            → Subtotal sebelum pajak
                     = biaya_kendaraan + biaya_driver + biaya_tambahan
total_biaya         → Total akhir setelah PPN dan PPH
                     = subtotal + ppn_nominal - pph_nominal
nominal_dp          → DP yang dibayar (dari booking atau distribusi)
nominal_pelunasan   → Pelunasan yang dibayar
sisa_tagihan        → Sisa yang belum dibayar
                     = total_biaya - nominal_dp - nominal_pelunasan

// METODE PEMBAYARAN
metode_pembayaran   → 'tunai', 'transfer'
jenis_pembayaran    → 'lunas', 'dp'

// DOKUMEN
bukti_lunas         → File bukti pembayaran lunas
bukti_dp            → File bukti DP
bukti_pelunasan     → File bukti pelunasan
invoice             → File invoice
kelayakan           → File surat kelayakan

// STATUS
status_pembayaran   → 'belum_bayar', 'dp', 'lunas'
status_dokumen      → 'belum_lengkap', 'lengkap'

// METADATA
catatan             → Catatan tambahan
created_at          → Timestamp
updated_at          → Timestamp
```

---

## 🔄 ALUR DATA KE RINGKASAN BIAYA

### STEP 1: Input Booking Baru (RentalController@store)

#### 1.1. User Input Form Multi-Kendaraan
```
Input:
- Pelanggan: ID atau data baru
- Kendaraan: Array[kendaraan_id, tanggal_mulai, tanggal_selesai, ...]
- Untuk setiap kendaraan:
  ├── tipe_rental: harian/bulanan/tahunan
  ├── durasi: jumlah periode
  ├── biaya_perkendaraan: rate per periode (editable)
  ├── biaya_dasar: total biaya kendaraan (editable manual)
  ├── status_kunci: lepas_kunci/dengan_sopir
  ├── sopir_id: (jika dengan sopir)
  ├── status_pembookingan: include/exclude
  └── biaya sopir detail: bensin, toll, parkir, makan
- PPN & PPH (GLOBAL untuk semua kendaraan)
```

#### 1.2. Generate NO_RENTAL (Group ID)
```php
Format: RNT-YYYYMMDD-XXX
Contoh: RNT-20261118-001

// Generate logic
$prefix = 'RNT-' . now()->format('Ymd') . '-';
$lastRental = Rental::where('no_rental', 'like', $prefix . '%')
    ->orderByRaw('CAST(SUBSTRING(no_rental, -3) AS UNSIGNED) DESC')
    ->first();

$nextNumber = $lastRental ? ((int) substr($lastRental->no_rental, -3)) + 1 : 1;
$noRental = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
```

#### 1.3. PASS 1: Hitung Subtotal Semua Kendaraan (Sebelum PPN/PPH)
```php
$subtotalSebelumPajak = 0;

foreach ($kendaraan as $index => $data) {
    // Hitung biaya dasar
    $biayaPerKendaraan = input('biaya_perkendaraan') atau rate dari kendaraan
    $biayaDasarCalculated = $biayaPerKendaraan × durasi
    $biayaDasar = input('biaya_dasar') ?: $biayaDasarCalculated // Prioritas manual edit
    
    // Hitung biaya sopir
    $biayaSopir = 0
    if (status_kunci === 'dengan_sopir') {
        if (status_pembookingan === 'include') {
            $biayaSopir = biaya_bensin + biaya_toll + biaya_parkir + uang_makan
        } else {
            $biayaSopir = 0 // EXCLUDE: tidak masuk total
        }
    }
    
    // Total biaya item (sebelum PPN/PPH)
    $totalBiayaItem = $biayaDasar + $biayaDriver + $biayaSopir
    
    // Tambahkan ke subtotal global
    $subtotalSebelumPajak += $totalBiayaItem
    
    // Simpan data sementara untuk PASS 2
    $rentalDataTemp[] = [...]
}
```

#### 1.4. Hitung PPN & PPH Global
```php
// PPN ditambahkan ke subtotal
$ppnNominalGlobal = round($subtotalSebelumPajak × ppn_persen_global / 100)
$afterPpnGlobal = $subtotalSebelumPajak + $ppnNominalGlobal

// PPH dikurangkan dari (subtotal + PPN)
$pphNominalGlobal = round($afterPpnGlobal × pph_persen_global / 100)

// Grand Total
$grandTotal = $afterPpnGlobal - $pphNominalGlobal
```

#### 1.5. PASS 2: Simpan Rental + Booking (Per Kendaraan)
```php
foreach ($rentalDataTemp as $data) {
    // Hitung porsi PPN/PPH untuk item ini (proporsional)
    $porsi = $data['total_biaya_item'] / $subtotalSebelumPajak
    $ppnNominalItem = round($ppnNominalGlobal × $porsi)
    $pphNominalItem = round($pphNominalGlobal × $porsi)
    
    // Total biaya final item (sudah include PPN/PPH)
    $totalBiayaFinal = $data['total_biaya_item'] + $ppnNominalItem - $pphNominalItem
    
    // 1. SIMPAN RENTAL
    Rental::create([
        'no_rental' => $noRental,  // ✅ SAMA untuk semua kendaraan
        'kendaraan_id' => $data['kendaraan_id'],
        'member_id' => $member->id,
        'tipe_rental' => $data['tipe_rental'],
        'biaya_perkendaraan' => $data['biaya_perkendaraan'], // ✅ Rate per periode
        'biaya_dasar' => $data['biaya_dasar'],
        'subtotal' => $data['total_biaya_item'], // ✅ Sebelum PPN/PPH
        'total_biaya' => $totalBiayaFinal, // ✅ Sudah + PPN - PPH
        'ppn' => $ppnPctGlobal, // ✅ GLOBAL
        'pph' => $pphPctGlobal, // ✅ GLOBAL
        'status' => 'booking',
        'status_pembayaran' => 'belum_bayar',
        ...
    ])
    
    // 2. SIMPAN BOOKING (Ringkasan Biaya)
    Booking::create([
        'rental_id' => $rental->id, // ✅ 1:1 dengan rental
        'no_rental' => $noRental,  // ✅ SAMA untuk semua
        'biaya_kendaraan' => $data['biaya_dasar'],
        'biaya_driver' => $data['biaya_driver'] + $data['biaya_sopir'],
        'biaya_tambahan' => 0,
        'ppn_persen' => $ppnPctGlobal, // ✅ GLOBAL
        'pph_persen' => $pphPctGlobal, // ✅ GLOBAL
        'ppn_nominal' => $ppnNominalItem, // ✅ Proporsional
        'pph_nominal' => $pphNominalItem, // ✅ Proporsional
        'subtotal' => $data['total_biaya_item'], // ✅ Sebelum PPN/PPH
        'total_biaya' => $totalBiayaFinal, // ✅ Sudah + PPN - PPH
        'sisa_tagihan' => $totalBiayaFinal, // ✅ Default belum bayar
        'status_pembayaran' => 'belum_bayar',
        'status_dokumen' => 'belum_lengkap',
        'user_id' => auth()->id(),
    ])
}
```

---

### STEP 2: Pembayaran DP/Pelunasan di Detail Booking

#### 2.1. Update Booking dengan DP/Pelunasan
```php
// BookingController@updateBooking
Booking::where('id', $bookingId)->update([
    'nominal_dp' => $request->nominal_dp,
    'nominal_pelunasan' => $request->nominal_pelunasan,
    'metode_pembayaran' => $request->metode_pembayaran,
    'jenis_pembayaran' => $request->jenis_pembayaran,
    'bukti_dp' => $fileDp,
    'bukti_pelunasan' => $filePelunasan,
    'sisa_tagihan' => $totalBiaya - $totalDibayar,
    'status_pembayaran' => $status, // 'belum_bayar', 'dp', 'lunas'
])
```

#### 2.2. Distribusi DP ke Rentals (Jika Perlu)
```php
// Booking Model: distributeDpToRentals()
// ✅ PERBAIKAN: Set nominal_dp per rental, lalu reset booking->nominal_dp = 0
// Ini mencegah double count

$rentals = Rental::where('no_rental', $this->no_rental)->get()
$dpBookingTotal = $this->nominal_dp
$jumlahRentals = $rentals->count()
$dpPerRental = round($dpBookingTotal / $jumlahRentals)

foreach ($rentals as $rental) {
    $rental->nominal_dp = $dpPerRental
    $rental->save()
}

// ✅ RESET DP booking ke 0 agar tidak double count
$this->nominal_dp = 0
$this->save()
```

#### 2.3. Distribusi Pelunasan ke Rentals (Proporsional)
```php
// Booking Model: distributePelunasanToRentals()
// ✅ LOGIKA: Pelunasan didistribusikan sesuai sisa tagihan per rental

$rentals = Rental::where('no_rental', $this->no_rental)->get()
$pelunasanBookingTotal = $this->nominal_pelunasan

// Hitung sisa tagihan per rental dan total sisa
foreach ($rentals as $rental) {
    // Hitung total biaya final dengan PPN/PPH dari BOOKING
    $ppnPct = $this->ppn_persen
    $pphPct = $this->pph_persen
    
    $subtotalRental = $rental->biaya_dasar + biayaSopir
    $ppnNominal = round($subtotalRental × $ppnPct / 100)
    $afterPpn = $subtotalRental + $ppnNominal
    $pphNominal = round($afterPpn × $pphPct / 100)
    $totalBiayaFinal = $subtotalRental + $ppnNominal - $pphNominal
    
    // Hitung sisa tagihan
    $sisaRental = max(0, $totalBiayaFinal - $rental->nominal_dp - $rental->nominal_pelunasan)
    $rentalSisaTagihan[$rental->id] = $sisaRental
    $totalSisaTagihan += $sisaRental
}

// Distribusikan pelunasan sesuai proporsi sisa tagihan
foreach ($rentals as $rental) {
    $sisaRental = $rentalSisaTagihan[$rental->id]
    
    if ($sisaRental > 0) {
        // Hitung proporsi sisa rental terhadap total sisa
        $proporsi = $sisaRental / $totalSisaTagihan
        
        // Alokasi pelunasan berdasarkan proporsi
        $pelunasanUntukRental = round($pelunasanBookingTotal × $proporsi)
        
        // Pastikan tidak melebihi sisa tagihan rental
        $pelunasanUntukRental = min($pelunasanUntukRental, $sisaRental)
        
        // Update rental
        $rental->nominal_pelunasan = ($rental->nominal_pelunasan ?? 0) + $pelunasanUntukRental
        $rental->save()
    }
}

// ✅ RESET Pelunasan booking ke 0
$this->nominal_pelunasan = 0
$this->save()
```

---

### STEP 3: Pembayaran via Invoice (Keuangan)

#### 3.1. Alur Invoice
```
1. Buat Invoice (InvoiceController@store)
   - no_rental → Group ID yang sama
   - Multiple kendaraan
   - Multiple periode (bulanan/tahunan)
   
2. Buat Payment (KeuanganController@store)
   - invoice_id → FK ke invoices.id
   - amount → Nominal bayar (Grand Total dengan PPN/PPH)
   - status → 'Verified'
   
3. Payment masuk ke tabel `keuangans`
   - Tercatat sebagai cashflow IN
```

#### 3.2. Hitung Payment Summary (Booking Model)
```php
// getInvoicePaymentSummary()
$invoices = Invoice::where('no_rental', $this->no_rental)->get()

foreach ($invoices as $invoice) {
    $totalPaymentGrandTotal = $invoice->payments
        ->where('status', 'Verified')
        ->sum('amount') // ✅ Grand Total (dengan PPN/PPH)
    
    // ✅ PERBAIKAN: Hitung subtotal (tanpa PPN/PPH) untuk dikurangi dari Rental
    $subtotalForRental = $invoice->getSubtotalForRental()
    
    // Hitung proporsi payment terhadap grand total invoice
    $grandTotal = $invoice->computeTotal()
    $paymentPercentage = $grandTotal > 0 ? ($totalPaymentGrandTotal / $grandTotal) : 0
    
    // Apply proporsi yang sama ke subtotal
    $subtotalPaidForRental = round($subtotalForRental × $paymentPercentage)
    
    // Ambil vehicle count dari periode PERTAMA
    $firstPeriode = $invoice->periodes()->orderBy('start_date')->first()
    $vehicleCount = DB::table('invoice_remaks')
        ->where('invoice_id', $invoice->id)
        ->where('periode_id', $firstPeriode->id)
        ->sum('qty')
    
    $summary[] = [
        'invoice_no' => $invoice->invoice_no,
        'total_paid' => $subtotalPaidForRental, // ✅ Subtotal untuk pengurangan sisa tagihan
        'grand_total_paid' => $totalPaymentGrandTotal, // ✅ Grand total untuk display/cashflow
        'vehicle_count' => $vehicleCount,
        'invoice' => $invoice,
    ]
}

return $summary
```

---

## 📊 RINGKASAN BIAYA - DATA FLOW

### View: `show_booking.blade.php`

#### 1. Total Biaya Booking (Semua Kendaraan)
```php
// Ambil semua rental dengan no_rental yang sama
$rentals = Rental::where('no_rental', $noRental)->get()

// Ambil booking pertama (semua booking punya total sama per kendaraan)
$firstBooking = Booking::where('no_rental', $noRental)->first()

// Total Biaya (Semua Kendaraan)
$totalBiayaSemuaKendaraan = $rentals->sum('total_biaya')
// = Σ(rental.total_biaya) untuk semua kendaraan

// PPN & PPH (GLOBAL - sama untuk semua)
$ppnPersen = $firstBooking->ppn_persen
$pphPersen = $firstBooking->pph_persen
```

#### 2. Pembayaran Langsung (DP/Pelunasan di Detail Booking)
```php
// DP dari Booking (sudah didistribusikan ke rentals, booking->nominal_dp = 0)
$dpBooking = $firstBooking->nominal_dp ?? 0

// DP dari Rentals (hasil distribusi)
$totalDpRentals = $rentals->sum('nominal_dp')

// Pelunasan dari Booking (sudah didistribusikan ke rentals, booking->nominal_pelunasan = 0)
$pelunasanBooking = $firstBooking->nominal_pelunasan ?? 0

// Pelunasan dari Rentals (hasil distribusi)
$totalPelunasanRentals = $rentals->sum('nominal_pelunasan')

// Total Pembayaran Langsung
$totalPaidDirect = $dpBooking + $pelunasanBooking + $totalDpRentals + $totalPelunasanRentals
```

#### 3. Pembayaran via Invoice (Keuangan)
```php
// Ambil payment summary dari booking
$invoicePayments = $firstBooking->getInvoicePaymentSummary()

// Total Paid dari Invoice
$totalPaidFromInvoices = 0
foreach ($invoicePayments as $payment) {
    $totalPaidFromInvoices += $payment['total_paid'] // ✅ Subtotal (tanpa PPN/PPH)
}
```

#### 4. Sisa Tagihan
```php
// PENTING: Sisa tagihan dihitung dari total_biaya (dengan PPN/PPH)
// Tapi payment dari invoice menggunakan subtotal (tanpa PPN/PPH)

$sisaTagihan = $totalBiayaSemuaKendaraan - $totalPaidDirect - $totalPaidFromInvoices

// Status Pembayaran
if ($totalPaidDirect + $totalPaidFromInvoices == 0) {
    $statusPembayaran = 'unpaid'
} elseif ($sisaTagihan <= 0) {
    $statusPembayaran = 'paid'
} else {
    $statusPembayaran = 'partial'
}
```

---

## 🎯 KEY POINTS

### ✅ DO's
1. **NO_RENTAL adalah Group ID** - semua kendaraan dalam 1 booking punya no_rental SAMA
2. **1 Rental = 1 Booking = 1 Kendaraan** - relasi 1:1
3. **PPN & PPH GLOBAL** - sama untuk semua kendaraan, disimpan di setiap rental/booking
4. **Subtotal vs Total Biaya**:
   - `subtotal` = biaya murni sebelum PPN/PPH
   - `total_biaya` = subtotal + PPN - PPH
5. **Payment dari Invoice**:
   - Customer bayar: Grand Total (dengan PPN/PPH)
   - Yang dikurangi dari Rental: Subtotal (tanpa PPN/PPH)
6. **Distribusi DP/Pelunasan**:
   - DP: dibagi rata ke semua rentals
   - Pelunasan: proporsional berdasarkan sisa tagihan
   - Setelah distribusi, booking->nominal_dp = 0 dan booking->nominal_pelunasan = 0

### ❌ DON'Ts
1. **Jangan double count** - setelah distribusi, reset booking->nominal_dp/pelunasan ke 0
2. **Jangan campur pembayaran langsung dengan invoice** - mereka terpisah
3. **Jangan gunakan rental_id untuk grouping** - gunakan no_rental
4. **Jangan asumsikan PPN/PPH per rental berbeda** - PPN/PPH GLOBAL untuk semua

---

## 🔍 CONTOH KASUS

### Input Booking 3 Kendaraan
```
Pelanggan: PT ABC
No Rental: RNT-20261118-001

Kendaraan:
1. Avanza (ID: 1)
   - Tipe: Bulanan, Durasi: 12 bulan
   - Biaya Perkendaraan: Rp 5.000.000/bulan
   - Biaya Dasar: Rp 60.000.000
   - Sopir: Tanpa

2. Innova (ID: 2)
   - Tipe: Bulanan, Durasi: 12 bulan
   - Biaya Perkendaraan: Rp 7.000.000/bulan
   - Biaya Dasar: Rp 84.000.000
   - Sopir: Dengan (Include)
   - Biaya Sopir: Rp 30.000.000

3. Fortuner (ID: 3)
   - Tipe: Bulanan, Durasi: 12 bulan
   - Biaya Perkendaraan: Rp 10.000.000/bulan
   - Biaya Dasar: Rp 120.000.000
   - Sopir: Tanpa

PPN: 11%
PPH: 2%
```

### Perhitungan:
```
PASS 1: Hitung Subtotal Semua Kendaraan
----------------------------------------
Kendaraan 1: Rp 60.000.000
Kendaraan 2: Rp 84.000.000 + Rp 30.000.000 = Rp 114.000.000
Kendaraan 3: Rp 120.000.000
Subtotal: Rp 294.000.000

PPN (11%): Rp 294.000.000 × 11% = Rp 32.340.000
After PPN: Rp 294.000.000 + Rp 32.340.000 = Rp 326.340.000
PPH (2%): Rp 326.340.000 × 2% = Rp 6.526.800
Grand Total: Rp 326.340.000 - Rp 6.526.800 = Rp 319.813.200

PASS 2: Distribusi PPN/PPH Proporsional
----------------------------------------
Kendaraan 1:
  Porsi: 60.000.000 / 294.000.000 = 20.4%
  PPN Item: 32.340.000 × 20.4% = Rp 6.597.360
  PPH Item: 6.526.800 × 20.4% = Rp 1.331.467
  Total Biaya: 60.000.000 + 6.597.360 - 1.331.467 = Rp 65.265.893

Kendaraan 2:
  Porsi: 114.000.000 / 294.000.000 = 38.8%
  PPN Item: 32.340.000 × 38.8% = Rp 12.547.920
  PPH Item: 6.526.800 × 38.8% = Rp 2.532.398
  Total Biaya: 114.000.000 + 12.547.920 - 2.532.398 = Rp 124.015.522

Kendaraan 3:
  Porsi: 120.000.000 / 294.000.000 = 40.8%
  PPN Item: 32.340.000 × 40.8% = Rp 13.194.720
  PPH Item: 6.526.800 × 40.8% = Rp 2.662.934
  Total Biaya: 120.000.000 + 13.194.720 - 2.662.934 = Rp 130.531.786

Total Semua: Rp 319.813.201 (pembulatan)
```

### Database Result:
```sql
-- RENTALS TABLE
+----+------------+-------------+------------+-----------+----------+
| id | no_rental  | kendaraan_id| biaya_dasar| subtotal | total_biaya|
+----+------------+-------------+------------+----------+------------+
| 1  | RNT-...001 | 1           | 60000000   | 60000000 | 65265893  |
| 2  | RNT-...001 | 2           | 84000000   | 114000000| 124015522 |
| 3  | RNT-...001 | 3           | 120000000  | 120000000| 130531786 |
+----+------------+-------------+------------+----------+------------+

-- BOOKINGS TABLE
+----+-----------+------------+-----------------+----------+------------+
| id | rental_id | no_rental  | biaya_kendaraan | subtotal | total_biaya|
+----+-----------+------------+-----------------+----------+------------+
| 1  | 1         | RNT-...001 | 60000000        | 60000000 | 65265893  |
| 2  | 2         | RNT-...001 | 84000000        | 114000000| 124015522 |
| 3  | 3         | RNT-...001 | 120000000       | 120000000| 130531786 |
+----+-----------+------------+-----------------+----------+------------+
```

---

## 📌 CATATAN PENTING

### 1. Pembayaran Dobel (DP + Invoice)
Jika user bayar DP di Detail Booking, lalu juga bayar via Invoice:
```php
// Sisa tagihan akan dikurangi dari KEDUA sumber
$sisaTagihan = $totalBiaya - $totalPaidDirect - $totalPaidFromInvoices

// PENTING: Pastikan tidak double payment!
// User harus pilih salah satu metode:
// - Bayar di Detail Booking (DP/Pelunasan langsung)
// - Bayar via Invoice (Keuangan)
```

### 2. Status Pembayaran
```php
// Status per Booking (1 kendaraan)
$booking->getDirectPaymentStatus() // Untuk pembayaran langsung
$booking->getPaymentStatus()       // Untuk pembayaran via invoice

// Status per Rental (1 kendaraan)
$rental->getDirectPaymentStatus()  // Untuk pembayaran langsung
$rental->getPaymentStatus()        // Untuk pembayaran via invoice
```

### 3. Sinkronisasi Data
```php
// Jika update DP di Rental, sync ke Booking
$rental->syncDpToBooking()

// Jika update Pelunasan di Booking, distribusi ke Rentals
$booking->distributePelunasanToRentals()
```

---

**Dokumentasi ini dibuat pada:** 2024-12-04
**Version:** 1.0
**Author:** Kiro AI
