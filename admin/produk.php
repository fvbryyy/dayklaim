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
wajibLogin(); // sebelum proses POST apa pun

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


// --- Proses tambah/edit/hapus produk & galeri ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCek();
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'produk-simpan') {
            $id = (int) ($_POST['id'] ?? 0);
            $foto = unggahFile($_FILES['foto'] ?? [], ['jpg', 'jpeg', 'png', 'webp']);
            $data = [
                'nama' => trim($_POST['nama'] ?? ''),
                'kategori' => trim($_POST['kategori'] ?? ''),
                'bahan' => trim($_POST['bahan'] ?? ''),
                'deskripsi' => trim($_POST['deskripsi'] ?? ''),
                'harga' => max(0, (int) ($_POST['harga_mulai'] ?? 0)),
            ];
            if ($data['nama'] !== '') {
                if ($id > 0) {
                    $sql = 'UPDATE produk SET nama=:nama, kategori=:kategori, bahan=:bahan,
                            deskripsi=:deskripsi, harga_mulai=:harga'
                         . ($foto !== '' ? ', foto=:foto' : '') . ' WHERE id=:id';
                    $param = $data + ['id' => $id];
                    if ($foto !== '') $param['foto'] = $foto;
                    db()->prepare($sql)->execute($param);
                } else {
                    db()->prepare(
                        'INSERT INTO produk (nama, kategori, bahan, deskripsi, harga_mulai, foto)
                         VALUES (:nama, :kategori, :bahan, :deskripsi, :harga, :foto)'
                    )->execute($data + ['foto' => $foto]);
                }
            }
        } elseif ($aksi === 'produk-hapus') {
            db()->prepare('DELETE FROM produk WHERE id = :id')->execute(['id' => (int) $_POST['id']]);
        } elseif ($aksi === 'galeri-simpan') {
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
        } elseif ($aksi === 'galeri-hapus') {
            db()->prepare('DELETE FROM galeri WHERE id = :id')->execute(['id' => (int) $_POST['id']]);
        }
    } catch (RuntimeException | PDOException $e) {
        // Gagal simpan: kembali ke halaman, data lama tetap tampil.
    }
    header('Location: ' . BASE_URL . '/admin/produk.php');
    exit;
}
// Produk yang sedang diedit (?edit=id)
$produkEdit = null;
if (!empty($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM produk WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['edit']]);
    $produkEdit = $stmt->fetch() ?: null;
}

$judulHalaman = 'Kelola Produk';
$menuAktif = 'produk';
require __DIR__ . '/../templates/admin-header.php';
require __DIR__ . '/../templates/bagian-kelola-produk.php';
require __DIR__ . '/../templates/bagian-kelola-galeri.php';
require __DIR__ . '/../templates/admin-footer.php';
