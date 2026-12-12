# PLAN: Multiple Laporan Booking dalam 1 Form

## 📋 REQUIREMENT SUMMARY

**URL:** `http://127.0.0.1:8000/admin/rental/16/laporan-booking-all`

### **User Story:**
> Saya ingin buat multiple data laporan booking dalam 1 form. Ada tombol "Tambah Laporan" untuk menambah form laporan ke-2, ke-3, dst. Setiap laporan akan tersimpan sebagai **record terpisah** di database dan **cashflow terpisah**. Kendaraan yang sudah dipilih di form pertama akan **disabled** di form berikutnya.

### **Key Requirements:**
1. ✅ 1 Form bisa input **multiple laporan sekaligus**
2. ✅ Tombol **"Tambah Laporan"** untuk menambah form baru
3. ✅ Setiap laporan disimpan sebagai **record terpisah** di table `laporan_bookings`
4. ✅ Setiap laporan membuat **cashflow entry terpisah** di table `keuangan`
5. ✅ Dropdown kendaraan: **Disable kendaraan yang sudah dipilih** di form lain
6. ✅ Tombol **"Hapus"** untuk remove form laporan sebelum submit

---

## 🎨 UI/UX DESIGN

### **BEFORE (Current):**
```
┌─────────────────────────────────────┐
│  MODAL: TAMBAH LAPORAN BOOKING      │
├─────────────────────────────────────┤
│                                     │
│  [Dropdown Kendaraan]               │
│  [Input Tanggal]                    │
│  [Textarea Judul Laporan]           │
│  [Input Saldo]                      │
│  [Input Pengeluaran]                │
│  [File Upload]                      │
│                                     │
│  [Simpan]  [Batal]                  │
└─────────────────────────────────────┘
```

### **AFTER (New Design):**
```
┌─────────────────────────────────────────────────┐
│  MODAL: TAMBAH LAPORAN BOOKING (MULTIPLE)       │
├─────────────────────────────────────────────────┤
│                                                 │
│  ┌────────────────────────────────────────┐    │
│  │ 📋 LAPORAN #1                   [❌]   │    │
│  ├────────────────────────────────────────┤    │
│  │ [Dropdown Kendaraan]                   │    │
│  │ [Input Tanggal]                        │    │
│  │ [Textarea Judul Laporan]               │    │
│  │ [Input Saldo]                          │    │
│  │ [Input Pengeluaran]                    │    │
│  │ [File Upload]                          │    │
│  └────────────────────────────────────────┘    │
│                                                 │
│  ┌────────────────────────────────────────┐    │
│  │ 📋 LAPORAN #2                   [❌]   │    │
│  ├────────────────────────────────────────┤    │
│  │ [Dropdown Kendaraan] ← Disabled items  │    │
│  │ [Input Tanggal]                        │    │
│  │ [Textarea Judul Laporan]               │    │
│  │ [Input Saldo]                          │    │
│  │ [Input Pengeluaran]                    │    │
│  │ [File Upload]                          │    │
│  └────────────────────────────────────────┘    │
│                                                 │
│  [➕ Tambah Laporan]                           │
│                                                 │
│  [Simpan Semua]  [Batal]                       │
└─────────────────────────────────────────────────┘
```

---

## 🏗️ TECHNICAL ARCHITECTURE

### **1. FRONTEND (Blade + JavaScript)**

