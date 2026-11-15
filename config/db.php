<?php
// C:\laragon\www\arsip\config\db.php

// Konfigurasi database
$db_host = '127.0.0.1';   // atau 'localhost'
$db_user = 'root';
$db_pass = '';            // default Laragon kosong
$db_name = 'db_arsipku';  // <-- samakan dengan nama DB yang kamu pakai
$db_port = 3306;

// Buat koneksi
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

// Jika gagal, tampilkan error
if (!$conn) {
    die('DB connect fail: ' . mysqli_connect_error());
}
?>
