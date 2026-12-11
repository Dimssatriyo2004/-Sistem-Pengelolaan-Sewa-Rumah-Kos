-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 07:28 AM
-- Server version: 8.4.3
-- PHP Version: 8.2.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mitra_kos`
--

-- --------------------------------------------------------

--
-- Table structure for table `balasan_keluhan`
--

CREATE TABLE `balasan_keluhan` (
  `id` int NOT NULL,
  `id_keluhan` int NOT NULL,
  `id_pemilik` int NOT NULL,
  `isi_balasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_balas` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `balasan_keluhan`
--

INSERT INTO `balasan_keluhan` (`id`, `id_keluhan`, `id_pemilik`, `isi_balasan`, `tanggal_balas`) VALUES
(1, 3, 1, 'Lampu sudah diganti teknisi hari ini. Terima kasih atas laporannya.', '2026-12-03 21:00:09'),
(2, 1, 1, 'Saya cari tukang dahulu', '2026-12-04 11:42:11');

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id` int NOT NULL,
  `nomor_kamar` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `ukuran` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fasilitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Kosong','Terisi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kosong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id`, `nomor_kamar`, `harga`, `ukuran`, `fasilitas`, `keterangan`, `status`) VALUES
(1, '101', 600000, NULL, 'Kasur, Lemari, Kipas angin', NULL, 'Terisi'),
(2, '102', 750000, NULL, 'Kasur, Lemari, Kipas angin, Kamar mandi dalam', NULL, 'Terisi'),
(3, '103', 900000, NULL, 'Kasur, Lemari, AC, Kamar mandi dalam', NULL, 'Terisi'),
(4, '104', 600000, NULL, 'Kasur, Lemari, Kipas angin', NULL, 'Kosong'),
(5, '201', 1000000, NULL, 'Kasur, Lemari, AC, Kamar mandi dalam, WiFi', NULL, 'Terisi'),
(6, '202', 900000, NULL, 'Kasur, Lemari, AC, Kamar mandi dalam', NULL, 'Terisi'),
(7, '203', 900000, NULL, 'Kasur, Lemari, AC, Kamar mandi dalam', NULL, 'Terisi'),
(8, '204', 600000, NULL, 'Kasur, Lemari, Kipas angin', NULL, 'Kosong'),
(9, '109', 760000, '2 X 5', 'Lemari, Kipas angin, WiFi', 'Kamar Baru', 'Kosong');

-- --------------------------------------------------------

--
-- Table structure for table `keluhan`
--

CREATE TABLE `keluhan` (
  `id` int NOT NULL,
  `id_penyewa` int NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_keluhan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Terkirim','Dibaca','Dibalas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Terkirim'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keluhan`
--

INSERT INTO `keluhan` (`id`, `id_penyewa`, `judul`, `kategori`, `deskripsi`, `tanggal_keluhan`, `status`) VALUES
(1, 1, 'Keran kamar mandi bocor', 'Fasilitas kamar', 'Sejak dua hari lalu keran di kamar mandi menetes terus dan tidak bisa ditutup rapat. Mohon segera diperbaiki.', '2026-12-03 21:00:09', 'Dibalas'),
(2, 3, 'AC tidak dingin', 'Fasilitas kamar', 'AC menyala tetapi udaranya tidak dingin sejak kemarin.', '2026-12-03 21:00:09', 'Terkirim'),
(3, 4, 'Lampu lorong mati', 'Listrik / air', 'Lampu lorong lantai 2 mati sehingga gelap di malam hari.', '2026-12-03 21:00:09', 'Dibalas'),
(4, 7, 'Kamar sebelah berisik', 'Lainnya', 'Hingga tengah malam', '2026-12-04 11:43:59', 'Terkirim');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int NOT NULL,
  `id_tagihan` int NOT NULL,
  `id_pemilik` int DEFAULT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` int NOT NULL,
  `metode` enum('Tunai','Transfer') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sisa_setelah_bayar` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `id_tagihan`, `id_pemilik`, `tanggal_bayar`, `jumlah_bayar`, `metode`, `catatan`, `sisa_setelah_bayar`, `created_at`) VALUES
