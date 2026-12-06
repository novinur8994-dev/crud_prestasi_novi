<?php
require_once 'config/koneksi.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali("tambah.php");
}

cek_csrf();

$nama_siswa = trim($_POST['nama_siswa'] ?? '');
$kelas      = trim($_POST['kelas'] ?? '');
$prestasi   = trim($_POST['prestasi'] ?? '');
$tingkat    = trim($_POST['tingkat'] ?? '');
$tahun      = trim($_POST['tahun'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

$valid_tingkat = ['Sekolah', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional'];

// Validasi input
if ($nama_siswa === '' || $kelas === '' || $prestasi === '' || $tingkat === '' || $tahun === '') {
    $_SESSION['error_form'] = "Semua kolom bertanda (*) wajib diisi!";
    $_SESSION['old_input'] = $_POST;
    kembali("tambah.php");
}

if (!in_array($tingkat, $valid_tingkat, true)) {
    $_SESSION['error_form'] = "Tingkat kejuaraan tidak valid!";
    $_SESSION['old_input'] = $_POST;
    kembali("tambah.php");
}

if (!ctype_digit($tahun) || (int)$tahun < 2000 || (int)$tahun > (int)date('Y')) {
    $_SESSION['error_form'] = "Tahun prestasi tidak valid!";
    $_SESSION['old_input'] = $_POST;
    kembali("tambah.php");
}

$sql = "INSERT INTO tb_prestasi (nama_siswa, kelas, prestasi, tingkat, tahun, keterangan) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
$tahun_int = (int)$tahun;
mysqli_stmt_bind_param($stmt, "ssssis", $nama_siswa, $kelas, $prestasi, $tingkat, $tahun_int, $keterangan);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    set_pesan("Data prestasi siswa berhasil ditambahkan!");
    kembali("index.php");
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['error_form'] = "Gagal menyimpan data ke database.";
    $_SESSION['old_input'] = $_POST;
    kembali("tambah.php");
}
?>
