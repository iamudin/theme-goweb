<aside class="space-y-6 sticky top-[110px] self-start">
  <div class="bg-green-100 border border-green-200 rounded-lg p-4 pt-0 pr-0 ps-0 shadow text-center">
    <img src="{{ get_banner('samping')?->image }}" alt="Banner Info" class="rounded mb-3 h-auto w-full object-cover">
  
    <p class="text-green-800 text-sm font-semibold mb-2">💡 Info Terbaru</p>
    <p class="text-gray-700 text-xs mb-3">Akses layanan publik dan informasi daerah langsung dari website resmi kami.</p>
    <a href="/layanan" class="inline-block px-4 py-1.5 text-xs font-medium text-white bg-green-600 hover:bg-green-700 rounded transition">
      Lihat Layanan
    </a>
  </div>
  <!-- Berita Terbaru -->
  <div class="bg-white p-4 rounded-lg shadow">
    <h2 class="text-lg font-semibold text-green-800 mb-4 border-b pb-2"> <i class="fa fa-rss"></i> Berita Terakhir</h2>
    <ul class="space-y-4 text-sm text-gray-700">
      @foreach(query()->index_recent('berita',5) as $row)
      <li class="flex gap-3">
        <img src="{{ $row->thumbnail }}" class="w-20 h-16 object-cover rounded shadow" alt="thumb">
        <div>
          <a href="{{ $row->link }}" class="font-semibold hover:text-green-700 block">{{ $row->title }}</a>
          <span class="text-xs text-gray-500"> <i class="fa-solid fa-clock-rotate-left"></i> {{ $row->created }}</span>
        </div>
      </li>
      @endforeach
     
    </ul>
  </div>

  <!-- Kategori Berita -->
  <div class="bg-white p-4 rounded-lg shadow">
    <h2 class="text-lg font-semibold text-green-800 mb-3 border-b pb-2">Kategori</h2>
    <ul class="space-y-2 text-sm">
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Pemerintahan</span>
        <span class="bg-green-100 text-green-800 text-xs px-2 py-0.5 rounded">12</span>
      </li>
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Layanan</span>
        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-0.5 rounded">8</span>
      </li>
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Darurat</span>
        <span class="bg-red-100 text-red-800 text-xs px-2 py-0.5 rounded">5</span>
      </li>
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Ekonomi</span>
        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded">9</span>
      </li>
    </ul>
  </div>

  <!-- Pengumuman -->
  <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg shadow">
    <h2 class="text-lg font-semibold text-yellow-700 mb-2">Pengumuman</h2>
    <ul class="space-y-2 text-sm text-yellow-800">
      <li>⚠️ Pendaftaran CPNS dibuka hingga 20 Mei 2025.</li>
      <li>📢 Layanan KTP online akan nonaktif sementara pada 10–12 Mei.</li>
      <li>🛑 Perbaikan jalan di Jalan Poros mulai 15 Mei.</li>
    </ul>
  </div>

</aside>