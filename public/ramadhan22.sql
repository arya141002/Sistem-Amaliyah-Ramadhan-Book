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

-- Dumping structure for table cis_school.amaliah_form_data
CREATE TABLE IF NOT EXISTS `amaliah_form_data` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `amaliah_record_id` int unsigned NOT NULL,
  `field_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `field_value` text COLLATE utf8mb4_general_ci,
  `field_type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_amaliah_form_data_record` (`amaliah_record_id`),
  KEY `idx_amaliah_form_data_field` (`field_name`),
  KEY `idx_amaliah_form_data_record_field` (`amaliah_record_id`,`field_name`),
  CONSTRAINT `amaliah_form_data_amaliah_record_id_foreign` FOREIGN KEY (`amaliah_record_id`) REFERENCES `amaliah_records` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=242 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.amaliah_form_data: ~32 rows (approximately)
INSERT INTO `amaliah_form_data` (`id`, `amaliah_record_id`, `field_name`, `field_value`, `field_type`, `created_at`, `updated_at`) VALUES
	(210, 10, 'sholat_subuh', '1', 'radio', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(211, 10, 'sholat_dzuhur', '2', 'radio', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(212, 10, 'sholat_ashar', '2', 'radio', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(213, 10, 'sholat_maghrib', '1', 'radio', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(214, 10, 'sholat_isya', '2', 'radio', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(215, 10, 'qobliyah_subuh', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(216, 10, 'qobliyah_dzuhur', '1', 'checkbox', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(217, 10, 'ba\'diyah_dzuhur', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(218, 10, 'qobliyah_ashar', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(219, 10, 'qobliyah_maghrib', '1', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(220, 10, 'ba\'diyah_ashar', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(221, 10, 'ba\'diyah_maghrib', '1', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(222, 10, 'qobliyah_isya\'', '1', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(223, 10, 'ba\'diyah_isya', '1', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(224, 10, 'dhuha', '0', 'checkbox', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(225, 10, 'tarawih', '1', 'checkbox', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(226, 10, 'sahur', '1', 'checkbox', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(227, 10, 'puasa_sehari', '1', 'checkbox', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(228, 10, 'baca_al-quran', '1', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(229, 10, 'salam_orang_tua', '1', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(230, 10, 'salam_guru', '0', 'checkbox', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(231, 10, 'infaq/sedekah', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(232, 10, 'belajar_di_rumah', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(233, 10, 'bantu_orang_tua', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(234, 10, 'dengar_ceramah', '0', 'checkbox', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(235, 10, 'menjadi_imam_sholat', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(236, 10, 'menyiapkan_buku_pelajaran', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(237, 10, 'mengembalikan_sesuatu_ketempatnya', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(238, 10, 'merapikan_tempat_tidur', '0', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(239, 10, 'catatan_harian', '', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(240, 10, 'isi_ceramah', '', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17'),
	(241, 10, 'mengetahui_/_diisi_oleh', '1', 'text', '2026-01-27 04:30:17', '2026-01-27 04:30:17');

-- Dumping structure for table cis_school.amaliah_form_elements
CREATE TABLE IF NOT EXISTS `amaliah_form_elements` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `element_type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `label` text COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `required` tinyint(1) NOT NULL DEFAULT '0',
  `options` text COLLATE utf8mb4_general_ci,
  `placeholder` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `order_position` int NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.amaliah_form_elements: ~32 rows (approximately)
