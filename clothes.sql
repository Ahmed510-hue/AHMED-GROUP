-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 08, 2025 at 12:52 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clothes`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `custom_orders`
--

CREATE TABLE `custom_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('Male','Female') COLLATE utf8mb4_unicode_ci NOT NULL,
  `garment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `measurement_details` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `fabric` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `status` enum('pending','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_01_01_000000_create_custom_orders_table', 1),
(6, '2024_01_02_000000_create_products_table', 2),
(7, '2024_01_03_000000_add_variants_to_products_table', 3),
(8, '2024_01_04_000000_create_cart_table', 4),
(9, '2025_11_07_191312_create_feedback_table', 5),
(10, '2025_11_08_000000_create_admin_user', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `gender` enum('Men','Women') COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('Trousers','Buttoned Shirts','T-Shirts','Gentle Pants','Casual Pants','Casual Shoes','Gentle Shoes','Dresses','Office Clothes','Blouses','Skirts','Women Shoes','Accessories') COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sizes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sizes`)),
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`colors`)),
  `additional_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`additional_images`)),
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `gender`, `category`, `stock`, `image`, `sizes`, `colors`, `additional_images`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 'Classic Men\'s Trousers', 'Elegant formal trousers perfect for office wear', '45.99', 'Men', 'Trousers', 25, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:32', '2025-11-06 20:41:32'),
(2, 'Cotton Buttoned Shirt', 'Premium cotton shirt with button-down collar', '35.99', 'Men', 'Buttoned Shirts', 30, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:32', '2025-11-06 20:41:32'),
(3, 'Casual T-Shirt', 'Comfortable cotton t-shirt for everyday wear', '19.99', 'Men', 'T-Shirts', 50, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:32', '2025-11-06 20:41:32'),
(4, 'Gentle Dress Pants', 'Sophisticated dress pants for formal occasions', '55.99', 'Men', 'Gentle Pants', 15, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:32', '2025-11-06 20:41:32'),
(5, 'Casual Chinos', 'Versatile casual pants for everyday style', '39.99', 'Men', 'Casual Pants', 20, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:32', '2025-11-06 20:41:32'),
(6, 'Men\'s Casual Sneakers', 'Comfortable sneakers for daily wear', '65.99', 'Men', 'Casual Shoes', 18, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:32', '2025-11-06 20:41:32'),
(7, 'Leather Dress Shoes', 'Premium leather shoes for formal events', '89.99', 'Men', 'Gentle Shoes', 12, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:33', '2025-11-06 20:41:33'),
(8, 'Elegant Evening Dress', 'Beautiful dress perfect for special occasions', '79.99', 'Women', 'Dresses', 15, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:33', '2025-11-06 20:41:33'),
(9, 'Professional Office Suit', 'Tailored suit for the modern professional woman', '129.99', 'Women', 'Office Clothes', 10, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:33', '2025-11-06 20:41:33'),
(10, 'Silk Blouse', 'Luxurious silk blouse for elegant style', '49.99', 'Women', 'Blouses', 22, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:33', '2025-11-06 20:41:33'),
(11, 'A-Line Skirt', 'Classic A-line skirt for versatile styling', '39.99', 'Women', 'Skirts', 18, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:33', '2025-11-06 20:41:33'),
(12, 'Women\'s Heels', 'Elegant heels for formal occasions', '69.99', 'Women', 'Women Shoes', 14, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:33', '2025-11-06 20:41:33'),
(13, 'Designer Handbag', 'Stylish handbag to complete your look', '89.99', 'Women', 'Accessories', 8, NULL, NULL, NULL, NULL, 1, '2025-11-06 20:41:33', '2025-11-06 20:41:33'),
(14, 'Trouser', 'in all sizes', '50000.00', 'Men', 'Trousers', 50, 'products/hn7unHWUaFfq42zvnqci8Ow8XtxRv11R0D0OwFsL.jpg', NULL, NULL, NULL, 1, '2025-11-07 11:48:52', '2025-11-07 11:48:52'),
(15, 'Images (1)', 'Product from bulk upload - please update description', '56000.00', 'Women', 'Women Shoes', 17, 'products/69ZMA4WTNwBjutSFG5vP0y4Ac0giVidDYWEH0xiP.jpg', NULL, NULL, NULL, 1, '2025-11-07 12:26:17', '2025-11-07 12:28:28'),
(16, 'Images (2)', 'Product from bulk upload - please update description', '56000.00', 'Women', 'Dresses', 17, 'products/GFpncL47BtDzCD43xdGNwHvIgyhjpvRFzZEwUA5d.jpg', NULL, NULL, NULL, 1, '2025-11-07 12:26:17', '2025-11-07 12:29:48'),
(17, 'Images (3)', 'Product from bulk upload - please update description', '56000.00', 'Women', 'Skirts', 17, 'products/aSf5WQZi6q4UtSwcIhxVhYEOASFVljegH5S2g3oS.jpg', NULL, NULL, NULL, 1, '2025-11-07 12:26:17', '2025-11-07 12:26:17'),
(18, 'Images (4)', 'Product from bulk upload - please update description', '56000.00', 'Women', 'Skirts', 17, 'products/2f8lVSipAgd9O3MhVLUXiF15YKdALBCy0flyLxqS.jpg', NULL, NULL, NULL, 1, '2025-11-07 12:26:17', '2025-11-07 12:26:17'),
(19, 'Images', 'Product from bulk upload - please update description', '56000.00', 'Women', 'Skirts', 17, 'products/pdfZa8o297pYBfsJsa0bNq85sTfd4DH6jBsfttnG.jpg', NULL, NULL, NULL, 1, '2025-11-07 12:26:18', '2025-11-07 12:26:18'),
(20, 'Download (1)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/gob1Pecc8J0Y0f7nkhQDZAW0FhHiq1taR8AWiV0g.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:39', '2025-11-07 13:38:39'),
(21, 'Download (2)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/DbPnR8bHeob7LFZNYRRMsD8K9DIWbxhKdn6HcNhA.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:39', '2025-11-07 13:38:39'),
(22, 'Download', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/ZHetmYnw5hUo93rUseS0HyzsmjIcGjwuEQwVXZs3.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:39', '2025-11-07 13:38:39'),
(23, 'Shopping   Copy', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/577r8wNUzo14omMThYWUp20V3jG19cjFhEahMMPo.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:40', '2025-11-07 13:38:40'),
(24, 'Shopping (1)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/qPE7ubRvLT6AAL7KEbnnyVInqqaCMuZU2F5YiJhc.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:40', '2025-11-07 13:38:40'),
(25, 'Shopping (2)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/iscX0T9q51HydgNa6vTCzHWWIsTdRtxF4mLFuVTs.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:40', '2025-11-07 13:38:40'),
(26, 'Shopping (3)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/BTT5K3nFpowTnZN3du576VYVvGdr4FBVaclIrqS2.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:40', '2025-11-07 13:38:40'),
(27, 'Shopping (4)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/zvylQyR47RkOmeNQm3opEZCCV7UTJG5jH13OC3Nz.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:40', '2025-11-07 13:38:40'),
(28, 'Shopping (5)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/0mSMzzEWIrRyiXAi1bBpx73im4ZItjvPhEYk3Wnv.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:40', '2025-11-07 13:38:40'),
(29, 'Shopping (6)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/NUdEKHBl4651PG5XwGe84IrIHe6YlNi312PARjBr.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:40', '2025-11-07 13:38:40'),
(30, 'Shopping (7)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/h7VozzTxYaiL3XGoIAoeqcLnHaRwsJaAXumnEOKu.jpg', NULL, NULL, NULL, 1, '2025-11-07 13:38:41', '2025-11-07 13:38:41'),
(31, 'Shopping (8)', 'Product from bulk upload - please update description', '12000.00', 'Men', 'Buttoned Shirts', 12000, 'products/1ZO7syQydGOyTtXRcGOy79kYDf3mwpHNSqur2dHK.png', NULL, NULL, NULL, 1, '2025-11-07 13:38:41', '2025-11-07 13:38:41'),
(32, 'Download', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/D119N8KTNjxzN3IIWucpu2SRRPXCk7QHa0UXVzaQ.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:54', '2025-11-07 14:06:54'),
(33, 'Images (1)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/rx75TljpTqt3LeYOcih70pJdg8OyiF3nllBOMEC8.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:55', '2025-11-07 14:06:55'),
(34, 'Images', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/YT2PummZEMugPhYQ159iVJW362nPmOVJYxvaFtb6.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:55', '2025-11-07 14:06:55'),
(35, 'Shopping (1)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/WM1Z0jb7xDwQ1DFnWVxI3Cl5VTN8Zu2y6uYTqmRE.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:55', '2025-11-07 14:06:55'),
(36, 'Shopping (2)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/qjjg0n3H6k1GD9695OJpMT0CDk0ff7U4o5FvmsQr.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:55', '2025-11-07 14:06:55'),
(37, 'Shopping (3)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/eQQz28s3U9YlWpujWcbf59R6imtXh3a1T8IzJ3cr.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:55', '2025-11-07 14:06:55'),
(38, 'Shopping (4)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/7GTs67WCGp2fDG9hJ8QibhunWQHhb0WLlACiXnLY.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:56', '2025-11-07 14:06:56'),
(39, 'Shopping (5)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/o32tJElTBLBJJZfDRjAR5E9GZsTckiimlQD4YX8J.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:56', '2025-11-07 14:06:56'),
(40, 'Shopping (6)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/2D6AjorRezlYapgmezLvAVHzMtdti4M6WrHSVVsM.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:56', '2025-11-07 14:06:56'),
(41, 'Shopping (20)', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/VPNoOrWgt2vwiOVc2evXlmaRxbub6NLbDaUsjvm9.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:56', '2025-11-07 14:06:56'),
(42, 'Shopping', 'Product from bulk upload - please update description', '2000.00', 'Men', 'T-Shirts', 5000, 'products/UvP1hjMabvGJfIfYc3gRFlbHwAYOdzdv97L90hD2.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:06:56', '2025-11-07 14:06:56'),
(43, 'Images (2)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/PFGgOgrKix23RK5loUBwK0ifkXqkJzTXM4IkL5To.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:10:58', '2025-11-07 14:10:58'),
(44, 'Images (3)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/O3feK9rpjU2qo6P7OkIMZEVxpYjGYcD4UctRuJiw.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:10:59', '2025-11-07 14:10:59'),
(45, 'Images (4)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/YQ1ElECToxijaxDziaRbfNbnPiqhdk8qzi2GNKnX.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:10:59', '2025-11-07 14:10:59'),
(46, 'Images (5)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/1a3cQbHw2OEhAV2nh74I8dIuZfs0q2R1dH8emCyE.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:10:59', '2025-11-07 14:10:59'),
(47, 'Images (6)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/1INvfvYXe4Wj4HXqC49xG0mIoaKoHC9jJ24h5Yyf.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:10:59', '2025-11-07 14:10:59'),
(48, 'Images (7)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/lK8ZKn2aUn0lshtIRjy4bQIyZ4eb5cSMNjnwRlnU.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:10:59', '2025-11-07 14:10:59'),
(49, 'Images (8)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/gjIld5BYcgS3gVhGREptH2B8lfyya5dUj0ah2CB8.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:10:59', '2025-11-07 14:10:59'),
(50, 'Images (9)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/1KJzwNOujMjxhXuJ563zH84NLVRZSSDxNNI3rnh5.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:11:00', '2025-11-07 14:11:00'),
(51, 'Images (10)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/CrBv05XRgRM3YSgEDFqUhNWw5xNH0F9KeW94FHwx.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:11:00', '2025-11-07 14:11:00'),
(52, 'Images (11)', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/pWxww2yaCOuJm48O0LtpU40Xy2fAH61BUHKqQf2n.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:11:00', '2025-11-07 14:11:00'),
(53, 'Images', 'Product from bulk upload - please update description', '3000.00', 'Men', 'Gentle Pants', 10, 'products/zbv8th49XAQPiSn2YAGPUUIBAna01KNaSpJan0OZ.jpg', NULL, NULL, NULL, 1, '2025-11-07 14:11:00', '2025-11-07 14:11:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@bizuena.test', NULL, '$2y$10$dlXqkhXMfeupThP6gDXcx.MlovlzFTmUTgqkpK3kS3xBQIlAh/u3S', 'JJwOse6E62B5NFbK9qkfrseilyOAGa8vgeXqfgL95Dq32FCqP0cdxHIX7G6K', '2025-11-06 19:12:56', '2025-11-06 19:12:56'),
(2, 'Super Admin', 'superadmin@gmail.com', '2025-11-07 20:46:39', '$2y$10$LMzWNQkLGqi2UR1oHmwjHOI2MBWcvYusY.xKlhKtoY2mTjF7/S.g.', 'PabSRKf1IDEWDrs8H8M5zqMehWZSbcxTqTkklEdTDXpgUX5cpskVEzw1odp1', '2025-11-07 20:46:39', '2025-11-07 20:46:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `custom_orders`
--
ALTER TABLE `custom_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `custom_orders`
--
ALTER TABLE `custom_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
