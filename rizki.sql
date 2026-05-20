/*
 Navicat Premium Dump SQL

 Source Server         : local
 Source Server Type    : MySQL
 Source Server Version : 80043 (8.0.43)
 Source Host           : localhost:3306
 Source Schema         : rizki

 Target Server Type    : MySQL
 Target Server Version : 80043 (8.0.43)
 File Encoding         : 65001

 Date: 20/05/2026 14:05:38
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for bidang
-- ----------------------------
DROP TABLE IF EXISTS `bidang`;
CREATE TABLE `bidang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_bidang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip_kabid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kabid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of bidang
-- ----------------------------
BEGIN;
INSERT INTO `bidang` (`id`, `nama_bidang`, `nip_kabid`, `nama_kabid`, `created_at`, `updated_at`) VALUES (3, 'Bidang Perencanaan dan Evaluasi', '198501012010011001', 'Dr. Ahmad Hidayat, M.Si', '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `bidang` (`id`, `nama_bidang`, `nip_kabid`, `nama_kabid`, `created_at`, `updated_at`) VALUES (4, 'Bidang Keuangan dan Aset', '197808152005011002', 'Ir. Budi Santoso, M.M', '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `bidang` (`id`, `nama_bidang`, `nip_kabid`, `nama_kabid`, `created_at`, `updated_at`) VALUES (5, 'Bidang Umum dan Kepegawaian', '198203102008011003', 'Dra. Siti Aminah, M.Pd', '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `bidang` (`id`, `nama_bidang`, `nip_kabid`, `nama_kabid`, `created_at`, `updated_at`) VALUES (6, 'Bidang Program dan Pembangunan', '197506252004011004', 'H. Muhammad Rizki, S.E., M.Si', '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `bidang` (`id`, `nama_bidang`, `nip_kabid`, `nama_kabid`, `created_at`, `updated_at`) VALUES (7, 'Bidang Monitoring dan Pelaporan', '198909152012012005', 'Dewi Lestari, S.ST., M.T', '2026-05-20 06:00:15', '2026-05-20 06:00:15');
COMMIT;

-- ----------------------------
-- Table structure for cache
-- ----------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of cache
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for cache_locks
-- ----------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of cache_locks
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for failed_jobs
-- ----------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of failed_jobs
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for indikator
-- ----------------------------
DROP TABLE IF EXISTS `indikator`;
CREATE TABLE `indikator` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `renja_id` bigint unsigned NOT NULL,
  `renstra_id` bigint unsigned NOT NULL,
  `tujuan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `indikator_renja_id_foreign` (`renja_id`),
  CONSTRAINT `indikator_renja_id_foreign` FOREIGN KEY (`renja_id`) REFERENCES `renja` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of indikator
-- ----------------------------
BEGIN;
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (4, 5, 3, 'Meningkatkan kualitas perencanaan SKPD melalui penyusunan Renja yang integratif dan berbasis data.', 'Indikator ini mengukur tingkat kesesuaian Renja dengan prioritas pembangunan daerah.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (5, 10, 4, 'Mewujudkan pengelolaan keuangan yang transparan, akuntabel, dan efisien.', 'Indikator ini mengevaluasi implementasi sistem informasi keuangan terintegrasi.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (6, 6, 5, 'Meningkatkan kapasitas dan kompetensi SDM aparatur sesuai standar jabatan.', 'Indikator ini mengukur persentase ASN yang mengikuti pelatihan dan sertifikasi.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (7, 11, 6, 'Memastikan sinkronisasi program nasional dengan program daerah.', 'Indikator ini mengevaluasi tingkat pencapaian target nasional di tingkat daerah.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (8, 7, 7, 'Menguatkan sistem monitoring dan evaluasi berbasis teknologi informasi.', 'Indikator ini mengukur keakuratan data capaian kinerja SKPD.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (9, 12, 8, 'Meningkatkan efektivitas evaluasi kinerja perangkat daerah.', 'Indikator ini mengevaluasi ketepatan waktu pelaporan dan validitas data.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (10, 5, 9, 'Meningkatkan Pendapatan Asli Daerah (PAD) melalui optimalisasi.', 'Indikator ini mengukur pertumbuhan PAD dibandingkan target.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (11, 10, 10, 'Memastikan kompetensi ASN sesuai dengan kebutuhan organisasi.', 'Indikator ini mengevaluasi implementasi pola karir ASN.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (12, 6, 11, 'Mengembangkan RPJMD yang adaptif dan responsif terhadap perubahan.', 'Indikator ini mengukur tingkat pencapaian visi misi kepala daerah.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `indikator` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (13, 11, 12, 'Mewujudkan laporan kinerja yang akuntabel dan tepat waktu.', 'Indikator ini mengevaluasi kelengkapan dan akurasi laporan kinerja.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
COMMIT;

-- ----------------------------
-- Table structure for job_batches
-- ----------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of job_batches
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for jobs
-- ----------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of jobs
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of migrations
-- ----------------------------
BEGIN;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2024_01_01_000001_add_role_to_users_table', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2024_01_02_000000_create_bidangs_table', 3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2024_01_03_000000_create_renjas_table', 4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2024_01_04_000000_rename_bidangs_to_bidang', 5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2024_01_04_000001_rename_renjas_to_renja', 5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10, '2026_05_20_000002_create_sasarans_table', 6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11, '2026_05_20_000003_create_verifikasi_table', 6);
COMMIT;

-- ----------------------------
-- Table structure for password_reset_tokens
-- ----------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of password_reset_tokens
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for renja
-- ----------------------------
DROP TABLE IF EXISTS `renja`;
CREATE TABLE `renja` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_renja` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `program_kegiatan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `anggaran` bigint NOT NULL,
  `bidang_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `renjas_bidang_id_foreign` (`bidang_id`),
  CONSTRAINT `renjas_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of renja
-- ----------------------------
BEGIN;
INSERT INTO `renja` (`id`, `nama_renja`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (5, 'Peningkatan SDM Pegawai', 'Pengembangan Sumber Daya Manusia', 2026, 180000000, 3, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renja` (`id`, `nama_renja`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (6, 'Pelaksanaan Musrenbangnas', 'Sinkronisasi Program Nasional', 2026, 120000000, 4, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renja` (`id`, `nama_renja`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (7, 'Monitoring dan Evaluasi Program', 'Pengawasan dan Evaluasi Capaian Kinerja', 2026, 200000000, 5, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renja` (`id`, `nama_renja`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (10, 'Pelatihan dan Sertifikasi Kompetensi', 'Peningkatan Kapasitas ASN', 2026, 220000000, 3, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renja` (`id`, `nama_renja`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (11, 'Pengembangan RPJMD', 'Penyusunan Rencana Jangka Menengah', 2026, 160000000, 4, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renja` (`id`, `nama_renja`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (12, 'Penyusunan Laporan Kinerja', 'Pelaporan dan Accountability', 2026, 140000000, 5, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
COMMIT;

-- ----------------------------
-- Table structure for renstra
-- ----------------------------
DROP TABLE IF EXISTS `renstra`;
CREATE TABLE `renstra` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_renstra` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `program_kegiatan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `anggaran` bigint NOT NULL,
  `bidang_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of renstra
-- ----------------------------
BEGIN;
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (3, 'Penyusunan Rencana Strategis 2024-2029', 'Perencanaan Strategis Instansi', 2024, 500000000, 4, '2026-05-20 06:00:15', '2026-05-20 06:01:07');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (4, 'Optimalisasi Pengelolaan Keuangan Daerah', 'Penguatan Sistem Perencanaan dan Penganggaran', 2024, 750000000, 2, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (5, 'Peningkatan Kompetensi ASN', 'Pengembangan SDM Pemerintahan', 2024, 600000000, 3, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (6, 'Pengembangan Sistem Informasi Pemerintahan', 'Digitalisasi Layanan Publik', 2024, 800000000, 4, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (7, 'Penguatan Akuntabilitas Kinerja', 'Penjaminan Kualitas Perencanaan', 2024, 450000000, 5, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (8, 'Harmonisasi Program Nasional dan Daerah', 'Sinkronisasi Pembangunan', 2025, 550000000, 1, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (9, 'Modernisasi Sistem Akuntansi', 'Transformasi Digital Keuangan', 2025, 700000000, 2, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (10, 'Implementasi Manajemen Kinerja ASN', 'Sistem Merit dalam birokrasi', 2025, 500000000, 3, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (11, 'Penguatan Koordinasi Pembangunan', 'Integrasi Perencanaan Multi-Level', 2025, 650000000, 4, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
INSERT INTO `renstra` (`id`, `nama_renstra`, `program_kegiatan`, `tahun`, `anggaran`, `bidang_id`, `created_at`, `updated_at`) VALUES (12, 'Pengembangan Sistem Monitoring Real-Time', 'Dashboard Kinerja Pemerintah', 2025, 480000000, 5, '2026-05-20 06:00:15', '2026-05-20 06:00:15');
COMMIT;

-- ----------------------------
-- Table structure for sasaran
-- ----------------------------
DROP TABLE IF EXISTS `sasaran`;
CREATE TABLE `sasaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `renja_id` bigint unsigned NOT NULL,
  `renstra_id` bigint unsigned NOT NULL,
  `tujuan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sasaran_renja_id_foreign` (`renja_id`),
  KEY `sasaran_renstra_id_foreign` (`renstra_id`),
  CONSTRAINT `sasaran_renja_id_foreign` FOREIGN KEY (`renja_id`) REFERENCES `renja` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sasaran_renstra_id_foreign` FOREIGN KEY (`renstra_id`) REFERENCES `renstra` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of sasaran
-- ----------------------------
BEGIN;
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (2, 5, 3, 'Terciptanya dokumen Renja SKPD yang berkualitas dan sesuai kebutuhan pembangunan.', 'Sasaran ini mendukung pencapaian target Renstra dalam 5 tahun.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (3, 10, 4, 'Meningkatkan kapabilitas pengelolaan keuangan melalui digitalisasi.', 'Sasaran ini mendukung reformasi birokrasi di bidang keuangan.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (4, 6, 5, 'Tercapainya standar kompetensi ASN di semua jenjang jabatan.', 'Sasaran ini mendukung implementasi ASN Center of Excellence.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (5, 11, 6, 'Terintegrasinya program nasional dalam RPJMD daerah.', 'Sasaran ini memastikan keselarasan pembangunan multilevel governance.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (6, 7, 7, 'Memiliki sistem monitoring yang real-time dan akurat.', 'Sasaran ini mendukung pengambilan keputusan berbasis data.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (7, 12, 8, 'Meningkatkan kualitas evaluasi kinerja SKPD secara berkala.', 'Sasaran ini mendukung perbaikan kinerja organisasi secara berkelanjutan.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (8, 5, 9, 'Meningkatkan pendapatan daerah secara berkelanjutan.', 'Sasaran ini mendukung kemandirian fiskal daerah.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (9, 10, 10, 'Terciptanya sistem pengelolaan SDM ASN yang profesional.', 'Sasaran ini mendukung terwujudnya clean government.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (10, 6, 11, 'Tercapainya target pembangunan sesuai RPJMD.', 'Sasaran ini mendukung pencapaian target SDGs daerah.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
INSERT INTO `sasaran` (`id`, `renja_id`, `renstra_id`, `tujuan`, `keterangan`, `created_at`, `updated_at`) VALUES (11, 11, 12, 'Terwujudnya transparansi dan akuntabilitas kinerja instansi.', 'Sasaran ini mendukung reformasi birokrasi berbasis kinerja.', '2026-05-20 06:04:55', '2026-05-20 06:04:55');
COMMIT;

-- ----------------------------
-- Table structure for sessions
-- ----------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of sessions
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of users
-- ----------------------------
BEGIN;
INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES (1, 'Rizki', 'rizki', NULL, NULL, '$2y$12$sad5za8UG6pUOg7oWUe9jeZzVsL9viPTzhL0Lc9p.13Sprz4rst6K', 'admin', 1, NULL, '2026-05-20 04:04:47', '2026-05-20 04:04:47');
COMMIT;

-- ----------------------------
-- Table structure for verifikasi
-- ----------------------------
DROP TABLE IF EXISTS `verifikasi`;
CREATE TABLE `verifikasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sasaran_id` bigint unsigned NOT NULL,
  `indikator_id` bigint unsigned NOT NULL,
  `validasi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hasil` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of verifikasi
-- ----------------------------
BEGIN;
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (1, 2, 4, 'Lulus Verifikasi', 'Dokumen Renja SKPD telah diverifikasi dan dinyatakan memenuhi persyaratan teknis sesuai Permendagri No. 86 Tahun 2017.', 'Dokumen siap diajukan untuk proses pemandangan umum.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (2, 8, 10, 'Lulus Verifikasi', 'Sistem informasi keuangan telah diuji dan berfungsi sesuai standar yang ditetapkan. Tingkat akurasi data mencapai 98%.', 'Perlu dilakukan integrasi dengan sistem daerah.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (3, 4, 6, 'Perlu Perbaikan', 'Sebanyak 75% ASN telah mengikuti pelatihan sesuai standar kompetensi. Masih diperlukan pelatihan tambahan untuk 25% ASN restantes.', 'Perlu koordinasi dengan pusat pengembangan SDM untuk penjadwalan pelatihan tambahan.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (4, 10, 12, 'Lulus Verifikasi', 'Program nasional telah terintegrasi dalam RPJMD daerah dengan tingkat kesesuaian 95%.', 'Monitoring berkala diperlukan untuk memastikan implementasi sesuai.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (5, 6, 8, 'Lulus Verifikasi', 'Dashboard monitoring telah dikembangkan dengan fitur real-time update. Tingkat akurasi data 97%.', 'Perlu penambahan fitur notifikasi otomatis.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (6, 3, 5, 'Lulus Verifikasi', 'Evaluasi kinerja SKPD triwulanan telah dilaksanakan sesuai jadwal dengan hasil yang valid dan reliable.', 'Rekomendasi perbaikan telah dikirimkan ke masing-masing SKPD.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (7, 9, 11, 'Perlu Perbaikan', 'PAD tahun berjalan tercapai 85% dari target. Diperlukan upaya intensifikasi dan ekstensifikasi.', 'Perlu evaluasi kebijakan insentif untuk meningkatkan Pendapatan daerah.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (8, 5, 7, 'Lulus Verifikasi', 'Sistem pengelolaan SDM ASN telah terintegrasi dengan sistem nasional. Tingkat kepatuhan mencapai 100%.', 'Monitoring berkala diperlukan untuk memastikan kepatuhan.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (9, 11, 13, 'Lulus Verifikasi', 'Target pembangunan RPJMD tercapai 92% pada tahun berjalan. Capaian melampaui target nasional.', 'Strategi pencapaian dapat direplikasi untuk program lainnya.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
INSERT INTO `verifikasi` (`id`, `sasaran_id`, `indikator_id`, `validasi`, `hasil`, `keterangan`, `created_at`, `updated_at`) VALUES (10, 7, 9, 'Lulus Verifikasi', 'Laporan kinerja instansi pemerintah (LKjIP) telah disusun sesuai standar dan mendapatkan nilai B dari Inspektorat.', 'Perlu peningkatan menuju nilai A pada tahun berikutnya.', '2026-05-20 06:04:56', '2026-05-20 06:04:56');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
