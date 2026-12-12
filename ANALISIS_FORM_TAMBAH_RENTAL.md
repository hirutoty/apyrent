# ANALISIS FORM TAMBAH RENTAL MULTI-VEHICLE

**File**: `resources/views/admin/rental/_form_multi_vehicle.blade.php`  
**Tanggal Analisis**: 12 Desember 2026  
**Versi Form**: 2026-11-26 17:15:00

---

## 🎯 OVERVIEW

Form ini adalah **form tambah rental multi-vehicle** yang sangat kompleks dengan fitur:
- Support multiple kendaraan dalam 1 booking
- Dynamic form (tambah/hapus kendaraan)
- Auto-calculate biaya, PPN, PPH
- Support rental harian, bulanan, tahunan
- Support lepas kunci atau dengan sopir
- Input kendaraan manual (untuk kendaraan yang belum ada di database)
- Validation dan date picker dengan booked dates

---

## 📋 STRUKTUR FORM

### SECTION 1: DATA PELANGGAN (Single)
Bagian ini **tetap 1** (tidak bisa multiple), berisi:

| Field | Type | Required | Note |
|-------|------|----------|------|
| `nama_pelanggan` | text | ✅ | Autocomplete dari member |
| `member_id` | hidden | ❌ | Auto-filled dari autocomplete |
| `kontak_pelanggan` | number | ✅ | No telepon |
| `email_pelanggan` | email | ❌ | Optional |
| `jenis_pelanggan` | select | ✅ | perorangan / perusahaan |
| `alamat_pelanggan` | textarea | ✅ | Alamat lengkap |

---

### SECTION 2: DATA KENDARAAN (Multiple/Dynamic)

#### Tombol: "Tambah Kendaraan"
Fungsi: `tambahKendaraan()` - clone template kendaraan item

#### Per Kendaraan Item:

##### 2.1. MODE KENDARAAN
```
Checkbox: "Belum ada kendaraan? Input kendaraan manual"
```

Jika **UNCHECKED** (default) → Mode Existing Kendaraan:
| Field | Name | Type | Required |
|-------|------|------|----------|
| Pilih Kendaraan | `kendaraan_id[]` | select | ✅ |

Jika **CHECKED** → Mode Manual Input:
| Field | Name | Type | Required |
|-------|------|------|----------|
| Merk Kendaraan | `manual_merk[]` | text | ✅ |
| User ID | - | text | ❌ (readonly, auto) |
| Jenis Kendaraan | `manual_jenis_id[]` | select | ✅ |
| Flag Manual | `is_manual_kendaraan[]` | hidden | - (1=manual, 0=existing) |

**Note**: Kendaraan manual akan auto-create di backend dengan status "Tersedia"

---

##### 2.2. DATA RENTAL DASAR

| Field | Name | Type | Required | Note |
|-------|------|------|----------|------|
| Tanggal Mulai | `tanggal_mulai[]` | datetime-local | ✅ | Auto-calculate tanggal selesai |
| Tipe Rental | `tipe_rental[]` | select | ✅ | bulanan (default), harian, tahunan |
| Biaya Kendaraan | `biaya_perkendaraan[]` | number | ✅ | Auto dari data kendaraan, bisa diedit |
| Durasi | `durasi[]` | number | ✅ | Jumlah hari/bulan/tahun |
| Tanggal Selesai | `tanggal_selesai[]` | datetime-local | ❌ | Auto-calculated, readonly |

**📌 RULE PENTING**:
- Tipe rental untuk **semua kendaraan harus sama**
- Jika kendaraan pertama pilih "bulanan", semua kendaraan otomatis jadi "bulanan"
- Tipe rental global disimpan di variable `globalTipeRental`

---

##### 2.3. STATUS KUNCI

```
Radio buttons (name: status_kunci_temp_{index})
└─ lepas_kunci (default)
└─ dengan_sopir
```

Hidden input: `status_kunci[]` → value: lepas_kunci | dengan_sopir

---

##### 2.4. SECTION SOPIR (Muncul jika "dengan_sopir")

**Data Sopir**:
| Field | Name | Type | Required | Note |
|-------|------|------|----------|------|
| Pilih Sopir | (select) | select | ✅ | Trigger fill data |
| Sopir ID | `sopir_id[]` | hidden | ✅ | - |
| No. Telepon | (readonly) | text | ❌ | Auto-filled |
| Alamat | (readonly) | text | ❌ | Auto-filled |
| Nama Bank | (readonly) | text | ❌ | Auto-filled |
| No. Rekening | (readonly) | text | ❌ | Auto-filled |

