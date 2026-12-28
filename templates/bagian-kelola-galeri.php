<?php
// Bagian "Kelola Galeri" (desain v21) — dipakai admin/produk.php
// dan admin/galeri.php. Mengharapkan $daftarGaleri dari pemanggil.
// TODO Slot D: tombol UPLOAD belum tersambung proses unggah foto.
?>
<div class="chead" style="margin-top:36px">
  <div><div class="ctitle">KELOLA GALERI</div></div>
  <a class="btn-red" href="#">UPLOAD</a>
</div>
<div class="card">
  <?php if (!$daftarGaleri): ?>
  <div class="empty">
    <h3>Belum ada foto galeri</h3>
    <p>Unggah foto hasil produksi lewat tombol UPLOAD.</p>
  </div>
  <?php else: ?>
  <div class="gal4">
    <?php foreach ($daftarGaleri as $i => $foto): ?>
      <?php if (!empty($foto['foto'])): ?>
    <img src="<?= e(urlFoto($foto['foto'], '/assets/img/katalog/kaos.webp')) ?>" alt="<?= e($foto['judul']) ?>">
      <?php else: ?>
    <div class="ty <?= kelasTile($i) ?>"><span><?= e(strtoupper($foto['judul'])) ?></span></div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
