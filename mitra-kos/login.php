<?php
require __DIR__ . '/includes/bootstrap.php';
$cu = current_user();
if ($cu) redirect_home($cu);

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $u = one('SELECT * FROM users WHERE username = ? AND is_active = 1', [$username]);
    if ($u && hash_equals((string)$u['password'], $password)) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        buat_tagihan_otomatis(db());
        redirect_home($u);
    }
    $error = 'Username atau password salah.';
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk · <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body>
<div class="login-wrap">
  <div class="login-brand">
    <span class="logo"><?= icon('home', 28) ?></span>
    <b><?= e(APP_NAME) ?></b>
    <span class="muted">Sistem manajemen kost</span>
  </div>
  <form class="login-card" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div>
      <h2>Masuk</h2>
      <p class="muted" style="margin:8px 0 0">Gunakan username dan password dari pemilik kost.</p>
    </div>
    <?php if ($error): ?><div class="alert a-error"><?= e($error) ?></div><?php endif; ?>
    <div class="field">
      <label for="username">Username</label>
      <div class="input-ico<?= $error ? ' has-err' : '' ?>"><?= icon('user', 18) ?><input id="username" name="username" value="<?= e($username) ?>" placeholder="Masukkan username" required autofocus></div>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <div class="input-ico<?= $error ? ' has-err' : '' ?>"><?= icon('lock', 18) ?><input id="password" type="password" name="password" placeholder="Masukkan password" required><button type="button" data-toggle-pass="password" aria-label="Tampilkan password"><?= icon('eye', 18) ?></button></div>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Masuk</button>
    <p class="muted small" style="text-align:center;margin:0">Lupa password? Hubungi pemilik kost untuk mengatur ulang.</p>
  </form>
  <span class="muted small">© <?= date('Y') ?> <?= e(APP_NAME) ?></span>
</div>
<script src="<?= e(url('assets/app.js')) ?>"></script>
</body>
</html>
