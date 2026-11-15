<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');
register_shutdown_function(function(){
  $e = error_get_last();
  if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
    echo "<pre>FATAL: {$e['message']} in {$e['file']}:{$e['line']}</pre>";
  }
});

session_start();
require_once __DIR__ . '/config/db.php';

$query2 = mysqli_query($conn, "SELECT * FROM tb_instansi");
$it = mysqli_fetch_array($query2);
if(isset($_SESSION['user'])) {
    echo "<script lan               guage='javascript'>document.location.href='index.php';</script>";
} else { 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login Arsip Surat</title>

    <!-- Favicon -->
    <link href="assets/logo/<?= $it['logo'] ?>" rel="shortcut icon">
    <script src="https://kit.fontawesome.com/01784279a5.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        /* Tambahkan CSS di sini sesuai kebutuhan */
        body {
            background: url('assets/images/background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Nunito', sans-serif;
        }
        .card {
            border-radius: 20px;
            opacity: 0.95;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: scale(1.05);
        }
        h1 {
            font-size: 2rem; /* Ukuran font lebih besar */
        }
        img.logo {
            width: 120px; /* Ukuran logo lebih besar */
            height: auto;
            margin-bottom: 20px; /* Spasi di bawah logo */
            transition: transform 0.3s ease;
        }
        img.logo:hover {
            transform: scale(1.1); /* Efek zoom pada logo saat hover */
        }
    </style>

    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-5 col-lg-5 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5"> 
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-12 text-center mt-4">
                                <img src="assets/logo/<?= $it['logo'] ?>" alt="Logo" class="logo">
                            </div>
                            <div class="col-lg-12">
                                <div class="p-3">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">SIKEDIP</h1>
                                    </div>
                                    <form class="user" action="" method="POST">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user" id="exampleInputEmail" placeholder="Username" name="username" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Password" name="password" required>
                                        </div>
                                        <input type="submit" name="login" value="Login" class="btn btn-primary btn-user btn-block">
                                    </form>

                                    <?php
                                    if(isset($_POST['login'])){
                                        $username = isset($_POST['username']) ? $_POST['username'] : '';
                                        $password = isset($_POST['password']) ? $_POST['password'] : '';
                                        
                                        // Anti bypass admin
                                        $user = mysqli_real_escape_string($conn, $username);
                                        $pass = mysqli_real_escape_string($conn, $password);

                                        $login = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$user' AND password = '$pass'");
                                        $data = mysqli_fetch_array($login);
                                        $cek = mysqli_num_rows($login);
                                        $level = $data['level'];
                                        $user = $data['nama'];
                                        $id = $data['id_user'];

                                        if($cek > 0) {
                                            $_SESSION['level'] = $level;
                                            $_SESSION['user'] = $user;
                                            $_SESSION['id_user'] = $id;
                                            $_SESSION['login'] = true;
                                            echo "<script>
                                                    $(document).ready(function(){
                                                        $('#welcomeModal').modal('show');
                                                        setTimeout(function(){
                                                            window.location.href='index.php';
                                                        }, 1000); // Mengarahkan ke beranda setelah 3 detik
                                                    });
                                                  </script>";
                                        } else {
                                            echo "<script language='javascript'>alert('Username atau Password Salah'); document.location.href='login.php'; </script>";
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Modal untuk Selamat Datang -->
    <div class="modal fade" id="welcomeModal" tabindex="-1" role="dialog" aria-labelledby="welcomeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="welcomeModalLabel">Selamat Datang!</h5>
                </div>
                <div class="modal-body">
                    <p>Selamat datang, <?= $user ?>! Anda berhasil login</p>
                    <p>Sistem Informasi Kearsipan Dokumen Pendidikan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>
<?php
}
?>
