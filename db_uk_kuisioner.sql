-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 14, 2025 at 10:36 AM
-- Server version: 9.1.0
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uk_kuisioner`
--

-- --------------------------------------------------------

--
-- Table structure for table `fakultas`
--

DROP TABLE IF EXISTS `fakultas`;
CREATE TABLE IF NOT EXISTS `fakultas` (
  `id_fakultas` int NOT NULL AUTO_INCREMENT,
  `nama_fakultas` varchar(100) NOT NULL,
  PRIMARY KEY (`id_fakultas`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fakultas`
--

INSERT INTO `fakultas` (`id_fakultas`, `nama_fakultas`) VALUES
(1, 'Fakultas Teknik dan Teknologi Kemaritiman (FTTK)');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban`
--

DROP TABLE IF EXISTS `jawaban`;
CREATE TABLE IF NOT EXISTS `jawaban` (
  `id_jawaban` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `id_pertanyaan` int NOT NULL,
  `id_pilihan_jawaban_pertanyaan` int NOT NULL,
  `id_periode` int NOT NULL,
  PRIMARY KEY (`id_jawaban`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jawaban`
--

INSERT INTO `jawaban` (`id_jawaban`, `nim`, `id_pertanyaan`, `id_pilihan_jawaban_pertanyaan`, `id_periode`) VALUES
(1, '10010020', 1, 1, 1),
(2, '2301020066', 1, 1, 1),
(3, '2201020130', 2, 8, 2),
(4, '2201020130', 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

DROP TABLE IF EXISTS `jurusan`;
CREATE TABLE IF NOT EXISTS `jurusan` (
  `id_jurusan` int NOT NULL AUTO_INCREMENT,
  `nama_jurusan` varchar(100) NOT NULL,
  `id_fakultas` int NOT NULL,
  PRIMARY KEY (`id_jurusan`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`, `id_fakultas`) VALUES
(1, 'Jurusan Teknik Elektro dan Informatika', 1),
(2, 'Jurusan Teknik Industri Maritim', 1),
(3, 'Jurusan Teknik Sipil dan Arsitektur', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `id_user` int NOT NULL,
  `id_prodi` int NOT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama_mahasiswa`, `id_user`, `id_prodi`) VALUES
('2201020130', 'Grayesi Silitonga', 5, 1),
('2301020066', 'Arafansya Akbar', 4, 1),
('2201020135', 'Annisya Awari', 6, 1),
('ae', ' awef', 10, 2);

-- --------------------------------------------------------

--
-- Table structure for table `periode_kuisioner`
--

DROP TABLE IF EXISTS `periode_kuisioner`;
CREATE TABLE IF NOT EXISTS `periode_kuisioner` (
  `id_periode` int NOT NULL AUTO_INCREMENT,
  `keterangan` varchar(255) NOT NULL,
  `status_periode` enum('aktif','nonaktif') NOT NULL,
  `id_prodi` int NOT NULL,
  PRIMARY KEY (`id_periode`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `periode_kuisioner`
--

INSERT INTO `periode_kuisioner` (`id_periode`, `keterangan`, `status_periode`, `id_prodi`) VALUES
(1, 'Semester Genap 2025/2026', 'aktif', 0),
(2, 'Evaluasi Semester Ganjil 2025/2026', 'aktif', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pertanyaan`
--

DROP TABLE IF EXISTS `pertanyaan`;
CREATE TABLE IF NOT EXISTS `pertanyaan` (
  `id_pertanyaan` int NOT NULL AUTO_INCREMENT,
  `pertanyaan` text NOT NULL,
  `id_prodi` int NOT NULL,
  PRIMARY KEY (`id_pertanyaan`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pertanyaan`
--

INSERT INTO `pertanyaan` (`id_pertanyaan`, `pertanyaan`, `id_prodi`) VALUES
(1, 'Kenapa kita harus makan', 1),
(2, 'bagaimana menurut anda kualitas kampus?', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pertanyaan_periode_kuisioner`
--

DROP TABLE IF EXISTS `pertanyaan_periode_kuisioner`;
CREATE TABLE IF NOT EXISTS `pertanyaan_periode_kuisioner` (
  `id_pertanyaan_periode_kuisioner` int NOT NULL AUTO_INCREMENT,
  `id_periode_kuisioner` int NOT NULL,
  `id_pertanyaan` int NOT NULL,
  PRIMARY KEY (`id_pertanyaan_periode_kuisioner`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pertanyaan_periode_kuisioner`
--

INSERT INTO `pertanyaan_periode_kuisioner` (`id_pertanyaan_periode_kuisioner`, `id_periode_kuisioner`, `id_pertanyaan`) VALUES
(1, 1, 1),
(2, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `pilihan_jawaban_pertanyaan`
--

DROP TABLE IF EXISTS `pilihan_jawaban_pertanyaan`;
CREATE TABLE IF NOT EXISTS `pilihan_jawaban_pertanyaan` (
  `id_pilihan_jawaban` int NOT NULL AUTO_INCREMENT,
  `deskripsi_pilihan` varchar(255) NOT NULL,
  `id_pertanyaan` int NOT NULL,
  PRIMARY KEY (`id_pilihan_jawaban`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pilihan_jawaban_pertanyaan`
--

INSERT INTO `pilihan_jawaban_pertanyaan` (`id_pilihan_jawaban`, `deskripsi_pilihan`, `id_pertanyaan`) VALUES
(1, 'Sangat Baik', 1),
(2, 'Baik', 1),
(3, 'Cukup', 1),
(4, 'Kurang', 1),
(5, 'Sangat Baik', 2),
(6, 'Baik', 2),
(7, 'Cukup', 2),
(8, 'Kurang', 2);

-- --------------------------------------------------------

--
-- Table structure for table `prodi`
--

DROP TABLE IF EXISTS `prodi`;
CREATE TABLE IF NOT EXISTS `prodi` (
  `id_prodi` int NOT NULL AUTO_INCREMENT,
  `nama_prodi` varchar(100) NOT NULL,
  `id_user_kaprodi` int NOT NULL,
  `id_jurusan` int NOT NULL,
  PRIMARY KEY (`id_prodi`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `prodi`
--

INSERT INTO `prodi` (`id_prodi`, `nama_prodi`, `id_user_kaprodi`, `id_jurusan`) VALUES
(1, 'S1 Teknik Informatika', 2, 1),
(2, 'S1 Teknik Elektro', 2, 1),
(3, 'S1 Teknik Perkapalan', 2, 2),
(4, 'S1 Teknik Industri', 2, 2),
(5, 'S1 Teknik Sipil', 2, 3),
(6, 'S1 Arsitektur', 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama_user` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kaprodi','mahasiswa','pimpinan') NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `username`, `password`, `role`) VALUES
(1, 'Admin', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin'),
(5, 'Grayesi Silitonga', '2201020130', '28e2c7712edd91ff5f95cbf7f1fe9bd9', 'mahasiswa'),
(3, 'Martaleli Bettiza', '87654321', 'd1e8b6b1a6a3c9f44547d0b37fd0bfc6', 'pimpinan'),
(4, 'Arafansya Akbar', '2301020066', 'bae25de96bcb4e1b7f2c796fc554e367', 'mahasiswa'),
(6, 'Annisya Awari', '2201020135', '8d405572b5c5a0553b2f3604c6ab627d', 'mahasiswa'),
(9, 'Feri Irawan', '12345678', 'd5a2eaafa8629851d6a4abad0c37e843', 'kaprodi');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
