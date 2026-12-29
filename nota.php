<?php
// ============================================================
// Halaman E-Nota (publik, tanpa login) — Slot B
// Dibuka pelanggan lewat tautan berisi dua token acak:
//   nota.php?token=XXXX&token2=YYYY
// Tanpa token yang valid, tampil struktur nota kosong
// persis desain v21 (placeholder [...]).
// Halaman ini sengaja tanpa navbar dan footer situs.
// ============================================================
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// --- Ambil pesanan berdasarkan dua token di URL ---
$token  = $_GET['token'] ?? '';
$token2 = $_GET['token2'] ?? '';
$pesanan = null;
$riwayat = [];
if ($token !== '' && $token2 !== '') {
    try {
        $stmt = db()->prepare(
            'SELECT * FROM pesanan WHERE token = :token AND token2 = :token2 LIMIT 1'
        );
        $stmt->execute(['token' => $token, 'token2' => $token2]);
        $pesanan = $stmt->fetch() ?: null;

        if ($pesanan) {
            $stmt = db()->prepare(
                'SELECT status, waktu, keterangan FROM riwayat_status
                 WHERE pesanan_id = :id ORDER BY waktu, id'
            );
            $stmt->execute(['id' => $pesanan['id']]);
            $riwayat = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $pesanan = null; // database belum diimpor -> tampil placeholder
    }
}

// --- Tahap linimasa desain dan pemetaan dari status database ---
$tahapNota = ['Diterima', 'Diproduksi', 'Quality Check', 'Selesai', 'Diambil/Dikirim'];
$tahapSelesai = 0; // berapa tahap yang sudah dilewati
if ($pesanan) {
    $tahapSelesai = [
        'baru'         => 1,
        'dikonfirmasi' => 1,
        'diproduksi'   => 2,
        'selesai'      => 4, // Quality Check ikut selesai
        'diambil'      => 5,
    ][$pesanan['status']] ?? 0;
}

// Nilai tampil: data asli bila ada, placeholder desain bila tidak ada.
function nilaiNota(?array $pesanan, string $kunci, string $cadangan = '[...]'): string
{
    if ($pesanan && !empty($pesanan[$kunci])) {
        return e((string) $pesanan[$kunci]);
    }
    return '<span class="miss">' . e($cadangan) . '</span>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Nota<?= $pesanan ? ' ' . e(noPesanan($pesanan)) : '' ?> &mdash; Dayklaim</title>
<?= linkFont() ?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="page">
  <div class="notawrap">
    <div class="nota">
      <div class="brand">DAYKLAIM</div>
      <h1>E-NOTA <?= $pesanan ? e(noPesanan($pesanan)) : '#DK-2026-001' ?></h1>
      <div class="st">
        <?= $pesanan ? e(labelStatus($pesanan['status'])) : '[Status pesanan belum tersedia]' ?>
      </div>

      <!-- ===== Info pelanggan & pesanan ===== -->
      <div class="nsec">
        <h3>INFO PELANGGAN &amp; PESANAN</h3>
        <div class="kv">
          <div>
            <div class="k">Nama</div>
            <div class="v"><?= nilaiNota($pesanan, 'nama_pelanggan') ?></div>
          </div>
          <div>
            <div class="k">Produk</div>
            <div class="v"><?= nilaiNota($pesanan, 'jenis_produk') ?></div>
          </div>
          <div>
            <div class="k">WhatsApp</div>
            <div class="v"><?= nilaiNota($pesanan, 'no_whatsapp') ?></div>
          </div>
          <div>
            <div class="k">Jumlah</div>
            <div class="v"><?= $pesanan ? e((string) $pesanan['jumlah']) . ' pcs' : '<span class="miss">[...] pcs</span>' ?></div>
          </div>
          <div>
            <div class="k">Alamat</div>
            <div class="v"><?= nilaiNota($pesanan, 'alamat') ?></div>
          </div>
          <div>
            <div class="k">Bahan</div>
            <div class="v"><?= nilaiNota($pesanan, 'bahan') ?></div>
          </div>
          <div>
            <div class="k">Deadline</div>
            <div class="v"><?= $pesanan && $pesanan['deadline'] ? e(tanggalIndo($pesanan['deadline'])) : '<span class="miss">[...]</span>' ?></div>
          </div>
        </div>
      </div>

      <!-- ===== Linimasa status ===== -->
      <div class="nsec">
        <h3>STATUS PESANAN</h3>
        <div class="tl">
          <?php foreach ($tahapNota as $i => $tahap): ?>
          <div class="step<?= $i < $tahapSelesai ? ' done' : '' ?>">
            <span><?= e($tahap) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <?php if ($riwayat): ?>
        <div style="margin-top:16px">
          <?php foreach ($riwayat as $r): ?>
          <div class="payrow">
            <span><?= e(labelStatus($r['status'])) ?><?= !empty($r['keterangan']) && $r['keterangan'] !== 'Diubah admin' ? ' — ' . e($r['keterangan']) : '' ?></span>
            <span class="amt"><?= e(tanggalIndo($r['waktu'])) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- ===== Pembayaran ===== -->
      <div class="nsec">
        <h3>PEMBAYARAN</h3>
        <?php if ($pesanan && (int) $pesanan['total_harga'] === 0): ?>
        <p>Harga belum disepakati — dibahas saat konsultasi WhatsApp, lalu tampil di sini.</p>
        <?php endif; ?>
        <div class="payrow total">
          <span>Total</span>
          <span class="amt"><?= $pesanan && (int) $pesanan['total_harga'] > 0 ? rupiah((int) $pesanan['total_harga']) : '-' ?></span>
        </div>
        <div class="payrow">
          <span>DP 50% Dibayar</span>
          <span class="amt"><?= $pesanan ? rupiah((int) $pesanan['uang_muka']) : 'Rp [nominal]' ?></span>
        </div>
        <div class="payrow sisa">
          <span>Sisa</span>
          <span class="amt"><?= $pesanan ? rupiah((int) $pesanan['sisa_bayar']) : 'Rp [nominal]' ?></span>
        </div>
      </div>

      <a class="btn-big" target="_blank" rel="noopener"
         href="<?= e(tautanWa(WA_ADMIN, 'Halo Dayklaim, saya mau tanya pesanan saya' . ($pesanan ? ' ' . noPesanan($pesanan) : '') . '.')) ?>">
        HUBUNGI VIA WHATSAPP
      </a>

      <div class="notafoot">&copy; <?= date('Y') ?> Dayklaim Indonesia &middot; Min. order 12 pcs &middot; DP 50%</div>
    </div>
  </div>
</div>
</body>
</html>
