-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2025 at 09:55 AM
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
-- Database: `evoting`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `events_id` int(11) NOT NULL,
  `nama_event` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('aktif','tidak aktif') DEFAULT 'tidak aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`events_id`, `nama_event`, `deskripsi`, `tanggal_mulai`, `tanggal_selesai`, `status`) VALUES
(8, 'Pemilihan Ketua UKM 1', 'Pemilihan Ketua Unit Kegiatan Mahasiswa (UKM) merupakan agenda rutin yang bertujuan memilih pemimpin baru untuk mengemban amanah dalam memajukan organisasi sesuai bidangnya. UKM sebagai wadah pengembangan minat, bakat, dan kreativitas mahasiswa membutuhkan sosok ketua yang mampu menjadi fasilitator, motivator, sekaligus penggerak anggota.\r\n\r\nKegiatan ini bukan sekadar pergantian kepengurusan, tetapi juga momentum konsolidasi organisasi, pembelajaran kepemimpinan, serta wujud nyata demokrasi di tingkat UKM. Dengan adanya pemilihan ini, diharapkan lahir pemimpin yang amanah, kreatif, dan visioner sehingga UKM dapat semakin berkembang, berprestasi, serta memberikan kontribusi nyata bagi mahasiswa maupun universitas.', '2025-08-01', '2025-08-08', 'aktif'),
(10, 'Pemilihan Ketua SEMA', 'Pemilihan Umum Anggota Senat Mahasiswa Universitas (SEMA-U) adalah agenda demokrasi kampus yang diselenggarakan setiap periode sebagai bentuk perwujudan kedaulatan mahasiswa. SEMA memiliki peran strategis sebagai lembaga legislatif yang bertugas menyerap aspirasi, menetapkan garis besar kebijakan kemahasiswaan, serta melakukan pengawasan terhadap jalannya organisasi eksekutif mahasiswa.\r\n\r\nMelalui pemilihan ini, mahasiswa diberi ruang untuk menentukan wakil-wakil terbaiknya yang akan duduk di Senat Mahasiswa. Proses ini bukan hanya sekadar pergantian kepengurusan, melainkan juga momentum pendidikan politik kampus yang menumbuhkan nilai demokrasi, partisipasi aktif, serta tanggung jawab kolektif dalam kehidupan organisasi mahasiswa.\r\n\r\nDiharapkan, dengan terpilihnya anggota Senat Mahasiswa yang baru, akan tercipta iklim kampus yang lebih aspiratif, kritis, dan konstruktif demi kemajuan mahasiswa dan universitas.\r\n', '2025-09-09', '2026-09-09', 'aktif'),
(12, 'Pemilihan Ketua FA', 'Pemilihan Ketua Forum Asisten merupakan agenda tahunan sebagai wadah regenerasi kepemimpinan di lingkungan asisten dosen maupun laboratorium. Forum ini berperan penting dalam menjaga kualitas pembelajaran praktikum, meningkatkan kompetensi asisten, serta menjadi penghubung antara mahasiswa, dosen, dan pihak akademik.\r\n\r\nMelalui pemilihan ini, seluruh asisten diberi kesempatan untuk menentukan pemimpin yang mampu menjadi teladan, penggerak, dan penyelaras kinerja forum. Pemilihan Ketua Forum Asisten bukan hanya proses demokrasi internal, tetapi juga bagian dari upaya meningkatkan profesionalisme, solidaritas, serta kontribusi nyata forum dalam mendukung kegiatan akademik di universitas.\r\n\r\nDengan kepemimpinan yang baru, diharapkan Forum Asisten semakin solid, adaptif, dan inovatif dalam menjalankan perannya sebagai garda terdepan pendukung proses pembelajaran.', '2025-09-09', '2026-09-09', 'aktif'),
(13, 'Pemilihan Presiden BEM ', 'Pemilihan Umum Presiden dan Wakil Presiden BEM Universitas merupakan agenda demokrasi mahasiswa yang diselenggarakan setiap tahun sebagai sarana regenerasi kepemimpinan di tingkat universitas. Melalui pemilihan ini, seluruh mahasiswa diberi kesempatan untuk berpartisipasi aktif dalam menentukan arah gerak organisasi mahasiswa eksekutif yang akan menjadi mitra strategis universitas dalam bidang kemahasiswaan.\r\n\r\nKegiatan ini tidak hanya menjadi momentum pergantian kepemimpinan, tetapi juga sebagai media pembelajaran demokrasi, ruang penyampaian gagasan, serta ajang kompetisi sehat antar calon pemimpin mahasiswa. Diharapkan, melalui pemilihan ini akan lahir pemimpin mahasiswa yang visioner, solutif, dan mampu membawa BEM sebagai wadah aspirasi, pengembangan potensi, serta penggerak perubahan positif di lingkungan kampus.', '2025-09-09', '2026-09-09', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `kandidat`
--

CREATE TABLE `kandidat` (
  `kandidat_id` int(5) NOT NULL,
  `events_id` int(11) NOT NULL,
  `no_kandidat` int(5) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kandidat`
--

INSERT INTO `kandidat` (`kandidat_id`, `events_id`, `no_kandidat`, `nama`, `foto`, `visi`, `misi`) VALUES
(8, 8, 0, 'Harry Pamungkas', 'kandidat_8_1759477208_Screenshot_2025-10-03_143922.png', 'Mewujudkan UKM yang kreatif, solid, dan berdampak bagi anggota serta lingkungan kampus.', '1. Menjadi fasilitator dalam menggali potensi, ide, dan kreativitas anggota.\r\n2. Menyediakan program kerja yang relevan, menarik, dan bermanfaat bagi mahasiswa.\r\n3. Menghidupkan budaya disiplin, profesional, dan kekeluargaan dalam setiap aktivitas UKM.\r\n4. Memberikan kontribusi nyata bagi lingkungan kampus melalui kegiatan sosial dan kolaboratif.'),
(9, 8, 0, 'Nial Ramadhani', 'kandidat_8_1759476990_Screenshot_2025-10-03_143619.png', 'Menjadikan UKM sebagai wadah pengembangan minat dan bakat yang aktif, inklusif, serta berprestasi di dalam maupun luar kampus.', '1. Mengoptimalkan kegiatan UKM yang mendukung peningkatan potensi anggota.\r\n2. Menumbuhkan solidaritas dan kekeluargaan antaranggota UKM.\r\n3. Mendorong UKM untuk aktif berpartisipasi dalam lomba, kompetisi, maupun kegiatan eksternal.\r\n4. Menjalin kerja sama dengan organisasi internal maupun eksternal untuk pengembangan UKM.'),
(14, 10, 0, 'Suryo Sampurna', 'kandidat_10_1759476765_Screenshot_2025-10-03_143119.png', 'Menjadikan Senat Mahasiswa sebagai pengawal aspirasi yang bersahabat, kritis, dan membangun demi kesejahteraan mahasiswa dan kemajuan universitas.', '1. Memperkuat peran SEMA sebagai jembatan komunikasi antara mahasiswa dan pihak universitas.\r\n2. Meningkatkan partisipasi mahasiswa dalam proses pengambilan keputusan kampus melalui forum, diskusi, dan dengar pendapat.\r\n3. Menegakkan fungsi kontrol terhadap pelaksanaan program kerja BEM secara objektif dan transparan.\r\n4. Mengembangkan budaya diskusi kritis, inklusif, dan solutif di kalangan mahasiswa.'),
(15, 10, 0, 'Tejo Paku Alma', 'kandidat_10_1759476611_Screenshot_2025-10-03_142959.png', 'Mewujudkan Senat Mahasiswa sebagai lembaga legislatif yang transparan, aspiratif, dan kritis dalam mengawal kebijakan demi terciptanya kehidupan kampus yang adil, demokratis, dan berintegritas.', '1. Menjadi wadah aspirasi mahasiswa yang terbuka, responsif, dan solutif.\r\n2. Mengoptimalkan fungsi legislasi dan pengawasan terhadap kinerja BEM serta lembaga kemahasiswaan lainnya.\r\n3. Menjaga nilai demokrasi, etika, dan integritas dalam setiap pengambilan keputusan.\r\n4. Membangun komunikasi aktif antara mahasiswa, organisasi kemahasiswaan, dan pihak universitas.'),
(16, 13, 0, 'Aura Kasih', 'kandidat_13_1759476390_Screenshot_2025-10-03_142617.png', 'Mewujudkan BEM Universitas yang humanis, inklusif, dan hadir nyata sebagai sahabat mahasiswa dalam setiap kebutuhan dan perjuangan.', '1. Mengutamakan Mahasiswa\r\n-BEM sebagai ruang yang benar-benar terbuka dan dekat dengan seluruh mahasiswa, tanpa batas jurusan maupun angkatan.\r\n2. Meningkatkan Pelayanan dan Fasilitas\r\n-Menyediakan program dan layanan cepat tanggap untuk kebutuhan mahasiswa, baik akademik, non-akademik, maupun sosial.\r\n3. Menumbuhkan Kebersamaan\r\n-Menciptakan budaya organisasi yang guyub, penuh solidaritas, serta membangun kegiatan yang mempererat persaudaraan antar mahasiswa.'),
(17, 13, 0, 'Joey Mikel', 'kandidat_13_1759476489_Screenshot_2025-10-03_142757.png', 'Menjadikan BEM Universitas sebagai rumah bersama mahasiswa yang progresif, solutif, dan berdampak nyata', '1. Membangun Organisasi yang Kuat\r\n-BEM yang transparan, profesional, dan terbuka bagi semua mahasiswa.\r\n2. Menjadi Wadah Aspirasi Mahasiswa\r\n-Menyerap, mengawal, dan memperjuangkan suara mahasiswa dengan nyata.\r\n3.Mengembangkan Potensi Mahasiswa\r\n-Program kerja yang mendukung prestasi akademik, minat-bakat, dan kepedulian sosial.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `users_id` int(11) NOT NULL,
  `nim` varchar(12) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password` varchar(15) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `has_voted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`users_id`, `nim`, `nama`, `password`, `role`, `has_voted`) VALUES
(1, '12345678', 'Admin', '123admin', 'admin', 1),
(13, '23SA21A001', 'Zayn Musthofa', 'zayn123', 'user', 0),
(14, '23SA21A002', 'Isni Trianita', 'isni123', 'user', 0),
(15, '23SAS1A033', 'Sugeng Aji Subagyo', 'sugeng123', 'user', 0);

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `kandidat_id` int(11) NOT NULL,
  `events_id` int(11) NOT NULL,
  `voted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`events_id`);

--
-- Indexes for table `kandidat`
--
ALTER TABLE `kandidat`
  ADD PRIMARY KEY (`kandidat_id`),
  ADD KEY `events_id` (`events_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`users_id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kandidat_id` (`kandidat_id`),
  ADD KEY `events_id` (`events_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `events_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `kandidat`
--
ALTER TABLE `kandidat`
  MODIFY `kandidat_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `users_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kandidat`
--
ALTER TABLE `kandidat`
  ADD CONSTRAINT `kandidat_ibfk_1` FOREIGN KEY (`events_id`) REFERENCES `events` (`events_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
