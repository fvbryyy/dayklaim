<?php
// ============================================================
// Halaman Galeri (publik) — Slot A
// Foto dari tabel galeri, bisa difilter per kategori
// lewat chip (Semua/Kaos/Kemeja/Jaket/...).
// Foto yang belum ada ditampilkan tile tipografi.
// ============================================================
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// --- Kategori terpilih dari URL (?kategori=Kaos), kosong = semua ---
$kategoriTerpilih = trim($_GET['kategori'] ?? '');

// --- Ambil daftar kategori + foto dari database ---
$daftarKategori = [];
$daftarFoto = [];
try {
    $stmt = db()->prepare(
        "SELECT DISTINCT kategori FROM galeri WHERE kategori <> '' ORDER BY kategori"
    );
    $stmt->execute();
    $daftarKategori = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if ($kategoriTerpilih !== '') {
        $stmt = db()->prepare(
            'SELECT judul, kategori, foto FROM galeri WHERE kategori = :kategori ORDER BY id DESC'
        );
        $stmt->execute(['kategori' => $kategoriTerpilih]);
    } else {
        $stmt = db()->prepare(
            'SELECT judul, kategori, foto FROM galeri ORDER BY id DESC'
        );
        $stmt->execute();
    }
    $daftarFoto = $stmt->fetchAll();
} catch (PDOException $e) {
    $daftarKategori = [];
    $daftarFoto = []; // database belum diimpor -> pakai foto bawaan
}

// Foto bawaan bila tabel galeri masih kosong: dokumentasi produksi
// asli (assets/img/produksi/). Begitu admin mengisi tabel galeri,
// data database yang tampil.
// Kategori galeri tetap, mengikuti produk Dayklaim. Kategori yang
// belum ada fotonya ditampilkan tile placeholder "Foto menyusul".
$daftarKategori = ['Kaos', 'Kemeja', 'Jaket', 'Polo', 'Jersey', 'Lainnya'];
if (!$daftarFoto) {
    for ($i = 1; $i <= 9; $i++) {
        $daftarFoto[] = [
            'judul' => 'Dokumentasi produksi',
            'kategori' => 'Kaos',
            'foto' => "assets/img/produksi/produksi-$i.webp",
        ];
    }
    if ($kategoriTerpilih !== '' && $kategoriTerpilih !== 'Kaos') {
        $daftarFoto = [];
    }
}

$judulHalaman = 'Galeri';
$halamanAktif = 'galeri';
require __DIR__ . '/templates/header.php';
?>

<!-- ===== Kepala halaman ===== -->
<section class="band">
  <h1>GALERI</h1>
</section>

<!-- ===== Galeri produksi ===== -->
<section class="sec">
  <div class="sec-head">
  </div>

  <!-- Filter kategori -->
  <div class="chips">
    <a class="chip<?= $kategoriTerpilih === '' ? ' on' : '' ?>" href="<?= BASE_URL ?>/galeri.php">Semua</a>
    <?php foreach ($daftarKategori as $kategori): ?>
    <a class="chip<?= $kategoriTerpilih === $kategori ? ' on' : '' ?>"
       href="<?= BASE_URL ?>/galeri.php?kategori=<?= urlencode($kategori) ?>"><?= e($kategori) ?></a>
    <?php endforeach; ?>
  </div>

  <?php if (!$daftarFoto): ?>
  <!-- Placeholder: kategori ini belum ada fotonya -->
  <div class="g9">
    <?php for ($i = 0; $i < 6; $i++): ?>
    <div class="gph">
      <div class="ty <?= kelasTile($i) ?>"><span><?= e(strtoupper($kategoriTerpilih)) ?><br><small>Foto menyusul</small></span></div>
    </div>
    <?php endfor; ?>
  </div>
  <?php else: ?>
  <div class="g9">
    <?php foreach ($daftarFoto as $i => $foto): ?>
    <div class="gph">
      <?php if (!empty($foto['foto'])): ?>
      <img src="<?= e(urlFoto($foto['foto'], '/assets/img/katalog/kaos.webp')) ?>" alt="<?= e($foto['judul']) ?>">
      <?php else: ?>
      <div class="ty <?= kelasTile($i) ?>"><span><?= e(strtoupper($foto['judul'])) ?></span></div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- ===== Kartu ajakan WhatsApp ===== -->
<?php require __DIR__ . '/templates/kartu-wa.php'; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>
