<header class="sticky top-0 bg-green-900 shadow-md z-50 w-full">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      
      <!-- Logo -->
<div class="flex items-center ">
  <img src="{{ asset('img/logo.jpg') }}" alt="Logo Desa" class="h-10 w-10 rounded-full bg-white p-1">
  <div class="ml-3 leading-tight text-white">
    <strong>Desa Wonosari</strong><br>
    <span class="text-sm">Kabupaten Pasuruan</span>
  </div>
</div>


      <!-- TENGAH (search bar) -->
      <div class="flex-grow mx-6 max-w-md">
        <form action="/search" method="GET" class="w-full">
          <div class="relative">
            <input 
              type="text" 
              name="cari" 
              placeholder="Cari Aduan.." 
              class="w-full rounded-full bg-white/40 backdrop-blur-none text-yellow-300 pl-4 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-green-800"
            />
            <button 
              type="submit" 
              class="absolute right-2 top-1/2 -translate-y-1/2 text-white hover:text-green-300"
            >
              🔍
            </button>
          </div>
        </form>
      </div>

      <!-- KANAN (dropdown menu buatan sendiri) -->
      <div class="relative group">
        <button 
          class="flex items-center justify-center w-10 h-10 rounded-full bg-green-600 hover:bg-green-700 text-white"
        >
          👤
        </button>

        <!-- Dropdown -->
        <div
          class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg opacity-0 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 ease-out transform scale-95 group-hover:scale-100 z-10"
        >
          <div class="py-2">
            @can('petugas')
            <a href="/" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-600 hover:text-white rounded">
              🧑‍💼 User
            </a>
            @endcan
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button 
                type="submit" 
                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-green-600 hover:text-white rounded"
              >
                🚪 Logout
              </button>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</header>
