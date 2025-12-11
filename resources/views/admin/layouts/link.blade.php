<nav id="sidebarMenu" class="w-64 min-h-screen bg-gray-100 border-r border-green-500 sticky top-0 pl-1 font-[Poppins]">  
  <div class="pt-4 px-0">
    <ul class="flex flex-col space-y-1">

      <li>
        <a href="/admin"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Admin') ? 'bg-green-200 text-green-800 font-semibold border-green-600' : 'text-gray-700 border-transparent hover:bg-green-100 hover:text-green-800' }} gap-2">
          <button class="bg-green-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-house-door"></i>
          </button> Dashboard
        </a>
      </li>

      

      <li>
        <a href="{{ route('galeri.index') }}"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Galeri') ? 'bg-green-200 text-green-800 font-semibold border-green-600' : 'text-gray-700 border-transparent hover:bg-green-100 hover:text-green-800' }} gap-2">
          <button class="bg-green-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-images"></i>
          </button> Dokumentasi
        </a>
      </li>

      <h6 class="mt-6 mb-1 px-3 text-xs font-semibold uppercase text-gray-500">Daftar Laporan</h6>

      <li>
        <a href="/laporan"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Laporan') ? 'bg-green-200 text-green-800 font-semibold border-green-600' : 'text-gray-700 border-transparent hover:bg-green-100 hover:text-green-800' }} gap-2">
          <button class="bg-green-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-file-richtext"></i>
          </button> Semua Laporan
        </a>
      </li>

      <li>
        <a href="/proses"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Diproses') ? 'bg-yellow-200 text-yellow-800 font-semibold border-yellow-600' : 'text-gray-700 border-transparent hover:bg-yellow-100 hover:text-yellow-800' }} gap-2">
          <button class="bg-yellow-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-arrow-repeat"></i>
          </button> Sedang Diproses
        </a>
      </li>

      <li>
        <a href="/selesai"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Selesai') ? 'bg-blue-200 text-blue-800 font-semibold border-blue-600' : 'text-gray-700 border-transparent hover:bg-blue-100 hover:text-blue-800' }} gap-2">
          <button class="bg-blue-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-patch-check"></i>
          </button> Selesai
        </a>
      </li>

      <li>
        <a href="/tolak"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Tolak') ? 'bg-red-200 text-red-800 font-semibold border-red-600' : 'text-gray-700 border-transparent hover:bg-red-100 hover:text-red-800' }} gap-2">
          <button class="bg-red-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-x-circle"></i>
          </button> Ditolak
        </a>
      </li>

      <h6 class="mt-6 mb-1 px-3 text-xs font-semibold uppercase text-gray-500">Daftar User</h6>

      <li>
        <a href="/masyarakat"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Masyarakat') ? 'bg-green-200 text-green-800 font-semibold border-green-600' : 'text-gray-700 border-transparent hover:bg-green-100 hover:text-green-800' }} gap-2">
          <button class="bg-green-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-person-circle"></i>
          </button> Masyarakat
        </a>
      </li>


       <li>
        <a href="/petugas"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Petugas') ? 'bg-green-200 text-green-800 font-semibold border-green-600' : 'text-gray-700 border-transparent hover:bg-green-100 hover:text-green-800' }} gap-2">
          <button class="bg-green-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-person-badge"></i>
          </button> Admin
        </a>
      </li>

      @can('admin')
      <h6 class="mt-6 mb-1 px-3 text-xs font-semibold uppercase text-gray-500">Tambah Admin</h6>
      <li>
        <a href="/tambah"
           class="flex items-center px-3 py-2 rounded border-l-4 {{ ($title==='Tambah Petugas') ? 'bg-green-200 text-green-800 font-semibold border-green-600' : 'text-gray-700 border-transparent hover:bg-green-100 hover:text-green-800' }} gap-2">
          <button class="bg-green-600 text-white rounded px-2 py-1 text-xs font-semibold flex items-center justify-center">
            <i class="bi bi-plus-square"></i>
          </button> Tambah Admin
        </a>
      </li>
      @endcan
    </ul>
  </div>
</nav>
