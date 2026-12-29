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
<!-- Tombol WhatsApp melayang (mobile): pojok kanan bawah -->
<a class="wa-melayang" target="_blank" rel="noopener" aria-label="Chat WhatsApp"
   href="<?= e(tautanWa(WA_ADMIN, 'Halo Dayklaim, saya mau konsultasi pesanan.')) ?>">
  <svg viewBox="0 0 32 32" width="30" height="30" fill="#fff" aria-hidden="true"><path d="M16 3C9.4 3 4 8.3 4 14.9c0 2.6.8 5 2.4 7.1L4 29l7.3-2.3c1.4.8 3 1.2 4.7 1.2 6.6 0 12-5.3 12-11.9S22.6 3 16 3zm0 21.8c-1.5 0-3-.4-4.3-1.2l-.3-.2-3.2 1 1-3.1-.2-.3c-.9-1.4-1.4-3-1.4-4.7 0-4.7 3.8-8.5 8.4-8.5s8.4 3.8 8.4 8.5-3.7 8.5-8.4 8.5zm4.6-6.3c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.1.2-.3.2-.5.1-2.3-1.1-3.8-2.6-4.7-4.2-.2-.4.2-.5.6-1.5.1-.2 0-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9 1.1 2.2 2.7 4 4.8 5.2 1.8 1 2.5 1.1 3.4.9.6-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.5-.3z"/></svg>
</a>

<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
