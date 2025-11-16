-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 16, 2025 at 02:34 PM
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
-- Database: `db_cv`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_keahlian`
--

CREATE TABLE `tbl_keahlian` (
  `id` int NOT NULL,
  `profil_id` int NOT NULL,
  `nama_keahlian` varchar(100) DEFAULT NULL,
  `persentase_keahlian` int DEFAULT '80'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_keahlian`
--

INSERT INTO `tbl_keahlian` (`id`, `profil_id`, `nama_keahlian`, `persentase_keahlian`) VALUES
(17, 1, 'PHP (CodeIgniter 4)', 75),
(18, 1, 'JavaScript (React, Node.js)', 70),
(19, 1, 'HTML5 & CSS3', 85),
(20, 1, 'Bootstrap 5', 80),
(21, 1, 'Figma', 75),
(22, 1, 'MySQL / MariaDB', 77),
(23, 1, 'Git & GitHub', 72),
(24, 1, 'Public Speaking', 65);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pendidikan`
--

CREATE TABLE `tbl_pendidikan` (
  `id` int NOT NULL,
  `profil_id` int NOT NULL,
  `nama_institusi` varchar(100) DEFAULT NULL,
  `jenjang` varchar(50) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_mulai` char(4) DEFAULT NULL,
  `tahun_selesai` char(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pendidikan`
--

INSERT INTO `tbl_pendidikan` (`id`, `profil_id`, `nama_institusi`, `jenjang`, `jurusan`, `tahun_mulai`, `tahun_selesai`) VALUES
(1, 1, 'SDN 1 PALABUHANRATU', 'SD', '', '2009', '2015'),
(2, 1, 'SMPN 1 PALABUHANRATU', 'SMP', '', '2015', '2018'),
(3, 1, 'SMK DOA BANGSA', 'SMK', 'RPL', '2018', '2021'),
(4, 1, 'Universitas Muhammadiyah Sukabumi', 'S1', 'Teknik Informatika', '2023', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengalaman`
--

CREATE TABLE `tbl_pengalaman` (
  `id` int NOT NULL,
  `profil_id` int NOT NULL,
  `tipe` enum('Pekerjaan','Organisasi','Magang','Proyek') NOT NULL,
  `judul_posisi` varchar(100) DEFAULT NULL,
  `nama_tempat` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pengalaman`
--

INSERT INTO `tbl_pengalaman` (`id`, `profil_id`, `tipe`, `judul_posisi`, `nama_tempat`, `deskripsi`, `tanggal_mulai`, `tanggal_selesai`) VALUES
(1, 1, 'Magang', 'Web Programmer', 'PT QTasnim', 'Terlibat dalam pengembangan Learning Management System (LMS) untuk SMK Doa Bangsa. Selain itu, memberikan dukungan kepada tim senior dalam pengembangan aplikasi KAI, termasuk menerjemahkan dokumentasi teknis dan panduan pengguna.', '2020-01-06', '2020-03-17'),
(2, 1, 'Organisasi', 'Scriptwriter', 'Komunitas Cinema SMK DOA BANGSA', 'Mengembangkan konsep cerita dan menulis naskah (skrip) untuk berbagai produksi film pendek dan konten video komunitas.', '2020-06-10', '2021-03-01'),
(3, 1, 'Organisasi', 'Anggota Humas Eksternal', 'Himpunan Mahasiswa Informatika Muhammadiyah Sukabumi', 'Bertanggung jawab sebagai penghubung utama himpunan dengan pihak eksternal. Aktif membangun dan memelihara relasi profesional dengan organisasi mahasiswa, institusi pendidikan, dan mitra industri.', '2025-10-10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_portofolio`
--

CREATE TABLE `tbl_portofolio` (
  `id` int NOT NULL,
  `profil_id` int NOT NULL,
  `judul_karya` varchar(100) DEFAULT NULL,
  `deskripsi_karya` text,
  `link_karya` varchar(255) DEFAULT NULL,
  `gambar_karya` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_portofolio`
--

INSERT INTO `tbl_portofolio` (`id`, `profil_id`, `judul_karya`, `deskripsi_karya`, `link_karya`, `gambar_karya`) VALUES
(1, 1, 'Sertifikat Magang', 'Sertifikat penyelesaian program magang sebagai Web Programmer Intern di PT QTasnim.', NULL, 'sertifikat-magang-daffa.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profil`
--

CREATE TABLE `tbl_profil` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.jpg',
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat_singkat` varchar(255) DEFAULT NULL,
  `tentang_saya` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_profil`
--

INSERT INTO `tbl_profil` (`id`, `nama_lengkap`, `foto_profil`, `email`, `telepon`, `alamat_singkat`, `tentang_saya`) VALUES
(1, 'Muhamad Daffa', 'profile.jpg', 'daffaalap26@gmail.com', '082246229871', 'Sukabumi', 'Seorang pemula yang sangat bersemangat dalam dunia web development, sedang aktif mempelajari dan mengasah kemampuan dalam PHP, JavaScript, HTML, CSS, dan MySQL. Saat ini fokus mendalami framework CodeIgniter 4 untuk membangun aplikasi web yang solid. Meski baru memulai perjalanan serius di bidang ini, saya memiliki komitmen kuat untuk belajar, berkembang, dan memahami best practices dalam pengembangan software. Sangat antusias untuk berkontribusi dalam tim, belajar dari developer yang lebih berpengalaman, dan membangun foundation yang kuat untuk karir di web development.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profil_id` (`profil_id`);

--
-- Indexes for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profil_id` (`profil_id`);

--
-- Indexes for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profil_id` (`profil_id`);

--
-- Indexes for table `tbl_portofolio`
--
ALTER TABLE `tbl_portofolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profil_id` (`profil_id`);

--
-- Indexes for table `tbl_profil`
--
ALTER TABLE `tbl_profil`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_portofolio`
--
ALTER TABLE `tbl_portofolio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_profil`
--
ALTER TABLE `tbl_profil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  ADD CONSTRAINT `tbl_keahlian_ibfk_1` FOREIGN KEY (`profil_id`) REFERENCES `tbl_profil` (`id`);

--
-- Constraints for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  ADD CONSTRAINT `tbl_pendidikan_ibfk_1` FOREIGN KEY (`profil_id`) REFERENCES `tbl_profil` (`id`);

--
-- Constraints for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  ADD CONSTRAINT `tbl_pengalaman_ibfk_1` FOREIGN KEY (`profil_id`) REFERENCES `tbl_profil` (`id`);

--
-- Constraints for table `tbl_portofolio`
--
ALTER TABLE `tbl_portofolio`
  ADD CONSTRAINT `tbl_portofolio_ibfk_1` FOREIGN KEY (`profil_id`) REFERENCES `tbl_profil` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
