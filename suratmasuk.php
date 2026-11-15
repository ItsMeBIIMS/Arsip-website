<?php
session_start();
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); document.location.href='login.php';</script>";
    exit();
}

include 'config/db.php';
include 'template/header.php';

$level = $_SESSION['level'];

// Tangkap parameter dari URL
$statusFilter = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : '';
$keteranganFilter = isset($_GET['keterangan']) ? strtolower(trim($_GET['keterangan'])) : '';

// Base query
if ($level == "supervisor") {
    $query = "SELECT * FROM dokumen WHERE 1=1";
} else {
    $query = "SELECT * FROM dokumen WHERE status_distribusi='Sudah Didistribusikan'";
}

// Tambahkan filter dinamis
if (!empty($statusFilter)) {
    $query .= " AND LOWER(TRIM(status))='$statusFilter'";
} elseif (!empty($keteranganFilter)) {
    $query .= " AND LOWER(TRIM(keterangan))='$keteranganFilter'";
}

$query .= " ORDER BY kurun_waktu DESC";
$sql = mysqli_query($conn, $query) or die("Query gagal: " . mysqli_error($conn));

// Indikator alert
if ($statusFilter == 'aktif') {
    echo "<div class='alert alert-info'>Menampilkan semua dokumen <strong>Aktif</strong></div>";
} elseif ($statusFilter == 'inaktif') {
    echo "<div class='alert alert-warning'>Menampilkan semua dokumen <strong>Inaktif</strong></div>";
} elseif ($keteranganFilter == 'musnah') {
    echo "<div class='alert alert-danger'>Menampilkan semua dokumen dengan keterangan <strong>Musnah</strong></div>";
} elseif ($keteranganFilter == 'permanent') {
    echo "<div class='alert alert-success'>Menampilkan semua dokumen dengan keterangan <strong>Permanent</strong></div>";
} elseif ($keteranganFilter == 'dalam penilaian') {
    echo "<div class='alert alert-secondary'>Menampilkan semua dokumen dengan keterangan <strong>Dalam Penilaian</strong></div>";
}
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

            <!-- Nav Item - surat Collapse Menu -->
            <li class="nav-item active <?php if(basename($_SERVER['PHP_SELF']) == 'tentang.php'){echo 'active';} ?>">
    <a class="nav-link" href="suratmasuk.php" style="font-weight: bold;">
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
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Registrasi</h1>
                    </div>
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <?php if ($_SESSION['level'] == "supervisor") { ?>
                                        <a href="#" data-toggle="modal" data-target="#tambahsm" class="btn btn-primary" type="button">Tambah Data</a>
                                    <?php } ?>
                                </div>
                                <div class="card-body">
                                    <!-- Tambahkan wrapper untuk tabel responsif -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
    <tr>
        <th class="text-center">No</th>
        <th class="text-center">Nomor Dokumen</th>
        <th class="text-center">Tipe Dokumen</th>
        <th class="text-center">Nama Dokumen</th>
        <th class="text-center">Status Dokumen</th>
        <th class="text-center">Keterangan Dokumen</th>
        <th class="text-center">Kondisi Nyata</th>
        <th class="text-center">Kurun Waktu</th>
        <th class="text-center">Aksi</th>
    </tr>
</thead>
<tbody>
   <?php 
$no = 1; 
while ($row = mysqli_fetch_assoc($sql)) : 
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
?>

<tr>
    <td class="text-center"><?= $no++ ?></td>
    <td class="text-center"><?= htmlspecialchars($row['no_dokumen'], ENT_QUOTES, 'UTF-8') ?></td>
    <td class="text-center"><?= htmlspecialchars($row['asal_dokumen'], ENT_QUOTES, 'UTF-8') ?></td>
    <td class="text-center"><?= htmlspecialchars($row['namadokumen'], ENT_QUOTES, 'UTF-8') ?></td>
    <td class="text-center"><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
    <td class="text-center"><?= htmlspecialchars($row['keterangan'], ENT_QUOTES, 'UTF-8') ?></td>
    <td class="text-center"><?= htmlspecialchars($row['kondisi'], ENT_QUOTES, 'UTF-8') ?></td>
    <td class="text-center"><?= $usia ?></td>
