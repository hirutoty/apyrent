# ANALISIS ALUR BACKEND DAN FRONTEND INVOICE KEUANGAN

## RINGKASAN SISTEM

Sistem Invoice Keuangan adalah modul komprehensif untuk mengelola alur keuangan dari penawaran hingga pembayaran, yang terdiri dari:
- **Summary**: Rekap status pembayaran per kontrak
- **Penawaran**: Penawaran harga ke customer
- **Kontrak**: Kontrak yang disetujui
- **Invoice**: Tagihan yang diterbitkan
- **Pembayaran (Payments)**: Approval workflow pembayaran
- **Reminders**: Reminder piutang/hutang

---

## 1. STRUKTUR NAVIGASI

### Tab Navigation (dari summary/index.blade.php)
```php
$navItems = [
    ['label' => 'Summary',   'url' => '/admin/summary'],
    ['label' => 'Penawaran', 'url' => '/admin/penawaran'],
    ['label' => 'Kontrak',   'url' => '/admin/kontrak'],
    ['label' => 'Invoice',   'url' => '/admin/invoices'],
    ['label' => 'Payments',  'url' => '/admin/payments'],
    ['label' => 'Reminders', 'url' => '/admin/reminders'],
];
```

---

## 2. MODUL KEUANGAN (Cash Flow & Aging)

### Backend: KeuanganController.php

#### Method: index()
**Fungsi**: Menampilkan data keuangan dengan 5 tab berbeda

**Tab yang tersedia**:
1. **Cash Flow** - Pemasukan & Pengeluaran
2. **Aging AP** - Account Payable (Hutang ke Vendor)
3. **Aging AR** - Account Receivable (Piutang dari Customer)
4. **Reminder AR** - Reminder piutang yang belum dibayar
5. **AR Lunas** - Piutang yang sudah dibayar

**Data yang dikirim ke view**:
```php
// Aging AP (Hutang Vendor)
$agingApData = [
    'aging0_30' => [], 'aging31_60' => [], 'aging61_90' => [], 'aging91_plus' => []
];

// Aging AR (Piutang Customer) 
$agingArData = [
    'aging0_30' => [], 'aging31_60' => [], 'aging61_90' => [], 'aging91_plus' => []
];

// Reminder AR (Belum Lunas)
$reminderArData = [...];

// AR Lunas
$arLunasData = [...];
```

### Frontend: keuangan/index.blade.php

**Tab Interface**:
- Bootstrap tabs dengan 5 sections
- Setiap tab menampilkan DataTables dengan filter dan export
- Export ke Excel menggunakan KeuanganExport.php

**Key Features**:
- Filter by date range
- Aging calculation (hari sejak jatuh tempo)
- Color coding (warning/danger untuk aging)
- Excel export per tab

---

## 3. MODUL SUMMARY (Rekap Per Kontrak)

### Backend: Terintegrasi dengan InvoicesController & PembayaranController

**Fungsi**: Menampilkan rekap status pembayaran per kontrak dalam bentuk accordion

**Data yang ditampilkan**:
```php
// Per kontrak:
- No Kontrak
- Customer
- Total Invoice (dari semua periode)
- Total Dibayar
- Sisa Piutang
- Status pembayaran (badge)
```

### Frontend: summary/index.blade.php

**UI Structure**:
- Accordion per kontrak
- Setiap accordion item menampilkan:
  - Header: No kontrak, customer, total, sisa
  - Body (expandable): Detail invoice per periode
  
**Modal Detail**:
- Invoice detail dengan item breakdown
- History pembayaran
- Chart visualization (via ChartDataController)

**Integration dengan Chart**:
```javascript
// Menggunakan chart-manager.js
// Endpoint: /admin/chart-data?type=summary&kontrak_id={id}
// Display: Bar/Line chart untuk trend pembayaran
```

**Filter & Search**:
- By customer name
- By status (Lunas/Belum Lunas/Partial)
- By date range
- Real-time search

