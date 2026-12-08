<?php
require __DIR__ . '/crud.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $id = (int)($_POST['id'] ?? 0);
    if ($t === 'user' && $id === $_SESSION['user_id']) {
        $_SESSION['pesan'] = 'Akun yang sedang dipakai tidak bisa dihapus.';
    } else {
        try {
            $q = $db->prepare("DELETE FROM $t WHERE id = ?");
            $q->execute([$id]);
        } catch (mysqli_sql_exception $x) {
            $_SESSION['pesan'] = 'Data masih dipakai data lain, tidak bisa dihapus.';
        }
    }
}
header('Location: index.php');
