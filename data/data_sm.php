<?php
include '../config/db.php';

if($_GET['act'] == 'tambah'){
    $nosk = $_POST['nosk']; // no_dokumen
    $nsm = $_POST['nsm']; // Nama Dokumen
    $tngkp = $_POST['tngkp']; // asal_dokumen
    $tujuan = $_POST['tujuan']; // lokasi_penyimpanan
    $kurun = $_POST['kurun']; // kurun_waktu (format YYYY-MM-DD)
    $kla   = $_POST['kla'];   // kode_klasifikasi
    $kets   = $_POST['kets']; // Keterangan
    $sel = $_POST['sel']; // Selisih
    $kondisi = $_POST['kondisi']; // Kondisi
    if (empty(trim($kondisi))) {
        $kondisi = '-';
    }

    // 🔹 Ambil selisih dari tb_klasifikasi
    $qKla = mysqli_query($conn, "SELECT selisih FROM tb_klasifikasi WHERE kode_klasifikasi = '$kla' LIMIT 1");
    $rowKla = mysqli_fetch_assoc($qKla);
    $sel = $rowKla ? $rowKla['selisih'] : 0; // default 0 kalau ga ketemu

    // 🔹 Hitung umur arsip (tahun)
    $umur = date_diff(date_create($kurun), date_create(date("Y-m-d")))->y;

    // 🔹 Tentukan status
    $ket = ($umur >= $sel) ? "Inaktif" : "Aktif";

    // 🔹 Hitung usia otomatis
    $diff = date_diff(date_create($kurun), date_create(date("Y-m-d")));
    if($diff->y > 0){
        $usia = $diff->y . " tahun";
    } elseif($diff->m > 0){
        $usia = $diff->m . " bulan";
    } else {
        $usia = $diff->d . " hari";
    }

    // Jika tidak ada file yang diupload
    if($_FILES['filesm']['name'] == ''){
        mysqli_query($conn, "
            INSERT INTO dokumen
            (no_dokumen, namadokumen, asal_dokumen, kode_klasifikasi, lokasi_penyimpanan, kurun_waktu, file_Surat, status, keterangan, selisih, usia, kondisi) 
            VALUES 
            ('$nosk', '$nsm', '$tngkp', '$kla', '$tujuan', '$kurun', 'TIDAK ADA FILE', '$ket', '$kets', $sel, '$usia', '$kondisi')
        ");
        echo "<script language='javascript'>alert('Berhasil menambah data'); document.location.href='../suratmasuk.php';</script>";
    } else {
        $rand = rand();
        $ekstensi = array('png', 'jpg', 'jpeg', 'pdf');
        $filename = $_FILES['filesm']['name'];
        $ukuran = $_FILES['filesm']['size'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if(!in_array($ext, $ekstensi)) {
            echo "<script language='javascript'>alert('Ekstensi File tidak diperbolehkan'); document.location.href='../suratmasuk.php';</script>";
        } else {
            if($ukuran < 5044070){
                $xx = $rand . '_' . $filename;
                move_uploaded_file($_FILES['filesm']['tmp_name'], '../file/penyimpanan/' . $xx);
                mysqli_query($conn, "
                    INSERT INTO dokumen
                    (no_dokumen, namadokumen, asal_dokumen, kode_klasifikasi, lokasi_penyimpanan, kurun_waktu, file_Surat, status, keterangan, selisih, usia, kondisi) 
                    VALUES 
                    ('$nosk', '$nsm', '$tngkp', '$kla', '$tujuan', '$kurun', '$xx', '$ket', '$kets', $sel, '$usia', '$kondisi')
                ");
                echo "<script language='javascript'>alert('Berhasil menambah data'); document.location.href='../suratmasuk.php';</script>";
            } else {
                echo "<script language='javascript'>alert('Ukuran File terlalu besar'); document.location.href='../suratmasuk.php';</script>";
            }
        }
    }
}

elseif ($_GET['act'] == 'hapus') {
    $id = $_GET['id'];

    // Ambil data dokumen dari database
    $sqlc = mysqli_query($conn, "SELECT * FROM dokumen WHERE id ='$id'");
    $b = mysqli_fetch_array($sqlc);

    if ($b) { // Pastikan datanya ada
        $filePath = realpath(__DIR__ . "/../file/penyimpanan/" . $b['file_Surat']);

        // Hapus file jika ada dan bukan "TIDAK ADA FILE"
        if ($b['file_Surat'] != "TIDAK ADA FILE" && file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus data di database
        $queryhapus = mysqli_query($conn, "DELETE FROM dokumen WHERE id = '$id'");

        if ($queryhapus) {
            echo "<script>alert('Berhasil Menghapus Data'); document.location.href='../suratmasuk.php';</script>";
        } else {
            echo "<script>alert('Gagal Menghapus Data di Database');</script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan');</script>";
    }

    mysqli_close($conn);
}

elseif($_GET['act'] == 'edit'){
    $id = $_POST['id'];
    $nosk = $_POST['nosk'];
    $nsm = $_POST['nsm'];
    $tngkp = $_POST['tngkp'];
    $tujuan = $_POST['tujuan'];
    $kurun = $_POST['kurun'];
    $kla = $_POST['kla'];
    $kets = $_POST['kets'];
    $filelama = $_POST['filelama'];
    $kondisi = $_POST['kondisi']; // Kondisi
    $selisih = isset($_POST['sel']) ? $_POST['sel'] : 0;

    // 🔹 Retensi ambil dari form, manual
    $sel = isset($_POST['sel']) ? intval($_POST['sel']) : 0; // default 0 kalau kosong


    // 🔹 Hitung umur arsip (tahun) untuk status otomatis
    $umur = date_diff(date_create($kurun), date_create(date("Y-m-d")))->y;
    $status = ($umur >= $sel) ? "Inaktif" : "Aktif";

    // 🔹 Hitung usia (display)
    $diff = date_diff(date_create($kurun), date_create(date("Y-m-d")));
    if($diff->y > 0){
        $usia = $diff->y . " tahun";
    } elseif($diff->m > 0){
        $usia = $diff->m . " bulan";
    } else {
        $usia = $diff->d . " hari";
    }

    // 🔹 Cek apakah ada file baru
    if ($_FILES['filesm']['name'] != '') {
        $rand = rand();
        $ekstensi = array('png', 'jpg', 'jpeg', 'pdf');
        $filename = $_FILES['filesm']['name'];
        $ukuran = $_FILES['filesm']['size'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if (in_array($ext, $ekstensi)) {
            $xx = $rand . '_' . $filename;
            move_uploaded_file($_FILES['filesm']['tmp_name'], '../file/penyimpanan/' . $xx);

            // Hapus file lama jika ada
            if($filelama != "TIDAK ADA FILE" && file_exists('../file/penyimpanan/'.$filelama)){
                unlink('../file/penyimpanan/'.$filelama);
            }

            // Update record dengan file baru
            mysqli_query($conn, "
                UPDATE dokumen SET 
                    no_dokumen='$nosk',
                    namadokumen='$nsm',
                    asal_dokumen='$tngkp',
                    kode_klasifikasi='$kla',
                    lokasi_penyimpanan='$tujuan',
                    kurun_waktu='$kurun',
                    file_Surat='$xx',
                    status='$status',
                    keterangan='$kets',
                    selisih='$sel',
                    usia='$usia',
                    kondisi='$kondisi'

                WHERE id='$id'
            ");
        } else {
            echo "<script>alert('Ekstensi file tidak diperbolehkan'); window.history.back();</script>";
            exit;
        }
    } else {
        // Update tanpa file baru
        mysqli_query($conn, "
            UPDATE dokumen SET 
                no_dokumen='$nosk',
                namadokumen='$nsm',
                asal_dokumen='$tngkp',
                kode_klasifikasi='$kla',
                lokasi_penyimpanan='$tujuan',
                kurun_waktu='$kurun',
                status='$status',
                keterangan='$kets',
                selisih='$sel',
                usia='$usia',
                kondisi='$kondisi'
            WHERE id='$id'
        ");
    }

    echo "<script>alert('Data berhasil diperbarui'); document.location.href='../suratmasuk.php';</script>";
}
?>