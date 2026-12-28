<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
?>
<?php
// Hapus session lalu kembali ke login.
session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php');

