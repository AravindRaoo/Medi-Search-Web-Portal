-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 15, 2024 at 03:32 AM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medico`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `stock_id` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `h_id` int(11) NOT NULL,
  `name` varchar(128) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `site` varchar(128) DEFAULT NULL,
  `latitude` varchar(25) NOT NULL,
  `longitude` varchar(25) NOT NULL,
  `contact` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`h_id`, `name`, `address`, `site`, `latitude`, `longitude`, `contact`) VALUES
(1, 'Christian Medical College and Hospital', 'Christian Medical College, Ida Scudder Road, Vellore - 632004,Tamil Nadu', 'https://www.cmch-vellore.edu/', '12.924642970888508', '79.13528762363894', '+919498760000'),
(2, 'Naruvi Hospital', 'Chennai - Bengaluru Highway, 72, Collector\'s Office Rd, Vellore - 632004, Tamil Nadu', 'https://www.naruvihospitals.com/', '12.934088633265452', '79.14159356596676', '04166661111'),
(3, 'Govt. Medical College, Trivandrum', 'Medical College Campus, Trivandrum', 'https://tmc.kerala.gov.in', '8.524475104249564', '76.92811023510716', '04712444270'),
(4, 'GG Hospital', 'Medical College, Pattom-Kumarapuram Rd, Murinjapalam, Thiruvananthapuram, Kerala 695011', 'https://gg-hospital.com', '8.516615435842786', '76.93316280861954', '04712779100');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `med_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `salt_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`med_id`, `name`, `salt_id`) VALUES
(1, 'Crocin', 1),
(2, 'Dolo 650', 1),
(3, 'Calpol 500', 1),
(4, 'Disprin', 2),
(5, 'Ecosprin', 2),
(6, 'Delisprin', 2),
(7, 'Advil', 3),
(8, 'Midol', 3),
(9, 'Motrin', 3),
(10, 'Proair RFA', 4),
(11, 'Proventil HFA', 4),
(12, 'Ventolin HFA', 4),
(13, 'Asoprol-AS', 5),
(14, 'Amtas-S', 5),
(15, 'Lopressor', 5),
(16, 'Stirlescent', 6),
(17, 'Naprosyn', 6),
(18, 'Napra-D', 6),
(19, 'Actamin', 7);

-- --------------------------------------------------------

--
-- Table structure for table `med_admin`
--

CREATE TABLE `med_admin` (
  `admin_id` varchar(5) NOT NULL,
  `name` varchar(30) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `med_admin`
--

INSERT INTO `med_admin` (`admin_id`, `name`, `username`, `password`) VALUES
('Rao12', 'Aravind Rao', 'rao12', '123456789');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `stock_id` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `stock_id`, `stock`, `status`, `address`) VALUES
(1, 3, 3, 2, 0, 'kariavattom, Trivandrum'),
(2, 7, 2, 1, 0, 'kariavattom, Trivandrum');

-- --------------------------------------------------------

--
-- Table structure for table `pharm`
--

CREATE TABLE `pharm` (
  `pharm_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `latitude` varchar(30) NOT NULL,
  `longitude` varchar(30) NOT NULL,
  `p_id` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pharm`
--

INSERT INTO `pharm` (`pharm_id`, `name`, `address`, `contact`, `latitude`, `longitude`, `p_id`, `password`, `status`) VALUES
(1, 'Apollo Pharmacy', 'Bus Stop, No.272,Chittoor, Katpadi, Vellore - 632007, Tamil Nadu', '04162244019', '12.927272353003136', '79.13406393603351', 'MedP01', 'med12345', 'Accept'),
(2, 'Om Siva Medicals', '2/2, Illango street, Tharaparvedu, Road, Katpadi, Vellore - 632007, Tamil Nadu', '09994614457', '12.967150409175776', '79.13745885748419', 'MedP02', '12345678', 'Accept'),
(3, 'Shanthi Medicals', 'No. 216, Vellore Road, Vellore Road, K.S.M. Store, Tarapada Vedu, Katpadi, Vellore - 632007, Tamil Nadu', '04162246721', '12.967772663888582', '79.13783955888158', 'MedP03', '123456789', 'Accept');

-- --------------------------------------------------------

--
-- Table structure for table `salt`
--

CREATE TABLE `salt` (
  `salt_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `salt`
--

INSERT INTO `salt` (`salt_id`, `name`) VALUES
(1, 'Paracetamol'),
(2, 'Aspirin'),
(3, 'Ibuprofen'),
(4, 'Albuterol'),
(5, 'Metoprolol'),
(6, 'Naproxen Sodium'),
(7, 'Acetaminophen');

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `stock_id` int(11) NOT NULL,
  `stock` int(11) DEFAULT NULL,
  `rate` float DEFAULT NULL,
  `med_id` int(11) DEFAULT NULL,
  `pharm_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `stock`
--

INSERT INTO `stock` (`stock_id`, `stock`, `rate`, `med_id`, `pharm_id`) VALUES
(1, 15, 21, 1, 1),
(2, 25, 29.5, 2, 1),
(3, 13, 10, 4, 1),
(4, 15, 14.5, 3, 1),
(5, 5, 500, 7, 1),
(6, 3, 105, 12, 1),
(7, 8, 121, 11, 1),
(10, 20, 30, 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fname` varchar(128) DEFAULT NULL,
  `lname` varchar(128) DEFAULT NULL,
  `email` varchar(128) DEFAULT NULL,
  `username` varchar(128) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `password` varchar(128) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fname`, `lname`, `email`, `username`, `dob`, `password`) VALUES
(1, 'Arjun', 'Basandrai', 'arjunbasandrai2004@gmail.com', 'Arjun122', '2004-07-01', '12345'),
(2, 'Test', 'Sample', 'text@sample.com', 'Test', '2015-05-01', '123456'),
(3, 'Aravind S', 'Rao', 'raoaravinds43@gmail.com', 'rao2', '2002-10-06', '1234567'),
(7, 'Adarsh', 'B S', 'adarshbs@gmail.com', 'adarsh01', '2002-06-01', 'adarsh123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `stock_id` (`stock_id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`h_id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`med_id`),
  ADD KEY `salt_id` (`salt_id`);

--
-- Indexes for table `med_admin`
--
ALTER TABLE `med_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `stock_id` (`stock_id`);

--
-- Indexes for table `pharm`
--
ALTER TABLE `pharm`
  ADD PRIMARY KEY (`pharm_id`);

--
-- Indexes for table `salt`
--
ALTER TABLE `salt`
  ADD PRIMARY KEY (`salt_id`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`stock_id`),
  ADD KEY `med_id` (`med_id`),
  ADD KEY `pharm_id` (`pharm_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `h_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `med_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pharm`
--
ALTER TABLE `pharm`
  MODIFY `pharm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `salt`
--
ALTER TABLE `salt`
  MODIFY `salt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`stock_id`) REFERENCES `stock` (`stock_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `medicines_ibfk_1` FOREIGN KEY (`salt_id`) REFERENCES `salt` (`salt_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`stock_id`) REFERENCES `stock` (`stock_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `stock_ibfk_1` FOREIGN KEY (`med_id`) REFERENCES `medicines` (`med_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `stock_ibfk_2` FOREIGN KEY (`pharm_id`) REFERENCES `pharm` (`pharm_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
