# 📋 DOKUMENTASI LENGKAP ALUR BOOKING/RENTAL APYRENT2

> **Tanggal:** 9 November 2026  
> **Status:** ✅ FIXED - Validasi rental_id ditambahkan

---

## 🎯 FLOW YANG BENAR

```mermaid
flowchart TD
    A[User Buat RENTAL BOOKING] --> B[Rentals Table: status=booking]
    B --> C[User Buat PENAWARAN]
    C --> D{Pilih Dropdown<br/>Dari Rental Booking?}
    D -->|✅ YA| E[Auto-fill Items + rental_id]
    D -->|❌ TIDAK| F[❌ ERROR: Validasi Gagal]
    E --> G[Save Penawaran: status=pending]
    G --> H[Admin APPROVE Penawaran]
    H --> I[Update Rental: booking → aktif]
    I --> J[Update Kendaraan: → disewa]
    J --> K[✅ SELESAI]
```

---

## 📊 DATABASE SCHEMA RELASI

### **Tabel Utama:**

#### 1. **rentals** (Master Data Rental)
```sql
- id (PK)
- no_rental (e.g., RNT-20261109-001)
- status: booking | aktif | selesai | batal
- kendaraan_id (FK → kendaraan.id)
- member_id (FK → member.id)
- total_biaya, durasi_hari/bulan/tahun
```

#### 2. **inv_penawarans** (Quotation)
```sql
- id (PK)
- no_penawaran (e.g., PNW-202611-0001)
- status: pending | approved | rejected | expired
- customer_name, tanggal_penawaran, periode
```

#### 3. **inv_penawaran_items** (Junction Table)
```sql
- id (PK)
- penawaran_id (FK → inv_penawarans.id)
- rental_id (FK → rentals.id) ✅ WAJIB!
- kendaraan_id (FK → kendaraan.id)
- qty, price, durasi, satuan_durasi
```

#### 4. **kendaraan** (Vehicle Master)
```sql
- id (PK)
- status_kendaraan: tersedia | disewa | service | bermasalah | hilang
- merk, nopol, tahun_pembuatan
```

---

## 💰 CASHFLOW TRACKING

### **Tabel Keuangan:**

#### **1. keuangans** (Primary Cashflow)
```sql
- reference: PYM-{id} | DP-{id} | PLS-{id}
- kategori: Pemasukan | Pengeluaran
- pemasukan, pengeluaran, saldo
- sumber: auto | manual
```

#### **2. bukubesars** (General Ledger)
```sql
- kode_jurnal: PYM-{id} | DP-{id} | PLS-{id}
- kategori: Pendapatan | Beban | Aktiva | Modal | Kewajiban
- debit, kredit, saldo
```

### **Reference Code System:**

| Code | Jenis Pembayaran | Dicatat Di |
|------|-----------------|------------|
| `PYM-{rental_id}` | Pembayaran Lunas | `RentalController::catatPembayaranLunas()` |
| `DP-{rental_id}` | Down Payment | `RentalController::catatPembayaranDP()` |
| `PLS-{rental_id}` | Pelunasan | `RentalController::updatePelunasan()` |

### **Alur Pencatatan:**

```
1. Rental Payment Input (Lunas/DP/Pelunasan)
   ↓
2. Insert ke keuangans (reference = PYM/DP/PLS-{id})
   ↓
3. Insert ke bukubesars (kode_jurnal = PYM/DP/PLS-{id})
   ↓
4. Update saldo (running balance)
```

---

## 🚗 STOK KENDARAAN

### **Status Lifecycle:**

```
tersedia → (create rental booking) → disewa
                                       ↓
            (rental selesai/batal) ← selesai
                  ↓
              tersedia
```

### **Trigger Status Change:**

| Event | Old Status | New Status | Location |
|-------|-----------|-----------|----------|
| Create Rental Booking | `tersedia` | `disewa` | `RentalController::store()` |
| Approve Penawaran | `disewa` | `disewa` | `InvPenawaranController::approve()` |
| Rental Selesai | `disewa` | `tersedia` | `RentalController::updateStatus()` |
| Rental Batal | `disewa` | `tersedia` | `RentalController::updateStatus()` |

---

## 📖 HISTORY & AUDIT TRAIL

### ❌ **TIDAK ADA** Tabel `rental_history` Dedicated

### ✅ **Tracking Melalui:**

