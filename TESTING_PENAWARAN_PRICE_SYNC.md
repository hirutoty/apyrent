# Testing Guide: Penawaran Price Sync

## 🎯 Objective
Memastikan Rental Price di Penawaran **diambil dari rental.biaya_perkendaraan** dan **sync 2-arah** dengan data rental.

---

## ✅ Test Case 1: Create Rental → Check biaya_perkendaraan

### Steps:
1. Buka `/admin/rental`
2. Klik "Tambah Rental"
3. Isi form:
   - Member: Pilih member
   - Tipe Rental: **Bulanan**
   - Durasi: **12** bulan
   - Kendaraan: **Toyota Avanza B 1234 XY**
4. Klik "Simpan"

### Expected Result:
```sql
-- Check database
SELECT id, no_rental, kendaraan_id, tipe_rental, 
       biaya_perkendaraan, biaya_dasar, status
FROM rentals 
WHERE no_rental = 'RNT-202611-XXXX';

-- Expected:
-- biaya_perkendaraan = harga_sewa_per_bulan (dari kendaraan master)
-- biaya_dasar = biaya_perkendaraan × 12
-- status = 'booking'
```

**✅ PASS if**: `biaya_perkendaraan` NOT NULL dan sesuai dengan harga di master kendaraan

---

## ✅ Test Case 2: Create Penawaran from Rental → Auto-fill Price

### Steps:
1. Buka `/admin/penawaran`
2. Klik "Tambah Penawaran"
3. Di dropdown "Pilih No Rental": Pilih rental dari Test Case 1
4. **JANGAN SAVE DULU** → Check field "Rental Price"

### Expected Result:
```
Field "Rental Price" = nilai biaya_perkendaraan dari rental
Field "Rental Price" = EDITABLE (bukan readonly)
Field "Rental Price" = punya border putih (bukan bg-gray-50)
```

**✅ PASS if**: 
- Rental Price auto-fill dari rental.biaya_perkendaraan
- Field Rental Price bisa diedit (bukan readonly)

---

## ✅ Test Case 3: Edit Price di Penawaran → Save → Check Sync

### Steps:
1. Lanjut dari Test Case 2 (modal masih terbuka)
2. Edit field "Rental Price": Ubah jadi **5500000** (misalnya diskon)
3. Isi field lain:
   - Kepada: PT Test
   - UP: Pak Budi
   - Perihal: Penawaran Test
   - Staff: Direktur Utama (CEO)
   - Nama Staff: John Doe
   - Masa Penawaran: 30 Hari
4. Klik "Simpan"

### Expected Result:
```sql
-- Check penawaran items
SELECT id, penawaran_id, rental_id, kendaraan_id, price
FROM inv_penawaran_items
WHERE penawaran_id = (SELECT id FROM inv_penawarans WHERE no_penawaran = 'PNW-202611-XXXX');

-- Check rentals (SHOULD UPDATE)
SELECT id, no_rental, biaya_perkendaraan
FROM rentals
WHERE id = <rental_id_from_penawaran_items>;
```

**Expected Values:**
```
inv_penawaran_items.price = 5500000
rentals.biaya_perkendaraan = 5500000  ← UPDATED!
rentals.biaya_dasar = 5500000 × durasi (e.g., 5500000 × 12 = 66000000)  ← RECALCULATED!
rentals.subtotal = biaya_dasar + biaya_driver + biaya_sopir  ← RECALCULATED!
rentals.total_biaya = subtotal + PPN - PPH  ← RECALCULATED!
bookings.biaya_kendaraan = 66000000  ← UPDATED!
bookings.subtotal = same as rentals.subtotal  ← UPDATED!
bookings.total_biaya = same as rentals.total_biaya  ← UPDATED!
```

**✅ PASS if**: 
- `rentals.biaya_perkendaraan` UPDATE ke 5500000
- `rentals.biaya_dasar` RECALCULATED correctly
- `rentals.subtotal` RECALCULATED correctly
- `rentals.total_biaya` RECALCULATED correctly
- `bookings` table juga ter-update

---

## ✅ Test Case 4: Edit Penawaran → Change Price → Check Sync

### Steps:
1. Buka `/admin/penawaran`
2. Klik "Edit" pada penawaran dari Test Case 3
3. Field "Rental Price" seharusnya show **5500000**
4. Ubah jadi **6000000** (markup)
5. Klik "Update"

### Expected Result:
```sql
SELECT biaya_perkendaraan, biaya_dasar, subtotal, total_biaya
FROM rentals 
WHERE id = <rental_id>;

-- Expected: 
-- biaya_perkendaraan = 6000000 (updated from 5500000)
-- biaya_dasar = 6000000 × durasi (recalculated)
-- subtotal = biaya_dasar + biaya_driver + biaya_sopir (recalculated)
-- total_biaya = subtotal + PPN - PPH (recalculated)
```

**✅ PASS if**: 
- `rentals.biaya_perkendaraan` UPDATE ke 6000000
- All derived fields recalculated correctly

---

## ✅ Test Case 5: Multiple Kendaraan → Individual Price Sync

### Steps:
1. Create rental booking dengan **3 kendaraan berbeda** (same no_rental)
   - Kendaraan A: biaya_perkendaraan = 5000000
   - Kendaraan B: biaya_perkendaraan = 6000000
   - Kendaraan C: biaya_perkendaraan = 7000000
2. Create penawaran from rental → all 3 auto-fill
3. Edit price:
   - Kendaraan A: 4800000 (diskon)
   - Kendaraan B: 6000000 (unchanged)
   - Kendaraan C: 7500000 (markup)
