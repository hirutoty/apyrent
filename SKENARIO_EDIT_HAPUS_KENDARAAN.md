# 📝 SKENARIO: Edit Penawaran & Hapus Kendaraan

**Tanggal:** 9 November 2026  
**Status:** ✅ FIXED - Kendaraan yang dibatalkan dikembalikan ke `tersedia`

---

## 🎬 CONTOH KASUS

### **Langkah Awal:**

1. **Create Rental Booking dengan 2 Kendaraan:**
   ```
   No Rental: RNT-20261109-001
   Status: booking
   
   Kendaraan:
   ├─ Rental ID 1: Avanza (B 1234 CD)
   └─ Rental ID 2: Xenia (B 5678 EF)
   ```

2. **Create Penawaran dari Rental:**
   ```
   No Penawaran: PNW-202611-0001
   Status: pending
   
   Items:
   ├─ Item 1: Avanza → rental_id = 1
   └─ Item 2: Xenia → rental_id = 2
   ```

---

### **User Action: Edit Penawaran → Hapus Xenia**

```
EDIT FORM:
✅ Avanza tetap ada
❌ Xenia dihapus dari list
```

---

## 🔄 ALUR SYSTEM (Step-by-Step)

### **1. Saat Update Penawaran (`InvPenawaranController::update()`)**

```php
// ❌ HAPUS SEMUA items lama
$penawaran->items()->delete();

// ✅ INSERT items baru (HANYA yang masih di form)
foreach ($request->kendaraan_id as $i => $kendaraan) {
    InvPenawaranItem::create([
        'rental_id' => $request->rental_id[$i], // Avanza (ID=1)
        ...
    ]);
}
```

**Result di Database:**

| Table | Before Update | After Update |
|-------|---------------|--------------|
| `inv_penawaran_items` | 2 rows (Avanza, Xenia) | 1 row (Avanza only) |
| `rentals` | 2 rows (status=booking) | 2 rows (status=booking) |
| `kendaraan` | Both `disewa` | Both `disewa` |

⚠️ **Catatan:** Rental Xenia **MASIH ADA** di database, **BELUM** dibatalkan!

---

### **2. Saat Approve Penawaran (`InvPenawaranController::approve()`)**

#### **Step 1: Ambil rental_id yang APPROVED (masih ada di items)**

```php
$approvedRentalIds = $penawaran->items
    ->whereNotNull('rental_id')
    ->pluck('rental_id')
    ->unique()
    ->toArray();

// Result: [1] (HANYA Avanza!)
```

#### **Step 2: Ambil no_rental**

```php
$sampleRental = Rental::find($approvedRentalIds[0]);
$noRental = $sampleRental->no_rental; // 'RNT-20261109-001'
```

#### **Step 3: Aktivasi rental yang APPROVED**

```php
Rental::whereIn('id', [1]) // HANYA ID 1 (Avanza)
    ->update(['status' => 'aktif']);

// Result:
// Rental ID 1 (Avanza) → status = 'aktif' ✅
```

#### **Step 4: Update kendaraan yang APPROVED → disewa**

```php
$approvedKendaraanIds = Rental::whereIn('id', [1])
    ->pluck('kendaraan_id')
    ->toArray();

Kendaraan::whereIn('id', $approvedKendaraanIds)
    ->update(['status_kendaraan' => 'disewa']);

// Result:
// Kendaraan Avanza (B 1234 CD) → status_kendaraan = 'disewa' ✅
```

#### **Step 5: 🔥 CANCEL rental yang TIDAK di-approve**

**BEFORE FIX:**
```php
❌ $cancelledCount = Rental::where('no_rental', $noRental)
    ->whereNotIn('id', $approvedRentalIds)
    ->update(['status' => 'batal']);

// Problem: Kendaraan Xenia TIDAK dikembalikan ke 'tersedia'!
```

**AFTER FIX:**
```php
✅ // Ambil rental yang dibatalkan dulu
$cancelledRentals = Rental::where('no_rental', $noRental)
    ->whereNotIn('id', $approvedRentalIds)
    ->get();

$cancelledCount = $cancelledRentals->count();

if ($cancelledCount > 0) {
    // Ambil kendaraan_id yang dibatalkan
    $cancelledKendaraanIds = $cancelledRentals->pluck('kendaraan_id')->toArray();
    
    // Update status rental → batal
    Rental::where('no_rental', $noRental)
        ->whereNotIn('id', $approvedRentalIds)
        ->update(['status' => 'batal']);
    
    // ✅ NEW: Kembalikan status kendaraan → tersedia
    Kendaraan::whereIn('id', $cancelledKendaraanIds)
        ->update(['status_kendaraan' => 'tersedia']);
}
```

**Result:**
```
Rental ID 2 (Xenia):
├─ status: batal ✅
└─ kendaraan: B 5678 EF
   └─ status_kendaraan: tersedia ✅ (dikembalikan!)
```

---

## 📊 TABEL HASIL AKHIR

### **rentals Table:**

| ID | no_rental | kendaraan_id | status | Keterangan |
|----|-----------|--------------|--------|------------|
| 1 | RNT-20261109-001 | Avanza | `aktif` | ✅ Di-approve |
| 2 | RNT-20261109-001 | Xenia | `batal` | ❌ Dibatalkan otomatis |

### **kendaraan Table:**

| ID | nopol | merk | status_kendaraan | Keterangan |
|----|-------|------|------------------|------------|
| Avanza | B 1234 CD | Avanza | `disewa` | ✅ Sedang disewa (aktif) |
| Xenia | B 5678 EF | Xenia | `tersedia` | ✅ Dikembalikan (freed) |

