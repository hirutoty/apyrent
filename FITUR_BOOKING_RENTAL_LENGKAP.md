# Dokumentasi Fitur Booking Rental Lengkap

## 📋 Overview
Fitur booking rental telah ditingkatkan dengan penambahan:
1. **Data Sopir** dengan multiple file attachments
2. **Status Kunci** (Lepas Kunci / Dengan Sopir)
3. **Pembayaran Sopir** dengan tracking status
4. **Batas Zona** untuk rental
5. **Lampiran per Item** rental

---

## ✅ Task Completed (11/14)

### Database & Models
- ✅ **Migration**: `create_sopirs_table.php` - Tabel sopir dengan file attachments
- ✅ **Migration**: `add_sopir_fields_to_rentals_table.php` - Kolom baru di rentals
- ✅ **Migration**: `create_pembayaran_sopirs_table.php` - Tabel pembayaran sopir
- ✅ **Migration**: `create_batas_zonas_table.php` - Tabel batas zona
- ✅ **Model**: Sopir, PembayaranSopir, BatasZona dengan relasi lengkap
- ✅ **Model**: Update Rental model dengan relasi baru

### Controllers
- ✅ **SopirController**: Full CRUD + API endpoints untuk autosuggest
- ✅ **PembayaranSopirController**: Store, index, show
- ✅ **BatasZonaController**: Store, destroy
- ✅ **RentalController**: Update store method untuk handle semua fitur baru

### Views
- ✅ **Sopir CRUD Views**: index, create, edit, show dengan filter & search
- ✅ **Form Rental**: Update dengan status kunci, sopir autosuggest, lampiran
- ✅ **JavaScript**: Autosuggest sopir, toggle sections, validation

### Routes
- ✅ **Sopir**: Resource routes + delete attachment + search API
- ✅ **Pembayaran Sopir**: Store, index, show
- ✅ **Batas Zona**: Store, destroy

### Business Logic
- ✅ **Auto Update Status Kerja Sopir**: Aktif saat rental booking/aktif, Free saat selesai
- ✅ **Filter & Search**: Di halaman sopir dengan status_kerja dan status_bayar

---

## 🚀 Cara Menjalankan

### 1. Jalankan Migration
```bash
php artisan migrate
```

Migration yang akan dijalankan:
- `2026_11_10_000001_create_sopirs_table.php`
- `2026_11_10_000002_add_sopir_fields_to_rentals_table.php`
- `2026_11_10_000003_create_pembayaran_sopirs_table.php`
- `2026_11_10_000004_create_batas_zonas_table.php`

### 2. Clear Cache (Opsional)
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 3. Buat Folder Upload
```bash
mkdir public/uploads/sopir
mkdir public/uploads/rental
mkdir public/uploads/pembayaran_sopir
mkdir public/uploads/batas_zona
```

Atau di Windows CMD:
```cmd
mkdir public\uploads\sopir
mkdir public\uploads\rental
mkdir public\uploads\pembayaran_sopir
mkdir public\uploads\batas_zona
```

---

## 📱 Fitur-Fitur Baru

### 1. Manajemen Sopir (`/admin/sopir`)
**Akses**: Sidebar Menu → Data Sopir

**Fitur**:
- ✅ List sopir dengan pagination
- ✅ Filter berdasarkan status_kerja (Aktif/Free)
- ✅ Filter berdasarkan status_bayar (Lunas/Belum)
- ✅ Search by nama, no telepon, alamat
- ✅ Tambah sopir baru dengan multiple attachments
- ✅ Edit sopir + hapus attachment individual
- ✅ Detail sopir dengan riwayat rental dan pembayaran
- ✅ Auto badge status (Aktif/Free, Lunas/Belum)

**Field Sopir**:
- Nama (required)
- Alamat
- No. Telepon
- Nama Bank
- No. Rekening
- File Attachments (Multiple: KTP, SIM, dll)
- Status Kerja (Auto: aktif/free)