(1, 1, 1, '2026-02-02', 600000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(2, 2, 1, '2026-03-02', 600000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(3, 3, 1, '2026-04-02', 600000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(4, 4, 1, '2026-05-02', 600000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(5, 5, 1, '2026-06-02', 600000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(6, 6, 1, '2026-07-02', 600000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(7, 7, 1, '2026-08-02', 600000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(8, 8, 1, '2026-09-02', 600000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(9, 9, 1, '2026-10-02', 600000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(10, 10, 1, '2026-11-02', 600000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(11, 11, 1, '2026-12-02', 300000, 'Tunai', NULL, 300000, '2026-12-03 14:00:09'),
(12, 12, 1, '2026-04-10', 750000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(13, 13, 1, '2026-05-10', 750000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(14, 14, 1, '2026-06-10', 750000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(15, 15, 1, '2026-07-10', 750000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(16, 16, 1, '2026-08-10', 750000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(17, 17, 1, '2026-09-10', 750000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(18, 18, 1, '2026-10-10', 750000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(19, 20, 1, '2026-06-08', 900000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(20, 21, 1, '2026-07-08', 900000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(21, 22, 1, '2026-08-08', 900000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(22, 23, 1, '2026-09-08', 900000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(23, 24, 1, '2026-10-08', 900000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(24, 25, 1, '2026-11-08', 900000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(25, 26, 1, '2026-08-25', 1000000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(26, 27, 1, '2026-09-25', 1000000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(27, 28, 1, '2026-10-25', 1000000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(28, 29, 1, '2026-11-25', 1000000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(29, 30, 1, '2026-10-30', 900000, 'Tunai', NULL, 0, '2026-12-03 14:00:09'),
(30, 31, 1, '2026-11-30', 900000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(31, 32, 1, '2026-11-17', 900000, 'Transfer', NULL, 0, '2026-12-03 14:00:09'),
(32, 1234, 1, '2026-12-04', 500000, 'Tunai', 'setengah bayar', 260000, '2026-12-04 04:41:19');

-- --------------------------------------------------------

--
-- Table structure for table `pemilik`
--

CREATE TABLE `pemilik` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemilik`
--

INSERT INTO `pemilik` (`id`, `user_id`, `nama`) VALUES
(1, 1, 'Dimas');

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `id_kamar` int DEFAULT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_asal` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `status` enum('Aktif','Dihapus') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id`, `user_id`, `id_kamar`, `nama_lengkap`, `no_hp`, `email`, `alamat_asal`, `tanggal_masuk`, `tanggal_keluar`, `status`) VALUES
(1, 2, 1, 'Budi Santoso', '0812-3456-7890', NULL, 'Bandung', '2026-02-02', NULL, 'Aktif'),
(2, 3, 2, 'Siti Aulia', '0857-2211-3344', NULL, 'Semarang', '2026-04-10', NULL, 'Aktif'),
(3, 4, 3, 'Rizky Pratama', '0813-9087-6612', NULL, 'Medan', '2026-06-08', NULL, 'Aktif'),
(4, 5, 5, 'Dewi Lestari', '0821-5566-7788', NULL, 'Yogyakarta', '2026-08-25', NULL, 'Aktif'),
(5, 6, 6, 'Andi Wijaya', '0878-4455-1290', NULL, 'Surabaya', '2026-10-30', NULL, 'Aktif'),
(6, 7, 7, 'Maya Sari', '0896-1122-3300', NULL, 'Palembang', '2026-11-17', NULL, 'Aktif'),
(7, 8, 9, 'Diana Triyanti', '0888-8998-9988', NULL, 'Jakarta Timur', '2026-12-04', '2026-12-04', 'Dihapus');

-- --------------------------------------------------------

--
-- Table structure for table `tagihan`
--

CREATE TABLE `tagihan` (
  `id` int NOT NULL,
  `id_penyewa` int NOT NULL,
  `id_kamar` int NOT NULL,
  `tanggal_tagihan` date NOT NULL,
  `periode_mulai` date NOT NULL,
  `periode_selesai` date NOT NULL,
  `total_tagihan` int NOT NULL,
  `total_bayar` int NOT NULL DEFAULT '0',
  `sisa_tagihan` int NOT NULL,
  `status` enum('Belum Lunas','Lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tagihan`
--

INSERT INTO `tagihan` (`id`, `id_penyewa`, `id_kamar`, `tanggal_tagihan`, `periode_mulai`, `periode_selesai`, `total_tagihan`, `total_bayar`, `sisa_tagihan`, `status`) VALUES
(1, 1, 1, '2026-02-02', '2026-02-02', '2026-03-01', 600000, 600000, 0, 'Lunas'),
(2, 1, 1, '2026-03-02', '2026-03-02', '2026-04-01', 600000, 600000, 0, 'Lunas'),
(3, 1, 1, '2026-04-02', '2026-04-02', '2026-05-01', 600000, 600000, 0, 'Lunas'),
(4, 1, 1, '2026-05-02', '2026-05-02', '2026-06-01', 600000, 600000, 0, 'Lunas'),
(5, 1, 1, '2026-06-02', '2026-06-02', '2026-07-01', 600000, 600000, 0, 'Lunas'),
(6, 1, 1, '2026-07-02', '2026-07-02', '2026-08-01', 600000, 600000, 0, 'Lunas'),
(7, 1, 1, '2026-08-02', '2026-08-02', '2026-09-01', 600000, 600000, 0, 'Lunas'),
(8, 1, 1, '2026-09-02', '2026-09-02', '2026-10-01', 600000, 600000, 0, 'Lunas'),
(9, 1, 1, '2026-10-02', '2026-10-02', '2026-11-01', 600000, 600000, 0, 'Lunas'),
(10, 1, 1, '2026-11-02', '2026-11-02', '2026-12-01', 600000, 600000, 0, 'Lunas'),
(11, 1, 1, '2026-12-02', '2026-12-02', '2027-01-01', 600000, 300000, 300000, 'Belum Lunas'),
(12, 2, 2, '2026-04-10', '2026-04-10', '2026-05-09', 750000, 750000, 0, 'Lunas'),
(13, 2, 2, '2026-05-10', '2026-05-10', '2026-06-09', 750000, 750000, 0, 'Lunas'),
(14, 2, 2, '2026-06-10', '2026-06-10', '2026-07-09', 750000, 750000, 0, 'Lunas'),
(15, 2, 2, '2026-07-10', '2026-07-10', '2026-08-09', 750000, 750000, 0, 'Lunas'),
(16, 2, 2, '2026-08-10', '2026-08-10', '2026-09-09', 750000, 750000, 0, 'Lunas'),
(17, 2, 2, '2026-09-10', '2026-09-10', '2026-10-09', 750000, 750000, 0, 'Lunas'),
(18, 2, 2, '2026-10-10', '2026-10-10', '2026-11-09', 750000, 750000, 0, 'Lunas'),
(19, 2, 2, '2026-11-10', '2026-11-10', '2026-12-09', 750000, 0, 750000, 'Belum Lunas'),
(20, 3, 3, '2026-06-08', '2026-06-08', '2026-07-07', 900000, 900000, 0, 'Lunas'),
(21, 3, 3, '2026-07-08', '2026-07-08', '2026-08-07', 900000, 900000, 0, 'Lunas'),
(22, 3, 3, '2026-08-08', '2026-08-08', '2026-09-07', 900000, 900000, 0, 'Lunas'),
(23, 3, 3, '2026-09-08', '2026-09-08', '2026-10-07', 900000, 900000, 0, 'Lunas'),
(24, 3, 3, '2026-10-08', '2026-10-08', '2026-11-07', 900000, 900000, 0, 'Lunas'),
(25, 3, 3, '2026-11-08', '2026-11-08', '2026-12-07', 900000, 900000, 0, 'Lunas'),
(26, 4, 5, '2026-08-25', '2026-08-25', '2026-09-24', 1000000, 1000000, 0, 'Lunas'),
(27, 4, 5, '2026-09-25', '2026-09-25', '2026-10-24', 1000000, 1000000, 0, 'Lunas'),
(28, 4, 5, '2026-10-25', '2026-10-25', '2026-11-24', 1000000, 1000000, 0, 'Lunas'),
(29, 4, 5, '2026-11-25', '2026-11-25', '2026-12-24', 1000000, 1000000, 0, 'Lunas'),
(30, 5, 6, '2026-10-30', '2026-10-30', '2026-11-29', 900000, 900000, 0, 'Lunas'),
(31, 5, 6, '2026-11-30', '2026-11-30', '2026-12-29', 900000, 900000, 0, 'Lunas'),
(32, 6, 7, '2026-11-17', '2026-11-17', '2026-12-16', 900000, 900000, 0, 'Lunas'),
(1234, 7, 9, '2026-12-04', '2026-12-04', '2027-01-03', 760000, 500000, 260000, 'Belum Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('pemilik','penyewa') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `is_active`, `created_at`) VALUES
(1, 'Ddimas', 'admin123', 'pemilik', 1, '2026-12-03 14:00:09'),
(2, 'budi.santoso', 'penyewa123', 'penyewa', 1, '2026-12-03 14:00:09'),
(3, 'siti.aulia', 'penyewa123', 'penyewa', 1, '2026-12-03 14:00:09'),
(4, 'rizky.pratama', 'penyewa123', 'penyewa', 1, '2026-12-03 14:00:09'),
(5, 'dewi.lestari', 'penyewa123', 'penyewa', 1, '2026-12-03 14:00:09'),
(6, 'andi.wijaya', 'penyewa123', 'penyewa', 1, '2026-12-03 14:00:09'),
(7, 'maya.sari', 'penyewa123', 'penyewa', 1, '2026-12-03 14:00:09'),
(8, 'diana', 'penyewa123', 'penyewa', 0, '2026-12-04 04:40:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `balasan_keluhan`
--
ALTER TABLE `balasan_keluhan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_keluhan` (`id_keluhan`),
  ADD KEY `id_pemilik` (`id_pemilik`);

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_kamar` (`nomor_kamar`);

--
-- Indexes for table `keluhan`
--
ALTER TABLE `keluhan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_penyewa` (`id_penyewa`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tagihan` (`id_tagihan`),
  ADD KEY `id_pemilik` (`id_pemilik`);

--
-- Indexes for table `pemilik`
--
ALTER TABLE `pemilik`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `id_kamar` (`id_kamar`);

--
-- Indexes for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tagihan` (`id_penyewa`,`periode_mulai`),
  ADD KEY `id_kamar` (`id_kamar`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `balasan_keluhan`
--
ALTER TABLE `balasan_keluhan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `keluhan`
--
ALTER TABLE `keluhan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `pemilik`
--
ALTER TABLE `pemilik`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1532;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `balasan_keluhan`
--
ALTER TABLE `balasan_keluhan`
  ADD CONSTRAINT `balasan_keluhan_ibfk_1` FOREIGN KEY (`id_keluhan`) REFERENCES `keluhan` (`id`),
  ADD CONSTRAINT `balasan_keluhan_ibfk_2` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik` (`id`);

--
-- Constraints for table `keluhan`
--
ALTER TABLE `keluhan`
  ADD CONSTRAINT `keluhan_ibfk_1` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id`),
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik` (`id`);

--
-- Constraints for table `pemilik`
--
ALTER TABLE `pemilik`
  ADD CONSTRAINT `pemilik_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD CONSTRAINT `penyewa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `penyewa_ibfk_2` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id`);

--
-- Constraints for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id`),
  ADD CONSTRAINT `tagihan_ibfk_2` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
