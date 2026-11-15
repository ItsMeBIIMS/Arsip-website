<?php
session_start();
include 'config/db.php'; // Ganti dengan file koneksi Anda

if (isset($_GET['user_tujuan'])) {
    $user_tujuan = $_GET['user_tujuan'];

    // Query untuk cek surat baru
    $sqli = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM tb_suratmasuk WHERE status_distribusi = '1' AND FIND_IN_SET('$user_tujuan', tujuan)");
    $data = mysqli_fetch_assoc($sqli);

    echo json_encode([
        'status' => 'success',
        'jumlah' => $data['jumlah']
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Parameter tidak valid'
    ]);
}
?>
