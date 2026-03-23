-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 23, 2026 at 08:48 PM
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
-- Database: `dbtecama`
--

-- --------------------------------------------------------

--
-- Table structure for table `pijet`
--

CREATE TABLE `pijet` (
  `pijet_id` int(11) NOT NULL,
  `emri` varchar(30) NOT NULL,
  `lloji` varchar(30) DEFAULT NULL,
  `sasia` int(11) DEFAULT NULL,
  `qmimi` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pijet`
--

INSERT INTO `pijet` (`pijet_id`, `emri`, `lloji`, `sasia`, `qmimi`) VALUES
(300, 'Birra Peja', 'Birra', 50, 1.40),
(301, 'Birra Kaon', 'Birra', 50, 1.50),
(302, 'Heineken', 'Birra', 50, 2.30),
(303, 'Red Bull', 'Energjike', 30, 2.50),
(304, 'Cola', 'Gazuar', 30, 1.20),
(305, 'Schweppes', 'Gazuar', 30, 1.20),
(306, 'Fanta Egzotike', 'Gazuar', 30, 1.20),
(307, 'Golden Eagle', 'Energjike', 30, 1.20),
(308, 'Ice Tea', 'Pa gaz', 30, 1.20),
(309, 'J.Pjeshke', 'Lëng frutash', 30, 1.20),
(310, 'J.Vishnje', 'Lëng frutash', 30, 1.20),
(311, 'J.Boronice', 'Lëng frutash', 30, 1.20),
(312, 'J.Mollë', 'Lëng frutash', 30, 1.20),
(313, 'Laqin', 'Gazuar', 50, 0.80),
(314, 'Ujë', 'Pa gaz', 50, 0.50),
(315, 'GO+', 'Energjike', 30, 0.80),
(316, 'Raki', 'alkoolike', 100, 1.00),
(317, 'Ujë', 'Pa gaz', 50, 0.50),
(318, 'Kafe', 'Kafe', 100, 0.70),
(319, 'Kafe 3*1', 'Kafe', 100, 0.70),
(320, 'Çaj', 'Çaj', 50, 0.50);

-- --------------------------------------------------------

--
-- Table structure for table `porosite`
--

CREATE TABLE `porosite` (
  `porosia_id` int(11) NOT NULL,
  `tavolina_id` int(11) NOT NULL,
  `punetori_id` int(11) NOT NULL,
  `ushqimi_id` int(11) DEFAULT NULL,
  `pijet_id` int(11) DEFAULT NULL,
  `sasia` int(11) NOT NULL,
  `data_porosise` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `puntoret`
--

CREATE TABLE `puntoret` (
  `punetori_id` int(11) NOT NULL,
  `emri` varchar(30) NOT NULL,
  `mbiemri` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `pasword` varchar(100) NOT NULL,
  `roli` varchar(30) NOT NULL,
  `adresa` varchar(50) DEFAULT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `paga` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `puntoret`
--

INSERT INTO `puntoret` (`punetori_id`, `emri`, `mbiemri`, `username`, `pasword`, `roli`, `adresa`, `tel`, `paga`) VALUES
(100, 'Filan', 'Fisteku', 'kamarieri1', '1234', 'kamarier', 'Gavran', '+38344000000', 500.00),
(101, 'Filan2', 'Fisteku2', 'kamarieri2', '4321', 'kamarier', 'Gavran', '+38344000011', 500.00);

-- --------------------------------------------------------

--
-- Table structure for table `tavolinat`
--

CREATE TABLE `tavolinat` (
  `tavolina_id` int(11) NOT NULL,
  `numri_tavolines` int(11) NOT NULL,
  `statusi` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tavolinat`
--

INSERT INTO `tavolinat` (`tavolina_id`, `numri_tavolines`, `statusi`) VALUES
(1, 1, 'E Lirë'),
(2, 2, 'E Zënë');

-- --------------------------------------------------------

--
-- Table structure for table `ushqimi`
--

CREATE TABLE `ushqimi` (
  `ushqimi_id` int(11) NOT NULL,
  `emri` varchar(50) NOT NULL,
  `lloji` varchar(50) DEFAULT NULL,
  `qmimi` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ushqimi`
--

INSERT INTO `ushqimi` (`ushqimi_id`, `emri`, `lloji`, `qmimi`) VALUES
(200, 'Pica Margarita', 'Vogël', 2.50),
(201, 'Pica Margarita', 'Mesme', 5.50),
(202, 'Pica Përshut', 'Vogël', 3.00),
(203, 'Pica Përshut', 'Mesme', 6.00),
(204, 'Pica Suxhuk', 'Vogël', 3.00),
(205, 'Pica Suxhuk', 'Mesme', 6.00),
(206, 'Pica Tuna', 'Vogël', 3.00),
(207, 'Pica Tuna', 'Mesme', 6.00),
(208, 'Pica Familjare', '50cm', 12.00),
(209, 'Pica Familjare', '60cm', 17.00),
(210, 'Hamburger', 'Skara', 1.50),
(211, 'Pleskavica', 'Skara', 3.00),
(212, 'Mish në bardhë', 'Skara', 3.00),
(213, 'Kombinim', 'Skara', 4.50);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pijet`
--
ALTER TABLE `pijet`
  ADD PRIMARY KEY (`pijet_id`);

--
-- Indexes for table `porosite`
--
ALTER TABLE `porosite`
  ADD PRIMARY KEY (`porosia_id`),
  ADD KEY `FK_Porosite_Tavolinat` (`tavolina_id`),
  ADD KEY `FK_Porosite_Puntoret` (`punetori_id`),
  ADD KEY `FK_Porosite_Ushqimi` (`ushqimi_id`),
  ADD KEY `FK_Porosite_Pijet` (`pijet_id`);

--
-- Indexes for table `puntoret`
--
ALTER TABLE `puntoret`
  ADD PRIMARY KEY (`punetori_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tavolinat`
--
ALTER TABLE `tavolinat`
  ADD PRIMARY KEY (`tavolina_id`);

--
-- Indexes for table `ushqimi`
--
ALTER TABLE `ushqimi`
  ADD PRIMARY KEY (`ushqimi_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pijet`
--
ALTER TABLE `pijet`
  MODIFY `pijet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=321;

--
-- AUTO_INCREMENT for table `porosite`
--
ALTER TABLE `porosite`
  MODIFY `porosia_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=400;

--
-- AUTO_INCREMENT for table `puntoret`
--
ALTER TABLE `puntoret`
  MODIFY `punetori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `tavolinat`
--
ALTER TABLE `tavolinat`
  MODIFY `tavolina_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ushqimi`
--
ALTER TABLE `ushqimi`
  MODIFY `ushqimi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=214;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `porosite`
--
ALTER TABLE `porosite`
  ADD CONSTRAINT `FK_Porosite_Pijet` FOREIGN KEY (`pijet_id`) REFERENCES `pijet` (`pijet_id`),
  ADD CONSTRAINT `FK_Porosite_Puntoret` FOREIGN KEY (`punetori_id`) REFERENCES `puntoret` (`punetori_id`),
  ADD CONSTRAINT `FK_Porosite_Tavolinat` FOREIGN KEY (`tavolina_id`) REFERENCES `tavolinat` (`tavolina_id`),
  ADD CONSTRAINT `FK_Porosite_Ushqimi` FOREIGN KEY (`ushqimi_id`) REFERENCES `ushqimi` (`ushqimi_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
