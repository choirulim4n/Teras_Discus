-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Jun 2026 pada 03.24
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `teras_discus`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `ikan_discus`
--

CREATE TABLE `ikan_discus` (
  `id` int(11) NOT NULL,
  `nama_varian` varchar(100) NOT NULL,
  `jenis` varchar(50) DEFAULT 'Discus',
  `ukuran` varchar(20) DEFAULT 'Standar',
  `stok` int(11) DEFAULT 0,
  `posisi_gambar` varchar(50) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ikan_discus`
--

INSERT INTO `ikan_discus` (`id`, `nama_varian`, `jenis`, `ukuran`, `stok`, `posisi_gambar`, `foto`) VALUES
(1, 'Solid Yellow', 'Discus', '3 Inch', 5, 'Baris 1 - Kolom 1', 'discus_1782463697_834.jpg'),
(2, 'Solid Red', 'Discus', '3 Inch', 5, 'Baris 1 - Kolom 2', 'discus_1782466512_437.jpeg'),
(3, 'Leopard Snake Skin', 'Discus', '3.5 Inch', 8, 'Baris 1 - Kolom 3', 'discus_1782466635_760.jpeg'),
(4, 'Red Snake Skin', 'Discus', '3.5 Inch', 12, 'Baris 1 - Kolom 4', 'discus_1782466657_801.jpeg'),
(5, 'Solid Blue', 'Discus', '4 Inch', 15, 'Baris 1 - Kolom 5', NULL),
(6, 'Red Dragon', 'Discus', '3 Inch', 7, 'Baris 2 - Kolom 1', NULL),
(7, 'Discus (Symphysodon sp) - Induk Besar', 'Discus', '5 Inch', 2, 'Baris 2/3 - Tengah', NULL),
(8, 'Golden Discus', 'Discus', '3 Inch', 9, 'Baris 2 - Kolom 5', NULL),
(9, 'Royal Spotted Green', 'Discus', '4 Inch', 4, 'Baris 3 - Kolom 1', NULL),
(10, 'Royal Spotted Tropical Green', 'Discus', '4 Inch', 6, 'Baris 3 - Kolom 2', NULL),
(11, 'Leopard Snake Skin (Varian B)', 'Discus', '3.5 Inch', 8, 'Baris 3 - Kolom 5', NULL),
(12, 'Red Turquoise', 'Discus', '3 Inch', 20, 'Baris 4 - Kolom 1', NULL),
(13, 'White Wax Pigeon', 'Discus', '3.5 Inch', 5, 'Baris 4 - Kolom 2', NULL),
(14, 'Red Golden', 'Discus', '3 Inch', 11, 'Baris 4 - Kolom 3', NULL),
(15, 'Leopard Skin', 'Discus', '3.5 Inch', 14, 'Baris 4 - Kolom 4', NULL),
(16, 'Calico Discus', 'Discus', '3 Inch', 3, 'Baris 4 - Kolom 5', NULL),
(17, 'Solid Yellow (Varian B)', 'Discus', '3 Inch', 5, 'Baris 5 - Kolom 1', NULL),
(18, 'Heart Type Discus', 'Discus', '4 Inch', 2, 'Baris 5 - Kolom 2', NULL),
(19, 'Solid Red Discus', 'Discus', '3.5 Inch', 10, 'Baris 5 - Kolom 3', NULL),
(20, 'Red Discus', 'Discus', '3 Inch', 18, 'Baris 5 - Kolom 4', NULL),
(21, 'Scribble Red Turquoise', 'Discus', '4 Inch', 7, 'Baris 5 - Kolom 5', NULL),
(22, 'Red Eyes Blue Diamond', 'Discus', '3.5 Inch', 13, 'Baris 6 - Kolom 1', NULL),
(23, 'Golden Discus (Varian B)', 'Discus', '3 Inch', 8, 'Baris 6 - Kolom 2', NULL),
(24, 'Red Strawberry Leopard Skin', 'Discus', '3.5 Inch', 6, 'Baris 6 - Kolom 3', NULL),
(25, 'Red Snake Skin (Varian B)', 'Discus', '3.5 Inch', 9, 'Baris 6 - Kolom 4', NULL),
(26, 'Leopard Snake Skin (Varian C)', 'Discus', '3.5 Inch', 11, 'Baris 6 - Kolom 5', NULL),
(27, 'Heckel Cross Discus', 'Discus', '4 Inch', 4, 'Baris 7 - Kolom 1', 'discus_1782464808_744.jpeg'),
(28, 'Leopard Snake Skin (Varian D)', 'Discus', '3.5 Inch', 5, 'Baris 7 - Kolom 2', 'discus_1782464799_757.jpeg'),
(29, 'White Butterfly', 'Discus', '3 Inch', 12, 'Baris 7 - Kolom 3', 'discus_1782464785_731.jpeg'),
(30, 'No Stripe Spotted', 'Discus', '3.5 Inch', 7, 'Baris 7 - Kolom 4', 'discus_1782464776_146.jpeg'),
(31, 'Big Spotted Jaguar', 'Discus', '4.5 Inch', 3, 'Baris 7 - Kolom 5', 'discus_1782464453_266.jpeg'),
(32, 'Pigeon', 'Discus', '3 Inch', 25, 'Baris 8 - Kolom 1', 'discus_1782464445_466.jpeg'),
(33, 'Malboro Red', 'Discus', '3.5 Inch', 16, 'Baris 8 - Kolom 2', 'discus_1782464437_605.jpeg'),
(34, 'Ocean Green Diamond', 'Discus', '3.5 Inch', 14, 'Baris 8 - Kolom 3', 'discus_1782464430_125.jpeg'),
(35, 'Virgin Red', 'Discus', '3 Inch', 10, 'Baris 8 - Kolom 4', 'discus_1782463276_992.jpeg'),
(36, 'Schmidt Focke F4 Red Turquoise', 'Discus', '4 Inch', 5, 'Baris 8 - Kolom 5', 'discus_1782464422_504.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `ikan_discus`
--
ALTER TABLE `ikan_discus`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `ikan_discus`
--
ALTER TABLE `ikan_discus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
