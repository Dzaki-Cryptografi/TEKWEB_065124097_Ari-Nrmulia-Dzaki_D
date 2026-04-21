<!DOCTYPE html>
<html lang="id">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <title>Store SHOESYOU</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
<!-- Navbar -->
<nav class="bg-white shadow-md sticky top-0 z-50 border-b border-gray-200">
  <div class="container mx-auto px-4 py-3 flex justify-between items-center">

    <!-- Logo + Nama -->
    <div class="flex items-center space-x-2 hover:scale-105 transition duration-300">
      <img
        src="img/logo.png"
        alt="Logo ShoesYou"
        class="w-10 h-10 drop-shadow-md">

      <h1 class="text-xl font-bold text-blue-700 tracking-wide">
        SHOESYOU
      </h1>
    </div>

    <!-- Menu -->
    <ul class="flex space-x-8 font-semibold">

      <li><a href="index.php"
        class="hover:text-blue-700 hover:underline underline-offset-4 transition duration-300">
          BERANDA
        </a>
      </li>

      <li>
        <a href="produk.php"
        class="hover:text-blue-700 hover:underline underline-offset-4 transition duration-300">
          PRODUK
        </a>
      </li>

      <li>
      <a href="kontak.php"> KONTAK </a>
      </li>
    </ul>
  </div>
</nav>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 text-white py-16 text-center">

<img
src="img/image_background.jpg"
class="mx-auto mb-6 rounded-2xl shadow-2xl w-80 md:w-[420px] lg:w-[500px] hover:scale-105 transition duration-300">

<h2 class="text-4xl font-bold mb-4">
👟 Nyari sepatu running di mana ?
</h2>

<p class="mb-6 text-lg">
Di sini semua ada dan terpercaya !
</p>

<a href="produk.php"
class="bg-white text-blue-900 px-6 py-3 rounded-lg font-semibold shadow-lg hover:bg-blue-100 hover:scale-110 transition duration-300">
Pemesanan </a>
</section>

</section>

<!-- Produk -->
<section class="container mx-auto px-4 py-12">

  <!-- Judul Section -->
  <div class="text-center mb-10">
    <h3 class="text-3xl font-bold text-blue-900">
      Produk Paling WORTH IT TAHUN INI! 
    </h3>
    <p class="text-gray-500 mt-2">
      Pilihan sepatu untuk lo yang ingin lari maksimal
    </p>
  </div>

  <!-- Grid Produk -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

    <!-- produk 1 -->
    <div class="bg-white rounded-2xl shadow-lg p-5 hover:shadow-2xl hover:-translate-y-2 transition duration-300">

      <img src="img/nike.png"
           class="rounded-xl mb-4 w-full h-52 object-cover">

      <img src="https://cdn-icons-png.flaticon.com/512/732/732084.png"
           width="30"
           class="mb-2">

      <h4 class="font-semibold text-lg">
        Nike Air Winflo 11
      </h4>

      <p class="text-blue-700 font-bold mt-1">
        Rp 1.100.000
      </p>

      <button class="mt-4 w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 transition">
        Detail
      </button>

    </div>

    <!-- produk 2 -->
    <div class="bg-white rounded-2xl shadow-lg p-5 hover:shadow-2xl hover:-translate-y-2 transition duration-300">

      <img src="img/nike2.png"
           class="rounded-xl mb-4 w-full h-52 object-cover">

      <img src="https://cdn-icons-png.flaticon.com/512/732/732084.png"
           width="30"
           class="mb-2">

      <h4 class="font-semibold text-lg">
        Nike Vomero Plus
      </h4>

      <p class="text-blue-700 font-bold mt-1">
        Rp 2.700.000
      </p>

      <button class="mt-4 w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 transition">
        Detail
      </button>

    </div>

    <!-- produk 3 -->
    <div class="bg-white rounded-2xl shadow-lg p-5 hover:shadow-2xl hover:-translate-y-2 transition duration-300">

      <img src="img/nike3.png"
           class="rounded-xl mb-4 w-full h-52 object-cover">

      <img src="https://cdn-icons-png.flaticon.com/512/732/732084.png"
           width="30"
           class="mb-2">

      <h4 class="font-semibold text-lg">
      Nike Revolution 8 Road Running Shoes
      </h4>

      <p class="text-blue-700 font-bold mt-1">
        Rp 870.000
      </p>

      <button class="mt-4 w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 transition">
        Detail
      </button>
    </div>
  </div>
</section>

  <!-- TAMBAHAN INFO TOKO -->
<div class="container mx-auto text-center mb-10">

  <img src="img/toko.png"
       class="mx-auto rounded-lg shadow-lg">

  <div class="mt-6 bg-white shadow-md rounded-xl p-6 max-w-xl mx-auto">

    <h2 class="text-2xl font-bold text-blue-900 mb-2">
      Store Offline SHOESYOU
    </h2>

    <p class="text-gray-600 mb-3">
      Silakan kunjungi alamat berikut:
    </p>

    <p class="font-semibold text-gray-800">
      📍 Jl. Raya Sukaraja No. 123,  
      Kecamatan Babakan Madang,  
      Kabupaten Bogor, Jawa Barat
    </p>

    <div class="mt-4 text-sm text-gray-500">

      <p>
         Jam Operasional:
        <span class="font-medium text-gray-700">
          09.00 - 21.00 WIB
        </span>
      </p>
      </p>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-gray-800 text-white text-center py-4">

  <!-- TAMBAHAN: Icon -->
  <img src="https://cdn-icons-png.flaticon.com/512/25/25694.png"
       width="25"
       class="mx-auto mb-2">

  <p>
    &copy; 2026 ShoesYou. All rights reserved.
  </p>
</footer>

</body>
</html>