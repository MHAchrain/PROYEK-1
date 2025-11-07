<?php
include('../backend/config.php');

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../backend/login.php");
    exit;
}

$id_peserta = $_SESSION['id_peserta'];
$nama = $_SESSION['nama'];
$email = $_SESSION['email'];

// Cegah peserta yang sudah punya tim
$cek = mysqli_query($conn, "SELECT * FROM anggota WHERE id_peserta='$id_peserta'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: tim.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Tim Anda - ITCOMP 2026</title>
    <link rel="stylesheet" href="../style.css"> <!-- kalau ada CSS utama -->
    <style>
        body {
            background-color: #0e0e18;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            max-width: 900px;
            margin: 60px auto;
            background-color: #2b2b36;
            padding: 30px 40px;
            border-radius: 12px;
        }
        h2 {
            font-size: 1.6rem;
            margin-bottom: 20px;
            color: #fff;
        }
        label {
            font-size: 0.95rem;
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        input, select {
            width: 100%;
            background-color: #1e1e29;
            color: #fff;
            border: 1px solid #444;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 0.95rem;
            margin-bottom: 18px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .section {
            margin-bottom: 35px;
        }
        .btn-submit {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #7e3ff2;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            padding: 12px 0;
            width: 100%;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-submit:hover {
            background-color: #9b63ff;
        }
        .tag {
            display: inline-block;
            background-color: #5c4bb5;
            color: #fff;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <section class="container">
        <h2>Form Pendaftaran Tim</h2>

        <form action="../backend/tim-process.php" method="POST">

            <div class="section grid-2">
                <div>
                    <label>Nama Tim *</label>
                    <input type="text" name="nama_tim" placeholder="Masukkan nama tim" required>
                </div>
                <div>
                    <label>Kategori Lomba *</label>
                    <select name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="web">Web Development</option>
                        <option value="ai">Artificial Intelligence</option>
                        <option value="iot">Internet of Things</option>
                    </select>
                </div>
            </div>

            <div class="section grid-2">
                <div>
                    <label>Asal Sekolah / Perguruan Tinggi *</label>
                    <input type="text" name="institusi" placeholder="Nama institusi" required>
                </div>
                <div>
                    <label>Nama Pembina / Dosen *</label>
                    <input type="text" name="pembina" placeholder="Nama Pembina / Dosen" required>
                </div>
            </div>

            <div class="section">
                <h3>Anggota Tim (1-3 Orang)</h3>

                <div style="margin-top: 15px;">
                    <div class="tag">Ketua Tim</div>
                    <div class="grid-2">
                        <div>
                            <label>Nama Lengkap</label>
                            <input type="text" value="<?= htmlspecialchars($nama) ?>" disabled>
                        </div>
                        <div>
                            <label>Email *</label>
                            <input type="email" value="<?= htmlspecialchars($email) ?>" disabled>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <div class="tag">Anggota</div>
                    <div class="grid-2">
                        <input type="text" name="anggota1_nama" placeholder="Nama Anggota">
                        <input type="email" name="anggota1_email" placeholder="Email Anggota">
                    </div>
                    <div class="grid-2">
                        <input type="text" name="anggota2_nama" placeholder="Nama Anggota">
                        <input type="email" name="anggota2_email" placeholder="Email Anggota">
                    </div>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-submit">Buat Tim</button>
        </form>
    </section>

</body>
</html>
