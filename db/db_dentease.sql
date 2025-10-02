-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 19, 2025 at 04:53 AM
-- Server version: 8.4.3
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_dentease`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `username` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@gmail.com', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int NOT NULL,
  `nama_panggilan` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `umur` int NOT NULL,
  `spesialis` varchar(255) NOT NULL,
  `id_layanan` int NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_panggilan`, `nama_lengkap`, `umur`, `spesialis`, `id_layanan`, `alamat`) VALUES
(2, 'Dr. Mutia', 'Dr. Mutia Edelweis', 20, 'Spesialis Gigi Anak', 2, 'Jl. Labuapi Kesasar No 22'),
(3, 'Dr. Jaye', 'Dr. I Nyoman Swardi Jaya Putra', 20, 'Spesialis Bedah Gigi', 1, 'Jl. Kera Sakti No 21, Mataram '),
(4, 'Dr. Fiana', 'Dr. Lutfiana', 20, 'Spesialis Gigi anak', 2, 'Jl. JempongBaru No 2'),
(52, 'Dr. Nita', 'Dr. Ni Luh Nita Mahardika', 28, 'Spesialis Ortodonti', 4, 'Jl. Cakranegara No 9'),
(53, 'Dr. Agus', 'Dr. I Ketut Agus Pratama', 35, 'Spesialis Periodonsia', 1, 'Jl. Selong Belanak No 3'),
(54, 'Dr. Lani', 'Dr. Lani Setiawan', 31, 'Spesialis Konservasi Gigi', 5, 'Jl. Panji Tilar No 12'),
(55, 'Dr. Rama', 'Dr. I Made Rama Wijaya', 29, 'Spesialis Bedah Mulut', 6, 'Jl. Rambutan No 14'),
(56, 'Dr. Vina', 'Dr. Vina Andriani', 33, 'Spesialis Gigi Anak', 2, 'Jl. Merdeka No 20'),
(57, 'Dr. Yoga', 'Dr. I Wayan Yoga P.', 36, 'Spesialis Prostodonsia', 3, 'Jl. Brawijaya No 1'),
(58, 'Dr. Arti', 'Dr. Arti Kusuma', 30, 'Spesialis Endodonsia', 5, 'Jl. Drupadi No 7'),
(59, 'Dr. Edo', 'Dr. Edo Wirawan', 27, 'Spesialis Periodonsia', 1, 'Jl. Kenanga No 18'),
(60, 'Dr. Dina', 'Dr. Dina Prameswari', 32, 'Spesialis Ortodonti', 4, 'Jl. Palapa No 2'),
(61, 'Dr. Rizal', 'Dr. Rizal Mahendra', 34, 'Spesialis Bedah Mulut', 6, 'Jl. Sultan No 11');

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id_konsultasi` int NOT NULL,
  `id_dokter` int NOT NULL,
  `id_pasien` int NOT NULL,
  `keluhan` text NOT NULL,
  `tanggal_konsultasi` date NOT NULL,
  `status` enum('Belum','Sudah Selesai','Sedang Konsultasi') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `konsultasi`
--

INSERT INTO `konsultasi` (`id_konsultasi`, `id_dokter`, `id_pasien`, `keluhan`, `tanggal_konsultasi`, `status`) VALUES
(1, 2, 31, 'cabut gigi susu', '2025-05-27', 'Belum'),
(2, 4, 28, 'gusi berdarah', '2025-05-15', 'Sudah Selesai'),
(90, 2, 28, 'Anak susah makan karena sakit gigi', '2024-06-15', 'Belum'),
(91, 3, 28, 'Gigi berlubang dan nyeri', '2024-07-20', 'Sedang Konsultasi'),
(92, 4, 29, 'Anak susah makan karena sakit gigi', '2024-08-10', 'Sudah Selesai'),
(93, 52, 30, 'Ingin merapikan susunan gigi', '2024-06-25', 'Belum'),
(94, 53, 31, 'Gigi berlubang dan nyeri', '2024-07-05', 'Sedang Konsultasi'),
(95, 54, 32, 'Gigi patah dan perlu tambal', '2024-08-15', 'Sudah Selesai'),
(96, 55, 33, 'Gigi terasa goyang dan sakit', '2024-06-18', 'Belum'),
(97, 56, 34, 'Gigi terasa kuning dan berkarang', '2024-07-22', 'Sedang Konsultasi'),
(98, 57, 35, 'Gigi berlubang dan nyeri', '2024-08-12', 'Sudah Selesai'),
(99, 58, 36, 'Anak susah makan karena sakit gigi', '2024-06-28', 'Belum'),
(100, 59, 37, 'Ingin merapikan susunan gigi', '2024-07-08', 'Sedang Konsultasi'),
(101, 60, 38, 'Gigi patah dan perlu tambal', '2024-08-18', 'Sudah Selesai'),
(102, 61, 39, 'Gigi terasa goyang dan sakit', '2024-06-30', 'Belum'),
(103, 2, 40, 'Gigi berlubang dan nyeri', '2024-07-10', 'Sedang Konsultasi'),
(104, 3, 41, 'Anak susah makan karena sakit gigi', '2024-08-20', 'Sudah Selesai'),
(105, 4, 42, 'Gigi terasa kuning dan berkarang', '2024-06-16', 'Belum'),
(106, 52, 43, 'Ingin merapikan susunan gigi', '2024-07-21', 'Sedang Konsultasi'),
(107, 53, 44, 'Gigi patah dan perlu tambal', '2024-08-11', 'Sudah Selesai'),
(108, 54, 45, 'Gigi terasa goyang dan sakit', '2024-06-26', 'Belum'),
(109, 55, 46, 'Gigi berlubang dan nyeri', '2024-07-06', 'Sedang Konsultasi'),
(110, 56, 47, 'Anak susah makan karena sakit gigi', '2024-08-16', 'Sudah Selesai'),
(111, 57, 48, 'Gigi terasa kuning dan berkarang', '2024-06-19', 'Belum');

-- --------------------------------------------------------

--
-- Table structure for table `layanan_dokter`
--

CREATE TABLE `layanan_dokter` (
  `id_layanan` int NOT NULL,
  `nama_layanan` varchar(255) NOT NULL,
  `biaya_layanan` int NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `layanan_dokter`
--

INSERT INTO `layanan_dokter` (`id_layanan`, `nama_layanan`, `biaya_layanan`, `status`) VALUES
(1, 'Perawatan Gigi', 500000, 'Aktif'),
(2, 'Pemeriksaan Gigi Anak', 300000, 'Aktif'),
(3, 'Pembersihan Gigi', 400000, 'Aktif'),
(4, 'Pasang Behel', 2500000, 'Aktif'),
(5, 'Tambal Gigi', 600000, 'Aktif'),
(6, 'Cabut Gigi', 700000, 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int NOT NULL,
  `nama_panggilan` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `umur` int NOT NULL,
  `alamat` text NOT NULL,
  `noHp` varchar(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama_panggilan`, `nama_lengkap`, `umur`, `alamat`, `noHp`) VALUES
