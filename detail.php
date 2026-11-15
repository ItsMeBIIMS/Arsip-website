<?php
// Mulai session
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['user'])) {
    echo "<script language='javascript'>alert('Anda harus login terlebih dahulu!!!'); document.location.href='login.php';</script>";
    exit; // Hentikan eksekusi skrip setelah redirect
}

// Menghubungkan ke database
include 'config/db.php';

// Mengambil ID dari URL
$id = $_GET['id'] ?? null; // Menangani kasus jika 'id' tidak ada

// Mengambil data surat dari database
if ($id) {
    $sqlf = mysqli_query($conn, "SELECT * FROM dokumen WHERE id='$id'");
    $h = mysqli_fetch_assoc($sqlf);
    
    // Memeriksa apakah data ditemukan
    if (!$h) {
        echo "<p>Data surat tidak ditemukan.</p>";
        exit; // Keluar dari skrip jika data tidak ditemukan
    }
} else {
    echo "<p>ID surat tidak valid.</p>";
    exit; // Keluar dari skrip jika ID tidak valid
}

// Menampilkan file
$file_path = 'file/penyimpanan/' . $h['file_Surat'];
$file_extension = strtolower(pathinfo($h['file_Surat'], PATHINFO_EXTENSION));

// Memeriksa apakah file ada sebelum mencoba menampilkannya
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menampilkan File dokumen</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f8f9fa;
        }
        iframe {
            width: 100%;
            height: 90vh;
            border: none;
        }
        img {
            max-width: 100%;
            max-height: 90vh;
        }
    </style>
</head>
<body>
<?php
if (file_exists($file_path)) {
    if ($file_extension === 'pdf') {
        // Menampilkan PDF menggunakan iframe
        echo "<iframe src='" . htmlspecialchars($file_path) . "' type='application/pdf'></iframe>";
    } elseif (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
        // Menampilkan gambar
        echo "<img src='" . htmlspecialchars($file_path) . "' alt='Responsive image'>";
    } else {
        echo "<p>Format file tidak didukung untuk ditampilkan.</p>";
    }
} else {
    echo "<p>File tidak ditemukan. Silakan periksa kembali atau hubungi Supervisor.</p>";
}
?>
</body>
</html>