# 🚗 FITUR AUTO-GROUPING KENDARAAN DI PENAWARAN

**Tanggal:** 12 Desember 2026  
**File:** `app/Http/Controllers/Admin/InvPenawaranController.php`

---

## 🎯 **TUJUAN**

Kendaraan dengan **merk sama** dan **nopol kosong/NULL** akan otomatis di-group menjadi **1 baris** dengan **qty** yang sesuai di form Penawaran/Kontrak/Invoice.

### **Contoh:**

**SEBELUM** (tanpa grouping):
```
Rental Booking RNT-001:
- Avanza (nopol NULL) - qty: 1
- Avanza (nopol NULL) - qty: 1  
- Avanza (nopol NULL) - qty: 1
```

**SESUDAH** (dengan grouping):
```
Penawaran dari RNT-001:
- Avanza (3 unit) - qty: 3 ✅
```

---

## 📋 **LOGIKA AUTO-GROUPING**

### **Kondisi untuk Di-Group:**
1. ✅ Merk kendaraan **sama**
2. ✅ Nopol kendaraan **NULL** (kosong)
3. ✅ Dalam **no_rental yang sama**

### **Kondisi TIDAK Di-Group:**
1. ❌ Kendaraan punya **nopol** (meskipun merk sama)
2. ❌ Merk berbeda

---

## 🔄 **IMPLEMENTASI**

### **A. Backend: `getRentalBookings()` Method**

**Endpoint:** `GET /admin/penawaran/rental-bookings`

**Response Format:**
```json
{
  "success": true,
  "data": {
    "RNT-20261212-001": [
      {
        "id": 1,
        "rental_ids": [1, 2, 3],  // ✅ Array of rental IDs yang di-group
        "no_rental": "RNT-20261212-001",
        "kendaraan_id": 5,
        "qty": 3,  // ✅ Jumlah unit dengan merk sama
        "is_grouped": true,  // ✅ Flag bahwa ini grouped item
        "display_name": "Avanza (3 unit)",  // ✅ Display name
        "biaya_perkendaraan": 5000000,
        "tipe_rental": "bulanan"
      },
      {
        "id": 4,
        "rental_ids": [4],  // ✅ Single rental (tidak di-group)
        "no_rental": "RNT-20261212-001",
        "kendaraan_id": 7,
        "qty": 1,
        "is_grouped": false,
        "display_name": "Xenia - B 1234 CD",  // ✅ Kendaraan dengan nopol
        "biaya_perkendaraan": 4500000,
        "tipe_rental": "bulanan"
      }
    ]
  }
}
```

**Algoritma Grouping:**

```php
$grouped = [];
$processed = [];

foreach ($group as $rental) {
    $kendaraan = $rental->kendaraan;
    $merk = $kendaraan->merk ?? '';
    $nopol = $kendaraan->nopol;
    
    // Jika nopol NULL dan merk ada → cari kendaraan serupa
    if (is_null($nopol) && !empty($merk)) {
        // Cari semua rental dengan merk sama + nopol NULL
        $similarRentals = $group->filter(function($r) use ($merk) {
            return $r->kendaraan 
                && $r->kendaraan->merk === $merk 
                && is_null($r->kendaraan->nopol);
        });
        
        $qty = $similarRentals->count();
        $rentalIds = $similarRentals->pluck('id')->toArray();
        
        $grouped[] = [
            'rental_ids' => $rentalIds, // ✅ Multiple rental IDs
            'qty' => $qty,
            'is_grouped' => true,
            // ... data lainnya
        ];
        
        // Mark sebagai sudah diproses
        $processed = array_merge($processed, $rentalIds);
    } else {
        // Kendaraan dengan nopol → tidak di-group
        $grouped[] = [
            'rental_ids' => [$rental->id], // ✅ Single rental ID
            'qty' => 1,
            'is_grouped' => false,
            // ... data lainnya
        ];
        $processed[] = $rental->id;
    }
}
```

---

### **B. Backend: `store()` Method**

**Input dari Frontend:**
```php
$request->rental_ids = [
    0 => [1, 2, 3],  // Item pertama: Grouped (3 rental)
    1 => [4],        // Item kedua: Single (1 rental)
]

$request->kendaraan_id = [
    0 => 5,  // Kendaraan pertama (Avanza)
    1 => 7,  // Kendaraan kedua (Xenia)
]

$request->qty = [
    0 => 3,  // Qty untuk Avanza
    1 => 1,  // Qty untuk Xenia
]

$request->price = [
    0 => 5000000,  // Harga per unit Avanza
    1 => 4500000,  // Harga per unit Xenia
]
```

**Logic Store:**

```php
foreach ($request->kendaraan_id as $i => $kendaraan) {
    // Handle grouped rental_ids
    $rentalIdsForItem = [];
    
    if (isset($request->rental_ids[$i])) {
        $rentalIdsForItem = is_array($request->rental_ids[$i]) 
            ? $request->rental_ids[$i] 
            : json_decode($request->rental_ids[$i], true) ?? [];
    }
    
    // Ambil rental_id pertama sebagai primary
    $primaryRentalId = count($rentalIdsForItem) > 0 ? $rentalIdsForItem[0] : null;
    
    // Create 1 penawaran item dengan rental_id pertama
    InvPenawaranItem::create([
        'penawaran_id' => $penawaran->id,
        'rental_id' => $primaryRentalId,  // ✅ Primary rental ID
        'kendaraan_id' => $kendaraan,
        'qty' => $request->qty[$i],  // ✅ Total qty (misal: 3)
        'price' => $request->price[$i],
    ]);
    
    // ✅ Update biaya_perkendaraan di SEMUA rental yang di-group
    foreach ($rentalIdsForItem as $rentalId) {
        $rental = \App\Models\Rental::find($rentalId);
        if ($rental) {
            $rental->biaya_perkendaraan = $request->price[$i];
            // Recalculate biaya_dasar, subtotal, total_biaya
            // ... (logic recalculation)
            $rental->save();
        }
    }
}
```

