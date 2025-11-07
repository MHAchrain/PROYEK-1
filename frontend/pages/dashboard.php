<?php
$nama = $_SESSION['nama'];
$email = $_SESSION['email'];
$nim_nisn = $_SESSION['nim_nisn'];
$institusi = $_SESSION['institusi'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="container">
        <section class="welcome-card">
            <div class="welcome-text">
                <h1>Selamat datang <span><?php echo htmlspecialchars($nama); ?></span></h1>
                <p>Semangat mengikuti IT-COMP 2026</p>
            </div>
            <div class="welcome-icon">
                <img src="./assets/piala.svg" alt="">
            </div>
        </section>

        <section class="user-info">
            <div class="info-header">
                <h2>Informasi Pengguna</h2>
                <button class="edit-btn">✏️ Edit</button>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <span class="label">Nama Lengkap</span>
                    <span class="value"><?php echo htmlspecialchars($nama); ?></span>
                </div>
                <div class="info-item">
                    <span class="label">NIM/NISN</span>
                    <span class="value"><?php echo htmlspecialchars($nim_nisn); ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Email</span>
                    <span class="value"><?php echo htmlspecialchars($email); ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Institusi</span>
                    <span class="value"><?php echo htmlspecialchars($institusi); ?></span>
                </div>
            </div>
        </section>
    </div>
</body>
</html>