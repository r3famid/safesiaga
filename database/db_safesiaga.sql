-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Des 2025 pada 11.17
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
-- Database: `db_safesiaga`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `ayo_peka`
--

CREATE TABLE `ayo_peka` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi_singkat` text NOT NULL,
  `deskripsi_lengkap` text NOT NULL,
  `gambar_url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ayo_peka`
--

INSERT INTO `ayo_peka` (`id`, `judul`, `deskripsi_singkat`, `deskripsi_lengkap`, `gambar_url`, `created_at`) VALUES
(1, 'Suspendisse vel est', 'Sem phasellus ac laoreet. In non mi sit amet erat volutpat.', '<h4>Analisis Risiko Bencana</h4><p>Analisis risiko bencana adalah proses sistematis untuk mengidentifikasi potensi bahaya, mengevaluasi kerentanan masyarakat dan infrastruktur, serta menilai kemampuan untuk mengurangi dampak negatif. Ini melibatkan pemetaan wilayah rawan, pemodelan skenario bencana, dan perhitungan potensi kerugian ekonomi dan sosial.</p><p>Dengan pemahaman yang mendalam tentang risiko, pemerintah dan masyarakat dapat mengalokasikan sumber daya secara efektif untuk mitigasi dan kesiapsiagaan. Analisis ini menjadi dasar untuk perencanaan tata ruang yang aman dan pembangunan infrastruktur yang tahan bencana.</p>', 'bannerAPK.png', '2025-12-12 14:32:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `banner`
--

CREATE TABLE `banner` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar_url` varchar(255) NOT NULL,
  `urutan` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `banner`
--

