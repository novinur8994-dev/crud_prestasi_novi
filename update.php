<?php
require_once 'config/koneksi.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali("index.php");
}

cek_csrf();

$id         = filter_input(INPUT_POST, 'id_prestasi', FILTER_VALIDATE_INT);
$nama_siswa = trim($_POST['nama_siswa'] ?? '');
$kelas      = trim($_POST['kelas'] ?? '');
$prestasi   = trim($_POST['prestasi'] ?? '');
$tingkat    = trim($_POST['tingkat'] ?? '');
$tahun      = trim($_POST['tahun'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

if (!$id || $id < 1) {
    set_pesan("ID prestasi tidak valid!", "danger");
    kembali("index.php");
}

$valid_tingkat = ['Sekolah', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional'];

if ($nama_siswa === '' || $kelas === '' || $prestasi === '' || $tingkat === '' || $tahun === '') {
    $_SESSION['error_form'] = "Semua kolom bertanda (*) wajib diisi!";
    kembali("edit.php?id=" . $id);
}

if (!in_array($tingkat, $valid_tingkat, true)) {
    $_SESSION['error_form'] = "Tingkat kejuaraan tidak valid!";
    kembali("edit.php?id=" . $id);
}

if (!ctype_digit($tahun) || (int)$tahun < 2000 || (int)$tahun > (int)date('Y')) {
    $_SESSION['error_form'] = "Tahun prestasi tidak valid!";
    kembali("edit.php?id=" . $id);
}

$sql = "UPDATE tb_prestasi SET nama_siswa = ?, kelas = ?, prestasi = ?, tingkat = ?, tahun = ?, keterangan = ? WHERE id_prestasi = ?";
$stmt = mysqli_prepare($koneksi, $sql);
$tahun_int = (int)$tahun;
mysqli_stmt_bind_param($stmt, "ssssisi", $nama_siswa, $kelas, $prestasi, $tingkat, $tahun_int, $keterangan, $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    set_pesan("Data prestasi siswa berhasil diperbarui!");
    kembali("index.php");
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['error_form'] = "Gagal memperbarui data prestasi.";
    kembali("edit.php?id=" . $id);
}
?>
