# 📋 FITUR DOKUMEN PELANGGAN DI FORM RENTAL

## 🎯 Konsep Fitur

Fitur ini menambahkan form dokumen pelanggan yang **conditional** di setiap item kendaraan dalam form rental, dengan ketentuan:

### **1. Trigger Muncul/Hilang**
- Form dokumen **MUNCUL** ketika user pilih **"Lepas Kunci"** (default)
- Form dokumen **HILANG** ketika user pilih **"Dengan Sopir"**

### **2. Jenis Pelanggan Menentukan Field**

#### **A. Perorangan** (9 field):
1. `no_ktp` (input text) *
2. `id_card` (input file) *
3. `sim` (input file) *
4. `npwp` (input file) - opsional
5. `foto_dengan_ktp` (input file) *
6. `kk` (input file) - opsional
7. `copy_pbb` (input file) - opsional
8. `surat_sewa_tempat` (input file) - opsional
9. `copy_rekening_listrik` (input file) - opsional

#### **B. Perusahaan** (18 field):
1. `nama_perusahaan` (input text) *
2. `jabatan` (input text) *
3. `kontak_pelanggan` (input text) *
4. `no_whatsapp` (input text) *
5. `no_ktp` (input text) *
6. `id_card` (input file) *
7. `sim` (input file) *
8. `npwp` (input file) *
9. `nomor_akta` (input file) *
10. `nomor_siup` (input file) - opsional
11. `nomor_nib` (input file) - opsional
12. `website` (input text) - opsional
13. `alamat` (textarea) *
14. `province_id` (dropdown) *
15. `city_id` (dropdown) *
16. `kode_pos` (input text) - opsional
17. `negara` (dropdown) *
18. `sumber_customer` (input text) - opsional

**Catatan:** * = wajib

### **3. Multi-Kendaraan: Auto Sync**

Jika ada **lebih dari 1 kendaraan**:
- **Kendaraan 1 (Pertama)**: Input penuh, editable
- **Kendaraan 2, 3, dst**: Otomatis **ngikut** (sync) data dari kendaraan 1, readonly
- Badge muncul di kendaraan 2+: **"🔄 Auto sync dari kendaraan 1"**

---

## 🛠️ Implementasi

### **Step 1: Update Jenis Pelanggan di Form Utama**

Edit file: `resources/views/admin/rental/_form_multi_vehicle.blade.php`

**Ubah bagian jenis_pelanggan di section Data Pelanggan:**

```blade
<div>
    <label class="text-xs font-semibold text-gray-600 mb-1 block">
        Jenis Pelanggan <span class="text-red-500">*</span>
    </label>
    <select name="jenis_pelanggan" id="jenis_pelanggan"
        class="w-full border rounded-lg px-3 py-2 text-sm" required onchange="toggleDokumenPelangganJenis()">
        <option value="">-- Pilih Jenis --</option>
        <option value="perorangan" {{ old('jenis_pelanggan') == 'perorangan' ? 'selected' : '' }}>Perorangan</option>
        <option value="perusahaan" {{ old('jenis_pelanggan') == 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
        <option value="instansi" {{ old('jenis_pelanggan') == 'instansi' ? 'selected' : '' }}>Instansi</option>
        <option value="pemerintah" {{ old('jenis_pelanggan') == 'pemerintah' ? 'selected' : '' }}>Pemerintah</option>
        <option value="lainnya" {{ old('jenis_pelanggan') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
    </select>
</div>
```

### **Step 2: Include Partial di Template Kendaraan**

Edit file: `resources/views/admin/rental/_form_multi_vehicle.blade.php`

**Cari bagian Status Kunci di dalam `<template id="template-kendaraan-item">`, tambahkan include SETELAH div status kunci:**

