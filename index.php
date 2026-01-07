<?php
require 'db/connection.php';

if (isset($_POST["cari"])) {
    $keyword = $_POST["keyword"];
    $query = "SELECT * FROM student WHERE 
              nama LIKE '%$keyword%' OR 
              email LIKE '%$keyword%' OR 
              alamat LIKE '%$keyword%'";
} else {
    $query = "SELECT * FROM student";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h2 class="text-primary mb-4"><i class="fas fa-database me-2"></i>Manajemen Data Student</h2>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <a href="create.php" class="btn btn-success">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Mahasiswa
                </a>
            </div>
            
            <div class="col-md-6">
                <form action="" method="POST" class="d-flex justify-content-end">
                    <div class="input-group w-75">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari nama atau alamat..." autocomplete="off">
                        <button class="btn btn-primary" type="submit" name="cari">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <?php if(isset($_POST["cari"])): ?>
                        <a href="index.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Umur</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $i = 1; while($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>
                            <td class="text-center"><?= $i++; ?></td>
                            <td class="fw-bold"><?= $row["nama"]; ?></td>
                            <td><?= $row["email"]; ?></td>
                            <td class="text-center"><?= $row["umur"]; ?></td>
                            <td><?= $row["alamat"]; ?></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="edit.php?id=<?= $row["id"]; ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $row["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>