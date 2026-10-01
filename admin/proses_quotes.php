<?php
require_once 'auth.php';
require_once 'config.php';

function uploadImage($input) {
    if (!isset($_FILES[$input]) || $_FILES[$input]['error'] != 0) return null;

    $ext = strtolower(pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (!in_array($ext, $allowed)) return null;

    $filename = time() . '_' . rand(1000,9999) . '.' . $ext;
    $path = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';

    if (!file_exists($path)) mkdir($path, 0777, true);

    move_uploaded_file($_FILES[$input]['tmp_name'], $path . $filename);

    return 'uploads/' . $filename;
}

$quote_id = $_POST['quote_id'] ?? null;
$text = $_POST['quote_text'];
$author = $_POST['quote_author'];

if ($quote_id) {
    $img = uploadImage('gambar');
    if ($img) {
        $stmt = $conn->prepare("UPDATE quotes SET quote_text=?, quote_author=?, gambar_url=? WHERE id=?");
        $stmt->bind_param("sssi", $text, $author, $img, $quote_id);
    } else {
        $stmt = $conn->prepare("UPDATE quotes SET quote_text=?, quote_author=? WHERE id=?");
        $stmt->bind_param("ssi", $text, $author, $quote_id);
    }
    $stmt->execute();
} else {
    $img = uploadImage('gambar');
    $stmt = $conn->prepare("INSERT INTO quotes (quote_text, quote_author, gambar_url) VALUES (?,?,?)");
    $stmt->bind_param("sss", $text, $author, $img);
    $stmt->execute();
}

header("Location: manage_quotes.php?status=success&message=Data berhasil disimpan");
exit;