```blade
{{-- Status Kunci (NEW) --}}
<div class="md:col-span-2 bg-indigo-50 rounded-lg p-3 border border-indigo-100">
    <p class="text-xs font-semibold text-gray-700 mb-2">Status Kunci</p>
    <div class="flex gap-4 status-kunci-group">
        <label class="inline-flex items-center cursor-pointer">
            <input type="radio" name="status_kunci_temp" value="lepas_kunci" class="status-kunci mr-2" checked onchange="toggleSopirSection(this)">
            <span class="text-sm">Lepas Kunci</span>
        </label>
        <label class="inline-flex items-center cursor-pointer">
            <input type="radio" name="status_kunci_temp" value="dengan_sopir" class="status-kunci mr-2" onchange="toggleSopirSection(this)">
            <span class="text-sm">Dengan Sopir</span>
        </label>
    </div>
    <input type="hidden" name="status_kunci[]" class="status-kunci-hidden" value="lepas_kunci">
</div>

{{-- ✅ TAMBAHKAN INI: Form Dokumen Pelanggan (Conditional) --}}
@include('admin.rental._form_dokumen_pelanggan')
```

### **Step 3: Tambahkan JavaScript Functions**

Edit file: `resources/views/admin/rental/_form_multi_vehicle.blade.php`

**Tambahkan di bagian <script> sebelum closing tag:**

