<?php
// Mesin CRUD bersama. $t (nama tabel) ditentukan oleh file di tiap folder.
require __DIR__ . '/../config/app.php';
wajib_login();
$modul = (require __DIR__ . '/../config/modul.php')[$t];
$fields = $modul['field'];

function opsi($db, $tipe) {
    if ($tipe[0] === 'pilihan') { $p = array_slice($tipe, 1); return array_combine($p, $p); }
    [, $tabel, $kolom] = $tipe;
    $hasil = [];
    foreach ($db->query("SELECT id, $kolom FROM $tabel ORDER BY $kolom") as $r) $hasil[$r['id']] = $r[$kolom];
    return $hasil;
}

function upload_gambar($f) {
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2000000) throw new InvalidArgumentException('Upload gagal (maksimal 2 MB)');
    $jenis = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    $mime = mime_content_type($f['tmp_name']);
    if (!isset($jenis[$mime])) throw new InvalidArgumentException('Gambar harus JPG atau PNG');
    $file = bin2hex(random_bytes(8)) . '.' . $jenis[$mime];
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . "/../uploads/produk/$file")) throw new InvalidArgumentException('Gambar tidak bisa disimpan');
    return $file;
}
