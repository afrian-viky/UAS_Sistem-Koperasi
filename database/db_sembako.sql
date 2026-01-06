-- Full SQL dump for database `db_sembako`
-- This script is self-contained: drops and recreates the database,
-- creates tables with keys and constraints inline, then inserts data.

DROP DATABASE IF EXISTS `db_sembako`;
CREATE DATABASE `db_sembako` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_sembako`;

-- Table: produk (parent for detail_pembelian)
DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id_produk` int NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `satuan` varchar(20) DEFAULT 'pcs',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga`, `stok`, `satuan`, `created_at`) VALUES
(1, 'Beras Premium', 15000.00, 94, 'kg', '2025-12-29 03:04:45'),
(2, 'Minyak Goreng', 18000.00, 48, 'liter', '2025-12-29 03:04:45'),
(3, 'Gula Pasir', 14000.00, 76, 'kg', '2025-12-29 03:04:45'),
(4, 'Telur Ayam', 28000.00, 58, 'kg', '2025-12-29 03:04:45'),
(5, 'Tepung Terigu', 12000.00, 67, 'kg', '2025-12-29 03:04:45'),
(6, 'Mie Instan', 3000.00, 198, 'pcs', '2025-12-29 03:04:45'),
(7, 'Kecap Manis', 8000.00, 38, 'botol', '2025-12-29 03:04:45'),
(8, 'Susu UHT', 15000.00, 98, 'kotak', '2025-12-29 03:04:45'),
(9, 'Sabun Mandi', 5000.00, 148, 'pcs', '2025-12-29 03:04:45'),
(10, 'Detergen', 25000.00, 46, 'kg', '2025-12-29 03:04:45');

-- Table: pembelian (parent for detail_pembelian)
DROP TABLE IF EXISTS `pembelian`;
CREATE TABLE `pembelian` (
  `id_pembelian` int NOT NULL AUTO_INCREMENT,
  `id_anggota` varchar(50) NOT NULL,
  `nama_anggota` varchar(100) NOT NULL,
  `tanggal_pembelian` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_belanja` decimal(10,2) NOT NULL,
  `status_pembayaran` enum('lunas','pending') DEFAULT 'lunas',
  `id_kasir` int DEFAULT NULL,
  `nama_kasir` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pembelian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pembelian` (`id_pembelian`, `id_anggota`, `nama_anggota`, `tanggal_pembelian`, `total_belanja`, `status_pembayaran`, `id_kasir`, `nama_kasir`, `created_at`) VALUES
(1, '3', 'Budi Santoso', '2025-12-30 08:31:15', 55000.00, 'lunas', 2, 'Kasir Pertama', '2025-12-30 01:31:15'),
(2, '6', 'Rizky Pratama', '2026-01-01 09:53:50', 68000.00, 'lunas', 2, 'Kasir Pertama', '2026-01-01 02:53:50'),
(3, '4', 'Andi Wijaya', '2026-01-01 10:14:18', 12000.00, 'lunas', 2, 'Kasir Pertama', '2026-01-01 03:14:18'),
(4, '3', 'Budi Santoso', '2026-01-01 10:17:27', 301000.00, 'lunas', 2, 'Kasir Pertama', '2026-01-01 03:17:27');

-- Table: users
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('kasir','admin') DEFAULT 'kasir',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `status`, `created_at`) VALUES
(1, 'admin', '$2y$10$8yt2scT8vNfOpJtZ2NpnVO6wJp3/68Tc/BsD/canRtNqgtz8FuazG', 'Administrator', 'admin', 'aktif', '2025-12-29 05:10:18'),
(2, 'kasir1', '$2y$10$zD8U78AT7fOQ4/vLARr7eeB35k4aFKjFNtjF6g4J5/nypyde168Yq', 'Kasir Pertama', 'kasir', 'aktif', '2025-12-29 05:10:18');

-- Table: detail_pembelian (child table)
DROP TABLE IF EXISTS `detail_pembelian`;
CREATE TABLE `detail_pembelian` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_pembelian` int NOT NULL,
  `id_produk` int NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `jumlah` int NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_pembelian` (`id_pembelian`),
  KEY `id_produk` (`id_produk`),
  CONSTRAINT `detail_pembelian_ibfk_1` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian` (`id_pembelian`) ON DELETE CASCADE,
  CONSTRAINT `detail_pembelian_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `detail_pembelian` (`id_detail`, `id_pembelian`, `id_produk`, `nama_produk`, `harga`, `jumlah`, `subtotal`) VALUES
(1, 1, 1, 'Beras Premium', 15000.00, 2, 30000.00),
(2, 1, 10, 'Detergen', 25000.00, 1, 25000.00),
(3, 2, 1, 'Beras Premium', 15000.00, 1, 15000.00),
(4, 2, 10, 'Detergen', 25000.00, 1, 25000.00),
(5, 2, 3, 'Gula Pasir', 14000.00, 2, 28000.00),
(6, 3, 5, 'Tepung Terigu', 12000.00, 1, 12000.00),
(7, 4, 1, 'Beras Premium', 15000.00, 3, 45000.00),
(8, 4, 10, 'Detergen', 25000.00, 2, 50000.00),
(9, 4, 3, 'Gula Pasir', 14000.00, 2, 28000.00),
(10, 4, 7, 'Kecap Manis', 8000.00, 2, 16000.00),
(11, 4, 6, 'Mie Instan', 3000.00, 2, 6000.00),
(12, 4, 2, 'Minyak Goreng', 18000.00, 2, 36000.00),
(13, 4, 9, 'Sabun Mandi', 5000.00, 2, 10000.00),
(14, 4, 8, 'Susu UHT', 15000.00, 2, 30000.00),
(15, 4, 4, 'Telur Ayam', 28000.00, 2, 56000.00),
(16, 4, 5, 'Tepung Terigu', 12000.00, 2, 24000.00);

-- End of db_sembako.sql
