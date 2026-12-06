<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_prestasi_siswa";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

// Escape output HTML
function e($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validasi CSRF token
function cek_csrf() {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Permintaan tidak valid (CSRF token mismatch)!");
    }
}

// Flash message
function set_pesan($pesan, $jenis = "success") {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['jenis_pesan'] = $jenis;
}

// Redirect helper
function kembali($halaman = "index.php") {
    header("Location: " . $halaman);
    exit;
}

// Cek status login
function cek_login() {
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        set_pesan("Silakan login terlebih dahulu!", "warning");
        kembali("login.php");
    }
}
?>
