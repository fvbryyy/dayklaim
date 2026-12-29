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
  status ENUM('baru','dikonfirmasi','diproduksi','selesai','diambil') NOT NULL DEFAULT 'baru',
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