INSERT INTO `banner` (`id`, `judul`, `deskripsi`, `gambar_url`, `urutan`, `created_at`) VALUES
(1, 'Indonesia Viral!', 'Sumatra berduka, Ratusan warga kehilangan rumah', 'uploads/1765619617_banjir sumatra.jpg', 1, '2025-12-12 14:32:27'),
(2, 'Indonesia Viral!', 'Sumatra berduka, Ratusan warga kehilangan rumah', 'uploads/1765619617_banjir sumatra trending.jpg', 2, '2025-12-12 14:32:27'),
(3, 'Indonesia Viral!', 'Sumatra berduka, Ratusan warga kehilangan rumah', 'uploads/1765619617_Banjir Bandang 3.jpg', 3, '2025-12-12 14:32:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bencana`
--

CREATE TABLE `bencana` (
  `id` int(11) NOT NULL,
  `nama_bencana` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `deskripsi_umum` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bencana_antisipasi`
--

CREATE TABLE `bencana_antisipasi` (
  `id` int(11) NOT NULL,
  `id_bencana` int(11) NOT NULL,
  `deskripsi_antisipasi` text NOT NULL,
  `foto_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bencana_ciri`
--

CREATE TABLE `bencana_ciri` (
  `id` int(11) NOT NULL,
  `id_bencana` int(11) NOT NULL,
  `deskripsi_ciri` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bencana_ciri_foto`
--

CREATE TABLE `bencana_ciri_foto` (
  `id` int(11) NOT NULL,
  `id_ciri` int(11) NOT NULL,
  `foto_url` varchar(255) NOT NULL,
  `deskripsi_foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bencana_evaluasi`
--

CREATE TABLE `bencana_evaluasi` (
  `id` int(11) NOT NULL,
  `id_bencana` int(11) NOT NULL,
  `deskripsi_evaluasi` text NOT NULL,
  `foto_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi_singkat` text NOT NULL,
  `deskripsi_lengkap` text NOT NULL,
  `gambar_url` varchar(255) NOT NULL,
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `quotes`
--

CREATE TABLE `quotes` (
  `id` int(11) NOT NULL,
  `quote_text` text NOT NULL,
  `quote_author` varchar(255) NOT NULL,
  `gambar_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `quotes`
--

INSERT INTO `quotes` (`id`, `quote_text`, `quote_author`, `gambar_url`) VALUES
(1, 'Kesiapsiagaan adalah kunci untuk mengurangi dampak bencana alam. Edukasi dan pelatihan harus menjadi prioritas.', 'Ahli Bencana Alam', NULL),
(2, 'Tidak ada yang bisa menghentikan badai, tapi kita bisa belajar cara berlayar di dalamnya.', 'Penulis Terkenal', 'https://picsum.photos/seed/quote2/600/400.jpg'),
(3, 'Empati adalah cara paling mudah untuk membantu sesama', 'Yuma Eka', 'uploads/1765614164_banjir bandang (buat banner) 1.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saran`
--

CREATE TABLE `saran` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saran`
--

INSERT INTO `saran` (`id`, `nama`, `email`, `pesan`, `tanggal`) VALUES
(1, 'yuma eka', 'yumanarendra412@gmail.com', 'website apik cak', '2025-12-13 04:07:36'),
(2, 'yuma eka ', 'caksdkna@gmail.com', 'smn dabcdja,', '2025-12-13 04:08:02'),
(3, 'yuma eka', 'yumanarendra412@gmail.com', 'mmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm', '2025-12-13 04:10:20'),
(4, 'dona', 'dona@gmail.com', ',kndakldnejkcnmse jcknsjknc', '2025-12-13 04:19:53'),
(5, 'dona citra', 'dona@gmail.com', 'ajkcnjksbcjkbsmcbsncvjkws', '2025-12-13 04:51:51'),
(6, 'dona citra d', 'dona@gmail.com', 'msamxasmxklncjkneskcnliaecikawjcliwqalk', '2025-12-13 05:56:47'),
(7, 'yuma eka narendra', 'yuma@gmail.com', 'jcsdm chjdsmcbkjnckjnkjsvnhc', '2025-12-13 08:19:11'),
(8, 'obi', 'obi@gmail.com', 'sncjksdjkcnsdjk ckjsdnc', '2025-12-13 09:48:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tim`
--

CREATE TABLE `tim` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `peran` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar_url` varchar(255) NOT NULL,
  `instagram_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `ayo_peka`
--
ALTER TABLE `ayo_peka`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `bencana`
--
ALTER TABLE `bencana`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `bencana_antisipasi`
--
ALTER TABLE `bencana_antisipasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_bencana` (`id_bencana`);

--
-- Indeks untuk tabel `bencana_ciri`
--
ALTER TABLE `bencana_ciri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_bencana` (`id_bencana`);

--
-- Indeks untuk tabel `bencana_ciri_foto`
--
ALTER TABLE `bencana_ciri_foto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_ciri` (`id_ciri`);

--
-- Indeks untuk tabel `bencana_evaluasi`
--
ALTER TABLE `bencana_evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_bencana` (`id_bencana`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `quotes`
--
ALTER TABLE `quotes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `saran`
--
ALTER TABLE `saran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tim`
--
ALTER TABLE `tim`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `ayo_peka`
--
ALTER TABLE `ayo_peka`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `bencana`
--
ALTER TABLE `bencana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `bencana_antisipasi`
--
ALTER TABLE `bencana_antisipasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `bencana_ciri`
--
ALTER TABLE `bencana_ciri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `bencana_ciri_foto`
--
ALTER TABLE `bencana_ciri_foto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `bencana_evaluasi`
--
ALTER TABLE `bencana_evaluasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `quotes`
--
ALTER TABLE `quotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `saran`
--
ALTER TABLE `saran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tim`
--
ALTER TABLE `tim`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bencana_antisipasi`
--
ALTER TABLE `bencana_antisipasi`
  ADD CONSTRAINT `bencana_antisipasi_ibfk_1` FOREIGN KEY (`id_bencana`) REFERENCES `bencana` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bencana_ciri`
--
ALTER TABLE `bencana_ciri`
  ADD CONSTRAINT `bencana_ciri_ibfk_1` FOREIGN KEY (`id_bencana`) REFERENCES `bencana` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bencana_ciri_foto`
--
ALTER TABLE `bencana_ciri_foto`
  ADD CONSTRAINT `bencana_ciri_foto_ibfk_1` FOREIGN KEY (`id_ciri`) REFERENCES `bencana_ciri` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bencana_evaluasi`
--
ALTER TABLE `bencana_evaluasi`
  ADD CONSTRAINT `bencana_evaluasi_ibfk_1` FOREIGN KEY (`id_bencana`) REFERENCES `bencana` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
