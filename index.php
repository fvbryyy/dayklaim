<?php
// ============================================================
// Halaman Beranda (publik) — Slot A
// Tampilan mengikuti desain v21. Section produk dan galeri
// mengambil data dari database; kalau database masih kosong,
// ditampilkan foto bawaan desain supaya halaman tetap utuh.
// ============================================================
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// --- Teks yang gampang diganti tim ada di sini ---
$statistik = [
    ['2018', 'Sejak berdiri'],
    ['&plusmn;1.000', 'pcs per bulan'],
    ['&plusmn;20', 'order per bulan'],
    ['12', 'pcs min. order'],
];
$keunggulan = [
    ['01', 'Produksi Langsung di Workshop Sendiri', 'Pesanan dikerjakan langsung oleh tim Dayklaim di Bantul, tanpa perantara &mdash; harga menyesuaikan produk, bahan, dan jumlah.', false],
    ['02', 'Minimal Order 12 Pcs', 'Mulai dari 12 pcs per desain, cocok untuk komunitas, sekolah, sampai instansi. DP 50%, sisanya saat ambil/kirim.', false],
    ['03', 'Pantau Status via E-Nota', 'Setiap pesanan dapat tautan e-nota: cek status produksi kapan saja tanpa login dan tanpa perlu tanya-tanya.', true],
];
$langkahPesan = [
    'Pilih produk',
    'Isi form pemesanan',
    'Bayar DP 50%',
    'Produksi',
    'Cek status di e-nota',
    'Pelunasan &amp; ambil/kirim',
];
// Foto produksi asli dari Drive (folder Aset > Produksi), file di
// assets/img/produksi/. Labelnya masih umum, sesuaikan per foto
// (mis. cutting, jahit, finishing) setelah dilihat isinya.
$produksi = [];
for ($i = 1; $i <= 9; $i++) {
    $produksi[] = ["produksi/produksi-$i.webp", 'Dokumentasi produksi'];
}
$faq = [
    ['Minimal pemesanan berapa pcs?', 'Minimal 12 pcs per desain. Untuk jumlah khusus, konsultasikan dulu via WhatsApp.'],
    ['Berapa DP yang harus dibayar?', 'DP 50% dari total harga. Produksi dimulai setelah detail pesanan disepakati dan DP diterima, sisanya dilunasi saat ambil/kirim.'],
    ['Bagaimana cara melacak pesanan saya?', 'Setelah pesan, Anda menerima tautan e-nota. Buka tautan itu kapan saja untuk melihat status pesanan, tanpa perlu login.'],
    ['Apakah bisa konsultasi dulu sebelum pesan?', 'Bisa. Klik tombol Chat Sekarang untuk konsultasi via WhatsApp &mdash; gratis, tanpa ribet.'],
];

// --- Data produk & galeri dari database (maksimal 3 untuk Beranda) ---
$produkBeranda = [];
$galeriBeranda = [];
try {
    $stmt = db()->prepare(
        'SELECT nama, foto FROM produk WHERE status_aktif = 1 ORDER BY id LIMIT 3'
    );
    $stmt->execute();
    $produkBeranda = $stmt->fetchAll();

    $stmt = db()->prepare('SELECT judul, foto FROM galeri ORDER BY id DESC LIMIT 3');
    $stmt->execute();
    $galeriBeranda = $stmt->fetchAll();
} catch (PDOException $e) {
    // Database belum diimpor: pakai tampilan bawaan desain di bawah.
    $produkBeranda = [];
    $galeriBeranda = [];
}
// Cadangan bila tabel masih kosong (foto katalog asli dari Drive).
if (!$produkBeranda) {
    $produkBeranda = [
        ['nama' => 'Kaos', 'foto' => 'assets/img/katalog/kaos.webp'],
        ['nama' => 'Kemeja', 'foto' => 'assets/img/katalog/kemeja-corsa.webp'],
        ['nama' => 'Jaket', 'foto' => 'assets/img/katalog/hoodie.webp'],
    ];
}
if (!$galeriBeranda) {
    $galeriBeranda = [
        ['judul' => 'Kaos', 'foto' => 'assets/img/katalog/kaos.webp'],
        ['judul' => 'Kemeja', 'foto' => 'assets/img/katalog/kemeja-corsa.webp'],
        ['judul' => 'Hoodie', 'foto' => 'assets/img/katalog/hoodie.webp'],
    ];
}

$judulHalaman = 'Beranda';
$halamanAktif = 'beranda';
require __DIR__ . '/templates/header.php';
?>

<!-- ===== Hero ===== -->
<section class="hero">
  <div class="hero-img">
    <img src="<?= BASE_URL ?>/assets/img/produksi/produksi-1.webp" alt="Produksi sablon kaos Dayklaim">
  </div>
  <div class="hero-blend"></div>
  <div class="hero-in">
    <div class="h-line1">TEMPAT BIKIN KAOS</div>
    <div class="h-dayklaim">DAYKLAIM</div>
    <div class="slogan">
      <span class="dash"></span>
      <span class="txt">Let&rsquo;s Print Together</span>
    </div>
    <div class="cta-row">
      <a class="btn-cta" href="<?= BASE_URL ?>/pesan.php">PESAN SEKARANG</a>
      <a class="link-produk" href="<?= BASE_URL ?>/produk.php">Lihat produk</a>
    </div>
  </div>
