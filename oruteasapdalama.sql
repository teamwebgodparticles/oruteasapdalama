-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 27, 2026 at 12:39 AM
-- Server version: 10.6.24-MariaDB-cll-lve
-- PHP Version: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `oruteasapdalama`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_permissions`
--

CREATE TABLE `admin_permissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `page_key` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_permissions`
--

INSERT INTO `admin_permissions` (`id`, `user_id`, `page_key`) VALUES
(0, 2, 'dashboard'),
(0, 2, 'bookings'),
(0, 2, 'attendance/list'),
(0, 2, 'direct-booking'),
(0, 2, 'report'),
(0, 3, 'bookings');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `user_id` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'Admin',
  `phone_number` varchar(20) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `user_id`, `email`, `password`, `name`, `role`, `phone_number`, `profile_pic`, `status`, `created_at`, `updated_at`) VALUES
(1, 'OTS-TM-001', 'oruteasapdalama@gmail.com', '$2y$10$s6Ighzunc2g5fdo5Nefef.gi60yz7sbKFW0RUvzinYICh5S4Ivzpa', 'Mano Bharathi', 'Super Admin', '+91 99622 10810', 'assets/admin/images/b9d1e1fc17142f5d6129e380719ecd33.jpg', 'active', '2025-07-23 15:13:23', '2026-04-18 21:07:43'),
(2, 'OTS-TM-002', 'wikkizofficial@gmail.com', '$2y$10$tQZxYe4aF3eXQIVQ45O.UOA/CiBkNLrEWb7TD4KSMhmzUfUxXRoT2', 'Vigneshwaran', 'Manager', '8939093259', 'assets/admin/images/b9d1e1fc17142f5d6129e380719ecd33.jpg', 'active', '2025-07-23 15:13:23', '2026-04-18 21:01:48'),
(3, 'OTS-TM-003', 'vignesh@godparticles.in', '$2y$10$gkzdoHYzeM7WLstiMuJPd.uYgYjVRMD6woI14ltk5WjN9o08pvZVG', 'Vigneshwaran', 'Manager', '+91 99621 40810', NULL, 'active', '2026-03-24 17:01:35', '2026-05-16 04:18:48');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `is_present` tinyint(1) DEFAULT 0,
  `marked_at` datetime DEFAULT NULL,
  `marked_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `booking_id`, `participant_id`, `is_present`, `marked_at`, `marked_by`) VALUES
(1, 105, 158, 1, '2025-12-03 12:37:04', 1),
(2, 105, 159, 1, '2025-12-03 12:37:06', 1),
(3, 105, 160, 1, '2025-12-03 12:37:08', 1),
(4, 102, 146, 1, '2025-12-13 10:30:54', 1),
(5, 103, 147, 1, '2025-12-13 10:31:35', 1),
(6, 103, 148, 1, '2025-12-13 10:31:55', 1),
(7, 103, 149, 1, '2025-12-13 10:31:56', 1),
(8, 103, 150, 1, '2025-12-13 10:31:58', 1),
(9, 103, 151, 1, '2025-12-13 10:32:00', 1),
(10, 103, 152, 1, '2025-12-13 10:32:01', 1),
(11, 103, 153, 1, '2025-12-13 10:32:02', 1),
(12, 103, 154, 1, '2025-12-13 10:32:04', 1),
(13, 103, 155, 1, '2025-12-13 10:32:05', 1),
(14, 103, 156, 1, '2025-12-13 10:32:06', 1),
(15, 114, 171, 1, '2025-12-13 10:32:34', 1),
(16, 100, 144, 1, '2025-12-13 10:41:29', 1),
(17, 116, 174, 1, '2025-12-13 10:51:10', 1),
(18, 116, 175, 1, '2025-12-13 10:51:11', 1),
(19, 101, 145, 1, '2025-12-13 10:51:54', 1),
(20, 117, 176, 1, '2025-12-13 10:54:14', 1),
(21, 119, 178, 1, '2025-12-13 11:00:04', 1),
(22, 112, 169, 1, '2025-12-13 11:05:02', 1),
(23, 115, 172, 1, '2025-12-13 11:06:34', 1),
(24, 115, 173, 1, '2025-12-13 11:06:35', 1),
(25, 121, 180, 1, '2025-12-13 11:07:31', 1),
(26, 104, 157, 1, '2025-12-13 11:10:11', 1),
(27, 110, 167, 1, '2025-12-13 11:11:31', 1),
(28, 120, 179, 1, '2025-12-13 11:13:01', 1),
(29, 113, 170, 1, '2025-12-13 11:17:42', 1),
(30, 150, 211, 1, '2025-12-27 12:04:51', 1),
(31, 149, 210, 1, '2025-12-27 12:05:38', 1),
(32, 134, 193, 1, '2025-12-27 12:07:55', 1),
(33, 129, 188, 1, '2025-12-27 12:11:54', 1),
(34, 128, 187, 1, '2025-12-27 12:12:33', 1),
(35, 125, 184, 1, '2025-12-27 12:13:00', 1),
(36, 135, 194, 1, '2025-12-27 12:13:42', 1),
(37, 136, 195, 1, '2025-12-27 12:14:10', 1),
(38, 141, 200, 1, '2025-12-27 12:16:34', 1),
(39, 132, 191, 1, '2025-12-27 12:17:29', 1),
(40, 142, 201, 1, '2025-12-27 12:24:55', 1),
(41, 124, 183, 1, '2025-12-27 12:27:13', 1),
(42, 122, 181, 1, '2025-12-27 12:27:22', 1),
(43, 123, 182, 1, '2025-12-27 12:28:21', 1),
(44, 148, 208, 1, '2025-12-27 12:28:33', 1),
(45, 148, 209, 1, '2025-12-27 12:28:34', 1),
(46, 147, 207, 1, '2025-12-27 12:30:00', 1),
(47, 126, 185, 1, '2025-12-27 12:32:15', 1),
(48, 127, 186, 1, '2025-12-27 12:33:00', 1),
(49, 140, 199, 1, '2025-12-27 12:39:52', 1),
(50, 146, 206, 1, '2025-12-27 12:41:00', 1),
(51, 145, 205, 1, '2025-12-27 12:42:59', 1),
(52, 133, 192, 1, '2025-12-27 12:45:14', 1),
(53, 153, 214, 1, '2025-12-27 12:49:38', 1),
(54, 144, 204, 1, '2025-12-27 12:54:08', 1),
(55, 138, 197, 1, '2025-12-27 13:10:22', 1),
(56, 143, 202, 1, '2025-12-27 13:19:25', 1),
(57, 154, 215, 1, '2026-01-10 10:16:01', 1),
(58, 163, 226, 1, '2026-01-10 10:34:29', 1),
(59, 167, 231, 1, '2026-01-10 10:35:11', 1),
(60, 182, 249, 1, '2026-01-10 10:42:10', 1),
(61, 169, 233, 1, '2026-01-10 10:42:19', 1),
(62, 180, 247, 1, '2026-01-10 10:49:12', 1),
(63, 157, 219, 1, '2026-01-10 10:50:35', 1),
(64, 156, 217, 1, '2026-01-10 10:51:12', 1),
(65, 156, 218, 1, '2026-01-10 10:51:13', 1),
(66, 173, 240, 1, '2026-01-10 10:53:57', 1),
(67, 181, 248, 1, '2026-01-10 10:55:50', 1),
(68, 170, 234, 1, '2026-01-10 11:03:53', 1),
(69, 175, 242, 1, '2026-01-10 11:04:31', 1),
(70, 155, 216, 1, '2026-01-10 11:05:10', 1),
(71, 172, 236, 1, '2026-01-10 11:05:40', 1),
(72, 172, 237, 1, '2026-01-10 11:06:15', 1),
(73, 172, 238, 1, '2026-01-10 11:06:16', 1),
(74, 172, 239, 1, '2026-01-10 11:06:17', 1),
(75, 177, 244, 1, '2026-01-10 11:07:08', 1),
(76, 176, 243, 1, '2026-01-10 11:07:19', 1),
(77, 160, 222, 1, '2026-01-10 11:22:22', 1),
(78, 165, 228, 1, '2026-01-10 11:33:00', 1),
(79, 161, 223, 1, '2026-01-10 11:33:19', 1);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `slot_id` int(11) DEFAULT NULL,
  `num_tickets` int(11) NOT NULL,
  `original_price` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_price` decimal(10,2) NOT NULL,
  `applied_coupon_code` varchar(100) DEFAULT NULL,
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `razorpay_payment_id` varchar(100) DEFAULT NULL,
  `payment_status` enum('pending','completed','failed') DEFAULT 'pending',
  `payment_type` varchar(30) DEFAULT NULL,
  `qr_code_filename` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `booking_type` varchar(20) NOT NULL,
  `booking_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `event_id`, `slot_id`, `num_tickets`, `original_price`, `discount_amount`, `final_price`, `applied_coupon_code`, `razorpay_order_id`, `razorpay_payment_id`, `payment_status`, `payment_type`, `qr_code_filename`, `user_id`, `booking_type`, `booking_date`) VALUES
