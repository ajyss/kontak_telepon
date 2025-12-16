<?php
include "config/database.php";

if(isset($_POST['tambah'])){
mysqli_query($conn,"INSERT INTO email VALUES(NULL,'$_POST[id_kontak]','$_POST[email]')");
}

if(isset($_GET['hapus'])){
mysqli_query($conn,"DELETE FROM email WHERE id_email=$_GET[hapus]");
}

header("Location:index.php");
