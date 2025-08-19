-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 19, 2025 at 05:07 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gopanen_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_05_01_055750_create_tbl_petani', 1),
(6, '2025_05_01_063704_create_tbl_lahan', 1),
(7, '2025_05_12_061844_tbl_hasil_panen', 1),
(8, '2025_05_20_122913_create_permission_tables', 1),
(9, '2025_05_20_145712_tbl_informasi', 1),
(10, '2025_05_22_121503_create_tbl_monitoring', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 5),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8),
(2, 'App\\Models\\User', 9),
(2, 'App\\Models\\User', 10),
(2, 'App\\Models\\User', 11),
(2, 'App\\Models\\User', 12),
(2, 'App\\Models\\User', 13),
(2, 'App\\Models\\User', 14),
(2, 'App\\Models\\User', 15),
(2, 'App\\Models\\User', 16);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2025-06-14 23:07:39', '2025-06-14 23:07:39'),
(2, 'Petani', 'web', '2025-06-14 23:07:39', '2025-06-14 23:07:39');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hasil_panen`
--

CREATE TABLE `tbl_hasil_panen` (
  `id_hasilpanen` bigint UNSIGNED NOT NULL,
  `kd_lahan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_komoditas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_penanaman` date NOT NULL,
  `tgl_panen` date NOT NULL,
  `foto_hasilpanen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_hasil_panen`
--

INSERT INTO `tbl_hasil_panen` (`id_hasilpanen`, `kd_lahan`, `jenis_komoditas`, `jumlah`, `satuan`, `tgl_penanaman`, `tgl_panen`, `foto_hasilpanen`, `created_at`, `updated_at`) VALUES
(1, 'ASPL01', 'Jagung', '50', 'kg', '2024-11-01', '2025-02-15', '1750081207_jagung.jpeg', '2025-06-16 06:40:07', '2025-06-16 06:40:07'),
(2, 'ASPL02', 'Bayam', '150', 'ikat', '2025-01-05', '2025-03-01', '1750081598_bayam.jpeg', '2025-06-16 06:46:38', '2025-06-16 06:46:38'),
(3, 'ASPL03', 'Padi', '1000', 'kg', '2024-10-01', '2025-01-20', '1750081688_padi.jpeg', '2025-06-16 06:48:08', '2025-06-16 06:48:08'),
(4, 'ASPL04', 'Pepaya', '250', 'kg', '2024-09-15', '2025-03-01', '1750081963_pepaya.jpeg', '2025-06-16 06:52:43', '2025-06-16 06:52:43');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_informasi`
--

CREATE TABLE `tbl_informasi` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `link_video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_informasi`
--

