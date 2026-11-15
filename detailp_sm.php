<?php
    session_start();
    if(!isset($_SESSION['user'])) {
        echo "<script language='javascript'>alert('Anda harus login terlebih dahulu!!!'); document.location.href='login.php';</script>";
    } else {
    include 'config/db.php';
    include 'template/header.php';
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

            <!-- Nav Item - Dokumen Collapse Menu -->
            <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'detail_sm.php'){echo 'active';} ?>">
    <a class="nav-link" href="suratmasuk.php">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Registrasi</span>
    </a>
</li>

            <?php
                if($_SESSION['level']=='supervisor'){
            ?>
            <!-- Nav Item - laporan Collapse Menu -->
            <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'detailp_sm.php'){echo 'active';} ?>">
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
                        <a class="collapse-item" href="klasifikasi.php">Kode Klasifikasi
                        </a>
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
                                    <div class="small text-gray-600"><?= htmlspecialchars($rowm['asal_surat']) ?> - <?= htmlspecialchars($rowm['no_dokumen']) ?></div>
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

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <?php
                        $id = $_GET['id'];
                        $sqlsm = mysqli_query($conn, "SELECT * FROM dokumen WHERE id='$id'");
                        $t = mysqli_fetch_assoc($sqlsm);
                    ?>
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Detail Dokumen</h1>
                    </div>
                    <div class="card shadow mb-4">
                                <div class="card-body">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-6">
    <label for="" class="col-form-label">Nomor Dokumen</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['no_dokumen']) ?>">

    <label for="" class="col-form-label">Asal Dokumen</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['asal_dokumen']) ?>">

    <label for="" class="col-form-label">Lokasi Penyimpanan</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['lokasi_penyimpanan']) ?>">

    <label for="" class="col-form-label">Tanggal Dokumen</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['kurun_waktu']) ?>">

    <label for="" class="col-form-label">Kode Klasifikasi</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['kode_klasifikasi']) ?>">

    <label for="" class="col-form-label">Kurun Waktu</label>
    <input type="text" class="form-control bg-light border-1 small" readonly 
        value="<?= ($t['selisih'] > 0 ? htmlspecialchars($t['selisih']) . ' tahun' : '-') ?>">

    <label for="" class="col-form-label">Status</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['status']) ?>">
    
    <label for="" class="col-form-label">Keterangan</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['keterangan']) ?>">

    <label for="" class="col-form-label">Kondisi Nyata</label>
    <input type="text" class="form-control bg-light border-1 small" readonly value="<?= htmlspecialchars($t['kondisi']) ?>">
</div>

<div class="col-md-6">
    <label for="" class="col-form-label">File Dokumen</label><br>
    <?php
    if (empty($t['file_Surat']) || $t['file_Surat'] == 'TIDAK ADA FILE') {
        echo "<b>TIDAK ADA FILE</b>";
    } else {
        $file_path = "file/penyimpanan/{$t['file_Surat']}";
        
        if (!file_exists($file_path)) {
            echo "<b>File tidak ditemukan di server!</b>";
        } else {
            $file_extension = strtolower(pathinfo($t['file_Surat'], PATHINFO_EXTENSION));
            
            if ($file_extension == 'pdf') {
                echo "<iframe src='{$file_path}' type='application/pdf' width='100%' height='600px'></iframe>";
            } elseif (in_array($file_extension, ['jpg','jpeg','png','gif'])) {
                echo "<img src='{$file_path}' alt='{$t['file_Surat']}' width='100%' style='display:block;margin:0 auto;'>";
            } else {
                echo "<a href='{$file_path}' target='_blank'>Lihat/Download File</a>";
            }
        }
    }
    ?>
</div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <a href="laporansm.php" class="btn btn-primary btn-icon-split mb-4">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-arrow-left"></i>
                                        </span>
                                        <span class="text">Kembali</span>
                                    </a>
                                </div>
                            </div>

                </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
<?php }
    include 'template/footer.php';
?>