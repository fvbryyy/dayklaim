<?php
// ============================================================
// Halaman Detail Pesanan (admin) — Slot C
// Rincian satu pesanan: data pelanggan, pembayaran, tautan
// e-nota, dan tombol WhatsApp ke pelanggan.
// TODO Slot C (belum dikerjakan di branch desain):
//   1. Form ubah status -> update pesanan + catat riwayat_status.
//   2. Form catat pembayaran (DP/pelunasan) -> uang_muka,
//      sisa_bayar dihitung ulang.
//   3. Keduanya wajib csrfCek() di awal proses. Lihat KEAMANAN.md.
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';

// --- Ambil pesanan berdasarkan ?id= ---
$id = (int) ($_GET['id'] ?? 0);
$pesanan = null;
try {
    $stmt = db()->prepare('SELECT * FROM pesanan WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $pesanan = $stmt->fetch() ?: null;
} catch (PDOException $e) {
    $pesanan = null;
}

$judulHalaman = 'Detail Pesanan';
$menuAktif = 'pesanan';
require __DIR__ . '/../templates/admin-header.php';
?>

<?php if (!$pesanan): ?>
<!-- Pesanan tidak ditemukan -->
<div class="chead">
  <div>
    <div class="ctitle">DETAIL PESANAN</div>
    <p class="csub">Pesanan tidak ditemukan.</p>
  </div>
</div>
<div class="card">
  <div class="empty">
    <h3>Data tidak ada</h3>
    <p><a href="<?= BASE_URL ?>/admin/pesanan.php"><b>Kembali ke daftar pesanan</b></a></p>
  </div>
</div>
<?php else: ?>
  <?php
    [$labelBayar, $kelasBayar] = pillBayar($pesanan);
    $tautanNota = BASE_URL . '/nota.php?token=' . urlencode($pesanan['token'])
                . '&token2=' . urlencode($pesanan['token2']);
    $pesanWa = 'Halo ' . $pesanan['nama_pelanggan'] . ', pesanan Anda ' . noPesanan($pesanan)
             . ' di Dayklaim statusnya: ' . labelStatus($pesanan['status']) . '. Cek e-nota: ' . $tautanNota;
  ?>
<!-- ===== Kepala halaman ===== -->
<div class="chead">
  <div>
    <div class="ctitle"><?= e(noPesanan($pesanan)) ?></div>
    <p class="csub">
      <?= e($pesanan['nama_pelanggan']) ?> &middot;
      <?= e($pesanan['jenis_produk']) ?> &middot;
      <?= (int) $pesanan['jumlah'] ?> pcs
    </p>
  </div>
  <span class="pill <?= pillStatus($pesanan['status']) ?>"><?= e(labelStatus($pesanan['status'])) ?></span>
</div>

<!-- ===== Rincian pesanan ===== -->
<div class="card">
  <h3>RINCIAN PESANAN</h3>
  <div class="fgrid" style="margin-top:20px">
    <div class="fld">
      <label>Nama Pelanggan</label>
      <input type="text" value="<?= e($pesanan['nama_pelanggan']) ?>" readonly>
    </div>
    <div class="fld">
      <label>No WhatsApp</label>
      <input type="text" value="<?= e($pesanan['no_whatsapp']) ?>" readonly>
    </div>
    <div class="fld">
      <label>Jenis Produk</label>
      <input type="text" value="<?= e($pesanan['jenis_produk']) ?>" readonly>
    </div>
    <div class="fld">
      <label>Bahan</label>
      <input type="text" value="<?= e($pesanan['bahan'] ?: 'Belum tahu / konsultasi dulu') ?>" readonly>
    </div>
    <div class="fld">
      <label>Jumlah</label>
      <input type="text" value="<?= (int) $pesanan['jumlah'] ?> pcs" readonly>
    </div>
    <div class="fld">
      <label>Deadline</label>
      <input type="text" value="<?= e(tanggalIndo($pesanan['deadline'])) ?>" readonly>
    </div>
    <div class="fld full">
      <label>Alamat</label>
      <input type="text" value="<?= e($pesanan['alamat'] ?: '-') ?>" readonly>
    </div>
    <div class="fld full">
      <label>Detail Ukuran &amp; Catatan</label>
      <textarea readonly><?= e($pesanan['catatan'] ?? '') ?></textarea>
    </div>
  </div>
</div>

<!-- ===== Pembayaran ===== -->
<div class="card">
  <h3>PEMBAYARAN</h3>
  <div class="drow">
    <div class="prod">Total</div>
    <div class="dl"><div class="d"><?= rupiah((int) $pesanan['total_harga']) ?></div></div>
  </div>
  <div class="drow">
    <div class="prod">DP Dibayar</div>
    <div class="dl"><div class="d"><?= rupiah((int) $pesanan['uang_muka']) ?></div></div>
  </div>
  <div class="drow">
    <div class="prod">Sisa</div>
    <div class="dl"><div class="d"><?= rupiah((int) $pesanan['sisa_bayar']) ?></div></div>
    <span class="pill <?= $kelasBayar ?>"><?= e($labelBayar) ?></span>
  </div>
  <?php // TODO Slot C: form catat pembayaran + ubah status di sini (wajib csrfCek). ?>
</div>

<!-- ===== Aksi: e-nota & WhatsApp pelanggan ===== -->
<div class="card">
  <h3>TAUTAN E-NOTA</h3>
  <p class="csub" style="word-break:break-all"><?= e($tautanNota) ?></p>
  <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap">
    <a class="btn-dark" href="<?= e($tautanNota) ?>" target="_blank" rel="noopener">LIHAT E-NOTA</a>
    <a class="btn-red" target="_blank" rel="noopener"
       href="<?= e(tautanWa($pesanan['no_whatsapp'], $pesanWa)) ?>">
      KIRIM VIA WHATSAPP
    </a>
  </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
