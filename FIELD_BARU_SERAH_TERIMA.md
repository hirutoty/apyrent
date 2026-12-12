# FIELD BARU: Serah Terima Booking & Kontrak (17 Fields)

**Tanggal:** 2026-12-12  
**Migration:** `2026_12_12_100000_add_detail_fields_to_serahterima_tables.php`

---

## 📊 17 FIELD BARU YANG DITAMBAHKAN

### **A. WAKTU (Time Fields)**

#### **1. jam_keluar** ⏰
- **Type:** `TIME`
- **Nullable:** YES
- **Description:** Jam saat kendaraan keluar/diserahkan ke customer
- **Example:** `14:30:00`

#### **2. jam_masuk** ⏰
- **Type:** `TIME`
- **Nullable:** YES
- **Description:** Jam saat kendaraan masuk/diterima kembali dari customer
- **Example:** `10:15:00`

---

### **B. KONDISI KENDARAAN (Vehicle Condition)**

#### **3. kondisi_kendaraan_masuk** 🚗
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Kondisi kendaraan saat MASUK (diterima kembali dari customer)
- **Options:** `Baik`, `Rusak Ringan`, `Rusak Berat`, Custom text
- **Example:** `Baik - Tidak ada kerusakan`

#### **4. kondisi_kendaraan_keluar** 🚗
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Kondisi kendaraan saat KELUAR (diserahkan ke customer)
- **Options:** `Baik`, `Rusak Ringan`, `Rusak Berat`, Custom text
- **Example:** `Baik - Semua berfungsi normal`

---

### **C. KILOMETER (Odometer)**

#### **5. kilometer_masuk** 📏
- **Type:** `INTEGER`
- **Nullable:** YES
- **Description:** Kilometer kendaraan saat MASUK (diterima kembali)
- **Example:** `45350`

#### **6. kilometer_keluar** 📏
- **Type:** `INTEGER`
- **Nullable:** YES
- **Description:** Kilometer kendaraan saat KELUAR (diserahkan)
- **Example:** `45000`
- **Note:** `kilometer_masuk - kilometer_keluar` = jarak tempuh selama rental

---

### **D. INDIKATOR BBM (Fuel Level)**

#### **7. indikator_bbm_keluar** ⛽
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Level BBM saat kendaraan KELUAR
- **Options:** `1/4`, `1/2`, `3/4`, `Full`, `Empty`
- **Example:** `3/4`

#### **8. indikator_bbm_masuk** ⛽
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Level BBM saat kendaraan MASUK
- **Options:** `1/4`, `1/2`, `3/4`, `Full`, `Empty`
- **Example:** `1/2`

---

### **E. PIHAK TERLIBAT - KELUAR (Handover Parties - Outgoing)**

#### **9. nama_penerima_keluar** 👤
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Nama orang yang MENERIMA kendaraan saat keluar (pihak customer)
- **Example:** `Budi Santoso (Customer)`

#### **10. nama_penyerah_keluar** 👤
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Nama orang yang MENYERAHKAN kendaraan saat keluar (pihak rental)
- **Example:** `Ahmad (Staff Rental)`

---

### **F. PIHAK TERLIBAT - MASUK (Handover Parties - Incoming)**

#### **11. nama_penerima_masuk** 👤
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Nama orang yang MENERIMA kendaraan saat masuk (pihak rental)
- **Example:** `Siti (Staff Rental)`

#### **12. nama_penyerah_masuk** 👤 *(REVISED from typo)*
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Nama orang yang MENYERAHKAN kendaraan saat masuk (pihak customer)
- **Example:** `Budi Santoso (Customer)`

---

### **G. KONTAK**

#### **13. no_telp** 📞
- **Type:** `STRING`
- **Nullable:** YES
- **Description:** Nomor telepon penerima/penyerah
- **Example:** `081234567890`

---

### **H. TANGGAL (Dates)**

