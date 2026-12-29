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
  <div class="frmcard" style="text-align:center">
    <h2>Pesanan diterima</h2>
    <p>Terima kasih, <?= e($pesananBaru['nama_pelanggan']) ?>. Pesanan <?= e($pesananBaru['jenis_produk']) ?>
       <?= (int) $pesananBaru['jumlah'] ?> pcs sudah tercatat dengan status <b>Baru</b>.</p>
    <p>Simpan tautan e-nota ini untuk memantau status pesananmu:</p>
    <p><a href="<?= e(tautanNota($pesananBaru)) ?>"><?= e(tautanNota($pesananBaru)) ?></a></p>
    <p>Lanjut konsultasi desain, bahan, dan harga lewat WhatsApp:</p>
    <a class="btn-big" style="display:inline-block;text-decoration:none"
       href="<?= e(tautanWa(WA_ADMIN, 'Halo Dayklaim, saya ' . $pesananBaru['nama_pelanggan'] . '. Saya baru pesan ' . $pesananBaru['jenis_produk'] . ' ' . $pesananBaru['jumlah'] . ' pcs lewat website. Ini e-nota saya: ' . tautanNota($pesananBaru) . ' Mau konsultasi desain dan bahan.')) ?>"
       target="_blank" rel="noopener">KONSULTASI VIA WHATSAPP</a>
  </div>
</section>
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
