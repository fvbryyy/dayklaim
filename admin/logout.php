<?php
// Keluar dari panel admin: hapus session, kembali ke login.
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/auth.php';

$_SESSION = [];
session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
