<?php
// ============================================================
// Halaman Kelola Produk & Galeri (admin) — Slot D
// Satu halaman sesuai desain v21: tabel produk di atas,
// grid galeri di bawah. Menu sidebar "Galeri" membuka
// admin/galeri.php yang menampilkan bagian galerinya saja.
// TODO Slot D: CRUD produk + unggah foto (validasi ekstensi
// dan ukuran, simpan ke assets/uploads/). Lihat KEAMANAN.md.
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';

// --- Data produk + galeri dari database ---
$daftarProduk = [];
$daftarGaleri = [];
try {
    $stmt = db()->prepare('SELECT * FROM produk ORDER BY id');
    $stmt->execute();
    $daftarProduk = $stmt->fetchAll();

    $stmt = db()->prepare('SELECT * FROM galeri ORDER BY id DESC');
    $stmt->execute();
    $daftarGaleri = $stmt->fetchAll();
} catch (PDOException $e) {
    // Database belum diimpor: tampilkan keadaan kosong.
}

$judulHalaman = 'Kelola Produk';
$menuAktif = 'produk';
require __DIR__ . '/../templates/admin-header.php';
require __DIR__ . '/../templates/bagian-kelola-produk.php';
require __DIR__ . '/../templates/bagian-kelola-galeri.php';
require __DIR__ . '/../templates/admin-footer.php';
