<?php // Kaki halaman publik: footer gelap 3 kolom. ?>
<footer class="foot">
  <div class="foot-top">
    <div class="fbrand">
      <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Dayklaim">
      <p>Konveksi rumahan di Bantul yang menyediakan kaos, kemeja, dan jaket sesuai kebutuhan Anda.</p>
      <p class="fslogan">Let&rsquo;s Print Together</p>
    </div>
    <div class="fcol">
      <h4>NAVIGASI</h4>
      <span><a href="<?= BASE_URL ?>/index.php">Beranda</a></span>
      <span><a href="<?= BASE_URL ?>/produk.php">Produk</a></span>
      <span><a href="<?= BASE_URL ?>/galeri.php">Galeri</a></span>
      <span><a href="<?= BASE_URL ?>/index.php#cara-pesan">Cara Pesan</a></span>
      <span><a href="<?= BASE_URL ?>/index.php#faq">FAQ</a></span>
    </div>
    <div class="fcol">
      <h4>KONTAK</h4>
      <span>Pringgading, Guwosari, Pajangan, Bantul</span>
      <span><a href="https://www.instagram.com/tempat_bikinkaos" target="_blank" rel="noopener">Instagram @tempat_bikinkaos</a></span>
    </div>
  </div>
  <div class="foot-bot">
    <div>&copy; <?= date('Y') ?> Dayklaim Indonesia</div>
  </div>
</footer>
</div>
<!-- Tombol WhatsApp melayang: selalu kelihatan saat scroll -->
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
