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
           <!-- Nav Item - surat Collapse Menu -->
            <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'tentang.php'){echo 'active';} ?>">
    <a class="nav-link" href="suratmasuk.php" style="font-weight: normal;">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Registrasi</span>
    </a>
</li>
            <!-- Nav Item - laporan Collapse Menu -->   
            <li class="nav-item active <?php if(basename($_SERVER['PHP_SELF']) == 'tentang.php'){echo 'active';} ?>">
    <a class="nav-link" href="laporansm.php" style="font-weight: bold;">
        <i class="fas fa-fw fa-envelope"></i>
        <span>Laporan</span>
    </a>
</li>
            <?php
                if($_SESSION['level']=='supervisor'){
            ?>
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
                                    <div class="small text-gray-600"><?= htmlspecialchars($rowm['asal_surat']) ?> - <?= htmlspecialchars($rowm['no_suratmasuk']) ?></div>
                                </div>
                            </a>
                            <?php 
                                    }
                                } else { 
                            ?>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="font-weight-bold text-center">
                                    <div class="text-truncate">Tidak Ada Dokumen</div>
                                </div>
                            </a>
                            <?php 
                                } 
                            ?>
                            <!-- Tautan untuk Lihat Semua Surat Masuk -->
                            <a class="dropdown-item text-center small text-gray-500" href="lihatsemua.php">Lihat Semua Dokumen</a>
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

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Dokumen</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <form action="" method="POST">
                <div class="row mb-3">
                    <!-- Kode Klasifikasi -->
                    <div class="col-md-6">
                        <label class="col-form-label">Kode Klasifikasi</label>
                        <select name="kode_klasifikasi" class="form-control select2">
                            <option value="">-- Pilih Kode Klasifikasi --</option>
                            <?php 
                            $sql = mysqli_query($conn, "SELECT kode_klasifikasi, judul_klasifikasi FROM tb_klasifikasi ORDER BY kode_klasifikasi ASC");
                            while ($row = mysqli_fetch_assoc($sql)) {
                                echo "<option value='".$row['kode_klasifikasi']."'>".$row['kode_klasifikasi']." - ".$row['judul_klasifikasi']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="col-form-label">Status Dokumen</label>
                        <select name="status" class="form-control">
                            <option value="">-- Pilih Berdasarkan Status --</option>
                            <?php
                            $statusQ = mysqli_query($conn, "SELECT DISTINCT status FROM dokumen ORDER BY status ASC");
                            while($s = mysqli_fetch_assoc($statusQ)) {
                                $selected = (isset($_POST['status']) && $_POST['status'] == $s['status']) ? 'selected' : '';
                                echo "<option value='".$s['status']."' $selected>".$s['status']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Kondisi Nyata -->
                    <div class="col-md-6">
                        <label class="col-form-label">Kondisi Nyata</label>
                        <select name="kondisi" class="form-control">
                            <option value="">-- Pilih Berdasarkan Kondisi Nyata --</option>
                            <?php
                            $kondisiQ = mysqli_query($conn, "SELECT DISTINCT kondisi FROM dokumen ORDER BY kondisi ASC");
                            while ($s = mysqli_fetch_assoc($kondisiQ)) {
                                $selected = (isset($_POST['kondisi']) && $_POST['kondisi'] == $s['kondisi']) ? 'selected' : '';
                                echo "<option value='".$s['kondisi']."' $selected>".$s['kondisi']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Keterangan -->
                    <div class="col-md-6">
                        <label class="col-form-label">Keterangan Dokumen</label>
                        <select name="keterangan" class="form-control">
                            <option value="">-- Pilih Berdasarkan Keterangan --</option>
                            <?php
                            $kets = mysqli_query($conn, "SELECT DISTINCT keterangan FROM dokumen ORDER BY keterangan ASC");
                            while ($k = mysqli_fetch_assoc($kets)) {
                                $selected = (isset($_POST['keterangan']) && $_POST['keterangan'] == $k['keterangan']) ? 'selected' : '';
                                echo "<option value='".$k['keterangan']."' $selected>".$k['keterangan']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Retensi Dokumen -->
                    <div class="col-md-6">
                        <label class="col-form-label">Retensi Dokumen</label>
                        <select name="selisih" class="form-control">
                            <option value="">-- Pilih Berdasarkan Retensi --</option>
                            <?php
                            $selisihQ = mysqli_query($conn, "SELECT DISTINCT selisih FROM dokumen ORDER BY selisih ASC");
                            while ($s = mysqli_fetch_assoc($selisihQ)) {
                                $selected = (isset($_POST['selisih']) && $_POST['selisih'] == $s['selisih']) ? 'selected' : '';
                                echo "<option value='".$s['selisih']."' $selected>".$s['selisih']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <input type="submit" class="btn btn-primary" value="Lihat Data" name="lihat">
            </form>
        </div>

        <div class="card-body">
            <?php
            if (isset($_POST['lihat'])) {
                $kode_klasifikasi = $_POST['kode_klasifikasi'];
                $status           = $_POST['status'];
                $kets             = $_POST['keterangan'];
                $sel              = $_POST['selisih'];
                $kondisi          = $_POST['kondisi'];

                $conditions = [];
                $judul_filter = [];

                if (!empty($kode_klasifikasi)) $conditions[] = "kode_klasifikasi = '".mysqli_real_escape_string($conn,$kode_klasifikasi)."'";
                if (!empty($status)) $conditions[] = "status = '".mysqli_real_escape_string($conn,$status)."'";
                if (!empty($kets)) $conditions[] = "keterangan = '".mysqli_real_escape_string($conn,$kets)."'";
                if (!empty($sel)) $conditions[] = "selisih = '".mysqli_real_escape_string($conn,$sel)."'";
                if (!empty($kondisi)) $conditions[] = "kondisi = '".mysqli_real_escape_string($conn,$kondisi)."'";

                if (!empty($conditions)) {
                    $where = implode(' AND ', $conditions);
                    $sql = "SELECT * FROM dokumen WHERE $where ORDER BY id ASC";
                    $query = mysqli_query($conn, $sql) or die(mysqli_error($conn));

                    $cetakUrl = "cetaklpsm.php?" . http_build_query(array_filter([
                        'kode' => $kode_klasifikasi,
                        'status' => $status,
                        'keterangan' => $kets,
                        'selisih' => $sel,
                        'kondisi' => $kondisi
                    ]));

                    echo '<a class="btn btn-success mb-3" target="_blank" href="'.$cetakUrl.'">Cetak Laporan</a>';

                    echo '<div class="table-responsive"><table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Dokumen</th>
                                <th>Nama Dokumen</th>
                                <th>Tipe Dokumen</th>
                                <th>Kode Klasifikasi</th>
                                <th>Status Dokumen</th>
                                <th>Keterangan</th>
                                <th>Kondisi Nyata</th>
                                <th>Kurun Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>';

                    if(mysqli_num_rows($query) > 0) {
                        $no = 1;
                        while($row = mysqli_fetch_assoc($query)) {
                            $tanggalDokumen = new DateTime($row['kurun_waktu']);
                            $sekarang = new DateTime();
                            $diff = $tanggalDokumen->diff($sekarang);

                            if($diff->y > 0) $usia = $diff->y." tahun";
                            elseif($diff->m > 0) $usia = $diff->m." bulan";
                            else $usia = $diff->d." hari";

                            echo '<tr>
                                <td>'.$no++.'</td>
                                <td>'.htmlspecialchars($row['no_dokumen']).'</td>
                                <td>'.htmlspecialchars($row['namadokumen']).'</td>
                                <td>'.htmlspecialchars($row['asal_dokumen']).'</td>
                                <td>'.htmlspecialchars($row['kode_klasifikasi']).'</td>
                                <td>'.htmlspecialchars($row['status']).'</td>
                                <td>'.htmlspecialchars($row['keterangan']).'</td>
                                <td>'.htmlspecialchars($row['kondisi']).'</td>
                                <td>'.$usia.'</td>
                                <td>
                                    <a href="detailp_sm.php?id='.$row['id'].'" class="btn btn-primary btn-circle btn-sm"><i class="fas fa-eye"></i></a>
                                    <a href="#" class="btn-warning btn-circle btn-sm" data-toggle="modal" data-target="#editmm'.$row['id'].'"><i class="fas fa-edit fa-lg"></i></a>
                                </td>
                            </tr>';

                            // Modal per row
                            ?>
                            <div class="modal fade" id="editmm<?= $row['id'] ?>" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning text-white">
                                            <h5 class="modal-title">Edit Data Dokumen</h5>
                                            <button class="close" type="button" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
    <form action="data/data_sm.php?act=edit" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="filelama" value="<?= $row['file_Surat'] ?>">

        <div class="row">
            <!-- Kolom Kiri -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="nosk" class="col-form-label">Nomor Dokumen</label>
                    <input type="text" name="nosk" class="form-control" value="<?= htmlspecialchars($row['no_dokumen']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="nsm" class="col-form-label">Nama Dokumen</label>
                    <input type="text" name="nsm" class="form-control" value="<?= htmlspecialchars($row['namadokumen']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="kondisi" class="col-form-label">Kondisi Dokumen</label>
                    <input type="text" name="kondisi" class="form-control" value="<?= htmlspecialchars($row['kondisi']) ?>" required>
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
                    <input type="text" name="tujuan" class="form-control" value="<?= htmlspecialchars($row['lokasi_penyimpanan']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="kla_<?= $row['id'] ?>" class="col-form-label">Kode Klasifikasi</label>
                    <select name="kla" id="kla_<?= $row['id'] ?>" class="form-control" required>
                        <option value="">-- Pilih Kode Klasifikasi --</option>
                        <?php
                        $sqlKla = mysqli_query($conn, "SELECT kode_klasifikasi, judul_klasifikasi, selisih FROM tb_klasifikasi ORDER BY kode_klasifikasi ASC");
                        while ($rKla = mysqli_fetch_assoc($sqlKla)) {
                            $selected = ($rKla['kode_klasifikasi'] == $row['kode_klasifikasi']) ? 'selected' : '';
                            echo "<option value='".$rKla['kode_klasifikasi']."' data-selisih='".$rKla['selisih']."' $selected>"
                                . $rKla['kode_klasifikasi'] . " - " . $rKla['judul_klasifikasi'] .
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
                        <?php
                        $ketsQ = mysqli_query($conn, "SELECT DISTINCT keterangan FROM dokumen ORDER BY keterangan ASC");
                        while ($k = mysqli_fetch_assoc($ketsQ)) {
                            if ($k['keterangan'] != $row['keterangan']) {
                                echo "<option value='" . htmlspecialchars($k['keterangan']) . "'>" . htmlspecialchars($k['keterangan']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Simpan</button>
    </form>
</div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='10' class='text-center'>Tidak ada data ditemukan</td></tr>";
                    }

                    echo '</tbody></table></div>';
                } else {
                    echo "<div class='alert alert-info'>Silakan pilih filter terlebih dahulu.</div>";
                }
            }
            ?>
        </div>
    </div>
</div>
            <!-- End of Main Content -->
             
<!-- Include Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "-- Pilih Kode Klasifikasi --",
        allowClear: true
    });
});
</script>

<?php }
    include 'template/footer.php';
?>