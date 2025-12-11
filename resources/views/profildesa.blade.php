@extends('layouts.main')
@include('partials.navbar')
@vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- Pengenalan Desa -->
<section class="py-14 px-6 md:px-20 bg-lime-300/30 text-gray-800">
  <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
    
    <!-- Teks Tentang Desa -->
    <div>
      <h2 class="text-xl md:text-2xl bg-lime-300/30 font-bold text-green-800 mb-3">Tentang Desa Wonosari</h2>
      <p class="text-xs md:text-sm text-gray-700 leading-relaxed">
        Desa Wonosari terletak di Kecamatan Gondang Wetan, Kabupaten Pasuruan. Desa ini dikenal sebagai kawasan yang aktif dalam membangun lingkungan masyarakat yang peduli dan tanggap terhadap kebutuhan warganya. Website ini dibuat untuk memfasilitasi pengaduan masyarakat agar lebih transparan dan efisien.
      </p>
    </div>

    <!-- Video YouTube -->
    <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
      <iframe 
        class="w-full aspect-video"
        src="https://www.youtube.com/embed/fvEXVZwBIuM" 
        title="Video Profil Desa Wonosari"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
      </iframe>
    </div>
    
  </div>
</section>

<!-- Visi & Misi -->
<section class="py-12 px-6 md:px-20 ">
  <div class="max-w-4xl mx-auto space-y-6">

    <!-- Visi -->
    <div class="border-l-4 border-green-600 bg-white rounded-lg shadow p-4">
      <h3 class="text-base font-semibold text-green-700 mb-1">Visi</h3>
      <p class="text-xs leading-relaxed text-gray-700">
        Mewujudkan masyarakat yang aktif, peduli, dan berperan dalam menciptakan lingkungan yang aman, nyaman, dan berkeadilan melalui sistem pengaduan yang mudah dan transparan.
      </p>
    </div>

    <!-- Misi -->
    <div class="border-l-4 border-yellow-500 bg-white rounded-lg shadow p-4">
      <h3 class="text-base font-semibold text-yellow-600 mb-1">Misi</h3>
      <ul class="list-disc list-inside text-xs text-gray-700 space-y-1">
        <li>Menyediakan platform pengaduan yang ramah pengguna dan mudah diakses.</li>
        <li>Menjamin kerahasiaan dan keamanan data pelapor.</li>
        <li>Berkoordinasi dengan instansi untuk menindaklanjuti pengaduan.</li>
        <li>Mendorong partisipasi masyarakat dalam pengawasan sosial.</li>
        <li>Memberikan informasi perkembangan pengaduan secara transparan.</li>
      </ul>
    </div>

  </div>
</section>

<!-- Lokasi dan Struktur Organisasi -->
<section class="py-16 px-6 md:px-20 bg-white text-gray-800">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

    <!-- Lokasi -->
    <div>
      <h2 class="text-xl md:text-2xl font-bold text-green-800 mb-2">Lokasi <span class="text-yellow-500">Desa Wonosari</span></h2>
      <p class="text-xs text-gray-600 mb-3">
        Temukan lokasi kantor Desa Wonosari di Kecamatan Gondang Wetan, Kabupaten Pasuruan.
      </p>
      <div class="rounded-xl overflow-hidden shadow border-2 border-yellow-400 w-full h-[250px]">
        <iframe
          class="w-full h-full"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.115531972778!2d112.9133274!3d-7.7132217!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7c92e255e0695%3A0xe5d164172580fbde!2sWonosari%2C%20Kec.%20Gondang%20Wetan%2C%20Pasuruan%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1715691743000!5m2!1sid!2sid"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>

    <!-- Struktur Organisasi -->
    <div class="text-center">
      <h2 class="text-xl md:text-2xl font-bold text-green-800 mb-4">Struktur Organisasi Desa</h2>
      <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
        <img 
          src="/img/strukturdesa.svg" 
          alt="Struktur Organisasi Desa Wonosari" 
          class="w-full h-auto object-cover"
        />
      </div>
    </div>

  </div>
</section>

@section('footer')
  @include('partials.footer')
@endsection