---

## 4. MODUL PENAWARAN (Quotation)

### Backend: InvPenawaranController.php

#### Method: index()
**Route**: GET /admin/penawaran

**Fungsi**: List semua penawaran dengan filter

**Query Builder**:
```php
InvPenawaran::with(['customer', 'member', 'rentals.kendaraan'])
    ->when($request->status, fn($q) => $q->where('status_penawaran', $request->status))
    ->when($request->customer, fn($q) => $q->whereHas('customer', fn($q2) => 
        $q2->where('nama_customer', 'like', "%{$request->customer}%")))
    ->orderBy('created_at', 'desc')
    ->paginate(50);
```

**Status Penawaran**:
- `draft` - Penawaran baru dibuat
- `sent` - Sudah dikirim ke customer
- `approved` - Disetujui customer → Bisa jadi Kontrak
- `rejected` - Ditolak customer
- `expired` - Melewati masa berlaku

#### Method: store()
**Route**: POST /admin/penawaran

**Proses**:
1. Generate nomor penawaran otomatis
2. Parse data customer & rental bookings
3. Parse ketentuan/terms dari form
4. Simpan ke `inv_penawarans` table
5. Simpan relasi rentals ke pivot table
6. Generate PDF draft penawaran

**Validation**:
```php
$request->validate([
    'customer_id' => 'required|exists:customers,id',
    'rental_ids' => 'required|array',
    'tgl_penawaran' => 'required|date',
    'masa_berlaku' => 'required|integer',
]);
```


#### Method: approve()
**Route**: POST /admin/penawaran/{id}/approve

**Fungsi**: Approve penawaran → Siap dikonversi jadi Kontrak

**Proses**:
1. Update status → `approved`
2. Record approval timestamp & user
3. Trigger notification (optional)
4. Return success message

#### Method: generatePenawaranPdf()
**Fungsi**: Generate PDF dokumen penawaran

**Template**: resources/views/admin/penawaran/pdf.blade.php

**Include**:
- Header perusahaan (logo, nama, alamat)
- Detail customer
- Daftar kendaraan yang ditawarkan
- Harga per unit & total
- Terms & conditions
- TTD digital (jika ada)

### Frontend: penawaran/index.blade.php

**UI Features**:
- DataTable dengan server-side processing
- Filter: Status, Customer, Date Range
- Action buttons: View, Edit, Approve, Reject, PDF
- Modal create/edit dengan form wizard
- Preview PDF sebelum finalize

**Form Sections**:
1. **Customer Info**: Autocomplete search customer
2. **Rental Selection**: Multi-select dari rental bookings
3. **Pricing**: Input harga per item, diskon, pajak
4. **Terms**: Rich text editor untuk ketentuan
5. **Preview**: Review sebelum submit

**AJAX Endpoints**:
```javascript
// Customer search autocomplete
GET /admin/penawaran/customer-search?q={query}

// Get rental bookings available
GET /admin/penawaran/rental-bookings

// Get rental detail by no_rental
GET /admin/penawaran/rental-by-no/{no_rental}
```

---

## 5. MODUL KONTRAK (Contract)

### Backend: InvKontrakController.php


#### Method: index()
**Route**: GET /admin/kontrak

**Fungsi**: List kontrak dengan filter dan preview

**Query**:
```php
InvKontrak::with(['customer', 'penawaran', 'member', 'rentals'])
    ->when($status, fn($q) => $q->where('status_kontrak', $status))
    ->orderBy('tgl_kontrak', 'desc')
    ->paginate(50);
```

**Status Kontrak**:
- `draft` - Kontrak baru dibuat dari penawaran
- `active` - Kontrak aktif berjalan
- `completed` - Kontrak selesai
- `terminated` - Kontrak dibatalkan

#### Method: store()
**Route**: POST /admin/kontrak