**Hasil di Database:**

**Tabel `inv_penawaran_items`:**
| id | penawaran_id | rental_id | kendaraan_id | qty | price |
|----|--------------|-----------|--------------|-----|-------|
| 1  | 10           | 1         | 5            | 3   | 5000000 |
| 2  | 10           | 4         | 7            | 1   | 4500000 |

**Tabel `rentals`** (Updated):
| id | no_rental | kendaraan_id | biaya_perkendaraan | status |
|----|-----------|--------------|-------------------|--------|
| 1  | RNT-001   | 5            | 5000000           | booking |
| 2  | RNT-001   | 5            | 5000000           | booking |
| 3  | RNT-001   | 5            | 5000000           | booking |
| 4  | RNT-001   | 7            | 4500000           | booking |

**Catatan:**
- Hanya 1 item di `inv_penawaran_items` untuk 3 unit Avanza
- Tapi SEMUA 3 rental (id: 1,2,3) tetap di-update `biaya_perkendaraan`-nya

---

## 🎨 **FRONT-END INTEGRATION**

### **JavaScript untuk Handle Grouped Items:**

```javascript
// Saat user pilih No Rental dari dropdown
function populateFromRentalBooking(noRental) {
    fetch(`/admin/penawaran/rental-bookings`)
        .then(res => res.json())
        .then(data => {
            const rentals = data.data[noRental];
            
            rentals.forEach(rental => {
                addKendaraanRow({
                    rental_ids: rental.rental_ids,  // ✅ Array of IDs
                    kendaraan_id: rental.kendaraan_id,
                    kendaraan_nama: rental.display_name,  // ✅ "Avanza (3 unit)"
                    qty: rental.qty,  // ✅ Auto-filled qty
                    price: rental.biaya_perkendaraan,
                    is_grouped: rental.is_grouped
                });
            });
        });
}

// Saat submit form
function submitForm() {
    const formData = new FormData();
    
    kendaraanItems.forEach((item, index) => {
        formData.append(`kendaraan_id[${index}]`, item.kendaraan_id);
        formData.append(`qty[${index}]`, item.qty);
        formData.append(`price[${index}]`, item.price);
        
        // ✅ Kirim rental_ids sebagai array
        if (item.is_grouped && item.rental_ids.length > 1) {
            item.rental_ids.forEach((rentalId, i) => {
                formData.append(`rental_ids[${index}][${i}]`, rentalId);
            });
        } else {
            formData.append(`rental_id[${index}]`, item.rental_ids[0]);
        }
    });
    
    // Submit form...
}
```

---

## ✅ **TESTING SCENARIOS**

### **Scenario 1: Semua Grouped**
**Input:**
- 3 unit Avanza (nopol NULL)

**Expected:**
- 1 baris di penawaran: "Avanza (3 unit)" - qty: 3
- 3 rental di-update `biaya_perkendaraan`

### **Scenario 2: Mixed (Grouped + Single)**
**Input:**
- 2 unit Avanza (nopol NULL)
- 1 unit Xenia (nopol "B 1234 CD")
- 1 unit Avanza (nopol "B 5678 EF")

**Expected:**
- Baris 1: "Avanza (2 unit)" - qty: 2 ✅ (Grouped)
- Baris 2: "Xenia - B 1234 CD" - qty: 1
- Baris 3: "Avanza - B 5678 EF" - qty: 1 (Tidak di-group karena punya nopol)

### **Scenario 3: Semua Punya Nopol**
**Input:**
- 3 unit Avanza (semua punya nopol berbeda)

**Expected:**
- 3 baris terpisah (tidak di-group)

---

## 📊 **IMPACT**

### **Dokumen Penawaran:**
**BEFORE:**
```
No | Kendaraan      | Qty | Harga      | Total
1  | Avanza         | 1   | 5.000.000  | 5.000.000
2  | Avanza         | 1   | 5.000.000  | 5.000.000
3  | Avanza         | 1   | 5.000.000  | 5.000.000
                              TOTAL: 15.000.000
```

**AFTER:**
```
No | Kendaraan      | Qty | Harga      | Total
1  | Avanza         | 3   | 5.000.000  | 15.000.000
                              TOTAL: 15.000.000
```

✅ **Lebih rapi dan profesional!**

---

## 🔗 **RELATED FILES**

1. **Controller:** `app/Http/Controllers/Admin/InvPenawaranController.php`
   - Method: `getRentalBookings()`
   - Method: `store()`
   - Method: `update()`

2. **View:** `resources/views/admin/penawaran/index.blade.php`
   - Modal form tambah/edit penawaran

3. **Model:** `app/Models/InvPenawaranItem.php`
   - Relasi: `rental`, `kendaraan`, `penawaran`

---

## ⚠️ **NOTES**

1. **Grouping hanya berlaku untuk nopol NULL**
   - Kendaraan dengan nopol tetap tampil terpisah

2. **Primary Rental ID**
   - Di `inv_penawaran_items`, hanya simpan rental_id pertama dari group
   - Tapi SEMUA rental di group tetap di-update `biaya_perkendaraan`

3. **Qty Input**
   - Frontend bisa edit qty jika dibutuhkan
   - Backend akan apply harga ke SEMUA rental di group

4. **Apply juga ke Kontrak & Invoice**
   - Logic yang sama bisa dipakai di form Kontrak dan Invoice
   - Gunakan endpoint dan logic yang sama

---

**Dokumentasi ini dibuat pada 12 Desember 2026**
