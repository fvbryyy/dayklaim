# Website Dayklaim Indonesia

Sistem Informasi Pemesanan Berbasis Web pada Konveksi Dayklaim Indonesia.
PHP native + MySQL, tanpa framework. Satu file = satu urusan (file pendek-pendek).

## Struktur Folder

| Folder/File | Isi |
|---|---|
| `index.php`, `produk.php`, `galeri.php`, `pesan.php`, `nota.php` | Halaman publik (beranda, produk, galeri, form pemesanan, e-nota) |
| `admin/` | Halaman admin (login, dasbor, pesanan, input manual, produk, galeri, export) |
| `app/` | Otak bersama: `config.example.php` (contoh konfigurasi; salin jadi `config.php`), `functions.php` (fungsi umum), `auth.php` (session). **Ditolak akses web** lewat `.htaccess` |
| `templates/` | Potongan tampilan bersama (header/footer publik & admin). **Ditolak akses web** |
| `assets/css`, `assets/js`, `assets/img` | Gaya, skrip, gambar statis |
| `assets/uploads/` | Foto hasil unggahan (produk/galeri). **Tidak bisa menjalankan skrip** (`.htaccess`) |
| `database/schema.sql` | Struktur 5 tabel + akun admin awal. **Ditolak akses web** |

## Menjalankan di Lokal (XAMPP / Laragon)

1. Salin folder ini ke `htdocs` (XAMPP) / `www` (Laragon).
2. Buat database `dayklaim`, impor `database/schema.sql` lewat phpMyAdmin.
3. Salin `app/config.example.php` jadi `app/config.php`, lalu sesuaikan isinya: `DB_USER`, `DB_PASS`, `BASE_URL`, `WA_ADMIN`.
4. Buka `http://localhost/website-dayklaim`.
5. Login admin: `http://localhost/website-dayklaim/admin/login.php`
   (username `admin`, sandi `admin123` — **wajib diganti**).

Alternatif tanpa XAMPP: `php -S localhost:8000` dari folder ini.

## Pemasangan di Hosting

1. Unggah SELURUH isi folder ini ke `public_html`.
2. Buat database di cPanel, impor `database/schema.sql`.
3. Salin `app/config.example.php` jadi `app/config.php`, sesuaikan isinya (kredensial database hosting + `BASE_URL` domain).
4. Pastikan `.htaccess` ikut terunggah (perlindungan folder `app/`, `templates/`, `database/`).

## Konvensi Pengembangan

- Setiap halaman publik memakai `templates/header.php` dan `templates/footer.php`.
- Setiap halaman admin memakai `templates/admin-header.php` (otomatis memeriksa login).
- Semua query memakai PDO prepared statement; semua output data memakai `e()`.
- Status pesanan: `baru -> dikonfirmasi -> diproduksi -> selesai -> diambil`.
  Setiap perubahan status dicatat ke `riwayat_status` (untuk linimasa e-nota).
