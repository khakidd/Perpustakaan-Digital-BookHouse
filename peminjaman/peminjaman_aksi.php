<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$id_loan = $_GET['id'];
$aksi = $_GET['aksi'];

$book_id = isset($_GET['book_id']) ? $_GET['book_id'] : 0;

if ($aksi == 'approve') {
    $query = "UPDATE loans SET status='borrowed' WHERE id='$id_loan'";
    mysqli_query($conn, $query);
    
    header("Location: peminjaman_list.php?pesan=approved");

} elseif ($aksi == 'reject') {
    $query_status = "UPDATE loans SET status='rejected' WHERE id='$id_loan'";
    mysqli_query($conn, $query_status);

    $query_stok = "UPDATE books SET stock_available = stock_available + 1 WHERE id='$book_id'";
    mysqli_query($conn, $query_stok);

    header("Location: peminjaman_list.php?pesan=rejected");
} elseif ($aksi == 'return') {    
    $tgl_kembali = date('Y-m-d');
    $query_status = "UPDATE loans SET status='returned', return_date='$tgl_kembali' WHERE id='$id_loan'";
    mysqli_query($conn, $query_status);

    $query_stok = "UPDATE books SET stock_available = stock_available + 1 WHERE id='$book_id'";
    mysqli_query($conn, $query_stok);

    header("Location: peminjaman_list.php?pesan=returned");
}

?>