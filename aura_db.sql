-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 28, 2026 at 06:26 PM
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
-- Database: `aura_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_logs`
--

CREATE TABLE `attendance_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `log_date` date NOT NULL,
  `time_in` time DEFAULT NULL,
  `time_out` time DEFAULT NULL,
  `minutes_late` int(11) DEFAULT 0,
  `status` varchar(50) DEFAULT 'Present',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_logs`
--

INSERT INTO `attendance_logs` (`id`, `user_id`, `log_date`, `time_in`, `time_out`, `minutes_late`, `status`, `created_at`) VALUES
(4, 40, '2026-03-12', '01:59:12', '01:59:22', 0, 'Present', '2026-03-11 17:59:12'),
(5, 36, '2026-03-12', '09:39:27', '09:39:30', 0, 'Present', '2026-03-12 01:39:27'),
(6, 45, '2026-03-17', '13:34:33', '13:36:15', 0, 'Present', '2026-03-17 05:34:33'),
(7, 40, '2026-03-22', '21:12:17', '21:12:22', 0, 'Present', '2026-03-22 13:12:17'),
(12, 45, '2026-03-22', '21:48:42', '21:49:56', 0, 'Present', '2026-03-22 13:48:42'),
(13, 42, '2026-03-24', '21:37:56', '22:37:37', 0, 'Present', '2026-03-24 13:37:56');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 15:54:54'),
(2, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 15:57:29'),
(3, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:00:04'),
(4, 36, 'Added New Employee', 'Created account for Jhon Carlo O. Reyes (jhon_carlo)', '127.0.0.1', '2026-03-08 16:01:40'),
(5, 37, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:02:22'),
(6, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:03:55'),
(7, 36, 'Added New Employee', 'Created account for Linda Walker (linda_walker)', '127.0.0.1', '2026-03-08 16:22:40'),
(8, 38, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:23:40'),
(9, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:24:12'),
(10, 37, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:24:34'),
(11, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:25:00'),
(12, 36, 'Added New Employee', 'Created account for Linda Lewis (linda_lewis)', '127.0.0.1', '2026-03-08 16:40:18'),
(13, 36, 'Password Reset', 'Reset password for Linda Lewis to default \'password123\'', '127.0.0.1', '2026-03-08 16:42:46'),
(14, 39, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:44:55'),
(15, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 16:45:06'),
(16, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-08 17:21:44'),
(17, 36, 'Added New Employee', 'Created account for Justin Lapinig (justine_lapinig)', '127.0.0.1', '2026-03-08 17:22:25'),
(18, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 01:12:14'),
(19, 36, 'Update Profile Picture', 'User updated their account profile image.', '::1', '2026-03-11 02:00:26'),
(20, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 02:01:04'),
(21, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 02:08:45'),
(22, 36, 'Added New Employee', 'Created account for John Mar Rodriguez (john_mar)', '127.0.0.1', '2026-03-11 02:11:30'),
(23, 36, 'Deleted Employee', 'Permanently removed account of John Mar Rodriguez', '127.0.0.1', '2026-03-11 02:11:36'),
(24, 36, 'Security Update', 'User successfully changed their password.', '::1', '2026-03-11 02:19:15'),
(25, 36, 'Password Reset', 'Reset password for Justin Lapinig to default \'password123\'', '127.0.0.1', '2026-03-11 02:26:59'),
(26, 36, 'Added New Employee', 'Created account for John Mar Rodriguez (john_mar)', '127.0.0.1', '2026-03-11 03:17:59'),
(27, 36, 'Added New Employee', 'Created account for Test (test)', '127.0.0.1', '2026-03-11 03:32:18'),
(28, 36, 'Deleted Employee', 'Permanently removed account of Test', '127.0.0.1', '2026-03-11 03:32:24'),
(29, 36, 'Password Reset', 'Reset password for  to default \'password123\'', '127.0.0.1', '2026-03-11 03:52:34'),
(30, 36, 'Update Role', 'Admin changed user ID 42 role to employee.', NULL, '2026-03-11 04:03:38'),
(31, 36, 'Update Role', 'Admin changed user ID 42 role to manager.', NULL, '2026-03-11 04:13:37'),
(32, 36, 'Update Role', 'Admin changed user ID 42 role to hr_office.', NULL, '2026-03-11 04:13:43'),
(33, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 04:28:12'),
(34, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 15:24:55'),
(35, 42, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 15:49:51'),
(36, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 15:50:48'),
(37, 36, 'Password Reset', 'Reset password for  to default \'password123\'', '127.0.0.1', '2026-03-11 15:50:59'),
(38, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 15:51:21'),
(39, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 15:52:03'),
(40, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 15:59:33'),
(41, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:01:01'),
(42, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:04:57'),
(43, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:05:12'),
(44, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:11:54'),
(45, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:12:21'),
(46, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:12:40'),
(47, 40, 'Time In', 'Employee clocked in at 17:29:50', '::1', '2026-03-11 16:29:50'),
(48, 40, 'Time Out', 'Employee clocked out at 17:29:55', '::1', '2026-03-11 16:29:55'),
(49, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:32:38'),
(50, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 16:56:32'),
(51, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 17:18:55'),
(52, 40, 'Time In', 'Employee clocked in at 18:21:12', '::1', '2026-03-11 17:21:12'),
(53, 40, 'Time Out', 'Employee clocked out at 18:21:21', '::1', '2026-03-11 17:21:21'),
(54, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 17:22:12'),
(55, 40, 'Time In', 'Employee clocked in at 01:26:25', '::1', '2026-03-11 17:26:25'),
(56, 40, 'Time Out', 'Employee clocked out at 01:26:29', '::1', '2026-03-11 17:26:30'),
(57, 40, 'Time In', 'Employee clocked in at 01:31:04', '::1', '2026-03-11 17:31:04'),
(58, 40, 'Time Out', 'Employee clocked out at 01:35:18', '::1', '2026-03-11 17:35:18'),
(59, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 17:35:49'),
(60, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 17:42:04'),
(61, 40, 'Time In', 'Employee clocked in at 01:59:12', '::1', '2026-03-11 17:59:12'),
(62, 40, 'Time Out', 'Employee clocked out at 01:59:22', '::1', '2026-03-11 17:59:22'),
(63, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 18:04:15'),
(64, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 18:30:41'),
(65, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 18:38:48'),
(66, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 18:40:10'),
(67, 40, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 23:55:56'),
(68, 36, 'Login', 'User logged into the system', '127.0.0.1', '2026-03-11 23:58:04'),
(69, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 00:18:11'),
(70, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 00:18:25'),
(71, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 00:48:29'),
(72, 36, 'Security Update', 'User successfully changed their password.', '127.0.0.1', '2026-03-12 01:00:51'),
(73, 36, 'Security Update', 'User successfully changed their password.', '127.0.0.1', '2026-03-12 01:08:01'),
(74, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-12 01:08:10'),
(75, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-12 01:08:12'),
(76, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-12 01:08:14'),
(77, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-12 01:08:16'),
(78, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-12 01:08:19'),
(79, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 01:21:25'),
(80, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 01:24:37'),
(81, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 01:36:37'),
(82, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 01:38:16'),
(83, 36, 'Time In', 'Employee clocked in at 09:39:27', '::1', '2026-03-12 01:39:27'),
(84, 36, 'Time Out', 'Employee clocked out at 09:39:30', '::1', '2026-03-12 01:39:31'),
(85, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 01:50:52'),
(86, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:33:08'),
(87, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:33:18'),
(88, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:34:08'),
(89, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:49:50'),
(90, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:54:20'),
(91, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:57:12'),
(92, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:58:53'),
(93, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 02:59:24'),
(94, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 03:29:10'),
(95, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-12 03:29:50'),
(96, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-15 06:31:13'),
(97, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:00:24'),
(98, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:04:28'),
(99, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:05:31'),
(100, 40, 'Leave Application', 'Employee applied for Emergency Leave (2026-03-16 to 2026-03-17)', '::1', '2026-03-16 07:06:12'),
(101, 40, 'Leave Application', 'Employee applied for Vacation Leave (2026-03-24 to 2026-03-26)', '::1', '2026-03-16 07:08:33'),
(102, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:13:49'),
(103, 36, 'Added New Employee', 'Created account for Andrew Garfield (andrew_garfield)', '127.0.0.1', '2026-03-16 07:14:23'),
(104, 36, 'Deleted Employee', 'Permanently removed account of Andrew Garfield', '127.0.0.1', '2026-03-16 07:14:36'),
(105, 38, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:16:19'),
(106, 39, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:16:35'),
(107, 39, 'Leave Application', 'Employee applied for Sick Leave (2026-03-16 to 2026-03-17)', '::1', '2026-03-16 07:16:54'),
(108, 39, 'Leave Approved', 'Admin linda_lewis Approved the Sick Leave for Linda Lewis.', '::1', '2026-03-16 07:19:12'),
(109, 39, 'Leave Rejected', 'Admin linda_lewis Rejected the Vacation Leave for Justine Lapinig.', '::1', '2026-03-16 07:19:22'),
(110, 39, 'Leave Application', 'Employee applied for Emergency Leave (2026-03-19 to 2026-03-20)', '::1', '2026-03-16 07:19:50'),
(111, 39, 'Leave Rejected', 'Admin linda_lewis Rejected the Emergency Leave for Linda Lewis.', '::1', '2026-03-16 07:19:59'),
(112, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:23:03'),
(113, 40, 'Leave Rejected', 'Admin justine_lapinig Rejected the Emergency Leave for Justine Lapinig.', '::1', '2026-03-16 07:26:20'),
(114, 40, 'Leave Approved', 'Admin justine_lapinig Approved the Vacation Leave for Justine Lapinig.', '::1', '2026-03-16 07:26:28'),
(115, 40, 'Leave Approved', 'Admin justine_lapinig Approved the Sick Leave for Justine Lapinig.', '::1', '2026-03-16 07:27:39'),
(116, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:38:04'),
(117, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 07:49:57'),
(118, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 08:31:40'),
(119, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 08:45:59'),
(120, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 08:47:27'),
(121, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 08:52:51'),
(122, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 08:53:00'),
(123, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:01:00'),
(124, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:01:41'),
(125, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:12:25'),
(126, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:13:21'),
(127, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:15:40'),
(128, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:15:59'),
(129, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:23:59'),
(130, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:36:54'),
(131, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:38:14'),
(132, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:49:23'),
(133, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 09:53:51'),
(134, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 10:13:26'),
(135, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 10:29:17'),
(136, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 10:31:51'),
(137, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:03:17'),
(138, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:04:43'),
(139, 40, 'Profile Update', 'User ID 40 updated their profile information.', '::1', '2026-03-16 11:16:30'),
(140, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:21:54'),
(141, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-16 11:22:57'),
(142, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:23:12'),
(143, 40, 'Update Profile Settings', 'User updated their account details and security.', '::1', '2026-03-16 11:23:46'),
(144, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:24:11'),
(145, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:28:08'),
(146, 40, 'Update Profile Settings', 'User updated their account details and security.', '::1', '2026-03-16 11:29:29'),
(147, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:29:58'),
(148, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-16 11:30:13'),
(149, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:10:11'),
(150, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:18:40'),
(151, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:19:18'),
(152, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:29:12'),
(153, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:31:58'),
(154, 36, 'Added New Employee', 'Created account for John Mar Rodriguez (john_mar)', '127.0.0.1', '2026-03-17 05:33:04'),
(155, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-17 05:33:58'),
(156, 45, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:34:30'),
(157, 45, 'Time In', 'Employee clocked in at 13:34:33', '::1', '2026-03-17 05:34:33'),
(158, 45, 'Leave Application', 'Employee applied for Vacation Leave (2026-03-19 to 2026-03-21)', '::1', '2026-03-17 05:34:58'),
(159, 45, 'Leave Approved', 'Admin john_mar Approved the Vacation Leave for John Mar Rodriguez.', '::1', '2026-03-17 05:35:16'),
(160, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:35:45'),
(161, 45, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-17 05:36:13'),
(162, 45, 'Time Out', 'Employee clocked out at 13:36:15', '::1', '2026-03-17 05:36:15'),
(163, 45, 'Update Profile Settings', 'User updated their account details and security.', '::1', '2026-03-17 05:36:34'),
(164, 45, 'Update Profile Settings', 'User updated their account details and security.', '::1', '2026-03-17 05:36:57'),
(165, 36, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-22 12:37:58'),
(166, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-22 13:10:03'),
(167, 36, 'Update Role', 'Admin changed user ID 38 role to hr_office.', NULL, '2026-03-22 13:10:38'),
(168, 36, 'Update Role', 'Admin changed user ID 38 role to manager.', NULL, '2026-03-22 13:10:45'),
(169, 40, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-22 13:11:46'),
(170, 40, 'Time In', 'Employee clocked in at 21:12:17', '::1', '2026-03-22 13:12:17'),
(171, 40, 'Time Out', 'Employee clocked out at 21:12:22', '::1', '2026-03-22 13:12:22'),
(172, 45, 'Login', 'User logged into the system successfully', '127.0.0.1', '2026-03-22 13:16:24'),
(173, 45, 'Time In', 'Employee clocked in at 21:16:25', '::1', '2026-03-22 13:16:26'),
(174, 45, 'Time Out', 'Employee clocked out at 21:17:35', '::1', '2026-03-22 13:17:35'),
(175, 45, 'Time In', 'Employee clocked in at 21:23:10', '::1', '2026-03-22 13:23:10'),
(176, 45, 'Time Out', 'Employee clocked out at 21:23:11', '::1', '2026-03-22 13:23:11'),
(177, 45, 'Time In', 'Employee clocked in at 21:26:34', '::1', '2026-03-22 13:26:34'),
(178, 45, 'Time Out', 'Employee clocked out at 21:28:57', '::1', '2026-03-22 13:28:57'),
(179, 45, 'Time In', 'Employee clocked in at 21:35:45', '::1', '2026-03-22 13:35:45'),
(180, 45, 'Time Out', 'Employee clocked out at 21:42:39', '::1', '2026-03-22 13:42:39'),
(181, 45, 'Update Profile Settings', 'User updated their account details and security.', '::1', '2026-03-22 13:43:05'),
(182, 45, 'Time In', 'Employee clocked in at 21:48:42', '::1', '2026-03-22 13:48:42'),
(183, 45, 'Time Out', 'Employee clocked out at 21:49:56', '::1', '2026-03-22 13:49:56'),
(184, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 14:23:53'),
(185, 40, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 14:24:04'),
(186, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 14:37:31'),
(187, 40, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 14:38:08'),
(188, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 14:46:59'),
(189, 40, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 14:47:28'),
(190, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 15:01:45'),
(191, 40, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 15:02:40'),
(192, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-22 15:02:53'),
(193, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 10:39:42'),
(194, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 11:48:26'),
(195, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:01:14'),
(196, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-24 12:01:38'),
(197, 38, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:02:00'),
(198, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:02:23'),
(199, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-24 12:03:28'),
(200, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-24 12:03:58'),
(201, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:04:16'),
(202, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:11:10'),
(203, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:34:07'),
(204, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:41:58'),
(205, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-24 12:42:07'),
(206, 36, 'Password Reset', 'Reset password for  to default \'@Password123\'', '127.0.0.1', '2026-03-24 12:56:23'),
(207, 37, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:56:37'),
(208, 37, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 12:58:44'),
(209, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 13:03:26'),
(210, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 13:13:09'),
(211, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 13:17:09'),
(212, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 13:37:54'),
(213, 42, 'Time In', 'Employee clocked in at 21:37:56', '::1', '2026-03-24 13:37:56'),
(214, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 13:38:08'),
(215, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 14:37:35'),
(216, 42, 'Time Out', 'Employee clocked out at 22:37:37', '::1', '2026-03-24 14:37:37'),
(217, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 14:37:51'),
(218, 42, 'Leave Application', 'Employee applied for Sick Leave (2026-03-24 to 2026-03-25)', '::1', '2026-03-24 14:38:10'),
(219, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 14:38:25'),
(220, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 15:33:15'),
(221, 40, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 15:49:39'),
(222, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 15:55:01'),
(223, 40, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 15:55:21'),
(224, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 16:34:32'),
(225, 36, 'Update Role', 'Admin changed user ID 38 role to admin.', NULL, '2026-03-24 16:36:54'),
(226, 36, 'Update Role', 'Admin changed user ID 38 role to employee.', NULL, '2026-03-24 16:37:28'),
(227, 36, 'Update Role', 'Admin changed user ID 38 role to admin.', NULL, '2026-03-24 16:37:42'),
(228, 36, 'Update Role', 'Admin changed user ID 38 role to employee.', NULL, '2026-03-24 16:37:45'),
(229, 36, 'Added New Employee', 'Created account for Andrew Garfield (andrew_garfield)', '127.0.0.1', '2026-03-24 16:38:16'),
(230, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 21:35:22'),
(231, 42, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 21:36:55'),
(232, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-24 21:44:58'),
(233, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-28 11:38:20'),
(234, 36, 'Added New Employee', 'Created account for John Laurence Gilbuena (john_laurence)', '127.0.0.1', '2026-03-28 12:03:35'),
(235, 36, 'Added New Employee', 'Created account for Francisco Aguilar (francisco_aguilar)', '127.0.0.1', '2026-03-28 12:04:54'),
(236, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-28 13:46:50'),
(237, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-28 14:03:59'),
(238, 36, 'Login', 'User logged in successfully', '127.0.0.1', '2026-03-28 14:09:28'),
(239, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 14:12:22'),
(240, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 14:14:16'),
(241, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 14:28:59'),
(242, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 14:29:11'),
(243, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 14:31:17'),
(244, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 14:33:12'),
(245, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 14:33:22'),
(246, 36, 'Password Reset', 'User Jhon Carlo successfully reset their password via email.', '::1', '2026-03-28 14:42:41'),
(247, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 14:42:57'),
(248, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 14:43:05'),
(251, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 15:26:29'),
(252, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 15:26:46'),
(253, 36, 'Deleted Employee', 'Permanently removed account of John Laurence Gilbuena', '127.0.0.1', '2026-03-28 16:01:46'),
(254, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:11:05'),
(255, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:11:18'),
(256, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:14:26'),
(257, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:14:38'),
(258, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:14:59'),
(259, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:15:25'),
(260, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:15:32'),
(261, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:15:53'),
(262, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:18:57'),
(263, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:19:16'),
(264, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:19:53'),
(265, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:25:41'),
(266, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:25:47'),
(267, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:26:11'),
(268, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:29:29'),
(269, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:30:52'),
(270, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:30:58'),
(271, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:31:26'),
(272, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:32:00'),
(273, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:32:30'),
(274, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:32:41'),
(275, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:34:01'),
(276, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:37:25'),
(277, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:37:36'),
(278, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:38:16'),
(279, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:39:15'),
(280, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:39:19'),
(281, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:50:51'),
(282, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:51:09'),
(283, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:51:57'),
(284, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:56:36'),
(285, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 16:56:43'),
(286, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 16:57:11'),
(287, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 17:03:05'),
(288, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 17:03:15'),
(289, 36, 'Login (Skip OTP)', 'User logged in within 2-minute OTP validity.', '127.0.0.1', '2026-03-28 17:03:30'),
(290, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 17:11:30'),
(291, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 17:11:40'),
(292, 36, 'Login (Skip OTP)', 'User logged in within 2-minute OTP validity.', '127.0.0.1', '2026-03-28 17:12:07'),
(293, 36, 'Deleted Employee', 'Permanently removed account of John Laurence Gilbuena', '127.0.0.1', '2026-03-28 17:16:34'),
(294, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 17:18:31'),
(295, 36, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 17:18:38'),
(296, 36, 'Login (Skip OTP)', 'User logged in within 2-minute OTP validity.', '127.0.0.1', '2026-03-28 17:19:10'),
(297, 50, 'Password Reset', 'User John Laurence Gilbuena successfully reset their password via email.', '::1', '2026-03-28 17:21:41'),
(298, 50, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 17:22:01'),
(299, 50, 'OTP Verified', 'User successfully verified OTP and logged in.', '::1', '2026-03-28 17:22:11'),
(300, 36, 'Login (Skip OTP)', 'User logged in within 2-minute OTP validity.', '127.0.0.1', '2026-03-28 17:22:57'),
(301, 36, 'Login (Skip OTP)', 'User logged in within 2-minute OTP validity.', '127.0.0.1', '2026-03-28 17:23:49'),
(302, 36, 'OTP Sent', 'Verification code sent to email', '127.0.0.1', '2026-03-28 17:24:31');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `leave_type` enum('Sick Leave','Vacation Leave','Emergency Leave') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `user_id`, `leave_type`, `start_date`, `end_date`, `reason`, `status`, `created_at`) VALUES
(1, 40, 'Sick Leave', '2026-03-12', '2026-03-14', 'sakit ulo ko eh!', 'Approved', '2026-03-12 03:20:56'),
(2, 40, 'Vacation Leave', '2026-03-27', '2026-03-30', 'asdqwd', 'Approved', '2026-03-12 03:28:57'),
(3, 40, 'Emergency Leave', '2026-03-16', '2026-03-17', 'as', 'Rejected', '2026-03-16 07:06:12'),
(4, 40, 'Vacation Leave', '2026-03-24', '2026-03-26', 'asd', 'Rejected', '2026-03-16 07:08:33'),
(5, 39, 'Sick Leave', '2026-03-16', '2026-03-17', 'fq', 'Approved', '2026-03-16 07:16:54'),
(6, 39, 'Emergency Leave', '2026-03-19', '2026-03-20', 'w', 'Rejected', '2026-03-16 07:19:50'),
(7, 45, 'Vacation Leave', '2026-03-19', '2026-03-21', 'lakbay', 'Approved', '2026-03-17 05:34:58'),
(8, 42, 'Sick Leave', '2026-03-24', '2026-03-25', 'asd', 'Pending', '2026-03-24 14:38:10');

-- --------------------------------------------------------

--
-- Table structure for table `payrolls`
--

CREATE TABLE `payrolls` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pay_period_start` date NOT NULL,
  `pay_period_end` date NOT NULL,
  `gross_salary` decimal(10,2) NOT NULL,
  `deductions` decimal(10,2) DEFAULT 0.00,
  `net_salary` decimal(10,2) NOT NULL,
  `status` enum('Pending','Paid') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payrolls`
--

INSERT INTO `payrolls` (`id`, `user_id`, `pay_period_start`, `pay_period_end`, `gross_salary`, `deductions`, `net_salary`, `status`, `created_at`) VALUES
(1, 40, '2026-03-01', '2026-03-15', 7250.00, 280.00, 6970.00, 'Paid', '2026-03-16 09:01:09'),
(2, 40, '2026-03-01', '2026-03-15', 7250.00, 280.00, 6970.00, 'Paid', '2026-03-16 09:12:55'),
(3, 39, '2026-03-01', '2026-03-15', 5750.00, 220.00, 5530.00, 'Paid', '2026-03-16 09:20:55'),
(4, 38, '2026-03-01', '2026-03-15', 6478.00, 249.12, 6228.88, 'Paid', '2026-03-16 09:21:36'),
(5, 42, '2026-03-01', '2026-03-15', 5250.00, 200.00, 5050.00, 'Paid', '2026-03-17 05:30:51'),
(6, 45, '2026-03-01', '2026-03-15', 6472.00, 248.88, 6223.12, 'Paid', '2026-03-17 05:33:43'),
(7, 39, '2026-03-01', '2026-03-15', 5750.00, 220.00, 5530.00, 'Paid', '2026-03-22 12:50:03'),
(8, 38, '2026-03-01', '2026-03-15', 6478.00, 249.12, 6228.88, 'Paid', '2026-03-22 12:50:25'),
(9, 42, '2026-03-01', '2026-03-15', 5262.00, 200.48, 5061.52, 'Paid', '2026-03-22 13:00:49'),
(10, 45, '2026-03-01', '2026-03-15', 6472.00, 248.88, 6223.12, 'Paid', '2026-03-22 13:02:44'),
(11, 42, '2026-03-01', '2026-03-15', 5262.00, 200.48, 5061.52, 'Paid', '2026-03-22 13:05:16'),
(12, 40, '2026-03-01', '2026-03-15', 7250.00, 280.00, 6970.00, 'Paid', '2026-03-22 13:05:54'),
(13, 38, '2026-03-01', '2026-03-15', 6478.00, 249.12, 6228.88, 'Paid', '2026-03-22 13:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `job_department` varchar(50) NOT NULL,
  `basic_salary` decimal(10,2) DEFAULT 0.00,
  `profile_pic` varchar(255) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expire` datetime DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `fullname`, `email`, `job_department`, `basic_salary`, `profile_pic`, `contact_number`, `address`, `reset_token`, `token_expire`, `otp_code`) VALUES
(36, 'admin_aura', '$2y$10$eGCSyTw4O3ocyp06V1jTQerjZso11JXoD8EAM5xehPAOsRPBeY1Xq', 'admin', 'Jhon Carlo', 'carloreyes1126@gmail.com', 'None', 0.00, 'profile_36_1773194426.jpg', NULL, NULL, 'efcf95bc23fa4046f0c3f3aa47b27ddca0581a8217ace3db1e38bc39fa9bb862', '2026-03-29 02:17:56', '496239'),
(37, 'jhon_carlo', '$2y$10$BuYIgmM0H49kRxnfGtZizeo/MEO/lR4q3pZeS0mi5emU5fHzzZ5I6', 'admin', 'Jhon Carlo O. Reyes', 'jcarloreyes1106@gmail.com', 'None', 10000.00, NULL, NULL, NULL, '040792fbde42b1cefcb7eeb6a49d48a2258c44785cd05617207752bfc402f390', '2026-03-28 22:43:08', NULL),
(38, 'linda_walker', '$2y$10$PsUfW.lCgCx5FaTsu7l0tu28kfe6Kv5Tus2Do5AtCebkcSri33VAq', 'employee', 'Linda Walker', NULL, 'F&B', 12456.00, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 'linda_lewis', '$2y$10$U6Rn9.fzGeWbZvZlxWK22u1umCi7W5eNT.TuoMvrwEEhULG5em7uy', 'employee', 'Linda Lewis', NULL, 'Housekeeping', 11000.00, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 'justine_lapinig', '$2y$10$E.8ddMXnAV6fKUlYleqXL.Gx60q6NjEP1WjJFFspgwXR.B5NhMfpa', 'employee', 'Justine Lapinig', NULL, 'Maintenance', 14000.00, 'profile_40_1773659116.jpg', '09501127420', 'Sauyo', NULL, NULL, NULL),
(42, 'anna_mendoza', '$2y$10$J.H4P93UDGHpyQuoWcV.6eTxlDHYcKPX.UuOPXSZnIsxCPqOYw3xK', 'employee', 'Anna Mendoza', NULL, 'Front Desk', 10024.00, NULL, NULL, NULL, NULL, NULL, NULL),
(45, 'john_mar', '$2y$10$0eNsSlGEpqLHkCw1kB3DruVGGmPSaavDvnvFI//QJCUJjxYy.zQlm', 'employee', 'John Mar Rodriguez', NULL, 'Housekeeping', 12444.00, 'profile_45_1773725794.jpg', '09501127420', 'bcp', NULL, NULL, NULL),
(46, 'andrew_garfield', '$2y$10$4wRDqI/W7XlVPRPQm5W3duaomOPs9sOe0W2HD1Cl4w7lefifsG1ae', 'employee', 'Andrew Garfield', NULL, 'Maintenance', 10000.00, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 'francisco_aguilar', '$2y$10$/ezyCb9zE2bkfKRYpqBwjepgrGRFA8IE0oNC/YYPk.QIigLXvD.6e', 'employee', 'Francisco Aguilar', '1@gmail.com', 'Housekeeping', 7200.00, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 'john_laurence', '$2y$10$nuWf/KcIcSgyTwpxqLwZFenl76J/4LS/cRu39JCtKlIbaQdDXdohi', 'employee', 'John Laurence Gilbuena', 'carloreyes2629@gmail.com', 'Front Desk', 8000.00, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=303;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD CONSTRAINT `payrolls_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