```javascript
// ===================================================
// DOKUMEN PELANGGAN FUNCTIONS
// ===================================================

// Global: Menyimpan data dokumen dari kendaraan pertama
let globalDokumenPelanggan = {
    jenis: 'perorangan', // perorangan atau perusahaan
    data: {}
};

// Toggle dokumen pelanggan berdasarkan jenis pelanggan (perorangan vs perusahaan)
function toggleDokumenPelangganJenis() {
    const jenisPelanggan = document.getElementById('jenis_pelanggan').value;
    globalDokumenPelanggan.jenis = jenisPelanggan;
    
    // Update semua item kendaraan
    document.querySelectorAll('.kendaraan-item').forEach(item => {
        const peroran​ganFields = item.querySelector('.dokumen-perorangan-fields');
        const perusahaanFields = item.querySelector('.dokumen-perusahaan-fields');
        
        if (!peroran​ganFields || !perusahaanFields) return;
        
        // Set required based on jenis
        if (jenisPelanggan === 'perorangan') {
            peroran​ganFields.classList.remove('hidden');
            perusahaanFields.classList.add('hidden');
            setRequiredDokumenPerorangan(item, true);
            setRequiredDokumenPerusahaan(item, false);
        } else if (jenisPelanggan === 'perusahaan' || jenisPelanggan === 'instansi' || jenisPelanggan === 'pemerintah') {
            peroran​ganFields.classList.add('hidden');
            perusahaanFields.classList.remove('hidden');
            setRequiredDokumenPerorangan(item, false);
            setRequiredDokumenPerusahaan(item, true);
        } else {
            // Lainnya: sembunyikan semua
            peroran​ganFields.classList.add('hidden');
            perusahaanFields.classList.add('hidden');
            setRequiredDokumenPerorangan(item, false);
            setRequiredDokumenPerusahaan(item, false);
        }
    });
}

// Set required untuk dokumen perorangan
function setRequiredDokumenPerorangan(item, isRequired) {
    const fields = [
        '.pelanggan-no-ktp',
        '.pelanggan-id-card',
        '.pelanggan-sim',
        '.pelanggan-foto-dengan-ktp'
    ];
    
    fields.forEach(selector => {
        const input = item.querySelector(selector);
        if (input) {
            input.required = isRequired;
        }
    });
}

// Set required untuk dokumen perusahaan
function setRequiredDokumenPerusahaan(item, isRequired) {
    const fields = [
        '.pelanggan-nama-perusahaan',
        '.pelanggan-jabatan',
        '.pelanggan-kontak-perusahaan',
        '.pelanggan-no-whatsapp',
        '.pelanggan-no-ktp-perusahaan',
        '.pelanggan-alamat-perusahaan',
        '.pelanggan-province-id',
        '.pelanggan-city-id',
        '.pelanggan-negara',
        '.pelanggan-id-card-perusahaan',
        '.pelanggan-sim-perusahaan',
        '.pelanggan-npwp-perusahaan',
        '.pelanggan-nomor-akta'
    ];
    
    fields.forEach(selector => {
        const input = item.querySelector(selector);
        if (input) {
            input.required = isRequired;
        }
    });
}

// Toggle sopir section (UPDATED: Include dokumen pelanggan logic)
function toggleSopirSection(radio) {
    const item = radio.closest('.kendaraan-item');
    const sopirSection = item.querySelector('.sopir-section');
    const dokumenPelangganSection = item.querySelector('.dokumen-pelanggan-section');
    const statusKunci = item.querySelector('.status-kunci:checked').value;
    
    // ... existing code for sopir section ...
    
    // ✅ NEW: Toggle dokumen pelanggan section
    if (statusKunci === 'lepas_kunci') {
        // Show dokumen pelanggan
        if (dokumenPelangganSection) {
            dokumenPelangganSection.classList.remove('hidden');
            
            // Check if this is first item or not
            const allItems = document.querySelectorAll('.kendaraan-item');
            const isFirstItem = item === allItems[0];
            
            if (isFirstItem) {
                // First item: editable
                enableDokumenPelangganInputs(item, true);
                showDokumenSyncBadge(item, false);
            } else {
                // Other items: readonly, sync from first
                syncDokumenPelangganFromFirst(item);
                showDokumenSyncBadge(item, true);
            }
            
            // Trigger jenis pelanggan toggle
            toggleDokumenPelangganJenis();
        }
    } else {
        // Hide dokumen pelanggan
        if (dokumenPelangganSection) {
            dokumenPelangganSection.classList.add('hidden');
            // Reset required
            setRequiredDokumenPerorangan(item, false);
            setRequiredDokumenPerusahaan(item, false);
        }
    }
    
    // ... rest of existing code ...
}

// Enable/disable dokumen pelanggan inputs
function enableDokumenPelangganInputs(item, isEnabled) {
    const allInputs = item.querySelectorAll('.dokumen-pelanggan-section input, .dokumen-pelanggan-section select, .dokumen-pelanggan-section textarea');
    allInputs.forEach(input => {
        input.readOnly = !isEnabled;
        input.disabled = !isEnabled;
    });
    
    // Show/hide notes
    const noteFirst = item.querySelector('.dokumen-note-first');
    const noteSync = item.querySelector('.dokumen-note-sync');
    if (noteFirst) noteFirst.classList.toggle('hidden', !isEnabled);
    if (noteSync) noteSync.classList.toggle('hidden', isEnabled);
}

// Show/hide sync badge
function showDokumenSyncBadge(item, show) {
    const badge = item.querySelector('.dokumen-sync-badge');
    if (badge) {
        badge.classList.toggle('hidden', !show);
    }
}

// Sync dokumen pelanggan from first item
function syncDokumenPelangganFromFirst(targetItem) {
    const firstItem = document.querySelector('.kendaraan-item');
    if (!firstItem || firstItem === targetItem) return;
    
    // Sync text inputs
    const textSelectors = [
        '.pelanggan-no-ktp',
        '.pelanggan-nama-perusahaan',
        '.pelanggan-jabatan',
        '.pelanggan-kontak-perusahaan',
        '.pelanggan-no-whatsapp',
        '.pelanggan-no-ktp-perusahaan',
        '.pelanggan-website',
        '.pelanggan-alamat-perusahaan',
        '.pelanggan-kode-pos',
        '.pelanggan-sumber-customer'
    ];
    
    textSelectors.forEach(selector => {
        const sourceInput = firstItem.querySelector(selector);
        const targetInput = targetItem.querySelector(selector);
        if (sourceInput && targetInput) {
            targetInput.value = sourceInput.value;
        }
    });
    
    // Sync selects
    const selectSelectors = [
        '.pelanggan-province-id',
        '.pelanggan-city-id',
        '.pelanggan-negara'
    ];
    
    selectSelectors.forEach(selector => {
        const sourceSelect = firstItem.querySelector(selector);
        const targetSelect = targetItem.querySelector(selector);
        if (sourceSelect && targetSelect) {
            targetSelect.value = sourceSelect.value;
        }
    });
    
    // File inputs: tampilkan nama file yang di-upload di item pertama
    const fileSelectors = [
        '.pelanggan-id-card',
        '.pelanggan-sim',
        '.pelanggan-npwp',
        '.pelanggan-foto-dengan-ktp',
        '.pelanggan-kk',
        '.pelanggan-copy-pbb',
        '.pelanggan-surat-sewa-tempat',
        '.pelanggan-copy-rekening-listrik',
        '.pelanggan-id-card-perusahaan',
        '.pelanggan-sim-perusahaan',
        '.pelanggan-npwp-perusahaan',
        '.pelanggan-nomor-akta',
        '.pelanggan-nomor-siup',
        '.pelanggan-nomor-nib'
    ];
    
    fileSelectors.forEach(selector => {
        const sourceInput = firstItem.querySelector(selector);
        const targetInput = targetItem.querySelector(selector);
        if (sourceInput && targetInput && sourceInput.files.length > 0) {
            // Show filename in target (readonly placeholder)
            targetInput.setAttribute('data-filename', sourceInput.files[0].name);
            targetInput.setAttribute('placeholder', `File: ${sourceInput.files[0].name}`);
        }
    });
    
    // Disable all inputs in target
    enableDokumenPelangganInputs(targetItem, false);
}

// Load cities based on province selection
function loadCitiesForPelanggan(selectElement) {
    const provinceId = selectElement.value;
    const item = selectElement.closest('.kendaraan-item');
    const citySelect = item.querySelector('.pelanggan-city-id');
    
    if (!provinceId) {
        citySelect.innerHTML = '<option value="">-- Pilih Kota --</option>';
        return;
    }
    
    // TODO: Load cities via AJAX
    // fetch(`/api/cities/${provinceId}`)
    //     .then(response => response.json())
    //     .then(data => {
    //         citySelect.innerHTML = '<option value="">-- Pilih Kota --</option>';
    //         data.forEach(city => {
    //             citySelect.innerHTML += `<option value="${city.id}">${city.name}</option>`;
    //         });
    //     });
    
    // Temporary: show placeholder
    citySelect.innerHTML = '<option value="">-- Load cities from server --</option>';
}

// ===================================================
// END DOKUMEN PELANGGAN FUNCTIONS
// ===================================================
```

