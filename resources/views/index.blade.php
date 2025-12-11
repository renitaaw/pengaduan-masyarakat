@extends('layouts.main')

@include('partials.navbar')

@section('container')

<!-- Header -->
<div class="container mx-auto mt-10 px-4">
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="text-center mb-2">
        <h1 class="text-3xl font-bold text-yellow-600">Formulir Pengaduan Online Masyarakat Desa Wonosari</h1>
        <p class="text-gray-600 mt-2">Sampaikan Pengaduan Anda ke Pemerintah Desa Wonosari</p>
        <hr class="mt-4 border-gray-300 w-1/2 mx-auto">
    </div>
</div>

<!-- Form + Prosedur Section -->
<section class="max-w-7xl mx-auto px-4 py-4 grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

  <!-- Form Pengaduan -->
  <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 transition-all duration-300 hover:shadow-2xl">
    <form action="/posts" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      <!-- Judul -->
      <div>
        <label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">📝 Judul Pengaduan</label>
        <input type="text" name="judul" id="judul" placeholder="Contoh: Jalan Rusak di RT 3"
          class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-yellow-500 focus:outline-none transition @error('judul') border-red-500 @enderror"
          required autofocus value="{{ old('judul') }}">
        @error('judul')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Isi -->
      <div>
        <label for="isi" class="block text-sm font-semibold text-gray-700 mb-2">🧾 Isi Aduan</label>
        <textarea name="isi" id="isi" rows="5" placeholder="Tuliskan detail aduan Anda di sini..."
          class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-yellow-500 focus:outline-none transition @error('isi') border-red-500 @enderror"
          required>{{ old('isi') }}</textarea>
        @error('isi')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Kategori -->
      <div>
        <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">📂 Kategori Aduan</label>
        <select name="category_id" id="category"
          class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-yellow-500 focus:outline-none transition"
          required>
          <option disabled selected>--- Pilih Kategori ---</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
          @endforeach
        </select>
        @error('category')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Upload & Submit -->
      <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
        <div class="w-full sm:w-2/3">
          <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">🖼️ Upload Bukti Gambar <span class="text-gray-500 text-xs font-normal ml-2">(Maksimal 2 MB)</span> </label>
          <input type="file" id="image" name="image"
              class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
               file:rounded-lg file:border-0
               file:text-sm file:font-semibold
               file:bg-yellow-50 file:text-yellow-700
               hover:file:bg-yellow-100
               border border-gray-300 rounded-lg @error('image') border-red-500 @enderror">
    </div>
          @error('image')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
    

        <div class="w-full sm:w-auto mt-4 sm:mt-6">
          <button type="submit"
            class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 transition duration-300 shadow-md w-full sm:w-auto">
            Kirim 
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Prosedur Pengaduan -->
  <div class="space-y-6">
    <h2 class="text-xl font-bold text-green-700 mb-2">Prosedur Pengaduan</h2>
    @php
      $details = [
        ['img' => 'cara1.svg', 'title' => 'KIRIM PENGADUAN', 'desc' => 'Warga menyampaikan keluhan melalui formulir yang tersedia di website. Klik form <span class="font-bold">Ajukan Pengaduan</span>.'],
        ['img' => 'cara2.svg', 'title' => 'VERIFIKASI ADMIN', 'desc' => 'Admin desa memeriksa keabsahan dan kelengkapan laporan yang masuk.'],
        ['img' => 'cara3.svg', 'title' => 'DIPROSES', 'desc' => 'Pengaduan diteruskan ke pihak terkait untuk ditindaklanjuti sesuai jenis kasus.'],
        ['img' => 'cara4.svg', 'title' => 'PENGADUAN SELESAI', 'desc' => 'Setelah diselesaikan, warga dapat melihat status pengaduan dan memberikan tanggapan.']
      ];
    @endphp

    @foreach ($details as $item)
      <div class="bg-lime-300/35 p-5 rounded-xl shadow border hover:shadow-lg transition">
        <div class="flex items-start">
          <img src="{{ asset('img/' . $item['img']) }}" class="w-14 h-14 mr-2" alt="{{ $item['title'] }}">
          <div>
            <h3 class="text-base font-bold text-green-700 mb-1">{{ $item['title'] }}</h3>
            <p class="text-gray-700 text-sm">{!! $item['desc'] !!}</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>

@endsection

@section('footer')
  @include('partials.footer')
@endsection
