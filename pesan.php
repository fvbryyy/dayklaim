<?php
// ============================================================
// Halaman Form Pemesanan (publik) — Slot B
// Pelanggan mengisi form, lalu diarahkan ke WhatsApp admin
// dan menerima tautan e-nota sebagai tanda terima.
//
// TODO Slot B (proses simpan, belum dikerjakan di branch desain):
//   1. Validasi isian (nama, no WhatsApp, jumlah minimal 12).
//   2. Simpan ke tabel pesanan (sumber 'web'), buat token + token2
//      memakai buatToken(), catat riwayat_status 'baru'.
//   3. Tampilkan tautan e-nota (nota.php?token=...&token2=...)
//      dan tombol WhatsApp ke WA_ADMIN memakai tautanWa().
//   4. Upload desain: validasi ekstensi (jpg/png/pdf), simpan ke
//      assets/uploads/ dengan nama acak. Lihat KEAMANAN.md.
// ============================================================
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// Pilihan produk/bahan: PILIHAN_PRODUK & PILIHAN_BAHAN di app/functions.php.
// Produk terpilih bila datang dari tombol PESAN di halaman Produk.
$produkTerpilih = $_GET['produk'] ?? '';


// --- Proses kirim form: simpan pesanan, tampilkan e-nota + WhatsApp ---
$pesananBaru = null;
$errorForm = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCek();
    [$dataForm, $errorForm] = validasiPesanan($_POST);
    if (!$errorForm) {
        try {
            $fileDesain = unggahFile($_FILES['desain'] ?? [], ['jpg', 'jpeg', 'png', 'pdf']);
            $pesananBaru = simpanPesanan($dataForm, 'web', $fileDesain);
        } catch (RuntimeException | PDOException $e) {
            $errorForm[] = $e instanceof RuntimeException ? $e->getMessage() : 'Pesanan gagal disimpan, coba lagi.';
        }
    }
}

$judulHalaman = 'Formulir Pemesanan';
$halamanAktif = 'pesan';
require __DIR__ . '/templates/header.php';
?>

<!-- ===== Kepala halaman ===== -->
<section class="band">
  <h1>FORMULIR <span class="red">PEMESANAN</span></h1>
</section>


<?php if ($pesananBaru): ?>
<section class="frmsec">
  <div class="frmcard" style="text-align:center;max-width:640px;margin:0 auto;padding:44px 40px">
    <div style="width:64px;height:64px;margin:0 auto 18px;border-radius:50%;background:#E30016;color:#fff;font-size:32px;line-height:64px;font-weight:800">&#10003;</div>
    <h2 style="margin:0 0 10px">Pesanan diterima</h2>
    <p style="margin:0 0 24px">Terima kasih, <?= e($pesananBaru['nama_pelanggan']) ?>. Pesanan <?= e($pesananBaru['jenis_produk']) ?>
       <?= (int) $pesananBaru['jumlah'] ?> pcs sudah tercatat dengan status <b>Baru</b>.</p>
    <p style="margin:0 0 8px;font-weight:700">Simpan tautan e-nota ini untuk memantau status pesananmu</p>
    <div style="display:flex;gap:8px;margin:0 0 24px">
      <input type="text" id="tautanNota" readonly value="<?= e(tautanNota($pesananBaru)) ?>"
             style="flex:1;min-width:0;padding:12px 14px;border:1px solid #e4e4e4;border-radius:8px;font-size:13px">
      <button type="button" id="btnSalin"
              style="padding:12px 20px;border:0;border-radius:8px;background:#141414;color:#fff;font-weight:700;cursor:pointer">Salin</button>
    </div>
    <a class="btn-big" style="display:block;text-decoration:none;text-align:center"
       href="<?= e(tautanWa(WA_ADMIN, 'Halo Dayklaim, saya ' . $pesananBaru['nama_pelanggan'] . '. Saya baru pesan ' . $pesananBaru['jenis_produk'] . ' ' . $pesananBaru['jumlah'] . ' pcs lewat website. Ini e-nota saya: ' . tautanNota($pesananBaru) . ' Mau konsultasi desain dan bahan.')) ?>"
       target="_blank" rel="noopener">Konsultasi via WhatsApp</a>
    <p style="margin:16px 0 0;font-size:14px;color:#666">Produksi dimulai setelah desain, bahan, dan harga disepakati di WhatsApp dan DP 50% diterima.</p>
  </div>
</section>
<script>
document.getElementById('btnSalin').addEventListener('click', function () {
  var input = document.getElementById('tautanNota');
  input.select();
  navigator.clipboard.writeText(input.value).then(function () {
    document.getElementById('btnSalin').textContent = 'Tersalin';
  });
});
</script>
<?php else: ?>
<!-- ===== Form pemesanan ===== -->
<section class="frmsec">
  <div class="frmcard">
    <?php if ($errorForm): ?>
      <div class="dpnote" style="border-color:#E30016">
        <?php foreach ($errorForm as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
      </div>
      <?php endif; ?>
    <form method="post" action="<?= BASE_URL ?>/pesan.php" enctype="multipart/form-data" data-konfirmasi>
      <?= csrfField() ?>
      <div class="fgrid">
        <?php require __DIR__ . '/templates/bagian-form-pesanan.php'; ?>
      </div>

      <div class="dpnote">
        <b>DP 50%</b> &mdash; Produksi dimulai setelah detail pesanan disepakati dan pembayaran DP diterima.
      </div>

      <button type="submit" class="btn-big">KIRIM PESANAN KE WHATSAPP</button>
    </form>
  </div>
</section>

<?php endif; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>
