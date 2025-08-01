-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2025 at 10:33 AM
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
-- Database: `old-cleaner`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `house` text DEFAULT NULL,
  `landmark` text DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `lat` varchar(255) NOT NULL,
  `lng` varchar(255) NOT NULL,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `uid`, `title`, `address`, `house`, `landmark`, `pincode`, `lat`, `lng`, `extra_field`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'work', 'noida', '504', 'newyork', '201309', '28.6197948', '77.3611549', NULL, 1, '2024-10-06 03:53:43', '2024-10-06 03:53:43'),
(2, 6, 'home', 'delhi', '404', 'abc', '201309', '28.6197948', '77.3611549', NULL, 1, '2024-10-23 17:16:37', '2024-10-23 17:16:37');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` text NOT NULL,
  `cover` text NOT NULL,
  `short_content` text NOT NULL,
  `content` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `cover` text NOT NULL,
  `descriptions` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `cover`, `descriptions`, `status`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 'Alteration', 'KPtaLenF6o83UW8ztWCr0JPPBzmDa6c2X68JAEzB.png', 'Appointment available', 1, NULL, '2024-08-25 06:05:21', '2024-11-04 02:20:10'),
(2, 'Dry Cleaning', '52TQAZz9Vtp2vbIRPWjebh4gReKPzHxyAn3XIGBZ.png', 'We wash & iron your cloth in a minimum of 2 days.', 1, NULL, '2024-08-25 06:09:03', '2024-11-04 02:17:27'),
(3, 'Press only', 'bEJEHASSyF9xjysXYIIwanlSaeT7UyPmrDDbU91K.png', 'We Iron your cloth in a minimum of 1 day.', 1, NULL, '2024-08-25 06:09:31', '2024-11-04 02:17:16'),
(4, 'Wash&Fold', 'bZgR3fhHqb9lHNQ7EttlYThUbwHE1zyIPkpRfNO5.png', 'by pounds', 1, NULL, '2024-08-25 06:10:13', '2024-11-04 02:16:59');

-- --------------------------------------------------------

--
-- Table structure for table `chat_rooms`
--

CREATE TABLE `chat_rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `last_message` text DEFAULT NULL,
  `last_message_type` tinyint(4) DEFAULT NULL,
  `extra_fields` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `cover` text NOT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `lng` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `cover`, `lat`, `lng`, `status`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 'United States', 'eufsYa3A5EEhm7rYH5SmCoI1mukoFqVDy5w9jLrd.webp', '28.6138954', '77.2090057', 1, NULL, '2024-08-25 02:29:45', '2024-08-29 06:55:08');

-- --------------------------------------------------------

--
-- Table structure for table `commission`
--

CREATE TABLE `commission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `rate` double NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commission`
--

INSERT INTO `commission` (`id`, `uid`, `rate`, `status`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 2, 5, 1, NULL, '2024-08-25 06:31:41', '2025-04-28 07:23:38'),
(2, 3, 10, 1, NULL, '2024-09-10 09:04:51', '2024-09-16 06:44:50'),
(3, 9, 5, 1, NULL, '2025-02-04 01:15:23', '2025-02-04 01:15:23');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `issue_with` tinyint(4) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `store_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `reason_id` int(11) DEFAULT NULL,
  `title` text DEFAULT NULL,
  `short_message` text DEFAULT NULL,
  `images` text DEFAULT NULL,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversions`
--

CREATE TABLE `conversions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `message_type` tinyint(4) NOT NULL,
  `reported` tinyint(4) DEFAULT NULL,
  `extra_fields` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favourites`
--