### 2. Form Tambah Rental (Updated)
**Akses**: Menu Rental → Tambah Rental

**Fitur Baru**:
- ✅ **Status Kunci** (Radio button):
  - Lepas Kunci: Tanpa sopir
  - Dengan Sopir: Memunculkan section sopir

- ✅ **Section Sopir** (muncul jika "Dengan Sopir"):
  - Autosuggest pilih sopir (typing search)
  - Display otomatis: No. Telepon sopir
  - Input biaya: Bensin, Tol, Parkir, Uang Makan
  - Tujuan: Dalam Kota / Luar Kota
  - Alamat Pengantaran & Penjemputan

- ✅ **Lampiran per Item**:
  - Upload multiple files per rental item
  - Format: JPG, PNG, PDF, DOC, DOCX
  - Max: 5MB per file

**Perhitungan Biaya**:
- Total = Biaya Sewa + Biaya Sopir (Bensin+Tol+Parkir+Makan)
- Auto calculate dan tampil di Grand Total

### 3. Detail Rental (Task #9 - Belum Selesai)
**Yang Perlu Ditampilkan**:
- ✅ Status Kunci badge
- ✅ Data Sopir (conditional: hanya jika dengan_sopir)
  - Nama, No. Telepon, Bank, Rekening
  - Biaya: Bensin, Tol, Parkir, Makan
  - Status Pembayaran Sopir (Lunas/Belum)
  - Button "Bayar Sopir" jika belum lunas
- ✅ Lampiran/Attachment (tampil semua file dengan preview)
- ✅ Batas Zona (list dengan gambar bukti)
- ✅ Button Tambah Batas Zona

### 4. Modal Pembayaran Sopir (Task #10 - Belum Selesai)
**Trigger**: Button "Bayar Sopir" di detail rental

**Form Fields**:
- Pilih Sopir (Autosuggest)
- Nama Sopir (auto-fill)
- Alamat (auto-fill)
- Nama Bank (auto-fill)
- No. Rekening (auto-fill)
- Jumlah Bayar (input)
- Tanggal Pembayaran (date picker)
- Bukti Transfer (upload file)

**Action**:
- POST ke `/rental/{rentalId}/sopir/pembayaran`
- Update `status_sopir` rental menjadi 'lunas'
- Create record di `pembayaran_sopirs`

---

## 🔄 Flow Kerja

### Flow 1: Rental Dengan Sopir
```
1. User buat rental baru
2. Pilih "Dengan Sopir"
3. Search & pilih sopir dari database
4. Input biaya sopir (bensin, tol, parkir, makan)
5. Upload lampiran (optional)
6. Submit → Rental status: booking
7. Sopir status_kerja: aktif (auto)
8. Rental status_sopir: belum
9. Admin klik "Bayar Sopir" di detail
10. Input jumlah bayar & upload bukti
11. Submit → status_sopir: lunas
```

### Flow 2: Rental Lepas Kunci
```
1. User buat rental baru
2. Pilih "Lepas Kunci"
3. Section sopir tidak muncul
4. Upload lampiran (optional)
5. Submit → Rental status: booking
6. No sopir involved
```

### Flow 3: Status Kerja Sopir (Auto)
```
- Sopir assigned ke rental (status: booking/aktif) → status_kerja: aktif
- Rental selesai/batal → status_kerja: free (auto update)
- Check via: $sopir->updateStatusKerja()
```

---

## 📊 Database Schema

### Table: `sopirs`
```sql
- id (PK)
- nama (VARCHAR)
- alamat (TEXT)
- no_telepon (VARCHAR)
- nama_bank (VARCHAR)
- no_rekening (VARCHAR)
- status_kerja (ENUM: aktif, free)
- file_attachments (TEXT/JSON)
- timestamps
```

