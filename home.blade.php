
  <section class="relative h-[50vh] border-b-4 border-green-500 ">
    <img src="https://diskominfotik.bengkaliskab.go.id/asset/banner/5457413371761480798879Slide_Diskominfotik_Baru.jpg" alt="Banner" class="w-full h-full object-cover">

    <!-- Kiri Kanan Atas -->
    <div class="absolute inset-0 bg-black bg-opacity-40 px-6 py-4 flex justify-between items-start">
      <!-- Countdown -->
      <div class="text-white">
        <div class="bg-black/20 backdrop-blur-sm p-2 rounded-md mb-2 text-sm text-gray-700">
          <div class="text-xs text-white"><i class="fa fa-hourglass"></i> Hari ulang tahun Bengkalis</div>
          <div id="countdownTimer" class="font-mono text-yellow-100 text-xs">00:00:00</div>
        </div>
      </div>

      <!-- Jam & Tanggal -->
      <div class="text-white">
        <div class="bg-black/20 backdrop-blur-sm p-2 rounded-md mb-2 text-sm text-gray-700 text-right">
          <div id="currentDate" class="text-xs text-white">Hari, 00 Bulan 0000</div>
          <div id="digitalClock" class="font-mono text-lg text-yellow-100">00:00:00</div>
        </div>
      </div>
    </div>

    <!-- Tengah -->
    <div class="absolute inset-0 flex flex-col justify-center items-center text-white text-center px-4">
      <h2 class="lg:text-3xl sm:text-xs font-bold mb-6">Selamat Datang di Portal Resmi Pemerintah Kabupaten Bengkalis</h2>

      <!-- Pencarian -->
      <form action="/search" method="post" class="w-full max-w-md">
        @csrf
        <div class="flex items-center w-full bg-white/70 backdrop-blur-sm rounded-full shadow-lg overflow-hidden">
          
          <span class="px-4 text-gray-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
            </svg>
          </span>
          
          <input
            type="text"
            name="keyword"
            placeholder="Cari informasi..."
            class="w-full bg-transparent text-black text-lg px-2 py-3 outline-none placeholder-gray-600"
          >
          
          <button
            type="submit"
            class="bg-yellow-400 text-black px-5 py-3 text-lg font-medium hover:bg-yellow-500 transition rounded-none"
          >
            Cari
          </button>
          
        </div>
      </form>
      
    </div>

    <!-- Tombol Tab di Bawah -->
    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 mb-[-1.25rem] bg-white rounded-t-md shadow-md flex overflow-hidden border border-green-200">
      <button id="tabPemerintah" class="tab-button bg-green-200 text-green-900 font-semibold px-4 py-2 hover:bg-green-300 text-sm">Layanan Pemerintahan</button>
      <button id="tabMasyarakat" class="tab-button bg-gray-100 text-gray-700 font-semibold px-4 py-2 hover:bg-gray-200  text-am">Layanan Masyarakat</button>
      <button id="tabIp" class="tab-button bg-gray-100 text-gray-700 font-semibold px-4 py-2 hover:bg-gray-200  text-am">Infromasi Publik</button>
    </div>
  </section>

  <section class="max-w-7xl mx-auto p-6 mt-7">

    <div id="pemerintahanContent" class="tab-content grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @for($a=0;$a<6; $a++)
        <a href="#" class="bg-white p-4 rounded shadow hover:shadow-lg hover:bg-gray-100 text-center transition block">
          <img src="https://leazycms.test/media/logo-100x100.png" alt="Bantuan Kesehatan" class="mx-auto h-10">
          <p class="mt-2">Peemrintahan</p>
        </a>
        @endfor
    </div>

    <!-- Konten Tab: Masyarakat -->
    <div id="masyarakatContent" class="tab-content hidden grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @for($a=0;$a<6; $a++)
        <a href="#" class="bg-white p-4 rounded shadow hover:shadow-lg hover:bg-gray-100 text-center transition block">
          <img src="https://leazycms.test/media/logo-100x100.png" alt="Bantuan Kesehatan" class="mx-auto h-10">
          <p class="mt-2">Bantuan Kesehatan</p>
        </a>
        @endfor
      </div>

    <div id="ipContent" class="tab-content hidden grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @for($a=0;$a<6; $a++)
        <a href="#" class="bg-white p-4 rounded shadow hover:shadow-lg hover:bg-gray-100 text-center transition block">
          <img src="https://leazycms.test/media/logo-100x100.png" alt="Bantuan Kesehatan" class="mx-auto h-10">
          <p class="mt-2">Warga</p>
        </a>
        @endfor

      </div>
  </section>

  <script>
    const tabPemerintah = document.getElementById("tabPemerintah");
    const tabMasyarakat = document.getElementById("tabMasyarakat");
    const tabIp = document.getElementById("tabIp");
    const pemerintahanContent = document.getElementById("pemerintahanContent");
    const masyarakatContent = document.getElementById("masyarakatContent");
    const ipContent = document.getElementById("ipContent");

    tabPemerintah.addEventListener("click", () => {
      pemerintahanContent.classList.remove("hidden");
      masyarakatContent.classList.add("hidden");
      ipContent.classList.add("hidden");
      tabPemerintah.classList.add("bg-green-200", "text-green-900");
      tabMasyarakat.classList.remove("bg-green-200", "text-green-900");
      tabMasyarakat.classList.add("bg-gray-100", "text-gray-700");
      tabIp.classList.remove("bg-green-200", "text-green-900");
      tabIp.classList.add("bg-gray-100", "text-gray-700");
    });
    tabIp.addEventListener("click", () => {
      pemerintahanContent.classList.add("hidden");
      masyarakatContent.classList.add("hidden");
      ipContent.classList.remove("hidden");
      tabIp.classList.add("bg-green-200", "text-green-900");
      tabPemerintah.classList.remove("bg-green-200", "text-green-900");
      tabPemerintah.classList.add("bg-gray-100", "text-gray-700");
      tabMasyarakat.classList.remove("bg-green-200", "text-green-900");
      tabMasyarakat.classList.add("bg-gray-100", "text-gray-700");
    });
    tabMasyarakat.addEventListener("click", () => {
      ipContent.classList.add("hidden");
      pemerintahanContent.classList.add("hidden");
      masyarakatContent.classList.remove("hidden");
      tabMasyarakat.classList.add("bg-green-200", "text-green-900");
      tabPemerintah.classList.remove("bg-green-200", "text-green-900");
      tabPemerintah.classList.add("bg-gray-100", "text-gray-700");
      tabIp.classList.remove("bg-green-200", "text-green-900");
      tabIp.classList.add("bg-gray-100", "text-gray-700");
    });
  </script>

  <!-- JavaScript -->
   <script>
  function updateClock() {
    const now = new Date();
    const jam = now.getHours().toString().padStart(2, '0');
    const menit = now.getMinutes().toString().padStart(2, '0');
    const detik = now.getSeconds().toString().padStart(2, '0');
    document.getElementById("digitalClock").innerText = `${jam}:${menit}:${detik}`;

    const hari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
    const bulan = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
    const tanggal = `${hari[now.getDay()]}, ${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()}`;
    document.getElementById("currentDate").innerText = tanggal;
  }

  function updateCountdown() {
    const targetDate = new Date("2025-05-09 11:00:00");
    const now = new Date();
    const timeRemaining = targetDate - now;

    if (timeRemaining <= 0) {
      document.getElementById("countdownTimer").innerText = "Event Dimulai!";
      return;
    }

    const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
    const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
    const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000).toString().padStart(2, '0');

    document.getElementById("countdownTimer").innerText = `${hours} jam ${minutes} menit ${seconds} detik`;
  }

  setInterval(updateClock, 1000);
  setInterval(updateCountdown, 1000);

  updateClock();
  updateCountdown();
  </script>
