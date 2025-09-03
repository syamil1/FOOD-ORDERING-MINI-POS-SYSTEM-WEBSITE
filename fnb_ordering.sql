-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2025 at 07:31 PM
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
-- Database: `fnb_ordering`
--

-- --------------------------------------------------------

--
-- Table structure for table `cashiers`
--

CREATE TABLE `cashiers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cashiers`
--

INSERT INTO `cashiers` (`id`, `username`, `password`) VALUES
(1, 'Gou Shen', '$2y$10$Qh640ZeAuCZiBZEZY2Im5eBsCtq7RZJu6wrFb2FvBVDXK1pOCAe4S'),
(2, 'syamil', '$2y$10$etPACerQvtE18xKw93IjG.NUTc3/v27FfpHCsBUsvlLqZEOqP.2tO'),
(3, 'sarah', '$2y$10$JBJWMg9z/Qrxnx/IZ7oi.ebqrCqs18sDRdXu2AwGutoLI9NIBfFui'),
(4, 'TestFitur', '$2y$10$chZRg5J.oaazc13WmtKN9u1BHd0Yo8nRKn25RtITnF.BQpnZ7h9UG');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `name`, `description`, `price`, `image`) VALUES
(6, 'Ceremonial Matcha Coconut Cloud', 'matcha ceremonial + whipped coconu', 45000.00, '../uploads/1-removebg-preview.png'),
(7, 'Espresso Tonic Citrus Burst', 'Simple, tapi unik dan segar', 35000.00, '../uploads/2-removebg-preview.png'),
(8, 'Lavender Butterfly Latte', 'Warna unik, bahan herbal + susu nabati', 40000.00, '../uploads/3-removebg-preview.png'),
(9, 'Strawberry Balsamic Fizz', 'Faktor “surprise” dari balsamic + fruit soda', 38000.00, '../uploads/4-removebg-preview.png'),
(10, 'Pandan Cream Coffee', 'Kopi + twist lokal = nilai jual khas', 40000.00, '../uploads/5-removebg-preview.png'),
(11, 'Golden Turmeric Latte', 'Latte sehat dengan sentuhan kunyit emas', 35000.00, '../uploads/6-removebg-preview.png'),
(12, 'Dirty Banana Mocha', 'Penuh topping, creamy, cocok pencinta dessert drink', 42000.00, '../uploads/7-removebg-preview.png'),
(13, 'Lychee Rose Sparkler', 'Elegan, non-kopi, cantik di foto', 38000.00, '../uploads/8-removebg-preview.png'),
(14, 'Mango Cheese Foam Tea', 'Trendy, cheese foam jadi daya tarik', 40000.00, '../uploads/9-removebg-preview.png'),
(15, 'Matcha Strawberry Marble', 'Marble aesthetic, bahan premium dan layered', 45000.00, '../uploads/10-removebg-preview.png'),
(16, 'Galaxy Rice Bowl', 'Nasi berwarna seperti galaksi (ungu-biru alami dari bunga telang & ubi ungu), disajikan dengan topping modern Asian fusion.', 55000.00, '../uploads/11-removebg-preview.png'),
(17, 'Volcano Mac \'n Rendang', 'Macaroni & cheese leleh dalam roti mangkuk, dengan topping rendang sapi meleleh seperti lava gunung.', 60000.00, '../uploads/22-removebg-preview.png'),
(18, 'Taco Nasi Liwet', 'Perpaduan Meksiko dan Jawa — taco dengan isian nasi liwet dan lauk tradisional.', 48000.00, '../uploads/33-removebg-preview.png'),
(19, 'K-Pop Chicken Waffle', 'Perpaduan chicken & waffle ala Korea dengan saus gochujang manis pedas, cocok untuk pecinta K-culture.', 53000.00, '../uploads/44-removebg-preview.png'),
(20, 'Black Forest Beef Bowl', 'Rice bowl hitam dengan aroma smoky, terinspirasi dari hutan gelap — unik dan misterius.', 58000.00, '../uploads/55-removebg-preview.png'),
(22, 'Matcha Tiramisu', 'Tiramisu klasik dengan sentuhan Jepang, menggunakan ladyfinger yang direndam dalam matcha dan lapisan krim mascarpone yang lembut.', 45000.00, '../uploads/111-removebg-preview.png'),
(23, 'Salted Caramel Panna Cotta', 'Panna cotta lembut dengan lapisan karamel asin di atasnya, memberikan perpaduan rasa manis dan gurih yang menggoda.', 40000.00, '../uploads/222-removebg-preview.png'),
(24, 'Black Sesame Mochi Cheesecake', 'Kombinasi cheesecake lembut dengan mochi kenyal dan aroma kacang hitam panggang, memberikan pengalaman rasa yang unik.', 50000.00, '../uploads/333-removebg-preview.png'),
(25, 'Raspberry Rose Macaron Cake', 'Kue lapis dengan aroma mawar dan isian buttercream, dipadukan dengan rasa asam manis dari raspberry segar.', 56000.00, '../uploads/444-removebg-preview.png');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `table_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `total_price` decimal(50,0) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `table_id`, `user_id`, `customer_name`, `status`, `total_price`, `created_at`) VALUES
(17, 12, 1, 'Gou Shen', 'completed', 0, '2025-05-27 14:11:13'),
(30, 1, 7, 'syamil', '', 0, '2025-05-28 02:21:06'),
(50, 1, 2, 'syamil', '', 0, '2025-05-28 04:41:23'),
(51, 0, NULL, NULL, 'pending', 30000, '2025-05-29 22:34:56'),
(52, 2, 3, NULL, 'completed', 0, '2025-05-29 22:44:24'),
(53, 5, 3, 'sarah', '', 0, '2025-05-30 00:14:43'),
(54, 0, NULL, NULL, 'pending', 121000, '2025-05-30 00:20:52'),
(55, 5, 9, 'TestFitur', 'completed', 0, '2025-05-30 00:26:46'),
(56, 5, 4, 'TestFitur', 'completed', 0, '2025-05-30 00:29:10'),
(57, 0, NULL, NULL, 'completed', 181000, '2025-05-30 00:29:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_id`, `quantity`) VALUES
(70, 53, 6, 2),
(71, 53, 6, 1),
(72, 53, 8, 1),
(73, 53, 9, 1),
(74, 53, 20, 1),
(75, 54, 9, 2),
(76, 54, 6, 1),
(77, 55, 23, 1),
(78, 55, 6, 1),
(79, 55, 6, 1),
(80, 55, 18, 1),
(81, 56, 7, 1),
(82, 56, 8, 1),
(83, 56, 9, 1),
(84, 57, 11, 2),
(85, 57, 25, 1),
(86, 57, 16, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'Gou Shen', '$2y$10$RL5nlsnZBfEMrEFS.eJSR.7tpkNfeeFIMJ/B4b1dYxzczJbgf/Kd6'),
(3, 'Ali', '$2y$10$0ojr9KueJW20HQFxIHZnCOmppoBcvjOGCXHNDI3qonWPvJeFLkLBS'),
(5, 'mister', '$2y$10$LPKaRW.LR8WQvxbCtwzWl.dFDxnA9EzCcAvG8SjIk57UGVLDEjMDi'),
(6, 'admin', '$2y$10$be855EM8YJM.u1832V/NNe688XYClvVxl/18qgow0qnyPyk9d3OcW'),
(7, 'syamil', '$2y$10$WmbVXLdwq2E.TD9/6kBXueq3Jpr49SYl3RsvQltxxkm.0BIKRIoGC'),
(8, 'sarah', '$2y$10$lyXsDoyJNoinu6bSIaMzAuo1PFvi49A9nqp7xOqCUNa/jDND4RnEa'),
(9, 'TestFitur', '$2y$10$oz35ucA4zxpw6rI63uRcHOmEvUprc989.18Ts/pydv0sVVGmNKBRy');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cashiers`
--
ALTER TABLE `cashiers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cashiers`
--
ALTER TABLE `cashiers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