CREATE TABLE `favourites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `store_uid` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2018_11_06_222923_create_transactions_table', 1),
(4, '2018_11_07_192923_create_transfers_table', 1),
(5, '2018_11_15_124230_create_wallets_table', 1),
(6, '2019_08_19_000000_create_failed_jobs_table', 1),
(7, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(8, '2021_11_02_202021_update_wallets_uuid_table', 1),
(9, '2024_06_19_094240_create_address_table', 1),
(10, '2024_06_19_094240_create_blogs_table', 1),
(11, '2024_06_19_094240_create_categories_table', 1),
(12, '2024_06_19_094240_create_chat_rooms_table', 1),
(13, '2024_06_19_094240_create_cities_table', 1),
(14, '2024_06_19_094240_create_commission_table', 1),
(15, '2024_06_19_094240_create_complaints_table', 1),
(16, '2024_06_19_094240_create_contacts_table', 1),
(17, '2024_06_19_094240_create_conversions_table', 1),
(18, '2024_06_19_094240_create_favourites_table', 1),
(19, '2024_06_19_094241_create_offers_table', 1),
(20, '2024_06_19_094241_create_orders_table', 1),
(21, '2024_06_19_094241_create_otp_table', 1),
(22, '2024_06_19_094241_create_pages_table', 1),
(23, '2024_06_19_094241_create_payments_table', 1),
(24, '2024_06_19_094241_create_rating_table', 1),
(25, '2024_06_19_094241_create_redeem_table', 1),
(26, '2024_06_19_094241_create_referral_table', 1),
(27, '2024_06_19_094241_create_referralcodes_table', 1),
(28, '2024_06_19_094241_create_register_request_table', 1),
(29, '2024_06_19_094241_create_services_table', 1),
(30, '2024_06_19_094241_create_settings_table', 1),
(31, '2024_06_19_094241_create_stores_table', 1),
(32, '2024_06_19_094242_create_sub_categories_table', 1),
(33, '2024_06_19_094242_create_timeslots_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `short_descriptions` text NOT NULL,
  `code` text NOT NULL,
  `type` tinyint(4) NOT NULL,
  `discount` double(10,2) NOT NULL,
  `upto` double(10,2) NOT NULL,
  `expire` date NOT NULL,
  `freelancer_ids` text NOT NULL,
  `max_usage` int(11) NOT NULL,
  `min_cart_value` double(10,2) NOT NULL,
  `validations` tinyint(4) NOT NULL,
  `user_limit_validation` int(11) DEFAULT NULL,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL DEFAULT 0,
  `self_pickup` tinyint(4) NOT NULL DEFAULT 0,
  `order_to` int(11) NOT NULL,
  `address` text NOT NULL,
  `items` text NOT NULL,
  `coupon_id` int(11) DEFAULT NULL,
  `coupon` text DEFAULT NULL,
  `discount` double(10,2) NOT NULL,
  `distance_cost` double(10,2) NOT NULL,
  `total` double(10,2) NOT NULL,
  `serviceTax` double(10,2) NOT NULL,
  `grand_total` double(10,2) NOT NULL,
  `pay_method` int(11) NOT NULL,
  `paid` text NOT NULL,
  `pickup_date` date NOT NULL,
  `pickup_slot` varchar(255) NOT NULL,
  `delivery_date` date NOT NULL,
  `delivery_slot` varchar(255) NOT NULL,
  `wallet_used` tinyint(4) NOT NULL DEFAULT 0,
  `wallet_price` double(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `uid`, `store_id`, `driver_id`, `self_pickup`, `order_to`, `address`, `items`, `coupon_id`, `coupon`, `discount`, `distance_cost`, `total`, `serviceTax`, `grand_total`, `pay_method`, `paid`, `pickup_date`, `pickup_slot`, `delivery_date`, `delivery_slot`, `wallet_used`, `wallet_price`, `notes`, `extra_field`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 2, 0, 0, 1, '{\"id\":1,\"uid\":4,\"title\":\"work\",\"address\":\"noida\",\"house\":\"504\",\"landmark\":\"newyork\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":1,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Shirt\",\"cover\":\"Men shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash\",\"sub_cate_name\":\"Mens\",\"quantity\":1},{\"id\":4,\"store_id\":2,\"cate_id\":1,\"sub_cate\":\"3\",\"name\":\"Suit\",\"cover\":\"68DLjirBOGepPTJwwtqhXJpVzyAaUkgqaYuu7rL2.png\",\"original_price\":20,\"sell_price\":15,\"discount\":5,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-10-05 13:48:48\",\"updated_at\":\"2024-10-05 13:48:48\",\"cate_name\":\"Dry Cleaning\",\"sub_cate_name\":\"Childrens\",\"quantity\":2}]', 0, 'NA', 0.00, 74.00, 40.00, 5.00, 119.00, 1, 'cod', '2024-10-06', '08:00 - 09:00', '2024-10-06', '10:00 - 11:00', 0, 0.00, NULL, NULL, 0, '2024-10-06 03:54:13', '2024-10-06 03:54:13'),
(2, 4, 2, 0, 0, 1, '{\"id\":1,\"uid\":4,\"title\":\"work\",\"address\":\"noida\",\"house\":\"504\",\"landmark\":\"newyork\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":2,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"T-Shirt\",\"cover\":\"Men T-Shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash\",\"sub_cate_name\":\"Mens\",\"quantity\":1},{\"id\":1,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Shirt\",\"cover\":\"Men shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 74.00, 20.00, 5.00, 99.00, 1, 'cod', '2024-10-06', '09:00 - 10:00', '2024-10-06', '09:00 - 10:00', 0, 0.00, NULL, NULL, 0, '2024-10-06 03:55:27', '2024-10-06 03:55:27'),
(3, 4, 2, 0, 0, 1, '{\"id\":1,\"uid\":4,\"title\":\"work\",\"address\":\"noida\",\"house\":\"504\",\"landmark\":\"newyork\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":1,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Shirt\",\"cover\":\"Men shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash\",\"sub_cate_name\":\"Mens\",\"quantity\":1},{\"id\":2,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"T-Shirt\",\"cover\":\"Men T-Shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 74.00, 20.00, 5.00, 99.00, 1, 'cod', '2024-10-07', '12:00 - 13:00', '2024-10-07', '13:00 - 14:00', 0, 0.00, NULL, NULL, 0, '2024-10-07 16:37:05', '2024-10-07 16:37:05'),
(4, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":1,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Shirt\",\"cover\":\"Men shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 74.00, 10.00, 5.00, 89.00, 1, 'cod', '2024-10-24', '09:00 - 10:00', '2024-10-25', '09:00 - 10:00', 0, 0.00, NULL, NULL, 0, '2024-10-23 17:16:52', '2024-10-23 17:16:52'),
(5, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":4,\"store_id\":2,\"cate_id\":1,\"sub_cate\":\"3\",\"name\":\"Suit\",\"cover\":\"68DLjirBOGepPTJwwtqhXJpVzyAaUkgqaYuu7rL2.png\",\"original_price\":20,\"sell_price\":15,\"discount\":5,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-10-05 13:48:48\",\"updated_at\":\"2024-10-05 13:48:48\",\"cate_name\":\"Dry Cleaning\",\"sub_cate_name\":\"Childrens\",\"quantity\":1}]', 0, 'NA', 0.00, 74.00, 15.00, 5.00, 94.00, 1, 'cod', '2024-10-29', '10:00 - 11:00', '2024-10-29', '11:00 - 12:00', 0, 0.00, NULL, NULL, 5, '2024-10-29 17:49:19', '2024-10-29 17:49:51'),
(6, 6, 2, 0, 0, 0, 'NA', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 58798.00, 10.00, 5.00, 58813.00, 1, 'cod', '2024-11-10', '08:00 - 09:00', '2024-11-10', '11:00 - 12:00', 0, 0.00, NULL, NULL, 0, '2024-11-10 13:40:56', '2024-11-10 13:40:56'),
(7, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 23519.00, 10.00, 3.00, 23532.00, 1, 'cod', '2024-11-10', '08:00 - 09:00', '2024-11-10', '09:00 - 10:00', 0, 0.00, NULL, NULL, 0, '2024-11-10 14:18:31', '2024-11-10 14:18:31'),
(8, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":2}]', 0, 'NA', 0.00, 23519.00, 20.00, 3.00, 23542.00, 1, 'cod', '2024-11-22', '13:00 - 14:00', '2024-11-22', '15:00 - 16:00', 0, 0.00, NULL, NULL, 0, '2024-11-22 08:06:58', '2024-11-22 08:06:58'),
(9, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1},{\"id\":2,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"T-Shirt\",\"cover\":\"Men T-Shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 2.00, 20.00, 3.00, 25.00, 1, 'cod', '2024-11-26', '09:00 - 10:00', '2024-11-26', '11:00 - 12:00', 0, 0.00, NULL, NULL, 0, '2024-11-26 17:37:28', '2024-11-26 17:37:28'),
(10, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 2.00, 10.00, 3.00, 15.00, 1, 'cod', '2024-12-02', '09:00 - 10:00', '2024-12-02', '10:00 - 11:00', 0, 0.00, NULL, NULL, 0, '2024-12-02 14:04:56', '2024-12-02 14:04:56'),
(11, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1},{\"id\":2,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"T-Shirt\",\"cover\":\"Men T-Shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 2.00, 20.00, 3.00, 25.00, 1, 'cod', '2024-12-02', '08:00 - 09:00', '2024-12-02', '11:00 - 12:00', 0, 0.00, NULL, NULL, 0, '2024-12-02 14:06:49', '2024-12-02 14:06:49'),
(12, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 2.00, 10.00, 3.00, 15.00, 1, 'cod', '2024-12-28', '08:00 - 09:00', '2024-12-28', '09:00 - 10:00', 0, 0.00, NULL, NULL, 0, '2024-12-28 07:45:18', '2024-12-28 07:45:18'),
(13, 6, 2, 0, 0, 1, '{\"id\":2,\"uid\":6,\"title\":\"home\",\"address\":\"delhi\",\"house\":\"404\",\"landmark\":\"abc\",\"pincode\":\"201309\",\"lat\":\"28.6197948\",\"lng\":\"77.3611549\",\"extra_field\":null,\"status\":1}', '[{\"id\":8,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Dress\",\"cover\":\"EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg\",\"original_price\":10,\"sell_price\":10,\"discount\":0,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-11-05 17:32:50\",\"updated_at\":\"2024-11-05 17:32:50\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 2.00, 10.00, 3.00, 15.00, 1, 'cod', '2025-01-01', '08:00 - 09:00', '2025-01-01', '09:00 - 10:00', 0, 0.00, NULL, NULL, 0, '2025-01-01 17:11:40', '2025-01-01 17:11:40'),
(14, 7, 2, 0, 0, 1, '{\"id\":3,\"uid\":7,\"title\":\"home\",\"address\":\"Newyork\",\"house\":\"G709\",\"landmark\":\"Trump Tower\",\"pincode\":\"227409\",\"lat\":\"40.7127753\",\"lng\":\"-74.0059728\",\"extra_field\":null,\"status\":1}', '[{\"id\":1,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"Shirt\",\"cover\":\"Men shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1},{\"id\":2,\"store_id\":2,\"cate_id\":4,\"sub_cate\":\"13\",\"name\":\"T-Shirt\",\"cover\":\"Men T-Shirt wash\",\"original_price\":12,\"sell_price\":10,\"discount\":2,\"variations\":null,\"status\":1,\"extra_field\":null,\"created_at\":\"2024-09-30 19:35:31\",\"updated_at\":\"2024-09-30 19:35:31\",\"cate_name\":\"Wash&Fold\",\"sub_cate_name\":\"Mens\",\"quantity\":1}]', 0, 'NA', 0.00, 2.00, 20.00, 3.00, 25.00, 1, 'cod', '2025-01-18', '08:00 - 09:00', '2025-01-18', '09:00 - 10:00', 0, 0.00, NULL, NULL, 0, '2025-01-18 02:17:55', '2025-01-18 02:17:55');

-- --------------------------------------------------------

--
-- Table structure for table `otp`
--

CREATE TABLE `otp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `otp` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp`
--

INSERT INTO `otp` (`id`, `otp`, `email`, `status`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, '165299', 'krishnapandeyme3@gmail.com', 0, NULL, '2024-09-15 17:43:03', '2024-09-15 17:43:03'),
(2, '521672', 'krishnapandeyme3@gmail.com', 0, NULL, '2024-09-15 17:43:39', '2024-09-15 17:43:39'),
(3, '717977', 'krishnapandeyme3@gmail.com', 0, NULL, '2024-09-15 17:44:30', '2024-09-15 17:44:30'),
(4, '775970', 'sunil.tiwari@networsys.com', 0, NULL, '2024-10-17 02:24:40', '2024-10-17 02:24:40'),
(5, '574547', 'sunil.tiwari@networsys.com', 0, NULL, '2024-10-17 02:24:58', '2024-10-17 02:24:58'),
(6, '263274', 'sunil.tiwari@networsys.com', 0, NULL, '2024-10-19 18:58:36', '2024-10-19 18:58:36'),
(7, '424149', 'krishnapandeyme3@gmail.com', 0, NULL, '2024-10-19 19:02:16', '2024-10-19 19:02:16'),
(8, '669093', 'krishnapandeyme3@gmail.com', 0, NULL, '2024-10-19 19:06:12', '2024-10-19 19:06:12'),
(9, '566996', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-14 15:57:39', '2025-01-14 15:57:39'),
(10, '354419', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-14 15:58:09', '2025-01-14 15:58:09'),
(11, '181763', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-15 03:11:16', '2025-01-15 03:11:16'),
(12, '998401', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-15 03:17:11', '2025-01-15 03:17:11'),
(13, '826720', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-15 03:21:51', '2025-01-15 03:21:51'),
(14, '147573', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-15 03:22:52', '2025-01-15 03:22:52'),
(15, '144831', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-15 03:24:39', '2025-01-15 03:24:39'),
(16, '598992', 'rajtiwari901@gmail.com', 0, NULL, '2025-01-15 11:26:55', '2025-01-15 11:26:55'),
(17, '991944', 'rajtiwari901@gmail.com', 0, NULL, '2025-01-15 11:27:33', '2025-01-15 11:27:33'),
(18, '901185', 'sst9881@gmail.com', 0, NULL, '2025-01-16 03:19:34', '2025-01-16 03:19:34'),
(19, '297195', 'sst9881@gmail.com', 0, NULL, '2025-01-16 03:20:07', '2025-01-16 03:20:07'),
(20, '840488', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-16 16:38:16', '2025-01-16 16:38:16'),
(21, '404868', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-16 17:00:30', '2025-01-16 17:00:30'),
(22, '722722', 'ranirahulpandey@gmail.com', 0, NULL, '2025-01-16 17:01:40', '2025-01-16 17:01:40'),
(23, '136578', 'sunil.tiwari@logicssphere.com', 1, NULL, '2025-01-18 02:16:08', '2025-01-18 02:16:35'),
(24, '857923', 'vgyjmnbv@gmail.com', 1, NULL, '2025-01-30 14:50:01', '2025-01-30 14:50:17'),
(25, '405423', 'bob@yopmail.com', 0, NULL, '2025-03-18 09:09:18', '2025-03-18 09:09:18'),
(26, '815539', 'bob@yopmail.com', 0, NULL, '2025-03-18 09:09:26', '2025-03-18 09:09:26'),
(27, '547050', 'syswim79@gmail.com', 0, NULL, '2025-03-18 18:14:12', '2025-03-18 18:14:12'),
(28, '794832', 'syswim79@gmail.com', 0, NULL, '2025-03-18 18:14:26', '2025-03-18 18:14:26'),
(29, '646942', 'syswim79@gmail.com', 0, NULL, '2025-03-18 18:15:16', '2025-03-18 18:15:16'),
(30, '881766', 'krishnapandeyme@gmail.com', 0, NULL, '2025-03-27 12:27:09', '2025-03-27 12:27:09'),
(31, '853043', 'krishnapandeyme@gmail.com', 0, NULL, '2025-03-27 12:27:17', '2025-03-27 12:27:17'),
(32, '761591', 'Support@networsys.com', 0, NULL, '2025-03-27 12:27:46', '2025-03-27 12:27:46'),
(33, '130232', 'jitesh.sharma@networsys.com', 0, NULL, '2025-04-01 12:25:28', '2025-04-01 12:25:28'),
(34, '587737', 'jitesh.sharma@networsys.com', 0, NULL, '2025-04-01 12:25:32', '2025-04-01 12:25:32'),
(35, '718534', 'jitesh.sharma@networsys.com', 0, NULL, '2025-04-01 12:25:50', '2025-04-01 12:25:50');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `content` longtext NOT NULL,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `name`, `content`, `extra_field`, `status`, `created_at`, `updated_at`) VALUES
(1, 'About us', '<p>Welcome to App Cleaners! Our story begins with a single mom who faced a daily struggle that might sound all too familiar. Between balancing work, caring for my children, and managing the endless list of household chores, I found myself overwhelmed by the one task that seemed to never end&mdash;laundry. With no time to spare and a growing pile of clothes, I realized that something had to change. I needed a solution that would not only ease my burden but also give myself back the precious time I needed to focus on what truly mattered: my family. That&#39;s where I started. At App Cleaners, we understand the challenges of modern life and the importance of finding a reliable and efficient solution to manage your laundry needs. Our mission is simple: to provide a seamless laundry service that takes the hassle out of your day-today routine. We offer convenient, free pick-up and delivery right to your door, so you can spend more time on the things you love with one simple app on your phone. But we don&rsquo;t stop there. We know that keeping track of your laundry can be just as challenging as doing it. That&rsquo;s why we&rsquo;ve integrated advanced tracking technology into our service. With our easy-to-use tracking system, you&rsquo;ll always know where your laundry is and when it will be returned to you, giving you peace of mind and complete control. Our commitment goes beyond just washing and folding clothes. We&rsquo;re here to offer support, convenience, and a helping hand, so you can focus on what&rsquo;s truly important. Whether you&rsquo;re a busy professional, a growing family, or anyone in need of a little extra time, App Cleaners is here to make your life a little easier and a lot more organized. Thank you for choosing us. We&rsquo;re excited to be part of your journey and to help lighten your load, one load of laundry at a time</p>', 'NA', 1, '2024-08-25 02:08:51', '2024-09-16 04:44:24'),
(2, 'Privacy', '<p><!-- wp:heading --></p>\n\n<p><!-- /wp:heading --><!-- wp:paragraph --></p>\n\n<h2><strong>Privacy Policy for APP Cleaners, LLC </strong></h2>\n\n<p><strong>Effective Date:</strong> [Insert Date]</p>\n\n<p><strong>App Cleaners LLC</strong>&nbsp;is committed to protecting your privacy. This Privacy Policy outlines how we collect, use, disclose, and safeguard your information when you use our mobile application(s) and services available through Google Play (collectively referred to as &quot;the App&quot;). Please read this policy carefully. By using the App, you consent to the practices described herein.</p>\n\n<hr />\n<h2>1. Information We Collect</h2>\n\n<p>We may collect and process the following types of information:</p>\n\n<h4><strong>1.1 Information You Provide</strong></h4>\n\n<ul>\n	<li><strong>Account Information:</strong> When you register or interact with the App, we may collect your name, email address, phone number, and other necessary details.</li>\n	<li><strong>Feedback or Support Requests:</strong> Any information you provide when contacting us for support or submitting feedback.</li>\n</ul>\n\n<h5><strong>1.2 Automatically Collected Information</strong></h5>\n\n<ul>\n	<li><strong>Device Information:</strong> Includes your device ID, operating system, and app version.</li>\n	<li><strong>Usage Data:</strong> Information on how you interact with the App, such as features used, pages viewed, and time spent in the App.</li>\n	<li><strong>Location Data:</strong> If enabled, precise or approximate location data to improve App functionality.</li>\n</ul>\n\n<h5><strong>1.3 Third-Party Data</strong></h5>\n\n<p>If the App integrates with third-party services (e.g., Google Analytics, Firebase), we may collect data shared by these services in accordance with their privacy policies.</p>\n\n<hr />\n<h3>2. How We Use Your Information</h3>\n\n<p>We use your information for the following purposes:</p>\n\n<ol>\n	<li>To operate and maintain the App.</li>\n	<li>To personalize your experience and improve functionality.</li>\n	<li>To respond to inquiries, provide support, and resolve issues.</li>\n	<li>To analyze trends, usage, and app performance for improvement.</li>\n	<li>To comply with legal obligations and prevent fraudulent or unauthorized activity.</li>\n</ol>\n\n<hr />\n<h3>3. Sharing Your Information</h3>\n\n<p>We may share your data only under these circumstances:</p>\n\n<ol>\n	<li><strong>With Service Providers:</strong> Trusted third parties who assist us in operating the App (e.g., hosting, analytics, payment processing).</li>\n	<li><strong>For Legal Compliance:</strong> If required by law or to protect rights, property, or safety.</li>\n	<li><strong>With Your Consent:</strong> When you explicitly agree to share your data for a specific purpose.</li>\n</ol>\n\n<hr />\n<h3>4. Data Retention</h3>\n\n<p>We retain your data only as long as necessary to fulfill the purposes outlined in this Privacy Policy or as required by law. Once the data is no longer needed, we securely delete or anonymize it.</p>\n\n<hr />\n<h3>5. Security of Your Information</h3>\n\n<p>We use commercially reasonable security measures to protect your data from unauthorized access, alteration, disclosure, or destruction. However, no system is completely secure, and we cannot guarantee absolute security.</p>\n\n<hr />\n<h3>6. Your Choices and Rights</h3>\n\n<p>You have the following rights regarding your information:</p>\n\n<ul>\n	<li><strong>Access and Update:</strong> You can access or update your personal information through the App or by contacting us.</li>\n	<li><strong>Opt-Out:</strong> You may opt out of data collection by disabling certain features (e.g., location tracking) or uninstalling the App.</li>\n	<li><strong>Data Deletion:</strong> You can request the deletion of your data by contacting us at <b>appcleaners1@gmail.com</b>.</li>\n</ul>\n\n<hr />\n<h3>7. Third-Party Links</h3>\n\n<p>The App may contain links to third-party websites or services. We are not responsible for their privacy practices and encourage you to review their privacy policies.</p>\n\n<hr />\n<h3>8. Children&rsquo;s Privacy</h3>\n\n<p>The App is not intended for children under the age of 13. We do not knowingly collect personal information from children. If we become aware of such data, we will take steps to delete it promptly.</p>\n\n<hr />\n<h3>9. International Users</h3>\n\n<p>If you access the App from outside [Insert Country/Region], your information may be transferred to and processed in a country where privacy laws may differ from your jurisdiction. By using the App, you consent to this transfer.</p>\n\n<hr />\n<h3>10. Updates to This Privacy Policy</h3>\n\n<p>We may update this Privacy Policy periodically. We encourage you to review this page frequently to stay informed. Changes will be effective upon posting to this page with an updated <strong>Effective Date</strong>.</p>\n\n<hr />\n<h3>11. Contact Us</h3>\n\n<p>If you have any questions or concerns about this Privacy Policy or our data practices, please contact us at:</p>\n\n<p><strong>App Cleaners LLC</strong><br />\n<strong>Email:</strong>&nbsp;appcleaners1@gmail.com</p>\n\n<p><!-- /wp:paragraph --></p>', 'NA', 1, '2024-08-25 02:08:51', '2024-11-21 12:44:03'),
(3, 'Terms & Conditions', '<h2>App Cleaner Terms and Conditions</h2>\n\n<p><strong>Effective Date: October 6, 2024</strong></p>\n\n<p>Welcome to App Cleaner, your trusted online laundry service. By using our services, you agree to the following terms and conditions. Please read them carefully.</p>\n\n<h3>1. <strong>Acceptance of Terms</strong></h3>\n\n<p>By accessing and using the App Cleaner service (the &ldquo;Service&rdquo;), whether via our mobile app or website, you agree to be bound by these Terms and Conditions, as well as our Privacy Policy and any other guidelines or rules provided by App Cleaner.</p>\n\n<h3>2. <strong>Services</strong></h3>\n\n<p>App Cleaner offers online laundry, dry cleaning, and ironing services in New York. Our services include the pickup and delivery of clothes to and from your provided address, and the cleaning of these items according to your selected preferences.</p>\n\n<p>We reserve the right to modify or discontinue the Service (or any part thereof) with or without notice, at any time.</p>\n\n<h3>3. <strong>User Responsibilities</strong></h3>\n\n<p>By using our Service, you agree to:</p>\n\n<ul>\n	<li>Provide accurate and complete information during the booking process.</li>\n	<li>Ensure the safety and security of any items being picked up or delivered (e.g., ensuring garments are accessible for collection).</li>\n	<li>Clearly label and separate any items that require special attention (e.g., delicate fabrics or items with special care instructions).</li>\n</ul>\n\n<h3>4. <strong>Garment Care &amp; Liability</strong></h3>\n\n<ul>\n	<li>\n	<p><strong>Best Efforts</strong>: We treat your clothes with utmost care, following professional cleaning standards. However, App Cleaner is not responsible for:</p>\n\n	<ul>\n		<li>Pre-existing damage to garments, such as tears, stains, or loose stitching.</li>\n		<li>Minor shrinkage, fading, or other effects typical of the cleaning process.</li>\n		<li>Garments with unclear care instructions or those labeled &ldquo;Dry Clean Only&rdquo; that were incorrectly specified for a laundry service.</li>\n	</ul>\n	</li>\n	<li>\n	<p><strong>Damage Limitation</strong>: In the rare event of loss or damage caused by our service, our liability is limited to <strong>10 times the charge</strong> for cleaning the specific item, with a maximum claim value of <strong>$200 per order</strong>.</p>\n	</li>\n	<li>\n	<p><strong>Lost Items</strong>: In case of lost garments, we will conduct a thorough investigation. If the garment is confirmed lost due to our negligence, compensation will be provided based on the age and value of the item at the time of the loss.</p>\n	</li>\n</ul>\n\n<h3>5. <strong>Order Cancellations &amp; Modifications</strong></h3>\n\n<ul>\n	<li><strong>Cancellations</strong>: Orders may be canceled without charge if done so at least <strong>2 hours</strong> before the scheduled pickup time. Cancellations after this period may incur a fee up to <strong>50% of the service cost</strong>.</li>\n	<li><strong>Modifications</strong>: Changes to your order (such as adding/removing items) must be made before the scheduled pickup. Once picked up, no modifications will be allowed.</li>\n</ul>\n\n<h3>6. <strong>Payment Terms</strong></h3>\n\n<ul>\n	<li><strong>Billing</strong>: All payments for services will be processed at the time of delivery or completion of the service. Accepted payment methods include credit cards, debit cards, and mobile payment solutions.</li>\n	<li><strong>Subscription Services</strong>: For customers using our recurring laundry services, billing occurs on a monthly basis. Cancellation of subscription services must be done at least <strong>5 days</strong> before the renewal date to avoid being charged for the next billing cycle.</li>\n	<li><strong>Failed Payments</strong>: In case of failed payment or insufficient funds, we reserve the right to suspend or cancel your service until the balance is settled.</li>\n</ul>\n\n<h3>7. <strong>Refunds</strong></h3>\n\n<p>Refunds will only be issued in accordance with our <strong>Refund Policy</strong>. In cases where the service does not meet expectations, we will attempt to correct the order first before considering a refund.</p>\n\n<h3>8. <strong>Pickup &amp; Delivery</strong></h3>\n\n<ul>\n	<li><strong>Pickup and Delivery</strong>: Our service includes the pickup of your laundry from your designated address and delivery back once cleaned. The time and date of pickup and delivery are as agreed during the booking process.</li>\n	<li><strong>Missed Pickup or Delivery</strong>: If a pickup or delivery is missed due to the customer being unavailable at the scheduled time, we will attempt to reschedule. Repeated missed pickups or deliveries may result in additional charges.</li>\n</ul>\n\n<h3>9. <strong>Prohibited Items</strong></h3>\n\n<p>Customers agree not to send items that are hazardous, illegal, or prohibited by law (e.g., flammable materials). If such items are discovered in your laundry, we reserve the right to refuse service and may report the incident to authorities if necessary.</p>\n\n<h3>10. <strong>Privacy &amp; Data Usage</strong></h3>\n\n<p>We are committed to protecting your personal information. Please refer to our <strong>Privacy Policy</strong> for details on how we collect, use, and protect your information.</p>\n\n<h3>11. <strong>Service Disruptions</strong></h3>\n\n<p>While we strive to provide uninterrupted service, there may be circumstances beyond our control (e.g., weather conditions, transportation issues, or technical problems) that may delay or disrupt service. We will notify you as soon as possible in the event of any delays or service changes.</p>\n\n<h3>12. <strong>Termination</strong></h3>\n\n<p>App Cleaner reserves the right to terminate or suspend your access to our services for any reason, including violation of these Terms and Conditions, or for any behavior we deem inappropriate or harmful.</p>\n\n<h3>13. <strong>Indemnity</strong></h3>\n\n<p>By using our services, you agree to indemnify and hold harmless App Cleaner, its affiliates, employees, and partners from any claims, damages, or losses resulting from your violation of these terms or your misuse of the Service.</p>\n\n<h3>14. <strong>Governing Law</strong></h3>\n\n<p>These Terms and Conditions are governed by the laws of the State of New York. Any legal action or dispute arising from these terms will be settled in the courts of New York.</p>\n\n<h3>15. <strong>Changes to Terms</strong></h3>\n\n<p>We reserve the right to modify these Terms and Conditions at any time. Any changes will be posted on our website or app, and it is your responsibility to review them periodically. Continued use of the Service following the posting of changes constitutes acceptance of those changes.</p>\n\n<hr />\n<p>If you have any questions regarding these terms, please contact us at <strong><a rel=\"noopener\">support@appcleaner.com</a></strong></p>', 'NA', 1, '2024-08-25 02:08:51', '2024-10-06 13:09:17'),
(4, 'Refund Policy', '<p>App Cleaner Refund Policy</p>\n\n<p>At App Cleaner, customer satisfaction is our top priority. If you are not fully satisfied with our services, we are here to assist you. Please review our refund policy outlined below:</p>\n\n<p>1. Eligibility for Refunds<br />\nService Quality Issues: If your garments are damaged, improperly cleaned, or not up to our quality standards, you may be eligible for a partial or full refund.<br />\nWrong or Missing Items: If your order contains items that do not belong to you or if items are missing, please notify us within 24 hours of delivery. We will resolve the issue by either re-cleaning, returning the correct item, or providing a refund as appropriate.<br />\n2. Conditions for Refunds<br />\nRefund requests must be submitted within 7 days of the service completion.<br />\nItems must not be worn or used after delivery to qualify for a refund due to quality issues.<br />\nAny damages or concerns must be reported with photo evidence and a description of the issue.<br />\nFor subscriptions or recurring services, refunds are only available for unused services in the billing cycle.<br />\n3. Non-Refundable Situations<br />\nGarments that were already damaged prior to cleaning (e.g., tears, pre-existing stains).<br />\nItems lost or damaged due to incorrect information provided by the customer (e.g., improper labeling, non-compliance with care instructions).<br />\nMinor shrinkage, color fading, or fabric wear consistent with normal laundering processes, unless caused by negligence on our part.<br />\nRefund requests made after the 7-day window.<br />\n4. Refund Process<br />\nIf eligible, refunds will be issued in the original form of payment within 5-7 business days of approval.<br />\nFor issues involving re-cleaning or redoing the service, the corrected order will be prioritized at no additional cost.<br />\n5. Requesting a Refund<br />\nTo initiate a refund, please contact our customer service team at support@appcleaner.com &nbsp;. Be sure to include your order number and a detailed description of the issue.<br />\n6. Cancellations and Adjustments<br />\nSame-Day Cancellations: If you need to cancel your order, please do so at least 2 hours before the scheduled pickup time to avoid any charges. Cancellations after this period may result in a 50% charge of the service fee.<br />\nChanges to Orders: If adjustments are needed (such as adding or removing items), they must be requested before the scheduled pickup.<br />\n&nbsp;</p>', 'NA', 1, '2024-08-25 02:08:51', '2024-10-06 13:07:08'),
(5, 'Frequently Asked Questions', '<p><br />\nHere&rsquo;s a comprehensive FAQ (Frequently Asked Questions) section for &quot;App Cleaner,&quot; a New York-based online laundry service:</p>\n\n<p>App Cleaner FAQ<br />\n1. What is App Cleaner?<br />\nApp Cleaner is a professional online laundry and dry cleaning service that provides convenient pickup and delivery options in New York. We offer laundry, dry cleaning, and ironing services to help you keep your clothes fresh and clean.</p>\n\n<p>2. How does App Cleaner work?<br />\nUsing App Cleaner is simple:</p>\n\n<p>Schedule a Pickup: Book a pickup through our mobile app or website by selecting your preferred date and time.<br />\nWe Clean Your Items: Our team collects your laundry, cleans it according to your specifications, and takes extra care with delicate items.<br />\nDelivery to Your Doorstep: Once your items are ready, we deliver them back to your chosen address, clean and ready to wear.<br />\n3. What services do you offer?<br />\nWe offer the following services:</p>\n\n<p>Wash &amp; Fold: General laundry services, including washing, drying, and folding.<br />\nDry Cleaning: Professional dry cleaning for delicate garments that require special care.<br />\nIroning/Pressing: Neatly ironed or pressed clothes for a crisp finish.<br />\nSpecial Garments: We handle specialty items like wedding dresses, suits, and more.<br />\n4. Which areas do you serve?<br />\nWe currently serve New York City and nearby areas. You can check if we service your area by entering your zip code on our app or website.</p>\n\n<p>5. What are your hours of operation?<br />\nOur pickup and delivery services are available:</p>\n\n<p>Monday to Saturday: 8:00 AM - 8:00 PM<br />\nSunday: 10:00 AM - 6:00 PM<br />\n6. How do I schedule a pickup?<br />\nYou can schedule a pickup through:</p>\n\n<p>Our mobile app (available on both iOS and Android).<br />\nOur website, by creating an account and selecting your preferred pickup time.<br />\n7. How long does it take to get my clothes back?<br />\nWe aim to provide a 24-48 hour turnaround for regular laundry and dry cleaning services. If you need express or same-day service, please contact us for availability.</p>\n\n<p>8. What is the cost of your services?<br />\nOur pricing depends on the type of service and items you need cleaned. You can view a detailed pricing list on our app or website, or contact our customer service for more information.</p>\n\n<p>9. Do you offer subscription plans?<br />\nYes, we offer flexible subscription plans for customers who need regular laundry services. Our plans offer discounted rates and a recurring service to suit your weekly or monthly laundry needs. Contact us or check our app for more details.</p>\n\n<p>10. What if I miss my pickup or delivery?<br />\nIf you are unavailable for your scheduled pickup or delivery, we will attempt to contact you to reschedule. Repeated missed appointments may result in a service fee.</p>\n\n<p>11. Can I change my pickup or delivery time?<br />\nYes, you can modify your pickup or delivery time by contacting customer service or making the change directly in the app. However, changes must be made at least 2 hours before the scheduled time to avoid any charges.</p>\n\n<p>12. What if my clothes are damaged or lost?<br />\nWe take the utmost care with your garments. In the rare event that an item is damaged or lost, please contact us within 24 hours of receiving your items. We will investigate the issue and, if appropriate, provide compensation according to our Refund Policy.</p>\n\n<p>13. Do you clean delicate or special fabrics?<br />\nYes, we handle delicate fabrics like silk, wool, and cashmere. Simply select the appropriate cleaning option (e.g., dry cleaning) when scheduling your service and inform us of any specific care instructions.</p>\n\n<p>14. Are there any items you don&rsquo;t accept?<br />\nWe do not accept:</p>\n\n<p>Hazardous materials (e.g., flammable substances, chemicals).<br />\nItems that are too soiled or contaminated.<br />\nItems not suitable for machine washing or dry cleaning based on the care label.<br />\n15. Do you offer same-day or express services?<br />\nYes, we offer same-day and express services depending on availability. Please contact our customer support for details and to check if your area is eligible.</p>\n\n<p>16. How do I pay for my service?<br />\nPayments can be made through the mobile app or website using:</p>\n\n<p>Credit/Debit cards<br />\nMobile payment options (e.g., Apple Pay, Google Pay)<br />\nYou will be charged after the service is completed and before delivery.<br />\n17. Is there a minimum order amount?<br />\nYes, we have a minimum order amount of $20 for laundry services. For dry cleaning or specialty items, minimum order amounts may vary based on the service selected.</p>\n\n<p>18. Do you offer contactless delivery?<br />\nYes, we offer contactless delivery. During checkout, you can choose the option to have your items left in a safe place without the need for in-person contact. You will be notified once the delivery is complete.</p>\n\n<p>19. How do I contact customer support?<br />\nYou can reach our customer support team through:</p>\n\n<p>Email: support@appcleaner.com<br />\nLive Chat: Available on our app and website<br />\n20. Can I track my order?<br />\nYes, you can track your order status in real time via the mobile app. You will receive notifications about your pickup, cleaning progress, and delivery.</p>', 'NA', 1, '2024-08-25 02:08:51', '2024-10-06 13:14:39'),
(6, 'Help', '<p>Contact Us<br />\nIf you have any questions or concerns about this Privacy Policy or our data practices, please&nbsp;<br />\ncontact us at:<br />\nAPP Cleaners, LLC<br />\nappcleaners1@gmail.com<br />\n+1-929-928-2679<br />\nAPP Cleaners</p>', 'NA', 1, '2024-08-25 02:08:51', '2024-10-06 13:12:18'),
(7, 'Legal Mentions', 'Legal Mentions', 'NA', 1, '2024-08-25 02:08:51', '2024-08-25 02:08:51'),
(8, 'Cookies', '<p>App Cleaner Cookie Policy<br />\nEffective Date: October 6, 2024</p>\n\n<p>App Cleaner (referred to as &quot;we,&quot; &quot;us,&quot; or &quot;our&quot;) is committed to safeguarding your privacy. This Cookie Policy explains how we use cookies and other tracking technologies on our website and mobile application. By using our services, you agree to the use of cookies as described in this policy.</p>\n\n<p>1. What Are Cookies?<br />\nCookies are small text files that are placed on your device (computer, tablet, or mobile phone) when you visit our website or use our app. These cookies help us provide a better user experience by remembering your preferences, gathering usage data, and personalizing content.</p>\n\n<p>2. Types of Cookies We Use<br />\nWe use the following types of cookies on our platform:</p>\n\n<p>Essential Cookies: These are necessary for the operation of our website and app. Without these cookies, some features, such as the ability to log in and book services, would not function properly.</p>\n\n<p>Performance and Analytics Cookies: These cookies collect information about how you interact with our site, such as which pages you visit most often. This data helps us improve our website and app&#39;s functionality and performance. We use tools like Google Analytics to analyze this information.</p>\n\n<p>Functionality Cookies: These cookies allow us to remember your preferences and choices, such as your language selection or the items you added to your cart. This makes your experience on our site more convenient.</p>\n\n<p>Targeting and Advertising Cookies: These cookies are used to deliver advertisements relevant to you. They may also limit the number of times you see an ad and help us measure the effectiveness of our campaigns. Third-party advertising platforms, like Google Ads and Facebook, may place these cookies on your device.</p>\n\n<p>3. Third-Party Cookies<br />\nIn some cases, third-party service providers may place cookies on your device to assist us in analyzing and improving the performance of our services. These third-party cookies are governed by the respective third parties&#39; privacy policies. We do not control how third parties use these cookies, but we ensure they comply with data protection laws.</p>\n\n<p>4. How We Use Cookies<br />\nCookies are used to:</p>\n\n<p>Improve User Experience: By remembering your preferences, cookies enable us to provide a more seamless and personalized experience.<br />\nAnalyze Site Traffic: We use cookies to monitor how users navigate our site and interact with its features, helping us optimize performance.<br />\nDeliver Personalized Ads: Cookies allow us to deliver relevant ads and track their performance, so you receive promotions and information that may interest you.<br />\n5. Managing and Disabling Cookies<br />\nYou have the option to accept or decline cookies through your browser or device settings. Most web browsers automatically accept cookies, but you can modify your settings to decline cookies if you prefer. However, please note that disabling cookies may affect the functionality of certain features on our website and app.</p>\n\n<p>To manage or disable cookies, follow the instructions provided by your browser:</p>\n\n<p>Google Chrome: Manage cookies in Chrome<br />\nMozilla Firefox: Enable and disable cookies<br />\nMicrosoft Edge: Block cookies<br />\nSafari: Manage cookies and website data<br />\nFor more detailed control over advertising-related cookies, you can also visit these websites:</p>\n\n<p>Google Ads Settings<br />\nYour Online Choices<br />\n6. Cookie Retention Period<br />\nCookies are stored on your device for varying lengths of time, depending on the type:</p>\n\n<p>Session Cookies: These cookies are temporary and expire once you close your browser or app.<br />\nPersistent Cookies: These cookies remain on your device until they expire or are manually deleted.<br />\n7. Changes to Our Cookie Policy<br />\nWe may update this Cookie Policy from time to time to reflect changes in technology, law, or our business operations. Any updates will be posted on this page, and you are encouraged to review this policy periodically.</p>\n\n<p>8. Contact Us<br />\nIf you have any questions or concerns about this Privacy Policy or our data practices, please&nbsp;<br />\ncontact us at:<br />\nAPP Cleaners, LLC<br />\nappcleaners1@gmail.com<br />\n+1-929-928-2679<br />\nAPP Cleaners</p>', 'NA', 1, '2024-08-25 02:08:51', '2024-10-06 13:11:55');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `env` tinyint(4) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `currency_code` varchar(255) NOT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `creds` text DEFAULT NULL,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `name`, `env`, `status`, `currency_code`, `cover`, `creds`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 'COD', 1, 1, 'USD', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2025-04-15 17:42:22'),
(2, 'Stripe', 1, 1, 'USD', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2024-08-25 02:08:51'),
(3, 'PayPal', 1, 1, 'USD', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2024-08-25 02:08:51'),
(4, 'PayTM', 1, 1, 'INR', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2024-08-25 02:08:51'),
(5, 'RazorPay', 1, 1, 'INR', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2024-08-25 02:08:51'),
(6, 'InstaMOJO', 1, 1, 'INR', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2024-08-25 02:08:51'),
(7, 'PayStack', 1, 1, 'NGN', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2024-08-25 02:08:51'),
(8, 'Flutterwave', 1, 1, 'NGN', 'NA', NULL, NULL, '2024-08-25 02:08:51', '2024-08-25 02:08:51');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `store_id` int(11) DEFAULT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `rate` double(10,2) NOT NULL,
  `msg` text NOT NULL,
  `from` tinyint(4) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `redeem`
--

CREATE TABLE `redeem` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner` int(11) NOT NULL,
  `redeemer` int(11) NOT NULL,
  `code` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `referral`
