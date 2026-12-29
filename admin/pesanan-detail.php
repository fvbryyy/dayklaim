<?php
// ============================================================
// Halaman Detail Pesanan (admin) — Slot C
// Rincian satu pesanan: data pelanggan, pembayaran, tautan
// e-nota, dan tombol WhatsApp ke pelanggan.
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin(); // sebelum proses POST apa pun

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


// --- Proses ubah status & pembayaran ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pesanan) {
    csrfCek();
    $statusBaru = $_POST['status'] ?? $pesanan['status'];
    $statusBoleh = ['baru', 'dikonfirmasi', 'diproduksi', 'selesai', 'diambil', 'ditolak'];
    if (!in_array($statusBaru, $statusBoleh, true)) $statusBaru = $pesanan['status'];
    $total = max(0, (int) ($_POST['total_harga'] ?? $pesanan['total_harga']));
    $dp = max(0, (int) ($_POST['uang_muka'] ?? $pesanan['uang_muka']));
    if ($total > 0 && $dp > $total) $dp = $total; // DP tidak melebihi total
    $alamat = trim($_POST['alamat'] ?? $pesanan['alamat']);
    db()->prepare(
        'UPDATE pesanan SET status = :status, total_harga = :total, uang_muka = :dp,
                sisa_bayar = :sisa, alamat = :alamat WHERE id = :id'
    )->execute([
        'status' => $statusBaru, 'total' => $total, 'dp' => $dp,
        'sisa' => max(0, $total - $dp), 'alamat' => $alamat, 'id' => $id,
    ]);
    if ($statusBaru !== $pesanan['status']) {
        db()->prepare(
            'INSERT INTO riwayat_status (pesanan_id, status, keterangan) VALUES (:id, :status, :ket)'
        )->execute(['id' => $id, 'status' => $statusBaru, 'ket' => trim($_POST['alasan'] ?? '') !== '' ? trim($_POST['alasan']) : 'Diubah admin']);
    }
    header('Location: ' . BASE_URL . '/admin/pesanan-detail.php?id=' . $id);
    exit;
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


  <?php if ($pesanan['status'] === 'baru'): ?>
  <form method="post" action="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>" style="margin-top:24px">
    <?= csrfField() ?>
    <input type="hidden" name="status" value="dikonfirmasi">
    <input type="hidden" name="total_harga" value="<?= (int) $pesanan['total_harga'] ?>">
    <input type="hidden" name="uang_muka" value="<?= (int) $pesanan['uang_muka'] ?>">
    <input type="hidden" name="alamat" value="<?= e($pesanan['alamat'] ?? '') ?>">
    <button type="submit" class="btn-big">ACC PESANAN</button>
  </form>
  <?php endif; ?>
  <form method="post" action="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>" style="margin-top:24px">
    <?= csrfField() ?>
    <div class="fgrid">
      <div class="fld">
        <label for="status">Status Pesanan</label>
        <select id="status" name="status">
          <?php foreach (['baru', 'dikonfirmasi', 'diproduksi', 'selesai', 'diambil', 'ditolak'] as $st): ?>
          <option value="<?= $st ?>"<?= $pesanan['status'] === $st ? ' selected' : '' ?>><?= e(labelStatus($st)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fld">
        <label for="alamat">Alamat Pelanggan</label>
        <input type="text" id="alamat" name="alamat" value="<?= e($pesanan['alamat'] ?? '') ?>" placeholder="Diisi saat konfirmasi WhatsApp">
      </div>
      <div class="fld">
        <label for="total_harga">Total Harga (Rp)</label>
        <input type="number" id="total_harga" name="total_harga" min="0" value="<?= (int) $pesanan['total_harga'] ?>">
      </div>
      <div class="fld">
        <label for="uang_muka">DP Dibayar (Rp)</label>
        <input type="number" id="uang_muka" name="uang_muka" min="0" value="<?= (int) $pesanan['uang_muka'] ?>">
      </div>
    </div>
    <label>Alasan (diisi kalau pesanan ditolak)
        <input type="text" name="alasan" placeholder="Contoh: jadwal produksi penuh">
      </label>
      <button type="submit" class="btn-big">SIMPAN PERUBAHAN</button>
  </form>

</div>

<!-- ===== Aksi: e-nota & WhatsApp pelanggan ===== -->
<div class="card">
  <?php if (!empty($pesanan['file_desain'])): ?>
  <div class="acard">
    <h3>FILE DESAIN</h3>
    <p><a href="<?= BASE_URL ?>/assets/uploads/<?= e($pesanan['file_desain']) ?>" target="_blank" rel="noopener">Lihat / unduh file desain pelanggan</a></p>
  </div>
  <?php endif; ?>

  <div class="acard">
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
</div>
<?php endif; ?>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
