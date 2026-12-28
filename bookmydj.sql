-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 10:32 AM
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
-- Database: `bookmydj`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(11) NOT NULL,
  `a_name` varchar(1000) NOT NULL,
  `a_email` varchar(1000) NOT NULL,
  `a_password` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `a_name`, `a_email`, `a_password`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$qn3VHV3ORrXkgTRBQFd6ferFNWi7m3jY0omFBoiPyiFU7hFrBUphm');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `b_id` int(22) NOT NULL,
  `u_id` int(22) NOT NULL,
  `e_id` int(22) DEFAULT NULL,
  `p_id` int(22) DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` varchar(255) NOT NULL,
  `advance_amount` int(22) NOT NULL,
  `total_amount` int(200) NOT NULL,
  `b_status` varchar(255) NOT NULL,
  `b_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`b_id`, `u_id`, `e_id`, `p_id`, `event_date`, `event_time`, `advance_amount`, `total_amount`, `b_status`, `b_date`) VALUES
(1, 1, 3, 0, '2026-05-04', 'Day', 0, 2300, 'cancelled', '2026-05-04'),
(2, 1, 3, 0, '2026-05-03', 'Day', 0, 2300, 'completed', '2026-05-04'),
(3, 1, 3, 0, '2026-05-04', 'Night', 920, 2300, 'completed', '2026-05-04'),
(4, 1, 3, 1, '2026-05-04', 'Night', 300, 1000, 'completed', '2026-05-04'),
(5, 1, 3, 2, '2026-05-04', 'Night', 240, 800, 'completed', '2026-05-04'),
(6, 1, 3, 4, '2026-05-04', 'Night', 300, 1000, 'completed', '2026-05-04');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `c_id` int(22) NOT NULL,
  `u_name` varchar(222) NOT NULL,
  `u_email` varchar(222) NOT NULL,
  `u_phone` bigint(10) NOT NULL,
  `c_text` text NOT NULL,
  `c_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`c_id`, `u_name`, `u_email`, `u_phone`, `c_text`, `c_date`) VALUES
(1, 'user user', 'user@gmail.com', 7654321237, 'ggdhhfw', '2026-05-04');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `e_id` int(22) NOT NULL,
  `e_name` varchar(255) NOT NULL,
  `e_price` int(222) NOT NULL,
  `e_caption` varchar(255) NOT NULL,
  `e_pic` varchar(255) NOT NULL,
  `e_status` varchar(255) NOT NULL,
  `e_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`e_id`, `e_name`, `e_price`, `e_caption`, `e_pic`, `e_status`, `e_date`) VALUES
(1, 'Mehendi Ceremony', 4000, 'dfjdsfjkjsdfjbwf', 'pic5.jpg', 'Active', '2026-04-21'),
(3, 'Engagement ceremony ', 2300, 'msandkjdnf', 'pic4.jpg', 'Active', '2026-04-21'),
(4, 'Marriage ', 5500, 'nbahjb', 'pic3.jpg', 'Active', '2026-04-21');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(22) NOT NULL,
  `b_id` int(22) NOT NULL,
  `u_id` int(22) NOT NULL,
  `rating` int(222) NOT NULL,
  `feedback` text NOT NULL,
  `f_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `b_id`, `u_id`, `rating`, `feedback`, `f_date`) VALUES
(1, 2, 1, 4, 'good', '2026-05-04'),
(2, 3, 1, 4, 'fghj', '2026-05-04');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `py_id` int(22) NOT NULL,
  `u_id` int(22) NOT NULL,
  `b_id` int(22) NOT NULL,
  `p_id` int(22) DEFAULT NULL,
  `amount` int(222) NOT NULL,
  `advance_amount` int(200) NOT NULL,
  `transaction_id` varchar(222) NOT NULL,
  `py_status` varchar(222) NOT NULL,
  `py_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`py_id`, `u_id`, `b_id`, `p_id`, `amount`, `advance_amount`, `transaction_id`, `py_status`, `py_date`) VALUES
(1, 1, 2, 0, 2300, 920, '67876543245678', 'paid', '2026-05-04'),
(2, 1, 3, 0, 2300, 920, '56789087654356', 'paid', '2026-05-04'),
(3, 1, 4, NULL, 1000, 300, '89765434567890', 'paid', '2026-05-04'),
(4, 1, 5, NULL, 800, 240, '79876546789087', 'paid', '2026-05-04'),
(5, 1, 6, NULL, 1000, 300, '99876546789098', 'paid', '2026-05-04');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `p_id` int(22) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_caption` varchar(255) NOT NULL,
  `p_price` int(222) NOT NULL,
  `p_pic` varchar(255) NOT NULL,
  `p_status` varchar(255) NOT NULL,
  `p_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`p_id`, `p_name`, `p_caption`, `p_price`, `p_pic`, `p_status`, `p_date`) VALUES
(1, 'Speaker', 'hbfhjdsbfbfhjmklsdmdss', 1000, 'pic7.jpg', 'available', '2026-04-22'),
(2, 'Mic', 'kjsdfjkjfkj', 800, 'pic6.jpg', 'available', '2026-04-22'),
(4, 'test', 'cshkjhfkj', 1000, 'pic3.jpg', 'available', '2026-05-04'),
(5, 'test2', 'sxghkj', 1200, 'pic7.jpg', 'available', '2026-05-04');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `u_id` int(11) NOT NULL,
  `u_name` varchar(1000) NOT NULL,
  `u_email` varchar(1000) NOT NULL,
  `u_password` varchar(1000) NOT NULL,
  `u_phone` bigint(10) NOT NULL,
  `u_address` varchar(255) NOT NULL,
  `u_pic` varchar(255) NOT NULL,
  `u_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`u_id`, `u_name`, `u_email`, `u_password`, `u_phone`, `u_address`, `u_pic`, `u_status`) VALUES
(1, 'user ', 'user@gmail.com', '$2y$10$L8H.tfETNPFqWd3H6O2kYOneFDrlHn1AZ46wYshnFyKwuUsK4dfo2', 8973397397, 'mangalore', 'uploads/6.jpg', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`b_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`e_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`py_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`u_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `b_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `c_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `e_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `py_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `p_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `u_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
