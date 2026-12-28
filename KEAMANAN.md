# Dayklaim — Checklist Keamanan Native (pegangan tim)

Kenapa native tetap aman buat skala Dayklaim: perlindungannya bukan sulap framework,
tapi lima kebiasaan ini. Sebagian fondasinya **sudah ada** di scaffold yang ter-push
pagi ini (28 Des 2026), sisanya aturan wajib pas nulis halaman per slot.

## Sudah ada di fondasi — jangan dibongkar

- [x] Koneksi database PDO (`db()` di `app/config.php`) — siap prepared statement.
- [x] Fungsi `e()` di `app/functions.php` — escape output anti-XSS.
- [x] Password admin tersimpan hash bcrypt di `schema.sql`.
- [x] Folder `app/`, `database/`, `templates/` ditolak akses web lewat `.htaccess`;
      file `.sql`/`.md` juga ditolak di root.
- [x] Folder `assets/uploads/` tidak bisa menjalankan file PHP (`.htaccess` di dalamnya).
- [x] E-nota pakai dua token acak (`token` + `token2`), tanpa login, tidak bisa ditebak.
- [x] `config.php` asli tidak masuk git (yang di-commit `config.example.php`).

## Aturan wajib pas nulis halaman

### 1. Query selalu prepared statement — jangan tempel input ke SQL
```php
// BENAR
$stmt = db()->prepare('SELECT * FROM pesanan WHERE token = ? AND token2 = ?');
$stmt->execute([$token, $token2]);
$pesanan = $stmt->fetch();

// SALAH — jangan pernah begini
// db()->query("SELECT * FROM pesanan WHERE token = '$token'");
```

### 2. Tampilkan data dari database selalu lewat `e()`
```php
<h3><?= e($pesanan['nama']) ?></h3>
<p><?= e($pesanan['catatan']) ?></p>
```
Catatan/nama itu ketikan pelanggan — ditampilkan mentah = celah XSS.

### 3. Form admin wajib token CSRF (belum ada di scaffold — tambahkan sekali)
Taruh dua fungsi ini di `app/functions.php`:
```php
function csrfToken(): string
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrfCek(): void
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Token tidak valid.');
    }
}
```
Di tiap form admin: `<input type="hidden" name="csrf" value="<?= csrfToken() ?>">`
Di proses simpan/hapus: panggil `csrfCek();` paling atas, sebelum query apa pun.

### 4. Login admin (TODO di `admin/login.php`) wajib tiga hal
- Cek password pakai `password_verify($password, $admin['password'])` — jangan bandingkan teks biasa.
- Setelah login berhasil: `session_regenerate_id(true);` baru set `$_SESSION['admin_id']`.
- Semua halaman admin (kecuali login) baris pertamanya `wajibLogin();` dari `app/auth.php`.

### 5. Upload foto produk/galeri wajib divalidasi
- Cek ekstensi DAN tipe asli file: hanya `jpg`, `jpeg`, `png`, `webp`
  (`getimagesize()` harus berhasil — kalau gagal, tolak).
- Nama file diganti acak, jangan pakai nama asli dari pengupload:
  `$namaBaru = bin2hex(random_bytes(8)) . '.' . $ekstensi;`
- Simpan ke `assets/uploads/` (folder itu sudah tidak bisa menjalankan PHP).

### 6. Sebelum naik hosting — sekali saja, jangan lupa
- [ ] Ganti password admin awal `admin123` (hash baru di database hosting).
- [ ] `config.php` di hosting: password database hosting, `BASE_URL` domain asli.
- [ ] SSL aktif (gratis dari hosting/Cloudflare di depan).
- [ ] Tes buka `namadomain/database/schema.sql` dan `namadomain/app/config.php`
      di browser — dua-duanya harus tertolak (403), bukan tampil.

## Yang tidak perlu dikejar
Tidak ada pembayaran online dan cuma satu admin, jadi tidak perlu WAF berbayar,
2FA, atau rate-limit rumit. Lima aturan di atas menutup celah klasik native
(SQL injection, XSS, CSRF, upload PHP, session fixation) untuk skala ±20 order/bulan.
