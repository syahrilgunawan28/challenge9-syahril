<?php
require 'db/connection.php';
if(isset($_POST["simpan"])) {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $umur = $_POST["umur"];
    $alamat = $_POST["alamat"];

    $query = "INSERT INTO student (nama, email, umur, alamat) VALUES ('$nama', '$email', '$umur', '$alamat')";
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>