**Proses Konversi Penawaran → Kontrak**:
1. Validasi penawaran sudah approved
2. Generate nomor kontrak otomatis
3. Copy data dari penawaran:
   - Customer info
   - Rental items
   - Pricing details
   - Terms & conditions
4. Parse pasal-pasal kontrak dari form
5. Generate draft kontrak PDF
6. Update status penawaran → `converted`
7. Simpan ke `inv_kontraks` table

**Validation**:
```php
$request->validate([
    'penawaran_id' => 'required|exists:inv_penawarans,id',
    'tgl_kontrak' => 'required|date',
    'tgl_mulai' => 'required|date',
    'tgl_selesai' => 'required|date|after:tgl_mulai',
    'pasal' => 'required|array', // Pasal-pasal kontrak
]);
```


#### Method: approve()
**Route**: POST /admin/kontrak/{id}/approve

**Proses**:
1. Approve kontrak → Status: `active`
2. Lock editing (tidak bisa edit lagi setelah approved)
3. Auto-generate invoice periods (jika auto-invoice enabled)
4. Record approval by user & timestamp

#### Method: draftPrint()
**Route**: GET /admin/kontrak/{id}/draft-print

**Fungsi**: Generate dan download draft kontrak PDF

**Template**: resources/views/admin/kontrak/draft_pdf.blade.php

**Include**:
- Cover page dengan logo
- Pasal-pasal lengkap (BAB I, II, III, dst)
- Lampiran: Detail kendaraan dan harga
- Halaman TTD (pihak pertama & kedua)
- Materai digital placeholder

### Frontend: kontrak/index.blade.php

**UI Features**:
- List kontrak dengan status badges
- Filter: Status, Customer, Date Range, No Kontrak
- Action buttons:
  - View: Detail kontrak
  - Edit: Edit draft (hanya draft)
  - Approve: Approve kontrak
  - Print: Download PDF
  - Terminate: Batalkan kontrak
  
**Modal Create**:
- Select from approved penawarans
- Load data penawaran otomatis
- Edit pasal-pasal kontrak
- Rich text editor untuk terms
- Preview before save

**Form Pasal Kontrak**:
```javascript
// Dynamic form untuk pasal-pasal
// Bisa add/remove pasal
{
    bab: "BAB I",
    judul: "DEFINISI",
    isi: "Dalam kontrak ini yang dimaksud dengan..."
}
```

---

## 6. MODUL INVOICE (Tagihan)

### Backend: InvoicesController.php


#### Method: index()
**Route**: GET /admin/invoices

**Fungsi**: List semua invoice dengan detail pembayaran

**Query Builder**:
```php
Invoice::with([
    'kontrak.customer', 
    'member',
    'rentals.kendaraan',
    'periodes.remaks',
    'payments' => fn($q) => $q->where('status_approval', 'approved')
])
->when($request->status, fn($q) => $q->where('status_invoice', $request->status))
->when($request->customer, fn($q) => $q->whereHas('kontrak.customer', 
    fn($q2) => $q2->where('nama_customer', 'like', "%{$request->customer}%")))
->orderBy('tgl_invoice', 'desc')
->paginate(50);
```

**Status Invoice**:
- `draft` - Invoice baru dibuat
- `sent` - Sudah dikirim ke customer
- `partial` - Sebagian sudah dibayar
- `paid` - Lunas
- `overdue` - Terlambat bayar
- `cancelled` - Dibatalkan

#### Method: store()
**Route**: POST /admin/invoices

**Proses Pembuatan Invoice**:
1. Lookup kontrak by no_kontrak
2. Generate nomor invoice otomatis (format: INV/YYYY/MM/XXXX)
3. Parse invoice items dari form:
   - Sewa kendaraan (per kendaraan atau paket)
   - Biaya tambahan (BBM, driver, toll, parkir)
   - Pajak (PPN, PPh)
