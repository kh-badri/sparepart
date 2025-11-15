-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 14, 2025 at 05:01 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sparepart_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `aturan_apriori`
--

CREATE TABLE `aturan_apriori` (
  `id` int NOT NULL,
  `antecedents` varchar(255) NOT NULL COMMENT 'Bagian "IF" (Misal: busi)',
  `consequents` varchar(255) NOT NULL COMMENT 'Bagian "THEN" (Misal: oli)',
  `support` decimal(10,8) NOT NULL,
  `confidence` decimal(10,8) NOT NULL,
  `lift` decimal(10,8) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aturan_apriori`
--

INSERT INTO `aturan_apriori` (`id`, `antecedents`, `consequents`, `support`, `confidence`, `lift`, `created_at`) VALUES
(1, 'rem_blong_tidak_berfungsi', 'minyak_rem', 0.08813928, 0.84375000, 8.42832880, '2025-11-14 16:00:15'),
(2, 'rem_tidak_pakem', 'piringan_cakram', 0.08161045, 0.81521739, 7.34494885, '2025-11-14 16:00:15'),
(3, 'rem_tidak_pakem', 'kabel_rem', 0.07943417, 0.79347826, 9.34880156, '2025-11-14 16:00:15'),
(4, 'roda_goyang', 'bearing', 0.08705114, 0.78431373, 7.20784314, '2025-11-14 16:00:15'),
(5, 'pengapian_bermasalah', 'cdi', 0.07943417, 0.76842105, 8.50818009, '2025-11-14 16:00:15'),
(6, 'servis_rutin', 'oli', 0.08161045, 0.76530612, 8.90273831, '2025-11-14 16:00:15'),
(7, 'pengapian_bermasalah', 'koil', 0.07834603, 0.75789474, 8.81652232, '2025-11-14 16:00:15'),
(8, 'mesin_susah_menyala', 'busi', 0.08705114, 0.75471698, 5.92807612, '2025-11-14 16:00:15'),
(9, 'starter_mati', 'aki', 0.08705114, 0.75471698, 7.30089374, '2025-11-14 16:00:15'),
(10, 'servis_rutin', 'filter_oli', 0.07943417, 0.74489796, 7.96001424, '2025-11-14 16:00:15'),
(11, 'rem_blong_tidak_berfungsi', 'kampas_rem', 0.07725789, 0.73958333, 4.44233388, '2025-11-14 16:00:15'),
(12, 'kopling_selip', 'kampas_kopling', 0.06420022, 0.73750000, 9.96709559, '2025-11-14 16:00:15'),
(13, 'rem_berdecit', 'kampas_rem', 0.08378672, 0.72641509, 4.36323838, '2025-11-14 16:00:15'),
(14, 'transmisi_berisik', 'gear_set', 0.07072905, 0.71428571, 8.75238095, '2025-11-14 16:00:15'),
(15, 'servis_rutin', 'filter_udara', 0.07399347, 0.69387755, 7.59135083, '2025-11-14 16:00:15'),
(16, 'pengapian_bermasalah', 'soket_pengapian', 0.06964091, 0.67368421, 8.97269260, '2025-11-14 16:00:15'),
(17, 'lampu_mati', 'bohlam', 0.07508161, 0.66990291, 6.34681213, '2025-11-14 16:00:15'),
(18, 'rem_blong_tidak_berfungsi', 'minyak_rem, kampas_rem', 0.06855277, 0.65625000, 9.00139925, '2025-11-14 16:00:15'),
(19, 'rem_tidak_pakem', 'piringan_cakram, kabel_rem', 0.06528836, 0.65217391, 9.98913043, '2025-11-14 16:00:15'),
(20, 'servis_rutin', 'oli, filter_oli', 0.06528836, 0.61224490, 9.37755102, '2025-11-14 16:00:15'),
(21, 'pengapian_bermasalah', 'koil, cdi', 0.05984766, 0.57894737, 9.67368421, '2025-11-14 16:00:15'),
(22, 'servis_rutin', 'oli, filter_udara', 0.05875952, 0.55102041, 9.37755102, '2025-11-14 16:00:15'),
(23, 'servis_rutin', 'filter_oli, filter_udara', 0.05658324, 0.53061224, 9.37755102, '2025-11-14 16:00:15'),
(24, 'pengapian_bermasalah', 'soket_pengapian, cdi', 0.05331882, 0.51578947, 9.48021053, '2025-11-14 16:00:15'),
(25, 'pengapian_bermasalah', 'soket_pengapian, koil', 0.05223069, 0.50526316, 9.67368421, '2025-11-14 16:00:15');

-- --------------------------------------------------------

--
-- Table structure for table `dataset_sparepart`
--

CREATE TABLE `dataset_sparepart` (
  `id` int NOT NULL,
  `tanggal` date NOT NULL,
  `busi` tinyint(1) NOT NULL DEFAULT '0',
  `koil` tinyint(1) NOT NULL DEFAULT '0',
  `cdi` tinyint(1) NOT NULL DEFAULT '0',
  `soket_pengapian` tinyint(1) NOT NULL DEFAULT '0',
  `kampas_rem` tinyint(1) NOT NULL DEFAULT '0',
  `minyak_rem` tinyint(1) NOT NULL DEFAULT '0',
  `piringan_cakram` tinyint(1) NOT NULL DEFAULT '0',
  `kabel_rem` tinyint(1) NOT NULL DEFAULT '0',
  `kampas_kopling` tinyint(1) NOT NULL DEFAULT '0',
  `gear_set` tinyint(1) NOT NULL DEFAULT '0',
  `bearing` tinyint(1) NOT NULL DEFAULT '0',
  `aki` tinyint(1) NOT NULL DEFAULT '0',
  `bohlam` tinyint(1) NOT NULL DEFAULT '0',
  `oli` tinyint(1) NOT NULL DEFAULT '0',
  `filter_udara` tinyint(1) NOT NULL DEFAULT '0',
  `filter_oli` tinyint(1) NOT NULL DEFAULT '0',
  `mesin_susah_menyala` int DEFAULT '0',
  `pengapian_bermasalah` int DEFAULT '0',
  `rem_blong_tidak_berfungsi` int DEFAULT '0',
  `rem_berdecit` int DEFAULT '0',
  `rem_tidak_pakem` int DEFAULT '0',
  `kopling_selip` int DEFAULT '0',
  `transmisi_berisik` int DEFAULT '0',
  `roda_goyang` int DEFAULT '0',
  `starter_mati` int DEFAULT '0',
  `lampu_mati` int DEFAULT '0',
  `servis_rutin` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_rekomendasi`
--

CREATE TABLE `history_rekomendasi` (
  `id` int NOT NULL,
  `sparepart_dicari` varchar(255) NOT NULL,
  `rekomendasi_diberikan` varchar(255) NOT NULL,
  `confidence` decimal(10,8) NOT NULL,
  `lift` decimal(10,8) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `history_rekomendasi`
--

INSERT INTO `history_rekomendasi` (`id`, `sparepart_dicari`, `rekomendasi_diberikan`, `confidence`, `lift`, `created_at`, `updated_at`) VALUES
(4, 'busi', 'oli', 0.63529412, 2.30215492, '2025-11-11 05:21:10', '2025-11-11 12:21:10'),
(5, 'aki', 'bohlam', 0.57575758, 2.26588465, '2025-11-11 06:46:30', '2025-11-11 13:46:30'),
(6, 'roda_goyang', 'bearing', 0.78431373, 7.20784314, '2025-11-14 06:36:41', '2025-11-14 13:36:41');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`, `nama_lengkap`, `email`, `foto`) VALUES
(5, 'badri', '$2y$10$ufHMCOpxBb4qWPM/DNxFp.iWNGrDq6ACJ.X3zJ1VB32M5vj8cZY1O', 'cek cekkk', 'khbadri22@gmail.com', '1753267234_9fe1376f34640f12d145.png'),
(8, 'alwi', '$2y$10$.5reV2X6wsjO9qBJQZp0bOP9YgZ7ieSvPltgMONhZK8TVL//v3Kci', 'alwi', 'alwi@gmail.com', '1758871250_c08f82ff61370606e844.png'),
(9, 'admin', '$2y$10$XsbW/03O5RH2ku1KU2Pscu377BMAVlBdt.Slcm6zSxXloRahTTqjS', 'sayadmin', 'admin225@gmail.com', '1761645445_818f865943734f813699.png'),
(10, 'tes', '$2y$10$DWgHE/LslsBlD820AODB9.lOynWBv/OmMZHgftwMNPaHsEb.LRmWi', NULL, NULL, 'default.png'),
(11, 'madyan', '$2y$10$2Xs58t3xlHy02M7O6uvSk.vX5YXNSXIPDCVIM.kxC7SdAjFvRtlRG', 'Madyan Azzuhri Siahaan', 'madyan@gmail.com', '1762867979_e5d2585013324a657687.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aturan_apriori`
--
ALTER TABLE `aturan_apriori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dataset_sparepart`
--
ALTER TABLE `dataset_sparepart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history_rekomendasi`
--
ALTER TABLE `history_rekomendasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aturan_apriori`
--
ALTER TABLE `aturan_apriori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `dataset_sparepart`
--
ALTER TABLE `dataset_sparepart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history_rekomendasi`
--
ALTER TABLE `history_rekomendasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