4. Save penawaran

### Expected Result:
```sql
SELECT r.id, r.kendaraan_id, r.biaya_perkendaraan, i.price
FROM rentals r
JOIN inv_penawaran_items i ON i.rental_id = r.id
WHERE r.no_rental = 'RNT-202611-XXXX';
```

**Expected Values:**
```
Rental A: biaya_perkendaraan = 4800000, biaya_dasar = 4800000 × durasi, item.price = 4800000 ✅
Rental B: biaya_perkendaraan = 6000000, biaya_dasar = 6000000 × durasi, item.price = 6000000 ✅
Rental C: biaya_perkendaraan = 7500000, biaya_dasar = 7500000 × durasi, item.price = 7500000 ✅

(All subtotal & total_biaya recalculated accordingly)
```

**✅ PASS if**: Setiap rental.biaya_perkendaraan sync dengan item.price-nya masing-masing, dan semua field turunan ter-recalculate

---

## ✅ Test Case 6: Edit Penawaran → Remove 1 Kendaraan → Check Sync

### Steps:
1. Edit penawaran from Test Case 5
2. **Hapus Kendaraan B** dari list (klik tombol trash)
3. Update penawaran

### Expected Result:
```sql
-- Kendaraan B should NOT be in penawaran items anymore
SELECT * FROM inv_penawaran_items 
WHERE penawaran_id = <id> AND rental_id = <rental_B_id>;
-- Result: 0 rows

-- But rental.biaya_perkendaraan should still have last value
SELECT biaya_perkendaraan FROM rentals WHERE id = <rental_B_id>;
-- Result: 6000000 (unchanged, NOT reset)
```

**✅ PASS if**: 
- Kendaraan B removed from penawaran items
- `rentals.biaya_perkendaraan` for Kendaraan B tetap 6000000 (tidak reset)

---

## ✅ Test Case 7: Approve Penawaran → Check Rental Status

### Steps:
1. Buka `/admin/penawaran`
2. Klik "Approve" pada penawaran Test Case 5
3. Upload PDF signed
4. Approve

### Expected Result:
```sql
-- Check rentals status
SELECT id, no_rental, status, biaya_perkendaraan
FROM rentals
WHERE no_rental = 'RNT-202611-XXXX';
```

**Expected Values:**
```
Rental A: status = 'aktif', biaya_perkendaraan = 4800000 (preserved)
Rental B: status = 'batal' (removed from penawaran)
Rental C: status = 'aktif', biaya_perkendaraan = 7500000 (preserved)
```

**✅ PASS if**: `biaya_perkendaraan` tetap sama setelah approve (tidak berubah)

---

## ⚠️ Edge Cases to Test

### Edge Case 1: Price = 0 (Free Rental)
```
Steps:
1. Create penawaran from rental
2. Set price = 0
3. Save

Expected: 
- rentals.biaya_perkendaraan = 0 (allowed)
- No validation error
```

### Edge Case 2: Edit Penawaran WITHOUT rental_id
```
Steps:
1. Edit penawaran yang dibuat manual (bukan from rental booking)
2. rental_id = NULL
3. Edit price → Save

Expected:
- Penawaran item.price updated
- rentals.biaya_perkendaraan NOT updated (karena rental_id NULL)
- No error
```

### Edge Case 3: Decimal Price
```
Steps:
1. Create penawaran from rental
2. Set price = 5500000.50
3. Save

Expected:
- rentals.biaya_perkendaraan = 5500000.50
- inv_penawaran_items.price = 5500000.50
```

---

## 🔍 SQL Queries for Verification

### Check Sync Status:
```sql
SELECT 
    r.id AS rental_id,
    r.no_rental,
    k.merk || ' - ' || k.nopol AS kendaraan,
    r.biaya_perkendaraan AS rental_rate,
    r.biaya_dasar,
    r.subtotal,
    r.total_biaya,
    i.price AS penawaran_price,
    CASE 
        WHEN r.biaya_perkendaraan = i.price THEN '✅ SYNC'
        ELSE '❌ OUT OF SYNC'
    END AS status
FROM rentals r
LEFT JOIN inv_penawaran_items i ON i.rental_id = r.id
LEFT JOIN kendaraan k ON k.id = r.kendaraan_id
WHERE r.no_rental = 'RNT-202611-XXXX';
```

### Check All Penawaran Items:
```sql
SELECT 
    p.no_penawaran,
    p.status,
    i.rental_id,
    k.merk || ' - ' || k.nopol AS kendaraan,
    i.price AS item_price,
    r.biaya_perkendaraan AS rental_price
FROM inv_penawarans p
JOIN inv_penawaran_items i ON i.penawaran_id = p.id
LEFT JOIN rentals r ON r.id = i.rental_id
LEFT JOIN kendaraan k ON k.id = i.kendaraan_id
ORDER BY p.created_at DESC
LIMIT 10;
```

---

## 📊 Success Criteria

**ALL tests PASS if:**
1. ✅ Rental price auto-fill dari `rental.biaya_perkendaraan`
2. ✅ Field price EDITABLE di form penawaran
3. ✅ Save penawaran → UPDATE `rental.biaya_perkendaraan`
4. ✅ Edit penawaran → UPDATE `rental.biaya_perkendaraan`
5. ✅ Multiple kendaraan → individual sync
6. ✅ Remove kendaraan → preserve last price (no reset)
7. ✅ Edge cases handled correctly

---

**Testing Date**: _____________________  
**Tester**: _____________________  
**Result**: ⬜ PASS / ⬜ FAIL  
**Notes**: _____________________
