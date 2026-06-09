<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM kuliner WHERE id_kuliner='$id'";
pg_query($conn,$query);

header('Location: admin.php');
?>