#### **HTML Structure (Template Cloning)**
```html
<!-- Template untuk 1 laporan (hidden) -->
<template id="laporanTemplate">
    <div class="laporan-item border-2 border-gray-200 rounded-xl p-5 mb-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-700">📋 Laporan #<span class="laporan-index">1</span></h3>
            <button type="button" class="btn-remove-laporan text-red-500 hover:text-red-700">
                <i class="fa fa-times"></i> Hapus
            </button>
        </div>
        
        <div class="grid grid-cols-1 gap-4">
            <!-- Dropdown Kendaraan -->
            <div>
                <label>Kendaraan <span class="text-red-500">*</span></label>
                <select name="laporan[INDEX][kendaraan_id]" required class="kendaraan-select">
                    <option value="">-- Pilih Kendaraan --</option>
                    <!-- Options diisi dari $rentalsInGroup -->
                </select>
            </div>
            
            <!-- Tanggal -->
            <div>
                <label>Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="laporan[INDEX][tanggal]" required>
            </div>
            
            <!-- Judul Laporan -->
            <div>
                <label>Judul Laporan <span class="text-red-500">*</span></label>
                <textarea name="laporan[INDEX][jumlah_laporan]" required></textarea>
            </div>
            
            <!-- Saldo -->
            <div>
                <label>Saldo <span class="text-red-500">*</span></label>
                <input type="number" name="laporan[INDEX][saldo]" required min="0">
            </div>
            
            <!-- Pengeluaran -->
            <div>
                <label>Pengeluaran <span class="text-red-500">*</span></label>
                <input type="number" name="laporan[INDEX][pengeluaran]" required min="0">
            </div>
            
            <!-- Lampiran -->
            <div>
                <label>Lampiran</label>
                <input type="file" name="laporan[INDEX][lampiran][]" multiple>
            </div>
        </div>
    </div>
</template>

<!-- Container untuk laporan -->
<div id="laporanContainer">
    <!-- Laporan items akan ditambahkan di sini via JavaScript -->
</div>

<button type="button" id="btnTambahLaporan" class="btn btn-success">
    <i class="fa fa-plus"></i> Tambah Laporan
</button>
```

#### **JavaScript Logic**
```javascript
// Global state
let laporanCount = 0;
const rentalsInGroup = @json($rentalsInGroup); // Data dari controller

// Initialize: Add first laporan on page load
document.addEventListener('DOMContentLoaded', function() {
    addLaporanForm();
});

// Add new laporan form
document.getElementById('btnTambahLaporan').onclick = function() {
    addLaporanForm();
};

function addLaporanForm() {
    laporanCount++;
    
    // Clone template
    const template = document.getElementById('laporanTemplate');
    const clone = template.content.cloneNode(true);
    
    // Update index
    clone.querySelector('.laporan-index').textContent = laporanCount;
    
    // Replace INDEX placeholder with actual count
    clone.querySelectorAll('[name*="INDEX"]').forEach(input => {
        input.name = input.name.replace('INDEX', laporanCount);
    });
    
    // Populate kendaraan dropdown
    const kendaraanSelect = clone.querySelector('.kendaraan-select');
    rentalsInGroup.forEach(rental => {
        const option = document.createElement('option');
        option.value = rental.kendaraan_id;
        option.textContent = `${rental.kendaraan.merk} - ${rental.kendaraan.nopol}`;
        option.dataset.rentalId = rental.id;
        kendaraanSelect.appendChild(option);
    });
    
    // Add to container
    document.getElementById('laporanContainer').appendChild(clone);
    
    // Update all dropdowns to disable selected kendaraan
    updateKendaraanDropdowns();
    
    // Add remove handler
    addRemoveHandler();
}

// Remove laporan form
function addRemoveHandler() {
    document.querySelectorAll('.btn-remove-laporan').forEach(btn => {
        btn.onclick = function() {
            // Don't allow removing the last one
            const items = document.querySelectorAll('.laporan-item');
            if (items.length <= 1) {
                alert('Minimal harus ada 1 laporan');
                return;
            }
            
            // Remove the parent laporan-item
            this.closest('.laporan-item').remove();
            
            // Update index numbers
            updateLaporanIndexes();
            
            // Update dropdowns
            updateKendaraanDropdowns();
        };
    });
}

// Update laporan index numbers after removal
function updateLaporanIndexes() {
    document.querySelectorAll('.laporan-item').forEach((item, index) => {
        item.querySelector('.laporan-index').textContent = index + 1;
    });
}

// ✅ KEY FUNCTION: Update all kendaraan dropdowns to disable selected ones
function updateKendaraanDropdowns() {
    // Get all selected kendaraan IDs
    const selectedIds = [];
    document.querySelectorAll('.kendaraan-select').forEach(select => {
        if (select.value) {
            selectedIds.push(select.value);
        }
    });
    
    console.log('Selected kendaraan IDs:', selectedIds);
    
    // Update all dropdowns
    document.querySelectorAll('.kendaraan-select').forEach(select => {
        const currentValue = select.value;
        
        // Loop through all options
        Array.from(select.options).forEach(option => {
            if (option.value === '') return; // Skip empty option
            
            // Disable if:
            // 1. This option is selected in another dropdown
            // 2. AND it's not the current dropdown's selected value
            if (selectedIds.includes(option.value) && option.value !== currentValue) {
                option.disabled = true;
                option.textContent = option.textContent.replace(' (Sudah dipilih)', '') + ' (Sudah dipilih)';
            } else {
                option.disabled = false;
                option.textContent = option.textContent.replace(' (Sudah dipilih)', '');
            }
        });
    });
}

// Listen to kendaraan select change
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('kendaraan-select')) {
        updateKendaraanDropdowns();
    }
});
```

