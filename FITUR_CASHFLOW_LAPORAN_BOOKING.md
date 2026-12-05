# 💰 FITUR: Auto Cashflow Entry dari Laporan Booking

## 📋 Overview
Ketika user **membuat laporan booking**, sistem akan **otomatis** mencatat pengeluaran ke **Cashflow (tabel `keuangan`)** dengan kategori **"Operasional Sopir"**.

---

## 🎯 Format Keterangan Cashflow

```
Operasional Sopir dan Tarif Sopir - [Merk Mobil] - [No Rental] - [Nama Sopir]
```

### Contoh:
```
Operasional Sopir dan Tarif Sopir - Toyota Avanza - RNT-20261204-001 - Budi Santoso
```

**Jika tidak ada sopir:**
```
Operasional Sopir dan Tarif Sopir - Toyota Avanza - RNT-20261204-001 - Tidak Ada Sopir
```

---

## ⚙️ Implementasi

### 1. **Model Keuangan**
**File**: `app/Models/Keuangan.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    protected $table = 'keuangan';

    protected $fillable = [
        'no_bukti',
        'tanggal',
        'keterangan',
        'kategori_pemasukan',
        'kategori_pengeluaran',
        'pemasukan',
        'pengeluaran',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'pemasukan' => 'decimal:2',
        'pengeluaran' => 'decimal:2',
    ];
}
```

---

### 2. **Controller Update**
**File**: `app/Http/Controllers/Admin/LaporanBookingController.php`

**Method**: `store()`

```php
public function store(Request $request)
{
    DB::beginTransaction();
    try {
        // ... (upload lampiran)
        
        // Create Laporan Booking
        LaporanBooking::create([
            'rental_id' => $request->rental_id,
            'kendaraan_id' => $request->kendaraan_id,
            'tanggal' => $request->tanggal,
            'jumlah_laporan' => $request->jumlah_laporan,
            'saldo' => $request->saldo,
            'pengeluaran' => $request->pengeluaran,
            'lampiran' => !empty($lampiranFiles) ? $lampiranFiles : null,
        ]);

        // ===== AUTO CREATE CASHFLOW ENTRY =====
        $rental = \App\Models\Rental::with(['kendaraan', 'sopir'])->findOrFail($request->rental_id);
        
        // Format: "Operasional Sopir dan Tarif Sopir - [Merk] - [No Rental] - [Nama Sopir]"
        $keterangan = sprintf(
            'Operasional Sopir dan Tarif Sopir - %s - %s - %s',
            $rental->kendaraan->merk ?? 'N/A',
            $rental->no_rental,
            $rental->sopir->nama ?? 'Tidak Ada Sopir'
        );
        
        // Create entry in keuangan table
        \App\Models\Keuangan::create([
            'no_bukti' => 'LBKG-' . date('YmdHis') . '-' . $request->rental_id,
            'tanggal' => $request->tanggal,
            'keterangan' => $keterangan,
            'kategori_pengeluaran' => 'Operasional Sopir',
            'pemasukan' => 0,
            'pengeluaran' => $request->pengeluaran
        ]);
        
        DB::commit();
        
        return redirect()->route('rental.laporan-booking', $request->rental_id)
            ->with('success', 'Laporan Booking berhasil ditambahkan dan dicatat ke cashflow');
    } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
    }
}
```

---

## 📊 Struktur Data Cashflow

### Tabel: `keuangan`

| Field | Type | Value | Contoh |
|-------|------|-------|--------|
| `id` | integer | Auto increment | 1 |
| `no_bukti` | varchar | LBKG-[timestamp]-[rental_id] | LBKG-20261204143052-1 |
| `tanggal` | date | Dari form laporan booking | 2026-12-04 |
| `keterangan` | text | Format: Operasional Sopir... | Operasional Sopir dan Tarif Sopir - Toyota Avanza - RNT-20261204-001 - Budi Santoso |
| `kategori_pemasukan` | varchar | null (karena pengeluaran) | null |
| `kategori_pengeluaran` | varchar | "Operasional Sopir" | Operasional Sopir |
| `pemasukan` | decimal | 0 | 0.00 |
| `pengeluaran` | decimal | Dari form laporan booking | 500000.00 |
| `created_at` | timestamp | Auto | 2026-12-04 14:30:52 |
| `updated_at` | timestamp | Auto | 2026-12-04 14:30:52 |

---

## 🔄 Alur Kerja

