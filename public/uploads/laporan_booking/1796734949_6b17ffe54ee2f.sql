-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Des 2026 pada 06.00
-- Versi server: 11.8.2-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `apyrentnew`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `ads_integrations`
--

CREATE TABLE `ads_integrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_iklan` varchar(255) NOT NULL,
  `nama_iklan` varchar(255) NOT NULL,
  `platform` varchar(255) NOT NULL,
  `tanggal_aktif` date NOT NULL,
  `budget_harian` decimal(15,2) NOT NULL,
  `klik` bigint(20) NOT NULL DEFAULT 0,
  `konversi` bigint(20) NOT NULL DEFAULT 0,
  `biaya_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `penjualan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `roi` varchar(255) NOT NULL DEFAULT '0%',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `afiliasis`
--

CREATE TABLE `afiliasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_program` varchar(255) NOT NULL,
  `nama_program` varchar(255) NOT NULL,
  `kode_referral` varchar(255) NOT NULL,
  `diskon_referral` decimal(15,2) NOT NULL,
  `bonus_pengajak` varchar(255) NOT NULL,
  `batas_waktu` date NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `aging_aps`
--

CREATE TABLE `aging_aps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `no_tagihan` varchar(255) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `jumlah` bigint(20) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `hutang_vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_lunas` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `aging_ars`
--

CREATE TABLE `aging_ars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `total` decimal(15,2) DEFAULT 0.00,
  `kategori` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `status` enum('Belum Bayar','Bayar') NOT NULL DEFAULT 'Belum Bayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggaran_proyek`
--

CREATE TABLE `anggaran_proyek` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proyek` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `budget` decimal(15,2) NOT NULL,
  `realisasi` decimal(15,2) NOT NULL,
  `sisa` decimal(15,2) NOT NULL DEFAULT 0.00,
  `persen_terpakai` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `approval_workflows`
--

CREATE TABLE `approval_workflows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_po` varchar(255) NOT NULL,
  `urutan_approval` bigint(20) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `nama_approver` varchar(255) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `status_approval` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `asset_dihapuskans`
--

CREATE TABLE `asset_dihapuskans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `tanggal_hapus` date NOT NULL,
  `alasan` text NOT NULL,
  `nilai_buku` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status_akhir` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `asuransi`
--

CREATE TABLE `asuransi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_asuransi` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `nama_marketing` varchar(255) DEFAULT NULL,
  `kontak_marketing` varchar(255) DEFAULT NULL,
  `nama_bengkel` varchar(255) DEFAULT NULL,
  `kontak_bengkel` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `asuransi_history`
--

CREATE TABLE `asuransi_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `asuransi_kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `asuransi_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_asuransi_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_berakhir` date NOT NULL,
  `durasi_bulan` bigint(20) NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status_kendaraan` varchar(255) NOT NULL DEFAULT 'aktif',
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `nama_rekening` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `asuransi_kendaraan`
--

CREATE TABLE `asuransi_kendaraan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `asuransi_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_asuransi_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_berakhir` date NOT NULL,
  `status_aktif` enum('aktif','expired','tidak_aktif') NOT NULL DEFAULT 'tidak_aktif' COMMENT 'Status aktif: aktif/expired/tidak_aktif',
  `durasi_bulan` bigint(20) NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `persetujuan` varchar(255) DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Tanggal saat pembayaran disetujui',
  `nama_rekening` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `attachments`
--

CREATE TABLE `attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `relation_type` varchar(255) NOT NULL,
  `relation_id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_assets`
--

CREATE TABLE `audit_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `tanggal_audit` date NOT NULL,
  `diperiksa_oleh` varchar(255) NOT NULL,
  `status_fisik` varchar(255) NOT NULL,
  `temuan` varchar(255) NOT NULL,
  `tindakan` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `batas_zonas`
--

CREATE TABLE `batas_zonas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `batas_zona` varchar(255) NOT NULL,
  `harga` bigint(20) NOT NULL DEFAULT 0,
  `bukti` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `biaya_operasional_kendaraans`
--

