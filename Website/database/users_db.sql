-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 04, 2025 at 03:14 PM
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
-- Database: `users_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `daily_menu`
--

CREATE TABLE `daily_menu` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `menu_date` date NOT NULL,
  `menu_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_menu`
--

INSERT INTO `daily_menu` (`id`, `product_id`, `menu_date`, `menu_text`) VALUES
(13, 1, '2025-07-03', ''),
(14, 2, '2025-07-03', ''),
(15, 3, '2025-07-03', ''),
(16, 4, '2025-07-03', ''),
(21, 1, '2025-07-04', ''),
(22, 2, '2025-07-04', ''),
(23, 3, '2025-07-04', ''),
(24, 7, '2025-07-04', '');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`) VALUES
(1, 'White Bread', 'Fresh bread, baked daily, with authentic homemade taste.', 5.00, 'white-bread.jpg'),
(2, 'Pretzel', 'Golden pretzels with sesame or poppy seeds, perfect for any time of day.', 2.00, 'pretzel.jpg'),
(3, 'Whole Wheat Bun', 'Fluffy buns made from whole wheat flour, ideal for healthy sandwiches.', 3.00, 'wole-weat-bun.jpg'),
(4, 'Brown Bread', 'Traditional brown bread, rich in flavor and perfect for any meal.', 3.99, 'Brown-bread.jpg'),
(7, 'Rye Bread', 'Organic rye bread. No added yeast, wholegrain.', 2.45, 'rye_bread.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `review_text` text NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `review_text`, `rating`, `created_at`, `username`) VALUES
(7, 1, 2, 'test', 4, '2025-05-25 01:23:46', '2'),
(8, 2, 2, 'TESST3', 4, '2025-05-25 01:30:46', '2'),
(9, 3, 2, 'TEST4', 5, '2025-05-25 01:30:51', '2'),
(10, 1, 2, '2', 5, '2025-05-25 01:31:03', '2'),
(11, 1, 2, '5', 5, '2025-05-25 01:31:07', '2'),
(12, 1, 2, '8', 5, '2025-05-25 01:31:10', '2'),
(13, 1, 2, '23', 2, '2025-05-25 01:31:38', '2'),
(14, 2, 2, 'test7', 5, '2025-05-25 10:44:08', '2'),
(15, 2, 2, 'test mada', 4, '2025-05-26 11:22:18', '2'),
(16, 3, 2, 'test', 5, '2025-06-06 09:23:46', '2'),
(17, 3, 0, 'I hate this product, Arseani', 1, '2025-06-06 09:29:05', NULL),
(18, 2, 0, 'cezar', 5, '2025-06-06 09:52:46', NULL),
(19, 1, 0, 'test', 3, '2025-06-06 10:02:05', 'cezar1337@gmail.com'),
(20, 2, 0, 'TEST1', 3, '2025-06-06 10:03:12', ''),
(21, 1, 0, 'cezar11', 2, '2025-06-06 10:05:00', 'Cezarusername Gabriel'),
(22, 3, 0, 'test123', 3, '2025-06-06 10:05:37', 'Cezar Gabriel'),
(24, 3, 0, 'Very good, love it!', 5, '2025-06-20 14:37:32', 'Cezar_User test'),
(25, 1, 0, 'Cezar test', 4, '2025-06-20 14:43:30', 'Cezar_User test'),
(26, 1, 0, 'Cezar 3 TEST', 5, '2025-06-20 14:44:04', 'Cezar Gabriel'),
(27, 1, 0, 'Cezar Test ', 5, '2025-07-03 10:32:04', 'Cezar Gabriel'),
(28, 3, 0, 'Cezar Test 3 ', 5, '2025-07-03 10:32:25', 'Cezar Gabriel'),
(29, 2, 0, 'Test la Pretzel', 5, '2025-07-03 10:32:51', 'Cezar Gabriel'),
(30, 2, 0, 'Test pentru Ionut', 5, '2025-07-03 10:34:29', 'Cezar Gabriel'),
(31, 1, 0, 'Test pentru Mada', 4, '2025-07-03 17:56:18', 'Cezar Gabriel'),
(32, 1, 0, 'I love it, best product <3 ', 5, '2025-07-04 12:19:50', 'MadalinaV Stefania'),
(33, 1, 0, 'Best price.', 5, '2025-07-04 12:58:33', 'Gabriel Vasile');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `age` int(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `age`, `password`, `role`) VALUES
(7, 'test', 'Cezar_User', 'test', 'cezar_user@gmail.com', 11, '$2y$10$cVTdleMU9LzS0NMcFNGcMukC9rzGMT87TNkoy7TS6KanIjzl6D.NK', 'user'),
(8, 'test', 'Cezar_Admin', 'test', '1', 1, '$2y$10$8vPy/Wjvml5JWm1I.4.vHO4QJFYkCc1UBNmepMtFxTidxRFUKYO2y', 'admin'),
(9, '2', 'cezar', 'cezar', 'cezar_user', 12, '$2y$10$.4csf9.ye6AaYh9pqMTcXOktwZ/VKvMcrLK3TLRqbeiqMZA1SMrUG', 'user'),
(10, 'cezar1337', 'Ionut', 'Gabriel', 'cezar1337@gmail.com', 21, '$2y$10$QuITfHCCPaiKx.tRyzjHje0NCaCjl8ize.7chlNdcdc7/5iQYsaie', 'user'),
(11, 'madasql', 'MadalinaV', 'Stefania', 'mada@gmail.com', 27, '$2y$10$tHjniPDNjEmHz45H9k/dW.8sPx/jF2dsc60aXWN7Y4SsXufjFNgSG', 'user'),
(12, 'madasql', 'Madalina', 'Vasile', 'mada_admin@gmail.com', 27, '$2y$10$nQqouiSTQe7y1d.hglFXLujqP4EmP0QkW51L8gSN08SBBRcdgb0uq', 'admin'),
(13, 'Cezar123', 'Gabriel', 'Vasile', 'cezar_vasile@gmail.com', 24, '$2y$10$HbV2HtAn7/negw7V6k1N..2ZnXDtsdUwf0Anque59Lsh1Npfy6VGi', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daily_menu`
--
ALTER TABLE `daily_menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `daily_menu_ibfk_1` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daily_menu`
--
ALTER TABLE `daily_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `daily_menu`
--
ALTER TABLE `daily_menu`
  ADD CONSTRAINT `daily_menu_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
