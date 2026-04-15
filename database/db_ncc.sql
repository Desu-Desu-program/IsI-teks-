-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Apr 2026 pada 08.53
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
-- Database: `db_ncc`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `email_admin` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `jam` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `email_admin`, `password`, `jam`) VALUES
(1, 'Super Admin', 'admin@adminnc.com', 'admin123', '08:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ahli_gizi`
--

CREATE TABLE `ahli_gizi` (
  `id_ahli_gizi` int(11) NOT NULL,
  `nama_ahli_gizi` varchar(100) NOT NULL,
  `email_ahli_gizi` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `gelar` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ahli_gizi`
--

INSERT INTO `ahli_gizi` (`id_ahli_gizi`, `nama_ahli_gizi`, `email_ahli_gizi`, `password`, `tanggal_lahir`, `gelar`) VALUES
(1, 'M Rizal Permadi', 'rizal@ahligizincc.com', '12345678', '1990-01-01', 'S.Gz.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_konsultasi`
--

CREATE TABLE `chat_konsultasi` (
  `id_chat` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `pengirim` varchar(20) NOT NULL COMMENT 'pasien atau ahli_gizi',
  `pesan` text NOT NULL,
  `waktu_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `chat_konsultasi`
--

INSERT INTO `chat_konsultasi` (`id_chat`, `id_pasien`, `pengirim`, `pesan`, `waktu_kirim`) VALUES
(1, 1, 'pasien', 'halo', '2026-04-05 00:52:17'),
(2, 3, 'pasien', 'halo pak ijin bertanya..', '2026-04-06 12:01:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil`
--

CREATE TABLE `hasil` (
  `id_hasil` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_reservasi` int(11) NOT NULL,
  `id_ahli_gizi` int(11) NOT NULL,
  `kesimpulan` text NOT NULL,
  `file_lampiran` varchar(255) DEFAULT NULL,
  `status_laporan` varchar(50) DEFAULT 'Draft',
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_konsultasi`
--

CREATE TABLE `hasil_konsultasi` (
  `id_hasil` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `id_ahli_gizi` int(11) NOT NULL,
  `kesimpulan` text DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `email_ahli_gizi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_praktek`
--

CREATE TABLE `jadwal_praktek` (
  `id_jadwal` int(11) NOT NULL,
  `id_ahli_gizi` int(11) NOT NULL,
  `hari` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status_jadwal` varchar(20) DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_praktek`
--

INSERT INTO `jadwal_praktek` (`id_jadwal`, `id_ahli_gizi`, `hari`, `tanggal`, `jam_mulai`, `jam_selesai`, `status_jadwal`) VALUES
(9, 1, 'Selasa', '2026-04-07', '13:00:00', '13:45:00', 'Booked'),
(11, 1, 'Selasa', '2026-04-28', '08:30:00', '09:00:00', 'Booked'),
(12, 1, 'Kamis', '2026-04-30', '13:25:00', '13:55:00', 'Booked'),
(13, 1, 'Minggu', '2026-05-24', '08:30:00', '09:00:00', 'Tersedia'),
(14, 1, 'Sabtu', '2026-04-25', '15:43:00', '16:43:00', 'Booked');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id_konsultasi` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `kesimpulan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email_pasien` varchar(100) NOT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `berat_badan` float DEFAULT 0,
  `tinggi_badan` float DEFAULT 0,
  `bmi` float DEFAULT 0,
  `password` varchar(100) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT 'Belum diatur',
  `email_ahli_gizi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `username`, `nama_lengkap`, `email_pasien`, `no_telp`, `alamat`, `berat_badan`, `tinggi_badan`, `bmi`, `password`, `tanggal_lahir`, `jenis_kelamin`, `email_ahli_gizi`) VALUES
(1, 'afrezz009', 'Afreiza Danda Alfalah', 'afrezz009@gmail.com', '', NULL, 84, 176, 27.1178, '11111111', NULL, 'Belum diatur', NULL),
(2, 'mbg002', 'Ryan Gosling', 'mbg002@gmail.com', '0882003706964', 'los angeles', 75, 189, 20.9961, '12345678', NULL, 'Belum diatur', NULL),
(3, 'zoykowi', 'joko', 'zoykowi@gmail.com', '0831044193936', 'solo', 172, 81, 262.155, '12345678', NULL, 'Belum diatur', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `id_reset` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `waktu_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `password_resets`
--

INSERT INTO `password_resets` (`id_reset`, `email`, `otp`, `waktu_dibuat`) VALUES
(3, 'afrezz009@gmail.com', '644931', '2026-04-14 05:59:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_pendaftaran` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int(11) NOT NULL,
  `id_pengirim` int(11) NOT NULL,
  `id_penerima` int(11) NOT NULL,
  `role_pengirim` enum('pasien','ahli_gizi') NOT NULL,
  `isi_pesan` text NOT NULL,
  `waktu_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesan`
--

INSERT INTO `pesan` (`id_pesan`, `id_pengirim`, `id_penerima`, `role_pengirim`, `isi_pesan`, `waktu_kirim`, `is_read`) VALUES
(1, 1, 1, 'pasien', 'permisi pak saya ingin menanyakan perihal konsultasi kemarin', '2026-04-06 12:13:02', 0),
(2, 3, 1, 'pasien', 'halo ', '2026-04-06 12:17:16', 0),
(3, 3, 1, 'pasien', 'halo ', '2026-04-06 12:17:20', 0),
(4, 2, 1, 'pasien', 'p', '2026-04-06 12:21:32', 0),
(5, 2, 1, 'pasien', 'halo dog', '2026-04-09 08:11:39', 0),
(6, 1, 2, 'ahli_gizi', 'halo yan', '2026-04-09 08:18:29', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi_2`
--

CREATE TABLE `reservasi_2` (
  `id_reservasi` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `ahli_gizi` varchar(100) NOT NULL,
  `tanggal_reservasi` date NOT NULL,
  `waktu_reservasi` varchar(50) NOT NULL,
  `keluhan` text NOT NULL,
  `hasil_konsultasi` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Menunggu Validasi',
  `alasan_tolak` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reservasi_2`
--

INSERT INTO `reservasi_2` (`id_reservasi`, `id_pasien`, `ahli_gizi`, `tanggal_reservasi`, `waktu_reservasi`, `keluhan`, `hasil_konsultasi`, `status`, `alasan_tolak`, `created_at`) VALUES
(1, 1, 'M Rizal Permadi', '2026-04-07', '13:45:00 - 14:30:00', 'Tujuan Utama: Penurunan Berat Badan\nCatatan Pasien: Tidak ada keluhan khusus.', NULL, 'Ditolak', NULL, '2026-04-05 00:46:10'),
(2, 1, 'M Rizal Permadi', '2026-04-07', '13:00:00 - 13:45:00', 'Tujuan Utama: Penurunan Berat Badan\nCatatan Pasien: Tidak ada keluhan khusus.', NULL, 'Ditolak', 'jadwal bertabrakan dengan pasien lain', '2026-04-05 01:14:52'),
(3, 1, 'M Rizal Permadi', '2026-04-06', '09:30:00 - 10:15:00', 'Tujuan Utama: Manajemen Penyakit\nCatatan Pasien: saya diabetes dan sudah mengalami 2 minggu\r\n', NULL, 'Selesai', NULL, '2026-04-05 01:20:33'),
(4, 1, 'M Rizal Permadi', '2026-04-06', '08:45:00 - 09:30:00', 'Tujuan Utama: Lainnya\nCatatan Pasien: Saya ingin melakukan reservasi konsultasi penurunan berat badan untuk mendapatkan arahan yang tepat mengenai pola makan, kebutuhan kalori harian, serta langkah-langkah yang aman dan sesuai dengan kondisi saya. Saya berharap sesi konsultasi ini dapat membantu saya mencapai berat badan ideal secara sehat. Mohon diinformasikan jadwal yang tersedia, dan saya siap menyesuaikan waktu agar konsultasi dapat berjalan dengan baik.\"', NULL, 'Ditolak', 'jadwal anda bertabrakan', '2026-04-05 01:36:14'),
(5, 2, 'M Rizal Permadi', '2026-04-28', '08:30:00 - 09:00:00', 'Tujuan Utama: Penurunan Berat Badan\nCatatan Pasien: Tidak ada keluhan khusus.', NULL, 'Selesai', NULL, '2026-04-05 01:54:47'),
(6, 3, 'M Rizal Permadi', '2026-04-06', '08:00:00 - 08:45:00', 'Tujuan Utama: Manajemen Penyakit\nCatatan Pasien: Tidak ada keluhan khusus.', NULL, 'Selesai', NULL, '2026-04-05 02:59:06'),
(7, 2, 'M Rizal Permadi', '2026-04-30', '13:25:00 - 13:55:00', 'Tujuan Utama: Lainnya\nCatatan Pasien: Tidak ada keluhan khusus.', NULL, 'Selesai', NULL, '2026-04-09 08:26:26'),
(8, 1, 'M Rizal Permadi', '2026-04-25', '15:43:00 - 16:43:00', 'Tujuan Utama: Lainnya\nCatatan Pasien: Tidak ada keluhan khusus.', NULL, 'ACC', NULL, '2026-04-14 06:44:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_kalkulator`
--

CREATE TABLE `riwayat_kalkulator` (
  `id_riwayat` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `bmi` float NOT NULL,
  `tdee` float DEFAULT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `ahli_gizi`
--
ALTER TABLE `ahli_gizi`
  ADD PRIMARY KEY (`id_ahli_gizi`);

--
-- Indeks untuk tabel `chat_konsultasi`
--
ALTER TABLE `chat_konsultasi`
  ADD PRIMARY KEY (`id_chat`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indeks untuk tabel `hasil`
--
ALTER TABLE `hasil`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_ahli_gizi` (`id_ahli_gizi`);

--
-- Indeks untuk tabel `hasil_konsultasi`
--
ALTER TABLE `hasil_konsultasi`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_admin` (`id_admin`),
  ADD KEY `id_ahli_gizi` (`id_ahli_gizi`);

--
-- Indeks untuk tabel `jadwal_praktek`
--
ALTER TABLE `jadwal_praktek`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_ahli_gizi` (`id_ahli_gizi`);

--
-- Indeks untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id_konsultasi`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indeks untuk tabel `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id_reset`);

--
-- Indeks untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indeks untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indeks untuk tabel `reservasi_2`
--
ALTER TABLE `reservasi_2`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indeks untuk tabel `riwayat_kalkulator`
--
ALTER TABLE `riwayat_kalkulator`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `ahli_gizi`
--
ALTER TABLE `ahli_gizi`
  MODIFY `id_ahli_gizi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `chat_konsultasi`
--
ALTER TABLE `chat_konsultasi`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `hasil`
--
ALTER TABLE `hasil`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `hasil_konsultasi`
--
ALTER TABLE `hasil_konsultasi`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jadwal_praktek`
--
ALTER TABLE `jadwal_praktek`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id_konsultasi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id_reset` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_pendaftaran` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `reservasi_2`
--
ALTER TABLE `reservasi_2`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `riwayat_kalkulator`
--
ALTER TABLE `riwayat_kalkulator`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `chat_konsultasi`
--
ALTER TABLE `chat_konsultasi`
  ADD CONSTRAINT `chat_konsultasi_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_konsultasi`
--
ALTER TABLE `hasil_konsultasi`
  ADD CONSTRAINT `hasil_konsultasi_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `hasil_konsultasi_ibfk_2` FOREIGN KEY (`id_ahli_gizi`) REFERENCES `ahli_gizi` (`id_ahli_gizi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal_praktek`
--
ALTER TABLE `jadwal_praktek`
  ADD CONSTRAINT `jadwal_praktek_ibfk_1` FOREIGN KEY (`id_ahli_gizi`) REFERENCES `ahli_gizi` (`id_ahli_gizi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD CONSTRAINT `konsultasi_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `konsultasi_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservasi_2`
--
ALTER TABLE `reservasi_2`
  ADD CONSTRAINT `reservasi_2_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayat_kalkulator`
--
ALTER TABLE `riwayat_kalkulator`
  ADD CONSTRAINT `riwayat_kalkulator_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
