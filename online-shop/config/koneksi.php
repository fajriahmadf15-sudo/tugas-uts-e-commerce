<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// Sesuaikan kalau user/password MySQL berbeda
$db = new mysqli('localhost', 'root', '', 'toko_online_uts');
$db->set_charset('utf8mb4');
