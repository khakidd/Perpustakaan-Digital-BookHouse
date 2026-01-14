<?php
require '../auth_check.php';
include '../config/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $q_img = mysqli_query($conn, "SELECT cover_image FROM books WHERE id='$id'");
    $row = mysqli_fetch_assoc($q_img);
    
    $query = "DELETE FROM books WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        if ($row && !empty($row['cover_image'])) {
            $path_to_file = 'uploads/' . $row['cover_image'];
            if (file_exists($path_to_file)) {
                unlink($path_to_file);
            }
        }

        echo "<script>alert('Data berhasil dihapus!'); window.location='../index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>