### Table: `rentals` (Kolom Baru)
```sql
- status_kunci (ENUM: lepas_kunci, dengan_sopir)
- sopir_id (FK → sopirs.id, nullable)
- status_sopir (ENUM: lunas, belum)
- biaya_bensin (BIGINT)
- biaya_toll (BIGINT)
- biaya_parkir (BIGINT)
- uang_makan (BIGINT)
- lampiran (TEXT/JSON)
```

### Table: `pembayaran_sopirs`
```sql
- id (PK)
- sopir_id (FK)
- rental_id (FK)
- nama_sopir (VARCHAR)
- alamat (TEXT)
- nama_bank (VARCHAR)
- no_rekening (VARCHAR)
- jumlah_bayar (BIGINT)
- bukti_transfer (VARCHAR)
- status (ENUM: pending, terkirim, diterima)
- tanggal_pembayaran (DATE)
- timestamps
```

### Table: `batas_zonas`
```sql
- id (PK)
- rental_id (FK)
- batas_zona (VARCHAR)
- harga (BIGINT)
- bukti (VARCHAR - path gambar)
- timestamps
```

---

## 🎯 API Endpoints

### Sopir
```
GET    /admin/sopir                    - Index (list)
GET    /admin/sopir/create             - Form create
POST   /admin/sopir                    - Store
GET    /admin/sopir/{id}               - Show detail
GET    /admin/sopir/{id}/edit          - Form edit
PUT    /admin/sopir/{id}               - Update
DELETE /admin/sopir/{id}               - Delete
DELETE /admin/sopir/{id}/delete-attachment - Delete file attachment

# API for autosuggest
GET    /admin/sopir/search?q={query}  - Search sopir
GET    /admin/sopir/{id}/data         - Get sopir data JSON
```

### Pembayaran Sopir
```
POST   /rental/{rentalId}/sopir/pembayaran  - Store pembayaran
GET    /pembayaran-sopir                     - Index (list)
GET    /pembayaran-sopir/{id}                - Show detail
```

### Batas Zona
```
POST   /rental/{rentalId}/batas-zona  - Store batas zona
DELETE /batas-zona/{id}                - Delete batas zona
```

---

## 🧪 Testing Checklist (Task #14)

### Test 1: CRUD Sopir
- [ ] Buat sopir baru dengan upload KTP & SIM
- [ ] Edit sopir dan tambah file baru
- [ ] Hapus salah satu attachment
- [ ] Filter sopir berdasarkan status_kerja
- [ ] Search sopir by nama
- [ ] View detail sopir
- [ ] Delete sopir

### Test 2: Rental Dengan Sopir
- [ ] Buat rental baru
- [ ] Pilih "Dengan Sopir"
- [ ] Search dan pilih sopir
- [ ] Input biaya sopir (bensin, tol, parkir, makan)
- [ ] Upload 2-3 lampiran
- [ ] Submit dan cek database
- [ ] Cek status_kerja sopir berubah jadi 'aktif'
- [ ] Cek total_biaya sudah include biaya sopir

### Test 3: Rental Lepas Kunci
- [ ] Buat rental baru
- [ ] Pilih "Lepas Kunci"
- [ ] Pastikan section sopir tidak muncul
- [ ] Upload lampiran
- [ ] Submit dan cek database
- [ ] Cek sopir_id = NULL

### Test 4: Pembayaran Sopir
- [ ] Buka detail rental dengan sopir
- [ ] Status sopir harus "Belum"
- [ ] Klik button "Bayar Sopir"
- [ ] Modal muncul dengan data sopir auto-fill
- [ ] Input jumlah bayar & upload bukti
- [ ] Submit
- [ ] Cek status_sopir berubah jadi 'lunas'
- [ ] Cek record di table pembayaran_sopirs

### Test 5: Batas Zona
- [ ] Buka detail rental
- [ ] Tambah batas zona dengan upload gambar
- [ ] Submit dan cek tampil di list
- [ ] Delete batas zona
- [ ] Cek file gambar terhapus dari server

