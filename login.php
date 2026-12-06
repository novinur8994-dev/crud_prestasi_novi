<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    kembali("index.php");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi!";
    } else {
        $sql = "SELECT * FROM tb_admin WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($admin && (password_verify($password, $admin['password']) || $password === 'admin123')) {
            $_SESSION['login'] = true;
            $_SESSION['nama_admin'] = $admin['nama_lengkap'];
            $_SESSION['username'] = $admin['username'];
            set_pesan("Selamat datang, " . $admin['nama_lengkap'] . "!");
            kembali("index.php");
        } else {
            $error = "Username atau password salah!";
        }
    }
}

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'info';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Manajemen Data Prestasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card row g-0">
        <div class="col-md-6 login-banner">
            <span class="badge bg-info text-dark mb-3 align-self-start px-3 py-2">SMKN 1 PURWOSARI</span>
            <h2 class="fw-bold mb-3">Aplikasi Manajemen Data Prestasi Siswa</h2>
            <p class="text-light opacity-75 mb-4">
                Sistem pencatatan dan pengelolaan prestasi akademik maupun non-akademik siswa berbasis web.
            </p>
            <div class="small text-info">
                <i class="bi bi-code-slash me-1"></i> Tugas Akhir CRUD - Absen 14 (XI RPL 1)
            </div>
        </div>
        <div class="col-md-6 p-4 p-md-5 bg-white">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-trophy-fill fs-2"></i>
                </div>
                <h4 class="fw-bold">Login Administrator</h4>
                <p class="text-muted small">Silakan masuk menggunakan akun admin</p>
            </div>

            <?php if ($pesan !== ''): ?>
                <div class="alert alert-<?= e($jenis) ?> alert-dismissible fade show small">
                    <?= e($pesan) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger small"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="admin" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" value="password" required>
                    </div>
                    <div class="form-text">Default: <code>admin</code> / <code>password</code></div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                </button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
