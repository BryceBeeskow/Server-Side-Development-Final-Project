-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 16, 2025 at 05:48 PM
-- Server version: 11.4.7-MariaDB-deb12-log
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u431967787_wmlcjYyNA_GamePlanDB`
--

-- --------------------------------------------------------

--
-- Table structure for table `Events`
--

CREATE TABLE `Events` (
  `eventID` int(11) NOT NULL,
  `eventName` varchar(100) NOT NULL,
  `eventDate` date NOT NULL,
  `location` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Events`
--

INSERT INTO `Events` (`eventID`, `eventName`, `eventDate`, `location`) VALUES
(1, 'Fall Football Tournament', '2025-10-12', 'Minneapolis'),
(2, 'Winter Basketball Classic', '2025-12-05', 'St. Paul'),
(3, 'Spring Volleyball Invitational', '2026-04-20', 'Duluth'),
(4, 'Summer Track Meet', '2026-06-18', 'Rochester');

-- --------------------------------------------------------

--
-- Table structure for table `Players`
--

CREATE TABLE `Players` (
  `playerID` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Players`
--

INSERT INTO `Players` (`playerID`, `firstName`, `lastName`, `email`, `phone`) VALUES
(1, 'Bruce', 'Wayne', 'BWayne@gmail.com', '612-456-4564'),
(2, 'Pamela', 'Lillian', 'PamLillian@gmail.com', '615-254-4564'),
(3, 'Bryce', 'Beeskow', 'bryce@mail.com', '123-456-4564'),
(4, 'Peter', 'Parker', 'Pparker@mail.com', '555-545-4564'),
(5, 'Michael', 'Johnson', 'MJ@mail.com', '555-555-5555');

-- --------------------------------------------------------

--
-- Table structure for table `Registrations`
--

CREATE TABLE `Registrations` (
  `registrationID` int(11) NOT NULL,
  `playerID` int(11) NOT NULL,
  `eventID` int(11) NOT NULL,
  `registrationDate` date NOT NULL,
  `paid` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Registrations`
--

INSERT INTO `Registrations` (`registrationID`, `playerID`, `eventID`, `registrationDate`, `paid`) VALUES
(1, 1, 1, '2025-10-01', 1),
(2, 2, 2, '2025-11-20', 0),
(3, 3, 1, '2025-09-28', 1),
(4, 4, 3, '2026-03-02', 1),
(5, 5, 4, '2026-05-10', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Events`
--
ALTER TABLE `Events`
  ADD PRIMARY KEY (`eventID`);

--
-- Indexes for table `Players`
--
ALTER TABLE `Players`
  ADD PRIMARY KEY (`playerID`);

--
-- Indexes for table `Registrations`
--
ALTER TABLE `Registrations`
  ADD PRIMARY KEY (`registrationID`),
  ADD KEY `playerID` (`playerID`),
  ADD KEY `eventID` (`eventID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Events`
--
ALTER TABLE `Events`
  MODIFY `eventID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Players`
--
ALTER TABLE `Players`
  MODIFY `playerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Registrations`
--
ALTER TABLE `Registrations`
  MODIFY `registrationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Registrations`
--
ALTER TABLE `Registrations`
  ADD CONSTRAINT `Registrations_ibfk_1` FOREIGN KEY (`playerID`) REFERENCES `Players` (`playerID`),
  ADD CONSTRAINT `Registrations_ibfk_2` FOREIGN KEY (`eventID`) REFERENCES `Events` (`eventID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
