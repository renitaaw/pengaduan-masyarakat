@extends('layouts.main')    
@include('partials.navbar')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('container')
<h1 class="text-3xl font-extrabold text-center text-green-800 my-10 tracking-tight animate-fade-in">
    DAFTAR RIWAYAT PENGADUAN DAN TANGGAPAN
</h1>

@if (session()->has('success'))
<div class="mx-auto w-full max-w-2xl px-4">
  <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg shadow-sm relative mb-6">
    <p>{{ session('success') }}</p>
    <button type="button" class="absolute top-2 right-3 text-xl font-bold leading-none hover:text-red-500">&times;</button>
  </div>
</div>
@endif

@can('user')
<!-- Horizontal Scroll for Mobile -->
<div class="container mx-auto px-4 mb-10">
  <div class="overflow-x-auto whitespace-nowrap py-4 space-x-4 flex">
    @foreach ($posts as $post)
    <div class="relative group bg-white rounded-2xl shadow-md border border-gray-200 min-w-[300px] hover:shadow-2xl transition-transform transform hover:-translate-y-1 duration-300 animate-fade-in">
      <div class="absolute top-0 right-0 px-4 py-1 
        {{ optional($post->status)->name === 'Selesai' ? 'bg-green-700' : (optional($post->status)->name === 'Diproses' ? 'bg-yellow-500' : 'bg-gray-500') }}
        text-white text-xs font-semibold rounded-bl-lg">
        {{ optional($post->status)->name ?? 'Belum diproses' }}
      </div>
      <div class="p-5">
        <div class="flex items-center justify-between mb-3">
          <div>
            <h3 class="text-md font-semibold text-gray-800">
              <a href="/author/{{ $post->user->username }}" class="hover:underline">{{ $post->user->name }}</a>
            </h3>
            <p class="text-sm text-gray-500 italic">
              <a href="/status/{{ optional($post->status)->slug ?? '#' }}" class="hover:underline">
                {{ optional($post->status)->name ?? 'Belum diproses' }}
              </a>
            </p>
          </div>
          <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
        </div>
        <h4 class="text-lg font-bold text-green-800 mb-2">{{ $post->judul }}</h4>
        <p class="text-gray-600 text-sm mb-4 overflow-hidden break-words" style="max-height: 4.5em; text-overflow: ellipsis;">
  {{ $post->excerpt }}
</p>

        <a href="javascript:void(0);" onclick="openModal('{{ $post->slug }}')" class="inline-block bg-green-600 text-white px-4 py-2 text-sm rounded-lg hover:bg-green-700 transition">
          Lihat Selengkapnya →
        </a>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endcan

<!-- MODAL -->
<div id="detailModal" class="fixed inset-0 z-50 hidden bg-white/30 backdrop-blur flex items-center justify-center">
  <div class="bg-white max-w-3xl w-full rounded-xl shadow-lg overflow-y-auto max-h-[90vh] relative">
    <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-600 hover:text-red-500 text-2xl font-bold">&times;</button>
    <div id="modalContent" class="p-6 text-center text-gray-600">
      Memuat...
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script>
  function openModal(slug) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('modalContent');
    content.innerHTML = '<p class="text-center py-10">Memuat...</p>';

    fetch(`/history/${slug}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(res => res.text())
      .then(html => {
        content.innerHTML = html;
        modal.classList.remove('hidden');
      })
      .catch(() => {
        content.innerHTML = '<p class="text-center text-red-500 py-10">Gagal memuat data.</p>';
      });
  }

  function closeModal() {
    document.getElementById('detailModal').classList.add('hidden');
  }
</script>

@endsection

@section('footer')
  @include('partials.footer')
@endsection
