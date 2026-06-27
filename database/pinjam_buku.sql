-- Database: pinjam_buku
CREATE DATABASE IF NOT EXISTS `pinjam_buku` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pinjam_buku`;

CREATE TABLE IF NOT EXISTS `buku` (
  `id_buku` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_buku` VARCHAR(20) NOT NULL,
  `judul_buku` VARCHAR(150) NOT NULL,
  `penulis` VARCHAR(100) NOT NULL,
  `penerbit` VARCHAR(100) NOT NULL,
  `tahun_terbit` VARCHAR(10) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `stok` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `anggota` (
  `id_anggota` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_anggota` VARCHAR(100) NOT NULL,
  `jenis_kelamin` VARCHAR(20) NOT NULL,
  `alamat` TEXT NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id_peminjaman` INT AUTO_INCREMENT PRIMARY KEY,
  `id_anggota` INT NOT NULL,
  `id_buku` INT NOT NULL,
  `tanggal_pinjam` DATE NOT NULL,
  `tanggal_kembali` DATE NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Dipinjam',
  FOREIGN KEY (`id_anggota`) REFERENCES `anggota`(`id_anggota`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `buku` (`kode_buku`, `judul_buku`, `penulis`, `penerbit`, `tahun_terbit`, `kategori`, `stok`) VALUES
('BK-001', 'Pemrograman PHP untuk Pemula', 'Budi Santoso', 'Graha Ilmu', '2022', 'Teknologi', 6),
('BK-002', 'Dasar-dasar MySQL dan Database', 'Siti Aminah', 'Erlangga', '2021', 'Teknologi', 5),
('BK-003', 'Manajemen Perpustakaan Modern', 'Arief Hidayat', 'Dika Media', '2020', 'Manajemen', 3);

INSERT INTO `anggota` (`nama_anggota`, `jenis_kelamin`, `alamat`, `no_hp`, `email`) VALUES
('Rina Putri', 'Perempuan', 'Jl. Melati No. 12, Jakarta', '081234567890', 'rina@example.com'),
('Andi Wijaya', 'Laki-laki', 'Jl. Mawar No. 7, Bandung', '081234112233', 'andi@example.com'),
('Sari Wulandari', 'Perempuan', 'Jl. Kenanga No. 15, Surabaya', '082112233445', 'sari@example.com');

INSERT INTO `peminjaman` (`id_anggota`, `id_buku`, `tanggal_pinjam`, `tanggal_kembali`, `status`) VALUES
(1, 1, '2026-06-20', '2026-06-27', 'Dipinjam'),
(2, 2, '2026-06-18', '2026-06-25', 'Dikembalikan');
