-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 18, 2025 at 09:34 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `health_voting_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(2, 'admin', '$2y$10$V5XPxDe7MZPo2H6P.OOtqeBZCJlpe63umpQtQc4WwC2uDT3kC.eja');

-- --------------------------------------------------------

--
-- Table structure for table `areas`
--

CREATE TABLE `areas` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `areas`
--

INSERT INTO `areas` (`id`, `name`) VALUES
(4, 'add'),
(3, 'Chicago'),
(2, 'Los Angeles'),
(5, 'new'),
(1, 'New York');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(3, 'Medical Equipment'),
(1, 'Medicines'),
(2, 'Supplements'),
(4, 'Therapies'),
(5, 'Wellness Products');

-- --------------------------------------------------------

--
-- Table structure for table `councils`
--

CREATE TABLE `councils` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `councils`
--

INSERT INTO `councils` (`id`, `name`, `contact`, `email`, `password`) VALUES
(1, 'johns', NULL, 'john@john.com', '$2y$10$SekhQ453IU5imAirDBcPnORxf/F.Ftj8XGvc2swYk/Fw4QEAM13Ra'),
(5, 'council', '0300000000', 'council@council.com', '$2y$10$gT52ZVgM5a1ZkVnXf8uwoO8JziM5OeLwkTUbXrTdwvjRuGS.UY9HG');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `sme_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `area_id` int(11) DEFAULT NULL,
  `certifications` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1,
  `is_available` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `sme_id`, `name`, `category_id`, `description`, `price`, `area_id`, `certifications`, `image`, `created_at`, `is_active`, `is_available`) VALUES
(6, 2, 'vinegar', 1, 'Vinegar is a sour liquid, typically made by fermenting alcoholic liquids like wine or cider, used as a condiment or preservative, and contains acetic acid', '100.00', 3, 'lorem ipsum', '0', '2025-03-19 16:08:54', 1, 0),
(7, 2, 'd3', 2, 'lorem', '100.00', 2, 'etc', 'img_67de8975919264.49919373.jpeg', '2025-03-22 09:34:03', 0, 1),
(9, 2, 'prod', 3, 'hdhhdh', '100.00', 3, NULL, 'img_67fe71da18bd45.78261062.jpeg', '2025-04-15 14:48:58', 1, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `ranked_products`
-- (See below for the actual view)
--
CREATE TABLE `ranked_products` (
`product_id` int(11)
,`product_name` varchar(255)
,`price` decimal(10,2)
,`area_name` varchar(255)
,`total_votes` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `smes`
--

CREATE TABLE `smes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1,
  `area_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `smes`
--

INSERT INTO `smes` (`id`, `name`, `email`, `password`, `created_at`, `is_active`, `area_id`) VALUES
(2, 'HealthCos', 'healthco@gmail.com', '$2y$10$VVFfpeCI7GshzcN7VOKfr./HwM7c/aYd7gPHIncFTFXo3b1p4mWZK', '2025-03-19 16:08:06', 1, 3),
(3, 'abc', 'john@john.com', '$2y$10$ONau4PitFpV0UL5Ywbd9XOkIOl1oxmdK06C1VtwH.P7AxD0m3JI8a', '2025-03-22 14:21:16', 1, 3),
(4, 'sme', 'sme@sme.com', '$2y$10$HzZGl6B3KT9ho4KhrMQ8duASi5x4XSNAkjutbvfQGss.tx5kot/Qe', '2025-04-15 14:35:46', 1, 3);

-- --------------------------------------------------------

--
-- Stand-in structure for view `top_voted_areas`
-- (See below for the actual view)
--
CREATE TABLE `top_voted_areas` (
`area_id` int(11)
,`area_name` varchar(255)
,`total_votes` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `area_id` int(11) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_active`, `area_id`, `password`, `created_at`) VALUES
(7, 'smith', 'smith@smith.com', 0, 3, '$2y$10$5xdigoz2Sbu8REgOxk.KheMHSfK7cmmeo9DkcI1f.WEcLo7nuN5pO', '2025-03-20 09:43:42'),
(8, 'john', 'john@john.com', 1, 3, '$2y$10$SekhQ453IU5imAirDBcPnORxf/F.Ftj8XGvc2swYk/Fw4QEAM13Ra', '2025-03-22 10:06:33');

-- --------------------------------------------------------

--
-- Table structure for table `user_area`
--

CREATE TABLE `user_area` (
  `user_id` int(11) NOT NULL,
  `area_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `vote` enum('Yes','No') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `user_id`, `product_id`, `vote`, `created_at`) VALUES
(4, 7, 6, 'Yes', '2025-03-20 10:00:23');

-- --------------------------------------------------------

--
-- Structure for view `ranked_products`
--
DROP TABLE IF EXISTS `ranked_products`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `ranked_products`  AS SELECT `p`.`id` AS `product_id`, `p`.`name` AS `product_name`, `p`.`price` AS `price`, `h`.`name` AS `area_name`, count(`v`.`id`) AS `total_votes` 
FROM ((`products` `p` left join `votes` `v` on(`p`.`id` = `v`.`product_id`)) 
left join `areas` `h` on(`p`.`area_id` = `h`.`id`)) 
WHERE `p`.`is_available` = 1 
GROUP BY `p`.`id`, `p`.`name`, `p`.`price`, `h`.`name` 
ORDER BY count(`v`.`id`) DESC  ;

-- --------------------------------------------------------

--
-- Structure for view `top_voted_areas`
--
DROP TABLE IF EXISTS `top_voted_areas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `top_voted_areas`  AS SELECT `a`.`id` AS `area_id`, `a`.`name` AS `area_name`, count(`v`.`id`) AS `total_votes` 
FROM ((`votes` `v` join `products` `p` on(`v`.`product_id` = `p`.`id`)) 
join `areas` `a` on(`p`.`area_id` = `a`.`id`)) 
GROUP BY `a`.`id`, `a`.`name` 
ORDER BY count(`v`.`id`) DESC 
LIMIT 0, 55  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `councils`
--
ALTER TABLE `councils`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sme_id` (`sme_id`),
  ADD KEY `area_id` (`area_id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `smes`
--
ALTER TABLE `smes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_area_id` (`area_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `area_id` (`area_id`);

--
-- Indexes for table `user_area`
--
ALTER TABLE `user_area`
  ADD KEY `user_id` (`user_id`),
  ADD KEY `area_id` (`area_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `areas`
--
ALTER TABLE `areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `councils`
--
ALTER TABLE `councils`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `smes`
--
ALTER TABLE `smes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`sme_id`) REFERENCES `smes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `smes`
--
ALTER TABLE `smes`
  ADD CONSTRAINT `fk_area_id` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_area`
--
ALTER TABLE `user_area`
  ADD CONSTRAINT `user_area_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_area_ibfk_2` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;