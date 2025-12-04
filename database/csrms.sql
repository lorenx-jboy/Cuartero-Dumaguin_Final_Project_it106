-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 05:51 AM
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
-- Database: `csrms`
--

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `signed_by` int(11) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `qr_hash` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `churches`
--

CREATE TABLE `churches` (
  `id` int(11) NOT NULL,
  `church_name` varchar(200) NOT NULL,
  `region` varchar(255) NOT NULL,
  `province` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `priest_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `churches`
--

INSERT INTO `churches` (`id`, `church_name`, `region`, `province`, `location`, `contact_person`, `contact_number`, `priest_id`, `created_at`) VALUES
(1, 'San isidro Labrador Parish', '', '', 'Marcelina Bayugan City', NULL, NULL, 20, '2025-11-16 16:32:35'),
(5, 'superadmin', '', '', 'superadmin', NULL, NULL, NULL, '2025-11-22 21:35:50'),
(6, 'ADMIN', '', '', 'ADMIN', NULL, NULL, NULL, '2025-11-23 11:47:14'),
(10, 'Candelaria Parish', '', '', 'Cabadbaran City', NULL, NULL, NULL, '2025-11-24 18:41:03'),
(14, 'BUTUAN CHURCH', '', '', 'BUTUAN CITY', NULL, NULL, NULL, '2025-12-03 07:25:52'),
(15, 'San isidro Labrador Parish', '', '', 'Marcelina Bayugan City', NULL, NULL, NULL, '2025-12-03 07:29:01');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `attempt_time` datetime DEFAULT current_timestamp(),
  `success` tinyint(1) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `other_church_records`
--

CREATE TABLE `other_church_records` (
  `id` int(11) NOT NULL,
  `original_record_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `mother_name` varchar(255) DEFAULT NULL,
  `sacrament_type` varchar(50) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `witness` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `from_church_id` int(11) DEFAULT NULL,
  `to_church_id` int(11) DEFAULT NULL,
  `from_staff` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `received_at` datetime DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reject_message` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `certificate_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `other_church_records`
--

INSERT INTO `other_church_records` (`id`, `original_record_id`, `full_name`, `date_of_birth`, `place_of_birth`, `father_name`, `mother_name`, `sacrament_type`, `purpose`, `witness`, `message`, `from_church_id`, `to_church_id`, `from_staff`, `status`, `received_at`, `sent_at`, `reject_message`, `updated_at`, `reviewed_at`, `certificate_file`) VALUES
(15, 12, 'Rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', 'MARCELINA GIKAN', 1, NULL, NULL, 'approved', '2025-11-25 00:34:28', '2025-11-24 16:33:56', NULL, NULL, NULL, 'copy_1764002036_certificate_12_1764001989.docx'),
(16, 13, 'Jimmy Canque Maragañas JR.', '2005-02-21', 'Baan Km3, Butuan City', 'Jimmy Leonar Maraganas', 'Sara Canque Campana', 'Baptism', 'SAMPLE', 'God Mother', 'gikan Butuan', NULL, 1, NULL, 'approved', '2025-11-25 00:36:41', '2025-11-24 16:35:50', NULL, NULL, NULL, 'copy_1764002150_certificate_13_1764002120.docx'),
(17, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'sample', 10, 1, NULL, 'approved', '2025-11-25 02:47:06', '2025-11-24 18:46:12', NULL, NULL, NULL, 'copy_1764009972_certificate_14_1764009923.docx'),
(18, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'sample', 10, 1, NULL, 'approved', '2025-11-25 02:52:47', '2025-11-24 18:52:21', NULL, NULL, NULL, 'copy_1764010341_certificate_14_1764009923.docx'),
(19, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'butuan', 10, NULL, NULL, 'approved', '2025-11-25 02:54:44', '2025-11-24 18:54:18', NULL, NULL, NULL, 'copy_1764010458_certificate_14_1764009923.docx'),
(20, 13, 'Jimmy Canque Maragañas JR.', '2005-02-21', 'Baan Km3, Butuan City', 'Jimmy Leonar Maraganas', 'Sara Canque Campana', 'Baptism', 'SAMPLE', 'God Mother', 'jeahhhh', NULL, 10, NULL, 'approved', '2025-11-25 02:58:13', '2025-11-24 18:57:49', NULL, NULL, NULL, 'copy_1764010669_certificate_13_1764002120.docx'),
(21, 13, 'Jimmy Canque Maragañas JR.', '2005-02-21', 'Baan Km3, Butuan City', 'Jimmy Leonar Maraganas', 'Sara Canque Campana', 'Baptism', 'SAMPLE', 'God Mother', '', NULL, 10, NULL, 'rejected', '2025-11-25 03:14:23', '2025-11-24 19:08:07', NULL, NULL, NULL, 'copy_1764011287_certificate_13_1764002120.docx'),
(22, 13, 'Jimmy Canque Maragañas JR.', '2005-02-21', 'Baan Km3, Butuan City', 'Jimmy Leonar Maraganas', 'Sara Canque Campana', 'Baptism', 'SAMPLE', 'God Mother', 'sample', NULL, 10, NULL, 'rejected', '2025-11-25 03:13:43', '2025-11-24 19:12:29', NULL, NULL, NULL, 'copy_1764011549_certificate_13_1764002120.docx'),
(23, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'butuan', 10, NULL, NULL, 'rejected', '2025-11-25 03:30:53', '2025-11-24 19:30:32', 'mali ang name', NULL, NULL, NULL),
(24, 13, 'Jimmy Canque Maragañas JR.', '2005-02-21', 'Baan Km3, Butuan City', 'Jimmy Leonar Maraganas', 'Sara Canque Campana', 'Baptism', 'SAMPLE', 'God Mother', 'sample', NULL, 10, NULL, 'approved', '2025-11-25 03:33:07', '2025-11-24 19:31:44', NULL, NULL, NULL, 'copy_1764012704_certificate_13_1764002120.docx'),
(25, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'safdasdfa', 10, 1, NULL, 'rejected', '2025-11-25 03:42:14', '2025-11-24 19:33:35', NULL, NULL, NULL, 'copy_1764012815_certificate_14_1764009923.docx'),
(26, 12, 'Rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', 'adfasdfadf', 1, 10, NULL, 'rejected', '2025-11-25 03:58:32', '2025-11-24 19:51:38', NULL, NULL, NULL, 'copy_1764013898_certificate_12_1764001989.docx'),
(27, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', '', 10, 1, NULL, 'approved', '2025-11-25 03:59:51', '2025-11-24 19:59:30', NULL, NULL, NULL, 'copy_1764014370_certificate_14_1764009923.docx'),
(28, 12, 'Rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', '', 1, 10, NULL, 'rejected', '2025-11-25 04:13:38', '2025-11-24 20:11:26', NULL, NULL, NULL, 'copy_1764015086_certificate_12_1764001989.docx'),
(29, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'zadsgadgdad', 10, NULL, NULL, 'rejected', '2025-11-25 04:18:16', '2025-11-24 20:17:48', 'fsdfdsfsdfsdfsdf', NULL, NULL, NULL),
(30, 13, 'Jimmy Canque Maragañas JR.', '2005-02-21', 'Baan Km3, Butuan City', 'Jimmy Leonar Maraganas', 'Sara Canque Campana', 'Baptism', 'SAMPLE', 'God Mother', 'fasdfasdf', NULL, 10, NULL, 'rejected', '2025-11-25 04:35:35', '2025-11-24 20:35:08', 'fsadfsdfsafsaf', NULL, NULL, NULL),
(31, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'fasdfsdfsdfa', 10, NULL, NULL, 'approved', '2025-11-25 04:36:26', '2025-11-24 20:35:59', NULL, NULL, NULL, 'copy_1764016559_certificate_14_1764009923.docx'),
(32, 15, 'Ruel Cyrel Val Cuartero', '2007-02-10', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Confirmation', 'SAMPLE', 'God Mother', 'fasdfsadfasfsfasdf', 1, 10, NULL, 'rejected', '2025-11-25 06:21:13', '2025-11-24 22:20:53', 'fasdfasfs', NULL, NULL, NULL),
(33, 14, 'kenneth james Mabale', '2004-10-22', 'cabadbaran city', 'toto mabale', 'linda mabale', 'Baptism', 'SAMPLE', 'God Mother', 'fasdfad', 10, NULL, NULL, 'rejected', '2025-11-25 14:28:58', '2025-11-25 06:28:34', 'fsadfsdfsafsfsd', NULL, NULL, NULL),
(34, 19, 'rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', 'yahooo', 6, NULL, NULL, 'approved', '2025-12-03 14:44:43', '2025-12-03 06:43:23', NULL, NULL, NULL, NULL),
(35, 20, 'rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', 'naa ra ......', 14, 1, 23, 'pending', NULL, '2025-12-03 09:09:37', NULL, NULL, NULL, NULL),
(36, 21, 'rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', 'fadfsadfsf', 15, 14, 24, 'pending', NULL, '2025-12-03 09:15:16', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `priests`
--

CREATE TABLE `priests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `church_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `priests`
--

INSERT INTO `priests` (`id`, `user_id`, `church_id`, `created_at`) VALUES
(8, 20, 6, '2025-12-03 06:29:03');

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_records`
--

CREATE TABLE `sacrament_records` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `mother_name` varchar(100) DEFAULT NULL,
  `sacrament_type` enum('Baptism','Confirmation','Marriage','Others') NOT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `witness` varchar(255) DEFAULT NULL,
  `status` enum('pending','sent_to_other_church') DEFAULT 'pending',
  `staff_id` int(11) NOT NULL,
  `church_id` int(11) DEFAULT NULL,
  `certificate_file` varchar(255) DEFAULT NULL,
  `sent_to_priest_at` datetime DEFAULT NULL,
  `sent_by_staff` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `priest_approval` enum('pending','approved') DEFAULT 'pending',
  `priest_remarks` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `priest_id` int(11) DEFAULT NULL,
  `church_approval` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sacrament_records`
--

INSERT INTO `sacrament_records` (`id`, `full_name`, `date_of_birth`, `place_of_birth`, `father_name`, `mother_name`, `sacrament_type`, `purpose`, `witness`, `status`, `staff_id`, `church_id`, `certificate_file`, `sent_to_priest_at`, `sent_by_staff`, `created_at`, `priest_approval`, `priest_remarks`, `updated_at`, `priest_id`, `church_approval`) VALUES
(20, 'rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', 'sent_to_other_church', 23, 14, 'certificate_20_1764753588.docx', NULL, NULL, '2025-12-03 08:54:25', 'pending', NULL, NULL, NULL, 'pending'),
(21, 'rabbi lorenz jay cuartero', '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'Baptism', 'SAMPLE', 'JERRY MADRIA', 'sent_to_other_church', 24, 15, NULL, NULL, NULL, '2025-12-03 09:11:14', 'pending', NULL, NULL, NULL, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_requests`
--

CREATE TABLE `sacrament_requests` (
  `id` int(11) NOT NULL,
  `sender_church_id` int(11) NOT NULL,
  `receiver_church_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `church_id` int(11) NOT NULL,
  `sacrament_type` enum('Baptism','Confirmation','Marriage','Others') NOT NULL,
  `request_date` datetime DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected','released') DEFAULT 'pending',
  `staff_id` int(11) DEFAULT NULL,
  `priest_id` int(11) DEFAULT NULL,
  `certificate_file` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `reject_message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `full_name` varchar(100) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `dob` date NOT NULL,
  `birth_place` varchar(255) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `mother_name` varchar(100) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `witness` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sacrament_requests`
--

INSERT INTO `sacrament_requests` (`id`, `sender_church_id`, `receiver_church_id`, `user_id`, `church_id`, `sacrament_type`, `request_date`, `status`, `staff_id`, `priest_id`, `certificate_file`, `remarks`, `reject_message`, `created_at`, `updated_at`, `full_name`, `date_of_birth`, `dob`, `birth_place`, `father_name`, `mother_name`, `purpose`, `witness`) VALUES
(23, 14, 1, 23, 1, 'Baptism', '2025-12-03 15:27:42', 'pending', NULL, NULL, NULL, NULL, NULL, '2025-12-03 07:27:42', '2025-12-03 07:27:42', 'Jimmy Canque Maragañas JR.', NULL, '2202-02-22', 'Marcelina Bayugan City', 'Jimmy Leonar Maraganas', 'Sara Canque Campana', 'Marriage', 'God Mother'),
(24, 15, 14, 24, 14, 'Baptism', '2025-12-03 15:31:10', 'pending', NULL, 23, NULL, 'fasdfsafdfs', NULL, '2025-12-03 07:31:10', '2025-12-03 07:31:10', 'Jimmy Canque Maragañas JR.', NULL, '2202-02-22', 'Marcelina Bayugan City', 'Jimmy Leonar Maraganas', 'Emmy Cagas Cuartero', 'Marriage', 'God Mother'),
(25, 14, 1, 23, 1, 'Baptism', '2025-12-03 17:06:04', 'pending', NULL, NULL, NULL, NULL, NULL, '2025-12-03 09:06:04', '2025-12-03 09:06:04', 'rabbi lorenz jay cuartero', NULL, '2004-09-22', 'Marcelina Bayugan City', 'Rosendo Taguba Cuartero', 'Emmy Cagas Cuartero', 'SAMPLE', 'JERRY MADRIA');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `church_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_logs`
--

INSERT INTO `system_logs` (`id`, `admin_id`, `action`, `details`, `created_at`) VALUES
(1, 8, 'logout', 'User logged out', '2025-11-23 04:23:52'),
(4, 8, 'login', 'User logged in', '2025-11-23 04:33:26'),
(5, 8, 'logout', 'User logged out', '2025-11-23 04:34:57'),
(18, 8, 'login', 'User logged in', '2025-11-23 05:21:05'),
(19, 8, 'logout', 'User logged out', '2025-11-23 05:22:09'),
(32, 11, 'login', 'User logged in', '2025-11-23 11:47:37'),
(33, 11, 'login', 'User logged in', '2025-11-23 11:48:10'),
(34, 11, 'logout', 'User logged out', '2025-11-23 12:14:02'),
(73, 11, 'login', 'User logged in', '2025-11-24 14:52:46'),
(74, 11, 'logout', 'User logged out', '2025-11-24 14:58:24'),
(126, 11, 'login', 'User logged in', '2025-11-24 17:46:36'),
(127, 11, 'logout', 'User logged out', '2025-11-24 17:55:12'),
(128, 8, 'login', 'User logged in', '2025-11-24 17:55:38'),
(129, 8, 'logout', 'User logged out', '2025-11-24 18:42:25'),
(130, 11, 'login', 'User logged in', '2025-11-24 18:42:37'),
(131, 11, 'logout', 'User logged out', '2025-11-24 18:43:17'),
(138, 11, 'login', 'User logged in', '2025-11-24 18:48:24'),
(139, 11, 'logout', 'User logged out', '2025-11-24 18:49:47'),
(186, 11, 'login', 'User logged in.', '2025-11-24 22:26:11'),
(187, 11, 'logout', 'User logged out', '2025-11-24 22:36:53'),
(188, 11, 'login', 'User logged in.', '2025-11-24 22:37:51'),
(189, 11, 'logout', 'User logged out', '2025-11-24 22:37:53'),
(190, 8, 'login', 'User logged in.', '2025-11-24 22:38:05'),
(193, 8, 'login', 'User logged in.', '2025-11-24 23:52:58'),
(194, 8, 'login', 'User logged in.', '2025-11-24 23:54:26'),
(195, 8, 'logout', 'User logged out', '2025-11-25 01:17:55'),
(198, 8, 'login', 'User logged in.', '2025-11-25 01:21:30'),
(199, 8, 'logout', 'User logged out', '2025-11-25 01:27:46'),
(204, 8, 'login', 'User logged in.', '2025-11-25 01:48:07'),
(205, 8, 'logout', 'User logged out', '2025-11-25 01:56:59'),
(208, 8, 'login', 'User logged in.', '2025-11-25 01:58:11'),
(209, 8, 'logout', 'User logged out', '2025-11-25 02:05:46'),
(210, 8, 'login', 'User logged in.', '2025-11-25 02:06:01'),
(211, 8, 'logout', 'User logged out', '2025-11-25 02:14:41'),
(212, 8, 'login', 'User logged in.', '2025-11-25 02:14:55'),
(213, 8, 'logout', 'User logged out', '2025-11-25 02:32:05'),
(216, 8, 'login', 'User logged in.', '2025-11-25 02:33:29'),
(217, 8, 'logout', 'User logged out', '2025-11-25 02:34:55'),
(218, 8, 'login', 'User logged in.', '2025-11-25 02:35:33'),
(220, 8, 'logout', 'User logged out', '2025-11-25 03:12:13'),
(253, 11, 'login', 'User logged in.', '2025-11-25 05:32:53'),
(254, 11, 'logout', 'User logged out', '2025-11-25 05:34:15'),
(265, 11, 'login', 'User logged in.', '2025-11-25 06:09:36'),
(266, 11, 'login', 'User logged in.', '2025-11-25 06:09:58'),
(267, 11, 'logout', 'User logged out', '2025-11-25 06:12:33'),
(276, 11, 'login', 'User logged in.', '2025-11-25 06:29:15'),
(277, 11, 'logout', 'User logged out', '2025-11-25 06:30:25'),
(278, 8, 'login', 'User logged in.', '2025-11-25 06:30:34'),
(279, 8, 'logout', 'User logged out', '2025-11-25 06:36:09'),
(292, 8, 'login', 'User logged in.', '2025-11-25 07:41:51'),
(300, 11, 'login', 'User logged in.', '2025-12-03 06:27:00'),
(301, 11, 'logout', 'User logged out', '2025-12-03 06:29:09'),
(302, 20, 'login', 'User logged in.', '2025-12-03 06:29:19'),
(303, 20, 'logout', 'User logged out', '2025-12-03 06:29:56'),
(304, 8, 'login', 'User logged in.', '2025-12-03 06:30:04'),
(305, 8, 'logout', 'User logged out', '2025-12-03 06:34:35'),
(308, 11, 'login', 'User logged in.', '2025-12-03 06:35:47'),
(309, 11, 'logout', 'User logged out', '2025-12-03 06:40:02'),
(312, 20, 'login', 'User logged in.', '2025-12-03 06:41:26'),
(313, 20, 'logout', 'User logged out', '2025-12-03 06:42:17'),
(320, 11, 'login', 'User logged in.', '2025-12-03 06:46:40'),
(321, 11, 'logout', 'User logged out', '2025-12-03 06:50:15'),
(322, 8, 'login', 'User logged in.', '2025-12-03 06:50:27'),
(323, 8, 'logout', 'User logged out', '2025-12-03 06:52:15'),
(326, 8, 'login', 'User logged in.', '2025-12-03 07:02:03'),
(327, 8, 'logout', 'User logged out', '2025-12-03 07:17:41'),
(340, 23, 'login', 'User logged in.', '2025-12-03 07:26:06'),
(341, 23, 'login', 'User logged in.', '2025-12-03 07:26:28'),
(342, 23, 'logout', 'User logged out', '2025-12-03 07:27:54'),
(345, 24, 'login', 'User logged in.', '2025-12-03 07:30:06'),
(346, 24, 'logout', 'User logged out', '2025-12-03 07:31:12'),
(347, 23, 'login', 'User logged in.', '2025-12-03 07:31:24'),
(348, 23, 'logout', 'User logged out', '2025-12-03 09:06:35'),
(349, 8, 'login', 'User logged in.', '2025-12-03 09:07:12'),
(350, 8, 'logout', 'User logged out', '2025-12-03 09:08:59'),
(351, 23, 'login', 'User logged in.', '2025-12-03 09:09:13'),
(352, 23, 'logout', 'User logged out', '2025-12-03 09:09:41'),
(353, 24, 'login', 'User logged in.', '2025-12-03 09:09:58'),
(354, 24, 'logout', 'User logged out', '2025-12-03 09:10:25'),
(355, 24, 'login', 'User logged in.', '2025-12-03 09:10:36'),
(356, 24, 'logout', 'User logged out', '2025-12-03 09:14:17'),
(357, 24, 'logout', 'User logged out', '2025-12-03 09:14:17'),
(358, 24, 'logout', 'User logged out', '2025-12-03 09:14:17'),
(359, 24, 'logout', 'User logged out', '2025-12-03 09:14:17'),
(360, 24, 'login', 'User logged in.', '2025-12-03 09:14:38'),
(361, 24, 'logout', 'User logged out', '2025-12-03 09:15:19'),
(362, 23, 'login', 'User logged in.', '2025-12-03 09:15:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `profile_pic` varchar(255) DEFAULT NULL,
  `email_verification_token` varchar(255) DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `password_reset_expires_at` datetime DEFAULT NULL,
  `church_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `province` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `role` enum('priest','user','admin','staff','superadmin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `email`, `password`, `status`, `profile_pic`, `email_verification_token`, `email_verified_at`, `reset_token`, `password_reset_expires_at`, `church_id`, `created_at`, `updated_at`, `province`, `region`, `role`) VALUES
(8, 'superadmin', 'superadmin', 'superadmin@gmail.com', '$2y$10$.9Gikn.d1fClxrfJh5mJ0eH/eNknyGH2TzrRfDPKCAUH3.5QIq0Ci', 'active', NULL, NULL, NULL, NULL, NULL, 5, '2025-11-22 21:35:50', '2025-11-25 06:30:18', NULL, NULL, 'superadmin'),
(11, 'ADMIN', 'ADMIN', 'admin@gmail.com', '$2y$10$E98WuOSRnFRy8R4VfhluU.rXGqVPuD0vk1z7b3hYczkRRacu0XPBG', 'active', NULL, NULL, NULL, NULL, NULL, 6, '2025-11-23 11:47:14', '2025-11-25 06:09:51', NULL, NULL, 'admin'),
(20, 'priests', 'fr.Rabbi Lorenz Jay Cuartero', 'priestmarcelina@gmail.com', '$2y$10$bwnpeexGcWzIJMqQK4Lsg.v2u9c6kKkO9WQLOvBN2W0nLZvPX8W6y', 'active', NULL, NULL, NULL, NULL, NULL, 6, '2025-12-03 06:29:03', '2025-12-03 06:29:03', NULL, NULL, 'priest'),
(23, 'BUTUAN', 'Jimmy Canque Maragañas JR.', 'jimmy@gmail.com', '$2y$10$O0DN1isI0j621dYBLOvoXO8cWlrZKLKLSaToW/BAWxwKnxjya30Jm', 'active', NULL, NULL, NULL, NULL, NULL, 14, '2025-12-03 07:25:52', '2025-12-03 07:26:25', NULL, NULL, 'staff'),
(24, 'Marcelina', 'Rabbi Lorenz Jay Cagampang Cuartero', 'rabbilorenzjay.cuartero@csucc.edu.ph', '$2y$10$Lkz8HVyPMnUQPMh/ue1ikuObOz7UqT8.osLvudABw.X9uewIAiYYW', 'active', NULL, NULL, NULL, NULL, NULL, 15, '2025-12-03 07:29:01', '2025-12-03 07:29:22', NULL, NULL, 'staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cert_request` (`request_id`),
  ADD KEY `idx_cert_signed` (`signed_by`);

--
-- Indexes for table `churches`
--
ALTER TABLE `churches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_church_priest` (`priest_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attempt_user` (`user_id`),
  ADD KEY `idx_attempt_email` (`email`);

--
-- Indexes for table `other_church_records`
--
ALTER TABLE `other_church_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ocr_from_staff` (`from_staff`),
  ADD KEY `idx_ocr_from_church` (`from_church_id`),
  ADD KEY `idx_ocr_to_church` (`to_church_id`);

--
-- Indexes for table `priests`
--
ALTER TABLE `priests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `church_id` (`church_id`);

--
-- Indexes for table `sacrament_records`
--
ALTER TABLE `sacrament_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sacrament_staff` (`staff_id`),
  ADD KEY `idx_sacrament_church` (`church_id`);

--
-- Indexes for table `sacrament_requests`
--
ALTER TABLE `sacrament_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_request_user` (`user_id`),
  ADD KEY `idx_request_church` (`church_id`),
  ADD KEY `fk_request_staff` (`staff_id`),
  ADD KEY `fk_request_priest` (`priest_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `church_id` (`church_id`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_status` (`status`),
  ADD KEY `idx_users_church` (`church_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `churches`
--
ALTER TABLE `churches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `other_church_records`
--
ALTER TABLE `other_church_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `priests`
--
ALTER TABLE `priests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sacrament_records`
--
ALTER TABLE `sacrament_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `sacrament_requests`
--
ALTER TABLE `sacrament_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=363;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_cert_request` FOREIGN KEY (`request_id`) REFERENCES `sacrament_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cert_signed` FOREIGN KEY (`signed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `churches`
--
ALTER TABLE `churches`
  ADD CONSTRAINT `fk_church_priest` FOREIGN KEY (`priest_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD CONSTRAINT `fk_login_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `other_church_records`
--
ALTER TABLE `other_church_records`
  ADD CONSTRAINT `fk_ocr_from_church` FOREIGN KEY (`from_church_id`) REFERENCES `churches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ocr_from_staff` FOREIGN KEY (`from_staff`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ocr_to_church` FOREIGN KEY (`to_church_id`) REFERENCES `churches` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `priests`
--
ALTER TABLE `priests`
  ADD CONSTRAINT `priests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `priests_ibfk_2` FOREIGN KEY (`church_id`) REFERENCES `churches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sacrament_records`
--
ALTER TABLE `sacrament_records`
  ADD CONSTRAINT `fk_sacrament_church` FOREIGN KEY (`church_id`) REFERENCES `churches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_sacrament_staff` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sacrament_requests`
--
ALTER TABLE `sacrament_requests`
  ADD CONSTRAINT `fk_request_church` FOREIGN KEY (`church_id`) REFERENCES `churches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_request_priest` FOREIGN KEY (`priest_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_request_staff` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_request_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_ibfk_2` FOREIGN KEY (`church_id`) REFERENCES `churches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD CONSTRAINT `system_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
