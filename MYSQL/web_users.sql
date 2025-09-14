-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 14, 2025 at 08:22 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `petcare`
--

-- --------------------------------------------------------

--
-- Table structure for table `web_users`
--

DROP TABLE IF EXISTS `web_users`;
CREATE TABLE IF NOT EXISTS `web_users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `web_users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `web_users`
--

INSERT INTO `web_users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(3, 'Aliza yousuf', 'aliza2407d@aptecgdn.net', '$2y$12$/4dFIyZBTbHaTQvuTmxXAeP2dwdilxudGNILuy8lBDgiLcRseZVOa', NULL, '2025-09-14 02:47:54', '2025-09-14 02:47:54'),
(4, 'Noreen', 'noreen@gmail.com', '$2y$12$f7P3zZgp88AocodiZ5BzE.LJH8HQwkX2IoBVeqeKBbJCP5sJEmJ02', 'veterinarian', '2025-09-14 02:48:16', '2025-09-14 02:57:41'),
(5, 'ammar', 'ammar@gmail.com', '$2y$12$tSNnuteZsi.XelW250kH/OpeZmE.GoUitda5HMC1UxCS8Mu./vQ.W', 'Pet Owner', '2025-09-14 02:48:40', '2025-09-14 02:49:54'),
(6, 'ahmad', 'ahmad@gmail.com', '$2y$12$zNzlKZ8OH90oFzmeRtDiAeeMBrbGRLpem5Xru4HTN8HrgWT2LZjBi', NULL, '2025-09-14 02:49:02', '2025-09-14 02:49:02'),
(7, 'ayesha', 'ayesha@gmail.com', '$2y$12$IgZK7/LIf0b7L6hudIZGoeTP/gXfVlK3AZB3HoHjjByiV.AOnwZi6', NULL, '2025-09-14 02:49:26', '2025-09-14 02:49:26');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