INSERT INTO `amaliah_form_elements` (`id`, `element_type`, `label`, `category`, `required`, `options`, `placeholder`, `order_position`, `created_at`, `updated_at`) VALUES
	(1, 'radio', 'Sholat Subuh', 'sholat_5_waktu', 1, '["Tidak Sholat","Sholat di Rumah","Sholat di Masjid"]', NULL, 1, '2026-01-23 01:52:20', NULL),
	(2, 'radio', 'Sholat Dzuhur', 'sholat_5_waktu', 1, '["Tidak Sholat","Sholat di Rumah","Sholat di Masjid"]', NULL, 2, '2026-01-23 01:52:20', NULL),
	(3, 'radio', 'Sholat Ashar', 'sholat_5_waktu', 1, '["Tidak Sholat","Sholat di Rumah","Sholat di Masjid"]', NULL, 3, '2026-01-23 01:52:20', NULL),
	(4, 'radio', 'Sholat Maghrib', 'sholat_5_waktu', 1, '["Tidak Sholat","Sholat di Rumah","Sholat di Masjid"]', NULL, 4, '2026-01-23 01:52:20', NULL),
	(5, 'radio', 'Sholat Isya', 'sholat_5_waktu', 1, '["Tidak Sholat","Sholat di Rumah","Sholat di Masjid"]', NULL, 5, '2026-01-23 01:52:20', NULL),
	(6, 'checkbox', 'Qobliyah Subuh', 'sholat_sunnah', 0, NULL, NULL, 6, '2026-01-23 01:52:20', NULL),
	(7, 'checkbox', 'Qobliyah Dzuhur', 'sholat_sunnah', 0, NULL, NULL, 7, '2026-01-23 01:52:20', NULL),
	(8, 'checkbox', 'Ba\'diyah Dzuhur', 'sholat_sunnah', 0, NULL, NULL, 8, '2026-01-23 01:52:20', NULL),
	(9, 'checkbox', 'Dhuha', 'sholat_sunnah', 0, NULL, NULL, 15, '2026-01-23 01:52:20', NULL),
	(10, 'checkbox', 'Tarawih', 'sholat_sunnah', 0, NULL, NULL, 16, '2026-01-23 01:52:20', NULL),
	(11, 'checkbox', 'Puasa Sehari', 'kegiatan_lainnya', 0, NULL, NULL, 18, '2026-01-23 01:52:20', NULL),
	(12, 'checkbox', 'Baca Al-Quran', 'kegiatan_lainnya', 0, NULL, NULL, 19, '2026-01-23 01:52:20', NULL),
	(13, 'checkbox', 'Sahur', 'kegiatan_lainnya', 0, NULL, NULL, 17, '2026-01-23 01:52:20', NULL),
	(14, 'checkbox', 'Infaq/Sedekah', 'kegiatan_lainnya', 0, NULL, NULL, 22, '2026-01-23 01:52:20', NULL),
	(17, 'checkbox', 'Ba\'diyah Maghrib', 'sholat_sunnah', 0, NULL, NULL, 12, '2026-01-24 15:19:56', NULL),
	(18, 'checkbox', 'Qobliyah Maghrib', 'sholat_sunnah', 0, NULL, NULL, 10, '2026-01-24 15:20:26', NULL),
	(19, 'checkbox', 'Qobliyah Ashar', 'sholat_sunnah', 0, NULL, NULL, 9, '2026-01-24 15:20:53', NULL),
	(20, 'checkbox', 'Ba\'diyah Ashar', 'sholat_sunnah', 0, NULL, NULL, 11, '2026-01-24 15:21:09', NULL),
	(21, 'checkbox', 'Qobliyah Isya\'', 'sholat_sunnah', 0, NULL, NULL, 13, '2026-01-24 15:21:21', NULL),
	(22, 'checkbox', 'Ba\'diyah Isya', 'sholat_sunnah', 0, NULL, NULL, 14, '2026-01-24 15:21:33', NULL),
	(24, 'checkbox', 'Salam Orang Tua', 'kegiatan_lainnya', 0, NULL, NULL, 20, '2026-01-24 15:32:41', NULL),
	(25, 'checkbox', 'Salam Guru', 'kegiatan_lainnya', 0, NULL, NULL, 21, '2026-01-24 15:35:10', NULL),
	(26, 'checkbox', 'Belajar di Rumah', 'kegiatan_lainnya', 0, NULL, NULL, 23, '2026-01-24 15:35:30', NULL),
	(27, 'checkbox', 'Bantu Orang Tua', 'kegiatan_lainnya', 0, NULL, NULL, 24, '2026-01-24 15:35:41', NULL),
	(28, 'checkbox', 'Dengar Ceramah', 'kegiatan_lainnya', 0, NULL, NULL, 25, '2026-01-24 15:36:04', NULL),
	(29, 'checkbox', 'Menjadi Imam Sholat', 'kegiatan_lainnya', 0, NULL, NULL, 26, '2026-01-24 15:36:26', NULL),
	(30, 'checkbox', 'Mengembalikan Sesuatu Ketempatnya', 'kegiatan_lainnya', 0, NULL, NULL, 28, '2026-01-24 15:37:06', NULL),
	(31, 'checkbox', 'Menyiapkan Buku Pelajaran', 'kegiatan_lainnya', 0, NULL, NULL, 27, '2026-01-24 15:37:29', NULL),
	(32, 'checkbox', 'Merapikan Tempat Tidur', 'kegiatan_lainnya', 0, NULL, NULL, 29, '2026-01-24 15:37:46', NULL),
	(33, 'textarea', 'Isi Ceramah', 'catatan', 0, NULL, NULL, 31, '2026-01-24 15:38:58', NULL),
	(36, 'radio', 'Mengetahui / Diisi oleh', 'catatan', 1, '["Orang Tua \\/ Wali\\r","Saya Sendiri\\r","Lainnya"]', NULL, 32, '2026-01-24 15:49:40', NULL),
	(38, 'textarea', 'Catatan Harian', 'catatan', 0, NULL, 'Isi catatan kegiatan Ramadhan peserta didik hari ini: status puasa (puasa/tidak puasa dan alasannya seperti sakit/haid), pelaksanaan sholat, tadarus, dan aktivitas keagamaan lainnya.', 30, '2026-01-27 01:36:04', NULL);