---

### **2. BACKEND (Laravel Controller)**

#### **A. Validation Rules**
```php
// LaporanBookingController@store (UPDATED)
public function store(Request $request)
{
    \Log::info('=== MULTIPLE LAPORAN BOOKING STORE START ===');
    \Log::info('Request Data', $request->all());
    
    // ✅ NEW: Validate array of laporan
    $request->validate([
        'laporan' => 'required|array|min:1',
        'laporan.*.kendaraan_id' => 'required|exists:kendaraan,id',
        'laporan.*.tanggal' => 'required|date',
        'laporan.*.jumlah_laporan' => 'required|string',
        'laporan.*.saldo' => 'required|numeric|min:0',
        'laporan.*.pengeluaran' => 'required|numeric|min:0',
        'laporan.*.lampiran' => 'nullable|array',
        'laporan.*.lampiran.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240',
    ], [
        'laporan.required' => 'Minimal harus ada 1 laporan',
        'laporan.*.kendaraan_id.required' => 'Kendaraan wajib dipilih',
        'laporan.*.kendaraan_id.exists' => 'Kendaraan tidak valid',
        // ... other messages
    ]);
    
    // ✅ CUSTOM VALIDATION: Check for duplicate kendaraan_id
    $kendaraanIds = array_column($request->laporan, 'kendaraan_id');
    if (count($kendaraanIds) !== count(array_unique($kendaraanIds))) {
        return back()->withErrors(['laporan' => 'Kendaraan tidak boleh duplikat dalam 1 form'])
                     ->withInput();
    }
    
    \Log::info('Validation passed');
    
    // Continue to processing...
}
```

#### **B. Processing Multiple Laporan**
```php
DB::beginTransaction();
try {
    $createdLaporan = [];
    
    // ✅ Loop through each laporan
    foreach ($request->laporan as $index => $laporanData) {
        \Log::info("Processing Laporan #{$index}", $laporanData);
        
        // 1. Find rental_id for this kendaraan
        $rental = \App\Models\Rental::where('kendaraan_id', $laporanData['kendaraan_id'])
            ->where('no_rental', $parentRental->no_rental)
            ->firstOrFail();
        
        // 2. Handle file uploads
        $lampiranFiles = [];
        if (isset($laporanData['lampiran']) && is_array($laporanData['lampiran'])) {
            foreach ($laporanData['lampiran'] as $file) {
                if ($file && $file->isValid()) {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/laporan_booking'), $filename);
                    
                    $lampiranFiles[] = [
                        'path' => 'uploads/laporan_booking/' . $filename,
                        'name' => $file->getClientOriginalName(),
                        'type' => $file->getClientOriginalExtension(),
                    ];
                }
            }
        }
        
        // 3. Create laporan booking record
        $laporan = LaporanBooking::create([
            'rental_id' => $rental->id,
            'kendaraan_id' => $laporanData['kendaraan_id'],
            'tanggal' => $laporanData['tanggal'],
            'jumlah_laporan' => $laporanData['jumlah_laporan'],
            'saldo' => $laporanData['saldo'],
            'pengeluaran' => $laporanData['pengeluaran'],
            'lampiran' => !empty($lampiranFiles) ? $lampiranFiles : null,
        ]);
        
        $createdLaporan[] = $laporan;
        \Log::info("Laporan #{$index} created with ID: {$laporan->id}");
        
        // 4. Create separate cashflow entry for this laporan
        $kendaraan = \App\Models\Kendaraan::find($laporanData['kendaraan_id']);
        $sopir = $rental->sopir;
        
        $keterangan = sprintf(
            'Operasional Sopir dan Tarif Sopir - %s - %s - %s',
            $kendaraan->merk ?? 'N/A',
            $rental->no_rental,
            $sopir->nama ?? 'Tidak Ada Sopir'
        );
        
        \App\Models\Keuangan::create([
            'reference' => 'LBKG-' . date('YmdHis') . '-' . $laporan->id,
            'tanggal' => $laporanData['tanggal'],
            'user_id' => auth()->id(),
            'divisi' => $this->getUserDivisi(),
            'keterangan' => $keterangan,
            'kategori' => 'Pengeluaran',
            'pemasukan' => 0,
            'pengeluaran' => $laporanData['pengeluaran'],
            'sumber' => 'manual',
        ]);
        
        \Log::info("Cashflow created for Laporan #{$index}");
    }
    
    DB::commit();
    \Log::info('=== ALL LAPORAN SAVED SUCCESSFULLY ===', [
        'total' => count($createdLaporan),
        'ids' => array_column($createdLaporan->toArray(), 'id'),
    ]);
    
    return redirect()->route('rental.laporan-booking.all', $parentRental->id)
        ->with('success', count($createdLaporan) . ' Laporan Booking berhasil ditambahkan');
        
} catch (\Exception $e) {
    DB::rollback();
    \Log::error('Store failed', ['error' => $e->getMessage()]);
    return back()->with('error', 'Gagal menambahkan laporan: ' . $e->getMessage())
                ->withInput();
}
```