CREATE TABLE `biaya_operasional_kendaraans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `biaya_tambahans`
--

CREATE TABLE `biaya_tambahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `nama_tambahan` varchar(255) NOT NULL,
  `biaya` bigint(20) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `id_penawaran` bigint(20) UNSIGNED DEFAULT NULL,
  `no_rental` varchar(255) NOT NULL,
  `biaya_kendaraan` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Biaya sewa kendaraan dasar',
  `biaya_driver` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Total biaya driver/sopir',
  `biaya_tambahan` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Biaya tambahan lainnya',
  `ppn_persen` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'PPN dalam persen (%)',
  `pph_persen` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'PPH dalam persen (%)',
  `ppn_nominal` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Nominal PPN yang ditambahkan',
  `pph_nominal` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Nominal PPH yang dikurangkan',
  `subtotal` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Subtotal sebelum pajak',
  `total_biaya` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Total akhir setelah PPN dan PPH',
  `nominal_dp` bigint(20) DEFAULT NULL COMMENT 'Nominal Down Payment',
  `nominal_pelunasan` bigint(20) DEFAULT NULL COMMENT 'Nominal Pelunasan',
  `sisa_tagihan` bigint(20) NOT NULL DEFAULT 0 COMMENT 'Sisa yang belum dibayar',
  `metode_pembayaran` enum('tunai','transfer') DEFAULT NULL COMMENT 'Metode pembayaran',
  `jenis_pembayaran` enum('lunas','dp') DEFAULT NULL COMMENT 'Jenis pembayaran: Lunas atau DP',
  `bukti_lunas` varchar(255) DEFAULT NULL COMMENT 'File bukti pembayaran lunas',
  `bukti_dp` varchar(255) DEFAULT NULL COMMENT 'File bukti DP',
  `bukti_pelunasan` varchar(255) DEFAULT NULL COMMENT 'File bukti pelunasan (untuk DP)',
  `invoice` varchar(255) DEFAULT NULL COMMENT 'File invoice',
  `kelayakan` varchar(255) DEFAULT NULL COMMENT 'File surat kelayakan',
  `status_pembayaran` enum('belum_bayar','dp','lunas') NOT NULL DEFAULT 'belum_bayar' COMMENT 'Status pembayaran',
  `status_dokumen` enum('belum_lengkap','lengkap') NOT NULL DEFAULT 'belum_lengkap' COMMENT 'Status kelengkapan dokumen',
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `catatan` text DEFAULT NULL COMMENT 'Catatan tambahan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `rental_id`, `id_penawaran`, `no_rental`, `biaya_kendaraan`, `biaya_driver`, `biaya_tambahan`, `ppn_persen`, `pph_persen`, `ppn_nominal`, `pph_nominal`, `subtotal`, `total_biaya`, `nominal_dp`, `nominal_pelunasan`, `sisa_tagihan`, `metode_pembayaran`, `jenis_pembayaran`, `bukti_lunas`, `bukti_dp`, `bukti_pelunasan`, `invoice`, `kelayakan`, `status_pembayaran`, `status_dokumen`, `user_id`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'RNT-20261207-001', 1000000, 0, 0, 0.00, 0.00, 0, 0, 1000000, 1000000, NULL, NULL, 1000000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'belum_bayar', 'belum_lengkap', 1, NULL, '2026-12-07 03:24:37', '2026-12-07 03:24:37'),
(2, 2, NULL, 'RNT-20261207-001', 500000, 0, 0, 0.00, 0.00, 0, 0, 500000, 500000, NULL, NULL, 500000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'belum_bayar', 'belum_lengkap', 1, NULL, '2026-12-07 03:24:37', '2026-12-07 03:24:37'),
(3, 3, NULL, 'RNT-20261207-002', 602000, 0, 0, 0.00, 0.00, 0, 0, 602000, 602000, NULL, NULL, 602000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'belum_bayar', 'belum_lengkap', 1, NULL, '2026-12-07 04:13:40', '2026-12-07 04:13:40'),
(4, 4, NULL, 'RNT-20261207-003', 400000, 0, 0, 0.00, 0.00, 0, 0, 400000, 400000, NULL, NULL, 400000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'belum_bayar', 'belum_lengkap', 1, NULL, '2026-12-07 04:14:20', '2026-12-07 04:14:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bukubesars`
--

CREATE TABLE `bukubesars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_jurnal` varchar(255) DEFAULT NULL,
  `transaksi` varchar(255) DEFAULT NULL,
  `kategori` enum('Pendapatan','Beban','Aktiva','Modal','Kewajiban') DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `debit` decimal(15,2) DEFAULT 0.00,
  `kredit` decimal(15,2) DEFAULT 0.00,
  `saldo` decimal(15,2) DEFAULT 0.00,
  `aktivitas` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `referensi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bupot`
--

CREATE TABLE `bupot` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor_bukti` varchar(255) DEFAULT NULL,
  `tanggal_bukti` date DEFAULT NULL,
  `tipe` enum('PPh21','PPh22','PPh23','PPh26') DEFAULT NULL,
  `npwp_pemotong` varchar(255) DEFAULT NULL,
  `nama_pemotong` varchar(255) DEFAULT NULL,
  `npwp_dipotong` varchar(255) DEFAULT NULL,
  `nama_dipotong` varchar(255) DEFAULT NULL,
  `jumlah_bruto` decimal(20,2) DEFAULT NULL,
  `tarif_pajak` decimal(5,2) DEFAULT NULL,
  `jumlah_potong` decimal(20,2) DEFAULT NULL,
  `status` enum('Draft','Approve','Submit DJP') NOT NULL DEFAULT 'Draft',
  `file_bupot` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ceklist_kondisi`
--

CREATE TABLE `ceklist_kondisi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `perusahaan` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_telephone` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `kilometer` varchar(255) NOT NULL,
  `jam` varchar(255) NOT NULL,
  `fuel` enum('E','1/8','1/4','1/2','3/4','F') NOT NULL,
  `pemeriksa` varchar(255) NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('status','leasing','gs','replace','expedisi') DEFAULT NULL,
  `ratio` varchar(255) DEFAULT NULL,
  `foto_depan` varchar(255) DEFAULT NULL,
  `foto_atas` varchar(255) DEFAULT NULL,
  `foto_belakang` varchar(255) DEFAULT NULL,
  `foto_sampingkiri` varchar(255) DEFAULT NULL,
  `foto_sampingkanan` varchar(255) DEFAULT NULL,
  `foto_tambahan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`foto_tambahan`)),
  `ket_depan` text DEFAULT NULL,
  `ket_atas` text DEFAULT NULL,
  `ket_belakang` text DEFAULT NULL,
  `ket_sampingkiri` text DEFAULT NULL,
  `ket_sampingkanan` text DEFAULT NULL,
  `accecoris_tambahan` text DEFAULT NULL,
  `kondisi_mesin` enum('B','R') DEFAULT NULL,
  `kondisi_rem` enum('B','R') DEFAULT NULL,
  `kondisi_kopling` enum('B','R') DEFAULT NULL,
  `kondisi_ban` enum('B','R') DEFAULT NULL,
  `ban_depan_kanan` enum('B','R') DEFAULT NULL,
  `ban_depan_kiri` enum('B','R') DEFAULT NULL,
  `ban_belakang_kanan` enum('B','R') DEFAULT NULL,
  `ban_belakang_kiri` enum('B','R') DEFAULT NULL,
  `ban_ganda_depan_kanan` enum('B','R') DEFAULT NULL,
  `ban_ganda_depan_kiri` enum('B','R') DEFAULT NULL,
  `ban_ganda_belakang_kanan` enum('B','R') DEFAULT NULL,
  `ban_ganda_belakang_kiri` enum('B','R') DEFAULT NULL,
  `kondisi_ac` enum('B','R') DEFAULT NULL,
  `kondisi_lampu` varchar(1) DEFAULT NULL,
  `lampu_sein` varchar(1) DEFAULT NULL,
  `lampu_bik_plat` varchar(1) DEFAULT NULL,
  `lampu_hazard` varchar(1) DEFAULT NULL,
  `lampu_kota` varchar(1) DEFAULT NULL,
  `lampu_besar_kecil` varchar(1) DEFAULT NULL,
  `lampu_mundur` varchar(1) DEFAULT NULL,
  `lampu_rem_belakang` varchar(1) DEFAULT NULL,
  `lampu_rem_depan` varchar(1) DEFAULT NULL,
  `accu` enum('B','R') DEFAULT NULL,
  `airradiator` enum('B','R') DEFAULT NULL,
  `olimesin_remkopling` enum('B','R') DEFAULT NULL,
  `olipower_steering` enum('B','R') DEFAULT NULL,
  `kebersihan_interior` enum('B','R') DEFAULT NULL,
  `kerapihanbody_cat` enum('B','R') DEFAULT NULL,
  `sistem_rem_angin` enum('B','R') DEFAULT NULL,
  `tekanan_angin_tabung` enum('B','R') DEFAULT NULL,
  `kompresor_angin_saluran` enum('B','R') DEFAULT NULL,
  `brake_chamber_slack_adjuster` enum('B','R') DEFAULT NULL,
  `rem_parkir_tangan` enum('B','R') DEFAULT NULL,
  `transmisi_persneling` enum('B','R') DEFAULT NULL,
  `gardan_kebocoran_oli` enum('B','R') DEFAULT NULL,
  `kopel_propeller_universal` enum('B','R') DEFAULT NULL,
  `suspensi_per_daun` enum('B','R') DEFAULT NULL,
  `shock_absorber` enum('B','R') DEFAULT NULL,
  `chassis_rangka_baut` enum('B','R') DEFAULT NULL,
  `mur_baut_roda_velg` enum('B','R') DEFAULT NULL,
  `bak_box_karoseri_lantai` enum('B','R') DEFAULT NULL,
  `pintu_bak_sistem_pengunci` enum('B','R') DEFAULT NULL,
  `engsel_pengait_pengaman` enum('B','R') DEFAULT NULL,
  `terpal_tali_pengikat` enum('B','R') DEFAULT NULL,
  `perlengkapan` enum('B','R') DEFAULT NULL,
  `ban_cadang` enum('B','R') DEFAULT NULL,
  `dongkrak` enum('B','R') DEFAULT NULL,
  `kunciroda` enum('B','R') DEFAULT NULL,
  `radio_tape` enum('B','R') DEFAULT NULL,
  `merk` enum('B','R') DEFAULT NULL,
  `karpet_lantai` enum('B','R') DEFAULT NULL,
  `doproda` enum('B','R') DEFAULT NULL,
  `pematikapi` enum('B','R') DEFAULT NULL,
  `segitiga_pengaman` enum('B','R') DEFAULT NULL,
  `kotakobat` enum('B','R') DEFAULT NULL,
  `stnk` enum('B','R') DEFAULT NULL,
  `kuncipintu` enum('B','R') DEFAULT NULL,
  `spedoometer` enum('B','R') DEFAULT NULL,
  `wiper_washer` enum('B','R') DEFAULT NULL,
  `kaca_spion_kendaraan` enum('B','R') DEFAULT NULL,
  `sabuk_pengaman` enum('B','R') DEFAULT NULL,
  `ganjal_roda` enum('B','R') DEFAULT NULL,
  `apar` enum('B','R') DEFAULT NULL,
  `kir_berlaku` enum('B','R') DEFAULT NULL,
  `sim_pengemudi` enum('B','R') DEFAULT NULL,
  `sim_a` varchar(255) DEFAULT NULL,
  `sim_b1` varchar(255) DEFAULT NULL,
  `sim_b1_umum` varchar(255) DEFAULT NULL,
  `sim_b2` varchar(255) DEFAULT NULL,
  `sim_b2_umum` varchar(255) DEFAULT NULL,
  `dokumen_surat_jalan` enum('B','R') DEFAULT NULL,
  `kesesuaian_muatan` enum('B','R') DEFAULT NULL,
  `sopir` varchar(255) DEFAULT NULL,
  `mekanis` varchar(255) DEFAULT NULL,
  `ttd_supir` varchar(255) DEFAULT NULL,
  `ttd_mekanik` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `crm_prospeks`
--

CREATE TABLE `crm_prospeks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_prospek` varchar(255) NOT NULL,
  `nama_kontak` varchar(255) NOT NULL,
  `perusahaan` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `tahapan` varchar(255) NOT NULL,
  `estimasi_deal` decimal(15,2) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `sales` varchar(255) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cuti_izins`
--

CREATE TABLE `cuti_izins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `jenis_cuti_izin` varchar(255) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `lama_hari` bigint(20) NOT NULL,
  `alasan` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cybersecurities`
--

CREATE TABLE `cybersecurities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_audit` date NOT NULL,
  `area_diaudit` varchar(255) NOT NULL,
  `temuan_risiko` text NOT NULL,
  `level_risiko` varchar(255) NOT NULL,
  `tindakan_perbaikan` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_notaris`
--

CREATE TABLE `daftar_notaris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kantor` varchar(255) NOT NULL,
  `layanan` varchar(255) NOT NULL,
  `kontak` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `terakhir_dipakai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kontraks`
--

CREATE TABLE `data_kontraks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `no_kontrak` varchar(255) DEFAULT NULL,
  `kendaraan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mobil` varchar(255) DEFAULT NULL,
  `nopol` varchar(255) DEFAULT NULL,
  `tahun` varchar(255) DEFAULT NULL,
  `user_kontrak` varchar(255) DEFAULT NULL,
  `angsuran_per_bulan` bigint(20) NOT NULL DEFAULT 0,
  `jatuh_tempo` tinyint(3) UNSIGNED DEFAULT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `personal_account` varchar(255) DEFAULT NULL,
  `sumber_dana_debit` varchar(255) DEFAULT NULL,
  `cara_bayar` varchar(255) DEFAULT NULL,
  `nama_asuransi` varchar(255) DEFAULT NULL,
  `alamat_asuransi` text DEFAULT NULL,
  `nama_marketing` varchar(255) DEFAULT NULL,
  `kontak_marketing` varchar(255) DEFAULT NULL,
  `nama_bengkel` varchar(255) DEFAULT NULL,
  `kontak_bengkel` varchar(255) DEFAULT NULL,
  `bukti` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_leasings`
--

CREATE TABLE `data_leasings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `data_kontrak_id` bigint(20) UNSIGNED DEFAULT NULL,
  `no_kontrak` varchar(255) DEFAULT NULL,
  `mobil` varchar(255) DEFAULT NULL,
  `tahun` varchar(255) DEFAULT NULL,
  `nopol` varchar(255) DEFAULT NULL,
  `user_leasing` varchar(255) DEFAULT NULL,
  `angsuran_per_bulan` bigint(20) NOT NULL DEFAULT 0,
  `jatuh_tempo` tinyint(3) UNSIGNED DEFAULT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `jumlah_cicilan` smallint(5) UNSIGNED DEFAULT NULL,
  `personal_account` varchar(255) DEFAULT NULL,
  `sumber_dana_debit` varchar(255) DEFAULT NULL,
  `cara_bayar` varchar(255) DEFAULT NULL,
  `asuransi_leasing` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `denda_rentals`
--

CREATE TABLE `denda_rentals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `tanggal_denda` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `departemens`
--

CREATE TABLE `departemens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_departemen` varchar(255) NOT NULL,
  `kepala_departemen` varchar(255) NOT NULL,
  `tanggal_dibentuk` date NOT NULL,
  `jumlah_posisi` bigint(20) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status_aktif` enum('Aktif','Non-Aktif') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `deposit_customers`
--

CREATE TABLE `deposit_customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `potongan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('ditahan','dikembalikan','dipotong') NOT NULL DEFAULT 'ditahan',
  `tanggal_deposit` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `devops`
--

CREATE TABLE `devops` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `aplikasi` varchar(255) NOT NULL,
  `tools` varchar(255) NOT NULL,
  `deployment_otomatis` varchar(255) NOT NULL,
  `jadwal_build` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumentasi_assets`
--

CREATE TABLE `dokumentasi_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `foto_tersimpan` tinyint(1) NOT NULL DEFAULT 0,
  `lokasi_file` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_proyeks`
--

CREATE TABLE `dokumen_proyeks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proyek` varchar(255) NOT NULL,
  `nama_dokumen` varchar(255) NOT NULL,
  `tipe` varchar(255) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `tanggal_upload` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dropshippings`
--

CREATE TABLE `dropshippings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(255) NOT NULL,
  `tipe` varchar(255) NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `barang` varchar(255) NOT NULL,
  `jumlah` bigint(20) NOT NULL,
  `satuan` varchar(255) NOT NULL,
  `customer_akhir` varchar(255) NOT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `efakturs`
--

CREATE TABLE `efakturs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor_faktur` varchar(255) DEFAULT NULL,
  `tanggal_faktur` date DEFAULT NULL,
  `tipe` enum('Keluaran','Masukan') DEFAULT NULL,
  `npwp_lawan` varchar(255) DEFAULT NULL,
  `nama_lawan` varchar(255) DEFAULT NULL,
  `dpp` decimal(20,2) DEFAULT NULL,
  `ppn` decimal(20,2) DEFAULT NULL,
  `ppnbm` decimal(20,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) DEFAULT 'Draft',
  `file_faktur` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `email_domains`
--

CREATE TABLE `email_domains` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_domain` varchar(255) NOT NULL,
  `provider` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `expired_date` date DEFAULT NULL,
  `email_aktif` bigint(20) NOT NULL DEFAULT 0,
  `dns_terkelola` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gps`
--

CREATE TABLE `gps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_gps` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `nama_marketing` varchar(255) DEFAULT NULL,
  `kontak_marketing` varchar(255) DEFAULT NULL,
  `nama_bengkel` varchar(255) DEFAULT NULL,
  `kontak_bengkel` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `gps`
--

INSERT INTO `gps` (`id`, `user_id`, `nama_gps`, `alamat`, `nama_marketing`, `kontak_marketing`, `nama_bengkel`, `kontak_bengkel`, `created_at`, `updated_at`) VALUES
(1, 1, 'GPS Tracker Pro', 'Jl. Teknologi No. 1, Jakarta', 'Marketing 1', '08933252078', 'Bengkel GPS 1', '08153802073', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(2, 1, 'Teltonika', 'Jl. Teknologi No. 2, Jakarta', 'Marketing 2', '08277594028', 'Bengkel GPS 2', '08120058926', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(3, 1, 'Queclink', 'Jl. Teknologi No. 3, Jakarta', 'Marketing 3', '08480848231', 'Bengkel GPS 3', '08159474459', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(4, 1, 'Concox', 'Jl. Teknologi No. 4, Jakarta', 'Marketing 4', '08882784605', 'Bengkel GPS 4', '08482249475', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(5, 1, 'Ruptela', 'Jl. Teknologi No. 5, Jakarta', 'Marketing 5', '08153369647', 'Bengkel GPS 5', '08621829810', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(6, 1, 'Coban', 'Jl. Teknologi No. 6, Jakarta', 'Marketing 6', '08931919143', 'Bengkel GPS 6', '08483410155', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(7, 1, 'Gosafe', 'Jl. Teknologi No. 7, Jakarta', 'Marketing 7', '08449728973', 'Bengkel GPS 7', '08954646973', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(8, 1, 'Jointech', 'Jl. Teknologi No. 8, Jakarta', 'Marketing 8', '08315446137', 'Bengkel GPS 8', '08631765820', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(9, 1, 'Meitrack', 'Jl. Teknologi No. 9, Jakarta', 'Marketing 9', '08338595171', 'Bengkel GPS 9', '08624322387', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(10, 1, 'Sinotrack', 'Jl. Teknologi No. 10, Jakarta', 'Marketing 10', '08480582038', 'Bengkel GPS 10', '08709964598', '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gps_kendaraan`
--

CREATE TABLE `gps_kendaraan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `gps_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `status_gps` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `tanggal_pasang` date NOT NULL,
  `tanggal_habis` date NOT NULL,
  `biaya_sewa` bigint(20) NOT NULL DEFAULT 0,
  `durasi_bulan` bigint(20) NOT NULL DEFAULT 0,
  `status_sewa` enum('aktif','expired','tidak_aktif') NOT NULL DEFAULT 'aktif',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(100) DEFAULT NULL,
  `nama_pemilik` varchar(255) DEFAULT NULL,
  `persetujuan` enum('Pending','Diajukan ke Pembayaran','Disetujui','Ditolak','Ditolak Pembayaran') DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `gps_kendaraan`
--

INSERT INTO `gps_kendaraan` (`id`, `pembayaran_id`, `kendaraan_id`, `gps_id`, `type`, `status_gps`, `tanggal_pasang`, `tanggal_habis`, `biaya_sewa`, `durasi_bulan`, `status_sewa`, `bukti_bayar`, `keterangan`, `nama_bank`, `no_rekening`, `nama_pemilik`, `persetujuan`, `tanggal_bayar`, `tanggal_buat`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 1, 'OBD', 'nonaktif', '2025-10-05', '2026-08-05', 300000, 10, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(2, NULL, 2, 2, 'Hardwire', 'aktif', '2026-07-05', '2027-07-05', 500000, 12, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(3, NULL, 3, 3, 'Magnetic', 'aktif', '2026-03-05', '2027-10-05', 400000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(4, NULL, 4, 4, '4G LTE', 'nonaktif', '2026-04-05', '2026-10-05', 200000, 6, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(5, NULL, 5, 5, 'Solar', 'aktif', '2026-01-05', '2028-01-05', 100000, 24, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(6, NULL, 6, 6, 'OBD', 'aktif', '2026-07-05', '2027-11-05', 100000, 16, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(7, NULL, 7, 7, 'Hardwire', 'aktif', '2026-11-05', '2028-09-05', 200000, 22, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(8, NULL, 8, 8, 'Magnetic', 'aktif', '2026-06-05', '2027-07-05', 500000, 13, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(9, NULL, 9, 9, '4G LTE', 'aktif', '2026-04-05', '2027-12-05', 400000, 20, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(10, NULL, 10, 10, 'Solar', 'aktif', '2026-08-05', '2027-03-05', 500000, 7, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(11, NULL, 11, 1, 'OBD', 'nonaktif', '2026-01-05', '2026-08-05', 100000, 7, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(12, NULL, 12, 2, 'Hardwire', 'aktif', '2026-10-05', '2028-05-05', 500000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(13, NULL, 13, 3, 'Magnetic', 'nonaktif', '2026-03-05', '2026-10-05', 100000, 7, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(14, NULL, 14, 4, '4G LTE', 'nonaktif', '2025-08-05', '2026-04-05', 200000, 8, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(15, NULL, 15, 5, 'Solar', 'aktif', '2026-07-05', '2027-11-05', 500000, 16, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(16, NULL, 16, 6, 'OBD', 'aktif', '2025-08-05', '2027-07-05', 300000, 23, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(17, NULL, 17, 7, 'Hardwire', 'aktif', '2026-03-05', '2027-08-05', 100000, 17, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(18, NULL, 18, 8, 'Magnetic', 'aktif', '2025-12-05', '2027-08-05', 300000, 20, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(19, NULL, 19, 9, '4G LTE', 'nonaktif', '2025-07-05', '2026-10-05', 200000, 15, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(20, NULL, 20, 10, 'Solar', 'aktif', '2026-03-05', '2027-04-05', 300000, 13, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(21, NULL, 21, 1, 'OBD', 'nonaktif', '2025-07-05', '2026-02-05', 200000, 7, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(22, NULL, 22, 2, 'Hardwire', 'aktif', '2026-10-05', '2028-09-05', 100000, 23, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(23, NULL, 23, 3, 'Magnetic', 'nonaktif', '2025-08-05', '2026-06-05', 200000, 10, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(24, NULL, 24, 4, '4G LTE', 'aktif', '2026-06-05', '2027-05-05', 500000, 11, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(25, NULL, 25, 5, 'Solar', 'aktif', '2026-04-05', '2027-05-05', 500000, 13, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(26, NULL, 26, 6, 'OBD', 'aktif', '2026-03-05', '2027-05-05', 200000, 14, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(27, NULL, 27, 7, 'Hardwire', 'aktif', '2026-02-05', '2027-08-05', 500000, 18, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(28, NULL, 28, 8, 'Magnetic', 'aktif', '2025-11-05', '2027-08-05', 400000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(29, NULL, 29, 9, '4G LTE', 'aktif', '2026-09-05', '2028-02-05', 200000, 17, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(30, NULL, 30, 10, 'Solar', 'aktif', '2025-08-05', '2027-07-05', 200000, 23, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(31, NULL, 31, 1, 'OBD', 'aktif', '2025-10-05', '2027-07-05', 500000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(32, NULL, 32, 2, 'Hardwire', 'aktif', '2026-11-05', '2027-06-05', 300000, 7, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(33, NULL, 33, 3, 'Magnetic', 'aktif', '2026-10-05', '2028-07-05', 500000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(34, NULL, 34, 4, '4G LTE', 'aktif', '2026-05-05', '2027-11-05', 300000, 18, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(35, NULL, 35, 5, 'Solar', 'aktif', '2025-06-05', '2027-06-05', 400000, 24, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(36, NULL, 36, 6, 'OBD', 'aktif', '2026-06-05', '2027-11-05', 500000, 17, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(37, NULL, 37, 7, 'Hardwire', 'nonaktif', '2025-11-05', '2026-07-05', 100000, 8, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(38, NULL, 38, 8, 'Magnetic', 'nonaktif', '2025-07-05', '2026-10-05', 200000, 15, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(39, NULL, 39, 9, '4G LTE', 'nonaktif', '2025-06-05', '2026-03-05', 300000, 9, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(40, NULL, 40, 10, 'Solar', 'nonaktif', '2025-11-05', '2026-09-05', 500000, 10, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(41, NULL, 41, 1, 'OBD', 'aktif', '2025-08-05', '2027-08-05', 400000, 24, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(42, NULL, 42, 2, 'Hardwire', 'aktif', '2026-07-05', '2028-04-05', 200000, 21, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(43, NULL, 43, 3, 'Magnetic', 'aktif', '2026-06-05', '2027-06-05', 500000, 12, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(44, NULL, 44, 4, '4G LTE', 'aktif', '2026-09-05', '2027-08-05', 200000, 11, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(45, NULL, 45, 5, 'Solar', 'nonaktif', '2025-10-05', '2026-12-05', 100000, 14, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(46, NULL, 46, 6, 'OBD', 'nonaktif', '2025-07-05', '2026-11-05', 500000, 16, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(47, NULL, 47, 7, 'Hardwire', 'nonaktif', '2025-09-05', '2026-12-05', 200000, 15, 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(48, NULL, 48, 8, 'Magnetic', 'aktif', '2025-08-05', '2027-03-05', 300000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(49, NULL, 49, 9, '4G LTE', 'aktif', '2026-01-05', '2027-08-05', 300000, 19, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(50, NULL, 50, 10, 'Solar', 'aktif', '2026-10-05', '2027-08-05', 500000, 10, 'aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gps_kendaraan_histories`
--

CREATE TABLE `gps_kendaraan_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gps_kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `gps_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `status_gps` varchar(255) NOT NULL,
  `tanggal_pasang` date NOT NULL,
  `tanggal_habis` date NOT NULL,
  `biaya_sewa` bigint(20) NOT NULL,
  `durasi_bulan` bigint(20) NOT NULL,
  `status_sewa` varchar(255) NOT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hak_hukums`
--

CREATE TABLE `hak_hukums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis_akses` varchar(255) NOT NULL,
  `kategori_dokumen` varchar(255) NOT NULL,
  `penerima_akses` varchar(255) NOT NULL,
  `level_hak` varchar(255) NOT NULL,
  `tanggal_akses` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `helpdesk_supports`
--

CREATE TABLE `helpdesk_supports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_tiket` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `departemen` varchar(255) NOT NULL,
  `masalah` text NOT NULL,
  `prioritas` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `teknisi` varchar(255) NOT NULL,
  `waktu_respon` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hrd_files`
--

CREATE TABLE `hrd_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `jenis_dokumen` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hutang_vendors`
--

CREATE TABLE `hutang_vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_vendor` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `dibayar` decimal(15,2) NOT NULL DEFAULT 0.00,
  `sisa` decimal(15,2) NOT NULL DEFAULT 0.00,
  `jatuh_tempo` date NOT NULL,
  `status` enum('lunas','belum_lunas') NOT NULL DEFAULT 'belum_lunas',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `induk_assets`
--

CREATE TABLE `induk_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `tanggal_perolehan` date NOT NULL,
  `harga_perolehan` bigint(20) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `pic` varchar(255) NOT NULL,
  `umur_ekonomis` bigint(20) NOT NULL,
  `metode_penyusutan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `induk_proyeks`
--

CREATE TABLE `induk_proyeks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama_proyek` varchar(255) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `klien_vendor` varchar(255) DEFAULT NULL,
  `pic` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `mulai` date NOT NULL,
  `target_selesai` date NOT NULL,
  `progres` varchar(255) NOT NULL DEFAULT '0%',
  `nilai_proyek` bigint(20) NOT NULL DEFAULT 0,
  `lokasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kontrak_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kendaraan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('perorangan','perusahaan') NOT NULL DEFAULT 'perorangan',
  `invoice_no` text DEFAULT NULL,
  `order_no` text DEFAULT NULL,
  `no_rental` varchar(50) DEFAULT NULL,
  `customer_name` text DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `contact_person` text DEFAULT NULL,
  `telephone` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `satuan` text DEFAULT NULL,
  `invoice_date` date DEFAULT NULL,
  `pengirim` text DEFAULT NULL,
  `staff` text DEFAULT NULL,
  `name_staff` text DEFAULT NULL,
  `ttd_staff` varchar(255) DEFAULT NULL,
  `direktur` text DEFAULT NULL,
  `name_direktur` text DEFAULT NULL,
  `ttd_direktur` varchar(255) DEFAULT NULL,
  `status` enum('draft','partial','overdue','lunas') DEFAULT NULL,
  `last_email_sent_at` timestamp NULL DEFAULT NULL,
  `payment_status` enum('unpaid','paid','partial') DEFAULT 'unpaid',
  `ppn` decimal(15,2) NOT NULL DEFAULT 0.00,
  `pph` decimal(15,2) NOT NULL DEFAULT 0.00,
  `nama_bank_ppn` varchar(255) DEFAULT NULL,
  `no_rekening_ppn` varchar(255) DEFAULT NULL,
  `nama_pemilik_ppn` varchar(255) DEFAULT NULL,
  `total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `invoices`
--

INSERT INTO `invoices` (`id`, `penawaran_id`, `kontrak_id`, `kendaraan_id`, `type`, `invoice_no`, `order_no`, `no_rental`, `customer_name`, `customer_address`, `contact_person`, `telephone`, `email`, `satuan`, `invoice_date`, `pengirim`, `staff`, `name_staff`, `ttd_staff`, `direktur`, `name_direktur`, `ttd_direktur`, `status`, `last_email_sent_at`, `payment_status`, `ppn`, `pph`, `nama_bank_ppn`, `no_rekening_ppn`, `nama_pemilik_ppn`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'perusahaan', 'INV/2024/001', 'ORD/2024/001', NULL, 'PT Maju Jaya', 'Jl. Sudirman No. 123, Jakarta Pusat', 'Budiman', '081234567890', 'budiman@majujaya.com', 'bulan', '2026-11-15', 'PT Rental Sejahtera', 'Manajer Operasional', 'Ahmad Yani', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', NULL, 'partial', NULL, 'unpaid', 11.00, 2.00, NULL, NULL, NULL, 15000000.00, '2026-11-15 06:10:53', '2026-11-15 06:10:53'),
(2, 2, 2, 2, 'perorangan', 'INV/2024/002', 'ORD/2024/002', NULL, 'Anton Wijaya', 'Jl. Gatot Subroto No. 45, Jakarta Selatan', 'Anton Wijaya', '087654321098', 'anton.wijaya@gmail.com', 'bulan', '2026-11-30', 'PT Rental Sejahtera', 'Staf Administrasi', 'Dewi Kartika', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', NULL, 'lunas', NULL, 'paid', 11.00, 0.00, NULL, NULL, NULL, 8500000.00, '2026-11-30 06:10:53', '2026-12-03 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoice_kendaraans`
--

CREATE TABLE `invoice_kendaraans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoice_kontraks`
--

CREATE TABLE `invoice_kontraks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `kontrak_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoice_payments`
--

CREATE TABLE `invoice_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `method` text DEFAULT NULL,
  `transaction_id` text DEFAULT NULL,
  `file_pembayaran` text DEFAULT NULL,
  `file_pembayaran_name` varchar(255) DEFAULT NULL,
  `attachment` text DEFAULT NULL,
  `status` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoice_penawarans`
--

CREATE TABLE `invoice_penawarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoice_periodes`
--

CREATE TABLE `invoice_periodes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `periode_name` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `invoice_periodes`
--

INSERT INTO `invoice_periodes` (`id`, `invoice_id`, `periode_name`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, '2026-11-15', '2026-12-15', 'active', '2026-11-15 06:10:53', '2026-11-15 06:10:53'),
(2, 1, NULL, '2026-12-15', '2027-01-15', 'active', '2026-11-15 06:10:53', '2026-11-15 06:10:53'),
(3, 2, NULL, '2026-11-30', '2026-12-30', 'active', '2026-11-30 06:10:53', '2026-11-30 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoice_remaks`
--

CREATE TABLE `invoice_remaks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `periode_id` bigint(20) UNSIGNED DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `qty` int(10) UNSIGNED DEFAULT 1,
  `price` decimal(15,2) DEFAULT 0.00,
  `subtotal` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `invoice_remaks`
--

INSERT INTO `invoice_remaks` (`id`, `invoice_id`, `periode_id`, `item_name`, `description`, `qty`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Toyota Avanza AA 1011 BE', NULL, 1, 7500000.00, 7500000.00, '2026-11-15 06:10:53', '2026-11-15 06:10:53'),
(2, 1, 1, 'Toyota Innova AB 1022 CF', NULL, 1, 7500000.00, 7500000.00, '2026-11-15 06:10:53', '2026-11-15 06:10:53'),
(3, 1, 2, 'Toyota Avanza AA 1011 BE', NULL, 1, 7500000.00, 7500000.00, '2026-11-15 06:10:53', '2026-11-15 06:10:53'),
(4, 1, 2, 'Toyota Innova AB 1022 CF', NULL, 1, 7500000.00, 7500000.00, '2026-11-15 06:10:53', '2026-11-15 06:10:53'),
(5, 2, 3, 'Toyota Rush AD 1033 DG', NULL, 1, 8500000.00, 8500000.00, '2026-11-30 06:10:53', '2026-11-30 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inv_kontraks`
--

CREATE TABLE `inv_kontraks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `no_rental` varchar(255) DEFAULT NULL,
  `no_kontrak` text DEFAULT NULL,
  `tanggal_kontrak` date DEFAULT NULL,
  `perjanjian_pembayaran` date DEFAULT NULL,
  `durasi_value` int(10) UNSIGNED DEFAULT NULL,
  `durasi_satuan` varchar(10) DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `pihak_pertama` text DEFAULT NULL,
  `contact_pertama` text DEFAULT NULL,
  `pihak_kedua` text DEFAULT NULL,
  `contact_kedua` text DEFAULT NULL,
  `perwakilan_pihak_kedua` varchar(255) DEFAULT NULL,
  `jabatan_pihak_kedua` varchar(100) DEFAULT NULL,
  `no_ktp_kedua` varchar(16) DEFAULT NULL,
  `email_kedua` varchar(255) DEFAULT NULL,
  `jenis_pelanggan` varchar(255) DEFAULT NULL,
  `alamat_kedua` text DEFAULT NULL,
  `file_kontrak` text DEFAULT NULL,
  `file_attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`file_attachments`)),
  `file_persyaratan` text DEFAULT NULL,
  `file_draft` text DEFAULT NULL,
  `ketentuan_asuransi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ketentuan_asuransi`)),
  `pasal_ketentuan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pasal_ketentuan`)),
  `ketentuan_id` longtext DEFAULT NULL,
  `ketentuan_en` longtext DEFAULT NULL,
  `status` enum('dibuat','pending','approved','active','rejected','expired','completed','terminated','selesai-belum lunas') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `inv_kontraks`
--

INSERT INTO `inv_kontraks` (`id`, `penawaran_id`, `no_rental`, `no_kontrak`, `tanggal_kontrak`, `perjanjian_pembayaran`, `durasi_value`, `durasi_satuan`, `tanggal_selesai`, `pihak_pertama`, `contact_pertama`, `pihak_kedua`, `contact_kedua`, `perwakilan_pihak_kedua`, `jabatan_pihak_kedua`, `no_ktp_kedua`, `email_kedua`, `jenis_pelanggan`, `alamat_kedua`, `file_kontrak`, `file_attachments`, `file_persyaratan`, `file_draft`, `ketentuan_asuransi`, `pasal_ketentuan`, `ketentuan_id`, `ketentuan_en`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'KTR/2024/001', '2026-11-10', '2026-12-10', NULL, NULL, NULL, 'PT Rental Sejahtera', '021-1234567', 'PT Maju Jaya', '081234567890', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2026-11-10 06:10:53', '2026-11-10 06:10:53'),
(2, 2, NULL, 'KTR/2024/002', '2026-11-25', '2026-12-25', NULL, NULL, NULL, 'PT Rental Sejahtera', '021-1234567', 'Anton Wijaya', '087654321098', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2026-11-25 06:10:53', '2026-11-25 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inv_penawarans`
--

CREATE TABLE `inv_penawarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_rental` varchar(255) DEFAULT NULL,
  `no_penawaran` text DEFAULT NULL,
  `tanggal_penawaran` date DEFAULT NULL,
  `kepada` text DEFAULT NULL,
  `up` text DEFAULT NULL,
  `perihal` text DEFAULT NULL,
  `customer_name` text DEFAULT NULL,
  `contact_person` text DEFAULT NULL,
  `email_person` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_ktp` varchar(20) DEFAULT NULL,
  `jenis_pelanggan` text DEFAULT NULL,
  `pengirim` text DEFAULT NULL,
  `periode` int(10) UNSIGNED DEFAULT NULL,
  `periode_satuan` varchar(10) NOT NULL DEFAULT 'bulan',
  `staff` text DEFAULT NULL,
  `name_staff` text DEFAULT NULL,
  `ttd_image` varchar(255) DEFAULT NULL,
  `direktur` text DEFAULT NULL,
  `name_direktur` text DEFAULT NULL,
  `status` enum('dibuat','pending','approved','active','rejected','expired','completed','terminated') DEFAULT 'pending',
  `total` text DEFAULT NULL,
  `grand_total` decimal(15,2) DEFAULT NULL,
  `file_penawaran` text DEFAULT NULL,
  `ketentuan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ketentuan`)),
  `file_persyaratan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `inv_penawarans`
--

INSERT INTO `inv_penawarans` (`id`, `no_rental`, `no_penawaran`, `tanggal_penawaran`, `kepada`, `up`, `perihal`, `customer_name`, `contact_person`, `email_person`, `alamat`, `no_ktp`, `jenis_pelanggan`, `pengirim`, `periode`, `periode_satuan`, `staff`, `name_staff`, `ttd_image`, `direktur`, `name_direktur`, `status`, `total`, `grand_total`, `file_penawaran`, `ketentuan`, `file_persyaratan`, `created_at`, `updated_at`) VALUES
(1, NULL, 'PNW/2024/001', '2026-11-05', 'PT Maju Jaya', 'Bapak Budiman', 'Penawaran Sewa Kendaraan', 'PT Maju Jaya', 'Budiman - 081234567890', NULL, NULL, NULL, NULL, 'PT Rental Sejahtera', 12, 'bulan', 'Manajer Operasional', 'Ahmad Yani', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', 'approved', '15000000', NULL, NULL, NULL, NULL, '2026-11-05 06:10:53', '2026-11-07 06:10:53'),
(2, NULL, 'PNW/2024/002', '2026-11-20', 'Bapak Anton Wijaya', 'Bapak Anton', 'Penawaran Sewa Kendaraan Pribadi', 'Anton Wijaya', 'Anton - 087654321098', NULL, NULL, NULL, NULL, 'PT Rental Sejahtera', 6, 'bulan', 'Staf Administrasi', 'Dewi Kartika', NULL, 'Direktur Utama', 'Ibu Siti Rahayu', 'approved', '8500000', NULL, NULL, NULL, NULL, '2026-11-20 06:10:53', '2026-11-22 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inv_penawaran_items`
--

CREATE TABLE `inv_penawaran_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rental_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kendaraan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `qty` int(10) UNSIGNED DEFAULT 1,
  `tahun_unit` text DEFAULT NULL,
  `price` decimal(15,2) DEFAULT 0.00,
  `durasi` int(10) UNSIGNED DEFAULT 1,
  `satuan_durasi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `inv_summaries`
--

CREATE TABLE `inv_summaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kontrak_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `periode_count` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `type` text DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT 0.00,
  `paid_amount` decimal(15,2) DEFAULT 0.00,
  `remaining_amount` decimal(15,2) DEFAULT 0.00,
  `payment_status` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `inv_summaries`
--

INSERT INTO `inv_summaries` (`id`, `penawaran_id`, `kontrak_id`, `invoice_id`, `periode_count`, `type`, `total_amount`, `paid_amount`, `remaining_amount`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, NULL, 1, 'perusahaan', 15000000.00, 7500000.00, 7500000.00, 'partial', '2026-12-05 06:10:54', '2026-12-05 06:10:54'),
(2, NULL, NULL, NULL, 1, 'perorangan', 8500000.00, 8500000.00, 0.00, 'lunas', '2026-11-28 06:10:54', '2026-11-28 06:10:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `itasset_management`
--

CREATE TABLE `itasset_management` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `pengguna` varchar(255) NOT NULL,
  `merek` varchar(255) NOT NULL,
  `tahun_beli` year(4) NOT NULL,
  `status` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis`
--

CREATE TABLE `jenis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_jenis` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis`
--

INSERT INTO `jenis` (`id`, `user_id`, `nama_jenis`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mobil SUV', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(2, 1, 'Mobil MPV', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(3, 1, 'Mobil Sedan', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(4, 1, 'Pickup', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(5, 1, 'Truck', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(6, 1, 'Bus Pariwisata', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(7, 1, 'Toyota Avanza - Test', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(8, 1, 'Daihatsu Xenia - Test', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(9, 1, 'Suzuki Ertiga - Test', '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_asuransi`
--

CREATE TABLE `jenis_asuransi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_jenis` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` bigint(20) NOT NULL,
  `Pending_jobs` bigint(20) NOT NULL,
  `failed_jobs` bigint(20) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` bigint(20) DEFAULT NULL,
  `created_at` bigint(20) NOT NULL,
  `finished_at` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kampanyes`
--

CREATE TABLE `kampanyes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_kampanye` varchar(255) NOT NULL,
  `nama_kampanye` varchar(255) NOT NULL,
  `tipe_kampanye` varchar(255) NOT NULL,
  `channel` varchar(255) NOT NULL,
  `target_segment` varchar(255) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_akhir` date NOT NULL,
  `subjek_pesan` varchar(255) NOT NULL,
  `isi_pesan_ringkas` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Dijadwalkan',
  `pic` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kehilangans`
--

CREATE TABLE `kehilangans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_nopol` varchar(255) DEFAULT NULL,
  `kendaraan_merk` varchar(255) DEFAULT NULL,
  `kendaraan_type` varchar(255) DEFAULT NULL,
  `kendaraan_warna` varchar(255) DEFAULT NULL,
  `kendaraan_tahun` varchar(255) DEFAULT NULL,
  `status` enum('sementara','permanen','ditemukan') NOT NULL DEFAULT 'sementara',
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `lokasi_kejadian` text DEFAULT NULL,
  `pelanggan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pengurus` varchar(255) DEFAULT NULL,
  `informasi_gps` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_id` bigint(20) UNSIGNED NOT NULL,
  `nopol` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `foto_masalah` text DEFAULT NULL,
  `catatan_masalah` text DEFAULT NULL,
  `nama_pemilik` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `merk` varchar(255) NOT NULL,
  `tahun_pembuatan` year(4) DEFAULT NULL,
  `tahun_perakitan` year(4) DEFAULT NULL,
  `isi_silinder` varchar(255) DEFAULT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `no_rangka` varchar(255) DEFAULT NULL,
  `no_mesin` varchar(255) DEFAULT NULL,
  `no_bpkb` varchar(255) DEFAULT NULL,
  `warna_tnkb` varchar(255) DEFAULT NULL,
  `bahan_bakar` varchar(255) DEFAULT NULL,
  `kode_lokasi` varchar(255) DEFAULT NULL,
  `no_urut_pendaftaran` varchar(255) DEFAULT NULL,
  `harga_sewa_per_hari` bigint(20) NOT NULL DEFAULT 0,
  `harga_sewa_per_bulan` bigint(20) NOT NULL DEFAULT 0,
  `batas_biaya` bigint(20) NOT NULL DEFAULT 0,
  `dokumen` varchar(255) DEFAULT NULL,
  `masa_berlaku` date DEFAULT NULL,
  `kilometer_sekarang` bigint(20) NOT NULL DEFAULT 0,
  `limit_km_service` bigint(20) NOT NULL DEFAULT 0,
  `limit_biaya_bulanan_service` bigint(20) NOT NULL DEFAULT 0,
  `limit_biaya_tahunan_service` bigint(20) NOT NULL DEFAULT 0,
  `km_terakhir_service` bigint(20) NOT NULL DEFAULT 0,
  `tanggal_terakhir_service` date DEFAULT NULL,
  `status_service` enum('aman','service') NOT NULL DEFAULT 'aman',
  `status_kendaraan` enum('tersedia','disewa','service','bermasalah','hilang') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kendaraan`
--

INSERT INTO `kendaraan` (`id`, `user_id`, `member_id`, `jenis_id`, `nopol`, `foto`, `foto_masalah`, `catatan_masalah`, `nama_pemilik`, `alamat`, `merk`, `tahun_pembuatan`, `tahun_perakitan`, `isi_silinder`, `warna`, `no_rangka`, `no_mesin`, `no_bpkb`, `warna_tnkb`, `bahan_bakar`, `kode_lokasi`, `no_urut_pendaftaran`, `harga_sewa_per_hari`, `harga_sewa_per_bulan`, `batas_biaya`, `dokumen`, `masa_berlaku`, `kilometer_sekarang`, `limit_km_service`, `limit_biaya_bulanan_service`, `limit_biaya_tahunan_service`, `km_terakhir_service`, `tanggal_terakhir_service`, `status_service`, `status_kendaraan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, 1, 'AA 1011 BE', NULL, NULL, NULL, 'Pemilik Kendaraan 1', 'Wonosobo', 'Toyota Avanza', '2024', '2024', '500 CC', 'Hitam', 'NRFC5E3E437C60E', 'NMEAA566D8', 'BPKB000001', 'Hitam', 'Pertalite', 'AA', '001234', 301000, 75000, 868000, NULL, '2027-05-05', 34897, 5000, 0, 0, 32077, '2026-07-05', 'aman', 'tersedia', '2026-01-31 02:18:51', '2026-01-31 02:18:51', NULL),
(2, 1, NULL, 2, 'AB 1022 CF', NULL, NULL, NULL, 'Pemilik Kendaraan 2', 'Magelang', 'Toyota Innova', '2020', '2020', '1500 CC', 'Putih', 'NR347D8BAA75F0E', 'NMA267766B', 'BPKB000002', 'Hitam', 'Pertamax', 'AB', '002468', 267000, 31000, 1421000, NULL, '2027-05-05', 37606, 5000, 0, 0, 31393, '2026-08-05', 'service', 'disewa', '2026-02-26 08:33:54', '2026-02-26 08:33:54', NULL),
(3, 1, NULL, 3, 'AD 1033 DG', NULL, NULL, NULL, 'Pemilik Kendaraan 3', 'Purworejo', 'Toyota Rush', '2020', '2020', '500 CC', 'Silver', 'NR05BCAB37A5B5E', 'NM7DA12124', 'BPKB000003', 'Hitam', 'Solar', 'AD', '003702', 255000, 60000, 939000, NULL, '2028-12-05', 55015, 5000, 0, 0, 52594, '2026-03-05', 'aman', 'service', '2026-03-18 04:08:32', '2026-03-18 04:08:32', NULL),
(4, 1, NULL, 1, 'AE 1044 EH', NULL, NULL, NULL, 'Pemilik Kendaraan 4', 'Kebumen', 'Toyota Fortuner', '2019', '2019', '1500 CC', 'Merah', 'NRD9F1155CE77F7', 'NM96142E2A', 'BPKB000004', 'Hitam', 'Pertamax Turbo', 'AE', '004936', 368000, 36000, 1837000, NULL, '2027-08-05', 55972, 5000, 0, 0, 50906, '2025-12-05', 'service', 'bermasalah', '2026-04-19 08:21:28', '2026-04-19 08:21:28', NULL),
(5, 1, NULL, 2, 'AG 1055 FI', NULL, NULL, NULL, 'Pemilik Kendaraan 5', 'Purwokerto', 'Toyota Calya', '2015', '2015', '1000 CC', 'Biru', 'NRC2DBC1270E648', 'NMCABF6A7D', 'BPKB000005', 'Hitam', 'Pertalite', 'AG', '006170', 211000, 45000, 617000, NULL, '2027-02-05', 14578, 5000, 0, 0, 11116, '2026-04-05', 'aman', 'tersedia', '2026-05-16 06:40:58', '2026-05-16 06:40:58', NULL),
(6, 1, NULL, 3, 'AA 1066 GJ', NULL, NULL, NULL, 'Pemilik Kendaraan 6', 'Temanggung', 'Honda Brio', '2019', '2019', '500 CC', 'Abu-abu', 'NRD5527EB4A669D', 'NM787F80E0', 'BPKB000006', 'Hitam', 'Pertamax', 'AA', '007404', 532000, 62000, 1338000, NULL, '2028-09-05', 72907, 5000, 0, 0, 69465, '2026-05-05', 'service', 'disewa', '2026-06-23 03:33:24', '2026-06-23 03:33:24', NULL),
(7, 1, NULL, 1, 'AB 1077 HK', NULL, NULL, NULL, 'Pemilik Kendaraan 7', 'Kendal', 'Honda Mobilio', '2022', '2022', '1500 CC', 'Coklat', 'NRF6B081BFC804D', 'NM238F09D0', 'BPKB000007', 'Hitam', 'Solar', 'AB', '008638', 316000, 61000, 605000, NULL, '2028-08-05', 55106, 5000, 0, 0, 54029, '2026-05-05', 'aman', 'service', '2026-07-05 07:08:33', '2026-07-05 07:08:33', NULL),
(8, 1, NULL, 2, 'AD 1088 IL', NULL, NULL, NULL, 'Pemilik Kendaraan 8', 'Batang', 'Honda HR-V', '2023', '2023', '1500 CC', 'Kuning', 'NRC71D2E264F12E', 'NMB3E50BB9', 'BPKB000008', 'Hitam', 'Pertamax Turbo', 'AD', '009872', 495000, 57000, 1663000, NULL, '2026-10-05', 78785, 5000, 0, 0, 73669, '2026-04-05', 'service', 'bermasalah', '2026-08-18 04:07:04', '2026-08-18 04:07:04', NULL),
(9, 1, NULL, 3, 'AE 1099 JM', NULL, NULL, NULL, 'Pemilik Kendaraan 9', 'Wonosobo', 'Honda CR-V', '2017', '2017', '1000 CC', 'Hitam', 'NR28CB98ADDC49A', 'NM95D7A4AD', 'BPKB000009', 'Hitam', 'Pertalite', 'AE', '011106', 465000, 64000, 1642000, NULL, '2028-05-05', 23817, 5000, 0, 0, 16521, '2026-01-05', 'aman', 'tersedia', '2026-09-10 10:53:31', '2026-09-10 10:53:31', NULL),
(10, 1, NULL, 1, 'AG 1110 KN', NULL, NULL, NULL, 'Pemilik Kendaraan 10', 'Magelang', 'Honda Jazz', '2016', '2016', '1500 CC', 'Putih', 'NRC7018438D4E08', 'NMA21DC861', 'BPKB000010', 'Hitam', 'Pertamax', 'AG', '012340', 501000, 62000, 968000, NULL, '2027-10-05', 45574, 5000, 0, 0, 43274, '2026-04-05', 'service', 'disewa', '2026-10-19 06:22:56', '2026-10-19 06:22:56', NULL),
(11, 1, NULL, 2, 'AA 1121 LO', NULL, NULL, NULL, 'Pemilik Kendaraan 11', 'Purworejo', 'Mitsubishi Xpander', '2017', '2017', '1000 CC', 'Silver', 'NR101ED65635098', 'NMB836A727', 'BPKB000011', 'Hitam', 'Solar', 'AA', '013574', 589000, 46000, 739000, NULL, '2028-12-05', 60672, 5000, 0, 0, 59591, '2026-06-05', 'aman', 'service', '2026-11-06 05:14:39', '2026-11-06 05:14:39', NULL),
(12, 1, NULL, 3, 'AB 1132 MP', NULL, NULL, NULL, 'Pemilik Kendaraan 12', 'Kebumen', 'Mitsubishi Pajero', '2017', '2017', '1500 CC', 'Merah', 'NRBA899300E453F', 'NMFCA534D3', 'BPKB000012', 'Hitam', 'Pertamax Turbo', 'AB', '014808', 356000, 38000, 1663000, NULL, '2028-12-05', 47347, 5000, 0, 0, 39441, '2026-05-05', 'service', 'bermasalah', '2026-12-12 03:54:16', '2026-12-12 03:54:16', NULL),
(13, 1, NULL, 1, 'AD 1143 NQ', NULL, NULL, NULL, 'Pemilik Kendaraan 13', 'Purwokerto', 'Mitsubishi L300', '2022', '2022', '500 CC', 'Biru', 'NR28C8D02298AFE', 'NM18E9181C', 'BPKB000013', 'Hitam', 'Pertalite', 'AD', '016042', 246000, 50000, 622000, NULL, '2028-11-05', 116027, 5000, 0, 0, 109773, '2026-07-05', 'aman', 'tersedia', '2026-01-12 01:41:12', '2026-01-12 01:41:12', NULL),
(14, 1, NULL, 2, 'AE 1154 OR', NULL, NULL, NULL, 'Pemilik Kendaraan 14', 'Temanggung', 'Mitsubishi Outlander', '2018', '2018', '1500 CC', 'Abu-abu', 'NR71E1B33FE3385', 'NM65CE77D8', 'BPKB000014', 'Hitam', 'Pertamax', 'AE', '017276', 209000, 76000, 588000, NULL, '2028-05-05', 10336, 5000, 0, 0, 7901, '2026-08-05', 'service', 'disewa', '2026-02-17 09:20:15', '2026-02-17 09:20:15', NULL),
(15, 1, NULL, 3, 'AG 1165 PS', NULL, NULL, NULL, 'Pemilik Kendaraan 15', 'Kendal', 'Daihatsu Xenia', '2023', '2023', '1000 CC', 'Coklat', 'NR0188959EBD4CF', 'NMD99046EE', 'BPKB000015', 'Hitam', 'Solar', 'AG', '018510', 264000, 75000, 1675000, NULL, '2028-04-05', 60049, 5000, 0, 0, 54449, '2026-06-05', 'aman', 'service', '2026-03-01 07:01:20', '2026-03-01 07:01:20', NULL),
(16, 1, NULL, 1, 'AA 1176 QT', NULL, NULL, NULL, 'Pemilik Kendaraan 16', 'Batang', 'Daihatsu Terios', '2021', '2021', '500 CC', 'Kuning', 'NR4CFC5AB2A1B24', 'NM66FA2F56', 'BPKB000016', 'Hitam', 'Pertamax Turbo', 'AA', '019744', 287000, 52000, 1211000, NULL, '2027-05-05', 78843, 5000, 0, 0, 75400, '2026-11-05', 'service', 'bermasalah', '2026-04-30 05:17:10', '2026-04-30 05:17:10', NULL),
(17, 1, NULL, 2, 'AB 1187 RU', NULL, NULL, NULL, 'Pemilik Kendaraan 17', 'Wonosobo', 'Daihatsu Sigra', '2023', '2023', '500 CC', 'Hitam', 'NRB690B147D29AD', 'NMED999685', 'BPKB000017', 'Hitam', 'Pertalite', 'AB', '020978', 400000, 57000, 1838000, NULL, '2028-10-05', 105456, 5000, 0, 0, 97746, '2026-08-05', 'aman', 'tersedia', '2026-05-17 03:10:53', '2026-05-17 03:10:53', NULL),
(18, 1, NULL, 3, 'AD 1198 SV', NULL, NULL, NULL, 'Pemilik Kendaraan 18', 'Magelang', 'Daihatsu Gran Max', '2017', '2017', '500 CC', 'Putih', 'NR89F8444CB9A7D', 'NM8CD1481B', 'BPKB000018', 'Hitam', 'Pertamax', 'AD', '022212', 494000, 71000, 592000, NULL, '2028-04-05', 0, 5000, 0, 0, 0, '2026-05-05', 'service', 'disewa', '2026-06-05 07:42:39', '2026-06-05 07:42:39', NULL),
(19, 1, NULL, 1, 'AE 1209 TW', NULL, NULL, NULL, 'Pemilik Kendaraan 19', 'Purworejo', 'Suzuki Ertiga', '2017', '2017', '1500 CC', 'Silver', 'NR67D11ED0217CF', 'NM0AAE1062', 'BPKB000019', 'Hitam', 'Solar', 'AE', '023446', 468000, 73000, 1475000, NULL, '2028-05-05', 78487, 5000, 0, 0, 73230, '2026-03-05', 'aman', 'service', '2026-07-17 02:32:11', '2026-07-17 02:32:11', NULL),
(20, 1, NULL, 2, 'AG 1220 UX', NULL, NULL, NULL, 'Pemilik Kendaraan 20', 'Kebumen', 'Suzuki APV', '2020', '2020', '1000 CC', 'Merah', 'NR4736A85D494F9', 'NM8C8EA669', 'BPKB000020', 'Hitam', 'Pertamax Turbo', 'AG', '024680', 276000, 43000, 530000, NULL, '2028-12-05', 53346, 5000, 0, 0, 48286, '2026-08-05', 'service', 'bermasalah', '2026-08-25 04:05:40', '2026-08-25 04:05:40', NULL),
(21, 1, NULL, 3, 'AA 1231 VY', NULL, NULL, NULL, 'Pemilik Kendaraan 21', 'Purwokerto', 'Suzuki Jimny', '2024', '2024', '500 CC', 'Biru', 'NR6EBC3372CE7C9', 'NMB0B07747', 'BPKB000021', 'Hitam', 'Pertalite', 'AA', '025914', 341000, 69000, 731000, NULL, '2028-04-05', 76629, 5000, 0, 0, 71583, '2026-09-05', 'aman', 'tersedia', '2026-09-04 09:51:44', '2026-09-04 09:51:44', NULL),
(22, 1, NULL, 1, 'AB 1242 WZ', NULL, NULL, NULL, 'Pemilik Kendaraan 22', 'Temanggung', 'Suzuki Carry', '2024', '2024', '1000 CC', 'Abu-abu', 'NR62F120141685C', 'NM6AA28811', 'BPKB000022', 'Hitam', 'Pertamax', 'AB', '027148', 282000, 44000, 1649000, NULL, '2027-11-05', 78927, 5000, 0, 0, 77259, '2026-01-05', 'service', 'disewa', '2026-10-25 04:53:57', '2026-10-25 04:53:57', NULL),
(23, 1, NULL, 2, 'AD 1253 XA', NULL, NULL, NULL, 'Pemilik Kendaraan 23', 'Kendal', 'Nissan X-Trail', '2022', '2022', '500 CC', 'Coklat', 'NRC5153735B748E', 'NMAB3A9544', 'BPKB000023', 'Hitam', 'Solar', 'AD', '028382', 483000, 50000, 1124000, NULL, '2028-10-05', 38504, 5000, 0, 0, 35738, '2026-03-05', 'aman', 'service', '2026-11-09 01:41:11', '2026-11-09 01:41:11', NULL),
(24, 1, NULL, 3, 'AE 1264 YB', NULL, NULL, NULL, 'Pemilik Kendaraan 24', 'Batang', 'Nissan Livina', '2019', '2019', '1000 CC', 'Kuning', 'NR249973A0D8662', 'NMADFDF0BD', 'BPKB000024', 'Hitam', 'Pertamax Turbo', 'AE', '029616', 224000, 48000, 689000, NULL, '2026-12-05', 64300, 5000, 0, 0, 60979, '2026-05-05', 'service', 'bermasalah', '2026-12-11 06:46:11', '2026-12-11 06:46:11', NULL),
(25, 1, NULL, 1, 'AG 1275 ZC', NULL, NULL, NULL, 'Pemilik Kendaraan 25', 'Wonosobo', 'Nissan Terra', '2016', '2016', '1500 CC', 'Hitam', 'NR1233A73D59FC1', 'NM3B083C41', 'BPKB000025', 'Hitam', 'Pertalite', 'AG', '030850', 490000, 60000, 1033000, NULL, '2027-12-05', 32654, 5000, 0, 0, 29909, '2026-06-05', 'aman', 'tersedia', '2026-01-12 06:23:53', '2026-01-12 06:23:53', NULL),
(26, 1, NULL, 2, 'AA 1286 AD', NULL, NULL, NULL, 'Pemilik Kendaraan 26', 'Magelang', 'Isuzu Panther', '2020', '2020', '1500 CC', 'Putih', 'NR8B7FE74809E8F', 'NM11A757F7', 'BPKB000026', 'Hitam', 'Pertamax', 'AA', '032084', 568000, 72000, 1902000, NULL, '2027-08-05', 71451, 5000, 0, 0, 69577, '2026-05-05', 'service', 'disewa', '2026-02-18 06:13:02', '2026-02-18 06:13:02', NULL),
(27, 1, NULL, 3, 'AB 1297 BE', NULL, NULL, NULL, 'Pemilik Kendaraan 27', 'Purworejo', 'Isuzu D-Max', '2018', '2018', '500 CC', 'Silver', 'NRB559A1B082827', 'NM2BA7C96A', 'BPKB000027', 'Hitam', 'Solar', 'AB', '033318', 475000, 76000, 1404000, NULL, '2028-06-05', 88547, 5000, 0, 0, 82358, '2026-11-05', 'aman', 'service', '2026-03-13 08:03:15', '2026-03-13 08:03:15', NULL),
(28, 1, NULL, 1, 'AD 1308 CF', NULL, NULL, NULL, 'Pemilik Kendaraan 28', 'Kebumen', 'Isuzu Elf', '2020', '2020', '500 CC', 'Merah', 'NR8868E52D15081', 'NMF004F89A', 'BPKB000028', 'Hitam', 'Pertamax Turbo', 'AD', '034552', 436000, 35000, 1480000, NULL, '2028-02-05', 35745, 5000, 0, 0, 30609, '2026-06-05', 'service', 'bermasalah', '2026-04-21 06:44:19', '2026-04-21 06:44:19', NULL),
(29, 1, NULL, 2, 'AE 1319 DG', NULL, NULL, NULL, 'Pemilik Kendaraan 29', 'Purwokerto', 'Wuling Almaz', '2015', '2015', '1000 CC', 'Biru', 'NR9B965F12D9041', 'NM09AD4CEA', 'BPKB000029', 'Hitam', 'Pertalite', 'AE', '035786', 548000, 77000, 1869000, NULL, '2027-07-05', 61984, 5000, 0, 0, 55057, '2026-04-05', 'aman', 'tersedia', '2026-05-17 07:50:31', '2026-05-17 07:50:31', NULL),
(30, 1, NULL, 3, 'AG 1330 EH', NULL, NULL, NULL, 'Pemilik Kendaraan 30', 'Temanggung', 'Wuling Air ev', '2021', '2021', '1000 CC', 'Abu-abu', 'NR5238145D8FA5E', 'NMB7E2C1AB', 'BPKB000030', 'Hitam', 'Pertamax', 'AG', '037020', 252000, 59000, 688000, NULL, '2028-10-05', 85648, 5000, 0, 0, 83356, '2026-06-05', 'service', 'disewa', '2026-06-02 04:08:02', '2026-06-02 04:08:02', NULL),
(31, 1, NULL, 1, 'AA 1341 FI', NULL, NULL, NULL, 'Pemilik Kendaraan 31', 'Kendal', 'Toyota Avanza', '2022', '2022', '1500 CC', 'Coklat', 'NR8551649018B27', 'NMC0EF36C6', 'BPKB000031', 'Hitam', 'Solar', 'AA', '038254', 582000, 49000, 1104000, NULL, '2027-07-05', 27153, 5000, 0, 0, 23350, '2026-01-05', 'aman', 'service', '2026-07-02 02:27:02', '2026-07-02 02:27:02', NULL),
(32, 1, NULL, 2, 'AB 1352 GJ', NULL, NULL, NULL, 'Pemilik Kendaraan 32', 'Batang', 'Toyota Innova', '2022', '2022', '1500 CC', 'Kuning', 'NR83DC5F76D3D1F', 'NM1A73548C', 'BPKB000032', 'Hitam', 'Pertamax Turbo', 'AB', '039488', 386000, 73000, 532000, NULL, '2027-12-05', 84333, 5000, 0, 0, 81237, '2026-08-05', 'service', 'bermasalah', '2026-08-30 02:42:14', '2026-08-30 02:42:14', NULL),
(33, 1, NULL, 3, 'AD 1363 HK', NULL, NULL, NULL, 'Pemilik Kendaraan 33', 'Wonosobo', 'Toyota Rush', '2015', '2015', '1000 CC', 'Hitam', 'NR7D8A942BB2B06', 'NMD7DE1C30', 'BPKB000033', 'Hitam', 'Pertalite', 'AD', '040722', 400000, 38000, 1921000, NULL, '2027-06-05', 39093, 5000, 0, 0, 33865, '2025-12-05', 'aman', 'tersedia', '2026-09-27 09:54:24', '2026-09-27 09:54:24', NULL),
(34, 1, NULL, 1, 'AE 1374 IL', NULL, NULL, NULL, 'Pemilik Kendaraan 34', 'Magelang', 'Toyota Fortuner', '2023', '2023', '1500 CC', 'Putih', 'NR6BB7CA4622D0E', 'NMBCAF1E4D', 'BPKB000034', 'Hitam', 'Pertamax', 'AE', '041956', 492000, 64000, 1789000, NULL, '2027-08-05', 45529, 5000, 0, 0, 41099, '2026-06-05', 'service', 'disewa', '2026-10-05 04:02:31', '2026-10-05 04:02:31', NULL),
(35, 1, NULL, 2, 'AG 1385 JM', NULL, NULL, NULL, 'Pemilik Kendaraan 35', 'Purworejo', 'Toyota Calya', '2024', '2024', '1000 CC', 'Silver', 'NR2B41A619C9BF1', 'NM796B7335', 'BPKB000035', 'Hitam', 'Solar', 'AG', '043190', 270000, 71000, 1080000, NULL, '2027-02-05', 102087, 5000, 0, 0, 96433, '2026-09-05', 'aman', 'service', '2026-11-30 01:45:01', '2026-11-30 01:45:01', NULL),
(36, 1, NULL, 3, 'AA 1396 KN', NULL, NULL, NULL, 'Pemilik Kendaraan 36', 'Kebumen', 'Honda Brio', '2020', '2020', '1000 CC', 'Merah', 'NREF70459230C5C', 'NM5B1C5010', 'BPKB000036', 'Hitam', 'Pertamax Turbo', 'AA', '044424', 295000, 68000, 503000, NULL, '2028-07-05', 111619, 5000, 0, 0, 106723, '2026-05-05', 'service', 'bermasalah', '2026-12-29 09:33:58', '2026-12-29 09:33:58', NULL),
(37, 1, NULL, 1, 'AB 1407 LO', NULL, NULL, NULL, 'Pemilik Kendaraan 37', 'Purwokerto', 'Honda Mobilio', '2017', '2017', '1500 CC', 'Biru', 'NRB4F6268FE8E3C', 'NM66823A28', 'BPKB000037', 'Hitam', 'Pertalite', 'AB', '045658', 470000, 46000, 907000, NULL, '2027-01-05', 23670, 5000, 0, 0, 22517, '2026-10-05', 'aman', 'tersedia', '2026-01-17 01:32:27', '2026-01-17 01:32:27', NULL),
(38, 1, NULL, 2, 'AD 1418 MP', NULL, NULL, NULL, 'Pemilik Kendaraan 38', 'Temanggung', 'Honda HR-V', '2016', '2016', '500 CC', 'Abu-abu', 'NR09F7566B4E018', 'NM6D3C7CF5', 'BPKB000038', 'Hitam', 'Pertamax', 'AD', '046892', 290000, 66000, 791000, NULL, '2028-01-05', 58328, 5000, 0, 0, 53443, '2026-04-05', 'service', 'disewa', '2026-02-01 01:28:19', '2026-02-01 01:28:19', NULL),
(39, 1, NULL, 3, 'AE 1429 NQ', NULL, NULL, NULL, 'Pemilik Kendaraan 39', 'Kendal', 'Honda CR-V', '2023', '2023', '1000 CC', 'Coklat', 'NR2DFC28E9E22E4', 'NMBE1C5CD3', 'BPKB000039', 'Hitam', 'Solar', 'AE', '048126', 268000, 50000, 1163000, NULL, '2028-11-05', 88615, 5000, 0, 0, 85494, '2026-05-05', 'aman', 'service', '2026-03-30 03:17:20', '2026-03-30 03:17:20', NULL),
(40, 1, NULL, 1, 'AG 1440 OR', NULL, NULL, NULL, 'Pemilik Kendaraan 40', 'Batang', 'Honda Jazz', '2022', '2022', '1500 CC', 'Kuning', 'NRD21A1A31A7898', 'NM21C25BDA', 'BPKB000040', 'Hitam', 'Pertamax Turbo', 'AG', '049360', 439000, 32000, 1796000, NULL, '2027-02-05', 34375, 5000, 0, 0, 26557, '2026-03-05', 'service', 'bermasalah', '2026-04-07 08:24:24', '2026-04-07 08:24:24', NULL),
(41, 1, NULL, 2, 'AA 1451 PS', NULL, NULL, NULL, 'Pemilik Kendaraan 41', 'Wonosobo', 'Mitsubishi Xpander', '2018', '2018', '1000 CC', 'Hitam', 'NR5BB2C9B97AB51', 'NM20FFAE4E', 'BPKB000041', 'Hitam', 'Pertalite', 'AA', '050594', 555000, 31000, 1634000, NULL, '2028-01-05', 100147, 5000, 0, 0, 98952, '2026-09-05', 'aman', 'tersedia', '2026-05-30 01:10:56', '2026-05-30 01:10:56', NULL),
(42, 1, NULL, 3, 'AB 1462 QT', NULL, NULL, NULL, 'Pemilik Kendaraan 42', 'Magelang', 'Mitsubishi Pajero', '2020', '2020', '1500 CC', 'Putih', 'NR4DB76BF66AFB5', 'NM68D57762', 'BPKB000042', 'Hitam', 'Pertamax', 'AB', '051828', 237000, 56000, 955000, NULL, '2028-09-05', 67747, 5000, 0, 0, 65286, '2026-01-05', 'service', 'disewa', '2026-06-29 02:10:19', '2026-06-29 02:10:19', NULL),
(43, 1, NULL, 1, 'AD 1473 RU', NULL, NULL, NULL, 'Pemilik Kendaraan 43', 'Purworejo', 'Mitsubishi L300', '2018', '2018', '1000 CC', 'Silver', 'NR0DC971245341E', 'NMBA4C4814', 'BPKB000043', 'Hitam', 'Solar', 'AD', '053062', 572000, 43000, 942000, NULL, '2027-11-05', 107343, 5000, 0, 0, 100257, '2026-11-05', 'aman', 'service', '2026-07-27 08:59:04', '2026-07-27 08:59:04', NULL),
(44, 1, NULL, 2, 'AE 1484 SV', NULL, NULL, NULL, 'Pemilik Kendaraan 44', 'Kebumen', 'Mitsubishi Outlander', '2022', '2022', '1500 CC', 'Merah', 'NR476664C2FBE1E', 'NMB8004991', 'BPKB000044', 'Hitam', 'Pertamax Turbo', 'AE', '054296', 205000, 78000, 1593000, NULL, '2027-11-05', 104015, 5000, 0, 0, 98995, '2026-03-05', 'service', 'bermasalah', '2026-08-07 04:52:07', '2026-08-07 04:52:07', NULL),
(45, 1, NULL, 3, 'AG 1495 TW', NULL, NULL, NULL, 'Pemilik Kendaraan 45', 'Purwokerto', 'Daihatsu Xenia', '2021', '2021', '1500 CC', 'Biru', 'NR7627556EB210F', 'NMF58C9AE1', 'BPKB000045', 'Hitam', 'Pertalite', 'AG', '055530', 542000, 34000, 886000, NULL, '2028-09-05', 94125, 5000, 0, 0, 88801, '2026-07-05', 'aman', 'tersedia', '2026-09-01 03:28:33', '2026-09-01 03:28:33', NULL),
(46, 1, NULL, 1, 'AA 1506 UX', NULL, NULL, NULL, 'Pemilik Kendaraan 46', 'Temanggung', 'Daihatsu Terios', '2015', '2015', '500 CC', 'Abu-abu', 'NR10E297C43FFA9', 'NM06A94CA6', 'BPKB000046', 'Hitam', 'Pertamax', 'AA', '056764', 299000, 46000, 1963000, NULL, '2028-10-05', 105976, 5000, 0, 0, 98458, '2026-10-05', 'service', 'disewa', '2026-10-10 02:59:15', '2026-10-10 02:59:15', NULL),
(47, 1, NULL, 2, 'AB 1517 VY', NULL, NULL, NULL, 'Pemilik Kendaraan 47', 'Kendal', 'Daihatsu Sigra', '2021', '2021', '500 CC', 'Coklat', 'NRF3E8AC22132E1', 'NM16A92731', 'BPKB000047', 'Hitam', 'Solar', 'AB', '057998', 549000, 67000, 508000, NULL, '2026-11-05', 60347, 5000, 0, 0, 53470, '2026-04-05', 'aman', 'service', '2026-11-26 05:43:34', '2026-11-26 05:43:34', NULL),
(48, 1, NULL, 3, 'AD 1528 WZ', NULL, NULL, NULL, 'Pemilik Kendaraan 48', 'Batang', 'Daihatsu Gran Max', '2015', '2015', '1000 CC', 'Kuning', 'NR8F3EB52F6AA35', 'NM161F258D', 'BPKB000048', 'Hitam', 'Pertamax Turbo', 'AD', '059232', 339000, 75000, 1460000, NULL, '2027-04-05', 0, 5000, 0, 0, 0, '2026-05-05', 'service', 'bermasalah', '2026-12-11 10:02:09', '2026-12-11 10:02:09', NULL),
(49, 1, NULL, 1, 'AE 1539 XA', NULL, NULL, NULL, 'Pemilik Kendaraan 49', 'Wonosobo', 'Suzuki Ertiga', '2023', '2023', '500 CC', 'Hitam', 'NREDD43B2F51720', 'NMDE6CB379', 'BPKB000049', 'Hitam', 'Pertalite', 'AE', '060466', 438000, 59000, 1532000, NULL, '2027-01-05', 103858, 5000, 0, 0, 102777, '2026-09-05', 'aman', 'tersedia', '2026-01-08 10:13:02', '2026-01-08 10:13:02', NULL),
(50, 1, NULL, 2, 'AG 1550 YB', NULL, NULL, NULL, 'Pemilik Kendaraan 50', 'Magelang', 'Suzuki APV', '2021', '2021', '500 CC', 'Putih', 'NREBB917F2E3BB4', 'NM0093B6FC', 'BPKB000050', 'Hitam', 'Pertamax', 'AG', '061700', 324000, 59000, 804000, NULL, '2027-11-05', 17277, 5000, 0, 0, 12010, '2026-05-05', 'service', 'disewa', '2026-02-16 10:06:22', '2026-02-16 10:06:22', NULL),
(51, 1, NULL, 7, 'B 1234 TEST', NULL, NULL, NULL, 'Test Owner 1', 'Jakarta', 'Toyota Avanza', '2020', '2020', '1500 CC', 'Putih', 'NRTEST001', 'NMTEST001', 'BPKBTEST001', 'Hitam', 'Pertalite', 'B', '001234', 20000, 20000, 1000000, NULL, '2027-12-05', 50000, 5000, 0, 0, 48000, '2026-10-05', 'aman', 'tersedia', '2026-12-05 06:10:53', '2026-12-05 06:10:53', NULL),
(52, 1, NULL, 8, 'B 5678 TEST', NULL, NULL, NULL, 'Test Owner 2', 'Jakarta', 'Daihatsu Xenia', '2021', '2021', '1300 CC', 'Silver', 'NRTEST002', 'NMTEST002', 'BPKBTEST002', 'Hitam', 'Pertamax', 'B', '005678', 20000, 20000, 1000000, NULL, '2027-12-05', 30000, 5000, 0, 0, 27000, '2026-11-05', 'aman', 'tersedia', '2026-12-05 06:10:53', '2026-12-05 06:10:53', NULL),
(53, 1, NULL, 9, 'B 9012 TEST', NULL, NULL, NULL, 'Test Owner 3', 'Jakarta', 'Suzuki Ertiga', '2022', '2022', '1500 CC', 'Hitam', 'NRTEST003', 'NMTEST003', 'BPKBTEST003', 'Hitam', 'Pertalite', 'B', '009012', 20000, 20000, 1000000, NULL, '2027-12-05', 15000, 5000, 0, 0, 12000, '2026-11-14', 'aman', 'tersedia', '2026-12-05 06:10:53', '2026-12-05 06:10:53', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keuangans`
--

CREATE TABLE `keuangans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `source_type` varchar(255) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `divisi` varchar(255) DEFAULT NULL,
  `kategori` varchar(255) NOT NULL,
  `metode` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `pemasukan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `pengeluaran` decimal(15,2) NOT NULL DEFAULT 0.00,
  `saldo` decimal(15,2) NOT NULL DEFAULT 0.00,
  `sumber` enum('manual','auto') NOT NULL DEFAULT 'manual',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keuangans`
--

INSERT INTO `keuangans` (`id`, `tanggal`, `reference`, `source_type`, `source_id`, `user_id`, `divisi`, `kategori`, `metode`, `keterangan`, `pemasukan`, `pengeluaran`, `saldo`, `sumber`, `created_at`, `updated_at`) VALUES
(1, '2026-12-07', 'LBKG-20261207102557-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 100000.00, 0.00, 'manual', '2026-12-07 03:25:57', '2026-12-07 03:25:57'),
(2, '2026-12-07', 'LBKG-20261207102812-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 0.00, 0.00, 'manual', '2026-12-07 03:28:12', '2026-12-07 03:28:12'),
(3, '2026-12-07', 'LBKG-20261207102813-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 0.00, 0.00, 'manual', '2026-12-07 03:28:13', '2026-12-07 03:28:13'),
(4, '2026-12-07', 'LBKG-20261207102828-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 0.00, 0.00, 'manual', '2026-12-07 03:28:28', '2026-12-07 03:28:28'),
(5, '2026-12-07', 'LBKG-20261207102848-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 100000.00, 0.00, 'manual', '2026-12-07 03:28:48', '2026-12-07 03:28:48'),
(6, '2026-12-07', 'LBKG-20261207103021-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 200000.00, 0.00, 'manual', '2026-12-07 03:30:21', '2026-12-07 03:30:21'),
(7, '2026-12-07', 'LBKG-20261207104538-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 50000.00, 0.00, 'manual', '2026-12-07 03:45:38', '2026-12-07 03:45:38'),
(8, '2026-12-07', 'LBKG-20261207104607-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 110000.00, 0.00, 'manual', '2026-12-07 03:46:07', '2026-12-07 03:46:07'),
(9, '2026-12-07', 'LBKG-20261207104638-1', NULL, NULL, 1, 'Superadmin', 'Pengeluaran', NULL, 'Operasional Sopir dan Tarif Sopir - Mitsubishi Xpander - RNT-20261207-001 - Budi Santoso', 0.00, 100000.00, 0.00, 'manual', '2026-12-07 03:46:38', '2026-12-07 03:46:38'),
(10, '2026-12-07', 'TFSPR-4-1796616892', NULL, NULL, 1, 'Keuangan', 'Pengeluaran', 'Transfer', 'Operasional Sopir dan Tarif Sopir - Toyota Innova (AB 1022 CF) - No rental RNT-20261207-003 - Sopir Eko Prasetyo', 0.00, 600000.00, -600000.00, 'auto', '2026-12-07 04:14:52', '2026-12-07 04:14:52'),
(11, '2026-12-07', 'TFSPR-3-1796616935', NULL, NULL, 1, 'Keuangan', 'Pengeluaran', 'Transfer', 'Operasional Sopir dan Tarif Sopir - Toyota Avanza (AA 1011 BE) - No rental RNT-20261207-002 - Sopir Ahmad Wijaya', 0.00, 600000.00, -1200000.00, 'auto', '2026-12-07 04:15:35', '2026-12-07 04:15:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kir`
--

CREATE TABLE `kir` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `no_ktp` varchar(255) NOT NULL,
  `nama_ktp` varchar(255) NOT NULL,
  `lokasi_uji` varchar(255) NOT NULL,
  `penguji` varchar(255) DEFAULT NULL,
  `status_uji` enum('uji berkala','uji pertama') NOT NULL,
  `no_uji` varchar(255) NOT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `persetujuan` varchar(255) DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Tanggal saat pembayaran disetujui',
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `status_aktif` enum('aktif','expired','tidak_aktif') NOT NULL DEFAULT 'tidak_aktif' COMMENT 'Status aktif: aktif/expired/tidak_aktif',
  `nama_rekening` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kir`
--

INSERT INTO `kir` (`id`, `kendaraan_id`, `no_ktp`, `nama_ktp`, `lokasi_uji`, `penguji`, `status_uji`, `no_uji`, `masa_berlaku`, `biaya`, `tanggal_bayar`, `tanggal_buat`, `pembayaran_id`, `persetujuan`, `tanggal_approval`, `status`, `status_aktif`, `nama_rekening`, `nama_bank`, `no_rekening`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, '3170000000000001', 'Pemilik Kendaraan 1', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-001', '2027-09-22', 300000.00, '2026-12-01', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(2, 2, '3170000000000002', 'Pemilik Kendaraan 2', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-002', '2027-01-23', 350000.00, '2026-11-15', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(3, 3, '3170000000000003', 'Pemilik Kendaraan 3', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-003', '2027-08-07', 100000.00, '2026-11-26', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(4, 4, '3170000000000004', 'Pemilik Kendaraan 4', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-004', '2028-01-27', 100000.00, '2026-12-03', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(5, 5, '3170000000000005', 'Pemilik Kendaraan 5', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-005', '2028-01-14', 500000.00, '2026-11-05', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(6, 6, '3170000000000006', 'Pemilik Kendaraan 6', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-006', '2027-12-28', 400000.00, '2026-11-25', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(7, 7, '3170000000000007', 'Pemilik Kendaraan 7', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-007', '2026-10-28', 400000.00, '2026-11-07', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(8, 8, '3170000000000008', 'Pemilik Kendaraan 8', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-008', '2028-10-16', 350000.00, '2026-11-05', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(9, 9, '3170000000000009', 'Pemilik Kendaraan 9', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-009', '2028-03-05', 200000.00, '2026-12-02', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(10, 10, '3170000000000010', 'Pemilik Kendaraan 10', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-010', '2027-03-07', 50000.00, '2026-11-18', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(11, 11, '3170000000000011', 'Pemilik Kendaraan 11', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-011', '2028-05-09', 500000.00, '2026-11-09', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(12, 12, '3170000000000012', 'Pemilik Kendaraan 12', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-012', '2028-10-28', 350000.00, '2026-11-28', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(13, 13, '3170000000000013', 'Pemilik Kendaraan 13', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-013', '2028-09-02', 250000.00, '2026-11-19', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(14, 14, '3170000000000014', 'Pemilik Kendaraan 14', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-014', '2028-09-03', 300000.00, '2026-11-23', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(15, 15, '3170000000000015', 'Pemilik Kendaraan 15', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-015', '2027-10-11', 50000.00, '2026-12-05', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(16, 16, '3170000000000016', 'Pemilik Kendaraan 16', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-016', '2027-02-11', 200000.00, '2026-11-30', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(17, 17, '3170000000000017', 'Pemilik Kendaraan 17', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-017', '2028-03-23', 500000.00, '2026-11-27', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(18, 18, '3170000000000018', 'Pemilik Kendaraan 18', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-018', '2028-05-09', 500000.00, '2026-11-06', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(19, 19, '3170000000000019', 'Pemilik Kendaraan 19', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-019', '2028-01-16', 450000.00, '2026-11-08', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(20, 20, '3170000000000020', 'Pemilik Kendaraan 20', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-020', '2028-02-11', 500000.00, '2026-11-16', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(21, 21, '3170000000000021', 'Pemilik Kendaraan 21', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-021', '2027-06-23', 100000.00, '2026-11-26', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(22, 22, '3170000000000022', 'Pemilik Kendaraan 22', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-022', '2027-05-19', 300000.00, '2026-11-06', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(23, 23, '3170000000000023', 'Pemilik Kendaraan 23', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-023', '2026-11-09', 350000.00, '2026-11-19', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(24, 24, '3170000000000024', 'Pemilik Kendaraan 24', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-024', '2027-03-18', 50000.00, '2026-11-12', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(25, 25, '3170000000000025', 'Pemilik Kendaraan 25', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-025', '2027-10-05', 300000.00, '2026-11-19', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(26, 26, '3170000000000026', 'Pemilik Kendaraan 26', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-026', '2027-09-07', 400000.00, '2026-11-14', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(27, 27, '3170000000000027', 'Pemilik Kendaraan 27', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-027', '2027-08-27', 50000.00, '2026-12-02', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(28, 28, '3170000000000028', 'Pemilik Kendaraan 28', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-028', '2027-10-22', 500000.00, '2026-11-08', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(29, 29, '3170000000000029', 'Pemilik Kendaraan 29', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-029', '2027-12-17', 400000.00, '2026-11-22', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(30, 30, '3170000000000030', 'Pemilik Kendaraan 30', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-030', '2027-04-12', 500000.00, '2026-12-04', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(31, 31, '3170000000000031', 'Pemilik Kendaraan 31', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-031', '2028-10-03', 200000.00, '2026-11-18', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(32, 32, '3170000000000032', 'Pemilik Kendaraan 32', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-032', '2027-10-08', 50000.00, '2026-11-07', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(33, 33, '3170000000000033', 'Pemilik Kendaraan 33', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-033', '2027-03-13', 400000.00, '2026-12-05', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(34, 34, '3170000000000034', 'Pemilik Kendaraan 34', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-034', '2027-02-15', 250000.00, '2026-11-25', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(35, 35, '3170000000000035', 'Pemilik Kendaraan 35', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-035', '2027-07-11', 450000.00, '2026-11-17', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(36, 36, '3170000000000036', 'Pemilik Kendaraan 36', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-036', '2026-10-11', 200000.00, '2026-11-25', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(37, 37, '3170000000000037', 'Pemilik Kendaraan 37', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-037', '2027-03-08', 350000.00, '2026-11-06', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(38, 38, '3170000000000038', 'Pemilik Kendaraan 38', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-038', '2027-09-26', 350000.00, '2026-11-17', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(39, 39, '3170000000000039', 'Pemilik Kendaraan 39', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-039', '2027-10-27', 500000.00, '2026-11-26', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(40, 40, '3170000000000040', 'Pemilik Kendaraan 40', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-040', '2027-03-31', 150000.00, '2026-11-22', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(41, 41, '3170000000000041', 'Pemilik Kendaraan 41', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-041', '2026-11-22', 100000.00, '2026-11-12', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(42, 42, '3170000000000042', 'Pemilik Kendaraan 42', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-042', '2027-04-08', 350000.00, '2026-11-13', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(43, 43, '3170000000000043', 'Pemilik Kendaraan 43', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-043', '2027-10-26', 300000.00, '2026-11-10', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(44, 44, '3170000000000044', 'Pemilik Kendaraan 44', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-044', '2028-04-21', 350000.00, '2026-12-04', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(45, 45, '3170000000000045', 'Pemilik Kendaraan 45', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-045', '2027-03-05', 200000.00, '2026-11-11', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(46, 46, '3170000000000046', 'Pemilik Kendaraan 46', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-046', '2026-11-21', 300000.00, '2026-11-09', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(47, 47, '3170000000000047', 'Pemilik Kendaraan 47', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-047', '2028-11-15', 400000.00, '2026-11-28', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(48, 48, '3170000000000048', 'Pemilik Kendaraan 48', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-048', '2028-11-26', 200000.00, '2026-12-03', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(49, 49, '3170000000000049', 'Pemilik Kendaraan 49', 'UPTD PKB Dinas Perhubungan', NULL, 'uji pertama', 'KIR-2026-049', '2028-01-25', 150000.00, '2026-11-15', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(50, 50, '3170000000000050', 'Pemilik Kendaraan 50', 'UPTD PKB Dinas Perhubungan', NULL, 'uji berkala', 'KIR-2026-050', '2028-10-26', 250000.00, '2026-11-05', NULL, NULL, NULL, NULL, 'aktif', 'tidak_aktif', NULL, NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kir_history`
--

CREATE TABLE `kir_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kir_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `no_uji` varchar(255) NOT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `komisi_sales`
--

CREATE TABLE `komisi_sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_sales` varchar(255) NOT NULL,
  `bulan` varchar(255) NOT NULL,
  `total_penjualan` decimal(15,2) NOT NULL,
  `persen_komisi` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_komisi` decimal(15,2) NOT NULL,
  `status_bayar` varchar(255) NOT NULL DEFAULT 'Belum Dibayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontrak_aktifs`
--

CREATE TABLE `kontrak_aktifs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_kontrak` varchar(255) NOT NULL,
  `mitra` varchar(255) NOT NULL,
  `nilai` bigint(20) UNSIGNED NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `pic` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `perpanjangan` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kpi_appraisals`
--

CREATE TABLE `kpi_appraisals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `periode_evaluasi` varchar(255) NOT NULL,
  `disiplin` bigint(20) NOT NULL,
  `kolaborasi` bigint(20) NOT NULL,
  `produktivitas` bigint(20) NOT NULL,
  `nilai_akhir` decimal(5,2) NOT NULL,
  `evaluator` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_bookings`
--

CREATE TABLE `laporan_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jumlah_laporan` text NOT NULL,
  `saldo` decimal(15,2) NOT NULL,
  `lampiran` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran`)),
  `pengeluaran` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `laporan_bookings`
--

INSERT INTO `laporan_bookings` (`id`, `rental_id`, `kendaraan_id`, `tanggal`, `jumlah_laporan`, `saldo`, `lampiran`, `pengeluaran`, `created_at`, `updated_at`) VALUES
(1, 1, 11, '2026-12-07', 'mantap', 20000.00, '[{\"path\":\"uploads\\/laporan_booking\\/1796613957_6b162745324a8.pdf\",\"name\":\"DongkrakUlir_HiruTotyRiawan_25050730062.pdf\",\"type\":\"pdf\"}]', 100000.00, '2026-12-07 03:25:57', '2026-12-07 03:25:57'),
(2, 1, 11, '2026-12-07', 'dldldd', 0.00, NULL, 0.00, '2026-12-07 03:28:12', '2026-12-07 03:28:12'),
(3, 1, 11, '2026-12-07', 'dldldd', 0.00, NULL, 0.00, '2026-12-07 03:28:13', '2026-12-07 03:28:13'),
(4, 1, 11, '2026-12-07', 'dldldd', 0.00, NULL, 0.00, '2026-12-07 03:28:28', '2026-12-07 03:28:28'),
(5, 1, 14, '2026-12-07', 'dldldd', 20000.00, NULL, 100000.00, '2026-12-07 03:28:48', '2026-12-07 03:28:48'),
(6, 1, 11, '2026-12-07', 'mantap', 100000.00, NULL, 200000.00, '2026-12-07 03:30:21', '2026-12-07 03:30:21'),
(7, 1, 11, '2026-12-07', 'mantap', 20000.00, NULL, 50000.00, '2026-12-07 03:45:38', '2026-12-07 03:45:38'),
(8, 1, 11, '2026-12-07', 'itil', 20000.00, NULL, 110000.00, '2026-12-07 03:46:07', '2026-12-07 03:46:07'),
(9, 1, 11, '2026-12-07', 'ohooh', 200000.00, NULL, 100000.00, '2026-12-07 03:46:38', '2026-12-07 03:46:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_kehilangans`
--

CREATE TABLE `laporan_kehilangans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kehilangan_id` bigint(20) UNSIGNED NOT NULL,
  `laporan` text NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `lokasi_pencarian` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_keuangan`
--

CREATE TABLE `laporan_keuangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `pendapatan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `beban` decimal(15,2) NOT NULL DEFAULT 0.00,
  `laba` decimal(15,2) NOT NULL DEFAULT 0.00,
  `periode` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `leasing_payments`
--

CREATE TABLE `leasing_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `data_leasing_id` bigint(20) UNSIGNED NOT NULL,
  `bulan_cicilan` date NOT NULL,
  `nominal` bigint(20) NOT NULL,
  `tanggal_catat` date NOT NULL,
  `keuangan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `legal_documents`
--

CREATE TABLE `legal_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama_dokumen` varchar(255) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `pihak_terkait` varchar(255) NOT NULL,
  `tgl_terbit` date NOT NULL,
  `berlaku_hingga` date DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `format` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `litigasis`
--

CREATE TABLE `litigasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kasus` varchar(255) NOT NULL,
  `lawan` varchar(255) NOT NULL,
  `jenis_kasus` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `pengacara` varchar(255) NOT NULL,
  `tanggal_sidang` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `loyalties`
--

CREATE TABLE `loyalties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_program` varchar(255) NOT NULL,
  `nama_program` varchar(255) NOT NULL,
  `jenis_reward` varchar(255) NOT NULL,
  `akumulasi_poin` varchar(255) NOT NULL,
  `konversi_poin` varchar(255) NOT NULL,
  `periode_mulai` date NOT NULL,
  `periode_akhir` date NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `member`
--

CREATE TABLE `member` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pelanggan` varchar(255) DEFAULT NULL,
  `kontak_pelanggan` varchar(255) DEFAULT NULL,
  `no_ktp` varchar(20) DEFAULT NULL,
  `email_pelanggan` varchar(255) DEFAULT NULL,
  `jenis_pelanggan` enum('perorangan','perusahaan') DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `member`
--

INSERT INTO `member` (`id`, `nama_pelanggan`, `kontak_pelanggan`, `no_ktp`, `email_pelanggan`, `jenis_pelanggan`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'aji', '098767899', NULL, 'hirutotiriawan@gmail.com', 'perorangan', 'sfsfsf', '2026-12-07 03:24:36', '2026-12-07 03:24:36'),
(2, 'toty', '09899898', NULL, 'hirutotiriawan@gmail.com', 'perorangan', 'sfsfsf', '2026-12-07 04:13:40', '2026-12-07 04:13:40'),
(3, 'toty222', '09899898', NULL, 'hirutotiriawan@gmail.com', 'perorangan', 'sfsfsf', '2026-12-07 04:14:20', '2026-12-07 04:14:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `jenis_member` enum('perorangan','perusahaan') NOT NULL DEFAULT 'perorangan',
  `alamat` text DEFAULT NULL,
  `file_stnk` text DEFAULT NULL,
  `file_attachment` text DEFAULT NULL,
  `file_kontrak` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `members`
--

INSERT INTO `members` (`id`, `nama`, `kontak`, `email`, `jenis_member`, `alamat`, `file_stnk`, `file_attachment`, `file_kontrak`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso Test', '081234567890', 'budi.test@gmail.com', 'perorangan', 'Jl. Sudirman No. 123, Jakarta', NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(2, 'PT Maju Jaya Test', '021-5551234', 'info@majujayatest.com', 'perusahaan', 'Jl. Gatot Subroto No. 45, Jakarta', NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(3, 'Siti Rahayu Test', '082345678901', 'siti.test@gmail.com', 'perorangan', 'Jl. Thamrin No. 78, Jakarta', NULL, NULL, NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `member_kendaraan`
--

CREATE TABLE `member_kendaraan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_sewa` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `biaya_sewa` bigint(20) NOT NULL DEFAULT 0,
  `status_sewa` enum('aktif','selesai') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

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
(366, '_disabled_2026_09_05_093800_rename_purchasero_tables_to_pembayaran', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `network_monitorings`
--

CREATE TABLE `network_monitorings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `ip_public` varchar(255) NOT NULL,
  `status_koneksi` varchar(255) NOT NULL,
  `bandwidth` varchar(255) NOT NULL,
  `downtime` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `otomatisasis`
--

CREATE TABLE `otomatisasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `workflow_id` varchar(255) NOT NULL,
  `nama_workflow` varchar(255) NOT NULL,
  `trigger_event` varchar(255) NOT NULL,
  `syarat_tambahan` varchar(255) DEFAULT NULL,
  `aksi` varchar(255) NOT NULL,
  `delay_aksi` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `pic` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pajak_histories`
--

CREATE TABLE `pajak_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pajak_kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_pajak` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `diperpanjang_pada` timestamp NOT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `nama_pemilik` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pajak_kendaraans`
--

CREATE TABLE `pajak_kendaraans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_pajak` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_buat` date DEFAULT NULL,
  `status` enum('belum_bayar','sudah_bayar') NOT NULL DEFAULT 'belum_bayar',
  `status_aktif` enum('tidak_aktif','aktif','expired') NOT NULL DEFAULT 'tidak_aktif',
  `keterangan` text DEFAULT NULL,
  `nama_pemilik` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `persetujuan` varchar(255) DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Tanggal saat pembayaran disetujui',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payrolls`
--

CREATE TABLE `payrolls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `gaji_pokok` decimal(15,2) NOT NULL,
  `tunjangan` decimal(15,2) NOT NULL,
  `thr` decimal(15,2) NOT NULL,
  `bpjs` decimal(15,2) NOT NULL,
  `pph21` decimal(15,2) NOT NULL,
  `total_gaji` decimal(15,2) NOT NULL,
  `slip_gaji` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayarans`
--

CREATE TABLE `pembayarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_pr` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `departemen` varchar(255) DEFAULT NULL,
  `tipe_pembayaran` enum('belanja','service') NOT NULL DEFAULT 'belanja',
  `kendaraan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_service` date DEFAULT NULL,
  `kilometer` bigint(20) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `lampiran_tambahan` varchar(255) DEFAULT NULL,
  `nama_penerima` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `nama_rekening` varchar(255) DEFAULT NULL,
  `pemohon` varchar(255) DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `barang_jasa` varchar(255) DEFAULT NULL,
  `kode_barang` varchar(255) DEFAULT NULL,
  `qty` bigint(20) DEFAULT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `alasan_permintaan` varchar(255) DEFAULT NULL,
  `keterangan` varchar(500) DEFAULT NULL,
  `informasi` text DEFAULT NULL,
  `nominal` bigint(20) DEFAULT NULL,
  `nominal_original` bigint(20) DEFAULT NULL COMMENT 'Total nominal sebelum partial approval (approved + rejected)',
  `status` varchar(255) DEFAULT NULL,
  `source_type` varchar(50) DEFAULT NULL COMMENT 'Jenis pengeluaran: asuransi_kendaraan, pajak, service_part, gps, kir, stnk, service_asuransi',
  `source_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'All fields from original form in JSON format' CHECK (json_valid(`source_data`)),
  `target_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'ID record di tabel tujuan setelah approved',
  `can_edit` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Flag untuk allow/disallow edit',
  `disetujui_oleh` varchar(255) DEFAULT NULL,
  `tanggal_persetujuan` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `terakhir_diajukan` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_approvals`
--

CREATE TABLE `pembayaran_approvals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pembayaran_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` enum('approved','rejected','bukti_global','submitted','approved_partial') DEFAULT NULL COMMENT 'Approval action',
  `catatan` text DEFAULT NULL COMMENT 'Notes from approver',
  `bukti_files` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Array of uploaded bukti files' CHECK (json_valid(`bukti_files`)),
  `attachment_files` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Array of uploaded attachment files (optional)' CHECK (json_valid(`attachment_files`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_items`
--

CREATE TABLE `pembayaran_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pembayaran_id` bigint(20) UNSIGNED NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `posisi` varchar(255) DEFAULT NULL,
  `part_number` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `harga_satuan` decimal(15,2) DEFAULT NULL,
  `subtotal` decimal(15,2) DEFAULT NULL,
  `spesifikasi` text DEFAULT NULL,
  `merk` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `bukti` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bukti`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_service_parts`
--

CREATE TABLE `pembayaran_service_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pembayaran_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_part` varchar(255) NOT NULL,
  `part_number` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `posisi` varchar(255) DEFAULT NULL,
  `merk` varchar(255) DEFAULT NULL,
  `tgl_pasang` date NOT NULL,
  `kilometer_pasang` bigint(20) NOT NULL DEFAULT 0,
  `kondisi` enum('Baik','Rusak','Perlu Ganti') NOT NULL DEFAULT 'Baik',
  `status_part` enum('Proses','Terpasang','Ditolak') NOT NULL DEFAULT 'Proses',
  `interval_nilai` int(11) NOT NULL DEFAULT 1,
  `interval_satuan` enum('hari','minggu','bulan','tahun') NOT NULL DEFAULT 'bulan',
  `biaya` bigint(20) NOT NULL DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `is_over_limit` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_sopirs`
--

CREATE TABLE `pembayaran_sopirs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sopir_id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `nama_sopir` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `jumlah_bayar` bigint(20) NOT NULL DEFAULT 0,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status` enum('pending','terkirim','diterima') NOT NULL DEFAULT 'terkirim',
  `tanggal_pembayaran` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_proyeks`
--

CREATE TABLE `pembelian_proyeks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pr_no` varchar(255) NOT NULL,
  `proyek` varchar(255) NOT NULL,
  `item_diminta` varchar(255) NOT NULL,
  `qty` bigint(20) NOT NULL DEFAULT 0,
  `vendor` varchar(255) DEFAULT NULL,
  `estimasi_harga` bigint(20) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL,
  `tgl_permintaan` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeliharaan_assets`
--

CREATE TABLE `pemeliharaan_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `tanggal_service` date NOT NULL,
  `jenis_service` varchar(255) NOT NULL,
  `vendor_pic` varchar(255) NOT NULL,
  `biaya` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL,
  `jadwal_selanjutnya` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penanggung_jawabs`
--

CREATE TABLE `penanggung_jawabs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `pic` varchar(255) NOT NULL,
  `tanggal_penempatan` date NOT NULL,
  `divisi` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penawarans`
--

CREATE TABLE `penawarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_quotation` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `pelanggan` varchar(255) NOT NULL,
  `produk_jasa` varchar(255) NOT NULL,
  `jumlah` bigint(20) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL,
  `valid_sampai` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyusutan_assets`
--

CREATE TABLE `penyusutan_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `tahun` year(4) NOT NULL,
  `nilai_awal` decimal(15,2) NOT NULL,
  `akumulasi_penyusutan` decimal(15,2) NOT NULL,
  `nilai_buku` decimal(15,2) NOT NULL,
  `metode` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pergerakan_assets`
--

CREATE TABLE `pergerakan_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pergerakan` varchar(255) NOT NULL,
  `dari_lokasi` varchar(255) NOT NULL,
  `ke_lokasi` varchar(255) NOT NULL,
  `dilakukan_oleh` varchar(255) NOT NULL,
  `disetujui_oleh` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `perolehan_assets`
--

CREATE TABLE `perolehan_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_perolehan` date NOT NULL,
  `kode_aset` varchar(255) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `metode_pembelian` varchar(255) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL,
  `pembayaran` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `policy_compliances`
--

CREATE TABLE `policy_compliances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_dokumen` varchar(255) NOT NULL,
  `versi` varchar(255) NOT NULL,
  `tanggal_berlaku` date NOT NULL,
  `tanggung_jawab` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `sertifikasi_terkait` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `presensis`
--

CREATE TABLE `presensis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `metode_presensi` varchar(255) NOT NULL,
  `lokasi_presensi` varchar(255) NOT NULL,
  `status` enum('Hadir','Alpa','Izin','Terlambat') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pricelist_diskons`
--

CREATE TABLE `pricelist_diskons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_harga` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `level_pelanggan` varchar(255) NOT NULL,
  `harga_normal` decimal(15,2) NOT NULL,
  `diskon` decimal(5,2) NOT NULL DEFAULT 0.00,
  `harga_diskon` decimal(15,2) NOT NULL,
  `periode_mulai` date NOT NULL,
  `periode_selesai` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `procurementos`
--

CREATE TABLE `procurementos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `workflow_id` varchar(255) DEFAULT NULL,
  `nama_workflow` varchar(255) DEFAULT NULL,
  `trigger_event` varchar(255) DEFAULT NULL,
  `syarat_tambahan` varchar(255) DEFAULT NULL,
  `aksi_dilakukan` varchar(255) DEFAULT NULL,
  `delay_aksi` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `pic` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_costs`
--

CREATE TABLE `project_costs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proyek` varchar(255) NOT NULL,
  `kategori_biaya` varchar(255) NOT NULL,
  `estimasi` decimal(15,2) NOT NULL DEFAULT 0.00,
  `realisasi` decimal(15,2) NOT NULL DEFAULT 0.00,
  `selisih` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_management`
--

CREATE TABLE `project_management` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_proyek` varchar(255) NOT NULL,
  `pic_proyek` varchar(255) NOT NULL,
  `tujuan` text NOT NULL,
  `estimasi_waktu` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `progres` bigint(20) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_plannings`
--

CREATE TABLE `project_plannings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_proyek` varchar(255) NOT NULL,
  `tahapan` varchar(255) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `durasi` bigint(20) NOT NULL DEFAULT 0,
  `pic` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_risks`
--

CREATE TABLE `project_risks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proyek` varchar(255) NOT NULL,
  `risiko` varchar(255) NOT NULL,
  `dampak` varchar(255) NOT NULL,
  `kemungkinan` varchar(255) NOT NULL,
  `mitigasi` text DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_timelines`
--

CREATE TABLE `project_timelines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proyek` varchar(255) NOT NULL,
  `kegiatan` varchar(255) NOT NULL,
  `deadline` date NOT NULL,
  `reminder` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `po_id` varchar(255) NOT NULL,
  `tanggal_po` date NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `pemohon` varchar(255) DEFAULT NULL,
  `departemen` varchar(255) DEFAULT NULL,
  `terkait_rfq` varchar(255) DEFAULT NULL,
  `total_barang` bigint(20) NOT NULL,
  `total_harga` bigint(20) NOT NULL,
  `status_po` varchar(255) NOT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `tanggal_terima` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `keterangan` varchar(500) DEFAULT NULL,
  `source_type` varchar(255) DEFAULT NULL COMMENT 'Type: gps, asuransi_kendaraan, pajak, etc',
  `source_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Raw form data from submission' CHECK (json_valid(`source_data`)),
  `status` enum('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Pending',
  `disetujui_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_persetujuan` datetime DEFAULT NULL,
  `catatan_approval` text DEFAULT NULL COMMENT 'Approval notes from admin',
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `can_edit` tinyint(1) NOT NULL DEFAULT 0,
  `terakhir_diajukan` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekonsiliasi_bank`
--

CREATE TABLE `rekonsiliasi_bank` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date DEFAULT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `reference_no` varchar(255) DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'IDR',
  `status_rekonsiliasi` enum('matched','unmatched','Pending') NOT NULL DEFAULT 'Pending',
  `invoice_id` varchar(255) DEFAULT NULL,
  `va` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reminder_service`
--

CREATE TABLE `reminder_service` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `service_part_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_reminder` varchar(255) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `interval_nilai` bigint(20) NOT NULL DEFAULT 1,
  `interval_satuan` enum('hari','minggu','bulan','tahun') NOT NULL DEFAULT 'bulan',
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `biaya` decimal(15,2) DEFAULT NULL,
  `status` enum('aktif','jatuh_tempo','selesai') NOT NULL DEFAULT 'aktif',
  `sudah_dibuat_masalah` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rentals`
--

CREATE TABLE `rentals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_rental` varchar(50) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `tipe_rental` varchar(20) DEFAULT NULL,
  `biaya_perkendaraan` decimal(15,2) DEFAULT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `tujuan` varchar(255) DEFAULT NULL,
  `tujuan_perjalanan` enum('dalam_kota','luar_kota') DEFAULT NULL,
  `alamat_pengantaran` varchar(255) DEFAULT NULL,
  `alamat_penjemputan` varchar(255) DEFAULT NULL,
  `durasi_jam` bigint(20) DEFAULT NULL,
  `durasi_hari` bigint(20) DEFAULT NULL,
  `durasi_bulan` bigint(20) DEFAULT NULL,
  `biaya_dasar` bigint(20) NOT NULL DEFAULT 0,
  `biaya_tambahan_total` bigint(20) NOT NULL DEFAULT 0,
  `subtotal` bigint(20) DEFAULT NULL,
  `total_biaya` bigint(20) NOT NULL DEFAULT 0,
  `ppn` decimal(5,2) DEFAULT NULL COMMENT 'PPN dalam persen (%)',
  `pph` decimal(5,2) DEFAULT NULL COMMENT 'PPH dalam persen (%)',
  `nama_bank_ppn` varchar(255) DEFAULT NULL,
  `no_rekening_ppn` varchar(255) DEFAULT NULL,
  `nama_pemilik_ppn` varchar(255) DEFAULT NULL,
  `metode_pembayaran` enum('tunai','transfer') DEFAULT NULL,
  `jenis_pembayaran` enum('lunas','dp') DEFAULT NULL,
  `nominal_dp` bigint(20) DEFAULT NULL,
  `nama_driver` varchar(255) DEFAULT NULL,
  `kontak_driver` varchar(255) DEFAULT NULL,
  `biaya_driver` bigint(20) DEFAULT NULL,
  `bukti_lunas` varchar(255) DEFAULT NULL,
  `bukti_dp` varchar(255) DEFAULT NULL,
  `bukti_pelunasan` varchar(255) DEFAULT NULL,
  `nominal_pelunasan` bigint(20) DEFAULT NULL,
  `status_pembayaran` enum('belum_bayar','dp','partial','lunas') NOT NULL DEFAULT 'belum_bayar',
  `status` enum('Pending','booking','aktif','selesai','batal') NOT NULL DEFAULT 'Pending',
  `status_kunci` enum('lepas_kunci','dengan_sopir') NOT NULL DEFAULT 'lepas_kunci',
  `sopir_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_sopir` enum('lunas','belum') NOT NULL DEFAULT 'belum',
  `status_pembookingan` enum('include','exclude') DEFAULT NULL COMMENT 'Include: biaya sopir masuk total | Exclude: hanya laporan, zona tetap masuk',
  `biaya_sopir_aktif` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Toggle untuk aktifkan input biaya sopir tambahan (bensin,tol,parkir,makan) - khusus untuk EXCLUDE',
  `zona` varchar(255) DEFAULT NULL,
  `harga_zona` int(11) DEFAULT NULL,
  `akomodasi` varchar(255) DEFAULT NULL,
  `harga_akomodasi` int(11) DEFAULT 0,
  `biaya_bensin` bigint(20) NOT NULL DEFAULT 0,
  `biaya_toll` bigint(20) NOT NULL DEFAULT 0,
  `biaya_parkir` bigint(20) NOT NULL DEFAULT 0,
  `uang_makan` bigint(20) NOT NULL DEFAULT 0,
  `total_biaya_sopir` bigint(20) NOT NULL DEFAULT 0,
  `tf_sopir` decimal(15,2) DEFAULT NULL,
  `bukti_tf_sopir` varchar(255) DEFAULT NULL,
  `tarif_sopir` decimal(15,2) DEFAULT NULL,
  `lampiran` text DEFAULT NULL,
  `lampiran_sopir` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran_sopir`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pakai_batas_biaya` tinyint(1) NOT NULL DEFAULT 0,
  `batas_biaya` decimal(15,2) DEFAULT NULL,
  `durasi_tahun` bigint(20) DEFAULT NULL,
  `invoice` varchar(255) DEFAULT NULL,
  `kelayakan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rentals`
--

INSERT INTO `rentals` (`id`, `no_rental`, `user_id`, `kendaraan_id`, `tipe_rental`, `biaya_perkendaraan`, `member_id`, `tanggal_mulai`, `tanggal_selesai`, `tujuan`, `tujuan_perjalanan`, `alamat_pengantaran`, `alamat_penjemputan`, `durasi_jam`, `durasi_hari`, `durasi_bulan`, `biaya_dasar`, `biaya_tambahan_total`, `subtotal`, `total_biaya`, `ppn`, `pph`, `nama_bank_ppn`, `no_rekening_ppn`, `nama_pemilik_ppn`, `metode_pembayaran`, `jenis_pembayaran`, `nominal_dp`, `nama_driver`, `kontak_driver`, `biaya_driver`, `bukti_lunas`, `bukti_dp`, `bukti_pelunasan`, `nominal_pelunasan`, `status_pembayaran`, `status`, `status_kunci`, `sopir_id`, `status_sopir`, `status_pembookingan`, `biaya_sopir_aktif`, `zona`, `harga_zona`, `akomodasi`, `harga_akomodasi`, `biaya_bensin`, `biaya_toll`, `biaya_parkir`, `uang_makan`, `total_biaya_sopir`, `tf_sopir`, `bukti_tf_sopir`, `tarif_sopir`, `lampiran`, `lampiran_sopir`, `created_at`, `updated_at`, `pakai_batas_biaya`, `batas_biaya`, `durasi_tahun`, `invoice`, `kelayakan`) VALUES
(1, 'RNT-20261207-001', 1, 11, 'bulanan', 500000.00, 1, '2026-12-07 12:00:00', '2027-02-07 12:00:00', NULL, NULL, NULL, NULL, NULL, NULL, 2, 1000000, 0, 1000000, 1000000, 0.00, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 'belum_bayar', 'booking', 'dengan_sopir', 1, 'belum', 'include', 1, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-07 03:24:37', '2026-12-07 03:24:37', 0, NULL, NULL, NULL, NULL),
(2, 'RNT-20261207-001', 1, 14, 'bulanan', 500000.00, 1, '2026-12-07 12:00:00', '2027-01-07 12:00:00', NULL, NULL, NULL, NULL, NULL, NULL, 1, 500000, 0, 500000, 500000, 0.00, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 'belum_bayar', 'booking', 'lepas_kunci', NULL, 'lunas', NULL, 1, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-07 03:24:37', '2026-12-07 03:24:37', 0, NULL, NULL, NULL, NULL),
(3, 'RNT-20261207-002', 1, 1, 'harian', 301000.00, 2, '2026-12-07 12:00:00', '2026-12-09 12:00:00', NULL, NULL, NULL, NULL, NULL, 2, NULL, 602000, 0, 602000, 1202000, 0.00, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 'belum_bayar', 'booking', 'dengan_sopir', 2, 'lunas', 'include', 1, 'Zona 1', 100000, NULL, 100000, 100000, 100000, 100000, 100000, 600000, 600000.00, 'bukti_pembayaran/1796616935_tf_sopir_Dongkrakulir HiruTotyRiawan_25050730062.pdf', 100000.00, NULL, NULL, '2026-12-07 04:13:40', '2026-12-07 04:15:35', 0, NULL, NULL, NULL, NULL),
(4, 'RNT-20261207-003', 1, 2, 'harian', 200000.00, 3, '2026-12-07 12:00:00', '2026-12-09 12:00:00', NULL, NULL, NULL, NULL, NULL, 2, NULL, 400000, 0, 400000, 1000000, 0.00, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 'belum_bayar', 'booking', 'dengan_sopir', 4, 'lunas', 'include', 1, 'Zona 1', 100000, NULL, 100000, 100000, 100000, 100000, 100000, 600000, 600000.00, 'bukti_pembayaran/1796616891_tf_sopir_Rodagigilurus_HiruTotyRiawan_25050730062.pdf', 100000.00, NULL, NULL, '2026-12-07 04:14:20', '2026-12-07 04:14:52', 0, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `rental_biaya_tambahan`
--

CREATE TABLE `rental_biaya_tambahan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `biaya_tambahan_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` bigint(20) NOT NULL DEFAULT 1,
  `subtotal` bigint(20) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `requestfor_quotations`
--

CREATE TABLE `requestfor_quotations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_rfq` varchar(255) NOT NULL,
  `tanggal_rfq` date NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `kode_barang` varchar(255) DEFAULT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `kuantitas` int(11) NOT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `harga_estimasi` int(11) DEFAULT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `status_rfq` varchar(255) NOT NULL DEFAULT 'Open',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `resign_offboardings`
--

CREATE TABLE `resign_offboardings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `jabatan_terakhir` varchar(255) NOT NULL,
  `tanggal_resign` date NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `status_offboarding` varchar(255) NOT NULL,
  `serah_terima` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `retur_penjualans`
--

CREATE TABLE `retur_penjualans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_retur` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `no_order` varchar(255) NOT NULL,
  `pelanggan` varchar(255) NOT NULL,
  `produk` varchar(255) NOT NULL,
  `qty` bigint(20) NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `nilai_retur` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `review_legals`
--

CREATE TABLE `review_legals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `pemohon` varchar(255) NOT NULL,
  `dokumen` varchar(255) NOT NULL,
  `status_review` varchar(255) NOT NULL,
  `pic_legal` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sales_orders`
--

CREATE TABLE `sales_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_no` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `pelanggan` varchar(255) NOT NULL,
  `produk_jasa` varchar(255) NOT NULL,
  `qty` bigint(20) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `status_order` varchar(255) NOT NULL,
  `metode_pembayaran` varchar(255) NOT NULL,
  `sales` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `segmentasis`
--

CREATE TABLE `segmentasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `segment_code` varchar(255) NOT NULL,
  `segment_name` varchar(255) NOT NULL,
  `segmentation_criteria` text NOT NULL,
  `customer_count` bigint(20) NOT NULL DEFAULT 0,
  `campaign_goal` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `serahterima_book`
--

CREATE TABLE `serahterima_book` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_rental` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `file_masuk` varchar(255) DEFAULT NULL,
  `file_keluar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `serahterima_kontrak`
--

CREATE TABLE `serahterima_kontrak` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idkontrak` bigint(20) UNSIGNED DEFAULT NULL,
  `id_rental` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `file_masuk` varchar(255) DEFAULT NULL,
  `file_keluar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sertifikasi_perizinans`
--

CREATE TABLE `sertifikasi_perizinans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `instansi` varchar(255) NOT NULL,
  `berlaku_hingga` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `server_clouds`
--

CREATE TABLE `server_clouds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_server` varchar(255) NOT NULL,
  `jenis_server` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `os` varchar(255) NOT NULL,
  `provider_cloud` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `backup_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service`
--

CREATE TABLE `service` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_service` varchar(255) NOT NULL,
  `biaya_default` bigint(20) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_asuransi`
--

CREATE TABLE `service_asuransi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `nama_asuransi` varchar(255) DEFAULT NULL,
  `jenis_asuransi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_service` date NOT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `kilometer` decimal(12,2) NOT NULL DEFAULT 0.00,
  `biaya` decimal(15,2) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `bukti` text DEFAULT NULL,
  `attachment` text DEFAULT NULL,
  `status` enum('bermasalah','selesai','tidak_aktif') NOT NULL DEFAULT 'bermasalah',
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `purchase_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `persetujuan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_asuransi_kejadians`
--

CREATE TABLE `service_asuransi_kejadians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_asuransi_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date DEFAULT NULL COMMENT 'Tanggal service (copied from parent service_asuransi)',
  `periode_mulai` date DEFAULT NULL COMMENT 'Awal periode asuransi',
  `periode_selesai` date DEFAULT NULL COMMENT 'Akhir periode asuransi',
  `nama_kejadian` varchar(255) NOT NULL,
  `biaya` int(11) NOT NULL DEFAULT 0,
  `lampiran` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran`)),
  `bukti_bayar` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bukti_bayar`)),
  `status` varchar(30) NOT NULL DEFAULT 'diajukan' COMMENT 'diajukan | disetujui | ditolak',
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Timestamp saat kejadian di-approve (NULL jika belum/ditolak)',
  `catatan_penolakan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_categories`
--

CREATE TABLE `service_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jumlah_stok` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Jumlah stok fisik part untuk kategori ini',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_categories`
--

INSERT INTO `service_categories` (`id`, `nama`, `jumlah_stok`, `created_at`, `updated_at`) VALUES
(1, 'Mesin', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03'),
(2, 'Kaki-kaki', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03'),
(3, 'Elektrikal', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03'),
(4, 'Ban', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03'),
(5, 'Transmisi', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03'),
(6, 'AC', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03'),
(7, 'Bodi', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03'),
(8, 'Lainnya', 0, '2026-12-05 06:10:03', '2026-12-05 06:10:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_category_limits`
--

CREATE TABLE `service_category_limits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `limit_nilai` int(11) NOT NULL DEFAULT 1,
  `limit_satuan` enum('hari','minggu','bulan','tahun') NOT NULL DEFAULT 'tahun',
  `limit_km` bigint(20) DEFAULT NULL COMMENT 'Batas KM per penggantian part dalam kategori ini (opsional)',
  `limit_km_interval` bigint(20) DEFAULT NULL COMMENT 'Interval KM tetap per penggantian part. limit_km akan diupdate = limit_km + limit_km_interval setiap kali pembayaran diapprove.',
  `jumlah` smallint(5) UNSIGNED DEFAULT NULL COMMENT 'Batas jumlah part aktif per kategori per kendaraan. null = tidak dibatasi.',
  `reset_at` timestamp NULL DEFAULT NULL,
  `limit_price` bigint(20) DEFAULT NULL COMMENT 'Batas harga maksimal biaya part (Rp)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_detail`
--

CREATE TABLE `service_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `service_history_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_service` date NOT NULL,
  `kilometer` bigint(20) NOT NULL DEFAULT 0,
  `status` enum('Layak','Tidak Layak') NOT NULL DEFAULT 'Layak',
  `biaya` bigint(20) NOT NULL DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `bukti` text DEFAULT NULL,
  `attachment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_history`
--

CREATE TABLE `service_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `keluhan` text DEFAULT NULL,
  `kilometer` bigint(20) NOT NULL DEFAULT 0,
  `total_biaya` bigint(20) NOT NULL DEFAULT 0,
  `status` enum('aktif','terpasang','selesai','limit','tidak_aktif') NOT NULL DEFAULT 'tidak_aktif',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `maks_bulanan` bigint(20) NOT NULL DEFAULT 0,
  `biaya_tahunan` bigint(20) NOT NULL DEFAULT 0,
  `status_pengeluaran` enum('stabil','overservice') NOT NULL DEFAULT 'stabil',
  `status_approval` enum('pending','approved','rejected') DEFAULT NULL,
  `persetujuan` enum('Pending','Diajukan ke Pembayaran','Disetujui','Ditolak','Ditolak Pembayaran') DEFAULT NULL,
  `is_request` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'true = dibuat via Request Part (butuh approval), false = tambah service langsung',
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'FK ke pembayarans.id — diisi saat approve PO (draft tidak_aktif)',
  `approval_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approval_at` timestamp NULL DEFAULT NULL,
  `tanggal_service` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sisa_limit` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_incidents`
--

CREATE TABLE `service_incidents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `keluhan` text DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `kilometer` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `total_biaya` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('proses','selesai','tidak_aktif','aktif') NOT NULL DEFAULT 'proses',
  `tanggal_service` date NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_approval` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  `approval_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approval_at` timestamp NULL DEFAULT NULL,
  `pembayaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `purchase_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `persetujuan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_incident_parts`
--

CREATE TABLE `service_incident_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_incident_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_part` varchar(255) NOT NULL,
  `part_number` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `posisi` varchar(255) DEFAULT NULL,
  `tgl_pasang` date NOT NULL,
  `kilometer_pasang` int(10) UNSIGNED DEFAULT NULL,
  `kondisi` enum('Baik','Rusak','Perlu Ganti') NOT NULL DEFAULT 'Baik',
  `status` varchar(255) NOT NULL DEFAULT 'Proses',
  `interval_nilai` smallint(5) UNSIGNED NOT NULL DEFAULT 12,
  `interval_satuan` enum('hari','minggu','bulan','tahun') NOT NULL DEFAULT 'bulan',
  `tanggal_limit` date DEFAULT NULL,
  `biaya` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `bukti` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bukti`)),
  `bukti_bayar` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bukti_bayar`)),
  `keterangan_limit` text DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `persetujuan` enum('Pending','Disetujui','Ditolak','Diajukan ke Pembayaran','Ditolak Pembayaran') NOT NULL DEFAULT 'Pending',
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Timestamp saat part di-approve di pembayaran (NULL jika belum/ditolak)',
  `nama_rekening` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `replaced_at` timestamp NULL DEFAULT NULL,
  `replaced_by_part_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_parts`
--

CREATE TABLE `service_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_history_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_part` varchar(255) NOT NULL,
  `part_number` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `posisi` varchar(255) DEFAULT NULL,
  `tgl_pasang` date NOT NULL,
  `kilometer_pasang` bigint(20) NOT NULL DEFAULT 0,
  `kondisi` enum('Baik','Rusak','Perlu Ganti') NOT NULL DEFAULT 'Baik',
  `status` enum('Terpasang','Limit','Diganti','aktif','tidak_aktif') NOT NULL DEFAULT 'tidak_aktif',
  `interval_nilai` int(11) NOT NULL DEFAULT 1,
  `interval_satuan` enum('hari','minggu','bulan','tahun') NOT NULL DEFAULT 'bulan',
  `tanggal_limit` date DEFAULT NULL,
  `biaya` bigint(20) NOT NULL DEFAULT 0,
  `status_pengeluaran` enum('stabil','overservice') NOT NULL DEFAULT 'stabil' COMMENT 'stabil = biaya dalam batas limit kategori; overservice = biaya melebihi limit_price kategori kendaraan',
  `is_request` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'true = part ini dari Request Part, butuh approval per part',
  `status_approval` enum('pending','approved','rejected') DEFAULT NULL COMMENT 'null = bukan request, pending/approved/rejected = status approval per part',
  `persetujuan` enum('Pending','Diajukan ke Pembayaran','Disetujui','Ditolak','Ditolak Pembayaran') DEFAULT NULL,
  `tanggal_approval` datetime DEFAULT NULL COMMENT 'Timestamp saat part di-approve di pembayaran (NULL jika belum/ditolak)',
  `approval_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approval_at` timestamp NULL DEFAULT NULL,
  `replaced_at` timestamp NULL DEFAULT NULL,
  `replaced_by_part_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bukti` text DEFAULT NULL,
  `bukti_pembayaran` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'File bukti bayar per-part dari approval pembayaran' CHECK (json_valid(`bukti_pembayaran`)),
  `keterangan_limit` text DEFAULT NULL,
  `nama_rekening` varchar(150) DEFAULT NULL,
  `nama_bank` varchar(100) DEFAULT NULL,
  `no_rekening` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `no_telepon_2` varchar(255) DEFAULT NULL,
  `fax` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `nomor_rekening` varchar(255) DEFAULT NULL,
  `atas_nama_rekening` varchar(255) DEFAULT NULL,
  `kode_pos` varchar(255) DEFAULT NULL,
  `batas_reminder` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `satuan_reminder` enum('hari','minggu','bulan','tahun') NOT NULL DEFAULT 'hari',
  `ppn_default` decimal(5,2) DEFAULT 0.00,
  `pph_default` decimal(5,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `nama_perusahaan`, `alamat`, `telepon`, `no_telepon_2`, `fax`, `email`, `website`, `logo`, `nama_bank`, `nomor_rekening`, `atas_nama_rekening`, `kode_pos`, `batas_reminder`, `satuan_reminder`, `ppn_default`, `pph_default`, `created_at`, `updated_at`) VALUES
(1, 'PT Rental Kendaraan Indonesia', 'Jl. Sudirman No. 123, Jakarta Pusat', '021-12345678', NULL, NULL, 'info@rentalkendaraan.co.id', 'https://rentalkendaraan.co.id', NULL, 'Bank BCA', '1234567890', 'PT Rental Kendaraan Indonesia', '10110', 1, 'bulan', 0.00, 0.00, '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `shift_lemburs`
--

CREATE TABLE `shift_lemburs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `shift` varchar(255) NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `jam_lembur` varchar(255) DEFAULT NULL,
  `total_jam` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `signature_dokumens`
--

CREATE TABLE `signature_dokumens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `document_id` varchar(255) NOT NULL,
  `jenis_dokumen` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `pihak_terlibat` varchar(255) NOT NULL,
  `status_ttd` varchar(255) NOT NULL,
  `platform_digisign` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `skill_matrices`
--

CREATE TABLE `skill_matrices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `skill` varchar(255) NOT NULL,
  `level` bigint(20) UNSIGNED NOT NULL,
  `sertifikasi` enum('Y','T') NOT NULL,
  `evaluator` varchar(255) NOT NULL,
  `tanggal_evaluasi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `software_licenses`
--

CREATE TABLE `software_licenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_software` varchar(255) NOT NULL,
  `jenis_lisensi` varchar(255) NOT NULL,
  `jumlah_lisensi` bigint(20) NOT NULL,
  `provider` varchar(255) NOT NULL,
  `masa_berlaku` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `tanggal_perpanjangan` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sopirs`
--

CREATE TABLE `sopirs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `kk` varchar(20) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telepon` varchar(50) DEFAULT NULL,
  `sim` varchar(50) DEFAULT NULL,
  `jenis_sim` varchar(10) DEFAULT NULL,
  `masa_berlaku_sim` date DEFAULT NULL,
  `tanggal_bergabung` date DEFAULT NULL,
  `tarif` decimal(15,2) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `no_rekening` varchar(255) DEFAULT NULL,
  `status_aktif` enum('aktif','free','nonaktif') DEFAULT 'free',
  `status_kerja` enum('on-call','freelance','probation','permanent','contract') NOT NULL DEFAULT 'on-call',
  `status_bayar` enum('lunas','belum') NOT NULL DEFAULT 'lunas',
  `file_attachments` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sopirs`
--

INSERT INTO `sopirs` (`id`, `nama`, `nik`, `kk`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `email`, `alamat`, `no_telepon`, `sim`, `jenis_sim`, `masa_berlaku_sim`, `tanggal_bergabung`, `tarif`, `nama_bank`, `no_rekening`, `status_aktif`, `status_kerja`, `status_bayar`, `file_attachments`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Merdeka No. 15, Jakarta Selatan', '081234567890', NULL, NULL, NULL, NULL, NULL, 'BCA', '1234567890', 'aktif', 'permanent', 'belum', '[]', '2026-12-05 06:10:53', '2026-12-07 03:24:37'),
(2, 'Ahmad Wijaya', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Sudirman No. 88, Jakarta Pusat', '081298765432', NULL, NULL, NULL, NULL, NULL, 'Mandiri', '9876543210', 'aktif', 'permanent', 'lunas', '[]', '2026-12-05 06:10:53', '2026-12-07 04:15:35'),
(3, 'Dwi Kurniawan', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Gatot Subroto No. 25, Jakarta Barat', '082134567891', NULL, NULL, NULL, NULL, NULL, 'BNI', '5678901234', 'aktif', 'on-call', 'belum', '[]', '2026-12-05 06:10:53', '2026-12-05 06:10:53'),
(4, 'Eko Prasetyo', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. Thamrin No. 101, Jakarta Utara', '085678901234', NULL, NULL, NULL, NULL, NULL, 'BRI', '3456789012', 'aktif', 'freelance', 'lunas', '[]', '2026-12-05 06:10:53', '2026-12-07 04:14:52'),
(5, 'Fajar Ramadhan', NULL, NULL, NULL, NULL, NULL, NULL, 'Jl. HR Rasuna Said No. 77, Jakarta Timur', '087890123456', NULL, NULL, NULL, NULL, NULL, 'CIMB Niaga', '7890123456', 'aktif', 'contract', 'belum', '[]', '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sopir_keluargas`
--

CREATE TABLE `sopir_keluargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sopir_id` bigint(20) UNSIGNED NOT NULL,
  `nama_keluarga` varchar(255) NOT NULL,
  `hubungan_keluarga` varchar(255) NOT NULL,
  `jk_keluarga` enum('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `no_hp` varchar(50) DEFAULT NULL,
  `alamat_keluarga` text DEFAULT NULL,
  `file_attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`file_attachments`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sosmedps`
--

CREATE TABLE `sosmedps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_kampanye` varchar(255) NOT NULL,
  `channel` varchar(255) NOT NULL,
  `utm_source` varchar(255) NOT NULL,
  `utm_campaign` varchar(255) NOT NULL,
  `klik` bigint(20) NOT NULL DEFAULT 0,
  `konversi` bigint(20) NOT NULL DEFAULT 0,
  `total_biaya` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_penjualan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `roi` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stnk`
--

CREATE TABLE `stnk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `nopol` varchar(255) NOT NULL,
  `merk` varchar(255) NOT NULL,
  `nama_pemilik` varchar(255) NOT NULL,
  `jenis_model` varchar(255) NOT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL DEFAULT 0.00,
  `bukti` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stnk_histories`
--

CREATE TABLE `stnk_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stnk_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `nopol` varchar(255) NOT NULL,
  `merk` varchar(255) DEFAULT NULL,
  `nama_pemilik` varchar(255) DEFAULT NULL,
  `jenis_model` varchar(255) DEFAULT NULL,
  `masa_berlaku` date NOT NULL,
  `biaya` decimal(15,2) NOT NULL DEFAULT 0.00,
  `bukti` varchar(255) DEFAULT NULL,
  `diperpanjang_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur_organisasis`
--

CREATE TABLE `struktur_organisasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_jabatan` varchar(255) NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `nip_id` varchar(255) NOT NULL,
  `departemen` varchar(255) NOT NULL,
  `atasan_langsung` varchar(255) DEFAULT NULL,
  `lokasi` varchar(255) NOT NULL,
  `status_jabatan` enum('Tetap','Kontrak') NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `no_telp` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `nama_marketing` varchar(255) DEFAULT NULL,
  `kontak_marketing` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `system_backups`
--

CREATE TABLE `system_backups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sistem` varchar(255) NOT NULL,
  `metode_backup` varchar(255) NOT NULL,
  `frekuensi` varchar(255) NOT NULL,
  `lokasi_backup` varchar(255) NOT NULL,
  `status_backup` varchar(255) NOT NULL,
  `uji_restore_terakhir` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `target_penjualans`
--

CREATE TABLE `target_penjualans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_sales` varchar(255) NOT NULL,
  `bulan` varchar(255) NOT NULL,
  `target_penjualan` decimal(15,2) NOT NULL,
  `pencapaian` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `trackingutms`
--

CREATE TABLE `trackingutms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_tracking` varchar(255) NOT NULL,
  `url_tujuan` varchar(255) NOT NULL,
  `utm_source` varchar(255) NOT NULL,
  `utm_medium` varchar(255) NOT NULL,
  `utm_campaign` varchar(255) NOT NULL,
  `utm_term` varchar(255) DEFAULT NULL,
  `utm_content` varchar(255) DEFAULT NULL,
  `total_klik` bigint(20) NOT NULL DEFAULT 0,
  `total_konversi` bigint(20) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_telp` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `role` enum('superadmin','keuangan','produksi','hrd','purchase','sales','marketing','it') DEFAULT NULL,
  `departemen` varchar(255) DEFAULT NULL,
  `status` enum('regis','aktif','blokir') DEFAULT 'regis',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `no_telp`, `foto`, `role`, `departemen`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'testuser', 'test@example.com', '$2y$12$JMA9o/hoQmP4SWXjA3RgguJREqmL25jTDdYFXQUjIgz/g5GPFh7N2', '08123456789', NULL, 'superadmin', NULL, 'aktif', NULL, '2026-12-05 06:10:53', '2026-12-05 06:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_accesses`
--

CREATE TABLE `user_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pengguna` varchar(255) NOT NULL,
  `divisi` varchar(255) NOT NULL,
  `role_akses` varchar(255) NOT NULL,
  `sistem` varchar(255) NOT NULL,
  `status_akses` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `vendoreos`
--

CREATE TABLE `vendoreos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_vendor` varchar(255) DEFAULT NULL,
  `nama_vendor` varchar(255) DEFAULT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `pic_vendor` varchar(255) DEFAULT NULL,
  `no_telp` varchar(255) DEFAULT NULL,
  `produk_jasa` varchar(255) DEFAULT NULL,
  `rating` bigint(20) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `tanggal_terakhir_order` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `vendor_performances`
--

CREATE TABLE `vendor_performances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `total_order` bigint(20) NOT NULL DEFAULT 0,
  `ketepatan_waktu` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'persen',
  `kualitas_barang` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'skala 1-100',
  `komplain` bigint(20) NOT NULL DEFAULT 0,
  `penilaian_akhir` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'skala 1-100',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `vendor_pricelists`
--

CREATE TABLE `vendor_pricelists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `harga_per_unit` bigint(20) NOT NULL,
  `satuan` varchar(255) NOT NULL,
  `diskon` decimal(5,2) NOT NULL DEFAULT 0.00,
  `minimal_order` bigint(20) NOT NULL DEFAULT 1,
  `lead_time` bigint(20) NOT NULL DEFAULT 0 COMMENT 'dalam hari',
  `tanggal_berlaku` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `virtual_accounts`
--

CREATE TABLE `virtual_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `va_number` varchar(255) NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_id` varchar(255) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `bank` varchar(255) DEFAULT NULL,
  `expected_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('Pending','paid') NOT NULL DEFAULT 'Pending',
  `expired_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `ads_integrations`
--
ALTER TABLE `ads_integrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ads_integrations_id_iklan_unique` (`id_iklan`);

--
-- Indeks untuk tabel `afiliasis`
--
ALTER TABLE `afiliasis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `afiliasis_id_program_unique` (`id_program`),
  ADD UNIQUE KEY `afiliasis_kode_referral_unique` (`kode_referral`);

--
-- Indeks untuk tabel `aging_aps`
--
ALTER TABLE `aging_aps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aging_aps_hutang_vendor_id_foreign` (`hutang_vendor_id`);

--
-- Indeks untuk tabel `aging_ars`
--
ALTER TABLE `aging_ars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aging_ars_member_id_foreign` (`member_id`),
  ADD KEY `aging_ars_invoice_id_foreign` (`invoice_id`);

--
-- Indeks untuk tabel `anggaran_proyek`
--
ALTER TABLE `anggaran_proyek`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `approval_workflows`
--
ALTER TABLE `approval_workflows`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `asset_dihapuskans`
--
ALTER TABLE `asset_dihapuskans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `asuransi`
--
ALTER TABLE `asuransi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asuransi_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `asuransi_history`
--
ALTER TABLE `asuransi_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asuransi_history_asuransi_kendaraan_id_foreign` (`asuransi_kendaraan_id`),
  ADD KEY `asuransi_history_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `asuransi_history_asuransi_id_foreign` (`asuransi_id`),
  ADD KEY `asuransi_history_jenis_asuransi_id_foreign` (`jenis_asuransi_id`);

--
-- Indeks untuk tabel `asuransi_kendaraan`
--
ALTER TABLE `asuransi_kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asuransi_kendaraan_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `asuransi_kendaraan_asuransi_id_foreign` (`asuransi_id`),
  ADD KEY `asuransi_kendaraan_jenis_asuransi_id_foreign` (`jenis_asuransi_id`);

--
-- Indeks untuk tabel `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attachments_relation_type_relation_id_index` (`relation_type`,`relation_id`);

--
-- Indeks untuk tabel `audit_assets`
--
ALTER TABLE `audit_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `batas_zonas`
--
ALTER TABLE `batas_zonas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batas_zonas_rental_id_foreign` (`rental_id`);

--
-- Indeks untuk tabel `biaya_operasional_kendaraans`
--
ALTER TABLE `biaya_operasional_kendaraans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `biaya_tambahans`
--
ALTER TABLE `biaya_tambahans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biaya_tambahans_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_rental_id_no_rental_index` (`rental_id`,`no_rental`),
  ADD KEY `bookings_status_pembayaran_index` (`status_pembayaran`),
  ADD KEY `bookings_status_dokumen_index` (`status_dokumen`),
  ADD KEY `bookings_no_rental_index` (`no_rental`),
  ADD KEY `bookings_id_penawaran_foreign` (`id_penawaran`);

--
-- Indeks untuk tabel `bukubesars`
--
ALTER TABLE `bukubesars`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `bupot`
--
ALTER TABLE `bupot`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bupot_nomor_bukti_index` (`nomor_bukti`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `ceklist_kondisi`
--
ALTER TABLE `ceklist_kondisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ceklist_kondisi_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `crm_prospeks`
--
ALTER TABLE `crm_prospeks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `crm_prospeks_kode_prospek_unique` (`kode_prospek`);

--
-- Indeks untuk tabel `cuti_izins`
--
ALTER TABLE `cuti_izins`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cybersecurities`
--
ALTER TABLE `cybersecurities`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `daftar_notaris`
--
ALTER TABLE `daftar_notaris`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `data_kontraks`
--
ALTER TABLE `data_kontraks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `data_kontraks_no_kontrak_unique` (`no_kontrak`),
  ADD UNIQUE KEY `data_kontraks_serial_number_unique` (`serial_number`),
  ADD KEY `data_kontraks_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `data_leasings`
--
ALTER TABLE `data_leasings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `data_leasings_data_kontrak_id_foreign` (`data_kontrak_id`);

--
-- Indeks untuk tabel `denda_rentals`
--
ALTER TABLE `denda_rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `denda_rentals_rental_id_foreign` (`rental_id`);

--
-- Indeks untuk tabel `departemens`
--
ALTER TABLE `departemens`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `deposit_customers`
--
ALTER TABLE `deposit_customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `deposit_customers_rental_id_foreign` (`rental_id`);

--
-- Indeks untuk tabel `devops`
--
ALTER TABLE `devops`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dokumentasi_assets`
--
ALTER TABLE `dokumentasi_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dokumen_proyeks`
--
ALTER TABLE `dokumen_proyeks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dropshippings`
--
ALTER TABLE `dropshippings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `efakturs`
--
ALTER TABLE `efakturs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `efakturs_nomor_faktur_index` (`nomor_faktur`);

--
-- Indeks untuk tabel `email_domains`
--
ALTER TABLE `email_domains`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `gps`
--
ALTER TABLE `gps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gps_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `gps_kendaraan`
--
ALTER TABLE `gps_kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gps_kendaraan_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `gps_kendaraan_gps_id_foreign` (`gps_id`);

--
-- Indeks untuk tabel `gps_kendaraan_histories`
--
ALTER TABLE `gps_kendaraan_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gps_kendaraan_histories_gps_kendaraan_id_foreign` (`gps_kendaraan_id`),
  ADD KEY `gps_kendaraan_histories_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `gps_kendaraan_histories_gps_id_foreign` (`gps_id`);

--
-- Indeks untuk tabel `hak_hukums`
--
ALTER TABLE `hak_hukums`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `helpdesk_supports`
--
ALTER TABLE `helpdesk_supports`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hrd_files`
--
ALTER TABLE `hrd_files`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hutang_vendors`
--
ALTER TABLE `hutang_vendors`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `induk_assets`
--
ALTER TABLE `induk_assets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `induk_assets_kode_aset_unique` (`kode_aset`);

--
-- Indeks untuk tabel `induk_proyeks`
--
ALTER TABLE `induk_proyeks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `induk_proyeks_kode_unique` (`kode`);

--
-- Indeks untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoices_penawaran_id_foreign` (`penawaran_id`),
  ADD KEY `invoices_kontrak_id_foreign` (`kontrak_id`),
  ADD KEY `invoices_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `invoices_no_rental_index` (`no_rental`);

--
-- Indeks untuk tabel `invoice_kendaraans`
--
ALTER TABLE `invoice_kendaraans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_kendaraans_invoice_id_kendaraan_id_unique` (`invoice_id`,`kendaraan_id`),
  ADD KEY `invoice_kendaraans_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `invoice_kontraks`
--
ALTER TABLE `invoice_kontraks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_kontraks_invoice_id_kontrak_id_unique` (`invoice_id`,`kontrak_id`),
  ADD KEY `invoice_kontraks_kontrak_id_foreign` (`kontrak_id`);

--
-- Indeks untuk tabel `invoice_payments`
--
ALTER TABLE `invoice_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_payments_invoice_id_foreign` (`invoice_id`);

--
-- Indeks untuk tabel `invoice_penawarans`
--
ALTER TABLE `invoice_penawarans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_penawarans_invoice_id_penawaran_id_unique` (`invoice_id`,`penawaran_id`),
  ADD KEY `invoice_penawarans_penawaran_id_foreign` (`penawaran_id`);

--
-- Indeks untuk tabel `invoice_periodes`
--
ALTER TABLE `invoice_periodes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_periodes_invoice_id_foreign` (`invoice_id`);

--
-- Indeks untuk tabel `invoice_remaks`
--
ALTER TABLE `invoice_remaks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_remaks_invoice_id_foreign` (`invoice_id`),
  ADD KEY `invoice_remaks_periode_id_foreign` (`periode_id`);

--
-- Indeks untuk tabel `inv_kontraks`
--
ALTER TABLE `inv_kontraks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inv_kontraks_penawaran_id_foreign` (`penawaran_id`),
  ADD KEY `inv_kontraks_no_rental_index` (`no_rental`);

--
-- Indeks untuk tabel `inv_penawarans`
--
ALTER TABLE `inv_penawarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inv_penawarans_no_rental_index` (`no_rental`);

--
-- Indeks untuk tabel `inv_penawaran_items`
--
ALTER TABLE `inv_penawaran_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inv_penawaran_items_penawaran_id_foreign` (`penawaran_id`),
  ADD KEY `inv_penawaran_items_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `inv_penawaran_items_rental_id_foreign` (`rental_id`);

--
-- Indeks untuk tabel `inv_summaries`
--
ALTER TABLE `inv_summaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inv_summaries_penawaran_id_foreign` (`penawaran_id`),
  ADD KEY `inv_summaries_kontrak_id_foreign` (`kontrak_id`),
  ADD KEY `inv_summaries_invoice_id_foreign` (`invoice_id`);

--
-- Indeks untuk tabel `itasset_management`
--
ALTER TABLE `itasset_management`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jenis`
--
ALTER TABLE `jenis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jenis_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `jenis_asuransi`
--
ALTER TABLE `jenis_asuransi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kampanyes`
--
ALTER TABLE `kampanyes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kampanyes_id_kampanye_unique` (`id_kampanye`);

--
-- Indeks untuk tabel `kehilangans`
--
ALTER TABLE `kehilangans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kehilangans_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `kehilangans_pelanggan_id_foreign` (`pelanggan_id`);

--
-- Indeks untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kendaraan_user_id_foreign` (`user_id`),
  ADD KEY `kendaraan_jenis_id_foreign` (`jenis_id`),
  ADD KEY `kendaraan_member_id_foreign` (`member_id`);

--
-- Indeks untuk tabel `keuangans`
--
ALTER TABLE `keuangans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `keuangans_user_id_foreign` (`user_id`),
  ADD KEY `keuangans_source_type_source_id_index` (`source_type`,`source_id`);

--
-- Indeks untuk tabel `kir`
--
ALTER TABLE `kir`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kir_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `kir_history`
--
ALTER TABLE `kir_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kir_history_kir_id_foreign` (`kir_id`),
  ADD KEY `kir_history_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `komisi_sales`
--
ALTER TABLE `komisi_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kontrak_aktifs`
--
ALTER TABLE `kontrak_aktifs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kpi_appraisals`
--
ALTER TABLE `kpi_appraisals`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `laporan_bookings`
--
ALTER TABLE `laporan_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_bookings_rental_id_foreign` (`rental_id`),
  ADD KEY `laporan_bookings_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `laporan_kehilangans`
--
ALTER TABLE `laporan_kehilangans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_kehilangans_kehilangan_id_foreign` (`kehilangan_id`);

--
-- Indeks untuk tabel `laporan_keuangan`
--
ALTER TABLE `laporan_keuangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `leasing_payments`
--
ALTER TABLE `leasing_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leasing_payments_data_leasing_id_bulan_cicilan_unique` (`data_leasing_id`,`bulan_cicilan`);

--
-- Indeks untuk tabel `legal_documents`
--
ALTER TABLE `legal_documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `legal_documents_kode_unique` (`kode`);

--
-- Indeks untuk tabel `litigasis`
--
ALTER TABLE `litigasis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `loyalties`
--
ALTER TABLE `loyalties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loyalties_id_program_unique` (`id_program`);

--
-- Indeks untuk tabel `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `member_kendaraan`
--
ALTER TABLE `member_kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_kendaraan_member_id_foreign` (`member_id`),
  ADD KEY `member_kendaraan_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `network_monitorings`
--
ALTER TABLE `network_monitorings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `otomatisasis`
--
ALTER TABLE `otomatisasis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `otomatisasis_workflow_id_unique` (`workflow_id`);

--
-- Indeks untuk tabel `pajak_histories`
--
ALTER TABLE `pajak_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pajak_histories_pajak_kendaraan_id_foreign` (`pajak_kendaraan_id`),
  ADD KEY `pajak_histories_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `pajak_kendaraans`
--
ALTER TABLE `pajak_kendaraans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pajak_kendaraans_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayarans_supplier_id_foreign` (`supplier_id`),
  ADD KEY `pembayarans_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `idx_pembayarans_source_type` (`source_type`),
  ADD KEY `idx_pembayarans_target_id` (`target_id`),
  ADD KEY `idx_pembayarans_status_source` (`status`,`source_type`);

--
-- Indeks untuk tabel `pembayaran_approvals`
--
ALTER TABLE `pembayaran_approvals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_approvals_pembayaran` (`pembayaran_id`),
  ADD KEY `idx_approvals_user` (`user_id`),
  ADD KEY `idx_approvals_action` (`action`),
  ADD KEY `idx_approvals_created` (`created_at`);

--
-- Indeks untuk tabel `pembayaran_items`
--
ALTER TABLE `pembayaran_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayaran_items_pembayaran_id_foreign` (`pembayaran_id`);

--
-- Indeks untuk tabel `pembayaran_service_parts`
--
ALTER TABLE `pembayaran_service_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayaran_service_parts_pembayaran_id_foreign` (`pembayaran_id`),
  ADD KEY `pembayaran_service_parts_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `pembayaran_service_parts_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `pembayaran_sopirs`
--
ALTER TABLE `pembayaran_sopirs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayaran_sopirs_sopir_id_foreign` (`sopir_id`),
  ADD KEY `pembayaran_sopirs_rental_id_foreign` (`rental_id`);

--
-- Indeks untuk tabel `pembelian_proyeks`
--
ALTER TABLE `pembelian_proyeks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembelian_proyeks_pr_no_unique` (`pr_no`);

--
-- Indeks untuk tabel `pemeliharaan_assets`
--
ALTER TABLE `pemeliharaan_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `penanggung_jawabs`
--
ALTER TABLE `penanggung_jawabs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `penawarans`
--
ALTER TABLE `penawarans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penawarans_no_quotation_unique` (`no_quotation`);

--
-- Indeks untuk tabel `penyusutan_assets`
--
ALTER TABLE `penyusutan_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pergerakan_assets`
--
ALTER TABLE `pergerakan_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `perolehan_assets`
--
ALTER TABLE `perolehan_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `policy_compliances`
--
ALTER TABLE `policy_compliances`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `presensis`
--
ALTER TABLE `presensis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pricelist_diskons`
--
ALTER TABLE `pricelist_diskons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pricelist_diskons_id_harga_unique` (`id_harga`);

--
-- Indeks untuk tabel `procurementos`
--
ALTER TABLE `procurementos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `procurementos_workflow_id_unique` (`workflow_id`);

--
-- Indeks untuk tabel `project_costs`
--
ALTER TABLE `project_costs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_management`
--
ALTER TABLE `project_management`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_plannings`
--
ALTER TABLE `project_plannings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_risks`
--
ALTER TABLE `project_risks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_timelines`
--
ALTER TABLE `project_timelines`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_orders_disetujui_oleh_foreign` (`disetujui_oleh`),
  ADD KEY `purchase_orders_pembayaran_id_foreign` (`pembayaran_id`);

--
-- Indeks untuk tabel `rekonsiliasi_bank`
--
ALTER TABLE `rekonsiliasi_bank`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reminder_service`
--
ALTER TABLE `reminder_service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reminder_service_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `reminder_service_service_part_id_foreign` (`service_part_id`);

--
-- Indeks untuk tabel `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rentals_user_id_foreign` (`user_id`),
  ADD KEY `rentals_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `rentals_member_id_foreign` (`member_id`),
  ADD KEY `rentals_no_rental_index` (`no_rental`),
  ADD KEY `rentals_sopir_id_foreign` (`sopir_id`);

--
-- Indeks untuk tabel `rental_biaya_tambahan`
--
ALTER TABLE `rental_biaya_tambahan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rental_biaya_tambahan_rental_id_foreign` (`rental_id`),
  ADD KEY `rental_biaya_tambahan_biaya_tambahan_id_foreign` (`biaya_tambahan_id`);

--
-- Indeks untuk tabel `requestfor_quotations`
--
ALTER TABLE `requestfor_quotations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `requestfor_quotations_id_rfq_unique` (`id_rfq`);

--
-- Indeks untuk tabel `resign_offboardings`
--
ALTER TABLE `resign_offboardings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `retur_penjualans`
--
ALTER TABLE `retur_penjualans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `retur_penjualans_no_retur_unique` (`no_retur`);

--
-- Indeks untuk tabel `review_legals`
--
ALTER TABLE `review_legals`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_orders_order_no_unique` (`order_no`);

--
-- Indeks untuk tabel `segmentasis`
--
ALTER TABLE `segmentasis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `segmentasis_segment_code_unique` (`segment_code`);

--
-- Indeks untuk tabel `serahterima_book`
--
ALTER TABLE `serahterima_book`
  ADD PRIMARY KEY (`id`),
  ADD KEY `serahterima_book_id_rental_foreign` (`id_rental`);

--
-- Indeks untuk tabel `serahterima_kontrak`
--
ALTER TABLE `serahterima_kontrak`
  ADD PRIMARY KEY (`id`),
  ADD KEY `serahterima_kontrak_id_rental_foreign` (`id_rental`),
  ADD KEY `serahterima_kontrak_idkontrak_foreign` (`idkontrak`);

--
-- Indeks untuk tabel `sertifikasi_perizinans`
--
ALTER TABLE `sertifikasi_perizinans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `server_clouds`
--
ALTER TABLE `server_clouds`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `service_asuransi`
--
ALTER TABLE `service_asuransi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_asuransi_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `service_asuransi_jenis_asuransi_id_foreign` (`jenis_asuransi_id`),
  ADD KEY `service_asuransi_pembayaran_id_foreign` (`pembayaran_id`);

--
-- Indeks untuk tabel `service_asuransi_kejadians`
--
ALTER TABLE `service_asuransi_kejadians`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_asuransi_kejadians_service_asuransi_id_foreign` (`service_asuransi_id`);

--
-- Indeks untuk tabel `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_categories_nama_unique` (`nama`);

--
-- Indeks untuk tabel `service_category_limits`
--
ALTER TABLE `service_category_limits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_kendaraan_category` (`kendaraan_id`,`category_id`),
  ADD KEY `service_category_limits_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `service_detail`
--
ALTER TABLE `service_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_detail_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `service_detail_service_history_id_foreign` (`service_history_id`);

--
-- Indeks untuk tabel `service_history`
--
ALTER TABLE `service_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sh_pembayaran_id_unique` (`pembayaran_id`),
  ADD KEY `service_history_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `service_history_approval_by_foreign` (`approval_by`);

--
-- Indeks untuk tabel `service_incidents`
--
ALTER TABLE `service_incidents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_incidents_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `service_incidents_approval_by_foreign` (`approval_by`),
  ADD KEY `service_incidents_pembayaran_id_foreign` (`pembayaran_id`);

--
-- Indeks untuk tabel `service_incident_parts`
--
ALTER TABLE `service_incident_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_incident_parts_service_incident_id_foreign` (`service_incident_id`),
  ADD KEY `service_incident_parts_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `service_incident_parts_category_id_foreign` (`category_id`),
  ADD KEY `service_incident_parts_supplier_id_foreign` (`supplier_id`);

--
-- Indeks untuk tabel `service_parts`
--
ALTER TABLE `service_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_parts_service_history_id_foreign` (`service_history_id`),
  ADD KEY `service_parts_kendaraan_id_foreign` (`kendaraan_id`),
  ADD KEY `service_parts_category_id_foreign` (`category_id`),
  ADD KEY `service_parts_replaced_by_part_id_foreign` (`replaced_by_part_id`),
  ADD KEY `service_parts_approval_by_foreign` (`approval_by`),
  ADD KEY `service_parts_supplier_id_foreign` (`supplier_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `shift_lemburs`
--
ALTER TABLE `shift_lemburs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `signature_dokumens`
--
ALTER TABLE `signature_dokumens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `signature_dokumens_document_id_unique` (`document_id`);

--
-- Indeks untuk tabel `skill_matrices`
--
ALTER TABLE `skill_matrices`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `software_licenses`
--
ALTER TABLE `software_licenses`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sopirs`
--
ALTER TABLE `sopirs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sopir_keluargas`
--
ALTER TABLE `sopir_keluargas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sopir_keluargas_sopir_id_foreign` (`sopir_id`);

--
-- Indeks untuk tabel `sosmedps`
--
ALTER TABLE `sosmedps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sosmedps_id_kampanye_unique` (`id_kampanye`);

--
-- Indeks untuk tabel `stnk`
--
ALTER TABLE `stnk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stnk_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `stnk_histories`
--
ALTER TABLE `stnk_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stnk_histories_stnk_id_foreign` (`stnk_id`),
  ADD KEY `stnk_histories_kendaraan_id_foreign` (`kendaraan_id`);

--
-- Indeks untuk tabel `struktur_organisasis`
--
ALTER TABLE `struktur_organisasis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `system_backups`
--
ALTER TABLE `system_backups`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `target_penjualans`
--
ALTER TABLE `target_penjualans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `trackingutms`
--
ALTER TABLE `trackingutms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trackingutms_kode_tracking_unique` (`kode_tracking`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `user_accesses`
--
ALTER TABLE `user_accesses`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `vendoreos`
--
ALTER TABLE `vendoreos`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `vendor_performances`
--
ALTER TABLE `vendor_performances`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `vendor_pricelists`
--
ALTER TABLE `vendor_pricelists`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `virtual_accounts`
--
ALTER TABLE `virtual_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `virtual_accounts_va_number_unique` (`va_number`),
  ADD KEY `virtual_accounts_member_id_foreign` (`member_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `ads_integrations`
--
ALTER TABLE `ads_integrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `afiliasis`
--
ALTER TABLE `afiliasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `aging_aps`
--
ALTER TABLE `aging_aps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `aging_ars`
--
ALTER TABLE `aging_ars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `anggaran_proyek`
--
ALTER TABLE `anggaran_proyek`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `approval_workflows`
--
ALTER TABLE `approval_workflows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `asset_dihapuskans`
--
ALTER TABLE `asset_dihapuskans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `asuransi`
--
ALTER TABLE `asuransi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `asuransi_history`
--
ALTER TABLE `asuransi_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `asuransi_kendaraan`
--
ALTER TABLE `asuransi_kendaraan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `audit_assets`
--
ALTER TABLE `audit_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `batas_zonas`
--
ALTER TABLE `batas_zonas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `biaya_operasional_kendaraans`
--
ALTER TABLE `biaya_operasional_kendaraans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `biaya_tambahans`
--
ALTER TABLE `biaya_tambahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `bukubesars`
--
ALTER TABLE `bukubesars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bupot`
--
ALTER TABLE `bupot`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ceklist_kondisi`
--
ALTER TABLE `ceklist_kondisi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `crm_prospeks`
--
ALTER TABLE `crm_prospeks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cuti_izins`
--
ALTER TABLE `cuti_izins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cybersecurities`
--
ALTER TABLE `cybersecurities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `daftar_notaris`
--
ALTER TABLE `daftar_notaris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `data_kontraks`
--
ALTER TABLE `data_kontraks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `data_leasings`
--
ALTER TABLE `data_leasings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `denda_rentals`
--
ALTER TABLE `denda_rentals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `departemens`
--
ALTER TABLE `departemens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `deposit_customers`
--
ALTER TABLE `deposit_customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `devops`
--
ALTER TABLE `devops`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `dokumentasi_assets`
--
ALTER TABLE `dokumentasi_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `dokumen_proyeks`
--
ALTER TABLE `dokumen_proyeks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `dropshippings`
--
ALTER TABLE `dropshippings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `efakturs`
--
ALTER TABLE `efakturs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `email_domains`
--
ALTER TABLE `email_domains`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `gps`
--
ALTER TABLE `gps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `gps_kendaraan`
--
ALTER TABLE `gps_kendaraan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `gps_kendaraan_histories`
--
ALTER TABLE `gps_kendaraan_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hak_hukums`
--
ALTER TABLE `hak_hukums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `helpdesk_supports`
--
ALTER TABLE `helpdesk_supports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hrd_files`
--
ALTER TABLE `hrd_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hutang_vendors`
--
ALTER TABLE `hutang_vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `induk_assets`
--
ALTER TABLE `induk_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `induk_proyeks`
--
ALTER TABLE `induk_proyeks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `invoice_kendaraans`
--
ALTER TABLE `invoice_kendaraans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoice_kontraks`
--
ALTER TABLE `invoice_kontraks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoice_payments`
--
ALTER TABLE `invoice_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoice_penawarans`
--
ALTER TABLE `invoice_penawarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoice_periodes`
--
ALTER TABLE `invoice_periodes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `invoice_remaks`
--
ALTER TABLE `invoice_remaks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `inv_kontraks`
--
ALTER TABLE `inv_kontraks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `inv_penawarans`
--
ALTER TABLE `inv_penawarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `inv_penawaran_items`
--
ALTER TABLE `inv_penawaran_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `inv_summaries`
--
ALTER TABLE `inv_summaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `itasset_management`
--
ALTER TABLE `itasset_management`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jenis`
--
ALTER TABLE `jenis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `jenis_asuransi`
--
ALTER TABLE `jenis_asuransi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kampanyes`
--
ALTER TABLE `kampanyes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kehilangans`
--
ALTER TABLE `kehilangans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT untuk tabel `keuangans`
--
ALTER TABLE `keuangans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `kir`
--
ALTER TABLE `kir`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `kir_history`
--
ALTER TABLE `kir_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `komisi_sales`
--
ALTER TABLE `komisi_sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kontrak_aktifs`
--
ALTER TABLE `kontrak_aktifs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kpi_appraisals`
--
ALTER TABLE `kpi_appraisals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `laporan_bookings`
--
ALTER TABLE `laporan_bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `laporan_kehilangans`
--
ALTER TABLE `laporan_kehilangans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `laporan_keuangan`
--
ALTER TABLE `laporan_keuangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `leasing_payments`
--
ALTER TABLE `leasing_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `legal_documents`
--
ALTER TABLE `legal_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `litigasis`
--
ALTER TABLE `litigasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `loyalties`
--
ALTER TABLE `loyalties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `member`
--
ALTER TABLE `member`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `member_kendaraan`
--
ALTER TABLE `member_kendaraan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=367;

--
-- AUTO_INCREMENT untuk tabel `network_monitorings`
--
ALTER TABLE `network_monitorings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `otomatisasis`
--
ALTER TABLE `otomatisasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pajak_histories`
--
ALTER TABLE `pajak_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pajak_kendaraans`
--
ALTER TABLE `pajak_kendaraans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran_approvals`
--
ALTER TABLE `pembayaran_approvals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran_items`
--
ALTER TABLE `pembayaran_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran_service_parts`
--
ALTER TABLE `pembayaran_service_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran_sopirs`
--
ALTER TABLE `pembayaran_sopirs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembelian_proyeks`
--
ALTER TABLE `pembelian_proyeks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pemeliharaan_assets`
--
ALTER TABLE `pemeliharaan_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penanggung_jawabs`
--
ALTER TABLE `penanggung_jawabs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penawarans`
--
ALTER TABLE `penawarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penyusutan_assets`
--
ALTER TABLE `penyusutan_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pergerakan_assets`
--
ALTER TABLE `pergerakan_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `perolehan_assets`
--
ALTER TABLE `perolehan_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `policy_compliances`
--
ALTER TABLE `policy_compliances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `presensis`
--
ALTER TABLE `presensis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pricelist_diskons`
--
ALTER TABLE `pricelist_diskons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `procurementos`
--
ALTER TABLE `procurementos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `project_costs`
--
ALTER TABLE `project_costs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `project_management`
--
ALTER TABLE `project_management`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `project_plannings`
--
ALTER TABLE `project_plannings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `project_risks`
--
ALTER TABLE `project_risks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `project_timelines`
--
ALTER TABLE `project_timelines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `rekonsiliasi_bank`
--
ALTER TABLE `rekonsiliasi_bank`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reminder_service`
--
ALTER TABLE `reminder_service`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `rental_biaya_tambahan`
--
ALTER TABLE `rental_biaya_tambahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `requestfor_quotations`
--
ALTER TABLE `requestfor_quotations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `resign_offboardings`
--
ALTER TABLE `resign_offboardings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `retur_penjualans`
--
ALTER TABLE `retur_penjualans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `review_legals`
--
ALTER TABLE `review_legals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `segmentasis`
--
ALTER TABLE `segmentasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `serahterima_book`
--
ALTER TABLE `serahterima_book`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `serahterima_kontrak`
--
ALTER TABLE `serahterima_kontrak`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sertifikasi_perizinans`
--
ALTER TABLE `sertifikasi_perizinans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `server_clouds`
--
ALTER TABLE `server_clouds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service`
--
ALTER TABLE `service`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_asuransi`
--
ALTER TABLE `service_asuransi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_asuransi_kejadians`
--
ALTER TABLE `service_asuransi_kejadians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `service_category_limits`
--
ALTER TABLE `service_category_limits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_detail`
--
ALTER TABLE `service_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_history`
--
ALTER TABLE `service_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_incidents`
--
ALTER TABLE `service_incidents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_incident_parts`
--
ALTER TABLE `service_incident_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_parts`
--
ALTER TABLE `service_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `shift_lemburs`
--
ALTER TABLE `shift_lemburs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `signature_dokumens`
--
ALTER TABLE `signature_dokumens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `skill_matrices`
--
ALTER TABLE `skill_matrices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `software_licenses`
--
ALTER TABLE `software_licenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sopirs`
--
ALTER TABLE `sopirs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `sopir_keluargas`
--
ALTER TABLE `sopir_keluargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sosmedps`
--
ALTER TABLE `sosmedps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `stnk`
--
ALTER TABLE `stnk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `stnk_histories`
--
ALTER TABLE `stnk_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `struktur_organisasis`
--
ALTER TABLE `struktur_organisasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `system_backups`
--
ALTER TABLE `system_backups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `target_penjualans`
--
ALTER TABLE `target_penjualans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `trackingutms`
--
ALTER TABLE `trackingutms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user_accesses`
--
ALTER TABLE `user_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `vendoreos`
--
ALTER TABLE `vendoreos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `vendor_performances`
--
ALTER TABLE `vendor_performances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `vendor_pricelists`
--
ALTER TABLE `vendor_pricelists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `virtual_accounts`
--
ALTER TABLE `virtual_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `aging_aps`
--
ALTER TABLE `aging_aps`
  ADD CONSTRAINT `aging_aps_hutang_vendor_id_foreign` FOREIGN KEY (`hutang_vendor_id`) REFERENCES `hutang_vendors` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `aging_ars`
--
ALTER TABLE `aging_ars`
  ADD CONSTRAINT `aging_ars_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aging_ars_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `asuransi`
--
ALTER TABLE `asuransi`
  ADD CONSTRAINT `asuransi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `asuransi_history`
--
ALTER TABLE `asuransi_history`
  ADD CONSTRAINT `asuransi_history_asuransi_id_foreign` FOREIGN KEY (`asuransi_id`) REFERENCES `asuransi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asuransi_history_asuransi_kendaraan_id_foreign` FOREIGN KEY (`asuransi_kendaraan_id`) REFERENCES `asuransi_kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asuransi_history_jenis_asuransi_id_foreign` FOREIGN KEY (`jenis_asuransi_id`) REFERENCES `jenis_asuransi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asuransi_history_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `asuransi_kendaraan`
--
ALTER TABLE `asuransi_kendaraan`
  ADD CONSTRAINT `asuransi_kendaraan_asuransi_id_foreign` FOREIGN KEY (`asuransi_id`) REFERENCES `asuransi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asuransi_kendaraan_jenis_asuransi_id_foreign` FOREIGN KEY (`jenis_asuransi_id`) REFERENCES `jenis_asuransi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asuransi_kendaraan_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `batas_zonas`
--
ALTER TABLE `batas_zonas`
  ADD CONSTRAINT `batas_zonas_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `biaya_tambahans`
--
ALTER TABLE `biaya_tambahans`
  ADD CONSTRAINT `biaya_tambahans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_id_penawaran_foreign` FOREIGN KEY (`id_penawaran`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `ceklist_kondisi`
--
ALTER TABLE `ceklist_kondisi`
  ADD CONSTRAINT `ceklist_kondisi_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `data_kontraks`
--
ALTER TABLE `data_kontraks`
  ADD CONSTRAINT `data_kontraks_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `data_leasings`
--
ALTER TABLE `data_leasings`
  ADD CONSTRAINT `data_leasings_data_kontrak_id_foreign` FOREIGN KEY (`data_kontrak_id`) REFERENCES `data_kontraks` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `denda_rentals`
--
ALTER TABLE `denda_rentals`
  ADD CONSTRAINT `denda_rentals_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `deposit_customers`
--
ALTER TABLE `deposit_customers`
  ADD CONSTRAINT `deposit_customers_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `gps`
--
ALTER TABLE `gps`
  ADD CONSTRAINT `gps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `gps_kendaraan`
--
ALTER TABLE `gps_kendaraan`
  ADD CONSTRAINT `gps_kendaraan_gps_id_foreign` FOREIGN KEY (`gps_id`) REFERENCES `gps` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gps_kendaraan_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `gps_kendaraan_histories`
--
ALTER TABLE `gps_kendaraan_histories`
  ADD CONSTRAINT `gps_kendaraan_histories_gps_id_foreign` FOREIGN KEY (`gps_id`) REFERENCES `gps` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gps_kendaraan_histories_gps_kendaraan_id_foreign` FOREIGN KEY (`gps_kendaraan_id`) REFERENCES `gps_kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gps_kendaraan_histories_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_kontrak_id_foreign` FOREIGN KEY (`kontrak_id`) REFERENCES `inv_kontraks` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `invoice_kendaraans`
--
ALTER TABLE `invoice_kendaraans`
  ADD CONSTRAINT `invoice_kendaraans_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_kendaraans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoice_kontraks`
--
ALTER TABLE `invoice_kontraks`
  ADD CONSTRAINT `invoice_kontraks_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_kontraks_kontrak_id_foreign` FOREIGN KEY (`kontrak_id`) REFERENCES `inv_kontraks` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoice_payments`
--
ALTER TABLE `invoice_payments`
  ADD CONSTRAINT `invoice_payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoice_penawarans`
--
ALTER TABLE `invoice_penawarans`
  ADD CONSTRAINT `invoice_penawarans_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_penawarans_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoice_periodes`
--
ALTER TABLE `invoice_periodes`
  ADD CONSTRAINT `invoice_periodes_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoice_remaks`
--
ALTER TABLE `invoice_remaks`
  ADD CONSTRAINT `invoice_remaks_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_remaks_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `invoice_periodes` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `inv_kontraks`
--
ALTER TABLE `inv_kontraks`
  ADD CONSTRAINT `inv_kontraks_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `inv_penawaran_items`
--
ALTER TABLE `inv_penawaran_items`
  ADD CONSTRAINT `inv_penawaran_items_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inv_penawaran_items_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inv_penawaran_items_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `inv_summaries`
--
ALTER TABLE `inv_summaries`
  ADD CONSTRAINT `inv_summaries_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inv_summaries_kontrak_id_foreign` FOREIGN KEY (`kontrak_id`) REFERENCES `inv_kontraks` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inv_summaries_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `inv_penawarans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `jenis`
--
ALTER TABLE `jenis`
  ADD CONSTRAINT `jenis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kehilangans`
--
ALTER TABLE `kehilangans`
  ADD CONSTRAINT `kehilangans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kehilangans_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `member` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `kendaraan_jenis_id_foreign` FOREIGN KEY (`jenis_id`) REFERENCES `jenis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kendaraan_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `kendaraan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `keuangans`
--
ALTER TABLE `keuangans`
  ADD CONSTRAINT `keuangans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `kir`
--
ALTER TABLE `kir`
  ADD CONSTRAINT `kir_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kir_history`
--
ALTER TABLE `kir_history`
  ADD CONSTRAINT `kir_history_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kir_history_kir_id_foreign` FOREIGN KEY (`kir_id`) REFERENCES `kir` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `laporan_bookings`
--
ALTER TABLE `laporan_bookings`
  ADD CONSTRAINT `laporan_bookings_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `laporan_bookings_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `laporan_kehilangans`
--
ALTER TABLE `laporan_kehilangans`
  ADD CONSTRAINT `laporan_kehilangans_kehilangan_id_foreign` FOREIGN KEY (`kehilangan_id`) REFERENCES `kehilangans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `leasing_payments`
--
ALTER TABLE `leasing_payments`
  ADD CONSTRAINT `leasing_payments_data_leasing_id_foreign` FOREIGN KEY (`data_leasing_id`) REFERENCES `data_leasings` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `member_kendaraan`
--
ALTER TABLE `member_kendaraan`
  ADD CONSTRAINT `member_kendaraan_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `member_kendaraan_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pajak_histories`
--
ALTER TABLE `pajak_histories`
  ADD CONSTRAINT `pajak_histories_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pajak_histories_pajak_kendaraan_id_foreign` FOREIGN KEY (`pajak_kendaraan_id`) REFERENCES `pajak_kendaraans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pajak_kendaraans`
--
ALTER TABLE `pajak_kendaraans`
  ADD CONSTRAINT `pajak_kendaraans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD CONSTRAINT `pembayarans_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pembayarans_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `pembayaran_approvals`
--
ALTER TABLE `pembayaran_approvals`
  ADD CONSTRAINT `pembayaran_approvals_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_approvals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran_items`
--
ALTER TABLE `pembayaran_items`
  ADD CONSTRAINT `pembayaran_items_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran_service_parts`
--
ALTER TABLE `pembayaran_service_parts`
  ADD CONSTRAINT `pembayaran_service_parts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pembayaran_service_parts_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_service_parts_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran_sopirs`
--
ALTER TABLE `pembayaran_sopirs`
  ADD CONSTRAINT `pembayaran_sopirs_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_sopirs_sopir_id_foreign` FOREIGN KEY (`sopir_id`) REFERENCES `sopirs` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_disetujui_oleh_foreign` FOREIGN KEY (`disetujui_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchase_orders_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `reminder_service`
--
ALTER TABLE `reminder_service`
  ADD CONSTRAINT `reminder_service_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reminder_service_service_part_id_foreign` FOREIGN KEY (`service_part_id`) REFERENCES `service_parts` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_sopir_id_foreign` FOREIGN KEY (`sopir_id`) REFERENCES `sopirs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rentals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rental_biaya_tambahan`
--
ALTER TABLE `rental_biaya_tambahan`
  ADD CONSTRAINT `rental_biaya_tambahan_biaya_tambahan_id_foreign` FOREIGN KEY (`biaya_tambahan_id`) REFERENCES `biaya_tambahans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rental_biaya_tambahan_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `serahterima_book`
--
ALTER TABLE `serahterima_book`
  ADD CONSTRAINT `serahterima_book_id_rental_foreign` FOREIGN KEY (`id_rental`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `serahterima_kontrak`
--
ALTER TABLE `serahterima_kontrak`
  ADD CONSTRAINT `serahterima_kontrak_id_rental_foreign` FOREIGN KEY (`id_rental`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `serahterima_kontrak_idkontrak_foreign` FOREIGN KEY (`idkontrak`) REFERENCES `inv_kontraks` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_asuransi`
--
ALTER TABLE `service_asuransi`
  ADD CONSTRAINT `service_asuransi_jenis_asuransi_id_foreign` FOREIGN KEY (`jenis_asuransi_id`) REFERENCES `jenis_asuransi` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_asuransi_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_asuransi_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `service_asuransi_kejadians`
--
ALTER TABLE `service_asuransi_kejadians`
  ADD CONSTRAINT `service_asuransi_kejadians_service_asuransi_id_foreign` FOREIGN KEY (`service_asuransi_id`) REFERENCES `service_asuransi` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_category_limits`
--
ALTER TABLE `service_category_limits`
  ADD CONSTRAINT `service_category_limits_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_category_limits_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_detail`
--
ALTER TABLE `service_detail`
  ADD CONSTRAINT `service_detail_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_detail_service_history_id_foreign` FOREIGN KEY (`service_history_id`) REFERENCES `service_history` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `service_history`
--
ALTER TABLE `service_history`
  ADD CONSTRAINT `service_history_approval_by_foreign` FOREIGN KEY (`approval_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_history_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_history_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `service_incidents`
--
ALTER TABLE `service_incidents`
  ADD CONSTRAINT `service_incidents_approval_by_foreign` FOREIGN KEY (`approval_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_incidents_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_incidents_pembayaran_id_foreign` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayarans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `service_incident_parts`
--
ALTER TABLE `service_incident_parts`
  ADD CONSTRAINT `service_incident_parts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_incident_parts_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_incident_parts_service_incident_id_foreign` FOREIGN KEY (`service_incident_id`) REFERENCES `service_incidents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_incident_parts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `service_parts`
--
ALTER TABLE `service_parts`
  ADD CONSTRAINT `service_parts_approval_by_foreign` FOREIGN KEY (`approval_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_parts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_parts_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_parts_replaced_by_part_id_foreign` FOREIGN KEY (`replaced_by_part_id`) REFERENCES `service_parts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_parts_service_history_id_foreign` FOREIGN KEY (`service_history_id`) REFERENCES `service_history` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_parts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `sopir_keluargas`
--
ALTER TABLE `sopir_keluargas`
  ADD CONSTRAINT `sopir_keluargas_sopir_id_foreign` FOREIGN KEY (`sopir_id`) REFERENCES `sopirs` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stnk`
--
ALTER TABLE `stnk`
  ADD CONSTRAINT `stnk_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stnk_histories`
--
ALTER TABLE `stnk_histories`
  ADD CONSTRAINT `stnk_histories_kendaraan_id_foreign` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stnk_histories_stnk_id_foreign` FOREIGN KEY (`stnk_id`) REFERENCES `stnk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD CONSTRAINT `supplier_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `virtual_accounts`
--
ALTER TABLE `virtual_accounts`
  ADD CONSTRAINT `virtual_accounts_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
