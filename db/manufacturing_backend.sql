-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 03, 2025 at 06:48 PM
-- Server version: 5.7.39
-- PHP Version: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manufacturing_backend`
--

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2025_11_02_182904_create_personal_access_tokens_table', 1),
(3, '2025_11_03_042241_create_products_table', 1),
(4, '2025_11_03_050215_create_production_plans_table', 1),
(5, '2025_11_03_055119_create_production_orders_table', 1),
(6, '2025_11_03_064915_create_production_logs_table', 1);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'auth_tokens', '1791c2a1ba606b1f0b011550b1958ddad8283bf6d5413d771b0ec2a1b5be80e5', '\"[\\\"*\\\"]\"', '2025-11-03 11:47:02', NULL, '2025-11-03 11:46:18', '2025-11-03 11:47:02'),
(2, 'App\\Models\\User', 2, 'auth_tokens', '2b1346b39165f47c451cc51ada6b3fb34c87419bc80453c93e71e09c32df33c8', '\"[\\\"*\\\"]\"', NULL, NULL, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(3, 'App\\Models\\User', 3, 'auth_tokens', '4b25eef823da9c02337a4a5b8087ffed943b4d46ab86fe2b64cc1db50fc0f5f7', '\"[\\\"*\\\"]\"', NULL, NULL, '2025-11-03 11:46:18', '2025-11-03 11:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `production_logs`
--

CREATE TABLE `production_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('waiting','in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waiting',
  `logged_at` timestamp NOT NULL DEFAULT '2025-11-03 11:46:17'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_logs`
--

INSERT INTO `production_logs` (`id`, `order_id`, `user_id`, `status`, `logged_at`) VALUES
(1, 1, 3, 'waiting', '2025-10-01 03:00:00'),
(2, 1, 3, 'in_progress', '2025-10-01 03:30:00'),
(3, 1, 3, 'completed', '2025-10-07 08:00:00'),
(4, 2, 3, 'waiting', '2025-10-10 03:30:00'),
(5, 2, 3, 'in_progress', '2025-10-10 08:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `production_orders`
--

CREATE TABLE `production_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `actual_quantity` int(10) UNSIGNED DEFAULT NULL,
  `reject_quantity` int(10) UNSIGNED DEFAULT '0',
  `status` enum('waiting','in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waiting',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_orders`
--

INSERT INTO `production_orders` (`id`, `plan_id`, `start_date`, `end_date`, `actual_quantity`, `reject_quantity`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-10-01', '2025-10-07', 300, 0, 'completed', '2025-10-01 03:00:00', '2025-10-07 01:30:00'),
(2, 2, '2025-10-10', '2025-10-14', NULL, NULL, 'in_progress', '2025-10-10 03:30:00', '2025-10-10 08:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `production_plans`
--

CREATE TABLE `production_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `planned_quantity` int(11) NOT NULL,
  `duration_days` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status` enum('draft','waiting_approval','approved','rejected','processed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_plans`
--

INSERT INTO `production_plans` (`id`, `product_id`, `created_by`, `approved_by`, `planned_quantity`, `duration_days`, `approved_at`, `deadline`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 300, 7, '2025-10-01 10:00:00', '2025-10-08', 'processed', '2025-10-01 01:30:00', '2025-10-01 03:00:00'),
(2, 2, 1, 2, 200, 7, '2025-10-10 10:30:00', '2025-10-17', 'processed', '2025-10-10 02:00:00', '2025-10-10 03:30:00'),
(3, 3, 1, NULL, 120, NULL, NULL, NULL, 'waiting_approval', '2025-10-10 02:00:00', '2025-10-10 03:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `varian_name` varchar(1550) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_code`, `product_name`, `varian_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'ak.1', 'baby length measuring board / papan pengukur panjang bayi', 'elitech baby length measuring board / papan pengukur panjang bayi mtr baby-002', 'alat untuk mengukur panjang tubuh bayi secara akurat dengan papan pengukur khusus.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(2, 'ak.2', 'meteran pengukur tinggi badan', 'elitech pengukur tinggi badan (pengukur lingkar badan) mtb-2mtr', 'meteran pengukur tinggi badan dengan desain portabel dan akurat.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(3, 'ak.3', 'penggaris pengukur tinggi badan', 'elitech penggaris pengukur tinggi badan ptb-2mtr', 'penggaris vertikal untuk pengukuran tinggi badan dewasa dan anak-anak.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(4, 'ak.4', 'pengukur panjang badan bayi dan pengukur tinggi badan dewasa', 'elitech pengukur panjang badan bayi dan pengukur tinggi badan dewasa ptb-2in1', 'perangkat multifungsi untuk pengukuran bayi dan dewasa dalam satu alat.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(5, 'ak.5', 'timbangan bayi digital', 'elitech timbangan bayi digital digit-one baby (standard)', 'timbangan digital bayi dengan akurasi tinggi dan tampilan lcd.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(6, 'ak.6', 'timbangan bayi digital', 'elitech timbangan bayi digital digit-one baby (dengan tas)', 'timbangan bayi digital dilengkapi tas untuk kemudahan mobilisasi.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(7, 'ak.7', 'timbangan bayi digital', 'elitech timbangan bayi digital digit-one baby (dengan bluetooth)', 'timbangan bayi digital dengan konektivitas bluetooth untuk integrasi data.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(8, 'ak.8', 'timbangan bayi digital', 'elitech timbangan bayi digital digit-one baby (dengan bluetooth dan tas)', 'model canggih dengan fitur bluetooth dan tas pelindung.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(9, 'ak.9', 'timbangan bayi digital', 'elitech timbangan bayi digital digit-pro baby (standard)', 'timbangan bayi profesional dengan sensor presisi tinggi.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18'),
(10, 'ak.10', 'timbangan bayi digital', 'elitech timbangan bayi digital digit-pro baby (dengan tas)', 'timbangan bayi versi pro dengan tas transport pelindung.', 1, '2025-11-03 11:46:18', '2025-11-03 11:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('manager','staff') COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` enum('ppic','produksi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ppic',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `unit`, `created_at`, `updated_at`) VALUES
(1, 'Staff PPIC', 'staff.ppic@gmail.com', '$2y$12$Z5z3/12Lbg8sGdpwDowEqeSXeGPE3PR7WAqHS3C/QgZGjSAXI/Hmm', 'staff', 'ppic', '2025-11-03 11:46:17', '2025-11-03 11:46:17'),
(2, 'Manager Produksi', 'manager.produksi@gmail.com', '$2y$12$Glh2Qg89A8KOQYI3BZYiP.g9zzvcILhZDnHLj4BaLKMIIAz93Pj2u', 'manager', 'produksi', '2025-11-03 11:46:17', '2025-11-03 11:46:17'),
(3, 'Staff Produksi', 'staff.produksi@gmail.com', '$2y$12$60c2aMjyLzpt/uu/7n/gF..tEFnV51aJndhKMsuY7Nxh6YYGubWqe', 'staff', 'produksi', '2025-11-03 11:46:18', '2025-11-03 11:46:18');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `production_logs`
--
ALTER TABLE `production_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `production_logs_order_id_foreign` (`order_id`),
  ADD KEY `production_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `production_orders`
--
ALTER TABLE `production_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_orders_plan_id_unique` (`plan_id`);

--
-- Indexes for table `production_plans`
--
ALTER TABLE `production_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `production_plans_product_id_foreign` (`product_id`),
  ADD KEY `production_plans_created_by_foreign` (`created_by`),
  ADD KEY `production_plans_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_product_code_unique` (`product_code`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `production_logs`
--
ALTER TABLE `production_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `production_orders`
--
ALTER TABLE `production_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `production_plans`
--
ALTER TABLE `production_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `production_logs`
--
ALTER TABLE `production_logs`
  ADD CONSTRAINT `production_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_orders`
--
ALTER TABLE `production_orders`
  ADD CONSTRAINT `production_orders_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `production_plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_plans`
--
ALTER TABLE `production_plans`
  ADD CONSTRAINT `production_plans_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `production_plans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_plans_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
