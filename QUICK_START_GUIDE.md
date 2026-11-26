# 🚀 Quick Start Guide - Fitur Booking Rental Lengkap

## Langkah Cepat (5 Menit Setup)

### 1️⃣ Jalankan Migration
```bash
cd C:\xampp\htdocs\apyrent2
php artisan migrate
```

**Output yang diharapkan**:
```
Migrating: 2026_11_10_000001_create_sopirs_table
Migrated:  2026_11_10_000001_create_sopirs_table
Migrating: 2026_11_10_000002_add_sopir_fields_to_rentals_table
Migrated:  2026_11_10_000002_add_sopir_fields_to_rentals_table
Migrating: 2026_11_10_000003_create_pembayaran_sopirs_table
Migrated:  2026_11_10_000003_create_pembayaran_sopirs_table
Migrating: 2026_11_10_000004_create_batas_zonas_table
Migrated:  2026_11_10_000004_create_batas_zonas_table
```

### 2️⃣ Buat Folder Upload
```cmd
cd public
mkdir uploads
cd uploads
mkdir sopir rental pembayaran_sopir batas_zona
cd ..\..
```

Atau satu baris:
```cmd
mkdir public\uploads\sopir public\uploads\rental public\uploads\pembayaran_sopir public\uploads\batas_zona
```

### 3️⃣ Clear Cache
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 4️⃣ Start Server (jika belum running)
```bash
php artisan serve
```

Atau gunakan XAMPP (Apache sudah jalan).

---

## ✅ Test 1: Tambah Sopir Baru (2 menit)

1. Login ke aplikasi
2. Klik menu **"Data Sopir"** (atau akses `/admin/sopir`)
3. Klik tombol **"Tambah Sopir"**
4. Isi form:
   - Nama: **Budi Santoso**
   - No. Telepon: **081234567890**
   - Alamat: **Jl. Sudirman No. 123, Jakarta**
   - Nama Bank: **BCA**
   - No. Rekening: **1234567890**
   - Upload KTP & SIM (pilih 2 file gambar)
5. Klik **"Simpan Data"**
6. ✅ Berhasil! Sopir baru muncul di list dengan status **Free**

---

## ✅ Test 2: Buat Rental Dengan Sopir (5 menit)

1. Klik menu **"Rental"**
2. Klik tombol **"Tambah Rental"** (modal muncul)
3. **Isi Data Pelanggan**:
   - Nama: **PT Test Company**
   - Kontak: **08123456789**
   - Email: **test@company.com**
   - Jenis: **Perusahaan**
   - Alamat: **Jakarta**

4. **Klik "Tambah Kendaraan"**:
   - Pilih Kendaraan: **Pilih dari dropdown**
   - Tanggal Mulai: **Hari ini**
   - Tipe Rental: **Per Bulan**
   - Durasi: **3** bulan

5. **Pilih Status Kunci**: ✅ **Dengan Sopir**

6. **Section Sopir Muncul**:
   - Ketik nama sopir di search box: **"Budi"**
   - Pilih **Budi Santoso** dari list
   - No. Telepon auto-fill
   - Input biaya:
     - Bensin: **500000**
     - Tol: **200000**
     - Parkir: **100000**
     - Uang Makan: **200000**
   - Tujuan: **Dalam Kota**

7. **Upload Lampiran** (opsional):
   - Pilih 1-2 file (KTP customer, kontrak, dll)

8. Klik **"Simpan Booking"**

9. ✅ Berhasil! Rental baru terbuat dengan:
   - Status: **Booking**
   - Total biaya include biaya sopir
   - Sopir status berubah **Aktif**

---

## ✅ Test 3: Bayar Sopir (3 menit)

1. Dari list rental, klik **"Detail"** pada rental yang baru dibuat
2. Scroll ke **Section Data Sopir**
3. Status Pembayaran Sopir: **Belum Lunas** (badge kuning)
4. Klik tombol **"Bayar Sopir"**
5. Modal muncul dengan data sopir auto-fill
6. Isi form:
   - Jumlah Bayar: **1000000**
   - Tanggal: **Hari ini**
   - Upload Bukti Transfer: **Pilih gambar/PDF**
7. Klik **"Bayar"**
8. ✅ Berhasil! Status berubah **Lunas** (badge hijau)

---

## ✅ Test 4: Filter Sopir (1 menit)

1. Kembali ke menu **"Data Sopir"**
2. Filter:
   - Status Kerja: **Aktif**
   - Status Bayar: **Belum**
