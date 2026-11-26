# 📋 DOKUMENTASI ALUR KONTRAK & INVOICE

## 🔄 **FLOW LENGKAP: Rental → Penawaran → Kontrak → Invoice**

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   RENTAL    │────▶│  PENAWARAN  │────▶│   KONTRAK   │────▶│   INVOICE   │
│  (Booking)  │     │  (Proposal) │     │  (Contract) │     │  (Billing)  │
└─────────────┘     └─────────────┘     └─────────────┘     └─────────────┘
   status:            status:             status:             status:
   booking            pending             pending             draft
      ↓                  ↓                   ↓                   ↓
   aktif             approved             active               lunas
```

---

## 📊 **DATABASE SCHEMA & RELATIONSHIPS**

### **1. TABEL KONTRAK: `inv_kontraks`**

| Column | Type | Purpose |
|--------|------|---------|
| `id` | bigint | PK |
| `penawaran_id` | bigint | FK ke `inv_penawarans` |
| `no_kontrak` | text | Auto-generated: `KTR-YYYYMM-0001` |
| `tanggal_kontrak` | date | Tanggal kontrak dibuat |
| `perjanjian_pembayaran` | date | ⚠️ **Jatuh tempo pembayaran** (deadline) |
| `durasi_value` | int | Durasi sewa (angka) |
| `durasi_satuan` | string | hari/bulan/tahun |
| `tanggal_selesai` | date | Tanggal berakhir kontrak (calculated) |
| `pihak_pertama` | text | Nama perusahaan pemilik |
| `contact_pertama` | text | Kontak/No KTP pihak pertama |
| `pihak_kedua` | text | Nama customer/pelanggan |
| `contact_kedua` | text | Kontak pihak kedua |
| `no_ktp_kedua` | text | No KTP customer |
| `email_kedua` | text | Email customer |
| `jenis_pelanggan` | enum | perorangan / perusahaan |
| `alamat_kedua` | text | Alamat customer |
| `perwakilan_pihak_kedua` | text | Nama perwakilan (jika perusahaan) |
| `jabatan_pihak_kedua` | text | Jabatan perwakilan |
| `file_kontrak` | text | Path file kontrak yang sudah TTD (approve) |
| `file_persyaratan` | text | Path file persyaratan tambahan |
| `file_draft` | text | Path PDF draft auto-generated (preview) |
| `file_attachments` | json | Array lampiran tambahan |
| `status` | enum | pending / active / approved / rejected / expired / completed / terminated |
| `ketentuan_asuransi` | json | Ketentuan asuransi (deprecated) |
| `pasal_ketentuan` | json | Pasal-pasal kontrak (deprecated) |
| `ketentuan_id` | text | Plain text ketentuan (Bahasa Indonesia) |
| `ketentuan_en` | text | Plain text ketentuan (English) |

### **2. TABEL INVOICE: `invoices`**

| Column | Type | Purpose |
|--------|------|---------|
| `id` | bigint | PK |
| `penawaran_id` | bigint | FK ke `inv_penawarans` (optional) |
| `kontrak_id` | bigint | ⚠️ **FK ke `inv_kontraks`** (main source) |
| `kendaraan_id` | bigint | FK ke `kendaraan` (optional, for single vehicle) |
| `type` | enum | perorangan / perusahaan |
| `invoice_no` | text | Auto-generated: `INV-YYYYMM-0001` |
| `order_no` | text | Nomor PO (optional) |
| `customer_name` | text | Nama customer |
| `customer_address` | text | Alamat customer |
| `contact_person` | text | Contact person |
| `telephone` | text | No telepon |
| `email` | text | Email |
| `satuan` | text | Satuan (e.g., "Car Rent/Day") |
| `invoice_date` | date | Tanggal invoice |
| `pengirim` | text | Pengirim (dari setting) |
| `staff` | text | Jabatan staff penandatangan |
| `name_staff` | text | Nama staff |
| `direktur` | text | Jabatan direktur penandatangan |
| `name_direktur` | text | Nama direktur |
| `status` | enum | draft / partial / overdue / lunas |
| `payment_status` | enum | unpaid / paid |
| `ppn` | decimal | PPN (%) |
| `pph` | decimal | PPH (%) |
| `total` | decimal | Total invoice |

**RELASI:**
```php
// InvKontrak.php
public function invoice() {
    return $this->hasOne(Invoice::class, 'kontrak_id');
}

