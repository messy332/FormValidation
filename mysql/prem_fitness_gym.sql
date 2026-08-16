-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 16, 2026 at 02:43 AM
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
-- Database: `prem_fitness_gym`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_requests`
--

CREATE TABLE `access_requests` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `username` varchar(100) NOT NULL,
  `full_name` varchar(200) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `requested_feature` varchar(120) NOT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `reviewed_by` varchar(100) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `access_requests`
--

INSERT INTO `access_requests` (`id`, `user_id`, `username`, `full_name`, `role`, `requested_feature`, `message`, `status`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, '2026-0004', 'Juan_1', NULL, 'user', 'activity_logs', NULL, 'rejected', 'Parmindr_1', '2026-07-27 10:06:32', '2026-06-23 17:39:54', '2026-07-27 08:06:32'),
(2, '2026-0004', 'Juan_1', NULL, 'user', 'user_management', 'Hi', 'rejected', 'Parmindr_1', '2026-06-23 19:47:37', '2026-06-23 17:40:29', '2026-06-23 17:47:37'),
(3, '2026-0003', 'Maia_1', NULL, 'admin', 'activity_logs', 'I need to acccess this', 'approved', 'Parmindr_1', '2026-07-27 10:01:41', '2026-07-10 01:45:30', '2026-07-27 08:01:41'),
(4, '2026-0001', 'Parmindr_1', 'Parminder Cristoria', 'super_admin', 'activity_logs', 'Granted directly by super admin.', 'approved', 'Parmindr_1', '2026-07-30 16:22:45', '2026-07-30 14:22:45', '2026-07-30 14:22:45'),
(5, '2026-0001', 'Parmindr_1', 'Parminder Cristoria', 'super_admin', 'database_management', 'Granted directly by super admin.', 'approved', 'Parmindr_1', '2026-07-30 16:22:57', '2026-07-30 14:22:57', '2026-07-30 14:22:57'),
(6, '2026-0004', 'Juan_1', 'Parminder Luna', 'admin', 'database_management', 'Granted directly by super admin.', 'approved', 'Parmindr_1', '2026-07-30 16:23:04', '2026-07-30 14:23:04', '2026-07-30 14:23:04'),
(7, '2026-0003', 'Maia_1', NULL, 'user', 'account_approvals', 'i need this', 'rejected', 'Parmindr_1', '2026-08-07 12:03:35', '2026-07-30 15:09:42', '2026-08-07 10:03:35'),
(8, '2026-0003', 'Maia_1', NULL, 'user', 'trash', 'sdsd', 'rejected', 'Parmindr_1', '2026-08-07 12:03:44', '2026-07-30 15:09:57', '2026-08-07 10:03:44'),
(9, '2026-0003', 'Maia_1', NULL, 'user', 'database_management', 'edsjdkjakdjad', 'rejected', 'Parmindr_1', '2026-08-07 11:38:43', '2026-07-30 15:10:04', '2026-08-07 09:38:43'),
(10, '2026-0003', 'Maia_1', NULL, 'user', 'promotion_requests', 'sdsds', 'pending', NULL, NULL, '2026-07-30 15:10:25', '2026-07-30 15:10:25'),
(11, '2026-0003', 'Maia_1', NULL, 'user', 'settings', NULL, 'pending', NULL, NULL, '2026-07-30 15:10:47', '2026-07-30 15:10:47'),
(12, '2026-0004', 'Juan_1', NULL, 'admin', 'access_requests', 'Granted directly by super admin.', 'rejected', 'Parmindr_1', '2026-08-07 12:12:43', '2026-08-06 02:07:04', '2026-08-07 10:12:43'),
(13, '2026-0004', 'Juan_1', 'Parminder Luna', '2026-0004', 'delete_user', 'This User is no longer in this system.', 'pending', 'Parmindr_1', '2026-08-07 12:03:40', '2026-08-07 00:14:29', '2026-08-07 10:03:40'),
(14, '2026-0004', 'Juan_1', 'Maia Cristoria', '2026-0003', 'delete_user', 'This user is no longer in the gym', 'approved', 'Parmindr_1', '2026-08-07 15:32:02', '2026-08-07 00:14:53', '2026-08-07 13:32:02'),
(15, '2026-0004', 'Juan_1', 'Jonna Cepeda', '2026-0002', 'delete_user', 'Just Delete', 'rejected', 'Parmindr_1', '2026-08-07 15:31:46', '2026-08-07 12:24:56', '2026-08-07 13:31:46'),
(16, '2026-0003', 'Maia_1', NULL, 'user', 'user_management', 'I need to have an access', 'pending', NULL, NULL, '2026-08-08 01:24:47', '2026-08-08 01:24:47');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `user_role` varchar(50) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `action_type` varchar(100) NOT NULL,
  `action_description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `device` varchar(100) DEFAULT NULL,
  `operating_system` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `logout_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `user_role`, `action`, `description`, `action_type`, `action_description`, `ip_address`, `user_agent`, `browser`, `device`, `operating_system`, `created_at`, `logout_at`) VALUES
(1, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-19 05:46:54', NULL),
(2, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-19 05:48:04', NULL),
(3, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-19 06:47:24', NULL),
(4, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-19 06:48:05', NULL),
(5, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-19 10:23:01', NULL),
(6, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-19 10:39:23', NULL),
(7, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-19 10:39:51', NULL),
(8, 2026, 'Parmindr_1', 'super_admin', 'User Unblocked', 'User account restored', 'update', 'Parmindr_1 unblocked user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 04:56:39', NULL),
(9, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 04:56:49', NULL),
(10, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Granted', 'Granted all privileges for admin ID: 2026-0003', 'update', 'Granted all privileges → admin ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 05:02:01', NULL),
(11, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Granted', 'Granted all privileges for admin ID: 2026-0003', 'update', 'Granted all privileges → admin ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 05:02:02', NULL),
(12, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0003', 'update', 'Revoked all privileges → admin ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 05:02:03', NULL),
(13, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"User Management\" for admin ID: 2026-0003', 'update', 'Granted privilege: User Management → admin ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 05:02:04', NULL),
(14, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Activity Logs\" for admin ID: 2026-0003', 'update', 'Granted privilege: Activity Logs → admin ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 05:02:07', NULL),
(15, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 05:54:49', NULL),
(16, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 12:08:34', NULL),
(17, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 12:56:26', NULL),
(19, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 13:42:12', NULL),
(20, 2026, 'Parmindr_1', 'super_admin', 'User Blocked', 'User account suspended', 'update', 'Parmindr_1 blocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 13:42:26', NULL),
(21, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 13:42:31', NULL),
(22, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:01:46', NULL),
(23, 2026, 'Parmindr_1', 'super_admin', 'User Unblocked', 'User account restored', 'update', 'Parmindr_1 unblocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:09:31', NULL),
(24, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:09:37', NULL),
(25, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:09:49', NULL),
(26, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:15:25', NULL),
(27, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:18:06', NULL),
(28, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:27:38', NULL),
(29, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-20 14:31:53', NULL),
(30, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-22 06:33:16', NULL),
(31, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-22 06:51:00', NULL),
(32, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-22 06:51:11', NULL),
(33, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-22 06:51:56', NULL),
(34, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-22 06:52:05', NULL),
(35, 2026, 'Parmindr_1', 'super_admin', 'User Deleted', 'User soft deleted', 'delete', 'Parmindr_1 deleted user ID: 2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-22 07:02:19', NULL),
(36, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 00:30:30', NULL),
(37, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 00:38:22', NULL),
(38, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 00:56:07', NULL),
(39, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 02:16:01', NULL),
(40, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:38:50', NULL),
(41, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:41:25', NULL),
(42, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:43:03', NULL),
(43, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:47:20', NULL),
(44, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:47:52', NULL),
(45, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:49:23', NULL),
(46, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:49:32', NULL),
(47, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:49:40', NULL),
(48, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:50:06', NULL),
(49, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:51:09', NULL),
(50, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 14:51:19', NULL),
(51, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 15:01:17', NULL),
(52, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 15:03:31', NULL),
(53, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 15:04:45', NULL),
(54, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 15:04:54', NULL),
(55, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 15:37:35', NULL),
(56, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 15:37:51', NULL),
(57, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 16:37:50', NULL),
(58, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 16:38:05', NULL),
(59, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 16:59:15', NULL),
(60, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 16:59:37', NULL),
(61, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 16:59:52', NULL),
(62, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:00:05', NULL),
(63, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:17:26', NULL),
(64, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:17:43', NULL),
(65, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:39:16', NULL),
(66, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:39:32', NULL),
(67, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:40:42', NULL),
(68, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:40:58', NULL),
(69, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:45:16', NULL),
(70, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:45:32', NULL),
(71, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:45:45', NULL),
(72, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:45:59', NULL),
(73, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:47:06', NULL),
(74, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:47:33', NULL),
(75, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-06-23 17:55:22', NULL),
(76, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-09 05:27:21', NULL),
(77, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-09 05:28:48', NULL),
(78, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-09 05:55:10', NULL),
(79, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-09 05:55:20', NULL),
(80, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-09 05:55:29', NULL),
(81, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-09 05:56:05', NULL),
(82, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-09 06:01:14', NULL),
(83, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-09 14:52:48', NULL),
(84, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:29:47', NULL),
(85, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:30:16', NULL),
(86, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:32:19', NULL),
(87, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:32:33', NULL),
(88, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:44:44', NULL),
(89, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:45:04', NULL),
(90, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:45:41', NULL),
(91, 2026, 'Juan_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:45:56', NULL),
(92, 2026, 'Juan_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Juan_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:46:22', NULL),
(93, 2026, 'Juan_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:46:35', NULL),
(94, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:46:47', NULL),
(95, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:47:29', NULL),
(96, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:47:42', NULL),
(97, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:51:42', NULL),
(98, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 01:53:27', NULL),
(99, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 02:09:48', NULL),
(100, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 02:13:06', NULL),
(101, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 02:13:13', NULL),
(102, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 02:13:35', NULL),
(103, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 02:13:46', NULL),
(104, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 02:14:09', NULL),
(105, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-10 02:34:36', NULL),
(106, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:36:47', NULL),
(107, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:38:52', NULL),
(108, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:39:03', NULL),
(109, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:41:37', NULL),
(110, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:50:58', NULL),
(111, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:51:14', NULL),
(112, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:51:23', NULL),
(113, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:52:09', NULL),
(114, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:52:18', NULL),
(115, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:52:25', NULL),
(116, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 13:52:39', NULL),
(117, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 14:27:37', NULL),
(118, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 14:27:50', NULL),
(119, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 14:27:58', NULL),
(120, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-11 14:28:09', NULL),
(121, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:41:20', NULL),
(122, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:41:20', NULL),
(123, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:45:11', NULL),
(124, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:45:24', NULL),
(125, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:46:25', NULL),
(126, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:47:11', NULL),
(127, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:47:19', NULL),
(128, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 02:47:37', NULL),
(129, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 04:54:19', NULL),
(130, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 04:54:28', NULL),
(131, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 04:55:21', NULL),
(132, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 04:55:31', NULL),
(133, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 04:57:12', NULL),
(134, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 04:57:21', NULL),
(135, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:02:33', NULL),
(136, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:02:42', NULL),
(137, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:10:55', NULL),
(138, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:11:05', NULL),
(139, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:16:08', NULL),
(140, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:16:16', NULL);
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `user_role`, `action`, `description`, `action_type`, `action_description`, `ip_address`, `user_agent`, `browser`, `device`, `operating_system`, `created_at`, `logout_at`) VALUES
(141, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:16:30', NULL),
(142, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:16:30', NULL),
(143, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:16:39', NULL),
(144, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-16 05:17:03', NULL),
(145, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 01:07:09', NULL),
(146, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 01:07:43', NULL),
(147, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 01:08:45', NULL),
(148, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 02:57:32', NULL),
(149, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 02:58:13', NULL),
(150, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 02:58:31', NULL),
(151, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 02:58:40', NULL),
(152, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 02:58:51', NULL),
(153, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 02:59:08', NULL),
(154, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 02:59:37', NULL),
(155, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 07:11:50', NULL),
(156, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 07:12:07', NULL),
(157, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 07:12:50', NULL),
(158, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 07:12:59', NULL),
(159, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-17 07:13:33', NULL),
(160, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-20 00:57:00', NULL),
(161, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-20 15:30:28', NULL),
(162, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 07:49:02', NULL),
(163, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 07:59:01', NULL),
(164, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:00:12', NULL),
(165, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:09:04', NULL),
(166, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:09:32', NULL),
(167, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:09:38', NULL),
(168, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:09:53', NULL),
(169, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:12:27', NULL),
(170, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:12:40', NULL),
(171, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-27 08:13:35', NULL),
(172, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-27 14:39:29', NULL),
(173, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-27 16:11:38', NULL),
(174, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:34:34', NULL),
(175, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:36:16', NULL),
(176, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:36:25', NULL),
(177, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:55:25', NULL),
(178, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:55:26', NULL),
(179, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:55:27', NULL),
(180, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:55:27', NULL),
(181, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:55:27', NULL),
(182, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 07:55:32', NULL),
(183, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 08:36:25', NULL),
(184, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:17:02', NULL),
(185, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:17:19', NULL),
(186, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:18:15', NULL),
(187, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:18:30', NULL),
(188, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:19:00', NULL),
(189, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:19:08', NULL),
(190, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:54:29', NULL),
(191, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 09:54:48', NULL),
(192, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 10:33:02', NULL),
(193, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 10:33:21', NULL),
(194, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 10:33:28', NULL),
(195, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 10:33:42', NULL),
(196, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 10:34:03', NULL),
(197, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 10:34:19', NULL),
(198, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 23:59:21', NULL),
(199, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-29 23:59:45', NULL),
(200, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:00:04', NULL),
(201, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:00:10', NULL),
(202, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:00:22', NULL),
(203, 2026, 'Juan_1', 'user', 'Profile Updated', 'Updated personal information', 'update', 'Juan_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:11:55', NULL),
(204, 2026, 'Juan_1', 'user', 'Profile Updated', 'Updated personal information', 'update', 'Juan_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:12:03', NULL),
(205, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:22:04', NULL),
(206, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:22:20', NULL),
(207, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:22:34', NULL),
(208, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:22:51', NULL),
(209, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:25:33', NULL),
(210, 2026, 'Maia_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:25:45', NULL),
(211, 2026, 'Maia_1', 'admin', 'Promotion Request Submit', 'Submitted a promotion request to super_admin', 'register', 'User Maia_1 requested a promotion from admin to super_admin. Reason: i want this role', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:38:34', NULL),
(212, 2026, 'Maia_1', 'admin', 'Role Change Direct', 'Directly changed user Maia_1 role to super_admin', 'update', 'Super Admin changed user ID 2026-0003 (Maia_1) role to super_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:41:09', NULL),
(213, 2026, 'Maia_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 00:48:17', NULL),
(214, 2026, 'Juan_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 01:00:07', NULL),
(215, 2026, 'Juan_1', 'user', 'Promotion Request Submit', 'Submitted a promotion request to admin', 'register', 'User Juan_1 requested a promotion from user to admin. Reason: Aiuiuiuiuiu787878', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 01:00:37', NULL),
(216, 2026, 'Juan_1', 'user', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 04:05:10', NULL),
(217, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 04:13:21', NULL),
(218, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Approval', 'Approved promotion of Juan_1 to admin', 'approve', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: approved', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 04:13:43', NULL),
(219, 2026, 'Parmindr_1', 'super_admin', 'Role Change Direct', 'Directly changed user Juan_1 role to user', 'update', 'Super Admin changed user ID 2026-0004 (Juan_1) role to user', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 04:13:52', NULL),
(220, 2026, 'Parmindr_1', 'super_admin', 'Role Change Direct', 'Directly changed user Maia_1 role to user', 'update', 'Super Admin changed user ID 2026-0003 (Maia_1) role to user', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 04:52:44', NULL),
(221, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Rejection', 'Rejected promotion of Maia_1 to super_admin', 'reject', 'Reviewed promotion request ID 1 for user Maia_1 (2026-0003). Action: rejected', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:20:17', NULL),
(222, 2026, 'Parmindr_1', 'super_admin', 'Role Change Direct', 'Directly changed user Juan_1 role to admin', 'update', 'Super Admin changed user ID 2026-0004 (Juan_1) role to admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:21:51', NULL),
(223, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:42:59', NULL),
(224, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:43:05', NULL),
(225, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:43:16', NULL),
(226, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:43:40', NULL),
(227, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:44:59', NULL),
(228, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 07:45:17', NULL),
(229, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-30 08:22:07', NULL),
(230, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-07-30 08:38:31', NULL),
(231, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 13:32:14', NULL),
(232, 2026, 'Parmindr_1', 'super_admin', 'User Blocked', 'User account suspended', 'update', 'Parmindr_1 blocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 14:59:10', NULL),
(233, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:08:13', NULL),
(234, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:08:35', NULL),
(235, 2026, 'Maia_1', 'user', 'Promotion Request Submit', 'Submitted a promotion request to super_admin', 'register', 'User Maia_1 requested a promotion from user to super_admin. Reason: kjkjdkjskdjskdjwioeuiwueiwq', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:11:14', NULL),
(236, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:11:57', NULL),
(237, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:12:17', NULL),
(238, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:21:16', NULL),
(239, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:21:29', NULL),
(240, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:24:46', NULL),
(241, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:25:08', NULL),
(242, 2026, 'Parmindr_1', 'super_admin', 'User Unblocked', 'User account restored', 'update', 'Parmindr_1 unblocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:25:26', NULL),
(243, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:25:33', NULL),
(244, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:25:44', NULL),
(245, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:26:30', NULL),
(246, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:26:43', NULL),
(247, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-30 15:34:44', NULL),
(248, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-31 00:25:58', NULL),
(249, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-07-31 02:33:30', NULL),
(250, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 00:44:52', NULL),
(251, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:00:08', NULL),
(252, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:00:08', NULL),
(253, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:03:23', NULL),
(254, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:03:26', NULL),
(255, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:06:03', NULL),
(256, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:07:49', NULL),
(257, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:09:19', NULL),
(258, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:09:27', NULL),
(259, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:10:17', NULL),
(260, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:15:42', NULL),
(261, 2026, 'Parmindr_1', 'super_admin', 'User Blocked', 'User account suspended', 'update', 'Parmindr_1 blocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:16:24', NULL),
(262, 2026, 'Parmindr_1', 'super_admin', 'User Unblocked', 'User account restored', 'update', 'Parmindr_1 unblocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:16:26', NULL),
(263, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Rejection', 'Rejected promotion of Maia_1 to super_admin', 'reject', 'Reviewed promotion request ID 3 for user Maia_1 (2026-0003). Action: rejected', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:17:02', NULL),
(264, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Granted', 'Granted all privileges for admin ID: 2026-0004', 'update', 'Granted all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:28:37', NULL),
(265, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0004', 'update', 'Revoked all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:28:37', NULL),
(266, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0004', 'update', 'Revoked all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:31:43', NULL),
(267, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Granted', 'Granted all privileges for admin ID: 2026-0004', 'update', 'Granted all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:31:46', NULL),
(268, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Granted', 'Granted all privileges for admin ID: 2026-0004', 'update', 'Granted all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:31:47', NULL),
(269, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0004', 'update', 'Revoked all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:31:48', NULL),
(270, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Delete Requests\" for admin ID: 2026-0004', 'update', 'Granted privilege: Delete Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:40:52', NULL),
(271, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Delete Requests\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Delete Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:40:53', NULL),
(272, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0004', 'update', 'Revoked all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:42:11', NULL),
(273, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0004', 'update', 'Revoked all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:42:35', NULL),
(274, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Granted', 'Granted all privileges for admin ID: 2026-0004', 'update', 'Granted all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:42:40', NULL),
(275, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Granted', 'Granted all privileges for admin ID: 2026-0004', 'update', 'Granted all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:53:36', NULL),
(276, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0004', 'update', 'Revoked all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 01:53:37', NULL),
(277, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:03:16', NULL),
(278, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:03:32', NULL),
(279, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:16:13', NULL),
(280, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:16:23', NULL);
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `user_role`, `action`, `description`, `action_type`, `action_description`, `ip_address`, `user_agent`, `browser`, `device`, `operating_system`, `created_at`, `logout_at`) VALUES
(281, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:23:24', NULL),
(282, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:24:16', NULL),
(283, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:25:24', NULL),
(284, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:25:43', NULL),
(285, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:29:34', NULL),
(286, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:31:44', NULL),
(287, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:41:58', NULL),
(288, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:47:51', NULL),
(289, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 02:49:03', NULL),
(290, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 03:24:56', NULL),
(291, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 03:25:04', NULL),
(292, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-06 03:25:14', NULL),
(293, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 10:13:24', NULL),
(294, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 10:33:25', NULL),
(295, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 10:33:38', NULL),
(296, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 10:34:03', NULL),
(297, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 10:59:49', NULL),
(298, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 12:26:42', NULL),
(299, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 12:40:28', NULL),
(300, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 13:49:45', NULL),
(301, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 13:50:18', NULL),
(302, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 13:50:54', NULL),
(303, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 15:35:57', NULL),
(304, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 15:36:13', NULL),
(305, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 15:39:42', NULL),
(306, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 15:39:50', NULL),
(307, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 15:42:14', NULL),
(308, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 15:42:23', NULL),
(309, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 16:02:08', NULL),
(310, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 16:03:35', NULL),
(311, 2026, 'Parmindr_1', 'super_admin', 'All Privileges Revoked', 'Revoked all privileges for admin ID: 2026-0004', 'update', 'Revoked all privileges → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 16:05:31', NULL),
(312, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 16:23:02', NULL),
(313, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-06 16:27:32', NULL),
(314, 2026, 'Juan_1', 'admin', 'Delete Request Submitted', 'Admin requested user deletion', 'delete', 'Juan_1 requested deletion of user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:14:29', NULL),
(315, 2026, 'Juan_1', 'admin', 'Delete Request Submitted', 'Admin requested user deletion', 'delete', 'Juan_1 requested deletion of user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:14:53', NULL),
(316, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:14:58', NULL),
(317, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:15:05', NULL),
(318, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:15:10', NULL),
(319, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:15:17', NULL),
(320, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"User Management\" for admin ID: 2026-0004', 'update', 'Granted privilege: User Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:49', NULL),
(321, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"User Management\" for admin ID: 2026-0004', 'update', 'Revoked privilege: User Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:49', NULL),
(322, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"User Management\" for admin ID: 2026-0004', 'update', 'Granted privilege: User Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:50', NULL),
(323, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"User Management\" for admin ID: 2026-0004', 'update', 'Revoked privilege: User Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:50', NULL),
(324, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"User Management\" for admin ID: 2026-0004', 'update', 'Granted privilege: User Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:51', NULL),
(325, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"User Management\" for admin ID: 2026-0004', 'update', 'Revoked privilege: User Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:52', NULL),
(326, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Activity Logs\" for admin ID: 2026-0004', 'update', 'Granted privilege: Activity Logs → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:52', NULL),
(327, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Activity Logs\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Activity Logs → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:53', NULL),
(328, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Account Approvals\" for admin ID: 2026-0004', 'update', 'Granted privilege: Account Approvals → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:54', NULL),
(329, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Account Approvals\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Account Approvals → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:54', NULL),
(330, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Access Requests\" for admin ID: 2026-0004', 'update', 'Granted privilege: Access Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:55', NULL),
(331, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Access Requests\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Access Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:55', NULL),
(332, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Promotion Requests\" for admin ID: 2026-0004', 'update', 'Granted privilege: Promotion Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:56', NULL),
(333, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Promotion Requests\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Promotion Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:56', NULL),
(334, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Delete Requests\" for admin ID: 2026-0004', 'update', 'Granted privilege: Delete Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:57', NULL),
(335, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Delete Requests\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Delete Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:57', NULL),
(336, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Database Management\" for admin ID: 2026-0004', 'update', 'Granted privilege: Database Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:58', NULL),
(337, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Database Management\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Database Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:59', NULL),
(338, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Trash\" for admin ID: 2026-0004', 'update', 'Granted privilege: Trash → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:18:59', NULL),
(339, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Trash\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Trash → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:19:00', NULL),
(340, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Database Management\" for admin ID: 2026-0004', 'update', 'Granted privilege: Database Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:19:00', NULL),
(341, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Database Management\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Database Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:19:01', NULL),
(342, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Database Management\" for admin ID: 2026-0004', 'update', 'Granted privilege: Database Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:19:01', NULL),
(343, 2026, 'Parmindr_1', 'super_admin', 'Privilege Granted', 'Granted \"Delete Requests\" for admin ID: 2026-0004', 'update', 'Granted privilege: Delete Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:19:01', NULL),
(344, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Delete Requests\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Delete Requests → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:19:03', NULL),
(345, 2026, 'Parmindr_1', 'super_admin', 'Privilege Revoked', 'Revoked \"Database Management\" for admin ID: 2026-0004', 'update', 'Revoked privilege: Database Management → admin ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:19:03', NULL),
(346, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:35:51', NULL),
(347, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:37:01', NULL),
(348, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:37:29', NULL),
(349, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 00:37:40', NULL),
(350, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 01:07:24', NULL),
(351, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 02:53:17', NULL),
(352, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-07 02:58:06', NULL),
(353, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 03:09:19', NULL),
(354, 2026, 'Parmindr_1', 'super_admin', 'Profile Updated', 'Updated personal information', 'update', 'Parmindr_1 updated their profile', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 07:09:38', NULL),
(355, 2026, 'Parmindr_1', 'super_admin', 'Password Changed', 'Changed account password', 'update', 'Parmindr_1 changed their password', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 07:10:03', NULL),
(356, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 07:11:20', NULL),
(357, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 07:12:12', NULL),
(358, 2026, 'Parmindr_1', 'super_admin', 'User Restored', 'User account restored from archive', 'restore', 'Parmindr_1 restored user ID: 2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 07:13:01', NULL),
(359, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 07:29:35', NULL),
(360, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 09:18:51', NULL),
(361, 2026, 'Parmindr_1', 'super_admin', 'User Deleted', 'User soft deleted', 'delete', 'Parmindr_1 deleted user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 09:25:34', NULL),
(362, 2026, 'Parmindr_1', 'super_admin', 'Account Rejected', 'Account rejectd by admin', 'reject', 'Parmindr_1 rejectd account ID: 2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 09:27:45', NULL),
(363, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Approval', 'Approved promotion of Juan_1 to admin', 'approve', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: approved', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 09:58:54', NULL),
(364, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Rejection', 'Rejected promotion of Maia_1 to super_admin', 'reject', 'Reviewed promotion request ID 1 for user Maia_1 (2026-0003). Action: rejected', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:03:50', NULL),
(365, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Approval', 'Approved promotion of Juan_1 to admin', 'approve', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: approved', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:12:51', NULL),
(366, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Unrejected', 'Unrejected promotion of Maia_1 (reverted to pending)', 'update', 'Reviewed promotion request ID 3 for user Maia_1 (2026-0003). Action: unreject', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:16:56', NULL),
(367, 2026, 'Parmindr_1', 'super_admin', 'Promotion Request Rejection', 'Rejected promotion of Juan_1 to admin', 'rejected', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: rejected', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:17:00', NULL),
(368, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:21:25', NULL),
(369, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:21:33', NULL),
(370, 2026, 'Parmindr_1', 'super_admin', 'User Restored', 'User account restored from archive', 'restore', 'Parmindr_1 restored user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:23:57', NULL),
(371, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:24:47', NULL),
(372, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:39:56', NULL),
(373, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 10:42:24', NULL),
(374, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 11:55:18', NULL),
(375, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:10:53', NULL),
(376, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:11:24', NULL),
(377, 2026, 'Parmindr_1', 'super_admin', 'User Updated', 'User profile edited', 'update', 'Parmindr_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:11:43', NULL),
(378, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:11:56', NULL),
(379, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:22:39', NULL),
(380, 2026, 'Juan_1', 'admin', 'Delete Request Submitted', 'Admin requested user deletion', 'delete', 'Juan_1 requested deletion of user ID: 2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:24:56', NULL),
(381, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:25:07', NULL),
(382, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:25:25', NULL),
(383, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:27:08', NULL),
(384, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:27:49', NULL),
(385, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:28:07', NULL),
(386, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:28:25', NULL),
(387, 2026, 'Juan_1', 'admin', 'Promotion Request Unrejected', 'Unrejected promotion of Juan_1 (reverted to pending)', 'update', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: unreject', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:31:53', NULL),
(388, 2026, 'Juan_1', 'admin', 'Promotion Request Approval', 'Approved promotion of Juan_1 to admin', 'approved', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: approved', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:31:56', NULL),
(389, 2026, 'Juan_1', 'admin', 'Promotion Request Rejection', 'Rejected promotion of Juan_1 to admin', 'rejected', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: rejected', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:39:38', NULL),
(390, 2026, 'Juan_1', 'admin', 'Promotion Request Approval', 'Approved promotion of Juan_1 to admin', 'approved', 'Reviewed promotion request ID 2 for user Juan_1 (2026-0004). Action: approved', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:50:41', NULL),
(391, 2026, 'Juan_1', 'admin', 'User Blocked', 'User account suspended', 'update', 'Juan_1 blocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:57:59', NULL),
(392, 2026, 'Juan_1', 'admin', 'User Unblocked', 'User account restored', 'update', 'Juan_1 unblocked user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 12:58:03', NULL),
(393, 2026, 'Juan_1', 'admin', 'User Updated', 'User profile edited', 'update', 'Juan_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:04:41', NULL),
(394, 2026, 'Juan_1', 'admin', 'User Updated', 'User profile edited', 'update', 'Juan_1 updated user ID: 2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:05:11', NULL),
(395, 2026, 'Juan_1', 'admin', 'User Updated', 'User profile edited', 'update', 'Juan_1 updated user ID: 2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:05:24', NULL),
(396, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:05:43', NULL),
(397, 2026, 'Jonna_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Jonna_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:06:01', NULL),
(398, 2026, 'Jonna_1', 'user', 'User Logout', 'Logged out', 'logout', 'Jonna_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:06:14', NULL),
(399, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:06:43', NULL),
(400, 2026, 'Parmindr_1', 'super_admin', 'Delete Request Rejected', 'Super admin rejected admin delete request', 'update', 'Parmindr_1 rejected delete request ID: 15', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:31:46', NULL),
(401, 2026, 'Parmindr_1', 'super_admin', 'Delete Request Approved', 'Super admin approved admin delete request', 'delete', 'Parmindr_1 approved deletion of user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:32:02', NULL),
(402, 2026, 'Parmindr_1', 'super_admin', 'User Restored', 'User account restored from archive', 'restore', 'Parmindr_1 restored user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:32:08', NULL),
(403, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-07 13:38:07', NULL),
(404, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 00:47:15', NULL),
(405, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 00:48:15', NULL),
(406, 2026, 'Jonna_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Jonna_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 00:48:26', NULL),
(407, 2026, 'Jonna_1', 'user', 'Promotion Request Submit', 'Submitted a promotion request to admin', 'register', 'User Jonna_1 requested a promotion from user to admin. Reason: I need this figures', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 00:59:47', NULL),
(408, 2026, 'Jonna_1', 'user', 'User Logout', 'Logged out', 'logout', 'Jonna_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 01:21:05', NULL),
(409, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 01:21:28', NULL),
(410, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 01:21:37', NULL),
(411, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 01:22:26', NULL),
(412, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 01:43:17', NULL),
(413, 2026, 'Jonna_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Jonna_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 01:43:38', NULL),
(414, 2026, 'Jonna_1', 'user', 'User Logout', 'Logged out', 'logout', 'Jonna_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-08 01:43:46', NULL),
(415, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:05:26', NULL),
(416, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:09:20', NULL),
(417, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:24:08', NULL),
(418, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:30:43', NULL),
(419, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:36:02', NULL);
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `user_role`, `action`, `description`, `action_type`, `action_description`, `ip_address`, `user_agent`, `browser`, `device`, `operating_system`, `created_at`, `logout_at`) VALUES
(420, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:36:20', NULL),
(421, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:40:19', NULL),
(422, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:41:03', NULL),
(423, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:43:19', NULL),
(424, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:47:14', NULL),
(425, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-09 06:49:38', NULL),
(426, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 10:17:26', NULL),
(427, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:43:02', NULL),
(428, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:44:26', NULL),
(429, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:45:03', NULL),
(430, 2026, 'Jonna_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Jonna_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:45:27', NULL),
(431, 2026, 'Jonna_1', 'user', 'User Logout', 'Logged out', 'logout', 'Jonna_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:45:58', NULL),
(432, 2026, 'Jonna_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Jonna_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:48:04', NULL),
(433, 2026, 'Jonna_1', 'user', 'User Logout', 'Logged out', 'logout', 'Jonna_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:48:24', NULL),
(434, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:48:48', NULL),
(435, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-09 16:50:34', NULL),
(436, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 01:35:47', NULL),
(437, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 01:42:43', NULL),
(438, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 01:48:19', NULL),
(439, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 01:50:10', NULL),
(440, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 01:51:54', NULL),
(441, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 01:59:30', NULL),
(442, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 01:59:45', NULL),
(443, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 02:01:21', NULL),
(444, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 02:01:31', NULL),
(445, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-10 02:09:44', NULL),
(446, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-10 03:35:58', NULL),
(447, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 15:15:39', NULL),
(448, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 15:16:23', NULL),
(449, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 15:22:45', NULL),
(450, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 15:24:11', NULL),
(451, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-10 15:39:16', NULL),
(452, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:20:27', NULL),
(453, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:21:05', NULL),
(454, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:23:07', NULL),
(455, 2026, 'Parmindr_1', 'super_admin', 'User Blocked', 'User account suspended', 'update', 'Parmindr_1 blocked user ID: 2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:24:11', NULL),
(456, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:26:18', NULL),
(457, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:28:53', NULL),
(458, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:29:21', NULL),
(459, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:30:14', NULL),
(460, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:30:22', NULL),
(461, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-12 04:34:56', NULL),
(462, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:13:24', NULL),
(463, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:19:05', NULL),
(464, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:19:18', NULL),
(465, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:20:34', NULL),
(466, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:20:59', NULL),
(467, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:21:12', NULL),
(468, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:28:15', NULL),
(469, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:28:52', NULL),
(470, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:29:19', NULL),
(471, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-13 12:32:19', NULL),
(472, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-14 09:28:17', NULL),
(473, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 10:35:10', NULL),
(474, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 13:05:56', NULL),
(475, 2026, 'Parmindr_1', 'super_admin', 'User Deleted', 'User soft deleted', 'delete', 'Parmindr_1 deleted user ID: 2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 13:37:25', NULL),
(476, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 13:37:30', NULL),
(477, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 13:38:56', NULL),
(478, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-14 14:03:15', NULL),
(479, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:02:45', NULL),
(480, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:20:53', NULL),
(481, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:23:26', NULL),
(482, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:26:27', NULL),
(483, 2026, 'Maia_1', 'user', 'User Login', 'Logged in successfully', 'login', 'Maia_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:29:39', NULL),
(484, 2026, 'Maia_1', 'user', 'User Logout', 'Logged out', 'logout', 'Maia_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:30:21', NULL),
(485, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:32:21', NULL),
(486, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:35:25', NULL),
(487, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:36:48', NULL),
(488, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:56:30', NULL),
(489, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:56:47', NULL),
(490, 2026, 'Parmindr_1', 'super_admin', 'User Logout', 'Logged out', 'logout', 'Parmindr_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-14 15:57:15', NULL),
(491, 2026, 'Parmindr_1', 'super_admin', 'User Login', 'Logged in successfully', 'login', 'Parmindr_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-15 14:07:53', NULL),
(492, 2026, 'toyland_admin', 'super_admin', 'User Logout', 'Logged out', 'logout', 'toyland_admin logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-15 15:11:37', NULL),
(493, 2026, 'Juan_1', 'admin', 'User Login', 'Logged in successfully', 'login', 'Juan_1 logged in from Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-15 15:28:12', NULL),
(494, 2026, 'Juan_1', 'admin', 'User Logout', 'Logged out', 'logout', 'Juan_1 logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'Chrome', 'Desktop', 'Windows', '2026-08-15 15:36:46', NULL),
(495, 2026, 'toyland_admin', 'super_admin', 'User Logout', 'Logged out', 'logout', 'toyland_admin logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', 'Edge', 'Desktop', 'Windows', '2026-08-15 15:55:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_privileges`
--

