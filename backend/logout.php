<?php
session_start();

// Hapus semua data session
$_SESSION = [];

// Hancurkan session
session_destroy();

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
        title: 'Logout Berhasil',
        text: 'Kamu akan diarahkan ke halaman utama...',
        icon: 'success',
        background: '#1c1c24',
        color: '#e0e0e0',
        confirmButtonColor: '#8a5cf5',
        iconColor: '#8a5cf5',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        allowOutsideClick: false,
        didOpen: () => {
            const content = Swal.getHtmlContainer();
            const timer = Swal.getTimerLeft();
        }
    }).then(() => {
        window.location.href = '../frontend/index.php?page=home';
    });
</script>
</body>
</html>
";
?>
