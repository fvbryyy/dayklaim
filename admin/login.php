<?php
// ============================================================
// Halaman Login Admin — Slot C
// Satu-satunya halaman admin yang boleh dibuka tanpa login.
// Pemeriksaan kata sandi memakai password_verify (hash bcrypt
// di tabel admin), session diganti id-nya setelah login.
// ============================================================
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';

// Sudah login? Langsung ke dasbor.
if (sudahLogin()) {
    header('Location: ' . BASE_URL . '/admin/index.php');
    exit;
}

$pesanError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCek();
    if (($_SESSION['login_gagal'] ?? 0) >= 5 && time() < ($_SESSION['login_kunci'] ?? 0)) {
        $pesanError = 'Terlalu banyak percobaan. Coba lagi 5 menit lagi.';
    } else {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = db()->prepare(
            'SELECT id, username, password, nama FROM admin WHERE username = :username LIMIT 1'
        );
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            unset($_SESSION['login_gagal'], $_SESSION['login_kunci']);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header('Location: ' . BASE_URL . '/admin/index.php');
            exit;
        }
        $_SESSION['login_gagal'] = ($_SESSION['login_gagal'] ?? 0) + 1;
        if ($_SESSION['login_gagal'] >= 5) $_SESSION['login_kunci'] = time() + 300;
        $pesanError = 'Username atau kata sandi salah.';
    } catch (PDOException $e) {
        $pesanError = 'Database belum siap. Impor database/schema.sql dulu.';
    }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin Dayklaim</title>
<?= linkFont() ?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="loginwrap">
  <div class="logincard">
    <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Dayklaim">
    <h1>LOGIN ADMIN</h1>
    <p class="csub">Panel admin Dayklaim Indonesia.</p>

    <?php if ($pesanError): ?>
    <div class="alert"><?= e($pesanError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/admin/login.php">
      <?= csrfField() ?>
      <div class="fld">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" required>
      </div>
      <div class="fld">
        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn-big">MASUK</button>
    </form>
  </div>
</div>
</body>
</html>