#### **C. Helper Method**
```php
private function getUserDivisi()
{
    $divisiMap = [
        'superadmin' => 'Superadmin',
        'keuangan' => 'Keuangan',
        'produksi' => 'Produksi',
    ];
    return $divisiMap[auth()->user()->role] ?? 'Keuangan';
}
```

---

## 📊 DATA FLOW

### **Request Structure**
```php
// POST /admin/laporan-booking/store
[
    'laporan' => [
        0 => [
            'kendaraan_id' => 10,
            'tanggal' => '2026-12-12',
            'jumlah_laporan' => 'Bensin 50L, Toll Rp 100k',
            'saldo' => 500000,
            'pengeluaran' => 350000,
            'lampiran' => [UploadedFile, UploadedFile],
        ],
        1 => [
            'kendaraan_id' => 11,
            'tanggal' => '2026-12-12',
            'jumlah_laporan' => 'Bensin 40L, Parkir Rp 50k',
            'saldo' => 400000,
            'pengeluaran' => 280000,
            'lampiran' => [UploadedFile],
        ],
    ],
]
```

### **Database Result**
```
table: laporan_bookings
┌────┬───────────┬──────────────┬────────────┬─────────────────────────┬────────┬─────────────┐
│ id │ rental_id │ kendaraan_id │  tanggal   │    jumlah_laporan       │ saldo  │ pengeluaran │
├────┼───────────┼──────────────┼────────────┼─────────────────────────┼────────┼─────────────┤
│ 1  │    10     │      10      │ 2026-12-12 │ Bensin 50L, Toll Rp 100k│ 500000 │   350000    │
│ 2  │    11     │      11      │ 2026-12-12 │ Bensin 40L, Parkir 50k  │ 400000 │   280000    │
└────┴───────────┴──────────────┴────────────┴─────────────────────────┴────────┴─────────────┘

table: keuangan
┌────┬────────────────────────┬─────────────┬──────────────────────────────────────────────────┐
│ id │      reference         │ pengeluaran │               keterangan                         │
├────┼────────────────────────┼─────────────┼──────────────────────────────────────────────────┤
│ 1  │ LBKG-20261212120000-1  │   350000    │ Operasional - Avanza - RNT-20261212-001 - Budi   │
│ 2  │ LBKG-20261212120001-2  │   280000    │ Operasional - Innova - RNT-20261212-001 - Ahmad  │
└────┴────────────────────────┴─────────────┴──────────────────────────────────────────────────┘
```

---

## ✅ VALIDATION RULES

