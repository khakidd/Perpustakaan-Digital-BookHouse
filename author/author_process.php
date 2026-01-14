<?php
require '../auth_check.php';

include '../config/koneksi.php';

if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $bio = $_POST['bio'];

    if ($id) {
        mysqli_query($conn, "UPDATE authors SET name='$name', bio='$bio' WHERE id='$id'");
    } else {
        mysqli_query($conn, "INSERT INTO authors (name, bio) VALUES ('$name', '$bio')");
    }
    header("Location: authors.php");
} elseif ($_GET['act'] == 'delete') {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM authors WHERE id='$id'");
    header("Location: authors.php");
}
?>