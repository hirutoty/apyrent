# 📋 ANALISIS FORM TAMBAH PENAWARAN

**Tanggal Analisis:** 12 Desember 2026  
**File Controller:** `app/Http/Controllers/Admin/InvPenawaranController.php`  
**File View:** `resources/views/admin/penawaran/index.blade.php`  
**Route:** `/admin/penawaran`

---

## 🎯 **OVERVIEW**

Form Tambah Penawaran adalah fitur untuk membuat penawaran harga rental kendaraan kepada customer, yang nantinya bisa di-approve menjadi kontrak.

**Alur Bisnis:**
1. User membuat **Rental Booking** terlebih dahulu
2. Dari Rental Booking, user membuat **Penawaran**
3. Penawaran di-approve → Rental status jadi **aktif**
4. Penawaran di-reject → Rental status jadi **batal**

---

## 📝 **FIELD-FIELD FORM**

### **A. Data Penawaran**
| Field | Type | Required | Keterangan |
|-------|------|----------|------------|
| `no_penawaran` | String (auto) | Yes | Format: `PNW-YYYYMM-0001` |
| `tanggal_penawaran` | Date | Yes | Tanggal penawaran dibuat |
| `kepada` | String | Yes | Nama perusahaan/customer tujuan |
| `up` | String | No | Nama PIC (Up.) |
| `perihal` | String | Yes | Subject penawaran |
| `customer_name` | String | No | Nama customer (akan jadi member) |
| `periode` | Integer | Yes | Masa berlaku penawaran |
| `periode_satuan` | Enum | Yes | `'bulan'` atau `'hari'` |
| `staff` | String | Yes | Jabatan staff pembuat |
| `name_staff` | String | Yes | Nama staff pembuat |
| `direktur` | String | No | Jabatan direktur (opsional) |
| `name_direktur` | String | No | Nama direktur (opsional) |
| `ttd_image` | File | No | Upload tanda tangan (optional) |

### **B. Data Item Kendaraan (Multiple)**
| Field | Type | Required | Keterangan |
|-------|------|----------|------------|
| `rental_id[]` | Integer | **YES** ✅ | ID rental booking (wajib terhubung) |
| `kendaraan_id[]` | Integer | Yes | ID kendaraan dari tabel `kendaraan` |
| `qty[]` | Integer | Yes | Jumlah unit |
| `tahun_unit[]` | Integer | No | Tahun kendaraan |
| `price[]` | Decimal | Yes | Harga sewa per unit |
| `durasi[]` | Integer | No | Durasi rental (hari/bulan/tahun) |
| `satuan_durasi[]` | String | No | Satuan durasi (`hari`, `bulan`, `tahun`) |

### **C. Data Ketentuan**
| Field | Type | Required | Keterangan |
|-------|------|----------|------------|
| `ketentuan_plain` | Textarea | No | Ketentuan penawaran (plain text, akan di-parse) |

---

## ✅ **VALIDASI BACKEND**

### **Store Method Validation Rules:**

```php
$request->validate([
    // Data Penawaran
    'tanggal_penawaran' => 'required|date',
    'kepada'            => 'required|string|max:255',
    'perihal'           => 'required|string|max:500',
    'periode'           => 'required|integer|min:1',
    'periode_satuan'    => 'required|in:bulan,hari',
    'staff'             => 'required|string',
    'name_staff'        => 'required|string|max:255',
    
    // Data Item - WAJIB TERHUBUNG dengan RENTAL
    'kendaraan_id'      => 'required|array|min:1',
    'kendaraan_id.*'    => 'required|exists:kendaraan,id|distinct',
    'rental_id'         => 'required|array|min:1', // ✅ WAJIB
    'rental_id.*'       => 'required|exists:rentals,id', // ✅ SETIAP ITEM WAJIB
    'qty'               => 'required|array|min:1',
    'qty.*'             => 'required|numeric|min:1',
    'price'             => 'required|array|min:1',
    'price.*'           => 'required|numeric|min:0',
]);
```

