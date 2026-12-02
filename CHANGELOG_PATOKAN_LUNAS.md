# 📝 CHANGELOG: Patokan LUNAS Bulanan/Tahunan

## 🎯 Perubahan Utama

**Tanggal**: 2026-11-29  
**Deskripsi**: Mengubah patokan status LUNAS untuk rental bulanan dan tahunan dari `total_biaya` menjadi `subtotal`

---

## 🔄 Perubahan Detail

### **BEFORE** (Lama):
```php
// Semua tipe rental pakai total_biaya
$sisaTagihan = $rental->total_biaya - $dp - $pelunasan - $invoicePayments;
```

### **AFTER** (Baru):
```php
// Harian: pakai total_biaya (WITH tax)
// Bulanan/Tahunan: pakai subtotal (WITHOUT tax)
$baseAmount = in_array($rental->tipe_rental, ['bulanan', 'tahunan']) 
    ? $rental->calculateSubtotal()  // subtotal (WITHOUT tax)
    : $rental->total_biaya;         // total_biaya (WITH tax)

$sisaTagihan = $baseAmount - $dp - $pelunasan - $invoicePayments;
```

---

## 📊 Perbandingan Perhitungan

### Contoh Rental Bulanan (3 bulan × Rp 5.000.000):

#### OLD Logic (SALAH):
```
Subtotal:               Rp 15.000.000
PPN 11%:                Rp  1.650.000
Total Biaya:            Rp 16.650.000  ← PATOKAN LAMA
PPH 2%:                 Rp    333.000
Total Setelah Pajak:    Rp 16.317.000

Invoice Payment:        Rp 15.000.000
Sisa:                   Rp  1.317.000  ✗ BELUM LUNAS (SALAH!)
```

#### NEW Logic (BENAR):
```
Subtotal:               Rp 15.000.000  ← PATOKAN BARU
PPN 11%:                Rp  1.650.000
PPH 2%:                 Rp    333.000
(untuk informasi saja, tidak dipakai hitung lunas)

Invoice Payment:        Rp 15.000.000
Sisa:                   Rp          0  ✓ LUNAS (BENAR!)
```

---

## 📁 File yang Diubah

### 1. **BookingController.php**
**Path**: `app/Http/Controllers/Admin/BookingController.php`

**Perubahan**:
```php
// Line ~127-132
// OLD:
$sisaTagihan = max(0, $totalBiaya - $totalDp - $totalPelunasan - $totalInvoicePayments);

// NEW:
$firstRentalTipe = $firstRental->tipe_rental ?? 'harian';
$baseAmount = in_array($firstRentalTipe, ['bulanan', 'tahunan']) ? $subtotal : $totalBiaya;
$sisaTagihan = max(0, $baseAmount - $totalDp - $totalPelunasan - $totalInvoicePayments);
```

**Tambahan Variable ke View**:
```php
// Line ~135
'baseAmount',  // NEW: Base amount untuk hitung lunas
```

---

### 2. **RentalController.php**
**Path**: `app/Http/Controllers/Admin/RentalController.php`

**Perubahan**:
```php
// Line ~1562-1570 (method show)
// OLD:
$sisaTagihan = max(0, $rental->total_biaya - $totalDp - $totalPelunasan - $totalInvoicePayments);

// NEW:
$rentalSubtotal = $rental->calculateSubtotal();
$baseAmount = in_array($rental->tipe_rental, ['bulanan', 'tahunan']) 
    ? $rentalSubtotal 
    : $rental->total_biaya;
$sisaTagihan = max(0, $baseAmount - $totalDp - $totalPelunasan - $totalInvoicePayments);
```

**Tambahan Variable ke View**:
```php
// Line ~1583
'baseAmount',      // NEW: Base amount untuk hitung lunas
'rentalSubtotal'   // NEW: Subtotal rental (untuk reference)
```

---

### 3. **show_booking.blade.php**
**Path**: `resources/views/admin/booking/show_booking.blade.php`

**Perubahan**:
```php
// Line ~117-120
// OLD:
if ($totalTerbayar >= ($totalBiaya ?? 0)) {
    $globalPaymentStatus = 'paid'; // LUNAS
}

// NEW:
if ($totalTerbayar >= ($baseAmount ?? 0)) {
    $globalPaymentStatus = 'paid'; // LUNAS
}
```

**Komentar Ditambahkan**:
```php
// Line ~115-116
// Determine payment status GLOBAL untuk SEMUA rental
// PATOKAN: Bulanan/Tahunan pakai baseAmount (subtotal), Harian pakai totalBiaya
```

