@extends('admin.layouts.main')

@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('content')
@include('admin.layouts.navbar')

<div class="flex min-h-screen bg-lime-300/30">
  <!-- Sidebar -->
  <aside class="w-64 bg-white border-r border-gray-300">
    @include('admin.layouts.link')
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6">
    <div class="flex flex-wrap items-center justify-between border-b border-gray-300 pb-4 mb-6">
      <h1 class="text-2xl font-semibold text-gray-800">Belum Diproses</h1>
    </div>

    {{-- Notifikasi sukses --}}
    @if (session()->has('success'))
    <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-700 px-4 py-3 relative">
      {{ session('success') }}
      <button type="button" class="absolute top-2 right-2 text-green-800" onclick="this.parentElement.remove()">✕</button>
    </div>
    @endif

    @if (session()->has('sukses'))
    <div class="mb-4 rounded bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 relative">
      {{ session('sukses') }}
      <button type="button" class="absolute top-2 right-2 text-yellow-800" onclick="this.parentElement.remove()">✕</button>
    </div>
    @endif

    <h3 class="text-xl font-medium mb-2">Laporan Belum Diproses</h3>
    <p class="mb-4 text-gray-600">Jumlah laporan belum diproses: {{ $posts->count() }}</p>

    <div class="overflow-x-auto">
      @if ($posts->count())
        @include('admin.partials.table')
      @else
        <p class="text-gray-500 text-sm italic">Tidak ada laporan yang belum diproses saat ini.</p>
      @endif
    </div>
  </main>
</div>

{{-- Modal Gambar --}}
@include('admin.partials.image-modal')
@endsection
