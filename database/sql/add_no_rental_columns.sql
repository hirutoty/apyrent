-- =====================================================
-- ADD no_rental COLUMN TO ALL TABLES
-- File: add_no_rental_columns.sql
-- Purpose: Link Penawaran → Kontrak → Invoice via no_rental
-- =====================================================

-- 1. Add no_rental to inv_penawarans
ALTER TABLE `inv_penawarans` 
ADD COLUMN `no_rental` VARCHAR(255) NULL AFTER `id`,
ADD INDEX `inv_penawarans_no_rental_index` (`no_rental`);

-- 2. Add no_rental to inv_kontraks
ALTER TABLE `inv_kontraks` 
ADD COLUMN `no_rental` VARCHAR(255) NULL AFTER `penawaran_id`,
ADD INDEX `inv_kontraks_no_rental_index` (`no_rental`);

-- 3. Add no_rental to invoices (if not exists)
ALTER TABLE `invoices` 
ADD COLUMN `no_rental` VARCHAR(255) NULL AFTER `kontrak_id`,
ADD INDEX `invoices_no_rental_index` (`no_rental`);

-- =====================================================
-- VERIFICATION QUERIES
-- =====================================================
-- Run these to verify columns were added:

-- SELECT * FROM INFORMATION_SCHEMA.COLUMNS 
-- WHERE TABLE_NAME = 'inv_penawarans' AND COLUMN_NAME = 'no_rental';

-- SELECT * FROM INFORMATION_SCHEMA.COLUMNS 
-- WHERE TABLE_NAME = 'inv_kontraks' AND COLUMN_NAME = 'no_rental';

-- SELECT * FROM INFORMATION_SCHEMA.COLUMNS 
-- WHERE TABLE_NAME = 'invoices' AND COLUMN_NAME = 'no_rental';
