@extends ('layouts.main')

@include('partials.navbar')
 @vite(['resources/css/app.css', 'resources/js/app.js'])
@section('container')
<section id="home" class="relative h-screen flex items-center justify-start px-10 overflow-hidden">
  {{-- Background Gambar --}}
  <img src="{{ asset('img/pendopo2.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover z-0" loading="eager">

  {{-- Overlay transparan warna hijau gelap --}}
  <div class="absolute inset-0 bg-green-900/60 z-10"></div>

  {{-- Konten di atas background --}}
  <div class="relative z-20 text-left text-white max-w-xl">
    <h1 class="text-3xl md:text-4xl font-extrabold mb-4 leading-snug">
      <span class="text-yellow-400">WEBSITE</span> LAYANAN<br>
      PENGADUAN MASYARAKAT<br>
      DESA WONOSARI
    </h1>
    <p class="text-base md:text-lg mb-6">Kecamatan Gondangwetan, Kabupaten Pasuruan</p>
   <div class="flex flex-wrap gap-4">
  @auth
    {{-- Jika sudah login --}}
    <a href="/dashboard" 
       class="px-6 py-3 bg-white/20 backdrop-blur-md text-white border border-white/30 rounded-full font-semibold hover:bg-white/20 hover:text-yellow-300 transition duration-300 shadow-md">
      Ajukan Pengaduan
    </a>
    <a href="/status" 
       class="px-6 py-3 bg-green-900/40 backdrop-blur-md text-white border border-white/30 rounded-full font-semibold hover:bg-white/20 hover:text-yellow-300 transition duration-300 shadow-md">
      Cek Status
    </a>
  @else
    {{-- Jika belum login --}}
    <a href="{{ route('login') }}" 
       class="px-6 py-3 bg-white/20 backdrop-blur-md text-white border border-white/30 rounded-full font-semibold hover:bg-white/20 hover:text-yellow-300 transition duration-300 shadow-md">
      Ajukan Pengaduan
    </a>
    <a href="{{ route('login') }}" 
       class="px-6 py-3 bg-green-900/40 backdrop-blur-md text-white border border-white/30 rounded-full font-semibold hover:bg-white/20 hover:text-yellow-300 transition duration-300 shadow-md">
      Cek Status
    </a>
  @endauth
</div>


  </div>
</section>


