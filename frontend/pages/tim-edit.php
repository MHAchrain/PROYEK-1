<?php
session_start();
include('../backend/config.php');

if (!isset($_SESSION['id_peserta']) || $_SESSION['peran'] != 'Ketua') {
    header("Location: tim.php");
    exit;
}

$id_tim = $_GET['id_tim'] ?? $_SESSION['id_tim'];

$q_tim = mysqli_query($conn, "SELECT * FROM tim WHERE id_tim='$id_tim'");
$tim = mysqli_fetch_assoc($q_tim);
?>

<h2>Edit Tim</h2>

<form action="../backend/tim-update.php" method="POST">
    <input type="hidden" name="id_tim" value="<?= $tim['id_tim'] ?>">

    <label>Nama Tim</label>
    <input type="text" name="nama_tim" value="<?= htmlspecialchars($tim['nama_tim']) ?>" required>

    <button type="submit" name="update">Simpan Perubahan</button>
</form>
