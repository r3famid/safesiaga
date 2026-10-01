<?php
// kirim_saran.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'admin/config.php';

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    // Validasi input
    if (empty($nama) || empty($email) || empty($pesan) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?error=1#saran");
        exit();
    }

    // Simpan ke database dengan prepared statement
    $stmt = $conn->prepare("INSERT INTO saran (nama, email, pesan) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $email, $pesan);

    if ($stmt->execute()) {
        header("Location: index.php?submitted=1#saran");
        exit();
    } else {
        header("Location: index.php?error=1#saran");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}