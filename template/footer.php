            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Sistem Informasi Kearsipan Dokumen Pendidikan &copy;</a></span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

            <style>
                .sticky-footer {
                    position: relative; 
                    bottom: 0;
                    width: 100%; 
                    padding: 10px 0; 
                    background-color: #f8f9fa; 
                }

                .copyright {
                    color: #6c757d;
                }

                .copyright a {
                    color: #007bff;
                    text-decoration: none; 
                }

                .copyright a:hover {
                    text-decoration: underline; 
                }
            </style>


        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header" style="background-color: #c82333;">
                <h5 class="modal-title text-white" id="exampleModalLabel">
                    <i class="fas fa-sign-out-alt"></i> Yakin ingin Keluar?
                </h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0">Pilih "Keluar" untuk mengakhiri sesi masuk ini.</p>
                <p class="mt-2 text-muted"><small>Anda akan diminta untuk masuk lagi setelah keluar.</small></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <a class="btn btn-danger" href="keluar.php">Keluar</a>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-content {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }
    .modal-title .fas {
        margin-right: 8px; 
        font-size: 1.5rem; 
    }
    .modal-body p {
        margin-bottom: 0.5rem;
    }
</style>

    <!-- Modal Tambah Data User -->
<div class="modal fade" id="tambahuser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title text-white" id="exampleModalLabel">Tambah Data User</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="data/data_user.php?act=tambah" method="POST">
                    <div class="form-group">
                        <label for="username" class="col-form-label">Username</label>
                        <input type="text" name="username" id="username" placeholder="Username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password" class="col-form-label">Password</label>
                        <input type="password" name="password" id="password" placeholder="Password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="nama" class="col-form-label">Nama User</label>
                        <input type="text" name="nama" id="nama" placeholder="Nama User" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="level" class="col-form-label">Level</label>
                        <select name="level" id="level" class="form-control" required>
                            <option value="supervisor">Supervisor</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-primary" value="Tambah Data">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Modal Tambah Data Klasifikasi -->
<div class="modal fade" id="tambahkla" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title text-white" id="exampleModalLabel">Tambah Data Klasifikasi</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="data/data_klasifikasi.php?act=tambah" method="POST">
                    <div class="form-group">
                        <label for="kode" class="col-form-label">Kode Klasifikasi</label>
                        <input type="text" name="kode" id="kode" placeholder="Kode Klasifikasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="judul" class="col-form-label">Keterangan</label>
                        <input type="text" name="judul" id="judul" placeholder="Judul Klasifikasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="status" class="col-form-label">Status</label>
                        <input type="text" name="status" id="status" placeholder="Status Klasifikasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="sel" class="col-form-label">Retensi</label>
                        <input type="number" name="sel" id="sel" placeholder="Retensi" class="form-control" required>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-primary" value="Tambah Data">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Data Nama Dokumen -->
<div class="modal fade" id="tambahdcm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title text-white" id="exampleModalLabel">Tambah Nama Dokumen</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/Arsip Dinas Pendidikan Sulteng/data/data_dokumen.php?act=tambah" method="POST">
                    <div class="form-group">
                        <label for="name" class="col-form-label">Nama Dokumen</label>
                        <input type="text" name="name" id="name" placeholder="Nama Dokumen" class="form-control" required>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-primary" value="Tambah Data">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Data Tipe Dokumen -->
<div class="modal fade" id="tambahtcm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="tipedocumen">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title text-white" id="exampleModalLabel">Tambah Tipe Dokumen</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/Arsip Dinas Pendidikan Sulteng/data/data_tipe.php?act=tambah" method="POST">
                    <div class="form-group">
                        <label for="name" class="col-form-label">Tipe Dokumen</label>
                        <input type="text" name="tipe" id="tipe" placeholder="Tipe Dokumen" class="form-control" required>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-primary" value="Tambah Data">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Modal Tambah Data Dokumen -->
