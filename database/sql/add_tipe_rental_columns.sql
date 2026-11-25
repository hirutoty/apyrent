-- ✅ Tambah kolom tipe_rental dan biaya_perkendaraan ke tabel rentals
-- Jalankan di PHPMyAdmin jika migration gagal

-- 1. Tambah kolom tipe_rental (harian/bulanan/tahunan)
ALTER TABLE `rentals` 
ADD COLUMN `tipe_rental` VARCHAR(20) NULL AFTER `kendaraan_id`;

-- 2. Tambah kolom biaya_perkendaraan (rate per periode, editable)
ALTER TABLE `rentals` 
ADD COLUMN `biaya_perkendaraan` DECIMAL(15,2) NULL AFTER `tipe_rental`;

-- 3. Verifikasi kolom berhasil ditambahkan
SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_NAME = 'rentals' 
AND COLUMN_NAME IN ('tipe_rental', 'biaya_perkendaraan');