-- Dumping structure for table cis_school.amaliah_records
CREATE TABLE IF NOT EXISTS `amaliah_records` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_siswa` int unsigned NOT NULL,
  `id_tanggal` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_amaliah_records_student_date` (`id_siswa`,`id_tanggal`),
  KEY `idx_amaliah_records_student` (`id_siswa`),
  KEY `idx_amaliah_records_date` (`id_tanggal`),
  KEY `idx_amaliah_records_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.amaliah_records: ~0 rows (approximately)
INSERT INTO `amaliah_records` (`id`, `id_siswa`, `id_tanggal`, `created_at`, `updated_at`) VALUES
	(10, 17, 90, '2026-01-27 04:30:17', '2026-01-27 04:30:17');

-- Dumping structure for table cis_school.branch
CREATE TABLE IF NOT EXISTS `branch` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_branch` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `image` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.branch: ~6 rows (approximately)
INSERT INTO `branch` (`id`, `nama_branch`, `address`, `image`) VALUES
	(2, 'CIS Primary Gresik', 'Puri Safira Regency, Blok K3 No. 20, Mojotengah, Kec. Menganti, Kabupaten Gresik, Jawa Timur 61174', 'cis_menganti_primary.jpg'),
	(5, 'CIS Preschool Gresik', 'Puri Safira Regency, Blok C1 No. 01-04, Mojotengah, Kec. Menganti, Kabupaten Gresik, Jawa Timur 61174', '1758189385_e2da7b551e82629e9721.jpg'),
	(6, 'CIS Primary Sidoarjo', 'Safira Juanda Resort, Blok F3 No. 01, Dukuh Tengah Timur, Dukuh Tengah, Buduran, Sidoarjo Regency, East Java 61252', '1758189498_c3bc56a9f4c72b55bf48.jpg'),
	(10, 'CIS Preschool Sidoarjo', 'Safira Juanda Resort, Blok B5 No. 10, Dukuh Tengah Timur, Dukuh Tengah, Buduran, Sidoarjo Regency, East Java 61252', '1758191211_5baf60bb14f844612cda.jpg'),
	(11, 'CIS Primary Malang', 'de Cassablanca Residence, Jl. Perdana Kusuma, Cemorokandang, Kedungkandang, Malang City, East Java 65138', '1758191232_c6b6612f78f67c23c6ac.jpg'),
	(13, 'CIS Preschool Malang', 'de Cassablanca Residence, Jl. Perdana Kusuma, Cemorokandang, Kedungkandang, Malang City, East Java 65138', '1769388854_5e136b9ad5f0c7779d72.jpg');

