<?php
include('../backend/config.php');

// pastikan user login
if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../backend/login.php");
    exit;
}

// logika cek tim
$id_peserta = $_SESSION['id_peserta'];
$query = "
    SELECT t.id_tim, t.nama_tim, a.peran
    FROM anggota a
    JOIN tim t ON a.id_tim = t.id_tim
    WHERE a.id_peserta = '$id_peserta'
";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $team = mysqli_fetch_assoc($result);
    $_SESSION['id_tim'] = $team['id_tim'];
    $_SESSION['peran'] = $team['peran'];
    include 'tim-detail.php'; // tampilkan halaman detail tim
} else {
    include 'tim-register.php'; // tampilkan form daftar tim
}
?>
