# ANALISIS CARA KERJA LAPORAN BOOKING

## 📋 OVERVIEW

**Laporan Booking** adalah fitur untuk mencatat pengeluaran operasional harian dari **Rental Booking** yang sedang berjalan. Setiap laporan mencatat pengeluaran sopir (seperti bensin, toll, parkir, uang makan) dan secara otomatis membuat entry di sistem keuangan (cashflow).

---

## 🗂️ STRUKTUR DATABASE

### Table: `laporan_bookings`

| Field | Type | Null | Description |
|-------|------|------|-------------|
| `id` | bigint | NO | Primary Key |
| `rental_id` | bigint | NO | FK ke table `rentals` |
| `kendaraan_id` | bigint | YES | FK ke table `kendaraan` |
| `tanggal` | date | NO | Tanggal laporan |
| `jumlah_laporan` | text | NO | Deskripsi laporan (bebas) |
| `saldo` | decimal(15,2) | NO | Saldo yang diberikan |
| `pengeluaran` | decimal(15,2) | NO | Total pengeluaran aktual |
| `lampiran` | json | YES | Array file lampiran (bukti) |
| `created_at` | timestamp | YES | |
| `updated_at` | timestamp | YES | |

### Format Field `lampiran` (JSON Array)
```json
[
  {
    "path": "uploads/laporan_booking/1733999999_abc123.jpg",
    "name": "Bukti Transfer.jpg",
    "type": "jpg"
  },
  {
    "path": "uploads/laporan_booking/1733999999_def456.pdf",
    "name": "Kwitansi.pdf",
    "type": "pdf"
  }
]
```

---

## 🔄 ALUR KERJA LAPORAN BOOKING

### **1. CREATE LAPORAN BOOKING**

#### Input Form
- **Rental ID** (required) - Rental mana yang dilaporkan
- **Kendaraan ID** (optional) - Untuk multi-vehicle rental, bisa pilih kendaraan spesifik
- **Tanggal** (required) - Tanggal laporan
- **Jumlah Laporan** (required) - Deskripsi text bebas (misal: "Kendaraan 1", "Laporan Harian 1")
- **Saldo** (required) - Saldo yang diberikan ke sopir
- **Pengeluaran** (required) - Total pengeluaran aktual
- **Lampiran** (optional) - Multiple file upload (foto/PDF bukti)

#### Proses Backend (`store()`)

**Step 1: Validasi**
```php
$request->validate([
    'rental_id' => 'required|exists:rentals,id',
    'kendaraan_id' => 'nullable|exists:kendaraan,id',
    'tanggal' => 'required|date',
    'jumlah_laporan' => 'required|string',
    'saldo' => 'required|numeric|min:0',
    'pengeluaran' => 'required|numeric|min:0',
    'lampiran' => 'nullable|array',
    'lampiran.*' => 'nullable|file|max:10240', // 10MB
]);
```

**Step 2: Upload File Lampiran**
```php
// Simpan ke: public/uploads/laporan_booking/
foreach ($request->file('lampiran') as $file) {
    $filename = time() . '_' . uniqid() . '.' . $extension;
    $file->move($pathDir, $filename);
    
    $lampiranFiles[] = [
        'path' => 'uploads/laporan_booking/' . $filename,
        'name' => $originalName,
        'type' => $extension,
    ];
}
```

**Step 3: Tentukan `kendaraan_id`**
```php
// Jika ada kendaraan_id di request (mode 'all'), gunakan itu
// Jika tidak (mode 'single'), ambil dari rental
$selectedRental = Rental::findOrFail($request->rental_id);
$kendaraanId = $request->input('kendaraan_id') ?? $selectedRental->kendaraan_id;
```

**Step 4: Simpan Laporan**
```php
LaporanBooking::create([
    'rental_id' => $request->rental_id,
    'kendaraan_id' => $kendaraanId,
    'tanggal' => $request->tanggal,
    'jumlah_laporan' => $request->jumlah_laporan,
    'saldo' => $request->saldo,
    'pengeluaran' => $request->pengeluaran,
    'lampiran' => $lampiranFiles, // JSON array
]);
```

**Step 5: AUTO CREATE CASHFLOW ENTRY** ⚡
```php
// Get rental dengan relasi kendaraan & sopir
$rental = Rental::with(['kendaraan', 'sopir'])->findOrFail($request->rental_id);

// Format keterangan
$keterangan = sprintf(
    'Operasional Sopir dan Tarif Sopir - %s - %s - %s',
    $rental->kendaraan->merk ?? 'N/A',
    $rental->no_rental,
    $rental->sopir->nama ?? 'Tidak Ada Sopir'
);
// Contoh: "Operasional Sopir dan Tarif Sopir - Toyota Avanza - RNT-20261212-001 - Budi Santoso"

// Create entry di table keuangan
Keuangan::create([
    'reference' => 'LBKG-' . date('YmdHis') . '-' . $request->rental_id,
    'tanggal' => $request->tanggal,
    'user_id' => auth()->id(),
    'divisi' => 'Superadmin/Keuangan/Produksi', // Sesuai role user
    'keterangan' => $keterangan,
    'kategori' => 'Pengeluaran',
    'pemasukan' => 0,
    'pengeluaran' => $request->pengeluaran, // ⚠️ PENTING: Pakai nilai pengeluaran
    'sumber' => 'manual',
]);
```