4. Calculate subtotal, tax, grand total
5. Simpan ke `invoices` table
6. Simpan items ke pivot `invoice_rental`
7. Generate periodes (jika berkala)


**Validation**:
```php
$request->validate([
    'kontrak_id' => 'required|exists:inv_kontraks,id',
    'tgl_invoice' => 'required|date',
    'due_date' => 'required|date|after_or_equal:tgl_invoice',
    'rental_ids' => 'required|array',
    'rental_ids.*' => 'exists:rentals,id',
]);
```

#### Method: lookupKontrak()
**Route**: GET /admin/invoices/lookup-kontrak?no={no_kontrak}

**Fungsi**: AJAX endpoint untuk auto-fill form invoice

**Response**:
```json
{
    "kontrak": {
        "id": 123,
        "no_kontrak": "KTR/2024/001",
        "customer": {...},
        "rentals": [...]
    },
    "pricing": {
        "subtotal": 10000000,
        "ppn": 1100000,
        "grand_total": 11100000
    }
}
```

#### Method: computeSummaryTotal()
**Fungsi**: Kalkulasi total invoice real-time

**Kalkulasi**:
```php
// Subtotal dari semua items
$subtotal = $invoice->rentals->sum(fn($r) => 
    $r->pivot->harga_sewa * $r->pivot->qty
);

// Tambahan biaya
$biaya_tambahan = $invoice->biaya_bbm + $invoice->biaya_driver 
                + $invoice->biaya_toll + $invoice->biaya_parkir;

// PPN 11%
$ppn = ($subtotal + $biaya_tambahan) * 0.11;

// PPh 23 (2%)
$pph23 = ($subtotal + $biaya_tambahan) * 0.02;

// Grand Total
$grand_total = $subtotal + $biaya_tambahan + $ppn - $pph23;

return $grand_total;
```


#### Method: print()
**Route**: GET /admin/invoices/{id}/print

**Fungsi**: Generate PDF invoice untuk dikirim ke customer

**Template**: resources/views/admin/invoice/print.blade.php

**Format Invoice**:
- Header: Logo, Nama Perusahaan, No Invoice
- Bill To: Customer info, alamat, NPWP
- Invoice Details: Tanggal, Due Date, Terms
- Item Table:
  ```
  | No | Deskripsi | Qty | Harga | Subtotal |
  | -- | --------- | --- | ----- | -------- |
  | 1  | Sewa Toyota Avanza (Plat B 1234 XYZ) | 1 bulan | 5.000.000 | 5.000.000 |
  | 2  | Biaya BBM | - | 500.000 | 500.000 |
  ```
- Summary:
  ```
  Subtotal      : Rp 5.500.000
  PPN 11%       : Rp   605.000
  PPh 23 (2%)   : Rp  -110.000
  -------------------------
  Grand Total   : Rp 5.995.000
  ```
- Terbilang: "Lima Juta Sembilan Ratus Sembilan Puluh Lima Ribu Rupiah"
- Bank Account info
- Notes & Terms
- TTD & Stempel

#### Method: sendEmail()
**Route**: POST /admin/invoices/{id}/send-email

**Proses**:
1. Generate PDF invoice
2. Ambil email customer dari kontrak
3. Send email dengan attachment PDF
4. Log email sent
5. Update status → `sent`

### Frontend: invoice/index.blade.php


**UI Structure**:
- DataTable dengan kolom:
  - No Invoice
  - Kontrak (No Kontrak)
  - Customer
  - Tanggal Invoice
  - Due Date
  - Grand Total
  - Dibayar
  - Sisa
  - Status (badge dengan warna)
  - Actions

**Filter Panel**:
- Status invoice dropdown
- Customer search (autocomplete)
- Date range picker (tgl invoice)
- Due date range
- Search by no_invoice / no_kontrak

**Action Buttons**:
- **View**: Modal detail invoice dengan breakdown items
- **Edit**: Edit draft invoice (hanya draft)
- **Print PDF**: Download/preview PDF
- **Send Email**: Kirim ke customer via email
- **Add Payment**: Record pembayaran baru
- **Cancel**: Cancel invoice