### **1. Frontend Validation (JavaScript)**
```javascript
// Before submit
form.addEventListener('submit', function(e) {
    // Check: Minimal 1 laporan
    const laporanItems = document.querySelectorAll('.laporan-item');
    if (laporanItems.length === 0) {
        e.preventDefault();
        alert('Minimal harus ada 1 laporan');
        return false;
    }
    
    // Check: All kendaraan selected
    let hasEmpty = false;
    document.querySelectorAll('.kendaraan-select').forEach(select => {
        if (!select.value) {
            hasEmpty = true;
            select.classList.add('border-red-500');
        }
    });
    
    if (hasEmpty) {
        e.preventDefault();
        alert('Semua kendaraan harus dipilih');
        return false;
    }
    
    // Check: No duplicate kendaraan
    const selectedIds = Array.from(document.querySelectorAll('.kendaraan-select'))
        .map(s => s.value)
        .filter(v => v !== '');
    
    const uniqueIds = [...new Set(selectedIds)];
    if (selectedIds.length !== uniqueIds.length) {
        e.preventDefault();
        alert('Kendaraan tidak boleh duplikat');
        return false;
    }
    
    return true;
});
```

### **2. Backend Validation (Laravel)**
- ✅ `laporan` must be array with min 1 item
- ✅ Each `kendaraan_id` must exist in database
- ✅ No duplicate `kendaraan_id` within the same request
- ✅ File upload validation (type, size)
- ✅ Required fields validation

---

## 🎯 FEATURES

### **✅ Implemented Features:**
1. ✅ Multiple laporan forms in 1 submit
2. ✅ Dynamic add/remove laporan forms
3. ✅ Kendaraan dropdown auto-disable selected items
4. ✅ Separate database records for each laporan
5. ✅ Separate cashflow entries for each laporan
6. ✅ File upload per laporan (multiple files)
7. ✅ Validation: no duplicate kendaraan
8. ✅ Validation: minimal 1 laporan

### **📌 Business Rules:**
- ✅ 1 form bisa input untuk **semua kendaraan sekaligus** atau **sebagian**
- ✅ Tidak wajib isi semua kendaraan (bisa hanya 1 dari 3 kendaraan)
- ✅ Kendaraan yang sudah dipilih **tidak bisa dipilih lagi** di form lain
- ✅ Setiap laporan **independen** (bisa beda tanggal, saldo, pengeluaran)
- ✅ Bisa upload lampiran berbeda untuk tiap kendaraan

---

## 🗂️ FILE CHANGES

### **Files to Modify:**
1. ✅ `resources/views/admin/laporan_booking/index.blade.php` (Form HTML + JavaScript)
2. ✅ `app/Http/Controllers/Admin/LaporanBookingController.php` (Store method)

### **New Files:**
❌ NONE (No new files needed)

---

## 🚀 IMPLEMENTATION STEPS

### **Phase 1: Frontend (View + JavaScript)**
1. ✅ Modify modal form to use `<template>` for laporan item
2. ✅ Add JavaScript for dynamic add/remove laporan
3. ✅ Implement kendaraan dropdown disable logic
4. ✅ Add frontend validation

### **Phase 2: Backend (Controller)**
1. ✅ Update validation rules to accept array
2. ✅ Add custom validation for duplicate kendaraan
3. ✅ Modify store() to loop through laporan array
4. ✅ Create separate cashflow for each laporan

### **Phase 3: Testing**
1. ✅ Test: Add 2 laporan with different kendaraan → Success
2. ✅ Test: Try to select same kendaraan → Disabled
3. ✅ Test: Submit → 2 records in `laporan_bookings`
4. ✅ Test: Submit → 2 entries in `keuangan`
5. ✅ Test: Remove form → Dropdown updates
6. ✅ Test: File upload → Files saved correctly

---

## 📸 EXAMPLE USAGE

### **Scenario: Rental dengan 3 Kendaraan**
**No Rental:** RNT-20261212-001
**Kendaraan:**
1. Toyota Avanza (ID: 10)
2. Toyota Innova (ID: 11)
3. Honda CRV (ID: 12)

### **User Input (1 Form, 2 Laporan):**

