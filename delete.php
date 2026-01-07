<?php
require 'db/connection.php';

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $query = "DELETE FROM student WHERE id = $id";

    if (mysqli_query($conn, $query)) {

        echo "
            <script>
                alert('Data berhasil dihapus!');
                document.location.href = 'index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data gagal dihapus!');
                document.location.href = 'index.php';
            </script>
        ";
    }
} else {
    header("Location: index.php");
    exit;
}
?>