(1, 13, 1, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_RDr4JnjvGTY8zC', 'pay_RDr4OlRLjRrBab', 'completed', NULL, 'booking_qr_1.png', 1, '', '2025-09-05 14:01:00'),
(2, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RDr5P70Jh6SiXi', 'pay_RDr5fH6IAgfeN0', 'completed', NULL, 'booking_qr_2.png', 2, '', '2025-09-05 14:02:00'),
(3, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RDrMvHsBpR9lBH', 'pay_RDrNgb2Lara3xX', 'completed', NULL, 'booking_qr_3.png', 3, '', '2025-09-05 14:19:00'),
(4, 13, 1, 1, 0.00, 0.00, 499.00, NULL, 'order_RDrgdND90Y6VDP', 'pay_RDrgj4KFUaSMLE', 'completed', NULL, 'booking_qr_4.png', 4, '', '2025-09-05 14:37:00'),
(5, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RDsuxlxY37BOHi', 'pay_RDsvFET1EXEBya', 'completed', NULL, 'booking_qr_5.png', 5, '', '2025-09-05 15:49:00'),
(6, 13, 1, 3, 0.00, 299.40, 1197.60, 'LOVE20', 'order_RDvGrOx0c2N3eF', 'pay_RDvGz047CwAjxS', 'completed', NULL, 'booking_qr_6.png', 6, '', '2025-09-05 18:07:00'),
(7, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RDvLZCvKbrBUzN', 'pay_RDvLhLiagt5Pth', 'completed', NULL, 'booking_qr_7.png', 9, '', '2025-09-05 18:12:00'),
(8, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RDwNLsyz1XL0Fs', 'pay_RDwNRVQHmczlcb', 'completed', NULL, 'booking_qr_8.png', 10, '', '2025-09-05 19:12:00'),
(9, 13, 1, 1, 0.00, 0.00, 499.00, NULL, 'order_RDxqh0RB2RXzQy', 'pay_RDxqneLbrVrCnc', 'completed', NULL, 'booking_qr_9.png', 11, '', '2025-09-05 20:39:00'),
(10, 13, 1, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_RDzONhRLkPLYom', 'pay_RDzOVsDOpxWr17', 'completed', NULL, 'booking_qr_10.png', 12, '', '2025-09-05 22:10:00'),
(11, 13, 1, 3, 0.00, 299.40, 1197.60, 'LOVE20', 'order_RE1aQLGucHbbjr', 'pay_RE1awnLoN73VHC', 'completed', NULL, 'booking_qr_11.png', 13, '', '2025-09-06 00:19:00'),
(12, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RE21MmuBjHdA3V', 'pay_RE22H7SeaAKMpq', 'completed', NULL, 'booking_qr_12.png', 16, '', '2025-09-06 00:45:00'),
(13, 13, 1, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_RE2UhnwwE1Oqh8', 'pay_RE2UsFEg4DeHPP', 'completed', NULL, 'booking_qr_13.png', 17, '', '2025-09-06 01:12:00'),
(14, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFVJ5o0DxGkt8n', 'pay_RFVKPUXMY8RaaR', 'completed', NULL, 'booking_qr_14.png', 18, '', '2025-09-09 18:02:00'),
(15, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFVSFSKsKvwLKi', 'pay_RFVSfqlFltWqIM', 'completed', NULL, 'booking_qr_15.png', 19, '', '2025-09-09 18:11:00'),
(16, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFVTufP05NHYjG', 'pay_RFVU3utokMUNHQ', 'completed', NULL, 'booking_qr_16.png', 20, '', '2025-09-09 18:12:00'),
(17, 13, 2, 1, 0.00, 0.00, 499.00, NULL, 'order_RFVyHu2AEx07xA', 'pay_RFVyNP6wt8yvdq', 'completed', NULL, 'booking_qr_17.png', 21, '', '2025-09-09 18:40:00'),
(18, 13, 2, 1, 0.00, 0.00, 499.00, NULL, 'order_RFWBRV5n7UFvGv', 'pay_RFWBykFEZ7USU0', 'completed', NULL, 'booking_qr_18.png', 22, '', '2025-09-09 18:53:00'),
(19, 13, 2, 1, 0.00, 0.00, 499.00, NULL, 'order_RFWNOdS5pcRxpF', 'pay_RFWNRU0NI7yMjr', 'completed', NULL, 'booking_qr_19.png', 23, '', '2025-09-09 19:04:00'),
(20, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFWgXk2cduKazr', 'pay_RFWgbsdqZgyGSs', 'completed', NULL, 'booking_qr_20.png', 24, '', '2025-09-09 19:22:00'),
(21, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFYMyPnPajp1bQ', 'pay_RFYNBmmUGVVIr6', 'completed', NULL, 'booking_qr_21.png', 25, '', '2025-09-09 21:01:00'),
(22, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFYQgmiAOmrXUH', 'pay_RFYQjSxjf38oXR', 'completed', NULL, 'booking_qr_22.png', 26, '', '2025-09-09 21:05:00'),
(23, 13, 2, 1, 0.00, 0.00, 499.00, NULL, 'order_RFZ6exxhsmN3Fq', 'pay_RFZ6jg9SCWJVO3', 'completed', NULL, 'booking_qr_23.png', 27, '', '2025-09-09 21:44:00'),
(24, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFbwlnZTR6LodD', 'pay_RFcJsQeMyaY1xI', 'completed', NULL, 'booking_qr_24.png', 28, '', '2025-09-10 00:53:00'),
(25, 13, 2, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_RFoxGji5lgorR4', 'pay_RFoxNfUXGeob5J', 'completed', NULL, 'booking_qr_25.png', 29, '', '2025-09-10 13:15:00'),
(26, 13, 1, 1, 0.00, 0.00, 499.00, NULL, 'order_RFunbTytJLYnfy', 'pay_RFuo3JTdZl0Te0', 'completed', NULL, 'booking_qr_26.png', 30, '', '2025-09-10 18:58:00'),
(27, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RFvFwsZ6i8fDFn', 'pay_RFvGGetn2FvWdP', 'completed', NULL, 'booking_qr_27.png', 31, '', '2025-09-10 19:24:00'),
(28, 13, 2, 1, 0.00, 0.00, 499.00, NULL, 'order_RFxQBsNFoYjTtP', 'pay_RFxQXDHwDSQ4se', 'completed', NULL, 'booking_qr_28.png', 32, '', '2025-09-10 21:32:00'),
(29, 13, 1, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RG2u6Nu4zIRGMB', 'pay_RG2uJgMnmZB8Cw', 'completed', NULL, 'booking_qr_29.png', 33, '', '2025-09-11 02:54:00'),
(30, 13, 2, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RGO3M5YjKe7cOl', 'pay_RGO3pHhKs5DQ95', 'completed', NULL, 'booking_qr_30.png', 34, '', '2025-09-11 23:35:00'),
(31, 13, 2, 1, 0.00, 0.00, 499.00, NULL, 'order_RGiP4wrtfuhU6D', 'pay_RGiPAz6Jan5Scs', 'completed', NULL, 'booking_qr_31.png', 35, '', '2025-09-12 19:29:00'),
(32, 13, 2, 2, 0.00, 0.00, 998.00, NULL, 'order_RGkFM5lKpKpG9m', 'pay_RGkFa3vwVNK6ZS', 'completed', NULL, 'booking_qr_32.png', 36, '', '2025-09-12 21:18:00'),
(33, 14, 3, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_ROGbhm38I0JrsC', 'pay_ROGbw85ntM6pXU', 'completed', NULL, 'booking_qr_33.png', 9, '', '2025-10-01 21:30:00'),
(34, 14, 3, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_ROGeeL9gVsF8cy', 'pay_ROGel9fQzCmLNF', 'completed', NULL, 'booking_qr_34.png', 22, '', '2025-10-01 21:33:00'),
(35, 14, 3, 5, 0.00, 499.00, 1996.00, 'DIWALI20', 'order_ROTTEbmsFxM8V3', 'pay_ROTTc6mw5EGPDV', 'completed', NULL, 'booking_qr_35.png', 19, '', '2025-10-02 10:05:00'),
(36, 14, 3, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_ROUzMbY6T8hQ4R', 'pay_ROUzV5FfMOXpTx', 'completed', NULL, 'booking_qr_36.png', 5, '', '2025-10-02 11:34:00'),
(37, 14, 3, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_ROVRohFS5Tkun8', 'pay_ROVS5PNQBtiA0s', 'completed', NULL, 'booking_qr_37.png', 7, '', '2025-10-02 12:01:00'),
(38, 14, 3, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_ROYnqsVQWItBUS', 'pay_ROYnwkIWYuCd3D', 'completed', NULL, 'booking_qr_38.png', 39, '', '2025-10-02 15:19:00'),
(39, 14, 3, 2, 0.00, 0.00, 998.00, NULL, 'order_RObPergWvA5IMD', 'pay_RObPrx3ggQFWLw', 'completed', NULL, 'booking_qr_39.png', 40, '', '2025-10-02 17:51:00'),
(40, 14, 3, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_ROdX4RNRTbbl67', 'pay_ROdXNCjvhhwLju', 'completed', NULL, 'booking_qr_40.png', 42, '', '2025-10-02 19:56:00'),
(42, 14, 3, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_ROuXpF5hNNlSnP', 'pay_ROubFEiYbldMS8', 'completed', NULL, 'booking_qr_42.png', 43, '', '2025-10-03 12:37:00'),
(50, 14, 3, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RP2GUdJ3VFHx6h', 'pay_RP2GfTAA3WoSHd', 'completed', NULL, 'booking_qr_50.png', 12, '', '2025-10-03 20:07:00'),
(51, 14, 4, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RP6oC8DTyM2KfD', 'pay_RP6oIH2cYHlQ2Y', 'completed', NULL, 'booking_qr_51.png', 5, '', '2025-10-04 00:33:00'),
(52, 14, 4, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RPZtDMKtbMEB5Q', 'pay_RPZtR7CdpTUa4I', 'completed', NULL, 'booking_qr_52.png', 44, '', '2025-10-05 05:02:00'),
(53, 14, 4, 1, 0.00, 0.00, 499.00, NULL, 'order_RPkxs6t2PZgV41', 'pay_RPkykFYAASr8Qs', 'completed', NULL, 'booking_qr_53.png', 13, '', '2025-10-05 15:52:00'),
(54, 14, 4, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RQBgPNSrzRMgQE', 'pay_RQBgWXxtSYzNb8', 'completed', NULL, 'booking_qr_54.png', 45, '', '2025-10-06 17:59:00'),
(55, 14, 4, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_RQDu7WNAbvCQY9', 'pay_RQDuEjNGqvUmPE', 'completed', NULL, 'booking_qr_55.png', 1, '', '2025-10-06 20:09:00'),
(56, 14, 4, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RQETSJ2Nbgw5CT', 'pay_RQEXk1SH8DBCYP', 'completed', NULL, 'booking_qr_56.png', 46, '', '2025-10-06 20:46:00'),
(57, 14, 4, 1, 0.00, 0.00, 499.00, NULL, 'order_RQH6ceZ8gawpff', 'pay_RQH6nz6XUHmY1L', 'completed', NULL, 'booking_qr_57.png', 47, '', '2025-10-06 23:17:00'),
(58, 14, 3, 1, 0.00, 0.00, 499.00, NULL, 'order_RQHbde7ykARjpU', 'pay_RQHbm4U5h7R1N8', 'completed', NULL, 'booking_qr_58.png', 12, '', '2025-10-06 23:46:00'),
(59, 14, 4, 1, 0.00, 0.00, 499.00, NULL, 'order_RQUlkapQ9fcTkC', 'pay_RQUm98sGX30nue', 'completed', NULL, 'booking_qr_59.png', 48, '', '2025-10-07 12:39:00'),
(60, 14, 3, 1, 0.00, 0.00, 499.00, NULL, 'order_RQWypAmmCp2WUC', 'pay_RQWyuvmD1iIsrY', 'completed', NULL, 'booking_qr_60.png', 49, '', '2025-10-07 14:49:00'),
(61, 14, 3, 1, 0.00, 0.00, 499.00, NULL, 'order_RQXQ4sQqLvkDbZ', 'pay_RQXQBlp8gbgGz2', 'completed', NULL, 'booking_qr_61.png', 50, '', '2025-10-07 15:14:00'),
(62, 15, 5, 1, 0.00, 0.00, 499.00, NULL, 'order_Ra77GLt7VmhnZO', 'pay_Ra780avwLnUXGg', 'completed', NULL, 'booking_qr_62.png', 18, '', '2025-10-31 20:01:00'),
(63, 15, 5, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RaTb9Z5OgrHwuv', 'pay_RaTbJ9G1JDbg1O', 'completed', NULL, 'booking_qr_63.png', 5, '', '2025-11-01 18:00:00'),
(64, 15, 5, 7, 0.00, 349.30, 3143.70, 'COMEBACK20', 'order_RaTlAUSu7rr0tv', 'pay_RaTlvGTNPSYna2', 'completed', NULL, 'booking_qr_64.png', 19, '', '2025-11-01 18:10:00'),
(65, 15, 5, 4, 0.00, 199.60, 1796.40, 'COMEBACK20', 'order_RaUHfY9JacY2lx', 'pay_RaUHltOfIOZ2BT', 'completed', NULL, 'booking_qr_65.png', 20, '', '2025-11-01 18:40:00'),
(66, 15, 5, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RaUNsqKbYwqvq3', 'pay_RaUSIRnNVZWFUX', 'completed', NULL, 'booking_qr_66.png', 52, '', '2025-11-01 18:51:00'),
(67, 15, 5, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RaY0o8BzDHkHTs', 'pay_RaY0u2sDLnpq4S', 'completed', NULL, 'booking_qr_67.png', 44, '', '2025-11-01 22:19:00'),
(68, 15, 5, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_RamGIwRtQSGYCl', 'pay_RamH1U5tvgmUzY', 'completed', NULL, 'booking_qr_68.png', 53, '', '2025-11-02 12:16:00'),
(69, 15, 5, 1, 0.00, 0.00, 499.00, NULL, 'order_RamI36r3TkOf2k', 'pay_RamIAgXqgeF1jC', 'completed', NULL, 'booking_qr_69.png', 54, '', '2025-11-02 12:17:00'),
(70, 15, 5, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_Rau1AMG9nBCUDq', 'pay_Rau1HVAIsxmlPT', 'completed', NULL, 'booking_qr_70.png', 55, '', '2025-11-02 19:51:00'),
(71, 15, 5, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RaxGhvyftVh7xi', 'pay_RaxHnkOiOUAwKA', 'completed', NULL, 'booking_qr_71.png', 43, '', '2025-11-02 23:03:00'),
(72, 15, 5, 1, 0.00, 0.00, 499.00, NULL, 'order_RbEtrYoEAcYqxv', 'pay_RbEtzFnawWYQNA', 'completed', NULL, 'booking_qr_72.png', 56, '', '2025-11-03 16:16:00'),
(73, 15, 5, 2, 0.00, 0.00, 998.00, NULL, 'order_RbgNRPjhmCKA9D', 'pay_RbgNbaDEsZp5tU', 'completed', NULL, 'booking_qr_73.png', 3, '', '2025-11-04 19:09:00'),
(74, 15, 5, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_RbuzIzqeGuXlrh', 'pay_RbuzSmc03Tfx3Z', 'completed', NULL, 'booking_qr_74.png', 58, '', '2025-11-05 09:27:00'),
(75, 15, 5, 4, 0.00, 399.20, 1596.80, 'COMEBACK20', 'order_Rc0cNhvIHYDIuD', 'pay_Rc0kE7GoXGLd3d', 'completed', NULL, 'booking_qr_75.png', 13, '', '2025-11-05 15:04:00'),
(76, 15, 5, 1, 0.00, 0.00, 499.00, NULL, 'order_Rc4wKVwmIuSRII', 'pay_Rc4wR5IcubM66C', 'completed', NULL, 'booking_qr_76.png', 62, '', '2025-11-05 19:11:00'),
(77, 15, 5, 2, 0.00, 0.00, 998.00, NULL, 'order_Rc68Awh9C3Pe4G', 'pay_Rc68ITR3BDv00A', 'completed', NULL, 'booking_qr_77.png', 49, '', '2025-11-05 20:21:00'),
(78, 15, 5, 1, 0.00, 50.00, 449.00, 'EARLYBIRD', 'order_Rc6oqokaT1K0DJ', 'pay_Rc6oxsXAjybFhc', 'completed', NULL, 'booking_qr_78.png', 64, '', '2025-11-05 21:02:00'),
(79, 15, 5, 2, 0.00, 100.00, 898.00, 'EARLYBIRD', 'order_Rc7DGQFKMxJm04', 'pay_Rc7DKBNXgxO9AO', 'completed', NULL, 'booking_qr_79.png', 65, '', '2025-11-05 21:24:00'),
(80, 15, 5, 1, 0.00, 0.00, 499.00, NULL, 'order_Rc84NQ1KG2jHEn', 'pay_Rc84cxDc0q3Z5z', 'completed', NULL, 'booking_qr_80.png', 67, '', '2025-11-05 22:15:00'),
(81, 15, 5, 1, 0.00, 0.00, 499.00, NULL, 'order_Rc8GPtYsmQQYmV', 'pay_Rc8GSwO3FUhp5k', 'completed', NULL, 'booking_qr_81.png', 50, '', '2025-11-05 22:26:00'),
(82, 16, 6, 3, 0.00, 449.10, 1047.90, 'ONESONG30', 'order_Rdz55pmMraxNDz', 'pay_Rdz67jXbBIBLZD', 'completed', NULL, 'booking_qr_82.png', 19, '', '2025-11-10 14:46:00'),
(83, 16, 6, 2, 0.00, 199.60, 798.40, 'DOUBLES', 'order_Re2HzDE4EFUK07', 'pay_Re2I6VigxvmLJS', 'completed', NULL, 'booking_qr_83.png', 1, '', '2025-11-10 17:54:00'),
(84, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_Re2JC6q1Z8kNaR', 'pay_Re2JGNoQb9EgqH', 'completed', NULL, 'booking_qr_84.png', 5, '', '2025-11-10 17:54:00'),
(85, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_Re2QyRB9RL0rdX', 'pay_Re2R3dV4ryhPwT', 'completed', NULL, 'booking_qr_85.png', 1, '', '2025-11-10 18:02:00'),
(86, 16, 6, 6, 0.00, 898.20, 2095.80, 'ONESONG30', 'order_Re2SrOBaHK88sr', 'pay_Re2SwyWLfFPZBX', 'completed', NULL, 'booking_qr_86.png', 45, '', '2025-11-10 18:04:00'),
(87, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_Re3jSEkRdeQbwk', 'pay_Re3jXDStIARY5X', 'completed', NULL, 'booking_qr_87.png', 69, '', '2025-11-10 19:18:00'),
(88, 16, 6, 3, 0.00, 0.00, 1497.00, NULL, 'order_Re4LlYbEhG1zBd', 'pay_Re4NRYqEzKOH6K', 'completed', NULL, 'booking_qr_88.png', 70, '', '2025-11-10 19:56:00'),
(89, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_Re6PLuTzSXySDq', 'pay_Re6PdSiOhIqanD', 'completed', NULL, 'booking_qr_89.png', 71, '', '2025-11-10 21:55:00'),
(90, 16, 6, 1, 0.00, 0.00, 499.00, NULL, 'order_Re93wAjSZEKuqi', 'pay_Re942pW2NKLFoW', 'completed', NULL, 'booking_qr_90.png', 72, '', '2025-11-11 00:31:00'),
(91, 16, 6, 2, 0.00, 199.60, 798.40, 'DOUBLES', 'order_ReR7cXy7WfK30c', 'pay_ReR8FF0JRwCPKQ', 'completed', NULL, 'booking_qr_91.png', 13, '', '2025-11-11 18:11:00'),
(92, 16, 6, 8, 0.00, 1197.60, 2794.40, 'ONESONG30', 'order_ReSaYVwNqtqb0o', 'pay_ReSp8l5pnBum7v', 'completed', NULL, 'booking_qr_92.png', 12, '', '2025-11-11 19:51:00'),
(93, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_ReW0YGAHHkjCUt', 'pay_ReW0qgxGCA8aFl', 'completed', NULL, 'booking_qr_93.png', 75, '', '2025-11-11 22:58:00'),
(94, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_ReWvkDWPTJxzJG', 'pay_ReWvnvNpnjDbGC', 'completed', NULL, 'booking_qr_94.png', 76, '', '2025-11-11 23:52:00'),
(95, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_ReXymQScnthDhQ', 'pay_ReXytvsL7YCskt', 'completed', NULL, 'booking_qr_95.png', 77, '', '2025-12-11 00:53:00'),
(96, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_ReflbYzZLrhzzd', 'pay_ReflokdMRk8Czo', 'completed', NULL, 'booking_qr_96.png', 78, '', '2025-12-11 08:31:00'),
(97, 16, 6, 1, 0.00, 74.85, 424.15, 'EARLYBIRD', 'order_Rek3nlJuU1EC7q', 'pay_Rek3vbxTLbVazo', 'completed', NULL, 'booking_qr_97.png', 79, '', '2025-12-11 12:42:00'),
(98, 16, 6, 3, 0.00, 449.10, 1047.90, 'ONESONG30', 'order_RenUv9XO6zXrEF', 'pay_RenWFEHvtK4DwR', 'completed', NULL, 'booking_qr_98.png', 59, '', '2025-12-11 16:06:00'),
(99, 16, 6, 1, 0.00, 0.00, 499.00, NULL, 'order_RepNnJcZqxH7fN', 'pay_RepNuAooDB2Q8c', 'completed', NULL, 'booking_qr_99.png', 81, '', '2025-12-11 17:55:00'),
(100, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlQagB50zVli9q', 'pay_RlQcI7JOQMQOgm', 'completed', NULL, 'booking_qr_100.png', 43, '', '2025-11-29 04:45:51'),
(101, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlQfoHalJn8u9s', 'pay_RlQg3HBvbOutB5', 'completed', NULL, 'booking_qr_101.png', 5, '', '2025-11-29 04:48:13'),
(102, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlRI5NhWc6hUaK', 'pay_RlRIe5GNhQ1CVo', 'completed', NULL, 'booking_qr_102.png', 19, '', '2025-11-29 05:25:02'),
(103, 17, 7, 10, 4990.00, 998.00, 3992.00, 'TRAVEL20', 'order_RlROydCd0V9Pzb', 'pay_RlRPHNfyydbsfq', 'completed', NULL, 'booking_qr_103.png', 4, '', '2025-11-29 05:31:40'),
(104, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlRtn2LP4fjvpJ', 'pay_RlRtuWBLpPI6bi', 'completed', NULL, 'booking_qr_104.png', 82, '', '2025-11-29 06:00:27'),
(105, 17, 7, 3, 1497.00, 299.40, 1197.60, 'TRAVEL20', 'order_RlSbfe5o10ZCR1', 'pay_RlScrZ8scm82Ie', 'completed', NULL, 'booking_qr_105.png', 83, '', '2025-11-29 06:42:27'),
(106, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlTGpAjsVxeg9e', 'pay_RlTGz0VzSp8soD', 'completed', NULL, 'booking_qr_106.png', 67, '', '2025-11-29 07:21:09'),
(107, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlTMGMKDOqpaZZ', 'pay_RlTMKJYjf4CY1O', 'completed', NULL, 'booking_qr_107.png', 84, '', '2025-11-29 07:25:42'),
(108, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlU8Lm61kiUn7S', 'pay_RlU8VpW8ToZB84', 'completed', NULL, 'booking_qr_108.png', 85, '', '2025-11-29 08:11:19'),
(109, 17, 7, 3, 1497.00, 299.40, 1197.60, 'TRAVEL20', 'order_RlVYxrVXKllvEl', 'pay_RlVZA4kXoxK52Y', 'completed', NULL, 'booking_qr_109.png', 7, '', '2025-11-29 09:35:32'),
(110, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlnfjKwZe1HClM', 'pay_Rlng7ThIm2u1eb', 'completed', NULL, 'booking_qr_110.png', 44, '', '2025-11-30 03:18:26'),
(111, 17, 7, 1, 499.00, 0.00, 499.00, '', 'order_RlpKuyta3xpNrD', 'pay_RlpLBe2efNOZ1Q', 'completed', NULL, 'booking_qr_111.png', 86, '', '2025-11-30 04:55:48'),
(112, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RlpoNTtdQetrF4', 'pay_RlpolZ7QZ1lQG1', 'completed', NULL, 'booking_qr_112.png', 87, '', '2025-11-30 05:24:16'),
(113, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_Rlr3JH8B6b6HZB', 'pay_Rlr3UmAshqtnvl', 'completed', NULL, 'booking_qr_113.png', 69, '', '2025-11-30 06:36:31'),
(114, 17, 7, 1, 499.00, 0.00, 499.00, '', 'order_Rlsann2er7d8oU', 'pay_RlsbOYq4l5TnGK', 'completed', NULL, 'booking_qr_114.png', 88, '', '2025-11-30 08:07:38'),
(115, 17, 7, 2, 998.00, 0.00, 998.00, '', 'order_RlszPpcpw7Pjsd', 'pay_Rlsza7SeULYbIT', 'completed', NULL, 'booking_qr_115.png', 49, '', '2025-11-30 08:30:11'),
(116, 17, 7, 2, 998.00, 0.00, 998.00, '', 'order_Rlu6G8FMJiuVsk', 'pay_Rlu7XJAjZ8kodk', 'completed', NULL, 'booking_qr_116.png', 89, '', '2025-11-30 09:36:30'),
(117, 17, 7, 1, 499.00, 0.00, 499.00, '', 'order_RluF7ZgJKF8Uiy', 'pay_RluFQ0p6B4EQfk', 'completed', NULL, 'booking_qr_117.png', 90, '', '2025-11-30 09:44:05'),
(118, 17, 7, 1, 499.00, 0.00, 499.00, '', 'order_RluY2wb1zGP2Ax', 'pay_RluYMw2IK2DJkj', 'completed', NULL, 'booking_qr_118.png', 91, '', '2025-11-30 10:01:50'),
(119, 17, 7, 1, 499.00, 0.00, 499.00, '', 'order_RlvALY534KUOkj', 'pay_RlvAXjuH80GZIL', 'completed', NULL, 'booking_qr_119.png', 66, '', '2025-11-30 10:37:55'),
(120, 17, 7, 1, 499.00, 0.00, 499.00, '', 'order_Rlykj0AdJb8GNb', 'pay_RlykxnHXaLqEnb', 'completed', NULL, 'booking_qr_120.png', 92, '', '2025-11-30 14:08:27'),
(121, 17, 7, 1, 499.00, 0.00, 499.00, '', 'order_RqzC31diZKGKYL', 'pay_RqzCNbE5xxwTgF', 'completed', NULL, 'booking_qr_121.png', 94, '', '2025-12-13 05:49:37'),
(122, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_122.png', 25, '', '2025-12-15 13:56:21'),
(123, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_123.png', 26, '', '2025-12-15 13:59:03'),
(124, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_124.png', 43, '', '2025-12-15 14:00:29'),
(125, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_125.png', 5, '', '2025-12-15 14:01:33'),
(126, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_126.png', 96, '', '2025-12-15 14:02:48'),
(127, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_127.png', 12, '', '2025-12-15 14:03:57'),
(128, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_128.png', 63, '', '2025-12-15 14:05:10'),
(129, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_129.png', 49, '', '2025-12-15 14:06:53'),
(130, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_130.png', 97, '', '2025-12-15 14:07:54'),
(131, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_131.png', 98, '', '2025-12-15 14:08:54'),
(132, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_132.png', 45, '', '2025-12-15 14:09:57'),
(133, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_133.png', 77, '', '2025-12-15 14:10:44'),
(134, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_134.png', 99, '', '2025-12-15 14:12:09'),
(135, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_135.png', 13, '', '2025-12-20 09:25:15'),
(136, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_136.png', 73, '', '2025-12-20 09:26:04'),
(137, 18, 8, 1, 999.00, 200.00, 799.00, 'SPOT799', NULL, NULL, 'completed', 'upi', 'booking_qr_137.png', 8, '', '2025-12-20 09:26:44'),
(138, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RtsOLHEam8brIO', 'pay_RtsOPFxCCLWzA1', 'completed', NULL, 'booking_qr_138.png', 100, '', '2025-12-20 13:06:53'),
(139, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RtsLqontR2zsve', 'pay_RtsSD3hVHxXVOB', 'completed', NULL, 'booking_qr_139.png', 101, '', '2025-12-20 13:10:27'),
(140, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RuAEjC2vW6YvHL', 'pay_RuAFEMhD60Ghgt', 'completed', NULL, 'booking_qr_140.png', 16, '', '2025-12-21 06:35:11'),
(141, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RuAY03ZoYH0sK2', 'pay_RuAY7V27vWVsKx', 'completed', NULL, 'booking_qr_141.png', 102, '', '2025-12-21 06:52:54'),
(142, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RuGjNYWoHcEHwn', 'pay_RuGjxPkvXuN6pw', 'completed', NULL, 'booking_qr_142.png', 103, '', '2025-12-21 12:56:48'),
(143, 18, 8, 2, 1998.00, 598.00, 1400.00, 'COUPLE', 'order_RuK25MGkHGD73Q', 'pay_RuK2EYUmzKCRDz', 'completed', NULL, 'booking_qr_143.png', 1, '', '2025-12-21 16:09:32'),
(144, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RuKgZxnuv8KrSj', 'pay_RuKhUIDrHGDAC5', 'completed', NULL, 'booking_qr_144.png', 46, '', '2025-12-21 16:50:46'),
(145, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RuW2ioqicnwvWZ', 'pay_RuW2wkDtl9uX4o', 'completed', NULL, 'booking_qr_145.png', 69, '', '2025-12-22 03:54:25'),
(146, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RvINQt4CyhxTc7', 'pay_RvIacCK6hK1J3O', 'completed', NULL, 'booking_qr_146.png', 104, '', '2025-12-24 03:23:50'),
(147, 18, 8, 1, 999.00, 199.80, 799.20, 'GROUP20', NULL, NULL, 'completed', 'upi', 'booking_qr_147.png', 4, '', '2025-12-24 09:00:44'),
(148, 18, 8, 2, 1998.00, 598.00, 1400.00, 'COUPLE', 'order_RvOLYERFCtFIQg', 'pay_RvOLlfCjMxSstg', 'completed', NULL, 'booking_qr_148.png', 3, '', '2025-12-24 09:01:48'),
(149, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RvUPK2snCRclXl', 'pay_RvUPkg0pe37Z81', 'completed', NULL, 'booking_qr_149.png', 105, '', '2025-12-24 14:57:39'),
(150, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', 'order_RvVFjzGVRn2FTt', 'pay_RvVFquz5AF2cER', 'completed', NULL, 'booking_qr_150.png', 19, '', '2025-12-24 15:47:05'),
(151, 18, 8, 1, 999.00, 0.00, 999.00, '', 'order_RvWMb23AsUUGIQ', 'pay_RvWMheDhH0Oy0Z', 'completed', NULL, 'booking_qr_151.png', 106, '', '2025-12-24 16:52:14'),
(152, 18, 8, 1, 999.00, 199.80, 799.20, 'GROUP20', NULL, NULL, 'completed', 'cash', 'booking_qr_152.png', 52, '', '2025-12-26 06:52:21'),
(153, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', NULL, NULL, 'completed', 'cash', 'booking_qr_153.png', 107, '', '2025-12-27 04:47:03'),
(154, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzQ8ZFGX90HJtv', 'pay_RzQ8eg1Mx3GU87', 'completed', NULL, 'booking_qr_154.png', 19, '', '2026-01-03 13:23:03'),
(155, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzQJqHMYmMZE9n', 'pay_RzQK6Zh9FTRPD1', 'completed', NULL, 'booking_qr_155.png', 107, '', '2026-01-03 13:33:47'),
(156, 19, 9, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', NULL, NULL, 'completed', 'upi', 'booking_qr_156.png', 25, '', '2026-01-03 14:24:20'),
(157, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzRk5lzl2a1TWD', 'pay_RzRl7u6khj0YCw', 'completed', NULL, 'booking_qr_157.png', 43, '', '2026-01-03 14:57:49'),
(158, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzSCSqpsYCDEpf', 'pay_RzSCYLPx5Yi8Gf', 'completed', NULL, 'booking_qr_158.png', 108, '', '2026-01-03 15:23:41'),
(159, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzTCO5GS2BY39m', 'pay_RzTCYBClyOrPR7', 'completed', NULL, 'booking_qr_159.png', 100, '', '2026-01-03 16:22:13'),
(160, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzVYTzM0GiGHJO', 'pay_RzVYiIacZgLiM2', 'completed', NULL, 'booking_qr_160.png', 69, '', '2026-01-03 18:42:20'),
(161, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzWUzndKDKtrxH', 'pay_RzWV7kelGZ7JqU', 'completed', NULL, 'booking_qr_161.png', 1, '', '2026-01-03 19:35:58'),
(162, 19, 9, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', 'order_RzWaPCkb49295P', 'pay_RzWbC6hTFSG5QJ', 'completed', NULL, 'booking_qr_162.png', 109, '', '2026-01-03 19:41:42'),
(163, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_Rzjdqqf0CgV3i2', 'pay_Rzje4QA0RnMo8H', 'completed', NULL, 'booking_qr_163.png', 110, '', '2026-01-04 08:27:24'),
(164, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzmZZpnqYXOnEm', 'pay_RzmZpC12MqljBg', 'completed', NULL, 'booking_qr_164.png', 111, '', '2026-01-04 11:19:27'),
(165, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_Rzp3lNHVT14gQt', 'pay_Rzp3wiHh4Zfzfg', 'completed', NULL, 'booking_qr_165.png', 1, '', '2026-01-04 13:45:37'),
(166, 19, 9, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', 'order_RzpSMJcJ9iQZiP', 'pay_RzpShw2axSYVTp', 'completed', NULL, 'booking_qr_166.png', 12, '', '2026-01-04 14:08:48'),
(167, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzrTQQlRBaeoUh', 'pay_RzrUJoavaYo5ZW', 'completed', NULL, 'booking_qr_167.png', 112, '', '2026-01-04 16:08:35'),
(168, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_RzsWtSp6Riy8cm', 'pay_RzsXA0fKnQ0Yje', 'completed', NULL, 'booking_qr_168.png', 113, '', '2026-01-04 17:09:05'),
(169, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S0R3mTgMkBMkRT', 'pay_S0R4fBxl0YVZFI', 'completed', NULL, 'booking_qr_169.png', 8, '', '2026-01-06 02:56:22'),
(170, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S0VlUduewF5DXv', 'pay_S0VlwSyN9SrcPW', 'completed', NULL, 'booking_qr_170.png', 90, '', '2026-01-06 07:32:08'),
(171, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S0X81erpIn3BGn', 'pay_S0XH1Gqm0Q916d', 'completed', NULL, 'booking_qr_171.png', 114, '', '2026-01-06 09:00:26'),
(172, 19, 9, 4, 1996.00, 399.20, 1596.80, 'FDFS20', 'order_S0tQahmxPsVfOX', 'pay_S0tRQlKL20iWk7', 'completed', NULL, 'booking_qr_172.png', 68, '', '2026-01-07 06:41:28'),
(173, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S0uxik2QSThOnh', 'pay_S0uy8XJTodNDtD', 'completed', NULL, 'booking_qr_173.png', 115, '', '2026-01-07 08:11:06'),
(174, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S0vUDnXCm58rJo', 'pay_S0vV2YnqMwy21D', 'completed', NULL, 'booking_qr_174.png', 51, '', '2026-01-07 08:42:07'),
(175, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S12KOk8Nbuyyo1', 'pay_S12KZbLvhHeqau', 'completed', NULL, 'booking_qr_175.png', 82, '', '2026-01-07 15:23:28'),
(176, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S12sm3m9YpERCy', 'pay_S12tyNC6IBXomp', 'completed', NULL, 'booking_qr_176.png', 116, '', '2026-01-07 15:57:36'),
(177, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S1FVtmeS8hDMUT', 'pay_S1FWCt1A2I6bgU', 'completed', NULL, 'booking_qr_177.png', 117, '', '2026-01-08 04:17:14'),
(178, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S1Hfps3CFAx4WI', 'pay_S1HfttSAboa0Zm', 'completed', NULL, 'booking_qr_178.png', 118, '', '2026-01-08 06:23:45'),
(179, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S1I7ldrmJQfHdQ', 'pay_S1I83yiMbzxfgM', 'completed', NULL, 'booking_qr_179.png', 119, '', '2026-01-08 06:50:20'),
(180, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S1LGk1lIav1F2e', 'pay_S1LHGxkOKHH6U8', 'completed', NULL, 'booking_qr_180.png', 13, '', '2026-01-08 09:55:00'),
(181, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S1gfsdTP1X0NCP', 'pay_S1gj6UqJUrPkVf', 'completed', NULL, 'booking_qr_181.png', 120, '', '2026-01-09 06:53:55'),
(182, 19, 9, 1, 499.00, 0.00, 499.00, '', 'order_S1hmHXvAem2beA', 'pay_S1hmkVnAInV6RQ', 'completed', NULL, 'booking_qr_182.png', 6, '', '2026-01-09 07:56:09'),
(183, 20, 10, 1, 0.00, 0.00, 0.00, NULL, NULL, NULL, 'completed', NULL, 'booking_qr_183.png', 19, 'OTS Member', '2026-01-26 20:05:11'),
(184, 20, 10, 1, 0.00, 0.00, 0.00, NULL, NULL, NULL, 'completed', NULL, 'booking_qr_184.png', 107, 'OTS Member', '2026-01-26 20:38:16'),
(185, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8rzd02WQ7vp6G', 'pay_S8rzu5tVLxoudD', 'completed', NULL, 'booking_qr_185.png', 82, '', '2026-01-27 15:59:00'),
(186, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8sew2PVXLseOZ', 'pay_S8sf3g6y5m3IuO', 'completed', NULL, 'booking_qr_186.png', 105, '', '2026-01-27 16:37:36'),
(187, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8uC1l6BpO2bR4', 'pay_S8uCj3wMbRYySe', 'completed', NULL, 'booking_qr_187.png', 118, '', '2026-01-27 18:08:12'),
(188, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8uMFd2I9rnsf0', 'pay_S8uMMX0pzx94PU', 'completed', NULL, 'booking_qr_188.png', 110, '', '2026-01-27 18:17:17'),
(189, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8vxccUMjX9Sdy', 'pay_S8vxfFNAFAQ0Qm', 'completed', NULL, 'booking_qr_189.png', 69, '', '2026-01-27 19:51:15'),
(190, 20, 10, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', 'order_S8w5HfvKRLQsIz', 'pay_S8w5S1hLonOMIF', 'completed', NULL, 'booking_qr_190.png', 1, '', '2026-01-27 19:58:40'),
(191, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8w7b3HsXviMXq', 'pay_S8w7lvIjgDnPPa', 'completed', NULL, 'booking_qr_191.png', 100, '', '2026-01-27 20:00:51'),
(192, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8wOJtqsW7iJJx', 'pay_S8wOVkRu2wukFk', 'completed', NULL, 'booking_qr_192.png', 121, '', '2026-01-27 20:16:45'),
(193, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8xGw7zhjGoBGq', 'pay_S8xHAabYVCKoJE', 'completed', NULL, 'booking_qr_193.png', 90, '', '2026-01-27 21:08:23'),
(194, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_S8y3tgMQ9KYm3B', 'pay_S8y48ikJ5ibCdR', 'completed', NULL, 'booking_qr_194.png', 122, '', '2026-01-27 21:54:47'),
(195, 20, 10, 2, 998.00, 0.00, 998.00, '', 'order_S987TYj7Kb2S6O', 'pay_S987a16f7DQMrE', 'completed', NULL, 'booking_qr_195.png', 49, '', '2026-01-28 07:44:59'),
(196, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_S99voLmsRqR2I5', 'pay_S99w0BCI6ovHBr', 'completed', NULL, 'booking_qr_196.png', 76, '', '2026-01-28 09:31:23'),
(197, 20, 10, 2, 998.00, 0.00, 998.00, '', 'order_S9DYVkql2gHbj7', 'pay_S9DYqVeiWCF1ja', 'completed', NULL, 'booking_qr_197.png', 123, '', '2026-01-28 13:07:52'),
(198, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_S9Dmn2qDDOgd4f', 'pay_S9DnfzNLFpozXg', 'completed', NULL, 'booking_qr_198.png', 109, '', '2026-01-28 13:18:21'),
(199, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_S9EJh8mXP8dfLY', 'pay_S9EK1W5einWngD', 'completed', NULL, 'booking_qr_199.png', 27, '', '2026-01-28 13:48:58'),
(200, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_S9FdLuCnCBZx6C', 'pay_S9FdV04WYjPMr3', 'completed', NULL, 'booking_qr_200.png', 124, '', '2026-01-28 15:06:04'),
(201, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_S9LenM82t3pZcL', 'pay_S9LfCiEJEbjW4G', 'completed', NULL, 'booking_qr_201.png', 125, '', '2026-01-28 21:00:51'),
(202, 20, 10, 2, 998.00, 0.00, 998.00, '', 'order_S9MrJhHOR0MJnI', 'pay_S9MrUFrCGJJVJx', 'completed', NULL, 'booking_qr_202.png', 17, '', '2026-01-28 22:10:17'),
(203, 20, 10, 5, 2495.00, 499.00, 1996.00, 'LOVE20', 'order_S9af0xCdC0GT4H', 'pay_S9ahV16MXZxm5j', 'completed', NULL, 'booking_qr_203.png', 25, '', '2026-01-29 11:42:33'),
(204, 20, 10, 3, 1497.00, 299.40, 1197.60, 'LOVE20', 'order_S9clEHefeiIw8G', 'pay_S9clnHULOgesZv', 'completed', NULL, 'booking_qr_204.png', 13, '', '2026-01-29 13:43:43'),
(205, 20, 10, 2, 998.00, 0.00, 998.00, '', 'order_S9jEaVYzEmZ2Yy', 'pay_S9jG6DMGVK1jho', 'completed', NULL, 'booking_qr_205.png', 126, '', '2026-01-29 20:04:34'),
(206, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_SC00siroQa5jj5', 'pay_SC0131RYfSJrva', 'completed', NULL, 'booking_qr_206.png', 3, '', '2026-02-04 13:46:18'),
(207, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_SC16ObPohakbXr', 'pay_SC171KwzdI4Bb2', 'completed', NULL, 'booking_qr_207.png', 127, '', '2026-02-04 14:50:27'),
(208, 20, 10, 1, 499.00, 0.00, 499.00, '', 'order_SDKTY3myH4qzHu', 'pay_SDKTxMmIX4ausF', 'completed', NULL, 'booking_qr_208.png', 128, '', '2026-02-07 22:27:14'),
(209, 21, 11, 1, 0.00, 0.00, 0.00, NULL, NULL, NULL, 'completed', NULL, 'booking_qr_209.png', 19, 'OTS Member', '2026-02-14 01:23:12'),
(210, 21, 11, 1, 0.00, 0.00, 0.00, NULL, NULL, NULL, 'completed', NULL, 'booking_qr_210.png', 107, 'OTS Member', '2026-02-14 08:40:36'),
(211, 21, 11, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', 'order_SG0jjbCPFDQ9VH', 'pay_SG0jteBL2mNv4R', 'completed', NULL, 'booking_qr_211.png', 1, '', '2026-02-14 17:04:49'),
(212, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG0qvApGJGisr4', 'pay_SG0qzmoFkLtM0O', 'completed', NULL, 'booking_qr_212.png', 118, '', '2026-02-14 17:11:28'),
(213, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG0rAVVWmrzquu', 'pay_SG0rDrozDzTghQ', 'completed', NULL, 'booking_qr_213.png', 69, '', '2026-02-14 17:11:39'),
(214, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG0r87HxRG8ji7', 'pay_SG0rG3BTPIwWyN', 'completed', NULL, 'booking_qr_214.png', 82, '', '2026-02-14 17:12:01'),
(215, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG1qnJGM2YAlY1', 'pay_SG1rV6vfdIlRxO', 'completed', NULL, 'booking_qr_215.png', 129, '', '2026-02-14 18:10:43'),
(216, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG2GXsO6QB7yAh', 'pay_SG2GnIuSl2Kpcs', 'completed', NULL, 'booking_qr_216.png', 125, '', '2026-02-14 18:34:44'),
(217, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG3UkGMNwNgC0K', 'pay_SG3XaBTMtjfqgN', 'completed', NULL, 'booking_qr_217.png', 130, '', '2026-02-14 19:49:17'),
(218, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG4VTYAP6QE0M8', 'pay_SG4ViKtu8SuW3H', 'completed', NULL, 'booking_qr_218.png', 90, '', '2026-02-14 20:46:03'),
(219, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG5HVHCt7CfItE', 'pay_SG5HYLrubhW31x', 'completed', NULL, 'booking_qr_219.png', 131, '', '2026-02-14 21:31:26'),
(220, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG5O62Lcs0sLM6', 'pay_SG5OAndW4AlmYy', 'completed', NULL, 'booking_qr_220.png', 100, '', '2026-02-14 21:37:38'),
(221, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG7XnbWv7cblMx', 'pay_SG7YTBGNnqCnAP', 'completed', NULL, 'booking_qr_221.png', 112, '', '2026-02-14 23:45:01'),
(222, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SG9xPO6ff9wxSG', 'pay_SG9xRn65XfHNbR', 'completed', NULL, 'booking_qr_222.png', 132, '', '2026-02-15 02:05:45'),
(223, 21, 11, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', 'order_SGHOxNESWHDyTY', 'pay_SGHPHLQFFPIHGX', 'completed', NULL, 'booking_qr_223.png', 122, '', '2026-02-15 09:23:05'),
(224, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SGIcLV0i17tSzn', 'pay_SGIcXPjb8dhdwC', 'completed', NULL, 'booking_qr_224.png', 133, '', '2026-02-15 10:34:21'),
(225, 21, 11, 5, 2495.00, 499.00, 1996.00, 'MOVIE20', 'order_SGOUKxc7jdM3xf', 'pay_SGOUZrPHEq4o4T', 'completed', NULL, 'booking_qr_225.png', 4, '', '2026-02-15 16:19:07'),
(226, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SGRIJOGnyjzARo', 'pay_SGRIggMUixqLPs', 'completed', NULL, 'booking_qr_226.png', 134, '', '2026-02-15 19:03:45'),
(227, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SGddxzwVPSpFnq', 'pay_SGdea9DoKpu65v', 'completed', NULL, 'booking_qr_227.png', 135, '', '2026-02-16 07:08:52'),
(228, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SGihDCsvoiyH98', 'pay_SGihKuHlII9Bj0', 'completed', NULL, 'booking_qr_228.png', 136, '', '2026-02-16 12:04:48'),
(229, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SGjWOkDjjN5nUh', 'pay_SGjWTE59i0Rwi3', 'completed', NULL, 'booking_qr_229.png', 131, '', '2026-02-16 12:53:13'),
(230, 21, 11, 3, 1497.00, 299.40, 1197.60, 'MOVIE20', 'order_SGkCAZbUp8Vl2K', 'pay_SGkCpCrVG4Nci0', 'completed', NULL, 'booking_qr_230.png', 13, '', '2026-02-16 13:33:10'),
(231, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SH6WKUWAUxArnz', 'pay_SH6WWPxh642WYU', 'completed', NULL, 'booking_qr_231.png', 137, '', '2026-02-17 11:23:18'),
(232, 21, 11, 2, 998.00, 0.00, 998.00, '', 'order_SHIFdQn9roPjXp', 'pay_SHIFmUTHzfxgeK', 'completed', NULL, 'booking_qr_232.png', 128, '', '2026-02-17 22:51:49'),
(233, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SHIYpTAM5XuGoB', 'pay_SHIZ8OBDc0o26f', 'completed', NULL, 'booking_qr_233.png', 138, '', '2026-02-17 23:10:11'),
(234, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SHPoQmFbt3dSx1', 'pay_SHPoexeVTIx8SN', 'completed', NULL, 'booking_qr_234.png', 139, '', '2026-02-18 06:15:36'),
(235, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SHcjqF0FRdQvW9', 'pay_SHcjyDOrC2th28', 'completed', NULL, 'booking_qr_235.png', 96, '', '2026-02-18 18:54:13'),
(236, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SHgT79UjnHOPTc', 'pay_SHgTom9GmX2Juc', 'completed', NULL, 'booking_qr_236.png', 140, '', '2026-02-18 22:34:16'),
(237, 21, 11, 2, 998.00, 0.00, 998.00, '', 'order_SHuboTNGXQ0yXW', 'pay_SHucAmVNOAeTfE', 'completed', NULL, 'booking_qr_237.png', 141, '', '2026-02-19 12:23:18'),
(238, 21, 11, 1, 499.00, 0.00, 499.00, '', 'order_SJ5ivY79cNdGZZ', 'pay_SJ5j9De0fVq6An', 'completed', NULL, 'booking_qr_238.png', 24, '', '2026-02-22 11:54:40'),
(239, 22, 12, 1, 0.00, 0.00, 0.00, NULL, NULL, NULL, 'completed', NULL, 'booking_qr_239.png', 19, 'OTS Member', '2026-02-28 03:35:08'),
(240, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLUIv3AWD3AtCC', 'pay_SLUJDZX5fnpiQf', 'completed', NULL, 'booking_qr_240.png', 142, '', '2026-02-28 13:15:17'),
(241, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLVPeEj2LmK2aG', 'pay_SLVPniKo8gvyei', 'completed', NULL, 'booking_qr_241.png', 82, '', '2026-02-28 14:20:34'),
(242, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLVXIlhwQ2BAES', 'pay_SLVXQyAIV2i9Xr', 'completed', NULL, 'booking_qr_242.png', 139, '', '2026-02-28 14:27:27'),
(243, 22, 12, 2, 998.00, 0.00, 998.00, '', 'order_SLVZKBik017hwx', 'pay_SLVZO9bTwFSQEB', 'completed', NULL, 'booking_qr_243.png', 122, '', '2026-02-28 14:29:15'),
(244, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLVkCL28LR7yTi', 'pay_SLVkLEodBy6Sxo', 'completed', NULL, 'booking_qr_244.png', 90, '', '2026-02-28 14:39:37'),
(245, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLVmnD9VnG4DTf', 'pay_SLVmqlVSK0eKoz', 'completed', NULL, 'booking_qr_245.png', 69, '', '2026-02-28 14:42:07'),
(246, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLVoXpsmplTERx', 'pay_SLVokraKSpfWWG', 'completed', NULL, 'booking_qr_246.png', 118, '', '2026-02-28 14:43:51'),
(247, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLW1X0E9tv4298', 'pay_SLW1hToq409xHX', 'completed', NULL, 'booking_qr_247.png', 143, '', '2026-02-28 14:56:04'),
(248, 22, 12, 3, 1497.00, 149.70, 1347.30, 'HER10', 'order_SLWaIRiSfbytCY', 'pay_SLWarqyweHg4WJ', 'completed', NULL, 'booking_qr_248.png', 144, '', '2026-02-28 15:29:19'),
(249, 22, 12, 8, 3992.00, 399.20, 3592.80, 'HER10', 'order_SLWcCoJ2XMei4E', 'pay_SLWcXGitOZlwJ0', 'completed', NULL, 'booking_qr_249.png', 4, '', '2026-02-28 15:31:19'),
(250, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLXJlyT8S2qoid', 'pay_SLXK8WPSVGKKbF', 'completed', NULL, 'booking_qr_250.png', 128, '', '2026-02-28 16:13:44'),
(251, 22, 12, 2, 998.00, 0.00, 998.00, '', 'order_SLYlWULqWU7qYo', 'pay_SLYliK3vVBA976', 'completed', NULL, 'booking_qr_251.png', 1, '', '2026-02-28 17:37:04'),
(252, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLYntX9clh8mg5', 'pay_SLYnyvi6rfYgEN', 'completed', NULL, 'booking_qr_252.png', 42, '', '2026-02-28 17:39:14'),
(253, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLYvmB4kQxGWIV', 'pay_SLYvq2BMjyekOi', 'completed', NULL, 'booking_qr_253.png', 29, '', '2026-02-28 17:46:52'),
(254, 22, 12, 1, 0.00, 0.00, 0.00, NULL, NULL, NULL, 'completed', NULL, 'booking_qr_254.png', 107, 'OTS Member', '2026-02-28 19:04:45'),
(255, 22, 12, 2, 998.00, 0.00, 998.00, '', 'order_SLbe4lPRwOYkl2', 'pay_SLbeCdHY3yewt6', 'completed', NULL, 'booking_qr_255.png', 49, '', '2026-02-28 20:26:00'),
(256, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLd9Ar2BONSsJx', 'pay_SLd9IuccYI8pyv', 'completed', NULL, 'booking_qr_256.png', 131, '', '2026-02-28 21:54:06'),
(257, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLpaPthN36tHTB', 'pay_SLpaXeD1HBAIJD', 'completed', NULL, 'booking_qr_257.png', 96, '', '2026-03-01 10:04:18'),
(258, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLtpxyI6gg4k0x', 'pay_SLtq7ToPuPG6FX', 'completed', NULL, 'booking_qr_258.png', 12, '', '2026-03-01 14:13:46'),
(259, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SLvC6iqby30ruI', 'pay_SLvCEqkobeMXFJ', 'completed', NULL, 'booking_qr_259.png', 12, '', '2026-03-01 15:33:23'),
(260, 22, 12, 2, 998.00, 0.00, 998.00, '', 'order_SLvO6i8atugGYt', 'pay_SLvP95yqBzGbso', 'completed', NULL, 'booking_qr_260.png', 13, '', '2026-03-01 15:45:43'),
(261, 22, 12, 2, 998.00, 0.00, 998.00, '', 'order_SLvmoLmhagIYlZ', 'pay_SLvmuG6eN8Xqxn', 'completed', NULL, 'booking_qr_261.png', 9, '', '2026-03-01 16:08:10'),
(262, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SMfXm2nc3eeAfu', 'pay_SMfXu0PI71imQQ', 'completed', NULL, 'booking_qr_262.png', 3, '', '2026-03-03 12:53:50'),
(263, 22, 12, 1, 499.00, 0.00, 499.00, '', 'order_SNYewYEepkjAVC', 'pay_SNYf4vHSH2kOUI', 'completed', NULL, 'booking_qr_263.png', 133, '', '2026-03-05 18:48:45'),
(264, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SQla27Q6uuYqmd', 'pay_SQlaBP4CDbi4Ri', 'completed', NULL, 'booking_qr_264.png', 82, '', '2026-03-13 21:24:27'),
(265, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SQlitOrsGNwyVg', 'pay_SQlixkZV0jnOfA', 'completed', NULL, 'booking_qr_265.png', 82, '', '2026-03-13 21:32:37'),
(266, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SQmd4fn3esdXHP', 'pay_SQmdH8Y0yh3Kim', 'completed', NULL, 'booking_qr_266.png', 145, '', '2026-03-13 22:25:48'),
(267, 24, 14, 4, 1996.00, 0.00, 1996.00, '', 'order_SR4HVrEmwI3LYB', 'pay_SR4ICqrY3j8Sda', 'completed', NULL, 'booking_qr_267.png', 146, '', '2026-03-14 15:42:21'),
(268, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SR5L3kK8HbqYWy', 'pay_SR5LCfbsUEolXC', 'completed', NULL, 'booking_qr_268.png', 147, '', '2026-03-14 16:45:12'),
(269, 23, 13, 2, 998.00, 0.00, 998.00, '', 'order_SR8DMs9GkAlQ0C', 'pay_SR8DVTKIfbC0PJ', 'completed', NULL, 'booking_qr_269.png', 122, '', '2026-03-14 19:32:34'),
(270, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SRBzq3G9KMAqky', 'pay_SRC0OTUf9S6GLs', 'completed', NULL, 'booking_qr_270.png', 148, '', '2026-03-14 23:14:50'),
(271, 23, 13, 5, 2495.00, 0.00, 2495.00, '', 'order_SRb5Kh4V6KEHwW', 'pay_SRb5YGGFCrojab', 'completed', NULL, 'booking_qr_271.png', 90, '', '2026-03-15 23:47:15'),
(272, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SRxILdrQH8s1hu', 'pay_SRxIbfYAQKpUJj', 'completed', NULL, 'booking_qr_272.png', 149, '', '2026-03-16 21:30:58'),
(273, 23, 13, 2, 998.00, 0.00, 998.00, '', 'order_SRxmbBi4joU6nk', 'pay_SRxmf5FIene5Dk', 'completed', NULL, 'booking_qr_273.png', 150, '', '2026-03-16 21:59:19'),
(274, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SS9mnB25EC6TBn', 'pay_SS9n4im1inKyVb', 'completed', NULL, 'booking_qr_274.png', 151, '', '2026-03-17 09:44:54'),
(275, 23, 13, 2, 998.00, 0.00, 998.00, '', 'order_SSAWILDBRx3wbK', 'pay_SSAWPYNh6HFLif', 'completed', NULL, 'booking_qr_275.png', 152, '', '2026-03-17 10:26:56'),
(276, 23, 13, 2, 998.00, 0.00, 998.00, '', 'order_SSIFtHOaveHR29', 'pay_SSIGCUUL3MGEhY', 'completed', NULL, 'booking_qr_276.png', 153, '', '2026-03-17 18:01:07'),
(277, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SSLWBTKKlkhOWQ', 'pay_SSLWbxnf6jEIor', 'completed', NULL, 'booking_qr_277.png', 154, '', '2026-03-17 21:12:48'),
(278, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SSMcK4uZJ3Tisi', 'pay_SSMcaQGoYnG7zG', 'completed', NULL, 'booking_qr_278.png', 155, '', '2026-03-17 22:17:02'),
(279, 24, 14, 2, 998.00, 0.00, 998.00, '', 'order_SSjB1ba7z6EGrd', 'pay_SSjJTjsLTlQdhM', 'completed', NULL, 'booking_qr_279.png', 156, '', '2026-03-18 20:29:07'),
(280, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SSycKvZKijPM9o', 'pay_SSyewXT72LRPC6', 'completed', NULL, 'booking_qr_280.png', 157, '', '2026-03-19 11:29:50'),
(281, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_ST5McmBWMQI1NP', 'pay_ST5NFcOD62lAF3', 'completed', NULL, 'booking_qr_281.png', 158, '', '2026-03-19 18:03:56'),
(282, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_STBZ5HB3ZAFb9S', 'pay_STBZPj6m72zRcu', 'completed', NULL, 'booking_qr_282.png', 159, '', '2026-03-20 00:07:28'),
(283, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_STBc7coT0Fa6cf', 'pay_STBcHLcR9hkiU7', 'completed', NULL, 'booking_qr_283.png', 159, '', '2026-03-20 00:10:06'),
(284, 24, 14, 5, 2495.00, 0.00, 0.00, '', NULL, NULL, 'completed', 'cash', 'booking_qr_284.png', 90, '', '2026-03-20 17:55:16'),
(285, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_STkA5gjX6WsfVU', 'pay_STkAO9wdPh9FQC', 'completed', NULL, 'booking_qr_285.png', 160, '', '2026-03-21 09:58:00'),
(286, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_STuH13AqYp0S25', 'pay_STuHGzIxAT8wOq', 'completed', NULL, 'booking_qr_286.png', 161, '', '2026-03-21 19:51:31'),
(287, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SU0h7jMap6biV8', 'pay_SU0hQIonxCYl7f', 'completed', NULL, 'booking_qr_287.png', 162, '', '2026-03-22 02:08:25'),
(288, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SUG5VWci5p1AVH', 'pay_SUG5oG45Bg1GOs', 'completed', NULL, 'booking_qr_288.png', 163, '', '2026-03-22 17:11:57'),
(289, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SUG7KXq2U468RC', 'pay_SUG7O12F0Qgr7A', 'completed', NULL, 'booking_qr_289.png', 163, '', '2026-03-22 17:13:46'),
(290, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SUX5T10EToZbQZ', 'pay_SUX5l5imMAcKpg', 'completed', NULL, 'booking_qr_290.png', 164, '', '2026-03-23 09:49:38'),
(291, 23, 13, 2, 998.00, 0.00, 998.00, '', 'order_SUdsn917XLIfOD', 'pay_SUdt7EAdjF4kVO', 'completed', NULL, 'booking_qr_291.png', 55, '', '2026-03-23 16:28:37'),
(292, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SUeXlCwAwe06Ch', 'pay_SUeY2z9eODRFQP', 'completed', NULL, 'booking_qr_292.png', 165, '', '2026-03-23 17:07:14'),
(293, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SV47EBrUGHlVkj', 'pay_SV47V9RHVpPK4G', 'completed', NULL, 'booking_qr_293.png', 166, '', '2026-03-24 18:08:22'),
(294, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SV4FgFoHXJnBJ3', 'pay_SV4FjXPJjNckGN', 'completed', NULL, 'booking_qr_294.png', 166, '', '2026-03-24 18:15:58'),
(295, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SVvFWAGKU6kqEJ', 'pay_SVvHxjlEwSFcRy', 'completed', NULL, 'booking_qr_295.png', 167, '', '2026-03-26 22:08:57'),
(296, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SVyTkYASRU5fHk', 'pay_SVyVvkmI04qizx', 'completed', NULL, 'booking_qr_296.png', 168, '', '2026-03-27 01:18:13'),
(297, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SW6pdJeuWwUVoo', 'pay_SW6uESWMQku2rb', 'completed', NULL, 'booking_qr_297.png', 169, '', '2026-03-27 09:30:46'),
(298, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SWAx7Uk0Ixwkxn', 'pay_SWAxN3fhfgj3r5', 'completed', NULL, 'booking_qr_298.png', 170, '', '2026-03-27 13:28:26'),
(299, 24, 14, 1, 499.00, 0.00, 499.00, '', 'order_SWJF609B4p8yzr', 'pay_SWJFasRJM0DjQx', 'completed', NULL, 'booking_qr_299.png', 171, '', '2026-03-27 21:35:37'),
(300, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SWJQoxuJ4cLTXN', 'pay_SWJR6EJwRb9hpU', 'completed', NULL, 'booking_qr_300.png', 172, '', '2026-03-27 21:46:11'),
(301, 23, 13, 2, 998.00, 0.00, 998.00, '', 'order_SWKd05ETXTDj8N', 'pay_SWKdJH7cxvdDao', 'completed', NULL, 'booking_qr_301.png', 144, '', '2026-03-27 22:56:23'),
(302, 24, 14, 2, 998.00, 0.00, 998.00, '', 'order_SWKf8eGIYbQmB1', 'pay_SWKfCJUhgRDIAz', 'completed', NULL, 'booking_qr_302.png', 144, '', '2026-03-27 22:58:09'),
(303, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SWKj0xiwuz28fm', 'pay_SWKlx6waKip9an', 'completed', NULL, 'booking_qr_303.png', 173, '', '2026-03-27 23:04:48'),
(304, 23, 13, 1, 499.00, 0.00, 499.00, '', 'order_SWUlsbI4z6CgtU', 'pay_SWUmGV6QgOetB0', 'completed', NULL, 'booking_qr_304.png', 174, '', '2026-03-28 08:51:51'),
(305, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_So47FZ7qQahFyR', 'pay_So47NWlgwDCeRm', 'completed', NULL, 'booking_qr_305.png', 176, '', '2026-05-11 18:29:27'),
(306, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_So48u0lLi0dl3E', 'pay_So496z0gZueinr', 'completed', NULL, 'booking_qr_306.png', 16, '', '2026-05-11 18:30:58'),
(307, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_So6KkRhP184mAf', 'pay_So6KqckNCiRejq', 'completed', NULL, 'booking_qr_307.png', 100, '', '2026-05-11 20:39:26'),
(308, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_So9zclYyaPF3eq', 'pay_SoA1Gvou06Q5Yx', 'completed', NULL, 'booking_qr_308.png', 177, '', '2026-05-12 00:15:39'),
(309, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SoAU7ocAvnQog7', 'pay_SoAUJeR4uDW0oi', 'completed', NULL, 'booking_qr_309.png', 178, '', '2026-05-12 00:44:08'),
(310, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SoBwalN1NFcHup', 'pay_SoBwiDbI0p6Cyp', 'completed', NULL, 'booking_qr_310.png', 179, '', '2026-05-12 02:08:47'),
(311, 25, 15, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', 'order_SoY22lrQVKjtQU', 'pay_SoY2C9RW5uEy1f', 'completed', NULL, 'booking_qr_311.png', 180, '', '2026-05-12 23:45:31'),
(312, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SpG6oTmYfBVdcE', 'pay_SpG72jPHFW6jnk', 'completed', NULL, 'booking_qr_312.png', 181, '', '2026-05-14 18:52:24'),
(313, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SpGmwCvIgxSIwR', 'pay_SpGn9cFA2cmlCD', 'completed', NULL, 'booking_qr_313.png', 182, '', '2026-05-14 19:32:47'),
(314, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SpXDUPbNjCePUr', 'pay_SpXDbT30l0R2j3', 'completed', NULL, 'booking_qr_314.png', 178, '', '2026-05-15 11:36:21'),
(315, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_Spb4e1LE2IVl7X', 'pay_Spb6CT3ajDeFs5', 'completed', NULL, 'booking_qr_315.png', 183, '', '2026-05-15 15:27:01'),
(316, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SppO8oQszPQQXW', 'pay_SppOMIFacdJJpV', 'completed', NULL, 'booking_qr_316.png', 184, '', '2026-05-16 05:23:01');
INSERT INTO `bookings` (`id`, `event_id`, `slot_id`, `num_tickets`, `original_price`, `discount_amount`, `final_price`, `applied_coupon_code`, `razorpay_order_id`, `razorpay_payment_id`, `payment_status`, `payment_type`, `qr_code_filename`, `user_id`, `booking_type`, `booking_date`) VALUES
(317, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_Sprr8A8zmZrZZg', 'pay_SprsFjxRmja9wt', 'completed', NULL, 'booking_qr_317.png', 185, '', '2026-05-16 07:48:30'),
(318, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_SpwYlMvSsnIrSK', 'pay_SpwZ5elS9tSWyL', 'completed', NULL, 'booking_qr_318.png', 186, '', '2026-05-16 12:24:02'),
(319, 25, 15, 4, 1996.00, 0.00, 1996.00, NULL, 'order_SpxicDirIOzk4t', 'pay_SpxjNIdmBCGGcD', 'completed', NULL, 'booking_qr_319.png', 187, '', '2026-05-16 13:32:52'),
(320, 25, 15, 1, 499.00, 0.00, 499.00, '', 'order_Sq3Jju7bXxpfIi', 'pay_Sq3JyOwLMFYElW', 'completed', NULL, 'booking_qr_320.png', 188, '', '2026-05-16 19:00:36'),
(321, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', 'order_Sq3Oe1OMB7oSpB', 'pay_Sq3Oq47Oh1Wojs', 'completed', NULL, 'booking_qr_321.png', 189, '', '2026-05-16 19:05:18'),
(322, 25, 15, 1, 499.00, 0.00, 499.00, '', 'order_Sq6NNGuocP6GIJ', 'pay_Sq6NbvJeYMEvzC', 'completed', NULL, 'booking_qr_322.png', 190, '', '2026-05-16 22:01:03'),
(323, 25, 15, 1, 499.00, 0.00, 499.00, '', 'order_Sq9K15RqOLA0Cu', 'pay_Sq9OrqL2LPd6Tk', 'completed', NULL, 'booking_qr_323.png', 191, '', '2026-05-17 00:57:40'),
(324, 25, 15, 1, 499.00, 0.00, 499.00, '', 'order_SqLl8zj0M7l7zw', 'pay_SqLle0uQdneJ40', 'completed', NULL, 'booking_qr_324.png', 13, '', '2026-05-17 13:03:03');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percentage','flat') NOT NULL DEFAULT 'flat',
  `discount_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_cart_value` decimal(10,2) DEFAULT 0.00,
  `max_cart_value` decimal(10,2) DEFAULT NULL,
  `max_usage_overall` int(11) DEFAULT NULL,
  `max_usage_per_customer` int(11) DEFAULT NULL,
  `only_for_customer_id` int(11) DEFAULT NULL,
  `is_product_based` tinyint(1) NOT NULL DEFAULT 0,
  `product_scope` enum('all','include','exclude') NOT NULL DEFAULT 'all',
  `product_ids` text DEFAULT NULL,
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `status` enum('active','inactive','expired') NOT NULL DEFAULT 'active',
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `description`, `discount_type`, `discount_value`, `min_cart_value`, `max_cart_value`, `max_usage_overall`, `max_usage_per_customer`, `only_for_customer_id`, `is_product_based`, `product_scope`, `product_ids`, `start_at`, `end_at`, `status`, `usage_count`, `created_at`, `updated_at`) VALUES
(1, 'OTS50CAL', '₹50 off on selected OTS products', 'flat', 50.00, 0.00, NULL, NULL, 2, NULL, 1, 'include', '3', NULL, NULL, 'active', 0, '2025-12-02 19:27:32', '2025-12-03 15:16:13');

-- --------------------------------------------------------

--
-- Table structure for table `coupon_usage`
--

CREATE TABLE `coupon_usage` (
  `id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `used_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` int(11) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `sold_out_image_url` text DEFAULT NULL,
  `finished_image_url` text DEFAULT NULL,
  `about_the_event` text DEFAULT NULL,
  `why_you_should_come` text DEFAULT NULL,
  `evening_in_a_nutshell` text DEFAULT NULL,
  `speaker_or_listener_info` text DEFAULT NULL,
  `terms_and_guidelines` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `price`, `event_date`, `venue`, `sold_out_image_url`, `finished_image_url`, `about_the_event`, `why_you_should_come`, `evening_in_a_nutshell`, `speaker_or_listener_info`, `terms_and_guidelines`, `created_at`, `slug`, `status`) VALUES
(6, 'One Song for Your Love - (Episode 6)', 499, '2025-02-08', 'Backyard, Adyar, Chennai', 'assets/images/events/sold-out/6.png', 'assets/images/events/finished/6.png', NULL, NULL, NULL, NULL, NULL, '2025-07-07 23:03:51', 'one-song-for-your-love-episode-6', 'closed'),
(7, 'Who is Your Parthaa - (Episode 7)', 499, '2025-03-08', 'Offbeat Music Ventures, RA Puram', 'assets/images/events/sold-out/7.png', 'assets/images/events/finished/7.png', NULL, NULL, NULL, NULL, NULL, '2025-07-07 23:01:47', 'who-is-your-parthaa-episode-7', 'closed'),
(8, 'Thala for a Reason - (Episode 8)', 499, '2025-03-29', 'The Event Lab ,Adyar', 'assets/images/events/sold-out/8.png', 'assets/images/events/finished/8.png', NULL, NULL, NULL, NULL, NULL, '2025-07-07 22:58:22', 'thala-for-a-reason-episode-8', 'closed'),
(9, 'Your Comfort Movie - (Episode 9)', 499, '2025-04-26', 'Backyard, Adyar, Chennai', 'assets/images/events/sold-out/9.png', 'assets/images/events/finished/9.png', NULL, NULL, NULL, NULL, NULL, '2025-07-07 22:55:08', 'your-comfort-movie-episode-9', 'closed'),
(10, 'Oor Thiruvizha - (Episode 10)', 499, '2025-05-24', 'Tech Park Auditorium, Chennai', 'assets/images/events/sold-out/10.png', 'assets/images/events/finished/10.png', NULL, NULL, NULL, NULL, NULL, '2025-07-07 22:53:42', 'oor-thiruvizha-episode-10', 'closed'),
(11, 'Love and Love Only - (Episode 11)', 499, '2025-07-12', 'Backyard, Adyar, Chennai', 'assets/images/events/sold-out/11.png', 'assets/images/events/finished/11.png', NULL, NULL, NULL, NULL, NULL, '2025-07-11 22:51:15', 'love-and-love-only-episode-11', 'closed'),
(12, 'Paasa Malare - Story of Your Sibling - (Episode 12)', 499, '2025-08-09', 'Backyard, Adyar, Chennai', 'assets/images/events/sold-out/12.png', 'assets/images/events/finished/12.png', NULL, NULL, NULL, NULL, NULL, '2025-08-09 16:30:00', 'paasa-malare-story-of-your-sibling-episode-12', 'closed'),
(13, 'Back to School - (Episode 13)', 499, '2025-08-04', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/13.png', 'assets/images/events/finished/13.png', '“Is this a class or a fish market?!” — the line every teacher loved. That group punishment where standing outside felt like a picnic. That fight to write the names of the opponent gang on the board when you became “leader”.', NULL, NULL, NULL, 'Age Limit: 18+\nLanguage: Tamil\nRegister as a Speaker or Listener while booking.\nSpeakers get first preference to share (5–7 minutes each). Listeners may be given a chance only if time permits.\nPresence on time is encouraged — latecomers may miss the essence of the event.\nPhotos will be shared post-event.\nIndividual videos will not be shared. Videos are for social media use only.', '2025-09-05 02:15:08', 'back-to-school-episode-13', 'closed'),
(14, 'Diwali Memories - (Episode 14)', 499, '2025-10-11', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/14.png', 'assets/images/events/finished/14.png', 'Diwali - house packed with cousins, murukku and the agmark Gulab-jamun becoming breakfast-lunch-dinner, 4 mani oil bath and new dresses. Pakkathu veetu sweets, Pattasu satham, the smoky streets, and that one mandatory Diwali release movie.\n\nEveryone has at least one story — rocket ah wrong direction-la vittadhu, street ponnu thirumbi paathadhu and many more — and that’s what this Oru Tea Sapdalama is all about.\n\nCome, share your Diwali stories with us.', NULL, NULL, NULL, 'Passes are non-refundable and changing between different slots (when two slots are available) is not entertained.\nAge Limit: 18+\nLanguage: Tamil\nRegister as a Speaker or Listener while booking.\nSpeakers get first preference to share (5–7 minutes each). Listeners may be given a chance only if time permits.\nPresence on time is encouraged — latecomers may miss the essence of the event.\nPhotos will be shared post-event.\nIndividual videos will not be shared. Videos are for social media use only.', '2025-10-02 05:59:50', 'diwali-memories-episode-14', 'closed'),
(15, 'Interval Block - Your Comeback Moments - (Episode 15)', 499, '2025-11-08', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/15.png', 'assets/images/events/finished/15.png', 'There’s always that one moment when everything seems paused, and you think it’s over. But somehow, you find a way to hit play again. Maybe it was a dream you rebuilt, a challenge you faced head-on, or just the quiet strength to start over.\n\n\nThat’s what this Oru Tea Saapdalama is all about — the interval block moments of life, and the comebacks that make them worth watching. Come, share your story of bouncing back.', NULL, NULL, NULL, '⁠Passes are non-refundable.\nAge Limit: 18+\nLanguage: Tamil, preferably\nRegister as a Speaker or Listener while booking.\nSpeakers get first preference to share (5–7 minutes each). Listeners may be given a chance only if time permits.\nPresence on time is encouraged — latecomers may miss the essence of the event.\n⁠Photos will be shared post-event.\nIndividual videos will not be shared. Videos are for social media use only.', '2025-11-01 00:14:35', 'interval-block-your-comeback-moments-episode-15', 'closed'),
(16, 'One Song for Your Love - (Episode 16)', 499, '2025-11-16', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/16.png', 'assets/images/events/finished/16.png', 'Diwali - house packed with cousins, murukku and the agmark Gulab-jamun becoming breakfast-lunch-dinner, 4 mani oil bath and new dresses. Pakkathu veetu sweets, Pattasu satham, the smoky streets, and that one mandatory Diwali release movie.\n\nEveryone has at least one story — rocket ah wrong direction-la vittadhu, street ponnu thirumbi paathadhu and many more — and that’s what this Oru Tea Sapdalama is all about.\n\nCome, share your Diwali stories with us.', 'Because some stories deserve more than just staying in your head.\nBecause school memories hit different when shared.\nBecause the bell may not ring anymore — but the laughter still can.', 'A cup of tea in one hand, a story of strength around you.\nHonest conversations, quiet nods, and a few “I’ve been there too” moments.', '5–7 minutes per story — short enough to share, long enough to inspire.\nPhotos clicked, comebacks celebrated\nGot a story to share? Join us to speak.\nYoFind courage in others’ stories? Come to listen.\nSome share. Some listen. All are welcome!', '⁠Passes are non-refundable.\nAge Limit: 18+\n⁠Language: Tamil, preferably.\n⁠Please register as Speaker or Listener while booking.\n⁠Speakers get first preference to share (5–7 minutes each). Listeners may get a chance only if time permits.\n⁠Please be on time as latecomers may miss the essence of the session.\n⁠Event photos will be shared post-event.\nIndividual videos will not be shared. Videos are for official social media use only.', '2025-11-03 02:01:21', 'one-song-for-your-love-episode-16', 'closed'),
(17, 'Travel Memories - (Episode 17)', 499, '2025-12-13', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/456d7ee5964734a817fb013df6ef4906.png', 'assets/images/events/finished/67d9879a42f7a0b83bf5e99f086af152.png', 'Maybe it’s that legendary fight for the window seat during every school trip.\r\nMaybe it’s the overnight bus ride where you held the hands of your love.\r\nMaybe it’s that one trek trip when you realised that you are not that “Solo Traveller” type.\r\nOr that family vacation where your Amma’s food comes in packets. \r\n<br>\r\nAnd somehow, even the small things stayed —\r\nthe sound of the train, the smell of food, the random dog that followed you, or that one stranger who gave you life advice you didn’t ask for.\r\n<br>\r\nTravel Memories is an evening of warm stories, gentle laughter, and that comforting “dei… neeyuma?” feeling.\r\n<br>\r\nA celebration of journeys that made us who we are — messy, funny, honest, unforgettable.\r\n', 'Because every trip — even the badly planned ones — became a perfect memory later.\r\nBecause travel and even those memories connect people. \r\nAnd because some evenings deserve to feel like a peaceful long drive with good company.', 'Tea in hand, stories from the heart.\r\nHonest voices, nostalgic smiles.\r\n5–7 minutes per story — simple, warm, and very you.\r\nPhotos clicked, memories carried home.', 'Have a story that still makes you smile? Be a Speaker.\r\nWant to sit back and enjoy? Be a Listener.', 'Age 18+\r\nPasses are non-refundable\r\nLanguage: Tamil preferred\r\nRegister as Speaker or Listener. Speakers get first preference\r\nEvent photos will be shared. Videos only for official use and not shared.', '2025-11-28 11:29:03', 'travel-memories-episode-17', 'closed'),
(18, 'OTS Night - New Year Edition', 999, '2025-12-27', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/71441cf2744e44f2efdf134afa71275e.png', 'assets/images/events/finished/4c0dde40fb537c0832f3c2226e64f545.png', 'Every year carries a thousand moments. Some we celebrate, some we survive, and some quietly shape us without ever being spoken out loud.<br>\r\nOTS New Year Night is where all those moments finally find a place.<br><br>\r\n\r\nThis is not a loud countdown party.<br>\r\nThis is a gentle closing of the year - with tea and light food, honest conversations, simple games, warm laughter, and people who show up exactly as they are.<br><br>\r\n\r\nAn evening to breathe, to look back, to let go, and to begin again.<br><br>\r\n\r\nThink of the last year.<br>\r\nThe highs, the lows, the things you didn’t tell anyone, the things you wished someone understood, the surprises, the heartbreaks, the small victories…and all the everyday moments that made this year yours.\r\n\r\n', 'Because some years need to be closed gently.\r\nBecause some stories feel lighter when spoken.\r\nBecause some moments become beautiful only when shared.\r\nAnd because celebrating New Year doesn’t always need fireworks — sometimes, it just needs people who understand silence and laughter the same way.', '⁠Welcome tea & warm check-in\r\n⁠Ice-breakers that melt away awkwardness\r\n⁠Fun group games and engaging activities\r\n⁠Guided reflection — your 2025 in 360°\r\n⁠OTS Signature Story Sharing\r\n⁠Light Dinner served\r\n⁠Music and a memory lane wall of OTS moments from Jan–Dec 2025\r\nPlenty of conversations, laughter and shared warmth', '⁠If you have a story from this year — something funny, emotional, messy or meaningful — join us as a Speaker.\r\n⁠If you simply want to sit back, listen, observe, and enjoy the warmth of stories, register as a Listener.\r\nSome speak.\r\nSome listen.\r\nEveryone feels.', '⁠Passes are non-refundable.\r\n⁠Age Limit: 18+\r\n⁠Please register as Speaker or Listener while booking.\r\n⁠Speakers get priority to share; listeners may get a chance if time permits.\r\n⁠Please arrive on time to experience the full flow of the evening.\r\n⁠Event photos will be shared post-event.\r\nIndividual videos will not be shared; recordings may be used for official OTS social media content.', '2025-12-15 13:13:46', 'ots-night-new-year-edition', 'closed'),
(19, 'First Day First Show - (Episode 19)', 499, '2026-01-10', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/d92f198e968043ab67c647f5c39c13f6.png', 'assets/images/events/finished/1bc613d4667045df0ca1c336088b816c.png', 'Maybe it’s the first day of the year — clean calendar, quiet hopes, and that small excitement.<br>\r\nMaybe it’s the first day first show you watched — tickets in hand, whistles, claps, and that feeling of “Enna mass da dei!”<br>\r\nMaybe it’s your first day of college, first day at work, or the first time you felt proud of yourself.<br>\r\nOr that first solo trip where you smiled and thought, “seri… idhuvum nallathan irukku.”<br>\r\n\r\nAnd somehow, all the good little things stayed —<br>\r\nfresh mornings, smiling faces, shared popcorn, new beginnings,<br>\r\nand moments that reminded you that starting is actually beautiful.<br>\r\n\r\nFirst Day First Show is an evening of happy beginnings.<br>\r\nOf first steps, first wins, and moments that made life feel lighter - just cheerful, hopeful, and full of promise.<br>\r\n', 'Because every new beginning deserves to be remembered.\r\nBecause firsts bring people together — excitement is universal.\r\nAnd because some evenings should feel like the happiness of a brand-new year.', 'Tea in hand, smiles all around.\r\nStories filled with joy, hope, and laughter.\r\n5–7 minutes per story — simple, positive, and heartwarming.\r\nPhotos clicked, good vibes carried home.', 'Have a first-time story that still makes you smile? Be a Speaker.\r\nWant to listen, relive, and feel connected? Be a Listener.', 'Age 18+\r\nPasses are non-refundable\r\nLanguage: Tamil preferred\r\nRegister as Speaker or Listener. Speakers get first preference\r\nEvent photos will be shared. Videos only for official use and not shared personally.', '2026-01-03 12:41:32', 'first-day-first-show-episode-19', 'closed'),
(20, 'Aadhalaal Kadhal Seyveer!', 499, '2026-02-08', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/69396c39f0f79769ff58991652c65ea1.png', 'assets/images/events/finished/2e8588056a96d2d0ac584cecc38cfe26.png', 'Maybe it started with a look; that one glance that felt like a tiny spark.\r\nMaybe it was that first long walk.\r\nMaybe it was the first “Hi…”.\r\nOr that moment you realised, “Oops… naan vizhundhuten.”\r\n\r\nAnd somehow, all the little love-things stayed —\r\nlate-night voice notes, favourite songs, long drives,\r\ntiny fights that ended with “Seri vaa saptute pesuvom,”\r\nand that background sound: Idhudhan kaadhal enbadha?.\r\n\r\nAadhalaal Kadhal Seyveer! is an evening full of love that’s happy, beautiful and real.\r\nNot the dramatic movie versions — but the soft, smiling, everyday kind of love.\r\nThe love that makes life feel lighter, kinder… warmer.\r\n', 'Because romance is a mandate requisite for life.\r\nAnd because some evenings deserve love and music.\r\n', 'Tea in hand, hearts on sleeves.\r\nLove stories that are sweet, real, relatable.\r\n⁠5 minutes per story — cute, happy, memorable.\r\nPhotos clicked, happy vibes carried home.', 'Have a love moment that still makes you blush? Be a Speaker.\r\nWant to listen, smile, and melt a little? Be a Listener.\r\n', 'Age 18+\r\nPasses are non-refundable\r\nLanguage: Tamil preferred\r\nRegister as Speaker or Listener. Speakers get first preference\r\nEvent photos will be shared. Videos only for official use.', '2026-01-26 14:57:54', 'aadhalaal-kadhal-seyveer', 'closed'),
(21, 'Your Comfort Movie - (Episode 21)', 499, '2026-02-22', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/57da6cf46092e21010b8fe3336d00ae7.png', 'assets/images/events/finished/640293e12ec2f142352839729c2a364d.png', 'Maybe it’s that one movie you’ve watched 27 times and still won’t skip a single scene.\r\nMaybe it’s the one you play when it rains, when you’re sick, when you miss someone, or when the world feels a little too much.\r\nMaybe you already know the dialogues, the bgm, the exact second that scene will make you smile.\r\n\r\nMaybe you make tea before it starts.\r\nMaybe you sit in the same corner of the sofa.\r\nMaybe you rewind your favourite scene “just once more.”\r\nMaybe you message that one friend, “dei, I’m watching this again.”\r\n\r\nAnd somehow, that movie becomes more than a movie.\r\nIt becomes your safe place.\r\nYour reset button.\r\nYour small pocket of peace.\r\n\r\nYour Comfort Movie – Chapter 2 is an evening of those warm little rituals.\r\nOf familiar scenes, comfort rewatches, and the simple joy of pressing play on something that feels like home.\r\n\r\n', 'Because comfort movies are never just movies.\r\n⁠Because someone else out there also cries at the same scene.', 'Tea in hand, smiles all around.\r\n⁠Stories about the movies we run back to again and again.\r\n⁠5 to 7 minutes per story. Simple, sweet, and full of heart.\r\n⁠Photos clicked, comfort carried home.', 'Have a comfort movie that feels like therapy? Be a Speaker.\r\n⁠Want to sit back, listen, and nod like “yes yes, that’s exactly me”? Be a Listener.', 'Age 18+\r\n⁠Passes are non refundable\r\n⁠Language: Tamil preferred\r\n⁠Register as Speaker or Listener. Speakers get first preference.\r\nEvent photos will be shared. Videos only for official use and not shared personally.', '2026-02-13 15:38:07', 'your-comfort-movie-episode-21', 'closed'),
(22, 'HER Story', 499, '2026-03-08', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/f73619e975898f58ae557be02c7b48ed.png', 'assets/images/events/finished/09e366bc976e036a4892633c0e6cf0ef.png', 'Maybe it’s your amma — the woman whose love held the house together.\r\n\r\nMaybe it’s your friend — who stood by you when life fell apart.\r\nMaybe it’s your teacher, sister, paati, mentor — the one who changed your life without even trying.\r\nMaybe you remember her words exactly — the ones that still guide you.\r\n\r\nMaybe you can picture that one moment — when she made you feel safe, brave, seen.\r\nMaybe her story is the reason you are who you are today.\r\n', 'Because HER Story is never just a story — it’s a life you carry.\r\nBecause someone out there also has that one woman who changed everything.\r\nBecause remembering her out loud is a kind of gratitude.', '⁠Tea in hand, smiles all around.\r\n⁠Stories about the woman you love and Admire.\r\n⁠5 to 7 minutes per story. Simple, sweet, and full of heart.\r\n⁠Photos clicked, comfort carried home.', 'Have a woman in your life whose story deserves to be told? Be a Speaker.\r\nWant to sit back, listen, and think “yes… I know exactly what that feels like”? Be a Listener.', 'Age 18+\r\n⁠Passes are non refundable\r\n⁠Language: Tamil preferred\r\n⁠Register as Speaker or Listener. Speakers get first preference.\r\nEvent photos will be shared. Videos only for official use and not shared personally.', '2026-02-27 13:00:00', 'her-story', 'closed'),
(23, 'Jannal Oram', 499, '2026-03-28', 'Chitralaya Paint Studio, Sai Baba Colony, Coimbatore.', 'assets/images/events/sold-out/d8aaa244bb76029eb71b725ae87ed410.png', 'assets/images/events/finished/5cc3f02ae2137b61afbc6bc1ea56d0fb.png', 'Maybe it was a long bus ride home after school.<br>\r\nMaybe it was that one window seat you always fought for.<br>\r\nMaybe it was the wind on your face while an old Ilaiyaraaja song played somewhere in the background.<br><br>\r\n\r\nMaybe the road outside was moving fast, but inside you were lost in your own little world.<br><br>\r\n\r\nA passing streetlight.<br>\r\nA melody from the past.<br>\r\nA memory that suddenly comes alive.<br><br>\r\n\r\nJannal Oram is about those moments - <br>\r\nthe quiet comfort of sitting by the window, watching life pass by, with vintage songs and memories travelling with you.', 'Because some memories arrive only when a song plays.\r\nBecause everyone has that one bus ride, that one journey, that one song that takes them back.', '⁠Tea in hand, smiles all around.\r\nStories about the woman you love and Admire.\r\n⁠5 to 7 minutes per story. Simple, sweet, and full of heart.\r\n⁠Photos clicked, comfort carried home.', 'Have a story that began from a window seat and a song? Be a Speaker.\r\nWant to sit back, sip tea and travel through someone else’s memories? Be a Listener.', '⁠Age 18+\r\n⁠Passes are non refundable\r\n⁠Language: Tamil preferred\r\n⁠Register as Speaker or Listener. Speakers get first preference.\r\n⁠Event photos will be shared. Videos only for official use and not shared personally.', '2026-03-12 20:07:47', 'jannal-oram', 'closed'),
(24, 'One Song for your Love', 499, '2026-03-28', 'Chitralaya Paint Studio, Sai Baba Colony, Coimbatore.', 'assets/images/events/sold-out/ca76e8591c5541a1bd8b8b3055103f28.png', 'assets/images/events/finished/b541bbd2b8fdd9b0e25e64a1153bdf21.png', 'There’s always that one song. The one that takes you back to a moment, a person or a feeling. Maybe it’s the track you played too many times because your crush smiled that day. Maybe it’s the one that made every bus ride feel cinematic. Or maybe, it’s simply your song, the sound of love, excitement and everything warm in between.\r\n<br><br>\r\nOne Song for Your Love – Chapter 2 is an evening of nostalgia, laughter, and stories that hum along with music. It’s where memories meet melodies, and simple moments turn into beautiful storytelling. A celebration of love in all its forms!\r\n', 'Because music has a way of remembering us, even when we forget.\r\nBecause every song — old or new, carries a story waiting to be told.\r\nAnd because some evenings deserve to be filled with familiar tunes, good stories, and people who simply get it.', 'A cup of tea, a story of music and moments.\r\n⁠Honest voices, warm laughter, and that “I know this feeling” smile.\r\n⁠5–7 minutes per story — short enough to keep you hooked, long enough to make you feel.\r\n⁠Photos clicked, stories celebrated, and songs that stay.', 'Have a story behind a song? Join us as a Speaker and share your melody.\r\nLove hearing others’ stories? Be a Listener and soak in the nostalgia.\r\n⁠Some share. Some listen. Everyone feels.', 'Passes are non-refundable.\r\nAge Limit: 18+\r\n⁠Language: Tamil, preferably.\r\n⁠Please register as Speaker or Listener while booking.\r\n⁠Speakers get first preference to share (5–7 minutes each). Listeners may get a chance only if time permits.\r\n⁠Please be on time as latecomers may miss the essence of the session.\r\n⁠Event photos will be shared post-event.\r\n⁠Individual videos will not be shared. Videos are for official social media use only.', '2026-03-12 20:10:48', 'one-song-for-your-love', 'closed'),
(25, 'Kodai Vidumurai (Summer Holidays) ☕️', 499, '2026-05-17', 'Oru Tea Sapdalama Art Space, Adyar, Chennai', 'assets/images/events/sold-out/6f009b93a661b219d4471a9d5767f595.png', 'assets/images/events/finished/d9be00b0ec60a22d34d9d9741691731a.png', '⁠Maybe it’s your paati veedu — where time slowed down and love felt different.\r\n⁠Maybe it’s those school holidays — when the last bell meant freedom.\r\n⁠Maybe it’s that playground cricket — full-day matches, one bat, endless arguments, and “last over da!” fights.\r\n⁠Maybe you remember the ice vandi bell — running with coins in hand before it disappears.\r\n⁠Maybe it’s the taste of ilaneer, nungu, rasna — simple things that made summer complete.\r\nMaybe it’s those long, lazy afternoons — with nothing to do, yet everything to feel.\r\n⁠Maybe it’s the train journeys, the window seat breeze, the songs that still live in your head.\r\n⁠Maybe those summers are the reason life still feels a certain way inside you.\r\n', 'Because summer holidays were never just holidays — they were a feeling.\r\nBecause someone out there has lived a story just like yours.\r\nBecause saying it out loud brings those days back, even if just for a moment.', 'Come, relive your Kodai Vidumurai\r\nKodai Vidumurai is an evening of sun-soaked memories, தெரு memories, and timeless stories.\r\nOf cricket grounds, street corners, travel, food, and moments that made summer feel like a world of its own.\r\n', 'Because saying it out loud brings those days back, even if just for a moment.\r\nWant to sit back and feel every story like your own? Be a Listener.', '⁠Age 18+\r\nPasses are non refundable\r\nLanguage: Tamil preferred\r\nRegister as Speaker or Listener. Speakers get first preference.\r\nEvent photos will be shared. Videos only for official use and not shared personally.', '2026-05-10 11:00:43', 'kodai-vidumurai-summer-holidays', 'open');

-- --------------------------------------------------------

--
-- Table structure for table `event_coupons`
--

CREATE TABLE `event_coupons` (
  `id` int(11) NOT NULL,
  `coupon_code` varchar(100) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `discount_type` enum('Flat','percentage') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_tickets` int(11) DEFAULT NULL,
  `max_tickets` int(11) DEFAULT NULL,
  `max_usage_overall` int(11) DEFAULT NULL,
  `current_usage` int(11) DEFAULT 0,
  `description_line1` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_coupons`
--

INSERT INTO `event_coupons` (`id`, `coupon_code`, `event_id`, `discount_type`, `discount_value`, `min_tickets`, `max_tickets`, `max_usage_overall`, `current_usage`, `description_line1`, `status`, `created_at`) VALUES
(1, 'EARLYBIRD', 13, 'Flat', 50.00, 1, 1, 10, 87, 'FLAT ₹50 /- Per Pass', 1, '2025-07-10 13:54:36'),
(2, 'DIWALI20', 14, 'percentage', 20.00, 3, 10, NULL, 5, 'FLAT 20% OFF Per Pass', 0, '2025-07-10 13:54:36'),
(4, 'COMEBACK20', 15, 'percentage', 20.00, 3, 10, NULL, 15, 'FLAT 20% OFF for 3-10 Pass', 0, '2025-10-31 12:43:34'),
(5, 'DOUBLES', 16, 'percentage', 20.00, 1, 2, 10, 10, 'FLAT 20% OFF Per Pass', 1, '2025-11-10 14:35:23'),
(6, 'ONESONG30', 16, 'percentage', 30.00, 3, NULL, NULL, 18, 'FLAT 30% OFF Per Pass', 1, '2025-11-10 14:36:58'),
(7, 'EARLYBIRD', 17, 'Flat', 50.00, 1, 2, 10, 76, 'For FIRST 10 Pass', 1, '2025-11-28 11:29:03'),
(8, 'TRAVEL20', 17, 'percentage', 20.00, 3, 15, NULL, 3, 'For 3 - 15 Pass', 1, '2025-11-28 11:29:03'),
(9, 'EARLYBIRD', 18, 'Flat', 100.00, 1, 2, 34, 66, 'Flat ₹100 OFF', 1, '2025-12-15 13:13:46'),
(10, 'COUPLE', 18, 'Flat', 299.00, 2, 2, NULL, 2, 'Flat ₹299 OFF', 1, '2025-12-15 13:13:46'),
(11, 'GROUP20', 18, 'percentage', 20.00, 4, 30, NULL, 2, 'Flat 20% OFF', 1, '2025-12-15 13:13:46'),
(12, 'SPOT799', 18, 'Flat', 200.00, 1, 30, 16, 16, 'Flat ₹200 OFF', 1, '2025-12-15 13:13:46'),
(13, 'EARLYBIRD', 19, 'Flat', 50.00, 1, 2, 15, 55, 'FLAT ₹50 /- Per Pass', 1, '2026-01-03 12:41:32'),
(14, 'FDFS20', 19, 'percentage', 20.00, 3, 30, NULL, 1, 'FLAT 20% OFF Per Pass', 1, '2026-01-03 12:41:32'),
(15, 'EARLYBIRD', 20, 'Flat', 50.00, 1, 2, 10, 40, 'For FIRST 10 Pass', 1, '2026-01-26 18:57:54'),
(16, 'LOVE20', 20, 'percentage', 20.00, 3, 35, NULL, 2, 'Flat 20% OFF', 1, '2026-01-26 18:57:54'),
(17, 'EARLYBIRD', 21, 'Flat', 50.00, 1, 2, 15, 30, 'For FIRST 10 Pass', 1, '2026-02-13 22:38:07'),
(18, 'MOVIE20', 21, 'percentage', 20.00, 3, 35, NULL, 2, 'Flat 20% OFF', 1, '2026-02-13 22:38:07'),
(20, 'HER10', 22, 'percentage', 10.00, 3, 35, NULL, 2, 'Flat 10% OFF', 1, '2026-02-27 23:16:22'),
(21, 'EARLYBIRD', 22, 'Flat', 50.00, 1, 2, 10, 25, 'For FIRST 10 Pass', 1, '2026-02-28 13:06:35'),
(22, 'EARLYBIRD', 25, 'Flat', 50.00, 1, 2, 15, 15, 'For FIRST 15 Pass', 1, '2026-05-11 14:10:56'),
(23, 'KODAI10', 25, 'percentage', 10.00, 3, 30, NULL, 0, 'Flat 10% OFF', 1, '2026-05-11 14:10:56');

-- --------------------------------------------------------

--
-- Table structure for table `event_galleries`
--

CREATE TABLE `event_galleries` (
  `id` int(11) NOT NULL,
  `event_title` varchar(255) NOT NULL,
  `gallery_url` text NOT NULL,
  `event_id` int(11) NOT NULL,
  `status` tinyint(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_galleries`
--

INSERT INTO `event_galleries` (`id`, `event_title`, `gallery_url`, `event_id`, `status`) VALUES
(1, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/1.jpg', 10, 1),
(2, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/2.jpg', 10, 1),
(3, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/3.jpg', 10, 1),
(4, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/4.jpg', 10, 1),
(5, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/5.jpg', 10, 1),
(6, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/6.jpg', 10, 1),
(7, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/7.jpg', 10, 1),
(8, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/8.jpg', 10, 1),
(9, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/9.jpg', 10, 1),
(10, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/10.jpg', 10, 1),
(11, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/11.jpg', 10, 1),
(12, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/12.jpg', 10, 1),
(13, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/13.jpg', 10, 1),
(14, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/14.jpg', 10, 1),
(15, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/15.jpg', 10, 1),
(16, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/16.jpg', 10, 1),
(17, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/17.jpg', 10, 1),
(18, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/18.jpg', 10, 1),
(19, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/19.jpg', 10, 1),
(20, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/20.jpg', 10, 1),
(21, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/21.jpg', 10, 1),
(22, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/22.jpg', 10, 1),
(23, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/23.jpg', 10, 1),
(24, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/24.jpg', 10, 1),
(25, 'oor-thiruvizha', 'assets/images/gallery/oor-thiruvizha/25.jpg', 10, 1),
(26, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/1.jpg', 9, 1),
(27, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/2.jpg', 9, 1),
(28, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/3.jpg', 9, 1),
(29, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/4.jpg', 9, 1),
(30, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/5.jpg', 9, 1),
(31, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/6.jpg', 9, 1),
(32, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/7.jpg', 9, 1),
(33, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/8.jpg', 9, 1),
(34, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/9.jpg', 9, 1),
(35, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/10.jpg', 9, 1),
(36, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/11.jpg', 9, 1),
(37, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/12.jpg', 9, 1),
(38, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/13.jpg', 9, 1),
(39, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/14.jpg', 9, 1),
(40, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/15.jpg', 9, 1),
(41, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/16.jpg', 9, 1),
(42, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/17.jpg', 9, 1),
(43, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/18.jpg', 9, 1),
(44, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/19.jpg', 9, 1),
(45, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/20.jpg', 9, 1),
(46, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/21.jpg', 9, 1),
(47, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/22.jpg', 9, 1),
(48, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/23.jpg', 9, 1),
(49, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/24.jpg', 9, 1),
(50, 'your-comfort-movie', 'assets/images/gallery/your-comfort-movie/25.jpg', 9, 1),
(51, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/1.jpg', 8, 1),
(52, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/2.jpg', 8, 1),
(53, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/3.jpg', 8, 1),
(54, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/4.jpg', 8, 1),
(55, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/5.jpg', 8, 1),
(56, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/6.jpg', 8, 1),
(57, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/7.jpg', 8, 1),
(58, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/8.jpg', 8, 1),
(59, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/9.jpg', 8, 1),
(60, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/10.jpg', 8, 1),
(61, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/11.jpg', 8, 1),
(62, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/12.jpg', 8, 1),
(63, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/13.jpg', 8, 1),
(64, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/14.jpg', 8, 1),
(65, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/15.jpg', 8, 1),
(66, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/16.jpg', 8, 1),
(67, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/17.jpg', 8, 1),
(68, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/18.jpg', 8, 1),
(69, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/19.jpg', 8, 1),
(70, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/20.jpg', 8, 1),
(71, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/21.jpg', 8, 1),
(72, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/22.jpg', 8, 1),
(73, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/23.jpg', 8, 1),
(74, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/24.jpg', 8, 1),
(75, 'thala-for-a-reason', 'assets/images/gallery/thala-for-a-reason/25.jpg', 8, 1),
(76, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/1.jpg', 7, 1),
(77, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/2.jpg', 7, 1),
(78, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/3.jpg', 7, 1),
(79, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/4.jpg', 7, 1),
(80, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/5.jpg', 7, 1),
(81, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/6.jpg', 7, 1),
(82, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/7.jpg', 7, 1),
(83, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/8.jpg', 7, 1),
(84, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/9.jpg', 7, 1),
(85, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/10.jpg', 7, 1),
(86, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/11.jpg', 7, 1),
(87, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/12.jpg', 7, 1),
(88, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/13.jpg', 7, 1),
(89, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/14.jpg', 7, 1),
(90, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/15.jpg', 7, 1),
(91, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/16.jpg', 7, 1),
(92, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/17.jpg', 7, 1),
(93, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/18.jpg', 7, 1),
(94, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/19.jpg', 7, 1),
(95, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/20.jpg', 7, 1),
(96, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/21.jpg', 7, 1),
(97, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/22.jpg', 7, 1),
(98, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/23.jpg', 7, 1),
(99, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/24.jpg', 7, 1),
(100, 'who-is-your-parthaa', 'assets/images/gallery/who-is-your-parthaa/25.jpg', 7, 1),
(101, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/1.jpg', 11, 1),
(102, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/2.jpg', 11, 1),
(103, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/3.jpg', 11, 1),
(104, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/4.jpg', 11, 1),
(105, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/5.jpg', 11, 1),
(106, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/6.jpg', 11, 1),
(107, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/7.jpg', 11, 1),
(108, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/8.jpg', 11, 1),
(109, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/9.jpg', 11, 1),
(110, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/10.jpg', 11, 1),
(111, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/11.jpg', 11, 1),
(112, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/12.jpg', 11, 1),
(113, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/13.jpg', 11, 1),
(114, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/14.jpg', 11, 1),
(115, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/15.jpg', 11, 1),
(116, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/16.jpg', 11, 1),
(117, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/17.jpg', 11, 1),
(118, 'love-and-love-only', 'assets/images/gallery/love-and-love-only/18.jpg', 11, 1),
(119, 'paasa-malare', 'assets/images/gallery/paasa-malare/1.jpg', 12, 1),
(120, 'paasa-malare', 'assets/images/gallery/paasa-malare/2.jpg', 12, 1),
(121, 'paasa-malare', 'assets/images/gallery/paasa-malare/3.jpg', 12, 1),
(122, 'paasa-malare', 'assets/images/gallery/paasa-malare/4.jpg', 12, 1),
(123, 'paasa-malare', 'assets/images/gallery/paasa-malare/5.jpg', 12, 1),
(124, 'paasa-malare', 'assets/images/gallery/paasa-malare/6.jpg', 12, 1),
(125, 'paasa-malare', 'assets/images/gallery/paasa-malare/7.jpg', 12, 1),
(126, 'paasa-malare', 'assets/images/gallery/paasa-malare/8.jpg', 12, 1),
(127, 'paasa-malare', 'assets/images/gallery/paasa-malare/9.jpg', 12, 1),
(128, 'paasa-malare', 'assets/images/gallery/paasa-malare/10.jpg', 12, 1),
(129, 'paasa-malare', 'assets/images/gallery/paasa-malare/11.jpg', 12, 1),
(130, 'paasa-malare', 'assets/images/gallery/paasa-malare/12.jpg', 12, 1),
(131, 'paasa-malare', 'assets/images/gallery/paasa-malare/13.jpg', 12, 1),
(132, 'paasa-malare', 'assets/images/gallery/paasa-malare/14.jpg', 12, 1),
(133, 'paasa-malare', 'assets/images/gallery/paasa-malare/15.jpg', 12, 1),
(134, 'back-to-school', 'assets/images/gallery/back-to-school/1.jpg', 13, 1),
(135, 'back-to-school', 'assets/images/gallery/back-to-school/2.jpg', 13, 1),
(136, 'back-to-school', 'assets/images/gallery/back-to-school/3.jpg', 13, 1),
(137, 'back-to-school', 'assets/images/gallery/back-to-school/4.jpg', 13, 1),
(138, 'back-to-school', 'assets/images/gallery/back-to-school/5.jpg', 13, 1),
(139, 'back-to-school', 'assets/images/gallery/back-to-school/6.jpg', 13, 1),
(140, 'back-to-school', 'assets/images/gallery/back-to-school/7.jpg', 13, 1),
(141, 'back-to-school', 'assets/images/gallery/back-to-school/8.jpg', 13, 1),
(142, 'back-to-school', 'assets/images/gallery/back-to-school/9.jpg', 13, 1),
(143, 'back-to-school', 'assets/images/gallery/back-to-school/10.jpg', 13, 1),
(144, 'back-to-school', 'assets/images/gallery/back-to-school/11.jpg', 13, 1),
(145, 'back-to-school', 'assets/images/gallery/back-to-school/12.jpg', 13, 1),
(146, 'back-to-school', 'assets/images/gallery/back-to-school/13.jpg', 13, 1),
(147, 'back-to-school', 'assets/images/gallery/back-to-school/14.jpg', 13, 1),
(148, 'back-to-school', 'assets/images/gallery/back-to-school/15.jpg', 13, 1),
(149, 'diwali-memories', 'assets/images/gallery/diwali-memories/1.jpg', 14, 1),
(150, 'diwali-memories', 'assets/images/gallery/diwali-memories/2.jpg', 14, 1),
(151, 'diwali-memories', 'assets/images/gallery/diwali-memories/3.jpg', 14, 1),
(152, 'diwali-memories', 'assets/images/gallery/diwali-memories/4.jpg', 14, 1),
(153, 'diwali-memories', 'assets/images/gallery/diwali-memories/5.jpg', 14, 1),
(154, 'diwali-memories', 'assets/images/gallery/diwali-memories/6.jpg', 14, 1),
(155, 'diwali-memories', 'assets/images/gallery/diwali-memories/7.jpg', 14, 1),
(156, 'diwali-memories', 'assets/images/gallery/diwali-memories/8.jpg', 14, 1),
(157, 'diwali-memories', 'assets/images/gallery/diwali-memories/9.jpg', 14, 1),
(158, 'diwali-memories', 'assets/images/gallery/diwali-memories/10.jpg', 14, 1),
(159, 'diwali-memories', 'assets/images/gallery/diwali-memories/11.jpg', 14, 1),
(160, 'diwali-memories', 'assets/images/gallery/diwali-memories/12.jpg', 14, 1),
(161, 'diwali-memories', 'assets/images/gallery/diwali-memories/13.jpg', 14, 1),
(162, 'diwali-memories', 'assets/images/gallery/diwali-memories/14.jpg', 14, 1),
(163, 'diwali-memories', 'assets/images/gallery/diwali-memories/15.jpg', 14, 1),
(164, 'interval-block', 'assets/images/gallery/interval-block/1.jpg', 15, 1),
(165, 'interval-block', 'assets/images/gallery/interval-block/2.jpg', 15, 1),
(166, 'interval-block', 'assets/images/gallery/interval-block/3.jpg', 15, 1),
(167, 'interval-block', 'assets/images/gallery/interval-block/4.jpg', 15, 1),
(168, 'interval-block', 'assets/images/gallery/interval-block/5.jpg', 15, 1),
(169, 'interval-block', 'assets/images/gallery/interval-block/6.jpg', 15, 1),
(170, 'interval-block', 'assets/images/gallery/interval-block/7.jpg', 15, 1),
(171, 'interval-block', 'assets/images/gallery/interval-block/8.jpg', 15, 1),
(172, 'interval-block', 'assets/images/gallery/interval-block/9.jpg', 15, 1),
(173, 'interval-block', 'assets/images/gallery/interval-block/10.jpg', 15, 1),
(174, 'interval-block', 'assets/images/gallery/interval-block/11.jpg', 15, 1),
(175, 'interval-block', 'assets/images/gallery/interval-block/12.jpg', 15, 1),
(176, 'interval-block', 'assets/images/gallery/interval-block/13.jpg', 15, 1),
(177, 'interval-block', 'assets/images/gallery/interval-block/14.jpg', 15, 1),
(178, 'interval-block', 'assets/images/gallery/interval-block/15.jpg', 15, 1);

-- --------------------------------------------------------

--
-- Table structure for table `event_slots`
--

CREATE TABLE `event_slots` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `slot_name` varchar(100) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `max_capacity` int(11) DEFAULT NULL,
  `tickets_sold_in_slot` int(11) DEFAULT NULL,
  `event_img` text DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_slots`
--

INSERT INTO `event_slots` (`id`, `event_id`, `slot_name`, `start_time`, `end_time`, `max_capacity`, `tickets_sold_in_slot`, `event_img`, `slug`, `status`, `created_at`) VALUES
(1, 13, 'Slot 1', '16:30:00', '18:00:00', 20, 20, 'assets/images/events/slots/13-01.png', 'slot-1', 1, '2025-09-04 13:45:08'),
(2, 13, 'Slot 2', '19:00:00', '21:00:00', 21, 21, 'assets/images/events/slots/13-02.png', 'slot-2', 1, '2025-09-09 17:43:14'),
(3, 14, 'Slot 1', '16:00:00', '18:00:00', 24, 19, 'assets/images/events/slots/14-01.png', 'slot-1', 1, '2025-10-01 17:29:50'),
(4, 14, 'Slot 2', '19:00:00', '21:00:00', 9, 9, 'assets/images/events/slots/14-02.png', 'slot-2', 1, '2025-10-03 22:28:19'),
(5, 15, 'Slot 1', '16:30:00', '19:30:00', 36, 36, 'assets/images/events/slots/15.png', 'slot-1', 1, '2025-10-31 11:44:35'),
(6, 16, 'Slot 1', '16:30:00', '19:30:00', 38, 38, 'assets/images/events/slots/16.png', 'slot-1', 1, '2025-11-10 13:31:21'),
(7, 17, 'Slot 1', '16:30:00', '19:30:00', 37, 37, 'assets/images/events/slots/ee311742ee6d6d8d786f2204c1156c2d.png', 'slot-1', 1, '2025-11-28 11:29:03'),
(8, 18, 'OTS Night', '18:00:00', '22:30:00', 34, 34, 'assets/images/events/slots/06e153f7ea84274ecbe1e9f4036d9d6e.png', 'ots-night', 1, '2025-12-15 13:13:46'),
(9, 19, 'FDFS', '16:30:00', '18:30:00', 35, 35, 'assets/images/events/slots/3f830d141b214ff741b335619fdaa29d.png', 'fdfs', 1, '2026-01-03 12:41:32'),
(10, 20, 'Slot 1', '16:30:00', '19:30:00', 37, 37, 'assets/images/events/slots/6ea91f99fbe2bae271f065b31c353e0a.png', 'slot-1', 1, '2026-01-26 18:57:54'),
(11, 21, 'Slot 1', '16:30:00', '19:00:00', 40, 40, 'assets/images/events/slots/dc0d7057ab0c7c46162d4f917e042291.png', 'slot-1', 1, '2026-02-13 22:38:07'),
(12, 22, 'Slot 1', '16:30:00', '19:30:00', 39, 39, 'assets/images/events/slots/01739472998bbddce8c8608bf58d15c2.png', 'slot-1', 1, '2026-02-27 23:16:22'),
(13, 23, 'Episode 24', '18:00:00', '20:30:00', 30, 27, 'assets/images/events/slots/b76c76209fd3304c2c704421a5e161a6.png', 'episode-24', 1, '2026-03-13 20:07:47'),
(14, 24, 'Episode 23', '15:00:00', '17:30:00', 35, 33, 'assets/images/events/slots/7cb559fed364fcd5a6f768e8dd601b74.png', 'episode-23', 1, '2026-03-13 20:10:48'),
(15, 25, 'Episode 25', '16:30:00', '19:30:00', 24, 24, 'assets/images/events/slots/d35e299f2887809b1ce60a2d8549de8b.png', 'episode-25', 1, '2026-05-11 11:00:43');

-- --------------------------------------------------------

--
-- Table structure for table `member_payments`
--

CREATE TABLE `member_payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `temp_member_id` int(11) NOT NULL,
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `razorpay_payment_id` varchar(100) DEFAULT NULL,
  `razorpay_signature` varchar(255) NOT NULL,
  `amount` int(11) DEFAULT NULL,
  `amount_rupees` decimal(10,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `status` enum('created','paid','failed') DEFAULT 'created',
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_payments`
--

INSERT INTO `member_payments` (`id`, `user_id`, `temp_member_id`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `amount`, `amount_rupees`, `currency`, `status`, `payload`, `created_at`) VALUES
(0, 116, 2, 'order_S8EutuzcIbuDpp', 'pay_S8Ey70rpRNYqrC', 'd606777f785bdc397231168d34600ef86ddfed8a8115fd865c15a485b8fcd755', 500000, 5000.00, 'INR', 'paid', '{\"account_id\":\"acc_RCFiOXIKG6eqyn\",\"contains\":[\"payment\"],\"created_at\":1769372282,\"entity\":\"event\",\"event\":\"payment.captured\",\"payload\":{\"payment\":{\"entity\":{\"acquirer_data\":{\"auth_code\":\"435804\",\"rrn\":\"602520305277\"},\"amount\":500000,\"amount_refunded\":0,\"amount_transferred\":0,\"bank\":null,\"base_amount\":500000,\"captured\":true,\"card\":{\"emi\":false,\"entity\":\"card\",\"id\":\"card_S8Ey70rpRNYqrC\",\"iin\":\"999999\",\"international\":false,\"issuer\":\"INDB\",\"last4\":\"3303\",\"name\":\"\",\"network\":\"Visa\",\"sub_type\":\"consumer\",\"type\":\"credit\"},\"card_id\":\"card_S8Ey70rpRNYqrC\",\"contact\":\"+919941497372\",\"created_at\":1769372261,\"currency\":\"INR\",\"description\":\"Membership Registration\",\"email\":\"void@razorpay.com\",\"entity\":\"payment\",\"error_code\":null,\"error_description\":null,\"error_reason\":null,\"error_source\":null,\"error_step\":null,\"fee\":11800,\"id\":\"pay_S8Ey70rpRNYqrC\",\"international\":false,\"invoice_id\":null,\"method\":\"card\",\"notes\":{\"temp_member_id\":2},\"order_id\":\"order_S8EutuzcIbuDpp\",\"refund_status\":null,\"status\":\"captured\",\"tax\":1800,\"vpa\":null,\"wallet\":null}}}}', '2026-01-26 01:48:02'),
(0, 19, 4, 'order_S8RKz85Mzh7bsk', 'pay_S8RLBD13s64V0b', '46751b5edf6b0f20d3c64c3f3c835f5406cda406744e6d80e1e37a2f2867c8c4', 500000, 5000.00, 'INR', 'paid', '{\"account_id\":\"acc_RCFiOXIKG6eqyn\",\"contains\":[\"payment\"],\"created_at\":1769415851,\"entity\":\"event\",\"event\":\"payment.captured\",\"payload\":{\"payment\":{\"entity\":{\"acquirer_data\":{\"rrn\":\"117714992304\"},\"amount\":500000,\"amount_refunded\":0,\"amount_transferred\":0,\"bank\":null,\"base_amount\":500000,\"captured\":true,\"card_id\":null,\"contact\":\"+918056034574\",\"created_at\":1769415830,\"currency\":\"INR\",\"description\":\"Membership Registration\",\"email\":\"shakthi3014@gmail.com\",\"entity\":\"payment\",\"error_code\":null,\"error_description\":null,\"error_reason\":null,\"error_source\":null,\"error_step\":null,\"fee\":11800,\"id\":\"pay_S8RLBD13s64V0b\",\"international\":false,\"invoice_id\":null,\"method\":\"upi\",\"notes\":{\"temp_member_id\":4},\"order_id\":\"order_S8RKz85Mzh7bsk\",\"provider\":null,\"refund_status\":null,\"reward\":null,\"status\":\"captured\",\"tax\":1800,\"upi\":{\"flow\":\"intent\",\"payer_account_type\":\"bank_account\",\"vpa\":\"mashaallahjafar@okhdfcbank\"},\"vpa\":\"mashaallahjafar@okhdfcbank\",\"wallet\":null}}}}', '2026-01-26 13:54:12'),
(0, 107, 5, 'order_S8RTkitYq9qeT9', 'pay_S8RWWKNlqf7cLz', '4caa7493fbaac73fb69e77112f5b3b65c7f033bf5c7c340a8cb2299c659e7503', 500000, 5000.00, 'INR', 'paid', '{\"account_id\":\"acc_RCFiOXIKG6eqyn\",\"contains\":[\"payment\"],\"created_at\":1769416486,\"entity\":\"event\",\"event\":\"payment.captured\",\"payload\":{\"payment\":{\"entity\":{\"acquirer_data\":{\"auth_code\":\"861228\",\"rrn\":\"602608412966\"},\"amount\":500000,\"amount_refunded\":0,\"amount_transferred\":0,\"bank\":null,\"base_amount\":500000,\"captured\":true,\"card\":{\"emi\":false,\"entity\":\"card\",\"id\":\"card_S8RWWKNlqf7cLz\",\"iin\":\"999999\",\"international\":false,\"issuer\":\"ICIC\",\"last4\":\"8003\",\"name\":\"\",\"network\":\"Visa\",\"sub_type\":\"consumer\",\"type\":\"credit\"},\"card_id\":\"card_S8RWWKNlqf7cLz\",\"contact\":\"+919381383902\",\"created_at\":1769416474,\"currency\":\"INR\",\"description\":\"Membership Registration\",\"email\":\"kothai.sugi@gmail.com\",\"entity\":\"payment\",\"error_code\":null,\"error_description\":null,\"error_reason\":null,\"error_source\":null,\"error_step\":null,\"fee\":11800,\"id\":\"pay_S8RWWKNlqf7cLz\",\"international\":false,\"invoice_id\":null,\"method\":\"card\",\"notes\":{\"temp_member_id\":5},\"order_id\":\"order_S8RTkitYq9qeT9\",\"refund_status\":null,\"status\":\"captured\",\"tax\":1800,\"token_id\":\"token_S8RWhYPub8siKj\",\"vpa\":null,\"wallet\":null}}}}', '2026-01-26 14:04:46');

-- --------------------------------------------------------

--
-- Table structure for table `news_and_articles`
--

CREATE TABLE `news_and_articles` (
  `id` int(11) NOT NULL,
  `type` enum('news','article') NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `external_url` varchar(255) DEFAULT NULL,
  `published_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_and_articles`
--

INSERT INTO `news_and_articles` (`id`, `type`, `title`, `image_url`, `external_url`, `published_date`, `created_at`) VALUES
(1, 'news', 'Newspaper AD @ THE HINDU', 'assets/images/news-and-articles/news-1.jpg', NULL, '2025-04-24', '2025-07-10 11:45:50'),
(2, 'news', 'Newspaper AD @ THE HINDU', 'assets/images/news-and-articles/news-2.jpg', NULL, '2025-02-06', '2025-07-10 11:45:50'),
(3, 'article', 'From folklore to feelings: Rise of personal storytelling spaces in Chennai', 'assets/images/news-and-articles/article-1.jpg', 'https://www.dtnext.in/news/chennai/from-folklore-to-feelings-rise-of-personal-storytelling-spaces-in-chennai-831845', '2025-04-29', '2025-07-10 11:45:50');

-- --------------------------------------------------------

--
-- Table structure for table `ots_2026_calendar`
--

CREATE TABLE `ots_2026_calendar` (
  `id` int(11) NOT NULL,
  `episode` varchar(20) NOT NULL,
  `event_date` varchar(50) NOT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `event_type` varchar(50) NOT NULL,
  `day` varchar(20) NOT NULL,
  `booking_link` text DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ots_2026_calendar`
--

INSERT INTO `ots_2026_calendar` (`id`, `episode`, `event_date`, `topic`, `event_type`, `day`, `booking_link`, `status`) VALUES
(1, 'Episode 20', 'February 8', 'Aadhalaal Kadhal Seyveer!', 'OTS', 'Sunday', 'https://www.oruteasapdalama.com/booking/aadhalaal-kadhal-seyveer/slot-1', 0),
(2, 'Episode 21', 'February 22', 'COMFORT MOVIE - CHAPTER 2', 'OTS Repeat', 'Sunday', '', 0),
(3, 'Episode 22', 'March 8', 'HER STORY', 'OTS', 'Sunday', '', 0),
(4, 'Episode 23', 'March 28', 'ONE SONG FOR YOUR LOVE', 'OTS Repeat', 'Saturday', '', 0),
(5, 'Episode 24', 'March 28', 'JANNAL ORAM', 'OTS', 'Saturday', '', 0),
(6, 'Episode 25', 'April 19', '', 'OTS', 'Sunday', '', 1),
(7, 'Episode 26', 'May 9', NULL, 'OTS', 'Saturday', NULL, 1),
(8, 'Episode 27', 'May 17', 'Interval Block - Your Comeback moments', 'OTS Repeat', 'Sunday', NULL, 1),
(9, 'Episode 28', 'June 13', NULL, 'OTS', 'Saturday', NULL, 1),
(10, 'Episode 29', 'June 21', 'Love & Love Only', 'OTS Repeat', 'Sunday', '', 1),
(11, 'Episode 30', 'July 11', NULL, 'OTS', 'Saturday', NULL, 1),
(12, 'Episode 31', 'July 19', NULL, 'OTS Repeat', 'Sunday', NULL, 1),
(13, 'Episode 32', 'August 8', NULL, 'OTS', 'Saturday', NULL, 1),
(14, 'Episode 33', 'August 16', NULL, 'OTS Repeat', 'Sunday', NULL, 1),
(15, 'Episode 34', 'September 6', NULL, 'OTS', 'Sunday', NULL, 1),
(16, 'Episode 35', 'September 20', NULL, 'OTS Repeat', 'Sunday', NULL, 1),
(17, 'Episode 36', 'October 10', NULL, 'OTS', 'Saturday', NULL, 1),
(18, 'Episode 37', 'October 25', NULL, 'OTS Repeat', 'Sunday', NULL, 1),
(19, 'Episode 38', 'November 14', NULL, 'OTS', 'Saturday', NULL, 1),
(20, 'Episode 39', 'November 22', NULL, 'OTS Repeat', 'Sunday', NULL, 1),
(21, 'Episode 40', 'December 12', NULL, 'OTS', 'Saturday', NULL, 1),
(22, 'Episode 41', 'December 26', '', 'OTS Night', 'Saturday', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `preference` enum('speaker','listener') NOT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `photo_consent` varchar(5) DEFAULT NULL,
  `video_consent` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`id`, `booking_id`, `name`, `email`, `phone`, `preference`, `instagram`, `photo_consent`, `video_consent`) VALUES
(1, 1, 'GOMATHY B', 'gomathyb4@gmail.com', '9176568570', 'speaker', NULL, NULL, NULL),
(2, 1, 'GOMATHY B', 'gomathyb4@gmail.com', '9176568570', 'speaker', NULL, NULL, NULL),
(3, 2, 'Bhavish', 'iambhavishk@gmail.com', '9600317056', 'listener', NULL, NULL, NULL),
(4, 3, 'Afreen Salma', 'afreensalma07@gmail.com', '9566151390', 'speaker', NULL, NULL, NULL),
(5, 4, 'Lavanya Kannan', 'lavanyakannan977@gmail.com', '7708169577', 'speaker', NULL, NULL, NULL),
(6, 5, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', 'speaker', NULL, NULL, NULL),
(7, 6, 'Lekshmi', 'subathraacademic@gmail.com', '9072222280', 'speaker', NULL, NULL, NULL),
(8, 6, 'Akash', 'vakashv148@gmail.com', '8015136199', 'listener', NULL, NULL, NULL),
(9, 6, 'Suhash', 'suhashvenkatesan1011@gmail.com', '9489447743', 'listener', NULL, NULL, NULL),
(10, 7, 'Sugumari Varun', 'ssugusakthi3@gmail.com', '9629850967', 'speaker', NULL, NULL, NULL),
(11, 8, 'Maheswari', 'mahejay24@gmail.com', '8610051176', 'speaker', NULL, NULL, NULL),
(12, 9, 'Vidhya srinivasan', 'vidhyasrinivasanbba@gmail.com', '9600410746', 'listener', NULL, NULL, NULL),
(13, 10, 'Laxmipritha M', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(14, 10, 'Niranjana R', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(15, 11, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'listener', NULL, NULL, NULL),
(16, 11, 'Shruthi S', 'shruthisudha2906@gmail.com', '9445557212', 'speaker', NULL, NULL, NULL),
(17, 11, 'Arun Sarathy', 'krishvenkatsv@gmail.com', '8870484087', 'listener', NULL, NULL, NULL),
(18, 12, 'Shalini', 'subhishalini@gmail.com', '9600153103', 'speaker', NULL, NULL, NULL),
(19, 13, 'Punithavalli', 'kpvalli93@gmail.com', '9940826674', 'speaker', NULL, NULL, NULL),
(20, 13, 'Vinod Kumar', 'kpvalli93@gmail.com', '9940826674', 'speaker', NULL, NULL, NULL),
(21, 14, 'Vigneshwaran', 'a.vigneshwaran03@gmail.com', '8939093259', 'listener', NULL, NULL, NULL),
(22, 15, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'speaker', NULL, NULL, NULL),
(23, 16, 'Dharsana V', 'dharsana.v04@gmail.com', '9994707288', 'speaker', NULL, NULL, NULL),
(24, 17, 'Praveen kumar', 'Praveen71989@gmail.com', '9003645144', 'listener', NULL, NULL, NULL),
(25, 18, 'Kathir Prasanna', 'saransara789@gmail.com', '9788746932', 'listener', NULL, NULL, NULL),
(26, 19, 'Jenitaniya', 'jenitaniya1999@gmail.com', '8668034165', 'listener', NULL, NULL, NULL),
(27, 20, 'Kanimozhi sarvaratchagan', 'kaniratchagan@gmail.com', '9600173053', 'listener', NULL, NULL, NULL),
(28, 21, 'Ram', 'ramasamykailash@gmail.com', '9445610500', 'speaker', NULL, NULL, NULL),
(29, 22, 'Nazren Sam Roy', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', NULL, NULL, NULL),
(30, 23, 'Madhumathi. H', 'madhumathi.meetings@gmail.com', '9962172724', 'speaker', NULL, NULL, NULL),
(31, 24, 'Chandrasekar', 'chandrasekarsoundarajan@gmail.com', '9790808680', 'speaker', NULL, NULL, NULL),
(32, 25, 'Karthick', 'sr.karti@gmail.com', '9944365142', 'listener', NULL, NULL, NULL),
(33, 25, 'Radhikha', 'sr.karti@gmail.com', '8838078585', 'listener', NULL, NULL, NULL),
(34, 26, 'Sowmya Mathialagan', 'sowmyamathi28@gmail.com', '9884750042', 'listener', NULL, NULL, NULL),
(35, 27, 'Avinash', 'avinashanbu@gmail.com', '9952952637', 'listener', NULL, NULL, NULL),
(36, 28, 'Vijji', 'jovitchi07@gmail.com', '9840844484', 'speaker', NULL, NULL, NULL),
(37, 29, 'Sai Prasanna', 'vspvenky7@gmail.com', '6380519016', 'listener', NULL, NULL, NULL),
(38, 30, 'Karthikeyan Maddy', 'seemaasizzler@gmail.com', '8012299932', 'listener', NULL, NULL, NULL),
(39, 31, 'Sneha', 'text4sneha@gmail.com', '7904614464', 'listener', NULL, NULL, NULL),
(40, 32, 'Gaspar Silva', 'gaspar_silva2004@yahoo.com', '8342848393', 'listener', NULL, NULL, NULL),
(41, 32, 'Daisy Silva', 'daisysilva4@yahoo.com', '9444771526', 'listener', NULL, NULL, NULL),
(42, 33, 'Sugumari Varun', 'ssugusakthi3@gmail.com', '9629850967', 'speaker', NULL, NULL, NULL),
(43, 34, 'Kathir Prasanna', 'saransara789@gmail.com', '9788746932', 'speaker', NULL, NULL, NULL),
(44, 35, 'Wasila J', 'hamduwasi@gmail.com', '8056034574', 'speaker', NULL, NULL, NULL),
(45, 35, 'Lavanya K', 'lavanyakannan977@gmail.com', '7708169577', 'speaker', NULL, NULL, NULL),
(46, 35, 'Kanimozhi Sarvaratchagan S', 'kaniratchagan@gmail.com', '9600173053', 'listener', NULL, NULL, NULL),
(47, 35, 'Ram', 'ramasamykailash@gmail.com', '9445610500', 'speaker', NULL, NULL, NULL),
(48, 35, 'Sam', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', NULL, NULL, NULL),
(49, 36, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', 'speaker', NULL, NULL, NULL),
(50, 37, 'Akash', 'vakashv148@gmail.com', '8015136199', 'listener', NULL, NULL, NULL),
(51, 37, 'Dharsana', 'dharsanav.v04@gmail.com', '9994707288', 'speaker', NULL, NULL, NULL),
(52, 38, 'Sharan Mohan', 'sharanmohan25@gmil.com', '9789541361', 'speaker', NULL, NULL, NULL),
(53, 39, 'Madsen', 'gsvijay1999@gmail.com', '9600043238', 'speaker', NULL, NULL, NULL),
(54, 39, 'Abi', 'vijaymadsen16@gmail.com', '8667307768', 'listener', NULL, NULL, NULL),
(55, 40, 'Shakthi', 'shakthi3014@gmail.com', '7305874669', 'listener', NULL, NULL, NULL),
(56, 42, 'Vignesh Subramaniyam', 'vigneshviki07@gmail.com', '9629859495', 'speaker', NULL, NULL, NULL),
(57, 50, 'laxmipritha m', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(58, 51, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', 'listener', NULL, NULL, NULL),
(59, 52, 'Rajesh Samudi', 'iamrajesh12@gmail.com', '8056627081', 'listener', NULL, NULL, NULL),
(60, 53, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'speaker', NULL, NULL, NULL),
(61, 54, 'Idhazh', 'poovithazhm@gmail.com', '9962082696', 'speaker', NULL, NULL, NULL),
(62, 55, 'GOMATHY B', 'gomathyb4@gmail.com', '9176568570', 'speaker', NULL, NULL, NULL),
(63, 55, 'Lokesh', 'gomathyb4@gmail.com', '9176568570', 'listener', NULL, NULL, NULL),
(64, 56, 'Angelina Lavanya', 'lavdec1612@gmail.com', '7010487318', 'listener', NULL, NULL, NULL),
(65, 57, 'Mukilan Mohanachandran', 'mukilanmohan13@gmail.com', '7339033414', 'speaker', NULL, NULL, NULL),
(66, 58, 'Niranjana', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(67, 59, 'Vishnu Vijayan', 'filmmakervishnuvijayan@gmail.com', '9566084066', 'speaker', NULL, NULL, NULL),
(68, 60, 'Benedict Danny A A', 'benedictdanny02@gmail.com', '7395906878', 'listener', NULL, NULL, NULL),
(69, 61, 'Sarathy Krishnan', 'sarathee88@gmail.com', '9786599159', 'listener', NULL, NULL, NULL),
(70, 62, 'Vigneshwaran', 'a.vigneshwaran03@gmail.com', '8939093259', 'listener', '@wikki_off', NULL, NULL),
(71, 63, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', 'speaker', 'amararun_lk', NULL, NULL),
(72, 64, 'WASILA', 'hamduwasi@gmail.com', '8056034574', 'speaker', 'nataasha_rom', NULL, NULL),
(73, 64, 'K. LAVANYA', 'lavanyakannan977@gmail.com', '7708169577', 'speaker', NULL, NULL, NULL),
(74, 64, 'MADHUMATHI.H', 'lavanyakannan977@gmail.com', '9962172724', 'speaker', NULL, NULL, NULL),
(75, 64, 'LAXMI PRITHA', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(76, 64, 'NIRANJANA', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(77, 64, 'RAM K', 'ramasamykailash@gmail.com', '9445610500', 'speaker', NULL, NULL, NULL),
(78, 64, 'SAM', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', NULL, NULL, NULL),
(79, 65, 'Dharsana', 'dharsana.v04@gmail.com', '9994707288', 'listener', NULL, NULL, NULL),
(80, 65, 'Akash', 'vakashv148@gmail.com', '8015136199', 'listener', NULL, NULL, NULL),
(81, 65, 'Suhash', 'vakashv148@gmail.com', '9489447743', 'listener', NULL, NULL, NULL),
(82, 65, 'Lakshmi', 'lakshmi.diyapooja@gmail.com', '9072222280', 'speaker', NULL, NULL, NULL),
(83, 66, 'TR', 'tamilv015@gmail.com', '7502001510', 'speaker', '@tamilvendhanradhakrishnan', NULL, NULL),
(84, 67, 'Rajesh Samudi', 'iamrajesh12@gmail.com', '8056627081', 'listener', NULL, NULL, NULL),
(85, 68, 'Varun T', 'varunthirupathi@gmail.com', '9443458766', 'speaker', 'Varun_thirupathi', NULL, NULL),
(86, 68, 'Shakthi Ganesh', 'shakthi3014@gmail.com', '7605874669', 'listener', 'Shakthiganesh30', NULL, NULL),
(87, 69, 'Nivi', 'nivepal.designer@gmail.com', '8870971231', 'listener', 'Nivetha_pazhani', NULL, NULL),
(88, 70, 'Balamurugan A', 'balamurugan3199@gmail.com', '8870021425', 'listener', 'bms_bala', NULL, NULL),
(89, 71, 'Vignesh Subramaniyam', 'vigneshviki07@gmail.com', '9629859495', 'speaker', 'an_uncommon_poet', NULL, NULL),
(90, 72, 'Sharon', 'kezsharon@gmail.com', '7550283486', 'listener', 'keziah_sharon0106', NULL, NULL),
(91, 73, 'Afreen', 'afreensalma07@gmail.com', '9566151390', 'speaker', 'afreenartista', NULL, NULL),
(92, 73, 'Aafiya', 'aafiyauvais@gmail.com', '6379584879', 'listener', 'aafiya._.06', NULL, NULL),
(93, 74, 'Shyamkumar M', 'mshyam1211@gmail.com', '9150155684', 'speaker', '@shyam.now', NULL, NULL),
(94, 75, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'speaker', '@k.priyadharshni', NULL, NULL),
(95, 75, 'Divakar', 'diva.95520@gmail.com', '9962195520', 'listener', '@diva2292', NULL, NULL),
(96, 75, 'Keerthika', 'ksindhia@gmail.com', '9884066928', 'listener', '@k.sindhia', NULL, NULL),
(97, 75, 'Sharathkumar S', 'sharathsnk@gmail.com', '7418765114', 'speaker', '@sharath.ksn', NULL, NULL),
(98, 76, 'Revathy G', 'revathy9952@gmail.com', '9677296852', 'speaker', '@_r_e_v._a._', NULL, NULL),
(99, 77, 'Benedict Danny A A', 'benedictdanny02@gmail.com', '7395906878', 'listener', NULL, NULL, NULL),
(100, 77, 'Maria Juno Maclin', 'juno0692@gmail.com', '9176333130', 'listener', NULL, NULL, NULL),
(101, 78, 'Thiyagu', 'thiyagujayaseelan@gmail.com', '9003069152', 'speaker', '@vannam_arts', NULL, NULL),
(102, 79, 'Akshatha', 'akshathadoreraj@gmail.com', '8105760884', 'speaker', NULL, NULL, NULL),
(103, 79, 'Swathi D', 'swathidurairaj14@gmail.com', '9150266039', 'speaker', NULL, NULL, NULL),
(104, 80, 'Mazhalai selvan', 'mazhalai7@gmail.com', '9003428076', 'speaker', 'mazhalai_selva', NULL, NULL),
(105, 81, 'Sarathy krishnan', 'sarathee88@gmail.com', '9786599159', 'speaker', NULL, NULL, NULL),
(106, 82, 'WASILA', 'hamduwasi@gmail.com', '8056034574', 'speaker', NULL, NULL, NULL),
(107, 82, 'RAM', 'ramasamykailash@gmail.com', '9445610500', 'speaker', NULL, NULL, NULL),
(108, 82, 'VISHNUVASAN', 'm.vishnuvasan@gmail.com', '9791642724', 'listener', NULL, NULL, NULL),
(109, 83, 'GOMATHY B', 'gomathyb4@gmail.com', '9176568570', 'speaker', 'b.swathy', NULL, NULL),
(110, 83, 'Dinesh', 'gomathyb4@gmail.com', '9176568570', 'speaker', NULL, NULL, NULL),
(111, 84, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', 'speaker', 'amararun_lk', NULL, NULL),
(112, 85, 'Lokesh', 'gomathyb4@gmail.com', '9176568570', 'listener', NULL, NULL, NULL),
(113, 86, 'Idhazh', 'poovithazhm@gmail.com', '9962082696', 'speaker', 'Rj_idhazh', NULL, NULL),
(114, 86, 'Akash', 'vakashv148@gmail.com', '8015136199', 'listener', 'akash.venkatesan_', NULL, NULL),
(115, 86, 'Suhash', 'suhashvenkatesan1011@gmail.com', '9489447743', 'listener', 'Suhash.v_00', NULL, NULL),
(116, 86, 'Dharsana', 'dharsana.v04@gmail.com', '9994707288', 'speaker', 'Dharsana.venkatachalam', NULL, NULL),
(117, 86, 'Sranvanthy', 'subathraacademic@gmail.com', '9597545012', 'speaker', 'Sravanthy.lok', NULL, NULL),
(118, 86, 'Arun', 'subathraacademic@gmail.com', '9597545012', 'speaker', NULL, NULL, NULL),
(119, 87, 'Rupavahini', 'mailstorupa@gmail.com', '9566226781', 'speaker', '@rupavahinishyamala', NULL, NULL),
(120, 88, 'Anirudha', 'anirudhakabilan21@gmail.com', '9884959266', 'listener', NULL, NULL, NULL),
(121, 88, 'Lingitha', 'anirudhakabilan21@gmail.com', '9884959266', 'listener', NULL, NULL, NULL),
(122, 88, 'Vidhya', 'anirudhakabilan21@gmail.com', '9884959266', 'speaker', NULL, NULL, NULL),
(123, 89, 'Vinod B', 'vinodbharthi1997@gmail.com', '9941098144', 'listener', NULL, NULL, NULL),
(124, 90, 'BALACHANDAR', 'balachandar235au@gmail.com', '9659583271', 'speaker', 'magicianbalachandar', NULL, NULL),
(125, 91, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'speaker', '@k.priyadharshni', NULL, NULL),
(126, 91, 'Muthukumar', 'muthukumar@thefeathers.in', '7845798488', 'speaker', '@mkrhere_', NULL, NULL),
(127, 92, 'laxmipritha muthu', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(128, 92, 'Niranjana', 'laxmipritha@gmail.com', '9080535063', 'listener', NULL, NULL, NULL),
(129, 92, 'Abinaya R', 'laxmipritha@gmail.com', '9080535063', 'listener', NULL, NULL, NULL),
(130, 92, 'Rakesh', 'laxmipritha@gmail.com', '9080535063', 'listener', NULL, NULL, NULL),
(131, 92, 'Swetha', 'laxmipritha@gmail.com', '9080535063', 'speaker', NULL, NULL, NULL),
(132, 92, 'Sharon', 'laxmipritha@gmail.com', '9080535063', 'listener', NULL, NULL, NULL),
(133, 92, 'Shobana', 'shob4ya@gmail.com', '9884646263', 'speaker', NULL, NULL, NULL),
(134, 92, 'Afreen', 'afreensalma07@gmail.com', '9566151390', 'speaker', NULL, NULL, NULL),
(135, 93, 'vivek raja', 'vivek16@gmail.com', '9962837767', 'listener', NULL, NULL, NULL),
(136, 94, 'Saran', 'ursaran@icloud.com', '9686044400', 'listener', 'ur.saran', NULL, NULL),
(137, 95, 'Muthu', 'muthu14mp@gmail.com', '8883344139', 'speaker', '@this_is_mp', NULL, NULL),
(138, 96, 'Jhanani', 'jhanani0908@gmail.com', '6383045328', 'listener', NULL, NULL, NULL),
(139, 97, 'Devi', 'dhevibalasubramanyam1918@gmail.com', '8778178413', 'speaker', 'devi_balasubramanyam', NULL, NULL),
(140, 98, 'Divakar', 'diva.95520@gmail.com', '9962195520', 'listener', '@diva2292', NULL, NULL),
(141, 98, 'Keerthika', 'ksindhia@gmail.com', '9884066928', 'listener', '@k.sindhia', NULL, NULL),
(142, 98, 'Aravind', 'mailtoaravindnathan@gmail.com', '8939079268', 'listener', '@aravindrajpazhamalai', NULL, NULL),
(143, 99, 'Kavipriya', 'kavipriyadigitalmarketing@gmail.com', '9345698614', 'listener', '@priy_alin', NULL, NULL),
(144, 100, 'Vignesh Subramaniyam ', 'vigneshviki07@gmail.com', '9629859495', 'speaker', 'an_uncommon_poet', 'yes', 'yes'),
(145, 101, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', 'speaker', 'amararun_lk', 'yes', 'yes'),
(146, 102, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'speaker', 'Nataasha_rom', 'yes', 'yes'),
(147, 103, 'Lavanya K', 'lavanyakannan977@gmail.com', '7708169577', 'speaker', '', 'yes', 'yes'),
(148, 103, 'Kanimozhi Sarvaratchagan S ', 'kaniratchagan@gmail.com', '9600173053', 'speaker', '', 'yes', 'yes'),
(149, 103, 'Ram', 'ramasamykailash@gmail.com', '9445610500', 'speaker', '', 'yes', 'yes'),
(150, 103, 'Sam', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', '', 'yes', 'yes'),
(151, 103, 'Niranjana ', 'niranjana2618@gmail.com', '8056344717', 'speaker', '', 'yes', 'yes'),
(152, 103, 'Laxmi pritha ', 'laxmipritha@gmail.com', '9080535063', 'speaker', '', 'yes', 'yes'),
(153, 103, 'Anand Kumar ', 'ramakrishnan.anandkumar@gmail.com', '8072982811', 'speaker', '', 'yes', 'yes'),
(154, 103, 'Afreen Salma', 'afreensalma07@gmail.com', '9566151390', 'speaker', '', 'yes', 'yes'),
(155, 103, 'Punithavalli', 'Kpvalli93@gmail.com', '9940826674', 'speaker', '', 'yes', 'yes'),
(156, 103, 'Rajaneesh', 'kpvalli93@gmail.com', '9940826674', 'speaker', '', 'yes', 'yes'),
(157, 104, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', 'listener', 'aishyoganan', 'yes', 'yes'),
(158, 105, 'karthika', 'karthikasg0@gmail.com', '6384778032', 'listener', '', 'no', 'no'),
(159, 105, 'Gayathri', 'gayathrimurugan1503@gmail.com', '9751601834', 'listener', '', 'no', 'no'),
(160, 105, 'Roja', 'gayathrimurugan1503@gmail.com', '9751601834', 'listener', '', 'yes', 'yes'),
(161, 106, 'Mazhalai selvan', 'mazhalai7@gmail.com', '9003428076', 'speaker', 'Mazhalai_selva', 'yes', 'yes'),
(162, 107, 'Shaalini S ', 'shaaliniselvaraj12@gmail.com', '9080422330', 'listener', 'vampirism_12 ', 'yes', 'yes'),
(163, 108, 'Anand', 'ramakrishnan.anandkumar@gmail.com', '8072982811', 'listener', '', 'yes', 'yes'),
(164, 109, 'Akash', 'vakashv148@gmail.com', '8015136199', 'listener', '', 'yes', 'yes'),
(165, 109, 'Suhash', 'suhashvenkatesan1011@gmail.com', '9489447743', 'listener', '', 'yes', 'yes'),
(166, 109, 'Lakshmi', 'Lakshmi.diyapooja@gmail.com', '9072222280', 'speaker', 'one_reckless_and_happyfamily', 'yes', 'yes'),
(167, 110, 'Rajesh Samudi ', 'iamrajesh12@gmail.com', '8056627081', 'listener', '', 'yes', 'yes'),
(168, 111, 'Lavanya', 'lavanyarajkumar18@gmail.com', '9952020901', 'listener', '', 'no', 'no'),
(169, 112, 'Subashini Kalar Babu', 'subashini2889@gmail.com', '9790740278', 'speaker', 'subashinikb', 'yes', 'yes'),
(170, 113, 'Shyamala Rupavahini ', 'mailstorupa@gmail.com', '9566226781', 'listener', '@rupavahinishyamala', 'yes', 'yes'),
(171, 114, 'Tamilselvi', 'dr.r.tamilselvi@gmail.com', '9790201229', 'speaker', 'tamilselvi rajakumar', 'yes', 'yes'),
(172, 115, 'Benedict Danny A A', 'benedictdanny02@gmail.com', '7395906878', 'listener', '', 'yes', 'yes'),
(173, 115, 'Maria Juno Maclin', 'juno0692@gmail.com', '9176333130', 'listener', '', 'yes', 'yes'),
(174, 116, 'Ashwin balaji ', 'thisisashwinbalaji@gmail.com', '8428521152', 'speaker', '@thepessimisticphotographer', 'yes', 'yes'),
(175, 116, 'Sindhuja', 'Sindhuja.0304@gmail.com', '9710401309', 'listener', '', 'yes', 'yes'),
(176, 117, 'Jayanth Murali V', 'jayanthvijay24@gmail.com', '9445998410', 'listener', 'Jayanth_Kiddo', 'yes', 'yes'),
(177, 118, 'Karthik', 'ponkarthik.kumar.r@gmail.com', '9043004430', 'listener', '', 'no', 'no'),
(178, 119, 'Swathi', 'swathidurairaj14@gmail.com', '9150266039', 'speaker', '', 'yes', 'yes'),
(179, 120, 'Damu', 'sathdam143@gmail.com', '9566881825', 'speaker', 'Damu Play', 'no', 'no'),
(180, 121, 'Eswari Thirunavukkarasu ', 'eswarithirunavukkarasu@gmail.com', '9171550298', 'listener', '', 'yes', 'yes'),
(181, 122, 'Ram K', 'ramasamykailash@gmail.com', '9445610500', 'speaker', 'ramkarthii', 'no', 'no'),
(182, 123, 'Nazren Sam', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', 'roythe_writer', 'no', 'no'),
(183, 124, 'Vignesh Subhramaniyan', 'vigneshviki07@gmail.com', '9629859495', 'speaker', 'an_uncommon_poet', 'no', 'no'),
(184, 125, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', 'listener', 'amararun_11', 'no', 'no'),
(185, 126, 'Niranjana R', 'niranjana2618@gmail.com', '8056344717', 'speaker', 'niran_jana', 'no', 'no'),
(186, 127, 'Laxmipritha M', 'laxmipritha@gmail.com', '9080535063', 'speaker', 'prithamuthu', 'no', 'no'),
(187, 128, 'Mavia juno maclin B', 'juno0692@gmail.com', '917633130', 'listener', '', 'no', 'no'),
(188, 129, 'Benedict Danny A', 'benedictdanny02@gmail.com', '7395906878', 'listener', '', 'no', 'no'),
(189, 130, 'Akash Venkatesan', 'vakash148@gmail.com', '8015136199', 'listener', '', 'no', 'no'),
(190, 131, 'Vidhu', 'vidhusri@gmail.com', '9369426832', 'speaker', '', 'no', 'no'),
(191, 132, 'Poovithazh', 'poovithazhm@gmail.com', '9962082696', 'speaker', '', 'no', 'no'),
(192, 133, 'Muthupandi', 'muthu14mp@gmail.com', '888334439', 'speaker', '', 'no', 'no'),
(193, 134, 'Aishwaryhaa Y', 'aishwarya.yoganantham@gmail.com', '6382642962', 'speaker', '', 'no', 'no'),
(194, 135, 'Priya', 'cutepriya1996@gmail.com', ' 9791494685', 'speaker', '', 'no', 'no'),
(195, 136, 'Muthukumar', 'muthukumar@thefeathers.in', '784579848', 'listener', '@mkrhere_', 'no', 'no'),
(196, 137, 'Suhash', 'Suhashvenkatesan1011@gmail.com', '9489447743', 'listener', '', 'no', 'no'),
(197, 138, 'Manigandan ', 'Maniway6@gmail.com', '8428502227', 'speaker', 'Immanigandan ', 'yes', 'yes'),
(198, 139, 'jai aakash ', 'jaiaakashaj@gmail.com', '9791267345', 'listener', 'dr.jaiaakash', 'no', 'no'),
(199, 140, 'Priyashalini B', 'subhishalini@gmail.com', '9600153103', 'speaker', '', 'yes', 'yes'),
(200, 141, 'Abdul Salam M ', 'salam14698@gmail.com', '9176935320', 'listener', 'sal_smiley', 'yes', 'yes'),
(201, 142, 'Harish', 'haloworksat360@gmail.com', '8248826355', 'speaker', 'madebyayaan', 'no', 'no'),
(202, 143, 'GOMATHY B', 'gomathyb4@gmail.com', '9176568570', 'speaker', 'b.swathy', 'yes', 'yes'),
(203, 143, 'Lokesh Ramu ', 'gomathyb4@gmail.com', '9176568570', 'listener', '', 'yes', 'yes'),
(204, 144, 'Angelyn lavanya', 'lavdec1612@gmail.com', '7010487318', 'speaker', 'Lavanya _Jayapalan', 'yes', 'yes'),
(205, 145, 'Rupavahini ', 'mailstorupa@gmail.com', '9566226781', 'speaker', '@rupavahinishyamala ', 'yes', 'yes'),
(206, 146, 'Vignesh Kumar SD ', 'sdvigneshkumar12@gmail.com', '9092607246', 'speaker', '@sd_vignesh', 'yes', 'yes'),
(207, 147, 'Lavanya', 'lavanyakannan977@gmail.com', '7708169577', 'speaker', 'lavanyakannan977', 'no', 'no'),
(208, 148, 'Afreen Salma', 'afreensalma07@gmail.com', '9566151390', 'speaker', 'afreenartista ', 'yes', 'yes'),
(209, 148, 'Aafiya', 'aafiyauvais@gmail.com', '6379584879', 'listener', 'aafiya._.06', 'yes', 'yes'),
(210, 149, 'Mathivanan', 'mathianush2798@gmail.com', '7010284518', 'speaker', '@Kadunkaapi_', 'yes', 'yes'),
(211, 150, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'speaker', 'Nataasha_rom', 'yes', 'yes'),
(212, 151, 'Abinaya R ', 'abiaqua28@gmail.com', '6383896838', 'speaker', '', 'yes', 'yes'),
(213, 152, 'TR', 'tamilv015@gmail.com', '7502001510', 'speaker', 'tamilvendhanradhakrishnan', 'no', 'no'),
(214, 153, 'Poongothai R', 'kothai.sugi@gmail.com', '9381383902', 'listener', '', 'no', 'no'),
(215, 154, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'speaker', 'Nataasha_rom', 'yes', 'yes'),
(216, 155, 'Poongothai R', 'kothai.sugi@gmail.com', '9381383902', 'speaker', 'Poongothai.rajaram', 'yes', 'yes'),
(217, 156, 'RAM K', 'ramasamykailash@gmail.com', '9445610500', 'speaker', 'ramkarthii', 'no', 'no'),
(218, 156, 'SAM', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', '_roy_writer_', 'no', 'no'),
(219, 157, 'Vignesh Subramaniyam ', 'vigneshviki07@gmail.com', '9629859495', 'speaker', 'an_uncommon_poet', 'yes', 'yes'),
(220, 158, 'Madhumathi.H', 'madhumathi..meetings@gmail.com', '9962172724', 'speaker', 'madhumathi_inks', 'yes', 'yes'),
(221, 159, 'Manigandan ', 'maniway6@gmail.com', '8428502227', 'speaker', 'Immanigandan ', 'yes', 'yes'),
(222, 160, 'Shyamala Rupavahini', 'mailstorupa@gmail.com', '9566226781', 'listener', '@rupavahinishyamala ', 'yes', 'yes'),
(223, 161, 'GOMATHY B', 'gomathyb4@gmail.com', '9176568570', 'speaker', 'b.swathy', 'yes', 'yes'),
(224, 162, 'Swapna Arulraj', 'swapna_arulraj@yahoo.com', '9884420912', 'speaker', '', 'yes', 'yes'),
(225, 162, 'Vignesh KV', 'kv_vi@yahoo.com', '9884463148', 'listener', '', 'yes', 'yes'),
(226, 163, 'J', 'cgayathri089@gmail.com', '9884817889', 'listener', '@coffeewitJ', 'yes', 'yes'),
(227, 164, 'Ajay Babu', 'ajayab2509@gmail.com', '7200292002', 'listener', '', 'no', 'no'),
(228, 165, 'Lokesh', 'gomathyb4@gmail.com', '9176568570', 'listener', '', 'yes', 'yes'),
(229, 166, 'laxmipritha muthu', 'laxmipritha@gmail.com', '9080535063', 'speaker', '', 'yes', 'yes'),
(230, 166, 'Niranjana ', 'niranjana2618@gmail.com', '9361440065', 'speaker', '', 'yes', 'yes'),
(231, 167, 'Harish', 'harishtheneoteric@gmail.com', '8248826355', 'speaker', 'madebyayaan', 'no', 'no'),
(232, 168, 'tharun ', 'tharuncool48@gmail.com', '9360812041', 'speaker', 'tharunofficial_.', 'no', 'no'),
(233, 169, 'Suhash', 'suhashvenkatesan1011@gmail.com', '9489447743', 'speaker', '', 'yes', 'yes'),
(234, 170, 'Jayanth Murali V', 'jayanthvijay24@gmail.com', '9445998410', 'speaker', '@Jayanth_kiddo', 'yes', 'yes'),
(235, 171, 'Karthikeyan', 'karthikeyandurai77@gmail.com', '8220001474', 'speaker', 'd_k_1028', 'yes', 'yes'),
(236, 172, 'Vishnu Vasan M', 'm.vishnuvasan@gmail.com', '9791642724', 'speaker', '', 'yes', 'yes'),
(237, 172, 'Reguram ', 'mreguram28e@gmail.com', '9500248374', 'speaker', '', 'yes', 'yes'),
(238, 172, 'Aaditya', 'mreguram28e@gmail.com', '9500248374', 'listener', '', 'yes', 'yes'),
(239, 172, 'Anannaya', 'mreguram28e@gmail.com', '9500248374', 'listener', '', 'yes', 'yes'),
(240, 173, 'A.K.PRAVEEN', 'artistpraveen16@gmail.com', '9600191690', 'speaker', 'praveen.actor', 'yes', 'yes'),
(241, 174, 'Lakshmi', 'lakshmi.diyapooja@gmail.com', '9072222280', 'speaker', '', 'yes', 'yes'),
(242, 175, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', 'speaker', 'aishyoganan', 'yes', 'no'),
(243, 176, 'Rekha Senguttuvan ', 'seng.rekha@gmail.com', '9941497372', 'listener', '', 'yes', 'no'),
(244, 177, 'Rakscana Shanmugam', 'rakscana.tsr@gmail.com', '7550109255', 'speaker', 'ts.raksha_photography', 'yes', 'no'),
(245, 178, 'Simeon', 'simedavewesley117@gmail.com', '8072971182', 'speaker', 'Simeon_dave_wesley', 'yes', 'yes'),
(246, 179, 'Jithesh ', 'jitheshleoprince@gmail.com', '9894946131', 'speaker', 'Jitheshleoprince ', 'no', 'no'),
(247, 180, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'speaker', '@k.priyadharshni', 'yes', 'yes'),
(248, 181, 'Aldo Xavier', 'aldojan97@gmail.com', '9962639400', 'speaker', 'al.dont', 'yes', 'yes'),
(249, 182, 'Akash', 'subathraacademic@gmail.com', '8015136199', 'listener', '', 'yes', 'yes'),
(250, 183, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'speaker', NULL, 'no', 'no'),
(251, 184, 'Poongothai R', 'kothai.sugi@gmail.com', '9381383902', 'speaker', NULL, 'no', 'no'),
(252, 185, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', 'listener', '', 'yes', 'no'),
(253, 186, 'Mathi', 'mathianush2798@gmail.com', '7010284518', 'speaker', '@Kadunkaapi_', 'yes', 'yes'),
(254, 187, 'Simeon', 'simedavewesley117@gmail.com', '8072971182', 'speaker', 'simedavewesley117@gmail.com', 'yes', 'no'),
(255, 188, 'Coffeewitj', 'cgayathri089@gmail.com', '9884817889', 'speaker', '@coffeewitj', 'yes', 'yes'),
(256, 189, 'Rupavahini Shyamala', 'mailstorupa@gmail.com', '9566226781', 'speaker', '@rupavahinishyamala ', 'yes', 'yes'),
(257, 190, 'Gomathy ', 'gomathyb4@gmail.com', '9176568570', 'speaker', 'b.swathy', 'yes', 'yes'),
(258, 190, 'Lokesh', 'gomathyb4@gmail.com', '9176568570', 'speaker', '', 'yes', 'yes'),
(259, 191, 'Manigandan', 'Maniway6@gmail.com', '8428502227', 'speaker', 'Immanigandan ', 'yes', 'yes'),
(260, 192, 'Aishwarya mohan', 'aishwaryamohan8900@gmail.com', '7397423729', 'speaker', 'Scribblesbyjo ', 'no', 'no'),
(261, 193, 'Jayanth Murali', 'jayanthvijay24@gmail.com', '9445998410', 'speaker', 'Jayanth_kiddo', 'yes', 'yes'),
(262, 194, 'Hari prasath ', 'daikin.hariprasath@gmail.com', '8754594583', 'speaker', '@haris_corner', 'yes', 'yes'),
(263, 195, 'Benedict Danny A', 'benedictdanny02@gmail.com', '7395906878', 'listener', '', 'yes', 'yes'),
(264, 195, 'Maria Juno Maclin B', 'juno0692@gmail.com', '7395906878', 'listener', '', 'yes', 'yes'),
(265, 196, 'Saran', 'ursaran@icloud.com', '9686044400', 'listener', 'Ur.Saran', 'yes', 'yes'),
(266, 197, 'Shadu', 'shadusaravanan@gmail.com', '9500804077', 'speaker', '', 'yes', 'yes'),
(267, 197, 'Banu', 'banu0509@gmail.com', '6380576637', 'speaker', '', 'yes', 'yes'),
(268, 198, 'Swapna Arulraj', 'swapna_arulraj@yahoo.com', '9884420912', 'speaker', '', 'yes', 'yes'),
(269, 199, 'Madhumathi H', 'madhumathi.meetings@gmail.com', '9962172724', 'speaker', 'Madhumathi_inks', 'yes', 'yes'),
(270, 200, 'Priyanka', 'Priyanka24ravi@gmail.com', '9841724892', 'speaker', '', 'yes', 'yes'),
(271, 201, 'Revathy Naidu', 'brevu04@gmail.com', '9841233300', 'listener', '', 'no', 'no'),
(272, 202, 'Punithavalli', 'kpvalli93@gmail.com', '9940826674', 'speaker', 'Punithavallikalidass', 'yes', 'yes'),
(273, 202, 'Rajaneesh', 'kpvalli93@gmail.com', '9940826674', 'speaker', 'Rajaneesh_007', 'yes', 'yes'),
(274, 203, 'Ram K', 'ramasamykailash@gmail.com', '9445610500', 'speaker', 'ramkarthii', 'yes', 'yes'),
(275, 203, 'Vishnu Vasan M', 'm.vishnuvasan@gmail.com', '9791642724', 'speaker', '', 'yes', 'yes'),
(276, 203, 'Reshma R', 'm.vishnuvasan@gmail.com', '6374977243', 'listener', '', 'yes', 'yes'),
(277, 203, 'Nazren Sam Roy', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', '', 'yes', 'yes'),
(278, 203, 'Vignesh Subramaniyam', 'vigneshviki07@gmail.com', '9629859495', 'speaker', 'an_uncommon_poet', 'yes', 'no'),
(279, 204, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'speaker', '@k.priyadharshni', 'yes', 'yes'),
(280, 204, 'Sugumari Varun', 'ssugusakthi3@gmail.com', '9629850967', 'speaker', '@sugu_sakthi_v', 'yes', 'yes'),
(281, 204, 'Rupavahini', 'mailstorupa@gmail.com', '9566226781', 'speaker', '@rupavahinishyamala', 'yes', 'yes'),
(282, 205, 'Aaditya', 'aaditya.headboy@gmail.com', '9958850179', 'speaker', '', 'yes', 'yes'),
(283, 205, 'Shylaja', 'aaditya.headboy@gmail.com', '9958850179', 'listener', '', 'yes', 'yes'),
(284, 206, 'Afreen', 'afreensalma07@gmail.com', '9566151390', 'listener', '@afreenartista', 'yes', 'yes'),
(285, 207, 'Nauman Naushad Naushad', 'naumannaushad11@gmail.com', '9176475529', 'speaker', 'nauman_naushad11', 'yes', 'yes'),
(286, 208, 'Kannamma ', 'kannammavenmani@gmail.com', '9597548820', 'listener', 'nilaakkuruvi', 'yes', 'yes'),
(287, 209, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'speaker', NULL, 'no', 'no'),
(288, 210, 'Poongothai R', 'kothai.sugi@gmail.com', '9381383902', 'speaker', NULL, 'no', 'no'),
(289, 211, 'Gomathy ', 'gomathyb4@gmail.com', '9176568570', 'speaker', 'b.swathy', 'yes', 'yes'),
(290, 211, 'Lokesh ', 'gomathyb4@gmail.com', '9176568570', 'speaker', '', 'yes', 'yes'),
(291, 212, 'Simeon', 'simedavewesley117@gmail.com', '8072791182', 'speaker', 'simedavewesley117@gmail.com', 'yes', 'yes'),
(292, 213, 'Rupavahini ', 'mailstorupa@gmail.com', '9566226781', 'speaker', '@rupavahinishyamala', 'yes', 'yes'),
(293, 214, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', 'listener', '@aishyoganan', 'yes', 'yes'),
(294, 215, 'Sneha', 'yesneha.su@gmail.com', '7299100010', 'listener', '@yesnakes', 'no', 'no'),
(295, 216, 'Revathy Naidu', 'brevu04@gmail.com', '9841233300', 'speaker', '', 'yes', 'no'),
(296, 217, 'Cibi Agnel', 'cibiagnel1996@gmail.com', '8056210504', 'speaker', 'cibi_agnel', 'yes', 'yes'),
(297, 218, 'Jayanth', 'jayanthvijay24@gmail.com', '9445998410', 'speaker', 'Jayanth_kiddo', 'yes', 'yes'),
(298, 219, 'BANU JAYAGOPI', 'banu0509@gmail.com', '6380576637', 'speaker', 'banujayagopi ', 'yes', 'yes'),
(299, 220, 'Manigandan Ravichandran', 'Maniway6@gmail.com', '8428502227', 'speaker', 'Immanigandan ', 'yes', 'yes'),
(300, 221, 'Harish', 'harishtheneoteric@gmail.com', '8248826355', 'speaker', 'madebyayaan ', 'yes', 'yes'),
(301, 222, 'Aranga Aravind', 'aranga19296@gmail.com', '9585533386', 'speaker', 'Epitome_of_happiness', 'yes', 'yes'),
(302, 223, 'hariprasath s', 'daikin.hariprasath@gmail.com', '8754594583', 'speaker', 'Haris_corner', 'yes', 'yes'),
(303, 223, 'Nivetha', 'daikin.hariprasath@gmail.com', '8754594583', 'speaker', 'Vasu_nive', 'yes', 'yes'),
(304, 224, 'Manikandan', 'catchasianhawk@gmail.com', '9940595439', 'speaker', 'ma_ni_anand', 'yes', 'yes'),
(305, 225, 'Lavanya', 'lavanyakannan977@gmail.com', '7708169577', 'speaker', '', 'yes', 'yes'),
(306, 225, 'Kanimozhi Sarvaratchagan', 'kaniratchagan@gmail.com', '9600173053', 'speaker', '', 'yes', 'yes'),
(307, 225, 'Vignesh Subramaniyam', 'vigneshviki07@gmail.com', '9629859495', 'speaker', 'an_uncommon_poet', 'yes', 'yes'),
(308, 225, 'Shakthi', 'hamduwasi@gmail.com', '8056034574', 'speaker', '', 'yes', 'yes'),
(309, 225, 'Sam', 'hamduwasi@gmail.com', '8056034574', 'speaker', '', 'yes', 'yes'),
(310, 226, 'Vaishnavi', 'vaishu.aravinth@gmail.com', '8248332157', 'speaker', 'Vaishu\'s_kuralgals', 'no', 'no'),
(311, 227, 'Shobana', 'shobanam025@gmail.com', '6385117780', 'speaker', 'anadollb', 'yes', 'yes'),
(312, 228, 'Dinesh', 'Dineshvelu95977.@gmail.com', '9042252800', 'speaker', '@Dinesh_chitra', 'yes', 'yes'),
(313, 229, 'Infant Aden ', 'banu0509@gmail.com', '6380576637', 'speaker', '', 'yes', 'yes'),
(314, 230, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'speaker', '@k.priyadharshni', 'yes', 'yes'),
(315, 230, 'Divakar', 'diva.95520@gmail.com', '9962195520', 'listener', '@diva2292', 'yes', 'yes'),
(316, 230, 'Muthukumar', 'ots@mkr.pw', '7845798488', 'listener', '@mkrhere_', 'yes', 'yes'),
(317, 231, 'Gopinath', 'gopi.daks@gmail.com', '9789992689', 'listener', '', 'yes', 'yes'),
(318, 232, 'Kannamma', 'kannammavenmani@gmail.com', '9597548820', 'listener', 'nilaakkuruvi ', 'yes', 'yes'),
(319, 232, 'Afreen', 'kannammavenmani@gmail.com', '9597548820', 'speaker', '', 'yes', 'yes'),
(320, 233, 'Saravanan', 'rks.saran@gmail.com', '9500116500', 'speaker', 'Son.of.mother.nature', 'yes', 'yes'),
(321, 234, 'Jathin L', 'ljathin19@gmail.com', '9003285518', 'speaker', '@jathin__18', 'yes', 'yes'),
(322, 235, 'Janaki', 'niranjana2618@gmail.com', '8056344717', 'speaker', '', 'yes', 'yes'),
(323, 236, 'Harini R V ', 'harini.vsdh@gmail.com', '9843239767', 'listener', 'hariniiii.____', 'yes', 'yes'),
(324, 237, 'Jayashree', 'jayashreeramanujam@gmail.com', '9940298507', 'speaker', '@lyricist.jay', 'yes', 'yes'),
(325, 237, 'Namrutha', 'g', '6382854529', 'listener', '@bikernamu', 'yes', 'yes'),
(326, 238, 'Kanimozhi sarvaratchagan ', 'kaniratchagan@gmail.com', '9600173053', 'listener', '', 'yes', 'yes'),
(327, 239, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'speaker', NULL, 'no', 'no'),
(328, 240, 'Ambika', 'ambi.durga1004@gmail.com', '6369986782', 'speaker', 'Ambika Durgaprasad (Wonder Woman)', 'yes', 'yes'),
(329, 241, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', 'speaker', '@aishyoganan', 'yes', 'no'),
(330, 242, 'Jathin L', 'ljathin19@gmail.com', '9003285518', 'speaker', 'jathin__18', 'yes', 'yes'),
(331, 243, 'S Hariprasath', 'daikin.hariprasath@gmail.com', '9444502020', 'speaker', 'Haris_corner', 'yes', 'yes'),
(332, 243, 'S Hariprasath', 'daikin.hariprasath@gmail.com', '9444502020', 'speaker', 'Haris_corner', 'yes', 'yes'),
(333, 244, 'Jayanth ', 'jayanthvijay24@gmail.com', '9445998410', 'speaker', 'Jayanth_kiddo', 'yes', 'yes'),
(334, 245, 'Shyamala Rupavahini ', 'mailstorupa@gmail.com', '9566226781', 'speaker', '@rupavahinishyamala ', 'yes', 'yes'),
(335, 246, 'Simeon ', 'Simedavewesley117@gmail.com', '8072971182', 'speaker', 'Simeon_dave_wesley', 'yes', 'yes'),
(336, 247, 'Cyril ', 'cyrilpratheep.ryu@gmail.com', '9500350035', 'speaker', '@lyon3always_', 'yes', 'yes'),
(337, 248, 'Mohammed ', 'azharudeenazju@gmail.com', '9500010500', 'listener', '', 'no', 'no'),
(338, 248, 'Mohammed ', 'azharudeenazju@gmail.com', '9500010500', 'speaker', '', 'no', 'no'),
(339, 248, 'Mohammed ', 'azharudeenazju@gmail.com', '9500010500', 'speaker', '', 'no', 'no'),
(340, 249, 'K. Lavanya', 'lavanyakannan977@gmail.com', '7708169577', 'speaker', '', 'yes', 'yes'),
(341, 249, 'S. Kanimozhi Sarvaratchagan', 'kaniratchagan@gmail.com', '9600173053', 'speaker', '', 'yes', 'yes'),
(342, 249, 'Madhumathi', 'madhumathi..meetings@gmail.com', '9962172724', 'speaker', '', 'yes', 'yes'),
(343, 249, 'Ram', 'ramasamykailash@gmail.com', '9445610500', 'speaker', '', 'yes', 'yes'),
(344, 249, 'Sam', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', '', 'yes', 'yes'),
(345, 249, 'R. Tamilselvi', 'dr.r.tamilselvi@gmail.com', '8056344717', 'speaker', '', 'yes', 'yes'),
(346, 249, 'Dharani', 'gdharani785@gmail.com', '6379208273', 'speaker', '', 'yes', 'yes'),
(347, 249, 'Sakthi', 'hamduwasi@gmail.com', '8056034574', 'speaker', '', 'yes', 'yes'),
(348, 250, 'Kannamma ', 'kannammavenmani@gmail.com', '9597548820', 'speaker', 'Nilaakkuruvi ', 'yes', 'yes'),
(349, 251, 'Gomathy ', 'gomathyb4@gmail.com', '9176568570', 'speaker', 'B.swathy', 'yes', 'yes'),
(350, 251, 'Lokesh', 'gomathyb4@gmail.com', '9176568570', 'speaker', '', 'yes', 'yes'),
(351, 252, 'Kokila ', 'shakthi3014@gmail.com', '8056225290', 'listener', '', 'yes', 'yes'),
(352, 253, 'Karthick', 'sr.karti@gmail.com', '8838078585', 'listener', 'srkarti', 'yes', 'yes'),
(353, 254, 'Poongothai R', 'kothai.sugi@gmail.com', '9381383902', 'speaker', NULL, 'no', 'no'),
(354, 255, 'Benedict Danny', 'benedictdanny02@gmail.com', '7395906878', 'listener', '', 'yes', 'yes'),
(355, 255, 'Maria Juno maclin', 'juno0692@gmail.com', '7395906878', 'speaker', '', 'yes', 'yes'),
(356, 256, 'BANU JAYAGOPI', 'banu0509@gmail.com', '6380576637', 'speaker', 'banujayagopi ', 'yes', 'yes'),
(357, 257, 'Janaki', 'niranjana2618@gmail.com', '8056344717', 'speaker', '', 'yes', 'yes'),
(358, 258, 'laxmipritha muthu', 'laxmipritha@gmail.com', '9080535063', 'speaker', '', 'yes', 'yes'),
(359, 259, 'Dinoz kumar', 'laxmipritha@gmail.com', '9080535063', 'listener', '', 'yes', 'yes'),
(360, 260, 'Priyadharshni Krishnan', 'cutepriya1996@gmail.com', '9791494685', 'speaker', 'k.priyadharshni', 'yes', 'yes'),
(361, 260, 'Divakar', 'diva.95520@gmail.com', '9962195520', 'listener', 'diva2292', 'yes', 'yes'),
(362, 261, 'Sugumari S', 'ssugusakthi3@gmail.com', '9629850967', 'speaker', 'Sugu_varun', 'yes', 'yes'),
(363, 261, 'Varun T', 'varunthirupathi@gmail.com', '9443458766', 'speaker', 'Varun_thirupathi', 'yes', 'yes'),
(364, 262, 'Afreen ', 'afreensalma07@gmail.com', '9566151390', 'speaker', '@afreenartista', 'yes', 'yes'),
(365, 263, 'Manikandan', 'catchasianhawk@gmail.com', '9940595439', 'speaker', 'ma_ni_anand', 'yes', 'no'),
(366, 264, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', 'speaker', 'aishyoganan', 'yes', 'no'),
(367, 265, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', 'speaker', '@aishyoganan ', 'yes', 'no'),
(368, 266, 'Viswa ', 'viswathi08@gmail.com', '9791800713', 'listener', 'Vi_swa_', 'yes', 'yes'),
(369, 267, 'Pranav Kannan', 'pranavkannan2404@gmail.com', '7448822404', 'speaker', '', 'yes', 'yes'),
(370, 267, 'Kannan V', 'kanna.pri@gmail.com', '9750019888', 'speaker', '', 'yes', 'yes'),
(371, 267, 'Priya Kannan', 'pridu.24@gmail.com', '9344194450', 'listener', '', 'yes', 'yes'),
(372, 267, 'Sahasra Kannan', 'sahasrakannan2709@gmail.com', '7339222709', 'listener', '', 'yes', 'yes'),
(373, 268, 'Venkatesan R', 'rkvenkat.official@gmail.com', '9597001088', 'speaker', '@rkvenkat.official', 'yes', 'yes'),
(374, 269, 'S Hariprasath', 'daikin.hariprasath@gmail.com', '8754594583', 'listener', 'Haris_corner', 'yes', 'yes'),
(375, 269, 'S Hariprasath', 'daikin.hariprasath@gmail.com', '8754594583', 'speaker', 'Haris_corner', 'yes', 'yes'),
(376, 270, 'Ancy Lawrence', 'ancylawrence98@gmail.com', '9384727516', 'speaker', 'ancy_lawrence__', 'yes', 'yes'),
(377, 271, 'Jayanth Murali V', 'jayanthvijay24@gmail.com', '9445998410', 'speaker', '@jayanth_kiddo', 'yes', 'yes'),
(378, 271, 'Ram K', 'ramasamykailash@gmail.com', '9445610500', 'speaker', '@ramkarthii', 'yes', 'yes'),
(379, 271, 'Banu Jayagopi', 'banu0509@gmail.com', '6380576637', 'speaker', '@banujayagopi', 'yes', 'yes'),
(380, 271, 'Priyadharshni Krishnan', 'cutepriya1996@gmail.com', '9791494685', 'speaker', '@k.priyadharshni', 'yes', 'yes'),
(381, 271, 'Nazren sam roy', 'nazren.roy.writer@gmail.com', '9790445427', 'speaker', '@_roy_writer_', 'yes', 'yes'),
(382, 272, 'Anushree', 'anushreechelvan@gmail.com', '9566812323', 'speaker', '@anushreemarichelvan', 'yes', 'yes'),
(383, 273, 'Subhash Selvam', 'subhashselvam01@gmail.com', '9566160744', 'speaker', '', 'yes', 'yes'),
(384, 273, 'Eshwar KB', 'esh22999@gmail.com', '8428229990', 'speaker', '', 'yes', 'yes'),
(385, 274, 'Gayathri', 'gayathrikarnan11@gmail.com', '7397064077', 'speaker', 'she_fairy_princess', 'yes', 'yes'),
(386, 275, 'Balaji', 'balajisri2004@gmail.com', '6374030266', 'listener', 'im_balji11', 'yes', 'no'),
(387, 275, 'Srinathi', 'balajisri2004@gmail.com', '8940840931', 'listener', '', 'yes', 'no'),
(388, 276, 'Sathiyabama', 'harivarthani1011@gmail.com', '6382240152', 'speaker', '', 'yes', 'yes'),
(389, 276, 'Sathiyabama ', 'harivarthani1011@gmail.com', '6382240152', 'speaker', '', 'yes', 'yes'),
(390, 277, 'Chandrasekar D', 'chandrasekarsathy@gmail.com', '8667420207', 'speaker', '@Chandrasekaryogamaster', 'yes', 'yes'),
(391, 278, 'Saikadhir ', 'saikgm95@gmail.com', '9488134006', 'listener', 'Newtocoimbatoree', 'yes', 'yes'),
(392, 279, 'Maithili S', 'kavikavi12355@gmail.com', '8667765312', 'speaker', 'mythilihema2703', 'yes', 'yes'),
(393, 279, 'Sowmya T', 'thangavelsowmya97@gmail.com', '7373284249', 'listener', 'thangavelsowmya', 'yes', 'yes'),
(394, 280, 'Gopinath', 'gopinathpalanisamy30@gmail.com', '9894850308', 'listener', 'gopinath.30_', 'yes', 'yes'),
(395, 281, 'KEERTHANA S', 'keerthanas19394@gmail.com', '8838046475', 'speaker', 'Keerthi_mailu', 'yes', 'yes'),
(396, 282, 'Mahi Thangam', 'Mstudiodpm@gmail.com', '9488529996', 'speaker', '', 'yes', 'yes'),
(397, 283, 'Mahi thangam', 'Mstudiodpm@gmail.com', '9488529996', 'speaker', '', 'yes', 'yes'),
(398, 284, 'Jayanth Murali V', 'jayanthvijay24@gmail.com', '9445998410', 'listener', '', 'no', 'no'),
(399, 284, 'Ram K', 'ramasamykailash@gmail.com', '9445610500', 'listener', '', 'no', 'no'),
(400, 284, 'Banu Jayagopi', 'banu0509@gmail.com', '6380576637', 'listener', '', 'no', 'no'),
(401, 284, 'Priyadharshni Krishnan', 'cutepriya1996@gmail.com', '9791494685', 'listener', '', 'no', 'no'),
(402, 284, 'Nazren sam roy', 'nazren.roy.writer@gmail.com', '9790445427', 'listener', '', 'no', 'no'),
(403, 285, 'Vishnuprasath Gunasekaran ', 'vishnuprasathgu7@gmail,com', '9566622118', 'listener', '@shavv7', 'yes', 'yes'),
(404, 286, 'Gopi', 'yaazhgopi2020@gmail.com', '9944602468', 'speaker', 'yaazhphysio', 'yes', 'yes'),
(405, 287, 'Ashwin Kausic', 'ashwinkausic@gmail.com', '9789755133', 'listener', 'ashwin_kausic', 'yes', 'yes'),
(406, 288, 'Vivek', 'mailtovivek2803@gmail.com', '8807233844', 'listener', '@VIVEK_215', 'yes', 'yes'),
(407, 289, 'Vivek T', 'mailtovivek2803@gmail.com', '8807233844', 'listener', '@VIVEK_215', 'yes', 'yes'),
(408, 290, 'Ghanithan Subramani', 'ghanithan@gmail.com', '9944930784', 'listener', '@ghanithan', 'yes', 'yes'),
(409, 291, 'Balamurugan', 'balamurugan3199@gmail.com', '8870021425', 'listener', 'bms_bala', 'yes', 'yes'),
(410, 291, 'Keerthana', 'balamurugan3199@gmail.com', '8870021425', 'listener', 'Keerthana.shanmugasundaram', 'yes', 'yes'),
(411, 292, 'Nivya valorine ', 'nivyvalorine98@gmail.com', '9894595620', 'listener', '@nivya_valorine ', 'yes', 'yes'),
(412, 293, 'P.sharmila', 'shaaisaloncbe@gmail.com', '9042455331', 'listener', 'Sharmila_makeupartisrty', 'yes', 'yes'),
(413, 294, 'Sharmila ', 'shaaisaloncbe@gmail.com', '9042455331', 'listener', 'Sharmila_makeupartistry', 'yes', 'yes'),
(414, 295, 'Vigneshwaran S ', '7373273247whatsappme@gmail.com', '7373273247', 'speaker', 'vigneshwaraneshwaran', 'yes', 'yes'),
(415, 296, 'Shegy', 'shegy.clicks@gmail.com', '9944052919', 'speaker', 'Shegy.pg', 'yes', 'yes'),
(416, 297, 'Sujay Sudharshan M', 'sujaysudharshan@gmail.com', '7339288892', 'speaker', '@sujay_sudharshan & @YourPsychologistFriendSujay', 'yes', 'yes'),
(417, 298, 'Sabarish', 'sabarishartist@gmail.com', '8508220299', 'speaker', 'Sabarish.pov', 'yes', 'yes'),
(418, 299, 'D.Padma Priya', 'padmapsychologist@gmail.com', '8248622004', 'listener', '@priajagdish', 'yes', 'yes'),
(419, 300, 'Manivel poovarasan S ', 'levi.inam.13@gmail.com', '8807297996', 'listener', '@levi_inam ', 'yes', 'yes'),
(420, 301, 'Mohammed azharudeen ', 'azharudeenazju@gmail.com', '9500010500', 'listener', '', 'yes', 'yes'),
(421, 301, 'Azharudeen ', 'azharudeenazju@gmail.com', '9500010500', 'listener', '', 'yes', 'yes'),
(422, 302, 'Mohammed azharudeen ', 'azharudeenazju@gmail.com', '9500010500', 'listener', '', 'yes', 'yes'),
(423, 302, 'Mohammed Azhar ', 'azharudeenazju@gmail.com', '9500010500', 'listener', '', 'yes', 'yes'),
(424, 303, 'Selvamani ', 'sakthiselvam331@gmail.com', '9789214130', 'listener', '', 'yes', 'yes'),
(425, 304, 'Gokul', 'gokulbalusamy94@gmail.com', '8124743402', 'speaker', 'Penned_by_gokul', 'yes', 'yes'),
(426, 305, 'Rammya ', 'sendtorammyak@gmail.com', '9445621439', 'listener', 'rammya_k ', 'yes', 'yes'),
(427, 306, 'Shalini', 'subhishalini@gmail.com', '9600153103', 'listener', '', 'yes', 'yes'),
(428, 307, 'Mani', 'maniway6@gmail.com', '8428502227', 'speaker', 'Immanigandan ', 'yes', 'yes'),
(429, 308, 'Mariappan', 'mariappangameo@gmail.com', '8072343371', 'listener', '@mari.gameo', 'yes', 'yes'),
(430, 309, 'Vidya ', 'drvidyajipmer86@gmail.com', '9500060632', 'listener', 'Narbhavi_creative_space ', 'yes', 'yes'),
(431, 310, 'Karthick', 'karthicks92@gmail.com', '9790897795', 'listener', '@stay_coollll', 'yes', 'yes'),
(432, 311, 'Vanaja', 'vanajasj94@gmail.com', '7871761966', 'speaker', 's.r_vanaja992273', 'yes', 'yes'),
(433, 311, 'Roja', 'sjkeeru@gmail.com', '8508708673', 'listener', 'rojaselvaraju', 'yes', 'yes'),
(434, 312, 'Mano', 'mano@gmail.com', '9944104990', 'speaker', '@imenyo_10', 'yes', 'yes'),
(435, 313, 'Vigneshwaran S', 'vigneshwaran2312@gmail.com', '7373273247', 'speaker', 'Vigneshwaran Eshwaran', 'yes', 'yes'),
(436, 314, 'Vidya ', 'drvidyajipmer86@gmail.com', '9500060632', 'listener', 'narbhavi_creative_space', 'yes', 'yes'),
(437, 315, 'Kala Gopi', 'kalagopik@gmail.com', '9962100305', 'listener', '', 'yes', 'yes'),
(438, 316, 'Sebastian Pa', 'sebastianpadir@gmail.com', '9677662301', 'listener', '', 'no', 'no'),
(439, 317, 'Ezhilan', 'ezhilan19.v@gmail.com', '8056430343', 'listener', 'ezhilankaarthy', 'yes', 'yes'),
(440, 318, 'Britto N', 'britto4better@gmail.com', '9159012017', 'listener', '@pastel_goggles', 'yes', 'yes'),
(441, 319, 'Viinu', 'Vinubranath@gmail.com', '9500339398', 'listener', '', 'yes', 'yes'),
(442, 319, 'Loki', 'mail2loki21@gmail.com', '7092915669', 'listener', '', 'yes', 'yes'),
(443, 319, 'Rekha Senguttvan', 'seng.rekha@gmail.com', '9941497372', 'listener', '', 'yes', 'yes'),
(444, 319, 'Rajkumar M', 'rajkmyself@gmail.com', '9597096562', 'speaker', 'raj_kr28', 'yes', 'yes'),
(445, 320, 'Sunder', 'sundercater@gmail.com', '9894991665', 'listener', 'Sunder Ars', 'yes', 'yes'),
(446, 321, 'Azarudeen A', 'mail2azar.as@gmail.com', '9884070036', 'listener', '', 'yes', 'yes'),
(447, 322, 'Sirisha G', 'ganjisiri16@gmail.com', '9840675534', 'listener', '', 'yes', 'yes'),
(448, 323, 'Divya ', 'divspalanisamy@gmail.com', '9677964470', 'listener', '@divxahh', 'yes', 'yes'),
(449, 324, 'Priya', 'cutepriya1996@gmail.com', '9791494685', 'speaker', '@k.priyadharshni', 'yes', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `short_descripition` text NOT NULL,
  `description` text DEFAULT NULL,
  `mrp_price` decimal(10,2) NOT NULL,
  `special_price` decimal(10,2) DEFAULT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `slug` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `short_descripition`, `description`, `mrp_price`, `special_price`, `tag`, `status`, `slug`, `created_at`) VALUES
(1, 'OTS Badge', '<p class=\"fs-18 mb-10px\">\n    This tiny badge is more than an accessory. It’s a quiet signal that you’re part of a community that loves stories, conversations and tea as much as you do.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    Pin it on your tote, your jacket, your desk board, or even your backpack.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    Every time someone notices it, it becomes the perfect little conversation starter.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    With its laminated finish, bold colour and clean design, this badge adds a dash of personality anywhere you place it. It’s cute, classy and instantly recognisable, like a small piece of the vibe you can carry all day.\n</p>\n', '<p class=\"fs-18 mb-10px\">\n    <strong>Small badge. Big OTS vibe.</strong><br>\n    Small, bold and unmistakably Oru Tea Sapdalama — this enamel-style badge is made to add a pop of personality to your jacket, bag, notebook or workspace.\n</p>\n\n<div class=\"row\">\n    <div class=\"col-12\">\n        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">What’s Inside</h6>\n        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Laminated OTS Badge</strong> – Durable enamel-style print with scratch-resistant finish.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Lightweight Pin Design</strong> – Easy to attach on bags, jackets, notebooks, lanyards, or boards.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Two Color Options</strong> – Available in Teal and Yellow.\n            </li>\n        </ul>\n    </div>\n\n    <div class=\"col-12\">\n        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">Why You’ll Love It</h6>\n        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                Lightweight and sturdy — pins easily anywhere without bending.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                Laminated finish keeps colours bright and scratch-free.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                A perfect little collectible or gift for tea lovers and the OTS community.\n            </li>\n        </ul>\n    </div>\n\n    <div class=\"col-12\">\n        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">In the box:</h6>\n        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Lapel Pin:</strong> 2 inch diameter\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Colours:</strong> Teal &amp; Yellow\n            </li>\n        </ul>\n    </div>\n</div>\n', 149.00, 120.00, NULL, 'active', 'ots-badge', '2025-11-24 15:44:15'),
(2, 'OTS Movie Posters', 'High-quality prints of iconic movie moments discussed in our sessions.<p class=\"fs-18 mb-10px\">\n    If you’re a movie freak, this is for you.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    These posters are not just prints; they’re moments.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    Moments from films we’ve spoken about, laughed about, debated, cried over and loved.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    Each poster is carefully selected and printed in high-quality matte finish, making it perfect for your bedroom, workspace, studio wall or memory corner.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    This is décor that means something. Not random quotes. Not generic art.\n</p>\n\n<p class=\"fs-18 mb-10px\">\n    But frames that shaped conversations and made our sessions special.\n</p>', '<p class=\"fs-18 mb-10px\">\n    <strong>Cinema moments for your everyday walls.</strong><br>\n    Bring home the film scenes that shaped our memories. These high-quality movie posters are created from carefully selected, widely loved frames — printed on durable paper with vivid colours to brighten any space.\n</p>\n\n<div class=\"row\">\n    <div class=\"col-12\">\n        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">What’s Inside</h6>\n        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>20 Movie Posters</strong> – Handpicked frames from iconic films we’ve all cherished.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>300 GSM Card Paper</strong> – Thick, durable stock with a clean premium finish.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>6 x 4 inch Size</strong> – Perfect for small frames, galleries, pin boards or wall displays.\n            </li>\n        </ul>\n    </div>\n\n    <div class=\"col-12\">\n        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">Why You’ll Love It</h6>\n        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                Handpicked frames from films that were an integral part of our lives.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                High-resolution printing with vibrant colours that last.\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                Ideal for coffee corners, bedside galleries and memory walls.\n            </li>\n        </ul>\n    </div>\n\n    <div class=\"col-12\">\n        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">In the box:</h6>\n        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Card:</strong> 300 GSM\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Size:</strong> 6 x 4 inches\n            </li>\n            <li>\n                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                <strong>Quantity:</strong> 20 Posters\n            </li>\n        </ul>\n    </div>\n</div>\n', 299.00, 240.00, NULL, 'active', 'ots-movie-posters', '2025-11-24 15:44:15'),
(3, 'OTS 2026 Calendar', '365 days. 12 cups of stories.<br>\nThis calendar captures 12 tea moments that are a part of our everyday life.', '<p class=\"fs-18 mb-10px\">\n                    <strong>365 days. 12 cups of stories.</strong><br>\n                    This calendar captures 12 tea moments that are a part of our everyday life.\n                </p>\n                <div class=\"row\">\n                    <div class=\"col-12\">\n                        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">What’s Inside</h6>\n                        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                <strong>12 Illustrated Tea Moments</strong> – One for every month, inspired by real-life “டீ” stories.\n                            </li>\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                <strong>300 GSM Puff Card</strong> – Premium textured natural shade for a timeless, warm aesthetic.\n                            </li>\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                <strong>Pine Wood Easel Stand</strong> (3 x 6 inches) – Minimal, sturdy, and made to sit beautifully on any desk.\n                            </li>\n                        </ul>\n                    </div>\n                    <div class=\"col-12\">\n                        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">Why You’ll Love It</h6>\n                        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                A daily reminder to pause for “ஒரு டீ”.\n                            </li>\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                Makes for the perfect desk companion or gift.\n                            </li>\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                Thoughtful, minimal, and rooted.\n                            </li>\n                        </ul>\n                    </div>\n                    <div class=\"col-12\">\n                        <h6 class=\"alt-font fs-20 fw-800 text-very-light-gray mb-10px\">In the box:</h6>\n                        <ul class=\"list-style-06 text-dark-gray fw-500 fs-15 mb-10px\">\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                <strong>Paper:</strong> 300 GSM Puff Card - Textured Natural Shade\n                            </li>\n                            <li>\n                                <i class=\"bi bi-check-circle-fill text-success me-2\"></i>\n                                <strong>Stand:</strong> Pine wood Aesel - 3 x 6 inches.\n                            </li>\n                        </ul>\n                    </div>\n                </div>', 299.00, NULL, 'Limited Edition', 'active', 'ots-2026-calendar', '2025-11-24 15:44:15');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` text NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `is_thumbnail` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_url`, `sort_order`, `status`, `is_thumbnail`, `created_at`) VALUES
(1, 1, 'assets/images/products/ots-badge.jpg', 1, 'active', 1, '2025-11-24 15:46:17'),
(2, 1, 'https://placehold.co/600x600/EEE/31343C?text=OTS+Badge+Back', 2, 'inactive', 0, '2025-11-24 15:46:17'),
(3, 1, 'https://placehold.co/600x600/EEE/31343C?text=OTS+Badge+Pin+Detail', 3, 'inactive', 0, '2025-11-24 15:46:17'),
(4, 2, 'assets/images/products/ots-movie-posters.jpg', 1, 'active', 1, '2025-11-24 15:46:17'),
(5, 2, 'https://placehold.co/600x600/EEE/31343C?text=Movie+Posters+Wall+View', 2, 'inactive', 0, '2025-11-24 15:46:17'),
(6, 2, 'https://placehold.co/600x600/EEE/31343C?text=Movie+Posters+CloseUp', 3, 'inactive', 0, '2025-11-24 15:46:17'),
(7, 3, 'assets/images/products/1.png', 1, 'active', 1, '2025-11-24 15:46:17'),
(8, 3, 'assets/images/products/2.png', 2, 'active', 0, '2025-11-24 15:46:17'),
(9, 3, 'assets/images/products/3.png', 3, 'active', 0, '2025-11-24 15:46:17'),
(10, 3, 'assets/images/products/4.png', 4, 'active', 0, '2025-11-24 15:46:17'),
(11, 3, 'assets/images/products/5.png', 5, 'active', 0, '2025-11-24 15:46:17'),
(12, 3, 'assets/images/products/6.png', 6, 'active', 0, '2025-11-24 15:46:17'),
(13, 3, 'assets/images/products/7.png', 7, 'active', 0, '2025-11-24 15:46:17'),
(14, 3, 'assets/images/products/8.png', 8, 'active', 0, '2025-11-24 15:46:17'),
(15, 3, 'assets/images/products/9.png', 9, 'active', 0, '2025-11-24 15:46:17'),
(16, 3, 'assets/images/products/10.png', 10, 'active', 0, '2025-11-24 15:46:17'),
(17, 3, 'assets/images/products/11.png', 11, 'active', 0, '2025-11-24 15:46:17'),
(18, 3, 'assets/images/products/12.png', 12, 'active', 0, '2025-11-24 15:46:17');

-- --------------------------------------------------------

--
-- Table structure for table `shop_orders`
--

CREATE TABLE `shop_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(20) NOT NULL,
  `country` varchar(255) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `coupon_code` varchar(100) DEFAULT NULL,
  `coupon_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `razorpay_payment_id` varchar(100) DEFAULT NULL,
  `payment_status` enum('pending','completed','failed') DEFAULT 'pending',
  `order_status` enum('processing','shipped','delivered','cancelled') DEFAULT 'processing',
  `created_at` datetime DEFAULT current_timestamp(),
  `razorpay_signature` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_orders`
--

INSERT INTO `shop_orders` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `city`, `state`, `pincode`, `country`, `subtotal`, `coupon_code`, `coupon_amount`, `delivery_charge`, `total_amount`, `razorpay_order_id`, `razorpay_payment_id`, `payment_status`, `order_status`, `created_at`, `razorpay_signature`) VALUES
(1, 93, 'Apoorva Prabakaran', 'apoorvavp1200@gmail.com', '9629720541', 'B-107, Paripoorna Estates, Kovaipudur', 'Coimbatore', 'Tamil Nadu', '641042', 'India', 299.00, NULL, 0.00, 100.00, 399.00, 'order_RnsPJBdP4v3RLe', 'pay_RnsQhISkfBQ7if', 'completed', 'delivered', '2025-12-05 02:13:25', NULL),
(2, 95, 'Deepak Kishore', 'deepakkishore@live.in', '9952766769', 'F1,  first floor , SVS Apartments \r\nGurunathar street,\r\nRajakilpakkam ', 'Chennai', 'Tamil Nadu', '600073', 'India', 299.00, NULL, 0.00, 100.00, 399.00, 'order_Rr60IZt2cfkDxS', NULL, 'pending', 'shipped', '2025-12-13 05:28:27', NULL),
(3, 19, 'Kavitha S', 'hamduwasi@gmail.com', '8807980818', '23/57, 3A, Devarajan street, Triplicane \r\nLandmark: Krishnaraj printers', 'Chennai', 'Tamilnadu ', '600005', 'India', 598.00, NULL, 0.00, 100.00, 698.00, 'order_RtpIHwsqEYpuke', 'pay_RtpKA8SIVCvcb3', 'completed', 'delivered', '2025-12-20 03:04:42', NULL),
(4, 18, 'Vigneshwaran A', 'a.vigneshwaran03@gmail.com', '8939093259', 'Test Order', 'Chennai', 'Tamil Nadu', '600063', 'India', 240.00, NULL, 0.00, 100.00, 340.00, 'order_SY9hiNGjLsNVfB', NULL, 'pending', 'processing', '2026-04-01 01:02:44', NULL),
(5, 18, 'Vigneshwaran A', 'a.vigneshwaran03@gmail.com', '8939093259', 'Test Order', 'Chennai', 'Tamil Nadu', '600006', 'India', 299.00, NULL, 0.00, 100.00, 399.00, 'order_SY9mcdfKbcTPTT', NULL, 'pending', 'processing', '2026-04-01 01:07:22', NULL),
(6, 175, 'Vicky A', 'oruteasapdalama@gmail.com', '8939093259', 'saas', 'asas', 'asas', '600063', 'India', 120.00, NULL, 0.00, 100.00, 220.00, 'order_SnxWzdGaa3eX7V', NULL, 'pending', 'processing', '2026-05-10 23:32:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `shop_order_items`
--

CREATE TABLE `shop_order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_order_items`
--

INSERT INTO `shop_order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 3, 'OTS 2026 Calendar', 1, 299.00, 299.00),
(2, 2, 3, 'OTS 2026 Calendar', 1, 299.00, 299.00),
(3, 3, 3, 'OTS 2026 Calendar', 2, 299.00, 598.00),
(4, 4, 2, 'OTS Movie Posters', 1, 240.00, 240.00),
(5, 5, 3, 'OTS 2026 Calendar', 1, 299.00, 299.00),
(6, 6, 1, 'OTS Badge', 1, 120.00, 120.00);

-- --------------------------------------------------------

--
-- Table structure for table `temp_bookings`
--

CREATE TABLE `temp_bookings` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `slot_id` int(11) DEFAULT NULL,
  `num_tickets` int(11) NOT NULL,
  `original_price` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_price` decimal(10,2) NOT NULL,
  `applied_coupon_code` varchar(100) DEFAULT NULL,
  `participants_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`participants_data`)),
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `payment_status` enum('pending','failed') DEFAULT 'pending',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temp_bookings`
--

INSERT INTO `temp_bookings` (`id`, `event_id`, `slot_id`, `num_tickets`, `original_price`, `discount_amount`, `final_price`, `applied_coupon_code`, `participants_data`, `razorpay_order_id`, `payment_status`, `created_at`) VALUES
(4, 17, 7, 1, 499.00, 0.00, 499.00, NULL, '[{\"name\":\"Vigneshwaran\",\"email\":\"a.vigneshwaran03@gmail.com\",\"number\":\"8939093259\",\"preference\":\"speaker\",\"instagram\":\"@wikki\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RlGLp2aW5CUnZW', 'pending', '2025-11-28 18:41:45'),
(12, 17, 7, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Shaalini S\",\"email\":\"shaaliniselvaraj12@gmail.com\",\"number\":\"9080422330\",\"preference\":\"listener\",\"instagram\":\"vampirism_12 \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RlTLH81ov0v5uN', 'pending', '2025-11-29 07:24:16'),
(28, 18, 8, 1, 999.00, 0.00, 999.00, '', '[{\"name\":\"TR\",\"email\":\"tamilv015@gmail.com\",\"number\":\"7502001510\",\"preference\":\"speaker\",\"instagram\":\"tamilvendhanradhakrishnan \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Rtrtzok3CsCLNW', 'pending', '2025-12-20 12:37:47'),
(29, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"TR\",\"email\":\"tamilv015@gmail.com\",\"number\":\"7502001510\",\"preference\":\"speaker\",\"instagram\":\"tamilvendhanradhakrishnan \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RtrvjR9DJcccMG', 'pending', '2025-12-20 12:39:26'),
(30, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"TR\",\"email\":\"tamilv015@gmail.com\",\"number\":\"7502001510\",\"preference\":\"speaker\",\"instagram\":\"tamilvendhanradhakrishnan \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Rts33rAsh0MTaW', 'pending', '2025-12-20 12:46:23'),
(31, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"TR\",\"email\":\"tamilv015@gmail.com\",\"number\":\"7502001510\",\"preference\":\"speaker\",\"instagram\":\"tamilvendhanradhakrishnan \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Rts90VarJ4eyoi', 'pending', '2025-12-20 12:52:01'),
(32, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"jai aakash \",\"email\":\"jaiaakashaj@gmai.com\",\"number\":\"9791267345\",\"preference\":\"listener\",\"instagram\":\"dr.jaiaakash\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RtsAuk9ij8Bh3q', 'pending', '2025-12-20 12:53:49'),
(33, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"jai aakash \",\"email\":\"jaiaakashaj@gmail.com\",\"number\":\"9791267345\",\"preference\":\"listener\",\"instagram\":\"\"}]', 'order_RtsDi6sml526es', 'pending', '2025-12-20 12:56:28'),
(36, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Angelyn Lavanya\",\"email\":\"lavdec1612@gmail.com\",\"number\":\"7010487318\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RtsSOdrQmHkbQP', 'pending', '2025-12-20 13:10:22'),
(37, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"TR\",\"email\":\"tamilv015@gmail.com\",\"number\":\"7502001510\",\"preference\":\"speaker\",\"instagram\":\"tamilvendhanradhakrishnan \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Rtt6ktU4dclybo', 'pending', '2025-12-20 13:48:33'),
(38, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Angelyn Lavanya \",\"email\":\"lavdec1612@gmail.com\",\"number\":\"7010487318\",\"preference\":\"speaker\",\"instagram\":\"Lavanya Jayapalan\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Rttfs9kIcYi2Fe', 'pending', '2025-12-20 14:21:48'),
(39, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Angelyn Lavanya \",\"email\":\"lavdec1612@gmail.com\",\"number\":\"7010487318\",\"preference\":\"speaker\",\"instagram\":\"Lavanya_Jayapalan\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Rtu9ZHP2KxcLm1', 'pending', '2025-12-20 14:49:56'),
(40, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Fayaz\",\"email\":\"fayazmmc@gmail.com\",\"number\":\"9791886557\",\"preference\":\"speaker\",\"instagram\":\"_fayazudeen_\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RtyFKTEtafMkF1', 'pending', '2025-12-20 18:50:09'),
(41, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Angelyn Lavanya \",\"email\":\"lavdec1612@gmail.com\",\"number\":\"7010487318\",\"preference\":\"speaker\",\"instagram\":\"Lavanya_Jayapalan\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RtzGTSijGEENsG', 'pending', '2025-12-20 19:49:55'),
(42, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Angelyn Lavanya \",\"email\":\"lavdec1612@gmail.com\",\"number\":\"7010407318\",\"preference\":\"speaker\",\"instagram\":\"Lavanya_Jayapalan\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Ru0gwfXEA5luYm', 'pending', '2025-12-20 21:13:40'),
(43, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Poongothai R\",\"email\":\"kothai.sugi@gmail.com\",\"number\":\"9381383902\",\"preference\":\"listener\",\"instagram\":\"poongothai.rajaram\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Ru98IEZPVg3rGX', 'pending', '2025-12-21 05:29:07'),
(47, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Angelyn Lavanya \",\"email\":\"lavdec1612@gmail.com\",\"number\":\"7010487318\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RuJbeq4jO7Gcft', 'pending', '2025-12-21 15:43:51'),
(49, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"Angelyn Lavanya \",\"email\":\"lavdec1612@gmail.com\",\"number\":\"7010487318\",\"preference\":\"speaker\",\"instagram\":\"Lavanya_jayapalan\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RuKQxocZyxWv4G', 'pending', '2025-12-21 16:32:26'),
(55, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"TR\",\"email\":\"tamilv015@gmail.com\",\"number\":\"7502001510\",\"preference\":\"speaker\",\"instagram\":\"tamilvendhanradhakrishnan \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RvUzKzg4bXwvFH', 'pending', '2025-12-24 15:30:54'),
(57, 18, 8, 1, 999.00, 100.00, 899.00, 'EARLYBIRD', '[{\"name\":\"TR\",\"email\":\"tamilv015@gmail.com\",\"number\":\"7502001510\",\"preference\":\"speaker\",\"instagram\":\"tamilvendhanradhakrishnan \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RvVHZVo1oXIbRO', 'pending', '2025-12-24 15:48:10'),
(61, 19, 9, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Suba Lakshmi S\",\"email\":\"suba1010senthil@gmail.com\",\"number\":\"9962769283\",\"preference\":\"speaker\",\"instagram\":\"suba_oo1\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RzQg19VNWZIM79', 'pending', '2026-01-03 13:53:50'),
(62, 19, 9, 2, 998.00, 100.00, 898.00, 'EARLYBIRD', '[{\"name\":\"Sam\",\"email\":\"nazren.roy.writer@gmail.com\",\"number\":\"9790445427\",\"preference\":\"speaker\",\"instagram\":\"_roy_writer_\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Ram\",\"email\":\"ramasamykailash@gmail.com\",\"number\":\"9445610500\",\"preference\":\"speaker\",\"instagram\":\"ramkarthii\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_RzQhkyQGzKfczM', 'pending', '2026-01-03 13:55:30'),
(75, 19, 9, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Radhakrishnan \",\"email\":\"radhakrishnanm88m@gmail.com\",\"number\":\"9841927921\",\"preference\":\"listener\",\"instagram\":\"r_krishnan15\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S09oglgGFJ1JEJ', 'pending', '2026-01-05 10:03:15'),
(79, 19, 9, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Abdul Rajak S \",\"email\":\"startupstories.co.in@gmail.com\",\"number\":\"8124477774\",\"preference\":\"speaker\",\"instagram\":\"@abdulrajak_2308\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S0jItXeGEgIlHB', 'pending', '2026-01-06 20:46:07'),
(80, 19, 9, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"Vishnu Vasan M\",\"email\":\"m.vishnuvasan@gmail.com\",\"number\":\"9791642724\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Reguram\",\"email\":\"mreguram28e@gmail.com\",\"number\":\"9500248374\",\"preference\":\"listener\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S0tKUENvggw1kf', 'pending', '2026-01-07 06:34:34'),
(87, 19, 9, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Jithesh \",\"email\":\"jitheshleoprince@gmail.com\",\"number\":\"9894946131\",\"preference\":\"speaker\",\"instagram\":\"Jitheshleoprince\"}]', 'order_S1FtcRbr1IYNfD', 'pending', '2026-01-08 04:39:06'),
(88, 19, 9, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Simeon\",\"email\":\"Simedavewesley117@gmail.com\",\"number\":\"8072971182\",\"preference\":\"speaker\",\"instagram\":\"Simeon_Dave_Wesley\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S1Hex0756DDpLS', 'pending', '2026-01-08 06:22:35'),
(92, 19, 9, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"Vidhu\",\"email\":\"vidhusrri@gmail.com\",\"number\":\"9360426832\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\"},{\"name\":\"Hari\",\"email\":\"vidhusrri@gmail.com\",\"number\":\"9360426832\",\"preference\":\"listener\",\"instagram\":\"\",\"photo_consent\":\"yes\"}]', 'order_S1MtHEmm5NHnTG', 'pending', '2026-01-08 11:29:37'),
(94, 19, 9, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Akash\",\"email\":\"subathraacademic@gmail.com\",\"number\":\"7539956119\",\"preference\":\"listener\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S1hlaC9ntoWPMH', 'pending', '2026-01-09 07:54:54'),
(99, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Coffeewitj\",\"email\":\"cgayathri089@gmail.com\",\"number\":\"9884817889\",\"preference\":\"speaker\",\"instagram\":\"@coffeewitj\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S8uHST2O67i56e', 'pending', '2026-01-27 18:12:25'),
(101, 20, 10, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Shyamala Rupavahini \",\"email\":\"mailstorupa@gmail.com\",\"number\":\"9566226781\",\"preference\":\"speaker\",\"instagram\":\"@rupavahinishyamala\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S8vwMbZXOQ1Szk', 'pending', '2026-01-27 19:49:50'),
(110, 20, 10, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"Banu Jayag\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"@banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Saravanan\",\"email\":\"banu0509@gmail.com\",\"number\":\"9840810363\",\"preference\":\"speaker\",\"instagram\":\"@banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S9DNz0Yab2y9al', 'pending', '2026-01-28 12:53:47'),
(111, 20, 10, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"Shadu\",\"email\":\"shadusaravanan@gmail.com\",\"number\":\"9500804077\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Banu\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S9DWfLZAaSlT1Y', 'pending', '2026-01-28 13:02:00'),
(113, 20, 10, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Swapna Arulraj\",\"email\":\"swapna_arulraj@yahoo.com\",\"number\":\"9884420912\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S9DlXbtrh36h7y', 'pending', '2026-01-28 13:16:05'),
(119, 20, 10, 5, 2495.00, 499.00, 1996.00, 'LOVE20', '[{\"name\":\"Ram K\",\"email\":\"ramasamykailash@gmail.com\",\"number\":\"9445610500\",\"preference\":\"speaker\",\"instagram\":\"ramkarthii\",\"photo_consent\":\"yes\"},{\"name\":\"Nazren Sam Roy\",\"email\":\"nazren.roy.writer@gmail.com\",\"number\":\"9790445427\",\"preference\":\"speaker\",\"instagram\":\"roy.writee\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Vignesh Subramaniyam\",\"email\":\"vigneshviki07@gmail.com\",\"number\":\"9629859495\",\"preference\":\"speaker\",\"instagram\":\"an_uncommon_poet\",\"photo_consent\":\"yes\"},{\"name\":\"Vishnu Vasan M\",\"email\":\"m.vishnuvasan@gmail.com\",\"number\":\"9791642724\",\"preference\":\"speaker\",\"instagram\":\"being_vasan\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Reshma Ravindran\",\"email\":\"m.vishnuvasan@gmail.com\",\"number\":\"6374977243\",\"preference\":\"listener\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S9NGaaT3PaEi3i', 'pending', '2026-01-28 22:33:43'),
(121, 20, 10, 3, 1497.00, 299.40, 1197.60, 'LOVE20', '[{\"name\":\"Priya\",\"email\":\"cutepriya1996@gmail.com\",\"number\":\"9791494685\",\"preference\":\"speaker\",\"instagram\":\"@k.priyadharshni\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Sugumari Varun\",\"email\":\"ssugusakthi3@gmail.com\",\"number\":\"9629850967\",\"preference\":\"speaker\",\"instagram\":\"@sugu_sakthi_v\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Rupavahini\",\"email\":\"mailstorupa@gmail.com\",\"number\":\"9566226781\",\"preference\":\"speaker\",\"instagram\":\"@rupavahinishyamala\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S9chyFHfxBdaVW', 'pending', '2026-01-29 13:40:02'),
(123, 20, 10, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"AADITYA\",\"email\":\"aaditya.headboy@gmail.com\",\"number\":\"9958850179\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"SHYLAJA\",\"email\":\"aaditya.headboy@gmail.com\",\"number\":\"9958850179\",\"preference\":\"listener\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_S9j8qQjLHZMCLo', 'pending', '2026-01-29 19:57:38'),
(132, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:20'),
(133, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:22'),
(134, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:22'),
(135, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:22'),
(136, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:23'),
(137, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:23'),
(138, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:23'),
(139, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:23'),
(140, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:23'),
(141, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:24'),
(142, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:43'),
(143, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:44'),
(144, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:44'),
(145, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:45'),
(146, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:45'),
(147, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:45'),
(148, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:45'),
(149, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:46'),
(150, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:46'),
(151, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:46'),
(152, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:47'),
(153, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:47'),
(154, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:48'),
(155, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:49'),
(156, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:49'),
(157, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:49'),
(158, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:50'),
(159, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:50'),
(160, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:50'),
(161, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:50'),
(162, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:51'),
(163, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:51'),
(164, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:51'),
(165, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:52'),
(166, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:52'),
(167, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:52'),
(168, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:53'),
(169, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:53'),
(170, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:53'),
(171, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:53'),
(172, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:54'),
(173, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:55'),
(174, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:14:55'),
(175, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:28'),
(176, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:29'),
(177, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:29'),
(178, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:30'),
(179, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:30'),
(180, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:30'),
(181, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:30'),
(182, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:40'),
(183, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:40'),
(184, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:41'),
(185, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:41'),
(186, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:42'),
(187, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:42'),
(188, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:42'),
(189, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:42'),
(190, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:43'),
(191, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:43'),
(192, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:43'),
(193, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:43'),
(194, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:44'),
(195, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:57'),
(196, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:57'),
(197, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:58'),
(198, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:58'),
(199, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:15:58'),
(200, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:16:49'),
(201, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:16:50'),
(202, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:16:51'),
(203, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:16:51'),
(204, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:16:51'),
(205, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:16:51'),
(206, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:21:50'),
(207, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:54'),
(208, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:55'),
(209, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:56'),
(210, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:57'),
(211, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:57'),
(212, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:58'),
(213, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:58'),
(214, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Banu Jayagopi\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:25:59'),
(215, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Jayanth\",\"email\":\"jayanthvijay24@gmail.com\",\"number\":\"9445998410\",\"preference\":\"speaker\",\"instagram\":\"Jayanth_kiddo\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:45:25'),
(216, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Jayanth\",\"email\":\"jayanthvijay24@gmail.com\",\"number\":\"9445998410\",\"preference\":\"speaker\",\"instagram\":\"Jayanth_kiddo\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:45:28'),
(217, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Jayanth\",\"email\":\"jayanthvijay24@gmail.com\",\"number\":\"9445998410\",\"preference\":\"speaker\",\"instagram\":\"Jayanth_kiddo\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:45:34'),
(218, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Jayanth \",\"email\":\"jayanthvijay24@gmail.com\",\"number\":\"9445998410\",\"preference\":\"speaker\",\"instagram\":\"Jayanth_kiddo\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', NULL, 'pending', '2026-02-14 17:56:29'),
(223, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"BANU JAYAGOPI\",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"banujayagopi \",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SG5Gr41w1D58mI', 'pending', '2026-02-14 21:30:29'),
(227, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Aranganathan\",\"email\":\"aranga19296@gmail.com\",\"number\":\"9585533386\",\"preference\":\"listener\",\"instagram\":\"Epitome_of_happiness\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SG9wYkoFcNGPtC', 'pending', '2026-02-15 02:04:45'),
(228, 21, 11, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Aranganathan\",\"email\":\"aranga19296@gmail.com\",\"number\":\"9585533386\",\"preference\":\"speaker\",\"instagram\":\"Epitome_of_happiness\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SG9x87cFX0bHx6', 'pending', '2026-02-15 02:05:17'),
(235, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Dinesh\",\"email\":\"dineshvelu95977@gmail.com\",\"number\":\"9042252800\",\"preference\":\"listener\",\"instagram\":\"dinesh_chitra\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SGgrzYbK8pLyQP', 'pending', '2026-02-16 10:17:19'),
(236, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Dinesh\",\"email\":\"dineshvelu95977@gmail.com\",\"number\":\"9042252800\",\"preference\":\"speaker\",\"instagram\":\"dinesh_chitra\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SGgvOQUmqfVMAL', 'pending', '2026-02-16 10:20:32'),
(237, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Saravanan\",\"email\":\"rks.saran@gmail.com\",\"number\":\"9500116500\",\"preference\":\"speaker\",\"instagram\":\"Sonofmothernature\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SGhZCebh1Lwqae', 'pending', '2026-02-16 10:58:13'),
(239, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Infant aden \",\"email\":\"banu0509@gmail.com\",\"number\":\"6380576637\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SGjVhwYRiAe7sE', 'pending', '2026-02-16 12:52:18'),
(247, 21, 11, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Harini R V\",\"email\":\"harini.vsdh@gmail.com\",\"number\":\"9843239767\",\"preference\":\"listener\",\"instagram\":\"hariniiii.____\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SHgG1t2jIPZIEq', 'pending', '2026-02-18 22:20:22'),
(271, 22, 12, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"Sugumari S\",\"email\":\"ssugusakthi3@gmail.com\",\"number\":\"9629850967\",\"preference\":\"speaker\",\"instagram\":\"Sugu_Varun\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Varun \",\"email\":\"varunthirupathi@gmail.com@gmail.com\",\"number\":\"9443458766\",\"preference\":\"speaker\",\"instagram\":\"Varun_thirupathi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SLvlL4DI91h6fY', 'pending', '2026-03-01 16:06:25'),
(278, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Venkatesan R\",\"email\":\"rkvenkat.official@gmail.com\",\"number\":\"9597001088\",\"preference\":\"speaker\",\"instagram\":\"@rkvenkat.official\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SR1pN78wSu4yyH', 'pending', '2026-03-14 13:17:25'),
(284, 23, 13, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"Sivaraman\",\"email\":\"personaldmsiva@gmail.com\",\"number\":\"8940840931\",\"preference\":\"listener\",\"instagram\":\"sivaraman_aathi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Srinathi\",\"email\":\"personaldmsiva@gmail.com\",\"number\":\"8940840931\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SRvSKxia0Cd3gg', 'pending', '2026-03-16 19:42:27'),
(285, 23, 13, 2, 998.00, 0.00, 998.00, '', '[{\"name\":\"Sivaraman\",\"email\":\"personaldmsiva@gmail.com\",\"number\":\"8940840931\",\"preference\":\"listener\",\"instagram\":\"Sivaraman_aathi\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"},{\"name\":\"Srinathi\",\"email\":\"personaldmsiva@gmail.com\",\"number\":\"8940840931\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SRvVLjtJNYQxFd', 'pending', '2026-03-16 19:45:18'),
(286, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Balaji\",\"email\":\"balajisri2004@gmail.com\",\"number\":\"6374030266\",\"preference\":\"listener\",\"instagram\":\"im_balji11\",\"photo_consent\":\"yes\"}]', 'order_SRww1ofaRINvns', 'pending', '2026-03-16 21:09:15'),
(289, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Ram\",\"email\":\"ramasamykailash@gmail.com\",\"number\":\"9445610500\",\"preference\":\"speaker\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SS7ow76ERzhnN1', 'pending', '2026-03-17 07:48:10'),
(300, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"IndharManivannan \",\"email\":\"indhar2kk@gmail.com\",\"number\":\"8870874397\",\"preference\":\"listener\",\"instagram\":\"memories_manufacturer\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_STQ08B9dZOji8t', 'pending', '2026-03-20 14:14:15'),
(307, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Nandhini \",\"email\":\"nandhini.natarajan87@gmail.com\",\"number\":\"9655274653\",\"preference\":\"speaker\",\"instagram\":\"Nani.rajan\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SUdJOZIBm19oTS', 'pending', '2026-03-23 15:54:30'),
(312, 24, 14, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Vishnuprasath \",\"email\":\"vishnuprasathgu7@gmail.com\",\"number\":\"9566622118\",\"preference\":\"listener\",\"instagram\":\"@shavv7\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SVnWDavrpA2oCI', 'pending', '2026-03-26 14:32:35'),
(314, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"MUTHUPANDI J\",\"email\":\"jmpandi.postbox23@gmail.com\",\"number\":\"9344518443\",\"preference\":\"listener\",\"instagram\":\"\"}]', 'order_SVvtG0duCI4uvF', 'pending', '2026-03-26 22:43:56'),
(318, 24, 14, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"D.Padma Priya\",\"email\":\"padmapsychologist@gmail.com\",\"number\":\"8248622004\",\"preference\":\"listener\",\"instagram\":\"@priajagdish\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SWJCHNgrbNLhp4', 'pending', '2026-03-27 21:31:54'),
(324, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Prabha\",\"email\":\"prabhamonasri@gmail.com\",\"number\":\"9942332075\",\"preference\":\"listener\",\"instagram\":\"rm_prabha\"}]', 'order_SWTjTfKygrVM7q', 'pending', '2026-03-28 07:50:16'),
(326, 23, 13, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Susmitha \",\"email\":\"ammasusi257@gmail.com\",\"number\":\"9790560543\",\"preference\":\"listener\",\"instagram\":\"Susmi chitra\",\"photo_consent\":\"yes\"}]', 'order_SWawYb8mMfS6Ks', 'pending', '2026-03-28 14:53:30'),
(327, 25, 15, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"mano\",\"email\":\"a.vigneshwaran03@gmail.com\",\"number\":\"8939093259\",\"preference\":\"listener\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SnxXyCj7nW5zg1', 'pending', '2026-05-11 12:03:13'),
(331, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Azarudeen\",\"email\":\"mail2azar.as@gmail.com\",\"number\":\"9884070036\",\"preference\":\"listener\",\"instagram\":\"Azar.ajji\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_So6dekaMHWK8wz', 'pending', '2026-05-11 20:56:50'),
(339, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"s\",\"email\":\"sfsa\",\"number\":\"8939093259\",\"preference\":\"speaker\",\"instagram\":\"\"}]', 'order_SpagIz6qiNPRmk', 'pending', '2026-05-15 14:59:09'),
(341, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Niveda\",\"email\":\"nivedasierra1157@gmail.com\",\"number\":\"7995435964\",\"preference\":\"listener\",\"instagram\":\"Nada_sierra\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SpiQR5oEGOA1As', 'pending', '2026-05-15 22:33:40'),
(342, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Sebastian Pa\",\"email\":\"sebastianpadir@gmail.com\",\"number\":\"9677662301\",\"preference\":\"listener\",\"instagram\":\"\"}]', 'order_SppFJYTa89jpq0', 'pending', '2026-05-16 05:14:00'),
(345, 25, 15, 1, 499.00, 50.00, 449.00, 'EARLYBIRD', '[{\"name\":\"Priyadharshini\",\"email\":\"priya.ece2023@gmail.com\",\"number\":\"9150499789\",\"preference\":\"speaker\",\"instagram\":\"Priyaroxky\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_SpsE3SmZcgFfGD', 'pending', '2026-05-16 08:08:54'),
(351, 25, 15, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Sanjeev\",\"email\":\"sanjurya31323@gmail.com\",\"number\":\"8098517917\",\"preference\":\"listener\",\"instagram\":\"dharmapurisanjeev\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Sq8SW2t5CICHkj', 'pending', '2026-05-17 00:01:41'),
(352, 25, 15, 1, 499.00, 0.00, 499.00, '', '[{\"name\":\"Sanjeev\",\"email\":\"sanjurya31323@gmail.com\",\"number\":\"8098517917\",\"preference\":\"listener\",\"instagram\":\"\",\"photo_consent\":\"yes\",\"video_consent\":\"yes\"}]', 'order_Sq8USg4lD3fMdI', 'pending', '2026-05-17 00:03:31');

-- --------------------------------------------------------

--
-- Table structure for table `temp_members`
--

CREATE TABLE `temp_members` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `instagram_id` varchar(255) DEFAULT NULL,
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `payment_status` enum('pending','completed') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `temp_members`
--

INSERT INTO `temp_members` (`id`, `name`, `email`, `phone`, `instagram_id`, `razorpay_order_id`, `payment_status`, `created_at`) VALUES
(1, 'Wikki', 'a.vigneshwaran03@gmail.com', '8939093259', 'wikki_off', 'order_S7kcza3zxAlaJu', 'pending', '2026-01-24 07:36:52'),
(2, 'Rekha Senguttuvan', 'seng.rekha@gmail.com', '9941497372', NULL, 'order_S8EutuzcIbuDpp', 'completed', '2026-01-25 13:14:38'),
(3, 'Ram K', 'ramasamykailash@gmail.com', '9445610500', 'ramkarthii', 'order_S8R27jbjzWPkrW', 'pending', '2026-01-26 01:05:47'),
(4, 'Wasila', 'hamduwasi@gmail.com', '8056034574', 'Nataasha_rom', 'order_S8RKz85Mzh7bsk', 'completed', '2026-01-26 01:23:39'),
(5, 'Poongothai R', 'kothai.sugi@gmail.com', '9381383902', NULL, 'order_S8RTkitYq9qeT9', 'completed', '2026-01-26 01:31:57'),
(6, 'Saravanan Rajagopal', 'ursaran@icloud.com', '9686044400', 'ur.saran', 'order_S99s7mCikXyoHB', 'pending', '2026-01-27 20:57:32'),
(7, 'XnAvWqtPnwsWJTyB', 'ipe.g.e.met.6.6.9@gmail.com', '7627483639', 'AzjslkOQneGuuaNMpzpoQd', 'order_SBlvKMKuACQMlE', 'pending', '2026-02-03 11:28:56'),
(8, 'XnAvWqtPnwsWJTyB', 'ipe.g.e.met.6.6.9@gmail.com', '7627483639', 'AzjslkOQneGuuaNMpzpoQd', 'order_SBlvPQ9Cw7itAU', 'pending', '2026-02-03 11:29:00'),
(9, 'XnAvWqtPnwsWJTyB', 'ipe.g.e.met.6.6.9@gmail.com', '7627483639', 'AzjslkOQneGuuaNMpzpoQd', 'order_SBlvUqpq1aNZl0', 'pending', '2026-02-03 11:29:05'),
(10, 'AnYhJTfRZmYDswrIPfmko', 'u.tu.ta.quwo6.12@gmail.com', '8662919774', 'IyCkrdGumOfuBGLJqSao', 'order_SS76PX0z3NKCn4', 'pending', '2026-03-16 18:36:01'),
(11, 'AnYhJTfRZmYDswrIPfmko', 'u.tu.ta.quwo6.12@gmail.com', '8662919774', 'IyCkrdGumOfuBGLJqSao', 'order_SS76UqxVsNKWDj', 'pending', '2026-03-16 18:36:06'),
(12, 'AnYhJTfRZmYDswrIPfmko', 'u.tu.ta.quwo6.12@gmail.com', '8662919774', 'IyCkrdGumOfuBGLJqSao', 'order_SS76bANmZJu61z', 'pending', '2026-03-16 18:36:12'),
(13, 'sooraj gp', 'soorajgp15@gmail.com', '9962210810', NULL, 'order_SpZHEPkWpPbYzk', 'pending', '2026-05-15 01:06:43'),
(14, 'Oru Tea Sapdalama!', 'oruteasapdalama@gmail.com', '9384463401', NULL, 'order_SpaNHG2W8tnnIX', 'pending', '2026-05-15 02:11:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `member_id` varchar(30) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `otp` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `contains` text NOT NULL,
  `user_type` enum('normal','member') NOT NULL DEFAULT 'normal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `member_id`, `name`, `email`, `phone`, `password`, `created_at`, `updated_at`, `otp`, `otp_expiry`, `reset_token`, `reset_expiry`, `status`, `contains`, `user_type`) VALUES
(1, NULL, 'GOMATHY B', 'gomathyb4@gmail.com', '9176568570', '$2y$10$psn7kk3Jx4M5HMYZGSdvMOt7CFrEGVRk/PGcsvNx/VYQLCKd74a0e', '2025-09-05 14:01:00', '2026-05-16 04:19:58', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(2, NULL, 'Bhavish', 'iambhavishk@gmail.com', '9600317056', '$2y$10$BTKk9aDJ3ROgqX2qijIkj.qmJ07SwEdkZcOeY3Aa0pHhs3DcMSvcq', '2025-09-05 14:02:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(3, NULL, 'Afreen Salma', 'afreensalma07@gmail.com', '9566151390', '$2y$10$jno9vRHJMmMxn6FYRkRXKeq9Rs3agAqfd1bBiTdTC4kxlJ6BlAvJi', '2025-09-05 14:19:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(4, NULL, 'Lavanya Kannan', 'lavanyakannan977@gmail.com', '7708169577', '$2y$10$4dKNivIO4qn8iAeON2cCQezz8KkDiycOOrM.NdJr/58vffkX3IvZm', '2025-09-05 14:37:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(5, NULL, 'Amarnath L', 'amarlogu484@gmail.com', '9715167487', '$2y$10$VtRSPcntO9dyq0c7VJIrCuOfJIxZ.VNt7ffLDJs2lY3secBQWIMjO', '2025-09-05 15:49:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(6, NULL, 'Lekshmi', 'subathraacademic@gmail.com', '9072222280', '$2y$10$aVE56jadQvi/Xq2g1eNZnOBcY79UP32tmKNWWL0Wps5AhXcK3WrJ.', '2025-09-05 18:07:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(7, NULL, 'Akash', 'vakashv148@gmail.com', '8015136199', '$2y$10$mV42tPT1xPugwg4icw4yquSOIvV0hpL00ow2mNLlx198O57dUs0eC', '2025-09-05 18:07:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(8, NULL, 'Suhash', 'suhashvenkatesan1011@gmail.com', '9489447743', '$2y$10$1mJ/anAJ6NH9o21drOnpleX/hH3ylpy54XkflPGJN7d9xwGmkPYhe', '2025-09-05 18:07:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(9, NULL, 'Sugumari Varun', 'ssugusakthi3@gmail.com', '9629850967', '$2y$10$L3iOIOlNpQ5c6eRERar/vu2nwcuhUSJ2FKDFG2E1SvKsdVS9Pp4cG', '2025-09-05 18:12:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(10, NULL, 'Maheswari', 'mahejay24@gmail.com', '8610051176', '$2y$10$E62aOLdpHzrWWybIZtDapeAxT6wx235yY02s/8uwUbjb5sURLREii', '2025-09-05 19:12:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(11, NULL, 'Vidhya srinivasan', 'vidhyasrinivasanbba@gmail.com', '9600410746', '$2y$10$e/d4LL.gT3irp/GavqmG5u2TUAebtNOk4xx7.phpWLWOpKj7OqJ8O', '2025-09-05 20:39:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(12, NULL, 'Laxmipritha M', 'laxmipritha@gmail.com', '9080535063', '$2y$10$vik233naRGo5i6plcSf.WOqqxhOjMY7zwIZgXJbbuQz/VPI4vKfGS', '2025-09-05 22:10:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(13, NULL, 'Priya', 'cutepriya1996@gmail.com', '9791494685', '$2y$10$ZeiFsiaEmAyLZlZzX.YCeO0V.2jyvs0OvbMvIHC83G7Ts8wJCXCwe', '2025-09-06 00:19:00', '2026-05-17 00:30:40', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(14, NULL, 'Shruthi S', 'shruthisudha2906@gmail.com', '9445557212', '$2y$10$o3KKapS9WETa1iwGoyxZu.eAvdy2hHWVlvUjje1dsxbCluuwfRSwK', '2025-09-06 00:19:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(15, NULL, 'Arun Sarathy', 'krishvenkatsv@gmail.com', '8870484087', '$2y$10$foluqShXapw7MwUVrZWnpuHXRkV5Mw.IHGSmSb5q.b.Q6.t2Z6E5y', '2025-09-06 00:19:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(16, NULL, 'Shalini', 'subhishalini@gmail.com', '9600153103', '$2y$10$qHLVzfjLs6HBA0XkAbv0MOiaHhpLTwOkiuVz7wouldm1ByKRi1TyW', '2025-09-06 00:45:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(17, NULL, 'Punithavalli', 'kpvalli93@gmail.com', '9940826674', '$2y$10$T6e.0dbnrOYzTwdL57mqv.lzpbXxB22MuFNLWn8bcS0f4uX.q5A3S', '2025-09-06 01:12:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(18, NULL, 'Vigneshwaran', 'a.vigneshwaran03@gmail.com', '8939093259', '$2y$10$Usdj6.XIMCBBrzaPhhfSGuUbDvbz6bGsAbl0IdSnqVphiNQOVk3DO', '2025-09-09 18:02:00', '2026-04-20 00:37:55', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(19, 'OTSM2619', 'Wasila', 'hamduwasi@gmail.com', '8056034574', '$2y$10$Z7iMArNVavelK.aZnnp13eLMxf8sJMUm6VqCLyBb4XcUEYqiLH/yS', '2025-09-09 18:11:00', '2026-02-28 00:47:24', NULL, NULL, NULL, NULL, 'active', '', 'member'),
(20, NULL, 'Dharsana V', 'dharsana.v04@gmail.com', '9994707288', '$2y$10$LMn3fN9fWay5XHX21BZ7FOtDQ62QboB3VOZHx6USEPJfXEpH9ZOKO', '2025-09-09 18:12:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(21, NULL, 'Praveen kumar', 'Praveen71989@gmail.com', '9003645144', '$2y$10$R5NLg6y9ldhjfGPGoYLQR.p0s.uXO.0TAAwI05PiifOb7rla/SGla', '2025-09-09 18:40:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(22, NULL, 'Kathir Prasanna', 'saransara789@gmail.com', '9788746932', '$2y$10$NbyDhRX9Fzlik5VeEQJGYul3sCZJVsppUXDFoQUr0BstyRh9bYXPm', '2025-09-09 18:53:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(23, NULL, 'Jenitaniya', 'jenitaniya1999@gmail.com', '8668034165', '$2y$10$p/6tf/24YRvBKvnOpfcGDOpk7YIjtVsYdC6972aKTtjMfB0XWMe12', '2025-09-09 19:04:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(24, NULL, 'Kanimozhi sarvaratchagan', 'kaniratchagan@gmail.com', '9600173053', '$2y$10$T8.YvZd3Hv5eM9ByPWaBgusZjqi6QHDolyeTM.z4PJMCXlvB3l26q', '2025-09-09 19:22:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(25, NULL, 'Ram', 'ramasamykailash@gmail.com', '9445610500', '$2y$10$h1ld.PkJAqRX556bmC1QhOuGayOevZt.4J5BT4kUPG/5S7JAbGIKG', '2025-09-09 21:01:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(26, NULL, 'Nazren Sam Roy', 'nazren.roy.writer@gmail.com', '9790445427', '$2y$10$OCmRn.tSpv/S59S.buf9NuEgkIOKaH.XVv.FYMzaqUNqLDuM.X2qq', '2025-09-09 21:05:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(27, NULL, 'Madhumathi. H', 'madhumathi.meetings@gmail.com', '9962172724', '$2y$10$C14Atckjk75F4aoDOlwNeelwKV6hL0/Y/i1tuw8dYE8RjtIfzQ0Ve', '2025-09-09 21:44:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(28, NULL, 'Chandrasekar', 'chandrasekarsoundarajan@gmail.com', '9790808680', '$2y$10$q8YDZfCNxi2YofukZtfjC.JdlNN6JiZjvVdKIIu1np5zDe0Lv9MvW', '2025-09-10 00:53:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(29, NULL, 'Karthick', 'sr.karti@gmail.com', '9944365142', '$2y$10$lEWHCW7EDlnqGyKBHD7k0O3n0YlzDQEM1/jygLR6f1mqfwRayijie', '2025-09-10 13:15:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(30, NULL, 'Sowmya Mathialagan', 'sowmyamathi28@gmail.com', '9884750042', '$2y$10$KF7QXPt8NcRHTC4rGLMY4.XWvOsls4MY1GNUs7MwXyAx0nKaAYEdq', '2025-09-10 18:58:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(31, NULL, 'Avinash', 'avinashanbu@gmail.com', '9952952637', '$2y$10$IIve7gg/ewNNpHYgc1HSyOsTVl1R8QXEXZSCaHBs03Nd5TzNB0Dhm', '2025-09-10 19:24:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(32, NULL, 'Vijji', 'jovitchi07@gmail.com', '9840844484', '$2y$10$BXwQFYdEodI/mYT1XKJEfuZzAX8zvmVGanC.rjNDxiALoBJpxMkhe', '2025-09-10 21:32:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(33, NULL, 'Sai Prasanna', 'vspvenky7@gmail.com', '6380519016', '$2y$10$A9yvH6ToMhFabnQ61cxeBO/xQ61mVsrbDoh0IurRtV4kVQnI.TlvC', '2025-09-11 02:54:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(34, NULL, 'Karthikeyan Maddy', 'seemaasizzler@gmail.com', '8012299932', '$2y$10$sUSc8mNPe9xAJjCPbbh/ruid4Vsw/BMn/ROSCTPfEf9eoxl76BVY.', '2025-09-11 23:35:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(35, NULL, 'Sneha', 'text4sneha@gmail.com', '7904614464', '$2y$10$BEkHYGHB9HkxZ5nWHR/kbOlAXxbhqhzomOHHUl78xBMEIO567faO.', '2025-09-12 19:29:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(36, NULL, 'Gaspar Silva', 'gaspar_silva2004@yahoo.com', '8342848393', '$2y$10$A6Js/2N2P3l/2.F2NU0z7.OQ7wb7Xp/3.pFlWH8b4ZvL6WpQCqlgK', '2025-09-12 21:18:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(37, NULL, 'Daisy Silva', 'daisysilva4@yahoo.com', '9444771526', '$2y$10$MN23HGYyJdNE1B1i7wLgHeUtJ.kpml1A2encnziixu3Ba6732MBF.', '2025-09-12 21:18:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(38, NULL, 'Dharsana', 'dharsanav.v04@gmail.com', '9994707288', '$2y$10$vXnz.rVaKgJ/NijeWQN2d.OsV.eFPIW0dD37iexMiYNKym3gEqKWa', '2025-10-02 12:01:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(39, NULL, 'Sharan Mohan', 'sharanmohan25@gmil.com', '9789541361', '$2y$10$WZmt9eBwczNWumDi50XPUOHflNTls61nKap3Et9KgkNuFeHAE.5sm', '2025-10-02 15:19:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(40, NULL, 'Madsen', 'gsvijay1999@gmail.com', '9600043238', '$2y$10$MyVOg2EXbp2OXEMjQCPhMeeHa2CLWBaI/QCpMaGqn6IYWwT3ZbkRe', '2025-10-02 17:51:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(41, NULL, 'Abi', 'vijaymadsen16@gmail.com', '8667307768', '$2y$10$1SB6BifsXAdPDrXB6s1vdOzutCGHO9NHAQ49yRKT5m86/f6UXuGlS', '2025-10-02 17:51:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(42, NULL, 'Shakthi', 'shakthi3014@gmail.com', '7305874669', '$2y$10$OxDvC81fmcPA90sjSAutUOx8xvsIukWd5PpHQHjKe43c3QKsgUVva', '2025-10-02 19:56:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(43, NULL, 'Vignesh Subramaniyam', 'vigneshviki07@gmail.com', '9629859495', '$2y$10$Qe5bDnp6BDxBosJdwRS8k.aie3tofQFVEXtFVK82jPtOqyjSWKjJ.', '2025-10-03 12:37:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(44, NULL, 'Rajesh Samudi', 'iamrajesh12@gmail.com', '8056627081', '$2y$10$XQE2L4dO7IFyd/Sh.7QUiuP6wgTWJW/JmYZBq9c5SnMWvhRWJ9Ary', '2025-10-05 05:02:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(45, NULL, 'Idhazh', 'poovithazhm@gmail.com', '9962082696', '$2y$10$Vi61SR1Ngg0TDcrG4xcNEOGbfQ4sYPTmQx.dGbcg6H2iTWX1nBfFC', '2025-10-06 17:59:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(46, NULL, 'Angelina Lavanya', 'lavdec1612@gmail.com', '7010487318', '$2y$10$0x070dObz2YHz3b5tFU/tu8YrvnJRDBAkT8.Duhpr/BCXcMVWI8wC', '2025-10-06 20:46:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(47, NULL, 'Mukilan Mohanachandran', 'mukilanmohan13@gmail.com', '7339033414', '$2y$10$4DfKIchtb8aiYaw.vp5osupZTCCpiRfkYCdfwhOaWptFtVH4CiAvS', '2025-10-06 23:17:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(48, NULL, 'Vishnu Vijayan', 'filmmakervishnuvijayan@gmail.com', '9566084066', '$2y$10$NJAPGqD7Ci6Okg6.J2JBneLNWslGIP.jIGTwFx116am7TPVAGiTCG', '2025-10-07 12:39:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(49, NULL, 'Benedict Danny A A', 'benedictdanny02@gmail.com', '7395906878', '$2y$10$8tLxdLjOiUcOIGbQofAvEuB0r.G5eayGWHoFRZecEAETDniANvovW', '2025-10-07 14:49:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(50, NULL, 'Sarathy Krishnan', 'sarathee88@gmail.com', '9786599159', '$2y$10$QgNKRfG8sxb2TNePq51Z8ucqcx6xxsJskIQaseT93VN8Akl7Ycwo6', '2025-10-07 15:14:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(51, NULL, 'Lakshmi', 'lakshmi.diyapooja@gmail.com', '9072222280', '$2y$10$NMZdfKCDWT9CyoDphSyjfOTJetbUGTmYfhQT88octUqqVGnyyTAPe', '2025-11-01 18:40:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(52, NULL, 'TR', 'tamilv015@gmail.com', '7502001510', '$2y$10$4X/79Rjo96pbuzCCVAHGi.9xcVXuS2wLxV7pcKuVespdlv7Olp7yG', '2025-11-01 18:51:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(53, NULL, 'Varun T', 'varunthirupathi@gmail.com', '9443458766', '$2y$10$kfv26b8fB9Oqan5wJ5eMiuN.VTdbzb22lUuDEBQCDZ66SWzuwNA5G', '2025-11-02 12:16:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(54, NULL, 'Nivi', 'nivepal.designer@gmail.com', '8870971231', '$2y$10$Tb9oZ6vlFqepE//EL3yEwebI9E..m/EvH0.TVOzZSQrwC.LX3bzae', '2025-11-02 12:17:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(55, NULL, 'Balamurugan A', 'balamurugan3199@gmail.com', '8870021425', '$2y$10$72n9h6el.6P4lOClJnbO2uW.1KXEa3X4PzWPUQf7QgAbN9Vdvsokm', '2025-11-02 19:51:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(56, NULL, 'Sharon', 'kezsharon@gmail.com', '7550283486', '$2y$10$Aj30ZKFrQw6rHWKydkm24.KONaDunbIOlO84AUaDl16wyw6ID3IuK', '2025-11-03 16:16:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(57, NULL, 'Aafiya', 'aafiyauvais@gmail.com', '6379584879', '$2y$10$ACb410pi92SR2xEg2hEARO6F5ofGjAxM3OVHnLHSSM6X0pjF1llXi', '2025-11-04 19:09:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(58, NULL, 'Shyamkumar M', 'mshyam1211@gmail.com', '9150155684', '$2y$10$K4axdOy0zVmEgolwdwU5VexeMUHMVwOnyj5KwFNQ81BorD9RXRFWy', '2025-11-05 09:27:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(59, NULL, 'Divakar', 'diva.95520@gmail.com', '9962195520', '$2y$10$agQimp5OWfozLXuwCGYNuuUYLps9qAKkWcG1Cl4C8SB/733PaM9OC', '2025-11-05 15:04:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(60, NULL, 'Keerthika', 'ksindhia@gmail.com', '9884066928', '$2y$10$y/W.PcmSjFsRYLCnvbYZEOGt79mblP/Zjm3rKwcISYO9hqXxieNUm', '2025-11-05 15:04:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(61, NULL, 'Sharathkumar S', 'sharathsnk@gmail.com', '7418765114', '$2y$10$NIwa9jPk6dgcHBmPjpBe8uGBd5jlaCdlpxU8H7GzhSOqSGxh1tggS', '2025-11-05 15:04:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(62, NULL, 'Revathy G', 'revathy9952@gmail.com', '9677296852', '$2y$10$VNnfU1reDf95Qexd/9nVFecnj/.BK1wJNR7Aq3GGLZ9pVjuykXgRS', '2025-11-05 19:11:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(63, NULL, 'Maria Juno Maclin', 'juno0692@gmail.com', '9176333130', '$2y$10$hC0B3kSW7W0M.NhVuLpmJ.RoqTwLZb9xpQ7pgIomLbZ8YfbzNxzvy', '2025-11-05 20:21:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(64, NULL, 'Thiyagu', 'thiyagujayaseelan@gmail.com', '9003069152', '$2y$10$q8y4I3A4H/98zq4eG/sh../7ctaaL2GH8P5BkcQSjM3yVthTCDp8u', '2025-11-05 21:02:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(65, NULL, 'Akshatha', 'akshathadoreraj@gmail.com', '8105760884', '$2y$10$pTM6tIDforu5Y4gE4akx2.x5R/emL/OvKUCpdw2wXCQeyk6UgUq96', '2025-11-05 21:24:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(66, NULL, 'Swathi D', 'swathidurairaj14@gmail.com', '9150266039', '$2y$10$rglM93nKDsDGbvwA0UdS7O1GZWwaGjeoRGKOr8dPaqg7cNG7HyjF2', '2025-11-05 21:24:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(67, NULL, 'Mazhalai selvan', 'mazhalai7@gmail.com', '9003428076', '$2y$10$dWJAocVZI0CT6Lru.MwY4.2d8TA0gOSh5jLoJ6CI7yRtla3zqUOvy', '2025-11-05 22:15:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(68, NULL, 'VISHNUVASAN', 'm.vishnuvasan@gmail.com', '9791642724', '$2y$10$RnqTFeMDbLkmCgbZ8.HzhecUpfJ.ZoMzw80hGkY4VHCbU0eycbHYG', '2025-11-10 14:46:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(69, NULL, 'Rupavahini', 'mailstorupa@gmail.com', '9566226781', '$2y$10$7PlOFyw1GC7ho.O2vDwn/ud/bEEeSTo53L8TUbRGoFnyjI0Ywc5g2', '2025-11-10 19:18:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(70, NULL, 'Anirudha', 'anirudhakabilan21@gmail.com', '9884959266', '$2y$10$Z5rLy1Z/yQ8z508ZXGKP/.6/RBcNMYtQWHV/rTDpiZWCS6f3Rv2wW', '2025-11-10 19:56:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(71, NULL, 'Vinod B', 'vinodbharthi1997@gmail.com', '9941098144', '$2y$10$qg0YhIr9ZBStKOPHyEEp1upQkcdRa6.1Hr.2hhWq8O0imrN1TfnPS', '2025-11-10 21:55:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(72, NULL, 'BALACHANDAR', 'balachandar235au@gmail.com', '9659583271', '$2y$10$fZAnbJOCqk0lOWejiYwF4eSCvir/IqWFwVbM9TVojhQfVyJUprEwi', '2025-11-11 00:31:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(73, NULL, 'Muthukumar', 'muthukumar@thefeathers.in', '7845798488', '$2y$10$KwvB4E8L5Bovu3YD2mcjkeUUNDppT3hGWGmEs7wqO0pHBqrIE7pta', '2025-11-11 18:11:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(74, NULL, 'Shobana', 'shob4ya@gmail.com', '9884646263', '$2y$10$OpWcYDYu84LeT97fzM8OWuPWHI/dsLrqlTY.pQTpQ6iKzSPNeFM2u', '2025-11-11 19:51:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(75, NULL, 'vivek raja', 'vivek16@gmail.com', '9962837767', '$2y$10$tq5B1MZIK9RqREKLzhYQD.m4UYMXtH0r309lPGIdKHDslo1DmCMPW', '2025-11-11 22:58:00', '2025-11-25 17:12:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(76, NULL, 'Saran', 'ursaran@icloud.com', '9686044400', '$2y$10$ZqDHBlYj/N8jXlRTwac.1.yon7Qv.ZQe1SH5Y36cUAtCcFp2mQPcm', '2025-11-11 23:52:00', '2026-01-27 01:25:03', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(77, NULL, 'Muthu', 'muthu14mp@gmail.com', '8883344139', '$2y$10$VmJ1i.Y.HvJ35CeHFX983exaytRCz4w1LdcNSVHbNJ7ubLenSG9eq', '2025-11-12 00:53:00', '2025-11-25 17:20:06', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(78, NULL, 'Jhanani', 'jhanani0908@gmail.com', '6383045328', '$2y$10$vwcJukUQVHEOJwoFnWeNH.fnp3bTXh2HO2q.5O8H1WY53IzAILjoW', '2025-11-12 08:31:00', '2025-11-25 17:20:00', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(79, NULL, 'Devi', 'dhevibalasubramanyam1918@gmail.com', '8778178413', '$2y$10$lo7jD1vOktbp5sIWvp8/buYY3UX4Ne1.svBfqLu/2D.pdTakKPPNW', '2025-11-12 12:42:00', '2025-11-25 17:19:53', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(80, NULL, 'Aravind', 'mailtoaravindnathan@gmail.com', '8939079268', '$2y$10$I1ZS1xBIZGvnih5oPs2cfe0vZz.WyfDcQbhR1dWDCWxZXBvNIWfx.', '2025-11-12 16:06:00', '2025-11-25 17:19:36', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(81, NULL, 'Kavipriya', 'kavipriyadigitalmarketing@gmail.com', '9345698614', '$2y$10$bQHkbbWmaNStFIMvJR/3I.PWcC6LjgrXXMJEl4JhwnwYgNJBB7m4q', '2025-11-12 17:55:00', '2025-11-25 17:19:17', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(82, NULL, 'Aishwaryhaa Y ', 'aishwarya.yoganantham@gmail.com', '6382642962', '$2y$10$x1szkpl4scGxB/e9jpzd0uxejv.s2fQhyVmcEP8wW9P8R1E.NW6h.', '2025-11-29 06:00:27', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(83, NULL, 'karthika', 'karthikasg0@gmail.com', '6384778032', '$2y$10$CRqKIOfPAafSWHJFTUbOBekZMXsqys6mgd4S9DUMz2QFdcZBfRkJi', '2025-11-29 06:42:27', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(84, NULL, 'Shaalini S ', 'shaaliniselvaraj12@gmail.com', '9080422330', '$2y$10$4F2zhx.xN3/6J6HLQmvxJ.oJnkAS39awwU8TApxZzvjOG0RtsQzrq', '2025-11-29 07:25:42', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(85, NULL, 'Anand', 'ramakrishnan.anandkumar@gmail.com', '8072982811', '$2y$10$MAx/S12SriBMjkTamZxXeOiswMGljYZS7y32WyYdTnFoTsj.HNHi2', '2025-11-29 08:11:19', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(86, NULL, 'Lavanya', 'lavanyarajkumar18@gmail.com', '9952020901', '$2y$10$cqaIpLMgkyHXPG7IE38AXuN8iiynOlW9LYjq0vnx5JO8PjtPC3S.u', '2025-11-30 04:55:48', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(87, NULL, 'Subashini Kalar Babu', 'subashini2889@gmail.com', '9790740278', '$2y$10$TdcMsBADXpLfKl9T6e88Re7cSB81Vx9yfBzsyDBVXN98O9VlEA/26', '2025-11-30 05:24:16', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(88, NULL, 'Tamilselvi', 'dr.r.tamilselvi@gmail.com', '9790201229', '$2y$10$W4TItmfVMzA8dwxXk.RbruBlYzey1pWve4NrLFPi8cc6H.l//KMBq', '2025-11-30 08:07:38', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(89, NULL, 'Ashwin balaji ', 'thisisashwinbalaji@gmail.com', '8428521152', '$2y$10$VA4t8K7QRmyPquYr0R/xo.co0Xq.I3xEaarRUSq0Hu/3jF6dSTxfG', '2025-11-30 09:36:30', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(90, NULL, 'Jayanth Murali V', 'jayanthvijay24@gmail.com', '9445998410', '$2y$10$D2QUmUK1tZ3Q3avjJME/reyAN2zt31WsSZN6Rza3fj5CJem2TxdZ.', '2025-11-30 09:44:05', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(91, NULL, 'Karthik', 'ponkarthik.kumar.r@gmail.com', '9043004430', '$2y$10$JwQuXVsdHyoE.DAAiVqZfe3KnbemQO8A0NhRy5EyeEIhN.rkzuXyW', '2025-11-30 10:01:50', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(92, NULL, 'Damu', 'sathdam143@gmail.com', '9566881825', '$2y$10$EF05b8TLLihhaVctPxuOfeEMMyJjr6byhEqnbEXnECi4kvXDMXe.y', '2025-11-30 14:08:27', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(93, NULL, 'Apoorva Prabakaran', 'apoorvavp1200@gmail.com', '9629720541', '$2y$10$py2O363urPv82gqiQSnT1.PFdG9GYqqi1BL2GN6UB3tgEWTg2p4a2', '2025-12-05 09:13:25', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(94, NULL, 'Eswari Thirunavukkarasu ', 'eswarithirunavukkarasu@gmail.com', '9171550298', '$2y$10$wo0QSRe20IElniE9ihC0rOud1Arr4tZLG4JEjGLNmde6.xX6SnqZ6', '2025-12-13 05:49:37', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(95, NULL, 'Deepak Kishore', 'deepakkishore@live.in', '9952766769', '$2y$10$B12R1UreYEFWe.8jw43pzuAl2r0xYapgwXbwTc/VGuSoBXJaO8p.O', '2025-12-13 12:28:27', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(96, NULL, 'Niranjana R', 'niranjana2618@gmail.com', '8056344717', '$2y$10$UHGtjEu80yjuWvDEVuLm5.6MEIToGnz02dcoeP3ooQFJ6rmQVhpEG', '2025-12-15 14:02:48', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(97, NULL, 'Akash Venkatesan', 'vakash148@gmail.com', '8015136199', '$2y$10$8r2kfzX.vvK.2i03e65Jluc7NM6UblizJ2EwVse.uq8UguvI5T7tC', '2025-12-15 14:07:54', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(98, NULL, 'Vidhu', 'vidhusri@gmail.com', '9369426832', '$2y$10$k1dzEnKusuoyI0p.Jr04se0/xEy6B1jhrKK7xh8IRKIrICDH9u9Rm', '2025-12-15 14:08:54', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(99, NULL, 'Aishwaryhaa Y', 'aishwarya.yogananthan@gmail.com', '6382642962', '$2y$10$h8XmtxbbEm4HXpIW4AKMbu2OcU1rV8UwEzOgNrhn5ZqhR2863Eq/G', '2025-12-15 14:12:09', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(100, NULL, 'Manigandan ', 'Maniway6@gmail.com', '8428502227', '$2y$10$lXsOoPqPlJx2l10XCekIhuYdYRZbXrbm5o8DqtjEUES59if7AQA7W', '2025-12-20 13:06:53', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(101, NULL, 'jai aakash ', 'jaiaakashaj@gmail.com', '9791267345', '$2y$10$9Lv3KKt4.2tt31yka6Myy.AiPVq2WCX56RHewPh0iZvsx8w6cjtZ2', '2025-12-20 13:10:27', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(102, NULL, 'Abdul Salam M ', 'salam14698@gmail.com', '9176935320', '$2y$10$fDv/fAh7g6GXRHuPg83Rguife5mgbm4SV5kLu6gXx35rVdxNLoM7G', '2025-12-21 06:52:54', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(103, NULL, 'Harish', 'haloworksat360@gmail.com', '8248826355', '$2y$10$rbqPSs9O84Qo4I35FR1co.9etMbUIHvJr1MknjrxuoP6q6womGWbq', '2025-12-21 12:56:48', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(104, NULL, 'Vignesh Kumar SD ', 'sdvigneshkumar12@gmail.com', '9092607246', '$2y$10$fj/L8A0ALwC394wRW5.RtOY4PBcHssYZolK/ai4X5.2XUANcNuKmS', '2025-12-24 03:23:50', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(105, NULL, 'Mathivanan', 'mathianush2798@gmail.com', '7010284518', '$2y$10$ZhF3sT.LHxYgIVhBXpQRduafv0KZW48Kp2nEN10egGEHPOtS1JHga', '2025-12-24 14:57:39', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(106, NULL, 'Abinaya R ', 'abiaqua28@gmail.com', '6383896838', '$2y$10$N78a1vD6WdWUYAiwZh6Zhe/Kre6DImK1a4b8ON/1Ag5OAf1Oo67/y', '2025-12-24 16:52:14', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(107, 'OTSM26107', 'Poongothai R', 'kothai.sugi@gmail.com', '9381383902', '$2y$10$sMgBIXMpBhTINSYopQNn3.Oi2zs63kewVRQtuw4Upb1eQNxcZlwe2', '2025-12-27 04:47:03', '2026-02-12 04:54:24', NULL, NULL, NULL, NULL, 'active', '', 'member'),
(108, NULL, 'Madhumathi.H', 'madhumathi..meetings@gmail.com', '9962172724', '$2y$10$WLM9YgpOTd3.hAc7OPnpp.BB0uhnjGYkQYoPbeo5eHk2hrBy3yKNi', '2026-01-03 15:23:41', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(109, NULL, 'Swapna Arulraj', 'swapna_arulraj@yahoo.com', '9884420912', '$2y$10$3RpeFNfrftw6fQA6QvHeHe8NRZzKcchmdSFrgMlmD0eHJJZNQwAvq', '2026-01-03 19:41:42', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(110, NULL, 'J', 'cgayathri089@gmail.com', '9884817889', '$2y$10$K/KvwzbKv.vcwtljsVsAreN3Vk2DavnJBdx7m6ERhzRAPHDGF4lCe', '2026-01-04 08:27:24', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(111, NULL, 'Ajay Babu', 'ajayab2509@gmail.com', '7200292002', '$2y$10$xq6TwM3i8TQMSQmRx3qoeOjVKZZhwlpADj.Q31SBzyLgdDgjprkd2', '2026-01-04 11:19:27', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(112, NULL, 'Harish', 'harishtheneoteric@gmail.com', '8248826355', '$2y$10$UEh7vaXfAYpc.F.KiGjtmO2f4xbAFI.PfYvkE9jMQJvXi1YHyOwce', '2026-01-04 16:08:35', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(113, NULL, 'tharun ', 'tharuncool48@gmail.com', '9360812041', '$2y$10$wnKr8/9PQETpbKwjFI94kexl.qskQjUfqc53Ike.tQ0GmQW3Nf8M.', '2026-01-04 17:09:05', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(114, NULL, 'Karthikeyan', 'karthikeyandurai77@gmail.com', '8220001474', '$2y$10$s9PgBhNU2oXQg9dagJ/s0OfP4.XK915JIyvtQ/wpDboHR4drC.EmG', '2026-01-06 09:00:26', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(115, NULL, 'A.K.PRAVEEN', 'artistpraveen16@gmail.com', '9600191690', '$2y$10$o6IY2yrOnfGmv5QvPkHmg.YT8vLdpq8YR9oCNqVU7uK5SnhMSGRLK', '2026-01-07 08:11:06', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(116, 'OTSM26116', 'Rekha Senguttuvan ', 'seng.rekha@gmail.com', '9941497372', '$2y$10$rEjxh5j4GP0rr.noDbNATeYj1NHN.ZezbaCX1LGpXGnlp3qm.uevy', '2026-01-07 15:57:36', '2026-02-12 04:54:27', NULL, NULL, NULL, NULL, 'active', '', 'member'),
(117, NULL, 'Rakscana Shanmugam', 'rakscana.tsr@gmail.com', '7550109255', '$2y$10$1QTpE3JiBmjX34.2e/9KgOPxbBLJ/ckBohWOnGCBDgK.KmHpZF/Iq', '2026-01-08 04:17:14', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(118, NULL, 'Simeon', 'simedavewesley117@gmail.com', '8072971182', '$2y$10$4S0gGqfQ3sXRI2tOYVnZ4uvqQV5uR.wdkkv3sqlkMo9uXeajHiDIu', '2026-01-08 06:23:45', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(119, NULL, 'Jithesh ', 'jitheshleoprince@gmail.com', '9894946131', '$2y$10$ZQHlOO1iDvcB5wXhRxiOReaLSB3zCCV97NMnMX8kfjYcGd7htR7zu', '2026-01-08 06:50:20', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(120, NULL, 'Aldo Xavier', 'aldojan97@gmail.com', '9962639400', '$2y$10$MLD6Ho1kqkrpgjaoXsdJ/.2E3qlKo.eDnBpub6ALekLioUhZNJLai', '2026-01-09 06:53:55', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(121, NULL, 'Aishwarya mohan', 'aishwaryamohan8900@gmail.com', '7397423729', '$2y$10$amjVF9JbZS/6S5rXJx.0LuX4qUmSSV0rAHI28TXpWm/dWhBPl8bou', '2026-01-27 20:16:45', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(122, NULL, 'Hari prasath ', 'daikin.hariprasath@gmail.com', '8754594583', '$2y$10$fFidAsEqErZn2DyJfylOR.i3ufBXXLmoVT8TUnTl2L8i.wy6WUCaq', '2026-01-27 21:54:47', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(123, NULL, 'Shadu', 'shadusaravanan@gmail.com', '9500804077', '$2y$10$zWLdWiQcrky2jgFk/ufgHOXPdPYBuyutPEsHTl07l5Vbfz8H/D6n6', '2026-01-28 13:07:52', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(124, NULL, 'Priyanka', 'Priyanka24ravi@gmail.com', '9841724892', '$2y$10$ROaHj49XZqnZe9ORvwsvguwsaTRq3PmsPJCehK1PIq2gYBdvxPpSK', '2026-01-28 15:06:04', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(125, NULL, 'Revathy Naidu', 'brevu04@gmail.com', '9841233300', '$2y$10$0UBUfJ1X7PfAYfPpq/BJ/.QExegrIDKL289en3IHT5lvRWin2oo52', '2026-01-28 21:00:51', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(126, NULL, 'Aaditya', 'aaditya.headboy@gmail.com', '9958850179', '$2y$10$7Wlus.JKFZmOeFuA1C9cGOhrH4KRXIaqH5i7B1VGnrTcrwVNf48.S', '2026-01-29 20:04:34', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(127, NULL, 'Nauman Naushad Naushad', 'naumannaushad11@gmail.com', '9176475529', '$2y$10$yco4XOhoH5zm5TXZ2aFJRejLd27p2nhNlAPV4oxpBOTXq3WNiIi.m', '2026-02-04 14:50:27', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(128, NULL, 'Kannamma ', 'kannammavenmani@gmail.com', '9597548820', '$2y$10$7O00HJlS2njlmHWhBk/JAOH0qJeG21v6xDUWeBxbQdx2E0/bDf7Ky', '2026-02-07 22:27:14', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(129, NULL, 'Sneha', 'yesneha.su@gmail.com', '7299100010', '$2y$10$zt7bXMUFhOIlg0r.Gh4ZpuNC5brfmRrETXwGgtCGtfhud5SnSxPNe', '2026-02-14 18:10:43', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(130, NULL, 'Cibi Agnel', 'cibiagnel1996@gmail.com', '8056210504', '$2y$10$OGQvwCbt.l97Q.AP9GeTzu7XsYJZjCzbixivInKUU1UgHUJWQd6na', '2026-02-14 19:49:17', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(131, NULL, 'BANU JAYAGOPI', 'banu0509@gmail.com', '6380576637', '$2y$10$Xxmq7WJwkSDpcM.8sMsrCO5EyE4uEGvf4DK2ZsDhFwKMYC.5PUHuy', '2026-02-14 21:31:26', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(132, NULL, 'Aranga Aravind', 'aranga19296@gmail.com', '9585533386', '$2y$10$onVlvDXCtzQKDsrzDGlr3uw8IariYlyLKUkH9LMfoGoChX9gFifBO', '2026-02-15 02:05:45', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(133, NULL, 'Manikandan', 'catchasianhawk@gmail.com', '9940595439', '$2y$10$ZCrvgsvVp04aPq/ZHWxXLuj8nYLA4wYj9k2HmlT57pqdMOIKiL/Pi', '2026-02-15 10:34:21', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(134, NULL, 'Vaishnavi', 'vaishu.aravinth@gmail.com', '8248332157', '$2y$10$fZn06Nj.6qsYcZcThMhDteAttovrmjZ9OWdSPsg2.HcP04.HyZVu.', '2026-02-15 19:03:45', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(135, NULL, 'Shobana', 'shobanam025@gmail.com', '6385117780', '$2y$10$.8s/gsiiMtC0X1t/AZ9W/uJyLctFuyfCPzIrEkX6riRjLQYw.dBvO', '2026-02-16 07:08:52', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(136, NULL, 'Dinesh', 'Dineshvelu95977.@gmail.com', '9042252800', '$2y$10$1MG213SnfVAZ.kq7VwHJxuAVoUGpCRZDpalo3yU8c36JQdFpEtgla', '2026-02-16 12:04:48', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(137, NULL, 'Gopinath', 'gopi.daks@gmail.com', '9789992689', '$2y$10$iIBjvPEGLnlWny4tbg9NUusdS6UDAP4fKZHEJzPu3wzptlFktNzvq', '2026-02-17 11:23:18', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(138, NULL, 'Saravanan', 'rks.saran@gmail.com', '9500116500', '$2y$10$W1ASQPGa2Bs9s/4M7cTHQ.JEDI0200wD3KGvZWEdVvDl/iWK8bPqK', '2026-02-17 23:10:11', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(139, NULL, 'Jathin L', 'ljathin19@gmail.com', '9003285518', '$2y$10$JsTjjfgT7aentnm9OLWmFuP5k7BTpWjM514bxCMG1fQ.oYKhYUTYm', '2026-02-18 06:15:36', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(140, NULL, 'Harini R V ', 'harini.vsdh@gmail.com', '9843239767', '$2y$10$7z3AOzdQnM0mHiPZ/JHx4uHAdEYTqE5kOceqyf7GTxaaPerLJKA2i', '2026-02-18 22:34:16', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(141, NULL, 'Jayashree', 'jayashreeramanujam@gmail.com', '9940298507', '$2y$10$XnC.eVBUJqAbQQUMXdbYEuMWMK50j8ewsdrlHecxjjz5sMaV8tYo.', '2026-02-19 12:23:18', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(142, NULL, 'Ambika', 'ambi.durga1004@gmail.com', '6369986782', '$2y$10$UPM75RB/35tBEj/V.U/efeODdqfA03ebf.36HyKsFvUcXBR3NiDce', '2026-02-28 13:15:17', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(143, NULL, 'Cyril ', 'cyrilpratheep.ryu@gmail.com', '9500350035', '$2y$10$CPC1II4yQqmsuot5wb2qWekDDWptcfGCD3XacqLemY2RrT2oaijFm', '2026-02-28 14:56:04', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(144, NULL, 'Mohammed ', 'azharudeenazju@gmail.com', '9500010500', '$2y$10$a3Kg3X1f.iegc6Ka1h.04OVkbTL46lIw99cg2x7mt2pSKncPtPMQW', '2026-02-28 15:29:19', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(145, NULL, 'Viswa ', 'viswathi08@gmail.com', '9791800713', '$2y$10$pkamNVbCk8joj8WCCEq/jujS1LuX3A.fpOAw6b5aUXGf9TURhF5GC', '2026-03-13 22:25:48', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(146, NULL, 'Pranav Kannan', 'pranavkannan2404@gmail.com', '7448822404', '$2y$10$nhcbb19wTxNAsex9lg3f4el0gpX2FxWhgpqalJZ9ziQFswzQcZVme', '2026-03-14 15:42:21', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(147, NULL, 'Venkatesan R', 'rkvenkat.official@gmail.com', '9597001088', '$2y$10$tgWWMyyFTMBt5yR7z3MB/O4A3S8gBTWQxZnjjCeLi1cyvui5kQAX2', '2026-03-14 16:45:12', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(148, NULL, 'Ancy Lawrence', 'ancylawrence98@gmail.com', '9384727516', '$2y$10$GhL5tWoS6H/q1mgxAPfkreFxbVL4VVCXZm28H9zbwczCoqwKHd6iu', '2026-03-14 23:14:50', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(149, NULL, 'Anushree', 'anushreechelvan@gmail.com', '9566812323', '$2y$10$xUJS.UojpbmqqHZSGOsmZubnuNGGIRCyrnNAgDNYsNuT7oZbsaC1O', '2026-03-16 21:30:58', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(150, NULL, 'Subhash Selvam', 'subhashselvam01@gmail.com', '9566160744', '$2y$10$nK5.zPnM4GsA0A7f4D/LxujWnOiylVNHeUSqzkxaeumi6H6BJPvF6', '2026-03-16 21:59:19', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(151, NULL, 'Gayathri', 'gayathrikarnan11@gmail.com', '7397064077', '$2y$10$5NQSr9GDEqmX2S.Xn9o9sudCF5I7LdMwBqytzbuIZ5eUfDs4z.WZ6', '2026-03-17 09:44:54', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(152, NULL, 'Balaji', 'balajisri2004@gmail.com', '6374030266', '$2y$10$b6vaBzS9cDwZCoWFjEJMlu8HsBQXIKbFnFvNddT73tmbFPtOUeFfG', '2026-03-17 10:26:56', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(153, NULL, 'Sathiyabama', 'harivarthani1011@gmail.com', '6382240152', '$2y$10$3xO0OyNNWSnQwg4vp/9hme6zp.w2yOi7aWAwI.sMRyOURZ.h..5Gi', '2026-03-17 18:01:07', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(154, NULL, 'Chandrasekar D', 'chandrasekarsathy@gmail.com', '8667420207', '$2y$10$tWd8N3UWui7cNaXuxatj5uTBOxb.g3UqUvqB.9Eod1NNp6oa0/Jv6', '2026-03-17 21:12:48', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(155, NULL, 'Saikadhir ', 'saikgm95@gmail.com', '9488134006', '$2y$10$ONQiTwXSkjeKyHqjLEzB2e.EqHa9OFDkyCLnZE9fMRcxRHAFFfkpG', '2026-03-17 22:17:02', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(156, NULL, 'Maithili S', 'kavikavi12355@gmail.com', '8667765312', '$2y$10$doXi74Bc042miK/Wh2Aebu36e9OsVcvoKOem0u2oGODnxIfpC0xhK', '2026-03-18 20:29:07', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(157, NULL, 'Gopinath', 'gopinathpalanisamy30@gmail.com', '9894850308', '$2y$10$UJ0WbixO/RSGT1JcaNdEA.jyqPilVICJ0ldOwIV1vP3TLF9avMEVq', '2026-03-19 11:29:50', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(158, NULL, 'KEERTHANA S', 'keerthanas19394@gmail.com', '8838046475', '$2y$10$XZmijOsXU4A19rBpjmYvXORAGrO6iXH2ouPA.y4HSognVk4P3vrke', '2026-03-19 18:03:56', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(159, NULL, 'Mahi Thangam', 'Mstudiodpm@gmail.com', '9488529996', '$2y$10$dkAaso6cdfizHhToESGJOeIOIa6O45Tcga/2xi/Kn3ehxzDfw5zD2', '2026-03-20 00:07:28', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(160, NULL, 'Vishnuprasath Gunasekaran ', 'vishnuprasathgu7@gmail,com', '9566622118', '$2y$10$iQGR6nrx5sCoWBATGmgqg.xeylLRPgM32YuoDNicDao0tscN58CsS', '2026-03-21 09:58:00', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(161, NULL, 'Gopi', 'yaazhgopi2020@gmail.com', '9944602468', '$2y$10$PxQNwrOmCeeS895c78EH5.42MXga41MweRHxeyhG3v.tygzXI4X8a', '2026-03-21 19:51:31', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(162, NULL, 'Ashwin Kausic', 'ashwinkausic@gmail.com', '9789755133', '$2y$10$FCE5KhLVVSizYRZD69qupOBEjBD3.AQpjhBthQdAbF30.pfwWKRKu', '2026-03-22 02:08:25', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(163, NULL, 'Vivek', 'mailtovivek2803@gmail.com', '8807233844', '$2y$10$6Fq/aNkV/GeT75X1wCBL.ePsHTFmSIRiwIoPXjvp4QY7eEAxtaGMe', '2026-03-22 17:11:57', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(164, NULL, 'Ghanithan Subramani', 'ghanithan@gmail.com', '9944930784', '$2y$10$bWW.ZjZ9owG9lUkrs4eMnuVfgH6D2rhdmmkXlfXPNW2rwpb0Cyikm', '2026-03-23 09:49:38', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(165, NULL, 'Nivya valorine ', 'nivyvalorine98@gmail.com', '9894595620', '$2y$10$5qmx4Gu4kdBe0W16DUziJeCbQ9X0co35tScdO6j8idPq0r7iTrIHa', '2026-03-23 17:07:14', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(166, NULL, 'P.sharmila', 'shaaisaloncbe@gmail.com', '9042455331', '$2y$10$nFUw9w05dhsgRSKpmGonH.tTbdTXZClK/LOBMpShc0HlcoT1Of5zi', '2026-03-24 18:08:22', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(167, NULL, 'Vigneshwaran S ', '7373273247whatsappme@gmail.com', '7373273247', '$2y$10$ABpUn2X.q97CepPmaankruS91IvgDYo7rZD1laamgLBW5eiAlCJam', '2026-03-26 22:08:57', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(168, NULL, 'Shegy', 'shegy.clicks@gmail.com', '9944052919', '$2y$10$fFH/QZkKZKWD39SyDaoIMOwjFjKHGUsTyEPvJT7qV46zkAsYLsg/6', '2026-03-27 01:18:13', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(169, NULL, 'Sujay Sudharshan M', 'sujaysudharshan@gmail.com', '7339288892', '$2y$10$zqUXzIbtN3TEAt2l3mu3SuhQP7Ii8zNlaFuPmoclZH/nw/wv/iJ62', '2026-03-27 09:30:46', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(170, NULL, 'Sabarish', 'sabarishartist@gmail.com', '8508220299', '$2y$10$/Kg5jPvRgYXhlqc2XY6WyufRbRYeOPvwh2GLK6lSjYksnRC8AJTXi', '2026-03-27 13:28:26', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(171, NULL, 'D.Padma Priya', 'padmapsychologist@gmail.com', '8248622004', '$2y$10$IsjZPxX25Oos7i3jTF4ZUuWOjgyl/OpEg2sKDqYuaCxpmGzXqSP42', '2026-03-27 21:35:37', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(172, NULL, 'Manivel poovarasan S ', 'levi.inam.13@gmail.com', '8807297996', '$2y$10$zJG1KpyeQjPXwAAKt9ZJaO.TuwcEdc3JwDrjEFavamfU16TM2IgRW', '2026-03-27 21:46:11', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(173, NULL, 'Selvamani ', 'sakthiselvam331@gmail.com', '9789214130', '$2y$10$PjXy8I/lVGzy8sE8Skp9oOcmi9tMj0PcmxlMiuoF6oGJ8allGH5E2', '2026-03-27 23:04:48', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(174, NULL, 'Gokul', 'gokulbalusamy94@gmail.com', '8124743402', '$2y$10$tpb5MSJr9Y7/ydYzOi5Hee0PLsrZHvYJV4TpLj/s0F45dX5h9YPWq', '2026-03-28 08:51:51', '2026-04-29 01:42:34', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(175, NULL, 'Vicky A', 'oruteasapdalama@gmail.com', '8939093259', '$2y$10$0rQQAfOJoxiyydnbP1Oem..g.WLpzfdGq.W61cik1JVxzvMWq3yRy', '2026-05-11 12:02:17', '2026-05-10 23:32:17', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(176, NULL, 'Rammya ', 'sendtorammyak@gmail.com', '9445621439', '$2y$10$re/ENjBTeM1wqCRWB5IRHeZ4gC.E.RpcA5fJnZ2dTcoqDJietApum', '2026-05-11 18:29:27', '2026-05-11 05:59:27', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(177, NULL, 'Mariappan', 'mariappangameo@gmail.com', '8072343371', '$2y$10$d8U.gnCQ3oTUojwCbuEWm.brthdB6kOyKf/4Uh5PiVqpcddnTZUdq', '2026-05-12 00:15:39', '2026-05-11 11:45:39', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(178, NULL, 'Vidya ', 'drvidyajipmer86@gmail.com', '9500060632', '$2y$10$VqiNPVsm39VR0Dwg/1L1JO.VV33eqWTHAk2v.9V827px4xOT9fBGe', '2026-05-12 00:44:08', '2026-05-11 12:14:08', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(179, NULL, 'Karthick', 'karthicks92@gmail.com', '9790897795', '$2y$10$czLEywWW4/6lWIS78n7Jr.T4VizY4NjyPGzHJgnIA6cW/bQ2TP1CC', '2026-05-12 02:08:47', '2026-05-11 13:38:47', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(180, NULL, 'Vanaja', 'vanajasj94@gmail.com', '7871761966', '$2y$10$uwQsEvXEJtUALAY4oL95EukXh.LclhoVqErPTX95gewzOPsrxfIte', '2026-05-12 23:45:31', '2026-05-12 11:15:31', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(181, NULL, 'Mano', 'mano@gmail.com', '9944104990', '$2y$10$OXQteUSZN3kB76GFhZV93Oc4NVGxP6RSp3kDYAlAsUjvvyfBm/Z5K', '2026-05-14 18:52:24', '2026-05-14 06:22:24', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(182, NULL, 'Vigneshwaran S', 'vigneshwaran2312@gmail.com', '7373273247', '$2y$10$jR39IHkueVMEYzc8Aof8ReWOp3silUq1gt1rBhHMVXo59WgBKb0Qu', '2026-05-14 19:32:47', '2026-05-14 07:02:47', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(183, NULL, 'Kala Gopi', 'kalagopik@gmail.com', '9962100305', '$2y$10$xTVGO2y27r5FRty3qbVTxO2vHYbfV1/yEww0pNl4jzC/W5acHEWlO', '2026-05-15 15:27:01', '2026-05-15 02:57:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(184, NULL, 'Sebastian Pa', 'sebastianpadir@gmail.com', '9677662301', '$2y$10$jpUPR8IVBDAh7YLXj1nOGuDa2bcoWKMfOP0u9k.Fp6g8xKjZWGin6', '2026-05-16 05:23:01', '2026-05-15 16:53:01', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(185, NULL, 'Ezhilan', 'ezhilan19.v@gmail.com', '8056430343', '$2y$10$jBOtJ4i.SSbaD6N3WamUF.6hK5v2ozhHZShgswcmmnC5Ugap585BO', '2026-05-16 07:48:30', '2026-05-15 19:18:30', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(186, NULL, 'Britto N', 'britto4better@gmail.com', '9159012017', '$2y$10$pf7I8OYD9Si4TJYNSzrqgObXll5lGGRCMF1o5lH2wT52LGbCMo9oW', '2026-05-16 12:24:02', '2026-05-15 23:54:02', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(187, NULL, 'Viinu', 'Vinubranath@gmail.com', '9500339398', '$2y$10$CCWY1AytUD3ixCuHFG/Q9eygUrZXnABlhxiqMEvca/uyqks2HiGiq', '2026-05-16 13:32:52', '2026-05-16 01:02:52', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(188, NULL, 'Sunder', 'sundercater@gmail.com', '9894991665', '$2y$10$SmimwCxj7Xl4glBJyZTiA.WAGmLfpIG9PnKnBqP2PKv4V48oSClcS', '2026-05-16 19:00:36', '2026-05-16 06:30:36', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(189, NULL, 'Azarudeen A', 'mail2azar.as@gmail.com', '9884070036', '$2y$10$8zShhBTKNeeAqsgUCnUw0Oc2uUZyv.ele.6mJpZKZc1IU6Xyn4M5C', '2026-05-16 19:05:18', '2026-05-16 06:35:18', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(190, NULL, 'Sirisha G', 'ganjisiri16@gmail.com', '9840675534', '$2y$10$ssfGoZr7.laoy1nwXG.7zuPNbB40GIaiNqsrCt17g4K0F9g8lbgaG', '2026-05-16 22:01:03', '2026-05-16 09:31:03', NULL, NULL, NULL, NULL, 'active', '', 'normal'),
(191, NULL, 'Divya ', 'divspalanisamy@gmail.com', '9677964470', '$2y$10$rPkOg8MqyTxEFI82.TOtDefzEOI0l3aGHtXestdr9.pKgr29QLVii', '2026-05-17 00:57:40', '2026-05-16 12:27:40', NULL, NULL, NULL, NULL, 'active', '', 'normal');

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `id` int(11) NOT NULL,
  `thumbnail_image` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video`
--

INSERT INTO `video` (`id`, `thumbnail_image`, `video_url`, `status`, `created_at`) VALUES
(1, 'assets/thumbnails/1.jpg', 'assets/videos/1.mp4', '1', '2025-07-24 17:13:34'),
(2, 'assets/thumbnails/2.jpg', 'assets/videos/2.mp4', '1', '2025-07-24 17:16:39'),
(3, 'assets/thumbnails/3.jpg', 'assets/videos/3.mp4', '1', '2025-07-24 17:22:25'),
(4, 'assets/thumbnails/4.jpg', 'assets/videos/4.mp4', '1', '2025-07-24 17:26:13'),
(5, 'assets/thumbnails/5.jpg', 'assets/videos/5.mp4', '1', '2025-07-24 17:27:49'),
(6, 'assets/thumbnails/6.jpg', 'assets/videos/6.mp4?tr=orig', '1', '2025-07-24 17:30:22'),
(7, 'assets/thumbnails/7.jpg', 'assets/videos/7.mp4?tr=orig', '1', '2025-07-24 17:32:59'),
(8, 'assets/thumbnails/8.jpg', 'assets/videos/8.mp4?tr=orig', '1', '2025-07-24 17:34:26'),
(9, 'assets/thumbnails/9.jpg', 'assets/videos/9.mp4?tr=orig', '1', '2025-07-24 17:36:16'),
(10, 'assets/thumbnails/10.jpg', 'assets/videos/10.mp4?tr=orig', '1', '2025-07-24 17:38:52'),
(11, 'assets/thumbnails/11.jpg', 'assets/videos/11.mp4?tr=orig', '1', '2025-07-24 17:39:59'),
(12, 'assets/thumbnails/12.jpg', 'assets/videos/12.mp4?tr=orig', '1', '2025-07-24 17:41:05'),
(13, 'assets/thumbnails/13.jpg', 'assets/videos/13.mp4?tr=orig', '1', '2025-07-24 17:43:22'),
(14, 'assets/thumbnails/14.jpg', 'assets/videos/14.mp4?tr=orig', '1', '2025-07-24 17:44:52'),
(15, 'assets/thumbnails/15.jpg', 'assets/videos/15.mp4?tr=orig', '1', '2025-07-24 17:46:26'),
(16, 'assets/thumbnails/16.jpg', 'assets/videos/16.mp4?tr=orig', '1', '2025-07-24 17:48:03'),
(17, 'assets/thumbnails/17.jpg', 'assets/videos/17.mp4?tr=orig', '1', '2025-07-24 17:49:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `participant_id` (`participant_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `slot_id` (`slot_id`),
  ADD KEY `fk_booking_user` (`user_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_coupon_code` (`code`),
  ADD KEY `idx_only_for_customer` (`only_for_customer_id`);

--
-- Indexes for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_coupon_customer_order` (`coupon_id`,`customer_id`,`order_id`),
  ADD KEY `coupon_id` (`coupon_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `fk_coupon_usage_order` (`order_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `event_coupons`
--
ALTER TABLE `event_coupons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_coupons_ibfk_1` (`event_id`);

--
-- Indexes for table `event_galleries`
--
ALTER TABLE `event_galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_slots`
--
ALTER TABLE `event_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_slots_ibfk_1` (`event_id`);

--
-- Indexes for table `news_and_articles`
--
ALTER TABLE `news_and_articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ots_2026_calendar`
--
ALTER TABLE `ots_2026_calendar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `shop_orders`
--
ALTER TABLE `shop_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shop_order_items`
--
ALTER TABLE `shop_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `temp_bookings`
--
ALTER TABLE `temp_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temp_members`
--
ALTER TABLE `temp_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `member_id` (`member_id`);

--
-- Indexes for table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=325;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `event_coupons`
--
ALTER TABLE `event_coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `event_galleries`
--
ALTER TABLE `event_galleries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `event_slots`
--
ALTER TABLE `event_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `news_and_articles`
--
ALTER TABLE `news_and_articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ots_2026_calendar`
--
ALTER TABLE `ots_2026_calendar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=450;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `shop_orders`
--
ALTER TABLE `shop_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shop_order_items`
--
ALTER TABLE `shop_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `temp_bookings`
--
ALTER TABLE `temp_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=355;

--
-- AUTO_INCREMENT for table `temp_members`
--
ALTER TABLE `temp_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `video`
--
ALTER TABLE `video`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`slot_id`) REFERENCES `event_slots` (`id`),
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `event_coupons`
--
ALTER TABLE `event_coupons`
  ADD CONSTRAINT `event_coupons_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `event_slots`
--
ALTER TABLE `event_slots`
  ADD CONSTRAINT `event_slots_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
