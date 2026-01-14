<?php
session_start();
include 'config/koneksi.php';

// VALIDASI CAPTCHA
if (!isset($_POST['kode_captcha']) || $_POST['kode_captcha'] != $_SESSION['captcha_code']) {
    echo "<script>
            alert('Kode Captcha Salah! Silakan coba lagi.');
            window.location='login.php';
          </script>";
    exit;
}

$email = $_POST['email'];
$password_input = $_POST['password'];

$password_md5 = md5($password_input);

$email_safe = mysqli_real_escape_string($conn, $email);
$query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email_safe'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    if ($data['password'] == $password_md5) {

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['status'] = "login";

        echo "<script>alert('Login Berhasil!'); window.location='index.php';</script>";
        
    } else {
        header("Location: login.php?pesan=gagal");
    }
} else {
    header("Location: login.php?pesan=gagal");
}
?>