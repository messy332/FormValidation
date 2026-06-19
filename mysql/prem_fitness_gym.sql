-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 13, 2026 at 06:43 AM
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
-- Database: `prem_fitness_gym`
--

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` varchar(10) NOT NULL,
  `first_name` varchar(10) NOT NULL,
  `middle_initial` varchar(2) NOT NULL,
  `last_name` varchar(10) NOT NULL,
  `ex_name` varchar(10) NOT NULL,
  `sex` varchar(8) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(5) NOT NULL,
  `purok` varchar(10) NOT NULL,
  `barangay` varchar(10) NOT NULL,
  `city` varchar(10) NOT NULL,
  `province` varchar(15) NOT NULL,
  `country` varchar(15) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `email_address` varchar(45) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL,
  `auth1` varchar(255) NOT NULL,
  `auth2` varchar(255) NOT NULL,
  `auth3` varchar(255) NOT NULL,
  `role` enum('user','admin','super_admin') NOT NULL DEFAULT 'user',
  `status` enum('pending','approved','rejected','blocked') NOT NULL DEFAULT 'pending',
  `force_setup` tinyint(1) NOT NULL DEFAULT 0,
  `reviewed_by` varchar(10) DEFAULT NULL,
  `approved_by` varchar(10) DEFAULT NULL,
  `reviewed_time` datetime DEFAULT NULL,
  `approval_time` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_time` datetime DEFAULT NULL,
  `created_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `first_name`, `middle_initial`, `last_name`, `ex_name`, `sex`, `birthdate`, `age`, `purok`, `barangay`, `city`, `province`, `country`, `zip_code`, `email_address`, `username`, `password`, `auth1`, `auth2`, `auth3`) VALUES
('2025', 'Parminder', '', 'Cristoria', '', 'Female', '2005-04-19', 20, 'Pandanon-1', 'Mabini', 'Cabadbaran', 'Adn', 'Philippine', '8605', 'parmindercristoria@gmail.com', 'Parminder1', '$2y$10$Q.JOV6nN6QPoLUpaRA2ja.1uPXsw0tUWaBtjAbkNCg8PuwVXXbTgC', '$2y$10$2uM7bfuOB9VwoZMRVlnar.9C.LADmFSfwkhC0axLPBxEmU0sothie', '$2y$10$xROcmpkcF0ackyr5H9dbx.9cbpC7H2STHKrpqN34wjwivbmMSRI/6', '$2y$10$jlDvurvEhciIIGmjjyFan.oKIkQwIB.ZA28PNs9qoRXmV8adfRYIO'),
('2025-0001', '', '', '', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', 'Parminder', '$2y$10$YoTDATMrJm24G8XqNt5vf.FvzwJ/qYIMQLxAAZeGiGKz3zQklhZg2', '$2y$10$sNZg54KHOE0ajhD.KbcGDeKabt3Izw5pO.2mmpAK7jtrtjwkMi2p6', '$2y$10$NgMWBcBu4FK9vb5ZjrHwLuz5ZNlBEC4/MQUBG/tqKfmQzhcsYZZCi', '$2y$10$HbdUZ2WCdT9nlErCQ/s1oufduhvvkBGasdo.NKd7BRVmDx8wQYEIC'),
('2025-0002', 'Parminder', '', 'Cristoria', '', 'Female', '2005-04-19', 20, 'Pandanon-1', 'Mabini', 'Cabadbaran', 'Adn', 'Philippine', '8605', 'parmindercristoria@csucc.edu.ph', 'Parminder2', '$2y$10$5qw15bLmtSwaG8SiYDGk5O5tuA/soBPdM3/FBBy17e7EhKgX927VK', '$2y$10$.Mcb5jUagVPonbV7/qhGEeKcx9efbfWOu6O/tkd9saCKBMPTqpwmS', '$2y$10$xntB8UGS24Q3aEEd/rwcKu19kpP5frXGxVLOzYDguqt5OS7U.Tvk.', '$2y$10$BJI4Hk2fhH60kxxE19QN0utLT/DJIgNKMPIXsuOiX/I2XYs3pAdqi');

--
-- Triggers `signup`
--
DELIMITER $$
CREATE TRIGGER `before_signup_insert` BEFORE INSERT ON `signup` FOR EACH ROW BEGIN
  DECLARE next_number INT;
  DECLARE year_part CHAR(4);
  SET year_part = YEAR(CURDATE());
  -- Get the next number based on the current year
  SELECT IFNULL(MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED)), 0) + 1
  INTO next_number
  FROM signup
  WHERE SUBSTRING(id, 1, 4) = year_part;
  -- Format the new ID (e.g., 2025-0001)
  SET NEW.id = CONCAT(year_part, '-', LPAD(next_number, 4, '0'));
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email_address` (`email_address`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
