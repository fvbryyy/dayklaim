<?php
// Kepala panel admin: sidebar gelap + topbar (desain v21), otomatis wajib login.
// Halaman admin menentukan $judulHalaman dan $menuAktif sebelum require file ini:
// 'dasbor' | 'pesanan' | 'input-manual' | 'produk' | 'galeri' | 'export'.
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin();
$menuAktif = $menuAktif ?? '';
$menuAdmin = [
    'dasbor'       => ['Dasbor', '/admin/index.php'],
    'pesanan'      => ['Pesanan', '/admin/pesanan.php'],
    'input-manual' => ['Input Manual', '/admin/pesanan-tambah.php'],
    'produk'       => ['Produk', '/admin/produk.php'],
    'galeri'       => ['Galeri', '/admin/galeri.php'],
    'export'       => ['Ekspor Excel', '/admin/export.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judulHalaman ?? 'Dasbor') ?> &mdash; Admin Dayklaim</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,700;0,800;1,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="page">
<div class="admin">
  <aside class="side">
    <div class="slogo">
      <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Dayklaim">
      <div class="stag">PANEL ADMIN</div>
    </div>
    <nav class="smenu">
      <?php foreach ($menuAdmin as $kunci => [$label, $url]): ?>
      <a href="<?= BASE_URL . $url ?>"<?= $menuAktif === $kunci ? ' class="on"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= BASE_URL ?>/admin/logout.php" class="out">Logout</a>
    </nav>
  </aside>
  <div class="main">
    <div class="topbar">
      <span class="t1">PANEL ADMIN</span>
      <span class="t2"><?= e($_SESSION['admin_nama'] ?? 'Admin Dayklaim') ?></span>
    </div>
    <div class="content">
