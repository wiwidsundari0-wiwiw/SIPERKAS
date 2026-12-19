-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 01:22 AM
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
-- Database: `siperkas`
--

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_penggunaan_ruangan`
--

CREATE TABLE `jadwal_penggunaan_ruangan` (
  `id_jadwal_penggunaan` int NOT NULL,
  `id_ruangan` int NOT NULL,
  `nama_pengguna` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `keperluan` text COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_jadwal` enum('rutin','tambahan') COLLATE utf8mb4_general_ci NOT NULL,
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status` enum('aktif') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_penggunaan_ruangan`
--

INSERT INTO `jadwal_penggunaan_ruangan` (`id_jadwal_penggunaan`, `id_ruangan`, `nama_pengguna`, `keperluan`, `jenis_jadwal`, `hari`, `tanggal`, `jam_mulai`, `jam_selesai`, `status`) VALUES
(33, 10, '2INFA', 'Mata Kuliah Pemrograman Web', 'rutin', 'senin', NULL, '08:00:00', '09:40:00', 'aktif'),
(34, 11, '2INFB', 'Mata Kuliah Basis Data', 'rutin', 'selasa', NULL, '10:00:00', '11:40:00', 'aktif'),
(35, 12, '2INFC', 'Mata kuliah Logika Informatika', 'rutin', 'selasa', NULL, '08:00:00', '09:40:00', 'aktif'),
(36, 13, '2INFD', 'Mata Kuliah Bahasa Arab', 'rutin', 'rabu', NULL, '13:00:00', '14:40:00', 'aktif'),
(37, 14, '2INFE', 'Mata Kuliah Bahasa Indonesia', 'rutin', 'rabu', NULL, '08:00:00', '09:40:00', 'aktif'),
(38, 15, '4INFA', 'Mata Kuliah UI/UX', 'rutin', 'rabu', NULL, '13:00:00', '14:40:00', 'aktif'),
(39, 16, '4INFC', 'Mata Kuliah Matematika Diskrit', 'rutin', 'kamis', NULL, '08:00:00', '09:40:00', 'aktif'),
(40, 17, '4ARSA', 'Mata Kuliah Sistem Bangunan Lanjut', 'rutin', 'kamis', NULL, '08:00:00', '09:40:00', 'aktif'),
(41, 18, '2ARSA', 'Mata Kuliah Struktur & Utilitas', 'rutin', 'kamis', NULL, '15:00:00', '16:40:00', 'aktif'),
(42, 19, '2PSIB', 'Mata Kuliah Ushul Fiqh', 'rutin', 'jumat', NULL, '08:00:00', '09:40:00', 'aktif'),
(43, 22, '4ARSB', 'Kegiatan Praktikum Arsitektur', 'rutin', 'selasa', NULL, '13:00:00', '14:40:00', 'aktif'),
(44, 23, '4ARSD', 'Kegiatan Praktikum Arsitektur', 'rutin', 'selasa', NULL, '10:00:00', '11:40:00', 'aktif'),
(45, 20, '4INFA', 'Kegiatan Praktikum Pemrograman', 'rutin', 'rabu', NULL, '15:00:00', '16:40:00', 'aktif'),
(46, 21, '4INFD', 'Kegiatan Praktikum Jaringan Komputer', 'rutin', 'kamis', NULL, '10:00:00', '11:40:00', 'aktif'),
(47, 24, 'Panitia Akademik dan Acara', 'Seminar Pendidikan', 'tambahan', NULL, NULL, '09:00:00', '12:00:00', 'aktif'),
(48, 25, 'Panitia Kegiatan', 'Workshop Teknologi', 'tambahan', NULL, NULL, '13:00:00', '16:00:00', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_ruangan`
--

CREATE TABLE `kategori_ruangan` (
  `id_kategori_ruangan` int NOT NULL,
  `nama_kategori_ruangan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_ruangan`
--

INSERT INTO `kategori_ruangan` (`id_kategori_ruangan`, `nama_kategori_ruangan`, `keterangan`) VALUES
(6, 'Ruang Kelas', NULL),
(7, 'Laboratorium', NULL),
(8, 'Seminar', NULL),
(9, 'Workshop', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` int NOT NULL,
  `id_user` int NOT NULL,
  `id_ruangan` int NOT NULL,
  `tanggal_laporan_masuk` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `isi_laporan` text COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('baru','diproses','selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'baru',
  `tanggapan` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `id_user`, `id_ruangan`, `tanggal_laporan_masuk`, `isi_laporan`, `status`, `tanggapan`) VALUES
(1, 4, 10, '2026-12-19 05:45:58', 'ruang kelas terpakai oleh kelas lain', 'baru', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id_ruangan` int NOT NULL,
  `id_kategori_ruangan` int NOT NULL,
  `nama_ruangan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `gedung` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `lantai` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kapasitas` int NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `id_kategori_ruangan`, `nama_ruangan`, `gedung`, `lantai`, `kapasitas`, `keterangan`) VALUES
(10, 6, 'R.3D1', 'Gedung D', '3', 40, 'Ruang Perkuliahan'),
(11, 6, 'R.3D2', 'Gedung D', '3', 40, 'Ruang Perkuliahan'),
(12, 6, 'R.3D3', 'Gedung D', '3', 40, 'Ruang Perkuliahan'),
(13, 6, 'R.3D4', 'Gedung D', '3', 40, 'Ruang Perkuliahan'),
(14, 6, 'R.3D5', 'Gedung D', '3', 40, 'Ruang Perkuliahan'),
(15, 6, 'R.4D1', 'Gedung D', '4', 40, 'Ruang Perkuliahan'),
(16, 6, 'R.4D2', 'Gedung D', '4', 40, 'Ruang Perkuliahan'),
(17, 6, 'R.4D3', 'Gedung D', '4', 40, 'Ruang Perkuliahan'),
(18, 6, 'R.4D4', 'Gedung D', '4', 40, 'Ruang Perkuliahan'),
(19, 6, 'R.4D5', 'Gedung D', '4', 40, 'Ruang Perkuliahan'),
(20, 7, 'Laboratorium komputer 1', 'Gedung D ', '2', 30, 'Ruangan Praktikum Komputer'),
(21, 7, 'Laboratorium Komputer 2', 'Gedung 2', '2', 30, 'Ruangan Praktikum Komputer'),
(22, 7, 'Laboratorium Arsitektur 1', 'Gedung D', '2', 30, 'Ruangan Praktikum Arsitektur'),
(23, 7, 'Laboratorium Arsitektur 2', 'Gedung D', '2', 30, 'Ruangan Praktikum Arsitektur'),
(24, 8, 'Ruang Seminar', 'Gedung D', '1', 100, 'Ruangan untuk Kegiatan Seminar '),
(25, 9, 'Ruang Workshop ', 'Gedung D', '1', 40, 'Ruangan untuk Kegiatan Pelatihan dan Praktik');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','mahasiswa') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
(3, 'Admin SIPERKAS', 'admin', '$2y$10$NqgZ3l55JzchCeuVTxrUa.ElPuhCUg8WyD.a9/jxM0Il/N340Bh0y', 'admin'),
(4, 'Mahasiswa  SIPERKAS', 'mahasiswa', '$2y$10$RSQMCJ1lSeAe8aDLZdpvaeJlkceajs2gRpXJP3E.PgnkI/7dTpXk2', 'mahasiswa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jadwal_penggunaan_ruangan`
--
ALTER TABLE `jadwal_penggunaan_ruangan`
  ADD PRIMARY KEY (`id_jadwal_penggunaan`),
  ADD KEY `id_ruangan` (`id_ruangan`);

--
-- Indexes for table `kategori_ruangan`
--
ALTER TABLE `kategori_ruangan`
  ADD PRIMARY KEY (`id_kategori_ruangan`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_ruangan` (`id_ruangan`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id_ruangan`),
  ADD KEY `id_kategori_ruangan` (`id_kategori_ruangan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jadwal_penggunaan_ruangan`
--
ALTER TABLE `jadwal_penggunaan_ruangan`
  MODIFY `id_jadwal_penggunaan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `kategori_ruangan`
--
ALTER TABLE `kategori_ruangan`
  MODIFY `id_kategori_ruangan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id_ruangan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal_penggunaan_ruangan`
--
ALTER TABLE `jadwal_penggunaan_ruangan`
  ADD CONSTRAINT `jadwal_penggunaan_ruangan_ibfk_1` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `laporan_ibfk_2` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD CONSTRAINT `ruangan_ibfk_1` FOREIGN KEY (`id_kategori_ruangan`) REFERENCES `kategori_ruangan` (`id_kategori_ruangan`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
