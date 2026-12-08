<?php
session_start();
require __DIR__ . '/koneksi.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function token() { return $_SESSION['token'] ??= bin2hex(random_bytes(16)); }
function cek_token() {
    if (!hash_equals(token(), (string)($_POST['token'] ?? ''))) die('Token tidak valid');
}
function wajib_login($awalan = '../') {
    if (empty($_SESSION['user_id'])) { header("Location: {$awalan}login.php"); exit; }
}