// Invoice.php
public function kontrak() {
    return $this->belongsTo(InvKontrak::class, 'kontrak_id');
}
```

---

## 🔄 **FLOW DETAIL: CREATE KONTRAK**

### **STEP 1: CREATE KONTRAK (Status: `pending`)**

**File:** `InvKontrakController.php` → `store()`

**Input:**
- `penawaran_id` (required) - Harus dari penawaran yang sudah **approved**
- `tanggal_kontrak` (required)
- `perjanjian_pembayaran` (required) - **Deadline pembayaran**
- `pihak_pertama`, `contact_pertama`
- `pihak_kedua`, `contact_kedua`, `no_ktp_kedua`, `alamat_kedua`
- `jenis_pelanggan`: perorangan / perusahaan
- `perwakilan_pihak_kedua`, `jabatan_pihak_kedua` (jika perusahaan)
- `ketentuan_id`, `ketentuan_en` (plain text ketentuan kontrak)

**Proses:**
1. **Generate `no_kontrak`**: `KTR-YYYYMM-0001` (auto-increment per bulan)
2. **Hitung `durasi_value` & `durasi_satuan`**:
   - Ambil durasi **terpanjang** dari semua `inv_penawaran_items`
   - Prioritas: `item.durasi` + `item.satuan_durasi` → fallback ke `penawaran.periode`
3. **Hitung `tanggal_selesai`**:
   ```php
   $mulai = Carbon::parse($tanggal_kontrak);
   $selesai = match ($durasi_satuan) {
       'hari'  => $mulai->copy()->addDays($durasi_value),
       'tahun' => $mulai->copy()->addYears($durasi_value),
       default => $mulai->copy()->addMonths($durasi_value),
   };
   ```
4. **Save kontrak dengan `status = 'pending'`**
5. **Generate PDF Draft** (`file_draft`):
   - View: `admin.kontrak.draft_pdf`
   - Saved to: `public/uploads/kontrak/draft_{no_kontrak}.pdf`
   - **Catatan:** Draft ini untuk preview, belum TTD (tandatangan)

**Output:**
- Kontrak baru dengan `status = 'pending'`
- PDF draft tersedia untuk download

---

### **STEP 2: APPROVE KONTRAK (Status: `pending` → `active`)**

**File:** `InvKontrakController.php` → `approve()`

**Input:**
- `file_kontrak` (required) - PDF kontrak yang sudah **ditandatangani**
- `file_persyaratan` (optional) - Dokumen persyaratan tambahan

**Proses:**
1. **Upload file kontrak TTD** ke `public/uploads/kontrak/`
2. **Update status** kontrak:
   ```php
   $kontrak->update([
       'status' => 'active',
       'file_kontrak' => $path,
   ]);
   ```
3. **Update Rental terkait** (via `penawaran_id` → `inv_penawaran_items.rental_id`):
   ```php
   $rentalIds = $kontrak->penawaran->items()
       ->whereNotNull('rental_id')
       ->pluck('rental_id');
   
   Rental::whereIn('id', $rentalIds)->update([
       'status' => 'aktif'
   ]);
   ```
4. **Update Kendaraan status**:
   ```php
   $kendaraanIds = $kontrak->penawaran->items()->pluck('kendaraan_id');
   Kendaraan::whereIn('id', $kendaraanIds)->update([
       'status_kendaraan' => 'disewa'
   ]);
   ```

**Output:**
- Kontrak `status = 'active'`
- Rental `status = 'aktif'`
- Kendaraan `status_kendaraan = 'disewa'`
- ✅ **Siap untuk generate Invoice**

---

## 💰 **FLOW DETAIL: CREATE INVOICE FROM KONTRAK**

### **STEP 1: LOOKUP KONTRAK (AJAX)**

**File:** `InvoicesController.php` → `lookupKontrak()`

**Input:** `no_kontrak` (via GET parameter)

**Proses:**
1. **Cari kontrak** by `no_kontrak`
2. **Load penawaran dan items**:
   ```php
   $kontrak = InvKontrak::with('penawaran.items.kendaraan')
       ->where('no_kontrak', $no)
       ->first();
   ```
3. **Build customer data** dari kontrak:
   ```php
   $customerName = $penawaran?->customer_name ?? $kontrak->pihak_kedua;
   ```
4. **Build kendaraan list** (deduplicated by `kendaraan_id`):
   ```php
   foreach ($penawaran->items as $item) {
       if ($item->kendaraan && !in_array($item->kendaraan->id, $kendaraanIds)) {
           $kendaraans[] = [
               'id'    => $item->kendaraan->id,
               'label' => $item->kendaraan->merk . ' - ' . $item->kendaraan->nopol,
           ];
       }
   }
   ```
5. **Build rental details** (periode bulanan):
   - **Periode awal**: `kontrak->perjanjian_pembayaran` (start billing date)
   - **Periode akhir**: `kontrak->tanggal_selesai`
   - **Generate monthly periods**:
     ```php
     $cursor = $periodeAwal->copy();
     while ($cursor->lte($endDate)) {
         $periodeEnd = $cursor->copy()->addMonth()->subDay();
         // Filter: hanya item yang masih aktif di periode ini
         $remaksUntukPeriode = array_filter(
             $itemsWithDurasi,
             fn($item) => $item['item_selesai']->gte($cursor)
         );
         $rentalDetails[] = [
             'tanggal_mulai'   => $cursor->format('Y-m-d'),
             'tanggal_selesai' => $periodeEnd->format('Y-m-d'),
             'remak_items'     => $remakItems,
         ];
         $cursor->addMonth();
     }
     ```
6. **Hitung total**:
   ```php
   $totalPerPeriode = (float) ($penawaran?->total ?? 0);
   $jumlahPeriode   = count($rentalDetails);
   ```
7. **Return JSON** dengan data lengkap untuk autofill form invoice

**Output (JSON):**
```json
{
  "found": true,
  "kontrak_id": 1,
  "no_kontrak": "KTR-202611-0001",
  "penawaran_id": 5,
  "customer_name": "PT Maju Jaya",
  "type": "perusahaan",
  "kendaraans": [
    {"id": 1, "label": "Toyota Avanza - B 1234 XY"},
    {"id": 2, "label": "Honda Jazz - B 5678 ZZ"}
  ],
  "rental_details": [
    {
      "tanggal_mulai": "2026-11-09",
      "tanggal_selesai": "2026-12-08",
      "remak_items": [
        {"kendaraan": "Toyota Avanza B 1234 XY", "qty": 1, "price": 10000000}
      ]
    }
  ],
  "total_per_periode": 10000000,
  "jumlah_periode": 3,
  "existing_invoice_count": 0,
  "paid_invoice_count": 0
}
```

---

### **STEP 2: CREATE INVOICE (Manual via Form)**

**File:** `InvoicesController.php` → `store()` (assuming method exists, not in provided code)

**Input:**
- `kontrak_id` (required) - Dari lookup
- `invoice_no` (auto-generated): `INV-YYYYMM-0001`
- `customer_name`, `customer_address`, `telephone`, `email`
- `invoice_date`
- `satuan` (e.g., "Car Rent/Month")
- `ppn`, `pph` (dari setting)
- `total` (calculated from remak items)
- **Periode details** (multiple periods):
  - `tanggal_mulai[]`, `tanggal_selesai[]`
  - **Remak items** (detail per periode):
    - `kendaraan[]`, `qty[]`, `price[]`

**Proses:**
1. **Generate `invoice_no`**: `INV-YYYYMM-0001`
2. **Save invoice**:
   ```php
   $invoice = Invoice::create([
       'kontrak_id' => $request->kontrak_id,
       'penawaran_id' => $request->penawaran_id,
       'invoice_no' => $invoiceNo,
       'customer_name' => $request->customer_name,
       'status' => 'draft',
       'payment_status' => 'unpaid',
       'total' => $total,
   ]);
   ```
3. **Save periode details** (`invoice_periodes` table):
   ```php
   foreach ($request->rental_details as $detail) {
       $periode = InvoicePeriode::create([
           'invoice_id' => $invoice->id,
           'tanggal_mulai' => $detail['tanggal_mulai'],
           'tanggal_selesai' => $detail['tanggal_selesai'],
       ]);
       
       // Save remak items for this periode
       foreach ($detail['remak_items'] as $remak) {
           InvoiceRemak::create([
               'invoice_id' => $invoice->id,
               'periode_id' => $periode->id,
               'kendaraan' => $remak['kendaraan'],
               'qty' => $remak['qty'],
               'price' => $remak['price'],
           ]);
       }
   }
   ```
4. **Save to `inv_summaries`** (summary table):
   ```php
   InvSummary::create([
       'invoice_id' => $invoice->id,
       'kontrak_id' => $request->kontrak_id,
       'periode_count' => count($request->rental_details),
       'payment_status' => 'unpaid',
       'total' => $total,
   ]);
   ```

**Output:**
- Invoice baru dengan `status = 'draft'`, `payment_status = 'unpaid'`
- Invoice siap dikirim ke customer

---

## 📈 **STATUS WORKFLOW**

### **Kontrak Status:**
```
pending  → (upload file TTD) → active
active   → (invoice lunas) → completed
active   → (gagal bayar) → expired
active   → (dibatalkan) → terminated
pending  → (ditolak) → rejected
```

### **Invoice Status:**
```
draft    → (partial payment) → partial
draft    → (lewat jatuh tempo) → overdue
draft    → (full payment) → lunas
partial  → (lewat jatuh tempo) → overdue
partial  → (full payment) → lunas
overdue  → (full payment) → lunas
```

### **Payment Status:**
```
unpaid → (ada pembayaran) → paid
```

---

## 🔗 **RELASI ANTAR TABEL**

```
inv_penawarans (1) ──▶ (1) inv_kontraks
                │
                └──▶ (1) invoices
                