#### **14. tanggal_keluar** 📅
- **Type:** `DATE`
- **Nullable:** YES
- **Description:** Tanggal kendaraan KELUAR/diserahkan ke customer
- **Example:** `2026-12-12`

#### **15. tanggal_masuk** 📅 *(REVISED)*
- **Type:** `DATE`
- **Nullable:** YES
- **Description:** Tanggal kendaraan MASUK/diterima kembali dari customer
- **Example:** `2026-12-15`
- **Note:** Field ini lebih spesifik dari field `tanggal` yang existing

---

### **I. CATATAN (Notes)**

#### **16. catatan_masuk** 📝
- **Type:** `TEXT`
- **Nullable:** YES
- **Description:** Catatan saat kendaraan MASUK (kerusakan, kehilangan, kondisi, dll)
- **Example:** `Lecet kecil di bumper depan. Ban serep sudah diganti karena bocor di perjalanan. Semua dokumen lengkap.`

#### **17. catatan_keluar** 📝
- **Type:** `TEXT`
- **Nullable:** YES
- **Description:** Catatan saat kendaraan KELUAR (kondisi awal, checklist, dll)
- **Example:** `Kendaraan dalam kondisi baik, tidak ada kerusakan. Semua aksesori lengkap: dongkrak, ban serep, toolkit.`

---

## 🗂️ STRUKTUR TABLE LENGKAP SETELAH UPDATE

### **Table: `serahterima_book`**
```
┌───────────────────────────┬──────────┬──────────┬───────────────────────────────────┐
│ Column                    │ Type     │ Nullable │ Description                       │
├───────────────────────────┼──────────┼──────────┼───────────────────────────────────┤
│ id                        │ BIGINT   │ NO       │ Primary Key                       │
│ id_rental                 │ BIGINT   │ NO       │ FK → rentals.id                   │
│ tanggal                   │ DATE     │ NO       │ Tanggal serah terima (generic)    │
│ jam_keluar                │ TIME     │ YES      │ ⭐ NEW: Jam keluar                │
│ jam_masuk                 │ TIME     │ YES      │ ⭐ NEW: Jam masuk                 │
│ kondisi_kendaraan_masuk   │ STRING   │ YES      │ ⭐ NEW: Kondisi saat masuk        │
│ kondisi_kendaraan_keluar  │ STRING   │ YES      │ ⭐ NEW: Kondisi saat keluar       │
│ kilometer_masuk           │ INTEGER  │ YES      │ ⭐ NEW: KM saat masuk             │
│ kilometer_keluar          │ INTEGER  │ YES      │ ⭐ NEW: KM saat keluar            │
│ indikator_bbm_keluar      │ STRING   │ YES      │ ⭐ NEW: BBM level keluar          │
│ indikator_bbm_masuk       │ STRING   │ YES      │ ⭐ NEW: BBM level masuk           │
│ nama_penerima_keluar      │ STRING   │ YES      │ ⭐ NEW: Penerima (customer)       │
│ nama_penerima_masuk       │ STRING   │ YES      │ ⭐ NEW: Penerima (rental)         │
│ nama_penyerah_keluar      │ STRING   │ YES      │ ⭐ NEW: Penyerah (rental)         │
│ nama_penyerah_masuk       │ STRING   │ YES      │ ⭐ NEW: Penyerah (customer)       │
│ no_telp                   │ STRING   │ YES      │ ⭐ NEW: No. Telepon               │
│ tanggal_keluar            │ DATE     │ YES      │ ⭐ NEW: Tanggal keluar            │
│ tanggal_masuk             │ DATE     │ YES      │ ⭐ NEW: Tanggal masuk             │
│ file_masuk                │ STRING   │ YES      │ File dokumen masuk                │
│ file_keluar               │ STRING   │ YES      │ File dokumen keluar               │
│ catatan_masuk             │ TEXT     │ YES      │ ⭐ NEW: Catatan masuk             │
│ catatan_keluar            │ TEXT     │ YES      │ ⭐ NEW: Catatan keluar            │
│ created_at                │ TIMESTAMP│ NO       │ Auto timestamp                    │
│ updated_at                │ TIMESTAMP│ NO       │ Auto timestamp                    │
└───────────────────────────┴──────────┴──────────┴───────────────────────────────────┘
```

