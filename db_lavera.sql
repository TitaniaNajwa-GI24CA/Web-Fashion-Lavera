-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 12:48 PM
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
(12, 18, 'Pondok Sukatani Permai Blok E5 No 9', NULL),
(13, 21, 'Jl Imam Bonjol No 25, Kel.Sukatani, Kec.Rajeg, Kab.Tangerang, Banten', NULL);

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

--
-- Dumping data for table `tbl_detail_keranjang`
--

INSERT INTO `tbl_detail_keranjang` (`id_detail_keranjang`, `id_keranjang`, `id_pakaian_jadi`, `jumlah`) VALUES
(1, 1, 16, 1);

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
(1, 1, 17, 2, '635000.00', '1270000.00'),
(2, 4, 16, 1, '197800.00', '197800.00');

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
(1, 13, '2026-12-21 12:22:51', '2026-12-21 06:23:03');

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
(1, 11, 1, 1, NULL, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pembayaran Baru', 'Customer mengunggah bukti pembayaran untuk PSN-20261221053649-25762c.', 'belum_dibaca', '2026-12-21 11:37:40'),
(2, 20, 1, 1, NULL, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pembayaran Baru', 'Customer mengunggah bukti pembayaran untuk PSN-20261221053649-25762c.', 'dibaca', '2026-12-21 11:37:40'),
(3, 21, 1, 1, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran pesanan PSN-20261221053649-25762c telah diverifikasi. Kwitansi dapat diakses setelah fitur kwitansi tersedia.', 'dibaca', '2026-12-21 11:41:11'),
(4, 8, 1, 1, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221053649-25762c telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 11:41:12'),
(5, 12, 1, 1, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221053649-25762c telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 11:41:12'),
(6, 13, 1, 1, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221053649-25762c telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 11:41:12'),
(7, 14, 1, 1, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221053649-25762c telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 11:41:12'),
(8, 16, 1, 1, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221053649-25762c telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 11:41:12'),
(9, 19, 1, 1, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221053649-25762c telah lunas dan siap diproses.', 'dibaca', '2026-12-21 11:41:12'),
(10, 21, 1, 1, NULL, 'customer', 'pesanan_diproses', 'Pesanan Diproses', 'Pesanan PSN-20261221053649-25762c sedang diproses.', 'dibaca', '2026-12-21 05:43:38'),
(11, 21, 1, 1, NULL, 'customer', 'pesanan_dikirim', 'Pesanan Dikirim', 'Pesanan PSN-20261221053649-25762c telah dikirim.', 'dibaca', '2026-12-21 06:18:33'),
(12, 21, 1, NULL, NULL, 'customer', 'pesanan_selesai', 'Pesanan Selesai', 'Terima kasih! Pesanan PSN-20261221053649-25762c telah diterima. Nota penjualan tersedia melalui notifikasi ini.', 'dibaca', '2026-12-21 12:19:34'),
(13, 8, 1, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221053649-25762c.', 'belum_dibaca', '2026-12-21 12:19:34'),
(14, 12, 1, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221053649-25762c.', 'belum_dibaca', '2026-12-21 12:19:34'),
(15, 13, 1, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221053649-25762c.', 'belum_dibaca', '2026-12-21 12:19:34'),
(16, 14, 1, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221053649-25762c.', 'belum_dibaca', '2026-12-21 12:19:34'),
(17, 16, 1, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221053649-25762c.', 'belum_dibaca', '2026-12-21 12:19:34'),
(18, 19, 1, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221053649-25762c.', 'dibaca', '2026-12-21 12:19:34'),
(19, 8, NULL, NULL, 1, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Customer mengirim request custom untuk kategori Custom Casual Wear.', 'belum_dibaca', '2026-12-21 12:26:11'),
(20, 12, NULL, NULL, 1, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Customer mengirim request custom untuk kategori Custom Casual Wear.', 'belum_dibaca', '2026-12-21 12:26:11'),
(21, 13, NULL, NULL, 1, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Customer mengirim request custom untuk kategori Custom Casual Wear.', 'belum_dibaca', '2026-12-21 12:26:11'),
(22, 14, NULL, NULL, 1, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Customer mengirim request custom untuk kategori Custom Casual Wear.', 'belum_dibaca', '2026-12-21 12:26:11'),
(23, 16, NULL, NULL, 1, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Customer mengirim request custom untuk kategori Custom Casual Wear.', 'belum_dibaca', '2026-12-21 12:26:11'),
(24, 19, NULL, NULL, 1, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Customer mengirim request custom untuk kategori Custom Casual Wear.', 'dibaca', '2026-12-21 12:26:11'),
(25, 21, NULL, 2, 1, 'customer', 'request_disetujui', 'Request Custom Disetujui', 'Request custom kategori Custom Casual Wear telah disetujui. Silakan cek tagihan uang muka kamu.', 'dibaca', '2026-12-21 12:52:20'),
(26, 11, NULL, 2, 1, 'kasir', 'bukti_pembayaran', 'Konfirmasi Uang Muka Custom', 'Customer mengunggah bukti pembayaran untuk request custom #1.', 'belum_dibaca', '2026-12-21 13:24:43'),
(27, 20, NULL, 2, 1, 'kasir', 'bukti_pembayaran', 'Konfirmasi Uang Muka Custom', 'Customer mengunggah bukti pembayaran untuk request custom #1.', 'dibaca', '2026-12-21 13:24:43'),
(28, 21, 2, 2, 1, 'customer', 'pembayaran_berhasil', 'Pembayaran Uang Muka Berhasil', 'Uang muka telah diverifikasi. Pesanan custom telah terbentuk.', 'dibaca', '2026-12-21 13:31:26'),
(29, 1, 2, 2, 1, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 13:31:26'),
(30, 8, 2, 2, 1, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 13:31:26'),
(31, 12, 2, 2, 1, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 13:31:26'),
(32, 13, 2, 2, 1, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 13:31:26'),
(33, 14, 2, 2, 1, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 13:31:26'),
(34, 16, 2, 2, 1, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 13:31:26'),
(35, 19, 2, 2, 1, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'dibaca', '2026-12-21 13:31:26'),
(36, 21, 2, NULL, 1, 'customer', 'pesanan_diproses', 'Pesanan Custom Diproses', 'Produksi pesanan PSN-CUS-00000001 telah dimulai.', 'dibaca', '2026-12-21 07:32:55'),
(37, 21, 2, 3, 1, 'customer', 'tagihan_pelunasan', 'Tagihan Pelunasan Custom', 'Produksi pesanan PSN-CUS-00000001 selesai. Silakan lakukan pelunasan.', 'dibaca', '2026-12-21 07:38:33'),
(38, 11, 2, 3, 1, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pelunasan Custom', 'Customer mengonfirmasi pelunasan pesanan PSN-CUS-00000001.', 'belum_dibaca', '2026-12-21 13:39:59'),
(39, 20, 2, 3, 1, 'kasir', 'bukti_pembayaran', 'Konfirmasi Pelunasan Custom', 'Customer mengonfirmasi pelunasan pesanan PSN-CUS-00000001.', 'dibaca', '2026-12-21 13:39:59'),
(40, 21, 2, 3, 1, 'customer', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pelunasan pesanan PSN-CUS-00000001 telah diverifikasi.', 'dibaca', '2026-12-21 13:42:56'),
(41, 8, 2, 3, 1, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000001 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 13:42:56'),
(42, 12, 2, 3, 1, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000001 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 13:42:56'),
(43, 13, 2, 3, 1, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000001 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 13:42:56'),
(44, 14, 2, 3, 1, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000001 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 13:42:56'),
(45, 16, 2, 3, 1, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000001 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 13:42:56'),
(46, 19, 2, 3, 1, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000001 telah lunas. Silakan atur pengiriman atau pengambilan.', 'dibaca', '2026-12-21 13:42:56'),
(47, 21, 2, NULL, 1, 'customer', 'pesanan_dikirim', 'Pesanan Custom Dikirim', 'Pesanan PSN-CUS-00000001 telah dikirim melalui J&T. Silakan cek detail pesanan.', 'dibaca', '2026-12-21 07:43:41'),
(48, 8, 2, NULL, 1, 'admin', 'pesanan_selesai', 'Pesanan Custom Selesai', 'Customer telah mengonfirmasi penerimaan pesanan PSN-CUS-00000001.', 'belum_dibaca', '2026-12-21 13:57:53'),
(49, 12, 2, NULL, 1, 'admin', 'pesanan_selesai', 'Pesanan Custom Selesai', 'Customer telah mengonfirmasi penerimaan pesanan PSN-CUS-00000001.', 'belum_dibaca', '2026-12-21 13:57:53'),
(50, 13, 2, NULL, 1, 'admin', 'pesanan_selesai', 'Pesanan Custom Selesai', 'Customer telah mengonfirmasi penerimaan pesanan PSN-CUS-00000001.', 'belum_dibaca', '2026-12-21 13:57:53'),
(51, 14, 2, NULL, 1, 'admin', 'pesanan_selesai', 'Pesanan Custom Selesai', 'Customer telah mengonfirmasi penerimaan pesanan PSN-CUS-00000001.', 'belum_dibaca', '2026-12-21 13:57:53'),
(52, 16, 2, NULL, 1, 'admin', 'pesanan_selesai', 'Pesanan Custom Selesai', 'Customer telah mengonfirmasi penerimaan pesanan PSN-CUS-00000001.', 'belum_dibaca', '2026-12-21 13:57:53'),
(53, 19, 2, NULL, 1, 'admin', 'pesanan_selesai', 'Pesanan Custom Selesai', 'Customer telah mengonfirmasi penerimaan pesanan PSN-CUS-00000001.', 'dibaca', '2026-12-21 13:57:53'),
(54, 8, NULL, NULL, 2, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-12-21 15:42:09'),
(55, 12, NULL, NULL, 2, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-12-21 15:42:09'),
(56, 13, NULL, NULL, 2, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-12-21 15:42:09'),
(57, 14, NULL, NULL, 2, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-12-21 15:42:09'),
(58, 16, NULL, NULL, 2, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Formal Wear.', 'belum_dibaca', '2026-12-21 15:42:09'),
(59, 19, NULL, NULL, 2, 'admin', 'konfirmasi_request', 'Request Custom Baru', 'Mahesa Ibrahim mengirim request custom untuk kategori Custom Formal Wear.', 'dibaca', '2026-12-21 15:42:09'),
(60, 2, NULL, 4, 2, 'customer', 'request_disetujui', 'Request Custom Disetujui', 'Request custom kategori Custom Formal Wear telah disetujui. Silakan cek tagihan uang muka kamu.', 'dibaca', '2026-12-21 15:43:42'),
(61, 11, NULL, 4, 2, 'kasir', 'bukti_pembayaran', 'Konfirmasi Uang Muka Custom', 'Mahesa Ibrahim mengunggah bukti pembayaran untuk request custom #2.', 'belum_dibaca', '2026-12-21 15:45:09'),
(62, 20, NULL, 4, 2, 'kasir', 'bukti_pembayaran', 'Konfirmasi Uang Muka Custom', 'Mahesa Ibrahim mengunggah bukti pembayaran untuk request custom #2.', 'dibaca', '2026-12-21 15:45:09'),
(63, 2, 3, 4, 2, 'customer', 'pembayaran_berhasil', 'Pembayaran Uang Muka Berhasil', 'Uang muka telah diverifikasi. Pesanan custom telah terbentuk.', 'dibaca', '2026-12-21 15:46:07'),
(64, 1, 3, 4, 2, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 15:46:07'),
(65, 8, 3, 4, 2, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 15:46:07'),
(66, 12, 3, 4, 2, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 15:46:07'),
(67, 13, 3, 4, 2, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 15:46:07'),
(68, 14, 3, 4, 2, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 15:46:07'),
(69, 16, 3, 4, 2, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'belum_dibaca', '2026-12-21 15:46:07'),
(70, 19, 3, 4, 2, 'admin', 'pesanan_baru', 'Pesanan Custom Baru', 'DP telah diverifikasi. Pesanan custom baru siap diproses.', 'dibaca', '2026-12-21 15:46:07'),
(71, 2, 3, NULL, 2, 'customer', 'pesanan_diproses', 'Pesanan Custom Diproses', 'Produksi pesanan PSN-CUS-00000002 telah dimulai.', 'dibaca', '2026-12-21 09:47:05'),
(72, 2, 3, 5, 2, 'customer', 'tagihan_pelunasan', 'Tagihan Pelunasan Custom', 'Produksi pesanan PSN-CUS-00000002 selesai. Silakan lakukan pelunasan.', 'dibaca', '2026-12-21 09:47:14'),
(73, 11, 3, 5, 2, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pelunasan Custom', 'Mahesa Ibrahim mengonfirmasi pelunasan pesanan PSN-CUS-00000002.', 'belum_dibaca', '2026-12-21 15:48:10'),
(74, 20, 3, 5, 2, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pelunasan Custom', 'Mahesa Ibrahim mengonfirmasi pelunasan pesanan PSN-CUS-00000002.', 'dibaca', '2026-12-21 15:48:10'),
(75, 2, 3, 5, 2, 'customer', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pelunasan pesanan PSN-CUS-00000002 telah diverifikasi.', 'dibaca', '2026-12-21 15:49:43'),
(76, 8, 3, 5, 2, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000002 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 15:49:43'),
(77, 12, 3, 5, 2, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000002 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 15:49:43'),
(78, 13, 3, 5, 2, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000002 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 15:49:43'),
(79, 14, 3, 5, 2, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000002 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 15:49:43'),
(80, 16, 3, 5, 2, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000002 telah lunas. Silakan atur pengiriman atau pengambilan.', 'belum_dibaca', '2026-12-21 15:49:43'),
(81, 19, 3, 5, 2, 'admin', 'pembayaran_berhasil', 'Pelunasan Custom Berhasil', 'Pesanan PSN-CUS-00000002 telah lunas. Silakan atur pengiriman atau pengambilan.', 'dibaca', '2026-12-21 15:49:43'),
(82, 2, 3, NULL, 2, 'customer', 'pesanan_siap_diambil', 'Pesanan Custom Siap Diambil', 'Pesanan PSN-CUS-00000002 siap diambil di toko Lavera.', 'dibaca', '2026-12-21 09:50:54'),
(83, 2, 3, NULL, 2, 'customer', 'pesanan_selesai', 'Pesanan Custom Selesai', 'Pengambilan pesanan PSN-CUS-00000002 telah dikonfirmasi.', 'dibaca', '2026-12-21 09:51:05'),
(84, 11, 4, 6, NULL, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim memilih pembayaran tunai untuk PSN-20261221105830-a8228d.', 'belum_dibaca', '2026-12-21 16:58:39'),
(85, 20, 4, 6, NULL, 'kasir', 'pembayaran_tunai', 'Konfirmasi Pembayaran Baru', 'Mahesa Ibrahim memilih pembayaran tunai untuk PSN-20261221105830-a8228d.', 'dibaca', '2026-12-21 16:58:39'),
(86, 2, 4, 6, NULL, 'customer', 'pembayaran_berhasil', 'Konfirmasi Pembayaran Telah Berhasil', 'Pembayaran pesanan PSN-20261221105830-a8228d telah diverifikasi. Kwitansi dapat diakses setelah fitur kwitansi tersedia.', 'dibaca', '2026-12-21 16:59:46'),
(87, 8, 4, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221105830-a8228d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 16:59:46'),
(88, 12, 4, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221105830-a8228d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 16:59:46'),
(89, 13, 4, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221105830-a8228d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 16:59:46'),
(90, 14, 4, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221105830-a8228d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 16:59:46'),
(91, 16, 4, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221105830-a8228d telah lunas dan siap diproses.', 'belum_dibaca', '2026-12-21 16:59:46'),
(92, 19, 4, 6, NULL, 'admin', 'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil', 'Pesanan PSN-20261221105830-a8228d telah lunas dan siap diproses.', 'dibaca', '2026-12-21 16:59:46'),
(93, 2, 4, 6, NULL, 'customer', 'pesanan_diproses', 'Pesanan Diproses', 'Pesanan PSN-20261221105830-a8228d sedang diproses.', 'dibaca', '2026-12-21 11:01:35'),
(94, 2, 4, 6, NULL, 'customer', 'pesanan_siap_diambil', 'Pesanan Siap Diambil', 'Pesanan PSN-20261221105830-a8228d siap diambil di toko.', 'dibaca', '2026-12-21 11:02:13'),
(95, 2, 4, 6, NULL, 'customer', 'pesanan_dikirim', 'Pesanan Sudah Diserahkan', 'Pesanan PSN-20261221105830-a8228d telah diserahkan di toko. Silakan konfirmasi penerimaan untuk menyelesaikan pesanan.', 'dibaca', '2026-12-21 11:03:16'),
(96, 2, 4, NULL, NULL, 'customer', 'pesanan_selesai', 'Pesanan Selesai', 'Terima kasih! Pesanan PSN-20261221105830-a8228d telah diterima. Nota penjualan tersedia melalui notifikasi ini.', 'belum_dibaca', '2026-12-21 17:03:51'),
(97, 8, 4, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221105830-a8228d.', 'belum_dibaca', '2026-12-21 17:03:51'),
(98, 12, 4, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221105830-a8228d.', 'belum_dibaca', '2026-12-21 17:03:51'),
(99, 13, 4, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221105830-a8228d.', 'belum_dibaca', '2026-12-21 17:03:51'),
(100, 14, 4, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221105830-a8228d.', 'belum_dibaca', '2026-12-21 17:03:51'),
(101, 16, 4, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221105830-a8228d.', 'belum_dibaca', '2026-12-21 17:03:51'),
(102, 19, 4, NULL, NULL, 'admin', 'pesanan_selesai', 'Pesanan Diterima Customer', 'Customer telah mengonfirmasi penerimaan pesanan PSN-20261221105830-a8228d.', 'dibaca', '2026-12-21 17:03:51');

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
(16, 'Mira Blouse', 'Blouse navy dengan detail button dan potongan formal casual.', 'Satin silk look, ringan, glossy soft, dan nyaman.', 'S', '215000.00', 23, 8, 'produk_1_1780501341.png', 'produk_2_1780501341.png', 'produk_3_1780501341.png', 'produk_4_1780501341.png', 'Aktif', '2026-06-03 22:42:21'),
(17, 'Sienna Dress', 'Soft satin premium dengan efek jatuh mewah.', 'Dress kuning pastel dengan neckline drape dan silhouette elegant.', 'S', '635000.00', 10, 0, 'produk_1_1780501483.png', 'produk_2_1780501483.png', 'produk_3_1780501483.png', 'produk_4_1780501483.png', 'Aktif', '2026-06-03 22:44:43'),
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
(1, 1, NULL, 2, 'PAY-20261221053649-1', 'pembayaran_pakaian_jadi', 'transfer', '1270000.00', '8e57422e31c85c0264e6b7dfa03ed773.png', 'berhasil', '2026-12-21 05:36:49', '2026-12-21 05:37:40', '2026-12-21 05:41:11'),
(2, 2, 1, 2, 'PAY-DP-00000001', 'uang_muka_custom', 'transfer', '750000.00', 'a0b3729f41ec87ea25a7c5b50898aab3.png', 'berhasil', '2026-12-21 06:52:20', '2026-12-21 07:24:43', '2026-12-21 07:31:26'),
(3, 2, 1, 2, 'PAY-PL-00000002', 'pelunasan_custom', 'transfer', '750000.00', 'a1c2680efc4259a2e135636828b93d80.png', 'berhasil', '2026-12-21 07:38:33', '2026-12-21 07:39:59', '2026-12-21 07:42:56'),
(4, 3, 2, 2, 'PAY-DP-00000002', 'uang_muka_custom', 'transfer', '500000.00', 'dcdbee52711f4624cbd4b0fc361e95ad.jpg', 'berhasil', '2026-12-21 09:43:42', '2026-12-21 09:45:09', '2026-12-21 09:46:07'),
(5, 3, 2, 2, 'PAY-PL-00000003', 'pelunasan_custom', 'cash', '500000.00', NULL, 'berhasil', '2026-12-21 09:47:14', '2026-12-21 09:49:43', '2026-12-21 09:49:43'),
(6, 4, NULL, 2, 'PAY-20261221105830-4', 'pembayaran_pakaian_jadi', 'cash', '197800.00', NULL, 'berhasil', '2026-12-21 10:58:30', '2026-12-21 10:59:46', '2026-12-21 10:59:46');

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
(1, 13, NULL, 'PSN-20261221053649-25762c', '1270000.00', 'pakaian_jadi', 'selesai', 'lunas', 'delivery', 'Jl Imam Bonjol No 25, Kel.Sukatani, Kec.Rajeg, Kab.Tangerang, Banten', 'SiCepat', '2026-12-21 11:36:49', '2026-12-21 12:19:34', 'SC-0987654321'),
(2, 13, 1, 'PSN-CUS-00000001', '1500000.00', 'custom', 'selesai', 'lunas', 'delivery', 'Jl Imam Bonjol No 25, Kel.Sukatani, Kec.Rajeg, Kab.Tangerang, Banten', 'J&T', '2026-12-21 07:31:26', '2026-12-21 07:57:53', 'JT-563829101'),
(3, 2, 2, 'PSN-CUS-00000002', '1000000.00', 'custom', 'selesai', 'lunas', 'pickup', NULL, NULL, '2026-12-21 09:46:07', '2026-12-21 09:51:05', NULL),
(4, 2, NULL, 'PSN-20261221105830-a8228d', '197800.00', 'pakaian_jadi', 'selesai', 'lunas', 'pickup', NULL, NULL, '2026-12-21 16:58:30', '2026-12-21 17:03:51', NULL);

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
(1, 13, 4, 'Saya ingin membuat kaos latihan untuk paskibra dengan rincian ukuran :\r\nS:5\r\nM:3\r\nL:7\r\nXL:1', '10f16f42168c9a1f779db28e1295ecef.png', '6a5e1e5be720c1b01f4ee26c0b18cc17.png', '028be2c021d7289413da103619dbb155.png', '1500000.00', 15, 0, '750000.00', 'Uang Muka Terverifikasi', '2026-12-21 12:26:11'),
(2, 2, 2, 'Saya ingin custom beskap untuk wisuda dengan lingkar dada 90 cm, panjang lengan 100 cm', 'da7e92c00194b948f0c5c3de405ca404.jpg', NULL, NULL, '1000000.00', 8, 0, '500000.00', 'Uang Muka Terverifikasi', '2026-12-21 15:42:09');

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
(2, 'Mahesa Ibrahim', 'Ecaaa', 'mhsaibrahim16@gmail.com', '$2y$10$EF3A.zcsVVOjyulP.rvmhu4nykXOBsnSeMxYikKNgMYHPNyRYatdi', 'customer', '08561234568', 'aktif', '2026-12-21 11:03:35', '2026-05-20 00:58:37', '2026-12-21 17:03:35'),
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
(19, 'Titania Najwa', 'Admin', 'jeha123@gmail.com', '$2y$10$08Up0JZRqvHlg74laJE/VugDpL15//K0au2AE8zCG9y9CBqvnDhRe', 'admin', '081315352350', 'aktif', '2026-12-21 12:11:32', '2026-11-16 19:00:30', '2026-12-21 18:11:32'),
(20, 'Titania Najwa', 'Kasir', 'kasir123@gmail.com', '$2y$10$bwFtLnwL.aA9xeZdrzPEDu8xAGaySU9IQ9tS/uGrs2e5yQTmTCV2e', 'kasir', '081288072224', 'aktif', '2026-12-21 12:21:17', '2026-11-16 19:02:55', '2026-12-21 18:21:17'),
(21, 'Customer', 'Customer', 'customer01@gmail.com', '$2y$10$Ow.E35otenM26wQB1IR7KeAMta4WB0E1pdkFwY1zVXudYLGLuGzgC', 'customer', '081315352350', 'aktif', '2026-12-21 09:02:20', '2026-12-21 11:35:25', '2026-12-21 15:02:20');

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
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_detail_keranjang`
--
ALTER TABLE `tbl_detail_keranjang`
  MODIFY `id_detail_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_detail_pesanan`
--
ALTER TABLE `tbl_detail_pesanan`
  MODIFY `id_detail_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_kasir`
--
ALTER TABLE `tbl_kasir`
  MODIFY `id_kasir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_keranjang`
--
ALTER TABLE `tbl_keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_notifikasi`
--
ALTER TABLE `tbl_notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `tbl_pakaian_jadi`
--
ALTER TABLE `tbl_pakaian_jadi`
  MODIFY `id_pakaian_jadi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_pesanan`
--
ALTER TABLE `tbl_pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_request_custom`
--
ALTER TABLE `tbl_request_custom`
  MODIFY `id_request` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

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
