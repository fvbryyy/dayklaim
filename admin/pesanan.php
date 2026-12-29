<?php
// ============================================================
// Halaman Daftar Pesanan (admin) — Slot C
// Semua pesanan urut deadline terdekat, bisa dicari dan
// difilter per status. Di layar kecil tabel berubah jadi
// kartu bertumpuk (desain mobile v21).
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin(); // sebelum proses POST apa pun

// --- Pencarian + filter status dari URL ---
$cari = trim($_GET['cari'] ?? '');
$statusTerpilih = $_GET['status'] ?? '';
$pilihanStatus = ['baru', 'dikonfirmasi', 'diproduksi', 'selesai', 'diambil', 'ditolak'];
if (!in_array($statusTerpilih, $pilihanStatus, true)) {
    $statusTerpilih = '';
}

// --- Ambil pesanan dari database (prepared statement) ---
$daftarPesanan = [];
try {
    $sql = 'SELECT * FROM pesanan WHERE 1 = 1';
    $param = [];
    if ($cari !== '') {
        $sql .= ' AND (nama_pelanggan LIKE :cari OR jenis_produk LIKE :cari OR id = :id)';
        $param['cari'] = '%' . $cari . '%';
        $param['id'] = (int) preg_replace('/\D/', '', $cari);
    }
    if ($statusTerpilih !== '') {
        $sql .= ' AND status = :status';
        $param['status'] = $statusTerpilih;
    }
    $sql .= ' ORDER BY deadline IS NULL, deadline ASC, id DESC';

    $stmt = db()->prepare($sql);
    $stmt->execute($param);
    $daftarPesanan = $stmt->fetchAll();
} catch (PDOException $e) {
    $daftarPesanan = []; // database belum diimpor -> daftar kosong
}

$judulHalaman = 'Daftar Pesanan';
$menuAktif = 'pesanan';
require __DIR__ . '/../templates/admin-header.php';
?>

<!-- ===== Kepala halaman ===== -->
<div class="chead">
  <div>
    <div class="ctitle">DAFTAR PESANAN</div>
    <p class="csub">Diurutkan berdasarkan deadline paling dekat.</p>
  </div>
</div>

<!-- ===== Pencarian, filter, dan tombol aksi ===== -->
<form class="toolbar" method="get" action="<?= BASE_URL ?>/admin/pesanan.php">
  <input type="text" name="cari" placeholder="Cari pelanggan / no. pesanan" value="<?= e($cari) ?>">
  <select name="status" onchange="this.form.submit()">
    <option value="">Semua status</option>
    <?php foreach ($pilihanStatus as $status): ?>
    <option value="<?= e($status) ?>"<?= $statusTerpilih === $status ? ' selected' : '' ?>>
      <?= e(labelStatus($status)) ?>
    </option>
    <?php endforeach; ?>
  </select>
  <a class="btn-dark" href="<?= BASE_URL ?>/admin/pesanan-tambah.php">INPUT MANUAL</a>
</form>