-- Dumping structure for table cis_school.data_diri
CREATE TABLE IF NOT EXISTS `data_diri` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_general_ci DEFAULT 'Laki-laki',
  `alamat` text COLLATE utf8mb4_general_ci,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `kelas` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `data_diri_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.data_diri: ~1 rows (approximately)
INSERT INTO `data_diri` (`id`, `user_id`, `nama_lengkap`, `jenis_kelamin`, `alamat`, `no_hp`, `deskripsi`, `kelas`, `foto`, `created_at`, `updated_at`) VALUES
	(7, 7, 'Jamaluddin', 'Laki-laki', 'Menganti, Gresik', '087812478119', 'Oke', NULL, NULL, '2026-01-22 07:36:29', '2026-01-22 07:36:29'),
	(16, 26, 'Danan Bagus Wijayanto', 'Laki-laki', 'Sidoarjo', '081333091183', NULL, '1', NULL, '2026-01-26 02:08:35', '2026-01-27 04:03:34');

-- Dumping structure for table cis_school.kelas
CREATE TABLE IF NOT EXISTS `kelas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_school` int NOT NULL,
  `name_class` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tingkat` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_school` (`id_school`),
  CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`id_school`) REFERENCES `branch` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.kelas: ~11 rows (approximately)
INSERT INTO `kelas` (`id`, `id_school`, `name_class`, `tingkat`, `created_at`, `updated_at`) VALUES
	(1, 2, 'Grade 1A', 1, '2025-09-18 12:01:36', '2026-01-24 14:09:17'),
	(3, 2, 'Grade 2', 2, '2025-09-18 12:23:58', '2025-09-18 12:26:28'),
	(4, 2, 'Grade 3', 3, '2025-09-18 12:24:05', '2025-09-18 12:26:35'),
	(5, 2, 'Grade 4', 4, '2025-09-18 12:24:12', '2025-09-18 12:26:42'),
	(6, 2, 'Grade 5', 5, '2025-09-18 12:24:24', '2025-09-18 12:24:24'),
	(8, 5, 'KGA', 0, '2025-09-18 12:29:02', '2025-09-18 12:29:02'),
	(9, 5, 'KGB', 0, '2025-09-18 12:29:13', '2025-09-18 12:29:13'),
	(10, 5, 'PGA', 0, '2025-09-18 12:29:26', '2025-09-18 12:29:26'),
	(11, 5, 'PGB', 0, '2025-09-18 12:29:37', '2025-09-18 12:29:37'),
	(13, 2, 'Grade 1B', 1, '2025-09-24 03:09:03', '2026-01-24 14:41:48'),
	(15, 2, 'Grade 6', 6, '2026-01-26 02:04:03', '2026-01-26 02:04:15');

-- Dumping structure for table cis_school.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.migrations: ~9 rows (approximately)
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
	(1, '2025-10-10-034718', 'App\\Database\\Migrations\\CreateAmaliahsTable', 'default', 'App', 1760068175, 1),
	(2, '2026-01-22-074535', 'App\\Database\\Migrations\\CreateAmaliahFormElementsTable', 'default', 'App', 1769068017, 2),
	(3, '2026-01-23-002642', 'App\\Database\\Migrations\\AddCategoryToAmaliahFormElements', 'default', 'App', 1769128072, 3),
	(4, '2026-01-23-004435', 'App\\Database\\Migrations\\CreateAmaliahFormDataTable', 'default', 'App', 1769129315, 4),
	(5, '2026-01-23-010601', 'App\\Database\\Migrations\\AddIndexesToAmaliahTables', 'default', 'App', 1769130449, 5),
	(6, '2026-01-27-025741', 'App\\Database\\Migrations\\AddPointColumnToAmaliahFormElement', 'default', 'App', 1769482712, 6),
	(7, '2026-01-27-031128', 'App\\Database\\Migrations\\UpdateAmaliahFormElementsTo100Points', 'default', 'App', 1769483514, 7),
	(8, '2026-01-27-041313', 'App\\Database\\Migrations\\RemovePointsColumnFromAmaliahFormElements', 'default', 'App', 1769487235, 8),
	(9, '2026-01-27-042549', 'App\\Database\\Migrations\\FixAmaliahRecordsDataInconsistency', 'default', 'App', 1769488020, 9);

-- Dumping structure for table cis_school.role
CREATE TABLE IF NOT EXISTS `role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.role: ~3 rows (approximately)
INSERT INTO `role` (`id`, `nama`, `created_at`, `updated_at`) VALUES
	(1, 'Admin', '2025-09-18 12:59:07', '2025-09-18 13:09:02'),
	(2, 'Guru', '2025-09-18 13:09:14', '2025-09-18 13:09:14'),
	(3, 'School Admin', '2026-01-22 03:54:00', '2026-01-22 04:08:54');

