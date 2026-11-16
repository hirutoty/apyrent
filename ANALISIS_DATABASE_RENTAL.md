# 📊 ANALISIS DATABASE RENTAL - FORM TAMBAH vs DETAIL

## 🗄️ STRUKTUR DATABASE `rentals` TABLE

### Field Utama (dari Migration + Model)

```php
// Identitas & Relasi
- id (primary key)
- no_rental (auto-generated)
- user_id (foreign key -> users)
- kendaraan_id (foreign key -> kendaraan)
- member_id (foreign key -> member)

// Tanggal & Durasi
- tanggal_mulai (datetime)
- tanggal_selesai (datetime, nullable)
- durasi_jam (bigInteger, nullable)
- durasi_hari (bigInteger, nullable)
- durasi_bulan (bigInteger, nullable)
- durasi_tahun (bigInteger, nullable)

// Tujuan & Alamat
- tujuan (string, nullable)
- tujuan_perjalanan (string, nullable)
- alamat_pengantaran (string, nullable)
- alamat_penjemputan (string, nullable)

// Biaya Dasar
- biaya_dasar (bigInteger, default: 0)
- biaya_tambahan_total (bigInteger, default: 0)
- total_biaya (bigInteger, default: 0)

// Pembayaran
- metode_pembayaran (ENUM: 'tunai', 'transfer', default: 'transfer')
- jenis_pembayaran (ENUM: 'lunas', 'dp', default: 'lunas')
- nominal_dp (bigInteger, nullable)
- nominal_pelunasan (bigInteger, nullable)

// Driver/Sopir (Legacy - mostly deprecated)
- nama_driver (string, nullable)
- kontak_driver (string, nullable)
- biaya_driver (bigInteger, nullable)

// Sopir Feature (NEW System)
- sopir_id (foreign key -> sopirs, nullable)
- status_sopir (ENUM: 'belum', 'lunas', nullable)
- status_pembookingan (ENUM: 'include', 'exclude', nullable) ← BARU
- zona (string, nullable)
- harga (bigInteger, nullable) → renamed as harga_zona
- biaya_bensin (bigInteger, nullable)
- biaya_toll (bigInteger, nullable)
- biaya_parkir (bigInteger, nullable)
- uang_makan (bigInteger, nullable)
- total_biaya_sopir (bigInteger, calculated)

// Bukti Pembayaran (File Upload)
- bukti_lunas (string path, nullable)
- bukti_dp (string path, nullable)
- bukti_pelunasan (string path, nullable)

// Lampiran (JSON Array)
- lampiran (json array, nullable)
- lampiran_sopir (json array, nullable)

// Status
- status_kunci (ENUM/boolean?)
- kelayakan (string, nullable)
- invoice (string path, nullable)
- status_pembayaran (ENUM: 'belum_bayar', 'dp', 'lunas', default: 'belum_bayar')
- status (ENUM: 'Pending', 'booking', 'aktif', 'selesai', 'batal', default: 'Pending')

// Timestamps
- created_at
- updated_at
```

---

## 📝 FORM TAMBAH (index.blade.php / _form_multi_vehicle.blade.php)

### Section 1: DATA PELANGGAN (Single Entry)

| Field Input | Field DB | Type | Required | Note |
|-------------|----------|------|----------|------|
| Nama Pelanggan | `member_id` | Select/Autocomplete | ✅ | Search dari tabel `member` |
| Kontak | - | Display only | ✅ | Dari relasi member |
| Email | - | Display only | ⚪ | Dari relasi member |
| Jenis Pelanggan | - | Display only | ✅ | Dari relasi member |
| Alamat | - | Display only | ✅ | Dari relasi member |

### Section 2: DATA KENDARAAN (Multiple Entry - Dynamic)

**Per Kendaraan Item:**

