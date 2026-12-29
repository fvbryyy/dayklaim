<?php
// ============================================================
// Bagian form pesanan BERSAMA — dipakai pesan.php (customer)
// dan admin/pesanan-tambah.php (input manual admin) supaya
// isian kedua form selalu seragam: nama, WhatsApp, produk,
// bahan, rincian varian per baris, tambahan khusus, deadline,
// catatan, upload desain.
//
// Yang beda hanya di luar bagian ini:
//   - customer: catatan DP + tombol kirim ke WhatsApp
//   - admin   : sumber pesanan (sebelum), pembayaran DP (sesudah)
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
      <div class="fld full">
        <label>Ukuran, Lengan &amp; Jumlah <span class="hint">(minimal total 12 pcs)</span></label>
        <div id="daftarVarian"></div>
        <button type="button" id="tambahVarian" class="btn-tambah-varian">+ Tambah Varian</button>
        <div class="ukuran-total">Total: <b id="totalPcs">0 pcs</b> <span id="totalHint" class="hint">kurang 12 pcs lagi</span></div>
        <input type="hidden" name="jumlah" id="jumlahTotal" value="0">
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
