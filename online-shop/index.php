<?php
require __DIR__ . '/config/app.php';
wajib_login('');
$awalan = '';
require __DIR__ . '/partials/header.php';
?>
<div class="sambutan">
  <h2>Halo, <?= e($_SESSION['nama']) ?></h2>
  <p>Ringkasan data toko online</p>
</div>
<div class="kartu">
<?php foreach ($menu as $k => $m): ?>
  <a href="<?= $k ?>/index.php"><?= e($m['judul']) ?><b><?= $db->query("SELECT COUNT(*) FROM $k")->fetch_row()[0] ?></b></a>
<?php endforeach ?>
</div>
<?php require __DIR__ . '/partials/footer.php';
