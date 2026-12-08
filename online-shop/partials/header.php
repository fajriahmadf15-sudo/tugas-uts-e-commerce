<?php
$menu = require __DIR__ . '/../config/modul.php';
$aktif = $t ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Toko Online</title>
  <link rel="stylesheet" href="<?= $awalan ?>css/style.css?v=2">
</head>
<body>
<aside class="sidebar">
  <a class="merek" href="<?= $awalan ?>index.php">
    <img src="<?= $awalan ?>assets/img/logo-uca.jpg" alt="Logo UCA"> Toko Online
  </a>
  <nav>
    <a href="<?= $awalan ?>index.php" class="<?= $aktif === '' ? 'aktif' : '' ?>">Dashboard</a>
    <?php foreach ($menu as $k => $m): ?>
      <a href="<?= $awalan . $k ?>/index.php" class="<?= $aktif === $k ? 'aktif' : '' ?>"><?= e($m['judul']) ?></a>
    <?php endforeach ?>
  </nav>
  <form method="post" action="<?= $awalan ?>logout.php">
    <input type="hidden" name="token" value="<?= token() ?>"><button>Logout</button>
  </form>
</aside>
<main>
