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
