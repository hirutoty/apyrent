# ⚡ Quick Commands Cheatsheet: Tipe Rental & Biaya Kendaraan

## 🔧 Installation Commands

### 1. Run Migration

**Option A: Via Browser (Easiest)**
```
http://127.0.0.1:8000/admin/run-migration
```

**Option B: Via Terminal**
```bash
php artisan migrate
```

**Option C: Via SQL (PHPMyAdmin)**
```sql
-- Copy from: database/sql/add_tipe_rental_columns.sql

ALTER TABLE `rentals` 
ADD COLUMN `tipe_rental` VARCHAR(20) NULL AFTER `kendaraan_id`;

ALTER TABLE `rentals` 
ADD COLUMN `biaya_perkendaraan` DECIMAL(15,2) NULL AFTER `tipe_rental`;
```

---

### 2. Backfill Existing Data

**Via Browser:**
```
http://127.0.0.1:8000/admin/fix-rental-tipe-biaya
```

---

## 🔍 Verification Commands

### Check Database Schema
```sql
-- See if columns exist
DESC rentals;

-- Expected output should include:
-- | tipe_rental        | varchar(20)    | YES  |     | NULL    |
-- | biaya_perkendaraan | decimal(15,2)  | YES  |     | NULL    |
```

### Check Data
```sql
-- View latest rentals with new fields
SELECT 
  id, 
  no_rental, 
  tipe_rental, 
  biaya_perkendaraan, 
  biaya_dasar, 
  durasi_bulan
FROM rentals
ORDER BY id DESC
LIMIT 10;
```

### Check Backfill Status
```sql
-- Count records with/without new fields
SELECT 
  COUNT(*) as total_rentals,
  COUNT(tipe_rental) as has_tipe_rental,
  COUNT(biaya_perkendaraan) as has_biaya_perkendaraan,
  COUNT(*) - COUNT(tipe_rental) as missing_tipe,
  COUNT(*) - COUNT(biaya_perkendaraan) as missing_biaya
FROM rentals;

-- Expected output after backfill:
-- | total_rentals | has_tipe_rental | has_biaya_perkendaraan | missing_tipe | missing_biaya |
-- | 150           | 150             | 150                    | 0            | 0             |
```

---

## 🧪 Testing Commands

### Test Form Functionality

**1. Open Form:**
```
http://127.0.0.1:8000/admin/rental (then click "Tambah Booking")
```

**2. Test Auto-Populate:**
- Select kendaraan dropdown
- Watch "Biaya/Periode" field auto-fill
- Change "Tipe Rental" dropdown
- Watch rate update automatically

**3. Test Calculate:**
- Input durasi (e.g., 3)
- Watch "Biaya Kendaraan" auto-calculate
- Check formula display

**4. Test Manual Edit:**
- Edit "Biaya/Periode" value manually
- Input durasi
- Verify total uses edited rate

---

## 🐛 Debug Commands

### Check Laravel Logs
```bash
# Windows CMD
type storage\logs\laravel.log | findstr "rental"

# Windows PowerShell
Get-Content storage\logs\laravel.log | Select-String "rental"

# View last 50 lines
Get-Content storage\logs\laravel.log -Tail 50
```

### Check Browser Console
```
F12 → Console tab
Look for JavaScript errors
```

### Clear Cache
```bash
# Laravel cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Browser cache
Ctrl + Shift + R (Hard refresh)
```

---

## 📊 Useful SQL Queries

### View Rental with Rate Info
```sql
SELECT 
  r.id,
  r.no_rental,
  r.tipe_rental,
  r.biaya_perkendaraan as rate,
  r.durasi_bulan as durasi,
  r.biaya_dasar as total,
  k.merk,
  k.nopol,
  k.harga_sewa_per_hari as rate_harian,
  k.harga_sewa_per_bulan as rate_bulanan
FROM rentals r
LEFT JOIN kendaraan k ON r.kendaraan_id = k.id
WHERE r.created_at >= '2026-11-24'
ORDER BY r.id DESC;
```

### Check Rate Consistency
```sql
-- Compare calculated vs stored biaya_dasar
SELECT 
  id,
  no_rental,
  biaya_perkendaraan as rate,
  durasi_bulan as durasi,
  biaya_dasar as stored_total,
  (biaya_perkendaraan * durasi_bulan) as calculated_total,
  CASE 
    WHEN biaya_dasar = (biaya_perkendaraan * durasi_bulan) THEN '✓ OK'
    ELSE '✗ MISMATCH'
  END as status
FROM rentals
WHERE tipe_rental = 'bulanan'
AND durasi_bulan > 0
ORDER BY id DESC
LIMIT 20;
```

