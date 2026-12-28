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
            <?php foreach (PILIHAN_PRODUK as $produk): ?>
            <option value="<?= e($produk) ?>"<?= $produkTerpilih === $produk ? ' selected' : '' ?>><?= e($produk) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fld">
          <label for="bahan">Bahan</label>
          <select id="bahan" name="bahan">
            <option value="" selected>Belum tahu / konsultasi dulu</option>
            <?php foreach (PILIHAN_BAHAN as $bahan): ?>
            <option value="<?= e($bahan) ?>"><?= e($bahan) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="hint">Bahan boleh dikosongkan &mdash; nanti dibahas di WhatsApp.</div>
        </div>
        <div class="fld full">
          <label>Ukuran &amp; Jumlah <span class="hint">(minimal total 12 pcs)</span></label>
          <div class="ukuran-grid">
            <?php foreach (['S', 'M', 'L', 'XL'] as $ukuran): ?>
            <div class="ukuran-item">
              <span class="ukuran-nama"><?= $ukuran ?></span>
              <div class="stepper">
                <button type="button" class="step-btn" data-aksi="kurang" aria-label="Kurangi <?= $ukuran ?>">&minus;</button>
                <input type="number" name="ukuran[<?= $ukuran ?>]" value="0" min="0" inputmode="numeric" aria-label="Jumlah ukuran <?= $ukuran ?>">
                <button type="button" class="step-btn" data-aksi="tambah" aria-label="Tambah <?= $ukuran ?>">+</button>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="ukuran-total">Total: <b id="totalPcs">0 pcs</b> <span id="totalHint" class="hint">kurang 12 pcs lagi</span></div>
          <input type="hidden" name="jumlah" id="jumlahTotal" value="0">
        </div>
        <div class="fld full">
          <label>Model Lengan <span class="hint">(boleh lebih dari satu, detailnya dibahas di WhatsApp)</span></label>
          <div class="chip-row">
            <?php foreach (['Pendek', '3/4', '7/8', 'Panjang'] as $lengan): ?>
            <label class="chip-pilih"><input type="checkbox" name="lengan[]" value="<?= $lengan ?>"><span><?= $lengan ?></span></label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="fld full">
          <label>Tambahan Khusus <span class="hint">(opsional)</span></label>
          <div class="chip-row">
            <?php foreach (['Rib custom', 'Kerah custom', 'Bordir', 'Sablon DTF', 'Ukuran anak', 'Ukuran custom (cm)'] as $tambahan): ?>
            <label class="chip-pilih"><input type="checkbox" name="tambahan[]" value="<?= $tambahan ?>"><span><?= $tambahan ?></span></label>
            <?php endforeach; ?>
          </div>
          <div class="hint">Varian lain yang belum ada di sini tulis saja di Catatan &mdash; nanti dibahas santai di WhatsApp sampai fix.</div>
        </div>
        <div class="fld">
          <label for="deadline">Deadline</label>
          <input type="text" id="deadline" name="deadline" placeholder="dd/mm/yyyy">
        </div>
        <div class="fld full">
          <label for="catatan">Catatan</label>
          <textarea id="catatan" name="catatan" placeholder="Catatan desain atau posisi sablon..."></textarea>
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
