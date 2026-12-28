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
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header('Location: ' . BASE_URL . '/admin/index.php');
            exit;
        }
        $pesanError = 'Username atau kata sandi salah.';
    } catch (PDOException $e) {
        $pesanError = 'Database belum siap. Impor database/schema.sql dulu.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin &mdash; Dayklaim</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,700;0,800;1,700&display=swap" rel="stylesheet">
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
