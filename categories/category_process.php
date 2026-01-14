<?php
require '../auth_check.php';
include '../config/koneksi.php';

if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    if ($id) mysqli_query($conn, "UPDATE categories SET name='$name' WHERE id='$id'");
    else mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    header("Location: categories.php");
} elseif ($_GET['act'] == 'delete') {
    mysqli_query($conn, "DELETE FROM categories WHERE id='$_GET[id]'");
    header("Location: categories.php");
}
?>