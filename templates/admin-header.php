<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judulHalaman ?? 'Dasbor') ?> - Admin Dayklaim</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <aside class="sidebar">
    <p class="brand">Dayklaim Admin</p>
    <a href="<?= BASE_URL ?>/admin/index.php">Dasbor</a>
    <a href="<?= BASE_URL ?>/admin/pesanan.php">Pesanan</a>
    <a href="<?= BASE_URL ?>/admin/pesanan-tambah.php">Input Manual</a>
    <a href="<?= BASE_URL ?>/admin/produk.php">Produk</a>
    <a href="<?= BASE_URL ?>/admin/galeri.php">Galeri</a>
    <a href="<?= BASE_URL ?>/admin/export.php">Export Excel</a>
    <a href="<?= BASE_URL ?>/admin/logout.php">Keluar</a>
  </aside>
  <main class="admin-main">
