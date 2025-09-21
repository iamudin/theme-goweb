<section class="max-w-7xl mx-auto p-4 mt-4 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Tabs Kategori Dokumen dengan Scroll Horizontal pada Mobile View -->

    <div class="col-span-2">
        <h3 class="text-xl mb-4 font-bold text-green-800"> <i class="fa fa-file-pdf"></i> Daftar dDokumen</h3>
        <div class="mb-6">

            <ul
                class="flex overflow-x-auto scroll-smooth whitespace-nowrap space-x-4 border-b-2 border-gray-300 px-2 py-4">
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Perencanaan
                        <sup>(20)</sup></a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Keuangan</a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Pemerintahan</a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Infrastruktur</a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Transparansi</a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Transparansi</a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Transparansi</a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Transparansi</a>
                </li>
                <li class="shrink-0">
                    <a href="#"
                        class="block py-2 px-4 text-lg font-semibold text-green-800 hover:text-green-600 hover:border-b-2 hover:border-green-600 transition duration-300">Transparansi</a>
                </li>
                <!-- Tambahan item lainnya... -->
            </ul>
        </div>


        <!-- Daftar Dokumen -->
        <div class="grid gap-4">
            <!-- Card Dokumen -->


            <!-- Ulangi untuk dokumen lainnya -->
   @foreach($index as $row)
<div class="bg-white shadow-md rounded-xl p-4 flex flex-col md:flex-row justify-between items-start md:items-center border border-gray-200 hover:shadow-lg transition mb-4">
  
  <!-- Kiri: Judul + Meta -->
  <div class="flex-1 min-w-0">
    <h3 class="text-lg font-semibold text-green-800 leading-snug">
      {{ $row->title }}
    </h3>
    <p class="text-sm text-gray-500 mt-1">
      <i class="fa fa-tag"></i> Kategori: {{ $row->category?->name ?? 'Tanpa Kategori' }}
    </p>
    <p class="text-sm text-gray-400">
      <i class="fa fa-clock-rotate-left"></i> Diunggah: {{ $row->created }}
    </p>
  </div>

  <!-- Kanan: Badge + Download -->
  <div class="flex flex-col md:flex-row items-start md:items-center gap-2 mt-4 md:mt-0 md:ml-4 shrink-0">
    <div class="flex gap-2 flex-wrap">
      <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">{{ media_extension($row->field?->file??null) }}</span>
      <span class="bg-red-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">{{ media_size($row->field?->file??null) }}</span>
      <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full font-medium">📥 87 Download</span>
    </div>
    <a href="/dokumen/laporan-keuangan.xlsx" target="_blank"
       class="bg-green-700 hover:bg-green-800 text-white text-sm px-4 py-2 rounded transition flex items-center gap-2">
      <i class="fas fa-download"></i> Download
    </a>
  </div>
</div>
@endforeach

        </div>
    </div>

    <!-- Sidebar Berita Terbaru, Pengumuman, dan Agenda -->
    <!-- Berita Terbaru -->
    {{ get_element('sb') }}
</section>