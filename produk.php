<?php
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';
$judulHalaman = 'Produk';
require __DIR__ . '/templates/header.php';
?>
<h1>Produk Produk</h1>
<!-- TODO Sprint 1: ambil data dari tabel produk (status_aktif = 1), tampilkan sebagai kartu. -->
<div class="grid"></div>
<?php require __DIR__ . '/templates/footer.php'; ?>
