-- Migrasi 003: isi awal produk dan galeri dari katalog/foto asli,
-- supaya yang tampil di customer sama dengan yang dikelola admin.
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
