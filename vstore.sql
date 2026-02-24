-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost
-- Thời gian đã tạo: Th5 06, 2025 lúc 04:20 AM
-- Phiên bản máy phục vụ: 10.4.28-MariaDB
-- Phiên bản PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `vstore`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_slug` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `thumb` varchar(255) DEFAULT NULL,
  `sort_by` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `banners`
--

INSERT INTO `banners` (`id`, `name`, `name_slug`, `url`, `thumb`, `sort_by`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple', NULL, 'banner/apple.jpg', 1, 1, '2025-03-28 00:54:30', '2025-03-28 13:39:39'),
(2, 'Samsung', 'samsung', NULL, 'banner/samsung.jpg', 3, 1, '2025-03-28 00:59:41', '2025-03-31 10:25:59'),
(3, 'Oppo', 'oppo', NULL, 'banner/oppo.png', 1, 1, '2025-03-28 01:01:19', '2025-03-28 01:01:19'),
(4, 'Xiaomi', 'xiaomi', NULL, 'banner/xiaomi.jpg', 1, 1, '2025-03-28 01:01:36', '2025-03-28 01:01:36'),
(5, 'big-sale', 'big-sale', NULL, 'banner/big-sale.jpg', 1, 0, '2025-04-10 11:20:31', '2025-04-10 11:33:59'),
(6, 'laptop-sale', 'laptop-sale', NULL, 'banner/laptop-sale.jpg', 1, 0, '2025-04-10 11:20:52', '2025-04-10 11:34:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple', 'brands/apple.png', '2025-03-25 11:41:14', '2025-03-28 13:43:22'),
(2, 'Samsung', 'samsung', 'brands/samsung.png', '2025-03-25 11:41:19', '2025-03-29 00:56:20'),
(3, 'Acer', 'acer', 'brands/acer.png', '2025-03-25 11:41:31', '2025-03-28 13:43:43'),
(4, 'Asus', 'asus', 'brands/asus.jpg', '2025-03-25 11:41:36', '2025-03-28 13:43:51'),
(5, 'MSI', 'msi', 'brands/msi.jpg', '2025-03-25 11:41:41', '2025-03-28 13:44:04'),
(6, 'Xiaomi', 'xiaomi', 'brands/xiaomi.jpg', '2025-03-25 11:41:46', '2025-03-28 13:44:15'),
(7, 'Oppo', 'oppo', 'brands/oppo.png', '2025-03-25 11:41:53', '2025-03-28 13:44:24'),
(20, 'Vivo', 'vivo', 'brands/vivo.png', '2025-03-29 17:18:12', '2025-04-08 01:52:34'),
(21, 'Realme', 'realme', 'brands/realme.png', '2025-03-29 17:18:12', '2025-04-08 01:52:43'),
(22, 'Dell', 'dell', 'brands/dell.png', '2025-03-29 17:18:12', '2025-04-08 01:52:56'),
(23, 'HP', 'hp', 'brands/hp.png', '2025-03-29 17:18:12', '2025-04-08 01:53:09'),
(24, 'Lenovo', 'lenovo', 'brands/lenovo.png', '2025-03-29 17:18:12', '2025-04-08 01:53:18'),
(25, 'Garmin', 'garmin', NULL, '2025-03-29 17:18:12', '2025-03-29 17:18:12'),
(26, 'Amazfit', 'amazfit', NULL, '2025-03-29 17:18:12', '2025-03-29 17:18:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(15, 5, 59, 1, '2025-04-21 10:13:56', '2025-04-21 10:13:56'),
(16, 5, 77, 1, '2025-04-21 10:14:06', '2025-04-21 10:14:06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `slug`, `image`, `parent_id`, `created_at`, `updated_at`) VALUES
(1, 'Điện Thoại', 'fa-solid fa-mobile-screen', 'dien-thoai', 'category/dien-thoai.png', NULL, '2025-03-25 11:40:41', '2025-03-30 14:06:16'),
(2, 'Laptop', 'fa-solid fa-laptop', 'laptop', 'category/laptop.png', NULL, '2025-03-25 11:40:49', '2025-04-02 00:44:47'),
(3, 'Đồng hồ thông minh', 'fa-solid fa-square', 'dong-ho-thong-minh', 'category/dong-ho-thong-minh.png', NULL, '2025-03-25 11:40:56', '2025-04-01 02:16:44'),
(4, 'Máy tính bảng', 'fa-solid fa-tablet-screen-button', 'may-tinh-bang', 'category/may-tinh-bang.png', NULL, '2025-03-25 11:41:01', '2025-03-30 14:06:49'),
(5, 'Phụ kiện', 'fa-solid fa-headphones', 'phu-kien', 'category/phu-kien.png', NULL, '2025-03-25 11:41:07', '2025-03-30 14:06:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category_brand`
--

CREATE TABLE `category_brand` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categories_id` bigint(20) UNSIGNED NOT NULL,
  `brands_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `category_brand`
--

