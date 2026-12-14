-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 03:23 AM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_lavera`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id_admin` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id_admin`, `id_user`, `foto_profil`) VALUES
(1, 8, 'admin_8_1779623851.jpeg'),
(2, 12, NULL),
(3, 1, 'admin_1_1780364512.jpeg'),
(4, 13, NULL),
(5, 14, NULL),
(6, 16, NULL),
(7, 19, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_custom`
--

CREATE TABLE `tbl_custom` (
  `id_custom` int(11) NOT NULL,
  `kategori_custom` varchar(100) NOT NULL,
  `deskripsi_referensi` text NOT NULL,
  `gambar_referensi` varchar(255) NOT NULL,
  `gambar_bahan` varchar(255) NOT NULL,
  `status_custom` enum('aktif','nonaktif','','') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_custom`
--

INSERT INTO `tbl_custom` (`id_custom`, `kategori_custom`, `deskripsi_referensi`, `gambar_referensi`, `gambar_bahan`, `status_custom`, `created_at`) VALUES
(1, 'Custom Family Uniform', 'Wujudkan pakaian keluarga yang serasi, sopan, nyaman, dan elegan untuk berbagai momen spesial.', 'gambar_referensi_1780390896.png', 'gambar_bahan_1780390896.png', 'aktif', '2026-06-02 16:01:36'),
(2, 'Custom Formal Wear', 'Desain pakaian formal sesuai kebutuhan kantor, perusahaan, maupun acara profesional dengan sentuhan modern.', 'gambar_referensi_1780391141.png', 'gambar_bahan_1780395297.png', 'aktif', '2026-06-02 16:05:41'),
(3, 'Custom Occasion Wear', 'Wujudkan outfit spesial dengan desain elegan, detail eksklusif, dan sentuhan personal untuk setiap momen berharga.', 'gambar_referensi_1780391225.png', 'gambar_bahan_1780391225.png', 'aktif', '2026-06-02 16:07:05'),
(4, 'Custom Casual Wear', 'Buat outfit casual custom yang nyaman, stylish, dan cocok untuk komunitas, kampus, brand, maupun kebutuhan seragam santai.', 'gambar_referensi_1780391339.png', 'gambar_bahan_1780391339.png', 'aktif', '2026-06-02 16:08:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `id_customer` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `alamat` text,
  `foto_profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`id_customer`, `id_user`, `alamat`, `foto_profil`) VALUES
