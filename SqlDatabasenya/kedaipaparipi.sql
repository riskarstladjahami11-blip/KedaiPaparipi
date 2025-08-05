-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 05, 2025 at 07:20 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kedaipaparipi`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `status` enum('success','failed','logout') DEFAULT 'failed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `admin_id`, `username`, `ip_address`, `user_agent`, `status`, `created_at`) VALUES
(1, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-20 00:57:06'),
(2, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:140.0) Gecko/20100101 Firefox/140.0', 'success', '2025-07-20 01:13:29'),
(3, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'success', '2025-07-20 01:14:23'),
(4, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-20 01:42:59'),
(5, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'logout', '2025-07-20 01:46:32'),
(6, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-20 01:48:38'),
(7, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-20 21:30:27'),
(8, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-20 22:01:52'),
(9, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'logout', '2025-07-20 22:14:46'),
(10, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-20 22:18:34'),
(11, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'logout', '2025-07-20 22:19:00'),
(12, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:19:18'),
(13, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:19:33'),
(14, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:19:44'),
(15, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:19:53'),
(16, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-20 22:20:02'),
(17, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'logout', '2025-07-20 22:20:13'),
(18, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:20:23'),
(19, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:20:34'),
(20, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:20:44'),
(21, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:21:01'),
(22, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-20 22:21:24'),
(23, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-21 21:06:11'),
(24, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-21 23:12:28'),
(25, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-23 04:53:47'),
(26, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'logout', '2025-07-23 04:55:24'),
(27, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-23 05:06:47'),
(28, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-26 06:10:59'),
(29, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-27 17:39:37'),
(30, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-28 17:02:35'),
(31, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-28 17:33:29'),
(32, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-28 19:04:50'),
(33, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-29 07:12:06'),
(34, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-29 08:31:07'),
(35, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-31 04:50:42'),
(36, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'logout', '2025-07-31 05:22:34'),
(37, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-31 21:46:34'),
(38, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'logout', '2025-07-31 22:12:58'),
(39, 1, 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'failed', '2025-07-31 22:15:23'),
(40, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-07-31 22:16:47'),
(41, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-08-02 19:10:43'),
(42, 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'success', '2025-08-03 19:53:29');

-- --------------------------------------------------------

--
-- Table structure for table `meja`
--

CREATE TABLE `meja` (
  `id_meja` int(11) NOT NULL,
  `nama_meja` varchar(100) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kapasitas` int(11) NOT NULL,
  `wifi` tinyint(1) DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `stok` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meja`
--

INSERT INTO `meja` (`id_meja`, `nama_meja`, `gambar`, `kapasitas`, `wifi`, `deskripsi`, `stok`) VALUES
(1, 'Meja Paparipi 1', '1754194970_WhatsAppImage2025-08-03at132213jpeg', 4, 0, 'Dekat jendela, suasana nyaman', 1),
(2, 'Meja Paparipi 2', '1754195086_2jpg', 2, 1, 'Meja kecil untuk berdua di pojok', 1),
(3, 'Meja Paparipi 3', '1754195344_5orangjpg', 5, 1, 'Meja panjang untuk berlima di pojok', 1),
(4, 'Meja paparipi 4', '1754195556_mejaestetikjpg', 4, 1, 'Meja terbaik dengan spot foto estetic', 1),
(5, 'Meja Paparipi 5', '1754195690_mejatugasjpg', 1, 1, 'Suasana nyaman untuk ngobrol atau nugas', 1);

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `kategori` enum('makanan','minuman','sarapan') NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `nama`, `deskripsi`, `harga`, `kategori`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Paket 1', 'Pancake, buah potong, kopi/teh susu', 50000.00, 'sarapan', '1753168972_WhatsAppImage2025-07-22at162221jpeg', '2025-07-03 21:10:22', '2025-07-21 22:22:52'),
(2, 'Paket 2', 'Toast (Roti panggang), bubur manado, kopi/teh susu', 50000.00, 'sarapan', '1753169139_WhatsAppImage2025-07-22at162457jpeg', '2025-07-03 21:10:22', '2025-07-21 22:25:39'),
(3, 'Paket 3', 'Toast (Roti panggang), telur 1/2 matang, kentang,', 50000.00, 'sarapan', '1753169366_WhatsAppImage2025-07-22at162759jpeg', '2025-07-03 21:10:22', '2025-07-21 22:29:26'),
(4, 'Paket 4', 'Scramble eggs (telur orak-arik), buah potong, kopi...', 50000.00, 'sarapan', '1753168820_WhatsAppImage2025-07-22at161953jpeg', '2025-07-03 21:10:22', '2025-07-21 22:20:20'),
(5, 'Lontong Kari', 'Lontong kari lezat', 35000.00, 'sarapan', '1753164577_lontongkarijpg', '2025-07-03 21:10:22', '2025-07-21 21:09:37'),
(6, 'Bubur Ayam', 'Bubur ayam hangat', 25000.00, 'sarapan', '1753164716_buburayamjpg', '2025-07-03 21:10:22', '2025-07-21 21:11:56'),
(7, 'Nasi Campur Banda', 'Nasi campur khas Banda', 35000.00, 'makanan', '1753164742_nasicampurjpg', '2025-07-03 21:10:22', '2025-07-21 21:12:22'),
(8, 'Nasi Rendang Paparipi', 'Nasi dengan rendang spesial', 40000.00, 'makanan', '1753164911_nasirendangjpg', '2025-07-03 21:10:22', '2025-07-21 21:15:11'),
(9, 'Nasi Timbel Ayam', 'Nasi timbel ayam lezat', 35000.00, 'makanan', '1753164880_nasitimbeljpg', '2025-07-03 21:10:22', '2025-07-21 21:14:40'),
(10, 'Nasi Ikan Rica', 'Nasi dengan ikan rica pedas', 35000.00, 'makanan', '1753165110_nasiikaricajpg', '2025-07-03 21:10:22', '2025-07-21 21:18:30'),
(11, 'Nasi Goreng Paparipi', 'Nasi goreng spesial Paparipi', 35000.00, 'makanan', '1753165140_nasigorengjpg', '2025-07-03 21:10:22', '2025-07-21 21:19:00'),
(12, 'Mie Goreng Paparipi', 'Mie goreng spesial Paparipi', 35000.00, 'makanan', '1753164440_miegorengjpg', '2025-07-03 21:10:22', '2025-07-21 21:07:20'),
(13, 'Pisang Goreng', 'Pisang goreng hangat', 25000.00, 'makanan', '1753165219_pisanggorengjpg', '2025-07-03 21:10:22', '2025-07-21 21:20:19'),
(14, 'Singkong Goreng', 'Singkong goreng crispy', 25000.00, 'makanan', '1753165241_singkonggorengjpg', '2025-07-03 21:10:22', '2025-07-21 21:20:41'),
(15, 'Pisang Aroma', 'Cemilan pisang aroma manis', 20000.00, 'makanan', '1753165405_pisangaromajpg', '2025-07-03 21:10:22', '2025-07-21 21:23:25'),
(16, 'Pisang Bakar', 'Pisang bakar coklat keju', 25000.00, 'makanan', '1753165423_pisangbakarjpg', '2025-07-03 21:10:22', '2025-07-21 21:23:43'),
(17, 'Roti Bakar', 'Roti bakar berbagai rasa', 20000.00, 'makanan', '1753165443_rotibakarjpg', '2025-07-03 21:10:22', '2025-07-21 21:24:03'),
(18, 'Cilok Aci Bandung', 'Cilok aci bumbu kacang', 25000.00, 'makanan', '1753165580_cilokjpg', '2025-07-03 21:10:22', '2025-07-21 21:26:20'),
(19, 'Tahu Crispy', 'Tahu goreng crispy', 20000.00, 'makanan', '1753165600_tahujpg', '2025-07-03 21:10:22', '2025-07-21 21:26:40'),
(20, 'Jamur Crispy', 'Jamur goreng crispy', 20000.00, 'makanan', '1753164468_jamurcrispyjpg', '2025-07-03 21:10:22', '2025-07-21 21:07:48'),
(21, 'Otak-otak Bakar', 'Otak-otak ikan bakar', 25000.00, 'makanan', '1753165734_otakotakjpg', '2025-07-03 21:10:22', '2025-07-21 21:28:54'),
(22, 'Pisang Nugget', 'Pisang nugget coklat keju', 25000.00, 'makanan', '1753165761_nagetjpg', '2025-07-03 21:10:22', '2025-07-21 21:29:21'),
(23, 'Pisang Goreng Wijen', 'Pisang goreng tabur wijen', 25000.00, 'makanan', '1753164522_pisanggorengwijenjpg', '2025-07-03 21:10:22', '2025-07-21 21:08:42'),
(24, 'Hot/Iced Kopi Hitam Arabika/Robusta', 'Kopi hitam panas/dingin', 20000.00, 'minuman', '1753165889_67137ce1f115d6a4d4686e763d33638cjpg', '2025-07-03 21:10:22', '2025-07-21 21:31:29'),
(25, 'Hot/Iced Kopi Susu', 'Kopi susu panas/dingin', 20000.00, 'minuman', '1753165910_1c09bd8bd05e6fc4246736ccf420cfb4jpg', '2025-07-03 21:10:22', '2025-07-21 21:31:50'),
(26, 'Hot/Iced Affogato', 'Kopi espresso dengan es krim', 25000.00, 'minuman', '1753166431_affogatojpg', '2025-07-03 21:10:22', '2025-07-21 21:40:31'),
(27, 'Hot/Iced Americano', 'Kopi Americano panas/dingin', 20000.00, 'minuman', '1753166459_marecikanojpg', '2025-07-03 21:10:22', '2025-07-21 21:40:59'),
(28, 'Hot/Iced Masala Chai Latte', 'Teh rempah susu panas/dingin', 25000.00, 'minuman', '1753166491_masalacaiilattejpg', '2025-07-03 21:10:22', '2025-07-21 21:41:31'),
(29, 'Hot/Iced Red Velvet Latte', 'Latte rasa red velvet', 25000.00, 'minuman', '1753166516_redvalvetjpg', '2025-07-03 21:10:22', '2025-07-21 21:41:56'),
(30, 'Hot/Iced Chocolate', 'Coklat panas/dingin', 25000.00, 'minuman', '1753166198_escokltjpg', '2025-07-03 21:10:22', '2025-07-21 21:36:38'),
(31, 'Hot/Iced Matcha Latte', 'Latte matcha Jepang', 25000.00, 'minuman', '1753166683_macajpg', '2025-07-03 21:10:22', '2025-07-21 21:44:43'),
(32, 'Hot/Iced Taro Latte', 'Latte taro ungu', 25000.00, 'minuman', '1753166740_tarojpg', '2025-07-03 21:10:22', '2025-07-21 21:45:40'),
(33, 'Hot/Iced Thai Tea', 'Teh Thailand panas/dingin', 20000.00, 'minuman', '1753166775_thaiteajpg', '2025-07-03 21:10:22', '2025-07-21 21:46:15'),
(34, 'Hot/Iced Susu Gula Aren', 'Susu dengan gula aren', 25000.00, 'minuman', '1753166797_susugulaarenjpg', '2025-07-03 21:10:22', '2025-07-21 21:46:37'),
(35, 'Hot/Iced Teh Tarik', 'Teh tarik panas/dingin', 20000.00, 'minuman', '1753166883_tehtarikjpg', '2025-07-03 21:10:22', '2025-07-21 21:48:03'),
(36, 'Hot/Iced Lemon Tea', 'Teh lemon panas/dingin', 20000.00, 'minuman', '1753166902_4d1b32b20e81f23b22002ba6863c930cjpg', '2025-07-03 21:10:22', '2025-07-21 21:48:22'),
(37, 'Hot/Iced Lychee Tea', 'Teh leci panas/dingin', 20000.00, 'minuman', '1753167231_lecijpg', '2025-07-03 21:10:22', '2025-07-21 21:53:51'),
(38, 'Hot/Iced Teh Tawar', 'Teh tawar panas/dingin', 15000.00, 'minuman', '1753167279_tehtawarjpg', '2025-07-03 21:10:22', '2025-07-21 21:54:39'),
(39, 'Iced Milo', 'Milo dingin', 20000.00, 'minuman', '1753167300_millojpg', '2025-07-03 21:10:22', '2025-07-21 21:55:00'),
(40, 'Iced Susu', 'Susu dingin', 20000.00, 'minuman', '1753167318_susujpg', '2025-07-03 21:10:22', '2025-07-21 21:55:18'),
(41, 'Iced Tea', 'Teh dingin', 15000.00, 'minuman', '1753167338_acf1224a02da1d2322f560868fe3b744jpg', '2025-07-03 21:10:22', '2025-07-21 21:55:38');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_06_20_015006_create_menu_table', 1),
(6, '2025_06_20_020257_create_rating_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nimadkp`
--

