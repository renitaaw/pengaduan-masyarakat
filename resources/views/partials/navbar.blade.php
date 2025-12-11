<!-- Navbar -->
<nav class="bg-green-900 shadow-sm sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap justify-between items-center">
    
    <!-- Logo -->
    <div class="flex items-center space-x-3">
      <img src="{{ asset('img/logo.jpg') }}" alt="Logo Desa" class="h-10 w-10 rounded-full bg-white p-1">
      <div class="leading-tight text-white">
        <strong>Desa Wonosari</strong><br>
        <span class="text-sm">Kabupaten Pasuruan</span>
      </div>
    </div>

    <!-- Navigasi Utama -->
    <div class="hidden md:flex justify-center space-x-6 font-bold text-yellow-400 text-sm">
      <a href="/" class="{{ $title === 'Home' ? 'text-yellow-100 font-bold' : 'text-yellow-300 hover:text-white' }}">BERANDA</a>
      <a href="/profildesa" class="{{ $title === 'Profildesa' ? 'text-yellow-100 font-bold' : 'text-yellow-300 hover:text-white' }}">PROFIL DESA</a>
    
      @auth
        @cannot('admin')
          @can('user')
            <a href="/dashboard" class="{{ $title === 'Lapor' ? 'text-yellow-100 font-bold' : 'text-yellow-300 hover:text-white' }}">PENGADUAN</a>
          @endcan
          <a href="/history" class="{{ $title === 'All History' ? 'text-yellow-100 font-bold' : 'text-yellow-300 hover:text-white' }}">RIWAYAT</a>
          <a href="/status" class="{{ $title === 'Status Laporan' ? 'text-yellow-100 font-bold' : 'text-yellow-300 hover:text-white' }}">STATUS</a>
        @endcannot
      @endauth
    </div>

    <!-- Auth Section -->
    @auth
    <div class="relative ml-4">
      <button id="userMenuButton" onclick="toggleUserMenu()" class="flex items-center text-white font-medium hover:text-yellow-300 focus:outline-none">
        <i class="bi bi-person-circle mr-2"></i>{{ auth()->user()->username }}
        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <!-- Dropdown -->
      <div id="userDropdown" class="hidden absolute right-0 mt-2 w-40 bg-white rounded-md shadow-md z-50">
        <ul class="py-1 text-sm text-gray-700">
          @can('petugas')
          <li>
            <a href="/admin" class="block px-4 py-2 hover:bg-gray-100">
              <i class="bi bi-person-bounding-box mr-2"></i>Admin
            </a>
          </li>
          @endcan
          <li>
            <form action="/logout" method="POST">
              @csrf
              <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">
                <i class="bi bi-box-arrow-left mr-2"></i>Logout
              </button>
            </form>
          </li>
        </ul>
      </div>
    </div>
    @else
    <div class="flex space-x-2 ml-4">
      <a href="/login" class="px-4 py-2 font-bold bg-yellow-300 text-green-700 rounded hover:bg-yellow-500 text-sm">Login</a>
      <a href="/register" class="px-4 py-2 font-bold border border-yellow-500 text-yellow-300 rounded hover:bg-yellow-500 hover:text-white text-sm">Daftar</a>
    </div>
    @endauth

  </div>
</nav>

<!-- Script untuk toggle dropdown -->
<script>
  function toggleUserMenu() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('hidden');
  }

  // Tutup dropdown jika klik di luar
  document.addEventListener('click', function (e) {
    const button = document.getElementById('userMenuButton');
    const dropdown = document.getElementById('userDropdown');
    if (!button.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.classList.add('hidden');
    }
  });
</script>
