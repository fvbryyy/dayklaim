<?php
// ============================================================
<<<<<<< HEAD
// Halaman Kelola Produk & Galeri (admin)
// Satu halaman sesuai desain v21: tabel produk di atas,
// grid galeri di bawah. Menu sidebar "Galeri" membuka
// admin/galeri.php yang menampilkan bagian galerinya saja.
=======
// Halaman Kelola Produk (admin) — Slot D
// Kelola galeri ada di halaman tersendiri: admin/galeri.php.
// TODO Slot D: CRUD produk + unggah foto (validasi ekstensi
// dan ukuran, simpan ke assets/uploads/). Lihat KEAMANAN.md.
// ============================================================
>>>>>>> origin/edited-ver1
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin(); // sebelum proses POST apa pun

// --- Data produk dari database ---
$daftarProduk = [];
try {
    $stmt = db()->prepare('SELECT * FROM produk ORDER BY id');
    $stmt->execute();
    $daftarProduk = $stmt->fetchAll();

} catch (PDOException $e) {
    // Database belum diimpor: tampilkan keadaan kosong.
}


// --- Proses tambah/edit/hapus produk ---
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
                'harga_label' => substr(trim($_POST['harga_label'] ?? ''), 0, 50),
            ];
            if ($data['nama'] !== '') {
                if ($id > 0) {
                    $sql = 'UPDATE produk SET nama=:nama, kategori=:kategori, bahan=:bahan,
                            deskripsi=:deskripsi, harga_label=:harga_label'
                         . ($foto !== '' ? ', foto=:foto' : '') . ' WHERE id=:id';
                    $param = $data + ['id' => $id];
                    if ($foto !== '') $param['foto'] = $foto;
                    db()->prepare($sql)->execute($param);
                } else {
                    db()->prepare(
                        'INSERT INTO produk (nama, kategori, bahan, deskripsi, harga_label, foto)
                         VALUES (:nama, :kategori, :bahan, :deskripsi, :harga_label, :foto)'
                    )->execute($data + ['foto' => $foto]);
                }
            }
        } elseif ($aksi === 'produk-hapus') {
            db()->prepare('DELETE FROM produk WHERE id = :id')->execute(['id' => (int) $_POST['id']]);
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
require __DIR__ . '/../templates/admin-footer.php';