**Modal Create Invoice**:

**Section 1 - Kontrak Selection**:
```javascript
// Autocomplete no_kontrak
// On select → auto-fill customer info via AJAX
// Endpoint: GET /admin/invoices/lookup-kontrak?no={no_kontrak}
```

**Section 2 - Invoice Details**:
- Tanggal invoice (default: today)
- Due date (configurable, default: +30 days)
- Terms (NET 30, NET 45, etc.)
- PO Number (optional)

**Section 3 - Items**:
Dynamic table untuk add/remove items:
```javascript
items = [
    {
        type: 'rental',  // atau 'additional'
        rental_id: 123,
        deskripsi: 'Sewa Toyota Avanza',
        qty: 1,
        satuan: 'bulan',
        harga: 5000000,
        subtotal: 5000000  // auto-calc
    },
    // ...
]
```


**Section 4 - Biaya Tambahan**:
- Biaya BBM: input number
- Biaya Driver: input number
- Biaya Toll: input number
- Biaya Parkir: input number
- Lain-lain: textarea

**Section 5 - Tax & Summary**:
```javascript
// Auto-calculate on change
subtotal = sum(all items)
biaya_tambahan_total = sum(bbm, driver, toll, parkir)
base = subtotal + biaya_tambahan_total

ppn = base * 0.11
pph23 = base * 0.02
grand_total = base + ppn - pph23

// Display terbilang
terbilang(grand_total)
```

**Section 6 - Periode & Remaks** (Untuk invoice berkala):
- Auto-generate periodes berdasarkan durasi kontrak
- Setiap periode bisa punya multiple remaks (sub-items)
- Manage via modal `Tambah Periode`

**Modal Detail Invoice**:
- Tab 1: Invoice Info & Items
- Tab 2: Payment History
  - List semua pembayaran
  - Total dibayar
  - Sisa piutang
- Tab 3: Activity Log
  - Created by user X
  - Sent to customer via email
  - Payment received
  - etc.

**AJAX Endpoints**:
```javascript
// Auto-fill from kontrak
GET /admin/invoices/lookup-kontrak?no={no}

// Compute total real-time
GET /admin/invoices/{id}/compute-total

// Manage periodes
POST   /admin/invoices/{id}/periodes/generate
GET    /admin/invoices/{id}/periodes
POST   /admin/invoices/{id}/periodes
PUT    /admin/invoices/{id}/periodes/{periode_id}
DELETE /admin/invoices/{id}/periodes/{periode_id}

// Manage remaks per periode
POST   /admin/invoices/{id}/periodes/{periode_id}/remaks
DELETE /admin/invoices/{id}/periodes/{periode_id}/remaks/{remak_id}
```

---

## 7. MODUL PAYMENTS (Pembayaran)

### Backend: PembayaranController.php


#### Method: index()
**Route**: GET /admin/payments

**Fungsi**: List pembayaran dengan approval workflow

**Query**:
```php
Pembayaran::with([
    'invoice.kontrak.customer',
    'member',
    'approver',
    'items.rental' // Per-item tracking
])
->when($status, fn($q) => $q->where('status_approval', $status))
->orderBy('tgl_bayar', 'desc')
->paginate(50);
```

**Status Approval Workflow**:
- `draft` - Baru dibuat, belum submit
- `pending` - Menunggu approval
- `approved` - Approved, payment diterima
- `rejected` - Ditolak approver
- `cancelled` - Dibatalkan

**Per-Item Decision Tracking**:
Sistem ini unique karena approval bisa per-item dalam satu payment:
```php
// Table: pembayaran_items
{
    pembayaran_id: 1,
    rental_id: 123,
    jumlah: 2500000,
    item_decision: 'approved',  // atau 'rejected'
    item_decision_reason: 'Jumlah sesuai invoice',
    item_decided_by: 5,
    item_decided_at: '2024-01-15 10:30:00'
}
```

