<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css"></head>
<body style="max-width:360px;margin:60px auto;padding:0 16px">
<h1>Login Admin</h1>
<!-- TODO: proses login (cek username, password_verify), set session, arahkan ke index.php. -->
<form method="post">
  <label>Username</label><input name="username" required>
  <label>Kata Sandi</label><input type="password" name="password" required>
  <p><button class="btn" type="submit">Masuk</button></p>
</form>
</body></html>
