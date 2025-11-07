<?php
session_start();
include('./config.php');

if (isset($_POST['update'])) {
    $id_tim = $_POST['id_tim'];
    $nama_tim = $_POST['nama_tim'];

    mysqli_query($conn, "UPDATE tim SET nama_tim='$nama_tim' WHERE id_tim='$id_tim'");

    header("Location: ../frontend/team-detail.php?id_tim=$id_tim");
    exit;
}
?>
