<?php
// Kode ini untuk mendeteksi halaman mana yang sedang dibuka
// agar bisa menandai link yang aktif
require_once 'auth.php';
require_once 'config.php';
 $current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <!-- Brand Section (Logo + Teks Admin) -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <!-- Path ke logo harus naik satu level karena berada di folder admin -->
            <img src="../assets/logosafesiaga.png" alt="SafeSiaga Logo" height="40" class="me-2">
            <!-- Teks "Admin" dengan background badge merah dan style yang lebih baik -->
            <span class="badge text-bg-danger fs-6">Admin</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbarNav" aria-controls="adminNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="adminNavbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'manage_bencana.php') ? 'active' : ''; ?>" href="manage_bencana.php">
                        <i class="bi bi-exclamation-triangle me-1"></i> Kelola Bencana
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'manage_banner.php') ? 'active' : ''; ?>" href="manage_banner.php">
                        <i class="bi bi-image me-1"></i> Kelola Banner
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'manage_ayo_peka.php') ? 'active' : ''; ?>" href="manage_ayo_peka.php">
                        <i class="bi bi-newspaper me-1"></i> Kelola Ayo Peka
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'manage_quotes.php') ? 'active' : ''; ?>" href="manage_quotes.php">
                        <i class="bi bi-chat-quote me-1"></i> Kelola Kata-kata
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'manage_saran.php') ? 'active' : ''; ?>" href="manage_saran.php">
                        <i class="bi bi-envelope me-1"></i> Kelola Saran
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'manage_quiz.php') ? 'active' : ''; ?>" href="manage_quiz.php">
                        <i class="bi bi-award me-1"></i> Data Kuis &amp; Sertifikat
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>