<?php 
include 'config/db.php';

$kode = isset($_GET['kode']) ? $_GET['kode'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$kets   = isset($_GET['keterangan']) ? $_GET['keterangan'] : '';
$kondisi = isset($_GET['kondisi']) ? $_GET['kondisi'] : '';

$conditions = [];
$judul_filter = [];

if (!empty($kode)) {
    $kode_safe = mysqli_real_escape_string($conn, $kode);
    $conditions[] = "kode_klasifikasi = '$kode_safe'";
    $judul_filter[] = "Kode Klasifikasi: $kode_safe";
}
if (!empty($status)) {
    $status_safe = mysqli_real_escape_string($conn, $status);
    $conditions[] = "status = '$status_safe'";
    $judul_filter[] = "Status: $status_safe";
}
if (!empty($kets)) {
    $kets_safe = mysqli_real_escape_string($conn, $kets);
    $conditions[] = "keterangan = '$kets_safe'";
    $judul_filter[] = "Keterangan: $kets_safe";
}
if (!empty($kondisi)) {
    $kondisi_safe = mysqli_real_escape_string($conn, $kondisi);
    $conditions[] = "kondisi = '$kondisi_safe'";
    $judul_filter[] = "kondisi: $kondisi_safe";
}

// Kalau ada filter, jalankan query
if (!empty($conditions)) {
    $where = implode(' AND ', $conditions);
    $sql = "SELECT * FROM dokumen WHERE $where";
    $query = mysqli_query($conn, $sql) or die("Query error: ".mysqli_error($conn));
} else {
    $query = false; 
}

$query2 = mysqli_query($conn, "SELECT * FROM tb_instansi") 
          or die("Query error: " . mysqli_error($conn));
$it = mysqli_fetch_array($query2);

date_default_timezone_set('Asia/Makassar');

$localeSet = setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'INDONESIAN');
$tanggalSekarang = time();

