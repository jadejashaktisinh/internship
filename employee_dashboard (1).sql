-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2025 at 02:29 PM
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
-- Database: `employee_dashboard`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` enum('Present','Absent','Leave') NOT NULL,
  `check_in` time DEFAULT NULL,
  `last_check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `hours` time DEFAULT NULL,
  `reason` varchar(200) NOT NULL,
  `leave_status` enum('Pending','Approved','Declined','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `date`, `status`, `check_in`, `last_check_in`, `check_out`, `hours`, `reason`, `leave_status`) VALUES
(3, 3, '2025-07-04', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(5, 5, '2025-07-06', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(6, 6, '2025-07-13', 'Leave', NULL, NULL, NULL, NULL, 'out of town', 'Approved'),
(7, 7, '2025-07-07', 'Absent', NULL, NULL, NULL, NULL, '', ''),
(8, 8, '2025-07-22', 'Leave', NULL, NULL, NULL, NULL, 'wedding', 'Approved'),
(9, 9, '2025-07-11', 'Leave', NULL, NULL, NULL, NULL, '', ''),
(10, 10, '2025-07-16', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(11, 11, '2025-07-30', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(12, 12, '2025-07-09', 'Absent', NULL, NULL, NULL, NULL, '', ''),
(15, 15, '2025-07-05', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(16, 6, '2025-07-14', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(17, 6, '2025-06-10', 'Absent', NULL, NULL, NULL, NULL, '', ''),
(18, 6, '2025-06-11', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(19, 6, '2025-07-15', 'Present', '09:00:00', NULL, '17:00:00', NULL, '', ''),
(20, 6, '2025-07-17', 'Leave', NULL, NULL, NULL, NULL, 'something happend', 'Approved'),
(22, 16, '2025-08-14', 'Leave', NULL, NULL, NULL, NULL, 'sadasdasdasd', 'Declined'),
(30, 16, '2025-08-02', 'Present', '13:07:44', NULL, '13:49:49', NULL, '', ''),
(38, 16, '2025-08-04', 'Present', '10:07:23', NULL, '10:39:46', NULL, '', ''),
(42, 16, '2025-08-18', 'Leave', NULL, NULL, NULL, NULL, 'adsadsdadadaasd', 'Declined'),
(44, 16, '2025-08-11', 'Leave', NULL, NULL, NULL, NULL, 'sdsadasdsad', 'Approved'),
(45, 6, '2025-08-11', 'Leave', NULL, NULL, NULL, NULL, 'some reaons efor eave', 'Approved'),
(48, 16, '2025-08-05', 'Present', '18:00:08', NULL, '18:00:21', NULL, '', 'Declined'),
(55, 16, '2025-08-06', 'Present', '10:26:17', NULL, '10:42:28', NULL, '', 'Approved'),
(60, 6, '2025-08-06', 'Present', '11:41:04', '12:10:41', '12:10:40', '00:29:44', '', 'Declined'),
(62, 6, '2025-08-12', 'Leave', NULL, NULL, NULL, NULL, 'alkd;lasd', 'Approved'),
(65, 6, '2025-08-13', 'Leave', NULL, NULL, NULL, NULL, 'assdsd', 'Approved'),
(66, 6, '2025-08-14', 'Leave', NULL, NULL, NULL, NULL, 'addasdsd', 'Declined'),
(67, 6, '2025-08-15', 'Leave', NULL, NULL, NULL, NULL, 'sdasdsad', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`) VALUES
(10, 'Admin'),
(11, 'Engineering'),
(3, 'Finance'),
(2, 'HR'),
(1, 'IT'),
(7, 'Legal'),
(8, 'Logistics'),
(4, 'Marketing'),
(13, 'Operations'),
(14, 'Procurement'),
(12, 'QA'),
(9, 'R&D'),
(5, 'Sales'),
(6, 'Support'),
(15, 'Training');

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`id`, `title`) VALUES
(1, 'Software Engineer'),
(2, 'HR Manager'),
(3, 'Accountant'),
(4, 'Marketing Lead'),
(5, 'Sales Executive'),
(6, 'Support Engineer'),
(7, 'Legal Advisor'),
(8, 'Logistics Coordinator'),
(9, 'R&D Scientist'),
(10, 'Admin Officer'),
(11, 'DevOps Engineer'),
(12, 'QA Analyst'),
(13, 'Operations Manager'),
(14, 'Procurement Officer'),
(15, 'Training Specialist');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `designation_id` int(11) DEFAULT NULL,
  `joining_date` date NOT NULL DEFAULT current_timestamp(),
  `salary` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `email`, `password`, `gender`, `department_id`, `designation_id`, `joining_date`, `salary`, `created_at`) VALUES
(3, 'Joseph Cole  ', 'johnsonanthony@jackson.com', '0', 'Male', 6, 5, '2023-09-21', 43937.00, '2025-07-31 05:29:26'),
(5, 'Juan Fowler', 'richard83@gmail.com', '0', 'Male', 1, 2, '2023-07-02', 44069.62, '2025-07-31 05:29:26'),
(6, 'Matthew Smith', 'lawrencefelicia@hotmail.com', 'affec3b64cf90492377a8114c86fc093', 'Male', 3, 8, '2023-06-28', 94690.20, '2025-07-31 05:29:26'),
(7, 'Brady Flores MD', 'jyork@hotmail.com', '0', 'Female', 5, 11, '2024-01-20', 75106.86, '2025-07-31 05:29:26'),
(8, 'Christopher Taylor', 'kennethwhite@sims-hernandez.org', '0', 'Male', 11, 4, '2025-04-06', 99214.46, '2025-07-31 05:29:26'),
(9, 'Alisha Pierce', 'nancy83@kim.info', '0', 'Female', 10, 1, '2025-05-03', 41309.05, '2025-07-31 05:29:26'),
(10, 'Raven Daugherty', 'tcooper@hotmail.com', '0', 'Male', 15, 13, '2023-10-17', 54844.81, '2025-07-31 05:29:26'),
(11, 'Sandra Patrick', 'stephaniejohnson@moore.net', '0', 'Female', 2, 9, '2024-04-07', 42332.07, '2025-07-31 05:29:26'),
(12, 'Michael Williams', 'brittney22@cruz.biz', '0', 'Male', 2, 11, '2023-07-11', 98614.53, '2025-07-31 05:29:26'),
(15, 'Michael Warner', 'garrettdavid@abbott.com', '0', 'Female', 11, 7, '2023-12-28', 93699.71, '2025-07-31 05:29:26'),
(16, 'dharmik lathiya', 'dharmik123@gmail.com', '7b36f90f4eb6c4b519689f0a83a35793', 'Male', 11, 4, '0000-00-00', 99999999.99, '2025-08-01 09:09:31'),
(36, 'Emi Wilkinson', 'negylijymi@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', 'Female', 15, 11, '0000-00-00', 9.00, '2025-08-04 05:02:21'),
(37, 'Dylan Church', 'lupudedy@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', 'Male', 3, 9, '0000-00-00', 76.00, '2025-08-04 05:03:03'),
(43, 'Morgan Carpenter dasdas', 'qyhotarar@mailinator.com', '302d62e9451df39a97f73dec7f9272ef', 'Female', 1, 2, '0000-00-00', 6.00, '2025-08-05 08:35:46'),
(44, 'Casey Wooten', 'lizeqynupa@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', 'Male', 5, 15, '0000-00-00', 5700.00, '2025-08-05 12:22:09');

-- --------------------------------------------------------

--
-- Table structure for table `salaries`
--

CREATE TABLE `salaries` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `date_paid` date NOT NULL,
  `type` enum('Monthly','Bonus','Adjustment') DEFAULT 'Monthly'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salaries`
--

INSERT INTO `salaries` (`id`, `employee_id`, `amount`, `date_paid`, `type`) VALUES
(2, 6, 1599.63, '2025-07-12', 'Bonus'),
(4, 15, 1196.52, '2025-07-09', 'Adjustment'),
(5, 11, 1937.81, '2025-06-07', 'Monthly'),
(6, 7, 1418.37, '2025-06-10', 'Monthly'),
(8, 6, 1436.36, '2025-06-02', 'Monthly'),
(10, 11, 1980.89, '2025-07-11', 'Monthly'),
(12, 5, 1798.61, '2025-07-15', 'Monthly'),
(13, 6, 1967.54, '2025-07-18', 'Bonus'),
(15, 11, 1538.27, '2025-06-21', 'Adjustment'),
(16, 6, 2500.00, '2025-07-18', 'Monthly'),
(21, 5, 10000000.00, '2025-08-02', 'Monthly'),
(22, 3, 10000.00, '2025-08-02', 'Monthly'),
(23, 10, 1111.00, '2025-08-02', 'Bonus'),
(24, 11, 10000.00, '2025-08-02', 'Bonus'),
(25, 12, 8.00, '2025-08-02', 'Monthly'),
(28, 15, 8.00, '2025-08-02', 'Monthly'),
(29, 7, 1000.00, '2025-08-02', 'Monthly'),
(32, 6, 25000.00, '2025-08-05', 'Monthly'),
(33, 16, 23.00, '2025-08-06', 'Monthly'),
(34, 15, 100.00, '2025-08-06', 'Bonus'),
(35, 15, 200.00, '2025-08-06', 'Monthly'),
(36, 15, 100.00, '2025-08-06', 'Bonus'),
(37, 15, 1000.00, '2025-08-06', 'Monthly'),
(38, 44, 1000000.00, '2025-08-06', 'Monthly'),
(39, 15, 21212.00, '2025-08-06', 'Monthly'),
(40, 15, 1000.00, '2025-08-06', 'Monthly'),
(41, 15, 2000.00, '2025-08-06', 'Bonus'),
(42, 15, 10.00, '2025-08-06', 'Monthly'),
(43, 15, 1.00, '2025-08-06', 'Monthly');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','HR') DEFAULT 'Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Admin', '2025-07-31 05:29:26'),
(2, 'hruser', '07934e7f0b10cc643afa6add81e78c2a', 'HR', '2025-07-31 05:29:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`,`date`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `designation_id` (`designation_id`);

--
-- Indexes for table `salaries`
--
ALTER TABLE `salaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `salaries`
--
ALTER TABLE `salaries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employees_ibfk_2` FOREIGN KEY (`designation_id`) REFERENCES `designations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `salaries`
--
ALTER TABLE `salaries`
  ADD CONSTRAINT `salaries_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
