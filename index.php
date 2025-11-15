<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['id_user']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'kepala') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: nasabah/dashboard.php");
    }
    exit();
}

// Jika belum login, redirect ke login
header("Location: login.php");
exit();
?>