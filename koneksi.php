<?php

$conn = pg_connect(
    "host=localhost
    port=5432
    dbname=db_sig_kuliner_medan
    user=postgres
    password=2207"
);

if(!$conn){
    echo "Koneksi gagal";
}

?>