**Step 6: Redirect**
- Mode `single`: Redirect ke `rental.laporan-booking` (1 kendaraan)
- Mode `all`: Redirect ke `rental.laporan-booking-all` (multi kendaraan)

---

### **2. UPDATE LAPORAN BOOKING**

#### Proses Backend (`update()`)

**Key Differences dari Create:**

1. **File Lampiran: APPEND bukan REPLACE**
   ```php
   // Ambil lampiran existing
   $existingLampiran = $laporanBooking->lampiran ?? [];
   
   // Upload file baru
   foreach ($request->file('lampiran') as $file) {
       $existingLampiran[] = [...]; // Append ke array
   }
   
   // Update dengan array gabungan
   $laporanBooking->update([
       'lampiran' => $existingLampiran,
   ]);
   ```

2. **TIDAK ADA AUTO CASHFLOW** ⚠️
   - Update laporan **TIDAK** membuat entry keuangan baru
   - Entry keuangan yang sudah dibuat saat create **TIDAK** di-update
   - Jika pengeluaran berubah, cashflow tetap pakai nilai lama

---

### **3. DELETE LAPORAN BOOKING**

#### Proses Backend (`destroy()`)

**Step 1: Delete Files**
```php
if ($laporanBooking->lampiran) {
    foreach ($laporanBooking->lampiran as $file) {
        $filePath = public_path($file['path']);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}
```

**Step 2: Delete Record**
```php
$laporanBooking->delete();
```

**⚠️ CATATAN PENTING:**
- Delete laporan **TIDAK** menghapus entry keuangan yang sudah dibuat
- Entry cashflow tetap ada di table `keuangan`
- Ini bisa menyebabkan inkonsistensi data keuangan

---

### **4. DELETE LAMPIRAN FILE**

Hapus 1 file lampiran tanpa hapus laporan:

```php
public function deleteLampiran(Request $request, $id)
{
    $laporanBooking = LaporanBooking::findOrFail($id);
    $lampiran = $laporanBooking->lampiran ?? [];
    $fileIndex = $request->input('file_index');
    
    // Delete physical file
    unlink(public_path($lampiran[$fileIndex]['path']));
    
    // Remove from array
    unset($lampiran[$fileIndex]);
    $lampiran = array_values($lampiran); // Re-index
    
    // Update record
    $laporanBooking->update(['lampiran' => $lampiran]);
}
```

---

## 🔀 MODE OPERASI

### **Mode Single** 
- 1 rental = 1 kendaraan
- `rental_id` sudah cukup untuk identifikasi
- `kendaraan_id` di-auto-fill dari `rentals.kendaraan_id`

### **Mode All (Multi-Vehicle)**
- 1 rental = banyak kendaraan (dengan `no_rental` yang sama)
- User harus pilih `kendaraan_id` spesifik di form
- Setiap kendaraan bisa punya laporan terpisah

---

## 📊 RELASI DATA

```
┌─────────────────────┐
│   RENTALS           │
│ - id                │
│ - no_rental         │◄─────┐
│ - kendaraan_id      │      │
│ - member_id         │      │
│ - sopir_id          │      │
└─────────────────────┘      │
         │                   │
         │                   │
         ▼                   │
┌─────────────────────┐      │
│ LAPORAN_BOOKINGS    │      │
│ - id                │      │
│ - rental_id  ───────┼──────┘
│ - kendaraan_id      │
│ - tanggal           │
│ - jumlah_laporan    │
│ - saldo             │
│ - pengeluaran ──────┼───► AUTO CREATE
│ - lampiran (JSON)   │      │
└─────────────────────┘      │
                             │
                             ▼
                    ┌─────────────────────┐
                    │   KEUANGAN          │
                    │ - reference         │
                    │ - keterangan        │
                    │ - pengeluaran       │
                    │ - kategori          │
                    └─────────────────────┘
```

---

## ⚠️ CATATAN & POTENSI MASALAH

### **1. Update Tidak Sync Cashflow**
❌ **Problem:**
- Update laporan (ubah pengeluaran) **tidak** update entry keuangan
- Menyebabkan inkonsistensi data

