<?php
    session_start();
    if(!isset($_SESSION['user'])) {
        echo "<script language='javascript'>alert('Anda harus login terlebih dahulu!!!'); document.location.href='login.php';</script>";
    } else {
        if($_SESSION['level']!=='supervisor'){
            echo "<script language='javascript'>document.location.href='login.php';</script>";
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

            <!-- Nav Item - Registrasi -->
<li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'suratmasuk.php'){echo 'active';} ?>">
    <a class="nav-link" href="suratmasuk.php" style="font-weight: normal;">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Registrasi</span>
    </a>
</li>

<!-- Nav Item - Laporan -->
<li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'laporansm.php'){echo 'active';} ?>">
    <a class="nav-link" href="laporansm.php" style="font-weight: normal;">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Laporan</span>
    </a>
</li>


            <!-- Nav Item - pengaturan Collapse Menu -->
            <li class="nav-item active">
                <a class="nav-link" href="#" data-toggle="collapse" data-target="#collapsepengaturan"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
                <div id="collapsepengaturan" class="collapse show" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">List:</h6>
                        <a class="collapse-item active" href="user.php">User</a>
                        <a class="collapse-item" href="klasifikasi.php">Kode Klasifikasi</a>
                        <a class="collapse-item" href="instansi.php">Instansi</a>
                        <a class="collapse-item" href="tipe_dokumen.php">Tipe Dokumen</a>
                    </div>
                </div>
            </li>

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
                            <!-- Counter - Messages -->
                            <?php
                                $user_tujuan = $_SESSION['id_user'];

                                // Mengambil semua surat yang sudah didistribusikan ke pengguna
                                $sqli = mysqli_query($conn, "SELECT * FROM tb_suratmasuk WHERE status_distribusi = '1' AND FIND_IN_SET('$user_tujuan', tujuan)");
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
                        <h1 class="h3 mb-0 text-gray-800">User</h1>
                    </div>

                   <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <a href="#" data-toggle="modal" data-target="#tambahuser" class="btn btn-primary" type="button">Tambah Data</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th class="text-center">Username</th>
                                            <th class="text-center">Password</th>
                                            <th class="text-center">Nama</th>
                                            <th class="text-center">Level</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = mysqli_query($conn, "SELECT * FROM tb_user");
                                            $no = 1;
                                            while ($row = mysqli_fetch_assoc($sql)) {
                                        ?>
                                            <tr>
                                                <td class="text-center"><?= $no++ ?></td>
                                                <td class="text-center"><?= $row['username'] ?></td>
                                                <td class="text-center"><?= $row['password'] ?></td>
                                                <td class="text-center"><?= $row['nama'] ?></td>
                                                <td class="text-center"><?= $row['level'] ?></td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center"> <!-- Flexbox untuk centering -->
                                                        <a href="#" class="btn btn-success btn-circle btn-sm custom-margin" data-toggle="modal" data-target="#edit<?= $row['id_user']; ?>">
                                                            <i class="fas fa-pencil-alt"></i>
                                                        </a>
                                                        <a href="#" class="btn btn-danger btn-circle btn-sm" data-toggle="modal" data-target="#hapus<?= $row['id_user']; ?>">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                    <style>
                                            .custom-margin {
                                                margin-right: 5px; /* Sesuaikan nilai sesuai kebutuhan */
                                            }
                                        </style>
                                                </td>
                                            </tr>
                                        <!-- hapus Modal-->
                                        <div class="modal fade" id="hapus<?php echo $row['id_user']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content rounded shadow-lg">
                                                <div class="modal-header" style="background-color: #C82333;">
                                                    <h5 class="modal-title text-white" id="exampleModalLabel">Yakin ingin Menghapus Data?</h5>
                                                    <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <p>Pilih "Hapus" untuk menghapus data user <strong><?= $row['nama'] ?></strong>.</p>
                                                </div>
                                                <div class="modal-footer justify-content-center">
                                                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                                                    <a href="data/data_user.php?act=hapus&id=<?php echo $row['id_user']; ?>" class="btn btn-danger" style="background-color: #C82333; border-color: #C82333;">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="edit<?php echo $row['id_user']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content rounded shadow-lg">
                                                    <div class="modal-header" style="background-color: #003366;">
                                                        <h5 class="modal-title text-white" id="exampleModalLabel">Edit Data User</h5>
                                                        <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <?php
                                                            $id = $row['id_user'];
                                                            $sqledit = mysqli_query($conn, "SELECT * FROM tb_user WHERE id_user='$id'");
                                                            while ($rowe = mysqli_fetch_assoc($sqledit)) {
                                                        ?>
                                                        <form action="data/data_user.php?act=edit" method="POST">
                                                            <div class="form-group">
                                                                <label for="username" class="col-form-label">Username</label>
                                                                <input type="text" name="username" id="username" placeholder="Username" class="form-control bg-light border-input" value="<?= $rowe['username'] ?>" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="password" class="col-form-label">Password</label>
                                                                <input type="text" name="password" id="password" placeholder="Password" class="form-control bg-light border-input" value="<?= $rowe['password'] ?>" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="nama" class="col-form-label">Nama User</label>
                                                                <input type="text" name="nama" id="nama" placeholder="Nama User" class="form-control bg-light border-input" value="<?= $rowe['nama'] ?>" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="level" class="col-form-label">Level</label>
                                                                <select name="level" id="level" class="form-control bg-light border-input">
                                                                    <option hidden value="<?= $rowe['level'] ?>"><?= $rowe['level'] ?></option>
                                                                    <option value="supervisor">Supervisor</option>
                                                                </select>
                                                            </div>
                                                            <input type="hidden" name="id" value="<?= $rowe['id_user'] ?>">    
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                                                        <input type="submit" class="btn btn-primary" value="Edit Data">
                                                    </div>
                                                    </form>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>

                                        <style>
                                            /* CSS untuk mengubah border input */
                                            .border-input {
                                                border: 1px solid rgba(128, 128, 128, 0.5); /* Warna abu-abu dengan transparansi 50% */
                                            }

                                            /* Menambahkan efek bayangan pada modal */
                                            .modal-content {
                                                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
                                            }

                                            /* Penataan pada modal */
                                            .modal-header {
                                                border-bottom: none; /* Menghapus garis bawah */
                                            }

                                            .modal-body {
                                                padding: 2rem; /* Menambah padding untuk body modal */
                                            }

                                            .form-group label {
                                                font-weight: bold; /* Menebalkan label input */
                                            }
                                        </style>

                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
<?php }}
    include 'template/footer.php';
?>