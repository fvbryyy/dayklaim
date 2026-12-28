<?php
// Bagian "Kelola Produk" (desain v21) — dipakai admin/produk.php.
// Mengharapkan $daftarProduk (baris tabel produk) dari halaman pemanggil.
// TODO Slot D: tombol TAMBAH PRODUK, Edit, Hapus belum tersambung proses CRUD.
?>
<div class="chead">
  <div><div class="ctitle">KELOLA PRODUK</div></div>
  <a class="btn-red" href="#">TAMBAH PRODUK</a>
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
        <td><b><?= (int) $produk['harga_mulai'] > 0 ? rupiah((int) $produk['harga_mulai']) : '-' ?></b></td>
        <td>
          <a class="btn-mini dark" href="#">Edit</a>
          <a class="btn-mini red" href="#">Hapus</a>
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
          <div class="pprice"><?= (int) $produk['harga_mulai'] > 0 ? rupiah((int) $produk['harga_mulai']) : '-' ?></div>
        </div>
      </div>
      <div class="pacts">
        <a class="btn-mini dark" href="#">Edit</a>
        <a class="btn-mini red" href="#">Hapus</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