</section>

<!-- ===== Marquee produk (berjalan pelan, isi digandakan supaya nyambung) ===== -->
<div class="marquee">
  <div class="marquee-track"><span>KAOS<b>•</b>KEMEJA<b>•</b>JAKET<b>•</b>CORSA<b>•</b>POLO<b>•</b>MAKLOON<b>•</b>DTF<b>•</b>JERSEY<b>•</b>FLAG<b>•</b>STIKER<b>•</b></span><span aria-hidden="true">KAOS<b>•</b>KEMEJA<b>•</b>JAKET<b>•</b>CORSA<b>•</b>POLO<b>•</b>MAKLOON<b>•</b>DTF<b>•</b>JERSEY<b>•</b>FLAG<b>•</b>STIKER<b>•</b></span></div>
</div>

<!-- ===== Statistik usaha ===== -->
<section class="stats">
  <?php foreach ($statistik as [$angka, $label]): ?>
  <div class="stat">
    <div class="num"><?= $angka ?></div>
    <div class="lab"><?= e($label) ?></div>
  </div>
  <?php endforeach; ?>
</section>

<!-- ===== Produk kami (data dari tabel produk) ===== -->
<section class="prod2">
  <div class="sec-head">
    <h2>Produk kami</h2>
    <a class="sec-link" href="<?= BASE_URL ?>/produk.php">Semua produk &rarr;</a>
  </div>
  <div class="prodgrid">
    <?php foreach ($produkBeranda as $i => $produk): ?>
      <?php $fotoProduk = $produk['foto'] ?: fotoKatalogBawaan($produk['nama']); ?>
      <?php if (!empty($fotoProduk)): ?>
    <a class="ptile photo" href="<?= BASE_URL ?>/produk.php">
      <img src="<?= e(urlFoto($fotoProduk, '/assets/img/katalog/kaos.webp')) ?>" alt="<?= e($produk['nama']) ?>">
      <span><?= e(strtoupper($produk['nama'])) ?></span>
    </a>
      <?php else: ?>
    <a class="ptile <?= kelasTile($i) ?>" href="<?= BASE_URL ?>/produk.php">
      <span><?= e(strtoupper($produk['nama'])) ?></span>
    </a>
      <?php endif; ?>
    <?php endforeach; ?>
    <a class="ptile more" href="<?= BASE_URL ?>/produk.php">
      <span>Lihat Semua<br>Produk &rarr;</span>
    </a>
  </div>
</section>

<!-- ===== Kenapa pilih Dayklaim ===== -->
<section class="why2">
  <div class="bar"></div>
  <h2>Kenapa pilih Dayklaim</h2>
  <p class="sec-sub">Harga jelas, DP jelas, status jelas.</p>
  <div class="whygrid">
    <?php foreach ($keunggulan as [$ikon, $judul, $teks, $sorot]): ?>
    <div class="whycard<?= $sorot ? ' hot' : '' ?>">
      <div class="whyic"><?= $ikon ?></div>
      <h3><?= e($judul) ?></h3>
      <p><?= $teks ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== Galeri (data dari tabel galeri) ===== -->
<section class="gal2">
  <div class="bar"></div>
  <h2>Galeri</h2>
  <p class="sec-sub">Dokumentasi hasil produksi Dayklaim.</p>
  <div class="galgrid">
    <?php foreach ($galeriBeranda as $i => $foto): ?>
    <div class="gph<?= $i === 1 ? ' off' : '' ?>">
      <img src="<?= e(urlFoto($foto['foto'], '/assets/img/katalog/kaos.webp')) ?>" alt="<?= e($foto['judul']) ?>">
      <span><?= e($foto['judul']) ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== Cara pesan ===== -->
<section class="cara2" id="cara-pesan">
  <div class="bar"></div>
  <h2>Cara pesan</h2>
  <p class="sec-sub">Enam langkah, dari pilih produk sampai pelunasan.</p>
  <div class="steps2">
    <?php foreach ($langkahPesan as $i => $langkah): ?>
    <div class="step2">
      <span class="n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
      <span class="t"><?= $langkah ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== Produksi ===== -->
<section class="prodsec">
  <div class="bar"></div>
  <h2>Produksi</h2>
  <p class="sec-sub">Dikerjakan tim profesional &mdash; dari konsultasi sampai pengiriman.</p>
  <div class="galgrid">
    <?php foreach ($produksi as [$berkas, $label]): ?>
    <div class="gph">
      <img src="<?= BASE_URL ?>/assets/img/<?= e($berkas) ?>" alt="<?= strip_tags($label) ?>">
      <span><?= $label ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== FAQ ===== -->
<section class="faq2" id="faq">
  <div class="bar"></div>
  <h2>Sering ditanyakan</h2>
  <p class="sec-sub">Sebelum pesan, cek dulu di sini.</p>
  <div style="margin-top:12px;">
    <?php foreach ($faq as $i => [$tanya, $jawab]): ?>
    <div class="faqitem">
      <div class="q">
        <span><?= e($tanya) ?></span>
        <span class="pm"><?= $i === 0 ? '&minus;' : '+' ?></span>
      </div>
      <div class="a"<?= $i === 0 ? '' : ' hidden' ?>><?= $jawab ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== Kartu ajakan WhatsApp ===== -->
<?php require __DIR__ . '/templates/kartu-wa.php'; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>
