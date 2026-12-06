<?php
require_once 'config/koneksi.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali("index.php");
}

cek_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID prestasi tidak valid!", "danger");
    kembali("index.php");
}

$sql = "DELETE FROM tb_prestasi WHERE id_prestasi = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    set_pesan("Data prestasi siswa berhasil dihapus!");
} else {
    set_pesan("Gagal menghapus data prestasi!", "danger");
}

mysqli_stmt_close($stmt);
kembali("index.php");
?>
