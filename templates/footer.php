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
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
