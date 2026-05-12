-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2023 at 07:50 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbg1`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblaccounts`
--

CREATE TABLE `tblaccounts` (
  `id` int(11) NOT NULL,
  `Fname` varchar(255) NOT NULL,
  `Lname` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `userAddress` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `account_type` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblaccounts`
--

INSERT INTO `tblaccounts` (`id`, `Fname`, `Lname`, `Email`, `userAddress`, `contact`, `Password`, `account_type`) VALUES
(1, 'System', 'Admin', 'admin@gmail.com', 'Pampanga', '09102302402', '$2y$10$9pIzzmzMEkYDHLKEAffq3OZKk5F3.p0hK1caVBJEe5J4ebVr2ks0y', 'admin'),
(2, 'Ron', 'Soriano', 'ron@gmail.com', 'Mindanao', '09123456789', '$2y$10$9pIzzmzMEkYDHLKEAffq3OZKk5F3.p0hK1caVBJEe5J4ebVr2ks0y', 'user'),
(3, 'Nald', 'Soriano', 'nald@gmail.com', 'Betis, Pampanga', '09123123123', '$2y$10$1mDV1BQ39pA1je44uPlbP..an1F5Bsg.kO1eIccDvT.D04laJrGoy', 'user'),
(4, 'Ronald', 'Manlutac', 'ronald@gmail.com', 'Pampanga', '09123456789', '$2y$10$IDkpt5xQPEm9z3ZpgwQav.81Vg0L9mgbPcL5c8MRl1jAnHgRGlfhm', 'user'),
(5, 'William Kyle', 'Santiago', 'wilms@gmail.com', 'Maguindanao', '09123456789', '$2y$10$zzjH2JafOrujfzIaToVxdOjjNb630fmuq0Etfl0MReWWcqzO/EG5a', 'user'),
(6, 'Arcee', 'Santos', 'cee@gmail.com', 'Porac', '09123456789', '$2y$10$mayBhayij2TRHm.zdZySyeVJM.ocA715QxetBQyPoZcumq1o5E79u', 'user'),
(7, 'Jarred', 'Sese', 'jarred@gmail.com', 'San Fernando', '09091275876', '$2y$10$Qzs7aGjSek8DCb26eUprV.99BRY10tzRuyqDXkynpw8Pc/c719HrG', 'user'),
(8, 'Jonas', 'Simbul', 'jonas@gmail.com', 'Guagua', '09091275876', '$2y$10$8K.pt9z/vHAwlbX5sX/.2OLUH5M.I1rNcSezMANlhtnG3xx2R2nPO', 'user'),
(9, 'Marjay', 'Santos', 'marjay@gmail.com', 'Porac', '09091275876', '$2y$10$h.iqzoMLqkb2DV0K22jzSOeAIxf09fdJswPwd6lcfA8K1YrX3D0Be', 'user'),
(10, 'John Keilo', 'Santos', 'kiks@gmail.com', 'Porac', '09101174204', '$2y$10$xLAUfMSOb2Pw92U0YQL74ucl0sAC0iFXLj0Z13hhiS7Kuchb6kSdC', 'user'),
(11, 'Ninazarene', 'Sese', 'nina@gmail.com', 'San Fernando', '09123123123', '$2y$10$hBIWuK2ClYZA2S6EFom2Duxv9Ah0/yyJp8Dm1MvE.4JVFSiAli8gO', 'user'),
(12, 'Jobert', 'George', 'bert@gmail.com', 'Maguindanao', '09091275876', '$2y$10$2fNAVF/XZLQFd/FUkd3ap.ro0kxW.lqmhzX9toDM/bV/DYmB27TTa', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `tblaudittrail`
--

CREATE TABLE `tblaudittrail` (
  `id` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Date` datetime NOT NULL DEFAULT current_timestamp(),
  `Action` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblaudittrail`
--

INSERT INTO `tblaudittrail` (`id`, `Name`, `Email`, `Date`, `Action`) VALUES
(1, 'System Admin', 'admin@gmail.com', '2023-12-15 01:36:38', 'Logged In'),
(2, 'Ronald Soriano', 'nald@gmail.com', '2023-12-15 01:38:06', 'Logged In'),
(3, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 01:38:35', 'Updated Name'),
(4, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 01:38:56', 'Updated Password'),
(5, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 01:39:33', 'Rented a Unit'),
(6, 'System Admin', 'admin@gmail.com', '2023-12-15 01:40:11', 'Logged In'),
(7, 'Ronald Soriano', 'ronald@gmail.com', '2023-12-15 01:42:10', 'Logged In'),
(8, 'Ronald Manlutac', 'ronald@gmail.com', '2023-12-15 01:42:32', 'Updated Name'),
(9, 'Ronald Manlutac', 'ronald@gmail.com', '2023-12-15 01:43:02', 'Updated Password'),
(10, 'Ronald Manlutac', 'ronald@gmail.com', '2023-12-15 01:43:45', 'Rented a Unit'),
(11, 'System Admin', 'admin@gmail.com', '2023-12-15 01:44:15', 'Logged In'),
(12, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 02:25:25', 'Logged In'),
(13, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 02:35:47', 'Logged In'),
(14, 'System Admin', 'admin@gmail.com', '2023-12-15 02:35:57', 'Logged In'),
(15, 'William Kyle Santiago', 'wilms@gmail.com', '2023-12-15 02:37:50', 'Logged In'),
(16, 'William Kyle Santiago', 'wilms@gmail.com', '2023-12-15 02:37:54', 'Rented a Unit'),
(17, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 02:38:02', 'Logged In'),
(18, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 02:38:06', 'Rented a Unit'),
(19, 'Arcee Santos', 'cee@gmail.com', '2023-12-15 02:38:30', 'Logged In'),
(20, 'Arcee Santos', 'cee@gmail.com', '2023-12-15 02:38:38', 'Rented a Unit'),
(21, 'Arcee Santos', 'cee@gmail.com', '2023-12-15 02:38:44', 'Updated Contact'),
(22, 'Jarred Sese', 'jarred@gmail.com', '2023-12-15 02:40:53', 'Logged In'),
(23, 'Jarred Sese', 'jarred@gmail.com', '2023-12-15 02:41:37', 'Logged In'),
(24, 'Jarred Sese', 'jarred@gmail.com', '2023-12-15 02:41:41', 'Rented a Unit'),
(25, 'Jonas Simbul', 'jonas@gmail.com', '2023-12-15 02:42:12', 'Logged In'),
(26, 'Jonas Simbul', 'jonas@gmail.com', '2023-12-15 02:42:16', 'Rented a Unit'),
(27, 'System Admin', 'admin@gmail.com', '2023-12-15 02:42:31', 'Logged In'),
(28, 'Marjay Santos', 'marjay@gmail.com', '2023-12-15 02:43:02', 'Logged In'),
(29, 'Marjay Santos', 'marjay@gmail.com', '2023-12-15 02:43:07', 'Rented a Unit'),
(30, 'John Keilo Santos', 'kiks@gmail.com', '2023-12-15 02:43:30', 'Logged In'),
(31, 'John Keilo Santos', 'kiks@gmail.com', '2023-12-15 02:43:34', 'Rented a Unit'),
(32, 'System Admin', 'admin@gmail.com', '2023-12-15 02:43:41', 'Logged In'),
(33, 'Ninazarene Sese', 'nina@gmail.com', '2023-12-15 02:47:12', 'Logged In'),
(34, 'Ninazarene Sese', 'nina@gmail.com', '2023-12-15 02:47:16', 'Rented a Unit'),
(35, 'Ninazarene Sese', 'nina@gmail.com', '2023-12-15 02:47:23', 'Logged In'),
(36, 'System Admin', 'admin@gmail.com', '2023-12-15 02:47:28', 'Logged In'),
(37, 'Jobert George', 'bert@gmail.com', '2023-12-15 02:48:56', 'Logged In'),
(38, 'Jobert George', 'bert@gmail.com', '2023-12-15 02:49:00', 'Rented a Unit'),
(39, 'System Admin', 'admin@gmail.com', '2023-12-15 02:49:07', 'Logged In');

-- --------------------------------------------------------

--
-- Table structure for table `tbltenantsinfo`
--

CREATE TABLE `tbltenantsinfo` (
  `tenant_id` int(255) NOT NULL,
  `Fname` varchar(255) NOT NULL,
  `Lname` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `userAddress` varchar(255) NOT NULL,
  `DateRented` datetime NOT NULL DEFAULT current_timestamp(),
  `DueDate` datetime NOT NULL DEFAULT current_timestamp(),
  `unit_ID` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbltenantsinfo`
--

INSERT INTO `tbltenantsinfo` (`tenant_id`, `Fname`, `Lname`, `Email`, `userAddress`, `DateRented`, `DueDate`, `unit_ID`) VALUES
(3, 'Nald', 'Soriano', 'nald@gmail.com', 'Betis, Pampanga', '2023-12-15 02:38:06', '2023-12-15 02:38:06', 3),
(4, 'Ronald', 'Manlutac', 'ronald@gmail.com', 'Pampanga', '2023-12-15 01:43:45', '2023-12-15 01:43:45', 2),
(5, 'William Kyle', 'Santiago', 'wilms@gmail.com', 'Maguindanao', '2023-12-15 02:37:54', '2023-12-15 02:37:54', 1),
(6, 'Arcee', 'Santos', 'cee@gmail.com', 'Porac', '2023-12-15 02:38:38', '2023-12-15 02:38:38', 6),
(7, 'Jarred', 'Sese', 'jarred@gmail.com', 'San Fernando', '2023-12-15 02:41:41', '2023-12-15 02:41:41', 4),
(8, 'Jonas', 'Simbul', 'jonas@gmail.com', 'Guagua', '2023-12-15 02:42:16', '2023-12-15 02:42:16', 5),
(9, 'Marjay', 'Santos', 'marjay@gmail.com', 'Porac', '2023-12-15 02:43:07', '2023-12-15 02:43:07', 7),
(10, 'John Keilo', 'Santos', 'kiks@gmail.com', 'Porac', '2023-12-15 02:43:34', '2023-12-15 02:43:34', 8),
(11, 'Ninazarene', 'Sese', 'nina@gmail.com', 'San Fernando', '2023-12-15 02:47:16', '2023-12-15 02:47:16', 9),
(12, 'Jobert', 'George', 'bert@gmail.com', 'Maguindanao', '2023-12-15 02:49:00', '2023-12-15 02:49:00', 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbltransaction`
--

CREATE TABLE `tbltransaction` (
  `tenant_id` int(255) NOT NULL,
  `tenant_name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `dateOfPayment` datetime NOT NULL DEFAULT current_timestamp(),
  `amount` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbltransaction`
--

INSERT INTO `tbltransaction` (`tenant_id`, `tenant_name`, `Email`, `dateOfPayment`, `amount`) VALUES
(4, 'Ronald Manlutac', 'ronald@gmail.com', '2023-12-15 01:45:53', 5000),
(3, 'Nald Soriano', 'nald@gmail.com', '2023-12-15 02:44:06', 5000),
(5, 'William Kyle Santiago', 'wilms@gmail.com', '2023-12-15 02:44:30', 5000),
(6, 'Arcee Santos', 'cee@gmail.com', '2023-12-15 02:44:50', 5000),
(7, 'Jarred Sese', 'jarred@gmail.com', '2023-12-15 02:44:59', 5000),
(8, 'Jonas Simbul', 'jonas@gmail.com', '2023-12-15 02:45:12', 5000),
(9, 'Marjay Santos', 'marjay@gmail.com', '2023-12-15 02:45:41', 5000),
(10, 'John Keilo Santos', 'kiks@gmail.com', '2023-12-15 02:45:49', 5000),
(11, 'Ninazarene Sese', 'nina@gmail.com', '2023-12-15 02:47:53', 4500),
(12, 'Jobert George', 'bert@gmail.com', '2023-12-15 02:49:16', 5000);

-- --------------------------------------------------------

--
-- Table structure for table `tblunits`
--

CREATE TABLE `tblunits` (
  `unit_ID` int(11) NOT NULL,
  `unit_type` varchar(255) NOT NULL,
  `unit_status` varchar(255) NOT NULL,
  `unit_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblunits`
--

INSERT INTO `tblunits` (`unit_ID`, `unit_type`, `unit_status`, `unit_image`) VALUES
(1, 'A', 'Rented', 'images/keychain.png'),
(2, 'B', 'Rented', 'images/keychain.png'),
(3, 'A', 'Rented', 'images/house.png'),
(4, 'B', 'Rented', 'images/mansion.png'),
(5, 'A', 'Rented', 'images/house.png'),
(6, 'B', 'Rented', 'images/mansion.png'),
(7, 'A', 'Rented', 'images/house.png'),
(8, 'B', 'Rented', 'images/mansion.png'),
(9, 'A', 'Rented', 'images/house.png'),
(10, 'B', 'Rented', 'images/mansion.png'),
(11, 'A', 'Available', 'images/house.png'),
(12, 'B', 'Available', 'images/mansion.png'),
(13, 'A', 'Available', 'images/house.png'),
(14, 'B', 'Available', 'images/mansion.png'),
(15, 'A', 'Available', 'images/house.png'),
(16, 'B', 'Available', 'images/mansion.png'),
(17, 'A', 'Available', 'images/house.png'),
(18, 'B', 'Available', 'images/mansion.png'),
(19, 'A', 'Available', 'images/house.png'),
(20, 'B', 'Available', 'images/mansion.png'),
(21, 'A', 'Available', 'images/house.png'),
(22, 'B', 'Available', 'images/mansion.png'),
(23, 'A', 'Available', 'images/house.png'),
(24, 'B', 'Available', 'images/mansion.png'),
(25, 'A', 'Available', 'images/house.png'),
(26, 'B', 'Available', 'images/mansion.png'),
(27, 'A', 'Available', 'images/house.png'),
(28, 'B', 'Available', 'images/mansion.png'),
(29, 'A', 'Available', 'images/house.png'),
(30, 'B', 'Available', 'images/mansion.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblaccounts`
--
ALTER TABLE `tblaccounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblaudittrail`
--
ALTER TABLE `tblaudittrail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbltenantsinfo`
--
ALTER TABLE `tbltenantsinfo`
  ADD PRIMARY KEY (`tenant_id`);

--
-- Indexes for table `tblunits`
--
ALTER TABLE `tblunits`
  ADD PRIMARY KEY (`unit_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblaccounts`
--
ALTER TABLE `tblaccounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblaudittrail`
--
ALTER TABLE `tblaudittrail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tbltenantsinfo`
--
ALTER TABLE `tbltenantsinfo`
  MODIFY `tenant_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblunits`
--
ALTER TABLE `tblunits`
  MODIFY `unit_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
