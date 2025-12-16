<?php
include "config/database.php";

if(isset($_POST['tambah'])){
mysqli_query($conn,"INSERT INTO nomor_telepon VALUES(NULL,'$_POST[id_kontak]','$_POST[nomor]','$_POST[jenis]')");
}

if(isset($_GET['hapus'])){
mysqli_query($conn,"DELETE FROM nomor_telepon WHERE id_nomor=$_GET[hapus]");
}

header("Location:index.php");