if ($localeSet && stripos($localeSet, 'id') !== false) {
    $tanggalCetak = strftime("%A, %d %B %Y", $tanggalSekarang);
} else {
    $namaHari = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];

    $namaBulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $hari = $namaHari[date('l', $tanggalSekarang)];
    $bulan = $namaBulan[(int)date('n', $tanggalSekarang)];
    $tanggalCetak = "$hari, " . date('j', $tanggalSekarang) . " $bulan " . date('Y', $tanggalSekarang);
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>CETAK LAPORAN DOKUMEN <?= $it['nama'] ?></title>
    <link href="assets/logo/Logo.png" rel="shortcut icon">
    <link href="assets/vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <style>
        body {
            color: black;
            font-family: 'Times New Roman', serif;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-bottom: 5px;
        }

        .kop-surat img {
            width: 100px;
            height: auto;
            margin-right: 20px;
        }

        .kop-text {
            flex: 1;
            text-align: center;
        }

        .kop-text h1, .kop-text h2, .kop-text p {
            margin: 0;
            line-height: 1.3;
        }

        .kop-text h2 {
            font-size: 18pt;
            font-weight: bold;
        }

        .kop-text h1 {
            font-size: 22pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        hr.tebal {
            border: 2px solid black;
            margin: 2px 0;
        }

        hr.tipis {
            border: 1px solid black;
            margin: 0 0 10px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 12pt;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 6px;
            text-align: left;
        }

        th {
            text-align: center;
        }

.ttd-section {
    margin-top: 70px;
    font-size: 12pt;
    width: 100%;
}

.ttd-atas {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 80px;
}

.ttd-kiri, .ttd-kanan {
    width: 45%;
}

.ttd-kanan {
    text-align: right;
}

/* Space TTD */
.space-ttd {
    height: 60px;
}
.space-ttd2 {
    height: 40px;
}
.space-ttd3 {
    height: 45px;
}
.space-ttd4 {
    height: 57px;
}
.ttd-bawah {
    text-align: center;
    margin-top: 40px;
}

.ttd-kanan p:first-child {
    margin-bottom: 5px;
}

.watermark-tengah {
    position: absolute;
    bottom: 50px; 
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    z-index: 10;
}

.watermark-tengah img {
    width: 80px;
    height: auto;
    margin-bottom: 5px;
    opacity: 0.15; 
}

.watermark-tengah p {
    margin: 0;
    font-size: 12pt;
    font-weight: normal;
    color: black; 
    text-align: center;
    opacity: 1;
}

@page {
    size: A4;
    margin: 10mm;
}

@media print {
    .ttd-section {
        page-break-inside: avoid;
    }

    .watermark-tengah {
        position: fixed !important;
        bottom: 50px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        z-index: 10 !important;
    }

    .watermark-tengah img {
        opacity: 0.15 !important;
    }

    .watermark-tengah p {
        opacity: 1 !important;
    }

    
}
    </style>
</head>
<body>
<div class="container">

    <div class="kop-surat">
        <img src="assets/logo/Dinas.png" alt="Logo Instansi">
        <div class="kop-text">
            <h1>PEMERINTAH PROVINSI SULAWESI TENGAH <?= strtoupper(htmlspecialchars($it['nama_kota'] ?? '')) ?></h1>
            <h1><?= strtoupper(htmlspecialchars($it['nama'])) ?></h1>
            <h2>UPTD. BALAI LAYANAN PLATFORM TEKNOLOGI</h2>
            <p><?= htmlspecialchars($it['alamat']) ?></p>
            <p>Telp. <?= htmlspecialchars($it['notelp']) ?> | Email: <?= htmlspecialchars($it['email']) ?></p>
        </div>
    </div>
    <hr class="tebal">
    <hr class="tipis">
    <h5 class="text-center">
    LAPORAN DOKUMEN 
    <?php 
        if (!empty($status)) {
            echo strtoupper(" $status");
        } elseif (!empty($kets)) {
            echo strtoupper(" $kets");
        } elseif (!empty($kode)) {
            echo strtoupper(" $kode");
        } elseif (!empty($kondisi)) {
            echo strtoupper(" $kondisi");
        }
    ?>
</h5>


<table>
    <thead>
        <tr>
            <th class="text-center">No</th>
            <th class="text-center">Detail Dokumen</th>
            <th class="text-center">Tanggal Dokumen</th>
            <th class="text-center">Kode Klasifikasi</th>
            <th class="text-center">Retensi</th>
            <th class="text-center">Kurun Waktu</th>
            <th class="text-center">Status Dokumen</th>
            <th class="text-center">Lokasi Penyimpanan</th>
            <th class="text-center">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($query && mysqli_num_rows($query) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
                $tanggalDokumen = new DateTime($row['kurun_waktu']);
                $sekarang = new DateTime();
                $diff = $tanggalDokumen->diff($sekarang);

                if ($diff->y > 0) {
                    $usia = $diff->y . " tahun";
                } elseif ($diff->m > 0) {
                    $usia = $diff->m . " bulan";
                } else {
                    $usia = $diff->d . " hari";
                }

                echo "
                <tr>
                    <td class='text-center'>{$no}</td>
                    <td>
                    </strong> " . htmlspecialchars($row['no_dokumen']) . "<br>
                    <strong></strong> " . htmlspecialchars($row['namadokumen'], ENT_QUOTES, 'UTF-8') . "<br>
                    <strong></strong> " . htmlspecialchars($row['asal_dokumen']) . "
                    </td>
                    <td class='text-center'>" . (!empty($row['kurun_waktu']) ? date('d-m-Y', strtotime($row['kurun_waktu'])) : '-') . "</td>
                    <td class='text-center'>" . htmlspecialchars($row['kode_klasifikasi']) . "</td>
                    <td class='text-center'>" . ($row['selisih'] > 0 ? htmlspecialchars($row['selisih']) . " tahun" : "-") . "</td>
                    <td class='text-center'>" . $usia . "</td>
                    <td class='text-center'>" . htmlspecialchars($row['status']) . "</td>
                    
                    <td class='text-center'>" . htmlspecialchars($row['lokasi_penyimpanan']) . "</td>
                    <td class='text-center'>" . htmlspecialchars($row['keterangan']) . "</td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='9' style='text-align:center;'>Tidak ada data</td></tr>";
        }
        ?>
    </tbody>
</table>
<div class="watermark-tengah">
    <img src="assets/logo/logo.png" alt="Logo SIKEDIP">
    <p>SIKEDIP</p>
    <p>Sistem Informasi Kearsipan Dokumen Pendidikan</p>
</div>


<!-- Area TTD -->
 <div class="ttd-section">
    <table class="table table-borderless" style="border: 0px !important;...">
        <tbody style="border: 0px !important;...">
            <tr class="text-center" style="height: 10px;">
                <td style="width:50px !important;" class="text-center"></td>
                <td style="width:50px !important;"></td>
                <td style="width:50px !important;" class="text-center">Palu, <?= strftime('%e %B %Y') ?></td>
            </tr>
            <tr class="text-center" style="height: 1px;">
                <td class="text-center"></td>
                <td></td>
                <td class="text-center" >Mengetahui,</td>
            </tr>
            <tr class="text-center" style="height: 10px;">
                <td class="text-center"></td>
                <td></td>
                <td class="text-center" style="line-height:0.1; padding:0;">KEPALA DINAS PENDIDIKAN</td>
            </tr>
            <tr class="text-center" style="height: 0px;">
                <td class="text-center" style="line-height:0.1; padding:0;">ARSIPARIS</td>
                <td></td>
                <td class="text-center" style="line-height:0.1; padding:0;">PROVINSI SULAWESI TENGAH</td>
            </tr>
            <tr class="text-center" style="height: 250px;">
                <td></td>
                <td></td>
            </tr>
            <tr class="text-center">
                <td class="text-center"> <strong><u>LILIS HILDAYANTI, S.I.Kom.</u></strong></td>
                <td></td>
                <td class="text-center"><strong><u><?= htmlspecialchars($it['kepala']) ?></u></strong></td>
            </tr>
            <tr class="text-center">
                <td class="text-center" style="line-height:0.1; padding:0;"> <strong>Pranata Humas</strong></td>
                <td></td>
                <td class="text-center" style="line-height:0.1; padding:0;"><strong>Pembina Utama Muda</strong></td>
            </tr>
            <tr class="text-center">
                <td class="text-center" style="line-height:0.1; padding:0;"><strong>NIPPPK. 199005042023212030</strong></td>
                <td></td>
                <td class="text-center" style="line-height:0.1; padding:0;"><strong>NIP. 196707121990032013</strong></td>
            </tr>
        </tbody>
    </table>
 </div>

<div class="ttd-section">

    </div>


</div>

    <div class="page-wrapper" style="display:flex; flex-direction:column; min-height:100vh;">

<script>
    window.print();
</script>

<!-- JS -->
<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="assets/js/demo/datatables-demo.js"></script>
</body>
</html>