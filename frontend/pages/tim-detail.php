<?php
session_start();
include('../backend/config.php');

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../backend/login.php");
    exit;
}

$id_tim = $_GET['id_tim'] ?? $_SESSION['id_tim'];

// Ambil info tim
$q_tim = mysqli_query($conn, "SELECT * FROM tim WHERE id_tim='$id_tim'");
$tim = mysqli_fetch_assoc($q_tim);

// Ambil anggota
$q_anggota = mysqli_query($conn, "
    SELECT p.nama, p.email, p.institusi, a.peran
    FROM anggota a
    JOIN peserta p ON a.id_peserta = p.id_peserta
    WHERE a.id_tim='$id_tim'
");
?>

<h2>Tim: <?= htmlspecialchars($tim['nama_tim']) ?></h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Institusi</th>
        <th>Peran</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($q_anggota)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['institusi']) ?></td>
            <td><?= htmlspecialchars($row['peran']) ?></td>
        </tr>
    <?php } ?>
</table>

<?php if ($_SESSION['peran'] == 'Ketua') { ?>
    <a href="tim-edit.php?id_tim=<?= $id_tim ?>">✏️ Edit Tim</a>
<?php } ?>