### **inv_penawaran_items Table:**

| ID | penawaran_id | rental_id | kendaraan_id | Keterangan |
|----|--------------|-----------|--------------|------------|
| 1 | PNW-202611-0001 | 1 | Avanza | ✅ Masih ada |
| ~~2~~ | ~~PNW-202611-0001~~ | ~~2~~ | ~~Xenia~~ | ❌ Dihapus saat update |

---

## ✅ FITUR YANG SUDAH DIPERBAIKI

### **1. Auto-Cancel Rental yang Dihapus**
- ✅ Rental yang dihapus dari penawaran → otomatis status `batal`

### **2. Free Kendaraan yang Dibatalkan**
- ✅ Kendaraan dari rental yang dibatalkan → status `tersedia`
- ✅ Kendaraan bisa digunakan untuk rental lain

### **3. Informasi di Success Message**
- ✅ Admin tahu berapa rental yang dibatalkan
- ✅ Contoh: "Penawaran berhasil di-approve. Rental terkait telah diaktifkan. (1 rental dibatalkan karena dihapus dari penawaran)"

### **4. Logging untuk Audit**
```php
\Log::info('APPROVE: Cancelled rentals & freed kendaraan', [
    'cancelled_count' => 1,
    'cancelled_rental_ids' => [2],
    'freed_kendaraan_count' => 1,
    'freed_kendaraan_ids' => ['Xenia'],
]);
```

---

## 🧪 TEST SCENARIOS

### **Test Case 1: Hapus 1 dari 2 Kendaraan**

**Setup:**
- Rental booking dengan 2 kendaraan (Avanza, Xenia)
- Buat penawaran dari rental

**Steps:**
1. Edit penawaran → hapus Xenia
2. Approve penawaran

**Expected:**
- ✅ Avanza rental: `aktif`, kendaraan: `disewa`
- ✅ Xenia rental: `batal`, kendaraan: `tersedia`
- ✅ Success message: "... (1 rental dibatalkan ...)"

---

### **Test Case 2: Hapus Semua Kendaraan (Edge Case)**

**Setup:**
- Rental booking dengan 2 kendaraan (Avanza, Xenia)
- Buat penawaran dari rental

**Steps:**
1. Edit penawaran → hapus SEMUA kendaraan
2. Try to save

**Expected:**
- ❌ Error validation: "Minimal satu kendaraan harus dipilih"
- ℹ️ Tidak bisa save penawaran tanpa kendaraan

---

### **Test Case 3: Tambah Kendaraan Baru (Not Supported)**

**Setup:**
- Rental booking dengan 1 kendaraan (Avanza)
- Buat penawaran dari rental

**Steps:**
1. Edit penawaran → tambah Xenia manual (tanpa rental)
2. Try to save

**Expected:**
- ❌ Error validation: "rental_id required"
- ℹ️ Tidak bisa tambah kendaraan baru tanpa buat rental booking dulu

---

## ⚠️ CATATAN PENTING

### **1. Edit Penawaran = Hapus & Insert Ulang**
- Saat edit, SEMUA items lama dihapus
- Items baru di-insert dari scratch
- **Implikasi:** Rental yang tidak ada di form baru akan "hilang" dari penawaran

### **2. Rental Booking Tidak Bisa Diedit**
- Sekali rental booking dibuat, tidak bisa edit
- Untuk tambah/kurang kendaraan → buat rental booking baru

### **3. Approve = Final Decision**
- Setelah approve, rental yang tidak ada di penawaran = `batal`
- Kendaraan yang dibatalkan = `tersedia` (free untuk rental lain)

### **4. No Undo After Approve**
- Setelah approve, tidak bisa undo
- Rental yang dibatalkan **TIDAK BISA** di-reactivate
- Harus buat rental booking baru jika ingin rental lagi

---

## 📖 WORKFLOW YANG BENAR

```
1. PLANNING
   └─ Tentukan kendaraan yang akan dirental
   └─ Buat rental booking dengan SEMUA kendaraan yang dibutuhkan

2. CREATE PENAWARAN
   └─ Pilih rental booking
   └─ Items auto-fill
   └─ ⚠️ Jika perlu edit → edit SEKARANG (sebelum approve)

3. REVIEW & ADJUST
   └─ Cek penawaran
   └─ Edit jika perlu (hapus/adjust items)
   └─ Generate draft PDF

4. APPROVE
   └─ Upload PDF yang sudah ditandatangani
   └─ Sistem otomatis:
      ├─ Aktivasi rental yang approved
      ├─ Batalkan rental yang dihapus
      └─ Free kendaraan yang dibatalkan

5. PAYMENT & COMPLETION
   └─ Input pembayaran
   └─ Upload dokumen
   └─ Complete rental
```

---

## 🐛 POTENTIAL BUGS (Future Improvement)

### **1. Concurrent Edit**
- Jika 2 admin edit penawaran bersamaan → race condition
- **Solution:** Add optimistic locking (version column)

### **2. Orphan Rentals**
- Jika delete penawaran, rental tidak ikut terhapus
- **Solution:** Add cascade delete atau soft delete

### **3. Partial Approval**
- Tidak bisa approve sebagian kendaraan
- **Solution:** Add checkbox per item untuk selektif approve

---

**Status:** ✅ FIXED & DOCUMENTED  
**Version:** 1.1

