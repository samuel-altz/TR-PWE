-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 10, 2026 at 01:39 PM
-- Server version: 13.0.2-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `camping`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `peran` enum('utama','admin') NOT NULL DEFAULT 'admin',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `terakhir_masuk` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `username`, `nama`, `password_hash`, `peran`, `aktif`, `dibuat_pada`, `terakhir_masuk`) VALUES
(1, 'admin', 'Administrator', '$2y$10$2OF3RDNWUWQlgbeqzshVuu2s.h8pkbullFAPNyqnHbOvuv0mXkmGm', 'utama', 1, '2026-12-10 08:53:44', '2026-12-10 20:37:46'),
(3, 'budisantoso', 'budisantoso', '$2y$12$31RAh8XqZKoHVyYDkKTDwuO3dGPyYAwq/cLXyfnh6rgKD3kIbM.lm', 'admin', 1, '2026-12-10 11:09:25', '2026-12-10 19:56:57');

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `id_penyewa` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_identitas` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id_penyewa`, `nama`, `no_telp`, `alamat`, `no_identitas`) VALUES
(1, 'Raka Pratama', '081234567801', 'Jl. Diponegoro No. 12, Salatiga', '3373010101000001'),
(2, 'Sinta Dewi', '081234567802', 'Jl. Kartini No. 5, Ambarawa', '3373010101000002'),
(3, 'Bagas Setiawan', '081234567803', 'Dusun Kenteng RT 02 RW 01, Getasan', '3373010101000003'),
(4, 'Maya Lestari', '081234567804', 'Jl. Osamaliki No. 21, Salatiga', '3373010101000004'),
(5, 'Dimas Wicaksono', '081234567805', 'Perumahan Tegalrejo Blok C-7, Salatiga', '3373010101000005'),
(6, 'Putri Anggraini', '081234567806', 'Jl. Jenderal Sudirman No. 88, Tuntang', '3373010101000006');

-- --------------------------------------------------------

--
-- Table structure for table `peralatan`
--

