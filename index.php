<?php
include "config/database.php";
$kontak = mysqli_query($conn, "SELECT * FROM kontak");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Kontak</title>
<?php include "partials/head.php"; ?>
<style>
.badge-item { display:block; margin-bottom:4px }
</style>
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container mt-4">
<div class="card shadow">
<div class="card-body">

<h4 class="mb-3">📋 Data Kontak Lengkap</h4>

<a href="tambah.php" class="btn btn-success mb-3">
<i class="bi bi-plus-circle"></i> Tambah Kontak
</a>

<table class="table table-bordered table-hover align-middle">
<thead class="table-dark">
<tr>
<th>Nama</th>
<th>Nomor</th>
<th>Email</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php while($k = mysqli_fetch_assoc($kontak)) { ?>
<tr>

<td><?= htmlspecialchars($k['nama']) ?></td>

<!-- NOMOR -->
<td>
<?php
$q = mysqli_query($conn,"SELECT * FROM nomor_telepon WHERE id_kontak=$k[id_kontak]");
while($n = mysqli_fetch_assoc($q)){
echo "<span class='badge bg-success badge-item'>
$n[nomor]
<a href='nomor.php?hapus=$n[id_nomor]' class='text-white ms-1'>×</a>
</span>";
}
?>
<button class="btn btn-sm btn-outline-success"
data-bs-toggle="modal"
data-bs-target="#modalNomor<?= $k['id_kontak'] ?>">+ Nomor</button>
</td>

<!-- EMAIL -->
<td>
<?php
$q = mysqli_query($conn,"SELECT * FROM email WHERE id_kontak=$k[id_kontak]");
while($e = mysqli_fetch_assoc($q)){
echo "<span class='badge bg-primary badge-item'>
$e[email]
<a href='email.php?hapus=$e[id_email]' class='text-white ms-1'>×</a>
</span>";
}
?>
<button class="btn btn-sm btn-outline-primary"
data-bs-toggle="modal"
data-bs-target="#modalEmail<?= $k['id_kontak'] ?>">+ Email</button>
</td>

<!-- ALAMAT -->
<td>
<?php
$q = mysqli_query($conn,"SELECT * FROM alamat WHERE id_kontak=$k[id_kontak]");
while($a = mysqli_fetch_assoc($q)){
echo "<span class='badge bg-warning text-dark badge-item'>
$a[alamat], $a[kota]
<a href='alamat.php?hapus=$a[id_alamat]' class='text-dark ms-1'>×</a>
</span>";
}
?>
<button class="btn btn-sm btn-outline-warning"
data-bs-toggle="modal"
data-bs-target="#modalAlamat<?= $k['id_kontak'] ?>">+ Alamat</button>
</td>

<td>
<a href="edit.php?id=<?= $k['id_kontak'] ?>" class="btn btn-sm btn-warning">
<i class="bi bi-pencil"></i>
</a>
<a href="hapus.php?id=<?= $k['id_kontak'] ?>"
onclick="return confirm('Hapus kontak ini?')"
class="btn btn-sm btn-danger">
<i class="bi bi-trash"></i>
</a>
</td>

</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>
</div>

<!-- ================= MODAL AREA (DI LUAR TABLE) ================= -->

<?php
mysqli_data_seek($kontak, 0);
while($k = mysqli_fetch_assoc($kontak)) {
?>

<!-- MODAL NOMOR -->
<div class="modal fade" id="modalNomor<?= $k['id_kontak'] ?>" tabindex="-1">
<div class="modal-dialog">
<form method="POST" action="nomor.php" class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Tambah Nomor</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" name="id_kontak" value="<?= $k['id_kontak'] ?>">
<input name="nomor" class="form-control mb-2" placeholder="Nomor Telepon" required>
<input name="jenis" class="form-control" placeholder="Jenis">
</div>
<div class="modal-footer">
<button type="submit" name="tambah" class="btn btn-success">Simpan</button>
</div>
</form>
</div>
</div>

<!-- MODAL EMAIL -->
<div class="modal fade" id="modalEmail<?= $k['id_kontak'] ?>" tabindex="-1">
<div class="modal-dialog">
<form method="POST" action="email.php" class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Tambah Email</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" name="id_kontak" value="<?= $k['id_kontak'] ?>">
<input type="email" name="email" class="form-control" required>
</div>
<div class="modal-footer">
<button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
</div>
</form>
</div>
</div>

<!-- MODAL ALAMAT -->
<div class="modal fade" id="modalAlamat<?= $k['id_kontak'] ?>" tabindex="-1">
<div class="modal-dialog">
<form method="POST" action="alamat.php" class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Tambah Alamat</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" name="id_kontak" value="<?= $k['id_kontak'] ?>">
<input name="alamat" class="form-control mb-2" placeholder="Alamat" required>
<input name="kota" class="form-control" placeholder="Kota" required>
</div>
<div class="modal-footer">
<button type="submit" name="tambah" class="btn btn-warning">Simpan</button>
</div>
</form>
</div>
</div>

<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
