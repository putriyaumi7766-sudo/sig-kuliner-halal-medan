<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];
$kecamatan = $_POST['kecamatan'];

/* upload gambar */
$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp, "images/".$gambar);

$query = "
INSERT INTO kuliner
(nama_kuliner, alamat, latitude, longitude, id_kecamatan, gambar)
VALUES
('$nama','$alamat','$latitude','$longitude','$kecamatan','$gambar')
";

pg_query($conn,$query);

header('Location: admin.php');