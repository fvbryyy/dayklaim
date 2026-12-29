<?php
// ============================================================
// Halaman Dasbor Admin — Slot C
// Ringkasan pesanan aktif, deadline dekat, pesanan bulan ini,
// dan daftar deadline terdekat (desain v21).
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin(); // sebelum proses POST apa pun

// --- Angka ringkasan + deadline terdekat dari database ---
$pesananAktif = 0;
$deadlineDekat = 0;
$pesananBulanIni = 0;
$daftarDeadline = [];
try {
    // Pesanan aktif = belum selesai dan belum diambil/dikirim.
    $stmt = db()->prepare(
        "SELECT COUNT(*) FROM pesanan WHERE status NOT IN ('selesai', 'diambil', 'ditolak')"
    );
    $stmt->execute();
    $pesananAktif = (int) $stmt->fetchColumn();

    // Deadline dalam 3 hari ke depan (termasuk yang sudah lewat).
    $stmt = db()->prepare(
        "SELECT COUNT(*) FROM pesanan
         WHERE status NOT IN ('selesai', 'diambil', 'ditolak')
           AND deadline IS NOT NULL
           AND deadline <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)"
    );
    $stmt->execute();
    $deadlineDekat = (int) $stmt->fetchColumn();

    $stmt = db()->prepare(
        'SELECT COUNT(*) FROM pesanan
         WHERE YEAR(tanggal_pesan) = YEAR(CURDATE())
           AND MONTH(tanggal_pesan) = MONTH(CURDATE())'
    );
    $stmt->execute();
    $pesananBulanIni = (int) $stmt->fetchColumn();

    $stmt = db()->prepare(
        "SELECT * FROM pesanan
         WHERE status NOT IN ('selesai', 'diambil', 'ditolak')
         ORDER BY deadline IS NULL, deadline ASC
         LIMIT 5"
    );
    $stmt->execute();
    $daftarDeadline = $stmt->fetchAll();
} catch (PDOException $e) {
    // Database belum diimpor: angka tampil 0, daftar kosong.
}

$judulHalaman = 'Dasbor';
$menuAktif = 'dasbor';
require __DIR__ . '/../templates/admin-header.php';
?>

<!-- ===== Kepala halaman ===== -->
<div class="chead">
  <div>
    <div class="ctitle">DASBOR</div>
    <p class="csub">Ringkasan pesanan dan jadwal produksi Dayklaim.</p>
  </div>
  <div class="cdate"><?= e(tanggalIndo(date('Y-m-d'))) ?></div>
</div>

<!-- ===== Kartu ringkasan ===== -->
<div class="statcards">
  <div class="scard">
    <div class="n"><?= $pesananAktif ?></div>
    <div class="l">Pesanan Aktif</div>
  </div>
  <div class="scard red">
    <div class="n"><?= $deadlineDekat ?></div>
    <div class="l">Deadline &le;3 Hari</div>
  </div>
  <div class="scard">
    <div class="n"><?= $pesananBulanIni ?></div>
    <div class="l">Pesanan Bulan Ini</div>
  </div>
</div>

<!-- ===== Deadline terdekat ===== -->
<div class="card">
  <h3>DEADLINE TERDEKAT</h3>
  <?php if (!$daftarDeadline): ?>
  <div class="empty">
    <h3>Belum ada pesanan aktif</h3>
    <p>Pesanan baru akan muncul di sini urut deadline terdekat.</p>
  </div>
  <?php else: ?>
    <?php foreach ($daftarDeadline as $pesanan): ?>
      <?php [$labelBayar, $kelasBayar] = pillBayar($pesanan); ?>
  <div class="drow">
    <div>
      <div class="id">
        <a href="<?= BASE_URL ?>/admin/pesanan-detail.php?id=<?= (int) $pesanan['id'] ?>"><?= e(noPesanan($pesanan)) ?></a>
      </div>
      <div class="nm"><?= e($pesanan['nama_pelanggan']) ?></div>
    </div>
    <div class="prod"><?= e($pesanan['jenis_produk']) ?> &middot; <?= (int) $pesanan['jumlah'] ?> pcs</div>
    <span class="pill <?= pillStatus($pesanan['status']) ?>"><?= e(labelStatus($pesanan['status'])) ?></span>
    <div class="dl">
      <div class="d"><?= e(tanggalIndo($pesanan['deadline'])) ?></div>
      <div class="r"><?= e(sisaHari($pesanan['deadline'])) ?></div>
    </div>
    <span class="pill <?= $kelasBayar ?>"><?= e($labelBayar) ?></span>
  </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
