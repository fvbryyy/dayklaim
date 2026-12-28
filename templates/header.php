<?php require_once __DIR__ . '/../app/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judulHalaman ?? 'Dayklaim Indonesia') ?> - Konveksi Dayklaim Indonesia</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="brand" href="<?= BASE_URL ?>/index.php">Dayklaim Indonesia</a>
    <nav>
      <a href="<?= BASE_URL ?>/index.php">Beranda</a>
      <a href="<?= BASE_URL ?>/produk.php">Produk</a>
      <a href="<?= BASE_URL ?>/galeri.php">Galeri</a>
      <a href="<?= BASE_URL ?>/pesan.php" class="btn">Pesan Sekarang</a>
    </nav>
  </div>
</header>
<main class="container">
