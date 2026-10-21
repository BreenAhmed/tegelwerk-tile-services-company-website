-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 11, 2026 at 12:10 AM
-- Server version: 11.8.9-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u100517965_tegelwerk_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$luSg3dZX3VuKlvt7qYFl8.j.qX//WeN3z6vC6p3H6TMs5h.E.hBYy', 'admin@tegelwerk.com', 'admin', '2025-08-24 01:45:29', '2025-08-24 01:45:29');

-- --------------------------------------------------------

--
-- Table structure for table `work_pictures`
--

CREATE TABLE `work_pictures` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(500) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_pictures`
--

INSERT INTO `work_pictures` (`id`, `title`, `description`, `image_path`, `category`, `created_at`, `updated_at`) VALUES
(10, '1', '1', 'uploads/68cf3a0d242ea.jpeg', 'Custom', '2025-08-31 21:50:35', '2025-09-20 23:34:37'),
(11, '2', '2', 'uploads/68cf3a1e479d6.jpeg', 'Custom', '2025-08-31 21:50:49', '2025-09-20 23:34:54'),
(12, '3', '3', 'uploads/68cf3a2b9f0f3.jpeg', 'Custom', '2025-08-31 21:51:35', '2025-09-20 23:35:07'),
(13, '4', '4', 'uploads/68cf3a3758a73.jpeg', 'Custom', '2025-08-31 21:51:45', '2025-09-20 23:35:19'),
(14, '5', '5', 'uploads/68cf3a45b9255.jpeg', 'Custom', '2025-08-31 21:51:56', '2025-09-20 23:35:33'),
(15, '6', '6', 'uploads/68cf3a65e8a24.jpeg', 'Custom', '2025-08-31 21:52:41', '2025-09-20 23:36:05'),
(16, '7', '7', 'uploads/68cf3a7363090.jpeg', 'Custom', '2025-08-31 21:52:50', '2025-09-20 23:36:19'),
(17, '8', '8', 'uploads/68cf3a7d6bc9c.jpeg', 'Custom', '2025-08-31 21:52:58', '2025-09-20 23:36:29'),
(18, '9', '9', 'uploads/68cf3a88cfe73.jpeg', 'Custom', '2025-08-31 21:53:10', '2025-09-20 23:36:40'),
(19, '10', '10', 'uploads/68cf3a99587fe.jpeg', 'Custom', '2025-08-31 21:53:22', '2025-09-20 23:36:57'),
(20, '11', '11', 'uploads/68cf3aa6d927b.jpeg', 'Custom', '2025-08-31 21:53:33', '2025-09-20 23:37:10'),
(21, '12', '12', 'uploads/68cf3adc70da9.jpeg', 'Custom', '2025-08-31 21:53:58', '2025-09-20 23:38:04'),
(23, '13', '13', 'uploads/68cf3afa65c55.jpeg', 'Custom', '2025-08-31 21:56:53', '2025-09-20 23:38:34'),
(24, '14', '14', 'uploads/68cf3b09b304d.jpeg', 'Custom', '2025-08-31 21:57:27', '2025-09-20 23:38:49'),
(25, '15', '15', 'uploads/68cf3b166b074.jpeg', 'Custom', '2025-08-31 21:57:39', '2025-09-20 23:39:02'),
(26, '16', '16', 'uploads/68cf3b234cd99.jpeg', 'Custom', '2025-08-31 21:57:50', '2025-09-20 23:39:15'),
(27, '17', '17', 'uploads/68cf3b2f60ada.jpeg', 'Custom', '2025-08-31 21:58:00', '2025-09-20 23:39:27'),
(28, '18', '18', 'uploads/68cf3b5389d72.jpeg', 'Custom', '2025-08-31 21:58:13', '2025-09-20 23:40:03'),
(29, '19', '19', 'uploads/68cf3b6731780.jpeg', 'Custom', '2025-08-31 21:58:26', '2025-09-20 23:40:23'),
(30, '20', '20', 'uploads/68cf3b76ac543.jpeg', 'Custom', '2025-08-31 21:58:38', '2025-09-20 23:40:38'),
(31, '21', '21', 'uploads/68cf3b88e8012.jpeg', 'Custom', '2025-08-31 21:58:49', '2025-09-20 23:40:56'),
(32, '22', '22', 'uploads/68cf3b990fd28.jpeg', 'Custom', '2025-08-31 21:59:01', '2025-09-20 23:41:13'),
(33, '23', '23', 'uploads/68cf3ba7be215.jpeg', 'Custom', '2025-08-31 21:59:12', '2025-09-20 23:41:27'),
(34, '24', '24', 'uploads/68cf3bb927818.jpeg', 'Custom', '2025-09-20 23:41:45', '2025-09-20 23:41:45'),
(35, '25', '25', 'uploads/68cf3bc7a6883.jpeg', 'Custom', '2025-09-20 23:41:59', '2025-09-20 23:41:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `work_pictures`
--
ALTER TABLE `work_pictures`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `work_pictures`
--
ALTER TABLE `work_pictures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
