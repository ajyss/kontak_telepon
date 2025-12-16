<?php
include "config/database.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM kontak WHERE id_kontak='$id'")
);

if (isset($_POST['update'])) {
    mysqli_query($conn, "
        UPDATE kontak SET
        nama='$_POST[nama]',
        tanggal_lahir='$_POST[tanggal_lahir]'
        WHERE id_kontak='$id'
    ");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kontak</title>
    <?php include "partials/head.php"; ?>
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container mt-4">
<div class="card p-4">
<h4>✏️ Edit Kontak</h4>

<form method="POST">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" class="form-control" required>
    </div>

    <button name="update" class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
