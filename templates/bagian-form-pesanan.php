<?php
// ============================================================
// Bagian form pesanan BERSAMA — acuan isian dari input manual
// admin, dipakai admin/pesanan-tambah.php dan pesan.php
// (customer) supaya kedua form selalu seragam: nama, WhatsApp,
// produk, bahan, jumlah, deadline, detail ukuran & catatan,
// upload desain.
//
// Yang beda hanya di luar bagian ini:
//   - admin   : sumber pesanan (sebelum), pembayaran DP (sesudah)
//   - customer: catatan DP + tombol kirim ke WhatsApp
//
// Variabel yang boleh disiapkan pemanggil:
//   $produkTerpilih — jenis produk terpilih dari awal (opsional)
// ============================================================
$produkTerpilih = $produkTerpilih ?? '';
?>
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
