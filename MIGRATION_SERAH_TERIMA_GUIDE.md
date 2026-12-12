# MIGRATION GUIDE - SERAH TERIMA BOOKING & KONTRAK

**Tanggal**: 12 Desember 2026  
**Tujuan**: Menambahkan 12 field baru dan menghapus field `tanggal` lama

---

## 📋 RINGKASAN PERUBAHAN

### Field yang DIHAPUS:
- ❌ `tanggal` (DATE)

### Field yang DITAMBAHKAN (12 field):
1. ✅ `jam_keluar` (TIME)
2. ✅ `jam_masuk` (TIME)
3. ✅ `kondisi_kendaraan` (VARCHAR 500)
4. ✅ `kilometer` (INTEGER)
5. ✅ `indikator_bbm_keluar` (VARCHAR 50)
6. ✅ `indikator_bbm_masuk` (VARCHAR 50)
7. ✅ `nama_penerima_keluar` (VARCHAR 255)
8. ✅ `nama_penyerah_keluar` (VARCHAR 255)
9. ✅ `no_telp` (VARCHAR 20)
10. ✅ `tanggal_keluar` (DATE)
11. ✅ `tanggal_masuk` (DATE)
12. ✅ `catatan` (TEXT)

**Semua field baru adalah NULLABLE**

---

## 🚀 URUTAN MIGRATION

### Ada 2 Migration Files:

#### 1. `2026_12_12_100000_add_detail_fields_to_serahterima_tables.php`
**Fungsi**: Menambahkan 12 field baru ke tabel

**Target Tables**:
- `serahterima_book`
- `serahterima_kontrak`

#### 2. `2026_12_12_110000_drop_tanggal_from_serahterima_tables.php`
**Fungsi**: Menghapus kolom `tanggal` lama

**Target Tables**:
- `serahterima_book`
- `serahterima_kontrak`

---

## 📝 CARA MENJALANKAN MIGRATION

### Option 1: Run Semua Migration Sekaligus (RECOMMENDED)

```bash
php artisan migrate
```

Ini akan menjalankan kedua migration secara berurutan:
1. Add 12 fields
2. Drop tanggal column

---

### Option 2: Run Step-by-Step (Jika Ingin Lebih Hati-hati)

**Step 1**: Add 12 fields baru dulu
```bash
php artisan migrate --path=database/migrations/2026_12_12_100000_add_detail_fields_to_serahterima_tables.php
```

**Verify** database untuk memastikan 12 field sudah ada:
```sql
DESCRIBE serahterima_book;
DESCRIBE serahterima_kontrak;
```

**Step 2**: Drop kolom tanggal lama
```bash
php artisan migrate --path=database/migrations/2026_12_12_110000_drop_tanggal_from_serahterima_tables.php
```

---

## ⚠️ BACKUP DATABASE DULU!

**WAJIB backup database sebelum run migration!**

### Cara Backup (MySQL/MariaDB):

```bash
# Backup full database
mysqldump -u root -p apyrent2 > backup_serahterima_$(date +%Y%m%d_%H%M%S).sql

# Atau backup specific tables only
mysqldump -u root -p apyrent2 serahterima_book serahterima_kontrak > backup_serahterima_tables_$(date +%Y%m%d_%H%M%S).sql
```

---

## 🔄 ROLLBACK (Jika Ada Masalah)

### Rollback Step-by-Step

**Jika sudah run keduanya dan ingin rollback semua:**
```bash
php artisan migrate:rollback --step=2
```

**Jika hanya ingin rollback drop tanggal:**
```bash
php artisan migrate:rollback --step=1
```

Ini akan:
1. Restore kolom `tanggal` (nullable)
2. Keep 12 field baru tetap ada

**Jika ingin rollback semua (termasuk 12 field baru):**
```bash
php artisan migrate:rollback --step=2
```

Ini akan:
1. Restore kolom `tanggal`
2. Drop 12 field baru

---

## ✅ VERIFIKASI SETELAH MIGRATION

### 1. Check Database Structure

```sql
-- Check serahterima_book structure
DESCRIBE serahterima_book;

-- Check serahterima_kontrak structure
DESCRIBE serahterima_kontrak;
```

**Expected Result:**
- ✅ Kolom `tanggal` TIDAK ADA
- ✅ 12 field baru ADA (jam_keluar, jam_masuk, dst...)

### 2. Check Existing Data

```sql
-- Check if existing data still intact
SELECT COUNT(*) FROM serahterima_book;
SELECT COUNT(*) FROM serahterima_kontrak;

-- View sample data
SELECT * FROM serahterima_book LIMIT 5;
SELECT * FROM serahterima_kontrak LIMIT 5;
```