CREATE TABLE `peralatan` (
  `id_alat` int(10) UNSIGNED NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `stok_total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `stok_tersedia` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `harga_per_hari` decimal(10,2) NOT NULL,
  `gambar` varchar(100) DEFAULT NULL
) ;

--
-- Dumping data for table `peralatan`
--

INSERT INTO `peralatan` (`id_alat`, `nama_alat`, `kategori`, `stok_total`, `stok_tersedia`, `harga_per_hari`, `gambar`) VALUES
(1, 'Tenda Dome 4 Orang', 'Tenda', 6, 5, 60000.00, '1.jpg'),
(2, 'Tenda Dome 2 Orang', 'Tenda', 8, 8, 40000.00, '2.jpg'),
(3, 'Sleeping Bag', 'Perlengkapan Tidur', 12, 10, 15000.00, '3.jpg'),
(4, 'Matras Gulung', 'Perlengkapan Tidur', 15, 15, 8000.00, '4.jpg'),
(5, 'Kompor Portable', 'Masak', 7, 7, 12000.00, '5.jpg'),
(6, 'Nesting Cooking Set', 'Masak', 6, 6, 15000.00, '6.jpg'),
(7, 'Carrier 60L', 'Tas', 5, 3, 35000.00, '7.jpg'),
(8, 'Headlamp', 'Penerangan', 10, 7, 10000.00, '8.jpg'),
(9, 'Kursi Lipat', 'Perlengkapan Santai', 9, 9, 10000.00, '9.jpg'),
(10, 'Lampu Tenda LED', 'Penerangan', 10, 6, 12000.00, '10.jpg'),
(11, 'Matras Lipat', 'Perlengkapan Tidur', 10, 10, 20000.00, '11.jpg'),
(12, 'Tenda Dome 6 Orang', 'Tenda', 10, 10, 20000.00, '12.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_aktivitas`
--

CREATE TABLE `riwayat_aktivitas` (
  `id_riwayat` bigint(20) UNSIGNED NOT NULL,
  `id_pengguna` int(10) UNSIGNED DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `modul` varchar(30) NOT NULL,
  `aksi` varchar(30) NOT NULL,
  `keterangan` varchar(500) NOT NULL,
  `id_target` int(10) UNSIGNED DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `waktu` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_aktivitas`
--

INSERT INTO `riwayat_aktivitas` (`id_riwayat`, `id_pengguna`, `username`, `modul`, `aksi`, `keterangan`, `id_target`, `ip`, `waktu`) VALUES
(1, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 08:53:51'),
(2, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 09:08:52'),
(3, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 09:12:07'),
(4, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 09:46:29'),
(5, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 09:52:50'),
(6, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 10:04:24'),
(7, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 10:04:54'),
(8, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 10:31:19'),
(9, 1, 'admin', 'auth', 'gagal_masuk', 'Percobaan masuk gagal (password atau username salah)', NULL, '127.0.0.1', '2026-12-10 10:31:47'),
(10, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 10:31:55'),
(11, 1, 'admin', 'transaksi', 'ubah', 'Mengubah sewa #7 Lampu Tenda LED x4 oleh Putri Anggraini: tanpa perubahan data', 7, '127.0.0.1', '2026-12-10 10:32:44'),
(12, 1, 'admin', 'transaksi', 'ubah', 'Mengubah sewa #7 Lampu Tenda LED x4 oleh Putri Anggraini: tanpa perubahan data', 7, '127.0.0.1', '2026-12-10 10:33:37'),
(13, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 10:35:07'),
(14, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 10:35:28'),
(15, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 10:42:36'),
(16, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 10:44:44'),
(17, 1, 'admin', 'penyewa', 'ubah', 'Mengubah penyewa \"Bagas Setiawan\": tanpa perubahan data', 3, '127.0.0.1', '2026-12-10 10:46:17'),
(18, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 10:47:20'),
(19, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 10:47:51'),
(20, 1, 'admin', 'admin', 'tambah', 'Menambah admin \"budisantoso\" (budisantoso) sebagai Admin', 3, '127.0.0.1', '2026-12-10 11:09:25'),
(21, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 11:36:27'),
(22, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 11:36:38'),
(23, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 11:39:18'),
(24, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 11:48:35'),
(25, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 11:57:19'),
(26, 3, 'budisantoso', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 11:57:33'),
(27, 3, 'budisantoso', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 11:57:48'),
(28, 1, 'admin', 'auth', 'gagal_masuk', 'Percobaan masuk gagal (password atau username salah)', NULL, '127.0.0.1', '2026-12-10 12:04:02'),
(29, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 12:04:09'),
(30, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 12:05:16'),
(31, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 14:19:16'),
(32, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 14:19:44'),
(33, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 14:41:23'),
(34, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 14:56:13'),
(35, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 15:07:51'),
(36, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 15:07:51'),
(37, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 15:10:54'),
(38, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 15:17:44'),
(39, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 15:19:48'),
(40, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 15:36:00'),
(41, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Lampu Tenda LED\": Stok total: 4 → 10', 10, '127.0.0.1', '2026-12-10 15:36:24'),
(42, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 15:36:41'),
(43, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 15:45:59'),
(44, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 15:48:06'),
(45, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '::1', '2026-12-10 19:40:55'),
(46, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '::1', '2026-12-10 19:43:03'),
(47, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 19:49:46'),
(48, 1, 'admin', 'transaksi', 'tambah', 'Mencatat sewa #0 (2026-12-12 s/d 2026-12-13)', 0, '127.0.0.1', '2026-12-10 19:51:51'),
(49, 1, 'admin', 'transaksi', 'kembalikan', 'Menerima pengembalian sewa #8 Kompor Portable x1 oleh Bagas Setiawan, tanpa denda', 8, '127.0.0.1', '2026-12-10 19:53:07'),
(50, 1, 'admin', 'transaksi', 'tambah', 'Mencatat sewa #0 (2026-12-08 s/d 2026-12-09)', 0, '127.0.0.1', '2026-12-10 19:53:48'),
(51, 1, 'admin', 'transaksi', 'kembalikan', 'Menerima pengembalian sewa #9 Kompor Portable x1 oleh Bagas Setiawan, denda Rp 6.000', 9, '127.0.0.1', '2026-12-10 19:53:54'),
(52, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 19:56:47'),
(53, 3, 'budisantoso', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 19:56:57'),
(54, 3, 'budisantoso', 'peralatan', 'tambah', 'Menambah alat \"Matras Lipat\" (Perlengkapan Tidur, stok 10, Rp 20.000/hari)', NULL, '127.0.0.1', '2026-12-10 19:58:46'),
(55, 3, 'budisantoso', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 19:58:51'),
(56, 1, 'admin', 'auth', 'gagal_masuk', 'Percobaan masuk gagal (password atau username salah)', NULL, '127.0.0.1', '2026-12-10 20:02:17'),
(57, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:02:22'),
(58, 1, 'admin', 'peralatan', 'tambah', 'Menambah alat \"Tenda Dome 6 Orang\" (Tenda, stok 10, Rp 200.000/hari)', NULL, '127.0.0.1', '2026-12-10 20:12:13'),
(59, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:12:20'),
(60, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:15:20'),
(61, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:15:43'),
(62, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:15:48'),
(63, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:16:18'),
(64, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:16:35'),
(65, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:16:37'),
(66, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:21:28'),
(67, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:21:41'),
(68, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:21:44'),
(69, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:24:29'),
(70, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:24:42'),
(71, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:24:45'),
(72, 1, 'admin', 'auth', 'gagal_masuk', 'Percobaan masuk gagal (password atau username salah)', NULL, '127.0.0.1', '2026-12-10 20:25:27'),
(73, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:25:33'),
(74, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": Harga/hari: Rp 200.000 → Rp 20.000', 12, '127.0.0.1', '2026-12-10 20:25:48'),
(75, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:25:50'),
(76, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:28:41'),
(77, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:28:53'),
(78, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:28:55'),
(79, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:29:35'),
(80, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:30:02'),
(81, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:30:04'),
(82, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:31:25'),
(83, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:31:37'),
(84, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:31:38'),
(85, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:36:00'),
(86, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Tenda Dome 6 Orang\": tanpa perubahan data', 12, '127.0.0.1', '2026-12-10 20:37:04'),
(87, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:37:06'),
(88, 1, 'admin', 'auth', 'masuk', 'Masuk ke aplikasi', NULL, '127.0.0.1', '2026-12-10 20:37:46'),
(89, 1, 'admin', 'peralatan', 'ubah', 'Mengubah alat \"Matras Lipat\": tanpa perubahan data', 11, '127.0.0.1', '2026-12-10 20:38:02'),
(90, 1, 'admin', 'auth', 'keluar', 'Keluar dari aplikasi', NULL, '127.0.0.1', '2026-12-10 20:38:04');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_sewa`
--

CREATE TABLE `transaksi_sewa` (
  `id_transaksi` int(10) UNSIGNED NOT NULL,
  `id_alat` int(10) UNSIGNED NOT NULL,
  `id_penyewa` int(10) UNSIGNED NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `tgl_sewa` date NOT NULL,
  `tgl_kembali_rencana` date NOT NULL,
  `tgl_kembali_aktual` date DEFAULT NULL,
  `total_biaya` decimal(12,2) NOT NULL DEFAULT 0.00,
  `denda` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('disewa','dikembalikan') NOT NULL DEFAULT 'disewa'
) ;

--
-- Dumping data for table `transaksi_sewa`
--

INSERT INTO `transaksi_sewa` (`id_transaksi`, `id_alat`, `id_penyewa`, `jumlah`, `tgl_sewa`, `tgl_kembali_rencana`, `tgl_kembali_aktual`, `total_biaya`, `denda`, `status`) VALUES
(1, 1, 1, 1, '2026-12-04', '2026-12-08', NULL, 240000.00, 0.00, 'disewa'),
(2, 3, 2, 2, '2026-12-09', '2026-12-12', NULL, 90000.00, 0.00, 'disewa'),
(3, 7, 3, 2, '2026-12-10', '2026-12-13', NULL, 210000.00, 0.00, 'disewa'),
(4, 2, 4, 1, '2026-11-30', '2026-12-03', '2026-12-03', 120000.00, 0.00, 'dikembalikan'),
(5, 5, 1, 1, '2026-11-28', '2026-12-01', '2026-12-03', 36000.00, 12000.00, 'dikembalikan'),
(6, 8, 5, 3, '2026-12-06', '2026-12-10', NULL, 120000.00, 0.00, 'disewa'),
(7, 10, 6, 4, '2026-12-08', '2026-12-11', NULL, 144000.00, 0.00, 'disewa'),
(8, 5, 3, 1, '2026-12-12', '2026-12-13', '2026-12-10', 12000.00, 0.00, 'dikembalikan'),
(9, 5, 3, 1, '2026-12-08', '2026-12-09', '2026-12-10', 12000.00, 6000.00, 'dikembalikan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `uq_username` (`username`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id_penyewa`),
  ADD UNIQUE KEY `uq_no_identitas` (`no_identitas`);

--
-- Indexes for table `peralatan`
--
ALTER TABLE `peralatan`
  ADD PRIMARY KEY (`id_alat`);

--
-- Indexes for table `riwayat_aktivitas`
--
ALTER TABLE `riwayat_aktivitas`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `idx_riwayat_waktu` (`waktu`),
  ADD KEY `idx_riwayat_pengguna` (`id_pengguna`),
  ADD KEY `idx_riwayat_modul` (`modul`);

--
-- Indexes for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `idx_transaksi_alat` (`id_alat`),
  ADD KEY `idx_transaksi_penyewa` (`id_penyewa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id_penyewa` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `peralatan`
--
ALTER TABLE `peralatan`
  MODIFY `id_alat` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_aktivitas`
--
ALTER TABLE `riwayat_aktivitas`
  MODIFY `id_riwayat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  MODIFY `id_transaksi` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `riwayat_aktivitas`
--
ALTER TABLE `riwayat_aktivitas`
  ADD CONSTRAINT `fk_riwayat_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  ADD CONSTRAINT `fk_transaksi_alat` FOREIGN KEY (`id_alat`) REFERENCES `peralatan` (`id_alat`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_penyewa` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id_penyewa`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