**Informasi Perjalanan** (Hanya untuk rental HARIAN):
| Field | Name | Type | Required | Note |
|-------|------|------|----------|------|
| Tujuan Perjalanan | `tujuan_perjalanan[]` | select | ❌ | dalam_kota / luar_kota |
| Alamat Pengantaran | `alamat_pengantaran[]` | textarea | ❌ | - |
| Alamat Penjemputan | `alamat_penjemputan[]` | textarea | ❌ | - |

**Status Pembookingan** (Muncul jika dengan sopir, WAJIB):
```
Radio buttons (name: status_pembookingan_display_{index})
└─ include → Semua biaya sopir masuk ke total rental
└─ exclude → Hanya zona yang masuk, sisanya untuk laporan
```

Hidden input: `status_pembookingan[]` → value: include | exclude

**📌 RULE**:
- Sopir yang sudah dipilih di kendaraan lain akan di-disable
- Status pembookingan WAJIB untuk rental dengan sopir (semua tipe)
- Detail biaya sopir (bensin, tol, dll) diisi nanti di halaman detail rental

---

##### 2.5. LAMPIRAN & BIAYA

| Field | Name | Type | Required | Note |
|-------|------|------|----------|------|
| Lampiran | `lampiran_kendaraan[]` | file (multiple) | ❌ | JPG, PNG, PDF, DOC, DOCX (max 5MB) |
| Biaya Total | `biaya_dasar[]` | number | ❌ | Auto-calculated, readonly |

**Formula Biaya Dasar**:
```
biaya_dasar = biaya_perkendaraan × durasi
```

Contoh:
- Biaya Kendaraan: Rp 5,000,000
- Durasi: 3 bulan
- Biaya Total: Rp 15,000,000

---

### SECTION 3: RINGKASAN TOTAL BOOKING (Single)

**Selalu tampil** untuk semua tipe rental

| Field | Name | Type | Required | Note |
|-------|------|------|----------|------|
| PPN (%) | `ppn_persen_global` | number | ❌ | Input manual, 0-100% |
| PPH (%) | `pph_persen_global` | number | ❌ | Input manual, 0-100% |
| Nama Bank | `nama_bank_ppn` | text | ❌ | Rekening pembayaran |
| No. Rekening | `no_rekening_ppn` | text | ❌ | - |
| Nama Pemilik | `nama_pemilik_ppn` | text | ❌ | - |

**Ringkasan Biaya**:
```
Subtotal = Σ (biaya_dasar dari semua kendaraan)
PPN Nominal = Subtotal × (ppn_persen_global / 100)
Subtotal After PPN = Subtotal + PPN Nominal
PPH Nominal = Subtotal After PPN × (pph_persen_global / 100)
GRAND TOTAL = Subtotal After PPN - PPH Nominal
```

Contoh:
```
Subtotal: Rp 15,000,000 (3 kendaraan)
PPN 11%: + Rp 1,650,000
After PPN: Rp 16,650,000
PPH 2%: - Rp 333,000
GRAND TOTAL: Rp 16,317,000
```

---

## 🔧 JAVASCRIPT FUNCTIONS

### Core Functions:

1. **tambahKendaraan()** → Clone template, add new kendaraan item
2. **hapusKendaraan(btn)** → Remove kendaraan item (min 1 kendaraan)
3. **handleTipeRentalChange(select)** → Sinkronisasi tipe rental untuk semua kendaraan
4. **updateHargaKendaraan(select)** → Auto-populate biaya dari data kendaraan
5. **updateBiayaPerKendaraan(element)** → Update rate sesuai tipe rental
6. **hitungTotalItem(element)** → Calculate biaya_dasar per kendaraan
7. **updateGrandTotal()** → Calculate grand total dengan PPN & PPH
8. **toggleSopirSection(radio)** → Show/hide sopir section
9. **toggleDurasiFields(select)** → Show/hide fields berdasarkan tipe rental
10. **toggleManualKendaraanInput(checkbox)** → Toggle antara existing/manual kendaraan
11. **fillSopirData(select)** → Auto-fill data sopir dari dropdown
12. **updateSopirAvailability()** → Disable sopir yang sudah dipilih
13. **setupDatePickerForKendaraan(select)** → Setup flatpickr dengan booked dates
14. **updateTanggalSelesaiItem(input)** → Auto-calculate tanggal selesai

