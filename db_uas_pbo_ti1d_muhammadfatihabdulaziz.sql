-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 25, 2026 at 06:41 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas_pbo_ti1d_muhammadfatihabdulaziz`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_mahasiswa`
--

CREATE TABLE `tabel_mahasiswa` (
  `id_mahasiswa` int NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `nim` varchar(15) NOT NULL,
  `semester` int NOT NULL,
  `tarif_ukt_nominal` int NOT NULL,
  `jenis_pembayaran` enum('mandiri','bidikmisi','prestasi') NOT NULL,
  `golongan_ukt` int DEFAULT NULL,
  `nama_wali` varchar(100) DEFAULT NULL,
  `nomor_kip_kuliah` varchar(50) DEFAULT NULL,
  `dana_saku_subsidi` int DEFAULT NULL,
  `nama_instansi_beasiswa` varchar(100) DEFAULT NULL,
  `beasiswa` int DEFAULT NULL,
  `minimal_ipk_syarat` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_mahasiswa`
--

INSERT INTO `tabel_mahasiswa` (`id_mahasiswa`, `nama_mahasiswa`, `nim`, `semester`, `tarif_ukt_nominal`, `jenis_pembayaran`, `golongan_ukt`, `nama_wali`, `nomor_kip_kuliah`, `dana_saku_subsidi`, `nama_instansi_beasiswa`, `beasiswa`, `minimal_ipk_syarat`) VALUES
(1, 'Andi Saputra', '10123001', 3, 5000000, 'mandiri', 4, 'Budi Saputra', NULL, NULL, NULL, NULL, NULL),
(2, 'Siti Aminah', '10123002', 3, 6500000, 'mandiri', 5, 'Rahmat Hidayat', NULL, NULL, NULL, NULL, NULL),
(3, 'Reza Pratama', '10122003', 5, 4000000, 'mandiri', 3, 'Joko Anwar', NULL, NULL, NULL, NULL, NULL),
(4, 'Dewi Lestari', '10121004', 7, 7500000, 'mandiri', 6, 'Haryanto', NULL, NULL, NULL, NULL, NULL),
(5, 'Fahmi Idris', '10123005', 3, 3000000, 'mandiri', 2, 'Sholeh', NULL, NULL, NULL, NULL, NULL),
(6, 'Ayu Wandira', '10122006', 5, 5000000, 'mandiri', 4, 'Wawan Setiawan', NULL, NULL, NULL, NULL, NULL),
(7, 'Hendra Gunawan', '10121007', 7, 4000000, 'mandiri', 3, 'Gunawan Sudirman', NULL, NULL, NULL, NULL, NULL),
(8, 'Nisa Sabyan', '10124008', 1, 6500000, 'mandiri', 5, 'Heri', NULL, NULL, NULL, NULL, NULL),
(9, 'Galih Rakasiwi', '10123009', 3, 0, 'bidikmisi', NULL, NULL, 'KIP-2023-001A', 4200000, NULL, NULL, NULL),
(10, 'Ratna Galih', '10122010', 5, 0, 'bidikmisi', NULL, NULL, 'KIP-2022-045B', 4200000, NULL, NULL, NULL),
(11, 'Ahmad Dhani', '10121011', 7, 0, 'bidikmisi', NULL, NULL, 'KIP-2021-088C', 4200000, NULL, NULL, NULL),
(12, 'Mulan Jameela', '10124012', 1, 0, 'bidikmisi', NULL, NULL, 'KIP-2024-012D', 4200000, NULL, NULL, NULL),
(13, 'Dian Sastro', '10123013', 3, 0, 'bidikmisi', NULL, NULL, 'KIP-2023-099E', 4200000, NULL, NULL, NULL),
(14, 'Nicholas Saputra', '10122014', 5, 0, 'bidikmisi', NULL, NULL, 'KIP-2022-101F', 4200000, NULL, NULL, NULL),
(15, 'Kevin Sanjaya', '10123015', 3, 2000000, 'prestasi', NULL, NULL, NULL, NULL, 'Djarum Foundation', 8000000, 3.50),
(16, 'Marcus Gideon', '10122016', 5, 1000000, 'prestasi', NULL, NULL, NULL, NULL, 'BCA Syariah', 10000000, 3.25),
(17, 'Anthony Ginting', '10121017', 7, 1500000, 'prestasi', NULL, NULL, NULL, NULL, 'Tanoto Foundation', 7500000, 3.50),
(18, 'Jonatan Christie', '10124018', 1, 0, 'prestasi', NULL, NULL, NULL, NULL, 'Kemenpora RI', 12000000, 3.00),
(19, 'Gregoria Mariska', '10123019', 3, 2500000, 'prestasi', NULL, NULL, NULL, NULL, 'Bank Mandiri', 6000000, 3.20),
(20, 'Apriyani Rahayu', '10122020', 5, 0, 'prestasi', NULL, NULL, NULL, NULL, 'Gudang Garam', 9000000, 3.30);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_mahasiswa`
--
ALTER TABLE `tabel_mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_mahasiswa`
--
ALTER TABLE `tabel_mahasiswa`
  MODIFY `id_mahasiswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