<!-- Prosedur Kerja -->
<section id="pengaduan" >
  <div class="bg-gray-100 p-8 rounded-2xl">
    <h2 class="text-center text-2xl font-bold mb-6">
    PROSEDUR KERJA <span class="text-yellow-400">LAYANAN PENGADUAN</span>
  </h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 bg-lime-300/35 text-center">
      
      @foreach ([
        ['img' => 'cara1.svg', 'label' => 'KIRIM PENGADUAN'],
        ['img' => 'cara2.svg', 'label' => 'VERIFIKASI ADMIN'],
        ['img' => 'cara3.svg', 'label' => 'TINDAK LANJUT'],
        ['img' => 'cara4.svg', 'label' => 'PENGADUAN SELESAI']
      ] as $index => $step)
        <div
          class="step-box cursor-pointer transform transition duration-300 hover:scale-105 hover:-translate-y-1 bg-lime-300/30 p-6 rounded-xl shadow-md"
          data-step="{{ $index }}"
        >
          <img src="{{ asset('img/' . $step['img']) }}" class="mx-auto w-16 h-16 mb-4" alt="{{ $step['label'] }}">
          <p class="font-semibold text-base text-green-800">{{ $step['label'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Info Login untuk Pengaduan -->
<section class="my-8 px-4">
  <div class="flex items-center gap-4 w-full max-w-3xl">
    <!-- Kotak kuning kiri -->
    <div class="bg-[#D6C940] rounded-md py-3 px-10 shadow-sm w-fit">
      <p class="text-black text-sm md:text-base font-medium">
        <span class="font-bold text-green-900">Login</span> terlebih dahulu untuk pengajuan aduan!
      </p>
    </div>

    <!-- Tombol login kanan -->
    <a href="{{ route('login') }}"
       class="bg-green-800 hover:bg-green-900 text-white text-sm md:text-base font-semibold px-6 py-3 rounded-md shadow-md transition">
      Login
    </a>
  </div>
</section>
<!-- Kategori Pengaduan -->
<section id="kategori" class="py-10 px-6 md:px-10">
  <h2 class="text-center text-2xl font-bold mb-6 text-green-900">
    KATEGORI <span class="text-yellow-400">PENGADUAN</span>
  </h2>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-lime-300/20 p-6 rounded-2xl shadow-md">
    <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
      <h3 class="text-green-800 font-bold text-lg mb-2">Infrastruktur</h3>
      <p class="text-gray-700 text-sm">Meliputi jalan rusak, jembatan, saluran air, dan fasilitas umum lainnya yang membutuhkan perbaikan atau pembangunan.</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
      <h3 class="text-green-800 font-bold text-lg mb-2">Sosial</h3>
      <p class="text-gray-700 text-sm">Pengaduan yang berkaitan dengan ketertiban umum, bantuan sosial, konflik warga, atau isu sosial lainnya.</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
      <h3 class="text-green-800 font-bold text-lg mb-2">Lingkungan</h3>
      <p class="text-gray-700 text-sm">Masalah seperti sampah, banjir, pencemaran lingkungan, dan pelanggaran terhadap kelestarian lingkungan desa.</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
      <h3 class="text-green-800 font-bold text-lg mb-2">Pelayanan</h3>
      <p class="text-gray-700 text-sm">Menyangkut pelayanan desa yang kurang maksimal, seperti pelayanan administrasi, kesehatan, dan kependudukan.</p>
    </div>
  </div>
</section>



<!-- History Foto Perbaikan -->
<section id="history-perbaikan" class="py-8 px-4 md:px-20 bg-white rounded-2xl mt-12 shadow-md max-w-7xl mx-auto">
  <h2 class="text-2xl font-bold text-green-900 mb-10 text-center">
    GALERI DOKUMENTASI
  </h2>

  <div class="flex items-center">
    <button onclick="scrollGaleri(-300)" class="text-2xl px-2">&lt;</button>

    <div id="galeri-scroll" class="overflow-x-auto whitespace-nowrap space-x-4 cursor-grab">
      @foreach ($galeris as $item)
        <div class="inline-block align-top bg-gray-50 rounded-xl shadow hover:shadow-lg transition p-4 w-64">
          <img
            src="{{ asset('storage/' . $item->foto) }}"
            alt="Foto Perbaikan"
            class="rounded-lg w-full h-48 object-cover mb-4 cursor-pointer"
            loading="lazy"
            onclick="openModal('{{ asset('storage/' . $item->foto) }}', '{{ $item->keterangan }}')"
            onerror="this.src='{{ asset('img/placeholder.png') }}'"
          >
          <p class="text-green-800 font-medium text-sm md:text-base">{{ $item->keterangan }}</p>
        </div>
      @endforeach
    </div>

    <button onclick="scrollGaleri(300)" class="text-2xl px-2">&gt;</button>
  </div>
</section>

<!-- Modal --> 
<div id="imageModal" class="fixed inset-0 bbg-white/30 backdrop-blur flex items-center justify-center z-50 hidden">
  <div class="bg-lime-200 rounded-lg p-6 max-w-md w-full relative">
    <button onclick="closeModal()" class="absolute top-2 right-3 text-gray-600 text-xl">&times;</button>
    
    <!-- Tambah class zoomable -->
    <img id="modalImage" src="" alt="Foto Detail" class="w-full h-auto rounded mb-4 cursor-zoom-in transition-transform duration-300" onclick="toggleZoom(this)">
    
    <p id="modalKeterangan" class="text-black text-center text-base md:text-lg"></p>
  </div>
</div>

<style>
  .zoomed {
    transform: scale(1.8); /* sesuaikan ukuran zoom */
    cursor: zoom-out;
  }
</style>

<script>
  function openModal(src, keterangan) {
    const img = document.getElementById('modalImage');
    img.src = src;
    img.classList.remove('zoomed');
    img.classList.add('cursor-zoom-in');
    document.getElementById('modalKeterangan').textContent = keterangan;
    document.getElementById('imageModal').classList.remove('hidden');
  }

  function closeModal() {
    document.getElementById('imageModal').classList.add('hidden');
  }

  function toggleZoom(img) {
    img.classList.toggle('zoomed');
    if (img.classList.contains('zoomed')) {
      img.classList.replace('cursor-zoom-in', 'cursor-zoom-out');
    } else {
      img.classList.replace('cursor-zoom-out', 'cursor-zoom-in');
    }
  }

  function scrollGaleri(val) {
    document.getElementById('galeri-scroll').scrollBy({
      left: val,
      behavior: 'smooth'
    });
  }

  function openModal(src, keterangan) {
    document.getElementById('modalImage').src = src;
    document.getElementById('modalKeterangan').textContent = keterangan;
    document.getElementById('imageModal').classList.remove('hidden');
  }

  function closeModal() {
    document.getElementById('imageModal').classList.add('hidden');
  }
</script>

</section>




@section('footer')
  @include('partials.footer')
@endsection
