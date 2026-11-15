<?php
session_start();
if (!isset($_SESSION['user'])) {
    echo "<script language='javascript'>alert('Anda harus login terlebih dahulu!!!'); document.location.href='login.php';</script>";
    exit;
}

include 'config/db.php';
include 'template/header.php';

$statusFilter = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : '';
$keteranganFilter = isset($_GET['keterangan']) ? strtolower(trim($_GET['keterangan'])) : '';


// Cek level use
if ($_SESSION['level'] == "supervisor") {
    $query = "SELECT * FROM dokumen WHERE 1=1";

    if ($statusFilter != '') {
        $query .= " AND LOWER(TRIM(status))='$statusFilter'";
    }

    if ($keteranganFilter != '') {
        $query .= " AND LOWER(TRIM(keterangan))='$keteranganFilter'";
    }

    $query .= " ORDER BY kurun_waktu DESC";
    $sql = mysqli_query($conn, $query);

} else {
    $query = "SELECT * FROM dokumen WHERE status_distribusi='Sudah Didistribusikan'";

    if ($statusFilter != '') {
        $query .= " AND LOWER(TRIM(status))='$statusFilter'";
    }

    if ($keteranganFilter != '') {
        $query .= " AND LOWER(TRIM(keterangan))='$keteranganFilter'";
    }

    $query .= " ORDER BY kurun_waktu DESC";
    $sql = mysqli_query($conn, $query);
}

$statusLabels = [
    'aktif' => ['info', 'Aktif'],
    'inaktif' => ['warning', 'Inaktif'],
    'musnah' => ['danger', 'Musnah'],
    'permanent' => ['success', 'Permanent'],
    'dalam penilaian' => ['secondary', 'Dalam Penilaian']
];

$filterKey = $statusFilter ?: $keteranganFilter;

if (isset($statusLabels[$filterKey])) {
    $alertClass = $statusLabels[$filterKey][0];
    $statusName = $statusLabels[$filterKey][1];
    echo "<div class='alert alert-$alertClass'>
            Menampilkan semua dokumen <strong>$statusName</strong>
          </div>";
}

?>


            <!-- Divider -->
            <hr class="sidebar-divider my-0">

           <!-- Nav Item - Beranda -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Beranda</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                MENU UTAMA
            </div>

           <!-- Nav Item - Dokumen Collapse Menu -->
            <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'tentang.php'){echo 'active';} ?>">
    <a class="nav-link" href="suratmasuk.php" style="font-weight: normal;">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Registrasi</span>
    </a>
</li>
            <?php
                if($_SESSION['level']=='supervisor'){
            ?>
            <!-- Nav Item - laporan Collapse Menu -->   
            <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'tentang.php'){echo 'active';} ?>">
    <a class="nav-link" href="laporansm.php" style="font-weight: normal;">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Laporan</span>
    </a>
