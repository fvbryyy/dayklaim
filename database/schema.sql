-- Skema basis data Dayklaim Indonesia (MySQL)
-- Sesuai Dokumen Perancangan Sistem (class diagram).
-- E-nota memakai dua token acak (token + token2) di URL, tanpa login.
-- Kolom alamat diisi admin saat konfirmasi lewat WhatsApp (form web tidak menanyakannya).

CREATE DATABASE IF NOT EXISTS dayklaim CHARACTER SET utf8mb4;
USE dayklaim;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) DEFAULT '',
  bahan VARCHAR(100) DEFAULT '',
  deskripsi TEXT,
  harga_mulai INT DEFAULT 0,
  harga_label VARCHAR(50) DEFAULT '',
  foto VARCHAR(255) DEFAULT '',
  status_aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE galeri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) DEFAULT '',
  foto VARCHAR(255) NOT NULL,
  deskripsi TEXT,
  tanggal DATE
) ENGINE=InnoDB;

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  token VARCHAR(32) NOT NULL UNIQUE,
  token2 VARCHAR(32) NOT NULL UNIQUE,
  nama_pelanggan VARCHAR(100) NOT NULL,
  no_whatsapp VARCHAR(20) NOT NULL,
  alamat VARCHAR(255) DEFAULT '',
  produk_id INT NULL,
  jenis_produk VARCHAR(100) NOT NULL,
  bahan VARCHAR(100) DEFAULT '',
  jumlah INT NOT NULL DEFAULT 12,
  catatan TEXT,
  file_desain VARCHAR(255) DEFAULT '',
  deadline DATE NULL,
  sumber ENUM('web','manual') NOT NULL DEFAULT 'web',
  status ENUM('baru','dikonfirmasi','diproduksi','selesai','diambil','ditolak') NOT NULL DEFAULT 'baru',
  total_harga INT NOT NULL DEFAULT 0,
  uang_muka INT NOT NULL DEFAULT 0,
  sisa_bayar INT NOT NULL DEFAULT 0,
  tanggal_pesan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pesanan_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE riwayat_status (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  status VARCHAR(30) NOT NULL,
  waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  keterangan VARCHAR(255) DEFAULT '',
  CONSTRAINT fk_riwayat_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Akun admin awal: username "admin", kata sandi "admin123"
-- WAJIB diganti setelah login pertama!
INSERT INTO admin (username, password, nama)
VALUES ('admin', '$2b$12$GlsSelz85j1wcv6GODluMuYqi0CQHR.2.vJ9bQDDcZsVKxsY2UUUK', 'Owner Dayklaim');

-- Isi awal produk dan galeri (sama dengan migrasi 003)
INSERT INTO produk (nama, kategori, bahan, deskripsi, harga_mulai, foto, status_aktif) VALUES
('Kaos', 'Kaos', '', '', 55000, '/assets/img/katalog/kaos.webp', 1),
('Kemeja', 'Kemeja', '', '', 100000, '/assets/img/katalog/kemeja-corsa.webp', 1),
('Jaket', 'Jaket', '', '', 150000, '/assets/img/katalog/hoodie.webp', 1),
('Polo', 'Polo', '', '', 85000, '/assets/img/katalog/polo.webp', 1),
('Jersey', 'Jersey', '', '', 85000, '/assets/img/katalog/jersey.webp', 1),
('Corsa', 'Corsa', '', '', 100000, '/assets/img/katalog/kemeja-corsa.webp', 1),
('Flag', 'Flag', '', '', 50000, '', 1),
('Stiker', 'Stiker', '', '', 15000, '', 1);

INSERT INTO galeri (judul, kategori, foto, deskripsi, tanggal) VALUES
('Produksi Kaos 1', 'Kaos', '/assets/img/produksi/produksi-1.webp', '', NULL),
('Produksi Kaos 2', 'Kaos', '/assets/img/produksi/produksi-2.webp', '', NULL),
('Produksi Kaos 3', 'Kaos', '/assets/img/produksi/produksi-3.webp', '', NULL),
('Produksi Kaos 4', 'Kaos', '/assets/img/produksi/produksi-4.webp', '', NULL),
('Produksi Kaos 5', 'Kaos', '/assets/img/produksi/produksi-5.webp', '', NULL),
('Produksi Kaos 6', 'Kaos', '/assets/img/produksi/produksi-6.webp', '', NULL),
('Produksi Kaos 7', 'Kaos', '/assets/img/produksi/produksi-7.webp', '', NULL),
('Produksi Kaos 8', 'Kaos', '/assets/img/produksi/produksi-8.webp', '', NULL),
('Produksi Kaos 9', 'Kaos', '/assets/img/produksi/produksi-9.webp', '', NULL);