| Field Input | Field DB (per rental) | Type | Required | Note |
|-------------|----------------------|------|----------|------|
| Pilih Kendaraan | `kendaraan_id` | Select | ✅ | Search dari tabel `kendaraan` |
| Tanggal Mulai | `tanggal_mulai` | Datetime | ✅ | - |
| Tanggal Selesai | `tanggal_selesai` | Datetime | ✅ | - |
| Tipe Rental | - | Radio | ✅ | Menentukan durasi (jam/hari/bulan/tahun) |
| Durasi | `durasi_jam/hari/bulan/tahun` | Number | ✅ | Conditional based on tipe |
| Tujuan | `tujuan` | Text | ⚪ | - |
| Alamat Penjemputan | `alamat_penjemputan` | Textarea | ⚪ | - |
| Alamat Pengantaran | `alamat_pengantaran` | Textarea | ⚪ | - |
| **Sopir** | - | Radio | ✅ | "Dengan Sopir" / "Tanpa Sopir" |
| Pilih Sopir | `sopir_id` | Select | ⚪ | Jika dengan sopir |
| **Status Pembookingan** | `status_pembookingan` | Radio | ⚪ | **BARU: Include/Exclude** (hanya sopir harian) |
| Metode Pembayaran | `metode_pembayaran` | Select | ✅ | tunai/transfer |
| Jenis Pembayaran | `jenis_pembayaran` | Radio | ✅ | lunas/dp |
| Nominal DP | `nominal_dp` | Number | ⚪ | Jika jenis = dp |
| Bukti Bayar | `bukti_lunas/bukti_dp` | File | ⚪ | Conditional based jenis |
| Lampiran | `lampiran` | File Multiple | ⚪ | JSON array |

**Biaya (Auto-calculated):**
- `biaya_dasar` → dari harga kendaraan × durasi
- `biaya_tambahan_total` → 0 (ditambahkan di detail nanti)
- `total_biaya` → biaya_dasar + biaya_tambahan

**Biaya Tambahan (Optional):**
- Multi-select dari tabel `biaya_tambahan`
- Disimpan ke pivot table `rental_biaya_tambahan`

### Section 3: GRAND TOTAL
- Display only, sum dari semua `total_biaya` kendaraan

---

## 🔍 DETAIL PAGE (show.blade.php)

### Layout: 2 Kolom (65% Left | 33% Right)

---

## 📍 KOLOM KIRI (65%)

### 1️⃣ SECTION: INFORMASI UMUM

**Display Fields:**

| Label | Field DB | Type | Editable |
|-------|----------|------|----------|
| No. Rental | `no_rental` | Text | ❌ |
| Tanggal Booking | `created_at` | Date | ❌ |
| Nama Pelanggan | `member.nama` | Text + Link | ❌ |
| Kendaraan | `kendaraan.nama_kendaraan` | Text + Link | ❌ |
| Nomor Plat | `kendaraan.plat_nomor` | Text | ❌ |
| Periode Rental | `tanggal_mulai` - `tanggal_selesai` | Date Range | ✅ (via modal) |
| Durasi | `durasi_*` | Text | ❌ |
| Tujuan | `tujuan` | Text | ❌ |
| Status Rental | `status` | Badge | ✅ (via dropdown) |
| Status Pembayaran | `status_pembayaran` | Badge | ❌ (auto) |

---

### 2️⃣ SECTION: DATA ALAMAT

**Display Fields:**

| Label | Field DB | Type | Editable |
|-------|----------|------|----------|
| Alamat Penjemputan | `alamat_penjemputan` | Textarea | ✅ |
| Alamat Pengantaran | `alamat_pengantaran` | Textarea | ✅ |

---

### 3️⃣ SECTION: DATA BIAYA SOPIR (jika dengan sopir)

**Badge Status:** `status_sopir` + `status_pembookingan` (BARU)

**Display Fields (READ-ONLY Section):**

| Label | Field DB | Type | Editable |
|-------|----------|------|----------|
| Nama Sopir | `sopir.nama` | Text + Link | ❌ |
| Kontak Sopir | `sopir.kontak` | Text | ❌ |
| Zona (Data dari tabel `batas_zonas`) | Multiple rows | Table | ❌ |

**Form UPDATE BIAYA SOPIR:**

| Label | Field DB | Type | Required |
|-------|----------|------|----------|
| Zona | - | Text | ⚪ |
| Harga Zona | `harga_zona` | Number | ⚪ |
| Biaya Bensin | `biaya_bensin` | Number | ⚪ |
| Biaya Tol | `biaya_toll` | Number | ⚪ |
| Biaya Parkir | `biaya_parkir` | Number | ⚪ |
| Uang Makan | `uang_makan` | Number | ⚪ |
| Alamat Perjalanan | `tujuan_perjalanan` | Textarea | ⚪ |
| Upload Lampiran | `lampiran_sopir` | File Multiple | ⚪ |

**Total Biaya Sopir (Calculated):**

**Jika `status_pembookingan = 'include'` (atau NULL/default):**
```
total_biaya_sopir = harga_zona + biaya_bensin + biaya_toll + biaya_parkir + uang_makan
→ Semua masuk ke total_biaya rental
```

**Jika `status_pembookingan = 'exclude'`:**
```
// Display split:
1. Total Biaya Sopir (Laporan Saja):
   harga_zona + biaya_bensin + biaya_toll + biaya_parkir + uang_makan

2. Yang Masuk ke Total Biaya Rental:
   HANYA harga_zona
```