### Find Rentals Without Rate
```sql
SELECT 
  id, 
  no_rental, 
  created_at,
  tipe_rental,
  biaya_perkendaraan
FROM rentals
WHERE biaya_perkendaraan IS NULL 
OR biaya_perkendaraan = 0
ORDER BY id DESC;
```

---

## 🔄 Rollback Commands (If Needed)

### Drop New Columns (Rollback Migration)
```sql
-- ⚠️ WARNING: This will delete data in these columns!
ALTER TABLE `rentals` DROP COLUMN `tipe_rental`;
ALTER TABLE `rentals` DROP COLUMN `biaya_perkendaraan`;
```

### Via Laravel Migration Rollback
```bash
# Rollback last migration
php artisan migrate:rollback --step=1

# Rollback specific migration
php artisan migrate:rollback --path=database/migrations/2026_11_24_add_tipe_rental_biaya_perkendaraan_to_rentals.php
```

---

## 📦 Backup Commands

### Backup Database Before Migration
```bash
# MySQL dump (replace DB_NAME with your database name)
mysqldump -u root -p DB_NAME rentals > backup_rentals_before_migration.sql

# Backup specific columns
mysqldump -u root -p DB_NAME rentals --where="1=1" > backup_rentals_full.sql
```

### Restore from Backup
```bash
# Restore specific table
mysql -u root -p DB_NAME < backup_rentals_before_migration.sql
```

---

## 🎯 Quick Tests

### Test 1: Harian
```
1. Pilih kendaraan: Toyota Avanza
2. Tipe rental: Harian
3. Rate: Rp 300.000 (auto)
4. Durasi: 5 hari
5. Expected total: Rp 1.500.000
```

### Test 2: Bulanan
```
1. Pilih kendaraan: Daihatsu Xenia
2. Tipe rental: Bulanan
3. Rate: Rp 5.000.000 (auto)
4. Durasi: 3 bulan
5. Expected total: Rp 15.000.000
```

### Test 3: Tahunan
```
1. Pilih kendaraan: Toyota Innova
2. Tipe rental: Tahunan
3. Rate: Rp 60.000.000 (auto, from 5jt × 12)
4. Durasi: 2 tahun
5. Expected total: Rp 120.000.000
```

### Test 4: Manual Edit (Diskon)
```
1. Pilih kendaraan: Any
2. Tipe rental: Bulanan
3. Rate: Rp 5.000.000 (auto)
4. EDIT rate manually: Rp 4.500.000 (10% diskon)
5. Durasi: 3 bulan
6. Expected total: Rp 13.500.000 (uses edited rate)
```

---

## 📞 Emergency Contacts

### Check System Status
```bash
# PHP version
php -v

# Laravel version
php artisan --version

# Database connection
php artisan db:show
```

### Force Clear Everything
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
```

---

## 🔗 Important URLs

```
Main Rental Page:
http://127.0.0.1:8000/admin/rental

Run Migration:
http://127.0.0.1:8000/admin/run-migration

Backfill Data:
http://127.0.0.1:8000/admin/fix-rental-tipe-biaya

Debug Payment Flow:
http://127.0.0.1:8000/admin/debug-payment-flow/{no_rental}
```

---

## 📝 Git Commands (if using Git)

### Commit Changes
```bash
git add .
git commit -m "feat: add tipe_rental & biaya_perkendaraan fields to rentals"
git push origin main
```

### Create Branch for This Feature
```bash
git checkout -b feature/tipe-rental-biaya
git add .
git commit -m "feat: implement tipe_rental & biaya_perkendaraan"
git push origin feature/tipe-rental-biaya
```

---

## ⚙️ Configuration Files

### Key Files Modified
```
database/migrations/2026_11_24_add_tipe_rental_biaya_perkendaraan_to_rentals.php
database/sql/add_tipe_rental_columns.sql
app/Models/Rental.php
app/Http/Controllers/Admin/RentalController.php
resources/views/admin/rental/_form_multi_vehicle.blade.php
routes/web.php
```

### Documentation Files
```
CHANGELOG_TIPE_RENTAL_BIAYA.md
QUICK_START_TIPE_RENTAL.md
SUMMARY_EKSEKUSI_TIPE_RENTAL.md
COMMANDS_TIPE_RENTAL.md (this file)
```

---

## 🎓 Field Mapping Reference

```
Tipe Rental  →  Kendaraan Field           →  Formula
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
harian       →  harga_sewa_per_hari       →  rate × durasi_hari
bulanan      →  harga_sewa_per_bulan      →  rate × durasi_bulan
tahunan      →  harga_sewa_per_bulan × 12 →  rate × durasi_tahun
```

---

✅ **READY TO USE!**

📖 For detailed guide, see: `QUICK_START_TIPE_RENTAL.md`  
📋 For full changelog, see: `CHANGELOG_TIPE_RENTAL_BIAYA.md`

🚀 **Happy Coding!**