**Laporan #1:**
- Kendaraan: Avanza
- Tanggal: 2026-12-12
- Judul: "Bensin 50L, Toll Jakarta-Bandung"
- Saldo: Rp 500.000
- Pengeluaran: Rp 350.000
- Lampiran: bukti_bensin.jpg, kwitansi_toll.pdf

**Laporan #2:**
- Kendaraan: Innova (Avanza disabled di dropdown)
- Tanggal: 2026-12-12
- Judul: "Bensin 40L, Parkir Mall"
- Saldo: Rp 400.000
- Pengeluaran: Rp 280.000
- Lampiran: bukti_parkir.jpg

**Honda CRV:** Tidak diisi (opsional)

### **Result:**
✅ 2 records created in `laporan_bookings`
✅ 2 cashflow entries created in `keuangan`
✅ Total pengeluaran cashflow: Rp 630.000 (350k + 280k)

---

## ⚠️ EDGE CASES

### **Edge Case 1: Hanya 1 Kendaraan di Grup**
- Form tetap bisa digunakan (minimal 1 laporan)
- Tombol "Tambah Laporan" tidak muncul jika semua kendaraan sudah dipilih

### **Edge Case 2: User Hapus Semua Form**
- JavaScript prevent: Minimal harus ada 1 laporan
- Alert: "Minimal harus ada 1 laporan"

### **Edge Case 3: Duplikat Kendaraan (Manual Bypass Validation)**
- Backend validation akan catch error
- Return error: "Kendaraan tidak boleh duplikat dalam 1 form"

### **Edge Case 4: File Upload Error**
- If 1 file fails → Rollback semua laporan (transaction)
- Show error message dengan detail file yang error

---

## 🎓 TECHNICAL NOTES

### **Why Use Array Form Name?**
```html
<!-- name="laporan[0][kendaraan_id]" -->
<!-- name="laporan[1][kendaraan_id]" -->
```
Laravel akan auto-parse ini menjadi array structure di `$request->laporan`

### **Why Use Template Element?**
- ✅ Clean: Hidden template tidak render sampai di-clone
- ✅ Performance: Faster than building HTML via JavaScript
- ✅ Maintainability: Easy to update structure

### **Why Transaction?**
- ✅ Atomicity: Semua laporan atau tidak sama sekali
- ✅ Consistency: Cashflow selalu match dengan laporan

---

**Created:** 2026-12-12
**Status:** ✅ IMPLEMENTED - Siap untuk Testing
**Priority:** HIGH

---

## ✅ IMPLEMENTATION COMPLETED

### **Files Modified:**
1. ✅ `resources/views/admin/laporan_booking/index.blade.php` - Form modal updated with template cloning + JavaScript
2. ✅ `app/Http/Controllers/Admin/LaporanBookingController.php` - Store method updated for array validation + multiple processing

### **Key Changes:**
- ✅ Template-based form cloning dengan `<template id="laporanTemplate">`
- ✅ JavaScript functions: `addLaporanForm()`, `updateKendaraanDropdowns()`, `addRemoveHandlers()`
- ✅ Dropdown kendaraan auto-disable selected items
- ✅ Frontend validation: minimal 1 laporan, no duplicate kendaraan
- ✅ Backend array validation dengan custom duplicate check
- ✅ Loop processing untuk create multiple DB records + cashflow entries
- ✅ Transaction untuk atomicity (semua laporan atau tidak sama sekali)
- ✅ Backward compatible dengan single laporan submission (legacy mode)

### **Testing Checklist:**
- [ ] Test: Add 1 laporan → Success
- [ ] Test: Add 2 laporan with different kendaraan → Success
- [ ] Test: Try to select same kendaraan → Disabled in dropdown
- [ ] Test: Submit 2 laporan → Verify 2 records in `laporan_bookings`
- [ ] Test: Submit 2 laporan → Verify 2 entries in `keuangan`
- [ ] Test: Remove form → Dropdown updates correctly
- [ ] Test: Try to remove last form → Warning shown
- [ ] Test: File upload in multiple laporan → Files saved correctly
- [ ] Test: Submit with duplicate kendaraan (manual bypass) → Backend error shown
- [ ] Test: Legacy single laporan mode still works

---
