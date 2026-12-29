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

$judulHalaman = 'Formulir Pemesanan';
$halamanAktif = 'pesan';
require __DIR__ . '/templates/header.php';
?>

<!-- ===== Kepala halaman ===== -->
<section class="band">
  <h1>FORMULIR <span class="red">PEMESANAN</span></h1>
</section>

<!-- ===== Form pemesanan ===== -->
<section class="frmsec">
  <div class="frmcard">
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

<?php require __DIR__ . '/templates/footer.php'; ?>
