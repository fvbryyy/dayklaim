<?php
// Fungsi-fungsi umum yang dipakai bersama.

// Pilihan form pemesanan — dipakai pesan.php dan admin/pesanan-tambah.php,
// supaya daftar produk/bahan tidak berubah-ubah di dua tempat.
const PILIHAN_PRODUK = ['Kaos', 'Kemeja', 'Jaket', 'Polo', 'Jersey', 'Corsa', 'Flag', 'Stiker'];
const PILIHAN_BAHAN  = ['Katun', 'Dryfit', 'CVC', 'Drill'];

// Kisaran harga per pcs (ribu rupiah) dari owner, ditampilkan di katalog.
// Harga final menyesuaikan bahan, jumlah, dan desain.
const HARGA_PRODUK = [
    'Kaos'   => 'Rp55–65rb',
    'Kemeja' => 'Rp100–140rb',
    'Jaket'  => 'Rp150–180rb',
    'Polo'   => 'Rp85–100rb',
    'Jersey' => 'Rp85–110rb',
    'Corsa'  => 'Rp100–140rb',
    'Flag'   => 'Mulai Rp50rb',
    'Stiker' => 'Mulai Rp15rb',
];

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
        'ditolak'      => 'Ditolak',
    ][$status] ?? $status;
}

// Tag <link> Google Fonts (Anton, Inter, Plus Jakarta Sans) —
// satu-satunya sumber, dipakai semua <head> halaman.
function linkFont(): string
{
    return '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n"
        . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n"
        . '<link href="https://fonts.googleapis.com/css2?family=Anton&family=Caveat:wght@600;700&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,700;0,800;1,700&display=swap" rel="stylesheet">';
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
        'ditolak'      => 'red',
    ][$status] ?? 'line';
}

// Label + kelas pill pembayaran dari total, uang muka, dan sisa.
function pillBayar(array $pesanan): array
{
    if ((int) $pesanan['total_harga'] > 0 && (int) $pesanan['sisa_bayar'] <= 0) {
        return ['Lunas', 'dark'];
    }
    if ((int) $pesanan['uang_muka'] > 0) {
        if ((int) $pesanan['total_harga'] > 0) {
            $persen = (int) round($pesanan['uang_muka'] / $pesanan['total_harga'] * 100);
            return ['DP ' . $persen . '%', 'line'];
        }
        return ['DP Masuk', 'line'];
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

// ============================================================
// Proses pesanan bersama — dipakai form customer (pesan.php)
// dan input manual admin (admin/pesanan-tambah.php).
// ============================================================

// Unggah file desain/foto dengan aman: cek ekstensi, nama acak.
// Kembalikan nama file tersimpan, atau '' bila tidak ada file.
// Lempar RuntimeException bila file tidak valid.
function unggahFile(array $file, array $ekstensiBoleh): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return '';
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Unggahan gagal, coba lagi.');
    if ($file['size'] > 5 * 1024 * 1024) throw new RuntimeException('File maksimal 5 MB.');
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ekstensi, $ekstensiBoleh, true)) {
        throw new RuntimeException('Format file tidak didukung: ' . implode(', ', $ekstensiBoleh) . '.');
    }
    $namaBaru = bin2hex(random_bytes(12)) . '.' . $ekstensi;
    $tujuan = __DIR__ . '/../assets/uploads/' . $namaBaru;
    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        throw new RuntimeException('File gagal disimpan.');
    }
    return $namaBaru;
}

// Validasi isian form pesanan. Kembalikan [dataBersih, daftarError].
function validasiPesanan(array $post): array
{
    $data = [
        'nama'         => trim($post['nama'] ?? ''),
        'no_whatsapp'  => trim($post['no_whatsapp'] ?? ''),
        'jenis_produk' => trim($post['jenis_produk'] ?? ''),
        'bahan'        => trim($post['bahan'] ?? ''),
        'jumlah'       => (int) ($post['jumlah'] ?? 0),
        'deadline'     => trim($post['deadline'] ?? ''),
        'catatan'      => trim($post['catatan'] ?? ''),
    ];
    $error = [];
    if ($data['nama'] === '') $error[] = 'Nama wajib diisi.';
    if (strlen(preg_replace('/[^0-9]/', '', $data['no_whatsapp'])) < 9) $error[] = 'No WhatsApp tidak valid.';
    if (!in_array($data['jenis_produk'], PILIHAN_PRODUK, true)) $error[] = 'Jenis produk tidak valid.';
    if ($data['bahan'] !== '' && !in_array($data['bahan'], PILIHAN_BAHAN, true)) $error[] = 'Bahan tidak valid.';
    if ($data['jumlah'] < 12) $error[] = 'Jumlah minimal 12 pcs.';
    if ($data['deadline'] !== '') {
        $t = strtotime($data['deadline']);
        if ($t === false) $error[] = 'Deadline tidak valid.';
        else {
            $data['deadline'] = date('Y-m-d', $t);
            if ($data['deadline'] < date('Y-m-d')) $error[] = 'Deadline tidak boleh tanggal yang sudah lewat.';
        }
    }
    return [$data, $error];
}

// Simpan pesanan baru + riwayat status 'baru'.
// Kembalikan baris pesanan tersimpan (termasuk token e-nota).
function simpanPesanan(array $data, string $sumber, string $fileDesain = '', int $uangMuka = 0): array
{
    $pdo = db();
    $token = buatToken();
    $token2 = buatToken();
    $stmt = $pdo->prepare(
        'INSERT INTO pesanan
           (token, token2, nama_pelanggan, no_whatsapp, jenis_produk, bahan,
            jumlah, catatan, deadline, sumber, status, uang_muka, file_desain)
         VALUES
           (:token, :token2, :nama, :wa, :produk, :bahan,
            :jumlah, :catatan, :deadline, :sumber, \'baru\', :uang_muka, :desain)'
    );
    $stmt->execute([
        'token' => $token, 'token2' => $token2,
        'nama' => $data['nama'], 'wa' => $data['no_whatsapp'],
        'produk' => $data['jenis_produk'], 'bahan' => $data['bahan'],
        'jumlah' => $data['jumlah'], 'catatan' => $data['catatan'],
        'deadline' => $data['deadline'] !== '' ? $data['deadline'] : null,
        'sumber' => $sumber, 'uang_muka' => $uangMuka, 'desain' => $fileDesain,
    ]);
    $id = (int) $pdo->lastInsertId();
    $pdo->prepare(
        'INSERT INTO riwayat_status (pesanan_id, status, keterangan) VALUES (:id, \'baru\', :ket)'
    )->execute(['id' => $id, 'ket' => $sumber === 'web' ? 'Pesanan masuk dari website' : 'Dicatat manual oleh admin']);
    $stmt = $pdo->prepare('SELECT * FROM pesanan WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
}

// Tautan e-nota satu pesanan.
function tautanNota(array $pesanan): string
{
    return BASE_URL . '/nota.php?token=' . $pesanan['token'] . '&token2=' . $pesanan['token2'];
}
