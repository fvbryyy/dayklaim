<?php // Kaki halaman publik: footer gelap 4 kolom (desain v21). ?>
<footer class="foot">
  <div class="foot-top">
    <div class="fbrand">
      <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Dayklaim">
      <p>Konveksi rumahan di Bantul &mdash; kaos, kemeja, dan jaket sesuai kebutuhan Anda.</p>
      <p class="fslogan">Let&rsquo;s Print Together</p>
    </div>
    <div class="fcol">
      <h4>PRODUK</h4>
      <span><a href="<?= BASE_URL ?>/produk.php">Kaos</a></span>
      <span><a href="<?= BASE_URL ?>/produk.php">Kemeja</a></span>
      <span><a href="<?= BASE_URL ?>/produk.php">Jaket</a></span>
      <span><a href="<?= BASE_URL ?>/produk.php">Polo</a></span>
      <span><a href="<?= BASE_URL ?>/produk.php">Jersey</a></span>
      <span><a href="<?= BASE_URL ?>/produk.php">Corsa</a></span>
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
      <span class="hot">
        <a href="<?= e(tautanWa(WA_ADMIN, 'Halo Dayklaim, saya mau konsultasi pesanan.')) ?>"
           target="_blank" rel="noopener">Chat WhatsApp</a>
      </span>
      <span>Instagram @dayklaim.indonesia</span>
    </div>
  </div>
  <div class="foot-bot">
    <div>&copy; <?= date('Y') ?> Dayklaim Indonesia</div>
    <div>Min. order 12 pcs &middot; DP 50%</div>
  </div>
</footer>
</div>
<!-- Tombol WhatsApp melayang: selalu kelihatan saat scroll -->
<a class="wa-melayang" href="<?= e(tautanWa(WA_ADMIN, 'Halo Dayklaim, saya mau konsultasi pesanan.')) ?>"
   target="_blank" rel="noopener" aria-label="Chat WhatsApp Dayklaim">
  <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M16 3C9.4 3 4 8.3 4 14.9c0 2.3.7 4.6 1.9 6.5L4 29l7.8-1.9c1.3.7 2.7 1 4.2 1 6.6 0 12-5.3 12-11.9S22.6 3 16 3zm0 21.7c-1.4 0-2.8-.4-4-1.1l-.3-.2-3 .7.8-2.9-.2-.3c-.8-1.3-1.2-2.7-1.2-4.2C8.1 12.3 11.6 8.8 16 8.8s7.9 3.5 7.9 7.9-3.5 8-7.9 8zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.2-.6.8-.8 1-.1.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.4.1-.5l.4-.4c.1-.1.2-.3.3-.4.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.1s.9 2.5 1.1 2.6c.1.2 1.8 2.8 4.4 3.9.6.3 1.1.4 1.5.6.6.2 1.2.2 1.6.1.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1 0-.1-.2-.2-.4-.3z"/></svg>
  <span>Chat</span>
</a>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
