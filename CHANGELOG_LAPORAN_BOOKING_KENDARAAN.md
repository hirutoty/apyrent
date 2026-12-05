# Changelog: Tambah Dropdown Kendaraan di Laporan Booking

## Tanggal: 4 Desember 2026

### Perubahan yang Dilakukan

#### 1. Database Migration
**File**: `database/migrations/2026_12_04_100000_add_kendaraan_id_to_laporan_bookings_table.php`
- Menambahkan kolom `kendaraan_id` (nullable, unsignedInteger) ke tabel `laporan_bookings`
- Menambahkan foreign key constraint ke tabel `kendaraans`
- **Action Required**: Jalankan `php artisan migrate` untuk apply perubahan database

#### 2. Model LaporanBooking
**File**: `app/Models/LaporanBooking.php`
- Menambahkan `kendaraan_id` ke array `$fillable`
- Menambahkan relasi `kendaraan()` untuk relationship ke model `Kendaraan`

#### 3. Controller RentalController
**File**: `app/Http/Controllers/Admin/RentalController.php`
**Method**: `laporanBooking()`
- Menambahkan query untuk mendapatkan semua rentals dalam booking group yang sama (berdasarkan `no_rental`)
- Mengirim variabel `$rentalsInGroup` ke view untuk dropdown kendaraan
- Menambahkan field `kendaraan_id` dan `kendaraan_nama` ke array `$laporanData` untuk JavaScript

#### 4. Controller LaporanBookingController
**File**: `app/Http/Controllers/Admin/LaporanBookingController.php`

**Method `store()`**:
- Menambahkan validasi untuk field `kendaraan_id` (nullable|exists:kendaraans,id)
- Menambahkan `kendaraan_id` saat create LaporanBooking

**Method `update()`**:
- Menambahkan validasi untuk field `kendaraan_id` (nullable|exists:kendaraans,id)
- Menambahkan `kendaraan_id` saat update LaporanBooking

#### 5. View laporan_booking/index.blade.php
**File**: `resources/views/admin/laporan_booking/index.blade.php`

**Modal Create Form**:
- Menambahkan dropdown `<select name="kendaraan_id">` setelah info rental
- Dropdown diisi dengan kendaraan dari `$rentalsInGroup`
- Format option: "Merk - Nopol"

**Tabel Index**:
- Menambahkan kolom "Kendaraan" di header table (setelah Tanggal)
- Menampilkan nama merk dan nopol kendaraan di row data
- Update colspan empty state dari 7 ke 8

**JavaScript - Modal Detail**:
- Menambahkan field kendaraan di detail modal
- Menampilkan nama kendaraan atau "-" jika tidak ada

**JavaScript - Modal Edit**:
- Menambahkan dropdown kendaraan di form edit
- Dropdown options diambil dari `RENTALS_IN_GROUP` (data JavaScript)
- Pre-select kendaraan yang sudah dipilih sebelumnya

**JavaScript - Data**:
- Menambahkan konstanta `RENTALS_IN_GROUP` berisi list kendaraan dari booking group
- Format: `[{ kendaraan_id, kendaraan_nama }]`

### Fitur Baru
1. **Dropdown Kendaraan di Form Tambah Laporan**: User dapat memilih kendaraan spesifik dari booking group yang sama
2. **Kolom Kendaraan di Tabel**: Menampilkan kendaraan yang terkait dengan setiap laporan
3. **Kendaraan di Detail Modal**: Menampilkan info kendaraan saat melihat detail laporan
4. **Kendaraan di Edit Modal**: User dapat mengubah kendaraan saat edit laporan

### Catatan Penting
- Field `kendaraan_id` bersifat **OPTIONAL/NULLABLE** - laporan dapat dibuat tanpa memilih kendaraan
- Dropdown hanya menampilkan kendaraan dari rental dengan `no_rental` yang sama (booking group)
- Jika kendaraan dihapus dari database, `kendaraan_id` akan di-set null (ON DELETE SET NULL)

### Testing Checklist
- [ ] Jalankan migration: `php artisan migrate`
- [ ] Buka halaman laporan booking untuk rental tertentu
- [ ] Test tambah laporan booking dengan pilih kendaraan
- [ ] Test tambah laporan booking tanpa pilih kendaraan
- [ ] Test edit laporan booking dan ubah kendaraan
- [ ] Verifikasi kolom kendaraan muncul di tabel
- [ ] Verifikasi kendaraan tampil di detail modal
- [ ] Test dengan booking yang memiliki multiple kendaraan (multi-vehicle rental)

### Rollback
Jika perlu rollback perubahan:
```bash
php artisan migrate:rollback --step=1
```

Lalu kembalikan perubahan di:
- `app/Models/LaporanBooking.php`
- `app/Http/Controllers/Admin/RentalController.php`
- `app/Http/Controllers/Admin/LaporanBookingController.php`
- `resources/views/admin/laporan_booking/index.blade.php`