--

CREATE TABLE `referral` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amount` double(10,2) NOT NULL,
  `title` text NOT NULL,
  `message` text NOT NULL,
  `limit` int(11) NOT NULL,
  `who_received` tinyint(4) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `referralcodes`
--

CREATE TABLE `referralcodes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `code` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `referralcodes`
--

INSERT INTO `referralcodes` (`id`, `uid`, `code`, `status`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 4, 'QN0F7O3X1LJCU', 0, NULL, '2024-09-16 04:49:16', '2024-09-16 04:49:16'),
(2, 5, 'K6UHRUP7Y5Q8Z', 0, NULL, '2024-09-16 06:48:34', '2024-09-16 06:48:34'),
(3, 6, 'H0BK63ZNAWE6W', 0, NULL, '2024-10-05 19:00:54', '2024-10-05 19:00:54'),
(4, 7, 'BLEYDHFYWF3JX', 0, NULL, '2025-01-18 02:16:36', '2025-01-18 02:16:36'),
(5, 8, 'DMLDDZIGVFEI8', 0, NULL, '2025-01-30 14:50:18', '2025-01-30 14:50:18'),
(6, 12, 'G6BOXYS5OI0PL', 0, NULL, '2025-05-01 06:49:41', '2025-05-01 06:49:41'),
(7, 13, 'DEDHENSTZ2XB1', 0, NULL, '2025-05-01 06:53:24', '2025-05-01 06:53:24'),
(8, 14, 'NFPVXFBW5ECXF', 0, NULL, '2025-05-01 07:01:25', '2025-05-01 07:01:25'),
(9, 15, 'VFCLO9XJAMLM0', 0, NULL, '2025-05-01 07:08:52', '2025-05-01 07:08:52'),
(10, 16, 'XXKZ8OUKFMBE3', 0, NULL, '2025-05-01 08:15:01', '2025-05-01 08:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `register_request`
--

CREATE TABLE `register_request` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `country_code` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `categories` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `lng` varchar(255) DEFAULT NULL,
  `cid` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `zipcode` text DEFAULT NULL,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_id` int(11) NOT NULL,
  `cate_id` int(11) NOT NULL,
  `sub_cate` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `cover` text NOT NULL,
  `original_price` double(10,2) DEFAULT NULL,
  `sell_price` double(10,2) DEFAULT NULL,
  `discount` double(10,2) DEFAULT NULL,
  `variations` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `store_id`, `cate_id`, `sub_cate`, `name`, `cover`, `original_price`, `sell_price`, `discount`, `variations`, `status`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 2, 4, '13', 'Shirt', 'Men shirt wash', 12.00, 10.00, 2.00, NULL, 1, NULL, '2024-09-30 19:35:31', '2024-09-30 19:35:31'),
(2, 2, 4, '13', 'T-Shirt', 'Men T-Shirt wash', 12.00, 10.00, 2.00, NULL, 1, NULL, '2024-09-30 19:35:31', '2024-09-30 19:35:31'),
(3, 3, 4, '14', 'Top (Light)', 'Women Top (Light) wash', 12.00, 10.00, 2.00, NULL, 1, NULL, '2024-09-30 19:35:31', '2024-09-30 19:35:31'),
(4, 2, 1, '3', 'Suit', '68DLjirBOGepPTJwwtqhXJpVzyAaUkgqaYuu7rL2.png', 20.00, 15.00, 5.00, NULL, 1, NULL, '2024-10-05 13:48:48', '2024-10-05 13:48:48'),
(5, 2, 1, '1', 'Pant', 'QCYfvzvkrtfheGOcXhIWrhNUrilMiEoLi65ifgCd.png', 10.00, 8.00, 5.00, NULL, 1, NULL, '2024-11-05 17:30:45', '2024-11-05 17:30:45'),
(6, 2, 2, '6', 'Dress', 'AqhtdHBM2oexwJo1F0K1jvcc6uZunQscPERqQM1b.jpg', 10.00, 10.00, 0.00, NULL, 1, NULL, '2024-11-05 17:31:22', '2024-11-05 17:31:22'),
(7, 2, 3, '11', 'Dress', 'uqA6wJScdqiuLJFVNT1YgT97of2l9qoGPX9wDZDN.jpg', 10.00, 10.00, 0.00, NULL, 1, NULL, '2024-11-05 17:32:09', '2025-04-26 09:00:03'),
(8, 2, 4, '13', 'Dress', 'EwBh5jboZ4fr9YPq5Jdfsh7HQyqqhYNNY72bkAZH.jpg', 10.00, 10.00, 0.00, NULL, 1, NULL, '2024-11-05 17:32:50', '2024-11-05 17:32:50');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `tax` double(10,2) DEFAULT NULL,
  `delivery_charge` double(10,2) DEFAULT NULL,
  `delivery_type` varchar(20) DEFAULT NULL,
  `currencySymbol` varchar(255) NOT NULL,
  `currencySide` varchar(255) NOT NULL,
  `currencyCode` varchar(255) NOT NULL,
  `appDirection` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `sms_name` varchar(255) NOT NULL,
  `sms_creds` text NOT NULL,
  `have_shop` tinyint(4) NOT NULL,
  `findType` tinyint(4) NOT NULL DEFAULT 0,
  `reset_pwd` tinyint(4) NOT NULL DEFAULT 0,
  `user_login` tinyint(4) NOT NULL DEFAULT 0,
  `freelancer_login` tinyint(4) NOT NULL DEFAULT 0,
  `user_verify_with` tinyint(4) NOT NULL DEFAULT 0,
  `search_radius` double(10,2) NOT NULL DEFAULT 10.00,
  `country_modal` text NOT NULL,
  `default_country_code` varchar(255) NOT NULL,
  `default_city_id` varchar(255) DEFAULT NULL,
  `default_delivery_zip` varchar(255) DEFAULT NULL,
  `social` text DEFAULT NULL,
  `app_color` text NOT NULL,
  `app_status` tinyint(4) NOT NULL DEFAULT 1,
  `fcm_token` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `allowDistance` double NOT NULL,
  `searchResultKind` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `name`, `mobile`, `email`, `address`, `city`, `state`, `zip`, `country`, `tax`, `delivery_charge`, `delivery_type`, `currencySymbol`, `currencySide`, `currencyCode`, `appDirection`, `logo`, `sms_name`, `sms_creds`, `have_shop`, `findType`, `reset_pwd`, `user_login`, `freelancer_login`, `user_verify_with`, `search_radius`, `country_modal`, `default_country_code`, `default_city_id`, `default_delivery_zip`, `social`, `app_color`, `app_status`, `fcm_token`, `status`, `allowDistance`, `searchResultKind`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 'App Cleaner', '9582891843', 'appcleaners1@gmail.com', 'United Stated', 'United States', 'United States', '2154', 'United States', 3.00, 2.00, '0', '$', 'left', 'USD', 'lrt', 'Bn8KVyJ13hEFq1PNhMl2cRI9GDJekdPc57HpBDiU.png', '2', '{\"twilloCreds\":{\"sid\":\"\",\"token\":\"\",\"from\":\"\"},\"msg\":{\"key\":\"\",\"sender\":\"\"}}', 1, 0, 0, 0, 1, 1, 100000.00, '[{\"isChecked\":true,\"country_code\":\"IN\",\"country_name\":\"India\",\"dialling_code\":\"91\"},{\"isChecked\":true,\"country_code\":\"US\",\"country_name\":\"United States\",\"dialling_code\":\"1\"}]', '1', '1', '2154', '{\"website\":\"https://app-cleaners.com/\",\"playstore\":\"\",\"appstore\":\"\",\"facebook\":\"\",\"twitter\":\"\",\"instagram\":\"\"}', '#35d05b', 1, '##', 1, 10000000, 1, NULL, '2024-08-25 02:47:23', '2025-04-08 07:26:58');

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `cover` varchar(255) NOT NULL,
  `categories` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `lng` varchar(255) DEFAULT NULL,
  `cid` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `rating` double(10,2) NOT NULL DEFAULT 0.00,
  `total_rating` int(11) NOT NULL,
  `timing` text DEFAULT NULL,
  `images` text DEFAULT NULL,
  `zipcode` text DEFAULT NULL,
  `in_home` tinyint(4) NOT NULL DEFAULT 1,
  `popular` tinyint(4) NOT NULL DEFAULT 1,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `uid`, `name`, `cover`, `categories`, `address`, `lat`, `lng`, `cid`, `about`, `rating`, `total_rating`, `timing`, `images`, `zipcode`, `in_home`, `popular`, `extra_field`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Bob Laundry', 'PckltpIPyYPAPY6kZcCZAU8bse6yg3LI3Q2DfiGs.jpg', '1,2,3', 'Texas', '40.712728', '-74.006015', '1', 'dry cleaning and washing', 0.00, 0, 'NA', 'NA', '201309', 1, 1, NULL, 1, '2024-08-25 06:31:41', '2025-04-28 07:23:38'),
(2, 3, 'Networsys Technologies', 'qeRYOThRs4OqAX3NXygG1R3miC80R8YBnfqJLNDI.jpg', '1,2,3,4', 'Noida Uttar Pradesh India', '1234567890', '0987654321`', '1', 'reqsxcefvtghnyjmiklp; qaswedrtgyhjik,p wdrf', 0.00, 0, 'NA', 'NA', '201309', 1, 1, NULL, 1, '2024-09-10 09:04:51', '2025-04-28 12:00:58'),
(3, 9, 'EverGreen Cleaners', 'eQNcbB8VUJ8gs0Kovu59QieUqF4Kfb3zdqYWYm6n.png', '2,1,3,4', '10-63 Jackson Ave, Long Island City, NY 11101', '40.742919', '-73.952396', '1', 'LIC', 0.00, 0, 'NA', 'NA', '11101', 1, 1, NULL, 1, '2025-02-04 01:15:23', '2025-04-18 10:51:14');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cate_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `cover` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `extra_field` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `cate_id`, `name`, `cover`, `status`, `extra_field`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mens', '9efnneHod67wSEIFoKTEGXiU6hEWJIjaOR5qjfxD.png', 1, NULL, '2024-08-25 06:14:31', '2024-09-16 04:54:32'),
(2, 1, 'Womens', '4uJHZltY9hdeONaie9qP3ntoN4RfaFbIHQkO5ZaA.png', 1, NULL, '2024-08-25 06:14:59', '2024-08-25 06:14:59'),
(3, 1, 'Childrens', 'oDDO1rZtU1WiguWPsw1GIvMZDNT9ocT0nImh5w2r.png', 1, NULL, '2024-08-25 06:15:17', '2024-08-25 06:15:17'),
(4, 1, 'Others', '8hIhnooQnefYXC7mRE4e1knzJx5rO10slUwi3rET.png', 1, NULL, '2024-08-25 06:17:05', '2024-08-25 06:17:05'),
(5, 2, 'Mens', 'ugZXmevftzo9Svx649iliP0VJdQq7mKFgTQF8lwI.png', 1, NULL, '2024-08-25 06:18:16', '2025-04-15 17:41:02'),
(6, 2, 'Womens', 'wXEuXx6pQY8OhVMjDoKUFOre15H4nneCqmWh1uNp.png', 1, NULL, '2024-08-25 06:19:17', '2024-08-25 06:19:17'),
(7, 2, 'Childrens', 'UjRzB0GNmDYJ8H2Abo8yNtwMBKCHLaZw57bFKtxz.png', 1, NULL, '2024-08-25 06:19:47', '2024-08-25 06:19:47'),
(8, 2, 'Others', '2QujqQi3fO47I6zm0zgiVYufFhCZuRtvKP2Jj4uc.png', 1, NULL, '2024-08-25 06:20:07', '2024-08-25 06:20:07'),
(9, 3, 'Mens', 'CHarZxyAjMRQR779VHowFoZlGA4uil4MK9LRuumQ.png', 1, NULL, '2024-08-25 06:20:33', '2024-08-25 06:20:33'),
(10, 3, 'Womens', 'JiU2qdUqeySdt04nyCfhISsur9YKhNcjKuO113r0.png', 1, NULL, '2024-08-25 06:21:08', '2024-08-25 06:21:08'),
(11, 3, 'Childrens', 'S7QSR3tBZDy7e23CN8GkoVyT0B7DHDVukgoS4FGg.png', 1, NULL, '2024-08-25 06:21:38', '2024-08-25 06:21:38'),
(12, 3, 'Others', 'z204s1HlytWYi9WfeAAosjjOpObtOCAvggnfUm7R.png', 1, NULL, '2024-08-25 06:22:18', '2024-08-25 06:22:18'),
(13, 4, 'Mens', '9JRMA2HQREBjPRdYasrLge6fvmtbCEpF2PGbY4Kp.png', 1, NULL, '2024-08-25 06:23:11', '2024-08-25 06:23:11'),
(14, 4, 'Womens', 'AtDsJNyZWj61ATdYR2tX0Ji0FoBw0ctsX9Z1RBM2.png', 1, NULL, '2024-08-25 06:23:34', '2024-08-25 06:23:34'),
(15, 4, 'Childrens', 'P8HgWWeMPvVLQHW8hNIfl6tcDIFSZTVwvvOtV9fc.png', 1, NULL, '2024-08-25 06:23:46', '2024-08-25 06:23:46'),
(16, 4, 'Others', 'uR0EvpYbOkuo7uGscXYhz5KvXtjq0iFQCRnk5M4O.png', 1, NULL, '2024-08-25 06:24:03', '2024-08-25 06:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `timeslots`
--

CREATE TABLE `timeslots` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` int(11) NOT NULL,
  `week_id` int(11) NOT NULL,
  `slots` text DEFAULT NULL,
  `extra_field` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timeslots`
--

INSERT INTO `timeslots` (`id`, `uid`, `week_id`, `slots`, `extra_field`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 0, '[{\"start_time\":\"08:00\",\"end_time\":\"09:00\"},{\"start_time\":\"09:00\",\"end_time\":\"10:00\"},{\"start_time\":\"10:00\",\"end_time\":\"11:00\"},{\"start_time\":\"11:00\",\"end_time\":\"12:00\"},{\"start_time\":\"12:00\",\"end_time\":\"13:00\"},{\"start_time\":\"13:00\",\"end_time\":\"14:00\"},{\"start_time\":\"14:00\",\"end_time\":\"15:00\"},{\"start_time\":\"15:00\",\"end_time\":\"16:00\"},{\"start_time\":\"16:00\",\"end_time\":\"17:00\"},{\"start_time\":\"17:00\",\"end_time\":\"18:00\"}]', NULL, 1, '2024-10-06 00:55:31', NULL),
(2, 2, 1, '[{\"start_time\":\"08:00\",\"end_time\":\"09:00\"},{\"start_time\":\"09:00\",\"end_time\":\"10:00\"},{\"start_time\":\"10:00\",\"end_time\":\"11:00\"},{\"start_time\":\"11:00\",\"end_time\":\"12:00\"},{\"start_time\":\"12:00\",\"end_time\":\"13:00\"},{\"start_time\":\"13:00\",\"end_time\":\"14:00\"},{\"start_time\":\"14:00\",\"end_time\":\"15:00\"},{\"start_time\":\"15:00\",\"end_time\":\"16:00\"},{\"start_time\":\"16:00\",\"end_time\":\"17:00\"},{\"start_time\":\"17:00\",\"end_time\":\"18:00\"}]', NULL, 1, '2024-10-07 21:39:42', NULL),
(3, 2, 2, '[{\"start_time\":\"08:00\",\"end_time\":\"09:00\"},{\"start_time\":\"09:00\",\"end_time\":\"10:00\"},{\"start_time\":\"10:00\",\"end_time\":\"11:00\"},{\"start_time\":\"11:00\",\"end_time\":\"12:00\"},{\"start_time\":\"12:00\",\"end_time\":\"13:00\"},{\"start_time\":\"13:00\",\"end_time\":\"14:00\"},{\"start_time\":\"14:00\",\"end_time\":\"15:00\"},{\"start_time\":\"15:00\",\"end_time\":\"16:00\"},{\"start_time\":\"16:00\",\"end_time\":\"17:00\"},{\"start_time\":\"17:00\",\"end_time\":\"18:00\"}]', NULL, 1, '2024-10-07 21:37:37', NULL),
(4, 2, 3, '[{\"start_time\":\"08:00\",\"end_time\":\"09:00\"},{\"start_time\":\"09:00\",\"end_time\":\"10:00\"},{\"start_time\":\"10:00\",\"end_time\":\"11:00\"},{\"start_time\":\"11:00\",\"end_time\":\"12:00\"},{\"start_time\":\"12:00\",\"end_time\":\"13:00\"},{\"start_time\":\"13:00\",\"end_time\":\"14:00\"},{\"start_time\":\"14:00\",\"end_time\":\"15:00\"},{\"start_time\":\"15:00\",\"end_time\":\"16:00\"},{\"start_time\":\"16:00\",\"end_time\":\"17:00\"},{\"start_time\":\"17:00\",\"end_time\":\"18:00\"}]', NULL, 1, '2024-10-07 21:38:22', NULL),
(5, 2, 4, '[{\"start_time\":\"08:00\",\"end_time\":\"09:00\"},{\"start_time\":\"09:00\",\"end_time\":\"10:00\"},{\"start_time\":\"10:00\",\"end_time\":\"11:00\"},{\"start_time\":\"11:00\",\"end_time\":\"12:00\"},{\"start_time\":\"12:00\",\"end_time\":\"13:00\"},{\"start_time\":\"13:00\",\"end_time\":\"14:00\"},{\"start_time\":\"14:00\",\"end_time\":\"15:00\"},{\"start_time\":\"15:00\",\"end_time\":\"16:00\"},{\"start_time\":\"16:00\",\"end_time\":\"17:00\"},{\"start_time\":\"17:00\",\"end_time\":\"18:00\"}]', NULL, 1, '2024-10-07 21:38:39', NULL),
(6, 2, 5, '[{\"start_time\":\"08:00\",\"end_time\":\"09:00\"},{\"start_time\":\"09:00\",\"end_time\":\"10:00\"},{\"start_time\":\"10:00\",\"end_time\":\"11:00\"},{\"start_time\":\"11:00\",\"end_time\":\"12:00\"},{\"start_time\":\"12:00\",\"end_time\":\"13:00\"},{\"start_time\":\"13:00\",\"end_time\":\"14:00\"},{\"start_time\":\"14:00\",\"end_time\":\"15:00\"},{\"start_time\":\"15:00\",\"end_time\":\"16:00\"},{\"start_time\":\"16:00\",\"end_time\":\"17:00\"},{\"start_time\":\"17:00\",\"end_time\":\"18:00\"}]', NULL, 1, '2024-10-07 21:38:56', NULL),
(7, 2, 6, '[{\"start_time\":\"08:00\",\"end_time\":\"09:00\"},{\"start_time\":\"09:00\",\"end_time\":\"10:00\"},{\"start_time\":\"10:00\",\"end_time\":\"11:00\"},{\"start_time\":\"11:00\",\"end_time\":\"12:00\"},{\"start_time\":\"12:00\",\"end_time\":\"13:00\"},{\"start_time\":\"13:00\",\"end_time\":\"14:00\"},{\"start_time\":\"14:00\",\"end_time\":\"15:00\"},{\"start_time\":\"15:00\",\"end_time\":\"16:00\"},{\"start_time\":\"16:00\",\"end_time\":\"17:00\"},{\"start_time\":\"17:00\",\"end_time\":\"18:00\"}]', NULL, 1, '2024-10-07 21:39:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payable_type` varchar(255) NOT NULL,
  `payable_id` bigint(20) UNSIGNED NOT NULL,
  `wallet_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('deposit','withdraw') NOT NULL,
  `amount` decimal(64,0) NOT NULL,
  `confirmed` tinyint(1) NOT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `uuid` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transfers`
--

CREATE TABLE `transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from_type` varchar(255) NOT NULL,
  `from_id` bigint(20) UNSIGNED NOT NULL,
  `to_type` varchar(255) NOT NULL,
  `to_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('exchange','transfer','paid','refund','gift') NOT NULL DEFAULT 'transfer',
  `status_last` enum('exchange','transfer','paid','refund','gift') DEFAULT NULL,
  `deposit_id` bigint(20) UNSIGNED NOT NULL,
  `withdraw_id` bigint(20) UNSIGNED NOT NULL,
  `discount` decimal(64,0) NOT NULL DEFAULT 0,
  `fee` decimal(64,0) NOT NULL DEFAULT 0,
  `uuid` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `country_code` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `lng` varchar(255) DEFAULT NULL,
  `gender` tinyint(4) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `fcm_token` text DEFAULT NULL,
  `stripe_key` text DEFAULT NULL,
  `extra_field` text DEFAULT NULL,
  `others` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `country_code`, `mobile`, `cover`, `lat`, `lng`, `gender`, `type`, `fcm_token`, `stripe_key`, `extra_field`, `others`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Krishna', 'Pandey', 'krishnapandeyme@gmail.com', '$2y$12$ql6.n/i3aIIAJOlSVh01hOxQW24QkiwywU304WNDoP2IHB2ncY8ui', '+91', '9582891843', 'NA', '0', '0', 1, 'admin', NULL, NULL, NULL, NULL, 1, '2024-08-25 02:23:15', '2024-08-25 02:23:15'),
(2, 'Networsys', 'Technologies', 'krishnapandeyme2@gmail.com', '$2y$12$dXNnUo89icS8VMb2YoUqc.3nQBvsRHyEDCamCleqfOVOJ6SqpvZua', '+India', '9582891843', 'PckltpIPyYPAPY6kZcCZAU8bse6yg3LI3Q2DfiGs.jpg', NULL, NULL, 1, 'freelancer', NULL, NULL, NULL, NULL, 1, '2024-08-25 06:31:41', '2024-08-29 06:51:37'),
(3, 'Priyanshu', 'Tripathi', 'priyanshu.tripathi@networsys.com', '$2y$12$NlFKCqU1vZ56Wel/IwP7KuexkgtUdEbR1rDrnHBMYoBIVARJP0mRC', '+91`', '7827027504', 'qeRYOThRs4OqAX3NXygG1R3miC80R8YBnfqJLNDI.jpg', NULL, NULL, 1, 'freelancer', NULL, NULL, NULL, NULL, 1, '2024-09-10 09:04:51', '2024-09-10 09:04:51'),
(4, 'sunil', 'Tiwari', 'sunil.tiwari@networsys.com', '$2y$12$5uUroEjRkEvrHd9XHKZjwukcrHKJduoMUhrUFfIYDHh4Vvr2UCVCW', '+91', '8306460313', 'NA', NULL, NULL, 1, 'user', 'fKv6yDGvQIaeucA7Hiyqqt:APA91bGQNBw1MJC6K70ndK7QnVGtIt_G_AOwKDfqnB3C_KoAFNNHo40i5CWE7yDj53QTM6DZ1BUNIdYAC63CZLmgUaAmhRwQRj2FFCRufTD2QrMfj0T8fxkNuFcT-uJfAO86WyJ87QQK', NULL, NULL, NULL, 0, '2024-09-16 04:49:16', '2025-03-18 10:04:42'),
(5, 'pk', 'tripathi', 'olivia.stark@networsys.com', 'TmSbz7VR9VOVnuzkswAMSw==', '+91', '7705978888', 'NA', NULL, NULL, 1, 'user', 'd0P6vguNSJ2KEmGsrfaFx_:APA91bF7eIixqSz8vSM4jqn7D-QRhv22Q0mbH84278P2bdDdCHaHnswL4GQrAqJLkdwff55o-ZwQ37JE6AZGbCzP25bxhrnrjocVNjgA9vxazPNRG1ebw9iXiYJwJaII1_z2eeKd7GF5', NULL, NULL, NULL, 1, '2024-09-16 06:48:34', '2025-04-16 07:38:23'),
(6, 'Test1', 'owxvmr', 'krishnapandeyme3@gmail.com', '$2y$12$IE260K.LWZx8qapmfsn7lOXZ5MZkEmYMAs/Xr7.HNuG9gIhu3CD5q', '+91', '9161019976', 'NA', NULL, NULL, 1, 'user', 'dYW9a9tvTpaHf_LncBqXm6:APA91bF4fHL8n9MOJjQSVCtjEL3wDi32nMeh64khEU0Kaz_71-OgBK0T2saArIz4pl52lXi1gp3PNuYQWCDwUf21wCR-l0S_XnEZv90S6hh8xp1Cf5JtweM', NULL, NULL, NULL, 1, '2024-10-05 19:00:54', '2025-02-20 13:36:08'),
(7, 'Sunil', 'Tiwari', 'sunil.tiwari@logicssphere.com', '$2y$12$4yTMbQnr0VrAWQwa1BgR4e4beH4zGDitVWqfZlpGeIgTh7sWMe90O', '+1', '7016679473', 'NA', NULL, NULL, 1, 'user', 'dYW9a9tvTpaHf_LncBqXm6:APA91bF4fHL8n9MOJjQSVCtjEL3wDi32nMeh64khEU0Kaz_71-OgBK0T2saArIz4pl52lXi1gp3PNuYQWCDwUf21wCR-l0S_XnEZv90S6hh8xp1Cf5JtweM', NULL, NULL, NULL, 0, '2025-01-18 02:16:36', '2025-03-18 10:04:22'),
(8, 'Dongjin', 'Lee', 'vgyjmnbv@gmail.com', '$2y$12$StNGXURku1CYXMngPfZEuesNfOFlejYa7ePHZu16XnzmFD8hZ9SI.', '+1', '9175760890', 'NA', NULL, NULL, 1, 'user', 'NA', NULL, NULL, NULL, 1, '2025-01-30 14:50:18', '2025-01-30 14:50:18'),
(9, 'EverGreen', 'Cleaners', 'sangji.lee33@gmail.com', '$2y$12$jYnNAB79DqOMTTXfkZtPRO5RvmcqsQ8sBUX2L6x2StMGhZfP2xpuu', '+1', '7183927700', 'eQNcbB8VUJ8gs0Kovu59QieUqF4Kfb3zdqYWYm6n.png', NULL, NULL, 1, 'freelancer', NULL, NULL, NULL, NULL, 1, '2025-02-04 01:15:23', '2025-02-04 01:15:23'),
(10, 'Gia', 'Yun', 'appcleaners1@gmail.com', '$2y$12$36JZmV98j7Zr88lx9SUW0e1eCcrnfml8z1ATUDWbaMEdHOEFSxfVu', '1', '9299282679', 'NA', '0', '0', NULL, 'admin', NULL, NULL, NULL, NULL, 1, '2025-02-23 13:00:04', '2025-02-23 13:00:04'),
(11, 'Networsys', 'Technologies', 'support@networsys.com', '$2y$12$.psGLHDz.IW3TH/fJFZW2ey4zSjheSIdILGjVeTfjwG2sr58pbX2O', '091', '7705978888', 'NA', '0', '0', NULL, 'admin', NULL, NULL, NULL, NULL, 1, '2025-03-18 10:05:46', '2025-03-18 10:05:46'),
(12, 'jitesh', 'sharma', 'jitesh66@gmail.com', '$2y$12$wQj4uhl.yv/9RZt7xON8MuETA.4.jKQ5pYoc30G5cL.7IoT2NWgg6', '91', '9658965236', 'NA', NULL, NULL, 1, 'user', NULL, NULL, NULL, NULL, 1, '2025-05-01 06:49:41', '2025-05-01 06:49:41'),
(13, 'ramit', 'sharma', 'ramit@gmail.com', '$2y$12$uSsJYcB63FR9yA.haVdy7OLlr1pi1RqtPccKE79OFO/0r5t2A/3RK', '91', '9856985478', 'NA', NULL, NULL, 1, 'user', NULL, NULL, NULL, NULL, 1, '2025-05-01 06:53:24', '2025-05-01 06:53:24'),
(14, 'ramit', 'sharma', 'kumar@gmail.com', '$2y$12$/io/XUnMPKe5USE7yp29xOEn6C7EsyQmdxUokUxBWoHs2zEwAPLpG', '91', '98569854799', 'NA', NULL, NULL, 1, 'user', NULL, NULL, NULL, NULL, 1, '2025-05-01 07:01:25', '2025-05-01 07:01:25'),
(15, 'ramit', 'sharma', 'suman@gmail.com', '$2y$12$08Y/1GlsVeN3WIh8WnUv4.mv7OMFU0sZX5IDLUTcF.b5qJsiPw5VO', '91', '9856985474', 'NA', NULL, NULL, 1, 'user', NULL, NULL, NULL, NULL, 1, '2025-05-01 07:08:52', '2025-05-01 07:08:52'),
(16, 'ramit', 'sharma', 'shivam@gmail.com', '$2y$12$7/5uiW32nW5GcP4ZJWjj7.eEt9fnwE9Fg/gDchkxgIUzeaIU.Kv5C', '91', '9856985444', 'NA', NULL, NULL, 1, 'user', NULL, NULL, NULL, NULL, 1, '2025-05-01 08:15:00', '2025-05-01 08:15:00');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `holder_type` varchar(255) NOT NULL,
  `holder_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `balance` decimal(64,0) NOT NULL DEFAULT 0,
  `decimal_places` smallint(5) UNSIGNED NOT NULL DEFAULT 2,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chat_rooms`
--
ALTER TABLE `chat_rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commission`
--
ALTER TABLE `commission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `conversions`
--
ALTER TABLE `conversions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `favourites`
--
ALTER TABLE `favourites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otp`
--
ALTER TABLE `otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `redeem`
--
ALTER TABLE `redeem`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referral`
--
ALTER TABLE `referral`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referralcodes`
--
ALTER TABLE `referralcodes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register_request`
--
ALTER TABLE `register_request`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `register_request_email_unique` (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timeslots`
--
ALTER TABLE `timeslots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_uuid_unique` (`uuid`),
  ADD KEY `transactions_payable_type_payable_id_index` (`payable_type`,`payable_id`),
  ADD KEY `payable_type_payable_id_ind` (`payable_type`,`payable_id`),
  ADD KEY `payable_type_ind` (`payable_type`,`payable_id`,`type`),
  ADD KEY `payable_confirmed_ind` (`payable_type`,`payable_id`,`confirmed`),
  ADD KEY `payable_type_confirmed_ind` (`payable_type`,`payable_id`,`type`,`confirmed`),
  ADD KEY `transactions_type_index` (`type`),
  ADD KEY `transactions_wallet_id_foreign` (`wallet_id`);

--
-- Indexes for table `transfers`
--
ALTER TABLE `transfers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transfers_uuid_unique` (`uuid`),
  ADD KEY `transfers_from_type_from_id_index` (`from_type`,`from_id`),
  ADD KEY `transfers_to_type_to_id_index` (`to_type`,`to_id`),
  ADD KEY `transfers_deposit_id_foreign` (`deposit_id`),
  ADD KEY `transfers_withdraw_id_foreign` (`withdraw_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wallets_holder_type_holder_id_slug_unique` (`holder_type`,`holder_id`,`slug`),
  ADD UNIQUE KEY `wallets_uuid_unique` (`uuid`),
  ADD KEY `wallets_holder_type_holder_id_index` (`holder_type`,`holder_id`),
  ADD KEY `wallets_slug_index` (`slug`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chat_rooms`
--
ALTER TABLE `chat_rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `commission`
--
ALTER TABLE `commission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversions`
--
ALTER TABLE `conversions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favourites`
--
ALTER TABLE `favourites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `otp`
--
ALTER TABLE `otp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `redeem`
--
ALTER TABLE `redeem`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `referral`
--
ALTER TABLE `referral`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `referralcodes`
--
ALTER TABLE `referralcodes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `register_request`
--
ALTER TABLE `register_request`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `timeslots`
--
ALTER TABLE `timeslots`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfers`
--
ALTER TABLE `transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transfers`
--
ALTER TABLE `transfers`
  ADD CONSTRAINT `transfers_deposit_id_foreign` FOREIGN KEY (`deposit_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transfers_withdraw_id_foreign` FOREIGN KEY (`withdraw_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
