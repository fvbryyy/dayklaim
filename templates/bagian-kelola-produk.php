<?php
// Bagian "Kelola Produk" (desain v21) — dipakai admin/produk.php.
// Mengharapkan $daftarProduk (baris tabel produk) dari halaman pemanggil.
// TODO Slot D: tombol TAMBAH PRODUK, Edit, Hapus belum tersambung proses CRUD.
?>
<div class="chead">
  <div><div class="ctitle">KELOLA PRODUK</div></div>
  
</div>

<div class="card">
  <h3><?= !empty($produkEdit) ? 'EDIT PRODUK' : 'TAMBAH PRODUK' ?></h3>
  <form method="post" action="<?= BASE_URL ?>/admin/produk.php" enctype="multipart/form-data" style="margin-top:20px">
    <?= csrfField() ?>
    <input type="hidden" name="aksi" value="produk-simpan">
    <input type="hidden" name="id" value="<?= (int) ($produkEdit['id'] ?? 0) ?>">
    <div class="fgrid">
      <div class="fld"><label for="p-nama">Nama Produk</label>
        <input type="text" id="p-nama" name="nama" required value="<?= e($produkEdit['nama'] ?? '') ?>"></div>
      <div class="fld"><label for="p-kategori">Kategori</label>
        <input type="text" id="p-kategori" name="kategori" value="<?= e($produkEdit['kategori'] ?? '') ?>"></div>
      <div class="fld"><label for="p-bahan">Bahan</label>
        <input type="text" id="p-bahan" name="bahan" value="<?= e($produkEdit['bahan'] ?? '') ?>"></div>
      <div class="fld"><label for="p-harga">Harga (teks, kosongkan bila tidak ditampilkan)</label>
        <input type="text" id="p-harga" name="harga_label" maxlength="50" placeholder="Rp150–180rb" value="<?= e($produkEdit['harga_label'] ?? ((int) ($produkEdit['harga_mulai'] ?? 0) > 0 ? rupiah((int) $produkEdit['harga_mulai']) : (HARGA_PRODUK[$produkEdit['nama'] ?? ''] ?? ''))) ?>"></div>
      <div class="fld full"><label for="p-deskripsi">Deskripsi</label>
        <textarea id="p-deskripsi" name="deskripsi"><?= e($produkEdit['deskripsi'] ?? '') ?></textarea></div>
      <div class="fld full"><label>Foto Produk</label>
        <label class="drop"><input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
        <b>Klik untuk upload foto</b><div class="fmt">JPG, PNG, atau WebP</div></label></div>
    </div>
    <button type="submit" class="btn-big"><?= !empty($produkEdit) ? 'SIMPAN EDIT' : 'TAMBAH PRODUK' ?></button>
  </form>
</div>
<div class="card">
  <?php if (!$daftarProduk): ?>
  <div class="empty">
    <h3>Belum ada produk</h3>
    <p>Tambahkan produk pertama lewat tombol TAMBAH PRODUK.</p>
  </div>
  <?php else: ?>
  <div class="tblwrap">
    <table class="tbl">
      <tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Tindakan</th></tr>
      <?php foreach ($daftarProduk as $i => $produk): ?>
      <tr>
        <td>
          <?php if (!empty($produk['foto'])): ?>
          <img class="thumb" src="<?= e(urlFoto($produk['foto'], '/assets/img/katalog/kaos.webp')) ?>" alt="">
          <?php else: ?>
          <div class="thumb ty <?= kelasTile($i) ?>"><?= e(strtoupper(substr($produk['nama'], 0, 1))) ?></div>
          <?php endif; ?>
        </td>
        <td><b><?= e($produk['nama']) ?></b></td>
        <td><b><?= e($produk['harga_label'] ?: ((int) $produk['harga_mulai'] > 0 ? rupiah((int) $produk['harga_mulai']) : '-')) ?></b></td>
        <td>
          <a class="btn-mini dark" href="<?= BASE_URL ?>/admin/produk.php?edit=<?= (int) $produk['id'] ?>">Edit</a>
          <form method="post" action="<?= BASE_URL ?>/admin/produk.php" style="display:inline" onsubmit="return confirm('Hapus produk ini?')">
            <?= csrfField() ?><input type="hidden" name="aksi" value="produk-hapus">
            <input type="hidden" name="id" value="<?= (int) $produk['id'] ?>">
            <button type="submit" class="btn-mini red">Hapus</button></form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <!-- Versi kartu untuk layar kecil -->
  <div class="ocards">
    <?php foreach ($daftarProduk as $i => $produk): ?>
    <div class="ocard">
      <div class="phead">
        <?php if (!empty($produk['foto'])): ?>
        <img class="thumb" src="<?= e(urlFoto($produk['foto'], '/assets/img/katalog/kaos.webp')) ?>" alt="">
        <?php else: ?>
        <div class="thumb ty <?= kelasTile($i) ?>"><?= e(strtoupper(substr($produk['nama'], 0, 1))) ?></div>
        <?php endif; ?>
        <div>
          <div class="pname"><?= e($produk['nama']) ?></div>
          <div class="pprice"><?= e($produk['harga_label'] ?: ((int) $produk['harga_mulai'] > 0 ? rupiah((int) $produk['harga_mulai']) : '-')) ?></div>
        </div>
      </div>
      <div class="pacts">
        <a class="btn-mini dark" href="<?= BASE_URL ?>/admin/produk.php?edit=<?= (int) $produk['id'] ?>">Edit</a>
        <form method="post" action="<?= BASE_URL ?>/admin/produk.php" style="display:inline" onsubmit="return confirm('Hapus produk ini?')">
            <?= csrfField() ?><input type="hidden" name="aksi" value="produk-hapus">
            <input type="hidden" name="id" value="<?= (int) $produk['id'] ?>">
            <button type="submit" class="btn-mini red">Hapus</button></form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