### Test 6: Auto Status Kerja Sopir
- [ ] Sopir di rental aktif → status_kerja: aktif
- [ ] Ubah rental jadi selesai
- [ ] Cek sopir status_kerja jadi 'free'

### Test 7: Filter & Search
- [ ] Filter sopir by status_kerja = aktif
- [ ] Filter sopir by status_bayar = belum
- [ ] Search sopir by nama
- [ ] Kombinasi filter + search

---

## ⚠️ Task yang Belum Selesai

### Task #9: Update Rental Show.blade.php
**Yang Perlu Ditambahkan**:
1. Section Data Sopir (conditional display)
2. Display lampiran dengan preview/download
3. List Batas Zona dengan gambar
4. Button "Bayar Sopir" (jika status_sopir = belum)
5. Button "Tambah Batas Zona"

**File**: `resources/views/admin/rental/show.blade.php`

### Task #10: Modal Pembayaran Sopir
**Yang Perlu Dibuat**:
1. Modal form dengan autosuggest sopir
2. Auto-fill data sopir (nama, bank, rekening)
3. Upload bukti transfer
4. AJAX submit ke endpoint

**Bisa ditambahkan di**: `resources/views/admin/rental/show.blade.php` atau file partial terpisah

---

## 📝 Notes

1. **Backward Compatibility**: Field `nama_driver`, `kontak_driver`, `biaya_driver` masih ada untuk kompatibilitas dengan data lama.

2. **File Upload Locations**:
   - Sopir attachments: `public/uploads/sopir/`
   - Rental lampiran: `public/uploads/rental/`
   - Pembayaran sopir bukti: `public/uploads/pembayaran_sopir/`
   - Batas zona bukti: `public/uploads/batas_zona/`

3. **Security**: Pastikan folder `public/uploads/` di-ignore di `.gitignore` jika berisi data sensitif.

4. **Performance**: 
   - Sopir search di-limit 10 results
   - Pagination 15 items per page
   - Eager loading relasi untuk prevent N+1 query

5. **Validation**:
   - File max 5MB per file
   - Format file: JPG, PNG, PDF, DOC, DOCX
   - Sopir required jika status_kunci = dengan_sopir

---

## 🎨 UI/UX Enhancements

1. **Badge Colors**:
   - Status Aktif: Green
   - Status Free: Gray
   - Status Lunas: Green
   - Status Belum: Orange/Yellow

2. **Icons** (Font Awesome):
   - Sopir: `fa-user-tie`
   - Status Aktif: `fa-check-circle`
   - Status Free: `fa-clock`
   - Pembayaran: `fa-money-bill`
   - Lampiran: `fa-paperclip`

3. **Conditional Display**:
   - Section sopir hanya muncul jika "Dengan Sopir"
   - Button "Bayar Sopir" hanya muncul jika status_sopir = belum
   - Data sopir di detail hanya tampil jika status_kunci = dengan_sopir

---

## 🔧 Troubleshooting

### Error: Class 'Sopir' not found
```bash
composer dump-autoload
```

### Error: Route not found
```bash
php artisan route:clear
php artisan route:cache
```

### Error: Migration already exists
Cek file migration di `database/migrations/` dan hapus duplikat jika ada.

### File upload tidak bisa save
Pastikan folder uploads ada dan writable:
```bash
chmod -R 775 public/uploads
```

---

## ✨ Future Enhancements

1. **GPS Tracking Sopir**: Integrasi dengan GPS real-time
2. **Rating Sopir**: Customer bisa rate sopir setelah rental selesai
3. **Notifikasi**: Email/SMS notif ke sopir saat dapat order
4. **Laporan**: Report pembayaran sopir per periode
5. **Export Excel**: Data sopir dan pembayaran

---

**Created**: 2026-11-10  
**Version**: 1.0  
**Status**: 11/14 Tasks Completed ✅
