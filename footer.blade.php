  <!-- FOOTER -->
  <footer class="bg-green-900 text-white pt-12 pb-6">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10">

      <!-- Logo & Deskripsi -->
      <div>
        <h1 class="text-xl font-bold mb-2">Kabupaten Bengkalis</h1>
        <p class="text-sm text-gray-200">Portal resmi layanan informasi dan digitalisasi pelayanan publik Kabupaten Bengkalis.</p>
        <div class="flex gap-3 mt-4">
          <a href="#" class="hover:text-yellow-400 text-lg">🌐</a>
          <a href="#" class="hover:text-yellow-400 text-lg">🐦</a>
          <a href="#" class="hover:text-yellow-400 text-lg">▶️</a>
          <a href="#" class="hover:text-yellow-400 text-lg">📷</a>
        </div>
      </div>

      <!-- Navigasi -->
      <div>
        <h4 class="font-semibold text-lg mb-3">Navigasi Cepat</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-yellow-400 transition">PPID</a></li>
          <li><a href="#" class="hover:text-yellow-400 transition">SOP Pelayanan</a></li>
          <li><a href="#" class="hover:text-yellow-400 transition">Aplikasi Daerah</a></li>
          <li><a href="#" class="hover:text-yellow-400 transition">Berita & Informasi</a></li>
          <li><a href="#" class="hover:text-yellow-400 transition">Layanan Publik</a></li>
        </ul>
      </div>

      <!-- Kontak -->
      <div>
        <h4 class="font-semibold text-lg mb-3">Kontak Kami</h4>
        <ul class="text-sm space-y-1">
          <li>📍 Jl. Jendral Sudirman No.1, Bengkalis</li>
          <li>📧 info@bengkaliskab.go.id</li>
          <li>☎️ (0766) 123456</li>
          <li>🕒 Senin - Jumat: 08.00 - 16.00</li>
        </ul>
      </div>

      <!-- Newsletter atau Link Penting -->
      <div>
        <h4 class="font-semibold text-lg mb-3">Berlangganan</h4>
        <p class="text-sm mb-3 text-gray-200">Dapatkan informasi terbaru seputar kabupaten dan layanan publik langsung ke email Anda.</p>
        <form class="flex gap-2">
          <input type="email" placeholder="Email anda" class="px-3 py-2 rounded text-black text-sm w-full">
          <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black px-4 py-2 text-sm rounded transition">Kirim</button>
        </form>
      </div>
    </div>

    <!-- Bottom Footer -->
    <div class="border-t border-green-700 mt-10 pt-4 text-center text-sm text-gray-300">
      &copy; 2025 Pemerintah Kabupaten Bengkalis. All rights reserved.
    </div>
  </footer>

  <script>
    function toggleMenu() {
      const menu = document.getElementById('mobileMenu');
      menu.classList.toggle('-translate-x-full');
    }


    document.addEventListener('click', function (e) {
      const allDropdowns = document.querySelectorAll('#mainNav details.dropdown');
      allDropdowns.forEach((dropdown) => {
        if (!dropdown.contains(e.target)) {
          dropdown.removeAttribute('open');
        }
      });


      if (e.target.closest('summary')) {
        const parent = e.target.closest('details');
        allDropdowns.forEach((dropdown) => {
          if (dropdown !== parent) {
            dropdown.removeAttribute('open');
          }
        });
      }
    });
  </script>

  <!-- Sisa konten tetap sama seperti sebelumnya -->
</body>
</html>