(1, 1, 'Pondok Sukatani Permai Blok A1 No 19', 'profile_1779351436.jpg'),
(2, 2, 'Sumur Pacing', 'profile_1779350113.jpeg'),
(3, 3, 'Perumahan Royal Rajeg', 'profile_1779621960.jpg'),
(4, 4, 'Kampung Kontrakan Curug', NULL),
(5, 5, 'Pondok Sukatani Permai\r\n', NULL),
(6, 6, 'Los Angeles', NULL),
(7, 7, 'JL ARIA SANTIKA GG SAMAUN RT 03 RW 03 SUMUR PACING KARAWACI KOTA TANGERANG BANTEN', NULL),
(8, 9, 'Seoul, Korea', 'profile_1779440562.jpg'),
(9, 10, 'Bumi Serpong Damai', NULL),
(10, 15, 'jalan\"', NULL),
(11, 17, 'Kota Tangeran Jl Panongan', NULL),
(12, 18, 'Pondok Sukatani Permai Blok E5 No 9', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_detail_keranjang`
--

CREATE TABLE `tbl_detail_keranjang` (
  `id_detail_keranjang` int(11) NOT NULL,
  `id_keranjang` int(11) NOT NULL,
  `id_pakaian_jadi` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_detail_pesanan`
--

CREATE TABLE `tbl_detail_pesanan` (
  `id_detail_pesanan` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_pakaian_jadi` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT '1',
  `harga` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_detail_pesanan`
--

INSERT INTO `tbl_detail_pesanan` (`id_detail_pesanan`, `id_pesanan`, `id_pakaian_jadi`, `jumlah`, `harga`, `subtotal`) VALUES
(3, 3, 15, 1, '101250.00', '101250.00'),
(4, 5, 14, 1, '89000.00', '89000.00'),
(5, 6, 12, 1, '550000.00', '550000.00'),
(6, 7, 16, 1, '215000.00', '215000.00'),
(7, 7, 14, 1, '89000.00', '89000.00'),
(8, 8, 15, 1, '101250.00', '101250.00'),
(9, 8, 13, 1, '890000.00', '890000.00'),
(10, 9, 7, 2, '275000.00', '550000.00'),
(11, 11, 19, 5, '95000.00', '475000.00'),
(12, 12, 8, 2, '275000.00', '550000.00'),
(13, 14, 7, 1, '275000.00', '275000.00'),
(14, 15, 17, 1, '635000.00', '635000.00'),
(15, 16, 17, 1, '635000.00', '635000.00'),
(16, 18, 17, 2, '635000.00', '1270000.00'),
(17, 18, 12, 1, '550000.00', '550000.00'),
(18, 18, 15, 1, '101250.00', '101250.00'),
(19, 18, 16, 1, '197800.00', '197800.00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kasir`
--

CREATE TABLE `tbl_kasir` (
  `id_kasir` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_kasir`
--

INSERT INTO `tbl_kasir` (`id_kasir`, `id_user`, `foto_profil`) VALUES
(1, 11, NULL),
(2, 20, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_keranjang`
--

CREATE TABLE `tbl_keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_customer` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_keranjang`
--

INSERT INTO `tbl_keranjang` (`id_keranjang`, `id_customer`, `created_at`, `update_at`) VALUES
(19, 2, '2026-12-13 15:08:45', '2026-12-13 20:07:17');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notifikasi`
--

CREATE TABLE `tbl_notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_pembayaran` int(11) DEFAULT NULL,
  `id_request` int(11) DEFAULT NULL,
  `target_role` enum('customer','admin','kasir') NOT NULL,
  `jenis_notifikasi` enum('konfirmasi_request','pembayaran_berhasil','bukti_pembayaran','pesanan_dikirim','pesanan_selesai','request_custom','request_disetujui','request_ditolak','pesanan_baru','pembayaran_tunai','pembayaran_ditolak','tagihan_pelunasan','pesanan_diproses','pesanan_siap_diambil','pesanan_diterima') NOT NULL,
  `judul_notifikasi` varchar(100) NOT NULL,
  `pesan_notifikasi` text NOT NULL,
  `status_baca` enum('belum_dibaca','dibaca') DEFAULT 'belum_dibaca',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_notifikasi`
--

INSERT INTO `tbl_notifikasi` (`id_notifikasi`, `id_user`, `id_pesanan`, `id_pembayaran`, `id_request`, `target_role`, `jenis_notifikasi`, `judul_notifikasi`, `pesan_notifikasi`, `status_baca`, `created_at`) VALUES
(3, 1, 3, 1, NULL, 'customer', 'bukti_pembayaran', 'Konfirmasi Pembayaran Baru', 'Naura Nur Azizah telah mengupload bukti pembayaran untuk pesanan PSN-20260605105929.', 'belum_dibaca', '2026-06-06 12:52:20'),
(6, NULL, NULL, NULL, 4, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Casual Wear.', 'belum_dibaca', '2026-06-07 19:53:20'),
(7, 2, NULL, NULL, 4, 'customer', 'konfirmasi_request', 'Konfirmasi Request Custom', 'Request custom untuk kategori Custom Casual Wear telah dikonfirmasi admin dengan status Disetujui. Silakan cek detail request custom kamu.', 'belum_dibaca', '2026-06-07 19:56:06'),
(8, NULL, 5, NULL, NULL, 'kasir', '', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim telah mengupload bukti pembayaran untuk pesanan PSN-20260607175310.', 'belum_dibaca', '2026-06-07 22:53:37'),
(9, 2, 5, 3, NULL, 'customer', '', 'Pembayaran Ditolak', 'Bukti pembayaran untuk pesanan PSN-20260607175310 tidak dapat diverifikasi. Silakan upload ulang bukti pembayaran.', 'dibaca', '2026-06-07 23:21:13'),
(10, 2, 6, 4, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran untuk pesanan PSN-20260607183033 telah berhasil diverifikasi oleh kasir. Kwitansi pembayaran sudah tersedia dan dapat dicetak.', 'belum_dibaca', '2026-06-07 23:31:54'),
(11, NULL, 4, 2, 4, 'kasir', '', 'Pembayaran Uang Muka Baru', 'Mahesa Ibrahim telah melakukan pembayaran uang muka untuk pesanan PSN-CUS-20260607145606', 'belum_dibaca', '2026-06-08 00:47:23'),
(12, 2, 4, 2, 4, 'customer', '', 'Pembayaran Uang Muka Berhasil', 'Pembayaran uang muka untuk pesanan PSN-CUS-20260607145606 telah diverifikasi. Silakan lanjutkan pembayaran pelunasan.', 'belum_dibaca', '2026-06-08 00:48:37'),
(13, NULL, 4, 5, 4, 'kasir', '', 'Pembayaran Pelunasan Baru', 'Mahesa Ibrahim telah melakukan pembayaran pelunasan untuk pesanan PSN-CUS-20260607145606', 'belum_dibaca', '2026-06-08 00:49:38'),
(14, 2, 5, 3, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran untuk pesanan PSN-20260607175310 telah berhasil diverifikasi oleh kasir. Kwitansi pembayaran sudah tersedia dan dapat dicetak.', 'dibaca', '2026-06-08 00:52:36'),
(15, 2, 4, 5, 4, 'customer', '', 'Pelunasan Custom Berhasil', 'Pembayaran pelunasan untuk pesanan PSN-CUS-20260607145606 telah berhasil diverifikasi. Kwitansi sudah dapat dicetak.', 'dibaca', '2026-06-08 01:05:44'),
(16, NULL, 9, NULL, NULL, 'kasir', '', 'Konfirmasi Pembayaran Baru', 'Naura Nur Azizah telah mengupload bukti pembayaran untuk pesanan PSN-20260608075035.', 'belum_dibaca', '2026-06-08 12:50:59'),
(17, 1, 9, 8, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran untuk pesanan PSN-20260608075035 telah berhasil diverifikasi oleh kasir. Kwitansi pembayaran sudah tersedia dan dapat dicetak.', 'belum_dibaca', '2026-06-08 12:52:10'),
(18, NULL, NULL, NULL, 5, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Naura Nur Azizah mengirim request custom untuk kategori Custom Occasion Wear.', 'belum_dibaca', '2026-06-08 13:01:13'),
(19, NULL, NULL, NULL, 6, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Naura Nur Azizah mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-06-08 13:03:41'),
(20, NULL, NULL, NULL, 7, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Naura Nur Azizah mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-06-08 13:30:49'),
(21, NULL, NULL, NULL, 8, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Naura Nur Azizah mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-06-08 13:34:04'),
(22, NULL, NULL, NULL, 9, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Naura Nur Azizah mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-06-08 13:39:50'),
(23, NULL, NULL, NULL, 10, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-06-08 13:41:01'),
(24, 2, NULL, NULL, 10, 'customer', 'konfirmasi_request', 'Konfirmasi Request Custom', 'Request custom untuk kategori Custom Formal Wear telah dikonfirmasi admin dengan status Disetujui. Silakan cek detail request custom kamu.', 'dibaca', '2026-06-08 13:49:16'),
(25, NULL, 10, 9, 10, 'kasir', '', 'Pembayaran Uang Muka Baru', 'Mahesa Ibrahim telah melakukan pembayaran uang muka untuk pesanan PSN-CUS-20260608084916', 'belum_dibaca', '2026-06-08 13:58:44'),
(26, 2, 10, 9, 10, 'customer', '', 'Pembayaran Uang Muka Berhasil', 'Pembayaran uang muka untuk pesanan PSN-CUS-20260608084916 telah diverifikasi. Silakan lanjutkan pembayaran pelunasan.', 'dibaca', '2026-06-08 13:59:43'),
(27, NULL, 10, 10, 10, 'kasir', '', 'Pembayaran Pelunasan Baru', 'Mahesa Ibrahim telah melakukan pembayaran pelunasan untuk pesanan PSN-CUS-20260608084916', 'belum_dibaca', '2026-06-08 14:00:39'),
(28, 2, 10, 10, 10, 'customer', '', 'Pelunasan Custom Berhasil', 'Pembayaran pelunasan untuk pesanan PSN-CUS-20260608084916 telah berhasil diverifikasi. Kwitansi sudah dapat dicetak.', 'dibaca', '2026-06-08 14:01:12'),
(29, NULL, 11, NULL, NULL, 'kasir', '', 'Konfirmasi Pembayaran Baru', 'Nabila telah mengupload bukti pembayaran untuk pesanan PSN-20260608094853.', 'belum_dibaca', '2026-06-08 14:49:17'),
(30, 17, 11, 11, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran untuk pesanan PSN-20260608094853 telah berhasil diverifikasi oleh kasir. Kwitansi pembayaran sudah tersedia dan dapat dicetak.', 'dibaca', '2026-06-08 14:50:26'),
(31, 17, 12, 12, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran untuk pesanan PSN-20260608095322 telah berhasil diverifikasi oleh kasir. Kwitansi pembayaran sudah tersedia dan dapat dicetak.', 'belum_dibaca', '2026-06-08 14:54:26'),
(32, NULL, NULL, NULL, 11, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Nabila mengirim request custom untuk kategori Custom Casual Wear.', 'belum_dibaca', '2026-06-08 15:03:06'),
(33, 17, NULL, NULL, 11, 'customer', 'konfirmasi_request', 'Konfirmasi Request Custom', 'Request custom untuk kategori Custom Casual Wear telah dikonfirmasi admin dengan status Disetujui. Silakan cek detail request custom kamu.', 'belum_dibaca', '2026-06-08 15:04:53'),
(34, NULL, 13, 13, 11, 'kasir', '', 'Pembayaran Uang Muka Baru', 'Nabila telah melakukan pembayaran uang muka untuk pesanan PSN-CUS-20260608100453', 'belum_dibaca', '2026-06-08 15:06:02'),
(35, 17, 13, 13, 11, 'customer', '', 'Pembayaran Uang Muka Berhasil', 'Pembayaran uang muka untuk pesanan PSN-CUS-20260608100453 telah diverifikasi. Silakan lanjutkan pembayaran pelunasan.', 'belum_dibaca', '2026-06-08 15:06:54'),
(36, NULL, 13, 14, 11, 'kasir', '', 'Pembayaran Pelunasan Baru', 'Nabila telah melakukan pembayaran pelunasan untuk pesanan PSN-CUS-20260608100453', 'belum_dibaca', '2026-06-08 15:07:58'),
(37, 17, 13, 14, 11, 'customer', '', 'Pelunasan Custom Berhasil', 'Pembayaran pelunasan untuk pesanan PSN-CUS-20260608100453 telah berhasil diverifikasi. Kwitansi sudah dapat dicetak.', 'belum_dibaca', '2026-06-08 15:08:37'),
(38, NULL, 14, NULL, NULL, 'kasir', '', 'Konfirmasi Pembayaran Baru', 'Jeha telah mengupload bukti pembayaran untuk pesanan PSN-20261116101847.', 'belum_dibaca', '2026-11-16 16:19:25'),
(39, 18, 14, 15, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran untuk pesanan PSN-20261116101847 telah berhasil diverifikasi oleh kasir. Kwitansi pembayaran sudah tersedia dan dapat dicetak.', 'dibaca', '2026-11-16 19:03:47'),
(40, 17, NULL, NULL, 11, 'customer', 'konfirmasi_request', 'Konfirmasi Request Custom', 'Request custom untuk kategori Custom Casual Wear telah dikonfirmasi admin dengan status Ditolak. Silakan cek detail request custom kamu.', 'belum_dibaca', '2026-12-07 20:18:47'),
(41, 1, NULL, NULL, 9, 'customer', 'konfirmasi_request', 'Konfirmasi Request Custom', 'Request custom untuk kategori Custom Formal Wear telah dikonfirmasi admin dengan status Disetujui. Silakan cek detail request custom kamu.', 'belum_dibaca', '2026-12-07 20:43:11'),
(42, 11, 18, 19, NULL, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim memilih pembayaran tunai untuk PSN-20261213200717-0b278d.', 'belum_dibaca', '2026-12-14 02:10:58'),
(43, 20, 18, 19, NULL, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim memilih pembayaran tunai untuk PSN-20261213200717-0b278d.', 'dibaca', '2026-12-14 02:10:58'),
(44, 2, 18, 19, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran pesanan PSN-20261213200717-0b278d telah diverifikasi. Kwitansi dapat diakses setelah fitur kwitansi tersedia.', 'dibaca', '2026-12-14 07:06:28'),
(45, 8, 18, 19, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261213200717-0b278d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:06:28'),
(46, 12, 18, 19, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261213200717-0b278d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:06:28'),
(47, 13, 18, 19, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261213200717-0b278d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:06:28'),
(48, 14, 18, 19, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261213200717-0b278d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:06:28'),
(49, 16, 18, 19, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261213200717-0b278d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:06:28'),
(50, 19, 18, 19, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261213200717-0b278d telah lunas dan siap diproses.', 'dibaca', '2026-12-14 07:06:28'),
(51, 2, 18, 19, NULL, 'customer', 'pesanan_diproses', 'Pesanan Diproses', 'Pesanan PSN-20261213200717-0b278d sedang diproses.', 'dibaca', '2026-12-14 01:12:17'),
(52, 2, 18, 19, NULL, 'customer', 'pesanan_dikirim', 'Pesanan Dikirim', 'Pesanan PSN-20261213200717-0b278d telah dikirim.', 'dibaca', '2026-12-14 01:44:34'),
(53, 2, 18, NULL, NULL, 'customer', 'pesanan_selesai', 'Pesanan Selesai', 'Terima kasih! Pesanan PSN-20261213200717-0b278d telah diterima. Nota penjualan tersedia melalui notifikasi ini.', 'dibaca', '2026-12-14 07:45:15'),
(54, 8, 18, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261213200717-0b278d.', 'belum_dibaca', '2026-12-14 07:45:15'),
(55, 12, 18, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261213200717-0b278d.', 'belum_dibaca', '2026-12-14 07:45:15'),
(56, 13, 18, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261213200717-0b278d.', 'belum_dibaca', '2026-12-14 07:45:15'),
(57, 14, 18, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261213200717-0b278d.', 'belum_dibaca', '2026-12-14 07:45:15'),
(58, 16, 18, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261213200717-0b278d.', 'belum_dibaca', '2026-12-14 07:45:15'),
(59, 19, 18, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261213200717-0b278d.', 'dibaca', '2026-12-14 07:45:15'),
(60, 11, 16, 17, NULL, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim mengunggah bukti pembayaran untuk PSN-20261206073048.', 'belum_dibaca', '2026-12-14 07:51:11'),
(61, 20, 16, 17, NULL, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim mengunggah bukti pembayaran untuk PSN-20261206073048.', 'dibaca', '2026-12-14 07:51:11'),
(62, 2, 16, 17, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran pesanan PSN-20261206073048 telah diverifikasi. Kwitansi dapat diakses setelah fitur kwitansi tersedia.', 'dibaca', '2026-12-14 07:52:03'),
(63, 8, 16, 17, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206073048 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:52:03'),
(64, 12, 16, 17, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206073048 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:52:03'),
(65, 13, 16, 17, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206073048 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:52:03'),
(66, 14, 16, 17, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206073048 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:52:03'),
(67, 16, 16, 17, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206073048 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:52:03'),
(68, 19, 16, 17, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206073048 telah lunas dan siap diproses.', 'dibaca', '2026-12-14 07:52:03'),
(69, 2, 16, 17, NULL, 'customer', 'pesanan_diproses', 'Pesanan Diproses', 'Pesanan PSN-20261206073048 sedang diproses.', 'belum_dibaca', '2026-12-14 01:53:24'),
(70, 2, 16, 17, NULL, 'customer', 'pesanan_siap_diambil', 'Pesanan Siap Diambil', 'Pesanan PSN-20261206073048 siap diambil di toko.', 'dibaca', '2026-12-14 01:53:34'),
(71, 2, 16, 17, NULL, 'customer', 'pesanan_selesai', 'Pesanan Selesai', 'Pesanan PSN-20261206073048 telah diambil dan selesai. Ketuk notifikasi ini untuk melihat nota penjualan.', 'belum_dibaca', '2026-12-14 01:54:31'),
(72, 11, 7, 6, NULL, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim mengunggah bukti pembayaran untuk PSN-20260608070741.', 'belum_dibaca', '2026-12-14 07:56:09'),
(73, 20, 7, 6, NULL, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim mengunggah bukti pembayaran untuk PSN-20260608070741.', 'dibaca', '2026-12-14 07:56:09'),
(74, 2, 7, 6, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran pesanan PSN-20260608070741 telah diverifikasi. Kwitansi dapat diakses setelah fitur kwitansi tersedia.', 'belum_dibaca', '2026-12-14 07:56:50'),
(75, 8, 7, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20260608070741 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:56:50'),
(76, 12, 7, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20260608070741 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:56:50'),
(77, 13, 7, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20260608070741 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:56:50'),
(78, 14, 7, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20260608070741 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:56:50'),
(79, 16, 7, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20260608070741 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 07:56:50'),
(80, 19, 7, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20260608070741 telah lunas dan siap diproses.', 'dibaca', '2026-12-14 07:56:50'),
(81, 2, 7, 6, NULL, 'customer', 'pesanan_diproses', 'Pesanan Diproses', 'Pesanan PSN-20260608070741 sedang diproses.', 'dibaca', '2026-12-14 01:57:16'),
(82, 2, 7, 6, NULL, 'customer', 'pesanan_dikirim', 'Pesanan Dikirim', 'Pesanan PSN-20260608070741 telah dikirim.', 'dibaca', '2026-12-14 01:58:19'),
(83, 2, 7, NULL, NULL, 'customer', 'pesanan_selesai', 'Pesanan Selesai', 'Terima kasih! Pesanan PSN-20260608070741 telah diterima. Nota penjualan tersedia melalui notifikasi ini.', 'dibaca', '2026-12-14 08:01:35'),
(84, 8, 7, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20260608070741.', 'belum_dibaca', '2026-12-14 08:01:35'),
(85, 12, 7, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20260608070741.', 'belum_dibaca', '2026-12-14 08:01:35'),
(86, 13, 7, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20260608070741.', 'belum_dibaca', '2026-12-14 08:01:35'),
(87, 14, 7, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20260608070741.', 'belum_dibaca', '2026-12-14 08:01:35'),
(88, 16, 7, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20260608070741.', 'belum_dibaca', '2026-12-14 08:01:35'),
(89, 19, 7, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20260608070741.', 'dibaca', '2026-12-14 08:01:35'),
(90, 8, NULL, NULL, 12, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Family Uniform.', 'belum_dibaca', '2026-12-14 08:21:58'),
(91, 12, NULL, NULL, 12, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Family Uniform.', 'belum_dibaca', '2026-12-14 08:21:58'),
(92, 13, NULL, NULL, 12, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Family Uniform.', 'belum_dibaca', '2026-12-14 08:21:58'),
(93, 14, NULL, NULL, 12, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Family Uniform.', 'belum_dibaca', '2026-12-14 08:21:58'),
(94, 16, NULL, NULL, 12, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Family Uniform.', 'belum_dibaca', '2026-12-14 08:21:58'),
(95, 19, NULL, NULL, 12, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Family Uniform.', 'dibaca', '2026-12-14 08:21:58'),
(96, 11, 15, 16, NULL, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim memilih pembayaran tunai untuk PSN-20261206072936.', 'belum_dibaca', '2026-12-14 08:56:34'),
(97, 20, 15, 16, NULL, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim memilih pembayaran tunai untuk PSN-20261206072936.', 'dibaca', '2026-12-14 08:56:34'),
(98, 2, 15, 16, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran pesanan PSN-20261206072936 telah diverifikasi. Kwitansi dapat diakses setelah fitur kwitansi tersedia.', 'belum_dibaca', '2026-12-14 08:56:54'),
(99, 8, 15, 16, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206072936 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 08:56:54'),
(100, 12, 15, 16, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206072936 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 08:56:54'),
(101, 13, 15, 16, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206072936 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 08:56:54'),
(102, 14, 15, 16, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206072936 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 08:56:54'),
(103, 16, 15, 16, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206072936 telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-14 08:56:54'),
(104, 19, 15, 16, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261206072936 telah lunas dan siap diproses.', 'dibaca', '2026-12-14 08:56:54'),
(105, 2, 15, 16, NULL, 'customer', 'pesanan_diproses', 'Pesanan Diproses', 'Pesanan PSN-20261206072936 sedang diproses.', 'belum_dibaca', '2026-12-14 02:57:14'),
(106, 2, 15, 16, NULL, 'customer', 'pesanan_siap_diambil', 'Pesanan Siap Diambil', 'Pesanan PSN-20261206072936 siap diambil di toko.', 'belum_dibaca', '2026-12-14 02:57:23');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pakaian_jadi`
--

CREATE TABLE `tbl_pakaian_jadi` (
  `id_pakaian_jadi` int(11) NOT NULL,
  `nama_pakaian` varchar(100) NOT NULL,
  `detail_model` text NOT NULL,
  `detail_bahan` text NOT NULL,
  `ukuran` enum('S','M','L','XL') NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT '0',
  `diskon_produk` int(11) NOT NULL DEFAULT '0',
  `foto_1` varchar(255) NOT NULL,
  `foto_2` varchar(255) NOT NULL,
  `foto_3` varchar(255) NOT NULL,
  `foto_4` varchar(255) NOT NULL,
  `status_produk` enum('Aktif','Nonaktif','','') NOT NULL DEFAULT 'Aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_pakaian_jadi`
--

INSERT INTO `tbl_pakaian_jadi` (`id_pakaian_jadi`, `nama_pakaian`, `detail_model`, `detail_bahan`, `ukuran`, `harga`, `stok`, `diskon_produk`, `foto_1`, `foto_2`, `foto_3`, `foto_4`, `status_produk`, `created_at`) VALUES
(1, 'Luna Dress', 'Midi dress dengan potongan feminine, belt waist, dan detail clean modern.', 'Premium soft cotton blend dengan tekstur halus, nyaman, dan jatuh elegan.', 'S', '360000.00', 10, 0, 'produk_1_1780367361.png', 'produk_2_1780367361.png', 'produk_3_1780367361.png', 'produk_4_1780367362.png', 'Aktif', '2026-06-02 09:29:22'),
(2, 'Luna Dress', 'Midi dress dengan potongan feminine, belt waist, dan detail clean modern.', 'Premium soft cotton blend dengan tekstur halus, nyaman, dan jatuh elegan.', 'M', '360000.00', 15, 0, 'produk_1_1780367934.png', 'produk_2_1780367934.png', 'produk_3_1780367934.png', 'produk_4_1780367934.png', 'Aktif', '2026-06-02 09:38:54'),
(3, 'Luna Dress', 'Midi dress dengan potongan feminine, belt waist, dan detail clean modern.', 'Premium soft cotton blend dengan tekstur halus, nyaman, dan jatuh elegan.', 'L', '360000.00', 20, 0, 'produk_1_1780368013.png', 'produk_2_1780368013.png', 'produk_3_1780368013.png', 'produk_4_1780368013.png', 'Aktif', '2026-06-02 09:40:13'),
(4, 'Luna Dress', 'Midi dress dengan potongan feminine, belt waist, dan detail clean modern.', 'Premium soft cotton blend dengan tekstur halus, nyaman, dan jatuh elegan.', 'XL', '360000.00', 5, 0, 'produk_1_1780368088.png', 'produk_2_1780368088.png', 'produk_3_1780368088.png', 'produk_4_1780368088.png', 'Aktif', '2026-06-02 09:41:28'),
(5, 'Elara Top', 'Blouse soft pink dengan cutting loose elegant dan detail button front.', 'Silky blouse fabric yang ringan, lembut, dan nyaman dipakai seharian.', 'S', '275000.00', 23, 0, 'produk_1_1780374341.png', 'produk_2_1780374341.png', 'produk_3_1780374341.png', 'produk_4_1780374341.png', 'Aktif', '2026-06-02 11:25:41'),
(7, 'Elara Top', 'Blouse soft pink dengan cutting loose elegant dan detail button front.', 'Silky blouse fabric yang ringan, lembut, dan nyaman dipakai seharian.', 'M', '275000.00', 14, 0, 'produk_1_1780414028.png', 'produk_2_1780414028.png', 'produk_3_1780414028.png', 'produk_4_1780414028.png', 'Aktif', '2026-06-02 22:27:08'),
(8, 'Elara Top', 'Blouse soft pink dengan cutting loose elegant dan detail button front.', 'Silky blouse fabric yang ringan, lembut, dan nyaman dipakai seharian.', 'L', '275000.00', 30, 0, 'produk_1_1780415678.png', 'produk_2_1780415678.png', 'produk_3_1780415678.png', 'produk_4_1780415678.png', 'Aktif', '2026-06-02 22:54:38'),
(9, 'Elara Top', 'Blouse soft pink dengan cutting loose elegant dan detail button front.', 'Silky blouse fabric yang ringan, lembut, dan nyaman dipakai seharian.', 'XL', '275000.00', 2, 0, 'produk_1_1780415760.png', 'produk_2_1780415760.png', 'produk_3_1780415760.png', 'produk_4_1780415760.png', 'Aktif', '2026-06-02 22:56:00'),
(10, 'Naia Set', 'Set blazer dan celana warna lavender dengan potongan modern office look.', 'Premium suit fabric, adem, rapi, dan tidak mudah kusut.', 'S', '685000.00', 12, 0, 'produk_1_1780415892.png', 'produk_2_1780415892.png', 'produk_3_1780415892.png', 'produk_4_1780415892.png', 'Aktif', '2026-06-02 22:58:12'),
(11, 'Naia Set', 'Set blazer dan celana warna lavender dengan potongan modern office look.', 'Premium suit fabric, adem, rapi, dan tidak mudah kusut.', 'M', '685000.00', 7, 0, 'produk_1_1780416015.png', 'produk_2_1780416015.png', 'produk_3_1780416015.png', 'produk_4_1780416015.png', 'Aktif', '2026-06-02 23:00:15'),
(12, 'Aurelia Outer', 'Outer mint dengan cutting loose, front drape, dan lengan clean casual.', 'Light outer fabric yang flowy, ringan, dan nyaman untuk layering.', 'S', '550000.00', 3, 0, 'produk_1_1780417150.png', 'produk_2_1780417150.png', 'produk_3_1780417150.png', 'produk_4_1780417150.png', 'Aktif', '2026-06-02 23:19:11'),
(13, 'Celine Oneset', 'Sleeveless oneset dengan belt waist dan look formal feminine.', 'Premium semi-wool blend, lembut, tebal sedang, dan jatuh rapi.', 'S', '890000.00', 7, 0, 'produk_1_1780417246.png', 'produk_2_1780417246.png', 'produk_3_1780417246.png', 'produk_4_1780417246.png', 'Aktif', '2026-06-02 23:20:46'),
(14, 'Aria Dress', 'Dress terracotta dengan potongan wrap dan detail belt elegan.', 'Soft flowy fabric dengan tekstur ringan dan nyaman.', 'S', '445000.00', 10, 80, 'produk_1_1780417350.png', 'produk_2_1780417350.png', 'produk_3_1780417350.png', 'produk_4_1780417350.png', 'Aktif', '2026-06-02 23:22:30'),
(15, 'Lea T-Shirt', 'T-shirt biru muda dengan cutting modern dan aksen side knot.', 'Cotton combed premium yang adem, stretch ringan, dan halus.', 'S', '135000.00', 5, 25, 'produk_1_1780501195.png', 'produk_2_1780501195.png', 'produk_3_1780501195.png', 'produk_4_1780501195.png', 'Aktif', '2026-06-03 22:39:55'),
(16, 'Mira Blouse', 'Blouse navy dengan detail button dan potongan formal casual.', 'Satin silk look, ringan, glossy soft, dan nyaman.', 'S', '215000.00', 24, 8, 'produk_1_1780501341.png', 'produk_2_1780501341.png', 'produk_3_1780501341.png', 'produk_4_1780501341.png', 'Aktif', '2026-06-03 22:42:21'),
(17, 'Sienna Dress', 'Soft satin premium dengan efek jatuh mewah.', 'Dress kuning pastel dengan neckline drape dan silhouette elegant.', 'S', '635000.00', 2, 0, 'produk_1_1780501483.png', 'produk_2_1780501483.png', 'produk_3_1780501483.png', 'produk_4_1780501483.png', 'Aktif', '2026-06-03 22:44:43'),
(19, 'Talia Dress', 'Dresss yang nyaman dan elegan', 'bahan halus dan nyaman digunakan', 'M', '100000.00', 2, 5, 'b582d6eda2dbd020a160fa277a895443.png', 'bc90b84e9bb65fce04c976dc7b34ba23.png', '87a33726cf7a0e53212061bb2d6b4d67.png', '197da64f198f29720118a482fc740cec.png', 'Aktif', '2026-06-08 14:43:52');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pembayaran`
--

CREATE TABLE `tbl_pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_request` int(11) DEFAULT NULL,
  `id_kasir` int(11) DEFAULT NULL,
  `kode_pembayaran` varchar(30) NOT NULL,
  `jenis_pembayaran` enum('uang_muka_custom','pembayaran_pakaian_jadi','pelunasan_custom') NOT NULL,
  `metode_pembayaran` enum('cash','transfer') DEFAULT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('belum_bayar','menunggu_verifikasi','berhasil','ditolak') DEFAULT 'belum_bayar',
  `tanggal_invoice` datetime DEFAULT NULL,
  `tanggal_pembayaran` datetime DEFAULT NULL,
  `tanggal_verifikasi` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_pembayaran`
--

INSERT INTO `tbl_pembayaran` (`id_pembayaran`, `id_pesanan`, `id_request`, `id_kasir`, `kode_pembayaran`, `jenis_pembayaran`, `metode_pembayaran`, `jumlah_bayar`, `bukti_pembayaran`, `status_pembayaran`, `tanggal_invoice`, `tanggal_pembayaran`, `tanggal_verifikasi`) VALUES
(1, 3, NULL, NULL, 'PAY-20260605105929', 'pembayaran_pakaian_jadi', 'transfer', '101250.00', '4db70d509510722a443efabe3d7cc3a3.jpeg', 'berhasil', NULL, '2026-06-06 07:52:20', NULL),
(2, 4, 4, NULL, 'BYR-DP-20260607145606', 'uang_muka_custom', 'transfer', '350000.00', '79ded49f7c19674197e109e276439064.png', 'berhasil', NULL, '2026-06-07 19:47:23', NULL),
(3, 5, NULL, NULL, 'PAY-20260607175310', '', 'transfer', '89000.00', 'ac092c34ad309abaa209b1d864f663fe.jpg', 'berhasil', NULL, '2026-06-07 17:53:37', NULL),
(4, 6, NULL, NULL, 'PAY-20260607183033', '', 'cash', '550000.00', NULL, 'berhasil', NULL, '2026-06-07 23:30:33', NULL),
(5, 4, 4, NULL, 'PAY-PLN-20260607194837', 'pelunasan_custom', 'cash', '350000.00', NULL, 'berhasil', NULL, '2026-06-07 19:49:38', NULL),
(6, 7, NULL, 2, 'PAY-20260608070741', 'pembayaran_pakaian_jadi', 'transfer', '304000.00', 'd8063cf606cc1518de30114c77732c21.png', 'berhasil', NULL, '2026-12-14 01:56:09', '2026-12-14 01:56:50'),
(7, 8, NULL, NULL, 'PAY-20260608071117', 'pembayaran_pakaian_jadi', 'transfer', '991250.00', NULL, 'belum_bayar', NULL, '2026-06-08 12:11:17', NULL),
(8, 9, NULL, NULL, 'PAY-20260608075035', 'pembayaran_pakaian_jadi', 'transfer', '550000.00', 'a86c5a7ec2d249ecade715035cfed3dc.jpeg', 'berhasil', NULL, '2026-06-08 07:50:59', NULL),
(9, 10, 10, NULL, 'BYR-DP-20260608084916', 'uang_muka_custom', 'transfer', '0.00', 'fcbfe974ff6500e8a966e425e0b12eb2.jpeg', 'berhasil', NULL, '2026-06-08 08:58:44', NULL),
(10, 10, 10, NULL, 'PAY-PLN-20260608085943', 'pelunasan_custom', 'cash', '500000.00', NULL, 'berhasil', NULL, '2026-06-08 09:00:39', NULL),
(11, 11, NULL, NULL, 'PAY-20260608094853', 'pembayaran_pakaian_jadi', 'transfer', '475000.00', '7cb0f629ff32eb09ab6911b99a8f3fad.jpeg', 'berhasil', NULL, '2026-06-08 09:49:17', NULL),
(12, 12, NULL, NULL, 'PAY-20260608095322', 'pembayaran_pakaian_jadi', 'cash', '550000.00', NULL, 'berhasil', NULL, '2026-06-08 14:53:22', NULL),
(13, 13, 11, NULL, 'BYR-DP-20260608100453', 'uang_muka_custom', 'transfer', '500000.00', '98422485a3a6cdcc3c45a7ac017be96f.jpeg', 'berhasil', NULL, '2026-06-08 10:06:02', NULL),
(14, 13, 11, NULL, 'PAY-PLN-20260608100654', 'pelunasan_custom', 'cash', '500000.00', NULL, 'berhasil', NULL, '2026-06-08 10:07:58', NULL),
(15, 14, NULL, NULL, 'PAY-20261116101847', 'pembayaran_pakaian_jadi', 'transfer', '275000.00', '50da8bf41e065cc77fef3e505149ad2f.png', 'berhasil', NULL, '2026-11-16 10:19:25', NULL),
(16, 15, NULL, 2, 'PAY-20261206072936', 'pembayaran_pakaian_jadi', 'cash', '635000.00', NULL, 'berhasil', NULL, '2026-12-14 02:56:54', '2026-12-14 02:56:54'),
(17, 16, NULL, 2, 'PAY-20261206073048', 'pembayaran_pakaian_jadi', 'transfer', '635000.00', '180bf7f8df0457b03652a0980b8cd01e.png', 'berhasil', NULL, '2026-12-14 01:51:11', '2026-12-14 01:52:03'),
(18, 17, 9, NULL, 'BYR-DP-20261207144311', 'uang_muka_custom', NULL, '0.00', NULL, 'belum_bayar', NULL, '2026-12-07 20:43:11', NULL),
(19, 18, NULL, 2, 'PAY-20261213200717-18', 'pembayaran_pakaian_jadi', 'cash', '2119050.00', NULL, 'berhasil', '2026-12-13 20:07:17', '2026-12-14 01:06:28', '2026-12-14 01:06:28');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pesanan`
--

CREATE TABLE `tbl_pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_customer` int(11) NOT NULL,
  `id_request` int(11) DEFAULT NULL,
  `kode_pesanan` varchar(30) NOT NULL,
  `total_bayar` decimal(12,2) NOT NULL,
  `tipe_pesanan` enum('pakaian_jadi','custom') NOT NULL,
  `status_pesanan` enum('pending','diproses','diproduksi','siap_diambil','dikirim','selesai','dibatalkan') DEFAULT 'pending',
  `status_pelunasan` enum('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas',
  `metode_pengambilan` enum('pickup','delivery') DEFAULT 'delivery',
  `alamat_pengiriman` text,
  `ekspedisi` varchar(50) DEFAULT NULL,
  `tanggal_pesanan` datetime DEFAULT CURRENT_TIMESTAMP,
  `tanggal_selesai` datetime DEFAULT NULL,
  `no_resi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_pesanan`
--

INSERT INTO `tbl_pesanan` (`id_pesanan`, `id_customer`, `id_request`, `kode_pesanan`, `total_bayar`, `tipe_pesanan`, `status_pesanan`, `status_pelunasan`, `metode_pengambilan`, `alamat_pengiriman`, `ekspedisi`, `tanggal_pesanan`, `tanggal_selesai`, `no_resi`) VALUES
(3, 1, NULL, 'PSN-20260605105929', '101250.00', 'pakaian_jadi', 'diproses', 'belum_lunas', 'delivery', 'Pondok Sukatani Permai Blok A1 No 19', 'J&T', '2026-06-05 15:59:29', NULL, NULL),
(4, 2, 4, 'PSN-CUS-20260607145606', '700000.00', 'custom', 'diproduksi', 'belum_lunas', 'delivery', NULL, NULL, '2026-06-07 19:56:06', NULL, NULL),
(5, 2, NULL, 'PSN-20260607175310', '89000.00', 'pakaian_jadi', 'diproses', 'belum_lunas', 'delivery', 'Sumur Pacing', 'SiCepat', '2026-06-07 22:53:10', NULL, NULL),
(6, 2, NULL, 'PSN-20260607183033', '550000.00', 'pakaian_jadi', 'diproses', 'belum_lunas', 'pickup', 'Sumur Pacing', NULL, '2026-06-07 23:30:33', NULL, NULL),
(7, 2, NULL, 'PSN-20260608070741', '304000.00', 'pakaian_jadi', 'selesai', 'lunas', 'delivery', 'Sumur Pacing', 'J&T', '2026-06-08 12:07:41', '2026-12-14 08:01:35', 'JT1092823878T4'),
(8, 1, NULL, 'PSN-20260608071117', '991250.00', 'pakaian_jadi', 'pending', 'belum_lunas', 'delivery', 'Pondok Sukatani Permai Blok A1 No 19', 'SiCepat', '2026-06-08 12:11:17', NULL, NULL),
(9, 1, NULL, 'PSN-20260608075035', '550000.00', 'pakaian_jadi', 'dikirim', 'belum_lunas', 'delivery', 'Pondok Sukatani Permai Blok A1 No 19', 'SiCepat', '2026-06-08 12:50:35', NULL, NULL),
(10, 2, 10, 'PSN-CUS-20260608084916', '0.00', 'custom', 'diproduksi', 'belum_lunas', 'delivery', NULL, NULL, '2026-06-08 13:49:16', NULL, NULL),
(11, 11, NULL, 'PSN-20260608094853', '475000.00', 'pakaian_jadi', 'diproses', 'belum_lunas', 'delivery', 'Kota Tangeran Jl Panongan', 'SiCepat', '2026-06-08 14:48:53', NULL, NULL),
(12, 11, NULL, 'PSN-20260608095322', '550000.00', 'pakaian_jadi', 'siap_diambil', 'belum_lunas', 'pickup', 'Kota Tangeran Jl Panongan', NULL, '2026-06-08 14:53:22', NULL, NULL),
(13, 11, 11, 'PSN-CUS-20260608100453', '1000000.00', 'custom', 'diproduksi', 'belum_lunas', 'delivery', NULL, NULL, '2026-06-08 15:04:53', NULL, NULL),
(14, 12, NULL, 'PSN-20261116101847', '275000.00', 'pakaian_jadi', 'dikirim', 'belum_lunas', 'delivery', 'Pondok Sukatani Permai Blok E5 No 9', 'SiCepat', '2026-11-16 16:18:47', NULL, NULL),
(15, 2, NULL, 'PSN-20261206072936', '635000.00', 'pakaian_jadi', 'siap_diambil', 'lunas', 'pickup', 'Sumur Pacing', NULL, '2026-12-06 13:29:36', NULL, NULL),
(16, 2, NULL, 'PSN-20261206073048', '635000.00', 'pakaian_jadi', 'selesai', 'lunas', 'pickup', 'Sumur Pacing', NULL, '2026-12-06 13:30:48', '2026-12-14 07:54:31', NULL),
(17, 1, 9, 'PSN-CUS-20261207144311', '0.00', 'custom', 'pending', 'belum_lunas', 'delivery', NULL, NULL, '2026-12-07 20:43:11', NULL, NULL),
(18, 2, NULL, 'PSN-20261213200717-0b278d', '2119050.00', 'pakaian_jadi', 'selesai', 'lunas', 'delivery', 'Sumur Pacing', 'J&T', '2026-12-14 02:07:17', '2026-12-14 07:45:15', 'JT09876543321');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_request_custom`
--

CREATE TABLE `tbl_request_custom` (
  `id_request` int(11) NOT NULL,
  `id_customer` int(11) NOT NULL,
  `id_custom` int(11) NOT NULL,
  `detail_custom` text NOT NULL,
  `desain_1` varchar(255) NOT NULL,
  `desain_2` varchar(255) DEFAULT NULL,
  `desain_3` varchar(255) DEFAULT NULL,
  `estimasi_harga` decimal(12,2) DEFAULT NULL,
  `estimasi_waktu` int(10) UNSIGNED DEFAULT NULL,
  `diskon_custom` int(11) NOT NULL DEFAULT '0',
  `uang_muka` decimal(12,2) DEFAULT NULL,
  `status_request` enum('Pending','Disetujui','Ditolak','Menunggu Uang Muka','Uang Muka Terverifikasi') NOT NULL DEFAULT 'Pending',
  `tanggal_request` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_request_custom`
--

INSERT INTO `tbl_request_custom` (`id_request`, `id_customer`, `id_custom`, `detail_custom`, `desain_1`, `desain_2`, `desain_3`, `estimasi_harga`, `estimasi_waktu`, `diskon_custom`, `uang_muka`, `status_request`, `tanggal_request`) VALUES
(4, 2, 4, 'Saya mau baju yang keren dan elegan untuk organisasi BEM', '', NULL, NULL, '700000.00', NULL, 0, '350000.00', 'Disetujui', '2026-06-07 19:53:20'),
(5, 1, 3, 'Bahan: Silk', '', NULL, NULL, '0.00', NULL, 0, '0.00', 'Pending', '2026-06-08 13:01:13'),
(6, 1, 2, 'soajsqspqaks[q', '', NULL, NULL, '0.00', NULL, 0, '0.00', 'Pending', '2026-06-08 13:03:41'),
(7, 1, 2, 'posdopajpqj', '', NULL, NULL, '0.00', NULL, 0, '0.00', 'Pending', '2026-06-08 13:30:49'),
(8, 1, 2, 'IOIHOHOPUOPU', '', NULL, NULL, '0.00', NULL, 0, '0.00', 'Pending', '2026-06-08 13:34:04'),
(9, 1, 2, 'saya mau bahan nya silk', '', NULL, NULL, '0.00', NULL, 5, '0.00', 'Disetujui', '2026-06-08 13:39:50'),
(10, 2, 2, 'Saya mau bikin desain yang rapi', '', NULL, NULL, '1000000.00', NULL, 2, '500000.00', 'Disetujui', '2026-06-08 13:41:01'),
(11, 11, 4, 'Ukuran M : 3\r\n\r\n', '', NULL, NULL, '1000000.00', NULL, 0, '500000.00', 'Ditolak', '2026-06-08 15:03:06'),
(12, 2, 1, 'Mau desain baju buat lebaran sama keluarga', '64a85160cb9b44405a88939b62112544.png', 'adb985d565684fd99d3b854609828123.png', 'dbdc011c7347f5aa3f15197b663b3e33.png', NULL, NULL, 0, NULL, 'Pending', '2026-12-14 08:21:58');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer','kasir') NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `status_akun` enum('aktif','nonaktif') DEFAULT 'aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id_user`, `nama_user`, `username`, `email`, `password`, `role`, `no_telepon`, `status_akun`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Naura Nur Azizah', 'Naura', 'enay_cantik0714@gmail.com', '$2y$10$znKxLN6lGFKFhB5F2XDEkuwC/ydW8Dmq75B0PG9bboP2sNRMrRfTO', 'customer', '081288072224', 'aktif', '2026-06-08 08:48:23', '2026-05-20 00:05:57', '2026-06-08 13:48:23'),
(2, 'Mahesa Ibrahim', 'Ecaaa', 'mhsaibrahim16@gmail.com', '$2y$10$EF3A.zcsVVOjyulP.rvmhu4nykXOBsnSeMxYikKNgMYHPNyRYatdi', 'customer', '08561234568', 'aktif', '2026-12-14 02:57:33', '2026-05-20 00:58:37', '2026-12-14 08:57:33'),
(3, 'Kirana Malika Syafir', 'Kirana', 'kiranacantik@gmail.com', '$2y$10$jN/GDEgTMX06XsK5acftuOVTj8s7ruXI6ybMqPU.a9wrBRBCJ4Sp6', 'customer', '081212806842', 'aktif', '2026-05-24 13:25:44', '2026-05-21 10:56:45', '2026-05-24 18:25:44'),
(4, 'Yuniar Ayu Indriyanti', 'Ayu', 'yuniarayuind0106@gmail.com', '$2y$10$w2YldNp.DG/Ff8cSaSzR9e3evxnUDMQ2JBg3PmzXNEkkDh2WqjDoq', 'customer', '081288072224', 'aktif', '2026-05-21 17:23:17', '2026-05-21 11:05:22', '2026-05-21 22:23:17'),
(5, 'Shafira Arintia Zen', 'Shafira', 'Shafiraarinzen23@gmail.com', '$2y$10$9LSPb5RudCe8WKRs2cgDMeAUlDvGjgIvWE52/qrWRTET291WDWaPy', 'customer', '08123456789', 'aktif', NULL, '2026-05-21 11:13:30', '2026-05-21 11:13:30'),
(6, 'Ariana Grande', 'Ariana', 'arianagrande12@gmail.com', '$2y$10$54IBXU4uHJ5NAcBIZ1SevO.2mgSf.K/BXoHR/E6TPxKlzeOGRlM/q', 'customer', '081524351682', 'aktif', '2026-05-22 10:43:05', '2026-05-21 12:00:24', '2026-05-22 15:43:05'),
(7, 'Mikhayla Arsya', 'cipittt', 'mikhayla@gmail.com', '$2y$10$UuN2f36aZ3E1G8zIU7JOQOWmpm70p23/dF1IoxVAdTdIEa/9/RSbG', 'customer', '085693410670', 'aktif', '2026-05-21 09:20:18', '2026-05-21 14:19:57', '2026-05-21 14:20:18'),
(8, 'Titania Najwa', 'Inong', 'titanianajawaa023@gmail.com', '$2y$10$LKv7yEGR7NEmeiuWHkDugOYjp4xaOGyzbs9mFemWkfmqAigSipwwi', 'admin', '081315352350', 'aktif', '2026-06-07 11:08:29', '2026-05-21 23:54:56', '2026-06-07 16:08:29'),
(9, 'Lee-ana', 'je-hoon gf', 'analee@gmail.com', '$2y$10$y6hvHwAJWijJvtQxjlEfKegi6w.Z9rE7AtSGCqj0PmnOdeHtyPeCa', 'customer', '081219097611', 'aktif', '2026-05-22 10:51:33', '2026-05-22 15:49:57', '2026-05-22 15:51:33'),
(10, 'Syifa Hadju', 'Syifa Hadju', 'syifahadju012@gmail.com', '$2y$10$oSvW4w.zUtuDLQLm6usDKuj2HddI.e1e31djlQxHc7yoWf.WgG0e.', 'customer', '081615342678', 'aktif', '2026-05-24 14:33:32', '2026-05-24 19:31:40', '2026-05-24 19:33:32'),
(11, 'Riska Yulia Rahma', 'Riska', '1224160027@global.ac.id', '$2y$10$jI40JtKxyi/f/cE./fJ2euDxfRWzmAOwJp7UDJhIW2O82/v8KvwDS', 'kasir', '081223456789', 'aktif', NULL, '2026-05-24 20:05:18', '2026-05-24 20:05:18'),
(12, 'Fitriana Hendayati', 'Ipit', '1224160037@global.ac.id', '$2y$10$yN7b/kCSO7Vk79O53fu7w.P/bQFojlPBskbGXwvkzi8VkyJPPVyfK', 'admin', '081223456789', 'aktif', NULL, '2026-05-24 20:08:36', '2026-05-24 20:23:33'),
(13, 'Fitriana Hendayati', 'Fitriana', 'ipit123@gmail.com', '$2y$10$zD8rMUedqphihS8ewOK6Te5aZsl./hAGYnJExnFcfMbsb.yGDDlQK', 'admin', '08123348494', 'aktif', NULL, '2026-06-08 12:29:39', '2026-06-08 12:29:39'),
(14, 'Lilis', 'lilis', 'lilis@gmail.com', '$2y$10$BsalOXPnyaLeurYjxoJBT.i7vJ5MHiZ6vW6AkKkLOKEw4Wj86XzCm', 'admin', '0812345', 'aktif', NULL, '2026-06-08 13:10:24', '2026-06-08 13:10:24'),
(15, 'Mawar', 'mawar', 'mawar@gmail.com', '$2y$10$DDDzrlLTwnpAl4.0A68aHu3TXd4d46DgyQ8vTlaTCXHPGT7.X6YEa', 'customer', '0812345', 'aktif', '2026-06-08 08:18:26', '2026-06-08 13:18:17', '2026-06-08 13:18:26'),
(16, 'Lia', 'Lia', 'lia123@gmail.com', '$2y$10$GMANejyGrRi9wjZh.IczoeorskYFX5ycf2bozJmRv.EibS/HbO/ZK', 'admin', '081315253920', 'aktif', NULL, '2026-06-08 14:41:34', '2026-06-08 14:41:34'),
(17, 'Nabila', 'bila', 'nabila123@gmail.com', '$2y$10$QUhZBm.uyoPuh9piJasshuowLL1ZRrB2cm9CnQdFUJd9npe4xTmVu', 'customer', '08567', 'aktif', '2026-06-08 10:07:19', '2026-06-08 14:46:09', '2026-06-08 15:07:19'),
(18, 'Jeha', 'Jeha', 'jehaa231005@gmail.com', '$2y$10$LPfoK8AstXWIZk0f0WOTQ.n..IdtHnT3Serk0kokGle8BbKJuMc7O', 'customer', '081315352350', 'aktif', '2026-11-16 13:15:38', '2026-11-16 16:17:03', '2026-11-16 19:15:38'),
(19, 'Titania Najwa', 'Admin', 'jeha123@gmail.com', '$2y$10$08Up0JZRqvHlg74laJE/VugDpL15//K0au2AE8zCG9y9CBqvnDhRe', 'admin', '081315352350', 'aktif', '2026-12-07 14:34:48', '2026-11-16 19:00:30', '2026-12-07 20:34:48'),
(20, 'Titania Najwa', 'Kasir', 'kasir123@gmail.com', '$2y$10$bwFtLnwL.aA9xeZdrzPEDu8xAGaySU9IQ9tS/uGrs2e5yQTmTCV2e', 'kasir', '081288072224', 'aktif', NULL, '2026-11-16 19:02:55', '2026-11-16 19:02:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `tbl_custom`
--
ALTER TABLE `tbl_custom`
  ADD PRIMARY KEY (`id_custom`);

--
-- Indexes for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`id_customer`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `tbl_detail_keranjang`
--
ALTER TABLE `tbl_detail_keranjang`
  ADD PRIMARY KEY (`id_detail_keranjang`),
  ADD UNIQUE KEY `uk_keranjang_produk` (`id_keranjang`,`id_pakaian_jadi`),
  ADD KEY `fk_detail_keranjang_produk` (`id_pakaian_jadi`);

--
-- Indexes for table `tbl_detail_pesanan`
--
ALTER TABLE `tbl_detail_pesanan`
  ADD PRIMARY KEY (`id_detail_pesanan`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_pakaian_jadi` (`id_pakaian_jadi`);

--
-- Indexes for table `tbl_kasir`
--
ALTER TABLE `tbl_kasir`
  ADD PRIMARY KEY (`id_kasir`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `tbl_keranjang`
--
ALTER TABLE `tbl_keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD UNIQUE KEY `uk_keranjang_customer` (`id_customer`),
  ADD KEY `id_customer` (`id_customer`);

--
-- Indexes for table `tbl_notifikasi`
--
ALTER TABLE `tbl_notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_pembayaran` (`id_pembayaran`),
  ADD KEY `id_request` (`id_request`),
  ADD KEY `fk_notifikasi_user` (`id_user`);

--
-- Indexes for table `tbl_pakaian_jadi`
--
ALTER TABLE `tbl_pakaian_jadi`
  ADD PRIMARY KEY (`id_pakaian_jadi`);

--
-- Indexes for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_request` (`id_request`),
  ADD KEY `fk_pembayaran_kasir` (`id_kasir`);

--
-- Indexes for table `tbl_pesanan`
--
ALTER TABLE `tbl_pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_request` (`id_request`),
  ADD KEY `id_customer` (`id_customer`);

--
-- Indexes for table `tbl_request_custom`
--
ALTER TABLE `tbl_request_custom`
  ADD PRIMARY KEY (`id_request`),
  ADD KEY `id_custom` (`id_custom`),
  ADD KEY `fk_request_customer` (`id_customer`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_custom`
--
ALTER TABLE `tbl_custom`
  MODIFY `id_custom` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_detail_keranjang`
--
ALTER TABLE `tbl_detail_keranjang`
  MODIFY `id_detail_keranjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_detail_pesanan`
--
ALTER TABLE `tbl_detail_pesanan`
  MODIFY `id_detail_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_kasir`
--
ALTER TABLE `tbl_kasir`
  MODIFY `id_kasir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_keranjang`
--
ALTER TABLE `tbl_keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_notifikasi`
--
ALTER TABLE `tbl_notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `tbl_pakaian_jadi`
--
ALTER TABLE `tbl_pakaian_jadi`
  MODIFY `id_pakaian_jadi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_pesanan`
--
ALTER TABLE `tbl_pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_request_custom`
--
ALTER TABLE `tbl_request_custom`
  MODIFY `id_request` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD CONSTRAINT `tbl_admin_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tbl_users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD CONSTRAINT `tbl_customer_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tbl_users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_detail_keranjang`
--
ALTER TABLE `tbl_detail_keranjang`
  ADD CONSTRAINT `fk_detail_keranjang` FOREIGN KEY (`id_keranjang`) REFERENCES `tbl_keranjang` (`id_keranjang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_keranjang_produk` FOREIGN KEY (`id_pakaian_jadi`) REFERENCES `tbl_pakaian_jadi` (`id_pakaian_jadi`) ON UPDATE CASCADE;

--
-- Constraints for table `tbl_detail_pesanan`
--
ALTER TABLE `tbl_detail_pesanan`
  ADD CONSTRAINT `tbl_detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `tbl_pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_detail_pesanan_ibfk_2` FOREIGN KEY (`id_pakaian_jadi`) REFERENCES `tbl_pakaian_jadi` (`id_pakaian_jadi`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tbl_kasir`
--
ALTER TABLE `tbl_kasir`
  ADD CONSTRAINT `tbl_kasir_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tbl_users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_keranjang`
--
ALTER TABLE `tbl_keranjang`
  ADD CONSTRAINT `tbl_keranjang_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `tbl_customer` (`id_customer`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_notifikasi`
--
ALTER TABLE `tbl_notifikasi`
  ADD CONSTRAINT `fk_notifikasi_user` FOREIGN KEY (`id_user`) REFERENCES `tbl_users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_notifikasi_ibfk_2` FOREIGN KEY (`id_pesanan`) REFERENCES `tbl_pesanan` (`id_pesanan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_notifikasi_ibfk_3` FOREIGN KEY (`id_pembayaran`) REFERENCES `tbl_pembayaran` (`id_pembayaran`),
  ADD CONSTRAINT `tbl_notifikasi_ibfk_4` FOREIGN KEY (`id_request`) REFERENCES `tbl_request_custom` (`id_request`);

--
-- Constraints for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  ADD CONSTRAINT `fk_pembayaran_kasir` FOREIGN KEY (`id_kasir`) REFERENCES `tbl_kasir` (`id_kasir`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `tbl_pesanan` (`id_pesanan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_pembayaran_ibfk_2` FOREIGN KEY (`id_request`) REFERENCES `tbl_request_custom` (`id_request`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tbl_pesanan`
--
ALTER TABLE `tbl_pesanan`
  ADD CONSTRAINT `tbl_pesanan_ibfk_1` FOREIGN KEY (`id_request`) REFERENCES `tbl_request_custom` (`id_request`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_pesanan_ibfk_2` FOREIGN KEY (`id_customer`) REFERENCES `tbl_customer` (`id_customer`);

--
-- Constraints for table `tbl_request_custom`
--
ALTER TABLE `tbl_request_custom`
  ADD CONSTRAINT `fk_request_customer` FOREIGN KEY (`id_customer`) REFERENCES `tbl_customer` (`id_customer`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_request_custom_ibfk_1` FOREIGN KEY (`id_custom`) REFERENCES `tbl_custom` (`id_custom`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
