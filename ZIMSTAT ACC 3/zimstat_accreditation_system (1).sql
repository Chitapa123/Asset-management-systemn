-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2023 at 08:35 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zimstat accreditation system`
--

-- --------------------------------------------------------

--
-- Table structure for table `personal details`
--

CREATE TABLE `personal details` (
  `full_name` text NOT NULL,
  `ID_number` varchar(30) NOT NULL,
  `cell_number` int(30) NOT NULL,
  `physical_address` varchar(30) NOT NULL,
  `next_of_kin_name` text NOT NULL,
  `next_of_kin_contact` int(30) NOT NULL,
  `Institution` text NOT NULL,
  `Attendance_days` int(30) NOT NULL,
  `area_of_specialisation` text NOT NULL,
  `workshop_number` int(11) NOT NULL,
  `ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal details`
--

INSERT INTO `personal details` (`full_name`, `ID_number`, `cell_number`, `physical_address`, `next_of_kin_name`, `next_of_kin_contact`, `Institution`, `Attendance_days`, `area_of_specialisation`, `workshop_number`, `ID`) VALUES
('', '234', 234, '234', '', 0, '', 0, '', 1, 0),
('MENELSON MUNASHE MASVAURE', '234', 234, '22378 PUMULA SOUTH', '', 0, '', 0, '', 2, 0),
('bsgst', '63-9287273k9939', 92872, '22378 PUMULA SOUTH', 'beatrs', 66778, 'zimstat', 4, 'IT', 3, 0),
('bsgst', '63-9287273k9939', 92872, '22378 PUMULA SOUTH', 'beatrs', 66778, 'zimstat', 4, 'IT', 4, 0),
('bsgst', '63-9287273k9939', 92872, '22378 PUMULA SOUTH', 'beatrs', 66778, 'zimstat', 4, 'IT', 5, 0),
('bsgst', '63-9287273k9939', 92872, '22378 PUMULA SOUTH', 'beatrs', 66778, 'zimstat', 4, 'IT', 6, 0),
('bsgst', '63-9287273k9939', 92872, '22378 PUMULA SOUTH', 'beatrs', 66778, 'zimstat', 4, 'IT', 7, 0),
('', '', 0, '', '', 0, '', 0, '', 8, 0),
('', '', 0, '', '', 0, '', 0, '', 727, 0),
('', '', 0, '', '', 0, '', 0, '', 948, 0),
('', '', 0, '', '', 0, '', 0, '', 1042, 0),
('', '', 0, '', '', 0, '', 0, '', 1275, 0),
('', '', 0, '', '', 0, '', 0, '', 1762, 0),
('', '', 0, '', '', 0, '', 0, '', 1832, 0),
('', '', 0, '', '', 0, '', 0, '', 1954, 0),
('', '', 0, '', '', 0, '', 0, '', 1993, 0),
('', '', 0, '', '', 0, '', 0, '', 3178, 0),
('', '', 0, '', '', 0, '', 0, '', 3766, 0),
('', '', 0, '', '', 0, '', 0, '', 4398, 0),
('', '', 0, '', '', 0, '', 0, '', 4777, 0),
('', '', 0, '', '', 0, '', 0, '', 5127, 0),
('', '', 0, '', '', 0, '', 0, '', 5953, 0),
('', '', 0, '', '', 0, '', 0, '', 6065, 0),
('', '', 0, '', '', 0, '', 0, '', 6499, 0),
('', '', 0, '', '', 0, '', 0, '', 7149, 0),
('', '', 0, '', '', 0, '', 0, '', 7369, 0),
('', '', 0, '', '', 0, '', 0, '', 7796, 0),
('', '', 0, '', '', 0, '', 0, '', 8148, 0),
('', '', 0, '', '', 0, '', 0, '', 8393, 0),
('', '', 0, '', '', 0, '', 0, '', 8498, 0),
('', '', 0, '', '', 0, '', 0, '', 8791, 0),
('', '', 0, '', '', 0, '', 0, '', 8905, 0),
('', '', 0, '', '', 0, '', 0, '', 8906, 0),
('', '', 0, '', '', 0, '', 0, '', 8907, 0),
('', '', 0, '', '', 0, '', 0, '', 8908, 0),
('', '', 0, '', '', 0, '', 0, '', 8909, 0),
('', '', 0, '', '', 0, '', 0, '', 8910, 0),
('', '', 0, '', '', 0, '', 0, '', 9271, 0),
('', '', 0, '', '', 0, '', 0, '', 9485, 0),
('', '', 0, '', '', 0, '', 0, '', 9486, 0),
('', '', 0, '', '', 0, '', 0, '', 9487, 0),
('', '', 0, '', '', 0, '', 0, '', 9488, 0),
('', '', 0, '', '', 0, '', 0, '', 9489, 0),
('', '', 0, '', '', 0, '', 0, '', 9490, 0),
('', '', 0, '', '', 0, '', 0, '', 9491, 0),
('', '', 0, '', '', 0, '', 0, '', 9506, 0),
('', '', 0, '', '', 0, '', 0, '', 9507, 0),
('', '', 0, '', '', 0, '', 0, '', 9508, 0),
('', '', 0, '', '', 0, '', 0, '', 9509, 0),
('', '', 0, '', '', 0, '', 0, '', 9510, 0),
('', '', 0, '', '', 0, '', 0, '', 9511, 0),
('', '', 0, '', '', 0, '', 0, '', 9512, 0),
('', '', 0, '', '', 0, '', 0, '', 9513, 0),
('', '', 0, '', '', 0, '', 0, '', 9514, 0),
('', '', 0, '', '', 0, '', 0, '', 9515, 0),
('', '', 0, '', '', 0, '', 0, '', 9516, 0),
('', '', 0, '', '', 0, '', 0, '', 9517, 0),
('', '', 0, '', '', 0, '', 0, '', 9518, 0),
('', '', 0, '', '', 0, '', 0, '', 9519, 0),
('', '', 0, '', '', 0, '', 0, '', 9520, 0),
('', '', 0, '', '', 0, '', 0, '', 9521, 0),
('', '', 0, '', '', 0, '', 0, '', 9522, 0),
('', '', 0, '', '', 0, '', 0, '', 9523, 0),
('', '', 0, '', '', 0, '', 0, '', 21199, 0),
('', '', 0, '', '', 0, '', 0, '', 28748, 0),
('', '', 0, '', '', 0, '', 0, '', 34314, 0),
('', '', 0, '', '', 0, '', 0, '', 43360, 0),
('', '', 0, '', '', 0, '', 0, '', 49297, 0),
('', '', 0, '', '', 0, '', 0, '', 53626, 0),
('', '', 0, '', '', 0, '', 0, '', 61136, 0),
('', '', 0, '', '', 0, '', 0, '', 61137, 0),
('', '', 0, '', '', 0, '', 0, '', 61138, 0),
('', '', 0, '', '', 0, '', 0, '', 64706, 0),
('', '', 0, '', '', 0, '', 0, '', 75705, 0),
('', '', 0, '', '', 0, '', 0, '', 80940, 0),
('', '', 0, '', '', 0, '', 0, '', 80941, 0),
('', '', 0, '', '', 0, '', 0, '', 80942, 0),
('', '', 0, '', '', 0, '', 0, '', 80943, 0),
('', '', 0, '', '', 0, '', 0, '', 80944, 0),
('', '', 0, '', '', 0, '', 0, '', 80945, 0),
('', '', 0, '', '', 0, '', 0, '', 80946, 0),
('', '', 0, '', '', 0, '', 0, '', 80947, 0),
('', '', 0, '', '', 0, '', 0, '', 80948, 0),
('', '', 0, '', '', 0, '', 0, '', 80949, 0),
('', '', 0, '', '', 0, '', 0, '', 84660, 0),
('', '', 0, '', '', 0, '', 0, '', 84661, 0),
('', '', 0, '', '', 0, '', 0, '', 90228, 0),
('trakunda', 'pote', 987654321, '34 SHANA CRESCENT ZENGEZA 1', 'Romeo Karidza Karidza', 773708878, 'SAAA', 7, 'pote', 90229, 0),
('trakunda', 'pote', 987654321, '34 SHANA CRESCENT ZENGEZA 1', 'Romeo Karidza Karidza', 773708878, 'SAAA', 7, 'pote', 90230, 0),
('trakunda', 'pote', 987654321, '34 SHANA CRESCENT ZENGEZA 1', 'Romeo Karidza Karidza', 773708878, 'SAAA', 7, 'pote', 90231, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `personal details`
--
ALTER TABLE `personal details`
  ADD PRIMARY KEY (`workshop_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `personal details`
--
ALTER TABLE `personal details`
  MODIFY `workshop_number` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90232;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
