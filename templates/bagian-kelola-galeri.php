<?php
// Bagian "Kelola Galeri" (desain v21) — dipakai admin/produk.php
// dan admin/galeri.php. Mengharapkan $daftarGaleri dari pemanggil.
// TODO Slot D: tombol UPLOAD belum tersambung proses unggah foto.
?>
<div class="chead" style="margin-top:36px">
  <div><div class="ctitle">KELOLA GALERI</div></div>
  
</div>

<div class="card">
  <h3>UPLOAD FOTO GALERI</h3>
  <form method="post" enctype="multipart/form-data" style="margin-top:20px">
    <?= csrfField() ?>
    <input type="hidden" name="aksi" value="galeri-simpan">
    <div class="fgrid">
      <div class="fld"><label for="g-judul">Judul</label>
        <input type="text" id="g-judul" name="judul" placeholder="Hasil produksi"></div>
      <div class="fld"><label for="g-kategori">Kategori</label>
        <select id="g-kategori" name="kategori">
          <?php foreach (['Kaos', 'Kemeja', 'Jaket', 'Polo', 'Jersey', 'Lainnya'] as $kat): ?>
          <option value="<?= $kat ?>"><?= $kat ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="fld full"><label>Foto</label>
        <label class="drop"><input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" required>
        <b>Klik untuk upload foto</b><div class="fmt">JPG, PNG, atau WebP</div></label></div>
    </div>
    <button type="submit" class="btn-big">UPLOAD</button>
  </form>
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
