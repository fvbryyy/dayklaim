<?php
// ============================================================
// Halaman Kelola Galeri (admin) — Slot D
// Menampilkan bagian galeri saja (markup sama dengan bagian
// bawah admin/produk.php, lewat template bersama).
// TODO Slot D: unggah/hapus foto galeri (validasi ekstensi
// dan ukuran, simpan ke assets/uploads/). Lihat KEAMANAN.md.
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';

// --- Data galeri dari database ---
$daftarGaleri = [];
try {
    $stmt = db()->prepare('SELECT * FROM galeri ORDER BY id DESC');
    $stmt->execute();
    $daftarGaleri = $stmt->fetchAll();
} catch (PDOException $e) {
    // Database belum diimpor: tampilkan keadaan kosong.
}

$judulHalaman = 'Kelola Galeri';
$menuAktif = 'galeri';
require __DIR__ . '/../templates/admin-header.php';
require __DIR__ . '/../templates/bagian-kelola-galeri.php';
require __DIR__ . '/../templates/admin-footer.php';
