-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 22, 2026 at 04:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbinventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lokasi_barang_id` bigint(20) UNSIGNED NOT NULL,
  `perolehan_barang_id` bigint(20) UNSIGNED NOT NULL,
  `harga` decimal(15,2) DEFAULT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tahun_perolehan` year(4) NOT NULL,
  `kondisi` varchar(255) NOT NULL,
  `catatan` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `lokasi_barang_id`, `perolehan_barang_id`, `harga`, `kode_barang`, `nama`, `gambar`, `tahun_perolehan`, `kondisi`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 500000.00, 'MJ001', 'MEJA', 'barang/x2rDzPtRW3JhFoUrMYIzD4xyaDxZQ1peaZqIIEps.jpg', '2024', 'Baik', NULL, '2026-01-04 08:18:00', '2026-01-04 08:18:00'),
(2, 1, 1, 100000.00, 'kr0001', 'KURSI', 'barang/73wc5B75asqosevGt5GXlFs3UODIfFngrmiQrWY3.jpg', '2022', 'Baik', NULL, '2026-01-09 00:21:13', '2026-01-09 00:21:51'),
(3, 2, 1, 10000.00, 'kr0002', 'KURSI', 'barang/F4gKdgztjWAacSODcWBOKuyr0nvNtDssAl4GV5W6.jpg', '2026', 'Baik', NULL, '2026-01-09 00:23:25', '2026-01-09 00:23:25'),
(4, 1, 1, 5000000.00, 'km0001', 'KOMPUTER', 'barang/UD3EkqG397ldh5BtHTv7oOA1NQyAoNyasjRDUJ7v.jpg', '2022', 'Baik', NULL, '2026-01-09 00:54:39', '2026-01-09 00:54:39'),
(5, 1, 1, 100000.00, 'mj1981', 'tests', 'barang/ymC4OjBg4joPPutiL7J9A1zeOhtnZWR7wh6VCZpg.png', '2021', 'Baik', NULL, '2026-04-22 00:17:03', '2026-04-22 01:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@gmail.com|127.0.0.1', 'i:1;', 1776842011),
('laravel-cache-admin@gmail.com|127.0.0.1:timer', 'i:1776842011;', 1776842011),
('laravel-cache-raihan@gmail.com|127.0.0.1', 'i:1;', 1776841951),
('laravel-cache-raihan@gmail.com|127.0.0.1:timer', 'i:1776841951;', 1776841951);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `jobs`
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
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_barang`
--

CREATE TABLE `lokasi_barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lokasi_barang`
--

INSERT INTO `lokasi_barang` (`id`, `nama`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'LAB 101', 'LAB 101', '2025-12-22 15:48:53', '2025-12-22 15:48:53'),
(2, 'LAB 102', NULL, '2025-12-22 21:02:34', '2025-12-22 21:02:34'),
(3, 'LAB 103', NULL, '2025-12-22 21:02:43', '2025-12-22 21:02:43'),
(4, 'LAB 104', NULL, '2025-12-22 21:02:51', '2025-12-22 21:02:59'),
(5, 'LAB 105', NULL, '2025-12-22 21:03:11', '2025-12-22 21:03:11'),
(6, 'LAB 106', NULL, '2025-12-22 21:03:20', '2025-12-22 21:03:20'),
(7, 'LAB 107', NULL, '2025-12-22 21:03:33', '2025-12-22 21:03:33'),
(8, 'LAB 108', NULL, '2025-12-22 21:03:38', '2025-12-22 21:03:38'),
(9, 'LAB 109', NULL, '2025-12-22 21:03:42', '2025-12-22 21:03:42'),
(10, 'LAB 110', NULL, '2025-12-22 21:03:47', '2025-12-22 21:03:47'),
(11, 'LAB 111', NULL, '2025-12-22 21:03:55', '2025-12-22 21:03:55'),
(12, 'LAB 112', NULL, '2025-12-22 21:04:07', '2025-12-22 21:04:07'),
(13, 'LAB 113', NULL, '2025-12-22 21:04:13', '2025-12-22 21:04:13'),
(14, 'LAB 114', NULL, '2025-12-22 21:04:17', '2025-12-22 21:04:17'),
(15, 'LAB 115', NULL, '2025-12-22 21:04:21', '2025-12-22 21:04:21'),
(16, 'LAB 116', NULL, '2025-12-22 21:04:26', '2025-12-22 21:04:26');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_03_080758_create_lokasi_barang_table', 1),
(5, '2025_10_03_080827_create_perolehan_barang_table', 1),
(6, '2025_10_03_080852_create_barang_table', 1),
(7, '2025_10_10_083405_change_kondisi_column_in_barang_table', 1),
(8, '2025_10_28_140519_add_harga_to_barang_table', 1),
(9, '2025_10_30_091423_change_kondisi_column_in_barang_table', 1),
(10, '2025_12_22_154837_add_gambar_to_jenis_barang_table', 1),
(11, '2025_12_22_160743_drop_jumlah_from_barang_table', 1),
(12, '2025_12_22_161043_drop_harga_total_from_barang_table', 1),
(13, '2025_12_22_161138_drop_harga_per_unit_from_barang_table', 1),
(14, '2025_12_22_223128_add_role_and_ruangan_to_users_table', 1),
(15, '2025_12_22_224459_add_role_and_lokasi_barang_id_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perolehan_barang`
--