CREATE TABLE `nimadkp` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nimadkp`
--

INSERT INTO `nimadkp` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@kedaipaparipi.com', '$2y$10$I0Ig.taM8dTSeCXrlZj3BOZQHmQ4VROSGN/f4x1UK1reli6QVmUxC');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `tanggal_booking` date NOT NULL,
  `waktu_booking` time NOT NULL,
  `id_meja` int(11) NOT NULL,
  `status` enum('pending','disetujui','ditolak') DEFAULT 'pending',
  `waktu_pesan` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `nama_pelanggan`, `email`, `no_wa`, `tanggal_booking`, `waktu_booking`, `id_meja`, `status`, `waktu_pesan`, `updated_at`) VALUES
(1, 'ikram', '101indahsari@gmail.com', '+6281240206683', '2025-08-01', '19:00:00', 1, 'ditolak', '2025-07-31 21:56:27', '2025-08-04 05:06:13'),
(2, 'lalaa', 'lalaa33@gmail.com', '+6281240206683', '2025-08-04', '15:00:00', 1, 'ditolak', '2025-08-03 20:40:29', '2025-08-04 05:46:34');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nilai` decimal(2,1) NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rating`
--

INSERT INTO `rating` (`id`, `menu_id`, `username`, `email`, `nilai`, `komentar`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rifal', 'rifal@mail.com', 5.0, 'Menu enak banget!', '2025-06-19 17:05:00', NULL),
(2, 2, 'Gilang', 'gilang@mail.com', 4.0, 'Lumayan mantap.', '2025-06-19 17:05:00', NULL),
(3, 1, 'Putri', 'putri@mail.com', 3.5, 'Kurang pedas sedikit.', '2025-06-19 17:05:00', NULL),
(4, 3, 'Andi', 'andi@mail.com', 2.0, 'Kurang sesuai selera.', '2025-06-19 17:05:00', NULL),
(5, 4, 'Sinta', 'sinta@mail.com', 5.0, 'Best menu!', '2025-06-19 17:05:00', NULL),
(6, 2, 'Budi', 'budi@mail.com', 1.0, 'Kurang recommended.', '2025-06-19 17:05:00', NULL),
(8, 20, 'user', 'rifaljack06@gmail.com', 5.0, 'Terbaik', '2025-06-19 18:32:46', '2025-06-19 18:32:46'),
(9, 12, 'user', 'rifaljack06@gmail.com', 5.0, 'Terbaik', '2025-06-19 18:32:46', '2025-06-19 18:32:46'),
(10, 18, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-19 19:33:33', '2025-06-19 19:33:33'),
(11, 6, 'user', 'rifaljack06@gmail.com', 1.0, 'sg enak', '2025-06-19 20:09:29', '2025-06-19 20:09:29'),
(13, 5, 'user', 'rifaljack06@gmail.com', 4.0, 'Terbaik', '2025-06-19 20:10:19', '2025-06-19 20:10:19'),
(14, 6, 'user', 'rifaljack06@gmail.com', 5.0, 'Terbaik', '2025-06-20 05:11:18', '2025-06-20 05:11:18'),
(15, 6, 'user', 'rifaljack06@gmail.com', 5.0, 'Terbaik', '2025-06-20 05:17:49', '2025-06-20 05:17:49'),
(16, 6, 'user', 'rifaljack06@gmail.com', 4.0, 'Terbaik', '2025-06-20 08:41:06', '2025-06-20 08:41:06'),
(17, 6, 'Rifal Tomia', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:44:02', '2025-06-20 08:44:02'),
(18, 5, 'Rifal Tomia', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:44:02', '2025-06-20 08:44:02'),
(19, 6, 'user', 'rifaljack06@gmail.com', 4.0, 'Terbaik', '2025-06-20 08:45:16', '2025-06-20 08:45:16'),
(20, 5, 'user', 'rifaljack06@gmail.com', 4.0, 'Terbaik', '2025-06-20 08:45:16', '2025-06-20 08:45:16'),
(21, 6, '12312312', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:46:45', '2025-06-20 08:46:45'),
(22, 5, '12312312', 'rifaljack06@gmail.com', 5.0, 'Terbaik', '2025-06-20 08:46:45', '2025-07-10 19:54:40'),
(23, 6, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:47:42', '2025-06-20 08:47:42'),
(24, 6, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:48:53', '2025-06-20 08:48:53'),
(25, 1, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:48:53', '2025-06-20 08:48:53'),
(26, 6, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:49:46', '2025-06-20 08:49:46'),
(27, 5, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:50:44', '2025-06-20 08:50:44'),
(28, 6, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:50:44', '2025-06-20 08:50:44'),
(30, 5, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:51:31', '2025-06-20 08:51:31'),
(31, 6, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:52:30', '2025-06-20 08:52:30'),
(33, 2, 'user', 'rifaljack06@gmail.com', 3.0, 'Terbaik', '2025-06-20 08:53:17', '2025-06-20 08:53:17'),
(45, 8, 'ifal', 'anjani99@gmail.com', 4.0, 'Terbaik', '2025-06-20 11:19:38', '2025-08-02 19:59:54'),
(46, 4, 'Paket 1', '22ddee@gmail.com', 5.0, 'gak enak! akang talalu asin dan pedas', '2025-07-20 01:20:57', '2025-08-03 20:45:31'),
(47, 3, 'Paket 1', 'titaaa54@gmail.com', 4.0, 'terlalu berminyak', '2025-07-20 01:20:57', '2025-08-02 19:59:19'),
(52, 12, 'kika', 'riskarstladjahami11@gmail.com', 5.0, 'enakkk bngttt', '2025-07-27 17:43:23', '2025-07-27 17:43:23'),
(53, 12, 'rika', '101indahsari@gmail.com', 4.0, 'mie yang mantapp', '2025-08-02 19:47:58', '2025-08-02 19:47:58'),
(54, 11, 'fardin', 'dino22@gmail.com', 4.0, 'mantapp', '2025-08-03 20:07:38', '2025-08-03 20:07:38');

-- --------------------------------------------------------

--
-- Table structure for table `struk`
--

CREATE TABLE `struk` (
  `id_struk` int(11) NOT NULL,
  `id_pemesanan` int(11) NOT NULL,
  `nama_file` varchar(255) DEFAULT NULL,
  `keterangan` enum('disetujui','ditolak') DEFAULT NULL,
  `waktu_generate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `struk`
