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
<title><?= e($judulHalaman ?? 'Dasbor') ?> Admin Dayklaim</title>
<?= linkFont() ?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../assets/css/admin.css') ?>">
</head>
<body>
<div class="page">
<div class="admin">
  <aside class="side">
    <div class="slogo">
      <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Dayklaim">
      <div class="stag">PANEL ADMIN</div>
    </div>
    <button class="btn-menu-admin" type="button" aria-label="Buka menu" aria-controls="smenuAdmin" aria-expanded="false">&#9776;</button>
    <nav class="smenu" id="smenuAdmin">
      <?php foreach ($menuAdmin as $kunci => [$label, $url]): ?>
      <a href="<?= BASE_URL . $url ?>"<?= $menuAktif === $kunci ? ' class="on"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= BASE_URL ?>/admin/logout.php" class="out js-keluar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Logout</a>
    </nav>
  </aside>
  <div class="main">
    <div class="topbar">
      <span class="t1">PANEL ADMIN</span>
      <span class="t2"><?= e($_SESSION['admin_nama'] ?? 'Admin Dayklaim') ?></span>
    </div>
    <div class="content">
