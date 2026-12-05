# ✅ SUMMARY - Checkbox Aktif/Nonaktif untuk EXCLUDE

## 🎯 TUJUAN
Menambahkan checkbox **Aktif/Nonaktif** untuk status pembookingan **EXCLUDE**, agar admin bisa memilih apakah ingin mengisi biaya tambahan (bensin, tol, parkir, makan) atau hanya zona dan harga zona saja.

---

## 📋 REQUIREMENT

### **INCLUDE (Tidak Ada Checkbox)**
- Semua field langsung muncul
- **Zona & Harga Zona**: OPSIONAL
- **Bensin, Tol, Parkir, Makan**: **WAJIB** (required)
- Logic: Hanya zona masuk ke total

### **EXCLUDE (Ada Checkbox)**

#### ✅ **Checkbox AKTIF (Checked)**
- **Zona & Harga Zona**: OPSIONAL
- **Bensin, Tol, Parkir, Makan**: TAMPIL & **WAJIB** (required)
- Logic: Semua biaya masuk ke total

#### ❌ **Checkbox NONAKTIF (Unchecked)**
- **Zona & Harga Zona**: TAMPIL & OPSIONAL
- **Bensin, Tol, Parkir, Makan**: **HIDDEN** (tidak ditampilkan)
- Logic: Hanya zona masuk ke total

---

## ✅ PERUBAHAN YANG DILAKUKAN

### 1. **Database Migration** (NEW)
**File:** `database/migrations/2026_11_12_000002_add_biaya_sopir_aktif_to_rentals_table.php`

- Menambahkan kolom `biaya_sopir_aktif` BOOLEAN DEFAULT TRUE
- Posisi: Setelah kolom `status_pembookingan`
- **STATUS:** Migration file sudah dibuat, **BELUM DIJALANKAN**
- **ACTION REQUIRED:** Run `php artisan migrate`

```php
$table->boolean('biaya_sopir_aktif')
      ->default(true)
      ->after('status_pembookingan')
      ->comment('Toggle input biaya sopir tambahan - khusus EXCLUDE');
```

---

### 2. **Model Rental**
**File:** `app/Models/Rental.php`

- Menambahkan `'biaya_sopir_aktif'` ke `$fillable`

```php
protected $fillable = [
    // ... existing fields
    'status_pembookingan',
    'biaya_sopir_aktif',
    'zona',
    // ... other fields
];
```

---

### 3. **Controller - RentalController**
**File:** `app/Http/Controllers/Admin/RentalController.php` - Method `updateBiayaSopir()`

#### 3a. Update Toggle Biaya Sopir Aktif

```php
// Update toggle biaya sopir aktif (khusus exclude)
if ($request->has('biaya_sopir_aktif')) {
    $rental->biaya_sopir_aktif = $request->biaya_sopir_aktif == '1';
}
```

#### 3b. Update Logic Perhitungan

```php
// Hitung total biaya sopir untuk LAPORAN (semua biaya)
$totalBiayaSopirLaporan = ($request->harga_zona ?? 0) 
                        + ($request->biaya_bensin ?? 0) 
                        + ($request->biaya_toll ?? 0) 
                        + ($request->biaya_parkir ?? 0) 
                        + ($request->uang_makan ?? 0);

// Hitung yang MASUK ke total biaya rental
if ($rental->status_pembookingan === 'include') {
    // INCLUDE: Hanya zona yang masuk ke total
    $biayaSopirMasukTotal = ($request->harga_zona ?? 0);
} else {
    // EXCLUDE (atau null/default)
    // Jika biaya_sopir_aktif = false (nonaktif), hanya zona yang masuk
    // Jika biaya_sopir_aktif = true (aktif), semua biaya masuk
    if ($rental->biaya_sopir_aktif) {
        $biayaSopirMasukTotal = $totalBiayaSopirLaporan; // Semua masuk
    } else {
        $biayaSopirMasukTotal = ($request->harga_zona ?? 0); // Hanya zona
    }
}

// Update field-field biaya sopir
// Untuk EXCLUDE nonaktif, bensin/tol/parkir/makan di-set 0
if ($rental->status_pembookingan === 'exclude' && !$rental->biaya_sopir_aktif) {
    $rental->biaya_bensin   = 0;
    $rental->biaya_toll     = 0;
    $rental->biaya_parkir   = 0;
    $rental->uang_makan     = 0;
} else {
    $rental->biaya_bensin   = $request->biaya_bensin ?? 0;
    $rental->biaya_toll     = $request->biaya_toll ?? 0;
    $rental->biaya_parkir   = $request->biaya_parkir ?? 0;
    $rental->uang_makan     = $request->uang_makan ?? 0;
}
```

