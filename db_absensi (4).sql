-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2026 at 03:49 AM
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
-- Database: `db_absensi`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `status` enum('hadir','terlambat','izin','alpha') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `id_siswa`, `tanggal`, `jam_masuk`, `status`, `created_at`) VALUES
(10, 16, '2026-06-23', '07:43:20', 'terlambat', '2026-06-23 00:43:20'),
(11, 17, '2026-06-23', '07:54:59', 'terlambat', '2026-06-23 00:54:59'),
(12, 18, '2026-06-23', '09:52:34', 'terlambat', '2026-06-23 02:52:34'),
(13, 19, '2026-06-23', '09:53:56', 'terlambat', '2026-06-23 02:53:56'),
(15, 20, '2026-06-23', '11:20:48', 'hadir', '2026-06-23 04:20:48'),
(16, 21, '2026-06-23', '12:10:33', 'terlambat', '2026-06-23 05:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `izin`
--

CREATE TABLE `izin` (
  `id` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `sampai` date NOT NULL,
  `jenis` enum('izin','sakit') NOT NULL,
  `keterangan` text NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int(11) NOT NULL,
  `nama_kelas` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `created_at`) VALUES
(15, 'XI RPL 2\r\n', '2026-06-11 05:28:37'),
(18, 'X RPL 1', '2026-06-23 05:11:04'),
(19, 'XI RPL 3', '2026-06-23 05:11:28');

-- --------------------------------------------------------

--
-- Table structure for table `setting_absensi`
--

CREATE TABLE `setting_absensi` (
  `id` int(11) NOT NULL,
  `jam_mulai` time NOT NULL,
  `batas_terlambat` time NOT NULL,
  `jam_tutup` time NOT NULL,
  `hari_aktif` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `setting_absensi`
--

INSERT INTO `setting_absensi` (`id`, `jam_mulai`, `batas_terlambat`, `jam_tutup`, `hari_aktif`, `created_at`) VALUES
(1, '06:00:00', '12:00:00', '23:00:00', 'Senin,Selasa,Rabu,Kamis,Jumat', '2026-06-05 10:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nisn` varchar(30) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `qr_code` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `user_id`, `nisn`, `nama`, `jk`, `id_kelas`, `foto`, `qr_code`, `created_at`) VALUES
(14, 49, '24250089', 'Muhammad Farid Malik', 'L', 15, NULL, '24250089', '2026-06-11 07:21:24'),
(15, 50, '2425667', 'Hendrik Wildansyah', 'L', 15, NULL, '2425667', '2026-06-11 07:33:04'),
(16, 51, '2425009', 'Bagas Natasaputra', 'P', 15, NULL, '2425009', '2026-06-23 00:40:11'),
(17, 52, '123456789011', 'Agus', 'L', 15, NULL, '123456789011', '2026-06-23 00:53:45'),
(18, 53, '32887465', 'rosiyanti', 'P', 15, NULL, '32887465', '2026-06-23 02:52:22'),
(19, 54, '66388163', 'nindiya', 'P', 15, NULL, '66388163', '2026-06-23 02:53:41'),
(20, 55, '00977827', 'ALPIN GANTENG', 'L', 15, NULL, '00977827', '2026-06-23 04:16:31'),
(21, 56, '12345432', 'lael', 'P', 15, NULL, '12345432', '2026-06-23 05:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','wali_kelas','siswa') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$DbSzYtpD1na9zdJB/6De8eF8CXdteYy3a1t3EzHe0U6vjzuE26fYa', 'admin', '2026-06-05 10:19:21'),
(48, 'wali.kelas123', '$2y$10$S/BZyMhgEwC7PJObtRHocO/TvVUfrIaRmk6/sZDvZ603STnu1mkwC', 'wali_kelas', '2026-06-11 07:20:42'),
(49, 'muhammad.farid123', '$2y$10$E5H/EVAfa7sVUQ/eLb4lV.Tnpos8kPTI3xiT49XvtV2NuZdXlYcNW', 'siswa', '2026-06-11 07:21:24'),
(50, 'hendrik.wildansyah123', '$2y$10$lRWWM1pgAMn06Zo8WjTUq.zSCZgv2CL5UFxuSiguDQg1djZvEa.0m', 'siswa', '2026-06-11 07:33:04'),
(51, 'bagas.nata123', '$2y$10$.1kibiIHOI0OPo0V/h4u/.WBctGIRqv38wlBEG7ubpTgB83avjRfm', 'siswa', '2026-06-23 00:40:11'),
(52, 'agus', '$2y$10$pOiZvZr3BlnKMU1UbB0N9eGeWLZUMwp4XTcCVSqaD7KJsqVqm/oDW', 'siswa', '2026-06-23 00:53:45'),
(53, 'rosiyanti', '$2y$10$n/WtBz9C.r1PtXp2kuOorOh.rA2qZF1QmHpa7qvmnOSczZ5x1thUS', 'siswa', '2026-06-23 02:52:22'),
(54, 'nindiya syifa', '$2y$10$0oYI8CBr8p377ngjFcViN.xKql3ydEYzoONJszGMYVyVtMpjPpFWC', 'siswa', '2026-06-23 02:53:41'),
(55, 'akucintakamu', '$2y$10$9PuZ4WwlKhcUuZGnr8A3vOEnjGSBA//1v1cJn9fgFA7Y/PasVxini', 'siswa', '2026-06-23 04:16:31'),
(56, 'sistemburik', '$2y$10$i3254DGtgm4X8H/ghJ55H.hch4.2DnjNvjh2ZaWHCyrFVl7sYTffS', 'siswa', '2026-06-23 05:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `wali_kelas`
--

CREATE TABLE `wali_kelas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `id_kelas` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wali_kelas`
--

INSERT INTO `wali_kelas` (`id`, `user_id`, `nama`, `nip`, `no_hp`, `id_kelas`, `created_at`) VALUES
(12, 48, 'Wali Kelas', '24250089', '0857', 15, '2026-06-11 07:20:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_siswa` (`id_siswa`,`tanggal`),
  ADD KEY `idx_absensi_tanggal` (`tanggal`),
  ADD KEY `idx_absensi_status` (`status`);

--
-- Indexes for table `izin`
--
ALTER TABLE `izin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_izin_siswa` (`id_siswa`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kelas` (`nama_kelas`);

--
-- Indexes for table `setting_absensi`
--
ALTER TABLE `setting_absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_siswa_kelas` (`id_kelas`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_wali_kelas` (`id_kelas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `izin`
--
ALTER TABLE `izin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `setting_absensi`
--
ALTER TABLE `setting_absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `izin`
--
ALTER TABLE `izin`
  ADD CONSTRAINT `fk_izin_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD CONSTRAINT `wali_kelas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wali_kelas_ibfk_2` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
