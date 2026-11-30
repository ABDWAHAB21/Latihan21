-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 30, 2026 at 06:29 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `login`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `provinsi_nama` varchar(100) NOT NULL,
  `kabupaten_nama` varchar(100) NOT NULL,
  `kecamatan_nama` varchar(100) NOT NULL,
  `kelurahan_nama` varchar(100) NOT NULL,
  `rumah` varchar(150) NOT NULL DEFAULT '',
  `tanggal_booking` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `nama_lengkap`, `no_telepon`, `provinsi_nama`, `kabupaten_nama`, `kecamatan_nama`, `kelurahan_nama`, `rumah`, `tanggal_booking`) VALUES
(1, 'faisal', '08525567688', 'PAPUA', 'KOTA JAYAPURA', 'JAYAPURA SELATAN', 'ENTROP', 'Tipe L6', '2026-11-28 23:50:19'),
(2, 'Abd Wahab akuba', '089828829888', 'DI YOGYAKARTA', 'KABUPATEN KULON PROGO', 'SAMIGALUH', 'NGARGOSARI', 'Tipe L7', '2026-11-28 23:52:51'),
(3, 'Abd Wahab akuba', '08525567688', 'JAWA TENGAH', 'KABUPATEN BLORA', 'TODANAN', 'CANDI', 'tipe 36 verlina', '2026-12-01 02:15:35');

-- --------------------------------------------------------

--
-- Table structure for table `data_user`
--

CREATE TABLE `data_user` (
  `id_user` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp` int NOT NULL,
  `kebutuhan` varchar(500) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kunci_admin`
--

CREATE TABLE `kunci_admin` (
  `id` tinyint UNSIGNED NOT NULL,
  `password_khusus` char(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kunci_admin`
--

INSERT INTO `kunci_admin` (`id`, `password_khusus`) VALUES
(1, '36fcb01dcb59dde29a81ac38321e60a77ea35395395b55a2a17920b0728d5bcd');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `id` int NOT NULL,
  `jenis_kelamin` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `provinsi_id` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `provinsi_nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kabupaten_id` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kabupaten_nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kecamatan_id` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kecamatan_nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kelurahan_id` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kelurahan_nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`username`, `nama`, `password`, `id`, `jenis_kelamin`, `provinsi_id`, `provinsi_nama`, `kabupaten_id`, `kabupaten_nama`, `kecamatan_id`, `kecamatan_nama`, `kelurahan_id`, `kelurahan_nama`, `role`) VALUES
('ajadhja', 'hkjahja', '$2y$10$dpLzjPhMPVRd./Eg09lyk.Fh5bN7Zgqph1VaR/FjMDlmU0E8dEHr2', 11, 'Laki-laki', '35', 'JAWA TIMUR', '3516', 'KABUPATEN MOJOKERTO', '3516170', 'DAWAR BLANDONG', '3516170017', 'TEMUIRENG', 'admin'),
('admin', 'Abd Wahab akuba', '$2y$10$YSqzhoBBEg4ZAd6wWWUoNui8vKIFQMN6.73CTtVzfUAna/dV63ilW', 12, 'Laki-laki', '35', 'JAWA TIMUR', '3517', 'KABUPATEN JOMBANG', '3517171', 'NGUSIKAN', '3517171009', 'CUPAK', 'admin'),
('saya@', 'saya', '$2y$10$HZaBlLCB4NbnkAiTYPMOUe.hAPSE2slOaetCuvA3xZeYkDhGZd51e', 13, 'Laki-laki', '75', 'GORONTALO', '7501', 'KABUPATEN BOALEMO', '7501031', 'MANANGGU', '7501031009', 'TABULO SELATAN', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `perumahan`
--

CREATE TABLE `perumahan` (
  `id` int NOT NULL,
  `nama_tipe` varchar(100) NOT NULL,
  `harga` bigint NOT NULL,
  `kamar_tidur` int NOT NULL DEFAULT '0',
  `kamar_mandi` int NOT NULL DEFAULT '0',
  `luas_tanah` int NOT NULL DEFAULT '0',
  `luas_bangunan` int NOT NULL DEFAULT '0',
  `deskripsi` text,
  `foto` varchar(255) NOT NULL DEFAULT '',
  `status` enum('tersedia','terjual') NOT NULL DEFAULT 'tersedia',
  `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `perumahan`
--

INSERT INTO `perumahan` (`id`, `nama_tipe`, `harga`, `kamar_tidur`, `kamar_mandi`, `luas_tanah`, `luas_bangunan`, `deskripsi`, `foto`, `status`, `dibuat`) VALUES
(1, 'tipe 36 verlina', 1777, 2, 1, 222, 222, 'bannyak dekat', 'be87f87b6ba071d04da44c90.jpg', 'tersedia', '2026-12-01 02:12:24');

-- --------------------------------------------------------

--
-- Table structure for table `rumah_foto`
--

CREATE TABLE `rumah_foto` (
  `id` int NOT NULL,
  `rumah_id` int NOT NULL,
  `nama_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rumah_foto`
--

INSERT INTO `rumah_foto` (`id`, `rumah_id`, `nama_file`) VALUES
(1, 1, 'd59864c0413bfc17d652eb5d.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_user`
--
ALTER TABLE `data_user`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `kunci_admin`
--
ALTER TABLE `kunci_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `perumahan`
--
ALTER TABLE `perumahan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rumah_foto`
--
ALTER TABLE `rumah_foto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rumah_id` (`rumah_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `data_user`
--
ALTER TABLE `data_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `perumahan`
--
ALTER TABLE `perumahan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rumah_foto`
--
ALTER TABLE `rumah_foto`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rumah_foto`
--
ALTER TABLE `rumah_foto`
  ADD CONSTRAINT `rumah_foto_ibfk_1` FOREIGN KEY (`rumah_id`) REFERENCES `perumahan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