✅ **Logic Controller UPDATED!**

---

### 4. **View - show.blade.php**

#### 4a. Checkbox Aktif/Nonaktif (Hanya untuk EXCLUDE)

**Location:** Setelah `Informasi Perjalanan`, sebelum grid biaya

```blade
{{-- Checkbox Aktif/Nonaktif untuk EXCLUDE --}}
@if($rental->status_pembookingan === 'exclude')
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl px-5 py-4">
    <div class="flex items-center gap-4">
        <div class="flex items-center">
            <input type="checkbox" 
                   id="biaya_sopir_aktif" 
                   name="biaya_sopir_aktif" 
                   value="1"
                   {{ old('biaya_sopir_aktif', $rental->biaya_sopir_aktif ?? true) ? 'checked' : '' }}
                   class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
        </div>
        <div class="flex-1">
            <label for="biaya_sopir_aktif" class="text-sm font-bold text-blue-800 cursor-pointer flex items-center gap-2">
                <i class="fa fa-toggle-on text-blue-600"></i>
                Aktifkan Input Biaya Sopir Tambahan
            </label>
            <p class="text-xs text-gray-600 mt-1">
                Centang untuk mengisi Bensin, Tol, Parkir, dan Uang Makan. 
                Jika tidak dicentang, hanya Zona dan Harga Zona yang bisa diisi.
            </p>
        </div>
    </div>
</div>
@endif
```

✅ **Checkbox ditampilkan hanya untuk EXCLUDE**

---

#### 4b. Update Field Biaya Sopir

**Changes:**
- Tambahkan class `biaya-tambahan-field` untuk bensin, tol, parkir, makan
- Tambahkan data-attribute `data-field` untuk identifier
- Tambahkan `required-if-aktif` span untuk tanda * (bintang) conditional
- Update required attribute: INCLUDE = always required, EXCLUDE = conditional

```blade
{{-- Biaya Bensin --}}
<div class="biaya-tambahan-field" data-field="bensin">
    <label class="block text-xs font-bold text-gray-700 mb-2">
        <i class="fa fa-gas-pump text-red-500"></i> Bensin
        @if($rental->status_pembookingan === 'include')
            <span class="text-red-500">*</span>
        @else
            <span class="required-if-aktif text-red-500" 
                  style="display: {{ old('biaya_sopir_aktif', $rental->biaya_sopir_aktif ?? true) ? 'inline' : 'none' }}">*</span>
        @endif
    </label>
    <div class="relative">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
        <input type="number" name="biaya_bensin" value="{{ old('biaya_bensin', $rental->biaya_bensin ?? 0) }}" 
            placeholder="0"
            class="biaya-bensin-input w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all"
            {{ $rental->status_pembookingan === 'include' ? 'required' : '' }}>
    </div>
</div>
```

✅ **Sama untuk Tol, Parkir, dan Uang Makan**

---

#### 4c. JavaScript Toggle Logic

**Location:** @push('scripts') - setelah toggle edit total biaya

```javascript
// Toggle Biaya Tambahan Fields (EXCLUDE checkbox)
const checkboxBiayaSopirAktif = document.getElementById('biaya_sopir_aktif');
if (checkboxBiayaSopirAktif) {
    checkboxBiayaSopirAktif.addEventListener('change', function() {
        const isAktif = this.checked;
        const biayaTambahanFields = document.querySelectorAll('.biaya-tambahan-field');
        const requiredStars = document.querySelectorAll('.required-if-aktif');
        const biayaInputs = [
            document.querySelector('.biaya-bensin-input'),
            document.querySelector('.biaya-toll-input'),
            document.querySelector('.biaya-parkir-input'),
            document.querySelector('.uang-makan-input')
        ];

        if (isAktif) {
            // AKTIF: Show all fields, make required
            biayaTambahanFields.forEach(field => {
                field.style.display = 'block';
            });
            requiredStars.forEach(star => {
                star.style.display = 'inline';
            });
            biayaInputs.forEach(input => {
                if (input) input.setAttribute('required', 'required');
            });
        } else {
            // NONAKTIF: Hide fields, remove required, reset values to 0
            biayaTambahanFields.forEach(field => {
                field.style.display = 'none';
            });
            requiredStars.forEach(star => {
                star.style.display = 'none';
            });
            biayaInputs.forEach(input => {
                if (input) {
                    input.removeAttribute('required');
                    input.value = 0;
                }
            });
        }
    });

    // Trigger on page load
    checkboxBiayaSopirAktif.dispatchEvent(new Event('change'));
}
```

