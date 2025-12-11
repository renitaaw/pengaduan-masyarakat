-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2025 at 04:19 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aduan`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Pelayanan', 'pelayanan', '2023-09-09 12:01:17', '2023-09-09 12:01:17'),
(2, 'Infrastruktur', 'infrastruktur', '2023-09-09 12:01:17', '2023-09-09 12:01:17'),
(5, 'Lingkungan', 'lingkungan', '2025-06-12 12:57:39', '2025-06-12 12:57:39'),
(6, 'Sosial', 'sosial', '2025-06-12 12:57:39', '2025-06-12 12:57:39');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(20) UNSIGNED NOT NULL,
  `post_id` int(20) UNSIGNED NOT NULL,
  `user_id` int(20) UNSIGNED NOT NULL,
  `comments` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeris`
--

CREATE TABLE `galeris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galeris`
--

INSERT INTO `galeris` (`id`, `foto`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'galeri/kEnyAfDoAowNhzjrliZiwe0rgrt9Rxh7KCkRlBUJ.jpg', '08/08/25 - Bantuan Sembako Kepada Warga Kurang Mampu', '2025-05-29 20:18:39', '2025-06-24 01:04:20'),
(2, 'galeri/ljHZp60MSL9LgjwxrIL2fUsNan7OeunFk7NMX0Ad.jpg', '10/10/25 - Perbaikan Jalan Berlubang Dusun Tampung', '2025-05-29 20:43:01', '2025-06-24 01:02:51'),
(6, 'galeri/E2IS0EX97AuPvpIfStEkjNAd8fKqpMYRYwn3NqHh.jpg', '13/06/25 - Pengaspalan Jalan Ngepreng', '2025-06-09 00:51:27', '2025-06-24 01:01:08'),
(7, 'galeri/K36RJ829l0kezW3FkRsMZId6gK15u7rN0H8i4YcM.jpg', '17/06/25 - Pembersihan Sampah Sungai Wonosalam', '2025-06-12 14:47:52', '2025-06-24 01:00:20');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_02_09_002532_create_posts_table', 1),
(6, '2023_02_11_135750_create_statuses_table', 1),
(7, '2023_02_16_164511_create_comments_table', 1),
(8, '2023_03_01_043714_create_categories_table', 1),
(9, '2025_05_29_083235_create_galeris_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(20) UNSIGNED NOT NULL,
  `status_id` int(20) UNSIGNED DEFAULT NULL,
  `user_id` int(20) UNSIGNED NOT NULL,
  `category_id` int(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `status_id`, `user_id`, `category_id`, `judul`, `slug`, `image`, `excerpt`, `isi`, `published_at`, `created_at`, `updated_at`) VALUES
(15, 4, 5, 2, 'Jalan Rusak di RT 03 RW 05', 'jalan-rusak-di-rt-03-rw-05', '8X67yf6sfwrlNCrIpm5LMKoj4qqulaco7q4bEJXz.jpg', 'Paving didepan musholla An-Nur banyak yang pecah a...', 'Paving didepan musholla An-Nur banyak yang pecah akibat truk pembangunan lewat, tolong segera perbaiki.', NULL, '2025-06-23 21:48:57', '2025-06-23 22:27:26'),
(16, 4, 5, 5, 'Sampah Menumpuk', 'sampah-menumpuk', 'H5cnI7vXOlTAQNdJPRc7EUvnynlt37Ct7kxAct5j.jpg', 'Sampah menumpuk disepanjang jalan melati akibat ok...', 'Sampah menumpuk disepanjang jalan melati akibat oknum  warga yang buang sampah sembarangan', NULL, '2025-06-23 21:59:11', '2025-06-23 22:28:29'),
(17, 2, 5, 6, 'Bansos', 'bansos', 'QZcSXiglvZQEjCMFqDQYseAVXvqFIxV00U5zdByc.jpg', 'Antrean bansos tidak kondusif karna oknum perugas...', 'Antrean bansos tidak kondusif karna oknum perugas yang mengutamakan ordal, bulan depan tertibkan antrean', NULL, '2025-06-23 22:03:37', '2025-06-23 22:29:35'),
(18, 3, 5, 2, 'Jalan Aspal Rusak', 'jalan-aspal-rusak', 'Cxlg4P2v6fo1YugEoNhoVVMe05sY4qqRlnSMmred.jpg', 'Jalan aspal rusak didepan warung bakso wonosari ba...', 'Jalan aspal rusak didepan warung bakso wonosari banyak memakan korban yang jatuh dari motor', NULL, '2025-06-23 22:06:13', '2025-06-23 22:30:32'),
(19, 5, 5, 6, 'Penduduk Miskin', 'penduduk-miskin', 'HLWyYxL2GIcInoOnBqAllwHMoFudpusco6NOm8PI.jpg', 'Pak Jimad hidup sebatangkara dirumah gubuk dekat p...', 'Pak Jimad hidup sebatangkara dirumah gubuk dekat pasar Ranggeh, mohon bantuannya', NULL, '2025-06-23 22:11:02', '2025-06-23 22:11:02');

-- --------------------------------------------------------

--
-- Table structure for table `statuses`
--

CREATE TABLE `statuses` (
  `id` int(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statuses`
--

INSERT INTO `statuses` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(2, 'Diproses', 'diproses', '2023-09-10 01:34:53', '2023-09-10 01:34:53'),
(3, 'Selesai', 'selesai', '2023-09-10 01:34:53', '2023-09-10 01:34:53'),
(4, 'Ditolak', 'ditolak', '2023-09-10 01:34:53', '2023-09-10 01:34:53'),
(5, 'Belum diproses', 'belum-diproses', '2025-06-12 13:18:22', '2025-06-12 13:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_lahir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `umur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `nik`, `username`, `tgl_lahir`, `umur`, `email`, `email_verified_at`, `level`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'RENITA ADMIN DESA', NULL, 'renita admin desa', NULL, NULL, 'renitaa@student.ub.ac.id', NULL, 'admin', '$2y$10$JsqYmH3w0zryRuXjjxIYz./gFnTf2qGSCZ8p.K.0bko6PJL8Jc01W', NULL, '2025-05-15 00:31:07', '2025-05-15 00:31:07'),
(5, 'renita', '3514185205040002', 'renita', '12-05-2004', '21', 'renitamaulidiah94@gmail.com', NULL, 'user', '$2y$10$F3ai4XY7ncFjLDS01Xw4YeK1XkNEhNV4Hk0jo8tIR9jYW4wKOclfq', NULL, '2025-05-10 18:37:13', '2025-05-10 18:37:13'),
(17, 'Mees Hilgerss', '1234567899876543', 'm.hilgerss', '13/05/2001', '24', 'mees@gmail.com', NULL, 'user', '$2y$10$KgGxYvA03q8IrknaeO26tueehm5arV93cnlWyQBkqxQbBTHPVPT1a', NULL, '2025-06-17 01:25:19', '2025-06-17 01:25:19'),
(18, 'GARNACHO ADMIN DESA', NULL, 'garnacho admin desa', NULL, NULL, 'garnachopetugas@gmail.com', NULL, 'admin', '$2y$10$TEXghxJTlEcOa0ehnSVawel1C1tQfQubqezl8OJD4qEgGgxy9klEK', NULL, '2025-06-27 14:30:53', '2025-06-27 14:30:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comments_post` (`post_id`),
  ADD KEY `fk_comments_user` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galeris`
--
ALTER TABLE `galeris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `fk_posts_user` (`user_id`),
  ADD KEY `fk_posts_category` (`category_id`),
  ADD KEY `fk_posts_status` (`status_id`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `statuses_name_unique` (`name`),
  ADD UNIQUE KEY `statuses_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nik_unique` (`nik`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galeris`
--
ALTER TABLE `galeris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` int(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comments_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_posts_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_posts_status` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_posts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_posts_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
