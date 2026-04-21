<?php

include "koneksi.php";

$id = $_GET['id'];

// Jalankan query hapus
mysqli_query($koneksi,
    "DELETE FROM produk WHERE id_produk='$id'"
);

// Kembali ke halaman produk
header("Location: produk.php");
exit;

?>