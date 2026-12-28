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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,700;0,800;1,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="page">
<div class="navpill">
  <nav>
    <a href="<?= BASE_URL ?>/index.php"<?= $halamanAktif === 'beranda' ? ' class="active"' : '' ?>>BERANDA</a>
    <a href="<?= BASE_URL ?>/produk.php"<?= $halamanAktif === 'produk' ? ' class="active"' : '' ?>>PRODUK</a>
    <a href="<?= BASE_URL ?>/galeri.php"<?= $halamanAktif === 'galeri' ? ' class="active"' : '' ?>>GALERI</a>
    <a href="<?= BASE_URL ?>/pesan.php"<?= $halamanAktif === 'pesan' ? ' class="active"' : '' ?>>PESAN</a>
  </nav>
</div>