### 3. Test Form

1. Buka: `http://127.0.0.1:8000/admin/serahterima`
2. Klik "Tambah Serah Terima"
3. **Verify**:
   - ✅ Field `tanggal` tidak ada
   - ✅ 4 section berwarna dengan 12 field baru ada
4. Isi form → Simpan
5. Edit data → Verify field ter-fill dengan benar

---

## 📊 MIGRATION STATUS CHECK

### Lihat Migration History

```bash
php artisan migrate:status
```

**Expected Output:**
```
+------+------------------------------------------------------------------------------+-------+
| Ran? | Migration                                                                    | Batch |
+------+------------------------------------------------------------------------------+-------+
| Yes  | 2026_12_12_100000_add_detail_fields_to_serahterima_tables                   | X     |
| Yes  | 2026_12_12_110000_drop_tanggal_from_serahterima_tables                      | X     |
+------+------------------------------------------------------------------------------+-------+
```

---

## 🔍 TROUBLESHOOTING

### Problem 1: Migration Gagal - Column 'tanggal' Not Found

**Cause**: Migration #2 (drop tanggal) gagal karena kolom sudah tidak ada

**Solution**:
```bash
# Mark migration as completed manually
php artisan migrate:status
# Jika migration #2 belum "Yes", tapi kolom sudah tidak ada, skip saja
```

### Problem 2: Data Lama Hilang Setelah Migration

**Cause**: Data tidak seharusnya hilang karena hanya drop column, bukan delete rows

**Solution**:
1. Restore dari backup
2. Check query log untuk melihat apa yang terjadi

### Problem 3: Form Error Setelah Migration

**Cause**: Cache atau view belum terupdate

**Solution**:
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

### Problem 4: Validation Error "tanggal field is required"

**Cause**: Ada kode lama yang masih require field `tanggal`

**Solution**: 
1. Clear cache (lihat Problem 3)
2. Restart server development
3. Hard refresh browser (Ctrl+F5)

---

## 📈 TIMELINE MIGRATION

```
Step 1: Backup Database ✅
   ↓
Step 2: Run Migration #1 (Add 12 fields) ✅
   ↓
Step 3: Verify - Check jika 12 field sudah ada ✅
   ↓
Step 4: Run Migration #2 (Drop tanggal) ✅
   ↓
Step 5: Verify - Check jika tanggal sudah tidak ada ✅
   ↓
Step 6: Test Form ✅
   ↓
Step 7: Test Submit Data ✅
   ↓
Step 8: Done! 🎉
```

---

## 💾 DATA MIGRATION STRATEGY

### Jika Ada Data Lama dengan Field `tanggal`

**Sebelum drop column `tanggal`, Anda bisa migrate data:**

```sql
-- Migrate data tanggal lama ke tanggal_keluar
UPDATE serahterima_book 
SET tanggal_keluar = tanggal 
WHERE tanggal IS NOT NULL AND tanggal_keluar IS NULL;

UPDATE serahterima_kontrak 
SET tanggal_keluar = tanggal 
WHERE tanggal IS NOT NULL AND tanggal_keluar IS NULL;

-- Verify migration
SELECT 
    COUNT(*) as total_rows,
    COUNT(tanggal) as has_tanggal,
    COUNT(tanggal_keluar) as has_tanggal_keluar
FROM serahterima_book;
```

**Jalankan query di atas SEBELUM run migration #2**

---

## 🎯 CHECKLIST LENGKAP

### Pre-Migration
- [ ] Backup database completed
- [ ] Read documentation completed
- [ ] Team notified (jika production)

### Migration
- [ ] Run migration #1 (add fields)
- [ ] Verify 12 fields added
- [ ] Migrate existing data (optional)
- [ ] Run migration #2 (drop tanggal)
- [ ] Verify tanggal column dropped

### Post-Migration
- [ ] Clear all cache
- [ ] Test form tambah serah terima
- [ ] Test form edit serah terima
- [ ] Test submit data booking
- [ ] Test submit data kontrak
- [ ] Verify data saved correctly in database

### Final Check
- [ ] No errors in laravel.log
- [ ] No console errors in browser
- [ ] All existing data intact
- [ ] New features working

---

## 📞 SUPPORT

Jika ada masalah saat migration:

1. **Check laravel.log**
   - `storage/logs/laravel.log`

2. **Check migration status**
   - `php artisan migrate:status`

3. **Rollback if needed**
   - `php artisan migrate:rollback --step=2`

4. **Restore from backup**
   - Import backup SQL file

---

**Last Updated**: 2026-12-12  
**Version**: 1.0  
**Author**: Kiro AI