### Validation Functions:

1. **updateKendaraanDropdowns()** → Hide kendaraan yang sudah dipilih
2. **showNotification(message, type)** → Show toast notification

### Global Variables:

- `kendaraanCounter` → Counter untuk indexing kendaraan items
- `selectedKendaraanIds` → Set untuk track kendaraan yang sudah dipilih
- `globalTipeRental` → Tipe rental global (harus sama untuk semua kendaraan)
- `bookedDates` → Array booked dates dari controller (untuk disable dates)

---

## 🎨 UX FEATURES

### 1. Dynamic Form
- Tambah kendaraan → Button "+Tambah Kendaraan"
- Hapus kendaraan → Button "Hapus" (min 1 kendaraan)
- Auto-numbering kendaraan (Kendaraan 1, Kendaraan 2, ...)

### 2. Auto-Calculate
- Biaya per kendaraan → Auto dari data kendaraan
- Tanggal selesai → Auto dari tanggal mulai + durasi
- Biaya total per kendaraan → Auto dari biaya × durasi
- Grand total → Auto dengan PPN & PPH

### 3. Conditional Sections
- Sopir section → Muncul jika "dengan_sopir"
- Status pembookingan → Muncul jika "dengan_sopir"
- Informasi perjalanan → Muncul jika "dengan_sopir" + "harian"

### 4. Validation
- Kendaraan tidak boleh dipilih 2x
- Sopir tidak boleh dipilih 2x
- Tipe rental harus sama untuk semua kendaraan
- Min 1 kendaraan
- Date picker dengan disabled booked dates

### 5. Notifications
- Toast notification untuk warning/info
- Animation: slide-left dari kanan

---

## 📊 DATA FLOW

### Form Submit → Controller

**Route**: `POST /admin/rental` → `RentalController@store`

**Request Structure**:
```php
[
    // Single (Pelanggan)
    'nama_pelanggan' => 'John Doe',
    'member_id' => 1,
    'kontak_pelanggan' => '081234567890',
    'email_pelanggan' => 'john@example.com',
    'jenis_pelanggan' => 'perorangan',
    'alamat_pelanggan' => 'Jl. Example...',
    
    // Global Tax & Payment
    'ppn_persen_global' => 11,
    'pph_persen_global' => 2,
    'nama_bank_ppn' => 'BCA',
    'no_rekening_ppn' => '1234567890',
    'nama_pemilik_ppn' => 'PT ABC',
    
    // Multiple (Kendaraan) - Arrays
    'kendaraan_id' => [1, 2, null], // null jika manual
    'is_manual_kendaraan' => [0, 0, 1],
    'manual_merk' => [null, null, 'Avanza'],
    'manual_jenis_id' => [null, null, 2],
    
    'tanggal_mulai' => ['2026-12-15 08:00', '2026-12-15 08:00', '2026-12-15 08:00'],
    'tanggal_selesai' => ['2027-01-15 08:00', '2027-01-15 08:00', '2027-01-15 08:00'],
    'tipe_rental' => ['bulanan', 'bulanan', 'bulanan'],
    'durasi' => [1, 1, 1],
    'biaya_perkendaraan' => [5000000, 4000000, 3000000],
    'biaya_dasar' => [5000000, 4000000, 3000000],
    
    'status_kunci' => ['lepas_kunci', 'dengan_sopir', 'dengan_sopir'],
    'sopir_id' => [null, 1, 2],
    'status_pembookingan' => [null, 'include', 'exclude'],
    
    'tujuan_perjalanan' => [null, 'dalam_kota', null],
    'alamat_pengantaran' => [null, 'Jl. Tujuan...', null],
    'alamat_penjemputan' => [null, 'Jl. Awal...', null],
    
    'lampiran_kendaraan' => [
        [file1, file2], // Kendaraan 1
        [file3], // Kendaraan 2
        [] // Kendaraan 3
    ]
]
```

---

## 🚀 BACKEND PROCESS (Ekspektasi)

### Controller: `RentalController@store`

1. **Validate Request**
   - Validate pelanggan data
   - Validate kendaraan arrays
   - Validate sopir jika dengan_sopir
   - Validate status_pembookingan jika dengan_sopir

2. **Create/Get Member**
   - Jika `member_id` ada → ambil member
   - Jika tidak → create member baru