-- Dumping structure for table cis_school.siswa
CREATE TABLE IF NOT EXISTS `siswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `name_student` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `id_class` int NOT NULL,
  `gender` enum('Laki-laki','Perempuan') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `status` enum('aktif','lulus','pindah','nonaktif') COLLATE utf8mb4_general_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  KEY `id_class` (`id_class`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_class`) REFERENCES `kelas` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.siswa: ~1 rows (approximately)
INSERT INTO `siswa` (`id`, `nis`, `name_student`, `id_class`, `gender`, `tanggal_lahir`, `alamat`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(17, '2347148762', 'Arya Dhiva Handy', 1, 'Laki-laki', '2026-01-13', 'Gresik', 'aktif', '2026-01-27 01:37:14', '2026-01-27 01:37:14', NULL);

-- Dumping structure for table cis_school.tahun_hijriah
CREATE TABLE IF NOT EXISTS `tahun_hijriah` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name_year` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `jumlah_hari` int unsigned NOT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.tahun_hijriah: ~2 rows (approximately)
INSERT INTO `tahun_hijriah` (`id`, `name_year`, `tanggal_mulai`, `jumlah_hari`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(2, '1447', '2026-02-18', 30, 'nonaktif', '2025-10-16 03:17:55', '2026-01-27 02:32:03', NULL),
	(3, '1448', '2027-02-08', 29, 'nonaktif', '2025-10-16 03:18:15', '2025-11-13 00:48:42', NULL),
	(4, '1447', '2026-01-25', 26, 'aktif', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL);

-- Dumping structure for table cis_school.tanggal
CREATE TABLE IF NOT EXISTS `tanggal` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_year` int unsigned NOT NULL,
  `hari_ke` int unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_tahun_hijriah` (`id_year`),
  CONSTRAINT `fk_tahun_hijriah` FOREIGN KEY (`id_year`) REFERENCES `tahun_hijriah` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=116 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.tanggal: ~85 rows (approximately)
INSERT INTO `tanggal` (`id`, `id_year`, `hari_ke`, `tanggal`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(31, 2, 1, '2026-02-18', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(32, 2, 2, '2026-02-19', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(33, 2, 3, '2026-02-20', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(34, 2, 4, '2026-02-21', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(35, 2, 5, '2026-02-22', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(36, 2, 6, '2026-02-23', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(37, 2, 7, '2026-02-24', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(38, 2, 8, '2026-02-25', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(39, 2, 9, '2026-02-26', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(40, 2, 10, '2026-02-27', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(41, 2, 11, '2026-02-28', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(42, 2, 12, '2026-03-01', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(43, 2, 13, '2026-03-02', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(44, 2, 14, '2026-03-03', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(45, 2, 15, '2026-03-04', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(46, 2, 16, '2026-03-05', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(47, 2, 17, '2026-03-06', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(48, 2, 18, '2026-03-07', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(49, 2, 19, '2026-03-08', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(50, 2, 20, '2026-03-09', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(51, 2, 21, '2026-03-10', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(52, 2, 22, '2026-03-11', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(53, 2, 23, '2026-03-12', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(54, 2, 24, '2026-03-13', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(55, 2, 25, '2026-03-14', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(56, 2, 26, '2026-03-15', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(57, 2, 27, '2026-03-16', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(58, 2, 28, '2026-03-17', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(59, 2, 29, '2026-03-18', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(60, 2, 30, '2026-03-19', '2025-10-16 03:17:55', '2025-10-16 03:17:55', NULL),
	(61, 3, 1, '2027-02-08', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(62, 3, 2, '2027-02-09', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(63, 3, 3, '2027-02-10', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(64, 3, 4, '2027-02-11', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(65, 3, 5, '2027-02-12', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(66, 3, 6, '2027-02-13', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(67, 3, 7, '2027-02-14', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(68, 3, 8, '2027-02-15', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(69, 3, 9, '2027-02-16', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(70, 3, 10, '2027-02-17', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(71, 3, 11, '2027-02-18', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(72, 3, 12, '2027-02-19', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(73, 3, 13, '2027-02-20', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(74, 3, 14, '2027-02-21', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(75, 3, 15, '2027-02-22', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(76, 3, 16, '2027-02-23', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(77, 3, 17, '2027-02-24', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(78, 3, 18, '2027-02-25', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(79, 3, 19, '2027-02-26', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(80, 3, 20, '2027-02-27', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(81, 3, 21, '2027-02-28', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(82, 3, 22, '2027-03-01', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(83, 3, 23, '2027-03-02', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(84, 3, 24, '2027-03-03', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(85, 3, 25, '2027-03-04', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(86, 3, 26, '2027-03-05', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(87, 3, 27, '2027-03-06', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(88, 3, 28, '2027-03-07', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(89, 3, 29, '2027-03-08', '2025-10-16 03:18:15', '2025-10-16 03:18:15', NULL),
	(90, 4, 1, '2026-01-25', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(91, 4, 2, '2026-01-26', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(92, 4, 3, '2026-01-27', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(93, 4, 4, '2026-01-28', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(94, 4, 5, '2026-01-29', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(95, 4, 6, '2026-01-30', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(96, 4, 7, '2026-01-31', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(97, 4, 8, '2026-02-01', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(98, 4, 9, '2026-02-02', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(99, 4, 10, '2026-02-03', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(100, 4, 11, '2026-02-04', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(101, 4, 12, '2026-02-05', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(102, 4, 13, '2026-02-06', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(103, 4, 14, '2026-02-07', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(104, 4, 15, '2026-02-08', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(105, 4, 16, '2026-02-09', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(106, 4, 17, '2026-02-10', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(107, 4, 18, '2026-02-11', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(108, 4, 19, '2026-02-12', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(109, 4, 20, '2026-02-13', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(110, 4, 21, '2026-02-14', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(111, 4, 22, '2026-02-15', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(112, 4, 23, '2026-02-16', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(113, 4, 24, '2026-02-17', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(114, 4, 25, '2026-02-18', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL),
	(115, 4, 26, '2026-02-19', '2026-01-27 02:32:03', '2026-01-27 02:32:03', NULL);

-- Dumping structure for table cis_school.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `branch` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `remember_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `reset_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reset_expired` datetime DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cis_school.users: ~3 rows (approximately)
INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `branch`, `email`, `no_hp`, `remember_token`, `created_at`, `updated_at`, `reset_token`, `reset_expired`) VALUES
	(7, 'jamal123', '$2y$10$knYNBRQ.2IZlgChnPZ3NHebfwps3ww8eSw1uR4Htjw1ECilJVKUHC', 'Jamaluddin', '1', NULL, 'cismenganti@gmail.com', '08159918580', 'f907a106cec95d37b810f714277082d995105d4b0e631f8e908e74daf1797581', '2026-01-22 03:44:35', '2026-01-24 15:06:38', NULL, NULL),
	(11, 'gusti123', '$2y$10$HcEv03QxSxgmcfv8z4NyLuh5Fx4myKWrkaRVxKU3cnkJcIPbmhdtO', 'GUSTI PRAMUGARA', '3', '2', 'gusti@gmail.com', '0867567567', '7fb6c34ad90dfbc9ea7d20e012cfb61ad8a832471f3e579688f1f893850fc542', '2026-01-24 13:23:20', '2026-01-28 03:25:35', NULL, NULL),
	(16, 'arya1410', '$2y$10$dJuJsmQ47KfG2KuPIp8fB.RLczYZHqAuOzcgiweLS.pSrKkXQbI6y', 'Arya Dhiva Handy', '1', '', 'aryahandy18@gmail.com', '083181238239', 'd9d1d6a28b755d0f208fe1e02ba02937154434b1ab9d3df58879df91bcb76f1b', '2026-01-24 14:46:30', '2026-01-27 01:33:24', NULL, NULL),
	(26, 'danan123', '$2y$10$3XOtXQflkmECVobxfzWcvOJGijRfwAvrskjfe/bgvhYzlxvTcC7XG', 'Danan Bagus Wijayanto', '2', '2', 'danan@gmail.com', '081333091183', '193d0d9bb4c599d207ffb3523e8998a1888f2db710303c877772b25a875e1197', '2026-01-26 02:08:35', '2026-01-28 03:26:26', NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
