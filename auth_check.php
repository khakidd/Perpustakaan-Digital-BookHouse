<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek Session
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php?pesan=belum_login");
    exit;
}
?>