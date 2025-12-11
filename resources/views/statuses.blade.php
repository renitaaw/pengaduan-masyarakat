@extends('layouts.main')  
@include('partials.navbar')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('container')
<h1 class="text-center text-2xl font-extrabold my-10 text-green-800 tracking-tight animate-fade-in">
CEK STATUS PENGADUAN ANDA DISINI
</h1>

<div class="max-w-3xl mx-auto flex flex-col gap-6 px-4">
  @foreach ($statuses as $status)
    @php
      $statusIcon = match($status->slug) {
        'belum-diproses'    => '📄',
        'diproses' => '⏳',
        'selesai'  => '✅',
        'ditolak'  => '❌',
      };

      $colorClasses = match($status->slug) {
        'belum-diproses'   => 'bg-gray-50 text-gray-800 border-gray-300 hover:bg-gray-100',
        'diproses' => 'bg-yellow-50 text-yellow-800 border-yellow-300 hover:bg-yellow-100',
        'selesai'  => 'bg-green-50 text-green-800 border-green-300 hover:bg-green-100',
        'ditolak'  => 'bg-red-50 text-red-800 border-red-300 hover:bg-red-100',
       
      };
    @endphp

    <a href="/status/{{ $status->slug }}"
       class="flex items-center justify-between p-6 rounded-xl shadow border transition duration-300 hover:shadow-lg font-semibold text-lg {{ $colorClasses }}">
      <div class="flex items-center gap-4">
        <span class="text-3xl">{{ $statusIcon }}</span>
        <span>{{ $status->name }}</span>
      </div>
      <span class="text-sm text-gray-500">Klik untuk lihat progress pengaduan</span>
    </a>
  @endforeach
</div>
@endsection

@section('footer')
  @include('partials.footer')
@endsection
