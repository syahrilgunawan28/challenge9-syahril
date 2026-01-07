<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 border-warning">
                <h3 class="text-center mb-4 text-warning">Edit Data Mahasiswa</h3>
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?= $row["id"]; ?>">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= $row["nama"]; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $row["email"]; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Umur</label>
                        <input type="number" name="umur" class="form-control" value="<?= $row["umur"]; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= $row["alamat"]; ?></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="update" class="btn btn-warning text-white">Update Data</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>