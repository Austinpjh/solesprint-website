-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 13, 2025 at 05:37 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `solesprint`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','revise_requested','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `mockup_message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_name`, `customer_email`, `address`, `phone`, `total_amount`, `status`, `mockup_message`, `created_at`, `updated_at`) VALUES
(1, 'W202520342', 'austin pua', 'puaaustin01@gmail.com', '20 petir road, Singapore 123456', '12345678', 269.00, 'confirmed', NULL, '2025-11-11 15:58:01', '2025-11-11 16:44:50'),
(2, 'W202586297', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 259.00, 'revise_requested', 'change', '2025-11-11 16:46:58', '2025-11-11 16:47:22'),
(3, 'W202591620', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 259.00, 'pending', NULL, '2025-11-11 16:47:59', '2025-11-11 16:47:59'),
(4, 'W202549880', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 259.00, 'pending', NULL, '2025-11-11 16:50:20', '2025-11-11 16:50:20'),
(5, 'W202545737', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 666.00, 'pending', NULL, '2025-11-11 16:51:08', '2025-11-11 16:51:08'),
(6, 'W202518687', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 1284.00, 'revise_requested', 'q3', '2025-11-11 16:52:07', '2025-11-11 16:55:22'),
(7, 'W202574690', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 219.00, 'pending', NULL, '2025-11-11 16:59:05', '2025-11-11 16:59:05'),
(8, 'W202551687', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 1204.00, 'pending', NULL, '2025-11-11 17:09:49', '2025-11-11 17:09:49'),
(9, 'W202572385', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 468.00, 'revise_requested', 'hi', '2025-11-12 05:02:14', '2025-11-12 05:02:44'),
(10, 'W202587634', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 219.00, 'pending', NULL, '2025-11-12 06:03:57', '2025-11-12 06:03:57'),
(11, 'W202532110', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 249.00, 'revise_requested', 'testing updates', '2025-11-12 06:10:36', '2025-11-12 06:12:14'),
(12, 'W202565570', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 259.00, 'pending', NULL, '2025-11-12 06:34:17', '2025-11-12 06:34:17'),
(13, 'W202586130', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 269.00, 'pending', NULL, '2025-11-12 07:22:13', '2025-11-12 07:22:13'),
(14, 'W202578361', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 259.00, 'pending', NULL, '2025-11-12 07:33:53', '2025-11-12 07:33:53'),
(15, 'W202594900', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 299.00, 'pending', NULL, '2025-11-12 08:02:08', '2025-11-12 08:02:08'),
(16, 'W202550147', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 269.00, 'pending', NULL, '2025-11-12 08:08:59', '2025-11-12 08:08:59'),
(17, 'W202553397', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 518.00, 'pending', NULL, '2025-11-12 08:37:13', '2025-11-12 08:37:13'),
(18, 'W202571000', 'afasaf asfs', 'sivan789@gmail.com', 'asfasf, asfas, Singapore 423532', '135131512143', 269.00, 'revise_requested', 'kjjn', '2025-11-12 12:24:03', '2025-11-12 12:24:38'),
(19, 'W202515612', 'Pua Austin', 'puaaustin01@gmail.com', '22, Singapore 549423', '811122532', 1424.00, 'pending', NULL, '2025-11-12 12:38:41', '2025-11-12 12:38:41'),
(20, 'W202574830', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 54946', '81112257', 1484.00, 'pending', NULL, '2025-11-12 13:35:06', '2025-11-12 13:35:06'),
(21, 'W202516999', 'wqe dsfd', 'puaaustin01@hsdnkn.com', '22N Flower Road, Singapore 123446', '123445556', 1305.00, 'revise_requested', 'change to adidas shoe', '2025-11-12 13:37:53', '2025-11-12 13:39:46'),
(22, 'W202596673', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 1453.00, 'revise_requested', 'hodjsnc', '2025-11-13 02:06:01', '2025-11-13 02:06:17'),
(23, 'W202544809', 'asdf asd', 'adsf@gmail.com', 'asdfd, Singapore 123454', '82232442', 1732.00, 'pending', NULL, '2025-11-13 05:14:40', '2025-11-13 05:14:40'),
(24, 'W202549575', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 259.00, 'revise_requested', 'efefsd', '2025-11-13 05:15:47', '2025-11-13 05:16:45'),
(25, 'W202546712', 'a p', 'ausrtin@gmail.com', 'aasds, Singapore 123344', '12341234', 1713.00, 'pending', NULL, '2025-11-13 05:41:05', '2025-11-13 05:41:05'),
(26, 'W202594775', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 249.00, 'pending', 'change to white', '2025-11-13 05:41:40', '2025-11-13 05:46:01'),
(27, 'W202570764', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 249.00, 'revise_requested', 'dfsf', '2025-11-13 05:46:41', '2025-11-13 05:47:09'),
(28, 'W202594955', 'Pua Austin', 'puaaustin01@gmail.com', '22N Flower Road, Singapore 549461', '81112257', 1224.00, 'pending', NULL, '2025-11-13 06:29:47', '2025-11-13 06:29:47'),
(29, 'W202529005', 'Austin Pua', 'apua002@e.ntu.edu.sg', '20 Petir Road, Singapore 123265', '82232442', 1214.00, 'pending', NULL, '2025-11-13 06:31:54', '2025-11-13 06:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size_selected` varchar(10) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `size_selected`, `quantity`, `price`) VALUES
(1, 1, 2, '40', 1, 269.00),
(2, 2, 9, '42', 1, 259.00),
(3, 3, 9, '37', 1, 259.00),
(4, 4, 9, '36', 1, 259.00),
(5, 5, 1, '40.5', 1, 219.00),
(6, 5, 7, '36', 1, 229.00),
(7, 5, 6, '40.5', 1, 218.00),
(8, 6, 2, '40', 1, 269.00),
(9, 6, 12, '37', 1, 269.00),
(10, 6, 12, '37.5', 1, 269.00),
(11, 6, 5, '41', 1, 259.00),
(12, 6, 6, '40.5', 1, 218.00),
(13, 7, 1, '40.5', 1, 219.00),
(14, 8, 2, '40.5', 1, 269.00),
(15, 8, 7, '38', 1, 229.00),
(16, 8, 6, '42', 1, 218.00),
(17, 8, 4, '40', 1, 229.00),
(18, 8, 9, '37', 1, 259.00),
(19, 9, 1, '40', 1, 219.00),
(20, 9, 11, '37', 1, 249.00),
(21, 10, 1, '40.5', 1, 219.00),
(22, 11, 11, '41', 1, 249.00),
(23, 12, 9, '41', 1, 259.00),
(24, 13, 2, '46', 1, 269.00),
(25, 14, 9, '42', 1, 259.00),
(26, 15, 3, '40', 1, 299.00),
(27, 16, 2, '40', 1, 269.00),
(28, 17, 2, '40', 1, 269.00),
(29, 17, 11, '37', 1, 249.00),
(30, 18, 2, '40', 1, 269.00),
(31, 19, 11, '41', 1, 249.00),
(32, 19, 7, '37.5', 1, 229.00),
(33, 19, 1, '40', 1, 219.00),
(34, 19, 4, '40', 1, 229.00),
(35, 19, 12, '37', 1, 269.00),
(36, 19, 4, '41', 1, 229.00),
(37, 20, 8, '36', 2, 219.00),
(38, 20, 2, '40', 1, 269.00),
(39, 20, 11, '37.5', 1, 249.00),
(40, 20, 3, '42', 1, 299.00),
(41, 20, 4, '46', 1, 229.00),
(42, 21, 9, '37', 1, 259.00),
(43, 21, 10, '37', 1, 299.00),
(44, 21, 3, '41', 1, 299.00),
(45, 21, 4, '42', 1, 229.00),
(46, 21, 8, '38.5', 1, 219.00),
(47, 22, 9, '36', 1, 259.00),
(48, 22, 8, '36', 1, 219.00),
(49, 22, 7, '37.5', 1, 229.00),
(50, 22, 6, '41', 1, 218.00),
(51, 22, 7, '36', 1, 229.00),
(52, 22, 10, '36', 1, 299.00),
(53, 23, 9, '36', 2, 259.00),
(54, 23, 6, '41', 1, 218.00),
(55, 23, 7, '36', 1, 229.00),
(56, 23, 10, '36', 1, 299.00),
(57, 23, 1, '41', 1, 219.00),
(58, 23, 11, '36', 1, 249.00),
(59, 24, 9, '37', 1, 259.00),
(60, 25, 9, '37', 2, 259.00),
(61, 25, 8, '37', 2, 219.00),
(62, 25, 5, '40.5', 1, 259.00),
(63, 25, 12, '36', 1, 269.00),
(64, 25, 4, '43', 1, 229.00),
(65, 26, 11, '37.5', 1, 249.00),
(66, 27, 11, '37.5', 1, 249.00),
(67, 28, 9, '36', 1, 259.00),
(68, 28, 1, '40.5', 1, 219.00),
(69, 28, 6, '40.5', 1, 218.00),
(70, 28, 3, '41', 1, 299.00),
(71, 28, 4, '41', 1, 229.00),
(72, 29, 4, '41', 1, 229.00),
(73, 29, 2, '40', 1, 269.00),
(74, 29, 7, '36', 1, 229.00),
(75, 29, 6, '41', 1, 218.00),
(76, 29, 12, '38', 1, 269.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `gender` enum('Men','Women','Unisex') NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `size_available` varchar(255) DEFAULT NULL,
  `is_popular` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand`, `category`, `price`, `gender`, `description`, `image_url`, `stock`, `size_available`, `is_popular`, `created_at`) VALUES
(1, 'ASICS Men Novablast 5 - Black / Blue Fade', 'ASICS', 'Running', 219.00, 'Men', 'Max energy return meets featherweight cushioning in this daily trainer staple.', 'images/Product Images/ASICS Men Novablast 5 - Black : Blue Fade/1.png', 40, '40,40.5,41,42,42.5,43,44,44.5,45,46', 1, '2025-11-10 17:17:53'),
(2, 'ASICS Men Gel-Kayano 32 Tokyo - Cream / Edo Purple', 'ASICS', 'Stability', 269.00, 'Men', 'Stability tuned for marathon mileage with a soft yet structured ride.', 'images/Product Images/ASICS Men Gel-Kayano 32 Tokyo - Cream : Edo Purple/1.png', 35, '40,40.5,41,42,42.5,43,44,44.5,45,46', 1, '2025-11-10 17:17:53'),
(3, 'HOKA Men Mach X 3 Wide - Neon Hoka Citrus / Neon Lime', 'HOKA', 'Tempo', 299.00, 'Men', 'Propulsive plate + cushy midsole for race-day speed and daily tempo work.', 'images/Product Images/HOKA Men Mach X 3 Wide- Neon Hoka Citrus : Neon Lime/1.png', 30, '40,40.5,41,42,42.5,43,44,44.5,45,46', 1, '2025-11-10 17:17:53'),
(4, 'HOKA Men Mach 6 - Gravel / Asphalt Grey', 'HOKA', 'Running', 229.00, 'Men', 'Lightweight cushion with a snappy rocker for everyday uptempo runs.', 'images/Product Images/HOKA Men Mach 6- Gravel : Asphalt Grey/1.png', 45, '40,40.5,41,42,42.5,43,44,44.5,45,46', 0, '2025-11-10 17:17:53'),
(5, 'HOKA Men Transport GTX', 'HOKA', 'Outdoor', 259.00, 'Men', 'Waterproof commuter sneaker built for city miles and wet-weather hikes.', 'images/Product Images/HOKA Men Transport GTX/1.png', 28, '40,40.5,41,42,42.5,43,44,44.5,45,46', 0, '2025-11-10 17:17:53'),
(6, 'Saucony Men Hurricane 25 Wide - Lapis / Citron', 'Saucony', 'Stability', 218.00, 'Men', 'Plush PWRRUN+ cushioning with medial support for overpronators.', 'images/Product Images/Saucony Men Hurricane 25 Wide- Lapis : Citron/1.png', 32, '40,40.5,41,42,42.5,43,44,44.5,45,46', 0, '2025-11-10 17:17:53'),
(7, 'Saucony Women Hurricane 25 - White / Frigid', 'Saucony', 'Stability', 229.00, 'Women', 'Cooling mesh upper and max cushion help you cruise long winter runs.', 'images/Product Images/Saucony Men Hurricane 25 - White : Frigid/1.png', 34, '36,37,37.5,38,38.5,39,40,40.5,41,42,42.5', 1, '2025-11-10 17:17:53'),
(8, 'New Balance Women Fresh Foam X 860 V14 Wide - Slate Grey', 'New Balance', 'Stability', 219.00, 'Women', 'Reliable dual-density posting paired with Fresh Foam rebound.', 'images/Product Images/New Balance Men Fresh Foam X 860 V14 Wide- Slate Grey/1.png', 38, '36,37,37.5,38,38.5,39,40,40.5,41,42', 0, '2025-11-10 17:17:53'),
(9, 'New Balance Women Fresh Foam X 1080 V14 Wide - Earth Shadow', 'New Balance', 'Cushion', 259.00, 'Women', 'Premium cruiser with pillowy foam for long, easy miles.', 'images/Product Images/New Balance Men Fresh Foam X 1080 V14 Wide- Earth Shadow/1.png', 42, '36,37,37.5,38,38.5,39,40,40.5,41,42', 1, '2025-11-10 17:17:53'),
(10, 'New Balance Women FuelCell SuperComp Trainer V3 - Grey Matter / Mint Flash', 'New Balance', 'Tempo', 299.00, 'Women', 'High-stack FuelCell foam plus Energy Arc plate for explosive sessions.', 'images/Product Images/New Balance Men FuelCell SuperComp Trainer V3- Grey Matter : Mint Flash/1.png', 26, '36,37,37.5,38,38.5,39,40,40.5,41,42', 0, '2025-11-10 17:17:53'),
(11, 'On Women Cloudsurfer Next Wide', 'On', 'Running', 249.00, 'Women', 'Re-engineered CloudTec Phase cushioning for smooth, forward transitions.', 'images/Product Images/On Men Cloudsurfer Next Wide/1.png', 24, '36,37,37.5,38,38.5,39,40,40.5,41,42', 1, '2025-11-10 17:17:53'),
(12, 'On Women Cloudsurfer Max', 'On', 'Cushion', 269.00, 'Women', 'Max stack comfort with a wide platform for stable, soft landings.', 'images/Product Images/On Men Cloudsurfer Max/1.png', 20, '36,37,37.5,38,38.5,39,40,40.5,41,42', 0, '2025-11-10 17:17:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_email` (`customer_email`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_gender` (`gender`),
  ADD KEY `idx_products_brand` (`brand`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