**Benefit**: Jika pembayaran multi-invoice, bisa approve sebagian item saja.

#### Method: store()
**Route**: POST /admin/payments

**Proses Record Pembayaran**:
1. Validasi invoice_id exists dan belum lunas
2. Validasi jumlah tidak melebihi sisa piutang
3. Parse payment details:
   - Tanggal bayar
   - Metode (Transfer, Cash, Giro, Virtual Account)
   - No Referensi (no transfer, no giro)
   - Bank
   - Bukti transfer (upload file)
4. Jika multi-item payment:
   - Parse `items[]` dari request
   - Simpan per-item ke `pembayaran_items`
   - Set initial `item_decision` = `pending`
5. Set status = `pending` (waiting approval)
6. Kirim notifikasi ke approver


**Validation**:
```php
$request->validate([
    'invoice_id' => 'required|exists:invoices,id',
    'tgl_bayar' => 'required|date',
    'jumlah' => 'required|numeric|min:0',
    'metode_bayar' => 'required|in:transfer,cash,giro,va',
    'bukti_bayar' => 'nullable|file|mimes:jpg,png,pdf|max:5120',
    
    // Jika multi-item
    'items' => 'nullable|array',
    'items.*.rental_id' => 'required_with:items|exists:rentals,id',
    'items.*.jumlah' => 'required_with:items|numeric|min:0',
]);
```

#### Method: approve()
**Route**: POST /admin/payments/{id}/approve

**Approval Workflow**:

**Option 1: Approve All**
```php
// Approve seluruh pembayaran
$pembayaran->update([
    'status_approval' => 'approved',
    'approved_by' => auth()->id(),
    'approved_at' => now(),
    'approval_notes' => $request->notes
]);

// Approve semua items
$pembayaran->items()->update([
    'item_decision' => 'approved',
    'item_decided_by' => auth()->id(),
    'item_decided_at' => now()
]);

// Update invoice status
$this->updateInvoiceStatus($pembayaran->invoice);
```

**Option 2: Approve Partial (Per-Item)**
```php
// Loop items dari request
foreach ($request->item_decisions as $itemId => $decision) {
    PembayaranItem::where('id', $itemId)->update([
        'item_decision' => $decision, // 'approved' or 'rejected'
        'item_decision_reason' => $request->item_reasons[$itemId] ?? null,
        'item_decided_by' => auth()->id(),
        'item_decided_at' => now()
    ]);
}

// Cek apakah semua items sudah decided
$allDecided = $pembayaran->items()->whereNull('item_decision')->count() === 0;

if ($allDecided) {
    // Jika ada item yang approved
    $hasApproved = $pembayaran->items()->where('item_decision', 'approved')->exists();
    
    $pembayaran->update([
        'status_approval' => $hasApproved ? 'approved' : 'rejected',
        'approved_by' => auth()->id(),
        'approved_at' => now()
    ]);
    
    // Update invoice dengan jumlah yang di-approve saja
    $this->updateInvoiceStatus($pembayaran->invoice);
}
```


#### Method: updateInvoiceStatus()
**Fungsi**: Update status invoice berdasarkan total pembayaran

**Logic**:
```php
private function updateInvoiceStatus(Invoice $invoice)
{
    // Hitung total approved payments
    $totalDibayar = $invoice->payments()
        ->where('status_approval', 'approved')
        ->sum('jumlah');
    
    // Atau jika per-item tracking:
    $totalDibayar = PembayaranItem::whereHas('pembayaran', fn($q) => 
            $q->where('invoice_id', $invoice->id)
              ->where('status_approval', 'approved')
        )
        ->where('item_decision', 'approved')
        ->sum('jumlah');
    
    $grandTotal = $invoice->grand_total;
    $sisaPiutang = $grandTotal - $totalDibayar;
    
    // Update status
    if ($sisaPiutang <= 0) {
        $invoice->update(['status_invoice' => 'paid']);
    } elseif ($totalDibayar > 0) {
        $invoice->update(['status_invoice' => 'partial']);
    } else {
        // Cek overdue
        if (now() > $invoice->due_date) {
            $invoice->update(['status_invoice' => 'overdue']);
        }
    }
    
    // Update summary fields
    $invoice->update([
        'total_dibayar' => $totalDibayar,
        'sisa_piutang' => $sisaPiutang
    ]);
}
```

