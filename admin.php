<?php
include 'koneksi.php';

$query = "
SELECT kuliner.*, kecamatan.nama_kecamatan
FROM kuliner
JOIN kecamatan
ON kuliner.id_kecamatan = kecamatan.id_kecamatan
ORDER BY id_kuliner DESC
";

$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Kuliner</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f1f5f9;
}

/* HEADER */
.header{
    background:#ea580c;
    color:white;
    padding:20px;
    text-align:center;
    font-size:22px;
    font-weight:bold;
}

/* CONTAINER */
.container{
    width:90%;
    margin:30px auto;
}

/* FORM */
.form-box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:20px;
}

input, select{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:8px;
}

button{
    background:#ea580c;
    color:white;
    border:none;
    padding:10px;
    width:100%;
    border-radius:8px;
    cursor:pointer;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th, td{
    padding:10px;
    border-bottom:1px solid #eee;
    text-align:left;
}

th{
    background:#fff7ed;
}

/* BUTTON DELETE */
.delete{
    background:red;
    padding:5px 10px;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

img{
    width:70px;
    height:50px;
    object-fit:cover;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="header">
🍜 ADMIN KULINER HALAL MEDAN
</div>

<div class="container">

<!-- FORM -->
<div class="form-box">

<h3>Tambah Kuliner</h3>

<form action="tambah.php" method="POST" enctype="multipart/form-data">

<input type="text" name="nama" placeholder="Nama Kuliner" required>
<input type="text" name="alamat" placeholder="Alamat" required>
<input type="text" name="latitude" placeholder="Latitude" required>
<input type="text" name="longitude" placeholder="Longitude" required>

<input type="file" name="gambar" required>

<select name="kecamatan">
    <option value="1">Medan Petisah</option>
    <option value="2">Medan Barat</option>
    <option value="3">Medan Sunggal</option>
    <option value="4">Medan Helvetia</option>
    <option value="5">Medan Kota</option>
    <option value="6">Medan Johor</option>
</select>

<button type="submit">+ Tambah Data</button>

</form>

</div>

<!-- TABLE -->
<table>

<tr>
    <th>Gambar</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Kecamatan</th>
    <th>Aksi</th>
</tr>

<?php while($row = pg_fetch_assoc($result)) { ?>

<tr>

<td>
    <img src="images/<?php echo $row['gambar']; ?>">
</td>

<td><?php echo $row['nama_kuliner']; ?></td>
<td><?php echo $row['alamat']; ?></td>
<td><?php echo $row['nama_kecamatan']; ?></td>

<td>
    <a class="delete" href="hapus.php?id=<?php echo $row['id_kuliner']; ?>">
        Hapus
    </a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>