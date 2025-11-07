-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2025 at 11:42 AM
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
-- Database: `solar_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `time_stamp` varchar(255) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `subject`, `message`, `time_stamp`) VALUES
(1, 'Abid', 'abidisback031@gmail.com', 'Hello', 'I am Message', '2025-05-05 03:03:58'),
(2, 'Abid', 'abidisback031@gmail.com', 'Hello', 'I am messages...', '2025-05-05 03:08:45'),
(3, 'Abid', 'abidisback031@gmail.com', 'Hello', 'Hy', '2025-05-05 12:38:07'),
(4, 'Abid', 'abidisback031@gmail.com', 'Message', 'Hello I am user', '2025-05-06 20:41:26');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `units` varchar(255) NOT NULL,
  `plates` varchar(255) NOT NULL,
  `battery` varchar(255) NOT NULL,
  `invertor` varchar(255) NOT NULL,
  `jznumber` varchar(255) NOT NULL,
  `jzusername` varchar(255) NOT NULL,
  `jztid` varchar(255) NOT NULL,
  `time_stamp` varchar(255) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `email`, `type`, `name`, `price`, `units`, `plates`, `battery`, `invertor`, `jznumber`, `jzusername`, `jztid`, `time_stamp`) VALUES
(1, 'abidisback031@gmail.com', 'basic', 'Basic Plans', '210', '210', '5 items', 'not included', 'Small', '', '', '', '2025-05-05 16:04:45'),
(2, 'abidisback031@gmail.com', 'basic', 'Basic Plans', '210', '210', '5 items', 'not included', 'Small', '', '', '', '2025-05-05 16:04:48'),
(3, 'abidisback031@gmail.com', 'standard', 'Standard Plans', '450', '300', '7 items', 'not included', 'Normal', '', '', '', '2025-05-05 16:04:51'),
(4, 'abidisback031@gmail.com', 'basic', 'Basic Plans', '70000', '70000', '5 items', 'not included', 'Small', '', '', '', '2025-05-05 21:08:39'),
(5, 'abidisback031@gmail.com', 'premium', 'Premium Plans', '24242424', '20606060', '10 items', 'not included', 'Big', '03002451521', 'Abid Jutt', '000000000000', '2025-05-05 22:30:45'),
(6, 'abidisback031@gmail.com', 'premium', 'Premium Plans', '517482738', '439860327', '10 items', 'not included', 'Big', '03254196321', 'Abid Hussain', '0325419632103254196321', '2025-05-05 22:45:03'),
(7, 'abidisback031@gmail.com', 'premium', 'Premium Plans', '3000', '2550', '10 items', 'not included', 'Big', '0284255222', 'Abid Hussain', '02842552220284255222', '2025-05-05 22:48:07'),
(8, 'abidisback031@gmail.com', 'premium', 'Premium Plans', '1000', '850', '10 items', 'not included', 'Big', '03002541368', 'Abid Hussain', '09562352525623562', '2025-05-05 23:06:59'),
(9, 'abidisback031@gmail.com', 'standard', 'Standard Plans', '180676807680', '120451205120', '7 items', 'not included', 'Normal', '03002541368', 'Abid Hussain', '0956235252562356252', '2025-05-05 23:11:00'),
(10, 'abidisback031@gmail.com', 'standard', 'Standard Plans', '375', '250', '7 items', 'not included', 'Normal', '0325861254', 'Abid Hussain', '028425522202842552228523', '2025-05-06 20:44:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `verification_code` varchar(255) NOT NULL DEFAULT '000000',
  `time_stamp` varchar(255) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `verification_code`, `time_stamp`) VALUES
(1, 'Abid', 'abidisback031@gmail.com', '$2y$10$P3dpCqxXB6sKYWfb41G5KeCyRpExw1Vkeh2ehQMy1/3eoad/btC1S', '0', '2025-05-05 00:36:23'),
(2, 'Abid', 'ltnmovieofficial@gmail.com', '$2y$10$IGdtxV8Ox027wEkl67YwRe/91cDNcyQhX9y3YK6wQdf8utsh4g.vC', '000000', '2025-05-05 00:39:03'),
(3, 'Abid', 'abc@mail.com', '$2y$10$Ufwo4EwnwxqK5BGH/XQbTO18d38il/PZepP76wG.j0iv7lofj7vxK', '360297', '2025-05-05 00:39:13'),
(4, 'abid', 'gujjarhusnain302@gmail.com', '$2y$10$TE13sMkrR8ZGfUrutlxVn.Zeg/M2JQuh6k9rCX9CM4EF2X4l2aJIe', '000000', '2025-05-05 00:41:23'),
(5, 'Abid', 'mrik5726@gmail.com', '$2y$10$ix8bFjo2OsY0D20J5ZHuq.vnMw8oL9gAmAKwhId3BOO7SbnKyTe1S', '000000', '2025-05-05 10:15:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
