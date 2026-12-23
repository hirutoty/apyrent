# Analisis Form Tambah Rental - Fitur Manual Kendaraan Input

**Created:** December 12, 2026  
**Feature:** Add manual vehicle input option in rental creation form

---

## 📋 Overview

Fitur ini memungkinkan user untuk **membuat kendaraan baru on-the-fly** saat membuat booking rental, tanpa harus ke menu Master Kendaraan terlebih dahulu.

---

## 🎯 Business Logic

### Manual Input Mode

Ketika checkbox **"Belum ada kendaraan? Input kendaraan manual"** diaktifkan:

1. **Hidden dropdown kendaraan existing** ✓
2. **Show manual input section** dengan 3 field:
   - **Merk** (text input, required)
   - **User ID** (readonly, auto dari `auth()->user()->name`)
   - **Jenis Kendaraan** (dropdown dari tabel `jenis`, required)

3. **Backend auto-create kendaraan** saat submit dengan data:
   - `user_id`: `auth()->id()`
   - `jenis_id`: dari input manual
   - `merk`: dari input manual
   - `nopol`: auto-generate `TEMP-{timestamp}-{index}`
   - `nama_pemilik`: `auth()->user()->name`
   - `harga_sewa_per_hari`: 0 (default, bisa edit nanti)
   - `harga_sewa_per_bulan`: 0 (default, bisa edit nanti)
   - `status_kendaraan`: 'tersedia'

4. **Kendaraan tersimpan di stok** (tabel `kendaraan`) dan bisa dilengkapi nanti di menu Master Kendaraan

---

## 🗂️ Database Schema

### Tabel: `kendaraan`

```sql
user_id              INTEGER       NOT NULL
jenis_id             INTEGER       NOT NULL (FK to jenis)
nopol                VARCHAR(50)   NOT NULL
nama_pemilik         VARCHAR(255)  NOT NULL
merk                 VARCHAR(255)  NOT NULL
harga_sewa_per_hari  INTEGER       DEFAULT 0
harga_sewa_per_bulan INTEGER       DEFAULT 0
status_kendaraan     VARCHAR(50)   DEFAULT 'tersedia'
```

**Required Fields (3 inputs manual):**
- `merk` → dari input text manual
- `user_id` → auto dari `auth()->id()`
- `jenis_id` → dari dropdown manual

**Auto-Generated Fields:**
- `nopol` → `TEMP-{timestamp}-{index}`
- `nama_pemilik` → `auth()->user()->name`
- `harga_sewa_per_hari` → 0
- `harga_sewa_per_bulan` → 0
- `status_kendaraan` → 'tersedia'

---

## 📂 Files Modified

### 1. **Frontend: Form Template**
**File:** `resources/views/admin/rental/_form_multi_vehicle.blade.php`

**Changes:**
- ✅ Tambah checkbox toggle `checkbox-manual-kendaraan`
- ✅ Tambah section manual input (Merk, User ID readonly, Jenis dropdown)
- ✅ Hidden flag `is_manual_kendaraan[]` untuk backend detection
- ✅ JavaScript function `toggleManualKendaraanInput(checkbox)` untuk toggle visibility + validation

**Key Fields:**
```html
<!-- Checkbox Toggle -->
<input type="checkbox" class="checkbox-manual-kendaraan" onchange="toggleManualKendaraanInput(this)">

<!-- Manual Input Section (hidden by default) -->
<input type="hidden" name="is_manual_kendaraan[]" class="is-manual-flag" value="0">
<input type="text" name="manual_merk[]" class="manual-merk-input">
<select name="manual_jenis_id[]" class="manual-jenis-input">
    @foreach(\App\Models\Jenis::all() as $jenis)
        <option value="{{ $jenis->id }}">{{ $jenis->jenis_kendaraan }}</option>
    @endforeach
</select>

<!-- Existing Kendaraan Section (hidden saat manual mode) -->
<select name="kendaraan_id[]" class="kendaraan-select">
    <!-- Options dari $kendaraans -->
</select>
```

---

### 2. **Backend: RentalController@store**
**File:** `app/Http/Controllers/Admin/RentalController.php`

**Changes:**

#### Validation Rules (Added)
```php
// Manual Kendaraan Input
'is_manual_kendaraan'   => 'nullable|array',
'is_manual_kendaraan.*' => 'nullable|in:0,1',
'manual_merk'           => 'nullable|array',
'manual_merk.*'         => 'required_if:is_manual_kendaraan.*,1|string|max:255',
'manual_jenis_id'       => 'nullable|array',
'manual_jenis_id.*'     => 'required_if:is_manual_kendaraan.*,1|exists:jenis,id',

// kendaraan_id TIDAK WAJIB jika manual mode
'kendaraan_id.*'      => 'nullable|distinct', // Removed 'required'
```