inv_kontraks (1) ──▶ (1) invoices

inv_penawarans (1) ──▶ (*) inv_penawaran_items
                            │
                            ├──▶ rentals (rental_id FK)
                            └──▶ kendaraan (kendaraan_id FK)

invoices (1) ──▶ (*) invoice_periodes
                      │
                      └──▶ (*) invoice_remaks

invoices (1) ──▶ (*) invoice_payments
invoices (1) ──▶ (1) inv_summaries
invoices (1) ──▶ (1) aging_ars
```

---

## 💡 **KEY POINTS**

### **1. Kontrak HARUS dari Penawaran yang Approved**
```php
$penawarans = InvPenawaran::whereIn('status', ['approved', 'active'])
    ->whereNotIn('id', $usedPenawaranIds) // Exclude yang sudah punya kontrak
    ->latest()
    ->get();
```

### **2. Invoice Dibuat MANUAL (Tidak Otomatis)**
- Admin harus **lookup kontrak** by `no_kontrak`
- System akan **auto-fill** data customer dan rental details
- Admin bisa pilih **periode mana** yang mau di-invoice
- Support **multiple invoices** per kontrak (monthly billing)

### **3. Tracking Invoice per Kontrak**
```php
// Jumlah invoice yang sudah dibuat
$existingCount = Invoice::where('kontrak_id', $kontrak->id)->count();