### **Step 4: Update Controller untuk Handle Data**

Edit file: `app/Http/Controllers/Admin/RentalController.php`

**Tambahkan method untuk handle dokumen pelanggan:**

```php
protected function handleDokumenPelanggan($request, $pelangganId)
{
    $pelanggan = Pelanggan::findOrFail($pelangganId);
    
    // Update text fields
    $textFields = [
        'pelanggan_no_ktp' => 'no_ktp',
        'pelanggan_nama_perusahaan' => 'nama_perusahaan',
        'pelanggan_jabatan' => 'jabatan',
        'pelanggan_kontak_perusahaan' => 'kontak_pelanggan',
        'pelanggan_no_whatsapp' => 'no_whatsapp',
        'pelanggan_website' => 'website',
        'pelanggan_alamat_perusahaan' => 'alamat',
        'pelanggan_province_id' => 'province_id',
        'pelanggan_city_id' => 'city_id',
        'pelanggan_kode_pos' => 'kode_pos',
        'pelanggan_negara' => 'negara',
        'pelanggan_sumber_customer' => 'sumber_customer',
    ];
    
    foreach ($textFields as $requestKey => $dbColumn) {
        if ($request->has($requestKey)) {
            $pelanggan->$dbColumn = $request->$requestKey;
        }
    }
    
    // Handle file uploads
    $fileFields = [
        'pelanggan_id_card' => 'id_card',
        'pelanggan_sim' => 'sim',
        'pelanggan_npwp' => 'npwp',
        'pelanggan_foto_dengan_ktp' => 'foto_dengan_ktp',
        'pelanggan_kk' => 'kk',
        'pelanggan_copy_pbb' => 'copy_pbb',
        'pelanggan_surat_sewa_tempat' => 'surat_sewa_tempat',
        'pelanggan_copy_rekening_listrik' => 'copy_rekening_listrik',
        'pelanggan_nomor_akta' => 'nomor_akta',
        'pelanggan_nomor_siup' => 'nomor_siup',
        'pelanggan_nomor_nib' => 'nomor_nib',
    ];
    
    foreach ($fileFields as $requestKey => $dbColumn) {
        if ($request->hasFile($requestKey)) {
            $file = $request->file($requestKey);
            $filename = time() . '_' . $dbColumn . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/dokumen_pelanggan', $filename);
            $pelanggan->$dbColumn = str_replace('public/', '', $path);
        }
    }
    
    $pelanggan->save();
    
    return $pelanggan;
}
```