---

### 4. **show.blade.php** (Rental Detail)
**Path**: `resources/views/admin/rental/show.blade.php`

**Perubahan 1**:
```php
// Line ~310-313
// OLD:
if ($rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas) {
    $sudahBayar = $rental->total_biaya;
}
$sisa = max(0, $rental->total_biaya - $sudahBayar);

// NEW:
if ($rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas) {
    $sudahBayar = $baseAmount ?? $rental->total_biaya;
}
$sisa = max(0, ($baseAmount ?? $rental->total_biaya) - $sudahBayar);
```

**Perubahan 2**:
```php
// Line ~580-586
// OLD:
$sisaTagihan = $totalBiayaFinal - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0) - ($totalInvoicePayments ?? 0);

// NEW:
$baseAmountView = in_array($rental->tipe_rental, ['bulanan', 'tahunan']) 
    ? $subTotalSebelumPajak 
    : $totalBiayaFinal;
$sisaTagihan = $baseAmountView - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0) - ($totalInvoicePayments ?? 0);
```

**Komentar Ditambahkan**:
```php
// ✅ PATOKAN LUNAS: Bulanan/Tahunan pakai subtotal, Harian pakai total final
```

---

### 5. **ANALISIS_ALUR_INVOICE_KEUANGAN.md**
**Path**: `ANALISIS_ALUR_INVOICE_KEUANGAN.md`

**Perubahan**:
- Section "Patokan Status LUNAS" di-rewrite lengkap
- Menambahkan penjelasan detail perbedaan harian vs bulanan/tahunan
- Contoh perhitungan untuk setiap tipe rental
- Update formula dan flow check

---

## ✅ Testing Checklist

### Test Case 1: Rental Harian (Pakai total_biaya)
```
Subtotal:        Rp 1.400.000
PPN 11%:         Rp   154.000
PPH 2%:          Rp    31.080
Total Biaya:     Rp 1.522.920  ← PATOKAN

DP:              Rp   500.000
Pelunasan:       Rp 1.022.920
━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Sisa:            Rp         0  ✓ LUNAS
```

### Test Case 2: Rental Bulanan (Pakai subtotal)
```
Subtotal:        Rp 15.000.000  ← PATOKAN
PPN 11%:         Rp  1.650.000
PPH 2%:          Rp    333.000
(hanya informasi)

Invoice 1:       Rp  5.000.000
Invoice 2:       Rp  5.000.000
Invoice 3:       Rp  5.000.000
━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total Paid:      Rp 15.000.000
Sisa:            Rp         0  ✓ LUNAS
```

### Test Case 3: Rental Tahunan (Pakai subtotal)
```
Subtotal:        Rp 60.000.000  ← PATOKAN
PPN 11%:         Rp  6.600.000
PPH 2%:          Rp  1.332.000
(hanya informasi)

DP:              Rp 10.000.000
Invoice 1-12:    Rp 50.000.000
━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total Paid:      Rp 60.000.000
Sisa:            Rp         0  ✓ LUNAS
```

### Test Case 4: Booking Multi-Kendaraan Bulanan
```
Rental 1 subtotal:  Rp  5.000.000
Rental 2 subtotal:  Rp  7.000.000
Rental 3 subtotal:  Rp  3.000.000
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total Subtotal:     Rp 15.000.000  ← PATOKAN

DP Booking:         Rp  5.000.000
Invoice Payments:   Rp 10.000.000
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total Terbayar:     Rp 15.000.000
Sisa:               Rp         0  ✓ LUNAS
```

---

## 🎯 Alasan Perubahan

### Masalah Lama:
1. **Rental bulanan/tahunan tidak pernah LUNAS** meski invoice sudah dibayar penuh
2. **Selisih pajak** menyebabkan sisa tagihan tidak pernah nol
3. **Customer bingung** karena sudah bayar invoice lengkap tapi status belum lunas

### Solusi Baru:
1. **Bulanan/Tahunan pakai subtotal** (tanpa pajak) sebagai patokan
2. **Pajak ditangani di level invoice**, bukan di level rental
3. **Status LUNAS** tercapai ketika semua invoice periode sudah dibayar

### Logika Bisnis:
- **Harian**: Pembayaran 1x selesai, customer bayar total termasuk pajak → pakai `total_biaya`
- **Bulanan/Tahunan**: Pembayaran cicilan per periode via invoice → pakai `subtotal` (pajak di invoice)

