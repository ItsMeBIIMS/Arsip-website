<?php
session_start();
include 'config/db.php'; // Sesuaikan dengan file koneksi Anda
if (isset($_GET['mark_as_seen']) && $_GET['mark_as_seen'] == 'true') {
    $_SESSION['notifications_seen'] = true;
}

if ($_SESSION['level'] == 'User') {
    $user_tujuan = $_SESSION['id_user'];

    // Hapus bagian query UPDATE status_distribusi
    // Tidak ada query UPDATE di sini

    // Redirect ke halaman suratmasuk.php
    header("Location: suratmasuk.php");
    exit();
}
?>