<div class="modal fade bd-example-modal-lg" id="tambahsm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content rounded shadow-lg">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title text-white" id="exampleModalLabel">Tambah Data</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="data/data_sm.php?act=tambah" method="POST" enctype="multipart/form-data">
                    <div class="container">
                        <div class="row">
    <!-- Kolom Kiri -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="nosk" class="col-form-label">Nomor Dokumen</label>
            <input type="text" name="nosk" id="nosk" placeholder="Nomor Dokumen" class="form-control" required>
        </div>
       <div class="form-group">
    <label for="nsm" class="col-form-label">Nama Dokumen</label>
    <input type="text" name="nsm" id="nsm" class="form-control" placeholder="Masukkan Nama Dokumen" required style="width: 100%;">
</div>
                    <div class="form-group">
                        <label for="kondisi" class="col-form-label">Kondisi Nyata</label>
                        <input type="text" name="kondisi" id="kondisi" placeholder="Isi - jika Mau Kosong" class="form-control">
                    </div>
<div class="form-group">
    <label for="tngkp" class="col-form-label">Tipe Dokumen</label>
    <select name="tngkp" id="tngkp" class="form-control" required style="width: 100%;">
        <option value="">-- Pilih Tipe Dokumen --</option>
        <?php 
        include 'config/db.php';
        $sql = mysqli_query($conn, "SELECT tipe_dokumen FROM tb_tipedokumen ORDER BY tipe_dokumen ASC");
        while ($row = mysqli_fetch_assoc($sql)) {
            echo "<option value='".$row['tipe_dokumen']."'>".$row['tipe_dokumen']."</option>";
        }
        ?>
    </select>
</div>
        <div class="form-group">
            <label for="kurun" class="col-form-label">Tanggal Dokumen</label>
            <input type="date" name="kurun" id="kurun" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="filesm" class="col-form-label">File Dokumen</label>
            <input type="file" name="filesm" id="filesm" class="form-control">
            <span class="text-danger">Format File: jpg, png, jpeg, pdf. Ukuran Maksimal (5Mb)</span>
        </div>
    </div>

   <!-- Kolom Kanan -->
