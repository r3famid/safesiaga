<?php
require_once 'admin/config.php'; // Pastikan path ke file config.php benar

// Set header untuk respons JSON
header('Content-Type: application/json');

 $response = [
    'success' => false,
    'message' => ''
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];

    // Validasi sederhana
    if (empty($nama) || empty($pesan) || empty($email)) {
        $response['message'] = "Nama, email, dan pesan harus diisi.";
        echo json_encode($response);
        exit();
    }

    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = "Format email yang Anda masukkan tidak valid.";
        echo json_encode($response);
        exit();
    }

    $conn->begin_transaction();
    try {
        // Simpan data ke database
        $stmt = $conn->prepare("INSERT INTO saran (nama, email, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $pesan);
        $stmt->execute();
        
        $conn->commit();
        
        // Jika berhasil, atur respons sukses
        $response['success'] = true;
        $response['message'] = "Berhasil mengirim pesan. Terima kasih atas saran Anda!";

    } catch (Exception $e) {
        $conn->rollback();
        // Jika gagal, atur pesan error
        $response['message'] = "Maaf, terjadi kesalahan server. Silakan coba lagi.";
    }
}

// Kembalikan respons JSON
echo json_encode($response);
?>