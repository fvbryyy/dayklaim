<?php
// Fungsi-fungsi umum yang dipakai bersama.

// Escape output (anti XSS) - SELALU pakai saat mencetak data ke HTML.
function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

// Format angka menjadi Rupiah: 150000 -> Rp150.000
function rupiah(int $n): string
{
    return 'Rp' . number_format($n, 0, ',', '.');
}

// Token acak untuk tautan e-nota (tidak mudah ditebak).
function buatToken(int $panjang = 20): string
{
    return substr(bin2hex(random_bytes($panjang)), 0, $panjang);
}

// Tanggal format Indonesia singkat: 2026-10-19 -> 19 Okt 2026
function tanggalIndo(?string $tgl): string
{
    if (!$tgl) return '-';
    $bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($tgl);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Label status pesanan untuk ditampilkan.
function labelStatus(string $status): string
{
    return [
        'baru'         => 'Baru',
        'dikonfirmasi' => 'Dikonfirmasi',
        'diproduksi'   => 'Diproduksi',
        'selesai'      => 'Selesai',
        'diambil'      => 'Diambil / Dikirim',
    ][$status] ?? $status;
}

// Buat tautan WhatsApp (wa.me) dengan pesan terisi otomatis.
function tautanWa(string $nomor, string $pesan): string
{
    $nomor = preg_replace('/[^0-9]/', '', $nomor);
    if (str_starts_with($nomor, '0')) $nomor = '62' . substr($nomor, 1);
    return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
}

// --- Keamanan form (CSRF) ---
// Taruh csrfField() di dalam setiap form admin (POST),
// lalu panggil csrfCek() di awal proses simpan/hapus.
function csrfToken(): string
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfCek(): void
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Token keamanan tidak valid. Kembali dan coba lagi.');
    }
}

// URL foto produk/galeri: kolom foto berisi nama file di assets/uploads/,
// atau path relatif dari root web. Kosong -> pakai gambar cadangan.
function urlFoto(?string $foto, string $cadangan): string
{
    if (!$foto) return BASE_URL . $cadangan;
    if (str_contains($foto, '/')) return BASE_URL . '/' . ltrim($foto, '/');
    return BASE_URL . '/assets/uploads/' . $foto;
}

// Kelas warna tile tipografi (Polo/Jersey/Corsa/Flag/Stiker) bergiliran.
function kelasTile(int $i): string
{
    return ['dark', 'red', 'light'][$i % 3];
}

// Nomor pesanan untuk ditampilkan, mis. #DK-2026-041.
function noPesanan(array $pesanan): string
{
    $tahun = date('Y', strtotime($pesanan['tanggal_pesan'] ?? 'now'));
    return '#DK-' . $tahun . '-' . str_pad((string) $pesanan['id'], 3, '0', STR_PAD_LEFT);
}

// Kelas pill status pesanan di panel admin.
function pillStatus(string $status): string
{
    return [
        'baru'         => 'line',
        'dikonfirmasi' => 'line',
        'diproduksi'   => 'red',
        'selesai'      => 'dark',
        'diambil'      => 'dark',
    ][$status] ?? 'line';
}

// Label + kelas pill pembayaran dari total, uang muka, dan sisa.
function pillBayar(array $pesanan): array
{
    if ((int) $pesanan['total_harga'] > 0 && (int) $pesanan['sisa_bayar'] <= 0) {
        return ['Lunas', 'dark'];
    }
    if ((int) $pesanan['uang_muka'] > 0) {
        return ['DP 50%', 'line'];
    }
    return ['Belum Bayar', 'line'];
}

// Keterangan sisa hari menuju deadline, mis. "2 hari lagi" / "Hari ini".
function sisaHari(?string $deadline): string
{
    if (!$deadline) return '';
    $selisih = (int) floor((strtotime($deadline) - strtotime(date('Y-m-d'))) / 86400);
    if ($selisih < 0) return 'Lewat ' . abs($selisih) . ' hari';
    if ($selisih === 0) return 'Hari ini';
    return $selisih . ' hari lagi';
}

// Foto katalog asli bawaan (assets/img/katalog/) berdasarkan nama produk.
// Dipakai bila produk di database belum punya foto sendiri.
// Kembalikan null bila belum ada foto aslinya (tampil tile tipografi).
function fotoKatalogBawaan(?string $nama): ?string
{
    $peta = [
        'kaos'   => '/assets/img/katalog/kaos.webp',
        'kemeja' => '/assets/img/katalog/kemeja-corsa.webp',
        'corsa'  => '/assets/img/katalog/kemeja-corsa.webp',
        'polo'   => '/assets/img/katalog/polo.webp',
        'jersey' => '/assets/img/katalog/jersey.webp',
        'hoodie' => '/assets/img/katalog/hoodie.webp',
        'jaket'  => '/assets/img/katalog/hoodie.webp',
    ];
    // Cocokkan kata kunci di nama produk, mis. "Kaos Cotton Combed 30s".
    $namaKecil = strtolower(trim($nama ?? ''));
    foreach ($peta as $kata => $foto) {
        if (str_contains($namaKecil, $kata)) return $foto;
    }
    return null;
}