<!-- ===== Tabel pesanan (desktop) / kartu bertumpuk (mobile) ===== -->
<div class="card">
  <?php if (!$daftarPesanan): ?>
  <div class="empty">
    <h3>Tidak ada pesanan</h3>
    <p>Belum ada pesanan yang cocok dengan pencarian/filter ini.</p>
  </div>
  <?php else: ?>
  <div class="tblwrap">
    <table class="tbl">
      <tr>
        <th>Deadline</th><th>Pelanggan</th><th>Produk</th>
        <th>Jumlah</th><th>Status</th><th>Bayar</th><th>Aksi</th>
      </tr>
      <?php foreach ($daftarPesanan as $pesanan): ?>
        <?php [$labelBayar, $kelasBayar] = pillBayar($pesanan); ?>
      <tr>
        <td>
          <b><?= e(tanggalIndo($pesanan['deadline'])) ?></b>
          <div class="sub"><?= e(sisaHari($pesanan['deadline'])) ?></div>
        </td>
        <td>
          <b><a href="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>"><?= e($pesanan['nama_pelanggan']) ?></a></b>
          <div class="sub"><?= e(noPesanan($pesanan)) ?></div>
        </td>
        <td><?= e($pesanan['jenis_produk']) ?></td>
        <td><?= (int) $pesanan['jumlah'] ?> pcs</td>
        <td><span class="pill <?= pillStatus($pesanan['status']) ?>"><?= e(labelStatus($pesanan['status'])) ?></span></td>
        <td><span class="pill <?= $kelasBayar ?>"><?= e($labelBayar) ?></span></td>
        <td style="white-space:nowrap">
          <?php if ($pesanan['status'] === 'baru'): ?>
          <form method="post" action="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>" style="display:inline">
            <?= csrfField() ?>
            <input type="hidden" name="status" value="dikonfirmasi">
            <input type="hidden" name="total_harga" value="<?= (int) $pesanan['total_harga'] ?>">
            <input type="hidden" name="uang_muka" value="<?= (int) $pesanan['uang_muka'] ?>">
            <input type="hidden" name="alamat" value="<?= e($pesanan['alamat'] ?? '') ?>">
            <button type="submit" style="padding:8px 16px;border:0;border-radius:8px;background:#E30016;color:#fff;font-weight:700;cursor:pointer">ACC</button>
          </form>
          <form method="post" action="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>" style="display:inline"
                onsubmit="return bukaModalTolak(this);">
            <?= csrfField() ?>
            <input type="hidden" name="status" value="ditolak">
            <input type="hidden" name="alasan" value="">
            <input type="hidden" name="total_harga" value="<?= (int) $pesanan['total_harga'] ?>">
            <input type="hidden" name="uang_muka" value="<?= (int) $pesanan['uang_muka'] ?>">
            <input type="hidden" name="alamat" value="<?= e($pesanan['alamat'] ?? '') ?>">
            <button type="submit" style="padding:8px 16px;border:1px solid #E30016;border-radius:8px;background:#fff;color:#E30016;font-weight:700;cursor:pointer">Tolak</button>
          </form>
          <?php endif; ?>
          <a href="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>"
             style="display:inline-block;padding:8px 16px;border:1px solid #e4e4e4;border-radius:8px;color:#141414;font-weight:700;text-decoration:none">Detail</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <!-- Versi kartu untuk layar kecil -->
  <div class="ocards">
    <?php foreach ($daftarPesanan as $pesanan): ?>
      <?php [$labelBayar, $kelasBayar] = pillBayar($pesanan); ?>
    <div class="ocard">
      <div class="ohead">
        <span class="oid">
          <a href="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>"><?= e(noPesanan($pesanan)) ?></a>
        </span>
        <span class="pill <?= pillStatus($pesanan['status']) ?>"><?= e(labelStatus($pesanan['status'])) ?></span>
      </div>
      <div class="orows">
        <div class="of">
          <div class="k">Pelanggan</div>
          <div class="v"><?= e($pesanan['nama_pelanggan']) ?></div>
        </div>
        <div class="of">
          <div class="k">Produk</div>
          <div class="v"><?= e($pesanan['jenis_produk']) ?> &middot; <?= (int) $pesanan['jumlah'] ?> pcs</div>
        </div>
        <div class="of">
          <div class="k">Deadline</div>
          <div class="v">
            <?= e(tanggalIndo($pesanan['deadline'])) ?><br>
            <span class="r"><?= e(sisaHari($pesanan['deadline'])) ?></span>
          </div>
        </div>
        <div class="of">
          <div class="k">Pembayaran</div>
          <div class="v"><span class="pill <?= $kelasBayar ?>"><?= e($labelBayar) ?></span></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <p class="csub" style="margin-top:20px">Menampilkan <?= count($daftarPesanan) ?> pesanan</p>
  <?php endif; ?>
</div>


<!-- Modal alasan penolakan -->
<div id="modalTolak" style="display:none;position:fixed;inset:0;background:rgba(20,20,20,.55);z-index:99;align-items:center;justify-content:center;padding:20px">
  <div style="background:#fff;border-radius:16px;padding:28px;max-width:440px;width:100%">
    <h3 style="margin:0 0 8px">Tolak pesanan ini?</h3>
    <p style="margin:0 0 16px;color:#666">Alasan ini tampil di e-nota customer.</p>
    <input type="text" id="alasanTolak" placeholder="Contoh: jadwal produksi penuh"
           style="width:100%;box-sizing:border-box;padding:12px 14px;border:1px solid #e4e4e4;border-radius:8px;margin-bottom:20px">
    <div style="display:flex;gap:12px;justify-content:flex-end">
      <button type="button" onclick="tutupModalTolak()"
              style="padding:12px 20px;border:1px solid #e4e4e4;border-radius:8px;background:#fff;font-weight:700;cursor:pointer">Batal</button>
      <button type="button" onclick="kirimTolak()"
              style="padding:12px 20px;border:0;border-radius:8px;background:#E30016;color:#fff;font-weight:700;cursor:pointer">Tolak Pesanan</button>
    </div>
  </div>
</div>
<script>
var formTolak = null;
function bukaModalTolak(form) {
  formTolak = form;
  var modal = document.getElementById('modalTolak');
  modal.style.display = 'flex';
  document.getElementById('alasanTolak').focus();
  return false;
}
function tutupModalTolak() {
  document.getElementById('modalTolak').style.display = 'none';
  formTolak = null;
}
function kirimTolak() {
  if (!formTolak) return;
  formTolak.alasan.value = document.getElementById('alasanTolak').value;
  formTolak.onsubmit = null;
  formTolak.submit();
}
</script>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
