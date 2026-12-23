# Changelog: Penawaran Price Sync dengan Rental

## 📋 Summary
Update sistem Penawaran agar **Rental Price** diambil dari `rental.biaya_perkendaraan` dan sinkronisasi 2 arah dengan data rental, **termasuk recalculate biaya_dasar, subtotal, dan total_biaya**.

## 🎯 Requirement
1. ✅ Saat load penawaran dari rental booking → ambil harga dari `rental.biaya_perkendaraan`
2. ✅ Field "Rental Price" di form penawaran bisa **DIEDIT**
3. ✅ Saat save/update penawaran → **UPDATE `rental.biaya_perkendaraan`** dengan nilai baru
4. ✅ **RECALCULATE** `biaya_dasar`, `subtotal`, dan `total_biaya` di rental & booking

## 🔧 Changes Made

### 1. **Controller: InvPenawaranController.php**

#### A. Method `getRentalBookings()` (line ~780)
```php
// ✅ ADDED: Include biaya_perkendaraan in response
return [
    'id' => $rental->id,
    'no_rental' => $rental->no_rental,
    'kendaraan_id' => $rental->kendaraan_id,
    // ... other fields
    'biaya_perkendaraan' => $rental->biaya_perkendaraan ?? 0, // ✅ NEW
];
```

#### B. Method `store()` (line ~230)
```php
foreach ($request->kendaraan_id as $i => $kendaraan) {
    InvPenawaranItem::create([...]);
    
    // ✅ NEW: Update biaya_perkendaraan + recalculate di rental
    if (isset($request->rental_id[$i]) && $request->rental_id[$i]) {
        $rental = \App\Models\Rental::find($request->rental_id[$i]);
        if ($rental) {
            // 1. Update biaya_perkendaraan
            $rental->biaya_perkendaraan = $request->price[$i];
            
            // 2. Recalculate biaya_dasar = biaya_perkendaraan × durasi
            $durasi = $rental->durasi_hari ?? $rental->durasi_bulan ?? $rental->durasi_tahun ?? 0;
            $rental->biaya_dasar = $request->price[$i] * $durasi;
            
            // 3. Recalculate subtotal = biaya_dasar + biaya_driver + biaya_sopir
            $biayaSopir = ($rental->biaya_bensin ?? 0) + ($rental->biaya_toll ?? 0) 
                        + ($rental->biaya_parkir ?? 0) + ($rental->uang_makan ?? 0);
            if ($rental->status_pembookingan === 'exclude') $biayaSopir = 0;
            $rental->subtotal = $rental->biaya_dasar + ($rental->biaya_driver ?? 0) + $biayaSopir;
            
            // 4. Recalculate total_biaya = subtotal + PPN - PPH
            $ppnNominal = round($rental->subtotal * ($rental->ppn ?? 0) / 100);
            $afterPpn = $rental->subtotal + $ppnNominal;
            $pphNominal = round($afterPpn * ($rental->pph ?? 0) / 100);
            $rental->total_biaya = $afterPpn - $pphNominal;
            $rental->save();
            
            // 5. Update booking also
            $booking = \App\Models\Booking::where('rental_id', $rental->id)->first();
            if ($booking) {
                $booking->update([
                    'biaya_kendaraan' => $rental->biaya_dasar,
                    'subtotal' => $rental->subtotal,
                    'ppn_nominal' => $ppnNominal,
                    'pph_nominal' => $pphNominal,
                    'total_biaya' => $rental->total_biaya,
                    'sisa_tagihan' => $rental->total_biaya - ($booking->total_pembayaran ?? 0),
                ]);
            }
        }
    }
}
```

#### C. Method `update()` (line ~380)
```php
foreach ($request->kendaraan_id as $i => $kendaraan) {
    $item = InvPenawaranItem::create([...]);
    
    // ✅ NEW: Update biaya_perkendaraan + recalculate di rental
    if ($rentalId) {
        $rental = \App\Models\Rental::find($rentalId);
        if ($rental) {
            // Same logic as store()
            $rental->biaya_perkendaraan = $request->price[$i];
            // ... recalculate biaya_dasar, subtotal, total_biaya
            $rental->save();
            // ... update booking
        }
    }
}
```

### 2. **View: resources/views/admin/penawaran/index.blade.php**

#### A. Function `tambahBarisFromRental()` (line ~1200)
```javascript
// ✅ CHANGED: Ambil harga dari rental.biaya_perkendaraan (editable)
const priceInput = newRow.querySelector('.price');
priceInput.value = rental.biaya_perkendaraan || 0;
priceInput.classList.remove('bg-gray-50'); // Make editable
priceInput.removeAttribute('readonly');

// ❌ REMOVED: Kalkulasi dari kendaraan master
// updateTambahRowPrice(newRow);
```

#### B. Template Row (line ~850)
```html
<!-- ✅ CHANGED: Price field editable dengan oninput event -->
<td class="border p-2">
    <input type="number" name="price[]" value="0"
        class="price w-full border rounded p-2"
        oninput="hitungTotal()">
</td>
```

#### C. Function `buildEditRow()` (line ~1100)
```javascript
// ✅ CHANGED: Use item.price directly (from penawaran item)
const harga = item.price ?? 0;

// HTML output
`<input type="number" name="price[]" value="${harga}" 
    class="price w-full border rounded p-2" 
    oninput="hitungEditTotal()">`
```

## 🔄 Data Flow

