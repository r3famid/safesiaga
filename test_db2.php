<?php
require 'admin/config.php';
$conn->query("UPDATE banner SET gambar_url='uploads/1765540541_banjir bandang (buat banner) 1.jpg' WHERE id=1");
$conn->query("UPDATE banner SET gambar_url='uploads/1765540541_banjir bandang 1.jpeg' WHERE id=2");
$conn->query("UPDATE banner SET gambar_url='uploads/1765540541_Banjir Bandang 3.jpg' WHERE id=3");
$res = $conn->query('SELECT * FROM banner');
while($r = $res->fetch_assoc()) {
    echo $r['id'] . " | " . $r['gambar_url'] . "\n";
}