</td>

    <td class="text-center">
        <a href="detail_sm.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-circle btn-sm" title="Detail">
            <i class="fas fa-eye fa-lg"></i>
        </a>
        <?php if ($_SESSION['level'] == "supervisor") : ?>
    <!-- Tombol Edit -->
        <a href="#" class="btn-warning btn-circle btn-sm" data-toggle="modal" data-target="#editsme<?= $row['id']; ?>" title="Edit">
        <i class="fas fa-edit fa-lg"></i>
    </a>
    <!-- Modal Edit Data Dokumen -->
<div class="modal fade bd-example-modal-lg" id="editsme<?= $row['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="exampleModalLabel">Edit Data Dokumen</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="data/data_sm.php?act=edit" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="filelama" value="<?= $row['file_Surat'] ?>">

                    <div class="container">
                        <div class="row">

                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nosk" class="col-form-label">Nomor Dokumen</label>
                                    <input type="text" name="nosk" class="form-control" value="<?= $row['no_dokumen'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="nsm" class="col-form-label">Nama Dokumen</label>
                                    <input type="text" name="nsm" class="form-control" value="<?= $row['namadokumen'] ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="kondisi" class="col-form-label">Kondisi Dokumen</label>
                                    <input type="text" name="kondisi" class="form-control" value="<?= $row['kondisi'] ?>" required>
                                </div>

                                <div class="form-group">
    <label for="tngkp" class="col-form-label">Tipe Dokumen</label>
    <select name="tngkp" class="form-control" required>
        <option value="">-- Pilih Tipe Dokumen --</option>
        <?php
        // Ambil data tipe dokumen dari database
        $sqlTipe = mysqli_query($conn, "SELECT tipe_dokumen FROM tb_tipedokumen ORDER BY tipe_dokumen ASC");
        while ($rowTipe = mysqli_fetch_assoc($sqlTipe)) {
            // Set selected jika sama dengan data yang ada
            $selected = ($rowTipe['tipe_dokumen'] == $row['asal_dokumen']) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($rowTipe['tipe_dokumen'], ENT_QUOTES, 'UTF-8') . "' $selected>" 
                 . htmlspecialchars($rowTipe['tipe_dokumen'], ENT_QUOTES, 'UTF-8') . "</option>";
        }
        ?>
    </select>
</div>

                                <div class="form-group">
                                    <label for="kurun" class="col-form-label">Tanggal Dokumen</label>
                                    <input type="date" name="kurun" class="form-control" value="<?= $row['kurun_waktu'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="filesm" class="col-form-label">File Dokumen (Opsional)</label>
                                    <input type="file" name="filesm" class="form-control">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengganti file.</small>
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tujuan" class="col-form-label">Lokasi Penyimpanan</label>
                                    <input type="text" name="tujuan" class="form-control" value="<?= $row['lokasi_penyimpanan'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="kla" class="col-form-label">Kode Klasifikasi</label>
                                    <select name="kla" id="kla_<?= $row['id'] ?>" class="form-control" required>
                                        <option value="">-- Pilih Kode Klasifikasi --</option>
                                        <?php
                                        $sqlKla = mysqli_query($conn, "SELECT kode_klasifikasi, judul_klasifikasi, selisih FROM tb_klasifikasi ORDER BY kode_klasifikasi ASC");
while ($rKla = mysqli_fetch_assoc($sqlKla)) {
    $selected = ($rKla['kode_klasifikasi'] == $row['kode_klasifikasi']) ? 'selected' : '';
    echo "<option value='".$rKla['kode_klasifikasi']."' data-selisih='".$rKla['selisih']."' $selected>"
        .$rKla['kode_klasifikasi']." - ".$rKla['judul_klasifikasi'].
        "</option>";
}
                                        ?>
                                    </select>
                                </div>
<div class="form-group">
    <label for="sel_<?= $row['id'] ?>">Retensi (tahun)</label>
    <input type="number" id="sel_<?= $row['id'] ?>" class="form-control" value="<?= $row['selisih'] ?>" data-manual="false" required>
    <input type="hidden" name="sel" id="sel_hidden_<?= $row['id'] ?>" value="<?= $row['selisih'] ?>">

    <small class="text-muted">Ubah nilai ini manual jika perlu.</small>