**Update method store():**

```php
public function store(Request $request)
{
    DB::beginTransaction();
    
    try {
        // 1. Create/update pelanggan
        $pelanggan = Pelanggan::firstOrCreate(
            ['kontak_pelanggan' => $request->kontak_pelanggan],
            [
                'nama_pelanggan' => $request->nama_pelanggan,
                'email_pelanggan' => $request->email_pelanggan,
                'jenis_pelanggan' => $request->jenis_pelanggan,
                'alamat' => $request->alamat_pelanggan,
            ]
        );
        
        // 2. Handle dokumen pelanggan (hanya untuk lepas kunci)
        if ($request->has('pelanggan_no_ktp')) {
            $this->handleDokumenPelanggan($request, $pelanggan->id);
        }
        
        // 3. ... rest of rental creation logic ...
        
        DB::commit();
        return response()->json(['success' => true]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
```

---

## 📦 Database Seeder (Provinsi & Kota)

Karena data provinsi dan kota Indonesia sangat banyak, Anda bisa:

### **Option 1: Import dari Package**
```bash
composer require laravolt/indonesia
php artisan laravolt:indonesia:install
php artisan laravolt:indonesia:seed
```

### **Option 2: Manual Seeder (Basic)**
```php
// database/seeders/ProvinceSeeder.php
public function run()
{
    $provinces = [
        'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur',
        'Banten', 'Bali', 'Sumatera Utara', 'Sumatera Barat',
        // ... dst
    ];
    
    foreach ($provinces as $province) {
        Province::create(['name' => $province]);
    }
}
```

---

## ✅ Checklist Implementasi

- [ ] Run migration: `php artisan migrate`
- [ ] Update jenis_pelanggan dropdown di form
- [ ] Include partial `_form_dokumen_pelanggan.blade.php`
- [ ] Tambahkan JavaScript functions
- [ ] Update RentalController->store()
- [ ] Seed provinces & cities data
- [ ] Test form dengan 1 kendaraan (lepas kunci)
- [ ] Test form dengan 2+ kendaraan (auto sync)
- [ ] Test toggle perorangan vs perusahaan
- [ ] Test toggle lepas kunci vs dengan sopir

---

## 🚨 Catatan Penting

1. **File Upload**: Pastikan folder `storage/app/public/dokumen_pelanggan` exists dan writable
2. **Validasi**: Tambahkan validasi file size (max 5MB) dan format di controller
3. **Security**: Sanitize filename untuk hindari path traversal attack
4. **UX**: Jika user ubah jenis pelanggan di tengah-tengah input, confirm dulu (data akan hilang)
5. **Sync Logic**: Data dokumen hanya di-submit SEKALI dari kendaraan pertama

---

## 🎨 Customization

Jika ingin ubah style/warna:
- Cyan color (`cyan-50`, `cyan-300`, dll) bisa diganti dengan warna lain
- Badge "Auto sync" bisa disembunyikan jika tidak diinginkan
- Required fields bisa disesuaikan dengan kebutuhan bisnis

---

**Selesai!** 🎉

Fitur dokumen pelanggan siap digunakan dengan logika conditional yang kompleks namun user-friendly.