✅ **JavaScript handle show/hide & required conditional**

---

## 📊 MATRIX LOGIC LENGKAP (UPDATED)

| Status | Checkbox | Zona/Harga Zona | Bensin/Tol/Parkir/Makan | Required? | Yang Masuk Total |
|--------|----------|-----------------|------------------------|-----------|------------------|
| **INCLUDE** | N/A (tidak ada) | ✅ Tampil | ✅ Tampil | Biaya tambahan: **REQUIRED** | Hanya zona |
| **EXCLUDE** | ✅ **AKTIF** | ✅ Tampil | ✅ Tampil | Biaya tambahan: **REQUIRED** | **SEMUA biaya** |
| **EXCLUDE** | ❌ **NONAKTIF** | ✅ Tampil | ❌ **HIDDEN** | Tidak ada (zona opsional) | Hanya zona |

---

## 🎯 CONTOH USE CASE

### Use Case 1: INCLUDE (Harus Isi Semua Kecuali Zona)
```
Admin pilih: STATUS = INCLUDE

Form:
- Zona: [opsional]
- Harga Zona: [opsional]
- Bensin: [REQUIRED] ✅
- Tol: [REQUIRED] ✅
- Parkir: [REQUIRED] ✅
- Makan: [REQUIRED] ✅

Logic:
- Hanya zona masuk ke total
- Bensin, tol, parkir, makan untuk laporan
```

---

### Use Case 2: EXCLUDE + AKTIF (Isi Semua, Semua Masuk ke Total)
```
Admin pilih: STATUS = EXCLUDE, CHECKBOX = AKTIF

Form:
- [✅] Aktifkan Input Biaya Sopir Tambahan
- Zona: [opsional]
- Harga Zona: [opsional]
- Bensin: [REQUIRED] ✅
- Tol: [REQUIRED] ✅
- Parkir: [REQUIRED] ✅
- Makan: [REQUIRED] ✅

Logic:
- SEMUA biaya masuk ke total (zona + bensin + tol + parkir + makan)
```

---

### Use Case 3: EXCLUDE + NONAKTIF (Hanya Zona)
```
Admin pilih: STATUS = EXCLUDE, CHECKBOX = NONAKTIF

Form:
- [  ] Aktifkan Input Biaya Sopir Tambahan
- Zona: [opsional]
- Harga Zona: [opsional]
- Bensin: [HIDDEN] ❌
- Tol: [HIDDEN] ❌
- Parkir: [HIDDEN] ❌
- Makan: [HIDDEN] ❌

Logic:
- Hanya zona masuk ke total
- Biaya tambahan di-set 0
```

---

## ✅ FILES YANG DIMODIFIKASI

1. ✅ `database/migrations/2026_11_12_000002_add_biaya_sopir_aktif_to_rentals_table.php` - **BELUM DIJALANKAN**
2. ✅ `app/Models/Rental.php` - Added `biaya_sopir_aktif` to $fillable
3. ✅ `app/Http/Controllers/Admin/RentalController.php` - Updated `updateBiayaSopir()` method:
   - Handle `biaya_sopir_aktif` checkbox
   - Conditional logic: aktif=all masuk, nonaktif=zona only
   - Reset biaya tambahan to 0 if nonaktif
4. ✅ `resources/views/admin/rental/show.blade.php`:
   - Added checkbox section (only for EXCLUDE)
   - Updated field classes & attributes
   - Added JavaScript toggle logic

---

## 🔧 ACTION REQUIRED

### 1. Run Migrations (SEQUENCE PENTING!)
```bash
cd c:\xampp\htdocs\apyrent2
php artisan migrate
```