</div>
                                <div class="form-group">
                                    <label for="kets" class="col-form-label">Keterangan Dokumen</label>
                                    <select name="kets" id="kets" class="form-control" required>
                                        <option value="<?= htmlspecialchars($row['keterangan']) ?>" selected><?= htmlspecialchars($row['keterangan']) ?></option>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-warning text-white" value="Simpan Perubahan">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Tombol Hapus -->
    <a href="#" class="btn btn-danger btn-circle btn-sm" data-toggle="modal" data-target="#hapus<?= $row['id']; ?>" title="Hapus">
        <i class="fas fa-trash-alt fa-lg"></i>
    </a>
<?php endif; ?>

    </td>
</tr>

<!-- Modal Hapus per baris -->
<div class="modal fade" id="hapus<?= $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="hapusModalLabel<?= $row['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header" style="background-color: #C82333;">
                <h5 class="modal-title text-white" id="hapusModalLabel<?= $row['id']; ?>">Yakin ingin Menghapus Data?</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0">Pilih "Hapus" untuk menghapus data surat <strong><?= htmlspecialchars($row['no_dokumen']) ?></strong>.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <a href="data/data_sm.php?act=hapus&id=<?= $row['id']; ?>" class="btn btn-danger" style="background-color: #C82333; border-color: #C82333;">Hapus</a>
            </div>
        </div>
    </div>
</div>

<?php endwhile; ?>
</tbody>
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


                            <!-- Modal Hapus -->
                            <div class="modal fade" id="hapus<?= $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="hapusModalLabel<?= $row['id']; ?>" aria-hidden="true">
                                <div class="modal-dialog" role="documen">
                                    <div class="modal-content rounded shadow-lg">
                                        <div class="modal-header" style="background-color: #C82333;">
                                            <h5 class="modal-title text-white" id="hapusModalLabel<?= $row['id']; ?>">Yakin ingin Menghapus Data?</h5>
                                            <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <p class="mb-0">Pilih "Hapus" untuk menghapus data surat <?= htmlspecialchars($row['no_dokumen']) ?>.</p>
                                        </div>
                                        <div class="modal-footer justify-content-center">
                                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                                            <a href="data/data_sm.php?act=hapus&id=<?= $row['id']; ?>" class="btn btn-danger" style="background-color: #C82333; border-color: #C82333;">Hapus</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
<script>
document.getElementById('kla').addEventListener('change', function() {
    var opt = this.options[this.selectedIndex];
    var selisih = opt.getAttribute('data-selisih');

    document.getElementById('sel').value = selisih ? selisih : "";

     var opt = this.options[this.selectedIndex];
    var selisih = opt.getAttribute('data-selisih');

    if (selisih) {
        document.getElementById('sel').value = selisih + " tahun";
        document.getElementById('sel_hidden').value = selisih;
    } else {
        document.getElementById('sel').value = "";
        document.getElementById('sel').value = "";
    }
});
</script>
<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/select2/js/select2.min.js"></script>
<script src="assets/js/custom.js"></script>
<script>
$(document).ready(function() {
    $('select[id^="kla_"]').on('change', function() {
        var selisih = $(this).find(':selected').data('selisih');
        var id = $(this).attr('id').split('_')[1]; 
        var inputSel = $('#sel_' + id);
        var hiddenSel = $('#sel_hidden_' + id);
        if(inputSel.data('manual') === false) { 
            inputSel.val(selisih);
        }
        hiddenSel.val(selisih);
    });
    $('input[id^="sel_"]').on('input', function() {
        $(this).data('manual', true);
        var id = $(this).attr('id').split('_')[1]; 
        $('#sel_hidden_' + id).val($(this).val()); 
    });

});
</script>

    </div>
</div>

                                <script>
                                    function setDistribusiData(id) {
                                       
                                        $('#id').val(id);
                                    }
                                </script>

                                <style>
                                    .modal-body label {
                                        font-weight: normal; 
                                        font-size: 16px; 
                                    }
                                    .modal-body .form-check-label {
                                        font-weight: normal;
                                        font-size: 16px; 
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