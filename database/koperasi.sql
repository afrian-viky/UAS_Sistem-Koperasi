DROP DATABASE IF EXISTS `koperasi`;
CREATE DATABASE `koperasi` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `koperasi`;

DROP TABLE IF EXISTS `anggota`;
CREATE TABLE `anggota` (
  `id_anggota` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text,
  `no_hp` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_anggota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `anggota` (`id_anggota`, `nama`, `alamat`, `no_hp`) VALUES
(1, 'Siti Aminah', 'Gang Kelinci No. 5, Bandung', '085712345678'),
(3, 'Budi Santoso', 'Jl. Merdeka No. 12, Jakarta', '081234567890'),
(4, 'Andi Wijaya', 'Jl. Mawar Indah 10, Surabaya', '081987654321'),
(5, 'Dewi Lestari', 'Perumahan Griya Asri C3, Bogor', '081344556677'),
(6, 'Rizky Pratama', 'Jl. Ahmad Yani No. 88, Yogyakarta', '08964437855');

DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

DROP TABLE IF EXISTS `tabungan`;
CREATE TABLE `tabungan` (
  `id_tabungan` int NOT NULL AUTO_INCREMENT,
  `id_anggota` int DEFAULT NULL,
  `saldo` int DEFAULT '0',
  PRIMARY KEY (`id_tabungan`),
  KEY `fk_tabungan_anggota` (`id_anggota`),
  CONSTRAINT `fk_tabungan_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tabungan` (`id_tabungan`, `id_anggota`, `saldo`) VALUES
(1, 1, 150003),
(3, 3, 144000),
(4, 4, 208000),
(5, 5, 100000),
(6, 6, 132000);

DROP TABLE IF EXISTS `transaksi_tabungan`;
CREATE TABLE `transaksi_tabungan` (
  `id_transaksi` int NOT NULL AUTO_INCREMENT,
  `id_anggota` int DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `jenis` enum('SETOR','TARIK','POTONGAN') DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `transaksi_tabungan` (`id_transaksi`, `id_anggota`, `tanggal`, `jenis`, `jumlah`, `keterangan`) VALUES
(1, 1, '2025-12-30 07:45:42', 'SETOR', 3, 'Setor tabungan'),
(2, 3, '2025-12-30 07:56:07', 'SETOR', 500000, 'Setor tabungan'),
(3, 3, '2025-12-30 08:31:15', 'POTONGAN', 55000, 'Pembelian sembako #1 oleh Kasir Pertama'),
(5, 4, '2025-12-30 09:17:52', 'SETOR', 20000, 'Setor tabungan'),
(6, 1, '2026-01-01 09:41:41', 'SETOR', 150000, 'Setor tabungan'),
(7, 4, '2026-01-01 09:41:55', 'SETOR', 200000, 'Setor tabungan'),
(8, 5, '2026-01-01 09:42:09', 'SETOR', 100000, 'Setor tabungan'),
(9, 6, '2026-01-01 09:42:42', 'SETOR', 200000, 'Setor tabungan'),
(10, 6, '2026-01-01 09:53:50', 'POTONGAN', 68000, 'Pembelian sembako #2 oleh Kasir Pertama'),
(11, 4, '2026-01-01 10:14:18', 'POTONGAN', 12000, 'Pembelian sembako #3 oleh Kasir Pertama'),
(12, 3, '2026-01-01 10:17:27', 'POTONGAN', 301000, 'Pembelian sembako #4 oleh Kasir Pertama');

