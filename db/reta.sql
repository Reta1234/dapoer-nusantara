-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jan 2026 pada 05.45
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
-- Database: `reta`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `gambar`) VALUES
(1, 'Makanan', '6959e717551f3.jpg'),
(2, 'Minuman', 'minuman.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_pemesanan`
--

CREATE TABLE `laporan_pemesanan` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_pemesanan`
--

INSERT INTO `laporan_pemesanan` (`id`, `nama_produk`, `harga`, `tanggal`, `status`) VALUES
(1, 'Nasi Goreng USA', 45000, '2026-01-02 16:20:15', 'Menunggu'),
(2, 'Gulai Naga', 35000, '2026-01-02 16:25:18', 'Menunggu'),
(3, 'Papeda Ikan Kuah', 35000, '2026-01-04 08:48:29', 'Menunggu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `gambar` varchar(100) DEFAULT NULL,
  `kategori_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `deskripsi`, `harga`, `gambar`, `kategori_id`) VALUES
(5, 'Rendang', 'Khas Sumatera Barat, sangat populer di dalam & luar negeri', 45000, '1767501888_Gemini_Generated_Image_tx4442tx4442tx44.png', 1),
(6, 'Nasi Goreng', 'Mudah ditemui, favorit semua kalangan', 35000, '1767501840_Gemini_Generated_Image_orwfluorwfluorwf.png', 1),
(7, 'Sate Ayam', 'Disajikan dengan bumbu kacang atau kecap manis', 40000, '1767501815_Gemini_Generated_Image_9cj1a69cj1a69cj1.png', 1),
(8, 'Bakso', 'Digemari anak-anak hingga dewasa, lezat dan mengenyangkan', 30000, '1767501792_Gemini_Generated_Image_6wduls6wduls6wdu.png', 1),
(9, 'Gudeg', 'Ikonik dari Yogyakarta, makanan khas yang tak terlupakan', 38000, '1767501751_Gemini_Generated_Image_l0pa92l0pa92l0pa.png', 1),
(10, 'Gado-Gado', 'Sehat dan dikenal sebagai salad Indonesia, penuh nutrisi', 25000, '1767501726_Gemini_Generated_Image_h1724gh1724gh172.png', 1),
(11, 'Es Cendol', 'Segar dan manis, favorit saat cuaca panas', 15000, '1767501695_Gemini_Generated_Image_do26wdo26wdo26wd.png', 2),
(12, 'Es Teh Manis', 'Minuman paling umum dan digemari oleh semua kalangan', 12000, '1767501663_Gemini_Generated_Image_h3l3u4h3l3u4h3l3.png', 2),
(13, 'Kopi Tubruk', 'Kopi tradisional Indonesia, kaya rasa dan aroma', 20000, '1767501637_Gemini_Generated_Image_68k9gz68k9gz68k9.png', 2),
(14, 'Wedang Jahe', 'Menghangatkan tubuh dan menyegarkan', 14000, '1767501569_Gemini_Generated_Image_y4k41vy4k41vy4k4.png', 2),
(15, 'Es Campur', 'Segar dengan aneka isian, minuman penutup yang sempurna', 18000, '1767501537_Gemini_Generated_Image_ccf5dzccf5dzccf5.png', 2);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `laporan_pemesanan`
--
ALTER TABLE `laporan_pemesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `laporan_pemesanan`
--
ALTER TABLE `laporan_pemesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
