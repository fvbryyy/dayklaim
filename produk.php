<?php
// ============================================================
// Halaman Produk (publik) — Slot A
// Katalog dari tabel produk (yang status_aktif = 1).
// Produk tanpa foto sendiri memakai foto katalog asli bawaan
// (assets/img/katalog/); yang belum ada fotonya (Flag/Stiker)
// ditampilkan sebagai tile tipografi desain v21.
// ============================================================
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// --- Ambil produk aktif dari database ---
$daftarProduk = [];
try {
    $stmt = db()->prepare(
        'SELECT nama, deskripsi, harga_mulai, foto
         FROM produk
         WHERE status_aktif = 1
         ORDER BY id'
    );
    $stmt->execute();
    $daftarProduk = $stmt->fetchAll();
} catch (PDOException $e) {
    $daftarProduk = []; // database belum diimpor -> pakai katalog bawaan
}

// Katalog bawaan bila tabel produk masih kosong, supaya halaman
// tetap menampilkan delapan produk desain v21 dengan foto katalog
// asli. Begitu admin mengisi tabel produk, data database yang tampil.
if (!$daftarProduk) {
    $daftarProduk = [
        ['nama' => 'Kaos',   'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
        ['nama' => 'Kemeja', 'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
        ['nama' => 'Jaket',  'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
        ['nama' => 'Polo',   'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
        ['nama' => 'Jersey', 'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
        ['nama' => 'Corsa',  'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
        ['nama' => 'Flag',   'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
        ['nama' => 'Stiker', 'deskripsi' => '', 'harga_mulai' => 0, 'foto' => ''],
    ];
}

$judulHalaman = 'Produk';
$halamanAktif = 'produk';
require __DIR__ . '/templates/header.php';
?>

<!-- ===== Kepala halaman ===== -->
<section class="band">
  <div class="band-kicker">DAYKLAIM INDONESIA</div>
  <h1>PRODUK <span class="red">KAMI</span></h1>
  <p class="band-sub">Kaos, kemeja, jaket, dan lainnya &mdash; harga menyesuaikan bahan dan jumlah. Minimal pemesanan 12 pcs per desain.</p>
</section>

<!-- ===== Katalog produk ===== -->
<section class="sec">
  <h2>Semua produk</h2>
  <p class="sec-sub">Delapan jenis produk yang bisa dipesan di Dayklaim.</p>

  <?php if (!$daftarProduk): ?>
  <!-- Keadaan kosong: tabel produk belum ada isinya -->
  <div class="empty">
    <h3>Katalog belum tersedia</h3>
    <p>Produk akan tampil di sini setelah ditambahkan admin.<br>
    Sementara itu, konsultasikan kebutuhan Anda via WhatsApp.</p>
  </div>
  <?php else: ?>
  <div class="pgrid">
    <?php foreach ($daftarProduk as $i => $produk): ?>
    <div class="pcard">
      <?php $fotoProduk = $produk['foto'] ?: fotoKatalogBawaan($produk['nama']); ?>
      <?php if (!empty($fotoProduk)): ?>
      <div class="ph">
        <img src="<?= e(urlFoto($fotoProduk, '/assets/img/katalog/kaos.webp')) ?>" alt="<?= e($produk['nama']) ?>">
      </div>
      <?php else: ?>
      <div class="ph ty <?= kelasTile($i) ?>">
        <span><?= e(strtoupper($produk['nama'])) ?></span>
      </div>
      <?php endif; ?>
      <div class="bd">
        <h3><?= e($produk['nama']) ?></h3>
        <p class="desc">
          <?= e($produk['deskripsi'] ?: 'Harga menyesuaikan bahan & jumlah.') ?>
          <?php if ((int) $produk['harga_mulai'] > 0): ?>
          <br>Mulai dari <strong><?= rupiah((int) $produk['harga_mulai']) ?></strong>
          <?php endif; ?>
        </p>
        <a class="pesan" href="<?= BASE_URL ?>/pesan.php?produk=<?= urlencode($produk['nama']) ?>">PESAN</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- ===== Kartu ajakan WhatsApp ===== -->
<?php require __DIR__ . '/templates/kartu-wa.php'; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>
