<?php
// Memulai session untuk mengecek status login
session_start();

// Jika user sudah login, langsung alihkan ke halaman manage_bencana
if (isset($_SESSION['user_id'])) {
    header("Location: manage_bencana.php");
    exit();
}

// Proses login saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // --- VALIDASI LOGIN ---
    // Untuk proyek ini, kita gunakan validasi sederhana dengan username dan password yang sudah ditentukan.
    // PADA APLIKASI PRODUKSI, gunakan database dan password_hash() untuk keamanan yang lebih baik.
    $valid_username = 'stksampeksukses';
    $valid_password = 'admin';

    if ($username === $valid_username && $password === $valid_password) {
        // Jika username dan password benar, buat session
        $_SESSION['user_id'] = 1; // Nilai bisa apa saja, yang penting ada
        $_SESSION['username'] = $username;

        // Alihkan ke halaman admin yang diinginkan
        header("Location: manage_bencana.php");
        exit();
    } else {
        // Jika salah, set pesan error
        $error_message = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SafeSiaga</title>
    <!-- Favicon (SafeSiaga Shield Logo Mark) -->
    <link rel="icon" type="image/png" href="../assets/favicon.png?v=2">
    <link rel="shortcut icon" href="../favicon.ico?v=2" type="image/x-icon">
    <link rel="apple-touch-icon" href="../assets/favicon.png?v=2">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .login-card .card-body {
            padding: 2.5rem;
        }
        .login-logo {
            width: 120px;
            margin-bottom: 1.5rem;
        }
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        .btn-login {
            background-color: #dc3545;
            border-color: #dc3545;
            padding: 0.75rem;
        }
        .btn-login:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card">
            <div class="card-body text-center">
                <!-- Logo di atas card -->
                <img src="../assets/logosafesiaga.png" alt="SafeSiaga Logo" class="login-logo">
                
                <h3 class="card-title mb-4">Admin Login</h3>
                <p class="text-muted mb-4">Masuk ke Dashboard Admin</p>

                <!-- Notifikasi Error -->
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="post">
                    <div class="mb-3 text-start">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
                        </div>
                    </div>
                    <div class="mb-4 text-start">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>