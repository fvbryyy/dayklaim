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

// --- Pilihan form (gampang diganti tim di sini) ---
$pilihanProduk = ['Kaos', 'Kemeja', 'Jaket', 'Polo', 'Jersey', 'Corsa', 'Flag', 'Stiker'];
$pilihanBahan  = ['Katun', 'Dryfit', 'CVC', 'Drill'];
// Produk terpilih bila datang dari tombol PESAN di halaman Produk.
$produkTerpilih = $_GET['produk'] ?? '';

$judulHalaman = 'Formulir Pemesanan';
$halamanAktif = 'pesan';
require __DIR__ . '/templates/header.php';
?>

<!-- ===== Kepala halaman ===== -->
<section class="band">
  <div class="band-kicker">DAYKLAIM INDONESIA</div>
  <h1>FORMULIR <span class="red">PEMESANAN</span></h1>
  <p class="band-sub">Lengkapi detail pesanan Anda. Tim Dayklaim akan mengonfirmasi pesanan melalui WhatsApp.</p>
</section>

<!-- ===== Form pemesanan ===== -->
<section class="frmsec">
  <div class="frmcard">
    <form method="post" action="<?= BASE_URL ?>/pesan.php" enctype="multipart/form-data" data-konfirmasi>
      <?= csrfField() ?>
      <div class="fgrid">
        <div class="fld">
          <label for="nama">Nama</label>
          <input type="text" id="nama" name="nama" placeholder="Nama lengkap Anda" required>
        </div>
        <div class="fld">
          <label for="no_whatsapp">No WhatsApp</label>
          <input type="tel" id="no_whatsapp" name="no_whatsapp" placeholder="Contoh: 081234567890" required>
        </div>
        <div class="fld">
          <label for="jenis_produk">Jenis Produk</label>
          <select id="jenis_produk" name="jenis_produk" required>
            <?php foreach ($pilihanProduk as $produk): ?>
            <option value="<?= e($produk) ?>"<?= $produkTerpilih === $produk ? ' selected' : '' ?>><?= e($produk) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fld">
          <label for="bahan">Bahan</label>
          <select id="bahan" name="bahan">
            <option value="" selected>Belum tahu / konsultasi dulu</option>
            <?php foreach ($pilihanBahan as $bahan): ?>
            <option value="<?= e($bahan) ?>"><?= e($bahan) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="hint">Bahan boleh dikosongkan &mdash; nanti dibahas di WhatsApp.</div>
        </div>
        <div class="fld">
          <label for="jumlah">Jumlah</label>
          <input type="number" id="jumlah" name="jumlah" value="12" min="12" required>
          <div class="hint">Minimal pemesanan 12 pcs.</div>
        </div>
        <div class="fld">
          <label for="deadline">Deadline</label>
          <input type="text" id="deadline" name="deadline" placeholder="dd/mm/yyyy">
        </div>
        <div class="fld full">
          <label for="catatan">Detail Ukuran &amp; Catatan</label>
          <textarea id="catatan" name="catatan" placeholder="Tulis ukuran, jumlah per ukuran, dan catatan desain..."></textarea>
        </div>
        <div class="fld full">
          <label>Upload Desain</label>
          <label class="drop">
            <input type="file" name="desain" accept=".jpg,.jpeg,.png,.pdf">
            <b>Klik untuk upload atau tarik file desain ke sini</b>
            <div class="fmt">JPG, PNG, atau PDF</div>
          </label>
        </div>
      </div>

      <div class="dpnote">
        <b>DP 50%</b> &mdash; Produksi dimulai setelah detail pesanan disepakati dan pembayaran DP diterima.
      </div>

      <button type="submit" class="btn-big">KIRIM PESANAN KE WHATSAPP</button>
    </form>
  </div>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
