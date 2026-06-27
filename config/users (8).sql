-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 24, 2025 at 06:53 PM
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
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `flight_id` int(11) DEFAULT NULL,
  `seat_class` varchar(50) DEFAULT NULL,
  `adults` int(11) DEFAULT 1,
  `children` int(11) DEFAULT 0,
  `price` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Booked',
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `booking_reference` varchar(255) NOT NULL,
  `booking_details` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `flight_id`, `seat_class`, `adults`, `children`, `price`, `total_price`, `status`, `booking_date`, `booking_reference`, `booking_details`) VALUES
(1, 1, 1, 'Economy', 1, 0, 200.00, 200.00, 'Booked', '2024-12-13 12:00:53', '', ''),
(2, 1, 1, 'Economy', 1, 0, 200.00, 200.00, 'Booked', '2024-12-16 13:42:32', '', ''),
(4, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-06 11:37:45', 'REF677bc089043cd', 'Sample booking details for now'),
(5, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-06 11:52:51', 'REF677bc3fe93d2e', 'Sample booking details for now'),
(6, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-10 13:12:09', 'REF67811c9bc5dd7', 'Sample booking details for now'),
(7, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-11 13:58:47', 'REF67827917e7ae0', 'Sample booking details for now'),
(8, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-11 13:59:59', 'REF6782795f66ca5', 'Sample booking details for now'),
(9, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-11 14:01:56', 'REF678279d4e654e', 'Sample booking details for now'),
(10, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-11 14:04:45', 'REF67827a7d4ffb8', 'Sample booking details for now'),
(11, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-11 14:06:55', 'REF67827aff76d49', 'Sample booking details for now'),
(12, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-11 14:13:23', 'REF67827c7576422', 'Sample booking details for now'),
(13, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-13 04:08:23', 'REF678491a61e6e5', 'Sample booking details for now'),
(14, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-16 14:16:09', 'REF67891497a0ef0', 'Sample booking details for now'),
(15, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-16 15:21:31', 'REF678923e903ccb', 'Sample booking details for now'),
(16, 8, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-17 02:58:23', 'REF6789c74f33f66', 'Sample booking details for now'),
(17, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-18 04:38:48', 'REF678b3058dafb3', 'Sample booking details for now'),
(18, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 13:59:16', 'BOOK-6798e2a5cc7bc2.04075401', 'Sample booking details for now'),
(19, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:01:05', 'BOOK-6798e2a5cc7bc2.04075401', 'Sample booking details for now'),
(20, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:06:55', 'REF6798e46900af1', 'Sample booking details for now'),
(21, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:09:57', 'REF6798e46900af1', 'Sample booking details for now'),
(22, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:10:04', 'REF6798e46900af1', 'Sample booking details for now'),
(23, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:11:43', 'REF6798e58db32d0', 'Sample booking details for now'),
(24, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:15:11', 'REF6798e58db32d0', 'Sample booking details for now'),
(25, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:32:34', 'FLIGHT-6798EA72DB0EB1.68745921', 'Sample booking details for now'),
(26, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:35:57', 'FLIGHT-6798EB3CE64439.68665519', 'Sample booking details for now'),
(27, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 14:41:56', 'FLIGHT-6798ECA6C78532.19775386', 'Sample booking details for now'),
(28, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 15:09:20', 'REF6798f3137f302', 'Sample booking details for now'),
(29, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 15:12:23', 'REF6798f3137f302', 'Sample booking details for now'),
(30, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-28 15:24:45', 'REF6798f6af766ab', 'Sample booking details for now'),
(31, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-01-30 15:55:04', 'BV0E9F45C2', 'Sample booking details for now'),
(32, 9, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-02 06:29:06', 'FLIGHT-679F10A58FAF65.89609788', 'Sample booking details for now'),
(33, 9, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-02 06:32:27', 'REF679f116f1c829', 'Sample booking details for now'),
(34, 9, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-02 06:47:32', 'BOOK-679f14f96cbc60.02313467', 'Sample booking details for now'),
(35, 9, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-02 06:49:00', 'REF679f154ea8626', 'Sample booking details for now'),
(36, 9, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-02 06:54:09', 'BVD08DAA06', 'Sample booking details for now'),
(37, 10, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-04 15:38:47', 'BOOK-67a2347609c157.85302597', 'Sample booking details for now'),
(38, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 11:22:36', 'BV5B1D7DD5', 'Sample booking details for now'),
(39, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 11:31:40', 'BV480DA5B3', 'Sample booking details for now'),
(40, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 11:33:14', 'BVCEAB911E', 'Sample booking details for now'),
(41, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 11:46:21', 'BVCEAB911E', 'Sample booking details for now'),
(42, 10, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 11:52:59', 'BVD53DCA39', 'Sample booking details for now'),
(43, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 12:15:12', 'BV0F0A94EA', 'Sample booking details for now'),
(44, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 13:18:32', 'BVF77BCB93', 'Sample booking details for now'),
(45, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-06 13:20:01', 'BVCED09DA9', 'Sample booking details for now'),
(46, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-02-23 06:10:57', 'BVA2BEF1DF', 'Sample booking details for now'),
(47, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-05 14:50:16', 'BVC428182A', 'Sample booking details for now'),
(48, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 10:49:23', 'BVD94634C0', 'Sample booking details for now'),
(49, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 15:16:35', 'FLIGHT-67C9BC4C02AC33.97540177', 'Sample booking details for now'),
(50, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 15:22:48', 'FLIGHT-67C9BCAB656514.60130534', 'Sample booking details for now'),
(51, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:02:53', 'FLIGHT-67C9BCAB656514.60130534', 'Sample booking details for now'),
(52, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:02:59', 'FLIGHT-67C9BCAB656514.60130534', 'Sample booking details for now'),
(53, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:03:12', 'FLIGHT-67C9BCAB656514.60130534', 'Sample booking details for now'),
(54, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:04:04', 'FLIGHT-67C9C7689E30B8.40916885', 'Sample booking details for now'),
(55, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:04:49', 'FLIGHT-67C9C7689E30B8.40916885', 'Sample booking details for now'),
(56, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:10:13', 'FLIGHT-67C9C7689E30B8.40916885', 'Sample booking details for now'),
(57, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:38:49', 'FLIGHT-67C9CCE7BE3949.44412556', 'Sample booking details for now'),
(58, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:42:42', 'FLIGHT-67C9D079868853.25836713', 'Sample booking details for now'),
(59, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-06 16:49:59', 'FLIGHT-67C9D22FEEB7C7.96748720', 'Sample booking details for now'),
(60, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-07 04:41:23', 'REF67ca78b616148', 'Sample booking details for now'),
(61, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-07 12:27:25', 'FLIGHT-67CAE622266686.31610266', 'Sample booking details for now'),
(62, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-07 12:28:00', 'REF67cae6499f68d', 'Sample booking details for now'),
(63, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-08 04:00:55', 'REF67cbc0e067d70', 'Sample booking details for now'),
(64, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-08 04:02:11', 'FLIGHT-67CBC13AE48B42.52972781', 'Sample booking details for now'),
(65, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-08 04:03:04', 'BOOK-67cbc16e496a01.46211418', 'Sample booking details for now'),
(66, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-08 04:03:51', 'REF67cbc19e3b2e6', 'Sample booking details for now'),
(67, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-08 04:04:51', 'BVCE0D4A61', 'Sample booking details for now'),
(68, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 13:14:34', 'FLIGHT-67DAC328DF7DC8.17854064', 'Sample booking details for now'),
(69, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 13:29:04', 'FLIGHT-67DAC68FD91812.22393017', 'Sample booking details for now'),
(70, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 13:31:22', 'FLIGHT-67DAC7219C3897.97865581', 'Sample booking details for now'),
(71, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 13:40:07', 'FLIGHT-67DAC92ACFC569.85518270', 'Sample booking details for now'),
(72, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 14:35:20', 'FLIGHT-67DAD61EE290F6.71961461', 'Sample booking details for now'),
(73, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 14:36:41', 'FLIGHT-67DAD6712947F9.03773058', 'Sample booking details for now'),
(74, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 16:17:58', 'FLIGHT-67DAEE2338F6B2.51164924', 'Sample booking details for now'),
(75, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-19 16:22:07', 'FLIGHT-67DAEF25DA6198.67869653', 'Sample booking details for now'),
(76, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-20 02:12:20', 'FLIGHT-67DB793D097C23.76711318', 'Sample booking details for now'),
(77, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-20 04:39:10', 'FLIGHT-67DB9BE1D964F2.80446062', 'Sample booking details for now'),
(78, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-21 05:17:49', 'FLIGHT-67DCF66E670356.84123710', 'Sample booking details for now'),
(79, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-21 05:22:22', 'FLIGHT-67DCF7629DBE49.98582764', 'Sample booking details for now'),
(80, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-21 05:45:16', 'FLIGHT-67DCFCE20F05B9.86821672', 'Sample booking details for now'),
(81, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-21 05:53:24', 'FLIGHT-67DCFEC8D138E5.90704842', 'Sample booking details for now'),
(82, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-21 09:40:07', 'FLIGHT-67DD33EE51DDC1.30201451', 'Sample booking details for now'),
(83, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-21 09:42:19', 'FLIGHT-67DD347123B333.60293379', 'Sample booking details for now'),
(84, 2, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-21 09:47:50', 'REF67dd35bd1f533', 'Sample booking details for now'),
(85, 1, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-23 15:22:20', 'REF67e0272080ab3', 'Sample booking details for now'),
(86, 11, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-23 15:26:53', 'FLIGHT-67E02831D126B6.31173138', 'Sample booking details for now'),
(87, 11, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-24 16:33:01', 'BOOK-67e189327bd087.56372424', 'Sample booking details for now'),
(88, 11, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-24 16:33:34', 'REF67e189578008c', 'Sample booking details for now'),
(89, 11, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-24 16:34:25', 'BV8D92AB53', 'Sample booking details for now'),
(90, 11, NULL, NULL, 1, 0, NULL, NULL, 'Booked', '2025-03-24 16:51:03', 'REF67e18d70f07ba', 'Sample booking details for now');

-- --------------------------------------------------------

--
-- Table structure for table `flights`
--

CREATE TABLE `flights` (
  `flight_id` int(11) NOT NULL,
  `departure_city` varchar(255) NOT NULL,
  `arrival_city` varchar(255) NOT NULL,
  `departure_date` date NOT NULL,
  `seat_class` varchar(50) DEFAULT 'Economy',
  `seats_available` int(11) DEFAULT 100,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `operator` varchar(200) NOT NULL,
  `refundable` varchar(30) NOT NULL,
  `departure_time` time NOT NULL,
  `arrival_time` time NOT NULL,
  `price_economy` decimal(10,2) NOT NULL,
  `price_business` decimal(10,2) NOT NULL,
  `price_first_class` decimal(10,2) NOT NULL,
  `seats_booked` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flights`
--

INSERT INTO `flights` (`flight_id`, `departure_city`, `arrival_city`, `departure_date`, `seat_class`, `seats_available`, `created_at`, `operator`, `refundable`, `departure_time`, `arrival_time`, `price_economy`, `price_business`, `price_first_class`, `seats_booked`) VALUES
(1, 'Mumbai', 'Chennai', '2025-03-25', 'Economy', 64, '2024-12-13 12:00:18', 'Air India', 'Refundable', '08:00:00', '10:06:00', 4000.00, 5000.00, 9000.00, 23),
(2, 'mumbai', 'chennai', '2025-03-25', 'Economy', 100, '2024-12-16 13:57:09', 'SpiceJet', 'Non-Refundable', '20:00:00', '22:20:00', 3000.00, 5600.00, 8800.00, 0),
(3, 'Mumbai', 'Chennai', '2025-03-25', 'Economy', 95, '2025-01-11 13:02:15', 'SpiceJet', 'No', '10:00:00', '12:30:00', 5500.00, 8500.00, 12500.00, 0),
(4, 'Mumbai', 'Chennai', '2025-03-25', 'Economy', 85, '2025-01-11 13:02:15', 'GoAir', 'Yes', '16:00:00', '18:30:00', 5200.00, 8200.00, 12200.00, 0),
(5, 'Mumbai', 'Bangalore', '2025-03-25', 'Economy', 110, '2025-01-11 13:02:15', 'Vistara', 'Yes', '09:00:00', '11:00:00', 4800.00, 7800.00, 11800.00, 0),
(6, 'Mumbai', 'Bangalore', '2025-03-25', 'Economy', 105, '2025-01-11 13:02:15', 'Air India', 'No', '20:00:00', '22:00:00', 4900.00, 7900.00, 11900.00, 0),
(7, 'Mumbai', 'Pune', '2025-03-25', 'Economy', 70, '2025-01-11 13:02:15', 'IndiGo', 'No', '06:30:00', '07:30:00', 3000.00, 6000.00, 9000.00, 0),
(8, 'Mumbai', 'Pune', '2025-03-25', 'Economy', 65, '2025-01-11 13:02:15', 'SpiceJet', 'Yes', '18:30:00', '19:30:00', 3200.00, 6200.00, 9200.00, 0),
(9, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 77, '2025-01-11 13:02:15', 'IndiGo', 'No', '18:00:00', '20:30:00', 4500.00, 7500.00, 11000.00, 6),
(10, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-11 13:02:15', 'Air India', 'Yes', '07:00:00', '09:30:00', 5000.00, 8000.00, 12000.00, 0),
(13, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Air India', 'Yes', '06:00:00', '08:30:00', 5000.00, 10000.00, 15000.00, 0),
(16, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Indigo', 'Yes', '08:00:00', '10:30:00', 5500.00, 11000.00, 15500.00, 0),
(19, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'SpiceJet', 'Yes', '10:00:00', '12:30:00', 5200.00, 10500.00, 15000.00, 0),
(22, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Vistara', 'Yes', '12:00:00', '14:30:00', 5300.00, 10600.00, 15100.00, 0),
(25, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Air India', 'Yes', '06:00:00', '08:30:00', 5000.00, 10000.00, 15000.00, 0),
(28, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Indigo', 'Yes', '08:00:00', '10:30:00', 5500.00, 11000.00, 15500.00, 0),
(31, 'Delhi', 'Mumbai', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Air India', 'Yes', '07:00:00', '09:30:00', 5000.00, 10000.00, 15000.00, 0),
(34, 'Delhi', 'Mumbai', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Indigo', 'Yes', '09:00:00', '11:30:00', 5500.00, 11000.00, 15500.00, 0),
(37, 'Delhi', 'Mumbai', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'SpiceJet', 'Yes', '11:00:00', '13:30:00', 5200.00, 10500.00, 15000.00, 0),
(40, 'Delhi', 'Mumbai', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Vistara', 'Yes', '13:00:00', '15:30:00', 5300.00, 10600.00, 15100.00, 0),
(51, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Air India', 'Yes', '06:00:00', '08:30:00', 5000.00, 10000.00, 15000.00, 0),
(54, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Indigo', 'Yes', '08:00:00', '10:30:00', 5500.00, 11000.00, 15500.00, 0),
(57, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'SpiceJet', 'Yes', '10:00:00', '12:30:00', 5200.00, 10500.00, 15000.00, 0),
(60, 'Mumbai', 'Delhi', '2025-03-25', 'Economy', 100, '2025-01-16 15:56:45', 'Vistara', 'Yes', '12:00:00', '14:30:00', 5300.00, 10600.00, 15100.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `flight_bookings`
--

CREATE TABLE `flight_bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `flight_id` int(11) NOT NULL,
  `num_adults` int(11) NOT NULL,
  `num_children` int(11) NOT NULL,
  `class` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `booking_reference` varchar(255) NOT NULL,
  `departure_city` varchar(100) NOT NULL,
  `arrival_city` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flight_bookings`
--

INSERT INTO `flight_bookings` (`booking_id`, `user_id`, `flight_id`, `num_adults`, `num_children`, `class`, `total_price`, `booking_date`, `payment_status`, `booking_reference`, `departure_city`, `arrival_city`) VALUES
(16, 9, 9, 2, 1, '0', 22500.00, '2025-02-02 06:28:53', 'Confirmed', 'FLIGHT-679F10A58FAF65.89609788', '', ''),
(19, 1, 1, 1, 1, '0', 8000.00, '2025-03-06 16:03:52', 'Confirmed', 'FLIGHT-67C9C7689E30B8.40916885', '', ''),
(21, 1, 1, 1, 0, '0', 4000.00, '2025-03-06 16:42:33', 'Confirmed', 'FLIGHT-67C9D079868853.25836713', '', ''),
(22, 1, 1, 10, 0, '0', 50000.00, '2025-03-06 16:49:51', 'Confirmed', 'FLIGHT-67C9D22FEEB7C7.96748720', '', ''),
(23, 1, 9, 1, 0, '0', 7500.00, '2025-03-07 12:18:09', 'Pending', 'FLIGHT-67CAE401384A30.00477423', '', ''),
(25, 2, 9, 1, 0, '0', 4500.00, '2025-03-08 04:02:02', 'Confirmed', 'FLIGHT-67CBC13AE48B42.52972781', '', ''),
(26, 1, 1, 1, 0, '0', 71.00, '2025-03-19 12:48:47', 'Pending', 'FLIGHT-67DABD2F2FD7D3.28405745', '', ''),
(27, 1, 1, 2, 0, '0', 143.00, '2025-03-19 12:52:45', 'Pending', 'FLIGHT-67DABE1D1A6ED9.52750742', '', ''),
(28, 1, 1, 1, 0, '0', 71.00, '2025-03-19 12:53:05', 'Pending', 'FLIGHT-67DABE31866FC0.15546510', '', ''),
(29, 1, 1, 2, 0, '0', 130.00, '2025-03-19 12:53:28', 'Pending', 'FLIGHT-67DABE48BDCD18.28929853', '', ''),
(32, 1, 1, 1, 0, '0', 71.00, '2025-03-19 13:14:04', 'Pending', 'FLIGHT-67DAC31C84D115.93501317', '', ''),
(33, 1, 1, 1, 0, '0', 71.00, '2025-03-19 13:14:16', 'Confirmed', 'FLIGHT-67DAC328DF7DC8.17854064', '', ''),
(34, 1, 1, 2, 0, '0', 17828.00, '2025-03-19 13:28:47', 'Confirmed', 'FLIGHT-67DAC68FD91812.22393017', '', ''),
(35, 1, 1, 2, 0, '0', 17828.00, '2025-03-19 13:31:13', 'Confirmed', 'FLIGHT-67DAC7219C3897.97865581', '', ''),
(36, 1, 1, 4, 1, '0', 40649.00, '2025-03-19 13:39:54', 'Confirmed', 'FLIGHT-67DAC92ACFC569.85518270', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `fli_book_demo`
--

CREATE TABLE `fli_book_demo` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `departure_city` varchar(10) NOT NULL,
  `arrival_city` varchar(10) NOT NULL,
  `num_adults` int(11) NOT NULL,
  `num_children` int(11) NOT NULL,
  `class` enum('Economy','Business') NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_status` varchar(50) DEFAULT 'Pending',
  `booking_reference` varchar(50) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `flight_id` varchar(50) DEFAULT NULL,
  `operator` varchar(50) DEFAULT NULL,
  `departure_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fli_book_demo`
--

INSERT INTO `fli_book_demo` (`booking_id`, `user_id`, `departure_city`, `arrival_city`, `num_adults`, `num_children`, `class`, `total_price`, `payment_status`, `booking_reference`, `booking_date`, `flight_id`, `operator`, `departure_date`) VALUES
(2, 1, 'BOM', 'DEL', 0, 2, '', 16259.00, 'Pending', 'FLIGHT-67DAD6712947F9.03773058', '2025-03-19 14:36:33', NULL, NULL, NULL),
(3, 1, 'BOM', 'DEL', 3, 2, '', 57087.40, 'Pending', 'FLIGHT-67DAD7EC677153.54406377', '2025-03-19 14:42:52', NULL, NULL, NULL),
(4, 1, 'BOM', 'DEL', 2, 0, '', 11885.60, 'Pending', 'FLIGHT-67DADB9E6E3921.66223354', '2025-03-19 14:58:38', NULL, NULL, NULL),
(5, 1, 'MAA', 'DEL', 1, 0, '', 6178.52, 'Pending', 'FLIGHT-67DADD4D39C103.76600139', '2025-03-19 15:05:49', NULL, NULL, NULL),
(6, 1, 'BOM', 'DEL', 2, 0, '', 10839.80, 'Pending', 'FLIGHT-67DADD851C1799.41766571', '2025-03-19 15:06:45', NULL, NULL, NULL),
(7, 1, 'BOM', 'DEL', 2, 0, '', 11885.60, 'Pending', 'FLIGHT-67DAE2E59DF9B9.04144531', '2025-03-19 15:29:41', NULL, NULL, NULL),
(8, 1, 'BOM', 'DEL', 2, 0, '', 11885.60, 'Pending', 'FLIGHT-67DAE2FF771827.84961614', '2025-03-19 15:30:07', NULL, NULL, NULL),
(9, 1, 'BOM', 'DEL', 1, 0, '', 5419.90, 'Pending', 'FLIGHT-67DAE5307CDD88.34317267', '2025-03-19 15:39:28', NULL, NULL, NULL),
(10, 1, 'BOM', 'DEL', 3, 0, '', 16259.70, 'Pending', 'FLIGHT-67DAE5479EA3D0.43645256', '2025-03-19 15:39:51', NULL, NULL, NULL),
(11, 1, 'MAA', 'DEL', 2, 0, '', 37071.12, 'Pending', 'FLIGHT-67DAE5DFCF5080.75942263', '2025-03-19 15:42:23', NULL, NULL, NULL),
(12, 1, 'MAA', 'DEL', 2, 0, '', 37071.12, 'Pending', 'FLIGHT-67DAE5F83E6CB3.97123090', '2025-03-19 15:42:48', NULL, NULL, NULL),
(13, 1, 'BOM', 'DEL', 4, 0, '', 86718.40, 'Pending', 'FLIGHT-67DAE8532F5556.02905809', '2025-03-19 15:52:51', NULL, NULL, NULL),
(14, 1, 'BOM', 'DEL', 1, 2, '', 73168.65, 'Pending', 'FLIGHT-67DAEA1D921CE5.91165755', '2025-03-19 16:00:29', NULL, NULL, NULL),
(15, 1, 'BOM', 'DEL', 2, 0, '', 16259.70, '', 'FLIGHT-67DAEE2338F6B2.51164924', '2025-03-19 16:17:39', NULL, NULL, NULL),
(16, 1, 'DEL', 'MAA', 2, 0, '', 20868.70, '', 'FLIGHT-67DAEF25DA6198.67869653', '2025-03-19 16:21:57', NULL, NULL, NULL),
(23, 2, 'BOM', 'DEL', 2, 1, 'Economy', 17828.40, 'Confirmed', 'FLIGHT-67DCF7629DBE49.98582764', '2025-03-21 05:21:38', '1', 'AI', NULL),
(24, 2, 'BOM', 'DEL', 2, 0, '', 17828.40, 'Confirmed', 'FLIGHT-67DCFCE20F05B9.86821672', '2025-03-21 05:45:06', '1', 'AI', NULL),
(25, 2, 'MAA', 'DEL', 2, 0, 'Business', 18535.56, 'Confirmed', 'FLIGHT-67DCFEC8D138E5.90704842', '2025-03-21 05:53:12', '1', 'AI', NULL),
(26, 2, 'BOM', 'DEL', 3, 0, 'Business', 26742.60, 'Confirmed', 'FLIGHT-67DD33EE51DDC1.30201451', '2025-03-21 09:39:58', '1', 'AI', NULL),
(27, 2, 'BOM', 'DEL', 3, 0, 'Business', 27134.79, 'Confirmed', 'FLIGHT-67DD347123B333.60293379', '2025-03-21 09:42:09', '9', 'AI', '2025-03-23'),
(28, 1, 'BOM', 'DEL', 2, 0, 'Business', 21488.70, 'Pending', 'FLIGHT-67E026CC8E6FE1.99309867', '2025-03-23 15:20:44', '15', 'AI', '2025-03-25'),
(29, 11, 'MAA', 'DEL', 2, 0, 'Business', 46463.40, 'Confirmed', 'FLIGHT-67E02831D126B6.31173138', '2025-03-23 15:26:41', '11', 'AI', '2025-03-30');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `guide_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `experience` int(11) NOT NULL,
  `languages` varchar(255) NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`guide_id`, `name`, `location`, `experience`, `languages`, `price_per_day`, `availability`, `rating`) VALUES
(1, 'John Deshpande', 'Mumbai', 5, 'English, Marathi, Hindi, Gujrati', 1200.00, 1, 4.80),
(2, 'Jane kamble', 'Mumbai', 7, 'Italian, English, Marathi, Hindi', 1500.00, 1, 4.86),
(3, 'Ali shinde', 'Mumbai', 4, 'Arabic, English, Hindi, Marathi, Kannada', 1000.00, 1, 4.82),
(4, 'Chen Wei', 'Delhi', 6, 'Mandarin, English, Hindi, Tamil', 1300.00, 1, 4.71),
(5, 'Zain Patel', 'Delhi', 8, 'Spanish, English, Hindi', 1100.00, 1, 4.90),
(6, 'Sultan Deshmukh', 'Delhi', 3, 'English, Zulu, Hindi, Marathi', 900.00, 1, 4.60),
(7, 'Ravi Kumar', 'Chennai', 8, 'Tamil, English, Hindi', 2000.00, 1, 4.70),
(8, 'Suresh Iyer', 'Chennai', 5, 'Tamil, English, Kannada', 1800.00, 1, 4.50),
(9, 'Meena Raghavan', 'Chennai', 6, 'Tamil, English, Telugu', 1900.00, 1, 4.60),
(10, 'Mahesh Sharma', 'Jaipur', 10, 'Rajasthani, Hindi, English', 2500.00, 1, 4.80),
(11, 'Pooja Singh', 'Jaipur', 7, 'Rajasthani, Hindi, Gujarati', 2200.00, 1, 4.60),
(12, 'Rajveer Rathore', 'Jaipur', 9, 'Rajasthani, Hindi, Punjabi', 2400.00, 1, 4.70),
(13, 'Vikram Choudhary', 'Jaisalmer', 6, 'Rajasthani, Hindi, English', 2300.00, 1, 4.70),
(14, 'Sneha Joshi', 'Jaisalmer', 5, 'Rajasthani, Hindi, Marwari', 2100.00, 1, 4.50),
(15, 'Deepak Saini', 'Jaisalmer', 8, 'Rajasthani, Hindi, Gujarati', 2200.00, 1, 4.60),
(16, 'Carlos Fernandes', 'Goa', 7, 'Konkani, English, Hindi', 2600.00, 1, 4.90),
(17, 'Maria D’Souza', 'Goa', 6, 'Konkani, English, Marathi', 2500.00, 1, 4.80),
(18, 'Rohan Naik', 'Goa', 5, 'Konkani, Hindi, Portuguese', 2400.00, 1, 4.70),
(19, 'Amit Patil', 'Nashik', 8, 'Marathi, Hindi, English', 1800.00, 1, 4.60),
(20, 'Ritika Deshpande', 'Nashik', 6, 'Marathi, Hindi, Gujarati', 1700.00, 1, 4.50),
(21, 'Sandeep Jadhav', 'Nashik', 7, 'Marathi, Hindi, Kannada', 1750.00, 1, 4.60),
(22, 'Anirban Chatterjee', 'Kolkata', 9, 'Bengali, Hindi, English', 2000.00, 1, 4.80),
(23, 'Sohini Ghosh', 'Kolkata', 7, 'Bengali, Hindi, Assamese', 1900.00, 1, 4.70),
(24, 'Debashis Roy', 'Kolkata', 8, 'Bengali, Hindi, Odia', 1950.00, 1, 4.60),
(25, 'Gautami Patil', 'Munnar', 6, 'Malayalam, English, Tamil', 2200.00, 0, 4.80),
(26, 'Divya Nair', 'Munnar', 5, 'Malayalam, Hindi, English', 2100.00, 0, 4.70),
(27, 'Vishnu Pillai', 'Munnar', 7, 'Malayalam, Tamil, Kannada', 2300.00, 0, 4.70),
(28, 'Arjun Thakur', 'Shimla', 8, 'Pahari, Hindi, English', 2500.00, 0, 4.80),
(29, 'Ritika Kapoor', 'Shimla', 6, 'Pahari, Hindi, Punjabi', 2400.00, 0, 4.70),
(30, 'Sameer Negi', 'Shimla', 7, 'Pahari, Hindi, Nepali', 2450.00, 0, 4.70),
(31, 'Harpreet Singh', 'Amritsar', 9, 'Punjabi, Hindi, English', 2300.00, 0, 4.90),
(32, 'Simran Kaur', 'Amritsar', 7, 'Punjabi, Hindi, Urdu', 2200.00, 0, 4.80),
(33, 'Jaswant Gill', 'Amritsar', 8, 'Punjabi, Hindi, Gujarati', 2250.00, 0, 4.70),
(34, 'Nitin Rawat', 'Rishikesh', 6, 'Garhwali, Hindi, English', 2000.00, 0, 4.80),
(35, 'Pooja Bisht', 'Rishikesh', 5, 'Garhwali, Hindi, Sanskrit', 1900.00, 0, 4.70),
(36, 'Amit Negi', 'Rishikesh', 7, 'Garhwali, Hindi, Nepali', 1950.00, 0, 4.70),
(37, 'Tenzing Norbu', 'Ladakh', 10, 'Ladakhi, Hindi, English', 3000.00, 0, 4.90),
(38, 'Sonam Angmo', 'Ladakh', 8, 'Ladakhi, Hindi, Tibetan', 2800.00, 0, 4.80),
(39, 'Dorje Stanzin', 'Ladakh', 9, 'Ladakhi, Hindi, Urdu', 2900.00, 0, 4.90),
(40, 'Rohan Deshmukh', 'Pune', 8, 'Marathi, Hindi, English', 2000.00, 1, 4.70),
(41, 'Snehalata Patil', 'Pune', 6, 'Marathi, Hindi, Gujarati', 1800.00, 1, 4.60),
(42, 'Amitabh Kulkarni', 'Pune', 7, 'Marathi, Hindi, Kannada', 1900.00, 1, 4.70);

-- --------------------------------------------------------

--
-- Table structure for table `guide_bookings`
--

CREATE TABLE `guide_bookings` (
  `booking_id` int(11) NOT NULL,
  `guide_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `booking_date` date NOT NULL,
  `duration` int(11) NOT NULL,
  `total_cost` decimal(10,2) NOT NULL,
  `booking_reference` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_status` varchar(50) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guide_bookings`
--

INSERT INTO `guide_bookings` (`booking_id`, `guide_id`, `user_name`, `booking_date`, `duration`, `total_cost`, `booking_reference`, `user_id`, `payment_status`) VALUES
(13, 1, 'User', '2025-02-28', 7, 8400.00, 'REF679f154ea8626', 9, 'Confirmed'),
(14, 1, 'User', '2025-03-28', 2, 2400.00, 'REF67caeb9257d30', 2, 'Pending'),
(15, 1, 'user2', '2025-03-11', 3, 3600.00, 'REF67cbc19e3b2e6', 2, 'Confirmed'),
(16, 1, 'user2', '2025-03-23', 4, 4800.00, 'REF67dcf884934b4', 2, 'Pending'),
(17, 1, 'user1', '2025-03-26', 2, 2400.00, 'REF67e0272080ab3', 1, 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `hotel_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `available_from` date NOT NULL,
  `available_to` date NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `image_gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`image_gallery`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`hotel_id`, `name`, `location`, `destination`, `price_per_night`, `available_from`, `available_to`, `image_path`, `description`, `amenities`, `image_gallery`) VALUES
(1, 'Grand Hotel', 'New York', 'New York', 20000.00, '2025-01-08', '2025-06-05', 'grand_hotel.jpg', NULL, NULL, NULL),
(2, 'Seaside Resort', 'Mumbai', 'Mumbai\r\n', 15000.00, '2024-12-24', '2025-05-01', 'seaside_resort.jpg', NULL, NULL, NULL),
(3, 'Hotel Lux', 'New york', 'New york', 12000.00, '2024-12-11', '2025-07-04', '', 'adsfasd', 'dasdf', NULL),
(4, 'Trident', 'Mumbai', 'Mumbai', 18000.00, '2024-12-03', '2025-05-01', 'trident.jpg', 'The Trident Nariman Point is a luxury hotel on Marine Drive in Nariman Point, Mumbai, India. It is owned and operated by the Trident Hotels division of The Oberoi Group.\r\n\r\nIt has 35 floors, on completion in 1973, it was the tallest building in South Asia, surpassing the 105 metres (344 ft) Express Towers, located next door.[1] [citation needed] It stayed the tallest building in South Asia until 1980, when Phiroze Jeejeebhoy Towers were completed in downtown Mumbai .', 'Spa & Wellness · Swimming Pool · Trident Spa · Fitness Center · Swimming Pool · Trident Spa.\r\n‎Rooms & Suites · ‎Dining · ‎Spa & Wellness · ‎Trident Suite', NULL),
(5, 'The Lalit Hotel', 'Mumbai', 'Mumbai', 12000.00, '2024-12-04', '2025-05-10', 'lalit.jpg', 'The Lalit Mumbai is the epitome of world-class architecture and comfort with premium dining spaces, world-class leisure amenities, and unbeatable hospitality. \r\nThe rooms, suites, and apartments reflect the luxuriousness of the property. Rooms are categorised as Deluxe Room, Premier Room, and Club Room. Suites are categorised as Executive Suite, Spa Suite, Luxury Suite, and The Lalit Legacy Suite. Apartments are categorised as One Bedroom Apartments, Two-Bedroom Apartments, and Three-Bedroom Apartments.\r\n', '\r\nJacuzzi\r\nSpa\r\nSwimming Pool\r\nGym\r\n\r\nPaid Airport Transfers\r\nPaid Shuttle Service\r\n\r\nCurrency Exchange', NULL),
(8, 'The Grand Pune', 'Pune', 'Pune', 10500.00, '2025-03-01', '2025-12-31', 'images/pune1.jpg', 'The Grand Pune is a 5-star luxury hotel that blends modern elegance with world-class comfort. Featuring lavish suites with panoramic city views, a rooftop infinity pool, and an exclusive wellness spa, it provides an unmatched experience. Guests can enjoy gourmet cuisine crafted by Michelin-star chefs and personalized butler services. The hotel also offers a high-end business lounge, an in-house luxury shopping arcade, and chauffeur-driven car rentals for VIP guests.', 'Free WiFi, Rooftop Infinity Pool, Spa & Wellness Center, Gourmet Fine Dining, Private Library, Chauffeur Service, Smart Room Automation, 24/7 Concierge, Valet Parking', NULL),
(9, 'Pune Royal Inn', 'Pune', 'Pune', 7800.00, '2025-03-01', '2025-12-31', 'images/pune2.jpg', 'Located in the city center, Pune Royal Inn is a sophisticated hotel catering to business and leisure travelers. Each suite features soundproof walls, ergonomic workspaces, and high-speed internet. Guests can dine at a rooftop restaurant offering panoramic city views or unwind at the luxury spa. The hotel also offers a conference center, 24-hour room service, and personalized wellness programs.', 'Soundproof Rooms, Rooftop Lounge, Business Conference Center, Wellness Spa, High-Speed Internet, Valet Parking, 24/7 Room Service, Airport Transfers', NULL),
(10, 'Elite Comfort Suites', 'Pune', 'Pune', 6600.00, '2025-03-01', '2025-12-31', 'images/pune3.jpg', 'A modern urban retreat, Elite Comfort Suites offers contemporary rooms with private balconies and smart TVs. Designed for the modern traveler, the hotel features a rooftop café serving artisanal coffee, a multi-cuisine restaurant, and a high-end fitness center. Guests can relax in spacious lounges or enjoy co-working spaces with high-speed WiFi.', 'Free WiFi, Smart TVs, Rooftop Café, Private Balconies, Gym & Fitness Center, Co-working Spaces, 24/7 Concierge Service', NULL),
(11, 'Tranquil Escape Pune', 'Pune', 'Pune', 7200.00, '2025-03-01', '2025-12-31', 'images/pune4.jpg', 'Surrounded by lush greenery, Tranquil Escape Pune provides a serene getaway from the bustling city. The hotel features luxurious villas with private plunge pools, organic farm-to-table dining, and a meditation center. Guests can enjoy personalized spa treatments, cycling trails, and exclusive wellness programs.', 'Plunge Pools, Organic Dining, Wellness Spa, Meditation Center, Yoga Pavilion, Nature Trails, Personal Fitness Coach', NULL),
(12, 'Blue Orchid Pune', 'Pune', 'Pune', 6700.00, '2025-03-01', '2025-12-31', 'images/pune5.jpg', 'A boutique luxury hotel with elegantly designed rooms and an award-winning restaurant. Blue Orchid Pune offers a rooftop infinity pool, an extensive wine cellar, and an in-house jazz lounge. The hotel caters to travelers looking for a sophisticated experience with gourmet dining and curated cultural evenings.', 'Infinity Pool, Wine Cellar, Jazz Lounge, Gourmet Dining, Cultural Events, High-Speed WiFi, Valet Parking', NULL),
(13, 'Goa Beachfront Resort', 'Goa', 'Goa', 14000.00, '2025-03-01', '2025-12-31', 'images/goa1.jpg', 'Located on the pristine shores of Goa, this luxury beachfront resort offers private beach access, infinity pools, and world-class hospitality. The resort features luxurious cabana-style villas, an open-air seafood restaurant, and thrilling water sports activities. Guests can unwind with sunset yoga sessions or indulge in beachfront spa therapies.', 'Private Beach, Infinity Pool, Seafood Dining, Beachside Spa, Water Sports, Yoga Pavilion, Exclusive Butler Service', NULL),
(14, 'Sunset Paradise Goa', 'Goa', 'Goa', 12500.00, '2025-03-01', '2025-12-31', 'images/goa2.jpg', 'A tropical retreat surrounded by palm trees, Sunset Paradise Goa offers luxury suites with ocean views. The resort features a beachside cocktail lounge, an outdoor cinema, and a floating restaurant. Guests can take sunset cruises or relax in exclusive beachfront cabanas.', 'Oceanview Suites, Beachfront Cabanas, Floating Restaurant, Outdoor Cinema, Cocktail Lounge, Sunset Cruises, Private Yacht Rental', NULL),
(15, 'Azure Cove Goa', 'Goa', 'Goa', 11000.00, '2025-03-01', '2025-12-31', 'images/goa3.jpg', 'Azure Cove Goa is a luxury eco-resort offering sustainable stays without compromising on luxury. The resort features beachfront villas with open-air showers, an organic farm-to-table restaurant, and a dedicated adventure concierge for curated experiences like scuba diving and jungle treks.', 'Beachfront Villas, Organic Dining, Adventure Concierge, Scuba Diving, Jungle Treks, Open-Air Showers, Sunset Yoga', NULL),
(16, 'Golden Sands Resort', 'Goa', 'Goa', 13000.00, '2025-03-01', '2025-12-31', 'images/goa4.jpg', 'An opulent beach resort with exclusive private cottages, Golden Sands Resort is the epitome of elegance and relaxation. Guests can dine under the stars, enjoy premium spa services, or take a private boat tour to secluded islands.', 'Private Cottages, Luxury Spa, Island Tours, Fine Dining, Private Pools, Jet Skiing, Nightly Beach Bonfires', NULL),
(17, 'Tropical Bliss Goa', 'Goa', 'Goa', 9500.00, '2025-03-01', '2025-12-31', 'images/goa5.jpg', 'A lively resort with a vibrant nightlife scene, Tropical Bliss Goa offers poolside bars, DJ nights, and open-air rooftop parties. Guests can also enjoy adventure sports, guided snorkeling, and exclusive access to Goa’s most popular beaches.', 'Poolside Bars, Rooftop Parties, Nightlife, Snorkeling, Beach Volleyball, Water Sports, DJ Events', NULL),
(18, 'The Imperial Delhi', 'Delhi', 'Delhi', 16500.00, '2025-03-01', '2025-12-31', 'images/delhi1.jpg', 'One of Delhi’s most prestigious hotels, The Imperial offers regal accommodations with historic charm. Featuring grand suites, butler service, and a fine-dining Indian restaurant, this hotel is a perfect blend of heritage and luxury.', 'Luxury Suites, Heritage Dining, Butler Service, Historic Decor, Private Chauffeur, Business Lounge, Personalized Concierge', NULL),
(19, 'Royal Plaza Delhi', 'Delhi', 'Delhi', 13800.00, '2025-03-01', '2025-12-31', 'images/delhi2.jpg', 'An iconic landmark in Delhi, Royal Plaza features an award-winning spa, an executive business lounge, and a rooftop fine dining experience overlooking India Gate. Guests can indulge in world-class hospitality and curated city tours.', 'Fine Dining, Rooftop Lounge, Heritage City Tours, Luxury Spa, Business Center, Personal Butler, Chauffeur Service', NULL),
(20, 'Marina Bay Chennai', 'Chennai', 'Chennai', 14200.00, '2025-03-01', '2025-12-31', 'images/chennai1.jpg', 'A stunning beachfront hotel offering exclusive sea-view rooms, gourmet dining, and a state-of-the-art wellness center. Perfect for luxury seekers and honeymooners.', 'Sea-View Suites, Luxury Spa, Rooftop Bar, Fine Dining, Private Beach Access, Infinity Pool, Personalized Services', NULL),
(21, 'Grand Chennai Towers', 'Chennai', 'Chennai', 12500.00, '2025-03-01', '2025-12-31', 'images/chennai2.jpg', 'A landmark hotel in Chennai offering world-class service, spacious luxury suites, and a grand banquet hall for weddings and events. Guests can indulge in international cuisine and relax in the serene rooftop gardens.', 'Luxury Suites, Banquet Hall, Rooftop Garden, Multi-Cuisine Dining, Business Lounge, Fitness Center, Spa & Wellness', NULL),
(22, 'Ocean Pearl Chennai', 'Chennai', 'Chennai', 11900.00, '2025-03-01', '2025-12-31', 'images/chennai3.jpg', 'A stylish, contemporary hotel located close to Chennai’s Marina Beach. Featuring elegantly designed rooms, an infinity pool with a poolside bar, and 24/7 personalized concierge services.', 'Infinity Pool, Poolside Bar, Smart Rooms, Fine Dining, Conference Facilities, Airport Transfers, Yoga Sessions', NULL),
(23, 'Golden Crest Chennai', 'Chennai', 'Chennai', 11000.00, '2025-03-01', '2025-12-31', 'images/chennai4.jpg', 'A sophisticated luxury hotel that blends tradition with modernity. Guests can experience South Indian culture through curated local experiences while enjoying luxurious hospitality.', 'Curated Cultural Experiences, Luxury Spa, Authentic South Indian Dining, Heritage Tours, Rooftop Dining, High-Speed WiFi, Chauffeur Service', NULL),
(24, 'Elysium Chennai', 'Chennai', 'Chennai', 13500.00, '2025-03-01', '2025-12-31', 'images/chennai5.jpg', 'An ultra-modern hotel with breathtaking interiors, Elysium Chennai offers an executive lounge, personalized butler service, and a fine-dining restaurant with panoramic city views.', 'Executive Lounge, Personalized Butler Service, Gourmet Dining, Business Conference Center, Rooftop Terrace, Valet Parking, Airport Transfers', NULL),
(25, 'The Royal Jaipur Palace', 'Jaipur', 'Jaipur', 17000.00, '2025-03-01', '2025-12-31', 'images/jaipur1.jpg', 'A majestic heritage hotel that offers a regal experience with Rajasthani architecture, royal suites, and curated traditional performances. Guests can dine in grand Mughal-style banquet halls or unwind in a private courtyard.', 'Royal Suites, Heritage Dining, Traditional Rajasthani Performances, Grand Banquet Halls, Private Courtyards, Spa & Wellness, Luxury Chauffeur Service', NULL),
(26, 'Jaipur Haveli Retreat', 'Jaipur', 'Jaipur', 14800.00, '2025-03-01', '2025-12-31', 'images/jaipur2.jpg', 'A beautifully restored haveli offering a blend of history and modern comfort. Guests can stay in intricately designed rooms and enjoy exclusive heritage walks and rooftop dining.', 'Heritage Suites, Rooftop Dining, Guided Heritage Walks, Spa & Wellness, Luxury Boutique Shopping, High-Speed WiFi, 24/7 Room Service', NULL),
(27, 'Amber Fort View Hotel', 'Jaipur', 'Jaipur', 13500.00, '2025-03-01', '2025-12-31', 'images/jaipur3.jpg', 'With mesmerizing views of Amber Fort, this luxury hotel offers private balconies, a rooftop infinity pool, and personalized concierge services for cultural experiences.', 'Infinity Pool, Fort View Suites, Personalized Concierge, Cultural Performances, Fine Dining, Rooftop Bar, Yoga Pavilion', NULL),
(28, 'Saffron Heritage Jaipur', 'Jaipur', 'Jaipur', 14200.00, '2025-03-01', '2025-12-31', 'images/jaipur4.jpg', 'A boutique heritage hotel offering an authentic Rajasthani experience with hand-painted walls, antique decor, and royal dining experiences.', 'Heritage Decor, Antique Interiors, Hand-Painted Walls, Private Courtyards, Authentic Rajasthani Cuisine, Spa & Wellness, Business Lounge', NULL),
(29, 'The Oberoi Rajvilas', 'Jaipur', 'Jaipur', 21000.00, '2025-03-01', '2025-12-31', 'images/jaipur5.webp', 'An ultra-luxurious resort spread across 32 acres of lush gardens, The Oberoi Rajvilas offers luxury tented villas, personalized butler service, and a world-class Ayurveda spa.', 'Luxury Villas, Ayurvedic Spa, Private Pool Suites, Personalized Butler Service, Fine Dining, Exclusive Cultural Tours, Chauffeur-Driven Cars', NULL),
(30, 'Marina Bay Chennai', 'Chennai', 'Chennai', 14200.00, '2025-03-01', '2025-12-31', 'images/chennai6.jpg', 'A stunning beachfront hotel offering exclusive sea-view rooms, gourmet dining, and a state-of-the-art wellness center. Perfect for luxury seekers and honeymooners.', 'Sea-View Suites, Luxury Spa, Rooftop Bar, Fine Dining, Private Beach Access, Infinity Pool, Personalized Services', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hotel_bookings`
--

CREATE TABLE `hotel_bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_name` varchar(255) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `num_guests` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) DEFAULT NULL,
  `booking_reference` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_bookings`
--

INSERT INTO `hotel_bookings` (`booking_id`, `user_id`, `hotel_name`, `check_in_date`, `check_out_date`, `num_guests`, `total_price`, `booking_date`, `payment_status`, `booking_reference`) VALUES
(12, 9, 'Trident', '2025-02-02', '2025-02-08', 0, 108000.00, '2025-02-02 06:47:21', 'Confirmed', 'BOOK-679f14f96cbc60.02313467'),
(13, 10, 'The Lalit Hotel', '2025-02-04', '2025-02-12', 0, 96000.00, '2025-02-04 15:38:30', 'Confirmed', 'BOOK-67a2347609c157.85302597'),
(16, 1, 'Blue Orchid Pune', '2025-03-08', '2025-03-16', 0, 53600.00, '2025-03-07 05:46:46', NULL, 'BOOK-67ca8846795f90.86496519'),
(17, 1, 'The Grand Pune', '2025-03-07', '2025-03-13', 0, 63000.00, '2025-03-07 12:09:01', NULL, 'BOOK-67cae1ddc4c620.44945842'),
(18, 2, 'The Grand Pune', '2025-03-09', '2025-03-22', 0, 136500.00, '2025-03-08 04:02:54', 'Confirmed', 'BOOK-67cbc16e496a01.46211418'),
(19, 2, 'The Grand Pune', '2025-03-07', '2025-03-08', 0, 10500.00, '2025-03-21 05:24:38', NULL, 'BOOK-67dcf816a18ca8.61923972'),
(20, 11, 'The Imperial Delhi', '2025-03-26', '2025-03-28', 0, 33000.00, '2025-03-24 16:32:50', 'Confirmed', 'BOOK-67e189327bd087.56372424');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_images`
--

CREATE TABLE `hotel_images` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `package_details`
--

CREATE TABLE `package_details` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `itinerary` text NOT NULL,
  `hotel` varchar(255) NOT NULL,
  `transportation` varchar(255) NOT NULL,
  `departure_time` time NOT NULL,
  `activities` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package_details`
--

INSERT INTO `package_details` (`id`, `package_id`, `itinerary`, `hotel`, `transportation`, `departure_time`, `activities`) VALUES
(1, 1, 'Day 1: Arrival at Port Blair, visit Cellular Jail, Light & Sound Show. \r\nDay 2: Excursion to North Bay and Ross Island.\r\nDay 3: Local market shopping and departure.', 'SeaShell Inn', 'Ferry and Road', '10:00:00', 'Day 1: Explore Cellular Jail and enjoy the Light & Sound Show.\r\nDay 2: Boat rides and island hopping.\r\nDay 3: Souvenir shopping.'),
(2, 2, 'Day 1: Arrival at Port Blair, leisure at the hotel. \r\nDay 2: Full-day trip to Havelock Island, Radhanagar Beach. \r\nDay 3: Scuba diving and visit Elephant Beach.\r\nDay 4: Visit Neil Island, Bharatpur Beach.\r\nDay 5: Departure.', 'Taj Exotica Resort', 'Flight and Private Car', '08:00:00', 'Day 1: Relax and unwind at the resort.  Day 2: Beach day at Havelock. \r\nDay 3: Scuba diving and water sports\\n  Day 4: Island exploration.\r\nDay 5: Departure.'),
(3, 3, 'Day 1: Arrival, Light & Sound Show at Cellular Jail.\r\nDay 2: Snorkeling at Elephant Beach.\r\nDay 3: Scuba Diving and Trekking at Mount Harriet.\r\nDay 4: Departure.', 'Holiday Inn Resort', 'Ferry and Road', '11:30:00', 'Day 1: Enjoy the historic Light & Sound Show.\r\nDay 2: Snorkeling adventure.\r\nDay 3: Scuba diving and trekking.\r\nDay 4: Departure.'),
(4, 4, 'Day 1: Arrival, check-in at a beachfront resort.\r\nDay 2: Visit Havelock Island, romantic candlelight dinner.\r\nDay 3: Beach activities and spa.\r\nDay 4: Explore Neil Island.\r\nDay 5: Visit Baratang Island, limestone caves. \r\nDay 6: Departure.', 'Silver Sand Beach Resort', 'Flight and Private Transfers', '09:00:00', 'Day 1: Romantic stay by the beach.\r\nDay 2: Candlelight dinner and sightseeing.\r\nDay 3: Relaxation and spa.\r\nDay 4: Island tours.\r\nDay 5: Scenic caves exploration.\r\nDay 6: Departure.'),
(5, 5, 'Day 1: Arrival, city tour of Port Blair. \r\nDay 2: Visit North Bay Island for water sports.\r\nDay 3: Havelock Island, Radhanagar Beach.\r\nDay 4: Explore Neil Island, natural bridge.\r\nDay 5: Baratang Island excursion.\r\nDay 6: Leisure day at the resort.\r\nDay 7: Departure.', 'Coral Reef Resort', 'Ferry and Bus', '07:30:00', 'Day 1: City exploration.\r\nDay 2: Family water sports.\r\nDay 3: Beach activities.\r\nDay 4: Nature walks. \r\nDay 5: Scenic tours.\r\nDay 6: Relaxation day.\r\nDay 7: Departure.'),
(10, 11, 'Day 1: Arrival at Srinagar, check-in at hotel. Visit Dal Lake and Mughal Gardens.\nDay 2: Full-day trip to Gulmarg, experience cable car ride and snow activities.\nDay 3: Visit Pahalgam for nature walks, Betaab Valley, and Aru Valley.\nDay 4: Visit Sonamarg, enjoy the mesmerizing Thajiwas Glacier.\nDay 5: Return to Srinagar, visit Shankaracharya Temple and departure.', 'SeaShell Inn', 'Ferry and Road', '09:00:00', 'Sightseeing, Shikara ride, Snow activities, Nature walks'),
(11, 12, 'Day 1: Arrival at Srinagar, enjoy a Shikara ride on Dal Lake, visit Mughal Gardens.\nDay 2: Full-day excursion to Gulmarg for snow activities.\nDay 3: Visit to Pahalgam, Betaab Valley, and Baisaran.\nDay 4: Explore Sonamarg and enjoy Thajiwas Glacier.\nDay 5: Visit Amarnath Cave (seasonal), Yatra tour.\nDay 6: Enjoy Shankaracharya Temple visit.\nDay 7: Departure from Srinagar.', 'Taj Exotica Resort', 'Flight and Private Car', '08:00:00', 'Sightseeing \r\nShikara ride, \r\nSnow activities \r\nAmarnath Cave visit'),
(12, 13, 'Day 1: Arrival at Jaipur, visit City Palace and Hawa Mahal.\nDay 2: Explore Amber Fort, Jantar Mantar, and Jal Mahal.\nDay 3: Visit Nahargarh Fort, explore local markets.\nDay 4: Visit the Birla Temple and departure.', 'Hotel Jaipur Palace', 'Car and Bus', '10:00:00', 'Sightseeing \r\nCultural exploration \r\nTemple visits'),
(13, 14, 'Day 1: Arrival at Jaipur, visit City Palace.\nDay 2: Explore Amber Fort, Jantar Mantar, and Jal Mahal.\nDay 3: Visit Hawa Mahal, Albert Hall Museum.\nDay 4: Visit Udaipur, City Palace, Lake Pichola.\nDay 5: Explore Mehrangarh Fort, Jaswant Thada in Jodhpur.\nDay 6: Visit Pushkar and departure.', 'The Oberoi Rajvilas', 'Car and Train', '07:00:00', 'Sightseeing, Fort and Palace visits, Cultural tours'),
(14, 15, 'Day 1: Arrival & Resort Check-in \r\nDay 2: Scuba Diving & Island Hopping \r\nDay 3: Snorkeling & Dolphin Cruise \r\nDay 4: Relaxation & Spa\r\nDay 5: Local Market Tour\r\nDay 6: Departure', 'Sun Siyam Overwater Villa', 'Private Speedboat', '10:00:00', 'Scuba Diving, Snorkeling, Dolphin Watching, Spa, Island Tours'),
(15, 16, 'Day 1: Arrival & Hotel Check-in\r\nDay 2: Snorkeling & Beach Activities \r\nDay 3: Local Island Tour\r\nDay 4: Sunset Cruise\r\nDay 5: Departure', 'Beachfront Paradise Resort', 'Shared Ferry', '11:30:00', 'Snorkeling, Island Hopping, Sunset Cruise, Beach Games'),
(16, 17, 'Day 1: Arrival & Beachside Resort Check-in\r\nDay 2: North Goa Tour & Water Sports\r\nDay 3: South Goa Tour & Cruise\r\nDay 4: Leisure Day\r\nDay 5: Departure', 'Taj Exotica Goa', 'Private Car', '09:00:00', 'Water Sports, Sightseeing, Beach Parties, Sunset Cruise'),
(17, 18, 'Day 1: Arrival & Hotel Check-in  \r\nDay 2: Scuba Diving & Water Adventure\r\nDay 3: Trekking & River Cruise\r\nDay 4: Departure', 'The Park Goa', 'Bike Rental', '10:30:00', 'Scuba Diving, Trekking, Night Market, Casino Visit'),
(18, 19, 'Day 1: Arrival in Zurich & Scenic Train Ride\r\nDay 2: Mt. Titlis & Lucerne \r\nDay 3: Jungfraujoch Excursion\r\nDay 4: Geneva City Tour\r\nDay 5: Zermatt & Matterhorn Visit\r\nDay 6: Glacier Express Ride\r\nDay 7: Free Day\r\nDay 8: Departure', 'Grand Hotel Zermatt', 'Swiss Rail Pass', '08:00:00', 'Cable Car Ride, Mountain Trek, Scenic Train, Glacier Visit'),
(19, 20, 'Day 1: Arrival & Lake Geneva Visit\r\nDay 2: Glacier Express Ride\r\nDay 3: Visit Interlaken & Lauterbrunnen\r\nDay 4: Lucerne & Chapel Bridge Tour\r\nDay 5: Swiss Chocolate Factory Tour\r\nDay 6: Rhine Falls & Zurich Old Town\r\nDay 7: Departure', 'Bürgenstock Resort Lucerne', 'Luxury Bus', '09:30:00', 'Boat Ride, Scenic Train, Chocolate Tour, Rhine Falls Visit');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_reference` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('Credit Card','Debit Card','UPI','Net Banking') NOT NULL,
  `card_number` varchar(16) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Completed','Pending','Failed') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `user_id`, `booking_reference`, `amount`, `payment_method`, `card_number`, `payment_date`, `status`) VALUES
(1, 1, 'REF677bbdf39ced0', 200.00, 'Credit Card', '1234567899906789', '2025-01-06 11:26:43', 'Completed'),
(2, 1, 'REF677bc02e10834', 200.00, 'Credit Card', '1234567899906789', '2025-01-06 11:36:14', 'Completed'),
(3, 1, 'REF677bc089043cd', 200.00, 'Credit Card', '1234567899906789', '2025-01-06 11:37:45', 'Completed'),
(4, 1, 'REF677bc3fe93d2e', 18000.00, 'Credit Card', '1234567890123456', '2025-01-06 11:52:51', 'Completed'),
(5, 1, 'REF67811c9bc5dd7', 1500.00, 'Credit Card', '1234567890123456', '2025-01-10 13:12:09', 'Completed'),
(6, 1, 'REF67827917e7ae0', 15000.00, 'Credit Card', '1234567899990123', '2025-01-11 13:58:47', 'Completed'),
(7, 1, 'REF6782795f66ca5', 15000.00, 'Credit Card', '1234567899990123', '2025-01-11 13:59:59', 'Completed'),
(8, 1, 'REF678279d4e654e', 15000.00, 'Credit Card', '1234567899990123', '2025-01-11 14:01:56', 'Completed'),
(9, 1, 'REF678279d4e654e', 15000.00, 'Credit Card', '1234567899990123', '2025-01-11 14:01:56', 'Completed'),
(10, 1, 'REF67827a7d4ffb8', 7500.00, 'Debit Card', '1234567890123456', '2025-01-11 14:04:45', 'Completed'),
(11, 1, 'REF67827aff76d49', 7500.00, 'Debit Card', '1234567890123456', '2025-01-11 14:06:55', 'Completed'),
(12, 1, 'REF67827c7576422', 18000.00, 'Credit Card', '1234567890123456', '2025-01-11 14:13:23', 'Completed'),
(13, 1, 'REF678491a61e6e5', 18000.00, 'Credit Card', '1234567890123456', '2025-01-13 04:08:23', 'Completed'),
(14, 1, 'REF67891497a0ef0', 4800.00, 'Credit Card', '1234567890123456', '2025-01-16 14:16:09', 'Completed'),
(15, 1, 'REF678923e903ccb', 640.00, 'Credit Card', '1234567899012345', '2025-01-16 15:21:31', 'Completed'),
(16, 8, 'REF6789c74f33f66', 10000.00, 'Credit Card', '1234567890123456', '2025-01-17 02:58:23', 'Completed'),
(17, 1, 'REF678b3058dafb3', 20000.00, 'Credit Card', '1234567890123456', '2025-01-18 04:38:48', 'Completed'),
(18, 1, 'BOOK-6798e2a5cc7bc2.04075401', 108000.00, 'Credit Card', '1234567890123456', '2025-01-28 13:59:16', 'Completed'),
(19, 1, 'BOOK-6798e2a5cc7bc2.04075401', 108000.00, 'Credit Card', '1234567890123456', '2025-01-28 14:01:05', 'Completed'),
(20, 1, 'REF6798e46900af1', 1000.00, 'Credit Card', '1234567890123456', '2025-01-28 14:06:55', 'Completed'),
(21, 1, 'REF6798e46900af1', 1000.00, 'Credit Card', '1234567890123456', '2025-01-28 14:09:57', 'Completed'),
(22, 1, 'REF6798e46900af1', 1000.00, 'Credit Card', '1234567890123456', '2025-01-28 14:10:04', 'Completed'),
(23, 1, 'REF6798e58db32d0', 1000.00, 'Credit Card', '1234567812345690', '2025-01-28 14:11:43', 'Completed'),
(24, 1, 'REF6798e58db32d0', 1000.00, 'Credit Card', '1234567812345690', '2025-01-28 14:15:11', 'Completed'),
(25, 1, 'FLIGHT-6798EA72DB0EB1.68745921', 21200.00, 'Credit Card', '1234567890123456', '2025-01-28 14:32:34', 'Completed'),
(26, 1, 'FLIGHT-6798EB3CE64439.68665519', 21200.00, 'Credit Card', '1234567890123456', '2025-01-28 14:35:57', 'Completed'),
(27, 1, 'FLIGHT-6798ECA6C78532.19775386', 21200.00, 'Credit Card', '1234567890123456', '2025-01-28 14:41:56', 'Completed'),
(28, 1, 'REF6798f3137f302', 4800.00, 'Credit Card', '1234567890123456', '2025-01-28 15:09:20', 'Completed'),
(29, 1, 'REF6798f3137f302', 4800.00, 'Credit Card', '1234567890123456', '2025-01-28 15:12:23', 'Completed'),
(30, 1, 'REF6798f6af766ab', 6000.00, 'Credit Card', '1234567890123456', '2025-01-28 15:24:45', 'Completed'),
(31, 1, 'BV0E9F45C2', 25000.00, 'Credit Card', '1234567890123456', '2025-01-30 15:55:04', 'Completed'),
(32, 9, 'FLIGHT-679F10A58FAF65.89609788', 22500.00, 'Credit Card', '1234567890123456', '2025-02-02 06:29:06', 'Completed'),
(33, 9, 'REF679f116f1c829', 3600.00, 'Credit Card', '1234567890123456', '2025-02-02 06:32:27', 'Completed'),
(34, 9, 'BOOK-679f14f96cbc60.02313467', 108000.00, 'Credit Card', '1234567890123456', '2025-02-02 06:47:32', 'Completed'),
(35, 9, 'REF679f154ea8626', 8400.00, 'Credit Card', '1234568900000000', '2025-02-02 06:49:00', 'Completed'),
(36, 9, 'BVD08DAA06', 50000.00, 'Credit Card', '1234567890123456', '2025-02-02 06:54:09', 'Completed'),
(37, 10, 'BOOK-67a2347609c157.85302597', 96000.00, 'Credit Card', '1234567890098765', '2025-02-04 15:38:47', 'Completed'),
(38, 1, 'BV5B1D7DD5', 30000.00, 'Credit Card', '1234567890123456', '2025-02-06 11:22:36', 'Completed'),
(39, 1, 'BV480DA5B3', 25000.00, 'Credit Card', '1230987654321345', '2025-02-06 11:31:40', 'Completed'),
(40, 2, 'BVCEAB911E', 25000.00, 'Credit Card', '0987654321123456', '2025-02-06 11:33:14', 'Completed'),
(41, 2, 'BVCEAB911E', 25000.00, 'Credit Card', '0987654321123456', '2025-02-06 11:46:21', 'Completed'),
(42, 10, 'BVD53DCA39', 40000.00, 'Credit Card', '3490340572034752', '2025-02-06 11:52:59', 'Completed'),
(43, 2, 'BV0F0A94EA', 30000.00, 'Credit Card', '2358992803489342', '2025-02-06 12:15:12', 'Completed'),
(44, 2, 'BVF77BCB93', 40000.00, 'Credit Card', '2981732887912387', '2025-02-06 13:18:32', 'Completed'),
(45, 2, 'BVCED09DA9', 40000.00, 'Debit Card', '3412341279812390', '2025-02-06 13:20:01', 'Completed'),
(46, 1, 'BVA2BEF1DF', 25000.00, 'Credit Card', '2342978345980234', '2025-02-23 06:10:57', 'Completed'),
(47, 2, 'BVC428182A', 40000.00, 'Credit Card', '4523452394523452', '2025-03-05 14:50:16', 'Completed'),
(48, 2, 'BVD94634C0', 25000.00, 'Credit Card', '8979079789078987', '2025-03-06 10:49:23', 'Completed'),
(49, 1, 'FLIGHT-67C9BC4C02AC33.97540177', 5000.00, 'Credit Card', '1794329081239713', '2025-03-06 15:16:35', 'Completed'),
(50, 1, 'FLIGHT-67C9BCAB656514.60130534', 22500.00, 'Credit Card', '7890524928043875', '2025-03-06 15:22:48', 'Completed'),
(51, 1, 'FLIGHT-67C9BCAB656514.60130534', 22500.00, 'Credit Card', '7890524928043875', '2025-03-06 16:02:53', 'Completed'),
(52, 1, 'FLIGHT-67C9BCAB656514.60130534', 22500.00, 'Credit Card', '7890524928043875', '2025-03-06 16:02:59', 'Completed'),
(53, 1, 'FLIGHT-67C9BCAB656514.60130534', 22500.00, 'Credit Card', '7890524928043875', '2025-03-06 16:03:12', 'Completed'),
(54, 1, 'FLIGHT-67C9C7689E30B8.40916885', 8000.00, 'Credit Card', '7853423409409423', '2025-03-06 16:04:04', 'Completed'),
(55, 1, 'FLIGHT-67C9C7689E30B8.40916885', 8000.00, 'Credit Card', '7853423409409423', '2025-03-06 16:04:49', 'Completed'),
(56, 1, 'FLIGHT-67C9C7689E30B8.40916885', 8000.00, 'Credit Card', '7853423409409423', '2025-03-06 16:10:13', 'Completed'),
(57, 1, 'FLIGHT-67C9CCE7BE3949.44412556', 30000.00, 'Credit Card', '7901438790189745', '2025-03-06 16:38:49', 'Completed'),
(58, 1, 'FLIGHT-67C9D079868853.25836713', 4000.00, 'Credit Card', '5879879878787434', '2025-03-06 16:42:42', 'Completed'),
(59, 1, 'FLIGHT-67C9D22FEEB7C7.96748720', 50000.00, 'Credit Card', '4323545434453425', '2025-03-06 16:49:59', 'Completed'),
(60, 1, 'REF67ca78b616148', 3600.00, 'Credit Card', '8793428928793487', '2025-03-07 04:41:23', 'Completed'),
(61, 2, 'FLIGHT-67CAE622266686.31610266', 11000.00, 'Credit Card', '9047529234452345', '2025-03-07 12:27:25', 'Completed'),
(62, 2, 'REF67cae6499f68d', 1700.00, 'Credit Card', '3534345434543523', '2025-03-07 12:28:00', 'Completed'),
(63, 2, 'REF67cbc0e067d70', 1800.00, 'Credit Card', '9835220974570234', '2025-03-08 04:00:55', 'Completed'),
(64, 2, 'FLIGHT-67CBC13AE48B42.52972781', 4500.00, 'Credit Card', '7983258920349853', '2025-03-08 04:02:11', 'Completed'),
(65, 2, 'BOOK-67cbc16e496a01.46211418', 136500.00, 'Credit Card', '6786565667567678', '2025-03-08 04:03:04', 'Completed'),
(66, 2, 'REF67cbc19e3b2e6', 3600.00, 'Credit Card', '8794328091230879', '2025-03-08 04:03:51', 'Completed'),
(67, 2, 'BVCE0D4A61', 80000.00, 'Credit Card', '3241234123412341', '2025-03-08 04:04:51', 'Completed'),
(68, 1, 'FLIGHT-67DAC328DF7DC8.17854064', 71.60, 'Credit Card', '1739828794128394', '2025-03-19 13:14:34', 'Completed'),
(69, 1, 'FLIGHT-67DAC68FD91812.22393017', 17828.40, 'Debit Card', '2387947190237894', '2025-03-19 13:29:04', 'Completed'),
(70, 1, 'FLIGHT-67DAC7219C3897.97865581', 17828.40, 'Credit Card', '7983428978793208', '2025-03-19 13:31:22', 'Completed'),
(71, 1, 'FLIGHT-67DAC92ACFC569.85518270', 40649.25, 'Credit Card', '2438934895020934', '2025-03-19 13:40:07', 'Completed'),
(72, 1, 'FLIGHT-67DAD61EE290F6.71961461', 16259.70, 'Credit Card', '4983975238945720', '2025-03-19 14:35:20', 'Completed'),
(73, 1, 'FLIGHT-67DAD6712947F9.03773058', 16259.70, 'Credit Card', '3495287345092342', '2025-03-19 14:36:41', 'Completed'),
(74, 1, 'FLIGHT-67DAEE2338F6B2.51164924', 16259.70, 'Credit Card', '8459273409857230', '2025-03-19 16:17:58', 'Completed'),
(75, 1, 'FLIGHT-67DAEF25DA6198.67869653', 20868.70, 'Credit Card', '8792534870934870', '2025-03-19 16:22:07', 'Completed'),
(76, 2, 'FLIGHT-67DB793D097C23.76711318', 16259.70, 'Credit Card', '2589073940587239', '2025-03-20 02:12:20', 'Completed'),
(77, 2, 'FLIGHT-67DB9BE1D964F2.80446062', 16259.70, 'Credit Card', '3284912734809123', '2025-03-20 04:39:10', 'Completed'),
(78, 2, 'FLIGHT-67DCF66E670356.84123710', 17828.40, 'Credit Card', '5932489750283790', '2025-03-21 05:17:49', 'Completed'),
(79, 2, 'FLIGHT-67DCF7629DBE49.98582764', 17828.40, 'Credit Card', '5487094854457054', '2025-03-21 05:22:22', 'Completed'),
(80, 2, 'FLIGHT-67DCFCE20F05B9.86821672', 17828.40, 'Debit Card', '4327091897134289', '2025-03-21 05:45:16', 'Completed'),
(81, 2, 'FLIGHT-67DCFEC8D138E5.90704842', 18535.56, 'Credit Card', '3563456345634563', '2025-03-21 05:53:24', 'Completed'),
(82, 2, 'FLIGHT-67DD33EE51DDC1.30201451', 26742.60, 'Credit Card', '5978342079528370', '2025-03-21 09:40:07', 'Completed'),
(83, 2, 'FLIGHT-67DD347123B333.60293379', 27134.79, 'Credit Card', '3248952349057209', '2025-03-21 09:42:19', 'Completed'),
(84, 2, 'REF67dd35bd1f533', 2000.00, 'Credit Card', '9587420957234905', '2025-03-21 09:47:49', 'Completed'),
(85, 1, 'REF67e0272080ab3', 2400.00, 'Debit Card', '8791324089372148', '2025-03-23 15:22:20', 'Completed'),
(86, 11, 'FLIGHT-67E02831D126B6.31173138', 46463.40, 'Credit Card', '1234789891327048', '2025-03-23 15:26:53', 'Completed'),
(87, 11, 'BOOK-67e189327bd087.56372424', 33000.00, 'Credit Card', '2323223232323232', '2025-03-24 16:33:01', 'Completed'),
(88, 11, 'REF67e189578008c', 2400.00, 'Credit Card', '2435234523452345', '2025-03-24 16:33:34', 'Completed'),
(89, 11, 'BV8D92AB53', 180000.00, 'Credit Card', '2323232323232322', '2025-03-24 16:34:25', 'Completed'),
(90, 11, 'REF67e18d70f07ba', 4200.00, 'Credit Card', '4234234234234234', '2025-03-24 16:51:03', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `tour_bookings`
--

CREATE TABLE `tour_bookings` (
  `booking_id` int(11) NOT NULL,
  `package_id` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `payment_status` varchar(200) DEFAULT 'Pending',
  `booking_reference` varchar(255) DEFAULT NULL,
  `passenger_names` text DEFAULT NULL,
  `passenger_ages` text DEFAULT NULL,
  `user_id` int(10) DEFAULT NULL,
  `source_selected` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tour_bookings`
--

INSERT INTO `tour_bookings` (`booking_id`, `package_id`, `total_price`, `username`, `email`, `phone_number`, `payment_status`, `booking_reference`, `passenger_names`, `passenger_ages`, `user_id`, `source_selected`) VALUES
(10, 1, 50000.00, 'user1', 'user@123.com', '9321765447', 'Pending', 'BVDA30F0CB', 'atharva,gotya', '12,23', NULL, ''),
(24, 1, 25000.00, 'user1', 'user@123.com', '9321765447', 'Confirmed', 'BVA2BEF1DF', 'atharva', '34', 1, ''),
(28, 13, 25000.00, 'user2', 'user2@gmail.com', '', 'Confirmed', 'BVD94634C0', 'gotya', '67', 2, 'pune'),
(29, 13, 25000.00, '', '', '', 'Pending', 'BVACD3573B', 'gotya', '12', 0, 'delhi'),
(31, 19, 180000.00, 'atharvaaa_0', 'vementer69@proton.me', '9321765447', 'Confirmed', 'BV8D92AB53', 'gotya', '23', 11, 'Mumbai');

-- --------------------------------------------------------

--
-- Table structure for table `tour_packages`
--

CREATE TABLE `tour_packages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `source` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `duration` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `inclusions` text DEFAULT NULL,
  `image_url` varchar(255) NOT NULL,
  `popular` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tour_packages`
--

INSERT INTO `tour_packages` (`id`, `name`, `source`, `destination`, `duration`, `price`, `inclusions`, `image_url`, `popular`) VALUES
(1, 'Andaman Paradise', 'Chennai,mumbai, delhi', 'Andaman and Nicobar', '5 Days', 25000.00, 'Flights, Luxury Hotel, Meals, Sightseeing', 'images/andaman_paradise.jpg', 0),
(2, 'Scenic Andamans', 'Kolkata,Delhi,Mumbai', 'Andaman and Nicobar', '7 Days', 40000.00, 'Cruise, Beach Resorts, Local Cuisine, Adventure Sports', 'images/scenic_andaman.avif', 1),
(3, 'Budget Andamans', 'Delhi, Mumbai, Pune', 'Andaman and Nicobar', '4 Days', 18000.00, 'Flight, Budget Hotel, Meals, Local Tours', 'images/budget_andaman.jpg', 1),
(4, 'Premium Andamans', 'Mumbai,Delhi,Kolkata', 'Andaman and Nicobar', '6 Days', 55000.00, 'Luxury Cruise, 5-Star Resort, All-Inclusive, Private Tours', 'images/premium_andaman.jpg', 1),
(5, 'Romantic Getaway', 'Bangalore,Mumbai,Chennai', 'Andaman and Nicobar', '3 Days', 30000.00, 'Flights, Beachside Villas, Candlelight Dinner, Sightseeing', 'images/romantic_andaman.jpg', 1),
(11, 'Jammu and Kashmir Adventure', 'mumbai, pune, navi mumbai, thane, indore, surat , gandhinagar, chennai, bangalore, delhi', 'Jammu and Kashmir', '5 Days', 30000.00, 'Sightseeing, Shikara ride, Snow activities', 'images/kashmir_adventure.jpg', 1),
(12, 'Jammu and Kashmir Honeymoon', 'mumbai, delhi, pune', 'Jammu and Kashmir', '7 Days', 45000.00, 'Sightseeing, Shikara ride, Snow activities, Amarnath Cave visit', 'images/romantic_jammu.webp', 1),
(13, 'Rajasthan Cultural Tour', 'mumbai, delhi, bangalore, pune, chennai', 'Rajasthan', '4 Days', 25000.00, 'Sightseeing, Cultural exploration, Temple visits', 'images/cultural_rajasthan.png', 1),
(14, 'Rajasthan Heritage Tour', 'mumbai, delhi, pune, nashik, nagpur, indore, surat, bangalore', 'Rajasthan', '6 Days', 35000.00, 'Sightseeing, Fort and Palace visits, Cultural tours', 'images/rajasthan_heritage.WEBP', 1),
(15, 'Maldives Luxury Escape', 'Mumbai, Delhi, Pune, Nashik', 'Maldives', '5 Nights / 6 Days', 150000.00, 'Overwater Villa, Scuba Diving, Island Hopping, All Meals', 'images/maldives_luxury.webp', 1),
(16, 'Maldives Budget Getaway', 'Mumbai, Pune, Nashik, Nagpur', 'Maldives', '4 Nights / 5 Days', 80000.00, 'Beachfront Hotel, Snorkeling, Local Island Tour, Breakfast', 'images/maldives_budget.jpg', 1),
(17, 'Goa Beach Retreat', 'Pune, Nashik, Delhi, Prayagraj', 'Goa', '4 Nights / 5 Days', 40000.00, 'Beach Resort, Sightseeing, Water Sports, Nightlife', 'images/goa_beach.jpg', 1),
(18, 'Goa Adventure Tour', 'Mumbai,Pune,Thane,Kalyan', 'Goa', '3 Nights / 4 Days', 35000.00, 'Scuba Diving, Trekking, Night Market, River Cruise', 'images/goa_adventure.jpg', 1),
(19, 'Swiss Alps Adventure', 'Mumbai,Pune', 'Switzerland', '7 Nights / 8 Days', 180000.00, 'Luxury Stay, Mountain Excursions, Swiss Rail Pass, Local Tours', 'images/swiss_alps.webp', 1),
(20, 'Switzerland Scenic Tour', 'Mumbai,Pune', 'Switzerland', '6 Nights / 7 Days', 160000.00, 'Lake Geneva, Glacier Express, Lucerne, Swiss Chocolate Tour', 'images/swiss_scenic.webp', 1);

-- --------------------------------------------------------

--
-- Table structure for table `trains`
--

CREATE TABLE `trains` (
  `train_id` int(11) NOT NULL,
  `train_no` varchar(50) NOT NULL,
  `train_name` varchar(255) NOT NULL,
  `source` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `departure_platform` varchar(10) NOT NULL,
  `arrival_platform` varchar(10) NOT NULL,
  `departure_date` date NOT NULL,
  `first_tier_ac_price` decimal(10,2) NOT NULL,
  `second_tier_ac_price` decimal(10,2) NOT NULL,
  `third_tier_ac_price` decimal(10,2) NOT NULL,
  `sleeper_price` decimal(10,2) NOT NULL,
  `travel_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trains`
--

INSERT INTO `trains` (`train_id`, `train_no`, `train_name`, `source`, `destination`, `departure_time`, `arrival_time`, `departure_platform`, `arrival_platform`, `departure_date`, `first_tier_ac_price`, `second_tier_ac_price`, `third_tier_ac_price`, `sleeper_price`, `travel_date`) VALUES
(1, '101', 'Express Train 101', 'Mumbai', 'Delhi', '2025-03-29 12:00:00', '2025-03-29 20:00:00', 'Platform 1', 'Platform 2', '2025-04-08', 1000.00, 800.00, 600.00, 400.00, NULL),
(2, '12345', 'Mumbai Express', 'Mumbai', 'Delhi', '2025-03-15 10:00:00', '2025-03-15 16:00:00', 'Platform 1', 'Platform 2', '2025-03-25', 1500.00, 1000.00, 800.00, 500.00, NULL),
(3, '67890', 'Delhi Superfast', 'Mumbai', 'Delhi', '2025-03-26 13:00:00', '2025-03-26 19:00:00', 'Platform 3', 'Platform 4', '2025-03-26', 1600.00, 1100.00, 850.00, 600.00, NULL),
(4, '11223', 'Golden Mail', 'Mumbai', 'Delhi', '2025-03-27 14:00:00', '2025-03-27 20:30:00', 'Platform 5', 'Platform 6', '2025-03-27', 1700.00, 1200.00, 900.00, 650.00, NULL),
(5, '44556', 'Royal Express', 'Mumbai', 'Delhi', '2025-04-05 13:00:00', '2025-04-06 08:30:00', 'Platform 7', 'Platform 8', '2025-04-15', 1800.00, 1300.00, 950.00, 700.00, NULL),
(6, '78901', 'Shatabdi Fast', 'Mumbai', 'Delhi', '2025-03-29 16:00:00', '2025-03-29 22:00:00', 'Platform 9', 'Platform 1', '2025-03-29', 1900.00, 1400.00, 1000.00, 750.00, NULL),
(7, '103', 'Sahyadri Express', 'Mumbai', 'Pune', '2025-03-29 16:00:00', '2025-03-29 19:00:00', 'Platform 3', 'Platform 5', '2025-03-29', 1700.00, 1200.00, 900.00, 350.00, '2025-01-29'),
(8, '104', 'Deccan Queen', 'Mumbai', 'Pune', '2025-03-29 20:00:00', '2025-03-29 23:00:00', 'Platform 4', 'Platform 6', '2025-03-29', 1800.00, 1300.00, 950.00, 380.00, '2025-01-29'),
(9, '101', 'Mumbai Express', 'Mumbai', 'Pune', '2025-03-30 10:00:00', '2025-03-30 13:00:00', 'Platform 1', 'Platform 3', '2025-03-30', 1500.00, 1000.00, 800.00, 300.00, '2025-01-30'),
(10, '102', 'Western Star', 'Mumbai', 'Pune', '2025-03-30 12:30:00', '2025-03-30 15:30:00', 'Platform 2', 'Platform 4', '2025-03-30', 1600.00, 1100.00, 850.00, 320.00, '2025-01-30'),
(11, '103', 'Sahyadri Express', 'Mumbai', 'Pune', '2025-03-30 16:00:00', '2025-03-30 19:00:00', 'Platform 3', 'Platform 5', '2025-03-30', 1700.00, 1200.00, 900.00, 350.00, '2025-01-30'),
(12, '104', 'Deccan Queen', 'Mumbai', 'Pune', '2025-03-30 20:00:00', '2025-03-30 23:00:00', 'Platform 4', 'Platform 6', '2025-03-30', 1800.00, 1300.00, 950.00, 380.00, '2025-01-30'),
(13, '201', 'Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-28 09:00:00', '2025-03-28 21:00:00', 'Platform 1', 'Platform 8', '2025-03-28', 2500.00, 1800.00, 1500.00, 500.00, '2025-01-28'),
(14, '202', 'Mumbai Shatabdi', 'Mumbai', 'Delhi', '2025-03-28 10:30:00', '2025-03-29 00:30:00', 'Platform 2', 'Platform 9', '2025-03-28', 2700.00, 1900.00, 1600.00, 550.00, '2025-01-28'),
(15, '201', 'Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-29 09:00:00', '2025-03-29 21:00:00', 'Platform 1', 'Platform 8', '2025-03-29', 2500.00, 1800.00, 1500.00, 500.00, '2025-01-29'),
(16, '202', 'Mumbai Shatabdi', 'Mumbai', 'Delhi', '2025-03-29 10:30:00', '2025-03-30 00:30:00', 'Platform 2', 'Platform 9', '2025-03-29', 2700.00, 1900.00, 1600.00, 550.00, '2025-01-29'),
(17, '201', 'Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-30 09:00:00', '2025-03-30 21:00:00', 'Platform 1', 'Platform 8', '2025-03-30', 2500.00, 1800.00, 1500.00, 500.00, '2025-01-30'),
(18, '202', 'Mumbai Shatabdi', 'Mumbai', 'Delhi', '2025-03-30 10:30:00', '2025-03-31 00:30:00', 'Platform 2', 'Platform 9', '2025-03-30', 2700.00, 1900.00, 1600.00, 550.00, '2025-01-30'),
(19, '301', 'Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-28 11:00:00', '2025-03-28 23:00:00', 'Platform 1', 'Platform 8', '2025-03-28', 2500.00, 1800.00, 1500.00, 500.00, '2025-01-28'),
(20, '302', 'Mumbai Shatabdi', 'Delhi', 'Mumbai', '2025-03-28 12:30:00', '2025-03-29 02:30:00', 'Platform 2', 'Platform 9', '2025-03-28', 2700.00, 1900.00, 1600.00, 550.00, '2025-01-28'),
(21, '301', 'Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-29 11:00:00', '2025-03-29 23:00:00', 'Platform 1', 'Platform 8', '2025-03-29', 2500.00, 1800.00, 1500.00, 500.00, '2025-01-29'),
(22, '302', 'Mumbai Shatabdi', 'Delhi', 'Mumbai', '2025-03-29 12:30:00', '2025-03-30 02:30:00', 'Platform 2', 'Platform 9', '2025-03-29', 2700.00, 1900.00, 1600.00, 550.00, '2025-01-29'),
(23, '301', 'Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-30 11:00:00', '2025-03-30 23:00:00', 'Platform 1', 'Platform 8', '2025-03-30', 2500.00, 1800.00, 1500.00, 500.00, '2025-01-30'),
(24, '302', 'Mumbai Shatabdi', 'Delhi', 'Mumbai', '2025-03-30 12:30:00', '2025-03-31 02:30:00', 'Platform 2', 'Platform 9', '2025-03-30', 2700.00, 1900.00, 1600.00, 550.00, '2025-01-30'),
(25, '1011', 'Mumbai Express', 'Mumbai', 'Pune', '2025-03-28 10:00:00', '2025-03-28 13:00:00', 'Platform 1', 'Platform 3', '2025-03-28', 1500.00, 1000.00, 800.00, 300.00, '2025-01-28'),
(26, '102', 'Western Star', 'Mumbai', 'Pune', '2025-03-28 12:30:00', '2025-03-28 15:30:00', 'Platform 2', 'Platform 4', '2025-03-28', 1600.00, 1100.00, 850.00, 320.00, '2025-01-28'),
(27, '103', 'Sahyadri Express', 'Mumbai', 'Pune', '2025-03-28 16:00:00', '2025-03-28 19:00:00', 'Platform 3', 'Platform 5', '2025-03-28', 1700.00, 1200.00, 900.00, 350.00, '2025-01-28'),
(28, '104', 'Deccan Queen', 'Mumbai', 'Pune', '2025-03-28 20:00:00', '2025-03-28 23:00:00', 'Platform 4', 'Platform 6', '2025-03-28', 1800.00, 1300.00, 950.00, 380.00, '2025-01-28'),
(29, '101', 'Mumbai Express', 'Mumbai', 'Pune', '2025-03-29 10:00:00', '2025-03-29 13:00:00', 'Platform 1', 'Platform 3', '2025-03-29', 1500.00, 1000.00, 800.00, 300.00, '2025-01-29'),
(30, '102', 'Western Star', 'Mumbai', 'Pune', '2025-03-29 12:30:00', '2025-03-29 15:30:00', 'Platform 2', 'Platform 4', '2025-03-29', 1600.00, 1100.00, 850.00, 320.00, '2025-01-29'),
(31, '12247', 'Mumbai Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-26 16:00:00', '2025-03-27 08:00:00', '5', '2', '2025-03-26', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-26'),
(32, '12951', 'Mumbai New Delhi SF Express', 'Mumbai', 'Delhi', '2025-03-26 18:30:00', '2025-03-27 10:15:00', '6', '3', '2025-03-26', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-26'),
(33, '22221', 'Mumbai Tejas Express', 'Mumbai', 'Delhi', '2025-03-26 20:00:00', '2025-03-27 12:00:00', '4', '1', '2025-03-26', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-26'),
(34, '11029', 'Koyna Express', 'Mumbai', 'Pune', '2025-03-26 07:00:00', '2025-03-26 11:00:00', '3', '2', '2025-03-26', 1500.00, 1200.00, 900.00, 400.00, '2025-03-26'),
(35, '12127', 'Mumbai Pune Intercity', 'Mumbai', 'Pune', '2025-03-26 09:30:00', '2025-03-26 13:00:00', '2', '4', '2025-03-26', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-26'),
(36, '22105', 'Indrayani Express', 'Mumbai', 'Pune', '2025-03-26 17:00:00', '2025-03-26 20:45:00', '5', '3', '2025-03-26', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-26'),
(37, '12128', 'Pune Mumbai Intercity', 'Pune', 'Mumbai', '2025-03-26 06:00:00', '2025-03-26 09:30:00', '2', '3', '2025-03-26', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-26'),
(38, '11030', 'Koyna Express', 'Pune', 'Mumbai', '2025-03-26 11:30:00', '2025-03-26 15:30:00', '4', '1', '2025-03-26', 1500.00, 1200.00, 900.00, 400.00, '2025-03-26'),
(39, '22106', 'Indrayani Express', 'Pune', 'Mumbai', '2025-03-26 21:00:00', '2025-03-27 00:30:00', '5', '4', '2025-03-26', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-26'),
(40, '12494', 'Darshan Express', 'Delhi', 'Pune', '2025-03-26 14:00:00', '2025-03-27 10:00:00', '5', '2', '2025-03-26', 4200.00, 3000.00, 2300.00, 950.00, '2025-03-26'),
(41, '12148', 'Nizamuddin Pune Express', 'Delhi', 'Pune', '2025-03-26 19:45:00', '2025-03-27 15:30:00', '6', '3', '2025-03-26', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-26'),
(42, '12780', 'Goa Express', 'Delhi', 'Pune', '2025-03-26 22:30:00', '2025-03-27 17:45:00', '3', '1', '2025-03-26', 4700.00, 3400.00, 2700.00, 1100.00, '2025-03-26'),
(43, '12952', 'New Delhi Mumbai SF Express', 'Delhi', 'Mumbai', '2025-03-26 16:30:00', '2025-03-27 10:15:00', '4', '2', '2025-03-26', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-26'),
(44, '22222', 'Delhi Tejas Express', 'Delhi', 'Mumbai', '2025-03-26 20:30:00', '2025-03-27 12:30:00', '5', '3', '2025-03-26', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-26'),
(45, '12248', 'Delhi Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-26 21:00:00', '2025-03-27 13:00:00', '6', '1', '2025-03-26', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-26'),
(46, '12247', 'Mumbai Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-27 16:00:00', '2025-03-28 08:00:00', '5', '2', '2025-03-27', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-27'),
(47, '12951', 'Mumbai New Delhi SF Express', 'Mumbai', 'Delhi', '2025-03-27 18:30:00', '2025-03-28 10:15:00', '6', '3', '2025-03-27', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-27'),
(48, '22221', 'Mumbai Tejas Express', 'Mumbai', 'Delhi', '2025-03-27 20:00:00', '2025-03-28 12:00:00', '4', '1', '2025-03-27', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-27'),
(49, '11029', 'Koyna Express', 'Mumbai', 'Pune', '2025-03-27 07:00:00', '2025-03-27 11:00:00', '3', '2', '2025-03-27', 1500.00, 1200.00, 900.00, 400.00, '2025-03-27'),
(50, '12127', 'Mumbai Pune Intercity', 'Mumbai', 'Pune', '2025-03-27 09:30:00', '2025-03-27 13:00:00', '2', '4', '2025-03-27', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-27'),
(51, '22105', 'Indrayani Express', 'Mumbai', 'Pune', '2025-03-27 17:00:00', '2025-03-27 20:45:00', '5', '3', '2025-03-27', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-27'),
(52, '12128', 'Pune Mumbai Intercity', 'Pune', 'Mumbai', '2025-03-27 06:00:00', '2025-03-27 09:30:00', '2', '3', '2025-03-27', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-27'),
(53, '11030', 'Koyna Express', 'Pune', 'Mumbai', '2025-03-27 11:30:00', '2025-03-27 15:30:00', '4', '1', '2025-03-27', 1500.00, 1200.00, 900.00, 400.00, '2025-03-27'),
(54, '22106', 'Indrayani Express', 'Pune', 'Mumbai', '2025-03-27 21:00:00', '2025-03-28 00:30:00', '5', '4', '2025-03-27', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-27'),
(55, '12494', 'Darshan Express', 'Delhi', 'Pune', '2025-03-27 14:00:00', '2025-03-28 10:00:00', '5', '2', '2025-03-27', 4200.00, 3000.00, 2300.00, 950.00, '2025-03-27'),
(56, '12148', 'Nizamuddin Pune Express', 'Delhi', 'Pune', '2025-03-27 19:45:00', '2025-03-28 15:30:00', '6', '3', '2025-03-27', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-27'),
(57, '12780', 'Goa Express', 'Delhi', 'Pune', '2025-03-27 22:30:00', '2025-03-28 17:45:00', '3', '1', '2025-03-27', 4700.00, 3400.00, 2700.00, 1100.00, '2025-03-27'),
(58, '12952', 'New Delhi Mumbai SF Express', 'Delhi', 'Mumbai', '2025-03-27 16:30:00', '2025-03-28 10:15:00', '4', '2', '2025-03-27', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-27'),
(59, '22222', 'Delhi Tejas Express', 'Delhi', 'Mumbai', '2025-03-27 20:30:00', '2025-03-28 12:30:00', '5', '3', '2025-03-27', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-27'),
(60, '12248', 'Delhi Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-27 21:00:00', '2025-03-28 13:00:00', '6', '1', '2025-03-27', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-27'),
(61, '12247', 'Mumbai Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-28 16:00:00', '2025-03-29 08:00:00', '5', '2', '2025-03-28', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-28'),
(62, '12951', 'Mumbai New Delhi SF Express', 'Mumbai', 'Delhi', '2025-03-28 18:30:00', '2025-03-29 10:15:00', '6', '3', '2025-03-28', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-28'),
(63, '22221', 'Mumbai Tejas Express', 'Mumbai', 'Delhi', '2025-03-28 20:00:00', '2025-03-29 12:00:00', '4', '1', '2025-03-28', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-28'),
(64, '11029', 'Koyna Express', 'Mumbai', 'Pune', '2025-03-28 07:00:00', '2025-03-28 11:00:00', '3', '2', '2025-03-28', 1500.00, 1200.00, 900.00, 400.00, '2025-03-28'),
(65, '12127', 'Mumbai Pune Intercity', 'Mumbai', 'Pune', '2025-03-28 09:30:00', '2025-03-28 13:00:00', '2', '4', '2025-03-28', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-28'),
(66, '22105', 'Indrayani Express', 'Mumbai', 'Pune', '2025-03-28 17:00:00', '2025-03-28 20:45:00', '5', '3', '2025-03-28', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-28'),
(67, '12128', 'Pune Mumbai Intercity', 'Pune', 'Mumbai', '2025-03-28 06:00:00', '2025-03-28 09:30:00', '2', '3', '2025-03-28', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-28'),
(68, '11030', 'Koyna Express', 'Pune', 'Mumbai', '2025-03-28 11:30:00', '2025-03-28 15:30:00', '4', '1', '2025-03-28', 1500.00, 1200.00, 900.00, 400.00, '2025-03-28'),
(69, '22106', 'Indrayani Express', 'Pune', 'Mumbai', '2025-03-28 21:00:00', '2025-03-29 00:30:00', '5', '4', '2025-03-28', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-28'),
(70, '12494', 'Darshan Express', 'Delhi', 'Pune', '2025-03-28 14:00:00', '2025-03-29 10:00:00', '5', '2', '2025-03-28', 4200.00, 3000.00, 2300.00, 950.00, '2025-03-28'),
(71, '12148', 'Nizamuddin Pune Express', 'Delhi', 'Pune', '2025-03-28 19:45:00', '2025-03-29 15:30:00', '6', '3', '2025-03-28', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-28'),
(72, '12780', 'Goa Express', 'Delhi', 'Pune', '2025-03-28 22:30:00', '2025-03-29 17:45:00', '3', '1', '2025-03-28', 4700.00, 3400.00, 2700.00, 1100.00, '2025-03-28'),
(73, '12952', 'New Delhi Mumbai SF Express', 'Delhi', 'Mumbai', '2025-03-28 16:30:00', '2025-03-29 10:15:00', '4', '2', '2025-03-28', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-28'),
(74, '22222', 'Delhi Tejas Express', 'Delhi', 'Mumbai', '2025-03-28 20:30:00', '2025-03-29 12:30:00', '5', '3', '2025-03-28', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-28'),
(75, '12248', 'Delhi Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-28 21:00:00', '2025-03-29 13:00:00', '6', '1', '2025-03-28', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-28'),
(76, '12247', 'Mumbai Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-29 16:00:00', '2025-03-30 08:00:00', '5', '2', '2025-03-29', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-29'),
(77, '12951', 'Mumbai New Delhi SF Express', 'Mumbai', 'Delhi', '2025-03-29 18:30:00', '2025-03-30 10:15:00', '6', '3', '2025-03-29', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-29'),
(78, '22221', 'Mumbai Tejas Express', 'Mumbai', 'Delhi', '2025-03-29 20:00:00', '2025-03-30 12:00:00', '4', '1', '2025-03-29', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-29'),
(79, '11029', 'Koyna Express', 'Mumbai', 'Pune', '2025-03-29 07:00:00', '2025-03-29 11:00:00', '3', '2', '2025-03-29', 1500.00, 1200.00, 900.00, 400.00, '2025-03-29'),
(80, '12127', 'Mumbai Pune Intercity', 'Mumbai', 'Pune', '2025-03-29 09:30:00', '2025-03-29 13:00:00', '2', '4', '2025-03-29', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-29'),
(81, '22105', 'Indrayani Express', 'Mumbai', 'Pune', '2025-03-29 17:00:00', '2025-03-29 20:45:00', '5', '3', '2025-03-29', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-29'),
(82, '12128', 'Pune Mumbai Intercity', 'Pune', 'Mumbai', '2025-03-29 06:00:00', '2025-03-29 09:30:00', '2', '3', '2025-03-29', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-29'),
(83, '11030', 'Koyna Express', 'Pune', 'Mumbai', '2025-03-29 11:30:00', '2025-03-29 15:30:00', '4', '1', '2025-03-29', 1500.00, 1200.00, 900.00, 400.00, '2025-03-29'),
(84, '22106', 'Indrayani Express', 'Pune', 'Mumbai', '2025-03-29 21:00:00', '2025-03-30 00:30:00', '5', '4', '2025-03-29', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-29'),
(85, '12494', 'Darshan Express', 'Delhi', 'Pune', '2025-03-29 14:00:00', '2025-03-30 10:00:00', '5', '2', '2025-03-29', 4200.00, 3000.00, 2300.00, 950.00, '2025-03-29'),
(86, '12148', 'Nizamuddin Pune Express', 'Delhi', 'Pune', '2025-03-29 19:45:00', '2025-03-30 15:30:00', '6', '3', '2025-03-29', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-29'),
(87, '12780', 'Goa Express', 'Delhi', 'Pune', '2025-03-29 22:30:00', '2025-03-30 17:45:00', '3', '1', '2025-03-29', 4700.00, 3400.00, 2700.00, 1100.00, '2025-03-29'),
(88, '12952', 'New Delhi Mumbai SF Express', 'Delhi', 'Mumbai', '2025-03-29 16:30:00', '2025-03-30 10:15:00', '4', '2', '2025-03-29', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-29'),
(89, '22222', 'Delhi Tejas Express', 'Delhi', 'Mumbai', '2025-03-29 20:30:00', '2025-03-30 12:30:00', '5', '3', '2025-03-29', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-29'),
(90, '12248', 'Delhi Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-29 21:00:00', '2025-03-30 13:00:00', '6', '1', '2025-03-29', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-29'),
(91, '12247', 'Mumbai Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-30 16:00:00', '2025-03-31 08:00:00', '5', '2', '2025-03-30', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-30'),
(92, '12951', 'Mumbai New Delhi SF Express', 'Mumbai', 'Delhi', '2025-03-30 18:30:00', '2025-03-31 10:15:00', '6', '3', '2025-03-30', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-30'),
(93, '22221', 'Mumbai Tejas Express', 'Mumbai', 'Delhi', '2025-03-30 20:00:00', '2025-03-31 12:00:00', '4', '1', '2025-03-30', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-30'),
(94, '11029', 'Koyna Express', 'Mumbai', 'Pune', '2025-03-30 07:00:00', '2025-03-30 11:00:00', '3', '2', '2025-03-30', 1500.00, 1200.00, 900.00, 400.00, '2025-03-30'),
(95, '12127', 'Mumbai Pune Intercity', 'Mumbai', 'Pune', '2025-03-30 09:30:00', '2025-03-30 13:00:00', '2', '4', '2025-03-30', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-30'),
(96, '22105', 'Indrayani Express', 'Mumbai', 'Pune', '2025-03-30 17:00:00', '2025-03-30 20:45:00', '5', '3', '2025-03-30', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-30'),
(97, '12128', 'Pune Mumbai Intercity', 'Pune', 'Mumbai', '2025-03-30 06:00:00', '2025-03-30 09:30:00', '2', '3', '2025-03-30', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-30'),
(98, '11030', 'Koyna Express', 'Pune', 'Mumbai', '2025-03-30 11:30:00', '2025-03-30 15:30:00', '4', '1', '2025-03-30', 1500.00, 1200.00, 900.00, 400.00, '2025-03-30'),
(99, '22106', 'Indrayani Express', 'Pune', 'Mumbai', '2025-03-30 21:00:00', '2025-03-31 00:30:00', '5', '4', '2025-03-30', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-30'),
(100, '12494', 'Darshan Express', 'Delhi', 'Pune', '2025-03-30 14:00:00', '2025-03-31 10:00:00', '5', '2', '2025-03-30', 4200.00, 3000.00, 2300.00, 950.00, '2025-03-30'),
(101, '12148', 'Nizamuddin Pune Express', 'Delhi', 'Pune', '2025-03-30 19:45:00', '2025-03-31 15:30:00', '6', '3', '2025-03-30', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-30'),
(102, '12780', 'Goa Express', 'Delhi', 'Pune', '2025-03-30 22:30:00', '2025-03-31 17:45:00', '3', '1', '2025-03-30', 4700.00, 3400.00, 2700.00, 1100.00, '2025-03-30'),
(103, '12952', 'New Delhi Mumbai SF Express', 'Delhi', 'Mumbai', '2025-03-30 16:30:00', '2025-03-31 10:15:00', '4', '2', '2025-03-30', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-30'),
(104, '22222', 'Delhi Tejas Express', 'Delhi', 'Mumbai', '2025-03-30 20:30:00', '2025-03-31 12:30:00', '5', '3', '2025-03-30', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-30'),
(105, '12248', 'Delhi Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-30 21:00:00', '2025-03-31 13:00:00', '6', '1', '2025-03-30', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-30'),
(106, '12247', 'Mumbai Rajdhani Express', 'Mumbai', 'Delhi', '2025-03-31 16:00:00', '2025-04-01 08:00:00', '5', '2', '2025-03-31', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-31'),
(107, '12951', 'Mumbai New Delhi SF Express', 'Mumbai', 'Delhi', '2025-03-31 18:30:00', '2025-04-01 10:15:00', '6', '3', '2025-03-31', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-31'),
(108, '22221', 'Mumbai Tejas Express', 'Mumbai', 'Delhi', '2025-03-31 20:00:00', '2025-04-01 12:00:00', '4', '1', '2025-03-31', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-31'),
(109, '11029', 'Koyna Express', 'Mumbai', 'Pune', '2025-03-31 07:00:00', '2025-03-31 11:00:00', '3', '2', '2025-03-31', 1500.00, 1200.00, 900.00, 400.00, '2025-03-31'),
(110, '12127', 'Mumbai Pune Intercity', 'Mumbai', 'Pune', '2025-03-31 09:30:00', '2025-03-31 13:00:00', '2', '4', '2025-03-31', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-31'),
(111, '22105', 'Indrayani Express', 'Mumbai', 'Pune', '2025-03-31 17:00:00', '2025-03-31 20:45:00', '5', '3', '2025-03-31', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-31'),
(112, '12128', 'Pune Mumbai Intercity', 'Pune', 'Mumbai', '2025-03-31 06:00:00', '2025-03-31 09:30:00', '2', '3', '2025-03-31', 1800.00, 1400.00, 1000.00, 500.00, '2025-03-31'),
(113, '11030', 'Koyna Express', 'Pune', 'Mumbai', '2025-03-31 11:30:00', '2025-03-31 15:30:00', '4', '1', '2025-03-31', 1500.00, 1200.00, 900.00, 400.00, '2025-03-31'),
(114, '22106', 'Indrayani Express', 'Pune', 'Mumbai', '2025-03-31 21:00:00', '2025-04-01 00:30:00', '5', '4', '2025-03-31', 1900.00, 1500.00, 1100.00, 550.00, '2025-03-31'),
(115, '12494', 'Darshan Express', 'Delhi', 'Pune', '2025-03-31 14:00:00', '2025-04-01 10:00:00', '5', '2', '2025-03-31', 4200.00, 3000.00, 2300.00, 950.00, '2025-03-31'),
(116, '12148', 'Nizamuddin Pune Express', 'Delhi', 'Pune', '2025-03-31 19:45:00', '2025-04-01 15:30:00', '6', '3', '2025-03-31', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-31'),
(117, '12780', 'Goa Express', 'Delhi', 'Pune', '2025-03-31 22:30:00', '2025-04-01 17:45:00', '3', '1', '2025-03-31', 4700.00, 3400.00, 2700.00, 1100.00, '2025-03-31'),
(118, '12952', 'New Delhi Mumbai SF Express', 'Delhi', 'Mumbai', '2025-03-31 16:30:00', '2025-04-01 10:15:00', '4', '2', '2025-03-31', 4800.00, 3400.00, 2700.00, 1100.00, '2025-03-31'),
(119, '22222', 'Delhi Tejas Express', 'Delhi', 'Mumbai', '2025-03-31 20:30:00', '2025-04-01 12:30:00', '5', '3', '2025-03-31', 5000.00, 3600.00, 2900.00, 1200.00, '2025-03-31'),
(120, '12248', 'Delhi Rajdhani Express', 'Delhi', 'Mumbai', '2025-03-31 21:00:00', '2025-04-01 13:00:00', '6', '1', '2025-03-31', 4500.00, 3200.00, 2500.00, 1000.00, '2025-03-31');

-- --------------------------------------------------------

--
-- Table structure for table `train_bookings`
--

CREATE TABLE `train_bookings` (
  `booking_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `train_id` int(11) NOT NULL,
  `class_selected` varchar(50) NOT NULL,
  `booking_reference` varchar(50) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `train_bookings`
--

INSERT INTO `train_bookings` (`booking_id`, `user_id`, `train_id`, `class_selected`, `booking_reference`, `total_price`, `booking_date`, `payment_status`) VALUES
(1, 2, 1, 'Third Tier AC', 'REF67dd38807f4a0', 1800.00, '2025-03-21 09:59:28', 'Pending'),
(3, 11, 6, 'Second Tier AC', 'REF67e18d70f07ba', 4200.00, '2025-03-24 16:50:56', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `train_passengers`
--

CREATE TABLE `train_passengers` (
  `passenger_id` int(11) NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `train_passengers`
--

INSERT INTO `train_passengers` (`passenger_id`, `booking_id`, `name`, `age`) VALUES
(19, 1, 'atharva ', 32),
(20, 1, 'lkad', 32),
(21, 1, 'akldjf', 23),
(25, 3, 'kirmada', 23),
(26, 3, 'ads', 23),
(27, 3, 'atharva', 32);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` char(10) NOT NULL,
  `dob` date NOT NULL,
  `address_line1` varchar(200) NOT NULL,
  `address_line2` varchar(200) NOT NULL,
  `postal_code` bigint(100) NOT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `username`, `password`, `email`, `phone_number`, `dob`, `address_line1`, `address_line2`, `postal_code`, `role`) VALUES
(1, 'Kirm', 'ABCDEFG', 'user1', '$2y$10$3sTS51LVcnFQx.0Pv67bsufQzaLtcZKWizsPvImOm21CnTEe59FRO', 'user@123.com', '9321765447', '2024-11-27', 'getinthe hell', 'gointhehell', 400012, 'user'),
(2, 'kenichi', 'shinde', 'user2', '$2y$10$e2aX/bRszugHTfPanTZ3EOXyWqBuQ.djXKtIYTOOYp/sk8ye.WePi', 'user2@gmail.com', '', '2024-12-05', 'comeon', 'wadi', 507732, 'user'),
(4, 'aa', 'aa', 'atharvaaa', '$2y$10$eSBgwwgcDnp4bUv98HA.u.H1i3g3szbqmCQt4Pjj/VOkRsZ8.iPeS', 'aavc@gmail.com', '', '2025-01-17', 'qqq', '3333', 423242, 'user'),
(8, 'gauri', 'm', 'abc123', '$2y$10$wSzB5rfHJRO0C1vnre37x.YTr0A0oonvZnj3STEuBaxvql0plGAHq', 'abc@gmail.com', '1234567890', '1995-08-12', 'abvc', 'abc', 42120, 'user'),
(9, 'admin', '', 'admin', '$2y$10$UKihKmAFVDlb0VvDmlRuxOg8ICk2SXEpen9ENaRK9y1FtC8e65aQC', 'admin@123.com', '1234567890', '2024-12-12', 'asdjk', '', 123455, 'admin'),
(10, 'Atharva', 'Sadhye', 'atharva4', '$2y$10$.SINhnSOw7.O0ynsx0rSHuae7ei9rNFLs4MR2kPVbSYcamokb8yay', 'atharvasadhye0@gmail.com', '9321765447', '2005-01-04', 'Dombivli west', '', 421202, 'user'),
(11, 'Atharva ', 'Sadhye', 'atharvaaa_0', '$2y$10$6b3KGvghI6CskTq7EeWbEOoB69837SyIZoFlsqVOXThxR5n2sF5oK', 'vementer69@proton.me', '9321765447', '2005-01-04', 'dombivli', 'east', 421202, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `user_queries`
--

CREATE TABLE `user_queries` (
  `query_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `query` text NOT NULL,
  `query_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `reply` text DEFAULT NULL,
  `reply_date` timestamp NULL DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_queries`
--

INSERT INTO `user_queries` (`query_id`, `full_name`, `email`, `query`, `query_date`, `reply`, `reply_date`, `user_id`) VALUES
(1, 'atharva sadhye', 'atharvasadhye0@gmail.com', 'service too good.', '2025-01-12 16:42:30', 'thank you.', '2025-03-22 04:45:59', NULL),
(2, 'atharva sadhye', 'atharvasadhye0@gmail.com', 'you website is very good.', '2025-01-13 04:10:22', 'Thank you for your response. Glad to hear. \r\n', '2025-03-21 13:02:19', NULL),
(3, 'atharva sadhye', 'woraw20749@craftapk.com', 'VERY GOOD WEBSITE.', '2025-01-18 04:45:29', 'ok', '2025-03-21 11:57:42', NULL),
(4, 'gotya khan', 'ghotya@user.com', 'Good service.', '2025-01-30 16:53:06', 'Thanks\r\n', '2025-03-21 11:56:58', NULL),
(5, 'atharva sadhye', 'atharvasadhye@gmail.com', 'thailand\r\n', '2025-03-07 05:46:01', 'thanks', '2025-03-21 11:38:22', NULL),
(6, 'Kirm ABCDEFG', 'user@123.com', 'There is an issue in train booking i need a refund.\r\n', '2025-03-21 12:13:04', 'your issue will be resolved soon.', '2025-03-21 12:13:40', 1),
(7, 'kenichi shinde', 'user2@gmail.com', 'you site is good\r\n', '2025-03-22 04:45:25', 'Thike bhai', '2025-03-23 15:13:41', 2),
(8, 'Kirm ABCDEFG', 'user@123.com', 'Hello your website is good.', '2025-03-22 11:56:45', 'thank you for your response. \r\n', '2025-03-22 11:57:33', 1),
(9, 'Atharva  Sadhye', 'vementer69@proton.me', 'your website is too good.', '2025-03-23 15:25:49', NULL, NULL, 11);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `flight_id` (`flight_id`);

--
-- Indexes for table `flights`
--
ALTER TABLE `flights`
  ADD PRIMARY KEY (`flight_id`);

--
-- Indexes for table `flight_bookings`
--
ALTER TABLE `flight_bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flight_id` (`flight_id`);

--
-- Indexes for table `fli_book_demo`
--
ALTER TABLE `fli_book_demo`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`guide_id`);

--
-- Indexes for table `guide_bookings`
--
ALTER TABLE `guide_bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `guide_id` (`guide_id`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`hotel_id`);

--
-- Indexes for table `hotel_bookings`
--
ALTER TABLE `hotel_bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `hotel_images`
--
ALTER TABLE `hotel_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `package_details`
--
ALTER TABLE `package_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tour_bookings`
--
ALTER TABLE `tour_bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `tour_packages`
--
ALTER TABLE `tour_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trains`
--
ALTER TABLE `trains`
  ADD PRIMARY KEY (`train_id`);

--
-- Indexes for table `train_bookings`
--
ALTER TABLE `train_bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `train_id` (`train_id`);

--
-- Indexes for table `train_passengers`
--
ALTER TABLE `train_passengers`
  ADD PRIMARY KEY (`passenger_id`),
  ADD KEY `train_passengers_ibfk_1` (`booking_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_queries`
--
ALTER TABLE `user_queries`
  ADD PRIMARY KEY (`query_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `flight_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `flight_bookings`
--
ALTER TABLE `flight_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `fli_book_demo`
--
ALTER TABLE `fli_book_demo`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `guides`
--
ALTER TABLE `guides`
  MODIFY `guide_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `guide_bookings`
--
ALTER TABLE `guide_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `hotel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `hotel_bookings`
--
ALTER TABLE `hotel_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `hotel_images`
--
ALTER TABLE `hotel_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `package_details`
--
ALTER TABLE `package_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `tour_bookings`
--
ALTER TABLE `tour_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tour_packages`
--
ALTER TABLE `tour_packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `trains`
--
ALTER TABLE `trains`
  MODIFY `train_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `train_bookings`
--
ALTER TABLE `train_bookings`
  MODIFY `booking_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `train_passengers`
--
ALTER TABLE `train_passengers`
  MODIFY `passenger_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_queries`
--
ALTER TABLE `user_queries`
  MODIFY `query_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`flight_id`);

--
-- Constraints for table `flight_bookings`
--
ALTER TABLE `flight_bookings`
  ADD CONSTRAINT `flight_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `flight_bookings_ibfk_2` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`flight_id`);

--
-- Constraints for table `fli_book_demo`
--
ALTER TABLE `fli_book_demo`
  ADD CONSTRAINT `fli_book_demo_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `guide_bookings`
--
ALTER TABLE `guide_bookings`
  ADD CONSTRAINT `guide_bookings_ibfk_1` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`guide_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `hotel_bookings`
--
ALTER TABLE `hotel_bookings`
  ADD CONSTRAINT `hotel_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `hotel_images`
--
ALTER TABLE `hotel_images`
  ADD CONSTRAINT `hotel_images_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`hotel_id`) ON DELETE CASCADE;

--
-- Constraints for table `package_details`
--
ALTER TABLE `package_details`
  ADD CONSTRAINT `package_details_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `tour_packages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tour_bookings`
--
ALTER TABLE `tour_bookings`
  ADD CONSTRAINT `tour_bookings_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `tour_packages` (`id`);

--
-- Constraints for table `train_bookings`
--
ALTER TABLE `train_bookings`
  ADD CONSTRAINT `train_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `train_bookings_ibfk_2` FOREIGN KEY (`train_id`) REFERENCES `trains` (`train_id`);

--
-- Constraints for table `train_passengers`
--
ALTER TABLE `train_passengers`
  ADD CONSTRAINT `train_passengers_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `train_bookings` (`booking_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
