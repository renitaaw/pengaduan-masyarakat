<footer class="bg-gray-200 text-gray-800 pt-6 pb-4 mt-8 shadow-inner">
  <div class="max-w-screen-xl mx-auto flex flex-col md:flex-row justify-between items-center px-6 gap-6">

    <!-- Kiri: Kontak -->
    <div class="text-left space-y-2 w-full md:w-1/2">
      <div class="flex items-center gap-2">
        <img src="{{ asset('img/ig.png') }}" alt="Instagram" class="w-5 h-5">
        <a href="https://www.instagram.com/desawonosari" target="_blank" class="hover:underline text-sm">@desawonosari</a>
      </div>
      <div class="flex items-center gap-2">
        <img src="{{ asset('img/call.png') }}" alt="Telepon" class="w-5 h-5">
        <span class="text-sm">0343-123456</span>
      </div>
      <div class="flex items-center gap-2">
        <img src="{{ asset('img/gmail.png') }}" alt="Email" class="w-5 h-5">
        <span class="text-sm">desawonosari@gmail.com</span>
      </div>
      <div class="flex items-center gap-2">
        <img src="{{ asset('img/home.svg') }}" alt="Alamat" class="w-5 h-5">
        <span class="text-sm">Jl. Melati No.12, Desa Wonosari, Kec. Gondangwetan</span>
      </div>
    </div>

    <!-- Kanan: Logo + Teks + Slogan -->
    <div class="w-full md:w-1/2 flex flex-col md:items-end items-center text-center md:text-left space-y-2">
      <div class="flex items-center space-x-4">
        <img src="{{ asset('img/logo.jpg') }}" alt="Logo Desa" class="h-20 w-20 rounded-full bg-white p-1 object-cover shadow-md">
        <div>
          <p class="text-lg font-semibold text-green-900">Desa Wonosari Maju!</p>
          <p class="text-sm text-gray-600 italic">Bersama membangun desa yang lebih baik.</p>
        </div>
      </div>
    </div>

  </div>

  <!-- Copyright Tengah -->
  <div class="mt-6 border-t border-gray-300 pt-2 text-center">
    <p class="text-xs text-gray-500">&copy; {{ date('Y') }} Desa Wonosari</p>
  </div>
</footer>
