<?php
include "config/database.php";

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "
        INSERT INTO kontak (nama, tanggal_lahir)
        VALUES ('$_POST[nama]', '$_POST[tanggal_lahir]')
    ");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kontak</title>
    <?php include "partials/head.php"; ?>
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container mt-4">
<div class="card p-4">
<h4>➕ Tambah Kontak</h4>

<form method="POST">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
    </div>

    <button name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