#### Method: reject()
**Route**: POST /admin/payments/{id}/reject

**Proses**:
1. Update status → `rejected`
2. Record rejection reason
3. Record rejector & timestamp
4. Kirim notifikasi ke creator
5. Tidak update invoice status

### Frontend: payments/index.blade.php


**UI Structure**:
- DataTable dengan approval status highlighting
- Kolom:
  - No Payment
  - Invoice (No Invoice)
  - Customer
  - Tanggal Bayar
  - Metode Bayar
  - Jumlah
  - Status Approval (badge)
  - Approver (jika sudah approved)
  - Actions

**Status Badge Colors**:
```php
'draft'     => 'secondary',  // Gray
'pending'   => 'warning',    // Yellow
'approved'  => 'success',    // Green
'rejected'  => 'danger',     // Red
'cancelled' => 'dark'        // Dark gray
```

**Filter Panel**:
- Status approval dropdown
- Customer search
- Invoice search (by no_invoice)
- Date range (tgl_bayar)
- Metode bayar filter

**Modal Create Payment**:

**Step 1 - Invoice Selection**:
```javascript
// Dropdown invoice yang belum lunas
// Show: No Invoice, Customer, Grand Total, Sisa Piutang
// On select → auto-fill sisa piutang
```

**Step 2 - Payment Details**:
- Tanggal bayar (date picker, default: today)
- Jumlah bayar (max: sisa piutang, with validation)
- Metode bayar:
  - Transfer Bank → Show field: Bank, No Rek, No Referensi
  - Cash → Show field: Keterangan
  - Giro → Show field: Bank, No Giro, Tanggal Jatuh Tempo
  - Virtual Account → Show field: VA Number, Provider
- Upload bukti bayar (image/pdf preview)
- Catatan (optional)

**Step 3 - Item Breakdown** (Jika multi-item payment):
Dynamic table per rental item:
```javascript
items = [
    {
        rental_id: 123,
        deskripsi: 'Sewa Toyota Avanza (Jan 2024)',
        invoice_amount: 5000000,  // dari invoice
        paid_before: 2500000,     // sudah dibayar sebelumnya
        remaining: 2500000,       // sisa
        jumlah_bayar: 2500000     // input untuk payment ini (editable)
    },
    // ...
]

// Validation: sum(jumlah_bayar) = jumlah total payment
```


**Modal Approve Payment**:

**Tab 1 - Payment Info**:
- Review payment details
- View bukti bayar (image preview atau download PDF)
- Invoice details & sisa piutang

**Tab 2 - Item Decisions** (Jika multi-item):
Table dengan checkbox per item:
```
| No | Deskripsi | Jumlah Bayar | Decision | Reason |
| -- | --------- | ------------ | -------- | ------ |
| 1  | Sewa Avanza Jan 2024 | 2.500.000 | [✓] Approve [ ] Reject | Jumlah sesuai |
| 2  | Sewa Innova Jan 2024 | 3.000.000 | [✓] Approve [ ] Reject | OK |
```

**Actions**:
- **Approve All**: Approve semua item sekaligus
- **Approve Selected**: Approve item yang di-check saja
- **Reject**: Reject payment dengan reason

**Approval Notes**:
- Required jika reject
- Optional jika approve
- Tersimpan untuk audit trail

