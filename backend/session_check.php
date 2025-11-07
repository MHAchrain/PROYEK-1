<?php
session_start();
if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../frontend/login.html");
    exit;
}
?>
