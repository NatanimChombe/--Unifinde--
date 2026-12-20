-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 20, 2026 at 05:08 PM
-- Server version: 5.7.24
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `unifinde`
--

-- --------------------------------------------------------

--
-- Table structure for table `accepted_items`
--

CREATE TABLE `accepted_items` (
  `id` int(11) NOT NULL,
  `original_lost_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `special_sign` text COLLATE utf8mb4_unicode_ci,
  `item_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `place_lost` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `archived_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accepted_items`
--

INSERT INTO `accepted_items` (`id`, `original_lost_id`, `user_id`, `student_name`, `phone_number`, `item_name`, `special_sign`, `item_photo`, `date_lost`, `place_lost`, `archived_at`) VALUES
(6, 9, 9, 'barkot tadese', '0987756432', 'PC', 'serial no: 1232nd', NULL, '2026-12-18', 'Engineering and technology', '2026-12-18 16:13:50'),
(7, 10, 9, 'barkot tadese', '0987756432', 'PC', 'grtjj', 'asset/upload/1797614014_images.png', NULL, 'Engineering and technology', '2026-12-18 17:15:16'),
(8, 8, 9, 'barkot tadese', '0987756432', 'Meal Card', 'Students id ', 'asset/upload/1797558178_cheese.jfif', '2026-12-18', NULL, '2026-12-18 17:15:23');

-- --------------------------------------------------------

--
-- Table structure for table `found_items`
--

CREATE TABLE `found_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `finder_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_found` date DEFAULT NULL,
  `place_found` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `finder_claimed` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `special_sign` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `place_lost` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `owner_claimed` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mname` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lname` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `email` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fname`, `mname`, `lname`, `password`, `role`, `created_at`, `email`) VALUES
(4, 'natan', 'Chombe', 'Manaye', '$2y$10$mhPYDDF5wum1wuiKZ04teeM1YI/UxNWG9s0UFTU08fVKhUpt6gpVO', 'admin', '2026-11-19 07:02:55', 'nati@gmail.com'),
(5, 'Naol', 'Garomsa', 'Serbesa', '$2y$10$pjqnrU6DscazDW1P9WG4zePSWrvDgS35hcemz/Jb4SRPEg1985H6G', 'user', '2026-11-19 08:26:20', 'naol@gmail.com'),
(6, 'mnase', 'Mengesha', 'Mecheta', '$2y$10$5/1NtXw5JPrNk8qEZznTz.rg7H/Y4z2ZBRfwdzcBiIHCHzCIc/CCy', 'user', '2026-11-19 09:16:25', 'mino@gmail.com'),
(7, 'Ayenew', 'Agrani', 'Ehs', '$2y$10$3zX02LJ8gKlfTUaf0bfcsufDAy.J.AA/PZCXnJU1sgMsBLBmA4Yju', 'user', '2026-11-19 12:11:54', 'aye@gmail.com'),
(8, 'aye', 'agr', 'aa', '$2y$12$5ffA/0Rk.T/aQeMhPhA1iuBb0iHTctTT7A.F9.URVWKIgYw15m5zG', 'user', '2026-12-17 16:19:36', 'aye@gmail.com'),
(9, 'barkot', 'tadese', 'barTades', '$2y$12$La0qHPlJz5MiLHSDaA1cy.K0CQs77oMKXCnEQubuvd4Sw7mKL6VBC', 'user', '2026-12-18 01:40:53', 'barkot@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accepted_items`
--
ALTER TABLE `accepted_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `found_items`
--
ALTER TABLE `found_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_found_user` (`user_id`);

--
-- Indexes for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_lost_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accepted_items`
--
ALTER TABLE `accepted_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `found_items`
--
ALTER TABLE `found_items`
  ADD CONSTRAINT `fk_found_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD CONSTRAINT `fk_lost_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