---

## 📌 Important Notes

### Field Database:
```sql
-- rentals table
biaya_dasar           BIGINT  -- Biaya kendaraan saja
biaya_tambahan_total  BIGINT  -- Biaya driver + extras
subtotal              BIGINT  -- biaya_dasar + biaya_tambahan (WITHOUT tax)
total_biaya           BIGINT  -- subtotal + PPN - PPH (WITH tax)
```

### Method Model:
```php
// Rental.php
$rental->calculateSubtotal()      // Returns subtotal (WITHOUT tax)
$rental->calculateTotalBiaya()    // Returns total_biaya (WITH tax)
```

### Check Tipe Rental:
```php
in_array($rental->tipe_rental, ['bulanan', 'tahunan'])  // TRUE = pakai subtotal
```

---

## 🔍 How to Verify

### 1. Check Database Value:
```sql
SELECT 
    id,
    no_rental,
    tipe_rental,
    biaya_dasar,
    biaya_tambahan_total,
    subtotal,
    total_biaya,
    nominal_dp,
    nominal_pelunasan,
    status_pembayaran
FROM rentals
WHERE tipe_rental IN ('bulanan', 'tahunan')
ORDER BY id DESC
LIMIT 10;
```

### 2. Check Invoice Payments:
```sql
SELECT 
    r.no_rental,
    r.tipe_rental,
    r.subtotal,
    r.total_biaya,
    SUM(p.amount) as total_invoice_payments,
    r.subtotal - SUM(p.amount) as sisa_from_subtotal,
    r.total_biaya - SUM(p.amount) as sisa_from_total
FROM rentals r
LEFT JOIN invoices i ON i.no_rental = r.no_rental
LEFT JOIN payments p ON p.invoice_id = i.id
WHERE r.tipe_rental = 'bulanan'
GROUP BY r.id;
```

### 3. Test di UI:
1. Buat rental bulanan 3 bulan
2. Generate invoice per bulan
3. Bayar semua invoice
4. Cek status rental → harus **LUNAS** ✓

---

## 🚨 Breaking Changes

### Impact:
- **Status LUNAS** untuk rental bulanan/tahunan yang existing mungkin berubah
- Rental yang sebelumnya "belum lunas" bisa jadi "lunas" setelah update

### Migration Recommendation:
```php
// Optional: Update status_pembayaran existing rentals
DB::statement("
    UPDATE rentals 
    SET status_pembayaran = 'lunas'
    WHERE tipe_rental IN ('bulanan', 'tahunan')
    AND (
        subtotal <= (
            COALESCE(nominal_dp, 0) + 
            COALESCE(nominal_pelunasan, 0) + 
            (SELECT COALESCE(SUM(p.amount), 0) 
             FROM invoices i 
             LEFT JOIN payments p ON p.invoice_id = i.id 
             WHERE i.no_rental = rentals.no_rental)
        )
    )
");
```

---

## 📖 Documentation Updated

1. ✅ `ANALISIS_ALUR_INVOICE_KEUANGAN.md` - Full rewrite section "Patokan Status LUNAS"
2. ✅ `CHANGELOG_PATOKAN_LUNAS.md` - This file (changelog detail)

---

## 👥 Review Checklist

- [ ] Code review by senior developer
- [ ] Test semua tipe rental (harian, bulanan, tahunan)
- [ ] Test booking multi-kendaraan
- [ ] Verify existing data tidak rusak
- [ ] Update dokumentasi user manual (jika ada)

---

## 📅 Timeline

- **2026-11-29**: Requirement clarification
- **2026-11-29**: Code implementation
- **2026-11-29**: Documentation update
- **TBD**: Testing & QA
- **TBD**: Deployment to production

---

## 🎓 Summary

**What Changed**:
- Patokan LUNAS untuk bulanan/tahunan: `total_biaya` → `subtotal`

**Why**:
- Invoice payment hanya cover subtotal (pajak ditangani di invoice)
- Status LUNAS harus match dengan total invoice payments

**How**:
- Check `tipe_rental` → if bulanan/tahunan, use `subtotal`, else use `total_biaya`

**Impact**:
- Status LUNAS lebih akurat untuk rental berkala (bulanan/tahunan)
- Customer experience lebih baik (status lunas ketika invoice lengkap)

---

📅 **Document Created**: 2026-11-29  
👤 **Author**: Kiro AI Assistant  
✅ **Status**: Implementation Complete

**END OF CHANGELOG**