1. **Keuangan Table**
   - Field `reference` → track transaksi per rental
   - Query: `WHERE reference LIKE 'PYM-%' OR reference LIKE 'DP-%' OR reference LIKE 'PLS-%'`

2. **Rentals Table**
   - Field `status` → track lifecycle
   - Field `updated_at` → timestamp perubahan

3. **Laravel Log**
   - `\Log::info()` di controller untuk debugging
   - File: `storage/logs/laravel.log`

---

## 🔧 SOLUSI YANG DITERAPKAN

### **Problem:**
```
Error Log: APPROVE: Approved Rental IDs {"ids":[]}
```
**Root Cause:** `inv_penawaran_items.rental_id` = NULL karena user tidak pakai dropdown "Dari Rental Booking"

### **Solusi 3-Layer:**

#### **1. Frontend Validation (UX)**
- ✅ Dropdown "Dari Rental Booking" diubah jadi **WAJIB**
- ✅ Tambah warning box yang jelas
- ✅ Link ke menu Rental untuk create booking

#### **2. Backend Validation (Controller)**
```php
'rental_id' => 'required|array|min:1',
'rental_id.*' => 'required|exists:rentals,id',
```
**Effect:** Form tidak bisa submit jika `rental_id` NULL

#### **3. Approval Safety Check**
```php
if (count($approvedRentalIds) === 0) {
    throw new \Exception(
        'Penawaran tidak terhubung dengan Rental Booking...'
    );
}
```
**Effect:** Error message yang jelas, tidak silent fail

---

## 📝 CARA MENGGUNAKAN (USER GUIDE)

### **Langkah-Langkah Correct Flow:**

1. **Buat Rental Booking**
   - Menu: **Rental** → **Tambah Rental**
   - Isi data: Pelanggan, Kendaraan, Tanggal, Durasi
   - Status otomatis: `booking`
   - No Rental generated: `RNT-YYYYMMDD-001`

2. **Buat Penawaran**
   - Menu: **Penawaran** → **Tambah Penawaran**
   - **WAJIB:** Pilih dropdown "Dari Rental Booking"
   - Kendaraan & data auto-fill
   - Items akan ter-link ke rental (rental_id terisi)

3. **Approve Penawaran**
   - Upload file penawaran yang sudah ditandatangani (PDF)
   - Sistem otomatis:
     - Update rental: `booking` → `aktif`
     - Update kendaraan: → `disewa`
     - Cancel rental yang dihapus dari penawaran

4. **Payment & Completion**
   - Input pembayaran (Lunas/DP/Pelunasan)
   - Upload dokumen (Invoice, Kelayakan)
   - Update status rental: `aktif` → `selesai`
   - Kendaraan kembali: `tersedia`

---

## 🚨 COMMON ERRORS & TROUBLESHOOTING

### **Error 1: "Approved Rental IDs []"**
```
Cause: rental_id NULL di inv_penawaran_items
Fix: Gunakan dropdown "Dari Rental Booking" saat buat penawaran
```

### **Error 2: "Penawaran harus dibuat dari Rental Booking"**
```
Cause: User submit form tanpa pilih No Rental
Fix: Pilih No Rental di dropdown, atau buat Rental Booking dulu
```

### **Error 3: "Rental tidak ditemukan"**
```
Cause: Rental sudah dihapus atau tidak ada
Fix: Cek menu Rental, pastikan ada rental dengan status=booking
```

---

## 🔍 TESTING CHECKLIST

- [ ] Create Rental Booking → status `booking`, no_rental generated
- [ ] Create Penawaran TANPA pilih rental → error validasi
- [ ] Create Penawaran DENGAN pilih rental → rental_id terisi
- [ ] Approve Penawaran → rental `booking` → `aktif`
- [ ] Approve Penawaran → kendaraan → `disewa`
- [ ] Reject Penawaran → rental → `batal`, kendaraan → `tersedia`
- [ ] Payment Lunas → catat ke keuangans (PYM-{id})
- [ ] Payment DP → catat ke keuangans (DP-{id})
- [ ] Pelunasan → catat ke keuangans (PLS-{id})
- [ ] Rental Selesai → kendaraan → `tersedia`

---

## 📞 SUPPORT

**Developer:** Kiro AI Assistant  
**Date Fixed:** 9 November 2026  
**Version:** 1.0

---

**END OF DOCUMENTATION**
