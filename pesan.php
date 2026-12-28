<?php
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';
$judulHalaman = 'Form Pemesanan';
require __DIR__ . '/templates/header.php';
?>
<h1>Form Pemesanan</h1>
<!-- TODO Sprint 2:
     1. Tampilkan form (nama, no. WhatsApp, jenis produk, bahan, jumlah min. 12,
        catatan, deadline).
     2. Saat disubmit: validasi, simpan ke tabel pesanan (sumber 'web'),
        buat token e-nota, catat riwayat status 'baru'.
     3. Tampilkan tautan e-nota + tombol WhatsApp (tautanWa ke WA_ADMIN). -->
<?php require __DIR__ . '/templates/footer.php'; ?>
