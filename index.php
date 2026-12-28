<?php
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';
$judulHalaman = 'Beranda';
require __DIR__ . '/templates/header.php';
?>
<h1>Konveksi Dayklaim Indonesia</h1>
<p>Kaos, kemeja, jaket, corsa, polo, jersey, dan lainnya. Minimal order 12 pcs.</p>
<p><a class="btn" href="<?= BASE_URL ?>/produk.php">Lihat Produk</a>
   <a class="btn btn-wa" href="<?= BASE_URL ?>/pesan.php">Pesan Sekarang</a></p>
<!-- TODO Sprint 1: sambutan, keunggulan, produk unggulan, galeri pilihan. -->
<?php require __DIR__ . '/templates/footer.php'; ?>
