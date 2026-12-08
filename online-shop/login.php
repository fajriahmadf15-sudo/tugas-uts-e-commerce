<?php
require __DIR__ . '/config/app.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $q = $db->prepare('SELECT * FROM user WHERE username = ?');
    $q->execute([trim($_POST['username'] ?? '')]);
    $u = $q->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['nama'] = $u['nama'];
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin</title>
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body class="halaman-login">
<div class="kotak-login">
  <div class="panel-logo">
    <img src="assets/img/logo-uca.jpg" alt="Logo UCA">
    <p>Sistem Admin Toko Online</p>
  </div>
  <div class="panel-form">
    <h2>Selamat Datang</h2>
    <p>Silakan masuk untuk melanjutkan.</p>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= token() ?>">
      <label>Username <input type="text" name="username" required></label>
      <label>Password <input type="password" name="password" required></label>
      <button>Masuk</button>
    </form>
  </div>
</div>
</body>
</html>
