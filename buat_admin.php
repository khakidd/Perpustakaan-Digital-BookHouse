<?php
include 'config/koneksi.php';

$nama = "Administrator";
$email = "admin@perpus.com";
$password = password_hash("admin123", PASSWORD_DEFAULT); // Passwordnya: admin123
$role = "admin";
$no_hp = "08123456789";
$alamat = "Kantor Pusat";

// Cek dulu biar gak duplikat
$cek = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
if(mysqli_num_rows($cek) > 0){
    echo "User admin sudah ada!";
} else {
    $query = "INSERT INTO users (nama, email, password, role, no_hp, alamat) 
              VALUES ('$nama', '$email', '$password', '$role', '$no_hp', '$alamat')";
    
    if(mysqli_query($conn, $query)){
        echo "Berhasil membuat admin! <br>";
        echo "Email: admin@perpus.com <br>";
        echo "Pass: admin123 <br>";
        echo "<a href='login.php'>Login Disini</a>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>