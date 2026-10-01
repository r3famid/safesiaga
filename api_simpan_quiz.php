<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/admin/config.php';

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan. Gunakan POST.']);
    exit();
}

$inputRaw = file_get_contents('php://input');
$data = json_decode($inputRaw, true);

if (!$data || empty($data['nama'])) {
    echo json_encode(['success' => false, 'message' => 'Data kuis tidak lengkap atau nama peserta kosong.']);
    exit();
}

$nama = trim($data['nama']);
$no_ss = !empty($data['no_ss']) ? trim($data['no_ss']) : ('SS-2026-' . rand(1000, 9999));
$skor = isset($data['skor']) ? (int)$data['skor'] : 0;
$total_soal = isset($data['total_soal']) ? (int)$data['total_soal'] : 10;
$jumlah_benar = isset($data['jumlah_benar']) ? (int)$data['jumlah_benar'] : 0;
$jumlah_salah = isset($data['jumlah_salah']) ? (int)$data['jumlah_salah'] : ($total_soal - $jumlah_benar);
$status = ($skor > 80) ? 'Lulus' : 'Tidak Lulus';

// Format penamaan PDF: namauser_no.ss (misal: Mochammad_Yuma_Eka_SS-2026-4939.pdf)
$clean_name = preg_replace('/\s+/', '_', trim($nama));
$clean_name = preg_replace('/[^a-zA-Z0-9_\-]/', '', $clean_name);
$clean_no_ss = preg_replace('/\s+/', '_', trim($no_ss));
$clean_no_ss = preg_replace('/[^a-zA-Z0-9_\-]/', '', $clean_no_ss);
$pdf_filename = $clean_name . '_' . $clean_no_ss . '.pdf';

$soal_json = !empty($data['soal']) ? json_encode($data['soal'], JSON_UNESCAPED_UNICODE) : '[]';

$stmt = $conn->prepare("INSERT INTO `quiz_hasil` (nama_user, no_ss, skor, total_soal, jumlah_benar, jumlah_salah, status, soal_json, pdf_filename, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
if ($stmt) {
    $stmt->bind_param("ssiiiisss", $nama, $no_ss, $skor, $total_soal, $jumlah_benar, $jumlah_salah, $status, $soal_json, $pdf_filename);
    if ($stmt->execute()) {
        $insert_id = $conn->insert_id;
        echo json_encode([
            'success' => true,
            'id' => $insert_id,
            'nama_user' => $nama,
            'no_ss' => $no_ss,
            'skor' => $skor,
            'status' => $status,
            'pdf_filename' => $pdf_filename,
            'message' => 'Hasil kuis berhasil disimpan ke database SafeSiaga.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke database: ' . $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyiapkan query: ' . $conn->error]);
}
