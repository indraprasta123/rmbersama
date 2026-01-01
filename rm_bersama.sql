-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Okt 2025 pada 05.24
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
-- Database: `rm_bersama`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftarmenu`
--

CREATE TABLE `daftarmenu` (
  `id` int(5) UNSIGNED NOT NULL,
  `nama_menu` varchar(50) NOT NULL,
  `harga` int(10) NOT NULL,
  `stok` int(5) DEFAULT 0,
  `menu_desc` text DEFAULT NULL,
  `foto_menu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `daftarmenu`
--

INSERT INTO `daftarmenu` (`id`, `nama_menu`, `harga`, `stok`, `menu_desc`, `foto_menu`) VALUES
(1, 'Sate Kambing', 50000, 23, 'Daging kambing pilihan yang empuk, dipanggang sempurna dengan bumbu khas dan disajikan dengan sambal kecap yang nikmat.\r\n', '1750221926_fa5401a6af96ab88d82f.jpeg'),
(23, 'Gulai Kambing', 55000, 45, 'Kuah santan kental dengan perpaduan rempah-rempah yang kaya, menghasilkan cita rasa gurih dan lezat di setiap suapan.', '1750222025_65accc6dd87f71ce7e77.jpg'),
(25, 'Tongseng Kambing', 50000, 49, 'Hidangan khas dengan potongan daging kambing yang dimasak dengan kuah manis pedas, lengkap dengan kol dan tomat segar.', '1750222099_277f2a85137918f08d11.jpg'),
(26, 'Nasi Goreng Kambing', 35000, 49, 'Nasi kebuli khas Timur Tengah dengan daging kambing yang gurih dan rempah yang kaya membuat masakan menjadi sedap.', '1750222150_744ec14935be29989a36.jpg'),
(27, 'Rendang Kambing', 45000, 45, 'Olahan daging kambing yang dimasak lama dengan bumbu khas Minang, menghasilkan tekstur lembut dan rasa yang kaya.', '1750222228_3aafa287fd19f27688f0.webp');

-- --------------------------------------------------------

--
-- Struktur dari tabel `datacustomer`
--

