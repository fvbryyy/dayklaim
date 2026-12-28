<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
$judulHalaman = 'Detail Pesanan';
require __DIR__ . '/../templates/admin-header.php';
?>
<h1>Detail Pesanan</h1>
<!-- TODO Sprint 3: rincian pesanan, ubah status (catat ke riwayat_status),
     catat pembayaran (uang muka & pelunasan), tombol notifikasi WhatsApp,
     salin tautan e-nota. -->
<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
