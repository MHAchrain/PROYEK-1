<?php
session_start(); // aktifkan session

// ambil parameter ?page=
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// --- Navbar ---
if ($page == 'dashboard' || $page == 'tim' || $page == 'kontak') {
    include 'navbar/navbar-dashboard.html'; // navbar dashboard
} elseif (isset($_SESSION['id_peserta'])) {
    include 'navbar/navbar-login.html'; // navbar kalau udah login
} else {
    include 'navbar/navbar-register.html'; // navbar default (belum login)
}

// --- Routing halaman utama ---
switch ($page) {
    case 'home':
        include 'pages/home.html';
        break;

    case 'comp':
        include 'pages/comp.html';
        break;

    case 'profile':
        include 'pages/profile.html';
        break;

    case 'dashboard':
        include 'pages/dashboard.php';
        break;

    case 'tim':
        include 'pages/tim.php';
        break;

    case 'kontak':
        include 'pages/kontak.html';
        break;

    default:
        include 'pages/home.html';
        break;
}

// --- Footer (khusus halaman publik aja) ---
if (!in_array($page, ['dashboard', 'tim', 'kontak'])) {
    include 'footer.html';
}
?>
<script src="./js/script.js"></script>
