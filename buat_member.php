<?php
include 'config/koneksi.php';

$password_member = password_hash('member123', PASSWORD_DEFAULT);

$query = "INSERT INTO users (nama, email, password, role, no_hp, alamat) VALUES 
          ('Budi Member', 'budi@gmail.com', '$password_member', 'member', '08123456789', 'Yogyakarta')";

if (mysqli_query($conn, $query)) {
    echo "Data Member Berhasil Ditambahkan! <br>";
    echo "Email: budi@gmail.com | Pass: 123 <br>";
    echo "Email: siti@gmail.com | Pass: 123";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>