-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 14, 2026 at 07:36 PM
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
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `stok` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `judul`, `penulis`, `kategori`, `foto`, `stok`) VALUES
(6, 'Strawberry Ice Cream And You', 'Anisa Maryani ', 'Umum', '13042026041740strawbeery.jpg', 50),
(11, 'Mihrab Qalbu', 'Nur Insani', 'Romance', 'mihrab qalbu.jpg', 23);

-- --------------------------------------------------------

--
-- Table structure for table `borrowed`
--

CREATE TABLE `borrowed` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `books_judul` varchar(100) NOT NULL,
  `tgl_pinjam` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_kembali` datetime DEFAULT NULL,
  `status` varchar(20) DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowed`
--

INSERT INTO `borrowed` (`id`, `username`, `books_judul`, `tgl_pinjam`, `tanggal_kembali`, `status`) VALUES
(1, 'user01', 'tentang kamu', '2026-04-13 01:43:57', '2026-04-14 18:12:26', 'selesai'),
(2, 'user01', 'tentang kamu', '2026-04-13 01:43:57', '2026-04-14 18:12:25', 'selesai'),
(3, 'user01', 'tentang kamu', '2026-04-13 01:43:57', '2026-04-14 18:12:24', 'selesai'),
(4, 'user01', 'tentang kamu', '2026-04-13 01:43:57', '2026-04-14 18:12:23', 'selesai'),
(5, 'user01', 'tentang kamu', '2026-04-13 01:43:57', '2026-04-14 18:12:22', 'selesai'),
(6, 'user01', 'tentang kamu', '2026-04-13 01:43:57', '2026-04-14 18:12:21', 'selesai'),
(7, 'user01', 'a song for alexa', '2026-04-13 01:43:57', '2026-04-14 18:12:20', 'selesai'),
(8, 'user01', 'Mihrab Qalbu', '2026-04-13 02:55:44', '2026-04-14 18:04:29', 'selesai');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` varchar(10) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `status`) VALUES
(1, 'user01', '12345', 'user', 'aktif'),
(2, 'admin', 'admin321', 'admin', 'aktif'),
(3, 'Violetta', 'violet456', 'user', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrowed`
--
ALTER TABLE `borrowed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `borrowed`
--
ALTER TABLE `borrowed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
