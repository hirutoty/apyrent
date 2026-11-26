# 📋 GUIDE: Update show.blade.php untuk Status Pembookingan

File: `resources/views/admin/rental/show.blade.php`

---

## ✅ Task #6: Badge Status Pembookingan di Section Header

**Lokasi:** Section "DATA BIAYA SOPIR" header (sekitar line 438)

**CARI kode ini:**
```blade
<div class="section-header">
    <div class="flex items-center gap-3">
        <div class="section-icon bg-teal-100 text-teal-600">
            <i class="fa fa-user-tie"></i>
        </div>
        <div>
            <h2 class="font-bold text-gray-800 text-sm">Data Biaya Sopir</h2>
            <p class="text-xs text-gray-400">Bensin, Tol, Parkir, Uang Makan & Alamat</p>
        </div>
    </div>
    <span class="text-xs font-medium px-2 py-1 rounded-full 
        {{ $rental->status_sopir === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
        <i class="fa {{ $rental->status_sopir === 'lunas' ? 'fa-check-circle' : 'fa-clock' }}"></i> 
        {{ ucfirst($rental->status_sopir ?? 'belum') }}
    </span>
</div>
```

**GANTI dengan:**
```blade
<div class="section-header">
    <div class="flex items-center gap-3">
        <div class="section-icon bg-teal-100 text-teal-600">
            <i class="fa fa-user-tie"></i>
        </div>
        <div>
            <h2 class="font-bold text-gray-800 text-sm">Data Biaya Sopir</h2>
            <p class="text-xs text-gray-400">Bensin, Tol, Parkir, Uang Makan & Alamat</p>
        </div>
    </div>
    
    <div class="flex items-center gap-2">
        <!-- Badge Status Sopir -->
        <span class="text-xs font-medium px-2 py-1 rounded-full 
            {{ $rental->status_sopir === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
            <i class="fa {{ $rental->status_sopir === 'lunas' ? 'fa-check-circle' : 'fa-clock' }}"></i> 
            {{ ucfirst($rental->status_sopir ?? 'belum') }}
        </span>
        
        <!-- Badge Status Pembookingan (NEW) -->
        @if($rental->status_pembookingan)
            <span class="text-xs font-medium px-2 py-1 rounded-full 
                {{ $rental->status_pembookingan === 'include' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                <i class="fa fa-clipboard-check"></i> 
                {{ ucfirst($rental->status_pembookingan) }}
            </span>
        @endif
    </div>
</div>
```

---

## ✅ Task #7: Status Pembookingan READ-ONLY di Form Edit

**Lokasi:** Di dalam form update biaya sopir, setelah "Info Sopir" section (sekitar line 487)

**CARI kode ini:**
```blade
@if($rental->sopir)
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-100 px-6 py-4">
        <p class="text-xs font-bold text-gray-700 mb-3 flex items-center gap-2">
            <i class="fa fa-user-circle text-blue-500"></i> 
            Informasi Sopir
        </p>
        <!-- data sopir readonly -->
    </div>
@endif
```

**TAMBAHKAN setelah closing `@endif` di atas:**
```blade
{{-- Status Pembookingan READ-ONLY (TIDAK BISA DIUBAH) --}}
@if($rental->status_pembookingan)
    <div class="bg-blue-50 border-t border-blue-100 px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fa fa-lock text-blue-600 text-lg"></i>
            </div>
            <div class="flex-1">
                <p class="text-xs font-bold text-blue-700 mb-1">
                    <i class="fa fa-clipboard-check"></i> Status Pembookingan (Tersimpan)
                </p>
                <p class="text-sm font-bold text-gray-800">
                    {{ ucfirst($rental->status_pembookingan) }}
                    @if($rental->status_pembookingan === 'include')
                        <span class="text-xs text-green-600 ml-2">(✓ Biaya sopir masuk ke total)</span>
                    @else
                        <span class="text-xs text-amber-600 ml-2">(! Hanya laporan, zona tetap masuk total)</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
@endif
```

---

## ✅ Task #8: Conditional Display Total Biaya Sopir (Include vs Exclude)

**Lokasi:** Section "Total Biaya Sopir" di MODE READ-ONLY (sekitar line 620)

**CARI kode ini:**
```blade
{{-- Total Biaya Sopir (Read-Only) --}}
<div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-xl px-5 py-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fa fa-lock text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-green-600 font-semibold mb-0.5 flex items-center gap-2">
                    <i class="fa fa-check-circle"></i> Total Biaya Sopir (Tersimpan)
                </p>
                <p class="text-xs text-gray-500">Harga Zona + Bensin + Tol + Parkir + Uang Makan</p>
            </div>
        </div>
        <p class="text-3xl font-black text-green-700">Rp {{ number_format($rental->total_biaya_sopir ?? 0, 0, ',', '.') }}</p>
    </div>
</div>
```

