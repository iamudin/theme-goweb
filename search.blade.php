<main class="max-w-7xl mx-auto px-4 py-8 go gogogog dsdsf">
    <form action="/search" method="post" class="mb-10 flex items-center w-full max-w-md mx-auto bg-white/70 backdrop-blur-sm rounded-full shadow-lg overflow-hidden">dd
        @csrf
      <span class="px-4 text-gray-500">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
        </svg>
      </span>
      <input type="text" name="keyword" placeholder="Cari informasi..." class="w-full bg-transparent text-black text-lg px-2 py-3 outline-none placeholder-gray-600">
      <button class="bg-yellow-400 text-black px-5 py-3 text-lg font-medium hover:bg-yellow-500 transition rounded-none">
        Cari
      </button>
    </form>
    <!-- Judul hasil pencarian -->
    <h1 class="text-2xl font-bold text-gray-400 mb-6 text-muted"> <i class="fa fa-search"></i>
      Hasil Pencarian untuk: <span class="text-green-600">"{{ $keyword }}"</span>
    </h1>
  
    <!-- === BERITA === -->
    <h2 class="text-xl font-semibold text-green-700 mb-4">📰 Berita</h2>
    <ul class="space-y-6 mb-10">
      <li class="flex gap-4 bg-white p-4 rounded-lg shadow hover:shadow-md transition">
        <img src="https://via.placeholder.com/120x80" alt="Thumbnail" class="w-28 h-20 object-cover rounded-md">
        <div>
          <a href="#" class="text-lg font-semibold text-green-700 hover:underline">Judul Berita Terkini</a>
          <p class="text-sm text-gray-600 mt-1 line-clamp-2">
            Ringkasan singkat isi berita atau artikel yang ditampilkan di hasil pencarian...
          </p>
          <span class="text-xs text-gray-400 block mt-1">9 Mei 2025</span>
        </div>
      </li>
    </ul>
  
    <!-- === FILE / DOKUMEN === -->
    <h2 class="text-xl font-semibold text-blue-700 mb-4">📎 Dokumen / File</h2>
    <ul class="space-y-4 mb-10">
      <li class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
        <div class="flex justify-between items-center">
          <div>
            <p class="text-sm text-gray-700 font-medium">Laporan Tahunan 2025</p>
            <p class="text-xs text-gray-500">
              Tipe: PDF • Ukuran: 1.2 MB • .pdf
            </p>
          </div>
          <a href="#" class="text-blue-600 text-sm font-medium hover:underline">Unduh</a>
        </div>
      </li>
    </ul>
  
    <!-- === AGENDA / KEGIATAN === -->
    <h2 class="text-xl font-semibold text-purple-700 mb-4">📅 Agenda</h2>
    <ul class="space-y-4 mb-10">
      <li class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
        <h3 class="text-lg font-semibold text-purple-700">Rapat Koordinasi Kecamatan</h3>
        <p class="text-sm text-gray-600 mt-1">
          📍 Tempat: Aula Kantor Camat<br>
          🕒 Waktu: 15 Agustus 2025, 09.00 WIB
        </p>
        <p class="text-sm text-gray-600 mt-2 line-clamp-3">
          Kegiatan ini membahas koordinasi lintas sektor di wilayah kecamatan untuk program pembangunan berkelanjutan...
        </p>
      </li>
    </ul>
  
    <!-- === JIKA TIDAK ADA HASIL === -->
    <!--
    <div class="text-center text-gray-500 mt-10">
      Tidak ditemukan hasil untuk kata kunci tersebut.
    </div>
    -->
  </main>