#### Logic Flow (PASS 1 Loop)
```php
foreach ($request->kendaraan_id as $index => $kendaraanId) {
    // 1. Detect manual mode
    $isManualMode = isset($request->is_manual_kendaraan[$index]) 
                    && $request->is_manual_kendaraan[$index] == '1';
    
    // 2. If manual mode, create new kendaraan
    if ($isManualMode) {
        $kendaraan = Kendaraan::create([
            'user_id' => auth()->id() ?? 1,
            'jenis_id' => $request->manual_jenis_id[$index],
            'merk' => $request->manual_merk[$index],
            'nopol' => 'TEMP-' . time() . '-' . $index,
            'nama_pemilik' => auth()->user()->name ?? 'System',
            'harga_sewa_per_hari' => 0,
            'harga_sewa_per_bulan' => 0,
            'status_kendaraan' => 'tersedia',
        ]);
        
        $kendaraanId = $kendaraan->id; // Use new ID
    } else {
        $kendaraan = Kendaraan::findOrFail($kendaraanId);
    }
    
    // 3. Continue normal rental creation flow
    // ...
}
```

---

## 🔄 User Flow

### Scenario: User belum punya kendaraan di stok

1. **Buka form tambah rental** → Klik tombol "+ Tambah Kendaraan"
2. **Aktifkan checkbox** "Belum ada kendaraan? Input kendaraan manual"
3. **Isi 3 field manual:**
   - Merk: "Avanza Veloz"
   - User ID: (auto readonly, tampil nama user login)
   - Jenis: Pilih dari dropdown "Mini Bus"
4. **Isi data rental lainnya** (tanggal, durasi, dll)
5. **Klik "Simpan Booking"**
6. **Backend creates:**
   - ✅ Kendaraan baru di tabel `kendaraan` (ID auto-increment)
   - ✅ Rental record dengan `kendaraan_id` = ID baru
   - ✅ Booking record
7. **Success message:** "Berhasil membuat booking + kendaraan baru"
8. **User dapat melengkapi data kendaraan** nanti di menu Master Kendaraan

---

## ✅ Benefits

1. **Faster booking creation** - Tidak perlu bolak-balik ke menu Master Kendaraan
2. **Data minimal valid** - Backend auto-generate field wajib
3. **Flexible** - User bisa lengkapi data kendaraan kapan saja nanti
4. **Audit trail** - `user_id` tercatat siapa yang create kendaraan

---

## 🚨 Important Notes

### Auto-Fill Logic
- **nopol:** Format `TEMP-{timestamp}-{index}` (temporary, harus diganti nanti)
- **nama_pemilik:** Auto dari `auth()->user()->name`
- **harga_sewa:** Default 0 (admin bisa edit nanti)

### Validation
- **Manual mode:** `manual_merk` dan `manual_jenis_id` WAJIB
- **Existing mode:** `kendaraan_id` WAJIB

### Toggle Behavior
```javascript
// When checkbox checked → manual mode
- Show: manual input section
- Hide: existing kendaraan dropdown
- Enable: manual inputs + set required
- Disable: existing select + remove required
- Set flag: is_manual_kendaraan[index] = 1

// When checkbox unchecked → existing mode
- Hide: manual input section
- Show: existing kendaraan dropdown
- Disable: manual inputs + remove required
- Enable: existing select + set required
- Set flag: is_manual_kendaraan[index] = 0
```

---

## 📊 Testing Checklist

- [x] Frontend: Checkbox toggle works
- [x] Frontend: Manual inputs show/hide correctly
- [x] Frontend: Validation works (required fields)
- [x] Backend: Create kendaraan baru success
- [x] Backend: Get new `kendaraan_id` and continue rental creation
- [x] Database: New kendaraan saved with correct data
- [x] UI: Kendaraan muncul di stok setelah create
- [x] Edge case: Multiple manual kendaraan in same booking

---

## 🎨 UI/UX Details

### Manual Input Section Design
- Background: `gradient-to-r from-green-50 to-emerald-50`
- Border: `border-2 border-green-300`
- Icon: `fa-car` (green)
- Note text: Informasi bahwa kendaraan akan auto-save ke stok

### Checkbox Label
- Icon: `fa-plus-circle` (amber)
- Text: "Belum ada kendaraan? Input kendaraan manual"
- Background: `bg-amber-50 border-amber-200`

---

## 🔗 Related Files

1. `resources/views/admin/rental/_form_multi_vehicle.blade.php` - Form template
2. `app/Http/Controllers/Admin/RentalController.php` - Backend logic
3. `database/migrations/2026_05_09_070800_create_kendaraans_table.php` - Schema reference
4. `app/Models/Kendaraan.php` - Model (fillable, relations)
5. `app/Models/Jenis.php` - Jenis model for dropdown

---

**Status:** ✅ Implemented & Ready  
**Last Updated:** 2026-12-12
