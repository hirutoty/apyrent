# 📊 ANALISIS LENGKAP ALUR BOOKING SYSTEM

> **Generated:** 2026-11-07  
> **Project:** APYRent2 - Rental Kendaraan  
> **Author:** System Analysis

---

## 📋 **TABLE OF CONTENTS**

1. [Database Schema & Relasi](#1-database-schema--relasi)
2. [Alur Booking Lengkap](#2-alur-booking-lengkap-create--selesai)
3. [Cashflow & Keuangan](#3-cashflow--keuangan)
4. [Stok Kendaraan](#4-stok-kendaraan-availability-tracking)
5. [History & Tracking](#5-history--tracking)
6. [Relasi Database](#6-relasi-database-entity-relationship)
7. [Flow Diagram](#7-flow-diagram-visual)
8. [Kesimpulan & Rekomendasi](#8-kesimpulan--rekomendasi)

---

## **1. DATABASE SCHEMA & RELASI**

### **Tabel Utama**

#### **`rentals` Table**
```sql
CREATE TABLE rentals (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    no_rental VARCHAR(50) NULL,                    -- NEW: Grouping multi-kendaraan (RNT-YYMM-0001)
    
    -- Foreign Keys
    user_id BIGINT NOT NULL,                       -- FK → users
    kendaraan_id BIGINT NOT NULL,                  -- FK → kendaraan
    member_id BIGINT NOT NULL,                     -- FK → member (pelanggan)
    
    -- Tanggal & Durasi
    tanggal_mulai DATETIME NOT NULL,
    tanggal_selesai DATETIME NULL,
    durasi_hari BIGINT NULL,
    durasi_bulan BIGINT NULL,
    durasi_tahun BIGINT NULL,                      -- NEW: Support rental tahunan
    
    -- Biaya
    biaya_dasar BIGINT DEFAULT 0,
    biaya_tambahan_total BIGINT DEFAULT 0,
    biaya_driver BIGINT DEFAULT 0,
    total_biaya BIGINT DEFAULT 0,
    
    -- Pembayaran
    metode_pembayaran ENUM('tunai','transfer') DEFAULT 'transfer',
    jenis_pembayaran ENUM('lunas','dp') DEFAULT 'lunas',
    nominal_dp BIGINT NULL,
    nominal_pelunasan BIGINT NULL,
    
    -- Bukti Pembayaran (File Paths)
    bukti_lunas VARCHAR(255) NULL,
    bukti_dp VARCHAR(255) NULL,
    bukti_pelunasan VARCHAR(255) NULL,
    
    -- Status Tracking
    status_pembayaran ENUM('belum_bayar','dp','lunas') DEFAULT 'belum_bayar',
    status ENUM('Pending','booking','aktif','selesai','batal') DEFAULT 'Pending',
    
    -- Driver & Dokumen
    nama_driver VARCHAR(255) NULL,
    kontak_driver VARCHAR(50) NULL,
    tujuan VARCHAR(255) NULL,
    tujuan_perjalanan ENUM('dalam_kota','luar_kota') NULL,
    alamat_pengantaran VARCHAR(255) NULL,
    alamat_penjemputan VARCHAR(255) NULL,
    kelayakan VARCHAR(255) NULL,                   -- Dokumen kelayakan
    invoice VARCHAR(255) NULL,                     -- Dokumen invoice
    
    -- Timestamps
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    INDEX idx_no_rental (no_rental),
    INDEX idx_kendaraan (kendaraan_id),
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_mulai, tanggal_selesai)
);
```

**Key Points:**
- `no_rental`: Grouping untuk multi-kendaraan booking (1 customer, N vehicles)
- `status`: Flow → Pending → booking → aktif → selesai / batal
- `status_pembayaran`: belum_bayar → dp/lunas
- Bukti bayar: 3 jenis file (lunas, dp, pelunasan)

---

#### **`kendaraan` Table**
```sql
CREATE TABLE kendaraan (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    -- Basic Info
    nopol VARCHAR(50) NOT NULL UNIQUE,
    merk VARCHAR(100) NOT NULL,
    tahun_pembuatan YEAR NULL,
    no_rangka VARCHAR(100) NULL,
    no_mesin VARCHAR(100) NULL,
    
    -- Pricing (⚠️ NAMING MISLEADING!)
    harga_sewa_per_hari BIGINT DEFAULT 0,         -- Harga per hari
    harga_sewa_per_jam BIGINT DEFAULT 0,          -- ⚠️ ACTUALLY: Harga per BULAN!
    
    -- Status Tracking
    status_kendaraan ENUM('tersedia','disewa','service','bermasalah') DEFAULT 'tersedia',
    status_service ENUM('aman','service') DEFAULT 'aman',
    
    -- Service Tracking
    kilometer_sekarang BIGINT DEFAULT 0,
    limit_km_service BIGINT DEFAULT 0,
    km_terakhir_service BIGINT DEFAULT 0,
    tanggal_terakhir_service DATE NULL,
    
    -- Timestamps
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,                     -- Soft delete support
    
    INDEX idx_status (status_kendaraan),
    INDEX idx_nopol (nopol)
);
```

**Key Points:**
- `status_kendaraan`: tersedia ↔ disewa (lifecycle dalam booking)
- ⚠️ **BUG NAMING:** `harga_sewa_per_jam` sebenarnya harga per BULAN!
- Support soft delete (kendaraan dihapus tapi rental history tetap ada)

---

#### **`keuangans` Table**
```sql
CREATE TABLE keuangans (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    tanggal DATE NOT NULL,
    reference VARCHAR(100) NULL,                   -- Kode jurnal: DP-123, PLS-456, FULL-789
    user_id BIGINT NULL,
    
    divisi VARCHAR(50) NULL,                       -- Divisi pencatat
    kategori VARCHAR(50) NOT NULL,                 -- Pemasukan/Pengeluaran/etc
    metode VARCHAR(50) NULL,                       -- Cash/Transfer
    keterangan TEXT NULL,
    
    -- Double Entry
    pemasukan DECIMAL(15,2) DEFAULT 0,
    pengeluaran DECIMAL(15,2) DEFAULT 0,
    saldo DECIMAL(15,2) DEFAULT 0,                 -- Running balance ← KEY!
    
    sumber VARCHAR(50) NULL,                       -- auto/manual
    
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    INDEX idx_reference (reference),
    INDEX idx_tanggal (tanggal),
    INDEX idx_kategori (kategori)
);
```

**Key Points:**
- `reference`: Unique code per transaksi (DP-xxx, PLS-xxx, FULL-xxx)
- `saldo`: Running balance (LOCK FOR UPDATE untuk concurrency)
- Setiap pembayaran rental → entry di sini

---

#### **`bukubesars` Table**
```sql
CREATE TABLE bukubesars (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    kode_jurnal VARCHAR(100) NULL,                 -- Sama dengan reference di keuangans
    transaksi VARCHAR(255) NULL,
    kategori ENUM('Pendapatan','Beban','Aktiva','Modal','Kewajiban') NULL,
    tanggal DATE NULL,
    
    -- Double Entry
    debit BIGINT DEFAULT 0,
    kredit BIGINT DEFAULT 0,
    saldo BIGINT DEFAULT 0,                        -- Running balance ← KEY!
    
    aktivitas VARCHAR(100) NULL,                   -- Operasi/Investasi/Financing
    keterangan TEXT NULL,
    
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    INDEX idx_kode_jurnal (kode_jurnal),
    INDEX idx_tanggal (tanggal),
    INDEX idx_kategori (kategori)
);
```

**Key Points:**
- Mirror dari `keuangans` untuk general ledger
- `kode_jurnal` = `keuangans.reference`
- Pendapatan rental → Kredit (debit = 0)

---

#### **`member` (Pelanggan) Table**
```sql
CREATE TABLE member (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    nama_pelanggan VARCHAR(255) NOT NULL,
    kontak_pelanggan VARCHAR(50) NULL,
    email_pelanggan VARCHAR(255) NULL,
    alamat TEXT NULL,
    jenis_pelanggan ENUM('perorangan','perusahaan') DEFAULT 'perorangan',
    
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    UNIQUE KEY unique_nama (nama_pelanggan)
);
```

---

## **2. ALUR BOOKING LENGKAP (CREATE → SELESAI)**

### **FASE 1: CREATE BOOKING** (`RentalController@store`)

#### **Input:**
```php
[
    // Data Pelanggan (1x)
    'nama_pelanggan' => 'PT ABC',
    'kontak_pelanggan' => '08123456789',
    'member_id' => null, // atau ID existing member
    
    // Data Rental (Multiple - Array)
    'kendaraan_id' => [1, 2, 3],
    'tanggal_mulai' => ['2026-11-10', '2026-11-10', '2026-11-15'],
    'tanggal_selesai' => ['2026-12-10', '2026-12-10', '2026-12-15'],
    'tipe_rental' => ['bulan', 'bulan', 'hari'],
    'durasi' => [1, 1, 5],
]
```

#### **Proses:**

1. **Prepare Member/Pelanggan**
   ```php
   if ($request->member_id) {
       $member = Pelanggan::findOrFail($request->member_id);
   } else {
       $member = Pelanggan::firstOrCreate(
           ['nama_pelanggan' => $request->nama_pelanggan],
           ['kontak_pelanggan' => $request->kontak_pelanggan, ...]
       );
   }
   ```

2. **Generate `no_rental`**
   ```php
   // Format: RNT-YYMM-0001
   $prefix = 'RNT-' . now()->format('ym') . '-';
   $lastRental = Rental::where('no_rental', 'like', $prefix . '%')
       ->orderByRaw('CAST(RIGHT(no_rental, 4) AS UNSIGNED) DESC')
       ->first();
   
   $nextNumber = $lastRental ? ((int) substr($lastRental->no_rental, -4)) + 1 : 1;
   $noRental = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
   // Result: RNT-2611-0001
   ```

3. **Loop Insert Semua Kendaraan**
   ```php
   foreach ($request->kendaraan_id as $index => $kendaraanId) {
       // ✅ Validasi: Cek bentrok tanggal
       $bentrok = Rental::where('kendaraan_id', $kendaraanId)
           ->whereNotIn('status', ['batal'])
           ->where(function($q) use ($tanggalMulai, $tanggalSelesai) {
               $q->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
                 ->orWhereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai])
                 ->orWhere(function($q2) use ($tanggalMulai, $tanggalSelesai) {
                     $q2->where('tanggal_mulai', '<=', $tanggalMulai)
                        ->where('tanggal_selesai', '>=', $tanggalSelesai);
                 });
           })
           ->exists();
       
       if ($bentrok) {
           throw new \Exception('Kendaraan sudah dibooking!');
       }
       
       // ✅ Hitung Biaya Dasar
       $biayaDasar = match($tipeRental) {
           'hari'  => $durasi * $kendaraan->harga_sewa_per_hari,
           'bulan' => $durasi * $kendaraan->harga_sewa_per_jam, // jam = bulan!
           'tahun' => $durasi * 12 * $kendaraan->harga_sewa_per_jam,
           default => 0,
       };
       
       // ✅ Insert Rental
       Rental::create([
           'no_rental' => $noRental,                  // SAMA untuk semua!
           'status' => 'booking',                     // Langsung booking
           'status_pembayaran' => 'belum_bayar',
           'biaya_dasar' => $biayaDasar,
           'total_biaya' => $biayaDasar,
           // ... fields lain
       ]);
       
       // ❌ TIDAK update status kendaraan (tetap 'tersedia')
   }
   ```

#### **Output:**
- ✅ N records rental masuk database (same `no_rental`)
- ✅ Status rental = `'booking'`
- ❌ Status kendaraan = `'tersedia'` (TETAP, belum `'disewa'`)
- ❌ Belum masuk `keuangans` atau `bukubesars`

#### **Side Effects:**
```
Database Changes:
├─ INSERT INTO rentals (N rows with same no_rental)
└─ ❌ NO change to kendaraan.status_kendaraan

External Effects:
└─ ❌ NO financial transaction recorded yet
```

---

### **FASE 2: UPLOAD PEMBAYARAN** (`RentalController@uploadBuktiTf`)

**⚠️ CATATAN:** Form CREATE yang lama ada upload bukti bayar, tapi **SEKARANG DIHILANGKAN**. Upload dilakukan di **DETAIL VIEW**.

#### **Skenario A: Upload Bukti Lunas**
```php
public function uploadBuktiTf(Request $request, $id) {
    $rental = Rental::findOrFail($id);
    
    if ($request->jenis_pembayaran == 'lunas') {
        // Upload file
        $rental->bukti_lunas = 'uploads/pembayaran/...';
        $rental->status_pembayaran = 'lunas';
        $rental->jenis_pembayaran = 'lunas';
        
        // ⚠️ CURRENT: Hanya update rental, TIDAK catat ke keuangan!
    }
    
    // Auto-booking jika dari Pending
    if ($rental->status === 'Pending') {
        $rental->status = 'booking';
    }
    
    $rental->save();
}
```

#### **Skenario B: Upload Bukti DP**
```php
if ($request->jenis_pembayaran == 'dp') {
    $rental->bukti_dp = 'uploads/pembayaran/...';
    $rental->nominal_dp = $request->nominal_dp;
    $rental->status_pembayaran = 'dp';
    
    // ⚠️ CURRENT: Hanya update rental, TIDAK catat ke keuangan!
}
```

#### **Side Effects (CURRENT):**
```
Database Changes:
├─ UPDATE rentals SET bukti_xxx, status_pembayaran, ...
└─ ❌ NO entry to keuangans

File System:
└─ ✅ File saved to public/uploads/pembayaran/

External Effects:
└─ ❌ NO financial transaction (PENDING IMPLEMENTATION)
```

---

### **FASE 3: UBAH STATUS → AKTIF** (`RentalController@updateStatus`)

#### **Trigger:**
- User klik tombol "Ubah ke Aktif" di modal status

#### **Validasi:**
```php
// ✅ Cek apakah sudah upload bukti bayar
$punyaBukti = $rental->bukti_lunas || $rental->bukti_dp || $rental->bukti_pelunasan;
if (!$punyaBukti) {
    // Tombol disabled di frontend
    return error('Upload bukti bayar dulu!');
}
```

#### **Proses:**
```php
public function updateStatus(Request $request, $id) {
    DB::transaction(function () use ($request, $id) {
        $rental = Rental::findOrFail($id);
        
        // Update rental status
        $rental->status = 'aktif';
        $rental->save();
        
        // ✅ Update status kendaraan ← KEY!
        $kendaraan = Kendaraan::find($rental->kendaraan_id);
        if ($kendaraan && $request->status === 'aktif') {
            $kendaraan->status_kendaraan = 'disewa'; // ← BARU DISINI!
            $kendaraan->save();
        }
    });
}
```

#### **Side Effects:**
```
Database Changes:
├─ UPDATE rentals SET status = 'aktif'
└─ UPDATE kendaraan SET status_kendaraan = 'disewa' ← KEY!

Inventory Changes:
└─ ✅ Kendaraan tidak tersedia untuk booking baru

External Effects:
└─ ❌ NO new financial transaction (already recorded in Phase 2)
```

---

### **FASE 4: PELUNASAN** (untuk rental DP) (`RentalController@pelunasan`)

#### **Trigger:**
- Rental dengan `jenis_pembayaran = 'dp'`
- User upload `bukti_pelunasan` + `nominal_pelunasan`

#### **Validasi:**
```php
$sudahBayar = $rental->nominal_dp ?? 0;
$sisa = $rental->total_biaya - $sudahBayar;

if ($request->nominal_pelunasan < $sisa) {
    return error('Nominal pelunasan kurang dari sisa tagihan');
}
```

#### **Proses:**
```php
public function pelunasan(Request $request, $id) {
    DB::beginTransaction();
    
    try {
        $rental = Rental::findOrFail($id);
        
        // Upload file
        $rental->bukti_pelunasan = 'uploads/pembayaran/...';
        $rental->nominal_pelunasan = $request->nominal_pelunasan;
        $rental->status_pembayaran = 'lunas';
        $rental->status = 'aktif'; // Auto-aktif!
        $rental->save();
        
        // ✅ Catat ke Keuangan
        $kodeJurnal = 'PLS-' . $rental->id;
        if (!Keuangan::where('reference', $kodeJurnal)->exists()) {
            $lastSaldo = (float) DB::table('keuangans')
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->value('saldo') ?? 0;
            
            Keuangan::create([
                'tanggal' => now()->toDateString(),
                'reference' => $kodeJurnal,
                'kategori' => 'Pemasukan',
                'pemasukan' => $request->nominal_pelunasan,
                'saldo' => $lastSaldo + $request->nominal_pelunasan,
                // ...
            ]);
        }
        
        // ✅ Catat ke Buku Besar
        if (!Bukubesar::where('kode_jurnal', $kodeJurnal)->exists()) {
            $saldoBBTerakhir = (float) DB::table('bukubesars')
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->value('saldo') ?? 0;
            
            Bukubesar::create([
                'kode_jurnal' => $kodeJurnal,
                'kategori' => 'Pendapatan',
                'kredit' => $request->nominal_pelunasan,
                'saldo' => $saldoBBTerakhir + $request->nominal_pelunasan,
                // ...
            ]);
        }
        
        DB::commit();
    } catch (\Exception $e) {
        DB::rollback();
        throw $e;
    }
}
```

#### **Side Effects:**
```
Database Changes:
├─ UPDATE rentals SET bukti_pelunasan, status_pembayaran='lunas', status='aktif'
├─ INSERT INTO keuangans (reference='PLS-xxx', pemasukan=...)
└─ INSERT INTO bukubesars (kode_jurnal='PLS-xxx', kredit=...)

Financial Impact:
├─ ✅ Running saldo bertambah (keuangans & bukubesars)
└─ ✅ Transaksi tercatat untuk audit

Rental Status:
└─ ✅ Auto-aktif (tidak perlu ubah status manual lagi)
```

---

### **FASE 5: UBAH STATUS → SELESAI** (`RentalController@updateStatus`)

#### **Trigger:**
- User klik tombol "Ubah ke Selesai" di modal status

#### **✅ VALIDASI PENTING:**
```php
if ($request->status === 'selesai' && $rental->status === 'aktif') {
    // Cek apakah rental pakai DP
    $pakaiDP = ($rental->jenis_pembayaran === 'dp' || $rental->bukti_dp) 
               && !$rental->bukti_lunas;
    
    if ($pakaiDP && !$rental->bukti_pelunasan) {
        throw new \Exception('Rental ini masih DP. Upload pelunasan dulu!');
    }
}
```

**⚠️ Rental DP TIDAK BISA selesai sebelum upload pelunasan!**

#### **Proses:**
```php
DB::transaction(function () use ($request, $id) {
    $rental = Rental::findOrFail($id);
    
    // Update rental status
    $rental->status = 'selesai';
    $rental->save();
    
    // ✅ Kembalikan kendaraan
    $kendaraan = Kendaraan::find($rental->kendaraan_id);
    if ($kendaraan && in_array($request->status, ['selesai', 'batal'])) {
        $kendaraan->status_kendaraan = 'tersedia'; // ← KEMBALI!
        $kendaraan->save();
    }
    
    // ❌ JANGAN catat ke keuangan lagi (sudah dicatat sebelumnya)
});
```

#### **Side Effects:**
```
Database Changes:
├─ UPDATE rentals SET status = 'selesai'
└─ UPDATE kendaraan SET status_kendaraan = 'tersedia' ← KEY!

Inventory Changes:
└─ ✅ Kendaraan kembali tersedia untuk booking baru

External Effects:
└─ ❌ NO new financial transaction (already recorded)
```

---

### **FASE 6: BATAL** (`RentalController@updateStatus`)

#### **Proses:**
```php
$rental->status = 'batal';
$rental->save();

$kendaraan->status_kendaraan = 'tersedia';
$kendaraan->save();
```

#### **⚠️ CATATAN PENTING:**
- Uang yang sudah masuk **TIDAK dikembalikan** (no refund logic)
- Transaksi di `keuangans` dan `bukubesars` **TETAP ADA** (tidak dihapus/reversed)
- Ini bisa jadi masalah jika ada pembatalan setelah bayar

#### **Side Effects:**
```
Database Changes:
├─ UPDATE rentals SET status = 'batal'
└─ UPDATE kendaraan SET status_kendaraan = 'tersedia'

Financial Impact:
└─ ⚠️ Transaksi tetap ada (NO refund/reversal)

Inventory Changes:
└─ ✅ Kendaraan kembali tersedia
```

---

## **3. CASHFLOW & KEUANGAN**

### **Kapan Transaksi Masuk Keuangans?**

| **Waktu** | **Kode Jurnal** | **Nominal** | **Kategori** | **Status** |
|-----------|-----------------|-------------|--------------|------------|
| Upload bukti lunas | `FULL-{id}` | `total_biaya` | Pemasukan | ⚠️ PENDING |
| Upload bukti DP | `DP-{id}` | `nominal_dp` | Pemasukan | ⚠️ PENDING |
| Upload pelunasan | `PLS-{id}` | `nominal_pelunasan` | Pemasukan | ✅ IMPLEMENTED |

**⚠️ PENDING IMPLEMENTATION:**
- Method `uploadBuktiTf()` belum catat ke `keuangans` & `bukubesars`
- Hanya method `pelunasan()` yang sudah implement financial recording

### **Running Saldo Mechanism:**

```php
// ✅ Prevent race condition dengan LOCK FOR UPDATE
$lastSaldo = DB::table('keuangans')
    ->lockForUpdate()
    ->orderBy('id', 'desc')
    ->value('saldo') ?? 0;

Keuangan::create([
    'reference' => $kodeJurnal,
    'pemasukan' => $nominal,
    'pengeluaran' => 0,
    'saldo' => $lastSaldo + $nominal, // Running balance
    'sumber' => 'auto',
]);

// Mirror to Bukubesar
$saldoBBTerakhir = DB::table('bukubesars')
    ->lockForUpdate()
    ->orderBy('id', 'desc')
    ->value('saldo') ?? 0;

Bukubesar::create([
    'kode_jurnal' => $kodeJurnal,
    'kategori' => 'Pendapatan',
    'debit' => 0,
    'kredit' => $nominal,
    'saldo' => $saldoBBTerakhir + $nominal,
]);
```

### **Kode Jurnal Format:**

```
DP-{rental_id}      → Down Payment
PLS-{rental_id}     → Pelunasan
FULL-{rental_id}    → Full Payment (Lunas)
```

### **Double Entry Bookkeeping:**

Setiap transaksi masuk `keuangans` **JUGA** masuk `bukubesars`:

```
Keuangans:
├─ reference: "PLS-123"
├─ pemasukan: 5,000,000
└─ saldo: 10,000,000

Bukubesars:
├─ kode_jurnal: "PLS-123"  ← SAME!
├─ kredit: 5,000,000
└─ saldo: 10,000,000
```

---

## **4. STOK KENDARAAN (AVAILABILITY TRACKING)**

### **Status Kendaraan Enum:**
```sql
status_kendaraan ENUM('tersedia', 'disewa', 'service', 'bermasalah')
```

### **Timeline Status Kendaraan:**

| **Fase Rental** | **Status Kendaraan** | **Availability** |
|-----------------|----------------------|------------------|
| CREATE booking | `tersedia` ← TETAP! | ⚠️ Available but blocked by dates |
| Upload bayar | `tersedia` ← TETAP! | ⚠️ Available but blocked by dates |
| Ubah status → aktif | `disewa` ← KEY! | ❌ Unavailable |
| Rental aktif | `disewa` | ❌ Unavailable |
| Ubah status → selesai | `tersedia` ← KEMBALI! | ✅ Available |
| Ubah status → batal | `tersedia` ← KEMBALI! | ✅ Available |

### **⚠️ EDGE CASE:**
Kendaraan dengan status `'tersedia'` **BISA** punya booking aktif!

**Reason:** Status kendaraan hanya berubah jadi `'disewa'` saat rental `'aktif'`, tapi tanggal sudah di-block sejak create.

**Implication:** Cek availability **TIDAK BISA** hanya dari `status_kendaraan`. Harus cek `rentals` table juga!

### **Conflict Detection Logic:**

```php
// ✅ Cek apakah kendaraan sudah dibooking di tanggal tertentu
$bentrok = Rental::where('kendaraan_id', $kendaraanId)
    ->whereNotIn('status', ['batal'])  // Exclude canceled rentals
    ->where(function($q) use ($tanggalMulai, $tanggalSelesai) {
        // Case 1: Start date dalam range booking lain
        $q->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
        // Case 2: End date dalam range booking lain
          ->orWhereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai])
        // Case 3: Range baru "wrap around" booking lain
          ->orWhere(function($q2) use ($tanggalMulai, $tanggalSelesai) {
              $q2->where('tanggal_mulai', '<=', $tanggalMulai)
                 ->where('tanggal_selesai', '>=', $tanggalSelesai);
          });
    })
    ->exists();
```

**Visual Representation:**
```
Existing Booking: [====|====|====|====]
                      10   15   20   25

Case 1: Start dalam range
New Request:          [====|====]
                         12   18     ❌ CONFLICT

Case 2: End dalam range
New Request:    [====|====]
                   8   12           ❌ CONFLICT

Case 3: Wrap around
New Request:   [====|====|====|====|====]
                  8   12   18   22   28  ❌ CONFLICT

Case 4: No overlap
New Request:                        [====]
                                      26   30  ✅ OK
```

### **Blocked Dates for Frontend:**

Controller generates array untuk Flatpickr:

```php
// In RentalController@index
$bookedDates = [];
$allRentals = Rental::whereNotIn('status', ['batal'])->get();

foreach ($allRentals as $rental) {
    $kendaraanId = $rental->kendaraan_id;
    if (!isset($bookedDates[$kendaraanId])) {
        $bookedDates[$kendaraanId] = [];
    }
    
    $bookedDates[$kendaraanId][] = [
        'mulai' => $rental->tanggal_mulai,
        'selesai' => $rental->tanggal_selesai,
    ];
}

// Pass to view
return view('admin.rental.index', compact('bookedDates'));
```

**JavaScript Usage:**
```javascript
// Format data dari backend
const bookedDates = @json($bookedDates);
// Result:
{
    "1": [
        {"mulai": "2026-11-10", "selesai": "2026-11-20"},
        {"mulai": "2026-12-01", "selesai": "2026-12-10"}
    ],
    "2": [...]
}

// Apply ke Flatpickr
flatpickr("#tanggalMulai", {
    disable: getDisabledRanges(selectedKendaraanId),
    onDayCreate: function(dObj, dStr, fp, dayElem) {
        // Visual feedback untuk blocked dates
        if (isDateBlocked(dayElem.dateObj)) {
            dayElem.classList.add('blocked-date');
            dayElem.title = 'Tanggal sudah dipesan';
        }
    }
});
```

---

## **5. HISTORY & TRACKING**

### **❌ TIDAK ADA TABEL HISTORY!**

**Finding:** Tidak ada mechanism untuk track perubahan status rental.

**Missing Tables:**
- ❌ `rental_history` table
- ❌ `rental_audit` table
- ❌ `rental_status_log` table

**Available Tracking (Limited):**
```sql
-- Only in rentals table:
created_at  → Kapan rental dibuat
updated_at  → Kapan terakhir diubah (tapi tidak tahu detail perubahannya)
```

### **⚠️ IMPLIKASI:**

1. **No Audit Trail:**
   - Tidak tahu siapa yang ubah status
   - Tidak tahu kapan status berubah
   - Tidak tahu alasan perubahan

2. **No Rollback:**
   - Tidak bisa undo status changes
   - Tidak bisa restore ke state sebelumnya

3. **Limited Reporting:**
   - Tidak bisa laporan "Berapa lama rental di status booking?"
   - Tidak bisa analisis "Siapa yang sering batalkan rental?"

4. **Debugging Sulit:**
   - Jika ada masalah, tidak ada log untuk trace

### **Workaround (Existing):**

1. **Laravel Log (`storage/logs/laravel.log`):**
   ```
   [2026-11-07 10:30:45] local.INFO: Rental #123 status changed to aktif by User #5
   ```
   - ⚠️ Not structured, hard to query
   - ⚠️ Log rotation bisa hapus history lama

2. **Database Timestamps:**
   ```sql
   SELECT id, status, updated_at FROM rentals WHERE id = 123;
   ```
   - ✅ Tahu kapan terakhir diubah
   - ❌ Tidak tahu apa yang berubah

3. **Manual Notes:**
   - Field `keterangan` di rentals table (if exist)
   - User bisa tulis manual notes

---

## **6. RELASI DATABASE (ENTITY RELATIONSHIP)**

```
                    ┌─────────────┐
                    │   users     │
                    │             │
                    └──────┬──────┘
                           │ created_by
                           │
                  ┌────────┴────────┐
                  │                 │
          ┌───────▼────────┐  ┌─────▼──────┐
          │   keuangans    │  │ bukubesars │
          │                │  │            │
          │ reference      │  │ kode_jurnal│
          │ pemasukan      │  │ debit      │
          │ pengeluaran    │  │ kredit     │
          │ saldo          │  │ saldo      │
          └────────▲───────┘  └─────▲──────┘
                   │                 │
                   │ triggered_by    │
                   │                 │
                   │                 │
              ┌────┴─────────────────┘
              │
        ┌─────┴──────┐
        │  rentals   │
        │            │
        │ no_rental  │◄────┐ grouping
        │ status     │     │ (same no_rental)
        │ status_    │     │
        │ pembayaran │     │
        └──┬──────┬──┘     │
           │      │        │
           │      │        │
   ┌───────▼──┐ ┌▼────────┴─────┐
   │kendaraan │ │    member      │
   │          │ │  (pelanggan)   │
   │ status_  │ │                │
   │kendaraan │ │ nama_pelanggan │
   │          │ │ kontak         │
   │ harga_   │ │ jenis          │
   │ sewa_*   │ │                │
   └──────────┘ └────────────────┘
```

### **Relasi Details:**

1. **Rental → Kendaraan (N:1)**
   ```php
   // In Rental model
   public function kendaraan() {
       return $this->belongsTo(Kendaraan::class)->withTrashed();
   }
   ```
   - ✅ Support soft-deleted kendaraan
   - Rental history tetap ada meskipun kendaraan dihapus

2. **Rental → Member/Pelanggan (N:1)**
   ```php
   public function member() {
       return $this->belongsTo(Pelanggan::class);
   }
   ```

3. **Rental → User (N:1)**
   ```php
   public function user() {
       return $this->belongsTo(User::class);
   }
   ```
   - User yang create rental

4. **Rental → BiayaTambahan (N:N)**
   ```php
   public function biayaTambahans() {
       return $this->belongsToMany(BiayaTambahan::class, 'rental_biaya_tambahan')
           ->withPivot('jumlah', 'subtotal');
   }
   ```

5. **Kendaraan → Rentals (1:N)**
   ```php
   // In Kendaraan model
   public function rentals() {
       return $this->hasMany(Rental::class);
   }
   ```

6. **Keuangan → User (N:1)**
   ```php
   public function user() {
       return $this->belongsTo(User::class);
   }
   ```
   - User yang catat transaksi

---

## **7. FLOW DIAGRAM (VISUAL)**

```
┌─────────────────────────────────────────────────────────────────┐
│                     BOOKING FLOW (MULTI-KENDARAAN)              │
└─────────────────────────────────────────────────────────────────┘

START
  │
  ▼
┌───────────────────┐
│  USER INPUT       │
│  - Pelanggan      │ ◄─── 1x
│  - Kendaraan[]    │ ◄─── Multiple (N kendaraan)
│  - Tanggal[]      │
│  - Durasi[]       │
└────────┬──────────┘
         │
         ▼
┌───────────────────┐
│  VALIDATE INPUT   │
│  - Check conflicts│ ◄─── Per kendaraan
│  - Check dates    │
└────────┬──────────┘
         │
         ├─── ❌ Conflict? → ERROR & STOP
         │
         ▼ ✅ OK
┌───────────────────┐
│ PREPARE MEMBER    │
│ firstOrCreate()   │
└────────┬──────────┘
         │
         ▼
┌───────────────────┐
│ GENERATE          │
│ no_rental         │ ◄─── RNT-YYMM-0001
│ (auto-increment)  │
└────────┬──────────┘
         │
         ▼
┌───────────────────┐
│ LOOP KENDARAAN    │ ◄─── FOR EACH kendaraan in array
│                   │
│ ┌───────────────┐ │
│ │ Calculate     │ │
│ │ biaya_dasar   │ │
│ └───────────────┘ │
│         │         │
│         ▼         │
│ ┌───────────────┐ │
│ │ INSERT rental │ │ ◄─── same no_rental
│ │ status=booking│ │
│ └───────────────┘ │
└────────┬──────────┘
         │
         ▼
    ┌────────────────────────┐
    │ DATABASE STATE         │
    ├────────────────────────┤
    │ rentals: N records     │
    │ ├─ no_rental: SAME     │
    │ ├─ status: 'booking'   │
    │ └─ status_kendaraan:   │
    │    'tersedia' (TETAP!) │
    ├────────────────────────┤
    │ keuangans: NO CHANGE   │
    │ bukubesars: NO CHANGE  │
    └────────┬───────────────┘
             │
             ▼
    ┌─────────────────┐
    │ USER GOES TO    │
    │ DETAIL VIEW     │
    └────────┬────────┘
             │
             ▼
    ┌─────────────────┐
    │ UPLOAD BUKTI    │
    │ PEMBAYARAN      │
    │ (per rental)    │
    └────────┬────────┘
             │
      ┌──────┴──────┐
      │             │
      ▼ Lunas       ▼ DP
┌─────────────┐ ┌──────────────┐
│bukti_lunas  │ │bukti_dp      │
│             │ │+ nominal_dp  │
└─────┬───────┘ └──────┬───────┘
      │                │
      └────────┬───────┘
               │
               ▼
    ┌──────────────────────┐
    │ ⚠️ PENDING           │
    │ Should catat ke:     │
    │ - keuangans          │
    │ - bukubesars         │
    │ (NOT IMPLEMENTED)    │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ USER CHANGES STATUS  │
    │ booking → aktif      │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ UPDATE KENDARAAN     │
    │ status = 'disewa'    │ ◄─── KEY!
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ RENTAL AKTIF         │
    │ Kendaraan sedang     │
    │ dipakai customer     │
    └──────────┬───────────┘
               │
               │ (Jika DP)
               ▼
    ┌──────────────────────┐
    │ UPLOAD PELUNASAN     │
    │ + nominal_pelunasan  │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ ✅ CATAT KEUANGAN    │
    │ reference='PLS-xxx'  │
    │ + bukubesars         │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ AUTO STATUS AKTIF    │
    │ + lunas              │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ USER CHANGES STATUS  │
    │ aktif → selesai      │
    └──────────┬───────────┘
               │
               ├─── ❌ DP belum lunas? → ERROR
               │
               ▼ ✅ OK
    ┌──────────────────────┐
    │ UPDATE KENDARAAN     │
    │ status = 'tersedia'  │ ◄─── KEMBALI!
    └──────────┬───────────┘
               │
               ▼
             DONE
```

---

## **8. KESIMPULAN & REKOMENDASI**

### **✅ YANG SUDAH BENAR**

1. **Multi-Kendaraan Support**
   - ✅ `no_rental` grouping implemented
   - ✅ Loop insert dengan validasi conflict per kendaraan
   - ✅ Auto-generate format `RNT-YYMM-0001`

2. **Status Flow Kendaraan**
   - ✅ CREATE: kendaraan tetap `tersedia`
   - ✅ AKTIF: kendaraan jadi `disewa`
   - ✅ SELESAI: kendaraan kembali `tersedia`

3. **Conflict Detection**
   - ✅ Comprehensive date range validation
   - ✅ Exclude canceled rentals
   - ✅ Handle 3 overlap cases

4. **Financial Recording (Partial)**
   - ✅ Method `pelunasan()` catat ke Keuangan & Bukubesar
   - ✅ Running saldo dengan LOCK FOR UPDATE
   - ✅ Double-entry bookkeeping

5. **Validation**
   - ✅ Cek pelunasan sebelum status selesai (untuk DP)
   - ✅ Frontend date blocking with Flatpickr

---

### **⚠️ YANG PERLU DIPERBAIKI**

#### **1. Method `uploadBuktiTf()` - HIGH PRIORITY**

**Problem:**
```php
// CURRENT: Hanya update rental, tidak catat keuangan
$rental->bukti_lunas = '...';
$rental->status_pembayaran = 'lunas';
$rental->save();
// ❌ NO Keuangan::create()
// ❌ NO Bukubesar::create()
```

**Solution:**
```php
public function uploadBuktiTf(Request $request, $id) {
    DB::beginTransaction();
    try {
        $rental = Rental::findOrFail($id);
        
        // Upload file
        $rental->bukti_lunas = '...';
        $rental->status_pembayaran = 'lunas';
        $rental->save();
        
        // ✅ ADD: Catat ke Keuangan
        $kodeJurnal = 'FULL-' . $rental->id;
        if (!Keuangan::where('reference', $kodeJurnal)->exists()) {
            $lastSaldo = DB::table('keuangans')->lockForUpdate()
                ->orderBy('id', 'desc')->value('saldo') ?? 0;
            
            Keuangan::create([
                'reference' => $kodeJurnal,
                'pemasukan' => $rental->total_biaya,
                'saldo' => $lastSaldo + $rental->total_biaya,
                // ...
            ]);
        }
        
        // ✅ ADD: Catat ke Bukubesar
        // ... (similar pattern)
        
        DB::commit();
    } catch (\Exception $e) {
        DB::rollback();
        throw $e;
    }
}
```

**Impact:** HIGH (financial data integrity)

---

#### **2. Naming Bug - MEDIUM PRIORITY**

**Problem:**
```sql
-- Misleading column name!
harga_sewa_per_jam BIGINT  -- ❌ Actually: harga per BULAN
```

**Usage:**
```php
// In calculation:
'bulan' => $durasi * $kendaraan->harga_sewa_per_jam, // Confusing!
'tahun' => $durasi * 12 * $kendaraan->harga_sewa_per_jam,
```

**Solution:**
```sql
-- Option 1: Rename column (breaking change)
ALTER TABLE kendaraan 
CHANGE COLUMN harga_sewa_per_jam harga_sewa_per_bulan BIGINT;

-- Option 2: Add alias in model (non-breaking)
protected $appends = ['harga_sewa_per_bulan'];

public function getHargaSewaPerBulanAttribute() {
    return $this->harga_sewa_per_jam;
}
```

**Recommended:** Option 1 (rename) untuk clarity jangka panjang

**Impact:** MEDIUM (code readability, future maintenance)

---

#### **3. History/Audit Trail - LOW-MEDIUM PRIORITY**

**Problem:**
- ❌ No status change tracking
- ❌ No audit trail
- ❌ Can't answer "Who changed status?" or "When?"

**Solution:**
```sql
CREATE TABLE rental_history (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    rental_id BIGINT NOT NULL,
    
    -- Change tracking
    field_changed VARCHAR(50) NOT NULL,
    value_before TEXT NULL,
    value_after TEXT NULL,
    
    -- Audit
    changed_by BIGINT NULL,  -- user_id
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Context
    notes TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    
    FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_rental (rental_id),
    INDEX idx_changed_at (changed_at)
);
```

**Trigger Implementation:**
```php
// In RentalController methods, add:
RentalHistory::create([
    'rental_id' => $rental->id,
    'field_changed' => 'status',
    'value_before' => $rental->getOriginal('status'),
    'value_after' => $request->status,
    'changed_by' => auth()->id(),
    'notes' => $request->notes ?? null,
    'ip_address' => request()->ip(),
]);
```

**Impact:** LOW-MEDIUM (nice to have, helps debugging)

---

#### **4. Refund Mechanism - LOW PRIORITY**

**Problem:**
```php
// Status batal → kendaraan tersedia
// Tapi uang TIDAK dikembalikan!
$rental->status = 'batal';
$kendaraan->status_kendaraan = 'tersedia';
// ❌ NO refund to customer
// ❌ NO reversal in keuangans
```

**Solution:**
```php
public function cancel(Request $request, $id) {
    $request->validate([
        'reason' => 'required|string',
        'refund_amount' => 'nullable|numeric|min:0',
    ]);
    
    DB::beginTransaction();
    try {
        $rental = Rental::findOrFail($id);
        
        // Cancel rental
        $rental->status = 'batal';
        $rental->cancel_reason = $request->reason;
        $rental->save();
        
        // Release kendaraan
        $kendaraan = Kendaraan::find($rental->kendaraan_id);
        $kendaraan->status_kendaraan = 'tersedia';
        $kendaraan->save();
        
        // ✅ Refund (if applicable)
        if ($request->refund_amount > 0) {
            $kodeJurnal = 'RFD-' . $rental->id;
            
            // Catat pengeluaran (refund)
            $lastSaldo = DB::table('keuangans')->lockForUpdate()
                ->orderBy('id', 'desc')->value('saldo') ?? 0;
            
            Keuangan::create([
                'reference' => $kodeJurnal,
                'kategori' => 'Pengeluaran',
                'pengeluaran' => $request->refund_amount,
                'saldo' => $lastSaldo - $request->refund_amount,
                'keterangan' => 'Refund pembatalan rental #' . $rental->id,
                // ...
            ]);
            
            // Mirror to Bukubesar
            // ...
        }
        
        DB::commit();
    } catch (\Exception $e) {
        DB::rollback();
        throw $e;
    }
}
```

**Impact:** LOW (business rule dependent)

---

#### **5. Multi-Kendaraan Form UI - HIGH PRIORITY (Next Phase)**

**Status:** ⏳ PENDING IMPLEMENTATION

**Requirements:**
- ✅ Dynamic rows (add/remove kendaraan)
- ✅ Datepicker per row with blocked dates
- ✅ Auto-calculate tanggal selesai & biaya
- ✅ Prevent duplicate kendaraan selection

**Implementation Plan:**
```javascript
// Dynamic row management
let kendaraanRows = [];

function addKendaraanRow() {
    const rowId = Date.now();
    const template = `
        <div class="kendaraan-row" data-row-id="${rowId}">
            <select name="kendaraan_id[]" onchange="updateDatePicker(${rowId})">
                <option value="">-- Pilih Kendaraan --</option>
                ${getAvailableKendaraan()}
            </select>
            <input type="text" name="tanggal_mulai[]" 
                   id="tanggal_mulai_${rowId}" 
                   class="datepicker">
            <!-- ... other fields ... -->
            <button type="button" onclick="removeRow(${rowId})">
                Hapus
            </button>
        </div>
    `;
    
    $('#kendaraan-container').append(template);
    initDatePicker(rowId);
}

function updateDatePicker(rowId) {
    const kendaraanId = $(`[data-row-id="${rowId}"] select[name="kendaraan_id[]"]`).val();
    const disabledRanges = bookedDates[kendaraanId] || [];
    
    flatpickr(`#tanggal_mulai_${rowId}`, {
        disable: disabledRanges,
        onChange: (selectedDates) => {
            calculateEndDate(rowId, selectedDates[0]);
        }
    });
}
```

---

### **🎯 PRIORITY MATRIX**

| Priority | Task | Impact | Effort | Status |
|----------|------|--------|--------|--------|
| 🔴 HIGH | Fix `uploadBuktiTf()` financial recording | Financial integrity | Medium | ⏳ Pending |
| 🔴 HIGH | Multi-kendaraan form UI | User experience | High | ⏳ Pending |
| 🟡 MEDIUM | Rename `harga_sewa_per_jam` | Code clarity | Low | ⏳ Pending |
| 🟡 MEDIUM | Add history/audit table | Debugging/audit | Medium | 💡 Nice to have |
| 🟢 LOW | Refund mechanism | Business rule | Medium | 💡 Future |

---

### **📝 TECHNICAL DEBT**

1. **File `rental/index.blade.php` TOO LARGE**
   - Current: ~5000+ lines
   - Recommendation: Split into partials
     - `_modal_create.blade.php`
     - `_table.blade.php`
     - `_scripts.blade.php`

2. **Inconsistent Naming**
   - `harga_sewa_per_jam` (actually per bulan)
   - `status_pembayaran` vs `jenis_pembayaran` (confusing difference)

3. **No Unit Tests**
   - Critical logic like conflict detection has no tests
   - Financial calculations not tested

4. **SQL Injection Risk (Minor)**
   - `orderByRaw('CAST(RIGHT(no_rental, 4) AS UNSIGNED) DESC')`
   - Currently safe but fragile

---

### **🚀 RECOMMENDED IMPLEMENTATION ORDER**

#### **Phase 1: Critical Fixes (Week 1)**
1. ✅ Fix `uploadBuktiTf()` → catat ke Keuangan/Bukubesar
2. ✅ Test financial flow end-to-end
3. ✅ Add validation to prevent financial data corruption

#### **Phase 2: UI Enhancement (Week 2)**
1. ✅ Build multi-kendaraan form with dynamic rows
2. ✅ Implement date blocking per kendaraan
3. ✅ Add real-time price calculation
4. ✅ Prevent duplicate kendaraan selection

#### **Phase 3: Data Quality (Week 3)**
1. ✅ Rename `harga_sewa_per_jam` → `harga_sewa_per_bulan`
2. ✅ Update all references
3. ✅ Run migration on production (scheduled downtime)

#### **Phase 4: Observability (Week 4+)**
1. ✅ Create `rental_history` table
2. ✅ Add history logging to all status changes
3. ✅ Build audit log viewer in admin panel

#### **Phase 5: Business Logic (Future)**
1. ✅ Implement refund mechanism
2. ✅ Add cancellation fee calculation
3. ✅ Build customer notification system

---

## **📊 METRICS & MONITORING**

### **Recommended Metrics to Track:**

1. **Booking Metrics:**
   - Total bookings per month
   - Average booking duration
   - Multi-kendaraan booking rate (%)

2. **Financial Metrics:**
   - Total revenue per month
   - DP vs Full payment ratio
   - Average pelunasan time (days)

3. **Operational Metrics:**
   - Kendaraan utilization rate (%)
   - Average booking → aktif time
   - Cancellation rate (%)

4. **Data Quality Metrics:**
   - Rentals without keuangan entry (should be 0)
   - Orphaned financial entries
   - Status inconsistencies

### **Query Examples:**

```sql
-- Revenue by month
SELECT 
    DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
    SUM(pemasukan) AS total_revenue
FROM keuangans
WHERE kategori = 'Pemasukan'
  AND reference LIKE 'PLS-%'
     OR reference LIKE 'FULL-%'
GROUP BY bulan
ORDER BY bulan DESC;

-- Kendaraan utilization
SELECT 
    k.nopol,
    k.merk,
    COUNT(r.id) AS total_bookings,
    SUM(DATEDIFF(r.tanggal_selesai, r.tanggal_mulai)) AS total_days_rented,
    ROUND(
        SUM(DATEDIFF(r.tanggal_selesai, r.tanggal_mulai)) / 
        DATEDIFF(NOW(), DATE_SUB(NOW(), INTERVAL 1 YEAR)) * 100, 
        2
    ) AS utilization_pct
FROM kendaraan k
LEFT JOIN rentals r ON k.id = r.kendaraan_id
    AND r.status IN ('aktif', 'selesai')
    AND r.tanggal_mulai >= DATE_SUB(NOW(), INTERVAL 1 YEAR)
GROUP BY k.id
ORDER BY utilization_pct DESC;

-- Financial integrity check
SELECT 
    r.id AS rental_id,
    r.no_rental,
    r.status,
    r.status_pembayaran,
    CASE 
        WHEN k.id IS NULL THEN 'Missing keuangan entry'
        WHEN b.id IS NULL THEN 'Missing bukubesar entry'
        ELSE 'OK'
    END AS status_check
FROM rentals r
LEFT JOIN keuangans k ON k.reference IN (
    CONCAT('DP-', r.id),
    CONCAT('PLS-', r.id),
    CONCAT('FULL-', r.id)
)
LEFT JOIN bukubesars b ON b.kode_jurnal = k.reference
WHERE r.status_pembayaran IN ('dp', 'lunas')
  AND (k.id IS NULL OR b.id IS NULL);
```

---

## **🔐 SECURITY CONSIDERATIONS**

1. **File Upload Security:**
   ```php
   // Current: Direct move to public folder
   $file->move(public_path('uploads/pembayaran'), $filename);
   
   // Recommendation: Add validation
   $request->validate([
       'bukti_lunas' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB
   ]);
   
   // Recommendation: Store outside public
   Storage::disk('private')->put('pembayaran/' . $filename, file_get_contents($file));
   ```

2. **SQL Injection Prevention:**
   ```php
   // Current (risky):
   ->orderByRaw('CAST(RIGHT(no_rental, 4) AS UNSIGNED) DESC')
   
   // Better:
   ->orderByRaw('CAST(SUBSTRING(no_rental, -4) AS UNSIGNED) DESC')
   // Or use query builder methods
   ```

3. **Authorization:**
   ```php
   // Add policy checks
   public function updateStatus(Request $request, $id) {
       $rental = Rental::findOrFail($id);
       
       // ✅ Add authorization
       $this->authorize('update-status', $rental);
       
       // ... rest of code
   }
   ```

4. **Rate Limiting:**
   ```php
   // In routes/web.php
   Route::middleware(['throttle:10,1'])->group(function () {
       Route::post('rental', [RentalController::class, 'store']);
   });
   ```

---

## **📚 GLOSSARY**

| Term | Definition |
|------|------------|
| `no_rental` | Unique identifier for grouping multiple kendaraan in one booking (format: RNT-YYMM-0001) |
| `status` (rental) | Lifecycle state: Pending → booking → aktif → selesai / batal |
| `status_kendaraan` | Availability state: tersedia ↔ disewa ↔ service ↔ bermasalah |
| `status_pembayaran` | Payment state: belum_bayar → dp / lunas |
| `jenis_pembayaran` | Payment type: lunas (full) / dp (down payment) |
| Conflict Detection | Logic to prevent double-booking of same kendaraan on overlapping dates |
| Running Balance | Cumulative saldo that updates with each transaction |
| Kode Jurnal | Unique transaction code (DP-xxx, PLS-xxx, FULL-xxx) |
| Pelunasan | Final payment to complete a DP rental |

---

## **🤝 CONTRIBUTORS**

- **Analysis by:** AI System Analysis
- **Reviewed by:** [Pending]
- **Approved by:** [Pending]

---

## **📅 CHANGELOG**

| Date | Version | Changes |
|------|---------|---------|
| 2026-11-07 | 1.0 | Initial analysis document created |

---

**END OF DOCUMENT**