<div class="col-md-6">
    <div class="form-group">
        <label for="tujuan" class="col-form-label">Lokasi Penyimpanan</label>
        <input type="text" name="tujuan" id="tujuan" placeholder="Lokasi Penyimpanan" class="form-control" required>
    </div>
   <div class="form-group">
    <label for="kla" class="col-form-label">Kode Klasifikasi</label>
    <select name="kla" id="kla" class="form-control" required style="width: 100%;">
        <option value="">-- Pilih atau ketik Kode Klasifikasi --</option>
        <?php 
        include 'config/db.php';
        $sql = mysqli_query($conn, "SELECT kode_klasifikasi, judul_klasifikasi, selisih 
                                    FROM tb_klasifikasi 
                                    ORDER BY kode_klasifikasi ASC");
        while ($row = mysqli_fetch_assoc($sql)) {
            echo "<option value='".$row['kode_klasifikasi']."' 
                    data-selisih='".$row['selisih']."'>"
                    .$row['kode_klasifikasi']." - ".$row['judul_klasifikasi'].
                 "</option>";
        }
        ?>
    </select>
</div>

<div class="form-group">
    <label for="sel" class="col-form-label">Retensi</label>
    <input type="number" id="sel" class="form-control" placeholder="Akan diisi otomatis" readonly>
    <input type="hidden" name="sel" id="sel_hidden">
</div>

    <div class="form-group">
        <label for="ket" class="col-form-label">Status Dokumen</label>
        <input type="text" id="ket" class="form-control" value="Akan diisi otomatis" readonly>
    </div>
    
    <div class="form-group">
        <label for="kets" class="col-form-label">Keterangan Dokumen</label>
        <select name="kets" id="kets" class="form-control" required>
            <option value="">-- Otomatis Terpilih --</option>
        </select>
    </div>
</div>

<!-- Script -->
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



    </div>
</div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-primary" value="Tambah Data">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-content {
        border: none;
        animation: slideIn 0.5s forwards; 
        border-radius: 10px; 
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); 
    }
    
    .modal-header {
        background-color: #003366; 
        color: #fff; 
        border-top-left-radius: .5rem;
        border-top-right-radius: .5rem;
        position: relative; 
    }

    .modal-header::after {
        content: '';
        display: block;
        height: 4px;
        background-color: #FFD700; 
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .modal-footer .btn {
        border-radius: 20px; 
        padding: 10px 20px; 
        font-weight: bold; 
        transition: background-color 0.3s, transform 0.3s;
    }

    .modal-footer .btn-secondary {
        background-color: #FFD700; 
        border: none; 
        color: #003366; 
    }

    .modal-footer .btn-secondary:hover {
        background-color: #FFC107; 
    }

    .modal-footer .btn-success {
        background-color: #FFD700; 
        border: none; 
        color: #003366; 
    }

    .modal-footer .btn-success:hover {
        background-color: #FFC107; 
        transform: translateY(-2px); 
    }

    .form-control {
        border-radius: 10px; 
        transition: border-color 0.3s;
        border: 1px solid #ced4da; 
    }

    .form-control:focus {
        border-color: #003366;
        box-shadow: 0 0 5px rgba(0, 51, 102, 0.5); 
    }

    .form-group label {
        font-weight: bold;
        color: #333;
    }

    .modal-body {
        background-color: #f8f9fa; 
        border-radius: 0 0 10px 10px;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-30%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>


<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>
<script src="assets/js/demo/datatables-demo.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    function initSelect2(selectElement, modalElement, placeholderText) {
        selectElement.select2({
            placeholder: placeholderText,
            allowClear: true,
            width: '100%',
            dropdownParent: modalElement,
            language: {
                noResults: function() { return "Yang Anda Maksud Tidak Ada 😅"; }
            }
        });

        modalElement.on('select2:open', function() {
            modalElement.find('.select2-search__field').focus();
        });
    }

    $('#tambahsm').on('shown.bs.modal', function() {
        var modal = $(this);
        initSelect2($('#kla'), modal, "-- Pilih atau ketik Kode Klasifikasi --");
        initSelect2($('#tngkp'), modal, "-- Pilih atau ketik tipe dokumen --");
    });

    $('select[id^="kla_"]').each(function() {
        var select = $(this);
        var modal = select.closest('.modal');
        initSelect2(select, modal, "-- Pilih atau ketik Kode Klasifikasi --");
    });

    $('input[type="file"]').on('change', function() {
        var file = this.files[0];
        if (file) {
            var allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            var ext = file.name.split('.').pop().toLowerCase();
            if (!allowed.includes(ext)) {
                alert('Format file tidak didukung!');
                $(this).val('');
            }
        }
    });

    $('#disposisi, #laporansm').DataTable({
        paging: false,
        lengthChange: false,
        searching: false,
        ordering: true,
        info: true,
        autoWidth: true
    });

    $('select[id^="kla"]').change(function() {
        var kode = $(this).val();
        var targetKets = $(this).closest('.modal').find('#kets');
        if (kode != '') {
            $.ajax({
                url: 'data/get_status.php',
                type: 'GET',
                data: { kode: kode },
                success: function(data) {
                    targetKets.html('<option value="'+data+'" selected>'+data+'</option>');
                }
            });
        } else {
            targetKets.html('<option value="">-- Pilih Status Dokumen--</option>');
        }
    });

});
</script>
<script>
        $('#laporansm').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": true
        })

$(document).ready(function() {
    $('#kla').change(function() {
        var kode = $(this).val(); 
        if (kode != '') {
            $.ajax({
                url: 'data/get_status.php', 
                type: 'GET',
                data: { kode: kode },
                success: function(data) {
                    $('#kets').html('<option value="'+data+'" selected>'+data+'</option>');
                }
            });
        } else {
            $('#kets').html('<option value="">-- Pilih Status Dokumen--</option>');
        }
    });


});
</script>
</body>
</html>