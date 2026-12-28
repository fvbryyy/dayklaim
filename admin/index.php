<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
$judulHalaman = 'Dasbor';
require __DIR__ . '/../templates/admin-header.php';
?>
<h1>Dasbor</h1>
<!-- TODO Sprint 3: ringkasan jumlah pesanan per status + daftar deadline terdekat (urut deadline). -->
<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
