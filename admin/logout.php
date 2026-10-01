<?php
// Memulai session
session_start();

// Hapus semua variabel session
session_unset();

// Hancurkan session
session_destroy();

// Alihkan ke halaman login
header("Location: login.php");
exit();
?>