**GANTI dengan:**
```blade
{{-- Total Biaya Sopir (Read-Only) - CONDITIONAL BASED ON STATUS PEMBOOKINGAN --}}
@if($rental->status_pembookingan === 'exclude')
    {{-- EXCLUDE Mode: Split display - Laporan vs Yang Masuk Total --}}
    <div class="space-y-3">
        <!-- Total Biaya Sopir (Untuk Laporan Saja) -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4">
            <p class="text-xs text-amber-600 font-semibold mb-2 flex items-center gap-2">
                <i class="fa fa-file-alt"></i> Total Biaya Sopir (Laporan Saja)
            </p>
            <p class="text-xs text-gray-500 mb-2">Harga Zona + Bensin + Tol + Parkir + Makan</p>
            <p class="text-2xl font-black text-amber-700">
                Rp {{ number_format(($rental->harga_zona ?? 0) + ($rental->biaya_bensin ?? 0) + ($rental->biaya_toll ?? 0) + ($rental->biaya_parkir ?? 0) + ($rental->uang_makan ?? 0), 0, ',', '.') }}
            </p>
        </div>
        
        <!-- Yang Masuk ke Total Biaya Rental -->
        <div class="bg-green-50 border-2 border-green-300 rounded-xl px-5 py-4">
            <p class="text-xs text-green-600 font-semibold mb-2 flex items-center gap-2">
                <i class="fa fa-check-circle"></i> Yang Masuk ke Total Biaya Rental
            </p>
            <p class="text-xs text-gray-500 mb-2">Hanya Zona + Harga Zona</p>
            <p class="text-3xl font-black text-green-700">
                Rp {{ number_format($rental->harga_zona ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>
@else
    {{-- INCLUDE Mode (default) - Semua masuk ke total --}}
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-xl px-5 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fa fa-lock text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-green-600 font-semibold mb-0.5 flex items-center gap-2">
                        <i class="fa fa-check-circle"></i> Total Biaya Sopir (Tersimpan)
                    </p>
                    <p class="text-xs text-gray-500">Harga Zona + Bensin + Tol + Parkir + Uang Makan</p>
                </div>
            </div>
            <p class="text-3xl font-black text-green-700">
                Rp {{ number_format($rental->total_biaya_sopir ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>
@endif
```

---

## ✅ Task #9: Ringkasan Biaya Kolom Kanan (Biaya Sopir Conditional)

**Lokasi:** Section "RINGKASAN BIAYA" kolom kanan (sekitar line 825)

**CARI kode ini:**
```blade
<div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
    <span class="text-sm text-gray-500">Biaya Driver</span>
    <span class="text-sm font-semibold {{ ($rental->total_biaya_sopir ?? 0) > 0 ? 'text-orange-600' : 'text-gray-800' }}">
        Rp {{ number_format($rental->total_biaya_sopir ?? 0, 0, ',', '.') }}
    </span>
</div>
```

**GANTI dengan:**
```blade
@php
    // Hitung biaya sopir yang masuk ke total biaya
    if ($rental->status_pembookingan === 'exclude') {
        // EXCLUDE: Hanya zona + harga zona
        $biayaSopirMasukTotal = $rental->harga_zona ?? 0;
    } else {
        // INCLUDE (atau null/default): Semua biaya sopir (termasuk zona)
        $biayaSopirMasukTotal = $rental->total_biaya_sopir ?? 0;
    }
@endphp

<div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
    <span class="text-sm text-gray-500">
        Biaya Sopir
        @if($rental->status_pembookingan === 'exclude')
            <span class="text-xs text-amber-600">(Zona saja)</span>
        @endif
    </span>
    <span class="text-sm font-semibold {{ $biayaSopirMasukTotal > 0 ? 'text-orange-600' : 'text-gray-800' }}">
        Rp {{ number_format($biayaSopirMasukTotal, 0, ',', '.') }}
    </span>
</div>
```

---

## 🎯 SUMMARY

**Files Modified:**
1. ✅ `database/migrations/2026_11_12_000001_add_status_pembookingan_to_rentals_table.php`
2. ✅ `app/Models/Rental.php`
3. ✅ `app/Http/Controllers/Admin/RentalController.php`
4. ✅ `resources/views/admin/rental/_form_multi_vehicle.blade.php`
5. ⏳ `resources/views/admin/rental/show.blade.php` (4 updates manual)

**Next Steps:**
1. Jalankan migration: `php artisan migrate`
2. Test form create dengan include/exclude
3. Test update biaya sopir
4. Validasi perhitungan total biaya

---

## 🚀 MIGRATION COMMAND

```bash
# Di terminal, jalankan:
cd c:\xampp\htdocs\apyrent2
php artisan migrate
```

Jika ada error "command not found", coba:
```bash
cd c:\xampp\htdocs\apyrent2
php artisan migrate --force
```

---

**Status:** Backend ✅ Complete | Frontend Form ✅ Complete | Detail View ⏳ Manual Update Required
