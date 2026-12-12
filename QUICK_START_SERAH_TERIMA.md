# ⚡ QUICK START - UPDATE SERAH TERIMA

**Updated**: 12 Desember 2026

---

## 🎯 TL;DR

```bash
# 1. Backup database (WAJIB!)
mysqldump -u root -p apyrent2 > backup_before_migration.sql

# 2. Run migration
php artisan migrate

# 3. Clear cache
php artisan cache:clear && php artisan view:clear

# 4. Test form
# Buka: http://127.0.0.1:8000/admin/serahterima
```

---

## 📋 APA YANG BERUBAH?

### DIHAPUS:
- ❌ Field `tanggal` (sudah tidak dipakai)

### DITAMBAHKAN:
- ✅ **Data Keluar**: Tanggal Keluar, Jam Keluar, Nama Penerima, Nama Penyerah, BBM Keluar
- ✅ **Data Masuk**: Tanggal Masuk, Jam Masuk, BBM Masuk
- ✅ **Detail**: Kilometer, No. Telepon, Kondisi Kendaraan
- ✅ **Catatan**: Catatan tambahan

---

## 🚀 LANGKAH CEPAT

### 1️⃣ Backup Database
```bash
mysqldump -u root -p apyrent2 > backup_serahterima_$(date +%Y%m%d).sql
```

### 2️⃣ Run Migration
```bash
php artisan migrate
```

**Expected Output:**
```
Migrating: 2026_12_12_100000_add_detail_fields_to_serahterima_tables
Migrated:  2026_12_12_100000_add_detail_fields_to_serahterima_tables (XX.XXms)

Migrating: 2026_12_12_110000_drop_tanggal_from_serahterima_tables
Migrated:  2026_12_12_110000_drop_tanggal_from_serahterima_tables (XX.XXms)
```

### 3️⃣ Clear Cache
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

### 4️⃣ Test Form
1. Buka: `http://127.0.0.1:8000/admin/serahterima`
2. Klik **"Tambah Serah Terima"**
3. Verifikasi 12 field baru ada
4. Test simpan data

---

## ⚠️ JIKA ADA ERROR

### Error: "Column 'tanggal' not found"
```bash
# Clear cache
php artisan cache:clear
php artisan view:clear

# Restart server
# Ctrl+C (stop server)
php artisan serve
```

### Error: "Migration already ran"
```bash
# Check status
php artisan migrate:status

# Jika sudah "Yes" semua, berarti sukses
```

### Form Tidak Berubah
```bash
# Hard refresh browser
# Ctrl+F5 (Windows)
# Cmd+Shift+R (Mac)

# Clear browser cache
```

---

## 🔄 ROLLBACK (Jika Perlu)

```bash
# Rollback kedua migration
php artisan migrate:rollback --step=2

# Restore dari backup
mysql -u root -p apyrent2 < backup_serahterima_YYYYMMDD.sql
```

---

## ✅ CHECKLIST

- [ ] Backup database completed ✅
- [ ] Run `php artisan migrate` ✅
- [ ] Clear cache ✅
- [ ] Test form tambah ✅
- [ ] Test form edit ✅
- [ ] Test submit data ✅
- [ ] No errors ✅

---

## 📞 HELP

**Lihat dokumentasi lengkap**: `MIGRATION_SERAH_TERIMA_GUIDE.md`

**Check log**: `storage/logs/laravel.log`

**Migration status**: `php artisan migrate:status`

---

**Done!** 🎉
