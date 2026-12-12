# ANALISIS DATABASE: Laporan Booking & Serah Terima

**Tanggal Analisis:** 2026-12-12  
**Tujuan:** Memahami struktur database untuk fitur Laporan Booking dan Serah Terima (Booking & Kontrak)

---

## 📊 STRUKTUR DATABASE

### **1. Table: `laporan_bookings`**

**Model:** `App\Models\LaporanBooking`

#### **Columns:**
```
┌──────────────────┬──────────────┬──────────────────────────────────────┐
│ Column           │ Type         │ Description                          │
├──────────────────┼──────────────┼──────────────────────────────────────┤
│ id               │ BIGINT       │ Primary Key                          │
│ rental_id        │ BIGINT       │ FK → rentals.id                      │
│ kendaraan_id     │ BIGINT       │ FK → kendaraan.id                    │
│ tanggal          │ DATE         │ Tanggal laporan                      │
│ jumlah_laporan   │ TEXT         │ Isi/judul laporan (bensin, tol, dll) │
│ saldo            │ DECIMAL(2)   │ Saldo yang tersedia                  │
│ pengeluaran      │ DECIMAL(2)   │ Total pengeluaran akumulatif         │
│ lampiran         │ JSON/ARRAY   │ Array file attachments               │
│ created_at       │ TIMESTAMP    │ Auto timestamp                       │
│ updated_at       │ TIMESTAMP    │ Auto timestamp                       │
└──────────────────┴──────────────┴──────────────────────────────────────┘
```

#### **Relationships:**
- ✅ `belongsTo(Rental)` → via `rental_id`
- ✅ `belongsTo(Kendaraan)` → via `kendaraan_id`

#### **Casts:**
```php
'tanggal' => 'date',
'lampiran' => 'array',  // JSON → PHP Array
'saldo' => 'decimal:2',
'pengeluaran' => 'decimal:2',
```

#### **Lampiran Structure (JSON Array):**
```json
[
    {
        "path": "uploads/laporan_booking/1702345678_abc123.pdf",
        "name": "bukti_bensin.pdf",
        "type": "pdf"
    },
    {
        "path": "uploads/laporan_booking/1702345679_def456.jpg",
        "name": "kwitansi_toll.jpg",
        "type": "jpg"
    }
]
```

#### **Business Logic:**
- ✅ **1 Rental** → **N Laporan Booking** (one-to-many)
- ✅ **1 Kendaraan** → **N Laporan Booking** (one-to-many)
- ✅ Setiap laporan membuat **entry terpisah di table `keuangan`** (cashflow)
- ✅ Support **multiple files** per laporan (array of files)
- ✅ **Mode 'all'**: Bisa buat laporan untuk semua kendaraan dalam 1 booking group
- ✅ **Mode 'single'**: Buat laporan hanya untuk 1 kendaraan spesifik

---

### **2. Table: `serahterima_book`**

**Model:** `App\Models\SerahTerimaBook`

#### **Columns:**
```
┌──────────────────┬──────────────┬──────────────────────────────────────┐
│ Column           │ Type         │ Description                          │
├──────────────────┼──────────────┼──────────────────────────────────────┤
│ id               │ BIGINT       │ Primary Key                          │
│ id_rental        │ BIGINT       │ FK → rentals.id                      │
│ tanggal          │ DATE         │ Tanggal serah terima                 │
│ file_masuk       │ STRING       │ Path file masuk (nullable)           │
│ file_keluar      │ STRING       │ Path file keluar (nullable)          │
│ created_at       │ TIMESTAMP    │ Auto timestamp                       │
│ updated_at       │ TIMESTAMP    │ Auto timestamp                       │
└──────────────────┴──────────────┴──────────────────────────────────────┘
```

#### **Relationships:**
- ✅ `belongsTo(Rental)` → via `id_rental`

#### **Casts:**
```php
'tanggal' => 'date',
```

#### **Business Logic:**
- ✅ **1 Rental** → **N Serah Terima Booking** (one-to-many)
- ✅ **File Masuk**: File dokumen saat kendaraan masuk (diterima dari customer)
- ✅ **File Keluar**: File dokumen saat kendaraan keluar (diserahkan ke customer)
- ✅ **1 file per type** (tidak ada multiple files, single path string)
- ✅ Tidak ada relasi ke `kendaraan` langsung (via rental)

---

### **3. Table: `serahterima_kontrak`**

