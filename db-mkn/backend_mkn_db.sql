-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Sep 2025 pada 19.16
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `backend_mkn_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_barang`
--

CREATE TABLE `ms_barang` (
  `id` int(11) NOT NULL,
  `code_barang` varchar(100) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `lokasi_id` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ms_barang`
--

INSERT INTO `ms_barang` (`id`, `code_barang`, `nama_barang`, `sku`, `lokasi_id`, `status`, `flag`, `created_at`, `updated_at`, `harga`, `created_by`, `updated_by`) VALUES
(1, 'BR01', 'good day', '1233', 1, 1, 1, NULL, NULL, 7000, NULL, NULL),
(2, 'BR02', 'aqua', '32321', 2, 1, 1, NULL, NULL, 4000, NULL, NULL),
(3, 'BR03', 'test barang', 'test-sku', 1, 1, 0, NULL, '2025-09-20 05:10:16', 4500, NULL, 'admin'),
(4, 'BRG-115307', 'test barang', 'test-sku', 2, 1, 0, '2025-09-20 04:53:07', '2025-09-20 16:51:58', 4500, 'admin', 'admin'),
(5, 'BRG-234445', 'test barang1', 'test-sku', 2, 1, 1, '2025-09-20 16:44:45', NULL, 4500, 'admin', NULL),
(6, 'BRG-234805', 'testttingg111222', 'qwaa11', 11, 1, 1, '2025-09-20 16:48:05', '2025-09-20 16:50:21', 20000, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_barang_stok`
--

CREATE TABLE `ms_barang_stok` (
  `id` int(11) NOT NULL,
  `barang_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ms_barang_stok`
--

INSERT INTO `ms_barang_stok` (`id`, `barang_id`, `qty`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 1, 10, 1, 1, NULL, NULL, NULL, NULL),
(2, 2, 20, 1, 1, NULL, NULL, NULL, NULL),
(3, 3, 30, 1, 1, NULL, NULL, NULL, NULL),
(4, 1, 30, 1, 1, '2025-09-20 06:25:54', NULL, 'admin', NULL),
(5, 1, 30, 1, 1, '2025-09-21 03:42:26', NULL, 'admin', NULL),
(6, 6, 10, 1, 1, '2025-09-21 03:44:50', NULL, 'admin', NULL),
(7, 6, 40, 1, 1, '2025-09-21 03:44:58', NULL, 'admin', NULL),
(8, 5, 45, 1, 1, '2025-09-21 03:45:12', NULL, 'admin', NULL),
(9, 2, 60, 1, 1, '2025-09-21 14:18:24', NULL, 'admin', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_lokasi_rak`
--

CREATE TABLE `ms_lokasi_rak` (
  `id` int(11) NOT NULL,
  `code_lokasi` varchar(100) DEFAULT NULL,
  `nama_lokasi` varchar(100) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ms_lokasi_rak`
--

INSERT INTO `ms_lokasi_rak` (`id`, `code_lokasi`, `nama_lokasi`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 'AB01', 'RAK 1', 1, 1, NULL, '2025-09-21 14:15:27', NULL, 'admin'),
(2, 'AB02', 'RAK 2', 1, 1, NULL, NULL, NULL, NULL),
(3, 'LOC-110914', 'RAkkkk', NULL, 0, '2025-09-20 04:09:14', '2025-09-20 04:21:55', NULL, 'admin'),
(4, 'LOC-110953', 'RAK 3', NULL, NULL, '2025-09-20 04:09:53', NULL, 'admin', NULL),
(5, 'LOC-111117', 'RAK 3', NULL, NULL, '2025-09-20 04:11:17', NULL, 'admin', NULL),
(6, 'LOC-222233', 'RAK 3', NULL, NULL, '2025-09-20 15:22:33', NULL, 'admin', NULL),
(7, 'LOC-222506', 'RAK 4', NULL, NULL, '2025-09-20 15:25:06', NULL, 'admin', NULL),
(8, 'LOC-222532', 'tesrrr', NULL, NULL, '2025-09-20 15:25:32', NULL, 'admin', NULL),
(9, 'LOC-222605', 'awsssss', NULL, NULL, '2025-09-20 15:26:05', NULL, 'admin', NULL),
(10, 'LOC-222632', 'RAK 56', NULL, NULL, '2025-09-20 15:26:32', NULL, 'admin', NULL),
(11, 'LOC-222737', 'RAK 3', 1, 1, '2025-09-20 15:27:37', '2025-09-21 14:15:37', 'admin', 'admin'),
(12, 'LOC-223326', 'trerrfa11saa', 1, 0, '2025-09-20 15:33:26', '2025-09-20 15:37:05', 'admin', 'admin'),
(13, 'LOC-224411', 'RAK 4', 1, 1, '2025-09-20 15:44:11', '2025-09-21 14:15:47', 'admin', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_module`
--

CREATE TABLE `ms_module` (
  `id` int(11) NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `module_name` varchar(100) NOT NULL,
  `module_url` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_module_link`
--

CREATE TABLE `ms_module_link` (
  `id` int(11) NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `order` int(11) NOT NULL,
  `is_parent` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_role`
--

CREATE TABLE `ms_role` (
  `id` int(11) NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `role` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ms_role`
--

INSERT INTO `ms_role` (`id`, `create_user`, `created_date`, `update_user`, `updated_date`, `role`) VALUES
(1, 1, '2025-09-20 00:46:22', NULL, NULL, 'ADMIN'),
(2, 1, '2025-09-20 00:46:55', NULL, NULL, 'CUSTOMER');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_user`
--

CREATE TABLE `ms_user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` longtext NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `status` int(11) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `image_kurir` varchar(100) DEFAULT NULL,
  `forget_code` varchar(10) DEFAULT NULL,
  `forget_date` datetime DEFAULT NULL,
  `tenant_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ms_user`
--

INSERT INTO `ms_user` (`id`, `name`, `role`, `email`, `password`, `create_user`, `created_date`, `update_user`, `updated_date`, `status`, `token`, `image_kurir`, `forget_code`, `forget_date`, `tenant_id`) VALUES
(1, 'admin', 'ADMIN', 'admin@mail.com', 'f18b479e973746066ba7a0bec85181a3', 1, '2025-02-27 03:16:50', NULL, NULL, 1, 'igM24kS7bE3ldRpm', NULL, NULL, NULL, 1),
(2, 'staff', 'STAFF', 'bungsu@mail.com', 'f18b479e973746066ba7a0bec85181a3', 2, '2025-03-07 08:24:17', NULL, NULL, 1, 'sEgeDsZpMRIPma6E', NULL, NULL, NULL, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `trx_detail`
--

CREATE TABLE `trx_detail` (
  `id` int(11) NOT NULL,
  `header_id` int(11) DEFAULT NULL,
  `barang_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `trx_detail`
--

INSERT INTO `trx_detail` (`id`, `header_id`, `barang_id`, `qty`, `harga`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 1, 1, 3, 4000, 1, 1, NULL, NULL, NULL, NULL),
(3, 3, 4, 2, 50000, 1, 1, '2025-09-21 04:13:35', NULL, 'admin', NULL),
(4, 3, 2, 1, 100000, 1, 1, '2025-09-21 04:13:35', NULL, 'admin', NULL),
(5, 4, 5, 2, 50000, 1, 1, '2025-09-21 04:16:49', NULL, 'admin', NULL),
(6, 4, 2, 1, 100000, 1, 1, '2025-09-21 04:16:49', NULL, 'admin', NULL),
(7, 5, 6, 2, 20000, 1, 1, '2025-09-21 04:21:08', NULL, 'admin', NULL),
(8, 5, 2, 3, 4000, 1, 1, '2025-09-21 04:21:08', NULL, 'admin', NULL),
(9, 6, 6, 12, 20000, 1, 1, '2025-09-21 09:15:28', NULL, 'admin', NULL),
(10, 7, 6, 4, 20000, 1, 1, '2025-09-21 14:19:59', NULL, 'admin', NULL),
(11, 7, 2, 5, 4000, 1, 1, '2025-09-21 14:19:59', NULL, 'admin', NULL),
(12, 7, 1, 5, 7000, 1, 1, '2025-09-21 14:19:59', NULL, 'admin', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `trx_header`
--

CREATE TABLE `trx_header` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `code_trx` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `trx_header`
--

INSERT INTO `trx_header` (`id`, `user_id`, `code_trx`, `tanggal`, `total_harga`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 2, 'TRX001', '2025-03-14', 40000, 1, 1, NULL, NULL, NULL, NULL),
(2, 1, 'TRX-20250921111238', '2025-09-21', 200000, 0, 1, '2025-09-21 04:12:38', NULL, 'admin', NULL),
(3, 1, 'TRX-20250921111335', '2025-09-21', 200000, 0, 1, '2025-09-21 04:13:35', NULL, 'admin', NULL),
(4, 1, 'TRX-20250921111649', '2025-09-21', 200000, 0, 1, '2025-09-21 04:16:49', NULL, 'admin', NULL),
(5, 2, 'TRX-20250921112108', '2025-09-21', 52000, 0, 1, '2025-09-21 04:21:08', NULL, 'admin', NULL),
(6, 1, 'TRX-20250921161528', '2025-09-21', 240000, 0, 1, '2025-09-21 09:15:28', NULL, 'admin', NULL),
(7, 1, 'TRX-20250921211959', '2025-09-21', 135000, 0, 1, '2025-09-21 14:19:59', NULL, 'admin', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `ms_barang`
--
ALTER TABLE `ms_barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ms_barang_FK` (`lokasi_id`);

--
-- Indeks untuk tabel `ms_barang_stok`
--
ALTER TABLE `ms_barang_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ms_barang_stok_FK` (`barang_id`);

--
-- Indeks untuk tabel `ms_lokasi_rak`
--
ALTER TABLE `ms_lokasi_rak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_module`
--
ALTER TABLE `ms_module`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_module_link`
--
ALTER TABLE `ms_module_link`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ms_module_link_FK` (`role_id`) USING BTREE,
  ADD KEY `ms_module_link_FK_1` (`module_id`) USING BTREE;

--
-- Indeks untuk tabel `ms_role`
--
ALTER TABLE `ms_role`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_user`
--
ALTER TABLE `ms_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ms_user_FK` (`tenant_id`) USING BTREE;

--
-- Indeks untuk tabel `trx_detail`
--
ALTER TABLE `trx_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trx_detail_FK` (`barang_id`),
  ADD KEY `trx_detail_FK_1` (`header_id`);

--
-- Indeks untuk tabel `trx_header`
--
ALTER TABLE `trx_header`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trx_header_FK` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `ms_barang`
--
ALTER TABLE `ms_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `ms_barang_stok`
--
ALTER TABLE `ms_barang_stok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `ms_lokasi_rak`
--
ALTER TABLE `ms_lokasi_rak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `ms_module`
--
ALTER TABLE `ms_module`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ms_module_link`
--
ALTER TABLE `ms_module_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ms_role`
--
ALTER TABLE `ms_role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `ms_user`
--
ALTER TABLE `ms_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `trx_detail`
--
ALTER TABLE `trx_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `trx_header`
--
ALTER TABLE `trx_header`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `ms_barang`
--
ALTER TABLE `ms_barang`
  ADD CONSTRAINT `ms_barang_FK` FOREIGN KEY (`lokasi_id`) REFERENCES `ms_lokasi_rak` (`id`);

--
-- Ketidakleluasaan untuk tabel `ms_barang_stok`
--
ALTER TABLE `ms_barang_stok`
  ADD CONSTRAINT `ms_barang_stok_FK` FOREIGN KEY (`barang_id`) REFERENCES `ms_barang` (`id`);

--
-- Ketidakleluasaan untuk tabel `trx_detail`
--
ALTER TABLE `trx_detail`
  ADD CONSTRAINT `trx_detail_FK` FOREIGN KEY (`barang_id`) REFERENCES `ms_barang` (`id`),
  ADD CONSTRAINT `trx_detail_FK_1` FOREIGN KEY (`header_id`) REFERENCES `trx_header` (`id`);

--
-- Ketidakleluasaan untuk tabel `trx_header`
--
ALTER TABLE `trx_header`
  ADD CONSTRAINT `trx_header_FK` FOREIGN KEY (`user_id`) REFERENCES `ms_user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
