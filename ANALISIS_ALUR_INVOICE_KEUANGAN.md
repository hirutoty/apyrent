# 📊 ANALISIS ALUR INVOICE KEUANGAN

## 🎯 Overview
Dokumen ini menjelaskan alur lengkap sistem invoice keuangan yang mencakup: **Summary, Penawaran, Kontrak, Invoice, Pembayaran, dan Reminder**.

---

## 📋 TABLE OF CONTENTS
1. [Struktur Database](#struktur-database)
2. [Alur Backend](#alur-backend)
3. [Alur Frontend](#alur-frontend)
4. [Patokan Status LUNAS](#patokan-status-lunas)
5. [Flow Diagram](#flow-diagram)

---

## 🗄️ STRUKTUR DATABASE

### 1. **Tabel Utama**

#### `penawarans` (Penawaran/Quotation)
```sql
- id
- no_penawaran
- member_id
- tanggal_penawaran
- tanggal_berlaku
- status (draft, sent, approved, rejected)
- total_harga
- ppn_persen
- pph_persen
- created_at, updated_at
```

#### `penawaran_items` (Detail Kendaraan dalam Penawaran)
```sql
- id
- penawaran_id
- kendaraan_id
- harga_sewa
- durasi_hari / durasi_bulan
- subtotal
- created_at, updated_at
```

#### `kontrak` (Kontrak dari Penawaran yang Approved)
```sql
- id
- no_kontrak
- penawaran_id
- member_id
- tanggal_mulai
- tanggal_selesai
- total_nilai_kontrak
- status (aktif, selesai, batal)
- created_at, updated_at
```

#### `bookings` (Group Rental - Multi Kendaraan)
```sql
- id
- no_rental (GROUP ID - sama untuk semua kendaraan dalam 1 booking)
- member_id
- id_penawaran (relasi ke penawaran jika ada)
- tanggal_booking
- ppn_persen (PPN untuk SELURUH booking)
- pph_persen (PPH untuk SELURUH booking)
- nominal_dp (DP total untuk booking)
- nominal_pelunasan (Pelunasan total untuk booking)
- status_pembayaran (belum_bayar, dp, partial, lunas)
- bukti_dp, bukti_pelunasan, bukti_lunas
- created_at, updated_at
```

#### `rentals` (Detail Rental per Kendaraan)
```sql
- id
- no_rental (GROUP ID - sama dengan booking)
- kendaraan_id
- member_id
- sopir_id
- penawaran_item_id (relasi ke penawaran_items jika ada)
- tipe_rental (harian, bulanan, tahunan)
- biaya_perkendaraan (rate per periode)
- durasi_bulan / durasi_hari
- biaya_dasar (subtotal kendaraan saja)
- total_biaya (biaya_dasar + driver + ppn - pph) - FINAL AMOUNT
- ppn_persen (PPN individual per rental - jarang dipakai)
- pph_persen (PPH individual per rental - jarang dipakai)
- nominal_dp (DP per rental - jika tidak ada DP booking)
- nominal_pelunasan (Pelunasan per rental - jika tidak ada booking)
- status_pembayaran (belum_bayar, dp, partial, lunas)
- status (pending, aktif, selesai, batal)
- status_kunci (dengan_sopir, tanpa_sopir)
- status_pembookingan (include, exclude) - untuk biaya driver
- tanggal_mulai
- tanggal_selesai
- created_at, updated_at
```

#### `invoices` (Invoice per Periode/Tagihan)
```sql
- id
- no_invoice (INV-YYYYMM-XXXX)
- no_rental (relasi ke booking/rental group)
- member_id
- invoice_date
- due_date
- subtotal (total dari invoice_periodes)
- ppn_persen
- ppn_nominal
- pph_persen
- pph_nominal
- total (subtotal + ppn_nominal) - STORED IN DB
- payment_status (unpaid, partial, paid)
- created_at, updated_at
```

#### `invoice_periodes` (Detail Periode dalam Invoice)
```sql
- id
- invoice_id
- start_date (periode_awal)
- end_date (periode_akhir)
- subtotal (amount untuk periode ini)
- created_at, updated_at
```

#### `invoice_remark` (Catatan/Keterangan Invoice)
```sql
- id
- inv_id (invoice_id)
- item_name (keterangan/remark)
- created_at, updated_at
```

#### `payments` (Pembayaran Invoice)
```sql
- id
- invoice_id
- payment_date
- amount (nominal yang dibayar - setelah dipotong PPH)
- payment_method (tunai, transfer, dll)
- bukti_bayar (file upload)
- payment_status (pending, completed)
- created_at, updated_at
```

#### `keuangan` (Jurnal Keuangan/Ledger)
```sql
- id
- no_bukti
- tanggal
- keterangan
- kategori_pemasukan / kategori_pengeluaran
- pemasukan (debit)
- pengeluaran (credit)
- created_at, updated_at
```

#### `bukubesar` (General Ledger/Buku Besar)
```sql
- id
- no_bukti
- tanggal
- keterangan
- akun (COA - Chart of Accounts)
- debit
- kredit
- created_at, updated_at
```

---

## ⚙️ ALUR BACKEND

### 1. **Penawaran (Quotation)**
**Controller**: `InvPenawaranController`

#### Flow:
1. **Create Penawaran** (`store`)
   - Input: member, tanggal, daftar kendaraan (kendaraan_id, harga_sewa, durasi)
   - Simpan ke tabel `penawarans` dan `penawaran_items`
   - Status awal: `draft`

2. **Approve Penawaran** (`updateStatus`)
   - Update status → `approved`
   - **Auto-create Kontrak**:
     ```php
     Kontrak::create([
         'no_kontrak' => generateNoKontrak(),
         'penawaran_id' => $penawaran->id,
         'member_id' => $penawaran->member_id,
         'total_nilai_kontrak' => $penawaran->total_harga,
         'status' => 'aktif'
     ]);
     ```

3. **Generate PDF** (`pdf`, `print`)
   - View: `resources/views/admin/penawaran/pdf.blade.php`
   - Export: logo, detail member, daftar kendaraan, total harga

---

### 2. **Kontrak**
**Controller**: `KontrakController` (asumsi, belum di-read detail)

#### Flow:
1. **View Kontrak**
   - Tampilkan kontrak yang di-generate dari penawaran approved
   - Relasi: `Kontrak → Penawaran → PenawaranItems`

2. **Print Kontrak**
   - View: `resources/views/admin/kontrak/draft_pdf.blade.php`
   - Cetak dokumen kontrak formal

---

### 3. **Booking & Rental**
**Controller**: `BookingController`, `RentalController`

#### Flow:
1. **Create Booking** (`RentalController::store`)
   ```php
   // Generate no_rental (GROUP ID)
   $noRental = generateNoRental(); // e.g., RNT-20261129-001
   
   // Loop untuk setiap kendaraan
   foreach ($kendaraans as $kendaraan) {
       Rental::create([
           'no_rental' => $noRental, // SAMA untuk semua kendaraan
           'kendaraan_id' => $kendaraan['id'],
           'member_id' => $request->member_id,
           'penawaran_item_id' => $kendaraan['penawaran_item_id'] ?? null,
           'tipe_rental' => $kendaraan['tipe_rental'],
           'biaya_perkendaraan' => $kendaraan['biaya_perkendaraan'],
           'durasi_bulan' => $kendaraan['durasi'],
           'biaya_dasar' => $kendaraan['biaya_perkendaraan'] * $kendaraan['durasi'],
           'total_biaya' => $calculatedTotal, // biaya_dasar + driver + ppn - pph
           'status_pembayaran' => 'belum_bayar',
           'status' => 'pending'
       ]);
   }
   
   // Create Booking (optional - untuk group metadata)
   Booking::create([
       'no_rental' => $noRental,
       'member_id' => $request->member_id,
       'id_penawaran' => $request->penawaran_id ?? null,
       'ppn_persen' => $request->ppn_persen_global,
       'pph_persen' => $request->pph_persen_global
   ]);
   ```

2. **View Booking Detail** (`BookingController::showBooking`)
   ```php
   // Get all rentals with same no_rental
   $rentals = Rental::where('no_rental', $no_rental)->get();
   
   // Calculate total
   $totalBiayaKendaraan = $rentals->sum('biaya_dasar');
   $totalBiayaDriver = $rentals->sum(function($r) { 
       return calculateDriverCost($r); 
   });
   $subtotal = $totalBiayaKendaraan + $totalBiayaDriver;
   
   // PPN & PPH dari Booking (bukan dari Rental individual)
   $booking = Booking::where('no_rental', $no_rental)->first();
   $ppnNominal = $subtotal * $booking->ppn_persen / 100;
   $pphNominal = ($subtotal + $ppnNominal) * $booking->pph_persen / 100;
   $totalBiaya = $subtotal + $ppnNominal - $pphNominal;
   
   // Calculate payments
   $totalDp = $booking->nominal_dp ?? $rentals->sum('nominal_dp');
   $totalPelunasan = $booking->nominal_pelunasan ?? $rentals->sum('nominal_pelunasan');
   $totalInvoicePayments = $booking->getInvoicePaymentSummary()->sum('total_paid');
   $sisaTagihan = $totalBiaya - $totalDp - $totalPelunasan - $totalInvoicePayments;
   
   // Determine global payment status
   $totalTerbayar = $totalDp + $totalPelunasan + $totalInvoicePayments;
   if ($totalTerbayar >= $totalBiaya) {
       $globalPaymentStatus = 'paid'; // LUNAS
   } elseif ($totalTerbayar > 0) {
       $globalPaymentStatus = 'partial'; // PARTIAL
   } else {
       $globalPaymentStatus = 'unpaid'; // BELUM BAYAR
   }
   ```

3. **Update Pembayaran DP/Pelunasan** (`BookingController::updatePembayaranDokumen`)
   ```php
   // Update DP
   if ($request->has('nominal_dp')) {
       $booking->nominal_dp = $request->nominal_dp;
       $booking->bukti_dp = uploadFile($request->file('bukti_dp'));
       $booking->status_pembayaran = 'dp';
   }
   
   // Update Pelunasan
   if ($request->has('nominal_pelunasan')) {
       $booking->nominal_pelunasan = $request->nominal_pelunasan;
       $booking->bukti_pelunasan = uploadFile($request->file('bukti_pelunasan'));
       
       // Check if fully paid
       $totalBayar = $booking->nominal_dp + $booking->nominal_pelunasan;
       if ($totalBayar >= $booking->getTotalBiaya()) {
           $booking->status_pembayaran = 'lunas';
           
           // Distribute pelunasan to individual rentals
           $this->distributePelunasanToRentals($booking);
       }
   }
   
   $booking->save();
   
   // Catat ke Keuangan & Buku Besar
   $this->catatPembayaranKeKeuangan($booking, 'dp', $booking->nominal_dp);
   ```

4. **Distribute Pelunasan to Rentals** (private method)
   ```php
   private function distributePelunasanToRentals($booking)
   {
       $rentals = Rental::where('no_rental', $booking->no_rental)->get();
       $totalPelunasan = $booking->nominal_pelunasan;
       $totalBiayaAllRentals = $rentals->sum('total_biaya');
       
       foreach ($rentals as $rental) {
           // Hitung proporsi
           $proporsi = $rental->total_biaya / $totalBiayaAllRentals;
           $pelunasanRental = $totalPelunasan * $proporsi;
           
           $rental->nominal_pelunasan = $pelunasanRental;
           $rental->status_pembayaran = 'lunas';
           $rental->save();
       }
   }
   ```

---

### 4. **Invoice**
**Controller**: `InvoiceController` (asumsi)

#### Flow:
1. **Generate Invoice** (manual atau auto)
   ```php
   // Create Invoice
   $invoice = Invoice::create([
       'no_invoice' => generateNoInvoice(), // INV-202611-0015
       'no_rental' => $noRental,
       'member_id' => $rental->member_id,
       'invoice_date' => now(),
       'due_date' => now()->addDays(30),
       'ppn_persen' => $booking->ppn_persen,
       'pph_persen' => $booking->pph_persen,
       'payment_status' => 'unpaid'
   ]);
   
   // Add periode(s)
   foreach ($periodes as $periode) {
       InvoicePeriode::create([
           'invoice_id' => $invoice->id,
           'start_date' => $periode['start'],
           'end_date' => $periode['end'],
           'subtotal' => $periode['amount']
       ]);
   }
   
   // Calculate total (via model method)
   $invoice->total = $invoice->computeTotal(); // subtotal + ppn
   $invoice->save();
   ```

2. **Compute Total** (Model Method: `Invoice::computeTotal()`)
   ```php
   public function computeTotal()
   {
       // Sum all periode subtotals
       $subtotal = $this->periodes()->sum('subtotal');
       
       // Add PPN
       $ppnNominal = round($subtotal * $this->ppn_persen / 100);
       
       // Total = Subtotal + PPN (PPH NOT included in invoice total)
       $total = $subtotal + $ppnNominal;
       
       return $total;
   }
   ```

3. **Invoice Payment Summary** (Model Method: `Invoice::getInvoicePaymentSummary()`)
   ```php
   // Dalam Model Booking
   public function getInvoicePaymentSummary()
   {
       $invoices = Invoice::where('no_rental', $this->no_rental)
           ->with('payments')
           ->get();
       
       $summary = [];
       foreach ($invoices as $invoice) {
           $totalPaid = $invoice->payments->sum('amount');
           $summary[] = [
               'invoice_no' => $invoice->no_invoice,
               'invoice_total' => $invoice->computeTotal(),
               'total_paid' => $totalPaid,
               'remaining' => $invoice->computeTotal() - $totalPaid
           ];
       }
       
       return collect($summary);
   }
   ```

---

### 5. **Pembayaran (Payments)**
**Controller**: `PembayaranController`

#### Flow:
1. **Create Payment** (`store`)
   ```php
   // Find invoice
   $invoice = Invoice::findOrFail($request->invoice_id);
   
   // Calculate amount (after PPH deduction)
   $invoiceTotal = $invoice->computeTotal(); // subtotal + ppn
   $pphNominal = round($invoiceTotal * $invoice->pph_persen / 100);
   $amountToPay = $invoiceTotal - $pphNominal; // WHAT CUSTOMER PAYS
   
   // Create payment
   $payment = Payment::create([
       'invoice_id' => $invoice->id,
       'payment_date' => $request->payment_date ?? now(),
       'amount' => $request->amount, // Should be = $amountToPay
       'payment_method' => $request->payment_method,
       'bukti_bayar' => uploadFile($request->file('bukti_bayar')),
       'payment_status' => 'completed'
   ]);
   
   // Update invoice payment status
   $totalPaid = $invoice->payments()->sum('amount');
   if ($totalPaid >= $invoiceTotal) {
       $invoice->payment_status = 'paid';
   } elseif ($totalPaid > 0) {
       $invoice->payment_status = 'partial';
   }
   $invoice->save();
   
   // Catat ke Keuangan & Buku Besar
   Keuangan::create([
       'no_bukti' => $payment->id,
       'tanggal' => $payment->payment_date,
       'keterangan' => 'Pembayaran Invoice ' . $invoice->no_invoice,
       'kategori_pemasukan' => 'pendapatan_sewa',
       'pemasukan' => $payment->amount
   ]);
   
   BukuBesar::create([
       'no_bukti' => $payment->id,
       'tanggal' => $payment->payment_date,
       'keterangan' => 'Pembayaran Invoice ' . $invoice->no_invoice,
       'akun' => 'kas',
       'debit' => $payment->amount,
       'kredit' => 0
   ]);
   ```

2. **View Payment Form** (`create`)
   - View: `resources/views/admin/payments/index.blade.php`
   - Tampilkan form dengan:
     - Invoice dropdown (filter by unpaid/partial)
     - Amount (auto-fill = invoice total - pph)
     - Payment method
     - Upload bukti bayar

---

### 6. **Summary (Keuangan)**
**Controller**: `SummaryController` (asumsi) atau `KeuanganController`

#### Flow:
1. **View Summary** (`index`)
   ```php
   // Get all invoices with payment summary
   $invoices = Invoice::with(['member', 'periodes', 'payments', 'remaks'])
       ->orderBy('invoice_date', 'desc')
       ->get();
   
   // Transform data
   $summaryData = $invoices->map(function($invoice) {
       $totalPaid = $invoice->payments->sum('amount');
       $invoiceTotal = $invoice->computeTotal();
       $remainingAmount = $invoiceTotal - $totalPaid;
       
       // Get remark from invoice_remark table
       $remarks = $invoice->remaks->pluck('item_name')->join(', ');
       
       return [
           'no_invoice' => $invoice->no_invoice,
           'member' => $invoice->member->nama_lengkap,
           'invoice_date' => $invoice->invoice_date,
           'due_date' => $invoice->due_date,
           'subtotal' => $invoice->subtotal,
           'ppn' => $invoice->ppn_persen . '%',
           'ppn_nominal' => $invoice->ppn_nominal,
           'pph' => $invoice->pph_persen . '%',
           'pph_nominal' => $invoice->pph_nominal,
           'total' => $invoiceTotal,
           'paid' => $totalPaid,
           'remaining' => $remainingAmount,
           'payment_status' => $invoice->payment_status,
           'remarks' => $remarks
       ];
   });
   
   return view('admin.summary.index', compact('summaryData'));
   ```

2. **Export Summary** (`export`)
   - Class: `App\Exports\SummaryExport`
   - Format: Excel/CSV dengan kolom:
     - No Invoice, Member, Date, Subtotal, PPN, PPH, Total, Paid, Remaining, Status, Remark

---

### 7. **Reminder**
**Controller**: `ReminderController` (via Command/Scheduled Task)

#### Flow:
1. **Check Overdue Invoices** (Scheduled Command)
   ```php
   // File: app/Console/Commands/ReminderRentalCommand.php
   
   public function handle()
   {
       $today = Carbon::now();
       
       // Get overdue invoices
       $overdueInvoices = Invoice::where('payment_status', '!=', 'paid')
           ->whereDate('due_date', '<', $today)
           ->with('member')
           ->get();
       
       foreach ($overdueInvoices as $invoice) {
           // Send email reminder
           \Mail::to($invoice->member->email)->send(
               new InvoiceReminderMail($invoice)
           );
           
           // Log reminder
           \Log::info('Reminder sent', [
               'invoice' => $invoice->no_invoice,
               'member' => $invoice->member->nama_lengkap,
               'overdue_days' => $today->diffInDays($invoice->due_date)
           ]);
       }
   }
   ```

2. **Schedule Configuration** (`app/Console/Kernel.php`)
   ```php
   protected function schedule(Schedule $schedule)
   {
       // Run every day at 9 AM
       $schedule->command('reminder:rental')
           ->dailyAt('09:00')
           ->timezone('Asia/Jakarta');
   }
   ```

---

## 🖥️ ALUR FRONTEND

### 1. **Penawaran**
**View**: `resources/views/admin/penawaran/index.blade.php`

#### Components:
- **DataTable**: List semua penawaran
  - Kolom: No Penawaran, Member, Tanggal, Total, Status, Actions
  - Filter: Status (draft, sent, approved, rejected)
  - Actions: View, Edit, Delete, Approve, Print PDF

- **Form Create/Edit**: `penawaran/create.blade.php`
  - Input: Member (dropdown), Tanggal Penawaran, Tanggal Berlaku
  - Dynamic kendaraan selection:
    - Add/Remove kendaraan rows
    - Auto-calculate subtotal per row
    - Grand total dengan PPN/PPH

- **PDF View**: `penawaran/pdf.blade.php`
  - Header: Logo, company info
  - Body: Detail member, daftar kendaraan, pricing
  - Footer: Terms & conditions

---

### 2. **Kontrak**
**View**: `resources/views/admin/kontrak/index.blade.php`

#### Components:
- **DataTable**: List kontrak aktif
  - Kolom: No Kontrak, Member, Periode, Total Nilai, Status
  - Link ke penawaran asal

- **Detail View**: `kontrak/show.blade.php`
  - Info kontrak lengkap
  - Tombol: Print Draft, Download PDF

- **Print View**: `kontrak/draft_print.blade.php`
  - Template formal dokumen kontrak

---

### 3. **Booking & Rental**
**View**: 
- `resources/views/admin/rental/_form_multi_vehicle.blade.php` (Form)
- `resources/views/admin/booking/show_booking.blade.php` (Detail)
- `resources/views/admin/rental/show.blade.php` (Detail per kendaraan)

#### Components:

##### A. Form Multi Vehicle (`_form_multi_vehicle.blade.php`)
```html
<!-- Ringkasan Total Booking Section -->
<div id="ringkasanTotalBookingSection">
    <h3>Ringkasan Total Booking</h3>
    
    <!-- Subtotal (sum all kendaraan) -->
    <div>
        <span>Subtotal (<span id="totalKendaraanCount">1</span> kendaraan):</span>
        <span>Rp <span id="subtotalBeforeTax">0</span></span>
    </div>
    
    <!-- PPN (global for all rentals) -->
    <div>
        <span>PPN:</span>
        <input type="number" id="ppn_persen_global" oninput="updateGrandTotal()">
        <span>+ Rp <span id="ppnNominal">0</span></span>
    </div>
    
    <!-- PPH (global for all rentals) -->
    <div>
        <span>PPH:</span>
        <input type="number" id="pph_persen_global" oninput="updateGrandTotal()">
        <span>- Rp <span id="pphNominal">0</span></span>
    </div>
    
    <!-- Grand Total -->
    <div>
        <span>GRAND TOTAL:</span>
        <span>Rp <span id="grandTotal">0</span></span>
    </div>
    
    <!-- Rekening Section -->
    <div id="rental_ppn_rekening_section">
        <input type="text" name="nama_bank_ppn">
        <input type="text" name="no_rekening_ppn">
        <input type="text" name="nama_pemilik_ppn">
    </div>
</div>

<!-- JavaScript for calculation -->
<script>
function updateGrandTotal() {
    // Get all kendaraan rows
    let subtotal = 0;
    document.querySelectorAll('.kendaraan-row').forEach(row => {
        let biaya = parseFloat(row.querySelector('[name*="biaya_perkendaraan"]').value) || 0;
        let durasi = parseFloat(row.querySelector('[name*="durasi"]').value) || 0;
        subtotal += biaya * durasi;
    });
    
    // Calculate PPN & PPH
    let ppnPersen = parseFloat(document.getElementById('ppn_persen_global').value) || 0;
    let pphPersen = parseFloat(document.getElementById('pph_persen_global').value) || 0;
    
    let ppnNominal = Math.round(subtotal * ppnPersen / 100);
    let afterPpn = subtotal + ppnNominal;
    let pphNominal = Math.round(afterPpn * pphPersen / 100);
    let grandTotal = afterPpn - pphNominal;
    
    // Update UI
    document.getElementById('subtotalBeforeTax').textContent = formatRupiah(subtotal);
    document.getElementById('ppnNominal').textContent = formatRupiah(ppnNominal);
    document.getElementById('pphNominal').textContent = formatRupiah(pphNominal);
    document.getElementById('grandTotal').textContent = formatRupiah(grandTotal);
}

function toggleRingkasanTotalBooking() {
    // Always show (no longer hidden)
    document.getElementById('ringkasanTotalBookingSection').classList.remove('hidden');
}
</script>
```

##### B. Booking Detail (`show_booking.blade.php`)
```php
@php
    // Calculate total terbayar
    $totalTerbayar = ($totalDp ?? 0) + ($totalPelunasan ?? 0) + ($totalInvoicePayments ?? 0);
    
    // Determine global payment status
    if ($totalTerbayar >= ($totalBiaya ?? 0)) {
        $globalPaymentStatus = 'paid'; // LUNAS
    } elseif ($totalTerbayar > 0) {
        $globalPaymentStatus = 'partial'; // PARTIAL
    } else {
        $globalPaymentStatus = 'unpaid'; // BELUM BAYAR
    }
@endphp

<!-- Status Badge -->
<span class="badge badge-{{ $globalPaymentStatus === 'paid' ? 'success' : ($globalPaymentStatus === 'partial' ? 'warning' : 'danger') }}">
    {{ strtoupper($globalPaymentStatus) }}
</span>

<!-- Payment Summary -->
<div class="payment-summary">
    <div class="row">
        <div class="col">Total Biaya:</div>
        <div class="col">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="col">DP:</div>
        <div class="col">Rp {{ number_format($totalDp, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="col">Pelunasan:</div>
        <div class="col">Rp {{ number_format($totalPelunasan, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="col">Invoice Payments:</div>
        <div class="col">Rp {{ number_format($totalInvoicePayments, 0, ',', '.') }}</div>
    </div>
    <div class="row total">
        <div class="col">Sisa Tagihan:</div>
        <div class="col">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Invoice Payment Breakdown -->
@if($invoicePaymentBreakdown->isNotEmpty())
    <table>
        <thead>
            <tr>
                <th>No Invoice</th>
                <th>Total Invoice</th>
                <th>Terbayar</th>
                <th>Sisa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoicePaymentBreakdown as $inv)
                <tr>
                    <td>{{ $inv['invoice_no'] }}</td>
                    <td>Rp {{ number_format($inv['invoice_total'], 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($inv['total_paid'], 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($inv['remaining'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- List Rentals -->
@foreach($rentals as $rental)
    <div class="rental-card">
        <h4>{{ $rental->kendaraan->merk }} - {{ $rental->kendaraan->nopol }}</h4>
        <p>Tipe: {{ ucfirst($rental->tipe_rental) }}</p>
        <p>Biaya: Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</p>
        <p>Status: 
            <span class="badge badge-{{ $rental->status_pembayaran === 'lunas' ? 'success' : 'warning' }}">
                {{ strtoupper($rental->status_pembayaran) }}
            </span>
        </p>
    </div>
@endforeach
```

##### C. Rental Detail (`show.blade.php`)
```php
@php
    // Calculate payment summary
    $sudahBayar = ($rental->nominal_dp ?? 0) + ($rental->nominal_pelunasan ?? 0);
    if ($rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas) {
        $sudahBayar = $rental->total_biaya;
    }
    
    // Calculate remaining (dari controller: $sisaTagihan)
    $sisaTagihan = $rental->total_biaya - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0) - ($totalInvoicePayments ?? 0);
@endphp

<!-- Payment Info -->
<div class="payment-info">
    <div>Total Biaya: Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</div>
    <div>Sudah Bayar: Rp {{ number_format($sudahBayar, 0, ',', '.') }}</div>
    <div>Via Invoice: Rp {{ number_format($totalInvoicePayments, 0, ',', '.') }}</div>
    <div>Sisa: Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</div>
</div>

<!-- Invoice Payment Detail -->
@if($invoicePaymentBreakdown->isNotEmpty())
    <h5>Pembayaran via Invoice:</h5>
    <ul>
        @foreach($invoicePaymentBreakdown as $inv)
            <li>{{ $inv['invoice_no'] }}: Rp {{ number_format($inv['total_paid'], 0, ',', '.') }}</li>
        @endforeach
    </ul>
@endif
```

---

### 4. **Invoice**
**View**: 
- `resources/views/admin/invoice/index.blade.php` (List)
- `resources/views/admin/invoice/show.blade.php` (Detail)
- `resources/views/admin/invoice/print.blade.php` (Print)

#### Components:

##### A. Invoice List (`index.blade.php`)
```html
<table id="invoiceTable" class="table">
    <thead>
        <tr>
            <th>No Invoice</th>
            <th>Member</th>
            <th>Tanggal</th>
            <th>Jatuh Tempo</th>
            <th>Total</th>
            <th>Terbayar</th>
            <th>Sisa</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoices as $invoice)
            @php
                $invoiceTotal = $invoice->computeTotal();
                $totalPaid = $invoice->payments->sum('amount');
                $remaining = $invoiceTotal - $totalPaid;
            @endphp
            <tr>
                <td>{{ $invoice->no_invoice }}</td>
                <td>{{ $invoice->member->nama_lengkap }}</td>
                <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                <td>{{ $invoice->due_date->format('d M Y') }}</td>
                <td>Rp {{ number_format($invoiceTotal, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalPaid, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                <td>
                    <span class="badge badge-{{ $invoice->payment_status === 'paid' ? 'success' : ($invoice->payment_status === 'partial' ? 'warning' : 'danger') }}">
                        {{ strtoupper($invoice->payment_status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('invoice.show', $invoice->id) }}" class="btn btn-sm btn-info">
                        <i class="fa fa-eye"></i> Detail
                    </a>
                    <a href="{{ route('invoice.print', $invoice->id) }}" class="btn btn-sm btn-primary" target="_blank">
                        <i class="fa fa-print"></i> Print
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
```

##### B. Invoice Detail (`show.blade.php`)
```php
<!-- Invoice Header -->
<div class="invoice-header">
    <h2>Invoice {{ $invoice->no_invoice }}</h2>
    <p>Tanggal: {{ $invoice->invoice_date->format('d F Y') }}</p>
    <p>Jatuh Tempo: {{ $invoice->due_date->format('d F Y') }}</p>
</div>

<!-- Member Info -->
<div class="member-info">
    <h4>Kepada:</h4>
    <p>{{ $invoice->member->nama_lengkap }}</p>
    <p>{{ $invoice->member->alamat }}</p>
    <p>{{ $invoice->member->no_telp }}</p>
</div>

<!-- Invoice Periodes -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Periode</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->periodes as $index => $periode)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($periode->start_date)->format('d M Y') }} - 
                    {{ \Carbon\Carbon::parse($periode->end_date)->format('d M Y') }}
                </td>
                <td>Rp {{ number_format($periode->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Invoice Total -->
@php
    $invoiceSubtotal = $invoice->periodes->sum('subtotal');
    $ppnNominal = round($invoiceSubtotal * $invoice->ppn_persen / 100);
    $pphNominal = round(($invoiceSubtotal + $ppnNominal) * $invoice->pph_persen / 100);
    $invoiceTotal = $invoiceSubtotal + $ppnNominal; // DB stored value
    $amountToPay = $invoiceTotal - $pphNominal; // What customer pays
@endphp

<div class="invoice-total">
    <div class="row">
        <div class="col">Subtotal:</div>
        <div class="col">Rp {{ number_format($invoiceSubtotal, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="col">PPN ({{ $invoice->ppn_persen }}%):</div>
        <div class="col">Rp {{ number_format($ppnNominal, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="col">Total (di DB):</div>
        <div class="col">Rp {{ number_format($invoiceTotal, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="col">PPH ({{ $invoice->pph_persen }}%):</div>
        <div class="col">- Rp {{ number_format($pphNominal, 0, ',', '.') }}</div>
    </div>
    <div class="row total">
        <div class="col">Yang Harus Dibayar:</div>
        <div class="col">Rp {{ number_format($amountToPay, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Payment History -->
<h4>Riwayat Pembayaran:</h4>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Metode</th>
            <th>Bukti</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->payments as $payment)
            <tr>
                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }} (PPN {{ $invoice->ppn_persen }}%, PPH {{ $invoice->pph_persen }}%)</td>
                <td>{{ ucfirst($payment->payment_method) }}</td>
                <td>
                    @if($payment->bukti_bayar)
                        <a href="{{ asset($payment->bukti_bayar) }}" target="_blank">
                            {{ basename($payment->bukti_bayar) }}
                        </a>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Total Terbayar Summary -->
<div class="payment-summary">
    <div class="row">
        <div class="col">Total Terbayar:</div>
        <div class="col">Rp {{ number_format($invoice->payments->sum('amount'), 0, ',', '.') }} (PPN {{ $invoice->ppn_persen }}%, PPH {{ $invoice->pph_persen }}%)</div>
    </div>
    <div class="row">
        <div class="col">Sisa:</div>
        <div class="col">Rp {{ number_format($amountToPay - $invoice->payments->sum('amount'), 0, ',', '.') }}</div>
    </div>
</div>

<!-- Payment Form -->
@if($invoice->payment_status !== 'paid')
    <form method="POST" action="{{ route('payment.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
        
        <div class="form-group">
            <label>Jumlah Pembayaran</label>
            <input type="number" name="amount" class="form-control" 
                   value="{{ $amountToPay - $invoice->payments->sum('amount') }}" 
                   required>
            <small class="text-muted">
                Sisa yang harus dibayar: Rp {{ number_format($amountToPay - $invoice->payments->sum('amount'), 0, ',', '.') }}
            </small>
        </div>
        
        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="payment_method" class="form-control" required>
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer</option>
                <option value="giro">Giro</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Bukti Pembayaran</label>
            <input type="file" name="bukti_bayar" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fa fa-save"></i> Simpan Pembayaran
        </button>
    </form>
@endif
```

##### C. Invoice Print (`print.blade.php`)
```html
<!DOCTYPE html>
<html>
<head>
    <title>Invoice {{ $invoice->no_invoice }}</title>
    <style>
        /* Print styles */
        body { font-family: Arial, sans-serif; }
        .invoice-header { text-align: center; margin-bottom: 30px; }
        .invoice-table { width: 100%; border-collapse: collapse; }
        .invoice-table th, .invoice-table td { border: 1px solid #ddd; padding: 8px; }
        .total-section { margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <!-- Same structure as show.blade.php but optimized for printing -->
    <!-- Include company logo, address, invoice details, periode table, totals -->
</body>
</html>
```

---

### 5. **Pembayaran (Payments)**
**View**: `resources/views/admin/payments/index.blade.php`

#### Components:
```html
<!-- Payment Form (Simplified after removing periode info) -->
<form method="POST" action="{{ route('payment.store') }}" enctype="multipart/form-data">
    @csrf
    
    <!-- Invoice Selection -->
    <div class="form-group">
        <label>Pilih Invoice</label>
        <select name="invoice_id" class="form-control select2" required onchange="updatePaymentAmount(this)">
            <option value="">-- Pilih Invoice --</option>
            @foreach($unpaidInvoices as $invoice)
                @php
                    $invoiceTotal = $invoice->computeTotal();
                    $totalPaid = $invoice->payments->sum('amount');
                    $remaining = $invoiceTotal - $totalPaid;
                    $pphNominal = round($invoiceTotal * $invoice->pph_persen / 100);
                    $amountToPay = $invoiceTotal - $pphNominal - $totalPaid;
                @endphp
                <option value="{{ $invoice->id }}" 
                        data-total="{{ $invoiceTotal }}"
                        data-paid="{{ $totalPaid }}"
                        data-remaining="{{ $amountToPay }}"
                        data-ppn="{{ $invoice->ppn_persen }}"
                        data-pph="{{ $invoice->pph_persen }}">
                    {{ $invoice->no_invoice }} - {{ $invoice->member->nama_lengkap }} 
                    (Sisa: Rp {{ number_format($remaining, 0, ',', '.') }})
                </option>
            @endforeach
        </select>
    </div>
    
    <!-- Payment Amount (Auto-filled from JS) -->
    <div class="form-group">
        <label>Jumlah Pembayaran</label>
        <input type="number" name="amount" id="payment_amount" class="form-control" required>
        <small class="text-muted" id="payment_info">
            Pilih invoice terlebih dahulu
        </small>
    </div>
    
    <!-- Payment Date -->
    <div class="form-group">
        <label>Tanggal Pembayaran</label>
        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
    </div>
    
    <!-- Payment Method -->
    <div class="form-group">
        <label>Metode Pembayaran</label>
        <select name="payment_method" class="form-control" required>
            <option value="tunai">Tunai</option>
            <option value="transfer">Transfer</option>
            <option value="giro">Giro</option>
            <option value="cek">Cek</option>
        </select>
    </div>
    
    <!-- Payment Proof -->
    <div class="form-group">
        <label>Bukti Pembayaran</label>
        <input type="file" name="bukti_bayar" class="form-control" required>
    </div>
    
    <button type="submit" class="btn btn-success">
        <i class="fa fa-save"></i> Simpan Pembayaran
    </button>
</form>

<script>
function updatePaymentAmount(select) {
    const option = select.options[select.selectedIndex];
    if (!option.value) {
        document.getElementById('payment_amount').value = '';
        document.getElementById('payment_info').textContent = 'Pilih invoice terlebih dahulu';
        return;
    }
    
    const remaining = parseFloat(option.dataset.remaining);
    const ppn = parseFloat(option.dataset.ppn);
    const pph = parseFloat(option.dataset.pph);
    
    document.getElementById('payment_amount').value = remaining;
    document.getElementById('payment_info').innerHTML = 
        `Sisa yang harus dibayar: <strong>Rp ${formatRupiah(remaining)}</strong> (PPN ${ppn}%, PPH ${pph}%)`;
}

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}
</script>

<!-- Payment History Table -->
<table id="paymentTable" class="table">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>No Invoice</th>
            <th>Member</th>
            <th>Jumlah</th>
            <th>Metode</th>
            <th>Bukti</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                <td>{{ $payment->invoice->no_invoice }}</td>
                <td>{{ $payment->invoice->member->nama_lengkap }}</td>
                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                <td>{{ ucfirst($payment->payment_method) }}</td>
                <td>
                    @if($payment->bukti_bayar)
                        <a href="{{ asset($payment->bukti_bayar) }}" target="_blank">
                            {{ basename($payment->bukti_bayar) }}
                        </a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <span class="badge badge-{{ $payment->payment_status === 'completed' ? 'success' : 'warning' }}">
                        {{ strtoupper($payment->payment_status) }}
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
```

---

### 6. **Summary (Keuangan)**
**View**: `resources/views/admin/summary/index.blade.php`

#### Components:
```html
<!-- Filter Section -->
<div class="filter-section">
    <div class="row">
        <div class="col-md-3">
            <label>Periode</label>
            <input type="month" id="filter_periode" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Status</label>
            <select id="filter_status" class="form-control">
                <option value="">Semua</option>
                <option value="paid">Lunas</option>
                <option value="partial">Partial</option>
                <option value="unpaid">Belum Bayar</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>Member</label>
            <select id="filter_member" class="form-control select2">
                <option value="">Semua</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label>
            <button class="btn btn-primary btn-block" onclick="applyFilter()">
                <i class="fa fa-filter"></i> Filter
            </button>
        </div>
    </div>
</div>

<!-- Summary Table -->
<table id="summaryTable" class="table table-striped">
    <thead>
        <tr>
            <th>No Invoice</th>
            <th>Member</th>
            <th>Tanggal</th>
            <th>Jatuh Tempo</th>
            <th>Subtotal</th>
            <th>PPN</th>
            <th>PPH</th>
            <th>Total</th>
            <th>Dibayar</th>
            <th>Sisa</th>
            <th>Status</th>
            <th>Remark</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoices as $invoice)
            @php
                $invoiceTotal = $invoice->computeTotal();
                $totalPaid = $invoice->payments->sum('amount');
                $remainingAmount = $invoiceTotal - $totalPaid;
                
                // Get remark from invoice_remark table (relation: invoice->remaks)
                $remarksList = $invoice->remaks->pluck('item_name')->toArray();
                $remarksText = implode(', ', $remarksList);
            @endphp
            <tr>
                <td>
                    <a href="{{ route('invoice.show', $invoice->id) }}">
                        {{ $invoice->no_invoice }}
                    </a>
                </td>
                <td>{{ $invoice->member->nama_lengkap }}</td>
                <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                <td>{{ $invoice->due_date->format('d M Y') }}</td>
                <td>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                <td>{{ $invoice->ppn_persen }}%</td>
                <td>{{ $invoice->pph_persen }}%</td>
                <td>Rp {{ number_format($invoiceTotal, 0, ',', '.') }}</td>
                <td>
                    <!-- Format: Amount (PPN X%, PPH Y%) -->
                    <div>Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
                    <div class="text-muted small">(PPN {{ $invoice->ppn_persen }}%, PPH {{ $invoice->pph_persen }}%)</div>
                </td>
                <td>Rp {{ number_format($remainingAmount, 0, ',', '.') }}</td>
                <td>
                    @if($invoice->payment_status === 'paid')
                        <span class="badge badge-success">Lunas</span>
                    @elseif($invoice->payment_status === 'partial')
                        <span class="badge badge-warning">Partial</span>
                    @else
                        <span class="badge badge-danger">Belum Bayar</span>
                    @endif
                </td>
                <td>{{ $remarksText ?: '-' }}</td>
                <td>
                    <a href="{{ route('invoice.show', $invoice->id) }}" class="btn btn-sm btn-info">
                        <i class="fa fa-eye"></i>
                    </a>
                    <a href="{{ route('invoice.print', $invoice->id) }}" class="btn btn-sm btn-primary" target="_blank">
                        <i class="fa fa-print"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr class="table-info font-weight-bold">
            <td colspan="4">TOTAL</td>
            <td>Rp {{ number_format($invoices->sum('subtotal'), 0, ',', '.') }}</td>
            <td></td>
            <td></td>
            <td>Rp {{ number_format($invoices->sum(fn($inv) => $inv->computeTotal()), 0, ',', '.') }}</td>
            <td>Rp {{ number_format($invoices->sum(fn($inv) => $inv->payments->sum('amount')), 0, ',', '.') }}</td>
            <td>Rp {{ number_format($invoices->sum(fn($inv) => $inv->computeTotal() - $inv->payments->sum('amount')), 0, ',', '.') }}</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </tfoot>
</table>

<!-- Export Button -->
<div class="export-section mt-3">
    <a href="{{ route('summary.export', request()->query()) }}" class="btn btn-success">
        <i class="fa fa-file-excel"></i> Export to Excel
    </a>
    <a href="{{ route('summary.pdf', request()->query()) }}" class="btn btn-danger">
        <i class="fa fa-file-pdf"></i> Export to PDF
    </a>
</div>

<script>
// DataTable initialization
$('#summaryTable').DataTable({
    order: [[2, 'desc']], // Sort by date descending
    pageLength: 25,
    dom: 'Bfrtip',
    buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
});

function applyFilter() {
    const periode = $('#filter_periode').val();
    const status = $('#filter_status').val();
    const member = $('#filter_member').val();
    
    window.location.href = '{{ route("summary.index") }}?' + 
        'periode=' + periode + 
        '&status=' + status + 
        '&member=' + member;
}
</script>
```

---

### 7. **Reminder**
**View**: `resources/views/admin/reminder/index.blade.php` (asumsi)

#### Components:
```html
<!-- Overdue Invoice Alert -->
<div class="alert alert-danger">
    <h4><i class="fa fa-exclamation-triangle"></i> Invoice Jatuh Tempo</h4>
    <p>Ada <strong>{{ $overdueCount }}</strong> invoice yang sudah jatuh tempo dan belum dibayar.</p>
</div>

<!-- Upcoming Due Invoice Alert -->
<div class="alert alert-warning">
    <h4><i class="fa fa-clock"></i> Invoice Mendekati Jatuh Tempo</h4>
    <p>Ada <strong>{{ $upcomingCount }}</strong> invoice yang akan jatuh tempo dalam 7 hari.</p>
</div>

<!-- Overdue Invoice Table -->
<h3>Invoice Jatuh Tempo (Overdue)</h3>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No Invoice</th>
            <th>Member</th>
            <th>Jatuh Tempo</th>
            <th>Telat (Hari)</th>
            <th>Sisa Tagihan</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($overdueInvoices as $invoice)
            @php
                $overdueDays = \Carbon\Carbon::now()->diffInDays($invoice->due_date);
                $remaining = $invoice->computeTotal() - $invoice->payments->sum('amount');
            @endphp
            <tr class="table-danger">
                <td>{{ $invoice->no_invoice }}</td>
                <td>{{ $invoice->member->nama_lengkap }}</td>
                <td>{{ $invoice->due_date->format('d M Y') }}</td>
                <td>{{ $overdueDays }} hari</td>
                <td>Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('invoice.show', $invoice->id) }}" class="btn btn-sm btn-info">
                        <i class="fa fa-eye"></i> Detail
                    </a>
                    <button class="btn btn-sm btn-warning" onclick="sendReminder({{ $invoice->id }})">
                        <i class="fa fa-envelope"></i> Kirim Reminder
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Upcoming Due Invoice Table -->
<h3>Invoice Mendekati Jatuh Tempo (7 Hari)</h3>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No Invoice</th>
            <th>Member</th>
            <th>Jatuh Tempo</th>
            <th>Sisa Waktu</th>
            <th>Sisa Tagihan</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($upcomingInvoices as $invoice)
            @php
                $daysLeft = \Carbon\Carbon::now()->diffInDays($invoice->due_date, false);
                $remaining = $invoice->computeTotal() - $invoice->payments->sum('amount');
            @endphp
            <tr class="table-warning">
                <td>{{ $invoice->no_invoice }}</td>
                <td>{{ $invoice->member->nama_lengkap }}</td>
                <td>{{ $invoice->due_date->format('d M Y') }}</td>
                <td>{{ $daysLeft }} hari lagi</td>
                <td>Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('invoice.show', $invoice->id) }}" class="btn btn-sm btn-info">
                        <i class="fa fa-eye"></i> Detail
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<script>
function sendReminder(invoiceId) {
    if (!confirm('Kirim email reminder ke customer?')) return;
    
    $.ajax({
        url: '/admin/reminder/send',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            invoice_id: invoiceId
        },
        success: function(response) {
            alert('Reminder berhasil dikirim!');
        },
        error: function(xhr) {
            alert('Gagal mengirim reminder: ' + xhr.responseJSON.message);
        }
    });
}
</script>
```

---

## 🎯 PATOKAN STATUS LUNAS

### 1. **Untuk Rental HARIAN**
**Patokan**: `sisaTagihan == 0` (menggunakan `total_biaya`)

**Formula**:
```php
$sisaTagihan = $rental->total_biaya          // ← Total setelah pajak (subtotal + PPN - PPH)
             - ($rental->nominal_dp ?? 0) 
             - ($rental->nominal_pelunasan ?? 0) 
             - ($totalInvoicePayments ?? 0);

// Status LUNAS jika:
if ($sisaTagihan <= 0) {
    $rental->status_pembayaran = 'lunas';
}
```

**Kondisi LUNAS**:
1. ✅ DP + Pelunasan = Total Biaya (dengan pajak)
2. ✅ DP + Pelunasan + Invoice Payments = Total Biaya (dengan pajak)
3. ✅ Lunas langsung (bukti_lunas uploaded)

**Contoh**:
- Subtotal: Rp 1.400.000
- PPN 11%: Rp 154.000
- PPH 2%: Rp 31.080
- **Total Biaya**: Rp 1.522.920 ← **PATOKAN untuk HARIAN**
- DP: Rp 500.000
- Pelunasan: Rp 1.022.920
- Sisa: Rp 0 → **LUNAS** ✅

---

### 2. **Untuk Rental BULANAN**
**Patokan**: `sisaTagihan == 0` (menggunakan `subtotal` - TANPA pajak)

**Formula**:
```php
$subtotal = $rental->calculateSubtotal();    // ← Biaya murni TANPA pajak
$sisaTagihan = $subtotal 
             - ($rental->nominal_dp ?? 0) 
             - ($rental->nominal_pelunasan ?? 0) 
             - ($totalInvoicePayments ?? 0);

// Status LUNAS jika:
if ($sisaTagihan <= 0) {
    $rental->status_pembayaran = 'lunas';
}
```

**Kondisi LUNAS**:
1. ✅ Semua invoice periode sudah dibayar LUNAS (`invoice.payment_status = 'paid'`)
2. ✅ Total invoice payments = Subtotal (TANPA pajak)
3. ✅ Atau: DP + Pelunasan = Subtotal (jika tidak pakai invoice)

**Contoh**:
- **Subtotal**: Rp 15.000.000 (3 bulan × Rp 5.000.000) ← **PATOKAN untuk BULANAN**
- PPN 11%: Rp 1.650.000
- PPH 2%: Rp 333.000
- Total Biaya: Rp 16.317.000 (hanya untuk informasi)
- Invoice 1: Rp 5.000.000 → Paid ✅
- Invoice 2: Rp 5.000.000 → Paid ✅
- Invoice 3: Rp 5.000.000 → Paid ✅
- **Total Invoice Payments**: Rp 15.000.000
- Sisa (dari subtotal): Rp 0 → **LUNAS** ✅

**Flow Check**:
```php
// 1. Get rental subtotal (WITHOUT tax)
$subtotal = $rental->calculateSubtotal();

// 2. Get all invoices for this rental
$invoices = Invoice::where('no_rental', $rental->no_rental)->get();

// 3. Sum all invoice payments
$totalInvoicePayments = 0;
foreach ($invoices as $invoice) {
    $totalInvoicePayments += $invoice->payments->sum('amount');
}

// 4. Check if lunas (compare with SUBTOTAL, not total_biaya)
$sisaTagihan = $subtotal 
             - ($rental->nominal_dp ?? 0) 
             - ($rental->nominal_pelunasan ?? 0) 
             - $totalInvoicePayments;

if ($sisaTagihan <= 0) {
    $rental->status_pembayaran = 'lunas';
}
```

---

### 3. **Untuk Rental TAHUNAN**
**Patokan**: `sisaTagihan == 0` (menggunakan `subtotal` - TANPA pajak, SAMA seperti bulanan)

**Formula**: IDENTIK dengan bulanan

**Kondisi LUNAS**:
1. ✅ Semua invoice periode sudah dibayar LUNAS
2. ✅ Total invoice payments = Subtotal (TANPA pajak)
3. ✅ Atau: DP + Pelunasan = Subtotal (jika tidak pakai invoice)

**Contoh**:
- **Subtotal**: Rp 60.000.000 (1 tahun) ← **PATOKAN untuk TAHUNAN**
- PPN 11%: Rp 6.600.000
- PPH 2%: Rp 1.332.000
- Total Biaya: Rp 65.268.000 (hanya untuk informasi)
- DP: Rp 10.000.000
- Invoice bulan 1-12: Rp 50.000.000 (12 × Rp 4.166.667)
- **Total Paid**: DP + Invoice Payments = Rp 60.000.000
- Sisa (dari subtotal): Rp 0 → **LUNAS** ✅

---

### 4. **Untuk BOOKING (Multi-Kendaraan)**
**Patokan**: `globalPaymentStatus = 'paid'`

**Formula**:
```php
// Sum all payments from all sources
$totalTerbayar = ($booking->nominal_dp ?? 0) 
               + ($booking->nominal_pelunasan ?? 0) 
               + ($totalInvoicePayments ?? 0);

// Calculate base amount (depends on tipe_rental)
$firstRentalTipe = $firstRental->tipe_rental ?? 'harian';
if (in_array($firstRentalTipe, ['bulanan', 'tahunan'])) {
    // Bulanan/Tahunan: pakai subtotal
    $baseAmount = $subtotal; // WITHOUT tax
} else {
    // Harian: pakai total biaya
    $baseAmount = $totalBiaya; // WITH tax
}

// Status LUNAS jika:
if ($totalTerbayar >= $baseAmount) {
    $globalPaymentStatus = 'paid'; // LUNAS
    $booking->status_pembayaran = 'lunas';
}
```

**Kondisi LUNAS**:
1. ✅ DP Booking + Pelunasan Booking + All Invoice Payments ≥ Base Amount
2. ✅ Base Amount = Subtotal (untuk bulanan/tahunan) atau Total Biaya (untuk harian)
3. ✅ Semua rental dalam booking memiliki `status_pembayaran = 'lunas'`

**Contoh (Booking Bulanan)**:
- Booking dengan 3 kendaraan bulanan
  - Rental 1 subtotal: Rp 5.000.000
  - Rental 2 subtotal: Rp 7.000.000
  - Rental 3 subtotal: Rp 3.000.000
- **Total Subtotal**: Rp 15.000.000 ← **PATOKAN untuk Bulanan**
- DP Booking: Rp 5.000.000
- Invoice Payments: Rp 10.000.000
- **Total Terbayar**: Rp 15.000.000
- Sisa (dari subtotal): Rp 0 → **LUNAS** ✅

---

### 5. **Status Database Field**

#### `rentals.status_pembayaran`
```sql
ENUM('belum_bayar', 'dp', 'partial', 'lunas')
```

**Update Logic**:
```php
// In RentalController
// PATOKAN: Bulanan/Tahunan pakai subtotal, Harian pakai total_biaya
$subtotal = $rental->calculateSubtotal();
$baseAmount = in_array($rental->tipe_rental, ['bulanan', 'tahunan']) 
    ? $subtotal 
    : $rental->total_biaya;

$sisaTagihan = $baseAmount 
             - ($rental->nominal_dp ?? 0) 
             - ($rental->nominal_pelunasan ?? 0) 
             - ($totalInvoicePayments ?? 0);

if ($sisaTagihan <= 0) {
    $rental->status_pembayaran = 'lunas';
} elseif ($rental->nominal_dp > 0 && $sisaTagihan > 0) {
    $rental->status_pembayaran = 'partial';
} elseif ($rental->nominal_dp > 0) {
    $rental->status_pembayaran = 'dp';
} else {
    $rental->status_pembayaran = 'belum_bayar';
}
$rental->save();
```

#### `bookings.status_pembayaran`
```sql
ENUM('belum_bayar', 'dp', 'partial', 'lunas')
```

**Update Logic**:
```php
// In BookingController
$allRentalsLunas = $rentals->every(function($r) {
    return $r->status_pembayaran === 'lunas';
});

if ($allRentalsLunas && $booking->status_pembayaran !== 'lunas') {
    $booking->status_pembayaran = 'lunas';
    $booking->save();
}
```

#### `invoices.payment_status`
```sql
ENUM('unpaid', 'partial', 'paid')
```

**Update Logic**:
```php
// In PembayaranController
$invoiceTotal = $invoice->computeTotal();
$totalPaid = $invoice->payments()->sum('amount');

if ($totalPaid >= $invoiceTotal) {
    $invoice->payment_status = 'paid';
} elseif ($totalPaid > 0) {
    $invoice->payment_status = 'partial';
} else {
    $invoice->payment_status = 'unpaid';
}
$invoice->save();
```

---

## 📊 FLOW DIAGRAM

### 1. **Payment Flow (Bulanan/Tahunan dengan Invoice)**

```
┌─────────────────────────────────────────────────────────────────┐
│                       CREATE BOOKING/RENTAL                       │
│  (tipe_rental: bulanan/tahunan)                                  │
└─────────────────────────────┬───────────────────────────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │  GENERATE INVOICE  │
                    │  (per periode)     │
                    └─────────┬──────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │  CREATE PAYMENT    │
                    │  (via form)        │
                    └─────────┬──────────┘
                              │
                              ▼
                    ┌──────────────────────────┐
                    │  UPDATE invoice.payment_  │
                    │  status (partial/paid)    │
                    └─────────┬────────────────┘
                              │
                              ▼
                    ┌──────────────────────────┐
                    │  CALCULATE sisaTagihan   │
                    │  = total - dp - pelunasan│
                    │    - invoice_payments    │
                    └─────────┬────────────────┘
                              │
                              ▼
                       ┌──────────────┐
                       │ sisaTagihan  │
                       │    == 0?     │
                       └──────┬───────┘
                              │
                    ┌─────────┴─────────┐
                    │                   │
                   YES                 NO
                    │                   │
                    ▼                   ▼
          ┌───────────────────┐  ┌──────────────────┐
          │ status_pembayaran │  │ status_pembayaran│
          │ = 'lunas'         │  │ = 'partial'      │
          └───────────────────┘  └──────────────────┘
```

### 2. **Booking Payment Status Logic**

```
┌────────────────────────────────────────────────────┐
│          BOOKING PAYMENT STATUS CHECK              │
└──────────────────────┬─────────────────────────────┘
                       │
                       ▼
         ┌──────────────────────────────┐
         │  Get all rentals in booking  │
         └──────────────┬───────────────┘
                        │
                        ▼
         ┌──────────────────────────────┐
         │  Sum total biaya all rentals │
         └──────────────┬───────────────┘
                        │
                        ▼
         ┌────────────────────────────────────┐
         │  Calculate total terbayar:         │
         │  = DP + Pelunasan + Invoice Pays   │
         └──────────────┬─────────────────────┘
                        │
                        ▼
              ┌─────────────────┐
              │ totalTerbayar   │
              │ >= totalBiaya?  │
              └────────┬────────┘
                       │
             ┌─────────┴──────────┐
             │                    │
            YES                  NO
             │                    │
             ▼                    ▼
   ┌──────────────────┐   ┌────────────────┐
   │ globalPayment    │   │ globalPayment  │
   │ Status = 'paid'  │   │ Status = ...   │
   │ (LUNAS)          │   │ (partial/unpaid│
   └──────────────────┘   └────────────────┘
```

---

## 🔑 KEY TAKEAWAYS

### 1. **Invoice Total Calculation**
```php
// STORED IN DB (invoices.total)
$invoiceTotal = $subtotal + $ppnNominal;

// WHAT CUSTOMER PAYS
$amountToPay = $invoiceTotal - $pphNominal;
```

### 2. **Payment Hierarchy**
```
Booking (Group)
  ├─ DP Booking (optional)
  ├─ Pelunasan Booking (optional)
  └─ Rentals (Individual)
       ├─ DP Rental (if no DP Booking)
       ├─ Pelunasan Rental (if no Pelunasan Booking)
       └─ Invoices (per periode)
            └─ Payments (actual cash in)
```

### 3. **Status LUNAS Criteria**

| Tipe Rental | Patokan LUNAS | Base Amount |
|-------------|---------------|-------------|
| **Harian** | `sisaTagihan = total_biaya - dp - pelunasan - invoice_payments = 0` | **total_biaya** (WITH tax) |
| **Bulanan** | `sisaTagihan = subtotal - dp - pelunasan - invoice_payments = 0` | **subtotal** (WITHOUT tax) |
| **Tahunan** | `sisaTagihan = subtotal - dp - pelunasan - invoice_payments = 0` | **subtotal** (WITHOUT tax) |
| **Booking** | `totalTerbayar (dp + pelunasan + invoice_payments) >= baseAmount` | Depends on tipe_rental |

**KESIMPULAN**: 
✅ **PERBEDAAN Patokan LUNAS berdasarkan Tipe Rental**:

#### Harian:
- Patokan: **`total_biaya`** (subtotal + PPN - PPH)
- Formula: `total_biaya - nominal_dp - nominal_pelunasan - totalInvoicePayments`
- Alasan: Customer bayar langsung dengan pajak sudah diperhitungkan

#### Bulanan & Tahunan:
- Patokan: **`subtotal`** (biaya murni TANPA pajak)
- Formula: `subtotal - nominal_dp - nominal_pelunasan - totalInvoicePayments`
- Alasan: Pembayaran per periode via invoice, pajak ditangani di level invoice

**Perbedaan Cara Pembayaran**:
- **Harian**: DP + Pelunasan langsung (1x selesai)
- **Bulanan/Tahunan**: DP + Invoice berkala per periode (cicilan)

### 4. **Remark Data Source**
```php
// WRONG (column doesn't exist)
$invoice->invoice_remark

// CORRECT (relational data)
$invoice->remaks->pluck('item_name')->join(', ')
```

### 5. **Payment Amount vs Invoice Total**
```php
// Example:
Subtotal: Rp 30.000
PPN 11%: Rp 3.300
Invoice Total (DB): Rp 33.300 ← stored in invoices.total
PPH 2%: Rp 666 (rounded Rp 600)
Payment Amount: Rp 32.700 ← what customer pays
```

---

## 📁 FILE REFERENCES

### Controllers
- `app/Http/Controllers/Admin/InvPenawaranController.php`
- `app/Http/Controllers/Admin/KontrakController.php`
- `app/Http/Controllers/Admin/BookingController.php`
- `app/Http/Controllers/Admin/RentalController.php`
- `app/Http/Controllers/Admin/InvoiceController.php`
- `app/Http/Controllers/Admin/PembayaranController.php`
- `app/Http/Controllers/Admin/SummaryController.php`
- `app/Http/Controllers/Admin/KeuanganController.php`

### Models
- `app/Models/Penawaran.php`
- `app/Models/PenawaranItem.php`
- `app/Models/Kontrak.php`
- `app/Models/Booking.php`
- `app/Models/Rental.php`
- `app/Models/Invoice.php`
- `app/Models/InvoicePeriode.php`
- `app/Models/InvoiceRemak.php`
- `app/Models/Payment.php`
- `app/Models/Keuangan.php`
- `app/Models/BukuBesar.php`

### Views
- `resources/views/admin/penawaran/index.blade.php`
- `resources/views/admin/kontrak/index.blade.php`
- `resources/views/admin/booking/show_booking.blade.php`
- `resources/views/admin/rental/show.blade.php`
- `resources/views/admin/rental/_form_multi_vehicle.blade.php`
- `resources/views/admin/invoice/index.blade.php`
- `resources/views/admin/invoice/show.blade.php`
- `resources/views/admin/payments/index.blade.php`
- `resources/views/admin/summary/index.blade.php`
- `resources/views/admin/keuangan/index.blade.php`

### Commands
- `app/Console/Commands/ReminderRentalCommand.php`
- `routes/console.php`

---

## 🎓 NEXT STEPS

1. ✅ Confirm patokan LUNAS untuk bulanan/tahunan
2. Test payment flow end-to-end
3. Verify invoice total calculation
4. Check remark display di summary
5. Validate reminder scheduling

---

📅 **Document Created**: 2026-11-29  
👤 **Author**: Kiro AI Assistant  
🔄 **Last Updated**: 2026-11-29  

---

**END OF ANALYSIS**