// Jumlah periode yang sudah ter-cover (PAID)
$paidPeriodesCount = InvSummary::where('kontrak_id', $kontrak->id)
    ->where('payment_status', 'paid')
    ->sum('periode_count');

// Jumlah periode yang sudah ter-cover (ALL = paid + unpaid)
$coveredPeriodesCount = Invoice::where('kontrak_id', $kontrak->id)
    ->withCount('periodes')
    ->get()
    ->sum('periodes_count');
```

### **4. Auto-Expire Kontrak**
```php
// Di InvKontrakController::index()
InvKontrak::whereNotIn('status', ['expired', 'completed', 'terminated'])
    ->whereNotNull('perjanjian_pembayaran')
    ->get()
    ->each(function ($k) {
        $batas = Carbon::parse($k->perjanjian_pembayaran)->startOfDay();
        if (now()->startOfDay()->gt($batas)) {
            $k->update(['status' => 'expired']);
        }
    });
```

**Catatan:** Expire check berjalan setiap kali halaman kontrak dibuka (di-cache 10 menit)

### **5. Multiple Period Invoice**
- 1 Invoice bisa cover **multiple periods** (monthly billing)
- Setiap periode punya **remak items** sendiri
- Remak items berisi **kendaraan + qty + price** untuk periode tersebut
- Kendaraan yang sudah selesai masa sewa **tidak muncul** di periode berikutnya

---

## 🎯 **SUMMARY FLOW**

```
1. User buat Rental Booking (status: booking)
   └─▶ Rental linked ke kendaraan
   