CREATE TABLE `admin_privileges` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(10) NOT NULL,
  `can_manage_users` tinyint(1) NOT NULL DEFAULT 1,
  `can_view_activity_logs` tinyint(1) NOT NULL DEFAULT 1,
  `can_approve_accounts` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_access_requests` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_promotions` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_deletions` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_database` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_trash` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_settings` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_privileges`
--

INSERT INTO `admin_privileges` (`id`, `admin_id`, `can_manage_users`, `can_view_activity_logs`, `can_approve_accounts`, `can_manage_access_requests`, `can_manage_promotions`, `can_manage_deletions`, `can_manage_database`, `can_manage_trash`, `can_manage_settings`, `updated_at`, `updated_by`) VALUES
(1, '2026-0003', 1, 1, 0, 0, 0, 0, 0, 0, 0, '2026-06-20 05:02:07', 'Parmindr_1'),
(2, '2026-0004', 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-08-07 00:19:03', 'Parmindr_1');

-- --------------------------------------------------------

--
-- Table structure for table `attempt`
--

CREATE TABLE `attempt` (
  `id` int(250) NOT NULL,
  `ip` varchar(250) NOT NULL,
  `login_time` bigint(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `class_enrollments`
--

CREATE TABLE `class_enrollments` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `class_id` int(11) NOT NULL,
  `status` enum('active','cancelled') DEFAULT 'active',
  `enrolled_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_enrollments`
--

INSERT INTO `class_enrollments` (`id`, `user_id`, `class_id`, `status`, `enrolled_at`) VALUES
(1, '2026-0004', 1, 'cancelled', '2026-07-11 22:25:42'),
(2, '2026-0004', 3, 'cancelled', '2026-07-16 10:43:59'),
(3, '2026-0004', 2, 'cancelled', '2026-07-16 10:44:08'),
(4, '2026-0004', 1, 'cancelled', '2026-07-16 10:44:10'),
(5, '2026-0004', 2, 'cancelled', '2026-07-16 10:44:16'),
(6, '2026-0004', 3, 'cancelled', '2026-07-16 10:44:17'),
(7, '2026-0004', 4, 'cancelled', '2026-07-16 10:44:19'),
(8, '2026-0004', 1, 'cancelled', '2026-07-16 10:52:15'),
(9, '2026-0004', 6, 'cancelled', '2026-07-16 12:00:22'),
(10, '2026-0004', 3, 'cancelled', '2026-07-16 12:00:24'),
(11, '2026-0004', 6, 'cancelled', '2026-07-16 12:30:38'),
(12, '2026-0004', 7, 'active', '2026-07-16 12:40:10'),
(13, '2026-0004', 2, 'active', '2026-07-16 12:40:11'),
(14, '2026-0004', 5, 'active', '2026-07-16 12:40:20'),
(15, '2026-0004', 1, 'active', '2026-07-16 12:40:21'),
(16, '2026-0004', 9, 'cancelled', '2026-07-16 12:43:42'),
(17, '2026-0004', 3, 'active', '2026-07-16 12:46:06'),
(18, '2026-0003', 6, 'cancelled', '2026-07-30 15:44:25'),
(19, '2026-0003', 9, 'cancelled', '2026-07-30 23:11:31'),
(20, '2026-0003', 9, 'cancelled', '2026-07-30 23:11:36'),
(21, '2026-0003', 2, 'active', '2026-07-30 23:24:17'),
(22, '2026-0003', 7, 'cancelled', '2026-07-30 23:28:58'),
(23, '2026-0003', 6, 'cancelled', '2026-08-06 23:48:15'),
(24, '2026-0003', 8, 'active', '2026-08-06 23:48:22'),
(25, '2026-0003', 4, 'active', '2026-08-06 23:57:21'),
(26, '2026-0002', 1, 'cancelled', '2026-08-08 09:03:53'),
(27, '2026-0002', 1, 'active', '2026-08-08 09:03:59');

-- --------------------------------------------------------

--
-- Table structure for table `gym_classes`
--

CREATE TABLE `gym_classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(60) NOT NULL,
  `coach_name` varchar(60) NOT NULL,
  `schedule_day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `schedule_time` time NOT NULL,
  `schedule_end_time` time NOT NULL DEFAULT '00:00:00',
  `description` varchar(255) DEFAULT '',
  `max_slots` int(11) DEFAULT 20,
  `is_active` tinyint(1) DEFAULT 1,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gym_classes`
