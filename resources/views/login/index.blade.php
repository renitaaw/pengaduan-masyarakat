@extends('layouts.main')

@section('container')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

{{-- Wrapper full screen --}}
<div class="relative min-h-screen flex items-center justify-center font-[Poppins]">

  {{-- Background Image & Overlay --}}
  <img src="{{ asset('img/pendopo2.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover z-0" loading="eager">
  <div class="absolute inset-0 bg-green-900/60 z-10"></div>

  {{-- Card --}}
  <div class="relative z-20 w-full max-w-3xl bg-white/20 backdrop-blur-md rounded-2xl shadow-xl flex flex-col md:flex-row overflow-hidden animate-fade-in border border-white/30 mx-4">

    {{-- Kolom Kiri --}}
    <div class="w-full md:w-1/2 p-8 flex flex-col justify-center items-center text-center bg-white/10">
      <img src="{{ asset('img/logo.jpg') }}" alt="Logo Desa" class="w-28 h-28 rounded-full bg-white shadow-md p-2 mb-5">
      <h2 class="text-2xl font-bold text-green-900">Selamat Datang</h2>
      <p class="text-green-800 mt-1 text-base">Sistem Informasi Layanan Pengaduan Masyarakat Desa Wonosari</p>
    </div>

    {{-- Kolom Kanan --}}
    <div class="w-full md:w-1/2 p-6 md:p-8">
      <h2 class="text-xl font-bold text-green-900 mb-4 text-center animate-slide-down">Login</h2>

      @if (session()->has('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded text-sm">
          {{ session('success') }}
        </div>
      @endif
      @if (session()->has('loginError'))
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-800 rounded text-sm">
          {{ session('loginError') }}
        </div>
      @endif

      <form action="/login" method="POST" class="space-y-4">
        @csrf
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
          class="w-full px-4 py-2 rounded-lg bg-gray-100 focus:outline-none focus:ring-2 focus:ring-yellow-400 text-sm @error('email') border border-red-500 @enderror" required>
        @error('email')
          <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror

        <input type="password" name="password" placeholder="Password"
          class="w-full px-4 py-2 rounded-lg bg-gray-100 focus:outline-none focus:ring-2 focus:ring-yellow-400 text-sm" required>

        <div class="flex items-center text-sm text-gray-700">
          <input type="checkbox" id="remember" class="mr-2">
          <label for="remember">Ingat saya</label>
        </div>

        <button type="submit"
          class="w-full bg-green-900 hover:bg-green-800 text-white font-semibold py-2 rounded-full transition duration-300 text-sm">
         Login
        </button>

        <p class="text-center text-sm text-white ">
          Belum punya akun? <a href="/register" class="text-yellow-300 hover:underline font-semibold">Daftar Sekarang</a>
        </p>
      </form>
    </div>
  </div>
</div>

{{-- Animasi --}}
<style>
  @keyframes fade-in {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
  }

  @keyframes slide-down {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .animate-fade-in {
    animation: fade-in 0.4s ease-out both;
  }

  .animate-slide-down {
    animation: slide-down 0.4s ease-out both;
  }
</style>
@endsection
