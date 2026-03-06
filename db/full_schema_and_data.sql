-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Mar 03, 2026 at 05:37 AM
-- Server version: 8.0.44
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `adjustment_reasons`
--

CREATE TABLE `adjustment_reasons` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `adjustment_reasons`
--

INSERT INTO `adjustment_reasons` (`id`, `name`) VALUES
(1, 'Damaged'),
(3, 'Expired'),
(2, 'Found in Inventory'),
(5, 'Incorrect Entry'),
(4, 'Theft');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `room_id` int NOT NULL,
  `guest_name` varchar(150) NOT NULL,
  `guest_cnic` varchar(50) DEFAULT NULL,
  `guest_address` text,
  `nightly_rate` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tax_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `status` enum('reserved','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'reserved',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `room_id`, `guest_name`, `guest_cnic`, `guest_address`, `nightly_rate`, `tax_rate`, `check_in`, `check_out`, `status`, `created_at`) VALUES
(1, 1, 'Mr. Lone', NULL, NULL, 7500.00, 5.00, '2026-01-11', '2026-01-14', 'checked_out', '2026-01-09 04:47:26'),
(2, 2, 'Ms. Mir', NULL, NULL, 12000.00, 8.00, '2026-01-19', '2026-01-21', 'reserved', '2026-01-09 04:47:26'),
(3, 1, 'Family Khan', NULL, NULL, 9000.00, 6.00, '2026-01-16', '2026-01-18', 'checked_out', '2026-01-09 04:47:26'),
(4, 3, 'Ditta', NULL, NULL, 5000.00, 0.00, '2026-01-27', '2026-01-28', 'checked_out', '2026-01-27 06:59:05'),
(5, 3, 'SK', NULL, NULL, 5000.00, 0.00, '2026-02-02', '2026-02-03', 'checked_out', '2026-02-02 05:23:27'),
(6, 4, 'Ha', NULL, NULL, 5000.00, 0.00, '2026-02-03', '2026-02-04', 'checked_out', '2026-02-03 06:50:15'),
(7, 3, 'ss', NULL, NULL, 5000.00, 0.00, '2026-02-05', '2026-02-05', 'checked_out', '2026-02-05 12:18:31'),
(8, 1, 'km', NULL, NULL, 5000.00, 0.00, '2026-02-05', '2026-02-06', 'checked_out', '2026-02-05 12:21:37'),
(9, 2, 'hj', NULL, NULL, 5000.00, 0.00, '2026-02-05', '2026-02-06', 'checked_out', '2026-02-05 12:33:55'),
(10, 1, 'sheh', '3747711111111', 'bagh', 5000.00, 0.00, '2026-02-14', '2026-02-15', 'checked_out', '2026-02-14 06:37:44'),
(11, 2, 'shh', '3747711111111', 'bagh', 10000.00, 0.00, '2026-02-14', '2026-02-15', 'checked_in', '2026-02-14 06:49:19');

-- --------------------------------------------------------

--
-- Table structure for table `cash_drawers`
--

CREATE TABLE `cash_drawers` (
  `id` int NOT NULL,
  `opened_by` int NOT NULL,
  `opened_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `closed_at` timestamp NULL DEFAULT NULL,
  `opening_balance` decimal(12,2) NOT NULL DEFAULT '0.00',
  `expected_balance` decimal(12,2) NOT NULL DEFAULT '0.00',
  `closing_balance` decimal(12,2) DEFAULT NULL,
  `variance_reason` varchar(255) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cash_drawers`
--

INSERT INTO `cash_drawers` (`id`, `opened_by`, `opened_at`, `closed_at`, `opening_balance`, `expected_balance`, `closing_balance`, `variance_reason`, `note`) VALUES
(1, 1, '2026-01-12 07:16:28', NULL, 10000.00, 0.00, NULL, NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `cash_movements`
--

CREATE TABLE `cash_movements` (
  `id` int NOT NULL,
  `drawer_id` int NOT NULL,
  `direction` enum('in','out') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `credit_ledger`
--

CREATE TABLE `credit_ledger` (
  `id` int NOT NULL,
  `customer_id` int NOT NULL,
  `order_id` bigint DEFAULT NULL,
  `type` enum('debit','credit') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `balance_after` decimal(10,2) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `credit_ledger`
--

INSERT INTO `credit_ledger` (`id`, `customer_id`, `order_id`, `type`, `amount`, `balance_after`, `note`, `created_at`, `created_by`) VALUES
(1, 3, 53, 'debit', 2030.00, 2030.00, 'POS Order', '2026-02-02 07:00:09', 1),
(2, 3, 54, 'debit', 2030.00, 4060.00, 'POS Order', '2026-02-02 07:00:48', 1),
(3, 3, 55, 'debit', 487.20, 4547.20, 'POS Order', '2026-02-02 07:21:19', 1),
(4, 3, 56, 'debit', 487.20, 5034.40, 'POS Order', '2026-02-02 12:25:27', 1),
(5, 3, 58, 'debit', 487.20, 5521.60, 'POS Order', '2026-02-02 12:27:26', 1),
(6, 3, 66, 'debit', 556.80, 6078.40, 'POS Order', '2026-02-02 12:41:49', 1);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `first_visit_date` date DEFAULT NULL,
  `last_visit_date` date DEFAULT NULL,
  `total_visits` int DEFAULT '0',
  `total_spent` decimal(12,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `allow_credit` tinyint(1) DEFAULT '0',
  `credit_limit` decimal(10,2) DEFAULT '0.00',
  `current_balance` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `first_visit_date`, `last_visit_date`, `total_visits`, `total_spent`, `created_at`, `updated_at`, `allow_credit`, `credit_limit`, `current_balance`) VALUES
(1, 'Sh', 'farooq@boly.pk', '+923325132334', '2026-01-28', '2026-01-28', 1, 945.00, '2026-01-28 09:31:52', '2026-01-28 09:56:46', 0, 0.00, 0.00),
(2, 'Hafuz', NULL, NULL, '2026-02-02', '2026-02-02', 1, 0.00, '2026-02-02 05:54:13', '2026-02-02 05:54:13', 0, 0.00, 0.00),
(3, 'Farooq', 'farooq@boly.pk', '03325132334', '2026-02-02', '2026-02-02', 1, 6078.40, '2026-02-02 06:14:47', '2026-02-02 12:41:49', 1, 50000.00, 6078.40);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES
(1, 'Front Desk', '2026-01-09 04:42:22'),
(2, 'Housekeeping', '2026-01-09 04:42:22'),
(3, 'Kitchen', '2026-01-09 04:42:22'),
(4, 'Restaurant / POS', '2026-02-11 06:00:59');

-- --------------------------------------------------------

--
-- Table structure for table `dining_tables`
--

CREATE TABLE `dining_tables` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `seats` int DEFAULT '4',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dining_tables`
--

INSERT INTO `dining_tables` (`id`, `name`, `seats`, `created_at`) VALUES
(1, 'T1', 4, '2026-01-08 11:39:59'),
(2, 'T2', 4, '2026-01-08 11:39:59'),
(3, 'T3', 6, '2026-01-08 11:39:59'),
(4, 'T4', 4, '2026-02-11 06:47:23'),
(5, 'T5', 4, '2026-02-11 06:47:23'),
(6, 'T6', 8, '2026-02-11 06:47:23'),
(7, 'T7', 2, '2026-02-11 06:47:23'),
(8, 'T8', 2, '2026-02-11 06:47:23'),
(9, 'T9', 10, '2026-02-11 06:47:23'),
(10, 'T10', 4, '2026-02-11 06:47:23');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `event_date` date NOT NULL,
  `slot` varchar(50) NOT NULL,
  `hall_id` int DEFAULT NULL,
  `guests` int NOT NULL DEFAULT '0',
  `package` varchar(150) DEFAULT NULL,
  `package_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `per_guest_rate` decimal(12,2) NOT NULL DEFAULT '0.00',
  `extra_guest_fee` decimal(12,2) NOT NULL DEFAULT '0.00',
  `estimated_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('booked','cancelled','completed') NOT NULL DEFAULT 'booked',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `catering_option` enum('not_included','included') DEFAULT 'not_included'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `name`, `event_date`, `slot`, `hall_id`, `guests`, `package`, `package_price`, `per_guest_rate`, `extra_guest_fee`, `estimated_cost`, `status`, `created_at`, `catering_option`) VALUES
(1, 'Kashmiri Wedding', '2026-01-24', 'evening', 1, 300, 'Gold', 800000.00, 0.00, 0.00, 500000.00, 'booked', '2026-01-09 04:42:22', 'not_included'),
(2, 'Wedding of Shehroze and his wife', '2026-02-03', 'Evening', 1, 100, '', 0.00, 0.00, 0.00, 0.00, 'booked', '2026-01-27 07:03:24', 'not_included');

-- --------------------------------------------------------

--
-- Table structure for table `event_addons`
--

CREATE TABLE `event_addons` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_addons`
--

INSERT INTO `event_addons` (`id`, `event_id`, `name`, `price`, `created_at`) VALUES
(1, 1, 'Doodh Patti Station', 45000.00, '2026-01-09 04:42:22');

-- --------------------------------------------------------

--
-- Table structure for table `event_catering_menu_items`
--

CREATE TABLE `event_catering_menu_items` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `recipe_id` int NOT NULL,
  `quantity_per_person` decimal(12,3) DEFAULT '0.000',
  `total_quantity` decimal(12,3) DEFAULT '0.000',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_catering_orders`
--

CREATE TABLE `event_catering_orders` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `recipe_id` int NOT NULL,
  `qty` decimal(12,3) NOT NULL,
  `location_id` int NOT NULL,
  `pos_order_id` bigint DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_catering_orders`
--

INSERT INTO `event_catering_orders` (`id`, `event_id`, `recipe_id`, `qty`, `location_id`, `pos_order_id`, `note`, `created_at`) VALUES
(1, 1, 6, 1.000, 2, 80, '', '2026-02-04 06:53:17');

-- --------------------------------------------------------

--
-- Table structure for table `event_cost_items`
--

CREATE TABLE `event_cost_items` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_payments`
--

CREATE TABLE `event_payments` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` enum('cash','card','transfer','other','credit','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'cash',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `event_payments`
--

INSERT INTO `event_payments` (`id`, `event_id`, `amount`, `method`, `note`, `created_at`) VALUES
(1, 1, 200000.00, 'transfer', 'Deposit', '2026-01-09 04:42:22');

-- --------------------------------------------------------

--
-- Table structure for table `event_pos_link`
--

CREATE TABLE `event_pos_link` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `order_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_tasks`
--

CREATE TABLE `event_tasks` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `task` varchar(255) NOT NULL,
  `status` enum('open','done') NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `expense_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `name`) VALUES
(3, 'Maintenance'),
(4, 'Marketing'),
(5, 'Other'),
(2, 'Salary'),
(1, 'Utilities');

-- --------------------------------------------------------

--
-- Table structure for table `folios`
--

CREATE TABLE `folios` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `balance` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `folios`
--

INSERT INTO `folios` (`id`, `booking_id`, `balance`, `created_at`) VALUES
(1, 1, 0.00, '2026-01-09 04:47:26'),
(2, 2, 0.00, '2026-01-09 04:47:26'),
(3, 3, 0.00, '2026-01-09 04:47:26'),
(4, 4, 0.00, '2026-01-27 06:59:05'),
(5, 5, 0.00, '2026-02-02 05:23:27'),
(6, 6, 0.00, '2026-02-03 06:50:15'),
(7, 7, 0.00, '2026-02-05 12:18:31'),
(8, 8, 0.00, '2026-02-05 12:21:37'),
(9, 9, 0.00, '2026-02-05 12:33:55'),
(10, 10, 0.00, '2026-02-14 06:37:44'),
(11, 11, 0.00, '2026-02-14 06:49:19');

-- --------------------------------------------------------

--
-- Table structure for table `folio_charges`
--

CREATE TABLE `folio_charges` (
  `id` bigint NOT NULL,
  `order_id` bigint DEFAULT NULL,
  `booking_id` int DEFAULT NULL,
  `folio_id` int DEFAULT NULL,
  `room_ref` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `folio_charges`
--

INSERT INTO `folio_charges` (`id`, `order_id`, `booking_id`, `folio_id`, `room_ref`, `amount`, `note`, `created_at`) VALUES
(1, 35, 1, 1, '201', 1531.20, 'POS room charge', '2026-01-28 12:20:22'),
(2, 36, 1, 1, '201', 522.00, 'POS room charge', '2026-01-28 12:22:31'),
(3, 37, 1, 1, '201', 522.00, 'POS room charge', '2026-01-28 12:24:47'),
(4, NULL, 1, 1, 'ROOM', 23625.00, 'Room stay 3 nights', '2026-02-03 09:09:38'),
(5, NULL, 5, 5, 'ROOM', 5000.00, 'Room stay 1 nights', '2026-02-05 12:10:06'),
(6, NULL, 7, 7, 'ROOM', 5000.00, 'Room stay 1 nights', '2026-02-05 12:19:46'),
(7, NULL, 8, 8, 'ROOM', 5000.00, 'Room stay 1 nights', '2026-02-05 12:24:10'),
(8, NULL, 6, 6, 'ROOM', 5000.00, 'Room stay 1 nights', '2026-02-05 12:25:05'),
(9, NULL, 4, 4, 'ROOM', 5000.00, 'Room stay 1 nights', '2026-02-05 12:34:12'),
(10, NULL, 9, 9, 'ROOM', 5000.00, 'Room stay 1 nights', '2026-02-05 12:35:18'),
(11, NULL, 3, 3, 'ROOM', 19080.00, 'Room stay 2 nights', '2026-02-05 12:36:15'),
(12, NULL, 10, 10, '', 1000.00, 'laundry', '2026-02-14 06:38:22'),
(13, NULL, 10, 10, 'ROOM', 5000.00, 'Room stay 1 nights', '2026-02-14 06:38:37'),
(14, NULL, 11, 11, '', 1000.00, 'laundry', '2026-02-14 06:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `folio_payments`
--

CREATE TABLE `folio_payments` (
  `id` bigint NOT NULL,
  `folio_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` enum('cash','card','transfer','other','credit','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'cash',
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `folio_payments`
--

INSERT INTO `folio_payments` (`id`, `folio_id`, `amount`, `method`, `note`, `created_at`) VALUES
(1, 6, 5000.00, 'cash', '', '2026-02-05 12:24:38'),
(2, 9, 5000.00, 'cash', '', '2026-02-05 12:34:56'),
(3, 11, 11000.00, 'cash', '', '2026-02-14 06:50:23');

-- --------------------------------------------------------

--
-- Table structure for table `grns`
--

CREATE TABLE `grns` (
  `id` int NOT NULL,
  `po_id` int DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `grns`
--

INSERT INTO `grns` (`id`, `po_id`, `supplier_id`, `created_at`) VALUES
(1, NULL, NULL, '2026-01-15 09:29:14'),
(2, NULL, NULL, '2026-02-04 09:32:46'),
(3, NULL, NULL, '2026-02-04 09:33:01');

-- --------------------------------------------------------

--
-- Table structure for table `grn_items`
--

CREATE TABLE `grn_items` (
  `id` int NOT NULL,
  `grn_id` int NOT NULL,
  `item_id` int NOT NULL,
  `location_id` int NOT NULL,
  `qty` decimal(12,3) NOT NULL,
  `unit_cost` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `expires_at` date DEFAULT NULL,
  `batch_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `grn_items`
--

INSERT INTO `grn_items` (`id`, `grn_id`, `item_id`, `location_id`, `qty`, `unit_cost`, `expires_at`, `batch_id`, `created_at`) VALUES
(1, 1, 11, 2, 1000.000, 1000.0000, NULL, 18, '2026-01-15 09:29:14'),
(2, 2, 12, 2, 50.000, 5000.0000, NULL, 24, '2026-02-04 09:32:46'),
(3, 3, 12, 1, 50.000, 5000.0000, NULL, 25, '2026-02-04 09:33:01');

-- --------------------------------------------------------

--
-- Table structure for table `housekeeping_tasks`
--

CREATE TABLE `housekeeping_tasks` (
  `id` int NOT NULL,
  `room_id` int NOT NULL,
  `status` enum('pending','in_progress','done') NOT NULL DEFAULT 'pending',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `housekeeping_tasks`
--

INSERT INTO `housekeeping_tasks` (`id`, `room_id`, `status`, `note`, `created_at`) VALUES
(1, 1, 'done', 'Deep clean after checkout', '2026-01-09 04:42:22');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int NOT NULL,
  `supplier_id` int NOT NULL,
  `invoice_number` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `invoice_date` date NOT NULL,
  `status` enum('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int NOT NULL,
  `invoice_id` int NOT NULL,
  `grn_item_id` int DEFAULT NULL,
  `item_id` int NOT NULL,
  `qty` decimal(12,3) NOT NULL,
  `unit_cost` decimal(12,4) NOT NULL DEFAULT '0.0000'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `upc` varchar(50) DEFAULT NULL,
  `unit_id` int NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `min_qty` decimal(12,3) DEFAULT '0.000',
  `max_qty` decimal(12,3) NOT NULL DEFAULT '0.000',
  `kitchen_par_qty` decimal(12,3) NOT NULL DEFAULT '0.000',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `sku`, `upc`, `unit_id`, `category`, `min_qty`, `max_qty`, `kitchen_par_qty`, `created_at`) VALUES
(1, 'Chicken Breast', 'CHK-001', NULL, 1, 'Protein', 5.000, 0.000, 0.000, '2026-01-08 11:39:59'),
(2, 'Rice', 'RICE-001', NULL, 1, 'Grains', 10.000, 0.000, 0.000, '2026-01-08 11:39:59'),
(3, 'Basmati Rice (PK)', 'RICE-PK', NULL, 1, 'Grains', 20.000, 0.000, 0.000, '2026-01-09 04:42:22'),
(4, 'Mutton Boneless', 'MTN-001', NULL, 1, 'Protein', 10.000, 0.000, 0.000, '2026-01-09 04:42:22'),
(5, 'Kashmiri Pink Salt', 'SALT-KS', NULL, 1, 'Spices', 5.000, 0.000, 0.000, '2026-01-09 04:42:22'),
(6, 'Chicken Meat', 'CHK-RAW', NULL, 1, 'Protein', 15.000, 0.000, 0.000, '2026-01-09 05:41:15'),
(7, 'Karahi Base Gravy', 'INTER-GRAVY', NULL, 1, 'Intermediate', 10.000, 0.000, 20.000, '2026-01-10 08:08:06'),
(8, 'Tomatoes', 'RAW-TOM', NULL, 1, 'Vegetables', 5.000, 0.000, 0.000, '2026-01-10 08:08:06'),
(9, 'Onions', 'RAW-ONN', NULL, 1, 'Vegetables', 5.000, 0.000, 0.000, '2026-01-10 08:08:06'),
(10, 'Cooking Oil', 'RAW-OIL', NULL, 3, 'Spices', 10.000, 0.000, 0.000, '2026-01-10 08:08:06'),
(11, 'Red Chili', '', '', 2, 'Spices', 1000.000, 10000.000, 0.000, '2026-01-15 09:13:22'),
(12, 'Potato', '122', '122', 1, 'Vegetables', 5.000, 100.000, 0.000, '2026-02-04 09:31:59');

-- --------------------------------------------------------

--
-- Table structure for table `item_modifiers`
--

CREATE TABLE `item_modifiers` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_adjustment` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item_modifiers`
--

INSERT INTO `item_modifiers` (`id`, `name`, `price_adjustment`, `created_at`) VALUES
(1, 'Extra Masala', 50.00, '2026-01-10 07:57:00'),
(2, 'No Spice', 0.00, '2026-01-10 07:57:00'),
(3, 'Extra Cheese', 100.00, '2026-01-10 07:57:00'),
(4, 'Low Oil', 0.00, '2026-01-10 07:57:00');

-- --------------------------------------------------------

--
-- Table structure for table `kots`
--

CREATE TABLE `kots` (
  `id` bigint NOT NULL,
  `order_id` bigint NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kots`
--

INSERT INTO `kots` (`id`, `order_id`, `status`, `created_at`) VALUES
(1, 1, 'accepted', '2026-01-08 12:13:00'),
(2, 2, 'accepted', '2026-01-08 12:15:14'),
(10, 10, 'accepted', '2026-01-12 07:30:02'),
(11, 11, 'accepted', '2026-01-12 07:30:05'),
(12, 12, 'accepted', '2026-01-12 07:30:11'),
(13, 13, 'accepted', '2026-01-12 07:30:12'),
(14, 14, 'accepted', '2026-01-12 07:30:14'),
(21, 21, 'accepted', '2026-01-15 05:41:30'),
(22, 22, 'accepted', '2026-01-15 05:45:41'),
(23, 23, 'accepted', '2026-01-15 06:09:17'),
(24, 24, 'accepted', '2026-01-15 06:10:00'),
(25, 25, 'accepted', '2026-01-15 06:13:01'),
(26, 26, 'accepted', '2026-01-15 06:15:46'),
(27, 27, 'accepted', '2026-01-15 06:18:57'),
(28, 28, 'accepted', '2026-01-15 10:12:10'),
(29, 29, 'accepted', '2026-01-15 12:18:35'),
(30, 30, 'accepted', '2026-01-28 09:23:22'),
(31, 31, 'accepted', '2026-01-28 09:31:52'),
(32, 32, 'accepted', '2026-01-28 09:36:40'),
(33, 33, 'accepted', '2026-01-28 09:58:32'),
(34, 34, 'accepted', '2026-01-28 09:59:30'),
(35, 35, 'accepted', '2026-01-28 12:20:22'),
(36, 36, 'accepted', '2026-01-28 12:22:31'),
(37, 37, 'accepted', '2026-01-28 12:24:47'),
(38, 38, 'accepted', '2026-01-28 12:57:22'),
(39, 39, 'accepted', '2026-01-28 12:57:40'),
(40, 40, 'accepted', '2026-01-28 13:04:52'),
(41, 41, 'accepted', '2026-01-31 06:05:41'),
(42, 42, 'accepted', '2026-02-02 05:23:00'),
(53, 53, 'accepted', '2026-02-02 07:00:09'),
(54, 54, 'accepted', '2026-02-02 07:00:48'),
(55, 55, 'accepted', '2026-02-02 07:21:19'),
(56, 56, 'accepted', '2026-02-02 12:25:27'),
(57, 57, 'accepted', '2026-02-02 12:26:10'),
(58, 58, 'accepted', '2026-02-02 12:27:26'),
(59, 59, 'accepted', '2026-02-02 12:31:29'),
(60, 60, 'accepted', '2026-02-02 12:33:39'),
(61, 61, 'accepted', '2026-02-02 12:36:15'),
(62, 62, 'accepted', '2026-02-02 12:37:41'),
(63, 63, 'accepted', '2026-02-02 12:38:51'),
(64, 64, 'accepted', '2026-02-02 12:40:49'),
(65, 65, 'accepted', '2026-02-02 12:41:25'),
(66, 66, 'accepted', '2026-02-02 12:41:49'),
(67, 75, 'accepted', '2026-02-03 06:16:48'),
(68, 76, 'accepted', '2026-02-04 05:49:14'),
(69, 77, 'accepted', '2026-02-04 05:49:37'),
(70, 78, 'accepted', '2026-02-04 05:58:33'),
(71, 79, 'accepted', '2026-02-04 06:18:34'),
(72, 79, 'accepted', '2026-02-04 06:22:27'),
(73, 79, 'accepted', '2026-02-04 06:23:12'),
(75, 65, 'accepted', '2026-02-04 10:00:22'),
(76, 65, 'accepted', '2026-02-04 10:00:39'),
(77, 81, 'accepted', '2026-02-11 04:53:46'),
(78, 82, 'accepted', '2026-02-11 05:45:57'),
(79, 83, 'accepted', '2026-02-11 06:05:33'),
(80, 82, 'accepted', '2026-02-11 06:06:45'),
(81, 83, 'accepted', '2026-02-11 06:07:55'),
(82, 84, 'accepted', '2026-02-11 06:11:47'),
(83, 84, 'accepted', '2026-02-11 06:12:23'),
(84, 84, 'accepted', '2026-02-11 06:12:32'),
(85, 82, 'accepted', '2026-02-11 06:13:33'),
(86, 85, 'accepted', '2026-02-27 05:07:47'),
(87, 86, 'accepted', '2026-02-27 05:08:23'),
(88, 85, 'accepted', '2026-02-27 05:08:54'),
(89, 85, 'accepted', '2026-02-27 05:09:13'),
(90, 87, 'accepted', '2026-03-03 05:26:32'),
(91, 88, 'accepted', '2026-03-03 05:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int NOT NULL,
  `staff_id` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `leave_type_id` int DEFAULT NULL,
  `days_count` int DEFAULT NULL COMMENT 'Calculated days'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `staff_id`, `start_date`, `end_date`, `status`, `note`, `created_at`, `leave_type_id`, `days_count`) VALUES
(1, 2, '2026-01-12', '2026-01-14', 'pending', 'Family event', '2026-01-09 06:12:27', NULL, NULL),
(2, 3, '2026-01-08', '2026-01-10', 'approved', 'Medical', '2026-01-09 06:12:27', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `is_paid` tinyint(1) DEFAULT '1',
  `max_days_per_year` int DEFAULT '0' COMMENT '0 = unlimited',
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `name`, `is_paid`, `max_days_per_year`, `description`, `created_at`) VALUES
(1, 'Casual Leave', 1, 12, 'Paid casual leave for personal reasons', '2026-01-15 11:37:59'),
(2, 'Sick Leave', 1, 10, 'Paid medical leave', '2026-01-15 11:37:59'),
(3, 'Annual Leave', 1, 15, 'Paid annual/vacation leave', '2026-01-15 11:37:59'),
(4, 'Emergency Leave', 1, 5, 'Paid emergency leave', '2026-01-15 11:37:59'),
(5, 'Unpaid Leave', 0, 0, 'Unpaid leave for extended absence', '2026-01-15 11:37:59'),
(6, 'Maternity Leave', 1, 90, 'Paid maternity leave', '2026-01-15 11:37:59'),
(7, 'Paternity Leave', 1, 7, 'Paid paternity leave', '2026-01-15 11:37:59'),
(8, 'Bereavement Leave', 1, 5, 'Paid leave for family death', '2026-01-15 11:37:59');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_tickets`
--

CREATE TABLE `maintenance_tickets` (
  `id` int NOT NULL,
  `room_id` int NOT NULL,
  `status` enum('open','in_progress','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `maintenance_tickets`
--

INSERT INTO `maintenance_tickets` (`id`, `room_id`, `status`, `note`, `created_at`) VALUES
(1, 2, 'open', 'HVAC noise issue', '2026-01-09 04:42:22');

-- --------------------------------------------------------

--
-- Table structure for table `marquee_halls`
--

CREATE TABLE `marquee_halls` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `marquee_halls`
--

INSERT INTO `marquee_halls` (`id`, `name`, `capacity`, `created_at`) VALUES
(1, 'Hall A', 400, '2026-01-09 05:34:04'),
(2, 'Hall B', 300, '2026-01-09 05:34:04');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint NOT NULL,
  `table_id` int DEFAULT NULL,
  `guest_count` int DEFAULT '1',
  `service_mode` varchar(20) NOT NULL DEFAULT 'dine-in',
  `event_id` int DEFAULT NULL,
  `status` enum('open','sent','paid','void') NOT NULL DEFAULT 'open',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `customer_id` int DEFAULT NULL,
  `waiter_id` int DEFAULT NULL,
  `tip_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `table_id`, `guest_count`, `service_mode`, `event_id`, `status`, `subtotal`, `tax`, `total`, `created_at`, `customer_id`, `waiter_id`, `tip_amount`, `updated_at`) VALUES
(1, 1, 1, 'dine-in', NULL, 'paid', 0.00, 0.00, 0.00, '2026-01-08 12:13:00', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(2, 1, 1, 'dine-in', NULL, 'paid', 0.00, 0.00, 0.00, '2026-01-08 12:15:14', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(10, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 500.00, '2026-01-12 07:30:02', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(11, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 500.00, '2026-01-12 07:30:05', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(12, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 500.00, '2026-01-12 07:30:11', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(13, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 500.00, '2026-01-12 07:30:12', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(14, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 500.00, '2026-01-12 07:30:14', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(21, 1, 1, 'dine-in', NULL, 'paid', 1000.00, 0.00, 1050.00, '2026-01-15 05:41:30', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(22, 1, 1, 'dine-in', NULL, 'paid', 1000.00, 0.00, 1050.00, '2026-01-15 05:45:41', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(23, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 525.00, '2026-01-15 06:09:17', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(24, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 525.00, '2026-01-15 06:10:00', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(25, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 525.00, '2026-01-15 06:13:01', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(26, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 525.00, '2026-01-15 06:15:46', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(27, 1, 1, 'dine-in', NULL, 'paid', 500.00, 0.00, 525.00, '2026-01-15 06:18:57', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(28, 1, 1, 'dine-in', NULL, 'paid', 520.00, 0.00, 546.00, '2026-01-15 10:12:10', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(29, 1, 1, 'dine-in', NULL, 'paid', 830.00, 0.00, 871.50, '2026-01-15 12:18:35', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(30, 1, 1, 'dine-in', NULL, 'paid', 870.00, 0.00, 913.50, '2026-01-28 09:23:22', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(31, 1, 1, 'dine-in', NULL, 'paid', 450.00, 0.00, 472.50, '2026-01-28 09:31:52', 1, NULL, 0.00, '2026-02-04 05:56:24'),
(32, 1, 1, 'dine-in', NULL, 'paid', 450.00, 0.00, 372.50, '2026-01-28 09:36:40', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(33, 1, 1, 'dine-in', NULL, 'paid', 450.00, 0.00, 472.50, '2026-01-28 09:58:32', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(34, 1, 1, 'dine-in', NULL, 'paid', 3070.00, 0.00, 3223.50, '2026-01-28 09:59:30', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(35, 1, 1, 'dine-in', NULL, 'paid', 1320.00, 211.20, 1531.20, '2026-01-28 12:20:22', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(36, 1, 1, 'dine-in', NULL, 'paid', 450.00, 72.00, 522.00, '2026-01-28 12:22:31', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(37, 1, 1, 'dine-in', NULL, 'paid', 450.00, 72.00, 522.00, '2026-01-28 12:24:47', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(38, 1, 1, 'dine-in', NULL, 'paid', 870.00, 139.20, 1009.20, '2026-01-28 12:57:22', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(39, 2, 1, 'dine-in', NULL, 'paid', 870.00, 139.20, 1009.20, '2026-01-28 12:57:40', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(40, 1, 1, 'dine-in', NULL, 'paid', 1400.00, 224.00, 1624.00, '2026-01-28 13:04:52', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(41, 1, 1, 'dine-in', NULL, 'paid', 450.00, 0.00, 450.00, '2026-01-31 06:05:41', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(42, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 05:23:00', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(53, 1, 1, 'dine-in', NULL, 'paid', 1750.00, 280.00, 2030.00, '2026-02-02 07:00:09', 3, NULL, 0.00, '2026-02-04 05:56:24'),
(54, 1, 1, 'dine-in', NULL, 'paid', 1750.00, 280.00, 2030.00, '2026-02-02 07:00:48', 3, NULL, 0.00, '2026-02-04 05:56:24'),
(55, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 07:21:19', 3, NULL, 0.00, '2026-02-04 05:56:24'),
(56, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:25:27', 3, NULL, 0.00, '2026-02-04 05:56:24'),
(57, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:26:10', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(58, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:27:26', 3, NULL, 0.00, '2026-02-04 05:56:24'),
(59, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:31:29', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(60, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:33:39', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(61, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:36:15', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(62, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:37:41', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(63, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-02 12:38:51', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(64, 1, 1, 'dine-in', NULL, 'paid', 840.00, 134.40, 974.40, '2026-02-02 12:40:49', NULL, NULL, 0.00, '2026-02-04 05:57:44'),
(65, 1, 1, 'dine-in', NULL, 'paid', 620.00, 99.20, 719.20, '2026-02-02 12:41:25', NULL, NULL, 0.00, '2026-02-11 04:59:43'),
(66, 1, 1, 'dine-in', NULL, 'paid', 480.00, 76.80, 556.80, '2026-02-02 12:41:49', 3, NULL, 0.00, '2026-02-04 05:56:24'),
(75, 1, 1, 'takeaway', NULL, 'paid', 5390.00, 862.40, 6252.40, '2026-02-03 06:16:48', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(76, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-04 05:49:14', NULL, NULL, 0.00, '2026-02-04 05:56:24'),
(77, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-04 05:49:37', NULL, NULL, 0.00, '2026-02-11 04:53:30'),
(78, 1, 1, 'takeaway', NULL, 'paid', 520.00, 83.20, 603.20, '2026-02-04 05:58:33', NULL, NULL, 0.00, '2026-02-11 04:53:28'),
(79, 2, 1, 'dine-in', NULL, 'paid', 1360.00, 217.60, 1577.60, '2026-02-04 06:18:34', NULL, NULL, 0.00, '2026-02-11 04:53:18'),
(80, NULL, 1, 'catering', 1, 'paid', 0.00, 0.00, 0.00, '2026-02-04 06:53:17', NULL, NULL, 0.00, '2026-02-11 04:53:26'),
(81, 2, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-02-11 04:53:46', NULL, NULL, 0.00, '2026-02-11 04:53:46'),
(82, 1, 1, 'dine-in', NULL, 'paid', 620.00, 99.20, 719.20, '2026-02-11 05:45:57', NULL, 9, 1000.00, '2026-02-11 06:28:09'),
(83, 2, 1, 'dine-in', NULL, 'paid', 200.00, 32.00, 242.00, '2026-02-11 06:05:33', NULL, 7, 1010.00, '2026-02-11 06:25:10'),
(84, 3, 1, 'dine-in', NULL, 'paid', 720.00, 115.20, 835.20, '2026-02-11 06:11:47', NULL, 9, 1000.00, '2026-02-11 06:24:33'),
(85, 1, 1, 'dine-in', NULL, 'paid', 3920.00, 627.20, 4547.20, '2026-02-27 05:07:47', NULL, NULL, 0.00, '2026-02-27 05:10:21'),
(86, 2, 1, 'dine-in', NULL, 'paid', 100.00, 16.00, 116.00, '2026-02-27 05:08:23', NULL, 9, 0.06, '2026-02-27 05:10:11'),
(87, 1, 1, 'dine-in', NULL, 'paid', 420.00, 67.20, 487.20, '2026-03-03 05:26:32', NULL, NULL, 0.00, '2026-03-03 05:26:32'),
(88, 1, 1, 'dine-in', NULL, 'sent', 100.00, 16.00, 116.00, '2026-03-03 05:36:33', NULL, NULL, 0.00, '2026-03-03 05:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint NOT NULL,
  `order_id` bigint NOT NULL,
  `recipe_id` int NOT NULL,
  `qty` decimal(12,3) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `line_discount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `kot_id` bigint DEFAULT NULL,
  `parent_item_id` bigint DEFAULT NULL,
  `status` enum('new','fired','completed','void') NOT NULL DEFAULT 'new',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `recipe_id`, `qty`, `price`, `line_discount`, `kot_id`, `parent_item_id`, `status`, `note`, `created_at`) VALUES
(1, 1, 1, 1.000, 0.00, 0.00, 1, NULL, 'completed', NULL, '2026-01-08 12:13:00'),
(2, 2, 1, 1.000, 0.00, 0.00, 2, NULL, 'completed', NULL, '2026-01-08 12:15:14'),
(10, 10, 6, 1.000, 500.00, 0.00, 10, NULL, 'completed', NULL, '2026-01-12 07:30:02'),
(11, 11, 20, 1.000, 500.00, 0.00, 11, NULL, 'completed', NULL, '2026-01-12 07:30:05'),
(12, 12, 20, 1.000, 500.00, 0.00, 12, NULL, 'completed', NULL, '2026-01-12 07:30:11'),
(13, 13, 18, 1.000, 500.00, 0.00, 13, NULL, 'completed', NULL, '2026-01-12 07:30:12'),
(14, 14, 12, 1.000, 500.00, 0.00, 14, NULL, 'completed', NULL, '2026-01-12 07:30:14'),
(21, 21, 23, 2.000, 500.00, 0.00, 21, NULL, 'completed', '', '2026-01-15 05:41:30'),
(22, 22, 23, 2.000, 500.00, 0.00, 22, NULL, 'completed', '', '2026-01-15 05:45:41'),
(23, 23, 23, 1.000, 500.00, 0.00, 23, NULL, 'completed', '', '2026-01-15 06:09:17'),
(24, 24, 23, 1.000, 500.00, 0.00, 24, NULL, 'completed', '', '2026-01-15 06:10:00'),
(25, 25, 23, 1.000, 500.00, 0.00, 25, NULL, 'completed', '', '2026-01-15 06:13:01'),
(26, 26, 23, 1.000, 500.00, 0.00, 26, NULL, 'completed', '', '2026-01-15 06:15:46'),
(27, 27, 23, 1.000, 500.00, 0.00, 27, NULL, 'completed', '', '2026-01-15 06:18:57'),
(28, 28, 10, 1.000, 520.00, 0.00, 28, NULL, 'completed', '', '2026-01-15 10:12:10'),
(29, 29, 6, 1.000, 450.00, 0.00, 29, NULL, 'completed', '', '2026-01-15 12:18:35'),
(30, 29, 9, 1.000, 380.00, 0.00, 29, NULL, 'completed', '', '2026-01-15 12:18:35'),
(31, 30, 6, 1.000, 450.00, 0.00, 30, NULL, 'completed', '', '2026-01-28 09:23:22'),
(32, 30, 20, 1.000, 420.00, 0.00, 30, NULL, 'completed', '', '2026-01-28 09:23:22'),
(33, 31, 6, 1.000, 450.00, 0.00, 31, NULL, 'completed', '', '2026-01-28 09:31:52'),
(34, 32, 6, 1.000, 450.00, 0.00, 32, NULL, 'completed', '', '2026-01-28 09:36:40'),
(35, 33, 6, 1.000, 450.00, 0.00, 33, NULL, 'completed', '', '2026-01-28 09:58:32'),
(36, 34, 18, 1.000, 420.00, 0.00, 34, NULL, 'completed', '', '2026-01-28 09:59:30'),
(37, 34, 17, 1.000, 420.00, 0.00, 34, NULL, 'completed', '', '2026-01-28 09:59:30'),
(38, 34, 12, 1.000, 480.00, 0.00, 34, NULL, 'completed', '', '2026-01-28 09:59:30'),
(39, 34, 5, 1.000, 1750.00, 0.00, 34, NULL, 'completed', '', '2026-01-28 09:59:30'),
(40, 35, 6, 2.000, 450.00, 0.00, 35, NULL, 'completed', '', '2026-01-28 12:20:22'),
(41, 35, 20, 1.000, 420.00, 0.00, 35, NULL, 'completed', '', '2026-01-28 12:20:22'),
(42, 36, 6, 1.000, 450.00, 0.00, 36, NULL, 'completed', '', '2026-01-28 12:22:31'),
(43, 37, 6, 1.000, 450.00, 0.00, 37, NULL, 'completed', '', '2026-01-28 12:24:47'),
(44, 38, 6, 1.000, 450.00, 0.00, 38, NULL, 'completed', '', '2026-01-28 12:57:22'),
(45, 38, 20, 1.000, 420.00, 0.00, 38, NULL, 'completed', '', '2026-01-28 12:57:22'),
(46, 39, 20, 1.000, 420.00, 0.00, 39, NULL, 'completed', '', '2026-01-28 12:57:40'),
(47, 39, 6, 1.000, 450.00, 0.00, 39, NULL, 'completed', '', '2026-01-28 12:57:40'),
(48, 40, 6, 2.000, 450.00, 0.00, 40, NULL, 'completed', '', '2026-01-28 13:04:52'),
(49, 40, 24, 1.000, 500.00, 0.00, 40, NULL, 'completed', '', '2026-01-28 13:04:52'),
(50, 41, 6, 1.000, 450.00, 0.00, 41, NULL, 'completed', '', '2026-01-31 06:05:41'),
(51, 42, 18, 1.000, 420.00, 0.00, 42, NULL, 'fired', '', '2026-02-02 05:23:00'),
(62, 53, 5, 1.000, 1750.00, 0.00, 53, NULL, 'fired', '', '2026-02-02 07:00:09'),
(63, 54, 5, 1.000, 1750.00, 0.00, 54, NULL, 'fired', '', '2026-02-02 07:00:48'),
(64, 55, 18, 1.000, 420.00, 0.00, 55, NULL, 'fired', '', '2026-02-02 07:21:19'),
(65, 56, 18, 1.000, 420.00, 0.00, 56, NULL, 'fired', '', '2026-02-02 12:25:27'),
(66, 57, 18, 1.000, 420.00, 0.00, 57, NULL, 'fired', '', '2026-02-02 12:26:10'),
(67, 58, 18, 1.000, 420.00, 0.00, 58, NULL, 'fired', '', '2026-02-02 12:27:26'),
(68, 59, 18, 1.000, 420.00, 0.00, 59, NULL, 'fired', '', '2026-02-02 12:31:29'),
(69, 60, 18, 1.000, 420.00, 0.00, 60, NULL, 'fired', '', '2026-02-02 12:33:39'),
(70, 61, 18, 1.000, 420.00, 0.00, 61, NULL, 'fired', '', '2026-02-02 12:36:15'),
(71, 62, 18, 1.000, 420.00, 0.00, 62, NULL, 'fired', '', '2026-02-02 12:37:41'),
(72, 63, 18, 1.000, 420.00, 0.00, 63, NULL, 'fired', '', '2026-02-02 12:38:51'),
(73, 64, 18, 1.000, 420.00, 0.00, 64, NULL, 'fired', '', '2026-02-02 12:40:49'),
(74, 64, 17, 1.000, 420.00, 0.00, 64, NULL, 'fired', '', '2026-02-02 12:40:49'),
(75, 65, 17, 1.000, 420.00, 0.00, 65, NULL, 'fired', '', '2026-02-02 12:41:25'),
(76, 66, 12, 1.000, 480.00, 0.00, 66, NULL, 'fired', '', '2026-02-02 12:41:49'),
(85, 75, 18, 1.000, 420.00, 0.00, 67, NULL, 'fired', '', '2026-02-03 06:16:48'),
(86, 75, 17, 1.000, 420.00, 0.00, 67, NULL, 'fired', '', '2026-02-03 06:16:48'),
(87, 75, 5, 1.000, 1750.00, 0.00, 67, NULL, 'fired', '', '2026-02-03 06:16:48'),
(88, 75, 12, 1.000, 480.00, 0.00, 67, NULL, 'fired', '', '2026-02-03 06:16:48'),
(89, 75, 11, 1.000, 520.00, 0.00, 67, NULL, 'fired', '', '2026-02-03 06:16:48'),
(90, 75, 3, 1.000, 1800.00, 0.00, 67, NULL, 'fired', '', '2026-02-03 06:16:48'),
(91, 76, 18, 1.000, 420.00, 0.00, 68, NULL, 'fired', '', '2026-02-04 05:49:14'),
(92, 77, 18, 1.000, 420.00, 0.00, 69, NULL, 'fired', '', '2026-02-04 05:49:37'),
(93, 78, 11, 1.000, 520.00, 0.00, 70, NULL, 'fired', '', '2026-02-04 05:58:33'),
(94, 79, 18, 1.000, 420.00, 0.00, 71, NULL, 'fired', '', '2026-02-04 06:18:34'),
(95, 79, 10, 1.000, 520.00, 0.00, 72, NULL, 'fired', '', '2026-02-04 06:22:27'),
(96, 79, 18, 1.000, 420.00, 0.00, 73, NULL, 'fired', '', '2026-02-04 06:23:12'),
(98, 65, 29, 1.000, 100.00, 0.00, 75, NULL, 'fired', '', '2026-02-04 10:00:22'),
(99, 65, 29, 1.000, 100.00, 0.00, 76, NULL, 'fired', '', '2026-02-04 10:00:39'),
(100, 81, 18, 1.000, 420.00, 0.00, 77, NULL, 'fired', '', '2026-02-11 04:53:46'),
(101, 82, 17, 1.000, 420.00, 0.00, 78, NULL, 'fired', '', '2026-02-11 05:45:57'),
(102, 83, 29, 1.000, 100.00, 0.00, 79, NULL, 'fired', '', '2026-02-11 06:05:33'),
(103, 82, 29, 1.000, 100.00, 0.00, 80, NULL, 'fired', '', '2026-02-11 06:06:45'),
(104, 83, 29, 1.000, 100.00, 0.00, 81, NULL, 'fired', '', '2026-02-11 06:07:55'),
(105, 84, 29, 1.000, 100.00, 0.00, 82, NULL, 'fired', '', '2026-02-11 06:11:47'),
(106, 84, 29, 1.000, 100.00, 0.00, 83, NULL, 'fired', '', '2026-02-11 06:12:23'),
(107, 84, 11, 1.000, 520.00, 0.00, 84, NULL, 'fired', '', '2026-02-11 06:12:32'),
(108, 82, 29, 1.000, 100.00, 0.00, 85, NULL, 'fired', '', '2026-02-11 06:13:33'),
(109, 85, 18, 1.000, 420.00, 0.00, 86, NULL, 'fired', '', '2026-02-27 05:07:47'),
(110, 86, 29, 1.000, 100.00, 0.00, 87, NULL, 'fired', '', '2026-02-27 05:08:23'),
(111, 85, 5, 1.000, 1750.00, 0.00, 88, NULL, 'fired', '', '2026-02-27 05:08:54'),
(112, 85, 5, 1.000, 1750.00, 0.00, 89, NULL, 'fired', '', '2026-02-27 05:09:13'),
(113, 87, 18, 1.000, 420.00, 0.00, 90, NULL, 'fired', '', '2026-03-03 05:26:32'),
(114, 88, 29, 1.000, 100.00, 0.00, 91, NULL, 'fired', '', '2026-03-03 05:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_item_modifiers`
--

CREATE TABLE `order_item_modifiers` (
  `id` bigint NOT NULL,
  `order_item_id` bigint NOT NULL,
  `modifier_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint NOT NULL,
  `order_id` bigint NOT NULL,
  `method` enum('cash','card','room','credit','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `method`, `amount`, `created_at`) VALUES
(1, 10, 'cash', 500.00, '2026-01-12 07:30:02'),
(2, 11, 'cash', 500.00, '2026-01-12 07:30:05'),
(3, 12, 'cash', 500.00, '2026-01-12 07:30:11'),
(4, 13, 'cash', 500.00, '2026-01-12 07:30:12'),
(5, 14, 'cash', 500.00, '2026-01-12 07:30:14'),
(6, 21, 'cash', 1050.00, '2026-01-15 05:41:30'),
(7, 22, 'cash', 1050.00, '2026-01-15 05:45:41'),
(8, 23, 'cash', 525.00, '2026-01-15 06:09:17'),
(9, 24, 'cash', 525.00, '2026-01-15 06:10:00'),
(10, 25, 'cash', 525.00, '2026-01-15 06:13:01'),
(11, 26, 'cash', 525.00, '2026-01-15 06:15:46'),
(12, 27, 'cash', 525.00, '2026-01-15 06:18:57'),
(13, 28, 'cash', 546.00, '2026-01-15 10:12:10'),
(14, 29, 'cash', 871.50, '2026-01-15 12:18:35'),
(15, 30, 'cash', 913.50, '2026-01-28 09:23:22'),
(16, 31, 'cash', 472.50, '2026-01-28 09:31:52'),
(17, 32, 'cash', 472.50, '2026-01-28 09:36:40'),
(18, 32, 'cash', 372.50, '2026-01-28 09:56:38'),
(19, 31, 'cash', 472.50, '2026-01-28 09:56:46'),
(20, 12, 'cash', 500.00, '2026-01-28 09:56:53'),
(21, 1, 'cash', 0.00, '2026-01-28 09:56:58'),
(22, 30, 'cash', 913.50, '2026-01-28 09:57:02'),
(23, 28, 'cash', 546.00, '2026-01-28 09:57:04'),
(24, 27, 'cash', 525.00, '2026-01-28 09:57:06'),
(25, 13, 'cash', 500.00, '2026-01-28 09:57:11'),
(26, 29, 'cash', 871.50, '2026-01-28 09:57:16'),
(27, 26, 'cash', 525.00, '2026-01-28 09:57:47'),
(28, 25, 'cash', 525.00, '2026-01-28 09:57:53'),
(29, 23, 'cash', 525.00, '2026-01-28 09:57:56'),
(30, 21, 'cash', 1050.00, '2026-01-28 09:57:58'),
(31, 24, 'cash', 525.00, '2026-01-28 09:58:00'),
(32, 22, 'cash', 1050.00, '2026-01-28 09:58:03'),
(33, 14, 'cash', 500.00, '2026-01-28 09:58:05'),
(34, 11, 'cash', 500.00, '2026-01-28 09:58:07'),
(35, 10, 'cash', 500.00, '2026-01-28 09:58:10'),
(36, 2, 'cash', 0.00, '2026-01-28 09:58:13'),
(37, 33, 'cash', 472.50, '2026-01-28 09:58:48'),
(38, 34, 'cash', 3223.50, '2026-01-28 09:59:43'),
(39, 35, 'room', 1531.20, '2026-01-28 12:20:22'),
(40, 36, 'room', 522.00, '2026-01-28 12:22:31'),
(41, 37, 'room', 522.00, '2026-01-28 12:24:47'),
(42, 39, 'cash', 1009.20, '2026-01-28 12:57:58'),
(43, 38, 'cash', 1009.20, '2026-01-28 12:58:05'),
(44, 40, 'cash', 1624.00, '2026-01-28 13:04:52'),
(45, 41, 'cash', 450.00, '2026-01-31 06:08:06'),
(46, 42, 'cash', 487.20, '2026-02-02 05:23:00'),
(56, 53, 'credit', 2030.00, '2026-02-02 07:00:09'),
(57, 54, 'credit', 2030.00, '2026-02-02 07:00:48'),
(58, 55, 'credit', 487.20, '2026-02-02 07:21:19'),
(59, 56, 'credit', 487.20, '2026-02-02 12:25:27'),
(60, 57, 'cash', 487.20, '2026-02-02 12:26:10'),
(61, 58, 'credit', 487.20, '2026-02-02 12:27:26'),
(62, 59, 'cash', 487.20, '2026-02-02 12:31:29'),
(63, 60, 'cash', 487.20, '2026-02-02 12:33:39'),
(64, 61, 'cash', 487.20, '2026-02-02 12:36:15'),
(65, 62, 'cash', 487.20, '2026-02-02 12:37:41'),
(66, 63, 'cash', 487.20, '2026-02-02 12:38:51'),
(67, 66, 'credit', 556.80, '2026-02-02 12:41:49'),
(72, 75, 'cash', 6252.40, '2026-02-03 06:16:48'),
(73, 76, 'cash', 487.20, '2026-02-04 05:49:14'),
(74, 64, 'cash', 974.40, '2026-02-04 05:57:44'),
(75, 65, 'cash', 116.00, '2026-02-04 10:00:39'),
(76, 79, 'cash', 1577.60, '2026-02-11 04:53:18'),
(77, 80, 'cash', 0.00, '2026-02-11 04:53:26'),
(78, 78, 'cash', 603.20, '2026-02-11 04:53:28'),
(79, 77, 'cash', 487.20, '2026-02-11 04:53:30'),
(80, 81, 'cash', 487.20, '2026-02-11 04:53:46'),
(81, 65, 'cash', 719.20, '2026-02-11 05:06:41'),
(82, 82, 'cash', 116.00, '2026-02-11 06:13:33'),
(83, 84, 'cash', 835.20, '2026-02-11 06:24:33'),
(84, 83, 'cash', 242.00, '2026-02-11 06:25:10'),
(85, 82, 'cash', 719.20, '2026-02-11 06:28:09'),
(86, 85, 'cash', 2030.00, '2026-02-27 05:09:13'),
(87, 86, 'cash', 116.00, '2026-02-27 05:10:11'),
(88, 85, 'cash', 4547.20, '2026-02-27 05:10:21'),
(89, 87, 'cash', 487.20, '2026-03-03 05:26:32');

-- --------------------------------------------------------

--
-- Table structure for table `pos_audit_log`
--

CREATE TABLE `pos_audit_log` (
  `id` bigint NOT NULL,
  `user_id` int NOT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pos_audit_log`
--

INSERT INTO `pos_audit_log` (`id`, `user_id`, `action`, `details`, `created_at`) VALUES
(1, 1, 'CREATE_RECIPE', 'Created recipe #24: Shehroze Special Karahi', '2026-01-15 09:14:09'),
(2, 1, 'ADD_INGREDIENT', 'Added item #6 (qty 1) to recipe #24', '2026-01-15 09:21:08'),
(3, 1, 'ADD_INGREDIENT', 'Added item #11 (qty 100) to recipe #24', '2026-01-15 09:23:24'),
(4, 1, 'UPDATE_RECIPE', 'Updated recipe #24 details', '2026-01-15 09:53:48'),
(5, 1, 'CREATE_RECIPE', 'Created recipe #25: Sherozi Roti', '2026-01-31 06:03:25'),
(6, 1, 'ADD_INGREDIENT', 'Added item #8 (qty 300) to recipe #25', '2026-01-31 06:04:00'),
(7, 1, 'DELETE_RECIPE', 'Deleted recipe #25: Sherozi Roti', '2026-01-31 07:20:52'),
(8, 1, 'DELETE_RECIPE', 'Deleted recipe #25: ', '2026-01-31 07:27:05'),
(9, 1, 'UPDATE_RECIPE', 'Updated recipe #6 details', '2026-01-31 07:27:24'),
(10, 1, 'UPDATE_RECIPE', 'Updated recipe #20 details', '2026-01-31 07:27:31'),
(11, 1, 'REORDER_RECIPES', 'Reordered 24 menu items', '2026-02-02 04:53:34'),
(12, 1, 'REORDER_RECIPES', 'Reordered 24 menu items', '2026-02-02 04:53:39'),
(13, 1, 'REORDER_RECIPES', 'Reordered 24 menu items', '2026-02-02 04:53:42'),
(14, 1, 'REORDER_RECIPES', 'Reordered 24 menu items', '2026-02-02 04:54:14'),
(15, 1, 'UPDATE_RECIPE', 'Updated recipe #24 details', '2026-02-03 05:50:15'),
(16, 1, 'UPDATE_RECIPE', 'Updated recipe #18 details', '2026-02-04 09:04:11'),
(17, 1, 'UPDATE_RECIPE', 'Updated recipe #18 details', '2026-02-04 09:15:50'),
(18, 1, 'CREATE_RECIPE', 'Created recipe #29: Fries', '2026-02-04 09:34:07'),
(19, 1, 'ADD_INGREDIENT', 'Added item #12 (qty 250) to recipe #29', '2026-02-04 09:34:40'),
(20, 1, 'UPDATE_INGREDIENT', 'Updated ingredient ID #48 quantity to 250', '2026-02-04 09:34:57'),
(21, 1, 'REORDER_RECIPES', 'Reordered 25 menu items', '2026-02-27 05:11:32');

-- --------------------------------------------------------

--
-- Table structure for table `po_items`
--

CREATE TABLE `po_items` (
  `id` int NOT NULL,
  `po_id` int NOT NULL,
  `item_id` int NOT NULL,
  `qty` decimal(12,3) NOT NULL,
  `unit_cost` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int NOT NULL,
  `supplier_id` int NOT NULL,
  `status` enum('draft','approved','ordered','received','cancelled') NOT NULL DEFAULT 'draft',
  `expected_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `output_item_id` int DEFAULT NULL,
  `yield_qty` decimal(12,3) NOT NULL DEFAULT '1.000',
  `yield_unit_id` int NOT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `is_active` tinyint(1) DEFAULT '1',
  `sort_order` int DEFAULT '0',
  `wastage_pct` decimal(5,2) NOT NULL DEFAULT '0.00',
  `station` varchar(50) DEFAULT 'Main Kitchen',
  `image_url` varchar(255) DEFAULT '/images/dish.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `name`, `output_item_id`, `yield_qty`, `yield_unit_id`, `price`, `is_active`, `sort_order`, `wastage_pct`, `station`, `image_url`, `created_at`) VALUES
(1, 'Grilled Chicken Plate', NULL, 1.000, 5, 450.00, 1, 19, 2.50, 'Main Kitchen', '/images/dish.jpg', '2026-01-08 11:39:59'),
(2, 'Full Chicken Karahi', NULL, 1.000, 5, 500.00, 1, 18, 0.00, 'Curry', '/images/dish.jpg', '2026-01-09 05:41:15'),
(3, 'Chicken Karahi', NULL, 1.000, 5, 1800.00, 1, 7, 3.00, 'Curry', '/images/dish.jpg', '2026-01-09 07:14:25'),
(4, 'White Chicken Karahi', NULL, 1.000, 5, 1900.00, 1, 22, 3.00, 'Curry', '/images/dish.jpg', '2026-01-09 07:14:25'),
(5, 'Chicken Handi', NULL, 1.000, 5, 1750.00, 1, 3, 3.00, 'Curry', '/images/dish.jpg', '2026-01-09 07:14:25'),
(6, 'Chicken Biryani', NULL, 1.000, 5, 450.00, 1, 23, 3.00, 'Rice', '/images/dish.jpg', '2026-01-09 07:14:25'),
(7, 'Chicken Pulao', NULL, 1.000, 5, 420.00, 1, 11, 3.00, 'Rice', '/images/dish.jpg', '2026-01-09 07:14:25'),
(8, 'Chicken Tikka', NULL, 1.000, 5, 380.00, 1, 16, 3.00, 'Grill', '/images/dish.jpg', '2026-01-09 07:14:25'),
(9, 'Malai Boti', NULL, 1.000, 5, 380.00, 1, 20, 3.00, 'Grill', '/images/dish.jpg', '2026-01-09 07:14:25'),
(10, 'Chicken Korma', NULL, 1.000, 5, 520.00, 1, 8, 3.00, 'Curry', '/images/dish.jpg', '2026-01-09 07:14:25'),
(11, 'Chicken Jalfrezi', NULL, 1.000, 5, 520.00, 1, 6, 3.00, 'Main Kitchen', '/images/dish.jpg', '2026-01-09 07:14:25'),
(12, 'Chicken Haleem', NULL, 1.000, 5, 480.00, 1, 5, 3.00, 'Curry', '/images/dish.jpg', '2026-01-09 07:14:25'),
(13, 'Chicken Seekh Kabab', NULL, 1.000, 5, 360.00, 1, 14, 3.00, 'Grill', '/images/dish.jpg', '2026-01-09 07:14:25'),
(14, 'Chicken Nihari', NULL, 1.000, 5, 540.00, 1, 9, 3.00, 'Curry', '/images/dish.jpg', '2026-01-09 07:14:25'),
(15, 'Chicken Qeema', NULL, 1.000, 5, 480.00, 1, 12, 3.00, 'Main Kitchen', '/images/dish.jpg', '2026-01-09 07:14:25'),
(16, 'Chicken Shashlik', NULL, 1.000, 5, 520.00, 1, 15, 3.00, 'Main Kitchen', '/images/dish.jpg', '2026-01-09 07:14:25'),
(17, 'Chicken Fried Rice', NULL, 1.000, 5, 420.00, 1, 4, 3.00, 'Rice', '/images/dish.jpg', '2026-01-09 07:14:25'),
(18, 'Chicken Chowmein', NULL, 1.000, 5, 420.00, 1, 0, 3.00, 'Main Kitchen', '/uploads/recipes/recipe_1770196550_db936a76.png', '2026-01-09 07:14:25'),
(19, 'Chicken Sandwich', NULL, 1.000, 5, 350.00, 1, 13, 3.00, 'Fast Food', '/images/dish.jpg', '2026-01-09 07:14:25'),
(20, 'Chicken Burger', NULL, 1.000, 5, 420.00, 1, 24, 3.00, 'Fast Food', '/images/dish.jpg', '2026-01-09 07:14:25'),
(21, 'Chicken Wrap', NULL, 1.000, 5, 380.00, 1, 17, 3.00, 'Fast Food', '/images/dish.jpg', '2026-01-09 07:14:25'),
(22, 'Chicken Paratha Roll', NULL, 1.000, 5, 360.00, 1, 10, 3.00, 'Fast Food', '/images/dish.jpg', '2026-01-09 07:14:25'),
(23, 'Prepare Karahi Base Gravy', 7, 5.000, 1, 500.00, 1, 21, 5.00, 'Curry', '/images/dish.jpg', '2026-01-10 08:08:06'),
(24, 'Shehroze Special Karahi', NULL, 1.000, 5, 500.00, 0, 2, 0.00, 'Main Kitchen', '/images/dish.jpg', '2026-01-15 09:14:09'),
(29, 'Fries', NULL, 1.000, 5, 100.00, 1, 1, 0.00, 'Main Kitchen', '/uploads/recipes/recipe_1770197647_6ebe4cfd.jpeg', '2026-02-04 09:34:07');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_items`
--

CREATE TABLE `recipe_items` (
  `id` int NOT NULL,
  `recipe_id` int NOT NULL,
  `item_id` int NOT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `unit_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `recipe_items`
--

INSERT INTO `recipe_items` (`id`, `recipe_id`, `item_id`, `quantity`, `unit_id`, `created_at`) VALUES
(1, 1, 1, 0.250, 1, '2026-01-08 11:39:59'),
(2, 1, 2, 0.150, 1, '2026-01-08 11:39:59'),
(3, 2, 6, 1.000, 1, '2026-01-09 05:41:15'),
(4, 6, 1, 0.250, 1, '2026-01-09 07:14:30'),
(5, 20, 1, 0.250, 1, '2026-01-09 07:14:30'),
(6, 18, 1, 0.250, 1, '2026-01-09 07:14:30'),
(7, 17, 1, 0.250, 1, '2026-01-09 07:14:30'),
(8, 12, 1, 0.250, 1, '2026-01-09 07:14:30'),
(9, 5, 1, 0.250, 1, '2026-01-09 07:14:30'),
(10, 11, 1, 0.250, 1, '2026-01-09 07:14:30'),
(11, 3, 1, 0.250, 1, '2026-01-09 07:14:30'),
(12, 10, 1, 0.250, 1, '2026-01-09 07:14:30'),
(13, 14, 1, 0.250, 1, '2026-01-09 07:14:30'),
(14, 22, 1, 0.250, 1, '2026-01-09 07:14:30'),
(15, 7, 1, 0.250, 1, '2026-01-09 07:14:30'),
(16, 15, 1, 0.250, 1, '2026-01-09 07:14:30'),
(17, 19, 1, 0.250, 1, '2026-01-09 07:14:30'),
(18, 13, 1, 0.250, 1, '2026-01-09 07:14:30'),
(19, 16, 1, 0.250, 1, '2026-01-09 07:14:30'),
(20, 8, 1, 0.250, 1, '2026-01-09 07:14:30'),
(21, 21, 1, 0.250, 1, '2026-01-09 07:14:30'),
(22, 9, 1, 0.250, 1, '2026-01-09 07:14:30'),
(23, 4, 1, 0.250, 1, '2026-01-09 07:14:30'),
(35, 6, 2, 0.100, 1, '2026-01-09 07:14:30'),
(36, 18, 2, 0.100, 1, '2026-01-09 07:14:30'),
(37, 17, 2, 0.100, 1, '2026-01-09 07:14:30'),
(38, 7, 2, 0.100, 1, '2026-01-09 07:14:30'),
(42, 23, 8, 3.000, 1, '2026-01-10 08:08:06'),
(43, 23, 9, 2.000, 1, '2026-01-10 08:08:06'),
(44, 23, 10, 1.000, 3, '2026-01-10 08:08:06'),
(45, 24, 6, 1.000, 1, '2026-01-15 09:21:08'),
(46, 24, 11, 100.000, 2, '2026-01-15 09:23:23'),
(48, 29, 12, 250.000, 2, '2026-02-04 09:34:40');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`) VALUES
(1, 'admin', '2026-01-08 11:39:58'),
(2, 'manager', '2026-01-08 11:39:58'),
(3, 'staff', '2026-01-08 11:39:58'),
(4, 'front_desk', '2026-01-12 04:55:22'),
(5, 'chef', '2026-01-12 04:55:22'),
(6, 'waiter', '2026-01-12 04:55:22'),
(7, 'accountant', '2026-01-12 04:55:22'),
(8, 'procurement', '2026-01-12 04:55:22'),
(9, 'hr', '2026-01-12 04:55:22'),
(10, 'supervisor', '2026-01-12 05:42:23');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `room_type` varchar(50) DEFAULT NULL,
  `status` enum('available','occupied','dirty','maintenance') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `room_type`, `status`, `created_at`) VALUES
(1, '201', 'Deluxe', 'available', '2026-01-09 04:42:22'),
(2, '202', 'Suite', 'occupied', '2026-01-09 04:42:22'),
(3, '107', 'Delluuxxe', 'available', '2026-01-27 06:58:37'),
(4, '301', 'Sheroze Room', 'dirty', '2026-01-28 12:59:10');

-- --------------------------------------------------------

--
-- Table structure for table `rosters`
--

CREATE TABLE `rosters` (
  `id` int NOT NULL,
  `staff_id` int NOT NULL,
  `work_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salary_payments`
--

CREATE TABLE `salary_payments` (
  `id` int NOT NULL,
  `staff_id` int NOT NULL,
  `payment_month` date NOT NULL COMMENT 'First day of the month',
  `base_salary` decimal(12,2) NOT NULL,
  `days_worked` int DEFAULT '0',
  `days_in_month` int DEFAULT '0',
  `pro_rated_amount` decimal(12,2) NOT NULL COMMENT 'Salary based on days worked',
  `deductions` decimal(12,2) DEFAULT '0.00',
  `bonuses` decimal(12,2) DEFAULT '0.00',
  `net_amount` decimal(12,2) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL COMMENT 'cash, bank_transfer, cheque',
  `expense_id` int DEFAULT NULL COMMENT 'Link to expenses table for P&L',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(50) NOT NULL,
  `value` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
('manager_pin', '1234', '2026-01-28 09:43:15', '2026-01-28 09:43:15');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` int NOT NULL,
  `staff_id` int NOT NULL,
  `clock_in` datetime NOT NULL,
  `clock_out` datetime DEFAULT NULL,
  `marked_by_user_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `staff_id`, `clock_in`, `clock_out`, `marked_by_user_id`, `created_at`) VALUES
(1, 1, '2026-01-07 07:12:27', '2026-01-07 15:12:27', NULL, '2026-01-09 06:12:27'),
(2, 2, '2026-01-08 07:12:27', '2026-01-08 14:12:27', NULL, '2026-01-09 06:12:27'),
(3, 3, '2026-01-06 07:12:27', '2026-01-06 16:12:27', NULL, '2026-01-09 06:12:27'),
(4, 1, '2026-01-09 07:12:27', NULL, NULL, '2026-01-09 06:12:27');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `base_salary` decimal(12,2) NOT NULL DEFAULT '0.00',
  `department` varchar(100) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `phone`, `address`, `join_date`, `role`, `base_salary`, `department`, `department_id`, `created_at`) VALUES
(1, 'Afaq', '', '', '2026-01-01', 'Manager', 10000.00, NULL, 1, '2026-01-09 04:42:22'),
(2, 'Zara', NULL, NULL, NULL, 'Housekeeper', 0.00, 'Housekeeping', 2, '2026-01-09 04:42:22'),
(3, 'Bilal', NULL, NULL, NULL, 'Chef', 0.00, 'Kitchen', 3, '2026-01-09 04:42:22'),
(4, 'Hamza Ali', NULL, NULL, '2026-02-11', 'Waiter', 15000.00, NULL, 4, '2026-02-11 06:00:59'),
(5, 'Rehan Ahmed', NULL, NULL, '2026-02-11', 'Waiter', 15000.00, NULL, 4, '2026-02-11 06:00:59'),
(6, 'Usama Khan', NULL, NULL, '2026-02-11', 'Waiter', 15000.00, NULL, 4, '2026-02-11 06:00:59'),
(7, 'Faisal Mehmood', NULL, NULL, '2026-02-11', 'Waiter', 15000.00, NULL, 4, '2026-02-11 06:00:59'),
(8, 'Sajid Abbasi', NULL, NULL, '2026-02-11', 'Waiter', 15000.00, NULL, 4, '2026-02-11 06:00:59'),
(9, 'Ali Raza', NULL, NULL, '2026-02-11', 'Waiter', 15000.00, NULL, 4, '2026-02-11 06:00:59');

-- --------------------------------------------------------

--
-- Table structure for table `staff_leave_balance`
--

CREATE TABLE `staff_leave_balance` (
  `id` int NOT NULL,
  `staff_id` int NOT NULL,
  `leave_type_id` int NOT NULL,
  `year` year NOT NULL,
  `allocated_days` int DEFAULT '0',
  `used_days` int DEFAULT '0',
  `balance_days` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_batches`
--

CREATE TABLE `stock_batches` (
  `id` int NOT NULL,
  `item_id` int NOT NULL,
  `location_id` int NOT NULL,
  `quantity` decimal(12,3) NOT NULL DEFAULT '0.000',
  `unit_cost` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `expires_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stock_batches`
--

INSERT INTO `stock_batches` (`id`, `item_id`, `location_id`, `quantity`, `unit_cost`, `expires_at`, `created_at`) VALUES
(1, 1, 1, 0.000, 6.5000, NULL, '2026-01-08 11:39:59'),
(2, 2, 1, 0.000, 1.0000, NULL, '2026-01-08 11:39:59'),
(3, 3, 1, 0.000, 320.0000, '2026-07-08', '2026-01-09 04:42:22'),
(4, 4, 2, 40.000, 1400.0000, '2026-01-19', '2026-01-09 04:42:22'),
(5, 5, 1, 0.000, 500.0000, '2027-01-09', '2026-01-09 04:42:22'),
(6, 6, 1, 0.000, 600.0000, '2026-01-16', '2026-01-09 05:41:15'),
(7, 8, 2, 20.000, 150.0000, NULL, '2026-01-10 08:08:06'),
(8, 9, 2, 30.000, 100.0000, NULL, '2026-01-10 08:08:06'),
(9, 10, 2, 10.000, 450.0000, NULL, '2026-01-10 08:08:06'),
(10, 7, 2, 4.750, 0.0000, NULL, '2026-01-10 08:11:15'),
(11, 7, 2, 9.500, 0.0000, NULL, '2026-01-15 05:41:30'),
(12, 7, 2, 9.500, 0.0000, NULL, '2026-01-15 05:45:41'),
(13, 7, 2, 4.750, 0.0000, NULL, '2026-01-15 06:09:17'),
(14, 7, 2, 4.750, 0.0000, NULL, '2026-01-15 06:10:00'),
(15, 7, 2, 4.750, 0.0000, NULL, '2026-01-15 06:13:01'),
(16, 7, 2, 4.750, 0.0000, NULL, '2026-01-15 06:15:46'),
(17, 7, 2, 4.750, 0.0000, NULL, '2026-01-15 06:18:57'),
(18, 11, 2, 900.000, 1000.0000, NULL, '2026-01-15 09:29:14'),
(19, 3, 2, 100.000, 0.0000, NULL, '2026-01-15 10:10:30'),
(20, 1, 2, 4.500, 0.0000, NULL, '2026-01-15 10:10:30'),
(21, 6, 2, 29.000, 0.0000, NULL, '2026-01-15 10:10:30'),
(22, 5, 2, 25.000, 0.0000, NULL, '2026-01-15 10:10:30'),
(23, 2, 2, 45.700, 0.0000, NULL, '2026-01-15 10:10:30'),
(24, 12, 2, 47.250, 5000.0000, NULL, '2026-02-04 09:32:46'),
(25, 12, 1, 50.000, 5000.0000, NULL, '2026-02-04 09:33:01');

-- --------------------------------------------------------

--
-- Table structure for table `stock_ledger`
--

CREATE TABLE `stock_ledger` (
  `id` bigint NOT NULL,
  `item_id` int NOT NULL,
  `location_id` int NOT NULL,
  `batch_id` int DEFAULT NULL,
  `change_qty` decimal(12,3) NOT NULL,
  `change_type` enum('receipt','issue','adjustment','transfer') NOT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stock_ledger`
--

INSERT INTO `stock_ledger` (`id`, `item_id`, `location_id`, `batch_id`, `change_qty`, `change_type`, `reference`, `note`, `created_at`) VALUES
(1, 1, 1, 1, -0.250, 'issue', 'ORDER#1', 'Recipe deduction', '2026-01-08 12:13:00'),
(2, 2, 1, 2, -0.150, 'issue', 'ORDER#1', 'Recipe deduction', '2026-01-08 12:13:00'),
(3, 1, 1, 1, -0.250, 'issue', 'ORDER#2', 'Recipe deduction', '2026-01-08 12:15:14'),
(4, 2, 1, 2, -0.150, 'issue', 'ORDER#2', 'Recipe deduction', '2026-01-08 12:15:14'),
(5, 8, 2, 7, -3.000, 'issue', 'PROD-20260110081115', 'Recipe deduction', '2026-01-10 08:11:15'),
(6, 9, 2, 8, -2.000, 'issue', 'PROD-20260110081115', 'Recipe deduction', '2026-01-10 08:11:15'),
(7, 10, 2, 9, -1.000, 'issue', 'PROD-20260110081115', 'Recipe deduction', '2026-01-10 08:11:15'),
(8, 7, 2, 10, 4.750, 'receipt', 'PROD-20260110081115', 'Production output', '2026-01-10 08:11:15'),
(9, 8, 2, 7, -6.000, 'issue', 'ORDER#21', 'Recipe deduction', '2026-01-15 05:41:30'),
(10, 9, 2, 8, -4.000, 'issue', 'ORDER#21', 'Recipe deduction', '2026-01-15 05:41:30'),
(11, 10, 2, 9, -2.000, 'issue', 'ORDER#21', 'Recipe deduction', '2026-01-15 05:41:30'),
(12, 7, 2, 11, 9.500, 'receipt', 'ORDER#21', 'Production output', '2026-01-15 05:41:30'),
(13, 8, 2, 7, -6.000, 'issue', 'ORDER#22', 'Recipe deduction', '2026-01-15 05:45:41'),
(14, 9, 2, 8, -4.000, 'issue', 'ORDER#22', 'Recipe deduction', '2026-01-15 05:45:41'),
(15, 10, 2, 9, -2.000, 'issue', 'ORDER#22', 'Recipe deduction', '2026-01-15 05:45:41'),
(16, 7, 2, 12, 9.500, 'receipt', 'ORDER#22', 'Production output', '2026-01-15 05:45:41'),
(17, 8, 2, 7, -3.000, 'issue', 'ORDER#23', 'Recipe deduction', '2026-01-15 06:09:17'),
(18, 9, 2, 8, -2.000, 'issue', 'ORDER#23', 'Recipe deduction', '2026-01-15 06:09:17'),
(19, 10, 2, 9, -1.000, 'issue', 'ORDER#23', 'Recipe deduction', '2026-01-15 06:09:17'),
(20, 7, 2, 13, 4.750, 'receipt', 'ORDER#23', 'Production output', '2026-01-15 06:09:17'),
(21, 8, 2, 7, -3.000, 'issue', 'ORDER#24', 'Recipe deduction', '2026-01-15 06:10:00'),
(22, 9, 2, 8, -2.000, 'issue', 'ORDER#24', 'Recipe deduction', '2026-01-15 06:10:00'),
(23, 10, 2, 9, -1.000, 'issue', 'ORDER#24', 'Recipe deduction', '2026-01-15 06:10:00'),
(24, 7, 2, 14, 4.750, 'receipt', 'ORDER#24', 'Production output', '2026-01-15 06:10:00'),
(25, 8, 2, 7, -3.000, 'issue', 'ORDER#25', 'Recipe deduction', '2026-01-15 06:13:01'),
(26, 9, 2, 8, -2.000, 'issue', 'ORDER#25', 'Recipe deduction', '2026-01-15 06:13:01'),
(27, 10, 2, 9, -1.000, 'issue', 'ORDER#25', 'Recipe deduction', '2026-01-15 06:13:01'),
(28, 7, 2, 15, 4.750, 'receipt', 'ORDER#25', 'Production output', '2026-01-15 06:13:01'),
(29, 8, 2, 7, -3.000, 'issue', 'ORDER#26', 'Recipe deduction', '2026-01-15 06:15:46'),
(30, 9, 2, 8, -2.000, 'issue', 'ORDER#26', 'Recipe deduction', '2026-01-15 06:15:46'),
(31, 10, 2, 9, -1.000, 'issue', 'ORDER#26', 'Recipe deduction', '2026-01-15 06:15:46'),
(32, 7, 2, 16, 4.750, 'receipt', 'ORDER#26', 'Production output', '2026-01-15 06:15:46'),
(33, 8, 2, 7, -3.000, 'issue', 'ORDER#27', 'Recipe deduction', '2026-01-15 06:18:57'),
(34, 9, 2, 8, -2.000, 'issue', 'ORDER#27', 'Recipe deduction', '2026-01-15 06:18:57'),
(35, 10, 2, 9, -1.000, 'issue', 'ORDER#27', 'Recipe deduction', '2026-01-15 06:18:57'),
(36, 7, 2, 17, 4.750, 'receipt', 'ORDER#27', 'Production output', '2026-01-15 06:18:57'),
(37, 11, 2, 18, 1000.000, 'receipt', 'GRN#1', 'GRN receipt', '2026-01-15 09:29:14'),
(38, 3, 1, 3, -100.000, 'adjustment', 'XFER-1', 'Transfer out', '2026-01-15 10:10:30'),
(39, 3, 2, 19, 100.000, 'transfer', 'XFER-1', 'Transfer in', '2026-01-15 10:10:30'),
(40, 1, 1, 1, -19.500, 'adjustment', 'XFER-1', 'Transfer out', '2026-01-15 10:10:30'),
(41, 1, 2, 20, 19.500, 'transfer', 'XFER-1', 'Transfer in', '2026-01-15 10:10:30'),
(42, 6, 1, 6, -30.000, 'adjustment', 'XFER-1', 'Transfer out', '2026-01-15 10:10:30'),
(43, 6, 2, 21, 30.000, 'transfer', 'XFER-1', 'Transfer in', '2026-01-15 10:10:30'),
(44, 5, 1, 5, -25.000, 'adjustment', 'XFER-1', 'Transfer out', '2026-01-15 10:10:30'),
(45, 5, 2, 22, 25.000, 'transfer', 'XFER-1', 'Transfer in', '2026-01-15 10:10:30'),
(46, 2, 1, 2, -49.700, 'adjustment', 'XFER-1', 'Transfer out', '2026-01-15 10:10:30'),
(47, 2, 2, 23, 49.700, 'transfer', 'XFER-1', 'Transfer in', '2026-01-15 10:10:30'),
(48, 1, 2, 20, -0.250, 'issue', 'ORDER#28', 'Recipe deduction', '2026-01-15 10:12:10'),
(49, 1, 2, 20, -0.250, 'issue', 'ORDER#29', 'Recipe deduction', '2026-01-15 12:18:35'),
(50, 2, 2, 23, -0.100, 'issue', 'ORDER#29', 'Recipe deduction', '2026-01-15 12:18:35'),
(51, 1, 2, 20, -0.250, 'issue', 'ORDER#29', 'Recipe deduction', '2026-01-15 12:18:35'),
(52, 1, 2, 20, -0.250, 'issue', 'ORDER#30', 'Recipe deduction', '2026-01-28 09:23:22'),
(53, 2, 2, 23, -0.100, 'issue', 'ORDER#30', 'Recipe deduction', '2026-01-28 09:23:22'),
(54, 1, 2, 20, -0.250, 'issue', 'ORDER#30', 'Recipe deduction', '2026-01-28 09:23:22'),
(55, 1, 2, 20, -0.250, 'issue', 'ORDER#31', 'Recipe deduction', '2026-01-28 09:31:52'),
(56, 2, 2, 23, -0.100, 'issue', 'ORDER#31', 'Recipe deduction', '2026-01-28 09:31:52'),
(57, 1, 2, 20, -0.250, 'issue', 'ORDER#32', 'Recipe deduction', '2026-01-28 09:36:40'),
(58, 2, 2, 23, -0.100, 'issue', 'ORDER#32', 'Recipe deduction', '2026-01-28 09:36:40'),
(59, 1, 2, 20, -0.250, 'issue', 'ORDER#33', 'Recipe deduction', '2026-01-28 09:58:32'),
(60, 2, 2, 23, -0.100, 'issue', 'ORDER#33', 'Recipe deduction', '2026-01-28 09:58:32'),
(61, 1, 2, 20, -0.250, 'issue', 'ORDER#34', 'Recipe deduction', '2026-01-28 09:59:30'),
(62, 2, 2, 23, -0.100, 'issue', 'ORDER#34', 'Recipe deduction', '2026-01-28 09:59:30'),
(63, 1, 2, 20, -0.250, 'issue', 'ORDER#34', 'Recipe deduction', '2026-01-28 09:59:30'),
(64, 2, 2, 23, -0.100, 'issue', 'ORDER#34', 'Recipe deduction', '2026-01-28 09:59:30'),
(65, 1, 2, 20, -0.250, 'issue', 'ORDER#34', 'Recipe deduction', '2026-01-28 09:59:30'),
(66, 1, 2, 20, -0.250, 'issue', 'ORDER#34', 'Recipe deduction', '2026-01-28 09:59:30'),
(67, 1, 2, 20, -0.500, 'issue', 'ORDER#35', 'Recipe deduction', '2026-01-28 12:20:22'),
(68, 2, 2, 23, -0.200, 'issue', 'ORDER#35', 'Recipe deduction', '2026-01-28 12:20:22'),
(69, 1, 2, 20, -0.250, 'issue', 'ORDER#35', 'Recipe deduction', '2026-01-28 12:20:22'),
(70, 1, 2, 20, -0.250, 'issue', 'ORDER#36', 'Recipe deduction', '2026-01-28 12:22:31'),
(71, 2, 2, 23, -0.100, 'issue', 'ORDER#36', 'Recipe deduction', '2026-01-28 12:22:31'),
(72, 1, 2, 20, -0.250, 'issue', 'ORDER#37', 'Recipe deduction', '2026-01-28 12:24:47'),
(73, 2, 2, 23, -0.100, 'issue', 'ORDER#37', 'Recipe deduction', '2026-01-28 12:24:47'),
(74, 1, 2, 20, -0.250, 'issue', 'ORDER#38', 'Recipe deduction', '2026-01-28 12:57:22'),
(75, 2, 2, 23, -0.100, 'issue', 'ORDER#38', 'Recipe deduction', '2026-01-28 12:57:22'),
(76, 1, 2, 20, -0.250, 'issue', 'ORDER#38', 'Recipe deduction', '2026-01-28 12:57:22'),
(77, 1, 2, 20, -0.250, 'issue', 'ORDER#39', 'Recipe deduction', '2026-01-28 12:57:40'),
(78, 1, 2, 20, -0.250, 'issue', 'ORDER#39', 'Recipe deduction', '2026-01-28 12:57:40'),
(79, 2, 2, 23, -0.100, 'issue', 'ORDER#39', 'Recipe deduction', '2026-01-28 12:57:40'),
(80, 1, 2, 20, -0.500, 'issue', 'ORDER#40', 'Recipe deduction', '2026-01-28 13:04:52'),
(81, 2, 2, 23, -0.200, 'issue', 'ORDER#40', 'Recipe deduction', '2026-01-28 13:04:52'),
(82, 6, 2, 21, -1.000, 'issue', 'ORDER#40', 'Recipe deduction', '2026-01-28 13:04:52'),
(83, 11, 2, 18, -100.000, 'issue', 'ORDER#40', 'Recipe deduction', '2026-01-28 13:04:52'),
(84, 1, 2, 20, -0.250, 'issue', 'ORDER#41', 'Recipe deduction', '2026-01-31 06:05:41'),
(85, 2, 2, 23, -0.100, 'issue', 'ORDER#41', 'Recipe deduction', '2026-01-31 06:05:41'),
(86, 1, 2, 20, -0.250, 'issue', 'ORDER#42', 'Recipe deduction', '2026-02-02 05:23:00'),
(87, 2, 2, 23, -0.100, 'issue', 'ORDER#42', 'Recipe deduction', '2026-02-02 05:23:00'),
(99, 1, 2, 20, -0.250, 'issue', 'ORDER#53', 'Recipe deduction', '2026-02-02 07:00:09'),
(100, 1, 2, 20, -0.250, 'issue', 'ORDER#54', 'Recipe deduction', '2026-02-02 07:00:48'),
(101, 1, 2, 20, -0.250, 'issue', 'ORDER#55', 'Recipe deduction', '2026-02-02 07:21:19'),
(102, 2, 2, 23, -0.100, 'issue', 'ORDER#55', 'Recipe deduction', '2026-02-02 07:21:19'),
(103, 1, 2, 20, -0.250, 'issue', 'ORDER#56', 'Recipe deduction', '2026-02-02 12:25:27'),
(104, 2, 2, 23, -0.100, 'issue', 'ORDER#56', 'Recipe deduction', '2026-02-02 12:25:27'),
(105, 1, 2, 20, -0.250, 'issue', 'ORDER#57', 'Recipe deduction', '2026-02-02 12:26:10'),
(106, 2, 2, 23, -0.100, 'issue', 'ORDER#57', 'Recipe deduction', '2026-02-02 12:26:10'),
(107, 1, 2, 20, -0.250, 'issue', 'ORDER#58', 'Recipe deduction', '2026-02-02 12:27:26'),
(108, 2, 2, 23, -0.100, 'issue', 'ORDER#58', 'Recipe deduction', '2026-02-02 12:27:26'),
(109, 1, 2, 20, -0.250, 'issue', 'ORDER#59', 'Recipe deduction', '2026-02-02 12:31:29'),
(110, 2, 2, 23, -0.100, 'issue', 'ORDER#59', 'Recipe deduction', '2026-02-02 12:31:29'),
(111, 1, 2, 20, -0.250, 'issue', 'ORDER#60', 'Recipe deduction', '2026-02-02 12:33:39'),
(112, 2, 2, 23, -0.100, 'issue', 'ORDER#60', 'Recipe deduction', '2026-02-02 12:33:39'),
(113, 1, 2, 20, -0.250, 'issue', 'ORDER#61', 'Recipe deduction', '2026-02-02 12:36:15'),
(114, 2, 2, 23, -0.100, 'issue', 'ORDER#61', 'Recipe deduction', '2026-02-02 12:36:15'),
(115, 1, 2, 20, -0.250, 'issue', 'ORDER#62', 'Recipe deduction', '2026-02-02 12:37:41'),
(116, 2, 2, 23, -0.100, 'issue', 'ORDER#62', 'Recipe deduction', '2026-02-02 12:37:41'),
(117, 1, 2, 20, -0.250, 'issue', 'ORDER#63', 'Recipe deduction', '2026-02-02 12:38:51'),
(118, 2, 2, 23, -0.100, 'issue', 'ORDER#63', 'Recipe deduction', '2026-02-02 12:38:51'),
(119, 1, 2, 20, -0.250, 'issue', 'ORDER#64', 'Recipe deduction', '2026-02-02 12:40:49'),
(120, 2, 2, 23, -0.100, 'issue', 'ORDER#64', 'Recipe deduction', '2026-02-02 12:40:49'),
(121, 1, 2, 20, -0.250, 'issue', 'ORDER#64', 'Recipe deduction', '2026-02-02 12:40:49'),
(122, 2, 2, 23, -0.100, 'issue', 'ORDER#64', 'Recipe deduction', '2026-02-02 12:40:49'),
(123, 1, 2, 20, -0.250, 'issue', 'ORDER#65', 'Recipe deduction', '2026-02-02 12:41:25'),
(124, 2, 2, 23, -0.100, 'issue', 'ORDER#65', 'Recipe deduction', '2026-02-02 12:41:25'),
(125, 1, 2, 20, -0.250, 'issue', 'ORDER#66', 'Recipe deduction', '2026-02-02 12:41:49'),
(126, 1, 2, 20, -0.250, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(127, 2, 2, 23, -0.100, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(128, 1, 2, 20, -0.250, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(129, 2, 2, 23, -0.100, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(130, 1, 2, 20, -0.250, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(131, 1, 2, 20, -0.250, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(132, 1, 2, 20, -0.250, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(133, 1, 2, 20, -0.250, 'issue', 'ORDER#75', 'Recipe deduction', '2026-02-03 06:16:48'),
(134, 1, 2, 20, -0.250, 'issue', 'ORDER#76', 'Recipe deduction', '2026-02-04 05:49:14'),
(135, 2, 2, 23, -0.100, 'issue', 'ORDER#76', 'Recipe deduction', '2026-02-04 05:49:14'),
(136, 1, 2, 20, -0.250, 'issue', 'ORDER#77', 'Recipe deduction', '2026-02-04 05:49:37'),
(137, 2, 2, 23, -0.100, 'issue', 'ORDER#77', 'Recipe deduction', '2026-02-04 05:49:37'),
(138, 1, 2, 20, -0.250, 'issue', 'ORDER#78', 'Recipe deduction', '2026-02-04 05:58:33'),
(139, 1, 2, 20, -0.250, 'issue', 'ORDER#79', 'Recipe deduction', '2026-02-04 06:18:34'),
(140, 2, 2, 23, -0.100, 'issue', 'ORDER#79', 'Recipe deduction', '2026-02-04 06:18:34'),
(141, 1, 2, 20, -0.250, 'issue', 'ORDER#79', 'Recipe deduction', '2026-02-04 06:22:27'),
(142, 1, 2, 20, -0.250, 'issue', 'ORDER#79', 'Recipe deduction', '2026-02-04 06:23:12'),
(143, 2, 2, 23, -0.100, 'issue', 'ORDER#79', 'Recipe deduction', '2026-02-04 06:23:12'),
(144, 1, 2, 20, -0.250, 'issue', 'EVENT#1-POS#80', 'Recipe deduction', '2026-02-04 06:53:17'),
(145, 2, 2, 23, -0.100, 'issue', 'EVENT#1-POS#80', 'Recipe deduction', '2026-02-04 06:53:17'),
(146, 12, 2, 24, 50.000, 'receipt', 'GRN#2', 'GRN receipt', '2026-02-04 09:32:46'),
(147, 12, 1, 25, 50.000, 'receipt', 'GRN#3', 'GRN receipt', '2026-02-04 09:33:01'),
(149, 12, 2, 24, -0.250, 'issue', 'TEST_FIX', 'Recipe deduction', '2026-02-04 09:56:50'),
(150, 12, 2, 24, -0.250, 'issue', 'ORDER#65', 'Recipe deduction', '2026-02-04 10:00:22'),
(151, 12, 2, 24, -0.250, 'issue', 'ORDER#65', 'Recipe deduction', '2026-02-04 10:00:39'),
(152, 1, 2, 20, -0.250, 'issue', 'ORDER#81', 'Recipe deduction', '2026-02-11 04:53:46'),
(153, 2, 2, 23, -0.100, 'issue', 'ORDER#81', 'Recipe deduction', '2026-02-11 04:53:46'),
(154, 1, 2, 20, -0.250, 'issue', 'ORDER#82', 'Recipe deduction', '2026-02-11 05:45:57'),
(155, 2, 2, 23, -0.100, 'issue', 'ORDER#82', 'Recipe deduction', '2026-02-11 05:45:57'),
(156, 12, 2, 24, -0.250, 'issue', 'ORDER#83', 'Recipe deduction', '2026-02-11 06:05:33'),
(157, 12, 2, 24, -0.250, 'issue', 'ORDER#82', 'Recipe deduction', '2026-02-11 06:06:45'),
(158, 12, 2, 24, -0.250, 'issue', 'ORDER#83', 'Recipe deduction', '2026-02-11 06:07:55'),
(159, 12, 2, 24, -0.250, 'issue', 'ORDER#84', 'Recipe deduction', '2026-02-11 06:11:47'),
(160, 12, 2, 24, -0.250, 'issue', 'ORDER#84', 'Recipe deduction', '2026-02-11 06:12:23'),
(161, 1, 2, 20, -0.250, 'issue', 'ORDER#84', 'Recipe deduction', '2026-02-11 06:12:32'),
(162, 12, 2, 24, -0.250, 'issue', 'ORDER#82', 'Recipe deduction', '2026-02-11 06:13:33'),
(163, 1, 2, 20, -0.250, 'issue', 'ORDER#85', 'Recipe deduction', '2026-02-27 05:07:47'),
(164, 2, 2, 23, -0.100, 'issue', 'ORDER#85', 'Recipe deduction', '2026-02-27 05:07:47'),
(165, 12, 2, 24, -0.250, 'issue', 'ORDER#86', 'Recipe deduction', '2026-02-27 05:08:23'),
(166, 1, 2, 20, -0.250, 'issue', 'ORDER#85', 'Recipe deduction', '2026-02-27 05:08:54'),
(167, 1, 2, 20, -0.250, 'issue', 'ORDER#85', 'Recipe deduction', '2026-02-27 05:09:13'),
(168, 1, 2, 20, -0.250, 'issue', 'ORDER#87', 'Recipe deduction', '2026-03-03 05:26:32'),
(169, 2, 2, 23, -0.100, 'issue', 'ORDER#87', 'Recipe deduction', '2026-03-03 05:26:32'),
(170, 12, 2, 24, -0.250, 'issue', 'ORDER#88', 'Recipe deduction', '2026-03-03 05:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `stock_locations`
--

CREATE TABLE `stock_locations` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stock_locations`
--

INSERT INTO `stock_locations` (`id`, `name`, `created_at`) VALUES
(1, 'Main Store', '2026-01-08 11:39:59'),
(2, 'Kitchen', '2026-01-08 11:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `stock_transfers`
--

CREATE TABLE `stock_transfers` (
  `id` int NOT NULL,
  `from_location_id` int NOT NULL,
  `to_location_id` int NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stock_transfers`
--

INSERT INTO `stock_transfers` (`id`, `from_location_id`, `to_location_id`, `note`, `created_at`) VALUES
(1, 1, 2, 'Bulk transfer from Main Store to Kitchen', '2026-01-15 10:10:30');

-- --------------------------------------------------------

--
-- Table structure for table `stock_transfer_items`
--

CREATE TABLE `stock_transfer_items` (
  `id` int NOT NULL,
  `transfer_id` int NOT NULL,
  `item_id` int NOT NULL,
  `qty` decimal(12,3) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stock_transfer_items`
--

INSERT INTO `stock_transfer_items` (`id`, `transfer_id`, `item_id`, `qty`, `created_at`) VALUES
(1, 1, 3, 100.000, '2026-01-15 10:10:30'),
(2, 1, 1, 19.500, '2026-01-15 10:10:30'),
(3, 1, 6, 30.000, '2026-01-15 10:10:30'),
(4, 1, 5, 25.000, '2026-01-15 10:10:30'),
(5, 1, 2, 49.700, '2026-01-15 10:10:30');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `contact` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact`, `phone`, `email`, `created_at`) VALUES
(1, 'Azad Foods', 'Mr. Khan', '+92-300-1111111', 'khan@azadfoods.pk', '2026-01-09 04:42:22'),
(2, 'Kashmir Fresh', 'Ms. Sara', '+92-345-2222222', 'sara@kfresh.pk', '2026-01-09 04:42:22');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `symbol` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `name`, `symbol`, `created_at`) VALUES
(1, 'kilogram', 'kg', '2026-01-08 11:39:59'),
(2, 'gram', 'g', '2026-01-08 11:39:59'),
(3, 'liter', 'l', '2026-01-08 11:39:59'),
(4, 'milliliter', 'ml', '2026-01-08 11:39:59'),
(5, 'piece', 'pc', '2026-01-08 11:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `unit_conversions`
--

CREATE TABLE `unit_conversions` (
  `id` int NOT NULL,
  `from_unit_id` int NOT NULL,
  `to_unit_id` int NOT NULL,
  `factor` decimal(12,6) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `unit_conversions`
--

INSERT INTO `unit_conversions` (`id`, `from_unit_id`, `to_unit_id`, `factor`, `created_at`) VALUES
(1, 1, 2, 1000.000000, '2026-01-08 11:39:59'),
(2, 3, 4, 1000.000000, '2026-01-08 11:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `role_id` int DEFAULT NULL,
  `staff_id` int DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `staff_id`, `name`, `email`, `password_hash`, `created_at`) VALUES
(1, 1, NULL, 'admin', 'admin', '$2y$12$JsNB.TmUPGVAQJTfZvEX1OVqhLOuc6e.VNmTO9upDRkH66o6Ca4/C', '2026-01-08 11:39:59'),
(2, 5, 3, 'Chef', 'chef', '$2y$12$yhRz3g6gKsQjyuctMUJXuO2auXe1kgmOV9ZQQcMY2aes5lIEs20eW', '2026-02-04 05:00:30');

-- --------------------------------------------------------

--
-- Table structure for table `wastage_logs`
--

CREATE TABLE `wastage_logs` (
  `id` int NOT NULL,
  `item_id` int NOT NULL,
  `location_id` int NOT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adjustment_reasons`
--
ALTER TABLE `adjustment_reasons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `cash_drawers`
--
ALTER TABLE `cash_drawers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cash_movements`
--
ALTER TABLE `cash_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `drawer_id` (`drawer_id`);

--
-- Indexes for table `credit_ledger`
--
ALTER TABLE `credit_ledger`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cl_customer` (`customer_id`),
  ADD KEY `fk_cl_order` (`order_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_phone` (`phone`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_name` (`name`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `dining_tables`
--
ALTER TABLE `dining_tables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_event_slot_hall` (`event_date`,`slot`,`hall_id`),
  ADD KEY `fk_events_hall` (`hall_id`);

--
-- Indexes for table `event_addons`
--
ALTER TABLE `event_addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_catering_menu_items`
--
ALTER TABLE `event_catering_menu_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_event_recipe` (`event_id`,`recipe_id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `idx_event_id` (`event_id`);

--
-- Indexes for table `event_catering_orders`
--
ALTER TABLE `event_catering_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `fk_eco_pos_order` (`pos_order_id`);

--
-- Indexes for table `event_cost_items`
--
ALTER TABLE `event_cost_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_payments`
--
ALTER TABLE `event_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_pos_link`
--
ALTER TABLE `event_pos_link`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `event_tasks`
--
ALTER TABLE `event_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `folios`
--
ALTER TABLE `folios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `folio_charges`
--
ALTER TABLE `folio_charges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fc_booking` (`booking_id`),
  ADD KEY `fk_fc_folio` (`folio_id`),
  ADD KEY `folio_charges_ibfk_1` (`order_id`);

--
-- Indexes for table `folio_payments`
--
ALTER TABLE `folio_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `folio_id` (`folio_id`);

--
-- Indexes for table `grns`
--
ALTER TABLE `grns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `po_id` (`po_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `grn_items`
--
ALTER TABLE `grn_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grn_id` (`grn_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `batch_id` (`batch_id`);

--
-- Indexes for table `housekeeping_tasks`
--
ALTER TABLE `housekeeping_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `grn_item_id` (`grn_item_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_item_name` (`name`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `item_modifiers`
--
ALTER TABLE `item_modifiers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `kots`
--
ALTER TABLE `kots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `leave_type_id` (`leave_type_id`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `maintenance_tickets`
--
ALTER TABLE `maintenance_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `marquee_halls`
--
ALTER TABLE `marquee_halls`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `table_id` (`table_id`),
  ADD KEY `fk_orders_event` (`event_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `waiter_id` (`waiter_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `kot_id` (`kot_id`),
  ADD KEY `fk_oi_parent` (`parent_item_id`);

--
-- Indexes for table `order_item_modifiers`
--
ALTER TABLE `order_item_modifiers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_item_id` (`order_item_id`),
  ADD KEY `modifier_id` (`modifier_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `pos_audit_log`
--
ALTER TABLE `pos_audit_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `po_items`
--
ALTER TABLE `po_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `po_id` (`po_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `yield_unit_id` (`yield_unit_id`),
  ADD KEY `fk_recipe_output_item` (`output_item_id`);

--
-- Indexes for table `recipe_items`
--
ALTER TABLE `recipe_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `rosters`
--
ALTER TABLE `rosters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_staff_date` (`staff_id`,`work_date`);

--
-- Indexes for table `salary_payments`
--
ALTER TABLE `salary_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `expense_id` (`expense_id`),
  ADD KEY `idx_salary_payment_month` (`payment_month`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `fk_shifts_marked_by` (`marked_by_user_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_staff_department` (`department_id`);

--
-- Indexes for table `staff_leave_balance`
--
ALTER TABLE `staff_leave_balance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_staff_leave_year` (`staff_id`,`leave_type_id`,`year`),
  ADD KEY `leave_type_id` (`leave_type_id`),
  ADD KEY `idx_leave_balance_year` (`year`);

--
-- Indexes for table `stock_batches`
--
ALTER TABLE `stock_batches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `stock_ledger`
--
ALTER TABLE `stock_ledger`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `batch_id` (`batch_id`);

--
-- Indexes for table `stock_locations`
--
ALTER TABLE `stock_locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `from_location_id` (`from_location_id`),
  ADD KEY `to_location_id` (`to_location_id`);

--
-- Indexes for table `stock_transfer_items`
--
ALTER TABLE `stock_transfer_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transfer_id` (`transfer_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `symbol` (`symbol`);

--
-- Indexes for table `unit_conversions`
--
ALTER TABLE `unit_conversions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `from_unit_id` (`from_unit_id`),
  ADD KEY `to_unit_id` (`to_unit_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `fk_user_staff` (`staff_id`);

--
-- Indexes for table `wastage_logs`
--
ALTER TABLE `wastage_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `location_id` (`location_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adjustment_reasons`
--
ALTER TABLE `adjustment_reasons`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cash_drawers`
--
ALTER TABLE `cash_drawers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cash_movements`
--
ALTER TABLE `cash_movements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `credit_ledger`
--
ALTER TABLE `credit_ledger`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dining_tables`
--
ALTER TABLE `dining_tables`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `event_addons`
--
ALTER TABLE `event_addons`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_catering_menu_items`
--
ALTER TABLE `event_catering_menu_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_catering_orders`
--
ALTER TABLE `event_catering_orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_cost_items`
--
ALTER TABLE `event_cost_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_payments`
--
ALTER TABLE `event_payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_pos_link`
--
ALTER TABLE `event_pos_link`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_tasks`
--
ALTER TABLE `event_tasks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `folios`
--
ALTER TABLE `folios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `folio_charges`
--
ALTER TABLE `folio_charges`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `folio_payments`
--
ALTER TABLE `folio_payments`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `grns`
--
ALTER TABLE `grns`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `grn_items`
--
ALTER TABLE `grn_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `housekeeping_tasks`
--
ALTER TABLE `housekeeping_tasks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `item_modifiers`
--
ALTER TABLE `item_modifiers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kots`
--
ALTER TABLE `kots`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `maintenance_tickets`
--
ALTER TABLE `maintenance_tickets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `marquee_halls`
--
ALTER TABLE `marquee_halls`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `order_item_modifiers`
--
ALTER TABLE `order_item_modifiers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `pos_audit_log`
--
ALTER TABLE `pos_audit_log`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `po_items`
--
ALTER TABLE `po_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `recipe_items`
--
ALTER TABLE `recipe_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rosters`
--
ALTER TABLE `rosters`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salary_payments`
--
ALTER TABLE `salary_payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `staff_leave_balance`
--
ALTER TABLE `staff_leave_balance`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_batches`
--
ALTER TABLE `stock_batches`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `stock_ledger`
--
ALTER TABLE `stock_ledger`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=171;

--
-- AUTO_INCREMENT for table `stock_locations`
--
ALTER TABLE `stock_locations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock_transfer_items`
--
ALTER TABLE `stock_transfer_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `unit_conversions`
--
ALTER TABLE `unit_conversions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wastage_logs`
--
ALTER TABLE `wastage_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `cash_movements`
--
ALTER TABLE `cash_movements`
  ADD CONSTRAINT `cash_movements_ibfk_1` FOREIGN KEY (`drawer_id`) REFERENCES `cash_drawers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `credit_ledger`
--
ALTER TABLE `credit_ledger`
  ADD CONSTRAINT `fk_cl_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `fk_cl_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_events_hall` FOREIGN KEY (`hall_id`) REFERENCES `marquee_halls` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `event_addons`
--
ALTER TABLE `event_addons`
  ADD CONSTRAINT `event_addons_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_catering_menu_items`
--
ALTER TABLE `event_catering_menu_items`
  ADD CONSTRAINT `event_catering_menu_items_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_catering_menu_items_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_catering_orders`
--
ALTER TABLE `event_catering_orders`
  ADD CONSTRAINT `event_catering_orders_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_catering_orders_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`),
  ADD CONSTRAINT `event_catering_orders_ibfk_3` FOREIGN KEY (`location_id`) REFERENCES `stock_locations` (`id`),
  ADD CONSTRAINT `fk_eco_pos_order` FOREIGN KEY (`pos_order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `event_cost_items`
--
ALTER TABLE `event_cost_items`
  ADD CONSTRAINT `event_cost_items_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_payments`
--
ALTER TABLE `event_payments`
  ADD CONSTRAINT `event_payments_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_pos_link`
--
ALTER TABLE `event_pos_link`
  ADD CONSTRAINT `event_pos_link_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_pos_link_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_tasks`
--
ALTER TABLE `event_tasks`
  ADD CONSTRAINT `event_tasks_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`);

--
-- Constraints for table `folios`
--
ALTER TABLE `folios`
  ADD CONSTRAINT `folios_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `folio_charges`
--
ALTER TABLE `folio_charges`
  ADD CONSTRAINT `fk_fc_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_fc_folio` FOREIGN KEY (`folio_id`) REFERENCES `folios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `folio_charges_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `folio_payments`
--
ALTER TABLE `folio_payments`
  ADD CONSTRAINT `folio_payments_ibfk_1` FOREIGN KEY (`folio_id`) REFERENCES `folios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grns`
--
ALTER TABLE `grns`
  ADD CONSTRAINT `grns_ibfk_1` FOREIGN KEY (`po_id`) REFERENCES `purchase_orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `grns_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `grn_items`
--
ALTER TABLE `grn_items`
  ADD CONSTRAINT `grn_items_ibfk_1` FOREIGN KEY (`grn_id`) REFERENCES `grns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grn_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `grn_items_ibfk_3` FOREIGN KEY (`location_id`) REFERENCES `stock_locations` (`id`),
  ADD CONSTRAINT `grn_items_ibfk_4` FOREIGN KEY (`batch_id`) REFERENCES `stock_batches` (`id`);

--
-- Constraints for table `housekeeping_tasks`
--
ALTER TABLE `housekeeping_tasks`
  ADD CONSTRAINT `housekeeping_tasks_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_items_ibfk_2` FOREIGN KEY (`grn_item_id`) REFERENCES `grn_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoice_items_ibfk_3` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`);

--
-- Constraints for table `kots`
--
ALTER TABLE `kots`
  ADD CONSTRAINT `kots_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`),
  ADD CONSTRAINT `leave_requests_ibfk_2` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `maintenance_tickets`
--
ALTER TABLE `maintenance_tickets`
  ADD CONSTRAINT `maintenance_tickets_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`table_id`) REFERENCES `dining_tables` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_oi_parent` FOREIGN KEY (`parent_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`),
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`kot_id`) REFERENCES `kots` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_item_modifiers`
--
ALTER TABLE `order_item_modifiers`
  ADD CONSTRAINT `order_item_modifiers_ibfk_1` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_item_modifiers_ibfk_2` FOREIGN KEY (`modifier_id`) REFERENCES `item_modifiers` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `po_items`
--
ALTER TABLE `po_items`
  ADD CONSTRAINT `po_items_ibfk_1` FOREIGN KEY (`po_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `po_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `fk_recipe_output_item` FOREIGN KEY (`output_item_id`) REFERENCES `items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`yield_unit_id`) REFERENCES `units` (`id`);

--
-- Constraints for table `recipe_items`
--
ALTER TABLE `recipe_items`
  ADD CONSTRAINT `recipe_items_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `recipe_items_ibfk_3` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`);

--
-- Constraints for table `rosters`
--
ALTER TABLE `rosters`
  ADD CONSTRAINT `rosters_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `salary_payments`
--
ALTER TABLE `salary_payments`
  ADD CONSTRAINT `salary_payments_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `salary_payments_ibfk_2` FOREIGN KEY (`expense_id`) REFERENCES `expenses` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `shifts`
--
ALTER TABLE `shifts`
  ADD CONSTRAINT `fk_shifts_marked_by` FOREIGN KEY (`marked_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `shifts_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`);

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `fk_staff_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `staff_leave_balance`
--
ALTER TABLE `staff_leave_balance`
  ADD CONSTRAINT `staff_leave_balance_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_leave_balance_ibfk_2` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_batches`
--
ALTER TABLE `stock_batches`
  ADD CONSTRAINT `stock_batches_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `stock_batches_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `stock_locations` (`id`);

--
-- Constraints for table `stock_ledger`
--
ALTER TABLE `stock_ledger`
  ADD CONSTRAINT `stock_ledger_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `stock_ledger_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `stock_locations` (`id`),
  ADD CONSTRAINT `stock_ledger_ibfk_3` FOREIGN KEY (`batch_id`) REFERENCES `stock_batches` (`id`);

--
-- Constraints for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  ADD CONSTRAINT `stock_transfers_ibfk_1` FOREIGN KEY (`from_location_id`) REFERENCES `stock_locations` (`id`),
  ADD CONSTRAINT `stock_transfers_ibfk_2` FOREIGN KEY (`to_location_id`) REFERENCES `stock_locations` (`id`);

--
-- Constraints for table `stock_transfer_items`
--
ALTER TABLE `stock_transfer_items`
  ADD CONSTRAINT `stock_transfer_items_ibfk_1` FOREIGN KEY (`transfer_id`) REFERENCES `stock_transfers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_transfer_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);

--
-- Constraints for table `unit_conversions`
--
ALTER TABLE `unit_conversions`
  ADD CONSTRAINT `unit_conversions_ibfk_1` FOREIGN KEY (`from_unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `unit_conversions_ibfk_2` FOREIGN KEY (`to_unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `wastage_logs`
--
ALTER TABLE `wastage_logs`
  ADD CONSTRAINT `wastage_logs_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `wastage_logs_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `stock_locations` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