**Model:** `App\Models\SerahTerimaKontrak`

#### **Columns:**
```
┌──────────────────┬──────────────┬──────────────────────────────────────┐
│ Column           │ Type         │ Description                          │
├──────────────────┼──────────────┼──────────────────────────────────────┤
│ id               │ BIGINT       │ Primary Key                          │
│ idkontrak        │ BIGINT       │ FK → inv_kontraks.id (nullable)      │
│ id_rental        │ BIGINT       │ FK → rentals.id                      │
│ tanggal          │ DATE         │ Tanggal serah terima                 │
│ file_masuk       │ STRING       │ Path file masuk (nullable)           │
│ file_keluar      │ STRING       │ Path file keluar (nullable)          │
│ created_at       │ TIMESTAMP    │ Auto timestamp                       │
│ updated_at       │ TIMESTAMP    │ Auto timestamp                       │
└──────────────────┴──────────────┴──────────────────────────────────────┘
```

#### **Relationships:**
- ✅ `belongsTo(InvKontrak)` → via `idkontrak` (optional)
- ✅ `belongsTo(Rental)` → via `id_rental`

#### **Casts:**
```php
'tanggal' => 'date',
```

#### **Business Logic:**
- ✅ **1 Kontrak** → **N Serah Terima Kontrak** (one-to-many, optional)
- ✅ **1 Rental** → **N Serah Terima Kontrak** (one-to-many)
- ✅ **idkontrak bisa NULL** (serah terima tanpa kontrak)
- ✅ **File Masuk & File Keluar**: Same as booking (single file per type)

---

## 🔄 RELASI ANTAR TABLE

### **Diagram Relasi:**
```
┌─────────────────┐
│    rentals      │
│  (no_rental)    │
└────────┬────────┘
         │
         │ 1:N
         │
   ┌─────┴─────────────────────┬──────────────────────┬──────────────────┐
   │                           │                      │                  │
   ▼                           ▼                      ▼                  ▼
┌──────────────────┐  ┌──────────────────┐  ┌────────────────┐  ┌──────────────┐
│ laporan_bookings │  │ serahterima_book │  │serahterima_    │  │   keuangan   │
│                  │  │                  │  │   kontrak      │  │ (cashflow)   │
│ rental_id  ◄─────┤  │ id_rental   ◄────┤  │ id_rental ◄────┤  │              │
│ kendaraan_id     │  │                  │  │ idkontrak      │  │ reference    │
│ tanggal          │  │ tanggal          │  │ tanggal        │  │ pengeluaran  │
│ jumlah_laporan   │  │ file_masuk       │  │ file_masuk     │  │              │
│ saldo            │  │ file_keluar      │  │ file_keluar    │  │              │
│ pengeluaran      │  │                  │  │                │  │              │
│ lampiran (JSON)  │  └──────────────────┘  └────────────────┘  └──────────────┘
└──────────────────┘
         │
         │ N:1
         │
         ▼
┌──────────────────┐
│    kendaraan     │
│   (nopol, merk)  │
└──────────────────┘
```

---

## 🆚 PERBEDAAN LAPORAN BOOKING vs SERAH TERIMA

### **Comparison Table:**

| Feature                     | Laporan Booking          | Serah Terima Booking     | Serah Terima Kontrak     |
|-----------------------------|--------------------------|--------------------------|--------------------------|
| **Purpose**                 | Operational report       | File handover tracking   | File handover tracking   |
| **Table**                   | `laporan_bookings`       | `serahterima_book`       | `serahterima_kontrak`    |
| **Model**                   | `LaporanBooking`         | `SerahTerimaBook`        | `SerahTerimaKontrak`     |
| **Kendaraan Reference**     | ✅ Direct (`kendaraan_id`) | ❌ Via rental only       | ❌ Via rental only       |
| **Kontrak Reference**       | ❌ No                     | ❌ No                     | ✅ Optional (`idkontrak`) |
| **File Upload**             | ✅ Multiple (JSON array)  | ✅ Single (file_masuk)   | ✅ Single (file_masuk)   |
|                             |                          | ✅ Single (file_keluar)  | ✅ Single (file_keluar)  |
| **Financial Impact**        | ✅ Create cashflow entry | ❌ No cashflow           | ❌ No cashflow           |
| **Content Fields**          | ✅ jumlah_laporan (text) | ❌ No content field      | ❌ No content field      |
|                             | ✅ saldo                 |                          |                          |
|                             | ✅ pengeluaran           |                          |                          |
| **Multiple Support**        | ✅ IMPLEMENTED           | ❌ Single per submission | ❌ Single per submission |