🔧 **Solusi:**
```php
// Di update(), setelah update laporan:
$keuanganEntry = Keuangan::where('reference', 'LIKE', 'LBKG-%' . $id)->first();
if ($keuanganEntry) {
    $keuanganEntry->update([
        'pengeluaran' => $request->pengeluaran,
        'tanggal' => $request->tanggal,
    ]);
}
```

### **2. Delete Tidak Hapus Cashflow**
❌ **Problem:**
- Delete laporan **tidak** hapus entry keuangan
- Entry keuangan jadi "orphan"

🔧 **Solusi:**
```php
// Di destroy(), sebelum delete laporan:
Keuangan::where('reference', 'LIKE', 'LBKG-%' . $id)->delete();
```

### **3. Kendaraan ID Tidak Konsisten**
❌ **Problem:**
- Mode single: `kendaraan_id` = dari rental
- Mode all: `kendaraan_id` = dari input user
- Bisa inconsistent jika rental di-update

🔧 **Solusi:**
- Selalu pakai `kendaraan_id` dari input (required)
- Atau selalu pakai dari rental (tidak butuh input)

### **4. File Lampiran Tidak Ada Validasi Type**
❌ **Problem:**
- Validation hanya cek size, tidak cek type
- Bisa upload `.exe`, `.sh`, dll

🔧 **Solusi:**
```php
'lampiran.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240'
```

---

## 🎯 USE CASE EXAMPLE

### Scenario: Rental dengan 2 Kendaraan (Multi-Vehicle)

**Data Rental:**
- No Rental: `RNT-20261212-001`
- Kendaraan 1: Toyota Avanza (ID: 10)
- Kendaraan 2: Toyota Innova (ID: 11)
- Sopir 1: Budi
- Sopir 2: Ahmad

**Laporan Booking Hari 1:**

**Laporan 1 (Kendaraan Avanza):**
```
rental_id: 10 (Avanza)
kendaraan_id: 10
tanggal: 2026-12-12
jumlah_laporan: "Kendaraan 1 - Hari 1"
saldo: 200000
pengeluaran: 150000
lampiran: [bukti_bensin.jpg, kwitansi_toll.pdf]
```
→ Create Keuangan: `Pengeluaran Rp 150.000` dengan keterangan "Operasional Sopir - Toyota Avanza - RNT-20261212-001 - Budi"

**Laporan 2 (Kendaraan Innova):**
```
rental_id: 11 (Innova)
kendaraan_id: 11
tanggal: 2026-12-12
jumlah_laporan: "Kendaraan 2 - Hari 1"
saldo: 200000
pengeluaran: 180000
lampiran: [bukti_parkir.jpg]
```
→ Create Keuangan: `Pengeluaran Rp 180.000` dengan keterangan "Operasional Sopir - Toyota Innova - RNT-20261212-001 - Ahmad"

**Total Cashflow Hari 1:** Rp 330.000 (150k + 180k)

---

## 📁 FILE LOCATIONS

**Controller:** `app/Http/Controllers/Admin/LaporanBookingController.php`
**Model:** `app/Models/LaporanBooking.php`
**Views:** 
- `resources/views/admin/laporan_booking/index.blade.php`
- `resources/views/admin/laporan_booking/create.blade.php`
- `resources/views/admin/laporan_booking/edit.blade.php`
- `resources/views/admin/laporan_booking/show.blade.php`

**Upload Directory:** `public/uploads/laporan_booking/`

---

## 🔗 ROUTING

```php
// Mode Single (1 rental = 1 kendaraan)
Route::get('/rental/{id}/laporan-booking', 'RentalController@laporanBooking')
    ->name('rental.laporan-booking');

// Mode All (1 rental = banyak kendaraan)
Route::get('/rental/{id}/laporan-booking-all', 'RentalController@laporanBookingAll')
    ->name('rental.laporan-booking-all');

// CRUD Laporan Booking
Route::resource('laporan-booking', LaporanBookingController::class);
Route::delete('/laporan-booking/{id}/lampiran', 'LaporanBookingController@deleteLampiran')
    ->name('laporan-booking.delete-lampiran');
```

---

## 🚀 IMPROVEMENT SUGGESTIONS

1. **Sync Cashflow saat Update/Delete**
   - Update laporan → update entry keuangan
   - Delete laporan → delete entry keuangan

2. **Tambah Validasi File Type**
   - Hanya izinkan image + PDF + document

3. **Tambah Soft Delete**
   - Pakai `SoftDeletes` untuk laporan
   - Bisa restore jika salah hapus

4. **Tracking Changes**
   - Log perubahan pengeluaran
   - Audit trail untuk transparansi

5. **Approval Workflow**
   - Laporan perlu approval sebelum masuk cashflow
   - Status: Draft → Pending → Approved → Rejected

---

**Last Updated:** 2026-12-12
**Version:** 1.0
