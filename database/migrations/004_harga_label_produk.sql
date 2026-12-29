-- Migrasi 004: label harga kisaran produk (editan Feri).
ALTER TABLE produk ADD COLUMN harga_label VARCHAR(50) DEFAULT '' AFTER harga_mulai;
UPDATE produk SET harga_label = 'Rp55–65rb' WHERE nama = 'Kaos';
UPDATE produk SET harga_label = 'Rp100–140rb' WHERE nama = 'Kemeja';
UPDATE produk SET harga_label = 'Rp150–180rb' WHERE nama = 'Jaket';
UPDATE produk SET harga_label = 'Rp85–100rb' WHERE nama = 'Polo';
UPDATE produk SET harga_label = 'Rp85–110rb' WHERE nama = 'Jersey';
UPDATE produk SET harga_label = 'Rp100–140rb' WHERE nama = 'Corsa';
UPDATE produk SET harga_label = 'Mulai Rp50rb' WHERE nama = 'Flag';
UPDATE produk SET harga_label = 'Mulai Rp15rb' WHERE nama = 'Stiker';