--

INSERT INTO `gym_classes` (`id`, `class_name`, `coach_name`, `schedule_day`, `schedule_time`, `schedule_end_time`, `description`, `max_slots`, `is_active`, `deleted_at`, `created_at`) VALUES
(1, 'Morning Cardio', 'Coach Prem', 'Monday', '06:00:00', '07:00:00', 'High-energy cardio to kick off your week', 25, 1, NULL, '2026-07-11 22:23:56'),
(2, 'Strength Training', 'Coach Prem', 'Wednesday', '07:00:00', '08:00:00', 'Full-body strength and conditioning', 15, 1, NULL, '2026-07-11 22:23:56'),
(3, 'Yoga & Stretch', 'Coach Prem', 'Friday', '08:00:00', '09:00:00', 'Flexibility and mindfulness session', 12, 1, NULL, '2026-07-11 22:23:56'),
(4, 'HIIT Blast', 'Coach Prem', 'Saturday', '06:30:00', '07:30:00', 'Intense interval training for fat loss', 18, 1, NULL, '2026-07-11 22:23:56'),
(5, 'Zumba Dance', 'Coach Prem', 'Monday', '07:00:00', '08:00:00', 'High-energy dance fitness for all levels', 20, 0, '2026-08-07 17:30:31', '2026-07-16 11:59:21'),
(6, 'Boxing Basics', 'Coach Prem', 'Tuesday', '06:00:00', '07:00:00', 'Fundamentals of boxing and heavy bag work', 15, 1, NULL, '2026-07-16 11:59:21'),
(7, 'Core & Abs', 'Coach Prem', 'Wednesday', '08:00:00', '09:00:00', 'Targeted core strengthening and ab exercises', 18, 1, NULL, '2026-07-16 11:59:21'),
(8, 'Spin Cycle', 'Coach Prem', 'Thursday', '06:30:00', '07:30:00', 'Indoor cycling for endurance and fat burn', 12, 1, NULL, '2026-07-16 11:59:21'),
(9, 'Pilates Flow', 'Coach Prem', 'Friday', '07:00:00', '08:00:00', 'Low-impact full-body toning and flexibility', 16, 1, NULL, '2026-07-16 11:59:21'),
(10, 'CrossFit WOD', 'Coach Prem', 'Saturday', '07:00:00', '08:00:00', 'Daily workout of the day — strength and cardio', 20, 1, NULL, '2026-07-16 11:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL COMMENT 'Unique attempt ID',
  `ip_address` varchar(45) NOT NULL COMMENT 'IPv4 or IPv6 address of login attempt',
  `username` varchar(100) DEFAULT NULL COMMENT 'Username being attempted (nullable for security)',
  `success` tinyint(1) DEFAULT 0 COMMENT '1 if login succeeded, 0 if failed',
  `user_agent` text DEFAULT NULL COMMENT 'Browser/client user agent string',
  `attempt_time` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'When the login attempt occurred'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tracks login attempts for rate limiting and security analysis';

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `ip_address`, `username`, `success`, `user_agent`, `attempt_time`) VALUES
(1, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 10:35:10'),
(2, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 13:05:56'),
(3, '::1', 'Maia_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 13:37:43'),
(4, '::1', 'Maia_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 13:37:46'),
(5, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 13:38:56'),
(6, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-14 14:03:15'),
(7, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:02:45'),
(8, '::1', 'Maia_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:21:00'),
(9, '::1', 'Juan_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:21:58'),
(10, '::1', 'Parmindr_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:22:36'),
(11, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:23:26'),
(12, '::1', 'Maia_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:29:39'),
(13, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:32:21'),
(14, '::1', 'Maia_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:35:43'),
(15, '::1', 'Parmindr_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:36:40'),
(16, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:36:48'),
(17, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-14 15:56:47'),
(18, '::1', 'dsd', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-15 14:07:15'),
(19, '::1', 'dsd', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-15 14:07:15'),
(20, '::1', 'dsd', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-15 14:07:16'),
(21, '::1', 'Parmindr_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-15 14:07:53'),
(22, '::1', 'Maia_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-15 15:28:00'),
(23, '::1', 'Juan_1', 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-15 15:28:12'),
(24, '::1', 'Parmindr_1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-15 15:37:03');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `plan_name` varchar(60) NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `status` enum('paid','unpaid','overdue') DEFAULT 'unpaid',
  `paid_at` datetime DEFAULT NULL,
  `due_date` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `plan_name`, `amount`, `status`, `paid_at`, `due_date`, `created_at`, `is_deleted`, `deleted_at`) VALUES
(2, '2026-0003', 'Monthly', 5000.00, 'unpaid', NULL, '2026-07-29', '2026-07-29 17:36:34', 0, NULL),
(3, '2026-0003', 'Monthly', 5000.00, 'unpaid', NULL, '2026-07-29', '2026-07-30 23:17:57', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pending_registrations`
--

CREATE TABLE `pending_registrations` (
  `id` varchar(10) NOT NULL,
  `first_name` varchar(10) NOT NULL,
  `middle_initial` varchar(2) NOT NULL,
  `last_name` varchar(10) NOT NULL,
  `ex_name` varchar(10) NOT NULL,
  `sex` varchar(8) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(5) NOT NULL,
  `purok` varchar(10) NOT NULL,
  `barangay` varchar(10) NOT NULL,
  `city` varchar(10) NOT NULL,
  `province` varchar(15) NOT NULL,
  `country` varchar(15) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `email_address` varchar(45) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL,
  `auth1` varchar(255) NOT NULL,
  `auth2` varchar(255) NOT NULL,
  `auth3` varchar(255) NOT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pending_registrations`
--

INSERT INTO `pending_registrations` (`id`, `first_name`, `middle_initial`, `last_name`, `ex_name`, `sex`, `birthdate`, `age`, `purok`, `barangay`, `city`, `province`, `country`, `zip_code`, `email_address`, `username`, `password`, `auth1`, `auth2`, `auth3`, `submitted_at`) VALUES
('2026-0006', 'Maria', 'S', 'Salome', 'Sr', 'Female', '2000-05-09', 26, 'Purok-2', 'Tolosa', 'Cabadbaran', 'Agusan Del Nort', 'Philippines', '8605', 'jonnareecepeda@gmail.com', 'Maria_1', '$2y$10$dEHJvRgwOdAgPUPZrZZ0zuMKLycp1aP8u8MXhCBA5sU9mptg19jaW', '$2y$10$5lOAMtoSDse4k530fq/reOeN4iHYytGaxQpHX06pDH3JtdL/ND2rq', '$2y$10$1LRxd61.bLtAC6HzmS6FSet3qp28qVAOyCYQCDagth0LwN9VTM5n.', '$2y$10$2uSD1vGpQEHAzTARiAsAyud8hOzwBTDK6ZCoi2oxx6o/gbEIaRJvq', '2026-08-13 20:57:19');

-- --------------------------------------------------------

--
-- Table structure for table `promotion_requests`
--

CREATE TABLE `promotion_requests` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `username` varchar(100) NOT NULL,
  `full_name` varchar(200) DEFAULT NULL,
  `current_role` varchar(20) NOT NULL DEFAULT 'user',
  `requested_role` varchar(20) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `reviewed_by` varchar(100) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promotion_requests`
--

INSERT INTO `promotion_requests` (`id`, `user_id`, `username`, `full_name`, `current_role`, `requested_role`, `reason`, `status`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, '2026-0003', 'Maia_1', NULL, 'admin', 'super_admin', 'i want this role', 'rejected', 'Parmindr_1', '2026-08-07 12:03:50', '2026-07-30 00:38:34', '2026-08-07 10:03:50'),
(2, '2026-0004', 'Juan_1', NULL, 'user', 'admin', 'Aiuiuiuiuiu787878', 'approved', 'Juan_1', '2026-08-07 14:50:41', '2026-07-30 01:00:37', '2026-08-07 12:50:41'),
(3, '2026-0003', 'Maia_1', NULL, 'user', 'super_admin', 'kjkjdkjskdjskdjwioeuiwueiwq', 'pending', 'Parmindr_1', '2026-08-07 12:16:56', '2026-07-30 15:11:14', '2026-08-07 10:16:56'),
(4, '2026-0002', 'Jonna_1', NULL, 'user', 'admin', 'I need this figures', 'pending', NULL, NULL, '2026-08-08 00:59:47', '2026-08-08 00:59:47');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` varchar(10) NOT NULL,
  `first_name` varchar(10) NOT NULL,
  `middle_initial` varchar(2) NOT NULL,
  `last_name` varchar(10) NOT NULL,
  `ex_name` varchar(10) NOT NULL,
  `sex` varchar(8) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(5) NOT NULL,
  `purok` varchar(10) NOT NULL,
  `barangay` varchar(10) NOT NULL,
  `city` varchar(10) NOT NULL,
  `province` varchar(15) NOT NULL,
  `country` varchar(15) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `email_address` varchar(45) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL,
  `auth1` varchar(255) NOT NULL,
  `auth2` varchar(255) NOT NULL,
  `auth3` varchar(255) NOT NULL,
  `role` enum('user','admin','super_admin') NOT NULL DEFAULT 'user',
  `status` enum('pending','approved','rejected','blocked') NOT NULL DEFAULT 'pending',
  `force_setup` tinyint(1) NOT NULL DEFAULT 0,
  `reviewed_by` varchar(15) DEFAULT NULL,
  `approved_by` varchar(15) DEFAULT NULL,
  `reviewed_time` datetime DEFAULT NULL,
  `approval_time` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_time` datetime DEFAULT NULL,
  `created_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `first_name`, `middle_initial`, `last_name`, `ex_name`, `sex`, `birthdate`, `age`, `purok`, `barangay`, `city`, `province`, `country`, `zip_code`, `email_address`, `username`, `password`, `auth1`, `auth2`, `auth3`, `role`, `status`, `force_setup`, `reviewed_by`, `approved_by`, `reviewed_time`, `approval_time`, `is_deleted`, `deleted_time`, `created_time`) VALUES
('2026-0001', 'Parminder', 'C', 'Cristoria', '', 'Female', '2005-04-19', 21, 'Purok-1', 'Mabini', 'Cabadbaran', 'Agusan Del Nort', 'Philippines', '8605', 'parminder.cristoria@csucc.edu.ph', 'Admin_1', '$2y$10$vBmtoOp6F/OCXXO9ZkyQn.utTRT4Jkyivz04.E4F8sGKoL2y0xA8C', '$2y$10$kl5nqds0hxHERrmSSbysHemhXTmrVyhQdeJ/mRrvYcqTxMQqGafNm', '$2y$10$hRP9PUK73dfNUL7pLZCwL.o/iXG9itMX1vHrwoAA85VcJCD49V4.C', '$2y$10$7DnfoubsTm72j93Xim/VIOMO8Jp2jFRmAvj8CYWTnCDOmA7q2CIZ6', 'super_admin', 'approved', 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-06-19 09:34:06'),
('2026-0002', 'Jonna', '', 'Cepeda', '', 'Female', '2005-04-19', 21, 'Purok-1', 'Jobongga', 'Cbr', 'Adn', 'Philippines', '8605', 'jonna.cepeda@gmail.com', 'Jonna_1', '$2y$10$EEp7AgT90AoBBHX10zLHVePSC.nugER3oab0rOi1qJgCLbq.oT/uO', '$2y$10$UiNg6YhnBaeninlADOrgtOV7hVCDCcw.quoRsHdlAeOKEugvqkUhi', '$2y$10$QwroOv52CHall1gNneWGded6sd/bwQx79Cl.kUoaECEQ8XiYMzyem', '$2y$10$bF6d7lsWHPzd9Jyg7WEKiODq7orOO2e0ftzw0058RH6upsknHTGoq', 'user', 'blocked', 0, 'Parmindr_1', NULL, '2026-08-07 11:27:45', NULL, 0, NULL, '2026-06-19 10:09:21'),
('2026-0003', 'Maia', '', 'Cristoria', '', 'Female', '2005-05-10', 21, 'Purok-2', 'Jobongga', 'Cbr', 'Adn', 'Philippines', '8605', 'deleted_2026-0003@deleted.local', 'Maia_1', '$2y$10$avOEOioEUaEs68eHiVcduuhjiKOq/6W2Oa8co97gT4isfWnj4uqFC', '$2y$10$UXEeUh..4j9QZhYlXhQdj.q7qMdKfaslqz31YK0iHcl89h4X7jdla', '$2y$10$/7TCsUx/JvP1UmR7LNcSJOFQjFQmvVIogYulzIG3FzveVHyjKB46O', '$2y$10$M.QPbDabwwDvryz5YbPohuJu678W3HB7weV34PFETNsu0uXp5O4nK', 'user', 'approved', 0, 'Parmindr_1', 'Parmindr_1', '2026-06-19 04:50:13', '2026-06-19 04:50:13', 1, '2026-08-14 15:37:25', '2026-06-19 10:22:09'),
('2026-0004', 'Parminder', '', 'Luna', '', 'Male', '2005-01-01', 21, 'Purok-1', 'Bayabas', 'Cbr', 'Adn', 'Philippines', '8605', 'marissacristoria5@gmail.com', 'Juan_1', '$2y$10$01ciCdUrbo1ReilNM3jpPuo.8e7VjWpiL2ubMZdcd3BrdfXaV7SaS', '$2y$10$68x5KbPTgN8.KBzoqzvn.Oq30IoOFzb.lBVjafSc1IA8XrmdnwBEq', '$2y$10$68loqCZm39cGovECmKsC4us3hohE6EXitkrzeEaHT9/jGK7n4z6Li', '$2y$10$bTDJdvGygDqAJwzYsfbEt.PKkY8YlffeVqvn2VONsKO.4eFKYovZe', 'admin', 'approved', 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-06-20 20:59:14'),
('2026-0005', 'Marissa', '', 'Cristoria', '', 'Female', '1980-09-28', 45, 'Purok-2', 'Mabini', 'Cabadbaran', 'Agusan Del Nort', 'Philippines', '8605', 'parparcristoria902@gmail.com', 'Marissa_5', '$2y$10$Kkvyj4mb.iR3oy1lDiglI.SemRvkLAs5myKjWoxOqIUI4nr0g7ma.', '$2y$10$c/O5DJ9DxvGfCfEEagNdweKZdNCMEODLYS5Th0zUh97k6u4c0QaPK', '$2y$10$cHtoIN1cbMXIEJ3mQnTqmuqKCeueazxyUdywnuLgcnbvRCbnr9gKW', '$2y$10$fh6trBl4cGLWrfe1VJLcFeYSKq8vvI14ZQ5Nkpw4S156a4iICVdru', 'user', 'pending', 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-08-13 20:12:39');

--
-- Triggers `signup`
--
DELIMITER $$
CREATE TRIGGER `before_signup_insert` BEFORE INSERT ON `signup` FOR EACH ROW BEGIN
  DECLARE next_number INT;
  DECLARE year_part CHAR(4);
  SET year_part = YEAR(CURDATE());
  -- Get the next number based on the current year
  SELECT IFNULL(MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED)), 0) + 1
  INTO next_number
  FROM signup
  WHERE SUBSTRING(id, 1, 4) = year_part;
  -- Format the new ID (e.g., 2025-0001)
  SET NEW.id = CONCAT(year_part, '-', LPAD(next_number, 4, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `weight_logs`
--

CREATE TABLE `weight_logs` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `weight_kg` decimal(5,2) NOT NULL,
  `logged_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weight_logs`
--

INSERT INTO `weight_logs` (`id`, `user_id`, `weight_kg`, `logged_at`) VALUES
(1, '2026-0004', 55.00, '2026-07-11 22:26:27'),
(2, '2026-0004', 50.00, '2026-07-16 10:44:36'),
(3, '2026-0004', 20.00, '2026-07-27 16:11:06'),
(4, '2026-0004', 20.00, '2026-07-30 08:10:21'),
(5, '2026-0003', 50.00, '2026-07-30 15:44:36'),
(6, '2026-0003', 23.00, '2026-08-06 10:17:48'),
(7, '2026-0002', 60.00, '2026-08-08 09:04:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_requests`
--
ALTER TABLE `access_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_access_requests_status` (`status`),
  ADD KEY `idx_access_requests_user_id` (`user_id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_privileges`
--
ALTER TABLE `admin_privileges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_admin` (`admin_id`);

--
-- Indexes for table `class_enrollments`
--
ALTER TABLE `class_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `gym_classes`
--
ALTER TABLE `gym_classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ip_time` (`ip_address`,`attempt_time`) COMMENT 'For counting recent attempts from IP',
  ADD KEY `idx_username_time` (`username`,`attempt_time`) COMMENT 'For counting attempts per username',
  ADD KEY `idx_success` (`success`) COMMENT 'For filtering failed attempts';

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pending_registrations`
--
ALTER TABLE `pending_registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promotion_requests`
--
ALTER TABLE `promotion_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_promotion_requests_status` (`status`),
  ADD KEY `idx_promotion_requests_user_id` (`user_id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email_address` (`email_address`);

--
-- Indexes for table `weight_logs`
--
ALTER TABLE `weight_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_requests`
--
ALTER TABLE `access_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=496;

--
-- AUTO_INCREMENT for table `admin_privileges`
--
ALTER TABLE `admin_privileges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `class_enrollments`
--
ALTER TABLE `class_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `gym_classes`
--
ALTER TABLE `gym_classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Unique attempt ID', AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `promotion_requests`
--
ALTER TABLE `promotion_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `weight_logs`
--
ALTER TABLE `weight_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `class_enrollments`
--
ALTER TABLE `class_enrollments`
  ADD CONSTRAINT `class_enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `signup` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_enrollments_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `gym_classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `signup` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `weight_logs`
--
ALTER TABLE `weight_logs`
  ADD CONSTRAINT `weight_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `signup` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
