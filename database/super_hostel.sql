-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 09:05 AM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.2.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `super_hostel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cleaning_schedules`
--

CREATE TABLE `cleaning_schedules` (
  `id` int(11) NOT NULL,
  `area` varchar(100) DEFAULT NULL,
  `cleaning_day` varchar(30) DEFAULT NULL,
  `assigned_staff` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cleaning_schedules`
--

INSERT INTO `cleaning_schedules` (`id`, `area`, `cleaning_day`, `assigned_staff`) VALUES
(1, 'Room Floors', 'Sunday', 'Abdul Karim'),
(2, 'Common Room', 'Monday', 'Abdul Karim'),
(3, 'Washrooms', 'Tuesday', 'Hasina Begum'),
(4, 'Washrooms', 'Saturday', 'Nira');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `complaint_title` varchar(150) DEFAULT NULL,
  `complaint_description` text DEFAULT NULL,
  `complaint_date` date DEFAULT NULL,
  `complaint_status` varchar(30) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `user_name`, `complaint_title`, `complaint_description`, `complaint_date`, `complaint_status`) VALUES
(1, 'Rafa Jahan', 'Water Supply Problem', 'There is no regular water supply in the hostel.', '2026-12-20', 'Pending'),
(2, 'Oindrila Chakrabarty', 'Room Cleaning Problem', 'The room has not been cleaned properly.', '2026-12-21', 'In Progress'),
(3, 'Nusrat Jahan', 'Laundry Service Delay', 'Laundry delivery is taking too long.', '2026-12-22', 'Resolved'),
(4, 'Sanjida Akter', 'Dining Area Problem', 'The dining area needs proper cleaning.', '2026-12-23', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `laundry_services`
--

CREATE TABLE `laundry_services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) DEFAULT NULL,
  `available_day` varchar(100) DEFAULT NULL,
  `service_status` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `laundry_services`
--

INSERT INTO `laundry_services` (`id`, `service_name`, `available_day`, `service_status`) VALUES
(1, 'Regular Laundry', 'Sunday - Thursday', 'Available'),
(2, 'Bed Sheet Washing', 'Friday', 'Unavailable');

-- --------------------------------------------------------

--
-- Table structure for table `meal_menus`
--

CREATE TABLE `meal_menus` (
  `id` int(11) NOT NULL,
  `day` varchar(30) DEFAULT NULL,
  `breakfast` varchar(150) DEFAULT NULL,
  `lunch` varchar(150) DEFAULT NULL,
  `dinner` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `meal_menus`
--

INSERT INTO `meal_menus` (`id`, `day`, `breakfast`, `lunch`, `dinner`) VALUES
(1, 'Sunday', 'Bread and Egg', 'Rice, Chicken and Vegetables', 'Rice and Fish'),
(2, 'Monday', 'Paratha and Dal', 'Rice, Beef and Vegetables', 'Khichuri'),
(3, 'Tuesday', 'Bread and Banana', 'Rice, Fish and Dal', 'Rice and Chicken'),
(4, 'Wednesday', 'Roti and Egg', 'Rice, Chicken and Vegetables', 'Rice and Fish'),
(5, 'Thursday', 'Paratha and Vegetables', 'Rice, Beef and Dal', 'Rice and Egg');

-- --------------------------------------------------------

--
-- Table structure for table `staff_tasks`
--

CREATE TABLE `staff_tasks` (
  `id` int(11) NOT NULL,
  `task_name` varchar(150) DEFAULT NULL,
  `assigned_staff` varchar(100) DEFAULT NULL,
  `due_day` varchar(30) DEFAULT NULL,
  `task_status` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `staff_tasks`
--

INSERT INTO `staff_tasks` (`id`, `task_name`, `assigned_staff`, `due_day`, `task_status`) VALUES
(1, 'Clean Room Floors', 'Abdul Karim', 'Sunday', 'Pending'),
(2, 'Clean Common Room', 'Abdul Karim', 'Monday', 'Completed'),
(3, 'Wash Common Bathrooms', 'Hasina Begum', 'Tuesday', 'Pending'),
(4, 'Check Water Supply', 'Rahim Uddin', 'Wednesday', 'In Progress'),
(5, 'Clean Dining Area', 'Hasina Begum', 'Thursday', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` varchar(30) DEFAULT NULL,
  `account_status` varchar(20) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `gender`, `dob`, `address`, `role`, `account_status`) VALUES
(1, 'Test', 'test@ex.com', '123456', '01722445566', 'Male', '2003-05-11', 'Dhaka', 'Student', 'Active'),
(2, 'Abdul Karim', 'abdul@ex.com', '234567', '01745678901', 'Male', '1990-05-10', 'Dhaka', 'Staff', 'Active'),
(3, 'rafa jahan', 'rafa.jahan7@gmail.com', '$2y$10$7DhLxPkU6U778Qy/UgvReeGLTxosW7aUdiZ4i47i53C2Jzgbg4yzm', '01834086902', 'Female', '2026-12-30', 'dhaka', 'Staff', 'Active'),
(11, 'nira', 'nira@gmail.com', '$2y$10$ik63wWe9hkDlVXxLR2rXwuvkDMPOq7On9AcJG.SP4eZgLbu8wr61G', '01834086902', 'Female', '2026-12-23', 'dhaka', 'Staff', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cleaning_schedules`
--
ALTER TABLE `cleaning_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laundry_services`
--
ALTER TABLE `laundry_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meal_menus`
--
ALTER TABLE `meal_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_tasks`
--
ALTER TABLE `staff_tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cleaning_schedules`
--
ALTER TABLE `cleaning_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `laundry_services`
--
ALTER TABLE `laundry_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `meal_menus`
--
ALTER TABLE `meal_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff_tasks`
--
ALTER TABLE `staff_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
