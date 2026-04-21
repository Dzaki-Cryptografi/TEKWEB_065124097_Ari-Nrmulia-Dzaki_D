<?php
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Produk</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="container mx-auto py-10 px-4">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-blue-700">
            Data Produk
        </h1>

        <a href="tambah_produk.php"
           class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2 rounded-lg shadow-md transition">
           + Tambah Produk
        </a>

    </div>

    <!-- Card Table -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

        <table class="w-full text-left">

            <!-- Header Table -->
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Nama Produk</th>
                    <th class="py-3 px-4">Harga</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>

            <!-- Isi Data -->
            <tbody class="divide-y">

            <?php while($row = mysqli_fetch_assoc($data)) { ?>

                <tr class="hover:bg-gray-50 transition">

                    <td class="py-3 px-4">
                        <?= $row['id_produk']; ?>
                    </td>

                    <td class="py-3 px-4 font-medium">
                        <?= $row['nama_produk']; ?>
                    </td>

                    <td class="py-3 px-4 text-blue-700 font-semibold">
                        Rp <?= number_format($row['harga_produk']); ?>
                    </td>

                    <td class="py-3 px-4 text-center">

                        <a href="edit_produk.php?id=<?= $row['id_produk']; ?>"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded mr-2 transition">
                           Edit
                        </a>

                        <a href="hapus_produk.php?id=<?= $row['id_produk']; ?>"
                           class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition"
                           onclick="return confirm('Yakin ingin menghapus data?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>