3. Klik **"Filter"**
4. ✅ Menampilkan sopir yang sedang bekerja tapi belum dibayar

---

## ✅ Test 5: Rental Lepas Kunci (2 menit)

1. Buat rental baru lagi
2. Isi data pelanggan
3. Tambah kendaraan
4. Pilih Status Kunci: ✅ **Lepas Kunci**
5. **Section Sopir TIDAK muncul** ✅
6. Upload lampiran (opsional)
7. Submit
8. ✅ Rental tersimpan tanpa sopir (sopir_id = NULL)

---

## 📱 Menu Navigasi

Fitur baru bisa diakses dari:

1. **Sidebar Menu**:
   ```
   📊 Dashboard
   🚗 Kendaraan
   👥 Pelanggan
   📝 Rental          ← Updated (form baru)
   👔 Data Sopir      ← NEW! (akses CRUD sopir)
   💰 Pembayaran
   ```

2. **Direct URL**:
   - Sopir: `http://localhost:8000/admin/sopir`
   - Rental: `http://localhost:8000/admin/rental`
   - Pembayaran Sopir: `http://localhost:8000/pembayaran-sopir`

---

## 🎯 Cek Database

### Via phpMyAdmin:

1. Buka `http://localhost/phpmyadmin`
2. Pilih database `apyrent2`
3. Cek tabel baru:
   - ✅ `sopirs` - Data sopir
   - ✅ `pembayaran_sopirs` - Pembayaran ke sopir
   - ✅ `batas_zonas` - Zona rental
   - ✅ `rentals` - Kolom baru: status_kunci, sopir_id, biaya_bensin, dll

### Via Artisan Tinker:
```bash
php artisan tinker
```

Coba query:
```php
// Lihat semua sopir
App\Models\Sopir::all();

// Sopir yang aktif
App\Models\Sopir::where('status_kerja', 'aktif')->get();

// Rental dengan sopir
App\Models\Rental::with('sopir')->where('status_kunci', 'dengan_sopir')->get();

// Pembayaran sopir
App\Models\PembayaranSopir::with('sopir', 'rental')->get();
```

---

## 🔍 Troubleshooting Cepat

### ❌ Error: "Class Sopir not found"
```bash
composer dump-autoload
```

### ❌ Error: "Route not defined"
```bash
php artisan route:clear
php artisan config:clear
```

### ❌ Error: "Migration already run"
Cek file migration, mungkin sudah pernah dijalankan. Skip saja.

### ❌ Error: "Cannot write to uploads folder"
```bash
chmod -R 775 public/uploads
```
Atau di Windows, pastikan folder `public/uploads` bisa ditulis (not read-only).

### ❌ Error: "SQLSTATE[42S02]: Base table not found"
Migration belum jalan. Jalankan:
```bash
php artisan migrate
```

### ❌ Autosuggest sopir tidak muncul
1. Cek route `/admin/sopir/search` ada di `routes/web.php`
2. Buka browser console (F12) cek error JavaScript
3. Test manual: buka `http://localhost:8000/admin/sopir/search?q=budi`

### ❌ File upload tidak tersimpan
1. Pastikan folder ada: `public/uploads/sopir`, `public/uploads/rental`, dll
2. Cek permission folder (writable)
3. Cek size file max di `php.ini`: `upload_max_filesize = 10M`

---

## 📚 Dokumentasi Lengkap

- **Full Documentation**: `FITUR_BOOKING_RENTAL_LENGKAP.md`
- **Implementation Summary**: `SUMMARY_IMPLEMENTASI.md`
- **This Quick Start**: `QUICK_START_GUIDE.md`

---

## ✨ What's Next?

Setelah testing berhasil, Anda bisa:

1. **Customize UI**: Sesuaikan tampilan sesuai brand
2. **Add Validations**: Tambah validasi custom
3. **Reports**: Buat laporan pembayaran sopir
4. **Notifications**: Kirim notif ke sopir saat dapat order
5. **GPS Integration**: Integrasi tracking sopir real-time

---

## 📞 Butuh Bantuan?

- Check `FITUR_BOOKING_RENTAL_LENGKAP.md` → Section "Troubleshooting"
- Check Laravel logs: `storage/logs/laravel.log`
- Check browser console (F12) untuk error JavaScript

---

**Setup Time**: ~5 minutes  
**Testing Time**: ~15 minutes  
**Total Time**: 20 minutes to full working system! 🚀

**Happy Coding! 🎉**