</li>
            <!-- Nav Item - pengaturan Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsepengaturan"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
                <div id="collapsepengaturan" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">List:</h6>
                        <a class="collapse-item" href="user.php">User</a>
                        <a class="collapse-item" href="klasifikasi.php">Kode Klasifikasi</a>
                        <a class="collapse-item" href="instansi.php">Instansi</a>
                        <a class="collapse-item" href="tipe_dokumen.php">Tipe Dokumen</a>
                    </div>
                </div>
            </li>
            <?php
                } else {}
            ?>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Lainnya
            </div>

            <!-- Nav Item - tentang -->
            <li class="nav-item">
                <a class="nav-link" href="tentang.php">
                    <i class="fas fa-fw fa-info-circle"></i>
                    <span>Tentang Aplikasi</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
            <!-- Topbar Navbar -->
            <ul class="navbar-nav ml-auto">
            <?php if ($_SESSION['level'] == 'User') { ?>
            <li class="nav-item dropdown no-arrow mx-1">
                <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-fw fa-envelope"></i>
                    <span class="badge badge-danger badge-counter" id="messageCounter"><?= $ceksqli > 0 ? $ceksqli : '0' ?></span>
                </a>
                <!-- Dropdown - Messages -->
                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="messagesDropdown">
                    <h6 class="dropdown-header">
                        Surat Masuk yang Didistribusikan
                    </h6>
                    <?php
                        if ($ceksqli > 0) {
                            // Menampilkan semua surat yang sudah didistribusikan
                            while ($rowm = mysqli_fetch_array($sqli)) {
                    ?>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="font-weight-bold">
                            <div class="text-truncate"><?= htmlspecialchars($rowm['isi_surat']) ?></div>
                            <div class="small text-gray-600"><?= htmlspecialchars($rowm['asal_surat']) ?> - <?= htmlspecialchars($rowm['no_suratmasuk']) ?></div>
                        </div>
                    </a>
                    <?php 
                            }
                        } else { 
                    ?>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="font-weight-bold text-center">
                            <div class="text-truncate">Tidak Ada Surat Masuk</div>
                        </div>
                    </a>
                    <?php 
                        } 
                    ?>
                    <!-- Tautan untuk Lihat Semua Surat Masuk -->
                    <a class="dropdown-item text-center small text-gray-500" href="lihatsemua.php">Lihat Semua Surat Masuk</a>
                </div>
            </li>
            <?php } ?>

            <div class="topbar-divider d-none d-sm-block"></div>


            <!-- JavaScript untuk menyembunyikan notifikasi setelah 1 menit dan menyimpan status -->
            <script>
                // Memeriksa apakah notifikasi sudah pernah diklik sebelumnya
                let isNotifikasiDiklik = localStorage.getItem('isNotifikasiDiklik') === 'true';
                let lastNotifiedCount = parseInt(localStorage.getItem('lastNotifiedCount')) || 0;

                // Fungsi AJAX untuk cek Dokumen baru
                function cekNotifikasiSurat() {
                    var userTujuan = <?= json_encode($_SESSION['id_user']); ?>;

                    // Kirim permintaan ke server untuk cek Dokumen baru
                    fetch('check_notifications.php?user_tujuan=' + userTujuan)
                        .then(response => response.json())
                        .then(data => {
                            const counter = document.getElementById('messageCounter');
                            if (data.status === 'success') {
                                if (data.jumlah > 0 && data.jumlah !== lastNotifiedCount) {
                                    // Reset "isNotifikasiDiklik" jika ada Dokumen baru
                                    isNotifikasiDiklik = false;
                                    localStorage.setItem('isNotifikasiDiklik', 'false');

                                    // Simpan jumlah Dokumen terbaru
                                    lastNotifiedCount = data.jumlah;
                                    localStorage.setItem('lastNotifiedCount', lastNotifiedCount);

                                    // Update badge dan tampilkan notifikasi
                                    counter.style.display = 'inline-block';
                                    counter.textContent = data.jumlah;

                                    tampilkanPesan('Ada ' + data.jumlah + ' surat baru!');
                                } else if (data.jumlah === lastNotifiedCount) {
                                    // Sembunyikan badge jika tidak ada perubahan jumlah surat
                                    counter.style.display = 'none';
                                }
                            } else {
                                console.error('Error:', data.message);
                            }
                        })
                        .catch(err => console.error('Gagal memuat notifikasi:', err));
                }

                // Fungsi untuk menampilkan pesan notifikasi
                function tampilkanPesan(pesan) {
                    if (isNotifikasiDiklik) {
                        // Jangan tampilkan pesan jika notifikasi sudah diklik
                        return;
                    }

                    // Periksa jika notifikasi sudah ada, hapus dulu agar tidak menumpuk
                    const existingNotif = document.getElementById('notificationContainer');
                    if (existingNotif) {
                        existingNotif.remove();
                    }

                    // Membuat elemen notifikasi
                    const notifDiv = document.createElement('div');
                    notifDiv.id = 'notificationContainer';
                    notifDiv.className = 'alert alert-info fixed-top text-center';
                    notifDiv.style.zIndex = '1050'; // Pastikan notifikasi berada di atas elemen lainnya
                    notifDiv.style.marginTop = '70px'; // Atur posisi sesuai navbar
                    notifDiv.innerHTML = pesan;

                    // Menambahkan notifikasi ke body
                    document.body.appendChild(notifDiv);

                    // Event listener untuk menghapus notifikasi saat ikon diklik
                    const iconNotifikasi = document.getElementById('messagesDropdown');
                    if (iconNotifikasi) {
                        iconNotifikasi.addEventListener('click', () => {
                            notifDiv.remove(); // Menghapus notifikasi saat ikon diklik
                            const counter = document.getElementById('messageCounter');
                            if (counter) {
                                counter.style.display = 'none'; // Sembunyikan badge jumlah pesan masuk
                            }
                            isNotifikasiDiklik = true; // Tandai bahwa notifikasi sudah diklik
                            localStorage.setItem('isNotifikasiDiklik', 'true'); // Simpan status di localStorage
                        });
                    }

                    // Sembunyikan pesan setelah 5 detik
                    setTimeout(() => {
                        notifDiv.remove();
                    }, 5000); // Waktu 5 detik
                }

                // Panggil cekNotifikasiSurat setiap 10 detik
                setInterval(cekNotifikasiSurat, 10000);

                // Panggil pertama kali
                cekNotifikasiSurat();
            </script>

                        <!-- Nav Item - User Information -->
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $_SESSION['user'] ?></span>
                                    <img class="img-profile rounded-circle" src="assets/img/undraw_profile.svg">
                                </a>
                                <!-- Dropdown - User Information -->
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="profil.php">
                                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Profil
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Keluar
                                    </a>
                                </div>
                            </li>

                            <!-- Add hover effect -->
                            <style>
                            .nav-link:hover {
                                background-color: rgba(0, 123, 255, 0.1);
                            }
                            </style>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-2 text-gray-800">Beranda</h1></h1>
                        
                    </div>
                    <p class="mb-4">
    Selamat datang <?= $_SESSION['user'] ?> anda login sebagai <?= $_SESSION['level'] ?>
