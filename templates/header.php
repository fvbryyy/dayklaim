<?php
// Kepala halaman publik: <head>, font, CSS, dan navbar pil gelap (desain v21).
// Halaman yang memakai template ini menentukan $judulHalaman dan $halamanAktif
// ('beranda' | 'produk' | 'galeri' | 'pesan') sebelum require file ini.
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
$halamanAktif = $halamanAktif ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judulHalaman ?? 'Dayklaim Indonesia') ?> &mdash; Dayklaim</title>
<?= linkFont() ?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="page">
<!-- Strip promo berjalan: fakta usaha saja, tanpa harga/klaim karangan -->
<div class="strip-promo" aria-label="Info Dayklaim">
  <div class="strip-promo-track">
    <span>MIN. ORDER 12 PCS<b>&bull;</b>DP 50%<b>&bull;</b>LACAK STATUS VIA E-NOTA<b>&bull;</b>SEJAK 2018<b>&bull;</b></span>
    <span aria-hidden="true">MIN. ORDER 12 PCS<b>&bull;</b>DP 50%<b>&bull;</b>LACAK STATUS VIA E-NOTA<b>&bull;</b>SEJAK 2018<b>&bull;</b></span>
  </div>
</div>
<div class="navpill">
  <nav>
    <a href="<?= BASE_URL ?>/index.php"<?= $halamanAktif === 'beranda' ? ' class="active"' : '' ?>>BERANDA</a>
    <a href="<?= BASE_URL ?>/produk.php"<?= $halamanAktif === 'produk' ? ' class="active"' : '' ?>>PRODUK</a>
    <a href="<?= BASE_URL ?>/galeri.php"<?= $halamanAktif === 'galeri' ? ' class="active"' : '' ?>>GALERI</a>
    <a href="<?= BASE_URL ?>/pesan.php"<?= $halamanAktif === 'pesan' ? ' class="active"' : '' ?>>PESAN</a>
  </nav>
</div>
