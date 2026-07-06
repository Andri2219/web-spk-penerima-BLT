-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 16, 2025 at 02:54 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_dss`
--

-- --------------------------------------------------------

--
-- Table structure for table `saw_alternatives`
--

CREATE TABLE `saw_alternatives` (
  `id_alternative` smallint UNSIGNED NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `saw_alternatives`
--

INSERT INTO `saw_alternatives` (`id_alternative`, `name`) VALUES
(1, 'Agus Setiawan'),
(2, 'Budi Santoso'),
(3, 'Citra Dewi'),
(4, 'Dedi Prasetyo'),
(5, 'Eko Wibowo'),
(10, 'Nur'),
(9, 'Siti'),
(11, 'yoga');

-- --------------------------------------------------------

--
-- Table structure for table `saw_criterias`
--

CREATE TABLE `saw_criterias` (
  `id_criteria` tinyint UNSIGNED NOT NULL,
  `criteria` varchar(100) NOT NULL,
  `weight` float NOT NULL,
  `attribute` set('benefit','cost') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `saw_criterias`
--

INSERT INTO `saw_criterias` (`id_criteria`, `criteria`, `weight`, `attribute`) VALUES
(1, 'Penghasilan', 20, 'cost'),
(2, 'Pekerjaan', 15, 'cost'),
(3, 'Bentuk Rumah', 10, 'cost'),
(4, 'Tanggungan', 10, 'benefit'),
(5, 'Domisili', 10, 'benefit'),
(6, 'Status Kemiskinan', 20, 'cost'),
(7, 'Status Kepemilikan Rumah', 15, 'cost');

-- --------------------------------------------------------

--
-- Table structure for table `saw_evaluations`
--

CREATE TABLE `saw_evaluations` (
  `id_alternative` smallint UNSIGNED NOT NULL,
  `id_criteria` tinyint UNSIGNED NOT NULL,
  `id_subcriteria` tinyint UNSIGNED NOT NULL,
  `value` float NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `saw_evaluations`
--

INSERT INTO `saw_evaluations` (`id_alternative`, `id_criteria`, `id_subcriteria`, `value`) VALUES
(1, 1, 3, 5),
(1, 2, 6, 4),
(1, 3, 9, 3),
(1, 4, 12, 5),
(1, 5, 16, 5),
(1, 6, 19, 3),
(1, 7, 24, 4),
(2, 1, 2, 4),
(2, 2, 5, 4),
(2, 3, 11, 5),
(2, 4, 13, 4),
(2, 5, 17, 3),
(2, 6, 19, 3),
(2, 7, 23, 3),
(3, 1, 3, 5),
(3, 2, 7, 5),
(3, 3, 11, 5),
(3, 4, 15, 4),
(3, 5, 16, 5),
(3, 6, 20, 4),
(3, 7, 22, 3),
(4, 1, 1, 3),
(4, 2, 8, 5),
(4, 3, 9, 3),
(4, 4, 15, 4),
(4, 5, 16, 5),
(4, 6, 19, 3),
(4, 7, 24, 4),
(5, 1, 2, 4),
(5, 2, 5, 4),
(5, 3, 10, 4),
(5, 4, 14, 4),
(5, 5, 17, 3),
(5, 6, 19, 3),
(5, 7, 23, 3);

-- --------------------------------------------------------

--
-- Table structure for table `saw_subcriterias`
--

CREATE TABLE `saw_subcriterias` (
  `id_subcriteria` int NOT NULL,
  `id_criteria` tinyint UNSIGNED NOT NULL,
  `subcriteria` varchar(100) NOT NULL,
  `weight` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `saw_subcriterias`
--

INSERT INTO `saw_subcriterias` (`id_subcriteria`, `id_criteria`, `subcriteria`, `weight`) VALUES
(1, 1, '≤ 600.000', 3),
(2, 1, '600.000 – 1 jt', 4),
(3, 1, '1 jt – 2,5 jt', 5),
(4, 2, 'Pengangguran', 3),
(5, 2, 'Pedagang', 4),
(6, 2, 'Petani', 4),
(7, 2, 'Wiraswasta', 5),
(8, 2, 'Karyawan Swasta', 5),
(9, 3, 'Dinding/papan', 3),
(10, 3, 'Geribik', 4),
(11, 3, 'Permanen', 5),
(12, 4, 'Anak Sekolah', 5),
(13, 4, 'Balita', 4),
(14, 4, 'Ibu hamil', 4),
(15, 4, 'Lansia', 4),
(16, 5, 'Warga asli', 5),
(17, 5, 'Pendatang', 3),
(18, 6, 'Sangat miskin', 2),
(19, 6, 'Miskin', 3),
(20, 6, 'Rentan miskin', 4),
(21, 6, 'Tidak miskin', 5),
(22, 7, 'Sewa', 3),
(23, 7, 'Tinggal Bersama Orang Tua', 3),
(24, 7, 'Milik Pribadi', 4);

-- --------------------------------------------------------

--
-- Table structure for table `saw_users`
--

CREATE TABLE `saw_users` (
  `id_user` int NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `saw_users`
--

INSERT INTO `saw_users` (`id_user`, `username`, `password`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `saw_alternatives`
--
ALTER TABLE `saw_alternatives`
  ADD PRIMARY KEY (`id_alternative`);

--
-- Indexes for table `saw_criterias`
--
ALTER TABLE `saw_criterias`
  ADD PRIMARY KEY (`id_criteria`);

--
-- Indexes for table `saw_evaluations`
--
ALTER TABLE `saw_evaluations`
  ADD PRIMARY KEY (`id_alternative`,`id_subcriteria`);

--
-- Indexes for table `saw_subcriterias`
--
ALTER TABLE `saw_subcriterias`
  ADD PRIMARY KEY (`id_subcriteria`),
  ADD KEY `id_criteria` (`id_criteria`);

--
-- Indexes for table `saw_users`
--
ALTER TABLE `saw_users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `saw_alternatives`
--
ALTER TABLE `saw_alternatives`
  MODIFY `id_alternative` smallint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `saw_subcriterias`
--
ALTER TABLE `saw_subcriterias`
  MODIFY `id_subcriteria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `saw_users`
--
ALTER TABLE `saw_users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `saw_subcriterias`
--
ALTER TABLE `saw_subcriterias`
  ADD CONSTRAINT `saw_subcriterias_ibfk_1` FOREIGN KEY (`id_criteria`) REFERENCES `saw_criterias` (`id_criteria`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
