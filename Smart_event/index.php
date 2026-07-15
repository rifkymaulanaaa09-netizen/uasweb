<?php
session_start();

// Jika sudah login, masuk ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: admin/dashboard.php");
    exit;
}

// Jika belum login, masuk ke halaman login
header("Location: login.php");
exit;
?>