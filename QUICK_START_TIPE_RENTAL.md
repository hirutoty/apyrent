# 🚀 Quick Start: Tipe Rental & Biaya Per Kendaraan

## 📦 Instalasi (3 Langkah)

### 1️⃣ Jalankan Migration
Pilih salah satu cara:

**A. Via Browser (Paling Mudah)**
```
Buka: http://127.0.0.1:8000/admin/run-migration
```

**B. Via Terminal**
```bash
php artisan migrate
```

**C. Via PHPMyAdmin**
- Buka file: `database/sql/add_tipe_rental_columns.sql`
- Copy semua SQL
- Paste & Execute di PHPMyAdmin

### 2️⃣ Backfill Data Lama
```
Buka: http://127.0.0.1:8000/admin/fix-rental-tipe-biaya
```

Akan muncul JSON response seperti ini:
```json
{
  "message": "✅ Backfill tipe_rental & biaya_perkendaraan selesai",
  "total": 150,
  "fixed": 148,
  "failed": 2
}
```

### 3️⃣ Test di Form Rental
1. Buka halaman **Rental**
2. Klik **"Tambah Booking"**
3. Test auto-fill rate:
   - Pilih kendaraan → rate auto-fill
   - Ubah tipe rental → rate auto-update
   - Input durasi → total auto-calculate

---

## ✨ Fitur Baru

### 🔹 Field Baru di Form
1. **Tipe Rental** (Dropdown)
   - Harian
   - Bulanan
   - Tahunan

2. **Biaya/Periode** (Input, Auto-fill, Editable)
   - Auto-populate dari data kendaraan
   - Bisa diedit manual untuk diskon
   - Contoh: Rp 5.000.000

3. **Biaya Kendaraan** (Display, Auto-calculate)
   - Formula: `Biaya/Periode × Durasi`
   - Contoh: `Rp 5.000.000 × 3 bulan = Rp 15.000.000`

### 🔹 Auto-Calculate Flow
```
Pilih Kendaraan
    ↓
Auto-fill Rate (dari data kendaraan)
    ↓
Pilih Tipe Rental (Harian/Bulanan/Tahunan)
    ↓
Rate Update (sesuai tipe)
    ↓
Input Durasi
    ↓
Total Auto-Calculate (Rate × Durasi)
```

---

## 📋 Contoh Penggunaan

### Case 1: Rental Bulanan (Standard)
1. Pilih Kendaraan: **Toyota Avanza**
2. Tipe Rental: **Bulanan**
3. Rate auto-fill: **Rp 5.000.000** ← dari `kendaraan.harga_sewa_per_jam`
4. Durasi: **3 bulan**
5. **Total**: Rp 5.000.000 × 3 = **Rp 15.000.000**

### Case 2: Rental Harian dengan Diskon
1. Pilih Kendaraan: **Daihatsu Xenia**
2. Tipe Rental: **Harian**
3. Rate auto-fill: **Rp 300.000** ← dari `kendaraan.harga_sewa_per_hari`
4. **Edit manual** rate jadi: **Rp 250.000** ← Diskon!
5. Durasi: **5 hari**
6. **Total**: Rp 250.000 × 5 = **Rp 1.250.000**

### Case 3: Rental Tahunan
1. Pilih Kendaraan: **Toyota Innova**
2. Tipe Rental: **Tahunan**
3. Rate auto-fill: **Rp 60.000.000** ← dari `kendaraan.harga_sewa_per_jam × 12`
4. Durasi: **2 tahun**
5. **Total**: Rp 60.000.000 × 2 = **Rp 120.000.000**

---

## 🎯 Keuntungan

### 1. Rate Editable
- Bisa kasih diskon per rental tanpa ubah data master
- Histori rate tersimpan (audit trail)
- Harga kendaraan berubah? Rental lama tetap pakai rate lama

### 2. Formula Jelas
- Semua orang paham: `Rate × Durasi = Total`
- Display formula di form untuk transparansi
- Mudah verify perhitungan

### 3. Flexible
- Tipe rental per kendaraan (bisa beda-beda)
- Rate bisa disesuaikan per customer
- Support semua tipe: Harian, Bulanan, Tahunan

---

## ⚠️ Notes Penting

### Mapping Rate dari Kendaraan
```
Tipe Rental  →  Ambil dari Field Kendaraan
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Harian       →  harga_sewa_per_hari
Bulanan      →  harga_sewa_per_jam (typo di DB, sebenarnya bulanan)
Tahunan      →  harga_sewa_per_jam × 12
```

### Field Naming
- **Database**: `tipe_rental`, `biaya_perkendaraan`
- **Value**: `harian`, `bulanan`, `tahunan` (lowercase, full word)

---

## 🧪 Testing Checklist

### ✅ Instalasi
- [ ] Migration berhasil (cek di database: kolom ada)
- [ ] Backfill berhasil (data lama punya tipe_rental & biaya_perkendaraan)

### ✅ Form Functionality
- [ ] Auto-populate rate saat pilih kendaraan
- [ ] Auto-update rate saat ubah tipe rental
- [ ] Auto-calculate total saat input durasi
- [ ] Bisa edit manual rate (untuk diskon)
- [ ] Submit berhasil simpan ke database

### ✅ Data Integrity
- [ ] Rental baru punya tipe_rental & biaya_perkendaraan
- [ ] Rental lama bisa dibuka & diedit
- [ ] Invoice masih bisa dibuat dari rental

---

## 🐛 Troubleshooting

### Auto-populate tidak jalan?
1. Buka Console Browser (F12)
2. Cek ada error JavaScript?
3. Clear cache: `Ctrl + Shift + R`

### Total tidak ke-calculate?
1. Pastikan rate sudah terisi
2. Pastikan durasi sudah terisi
3. Refresh page & coba lagi

### Migration gagal?
1. Jalankan SQL manual di PHPMyAdmin
2. File: `database/sql/add_tipe_rental_columns.sql`

---

## 📞 Support

**Cek Log Jika Error:**
```
storage/logs/laravel.log
```

**Verify Database:**
```sql
DESC rentals;
-- Harus ada kolom: tipe_rental, biaya_perkendaraan
```

**Test Route:**
```
http://127.0.0.1:8000/admin/fix-rental-tipe-biaya
```

---

✅ **DONE!** Sistem sudah siap digunakan.  
📝 Lihat `CHANGELOG_TIPE_RENTAL_BIAYA.md` untuk dokumentasi lengkap.

---

**Version**: 1.0.0 | **Date**: 2026-11-24 | **Status**: Production Ready 🚀