```
┌──────────────────────────────────────────────────┐
│  User Mengisi Form "Tambah Laporan Booking"      │
│  - Tanggal                                       │
│  - Judul Laporan                                 │
│  - Saldo                                         │
│  - Pengeluaran ← AMOUNT UNTUK CASHFLOW           │
│  - Lampiran (opsional)                           │
└────────────────────┬─────────────────────────────┘
                     │
                     ▼
        ┌────────────────────────────┐
        │  Submit Form                │
        └────────────┬───────────────┘
                     │
                     ▼
        ┌────────────────────────────┐
        │  LaporanBookingController   │
        │  store()                    │
        └────────────┬───────────────┘
                     │
      ┌──────────────┴──────────────┐
      │                             │
      ▼                             ▼
┌───────────────────┐    ┌──────────────────────┐
│ Create            │    │ Get Rental Data      │
│ LaporanBooking    │    │ with relations:      │
│ record            │    │ - kendaraan (merk)   │
└───────────────────┘    │ - sopir (nama)       │
                         │ - no_rental          │
                         └──────────┬───────────┘
                                    │
                                    ▼
                         ┌──────────────────────┐
                         │ Build Keterangan:    │
                         │ "Operasional Sopir   │
                         │  dan Tarif Sopir -   │
                         │  [Merk] - [No Rental]│
                         │  - [Nama Sopir]"     │
                         └──────────┬───────────┘
                                    │
                                    ▼
                         ┌──────────────────────┐
                         │ Create Keuangan      │
                         │ record:              │
                         │ - no_bukti: LBKG-... │
                         │ - kategori: Operasional│
                         │ - pengeluaran: amount│
                         └──────────┬───────────┘
                                    │
                                    ▼
                         ┌──────────────────────┐
                         │  Commit Transaction   │
                         └──────────┬───────────┘
                                    │
                                    ▼
                         ┌──────────────────────┐
                         │  Redirect with        │
                         │  success message      │
                         └───────────────────────┘
```

---

## 🧪 Testing

### Test Case 1: Create Laporan Booking dengan Sopir
**Input**:
- Rental: RNT-20261204-001
- Kendaraan: Toyota Avanza (ID: 1)
- Sopir: Budi Santoso (ID: 5)
- Tanggal: 2026-12-04
- Pengeluaran: Rp 500.000

**Expected Cashflow Entry**:
```sql
INSERT INTO keuangan (
    no_bukti,
    tanggal,
    keterangan,
    kategori_pengeluaran,
    pemasukan,
    pengeluaran
) VALUES (
    'LBKG-20261204143052-1',
    '2026-12-04',
    'Operasional Sopir dan Tarif Sopir - Toyota Avanza - RNT-20261204-001 - Budi Santoso',
    'Operasional Sopir',
    0,
    500000.00
);
```

---

### Test Case 2: Create Laporan Booking TANPA Sopir
**Input**:
- Rental: RNT-20261204-002
- Kendaraan: Honda HR-V (ID: 2)
- Sopir: null
- Tanggal: 2026-12-04
- Pengeluaran: Rp 300.000

**Expected Cashflow Entry**:
```sql
INSERT INTO keuangan (
    no_bukti,
    tanggal,
    keterangan,
    kategori_pengeluaran,
    pemasukan,
    pengeluaran
) VALUES (
    'LBKG-20261204143152-2',
    '2026-12-04',
    'Operasional Sopir dan Tarif Sopir - Honda HR-V - RNT-20261204-002 - Tidak Ada Sopir',
    'Operasional Sopir',
    0,
    300000.00
);
```

---

## ✅ Verifikasi

Setelah create laporan booking, cek:

1. **Tabel `laporan_bookings`**:
   ```sql
   SELECT * FROM laporan_bookings WHERE rental_id = 1 ORDER BY id DESC LIMIT 1;
   ```

2. **Tabel `keuangan`**:
   ```sql
   SELECT * FROM keuangan 
   WHERE kategori_pengeluaran = 'Operasional Sopir' 
   ORDER BY id DESC LIMIT 1;
   ```

3. **Verifikasi Format Keterangan**:
   - ✅ Ada "Operasional Sopir dan Tarif Sopir"
   - ✅ Ada merk kendaraan
   - ✅ Ada no rental
   - ✅ Ada nama sopir (atau "Tidak Ada Sopir")

4. **Verifikasi Nominal**:
   - ✅ `pemasukan` = 0
   - ✅ `pengeluaran` = sesuai input form
   - ✅ `kategori_pengeluaran` = "Operasional Sopir"

---

## 📝 Notes

### Format No Bukti
```
LBKG-[YYYYMMDDHHmmss]-[rental_id]
```
- `LBKG` = Laporan Booking Keuangan
- `YYYYMMDDHHmmss` = Timestamp (20261204143052)
- `rental_id` = ID rental yang terkait

**Contoh**: `LBKG-20261204143052-1`

### Kategori Pengeluaran
Selalu fixed: **"Operasional Sopir"**

### Relasi yang Dibutuhkan
Pastikan model `Rental` memiliki relasi:
```php
// In app/Models/Rental.php
public function kendaraan()
{
    return $this->belongsTo(Kendaraan::class);
}

public function sopir()
{
    return $this->belongsTo(Sopir::class);
}
```

---

## 🔧 Troubleshooting

### Error: "Class 'App\Models\Keuangan' not found"
**Solusi**: Pastikan file `app/Models/Keuangan.php` sudah dibuat.

### Error: "Call to undefined relationship kendaraan"
**Solusi**: Tambahkan relasi `kendaraan()` di model `Rental`.

### Error: "SQLSTATE[42S02]: Base table 'keuangan' doesn't exist"
**Solusi**: Pastikan tabel `keuangan` sudah ada di database. Jika belum, buat migration.

---

## 📅 Changelog

### 2026-12-04
- ✅ Created Keuangan model
- ✅ Updated LaporanBookingController->store()
- ✅ Added auto cashflow entry creation
- ✅ Format keterangan sesuai spesifikasi

---

**🎉 Fitur siap digunakan!**
