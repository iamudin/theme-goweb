<!DOCTYPE html>
<html lang="id">
<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#064e3b',
            warning: '#facc15',
            danger: '#fca5a5'
          }
        }
      }
    };
  </script>
</head>
<body class="bg-white text-gray-900">

  <div style="background:url(/gbr.png)fixed;" id="mobileMenu" class="fixed top-0 left-0 w-64 h-full bg-green-900 text-white z-50 transform -translate-x-full transition-transform duration-300">
    <div class="p-4 flex justify-between items-center border-b border-green-700">
      <h2 class="text-xl font-bold">Menu</h2>
      <button onclick="toggleMenu()">✖</button>
    </div>
    <nav class="flex flex-col p-4 space-y-3">
      <details class="group">
        <summary class="cursor-pointer group-open:text-yellow-400">Profil Daerah</summary>
        <ul class="ml-4 mt-1 space-y-1 text-sm">
          <li><a href="#" class="hover:text-yellow-300">Sejarah</a></li>
          <li><a href="#" class="hover:text-yellow-300">Geografi</a></li>
        </ul>
      </details>
      <details class="group">
        <summary class="cursor-pointer group-open:text-yellow-400">Pemerintahan</summary>
        <ul class="ml-4 mt-1 space-y-1 text-sm">
          <li><a href="#" class="hover:text-yellow-300">Bupati</a></li>
          <li><a href="#" class="hover:text-yellow-300">OPD</a></li>
        </ul>
      </details>
      <a href="#" class="hover:text-yellow-300">Layanan Publik</a>
      <a href="#" class="hover:text-yellow-300">Berita</a>
      <a href="#" class="hover:text-yellow-300">Transparansi</a>
      <a href="#" class="hover:text-yellow-300">Kontak</a>
    </nav>
  </div>

  <!-- HEADER -->
  <header class="bg-green-950 text-white shadow-md sticky top-0 z-40" style="background:url(/gbr.png)fixed;">
    <div class="max-w-7xl mx-auto flex items-center justify-between p-4">
      <!-- Logo -->
<a href="/" class="inline-flex items-center gap-3 select-none">
  <img src="{{get_option('icon')}}" 
    class="h-12 w-12 md:h-14 md:w-14 shrink-0" />
  <div class="leading-none">
<span class="block text-base md:text-lg font-semibold text-">
  PEMERINTAH
</span>
<span class="block text-[23px] md:text-[20px] font-bold -mt-1 relative">
 KABUPATEN BENGKALIS
</span>
  </div>
</a>



      <!-- Menu Navigasi Desktop -->
      <nav class="hidden md:flex gap-6" id="mainNav">
        <details class="group relative dropdown">
          <summary class="cursor-pointer group-hover:text-yellow-400">Profil Daerah</summary>
          <ul class="absolute top-full left-0 mt-1 bg-white text-black rounded shadow-md w-40 p-2 hidden group-open:block">
            <li><a href="#" class="block px-2 py-1 hover:bg-yellow-100">Sejarah</a></li>
            <li><a href="#" class="block px-2 py-1 hover:bg-yellow-100">Geografi</a></li>
          </ul>
        </details>
        <details class="group relative dropdown">
          <summary  class="cursor-pointer group-hover:text-yellow-400">Pemerintahan</summary>
          <ul class="absolute top-full left-0 mt-1 bg-white text-black rounded shadow-md w-40 p-2 hidden group-open:block">
            <li><a href="#" class="block px-2 py-1 hover:bg-yellow-100">Bupati</a></li>
            <li><a href="#" class="block px-2 py-1 hover:bg-yellow-100">OPD</a></li>
          </ul>
        </details>
        <a href="#" class="hover:text-yellow-300 hover:border-[2px] hover:border hover:border-yellow-300 hover:rounded-[10px] px-2 py-1 transition">Layanan Publik</a>
        <a href="#" class="hover:text-yellow-300 hover:border-[2px] hover:border hover:border-yellow-300 hover:rounded-[10px] px-2 py-1 transition">Berita</a>
        <a href="#" class="hover:text-yellow-300 hover:border-[2px] hover:border hover:border-yellow-300 hover:rounded-[10px] px-2 py-1 transition">Transparansi</a>
        <a href="#" class="hover:text-yellow-300 hover:border-[2px] hover:border hover:border-yellow-300 hover:rounded-[10px] px-2 py-1 transition">Kontak</a>
      </nav>

      <!-- Tombol "Lapor" dan Burger Menu -->
      <div class="flex items-center gap-2">
       <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Coat_of_arms_of_Riau.svg/50px-Coat_of_arms_of_Riau.svg.png" style="height: 50px" alt="" >
       <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/90/National_emblem_of_Indonesia_Garuda_Pancasila.svg/50px-National_emblem_of_Indonesia_Garuda_Pancasila.svg.png" style="height: 50px" alt="" >

        <button class="md:hidden text-2xl" onclick="toggleMenu()">☰</button>
      </div>
    </div>
  </header>