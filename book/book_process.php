<?php
require '../auth_check.php'; 
include '../config/koneksi.php';

if (isset($_POST['save'])) {

    // AMBIL & BERSIH DATA
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $isbn = mysqli_real_escape_string($conn, trim($_POST['isbn']));
    $desc = mysqli_real_escape_string($conn, trim($_POST['description']));
    $year = (int) $_POST['publish_year'];
    $total = (int) $_POST['stock_total'];
    $avail = (int) $_POST['stock_available'];
    $auth = $_POST['author_id'];
    $cat = $_POST['category_id'];
    $old_cover = $_POST['old_cover'];

    $errors = [];

    // VALIDASI
    if (empty($title)) $errors[] = "Judul buku tidak boleh kosong.";
    if (empty($auth)) $errors[] = "Penulis harus dipilih.";
    if (empty($cat)) $errors[] = "Kategori harus dipilih.";

    if (!empty($isbn)) {
        if (strlen($isbn) < 10 || strlen($isbn) > 13) {
            $errors[] = "ISBN harus terdiri dari 10 sampai 13 angka.";
        }
    }

    if ($total < 0) $errors[] = "Total stok tidak boleh minus.";
    if ($avail < 0) $errors[] = "Stok tersedia tidak boleh minus.";
    if ($avail > $total) {
        $errors[] = "Stok tersedia tidak boleh lebih besar dari total stok!";
    }

    $cover_image = $old_cover;
    if ($_FILES['cover_image']['error'] === 0) {
        $filename = $_FILES['cover_image']['name'];
        $filesize = $_FILES['cover_image']['size'];
        $tmp_name = $_FILES['cover_image']['tmp_name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        $valid_ext = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $valid_ext)) {
            $errors[] = "Format gambar harus JPG, JPEG, atau PNG.";
        }
        if ($filesize > 2000000) {
            $errors[] = "Ukuran gambar maksimal 2MB.";
        }

        if (empty($errors)) {
            $new_filename = uniqid() . '.' . $ext;
        }
    }

    // CEK ERROR
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
        
        header("Location: book_form.php" . ($id ? "?id=$id" : ""));
        exit;
    }

    if (isset($new_filename)) {
        move_uploaded_file($tmp_name, '../uploads/' . $new_filename);
        $cover_image = $new_filename;
        if ($old_cover && file_exists('../uploads/' . $old_cover)) {
            unlink('../uploads/' . $old_cover);
        }
    }

    if ($id) {
        $q = "UPDATE books SET 
              title='$title', isbn='$isbn', description='$desc', 
              publish_year='$year', stock_total='$total', stock_available='$avail', 
              author_id='$auth', category_id='$cat', cover_image='$cover_image' 
              WHERE id='$id'";
    } else {
        $q = "INSERT INTO books (title, isbn, description, publish_year, stock_total, stock_available, author_id, category_id, cover_image) 
              VALUES ('$title', '$isbn', '$desc', '$year', '$total', '$avail', '$auth', '$cat', '$cover_image')";
    }
    
    if(mysqli_query($conn, $q)) {
        unset($_SESSION['old_data']);
        header("Location: ../index.php"); 
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>