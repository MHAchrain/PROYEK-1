<?php
session_start();
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM peserta WHERE email = '$email'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['id_peserta'] = $user['id_peserta'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['nim_nisn'] = $user['nim_nisn'];
    $_SESSION['institusi'] = $user['institusi'];

    echo "
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>
            body {
                background-color: #0e0e10;
                color: #fff;
                font-family: 'Poppins', sans-serif;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Login Berhasil 🎉',
                text: 'Selamat datang, " . addslashes($user['nama']) . "!',
                icon: 'success',
                confirmButtonText: 'Lanjutkan',
                background: '#1c1c24',
                color: '#e0e0e0',
                confirmButtonColor: '#8a5cf5',
                iconColor: '#8a5cf5',
                allowOutsideClick: false,
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            }).then(() => {
                window.location.href = '../frontend/index.php';
            });
        </script>
    </body>
    </html>
    ";
} else {
    echo "
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>
            body {
                background-color: #0e0e10;
                color: #fff;
                font-family: 'Poppins', sans-serif;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Login Gagal 😢',
                text: 'Email atau password salah!',
                icon: 'error',
                confirmButtonText: 'Coba Lagi',
                background: '#1c1c24',
                color: '#e0e0e0',
                confirmButtonColor: '#ff5c5c',
                iconColor: '#ff5c5c',
                allowOutsideClick: false,
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            }).then(() => {
                window.history.back();
            });
        </script>
    </body>
    </html>
    ";
}
?>
