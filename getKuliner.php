<?php

include 'koneksi.php';

header('Content-Type: application/json');

$query = "

SELECT
    kuliner.id_kuliner,
    kuliner.nama_kuliner,
    kuliner.alamat,
    kuliner.gambar,

    CAST(kuliner.latitude AS DOUBLE PRECISION) AS latitude,
    CAST(kuliner.longitude AS DOUBLE PRECISION) AS longitude,

    kecamatan.nama_kecamatan

FROM kuliner

JOIN kecamatan
ON kuliner.id_kecamatan = kecamatan.id_kecamatan

ORDER BY kuliner.id_kuliner ASC

";

$result = pg_query($conn, $query);

$data = array();

while($row = pg_fetch_assoc($result)){

    $data[] = array(

        "id_kuliner" => $row['id_kuliner'],
        "nama_kuliner" => trim($row['nama_kuliner']),
        "alamat" => trim($row['alamat']),

        "gambar" => trim($row['gambar']),

        "latitude" => (double)$row['latitude'],
        "longitude" => (double)$row['longitude'],
        "nama_kecamatan" => trim($row['nama_kecamatan'])

    );

}

echo json_encode($data, JSON_PRETTY_PRINT);

?>