---

## 📝 USE CASE: Complete Workflow

### **STEP 1: Kendaraan KELUAR (Handover TO Customer)**

**Data Input Saat Keluar:**
```php
[
    'id_rental' => 10,
    'tanggal' => '2026-12-12',  // Generic date
    
    // ⭐ DATA KELUAR
    'tanggal_keluar' => '2026-12-12',
    'jam_keluar' => '14:30:00',
    'kondisi_kendaraan_keluar' => 'Baik - Tidak ada kerusakan',
    'kilometer_keluar' => 45000,
    'indikator_bbm_keluar' => '3/4',
    
    // Pihak yang terlibat saat keluar
    'nama_penyerah_keluar' => 'Ahmad (Staff Rental)',
    'nama_penerima_keluar' => 'Budi Santoso (Customer)',
    'no_telp' => '081234567890',
    
    // File & catatan keluar
    'file_keluar' => 'berita_acara_keluar.pdf',
    'catatan_keluar' => 'Kendaraan dalam kondisi baik. Semua aksesori lengkap: dongkrak, ban serep, toolkit, kunci inggris.',
    
    // ❌ NULL saat baru keluar (belum masuk)
    'tanggal_masuk' => null,
    'jam_masuk' => null,
    'kondisi_kendaraan_masuk' => null,
    'kilometer_masuk' => null,
    'indikator_bbm_masuk' => null,
    'nama_penyerah_masuk' => null,
    'nama_penerima_masuk' => null,
    'file_masuk' => null,
    'catatan_masuk' => null,
]
```

---

### **STEP 2: Kendaraan MASUK (Return FROM Customer)**

**Data Update Saat Masuk:**
```php
[
    // ⭐ DATA MASUK (Update existing record)
    'tanggal_masuk' => '2026-12-15',
    'jam_masuk' => '10:15:00',
    'kondisi_kendaraan_masuk' => 'Rusak Ringan - Lecet bumper',
    'kilometer_masuk' => 45350,  // Tambah 350 km
    'indikator_bbm_masuk' => '1/2',
    
    // Pihak yang terlibat saat masuk
    'nama_penyerah_masuk' => 'Budi Santoso (Customer)',
    'nama_penerima_masuk' => 'Siti (Staff Rental)',
    
    // File & catatan masuk
    'file_masuk' => 'berita_acara_masuk.pdf',
    'catatan_masuk' => 'Lecet kecil di bumper depan sebelah kiri. Ban serep sudah diganti karena bocor di perjalanan. Dongkrak hilang.',
]
```

---

## 📊 COMPARISON: Keluar vs Masuk

| Aspect | KELUAR (Outgoing) | MASUK (Incoming) |
|--------|------------------|------------------|
| **Waktu** | `tanggal_keluar`, `jam_keluar` | `tanggal_masuk`, `jam_masuk` |
| **Kondisi** | `kondisi_kendaraan_keluar` | `kondisi_kendaraan_masuk` |
| **Kilometer** | `kilometer_keluar` (45000) | `kilometer_masuk` (45350) |
| **BBM** | `indikator_bbm_keluar` (3/4) | `indikator_bbm_masuk` (1/2) |
| **Penyerah** | `nama_penyerah_keluar` (Rental) | `nama_penyerah_masuk` (Customer) |
| **Penerima** | `nama_penerima_keluar` (Customer) | `nama_penerima_masuk` (Rental) |
| **File** | `file_keluar` (BA Keluar) | `file_masuk` (BA Masuk) |
| **Catatan** | `catatan_keluar` | `catatan_masuk` |

---

