@extends('layouts.main') 
@section('container')

{{-- jQuery UI untuk datepicker --}}
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

{{-- Wrapper full screen --}}
<div class="relative min-h-screen flex items-center justify-center font-[Poppins]">

  {{-- Background Image & Overlay --}}
  <img src="{{ asset('img/pendopo2.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover z-0" loading="eager">
  <div class="absolute inset-0 bg-green-900/60 z-10"></div>
  <div class="relative z-10 w-full max-w-2xl bg-white/20 backdrop-blur-xl border border-white/30 shadow-2xl rounded-2xl p-4 md:p-6">
    
    {{-- Logo --}}
    <div class="flex justify-center mb-4">
     <img src="{{ asset('img/logo.jpg') }}" alt="Logo Desa" class="w-16 h-16 rounded-full bg-white shadow-md p-2 ">
    </div>

    <h2 class="text-xl font-bold text-white text-center mb-6 drop-shadow">Form Registrasi Akun Masyarakat</h2>

    <form action="/register" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-white text-sm">
      @csrf

      {{-- Nama --}}
      <div>
        <input type="text" name="name" id="name" required value="{{ old('name') }}"
          placeholder="Nama Lengkap"
          class="w-full px-3 py-2 text-sm rounded-lg bg-white/30 text-black placeholder-white focus:outline-none focus:ring-2 focus:ring-green-700 @error('name') border border-red-500 @enderror">
        @error('name')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- NIK --}}
      <div>
       <input type="number" name="nik" id="nik" required value="{{ old('nik') }}"
  placeholder="NIK"
  class="appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none
         w-full px-3 py-2 text-sm rounded-lg bg-white/30 text-black placeholder-white 
         focus:outline-none focus:ring-2 focus:ring-green-700 
         @error('nik') border border-red-500 @enderror">
 </div>

      {{-- Tanggal Lahir --}}
      <div>
        <input type="text" name="tgl_lahir" id="tgl_lahir" required placeholder="Tanggal Lahir"
          class="w-full px-3 py-2 text-sm rounded-lg bg-white/30 text-black placeholder-white focus:outline-none focus:ring-2 focus:ring-green-700 @error('tgl_lahir') border border-red-500 @enderror">
        @error('tgl_lahir')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Umur --}}
      <div>
        <input type="text" name="umur" id="umur" required readonly placeholder="Umur"
          class="w-full px-3 py-2 text-sm rounded-lg bg-white/30 text-black placeholder-white focus:outline-none focus:ring-2 focus:ring-green-700 @error('umur') border border-red-500 @enderror">
        @error('umur')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Username --}}
      <div>
        <input type="text" name="username" id="username" required value="{{ old('username') }}"
          placeholder="Username"
          class="w-full px-3 py-2 text-sm rounded-lg bg-white/30 text-black placeholder-white focus:outline-none focus:ring-2 focus:ring-green-700 @error('username') border border-red-500 @enderror">
        @error('username')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Email --}}
      <div>
        <input type="email" name="email" id="email" required value="{{ old('email') }}"
          placeholder="Email"
          class="w-full px-3 py-2 text-sm rounded-lg bg-white/30 text-black placeholder-white focus:outline-none focus:ring-2 focus:ring-green-700 @error('email') border border-red-500 @enderror">
        @error('email')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Password --}}
      <div class="md:col-span-2">
        <input type="password" name="password" id="password" required placeholder="Password"
          class="w-full px-3 py-2 text-sm rounded-lg bg-white/30 text-black placeholder-white focus:outline-none focus:ring-2 focus:ring-green-700 @error('password') border border-red-500 @enderror">
        @error('password')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Tombol --}}
      <div class="md:col-span-2">
        <button type="submit"
          class="w-full bg-green-700 hover:bg-green-800 text-white text-sm font-semibold py-2 rounded-full transition-all shadow-md">
          Register
        </button>
        <p class="text-center text-xs text-white mt-3">
          Sudah punya akun? <a href="/login" class="text-yellow-300 hover:underline font-semibold">Login disini</a>
        </p>
      </div>
    </form>
  </div>
</section>

<script>
  $(function () {
    $("#tgl_lahir").datepicker({
      changeMonth: true,
      changeYear: true,
      dateFormat: "dd/mm/yy",
      yearRange: "-100:+0",
      onSelect: function (dateText) {
        const today = new Date();
        const parts = dateText.split('/');
        const birthDate = new Date(parts[2], parts[1] - 1, parts[0]);
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
          age--;
        }
        $("#umur").val(age);
      }
    });
  });
</script>

@endsection
