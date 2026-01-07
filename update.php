<?php
require 'db/connection.php';
if(isset($_POST["update"])) {
    $id = $_POST["id"];
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $umur = $_POST["umur"];
    $alamat = $_POST["alamat"];

    $query = "UPDATE student SET nama='$nama', email='$email', umur='$umur', alamat='$alamat' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>