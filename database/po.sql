-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 22, 2026 at 11:24 PM
-- Server version: 8.0.46-0ubuntu0.22.04.6
-- PHP Version: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `po`
--

-- --------------------------------------------------------

--
-- Table structure for table `armada`
--

CREATE TABLE `armada` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nopol` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `divisi`
--

CREATE TABLE `divisi` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `divisi`
--

INSERT INTO `divisi` (`id`, `perusahaan_id`, `nama`, `created_at`, `updated_at`) VALUES
('01mabxxd3rr8fnxqh5td9xvffe', '01mabxxd3jb3h19ns9kkn15g7y', 'Owner', '2026-12-21 02:11:24', '2026-12-21 02:11:24'),
('01macmvmd2fx16rjevyyw77p0n', '01mabxxd3jb3h19ns9kkn15g7y', 'manajemen', '2026-12-21 08:52:23', '2026-12-21 08:52:23'),
('01maf80c0e8xz3zst1zn973zwa', '01mabxxd3jb3h19ns9kkn15g7y', 'kru', '2026-12-22 09:05:30', '2026-12-22 09:05:30'),
('01mafzdtfm5n9613t6sc61vnqh', '01mabxxd3jb3h19ns9kkn15g7y', 'office', '2026-12-22 15:54:48', '2026-12-22 15:54:48');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `divisi_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id`, `divisi_id`, `nama`, `created_at`, `updated_at`) VALUES
('01mabxxd3xmzwj2e1v862b1p0k', '01mabxxd3rr8fnxqh5td9xvffe', 'Owner', '2026-12-21 02:11:24', '2026-12-21 02:11:24');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trayek_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `armada_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `pemasukan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terjadwal',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_operasional_jalan`
--

CREATE TABLE `kategori_operasional_jalan` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kru`
--

CREATE TABLE `kru` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sdm_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '2026_09_06_053201_perusahaan', 1),
(2, '2026_09_06_053202_divisi', 1),
(3, '2026_09_06_053203_jabatan', 1),
(4, '2026_09_06_053204_sdm', 1),
(5, '2026_09_06_053205_users', 1),
(6, '2026_09_06_053310_armada', 1),
(7, '2026_09_06_053332_kategori_operasional_jalan', 1),
(8, '2026_09_06_053417_trayek', 1),
(9, '2026_09_06_053421_rute', 1),
(10, '2026_09_06_053425_tarif', 1),
(11, '2026_09_06_053441_jadwal', 1),
(12, '2026_09_06_053450_operasional_jalan', 1),
(13, '2026_09_06_053455_kru', 1),
(14, '2026_09_06_060916_ritase', 1),
(15, '2026_09_06_060917_tiket', 1),
(16, '2026_09_06_063518_setor', 1),
(17, '2026_09_10_163533_create_sessions_table', 1),
(18, '2026_09_12_065523_create_cache_table', 1),
(19, '2026_09_12_114928_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `operasional_jalan`
--

CREATE TABLE `operasional_jalan` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `keperluan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perusahaan`
--

CREATE TABLE `perusahaan` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perusahaan`
--

INSERT INTO `perusahaan` (`id`, `nama`, `alamat`, `telepon`, `created_at`, `updated_at`) VALUES
('01m2b7h8k4nv43ks0266yw4www', 'po lala', 'ngawi', '081217084964', '2026-09-12 09:34:43', '2026-09-12 09:34:43'),
('01m2b7kh9ka6xqh7yhy91c7nq0', 'po dipsy', 'surabaya', '089098123756', '2026-09-12 09:35:57', '2026-09-12 09:35:57'),
('01mabx3gfvp76b6x28awsf2ppy', 'po maju jaya abadi', 'ngawi', '089123781091', '2026-12-21 01:57:16', '2026-12-21 01:57:16'),
('01mabxxd3jb3h19ns9kkn15g7y', 'po maju jaya abadi', 'ngawi', '089781261238', '2026-12-21 02:11:24', '2026-12-21 02:11:24');

-- --------------------------------------------------------

--
-- Table structure for table `ritase`
--

CREATE TABLE `ritase` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rit` int NOT NULL,
  `pemasukan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rute`
--

CREATE TABLE `rute` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trayek_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_urut` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdm`
--

CREATE TABLE `sdm` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_id` char(26) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sdm`
--

INSERT INTO `sdm` (`id`, `jabatan_id`, `nama`, `created_at`, `updated_at`) VALUES
('01mabxxd42dvv4dkq5vwz4219y', '01mabxxd3xmzwj2e1v862b1p0k', 'yusuf eka w', '2026-12-21 02:11:24', '2026-12-21 02:11:24');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` char(26) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('mJRXjJKpuNyUlLtsKhI3UiX35sRFfxXg3xYGdJDC', '01mabxxdmv54dtnypdghkxc6q7', '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:154.0) Gecko/20100101 Firefox/154.0', 'eyJfdG9rZW4iOiIxYUk0YWVYQU1va0hPcVdqS1NENjMwT2Jxb2RBRmsxWWFNcWR3bkFyIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL29yZ2FuaXNhc2kifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9vcmdhbmlzYXNpIiwicm91dGUiOiJvcmdhbmlzYXNpIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOiIwMW1hYnh4ZG12NTRkdG55cGRnaGt4YzZxNyJ9', 1797955950);

-- --------------------------------------------------------

--
-- Table structure for table `setor`
--