2. User buat Penawaran dari Rental (status: pending)
   └─▶ Penawaran items menyimpan rental_id
   
3. User approve Penawaran (status: approved)
   └─▶ Rental status → aktif
   └─▶ Kendaraan status → disewa
   
4. User buat Kontrak dari Penawaran (status: pending)
   └─▶ Auto-generate draft PDF
   
5. User download draft, TTD, upload → Approve Kontrak (status: active)
   └─▶ Kontrak siap untuk generate Invoice
   
6. User lookup kontrak by no_kontrak
   └─▶ System auto-fill customer data & rental details
   
7. User create Invoice (status: draft, payment: unpaid)
   └─▶ Invoice berisi multiple periods + remak items
   
8. Customer bayar → Update payment status (paid)
   └─▶ Invoice status → lunas
   └─▶ Kontrak status → completed (jika semua invoice lunas)
```

---

## 📁 **FILES INVOLVED**

### **Controllers:**
- `app/Http/Controllers/Admin/InvKontrakController.php`
- `app/Http/Controllers/Admin/InvoicesController.php`
- `app/Http/Controllers/Admin/InvPenawaranController.php`

### **Models:**
- `app/Models/InvKontrak.php`
- `app/Models/Invoice.php`
- `app/Models/InvPenawaran.php`
- `app/Models/InvPenawaranItem.php`
- `app/Models/InvoicePeriode.php`
- `app/Models/InvoiceRemak.php`
- `app/Models/InvSummary.php`

### **Migrations:**
- `database/migrations/2026_06_25_074143_create_inv_kontraks_table.php`
- `database/migrations/2026_06_25_074153_create_invoices_table.php`

### **Views:**
- `resources/views/admin/kontrak/index.blade.php`
- `resources/views/admin/kontrak/draft_pdf.blade.php`
- `resources/views/admin/invoice/index.blade.php`

---

## ⚠️ **POTENTIAL ISSUES & IMPROVEMENTS**

### **1. Invoice Creation is Manual**
**Issue:** Admin harus manual lookup dan create invoice setiap bulan

**Suggestion:** Buat command/scheduler untuk auto-generate invoice:
```php
// app/Console/Commands/GenerateMonthlyInvoices.php
php artisan invoices:generate-monthly
```

### **2. No Invoice Payment Tracking**
**Issue:** Tidak ada table `invoice_payments` untuk track pembayaran partial

**Suggestion:** 
- Buat table `invoice_payments` (id, invoice_id, amount, payment_date, method)
- Update invoice status berdasarkan total pembayaran

### **3. Kontrak Expire Check Not Scheduled**
**Issue:** Expire check hanya jalan saat user buka halaman

**Suggestion:** Buat scheduled task:
```php
// app/Console/Kernel.php
$schedule->command('kontraks:check-expire')->daily();
```

### **4. No Email Notification**
**Issue:** Customer tidak dapat notifikasi invoice via email

**Suggestion:** Implement `InvoiceMail` class yang sudah ada

---

## 🎉 **CONCLUSION**

Alur **Kontrak → Invoice** sudah lengkap dengan:
- ✅ Kontrak creation from approved Penawaran
- ✅ PDF draft generation (preview)
- ✅ Approve workflow (upload TTD file)
- ✅ Invoice lookup by no_kontrak
- ✅ Auto-fill customer data
- ✅ Multiple period support (monthly billing)
- ✅ Payment tracking via status field
- ✅ Expire check for overdue contracts

**Next Steps:**
1. Test complete flow end-to-end
2. Implement auto-invoice generation (monthly scheduler)
3. Add invoice payment tracking
4. Setup email notifications
