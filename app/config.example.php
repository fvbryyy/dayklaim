<?php
// Konfigurasi utama. SESUAIKAN saat pemasangan (lokal / hosting).
define('DB_HOST', 'localhost');
define('DB_NAME', 'dayklaim');
define('DB_USER', 'root');
define('DB_PASS', '');

// Alamat dasar website, TANPA garis miring di akhir.
// Otomatis mengikuti alamat yang dibuka (localhost / IP Wi-Fi / domain),
// jadi CSS tetap muncul saat dibuka dari HP lewat IP laptop.
$protokol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$folder = preg_replace('#/admin$#', '', $folder);
define('BASE_URL', $protokol . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $folder);

// Nomor WhatsApp admin (format internasional tanpa +, mis. 62812xxxxxxx)
define('WA_ADMIN', '628xxxxxxxxxx');

// Koneksi database (PDO) - dipanggil sekali, dipakai bersama.
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
