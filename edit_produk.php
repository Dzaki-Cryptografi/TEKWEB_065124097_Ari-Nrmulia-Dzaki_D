<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($koneksi, "UPDATE produk SET
        nama_produk='$nama',
        harga_produk='$harga',
        deskripsi_produk='$deskripsi'
        WHERE id_produk='$id'");

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-lg">

    <!-- Judul -->
    <h1 class="text-2xl font-bold text-blue-700 mb-6 text-center">
        Edit Produk
    </h1>

    <!-- Form -->
    <form method="POST">

        <!-- Nama Produk -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Nama Produk
            </label>

            <input type="text"
                   name="nama"
                   value="<?= $row['nama_produk']; ?>"
                   required
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Harga -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Harga
            </label>

            <input type="number"
                   name="harga"
                   value="<?= $row['harga_produk']; ?>"
                   required
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <label class="block font-semibold mb-1">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      rows="3"
                      class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"><?= $row['deskripsi_produk']; ?></textarea>
        </div>

        <!-- Tombol -->
        <div class="flex justify-between">

            <a href="produk.php"
               class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg transition">
               Kembali
            </a>

            <button type="submit"
                    name="update"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded-lg shadow-md transition">
                    Update
            </button>
        </div>
    </form>
</div>

</body>
</html>