**Post-Approval Actions**:
- Auto-update invoice status
- Send notification ke creator
- Generate receipt (optional)
- Record to activity log

---

## 8. MODUL REMINDERS (Pengingat Piutang/Hutang)

### Backend: Terintegrasi dengan KeuanganController

#### Reminder AR (Account Receivable - Piutang Customer)

**Command**: app/Console/Commands/ReminderRentalCommand.php

**Schedule**: Jalan setiap hari via cron
```php
// In app/Console/Kernel.php
$schedule->command('reminder:rental')->daily();
```

**Logic**:
```php
// Ambil invoice yang belum lunas & sudah lewat due date
$overdueInvoices = Invoice::where('status_invoice', '!=', 'paid')
    ->where('due_date', '<', now())
    ->with('kontrak.customer')
    ->get();

foreach ($overdueInvoices as $invoice) {
    $daysOverdue = now()->diffInDays($invoice->due_date);
    
    // Kirim reminder berdasarkan aging
    if (in_array($daysOverdue, [1, 7, 14, 30, 60, 90])) {
        // Send email reminder
        Mail::to($invoice->kontrak->customer->email)
            ->send(new ReminderInvoiceOverdue($invoice, $daysOverdue));
        
        // Log reminder
        ReminderLog::create([
            'type' => 'invoice_overdue',
            'invoice_id' => $invoice->id,
            'days_overdue' => $daysOverdue,
            'sent_at' => now()
        ]);
    }
}
```


#### Reminder AP (Account Payable - Hutang ke Vendor)

**Command**: app/Console/Commands/ReminderHutangVendorCommand.php

**Logic**: Similar seperti AR, tapi untuk hutang ke vendor

**Integration**: Data dari Purchase Orders atau Service Incidents yang belum dibayar

### Frontend: reminders/index.blade.php (atau tab di keuangan/index.blade.php)

**Tab: Reminder AR**

**Kolom**:
- No Invoice
- Customer
- Tanggal Invoice
- Due Date
- Overdue (hari)
- Grand Total
- Sisa Piutang
- Last Reminder Sent
- Actions

**Color Coding**:
```php
$agingClass = match(true) {
    $daysOverdue >= 90 => 'table-danger',   // Red
    $daysOverdue >= 60 => 'table-warning',  // Yellow
    $daysOverdue >= 30 => 'table-info',     // Blue
    default => ''
};
```

**Actions**:
- **Send Reminder**: Manual trigger reminder email
- **View Invoice**: Detail invoice
- **View Payments**: History pembayaran
- **Add Payment**: Record pembayaran baru

**Export**:
- Excel export dengan aging breakdown
- Include: Customer, Invoice, Amount, Days Overdue, Contact Info

---

## 9. DIAGRAM ALUR LENGKAP

### Flow: Penawaran → Kontrak → Invoice → Payment

```
┌─────────────────┐
│  1. PENAWARAN   │
│  (Quotation)    │
└────────┬────────┘
         │
         │ Customer setuju
         ↓
┌─────────────────┐
│  2. KONTRAK     │
│  (Contract)     │
└────────┬────────┘
         │
         │ Kontrak approved & active
         ↓
┌─────────────────┐
│  3. INVOICE     │
│  (Tagihan)      │
└────────┬────────┘
         │
         │ Invoice sent to customer
         ↓
┌─────────────────┐
│  4. PAYMENT     │
│  (Pembayaran)   │
└────────┬────────┘
         │
         │ Payment pending approval
         ↓
┌─────────────────┐
│  5. APPROVAL    │
│  Workflow       │
└────────┬────────┘
         │
         │ Approved
         ↓
┌─────────────────┐
│  6. INVOICE     │
│  Status Update  │
│  (Partial/Paid) │
└────────┬────────┘
         │
         │ If not paid by due date
         ↓
┌─────────────────┐
│  7. REMINDER    │
│  Auto Send      │
└─────────────────┘
```

