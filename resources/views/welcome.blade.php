<!-- resources/views/home.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Pengaduan Desa Wonosari</title>

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <!-- Tailwind CSS -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@include('partials.navbar')
<body class="font-poppins">

<header id="header" class="fixed top-0 w-full z-50 bg-green-900 transition-all duration-300">
  <div class="container mx-auto flex items-center justify-between py-4 px-6">

    <!-- Kiri: Logo -->
    <div class="flex items-center space-x-3">
      <img src="{{ asset('img/logo-desa.png') }}" alt="Logo Desa" class="h-10 w-10 rounded-full bg-white p-1">
      <div class="leading-tight text-white">
        <strong>Desa Wonosari</strong><br>
        <span class="text-sm">Kabupaten Pasuruan</span>
      </div>
    </div>

    <!-- Tengah: Navigasi -->
    <div class="hidden md:flex justify-center space-x-6 font-bold text-yellow-400 text-sm">
      <a href="#" class="hover:text-white">HOME</a>
      <a href="#profil" class="hover:text-white">PROFIL DESA</a>
    </div>

    <!-- Kanan: Masuk & Daftar -->
    <div class="flex space-x-4 text-sm font-bold text-yellow-400">
      <a href="{{ route('login') }}" class="hover:text-white">MASUK</a>
      <a href="#" class="hover:text-white">DAFTAR</a>
    </div>
  </div>
</header>

<section id="home" class="relative h-screen bg-cover bg-center flex items-center justify-start px-10" style="background-image: url('{{ asset('img/pendopo1.svg') }}');">
  <div class="absolute inset-0 bg-green-700 opacity-60 z-0"></div>
  <div class="relative z-10 text-left text-white max-w-xl">
    <h1 class="text-4xl md:text-4xl font-extrabold mb-4">
      <span class="text-yellow-400">WEBSITE</span> LAYANAN<br>
      PENGADUAN MASYARAKAT<br>DESA WONOSARI
    </h1>
    <p class="text-lg md:text-xl mb-6">Kecamatan Gondangwetan, Kabupaten Pasuruan</p>
    <div class="flex space-x-4">
      <a href="{{ route('login') }}" class="px-6 py-3 bg-white opacity-35 text-black rounded-full font-bold hover:bg-yellow-500 transition">Ajukan Pengaduan</a>
      <a href="{{ route('login') }}" class="px-6 py-3 bg-green-700 rounded-full font-bold hover:bg-green-800 transition">Cek Status</a>
    </div>
  </div>
</section>

<!-- Sambutan Kepala Desa -->
<section id="profil" class="py-20 px-6 md:px-20 bg-white">
  <div class="border-2 border-yellow-700 rounded-2xl p-8 flex flex-col md:flex-row items-center bg-white">
    <div class="flex-1 md:pr-12">
      <h2 class="text-green-900 font-bold text-2xl mb-2">ITAH PURNAMASARI</h2>
      <p class="text-yellow-600 font-semibold mb-4">Kepala Desa Wonosari</p>
      <p class="text-green-700 text-base mb-4">
        <strong class="font-semibold">Selamat datang di Website Layanan Pengaduan Desa Wonosari!</strong><br>
        Website ini hadir sebagai sarana informasi dan layanan pengaduan masyarakat Desa Wonosari. Melalui platform ini, warga dapat menyampaikan keluhan dan aspirasi secara mudah dan transparan.
      </p>
      <p class="text-green-700 text-base mb-4">
        Kami berharap layanan ini dapat menjadi wadah bagi warga untuk menyampaikan keluhan maupun saran secara mudah, dan transparan. Setiap laporan yang masuk akan kami tindak lanjuti demi menciptakan tata kelola pemerintahan desa yang lebih responsif dan terpercaya.
      </p>
      <p class="text-green-700 text-base">
        Terima kasih atas kunjungan Anda. Mari bersama-sama membangun Desa Wonosari yang lebih maju, terbuka, dan partisipatif.
      </p>
    </div>
    <div class="flex-shrink-0 mt-10 md:mt-0 md:ml-12 relative w-60 h-72">
      <div class="absolute inset-0 bg-yellow-100 rounded-[50%/40%]"></div>
      <img src="{{ asset('img/kades.svg') }}" alt="Kepala Desa" class="relative w-60 h-72 object-cover rounded-[50%/40%] border-4 border-white shadow-lg">
    </div>
  </div>
</section>

<!-- Prosedur Kerja -->
<section id="pengaduan" class="py-16 bg-green-400 px-6 md:px-20">
  <h2 class="text-center text-2xl font-bold mb-12">
    PROSEDUR KERJA <span class="text-yellow-400">LAYANAN PENGADUAN</span>
  </h2>
  <div class="bg-gray-100 p-8 rounded-2xl">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      @foreach ([
        ['img' => 'cara1.svg', 'label' => 'KIRIM PENGADUAN'],
        ['img' => 'cara2.svg', 'label' => 'VERIFIKASI ADMIN'],
        ['img' => 'cara3.svg', 'label' => 'TINDAK LANJUT'],
        ['img' => 'cara4.svg', 'label' => 'PENGADUAN SELESAI']
      ] as $step)
        <div>
          <img src="{{ asset('img/' . $step['img']) }}" class="mx-auto w-16 h-16 mb-4" alt="{{ $step['label'] }}">
          <p class="font-semibold text-base">{{ $step['label'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Detail Prosedur -->
<div class="space-y-12 max-w-3xl mx-auto">
  @php
    $details = [
      ['img' => 'cara1.svg', 'title' => 'KIRIM PENGADUAN', 'desc' => 'Warga menyampaikan keluhan melalui formulir yang tersedia di website. Klik form <span class="font-bold">Ajukan Pengaduan</span>.'],
      ['img' => 'cara2.svg', 'title' => 'VERIFIKASI ADMIN', 'desc' => 'Admin desa memeriksa keabsahan dan kelengkapan laporan yang masuk.'],
      ['img' => 'cara3.svg', 'title' => 'DIPROSES', 'desc' => 'Pengaduan diteruskan ke pihak terkait untuk ditindaklanjuti sesuai jenis kasus.'],
      ['img' => 'cara4.svg', 'title' => 'PENGADUAN SELESAI', 'desc' => 'Setelah diselesaikan, warga dapat melihat status pengaduan dan memberikan tanggapan.']
    ];
  @endphp

  @foreach ($details as $item)
    <div class="flex items-start">
      <img src="{{ asset('img/' . $item['img']) }}" class="w-16 h-16 mr-6" alt="{{ $item['title'] }}">
      <div>
        <h3 class="font-bold text-green-600 text-lg mb-2">{{ $item['title'] }}</h3>
        <p class="text-gray-700 text-base">{!! $item['desc'] !!}</p>
      </div>
    </div>
  @endforeach
</div>

<!-- Struktur Organisasi -->
<section class="py-16 px-6 md:px-20">
  <div class="border rounded-xl p-8 bg-white">
    <h2 class="text-center text-2xl font-bold mb-8">STRUKTUR ORGANISASI DAN TATA KERJA</h2>
    <img src="{{ asset('img/strukturdesa.svg') }}" alt="Struktur Organisasi" class="w-full rounded-lg mx-auto">
  </div>
</section>

</body>
</html>
