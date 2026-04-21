<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "Dzaki567",
    "shoesyou"
);

if (!$koneksi) {
    die("Koneksi gagal");
}

?>