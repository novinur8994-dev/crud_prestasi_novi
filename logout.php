<?php
require_once 'config/koneksi.php';

session_unset();
session_destroy();

session_start();
set_pesan("Anda telah berhasil logout.", "info");
kembali("login.php");
?>
