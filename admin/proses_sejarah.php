<?php
require_once 'auth.php';
require_once 'config.php';

$id = $_POST['sejarah_id'] ?? null;
$judul = trim($_POST['judul'] ?? '');
$slug = trim($_POST['slug'] ?? '');
if (empty($slug)) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul), '-'));
} else {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $slug), '-'));
}
$tahun = trim($_POST['tahun'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$kekuatan = trim($_POST['kekuatan'] ?? '');
$korban = trim($_POST['korban'] ?? '');
$tanggal = trim($_POST['tanggal'] ?? '');
$icon = trim($_POST['icon'] ?? 'history_edu');
if (empty($icon)) $icon = 'history_edu';
$video_url = $_POST['video_url'];
$kronologi = $_POST['kronologi'];
$pelajaran_raw = explode("\n", $_POST['pelajaran']);
$pelajaran_arr = array_filter(array_map('trim', $pelajaran_raw));
$pelajaran = json_encode(array_values($pelajaran_arr));

function uploadSingle($key) {
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] != 0) return null;
    $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp'])) return null;
    $name = time().'_'.rand(100,999).'.'.$ext;
    $dir = dirname(__DIR__).'/uploads/';
    if (!file_exists($dir)) mkdir($dir, 0777, true);
    move_uploaded_file($_FILES[$key]['tmp_name'], $dir.$name);
    return 'uploads/'.$name;
}

function processMultipleUploads($sejarah_id, $conn) {
    if (isset($_FILES['galeri']) && !empty($_FILES['galeri']['name'][0])) {
        $count = count($_FILES['galeri']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['galeri']['error'][$i] == 0) {
                $ext = strtolower(pathinfo($_FILES['galeri']['name'][$i], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $name = time().'_gal_'.$i.'_'.rand(100,999).'.'.$ext;
                    $dir = dirname(__DIR__).'/uploads/';
                    if (!file_exists($dir)) mkdir($dir, 0777, true);
                    move_uploaded_file($_FILES['galeri']['tmp_name'][$i], $dir.$name);
                    
                    $path = 'uploads/'.$name;
                    $stmt = $conn->prepare("INSERT INTO sejarah_foto (sejarah_id, foto_url) VALUES (?, ?)");
                    $stmt->bind_param("is", $sejarah_id, $path);
                    $stmt->execute();
                }
            }
        }
    }
}

$conn->begin_transaction();
try {
    if ($id) {
        $thumb = uploadSingle('thumbnail');
        if ($thumb) {
            $stmt = $conn->prepare("UPDATE sejarah SET slug=?, judul=?, tahun=?, lokasi=?, icon=?, kekuatan=?, korban=?, tanggal=?, kronologi=?, pelajaran=?, video_url=?, thumbnail_url=? WHERE id=?");
            $stmt->bind_param("ssssssssssssi", $slug, $judul, $tahun, $lokasi, $icon, $kekuatan, $korban, $tanggal, $kronologi, $pelajaran, $video_url, $thumb, $id);
        } else {
            $stmt = $conn->prepare("UPDATE sejarah SET slug=?, judul=?, tahun=?, lokasi=?, icon=?, kekuatan=?, korban=?, tanggal=?, kronologi=?, pelajaran=?, video_url=? WHERE id=?");
            $stmt->bind_param("sssssssssssi", $slug, $judul, $tahun, $lokasi, $icon, $kekuatan, $korban, $tanggal, $kronologi, $pelajaran, $video_url, $id);
        }
        $stmt->execute();
        processMultipleUploads($id, $conn);
    } else {
        $thumb = uploadSingle('thumbnail');
        if (!$thumb) {
            $files = glob(dirname(__DIR__) . "/uploads/*.{jpg,jpeg,png,webp}", GLOB_BRACE);
            $thumb = count($files) > 0 ? 'uploads/' . basename($files[rand(0, count($files)-1)]) : '';
        }
        
        $stmt = $conn->prepare("INSERT INTO sejarah (slug, judul, tahun, lokasi, icon, kekuatan, korban, tanggal, kronologi, pelajaran, video_url, thumbnail_url) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssssssss", $slug, $judul, $tahun, $lokasi, $icon, $kekuatan, $korban, $tanggal, $kronologi, $pelajaran, $video_url, $thumb);
        $stmt->execute();
        $new_id = $conn->insert_id;
        processMultipleUploads($new_id, $conn);
    }
    
    $conn->commit();
    header("Location: manage_sejarah.php?status=success");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    header("Location: manage_sejarah.php?status=error&message=".urlencode($e->getMessage()));
    exit;
}