## 🎨 REKOMENDASI FORM DESIGN

### **Layout: 2 Kolom (Keluar | Masuk)**

```
┌────────────────────────────────────────────────────────────────────────┐
│  SERAH TERIMA KENDARAAN                                                │
├────────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  ┌─────────────────────────────┬──────────────────────────────────┐  │
│  │  📤 DATA KELUAR             │  📥 DATA MASUK                   │  │
│  │  (Handover TO Customer)     │  (Return FROM Customer)          │  │
│  ├─────────────────────────────┼──────────────────────────────────┤  │
│  │ Tanggal: [2026-12-12]      │ Tanggal: [2026-12-15]           │  │
│  │ Jam: [14:30]               │ Jam: [10:15]                    │  │
│  │                             │                                  │  │
│  │ Kondisi:                    │ Kondisi:                         │  │
│  │ [Dropdown: Baik/Rusak]     │ [Dropdown: Baik/Rusak]          │  │
│  │                             │                                  │  │
│  │ Kilometer: [45000] km      │ Kilometer: [45350] km           │  │
│  │                             │                                  │  │
│  │ Indikator BBM:             │ Indikator BBM:                   │  │
│  │ [Dropdown: 1/4, 1/2, 3/4]  │ [Dropdown: 1/4, 1/2, 3/4]       │  │
│  │                             │                                  │  │
│  │ Penyerah (Rental):         │ Penyerah (Customer):             │  │
│  │ [Ahmad]                     │ [Budi Santoso]                   │  │
│  │                             │                                  │  │
│  │ Penerima (Customer):       │ Penerima (Rental):               │  │
│  │ [Budi Santoso]             │ [Siti]                           │  │
│  │                             │                                  │  │
│  │ File: [Upload]             │ File: [Upload]                   │  │
│  │                             │                                  │  │
│  │ Catatan:                    │ Catatan:                         │  │
│  │ [Textarea]                  │ [Textarea]                       │  │
│  └─────────────────────────────┴──────────────────────────────────┘  │
│                                                                        │
│  No. Telp: [081234567890]                                             │
│                                                                        │
│  [Simpan]  [Batal]                                                    │
└────────────────────────────────────────────────────────────────────────┘
```

---

## ✅ MIGRATION STEPS

### **1. Run Migration:**
```bash
php artisan migrate
```

### **2. Verify Tables:**
```sql
-- Check serahterima_book structure
DESCRIBE serahterima_book;

-- Check serahterima_kontrak structure
DESCRIBE serahterima_kontrak;
```

### **3. Test Insert:**
```php
SerahTerimaBook::create([
    'id_rental' => 1,
    'tanggal' => '2026-12-12',
    'tanggal_keluar' => '2026-12-12',
    'jam_keluar' => '14:30:00',
    'kondisi_kendaraan_keluar' => 'Baik',
    'kilometer_keluar' => 45000,
    'indikator_bbm_keluar' => '3/4',
    'nama_penyerah_keluar' => 'Ahmad',
    'nama_penerima_keluar' => 'Budi',
    'no_telp' => '081234567890',
    'file_keluar' => 'ba_keluar.pdf',
    'catatan_keluar' => 'Kondisi baik',
]);
```

---

## 🔄 NEXT STEPS

1. ✅ **Migration Created** - `2026_12_12_100000_add_detail_fields_to_serahterima_tables.php`
2. ✅ **Models Updated** - `SerahterimaBook.php` & `SerahterimaKontrak.php`
3. ⏳ **Run Migration** - Execute `php artisan migrate`
4. ⏳ **Update View** - Add 17 new fields to form
5. ⏳ **Update Controller** - Add validation & processing
6. ⏳ **Test** - Input data serah terima lengkap

---

**Created:** 2026-12-12  
**Status:** Migration Ready - Models Updated  
**Total Fields Added:** 17 fields per table (34 columns total)  
**Tables Affected:** `serahterima_book`, `serahterima_kontrak`
