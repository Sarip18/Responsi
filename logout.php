<?php
session_start();
session_unset();
session_destroy();
header("Location: Daftar_akun.php"); // Arahkan pengguna kembali ke halaman login setelah logout
exit();
?>
