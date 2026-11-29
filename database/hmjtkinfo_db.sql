-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 06:42 PM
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
-- Database: `hmjtkinfo_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:10:32'),
(2, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:13:17'),
(3, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:13:53'),
(4, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:14:21'),
(5, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:14:33'),
(6, 2, 'create_member', 'Created member: allya trinanda', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:18:26'),
(7, 2, 'create_event', 'Created event: TI CUP', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:20:01'),
(8, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-19 17:21:18'),
(9, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-20 09:13:18'),
(10, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-20 11:01:59'),
(11, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-20 11:02:18'),
(12, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-22 09:42:31'),
(13, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-22 09:44:23'),
(14, 2, 'delete_gallery', 'Deleted gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-22 09:44:40'),
(15, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-22 09:47:52'),
(16, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-22 10:02:59'),
(17, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-24 16:22:24'),
(18, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-24 16:22:33'),
(19, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-24 16:23:56'),
(20, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-24 16:24:27'),
(21, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-24 16:24:31'),
(22, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-24 16:25:07'),
(23, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-24 16:25:57'),
(24, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-27 09:51:15'),
(25, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-27 10:21:30'),
(26, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-27 10:21:34'),
(27, 2, 'create_member', 'Created member: Farhad Khan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-27 11:16:00'),
(28, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-27 11:51:16'),
(29, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-27 11:51:56'),
(30, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-10 23:08:43'),
(31, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-10 23:26:30'),
(32, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-10 23:26:57'),
(33, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 13:45:02'),
(34, 2, 'update_member', 'Updated member: allya trinanda', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 13:49:02'),
(35, 2, 'create_member', 'Created member: Farhadd Khann', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 14:00:58'),
(36, 2, 'delete_member', 'Deleted member: Farhadd Khann', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 14:15:36'),
(37, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 14:57:41'),
(38, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 14:58:25'),
(39, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 14:59:32'),
(40, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:02:32'),
(41, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:03:26'),
(42, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:03:31'),
(43, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:03:58'),
(44, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:04:36'),
(45, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:11:49'),
(46, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:11:55'),
(47, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:14:14'),
(48, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:14:18'),
(49, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:20:55'),
(50, NULL, 'register_oprec', 'Registered and applied for Oprec', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:22:53'),
(51, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:25:00'),
(52, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:25:03'),
(53, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:26:10'),
(54, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:26:18'),
(55, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:27:42'),
(56, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:27:50'),
(57, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:29:14'),
(58, NULL, 'register_oprec', 'Registered and applied for Oprec', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:49:11'),
(59, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:49:24'),
(60, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:49:27'),
(61, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:49:46'),
(62, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:50:04'),
(63, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:50:57'),
(64, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:51:08'),
(65, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:51:21'),
(66, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:51:28'),
(67, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:55:22'),
(68, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:56:27'),
(69, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:59:50'),
(70, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-11 15:59:57'),
(71, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-12 20:26:03'),
(72, 2, 'create_user', 'Created user: si pahan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-12 20:28:12'),
(73, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-12 20:28:34'),
(74, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-12 22:42:02'),
(75, 2, 'create_member', 'Created member: Calista Monica Alfi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-12 22:56:38'),
(76, 2, 'create_member', 'Created member: Rahma Mecca Firdyzon', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-12 23:04:32'),
(77, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:06:30'),
(78, 2, 'update_member', 'Updated member: Calista Monica Alfi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:06:47'),
(79, 2, 'create_member', 'Created member: Hilmi Muhammad Faiz', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-13 00:12:38'),
(80, 2, 'create_member', 'Created member: Muhamad Soleh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-13 00:13:43'),
(81, 2, 'update_member', 'Updated member: Hilmi Muhammad Faiz', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-13 00:14:08'),
(82, 2, 'update_member', 'Updated member: Muhamad Soleh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:25:02'),
(83, 2, 'update_member', 'Updated member: Hilmi Muhammad Faiz', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:25:14'),
(84, 2, 'create_member', 'Created member: Intan Apriliani', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:51:33'),
(85, 2, 'create_member', 'Created member: Muhammad Aufi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:52:18'),
(86, 2, 'create_member', 'Created member: Allya Oncel', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:53:47'),
(87, 2, 'update_member', 'Updated member: Alvira Ayunda Azwar', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:54:20'),
(88, 2, 'update_member', 'Updated member: Allya Trinanda', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:55:00'),
(89, 2, 'create_member', 'Created member: Ramadhan Al Fitra', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:57:32'),
(90, 2, 'create_member', 'Created member: Haura Adisti', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 00:58:53'),
(91, 2, 'create_member', 'Created member: Farhad Khan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:01:34'),
(92, 2, 'create_member', 'Created member: Dimas Ghazial', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:02:14'),
(93, 2, 'update_member', 'Updated member: Dimas Ghazial', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:02:25'),
(94, 2, 'update_member', 'Updated member: Dimas Ghazial', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:02:34'),
(95, 2, 'create_member', 'Created member: Chayo Qalbi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:03:39'),
(96, 2, 'create_member', 'Created member: Angga Islami', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:05:28'),
(97, 2, 'create_member', 'Created member: Shalu Safitri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:06:13'),
(98, 2, 'create_member', 'Created member: Haifa Hafitriyanti', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:09:23'),
(99, 2, 'create_member', 'Created member: Amelia Amanatul', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:10:56'),
(100, 2, 'create_member', 'Created member: Natya Kivany', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:12:28'),
(101, 2, 'create_member', 'Created member: Felisha Hardina', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:13:35'),
(102, 2, 'create_member', 'Created member: Nurman Ramadona', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:17:44'),
(103, 2, 'create_member', 'Created member: Muhammad Galang', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:18:44'),
(104, 2, 'create_member', 'Created member: Thania Syamratul', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:20:20'),
(105, 2, 'create_member', 'Created member: Aulia Randu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:20:57'),
(106, 2, 'create_member', 'Created member: M Ilham Fadli', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:23:33'),
(107, 2, 'create_member', 'Created member: Muhammad Radhitya Rafif', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-13 01:24:50'),
(108, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2026-01-13 21:41:42'),
(109, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 15:52:48'),
(110, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 15:53:29'),
(111, NULL, 'register_oprec', 'Registered and applied for Oprec', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 15:55:13'),
(112, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 15:55:21'),
(113, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 15:55:25'),
(114, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 15:59:34'),
(115, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 15:59:38'),
(116, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:00:35'),
(117, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:03:31'),
(118, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:15:06'),
(119, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:15:11'),
(120, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:16:05'),
(121, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:16:09'),
(122, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:19:35'),
(123, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:19:39'),
(124, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:23:14'),
(125, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:23:19'),
(126, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:23:34'),
(127, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-14 16:23:40'),
(128, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:12:36'),
(129, 2, 'create_event', 'Created event: Hima Pantek', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:14:42'),
(130, 2, 'delete_event', 'Deleted event: Hima Pantek', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:15:21'),
(131, 2, 'create_member', 'Created member: Dinda Fauziah Citra', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:27:19'),
(132, 2, 'create_member', 'Created member: Muhammad Fath', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:28:55'),
(133, 2, 'create_member', 'Created member: Oryza Consewa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:30:41'),
(134, 2, 'create_event', 'Created event: Makrab', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:33:08'),
(135, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:33:30'),
(136, 2, 'delete_gallery', 'Deleted gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:41:20'),
(137, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:41:34'),
(138, 2, 'update_event', 'Updated event: Makrab', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:42:58'),
(139, 2, 'create_event', 'Created event: SITI', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 18:46:26'),
(140, 2, 'delete_gallery', 'Deleted gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:02:36'),
(141, 2, 'delete_event', 'Deleted event: SITI', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:02:44'),
(142, 2, 'create_event', 'Created event: hima pantek anjiang', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:07:33'),
(143, 2, 'delete_event', 'Deleted event: hima pantek anjiang', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:08:46'),
(144, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:08:58'),
(145, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:13:28'),
(146, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:15:14'),
(147, 2, 'delete_gallery', 'Deleted gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:15:24'),
(148, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:15:54'),
(149, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:16:38'),
(150, 2, 'delete_gallery', 'Deleted gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:17:06'),
(151, 2, 'delete_gallery', 'Deleted gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:17:10'),
(152, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:17:29'),
(153, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:18:08'),
(154, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:19:02'),
(155, 2, 'upload_gallery', 'Uploaded gallery image', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 19:20:25'),
(156, NULL, 'register_oprec', 'Registered and applied for Oprec', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:10:35'),
(157, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:10:46'),
(158, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:10:52'),
(159, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:11:31'),
(160, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:11:49'),
(161, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:12:03'),
(162, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:12:08'),
(163, 2, 'update_member', 'Updated member: Nurur Rizka Ayama Nawawi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:14:41'),
(164, 2, 'update_member', 'Updated member: Rivelino Wahyu Rizky', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:15:40'),
(165, 2, 'create_member', 'Created member: Annisa Marsya', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:17:27'),
(166, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:18:07'),
(167, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 20:18:20'),
(168, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:34:20'),
(169, 2, 'create_announcement', 'Created announcement: hima pantek hama', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:34:50'),
(170, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:34:55'),
(171, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:35:58'),
(172, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:36:05'),
(173, NULL, 'register_oprec', 'Registered and applied for Oprec', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:37:14'),
(174, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:37:21'),
(175, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:37:31'),
(176, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:37:39'),
(177, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:37:45'),
(178, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:38:21'),
(179, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:38:29'),
(180, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:38:39'),
(181, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:38:45'),
(182, 2, 'update_announcement', 'Updated announcement: hima pantek hama', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:38:55'),
(183, 2, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:39:08'),
(184, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:39:17'),
(185, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:46:04'),
(186, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:46:06'),
(187, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:48:25'),
(188, NULL, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:48:40'),
(189, NULL, 'logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:55:08'),
(190, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:55:16'),
(191, 2, 'delete_announcement', 'Deleted announcement: hima pantek hama', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 21:55:22'),
(192, 2, 'login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 22:55:41'),
(193, 2, 'delete_user', 'Deleted user: user', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 23:11:43'),
(194, 2, 'delete_user', 'Deleted user: FARHAD KHAN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 23:11:54'),
(195, 2, 'delete_user', 'Deleted user: user1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 23:11:58'),
(196, 2, 'delete_user', 'Deleted user: si pahan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 23:12:02'),
(197, 2, 'delete_user', 'Deleted user: tessss lagi dan lagi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-01-20 23:12:05'),
(198, 2, 'login', 'User logged in successfully', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:07:52'),
(199, 2, 'delete_user', 'Deleted user: tes', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:08:21'),
(200, 2, 'delete_user', 'Deleted user: coba', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:08:26'),
(201, 2, 'delete_user', 'Deleted user: ipeh', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:08:31'),
(202, 2, 'delete_user', 'Deleted user: haifa hafitriyanti', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:08:38'),
(203, 2, 'delete_user', 'Deleted user: tessss', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:08:44'),
(204, 2, 'delete_user', 'Deleted user: FARHAD KHAN', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:08:59'),
(205, 2, 'delete_user', 'Deleted user: Farhan', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:11:18'),
(206, 2, 'update_member', 'Updated member: Akbar Hidayatullah', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:13:32'),
(207, 2, 'update_member', 'Updated member: Akbar Hidayatullah', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:13:59'),
(208, 2, 'update_member', 'Updated member: Farhad Khan', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:15:09'),
(209, 2, 'update_member', 'Updated member: Dimas Ghazial Ghifari', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:15:39'),
(210, 2, 'create_event', 'Created event: Rapat Simulasi Mubes', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:18:56'),
(211, 2, 'create_event', 'Created event: MUBES Kepengurusan 2026/2027', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:25:09'),
(212, 2, 'logout', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:26:58'),
(213, 2, 'login', 'User logged in successfully', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:27:24'),
(214, 2, 'create_event', 'Created event: Makrab HMJ-Tekinfo Kepengurusan 2026/2027', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:30:03'),
(215, 2, 'create_event', 'Created event: Berbagi Takjil', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:31:51'),
(216, 2, 'logout', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:33:44'),
(217, 16, 'register_oprec', 'Registered and applied for Oprec', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:35:36'),
(218, 16, 'logout', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:36:02'),
(219, 17, 'register_oprec', 'Registered and applied for Oprec', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:37:26'),
(220, 17, 'logout', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:37:33'),
(221, 18, 'register_oprec', 'Registered and applied for Oprec', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:39:07'),
(222, 18, 'logout', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:39:11'),
(223, 2, 'login', 'User logged in successfully', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:40:33'),
(224, 2, 'delete_user', 'Deleted user: dasaawwesacv', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', '2026-01-21 00:40:52');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'published',
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `status`, `is_pinned`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Selamat Datang di HMJTKINFO', 'Selamat datang di website resmi Himpunan Mahasiswa Jurusan Teknik Informatika. Mari bersama membangun komunitas yang solid!', 'published', 1, 1, '2025-12-19 17:07:58', NULL),
(2, 'Pendaftaran Anggota Baru', 'Pendaftaran anggota baru HMJTKINFO periode 2025 telah dibuka. Segera daftarkan diri anda!', 'published', 0, 1, '2025-12-19 17:07:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `status` enum('hadir','tidak_hadir','izin') NOT NULL DEFAULT 'hadir',
  `check_in_time` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `event_id`, `member_id`, `status`, `check_in_time`, `notes`, `created_at`, `updated_at`) VALUES
(2, 6, 26, 'hadir', '2026-01-20 22:55:56', '', '2026-01-20 22:55:56', NULL),
(3, 6, 36, 'hadir', '2026-01-20 22:56:04', '', '2026-01-20 22:56:04', NULL),
(4, 6, 15, 'hadir', '2026-01-20 22:56:09', '', '2026-01-20 22:56:09', NULL),
(5, 6, 45, 'izin', '2026-01-20 23:10:55', '', '2026-01-20 23:10:55', NULL),
(6, 6, 42, 'tidak_hadir', '2026-01-20 23:11:05', '', '2026-01-20 23:11:05', NULL),
(7, 9, 26, 'hadir', '2026-01-21 00:19:28', '', '2026-01-21 00:19:28', NULL),
(8, 9, 36, 'izin', '2026-01-21 00:19:42', '', '2026-01-21 00:19:42', NULL),
(9, 9, 39, 'hadir', '2026-01-21 00:19:50', '', '2026-01-21 00:19:50', NULL),
(10, 9, 44, 'izin', '2026-01-21 00:19:57', '', '2026-01-21 00:19:57', NULL),
(11, 9, 58, 'izin', '2026-01-21 00:20:07', '', '2026-01-21 00:20:07', NULL),
(12, 9, 15, 'hadir', '2026-01-21 00:20:17', '', '2026-01-21 00:20:17', NULL),
(13, 9, 45, 'hadir', '2026-01-21 00:20:23', '', '2026-01-21 00:20:23', NULL),
(14, 9, 42, 'hadir', '2026-01-21 00:20:29', '', '2026-01-21 00:20:29', NULL),
(15, 9, 41, 'tidak_hadir', '2026-01-21 00:20:38', '', '2026-01-21 00:20:38', NULL),
(16, 9, 51, 'tidak_hadir', '2026-01-21 00:20:46', '', '2026-01-21 00:20:46', NULL),
(17, 4, 36, 'hadir', '2026-01-21 00:21:04', '', '2026-01-21 00:21:04', NULL),
(18, 4, 44, 'hadir', '2026-01-21 00:21:10', '', '2026-01-21 00:21:10', NULL),
(19, 4, 42, 'tidak_hadir', '2026-01-21 00:21:18', '', '2026-01-21 00:21:18', NULL),
(20, 4, 58, 'hadir', '2026-01-21 00:21:27', '', '2026-01-21 00:21:27', NULL),
(21, 4, 47, 'izin', '2026-01-21 00:21:45', '', '2026-01-21 00:21:45', NULL),
(22, 4, 39, 'izin', '2026-01-21 00:21:53', '', '2026-01-21 00:21:53', NULL),
(23, 3, 17, 'hadir', '2026-01-21 00:41:45', '', '2026-01-21 00:41:45', NULL),
(24, 3, 42, 'tidak_hadir', '2026-01-21 00:41:54', '', '2026-01-21 00:41:54', NULL),
(25, 3, 41, 'tidak_hadir', '2026-01-21 00:42:02', '', '2026-01-21 00:42:02', NULL),
(26, 3, 36, 'hadir', '2026-01-21 00:42:09', '', '2026-01-21 00:42:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','cancelled','completed') NOT NULL DEFAULT 'active',
  `max_participants` int(11) DEFAULT NULL,
  `qr_token` varchar(64) DEFAULT NULL,
  `qr_expires` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `start_time`, `end_time`, `location`, `category`, `image`, `status`, `max_participants`, `qr_token`, `qr_expires`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Seminar Teknologi AI', 'Seminar tentang perkembangan teknologi Artificial Intelligence dan implementasinya', '2025-01-15', '09:00:00', '12:00:00', 'Aula Utama Kampus', 'Seminar', NULL, 'active', NULL, NULL, NULL, 1, '2025-12-19 17:07:58', NULL),
(2, 'Workshop Web Development', 'Pelatihan pembuatan website modern dengan React dan Node.js', '2025-01-20', '13:00:00', '17:00:00', 'Lab Komputer 1', 'Workshop', NULL, 'active', NULL, NULL, NULL, 1, '2025-12-19 17:07:58', NULL),
(3, 'Rapat Anggota Bulanan', 'Rapat koordinasi bulanan seluruh anggota HMJTKINFO', '2025-01-25', '10:00:00', '12:00:00', 'Ruang Rapat HMJ', 'Rapat', NULL, 'active', NULL, NULL, NULL, 1, '2025-12-19 17:07:58', NULL),
(4, 'TI CUP', 'Pertandingan bole sejurusan ti', '2025-12-20', '08:00:00', '16:00:00', 'piai futsal', 'Kompetisi', '32514d5f0f73963f_1766139601.jpeg', 'active', 5, NULL, NULL, 2, '2025-12-19 17:20:01', NULL),
(6, 'Makrab', 'Malam Keakraban', '2026-01-19', '09:32:00', '18:32:00', 'Lumin', 'Lainnya', 'fea02338476b8cd8_1768908788.jpeg', 'active', 1000, NULL, NULL, 2, '2026-01-20 18:33:08', '2026-01-20 18:42:58'),
(9, 'Rapat Simulasi Mubes', 'Simulasi Mubes', '2026-01-18', '15:00:00', '06:00:00', 'Kesektariat HJM-Tekinfo', 'Rapat', NULL, 'active', NULL, NULL, NULL, 2, '2026-01-21 00:18:56', NULL),
(10, 'MUBES Kepengurusan 2026/2027', 'Musyawarah Besar Kepengurusan periode 2026/2027', '2026-01-30', '08:00:00', '17:00:00', 'Gedung E', 'Rapat', NULL, 'active', NULL, NULL, NULL, 2, '2026-01-21 00:25:09', NULL),
(11, 'Makrab HMJ-Tekinfo Kepengurusan 2026/2027', 'Malam Keakraban', '2026-03-21', '15:00:00', '07:00:00', 'Villa Biru, Lumin', 'Pelatihan', NULL, 'active', NULL, NULL, NULL, 2, '2026-01-21 00:30:03', NULL),
(12, 'Berbagi Takjil', 'Berbagi takjil ketika bulan puasa', '2026-02-27', '17:00:00', '18:00:00', 'Titik tertentu', 'Sosial', NULL, 'active', NULL, NULL, NULL, 2, '2026-01-21 00:31:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `event_id`, `image`, `caption`, `created_by`, `created_at`) VALUES
(3, 6, '1c43908cb45633b8_1768909294.jpeg', 'makrab', 2, '2026-01-20 18:41:34'),
(8, NULL, '309a466c08995ffb_1768911449.jpeg', 'Badminton TI', 2, '2026-01-20 19:17:29'),
(9, NULL, 'ad9e8fa5f6972eba_1768911488.jpeg', 'Berbagi Takjil', 2, '2026-01-20 19:18:08'),
(10, NULL, 'bc9ba63e5f262e9e_1768911542.jpeg', 'PKTOS GANJIL', 2, '2026-01-20 19:19:02'),
(11, NULL, '77932e5ed26e1eeb_1768911625.jpeg', 'SITI', 2, '2026-01-20 19:20:25');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nim` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `division` varchar(50) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `user_id`, `nim`, `name`, `phone`, `address`, `division`, `position`, `angkatan`, `photo`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, '232021001', 'Rivelino Wahyu Rizky', '081234567890', '', 'Pengurus Inti', 'Ketua', '2023', 'ketua_umum.jpg', 'active', '2025-12-19 17:07:58', '2026-01-20 20:15:40'),
(2, NULL, '2409121212', 'Nurur Rizka Ayama Nawawi', '081234567891', '', 'Pengurus Inti', 'Wakil Ketua', '2024', 'wakil_ketua_umum.jpg', 'active', '2025-12-19 17:07:58', '2026-01-20 20:14:41'),
(3, NULL, '2021003', 'Zhahira Herina Syofa', '081234567892', NULL, 'Pengurus Inti', 'Sekretaris', '2021', 'sekretaris_umum.png', 'active', '2025-12-19 17:07:58', '2026-01-12 22:13:40'),
(4, NULL, '2021004', 'Nuranisa Dina', '081234567893', NULL, 'Pengurus Inti', 'Bendahara', '2021', 'bendum.png', 'active', '2025-12-19 17:07:58', '2026-01-12 22:23:57'),
(15, NULL, '202601124', 'Alvira Ayunda Azwar', '-', '-', 'Pengurus Inti', 'Sekretaris', '2024', 'sekretaris_1.jpg', 'active', '2026-01-12 22:22:02', '2026-01-13 00:54:20'),
(16, NULL, 'INTI202601126', 'Nabilla Fitricia Hernanda', '-', '-', 'Pengurus Inti', 'Bendahara', '2024', 'bendahara_1.png', 'active', '2026-01-12 22:26:18', NULL),
(17, NULL, '24010910099434', 'Calista Monica Alfi', '08137274796821', 'Kampus Limau Manis Padang', 'Bidang Humas', 'Ketua', '2024', '5f0c0f91af0b093c_1768233398.jpeg', 'active', '2026-01-12 22:56:38', '2026-01-13 00:06:47'),
(18, NULL, '242432628', 'Rahma Mecca Firdyzon', '', '', 'Bidang Humas', 'Anggota', '2024', 'b1906c6a1bd759cf_1768233872.jpeg', 'active', '2026-01-12 23:04:32', NULL),
(19, NULL, '24205181', 'Keysa Maristi', NULL, NULL, 'Bidang Humas', 'Anggota', '2024', 'keysa_maristi.jpg', 'active', '2026-01-13 00:04:46', NULL),
(20, NULL, '24807139', 'Miftahul Azzahra', NULL, NULL, 'Bidang Humas', 'Anggota', '2024', 'miftahul_azzahra.jpg', 'active', '2026-01-13 00:07:49', NULL),
(21, NULL, '23472868', 'Salti Dilfani', NULL, NULL, 'Bidang Humas', 'Anggota', '2023', 'salti_dilfani.jpg', 'active', '2026-01-13 00:09:20', NULL),
(22, NULL, '24363756', 'Indah Fanisa Putri', NULL, NULL, 'Bidang Humas', 'Anggota', '2024', 'indah_fanisa_putri.png', 'active', '2026-01-13 00:11:44', NULL),
(23, NULL, '240109100311', 'Hilmi Muhammad Faiz', '', '', 'Bidang Kominfo', 'Anggota', '2023', 'e89eccb2619a2eef_1768237958.jpeg', 'active', '2026-01-13 00:12:38', '2026-01-13 00:25:14'),
(24, NULL, '2401091009911', 'Muhamad Soleh', '', '', 'Bidang Kominfo', 'Anggota', '2024', 'fc2762b00eaa6254_1768238023.jpeg', 'active', '2026-01-13 00:13:43', '2026-01-13 00:25:02'),
(25, NULL, '24495282', 'Suhafdal Zikri', NULL, NULL, 'Bidang Humas', 'Anggota', '2024', 'suhafdal_zikri.jpg', 'active', '2026-01-13 00:14:38', NULL),
(26, NULL, '2300093001', 'Akbar Hidayatullah', '082170745676', '', 'Bidang Kominfo', 'Ketua', '2023', 'akbar_hidayatullah.png', 'active', '2026-01-13 00:16:54', '2026-01-21 00:13:59'),
(27, NULL, '24230128', 'Muhammad Nuzul', NULL, NULL, 'Bidang Kominfo', 'Anggota', '2024', 'muhammad_nuzul.jpg', 'active', '2026-01-13 00:23:44', NULL),
(28, NULL, '23916355', 'Hanif Dinata', NULL, NULL, 'Bidang Kominfo', 'Anggota', '2023', 'hanif_dinata.jpg', 'active', '2026-01-13 00:25:42', NULL),
(29, NULL, '23889524', 'Sarah Sabrina', NULL, NULL, 'Bidang Kominfo', 'Anggota', '2023', 'sarah_sabrina.jpg', 'active', '2026-01-13 00:29:25', NULL),
(30, NULL, '24332934', 'Tegar Abdillah Mademi', NULL, NULL, 'Bidang Kominfo', 'Anggota', '2024', 'tegar_abdillah.jpg', 'active', '2026-01-13 00:36:52', NULL),
(31, NULL, '24265297', 'Tahfizh Habibie', NULL, NULL, 'Bidang Kominfo', 'Anggota', '2024', 'tahfizh_habibie.png', 'active', '2026-01-13 00:40:27', NULL),
(32, NULL, '23886802', 'Latifa Keysha', NULL, NULL, 'Bidang Komdis', 'Ketua Bidang', '2023', 'latifa_keysha.jpg', 'active', '2026-01-13 00:45:49', NULL),
(33, NULL, '23346228', 'Qalbi Rasyadan', NULL, NULL, 'Bidang Komdis', 'Anggota', '2023', 'qalbi_rasyadan.png', 'active', '2026-01-13 00:47:46', NULL),
(34, NULL, '24010910091212', 'Intan Apriliani', '', '', 'Bidang Komdis', 'Anggota', '2024', 'bf9d0fb1bd789965_1768240293.jpeg', 'active', '2026-01-13 00:51:33', NULL),
(35, NULL, '24010910061211', 'Muhammad Aufi', '', '', 'Bidang Komdis', 'Anggota', '2024', '0727498b50d96b6e_1768240338.jpeg', 'active', '2026-01-13 00:52:18', NULL),
(36, NULL, '2401091003', 'Allya Trinanda', '', '', 'Bidang Komdis', 'Anggota', '2024', '40675e882af7ae79_1768240500.jpeg', 'active', '2026-01-13 00:53:47', '2026-01-13 00:55:00'),
(37, NULL, '24010910099212', 'Ramadhan Al Fitra', '', '', 'Bidang Komdis', 'Anggota', '2024', 'ae37403e76151735_1768240652.jpeg', 'active', '2026-01-13 00:57:32', NULL),
(38, NULL, '24010910060200', 'Haura Adisti', '', '', 'Bidang Komdis', 'Anggota', '2024', 'dfd64eb007492f5d_1768240733.jpeg', 'active', '2026-01-13 00:58:53', NULL),
(39, NULL, '2401091005', 'Farhad Khan', '', '', 'Bidang Psdm', 'Anggota', '2024', '8e08b9c6c91342ee_1768240894.jpeg', 'active', '2026-01-13 01:01:34', '2026-01-21 00:15:09'),
(40, NULL, '2401091012', 'Dimas Ghazial Ghifari', '', '', 'Bidang Psdm', 'Ketua', '2023', '2ce0f99982cc1881_1768240934.jpeg', 'active', '2026-01-13 01:02:14', '2026-01-21 00:15:39'),
(41, NULL, '2401091006222', 'Chayo Qalbi', '', '', 'Bidang Psdm', 'Anggota', '2024', '3696d15f4d981413_1768241019.jpeg', 'active', '2026-01-13 01:03:39', NULL),
(42, NULL, '240109100622', 'Angga Islami', '', '', 'Bidang Psdm', 'Anggota', '2024', '4ef9a5864c1ca42f_1768241128.jpeg', 'active', '2026-01-13 01:05:28', NULL),
(43, NULL, '240109100321212', 'Shalu Safitri', '', '', 'Bidang Psdm', 'Anggota', '2024', '1298db52690541ac_1768241173.jpeg', 'active', '2026-01-13 01:06:13', NULL),
(44, NULL, '2401093006', 'Haifa Hafitriyanti', '', '', 'Bidang Psdm', 'Anggota', '2024', 'fec6146acbf00c7a_1768241363.jpeg', 'active', '2026-01-13 01:09:23', NULL),
(45, NULL, '240109100321233', 'Amelia Amanatul', '', '', 'Bidang Psdm', 'Anggota', '2024', '8f251d91fa68aeb0_1768241456.jpeg', 'active', '2026-01-13 01:10:56', NULL),
(46, NULL, '240109100992122', 'Natya Kivany', '', '', 'Bidang Danus', 'Anggota', '2024', '08ed9e3614d0e9d0_1768241548.jpeg', 'active', '2026-01-13 01:12:28', NULL),
(47, NULL, '240109100921', 'Felisha Hardina', '', '', 'Bidang Danus', 'Anggota', '2023', '05a5e6780630c991_1768241615.jpeg', 'active', '2026-01-13 01:13:35', NULL),
(48, NULL, '2401091009921212', 'Nurman Ramadona', '', '', 'Bidang Minat Bakat', 'Ketua', '2023', 'bca320bba8836ee0_1768241864.jpeg', 'active', '2026-01-13 01:17:44', NULL),
(49, NULL, '2401091008231', 'Muhammad Galang', '', '', 'Bidang Minat Bakat', 'Anggota', '2024', 'a37966321373697c_1768241924.jpeg', 'active', '2026-01-13 01:18:44', NULL),
(50, NULL, '2401091009212123', 'Thania Syamratul', '', '', 'Bidang Minat Bakat', 'Anggota', '2024', 'ca9c098f548a38e8_1768242020.jpeg', 'active', '2026-01-13 01:20:20', NULL),
(51, NULL, '240109100921244', 'Aulia Randu', '', '', 'Bidang Minat Bakat', 'Anggota', '2023', '0964c2c172c965ac_1768242057.jpeg', 'active', '2026-01-13 01:20:57', NULL),
(52, NULL, '24010910032244', 'M Ilham Fadli', '', '', 'Bidang Minat Bakat', 'Anggota', '2024', '2e257df4036e1227_1768242213.jpeg', 'active', '2026-01-13 01:23:33', NULL),
(53, NULL, '24010910099233', 'Muhammad Radhitya Rafif', '', '', 'Bidang Minat Bakat', 'Anggota', '2024', 'ae92b0a75549dfdc_1768242290.jpeg', 'active', '2026-01-13 01:24:50', NULL),
(54, NULL, '122312', 'user1', '091019109', '-', 'Bidang Humas', 'Anggota', '2026', '', 'active', '2026-01-14 15:59:32', NULL),
(55, NULL, '24010910099', 'Dinda Fauziah Citra', '08123421452', 'Kampus Limau Manis Padang', 'Bidang Danus', 'Anggota', '2024', 'b8b78850124bdeb1_1768908439.jpeg', 'active', '2026-01-20 18:27:19', NULL),
(56, NULL, '24618991284', 'Muhammad Fath', '898362583', 'Kampus Limau Manis Padang', 'Bidang Danus', 'Anggota', '2024', 'e779729ddeef5558_1768908535.jpeg', 'active', '2026-01-20 18:28:55', NULL),
(57, NULL, '23816241972', 'Oryza Consewa', '08318123593', 'Kampus Limau Manis Padang', 'Bidang Danus', 'Ketua', '', 'c27774458cf38f86_1768908641.png', 'active', '2026-01-20 18:30:41', NULL),
(58, NULL, '2401093022', 'Annisa Marsya', '098765432', 'Limau Manis', 'Bidang Komdis', 'Anggota', '2024', '4c9513ce84576493_1768915047.jpeg', 'active', '2026-01-20 20:17:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`) VALUES
(1, 'Farhan Najman', 'farhannajman2217@gmail.com', 'KIW', 'KIW', 1, '2026-01-14 09:23:32');

-- --------------------------------------------------------

--
-- Table structure for table `recruitments`
--

CREATE TABLE `recruitments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `division_choice_1` varchar(50) NOT NULL,
  `division_choice_2` varchar(50) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `cv_file` varchar(255) DEFAULT NULL,
  `stage` enum('administrasi','event','wawancara','lulus','tidak_lulus') DEFAULT 'administrasi',
  `event_score` int(11) DEFAULT 0,
  `interview_score` int(11) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recruitments`
--

INSERT INTO `recruitments` (`id`, `user_id`, `name`, `nim`, `email`, `phone`, `division_choice_1`, `division_choice_2`, `reason`, `cv_file`, `stage`, `event_score`, `interview_score`, `notes`, `created_at`, `updated_at`) VALUES
(1, 9, 'coba', '2401091009', 'coba@gmail.com', '083139980834', 'Bidang Psdm', 'Bidang Humas', 'karna ingin coba', '69635ad8d47d4_1768119000.pdf', 'tidak_lulus', 80, 90, 'lulus', '2026-01-11 15:10:00', '2026-01-11 15:28:53'),
(2, 2, 'tessss', '2401091005', 'tes@gmail.com', '083139980834', 'Bidang Psdm', 'Bidang Humas', 'ngetes', '69635c1005779_1768119312.pdf', 'lulus', 90, 80, '', '2026-01-11 15:15:12', '2026-01-11 15:15:52'),
(3, 10, 'tessss', '2401091005', 'tesa@gmail.com', '083139980834', 'Bidang Psdm', 'Bidang Humas', 'nugftfi', '69635ddd7cae4_1768119773.pdf', 'lulus', 98, 0, '', '2026-01-11 15:22:53', '2026-01-11 15:28:39'),
(4, 11, 'tessss lagi dan lagi', '2401091002', 'tesssa@gmail.com', '083139980834', 'Bidang Humas', 'Bidang Humas', 'ahwdvha', '696364072c76c_1768121351.pdf', 'tidak_lulus', 0, 0, '', '2026-01-11 15:49:11', '2026-01-21 00:26:20'),
(5, 13, 'user1', '122312', 'user1@gmail.com', '091019109', 'Bidang Humas', 'Bidang Minat Bakat', 'sasa', '696759f18f85e_1768380913.pdf', 'lulus', 11, 0, '', '2026-01-14 15:55:13', '2026-01-14 15:59:32'),
(6, 14, 'Farhan', '2401093000', 'ijep@gmail.com', '081254969188', 'Bidang Psdm', 'Bidang Humas', 'ingin berteman', '696f7ecb2e15b_1768914635.pdf', 'tidak_lulus', 0, 0, '', '2026-01-20 20:10:35', '2026-01-20 20:11:15'),
(7, 15, 'dasaawwesacv', '240109100311122', 'cobaskdkek@gmail.com', '081254969178', 'Bidang Minat Bakat', 'Bidang Humas', 'aA', '696f931ab9b4c_1768919834.pdf', 'lulus', 100, 100, '', '2026-01-20 21:37:14', '2026-01-20 21:38:18'),
(8, 16, 'Haifa Hafitriyanti', '2401093006', 'haifa@gmail.com', '081254969178', 'Bidang Psdm', 'Bidang Kominfo', 'Ingin menambah teman', '696fbce8733fe_1768930536.pdf', 'administrasi', 0, 0, NULL, '2026-01-21 00:35:36', '2026-01-21 00:35:36'),
(9, 17, 'Farhad Khan', '2401091005', 'farhad@gmail.comm', '088279246645', 'Bidang Minat Bakat', 'Bidang Psdm', 'Ingin menambah pengalaman', '696fbd56218dd_1768930646.pdf', 'administrasi', 0, 0, NULL, '2026-01-21 00:37:26', '2026-01-21 00:37:26'),
(10, 18, 'Farhan Najman', '2401091006', 'farhan@gmail.com', '081372747968', 'Bidang Kominfo', 'Bidang Humas', 'Ingin mausk aja', '696fbdbb12ed5_1768930747.pdf', 'administrasi', 0, 0, NULL, '2026-01-21 00:39:07', '2026-01-21 00:39:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `avatar`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@hmjtkinfo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, NULL, '2025-12-19 17:07:58', NULL),
(2, 'allya', 'allya@gmail.com', '$2y$10$gc19uwvmOCRicoCdtHqmkO0R4hsSxOg8qnAdq.abLrYr.yBOltnci', 'admin', '1234567890', NULL, '2026-01-21 00:40:33', '2025-12-19 17:10:24', '2026-01-21 00:40:33'),
(16, 'Haifa Hafitriyanti', 'haifa@gmail.com', '$2y$10$hM/PPqq.SyGJc9cshMCMN.VfRwSsX8f8.mXrctWxpiWYx1J6FJbBy', 'user', '081254969178', NULL, NULL, '2026-01-21 00:35:36', NULL),
(17, 'Farhad Khan', 'farhad@gmail.comm', '$2y$10$5Ka8d8DYzIkAGw5SMsMpTuXBO4u4ah5rwtn1towRz08XFxTMTD44.', 'user', '088279246645', NULL, NULL, '2026-01-21 00:37:26', NULL),
(18, 'Farhan Najman', 'farhan@gmail.com', '$2y$10$Da/OT6nUdTGOi65VepyuueNkkSPRVOQUnWF6J3IGG/Q7hlx0Lwr1W', 'user', '081372747968', NULL, NULL, '2026-01-21 00:39:07', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`event_id`,`member_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recruitments`
--
ALTER TABLE `recruitments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `stage` (`stage`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `recruitments`
--
ALTER TABLE `recruitments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `gallery`
--
ALTER TABLE `gallery`
  ADD CONSTRAINT `gallery_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `gallery_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
