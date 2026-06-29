<?php
require_once 'koneksi.php';

// Jika admin terdeteksi sudah aktif login, arahkan ke halaman dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Kredensial default admin Teras Discus (silakan sesuaikan di masa produksi)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = 'Administrator Teras Discus';
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Identitas atau kata sandi admin yang dimasukkan keliru!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Panel | Teras Discus</title>
    <link rel="shortcut icon" href="../asset/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(15, 44, 89, 0.08);
            background: #ffffff;
            width: 100%;
            max-width: 440px;
        }
        .btn-primary-blue {
            background-color: #0f2c59;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .btn-primary-blue:hover {
            background-color: #dfa11e;
            color: #000000;
        }
    </style>
</head>
<body>

    <div class="container p-3">
        <div class="login-card mx-auto p-4 p-md-5">
            <div class="text-center mb-4">
                <img src="../asset/Logo.png" alt="Logo" class="img-fluid mb-3" style="width:50%; height: 50%;" onerror="this.src='https://placehold.co/100x100'">
                <h4 class="fw-bold text-dark mb-1">Admin Panel Login</h4>
                <p class="text-muted small">Kelola Stok Database Teras Discus</p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center py-2 small" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="username" class="form-control bg-light" placeholder="Masukkan username admin" required autocomplete="off">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" class="form-control bg-light" placeholder="Masukkan kata sandi" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-blue w-100 py-3 fw-bold mb-3">
                    Buka Akses Sistem <i class="fa-solid fa-unlock-keyhole ms-1"></i>
                </button>
                <div class="text-center">
                    <a href="../index.php" class="text-decoration-none text-muted small"><i class="fa-solid fa-arrow-left-long me-2"></i>Kembali Ke Website Utama</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>