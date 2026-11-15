<?php
include '../config/db.php'; // sesuaikan path

$kode = $_GET['kode'] ?? '';
$status = '';

if($kode != '') {
    $query = mysqli_query($conn, "SELECT status_klasifikasi FROM tb_klasifikasi WHERE kode_klasifikasi='$kode'");
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);
        $status = $data['status_klasifikasi'];
    }
}

echo $status;
?>