-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 17 Des 2025 pada 13.37
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `korpraport`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `gender`
--

CREATE TABLE `gender` (
  `kd_gender` char(1) NOT NULL,
  `gender` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `gender`
--

INSERT INTO `gender` (`kd_gender`, `gender`) VALUES
('L', 'Laki-laki'),
('P', 'Perempuan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `history_log`
--

CREATE TABLE `history_log` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `aksi` varchar(50) NOT NULL,
  `keterangan` text,
  `waktu` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `history_log`
--

INSERT INTO `history_log` (`id`, `user_id`, `aksi`, `keterangan`, `waktu`) VALUES
(1, 1, 'TAMBAH USER', 'Admin menambahkan user baru dengan NRP: 000001', '2025-12-17 10:26:40'),
(2, 1, 'LOGOUT', 'User 123456 logout', '2025-12-17 10:26:44'),
(6, 1, 'LOGIN', 'User admin berhasil login', '2025-12-17 10:34:05'),
(7, 1, 'LOGOUT', 'User admin logout', '2025-12-17 11:10:44'),
(8, 3, 'LOGIN', 'User 000001 berhasil login', '2025-12-17 11:10:48'),
(9, 3, 'TAMBAH DATA DIRI', 'User 000001 update data', '2025-12-17 11:11:20'),
(10, 3, 'LOGOUT', 'User 000001 logout', '2025-12-17 11:12:56'),
(11, 1, 'LOGIN', 'User admin berhasil login', '2025-12-17 11:13:10'),
(12, 1, 'TAMBAH USER', 'Admin menambahkan user baru dengan NRP: 101010', '2025-12-17 11:13:23'),
(13, 1, 'EXPORT DATA', 'Admin melakukan export data personel', '2025-12-17 11:30:50'),
(14, 1, 'EXPORT DATA', 'Admin melakukan export data personel', '2025-12-17 11:31:15'),
(15, 1, 'IMPORT DATA', 'Import Excel: 1 sukses, 0 gagal.', '2025-12-17 11:34:54'),
(16, 1, 'LOGOUT', 'User admin logout', '2025-12-17 11:35:12'),
(17, 5, 'LOGIN', 'Aktivasi user baru dari Master Data', '2025-12-17 11:35:17'),
(18, 5, 'LOGOUT', 'User 123456 logout', '2025-12-17 11:35:52'),
(19, 4, 'LOGIN', 'User 101010 berhasil login', '2025-12-17 11:35:57'),
(20, 4, 'TAMBAH DATA DIRI', 'User 101010 update data', '2025-12-17 11:36:17'),
(21, 4, 'UPDATE DATA DIRI', 'User 101010 update data', '2025-12-17 11:45:40'),
(22, 4, 'UPDATE DATA DIRI', 'User 101010 update data', '2025-12-17 12:12:42'),
(23, 4, 'UPDATE DATA DIRI', 'User 101010 update data', '2025-12-17 12:13:04'),
(24, 4, 'LOGOUT', 'User 101010 logout', '2025-12-17 12:13:19'),
(25, 5, 'LOGIN', 'User 123456 berhasil login', '2025-12-17 12:13:24'),
(26, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 12:13:44'),
(27, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 12:14:59'),
(28, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 12:46:25'),
(29, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 12:47:18'),
(30, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 13:04:00'),
(31, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 13:28:59'),
(32, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 13:35:16'),
(33, 5, 'UPDATE DATA DIRI', 'User 123456 update data', '2025-12-17 13:35:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `korp`
--

CREATE TABLE `korp` (
  `KORPSID` varchar(2) NOT NULL,
  `SEBUTAN` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `korp`
--

INSERT INTO `korp` (`KORPSID`, `SEBUTAN`) VALUES
('12', 'P'),
('13', 'Pnb'),
('22', 'T'),
('23', 'Nav'),
('32', 'E'),
('33', 'Tek'),
('42', 'S'),
('43', 'Lek'),
('52', 'MAR'),
('53', 'Kal'),
('62', 'K'),
('63', 'Adm'),
('72', 'KH'),
('73', 'Kes'),
('82', 'PM'),
('83', 'Pas'),
('93', 'Sus'),
('A1', 'Inf'),
('A3', 'Pom'),
('AR', 'Art'),
('B1', 'Kav'),
('C1', 'Arm'),
('CA', 'Aju'),
('CB', 'Per'),
('CH', 'Per'),
('CK', 'Kes'),
('CP', 'Per'),
('CT', 'Top'),
('CZ', 'Zen'),
('D1', 'Arh'),
('E', 'Ele'),
('E1', 'Czi'),
('F1', 'Cpm'),
('G1', 'Cba'),
('H1', 'CHK'),
('IN', 'Inf'),
('K1', 'Ckm'),
('KA', 'Kav'),
('M', 'Mar'),
('M1', 'Cpl'),
('N1', 'Chb'),
('P', 'Pel'),
('P1', 'Caj'),
('Q1', 'Cku'),
('R1', 'Ctp'),
('S', 'Sup'),
('T', 'Tek'),
('X1', 'TIT'),
('Y1', 'CPN'),
('Z1', 'TNI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_personel`
--

CREATE TABLE `master_personel` (
  `id` int NOT NULL,
  `nrp` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `korp` varchar(2) DEFAULT NULL,
  `pangkat` varchar(5) DEFAULT NULL,
  `matra` int DEFAULT NULL,
  `kd_satker` varchar(5) DEFAULT NULL,
  `alamat` text,
  `nik` char(16) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `no_kep` varchar(20) DEFAULT NULL,
  `no_sprint` varchar(20) DEFAULT NULL,
  `kd_gender` char(1) DEFAULT NULL,
  `satker_lama` varchar(100) DEFAULT NULL,
  `no_kep_lama` varchar(20) DEFAULT NULL,
  `no_sprint_lama` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `tmt_kep` date DEFAULT NULL,
  `tmt_sprint` date DEFAULT NULL,
  `tmt_kep_lama` date DEFAULT NULL,
  `tmt_sprint_lama` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `master_personel`
--

INSERT INTO `master_personel` (`id`, `nrp`, `nama`, `tempat_lahir`, `tanggal_lahir`, `korp`, `pangkat`, `matra`, `kd_satker`, `alamat`, `nik`, `no_hp`, `no_kep`, `no_sprint`, `kd_gender`, `satker_lama`, `no_kep_lama`, `no_sprint_lama`, `foto_profil`, `tmt_kep`, `tmt_sprint`, `tmt_kep_lama`, `tmt_sprint_lama`) VALUES
(3, '101010', 'User 101010', '-', '1970-01-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, '123456', 'Budi Santoso', 'Jakarta', '1990-05-17', 'A1', '73', NULL, 'C04', 'Jl. Merdeka No. 45', '3171234567890001', '081234567890', 'KEP/300/I/2023', 'SPRIN/400/I/2023', 'L', 'Kodam Jaya', 'KEP/100/I/2018', 'SPRIN/200/I/2018', NULL, '2023-01-01', '2023-01-01', '2018-01-01', '2018-01-01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `matra`
--

CREATE TABLE `matra` (
  `MTR` int NOT NULL,
  `Nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `matra`
--

INSERT INTO `matra` (`MTR`, `Nama`) VALUES
(0, 'PNS'),
(1, 'TNI AD'),
(2, 'TNI AL'),
(3, 'TNI AU'),
(4, 'MABES TNI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pangkat`
--

CREATE TABLE `pangkat` (
  `kd_pkt` varchar(5) NOT NULL,
  `sebutan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pangkat`
--

INSERT INTO `pangkat` (`kd_pkt`, `sebutan`) VALUES
('11', 'I/A'),
('12', 'I/B'),
('13', 'I/C'),
('14', 'I/D'),
('21', 'II/A'),
('22', 'II/B'),
('23', 'II/C'),
('24', 'II/D'),
('31', 'III/A'),
('32', 'III/B'),
('33', 'III/C'),
('34', 'III/D'),
('41', 'IV/A'),
('42', 'IV/B'),
('43', 'IV/C'),
('44', 'IV/D'),
('45', 'IV/E'),
('46', 'Serda'),
('51', 'Prada'),
('52', 'Pratu'),
('53', 'Praka'),
('54', 'Kopda'),
('55', 'Koptu'),
('56', 'Kopka'),
('61', 'Serda'),
('62', 'Sertu'),
('63', 'Serka'),
('64', 'Serma'),
('65', 'Pelda'),
('66', 'Peltu'),
('67', 'CAPA'),
('71', 'Letda'),
('72', 'Lettu'),
('73', 'Kapten'),
('81', 'Mayor'),
('82', 'Letkol'),
('83', 'Kolonel'),
('91', 'Brigjen TNI'),
('92', 'Mayjen TNI'),
('93', 'Letjen TNI'),
('94', 'Jenderal TNI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personel`
--

CREATE TABLE `personel` (
  `id` int NOT NULL,
  `nrp` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `korp` varchar(2) DEFAULT NULL,
  `pangkat` varchar(5) DEFAULT NULL,
  `matra` int DEFAULT NULL,
  `kd_satker` varchar(5) DEFAULT NULL,
  `alamat` text,
  `nik` char(16) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `no_kep` varchar(20) DEFAULT NULL,
  `no_sprint` varchar(20) DEFAULT NULL,
  `kd_gender` char(1) DEFAULT NULL,
  `satker_lama` varchar(100) DEFAULT NULL,
  `no_kep_lama` varchar(20) DEFAULT NULL,
  `no_sprint_lama` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `tmt_kep` date DEFAULT NULL,
  `tmt_sprint` date DEFAULT NULL,
  `tmt_kep_lama` date DEFAULT NULL,
  `tmt_sprint_lama` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `personel`
--

INSERT INTO `personel` (`id`, `nrp`, `nama`, `tempat_lahir`, `tanggal_lahir`, `korp`, `pangkat`, `matra`, `kd_satker`, `alamat`, `nik`, `no_hp`, `no_kep`, `no_sprint`, `kd_gender`, `satker_lama`, `no_kep_lama`, `no_sprint_lama`, `foto_profil`, `tmt_kep`, `tmt_sprint`, `tmt_kep_lama`, `tmt_sprint_lama`) VALUES
(3, '123456', 'Budi Santoso', 'Bekasi', '1990-05-17', 'Y1', '71', 1, 'C04', 'Jl. Merdeka No. 45', '3171234567890001', '081234567890', 'KEP/300/I/2023', 'SPRIN/400/I/2023', 'L', 'Kodam Jaya', 'KEP/100/I/2018', 'SPRIN/200/I/2018', NULL, '2023-01-01', '2023-01-01', '2018-01-01', '2018-01-01'),
(4, '101010', 'deka', 'Bogor', '2025-09-11', 'X1', '63', 1, NULL, NULL, NULL, NULL, NULL, NULL, 'L', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `satker`
--

CREATE TABLE `satker` (
  `kd_satker` varchar(5) NOT NULL,
  `nama_satker` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `satker`
--

INSERT INTO `satker` (`kd_satker`, `nama_satker`) VALUES
('A00', 'SMIN PANGLIMA TNI'),
('A01', 'SMIN WAPANG TNI'),
('B01', 'SMIN KASUNG TNI'),
('B02', 'ITJEN TNI'),
('B03', 'STAF AHLI TNI'),
('B04', 'SRENUM TNI'),
('B05', 'SINTEL TNI'),
('B06', 'SOPS TNI'),
('B07', 'SPERS TNI'),
('B08', 'SLOG TNI'),
('B09', 'STER TNI'),
('B10', 'SKOMLEK TNI'),
('B11', 'PUSPOM TNI'),
('B12', 'PUSMINPERS TNI'),
('C01', 'SATKOMLEK TNI'),
('C02', 'PUSDALOPS TNI'),
('C03', 'SETUM TNI'),
('C04', 'DENMA MABES TNI'),
('C05', 'PUSJASPERMILDAS'),
('C06', 'KOOPSSUS TNI'),
('C07', 'PUS RB TNI'),
('C08', 'PUSPI TNI'),
('D01', 'SESKO TNI'),
('D02', 'KODIKLAT TNI'),
('D03', 'AKADEMI TNI'),
('D04', 'BAIS TNI'),
('D05', 'PASPAMPRES'),
('D06', 'BABINKUM TNI'),
('D07', 'PUSPEN TNI'),
('D08', 'PUSKES TNI'),
('D10', 'PUSBINTAL TNI'),
('D11', 'PUSKU TNI'),
('D12', 'PUSJARAH TNI'),
('D13', 'PUSINFOLAHTA TNI'),
('D14', 'PMPP TNI'),
('D15', 'PUSJIANGSTRALITBANG TNI'),
('D16', 'PUSKERSIN TNI'),
('D17', 'SATSIBER TNI'),
('D18', 'PUSINFOMAR'),
('D19', 'KOGARTAP I/JKT'),
('D20', 'KOGARTAP II/BDG'),
('D21', 'KOGARTAP III/SBY'),
('D22', 'KOGABWILHAN I'),
('D23', 'KOGABWILHAN II'),
('D24', 'KOGABWILHAN III'),
('D25', 'PUSADA TNI'),
('D26', 'BALOG TNI'),
('P01', 'PUSPEN TNI'),
('S01', 'SETUM TNI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nrp` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nrp`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$anPDSC5ximN0LYplAu6FquHAQFUzVJG.89.pI.J1qUvicbweiCwda', 'admin'),
(3, '000001', '$2y$10$ZxOqajtWc0nIkqizbLL64OwZd1HZmnaATtkqe4k/XXO5B4cQBebgK', 'user'),
(4, '101010', '$2y$10$hWA0fgQQZNP5EufMoxgvfuTGtHIqh6nP6CDK1o1k8dbatzH8OyNTC', 'user'),
(5, '123456', '$2y$10$i4InJB0QUHP7Bk8y9t5/eeR/mHxkSaalb3Uo6/k7GgMqOX1lGGuxq', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `gender`
--
ALTER TABLE `gender`
  ADD PRIMARY KEY (`kd_gender`);

--
-- Indeks untuk tabel `history_log`
--
ALTER TABLE `history_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `korp`
--
ALTER TABLE `korp`
  ADD PRIMARY KEY (`KORPSID`);

--
-- Indeks untuk tabel `master_personel`
--
ALTER TABLE `master_personel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nrp` (`nrp`),
  ADD KEY `korp` (`korp`),
  ADD KEY `pangkat` (`pangkat`),
  ADD KEY `matra` (`matra`),
  ADD KEY `satker` (`kd_satker`),
  ADD KEY `fk_personel_gender` (`kd_gender`);

--
-- Indeks untuk tabel `matra`
--
ALTER TABLE `matra`
  ADD PRIMARY KEY (`MTR`);

--
-- Indeks untuk tabel `pangkat`
--
ALTER TABLE `pangkat`
  ADD PRIMARY KEY (`kd_pkt`);

--
-- Indeks untuk tabel `personel`
--
ALTER TABLE `personel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nrp` (`nrp`),
  ADD KEY `korp` (`korp`),
  ADD KEY `pangkat` (`pangkat`),
  ADD KEY `matra` (`matra`),
  ADD KEY `satker` (`kd_satker`),
  ADD KEY `fk_personel_gender` (`kd_gender`);

--
-- Indeks untuk tabel `satker`
--
ALTER TABLE `satker`
  ADD PRIMARY KEY (`kd_satker`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nrp` (`nrp`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `history_log`
--
ALTER TABLE `history_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `master_personel`
--
ALTER TABLE `master_personel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `personel`
--
ALTER TABLE `personel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `history_log`
--
ALTER TABLE `history_log`
  ADD CONSTRAINT `history_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `personel`
--
ALTER TABLE `personel`
  ADD CONSTRAINT `fk_personel_gender` FOREIGN KEY (`kd_gender`) REFERENCES `gender` (`kd_gender`),
  ADD CONSTRAINT `fk_personel_users` FOREIGN KEY (`nrp`) REFERENCES `users` (`nrp`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `personel_ibfk_2` FOREIGN KEY (`korp`) REFERENCES `korp` (`KORPSID`),
  ADD CONSTRAINT `personel_ibfk_3` FOREIGN KEY (`pangkat`) REFERENCES `pangkat` (`kd_pkt`),
  ADD CONSTRAINT `personel_ibfk_4` FOREIGN KEY (`matra`) REFERENCES `matra` (`MTR`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
