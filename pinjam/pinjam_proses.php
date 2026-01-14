<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

// VALIDASI CAPTCHA
if (!isset($_POST['kode_captcha']) || $_POST['kode_captcha'] != $_SESSION['captcha_code']) {
    echo "<script>
            alert('Gagal! Kode Captcha salah.');
            // Kembalikan ke form peminjaman
            window.location='pinjam_form.php?book_id=$book_id';
          </script>";
    exit;
}

$user_id = $_SESSION['id'];
$book_id = $_POST['book_id'];
$loan_date = $_POST['loan_date'];
$due_date = $_POST['due_date'];
$notes = mysqli_real_escape_string($conn, $_POST['notes']);

// VALIDASI TANGGAL
$start = new DateTime($loan_date);
$end = new DateTime($due_date);
$interval = $start->diff($end);

if ($interval->days > 7) {
    echo "<script>
            alert('Gagal! Batas waktu peminjaman maksimal 7 hari.');
            window.location='pinjam_form.php?book_id=$book_id';
          </script>";
    exit;
}

if ($due_date < $loan_date) {
    echo "<script>
            alert('Tanggal kembali tidak boleh lebih awal dari tanggal pinjam!');
            window.location='pinjam_form.php?book_id=$book_id';
          </script>";
    exit;
}

// CEK STOK BUKU LAGI
$stok_check = mysqli_query($conn, "SELECT stock_available FROM books WHERE id='$book_id'");
$book_data = mysqli_fetch_assoc($stok_check);

if ($book_data['stock_available'] > 0) {
    
    // KURANGI STOK BUKU
    $update_stok = "UPDATE books SET stock_available = stock_available - 1 WHERE id='$book_id'";
    mysqli_query($conn, $update_stok);

    $insert_query = "INSERT INTO loans (user_id, book_id, loan_date, due_date, status, notes) 
                     VALUES ('$user_id', '$book_id', '$loan_date', '$due_date', 'pending', '$notes')";
    
    if (mysqli_query($conn, $insert_query)) {
        echo "<script>
                alert('Berhasil meminjam buku!');
                window.location='../riwayat/riwayat.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "<script>
            alert('Maaf, stok buku habis saat Anda memproses peminjaman.');
            window.location='index.php';
          </script>";
}
?>