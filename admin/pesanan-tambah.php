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

// --- Pilihan form (sama seperti form publik) ---
$pilihanSumber = ['WhatsApp', 'Telepon', 'Datang Langsung'];
$pilihanProduk = ['Kaos', 'Kemeja', 'Jaket', 'Polo', 'Jersey', 'Corsa', 'Flag', 'Stiker'];
$pilihanBahan  = ['Katun', 'Dryfit', 'CVC', 'Drill'];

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

<!-- ===== Form input manual ===== -->
<div class="card" style="padding:36px 40px">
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
          <option value="<?= e($produk) ?>"><?= e($produk) ?></option>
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

    <div class="fld" style="margin-top:20px">
      <label for="uang_muka">Pembayaran DP</label>
      <input type="number" id="uang_muka" name="uang_muka" placeholder="Masukkan nominal DP yang diterima" min="0">
    </div>

    <button type="submit" class="btn-big">SIMPAN PESANAN</button>
  </form>
</div>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