**⚠️ CATATAN PENTING:**
- **`rental_id` WAJIB ADA** untuk setiap item kendaraan
- Penawaran **HARUS** dibuat dari Rental Booking yang sudah ada
- Tidak bisa membuat penawaran standalone tanpa rental

---

## 🔄 **ALUR LOGIKA STORE**

```
1. Generate no_penawaran (PNW-YYYYMM-0001)
2. Validasi input
3. ✅ Auto-populate no_rental dari rental_id pertama
4. Create pelanggan jika belum ada (firstOrCreate)
5. Hitung total & grand_total:
   - total = Σ(price × qty)
   - grand_total = Σ(price × qty × durasi)
6. Simpan InvPenawaran
7. Loop setiap kendaraan → Simpan InvPenawaranItem
8. ✅ NEW: Update biaya_perkendaraan di rental jika ada perubahan harga
   - Recalculate biaya_dasar = price × durasi
   - Recalculate subtotal = biaya_dasar + biaya_driver + biaya_sopir
   - Recalculate total_biaya dengan PPN/PPH
   - Update booking juga (sinkron dengan rental)
9. Set status = 'pending'
10. Upload ttd_image jika ada
11. Generate PDF draft penawaran
12. Clear chart cache
```

---

## 🎨 **FRONT-END FEATURES**

### **A. Dropdown No Rental Booking**
- **Endpoint:** `GET /admin/penawaran/rental-bookings`
- **Filter:** Hanya tampilkan rental dengan:
  - `status = 'booking'`
  - `tipe_rental IN ('bulanan', 'tahunan')` ✅ FILTER BARU
- **Response:** Group by `no_rental`

**Response Format:**
```json
{
  "success": true,
  "data": {
    "RNT-20261212-001": [
      {
        "id": 1,
        "no_rental": "RNT-20261212-001",
        "kendaraan_id": 5,
        "tipe_rental": "bulanan",
        "member_name": "PT ABC",
        "tanggal_mulai": "12 Des 2026",
        "tanggal_selesai": "12 Jan 2027",
        "durasi_bulan": 1,
        "biaya_perkendaraan": 5000000,
        "total_biaya": 5000000
      },
      // ... kendaraan lain dengan no_rental yang sama
    ]
  }
}
```

### **B. Auto-Fill dari Rental Booking**
Saat user memilih No Rental:
1. Ambil data rental (kendaraan, harga, durasi, customer)
2. Auto-populate fields:
   - `customer_name` → Nama member
   - `kendaraan_id[]` → Semua kendaraan di rental
   - `price[]` → `biaya_perkendaraan` dari rental
   - `durasi[]` → Durasi rental (hari/bulan/tahun)
   - `satuan_durasi[]` → Tipe rental
   - `qty[]` → 1 (default)

### **C. Dynamic Add/Remove Kendaraan**
- User bisa **add row** untuk tambah kendaraan
- User bisa **remove row** untuk hapus kendaraan
- Validasi: Minimal 1 kendaraan harus ada
- Validasi: Kendaraan tidak boleh duplikat (`distinct`)

---

## 📊 **APPROVE/REJECT LOGIC**

### **Approve Penawaran:**
```
1. Upload file penawaran yang sudah ditandatangani (PDF)
2. Update status penawaran = 'approved'
3. ✅ Set id_penawaran di tabel bookings
4. Rental yang MASIH ADA di penawaran items → status = 'aktif'
5. Kendaraan yang di-approve → status_kendaraan = 'disewa'
6. Rental yang DIHAPUS dari penawaran → status = 'batal'
7. Kendaraan yang dibatalkan → status_kendaraan = 'tersedia'
```

### **Reject Penawaran:**
```
1. Update status penawaran = 'rejected'
2. SEMUA rental dengan no_rental yang sama → status = 'batal'
3. SEMUA kendaraan terkait → status_kendaraan = 'tersedia'
```

---

## 🔗 **RELATIONSHIP**

```
InvPenawaran (1)
├─── InvPenawaranItem (N)
│    ├─── Kendaraan (1) ← kendaraan_id
│    └─── Rental (1) ← rental_id ✅ ADDED
├─── Pelanggan (1) ← customer_name
└─── Kontrak (1) ← Dibuat setelah approve
```

