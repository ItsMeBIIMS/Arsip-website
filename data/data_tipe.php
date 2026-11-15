<?php
include '../config/db.php';

if($_GET['act']== 'tambah'){
    $tipe  = mysqli_real_escape_string($conn, $_POST['tipe']);
    $querytambah = mysqli_query($conn, 
        "INSERT INTO tb_tipedokumen
        (tipe_dokumen) 
        VALUES ('$tipe')"
    );

    if ($querytambah) {
        echo "<script>alert('Berhasil Menambah Data'); document.location.href='../tipe_dokumen.php';</script>";
    } else {
        echo "<script>alert('Gagal Menambah Data: ".mysqli_error($conn)."');</script>";
    }
}

elseif ($_GET['act'] == 'hapus'){
    $id = $_GET['id'];
    $queryhapus = mysqli_query($conn, "DELETE FROM tb_tipedokumen WHERE id_tipedokumen = '$id'");

    if ($queryhapus) {
        echo "<script>alert('Berhasil Menghapus Data'); document.location.href='../tipe_dokumen.php';</script>";
    } else {
        echo "<script>alert('Gagal Menghapus Data: ".mysqli_error($conn)."');</script>";
    }

    mysqli_close($conn);
}

elseif($_GET['act']=='edit'){
    $id    = mysqli_real_escape_string($conn, $_POST['id']);
    $name  = mysqli_real_escape_string($conn, $_POST['name']);

    $queryedit = mysqli_query($conn, 
        "UPDATE tb_tipedokumen 
         SET tipe_dokumen='$name'
         WHERE id_tipedokumen='$id'"
    );

    if ($queryedit) {
        echo "<script>alert('Berhasil Mengedit Data'); window.location='../tipe_dokumen.php';</script>";
    } else {
        echo "<script>alert('Gagal Mengedit Data: ".mysqli_error($conn)."');</script>";
    }
}
?>