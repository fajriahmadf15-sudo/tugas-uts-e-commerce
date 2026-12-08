<?php
require __DIR__ . '/crud.php';
$id = (int)($_GET['id'] ?? 0);
$data = [];
if ($id) {
    $q = $db->prepare("SELECT * FROM $t WHERE id = ?");
    $q->execute([$id]);
    $data = $q->get_result()->fetch_assoc();
    if (!$data) { header('Location: index.php'); exit; }
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    try {
        $simpan = [];
        foreach ($fields as $k => [$label, $tipe]) {
            if ($tipe === 'file') continue;
            $v = trim($_POST[$k] ?? '');
            if ($tipe === 'password') {
                if ($v === '' && $id) continue; // kosong = password tidak diubah
                if (strlen($v) < 6) throw new InvalidArgumentException('Password minimal 6 karakter');
                $v = password_hash($v, PASSWORD_DEFAULT);
            }
            if ($v === '') throw new InvalidArgumentException("$label wajib diisi");
            if ($tipe === 'number' && !ctype_digit($v)) throw new InvalidArgumentException("$label harus angka bulat");
            $simpan[$k] = $v;
        }
        if (isset($fields['gambar']) && ($file = upload_gambar($_FILES['gambar'] ?? []))) $simpan['gambar'] = $file;
        $kolom = array_keys($simpan);
        $nilai = array_values($simpan);
        if ($id) {
            $set = implode(', ', array_map(fn($k) => "$k = ?", $kolom));
            $q = $db->prepare("UPDATE $t SET $set WHERE id = ?");
            $nilai[] = $id;
        } else {
            $tanda = implode(', ', array_fill(0, count($kolom), '?'));
            $q = $db->prepare("INSERT INTO $t (" . implode(', ', $kolom) . ") VALUES ($tanda)");
        }
        $q->execute($nilai);
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $x) {
        $error = $x->getMessage();
    } catch (mysqli_sql_exception $x) {
        $error = $x->getCode() === 1062 ? 'Data sudah ada.' : 'Gagal menyimpan data.';
    }
    $data = array_merge($data, $_POST);
}
$awalan = '../';
require __DIR__ . '/header.php';
?>
<h2><?= $id ? 'Edit' : 'Tambah' ?> <?= e($modul['judul']) ?></h2>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif ?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= token() ?>">
  <?php foreach ($fields as $k => [$label, $tipe]): ?>
    <label><?= e($label) ?>
    <?php if (is_array($tipe)): ?>
      <select name="<?= $k ?>" required>
        <option value="">-- pilih --</option>
        <?php foreach (opsi($db, $tipe) as $v => $teks): ?>
          <option value="<?= e($v) ?>" <?= (string)($data[$k] ?? '') === (string)$v ? 'selected' : '' ?>><?= e($teks) ?></option>
        <?php endforeach ?>
      </select>
    <?php elseif ($tipe === 'file'): ?>
      <input type="file" name="<?= $k ?>" accept="image/jpeg,image/png">
    <?php elseif ($tipe === 'password'): ?>
      <input type="password" name="<?= $k ?>" <?= $id ? 'placeholder="Kosongkan jika tidak diubah"' : 'required' ?>>
    <?php else: ?>
      <input type="<?= $tipe ?>" name="<?= $k ?>" value="<?= e($data[$k] ?? '') ?>" <?= $tipe === 'number' ? 'min="0"' : '' ?> required>
    <?php endif ?>
    </label>
  <?php endforeach ?>
  <button>Simpan</button> <a href="index.php">Batal</a>
</form>
<?php require __DIR__ . '/footer.php';
