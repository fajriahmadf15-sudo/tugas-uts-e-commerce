<?php
require __DIR__ . '/crud.php';
$opsi = [];
foreach ($fields as $k => [, $tipe]) if (is_array($tipe)) $opsi[$k] = opsi($db, $tipe);
$tampil = array_filter($fields, fn($f) => $f[1] !== 'password');
$pesan = $_SESSION['pesan'] ?? ''; unset($_SESSION['pesan']);
$awalan = '../';
require __DIR__ . '/header.php';
?>
<h2>Data <?= e($modul['judul']) ?></h2>
<?php if ($pesan): ?><p class="error"><?= e($pesan) ?></p><?php endif ?>
<p><a class="tombol" href="form.php">+ Tambah</a></p>
<div class="scroll"><table>
  <tr><th>No</th><?php foreach ($tampil as [$label]): ?><th><?= e($label) ?></th><?php endforeach ?><th>Aksi</th></tr>
  <?php $no = 1; foreach ($db->query("SELECT * FROM $t ORDER BY id") as $r): ?>
  <tr>
    <td><?= $no++ ?></td>
    <?php foreach ($tampil as $k => [, $tipe]): ?>
      <td><?php if ($tipe === 'file'): ?>
        <?php if ($r[$k]): ?><img src="../uploads/produk/<?= e($r[$k]) ?>" alt="gambar produk" width="50"><?php endif ?>
      <?php else: ?><?= e(isset($opsi[$k]) ? ($opsi[$k][$r[$k]] ?? '-') : $r[$k]) ?><?php endif ?></td>
    <?php endforeach ?>
    <td>
      <a href="form.php?id=<?= $r['id'] ?>">Edit</a>
      <form method="post" action="hapus.php" class="inline konfirmasi">
        <input type="hidden" name="token" value="<?= token() ?>">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="hapus">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach ?>
</table></div>
<?php require __DIR__ . '/footer.php';
