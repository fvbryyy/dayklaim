<?php
// ============================================================
// Halaman Input Pesanan Manual (admin) — Slot D
// Mencatat pesanan dari WhatsApp, telepon, atau datang
// langsung. Form sama seperti pesan.php, ditambah sumber
// pesanan dan pembayaran DP.
//
// TODO Slot D (proses simpan, belum dikerjakan di branch desain):
//   1. csrfCek() + validasi isian (jumlah minimal 12).
//   2. Simpan ke tabel pesanan (sumber 'manual'), buat token +
//      token2, catat riwayat_status 'baru', uang_muka dari DP,
//      sisa_bayar = total_harga - uang_muka.
//   3. Tampilkan tautan e-nota untuk dikirim admin ke pelanggan.
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin(); // sebelum proses POST apa pun

// Pilihan produk/bahan sama seperti form publik: PILIHAN_PRODUK &
// PILIHAN_BAHAN di app/functions.php. Khusus halaman ini: sumber pesanan.
$pilihanSumber = ['WhatsApp', 'Telepon', 'Datang Langsung'];


// --- Proses simpan input manual ---
$pesananBaru = null;
$errorForm = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCek();
    [$dataForm, $errorForm] = validasiPesanan($_POST);
    if (!$errorForm) {
        try {
            $fileDesain = unggahFile($_FILES['desain'] ?? [], ['jpg', 'jpeg', 'png', 'pdf']);
            $pesananBaru = simpanPesanan($dataForm, 'manual', $fileDesain, max(0, (int) ($_POST['uang_muka'] ?? 0)));
        } catch (RuntimeException | PDOException $e) {
            $errorForm[] = $e instanceof RuntimeException ? $e->getMessage() : 'Pesanan gagal disimpan, coba lagi.';
        }
    }
}

$judulHalaman = 'Input Pesanan Manual';
$menuAktif = 'input-manual';
require __DIR__ . '/../templates/admin-header.php';
?>

<!-- ===== Kepala halaman ===== -->
<div class="chead">
  <div>
    <div class="ctitle">INPUT PESANAN MANUAL</div>
    <p class="csub">Catat pesanan dari WhatsApp, telepon, atau datang langsung.</p>
  </div>
</div>


<?php if ($pesananBaru): ?>
<div class="card" style="padding:36px 40px;text-align:center">
  <h3>Pesanan tersimpan</h3>
  <p><?= e(noPesanan($pesananBaru)) ?> &middot; <?= e($pesananBaru['nama_pelanggan']) ?></p>
  <p>Kirim tautan e-nota ini ke pelanggan:</p>
  <p style="word-break:break-all"><a href="<?= e(tautanNota($pesananBaru)) ?>"><?= e(tautanNota($pesananBaru)) ?></a></p>
  <p><a class="btn-red" target="_blank" rel="noopener"
        href="<?= e(tautanWa($pesananBaru['no_whatsapp'], 'Halo ' . $pesananBaru['nama_pelanggan'] . ', pesanan Anda di Dayklaim sudah tercatat. Cek e-nota: ' . tautanNota($pesananBaru))) ?>">KIRIM VIA WHATSAPP</a></p>
</div>
<?php else: ?>
<!-- ===== Form input manual ===== -->
<div class="card" style="padding:36px 40px">
  <?php if ($errorForm): ?>
    <div class="dpnote" style="border-color:#E30016">
      <?php foreach ($errorForm as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>
  <form method="post" action="<?= BASE_URL ?>/admin/pesanan-tambah.php" enctype="multipart/form-data">
    <?= csrfField() ?>
    <div class="fgrid">
      <div class="fld">
        <label for="sumber">Sumber Pesanan</label>
        <select id="sumber" name="sumber" required>
          <?php foreach ($pilihanSumber as $sumber): ?>
          <option value="<?= e($sumber) ?>"><?= e($sumber) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php require __DIR__ . '/../templates/bagian-form-pesanan.php'; ?>
    </div>

    <div class="dpnote">
      <b>DP 50%</b> &mdash; Produksi dimulai setelah detail pesanan disepakati dan pembayaran DP diterima.
    </div>

    <div class="fld" style="margin-top:20px">
      <label for="uang_muka">Pembayaran DP</label>
      <input type="number" id="uang_muka" name="uang_muka" placeholder="Masukkan nominal DP yang diterima" min="0">
    </div>

    <button type="submit" class="btn-big">SIMPAN PESANAN</button>
  </form>
</div>

<?php endif; ?>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
