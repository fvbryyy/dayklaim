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
wajibLogin(); // sebelum proses POST apa pun

// --- Data galeri dari database ---
$daftarGaleri = [];
try {
    $stmt = db()->prepare('SELECT * FROM galeri ORDER BY id DESC');
    $stmt->execute();
    $daftarGaleri = $stmt->fetchAll();
} catch (PDOException $e) {
    // Database belum diimpor: tampilkan keadaan kosong.
}


// --- Proses unggah/hapus foto galeri ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCek();
    try {
        if (($_POST['aksi'] ?? '') === 'galeri-simpan') {
            $foto = unggahFile($_FILES['foto'] ?? [], ['jpg', 'jpeg', 'png', 'webp']);
            if ($foto !== '') {
                db()->prepare(
                    'INSERT INTO galeri (judul, kategori, foto, tanggal) VALUES (:judul, :kategori, :foto, CURDATE())'
                )->execute([
                    'judul' => trim($_POST['judul'] ?? 'Hasil produksi'),
                    'kategori' => trim($_POST['kategori'] ?? 'Kaos'),
                    'foto' => $foto,
                ]);
            }
        } elseif (($_POST['aksi'] ?? '') === 'galeri-hapus') {
            db()->prepare('DELETE FROM galeri WHERE id = :id')->execute(['id' => (int) $_POST['id']]);
        }
    } catch (RuntimeException | PDOException $e) {
    }
    header('Location: ' . BASE_URL . '/admin/galeri.php');
    exit;
}

$judulHalaman = 'Kelola Galeri';
$menuAktif = 'galeri';
require __DIR__ . '/../templates/admin-header.php';
require __DIR__ . '/../templates/bagian-kelola-galeri.php';
require __DIR__ . '/../templates/admin-footer.php';
