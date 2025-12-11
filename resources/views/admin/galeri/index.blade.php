@extends('admin.layouts.main')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@include('admin.layouts.navbar')

<div class="flex min-h-screen bg-lime-300/30">
  <!-- Sidebar -->
  <aside class="w-64 bg-white border-r border-gray-300">
    @include('admin.layouts.link')
  </aside>

@section('container')
<div class="container mx-auto p-4">

  <h1 class="text-2xl font-bold mb-4">Kelola Galeri Dokumentasi</h1>

  {{-- Tombol Tambah --}}
  <button
    onclick="openModal('createModal')"
    class="bg-green-600 text-white px-4 py-2 rounded mb-6 hover:bg-green-700">
    + Tambah Foto
  </button>

  {{-- Daftar Galeri --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($galeris as $galeri)
      <div class="bg-white rounded shadow p-3 relative">
        <img src="{{ asset('storage/' . $galeri->foto) }}" alt="Foto Galeri" class="rounded mb-2 w-full h-48 object-cover">

        <p class="text-gray-700 mb-3">{{ $galeri->keterangan }}</p>

        <div class="flex space-x-2 justify-end">
          <button 
            onclick="openEditModal({{ $galeri->id }}, '{{ $galeri->keterangan }}', '{{ asset('storage/' . $galeri->foto) }}')"
            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
            Edit
          </button>

          <button 
            onclick="openDeleteModal({{ $galeri->id }})"
            class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm">
            Delete
          </button>
        </div>
      </div>
    @endforeach
  </div>
</div>
{{-- Modal Create --}}
<div id="createModal" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center hidden">
  <div class="bg-green-100 rounded p-6 w-full max-w-md relative">
    <h2 class="text-xl font-semibold mb-4">Tambah Dokumentasi</h2>
    <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-4">
        <label for="foto" class="block font-semibold mb-1">Foto</label>
        <input type="file" name="foto" id="foto" required class="w-full border rounded px-3 py-2" accept="image/*">
      </div>
      <div class="mb-4">
        <label for="keterangan" class="block font-semibold mb-1">Keterangan</label>
        <input type="text" name="keterangan" id="keterangan" required class="w-full border rounded px-3 py-2" maxlength="255">
      </div>
      <div class="flex justify-end space-x-3">
        <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</button>
        <button type="submit" class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Edit --}}
<div id="editModal" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center hidden">
  <div class="bg-yellow-100 rounded p-6 w-full max-w-md relative">
    <h2 class="text-xl font-semibold mb-4">Edit Dokumentasi</h2>
    <form id="editForm" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="mb-4">
        <label for="editFoto" class="block font-semibold mb-1">Foto (biarkan kosong jika tidak diubah)</label>
        <input type="file" name="foto" id="editFoto" class="w-full border rounded px-3 py-2" accept="image/*">
      </div>
      <div class="mb-4">
        <label for="editKeterangan" class="block font-semibold mb-1">Keterangan</label>
        <input type="text" name="keterangan" id="editKeterangan" required class="w-full border rounded px-3 py-2" maxlength="255">
      </div>
      <div class="mb-4">
        <img id="previewFoto" src="" alt="Preview Foto" class="w-full h-48 object-cover rounded" />
      </div>
      <div class="flex justify-end space-x-3">
        <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</button>
        <button type="submit" class="px-4 py-2 rounded bg-yellow-600 text-white hover:bg-yellow-700">Update</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Delete --}}
<div id="deleteModal" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center hidden">
  <div class="bg-red-500/80 rounded p-6 w-full max-w-sm relative">
    <h2 class="text-xl font-semibold mb-4">Konfirmasi Hapus</h2>
    <p>Apakah kamu yakin ingin menghapus foto ini?</p>
    <form id="deleteForm" method="POST">
      @csrf
      @method('DELETE')
      <div class="flex justify-end space-x-3 mt-6">
        <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</button>
        <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Hapus</button>
      </div>
    </form>
  </div>
</div>


<script>
  // Fungsi buka tutup modal
  function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
  }
  function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
  }

  // Buka modal edit dan isi data
  function openEditModal(id, keterangan, fotoUrl) {
    openModal('editModal');
    document.getElementById('editKeterangan').value = keterangan;
    document.getElementById('previewFoto').src = fotoUrl;
    const form = document.getElementById('editForm');
    form.action = '/admin/galeri/' + id;
  }

  // Buka modal delete dan set action form
  function openDeleteModal(id) {
    openModal('deleteModal');
    const form = document.getElementById('deleteForm');
    form.action = '/admin/galeri/' + id;
  }
</script>

@endsection
