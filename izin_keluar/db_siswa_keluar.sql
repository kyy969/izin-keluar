-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2025 at 02:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_siswa_keluar`
--

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas`
--

CREATE TABLE `aktivitas` (
  `id` int(11) NOT NULL,
  `pengguna_id` int(11) DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aktivitas`
--

INSERT INTO `aktivitas` (`id`, `pengguna_id`, `aksi`, `deskripsi`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 05:04:37'),
(2, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 05:06:10'),
(3, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 05:06:28'),
(4, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 05:18:01'),
(5, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 05:18:02'),
(6, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 05:20:55'),
(7, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 05:21:51'),
(8, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 05:56:23'),
(9, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 05:56:49'),
(10, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 05:56:54'),
(11, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 05:57:06'),
(12, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 08:28:57'),
(13, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 08:39:13'),
(14, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 08:39:24'),
(15, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 08:40:23'),
(16, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 08:40:44'),
(17, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 08:41:15'),
(18, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 08:51:27'),
(19, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 08:53:05'),
(20, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 08:53:10'),
(21, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-25 09:10:27'),
(22, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 09:10:29'),
(23, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 2', NULL, NULL, '2025-09-25 09:10:38'),
(24, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-25 11:12:48'),
(25, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 02:24:19'),
(26, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 02:24:37'),
(27, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 02:24:41'),
(28, NULL, 'AJUKAN_IZIN', 'Mengajukan izin dengan kode IZ20250926042547642', NULL, NULL, '2025-09-26 02:25:47'),
(29, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 02:26:12'),
(30, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 02:26:14'),
(31, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 5', NULL, NULL, '2025-09-26 02:26:28'),
(32, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 02:28:54'),
(33, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 02:28:58'),
(34, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 02:29:11'),
(35, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 02:29:14'),
(36, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 02:29:42'),
(37, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 02:29:44'),
(38, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 05:11:30'),
(39, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 05:47:18'),
(40, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 05:47:22'),
(41, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:05:34'),
(42, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:05:36'),
(43, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:06:18'),
(44, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:06:24'),
(45, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:13:58'),
(46, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:14:00'),
(47, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:16:21'),
(48, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:16:36'),
(49, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:17:04'),
(50, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:17:14'),
(51, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:17:42'),
(52, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:19:56'),
(53, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:20:44'),
(54, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:20:47'),
(55, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:26:54'),
(56, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:26:56'),
(57, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:27:46'),
(58, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:28:08'),
(59, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:28:16'),
(60, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:28:22'),
(61, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:29:07'),
(62, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:32:02'),
(63, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:33:08'),
(64, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:33:18'),
(65, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 06:33:32'),
(66, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 06:33:37'),
(67, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 09:47:53'),
(68, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 09:58:01'),
(69, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 09:58:08'),
(70, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 10:02:51'),
(71, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 10:02:54'),
(72, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 10:03:45'),
(73, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 10:03:49'),
(74, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 10:04:35'),
(75, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 10:04:39'),
(76, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 10:04:55'),
(77, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 10:05:49'),
(78, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 10:06:19'),
(79, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 10:06:24'),
(80, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 10:06:37'),
(81, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 10:09:16'),
(82, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 13:42:33'),
(83, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 13:49:11'),
(84, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 13:49:15'),
(85, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 13:50:16'),
(86, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 13:50:19'),
(87, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 13:58:26'),
(88, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 13:58:30'),
(89, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-26 13:59:15'),
(90, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-26 13:59:17'),
(91, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 6', NULL, NULL, '2025-09-26 14:39:45'),
(92, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-27 02:26:39'),
(93, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-27 02:44:19'),
(94, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-27 02:44:36'),
(95, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-27 02:45:45'),
(96, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-27 02:45:47'),
(97, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 7', NULL, NULL, '2025-09-27 02:46:42'),
(98, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-27 13:16:24'),
(99, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 12:51:39'),
(100, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 13:16:20'),
(101, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 13:16:26'),
(102, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 13:16:53'),
(103, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 13:16:55'),
(104, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 13:20:57'),
(105, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 13:21:01'),
(106, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 13:47:10'),
(107, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 13:47:14'),
(108, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 13:47:26'),
(109, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 13:47:28'),
(110, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:04:08'),
(111, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 14:04:12'),
(112, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:04:39'),
(113, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 14:04:44'),
(114, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:04:57'),
(115, NULL, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 14:07:52'),
(116, NULL, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:07:54'),
(117, 1, 'LOGIN', 'User login ke sistem', NULL, NULL, '2025-09-28 14:07:56'),
(118, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:09:15'),
(119, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-28 14:09:24'),
(120, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:09:34'),
(121, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-28 14:09:39'),
(122, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:09:41'),
(123, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-28 14:10:10'),
(124, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:10:29'),
(125, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-28 14:11:08'),
(126, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:48:34'),
(127, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-28 14:48:36'),
(128, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-28 14:48:38'),
(129, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-28 14:48:44'),
(130, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-29 00:26:39'),
(131, 1, 'BUAT_IZIN', 'Membuat izin untuk siswa ID: 2', NULL, NULL, '2025-09-29 00:38:28'),
(132, 1, 'BUAT_IZIN', 'Membuat izin untuk siswa ID: 2 dengan kode: IZIN_20250929_2_1759106785', NULL, NULL, '2025-09-29 00:46:25'),
(133, 1, 'BUAT_IZIN', 'Membuat izin untuk siswa ID: 5 dengan kode: IZIN_20250929_5_1759106864', NULL, NULL, '2025-09-29 00:47:44'),
(134, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 3 dengan kode: IZIN_20250929_3_1759107258', NULL, NULL, '2025-09-29 00:54:18'),
(135, 1, 'APPROVAL_IZIN', 'Menolak izin ID: 12', NULL, NULL, '2025-09-29 00:54:50'),
(136, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-29 04:00:49'),
(137, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-29 04:23:27'),
(138, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-29 04:23:34'),
(139, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-29 09:49:59'),
(140, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-29 10:51:57'),
(141, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-29 11:03:42'),
(142, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-29 11:03:44'),
(143, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-29 12:34:27'),
(144, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 10 dengan kode: IZIN_20250929_10_1759149391', NULL, NULL, '2025-09-29 12:36:31'),
(145, 1, 'APPROVAL_IZIN', 'Menolak izin ID: 13', NULL, NULL, '2025-09-29 12:37:11'),
(146, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-09-29 12:42:08'),
(147, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-09-30 02:29:48'),
(148, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-08 11:05:47'),
(149, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-08 11:29:18'),
(150, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-08 11:29:23'),
(151, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-08 11:29:35'),
(152, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-10 10:43:16'),
(153, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-10 10:45:41'),
(154, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 4 dengan kode: IZIN_20251010_4_1760094651', NULL, NULL, '2025-10-10 11:10:51'),
(155, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 14', NULL, NULL, '2025-10-10 11:12:07'),
(156, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-10 11:51:37'),
(157, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-10 11:52:40'),
(158, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-12 09:08:14'),
(159, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-12 09:22:50'),
(160, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-12 09:24:25'),
(161, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-12 09:38:20'),
(162, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-13 08:51:00'),
(163, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-14 09:34:46'),
(164, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-15 02:04:13'),
(165, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-21 09:29:33'),
(166, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-21 09:37:43'),
(167, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-21 09:43:06'),
(168, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-21 09:46:32'),
(169, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-21 09:46:38'),
(170, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-22 08:31:19'),
(171, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-22 08:33:55'),
(172, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-22 08:34:02'),
(173, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-22 08:45:15'),
(174, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-22 08:45:17'),
(175, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-22 08:51:59'),
(176, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-22 08:52:04'),
(177, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-22 08:55:01'),
(178, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-22 08:58:23'),
(179, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-22 11:00:01'),
(180, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-22 11:22:32'),
(181, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-22 11:22:45'),
(182, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-28 23:56:05'),
(183, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 00:17:53'),
(184, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-29 01:20:41'),
(185, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 01:20:52'),
(186, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 13 dengan kode: IZIN_20251029_13_1761701960', NULL, NULL, '2025-10-29 01:39:20'),
(187, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 15', NULL, NULL, '2025-10-29 01:39:40'),
(188, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 4 dengan kode: IZIN_20251029_4_1761702320', NULL, NULL, '2025-10-29 01:45:20'),
(189, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 5 dengan kode: IZIN_20251029_5_1761710200', NULL, NULL, '2025-10-29 03:56:40'),
(190, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 15 dengan kode: IZIN_20251029_15_1761711306', NULL, NULL, '2025-10-29 04:15:06'),
(191, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 20', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:15:13'),
(192, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 16 dengan kode: IZIN_20251029_16_1761712995', NULL, NULL, '2025-10-29 04:43:15'),
(193, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 22', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:43:28'),
(194, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 17 dengan kode: IZIN_20251029_17_1761714563', NULL, NULL, '2025-10-29 05:09:24'),
(195, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 10:11:52'),
(196, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 18 dengan kode: IZIN_20251029_18_1761732870', NULL, NULL, '2025-10-29 10:14:30'),
(197, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-29 10:17:24'),
(198, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 10:17:51'),
(199, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 11:36:12'),
(200, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 12:32:25'),
(201, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-29 13:27:09'),
(202, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 13:27:12'),
(203, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-29 13:28:53'),
(204, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-29 13:28:56'),
(205, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 19 dengan kode: IZIN_20251029_19_1761744895', NULL, NULL, '2025-10-29 13:34:55'),
(206, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-30 09:22:23'),
(207, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 20 dengan kode: IZIN_20251030_20_1761816241', NULL, NULL, '2025-10-30 09:24:01'),
(208, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 13 dengan kode: IZIN_20251030_13_1761816284', NULL, NULL, '2025-10-30 09:24:44'),
(209, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 4 dengan kode: IZIN_20251030_4_1761817397', NULL, NULL, '2025-10-30 09:43:17'),
(210, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:43:27'),
(211, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 19 dengan kode: IZIN_20251030_19_1761817645', NULL, NULL, '2025-10-30 09:47:25'),
(212, 1, 'APPROVAL_IZIN', 'Menolak izin ID: 31', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:48:06'),
(213, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 17 dengan kode: IZIN_20251030_17_1761817771', NULL, NULL, '2025-10-30 09:49:31'),
(214, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 32', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:49:38'),
(215, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-10-30 10:15:38'),
(216, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-30 10:15:40'),
(217, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 21 dengan kode: IZIN_20251030_21_1761819783', NULL, NULL, '2025-10-30 10:23:04'),
(218, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 34', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 10:40:52'),
(219, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-30 11:00:07'),
(220, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 22 dengan kode: IZIN_20251030_22_1761822080', NULL, NULL, '2025-10-30 11:01:20'),
(221, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 35', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 11:39:00'),
(222, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-30 13:09:44'),
(223, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 23 dengan kode: IZIN_20251030_23_1761830810', NULL, NULL, '2025-10-30 13:26:50'),
(224, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 14:10:19'),
(225, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-31 00:32:01'),
(226, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 23 dengan kode: IZIN_20251031_23_1761870824', NULL, NULL, '2025-10-31 00:33:45'),
(227, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 37', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 00:38:17'),
(228, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 24 dengan kode: IZIN_20251031_24_1761871149', NULL, NULL, '2025-10-31 00:39:09'),
(229, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 38', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 01:31:47'),
(230, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 25 dengan kode: IZIN_20251031_25_1761874352', NULL, NULL, '2025-10-31 01:32:32'),
(231, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 39', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 01:36:46'),
(232, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-31 09:07:23'),
(233, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 26 dengan kode: IZIN_20251031_26_1761901910', NULL, NULL, '2025-10-31 09:11:50'),
(234, 1, 'AUTO_GENERATE_QR', 'Generate 1 QR Code otomatis untuk izin menunggu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 09:18:29'),
(235, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 40', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 09:21:03'),
(236, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 27 dengan kode: IZIN_20251031_27_1761902512', NULL, NULL, '2025-10-31 09:21:52'),
(237, 1, 'AUTO_GENERATE_QR', 'Generate 1 QR Code otomatis untuk izin menunggu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 09:21:55'),
(238, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 41', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 09:38:42'),
(239, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 28 dengan kode: IZIN_20251031_28_1761904167', NULL, NULL, '2025-10-31 09:49:27'),
(240, 1, 'AUTO_GENERATE_QR', 'Generate 1 QR Code otomatis untuk izin menunggu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 09:49:31'),
(241, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 42', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 10:16:25'),
(242, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 29 dengan kode: IZIN_20251031_29_1761905925', NULL, NULL, '2025-10-31 10:18:45'),
(243, 1, 'AUTO_GENERATE_QR', 'Generate 1 QR Code otomatis untuk izin menunggu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 10:18:52'),
(244, 1, 'REGENERATE_ALL_QR', 'Regenerate 1 QR Code dengan format baru', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 10:26:33'),
(245, 1, 'REGENERATE_ALL_QR', 'Regenerate 1 QR Code dengan format baru', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 10:27:01'),
(246, 1, 'APPROVAL_IZIN', 'Menolak izin ID: 43', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 10:29:42'),
(247, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-10-31 14:21:28'),
(248, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 30 dengan kode: IZIN_20251031_30_1761920546', NULL, NULL, '2025-10-31 14:22:26'),
(249, 1, 'AUTO_GENERATE_QR', 'Generate 1 QR Code otomatis untuk izin menunggu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 14:22:32'),
(250, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-01 10:19:16'),
(251, 1, 'REGENERATE_ALL_QR', 'Regenerate 1 QR Code dengan format baru', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 10:19:32'),
(252, 1, 'APPROVAL_IZIN', 'Menolak izin ID: 44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 10:20:21'),
(253, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 24 dengan kode: IZIN_20251101_24_1761992448', NULL, NULL, '2025-11-01 10:20:48'),
(254, 1, 'AUTO_GENERATE_QR', 'Generate 1 QR Code otomatis untuk izin menunggu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 10:20:53'),
(255, 1, 'REGENERATE_ALL_QR', 'Regenerate 1 QR Code dengan format baru', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 10:21:00'),
(256, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-01 11:13:57'),
(257, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-01 11:14:13'),
(258, 1, 'REGENERATE_ALL_QR', 'Regenerate 1 QR Code dengan format sederhana', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 11:14:55'),
(259, 1, 'REGENERATE_ALL_QR', 'Regenerate 1 QR Code dengan format baru', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 11:19:23'),
(260, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-02 02:00:36'),
(261, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-02 02:04:50'),
(262, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-02 02:04:52'),
(263, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-02 02:04:57'),
(264, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-02 02:05:00'),
(265, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-02 11:03:20'),
(266, 1, 'APPROVAL_IZIN', 'Menolak izin ID: 45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-02 11:09:44'),
(267, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 30 dengan kode: IZIN_20251102_30_1762082177', NULL, NULL, '2025-11-02 11:16:17'),
(268, 1, 'AUTO_GENERATE_QR', 'Generate 1 QR Code otomatis untuk izin menunggu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-02 11:16:27'),
(269, 1, 'REGENERATE_ALL_QR', 'Regenerate 1 QR Code dengan format baru', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-02 11:25:19'),
(270, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 36 (IZIN_20251030_23_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-02 11:28:01'),
(271, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 45 (IZIN_20251101_24_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-02 11:32:18'),
(272, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 44 (IZIN_20251031_30_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-02 11:32:18'),
(273, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-03 10:57:44'),
(274, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:59:06'),
(275, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 28 dengan kode: IZIN_20251103_28_1762168724', NULL, NULL, '2025-11-03 11:18:44'),
(276, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 11:24:08'),
(277, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 31 dengan kode: IZIN_20251103_31_1762172445', NULL, NULL, '2025-11-03 12:20:45'),
(278, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 49', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 13:30:17'),
(279, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-03 23:01:08'),
(280, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 49 (IZIN_20251103_31_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 23:04:09'),
(281, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 40 (IZIN_20251031_26_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 23:04:13'),
(282, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 26 dengan kode: IZIN_20251104_26_1762211106', NULL, NULL, '2025-11-03 23:05:06'),
(283, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-04 00:29:22'),
(284, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 31 dengan kode: IZIN_20251104_31_1762216705', NULL, NULL, '2025-11-04 00:38:25'),
(285, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 51', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 00:40:17'),
(286, 1, 'APPROVAL_IZIN', 'Menolak izin ID: 50', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 00:40:33'),
(287, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-04 02:39:58'),
(288, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 32 dengan kode: IZIN_20251104_32_1762224466', NULL, NULL, '2025-11-04 02:47:46'),
(289, 1, 'APPROVAL_IZIN', 'Menyetujui izin ID: 53', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 02:49:03'),
(290, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 34 dengan kode: IZIN_20251104_34_1762225827', NULL, NULL, '2025-11-04 03:10:27'),
(291, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 54 (IZIN_20251104_34_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 03:33:32'),
(292, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 54 (IZIN_20251104_34_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 03:49:36'),
(293, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 53 (IZIN_20251104_32_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 03:49:36'),
(294, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 51 (IZIN_20251104_31_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 03:49:36'),
(295, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 50 (IZIN_20251104_26_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 03:49:36'),
(296, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 33 dengan kode: IZIN_20251104_33_1762228221', NULL, NULL, '2025-11-04 03:50:21'),
(297, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 55 (IZIN_20251104_33_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 03:50:29'),
(298, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 35 dengan kode: IZIN_20251104_35_1762228731', NULL, NULL, '2025-11-04 03:58:51'),
(299, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 56 (IZIN_20251104_35_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 03:59:00'),
(300, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-04 11:02:59'),
(301, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 31 dengan kode: IZIN_20251104_31_1762254237', NULL, NULL, '2025-11-04 11:03:57'),
(302, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 57 (IZIN_20251104_31_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-04 11:04:11'),
(303, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 34 dengan kode: IZIN_20251104_34_1762254585', NULL, NULL, '2025-11-04 11:09:45'),
(304, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 58 (IZIN_20251104_34_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-04 11:10:06'),
(305, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 32 dengan kode: IZIN_20251104_32_1762255042', NULL, NULL, '2025-11-04 11:17:22'),
(306, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 59 (IZIN_20251104_32_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-04 11:18:06'),
(307, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 36 dengan kode: IZIN_20251104_36_1762255734', NULL, NULL, '2025-11-04 11:28:54'),
(308, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 61 (IZIN_20251104_36_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-04 11:29:05'),
(309, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 37 dengan kode: IZIN_20251104_37_1762255790', NULL, NULL, '2025-11-04 11:29:50'),
(310, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-05 12:14:58'),
(311, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 62 (IZIN_20251104_37_176) dengan jam kembali: 07:30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 12:16:20'),
(312, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-05 12:52:32'),
(313, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-05 12:52:40'),
(314, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-05 22:13:23'),
(315, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-05 22:32:26'),
(316, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 31 dengan kode: IZIN_20251106_31_1762385392', NULL, NULL, '2025-11-05 23:29:52'),
(317, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 63 (IZIN_20251106_31_176) dengan jam kembali: 09:15', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 23:30:13'),
(318, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-06 02:58:42'),
(319, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 32 dengan kode: IZIN_20251106_32_1762398631', NULL, NULL, '2025-11-06 03:10:31'),
(320, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 64 (IZIN_20251106_32_176) dengan jam kembali: 09:10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-06 03:11:22'),
(321, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-06 11:07:55'),
(322, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 38 dengan kode: IZIN_20251106_38_1762427938', NULL, NULL, '2025-11-06 11:18:58'),
(323, 1, 'TOLAK_IZIN', 'Menolak izin ID: 65 (IZIN_20251106_38_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-06 11:19:32'),
(324, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-06 22:20:44'),
(325, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-06 22:38:20'),
(326, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-06 22:38:26'),
(327, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-07 02:27:42'),
(328, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 65 (IZIN_20251106_38_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:29:50'),
(329, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 64 (IZIN_20251106_32_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:29:50'),
(330, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 62 (IZIN_20251104_37_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:29:50'),
(331, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 59 (IZIN_20251104_32_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:29:50'),
(332, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 58 (IZIN_20251104_34_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:29:50'),
(333, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 56 (IZIN_20251104_35_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:29:50'),
(334, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 55 (IZIN_20251104_33_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:29:50'),
(335, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 39 dengan kode: IZIN_20251107_39_1762482776', NULL, NULL, '2025-11-07 02:32:56'),
(336, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 66 (IZIN_20251107_39_176) dengan jam kembali: 10:30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 02:34:25'),
(337, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-07 09:29:57'),
(338, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 40 dengan kode: IZIN_20251107_40_1762507975', NULL, NULL, '2025-11-07 09:32:56'),
(339, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 68 (IZIN_20251107_40_176) dengan jam kembali: 09:12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-07 09:33:57'),
(340, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-08 02:44:31'),
(341, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-08 02:46:11'),
(342, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-08 02:49:02'),
(343, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 41 dengan kode: IZIN_20251108_41_1762570399', NULL, NULL, '2025-11-08 02:53:19'),
(344, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 69 (IZIN_20251108_41_176) dengan jam kembali: 13:59', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-08 02:53:51'),
(345, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-08 03:26:05'),
(346, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-08 03:27:07'),
(347, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-08 03:29:54'),
(348, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-08 03:51:33'),
(349, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 42 dengan kode: IZIN_20251108_42_1762574711', NULL, NULL, '2025-11-08 04:05:11'),
(350, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 70 (IZIN_20251108_42_176) dengan jam kembali: 10:00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-08 04:05:43'),
(351, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-08 10:23:29'),
(352, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-09 02:56:39'),
(353, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-09 03:49:07'),
(354, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-09 03:49:09'),
(355, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-09 09:19:50'),
(356, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-09 09:46:38'),
(357, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-09 09:46:40'),
(358, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-10 02:50:23'),
(359, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-10 03:10:17'),
(360, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-10 03:10:19'),
(361, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-10 04:18:45'),
(362, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 40 dengan kode: IZIN_20251110_40_1762748472', NULL, NULL, '2025-11-10 04:21:12'),
(363, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-10 10:15:59'),
(364, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 71 (IZIN_20251110_40_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 10:24:21'),
(365, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-10 13:15:27'),
(366, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 42 dengan kode: IZIN_20251110_42_1762781244', NULL, NULL, '2025-11-10 13:27:24'),
(367, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 72 (IZIN_20251110_42_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 13:30:16'),
(368, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 43 dengan kode: IZIN_20251110_43_1762782349', NULL, NULL, '2025-11-10 13:45:49'),
(369, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 73 (IZIN_20251110_43_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 13:48:09'),
(370, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 44 dengan kode: IZIN_20251110_44_1762784052', NULL, NULL, '2025-11-10 14:14:12'),
(371, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 74 (IZIN_20251110_44_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 14:18:15'),
(372, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 45 dengan kode: IZIN_20251110_45_1762785372', NULL, NULL, '2025-11-10 14:36:12'),
(373, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 75 (IZIN_20251110_45_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 14:40:48'),
(374, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-11 03:06:26'),
(375, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-11 03:34:23'),
(376, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-11 03:34:26'),
(377, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 46 dengan kode: IZIN_20251111_46_1762832183', NULL, NULL, '2025-11-11 03:36:23'),
(378, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 76 (IZIN_20251111_46_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 03:39:15'),
(379, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 47 dengan kode: IZIN_20251111_47_1762834052', NULL, NULL, '2025-11-11 04:07:32'),
(380, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 77 (IZIN_20251111_47_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 04:09:17'),
(381, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 48 dengan kode: IZIN_20251111_48_1762837389', NULL, NULL, '2025-11-11 05:03:09'),
(382, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 78 (IZIN_20251111_48_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 05:05:39'),
(383, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-11 06:41:25'),
(384, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 50 dengan kode: IZIN_20251111_50_1762843915', NULL, NULL, '2025-11-11 06:51:55'),
(385, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 79 (IZIN_20251111_50_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 07:10:30'),
(386, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 51 dengan kode: IZIN_20251111_51_1762845447', NULL, NULL, '2025-11-11 07:17:27'),
(387, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 80', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 07:44:12'),
(388, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 52 dengan kode: IZIN_20251111_52_1762847661', NULL, NULL, '2025-11-11 07:54:21'),
(389, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 81 (IZIN_20251111_52_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 08:02:53'),
(390, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 53 dengan kode: IZIN_20251111_53_1762848219', NULL, NULL, '2025-11-11 08:03:39'),
(391, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 54 dengan kode: IZIN_20251111_54_1762848910', NULL, NULL, '2025-11-11 08:15:10'),
(392, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 82 (IZIN_20251111_53_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 08:15:30'),
(393, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 83 (IZIN_20251111_54_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 08:26:21'),
(394, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-11 12:40:32'),
(395, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 55 dengan kode: IZIN_20251111_55_1762864909', NULL, NULL, '2025-11-11 12:41:49'),
(396, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 84 (IZIN_20251111_55_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:49:42'),
(397, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 56 dengan kode: IZIN_20251111_56_1762865434', NULL, NULL, '2025-11-11 12:50:34'),
(398, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-12 00:46:12'),
(399, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 85 (IZIN_20251111_56_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 00:46:39'),
(400, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 57 dengan kode: IZIN_20251112_57_1762908570', NULL, NULL, '2025-11-12 00:49:30'),
(401, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 86 (IZIN_20251112_57_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 00:49:45'),
(402, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 52 dengan kode: IZIN_20251112_52_1762908743', NULL, NULL, '2025-11-12 00:52:23'),
(403, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-12 04:09:40'),
(404, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 87 (IZIN_20251112_52_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 04:34:20'),
(405, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-12 07:13:38'),
(406, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 55 dengan kode: IZIN_20251112_55_1762931650', NULL, NULL, '2025-11-12 07:14:10'),
(407, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 88 (IZIN_20251112_55_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 07:27:36'),
(408, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 58 dengan kode: IZIN_20251112_58_1762932613', NULL, NULL, '2025-11-12 07:30:13'),
(409, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 89 (IZIN_20251112_58_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 08:07:10'),
(410, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 56 dengan kode: IZIN_20251112_56_1762936263', NULL, NULL, '2025-11-12 08:31:03'),
(411, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-12 10:42:48'),
(412, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 90 (IZIN_20251112_56_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 10:43:07'),
(413, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 59 dengan kode: IZIN_20251112_59_1762944224', NULL, NULL, '2025-11-12 10:43:44'),
(414, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 60 dengan kode: IZIN_20251112_60_1762945831', NULL, NULL, '2025-11-12 11:10:31'),
(415, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 92 (IZIN_20251112_60_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 11:19:05'),
(416, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 61 dengan kode: IZIN_20251112_61_1762946383', NULL, NULL, '2025-11-12 11:19:43'),
(417, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 62 dengan kode: IZIN_20251112_62_1762949672', NULL, NULL, '2025-11-12 12:14:32'),
(418, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 93 (IZIN_20251112_61_176)', '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-12 12:14:56'),
(419, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-13 02:33:50'),
(420, 1, 'TOLAK_IZIN', 'Menolak izin ID: 94 (IZIN_20251112_62_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 03:10:47'),
(421, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 63 dengan kode: IZIN_20251113_63_1763003504', NULL, NULL, '2025-11-13 03:11:44'),
(422, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 97 (IZIN_20251113_63_176)', '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-13 03:14:32');
INSERT INTO `aktivitas` (`id`, `pengguna_id`, `aksi`, `deskripsi`, `ip_address`, `user_agent`, `created_at`) VALUES
(423, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 64 dengan kode: IZIN_20251113_64_1763004284', NULL, NULL, '2025-11-13 03:24:44'),
(424, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-13 07:02:27'),
(425, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-14 01:08:41'),
(426, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 99 (IZIN_20251113_64_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:08:55'),
(427, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 99 (IZIN_20251113_64_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:12:27'),
(428, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 98 ()', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:12:31'),
(429, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 97 (IZIN_20251113_63_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:12:35'),
(430, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 94 (IZIN_20251112_62_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:12:46'),
(431, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 93 (IZIN_20251112_61_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:12:49'),
(432, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 92 (IZIN_20251112_60_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:12:52'),
(433, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 64 dengan kode: IZIN_20251114_64_1763082819', NULL, NULL, '2025-11-14 01:13:39'),
(434, 1, 'TOLAK_IZIN', 'Menolak izin ID: 100 (IZIN_20251114_64_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:18:03'),
(435, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 60 dengan kode: IZIN_20251114_60_1763083234', NULL, NULL, '2025-11-14 01:20:34'),
(436, 1, 'TOLAK_IZIN', 'Menolak izin ID: 101 (IZIN_20251114_60_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:21:10'),
(437, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 63 dengan kode: IZIN_20251114_63_1763083731', NULL, NULL, '2025-11-14 01:28:51'),
(438, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 101 (IZIN_20251114_60_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:44:33'),
(439, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 60 dengan kode: IZIN_20251114_60_1763084699', NULL, NULL, '2025-11-14 01:45:00'),
(440, 1, 'TOLAK_IZIN', 'Menolak izin ID: 102 (IZIN_20251114_63_176) dengan sanksi: Membuat surat pernyataan dan membersihkan toilet', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 01:45:55'),
(441, 1, 'TOLAK_IZIN', 'Menolak izin ID: 103 (IZIN_20251114_60_176) dengan sanksi: Dipanggil orang tuanya dan tidak boleh izin selama 7 hari', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 02:43:56'),
(442, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-14 02:48:19'),
(443, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-14 09:21:47'),
(444, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 61 dengan kode: IZIN_20251114_61_1763114273', NULL, NULL, '2025-11-14 09:57:53'),
(445, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 104 (IZIN_20251114_61_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 10:03:56'),
(446, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 61 dengan kode: IZIN_20251114_61_1763114657', NULL, NULL, '2025-11-14 10:04:17'),
(447, 1, 'TOLAK_IZIN', 'Menolak izin ID: 105 (IZIN_20251114_61_176) dengan sanksi: Lari sebanyak 5 kali di lapangan sekolah', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-14 10:07:10'),
(448, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-14 13:04:34'),
(449, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 62 dengan kode: IZIN_20251114_62_1763127149', NULL, NULL, '2025-11-14 13:32:29'),
(450, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-15 00:48:30'),
(451, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 106 (IZIN_20251114_62_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 01:16:25'),
(452, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 64 dengan kode: IZIN_20251115_64_1763170297', NULL, NULL, '2025-11-15 01:31:37'),
(453, 1, 'TOLAK_IZIN', 'Menolak izin ID: 107 (IZIN_20251115_64_176) dengan sanksi: fafa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 01:43:31'),
(454, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 61 dengan kode: IZIN_20251115_61_1763172212', NULL, NULL, '2025-11-15 02:03:32'),
(455, 1, 'TOLAK_IZIN', 'Menolak izin ID: 108 (IZIN_20251115_61_176) dengan sanksi: saya tidak ingin css', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 02:05:26'),
(456, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 63 dengan kode: IZIN_20251115_63_1763176423', NULL, NULL, '2025-11-15 03:13:43'),
(457, 1, 'TOLAK_IZIN', 'Menolak izin ID: 109 (IZIN_20251115_63_176) dengan sanksi: saya tidak ingin css', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 03:17:16'),
(458, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 60 dengan kode: IZIN_20251115_60_1763176928', NULL, NULL, '2025-11-15 03:22:08'),
(459, 1, 'TOLAK_IZIN', 'Menolak izin ID: 110 (IZIN_20251115_60_176) dengan sanksi: saya tidak ingin css', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 03:24:41'),
(460, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-15 06:41:16'),
(461, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 66 dengan kode: IZIN_20251115_66_1763190553', NULL, NULL, '2025-11-15 07:09:13'),
(462, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 111 (IZIN_20251115_66_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 07:09:40'),
(463, 1, 'LOGOUT', 'User logout dari sistem', NULL, NULL, '2025-11-15 07:30:14'),
(464, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-15 07:30:17'),
(465, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 65 dengan kode: IZIN_20251115_65_1763191934', NULL, NULL, '2025-11-15 07:32:14'),
(466, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 112 (IZIN_20251115_65_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 07:33:16'),
(467, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 68 dengan kode: IZIN_20251115_68_1763192672', NULL, NULL, '2025-11-15 07:44:32'),
(468, 1, 'TOLAK_IZIN', 'Menolak izin ID: 113 (IZIN_20251115_68_176) dengan sanksi: saya tidak ingin css', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 07:47:17'),
(469, 1, 'HAPUS_IZIN', 'Menghapus izin ID: 112 (IZIN_20251115_65_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 07:51:08'),
(470, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 65 dengan kode: IZIN_20251115_65_1763193096', NULL, NULL, '2025-11-15 07:51:36'),
(471, 1, 'TOLAK_IZIN', 'Menolak izin ID: 114 (IZIN_20251115_65_176) dengan sanksi: berlari mengelilingi lapangan sebanyak 5 kali', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 07:59:41'),
(472, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-15 08:51:37'),
(473, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-15 09:53:24'),
(474, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 69 dengan kode: IZIN_20251115_69_1763200510', NULL, NULL, '2025-11-15 09:55:10'),
(475, 1, 'TOLAK_IZIN', 'Menolak izin ID: 116 (IZIN_20251115_69_176) dengan sanksi: fafa (sanksi maksimal)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-15 10:19:41'),
(476, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-15 14:16:04'),
(477, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-15 23:07:33'),
(478, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-16 03:27:58'),
(479, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 70 dengan kode: IZIN_20251116_70_1763263989', NULL, NULL, '2025-11-16 03:33:09'),
(480, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 66 dengan kode: IZIN_20251116_66_1763264129', NULL, NULL, '2025-11-16 03:35:29'),
(481, 1, 'TOLAK_IZIN', 'Menolak izin ID: 118 (IZIN_20251116_66_176) dengan sanksi: hukuman ringan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-16 03:38:39'),
(482, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 117 (IZIN_20251116_70_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-16 03:38:49'),
(483, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 68 dengan kode: IZIN_20251116_68_1763265493', NULL, NULL, '2025-11-16 03:58:13'),
(484, 1, 'TOLAK_IZIN', 'Menolak izin ID: 119 (IZIN_20251116_68_176) dengan sanksi: berlari memutari lapangan sekolah 5x', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-16 04:00:23'),
(485, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-16 08:15:25'),
(486, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-16 08:16:31'),
(487, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 71 dengan kode: IZIN_20251116_71_1763281059', NULL, NULL, '2025-11-16 08:17:39'),
(488, 1, 'TOLAK_IZIN', 'Menolak izin ID: 120 (IZIN_20251116_71_176) dengan sanksi: berlari memutari lapangan sekolah 5x', '192.168.50.117', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-16 08:19:58'),
(489, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 67 dengan kode: IZIN_20251116_67_1763284783', NULL, NULL, '2025-11-16 09:19:43'),
(490, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-16 11:33:41'),
(491, 1, 'SETUJUI_IZIN', 'Menyetujui izin ID: 121 (IZIN_20251116_67_176)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-16 11:33:59'),
(492, 1, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: 72 dengan kode: IZIN_20251116_72_1763292971', NULL, NULL, '2025-11-16 11:36:11'),
(493, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-16 13:12:15'),
(494, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-16 22:20:03'),
(495, 1, 'TOLAK_IZIN', 'Menolak izin ID: 123 (IZIN_20251116_72_176) dengan sanksi: berlari memutari lapangan sekolah 5x (sanksi maksimal)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-16 22:23:26'),
(496, 1, 'LOGIN', 'Admin login ke sistem', NULL, NULL, '2025-11-17 01:35:44');

-- --------------------------------------------------------

--
-- Table structure for table `izin_keluar`
--

CREATE TABLE `izin_keluar` (
  `id` int(11) NOT NULL,
  `kode_izin` varchar(20) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `jenis_izin_id` int(11) NOT NULL,
  `durasi_izin` int(11) NOT NULL DEFAULT 60 COMMENT 'Durasi izin dalam menit',
  `tanggal_izin` date NOT NULL,
  `jam_keluar` time NOT NULL,
  `jam_kembali_seharusnya` time DEFAULT NULL,
  `jam_kembali` time NOT NULL,
  `alasan` text NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak','selesai','dibatalkan') DEFAULT 'menunggu',
  `disetujui_oleh` int(11) DEFAULT NULL,
  `tanggal_disetujui` datetime DEFAULT NULL,
  `catatan_penolakan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `qr_code_data` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `izin_keluar`
--

INSERT INTO `izin_keluar` (`id`, `kode_izin`, `siswa_id`, `jenis_izin_id`, `durasi_izin`, `tanggal_izin`, `jam_keluar`, `jam_kembali_seharusnya`, `jam_kembali`, `alasan`, `lampiran`, `status`, `disetujui_oleh`, `tanggal_disetujui`, `catatan_penolakan`, `created_at`, `updated_at`, `qr_code_data`) VALUES
(111, 'IZIN_20251115_66_176', 66, 1, 1, '2025-11-15', '14:09:00', NULL, '14:10:00', 'pulang ambil buku', NULL, 'disetujui', NULL, '2025-11-15 14:09:40', NULL, '2025-11-15 07:09:13', '2025-11-15 07:09:40', NULL),
(113, 'IZIN_20251115_68_176', 68, 1, 1, '2025-11-15', '14:44:00', NULL, '14:45:00', 'ambil uang untuk bayar kas', NULL, 'ditolak', NULL, NULL, 'karna terlambat tidak sesuai dengan waktu yang di janjikan \r\n', '2025-11-15 07:44:32', '2025-11-15 07:47:17', NULL),
(114, 'IZIN_20251115_65_176', 65, 1, 1, '2025-11-15', '14:51:00', NULL, '14:52:00', 'pulang untuk ambil buku', NULL, 'ditolak', NULL, NULL, 'terlambat', '2025-11-15 07:51:36', '2025-11-15 07:59:41', NULL),
(116, 'IZIN_20251115_69_176', 69, 1, 1, '2025-11-15', '16:55:00', NULL, '16:56:00', 'HS', NULL, 'ditolak', NULL, NULL, 'fj', '2025-11-15 09:55:10', '2025-11-15 10:19:41', NULL),
(118, 'IZIN_20251116_66_176', 66, 1, 1, '2025-11-16', '10:35:00', NULL, '10:36:00', 'ambil buku', NULL, 'ditolak', NULL, NULL, 'gg', '2025-11-16 03:35:29', '2025-11-16 03:38:39', NULL),
(119, 'IZIN_20251116_68_176', 68, 1, 1, '2025-11-16', '10:58:00', NULL, '10:59:00', 'gg', NULL, 'ditolak', NULL, NULL, 'terlambat', '2025-11-16 03:58:13', '2025-11-16 04:00:23', NULL),
(120, 'IZIN_20251116_71_176', 71, 1, 1, '2025-11-16', '15:20:00', NULL, '15:21:00', 'pergi ', NULL, 'ditolak', NULL, NULL, 'terlambat', '2025-11-16 08:17:39', '2025-11-16 08:19:58', NULL),
(121, 'IZIN_20251116_67_176', 67, 1, 222, '2025-11-16', '16:19:00', NULL, '20:01:00', 'z', NULL, 'disetujui', NULL, '2025-11-16 18:33:59', NULL, '2025-11-16 09:19:43', '2025-11-16 11:33:59', NULL),
(123, 'IZIN_20251116_72_176', 72, 1, 1, '2025-11-16', '18:36:00', NULL, '18:37:00', 'huh', NULL, 'ditolak', NULL, NULL, 'vvp', '2025-11-16 11:36:11', '2025-11-16 22:23:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jenis_izin`
--

CREATE TABLE `jenis_izin` (
  `id` int(11) NOT NULL,
  `nama_izin` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `maksimal_per_minggu` int(11) DEFAULT 2,
  `durasi_maksimal` int(11) DEFAULT 4,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_izin`
--

INSERT INTO `jenis_izin` (`id`, `nama_izin`, `deskripsi`, `maksimal_per_minggu`, `durasi_maksimal`, `status`, `created_at`) VALUES
(1, 'Izin Sakit', 'Izin karena sakit atau keperluan kesehatan', 3, 6, 'aktif', '2025-09-25 04:36:02'),
(2, 'Izin Keluarga', 'Keperluan keluarga yang mendesak', 2, 4, 'aktif', '2025-09-25 04:36:02'),
(3, 'Izin Akademik', 'Keperluan akademik/belajar', 2, 5, 'aktif', '2025-09-25 04:36:02'),
(4, 'Izin Pribadi', 'Keperluan pribadi mendesak', 1, 3, 'aktif', '2025-09-25 04:36:02');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_sanksi`
--

CREATE TABLE `jenis_sanksi` (
  `id` int(11) NOT NULL,
  `nama_sanksi` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `waktu_min` int(11) NOT NULL DEFAULT 0 COMMENT 'Batas waktu minimum dalam menit',
  `waktu_max` int(11) NOT NULL DEFAULT 0 COMMENT 'Batas waktu maksimum dalam menit',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_sanksi`
--

INSERT INTO `jenis_sanksi` (`id`, `nama_sanksi`, `deskripsi`, `waktu_min`, `waktu_max`, `created_at`, `updated_at`) VALUES
(6, 'berlari memutari lapangan sekolah 5x', '', 1, 5, '2025-11-16 03:57:35', '2025-11-16 03:57:35');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `izin_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `total_izin` int(11) NOT NULL DEFAULT 0,
  `total_disetujui` int(11) NOT NULL DEFAULT 0,
  `total_ditolak` int(11) NOT NULL DEFAULT 0,
  `total_menunggu` int(11) NOT NULL DEFAULT 0,
  `total_selesai` int(11) NOT NULL DEFAULT 0,
  `total_dibatalkan` int(11) NOT NULL DEFAULT 0,
  `periode` enum('harian','mingguan','bulanan','tahunan') NOT NULL DEFAULT 'bulanan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggaran`
--

CREATE TABLE `pelanggaran` (
  `id` int(11) NOT NULL,
  `izin_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `jenis_pelanggaran` varchar(50) NOT NULL,
  `sanksi_id` int(11) DEFAULT NULL,
  `durasi_terlambat` int(11) NOT NULL,
  `sanksi` text NOT NULL,
  `status_sanksi` enum('aktif','selesai') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `auto_generated` tinyint(1) DEFAULT 0 COMMENT '0=Manual, 1=Otomatis'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggaran`
--

INSERT INTO `pelanggaran` (`id`, `izin_id`, `siswa_id`, `jenis_pelanggaran`, `sanksi_id`, `durasi_terlambat`, `sanksi`, `status_sanksi`, `created_at`, `updated_at`, `auto_generated`) VALUES
(1, 107, 64, 'terlambat', NULL, 11, 'fafa', 'selesai', '2025-11-15 01:43:31', '2025-11-15 02:14:36', 0),
(2, 108, 61, 'terlambat', NULL, 1, 'saya tidak ingin css', 'selesai', '2025-11-15 02:05:26', '2025-11-15 02:14:21', 0),
(3, 109, 63, 'terlambat', NULL, 3, 'saya tidak ingin css', 'selesai', '2025-11-15 03:17:16', '2025-11-15 03:17:38', 0),
(4, 110, 60, 'terlambat', NULL, 1, 'saya tidak ingin css', 'aktif', '2025-11-15 03:24:41', '2025-11-15 03:24:41', 0),
(8, 118, 66, 'terlambat', NULL, 2, 'hukuman ringan', 'selesai', '2025-11-16 03:38:39', '2025-11-16 03:39:44', 0),
(9, 119, 68, 'terlambat', 6, 1, 'berlari memutari lapangan sekolah 5x', 'selesai', '2025-11-16 04:00:23', '2025-11-16 08:20:32', 0),
(10, 120, 71, 'terlambat', 6, 1, 'berlari memutari lapangan sekolah 5x', 'selesai', '2025-11-16 08:19:58', '2025-11-16 08:20:59', 0),
(11, 123, 72, 'terlambat', NULL, 646, 'berlari memutari lapangan sekolah 5x (sanksi maksimal)', 'aktif', '2025-11-16 22:23:26', '2025-11-16 22:23:26', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_pengaturan` varchar(100) NOT NULL,
  `nilai_pengaturan` text NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_pengaturan`, `nilai_pengaturan`, `deskripsi`, `kategori`, `updated_at`) VALUES
(1, 'nama_sekolah', 'SMK Mamba\'ul Ihsan', 'Nama lengkap sekolah', 'umum', '2025-09-25 04:36:02'),
(2, 'alamat_sekolah', 'Jl. Pendidikan No. 123, Banyuwangi', 'Alamat sekolah', 'umum', '2025-09-25 04:36:02'),
(3, 'telepon_sekolah', '(0333) 421000', 'Telepon sekolah', 'umum', '2025-09-25 04:36:02'),
(4, 'jam_masuk', '07:00', 'Jam masuk sekolah', 'waktu', '2025-09-25 04:36:02'),
(5, 'jam_pulang', '15:00', 'Jam pulang sekolah', 'waktu', '2025-09-25 04:36:02'),
(6, 'max_izin_harian', '5', 'Maksimal izin per hari', 'izin', '2025-09-25 04:36:02'),
(7, 'tahun_ajaran', '2024/2025', 'Tahun ajaran aktif', 'akademik', '2025-09-25 04:36:02');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `peran` enum('admin','guru','siswa') DEFAULT 'siswa',
  `siswa_id` int(11) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `username`, `password`, `email`, `peran`, `siswa_id`, `status`, `last_login`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@smkmambaulihsan.sch.id', 'admin', NULL, 'aktif', '2025-11-17 08:35:44', '2025-09-25 04:36:02'),
(63, '20254245', '$2y$10$dQu.NLvXIz4gTEZ0w8DWze3vwJ6KTbmXnSqW7gyFr.hrUmMVFfZ0i', NULL, 'siswa', 65, 'aktif', NULL, '2025-11-15 06:42:42'),
(64, '20259955', '$2y$10$KvOCVtXt6Dmou0un/6vgE.hkGawOhDeBid3pqd8OuN6FzDA22t7ju', NULL, 'siswa', 66, 'aktif', NULL, '2025-11-15 07:08:02'),
(65, '20253393', '$2y$10$0FQ5/bArBoXjbYJudEVd2enCQdhaWQ/8e.p895l/2nRjJfKsWQrGy', NULL, 'siswa', 67, 'aktif', NULL, '2025-11-15 07:33:08'),
(66, '20256353', '$2y$10$zT.1U0tMOxO73IH.lDmKAekhPEGIgZt54IaTHKDnecIMu1HJzOvNy', NULL, 'siswa', 68, 'aktif', NULL, '2025-11-15 07:42:49'),
(67, '20252443', '$2y$10$eLFykT5dnPA6QysWYXnnye6ygERTiC0vUpab5fM6aPsIFdT6DSeBa', NULL, 'siswa', 69, 'aktif', NULL, '2025-11-15 09:54:36'),
(69, '20251225', '$2y$10$qELmo0K80mET9iPZp2MVf.exVESqXeWHspRwuMEiPD8P7DO/Q76CW', NULL, 'siswa', 71, 'aktif', NULL, '2025-11-16 08:17:03'),
(70, '20259296', '$2y$10$WCPqSl9iO/g6xis.xjRso.R3Fz14gGOztkJu6lnGS0whZuYkhjB46', NULL, 'siswa', 72, 'aktif', NULL, '2025-11-16 11:35:32');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_izin`
--

CREATE TABLE `riwayat_izin` (
  `id` int(11) NOT NULL,
  `izin_id` int(11) NOT NULL,
  `status_sebelum` varchar(20) DEFAULT NULL,
  `status_sesudah` varchar(20) NOT NULL,
  `dibuat_oleh` int(11) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_izin`
--

INSERT INTO `riwayat_izin` (`id`, `izin_id`, `status_sebelum`, `status_sesudah`, `dibuat_oleh`, `catatan`, `created_at`) VALUES
(125, 111, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-15 07:09:13'),
(127, 113, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-15 07:44:32'),
(128, 114, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-15 07:51:36'),
(129, 116, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-15 09:55:10'),
(131, 118, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-16 03:35:29'),
(132, 119, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-16 03:58:13'),
(133, 120, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-16 08:17:39'),
(134, 121, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-16 09:19:43'),
(135, 123, 'baru', 'menunggu', 1, 'Izin diajukan oleh admin - menunggu persetujuan', '2025-11-16 11:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `scan_log`
--

CREATE TABLE `scan_log` (
  `id` int(11) NOT NULL,
  `izin_id` int(11) DEFAULT NULL,
  `scanned_at` datetime DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT 'L',
  `tanggal_lahir` date DEFAULT NULL,
  `kelas` varchar(10) NOT NULL,
  `jurusan` varchar(50) NOT NULL,
  `tahun_ajaran` varchar(10) DEFAULT '2024/2025',
  `alamat` text DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `nama_wali` varchar(100) DEFAULT NULL,
  `telepon_wali` varchar(15) DEFAULT NULL,
  `status` enum('aktif','nonaktif','alumni') DEFAULT 'aktif',
  `foto_siswa` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama_siswa`, `jenis_kelamin`, `tanggal_lahir`, `kelas`, `jurusan`, `tahun_ajaran`, `alamat`, `telepon`, `nama_wali`, `telepon_wali`, `status`, `foto_siswa`, `created_at`, `updated_at`) VALUES
(65, '20254245', 'mafalul muqholaqi', 'L', NULL, 'XII', 'RPL', '2024/2025', NULL, NULL, 'pak pak', NULL, 'aktif', NULL, '2025-11-15 06:42:42', '2025-11-15 08:01:33'),
(66, '20259955', 'mohammad rizqi yf', 'L', NULL, 'X', 'RPL', '2024/2025', NULL, NULL, 'bu nela', NULL, 'aktif', NULL, '2025-11-15 07:08:02', '2025-11-15 07:08:02'),
(67, '20253393', 'moh. rifki ulinuha', 'L', NULL, 'X', 'RPL', '2024/2025', NULL, NULL, 'bu nela', NULL, 'aktif', NULL, '2025-11-15 07:33:08', '2025-11-15 07:33:08'),
(68, '20256353', 'moh. syahrul ramadhani', 'L', NULL, 'X', 'RPL', '2024/2025', NULL, NULL, 'bu nela', NULL, 'aktif', NULL, '2025-11-15 07:42:48', '2025-11-15 07:42:48'),
(69, '20252443', 'Kevin AL Gay', 'L', NULL, 'X', 'ATPH', '2024/2025', NULL, NULL, 'bu elis', NULL, 'aktif', NULL, '2025-11-15 09:54:36', '2025-11-15 09:54:36'),
(71, '20251225', 'daffa', 'L', NULL, 'X', 'RPL', '2024/2025', NULL, NULL, 'bu nela', NULL, 'aktif', NULL, '2025-11-16 08:17:03', '2025-11-16 08:17:03'),
(72, '20259296', 'maynana', 'L', NULL, 'X', 'RPL', '2024/2025', NULL, NULL, 'bu nela', NULL, 'aktif', NULL, '2025-11-16 11:35:32', '2025-11-16 11:35:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aktivitas`
--
ALTER TABLE `aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- Indexes for table `izin_keluar`
--
ALTER TABLE `izin_keluar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_izin` (`kode_izin`),
  ADD KEY `disetujui_oleh` (`disetujui_oleh`),
  ADD KEY `idx_izin_kode` (`kode_izin`),
  ADD KEY `idx_izin_siswa` (`siswa_id`),
  ADD KEY `idx_izin_tanggal` (`tanggal_izin`),
  ADD KEY `idx_izin_status` (`status`),
  ADD KEY `idx_izin_jenis` (`jenis_izin_id`);

--
-- Indexes for table `jenis_izin`
--
ALTER TABLE `jenis_izin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jenis_sanksi`
--
ALTER TABLE `jenis_sanksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `izin_id` (`izin_id`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- Indexes for table `pelanggaran`
--
ALTER TABLE `pelanggaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `izin_id` (`izin_id`),
  ADD KEY `siswa_id` (`siswa_id`),
  ADD KEY `pelanggaran_ibfk_3` (`sanksi_id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_pengaturan` (`nama_pengaturan`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_pengguna_username` (`username`),
  ADD KEY `idx_pengguna_peran` (`peran`),
  ADD KEY `idx_pengguna_siswa` (`siswa_id`);

--
-- Indexes for table `riwayat_izin`
--
ALTER TABLE `riwayat_izin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dibuat_oleh` (`dibuat_oleh`),
  ADD KEY `idx_riwayat_izin` (`izin_id`),
  ADD KEY `idx_riwayat_tanggal` (`created_at`);

--
-- Indexes for table `scan_log`
--
ALTER TABLE `scan_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `izin_id` (`izin_id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `idx_siswa_nis` (`nis`),
  ADD KEY `idx_siswa_kelas` (`kelas`),
  ADD KEY `idx_siswa_jurusan` (`jurusan`),
  ADD KEY `idx_siswa_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aktivitas`
--
ALTER TABLE `aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=497;

--
-- AUTO_INCREMENT for table `izin_keluar`
--
ALTER TABLE `izin_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=126;

--
-- AUTO_INCREMENT for table `jenis_izin`
--
ALTER TABLE `jenis_izin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jenis_sanksi`
--
ALTER TABLE `jenis_sanksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pelanggaran`
--
ALTER TABLE `pelanggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `riwayat_izin`
--
ALTER TABLE `riwayat_izin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `scan_log`
--
ALTER TABLE `scan_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aktivitas`
--
ALTER TABLE `aktivitas`
  ADD CONSTRAINT `aktivitas_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `izin_keluar`
--
ALTER TABLE `izin_keluar`
  ADD CONSTRAINT `izin_keluar_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `izin_keluar_ibfk_2` FOREIGN KEY (`jenis_izin_id`) REFERENCES `jenis_izin` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `izin_keluar_ibfk_3` FOREIGN KEY (`disetujui_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`izin_id`) REFERENCES `izin_keluar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `laporan_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pelanggaran`
--
ALTER TABLE `pelanggaran`
  ADD CONSTRAINT `pelanggaran_ibfk_1` FOREIGN KEY (`sanksi_id`) REFERENCES `jenis_sanksi` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pelanggaran_ibfk_3` FOREIGN KEY (`sanksi_id`) REFERENCES `jenis_sanksi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `pengguna_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `riwayat_izin`
--
ALTER TABLE `riwayat_izin`
  ADD CONSTRAINT `riwayat_izin_ibfk_1` FOREIGN KEY (`izin_id`) REFERENCES `izin_keluar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_izin_ibfk_2` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scan_log`
--
ALTER TABLE `scan_log`
  ADD CONSTRAINT `scan_log_ibfk_1` FOREIGN KEY (`izin_id`) REFERENCES `izin_keluar` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
