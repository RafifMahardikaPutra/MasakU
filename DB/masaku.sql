-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Jun 2026 pada 16.26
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
-- Database: `masaku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `likes`
--

CREATE TABLE `likes` (
  `id_like` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_post` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `likes`
--

INSERT INTO `likes` (`id_like`, `id_user`, `id_post`) VALUES
(12, 2, 4),
(13, 2, 5),
(18, 1, 6),
(21, 1, 7),
(22, 1, 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `posts`
--

CREATE TABLE `posts` (
  `id_post` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_makanan` varchar(100) DEFAULT NULL,
  `bahan_bahan` text DEFAULT NULL,
  `langkah_langkah` text DEFAULT NULL,
  `kategori` enum('Makanan Berat','Makanan Ringan','Minuman') NOT NULL,
  `foto` varchar(100) DEFAULT 'default.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `posts`
--

INSERT INTO `posts` (`id_post`, `id_user`, `nama_makanan`, `bahan_bahan`, `langkah_langkah`, `kategori`, `foto`, `created_at`) VALUES
(6, 2, 'Nasi Goreng', 'cihuy', 'cihuy', 'Makanan Berat', '1781173313_Nasi Goreng.webp', '2026-06-11 10:21:53'),
(7, 2, 'jujutsu', 'keroco', 'kisamaa', 'Makanan Berat', '838185224_jujutsu.webp', '2026-06-11 11:01:47'),
(9, 2, 'icikiwir', 'itu', 'begini', 'Makanan Ringan', '578651_1781185242.webp', '2026-06-11 13:40:42'),
(10, 1, 'es teler', 'es', 'teler', 'Minuman', '761353_1781185969.webp', '2026-06-11 13:52:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `simpan_resep`
--

CREATE TABLE `simpan_resep` (
  `id_simpan` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_post` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `simpan_resep`
--

INSERT INTO `simpan_resep` (`id_simpan`, `id_user`, `id_post`) VALUES
(46, 1, 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `photo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `name`, `photo`) VALUES
(1, 'joko', '$2y$10$rvmZVgiNBJgta6rN9mWaleOo3505AOTHyHXkAux9rRMVAVvHz0BWS', 'joko', 'default.png'),
(2, 'kuro', '$2y$10$mBSkj95AcTkZJ0nPQYBKn.T4wsS1c5Qb1JTiJ8pVaylDUApYoYQNq', 'kurohige', 'default.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id_like`);

--
-- Indeks untuk tabel `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id_post`);

--
-- Indeks untuk tabel `simpan_resep`
--
ALTER TABLE `simpan_resep`
  ADD PRIMARY KEY (`id_simpan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `likes`
--
ALTER TABLE `likes`
  MODIFY `id_like` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `posts`
--
ALTER TABLE `posts`
  MODIFY `id_post` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `simpan_resep`
--
ALTER TABLE `simpan_resep`
  MODIFY `id_simpan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
