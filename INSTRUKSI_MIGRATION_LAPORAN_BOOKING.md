# Instruksi: Jalankan Migration untuk Kolom Kendaraan di Laporan Booking

## ⚠️ PENTING - LANGKAH WAJIB

Anda harus menjalankan command berikut untuk menambahkan kolom `kendaraan_id` ke database:

```bash
php artisan migrate
```

## Jika Ada Error "Table already exists" atau Sudah Pernah Migrate

Jika Anda sudah sempat jalankan migration sebelumnya dengan nama tabel yang salah (`kendaraans`), lakukan rollback dulu:

```bash
php artisan migrate:rollback --step=1
```

Lalu jalankan lagi:

```bash
php artisan migrate
```

## Verifikasi

Setelah migration berhasil, cek di database Anda:

**Tabel**: `laporan_bookings`
**Kolom Baru**: `kendaraan_id` (nullable, integer, foreign key ke `kendaraan.id`)

## Yang Sudah Diperbaiki

✅ Validasi controller: `exists:kendaraan,id` (bukan `kendaraans`)
✅ Migration: foreign key ke tabel `kendaraan` (bukan `kendaraans`)
✅ Urutan kolom di tabel: **No → Kendaraan → Tanggal → Jumlah Laporan → dst**
✅ Dropdown kendaraan di form Create/Edit
✅ Tampilan kendaraan di tabel index

## Testing Setelah Migration

1. Buka halaman Laporan Booking dari halaman Detail Rental
2. Klik "Tambah Laporan"
3. Pilih kendaraan dari dropdown (opsional)
4. Simpan laporan
5. Verifikasi:
   - Kolom kendaraan muncul setelah kolom No
   - Nama kendaraan tampil di tabel
   - Bisa edit dan ganti kendaraan

## Error yang Sudah Diperbaiki

**Before**: 
```
SQLSTATE[42S02]: Table 'kendaraans' doesn't exist
```

**Fix**: 
- Ganti semua `kendaraans` → `kendaraan` di validation dan migration
- Nama tabel yang benar: `kendaraan` (singular, sesuai model Kendaraan)
