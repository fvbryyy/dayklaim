<?php
// ============================================================
// Ekspor Pesanan ke Excel (admin) — Slot D
// Mengunduh seluruh pesanan sebagai file CSV yang bisa
// dibuka Microsoft Excel. Hanya admin yang sudah login.
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
wajibLogin();

// --- Ambil semua pesanan urut deadline ---
$stmt = db()->prepare(
    'SELECT * FROM pesanan ORDER BY deadline IS NULL, deadline ASC, id DESC'
);
$stmt->execute();
$daftarPesanan = $stmt->fetchAll();

// --- Kirim sebagai file CSV ---
$namaFile = 'pesanan-dayklaim-' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');

$keluaran = fopen('php://output', 'w');
// BOM supaya Excel membaca UTF-8 dengan benar.
fwrite($keluaran, "\xEF\xBB\xBF");
fputcsv($keluaran, [
    'No Pesanan', 'Tanggal Pesan', 'Nama Pelanggan', 'No WhatsApp', 'Alamat',
    'Jenis Produk', 'Bahan', 'Jumlah', 'Deadline', 'Sumber', 'Status',
    'Total Harga', 'Uang Muka', 'Sisa Bayar', 'Catatan',
], ';');
foreach ($daftarPesanan as $pesanan) {
    fputcsv($keluaran, [
        noPesanan($pesanan),
        $pesanan['tanggal_pesan'],
        $pesanan['nama_pelanggan'],
        $pesanan['no_whatsapp'],
        $pesanan['alamat'],
        $pesanan['jenis_produk'],
        $pesanan['bahan'],
        $pesanan['jumlah'],
        $pesanan['deadline'],
        $pesanan['sumber'],
        labelStatus($pesanan['status']),
        $pesanan['total_harga'],
        $pesanan['uang_muka'],
        $pesanan['sisa_bayar'],
        $pesanan['catatan'],
    ], ';');
}
fclose($keluaran);
exit;