CREATE TABLE `setor` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerima` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `pemasukan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `pengeluaran` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tarif`
--

CREATE TABLE `tarif` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trayek_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tiket`
--

CREATE TABLE `tiket` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ritase_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `pembayaran` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trayek`
--

CREATE TABLE `trayek` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `sdm_id` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `email_verified_at`, `sdm_id`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
('01mabxxdmv54dtnypdghkxc6q7', 'yusuf.eka001@gmail.com', '$2y$12$fVCOA5a89hROZx4fOz12BO9NVosHycXrv/Y8S..Z4jgxoLuGQVFEW', NULL, '01mabxxd42dvv4dkq5vwz4219y', 'superadmin', NULL, '2026-12-21 02:11:25', '2026-12-21 02:11:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `armada`
--
ALTER TABLE `armada`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `armada_nopol_unique` (`nopol`),
  ADD KEY `armada_perusahaan_id_foreign` (`perusahaan_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `divisi_perusahaan_id_foreign` (`perusahaan_id`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jabatan_divisi_id_foreign` (`divisi_id`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwal_trayek_id_foreign` (`trayek_id`),
  ADD KEY `jadwal_armada_id_foreign` (`armada_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `kategori_operasional_jalan`
--
ALTER TABLE `kategori_operasional_jalan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_operasional_jalan_perusahaan_id_foreign` (`perusahaan_id`);

--
-- Indexes for table `kru`
--
ALTER TABLE `kru`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kru_jadwal_id_foreign` (`jadwal_id`),
  ADD KEY `kru_sdm_id_foreign` (`sdm_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `operasional_jalan`
--
ALTER TABLE `operasional_jalan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `operasional_jalan_jadwal_id_foreign` (`jadwal_id`),
  ADD KEY `operasional_jalan_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `perusahaan`
--
ALTER TABLE `perusahaan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ritase`
--
ALTER TABLE `ritase`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ritase_jadwal_id_foreign` (`jadwal_id`);

--
-- Indexes for table `rute`
--
ALTER TABLE `rute`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rute_trayek_id_foreign` (`trayek_id`);

--
-- Indexes for table `sdm`
--
ALTER TABLE `sdm`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sdm_jabatan_id_foreign` (`jabatan_id`) USING BTREE;

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `setor`
--
ALTER TABLE `setor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `setor_jadwal_id_foreign` (`jadwal_id`),
  ADD KEY `setor_penerima_foreign` (`penerima`);

--
-- Indexes for table `tarif`
--
ALTER TABLE `tarif`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tarif_trayek_id_foreign` (`trayek_id`),
  ADD KEY `tarif_asal_foreign` (`asal`),
  ADD KEY `tarif_tujuan_foreign` (`tujuan`);

--
-- Indexes for table `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tiket_ritase_id_foreign` (`ritase_id`);

--
-- Indexes for table `trayek`
--
ALTER TABLE `trayek`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trayek_perusahaan_id_foreign` (`perusahaan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_sdm_id_foreign` (`sdm_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `armada`
--
ALTER TABLE `armada`
  ADD CONSTRAINT `armada_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `divisi`
--
ALTER TABLE `divisi`
  ADD CONSTRAINT `divisi_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD CONSTRAINT `jabatan_divisi_id_foreign` FOREIGN KEY (`divisi_id`) REFERENCES `divisi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_armada_id_foreign` FOREIGN KEY (`armada_id`) REFERENCES `armada` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_trayek_id_foreign` FOREIGN KEY (`trayek_id`) REFERENCES `trayek` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kategori_operasional_jalan`
--
ALTER TABLE `kategori_operasional_jalan`
  ADD CONSTRAINT `kategori_operasional_jalan_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kru`
--
ALTER TABLE `kru`
  ADD CONSTRAINT `kru_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kru_sdm_id_foreign` FOREIGN KEY (`sdm_id`) REFERENCES `sdm` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `operasional_jalan`
--
ALTER TABLE `operasional_jalan`
  ADD CONSTRAINT `operasional_jalan_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `operasional_jalan_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_operasional_jalan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ritase`
--
ALTER TABLE `ritase`
  ADD CONSTRAINT `ritase_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rute`
--
ALTER TABLE `rute`
  ADD CONSTRAINT `rute_trayek_id_foreign` FOREIGN KEY (`trayek_id`) REFERENCES `trayek` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sdm`
--
ALTER TABLE `sdm`
  ADD CONSTRAINT `sdm_jabatan_id_foreign` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatan` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `setor`
--
ALTER TABLE `setor`
  ADD CONSTRAINT `setor_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `setor_penerima_foreign` FOREIGN KEY (`penerima`) REFERENCES `sdm` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tarif`
--
ALTER TABLE `tarif`
  ADD CONSTRAINT `tarif_asal_foreign` FOREIGN KEY (`asal`) REFERENCES `rute` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tarif_trayek_id_foreign` FOREIGN KEY (`trayek_id`) REFERENCES `trayek` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tarif_tujuan_foreign` FOREIGN KEY (`tujuan`) REFERENCES `rute` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tiket`
--
ALTER TABLE `tiket`
  ADD CONSTRAINT `tiket_ritase_id_foreign` FOREIGN KEY (`ritase_id`) REFERENCES `ritase` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trayek`
--
ALTER TABLE `trayek`
  ADD CONSTRAINT `trayek_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_sdm_id_foreign` FOREIGN KEY (`sdm_id`) REFERENCES `sdm` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
