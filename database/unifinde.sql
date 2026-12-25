-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 25, 2026 at 05:31 AM
-- Server version: 5.7.24
-- PHP Version: 8.3.1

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
  `source_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lost',
  `original_lost_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `special_sign` text COLLATE utf8mb4_unicode_ci,
  `item_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `place_lost` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `claimed_by_user_id` int(11) DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `archived_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `found_items`
--

CREATE TABLE `found_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `finder_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_found` date DEFAULT NULL,
  `place_found` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `found_items`
--

INSERT INTO `found_items` (`id`, `user_id`, `finder_name`, `phone_number`, `category`, `item_name`, `description`, `item_photo`, `date_found`, `place_found`, `created_at`) VALUES
(1, 5, 'Naol Garomsa', 'wer', 'Student ID', 'Student ID Card', 'datamansa', 'asset/upload/1798110768_IMG_20230410_084224_84.jpg', '2026-12-26', 'Student Dormitory', '2026-12-24 11:12:48');

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `special_sign` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `place_lost` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lost_items`
--

INSERT INTO `lost_items` (`id`, `user_id`, `student_name`, `student_id`, `category`, `phone_number`, `item_name`, `special_sign`, `item_photo`, `date_lost`, `place_lost`, `created_at`) VALUES
(8, 8, 'wege sami', 'WCU 17D9767', 'PC', '0943995464', 'pc', 'new', NULL, NULL, NULL, '2026-12-21 10:22:34'),
(10, 9, 'guste stayew', '4234423', 'Student ID', 'wer', 'Student ID Card', 'white', NULL, '2027-01-01', 'Student Dormitory', '2026-12-23 17:38:53');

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
(8, 'wege', 'sami', 'weso', '$2y$10$uWmDvM4KXlk08F6GGjjUZOoJTgUJsg5QflMeq7qiIlWKyQOzgG8kO', 'user', '2026-12-21 10:21:58', 'wege@gmail.com'),
(9, 'guste', 'stayew', 'beha', '$2y$10$C4RESyvT8NN89LAUb5Y3buFTsTNG7x4AwFK3SxYzdDAt8ITVsSdWW', 'user', '2026-12-23 17:36:59', 'guste@gmail.com');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
  ADD CONSTRAINT `fk_found_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD CONSTRAINT `fk_lost_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
