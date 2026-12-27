-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 27, 2026 at 04:05 AM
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
-- Database: `db_pwd_2622500008`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontak_2622500008`
--

CREATE TABLE `tbl_kontak_2622500008` (
  `id` int NOT NULL,
  `nama` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `semester` tinyint DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis_pesan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `minat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `prodi` varchar(2) DEFAULT NULL,
  `pesan` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_kontak_2622500008`
--

INSERT INTO `tbl_kontak_2622500008` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
(1, 'Inka lira pebiani', 'inkalirapebiani@gmail.com', 7, '2026-12-01', 'saran', 'CSS', 'SI', 'hayy'),
(2, 'amel ariyanti', 'amelariyanti13@gmail.com', 1, '2026-12-02', 'pertanyaan', 'HTML', 'SI', 'gjhgj'),
(3, 'amel', 'amelariyanti13@gmail.com', 1, '2026-12-02', 'pertanyaan', 'HTML,CSS', 'SI', 'pilihan'),
(4, 'Amel', 'amelariyanti13@gmail.com', 1, '2026-12-02', 'pertanyaan', 'HTML', 'SI', 'semoga benar'),
(5, 'amel', 'amelariyanti13', 1, '2026-12-02', 'saran', 'CSS', 'SI', 'hggg'),
(6, 'amel ariyanti', 'amelariyanti13@gmail.com', 1, '2026-12-02', 'saran', 'CSS', 'SI', 'hgjhkjjk'),
(7, 'amel', 'amelariyanti13@gmail.com', 1, '2026-12-02', 'saran', 'CSS', 'SI', 'percobaan'),
(8, 'Amel PRG', 'Amelprg@test.com', 1, '2026-12-02', 'pertanyaan', 'HTML', 'SI', 'Tes PRG'),
(9, 'Amel PRG', 'Amelprg@test.com', 1, '2026-12-02', 'saran', 'CSS', 'SI', 'Tes prg'),
(10, 'Inka PRG 2', 'InkaPRG@test.com', 1, '2026-12-02', 'saran', 'CSS', 'SI', 'pesan PRG'),
(11, 'Amel PRG 2', 'Amelprg2@test.com', 1, '2026-12-02', 'saran', 'CSS', 'SI', 'pesan PRG'),
(12, 'Amel PRG3', 'Amelprg3@test.com', 1, '2026-12-02', 'saran', 'CSS', 'SI', 'PESAN PRG'),
(13, 'lililili', 'amelariyanti13@gmail.com', 3, '2026-12-15', 'saran', 'CSS', 'SI', 'guuuu'),
(14, 'amellia', 'amelariyanti3@gmail.com', 1, '2026-12-15', 'saran', 'CSS', 'SI', 'tyyyyyy'),
(15, 'amellia', 'amelariyanti33@gmail.com', 1, '2026-12-18', 'saran', 'CSS', 'SI', 'ini saya'),
(16, 'amel', 'amelariyanti13@gmail.com', 4, '2026-12-26', 'pertanyaan', 'HTML', 'SI', 'bismillajh');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_kontak_2622500008`
--
ALTER TABLE `tbl_kontak_2622500008`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kontak_2622500008`
--
ALTER TABLE `tbl_kontak_2622500008`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
