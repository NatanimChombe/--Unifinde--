-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: sql304.infinityfree.com
-- Generation Time: Dec 29, 2026 at 08:33 AM
-- Server version: 11.8.10-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43776530_unifinde`
--

-- --------------------------------------------------------

--
-- Table structure for table `accepted_items`
--

CREATE TABLE `accepted_items` (
  `id` int(11) NOT NULL,
  `source_type` varchar(20) NOT NULL DEFAULT 'lost',
  `original_lost_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `item_name` varchar(100) DEFAULT NULL,
  `category` varchar(60) DEFAULT NULL,
  `special_sign` text DEFAULT NULL,
  `item_photo` varchar(255) DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `place_lost` varchar(100) DEFAULT NULL,
  `claimed_by_user_id` int(11) DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT current_timestamp(),
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accepted_items`
--

INSERT INTO `accepted_items` (`id`, `source_type`, `original_lost_id`, `user_id`, `student_name`, `phone_number`, `item_name`, `category`, `special_sign`, `item_photo`, `date_lost`, `place_lost`, `claimed_by_user_id`, `accepted_at`, `archived_at`) VALUES
(10, 'lost', 27, 12, '', '', 'Laptop', 'Laptop', 'HP elite book', 'uploads/lost_1798538102_8123.jpg', '2026-12-06', 'Library', 12, '2026-12-29 10:03:51', '2026-12-29 10:03:51'),
(11, 'found', 21, 2, 'Yabsra Eliyas Araya', '0987354829', 'Meal Card', 'Meal Card', 'green colour', '', '2026-12-27', 'Student Dormitory', 2, '2026-12-29 10:16:34', '2026-12-29 10:16:34'),
(12, 'lost', 30, 13, '', '0987756432', 'Meal Card', 'Meal Card', 'it has a blue a color', '', '2019-04-03', 'dormitory', 3, '2026-12-29 13:15:38', '2026-12-29 13:15:38'),
(13, 'found', 22, 13, 'barkot tadesse abebe', '0974321900', 'Meal Card', 'Meal Card', 'it has a blue color.', '', '2019-04-03', 'cafteria', 3, '2026-12-29 13:17:52', '2026-12-29 13:17:52');

-- --------------------------------------------------------

--
-- Table structure for table `found_items`
--

CREATE TABLE `found_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `finder_name` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `category` varchar(60) DEFAULT NULL,
  `item_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `item_photo` varchar(255) DEFAULT NULL,
  `date_found` date DEFAULT NULL,
  `place_found` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `found_items`
--

INSERT INTO `found_items` (`id`, `user_id`, `finder_name`, `phone_number`, `category`, `item_name`, `description`, `item_photo`, `date_found`, `place_found`, `created_at`) VALUES
(16, 8, 'yeabsra Elias', '0942173866', 'Student ID', 'Student ID Card', 'Pink Color', 'asset/upload/1798536144_f2667aca.jpg', '2026-12-15', 'Administration Building', '2026-12-29 09:27:59'),
(17, 10, 'GENZEBE BOJA', '0941408949', 'ATM Card', 'Awash Bank', 'ORANGE COLOUR', 'asset/upload/1798536710_e3aa8b68.png', '2026-12-06', 'Student Dormitory', '2026-12-29 09:37:25'),
(18, 11, 'mekdes bewket', '0945637785', 'PC', 'Laptop', 'HP WHITE COLOUR', 'asset/upload/1798537184_df307849.jpg', '2026-12-24', 'Library', '2026-12-29 09:45:19'),
(19, 11, 'Misganaw teshale', '0920448636', 'ATM Card', 'CBE', 'CBE ATM CARD', 'asset/upload/1798537738_24669efb.jpg', '2026-12-22', 'Playground', '2026-12-29 09:54:33');

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `category` varchar(60) DEFAULT NULL,
  `phone_number` varchar(20) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `special_sign` text NOT NULL,
  `item_photo` varchar(255) DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `place_lost` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lost_items`
--

