-- Migrasi 002: tambah status 'ditolak' pada pesanan.
ALTER TABLE pesanan MODIFY status ENUM('baru','dikonfirmasi','diproduksi','selesai','diambil','ditolak') NOT NULL DEFAULT 'baru';