CREATE TABLE `datacustomer` (
  `id` int(5) UNSIGNED NOT NULL,
  `nama_customer` varchar(50) NOT NULL,
  `no_hp` varchar(12) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `datacustomer`
--

INSERT INTO `datacustomer` (`id`, `nama_customer`, `no_hp`, `alamat`) VALUES
(1, 'indraprasta df', '085740529930', 'desa bayan'),
(8, 'indraprasta', '085740529930', 'desa kemiri'),
(11, 'indraprasta df', '93029302392', 'Dusun I , RT 03 RW 02 , desa Jrakah , kec. Bayan , kab. Purworejo');

-- --------------------------------------------------------

--
-- Struktur dari tabel `desa`
--

CREATE TABLE `desa` (
  `id` int(10) UNSIGNED NOT NULL,
  `kecamatan_id` int(10) UNSIGNED NOT NULL,
  `nama_desa` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `desa`
--

INSERT INTO `desa` (`id`, `kecamatan_id`, `nama_desa`, `created_at`, `updated_at`) VALUES
(4, 5, 'Bapangsari', NULL, NULL),
(5, 5, 'Bugel', NULL, NULL),
(6, 5, 'Clapar', NULL, NULL),
(7, 5, 'Clapar', NULL, NULL),
(8, 5, 'Dadirejo', NULL, NULL),
(9, 5, 'Durensari', NULL, NULL),
(10, 5, 'Hargorojo', NULL, NULL),
(11, 5, 'Kalirejo', NULL, NULL),
(12, 16, 'Bajangrejo', NULL, NULL),
(13, 16, 'Banyuurip', NULL, NULL),
(14, 16, 'Bencorejo', NULL, NULL),
(15, 16, 'Boro Kulon', NULL, NULL),
(16, 16, 'Boro Wetan', NULL, NULL),
(17, 16, 'Candingasinan', NULL, NULL),
(18, 16, 'Candisari', NULL, NULL),
(19, 16, 'Cengkawakrejo', NULL, NULL),
(20, 16, 'Condongsari', NULL, NULL),
(21, 16, 'Golok', NULL, NULL),
(22, 16, 'Kertosono', NULL, NULL),
(23, 16, 'Kledung Karangdalem', NULL, NULL),
(24, 16, 'Kledung Kradenan', NULL, NULL),
(25, 16, 'Kliwonan', NULL, NULL),
(26, 16, 'Malangrejo', NULL, NULL),
(27, 16, 'Pakisrejo', NULL, NULL),
(28, 16, 'Sawit', NULL, NULL),
(29, 16, 'SeboroKrapyak', NULL, NULL),
(30, 16, 'Sokowaten', NULL, NULL),
(31, 16, 'Sumber Sari', NULL, NULL),
(32, 17, 'Bandung Kidul', NULL, NULL),
(33, 17, 'Bandungrejo', NULL, NULL),
(34, 17, 'Banjarejo', NULL, NULL),
(35, 17, 'Bayan', NULL, NULL),
(36, 17, 'Besole', NULL, NULL),
(37, 17, 'Botodalem', NULL, NULL),
(38, 17, 'Botorejo', NULL, NULL),
(39, 17, 'Bringin', NULL, NULL),
(40, 17, 'Dewi', NULL, NULL),
(41, 17, 'Dukuhrejo', NULL, NULL),
(42, 17, 'Grantung', NULL, NULL),
(43, 17, 'Jatingarang', NULL, NULL),
(44, 17, 'Jono', NULL, NULL),
(45, 17, 'Jrakah', NULL, NULL),
(46, 17, 'Kalimiru', NULL, NULL),
(47, 17, 'Ketiwijayan', NULL, NULL),
(48, 17, 'Krandegan', NULL, NULL),
(49, 17, 'Pekutan', NULL, NULL),
(50, 17, 'PogungJuruTengah', NULL, NULL),
(51, 17, 'PogungKalangan', NULL, NULL),
(52, 17, 'Pogungrejo', NULL, NULL),
(53, 17, 'Puvangagung', NULL, NULL),
(54, 17, 'Sambeng', NULL, NULL),
(55, 17, 'Tangkisan', NULL, NULL),
(56, 17, 'Tanjungrejo', NULL, NULL),
(57, 18, 'Bener', NULL, NULL),
(58, 18, 'Benowo', NULL, NULL),
(59, 18, 'Bleber', NULL, NULL),
(60, 18, 'Cacaban', NULL, NULL),
(61, 18, 'Guntur', NULL, NULL),
(62, 18, 'Kaliboto', NULL, NULL),
(63, 18, 'Kalijambe', NULL, NULL),
(64, 18, 'Kalitapas', NULL, NULL),
(65, 18, 'Kaliurip', NULL, NULL),
(66, 18, 'Kamijaro', NULL, NULL),
(67, 19, 'Blimbing', NULL, NULL),
(68, 19, 'Brondong', NULL, NULL),
(69, 19, 'Brunorejo', NULL, NULL),
(70, 19, 'Brunosari', NULL, NULL),
(71, 19, 'Cepedak', NULL, NULL),
(72, 19, 'Gowong', NULL, NULL),
(73, 19, 'Gunung Condong', NULL, NULL),
(74, 19, 'Kaliwungu', NULL, NULL),
(75, 19, 'Kambangan', NULL, NULL),
(76, 19, 'Tegalsari', NULL, NULL),
(77, 19, 'Puspo', NULL, NULL),
(78, 20, 'Lugosobo', NULL, NULL),
(79, 20, 'Bendosari', NULL, NULL),
(80, 20, 'Gebang', NULL, NULL),
(81, 20, 'Gintungan', NULL, NULL),
(82, 20, 'Kalitengek', NULL, NULL),
(83, 20, 'Kemiri', NULL, NULL),
(84, 20, 'Kragilan', NULL, NULL),
(85, 20, 'Kroyo', NULL, NULL),
(86, 20, 'Mlaran', NULL, NULL),
(87, 20, 'Ngaglik', NULL, NULL),
(88, 20, 'Ngemplak', NULL, NULL),
(89, 20, 'Pakem', NULL, NULL),
(90, 20, 'Pelutan', NULL, NULL),
(91, 20, 'Penungkulan', NULL, NULL),
(92, 20, 'Seren', NULL, NULL),
(93, 20, 'Winong', NULL, NULL),
(94, 21, 'Aglik', NULL, NULL),
(95, 21, 'Bakurejo', NULL, NULL),
(96, 21, 'Banyuyoso', NULL, NULL),
(97, 21, 'Bendungan', NULL, NULL),
(98, 21, 'Duduwetan', NULL, NULL),
(99, 21, 'DuduKulon', NULL, NULL),
(100, 21, 'Grabag', NULL, NULL),
(101, 21, 'Purwodadi', NULL, NULL),
(102, 21, 'Tegalrejo', NULL, NULL),
(103, 21, 'Tulusrejo', NULL, NULL),
(104, 21, 'Ketawangrejo', NULL, NULL),
(105, 21, 'Rowodadi', NULL, NULL),
(106, 21, 'Tunggulrejo', NULL, NULL),
(107, 21, 'Ukirsari', NULL, NULL),
(108, 21, 'Wonoenggal', NULL, NULL),
(109, 22, 'Donorejo', NULL, NULL),
(110, 22, 'Gunungwangi', NULL, NULL),
(111, 22, 'Hardimulyo', NULL, NULL),
(112, 22, 'Kaliharjo', NULL, NULL),
(113, 22, 'Kedunggubah', NULL, NULL),
(114, 22, 'Ngadirejo', NULL, NULL),
(115, 22, 'Ngaran', NULL, NULL),
(116, 22, 'Pandanrejo', NULL, NULL),
(117, 22, 'Pucungroto', NULL, NULL),
(118, 22, 'Purbowono', NULL, NULL),
(119, 23, 'Bedono', NULL, NULL),
(120, 23, 'Dilem', NULL, NULL),
(121, 23, 'Gedong', NULL, NULL),
(122, 23, 'Gesikan', NULL, NULL),
(123, 23, 'Girirejo', NULL, NULL),
(124, 23, 'Girimulyo', NULL, NULL),
(125, 23, 'Kaliurip', NULL, NULL),
(126, 23, 'Kemiri', NULL, NULL),
(127, 23, 'Kroyo', NULL, NULL),
(128, 23, 'Rejosari', NULL, NULL),
(129, 23, 'Winong', NULL, NULL),
(130, 23, 'Sutoragan', NULL, NULL),
(131, 23, 'Turus', NULL, NULL),
(132, 23, 'Waled', NULL, NULL),
(133, 23, 'Wanurejo', NULL, NULL),
(134, 23, 'Winong', NULL, NULL),
(135, 23, 'Wonosuko', NULL, NULL),
(136, 24, 'Bandung', NULL, NULL),
(137, 24, 'Bayem', NULL, NULL),
(138, 24, 'Keterban', NULL, NULL),
(139, 24, 'Kutoarjo', NULL, NULL),
(140, 24, 'Semawung', NULL, NULL),
(141, 24, 'Kaligesing', NULL, NULL),
(142, 24, 'Karangrejo', NULL, NULL),
(143, 24, 'Karangwuluh', NULL, NULL),
(144, 24, 'Kebondalem', NULL, NULL),
(145, 24, 'Majir', NULL, NULL),
(146, 24, 'Pacor', NULL, NULL),
(147, 24, 'Pringgowijayan', NULL, NULL),
(148, 24, 'Purwosari', NULL, NULL),
(149, 24, 'Suren', NULL, NULL),
(150, 24, 'Sidarum', NULL, NULL),
(151, 24, 'Tepuskulon', NULL, NULL),
(152, 24, 'Tunggorono', NULL, NULL),
(153, 24, 'Tusirno', NULL, NULL),
(154, 24, 'Wirun', NULL, NULL),
(155, 25, 'Banyuasin', NULL, NULL),
(156, 25, 'Guyangan', NULL, NULL),
(157, 25, 'Jetis', NULL, NULL),
(158, 25, 'Kaliglagah', NULL, NULL),
(159, 25, 'Kalinongko', NULL, NULL),
(160, 25, 'Loano', NULL, NULL),
(161, 25, 'Maron', NULL, NULL),
(162, 25, 'Mudalrejo', NULL, NULL),
(163, 25, 'Ngargosari', NULL, NULL),
(164, 25, 'Rimun', NULL, NULL),
(165, 25, 'Sedayu', NULL, NULL),
(166, 25, 'Tepansari', NULL, NULL),
(167, 25, 'Tridadi', NULL, NULL),
(168, 25, 'Trirejo', NULL, NULL),
(169, 27, 'Blekatuk', NULL, NULL),
(170, 27, 'Brengkol', NULL, NULL),
(171, 27, 'Dlisen Kulon', NULL, NULL),
(172, 27, 'Dlisen wetan', NULL, NULL),
(173, 27, 'Girigondo', NULL, NULL),
(174, 29, 'Banjarsari', NULL, NULL),
(175, 29, 'Blendung', NULL, NULL),
(176, 29, 'Bongkot', NULL, NULL),
(177, 29, 'Bragolan', NULL, NULL),
(178, 29, 'Bubutan', NULL, NULL),
(179, 29, 'Gedangan', NULL, NULL),
(180, 29, 'Geparang', NULL, NULL),
(181, 29, 'Gesing', NULL, NULL),
(182, 29, 'Gyangan', NULL, NULL),
(183, 29, 'Jatikontal', NULL, NULL),
(184, 29, 'jatimalang', NULL, NULL),
(185, 29, 'Jenar', NULL, NULL),
(186, 29, 'Jogoboyo', NULL, NULL),
(187, 29, 'Karanganyar', NULL, NULL),
(188, 29, 'Karangmulyo', NULL, NULL),
(189, 29, 'Karangsari', NULL, NULL),
(190, 29, 'Kebonsari', NULL, NULL),
(191, 29, 'Keduren', NULL, NULL),
(192, 29, 'Sidoharjo', NULL, NULL),
(193, 29, 'Sukomanah', NULL, NULL),
(194, 28, 'Baledono', NULL, NULL),
(195, 28, 'Cangkrep kidul', NULL, NULL),
(196, 28, 'Doplang', NULL, NULL),
(197, 28, 'Kedungsari', NULL, NULL),
(198, 28, 'Keseneng', NULL, NULL),
(199, 28, 'Mranti', NULL, NULL),
(200, 28, 'Mudal', NULL, NULL),
(201, 28, 'Pangenrejo', NULL, NULL),
(202, 28, 'Pangen juru tengah', NULL, NULL),
(203, 28, 'Tambakrejo', NULL, NULL),
(204, 28, 'Brenggong', NULL, NULL),
(205, 28, 'Purworejo', NULL, NULL),
(206, 28, 'Ganggeng', NULL, NULL),
(207, 28, 'Semawung', NULL, NULL),
(208, 28, 'Sidorejo', NULL, NULL),
(209, 28, 'Sudimoro', NULL, NULL),
(210, 28, 'Wonoroto', NULL, NULL),
(211, 28, 'Wonotulus', NULL, NULL),
(212, 30, 'Andong', NULL, NULL),
(213, 30, 'Binangun', NULL, NULL),
(214, 30, 'Butuh', NULL, NULL),
(215, 30, 'Dlangu', NULL, NULL),
(216, 30, 'Kaliwatu', NULL, NULL),
(217, 30, 'Kedungmulyo', NULL, NULL),
(218, 30, 'Kedungsari', NULL, NULL),
(219, 30, 'Langenrerjo', NULL, NULL),
(220, 30, 'Rowodadi', NULL, NULL),
(221, 30, 'Sidomulyo', NULL, NULL),
(222, 30, 'Sruwohrejo', NULL, NULL),
(223, 30, 'Wonodadi', NULL, NULL),
(224, 30, 'Wonorejokulon', NULL, NULL),
(225, 30, 'Wonorejowetan', NULL, NULL),
(226, 30, 'Tlogorejo', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kecamatan`
--

CREATE TABLE `kecamatan` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_kecamatan` varchar(100) NOT NULL,
  `ongkir` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kecamatan`
--

INSERT INTO `kecamatan` (`id`, `nama_kecamatan`, `ongkir`, `created_at`, `updated_at`) VALUES
(5, 'Bagelen', 6000, NULL, NULL),
(16, 'Banyuurip', 4000, NULL, NULL),
(17, 'Bayan', 26000, NULL, NULL),
(18, 'Bener', 28000, NULL, NULL),
(19, 'Bruno', 30000, NULL, NULL),
(20, 'Gebang', 8000, NULL, NULL),
(21, 'Grabag', 18000, NULL, NULL),
(22, 'Kaligesing', 14000, NULL, NULL),
(23, 'Kemiri', 32000, NULL, NULL),
(24, 'Kutoarjo', 10000, NULL, NULL),
(25, 'Loano', 16000, NULL, NULL),
(26, 'Ngombol', 22000, NULL, NULL),
(27, 'Pituruh', 24000, NULL, NULL),
(28, 'Purworejo', 1000, NULL, NULL),
(29, 'Purwodadii', 2000, NULL, NULL),
(30, 'Butuh', 20000, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int(5) UNSIGNED NOT NULL,
  `user_id` int(5) UNSIGNED NOT NULL,
  `produk_id` int(5) UNSIGNED NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `jenis` enum('makanan','minuman','aqiqah') NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id`, `user_id`, `produk_id`, `nama_produk`, `harga`, `foto`, `jenis`, `jumlah`, `created_at`) VALUES
(15, 5, 23, 'Gulai Kambing', 55000, '1750222025_65accc6dd87f71ce7e77.jpg', 'makanan', 3, '2025-06-24 09:15:27'),
(19, 5, 1, 'Es Teh', 3000, '1750666771_40301c45ed6cbeb939a0.jpg', 'minuman', 2, '2025-06-24 22:45:10'),
(20, 5, 2, 'Es Jeruk ', 4000, '1750666830_0ff0331a2275e6a653b7.jpg', 'minuman', 1, '2025-06-24 22:56:06'),
(21, 6, 3, 'Kopi Susu', 4000, '1750666867_055b30ef997dbe95c1af.jpg', 'minuman', 3, '2025-06-26 01:15:02'),
(25, 2, 2, 'Es Jeruk ', 4000, '1750666830_0ff0331a2275e6a653b7.jpg', 'minuman', 1, '2025-07-03 08:47:11'),
(35, 2, 25, 'Tongseng Kambing', 50000, '1750222099_277f2a85137918f08d11.jpg', 'makanan', 1, '2025-07-03 23:29:09'),
(37, 2, 1, 'Sate Kambing', 50000, '1750221926_fa5401a6af96ab88d82f.jpeg', 'makanan', 1, '2025-07-03 23:34:15'),
(40, 2, 1, 'Es Teh', 3000, '1750666771_40301c45ed6cbeb939a0.jpg', 'minuman', 1, '2025-07-04 01:45:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konfirmasi`
--

CREATE TABLE `konfirmasi` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaksi_id` int(10) UNSIGNED NOT NULL,
  `nama_rekening` varchar(100) NOT NULL,
  `transfer_ke` varchar(100) NOT NULL,
  `tanggal_transfer` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `bukti` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `konfirmasi`
--

INSERT INTO `konfirmasi` (`id`, `transaksi_id`, `nama_rekening`, `transfer_ke`, `tanggal_transfer`, `jumlah`, `bukti`, `created_at`, `updated_at`) VALUES
(12, 25, 'PAIJO', 'BCA', '0000-00-00', 50000, '1751739206_53a531548c06470a37f6.jpg', '2025-07-05 18:13:26', '2025-07-05 18:13:26'),
(13, 27, 'Indraprasta', 'BRI', '0000-00-00', 50000, '1751784668_d2b17e35fdedc9f4f81d.jpg', '2025-07-06 06:51:08', '2025-07-06 06:51:08'),
(14, 29, 'PAIJO', 'BCA', '0000-00-00', 50000, '1751814637_e64cd93601be2a1d9ada.jpeg', '2025-07-06 15:10:37', '2025-07-06 15:10:37'),
(15, 28, '-', '-', '2025-07-07', 0, '1751853345_3dd6075ce34b815d3180.jpeg', '2025-07-07 01:55:45', '2025-07-07 01:55:45'),
(16, 30, 'Faydaa', 'Shopeepay', '0000-00-00', 50000, '1751853394_370f316b6cd1485849f1.jpeg', '2025-07-07 01:56:34', '2025-07-07 01:56:34'),
(17, 31, 'Indraprasta D.F', 'Shopeepay', '0000-00-00', 180000, '1751873573_07b82b7bd4a8a685b242.jpeg', '2025-07-07 07:32:53', '2025-07-07 07:32:53'),
(18, 32, '-', '-', '2025-07-08', 0, '1752165900_00d6c13390834909e1ad.png', '2025-07-08 07:24:22', '2025-07-10 16:45:00'),
(19, 33, 'rudi', 'BRI', '0000-00-00', 500000, '1751964000_754352cf80e08e8ddc29.png', '2025-07-08 08:40:00', '2025-07-08 08:40:00'),
(20, 36, 'Master', 'BCA', '2025-07-10', 110, '1752158472_6dfab139cfc4c9db6224.jpeg', '2025-07-09 16:25:46', '2025-07-10 14:41:12'),
(21, 36, '-', '-', '2025-07-10', 0, '1752157585_4b5a0a1f945f10da787b.jpeg', '2025-07-10 14:26:25', '2025-07-10 14:26:25'),
(22, 37, 'master kitaa', 'Shopeepay', '0000-00-00', 105, '1752165104_49a87f4322986a720162.jpeg', '2025-07-10 16:31:44', '2025-07-10 16:31:44'),
(23, 38, 'yuyu', 'Shopeepay', '0000-00-00', 118, '1752167516_b15737c2c03733bc4526.jpeg', '2025-07-10 17:11:56', '2025-07-10 17:11:56'),
(24, 26, '-', '-', '2025-07-10', 0, '1752168239_b1d1af8cbede225911f9.jpeg', '2025-07-10 17:23:59', '2025-07-10 17:23:59'),
(25, 38, '-', '-', '2025-07-10', 0, '1752168311_17c30ac5d47883489d08.jpg', '2025-07-10 17:25:11', '2025-07-10 17:25:11'),
(26, 40, 'Indraprasta D.F', 'Shopeepay', '0000-00-00', 1700, '1752208699_88bdbe92968e214d2361.jpg', '2025-07-11 04:38:19', '2025-07-11 04:38:19'),
(27, 39, '-', '-', '2025-07-11', 0, '1752212542_d3db0869942d16233529.jpeg', '2025-07-11 05:42:22', '2025-07-11 05:42:22'),
(28, 43, 'Indraprasta D.F', 'BCA', '0000-00-00', 144, '1752214138_e15ff96a4c46987af780.jpg', '2025-07-11 06:08:58', '2025-07-11 06:08:58'),
(29, 42, '-', '-', '2025-07-11', 0, '1752215108_cd71bc760fd6a472911f.png', '2025-07-11 06:25:08', '2025-07-11 06:25:08'),
(30, 44, '-', '-', '2025-07-11', 0, '1752243803_7bf4bda4d6b095b9f541.png', '2025-07-11 14:23:23', '2025-07-11 14:23:23'),
(31, 45, '-', '-', '2025-07-11', 0, '1752244615_2c9d0986c88d4aec9ec6.jpg', '2025-07-11 14:36:56', '2025-07-11 14:36:56'),
(32, 52, 'PAIJO', 'BRI', '0000-00-00', 1754, '1752298459_c932b40e48fea3d106d3.jpg', '2025-07-12 05:34:19', '2025-07-12 05:34:19'),
(33, 58, '-', '-', '2025-07-12', 0, '1752331976_288552ef33c98c8455cd.png', '2025-07-12 14:52:56', '2025-07-12 14:52:56'),
(34, 59, 'Indraprasta D.F', 'BRI', '0000-00-00', 1700, '1752332468_f67a8418d1bfbe644f7a.jpg', '2025-07-12 15:01:08', '2025-07-12 15:01:08'),
(35, 60, '-', '-', '2025-07-14', 0, '1752462674_8a1c45db510028e0f265.png', '2025-07-14 03:11:14', '2025-07-14 03:11:14'),
(36, 61, '-', '-', '2025-07-14', 0, '1752462937_6ce6922a5b7ab604aa75.jpg', '2025-07-14 03:15:37', '2025-07-14 03:15:37'),
(37, 62, '-', '-', '2025-07-14', 0, '1752463971_beb0e5dccb5e22326333.jpeg', '2025-07-14 03:32:51', '2025-07-14 03:32:51'),
(38, 63, 'PAIJO', 'BCA', '0000-00-00', 1754, '1752464815_9a3512cdd0d1d359a61f.jpg', '2025-07-14 03:46:55', '2025-07-14 03:46:55'),
(39, 64, '-', '-', '2025-07-14', 0, '1752465990_075be95b2f490cefaca2.webp', '2025-07-14 04:06:31', '2025-07-14 04:06:31'),
(40, 65, '-', '-', '2025-07-14', 0, '1752466565_d762f8f5ecc3c711b245.png', '2025-07-14 04:16:05', '2025-07-14 04:16:05'),
(41, 66, '-', '-', '2025-07-14', 0, '1752476940_4f9d9d5fd8f3230d68d1.jpg', '2025-07-14 07:09:00', '2025-07-14 07:09:00'),
(42, 67, '-', '-', '2025-07-14', 0, '1752478526_5fbeec172c81648eae39.png', '2025-07-14 07:35:26', '2025-07-14 07:35:26'),
(43, 68, 'PAIJO', 'BCA', '0000-00-00', 1755, '1752478804_a3ef5f225ee14ee22729.jpeg', '2025-07-14 07:40:04', '2025-07-14 07:40:04'),
(44, 69, 'Indraprasta D.F', 'BCA', '0000-00-00', 106, '1752486917_0ac5668fe34df54c3825.jpg', '2025-07-14 09:55:17', '2025-07-14 09:55:17'),
(45, 70, 'PAIJO', 'BCA', '0000-00-00', 118, '1753449767_f4d71f12cd0689f82098.png', '2025-07-25 13:22:47', '2025-07-25 13:22:47'),
(46, 72, 'PAIJO', 'BCA', '0000-00-00', 110, '1754839715_6adb1c95e9e8a9d412f0.jpeg', '2025-08-10 15:28:35', '2025-08-10 15:28:35'),
(47, 73, 'Indraprasta', 'BRI', '0000-00-00', 104, '1754841419_5010db4197d29ec9a2d5.jpeg', '2025-08-10 15:56:59', '2025-08-10 15:56:59'),
(48, 41, '-', '-', '2025-08-11', 0, '1754887547_3313386ccb6a64016e39.png', '2025-08-11 04:45:47', '2025-08-11 04:45:47'),
(49, 75, 'Indraprasta D.F', 'BRI', '0000-00-00', 118, '1755792146_865d0a41e0cfcd5d37df.png', '2025-08-21 16:02:26', '2025-08-21 16:02:26'),
(50, 77, 'Indraprasta D.F', 'Shopeepay', '0000-00-00', 135, '1756185462_48ffe1fba95d08c862c5.jpg', '2025-08-26 05:17:42', '2025-08-26 05:17:42'),
(51, 78, 'PAIJO', 'BRI', '0000-00-00', 146, '1756452165_a119cab0f6a3a646cee8.jpeg', '2025-08-29 07:22:45', '2025-08-29 07:22:45'),
(52, 79, 'Indraprasta D.F', 'Shopeepay', '0000-00-00', 102, '1756452714_bd8ee2351545bdefe2a6.jpeg', '2025-08-29 07:31:54', '2025-08-29 07:31:54'),
(53, 80, '-', '-', '2025-08-29', 0, '1756454141_e118e73123836807e5c3.jpg', '2025-08-29 07:55:41', '2025-08-29 07:55:41'),
(54, 84, 'roni saputra', 'BRI', '0000-00-00', 238, '1756459368_efe634aa8d40c096c07c.jpeg', '2025-08-29 09:22:48', '2025-08-29 09:22:48'),
(55, 85, 'Roni saputra', 'BRI', '0000-00-00', 262, '1756460237_a1c4be8a6342dda8697e.jpeg', '2025-08-29 09:37:17', '2025-08-29 09:37:17'),
(56, 88, 'Indraprasta D.F', 'Shopeepay', '0000-00-00', 158, '1757385152_9ae3667d50d6800eed24.jpeg', '2025-09-09 02:32:32', '2025-09-09 02:32:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loginadmin`
--

CREATE TABLE `loginadmin` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(20) NOT NULL,
  `user_nama` varchar(20) NOT NULL,
  `user_email` varchar(50) NOT NULL,
  `user_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loginadmin`
--

INSERT INTO `loginadmin` (`id`, `username`, `user_nama`, `user_email`, `user_password`) VALUES
(1, 'admin', 'Indraprasta', 'admin@admin.com', '$2y$10$UVR0mydLA4gb86fw6qbwz.sBSxRGTJSEnlIQcJ09609rsY1bVvoq2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menuminuman`
--

CREATE TABLE `menuminuman` (
  `id` int(5) UNSIGNED NOT NULL,
  `nama_menuMinuman` varchar(50) NOT NULL,
  `harga_minuman` int(20) NOT NULL,
  `stok` int(5) DEFAULT 0,
  `menu_descMinuman` text NOT NULL,
  `foto_minuman` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menuminuman`
--

INSERT INTO `menuminuman` (`id`, `nama_menuMinuman`, `harga_minuman`, `stok`, `menu_descMinuman`, `foto_minuman`) VALUES
(1, 'Es Teh', 3000, 43, 'Kesegaran teh pilihan dengan rasa manis yang pas, cocok untuk menemani hidangan Anda..', '1750666771_40301c45ed6cbeb939a0.jpg'),
(2, 'Es Jeruk ', 4000, 47, 'Minuman segar dari jeruk asli yang kaya vitamin C, memberikan kesegaran alami.', '1750666830_0ff0331a2275e6a653b7.jpg'),
(3, 'Kopi Susu', 4000, 47, '', '1756436433_8d07d640e942f9a29ff8.jpg'),
(4, 'Kopi Hitam Tubruk', 3000, 45, 'Kopi khas Indonesia dengan cita rasa kuat dan aroma yang menggugah semangat', '1750666898_b65ae08b830658fb9006.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2025-06-10-033349', 'App\\Database\\Migrations\\Post', 'default', 'App', 1749571645, 1),
(2, '2025-06-10-153901', 'App\\Database\\Migrations\\LoginAdmin', 'default', 'App', 1749571645, 1),
(3, '2025-06-10-155051', 'App\\Database\\Migrations\\DataDaftarMenu', 'default', 'App', 1749572129, 2),
(4, '2025-06-10-155345', 'App\\Database\\Migrations\\DataPesanan', 'default', 'App', 1749572129, 2),
(5, '2025-06-10-155345', 'App\\Database\\Migrations\\Pesanan', 'default', 'App', 1749614779, 3),
(6, '2025-06-11-063528', 'App\\Database\\Migrations\\DataCustomer', 'default', 'App', 1749623962, 4),
(7, '2025-06-11-144331', 'App\\Database\\Migrations\\UserAkun', 'default', 'App', 1749653374, 5),
(8, '2025-06-11-151347', 'App\\Database\\Migrations\\UserAkun', 'default', 'App', 1749655372, 6),
(9, '2025-06-12-075608', 'App\\Database\\Migrations\\AddColoumnDaftarMenuTable', 'default', 'App', 1749715359, 7),
(10, '2025-06-12-104406', 'App\\Database\\Migrations\\LoginAdmin', 'default', 'App', 1749725155, 8),
(11, '2025-06-12-145913', 'App\\Database\\Migrations\\UserLogin', 'default', 'App', 1749740810, 9),
(12, '2025-06-15-185647', 'App\\Database\\Migrations\\RemoveColoumnPesanan', 'default', 'App', 1750014600, 10),
(13, '2025-06-16-085839', 'App\\Database\\Migrations\\MenuMinuman', 'default', 'App', 1750065337, 11),
(14, '2025-06-16-090532', 'App\\Database\\Migrations\\PaketAqiqah', 'default', 'App', 1750065337, 11),
(16, '2025-06-17-154345', 'App\\Database\\Migrations\\MenuMinuman', 'default', 'App', 1750643866, 12),
(17, '2025-06-23-014721', 'App\\Database\\Migrations\\Keranjang', 'default', 'App', 1750643987, 13),
(18, '2025-06-30-071151', 'App\\Database\\Migrations\\Transaksi', 'default', 'App', 1751268373, 14),
(19, '2025-06-30-150922', 'App\\Database\\Migrations\\AddNoHpToUserLogin', 'default', 'App', 1751296209, 15),
(20, '2025-07-01-075257', 'App\\Database\\Migrations\\KonfirmasiPembayaran', 'default', 'App', 1751561010, 16),
(21, '2025-07-03-155918', 'App\\Database\\Migrations\\RiwayatPesanan', 'default', 'App', 1751561010, 16),
(22, '2025-07-03-164724', 'App\\Database\\Migrations\\RiwayatPesanan', 'default', 'App', 1751561269, 17),
(23, '2025-07-03-170628', 'App\\Database\\Migrations\\RiwayatPesanan', 'default', 'App', 1751562409, 18),
(24, '2025-07-04-133312', 'App\\Database\\Migrations\\TransaksiAdmin', 'default', 'App', 1751636862, 19),
(25, '2025-07-04-154508', 'App\\Database\\Migrations\\AddBuktiPembayaranToTransaksi', 'default', 'App', 1751645053, 20),
(26, '2025-07-05-053302', 'App\\Database\\Migrations\\Konfirmasi', 'default', 'App', 1751693740, 21),
(27, '2025-07-05-074154', 'App\\Database\\Migrations\\AddBuktiToTransaksi', 'default', 'App', 1751721623, 22),
(28, '2025-07-08-160018', 'App\\Database\\Migrations\\Kecamatan', 'default', 'App', 1751990553, 23),
(29, '2025-07-08-160025', 'App\\Database\\Migrations\\Desa', 'default', 'App', 1751990554, 23),
(30, '2025-07-09-151503', 'App\\Database\\Migrations\\UpdateTransaksiDanKonfirmasi', 'default', 'App', 1752076324, 24),
(31, '2025-07-11-041511', 'App\\Database\\Migrations\\AddBuktiUlangToTransaksi', 'default', 'App', 1752207498, 25),
(32, '2025-07-11-042503', 'App\\Database\\Migrations\\AddBuktiUlangToTransaksi', 'default', 'App', 1752207921, 26),
(33, '2025-07-11-135728', 'App\\Database\\Migrations\\AddStokToAllProdukTables', 'default', 'App', 1752242372, 27),
(34, '2025-07-12-053638', 'App\\Database\\Migrations\\AddProdukidJenisToRiwayatpesanan', 'default', 'App', 1752298738, 28),
(35, '2025-07-12-055258', 'App\\Database\\Migrations\\Test', 'default', 'App', 1752299677, 29),
(36, '2025-07-14-032214', 'App\\Database\\Migrations\\AddKategoriToRiwayatPesanan', 'default', 'App', 1752463500, 30),
(37, '2025-09-08-074144', 'App\\Database\\Migrations\\CreateSupirTable', 'default', 'App', 1757317424, 31),
(38, '2025-09-08-074241', 'App\\Database\\Migrations\\AddFotoDiterimaToTransaksi', 'default', 'App', 1757318466, 32);

-- --------------------------------------------------------

--
-- Struktur dari tabel `paketaqiqah`
--

CREATE TABLE `paketaqiqah` (
  `id` int(5) UNSIGNED NOT NULL,
  `nama_aqiqah` varchar(50) NOT NULL,
  `harga_aqiqah` int(20) NOT NULL,
  `stok` int(5) DEFAULT 0,
  `desc_aqiqah` text NOT NULL,
  `foto_aqiqah` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `paketaqiqah`
--

INSERT INTO `paketaqiqah` (`id`, `nama_aqiqah`, `harga_aqiqah`, `stok`, `desc_aqiqah`, `foto_aqiqah`) VALUES
(1, 'Aqiqah Paket Premium', 2150000, 2, 'Isi Dalam Paket :\r\n50 Porsi \r\nMenu Olahan Daging: Sate Kambing, Gulai Kambing, Tongseng Kambing, Rendang Kambing.\r\nNasi Kebuli \r\nPisang Cavendish\r\nKerupuk Udang\r\nAcar Kebuli\r\nLalapan\r\nAir Mineral\r\nSambal\r\nAlat Makan\r\nBox Thinwall\r\nBox Kardus Premium\r\nGoodie Bag\r\nKartu Ucapan', '1750228064_9ea9a3fbf48a37210a05.jpg'),
(2, 'Aqiqah Paket Kebuli Basmati', 1700000, 2, 'Isi Dalam Paket\r\n40 Porsi\r\nMenu Olahan Daging: Sate Kambing, Gulai Kambing, Tongseng Kambing, Rendang Kambing.\r\nNasi Kebuli\r\nKerupuk Udang\r\nLalapan\r\nAir Mineral\r\nSambal\r\nKartu Ucapan', '1750228861_bd18622ba1bd1f8bc965.jpg'),
(3, 'Aqiqah Paket Spesial', 1550000, 2, 'Isi Dalam Paket: \r\n40 Porsi\r\nMenu Olahan Daging: Sate Kambing, Gulai Kambing, Tongseng Kambing, Rendang Kambing.\r\nNasi Putih\r\nKerupuk\r\nLalapan\r\nAir Mineral \r\nSambal\r\nKartu Ucapan', '1750229013_cc6f0ea2f8b917d6a0c8.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(5) UNSIGNED NOT NULL,
  `menu_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `menu_id`) VALUES
(5, 1),
(11, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayatpesanan`
--

CREATE TABLE `riwayatpesanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaksi_id` int(10) UNSIGNED NOT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `kategori` varchar(20) DEFAULT NULL,
  `jenis` varchar(20) DEFAULT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayatpesanan`
--

INSERT INTO `riwayatpesanan` (`id`, `transaksi_id`, `produk_id`, `kategori`, `jenis`, `nama_produk`, `foto`, `harga`, `jumlah`, `subtotal`) VALUES
(85, 65, NULL, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 1, 50000),
(86, 65, NULL, 'minuman', NULL, 'Es Teh', '1750666771_40301c45ed6cbeb939a0.jpg', 3000, 1, 3000),
(87, 65, NULL, 'aqiqah', NULL, 'Aqiqah Paket Kebuli Basmati', '1750228861_bd18622ba1bd1f8bc965.jpg', 1700000, 1, 1700000),
(88, 66, NULL, 'makanan', NULL, 'Gulai Kambing', '1750222025_65accc6dd87f71ce7e77.jpg', 55000, 1, 55000),
(89, 66, NULL, 'minuman', NULL, 'Es Jeruk ', '1750666830_0ff0331a2275e6a653b7.jpg', 4000, 1, 4000),
(90, 66, NULL, 'aqiqah', NULL, 'Aqiqah Paket Spesial', '1750229013_cc6f0ea2f8b917d6a0c8.jpg', 1550000, 1, 1550000),
(91, 67, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 1, 50000),
(92, 67, 2, 'minuman', NULL, 'Es Jeruk ', '1750666830_0ff0331a2275e6a653b7.jpg', 4000, 1, 4000),
(93, 67, 2, 'aqiqah', NULL, 'Aqiqah Paket Kebuli Basmati', '1750228861_bd18622ba1bd1f8bc965.jpg', 1700000, 1, 1700000),
(94, 68, 23, 'makanan', NULL, 'Gulai Kambing', '1750222025_65accc6dd87f71ce7e77.jpg', 55000, 1, 55000),
(95, 68, 2, 'aqiqah', NULL, 'Aqiqah Paket Kebuli Basmati', '1750228861_bd18622ba1bd1f8bc965.jpg', 1700000, 1, 1700000),
(96, 69, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 2, 100000),
(97, 69, 1, 'minuman', NULL, 'Es Teh', '1750666771_40301c45ed6cbeb939a0.jpg', 3000, 2, 6000),
(98, 70, 23, 'makanan', NULL, 'Gulai Kambing', '1750222025_65accc6dd87f71ce7e77.jpg', 55000, 2, 110000),
(99, 70, 3, 'minuman', NULL, 'Kopi Susu', '1750666867_055b30ef997dbe95c1af.jpg', 4000, 2, 8000),
(100, 71, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 2, 100000),
(101, 71, 1, 'minuman', NULL, 'Es Teh', '1750666771_40301c45ed6cbeb939a0.jpg', 3000, 1, 3000),
(102, 72, 23, 'makanan', NULL, 'Gulai Kambing', '1750222025_65accc6dd87f71ce7e77.jpg', 55000, 2, 110000),
(103, 73, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 2, 100000),
(104, 73, 2, 'minuman', NULL, 'Es Jeruk ', '1750666830_0ff0331a2275e6a653b7.jpg', 4000, 1, 4000),
(111, 78, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 1, 50000),
(112, 78, 25, 'makanan', NULL, 'Tongseng Kambing', '1750222099_277f2a85137918f08d11.jpg', 50000, 1, 50000),
(113, 78, 26, 'makanan', NULL, 'Nasi Goreng Kambing', '1750222150_744ec14935be29989a36.jpg', 35000, 1, 35000),
(114, 78, 2, 'minuman', NULL, 'Es Jeruk ', '1750666830_0ff0331a2275e6a653b7.jpg', 4000, 1, 4000),
(115, 78, 4, 'minuman', NULL, 'Kopi Hitam Tubruk', '1750666898_b65ae08b830658fb9006.jpg', 3000, 1, 3000),
(116, 78, 3, 'minuman', NULL, 'Kopi Susu', '1756436433_8d07d640e942f9a29ff8.jpg', 4000, 1, 4000),
(117, 79, 27, 'makanan', NULL, 'Rendang Kambing', '1750222228_3aafa287fd19f27688f0.webp', 45000, 2, 90000),
(118, 79, 4, 'minuman', NULL, 'Kopi Hitam Tubruk', '1750666898_b65ae08b830658fb9006.jpg', 3000, 4, 12000),
(119, 80, 27, 'makanan', NULL, 'Rendang Kambing', '1750222228_3aafa287fd19f27688f0.webp', 45000, 3, 135000),
(120, 80, 1, 'minuman', NULL, 'Es Teh', '1750666771_40301c45ed6cbeb939a0.jpg', 3000, 2, 6000),
(126, 84, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 2, 100000),
(127, 84, 1, 'minuman', NULL, 'Es Teh', '1750666771_40301c45ed6cbeb939a0.jpg', 3000, 2, 6000),
(128, 85, 23, 'makanan', NULL, 'Gulai Kambing', '1750222025_65accc6dd87f71ce7e77.jpg', 55000, 2, 110000),
(129, 85, 2, 'minuman', NULL, 'Es Jeruk ', '1750666830_0ff0331a2275e6a653b7.jpg', 4000, 2, 8000),
(130, 86, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 3, 150000),
(131, 87, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 3, 150000),
(132, 88, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 3, 150000),
(133, 89, 27, 'makanan', NULL, 'Rendang Kambing', '1750222228_3aafa287fd19f27688f0.webp', 45000, 3, 135000),
(134, 90, 1, 'makanan', NULL, 'Sate Kambing', '1750221926_fa5401a6af96ab88d82f.jpeg', 50000, 3, 150000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `supir`
--

CREATE TABLE `supir` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supir`
--

INSERT INTO `supir` (`id`, `username`, `password`, `nama`, `no_hp`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'yanto', '$2y$10$RpdkktZArSs0Xcy5VBK78.MxMYs.d4mhrqNyKXo1LuxjCJm743gsm', 'yanto ', '0812345678', 'asasasa', '2025-09-08 08:07:56', '2025-09-08 08:07:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(5) UNSIGNED NOT NULL,
  `user_id` int(5) UNSIGNED NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `tgl_pembayaran` datetime NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('pending','sukses','gagal') NOT NULL DEFAULT 'pending',
  `foto_diterima` varchar(255) DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `bukti_ulang` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `metode_pembayaran`, `total_harga`, `tgl_pembayaran`, `bukti_pembayaran`, `status`, `foto_diterima`, `catatan_admin`, `alamat`, `no_hp`, `bukti`, `bukti_ulang`, `created_at`, `updated_at`) VALUES
(65, 9, 'cod', 1753000, '2025-07-14 04:15:43', NULL, 'sukses', NULL, '', 'hjhjhjhjhjhh', '085740529930', NULL, NULL, NULL, NULL),
(66, 9, 'cod', 1609000, '2025-07-14 07:08:48', NULL, 'sukses', NULL, '', 'hhhfhgffgf', '085740529930', NULL, NULL, NULL, NULL),
(67, 9, 'cod', 1754000, '2025-07-14 07:35:16', NULL, 'sukses', NULL, '', 'gddgdgdfg', '0812345678', NULL, NULL, NULL, NULL),
(68, 9, 'transfer', 1755000, '2025-07-14 07:39:50', NULL, 'sukses', NULL, '', 'yttuytuyttyu', '085740529930', NULL, NULL, NULL, NULL),
(69, 9, 'qris', 106000, '2025-07-14 09:54:58', NULL, 'sukses', NULL, '', 'sdsddsdsdsd', '085740529930', NULL, '1752487062_457c238ba3379848f248.png', NULL, NULL),
(70, 9, 'qris', 118000, '2025-07-25 12:50:14', NULL, 'sukses', NULL, '', 'dwqwdqwqw', '0811111111111', NULL, '1753881775_de1a6c0ea41e7d9ba91f.jpeg', NULL, NULL),
(71, 9, 'transfer', 103000, '2025-08-10 12:33:37', NULL, 'sukses', NULL, '', 'sdssdsds', '085740529930', NULL, '1754846588_89ba069bf5371b8ab4e0.jpeg', NULL, NULL),
(72, 9, 'transfer', 110000, '2025-08-10 15:20:59', NULL, 'sukses', NULL, '', 'sasasas', '085740529930', NULL, NULL, NULL, NULL),
(73, 9, 'transfer', 104000, '2025-08-10 15:54:52', NULL, 'sukses', NULL, '', 'desa jrakah , kecamatan bayan', '085740529930', NULL, NULL, NULL, NULL),
(78, 15, 'transfer', 146000, '2025-08-29 07:21:12', NULL, 'sukses', NULL, '', 'Desa tambak rejo rt 02 rw 03 ', '085630927728', NULL, '1756452322_aa660fc1da7d005c5a85.jpg', NULL, NULL),
(79, 9, 'qris', 102000, '2025-08-29 07:30:45', NULL, 'sukses', NULL, 'kirim ulang', 'dusun 1 rt 03 rw 02 desa jrakah', '085740529930', NULL, NULL, NULL, NULL),
(80, 9, 'cod', 141000, '2025-08-29 07:54:02', NULL, 'sukses', NULL, '', 'desa bener kecamatan bener rt 01 rw 02', '085740529930', NULL, NULL, NULL, NULL),
(84, 17, 'transfer', 238000, '2025-08-29 09:21:52', NULL, 'sukses', NULL, '', 'desa bayan , kec. bayan rt 01 rw 02', '085630927728', NULL, '1756459638_e5cdd1a2d71d34794be2.jpg', NULL, NULL),
(85, 17, 'transfer', 262000, '2025-08-29 09:35:17', NULL, 'sukses', '1757318925_c542982f123d666a0589.jpeg', NULL, 'desa bayan , kec. bayan rt 02 rw 01', '085630927728', NULL, NULL, NULL, NULL),
(86, 9, 'cod', 332000, '2025-09-08 08:15:27', NULL, 'sukses', '1757319914_1e4e8a8775739efb4ea6.jpg', NULL, 'ikkkkokokok', '0812345678', NULL, NULL, NULL, NULL),
(87, 9, 'cod', 306000, '2025-09-08 08:28:09', NULL, 'sukses', '1757320104_f4467dbe191ceaa1af59.jpeg', NULL, 'wdwdwdw', '085740529930', NULL, NULL, NULL, NULL),
(88, 9, 'qris', 158000, '2025-09-09 02:31:28', NULL, 'sukses', NULL, '', 'azazaza', '085740529930', NULL, NULL, NULL, NULL),
(89, 9, 'cod', 161000, '2025-09-09 03:50:40', NULL, 'pending', NULL, NULL, 'desa jrakah , kecamatan bayan, kabupaten purworejo\r\ndusun 1', '085740529930', NULL, NULL, NULL, NULL),
(90, 9, 'cod', 156000, '2025-09-10 05:14:07', NULL, 'sukses', NULL, '', 'desa jrakah , kecamatan bayan, kabupaten purworejo\r\ndusun 1', '085740529930', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `userlogin`
--

CREATE TABLE `userlogin` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(20) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `profil` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `userlogin`
--

INSERT INTO `userlogin` (`id`, `username`, `nama`, `email`, `no_hp`, `alamat`, `password`, `profil`) VALUES
(8, 'wahyu', 'Wahyu Adi Saputro', 'wahyu@gmail.com', '08563092772', 'desa jrakah , berada di pojok wetan dekat kuburan', '$2y$10$/qsK8krf/ORVw93FgluFKuG03mSHfA3ksLCwAMW4CB0PtlvLl7QWK', '1754575343_56b2a1dcadce4ca8abe8.png'),
(9, 'indraprasta', 'Indraprasta Dwinanda', 'indraprastadwinanda@gmail.com', '085740529930', 'Desa Jrakah , RT 01, RW 02 Dusun 1 , Kec. Bayan', '$2y$10$2FAM.zMaSPay/sr4kmDzHuK65s0rM7qq.zYvXJLuFWZ3UC624fwrm', '1751778015_2b4b266e9093093ee904.png'),
(10, 'riyan', 'Riyan', 'riyan@gmail.co.id', '081322765532', 'Desa Bayan, Kecamatan Bayan Rt 01 Rw 03', '$2y$10$mmtVFoT70oZ5XLr8rCHWiuwRn2tRvwbfxiRJjJe.60.up2qurWN9K', '1751908406_1f99f2822d3bed4f7556.png'),
(11, 'putra', 'Putra Yadi', 'yadi@gmail.com', '089327765432', 'Desa Megono kec. Kaligesing Purworejo', '$2y$10$pxg8tbZtkHeiXUPV5AirHuNZkwQyeiNgOJnnDtktYTDgb5qtpSlpe', '1754575321_5202a9d559d81c39ff0f.png'),
(13, 'aditya', 'Aditya', 'aditya@gmail.co.id', '08563095721', 'desa Banyuurip , Kec. Banyuurip Purworejo', '$2y$10$MEim0jkUjuEAjuERhbVnJOzFiXFLYqCJ0xNUGCAU/FyEAcUhfS9v2', '1751952416_062b0d94263d53878214.png'),
(14, 'rudi', 'rudianto', 'rudianto@gmail.com', '08574052889', 'desa kaligesing', '$2y$10$ERvD7cmfluHF3iuDW90lmuxYXTu05M9CetyrsMUj8XADHJcYG05wi', '1751963717_78047f191e0b9548a425.png'),
(15, 'masterthedarkevil', 'Paijo', 'masterthedarkevil@gmail.com', '082221001883', 'desa pangenrejo', '$2y$10$JqhWrHh.zPSYHnBPAyEIl.929/ZvMSWhHm5cKm0y.Sfot9UFlLnda', '1756435613_5c5d76394449e6b39e01.png'),
(16, 'prasta', 'prasta nanda', 'prastananda@gmail.com', '082231009885', 'desa bayan , kec. bayan , kab. purworejo', '$2y$10$bIGQhM3/duTah0ZCbW.Rg.rRyeNradpZGXjkPF9AePvPJp38wFnyu', '1756458908_bfe0d8d07181088e7827.png'),
(17, 'roni123', 'roni saputra', 'ronisaputra@gmail.com', '085630927728', 'desa bayan', '$2y$10$S8NReaZF4GqaXsjIlpolBuyqm4H7WPXDVLkS8u4N5LbdCkGNajd9K', '1756459035_7aac5d9c9d975fb06c8c.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `daftarmenu`
--
ALTER TABLE `daftarmenu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `datacustomer`
--
ALTER TABLE `datacustomer`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `desa`
--
ALTER TABLE `desa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `desa_kecamatan_id_foreign` (`kecamatan_id`);

--
-- Indeks untuk tabel `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konfirmasi`
--
ALTER TABLE `konfirmasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konfirmasi_transaksi_id_foreign` (`transaksi_id`);

--
-- Indeks untuk tabel `loginadmin`
--
ALTER TABLE `loginadmin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menuminuman`
--
ALTER TABLE `menuminuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paketaqiqah`
--
ALTER TABLE `paketaqiqah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_menu_id_foreign` (`menu_id`);

--
-- Indeks untuk tabel `riwayatpesanan`
--
ALTER TABLE `riwayatpesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayatPesanan_transaksi_id_foreign` (`transaksi_id`);

--
-- Indeks untuk tabel `supir`
--
ALTER TABLE `supir`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `userlogin`
--
ALTER TABLE `userlogin`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `daftarmenu`
--
ALTER TABLE `daftarmenu`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `datacustomer`
--
ALTER TABLE `datacustomer`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `desa`
--
ALTER TABLE `desa`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=227;

--
-- AUTO_INCREMENT untuk tabel `kecamatan`
--
ALTER TABLE `kecamatan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT untuk tabel `konfirmasi`
--
ALTER TABLE `konfirmasi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `loginadmin`
--
ALTER TABLE `loginadmin`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `menuminuman`
--
ALTER TABLE `menuminuman`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `paketaqiqah`
--
ALTER TABLE `paketaqiqah`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `riwayatpesanan`
--
ALTER TABLE `riwayatpesanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT untuk tabel `supir`
--
ALTER TABLE `supir`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT untuk tabel `userlogin`
--
ALTER TABLE `userlogin`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `desa`
--
ALTER TABLE `desa`
  ADD CONSTRAINT `desa_kecamatan_id_foreign` FOREIGN KEY (`kecamatan_id`) REFERENCES `kecamatan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `daftarmenu` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayatpesanan`
--
ALTER TABLE `riwayatpesanan`
  ADD CONSTRAINT `riwayatPesanan_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `userlogin` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