**Tabel:** `inv_penawaran`
- `id` (PK)
- `no_rental` (FK) ✅ Link ke rental/booking
- `no_penawaran` (Unique)
- `customer_name`
- `tanggal_penawaran`
- `periode` + `periode_satuan`
- `total`, `grand_total`
- `status` → `'pending'`, `'approved'`, `'rejected'`, `'expired'`
- `file_penawaran` → Path PDF

**Tabel:** `inv_penawaran_items`
- `id` (PK)
- `penawaran_id` (FK → inv_penawaran)
- `rental_id` (FK → rentals) ✅ ADDED
- `kendaraan_id` (FK → kendaraan)
- `qty`, `price`, `tahun_unit`
- `durasi`, `satuan_durasi`

---

## ⚠️ **CONSTRAINT & VALIDATIONS**

1. **Penawaran WAJIB terhubung dengan Rental Booking**
   - Setiap item harus punya `rental_id`
   - Tidak bisa buat penawaran standalone

2. **Filter Tipe Rental:**
   - Hanya rental `'bulanan'` dan `'tahunan'` yang bisa dibuat penawaran
   - Rental `'harian'` tidak bisa (karena sifatnya short-term)

3. **Kendaraan Distinct:**
   - Tidak boleh memilih kendaraan yang sama 2x dalam 1 penawaran
   - Validasi: `distinct`

4. **Status Transition:**
   ```
   pending → approved ✅
   pending → rejected ✅
   pending → expired (auto, jika melewati periode)
   approved → (FINAL, tidak bisa diubah)
   rejected → (FINAL, tidak bisa diubah)
   ```

---

## 🐛 **KNOWN ISSUES & FIXES**

### **Issue 1: rental_id hilang saat update**
**Problem:** Saat update penawaran, `rental_id` di items hilang karena delete-insert tanpa preserve mapping.

**Fix:** (Sudah diperbaiki)
```php
// Simpan mapping lama SEBELUM delete
$oldRentalMapping = $penawaran->items()
    ->whereNotNull('rental_id')
    ->pluck('rental_id', 'kendaraan_id')
    ->toArray();

// Saat insert baru, preserve rental_id
$rentalId = $request->rental_id[$i] ?? ($oldRentalMapping[$kendaraan] ?? null);
```

### **Issue 2: Approve error jika tidak ada rental_id**
**Problem:** Jika penawaran dibuat sebelum fitur rental_id, approve gagal.

**Fix:** (Sudah ditambahkan)
```php
if (count($approvedRentalIds) === 0) {
    throw new \Exception(
        'Penawaran ini tidak terhubung dengan Rental Booking. ' .
        'Silakan buat Rental Booking terlebih dahulu.'
    );
}
```

---

## 🎯 **KESIMPULAN**

### **Poin Penting:**
1. ✅ **Penawaran = Wrapper** dari Rental Booking yang sudah ada
2. ✅ **rental_id WAJIB** untuk setiap item kendaraan
3. ✅ **Filter Tipe Rental:** Hanya bulanan & tahunan
4. ✅ **Approve/Reject** mempengaruhi status rental & kendaraan
5. ✅ **Harga di penawaran** akan update `biaya_perkendaraan` di rental

### **Alur User:**
```
1. Buat Rental Booking (Rental → Tambah Booking)
2. Buat Penawaran (Penawaran → Tambah → Pilih No Rental)
3. Edit harga jika perlu
4. Generate Draft PDF
5. Approve (upload PDF signed) → Rental jadi aktif
   ATAU
   Reject → Rental jadi batal
```

---

## 📌 **REKOMENDASI**

Jika ingin menambahkan fitur **input kendaraan manual** seperti di Rental:
1. ❌ **TIDAK RECOMMENDED** untuk Penawaran
2. **Alasan:** Penawaran harus terhubung dengan Rental yang sudah ada
3. **Solusi:** Jika ada kendaraan baru, tambahkan di **Rental Booking** dulu, baru buat penawaran

---

**Dokumentasi ini dibuat berdasarkan analisis kode pada 12 Desember 2026**
