<?php
require_once 'auth.php';
require_once 'config.php';

/* ================= FUNGSI UPLOAD ================= */
function uploadImageFile($key) {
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

$id = isset($_POST['bencana_id']) && !empty($_POST['bencana_id']) ? (int)$_POST['bencana_id'] : null;
$nama_bencana = trim($_POST['nama_bencana'] ?? '');
$slug = trim($_POST['slug'] ?? '');
if (empty($slug)) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama_bencana), '-'));
} else {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $slug), '-'));
}

$deskripsi_umum = trim($_POST['deskripsi_umum'] ?? '');
$deskripsi_ciri = trim($_POST['deskripsi_ciri'] ?? '');
$deskripsi_antisipasi = trim($_POST['deskripsi_antisipasi'] ?? '');
$deskripsi_evaluasi = trim($_POST['deskripsi_evaluasi'] ?? '');

if (empty($nama_bencana) || empty($deskripsi_umum)) {
    header("Location: manage_bencana.php?status=error&message=" . urlencode("Nama bencana dan deskripsi umum wajib diisi."));
    exit;
}

$conn->begin_transaction();

try {
    if ($id) {
        // === UPDATE MODE ===
        $stmt = $conn->prepare("UPDATE bencana SET nama_bencana=?, slug=?, deskripsi_umum=? WHERE id=?");
        $stmt->bind_param("sssi", $nama_bencana, $slug, $deskripsi_umum, $id);
        $stmt->execute();
        $bencana_id = $id;

        // Ciri
        $stmt_ciri = $conn->prepare("SELECT id FROM bencana_ciri WHERE id_bencana=?");
        $stmt_ciri->bind_param("i", $bencana_id);
        $stmt_ciri->execute();
        $res_c = $stmt_ciri->get_result()->fetch_assoc();
        if ($res_c) {
            $ciri_id = $res_c['id'];
            $stmt_u = $conn->prepare("UPDATE bencana_ciri SET deskripsi_ciri=? WHERE id=?");
            $stmt_u->bind_param("si", $deskripsi_ciri, $ciri_id);
            $stmt_u->execute();
        } else {
            $stmt_i = $conn->prepare("INSERT INTO bencana_ciri (id_bencana, deskripsi_ciri) VALUES (?, ?)");
            $stmt_i->bind_param("is", $bencana_id, $deskripsi_ciri);
            $stmt_i->execute();
            $ciri_id = $stmt_i->insert_id;
        }

        // Foto Ciri
        $new_foto_ciri = uploadImageFile('foto_ciri');
        $stmt_cf = $conn->prepare("SELECT id, foto_url FROM bencana_ciri_foto WHERE id_ciri=?");
        $stmt_cf->bind_param("i", $ciri_id);
        $stmt_cf->execute();
        $old_cf = $stmt_cf->get_result()->fetch_assoc();

        if ($new_foto_ciri) {
            if ($old_cf && !empty($old_cf['foto_url']) && strpos($old_cf['foto_url'], 'http') === false) {
                $f = dirname(__DIR__) . '/' . $old_cf['foto_url'];
                if (file_exists($f)) unlink($f);
            }
            if ($old_cf) {
                $stmt_up_cf = $conn->prepare("UPDATE bencana_ciri_foto SET foto_url=? WHERE id=?");
                $stmt_up_cf->bind_param("si", $new_foto_ciri, $old_cf['id']);
                $stmt_up_cf->execute();
            } else {
                $desc_cf = "Foto Ciri " . $nama_bencana;
                $stmt_in_cf = $conn->prepare("INSERT INTO bencana_ciri_foto (id_ciri, foto_url, deskripsi_foto) VALUES (?, ?, ?)");
                $stmt_in_cf->bind_param("iss", $ciri_id, $new_foto_ciri, $desc_cf);
                $stmt_in_cf->execute();
            }
        }

        // Antisipasi
        $new_foto_ant = uploadImageFile('foto_antisipasi');
        $stmt_ant = $conn->prepare("SELECT id, foto_url FROM bencana_antisipasi WHERE id_bencana=?");
        $stmt_ant->bind_param("i", $bencana_id);
        $stmt_ant->execute();
        $old_ant = $stmt_ant->get_result()->fetch_assoc();

        if ($old_ant) {
            if ($new_foto_ant) {
                if (!empty($old_ant['foto_url']) && strpos($old_ant['foto_url'], 'http') === false) {
                    $f = dirname(__DIR__) . '/' . $old_ant['foto_url'];
                    if (file_exists($f)) unlink($f);
                }
                $stmt_u_ant = $conn->prepare("UPDATE bencana_antisipasi SET deskripsi_antisipasi=?, foto_url=? WHERE id=?");
                $stmt_u_ant->bind_param("ssi", $deskripsi_antisipasi, $new_foto_ant, $old_ant['id']);
            } else {
                $stmt_u_ant = $conn->prepare("UPDATE bencana_antisipasi SET deskripsi_antisipasi=? WHERE id=?");
                $stmt_u_ant->bind_param("si", $deskripsi_antisipasi, $old_ant['id']);
            }
            $stmt_u_ant->execute();
        } else {
            $f_ant = $new_foto_ant ?: '';
            $stmt_i_ant = $conn->prepare("INSERT INTO bencana_antisipasi (id_bencana, deskripsi_antisipasi, foto_url) VALUES (?, ?, ?)");
            $stmt_i_ant->bind_param("iss", $bencana_id, $deskripsi_antisipasi, $f_ant);
            $stmt_i_ant->execute();
        }

        // Evaluasi
        $new_foto_eva = uploadImageFile('foto_evaluasi');
        $stmt_eva = $conn->prepare("SELECT id, foto_url FROM bencana_evaluasi WHERE id_bencana=?");
        $stmt_eva->bind_param("i", $bencana_id);
        $stmt_eva->execute();
        $old_eva = $stmt_eva->get_result()->fetch_assoc();

        if ($old_eva) {
            if ($new_foto_eva) {
                if (!empty($old_eva['foto_url']) && strpos($old_eva['foto_url'], 'http') === false) {
                    $f = dirname(__DIR__) . '/' . $old_eva['foto_url'];
                    if (file_exists($f)) unlink($f);
                }
                $stmt_u_eva = $conn->prepare("UPDATE bencana_evaluasi SET deskripsi_evaluasi=?, foto_url=? WHERE id=?");
                $stmt_u_eva->bind_param("ssi", $deskripsi_evaluasi, $new_foto_eva, $old_eva['id']);
            } else {
                $stmt_u_eva = $conn->prepare("UPDATE bencana_evaluasi SET deskripsi_evaluasi=? WHERE id=?");
                $stmt_u_eva->bind_param("si", $deskripsi_evaluasi, $old_eva['id']);
            }
            $stmt_u_eva->execute();
        } else {
            $f_eva = $new_foto_eva ?: '';
            $stmt_i_eva = $conn->prepare("INSERT INTO bencana_evaluasi (id_bencana, deskripsi_evaluasi, foto_url) VALUES (?, ?, ?)");
            $stmt_i_eva->bind_param("iss", $bencana_id, $deskripsi_evaluasi, $f_eva);
            $stmt_i_eva->execute();
        }

    } else {
        // === INSERT MODE ===
        $stmt = $conn->prepare("INSERT INTO bencana (nama_bencana, slug, deskripsi_umum) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama_bencana, $slug, $deskripsi_umum);
        $stmt->execute();
        $bencana_id = $stmt->insert_id;

        // Ciri
        $stmt_ciri = $conn->prepare("INSERT INTO bencana_ciri (id_bencana, deskripsi_ciri) VALUES (?, ?)");
        $stmt_ciri->bind_param("is", $bencana_id, $deskripsi_ciri);
        $stmt_ciri->execute();
        $ciri_id = $stmt_ciri->insert_id;

        // Foto Ciri
        $foto_ciri = uploadImageFile('foto_ciri');
        if (!$foto_ciri) {
            // Default sample image from uploads
            $files = glob(dirname(__DIR__) . "/uploads/*.{jpg,jpeg,png,webp}", GLOB_BRACE);
            $foto_ciri = count($files) > 0 ? 'uploads/' . basename($files[0]) : '';
        }
        $desc_cf = "Foto Ciri " . $nama_bencana;
        $stmt_cf = $conn->prepare("INSERT INTO bencana_ciri_foto (id_ciri, foto_url, deskripsi_foto) VALUES (?, ?, ?)");
        $stmt_cf->bind_param("iss", $ciri_id, $foto_ciri, $desc_cf);
        $stmt_cf->execute();

        // Antisipasi
        $foto_ant = uploadImageFile('foto_antisipasi');
        if (!$foto_ant) {
            $files = glob(dirname(__DIR__) . "/uploads/*.{jpg,jpeg,png,webp}", GLOB_BRACE);
            $foto_ant = count($files) > 1 ? 'uploads/' . basename($files[1]) : '';
        }
        $stmt_ant = $conn->prepare("INSERT INTO bencana_antisipasi (id_bencana, deskripsi_antisipasi, foto_url) VALUES (?, ?, ?)");
        $stmt_ant->bind_param("iss", $bencana_id, $deskripsi_antisipasi, $foto_ant);
        $stmt_ant->execute();

        // Evaluasi
        $foto_eva = uploadImageFile('foto_evaluasi');
        if (!$foto_eva) {
            $files = glob(dirname(__DIR__) . "/uploads/*.{jpg,jpeg,png,webp}", GLOB_BRACE);
            $foto_eva = count($files) > 2 ? 'uploads/' . basename($files[2]) : '';
        }
        $stmt_eva = $conn->prepare("INSERT INTO bencana_evaluasi (id_bencana, deskripsi_evaluasi, foto_url) VALUES (?, ?, ?)");
        $stmt_eva->bind_param("iss", $bencana_id, $deskripsi_evaluasi, $foto_eva);
        $stmt_eva->execute();
    }

    $conn->commit();
    header("Location: manage_bencana.php?status=success");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    header("Location: manage_bencana.php?status=error&message=" . urlencode($e->getMessage()));
    exit;
}