INSERT INTO `lost_items` (`id`, `user_id`, `student_name`, `student_id`, `category`, `phone_number`, `item_name`, `special_sign`, `item_photo`, `date_lost`, `place_lost`, `created_at`) VALUES
(23, 8, '', '', 'Student ID', '0954174588', 'Student ID Card', 'White ,scratch at the back', 'uploads/lost_1798535821_7577.jpg', '2026-12-21', 'Laboratory', '2026-12-29 09:22:36'),
(24, 10, '', '', 'ATM Card', '0942173866', 'Dashen Bank', 'sharic  card', 'uploads/lost_1798536458_6571.png', '2026-12-07', 'Administration Building', '2026-12-29 09:33:13'),
(25, 10, '', '', 'Meal Card', '0943678745', 'Meal Card', 'blue colour and it is laminated', 'uploads/lost_1798536958_1729.jpg', '2026-12-16', 'Laboratory', '2026-12-29 09:41:33'),
(26, 11, '', '', 'Bank Book', '0934657647', 'Bank Book', 'Nib bank book', 'uploads/lost_1798537385_1748.jpg', '2026-12-15', 'Laboratory', '2026-12-29 09:48:40'),
(28, 9, '', '', NULL, '', 'National ID Card', 'FYADA', '', '2026-12-14', 'Library', '2026-12-29 10:11:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `mname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fname`, `mname`, `lname`, `password`, `role`, `created_at`, `email`) VALUES
(2, 'Yabsra', 'Eliyas', 'Araya', '$2y$12$u1dOGAjwiDqxbZ9io3qwC.7Q5A9qB5P1lGhQQStnGVqhWg0PBMqnS', 'user', '2026-12-25 15:11:25', 'yeab@gmail.com'),
(3, 'Natan', 'Chombe', 'Manaye', '$2y$12$pc0LcpBZy89nT/oiHVsxDOMg2oGgo5exTJqjQyV4rIP9E0E4xWg6C', 'admin', '2026-12-25 15:38:09', 'natan@gmail.com'),
(4, 'afomiya', 'elias', 'araya', '$2y$12$oDZi.zPgJ7txj6ODPUjMSuhJ3IWdse9cDSavNqF9zNkdVL91RKnwC', 'user', '2026-12-26 19:00:03', 'yeabsra@gmail.com'),
(5, 'Ayenew', 'Agrani', 'Aye', '$2y$12$QDiC4jhRl6TYEESyzxX10.pogCfkihpXMhUOnt6WttOnT9aa.k9sG', 'user', '2026-12-28 06:52:04', 'ayenewagrani@gmail.com'),
(6, 'Nebyu', 'Elias', 'Araya', '$2y$12$v1CsxNakD3Pngp3oyyA/8eNVTE2N8DevIQMKiviiTk1EkGmQ.gqeq', 'user', '2026-12-28 07:01:06', 'nebyu@gmail.com'),
(7, 'barkot', 'tadesse', 'abebe', '$2y$12$djlIV38vBg.oRQo17SG.tOXwpHtDp0GDkqEogB5L30pzqiXM8V1s6', 'user', '2026-12-28 16:00:52', 'barkot6677@gmail.com'),
(8, 'mastewal', 'tesfaye', 'takele', '$2y$12$351uX/vGnvQmg6D9opjL..kZojfPNTkwOX2QZhsD9ABfygSBIiUiO', 'user', '2026-12-28 21:33:35', 'mastewal@gmail.com'),
(9, 'habtenesh', 'tlahum', 'felek', '$2y$12$9m1zb7bIWmo45Yab7wetSuje63Q6SajYryyd5mvhLk741s0pDVNea', 'user', '2026-12-29 08:20:54', 'habt@gmail.com'),
(10, 'Bekele', 'Beyene', 'Abebe', '$2y$12$oYy1pl9Krrjy.nk2/0fStODbzJQO6a4D/xWhNRkQcB1pPVSgYRNQq', 'user', '2026-12-29 09:31:28', 'Bekele@gmail.com'),
(11, 'mekdes', 'bewket', 'siyum', '$2y$12$R8jhDLhc9Mzxf/h9CaPNeOPiBuKruNzQH030fS/po9EBuIFUvmysO', 'user', '2026-12-29 09:43:23', 'mekdes@gmail.com'),
(12, 'Almaz', 'gezahegh', 'gezmu', '$2y$12$YVM3/0Ri72kFyUq0AXRNPug/3W33DBUpG5ie/yqizqAJ7WDPnoPnm', 'user', '2026-12-29 09:56:37', 'almaz@gmail.com'),
(13, 'barkot', 'tadesse', 'abebe', '$2y$12$EBVeaJ1x85kp.ljpW/qmq./n4bCXdlLE56TQ01.Vb7.Uikhkgvwce', 'user', '2026-12-29 12:41:04', 'barkot@gmail.com');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