**SEQUENCE:**
1. Migration `2026_11_12_000001` (status_pembookingan) harus dijalankan DULU
2. Baru migration `2026_11_12_000002` (biaya_sopir_aktif)

---

### 2. Testing Checklist

#### Test 1: INCLUDE (No Checkbox)
- [ ] Buat rental harian dengan sopir, pilih **INCLUDE**
- [ ] Masuk ke detail page, form edit biaya sopir
- [ ] **Checkbox tidak muncul** ✅
- [ ] Field Bensin, Tol, Parkir, Makan: **required** (ada tanda *) ✅
- [ ] Coba submit tanpa isi bensin → Harus error validation ✅
- [ ] Isi semua field (zona opsional, sisanya wajib)
- [ ] Simpan, cek ringkasan biaya: **hanya zona** yang masuk ✅

---

#### Test 2: EXCLUDE + AKTIF (Checkbox Checked)
- [ ] Buat rental harian dengan sopir, pilih **EXCLUDE**
- [ ] Masuk ke detail page, form edit biaya sopir
- [ ] **Checkbox muncul** dan **default CHECKED** ✅
- [ ] Field Bensin, Tol, Parkir, Makan: **TAMPIL** & **required** ✅
- [ ] Coba uncheck checkbox → Field bensin, tol, parkir, makan **HILANG** ✅
- [ ] Check kembali → Field **MUNCUL LAGI** ✅
- [ ] Isi semua field, simpan
- [ ] Cek ringkasan biaya: **SEMUA biaya** masuk ke total ✅

---

#### Test 3: EXCLUDE + NONAKTIF (Checkbox Unchecked)
- [ ] Buat rental harian dengan sopir, pilih **EXCLUDE**
- [ ] Masuk ke detail page, form edit biaya sopir
- [ ] **Uncheck** checkbox "Aktifkan Input Biaya Sopir Tambahan"
- [ ] Field Bensin, Tol, Parkir, Makan: **HIDDEN** ❌
- [ ] Hanya Zona & Harga Zona yang tampil (opsional)
- [ ] Isi zona dan harga zona, simpan
- [ ] Cek database: `biaya_bensin`, `biaya_toll`, `biaya_parkir`, `uang_makan` harus **0** ✅
- [ ] Cek ringkasan biaya: **hanya zona** yang masuk ✅

---

#### Test 4: Bulanan/Tahunan + EXCLUDE (Checkbox tidak muncul - sudah di-hide)
- [ ] Buat rental **bulanan** dengan sopir, pilih **EXCLUDE**
- [ ] Masuk ke detail page
- [ ] **Form biaya sopir di-hide** (sesuai feature sebelumnya) ✅
- [ ] Muncul pesan amber: "Detail Biaya Sopir Tidak Ditampilkan" ✅

---

## 🎉 SUMMARY

**Status:** ✅ **COMPLETED & READY FOR TESTING**  
**Migration Status:** ⚠️ **PENDING** - 2 migrations belum dijalankan  
**Next Step:** Run migrations & test di browser  

**Key Features:**
1. Checkbox **Aktif/Nonaktif** untuk EXCLUDE status pembookingan
2. INCLUDE: Tidak ada checkbox, biaya tambahan WAJIB
3. EXCLUDE + Aktif: Biaya tambahan WAJIB, semua masuk ke total
4. EXCLUDE + Nonaktif: Biaya tambahan HIDDEN, hanya zona masuk ke total
5. JavaScript toggle automatic show/hide & required validation
6. Controller logic: reset biaya tambahan to 0 if nonaktif

**Ready for Production:** ✅ YES (setelah migrations dijalankan)

---

## 📚 RELATED DOCS
- `SUMMARY_FINAL_STATUS_PEMBOOKINGAN.md` - Status pembookingan include/exclude (feature sebelumnya)
- `FINAL_LOGIC_INCLUDE_EXCLUDE_CORRECT.md` - Logic perhitungan yang benar
- `TESTING_GUIDE_STATUS_PEMBOOKINGAN_ALL_TYPES.md` - Panduan testing

---

**Created:** 2026-11-12  
**Last Updated:** 2026-11-12  
**Feature:** Checkbox Aktif/Nonaktif Biaya Sopir (EXCLUDE)
