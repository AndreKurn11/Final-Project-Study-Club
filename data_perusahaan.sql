-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2025 at 06:01 PM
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
-- Database: `data_perusahaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `departemen`
--

CREATE TABLE `departemen` (
  `departemen_id` int(11) NOT NULL,
  `nama_departemen` varchar(100) NOT NULL,
  `kode_departemen` varchar(10) NOT NULL,
  `divisi_id` int(11) NOT NULL,
  `kepala_departemen_id` int(11) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departemen`
--

INSERT INTO `departemen` (`departemen_id`, `nama_departemen`, `kode_departemen`, `divisi_id`, `kepala_departemen_id`, `deskripsi`) VALUES
(3, 'Infrastruktur TI', 'INF01', 1, 4, 'Mengatur sistem dan jaringan\r\n'),
(4, 'Pengembangan Aplikasi', 'DEV01', 1, 6, 'Mengembangkan aplikasi internal & eksternal'),
(5, 'Akuntansi', 'ACC01', 2, 9, 'Mengelola pencatatan keuangan'),
(8, 'Payroll', 'PAY01', 3, 4, 'Mengatur pembayaran');

-- --------------------------------------------------------

--
-- Table structure for table `divisi`
--

CREATE TABLE `divisi` (
  `divisi_id` int(11) NOT NULL,
  `nama_divisi` varchar(100) NOT NULL,
  `kode_divisi` varchar(10) NOT NULL,
  `kepala_divisi_id` int(11) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal_dibentuk` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divisi`
--

INSERT INTO `divisi` (`divisi_id`, `nama_divisi`, `kode_divisi`, `kepala_divisi_id`, `lokasi`, `deskripsi`, `tanggal_dibentuk`) VALUES
(1, 'Teknologi ', 'IT01', 3, 'Gedung A Lt.2', 'Pengembangan ', '2015-10-02'),
(5, 'Keuangan', 'FN01', 2, 'Gedung B Lt.1', 'Mengatur cashflow', '2018-01-01');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `karyawan_id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `divisi_id` int(11) NOT NULL,
  `departemen_id` int(11) NOT NULL,
  `jabatan` varchar(20) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `status_kerja` enum('Tetap','Kontrak','Magang') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`karyawan_id`, `nama_lengkap`, `nik`, `email`, `telepon`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `divisi_id`, `departemen_id`, `jabatan`, `tanggal_masuk`, `status_kerja`) VALUES
(1, 'Andi Saputra', 'K001', 'andi@perusahaan.com', '+62812345678', 'Jl. Merdeka No.1', '1990-01-15', 'L', 1, 1, 'Network Engineer', '2018-06-01', 'Tetap');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `departemen`
--
ALTER TABLE `departemen`
  ADD PRIMARY KEY (`departemen_id`);

--
-- Indexes for table `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`divisi_id`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`karyawan_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departemen`
--
ALTER TABLE `departemen`
  MODIFY `departemen_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `divisi`
--
ALTER TABLE `divisi`
  MODIFY `divisi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `karyawan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
