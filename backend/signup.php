<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['name'];
    $email = $_POST['email'];
    $nim_nisn = $_POST['nim_nisn'];
    $institusi = $_POST['institusi'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm-password'];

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
    ";

    // ⚠️ Cek konfirmasi password dulu
    if ($password !== $confirm) {
        echo "
        <script>
        Swal.fire({
            title: 'Password Tidak Cocok ⚠️',
            text: 'Pastikan konfirmasi password sesuai!',
            icon: 'warning',
            background: '#1c1c24',
            color: '#e0e0e0',
            confirmButtonColor: '#ffb74d',
            iconColor: '#ffb74d',
            confirmButtonText: 'Kembali',
            allowOutsideClick: false
        }).then(() => {
            window.history.back();
        });
        </script>
        </body></html>";
        exit;
    }

    // 🔍 Cek apakah email, nama, atau NIM/NISN sudah terdaftar
    $cek = mysqli_query($conn, "SELECT * FROM peserta WHERE email='$email' OR nama='$nama' OR nim_nisn='$nim_nisn'");
    if (mysqli_num_rows($cek) > 0) {
        echo "
        <script>
        Swal.fire({
            title: 'Data Sudah Terdaftar!',
            text: 'Email, nama, atau NIM/NISN sudah digunakan. Gunakan data lain.',
            icon: 'error',
            background: '#1c1c24',
            color: '#e0e0e0',
            confirmButtonColor: '#ff5c5c',
            iconColor: '#ff5c5c',
            confirmButtonText: 'Kembali',
            allowOutsideClick: false
        }).then(() => {
            window.history.back();
        });
        </script>
        </body></html>";
        exit;
    }

    // 🔐 Simpan ke database
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO peserta (nama, email, password, status, nim_nisn, institusi) 
            VALUES ('$nama', '$email', '$hash', 'aktif', '$nim_nisn', '$institusi')";

    if (mysqli_query($conn, $sql)) {
        echo "
        <script>
        Swal.fire({
            title: 'Pendaftaran Berhasil',
            text: 'Akun kamu sudah dibuat, silakan login sekarang!',
            icon: 'success',
            background: '#1c1c24',
            color: '#e0e0e0',
            confirmButtonColor: '#8a5cf5',
            iconColor: '#8a5cf5',
            confirmButtonText: 'Login Sekarang',
            allowOutsideClick: false
        }).then(() => {
            window.location.href = '../frontend/login.html';
        });
        </script>
        </body></html>";
    } else {
        echo "
        <script>
        Swal.fire({
            title: 'Terjadi Kesalahan',
            text: 'Gagal menyimpan data ke database.',
            icon: 'error',
            background: '#1c1c24',
            color: '#e0e0e0',
            confirmButtonColor: '#ff5c5c',
            iconColor: '#ff5c5c',
            confirmButtonText: 'Coba Lagi',
            allowOutsideClick: false
        }).then(() => {
            window.history.back();
        });
        </script>
        </body></html>";
    }
}
?>
