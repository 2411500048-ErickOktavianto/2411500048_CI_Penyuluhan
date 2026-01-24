-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 24, 2026 at 06:28 AM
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
-- Database: `penyuluhan`
--

-- --------------------------------------------------------

--
-- Table structure for table `anak`
--

CREATE TABLE `anak` (
  `id_anak` int NOT NULL,
  `ortu_id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nik` bigint NOT NULL,
  `jk` varchar(10) NOT NULL,
  `bb_lahir` decimal(4,2) DEFAULT NULL,
  `tgl_lahir` date NOT NULL,
  `tb_lahir` decimal(10,0) NOT NULL,
  `goldar` varchar(20) NOT NULL,
  `create_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anak`
--

INSERT INTO `anak` (`id_anak`, `ortu_id`, `nama`, `nik`, `jk`, `bb_lahir`, `tgl_lahir`, `tb_lahir`, `goldar`, `create_at`) VALUES
(3, 4, 'Devid Winata', 1234123131231231, 'Laki-laki', '30.00', '2025-12-05', '34', 'O', '2025-12-15 19:24:04'),
(4, 5, 'KOIL', 1231313131311, 'Perempuan', '3.40', '2025-12-11', '120', 'A', '2025-12-15 19:47:15');

-- --------------------------------------------------------

--
-- Table structure for table `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id_kunjungan` int NOT NULL,
  `anak_id` int NOT NULL,
  `tgl_kunjungan` date NOT NULL,
  `fasilitas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kunjungan`
--

INSERT INTO `kunjungan` (`id_kunjungan`, `anak_id`, `tgl_kunjungan`, `fasilitas`) VALUES
(2, 3, '2025-12-11', 'Vaskin'),
(3, 4, '2025-12-19', 'Konsultasi');

-- --------------------------------------------------------

--
-- Table structure for table `ortu`
--

CREATE TABLE `ortu` (
  `id_ortu` int NOT NULL,
  `nama_ibu` varchar(55) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nama_ayah` varchar(50) NOT NULL,
  `hubungan` varchar(32) NOT NULL,
  `telp` varchar(15) NOT NULL,
  `alamat` varchar(124) NOT NULL,
  `create_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ortu`
--

INSERT INTO `ortu` (`id_ortu`, `nama_ibu`, `nama_ayah`, `hubungan`, `telp`, `alamat`, `create_at`) VALUES
(4, 'Siti Nurlela', 'Budi', 'kandung', '081377786476', 'adawd', '2025-12-03 22:43:05'),
(5, 'adad', 'Budi', 'kandung', '081377786476', 'addawd', '2025-12-03 22:46:24');

-- --------------------------------------------------------

--
-- Table structure for table `pengukuran`
--

CREATE TABLE `pengukuran` (
  `id_ukur` int NOT NULL,
  `kunjungan_id` int NOT NULL,
  `anak_id` int NOT NULL,
  `ortu_id` int NOT NULL,
  `tgl_ukur` date NOT NULL,
  `bb` decimal(5,2) DEFAULT NULL,
  `tb` decimal(5,2) DEFAULT NULL,
  `lk` decimal(5,2) DEFAULT NULL,
  `vaksin` varchar(30) NOT NULL,
  `status_gizi` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengukuran`
--

INSERT INTO `pengukuran` (`id_ukur`, `kunjungan_id`, `anak_id`, `ortu_id`, `tgl_ukur`, `bb`, `tb`, `lk`, `vaksin`, `status_gizi`) VALUES
(5, 2, 3, 5, '2025-12-03', '20.78', '20.32', '20.10', 'Kental', 'Gizi Seimbang'),
(6, 2, 4, 4, '2026-01-15', '20.00', '156.00', '30.00', 'AWDAD', 'Gizi Kurang');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `name`, `email`, `password`) VALUES
(1, 'admin', 'admin@gmail.com', '202cb962ac59075b964b07152d234b70');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anak`
--
ALTER TABLE `anak`
  ADD PRIMARY KEY (`id_anak`),
  ADD KEY `anak_ortu` (`ortu_id`);

--
-- Indexes for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id_kunjungan`),
  ADD KEY `kunjungan_anak` (`anak_id`);

--
-- Indexes for table `ortu`
--
ALTER TABLE `ortu`
  ADD PRIMARY KEY (`id_ortu`);

--
-- Indexes for table `pengukuran`
--
ALTER TABLE `pengukuran`
  ADD PRIMARY KEY (`id_ukur`),
  ADD KEY `kunjungan_pengukuran` (`kunjungan_id`),
  ADD KEY `pengukuran_ortu` (`ortu_id`),
  ADD KEY `pengukuran_nama_anak` (`anak_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anak`
--
ALTER TABLE `anak`
  MODIFY `id_anak` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id_kunjungan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ortu`
--
ALTER TABLE `ortu`
  MODIFY `id_ortu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengukuran`
--
ALTER TABLE `pengukuran`
  MODIFY `id_ukur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anak`
--
ALTER TABLE `anak`
  ADD CONSTRAINT `anak_ortu` FOREIGN KEY (`ortu_id`) REFERENCES `ortu` (`id_ortu`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD CONSTRAINT `kunjungan_anak` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id_anak`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `pengukuran`
--
ALTER TABLE `pengukuran`
  ADD CONSTRAINT `kunjungan_pengukuran` FOREIGN KEY (`kunjungan_id`) REFERENCES `kunjungan` (`id_kunjungan`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `pengukuran_nama_anak` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id_anak`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `pengukuran_ortu` FOREIGN KEY (`ortu_id`) REFERENCES `ortu` (`id_ortu`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
