<?php
require_once 'auth.php';
require_once 'config.php';

/* ================= FUNGSI HELPER REINDEX URUTAN ================= */
function reindexBannerOrder($conn) {
    $res = $conn->query("SELECT id FROM banner ORDER BY urutan ASC, id ASC");
    $seq = 1;
    if ($res) {
        $stmt = $conn->prepare("UPDATE banner SET urutan=? WHERE id=?");
        while ($row = $res->fetch_assoc()) {
            $stmt->bind_param("ii", $seq, $row['id']);
            $stmt->execute();
            $seq++;
        }
    }
}

/* ================= FUNGSI UPLOAD ================= */
function uploadBannerImage($key) {
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] != 0) return null;

    $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) return null;

    $name = time() . '_' . rand(1000, 9999) . '.' . $ext;
    $dir  = dirname(__DIR__) . '/uploads/';

    if (!file_exists($dir)) mkdir($dir, 0777, true);

    if (move_uploaded_file($_FILES[$key]['tmp_name'], $dir . $name)) {
        return 'uploads/' . $name;
    }
    return null;
}

$id = isset($_POST['banner_id']) && !empty($_POST['banner_id']) ? (int)$_POST['banner_id'] : null;
$judul = trim($_POST['judul'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$urutan = isset($_POST['urutan']) ? max(1, (int)$_POST['urutan']) : 1;

if (empty($judul) || empty($deskripsi)) {
    header("Location: manage_banner.php?status=error&message=" . urlencode("Judul dan deskripsi tidak boleh kosong."));
    exit;
}

$conn->begin_transaction();

try {
    $uploaded_img = uploadBannerImage('gambar');

    if ($id) {
        // Mode Update
        // Dapatkan data lama untuk mengecek urutan lama dan gambar lama
        $stmt_old = $conn->prepare("SELECT gambar_url, urutan FROM banner WHERE id=?");
        $stmt_old->bind_param("i", $id);
        $stmt_old->execute();
        $old_row = $stmt_old->get_result()->fetch_assoc();

        if ($old_row) {
            $old_urutan = (int)$old_row['urutan'];
            if ($urutan != $old_urutan) {
                if ($urutan < $old_urutan) {
                    // Geser ke bawah item di antara urutan baru dan lama
                    $stmt_shift = $conn->prepare("UPDATE banner SET urutan = urutan + 1 WHERE urutan >= ? AND urutan < ? AND id != ?");
                    $stmt_shift->bind_param("iii", $urutan, $old_urutan, $id);
                    $stmt_shift->execute();
                } else {
                    // Geser ke atas item di antara urutan lama dan baru
                    $stmt_shift = $conn->prepare("UPDATE banner SET urutan = urutan - 1 WHERE urutan > ? AND urutan <= ? AND id != ?");
                    $stmt_shift->bind_param("iii", $old_urutan, $urutan, $id);
                    $stmt_shift->execute();
                }
            }

            if ($uploaded_img) {
                // Hapus gambar lama jika ada file lokal
                if (!empty($old_row['gambar_url']) && strpos($old_row['gambar_url'], 'http') === false) {
                    $old_file = dirname(__DIR__) . '/' . $old_row['gambar_url'];
                    if (file_exists($old_file)) unlink($old_file);
                }

                $stmt = $conn->prepare("UPDATE banner SET judul=?, deskripsi=?, urutan=?, gambar_url=? WHERE id=?");
                $stmt->bind_param("ssisi", $judul, $deskripsi, $urutan, $uploaded_img, $id);
            } else {
                $stmt = $conn->prepare("UPDATE banner SET judul=?, deskripsi=?, urutan=? WHERE id=?");
                $stmt->bind_param("ssii", $judul, $deskripsi, $urutan, $id);
            }
            $stmt->execute();
        }
    } else {
        // Mode Tambah Baru: Geser banner yang urutannya >= $urutan agar posisi terisi tidak bentrok
        $stmt_shift = $conn->prepare("UPDATE banner SET urutan = urutan + 1 WHERE urutan >= ?");
        $stmt_shift->bind_param("i", $urutan);
        $stmt_shift->execute();

        if (!$uploaded_img) {
            // Jika tidak ada gambar diupload, gunakan salah satu gambar di uploads jika ada
            $files = glob(dirname(__DIR__) . "/uploads/*.{jpg,jpeg,png,webp}", GLOB_BRACE);
            if (count($files) > 0) {
                $uploaded_img = 'uploads/' . basename($files[0]);
            } else {
                $uploaded_img = '';
            }
        }

        $stmt = $conn->prepare("INSERT INTO banner (judul, deskripsi, urutan, gambar_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $judul, $deskripsi, $urutan, $uploaded_img);
        $stmt->execute();
    }

    // Pastikan urutan selalu teratur 1, 2, 3, ... tanpa duplikasi atau gap
    reindexBannerOrder($conn);

    $conn->commit();
    header("Location: manage_banner.php?status=success");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    header("Location: manage_banner.php?status=error&message=" . urlencode($e->getMessage()));
    exit;
}