```
┌────────────────────────────────────────────────────────────┐
│                    ALUR LENGKAP                            │
└────────────────────────────────────────────────────────────┘

1. CREATE RENTAL BOOKING
   User input: tipe_rental, durasi, kendaraan_id
   ↓
   RentalController::store()
   ↓
   Simpan ke rentals:
   - biaya_perkendaraan (dari kendaraan master + tipe rental)
   - status = 'booking'

2. CREATE PENAWARAN FROM RENTAL
   User pilih: No Rental di dropdown
   ↓
   JavaScript: autoFillFromRental()
   ↓
   Fetch: /admin/penawaran/rental-bookings
   ↓
   Load data rental → termasuk biaya_perkendaraan
   ↓
   tambahBarisFromRental(rental)
   ↓
   Field "Rental Price" = rental.biaya_perkendaraan (EDITABLE)

3. USER EDIT HARGA DI PENAWARAN
   User ubah nilai di field "Rental Price"
   ↓
   Event: oninput="hitungTotal()"
   ↓
   Total recalculated

4. SAVE PENAWARAN
   User klik "Simpan"
   ↓
   Submit form → InvPenawaranController::store()
   ↓
   Foreach item:
   - Insert ke inv_penawaran_items (price = user input)
   - UPDATE rentals.biaya_perkendaraan = user input  ✅ SYNC
   - RECALCULATE rentals.biaya_dasar = biaya_perkendaraan × durasi
   - RECALCULATE rentals.subtotal = biaya_dasar + biaya_driver + biaya_sopir
   - RECALCULATE rentals.total_biaya = subtotal + PPN - PPH
   - UPDATE bookings (biaya_kendaraan, subtotal, ppn_nominal, pph_nominal, total_biaya)
   
5. EDIT PENAWARAN
   User edit penawaran existing
   ↓
   Load: edit() method returns items with price
   ↓
   buildEditRow() menggunakan item.price (bukan kalkulasi ulang)
   ↓
   User ubah harga → klik "Update"
   ↓
   InvPenawaranController::update()
   ↓
   UPDATE rentals.biaya_perkendaraan = new price  ✅ SYNC
   RECALCULATE semua field turunan (biaya_dasar, subtotal, total_biaya)
   UPDATE bookings juga
```

## 📊 Before vs After

### **BEFORE (Old System)**
```
Penawaran Price = kalkulasi dari kendaraan master
├─ Harian  : kendaraan.harga_sewa_per_hari
├─ Bulanan : kendaraan.harga_sewa_per_bulan
└─ Tahunan : kendaraan.harga_sewa_per_bulan × 12

❌ Harga di penawaran TIDAK editable
❌ Tidak sync dengan rental.biaya_perkendaraan
❌ rental.biaya_perkendaraan tidak digunakan
❌ Tidak recalculate biaya turunan
```

### **AFTER (New System)**
```
Penawaran Price = rental.biaya_perkendaraan
├─ Load dari rentals table (historical rate)
├─ EDITABLE di form penawaran
├─ Perubahan di-sync balik ke rentals table
└─ AUTO RECALCULATE semua field turunan

✅ Harga di penawaran EDITABLE
✅ 2-way sync dengan rental.biaya_perkendaraan
✅ Historical rate preserved per rental
✅ Diskon/markup bisa dilakukan di penawaran
✅ AUTO RECALCULATE:
   - biaya_dasar = biaya_perkendaraan × durasi
   - subtotal = biaya_dasar + biaya_driver + biaya_sopir
   - total_biaya = subtotal + PPN - PPH
✅ Booking table juga ikut ter-update
```

## 🎯 Benefits

1. **Historical Accuracy**: Harga yang ditampilkan di penawaran = harga saat rental dibuat (bukan harga master saat ini)
2. **Flexibility**: User bisa negosiasi/diskon harga di penawaran tanpa ubah master data
3. **Data Consistency**: 2-way sync memastikan rental dan penawaran always in sync
4. **Audit Trail**: `biaya_perkendaraan` di rental jadi single source of truth untuk rate negotiation
5. **Auto Recalculation**: Semua field turunan (biaya_dasar, subtotal, total_biaya) otomatis ter-update
6. **Booking Sync**: Table bookings juga ikut ter-update untuk maintain data integrity

## ⚠️ Important Notes

1. **Readonly vs Editable**:
   - `biaya_perkendaraan` di **Rental Form**: Auto-calculated, bisa diedit
   - `biaya_perkendaraan` di **Penawaran**: Dari rental, bisa diedit, sync balik ke rental

2. **Kalkulasi Function**:
   - `kalkulasiHarga()` function MASIH ADA untuk fallback manual add kendaraan
   - Tapi TIDAK dipakai lagi saat load from rental booking

3. **Validation**:
   - Price field tetap required di validation
   - Min value: 0 (allow zero for free rental)

## 🧪 Testing Checklist

- [ ] Create rental booking → biaya_perkendaraan tersimpan
- [ ] Create penawaran from rental → price auto-fill dari rental.biaya_perkendaraan
- [ ] Edit price di penawaran → save → check rentals table (should update)
- [ ] Edit penawaran existing → price tetap sama
- [ ] Edit price di penawaran existing → update → check rentals table
- [ ] Multiple kendaraan dalam 1 no_rental → semua price sync correctly

## 📝 Database Schema Reference

```sql
-- Table: rentals
ALTER TABLE rentals ADD COLUMN biaya_perkendaraan DECIMAL(15,2);

-- Table: inv_penawaran_items (unchanged)
-- Column 'price' menyimpan harga dari form penawaran
```

---

**Date**: 2026-11-24  
**Author**: Kiro AI Assistant  
**Related**: CHANGELOG_TIPE_RENTAL_BIAYA.md
