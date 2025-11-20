-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 18, 2025 at 03:00 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cv_anjar`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `profil_singkat` text COLLATE utf8mb4_general_ci COMMENT 'Deskripsi diri singkat/profesional'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `alamat`, `email`, `telepon`, `profil_singkat`) VALUES
(1, 'Anjar Rizandi', 'Bungbangsari, Kecamatan Takokak, Cianjur', 'anjarrizandi04@gmail.com', '085863475559', 'Saya seorang pemula Full Stack Developer dengan minat kuat pada aplikasi yang responsif. Sedang mengasah keterampilan logika pemrograman dan database, berfokus pada pembangunan sistem yang efisien dan fungsional. Bertekad menciptakan solusi digital yang memberikan pengalaman pengguna terbaik.');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int NOT NULL,
  `biodata_id` int NOT NULL,
  `nama_keahlian` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_keahlian` enum('teknis','profesional') COLLATE utf8mb4_general_ci NOT NULL,
  `level_teks` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `persentase_angka` tinyint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `biodata_id`, `nama_keahlian`, `jenis_keahlian`, `level_teks`, `persentase_angka`) VALUES
(1, 1, 'PHP Codeigniter 4', 'teknis', 'Menengah', NULL),
(2, 1, 'Bootstrap & Responsive Design', 'teknis', 'Dasar', NULL),
(3, 1, 'JavaScript', 'teknis', 'Menengah', NULL),
(4, 1, 'MySQL', 'teknis', 'Mahir', NULL),
(5, 1, 'Version Control (Git)', 'teknis', 'Menengah', NULL),
(6, 1, 'PHP', 'teknis', 'Mahir', NULL),
(7, 1, 'Python', 'teknis', 'Menengah', NULL),
(9, 1, 'C++', 'teknis', 'Dasar', NULL),
(10, 1, 'Komunikasi', 'profesional', NULL, 80),
(11, 1, 'Kerja Sama Tim', 'profesional', NULL, 85),
(12, 1, 'Manajemen Proyek', 'profesional', NULL, 75),
(13, 1, 'Kreativitas', 'profesional', NULL, 80);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int UNSIGNED NOT NULL,
  `biodata_id` int UNSIGNED NOT NULL,
  `institusi` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `jurusan` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `tahun_mulai` year DEFAULT NULL,
  `tahun_selesai` year DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `biodata_id`, `institusi`, `jurusan`, `tahun_mulai`, `tahun_selesai`, `keterangan`) VALUES
(3, 1, 'SMP Negri 1 TAKOKAK', 'Umum', '2017', '2020', 'Pendidikan tingkat menengah pertama.'),
(4, 1, 'SMA Negri 1 NYALINDUNG', 'IPS', '2020', '2023', 'Pendidikan Tingkat Menengah Atas.'),
(5, 1, 'Universitas Muhammadiyah Sukabumi', 'S1 Teknik Informatika', '2023', '2027', 'Sedang Kuliah');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int UNSIGNED NOT NULL,
  `biodata_id` int UNSIGNED NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Posisi atau Nama Proyek',
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `tipe` enum('Pekerjaan','Magang','Organisasi','Proyek') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pekerjaan',
  `tahun_mulai` year DEFAULT NULL,
  `tahun_selesai` year DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `biodata_id`, `judul`, `deskripsi`, `tipe`, `tahun_mulai`, `tahun_selesai`) VALUES
(4, 1, 'HUMAS Internal (HMIF) UMMI', 'Bertanggung jawab atas manajemen komunikasi internal himpunan. Peran utama meliputi penyebaran informasi kampus dan beasiswa kampus kepada anggota, pengelolaan birokrasi kampus terkait himpunan, serta koordinasi undangan dan komunikasi antar himpunan untuk membangun jaringan. Membangun citra baik himpunan.', 'Organisasi', '2024', '2025'),
(5, 1, 'Anggota INFOKOM HWBM UMMI', 'Anggota Divisi Informasi dan Komunikasi. Bertanggung jawab atas produksi konten grafis dan visual untuk platform Instagram, memastikan kualitas dan konsistensi brand. Berperan aktif dalam perumusan strategi konten video digital untuk TikTok dan meningkatkan jangkauan audiens.', 'Organisasi', '2024', '2025'),
(6, 1, 'RESCUE HWBM UMMI', 'Anggota Tim Kemanusiaan dan Penanggulangan Bencana. Berperan krusial dalam manajemen logistik cepat tanggap dan operasional di lapangan. Mengembangkan sistem dokumentasi operasional untuk memastikan kelancaran dan akurasi alur data tim, mendukung pengambilan keputusan yang vital di situasi darurat.', 'Organisasi', '2025', '2026'),
(7, 1, 'Kordinator HUMAS HARTIK', 'Koordinator Utama Hubungan Masyarakat (Humas) yang berperan sebagai penghubung sentral untuk kelancaran operasional. Tugas utama meliputi pengurusan perizinan kegiatan dengan pihak kampus dan pihak luar kampus, manajemen tamu undangan dan stakeholders eksternal, serta memimpin kolaborasi efektif antar divisi dalam persiapan dan pelaksanaan acara-acara Hari Teknik.', 'Organisasi', '2025', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int UNSIGNED NOT NULL,
  `biodata_id` int UNSIGNED NOT NULL,
  `judul_proyek` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `link_proyek` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'URL ke proyek/repo GitHub',
  `tahun` year DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `biodata_id`, `judul_proyek`, `deskripsi`, `link_proyek`, `tahun`) VALUES
(2, 1, 'Aplikasi Mobile NutriTeens', 'Pengembangan tampilan antarmuka (UI) dan pengalaman pengguna (UX) yang berorientasi pada remaja untuk aplikasi edukasi gizi, NutriTeens. Desain berfokus pada estetika yang modern, mobile-first, dan navigasi yang intuitif untuk mendorong interaksi pengguna.', 'https://github.com/ANJARRIZANDI/NutriTeens.git', '2025');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_UNIQUE` (`email`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pendidikan_biodata_idx` (`biodata_id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pengalaman_biodata_idx` (`biodata_id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_portofolio_biodata_idx` (`biodata_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `fk_pendidikan_biodata` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `fk_pengalaman_biodata` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD CONSTRAINT `fk_portofolio_biodata` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
