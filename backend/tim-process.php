<?php
session_start();
include('./config.php');

if (isset($_POST['submit'])) {
    $nama_tim = trim($_POST['nama_tim']);
    $kategori = trim($_POST['kategori']);
    $institusi = trim($_POST['institusi']);
    $pembina = trim($_POST['pembina']);
    $id_ketua = $_SESSION['id_peserta'];

    // 1️⃣ Cek apakah nama tim sudah digunakan
    $cek_nama = $conn->prepare("SELECT * FROM tim WHERE LOWER(nama_tim) = LOWER(?)");
    $cek_nama->bind_param("s", $nama_tim);
    $cek_nama->execute();
    $result_nama = $cek_nama->get_result();
    if ($result_nama->num_rows > 0) {
        echo "<script>alert('Nama tim sudah digunakan! Silakan gunakan nama lain.'); window.history.back();</script>";
        exit;
    }
    $cek_nama->close();

    // 2️⃣ Cek apakah ketua sudah tergabung di tim kategori lain
    $cek_ketua = $conn->prepare("
        SELECT t.kategori 
        FROM anggota a 
        JOIN tim t ON a.id_tim = t.id_tim 
        WHERE a.id_peserta = ?
    ");
    $cek_ketua->bind_param("i", $id_ketua);
    $cek_ketua->execute();
    $result_ketua = $cek_ketua->get_result();
    if ($result_ketua->num_rows > 0) {
        $data_ketua = $result_ketua->fetch_assoc();
        $kategori_lama = $data_ketua['kategori'];
        if ($kategori_lama !== $kategori) {
            echo "<script>alert('Kamu sudah terdaftar di kategori $kategori_lama. Tidak bisa ikut kategori lain!'); window.history.back();</script>";
            exit;
        } else {
            echo "<script>alert('Kamu sudah tergabung di tim pada kategori ini!'); window.history.back();</script>";
            exit;
        }
    }
    $cek_ketua->close();

    // 3️⃣ Buat tim baru
    $stmt = $conn->prepare("INSERT INTO tim (nama_tim, kategori, institusi, pembina) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama_tim, $kategori, $institusi, $pembina);
    $stmt->execute();
    $id_tim = $conn->insert_id;
    $stmt->close();

    // 4️⃣ Tambahkan ketua ke tabel anggota
    $stmt_ketua = $conn->prepare("INSERT INTO anggota (id_tim, id_peserta, peran) VALUES (?, ?, 'Ketua')");
    $stmt_ketua->bind_param("ii", $id_tim, $id_ketua);
    $stmt_ketua->execute();
    $stmt_ketua->close();

    // 5️⃣ Tambahkan anggota baru atau existing
    $anggota_data = [
        ['nama' => $_POST['anggota1_nama'], 'email' => $_POST['anggota1_email']],
        ['nama' => $_POST['anggota2_nama'], 'email' => $_POST['anggota2_email']]
    ];

    foreach ($anggota_data as $anggota) {
        $nama_anggota = trim($anggota['nama']);
        $email = trim($anggota['email']);

        if (!empty($email)) {
            // Cek peserta
            $q = $conn->prepare("SELECT id_peserta FROM peserta WHERE email=?");
            $q->bind_param("s", $email);
            $q->execute();
            $result = $q->get_result();

            if ($result->num_rows > 0) {
                $data = $result->fetch_assoc();
                $id_anggota = $data['id_peserta'];
            } else {
                // Buat peserta baru
                $stmt_new = $conn->prepare("INSERT INTO peserta (nama, email) VALUES (?, ?)");
                $stmt_new->bind_param("ss", $nama_anggota, $email);
                $stmt_new->execute();
                $id_anggota = $stmt_new->insert_id;
                $stmt_new->close();
            }

            // Cek apakah anggota sudah ikut di kategori lain
            $cek = $conn->prepare("
                SELECT t.kategori 
                FROM anggota a 
                JOIN tim t ON a.id_tim = t.id_tim 
                WHERE a.id_peserta = ?
            ");
            $cek->bind_param("i", $id_anggota);
            $cek->execute();
            $cek_result = $cek->get_result();

            if ($cek_result->num_rows == 0) {
                // Tambahkan anggota baru
                $insert_anggota = $conn->prepare("INSERT INTO anggota (id_tim, id_peserta, peran) VALUES (?, ?, 'Anggota')");
                $insert_anggota->bind_param("ii", $id_tim, $id_anggota);
                $insert_anggota->execute();
                $insert_anggota->close();
            } else {
                $data_cek = $cek_result->fetch_assoc();
                $kategori_lama = $data_cek['kategori'];
                if ($kategori_lama !== $kategori) {
                    echo "<script>alert('Anggota dengan email $email sudah terdaftar di kategori $kategori_lama! Tidak bisa ikut kategori lain.'); window.history.back();</script>";
                    exit;
                } else {
                    echo "<script>alert('Anggota dengan email $email sudah tergabung di tim kategori ini!'); window.history.back();</script>";
                    exit;
                }
            }
            $cek->close();
            $q->close();
        }
    }

    // 6️⃣ Redirect ke halaman detail tim
    header("Location: ../frontend/tim-detail.php?id_tim=$id_tim");
    exit;
}
?>
