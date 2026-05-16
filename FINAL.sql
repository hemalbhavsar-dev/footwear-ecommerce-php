-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2025 at 06:13 AM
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
-- Database: `project24`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price_at_addition` decimal(10,2) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `size` int(11) NOT NULL,
  `color` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`) VALUES
(5, 'MEN'),
(6, 'WOMEN'),
(7, 'KIDS'),
(9, 'UNISEX');

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(20) NOT NULL,
  `subject` varchar(30) NOT NULL,
  `message` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`id`, `name`, `email`, `subject`, `message`) VALUES
(1, 'Bhavsar Hemal Rajendrakumar', 'bhemal69@gmail.com', '', 'Jbkqjbloqjwblqjwfffffffffffffffffffffffffffffffffffffffffffff'),
(2, 'Bhavsar Hemal Rajendrakumar', 'bhemal69@gmail.com', '', 'Jbkqjbloqjwblqjwfffffffffffffffffffffffffffffffffffffffffffff'),
(3, 'Bhavsar Hemal Rajendrakumar', 'kaniksh79@gmail.com', '', 'qwdjqhoudoquwdoqwu');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_status` enum('pending','shipped','delivered','cancelled','returned') DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_method` varchar(100) DEFAULT NULL,
  `payment_status` enum('pending','successfull','failed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_status`, `total_amount`, `shipping_address`, `shipping_method`, `payment_status`, `created_at`) VALUES
(8, 8, 'cancelled', 0.00, '2', NULL, 'pending', '2025-01-30 15:49:17'),
(9, 8, 'cancelled', 4295.00, 'JAY MATAJI SOC, Ahmedabad', NULL, 'pending', '2025-01-30 16:28:46'),
(10, 8, 'shipped', 0.00, 'Ahmedabad\r\n', NULL, 'pending', '2025-01-30 16:43:48'),
(11, 10, 'cancelled', 17798.00, 'A', NULL, 'pending', '2025-01-30 17:02:19'),
(12, 10, 'cancelled', 7990.00, '1', NULL, 'pending', '2025-01-30 17:06:45'),
(13, 10, 'shipped', 19498.00, '1', NULL, 'pending', '2025-01-30 17:17:39'),
(14, 10, 'shipped', 2449.00, '1', NULL, 'pending', '2025-01-30 17:52:56'),
(15, 10, 'shipped', 3141.00, '55', NULL, '', '2025-01-30 17:55:56'),
(16, 0, 'shipped', 19498.00, '1', NULL, 'successfull', '2025-01-31 04:21:19'),
(21, 0, 'shipped', 0.00, 'KHAMBHAT', NULL, 'successfull', '2025-01-31 04:31:56'),
(22, 10, 'shipped', 8899.00, 'Khambhat', NULL, 'successfull', '2025-01-31 05:06:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price_purchase` decimal(10,2) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price_purchase`, `size`, `color`) VALUES
(7, 8, 2, 1, 10599.00, '6', 'Black'),
(8, 9, 19, 1, 8899.00, '6', 'Blue'),
(9, 9, 3, 1, 4295.00, '9', 'Red'),
(10, 10, 3, 1, 4295.00, '9', 'Red'),
(11, 11, 18, 1, 8899.00, '6', 'Pink'),
(12, 11, 19, 1, 8899.00, '6', 'Blue'),
(13, 12, 3, 1, 4295.00, '9', 'Red'),
(14, 12, 17, 1, 3695.00, '9', 'Blue'),
(15, 13, 2, 1, 10599.00, '7', 'Black'),
(16, 13, 18, 1, 8899.00, '7', 'Pink'),
(23, 21, 11, 1, 2449.00, '7', 'Black'),
(24, 22, 18, 1, 8899.00, '7', 'Pink');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('successful','failed','pending') DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `payment_method`, `payment_status`, `payment_date`, `amount`, `transaction_id`) VALUES
(1, 8, 'cod', 'successful', '2025-01-30 15:34:17', 10599.00, NULL),
(2, 9, 'cod', 'successful', '2025-01-30 16:28:46', 13194.00, NULL),
(3, 10, 'cod', 'successful', '2025-01-30 16:43:48', 4295.00, NULL),
(4, 11, 'cod', 'pending', '2025-01-30 17:02:19', 17798.00, NULL),
(5, 12, 'cod', 'pending', '2025-01-30 17:06:45', 7990.00, NULL),
(6, 13, 'cod', 'successful', '2025-01-30 17:17:39', 19498.00, NULL),
(7, 14, 'cod', 'successful', '2025-01-30 17:52:56', 2449.00, NULL),
(8, 15, 'cod', 'successful', '2025-01-30 17:55:56', 3141.00, NULL),
(9, 16, 'cod', 'successful', '2025-01-31 04:21:19', 19498.00, NULL),
(13, 21, 'cod', 'successful', '2025-01-31 04:31:56', 2449.00, NULL),
(14, 22, 'cod', 'successful', '2025-01-31 05:06:58', 8899.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(30) NOT NULL,
  `product_description` longtext NOT NULL,
  `product_brand` varchar(30) NOT NULL,
  `product_price` float NOT NULL,
  `product_color` varchar(30) NOT NULL,
  `product_type` varchar(10) NOT NULL,
  `av_colors` varchar(30) NOT NULL,
  `product_size` longtext NOT NULL,
  `product_image` longtext NOT NULL,
  `product_stock` int(11) NOT NULL,
  `extra_images` longtext NOT NULL,
  `category_id` int(11) NOT NULL,
  `display_page` varchar(50) NOT NULL DEFAULT 'homepage'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_description`, `product_brand`, `product_price`, `product_color`, `product_type`, `av_colors`, `product_size`, `product_image`, `product_stock`, `extra_images`, `category_id`, `display_page`) VALUES
(1, 'Nike Killshot 2 Leather', 'Inspired by the original tennis shoe, the Killshot 2 updates the classic design with a variety of textured leathers for a fresh look. From soft suedes to smooth leathers with the perfect sheen, it\\\'s court-side attitude with a modern touch. To prove you\\\'re on top, the dark gum rubber sole adds the cherry on the bottom.', 'NIKE', 8595, 'Black', 'SNEAKERS', 'Black,Red', '6', '67946e4aa61cc_p1-1.png', 3, '67960d2a59104.png,67960d2a597fc.png,67960d2a59b93.png,67960d2a59f49.png', 5, 'homepage'),
(2, 'Adidas SAMBA OG', 'Adidas Premium Sneaker', 'Adidas', 10599, 'Black', 'SNEAKERS', 'Blue', '6,7', 'SambaBlack1.jpeg', 1, '6794e5762f9ce.jpeg,6794e5763004a.jpeg,6794e5763044b.jpeg', 5, 'homepage'),
(3, 'Nike Downshifter 13', 'Whether you\\\\\\\'re starting your running journey or an expert eager to switch up your pace, the Downshifter 13 is down for the ride. With a revamped upper, cushioning and durability, it helps you find that extra gear or take that first stride towards chasing down your goals.', 'Nike', 4295, 'Red', 'SPORTS', '', '7,8,9,10', '679475738bdb0.png', 5, '6794771092d76.png,6794771093447.png,67947710939aa.png,6794771093ee9.png,679477109436b.png,67947710947de.png,6794771094ba3.png', 5, 'homepage'),
(4, 'Nike Mens Revolution 7', 'This product is made with at least 20% recycled content by weight. We loaded the Revolution 7 with the sort of soft cushioning and support that might change your running world. Stylish as ever, comfortable when the rubber meets the road and performance-driven for your desired pace, it\\\\\\\'s an evolution of a fan favourite that offers a soft, smooth ride.', 'Nike', 3141, 'Black', 'SPORTS', 'Blue', '7,8,9', 'nike_revolution_black.jpg', 3, '6794945b10136.jpg,6794945b1071b.jpeg,6794945b10c51.png,6794945b1117c.png,6794945b116f9.jpeg,6794945b11cc4.png', 5, 'Hidden'),
(11, 'Bata Red Label Formal Shoes', 'Introducing sophistication and refinement with Bata Red Label\\\'s formal oxford-style shoes. Crafted from luxurious full-grain leather, they boast a textured finish that adds depth to their classic design. Perfect for formal occasions or professional settings, these black lace-ups are sure to make a statement wherever you go. Article Number : 8346080', 'jqdwqj', 2449, 'Black', 'FORMAL', '', '7,8,9', '6794965bda22c.jpeg', 3, '679496ff3b617.jpeg,679496ff3bc4c.jpeg,679496ff3c13c.jpeg,679496ff3c58f.jpeg,679496ff3ca02.jpeg', 5, 'homepage'),
(13, 'OFF LIMITS Memphis Low Top', 'This product is made with at least 20% recycled content by weight. We loaded the OFF Limits with the sort of soft cushioning and support that might change your sneakers world. Stylish as ever, comfortable when the rubber meets the road and performance-driven for your desired pace, it\\\'s an evolution of a fan favourite that offers a soft, smooth ride.', 'n', 4499, 'Beige', 'SNEAKERS', '', '6', '6794988762ccb.jpg', 3, '67949887632a1.jpg,67949887637da.jpg,6794988763ef0.jpg,67949887643a0.jpg,6794988764840.jpg', 5, 'homepage'),
(17, 'Nike Mens Revolution 7', 'NIKE REVOLUTION 7-BLACK/OFF NOIR-FB2207-005-7UK\r\n', 'Nike', 3695, 'Blue', 'SPORTS', 'Black', '7,8,9,10', '679499ad9acb0.jpg', 5, '679499ad9b303.jpg,679499ad9b81e.jpg,679499ad9bc56.jpg,679499ad9c03e.jpg,679499ad9c5d7.jpg', 5, 'New Arrivals'),
(18, 'U.S. POLO ASSN. Nyra', 'US POLO ASSN.', 'U.S. POLO ASSN.', 8899, 'Pink', 'SNEAKERS', 'Blue', '6,7', '679ba7316918c.jpg', 2, '679ba7316976b.jpg,679ba73169bf0.jpg,679ba73169fb5.jpg,679ba7316a297.jpg,679ba7316e75a.jpg,679ba7316ee54.jpg', 6, 'Both'),
(19, 'U.S. POLO ASSN. Nyra', 'U.S. POLO ASSN.', 'U.S. POLO ASSN.', 8899, 'Blue', 'SNEAKERS', 'Pink', '6,7', '679ba88d86616.jpg', 2, '679ba88d86bbb.jpg,679ba88d8710a.jpg,679ba88d874c9.jpg,679ba88d8779b.jpg,679ba88d87cf7.jpg,679ba88d88006.jpg,679ba88d882fc.jpg', 6, 'Hidden');

-- --------------------------------------------------------

--
-- Table structure for table `product_type`
--

CREATE TABLE `product_type` (
  `product_type_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_type`
--

INSERT INTO `product_type` (`product_type_id`, `name`, `category_id`) VALUES
(1, 'SNEAKERS', 5),
(2, 'SNEAKERS', 6),
(3, 'SNEAKERS', 7),
(4, 'SNEAKERS', 9),
(5, 'SPORTS', 5),
(6, 'SPORTS', 6),
(7, 'SPORTS', 7),
(8, 'SPORTS', 9),
(9, 'FORMAL', 5),
(10, 'FORMAL', 6),
(11, 'FORMAL', 7),
(12, 'FORMAL', 9);

-- --------------------------------------------------------

--
-- Table structure for table `refunds`
--

CREATE TABLE `refunds` (
  `refund_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `refund_reason` text DEFAULT NULL,
  `refund_status` enum('requested','approved','rejected') DEFAULT 'requested',
  `refund_amount` decimal(10,2) NOT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `return_product`
--

CREATE TABLE `return_product` (
  `return_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `return_reason` text DEFAULT NULL,
  `return_status` enum('requested','approved','rejected') DEFAULT 'requested',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL,
  `return_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `return_product`
--

INSERT INTO `return_product` (`return_id`, `order_id`, `product_id`, `return_reason`, `return_status`, `request_date`, `user_id`, `return_date`) VALUES
(1, 8, 2, NULL, 'approved', '2025-01-30 16:03:04', 8, '2025-01-30'),
(2, 8, 2, NULL, 'approved', '2025-01-30 16:03:08', 8, '2025-01-30'),
(3, 9, 19, NULL, 'approved', '2025-01-30 16:29:41', 8, '2025-01-30'),
(4, 10, 3, NULL, 'approved', '2025-01-30 16:44:49', 8, '2025-01-30'),
(5, 10, 3, NULL, 'approved', '2025-01-30 16:47:49', 8, '2025-01-30'),
(6, 10, 3, NULL, 'approved', '2025-01-30 16:59:46', 8, '2025-01-30'),
(7, 13, 2, NULL, 'rejected', '2025-01-30 17:38:24', 10, '2025-01-30'),
(8, 21, 11, NULL, 'approved', '2025-01-31 04:34:17', 0, '2025-01-31');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `review_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `product_id`, `user_id`, `customer_name`, `rating`, `review_text`, `created_at`) VALUES
(1, 1, 8, 'Hemal Bhavsar', 5, 'qq', '2025-01-31 04:53:53'),
(2, 1, 10, 'Hemal Bhavsar', 5, 'qq', '2025-01-31 04:55:34'),
(3, 1, 10, 'Hemal Bhavsar', 2, 'Fair Product', '2025-01-31 05:06:31'),
(4, 3, 11, 'Sumit', 4, 'Good ', '2025-01-31 05:12:43');

-- --------------------------------------------------------

--
-- Table structure for table `shipping`
--

CREATE TABLE `shipping` (
  `shipping_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `shipping_method` varchar(100) DEFAULT NULL,
  `shipping_status` enum('pending','shipped','delivered','returned') DEFAULT 'pending',
  `shipping_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_date` date DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `shipping_cost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipping`
--

INSERT INTO `shipping` (`shipping_id`, `order_id`, `shipping_method`, `shipping_status`, `shipping_date`, `delivery_date`, `shipping_address`, `shipping_cost`) VALUES
(1, 8, 'cod', 'shipped', '2025-01-30 15:34:17', NULL, '2', 0.00),
(2, 9, 'cod', 'shipped', '2025-01-30 16:28:46', NULL, 'JAY MATAJI SOC, Ahmedabad', 0.00),
(3, 10, 'cod', 'shipped', '2025-01-30 16:43:48', NULL, 'Ahmedabad\r\n', 0.00),
(4, 11, 'cod', 'pending', '2025-01-30 17:02:19', NULL, 'A', 0.00),
(5, 12, 'cod', 'pending', '2025-01-30 17:06:45', NULL, '1', 0.00),
(6, 13, 'cod', 'shipped', '2025-01-30 17:17:39', NULL, '1', 0.00),
(7, 14, 'cod', 'shipped', '2025-01-30 17:52:56', NULL, '1', 0.00),
(8, 15, 'cod', 'shipped', '2025-01-30 17:55:56', NULL, '55', 0.00),
(9, 16, 'cod', 'shipped', '2025-01-31 04:21:19', NULL, '1', 0.00),
(13, 21, 'cod', 'shipped', '2025-01-31 04:31:56', NULL, 'KHAMBHAT', 0.00),
(14, 22, 'cod', 'shipped', '2025-01-31 05:06:58', NULL, 'Khambhat', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `shopping_cart`
--

CREATE TABLE `shopping_cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `user_type` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password`, `phone_number`, `address`, `city`, `state`, `postal_code`, `country`, `user_type`) VALUES
(1, 'Amit', 'Parmar', 'amit@gmail.com', '$2y$10$Ev6FIsVZd3HClQH1o0Ox9umOUZrPVN1UkAWlghgLIuisz7TqdBu6S', '8141063363', 'Nadiad', 'Anand', NULL, NULL, NULL, 'user'),
(4, 'Hemal', 'Bhavsar', 'hemalbhavsar713@gmail.com', '$2y$10$saPk6WGQfeZWgH7rKpTL8Os5qVL3R/RCTM1Jy.jcjBj51c2XdrQhC', '9664831277', 'Shivpark Society', 'Ahmedabad', NULL, NULL, NULL, 'admin'),
(8, 'Kaniksh', 'Bhavsar', 'kaniksh79@gmail.com', '$2y$10$MzTqxUZlRgxYYJS7JwtsiOFrwftIyToGvZdpN8dqj.KugRnL74Um2', '7984276575', 'Hariyan Chowkdi', 'Khambhat', NULL, NULL, 'user', 'user'),
(10, 'Niyati', 'Patel', 'niyuptl241@gmail.com', '$2y$10$nTDpt2I3h5SEibB8EwU0jOMqRlipsqivKx0hwzPlZfMimbxrvc9sa', '8155998032', 'Shivpark Society, Isanpur, 380001', 'AHMEDABAD', NULL, NULL, 'user\r\n', 'user'),
(11, 'Sumit', 'Khalasi', 'sumit@gmail.com', '$2y$10$8mH4U4mx1cI0KfQV3iUN6.SYnhSInSU3RZcu/xpvoEMXFTsWu.u1G', '9714685754', 'Khambhat', 'Khambhat', NULL, NULL, NULL, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_type`
--
ALTER TABLE `product_type`
  ADD PRIMARY KEY (`product_type_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `refunds`
--
ALTER TABLE `refunds`
  ADD PRIMARY KEY (`refund_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `return_product`
--
ALTER TABLE `return_product`
  ADD PRIMARY KEY (`return_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `shipping`
--
ALTER TABLE `shipping`
  ADD PRIMARY KEY (`shipping_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `product_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `refunds`
--
ALTER TABLE `refunds`
  MODIFY `refund_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `return_product`
--
ALTER TABLE `return_product`
  MODIFY `return_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `shipping`
--
ALTER TABLE `shipping`
  MODIFY `shipping_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_type`
--
ALTER TABLE `product_type`
  ADD CONSTRAINT `product_type_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
