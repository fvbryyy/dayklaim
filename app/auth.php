<?php
// Proteksi halaman admin berbasis session.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sudahLogin(): bool
{
    return !empty($_SESSION['admin_id']);
}

// Paksa login: panggil di baris pertama setiap halaman admin (kecuali login).
function wajibLogin(): void
{
    if (!sudahLogin()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}