**Status Pembookingan (READ-ONLY - tidak bisa diubah):**
- Display badge: Include/Exclude
- Ditentukan saat create, tidak bisa edit di detail

---

### 4️⃣ SECTION: BIAYA TAMBAHAN

**Display:**
- List dari pivot table `rental_biaya_tambahan`
- Bisa tambah/hapus via modal

| Field | DB Source | Type |
|-------|-----------|------|
| Nama Biaya | `biaya_tambahan.nama_biaya` | Text |
| Jumlah | `pivot.jumlah` | Number |
| Harga Satuan | `biaya_tambahan.harga` | Currency |
| Subtotal | `pivot.subtotal` | Currency |

---

### 5️⃣ SECTION: KELAYAKAN KENDARAAN

**Fields:**

| Label | Field DB | Type | Editable |
|-------|----------|------|----------|
| Status Kelayakan | `kelayakan` | Select | ✅ |
| Catatan | - | Textarea | ✅ (dalam modal) |

**Options:** Layak / Tidak Layak / Perlu Perbaikan

---

### 6️⃣ SECTION: BUKTI PEMBAYARAN

**Display Fields:**

| Label | Field DB | Type | Editable |
|-------|----------|------|----------|
| Metode Pembayaran | `metode_pembayaran` | Text | ❌ |
| Jenis Pembayaran | `jenis_pembayaran` | Badge | ❌ |
| Nominal DP | `nominal_dp` | Currency | ❌ (jika dp) |
| Nominal Pelunasan | `nominal_pelunasan` | Currency | ✅ (jika dp) |
| Bukti Lunas | `bukti_lunas` | File Link | ✅ |
| Bukti DP | `bukti_dp` | File Link | ✅ |
| Bukti Pelunasan | `bukti_pelunasan` | File Upload | ✅ (jika dp) |

---

### 7️⃣ SECTION: LAMPIRAN

**Display:**
- Array dari `lampiran` (JSON)
- Preview + download link

---

## 📍 KOLOM KANAN (33%)

### 1️⃣ RINGKASAN BIAYA

**Display:**

| Label | Field DB / Calculation | Type |
|-------|------------------------|------|
| Biaya Dasar Sewa | `biaya_dasar` | Currency |
| Biaya Driver | **Conditional:** | Currency |
| | • Include: `total_biaya_sopir` | |
| | • Exclude: `harga_zona` saja | |
| | • Label tambahan: "(Zona saja)" | |
| Biaya Tambahan | `biaya_tambahan_total` | Currency |
| **Total Harus Dibayar** | `total_biaya` | Currency (Bold) |

**Keterangan Pembayaran:**

| Jenis | Display |
|-------|---------|
| Lunas | Total sudah dibayar penuh |
| DP | Sudah dibayar: `nominal_dp` |
| | Sisa: `total_biaya - nominal_dp` |
| DP + Pelunasan | Sudah dibayar: `nominal_dp + nominal_pelunasan` |
| | Sisa: `total_biaya - (nominal_dp + nominal_pelunasan)` |

---

### 2️⃣ TIMELINE STATUS

**Display:**
- Visual timeline berdasarkan perubahan `status`
- Icons & badges untuk setiap step

---

### 3️⃣ DOKUMEN & INVOICE

**Actions:**

| Label | Action | Field DB |
|-------|--------|----------|
| Generate Invoice | Generate PDF | `invoice` |
| Download Invoice | Download File | `invoice` |
| Kontrak | Link to kontrak | - |

---

## 🔄 PERBEDAAN UTAMA: FORM vs DETAIL

### FORM TAMBAH (Create)
✅ Input pelanggan (autocomplete)  
✅ Multi-kendaraan (dynamic array)  
✅ Pilih sopir (jika dengan sopir)  
✅ **Status Pembookingan (BARU)** - hanya sopir harian  
✅ Upload bukti bayar awal  
✅ Pilih biaya tambahan  
❌ Tidak bisa input zona & harga zona (diinput di detail)  
❌ Tidak bisa update biaya sopir detail  

### DETAIL PAGE (Show)
✅ Display info lengkap (read-only)  
✅ Update alamat penjemputan/pengantaran  
✅ **Update biaya sopir (zona, bensin, tol, parkir, makan)**  
✅ **Status Pembookingan tampil di badge (read-only, tidak bisa diubah)**  
✅ **Perhitungan conditional (include vs exclude)**  
✅ Upload lampiran sopir  
✅ Update status kelayakan  
✅ Upload bukti pelunasan (jika dp)  
✅ Tambah/hapus biaya tambahan  
✅ Generate invoice & kontrak  
❌ Tidak bisa ubah kendaraan/pelanggan/sopir  
❌ Tidak bisa ubah status pembookingan (locked after create)  

