@extends('admin.layouts.main')  
@vite(['resources/css/app.css', 'resources/js/app.js'])
@include('admin.layouts.navbar')

<div class="flex min-h-screen bg-gray-100">
  <aside class="w-64 bg-white border-r border-gray-300">
    @include('admin.layouts.link')
  </aside>

  <main class="flex-1 px-4 py-6 text-sm text-gray-800">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- Kolom Kiri: Judul + Gambar -->
      <div class="bg-white p-4 rounded-xl shadow border border-gray-200">
        <h2 class="text-xl font-bold text-center mb-4">{{ $post->judul }}</h2>

        <a href="/laporan" class="inline-block mb-4 bg-green-600 text-white text-xs px-3 py-1 rounded hover:bg-green-700 transition">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>

        @if ($post->image)
        <div class="flex justify-center">
          <img src="{{ asset('storage/images/' . $post->image) }}" alt="{{ $post->slug }}" class="max-w-full h-auto rounded shadow">
        </div>
        @endif
      </div>

      <!-- Kolom Kanan: Isi + Komentar -->
      <div class="bg-white p-4 rounded-xl shadow border border-gray-200 space-y-6">

        <article class="prose max-w-none">
          {!! $post->isi !!}
        </article>

        @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
          <strong class="font-semibold">{{ session('success') }}</strong>
          <button type="button" class="absolute top-1 right-2 text-green-700 text-lg" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        @endif

        @if ($comment)
        <div class="bg-gray-50 p-4 rounded border border-gray-300">
          <h3 class="font-semibold mb-2">Komentar</h3>
          <form action="/posts/komen" method="post" class="mb-4">
            @csrf
            <input type="hidden" name="post_id" value="{{ $post->id }}">
            <textarea id="comments" name="comments" rows="4" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-400 text-sm" placeholder="Tulis komentar..."></textarea>
            <button type="submit" class="mt-2 bg-gray-800 text-white px-4 py-1 rounded hover:bg-gray-900 text-sm transition">
              Submit
            </button>
          </form>

          @foreach ($comment as $komen) 
<div class="mb-4 bg-white rounded shadow p-4 border border-gray-300">
  <div class="flex justify-between items-center mb-2">
    <h5 class="font-semibold text-lg">{{ $komen->user->name }}</h5>

    <!-- Tombol trigger popup -->
    <button
      onclick="showDeleteModal('{{ route('comment.destroy', $komen->id) }}')"
      class="bg-red-600 hover:bg-red-700 text-white rounded px-2 py-1 text-sm"
    >
      <i class="bi bi-trash"></i>
    </button>
  </div>
  <hr class="border-gray-300 mb-2">
  <p class="text-gray-800">{{ $komen->comments }}</p>
</div>
@endforeach


        </div>
        @endif

      </div>
    </div>
    <!-- Modal konfirmasi hapus -->
<div id="deleteModal" class="fixed inset-0 bg-white/30 backdrop-blur flex items-center justify-center z-50 hidden">
  <div class="bg-red-500/70 p-6 rounded-lg w-full max-w-md shadow-lg text-center">
    <h2 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h2>
    <p class="mb-6 text-white">Apakah Anda yakin ingin menghapus komentar ini?</p>

    <form id="deleteForm" method="post">
      @csrf
      @method('delete')
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">
          Batal
        </button>
        <button type="submit" class="px-4 py-2 bg-red-600 text-white hover:bg-red-700 rounded">
          Hapus
        </button>
        
      </div>
    </form>

    <button onclick="closeDeleteModal()" class="absolute top-2 right-3 text-gray-500 hover:text-red-600 text-xl">&times;</button>
  </div>
</div>
<script>
  function showDeleteModal(actionUrl) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    form.action = actionUrl;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
  }

  // Tutup modal jika klik di luar isi modal
  window.addEventListener('click', function (e) {
    const modal = document.getElementById('deleteModal');
    if (e.target === modal) {
      closeDeleteModal();
    }
  });

  // ESC untuk tutup modal
  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeDeleteModal();
    }
  });
</script>

  </main>
</div>
