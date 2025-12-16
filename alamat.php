<?php
include "config/database.php";

if(isset($_POST['tambah'])){
mysqli_query($conn,"INSERT INTO alamat VALUES(NULL,'$_POST[id_kontak]','$_POST[alamat]','$_POST[kota]')");
}

if(isset($_GET['hapus'])){
mysqli_query($conn,"DELETE FROM alamat WHERE id_alamat=$_GET[hapus]");
}

header("Location:index.php");