</p>

<!-- Content Row -->
<div class="row justify-content-center">
    <!-- Dokumen Aktif -->
    <div class="col-lg-4 col-md-6 mb-3">
        <a href="suratmasuk.php?status=aktif" style="text-decoration:none;">
            <div class="card shadow h-100 py-3 text-center card-hover border-short-info">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-check-circle fa-3x text-info mb-2"></i>
                    <div class="text-xs font-weight-bold text-info text-uppercase mt-1">
                        Aktif
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Dokumen Inaktif -->
    <div class="col-lg-4 col-md-6 mb-3">
        <a href="suratmasuk.php?status=inaktif" style="text-decoration:none;">
            <div class="card shadow h-100 py-3 text-center card-hover border-short-danger">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-times-circle fa-3x text-danger mb-2"></i>
                    <div class="text-xs font-weight-bold text-danger text-uppercase mt-1">
                        Inaktif
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Dokumen Musnah -->
    <div class="col-lg-4 col-md-6 mb-3">
        <a href="suratmasuk.php?keterangan=Musnah" style="text-decoration:none;">
            <div class="card shadow h-100 py-3 text-center card-hover border-short-danger">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-skull fa-3x text-danger mb-2"></i>
                    <div class="text-xs font-weight-bold text-danger text-uppercase mt-1">
                        Musnah
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Dokumen Dalam Penilaian -->
    <div class="col-lg-4 col-md-6 mb-3">
        <a href="suratmasuk.php?keterangan=Dalam Penilaian" style="text-decoration:none;">
            <div class="card shadow h-100 py-3 text-center card-hover border-short-warning">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-eye fa-3x text-warning mb-2"></i>
                    <div class="text-xs font-weight-bold text-warning text-uppercase mt-1">
                        Dalam Penilaian
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Dokumen Permanen -->
    <div class="col-lg-4 col-md-6 mb-3">
        <a href="suratmasuk.php?keterangan=permanen" style="text-decoration:none;">
            <div class="card shadow h-100 py-3 text-center card-hover border-short-success">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-infinity fa-3x text-success mb-2"></i>
                    <div class="text-xs font-weight-bold text-success text-uppercase mt-1">
                        Permanen
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- File Dokumen -->
    <div class="col-lg-4 col-md-6 mb-3">
        <a href="fileku.php?hasfile=true" style="text-decoration:none;">
            <div class="card shadow h-100 py-3 text-center card-hover border-short-primary">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-search fa-3x text-primary mb-2"></i>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mt-1">
                        File Dokumen
                    </div>
                </div>
            </div>
        </a>
    </div>

<style>
.card-hover {
    transition: transform 0.2s ease-in-out;
    cursor: pointer;
}
.card-hover:hover {
    transform: scale(1.05);
}
.card {
    height: 100%;
}

.border-short-info::before,
.border-short-danger::before,
.border-short-success::before,
.border-short-warning::before,
.border-short-primary::before {
    content: "";
    position: absolute;
    top: 0;             /* di atas card */
    left: 0;
    width: 100%;        /* full lebar card */
    height: 4px;        /* tinggi garis */
    border-radius: 0.5rem 0.5rem 0 0; /* rounded di atas */
}

.border-short-info::before { background-color: #36b9cc; }
.border-short-danger::before { background-color: #36b9cc; }
.border-short-success::before { background-color: #36b9cc; }
.border-short-warning::before { background-color: #36b9cc; }
.border-short-primary::before { background-color: #36b9cc; }

.border-short-info,
.border-short-danger,
.border-short-success,
.border-short-warning,
.border-short-primary {
    position: relative; /* pastikan parent relative supaya ::before positioning benar */
}

</style>

                </div>
            </div>
            </div>
<?php 
    include 'template/footer.php';
?>