<section class="max-w-7xl mx-auto p-3">
  <div class="shadow-lg rounded overflow-hidden">
    <img src="https://diskominfotik.bengkaliskab.go.id/asset/banner/5457413371761480798879Slide_Diskominfotik_Baru.jpg" alt="Banner" class="w-full h-auto block">
  </div>
</section>

  <!-- BERITA DAN PENGUMUMAN -->
  <section class="max-w-7xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- BERITA -->
  <!-- BERITA -->
<div class="md:col-span-2">
    <h3 class="text-xl font-bold mb-4 text-green-800"> <i class="fa fa-newspaper"></i> Berita Terbaru</h3>

    @foreach(query()->index_limit('berita',5) as $row)
      @if($loop->first)
      <!-- Thumbnail Besar -->
      <a href="{{ $row->link }}" class="block rounded overflow-hidden shadow hover:shadow-lg transition bg-white mb-4">
        <img src="{{ $row->thumbnail }}" alt="Berita Utama" class="w-full h-100 object-cover">
        <div class="p-4">
          <h4 class="font-semibold text-lg mb-1">{{ $row->title }}</h4>
          <div class="text-xs text-gray-500 mb-2">
            📅 🕒 {{ $row->created }}  {{ $row->category ? '| 🏷️ '.$row->category ->name : null}} | ✍️ {{ $row->user->name }}
          </div>
          <p class="text-sm text-gray-600">{{ $row->short_content }}</p>
        </div>
      </a>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      @else
      <!-- Thumbnail Kecil -->
      <a href="{{ $row->link}}" class="flex gap-3 bg-white p-3 rounded shadow hover:shadow-md transition">
        <img src="{{ $row->thumbnail }}" alt="Thumb" class="w-24 h-20 object-cover rounded">
        <div>
          <h5 class="font-semibold text-sm">{{ $row->title }}</h5>
          <div class="text-xs text-gray-500 mb-1">
            📅 🕒 {{ $row->created_at }} | ✍️ {{ $row->user->name }}
          </div>
        </div>
      </a>

      @if($loop->last)</div>@endif
      @endif
    @endforeach
    <div class="mt-6 ">
    <a href="/berita" class="bg-yellow-200 hover:bg-yellow-100 text-black px-4 py-2 text-sm rounded transition">Semua Berita <i class="fa fa-arrow-right"></i></a>
  </div></div>

    <!-- PENGUMUMAN & AGENDA -->
 <!-- PENGUMUMAN & AGENDA -->