CREATE TABLE `perolehan_barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perolehan_barang`
--

INSERT INTO `perolehan_barang` (`id`, `nama`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'APBN', 'APBN', '2025-12-22 21:04:35', '2025-12-22 21:04:35');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('bEMiXnnzrXZgigNRFyfnNZKSiVWH3WfMvp1v7uod', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.116.0 Chrome/142.0.7444.265 Electron/39.8.7 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQ29xOEptQjIySWN1M2oyNE5oZHNlM1pkMUF2V2hQT1loM2Zyemx5TyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjgxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvc3RvcmFnZS9iYXJhbmcveGlzdEZnZEVnMGVoM1lSd0xpNUg4Zjk3eGtzeTJYYUNUTnh2cTRiTC5wbmciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1776842420),
('CfKAPJU3bq9qnDZdEHj6itNPuB1q3E1r6OAMahjS', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiT1FTck9tWjhSMDRGeEswVWJNMm5aWGpSU3lWQXV5Q1l6MUk3UWZ2VSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9iYXJhbmciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0O30=', 1776846943);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'staf',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `lokasi_barang_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `lokasi_barang_id`) VALUES
(1, 'Admin Inventaris', 'inventaris@gmail.com', NULL, '$2y$12$GeDaylLT40X77.AkjZRioOjhHpFImKocuENEGhKaidoN4sWVZk3Jq', 'admin', NULL, '2025-12-22 15:45:37', '2025-12-24 08:38:16', NULL),
(4, 'Staf LAB 101', 'staf1@gmail.com', NULL, '$2y$12$Y571Z85aCFEKc2U4iR7paOf72g0JvB7uyKzU11xwyw3bnGWTh9VCq', 'staf', NULL, '2025-12-22 15:48:57', '2025-12-24 08:38:16', 1),
(5, 'Staf LAB 102', 'staf2@gmail.com', NULL, '$2y$12$jK3SrMpvG.7KCzBr5pN7sOex5gfNNYd3S8pC90oVxMoPoHMD6Vq9m', 'staf', NULL, '2025-12-24 08:38:16', '2025-12-24 08:38:16', 2),
(6, 'Staf LAB 103', 'staf3@gmail.com', NULL, '$2y$12$cEuJFPTcuyx0WCReirGvoO53DcQrmQ.WeMPnUHxq9JD4QQoGupbeK', 'staf', NULL, '2025-12-24 08:38:17', '2025-12-24 08:38:17', 3),
(7, 'Staf LAB 104', 'staf4@gmail.com', NULL, '$2y$12$uswMSJJ4mbknR86x/g4l7ORGFdCRRSuECjlQrVDufNt2TgWb7aBhe', 'staf', NULL, '2025-12-24 08:38:17', '2025-12-24 08:38:17', 4),
(8, 'Staf LAB 105', 'staf5@gmail.com', NULL, '$2y$12$P8GtMfxDYQtB9mFSQdM8luCwE5wWYypOXd6CrxNHpjVnVgE0HAcCu', 'staf', NULL, '2025-12-24 08:38:17', '2025-12-24 08:38:17', 5),
(9, 'Staf LAB 106', 'staf6@gmail.com', NULL, '$2y$12$cprsoARTrKymSBxvjqKZ/u3XVgGfhQ3EAjyMTCMNaBgi9AjgWCgZ.', 'staf', NULL, '2025-12-24 08:38:17', '2025-12-24 08:38:17', 6),
(10, 'Staf LAB 107', 'staf7@gmail.com', NULL, '$2y$12$BVCoMLeXpVXTMdx/3GByMemm5LnZU.NZhwqHcbgqT3OavqR3R/VLi', 'staf', NULL, '2025-12-24 08:38:17', '2025-12-24 08:38:17', 7),
(11, 'Staf LAB 108', 'staf8@gmail.com', NULL, '$2y$12$pyFLlyLw5CrcT40JovNYDO8fV7WQnIGXv4pB8bayCLtTY.dtJJuEG', 'staf', NULL, '2025-12-24 08:38:18', '2025-12-24 08:38:18', 8),
(12, 'Staf LAB 109', 'staf9@gmail.com', NULL, '$2y$12$p5VzlVdgxU5cNuE.Y0cAbOdlDyjviIy5kkVB2fKUal8sle8FWJYui', 'staf', NULL, '2025-12-24 08:38:18', '2025-12-24 08:38:18', 9),
(13, 'Staf LAB 110', 'staf10@gmail.com', NULL, '$2y$12$0Cei1DQsO7MrrRsfGiLqQu./kRXI4JurDSdRTxeMtdog8zEs52Gv2', 'staf', NULL, '2025-12-24 08:38:18', '2025-12-24 08:38:18', 10),
(14, 'Staf LAB 111', 'staf11@gmail.com', NULL, '$2y$12$g8uPTi7mzd4Cko7sxqG1UOvnyseKD5rolpSQb6hBydKmYSjvkP4HC', 'staf', NULL, '2025-12-24 08:38:18', '2025-12-24 08:38:18', 11),
(15, 'Staf LAB 112', 'staf12@gmail.com', NULL, '$2y$12$37Q7yBttGwnw6kqvW0LO9eDPYzLtuFJ0bhXC7ifu15ilzrsr9CsKa', 'staf', NULL, '2025-12-24 08:38:18', '2025-12-24 08:38:18', 12),
(16, 'Staf LAB 113', 'staf13@gmail.com', NULL, '$2y$12$Vg.SgJtSJjXOIr.9Q2YVa.BTsu7/XSJY3s16n0zuAf5FDdy6P.b16', 'staf', NULL, '2025-12-24 08:38:19', '2025-12-24 08:38:19', 13),
(17, 'Staf LAB 114', 'staf14@gmail.com', NULL, '$2y$12$WQPQeLROc1A189xgpnY02ObKVd4BTx3ByFJ6/KO.m1uoM07hWoPm2', 'staf', NULL, '2025-12-24 08:38:19', '2025-12-24 08:38:19', 14),
(18, 'Staf LAB 115', 'staf15@gmail.com', NULL, '$2y$12$0PyQis5jjx6KC3AZeupLAO4djg9Eydc6gUppxPvh5SNVtxdml/Ccy', 'staf', NULL, '2025-12-24 08:38:19', '2025-12-24 08:38:19', 15),
(19, 'Staf LAB 116', 'staf16@gmail.com', NULL, '$2y$12$FTSl.ruoBv.Sml8KA1CeOu/JN8F1mXNz4NJdzW5Ac.9uUlaJoj11e', 'staf', NULL, '2025-12-24 08:38:19', '2025-12-24 08:38:19', 16);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_kode_barang_unique` (`kode_barang`),
  ADD KEY `barang_lokasi_barang_id_foreign` (`lokasi_barang_id`),
  ADD KEY `barang_perolehan_barang_id_foreign` (`perolehan_barang_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi_barang`
--
ALTER TABLE `lokasi_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `perolehan_barang`
--
ALTER TABLE `perolehan_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_lokasi_barang_id_foreign` (`lokasi_barang_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lokasi_barang`
--
ALTER TABLE `lokasi_barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `perolehan_barang`
--
ALTER TABLE `perolehan_barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_lokasi_barang_id_foreign` FOREIGN KEY (`lokasi_barang_id`) REFERENCES `lokasi_barang` (`id`),
  ADD CONSTRAINT `barang_perolehan_barang_id_foreign` FOREIGN KEY (`perolehan_barang_id`) REFERENCES `perolehan_barang` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_lokasi_barang_id_foreign` FOREIGN KEY (`lokasi_barang_id`) REFERENCES `lokasi_barang` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
