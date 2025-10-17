-- phpMyAdmin SQL Dump
-- version 5.2.2deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 17, 2025 at 12:47 PM
-- Server version: 8.4.6-0ubuntu0.25.04.3
-- PHP Version: 8.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `directory`
--

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` int UNSIGNED NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `body` text COLLATE utf8mb4_general_ci NOT NULL,
  `filters` json DEFAULT NULL,
  `recipients_count` int NOT NULL DEFAULT '0',
  `created_by` int UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(4, '2024-06-03-000001', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1760684891, 1),
(5, '2024-06-03-000002', 'App\\Database\\Migrations\\CreateNoticesTable', 'default', 'App', 1760684891, 1),
(6, '2024-06-03-000003', 'App\\Database\\Migrations\\CreateEmailLogsTable', 'default', 'App', 1760684891, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_by` int UNSIGNED NOT NULL,
  `target_branch` text COLLATE utf8mb4_general_ci,
  `target_sub_branch` text COLLATE utf8mb4_general_ci,
  `target_role` enum('all','normal','pending','admin') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'normal',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `firstname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `middlename` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `lastname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `whatsapp_number` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `contact_number` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','normal','pending') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `address` text COLLATE utf8mb4_general_ci NOT NULL,
  `branch` text COLLATE utf8mb4_general_ci NOT NULL,
  `sub_branch` text COLLATE utf8mb4_general_ci NOT NULL,
  `approved_by` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `email`, `password`, `whatsapp_number`, `contact_number`, `role`, `address`, `branch`, `sub_branch`, `approved_by`, `created_at`) VALUES
(1, 'Admin', '', 'User', 'admin@familydirectory.com', '$2y$12$h2ual.2bf1w8dWAA/hIDnOwEiBPh.fPnk7OQenZ1FfeKbibO62OEC', '1234567890', '1234567890', 'admin', 'System Generated Admin', 'Head Office', 'Administration', 0, '2025-10-17 01:38:15'),
(5, 'Thomas', 'Alexander', 'Vaidian', 'thomasalexanderv@gmail.com', '1956', '8281621758', '8281621758', 'normal', 'Thekkethayil Susan Bhavan Thevalakara', 'Kumpalath', 'Thekkethayil', 1, '2024-06-29 06:15:10'),
(6, 'Mathew', 'Varghese', 'Vaidian (Abi)', 'abivaidian@yahoo.co.in', '1719', '+973 33453300', '+973 33453300', 'normal', 'Panikkamula Puthen Veedu', 'Kumpalath', 'Vazhayil', 1, '2024-06-29 09:44:14'),
(7, 'Esochan', 'Thomas', 'Vaidyan (Lalu)', 'laluvaidyan@gmail123.com', '4224', '+973 33394451', '+973 33394451', 'normal', 'Thaivila Puthen veedu', 'Kumpalath', 'Ediayile Veedu', 1, '2024-06-29 11:49:52'),
(8, 'Rajeev', 'Thomas', 'Vaidyan', 'rpalamoottil@gmail.com', '1917', '+965 65932830', '+965 65932830', 'normal', 'Palamoottil house', 'Kumpalath', 'Ediayile Veedu', 1, '2024-06-29 12:03:24'),
(9, 'Koshy', 'Thomas', 'Mathews', 'koshyaban@gmail.com', '9495', '9495493357', '09495493357', 'normal', 'Kp 14/269 Pallithottathil, Priyadarshini Lane, Muttada (PO) MARA91', 'Mappila Veedu (Valiya Veedu)', 'Thondapurath', 1, '2024-06-29 23:35:13'),
(10, 'Thomas John', 'Kuncheria', 'Vaidyan (Salim)', 'kevinvaidyan3002@gmail.com', '1572', '9947401572', '9947624424', 'normal', 'Thondapurath', 'Mappila Veedu (Valiya Veedu)', 'Thondapurath', 1, '2024-06-29 23:56:38'),
(11, 'Kevin', 'Kuncheria', 'Vaidyan', 'kevinvaidyan3002@gmail.com', '4219', '7592084219', '7592084219', 'normal', 'Thondapurath', 'Mappila Veedu (Valiya Veedu)', 'Thondapurath', 1, '2024-06-30 00:00:46'),
(12, 'Alexander', 'Alexander', 'Vaidian', 'mannayyathu@gmail.com', '6250', '9447416250', '9447416250', 'normal', 'Vazhayil Plamthottathu', 'Kumpalath', 'Vazhayil', 1, '2024-06-30 00:07:05'),
(13, 'Alexander', 'Kunjandi', 'Vaidyan', 'mannayyathu@gmail.com', '8281', '9447416250', '8281752627', 'normal', 'Plamthottathu veedu', 'Kumpalath', 'Vazhayil', 1, '2024-06-30 00:11:10'),
(14, 'Deepak', 'Mathews', 'Koshy', 'deepakmkoshy@gmail.com', '8075', '8075192434', '8075192434', 'normal', 'MARA 91, Pallithottathil, Priyadarshini Lane, Muttada P.O, Thiruvananthapuram, Kerala', 'Mappila Veedu (Valiya Veedu)', 'Thondapurath', 1, '2024-06-30 00:18:30'),
(15, 'Mathew', 'Thomas', 'Vaidyan', 'dr.mathewthomas66@gmail.com', '6185', '9847866185', '9847866185', 'normal', 'Thondapurathu Mullaparampil', 'Mappila Veedu (Valiya Veedu)', 'Thondapurath', 1, '2024-06-30 00:19:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_logs_created_by_foreign` (`created_by`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notices_created_by_foreign` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contact_number` (`contact_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD CONSTRAINT `email_logs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `notices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
