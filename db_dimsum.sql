-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_dimsum
CREATE DATABASE IF NOT EXISTS `db_dimsum` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_dimsum`;

-- Dumping structure for table db_dimsum.detail_pesanan
CREATE TABLE IF NOT EXISTS `detail_pesanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pesanan_id` int NOT NULL,
  `menu_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` int NOT NULL,
  `subtotal` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `menu_id` (`menu_id`),
  CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_dimsum.detail_pesanan: ~8 rows (approximately)
INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `menu_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
	(1, 1, 1, 2, 15000, 30000),
	(2, 1, 5, 1, 5000, 5000),
	(3, 2, 3, 2, 16000, 32000),
	(4, 3, 2, 1, 18000, 18000),
	(5, 3, 5, 1, 5000, 5000),
	(6, 4, 4, 3, 17000, 51000),
	(7, 5, 1, 1, 15000, 15000),
	(8, 5, 5, 1, 5000, 5000);

-- Dumping structure for table db_dimsum.menu
CREATE TABLE IF NOT EXISTS `menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(100) NOT NULL,
  `kategori` enum('Dimsum Kukus','Dimsum Goreng','Paket','Minuman') NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_dimsum.menu: ~10 rows (approximately)
INSERT INTO `menu` (`id`, `nama_menu`, `kategori`, `harga`, `stok`, `gambar`, `status`) VALUES
	(1, 'Dimsum Ayam Udang', 'Dimsum Kukus', 15000, 30, 'dimsum_ayam.jpg', 'tersedia'),
	(2, 'Hakau Udang', 'Dimsum Kukus', 18000, 25, 'hakau.jpg', 'tersedia'),
	(3, 'Lumpia Kulit Tahu', 'Dimsum Goreng', 16000, 20, 'lumpia.jpg', 'tersedia'),
	(4, 'Pangsit Udang Mayones', 'Dimsum Goreng', 17000, 15, 'pangsit_udang.jpg', 'tersedia'),
	(5, 'Es Teh Manis', 'Minuman', 5000, 50, 'esteh.jpg', 'tersedia'),
	(6, 'Siomay Ayam Udang', 'Dimsum Kukus', 15000, 25, 'siomay.jpg', 'tersedia'),
	(7, 'Dimsum Mentai', 'Dimsum Kukus', 22000, 20, 'dimsum_mentai.jpg', 'tersedia'),
	(8, 'Paket Party 12 pcs', 'Paket', 45000, 15, 'dimsum_paket.jpg', 'tersedia'),
	(9, 'Es Teh Lemon', 'Minuman', 8000, 40, 'esteh_lemon.jpg', 'tersedia'),
	(10, 'Es Kopi Susu Gula Aren', 'Minuman', 14000, 30, 'eskopi_gula_aren.jpg', 'tersedia');

-- Dumping structure for table db_dimsum.pesanan
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `kode_pesanan` varchar(20) NOT NULL,
  `nomor_meja` varchar(10) NOT NULL,
  `total_harga` int NOT NULL,
  `metode_pembayaran` enum('qris','cash') NOT NULL,
  `status_pembayaran` enum('menunggu','lunas') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_dimsum.pesanan: ~5 rows (approximately)
INSERT INTO `pesanan` (`id`, `user_id`, `kode_pesanan`, `nomor_meja`, `total_harga`, `metode_pembayaran`, `status_pembayaran`, `created_at`) VALUES
	(1, 2, 'ORD-001', '1', 35000, 'qris', 'lunas', '2026-12-26 03:16:25'),
	(2, 2, 'ORD-002', '3', 32000, 'cash', 'lunas', '2026-12-26 03:16:25'),
	(3, 2, 'ORD-003', '4', 23000, 'cash', 'menunggu', '2026-12-26 03:16:25'),
	(4, 2, 'ORD-004', '2', 51000, 'qris', 'lunas', '2026-12-26 03:16:25'),
	(5, 2, 'ORD-005', '5', 20000, 'cash', 'menunggu', '2026-12-26 03:16:25');

-- Dumping structure for table db_dimsum.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pelanggan','admin') DEFAULT 'pelanggan',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_dimsum.users: ~10 rows (approximately)
INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`, `role`, `created_at`) VALUES
	(1, 'administrator', 'admin', '$2y$10$fWlAazpWUM6t6VuBWasyQeEkyCl4QGOoYM.K3XMTUedRD73p8np1W', 'admin', '2026-12-19 14:53:42'),
	(2, 'pelanggan', 'pelanggan', '$2y$10$4jngYUpxoKbT6Slc.pIGPugzUClvUs2W1qKbrM9ezvD3LmRQSjUxe', 'pelanggan', '2026-12-19 14:53:45'),
	(3, 'fatir', 'saya', '$2y$10$M3GDPKXyCX6SJHyC0qyPd.gYwbvAgBg7XrZivYeOBpGdLdP8nB3.u', 'pelanggan', '2026-12-21 01:08:05'),
	(4, 'raditya', 'radit', '$2y$10$OsBvNqvKY1SZK9umzsj/WuqEvhUMJ20oYmGiumq5QzJeekc3HNFWC', 'pelanggan', '2026-12-24 13:11:42'),
	(5, 'abdul aziz', 'fatih', '$2y$10$wiKoREroDbb/tQRttntPDOCXNIruAa9DCPbXqw3k.369jDvAyAboS', 'pelanggan', '2026-12-24 14:15:13'),
	(6, 'fathir', 'fatir', '$2y$10$.v7bzY3MTRmIPyf04jqsMu7.lAO0yVtGcq2PRp5j41tg7F70FT8ny', 'pelanggan', '2026-12-24 14:16:52'),
	(7, 'Fathir', 'gwe', '$2y$10$FbK1D9XR/sbpR.AIB50rPeV5xBP/iQ/bMJBmmK3786IFjuMeWTWeG', 'pelanggan', '2026-12-24 14:36:36'),
	(8, 'Budi Santoso', 'budi123', '$2y$10$G2gfaTn.0SH6g0ffSC8X5.ys21Zv5jCly0/CrmO96WUjRLHrP2nsa', 'pelanggan', '2026-12-25 14:01:30'),
	(10, 'budi', 'budi1234', '$2y$10$3DK1SnnLnO3xJpuHUNejM.efbxH.e/ONsTbpcgyP6KNy9hMZzm33W', 'pelanggan', '2026-12-25 14:14:05'),
	(11, 'tes', 'test123', '$2y$10$jSVnb6NuukxIGOJ6WF3E4OH4ccMzqGPfleNJwbtuboHiT2Ew/00hi', 'pelanggan', '2026-12-25 14:17:35');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