INSERT INTO `tbl_informasi` (`id`, `judul`, `deskripsi`, `link_video`, `created_at`, `updated_at`) VALUES
(1, 'Setiap Hari Panen Melimpah Dengan Konsep Pertanian Berkelanjutan | Kisah Petani Saga Farm', 'Berangkat dari keresahannya mengenai isu lingkungan di daerahnya membuat Putro Santoso Kurniawan memilih jalan menjadi petani organik sejak 2005.   Dengan berlatar belakang lulusan perikanan IPB, dan berbekal pengalaman dari Lembaga Swadaya Masyarakat (LSM). Hal ini membuat Putro Santoso Kurniawan berkeinginan membuat gerakan dengan membangun pertanian organik berkelanjutan di kebunnya yang dikenal dengan nama SAGA FARM.', 'https://youtu.be/qspFJQsifOQ?si=dzdQZkiL4tEA3lBN', '2025-06-16 07:16:43', '2025-07-18 19:50:43'),
(2, 'Cara petani Jerman selamatkan tanah demi ketahanan pangan | DW Dokumenter', 'Untuk waktu yang lama, keberlanjutan tanah hampir terabaikan. Selama bertahun-tahun, lapisan humus yang berharga semakin menipis. Petani di Brandenburg, Jerman jelas merasakan dampaknya di ladang berpasir mereka. Banyak yang kini mengambil langkah untuk mempersiapkan pertanian mereka untuk masa depan.  Tahun-tahun kekeringan, hujan lebat, dan gagal panen: kita semakin sadar  bagaimana dampak kondisi cuaca yang makin ekstrem. Mata pencaharian petani terancam, begitu juga kemampuan konsumen untuk membeli pangan.', 'https://youtu.be/N37qDBr6xdo?si=RJ7a7n3oi6Q0Ss5I', '2025-07-18 19:52:06', '2025-07-18 19:52:06'),
(3, 'Ramuan ini akan menyelamatkan pertanian Anda (JMS). kuliah jadam#3', 'JADAM sepenuhnya mengatasi tantangan teknis dan praktis pertanian organik. Buat Pestisida Alami Yang Sangat Kuat, masukan mikroba, dan pupuk Anda sendiri. JADAM bertujuan untuk menciptakan Revolusi Pertanian dengan pertanian Berbiaya Sangat-Rendah di dunia. Pertanian kita harus independen dari perusahaan monopoli komersial. PETANI harus mengambil INISIATIF dalam teknologi pertanian.', 'https://youtu.be/rqv3-MbogUA?si=RUoG7LflW1Lm2P8K', '2025-07-18 19:54:32', '2025-07-18 19:54:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lahan`
--

CREATE TABLE `tbl_lahan` (
  `id_lahan` bigint UNSIGNED NOT NULL,
  `kd_lahan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `luas_lahan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_lahan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_kepemilikan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_lahan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_lahan`
--

INSERT INTO `tbl_lahan` (`id_lahan`, `kd_lahan`, `user_id`, `luas_lahan`, `lokasi_lahan`, `status_kepemilikan`, `foto_lahan`, `created_at`, `updated_at`) VALUES
(2, 'ASPL01', 5, '0,350', 'Kebuyutan', 'Sewa', '1750004435_kl01.jpg', '2025-06-15 09:20:35', '2025-06-15 09:20:35'),
(3, 'ASPL02', 6, '0,350', 'Nambo', 'Milik Sendiri', '1750004551_kl02.jpg', '2025-06-15 09:22:31', '2025-06-15 09:22:31'),
(4, 'ASPL03', 7, '0,350', 'Nambo', 'Milik Sendiri', '1750004997_kl03.jpg', '2025-06-15 09:29:57', '2025-06-15 09:29:57'),
(5, 'ASPL04', 8, '0,350', 'Nambo', 'Milik Sendiri', '1750005064_kl04.jpg', '2025-06-15 09:31:04', '2025-06-15 09:31:04'),
(6, 'ASPL05', 9, '0,350', 'Nambo', 'Sewa', '1750005135_kl05.jpg', '2025-06-15 09:32:15', '2025-06-15 09:32:15'),
(7, 'ASPL06', 10, '0,500', 'Nambo', 'Sewa', '1750005217_kl06.jpg', '2025-06-15 09:33:37', '2025-06-15 09:33:37'),
(8, 'ASPL07', 11, '0,500', 'Nambo', 'Milik Sendiri', '1750005301_kl_07.jpg', '2025-06-15 09:35:01', '2025-06-15 09:35:01'),
(9, 'ASPL08', 12, '1,000', 'Kebuyutan', 'Milik Sendiri', '1750005384_kl08.jpg', '2025-06-15 09:36:25', '2025-06-15 09:36:25'),
(10, 'ASPL09', 13, '0,500', 'Nambo', 'Milik Sendiri', '1750005453_kl09.jpg', '2025-06-15 09:37:33', '2025-06-15 09:37:33'),
(11, 'ASPL10', 14, '1,000', 'Nambo', 'Sewa', '1750005512_kl10.jpg', '2025-06-15 09:38:32', '2025-06-15 09:38:32'),
(12, 'ASPL11', 15, '0,500', 'Kebuyutan', 'Milik Sendiri', '1750005574_kl11.jpg', '2025-06-15 09:39:34', '2025-06-15 09:39:34'),
(13, 'ASPL12', 16, '0,300', 'Kebuyutan', 'Sewa', '1750005621_kl12.jpg', '2025-06-15 09:40:21', '2025-06-15 09:40:21');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_monitoring`
--

CREATE TABLE `tbl_monitoring` (
  `id_monitoring` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `aktivitas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_tanaman` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_lahan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `luas_lahan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Dalam meter persegi',
  `suhu_udara` double(8,2) NOT NULL,
  `kelembapan_tanah` double(8,2) NOT NULL,
  `ph_tanah` double(8,2) NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `saran` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_monitoring`
--

INSERT INTO `tbl_monitoring` (`id_monitoring`, `tanggal`, `aktivitas`, `jenis_tanaman`, `lokasi_lahan`, `luas_lahan`, `suhu_udara`, `kelembapan_tanah`, `ph_tanah`, `catatan`, `saran`, `created_at`, `updated_at`) VALUES
(4, '2025-01-10', 'Penanaman', 'padi', 'Kebuyutan', '3.500', 28.00, 75.00, 6.50, 'Kondisi baik dan sesuai untuk padi', 'Lanjutkan pemantauan rutin, kondisi saat ini sudah optimal.', '2025-06-15 10:11:59', '2025-06-15 10:11:59'),
(5, '2025-01-15', 'Penanaman', 'jagung', 'Kebuyutan', '5.000', 30.00, 70.00, 6.30, 'Kondisi baik dan sesuai untuk jagung', 'Lanjutkan pemantauan rutin, kondisi saat ini sudah optimal.', '2025-06-15 10:12:57', '2025-06-15 10:12:57'),
(6, '2025-01-20', 'Penanaman', 'bayam', 'Nambo', '10.000', 27.00, 80.00, 6.60, 'Kelembapan tidak ideal untuk bayam', 'Kurangi penyiraman dan pastikan drainase lahan baik.', '2025-06-15 10:14:26', '2025-06-15 10:14:26'),
(7, '2025-02-05', 'Penyulaman', 'padi', 'Kebuyutan', '3.500', 29.00, 78.00, 6.60, 'pH tanah tidak ideal untuk padi', 'Gunakan belerang untuk menurunkan pH tanah.', '2025-06-15 10:15:29', '2025-06-15 10:15:29'),
(8, '2025-02-10', 'Penyulaman', 'jagung', 'Kebuyutan', '5.000', 31.00, 69.00, 6.40, 'Kondisi baik dan sesuai untuk jagung', 'Lanjutkan pemantauan rutin, kondisi saat ini sudah optimal.', '2025-06-15 10:18:42', '2025-06-15 10:18:42'),
(9, '2025-02-15', 'Penyulaman', 'bayam', 'Nambo', '10.000', 28.00, 82.00, 6.70, 'Kelembapan tidak ideal untuk bayam', 'Kurangi penyiraman dan pastikan drainase lahan baik.', '2025-06-15 10:19:26', '2025-06-15 10:19:26'),
(10, '2025-03-10', 'Pemupukan', 'padi', 'Kebuyutan', '3.500', 30.00, 77.00, 6.50, 'Kondisi baik dan sesuai untuk padi', 'Lanjutkan pemantauan rutin, kondisi saat ini sudah optimal.', '2025-06-15 10:20:03', '2025-06-15 10:20:03'),
(11, '2025-03-15', 'Pemupukan', 'jagung', 'Kebuyutan', '5.000', 32.00, 68.00, 6.20, 'Kondisi baik dan sesuai untuk jagung', 'Lanjutkan pemantauan rutin, kondisi saat ini sudah optimal.', '2025-06-15 10:20:54', '2025-06-15 10:20:54'),
(12, '2025-03-20', 'Pemupukan', 'bayam', 'Nambo', '10.000', 29.00, 81.00, 6.90, 'Kelembapan tidak ideal untuk bayam', 'Kurangi penyiraman dan pastikan drainase lahan baik.', '2025-06-15 10:21:52', '2025-06-15 10:21:52'),
(13, '2025-04-01', 'Penyiraman', 'padi', 'Kebuyutan', '3.500', 27.00, 85.00, 6.60, 'pH tanah tidak ideal untuk padi', 'Gunakan belerang untuk menurunkan pH tanah.', '2025-06-15 10:22:33', '2025-06-15 10:22:33');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengaduan`
--

CREATE TABLE `tbl_pengaduan` (
  `id_pengaduan` int NOT NULL,
  `tgl_pengaduan` date NOT NULL,
  `nm_pengirim` varchar(125) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_pengaduan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_lahan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_pendukung` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_tanggapan` varchar(125) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pengaduan`
--

INSERT INTO `tbl_pengaduan` (`id_pengaduan`, `tgl_pengaduan`, `nm_pengirim`, `isi_pengaduan`, `lokasi_lahan`, `foto_pendukung`, `status_tanggapan`, `created_at`, `updated_at`) VALUES
(4, '2025-07-18', 'Adek Sukarya', 'Irigasi Tersumbat', 'Kebuyutan', '1752896296_Irigasi Tersumbat.webp', 'Menunggu', '2025-07-18 20:38:16', '2025-08-17 21:52:47');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_petani`
--

CREATE TABLE `tbl_petani` (
  `id_petani` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `kd_petani` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_petani` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kel_petani` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_petani`
--

INSERT INTO `tbl_petani` (`id_petani`, `user_id`, `kd_petani`, `foto_petani`, `gender`, `alamat`, `no_hp`, `kel_petani`, `created_at`, `updated_at`) VALUES
(2, 5, 'ASPPTN001', '1750000619_adek surya.jpg', 'Laki-laki', 'Blok Kepudang RT/RW 007/003 Kedungdawa Kedawung', '081234567890', 'Kebuyutan', '2025-06-15 08:13:26', '2025-06-15 08:16:59'),
(3, 6, 'ASPPTN002', '1750000583_anija.jpg', 'Perempuan', 'Blok Nambo Kr. Anyar RT/RW 005/001 Astapada', '081398761234', 'Nambo', '2025-06-15 08:16:23', '2025-06-15 08:16:23'),
(4, 7, 'ASPPTN003', '1750000713_asima.jpg', 'Perempuan', 'Blok Nambo Kulon RT/RW 004/001 Astapada', '082123456789', 'Nambo', '2025-06-15 08:18:33', '2025-06-15 08:18:33'),
(5, 8, 'ASPPTN004', '1750000803_asminah.jpg', 'Perempuan', 'Blok Nambo Kr. Anyar RT/RW 004/001 Astapada', '082267894321', 'Nambo', '2025-06-15 08:20:04', '2025-06-15 08:20:04'),
(6, 9, 'ASPPTN005', '1750000882_atino.jpg', 'Laki-laki', 'Blok Nambo Wetan RT/RW 002/001 Astapada', '085211112222', 'Nambo', '2025-06-15 08:21:22', '2025-06-15 08:21:22'),
(7, 10, 'ASPPTN006', '1750000957_dakila.jpg', 'Laki-laki', 'Blok Nambo Kidul RT/RW 001/001 Astapada', '085333334444', 'Nambo', '2025-06-15 08:22:38', '2025-06-15 08:22:38'),
(8, 11, 'ASPPTN007', '1750001088_Damiro.jpg', 'Laki-laki', 'Blok Masjid RT/RW 010/003 Palir', '081999990000', 'Kebuyutan', '2025-06-15 08:24:48', '2025-06-15 08:24:48'),
(9, 12, 'ASPPTN008', '1750001180_hasan.jpg', 'Laki-laki', 'Blok Kepudang RT/RW 007/003 Kedungdawa Kedawung', '087712345678', 'Kebuyutan', '2025-06-15 08:26:20', '2025-06-15 08:26:20'),
(10, 13, 'ASPPTN009', '1750001267_kadari.jpg', 'Laki-laki', 'Blok Nambo Kulon RT/RW 004/001 Astapada', '088298765432', 'Nambo', '2025-06-15 08:27:48', '2025-06-15 08:27:48'),
(11, 14, 'ASPPTN010', '1750001355_kadmi.jpg', 'Laki-laki', 'Blok Nambo Siwedi RT/RW 002/002 Astapada', '089665432109', 'Nambo', '2025-06-15 08:29:15', '2025-06-15 08:29:15'),
(12, 15, 'ASPPTN011', '1750001434_juki.jpg', 'Laki-laki', 'Blok Kavling RT/RW 006/003 Astapada', '081200001111', 'Kebuyutan', '2025-06-15 08:30:34', '2025-06-15 08:30:34'),
(13, 16, 'ASPPTN012', '1750001532_kamira.jpg', 'Laki-laki', 'Blok Nambo Wetan RT/RW 002/001 Astapada', '081322223333', 'Nambo', '2025-06-15 08:32:12', '2025-06-15 08:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'sunasa', 'sunasa@gmail.com', NULL, '$2y$10$LyVrXCy6p3d8pAtOAgQMz.R/WzcSwyJVJlQ1hGHWSWvZ1xOSN.AYS', NULL, '2025-06-14 23:07:40', '2025-06-14 23:07:40'),
(5, 'Adek Sukarya', 'adeksukarya@gmail.com', NULL, '$2y$10$HzD9eDQ5NgGb3tTB6HvlauTiAXAopMmMZvBZdQxSppwFroNSM1Oym', NULL, '2025-06-15 08:13:26', '2025-06-15 08:13:26'),
(6, 'Anija', 'anija@gmail.com', NULL, '$2y$10$gS/J36UjCM7w1MXgfIyrkO0tkX7wOwUB49VjYJyyI4i0dPXQ3fvaq', NULL, '2025-06-15 08:16:23', '2025-06-15 08:16:23'),
(7, 'Asima', 'asima@gmail.com', NULL, '$2y$10$DbebOXRSfYwKdxVNBQFTAuQUyvkTTuFeIgC9lzB4Tlni94nmtidhe', NULL, '2025-06-15 08:18:33', '2025-06-15 08:18:33'),
(8, 'Asminah', 'asminah@gmail.com', NULL, '$2y$10$ElN7wUCSdYVh5SOa88KRxOO/L6bk9xGcxdFyZVVjr0vNjDY4HDp1S', NULL, '2025-06-15 08:20:04', '2025-06-15 08:20:04'),
(9, 'Atino', 'atino@gmail.com', NULL, '$2y$10$vchZItCFqjr6EdOSMPHXg.1h/j8v7wt7Gu15W6arcFVXoFEv1p0/G', NULL, '2025-06-15 08:21:22', '2025-06-15 08:21:22'),
(10, 'Dakila', 'dakila@gmail.com', NULL, '$2y$10$ugl015CFF/bgHvHFSNlbbeX6drIzcc4Qtk2mpbBkvL2Lal8c.TaMa', NULL, '2025-06-15 08:22:38', '2025-06-15 08:22:38'),
(11, 'Damira', 'damira@gmail.com', NULL, '$2y$10$NQFKy/vhCn/5ZY9RjChlPeu7kHe4EK46sKoXPbK2i90T.Bo5GX5iS', NULL, '2025-06-15 08:24:48', '2025-06-15 08:24:48'),
(12, 'Hasan', 'Hasan@gmail.com', NULL, '$2y$10$nR7Zr5DXWGMWAYSzWNtPr.F2yopfj27jFnFLB2yH2jMFZj9x/sS4.', NULL, '2025-06-15 08:26:20', '2025-06-15 08:26:20'),
(13, 'Kadari', 'kadari@gmail.com', NULL, '$2y$10$qw9n.ATDq2WTymqNB6NVH.7Dse3i.gSctFAufvq6aXRo9CUPSRrYu', NULL, '2025-06-15 08:27:48', '2025-06-15 08:27:48'),
(14, 'Kadmi', 'kadmi@gmail.com', NULL, '$2y$10$pIOqgGWPGPoW0BvwkPbhEublsLB7UDvYn7V13RF39mxlATwfHpa6W', NULL, '2025-06-15 08:29:15', '2025-06-15 08:29:15'),
(15, 'Juki', 'juk@gmail.com', NULL, '$2y$10$GpyqO2XiDKY0UNMOkPkgvuBt35sNkF5ChbofmrN5fEOEI/NmC7iMC', NULL, '2025-06-15 08:30:34', '2025-06-15 08:30:34'),
(16, 'Kamira Hadiwijaya', 'kamirahadi@gmail.com', NULL, '$2y$10$fjmsa7Ol2JmEF5YRIHLF9epDblvmq9jQiQfoYf2MeSGhuxlMX6.Cq', NULL, '2025-06-15 08:32:12', '2025-06-15 08:32:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `tbl_hasil_panen`
--
ALTER TABLE `tbl_hasil_panen`
  ADD PRIMARY KEY (`id_hasilpanen`);

--
-- Indexes for table `tbl_informasi`
--
ALTER TABLE `tbl_informasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_lahan`
--
ALTER TABLE `tbl_lahan`
  ADD PRIMARY KEY (`id_lahan`),
  ADD KEY `tbl_lahan_user_id_foreign` (`user_id`);

--
-- Indexes for table `tbl_monitoring`
--
ALTER TABLE `tbl_monitoring`
  ADD PRIMARY KEY (`id_monitoring`);

--
-- Indexes for table `tbl_pengaduan`
--
ALTER TABLE `tbl_pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`);

--
-- Indexes for table `tbl_petani`
--
ALTER TABLE `tbl_petani`
  ADD PRIMARY KEY (`id_petani`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_hasil_panen`
--
ALTER TABLE `tbl_hasil_panen`
  MODIFY `id_hasilpanen` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_informasi`
--
ALTER TABLE `tbl_informasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_lahan`
--
ALTER TABLE `tbl_lahan`
  MODIFY `id_lahan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_monitoring`
--
ALTER TABLE `tbl_monitoring`
  MODIFY `id_monitoring` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_pengaduan`
--
ALTER TABLE `tbl_pengaduan`
  MODIFY `id_pengaduan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_petani`
--
ALTER TABLE `tbl_petani`
  MODIFY `id_petani` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_lahan`
--
ALTER TABLE `tbl_lahan`
  ADD CONSTRAINT `tbl_lahan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