(28, 'Mutia', 'Baiq Mutia Edelweis', 20, 'Jl. Gerung Kesasar No 21', '087124567121'),
(29, 'Fiana', 'Lutfiana', 20, 'Jl. JempongBaru No 12', '087123665512'),
(30, 'Jayee', 'I Nyoman Swardi Jaya Putra', 20, 'Jl. GunungSari No 1', '08533441201'),
(31, 'Eka', 'Ni Wayan Eka Aprilianti', 19, 'Jl. Tanjung No 21', '081921765100'),
(32, 'Wulan', 'Ni Luh Wulan Sari', 22, 'Jl. Mawar No?9', '081211110001'),
(33, 'Adi', 'I Putu Adi Wijaya', 28, 'Jl. Surya No?4', '081211110002'),
(34, 'Maya', 'Maya Rahmawati', 25, 'Jl. Udayana No?6', '081211110003'),
(35, 'Tono', 'I Made Tono Saputra', 31, 'Jl. Hasanudin No?2', '081211110004'),
(36, 'Ayu', 'Ni Luh Ayu Kencana', 24, 'Jl. Seruni No?3', '081211110005'),
(37, 'Rama', 'I Wayan Rama Pratama', 26, 'Jl. Nusa No?8', '081211110006'),
(38, 'Selvi', 'Selvi Oktaviani', 29, 'Jl. Anggrek No?12', '081211110007'),
(39, 'Farid', 'Farid Akbar', 27, 'Jl. Pisang No?15', '081211110008'),
(40, 'Galuh', 'Ni Putu Galuh Suryani', 23, 'Jl. Seroja No?5', '081211110009'),
(41, 'Lisa', 'Lisa Pratiwi', 30, 'Jl. Pahlawan No?7', '081211110010'),
(42, 'Rangga', 'I Ketut Rangga', 28, 'Jl. Rajawali No?1', '081211110011'),
(43, 'Yani', 'Yani Astuti', 24, 'Jl. Sakura No?14', '081211110012'),
(44, 'Rio', 'Rio Pratama', 26, 'Jl. Kemuning No?9', '081211110013'),
(45, 'Santi', 'Santi Widya', 25, 'Jl. Sanggul No?11', '081211110014'),
(46, 'Dwi', 'Dwi Prasetyo', 29, 'Jl. Sutra No?6', '081211110015'),
(47, 'Indra', 'I Gede Indra Putra', 27, 'Jl. Anyelir No?2', '081211110016'),
(48, 'Oki', 'Oki Firmansyah', 28, 'Jl. Palapa No?13', '081211110017'),
(49, 'Tari', 'Ni Kadek Tari Kusuma', 23, 'Jl. Kenari No?10', '081211110018'),
(50, 'Agus B', 'I Putu Agus Budiman', 30, 'Jl. Gajah Mada No?4', '081211110019'),
(51, 'Sari', 'Sari Melati', 26, 'Jl. Dahlia No?16', '081211110020');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` text NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `role` enum('admin','dokter','pasien') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$y4Blp6RbnF3O/etj2gtqTub2ZPXdUOqwmb7PdK4vBB68zER74g.e.', 'admin'),
(2, 'doktermutia', 'doktermutia@gmail.com', '$2y$10$DMW1ymJfbmjAakHokA5ohud8u6iyrbEGB0XrMyPJWJQg98H7x2l4u', 'dokter'),
(3, 'dokterjaye', 'dokterjaye@gmail.com', '$2y$10$AFQQNeAniYZ1lHeVj/AFtOK1g6Nf1xZ3rwQNp02b.nBtIYHad4hfW', 'dokter'),
(4, 'dokterfiana', 'dokterfiana@gmail.com', '$2y$10$iQpuqyqZ3tFemFLjqNxYpemsA9QvLdbmz35CmRp.CIY5gu9ivDU0S', 'dokter'),
(27, 'Misuky', 'Misuky@gmail.com', '$2y$10$qdMiN1TZCBSAgf9MkDzNgOz2bci1rJhFOUgu8AFdJvLkKyQ0cQRZa', 'pasien'),
(28, 'Mutia', 'Mutia@gmail.com', '$2y$10$rAk6suUFvmDD6ddb9cQ.IeX007sfv6Vy0r9/.L1uxvTqVg8ZtXakO', 'pasien'),
(29, 'Fiana', 'Fiana@gmail.com', '$2y$10$P8q0YrJYPlxhcZcyS4KVA.vKWukw3CCtJ6TPrfzAkgx2C4Kg4m3Wq', 'pasien'),
(30, 'Jaye', 'Jaye@gmail.com', '$2y$10$srHz5mgY9Ea4MZB9DoY9hOJXEjAsy4W9LSnRUw0NdGsgCaVx590sq', 'pasien'),
(31, 'Eka', 'Eka@gmail.com', '$2y$10$8vFZ9et/6x5A5Vd.et5pAOZOt9Fdm9S5I.0gUkwpqsZRyDRx3mfkW', 'pasien'),
(32, 'wulan', 'wulan@gmail.com', 'demo123', 'pasien'),
(33, 'adi', 'adi@gmail.com', 'demo123', 'pasien'),
(34, 'maya', 'maya@gmail.com', 'demo123', 'pasien'),
(35, 'tono', 'tono@gmail.com', 'demo123', 'pasien'),
(36, 'ayu', 'ayu@gmail.com', 'demo123', 'pasien'),
(37, 'rama', 'ramap@gmail.com', 'demo123', 'pasien'),
(38, 'selvi', 'selvi@gmail.com', 'demo123', 'pasien'),
(39, 'farid', 'farid@gmail.com', 'demo123', 'pasien'),
(40, 'galuh', 'galuh@gmail.com', 'demo123', 'pasien'),
(41, 'lisa', 'lisa@gmail.com', 'demo123', 'pasien'),
(42, 'rangga', 'rangga@gmail.com', 'demo123', 'pasien'),
(43, 'yani', 'yani@gmail.com', 'demo123', 'pasien'),
(44, 'rio', 'rio@gmail.com', 'demo123', 'pasien'),
(45, 'santi', 'santi@gmail.com', 'demo123', 'pasien'),
(46, 'dwi', 'dwi@gmail.com', 'demo123', 'pasien'),
(47, 'indra', 'indra@gmail.com', 'demo123', 'pasien'),
(48, 'oki', 'oki@gmail.com', 'demo123', 'pasien'),
(49, 'tari2', 'tari2@gmail.com', 'demo123', 'pasien'),
(50, 'agus2', 'agus2@gmail.com', 'demo123', 'pasien'),
(51, 'sari', 'sari@gmail.com', 'demo123', 'pasien'),
(52, 'dokternita', 'nita@gmail.com', 'demo123', 'dokter'),
(53, 'dokteragus', 'agus@gmail.com', 'demo123', 'dokter'),
(54, 'dokterlani', 'lani@gmail.com', 'demo123', 'dokter'),
(55, 'dokterrama', 'rama@gmail.com', 'demo123', 'dokter'),
(56, 'doktervina', 'vina@gmail.com', 'demo123', 'dokter'),
(57, 'dokteryoga', 'yoga@gmail.com', 'demo123', 'dokter'),
(58, 'dokterarti', 'arti@gmail.com', 'demo123', 'dokter'),
(59, 'dokteredo', 'edo@gmail.com', 'demo123', 'dokter'),
(60, 'dokterdina', 'dina@gmail.com', 'demo123', 'dokter'),
(61, 'dokterrizal', 'rizal@gmail.com', 'demo123', 'dokter');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`),
  ADD KEY `foreign_key_layanan` (`id_layanan`);

--
-- Indexes for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id_konsultasi`),
  ADD KEY `foreign_key_dokter` (`id_dokter`),
  ADD KEY `foreign_key_pasien` (`id_pasien`);

--
-- Indexes for table `layanan_dokter`
--
ALTER TABLE `layanan_dokter`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id_konsultasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `layanan_dokter`
--
ALTER TABLE `layanan_dokter`
  MODIFY `id_layanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dokter`
--
ALTER TABLE `dokter`
  ADD CONSTRAINT `foreign_key_id_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `foreign_key_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan_dokter` (`id_layanan`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD CONSTRAINT `foreign_key_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `foreign_key_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `pasien`
--
ALTER TABLE `pasien`
  ADD CONSTRAINT `fk_pasien_users` FOREIGN KEY (`id_pasien`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