INSERT INTO `category_brand` (`id`, `categories_id`, `brands_id`, `created_at`, `updated_at`) VALUES
(2, 1, 1, '2025-03-26 01:24:00', '2025-03-26 01:24:00'),
(3, 2, 3, '2025-03-26 01:24:11', '2025-03-26 01:24:11'),
(4, 1, 2, '2025-03-26 02:05:36', '2025-03-26 02:05:36'),
(5, 1, 6, '2025-03-29 10:19:39', '2025-03-29 10:19:39'),
(6, 1, 7, '2025-03-29 10:19:46', '2025-03-29 10:19:46'),
(7, 1, 20, '2025-03-29 10:19:55', '2025-03-29 10:19:55'),
(8, 1, 21, '2025-03-29 10:20:09', '2025-03-29 10:20:09'),
(9, 2, 1, '2025-03-29 10:20:20', '2025-03-29 10:20:20'),
(10, 2, 22, '2025-03-29 10:20:41', '2025-03-29 10:20:41'),
(11, 2, 23, '2025-03-29 10:21:00', '2025-03-29 10:21:00'),
(12, 2, 4, '2025-03-29 10:21:13', '2025-03-29 10:21:13'),
(13, 2, 24, '2025-03-29 10:21:25', '2025-03-29 10:21:25'),
(14, 4, 1, '2025-03-29 10:22:01', '2025-03-29 10:22:01'),
(15, 4, 2, '2025-03-29 10:22:26', '2025-03-29 10:22:26'),
(16, 4, 6, '2025-03-29 10:22:39', '2025-03-29 10:22:39'),
(17, 3, 1, '2025-03-29 10:23:08', '2025-03-29 10:23:08'),
(18, 3, 2, '2025-03-29 10:23:37', '2025-03-29 10:23:37'),
(19, 3, 25, '2025-03-29 10:23:49', '2025-03-29 10:23:49'),
(20, 3, 26, '2025-03-29 10:24:00', '2025-03-29 10:24:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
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
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_10_12_100000_create_password_resets_table', 1),
(2, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(3, '2024_08_19_000000_create_failed_jobs_table', 1),
(4, '2024_10_12_000000_create_roles_table', 1),
(5, '2024_10_12_000001_create_users_table', 1),
(6, '2025_03_14_191419_create_coupons_table', 1),
(7, '2025_03_14_193504_create_order_statuses_table', 1),
(8, '2025_03_15_191335_create_categories_table', 1),
(9, '2025_03_15_191343_create_brands_table', 1),
(10, '2025_03_15_191348_create_products_table', 1),
(11, '2025_03_15_191352_create_orders_table', 1),
(12, '2025_03_15_191357_create_order_details_table', 1),
(15, '2025_03_15_191413_create_banners_table', 1),
(16, '2025_03_16_193552_create_product_images_table', 1),
(17, '2025_03_22_193635_create_product_attributes_table', 1),
(18, '2025_03_23_075504_create_category_brand_table', 1),
(21, '2025_03_15_191407_create_carts_table', 4),
(22, '2025_03_30_190558_add_icon_to_categories', 5),
(23, '2025_03_15_191402_create_reviews_table', 6),
(24, '2025_04_15_040528_create_sessions_table', 7),
(25, '2025_04_23_174331_update_category_brand_table_to_make_brands_id_nullable', 7);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `order_statuses_id` bigint(20) UNSIGNED NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `users_id`, `order_statuses_id`, `total_price`, `shipping_address`, `phone`, `notes`, `created_at`, `updated_at`) VALUES
(5, 1, 3, 34990000.00, '49/35 Khúc Thừa Dụ, Mỹ Bình, Long Xuyên, An Giang', '0123456789', NULL, '2025-04-04 11:57:24', '2025-04-08 01:37:42'),
(6, 5, 3, 36280000.00, '49/35 Khúc Thừa Dụ, Mỹ Bình, Long Xuyên, An Giang', '03942363264', NULL, '2025-04-11 11:25:30', '2025-04-11 11:34:00'),
(7, 6, 3, 11200000.00, 'Long Xuyên, An Giang', '0987654321', NULL, '2025-04-25 10:14:59', '2025-04-25 10:18:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `orders_id` bigint(20) UNSIGNED NOT NULL,
  `products_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `orders_id`, `products_id`, `quantity`, `price`, `total_price`, `created_at`, `updated_at`) VALUES
(4, 5, 57, 1, 34990000.00, 34990000.00, '2025-04-04 11:57:24', '2025-04-04 11:57:24'),
(5, 6, 81, 1, 19990000.00, 19990000.00, '2025-04-11 11:25:30', '2025-04-11 11:25:30'),
(6, 6, 87, 1, 16290000.00, 16290000.00, '2025-04-11 11:25:30', '2025-04-11 11:25:30'),
(7, 7, 1, 1, 11200000.00, 11200000.00, '2025-04-25 10:14:59', '2025-04-25 10:14:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_statuses`
--

CREATE TABLE `order_statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_statuses`
--

INSERT INTO `order_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Chờ xác nhận', NULL, NULL),
(2, 'Đang vận chuyển', NULL, NULL),
(3, 'Đã giao', NULL, NULL),
(4, 'Đã hủy', NULL, NULL),
(5, 'Hoàn tiền', NULL, NULL),
(7, 'Đang xử lý ', '2025-04-04 11:51:56', '2025-04-04 11:51:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `categories_id` bigint(20) UNSIGNED NOT NULL,
  `brands_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `categories_id`, `brands_id`, `description`, `price`, `stock`, `created_at`, `updated_at`) VALUES
(1, 'iPhone 13 128GB', 'iphone-13-128gb', 1, 1, 'Điện thoại Iphone 13', 11200000.00, 49, '2025-03-26 00:54:20', '2025-04-25 10:14:59'),
(57, 'iPhone 15 Pro Max', 'iphone-15-pro-max', 1, 1, 'Điện thoại Apple iPhone 15 Pro Max', 34990000.00, 47, '2025-03-29 17:16:44', '2025-04-04 11:57:24'),
(58, 'iPhone 14 Pro', 'iphone-14-pro', 1, 1, 'Điện thoại Apple iPhone 14 Pro', 28990000.00, 40, '2025-03-29 17:16:44', '2025-03-29 10:19:14'),
(59, 'Samsung Galaxy S24 Ultra 5G 12GB 256GB', 'samsung-galaxy-s24-ultra-5g-12gb-256gb', 1, 2, 'Điện thoại Samsung Galaxy S24 Ultra', 23990000.00, 30, '2025-03-29 17:16:44', '2025-04-07 12:16:02'),
(60, 'Samsung Galaxy Z Flip5', 'samsung-galaxy-z-flip5', 1, 2, 'Điện thoại Samsung Galaxy Z Flip5', 24990000.00, 25, '2025-03-29 17:16:44', '2025-03-29 10:19:31'),
(65, 'MacBook Pro 16 2023 M3 Pro 12 CPU/18 GPU/36GB/512GB', 'macbook-pro-16-2023-m3-pro-12-cpu18-gpu36gb512gb', 2, 1, 'Laptop Apple MacBook Pro 16 M3 Max', 79990000.00, 10, '2025-03-29 17:16:44', '2025-04-07 12:57:10'),
(66, 'MacBook Air 15 inch M2 2023 8CPU 10GPU 16GB/256GB', 'macbook-air-15-inch-m2-2023-8cpu-10gpu-16gb256gb', 2, 1, 'Laptop Apple MacBook Air 15 inch M2', 34990000.00, 20, '2025-03-29 17:16:44', '2025-04-07 12:59:04'),
(67, 'Laptop Dell XPS 13 9340 Ultra 7 155H/AI/16GB/1TB/13.4\" QHD+/Touch/Win11/Office HS21', 'laptop-dell-xps-13-9340-ultra-7-155hai16gb1tb134-qhdtouchwin11office-hs21', 2, 22, 'Với Dell XPS 13 9340, bạn sẽ được trải nghiệm đẳng cấp của một chiếc laptop flagship đích thực. Với thiết kế tinh tế, màn hình QHD+ sắc nét, chip Intel Core Ultra 7 155H mạnh mẽ và loạt tính năng hiện đại, sản phẩm chính là phương án lý tưởng cho những ai đang kiếm tìm một mẫu ultrabook thực sự toàn diện và cao cấp.', 55490000.00, 15, '2025-03-29 17:16:44', '2025-04-07 13:21:54'),
(68, 'Laptop Dell Inspiron 14 N5440 i5 1334U/16GB/512GB/14\"FHD+/Win11/Office HS21', 'laptop-dell-inspiron-14-n5440-i5-1334u16gb512gb14fhdwin11office-hs21', 2, 22, 'Sở hữu thiết kế cơ động và lịch thiệp, Dell Inspiron 14 N5440 là mẫu laptop doanh nhân toát lên vẻ đẳng cấp trong mọi khía cạnh. Phiên bản bạn đang theo dõi sở hữu cấu hình nổi bật với chip xử lý Intel Core i5 1334U, 16GB RAM và ổ cứng SSD 512GB. Màn hình sắc nét với bộ lọc ánh sáng xanh giúp người dùng làm việc nhiều giờ liên tục mà không lo hại mắt.', 20990000.00, 25, '2025-03-29 17:16:44', '2025-04-07 13:23:07'),
(69, 'Laptop HP Spectre X360 14-eu0050TU Ultra 7-155H/AI/32GB/1TB/14\'\' Touch 2.8K OLED/Intel Arc Graphics/Win11', 'laptop-hp-spectre-x360-14-eu0050tu-ultra-7-155hai32gb1tb14-touch-28k-oledintel-arc-graphicswin11', 2, 23, 'Laptop HP Spectre X360 14 eu0050TU Ultra 7 155H tự hào là một ultrabook cao cấp với thiết kế thời thượng và sang trọng. Máy mang lại trải nghiệm sử dụng linh hoạt và đẳng cấp với hiệu suất mạnh mẽ nhờ con chip Intel Core Ultra thế hệ mới, cùng với đó là sự hỗ trợ của AI chuyên nghiệp. Thiết bị đáp ứng hoàn hảo nhu cầu làm việc đa nhiệm và giải trí đa phương tiện của người dùng.', 34990000.00, 18, '2025-03-29 17:16:44', '2025-04-07 13:25:00'),
(70, 'Laptop Asus Gaming ROG Zephyrus G14 GA403UU-QS138W R9-8945HS /AI/16GB/1TB/14\" 3K OLED/Nvidia GeForce RTX4050 6GB/Win11', 'laptop-asus-gaming-rog-zephyrus-g14-ga403uu-qs138w-r9-8945hs-ai16gb1tb14-3k-olednvidia-geforce-rtx4050-6gbwin11', 2, 4, 'Với kiểu dáng siêu mỏng nhẹ và dải LED Slash Lighting cắt chéo mặt A đầy phong cách, Zephyrus G14 GA403UU-QS138W là biểu tượng của sự đột phá trong lĩnh vực laptop gaming. Sức mạnh của sản phẩm đến từ chip AMD Ryzen 9 8945HS, card đồ họa NVIDIA RTX 4050 cùng màn hình OLED 3K 120Hz đầy ấn tượng.', 37990000.00, 12, '2025-03-29 17:16:44', '2025-04-07 13:26:09'),
(71, 'Laptop Lenovo Gaming Legion Pro 5 16IRX9 i9 14900HX/AI/32GB/1TB/16\"WQXGA/RTX4060 8GB/Win 11', 'laptop-lenovo-gaming-legion-pro-5-16irx9-i9-14900hxai32gb1tb16wqxgartx4060-8gbwin-11', 2, 24, 'Laptop Lenovo Gaming Legion Pro 5 16IRX9 thuộc dòng laptop gaming cao cấp, nổi bật với thiết kế chắc chắn và mạnh mẽ. Sản phẩm được trang bị cấu hình vượt trội với vi xử lý Intel Core i9 14900HX và card đồ họa rời NVIDIA GeForce RTX 4060, mang lại khả năng xử lý mượt mà mọi tựa game yêu cầu cấu hình cao hiện nay.\r\n\r\nHiệu năng dẫn đầu với chip Intel Core i9 14900HX', 45990000.00, 22, '2025-03-29 17:16:44', '2025-04-07 13:27:21'),
(72, 'iPad Pro 12.9 2022 M2 WiFi 128GB', 'ipad-pro-129-2022-m2-wifi-128gb', 4, 1, 'Máy tính bảng Apple iPad Pro 12.9 inch M2', 37990000.00, 25, '2025-03-29 17:16:44', '2025-04-07 13:28:23'),
(73, 'iPad Air 5 2022 10.9 inch M1 WiFi 64GB', 'ipad-air-5-2022-109-inch-m1-wifi-64gb', 4, 1, 'Sức mạnh hiệu năng của iPad Air 5 đánh dấu bước tiến mạnh mẽ với sự góp mặt của chip xử lý M1 xuất sắc do chính Apple phát triển. Sản phẩm phát huy phong cách thiết kế đầy tính thời trang của iPad Air series và đem đến những trải nghiệm mới mẻ khi video call nhờ camera trước góc siêu rộng.', 16990000.00, 30, '2025-03-29 17:16:44', '2025-04-07 13:30:00'),
(74, 'Samsung Galaxy Tab S9 Ultra 1TB', 'samsung-galaxy-tab-s9-ultra-1tb', 4, 2, 'Máy tính bảng Samsung Galaxy Tab S9 Ultra', 29990000.00, 18, '2025-03-29 17:16:44', '2025-04-07 13:31:38'),
(75, 'Xiaomi Pad 6S Pro WiFi 8GB 256GB', 'xiaomi-pad-6s-pro-wifi-8gb-256gb', 4, 6, 'Xiaomi Pad 6S Pro là công cụ hỗ trợ hoàn hảo cho công việc cũng như nhu cầu giải trí của bạn. Với việc sở hữu màn hình hiển thị 3K, bộ xử lý Snapdragon 8 Gen 2, sạc nhanh 120W và hệ thống loa ấn tượng, máy tính bảng nhà Xiaomi cung cấp trải nghiệm đáng kinh ngạc và sẽ là lựa chọn hàng đầu trong tầm giá.', 11990000.00, 40, '2025-03-29 17:16:44', '2025-04-07 13:32:31'),
(76, 'Apple Watch Ultra 2 Cellular 49mm Ocean Band', 'apple-watch-ultra-2-cellular-49mm-ocean-band', 3, 1, 'Apple Watch Ultra 2 chính thức ra mắt người dùng với nhiều điểm nhấn vượt bậc như thiết kế sang trọng, thời thượng, màn hình độ sáng cực cao, hiệu năng mạnh mẽ với chip S9 SiP, hệ điều hành watchOS 10 mới được cập nhật, thời lượng pin bền bỉ cùng nhiều tính năng theo dõi sức khỏe, an toàn đột phá. Có thể nói, đây là một công cụ thiết yếu và linh hoạt, vừa vặn ngay trên cổ tay bạn, giúp gói trọn năng lực phi thường trong một không gian nhỏ không tưởng.', 22990000.00, 20, '2025-03-29 17:16:44', '2025-04-09 01:13:30'),
(77, 'Apple Watch Series 10 Viền Titan Cellular 46mm Dây Cao Su S/M', 'apple-watch-series-10-vien-titan-cellular-46mm-day-cao-su-sm', 3, 1, 'Đồng hồ thông minh Apple Watch Series 10', 19490000.00, 35, '2025-03-29 17:16:44', '2025-04-09 01:15:55'),
(78, 'Samsung Galaxy Watch6 Classic Bluetooth 43mm', 'samsung-galaxy-watch6-classic-bluetooth-43mm', 3, 2, 'Đồng hồ thông minh Samsung Galaxy Watch6 Classic', 9990000.00, 30, '2025-03-29 17:16:44', '2025-04-09 01:17:03'),
(79, 'Đồng hồ Garmin Forerunner 955 Solar', 'dong-ho-garmin-forerunner-955-solar', 3, 25, 'Đồng hồ Garmin Forerunner 955 Solar', 15290000.00, 15, '2025-03-29 17:16:44', '2025-04-09 01:19:48'),
(80, 'Đồng hồ thông minh Amazfit Active Edge 46.6mm', 'dong-ho-thong-minh-amazfit-active-edge-466mm', 3, 26, 'Đồng hồ thông minh Amazfit Active Edge 46.6mm', 2590000.00, 50, '2025-03-29 17:16:44', '2025-04-09 01:23:21'),
(81, 'Xiaomi 15 12GB 256GB', 'xiaomi-15-12gb-256gb', 1, 6, 'Xiaomi 15 đã chính thức được giới thiệu tới người dùng Việt Nam với vẻ ngoài hiện đại, nhỏ gọn, màn hình nét mượt, hiệu suất làm việc mạnh mẽ vượt trội trong phân khúc, camera Leica chất lượng cao và thời lượng pin dài. Chưa kể, thiết bị còn hoạt động trên nền tảng giao diện HyperOS 2 đi kèm nhiều tính năng AI thú vị, hứa hẹn sẽ giúp đáp ứng hoàn hảo mọi nhu cầu của người dùng từ học tập, làm việc đến giải trí.', 19990000.00, 74, '2025-04-07 11:47:22', '2025-04-11 11:25:30'),
(82, 'iPhone 16 Pro Max 256GB', 'iphone-16-pro-max-256gb', 1, 1, 'Phiên bản iPhone 16 Pro Max 256GB của nhà Apple đã chính thức mở bán với hàng loạt tính năng và công nghệ đột phá, gam màu Titan Sa Mạc mới ấn tượng, cụm camera được nâng cấp lên 48MP với hiệu năng mạnh mẽ. Màn hình tràn viền, chip A18 Pro cùng tính năng Camera control thông minh hứa hẹn mang lại cho người dùng trải nghiệm hoàn hảo.', 30190000.00, 90, '2025-04-07 11:53:12', '2025-04-07 11:53:12'),
(83, 'iPhone 16 Pro 128GB', 'iphone-16-pro-128gb', 1, 1, 'Phiên bản iPhone 16 Pro của nhà Apple đã chính thức mở bán với hàng loạt tính năng và công nghệ đột phá, gam màu Titan Sa Mạc mới ấn tượng, cụm camera được nâng cấp lên 48MP với hiệu năng mạnh mẽ. Màn hình tràn viền, chip A18 Pro cùng tính năng Camera control thông minh hứa hẹn mang lại cho người dùng trải nghiệm hoàn hảo.', 24690000.00, 76, '2025-04-07 11:55:39', '2025-04-07 11:55:39'),
(84, 'iPhone 16 Plus 128GB', 'iphone-16-plus-128gb', 1, 1, 'Apple cho iPhone 16 Plus chính hãng xuất hiện trước công chúng với một diện mạo đặc biệt khi có tới 5 tùy chọn màu sắc khác nhau. Các màu cụ thể bao gồm Xanh lưu ly (Ultramarine), Xanh mòng két (Teal), Hồng (Pink), Đen (Black) và Trắng (White). Trong đó, màu Trắng xuất hiện thay thế màu Vàng so với bảng màu hiện có của iPhone 15 Plus (Xanh lá, Xanh dương, Đen, Hồng, Vàng). Ngoài ra, bảng màu của iPhone 16 Plus có sắc độ rực rỡ hơn. Như vậy, iPhone 16 Plus 128GB sẽ có 5 phiên bản tương ứng với 5 màu sắc, điều này giúp cho người tiêu dùng có nhiều sự lựa chọn hơn và đáp ứng được mọi phong cách.', 21990000.00, 120, '2025-04-07 11:58:07', '2025-04-07 11:58:07'),
(85, 'iPhone 16 128GB', 'iphone-16-128gb', 1, 1, 'Theo thông tin từ Apple, iPhone 16 và iPhone 16 Plus chính hãng sẽ 5 phiên bản màu chính bao gồm: Xanh Lưu Ly (Ultramarine), Xanh Mòng Két (Teal), Hồng (pink), và Đen (Black), Trắng (White) . Khi so sánh với bản tiền nhiệm iPhone 15 có thể thấy có sự tương đồng các màu sắc nhưng sẽ có sự chuyển đổi trong sắc độ màu. Theo đó, màu hồng, xanh lá, xanh dương ở phiên bản cũ chuyển sang tông đậm hơn, mang đến một màu sắc khác ấn tượng hơn.', 18990000.00, 110, '2025-04-07 12:00:04', '2025-04-07 12:00:04'),
(86, 'iPhone 15 128GB', 'iphone-15-128gb', 1, 1, 'Diện mạo nổi bật - Sở hữu bảng màu với các tone màu pastel trendy, mặt lưng kính pha màu và thiết kế nhỏ gọn, sang trọng\r\nCamera nâng cấp tương tự bản Pro của phiên bản tiền nhiệm - Camera chính 48MP, ống kính zoom 2x, chụp ảnh chân dung xuất sắc\r\nNâng cấp màn hình ấn tượng - Xuất hiện Dynamic Island, độ phân giải 2556x1179 pixel và độ sáng tối đa 2000 nits\r\nNâng cấp cổng kết nối ấn tượng - Cổng sạc USB-C 2.0 thay thế cổng Lightning cho tốc độ truyền tải đạt tới 480Mb/s\r\nTối ưu hóa hiệu năng - Sở hữu chip A16 có hiệu năng tăng 40%, tiết kiệm pin 30%, tốc độ tăng 15% so với phiên bản tiền nhiệm', 15490000.00, 88, '2025-04-07 12:02:53', '2025-04-07 12:02:53'),
(87, 'iPhone 16e 128GB', 'iphone-16e-128gb', 1, 1, 'Với mức giá hợp lý, iPhone 16e vẫn mang đến trải nghiệm đỉnh cao nhờ thiết kế chắc chắn, màn hình Super Retina XDR OLED sắc nét vượt trội, camera Fusion 48MP hiện đại và hiệu năng mạnh mẽ từ chip A18. Đặc biệt, hệ thống Apple Intelligence thông minh giúp tối ưu hóa mọi tác vụ, mang lại sự linh hoạt và tiện lợi. Với iPhone 16e, bạn có thể dễ dàng tận hưởng công nghệ tiên tiến của Apple mà không cần chi tiêu quá lớn.', 16290000.00, 139, '2025-04-07 12:03:59', '2025-04-11 11:25:30'),
(88, 'Samsung Galaxy Z Fold6 5G 12GB 1TB', 'samsung-galaxy-z-fold6-5g-12gb-1tb', 1, 2, 'Samsung Galaxy Z Fold6 ra mắt được ví như một kiệt tác công nghệ mới, đánh dấu bước ngoặt trong lĩnh vực điện thoại thông minh gập. Với thiết kế hiện đại và hiệu suất đỉnh cao Z Fold6 mang đến trải nghiệm công nghệ đột phá, kết hợp giữa sự tinh tế và khả năng sử dụng tối ưu.', 42490000.00, 70, '2025-04-07 12:10:18', '2025-04-07 12:10:18'),
(89, 'Samsung Galaxy Z Fold6 5G 12GB 256GB', 'samsung-galaxy-z-fold6-5g-12gb-256gb', 1, 2, 'Samsung Galaxy Z Fold6 ra mắt được ví như một kiệt tác công nghệ mới, đánh dấu bước ngoặt trong lĩnh vực điện thoại thông minh gập. Với thiết kế hiện đại và hiệu suất đỉnh cao Z Fold6 mang đến trải nghiệm công nghệ đột phá, kết hợp giữa sự tinh tế và khả năng sử dụng tối ưu.', 32990000.00, 88, '2025-04-07 12:12:00', '2025-04-07 12:12:00'),
(90, 'Samsung Galaxy S25 Ultra 12GB 256GB', 'samsung-galaxy-s25-ultra-12gb-256gb', 1, 2, 'Vào đầu năm 2025, Samsung đã chính thức trình làng siêu phẩm Galaxy S25 Ultra, đánh dấu một bước tiến vượt bậc trong dòng Galaxy S. Đây không chỉ là một smartphone, mà còn là biểu tượng của công nghệ đỉnh cao và phong cách hiện đại. Trong bài viết này, chúng tôi sẽ đánh giá chi tiết Galaxy S25 Ultra để giúp bạn có cái nhìn toàn diện về siêu phẩm này.', 27990000.00, 91, '2025-04-07 12:15:04', '2025-04-07 12:15:04'),
(91, 'Samsung Galaxy S25 12GB 256GB', 'samsung-galaxy-s25-12gb-256gb', 1, 2, 'Samsung Galaxy S25 đã chính thức ra mắt, đánh dấu bước tiến quan trọng trong dòng flagship của Samsung với hàng loạt nâng cấp về trí tuệ nhân tạo (AI) và thiết kế đột phá. Không chỉ mang đến hiệu suất mạnh mẽ nhờ con chip Snapdragon 8 Elite, Galaxy S25 còn tích hợp bộ công cụ Galaxy AI, giúp nâng cao trải nghiệm người dùng từ thao tác hàng ngày đến sáng tạo nội dung.', 18490000.00, 55, '2025-04-07 12:18:31', '2025-04-07 12:18:31'),
(92, 'Samsung Galaxy A56 5G 8GB 128GB', 'samsung-galaxy-a56-5g-8gb-128gb', 1, 2, 'Samsung Galaxy A56 5G mang đến hàng loạt cải tiến đáng chú ý so với phiên bản tiền nhiệm, nổi bật ở các khía cạnh như màn hình chất lượng cao, hiệu năng mạnh mẽ và camera vượt trội, hứa hẹn mang lại trải nghiệm sử dụng tối ưu cho người dùng.', 9390000.00, 66, '2025-04-07 12:20:11', '2025-04-07 12:20:11'),
(93, 'Samsung Galaxy A36 5G 8GB 128GB', 'samsung-galaxy-a36-5g-8gb-128gb', 1, 2, 'Ngay từ khi ra mắt, Galaxy A36 5G đã nhanh chóng thu hút sự chú ý của đông đảo người dùng nhờ thiết kế sang trọng, hiệu năng vượt trội trong phân khúc, khả năng chụp ảnh ấn tượng và cam kết hỗ trợ cập nhật phần mềm dài hạn. Sản phẩm này là lựa chọn đáng cân nhắc nhất trong năm 2025.', 7990000.00, 78, '2025-04-07 12:21:50', '2025-04-07 12:21:50'),
(94, 'Xiaomi Redmi Note 14 Pro Plus 5G 8GB 256GB', 'xiaomi-redmi-note-14-pro-plus-5g-8gb-256gb', 1, 6, 'Redmi Note 14 Pro Plus 5G là một trong những mẫu điện thoại mới nhất của hãng Xiaomi, gây ấn tượng mạnh mẽ nhờ vào thiết kế tinh tế, màn hình chất lượng cao và hiệu năng vượt trội. Với nhiều cải tiến đáng chú ý về phần cứng và phần mềm, chiếc smartphone này hứa hẹn sẽ đáp ứng tốt nhu cầu của người dùng từ giải trí đến công việc. Sau đây là những điểm nổi bật của chiếc Xiaomi Redmi Note 14 Pro Plus 5G.', 9990000.00, 85, '2025-04-07 12:26:15', '2025-04-07 12:26:15'),
(95, 'Xiaomi 14 12GB 256GB', 'xiaomi-14-12gb-256gb', 1, 6, 'Nếu bạn đang có nhu cầu tìm một chiếc smartphone cao cấp lại có thiết kế nhỏ gọn thì Xiaomi 14 là sự lựa chọn hoàn hảo nhất. Không những có sự nâng cấp về thiết kế, màn hình, camera, hiệu năng cho tới pin & sạc của Xiaomi đều được làm chỉn chu, hứa hẹn sẽ tiếp tục tạo nên cơn sốt.', 22990000.00, 30, '2025-04-07 12:28:14', '2025-04-07 12:28:14'),
(96, 'Xiaomi Redmi Note 14 6GB 128GB', 'xiaomi-redmi-note-14-6gb-128gb', 1, 6, 'Xiaomi đã chính thức ra mắt mẫu smartphone mới mang tên Redmi Note 14 4G với nhiều cải tiến đáng chú ý về diện mạo, hiệu suất làm việc cùng hàng loạt tính năng công nghệ thú vị đi kèm. Hứa hẹn sẽ đáp ứng tốt việc học tập, làm việc cũng như giải trí của người dùng và phù hợp với hầu hết mọi đối tượng  người dùng từ học sinh, sinh viên cho đến người đi làm.', 4490000.00, 55, '2025-04-07 12:29:48', '2025-04-07 12:29:48'),
(97, 'OPPO Reno13 F 5G 12GB 256GB', 'oppo-reno13-f-5g-12gb-256gb', 1, 7, 'OPPO đã chính thức giới thiệu dòng Reno13 Series tại Việt Nam. Trong đó phiên bản Reno13 F 5G gây sự chú ý với loạt tính năng công nghệ vô cùng hấp dẫn, hứa hẹn sẽ giúp nâng cao trải nghiệm người dùng.', 10990000.00, 65, '2025-04-07 12:33:34', '2025-04-07 12:33:34'),
(98, 'OPPO Reno12 5G 12GB 256GB', 'oppo-reno12-5g-12gb-256gb', 1, 7, 'OPPO Reno12 5G nổi bật không chỉ sở hữu thiết kế hiện đại và sang trọng mà còn bởi hiệu năng mạnh mẽ cùng khả năng nhiếp ảnh đỉnh cao. Đây là một sản phẩm mang đến cho người dùng những trải nghiệm tuyệt vời từ thiết kế đến hiệu suất hoạt động đặc biệt là với sự góp mặt của công nghệ AI tiên tiến.', 9490000.00, 50, '2025-04-07 12:34:49', '2025-04-07 12:34:49'),
(99, 'OPPO A3 6GB 128GB', 'oppo-a3-6gb-128gb', 1, 7, NULL, 4990000.00, 45, '2025-04-07 12:35:52', '2025-04-07 12:35:52'),
(100, 'OPPO Find N3 Flip 12GB 256GB', 'oppo-find-n3-flip-12gb-256gb', 1, 7, 'OPPO Find N3 Flip là siêu phẩm gập mới nhất của OPPO vừa được trình làng tại Việt Nam cách đây không lâu. Thiết bị gây ấn tượng với vẻ ngoài trẻ trung, thời thượng, hiệu năng mạnh mẽ ổn định, camera 50 MP sắc nét cùng thiết kế bản lề cải tiến, hứa hẹn sẽ giúp trải nghiệm của người dùng được nâng lên một tầm cao mới.\r\n\r\nDiện mạo toát lên vẻ đẹp sang trọng, thời thượng', 16490000.00, 75, '2025-04-07 12:37:02', '2025-04-07 12:37:02'),
(101, 'OPPO Find N3 16GB 256GB', 'oppo-find-n3-16gb-256gb', 1, 7, 'OPPO Find N3 là một sản phẩm đột phá của OPPO với sự kết hợp hoàn hảo giữa vẻ ngoài hiện đại, sang trọng và cấu hình phần cứng mạnh mẽ bên trong. Hứa hẹn sẽ mang lại cho người dùng trải nghiệm sử dụng tuyệt vời.\r\n\r\nThiết kế sang trọng, hiện đại, cơ chế gập linh hoạt', 44990000.00, 55, '2025-04-07 12:38:43', '2025-04-07 12:38:43'),
(102, 'Vivo Y36 8GB 128GB', 'vivo-y36-8gb-128gb', 1, 20, 'Vivo Y36 là mẫu smartphone tầm trung của Vivo rất được người dùng quan tâm, chú ý khi sở hữu thiết kế hiện đại, hiệu năng mạnh mẽ, màn hình mượt mà, pin khủng cùng cụm camera chụp ảnh sắc nét. Với những ưu điểm vượt trội như vậy, Vivo Y36 hứa hẹn sẽ đem đến cho người dùng những trải nghiệm tuyệt vời trong phân khúc.', 4630000.00, 45, '2025-04-07 12:40:57', '2025-04-07 12:40:57'),
(103, 'Vivo V30E 12GB 256GB', 'vivo-v30e-12gb-256gb', 1, 20, 'Vivo V30e hội tụ đầy đủ mọi yếu tố nổi bật của một chiếc smartphone đáng mua trong phân khúc như vẻ ngoài sang trọng, đẹp mắt, hiệu năng mạnh mẽ, thời lượng pin lớn và hệ thống camera chất lượng. Tất cả hứa hẹn sẽ mang đến cho người dùng trải nghiệm sử dụng đầy thú vị trong cuộc sống hiện đại ngày nay.', 8990000.00, 50, '2025-04-07 12:42:27', '2025-04-07 12:42:27'),
(104, 'Vivo Y100 8GB 256GB', 'vivo-y100-8gb-256gb', 1, 20, 'Vivo Y100 là mẫu điện thoại tầm trung mới nhất vừa được Vivo trình làng trong thời gian gần đây. Thiết bị sở hữu vẻ ngoài độc đáo cùng thông số cấu hình hấp dẫn mà giá bán lại rất phải chăng. Hứa hẹn sẽ đem lại cho bạn trải nghiệm sử dụng đầy thú vị.', 6490000.00, 50, '2025-04-07 12:44:45', '2025-04-07 12:44:45'),
(105, 'Vivo Y16 4GB 128GB', 'vivo-y16-4gb-128gb', 1, 20, 'Vivo Y16 nổi bật trong phân khúc giá rẻ nhờ sở hữu nhiều ưu điểm vượt trội về thiết kế, cấu hình, pin và camera. Vivo Y16 hứa hẹn đem đến những trải nghiệm tốt nhất cho người dùng dù là học tập hay giải trí. Một lựa chọn hoàn hảo trong phân khúc 4 triệu đồng.', 4490000.00, 50, '2025-04-07 12:46:20', '2025-04-07 12:46:20'),
(106, 'realme 11 Pro 5G 8GB 256GB', 'realme-11-pro-5g-8gb-256gb', 1, 21, 'realme 11 Pro sở hữu một vẻ ngoài vô cùng cao cấp với mặt lưng da cùng màn hình cong bóng bẩy đẹp mắt, hiệu năng mạnh mẽ và cụm camera cực xịn sò. Với nhiều lợi thế lớn như vậy, Realme 11 Pro sẽ trở thành một đối thủ đáng gờm trong phân khúc cận cao cấp trong nửa cuối năm nay.', 11990000.00, 50, '2025-04-07 12:48:39', '2025-04-07 12:48:39'),
(107, 'realme C65s 8GB 256GB', 'realme-c65s-8gb-256gb', 1, 21, 'realme C65s thu hút với vẻ ngoài hiện đại, màn hình rộng 6.745 inch, hiệu suất mượt mà từ chip UNISOC T612 và dung lượng pin 5000mAh bền bỉ. Sản phẩm này được realme phát triển độc quyền cho thị trường Việt Nam, mang lại nhiều tính năng hấp dẫn và phù hợp với nhu cầu người dùng.', 4990000.00, 50, '2025-04-07 12:49:36', '2025-04-07 12:49:36'),
(108, 'realme 13+ 5G 8GB 256GB', 'realme-13-5g-8gb-256gb', 1, 21, 'realme 13+ 5G được đông đảo người dùng ưa chuộng nhờ sở hữu thiết kế đẹp mắt cùng thông số cấu hình mạnh mẽ và nhiều tính năng thú vị đi kèm. Với những nâng cấp vượt trội, realme 13+ 5G hứa hẹn sẽ đáp ứng tốt mọi tác vụ hàng ngày của người dùng với hiệu suất ổn định, mượt mà.', 7690000.00, 50, '2025-04-07 12:50:45', '2025-04-07 12:50:45'),
(109, 'MTXT Acer N23Q23 (AG15-31P-32U6) (i3-N305; 8GB; 512GB SSD; UMA; 15.6 FHD; Win11; Bạc; NX.KRPSV.002)', 'mtxt-acer-n23q23-ag15-31p-32u6-i3-n305-8gb-512gb-ssd-uma-156-fhd-win11-bac-nxkrpsv002', 2, 3, 'Thông số kỹ thuậtThông tin hàng hóa\r\nCông nghệ CPU	Intel® Core™ i3-N305, 8 nhân 8 luồng\r\nLoại CPU	i3-N305\r\nTốc độ CPU	1.8 GHz - 3.8 GHz\r\nBộ nhớ đệm	6 MB Intel® Smart Cache\r\nDung lượng	8GB\r\nHỗ trợ Ram tối đa	8GB\r\nSố Slot RAM	Onboard\r\nCông nghệ RAM	LPDDR5\r\nTốc độ bus RAM	4800 MT/s\r\nCông nghệ màn hình	Acer ComfyView™\r\nKích thước màn hình	39.6 cm (15.6 inch)\r\nĐộ phân giải	FHD (1920 x 1080)\r\nKết nối	Wifi 6\r\nKết nối không dây	802.11a/b/g/n/ac+ax wireless LAN, Dual Band, MU-MIMO technology, Bluetooth 5.1 or above\r\nCard Đồ Họa	Đồ họa tích hợp Intel® UHD Graphics\r\nÂm thanh	Acer Purified, Compatible with Cortana with Voice, 2 loa\r\nCard đồ họa	Đồ họa tích hợp Intel® UHD Graphics\r\nDung lượng Pin	50Whr battery\r\nCông suất bộ sạc	Adapter 65W\r\nKích thước	Chiều Dọc : 239.3 mm, Chiều Ngang : 362.9 mm, Chiều Dày : 18.9 mm\r\nKhối lượng	1.75 kg\r\nCamera	1280 x 720\r\nBảo hành	1 năm tiêu chuẩn\r\nChất liệu	Nhựa\r\nMàu sắc	Pure Silver', 9290000.00, 12, '2025-04-07 12:52:42', '2025-04-07 12:52:42'),
(110, 'MacBook Air 13 inch M1 2020 8CPU 7GPU 8GB/256GB', 'macbook-air-13-inch-m1-2020-8cpu-7gpu-8gb256gb', 2, 1, 'MacBook Air 13 inch M1 2020 8CPU 7GPU 8GB/256GB', 17490000.00, 55, '2025-04-07 13:00:48', '2025-04-07 13:00:48'),
(111, 'MacBook Air 13 inch M2 2022 8CPU 8GPU 8GB/256GB', 'macbook-air-13-inch-m2-2022-8cpu-8gpu-8gb256gb', 2, 1, 'MacBook Air 13 inch M2 2022 8CPU 8GPU 8GB/256GB', 20690000.00, 55, '2025-04-07 13:02:59', '2025-04-07 13:02:59'),
(112, 'Laptop Asus TUF Gaming A15 FA506NCR-HN047W R7-7435HS/16GB/512GB/15.6\" 144Hz/Nvidia GeForce RTX3050 4GB/Win 11', 'laptop-asus-tuf-gaming-a15-fa506ncr-hn047w-r7-7435hs16gb512gb156-144hznvidia-geforce-rtx3050-4gbwin-11', 2, 4, 'Sở hữu sức mạnh phần cứng ấn tượng và thiết kế chuẩn gaming, Asus TUF FA506NCR-HN047W mang lại trải nghiệm chơi game mượt mà, tốc độ cùng năng lực đa nhiệm ấn tượng. Sản phẩm được tích hợp chip AMD Ryzen 7 7435HS mạnh mẽ, card đồ họa RTX 3050 và màn hình 144Hz.', 19490000.00, 65, '2025-04-07 13:04:36', '2025-04-07 13:04:36'),
(113, 'Laptop Asus Vivobook E1404FA-NK186W R5 7520U/16GB/512GB/14\" FHD/Win11', 'laptop-asus-vivobook-e1404fa-nk186w-r5-7520u16gb512gb14-fhdwin11', 2, 4, 'ASUS Vivobook E1404FA-NK186W thuộc dòng Vivobook Go 14, dòng laptop hiệu năng cao giá rẻ giúp bạn làm việc hiệu quả mọi lúc mọi nơi. Với bộ vi xử lý AMD 7000 series mạnh mẽ, trang bị sẵn tới 16GB RAM, 512GB SSD, Vivobook E1404FA sẽ mang đến trải nghiệm làm việc thoải mái, vô cùng mượt mà.', 11990000.00, 55, '2025-04-07 13:05:57', '2025-04-07 13:05:57'),
(114, 'Laptop Asus TUF Gaming FA507NUR-LP101W R7-7435HS/16GB/512GB/15.6\"/GeForce RTX4050 6GB/Win11', 'laptop-asus-tuf-gaming-fa507nur-lp101w-r7-7435hs16gb512gb156geforce-rtx4050-6gbwin11', 2, 4, 'Không chỉ gây ấn tượng bởi thiết kế cá tính độc đáo, Asus TUF Gaming FA507NUR-LP101W còn mang trong mình cấu hình nổi bật với CPU Ryzen 7 kết hợp cùng card đồ họa RTX 4050, cung cấp sức mạnh tuyệt vời để bạn thoải mái chơi game hoặc thực hiện các tác vụ liên quan đến đồ họa.', 23490000.00, 52, '2025-04-07 13:07:08', '2025-04-07 13:07:08'),
(115, 'Laptop Asus Zenbook 14 OLED UX3405MA-PP151W Ultra 5 125H/AI/16GB/512GB/14\" 3K/Intel Arc Graphics/Win11', 'laptop-asus-zenbook-14-oled-ux3405ma-pp151w-ultra-5-125hai16gb512gb14-3kintel-arc-graphicswin11', 2, 4, 'Ẩn bên trong thiết kế mỏng nhẹ và thanh thoát của Asus Zenbook 14 OLED UX3405MA-PP151W là cấu hình mạnh mẽ với chip Intel Core Ultra 5 125H kết hợp cùng 16GB RAM và 512GB bộ nhớ trong. Sản phẩm được trang bị màn hình OLED 3K với tần số quét 120Hz siêu mượt mà, đem lại trải nghiệm đã mắt và chuyên nghiệp.', 25990000.00, 35, '2025-04-07 13:08:29', '2025-04-07 13:08:29'),
(116, 'Laptop Acer Aspire 7 Gaming A715-76G-5806 i5 12450H/16GB/512GB/NVIDIA RTX3050 4GB/Win11', 'laptop-acer-aspire-7-gaming-a715-76g-5806-i5-12450h16gb512gbnvidia-rtx3050-4gbwin11', 2, 3, 'Sức mạnh đột phá từ bộ vi xử lý Intel Gen 12 dòng H và card đồ họa RTX 3050 được tích hợp trong một thân máy mỏng nhẹ, thích hợp cho cả môi trường học tập lẫn công sở, Acer Aspire 7 Gaming A715-76G-5806 là chiếc laptop dành cho nhiều nhu cầu khác nhau, là một sản phẩm chơi game nhưng ngoại hình không gây quá nhiều chú ý.', 18990000.00, 45, '2025-04-07 13:09:58', '2025-04-07 13:09:58'),
(117, 'Laptop Acer Nitro 5 Tiger Gaming AN515-58-5193 i5 12450H/16GB/512GB/15.6\"FHD/NVIDIA GeForce RTX4050 6GB/Win11', 'laptop-acer-nitro-5-tiger-gaming-an515-58-5193-i5-12450h16gb512gb156fhdnvidia-geforce-rtx4050-6gbwin11', 2, 3, 'Với Acer Nitro 5 Tiger AN 515-58-5193, bạn sẽ có được trải nghiệm giải trí và đồ họa tối ưu. Chiếc laptop gaming tới từ Acer gây ấn tượng với chip Intel Core i5 12450H kết hợp cùng card đồ họa rời NVIDIA RTX 4050 mạnh mẽ. Không chỉ vậy, màn hình 15.6 inch với tần số quét 144Hz cũng cung cấp những khuôn hình mượt mà và đã mắt.', 20990000.00, 35, '2025-04-07 13:11:07', '2025-04-07 13:11:07'),
(118, 'Laptop Acer Swift Go AI SFG14-73-53X7 Intel Core Ultra 5 125H/16GB/512GB/14\" 2.8K/Intel Arc Graphics/Win11', 'laptop-acer-swift-go-ai-sfg14-73-53x7-intel-core-ultra-5-125h16gb512gb14-28kintel-arc-graphicswin11', 2, 3, 'Không chỉ mạnh mẽ và mỏng nhẹ, Acer Swift Go 14 AI SFG14-73-53X7 còn tạo nên tiêu chuẩn mới cho dòng laptop hiện đại với loạt tính năng AI tiên phong. Bộ vi xử lý Intel Core Ultra, chuẩn Intel Evo, màn hình 2.8K siêu nét cùng sự hỗ trợ từ trí tuệ nhân tạo AI sẽ giúp bạn có được những trải nghiệm làm việc hiệu quả nhất từ trước đến nay.', 23290000.00, 30, '2025-04-07 13:12:24', '2025-04-07 13:12:24'),
(119, 'Laptop Dell Inspiron N3520 i5 1235U/16GB/512GB/15.6\"FHD/Win11/Office HS21', 'laptop-dell-inspiron-n3520-i5-1235u16gb512gb156fhdwin11office-hs21', 2, 22, 'Dell Inspiron N3520 có hiệu suất ổn định khi sở hữu bộ vi xử lý Intel Core i5 1235U cùng 16GB RAM và 512GB ổ cứng SSD. Màn hình 15.6 inch, độ phân giải FHD mở ra không gian hiển thị chất lượng, sắc nét. Diện mạo máy đơn giản, kết cấu cứng cáp, bền bỉ, phù hợp với mọi đối tượng.', 16490000.00, 35, '2025-04-07 13:14:25', '2025-04-07 13:14:25'),
(120, 'Laptop Dell Gaming G15 5530 i7 13650HX/AI/16GB/1TB//15.6\" FHD/Nvidia Geforce RTX4060 8GB/Win11/Office HS24/OS365', 'laptop-dell-gaming-g15-5530-i7-13650hxai16gb1tb156-fhdnvidia-geforce-rtx4060-8gbwin11office-hs24os365', 2, 22, NULL, 41490000.00, 25, '2025-04-07 13:15:50', '2025-04-07 13:15:50'),
(121, 'Laptop Dell Inspiron 15 3530 i7 1355U/16GB/512GB/15.6\"FHD/Win11/Office HS24/OS365', 'laptop-dell-inspiron-15-3530-i7-1355u16gb512gb156fhdwin11office-hs24os365', 2, 22, 'Laptop Dell Inspiron 15 3530 sở hữu hiệu suất mạnh mẽ đến từ vi xử lý i7 1355U, RAM 16GB và ổ SSD 512GB, đáp ứng nhiều nhu cầu khác nhau của người dùng. Màn hình 15.6 inch, độ phân giải FHD và tần số quét 120Hz mở ra không gian hiển thị rộng rãi, sắc nét, diễn đạt chuyển động mượt mà, hứa hẹn về một trải nghiệm hoàn hảo.', 21490000.00, 30, '2025-04-07 13:16:56', '2025-04-07 13:16:56'),
(122, 'Laptop HP Gaming Victus 16-s0173AX R5-7640HS/16GB/512GB/16\" 144Hz/GeForce RTX3050 6GB/Win11_A9LG9PA', 'laptop-hp-gaming-victus-16-s0173ax-r5-7640hs16gb512gb16-144hzgeforce-rtx3050-6gbwin11-a9lg9pa', 2, 23, 'Trải nghiệm hiệu suất của bộ vi xử lý chuyên game AMD Ryzen 5 7640HS và card đồ họa RTX 3050 hiệu ứng Ray Tracing khác biệt, HP Gaming Victus 16-s0173AX R5-7640HS mang đến cho game thủ những giờ phút giải trí đích thực trên màn hình lớn 16,1 inch cực đã.', 20490000.00, 20, '2025-04-07 13:18:02', '2025-04-07 13:18:02'),
(123, 'Laptop HP 14s-em0078AU R5 7520U/8GB/ 512GB/14\'FHD/Win11', 'laptop-hp-14s-em0078au-r5-7520u8gb-512gb14fhdwin11', 2, 23, 'HP 14s-em0078AU là chiếc laptop có hiệu năng cực mạnh ở phân khúc tầm trung. Bộ vi xử lý Ryzen 5 7520U kết hợp với 8GB RAM DDR5 giúp bạn hoàn thành xuất sắc mọi công việc, kể cả những việc nặng đòi hỏi cấu hình cao. Ngoài ra đây còn là chiếc laptop thời trang và năng động, dễ dàng đồng hành cùng bạn đi bất cứ đâu.', 11990000.00, 25, '2025-04-07 13:19:05', '2025-04-07 13:19:05'),
(124, 'Laptop HP 245 G10 R7- 7730U/16GB/512GB/14\" FHD/Win11_8F157PA', 'laptop-hp-245-g10-r7-7730u16gb512gb14-fhdwin11-8f157pa', 2, 23, 'HP 245 G10 R7 không chỉ đơn thuần là một chiếc laptop mà còn là người bạn đồng hành lý tưởng cho dân văn phòng và học sinh, sinh viên. Được trang bị bộ vi xử lý AMD Ryzen 7 mạnh mẽ, thiết kế mỏng nhẹ và nhiều tính năng tiện ích, HP 245 G10 R7 mang đến hiệu suất vượt trội và trải nghiệm sử dụng mượt mà trong mọi tình huống. Dù bạn đang tìm kiếm một công cụ hỗ trợ đắc lực cho công việc hay một thiết bị giải trí di động, HP 245 G10 R7 chắc chắn sẽ làm bạn hài lòng với sự linh hoạt và hiệu quả mà nó mang lại.', 15490000.00, 53, '2025-04-07 13:20:17', '2025-04-07 13:20:17'),
(125, 'Sạc dự phòng 10,000 mAh, 25W (U2510)', 'sac-du-phong-10000-mah-25w-u2510', 5, NULL, NULL, 690000.00, 40, '2025-04-23 10:47:23', '2025-04-23 10:58:20'),
(126, 'SDP sạc nhanh Xiaomi 22.5W Power Bank 10000mAh(BHR5884GL)', 'sdp-sac-nhanh-xiaomi-225w-power-bank-10000mahbhr5884gl', 5, NULL, NULL, 430000.00, 40, '2025-04-23 10:59:59', '2025-04-23 11:10:44'),
(127, 'Sạc dự phòng Xiaomi POWER BANK 10.000 mAh', 'sac-du-phong-xiaomi-power-bank-10000-mah', 5, NULL, NULL, 490000.00, 120, '2025-04-23 11:02:46', '2025-04-23 11:10:53'),
(128, 'SDP Energizer QE10013PQBK 10.000mAh', 'sdp-energizer-qe10013pqbk-10000mah', 5, NULL, NULL, 750000.00, 59, '2025-04-23 11:04:08', '2025-04-23 11:04:08'),
(129, 'Phụ kiện củ sạc 20W USB-C Power Adapter', 'phu-kien-cu-sac-20w-usb-c-power-adapter', 5, NULL, NULL, 499000.00, 290, '2025-04-23 11:05:44', '2025-04-23 11:05:44'),
(130, 'Củ sạc Type C Samsung T4510 45W (Kèm cáp)', 'cu-sac-type-c-samsung-t4510-45w-kem-cap', 5, NULL, NULL, 790000.00, 200, '2025-04-23 11:06:54', '2025-04-23 11:06:54'),
(131, 'Phụ kiện Apple MagSafe Charger', 'phu-kien-apple-magsafe-charger', 5, NULL, NULL, 990000.00, 180, '2025-04-23 11:07:50', '2025-04-23 11:07:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `created_at`, `updated_at`) VALUES
(10, 57, 'product_images/1743369041-ip15promax.jpeg', '2025-03-30 14:10:41', '2025-03-30 14:10:41'),
(11, 57, 'product_images/1743369041-ip15promax2.jpeg', '2025-03-30 14:10:41', '2025-03-30 14:10:41'),
(12, 57, 'product_images/1743369041-ip15promax3.jpeg', '2025-03-30 14:10:41', '2025-03-30 14:10:41'),
(13, 57, 'product_images/1743369041-ip15promax4.jpeg', '2025-03-30 14:10:41', '2025-03-30 14:10:41'),
(14, 57, 'product_images/1743369041-ip15promax5.jpeg', '2025-03-30 14:10:41', '2025-03-30 14:10:41'),
(15, 58, 'product_images/1743369251-ip14pro1.jpeg', '2025-03-30 14:14:11', '2025-03-30 14:14:11'),
(16, 58, 'product_images/1743369251-ip14pro2.jpeg', '2025-03-30 14:14:11', '2025-03-30 14:14:11'),
(17, 58, 'product_images/1743369251-ip14pro3.jpeg', '2025-03-30 14:14:11', '2025-03-30 14:14:11'),
(18, 58, 'product_images/1743369251-ip14pro4.jpeg', '2025-03-30 14:14:11', '2025-03-30 14:14:11'),
(19, 58, 'product_images/1743369251-ip14pro5.jpeg', '2025-03-30 14:14:11', '2025-03-30 14:14:11'),
(25, 59, 'product_images/1744016472-s24ultra-3.jpeg', '2025-04-07 02:01:12', '2025-04-07 02:01:12'),
(26, 59, 'product_images/1744016472-s24ultra1.jpeg', '2025-04-07 02:01:12', '2025-04-07 02:01:12'),
(27, 59, 'product_images/1744016472-s24ultra2.jpeg', '2025-04-07 02:01:12', '2025-04-07 02:01:12'),
(28, 60, 'product_images/1744016489-zflip5-1.jpeg', '2025-04-07 02:01:29', '2025-04-07 02:01:29'),
(29, 60, 'product_images/1744016489-zflip5-2.jpeg', '2025-04-07 02:01:29', '2025-04-07 02:01:29'),
(30, 60, 'product_images/1744016489-zflip5-3.jpeg', '2025-04-07 02:01:29', '2025-04-07 02:01:29'),
(31, 60, 'product_images/1744016489-zflip5-4.jpeg', '2025-04-07 02:01:29', '2025-04-07 02:01:29'),
(32, 60, 'product_images/1744016489-zflip5-5.jpeg', '2025-04-07 02:01:29', '2025-04-07 02:01:29'),
(33, 60, 'product_images/1744016489-zflip5-6.jpeg', '2025-04-07 02:01:29', '2025-04-07 02:01:29'),
(35, 1, 'product_images/a5def10e-468e-434f-be4b-e7ff69f4fca4.png', '2025-04-07 11:34:04', '2025-04-07 11:34:04'),
(36, 1, 'product_images/a918715f-93ff-491f-81c6-1a255d7c4904.jpeg', '2025-04-07 11:34:04', '2025-04-07 11:34:04'),
(37, 1, 'product_images/51d60171-7bf6-4e29-9d7a-9ea34ad0729b.jpeg', '2025-04-07 11:34:04', '2025-04-07 11:34:04'),
(38, 1, 'product_images/830fd2d4-ff13-49b8-82b2-c447e4a3f965.jpeg', '2025-04-07 11:34:04', '2025-04-07 11:34:04'),
(40, 81, 'product_images/7817211d-f8ff-41c7-b8f3-793ee2f2bf5c.jpeg', '2025-04-07 11:47:22', '2025-04-07 11:47:22'),
(41, 81, 'product_images/387cb1d6-6513-4ded-a22e-5442eb4e042c.jpeg', '2025-04-07 11:47:22', '2025-04-07 11:47:22'),
(42, 81, 'product_images/9c2160c5-b138-4742-b76b-effbc9c3faa5.jpeg', '2025-04-07 11:47:22', '2025-04-07 11:47:22'),
(43, 82, 'product_images/55d90c8c-f5c6-47e6-b8e1-4979d012fb56.jpeg', '2025-04-07 11:53:12', '2025-04-07 11:53:12'),
(44, 82, 'product_images/ef31d08a-7381-43be-98c1-3f5a7736b176.jpeg', '2025-04-07 11:53:12', '2025-04-07 11:53:12'),
(45, 82, 'product_images/d2f76939-2305-47e3-9a15-ba15ca758d1d.jpeg', '2025-04-07 11:53:12', '2025-04-07 11:53:12'),
(46, 82, 'product_images/027566f1-9a24-4202-a344-a54f953e1fec.jpeg', '2025-04-07 11:53:12', '2025-04-07 11:53:12'),
(47, 82, 'product_images/4d080eb1-b264-4289-9ef0-b7a5b1ddbdfc.jpeg', '2025-04-07 11:53:12', '2025-04-07 11:53:12'),
(48, 83, 'product_images/41154298-5af2-4922-b141-ed443467b2de.jpeg', '2025-04-07 11:55:39', '2025-04-07 11:55:39'),
(49, 83, 'product_images/878676ce-24d6-4315-8cba-061fb0545fb3.jpeg', '2025-04-07 11:55:39', '2025-04-07 11:55:39'),
(50, 83, 'product_images/ef182e5d-6320-437c-b106-90d77b048799.jpeg', '2025-04-07 11:55:39', '2025-04-07 11:55:39'),
(51, 83, 'product_images/ab316844-a7c0-4aca-aa75-a19671b2d41c.jpeg', '2025-04-07 11:55:39', '2025-04-07 11:55:39'),
(52, 83, 'product_images/ef9037d8-103d-4088-8eb9-ed5c7571ac20.jpeg', '2025-04-07 11:55:39', '2025-04-07 11:55:39'),
(53, 84, 'product_images/9a2f25c4-1ec4-4050-8c20-4bf1c9003e69.jpeg', '2025-04-07 11:58:07', '2025-04-07 11:58:07'),
(54, 84, 'product_images/66131361-6c80-477a-8a84-7079d945ad3f.jpeg', '2025-04-07 11:58:07', '2025-04-07 11:58:07'),
(55, 84, 'product_images/1b738996-3cff-4289-8de4-78022dec214f.jpeg', '2025-04-07 11:58:07', '2025-04-07 11:58:07'),
(56, 84, 'product_images/eaccd148-79a2-4fb6-ae42-5fc5397d3a11.jpeg', '2025-04-07 11:58:07', '2025-04-07 11:58:07'),
(57, 84, 'product_images/fb9a3aac-a7a9-45f6-a0cb-4cbc932572bd.jpeg', '2025-04-07 11:58:07', '2025-04-07 11:58:07'),
(58, 84, 'product_images/b18a4e46-7f41-4b51-8ccc-38103010c340.jpeg', '2025-04-07 11:58:07', '2025-04-07 11:58:07'),
(59, 85, 'product_images/ac329234-6fbc-495f-bf86-b6d206d3c18a.jpeg', '2025-04-07 12:00:04', '2025-04-07 12:00:04'),
(60, 85, 'product_images/f6961eaf-a9f3-41d8-beb7-d36f7ddd4655.jpeg', '2025-04-07 12:00:04', '2025-04-07 12:00:04'),
(61, 85, 'product_images/86a66502-d8cb-4d1e-bf66-4e30d2cdbf54.jpeg', '2025-04-07 12:00:04', '2025-04-07 12:00:04'),
(62, 85, 'product_images/d70ecf77-33e8-4e96-b2ae-d2a54ed8d088.jpeg', '2025-04-07 12:00:04', '2025-04-07 12:00:04'),
(63, 86, 'product_images/5b27ead2-53fc-4b07-8817-84ad23621c31.jpeg', '2025-04-07 12:02:53', '2025-04-07 12:02:53'),
(64, 86, 'product_images/212eb4a2-378b-41b4-be41-466a8b4d9fe0.jpeg', '2025-04-07 12:02:53', '2025-04-07 12:02:53'),
(65, 86, 'product_images/1e486940-2b8b-4b72-82f8-78391570a737.jpeg', '2025-04-07 12:02:53', '2025-04-07 12:02:53'),
(66, 86, 'product_images/e51fdeaa-a381-40a7-9ff4-26098402bbba.jpeg', '2025-04-07 12:02:53', '2025-04-07 12:02:53'),
(67, 87, 'product_images/82f76776-7677-46c6-9115-bac8a5aa45fb.jpeg', '2025-04-07 12:03:59', '2025-04-07 12:03:59'),
(68, 87, 'product_images/76d8d0b5-e8f8-45a1-8c19-2fc43056ce60.jpeg', '2025-04-07 12:03:59', '2025-04-07 12:03:59'),
(69, 87, 'product_images/21c722c8-2b36-4845-84de-6fef47842743.jpeg', '2025-04-07 12:03:59', '2025-04-07 12:03:59'),
(70, 87, 'product_images/8b8d59b8-dd34-4574-8993-7ba9122959d2.jpeg', '2025-04-07 12:03:59', '2025-04-07 12:03:59'),
(71, 88, 'product_images/d50b3bb4-9def-47fb-bea8-2b2cc63d0804.jpeg', '2025-04-07 12:10:18', '2025-04-07 12:10:18'),
(72, 88, 'product_images/11df2c07-9678-4464-8933-3119c8709ff3.jpeg', '2025-04-07 12:10:18', '2025-04-07 12:10:18'),
(73, 88, 'product_images/68e5dfc2-eb72-4032-a48c-821191f8f3e3.jpeg', '2025-04-07 12:10:18', '2025-04-07 12:10:18'),
(74, 88, 'product_images/ca3b1a94-d34d-4895-a8ae-1ee011b6883c.jpeg', '2025-04-07 12:10:18', '2025-04-07 12:10:18'),
(75, 88, 'product_images/e4f52aa3-c11a-4c13-b4e2-aba0c73eec2d.jpeg', '2025-04-07 12:10:18', '2025-04-07 12:10:18'),
(76, 88, 'product_images/b9382113-1d08-412b-8c4d-3013bd98283f.jpeg', '2025-04-07 12:10:18', '2025-04-07 12:10:18'),
(77, 89, 'product_images/038f2f45-5f8a-452d-9247-0d5961706db1.jpeg', '2025-04-07 12:12:00', '2025-04-07 12:12:00'),
(78, 89, 'product_images/d2eda41f-ff5a-4b11-90ef-c107fa7b4fa5.jpeg', '2025-04-07 12:12:00', '2025-04-07 12:12:00'),
(79, 89, 'product_images/73a7d5c4-3580-465f-84c6-9bda64e21e76.jpeg', '2025-04-07 12:12:00', '2025-04-07 12:12:00'),
(80, 89, 'product_images/66d8cf3f-fd5b-4a56-bf2f-7d289127721d.jpeg', '2025-04-07 12:12:00', '2025-04-07 12:12:00'),
(81, 89, 'product_images/ceeb44e1-e3dc-48b6-8acf-7ca47a50a37a.jpeg', '2025-04-07 12:12:00', '2025-04-07 12:12:00'),
(82, 90, 'product_images/7f2239e2-f882-46ab-9f54-7825e0e06614.jpeg', '2025-04-07 12:15:04', '2025-04-07 12:15:04'),
(83, 90, 'product_images/3857d39c-9c90-4905-a517-07a004346fec.jpeg', '2025-04-07 12:15:04', '2025-04-07 12:15:04'),
(84, 90, 'product_images/8ab5690e-eb7f-4503-93f7-947d5c664f38.jpeg', '2025-04-07 12:15:04', '2025-04-07 12:15:04'),
(85, 91, 'product_images/75002c29-957c-4be2-8237-856ef0d577e3.jpeg', '2025-04-07 12:18:31', '2025-04-07 12:18:31'),
(86, 91, 'product_images/ea96a280-a7eb-450d-851d-161afde50f2a.jpeg', '2025-04-07 12:18:31', '2025-04-07 12:18:31'),
(87, 91, 'product_images/de0f825c-2c91-4833-9679-8a731e8ffd92.jpeg', '2025-04-07 12:18:31', '2025-04-07 12:18:31'),
(88, 92, 'product_images/0cb7933e-7a18-411f-acf2-d0f2d4fd39f0.jpeg', '2025-04-07 12:20:11', '2025-04-07 12:20:11'),
(89, 92, 'product_images/5c6cf702-2134-43f4-9673-85294d3fcacb.jpeg', '2025-04-07 12:20:11', '2025-04-07 12:20:11'),
(90, 92, 'product_images/8000e027-85b6-46dc-a265-35de11b19c83.jpeg', '2025-04-07 12:20:11', '2025-04-07 12:20:11'),
(91, 93, 'product_images/9a373d50-9c2f-4122-a21c-cf5530f40cc8.jpeg', '2025-04-07 12:21:50', '2025-04-07 12:21:50'),
(92, 93, 'product_images/f9589b83-c9ba-47ab-afd3-4c0149859709.jpeg', '2025-04-07 12:21:50', '2025-04-07 12:21:50'),
(93, 93, 'product_images/d6655f27-f8b3-48da-a023-88444a493ec8.jpeg', '2025-04-07 12:21:50', '2025-04-07 12:21:50'),
(94, 94, 'product_images/fff53dc4-27d4-44fb-ae3a-b2898c470f73.jpeg', '2025-04-07 12:26:15', '2025-04-07 12:26:15'),
(95, 94, 'product_images/878bf45d-0fb8-471e-8a7c-454415c1b046.jpeg', '2025-04-07 12:26:15', '2025-04-07 12:26:15'),
(96, 94, 'product_images/54391181-4f8c-4eab-9947-7019d8780924.jpeg', '2025-04-07 12:26:15', '2025-04-07 12:26:15'),
(97, 95, 'product_images/698bfa6e-841a-492c-82b4-6a52ba175dec.jpeg', '2025-04-07 12:28:14', '2025-04-07 12:28:14'),
(98, 95, 'product_images/48e6faf1-eadd-4f1b-8ae0-e5c82b28b1f0.jpeg', '2025-04-07 12:28:14', '2025-04-07 12:28:14'),
(99, 95, 'product_images/c6fe36a2-8797-49c2-86b6-bc8ec076ed75.jpeg', '2025-04-07 12:28:14', '2025-04-07 12:28:14'),
(100, 96, 'product_images/a00ecc7c-2f9f-4913-93c2-5f2d43faf5a7.jpeg', '2025-04-07 12:29:48', '2025-04-07 12:29:48'),
(101, 96, 'product_images/6765d8a7-468c-4b43-82bc-cf419ecaf05f.jpeg', '2025-04-07 12:29:48', '2025-04-07 12:29:48'),
(102, 97, 'product_images/56b503d1-70b5-4d5d-9794-de82b99cad59.jpeg', '2025-04-07 12:33:34', '2025-04-07 12:33:34'),
(103, 97, 'product_images/282437c3-7b53-4bbd-971c-8de85891d252.jpeg', '2025-04-07 12:33:34', '2025-04-07 12:33:34'),
(104, 98, 'product_images/ebcf94f0-70b8-4cee-84a3-b83355ff771d.jpeg', '2025-04-07 12:34:49', '2025-04-07 12:34:49'),
(105, 98, 'product_images/7ce0b69f-6fb7-45c5-a44f-429b93151c0d.jpeg', '2025-04-07 12:34:49', '2025-04-07 12:34:49'),
(106, 99, 'product_images/f9a65c07-32f4-433e-ac84-a87440ef7480.jpeg', '2025-04-07 12:35:52', '2025-04-07 12:35:52'),
(107, 99, 'product_images/86a0dcba-e889-4281-bfcb-e69bf9d464c5.jpeg', '2025-04-07 12:35:52', '2025-04-07 12:35:52'),
(108, 100, 'product_images/cfc3b23a-ff36-4161-b289-316faf0f588d.jpeg', '2025-04-07 12:37:02', '2025-04-07 12:37:02'),
(109, 100, 'product_images/484e19bd-f56d-4a12-a719-9222052ec5d6.jpeg', '2025-04-07 12:37:02', '2025-04-07 12:37:02'),
(110, 101, 'product_images/8109b65f-fb15-4d15-b650-647275a2f812.jpeg', '2025-04-07 12:38:43', '2025-04-07 12:38:43'),
(111, 101, 'product_images/c60ee5a8-2eed-4d85-819c-4c347502d96c.jpeg', '2025-04-07 12:38:43', '2025-04-07 12:38:43'),
(112, 102, 'product_images/7be1fd69-9f57-4270-8835-8e68b258487e.jpeg', '2025-04-07 12:40:57', '2025-04-07 12:40:57'),
(113, 102, 'product_images/fee4bbd5-4e55-4dfc-b968-d9baf1f5bf1f.jpeg', '2025-04-07 12:40:57', '2025-04-07 12:40:57'),
(114, 103, 'product_images/e6cbe1a6-2ea8-477a-bcea-02a9fecb19bb.jpeg', '2025-04-07 12:42:27', '2025-04-07 12:42:27'),
(115, 104, 'product_images/afb3283a-f5a0-47c7-82e2-6b7599e1575b.jpeg', '2025-04-07 12:44:45', '2025-04-07 12:44:45'),
(116, 104, 'product_images/50e05192-7346-4620-ab71-f52c07955f4c.jpeg', '2025-04-07 12:44:45', '2025-04-07 12:44:45'),
(117, 104, 'product_images/0abf5812-f9ac-4104-a064-b6b7446722c3.jpeg', '2025-04-07 12:44:45', '2025-04-07 12:44:45'),
(118, 104, 'product_images/7bb3c969-68fa-401b-a74c-0998bd5bfb6a.jpeg', '2025-04-07 12:44:45', '2025-04-07 12:44:45'),
(119, 105, 'product_images/1301106f-ebd8-4f8b-9f79-1dce21601169.jpeg', '2025-04-07 12:46:20', '2025-04-07 12:46:20'),
(120, 105, 'product_images/56df101f-0108-4776-b0f7-dd712b147c35.jpeg', '2025-04-07 12:46:20', '2025-04-07 12:46:20'),
(121, 106, 'product_images/a36c0183-57c7-47b8-8e52-fe07917f0aee.jpeg', '2025-04-07 12:48:39', '2025-04-07 12:48:39'),
(122, 106, 'product_images/91e365f1-e45f-4dc2-a53a-56f8a4bb6ddf.jpeg', '2025-04-07 12:48:39', '2025-04-07 12:48:39'),
(123, 107, 'product_images/598f8eec-1749-4b93-b7d3-810cc4095c6f.jpeg', '2025-04-07 12:49:36', '2025-04-07 12:49:36'),
(124, 107, 'product_images/8af5430e-4ced-42f8-8716-fe9538caca56.jpeg', '2025-04-07 12:49:36', '2025-04-07 12:49:36'),
(125, 108, 'product_images/06090050-2461-474f-b4e3-ded4caa33cae.jpeg', '2025-04-07 12:50:45', '2025-04-07 12:50:45'),
(126, 109, 'product_images/b5d74679-1934-4a92-9499-724ad0ecc4ca.jpeg', '2025-04-07 12:52:42', '2025-04-07 12:52:42'),
(127, 109, 'product_images/dda8a83b-10b0-44f0-aa13-c551be27b5e6.jpeg', '2025-04-07 12:52:42', '2025-04-07 12:52:42'),
(128, 65, 'product_images/4ee91b37-fd18-45bd-944a-f8aa6513b853.jpg', '2025-04-07 12:57:10', '2025-04-07 12:57:10'),
(129, 66, 'product_images/4d21640c-4e24-488d-895e-fb6455c7b694.jpg', '2025-04-07 12:59:04', '2025-04-07 12:59:04'),
(130, 66, 'product_images/0b20a740-d59f-40bf-8e04-cedce3e43f4d.jpg', '2025-04-07 12:59:04', '2025-04-07 12:59:04'),
(131, 66, 'product_images/85620ac2-ce57-4e56-99eb-7dfdb5763ce7.jpg', '2025-04-07 12:59:04', '2025-04-07 12:59:04'),
(132, 110, 'product_images/83ae9d09-493c-4a05-85ab-0e1bd1a2b957.jpeg', '2025-04-07 13:00:48', '2025-04-07 13:00:48'),
(133, 110, 'product_images/60c41bb2-0dbe-4374-8a0b-dc8fe23e2926.jpeg', '2025-04-07 13:00:48', '2025-04-07 13:00:48'),
(134, 110, 'product_images/a5e2f319-d8b1-420c-8c37-42656aa899e6.jpeg', '2025-04-07 13:00:48', '2025-04-07 13:00:48'),
(135, 110, 'product_images/b24d6be4-309b-457b-82e3-0d678d1edfd4.jpeg', '2025-04-07 13:00:48', '2025-04-07 13:00:48'),
(136, 111, 'product_images/92328ed7-4b4e-4b13-8b4a-db0d8dfdd28d.jpg', '2025-04-07 13:02:59', '2025-04-07 13:02:59'),
(137, 111, 'product_images/200bface-4e1b-417a-bdef-1701d932fc16.jpg', '2025-04-07 13:02:59', '2025-04-07 13:02:59'),
(138, 111, 'product_images/b5ed108c-0235-470e-aef2-a5f239071ade.jpg', '2025-04-07 13:02:59', '2025-04-07 13:02:59'),
(139, 111, 'product_images/affa13ae-de22-4e9e-8064-6c5a7c3c5f55.jpg', '2025-04-07 13:02:59', '2025-04-07 13:02:59'),
(140, 112, 'product_images/7e4dcda7-b950-4d30-b660-3b72165afde6.png', '2025-04-07 13:04:36', '2025-04-07 13:04:36'),
(141, 112, 'product_images/87c77ef1-f25d-4290-87e5-11fe8471efba.png', '2025-04-07 13:04:36', '2025-04-07 13:04:36'),
(142, 113, 'product_images/33ca0c0d-5fea-40ac-a5f9-9aaa472cce85.jpg', '2025-04-07 13:05:57', '2025-04-07 13:05:57'),
(143, 113, 'product_images/b3297150-3f83-4b48-950b-62ddbf73ce89.jpg', '2025-04-07 13:05:57', '2025-04-07 13:05:57'),
(144, 113, 'product_images/9fdc54a6-f28b-4990-acae-b121b37cd338.jpg', '2025-04-07 13:05:57', '2025-04-07 13:05:57'),
(145, 114, 'product_images/01d6ae8f-f97d-4b6b-9bd1-886549e4aa07.png', '2025-04-07 13:07:08', '2025-04-07 13:07:08'),
(146, 114, 'product_images/2518f0a7-b683-4727-845f-cb99f679fe44.png', '2025-04-07 13:07:08', '2025-04-07 13:07:08'),
(147, 115, 'product_images/b675363a-8863-49b4-be35-d50159b1a084.jpg', '2025-04-07 13:08:29', '2025-04-07 13:08:29'),
(148, 115, 'product_images/9511133b-6541-43d5-bbc1-7d4e0fcf754e.jpg', '2025-04-07 13:08:29', '2025-04-07 13:08:29'),
(149, 115, 'product_images/f860b087-d85d-479f-9127-077902fe698c.jpg', '2025-04-07 13:08:29', '2025-04-07 13:08:29'),
(150, 116, 'product_images/90a5866c-e0e5-4a70-b0c2-e3f2a1d8fa0e.jpg', '2025-04-07 13:09:58', '2025-04-07 13:09:58'),
(151, 116, 'product_images/57be1385-5642-44b4-9e81-b3160dfc58d3.jpg', '2025-04-07 13:09:58', '2025-04-07 13:09:58'),
(152, 117, 'product_images/363e5ecf-791b-4793-98a1-c5d32425c868.png', '2025-04-07 13:11:07', '2025-04-07 13:11:07'),
(153, 117, 'product_images/d4c370f2-9ca4-404e-84b0-1d348992521c.png', '2025-04-07 13:11:07', '2025-04-07 13:11:07'),
(154, 118, 'product_images/c930b1b7-214a-44cf-a0b8-5f3817dac7f5.jpg', '2025-04-07 13:12:24', '2025-04-07 13:12:24'),
(155, 118, 'product_images/dfe65f34-f7e6-4015-a9c0-7d26ff93f411.jpg', '2025-04-07 13:12:24', '2025-04-07 13:12:24'),
(156, 119, 'product_images/62dee8fe-744b-413c-9f40-ac9802713a68.jpg', '2025-04-07 13:14:25', '2025-04-07 13:14:25'),
(157, 119, 'product_images/a969cdc0-fd71-441b-8cfa-ac32f25537ff.jpg', '2025-04-07 13:14:25', '2025-04-07 13:14:25'),
(158, 120, 'product_images/80cd89b6-0a90-4c16-8bc7-282362d67b9d.png', '2025-04-07 13:15:50', '2025-04-07 13:15:50'),
(159, 120, 'product_images/c78fc400-26b5-4cbf-aae4-4a067a0e1a93.png', '2025-04-07 13:15:50', '2025-04-07 13:15:50'),
(160, 120, 'product_images/72ec0f7d-bb1c-44f2-9ebf-86ef2cb8a0c2.png', '2025-04-07 13:15:50', '2025-04-07 13:15:50'),
(161, 121, 'product_images/6ed4afaa-db49-42b3-9308-a86f7065eff2.png', '2025-04-07 13:16:56', '2025-04-07 13:16:56'),
(162, 121, 'product_images/2ef32413-2e6a-4840-90e2-de23cbbd337f.png', '2025-04-07 13:16:56', '2025-04-07 13:16:56'),
(163, 122, 'product_images/b1b8615c-0a64-45ee-8af7-c0f5e395771e.png', '2025-04-07 13:18:02', '2025-04-07 13:18:02'),
(164, 122, 'product_images/df4836ad-b5f3-4df9-a621-b3a5c0ba3884.png', '2025-04-07 13:18:02', '2025-04-07 13:18:02'),
(165, 123, 'product_images/99a40596-dc88-4a2b-978d-aa690880cf3e.jpg', '2025-04-07 13:19:05', '2025-04-07 13:19:05'),
(166, 124, 'product_images/6222c4f4-5ab8-449d-abd2-28fd336126c0.jpg', '2025-04-07 13:20:17', '2025-04-07 13:20:17'),
(167, 124, 'product_images/6405f3ce-d9c5-41d0-b0b1-aecfe473a403.jpg', '2025-04-07 13:20:17', '2025-04-07 13:20:17'),
(168, 124, 'product_images/7bc13b52-1428-4875-97f9-6157dc82e52c.jpg', '2025-04-07 13:20:17', '2025-04-07 13:20:17'),
(169, 67, 'product_images/2acd0709-93bf-4a16-bbaf-d25174ca8497.png', '2025-04-07 13:21:54', '2025-04-07 13:21:54'),
(170, 67, 'product_images/a1327f63-64ba-4383-bdea-bd26c033933b.png', '2025-04-07 13:21:54', '2025-04-07 13:21:54'),
(171, 68, 'product_images/2bf2cd71-f0f8-4789-ab4d-85d0585b4526.png', '2025-04-07 13:23:07', '2025-04-07 13:23:07'),
(172, 69, 'product_images/31e66bb6-68eb-42f3-8096-3d039498d164.jpg', '2025-04-07 13:25:00', '2025-04-07 13:25:00'),
(173, 69, 'product_images/137de947-1c60-46f5-ac1e-69f760a0873b.jpg', '2025-04-07 13:25:00', '2025-04-07 13:25:00'),
(174, 69, 'product_images/1c58e102-24d0-413a-a5f0-186995524be8.jpg', '2025-04-07 13:25:00', '2025-04-07 13:25:00'),
(175, 70, 'product_images/a5d822ee-c2d1-4c66-a7a4-89df8006ea93.png', '2025-04-07 13:26:09', '2025-04-07 13:26:09'),
(176, 70, 'product_images/96cd65b5-7936-4063-ad96-9924cf9aeea9.png', '2025-04-07 13:26:09', '2025-04-07 13:26:09'),
(177, 71, 'product_images/aee5ec8a-349c-46f5-9b17-8bdb30ed09d8.jpg', '2025-04-07 13:27:21', '2025-04-07 13:27:21'),
(178, 71, 'product_images/22bc0e1e-56c3-4bf7-b7b8-0355d03784fb.jpg', '2025-04-07 13:27:21', '2025-04-07 13:27:21'),
(179, 71, 'product_images/c009e2fd-cd09-4ec1-afdc-01346b11fa65.jpg', '2025-04-07 13:27:21', '2025-04-07 13:27:21'),
(180, 72, 'product_images/ca9578ae-6b1e-4733-ac07-829fe788417c.jpg', '2025-04-07 13:28:23', '2025-04-07 13:28:23'),
(181, 72, 'product_images/1cf3eef4-ba39-4f94-ad07-f6fee49f202b.jpg', '2025-04-07 13:28:23', '2025-04-07 13:28:23'),
(189, 73, 'product_images/2611c1b3-1b40-4729-9c28-62aaee9159e5.jpg', '2025-04-07 13:30:36', '2025-04-07 13:30:36'),
(190, 73, 'product_images/a1522a7a-b684-43f0-bd99-32f26b42f95b.jpg', '2025-04-07 13:30:36', '2025-04-07 13:30:36'),
(191, 73, 'product_images/8c675491-6697-40c8-92a4-1965561e4e8c.jpg', '2025-04-07 13:30:36', '2025-04-07 13:30:36'),
(192, 73, 'product_images/1a4e970e-a96e-4f65-8f83-e52874357f8e.jpg', '2025-04-07 13:30:36', '2025-04-07 13:30:36'),
(193, 73, 'product_images/86153ba2-2d0f-41f1-8391-bd6b8520f148.jpg', '2025-04-07 13:30:36', '2025-04-07 13:30:36'),
(194, 74, 'product_images/b175a49a-b272-45a3-99d9-07bcd0258cf5.jpg', '2025-04-07 13:31:38', '2025-04-07 13:31:38'),
(195, 74, 'product_images/b911814d-30bc-45d4-822d-178f7c98121c.jpg', '2025-04-07 13:31:38', '2025-04-07 13:31:38'),
(196, 75, 'product_images/241dfe66-f969-4d24-93f2-1451d5f82d88.png', '2025-04-07 13:32:31', '2025-04-07 13:32:31'),
(197, 76, 'product_images/8cebcf58-2cbc-4eeb-a0f4-a98e16802ca5.jpeg', '2025-04-09 01:13:30', '2025-04-09 01:13:30'),
(198, 76, 'product_images/5ee7532d-7fa4-4cf2-b195-dfd807ed5caf.jpeg', '2025-04-09 01:13:30', '2025-04-09 01:13:30'),
(199, 76, 'product_images/0d864c71-2edf-401f-a2cc-c74028d69508.jpeg', '2025-04-09 01:13:30', '2025-04-09 01:13:30'),
(200, 76, 'product_images/69dcfd6b-c8e9-4d4c-a79b-d4491089303d.jpeg', '2025-04-09 01:13:30', '2025-04-09 01:13:30'),
(201, 77, 'product_images/5923dd93-7d68-4382-a8fc-753a3a0fd471.jpeg', '2025-04-09 01:15:55', '2025-04-09 01:15:55'),
(202, 77, 'product_images/1ea535f0-5ebc-4a84-a2ee-51bd048bccc1.jpeg', '2025-04-09 01:15:55', '2025-04-09 01:15:55'),
(203, 77, 'product_images/a70c4a2e-7e83-4473-a7a2-e8c6dd70e478.jpeg', '2025-04-09 01:15:55', '2025-04-09 01:15:55'),
(204, 77, 'product_images/762ec8cd-0139-42e1-b2da-c2f1127a2c83.jpeg', '2025-04-09 01:15:55', '2025-04-09 01:15:55'),
(205, 78, 'product_images/7e9dddcc-daa8-4a37-be10-1bfa43aeb7da.jpeg', '2025-04-09 01:17:03', '2025-04-09 01:17:03'),
(206, 78, 'product_images/a79020c8-f83e-46f0-8425-dc0ac99b5087.jpeg', '2025-04-09 01:17:03', '2025-04-09 01:17:03'),
(207, 79, 'product_images/2760c8a7-fd71-41d1-b445-8b3f0b555fcb.jpeg', '2025-04-09 01:19:48', '2025-04-09 01:19:48'),
(208, 79, 'product_images/747ced6e-98cc-44c5-b4a6-cab5dc146a65.jpeg', '2025-04-09 01:19:48', '2025-04-09 01:19:48'),
(209, 79, 'product_images/ee6da2a6-a364-441f-a5f6-8de4dbbdef69.jpeg', '2025-04-09 01:19:48', '2025-04-09 01:19:48'),
(210, 80, 'product_images/7f5eca6a-a9e0-4c62-b27e-088b1964bacf.jpg', '2025-04-09 01:23:21', '2025-04-09 01:23:21'),
(211, 80, 'product_images/b63b44d6-4e32-4c8b-a863-4b9ea37120c1.jpg', '2025-04-09 01:23:21', '2025-04-09 01:23:21'),
(212, 80, 'product_images/ce1fd6b1-7079-4ac1-a2dd-49d4c260e37d.jpg', '2025-04-09 01:23:21', '2025-04-09 01:23:21'),
(213, 125, 'product_images/8da41a8b-ef43-467d-8905-54741228ac20.jpeg', '2025-04-23 10:47:23', '2025-04-23 10:47:23'),
(214, 126, 'product_images/38b96f33-0b7a-4539-8796-87786fe16c0f.jpeg', '2025-04-23 10:59:59', '2025-04-23 10:59:59'),
(215, 126, 'product_images/04102252-b106-402a-b09e-245197becf76.jpeg', '2025-04-23 10:59:59', '2025-04-23 10:59:59'),
(216, 127, 'product_images/90289697-5928-4bf3-bf11-15442abbdc75.jpeg', '2025-04-23 11:02:46', '2025-04-23 11:02:46'),
(217, 127, 'product_images/bcb5f61c-fb1e-42f9-ba5a-b5a027ab4945.jpeg', '2025-04-23 11:02:46', '2025-04-23 11:02:46'),
(218, 128, 'product_images/d938d98e-28ef-4786-b51c-b38a9a6aac51.jpeg', '2025-04-23 11:04:08', '2025-04-23 11:04:08'),
(219, 129, 'product_images/0af0c31d-d77d-4993-a755-63cfe64d7bce.jpeg', '2025-04-23 11:05:44', '2025-04-23 11:05:44'),
(220, 129, 'product_images/8431d599-01f6-46b0-acbc-7bb332cceb1c.jpeg', '2025-04-23 11:05:44', '2025-04-23 11:05:44'),
(221, 130, 'product_images/20263100-4a72-4f4d-8cbc-e371ea5c9a78.jpeg', '2025-04-23 11:06:54', '2025-04-23 11:06:54'),
(222, 130, 'product_images/3aab7856-6428-4905-8e56-2e90644d851c.jpeg', '2025-04-23 11:06:54', '2025-04-23 11:06:54'),
(223, 131, 'product_images/5b3b0564-a5dc-46e2-9ae9-7512453a65f0.jpeg', '2025-04-23 11:07:50', '2025-04-23 11:07:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 121, 4, 'Tốt', '2025-04-10 10:49:39', '2025-04-10 10:49:39'),
(2, 5, 1, 5, 'Tư vấn nhiệt tình!', '2025-04-17 00:18:19', '2025-04-17 00:18:19'),
(3, 6, 1, 4, '10 điểm', '2025-04-25 10:15:39', '2025-04-25 10:15:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'admin', '2025-03-25 09:00:44', '2025-03-25 09:00:44'),
(3, 'staff', '2025-03-25 09:00:44', '2025-03-25 09:00:44'),
(4, 'customer', '2025-03-25 09:00:44', '2025-03-25 09:00:44');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `address`, `avatar`, `email`, `email_verified_at`, `password`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '0123456789', '123 Admin Street', 'avatars/T46g8xix1HQ6RrKlFl2IIQaPJwanwKEsGKKwanGH.png', 'admin@gmail.com', '2025-03-25 09:02:57', '$2y$10$8wNGADOU/GlXMUH328JGRuvD.3eQnfKGkP1eOOz5J3.uMov9JKiii', 1, NULL, '2025-03-25 09:02:57', '2025-04-24 12:17:00'),
(5, 'Khoa', '03942363264', 'Long Xuyên - An Giang', 'avatars/Bnbg0B3jY8kyyoze2ZzcTFggikO5gXKir27cdwyp.jpg', 'khoalxag@gmail.com', NULL, '$2y$10$SA1bTRzqOYsjSFYTs6w5.eXwzsRAWZDid.pd6G4UaoIytPbEi8gtq', 4, NULL, '2025-04-11 11:20:41', '2025-04-22 19:27:09'),
(6, 'Vy', '0987654321', 'Long Xuyên - An Giang', 'avatars/1MbQnlTo15akfjFifAB0ybk5mg4JNQpmFR1jdt1S.jpg', 'nttv18123@gmail.com', NULL, '$2y$10$YoxQEnNU8mBjQR7SsA2cBeTIKdS1NuqTvQ6bZlGpOerY/wYj9acIe', 4, NULL, '2025-04-13 11:50:36', '2025-04-25 10:16:33'),
(8, 'Staff', '0123456789', 'Long Xuyên - An Giang', NULL, 'staff@gmail.com', NULL, '$2y$10$TcdhNS/7Cjerz5EslKozZOCJ9M0s0m4c230FgEkVED75pfAeWrvsy', 3, NULL, '2025-04-24 01:52:11', '2025-04-24 01:52:11');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `banners_name_slug_unique` (`name_slug`);

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_name_unique` (`name`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Chỉ mục cho bảng `category_brand`
--
ALTER TABLE `category_brand`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_brand_categories_id_foreign` (`categories_id`),
  ADD KEY `category_brand_brands_id_foreign` (`brands_id`);

--
-- Chỉ mục cho bảng `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_users_id_foreign` (`users_id`),
  ADD KEY `orders_order_statuses_id_foreign` (`order_statuses_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_details_orders_id_foreign` (`orders_id`),
  ADD KEY `order_details_products_id_foreign` (`products_id`);

--
-- Chỉ mục cho bảng `order_statuses`
--
ALTER TABLE `order_statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_statuses_name_unique` (`name`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_categories_id_foreign` (`categories_id`),
  ADD KEY `products_brands_id_foreign` (`brands_id`);

--
-- Chỉ mục cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `category_brand`
--
ALTER TABLE `category_brand`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `order_statuses`
--
ALTER TABLE `order_statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=224;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `category_brand`
--
ALTER TABLE `category_brand`
  ADD CONSTRAINT `category_brand_brands_id_foreign` FOREIGN KEY (`brands_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_brand_categories_id_foreign` FOREIGN KEY (`categories_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_order_statuses_id_foreign` FOREIGN KEY (`order_statuses_id`) REFERENCES `order_statuses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_orders_id_foreign` FOREIGN KEY (`orders_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_products_id_foreign` FOREIGN KEY (`products_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brands_id_foreign` FOREIGN KEY (`brands_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_categories_id_foreign` FOREIGN KEY (`categories_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
