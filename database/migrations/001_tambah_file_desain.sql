-- Kolom file desain hasil unggahan form pesanan.
ALTER TABLE pesanan ADD COLUMN file_desain VARCHAR(255) DEFAULT '' AFTER catatan;
