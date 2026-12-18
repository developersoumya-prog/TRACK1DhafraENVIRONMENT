-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 07:02 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dhafra_environment`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrators`
--

CREATE TABLE `administrators` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `administrators`
--

INSERT INTO `administrators` (`id`, `name`, `email`, `password_hash`, `is_active`, `created_at`) VALUES
(1, 'Dhafra Administrator', 'developerinso@gmail.com', '$2y$12$kE/wWuMzvQSi8nhmy9TlneFU4U6gdJKo7zuaUJ4vEdr6bmHM7lWy6', 1, '2026-12-17 06:33:40');

-- --------------------------------------------------------

--
-- Table structure for table `admin_login_attempts`
--

CREATE TABLE `admin_login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `ip_hash` char(64) NOT NULL,
  `attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `first_attempt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_login_attempts`
--

INSERT INTO `admin_login_attempts` (`id`, `email`, `ip_hash`, `attempts`, `first_attempt`) VALUES
(1, 'admin@example.com', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3', 1, '2026-12-17 10:48:20'),
(2, 'developerinso1@gmail.com', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3', 5, '2026-12-17 10:50:16'),
(3, 'njhgguy@gmsil.com', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3', 1, '2026-12-17 11:33:00'),
(4, 'developerinso@gmsil.com', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3', 2, '2026-12-17 11:33:22');

-- --------------------------------------------------------

--
-- Table structure for table `environmental_reports`
--

CREATE TABLE `environmental_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_code` varchar(30) NOT NULL,
  `reporter_name` varchar(150) DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('submitted','under_review','in_progress','resolved','rejected') NOT NULL DEFAULT 'submitted',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `environmental_reports`
--

INSERT INTO `environmental_reports` (`id`, `report_code`, `reporter_name`, `category`, `title`, `description`, `location`, `latitude`, `longitude`, `status`, `created_at`, `updated_at`) VALUES
(1, 'DHE-20261217-9BEABCB0', 'Demo User', 'waste', 'Waste observed near coastal area', 'Plastic waste observed during an environmental inspection.', 'Al Dhafra coastline', 24.1000000, 53.5000000, 'under_review', '2026-12-17 06:25:20', '2026-12-17 07:07:25'),
(2, 'DHE-20261217-2BFC5DDE', 'Demo Visitor', 'waste', 'Waste found near desert area', 'Sample report for testing the environmental reporting system.', 'Liwa, Al Dhafra', NULL, NULL, 'submitted', '2026-12-17 07:28:14', '2026-12-17 10:03:20'),
(3, 'DHE-20261217-BA18AC1B', 'demo tester', 'water', 'water leakage', 'water leakage not on street', 'near shurtha shabiya,madinat zayed ,al dhafra', NULL, NULL, 'submitted', '2026-12-17 10:11:11', '2026-12-17 10:11:11'),
(4, 'DHE-20261217-48FE4237', 'demo tester2', 'pollution', 'air smell different', 'air smell different near dhafra', 'al dhafra', NULL, NULL, 'under_review', '2026-12-17 16:42:51', '2026-12-17 16:44:19'),
(5, 'DHE-20261218-5A9787D2', 'soumya', 'wildlife', 'Wildlife Habitat Disturbance', 'Wild animals have been observed near a human activity area in Al Dhafra. Increased vehicle movement and nearby activities may be disturbing their natural habitat. Please review the location and assess whether any protective measures are needed to safeguard local wildlife', 'Madinat zayed ,Al dhafra', NULL, NULL, 'submitted', '2026-12-18 05:10:43', '2026-12-18 05:10:43'),
(6, 'DHE-20261218-4303A12C', 'tester3 reporter', 'pipeline_transport', 'Suspected leakage near pipeline route', 'A community observation has been reported near a pipeline route in the Al Dhafra region. There appears to be an unusual wet patch on the ground close to the pipeline corridor.\n\nThe source and nature of the observation have not been verified. This report is submitted for review by the authorised environmental response team.', 'Example pipeline corridor, Al Dhafra, Abu Dhabi', NULL, NULL, 'submitted', '2026-12-18 05:59:23', '2026-12-18 05:59:23');

-- --------------------------------------------------------

--
-- Table structure for table `environmental_report_logs`
--

CREATE TABLE `environmental_report_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `old_status` varchar(30) NOT NULL,
  `new_status` varchar(30) NOT NULL,
  `changed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `environmental_report_logs`
--

INSERT INTO `environmental_report_logs` (`id`, `report_id`, `admin_id`, `old_status`, `new_status`, `changed_at`) VALUES
(1, 1, 1, 'submitted', 'under_review', '2026-12-17 07:07:25'),
(2, 2, 1, 'submitted', 'under_review', '2026-12-17 07:37:29'),
(3, 2, 1, 'under_review', 'in_progress', '2026-12-17 07:38:29'),
(4, 2, 1, 'in_progress', 'submitted', '2026-12-17 10:03:20'),
(5, 4, 1, 'submitted', 'under_review', '2026-12-17 16:44:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_login_attempts`
--
ALTER TABLE `admin_login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_login_attempt` (`email`,`ip_hash`);

--
-- Indexes for table `environmental_reports`
--
ALTER TABLE `environmental_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_code` (`report_code`);

--
-- Indexes for table `environmental_report_logs`
--
ALTER TABLE `environmental_report_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_report_id` (`report_id`),
  ADD KEY `idx_admin_id` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_login_attempts`
--
ALTER TABLE `admin_login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `environmental_reports`
--
ALTER TABLE `environmental_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `environmental_report_logs`
--
ALTER TABLE `environmental_report_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `environmental_report_logs`
--
ALTER TABLE `environmental_report_logs`
  ADD CONSTRAINT `fk_log_admin` FOREIGN KEY (`admin_id`) REFERENCES `administrators` (`id`),
  ADD CONSTRAINT `fk_log_report` FOREIGN KEY (`report_id`) REFERENCES `environmental_reports` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