---

## 🎯 FLOW DATA: CREATE → DETAIL

### 1. CREATE (Form Tambah)
```
User Input:
- Pelanggan (1x)
- Kendaraan (Nx - multiple)
  └─ Per kendaraan:
     ├─ Tanggal, durasi, tujuan
     ├─ Sopir (optional)
     ├─ Status Pembookingan (include/exclude) ← BARU (hanya sopir harian)
     ├─ Metode bayar, bukti
     └─ Biaya tambahan

Save to DB:
- Create N records di table `rentals`
- status_pembookingan tersimpan (locked, tidak bisa diubah)
- biaya_sopir fields = NULL/0 (belum diinput)
```

### 2. DETAIL (After Create)
```
User dapat:
- Update biaya sopir (zona, bensin, tol, parkir, makan)
  └─ Calculation conditional:
     • Include: semua biaya → total_biaya_sopir → masuk total_biaya
     • Exclude: semua biaya → total_biaya_sopir (laporan)
                HANYA zona → masuk total_biaya
     
- Upload lampiran sopir
- Update alamat
- Update status kelayakan
- Upload bukti pelunasan (jika dp)
- Generate invoice/kontrak

Tidak bisa ubah:
- Kendaraan, pelanggan, sopir
- Status Pembookingan (read-only, locked)
- Tanggal & durasi (via modal terpisah jika diperlukan)
```

---

## 📌 SUMMARY: FIELD MAPPING

### Fields yang HANYA di FORM TAMBAH:
- `member_id` selection
- `kendaraan_id` selection (multi)
- `sopir_id` selection
- `status_pembookingan` selection ← **BARU (hanya muncul jika: dengan sopir + tipe=hari)**

### Fields yang HANYA di DETAIL:
- `harga_zona` input
- `biaya_bensin` input
- `biaya_toll` input
- `biaya_parkir` input
- `uang_makan` input
- `tujuan_perjalanan` textarea
- `lampiran_sopir` upload
- `status_pembookingan` display (read-only badge) ← **BARU**
- `kelayakan` update
- `nominal_pelunasan` input
- `bukti_pelunasan` upload

### Fields yang di KEDUA (Create + Detail):
- `tanggal_mulai`, `tanggal_selesai`
- `durasi_*`
- `tujuan`
- `alamat_penjemputan`, `alamat_pengantaran`
- `metode_pembayaran`, `jenis_pembayaran`
- `nominal_dp`
- `bukti_lunas`, `bukti_dp`
- `lampiran`

---

## 🔥 FITUR BARU: STATUS PEMBOOKINGAN

### Create (Form Tambah)
**Lokasi:** Di dalam card kendaraan, setelah pilih sopir, sebelum lampiran  
**Kondisi Muncul:** Hanya jika `dengan_sopir` + `tipe_rental = 'hari'`  
**Input:** Radio button (Include / Exclude)  
**Default:** NULL (user harus pilih jika kondisi terpenuhi)

### Detail (Show Page)
**Lokasi:** 
1. Badge di section header "DATA BIAYA SOPIR"
2. Read-only display di form edit biaya sopir
3. Conditional calculation di "Total Biaya Sopir"
4. Conditional display di "Ringkasan Biaya" (kolom kanan)

**Behavior:**
- **Include:** Semua biaya sopir (zona + bensin + tol + parkir + makan) masuk ke `total_biaya`
- **Exclude:** Hanya zona masuk ke `total_biaya`, sisanya untuk laporan saja

**Lock Status:** ✅ Tidak bisa diubah setelah rental dibuat

---

## 🗂️ RELATED TABLES

### Relasi dari `rentals`:
- `users` (user_id) → Siapa yang buat rental
- `kendaraan` (kendaraan_id) → Kendaraan yang dirental
- `member` (member_id) → Pelanggan
- `sopirs` (sopir_id) → Sopir (optional)
- `biaya_tambahan` (pivot: rental_biaya_tambahan) → Biaya tambahan
- `batas_zonas` (rental_id) → Zona perjalanan sopir
- `pembayaran_sopirs` (rental_id) → Pembayaran sopir terpisah
- `deposit_customers` (rental_id) → Deposit
- `denda_rentals` (rental_id) → Denda

---

**Last Updated:** 2026-11-12  
**Migration Status:** ⏳ Pending - run `php artisan migrate`