3. **Loop Kendaraan Arrays**
   - Untuk setiap index kendaraan:
     
     a. **Handle Kendaraan**
        - Jika `is_manual_kendaraan[i] == 1`:
          - Create kendaraan baru dengan:
            - `merk` = `manual_merk[i]`
            - `jenis_id` = `manual_jenis_id[i]`
            - `user_id` = auth user
            - `status` = 'tersedia'
          - Gunakan kendaraan baru sebagai `$kendaraanId`
        - Else:
          - Gunakan `kendaraan_id[i]` sebagai `$kendaraanId`
     
     b. **Create Rental Record**
        ```php
        Rental::create([
            'member_id' => $memberId,
            'kendaraan_id' => $kendaraanId,
            'tanggal_mulai' => $request->tanggal_mulai[$i],
            'tanggal_selesai' => $request->tanggal_selesai[$i],
            'tipe_rental' => $request->tipe_rental[$i],
            'durasi' => $request->durasi[$i],
            'biaya_perkendaraan' => $request->biaya_perkendaraan[$i],
            'biaya_dasar' => $request->biaya_dasar[$i],
            'status_kunci' => $request->status_kunci[$i],
            'sopir_id' => $request->sopir_id[$i] ?? null,
            'status_pembookingan' => $request->status_pembookingan[$i] ?? null,
            'tujuan_perjalanan' => $request->tujuan_perjalanan[$i] ?? null,
            'alamat_pengantaran' => $request->alamat_pengantaran[$i] ?? null,
            'alamat_penjemputan' => $request->alamat_penjemputan[$i] ?? null,
            
            // Global tax & payment (sama untuk semua)
            'ppn_persen' => $request->ppn_persen_global,
            'pph_persen' => $request->pph_persen_global,
            'nama_bank_ppn' => $request->nama_bank_ppn,
            'no_rekening_ppn' => $request->no_rekening_ppn,
            'nama_pemilik_ppn' => $request->nama_pemilik_ppn,
            
            'grand_total' => $grandTotalPerKendaraan, // Calculate
        ]);
        ```
     
     c. **Handle Lampiran**
        - Upload files dari `lampiran_kendaraan[$i]`
        - Save to storage
        - Create records di tabel `lampiran_rental`

4. **Response**
   - Redirect ke halaman rental list
   - Success message: "X kendaraan berhasil dibooking"

---

## 🔍 KEY INSIGHTS

### 1. Multi-Vehicle Concept
Form ini tidak membuat 1 booking dengan banyak kendaraan, tapi **membuat multiple rental records** dengan data pelanggan yang sama.

### 2. Global vs Per-Kendaraan
**Global** (sama untuk semua kendaraan):
- Data pelanggan
- PPN & PPH persentase
- Rekening pembayaran
- Tipe rental (forced sama)

**Per-Kendaraan** (bisa beda):
- Kendaraan
- Tanggal mulai/selesai
- Durasi
- Biaya
- Status kunci
- Sopir
- Status pembookingan
- Lampiran

### 3. Manual Kendaraan Feature
Fitur untuk **input kendaraan baru on-the-fly** tanpa harus ke menu master kendaraan dulu. Backend akan auto-create kendaraan dengan data minimal.

### 4. Status Pembookingan Logic
- **Include**: Semua biaya sopir (zona + bensin + tol + parkir + makan) masuk ke `grand_total` rental
- **Exclude**: Hanya zona yang masuk ke `grand_total`, sisanya untuk laporan aja

Detail biaya sopir (bensin, tol, dll) diisi nanti di halaman detail rental setelah booking dibuat.

---

## 📝 NOTES

1. Form ini sangat kompleks, perlu testing yang matang
2. Validation harus ketat di backend (arrays harus sync)
3. Transaction recommended untuk create multiple rentals
4. Error handling harus jelas (mana kendaraan yang gagal)
5. Consider adding "Save as Draft" feature untuk booking yang belum lengkap
6. Consider adding "Duplicate Kendaraan" button untuk mempercepat input kendaraan serupa
7. Date picker perlu update booked dates secara real-time setelah add kendaraan

---

## 🎯 RECOMMENDATION

Untuk form tambah rental yang kompleks ini, sebaiknya:

1. **Backend validation** yang sangat ketat
2. **Transaction** untuk ensure atomicity (all or nothing)
3. **Logging** untuk tracking create rental process
4. **Webhook/Event** untuk trigger actions setelah booking sukses
5. **Email notification** ke pelanggan setelah booking
6. **Admin notification** untuk approve manual kendaraan

---

**End of Analysis**  
Generated by: Kiro AI  
Date: 2026-12-12
