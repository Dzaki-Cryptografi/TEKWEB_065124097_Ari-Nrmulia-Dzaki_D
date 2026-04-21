<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($koneksi, "INSERT INTO produk
    VALUES (NULL, '$nama', '$harga', '$deskripsi')");

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-lg">

    <!-- Judul -->
    <h1 class="text-2xl font-bold text-blue-700 mb-6 text-center">
        Tambah Produk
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
                      class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </textarea>
        </div>

        <!-- Tombol -->
        <div class="flex justify-between">

            <a href="produk.php"
               class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg transition">
               Kembali
            </a>

            <button type="submit"
                    name="simpan"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded-lg shadow-md transition">
                    Simpan
            </button>
        </div>
    </form>
</div>

</body>
</html>