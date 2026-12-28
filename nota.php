<?php
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';
$judulHalaman = 'E-Nota';
require __DIR__ . '/templates/header.php';
?>
<?php
// TODO Sprint 2: ambil pesanan berdasarkan $_GET['t'] (token) dari tabel pesanan.
// Tampilkan: nota (rincian, total, uang muka, sisa), linimasa dari riwayat_status,
// dan bagian Syarat & Ketentuan. Token tidak valid -> tampilkan pesan tidak ditemukan.
?>
<h1>E-Nota</h1>
<?php require __DIR__ . '/templates/footer.php'; ?>
