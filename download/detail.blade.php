<!-- SECTION DETAIL BERITA -->

<main class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Konten Berita Utama -->
    <article class="md:col-span-2">
        <!-- Breadcrumb -->
        <ol class="flex items-center space-x-2 mb-2 text-sm text-gray-500">
            <li class="flex items-center">
                <a href="/" class="hover:text-green-600"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="mx-2 text-gray-400">›</span>
            </li>
            <li class="flex items-center">
                <a href="/berita" class="hover:text-green-600">Berita</a>
                <span class="mx-2 text-gray-400">›</span>
            </li>
            <li class="text-gray-700 truncate max-w-[200px] lg:max-w-[600px]">
                {{ $detail->title }}

            </li>
        </ol>

        <h1 class="text-3xl font-bold text-green-900 mb-2">{{ $detail->title }}</h1>
        <p class="text-sm text-gray-500 mb-3">Dipublikasikan pada: 9 Mei 2025 oleh Admin Kominfo</p>

        <img src="{{ $detail->thumbnail }}" class="w-full h-auto rounded-lg shadow mb-4">
        <div class="space-y-4 text-justify text-gray-800 leading-relaxed mt-3">
            <iframe src="{{$detail->field?->file ? media_stream($detail->field->file) : ''}}" class="h-[80vh] w-full" frameborder="0"></iframe>
        </div>
        <div class="share-button flex items-center gap-3 flex-wrap">
            {{ share_button() }}
        </div>

    </article>
    <!-- Sidebar -->
    <!-- Sidebar -->
    {{ get_element('sb') }}

</main>