# ANALISIS LENGKAP: ALUR BOOKING, CASHFLOW, STOK & HISTORY

> **Dokumentasi Sistem Rental Kendaraan APYRent**
> 
> Dokumen ini menganalisis secara mendetail bagaimana alur booking kendaraan bekerja, bagaimana data masuk ke cashflow (keuangan), bagaimana stok kendaraan dikelola, dan bagaimana history tracking dilakukan, termasuk semua relasi database yang terlibat.

---

## 📋 DAFTAR ISI

1. [Database Schema & Relasi](#1-database-schema--relasi)
2. [Alur Booking Lengkap](#2-alur-booking-lengkap)
3. [Cashflow & Keuangan](#3-cashflow--keuangan)
4. [Stok & Ketersediaan Kendaraan](#4-stok--ketersediaan-kendaraan)
5. [History Tracking](#5-history-tracking)
6. [Integrasi Antar Modul](#6-integrasi-antar-modul)

---

## 1. DATABASE SCHEMA & RELASI

### 1.1 Tabel Utama yang Terlibat

#### **`rentals` - Tabel Booking/Rental**
```sql
- id (PK)
- no_rental (NEW: untuk grouping multi-kendaraan)
- member_id (FK → members)
- kendaraan_id (FK → kendaraans)
- tanggal_mulai
- tanggal_selesai
- durasi_hari / durasi_bulan / durasi_tahun
- total_biaya
- jenis_pembayaran (lunas/dp)
- status_pembayaran (belum_bayar/dp/lunas)
- nominal_dp
- bukti_lunas (file)
- bukti_dp (file)
- bukti_pelunasan (file)
- status (Pending/booking/aktif/selesai/batal)
- created_at, updated_at
```

#### **`kendaraans` - Tabel Stok Kendaraan**
```sql
- id (PK)
- nopol
- merk
- status (tersedia/disewa/servis/dijual)
- harga_sewa_per_hari
- harga_sewa_per_jam (actually: per bulan)
- created_at, updated_at, deleted_at
```

#### **`members` / `pelanggans` - Tabel Customer**
```sql
- id (PK)
- nama_pelanggan
- kontak_pelanggan
- email_pelanggan
- alamat
- jenis_pelanggan (perorangan/perusahaan)
- created_at, updated_at
```

#### **`keuangans` - Tabel Cashflow/Jurnal**
```sql
- id (PK)
- tanggal
- kategori (Pemasukan/Pengeluaran)
- jenis (Rental/Service/etc)
- keterangan
- nominal
- sumber (from where)
- status
- created_at, updated_at
```

#### **`bukubesars` - Tabel Ledger**
```sql
- id (PK)
- tanggal
- uraian
- debit
- kredit
- saldo
- kategori
- created_at, updated_at
```

#### **`histories` - Tabel History Tracking**
```sql
- id (PK)
- kendaraan_id (FK → kendaraans)
- jenis_history (rental/service/pajak/etc)
- referensi_id (polymorphic: ID dari rental/service/etc)
- tanggal_mulai
- tanggal_selesai
- keterangan
- created_at, updated_at
```

### 1.2 Relasi Antar Tabel

```
members (1) ──── (N) rentals (N) ──── (1) kendaraans
                      │
                      ├─────→ keuangans (cashflow)
                      ├─────→ bukubesars (ledger)
                      └─────→ histories (tracking)
```

**Penjelasan Relasi:**

1. **`rentals` → `members`**: 1 rental belongs to 1 member (customer)
2. **`rentals` → `kendaraans`**: 1 rental belongs to 1 kendaraan (with soft delete support)
3. **`rentals` → `keuangans`**: 1 rental can generate multiple cashflow entries (DP, Pelunasan)
4. **`rentals` → `bukubesars`**: 1 rental can generate multiple ledger entries (Debit/Kredit)
5. **`rentals` → `histories`**: 1 rental generates 1 history entry (polymorphic)

---

## 2. ALUR BOOKING LENGKAP

### 2.1 Fase Pendaftaran Booking (CREATE)

#### **Step 1: User Mengisi Form Booking**

**File:** `resources/views/admin/rental/index.blade.php` (Modal Form)

**Data yang Diinput:**
```php
// Data Pelanggan
- nama_pelanggan
- kontak_pelanggan
- alamat_pelanggan
- email_pelanggan (optional)
- jenis_pelanggan (perorangan/perusahaan)
- member_id (auto-filled jika customer lama)

// Data Kendaraan (Multi-Kendaraan Support)
- kendaraan_id[] (array: bisa pilih multiple)
- tanggal_mulai[] (per kendaraan)
- tipe_rental[] (tahun/bulan/hari)
- durasi[] (jumlah tahun/bulan/hari)
- tanggal_selesai[] (auto-calculated)

// Data Pembayaran
- metode_pembayaran (tunai/transfer)
- jenis_pembayaran (lunas/dp)
- bukti_lunas (file, jika lunas)
- bukti_dp (file, jika DP)
- nominal_dp (jika DP)

// Dokumen
- invoice (optional untuk harian, wajib untuk bulanan/tahunan)
- kelayakan (wajib)
```

#### **Step 2: Backend Processing**

**File:** `app/Http/Controllers/Admin/RentalController.php` → `store()`

**Proses yang Terjadi:**

```php
// 1. Generate no_rental (format: RNT-YYMM-0001)
$noRental = Rental::generateNoRental();

// 2. Cek/Buat Customer
if (request('member_id')) {
    $member = Pelanggan::find(request('member_id'));
} else {
    $member = Pelanggan::create([
        'nama_pelanggan' => request('nama_pelanggan'),
        'kontak_pelanggan' => request('kontak_pelanggan'),
        'alamat' => request('alamat_pelanggan'),
        'email_pelanggan' => request('email_pelanggan'),
        'jenis_pelanggan' => request('jenis_pelanggan'),
    ]);
}

// 3. Loop untuk setiap kendaraan yang dipilih
foreach (request('kendaraan_id') as $index => $kendaraanId) {
    
    // 3a. Validasi Ketersediaan
    $conflicts = Rental::where('kendaraan_id', $kendaraanId)
        ->whereNotIn('status', ['batal'])
        ->where(function($q) use ($tanggalMulai, $tanggalSelesai) {
            $q->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
              ->orWhereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai]);
        })
        ->exists();
    
    if ($conflicts) {
        return back()->with('error', 'Kendaraan sudah dibooking...');
    }
    
    // 3b. Hitung Biaya
    $kendaraan = Kendaraan::find($kendaraanId);
    $tipeRental = request('tipe_rental')[$index]; // tahun/bulan/hari
    $durasi = request('durasi')[$index];
    
    if ($tipeRental === 'tahun') {
        $totalBiaya = $durasi * 12 * $kendaraan->harga_sewa_per_jam; // per tahun
    } elseif ($tipeRental === 'bulan') {
        $totalBiaya = $durasi * $kendaraan->harga_sewa_per_jam; // per bulan
    } else { // hari
        $totalBiaya = $durasi * $kendaraan->harga_sewa_per_hari; // per hari
    }
    
    // 3c. Upload Files (if any)
    $buktiLunas = request()->hasFile('bukti_lunas') ? 
        request()->file('bukti_lunas')->store('rental/bukti_lunas') : null;
    $buktiDp = request()->hasFile('bukti_dp') ? 
        request()->file('bukti_dp')->store('rental/bukti_dp') : null;
    
    // 3d. Tentukan status_pembayaran
    $statusPembayaran = 'belum_bayar';
    if (request('jenis_pembayaran') === 'lunas' && $buktiLunas) {
        $statusPembayaran = 'lunas';
    } elseif (request('jenis_pembayaran') === 'dp' && $buktiDp) {
        $statusPembayaran = 'dp';
    }
    
    // 3e. INSERT Rental
    $rental = Rental::create([
        'no_rental' => $noRental, // SAME for all kendaraan in this booking
        'member_id' => $member->id,
        'kendaraan_id' => $kendaraanId,
        'tanggal_mulai' => $tanggalMulai,
        'tanggal_selesai' => $tanggalSelesai,
        'durasi_' . $tipeRental => $durasi,
        'total_biaya' => $totalBiaya,
        'metode_pembayaran' => request('metode_pembayaran'),
        'jenis_pembayaran' => request('jenis_pembayaran'),
        'nominal_dp' => request('nominal_dp'),
        'bukti_lunas' => $buktiLunas,
        'bukti_dp' => $buktiDp,
        'status_pembayaran' => $statusPembayaran,
        'status' => 'Pending', // Default status
        // ... dokumen lain
    ]);
    
    // ❌ STATUS KENDARAAN TETAP "tersedia" (per user requirement)
    // Kendaraan::where('id', $kendaraanId)->update(['status' => 'tersedia']);
}

return redirect()->route('rental.index')->with('success', 'Booking berhasil!');
```

**⚠️ PENTING:**
- **Status kendaraan TIDAK berubah saat booking dibuat** (tetap `tersedia`)
- **Status kendaraan baru berubah ke `disewa`** saat rental status → `aktif`
- User requirement: _"status kendaraan jangan disewa tapi tersedia dulu kalo sudah aktif baru disewa"_

---

### 2.2 Fase Perubahan Status

#### **Status Flow Diagram:**

```
┌─────────┐    ┌─────────┐    ┌───────┐    ┌─────────┐    ┌────────┐
│ Pending │ → │ booking │ → │ aktif │ → │ selesai │    │ batal  │
└─────────┘    └─────────┘    └───────┘    └─────────┘    └────────┘
     │              │              │              │              │
     └──────────────┴──────────────┴──────────────┴──────────────┘
                            (batal bisa dari mana saja)
```

#### **A. Pending → Booking**

**Kondisi:**
- Harus sudah upload bukti bayar (lunas ATAU dp)

**Proses:**
```php
// File: RentalController@updateStatus2
if ($currentStatus === 'Pending') {
    $hasBukti = $rental->bukti_lunas || $rental->bukti_dp || $rental->bukti_pelunasan;
    
    if (!$hasBukti && $newStatus === 'booking') {
        return response()->json([
            'success' => false,
            'message' => 'Belum ada bukti pembayaran. Upload dulu!'
        ]);
    }
    
    $rental->status = 'booking';
    $rental->save();
}
```

**Yang Terjadi:**
- ✅ Status rental: `Pending` → `booking`
- ❌ **Status kendaraan: TETAP `tersedia`**
- ❌ **TIDAK ada entry ke `keuangans`/`bukubesars`** (pending dulu)

---

#### **B. Booking → Aktif** ⭐ **CRITICAL POINT**

**Kondisi:**
- Jika **LUNAS**: harus ada `bukti_lunas`
- Jika **DP**: harus ada `bukti_dp`

**Proses:**
```php
if ($currentStatus === 'booking' && $newStatus === 'aktif') {
    
    // Validasi bukti bayar
    if ($rental->jenis_pembayaran === 'lunas' && !$rental->bukti_lunas) {
        return response()->json([
            'success' => false,
            'message' => 'Pembayaran LUNAS, tapi bukti belum diupload!'
        ]);
    }
    
    if ($rental->jenis_pembayaran === 'dp' && !$rental->bukti_dp) {
        return response()->json([
            'success' => false,
            'message' => 'Pembayaran DP, tapi bukti DP belum diupload!'
        ]);
    }
    
    // UPDATE STATUS
    $rental->status = 'aktif';
    $rental->save();
    
    // ✅ UBAH STATUS KENDARAAN → "disewa"
    Kendaraan::where('id', $rental->kendaraan_id)
        ->update(['status' => 'disewa']);
    
    // ✅ CATAT KE CASHFLOW (keuangans)
    Keuangan::create([
        'tanggal' => now(),
        'kategori' => 'Pemasukan',
        'jenis' => 'Rental',
        'keterangan' => "Pembayaran Rental - {$rental->kendaraan->nopol} - {$rental->member->nama_pelanggan}",
        'nominal' => $rental->jenis_pembayaran === 'lunas' ? 
            $rental->total_biaya : 
            $rental->nominal_dp,
        'sumber' => 'Rental ID: ' . $rental->id,
        'status' => 'approved',
    ]);
    
    // ✅ CATAT KE LEDGER (bukubesars)
    $saldoBefore = Bukubesar::latest()->first()->saldo ?? 0;
    Bukubesar::create([
        'tanggal' => now(),
        'uraian' => "Pemasukan Rental - {$rental->kendaraan->nopol}",
        'debit' => $rental->jenis_pembayaran === 'lunas' ? 
            $rental->total_biaya : 
            $rental->nominal_dp,
        'kredit' => 0,
        'saldo' => $saldoBefore + ($rental->jenis_pembayaran === 'lunas' ? 
            $rental->total_biaya : 
            $rental->nominal_dp),
        'kategori' => 'Rental',
    ]);
    
    // ✅ CATAT KE HISTORY
    History::create([
        'kendaraan_id' => $rental->kendaraan_id,
        'jenis_history' => 'rental',
        'referensi_id' => $rental->id,
        'tanggal_mulai' => $rental->tanggal_mulai,
        'tanggal_selesai' => $rental->tanggal_selesai,
        'keterangan' => "Rental oleh {$rental->member->nama_pelanggan}",
    ]);
}
```

**Yang Terjadi:**
- ✅ Status rental: `booking` → `aktif`
- ✅ **Status kendaraan: `tersedia` → `disewa`** ⭐
- ✅ **Cashflow entry**: Masuk ke `keuangans` (Pemasukan)
- ✅ **Ledger entry**: Masuk ke `bukubesars` (Debit)
- ✅ **History entry**: Masuk ke `histories`

---

#### **C. Aktif → Selesai**

**Kondisi:**
- Jika rental adalah **DP yang belum pelunasan**, harus upload `bukti_pelunasan` dulu
- Jika rental adalah **LUNAS**, bisa langsung selesai

**Proses:**
```php
if ($currentStatus === 'aktif' && $newStatus === 'selesai') {
    
    // Validasi pelunasan (jika DP)
    $pakaiDP = ($rental->jenis_pembayaran === 'dp' || $rental->bukti_dp) && 
               !$rental->bukti_lunas;
    
    if ($pakaiDP && !$rental->bukti_pelunasan) {
        return response()->json([
            'success' => false,
            'message' => 'Rental ini masih DP. Upload bukti pelunasan dulu!'
        ]);
    }
    
    // UPDATE STATUS
    $rental->status = 'selesai';
    $rental->save();
    
    // ✅ UBAH STATUS KENDARAAN → "tersedia" (kembali available)
    Kendaraan::where('id', $rental->kendaraan_id)
        ->update(['status' => 'tersedia']);
    
    // ✅ CATAT PELUNASAN KE CASHFLOW (jika ada)
    if ($rental->bukti_pelunasan) {
        $sisaPelunasan = $rental->total_biaya - $rental->nominal_dp;
        
        Keuangan::create([
            'tanggal' => now(),
            'kategori' => 'Pemasukan',
            'jenis' => 'Rental',
            'keterangan' => "Pelunasan Rental - {$rental->kendaraan->nopol}",
            'nominal' => $sisaPelunasan,
            'sumber' => 'Rental ID: ' . $rental->id,
            'status' => 'approved',
        ]);
        
        // CATAT KE LEDGER
        $saldoBefore = Bukubesar::latest()->first()->saldo ?? 0;
        Bukubesar::create([
            'tanggal' => now(),
            'uraian' => "Pelunasan Rental - {$rental->kendaraan->nopol}",
            'debit' => $sisaPelunasan,
            'kredit' => 0,
            'saldo' => $saldoBefore + $sisaPelunasan,
            'kategori' => 'Rental',
        ]);
    }
    
    // UPDATE HISTORY (tanggal_selesai actual)
    History::where('kendaraan_id', $rental->kendaraan_id)
        ->where('referensi_id', $rental->id)
        ->where('jenis_history', 'rental')
        ->update(['tanggal_selesai' => now()]);
}
```

**Yang Terjadi:**
- ✅ Status rental: `aktif` → `selesai`
- ✅ **Status kendaraan: `disewa` → `tersedia`** (kembali available)
- ✅ **Cashflow entry**: Pelunasan masuk ke `keuangans` (jika DP)
- ✅ **Ledger entry**: Pelunasan masuk ke `bukubesars`
- ✅ **History update**: Tanggal selesai diupdate

---

#### **D. Batal (dari status manapun)**

**Proses:**
```php
if ($newStatus === 'batal') {
    $rental->status = 'batal';
    $rental->save();
    
    // ✅ KEMBALIKAN STATUS KENDARAAN → "tersedia"
    if ($rental->status === 'aktif') {
        Kendaraan::where('id', $rental->kendaraan_id)
            ->update(['status' => 'tersedia']);
    }
    
    // ❌ TIDAK ADA ROLLBACK CASHFLOW/LEDGER
    // (Harus manual adjust jika perlu)
}
```

**Yang Terjadi:**
- ✅ Status rental: → `batal`
- ✅ Status kendaraan: → `tersedia` (jika sebelumnya `aktif`)
- ❌ **Cashflow/Ledger TIDAK di-rollback** (harus manual)

---

## 3. CASHFLOW & KEUANGAN

### 3.1 Kapan Data Masuk ke Cashflow?

**Tabel: `keuangans`**

| Trigger Event | Nominal | Keterangan |
|---------------|---------|------------|
| **Rental: booking → aktif** (LUNAS) | `total_biaya` | Pembayaran Rental (Lunas) |
| **Rental: booking → aktif** (DP) | `nominal_dp` | Pembayaran Rental (DP) |
| **Rental: Upload pelunasan** | `total_biaya - nominal_dp` | Pelunasan Rental |
| **Rental: aktif → selesai** (dengan pelunasan) | `total_biaya - nominal_dp` | Pelunasan Rental (otomatis) |

**Contoh Kasus:**

**Kasus 1: Pembayaran LUNAS**
```php
// Saat status → aktif
Keuangan::create([
    'tanggal' => now(),
    'kategori' => 'Pemasukan',
    'jenis' => 'Rental',
    'keterangan' => 'Pembayaran Rental - B 1234 XYZ - John Doe',
    'nominal' => 5000000, // total_biaya
    'sumber' => 'Rental ID: 123',
    'status' => 'approved',
]);
```

**Kasus 2: Pembayaran DP → Pelunasan**
```php
// Saat status → aktif (DP)
Keuangan::create([
    'nominal' => 2000000, // nominal_dp
    'keterangan' => 'Pembayaran Rental (DP) - B 1234 XYZ',
]);

// Saat upload pelunasan
Keuangan::create([
    'nominal' => 3000000, // total_biaya - nominal_dp
    'keterangan' => 'Pelunasan Rental - B 1234 XYZ',
]);
```

### 3.2 Ledger (Buku Besar)

**Tabel: `bukubesars`**

Format entry:
```php
// Saat pemasukan
Bukubesar::create([
    'tanggal' => now(),
    'uraian' => 'Pemasukan Rental - B 1234 XYZ',
    'debit' => 5000000, // pemasukan
    'kredit' => 0,
    'saldo' => $saldoBefore + 5000000,
    'kategori' => 'Rental',
]);
```

**Running Balance:**
- Setiap entry menghitung saldo running
- Saldo = Saldo sebelumnya + Debit - Kredit

### 3.3 Relasi Cashflow

```
rentals (1) ──── (N) keuangans
            ────── (N) bukubesars
```

**Query untuk tracking:**
```php
// Semua cashflow dari rental tertentu
$cashflows = Keuangan::where('sumber', 'like', '%Rental ID: ' . $rentalId . '%')->get();

// Semua ledger dari rental tertentu
$ledgers = Bukubesar::where('uraian', 'like', '%Rental%')
    ->where('uraian', 'like', '%' . $rental->kendaraan->nopol . '%')
    ->get();
```

---

## 4. STOK & KETERSEDIAAN KENDARAAN

### 4.1 Status Kendaraan

**Tabel: `kendaraans`**

**Status Values:**
- `tersedia` - Bisa dibooking
- `disewa` - Sedang dirental (status rental = `aktif`)
- `servis` - Sedang maintenance
- `dijual` - Dijual/tidak tersedia

**Lifecycle:**

```
┌──────────┐  rental→aktif   ┌────────┐  rental→selesai  ┌──────────┐
│ tersedia │ ───────────────→ │ disewa │ ────────────────→ │ tersedia │
└──────────┘                  └────────┘                   └──────────┘
     │                            │
     │                            │ rental→batal
     │                            └──────────────────────────┘
     │
     │ service                                    
     └───────────→ ┌────────┐
                   │ servis │
                   └────────┘
```

### 4.2 Cek Ketersediaan

**Method:** `Rental::checkAvailability()`

```php
public static function checkAvailability($kendaraanId, $tanggalMulai, $tanggalSelesai, $excludeRentalId = null)
{
    $query = self::where('kendaraan_id', $kendaraanId)
        ->whereNotIn('status', ['batal']) // Ignore cancelled rentals
        ->where(function($q) use ($tanggalMulai, $tanggalSelesai) {
            $q->where(function($q2) use ($tanggalMulai, $tanggalSelesai) {
                // Overlap detection
                $q2->where('tanggal_mulai', '<', $tanggalSelesai)
                   ->where('tanggal_selesai', '>', $tanggalMulai);
            });
        });
    
    if ($excludeRentalId) {
        $query->where('id', '!=', $excludeRentalId);
    }
    
    return !$query->exists(); // true = available, false = not available
}
```

### 4.3 Blocked Dates untuk Datepicker

**Controller:** `RentalController@index()`

```php
// Generate blocked dates per kendaraan
$bookedDates = Rental::whereNotIn('status', ['batal'])
    ->select('kendaraan_id', 'tanggal_mulai', 'tanggal_selesai')
    ->get()
    ->groupBy('kendaraan_id')
    ->map(fn($rows) => $rows->map(fn($r) => [
        'mulai'   => Carbon::parse($r->tanggal_mulai)->format('Y-m-d'),
        'selesai' => Carbon::parse($r->tanggal_selesai)->format('Y-m-d'),
    ])->filter(fn($r) => $r['mulai'] && $r['selesai'])->values())
    ->toArray();

// Pass to view
return view('admin.rental.index', compact('bookedDates'));
```

**JavaScript (Flatpickr):**
```javascript
// Disable booked dates
flatpickr(inputElement, {
    dateFormat: "Y-m-d",
    minDate: "today",
    disable: disabledRanges, // dari $bookedDates
    onDayCreate: function(dObj, dStr, fp, dayElem) {
        if (isDateBlocked(dateStr, kendaraanId)) {
            dayElem.classList.add('flatpickr-disabled');
            dayElem.title = 'Tanggal sudah dibooking';
        }
    }
});
```

### 4.4 Stok Realtime Query

```php
// Kendaraan tersedia (available now)
$availableNow = Kendaraan::where('status', 'tersedia')->get();

// Kendaraan yang akan available di tanggal tertentu
$availableAt = Kendaraan::whereDoesntHave('rentals', function($q) use ($tanggal) {
    $q->where('status', 'aktif')
      ->where('tanggal_mulai', '<=', $tanggal)
      ->where('tanggal_selesai', '>=', $tanggal);
})->get();
```

---

## 5. HISTORY TRACKING

### 5.1 Tabel History

**Tabel: `histories`**

```sql
- id (PK)
- kendaraan_id (FK → kendaraans)
- jenis_history (rental/service/pajak/kir/asuransi/gps/etc)
- referensi_id (ID dari tabel terkait, polymorphic)
- tanggal_mulai
- tanggal_selesai
- keterangan
- created_at, updated_at
```

### 5.2 Kapan History Dicatat?

**Trigger Points:**

| Event | Jenis History | Referensi ID | Keterangan |
|-------|---------------|--------------|------------|
| Rental: booking → aktif | `rental` | `rentals.id` | "Rental oleh {customer}" |
| Service: selesai | `service` | `service_histories.id` | "Service {kategori}" |
| Pajak: perpanjang | `pajak` | `pajak_kendaraan_histories.id` | "Perpanjang pajak" |
| KIR: perpanjang | `kir` | `kir_histories.id` | "Perpanjang KIR" |
| Asuransi: perpanjang | `asuransi` | `asuransi_kendaraan_histories.id` | "Perpanjang asuransi" |
| GPS: perpanjang | `gps` | `gps_kendaraan_histories.id` | "Perpanjang GPS" |

### 5.3 Query History

**View History per Kendaraan:**
```php
// File: HistoryController@show
$histories = History::where('kendaraan_id', $kendaraanId)
    ->orderBy('tanggal_mulai', 'desc')
    ->get();

// Dengan relasi polymorphic
foreach ($histories as $history) {
    switch ($history->jenis_history) {
        case 'rental':
            $detail = Rental::find($history->referensi_id);
            $history->detail = $detail;
            break;
        case 'service':
            $detail = ServiceHistory::find($history->referensi_id);
            $history->detail = $detail;
            break;
        // etc...
    }
}
```

**Timeline View:**
```php
// Sort by tanggal_mulai
$timeline = History::where('kendaraan_id', $kendaraanId)
    ->orderBy('tanggal_mulai', 'desc')
    ->get()
    ->map(function($h) {
        return [
            'tanggal' => $h->tanggal_mulai,
            'jenis' => $h->jenis_history,
            'keterangan' => $h->keterangan,
            'icon' => match($h->jenis_history) {
                'rental' => 'fa-car',
                'service' => 'fa-wrench',
                'pajak' => 'fa-file-invoice',
                'kir' => 'fa-certificate',
                default => 'fa-circle'
            }
        ];
    });
```

### 5.4 Relasi History

```
kendaraans (1) ──── (N) histories (polymorphic) ──── (1) rentals/services/etc
```

---

## 6. INTEGRASI ANTAR MODUL

### 6.1 Rental → Keuangan

**Flow:**
```
User Create Booking (status: Pending)
    ↓
Upload Bukti Bayar
    ↓
Status: Pending → booking
    ↓
Admin Aktifkan
    ↓
Status: booking → aktif
    ↓
✅ INSERT ke keuangans (DP/Lunas)
✅ INSERT ke bukubesars (Debit)
✅ UPDATE kendaraan.status → "disewa"
✅ INSERT ke histories
```

### 6.2 Rental → Stok Kendaraan

**Integrasi Real-time:**
- Saat rental `aktif` → kendaraan `disewa`
- Saat rental `selesai` → kendaraan `tersedia`
- Saat rental `batal` → kendaraan `tersedia`

**Ketersediaan:**
- Cek `kendaraan.status`
- Cek overlap booking di `rentals`

### 6.3 Dashboard Integration

**Stats yang Ditampilkan:**
```php
// Dashboard Stats
$stats = [
    'total_rental_aktif' => Rental::where('status', 'aktif')->count(),
    'total_kendaraan_tersedia' => Kendaraan::where('status', 'tersedia')->count(),
    'total_kendaraan_disewa' => Kendaraan::where('status', 'disewa')->count(),
    'pendapatan_bulan_ini' => Keuangan::where('kategori', 'Pemasukan')
        ->where('jenis', 'Rental')
        ->whereMonth('tanggal', now()->month)
        ->sum('nominal'),
    'rental_akan_berakhir' => Rental::where('status', 'aktif')
        ->whereBetween('tanggal_selesai', [now(), now()->addDays(7)])
        ->count(),
];
```

### 6.4 Report Generation

**Laporan Rental:**
```php
// Export Excel/PDF
Route::get('/rental/pdf', [RentalController::class, 'exportPdf']);

// Data yang di-export:
- List semua rental (filtered by status/date)
- Total pendapatan
- Kendaraan paling sering dirental
- Customer terbanyak
```

---

## 📊 RINGKASAN RELASI LENGKAP

```
┌─────────────────────────────────────────────────────────────────┐
│                       RENTAL ECOSYSTEM                           │
└─────────────────────────────────────────────────────────────────┘

                        ┌──────────┐
                        │ MEMBERS  │
                        │(Customer)│
                        └────┬─────┘
                             │ 1:N
                             ▼
    ┌────────────────────────────────────────────┐
    │              RENTALS (Booking)             │
    │  • no_rental (grouping)                    │
    │  • status (Pending/booking/aktif/selesai)  │
    │  • status_pembayaran (dp/lunas)            │
    └──┬─────────────┬─────────────┬────────────┘
       │             │             │
       │ 1:N         │ 1:N         │ 1:N
       ▼             ▼             ▼
  ┌──────────┐  ┌──────────┐  ┌──────────┐
  │KEUANGANS │  │BUKUBESARS│  │HISTORIES │
  │(Cashflow)│  │ (Ledger) │  │(Timeline)│
  └──────────┘  └──────────┘  └──────────┘
       ▲             ▲             ▲
       │             │             │
       │             │             │ polymorphic
       │             │             └─────────────┐
       │             │                           │
       │             │                    ┌──────┴──────┐
       │             │                    │ KENDARAANS  │
       └─────────────┴────────────────────│  (Stok)     │
                                          │ • status    │
                                          └─────────────┘
```

**Legend:**
- **1:N** = One-to-Many relationship
- **→** = Data flow direction
- **✅** = Action triggers entry
- **⭐** = Critical point

---

## 🔑 KEY TAKEAWAYS

1. **Booking Flow:**
   - Create (Pending) → Upload Bukti → Booking → Aktif → Selesai
   - Status kendaraan berubah **HANYA saat aktif/selesai**

2. **Cashflow Entry:**
   - Masuk ke `keuangans` & `bukubesars` **HANYA saat status → aktif**
   - Pelunasan (jika DP) masuk saat upload bukti_pelunasan

3. **Stok Management:**
   - Status kendaraan: `tersedia` → `disewa` (saat aktif) → `tersedia` (saat selesai)
   - Blocked dates untuk prevent double booking

4. **History Tracking:**
   - Polymorphic relation ke berbagai modul (rental/service/pajak/etc)
   - Timeline view untuk lihat semua aktivitas kendaraan

5. **Multi-Kendaraan Support:**
   - `no_rental` untuk grouping multiple kendaraan dalam 1 booking
   - Setiap kendaraan tetap punya entry terpisah di `rentals`

---

**Dokumentasi ini memberikan gambaran lengkap tentang:**
✅ Alur booking dari awal sampai akhir
✅ Kapan dan bagaimana data masuk ke cashflow
✅ Bagaimana stok kendaraan dikelola
✅ Bagaimana history tracking bekerja
✅ Semua relasi database yang terlibat

*Dokumen ini dapat digunakan sebagai referensi untuk development, testing, dan onboarding tim baru.*