<div class="space-y-8">

    <!-- Pengumuman -->
    <div>
      <h3 class="text-xl font-bold mb-4 text-red-700"> <i class="fa fa-warning"></i> Pengumuman</h3>
      <ul class="bg-yellow-100 rounded shadow p-4 space-y-3 text-sm">
        <li><a href="#" class="hover:underline">📢 Libur Nasional Hari Raya – 10 Mei 2025</a></li>
        <li><a href="#" class="hover:underline">📢 Layanan E-KTP offline sementara – Mulai 12 Mei</a></li>
        <li><a href="#" class="hover:underline">📢 Batas akhir pendaftaran CPNS – 20 Mei 2025</a></li>
        <li><a href="#" class="hover:underline">📢 Batas akhir pendaftaran CPNS – 20 Mei 2025</a></li>
        <li><a href="#" class="hover:underline">📢 Batas akhir pendaftaran CPNS – 20 Mei 2025</a></li>
        <li><a href="#" class="hover:underline">📢 Batas akhir pendaftaran CPNS – 20 Mei 2025</a></li>
      </ul>
    </div>

    <!-- Agenda -->
    <div>
      <h3 class="text-xl font-bold mb-4 text-blue-800"> <i class="fa fa-calendar-alt"></i> Agenda Kegiatan</h3>
      <ul class="space-y-4">

        <li>
            <li>
                <a href="#" class="block bg-white p-4 rounded shadow hover:shadow-md transition border-l-4 border-green-500">
                  <div class="flex justify-between text-sm font-semibold text-gray-700">
                    <span>14 Mei 2025</span>
                    <span class="text-green-600">Belum Berjalan</span>
                  </div>
                  <p class="text-sm mt-1 text-gray-800">Musrenbang Kecamatan – Aula Kantor Camat</p>
                </a>
              </li>
              <li>
                <li>
                    <a href="#" class="block bg-white p-4 rounded shadow hover:shadow-md transition border-l-4 border-green-500">
                      <div class="flex justify-between text-sm font-semibold text-gray-700">
                        <span>14 Mei 2025</span>
                        <span class="text-green-600">Belum Berjalan</span>
                      </div>
                      <p class="text-sm mt-1 text-gray-800">Musrenbang f dsdfdsfdsf dsfdsfdsf dsf dsfdsf dsfds Kecamatan</p>
                      <small class="text-gray-500"><i class="fa fa-map-marker-alt"></i> Aula Cantro camat</small>
                    </a>
                  </li>
                  <li>
          <a href="#" class="block bg-white p-4 rounded shadow hover:shadow-md transition border-l-4 border-yellow-500">
            <div class="flex justify-between text-sm font-semibold text-gray-700">
              <span>5 Mei 2025</span>
              <span class="text-yellow-600">Berlangsung</span>
            </div>
            <p class="text-sm mt-1 text-gray-800">Pelatihan Digitalisasi Layanan – Gedung Serbaguna</p>
          </a>
        </li>
        <li>
          <a href="#" class="block bg-white p-4 rounded shadow hover:shadow-md transition border-l-4 border-red-500">
            <div class="flex justify-between text-sm font-semibold text-gray-700">
              <span>2 Mei 2025</span>
              <span class="text-red-600">Selesai</span>
            </div>
            <p class="text-sm mt-1 text-gray-800">Hari Pendidikan Nasional – Lapangan Merdeka</p>
          </a>
        </li>
      </ul>
    </div>

  </div>

  </section>



  <!-- STATISTIK DAN TRANSPARANSI -->
  <section class="bg-green-100 py-10">
    <div class="max-w-7xl mx-auto px-4">

      <!-- Judul Tengah -->
      <h3 class="text-xl md:text-2xl font-bold text-black-700 text-center mb-8">
        <i class="fa fa-chart-line mr-2"></i> Statistik
      </h3>

      <!-- Isi Statistik -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
        <div class="bg-white p-6 rounded shadow hover:shadow-lg">
          <h4 class="text-xl font-bold">125.000</h4>
          <p>Penduduk</p>
        </div>
        <div class="bg-white p-6 rounded shadow hover:shadow-lg">
          <h4 class="text-xl font-bold">Rp 2T</h4>
          <p>Anggaran</p>
        </div>
        <div class="bg-white p-6 rounded shadow hover:shadow-lg">
          <h4 class="text-xl font-bold">12%</h4>
          <p>Kemiskinan</p>
        </div>
        <div class="bg-white p-6 rounded shadow hover:shadow-lg">
          <h4 class="text-2xl">📊</h4>
          <p><a href="#" class="text-green-700 hover:underline">Lihat APBD</a></p>
        </div>
      </div>

    </div>
  </section>


  <!-- LAYANAN POPULER -->
  <section class="max-w-7xl mx-auto p-6">
    <h3 class="text-2xl font-bold text-center text-green-800 mb-6">
      <i class="fa fa-building mr-2 text-gray-500"></i>Perangkat Daerah
    </h3>

    <!-- Tabs -->
    <div class="flex justify-center space-x-4 mb-6">
      <button onclick="showTab('sekretariat')" class="tab-btn bg-green-200 text-green-800 px-4 py-2 rounded hover:bg-green-300 font-semibold">Sekretariat</button>
      <button onclick="showTab('badan')" class="tab-btn bg-gray-100 text-gray-700 px-4 py-2 rounded hover:bg-gray-200 font-semibold">Badan</button>
      <button onclick="showTab('dinas')" class="tab-btn bg-gray-100 text-gray-700 px-4 py-2 rounded hover:bg-gray-200 font-semibold">Dinas</button>
      <button onclick="showTab('kecamatan')" class="tab-btn bg-gray-100 text-gray-700 px-4 py-2 rounded hover:bg-gray-200 font-semibold">Kecamatan</button>
    </div>

    <!-- Tab Content -->
    <div id="sekretariat" class="tab-content grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Sekretariat Daerah</h4>
        <p class="text-sm text-gray-600">Jl. Jenderal Sudirman No. 1</p>
        <p class="text-sm text-gray-600">Telp: (0766) 123456</p>
        <a href="https://setda.kabcontoh.go.id" class="text-sm text-blue-600 hover:underline">setda.kabcontoh.go.id</a>
      </div>
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Sekretariat DPRD</h4>
        <p class="text-sm text-gray-600">Jl. Parlemen No. 12</p>
        <p class="text-sm text-gray-600">Telp: (0766) 654321</p>
        <a href="https://dprd.kabcontoh.go.id" class="text-sm text-blue-600 hover:underline">dprd.kabcontoh.go.id</a>
      </div>
    </div>

    <div id="badan" class="tab-content hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Badan Keuangan Daerah</h4>
        <p class="text-sm text-gray-600">Jl. Anggaran No. 8</p>
        <p class="text-sm text-gray-600">Telp: (0766) 789123</p>
        <a href="https://bakeuda.kabcontoh.go.id" class="text-sm text-blue-600 hover:underline">bakeuda.kabcontoh.go.id</a>
      </div>
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Bappeda</h4>
        <p class="text-sm text-gray-600">Jl. Pembangunan No. 3</p>
        <p class="text-sm text-gray-600">Telp: (0766) 456789</p>
        <a href="https://bappeda.kabcontoh.go.id" class="text-sm text-blue-600 hover:underline">bappeda.kabcontoh.go.id</a>
      </div>
    </div>

    <div id="dinas" class="tab-content hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Dinas Kesehatan</h4>
        <p class="text-sm text-gray-600">Jl. Sehat No. 21</p>
        <p class="text-sm text-gray-600">Telp: (0766) 112233</p>
        <a href="https://dinkes.kabcontoh.go.id" class="text-sm text-blue-600 hover:underline">dinkes.kabcontoh.go.id</a>
      </div>
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Dinas Pendidikan</h4>
        <p class="text-sm text-gray-600">Jl. Cerdas No. 15</p>
        <p class="text-sm text-gray-600">Telp: (0766) 334455</p>
        <a href="https://disdik.kabcontoh.go.id" class="text-sm text-blue-600 hover:underline">disdik.kabcontoh.go.id</a>
      </div>
    </div>

    <div id="kecamatan" class="tab-content hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Kecamatan Bengkalis</h4>
        <p class="text-sm text-gray-600">Jl. Merdeka No. 1</p>
        <p class="text-sm text-gray-600">Telp: (0766) 556677</p>
        <a href="https://bengkalis.kecamatan.go.id" class="text-sm text-blue-600 hover:underline">bengkalis.kecamatan.go.id</a>
      </div>
      <div class="bg-white p-4 rounded shadow hover:shadow-lg">
        <h4 class="font-bold text-green-800">Kecamatan Bantan</h4>
        <p class="text-sm text-gray-600">Jl. Bahari No. 2</p>
        <p class="text-sm text-gray-600">Telp: (0766) 998877</p>
        <a href="https://bantan.kecamatan.go.id" class="text-sm text-blue-600 hover:underline">bantan.kecamatan.go.id</a>
      </div>
    </div>
  </section>

  <script>
    function showTab(id) {
      const tabs = document.querySelectorAll('.tab-content');
      tabs.forEach(tab => tab.classList.add('hidden'));

      document.getElementById(id).classList.remove('hidden');

      const buttons = document.querySelectorAll('.tab-btn');
      buttons.forEach(btn => {
        btn.classList.remove('bg-green-200', 'text-green-800');
        btn.classList.add('bg-gray-100', 'text-gray-700');
      });

      const activeBtn = [...buttons].find(btn => btn.innerText.toLowerCase().includes(id));
      if (activeBtn) {
        activeBtn.classList.add('bg-green-200', 'text-green-800');
        activeBtn.classList.remove('bg-gray-100', 'text-gray-700');
      }
    }
  </script>





