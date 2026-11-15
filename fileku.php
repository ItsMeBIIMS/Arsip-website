<?php
session_start();
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); document.location.href='login.php';</script>";
    exit();
}

include 'config/db.php';
include 'template/header.php';

$level = $_SESSION['level'];

// Tangkap input search
$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';

// Base query — hanya ambil dokumen yang punya file
if ($level == "supervisor") {
    $query = "SELECT * FROM dokumen 
              WHERE file_Surat IS NOT NULL 
              AND file_Surat <> '' 
              AND LOWER(TRIM(file_Surat)) <> 'tidak ada file'";
} else {
    $query = "SELECT * FROM dokumen 
              WHERE status_distribusi='Sudah Didistribusikan'
              AND file_Surat IS NOT NULL 
              AND file_Surat <> '' 
              AND LOWER(TRIM(file_Surat)) <> 'tidak ada file'";
}

if (!empty($search)) {
    $safeSearch = mysqli_real_escape_string($conn, $search);

    // Ubah format pencarian agar bisa tangkap berbagai bentuk input
    $query .= " AND (
        YEAR(kurun_waktu) LIKE '%$safeSearch%' 
        OR LOWER(MONTHNAME(kurun_waktu)) LIKE '%$safeSearch%' 
        OR CAST(MONTH(kurun_waktu) AS CHAR) LIKE '%$safeSearch%'
        OR DATE_FORMAT(kurun_waktu, '%Y-%m') LIKE '%$safeSearch%'
        OR DATE_FORMAT(kurun_waktu, '%d-%m-%Y') LIKE '%$safeSearch%'
    )";
}



$query .= " ORDER BY kurun_waktu DESC";
$sql = mysqli_query($conn, $query) or die("Query gagal: " . mysqli_error($conn));
?>
            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Beranda -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Beranda</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                MENU UTAMA
            </div>

            <!-- Nav Item - Surat Masuk -->
<li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'suratmasuk.php'){echo 'active';} ?>">
    <a class="nav-link" href="suratmasuk.php">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Registrasi</span>
    </a>
</li>
            <?php
                if($_SESSION['level']=='supervisor'){
            ?>
            <!-- Nav Item - laporan Collapse Menu -->   
            <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'suratmasuk.php'){echo 'active';} ?>">
    <a class="nav-link" href="laporansm.php">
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
                            <!-- Counter - Messages -->
                            <?php
                                $user_tujuan = $_SESSION['id_user'];

                                // Mengambil semua surat yang sudah didistribusikan ke pengguna
                                $sqli = mysqli_query($conn, "SELECT * FROM dokumen WHERE status_distribusi = '1' AND FIND_IN_SET('$user_tujuan', tujuan)");
                                $ceksqli = mysqli_num_rows($sqli);
                            ?>
                            <span class="badge badge-danger badge-counter" id="messageCounter"><?= $ceksqli > 0 ? $ceksqli : '0' ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <div class="topbar-divider d-none d-sm-block"></div>


                    <!-- JavaScript untuk menyembunyikan notifikasi setelah 1 menit dan menyimpan status -->
                    <script>
                        // Memeriksa apakah notifikasi sudah pernah diklik sebelumnya
                        let isNotifikasiDiklik = localStorage.getItem('isNotifikasiDiklik') === 'true';
                        let lastNotifiedCount = parseInt(localStorage.getItem('lastNotifiedCount')) || 0;

                        // Fungsi AJAX untuk cek surat baru
                        function cekNotifikasiSurat() {
                            var userTujuan = <?= json_encode($_SESSION['id_user']); ?>;

                            // Kirim permintaan ke server untuk cek surat baru
                            fetch('check_notifications.php?user_tujuan=' + userTujuan)
                                .then(response => response.json())
                                .then(data => {
                                    const counter = document.getElementById('messageCounter');
                                    if (data.status === 'success') {
                                        if (data.jumlah > 0 && data.jumlah !== lastNotifiedCount) {
                                            // Reset "isNotifikasiDiklik" jika ada surat baru
                                            isNotifikasiDiklik = false;
                                            localStorage.setItem('isNotifikasiDiklik', 'false');

                                            // Simpan jumlah surat terbaru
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
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?=$_SESSION['user']?></span>
                                <img class="img-profile rounded-circle"
                                    src="assets/img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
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

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Daftar File</h1>
                    </div>
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <!-- Tambahkan wrapper untuk tabel responsif -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
    <tr>
        <th class="text-center">No</th>
        <th class="text-center">File</th>
        <th class="text-center">Aksi</th>
    </tr>
</thead>
<tbody>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($sql)) : ?>
    <tr>
        <td class="text-center"><?= $no++ ?></td>
        <td class="text-center">
            <?php if (!empty($row['file_Surat'])): ?>
                <a href="file/penyimpanan/<?= rawurlencode($row['file_Surat']) ?>" target="_blank">
                    <?= htmlspecialchars($row['file_Surat']) ?>
                </a>

            <?php else: ?>
                <span class="text-muted">Tidak ada file</span>
            <?php endif; ?>
        </td>
        <td class="text-center">
            <a href="detail_sm.php?id=<?= $row['id']; ?>" 
               class="btn btn-primary btn-circle btn-sm" title="Detail">
                <i class="fas fa-eye fa-lg"></i>
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</tbody>
                            <!-- Style untuk Badge -->
                            <style>
                            .badge-success {
                                background-color: #28a745;
                                color: white;
                                padding: 5px 10px;
                                border-radius: 5px;
                            }

                            .badge-warning {
                                background-color: #ffc107;
                                color: black;
                                padding: 5px 10px;
                                border-radius: 5px;
                            }
                            </style>

                                <script>
                                    function setDistribusiData(id) {
                                        // Set ID surat masuk di modal
                                        $('#id').val(id);
                                    }
                                </script>

                                <style>
                                    /* Menambahkan gaya untuk mengubah ukuran font dan menghilangkan bold */
                                    .modal-body label {
                                        font-weight: normal; /* Tidak bold */
                                        font-size: 16px; /* Ukuran font sedikit lebih besar */
                                    }
                                    .modal-body .form-check-label {
                                        font-weight: normal; /* Tidak bold */
                                        font-size: 16px; /* Ukuran font sedikit lebih besar */
                                    }
                                </style>
              </table>
            </div>
         </div>
    </div>
    
</div>

                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
<?php 
    include 'template/footer.php';
?>