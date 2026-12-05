CREATE DATABASE IF NOT EXISTS laundry_db;
USE laundry_db;

CREATE TABLE IF NOT EXISTS `layanan` (
  `id_layanan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(100) NOT NULL,
  `harga_per_kg` decimal(12,2) NOT NULL,
  `estimasi_hari` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  PRIMARY KEY (`id_layanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `kontak` varchar(50) NOT NULL,
  `alamat` text DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` int(11) NOT NULL AUTO_INCREMENT,
  `id_layanan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `berat_kg` decimal(8,2) NOT NULL,
  `tanggal_masuk` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tanggal_selesai` datetime DEFAULT NULL,
  `status_pesanan` varchar(30) NOT NULL DEFAULT 'Diterima',
  `harga_per_kg` decimal(12,2) NOT NULL,
  `total_biaya` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_pesanan`),
  KEY `fk_layanan` (`id_layanan`),
  KEY `fk_pelanggan` (`id_pelanggan`),
  CONSTRAINT `fk_pesanan_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `tanggal_pembayaran` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `jumlah_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode_pembayaran` varchar(30) NOT NULL,
  `status_pembayaran` varchar(20) NOT NULL DEFAULT 'Belum Lunas',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `unik_pesanan_pembayaran` (`id_pesanan`),
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `harga_per_kg`, `estimasi_hari`, `deskripsi`) VALUES
(1, 'Cuci Kering', 5000.00, 2, 'Layanan pencucian dan pengeringan pakaian.'),
(2, 'Cuci Setrika', 7000.00, 3, 'Layanan pencucian, pengeringan, dan penyetrikaan pakaian.'),
(3, 'Setrika Saja', 4000.00, 1, 'Layanan penyetrikaan pakaian tanpa pencucian.'),
(4, 'Laundry Express', 10000.00, 1, 'Layanan laundry dengan waktu pengerjaan lebih cepat.');

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `kontak`, `alamat`) VALUES
(1, 'Salsa Kamel', '081256897543', 'Bandung'),
(2, 'Putri Amelia', '082467890225', 'Bandung'),
(3, 'Rizky Pratama', '083467911012', 'Cimahi');

INSERT INTO `pesanan` (`id_pesanan`, `id_layanan`, `id_pelanggan`, `berat_kg`, `tanggal_masuk`, `tanggal_selesai`, `status_pesanan`, `harga_per_kg`, `total_biaya`) VALUES
(1, 1, 1, 5.00, '2026-12-23 09:00:00', '2026-12-25 09:00:00', 'Selesai', 5000.00, 25000.00),
(2, 2, 2, 3.00, '2026-10-02 10:30:00', '2026-10-05 10:30:00', 'Siap Diambil', 7000.00, 21000.00),
(3, 4, 3, 2.00, '2026-12-18 11:00:00', '2026-12-09 11:00:00', 'Selesai', 10000.00, 20000.00),
(4, 3, 1, 4.00, '2026-01-04 13:15:00', '2026-01-05 13:15:00', 'Diproses', 4000.00, 16000.00);

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `tanggal_pembayaran`, `jumlah_bayar`, `metode_pembayaran`, `status_pembayaran`) VALUES
(1, 1, '2026-12-03 09:15:00', 25000.00, 'QRIS', 'Lunas'),
(2, 2, '2026-12-02 10:35:00', 21000.00, 'Tunai', 'Lunas'),
(3, 3, '2026-12-03 11:10:00', 20000.00, 'Transfer', 'Lunas'),
(4, 4, '2026-12-04 13:20:00', 0.00, 'Tunai', 'Belum Lunas');
