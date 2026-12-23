-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table apyrent.ads_integrations
CREATE TABLE IF NOT EXISTS `ads_integrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_iklan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_iklan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_aktif` date NOT NULL,
  `budget_harian` decimal(15,2) NOT NULL,
  `klik` bigint NOT NULL DEFAULT '0',
  `konversi` bigint NOT NULL DEFAULT '0',
  `biaya_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `penjualan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `roi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0%',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ads_integrations_id_iklan_unique` (`id_iklan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.ads_integrations: ~0 rows (approximately)

-- Dumping structure for table apyrent.afiliasis
CREATE TABLE IF NOT EXISTS `afiliasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_referral` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diskon_referral` decimal(15,2) NOT NULL,
  `bonus_pengajak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batas_waktu` date NOT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `afiliasis_id_program_unique` (`id_program`),
  UNIQUE KEY `afiliasis_kode_referral_unique` (`kode_referral`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.afiliasis: ~0 rows (approximately)

-- Dumping structure for table apyrent.aging_aps
CREATE TABLE IF NOT EXISTS `aging_aps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_tagihan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `jumlah` bigint NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hutang_vendor_id` bigint unsigned DEFAULT NULL,
  `status_lunas` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aging_aps_hutang_vendor_id_foreign` (`hutang_vendor_id`),
  CONSTRAINT `aging_aps_hutang_vendor_id_foreign` FOREIGN KEY (`hutang_vendor_id`) REFERENCES `hutang_vendors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.aging_aps: ~0 rows (approximately)

-- Dumping structure for table apyrent.aging_ars
CREATE TABLE IF NOT EXISTS `aging_ars` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `invoice_id` bigint unsigned NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `total` decimal(15,2) DEFAULT '0.00',
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Belum Bayar','Bayar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Bayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aging_ars_member_id_foreign` (`member_id`),
  KEY `aging_ars_invoice_id_foreign` (`invoice_id`),
  CONSTRAINT `aging_ars_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aging_ars_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.aging_ars: ~0 rows (approximately)

-- Dumping structure for table apyrent.anggaran_proyek
CREATE TABLE IF NOT EXISTS `anggaran_proyek` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `budget` decimal(15,2) NOT NULL,
  `realisasi` decimal(15,2) NOT NULL,
  `sisa` decimal(15,2) NOT NULL DEFAULT '0.00',
  `persen_terpakai` decimal(5,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.anggaran_proyek: ~0 rows (approximately)

-- Dumping structure for table apyrent.approval_workflows
CREATE TABLE IF NOT EXISTS `approval_workflows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_po` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan_approval` bigint NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_approver` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date DEFAULT NULL,
  `status_approval` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.approval_workflows: ~0 rows (approximately)

-- Dumping structure for table apyrent.asset_dihapuskans
CREATE TABLE IF NOT EXISTS `asset_dihapuskans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_hapus` date NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_buku` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status_akhir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.asset_dihapuskans: ~0 rows (approximately)

-- Dumping structure for table apyrent.asuransi
CREATE TABLE IF NOT EXISTS `asuransi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama_asuransi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `nama_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bengkel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_bengkel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asuransi_user_id_foreign` (`user_id`),
  CONSTRAINT `asuransi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.asuransi: ~0 rows (approximately)

-- Dumping structure for table apyrent.asuransi_history
CREATE TABLE IF NOT EXISTS `asuransi_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `asuransi_kendaraan_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `asuransi_id` bigint unsigned NOT NULL,
  `jenis_asuransi_id` bigint unsigned NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_berakhir` date NOT NULL,
  `durasi_bulan` bigint NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `bukti_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_kendaraan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `nama_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asuransi_history_asuransi_kendaraan_id_foreign` (`asuransi_kendaraan_id`),
  KEY `asuransi_history_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `asuransi_history_asuransi_id_foreign` (`asuransi_id`),
  KEY `asuransi_history_jenis_asuransi_id_foreign` (`jenis_asuransi_id`),
  CONSTRAINT `asuransi_history_asuransi_id_foreign` FOREIGN KEY (`asuransi_id`) REFERENCES `asuransi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asuransi_history_asuransi_kendaraan_id_foreign` FOREIGN KEY (`asuransi_kendaraan_id`) REFERENCES `asuransi_kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asuransi_history_jenis_asuransi_id_foreign` FOREIGN KEY (`jenis_asuransi_id`) REFERENCES `jenis_asuransi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asuransi_history_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.asuransi_history: ~0 rows (approximately)

-- Dumping structure for table apyrent.asuransi_kendaraan
CREATE TABLE IF NOT EXISTS `asuransi_kendaraan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `asuransi_id` bigint unsigned NOT NULL,
  `jenis_asuransi_id` bigint unsigned NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_berakhir` date NOT NULL,
  `status_aktif` enum('aktif','expired','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tidak_aktif' COMMENT 'Status aktif: aktif/expired/tidak_aktif',
  `durasi_bulan` bigint NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `pembayaran_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `persetujuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Tanggal saat pembayaran disetujui',
  `nama_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asuransi_kendaraan_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `asuransi_kendaraan_asuransi_id_foreign` (`asuransi_id`),
  KEY `asuransi_kendaraan_jenis_asuransi_id_foreign` (`jenis_asuransi_id`),
  KEY `asuransi_kendaraan_purchase_order_id_foreign` (`purchase_order_id`),
  CONSTRAINT `asuransi_kendaraan_asuransi_id_foreign` FOREIGN KEY (`asuransi_id`) REFERENCES `asuransi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asuransi_kendaraan_jenis_asuransi_id_foreign` FOREIGN KEY (`jenis_asuransi_id`) REFERENCES `jenis_asuransi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asuransi_kendaraan_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asuransi_kendaraan_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.asuransi_kendaraan: ~0 rows (approximately)

-- Dumping structure for table apyrent.attachments
CREATE TABLE IF NOT EXISTS `attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `relation_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `relation_id` bigint unsigned NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attachments_relation_type_relation_id_index` (`relation_type`,`relation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.attachments: ~0 rows (approximately)

-- Dumping structure for table apyrent.audit_assets
CREATE TABLE IF NOT EXISTS `audit_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_audit` date NOT NULL,
  `diperiksa_oleh` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_fisik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `temuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tindakan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.audit_assets: ~0 rows (approximately)

-- Dumping structure for table apyrent.batas_zonas
CREATE TABLE IF NOT EXISTS `batas_zonas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_id` bigint unsigned NOT NULL,
  `batas_zona` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` bigint NOT NULL DEFAULT '0',
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `batas_zonas_rental_id_foreign` (`rental_id`),
  CONSTRAINT `batas_zonas_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.batas_zonas: ~0 rows (approximately)

-- Dumping structure for table apyrent.biaya_operasional_kendaraans
CREATE TABLE IF NOT EXISTS `biaya_operasional_kendaraans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.biaya_operasional_kendaraans: ~0 rows (approximately)

-- Dumping structure for table apyrent.biaya_tambahans
CREATE TABLE IF NOT EXISTS `biaya_tambahans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `nama_tambahan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `biaya_tambahans_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `biaya_tambahans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.biaya_tambahans: ~0 rows (approximately)

-- Dumping structure for table apyrent.bookings
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_id` bigint unsigned NOT NULL,
  `id_penawaran` bigint unsigned DEFAULT NULL,
  `no_rental` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya_kendaraan` bigint NOT NULL DEFAULT '0' COMMENT 'Biaya sewa kendaraan dasar',
  `biaya_driver` bigint NOT NULL DEFAULT '0' COMMENT 'Total biaya driver/sopir',
  `biaya_tambahan` bigint NOT NULL DEFAULT '0' COMMENT 'Biaya tambahan lainnya',
  `ppn_persen` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'PPN dalam persen (%)',
  `pph_persen` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'PPH dalam persen (%)',
  `ppn_nominal` bigint NOT NULL DEFAULT '0' COMMENT 'Nominal PPN yang ditambahkan',
  `pph_nominal` bigint NOT NULL DEFAULT '0' COMMENT 'Nominal PPH yang dikurangkan',
  `subtotal` bigint NOT NULL DEFAULT '0' COMMENT 'Subtotal sebelum pajak',
  `total_biaya` bigint NOT NULL DEFAULT '0' COMMENT 'Total akhir setelah PPN dan PPH',
  `nominal_dp` bigint DEFAULT NULL COMMENT 'Nominal Down Payment',
  `nominal_pelunasan` bigint DEFAULT NULL COMMENT 'Nominal Pelunasan',
  `sisa_tagihan` bigint NOT NULL DEFAULT '0' COMMENT 'Sisa yang belum dibayar',
  `metode_pembayaran` enum('tunai','transfer') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Metode pembayaran',
  `jenis_pembayaran` enum('lunas','dp') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Jenis pembayaran: Lunas atau DP',
  `bukti_lunas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'File bukti pembayaran lunas',
  `bukti_dp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'File bukti DP',
  `bukti_pelunasan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'File bukti pelunasan (untuk DP)',
  `invoice` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'File invoice',
  `kelayakan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'File surat kelayakan',
  `status_pembayaran` enum('belum_bayar','dp','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar' COMMENT 'Status pembayaran',
  `status_dokumen` enum('belum_lengkap','lengkap') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_lengkap' COMMENT 'Status kelengkapan dokumen',
  `user_id` bigint unsigned DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan tambahan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_rental_id_no_rental_index` (`rental_id`,`no_rental`),
  KEY `bookings_status_pembayaran_index` (`status_pembayaran`),
  KEY `bookings_status_dokumen_index` (`status_dokumen`),
  KEY `bookings_no_rental_index` (`no_rental`),
  KEY `bookings_id_penawaran_foreign` (`id_penawaran`),
  CONSTRAINT `bookings_id_penawaran_foreign` FOREIGN KEY (`id_penawaran`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bookings_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.bookings: ~0 rows (approximately)

-- Dumping structure for table apyrent.bukubesars
CREATE TABLE IF NOT EXISTS `bukubesars` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_jurnal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaksi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` enum('Pendapatan','Beban','Aktiva','Modal','Kewajiban') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `debit` decimal(15,2) DEFAULT '0.00',
  `kredit` decimal(15,2) DEFAULT '0.00',
  `saldo` decimal(15,2) DEFAULT '0.00',
  `aktivitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `referensi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.bukubesars: ~0 rows (approximately)

-- Dumping structure for table apyrent.bupot
CREATE TABLE IF NOT EXISTS `bupot` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bukti` date DEFAULT NULL,
  `tipe` enum('PPh21','PPh22','PPh23','PPh26') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp_pemotong` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pemotong` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp_dipotong` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_dipotong` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_bruto` decimal(20,2) DEFAULT NULL,
  `tarif_pajak` decimal(5,2) DEFAULT NULL,
  `jumlah_potong` decimal(20,2) DEFAULT NULL,
  `status` enum('Draft','Approve','Submit DJP') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `file_bupot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bupot_nomor_bukti_index` (`nomor_bukti`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.bupot: ~0 rows (approximately)

-- Dumping structure for table apyrent.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.cache: ~0 rows (approximately)

-- Dumping structure for table apyrent.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.cache_locks: ~0 rows (approximately)

-- Dumping structure for table apyrent.ceklist_kondisi
CREATE TABLE IF NOT EXISTS `ceklist_kondisi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telephone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `kilometer` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fuel` enum('E','1/8','1/4','1/2','3/4','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemeriksa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `status` enum('status','leasing','gs','replace','expedisi') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ratio` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_depan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_atas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_belakang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_sampingkiri` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_sampingkanan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_tambahan` json DEFAULT NULL,
  `ket_depan` text COLLATE utf8mb4_unicode_ci,
  `ket_atas` text COLLATE utf8mb4_unicode_ci,
  `ket_belakang` text COLLATE utf8mb4_unicode_ci,
  `ket_sampingkiri` text COLLATE utf8mb4_unicode_ci,
  `ket_sampingkanan` text COLLATE utf8mb4_unicode_ci,
  `accecoris_tambahan` text COLLATE utf8mb4_unicode_ci,
  `kondisi_mesin` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_rem` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_kopling` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_ban` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_depan_kanan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_depan_kiri` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_belakang_kanan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_belakang_kiri` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_ganda_depan_kanan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_ganda_depan_kiri` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_ganda_belakang_kanan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_ganda_belakang_kiri` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_ac` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_lampu` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_sein` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_bik_plat` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_hazard` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_kota` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_besar_kecil` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_mundur` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_rem_belakang` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampu_rem_depan` varchar(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accu` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `airradiator` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `olimesin_remkopling` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `olipower_steering` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kebersihan_interior` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kerapihanbody_cat` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sistem_rem_angin` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tekanan_angin_tabung` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kompresor_angin_saluran` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brake_chamber_slack_adjuster` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rem_parkir_tangan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transmisi_persneling` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gardan_kebocoran_oli` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kopel_propeller_universal` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `suspensi_per_daun` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shock_absorber` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chassis_rangka_baut` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mur_baut_roda_velg` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bak_box_karoseri_lantai` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pintu_bak_sistem_pengunci` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `engsel_pengait_pengaman` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terpal_tali_pengikat` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perlengkapan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban_cadang` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dongkrak` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kunciroda` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `radio_tape` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `merk` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `karpet_lantai` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doproda` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pematikapi` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `segitiga_pengaman` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kotakobat` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stnk` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kuncipintu` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spedoometer` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wiper_washer` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kaca_spion_kendaraan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sabuk_pengaman` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ganjal_roda` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apar` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kir_berlaku` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim_pengemudi` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim_a` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim_b1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim_b1_umum` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim_b2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim_b2_umum` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dokumen_surat_jalan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kesesuaian_muatan` enum('B','R') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sopir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mekanis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ttd_supir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ttd_mekanik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ceklist_kondisi_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `ceklist_kondisi_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.ceklist_kondisi: ~0 rows (approximately)

-- Dumping structure for table apyrent.crm_prospeks
CREATE TABLE IF NOT EXISTS `crm_prospeks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_prospek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kontak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahapan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimasi_deal` decimal(15,2) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sales` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `crm_prospeks_kode_prospek_unique` (`kode_prospek`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.crm_prospeks: ~0 rows (approximately)

-- Dumping structure for table apyrent.cuti_izins
CREATE TABLE IF NOT EXISTS `cuti_izins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_cuti_izin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `lama_hari` bigint NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.cuti_izins: ~0 rows (approximately)

-- Dumping structure for table apyrent.cybersecurities
CREATE TABLE IF NOT EXISTS `cybersecurities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal_audit` date NOT NULL,
  `area_diaudit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `temuan_risiko` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_risiko` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tindakan_perbaikan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.cybersecurities: ~0 rows (approximately)

-- Dumping structure for table apyrent.daftar_notaris
CREATE TABLE IF NOT EXISTS `daftar_notaris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kantor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `terakhir_dipakai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.daftar_notaris: ~0 rows (approximately)

-- Dumping structure for table apyrent.data_kontraks
CREATE TABLE IF NOT EXISTS `data_kontraks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_kontrak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kendaraan_id` bigint unsigned DEFAULT NULL,
  `mobil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nopol` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_kontrak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `angsuran_per_bulan` bigint NOT NULL DEFAULT '0',
  `jatuh_tempo` tinyint unsigned DEFAULT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `personal_account` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber_dana_debit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cara_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_asuransi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_asuransi` text COLLATE utf8mb4_unicode_ci,
  `nama_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bengkel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_bengkel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `data_kontraks_no_kontrak_unique` (`no_kontrak`),
  UNIQUE KEY `data_kontraks_serial_number_unique` (`serial_number`),
  KEY `data_kontraks_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `data_kontraks_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.data_kontraks: ~0 rows (approximately)

-- Dumping structure for table apyrent.data_leasings
CREATE TABLE IF NOT EXISTS `data_leasings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `data_kontrak_id` bigint unsigned DEFAULT NULL,
  `no_kontrak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nopol` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_leasing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `angsuran_per_bulan` bigint NOT NULL DEFAULT '0',
  `jatuh_tempo` tinyint unsigned DEFAULT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `jumlah_cicilan` smallint unsigned DEFAULT NULL,
  `personal_account` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber_dana_debit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cara_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asuransi_leasing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `data_leasings_data_kontrak_id_foreign` (`data_kontrak_id`),
  CONSTRAINT `data_leasings_data_kontrak_id_foreign` FOREIGN KEY (`data_kontrak_id`) REFERENCES `data_kontraks` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.data_leasings: ~0 rows (approximately)

-- Dumping structure for table apyrent.denda_rentals
CREATE TABLE IF NOT EXISTS `denda_rentals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_id` bigint unsigned NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `tanggal_denda` date NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `denda_rentals_rental_id_foreign` (`rental_id`),
  CONSTRAINT `denda_rentals_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.denda_rentals: ~0 rows (approximately)

-- Dumping structure for table apyrent.departemens
CREATE TABLE IF NOT EXISTS `departemens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_departemen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kepala_departemen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_dibentuk` date NOT NULL,
  `jumlah_posisi` bigint NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `status_aktif` enum('Aktif','Non-Aktif') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.departemens: ~0 rows (approximately)

-- Dumping structure for table apyrent.deposit_customers
CREATE TABLE IF NOT EXISTS `deposit_customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_id` bigint unsigned NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `potongan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('ditahan','dikembalikan','dipotong') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ditahan',
  `tanggal_deposit` date NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `deposit_customers_rental_id_foreign` (`rental_id`),
  CONSTRAINT `deposit_customers_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.deposit_customers: ~0 rows (approximately)

-- Dumping structure for table apyrent.devops
CREATE TABLE IF NOT EXISTS `devops` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aplikasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tools` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deployment_otomatis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal_build` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.devops: ~0 rows (approximately)

-- Dumping structure for table apyrent.dokumentasi_assets
CREATE TABLE IF NOT EXISTS `dokumentasi_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_tersimpan` tinyint(1) NOT NULL DEFAULT '0',
  `lokasi_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.dokumentasi_assets: ~0 rows (approximately)

-- Dumping structure for table apyrent.dokumen_proyeks
CREATE TABLE IF NOT EXISTS `dokumen_proyeks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_upload` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.dokumen_proyeks: ~0 rows (approximately)

-- Dumping structure for table apyrent.dropshippings
CREATE TABLE IF NOT EXISTS `dropshippings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` bigint NOT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_akhir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.dropshippings: ~0 rows (approximately)

-- Dumping structure for table apyrent.efakturs
CREATE TABLE IF NOT EXISTS `efakturs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_faktur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_faktur` date DEFAULT NULL,
  `tipe` enum('Keluaran','Masukan') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp_lawan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_lawan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dpp` decimal(20,2) DEFAULT NULL,
  `ppn` decimal(20,2) DEFAULT NULL,
  `ppnbm` decimal(20,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Draft',
  `file_faktur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `efakturs_nomor_faktur_index` (`nomor_faktur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.efakturs: ~0 rows (approximately)

-- Dumping structure for table apyrent.email_domains
CREATE TABLE IF NOT EXISTS `email_domains` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_domain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expired_date` date DEFAULT NULL,
  `email_aktif` bigint NOT NULL DEFAULT '0',
  `dns_terkelola` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.email_domains: ~0 rows (approximately)

-- Dumping structure for table apyrent.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table apyrent.gps
CREATE TABLE IF NOT EXISTS `gps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama_gps` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `nama_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bengkel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_bengkel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gps_user_id_foreign` (`user_id`),
  CONSTRAINT `gps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.gps: ~10 rows (approximately)
INSERT INTO `gps` (`id`, `user_id`, `nama_gps`, `alamat`, `nama_marketing`, `kontak_marketing`, `nama_bengkel`, `kontak_bengkel`, `created_at`, `updated_at`) VALUES
	(1, 1, 'GPS Tracker Pro', 'Jl. Teknologi No. 1, Jakarta', 'Marketing 1', '08976027251', 'Bengkel GPS 1', '08643130915', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(2, 1, 'Teltonika', 'Jl. Teknologi No. 2, Jakarta', 'Marketing 2', '08771711722', 'Bengkel GPS 2', '08529436821', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(3, 1, 'Queclink', 'Jl. Teknologi No. 3, Jakarta', 'Marketing 3', '08647127584', 'Bengkel GPS 3', '08344370882', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(4, 1, 'Concox', 'Jl. Teknologi No. 4, Jakarta', 'Marketing 4', '08278620022', 'Bengkel GPS 4', '08265860008', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(5, 1, 'Ruptela', 'Jl. Teknologi No. 5, Jakarta', 'Marketing 5', '08510811619', 'Bengkel GPS 5', '08948345574', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(6, 1, 'Coban', 'Jl. Teknologi No. 6, Jakarta', 'Marketing 6', '08298543124', 'Bengkel GPS 6', '08901904565', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(7, 1, 'Gosafe', 'Jl. Teknologi No. 7, Jakarta', 'Marketing 7', '08908460176', 'Bengkel GPS 7', '08359849271', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(8, 1, 'Jointech', 'Jl. Teknologi No. 8, Jakarta', 'Marketing 8', '08150507809', 'Bengkel GPS 8', '08556382799', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(9, 1, 'Meitrack', 'Jl. Teknologi No. 9, Jakarta', 'Marketing 9', '08352458522', 'Bengkel GPS 9', '08838605207', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(10, 1, 'Sinotrack', 'Jl. Teknologi No. 10, Jakarta', 'Marketing 10', '08532683451', 'Bengkel GPS 10', '08196267585', '2026-12-17 15:57:05', '2026-12-17 15:57:05');

-- Dumping structure for table apyrent.gps_kendaraan
CREATE TABLE IF NOT EXISTS `gps_kendaraan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pembayaran_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `gps_id` bigint unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_gps` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `tanggal_pasang` date NOT NULL,
  `tanggal_habis` date NOT NULL,
  `biaya_sewa` bigint NOT NULL DEFAULT '0',
  `durasi_bulan` bigint NOT NULL DEFAULT '0',
  `status_sewa` enum('aktif','expired','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `bukti_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `persetujuan` enum('Pending','Diajukan ke Pembayaran','Disetujui','Ditolak','Ditolak Pembayaran') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gps_kendaraan_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `gps_kendaraan_gps_id_foreign` (`gps_id`),
  KEY `gps_kendaraan_purchase_order_id_foreign` (`purchase_order_id`),
  CONSTRAINT `gps_kendaraan_gps_id_foreign` FOREIGN KEY (`gps_id`) REFERENCES `gps` (`id`) ON DELETE CASCADE,
  CONSTRAINT `gps_kendaraan_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `gps_kendaraan_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.gps_kendaraan: ~50 rows (approximately)
INSERT INTO `gps_kendaraan` (`id`, `pembayaran_id`, `purchase_order_id`, `kendaraan_id`, `gps_id`, `type`, `status_gps`, `tanggal_pasang`, `tanggal_habis`, `biaya_sewa`, `durasi_bulan`, `status_sewa`, `bukti_bayar`, `keterangan`, `nama_bank`, `no_rekening`, `nama_pemilik`, `persetujuan`, `tanggal_bayar`, `tanggal_buat`, `created_at`, `updated_at`) VALUES
	(1, NULL, NULL, 1, 1, 'OBD', 'aktif', '2026-07-17', '2028-05-17', 200000, 22, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(2, NULL, NULL, 2, 2, 'Hardwire', 'aktif', '2026-06-17', '2027-12-17', 100000, 18, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(3, NULL, NULL, 3, 3, 'Magnetic', 'nonaktif', '2025-12-17', '2026-07-17', 200000, 7, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(4, NULL, NULL, 4, 4, '4G LTE', 'nonaktif', '2025-08-17', '2026-02-17', 400000, 6, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(5, NULL, NULL, 5, 5, 'Solar', 'aktif', '2026-11-17', '2027-12-17', 400000, 13, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(6, NULL, NULL, 6, 6, 'OBD', 'aktif', '2026-10-17', '2028-09-17', 100000, 23, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(7, NULL, NULL, 7, 7, 'Hardwire', 'aktif', '2026-01-17', '2027-10-17', 400000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(8, NULL, NULL, 8, 8, 'Magnetic', 'aktif', '2025-09-17', '2027-05-17', 400000, 20, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(9, NULL, NULL, 9, 9, '4G LTE', 'nonaktif', '2026-04-17', '2026-10-17', 200000, 6, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(10, NULL, NULL, 10, 10, 'Solar', 'aktif', '2026-11-17', '2028-03-17', 200000, 16, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(11, NULL, NULL, 11, 1, 'OBD', 'aktif', '2026-03-17', '2028-01-17', 100000, 22, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(12, NULL, NULL, 12, 2, 'Hardwire', 'nonaktif', '2025-08-17', '2026-03-17', 100000, 7, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(13, NULL, NULL, 13, 3, 'Magnetic', 'nonaktif', '2026-06-17', '2026-12-17', 400000, 6, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(14, NULL, NULL, 14, 4, '4G LTE', 'aktif', '2026-08-17', '2028-02-17', 300000, 18, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(15, NULL, NULL, 15, 5, 'Solar', 'nonaktif', '2025-06-17', '2026-01-17', 500000, 7, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(16, NULL, NULL, 16, 6, 'OBD', 'nonaktif', '2025-12-17', '2026-12-17', 300000, 12, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(17, NULL, NULL, 17, 7, 'Hardwire', 'nonaktif', '2025-10-17', '2026-04-17', 200000, 6, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(18, NULL, NULL, 18, 8, 'Magnetic', 'aktif', '2026-01-17', '2027-01-17', 400000, 12, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(19, NULL, NULL, 19, 9, '4G LTE', 'aktif', '2026-09-17', '2027-06-17', 200000, 9, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(20, NULL, NULL, 20, 10, 'Solar', 'aktif', '2026-10-17', '2027-05-17', 100000, 7, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(21, NULL, NULL, 21, 1, 'OBD', 'aktif', '2026-05-17', '2028-02-17', 500000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(22, NULL, NULL, 22, 2, 'Hardwire', 'nonaktif', '2025-07-17', '2026-01-17', 300000, 6, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(23, NULL, NULL, 23, 3, 'Magnetic', 'aktif', '2026-07-17', '2027-06-17', 400000, 11, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(24, NULL, NULL, 24, 4, '4G LTE', 'aktif', '2026-09-17', '2028-01-17', 300000, 16, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(25, NULL, NULL, 25, 5, 'Solar', 'nonaktif', '2025-06-17', '2026-06-17', 100000, 12, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(26, NULL, NULL, 26, 6, 'OBD', 'aktif', '2026-07-17', '2027-12-17', 300000, 17, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(27, NULL, NULL, 27, 7, 'Hardwire', 'nonaktif', '2026-01-17', '2026-09-17', 200000, 8, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(28, NULL, NULL, 28, 8, 'Magnetic', 'aktif', '2026-03-17', '2027-03-17', 100000, 12, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(29, NULL, NULL, 29, 9, '4G LTE', 'aktif', '2026-05-17', '2027-11-17', 300000, 18, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(30, NULL, NULL, 30, 10, 'Solar', 'aktif', '2026-04-17', '2027-10-17', 300000, 18, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(31, NULL, NULL, 31, 1, 'OBD', 'aktif', '2026-08-17', '2027-06-17', 500000, 10, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(32, NULL, NULL, 32, 2, 'Hardwire', 'aktif', '2026-08-17', '2028-01-17', 400000, 17, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(33, NULL, NULL, 33, 3, 'Magnetic', 'aktif', '2026-04-17', '2027-11-17', 500000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(34, NULL, NULL, 34, 4, '4G LTE', 'aktif', '2026-09-17', '2028-09-17', 500000, 24, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(35, NULL, NULL, 35, 5, 'Solar', 'aktif', '2026-06-17', '2027-03-17', 400000, 9, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(36, NULL, NULL, 36, 6, 'OBD', 'aktif', '2026-06-17', '2027-10-17', 200000, 16, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(37, NULL, NULL, 37, 7, 'Hardwire', 'nonaktif', '2025-09-17', '2026-09-17', 400000, 12, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(38, NULL, NULL, 38, 8, 'Magnetic', 'aktif', '2025-12-17', '2027-10-17', 500000, 22, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(39, NULL, NULL, 39, 9, '4G LTE', 'aktif', '2026-07-17', '2028-02-17', 400000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(40, NULL, NULL, 40, 10, 'Solar', 'aktif', '2026-10-17', '2028-05-17', 400000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(41, NULL, NULL, 41, 1, 'OBD', 'aktif', '2026-05-17', '2028-01-17', 300000, 20, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(42, NULL, NULL, 42, 2, 'Hardwire', 'nonaktif', '2025-10-17', '2026-10-17', 500000, 12, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(43, NULL, NULL, 43, 3, 'Magnetic', 'aktif', '2025-12-17', '2027-11-17', 300000, 23, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(44, NULL, NULL, 44, 4, '4G LTE', 'aktif', '2025-10-17', '2027-07-17', 300000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(45, NULL, NULL, 45, 5, 'Solar', 'nonaktif', '2026-05-17', '2026-11-17', 300000, 6, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(46, NULL, NULL, 46, 6, 'OBD', 'aktif', '2026-04-17', '2027-11-17', 300000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(47, NULL, NULL, 47, 7, 'Hardwire', 'nonaktif', '2025-07-17', '2026-06-17', 100000, 11, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(48, NULL, NULL, 48, 8, 'Magnetic', 'aktif', '2026-09-17', '2028-06-17', 400000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(49, NULL, NULL, 49, 9, '4G LTE', 'aktif', '2026-05-17', '2028-03-17', 400000, 22, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(50, NULL, NULL, 50, 10, 'Solar', 'aktif', '2026-10-17', '2027-08-17', 300000, 10, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05');

-- Dumping structure for table apyrent.gps_kendaraan_histories
CREATE TABLE IF NOT EXISTS `gps_kendaraan_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gps_kendaraan_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `gps_id` bigint unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_gps` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pasang` date NOT NULL,
  `tanggal_habis` date NOT NULL,
  `biaya_sewa` bigint NOT NULL,
  `durasi_bulan` bigint NOT NULL,
  `status_sewa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bukti_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gps_kendaraan_histories_gps_kendaraan_id_foreign` (`gps_kendaraan_id`),
  KEY `gps_kendaraan_histories_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `gps_kendaraan_histories_gps_id_foreign` (`gps_id`),
  CONSTRAINT `gps_kendaraan_histories_gps_id_foreign` FOREIGN KEY (`gps_id`) REFERENCES `gps` (`id`) ON DELETE CASCADE,
  CONSTRAINT `gps_kendaraan_histories_gps_kendaraan_id_foreign` FOREIGN KEY (`gps_kendaraan_id`) REFERENCES `gps_kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `gps_kendaraan_histories_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.gps_kendaraan_histories: ~0 rows (approximately)

-- Dumping structure for table apyrent.hak_hukums
CREATE TABLE IF NOT EXISTS `hak_hukums` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jenis_akses` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerima_akses` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_hak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_akses` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.hak_hukums: ~0 rows (approximately)

-- Dumping structure for table apyrent.helpdesk_supports
CREATE TABLE IF NOT EXISTS `helpdesk_supports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_tiket` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `departemen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `masalah` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prioritas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teknisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_respon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.helpdesk_supports: ~0 rows (approximately)

-- Dumping structure for table apyrent.hrd_files
CREATE TABLE IF NOT EXISTS `hrd_files` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.hrd_files: ~0 rows (approximately)

-- Dumping structure for table apyrent.hutang_vendors
CREATE TABLE IF NOT EXISTS `hutang_vendors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `dibayar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `sisa` decimal(15,2) NOT NULL DEFAULT '0.00',
  `jatuh_tempo` date NOT NULL,
  `status` enum('lunas','belum_lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_lunas',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.hutang_vendors: ~0 rows (approximately)

-- Dumping structure for table apyrent.induk_assets
CREATE TABLE IF NOT EXISTS `induk_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_perolehan` date NOT NULL,
  `harga_perolehan` bigint NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `umur_ekonomis` bigint NOT NULL,
  `metode_penyusutan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `induk_assets_kode_aset_unique` (`kode_aset`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.induk_assets: ~0 rows (approximately)

-- Dumping structure for table apyrent.induk_proyeks
CREATE TABLE IF NOT EXISTS `induk_proyeks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `klien_vendor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mulai` date NOT NULL,
  `target_selesai` date NOT NULL,
  `progres` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0%',
  `nilai_proyek` bigint NOT NULL DEFAULT '0',
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `induk_proyeks_kode_unique` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.induk_proyeks: ~0 rows (approximately)

-- Dumping structure for table apyrent.invoices
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penawaran_id` bigint unsigned DEFAULT NULL,
  `kontrak_id` bigint unsigned DEFAULT NULL,
  `kendaraan_id` bigint unsigned DEFAULT NULL,
  `type` enum('perorangan','perusahaan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'perorangan',
  `invoice_no` text COLLATE utf8mb4_unicode_ci,
  `order_no` text COLLATE utf8mb4_unicode_ci,
  `no_rental` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_name` text COLLATE utf8mb4_unicode_ci,
  `customer_address` text COLLATE utf8mb4_unicode_ci,
  `contact_person` text COLLATE utf8mb4_unicode_ci,
  `telephone` text COLLATE utf8mb4_unicode_ci,
  `email` text COLLATE utf8mb4_unicode_ci,
  `satuan` text COLLATE utf8mb4_unicode_ci,
  `invoice_date` date DEFAULT NULL,
  `pengirim` text COLLATE utf8mb4_unicode_ci,
  `staff` text COLLATE utf8mb4_unicode_ci,
  `name_staff` text COLLATE utf8mb4_unicode_ci,
  `ttd_staff` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direktur` text COLLATE utf8mb4_unicode_ci,
  `name_direktur` text COLLATE utf8mb4_unicode_ci,
  `ttd_direktur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','partial','overdue','lunas') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_email_sent_at` timestamp NULL DEFAULT NULL,
  `payment_status` enum('unpaid','paid','partial') COLLATE utf8mb4_unicode_ci DEFAULT 'unpaid',
  `ppn` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph` decimal(15,2) NOT NULL DEFAULT '0.00',
  `nama_bank_ppn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening_ppn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pemilik_ppn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoices_penawaran_id_foreign` (`penawaran_id`),
  KEY `invoices_kontrak_id_foreign` (`kontrak_id`),
  KEY `invoices_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `invoices_no_rental_index` (`no_rental`),
  CONSTRAINT `invoices_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `invoices_kontrak_id_foreign` FOREIGN KEY (`kontrak_id`) REFERENCES `inv_kontraks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `invoices_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.invoices: ~0 rows (approximately)
INSERT INTO `invoices` (`id`, `penawaran_id`, `kontrak_id`, `kendaraan_id`, `type`, `invoice_no`, `order_no`, `no_rental`, `customer_name`, `customer_address`, `contact_person`, `telephone`, `email`, `satuan`, `invoice_date`, `pengirim`, `staff`, `name_staff`, `ttd_staff`, `direktur`, `name_direktur`, `ttd_direktur`, `status`, `last_email_sent_at`, `payment_status`, `ppn`, `pph`, `nama_bank_ppn`, `no_rekening_ppn`, `nama_pemilik_ppn`, `total`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 1, 'perusahaan', 'INV/2024/001', 'ORD/2024/001', NULL, 'PT Maju Jaya', 'Jl. Sudirman No. 123, Jakarta Pusat', 'Budiman', '081234567890', 'budiman@majujaya.com', 'bulan', '2026-11-27', 'PT Rental Sejahtera', 'Manajer Operasional', 'Ahmad Yani', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', NULL, 'partial', NULL, 'unpaid', 11.00, 2.00, NULL, NULL, NULL, 15000000.00, '2026-11-27 15:57:05', '2026-11-27 15:57:05'),
	(2, 2, 2, 2, 'perorangan', 'INV/2024/002', 'ORD/2024/002', NULL, 'Anton Wijaya', 'Jl. Gatot Subroto No. 45, Jakarta Selatan', 'Anton Wijaya', '087654321098', 'anton.wijaya@gmail.com', 'bulan', '2026-12-12', 'PT Rental Sejahtera', 'Staf Administrasi', 'Dewi Kartika', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', NULL, 'lunas', NULL, 'paid', 11.00, 0.00, NULL, NULL, NULL, 8500000.00, '2026-12-12 15:57:05', '2026-12-15 15:57:05');

-- Dumping structure for table apyrent.invoice_kendaraans
CREATE TABLE IF NOT EXISTS `invoice_kendaraans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_kendaraans_invoice_id_kendaraan_id_unique` (`invoice_id`,`kendaraan_id`),
  KEY `invoice_kendaraans_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `invoice_kendaraans_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_kendaraans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.invoice_kendaraans: ~0 rows (approximately)

-- Dumping structure for table apyrent.invoice_kontraks
CREATE TABLE IF NOT EXISTS `invoice_kontraks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `kontrak_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_kontraks_invoice_id_kontrak_id_unique` (`invoice_id`,`kontrak_id`),
  KEY `invoice_kontraks_kontrak_id_foreign` (`kontrak_id`),
  CONSTRAINT `invoice_kontraks_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_kontraks_kontrak_id_foreign` FOREIGN KEY (`kontrak_id`) REFERENCES `inv_kontraks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.invoice_kontraks: ~0 rows (approximately)

-- Dumping structure for table apyrent.invoice_payments
CREATE TABLE IF NOT EXISTS `invoice_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `method` text COLLATE utf8mb4_unicode_ci,
  `transaction_id` text COLLATE utf8mb4_unicode_ci,
  `file_pembayaran` text COLLATE utf8mb4_unicode_ci,
  `file_pembayaran_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment` text COLLATE utf8mb4_unicode_ci,
  `status` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_payments_invoice_id_foreign` (`invoice_id`),
  CONSTRAINT `invoice_payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.invoice_payments: ~0 rows (approximately)

-- Dumping structure for table apyrent.invoice_penawarans
CREATE TABLE IF NOT EXISTS `invoice_penawarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `penawaran_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_penawarans_invoice_id_penawaran_id_unique` (`invoice_id`,`penawaran_id`),
  KEY `invoice_penawarans_penawaran_id_foreign` (`penawaran_id`),
  CONSTRAINT `invoice_penawarans_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_penawarans_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.invoice_penawarans: ~0 rows (approximately)

-- Dumping structure for table apyrent.invoice_periodes
CREATE TABLE IF NOT EXISTS `invoice_periodes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `periode_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_periodes_invoice_id_foreign` (`invoice_id`),
  CONSTRAINT `invoice_periodes_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.invoice_periodes: ~3 rows (approximately)
INSERT INTO `invoice_periodes` (`id`, `invoice_id`, `periode_name`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
	(1, 1, NULL, '2026-11-27', '2026-12-27', 'active', '2026-11-27 15:57:05', '2026-11-27 15:57:05'),
	(2, 1, NULL, '2026-12-27', '2027-01-27', 'active', '2026-11-27 15:57:05', '2026-11-27 15:57:05'),
	(3, 2, NULL, '2026-12-12', '2027-01-12', 'active', '2026-12-12 15:57:05', '2026-12-12 15:57:05');

-- Dumping structure for table apyrent.invoice_remaks
CREATE TABLE IF NOT EXISTS `invoice_remaks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `periode_id` bigint unsigned DEFAULT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `qty` int unsigned DEFAULT '1',
  `price` decimal(15,2) DEFAULT '0.00',
  `subtotal` decimal(15,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_remaks_invoice_id_foreign` (`invoice_id`),
  KEY `invoice_remaks_periode_id_foreign` (`periode_id`),
  CONSTRAINT `invoice_remaks_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_remaks_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `invoice_periodes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.invoice_remaks: ~5 rows (approximately)
INSERT INTO `invoice_remaks` (`id`, `invoice_id`, `periode_id`, `item_name`, `description`, `qty`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 'Toyota Avanza AA 1011 BE', NULL, 1, 7500000.00, 7500000.00, '2026-11-27 15:57:05', '2026-11-27 15:57:05'),
	(2, 1, 1, 'Toyota Innova AB 1022 CF', NULL, 1, 7500000.00, 7500000.00, '2026-11-27 15:57:05', '2026-11-27 15:57:05'),
	(3, 1, 2, 'Toyota Avanza AA 1011 BE', NULL, 1, 7500000.00, 7500000.00, '2026-11-27 15:57:05', '2026-11-27 15:57:05'),
	(4, 1, 2, 'Toyota Innova AB 1022 CF', NULL, 1, 7500000.00, 7500000.00, '2026-11-27 15:57:05', '2026-11-27 15:57:05'),
	(5, 2, 3, 'Toyota Rush AD 1033 DG', NULL, 1, 8500000.00, 8500000.00, '2026-12-12 15:57:05', '2026-12-12 15:57:05');

-- Dumping structure for table apyrent.inv_kontraks
CREATE TABLE IF NOT EXISTS `inv_kontraks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penawaran_id` bigint unsigned DEFAULT NULL,
  `no_rental` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_kontrak` text COLLATE utf8mb4_unicode_ci,
  `tanggal_kontrak` date DEFAULT NULL,
  `perjanjian_pembayaran` date DEFAULT NULL,
  `durasi_value` int unsigned DEFAULT NULL,
  `durasi_satuan` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `pihak_pertama` text COLLATE utf8mb4_unicode_ci,
  `contact_pertama` text COLLATE utf8mb4_unicode_ci,
  `pihak_kedua` text COLLATE utf8mb4_unicode_ci,
  `contact_kedua` text COLLATE utf8mb4_unicode_ci,
  `perwakilan_pihak_kedua` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan_pihak_kedua` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_ktp_kedua` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_kedua` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_kedua` text COLLATE utf8mb4_unicode_ci,
  `file_kontrak` text COLLATE utf8mb4_unicode_ci,
  `file_attachments` json DEFAULT NULL,
  `file_persyaratan` text COLLATE utf8mb4_unicode_ci,
  `file_draft` text COLLATE utf8mb4_unicode_ci,
  `ketentuan_asuransi` json DEFAULT NULL,
  `pasal_ketentuan` json DEFAULT NULL,
  `ketentuan_id` longtext COLLATE utf8mb4_unicode_ci,
  `ketentuan_en` longtext COLLATE utf8mb4_unicode_ci,
  `status` enum('dibuat','pending','approved','active','rejected','expired','completed','terminated','selesai-belum lunas') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inv_kontraks_penawaran_id_foreign` (`penawaran_id`),
  KEY `inv_kontraks_no_rental_index` (`no_rental`),
  CONSTRAINT `inv_kontraks_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.inv_kontraks: ~0 rows (approximately)
INSERT INTO `inv_kontraks` (`id`, `penawaran_id`, `no_rental`, `no_kontrak`, `tanggal_kontrak`, `perjanjian_pembayaran`, `durasi_value`, `durasi_satuan`, `tanggal_selesai`, `pihak_pertama`, `contact_pertama`, `pihak_kedua`, `contact_kedua`, `perwakilan_pihak_kedua`, `jabatan_pihak_kedua`, `no_ktp_kedua`, `email_kedua`, `jenis_pelanggan`, `alamat_kedua`, `file_kontrak`, `file_attachments`, `file_persyaratan`, `file_draft`, `ketentuan_asuransi`, `pasal_ketentuan`, `ketentuan_id`, `ketentuan_en`, `status`, `created_at`, `updated_at`) VALUES
	(1, 1, NULL, 'KTR/2024/001', '2026-11-22', '2026-12-22', NULL, NULL, NULL, 'PT Rental Sejahtera', '021-1234567', 'PT Maju Jaya', '081234567890', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2026-11-22 15:57:05', '2026-11-22 15:57:05'),
	(2, 2, NULL, 'KTR/2024/002', '2026-12-07', '2027-01-07', NULL, NULL, NULL, 'PT Rental Sejahtera', '021-1234567', 'Anton Wijaya', '087654321098', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2026-12-07 15:57:05', '2026-12-07 15:57:05');

-- Dumping structure for table apyrent.inv_penawarans
CREATE TABLE IF NOT EXISTS `inv_penawarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_rental` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_penawaran` text COLLATE utf8mb4_unicode_ci,
  `tanggal_penawaran` date DEFAULT NULL,
  `kepada` text COLLATE utf8mb4_unicode_ci,
  `up` text COLLATE utf8mb4_unicode_ci,
  `perihal` text COLLATE utf8mb4_unicode_ci,
  `customer_name` text COLLATE utf8mb4_unicode_ci,
  `contact_person` text COLLATE utf8mb4_unicode_ci,
  `email_person` text COLLATE utf8mb4_unicode_ci,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_ktp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_pelanggan` text COLLATE utf8mb4_unicode_ci,
  `pengirim` text COLLATE utf8mb4_unicode_ci,
  `periode` int unsigned DEFAULT NULL,
  `periode_satuan` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bulan',
  `staff` text COLLATE utf8mb4_unicode_ci,
  `name_staff` text COLLATE utf8mb4_unicode_ci,
  `ttd_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direktur` text COLLATE utf8mb4_unicode_ci,
  `name_direktur` text COLLATE utf8mb4_unicode_ci,
  `status` enum('dibuat','pending','approved','active','rejected','expired','completed','terminated') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `total` text COLLATE utf8mb4_unicode_ci,
  `grand_total` decimal(15,2) DEFAULT NULL,
  `file_penawaran` text COLLATE utf8mb4_unicode_ci,
  `ketentuan` json DEFAULT NULL,
  `file_persyaratan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inv_penawarans_no_rental_index` (`no_rental`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.inv_penawarans: ~0 rows (approximately)
INSERT INTO `inv_penawarans` (`id`, `no_rental`, `no_penawaran`, `tanggal_penawaran`, `kepada`, `up`, `perihal`, `customer_name`, `contact_person`, `email_person`, `alamat`, `no_ktp`, `jenis_pelanggan`, `pengirim`, `periode`, `periode_satuan`, `staff`, `name_staff`, `ttd_image`, `direktur`, `name_direktur`, `status`, `total`, `grand_total`, `file_penawaran`, `ketentuan`, `file_persyaratan`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'PNW/2024/001', '2026-11-17', 'PT Maju Jaya', 'Bapak Budiman', 'Penawaran Sewa Kendaraan', 'PT Maju Jaya', 'Budiman - 081234567890', NULL, NULL, NULL, NULL, 'PT Rental Sejahtera', 12, 'bulan', 'Manajer Operasional', 'Ahmad Yani', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', 'approved', '15000000', NULL, NULL, NULL, NULL, '2026-11-17 15:57:05', '2026-11-19 15:57:05'),
	(2, NULL, 'PNW/2024/002', '2026-12-02', 'Bapak Anton Wijaya', 'Bapak Anton', 'Penawaran Sewa Kendaraan Pribadi', 'Anton Wijaya', 'Anton - 087654321098', NULL, NULL, NULL, NULL, 'PT Rental Sejahtera', 6, 'bulan', 'Staf Administrasi', 'Dewi Kartika', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', 'approved', '8500000', NULL, NULL, NULL, NULL, '2026-12-02 15:57:05', '2026-12-04 15:57:05');

-- Dumping structure for table apyrent.inv_penawaran_items
CREATE TABLE IF NOT EXISTS `inv_penawaran_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penawaran_id` bigint unsigned DEFAULT NULL,
  `rental_id` bigint unsigned DEFAULT NULL,
  `kendaraan_id` bigint unsigned DEFAULT NULL,
  `qty` int unsigned DEFAULT '1',
  `tahun_unit` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(15,2) DEFAULT '0.00',
  `durasi` int unsigned DEFAULT '1',
  `satuan_durasi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inv_penawaran_items_penawaran_id_foreign` (`penawaran_id`),
  KEY `inv_penawaran_items_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `inv_penawaran_items_rental_id_foreign` (`rental_id`),
  CONSTRAINT `inv_penawaran_items_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inv_penawaran_items_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inv_penawaran_items_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.inv_penawaran_items: ~0 rows (approximately)

-- Dumping structure for table apyrent.inv_summaries
CREATE TABLE IF NOT EXISTS `inv_summaries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penawaran_id` bigint unsigned DEFAULT NULL,
  `kontrak_id` bigint unsigned DEFAULT NULL,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `periode_count` tinyint unsigned NOT NULL DEFAULT '1',
  `type` text COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(15,2) DEFAULT '0.00',
  `paid_amount` decimal(15,2) DEFAULT '0.00',
  `remaining_amount` decimal(15,2) DEFAULT '0.00',
  `payment_status` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inv_summaries_penawaran_id_foreign` (`penawaran_id`),
  KEY `inv_summaries_kontrak_id_foreign` (`kontrak_id`),
  KEY `inv_summaries_invoice_id_foreign` (`invoice_id`),
  CONSTRAINT `inv_summaries_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inv_summaries_kontrak_id_foreign` FOREIGN KEY (`kontrak_id`) REFERENCES `inv_kontraks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inv_summaries_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.inv_summaries: ~2 rows (approximately)
INSERT INTO `inv_summaries` (`id`, `penawaran_id`, `kontrak_id`, `invoice_id`, `periode_count`, `type`, `total_amount`, `paid_amount`, `remaining_amount`, `payment_status`, `created_at`, `updated_at`) VALUES
	(1, NULL, NULL, NULL, 1, 'perusahaan', 15000000.00, 7500000.00, 7500000.00, 'partial', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(2, NULL, NULL, NULL, 1, 'perorangan', 8500000.00, 8500000.00, 0.00, 'lunas', '2026-12-10 15:57:05', '2026-12-10 15:57:05');

-- Dumping structure for table apyrent.itasset_management
CREATE TABLE IF NOT EXISTS `itasset_management` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengguna` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_beli` year NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.itasset_management: ~0 rows (approximately)

-- Dumping structure for table apyrent.jenis
CREATE TABLE IF NOT EXISTS `jenis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama_jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jenis_user_id_foreign` (`user_id`),
  CONSTRAINT `jenis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.jenis: ~9 rows (approximately)
INSERT INTO `jenis` (`id`, `user_id`, `nama_jenis`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Mobil SUV', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(2, 1, 'Mobil MPV', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(3, 1, 'Mobil Sedan', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(4, 1, 'Pickup', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(5, 1, 'Truck', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(6, 1, 'Bus Pariwisata', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(7, 1, 'Toyota Avanza - Test', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(8, 1, 'Daihatsu Xenia - Test', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(9, 1, 'Suzuki Ertiga - Test', '2026-12-17 15:57:05', '2026-12-17 15:57:05');

-- Dumping structure for table apyrent.jenis_asuransi
CREATE TABLE IF NOT EXISTS `jenis_asuransi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.jenis_asuransi: ~0 rows (approximately)

-- Dumping structure for table apyrent.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.jobs: ~0 rows (approximately)

-- Dumping structure for table apyrent.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` bigint NOT NULL,
  `Pending_jobs` bigint NOT NULL,
  `failed_jobs` bigint NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` bigint DEFAULT NULL,
  `created_at` bigint NOT NULL,
  `finished_at` bigint DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.job_batches: ~0 rows (approximately)

-- Dumping structure for table apyrent.kampanyes
CREATE TABLE IF NOT EXISTS `kampanyes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kampanye` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kampanye` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_kampanye` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_segment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_akhir` date NOT NULL,
  `subjek_pesan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_pesan_ringkas` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dijadwalkan',
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kampanyes_id_kampanye_unique` (`id_kampanye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.kampanyes: ~0 rows (approximately)

-- Dumping structure for table apyrent.kehilangans
CREATE TABLE IF NOT EXISTS `kehilangans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `kendaraan_nopol` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kendaraan_merk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kendaraan_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kendaraan_warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kendaraan_tahun` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('sementara','permanen','ditemukan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sementara',
  `tanggal` date NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `lokasi_kejadian` text COLLATE utf8mb4_unicode_ci,
  `pelanggan_id` bigint unsigned DEFAULT NULL,
  `pengurus` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `informasi_gps` text COLLATE utf8mb4_unicode_ci,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kehilangans_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `kehilangans_pelanggan_id_foreign` (`pelanggan_id`),
  CONSTRAINT `kehilangans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kehilangans_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `member` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.kehilangans: ~0 rows (approximately)

-- Dumping structure for table apyrent.kendaraan
CREATE TABLE IF NOT EXISTS `kendaraan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned DEFAULT NULL,
  `jenis_id` bigint unsigned NOT NULL,
  `nopol` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_masalah` text COLLATE utf8mb4_unicode_ci,
  `catatan_masalah` text COLLATE utf8mb4_unicode_ci,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `merk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_pembuatan` year DEFAULT NULL,
  `tahun_perakitan` year DEFAULT NULL,
  `isi_silinder` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rangka` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_mesin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_bpkb` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna_tnkb` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahan_bakar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_urut_pendaftaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_sewa_per_hari` bigint NOT NULL DEFAULT '0',
  `harga_sewa_per_bulan` bigint NOT NULL DEFAULT '0',
  `batas_biaya` bigint NOT NULL DEFAULT '0',
  `dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masa_berlaku` date DEFAULT NULL,
  `kilometer_sekarang` bigint NOT NULL DEFAULT '0',
  `limit_km_service` bigint NOT NULL DEFAULT '0',
  `limit_biaya_bulanan_service` bigint NOT NULL DEFAULT '0',
  `limit_biaya_tahunan_service` bigint NOT NULL DEFAULT '0',
  `km_terakhir_service` bigint NOT NULL DEFAULT '0',
  `tanggal_terakhir_service` date DEFAULT NULL,
  `status_service` enum('aman','service') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aman',
  `status_kendaraan` enum('tersedia','disewa','service','bermasalah','hilang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kendaraan_user_id_foreign` (`user_id`),
  KEY `kendaraan_jenis_id_foreign` (`jenis_id`),
  KEY `kendaraan_member_id_foreign` (`member_id`),
  CONSTRAINT `kendaraan_jenis_id_foreign` FOREIGN KEY (`jenis_id`) REFERENCES `jenis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kendaraan_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kendaraan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.kendaraan: ~53 rows (approximately)
INSERT INTO `kendaraan` (`id`, `user_id`, `member_id`, `jenis_id`, `nopol`, `foto`, `foto_masalah`, `catatan_masalah`, `nama_pemilik`, `alamat`, `merk`, `tahun_pembuatan`, `tahun_perakitan`, `isi_silinder`, `warna`, `no_rangka`, `no_mesin`, `no_bpkb`, `warna_tnkb`, `bahan_bakar`, `kode_lokasi`, `no_urut_pendaftaran`, `harga_sewa_per_hari`, `harga_sewa_per_bulan`, `batas_biaya`, `dokumen`, `masa_berlaku`, `kilometer_sekarang`, `limit_km_service`, `limit_biaya_bulanan_service`, `limit_biaya_tahunan_service`, `km_terakhir_service`, `tanggal_terakhir_service`, `status_service`, `status_kendaraan`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 1, NULL, 1, 'AA 1011 BE', NULL, NULL, NULL, 'Pemilik Kendaraan 1', 'Wonosobo', 'Toyota Avanza', '2020', '2020', '1500 CC', 'Hitam', 'NRFC5E3E437C60E', 'NMEAA566D8', 'BPKB000001', 'Hitam', 'Pertalite', 'AA', '001234', 347000, 58000, 965000, NULL, '2027-05-17', 36952, 5000, 0, 0, 33133, '2025-12-17', 'aman', 'tersedia', '2026-01-27 07:01:33', '2026-01-27 07:01:33', NULL),
	(2, 1, NULL, 2, 'AB 1022 CF', NULL, NULL, NULL, 'Pemilik Kendaraan 2', 'Magelang', 'Toyota Innova', '2024', '2024', '1500 CC', 'Putih', 'NR347D8BAA75F0E', 'NMA267766B', 'BPKB000002', 'Hitam', 'Pertamax', 'AB', '002468', 361000, 69000, 1654000, NULL, '2028-09-17', 36886, 5000, 0, 0, 29759, '2026-05-17', 'service', 'disewa', '2026-02-10 09:42:07', '2026-02-10 09:42:07', NULL),
	(3, 1, NULL, 3, 'AD 1033 DG', NULL, NULL, NULL, 'Pemilik Kendaraan 3', 'Purworejo', 'Toyota Rush', '2022', '2022', '1000 CC', 'Silver', 'NR05BCAB37A5B5E', 'NM7DA12124', 'BPKB000003', 'Hitam', 'Solar', 'AD', '003702', 443000, 60000, 1437000, NULL, '2026-10-17', 45309, 5000, 0, 0, 41272, '2026-09-17', 'aman', 'service', '2026-03-30 01:18:07', '2026-03-30 01:18:07', NULL),
	(4, 1, NULL, 1, 'AE 1044 EH', NULL, NULL, NULL, 'Pemilik Kendaraan 4', 'Kebumen', 'Toyota Fortuner', '2018', '2018', '500 CC', 'Merah', 'NRD9F1155CE77F7', 'NM96142E2A', 'BPKB000004', 'Hitam', 'Pertamax Turbo', 'AE', '004936', 371000, 38000, 848000, NULL, '2027-08-17', 19772, 5000, 0, 0, 18687, '2026-06-17', 'service', 'bermasalah', '2026-04-15 03:06:47', '2026-04-15 03:06:47', NULL),
	(5, 1, NULL, 2, 'AG 1055 FI', NULL, NULL, NULL, 'Pemilik Kendaraan 5', 'Purwokerto', 'Toyota Calya', '2023', '2023', '500 CC', 'Biru', 'NRC2DBC1270E648', 'NMCABF6A7D', 'BPKB000005', 'Hitam', 'Pertalite', 'AG', '006170', 310000, 33000, 1860000, NULL, '2028-07-17', 9081, 5000, 0, 0, 5243, '2026-07-17', 'aman', 'tersedia', '2026-05-03 07:23:02', '2026-05-03 07:23:02', NULL),
	(6, 1, NULL, 3, 'AA 1066 GJ', NULL, NULL, NULL, 'Pemilik Kendaraan 6', 'Temanggung', 'Honda Brio', '2021', '2021', '500 CC', 'Abu-abu', 'NRD5527EB4A669D', 'NM787F80E0', 'BPKB000006', 'Hitam', 'Pertamax', 'AA', '007404', 236000, 47000, 1404000, NULL, '2027-10-17', 37825, 5000, 0, 0, 30019, '2026-01-17', 'service', 'disewa', '2026-06-20 03:15:34', '2026-06-20 03:15:34', NULL),
	(7, 1, NULL, 1, 'AB 1077 HK', NULL, NULL, NULL, 'Pemilik Kendaraan 7', 'Kendal', 'Honda Mobilio', '2022', '2022', '1500 CC', 'Coklat', 'NRF6B081BFC804D', 'NM238F09D0', 'BPKB000007', 'Hitam', 'Solar', 'AB', '008638', 494000, 69000, 1360000, NULL, '2028-12-17', 20115, 5000, 0, 0, 18341, '2026-06-17', 'aman', 'service', '2026-07-17 07:18:00', '2026-07-17 07:18:00', NULL),
	(8, 1, NULL, 2, 'AD 1088 IL', NULL, NULL, NULL, 'Pemilik Kendaraan 8', 'Batang', 'Honda HR-V', '2018', '2018', '1000 CC', 'Kuning', 'NRC71D2E264F12E', 'NMB3E50BB9', 'BPKB000008', 'Hitam', 'Pertamax Turbo', 'AD', '009872', 484000, 73000, 526000, NULL, '2027-12-17', 99162, 5000, 0, 0, 93910, '2026-08-17', 'service', 'bermasalah', '2026-08-27 10:32:14', '2026-08-27 10:32:14', NULL),
	(9, 1, NULL, 3, 'AE 1099 JM', NULL, NULL, NULL, 'Pemilik Kendaraan 9', 'Wonosobo', 'Honda CR-V', '2024', '2024', '500 CC', 'Hitam', 'NR28CB98ADDC49A', 'NM95D7A4AD', 'BPKB000009', 'Hitam', 'Pertalite', 'AE', '011106', 430000, 60000, 1843000, NULL, '2026-12-17', 8090, 5000, 0, 0, 1983, '2026-09-17', 'aman', 'tersedia', '2026-09-24 04:08:37', '2026-09-24 04:08:37', NULL),
	(10, 1, NULL, 1, 'AG 1110 KN', NULL, NULL, NULL, 'Pemilik Kendaraan 10', 'Magelang', 'Honda Jazz', '2016', '2016', '500 CC', 'Putih', 'NRC7018438D4E08', 'NMA21DC861', 'BPKB000010', 'Hitam', 'Pertamax', 'AG', '012340', 461000, 47000, 949000, NULL, '2028-01-17', 100895, 5000, 0, 0, 94773, '2026-08-17', 'service', 'disewa', '2026-10-23 04:04:25', '2026-10-23 04:04:25', NULL),
	(11, 1, NULL, 2, 'AA 1121 LO', NULL, NULL, NULL, 'Pemilik Kendaraan 11', 'Purworejo', 'Mitsubishi Xpander', '2016', '2016', '500 CC', 'Silver', 'NR101ED65635098', 'NMB836A727', 'BPKB000011', 'Hitam', 'Solar', 'AA', '013574', 328000, 56000, 505000, NULL, '2027-01-17', 22298, 5000, 0, 0, 19471, '2026-10-17', 'aman', 'service', '2026-11-01 10:41:43', '2026-11-01 10:41:43', NULL),
	(12, 1, NULL, 3, 'AB 1132 MP', NULL, NULL, NULL, 'Pemilik Kendaraan 12', 'Kebumen', 'Mitsubishi Pajero', '2022', '2022', '500 CC', 'Merah', 'NRBA899300E453F', 'NMFCA534D3', 'BPKB000012', 'Hitam', 'Pertamax Turbo', 'AB', '014808', 272000, 60000, 989000, NULL, '2027-09-17', 107879, 5000, 0, 0, 104934, '2026-11-17', 'service', 'bermasalah', '2026-12-20 07:45:54', '2026-12-20 07:45:54', NULL),
	(13, 1, NULL, 1, 'AD 1143 NQ', NULL, NULL, NULL, 'Pemilik Kendaraan 13', 'Purwokerto', 'Mitsubishi L300', '2020', '2020', '1500 CC', 'Biru', 'NR28C8D02298AFE', 'NM18E9181C', 'BPKB000013', 'Hitam', 'Pertalite', 'AD', '016042', 325000, 67000, 1196000, NULL, '2027-01-17', 104102, 5000, 0, 0, 97724, '2026-03-17', 'aman', 'tersedia', '2026-01-22 07:45:44', '2026-01-22 07:45:44', NULL),
	(14, 1, NULL, 2, 'AE 1154 OR', NULL, NULL, NULL, 'Pemilik Kendaraan 14', 'Temanggung', 'Mitsubishi Outlander', '2019', '2019', '1000 CC', 'Abu-abu', 'NR71E1B33FE3385', 'NM65CE77D8', 'BPKB000014', 'Hitam', 'Pertamax', 'AE', '017276', 400000, 66000, 1992000, NULL, '2026-09-17', 14534, 5000, 0, 0, 12030, '2026-01-17', 'service', 'disewa', '2026-02-07 04:57:15', '2026-02-07 04:57:15', NULL),
	(15, 1, NULL, 3, 'AG 1165 PS', NULL, NULL, NULL, 'Pemilik Kendaraan 15', 'Kendal', 'Daihatsu Xenia', '2024', '2024', '500 CC', 'Coklat', 'NR0188959EBD4CF', 'NMD99046EE', 'BPKB000015', 'Hitam', 'Solar', 'AG', '018510', 286000, 64000, 947000, NULL, '2027-02-17', 27532, 5000, 0, 0, 25594, '2026-11-17', 'aman', 'service', '2026-03-06 01:22:22', '2026-03-06 01:22:22', NULL),
	(16, 1, NULL, 1, 'AA 1176 QT', NULL, NULL, NULL, 'Pemilik Kendaraan 16', 'Batang', 'Daihatsu Terios', '2024', '2024', '1000 CC', 'Kuning', 'NR4CFC5AB2A1B24', 'NM66FA2F56', 'BPKB000016', 'Hitam', 'Pertamax Turbo', 'AA', '019744', 461000, 63000, 998000, NULL, '2028-09-17', 103329, 5000, 0, 0, 98874, '2026-04-17', 'service', 'bermasalah', '2026-04-11 10:31:37', '2026-04-11 10:31:37', NULL),
	(17, 1, NULL, 2, 'AB 1187 RU', NULL, NULL, NULL, 'Pemilik Kendaraan 17', 'Wonosobo', 'Daihatsu Sigra', '2018', '2018', '1000 CC', 'Hitam', 'NRB690B147D29AD', 'NMED999685', 'BPKB000017', 'Hitam', 'Pertalite', 'AB', '020978', 421000, 78000, 1954000, NULL, '2028-11-17', 45362, 5000, 0, 0, 41328, '2026-03-17', 'aman', 'tersedia', '2026-05-18 05:22:00', '2026-05-18 05:22:00', NULL),
	(18, 1, NULL, 3, 'AD 1198 SV', NULL, NULL, NULL, 'Pemilik Kendaraan 18', 'Magelang', 'Daihatsu Gran Max', '2017', '2017', '1000 CC', 'Putih', 'NR89F8444CB9A7D', 'NM8CD1481B', 'BPKB000018', 'Hitam', 'Pertamax', 'AD', '022212', 311000, 54000, 1775000, NULL, '2028-02-17', 0, 5000, 0, 0, 0, '2026-07-17', 'service', 'disewa', '2026-06-08 09:20:33', '2026-06-08 09:20:33', NULL),
	(19, 1, NULL, 1, 'AE 1209 TW', NULL, NULL, NULL, 'Pemilik Kendaraan 19', 'Purworejo', 'Suzuki Ertiga', '2015', '2015', '1500 CC', 'Silver', 'NR67D11ED0217CF', 'NM0AAE1062', 'BPKB000019', 'Hitam', 'Solar', 'AE', '023446', 415000, 34000, 1745000, NULL, '2027-06-17', 106499, 5000, 0, 0, 98920, '2026-02-17', 'aman', 'service', '2026-07-20 10:33:39', '2026-07-20 10:33:39', NULL),
	(20, 1, NULL, 2, 'AG 1220 UX', NULL, NULL, NULL, 'Pemilik Kendaraan 20', 'Kebumen', 'Suzuki APV', '2017', '2017', '500 CC', 'Merah', 'NR4736A85D494F9', 'NM8C8EA669', 'BPKB000020', 'Hitam', 'Pertamax Turbo', 'AG', '024680', 455000, 80000, 1645000, NULL, '2027-09-17', 88307, 5000, 0, 0, 81900, '2026-04-17', 'service', 'bermasalah', '2026-08-07 08:58:32', '2026-08-07 08:58:32', NULL),
	(21, 1, NULL, 3, 'AA 1231 VY', NULL, NULL, NULL, 'Pemilik Kendaraan 21', 'Purwokerto', 'Suzuki Jimny', '2022', '2022', '1500 CC', 'Biru', 'NR6EBC3372CE7C9', 'NMB0B07747', 'BPKB000021', 'Hitam', 'Pertalite', 'AA', '025914', 514000, 63000, 1198000, NULL, '2028-08-17', 44927, 5000, 0, 0, 38937, '2026-08-17', 'aman', 'tersedia', '2026-09-08 09:06:02', '2026-09-08 09:06:02', NULL),
	(22, 1, NULL, 1, 'AB 1242 WZ', NULL, NULL, NULL, 'Pemilik Kendaraan 22', 'Temanggung', 'Suzuki Carry', '2019', '2019', '1000 CC', 'Abu-abu', 'NR62F120141685C', 'NM6AA28811', 'BPKB000022', 'Hitam', 'Pertamax', 'AB', '027148', 588000, 70000, 1838000, NULL, '2028-05-17', 94937, 5000, 0, 0, 93281, '2026-05-17', 'service', 'disewa', '2026-10-04 09:39:18', '2026-10-04 09:39:18', NULL),
	(23, 1, NULL, 2, 'AD 1253 XA', NULL, NULL, NULL, 'Pemilik Kendaraan 23', 'Kendal', 'Nissan X-Trail', '2019', '2019', '500 CC', 'Coklat', 'NRC5153735B748E', 'NMAB3A9544', 'BPKB000023', 'Hitam', 'Solar', 'AD', '028382', 248000, 55000, 1260000, NULL, '2027-07-17', 106699, 5000, 0, 0, 104578, '2026-07-17', 'aman', 'service', '2026-11-02 09:00:39', '2026-11-02 09:00:39', NULL),
	(24, 1, NULL, 3, 'AE 1264 YB', NULL, NULL, NULL, 'Pemilik Kendaraan 24', 'Batang', 'Nissan Livina', '2019', '2019', '1000 CC', 'Kuning', 'NR249973A0D8662', 'NMADFDF0BD', 'BPKB000024', 'Hitam', 'Pertamax Turbo', 'AE', '029616', 499000, 56000, 1182000, NULL, '2026-12-17', 22895, 5000, 0, 0, 19808, '2026-10-17', 'service', 'bermasalah', '2026-12-16 08:41:40', '2026-12-16 08:41:40', NULL),
	(25, 1, NULL, 1, 'AG 1275 ZC', NULL, NULL, NULL, 'Pemilik Kendaraan 25', 'Wonosobo', 'Nissan Terra', '2015', '2015', '1000 CC', 'Hitam', 'NR1233A73D59FC1', 'NM3B083C41', 'BPKB000025', 'Hitam', 'Pertalite', 'AG', '030850', 522000, 31000, 1938000, NULL, '2027-11-17', 57666, 5000, 0, 0, 51576, '2026-03-17', 'aman', 'tersedia', '2026-01-14 09:50:38', '2026-01-14 09:50:38', NULL),
	(26, 1, NULL, 2, 'AA 1286 AD', NULL, NULL, NULL, 'Pemilik Kendaraan 26', 'Magelang', 'Isuzu Panther', '2018', '2018', '1500 CC', 'Putih', 'NR8B7FE74809E8F', 'NM11A757F7', 'BPKB000026', 'Hitam', 'Pertamax', 'AA', '032084', 504000, 63000, 791000, NULL, '2027-02-17', 6758, 5000, 0, 0, 1473, '2026-09-17', 'service', 'disewa', '2026-02-24 04:44:20', '2026-02-24 04:44:20', NULL),
	(27, 1, NULL, 3, 'AB 1297 BE', NULL, NULL, NULL, 'Pemilik Kendaraan 27', 'Purworejo', 'Isuzu D-Max', '2016', '2016', '500 CC', 'Silver', 'NRB559A1B082827', 'NM2BA7C96A', 'BPKB000027', 'Hitam', 'Solar', 'AB', '033318', 359000, 43000, 1904000, NULL, '2028-01-17', 106922, 5000, 0, 0, 101939, '2026-02-17', 'aman', 'service', '2026-03-29 09:45:07', '2026-03-29 09:45:07', NULL),
	(28, 1, NULL, 1, 'AD 1308 CF', NULL, NULL, NULL, 'Pemilik Kendaraan 28', 'Kebumen', 'Isuzu Elf', '2020', '2020', '1000 CC', 'Merah', 'NR8868E52D15081', 'NMF004F89A', 'BPKB000028', 'Hitam', 'Pertamax Turbo', 'AD', '034552', 522000, 66000, 695000, NULL, '2027-05-17', 56219, 5000, 0, 0, 53928, '2026-09-17', 'service', 'bermasalah', '2026-04-14 03:57:20', '2026-04-14 03:57:20', NULL),
	(29, 1, NULL, 2, 'AE 1319 DG', NULL, NULL, NULL, 'Pemilik Kendaraan 29', 'Purwokerto', 'Wuling Almaz', '2023', '2023', '1500 CC', 'Biru', 'NR9B965F12D9041', 'NM09AD4CEA', 'BPKB000029', 'Hitam', 'Pertalite', 'AE', '035786', 523000, 46000, 556000, NULL, '2027-07-17', 6575, 5000, 0, 0, 4023, '2026-10-17', 'aman', 'tersedia', '2026-05-19 01:31:40', '2026-05-19 01:31:40', NULL),
	(30, 1, NULL, 3, 'AG 1330 EH', NULL, NULL, NULL, 'Pemilik Kendaraan 30', 'Temanggung', 'Wuling Air ev', '2022', '2022', '1500 CC', 'Abu-abu', 'NR5238145D8FA5E', 'NMB7E2C1AB', 'BPKB000030', 'Hitam', 'Pertamax', 'AG', '037020', 248000, 42000, 1381000, NULL, '2027-04-17', 82446, 5000, 0, 0, 76805, '2026-04-17', 'service', 'disewa', '2026-06-13 10:06:28', '2026-06-13 10:06:28', NULL),
	(31, 1, NULL, 1, 'AA 1341 FI', NULL, NULL, NULL, 'Pemilik Kendaraan 31', 'Kendal', 'Toyota Avanza', '2017', '2017', '500 CC', 'Coklat', 'NR8551649018B27', 'NMC0EF36C6', 'BPKB000031', 'Hitam', 'Solar', 'AA', '038254', 240000, 57000, 1872000, NULL, '2027-10-17', 90574, 5000, 0, 0, 89385, '2026-04-17', 'aman', 'service', '2026-07-11 06:23:45', '2026-07-11 06:23:45', NULL),
	(32, 1, NULL, 2, 'AB 1352 GJ', NULL, NULL, NULL, 'Pemilik Kendaraan 32', 'Batang', 'Toyota Innova', '2021', '2021', '500 CC', 'Kuning', 'NR83DC5F76D3D1F', 'NM1A73548C', 'BPKB000032', 'Hitam', 'Pertamax Turbo', 'AB', '039488', 301000, 76000, 1220000, NULL, '2028-08-17', 77155, 5000, 0, 0, 75829, '2026-09-17', 'service', 'bermasalah', '2026-08-27 05:26:20', '2026-08-27 05:26:20', NULL),
	(33, 1, NULL, 3, 'AD 1363 HK', NULL, NULL, NULL, 'Pemilik Kendaraan 33', 'Wonosobo', 'Toyota Rush', '2016', '2016', '500 CC', 'Hitam', 'NR7D8A942BB2B06', 'NMD7DE1C30', 'BPKB000033', 'Hitam', 'Pertalite', 'AD', '040722', 245000, 68000, 1295000, NULL, '2026-11-17', 60613, 5000, 0, 0, 53095, '2026-07-17', 'aman', 'tersedia', '2026-09-30 05:38:37', '2026-09-30 05:38:37', NULL),
	(34, 1, NULL, 1, 'AE 1374 IL', NULL, NULL, NULL, 'Pemilik Kendaraan 34', 'Magelang', 'Toyota Fortuner', '2016', '2016', '1500 CC', 'Putih', 'NR6BB7CA4622D0E', 'NMBCAF1E4D', 'BPKB000034', 'Hitam', 'Pertamax', 'AE', '041956', 362000, 49000, 822000, NULL, '2027-10-17', 39433, 5000, 0, 0, 31484, '2026-08-17', 'service', 'disewa', '2026-10-29 02:20:44', '2026-10-29 02:20:44', NULL),
	(35, 1, NULL, 2, 'AG 1385 JM', NULL, NULL, NULL, 'Pemilik Kendaraan 35', 'Purworejo', 'Toyota Calya', '2021', '2021', '1500 CC', 'Silver', 'NR2B41A619C9BF1', 'NM796B7335', 'BPKB000035', 'Hitam', 'Solar', 'AG', '043190', 263000, 69000, 741000, NULL, '2027-08-17', 11109, 5000, 0, 0, 6194, '2026-04-17', 'aman', 'service', '2026-11-14 10:50:05', '2026-11-14 10:50:05', NULL),
	(36, 1, NULL, 3, 'AA 1396 KN', NULL, NULL, NULL, 'Pemilik Kendaraan 36', 'Kebumen', 'Honda Brio', '2021', '2021', '1500 CC', 'Merah', 'NREF70459230C5C', 'NM5B1C5010', 'BPKB000036', 'Hitam', 'Pertamax Turbo', 'AA', '044424', 207000, 72000, 1648000, NULL, '2028-03-17', 107297, 5000, 0, 0, 104361, '2026-06-17', 'service', 'bermasalah', '2026-12-26 01:34:19', '2026-12-26 01:34:19', NULL),
	(37, 1, NULL, 1, 'AB 1407 LO', NULL, NULL, NULL, 'Pemilik Kendaraan 37', 'Purwokerto', 'Honda Mobilio', '2015', '2015', '500 CC', 'Biru', 'NRB4F6268FE8E3C', 'NM66823A28', 'BPKB000037', 'Hitam', 'Pertalite', 'AB', '045658', 266000, 46000, 1124000, NULL, '2027-07-17', 68546, 5000, 0, 0, 60883, '2026-02-17', 'aman', 'tersedia', '2026-01-29 04:56:52', '2026-01-29 04:56:52', NULL),
	(38, 1, NULL, 2, 'AD 1418 MP', NULL, NULL, NULL, 'Pemilik Kendaraan 38', 'Temanggung', 'Honda HR-V', '2020', '2020', '500 CC', 'Abu-abu', 'NR09F7566B4E018', 'NM6D3C7CF5', 'BPKB000038', 'Hitam', 'Pertamax', 'AD', '046892', 217000, 62000, 1653000, NULL, '2027-10-17', 17024, 5000, 0, 0, 14744, '2026-10-17', 'service', 'disewa', '2026-02-27 05:34:21', '2026-02-27 05:34:21', NULL),
	(39, 1, NULL, 3, 'AE 1429 NQ', NULL, NULL, NULL, 'Pemilik Kendaraan 39', 'Kendal', 'Honda CR-V', '2017', '2017', '500 CC', 'Coklat', 'NR2DFC28E9E22E4', 'NMBE1C5CD3', 'BPKB000039', 'Hitam', 'Solar', 'AE', '048126', 597000, 44000, 1037000, NULL, '2027-12-17', 5263, 5000, 0, 0, 1903, '2026-04-17', 'aman', 'service', '2026-03-21 02:41:57', '2026-03-21 02:41:57', NULL),
	(40, 1, NULL, 1, 'AG 1440 OR', NULL, NULL, NULL, 'Pemilik Kendaraan 40', 'Batang', 'Honda Jazz', '2023', '2023', '1500 CC', 'Kuning', 'NRD21A1A31A7898', 'NM21C25BDA', 'BPKB000040', 'Hitam', 'Pertamax Turbo', 'AG', '049360', 435000, 35000, 958000, NULL, '2028-07-17', 29475, 5000, 0, 0, 25095, '2026-08-17', 'service', 'bermasalah', '2026-04-07 03:21:20', '2026-04-07 03:21:20', NULL),
	(41, 1, NULL, 2, 'AA 1451 PS', NULL, NULL, NULL, 'Pemilik Kendaraan 41', 'Wonosobo', 'Mitsubishi Xpander', '2015', '2015', '1000 CC', 'Hitam', 'NR5BB2C9B97AB51', 'NM20FFAE4E', 'BPKB000041', 'Hitam', 'Pertalite', 'AA', '050594', 400000, 63000, 585000, NULL, '2028-01-17', 113365, 5000, 0, 0, 110495, '2026-11-17', 'aman', 'tersedia', '2026-05-31 10:05:46', '2026-05-31 10:05:46', NULL),
	(42, 1, NULL, 3, 'AB 1462 QT', NULL, NULL, NULL, 'Pemilik Kendaraan 42', 'Magelang', 'Mitsubishi Pajero', '2024', '2024', '1000 CC', 'Putih', 'NR4DB76BF66AFB5', 'NM68D57762', 'BPKB000042', 'Hitam', 'Pertamax', 'AB', '051828', 421000, 79000, 787000, NULL, '2027-09-17', 106776, 5000, 0, 0, 101400, '2026-09-17', 'service', 'disewa', '2026-06-17 09:20:33', '2026-06-17 09:20:33', NULL),
	(43, 1, NULL, 1, 'AD 1473 RU', NULL, NULL, NULL, 'Pemilik Kendaraan 43', 'Purworejo', 'Mitsubishi L300', '2017', '2017', '500 CC', 'Silver', 'NR0DC971245341E', 'NMBA4C4814', 'BPKB000043', 'Hitam', 'Solar', 'AD', '053062', 328000, 56000, 1519000, NULL, '2027-09-17', 22171, 5000, 0, 0, 18397, '2025-12-17', 'aman', 'service', '2026-07-12 07:23:23', '2026-07-12 07:23:23', NULL),
	(44, 1, NULL, 2, 'AE 1484 SV', NULL, NULL, NULL, 'Pemilik Kendaraan 44', 'Kebumen', 'Mitsubishi Outlander', '2015', '2015', '1500 CC', 'Merah', 'NR476664C2FBE1E', 'NMB8004991', 'BPKB000044', 'Hitam', 'Pertamax Turbo', 'AE', '054296', 335000, 72000, 1749000, NULL, '2028-01-17', 16240, 5000, 0, 0, 12891, '2026-05-17', 'service', 'bermasalah', '2026-08-19 08:36:06', '2026-08-19 08:36:06', NULL),
	(45, 1, NULL, 3, 'AG 1495 TW', NULL, NULL, NULL, 'Pemilik Kendaraan 45', 'Purwokerto', 'Daihatsu Xenia', '2020', '2020', '500 CC', 'Biru', 'NR7627556EB210F', 'NMF58C9AE1', 'BPKB000045', 'Hitam', 'Pertalite', 'AG', '055530', 465000, 48000, 599000, NULL, '2028-05-17', 92758, 5000, 0, 0, 84766, '2026-04-17', 'aman', 'tersedia', '2026-09-28 02:21:00', '2026-09-28 02:21:00', NULL),
	(46, 1, NULL, 1, 'AA 1506 UX', NULL, NULL, NULL, 'Pemilik Kendaraan 46', 'Temanggung', 'Daihatsu Terios', '2024', '2024', '500 CC', 'Abu-abu', 'NR10E297C43FFA9', 'NM06A94CA6', 'BPKB000046', 'Hitam', 'Pertamax', 'AA', '056764', 452000, 55000, 1557000, NULL, '2028-11-17', 53517, 5000, 0, 0, 51808, '2026-07-17', 'service', 'disewa', '2026-10-19 03:19:05', '2026-10-19 03:19:05', NULL),
	(47, 1, NULL, 2, 'AB 1517 VY', NULL, NULL, NULL, 'Pemilik Kendaraan 47', 'Kendal', 'Daihatsu Sigra', '2022', '2022', '1000 CC', 'Coklat', 'NRF3E8AC22132E1', 'NM16A92731', 'BPKB000047', 'Hitam', 'Solar', 'AB', '057998', 381000, 75000, 836000, NULL, '2026-09-17', 81059, 5000, 0, 0, 76420, '2026-08-17', 'aman', 'service', '2026-11-19 09:59:01', '2026-11-19 09:59:01', NULL),
	(48, 1, NULL, 3, 'AD 1528 WZ', NULL, NULL, NULL, 'Pemilik Kendaraan 48', 'Batang', 'Daihatsu Gran Max', '2020', '2020', '500 CC', 'Kuning', 'NR8F3EB52F6AA35', 'NM161F258D', 'BPKB000048', 'Hitam', 'Pertamax Turbo', 'AD', '059232', 583000, 55000, 1592000, NULL, '2028-10-17', 0, 5000, 0, 0, 0, '2026-09-17', 'service', 'bermasalah', '2026-12-06 04:02:15', '2026-12-06 04:02:15', NULL),
	(49, 1, NULL, 1, 'AE 1539 XA', NULL, NULL, NULL, 'Pemilik Kendaraan 49', 'Wonosobo', 'Suzuki Ertiga', '2023', '2023', '1500 CC', 'Hitam', 'NREDD43B2F51720', 'NMDE6CB379', 'BPKB000049', 'Hitam', 'Pertalite', 'AE', '060466', 326000, 47000, 1184000, NULL, '2027-09-17', 41386, 5000, 0, 0, 34724, '2026-03-17', 'aman', 'tersedia', '2026-01-30 04:39:16', '2026-01-30 04:39:16', NULL),
	(50, 1, NULL, 2, 'AG 1550 YB', NULL, NULL, NULL, 'Pemilik Kendaraan 50', 'Magelang', 'Suzuki APV', '2019', '2019', '1000 CC', 'Putih', 'NREBB917F2E3BB4', 'NM0093B6FC', 'BPKB000050', 'Hitam', 'Pertamax', 'AG', '061700', 540000, 69000, 1197000, NULL, '2027-07-17', 35699, 5000, 0, 0, 30813, '2026-01-17', 'service', 'disewa', '2026-02-01 03:39:48', '2026-02-01 03:39:48', NULL),
	(51, 1, NULL, 7, 'B 1234 TEST', NULL, NULL, NULL, 'Test Owner 1', 'Jakarta', 'Toyota Avanza', '2020', '2020', '1500 CC', 'Putih', 'NRTEST001', 'NMTEST001', 'BPKBTEST001', 'Hitam', 'Pertalite', 'B', '001234', 20000, 20000, 1000000, NULL, '2027-12-17', 50000, 5000, 0, 0, 48000, '2026-10-17', 'aman', 'tersedia', '2026-12-17 15:57:05', '2026-12-17 15:57:05', NULL),
	(52, 1, NULL, 8, 'B 5678 TEST', NULL, NULL, NULL, 'Test Owner 2', 'Jakarta', 'Daihatsu Xenia', '2021', '2021', '1300 CC', 'Silver', 'NRTEST002', 'NMTEST002', 'BPKBTEST002', 'Hitam', 'Pertamax', 'B', '005678', 20000, 20000, 1000000, NULL, '2027-12-17', 30000, 5000, 0, 0, 27000, '2026-11-17', 'aman', 'tersedia', '2026-12-17 15:57:05', '2026-12-17 15:57:05', NULL),
	(53, 1, NULL, 9, 'B 9012 TEST', NULL, NULL, NULL, 'Test Owner 3', 'Jakarta', 'Suzuki Ertiga', '2022', '2022', '1500 CC', 'Hitam', 'NRTEST003', 'NMTEST003', 'BPKBTEST003', 'Hitam', 'Pertalite', 'B', '009012', 20000, 20000, 1000000, NULL, '2027-12-17', 15000, 5000, 0, 0, 12000, '2026-11-26', 'aman', 'tersedia', '2026-12-17 15:57:05', '2026-12-17 15:57:05', NULL);

-- Dumping structure for table apyrent.keuangans
CREATE TABLE IF NOT EXISTS `keuangans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `divisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `pemasukan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pengeluaran` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo` decimal(15,2) NOT NULL DEFAULT '0.00',
  `sumber` enum('manual','auto') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `keuangans_user_id_foreign` (`user_id`),
  KEY `keuangans_source_type_source_id_index` (`source_type`,`source_id`),
  CONSTRAINT `keuangans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.keuangans: ~0 rows (approximately)

-- Dumping structure for table apyrent.kir
CREATE TABLE IF NOT EXISTS `kir` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `no_ktp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_ktp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_uji` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penguji` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_uji` enum('uji berkala','uji pertama') COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_uji` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `pembayaran_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `persetujuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Tanggal saat pembayaran disetujui',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `status_aktif` enum('aktif','expired','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tidak_aktif' COMMENT 'Status aktif: aktif/expired/tidak_aktif',
  `nama_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kir_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `kir_purchase_order_id_foreign` (`purchase_order_id`),
  CONSTRAINT `kir_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kir_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.kir: ~50 rows (approximately)
INSERT INTO `kir` (`id`, `kendaraan_id`, `no_ktp`, `nama_ktp`, `lokasi_uji`, `penguji`, `status_uji`, `no_uji`, `masa_berlaku`, `biaya`, `tanggal_bayar`, `tanggal_buat`, `pembayaran_id`, `purchase_order_id`, `persetujuan`, `tanggal_approval`, `status`, `status_aktif`, `nama_rekening`, `nama_bank`, `no_rekening`, `image`, `created_at`, `updated_at`) VALUES
	(1, 1, '3170000000000001', 'Pemilik Kendaraan 1', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-001', '2027-11-26', 50000.00, '2026-11-20', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(2, 2, '3170000000000002', 'Pemilik Kendaraan 2', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-002', '2027-10-17', 250000.00, '2026-11-22', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(3, 3, '3170000000000003', 'Pemilik Kendaraan 3', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-003', '2027-06-25', 150000.00, '2026-11-26', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(4, 4, '3170000000000004', 'Pemilik Kendaraan 4', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-004', '2027-01-31', 350000.00, '2026-11-20', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(5, 5, '3170000000000005', 'Pemilik Kendaraan 5', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-005', '2026-10-26', 500000.00, '2026-11-24', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(6, 6, '3170000000000006', 'Pemilik Kendaraan 6', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-006', '2027-09-13', 400000.00, '2026-12-11', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(7, 7, '3170000000000007', 'Pemilik Kendaraan 7', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-007', '2028-10-05', 200000.00, '2026-11-23', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(8, 8, '3170000000000008', 'Pemilik Kendaraan 8', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-008', '2028-10-29', 150000.00, '2026-12-17', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(9, 9, '3170000000000009', 'Pemilik Kendaraan 9', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-009', '2027-09-26', 150000.00, '2026-11-25', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(10, 10, '3170000000000010', 'Pemilik Kendaraan 10', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-010', '2027-02-27', 300000.00, '2026-11-18', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(11, 11, '3170000000000011', 'Pemilik Kendaraan 11', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-011', '2027-12-14', 200000.00, '2026-11-17', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(12, 12, '3170000000000012', 'Pemilik Kendaraan 12', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-012', '2027-03-23', 50000.00, '2026-12-13', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(13, 13, '3170000000000013', 'Pemilik Kendaraan 13', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-013', '2027-09-11', 100000.00, '2026-11-20', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(14, 14, '3170000000000014', 'Pemilik Kendaraan 14', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-014', '2028-06-05', 450000.00, '2026-12-11', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(15, 15, '3170000000000015', 'Pemilik Kendaraan 15', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-015', '2026-10-24', 350000.00, '2026-11-17', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(16, 16, '3170000000000016', 'Pemilik Kendaraan 16', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-016', '2027-11-12', 150000.00, '2026-11-30', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(17, 17, '3170000000000017', 'Pemilik Kendaraan 17', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-017', '2028-04-04', 200000.00, '2026-12-08', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(18, 18, '3170000000000018', 'Pemilik Kendaraan 18', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-018', '2028-07-03', 200000.00, '2026-12-06', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(19, 19, '3170000000000019', 'Pemilik Kendaraan 19', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-019', '2026-10-18', 200000.00, '2026-12-01', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(20, 20, '3170000000000020', 'Pemilik Kendaraan 20', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-020', '2027-02-28', 400000.00, '2026-12-07', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(21, 21, '3170000000000021', 'Pemilik Kendaraan 21', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-021', '2027-10-31', 250000.00, '2026-11-21', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(22, 22, '3170000000000022', 'Pemilik Kendaraan 22', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-022', '2027-03-23', 400000.00, '2026-12-10', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(23, 23, '3170000000000023', 'Pemilik Kendaraan 23', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-023', '2028-02-04', 150000.00, '2026-12-02', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(24, 24, '3170000000000024', 'Pemilik Kendaraan 24', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-024', '2028-06-07', 150000.00, '2026-12-01', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(25, 25, '3170000000000025', 'Pemilik Kendaraan 25', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-025', '2028-12-09', 200000.00, '2026-12-12', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(26, 26, '3170000000000026', 'Pemilik Kendaraan 26', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-026', '2027-04-16', 500000.00, '2026-11-18', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(27, 27, '3170000000000027', 'Pemilik Kendaraan 27', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-027', '2027-03-31', 50000.00, '2026-11-22', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(28, 28, '3170000000000028', 'Pemilik Kendaraan 28', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-028', '2027-01-21', 400000.00, '2026-11-21', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(29, 29, '3170000000000029', 'Pemilik Kendaraan 29', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-029', '2026-12-01', 200000.00, '2026-12-03', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(30, 30, '3170000000000030', 'Pemilik Kendaraan 30', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-030', '2028-02-25', 450000.00, '2026-11-21', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(31, 31, '3170000000000031', 'Pemilik Kendaraan 31', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-031', '2028-09-06', 250000.00, '2026-11-28', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(32, 32, '3170000000000032', 'Pemilik Kendaraan 32', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-032', '2027-08-24', 300000.00, '2026-12-03', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(33, 33, '3170000000000033', 'Pemilik Kendaraan 33', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-033', '2027-06-13', 200000.00, '2026-11-30', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(34, 34, '3170000000000034', 'Pemilik Kendaraan 34', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-034', '2027-07-15', 350000.00, '2026-12-07', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(35, 35, '3170000000000035', 'Pemilik Kendaraan 35', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-035', '2027-02-27', 150000.00, '2026-11-26', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(36, 36, '3170000000000036', 'Pemilik Kendaraan 36', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-036', '2027-02-02', 350000.00, '2026-11-30', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(37, 37, '3170000000000037', 'Pemilik Kendaraan 37', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-037', '2027-09-05', 200000.00, '2026-11-28', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(38, 38, '3170000000000038', 'Pemilik Kendaraan 38', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-038', '2027-04-04', 250000.00, '2026-11-25', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(39, 39, '3170000000000039', 'Pemilik Kendaraan 39', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-039', '2027-05-31', 450000.00, '2026-11-23', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(40, 40, '3170000000000040', 'Pemilik Kendaraan 40', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-040', '2027-01-24', 300000.00, '2026-11-25', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(41, 41, '3170000000000041', 'Pemilik Kendaraan 41', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-041', '2027-03-19', 500000.00, '2026-11-25', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(42, 42, '3170000000000042', 'Pemilik Kendaraan 42', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-042', '2027-10-28', 500000.00, '2026-12-11', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(43, 43, '3170000000000043', 'Pemilik Kendaraan 43', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-043', '2027-02-07', 150000.00, '2026-11-30', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(44, 44, '3170000000000044', 'Pemilik Kendaraan 44', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-044', '2027-09-02', 500000.00, '2026-11-21', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(45, 45, '3170000000000045', 'Pemilik Kendaraan 45', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-045', '2028-07-30', 300000.00, '2026-11-23', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(46, 46, '3170000000000046', 'Pemilik Kendaraan 46', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-046', '2028-07-13', 500000.00, '2026-12-08', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(47, 47, '3170000000000047', 'Pemilik Kendaraan 47', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-047', '2027-08-07', 450000.00, '2026-12-13', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(48, 48, '3170000000000048', 'Pemilik Kendaraan 48', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-048', '2028-06-12', 300000.00, '2026-11-19', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(49, 49, '3170000000000049', 'Pemilik Kendaraan 49', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-049', '2028-09-17', 500000.00, '2026-12-11', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(50, 50, '3170000000000050', 'Pemilik Kendaraan 50', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-050', '2028-10-03', 150000.00, '2026-12-13', NULL, NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05');

-- Dumping structure for table apyrent.kir_history
CREATE TABLE IF NOT EXISTS `kir_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kir_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `no_uji` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kir_history_kir_id_foreign` (`kir_id`),
  KEY `kir_history_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `kir_history_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kir_history_kir_id_foreign` FOREIGN KEY (`kir_id`) REFERENCES `kir` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.kir_history: ~0 rows (approximately)

-- Dumping structure for table apyrent.komisi_sales
CREATE TABLE IF NOT EXISTS `komisi_sales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_sales` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bulan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_penjualan` decimal(15,2) NOT NULL,
  `persen_komisi` decimal(5,2) NOT NULL DEFAULT '0.00',
  `total_komisi` decimal(15,2) NOT NULL,
  `status_bayar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Dibayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.komisi_sales: ~0 rows (approximately)

-- Dumping structure for table apyrent.kontrak_aktifs
CREATE TABLE IF NOT EXISTS `kontrak_aktifs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_kontrak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mitra` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` bigint unsigned NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perpanjangan` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.kontrak_aktifs: ~0 rows (approximately)

-- Dumping structure for table apyrent.kpi_appraisals
CREATE TABLE IF NOT EXISTS `kpi_appraisals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode_evaluasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disiplin` bigint NOT NULL,
  `kolaborasi` bigint NOT NULL,
  `produktivitas` bigint NOT NULL,
  `nilai_akhir` decimal(5,2) NOT NULL,
  `evaluator` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.kpi_appraisals: ~0 rows (approximately)

-- Dumping structure for table apyrent.laporan_bookings
CREATE TABLE IF NOT EXISTS `laporan_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jumlah_laporan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `saldo` decimal(15,2) NOT NULL,
  `lampiran` json DEFAULT NULL,
  `pengeluaran` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `laporan_bookings_rental_id_foreign` (`rental_id`),
  KEY `laporan_bookings_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `laporan_bookings_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `laporan_bookings_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.laporan_bookings: ~0 rows (approximately)

-- Dumping structure for table apyrent.laporan_kehilangans
CREATE TABLE IF NOT EXISTS `laporan_kehilangans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kehilangan_id` bigint unsigned NOT NULL,
  `laporan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `lokasi_pencarian` text COLLATE utf8mb4_unicode_ci,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `laporan_kehilangans_kehilangan_id_foreign` (`kehilangan_id`),
  CONSTRAINT `laporan_kehilangans_kehilangan_id_foreign` FOREIGN KEY (`kehilangan_id`) REFERENCES `kehilangans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.laporan_kehilangans: ~0 rows (approximately)

-- Dumping structure for table apyrent.laporan_keuangan
CREATE TABLE IF NOT EXISTS `laporan_keuangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pendapatan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `beban` decimal(15,2) NOT NULL DEFAULT '0.00',
  `laba` decimal(15,2) NOT NULL DEFAULT '0.00',
  `periode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.laporan_keuangan: ~0 rows (approximately)

-- Dumping structure for table apyrent.leasing_payments
CREATE TABLE IF NOT EXISTS `leasing_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `data_leasing_id` bigint unsigned NOT NULL,
  `bulan_cicilan` date NOT NULL,
  `nominal` bigint NOT NULL,
  `tanggal_catat` date NOT NULL,
  `keuangan_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `leasing_payments_data_leasing_id_bulan_cicilan_unique` (`data_leasing_id`,`bulan_cicilan`),
  CONSTRAINT `leasing_payments_data_leasing_id_foreign` FOREIGN KEY (`data_leasing_id`) REFERENCES `data_leasings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.leasing_payments: ~0 rows (approximately)

-- Dumping structure for table apyrent.legal_documents
CREATE TABLE IF NOT EXISTS `legal_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pihak_terkait` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_terbit` date NOT NULL,
  `berlaku_hingga` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `format` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `legal_documents_kode_unique` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.legal_documents: ~0 rows (approximately)

-- Dumping structure for table apyrent.litigasis
CREATE TABLE IF NOT EXISTS `litigasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kasus` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lawan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kasus` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengacara` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_sidang` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.litigasis: ~0 rows (approximately)

-- Dumping structure for table apyrent.loyalties
CREATE TABLE IF NOT EXISTS `loyalties` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_reward` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `akumulasi_poin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konversi_poin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode_mulai` date NOT NULL,
  `periode_akhir` date NOT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `loyalties_id_program_unique` (`id_program`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.loyalties: ~0 rows (approximately)

-- Dumping structure for table apyrent.member
CREATE TABLE IF NOT EXISTS `member` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_ktp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_pelanggan` enum('perorangan','perusahaan') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.member: ~0 rows (approximately)

-- Dumping structure for table apyrent.members
CREATE TABLE IF NOT EXISTS `members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_member` enum('perorangan','perusahaan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'perorangan',
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `file_stnk` text COLLATE utf8mb4_unicode_ci,
  `file_attachment` text COLLATE utf8mb4_unicode_ci,
  `file_kontrak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.members: ~3 rows (approximately)
INSERT INTO `members` (`id`, `nama`, `kontak`, `email`, `jenis_member`, `alamat`, `file_stnk`, `file_attachment`, `file_kontrak`, `created_at`, `updated_at`) VALUES
	(1, 'Budi Santoso Test', '081234567890', 'budi.test@gmail.com', 'perorangan', 'Jl. Sudirman No. 123, Jakarta', NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(2, 'PT Maju Jaya Test', '021-5551234', 'info@majujayatest.com', 'perusahaan', 'Jl. Gatot Subroto No. 45, Jakarta', NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(3, 'Siti Rahayu Test', '082345678901', 'siti.test@gmail.com', 'perorangan', 'Jl. Thamrin No. 78, Jakarta', NULL, NULL, NULL, '2026-12-17 15:57:05', '2026-12-17 15:57:05');

-- Dumping structure for table apyrent.member_kendaraan
CREATE TABLE IF NOT EXISTS `member_kendaraan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `tanggal_sewa` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `biaya_sewa` bigint NOT NULL DEFAULT '0',
  `status_sewa` enum('aktif','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_kendaraan_member_id_foreign` (`member_id`),
  KEY `member_kendaraan_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `member_kendaraan_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `member_kendaraan_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.member_kendaraan: ~0 rows (approximately)

-- Dumping structure for table apyrent.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=380 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.migrations: ~377 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_05_09_070346_create_jenis_table', 1),
	(5, '2026_05_09_070800_create_kendaraans_table', 1),
	(6, '2026_05_09_070808_create_members_table', 1),
	(7, '2026_05_09_072803_create_member_kendaraans_table', 1),
	(8, '2026_05_09_072812_create_services_table', 1),
	(9, '2026_05_09_072818_create_service_histories_table', 1),
	(10, '2026_05_09_072823_create_service_details_table', 1),
	(11, '2026_05_09_072829_create_gps_table', 1),
	(12, '2026_05_09_072835_create_gps_kendaraans_table', 1),
	(13, '2026_05_09_072840_create_jenis_asuransis_table', 1),
	(14, '2026_05_09_072841_create_asuransis_table', 1),
	(15, '2026_05_09_072848_create_asuransi_kendaraans_table', 1),
	(16, '2026_05_09_072916_create_kirs_table', 1),
	(17, '2026_05_09_072921_create_suppliers_table', 1),
	(18, '2026_05_10_122153_create_biaya_tambahans_table', 1),
	(19, '2026_05_10_170500_create_rentals_table', 1),
	(20, '2026_05_11_094830_create_aging_aps_table', 1),
	(21, '2026_05_11_134521_create_rental_biaya_tambahan_table', 1),
	(22, '2026_05_11_151258_add_batas_biaya_to_rentals_table', 1),
	(23, '2026_05_11_160910_create_keuangans_table', 1),
	(24, '2026_05_11_161000_create_hutang_vendors_table', 1),
	(25, '2026_05_16_094933_create_deposit_customers_table', 1),
	(26, '2026_05_16_095006_create_denda_rentals_table', 1),
	(27, '2026_05_16_095050_create_biaya_operasional_kendaraans_table', 1),
	(28, '2026_05_16_095111_create_pajak_kendaraans_table', 1),
	(29, '2026_05_20_162153_create_anggaran_proyek_table', 1),
	(30, '2026_05_20_163514_create_laporan_keuangan_table', 1),
	(31, '2026_05_20_170654_create_efakturs_table', 1),
	(32, '2026_05_20_174514_create_rekonsiliasi_bank_table', 1),
	(33, '2026_05_20_182735_create_bukubesars_table', 1),
	(34, '2026_05_20_980538_create_virtual_accounts_table', 1),
	(35, '2026_05_21_172335_create_ebukots_table', 1),
	(36, '2026_05_25_144239_add_bukti_to_pajak_kendaraans_table', 1),
	(37, '2026_05_29_095213_add_sisa_limit_to_service_history_table', 1),
	(38, '2026_06_06_152857_create_settings_table', 1),
	(39, '2026_06_19_125311_create_pajak_histories_table', 1),
	(40, '2026_06_20_033524_create_gps_histories_table', 1),
	(41, '2026_06_20_063123_create_asuransi_history_table', 1),
	(42, '2026_06_20_082104_create_kir_history_table', 1),
	(43, '2026_06_20_171514_create_stnk_table', 1),
	(44, '2026_06_20_185146_create_stnk_history_table', 1),
	(45, '2026_06_21_194202_add_durasi_tahun_kelayakan_invoice_to_rentals_table', 1),
	(46, '2026_06_25_074036_create_inv_penawarans_table', 1),
	(47, '2026_06_25_074129_create_inv_penawaran_items_table', 1),
	(48, '2026_06_25_074143_create_inv_kontraks_table', 1),
	(49, '2026_06_25_074153_create_invoices_table', 1),
	(50, '2026_06_25_074200_create_aging_ars_table', 1),
	(51, '2026_06_25_074317_create_invoice_periodes_and_remaks_table', 1),
	(52, '2026_06_25_074339_create_invoice_payments_and_summaries_table', 1),
	(53, '2026_07_01_130223_add_last_email_sent_at_to_invoice_table', 1),
	(54, '2026_07_03_095431_create_procurementos_table', 1),
	(55, '2026_07_03_112242_create_pembayarans_table', 1),
	(56, '2026_07_03_121211_create_vendoreos_table', 1),
	(57, '2026_07_04_003726_create_attachments_table', 1),
	(58, '2026_07_05_143751_add_ttd_to_invoices_table', 1),
	(59, '2026_07_06_220001_create_struktur_organisasis_table', 1),
	(60, '2026_07_06_220002_create_departemens_table', 1),
	(61, '2026_07_06_220003_create_skill_matrices_table', 1),
	(62, '2026_07_06_220004_create_presensis_table', 1),
	(63, '2026_07_06_220005_create_shift_lemburs_table', 1),
	(64, '2026_07_06_220006_create_payrolls_table', 1),
	(65, '2026_07_06_220007_create_cuti_izins_table', 1),
	(66, '2026_07_06_220008_create_kpi_appraisals_table', 1),
	(67, '2026_07_06_220009_create_resign_offboardings_table', 1),
	(68, '2026_07_06_220010_create_hrd_files_table', 1),
	(69, '2026_07_08_000001_create_kampanyes_table', 1),
	(70, '2026_07_08_000002_create_otomatisasis_table', 1),
	(71, '2026_07_08_000003_create_segmentasis_table', 1),
	(72, '2026_07_08_000004_create_loyalties_table', 1),
	(73, '2026_07_08_000005_create_afiliasis_table', 1),
	(74, '2026_07_08_000006_create_sosmedps_table', 1),
	(75, '2026_07_08_000007_create_trackingutms_table', 1),
	(76, '2026_07_08_000008_create_ads_integrations_table', 1),
	(77, '2026_07_08_000009_create_crm_prospeks_table', 1),
	(78, '2026_07_08_000010_create_penawarans_table', 1),
	(79, '2026_07_08_000011_create_sales_orders_table', 1),
	(80, '2026_07_08_000012_create_pricelist_diskons_table', 1),
	(81, '2026_07_08_000013_create_target_penjualans_table', 1),
	(82, '2026_07_08_000014_create_komisi_sales_table', 1),
	(83, '2026_07_08_000015_create_retur_penjualans_table', 1),
	(84, '2026_07_08_000016_create_signature_dokumens_table', 1),
	(85, '2026_07_08_000020_create_induk_proyeks_table', 1),
	(86, '2026_07_08_000021_create_project_plannings_table', 1),
	(87, '2026_07_08_000022_create_project_timelines_table', 1),
	(88, '2026_07_08_000023_create_project_costs_table', 1),
	(89, '2026_07_08_000024_create_project_risks_table', 1),
	(90, '2026_07_08_000025_create_dokumen_proyeks_table', 1),
	(91, '2026_07_08_000026_create_pembelian_proyeks_table', 1),
	(92, '2026_07_08_000030_create_legal_documents_table', 1),
	(93, '2026_07_08_000031_create_kontrak_aktifs_table', 1),
	(94, '2026_07_08_000032_create_review_legals_table', 1),
	(95, '2026_07_08_000033_create_hak_hukums_table', 1),
	(96, '2026_07_08_000034_create_litigasis_table', 1),
	(97, '2026_07_08_000035_create_sertifikasi_perizinans_table', 1),
	(98, '2026_07_08_000036_create_daftar_notaris_table', 1),
	(99, '2026_07_08_200001_create_itasset_management_table', 1),
	(100, '2026_07_08_200001_create_purchase_orders_table', 1),
	(101, '2026_07_08_200002_create_software_licenses_table', 1),
	(102, '2026_07_08_200002_create_vendor_pricelists_table', 1),
	(103, '2026_07_08_200003_create_approval_workflows_table', 1),
	(104, '2026_07_08_200003_create_helpdesk_supports_table', 1),
	(105, '2026_07_08_200004_create_dropshippings_table', 1),
	(106, '2026_07_08_200004_create_user_accesses_table', 1),
	(107, '2026_07_08_200005_create_network_monitorings_table', 1),
	(108, '2026_07_08_200005_create_vendor_performances_table', 1),
	(109, '2026_07_08_200006_create_cybersecurities_table', 1),
	(110, '2026_07_08_200007_create_email_domains_table', 1),
	(111, '2026_07_08_200008_create_server_clouds_table', 1),
	(112, '2026_07_08_200009_create_system_backups_table', 1),
	(113, '2026_07_08_200010_create_project_management_table', 1),
	(114, '2026_07_08_200011_create_devops_table', 1),
	(115, '2026_07_08_200012_create_policy_compliances_table', 1),
	(116, '2026_07_09_000001_create_invoice_pivot_tables', 1),
	(117, '2026_07_09_000001_recreate_it_technology_tables', 1),
	(118, '2026_07_09_000002_create_induk_assets_table', 1),
	(119, '2026_07_09_000002_create_members_table', 1),
	(120, '2026_07_09_000003_add_member_id_to_kendaraan_table', 1),
	(121, '2026_07_09_000003_create_pergerakan_assets_table', 1),
	(122, '2026_07_09_000004_change_file_attachment_to_text_in_members', 1),
	(123, '2026_07_09_000004_create_pemeliharaan_assets_table', 1),
	(124, '2026_07_09_000005_change_file_stnk_to_text_in_members', 1),
	(125, '2026_07_09_000005_create_penyusutan_assets_table', 1),
	(126, '2026_07_09_000006_create_perolehan_assets_table', 1),
	(127, '2026_07_09_000007_create_asset_dihapuskans_table', 1),
	(128, '2026_07_09_000008_create_dokumentasi_assets_table', 1),
	(129, '2026_07_09_000009_create_penanggung_jawabs_table', 1),
	(130, '2026_07_09_000010_create_audit_assets_table', 1),
	(131, '2026_07_09_210636_add_tanggal_bayar_to_kir_table', 1),
	(132, '2026_07_09_220001_add_terakhir_diajukan_to_pembayarans_table', 1),
	(133, '2026_07_09_220002_add_nominal_to_pembayarans_table', 1),
	(134, '2026_07_10_000001_add_tanggal_bayar_to_asuransi_tables', 1),
	(135, '2026_07_10_001052_add_referensi_to_bukubesars_table', 1),
	(136, '2026_07_11_124914_add_tanggal_bayar_to_gps_kendaraan_table', 1),
	(137, '2026_07_12_000001_create_reminder_service_table', 1),
	(138, '2026_07_13_145757_add_biaya_to_reminder_service_table', 1),
	(139, '2026_07_14_000001_add_sumber_to_keuangans_table', 1),
	(140, '2026_07_14_000002_change_bukubesars_to_decimal', 1),
	(141, '2026_07_14_000003_change_aging_ars_total_to_decimal', 1),
	(142, '2026_07_14_000004_add_hutang_vendor_id_to_aging_aps_table', 1),
	(143, '2026_07_22_000001_rename_limit_service_columns_in_kendaraan_table', 1),
	(144, '2026_07_22_000002_add_service_history_id_to_service_detail_table', 1),
	(145, '2026_07_25_000001_add_nominal_pelunasan_to_rentals_table', 1),
	(146, '2026_07_28_001913_add_keterangan_to_gps_kendaraan_table', 1),
	(147, '2026_07_28_004513_add_pengantaran_penjemputan_to_rentals_table', 1),
	(148, '2026_07_28_135000_drop_unique_no_pr_pembayarans', 1),
	(149, '2026_07_28_220233_add_customer_fields_to_inv_penawarans_table', 1),
	(150, '2026_07_30_073000_add_durasi_and_status_to_inv_kontraks_table', 1),
	(151, '2026_07_30_100113_add_ppn_pph_to_settings_table', 1),
	(152, '2026_07_30_120000_add_noktp_fax_to_tables', 1),
	(153, '2026_08_04_000001_add_partial_to_invoices_payment_status_enum', 1),
	(154, '2026_08_05_090000_add_foto_masalah_to_kendaraan_table', 1),
	(155, '2026_08_06_163530_add_partial_to_rentals_status_pembayaran', 1),
	(156, '2026_08_07_122443_change_bukti_to_text_in_service_detail_table', 1),
	(157, '2026_08_07_205430_add_attachment_to_service_detail_table', 1),
	(158, '2026_08_07_212700_create_service_asuransi_table', 1),
	(159, '2026_08_07_221940_add_periode_count_to_inv_summaries_table', 1),
	(160, '2026_08_07_224421_create_data_leasings_table', 1),
	(161, '2026_08_07_233110_alter_data_leasings_periode_jatuh_tempo', 1),
	(162, '2026_08_08_000519_add_customer_fields_to_inv_kontraks_table', 1),
	(163, '2026_08_08_001710_add_ketentuan_asuransi_to_inv_kontraks_table', 1),
	(164, '2026_08_08_002548_add_alamat_kedua_to_inv_kontraks_table', 1),
	(165, '2026_08_08_142516_make_biaya_nullable_in_service_asuransi_table', 1),
	(166, '2026_08_08_143244_add_file_pembayaran_name_to_invoice_payments_table', 1),
	(167, '2026_08_10_174719_add_periode_satuan_to_inv_penawarans_table', 1),
	(168, '2026_08_10_181517_add_pasal_ketentuan_to_inv_kontraks_table', 1),
	(169, '2026_08_10_203500_add_status_to_service_asuransi_table', 1),
	(170, '2026_08_10_210000_create_data_kontraks_table', 1),
	(171, '2026_08_10_211000_update_data_leasings_fk_to_data_kontraks', 1),
	(172, '2026_08_10_212000_replace_asuransi_leasing_in_data_kontraks', 1),
	(173, '2026_08_12_000001_add_ketentuan_to_inv_penawarans_table', 1),
	(174, '2026_08_13_000001_add_asuransi_fields_to_service_asuransi_table', 1),
	(175, '2026_08_13_000002_add_serial_number_to_data_kontraks_table', 1),
	(176, '2026_08_13_022717_add_jumlah_cicilan_to_data_leasings_table', 1),
	(177, '2026_08_14_000001_create_service_categories_table', 1),
	(178, '2026_08_14_000002_create_service_parts_table', 1),
	(179, '2026_08_14_000003_add_service_part_id_to_reminder_service_table', 1),
	(180, '2026_08_14_044733_add_ketentuan_plain_text_to_inv_kontraks_table', 1),
	(181, '2026_08_14_160224_add_bukti_keterangan_to_service_parts_table', 1),
	(182, '2026_08_14_170111_add_replacement_fields_to_service_parts_table', 1),
	(183, '2026_08_14_220853_add_approval_fields_to_service_history_table', 1),
	(184, '2026_08_15_000001_add_soft_delete_to_service_categories_table', 1),
	(185, '2026_08_15_000002_create_service_category_limits_table', 1),
	(186, '2026_08_15_000003_drop_soft_delete_from_service_categories_table', 1),
	(187, '2026_08_15_000004_add_status_pengeluaran_to_service_parts_table', 1),
	(188, '2026_08_15_110001_add_limit_to_service_history_status_enum', 1),
	(189, '2026_08_15_120001_add_proses_to_service_parts_status_enum', 1),
	(190, '2026_08_16_000001_add_is_request_to_service_history_table', 1),
	(191, '2026_08_18_000001_add_approval_fields_to_service_parts_table', 1),
	(192, '2026_08_18_210645_create_purchasero_items_table', 1),
	(193, '2026_08_19_000001_add_attachment_to_invoice_payments_table', 1),
	(194, '2026_08_22_000001_create_leasing_payments_table', 1),
	(195, '2026_08_22_094418_add_tanggal_bayar_to_kir_history_table', 1),
	(196, '2026_08_26_141900_add_perwakilan_fields_to_inv_kontraks_table', 1),
	(197, '2026_08_26_235700_add_no_telepon_2_to_settings_table', 1),
	(198, '2026_08_30_215748_add_divisi_to_keuangans_table', 1),
	(199, '2026_09_01_210128_add_file_attachments_to_inv_kontraks_table', 1),
	(200, '2026_09_02_111624_drop_unused_columns_from_suppliers_table', 1),
	(201, '2026_09_02_111957_add_supplier_id_to_pembayarans_table', 1),
	(202, '2026_09_02_201519_add_marketing_fields_to_supplier_table', 1),
	(203, '2026_09_02_233659_add_service_fields_to_pembayarans_table', 1),
	(204, '2026_09_02_233921_create_purchasero_service_parts_table', 1),
	(205, '2026_09_03_100300_alter_pembayarans_for_approval_system', 1),
	(206, '2026_09_03_100301_create_purchasero_approvals_table', 1),
	(207, '2026_09_03_120000_add_rekening_and_informasi_to_pembayarans', 1),
	(208, '2026_09_04_101318_add_keterangan_to_pembayarans_table', 1),
	(209, '2026_09_05_065840_add_ttd_image_to_inv_penawarans_table', 1),
	(210, '2026_09_08_044100_add_bank_fields_to_gps_kendaraan_table', 1),
	(211, '2026_09_08_054600_add_persetujuan_to_gps_kendaraan_table', 1),
	(212, '2026_09_08_063700_update_gps_kendaraan_persetujuan_and_add_pembayaran_id', 1),
	(213, '2026_09_08_075700_add_tidak_aktif_to_gps_kendaraan_status_sewa', 1),
	(214, '2026_09_08_090000_add_approval_columns_to_pajak_kendaraans_table', 1),
	(215, '2026_09_08_090001_add_approval_columns_to_asuransi_kendaraan_table', 1),
	(216, '2026_09_08_090002_add_approval_columns_to_kir_table', 1),
	(217, '2026_09_08_100000_add_bank_and_pemilik_to_pajak_kendaraans_table', 1),
	(218, '2026_09_09_000001_add_bank_columns_to_asuransi_kendaraan_table', 1),
	(219, '2026_09_09_000002_update_status_kendaraan_enum_asuransi_kendaraan', 1),
	(220, '2026_09_09_000003_add_status_to_kir_table', 1),
	(221, '2026_09_09_234708_add_status_aktif_to_pajak_kendaraans_table', 1),
	(222, '2026_09_10_000728_change_status_sewa_habis_to_expired_in_gps_kendaraan', 1),
	(223, '2026_09_10_002510_add_persetujuan_to_service_parts_and_history', 1),
	(224, '2026_09_10_004344_add_bank_fields_to_service_parts', 1),
	(225, '2026_09_10_122951_add_approval_fields_to_purchase_orders_table', 1),
	(226, '2026_09_10_212747_add_diajukan_ke_pembayaran_to_gps_kendaraan_persetujuan', 1),
	(227, '2026_09_11_110034_add_tanggal_bayar_to_gps_kendaraan_histories_table', 1),
	(228, '2026_09_12_102025_add_tanggal_buat_to_gps_kendaraan_table', 1),
	(229, '2026_09_12_104453_add_tanggal_buat_to_gps_kendaraan_histories_table', 1),
	(230, '2026_09_13_010001_add_tanggal_buat_to_pajak_kendaraans_table', 1),
	(231, '2026_09_13_010002_add_tanggal_buat_to_asuransi_kendaraan_table', 1),
	(232, '2026_09_13_010003_add_tanggal_buat_to_kir_table', 1),
	(233, '2026_09_13_010004_add_tanggal_buat_and_bank_to_pajak_histories_table', 1),
	(234, '2026_09_13_010005_add_tanggal_buat_and_bank_to_asuransi_history_table', 1),
	(235, '2026_09_13_010006_add_tanggal_buat_and_bank_to_kir_history_table', 1),
	(236, '2026_09_15_000001_create_service_incidents_table', 1),
	(237, '2026_09_15_000002_create_service_incident_parts_table', 1),
	(238, '2026_09_15_030000_fix_can_edit_ditolak_purchase_orders', 1),
	(239, '2026_09_15_090000_add_nama_rekening_to_kir_table', 1),
	(240, '2026_09_15_125000_add_keterangan_to_purchase_orders_table', 1),
	(241, '2026_09_15_213412_alter_service_incidents_move_supplier_to_parts', 1),
	(242, '2026_09_15_213638_alter_service_incidents_add_pembayaran_id', 1),
	(243, '2026_09_15_225935_create_requestfor_quotations_table', 1),
	(244, '2026_09_15_231933_add_supplier_id_to_service_parts_table', 1),
	(245, '2026_09_16_000011_add_pembayaran_id_to_service_asuransi_table', 1),
	(246, '2026_09_16_000012_create_service_asuransi_kejadians_table', 1),
	(247, '2026_09_16_131941_alter_service_parts_rename_keterangan_to_keterangan_limit', 1),
	(248, '2026_09_16_132003_alter_service_incident_parts_rename_keterangan_to_keterangan_limit', 1),
	(249, '2026_09_16_175925_alter_service_asuransi_add_tidak_aktif_status', 1),
	(250, '2026_09_16_180011_alter_service_incidents_add_tidak_aktif_status', 1),
	(251, '2026_09_16_180125_alter_service_history_add_tidak_aktif_status', 1),
	(252, '2026_09_16_180637_alter_service_parts_add_tidak_aktif_status', 1),
	(253, '2026_09_16_182158_add_pembayaran_id_to_service_history_table', 1),
	(254, '2026_09_16_185357_alter_service_history_add_aktif_remove_proses_status', 1),
	(255, '2026_09_16_185414_alter_service_parts_add_aktif_remove_proses_status', 1),
	(256, '2026_09_16_194942_add_unique_pembayaran_id_to_service_history', 1),
	(257, '2026_09_16_195318_add_unique_draft_part_to_service_parts', 1),
	(258, '2026_09_16_201430_add_bukti_pembayaran_to_service_parts_table', 1),
	(259, '2026_09_16_214849_add_limit_km_to_service_category_limits_table', 1),
	(260, '2026_09_17_002203_alter_service_category_limits_limit_km_to_bigint', 1),
	(261, '2026_09_17_100001_add_persetujuan_keterangan_to_service_tables', 1),
	(262, '2026_09_17_214806_add_bukti_bayar_to_service_asuransi_kejadians_table', 1),
	(263, '2026_09_19_000001_add_bukti_bayar_to_service_incident_parts_table', 1),
	(264, '2026_09_19_000002_add_bukti_global_to_pembayaran_approvals_action_enum', 1),
	(265, '2026_09_19_000003_add_aktif_to_service_incidents_status_enum', 1),
	(266, '2026_09_19_212800_add_limit_km_interval_to_service_category_limits_table', 1),
	(267, '2026_09_20_234142_add_nominal_original_to_pembayarans_table', 1),
	(268, '2026_09_22_215431_add_departemen_to_users_table', 1),
	(269, '2026_09_22_221747_add_pemohon_departemen_to_purchase_orders_table', 1),
	(270, '2026_09_25_000001_add_jumlah_to_service_category_limits_table', 1),
	(271, '2026_09_29_000001_add_jumlah_stok_to_service_categories', 1),
	(272, '2026_10_01_000001_add_reset_at_to_service_category_limits_table', 1),
	(273, '2026_10_02_200541_add_ditolak_pembayaran_to_persetujuan_columns', 1),
	(274, '2026_10_04_115550_add_purchase_order_id_to_service_incident_parts', 1),
	(275, '2026_10_04_200000_refactor_approval_flow_no_pending_records', 1),
	(276, '2026_10_05_000842_fix_service_incidents_pembayaran_id_foreign_key', 1),
	(277, '2026_10_06_012509_add_status_to_service_asuransi_kejadians_table', 1),
	(278, '2026_10_08_000001_expand_persetujuan_enum_service_incident_parts', 1),
	(279, '2026_10_08_221500_add_diajukan_ke_pembayaran_to_service_persetujuan', 1),
	(280, '2026_10_10_180600_add_source_tracking_to_keuangans_table', 1),
	(281, '2026_10_12_140000_add_date_fields_to_service_asuransi_kejadians_table', 1),
	(282, '2026_10_12_150000_backfill_kejadian_date_fields', 1),
	(283, '2026_10_12_160000_add_tanggal_approval_to_service_parts_table', 1),
	(284, '2026_10_12_161000_add_tanggal_approval_to_service_incident_parts_table', 1),
	(285, '2026_10_12_162000_backfill_tanggal_approval_service_parts', 1),
	(286, '2026_10_12_163000_backfill_tanggal_approval_service_incident_parts', 1),
	(287, '2026_10_18_143505_add_status_aktif_and_tanggal_approval_to_kir_pajak_asuransi_tables', 1),
	(288, '2026_10_25_000001_create_kehilangans_table', 1),
	(289, '2026_10_25_000002_create_laporan_kehilangans_table', 1),
	(290, '2026_10_25_000003_add_hilang_to_kendaraan_status_enum', 1),
	(291, '2026_10_26_193544_add_soft_deletes_to_kendaraan_table', 1),
	(292, '2026_10_26_200000_add_kendaraan_snapshot_to_kehilangans_table', 1),
	(293, '2026_10_26_200001_backfill_kendaraan_snapshot', 1),
	(294, '2026_10_26_214613_create_ceklist_kondisi_table', 1),
	(295, '2026_10_26_214822_remove_foto_dalam_ket_dalam_from_ceklist_kondisi_table', 1),
	(296, '2026_10_26_221432_add_ttd_to_ceklist_kondisi_table', 1),
	(297, '2026_11_01_000001_create_serahterima_book_table', 1),
	(298, '2026_11_01_000002_create_serahterima_kontrak_table', 1),
	(299, '2026_11_01_191957_update_users_table_add_regis_status', 1),
	(300, '2026_11_02_000001_update_users_table_status_enum_add_regis', 1),
	(301, '2026_11_02_000002_fix_users_foto_path', 1),
	(302, '2026_11_03_000001_fix_serahterima_kontrak_foreign_key', 1),
	(303, '2026_11_03_175530_add_ban_detail_to_ceklist_kondisi_table', 1),
	(304, '2026_11_03_180000_add_kelengkapan_keselamatan_dokumen_to_ceklist_kondisi', 1),
	(305, '2026_11_03_181000_add_pemeriksaan_khusus_truck_to_ceklist_kondisi', 1),
	(306, '2026_11_03_212034_add_truck_peralatan_to_ceklist_kondisi_table', 1),
	(307, '2026_11_05_000001_add_foto_tambahan_to_ceklist_kondisi_table', 1),
	(308, '2026_11_05_000002_add_ban_ganda_to_ceklist_kondisi_table', 1),
	(309, '2026_11_05_000003_drop_ban_keausan_from_ceklist_kondisi_table', 1),
	(310, '2026_11_05_000004_drop_peralatan_darurat_from_ceklist_kondisi_table', 1),
	(311, '2026_11_05_000005_add_sim_types_to_ceklist_kondisi_table', 1),
	(312, '2026_11_05_000006_replace_sim_fields_in_ceklist_kondisi_table', 1),
	(313, '2026_11_05_081103_add_foto_tambahan_to_ceklist_kondisi_table', 1),
	(314, '2026_11_06_155657_reorganize_lampu_fields_in_ceklist_kondisi_table', 1),
	(315, '2026_11_06_161540_drop_pemakaian_bbm_from_ceklist_kondisi_table', 1),
	(316, '2026_11_07_000001_add_no_rental_to_rentals_table', 1),
	(317, '2026_11_07_115336_add_no_rental_to_rentals_table', 1),
	(318, '2026_11_07_115339_add_no_rental_to_rentals_table', 1),
	(319, '2026_11_07_194246_alter_rentals_make_metode_jenis_nullable', 1),
	(320, '2026_11_07_194250_alter_rentals_make_metode_jenis_nullable', 1),
	(321, '2026_11_07_200000_alter_rentals_make_metode_jenis_nullable', 1),
	(322, '2026_11_08_000001_add_rental_id_to_inv_penawaran_items', 1),
	(323, '2026_11_08_231114_add_status_to_inv_penawaran_table', 1),
	(324, '2026_11_08_231119_add_status_to_inv_penawaran_table', 1),
	(325, '2026_11_10_000001_create_sopirs_table', 1),
	(326, '2026_11_10_000002_add_sopir_fields_to_rentals_table', 1),
	(327, '2026_11_10_000003_create_pembayaran_sopirs_table', 1),
	(328, '2026_11_10_000004_create_batas_zonas_table', 1),
	(329, '2026_11_10_000005_add_status_bayar_to_sopirs_table', 1),
	(330, '2026_11_10_000010_rename_status_kerja_and_add_new_columns_to_sopirs', 1),
	(331, '2026_11_10_000011_add_personal_data_to_sopirs_table', 1),
	(332, '2026_11_10_000012_create_sopir_keluargas_table', 1),
	(333, '2026_11_11_135459_add_zona_harga_lampiran_sopir_to_rentals_table', 1),
	(334, '2026_11_11_140000_add_zona_harga_lampiran_sopir_to_rentals', 1),
	(335, '2026_11_11_150000_add_total_biaya_sopir_and_rename_harga_to_rentals', 1),
	(336, '2026_11_12_000001_add_status_pembookingan_to_rentals_table', 1),
	(337, '2026_11_12_000002_add_biaya_sopir_aktif_to_rentals_table', 1),
	(338, '2026_11_12_140950_add_status_pembookingan_to_rentals_table', 1),
	(339, '2026_11_12_190000_add_tarif_sopir_to_rentals_table', 1),
	(340, '2026_11_12_200000_create_laporan_bookings_table', 1),
	(341, '2026_11_14_210000_rename_harga_sewa_to_saldo_pengeluaran_in_laporan_bookings', 1),
	(342, '2026_11_15_144248_rename_harga_sewa_columns_in_laporan_bookings_table', 1),
	(343, '2026_11_16_171148_add_akomodasi_to_rentals_table', 1),
	(344, '2026_11_16_171150_add_akomodasi_to_rentals_table', 1),
	(345, '2026_11_16_171200_add_akomodasi_to_rentals_table', 1),
	(346, '2026_11_18_000001_add_ppn_pph_to_rentals_table', 1),
	(347, '2026_11_18_000002_create_bookings_table', 1),
	(348, '2026_11_18_205849_add_ppn_pph_to_rentals_table', 1),
	(349, '2026_11_18_205854_add_ppn_pph_to_rentals_table', 1),
	(350, '2026_11_23_000001_add_ppn_rekening_to_invoices_and_rentals_table', 1),
	(351, '2026_11_23_000001_add_subtotal_to_rentals_table', 1),
	(352, '2026_11_23_200000_add_no_rental_to_invoices_table', 1),
	(353, '2026_11_24_150001_add_no_rental_to_inv_kontraks_and_invoices_tables', 1),
	(354, '2026_11_24_150005_add_no_rental_to_kontraks_invoices', 1),
	(355, '2026_11_24_171912_add_id_penawaran_to_bookings_table', 1),
	(356, '2026_11_24_add_no_rental_to_kontraks_invoices', 1),
	(357, '2026_11_24_add_tipe_rental_biaya_perkendaraan_to_rentals', 1),
	(358, '2026_11_29_000001_alter_invoice_periodes_remaks_for_new_ui', 1),
	(359, '2026_12_01_003946_add_remark_to_invoices_table', 1),
	(360, '2026_12_04_100000_add_kendaraan_id_to_laporan_bookings_table', 1),
	(361, '2026_12_04_120000_add_tf_sopir_to_rentals_table', 1),
	(362, '2026_12_04_151120_add_kendaraan_id_to_laporan_bookings_table', 1),
	(363, '2026_12_05_115009_add_status_sopir_to_sopirs_table', 1),
	(364, '2026_12_05_120000_add_grand_total_to_inv_penawarans_table', 1),
	(365, '2026_12_05_130000_fix_kendaraan_id_type_in_laporan_bookings', 1),
	(366, '2026_12_08_182100_alter_rentals_bukti_tf_sopir_to_text', 1),
	(367, '2026_12_08_182138_alter_rentals_bukti_tf_sopir_to_text', 1),
	(368, '2026_12_08_182142_alter_rentals_bukti_tf_sopir_to_text', 1),
	(369, '2026_12_12_000001_alter_kendaraan_nopol_nullable', 1),
	(370, '2026_12_12_100000_add_detail_fields_to_serahterima_tables', 1),
	(371, '2026_12_12_110000_drop_tanggal_from_serahterima_tables', 1),
	(372, '2026_12_12_114916_alter_kendaraan_nopol_nullable', 1),
	(373, '2026_12_12_114919_alter_kendaraan_nopol_nullable', 1),
	(374, '2026_12_12_120000_replace_catatan_with_catatan_keluar_masuk', 1),
	(375, '2026_12_12_130000_replace_kondisi_kilometer_with_keluar_masuk', 1),
	(376, '2026_12_12_163223_add_nama_penerima_penyerah_masuk_to_serahterima_tables', 1),
	(377, '_disabled_2026_09_05_093800_rename_purchasero_tables_to_pembayaran', 1),
	(378, '2026_12_17_234158_add_batch_tracking_to_purchase_orders', 2),
	(379, '2026_12_17_234224_add_linked_record_to_pembayarans', 2);

-- Dumping structure for table apyrent.network_monitorings
CREATE TABLE IF NOT EXISTS `network_monitorings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_public` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_koneksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bandwidth` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `downtime` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.network_monitorings: ~0 rows (approximately)

-- Dumping structure for table apyrent.otomatisasis
CREATE TABLE IF NOT EXISTS `otomatisasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `workflow_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_workflow` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trigger_event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `syarat_tambahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delay_aksi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `otomatisasis_workflow_id_unique` (`workflow_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.otomatisasis: ~0 rows (approximately)

-- Dumping structure for table apyrent.pajak_histories
CREATE TABLE IF NOT EXISTS `pajak_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pajak_kendaraan_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `jenis_pajak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diperpanjang_pada` timestamp NOT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pajak_histories_pajak_kendaraan_id_foreign` (`pajak_kendaraan_id`),
  KEY `pajak_histories_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `pajak_histories_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pajak_histories_pajak_kendaraan_id_foreign` FOREIGN KEY (`pajak_kendaraan_id`) REFERENCES `pajak_kendaraans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pajak_histories: ~0 rows (approximately)

-- Dumping structure for table apyrent.pajak_kendaraans
CREATE TABLE IF NOT EXISTS `pajak_kendaraans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `jenis_pajak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `status` enum('belum_bayar','sudah_bayar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar',
  `status_aktif` enum('tidak_aktif','aktif','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tidak_aktif',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembayaran_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `persetujuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Tanggal saat pembayaran disetujui',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pajak_kendaraans_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `pajak_kendaraans_purchase_order_id_foreign` (`purchase_order_id`),
  CONSTRAINT `pajak_kendaraans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pajak_kendaraans_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pajak_kendaraans: ~0 rows (approximately)

-- Dumping structure for table apyrent.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table apyrent.payrolls
CREATE TABLE IF NOT EXISTS `payrolls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gaji_pokok` decimal(15,2) NOT NULL,
  `tunjangan` decimal(15,2) NOT NULL,
  `thr` decimal(15,2) NOT NULL,
  `bpjs` decimal(15,2) NOT NULL,
  `pph21` decimal(15,2) NOT NULL,
  `total_gaji` decimal(15,2) NOT NULL,
  `slip_gaji` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.payrolls: ~0 rows (approximately)

-- Dumping structure for table apyrent.pembayarans
CREATE TABLE IF NOT EXISTS `pembayarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_pr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `departemen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_pembayaran` enum('belanja','service') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belanja',
  `kendaraan_id` bigint unsigned DEFAULT NULL,
  `tanggal_service` date DEFAULT NULL,
  `kilometer` bigint DEFAULT NULL,
  `keluhan` text COLLATE utf8mb4_unicode_ci,
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_tambahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penerima` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pemohon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `barang_jasa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_barang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` bigint DEFAULT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alasan_permintaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `informasi` text COLLATE utf8mb4_unicode_ci,
  `nominal` bigint DEFAULT NULL,
  `nominal_original` bigint DEFAULT NULL COMMENT 'Total nominal sebelum partial approval (approved + rejected)',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Jenis pengeluaran: asuransi_kendaraan, pajak, service_part, gps, kir, stnk, service_asuransi',
  `source_data` json DEFAULT NULL COMMENT 'All fields from original form in JSON format',
  `target_id` bigint unsigned DEFAULT NULL COMMENT 'ID record di tabel tujuan setelah approved',
  `linked_record_id` bigint unsigned DEFAULT NULL,
  `linked_record_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `can_edit` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Flag untuk allow/disallow edit',
  `disetujui_oleh` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_persetujuan` date DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `terakhir_diajukan` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayarans_supplier_id_foreign` (`supplier_id`),
  KEY `pembayarans_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `idx_pembayarans_source_type` (`source_type`),
  KEY `idx_pembayarans_target_id` (`target_id`),
  KEY `idx_pembayarans_status_source` (`status`,`source_type`),
  KEY `idx_pembayaran_linked_record` (`linked_record_type`,`linked_record_id`),
  CONSTRAINT `pembayarans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pembayarans_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pembayarans: ~0 rows (approximately)

-- Dumping structure for table apyrent.pembayaran_approvals
CREATE TABLE IF NOT EXISTS `pembayaran_approvals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pembayaran_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `action` enum('approved','rejected','bukti_global','submitted','approved_partial') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Approval action',
  `catatan` text COLLATE utf8mb4_unicode_ci COMMENT 'Notes from approver',
  `bukti_files` json DEFAULT NULL COMMENT 'Array of uploaded bukti files',
  `attachment_files` json DEFAULT NULL COMMENT 'Array of uploaded attachment files (optional)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_approvals_pembayaran` (`pembayaran_id`),
  KEY `idx_approvals_user` (`user_id`),
  KEY `idx_approvals_action` (`action`),
  KEY `idx_approvals_created` (`created_at`),
  CONSTRAINT `pembayaran_approvals_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pembayaran_approvals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pembayaran_approvals: ~0 rows (approximately)

-- Dumping structure for table apyrent.pembayaran_items
CREATE TABLE IF NOT EXISTS `pembayaran_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pembayaran_id` bigint unsigned NOT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `part_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int NOT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_satuan` decimal(15,2) DEFAULT NULL,
  `subtotal` decimal(15,2) DEFAULT NULL,
  `spesifikasi` text COLLATE utf8mb4_unicode_ci,
  `merk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `bukti` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayaran_items_pembayaran_id_foreign` (`pembayaran_id`),
  CONSTRAINT `pembayaran_items_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pembayaran_items: ~0 rows (approximately)

-- Dumping structure for table apyrent.pembayaran_service_parts
CREATE TABLE IF NOT EXISTS `pembayaran_service_parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pembayaran_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `nama_part` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `merk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_pasang` date NOT NULL,
  `kilometer_pasang` bigint NOT NULL DEFAULT '0',
  `kondisi` enum('Baik','Rusak','Perlu Ganti') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `status_part` enum('Proses','Terpasang','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Proses',
  `interval_nilai` int NOT NULL DEFAULT '1',
  `interval_satuan` enum('hari','minggu','bulan','tahun') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bulan',
  `biaya` bigint NOT NULL DEFAULT '0',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `is_over_limit` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayaran_service_parts_pembayaran_id_foreign` (`pembayaran_id`),
  KEY `pembayaran_service_parts_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `pembayaran_service_parts_category_id_foreign` (`category_id`),
  CONSTRAINT `pembayaran_service_parts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pembayaran_service_parts_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pembayaran_service_parts_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pembayaran_service_parts: ~0 rows (approximately)

-- Dumping structure for table apyrent.pembayaran_sopirs
CREATE TABLE IF NOT EXISTS `pembayaran_sopirs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sopir_id` bigint unsigned NOT NULL,
  `rental_id` bigint unsigned NOT NULL,
  `nama_sopir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_bayar` bigint NOT NULL DEFAULT '0',
  `bukti_transfer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','terkirim','diterima') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terkirim',
  `tanggal_pembayaran` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayaran_sopirs_sopir_id_foreign` (`sopir_id`),
  KEY `pembayaran_sopirs_rental_id_foreign` (`rental_id`),
  CONSTRAINT `pembayaran_sopirs_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pembayaran_sopirs_sopir_id_foreign` FOREIGN KEY (`sopir_id`) REFERENCES `sopirs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pembayaran_sopirs: ~0 rows (approximately)

-- Dumping structure for table apyrent.pembelian_proyeks
CREATE TABLE IF NOT EXISTS `pembelian_proyeks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pr_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_diminta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` bigint NOT NULL DEFAULT '0',
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimasi_harga` bigint NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_permintaan` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembelian_proyeks_pr_no_unique` (`pr_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pembelian_proyeks: ~0 rows (approximately)

-- Dumping structure for table apyrent.pemeliharaan_assets
CREATE TABLE IF NOT EXISTS `pemeliharaan_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_service` date NOT NULL,
  `jenis_service` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal_selanjutnya` date DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pemeliharaan_assets: ~0 rows (approximately)

-- Dumping structure for table apyrent.penanggung_jawabs
CREATE TABLE IF NOT EXISTS `penanggung_jawabs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_penempatan` date NOT NULL,
  `divisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.penanggung_jawabs: ~0 rows (approximately)

-- Dumping structure for table apyrent.penawarans
CREATE TABLE IF NOT EXISTS `penawarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_quotation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk_jasa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` bigint NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valid_sampai` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penawarans_no_quotation_unique` (`no_quotation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.penawarans: ~0 rows (approximately)

-- Dumping structure for table apyrent.penyusutan_assets
CREATE TABLE IF NOT EXISTS `penyusutan_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` year NOT NULL,
  `nilai_awal` decimal(15,2) NOT NULL,
  `akumulasi_penyusutan` decimal(15,2) NOT NULL,
  `nilai_buku` decimal(15,2) NOT NULL,
  `metode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.penyusutan_assets: ~0 rows (approximately)

-- Dumping structure for table apyrent.pergerakan_assets
CREATE TABLE IF NOT EXISTS `pergerakan_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pergerakan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dari_lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ke_lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dilakukan_oleh` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disetujui_oleh` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pergerakan_assets: ~0 rows (approximately)

-- Dumping structure for table apyrent.perolehan_assets
CREATE TABLE IF NOT EXISTS `perolehan_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal_perolehan` date NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_pembelian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.perolehan_assets: ~0 rows (approximately)

-- Dumping structure for table apyrent.policy_compliances
CREATE TABLE IF NOT EXISTS `policy_compliances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `versi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_berlaku` date NOT NULL,
  `tanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sertifikasi_terkait` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.policy_compliances: ~0 rows (approximately)

-- Dumping structure for table apyrent.presensis
CREATE TABLE IF NOT EXISTS `presensis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `metode_presensi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_presensi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Hadir','Alpa','Izin','Terlambat') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.presensis: ~0 rows (approximately)

-- Dumping structure for table apyrent.pricelist_diskons
CREATE TABLE IF NOT EXISTS `pricelist_diskons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_harga` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_normal` decimal(15,2) NOT NULL,
  `diskon` decimal(5,2) NOT NULL DEFAULT '0.00',
  `harga_diskon` decimal(15,2) NOT NULL,
  `periode_mulai` date NOT NULL,
  `periode_selesai` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pricelist_diskons_id_harga_unique` (`id_harga`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.pricelist_diskons: ~0 rows (approximately)

-- Dumping structure for table apyrent.procurementos
CREATE TABLE IF NOT EXISTS `procurementos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `workflow_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_workflow` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trigger_event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `syarat_tambahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aksi_dilakukan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delay_aksi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `procurementos_workflow_id_unique` (`workflow_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.procurementos: ~0 rows (approximately)

-- Dumping structure for table apyrent.project_costs
CREATE TABLE IF NOT EXISTS `project_costs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_biaya` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimasi` decimal(15,2) NOT NULL DEFAULT '0.00',
  `realisasi` decimal(15,2) NOT NULL DEFAULT '0.00',
  `selisih` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.project_costs: ~0 rows (approximately)

-- Dumping structure for table apyrent.project_management
CREATE TABLE IF NOT EXISTS `project_management` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pic_proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimasi_waktu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `progres` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.project_management: ~0 rows (approximately)

-- Dumping structure for table apyrent.project_plannings
CREATE TABLE IF NOT EXISTS `project_plannings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahapan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `durasi` bigint NOT NULL DEFAULT '0',
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.project_plannings: ~0 rows (approximately)

-- Dumping structure for table apyrent.project_risks
CREATE TABLE IF NOT EXISTS `project_risks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `risiko` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dampak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kemungkinan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mitigasi` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.project_risks: ~0 rows (approximately)

-- Dumping structure for table apyrent.project_timelines
CREATE TABLE IF NOT EXISTS `project_timelines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `proyek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deadline` date NOT NULL,
  `reminder` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.project_timelines: ~0 rows (approximately)

-- Dumping structure for table apyrent.purchase_orders
CREATE TABLE IF NOT EXISTS `purchase_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `po_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_po` date NOT NULL,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemohon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departemen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terkait_rfq` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_harga` bigint NOT NULL,
  `status_po` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `tanggal_terima` date DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `keterangan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Type: gps, asuransi_kendaraan, pajak, etc',
  `source_data` json DEFAULT NULL COMMENT 'Raw form data from submission',
  `status` enum('Pending','Disetujui','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `disetujui_oleh` bigint unsigned DEFAULT NULL,
  `tanggal_persetujuan` datetime DEFAULT NULL,
  `catatan_approval` text COLLATE utf8mb4_unicode_ci COMMENT 'Approval notes from admin',
  `pembayaran_id` bigint unsigned DEFAULT NULL,
  `linked_record_id` bigint unsigned DEFAULT NULL,
  `linked_record_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `can_edit` tinyint(1) NOT NULL DEFAULT '0',
  `terakhir_diajukan` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_orders_disetujui_oleh_foreign` (`disetujui_oleh`),
  KEY `purchase_orders_pembayaran_id_foreign` (`pembayaran_id`),
  KEY `purchase_orders_batch_id_index` (`batch_id`),
  KEY `idx_po_linked_record` (`linked_record_type`,`linked_record_id`),
  CONSTRAINT `purchase_orders_disetujui_oleh_foreign` FOREIGN KEY (`disetujui_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.purchase_orders: ~0 rows (approximately)

-- Dumping structure for table apyrent.rekonsiliasi_bank
CREATE TABLE IF NOT EXISTS `rekonsiliasi_bank` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date DEFAULT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `status_rekonsiliasi` enum('matched','unmatched','Pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `invoice_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `va` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.rekonsiliasi_bank: ~0 rows (approximately)

-- Dumping structure for table apyrent.reminder_service
CREATE TABLE IF NOT EXISTS `reminder_service` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `service_part_id` bigint unsigned DEFAULT NULL,
  `nama_reminder` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `interval_nilai` bigint NOT NULL DEFAULT '1',
  `interval_satuan` enum('hari','minggu','bulan','tahun') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bulan',
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `biaya` decimal(15,2) DEFAULT NULL,
  `status` enum('aktif','jatuh_tempo','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `sudah_dibuat_masalah` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reminder_service_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `reminder_service_service_part_id_foreign` (`service_part_id`),
  CONSTRAINT `reminder_service_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reminder_service_service_part_id_foreign` FOREIGN KEY (`service_part_id`) REFERENCES `service_parts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.reminder_service: ~0 rows (approximately)

-- Dumping structure for table apyrent.rentals
CREATE TABLE IF NOT EXISTS `rentals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_rental` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `tipe_rental` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biaya_perkendaraan` decimal(15,2) DEFAULT NULL,
  `member_id` bigint unsigned NOT NULL,
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `tujuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tujuan_perjalanan` enum('dalam_kota','luar_kota') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_pengantaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_penjemputan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `durasi_jam` bigint DEFAULT NULL,
  `durasi_hari` bigint DEFAULT NULL,
  `durasi_bulan` bigint DEFAULT NULL,
  `biaya_dasar` bigint NOT NULL DEFAULT '0',
  `biaya_tambahan_total` bigint NOT NULL DEFAULT '0',
  `subtotal` bigint DEFAULT NULL,
  `total_biaya` bigint NOT NULL DEFAULT '0',
  `ppn` decimal(5,2) DEFAULT NULL COMMENT 'PPN dalam persen (%)',
  `pph` decimal(5,2) DEFAULT NULL COMMENT 'PPH dalam persen (%)',
  `nama_bank_ppn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening_ppn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pemilik_ppn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode_pembayaran` enum('tunai','transfer') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_pembayaran` enum('lunas','dp') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nominal_dp` bigint DEFAULT NULL,
  `nama_driver` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_driver` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biaya_driver` bigint DEFAULT NULL,
  `bukti_lunas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_dp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_pelunasan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nominal_pelunasan` bigint DEFAULT NULL,
  `status_pembayaran` enum('belum_bayar','dp','partial','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar',
  `status` enum('Pending','booking','aktif','selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `status_kunci` enum('lepas_kunci','dengan_sopir') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lepas_kunci',
  `sopir_id` bigint unsigned DEFAULT NULL,
  `status_sopir` enum('lunas','belum') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `status_pembookingan` enum('include','exclude') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Include: biaya sopir masuk total | Exclude: hanya laporan, zona tetap masuk',
  `biaya_sopir_aktif` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Toggle untuk aktifkan input biaya sopir tambahan (bensin,tol,parkir,makan) - khusus untuk EXCLUDE',
  `zona` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_zona` int DEFAULT NULL,
  `akomodasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_akomodasi` int DEFAULT '0',
  `biaya_bensin` bigint NOT NULL DEFAULT '0',
  `biaya_toll` bigint NOT NULL DEFAULT '0',
  `biaya_parkir` bigint NOT NULL DEFAULT '0',
  `uang_makan` bigint NOT NULL DEFAULT '0',
  `total_biaya_sopir` bigint NOT NULL DEFAULT '0',
  `tf_sopir` decimal(15,2) DEFAULT NULL,
  `bukti_tf_sopir` text COLLATE utf8mb4_unicode_ci,
  `tarif_sopir` decimal(15,2) DEFAULT NULL,
  `lampiran` text COLLATE utf8mb4_unicode_ci,
  `lampiran_sopir` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pakai_batas_biaya` tinyint(1) NOT NULL DEFAULT '0',
  `batas_biaya` decimal(15,2) DEFAULT NULL,
  `durasi_tahun` bigint DEFAULT NULL,
  `invoice` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelayakan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rentals_user_id_foreign` (`user_id`),
  KEY `rentals_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `rentals_member_id_foreign` (`member_id`),
  KEY `rentals_no_rental_index` (`no_rental`),
  KEY `rentals_sopir_id_foreign` (`sopir_id`),
  CONSTRAINT `rentals_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rentals_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rentals_sopir_id_foreign` FOREIGN KEY (`sopir_id`) REFERENCES `sopirs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rentals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.rentals: ~0 rows (approximately)

-- Dumping structure for table apyrent.rental_biaya_tambahan
CREATE TABLE IF NOT EXISTS `rental_biaya_tambahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_id` bigint unsigned NOT NULL,
  `biaya_tambahan_id` bigint unsigned NOT NULL,
  `jumlah` bigint NOT NULL DEFAULT '1',
  `subtotal` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rental_biaya_tambahan_rental_id_foreign` (`rental_id`),
  KEY `rental_biaya_tambahan_biaya_tambahan_id_foreign` (`biaya_tambahan_id`),
  CONSTRAINT `rental_biaya_tambahan_biaya_tambahan_id_foreign` FOREIGN KEY (`biaya_tambahan_id`) REFERENCES `biaya_tambahans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rental_biaya_tambahan_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.rental_biaya_tambahan: ~0 rows (approximately)

-- Dumping structure for table apyrent.requestfor_quotations
CREATE TABLE IF NOT EXISTS `requestfor_quotations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_rfq` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_rfq` date NOT NULL,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_barang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kuantitas` int NOT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_estimasi` int DEFAULT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `status_rfq` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `requestfor_quotations_id_rfq_unique` (`id_rfq`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.requestfor_quotations: ~0 rows (approximately)

-- Dumping structure for table apyrent.resign_offboardings
CREATE TABLE IF NOT EXISTS `resign_offboardings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_terakhir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_resign` date NOT NULL,
  `alasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_offboarding` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `serah_terima` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.resign_offboardings: ~0 rows (approximately)

-- Dumping structure for table apyrent.retur_penjualans
CREATE TABLE IF NOT EXISTS `retur_penjualans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_retur` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `no_order` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` bigint NOT NULL,
  `alasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_retur` decimal(15,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `retur_penjualans_no_retur_unique` (`no_retur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.retur_penjualans: ~0 rows (approximately)

-- Dumping structure for table apyrent.review_legals
CREATE TABLE IF NOT EXISTS `review_legals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `pemohon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_review` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pic_legal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.review_legals: ~0 rows (approximately)

-- Dumping structure for table apyrent.sales_orders
CREATE TABLE IF NOT EXISTS `sales_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk_jasa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` bigint NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `status_order` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sales` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_orders_order_no_unique` (`order_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.sales_orders: ~0 rows (approximately)

-- Dumping structure for table apyrent.segmentasis
CREATE TABLE IF NOT EXISTS `segmentasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `segment_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `segment_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `segmentation_criteria` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_count` bigint NOT NULL DEFAULT '0',
  `campaign_goal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `segmentasis_segment_code_unique` (`segment_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.segmentasis: ~0 rows (approximately)

-- Dumping structure for table apyrent.serahterima_book
CREATE TABLE IF NOT EXISTS `serahterima_book` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_rental` bigint unsigned NOT NULL,
  `jam_keluar` time DEFAULT NULL,
  `jam_masuk` time DEFAULT NULL,
  `kondisi_kendaraan_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_kendaraan_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kilometer_masuk` int DEFAULT NULL,
  `kilometer_keluar` int DEFAULT NULL,
  `indikator_bbm_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Level BBM saat keluar (1/4, 1/2, 3/4, Full, Empty)',
  `indikator_bbm_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Level BBM saat masuk (1/4, 1/2, 3/4, Full, Empty)',
  `nama_penerima_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penerima_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penyerah_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penyerah_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `file_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_masuk` text COLLATE utf8mb4_unicode_ci,
  `catatan_keluar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `serahterima_book_id_rental_foreign` (`id_rental`),
  CONSTRAINT `serahterima_book_id_rental_foreign` FOREIGN KEY (`id_rental`) REFERENCES `rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.serahterima_book: ~0 rows (approximately)

-- Dumping structure for table apyrent.serahterima_kontrak
CREATE TABLE IF NOT EXISTS `serahterima_kontrak` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `idkontrak` bigint unsigned DEFAULT NULL,
  `id_rental` bigint unsigned NOT NULL,
  `jam_keluar` time DEFAULT NULL,
  `jam_masuk` time DEFAULT NULL,
  `kondisi_kendaraan_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_kendaraan_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kilometer_masuk` int DEFAULT NULL,
  `kilometer_keluar` int DEFAULT NULL,
  `indikator_bbm_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Level BBM saat keluar (1/4, 1/2, 3/4, Full, Empty)',
  `indikator_bbm_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Level BBM saat masuk (1/4, 1/2, 3/4, Full, Empty)',
  `nama_penerima_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penerima_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penyerah_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penyerah_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `file_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_keluar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_masuk` text COLLATE utf8mb4_unicode_ci,
  `catatan_keluar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `serahterima_kontrak_id_rental_foreign` (`id_rental`),
  KEY `serahterima_kontrak_idkontrak_foreign` (`idkontrak`),
  CONSTRAINT `serahterima_kontrak_id_rental_foreign` FOREIGN KEY (`id_rental`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  CONSTRAINT `serahterima_kontrak_idkontrak_foreign` FOREIGN KEY (`idkontrak`) REFERENCES `inv_kontraks` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.serahterima_kontrak: ~0 rows (approximately)

-- Dumping structure for table apyrent.sertifikasi_perizinans
CREATE TABLE IF NOT EXISTS `sertifikasi_perizinans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instansi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berlaku_hingga` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.sertifikasi_perizinans: ~0 rows (approximately)

-- Dumping structure for table apyrent.server_clouds
CREATE TABLE IF NOT EXISTS `server_clouds` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_server` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_server` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `os` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider_cloud` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `backup_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.server_clouds: ~0 rows (approximately)

-- Dumping structure for table apyrent.service
CREATE TABLE IF NOT EXISTS `service` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama_service` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya_default` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_user_id_foreign` (`user_id`),
  CONSTRAINT `service_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_asuransi
CREATE TABLE IF NOT EXISTS `service_asuransi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `nama_asuransi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_asuransi_id` bigint unsigned DEFAULT NULL,
  `tanggal_service` date NOT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `kilometer` decimal(12,2) NOT NULL DEFAULT '0.00',
  `biaya` decimal(15,2) DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `bukti` text COLLATE utf8mb4_unicode_ci,
  `attachment` text COLLATE utf8mb4_unicode_ci,
  `status` enum('bermasalah','selesai','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bermasalah',
  `pembayaran_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `persetujuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_asuransi_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `service_asuransi_jenis_asuransi_id_foreign` (`jenis_asuransi_id`),
  KEY `service_asuransi_pembayaran_id_foreign` (`pembayaran_id`),
  CONSTRAINT `service_asuransi_jenis_asuransi_id_foreign` FOREIGN KEY (`jenis_asuransi_id`) REFERENCES `jenis_asuransi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_asuransi_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_asuransi_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_asuransi: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_asuransi_kejadians
CREATE TABLE IF NOT EXISTS `service_asuransi_kejadians` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_asuransi_id` bigint unsigned NOT NULL,
  `tanggal` date DEFAULT NULL COMMENT 'Tanggal service (copied from parent service_asuransi)',
  `periode_mulai` date DEFAULT NULL COMMENT 'Awal periode asuransi',
  `periode_selesai` date DEFAULT NULL COMMENT 'Akhir periode asuransi',
  `nama_kejadian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` int NOT NULL DEFAULT '0',
  `lampiran` json DEFAULT NULL,
  `bukti_bayar` json DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan' COMMENT 'diajukan | disetujui | ditolak',
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Timestamp saat kejadian di-approve (NULL jika belum/ditolak)',
  `catatan_penolakan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_asuransi_kejadians_service_asuransi_id_foreign` (`service_asuransi_id`),
  CONSTRAINT `service_asuransi_kejadians_service_asuransi_id_foreign` FOREIGN KEY (`service_asuransi_id`) REFERENCES `service_asuransi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_asuransi_kejadians: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_categories
CREATE TABLE IF NOT EXISTS `service_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_stok` int unsigned NOT NULL DEFAULT '0' COMMENT 'Jumlah stok fisik part untuk kategori ini',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_categories_nama_unique` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_categories: ~8 rows (approximately)
INSERT INTO `service_categories` (`id`, `nama`, `jumlah_stok`, `created_at`, `updated_at`) VALUES
	(1, 'Mesin', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54'),
	(2, 'Kaki-kaki', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54'),
	(3, 'Elektrikal', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54'),
	(4, 'Ban', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54'),
	(5, 'Transmisi', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54'),
	(6, 'AC', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54'),
	(7, 'Bodi', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54'),
	(8, 'Lainnya', 0, '2026-12-17 15:56:54', '2026-12-17 15:56:54');

-- Dumping structure for table apyrent.service_category_limits
CREATE TABLE IF NOT EXISTS `service_category_limits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `limit_nilai` int NOT NULL DEFAULT '1',
  `limit_satuan` enum('hari','minggu','bulan','tahun') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tahun',
  `limit_km` bigint DEFAULT NULL COMMENT 'Batas KM per penggantian part dalam kategori ini (opsional)',
  `limit_km_interval` bigint DEFAULT NULL COMMENT 'Interval KM tetap per penggantian part. limit_km akan diupdate = limit_km + limit_km_interval setiap kali pembayaran diapprove.',
  `jumlah` smallint unsigned DEFAULT NULL COMMENT 'Batas jumlah part aktif per kategori per kendaraan. null = tidak dibatasi.',
  `reset_at` timestamp NULL DEFAULT NULL,
  `limit_price` bigint DEFAULT NULL COMMENT 'Batas harga maksimal biaya part (Rp)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_kendaraan_category` (`kendaraan_id`,`category_id`),
  KEY `service_category_limits_category_id_foreign` (`category_id`),
  CONSTRAINT `service_category_limits_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_category_limits_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_category_limits: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_detail
CREATE TABLE IF NOT EXISTS `service_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `service_history_id` bigint unsigned DEFAULT NULL,
  `tanggal_service` date NOT NULL,
  `kilometer` bigint NOT NULL DEFAULT '0',
  `status` enum('Layak','Tidak Layak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Layak',
  `biaya` bigint NOT NULL DEFAULT '0',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `bukti` text COLLATE utf8mb4_unicode_ci,
  `attachment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_detail_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `service_detail_service_history_id_foreign` (`service_history_id`),
  CONSTRAINT `service_detail_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_detail_service_history_id_foreign` FOREIGN KEY (`service_history_id`) REFERENCES `service_history` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_detail: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_history
CREATE TABLE IF NOT EXISTS `service_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `keluhan` text COLLATE utf8mb4_unicode_ci,
  `kilometer` bigint NOT NULL DEFAULT '0',
  `total_biaya` bigint NOT NULL DEFAULT '0',
  `status` enum('aktif','terpasang','selesai','limit','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tidak_aktif',
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maks_bulanan` bigint NOT NULL DEFAULT '0',
  `biaya_tahunan` bigint NOT NULL DEFAULT '0',
  `status_pengeluaran` enum('stabil','overservice') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'stabil',
  `status_approval` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `persetujuan` enum('Pending','Diajukan ke Pembayaran','Disetujui','Ditolak','Ditolak Pembayaran') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_request` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'true = dibuat via Request Part (butuh approval), false = tambah service langsung',
  `pembayaran_id` bigint unsigned DEFAULT NULL COMMENT 'FK ke pembayarans.id — diisi saat approve PO (draft tidak_aktif)',
  `approval_by` bigint unsigned DEFAULT NULL,
  `approval_at` timestamp NULL DEFAULT NULL,
  `tanggal_service` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sisa_limit` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sh_pembayaran_id_unique` (`pembayaran_id`),
  KEY `service_history_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `service_history_approval_by_foreign` (`approval_by`),
  CONSTRAINT `service_history_approval_by_foreign` FOREIGN KEY (`approval_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_history_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_history_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_history: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_incidents
CREATE TABLE IF NOT EXISTS `service_incidents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `keluhan` text COLLATE utf8mb4_unicode_ci,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `kilometer` int unsigned NOT NULL DEFAULT '0',
  `total_biaya` bigint unsigned NOT NULL DEFAULT '0',
  `status` enum('proses','selesai','tidak_aktif','aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'proses',
  `tanggal_service` date NOT NULL,
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_approval` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `approval_by` bigint unsigned DEFAULT NULL,
  `approval_at` timestamp NULL DEFAULT NULL,
  `pembayaran_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `persetujuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_incidents_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `service_incidents_approval_by_foreign` (`approval_by`),
  KEY `service_incidents_pembayaran_id_foreign` (`pembayaran_id`),
  CONSTRAINT `service_incidents_approval_by_foreign` FOREIGN KEY (`approval_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_incidents_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_incidents_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_incidents: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_incident_parts
CREATE TABLE IF NOT EXISTS `service_incident_parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_incident_id` bigint unsigned NOT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `nama_part` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_pasang` date NOT NULL,
  `kilometer_pasang` int unsigned DEFAULT NULL,
  `kondisi` enum('Baik','Rusak','Perlu Ganti') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Proses',
  `interval_nilai` smallint unsigned NOT NULL DEFAULT '12',
  `interval_satuan` enum('hari','minggu','bulan','tahun') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bulan',
  `tanggal_limit` date DEFAULT NULL,
  `biaya` bigint unsigned NOT NULL DEFAULT '0',
  `bukti` json DEFAULT NULL,
  `bukti_bayar` json DEFAULT NULL,
  `keterangan_limit` text COLLATE utf8mb4_unicode_ci,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `persetujuan` enum('Pending','Disetujui','Ditolak','Diajukan ke Pembayaran','Ditolak Pembayaran') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Timestamp saat part di-approve di pembayaran (NULL jika belum/ditolak)',
  `nama_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `replaced_at` timestamp NULL DEFAULT NULL,
  `replaced_by_part_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_incident_parts_service_incident_id_foreign` (`service_incident_id`),
  KEY `service_incident_parts_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `service_incident_parts_category_id_foreign` (`category_id`),
  KEY `service_incident_parts_supplier_id_foreign` (`supplier_id`),
  CONSTRAINT `service_incident_parts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_incident_parts_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_incident_parts_service_incident_id_foreign` FOREIGN KEY (`service_incident_id`) REFERENCES `service_incidents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_incident_parts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_incident_parts: ~0 rows (approximately)

-- Dumping structure for table apyrent.service_parts
CREATE TABLE IF NOT EXISTS `service_parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_history_id` bigint unsigned NOT NULL,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `nama_part` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_pasang` date NOT NULL,
  `kilometer_pasang` bigint NOT NULL DEFAULT '0',
  `kondisi` enum('Baik','Rusak','Perlu Ganti') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `status` enum('Terpasang','Limit','Diganti','aktif','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tidak_aktif',
  `interval_nilai` int NOT NULL DEFAULT '1',
  `interval_satuan` enum('hari','minggu','bulan','tahun') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bulan',
  `tanggal_limit` date DEFAULT NULL,
  `biaya` bigint NOT NULL DEFAULT '0',
  `status_pengeluaran` enum('stabil','overservice') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'stabil' COMMENT 'stabil = biaya dalam batas limit kategori; overservice = biaya melebihi limit_price kategori kendaraan',
  `is_request` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'true = part ini dari Request Part, butuh approval per part',
  `status_approval` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'null = bukan request, pending/approved/rejected = status approval per part',
  `persetujuan` enum('Pending','Diajukan ke Pembayaran','Disetujui','Ditolak','Ditolak Pembayaran') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Timestamp saat part di-approve di pembayaran (NULL jika belum/ditolak)',
  `approval_by` bigint unsigned DEFAULT NULL,
  `approval_at` timestamp NULL DEFAULT NULL,
  `replaced_at` timestamp NULL DEFAULT NULL,
  `replaced_by_part_id` bigint unsigned DEFAULT NULL,
  `bukti` text COLLATE utf8mb4_unicode_ci,
  `bukti_pembayaran` json DEFAULT NULL COMMENT 'File bukti bayar per-part dari approval pembayaran',
  `keterangan_limit` text COLLATE utf8mb4_unicode_ci,
  `nama_rekening` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_parts_service_history_id_foreign` (`service_history_id`),
  KEY `service_parts_kendaraan_id_foreign` (`kendaraan_id`),
  KEY `service_parts_category_id_foreign` (`category_id`),
  KEY `service_parts_replaced_by_part_id_foreign` (`replaced_by_part_id`),
  KEY `service_parts_approval_by_foreign` (`approval_by`),
  KEY `service_parts_supplier_id_foreign` (`supplier_id`),
  CONSTRAINT `service_parts_approval_by_foreign` FOREIGN KEY (`approval_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_parts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_parts_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_parts_replaced_by_part_id_foreign` FOREIGN KEY (`replaced_by_part_id`) REFERENCES `service_parts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_parts_service_history_id_foreign` FOREIGN KEY (`service_history_id`) REFERENCES `service_history` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_parts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.service_parts: ~0 rows (approximately)

-- Dumping structure for table apyrent.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.sessions: ~0 rows (approximately)

-- Dumping structure for table apyrent.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telepon_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fax` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `atas_nama_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pos` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `batas_reminder` int unsigned NOT NULL DEFAULT '1',
  `satuan_reminder` enum('hari','minggu','bulan','tahun') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hari',
  `ppn_default` decimal(5,2) DEFAULT '0.00',
  `pph_default` decimal(5,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.settings: ~0 rows (approximately)
INSERT INTO `settings` (`id`, `nama_perusahaan`, `alamat`, `telepon`, `no_telepon_2`, `fax`, `email`, `website`, `logo`, `nama_bank`, `nomor_rekening`, `atas_nama_rekening`, `kode_pos`, `batas_reminder`, `satuan_reminder`, `ppn_default`, `pph_default`, `created_at`, `updated_at`) VALUES
	(1, 'PT Rental Kendaraan Indonesia', 'Jl. Sudirman No. 123, Jakarta Pusat', '021-12345678', NULL, NULL, 'info@rentalkendaraan.co.id', 'https://rentalkendaraan.co.id', NULL, 'Bank BCA', '1234567890', 'PT Rental Kendaraan Indonesia', '10110', 1, 'bulan', 0.00, 0.00, '2026-12-17 15:57:05', '2026-12-17 15:57:05');

-- Dumping structure for table apyrent.shift_lemburs
CREATE TABLE IF NOT EXISTS `shift_lemburs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `jam_lembur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_jam` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.shift_lemburs: ~0 rows (approximately)

-- Dumping structure for table apyrent.signature_dokumens
CREATE TABLE IF NOT EXISTS `signature_dokumens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `pihak_terlibat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_ttd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform_digisign` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `signature_dokumens_document_id_unique` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.signature_dokumens: ~0 rows (approximately)

-- Dumping structure for table apyrent.skill_matrices
CREATE TABLE IF NOT EXISTS `skill_matrices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `skill` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` bigint unsigned NOT NULL,
  `sertifikasi` enum('Y','T') COLLATE utf8mb4_unicode_ci NOT NULL,
  `evaluator` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_evaluasi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.skill_matrices: ~0 rows (approximately)

-- Dumping structure for table apyrent.software_licenses
CREATE TABLE IF NOT EXISTS `software_licenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_software` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_lisensi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_lisensi` bigint NOT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `masa_berlaku` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_perpanjangan` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.software_licenses: ~0 rows (approximately)

-- Dumping structure for table apyrent.sopirs
CREATE TABLE IF NOT EXISTS `sopirs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kk` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_sim` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masa_berlaku_sim` date DEFAULT NULL,
  `tanggal_bergabung` date DEFAULT NULL,
  `tarif` decimal(15,2) DEFAULT NULL,
  `nama_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_aktif` enum('aktif','free','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'free',
  `status_kerja` enum('on-call','freelance','probation','permanent','contract') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'on-call',
  `status_bayar` enum('lunas','belum') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lunas',
  `file_attachments` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.sopirs: ~5 rows (approximately)
INSERT INTO `sopirs` (`id`, `nama`, `nik`, `kk`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `email`, `alamat`, `no_telepon`, `sim`, `jenis_sim`, `masa_berlaku_sim`, `tanggal_bergabung`, `tarif`, `nama_bank`, `no_rekening`, `status_aktif`, `status_kerja`, `status_bayar`, `file_attachments`, `created_at`, `updated_at`) VALUES
	(1, 'Budi Santoso', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Merdeka No. 15, Jakarta Selatan', '081234567890', NULL, NULL, NULL, NULL, NULL, 'BCA', '1234567890', 'free', 'permanent', 'lunas', '[]', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(2, 'Ahmad Wijaya', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Sudirman No. 88, Jakarta Pusat', '081298765432', NULL, NULL, NULL, NULL, NULL, 'Mandiri', '9876543210', 'free', 'permanent', 'lunas', '[]', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(3, 'Dwi Kurniawan', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Gatot Subroto No. 25, Jakarta Barat', '082134567891', NULL, NULL, NULL, NULL, NULL, 'BNI', '5678901234', 'aktif', 'on-call', 'belum', '[]', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(4, 'Eko Prasetyo', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Thamrin No. 101, Jakarta Utara', '085678901234', NULL, NULL, NULL, NULL, NULL, 'BRI', '3456789012', 'free', 'freelance', 'lunas', '[]', '2026-12-17 15:57:05', '2026-12-17 15:57:05'),
	(5, 'Fajar Ramadhan', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. HR Rasuna Said No. 77, Jakarta Timur', '087890123456', NULL, NULL, NULL, NULL, NULL, 'CIMB Niaga', '7890123456', 'aktif', 'contract', 'belum', '[]', '2026-12-17 15:57:05', '2026-12-17 15:57:05');

-- Dumping structure for table apyrent.sopir_keluargas
CREATE TABLE IF NOT EXISTS `sopir_keluargas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sopir_id` bigint unsigned NOT NULL,
  `nama_keluarga` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hubungan_keluarga` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk_keluarga` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_keluarga` text COLLATE utf8mb4_unicode_ci,
  `file_attachments` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sopir_keluargas_sopir_id_foreign` (`sopir_id`),
  CONSTRAINT `sopir_keluargas_sopir_id_foreign` FOREIGN KEY (`sopir_id`) REFERENCES `sopirs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.sopir_keluargas: ~0 rows (approximately)

-- Dumping structure for table apyrent.sosmedps
CREATE TABLE IF NOT EXISTS `sosmedps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kampanye` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `utm_source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `utm_campaign` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `klik` bigint NOT NULL DEFAULT '0',
  `konversi` bigint NOT NULL DEFAULT '0',
  `total_biaya` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_penjualan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `roi` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sosmedps_id_kampanye_unique` (`id_kampanye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.sosmedps: ~0 rows (approximately)

-- Dumping structure for table apyrent.stnk
CREATE TABLE IF NOT EXISTS `stnk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kendaraan_id` bigint unsigned NOT NULL,
  `nopol` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_model` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL DEFAULT '0.00',
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stnk_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `stnk_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.stnk: ~0 rows (approximately)

-- Dumping structure for table apyrent.stnk_histories
CREATE TABLE IF NOT EXISTS `stnk_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `stnk_id` bigint unsigned NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `nopol` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL DEFAULT '0.00',
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stnk_histories_stnk_id_foreign` (`stnk_id`),
  KEY `stnk_histories_kendaraan_id_foreign` (`kendaraan_id`),
  CONSTRAINT `stnk_histories_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stnk_histories_stnk_id_foreign` FOREIGN KEY (`stnk_id`) REFERENCES `stnk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.stnk_histories: ~0 rows (approximately)

-- Dumping structure for table apyrent.struktur_organisasis
CREATE TABLE IF NOT EXISTS `struktur_organisasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departemen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `atasan_langsung` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_jabatan` enum('Tetap','Kontrak') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.struktur_organisasis: ~0 rows (approximately)

-- Dumping structure for table apyrent.supplier
CREATE TABLE IF NOT EXISTS `supplier` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_marketing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `supplier_user_id_foreign` (`user_id`),
  CONSTRAINT `supplier_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.supplier: ~0 rows (approximately)

-- Dumping structure for table apyrent.system_backups
CREATE TABLE IF NOT EXISTS `system_backups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sistem` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_backup` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `frekuensi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_backup` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_backup` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uji_restore_terakhir` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.system_backups: ~0 rows (approximately)

-- Dumping structure for table apyrent.target_penjualans
CREATE TABLE IF NOT EXISTS `target_penjualans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_sales` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bulan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_penjualan` decimal(15,2) NOT NULL,
  `pencapaian` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.target_penjualans: ~0 rows (approximately)

-- Dumping structure for table apyrent.trackingutms
CREATE TABLE IF NOT EXISTS `trackingutms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_tracking` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url_tujuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `utm_source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `utm_medium` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `utm_campaign` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `utm_term` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `utm_content` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_klik` bigint NOT NULL DEFAULT '0',
  `total_konversi` bigint NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trackingutms_kode_tracking_unique` (`kode_tracking`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.trackingutms: ~0 rows (approximately)

-- Dumping structure for table apyrent.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('superadmin','keuangan','produksi','hrd','purchase','sales','marketing','it') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departemen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('regis','aktif','blokir') COLLATE utf8mb4_unicode_ci DEFAULT 'regis',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `no_telp`, `foto`, `role`, `departemen`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Test User', 'testuser', 'test@example.com', '$2y$12$VKImRN6dsJX3FsOaKXPVBeGln3ZFdkgUgu1l5YWbNGVzNpAsmsYE.', '08123456789', NULL, 'superadmin', NULL, 'aktif', NULL, '2026-12-17 15:57:04', '2026-12-17 15:57:04');

-- Dumping structure for table apyrent.user_accesses
CREATE TABLE IF NOT EXISTS `user_accesses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pengguna` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `divisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_akses` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sistem` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_akses` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.user_accesses: ~0 rows (approximately)

-- Dumping structure for table apyrent.vendoreos
CREATE TABLE IF NOT EXISTS `vendoreos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_vendor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_vendor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_vendor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `produk_jasa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` bigint DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_terakhir_order` date DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.vendoreos: ~0 rows (approximately)

-- Dumping structure for table apyrent.vendor_performances
CREATE TABLE IF NOT EXISTS `vendor_performances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_order` bigint NOT NULL DEFAULT '0',
  `ketepatan_waktu` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'persen',
  `kualitas_barang` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'skala 1-100',
  `komplain` bigint NOT NULL DEFAULT '0',
  `penilaian_akhir` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'skala 1-100',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.vendor_performances: ~0 rows (approximately)

-- Dumping structure for table apyrent.vendor_pricelists
CREATE TABLE IF NOT EXISTS `vendor_pricelists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_per_unit` bigint NOT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diskon` decimal(5,2) NOT NULL DEFAULT '0.00',
  `minimal_order` bigint NOT NULL DEFAULT '1',
  `lead_time` bigint NOT NULL DEFAULT '0' COMMENT 'dalam hari',
  `tanggal_berlaku` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.vendor_pricelists: ~0 rows (approximately)

-- Dumping structure for table apyrent.virtual_accounts
CREATE TABLE IF NOT EXISTS `virtual_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `va_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_id` bigint unsigned DEFAULT NULL,
  `invoice_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expected_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('Pending','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `expired_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `virtual_accounts_va_number_unique` (`va_number`),
  KEY `virtual_accounts_member_id_foreign` (`member_id`),
  CONSTRAINT `virtual_accounts_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table apyrent.virtual_accounts: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