---

## 📝 USE CASES

### **1. Laporan Booking**
**Scenario:** Sopir melaporkan pengeluaran operasional harian

**Flow:**
1. User input: Tanggal, Judul (bensin 50L, toll Rp 100k), Saldo, Pengeluaran, Upload bukti
2. Backend create: 
   - 1 record di `laporan_bookings`
   - 1 cashflow entry di `keuangan` (pengeluaran)
3. Result: Tracking pengeluaran operasional + bukti dokumentasi

**Example Data:**
```
Tanggal: 2026-12-12
Judul: "Bensin 50 liter di SPBU Shell, Toll Jakarta-Bandung Rp 150k"
Saldo: Rp 500.000
Pengeluaran: Rp 350.000
Lampiran: [bukti_bensin.jpg, kwitansi_toll.pdf]
```

### **2. Serah Terima Booking**
**Scenario:** Track dokumen kendaraan saat pickup/return

**Flow:**
1. User input: Rental, Tanggal, File Masuk (saat terima dari customer), File Keluar (saat serah ke customer)
2. Backend create: 1 record di `serahterima_book`
3. Result: Dokumentasi serah terima kendaraan

**Example Data:**
```
Rental: RNT-20261212-001 (Toyota Avanza AA 1234 BC)
Tanggal: 2026-12-12
File Masuk: berita_acara_terima.pdf
File Keluar: berita_acara_serah.pdf
```

### **3. Serah Terima Kontrak**
**Scenario:** Track dokumen kontrak formal

**Flow:**
1. User input: Kontrak (optional), Rental, Tanggal, File Masuk, File Keluar
2. Backend create: 1 record di `serahterima_kontrak`
3. Result: Dokumentasi serah terima kontrak resmi

**Example Data:**
```
Kontrak: KTR-2026-001 (optional)
Rental: RNT-20261212-001
Tanggal: 2026-12-12
File Masuk: kontrak_signed.pdf
File Keluar: kontrak_customer_copy.pdf
```

---

## 🔧 CURRENT IMPLEMENTATION STATUS

### **Laporan Booking:**
- ✅ **Multiple laporan per submission** - IMPLEMENTED (2026-12-12)
- ✅ Dropdown kendaraan auto-disable
- ✅ Array validation + duplicate check
- ✅ Separate DB records + cashflow entries
- ✅ File upload multiple per laporan
- ✅ Transaction atomicity

### **Serah Terima Booking:**
- ❌ **Single rental per submission** - NOT YET IMPLEMENTED
- ❌ No dropdown disable logic (single form only)
- ❌ No duplicate check needed (single submission)
- ✅ Single file per type (file_masuk, file_keluar)

### **Serah Terima Kontrak:**
- ❌ **Single rental per submission** - NOT YET IMPLEMENTED
- ❌ No dropdown disable logic (single form only)
- ❌ No duplicate check needed (single submission)
- ✅ Single file per type (file_masuk, file_keluar)
- ✅ Optional kontrak reference

---

## 💡 RECOMMENDATION: Multiple Serah Terima Feature

Jika ingin implement **multiple serah terima** seperti laporan booking, perlu:

### **Frontend Changes:**
1. ✅ Template-based form cloning
2. ✅ Dynamic add/remove serah terima forms
3. ✅ Dropdown rental auto-disable (selected rentals)
4. ✅ File upload per serah terima (file_masuk & file_keluar per item)

### **Backend Changes:**
1. ✅ Array validation: `serahterima[INDEX][id_rental]`, `serahterima[INDEX][file_masuk]`, etc.
2. ✅ Custom duplicate check: same rental can't be selected twice
3. ✅ Loop processing: create multiple records
4. ✅ Transaction for atomicity

### **Benefits:**
- ✅ **Efficiency**: Input serah terima untuk semua kendaraan sekaligus (3 kendaraan = 1 submit, bukan 3x submit)
- ✅ **UX**: Konsisten dengan Laporan Booking (same pattern)
- ✅ **Data Integrity**: Dropdown disable prevents duplicate rental selection

---

**Created:** 2026-12-12  
**Status:** Analysis Complete  
**Next Steps:** Implement multiple serah terima if requested