--

INSERT INTO `struk` (`id_struk`, `id_pemesanan`, `nama_file`, `keterangan`, `waktu_generate`) VALUES
(1, 1, 'disetujui-KP0001-Meja_Paparipi_1-20_07_2025-19_00.pdf', 'disetujui', '2025-07-20 01:16:21'),
(2, 1, 'ditolak-KP0001-Meja_Paparipi_1-20_07_2025-19_00.pdf', 'ditolak', '2025-07-20 01:25:51'),
(3, 2, 'disetujui-KP0002-Meja_Paparipi_1-21_07_2025-22_00.pdf', 'disetujui', '2025-07-20 22:02:31'),
(4, 2, 'ditolak-KP0002-Meja_Paparipi_1-21_07_2025-22_00.pdf', 'ditolak', '2025-07-20 22:04:39'),
(5, 4, 'ditolak-KP0004-Meja_Paparipi_2-23_07_2025-19_00.pdf', 'ditolak', '2025-07-23 05:07:28'),
(6, 1, 'ditolak-KP0001-Meja_Paparipi_1-20_07_2025-19_00.pdf', 'ditolak', '2025-07-28 17:52:39'),
(7, 1, 'ditolak-KP0001-Meja_Paparipi_1-20_07_2025-19_00.pdf', 'ditolak', '2025-07-28 17:53:08'),
(8, 4, 'ditolak-KP0004-Meja_Paparipi_2-23_07_2025-19_00.pdf', 'ditolak', '2025-07-28 19:53:16'),
(9, 4, 'ditolak-KP0004-Meja_Paparipi_2-23_07_2025-19_00.pdf', 'ditolak', '2025-07-28 19:56:03'),
(10, 1, 'disetujui-KP0001-Meja_Paparipi_1-01_08_2025-19_00.pdf', 'disetujui', '2025-07-31 21:57:26'),
(11, 2, 'disetujui-KP0002-Meja_Paparipi_1-04_08_2025-15_00.pdf', 'disetujui', '2025-08-03 20:43:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_created` (`admin_id`,`created_at`),
  ADD KEY `idx_ip_created` (`ip_address`,`created_at`),
  ADD KEY `idx_status_created` (`status`,`created_at`);

--
-- Indexes for table `meja`
--
ALTER TABLE `meja`
  ADD PRIMARY KEY (`id_meja`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nimadkp`
--
ALTER TABLE `nimadkp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `id_meja` (`id_meja`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rating_menu_id_foreign` (`menu_id`);

--
-- Indexes for table `struk`
--
ALTER TABLE `struk`
  ADD PRIMARY KEY (`id_struk`),
  ADD KEY `id_pemesanan` (`id_pemesanan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `meja`
--
ALTER TABLE `meja`
  MODIFY `id_meja` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `nimadkp`
--
ALTER TABLE `nimadkp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `struk`
--
ALTER TABLE `struk`
  MODIFY `id_struk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`id_meja`) REFERENCES `meja` (`id_meja`);

--
-- Constraints for table `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `rating_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `struk`
--
ALTER TABLE `struk`
  ADD CONSTRAINT `struk_ibfk_1` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
