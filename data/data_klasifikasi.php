<?php
include '../config/db.php';

if($_GET['act']== 'tambah'){
    // Escape input
    $kode   = mysqli_real_escape_string($conn, $_POST['kode']);
    $judul  = mysqli_real_escape_string($conn, $_POST['judul']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $sel = isset($_POST['sel']) ? intval($_POST['sel']) : 0;
    
    // Query tambah
    $querytambah = mysqli_query($conn, 
        "INSERT INTO tb_klasifikasi 
        (kode_klasifikasi, judul_klasifikasi, status_klasifikasi, selisih) 
        VALUES ('$kode', '$judul', '$status', '$sel')"
    );

    if ($querytambah) {
        echo "<script>alert('Berhasil Menambah Data'); document.location.href='../klasifikasi.php';</script>";
    } else {
        echo "<script>alert('Gagal Menambah Data: ".mysqli_error($conn)."');</script>";
    }
}

elseif ($_GET['act'] == 'hapus'){
    $id = $_GET['id'];

    // query hapus
    $queryhapus = mysqli_query($conn, "DELETE FROM tb_klasifikasi WHERE id_klasifikasi = '$id'");

    if ($queryhapus) {
        echo "<script>alert('Berhasil Menghapus Data'); document.location.href='../klasifikasi.php';</script>";
    } else {
        echo "<script>alert('Gagal Menghapus Data: ".mysqli_error($conn)."');</script>";
    }

    mysqli_close($conn);
}

elseif($_GET['act']=='edit'){
    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $kode   = mysqli_real_escape_string($conn, $_POST['kode']);
    $judul  = mysqli_real_escape_string($conn, $_POST['judul']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $sel    = mysqli_real_escape_string($conn, $_POST['sel']);

    $queryedit = mysqli_query($conn, 
        "UPDATE tb_klasifikasi 
         SET kode_klasifikasi='$kode', 
             judul_klasifikasi='$judul', 
             status_klasifikasi='$status', 
             selisih='$sel' 
         WHERE id_klasifikasi='$id'"
    );

    if ($queryedit) {
        echo "<script>alert('Berhasil Mengedit Data'); window.location='../klasifikasi.php';</script>";
    } else {
        echo "<script>alert('Gagal Mengedit Data: ".mysqli_error($conn)."');</script>";
    }
}
?>