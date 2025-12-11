@extends('admin.layouts.main')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@include('admin.layouts.navbar')

<div class="flex min-h-screen bg-lime-300/30">
  <aside class="w-64 bg-white border-r border-gray-300">
    @include('admin.layouts.link')
  </aside>

  <main class="flex-1 px-6 py-4">
    <div class="flex flex-wrap justify-between items-center border-b border-gray-300 pb-2 mb-6">
      <h1 class="text-2xl font-semibold">Masyarakat</h1>
    </div>

    <h3 class="mb-4 text-xl font-medium">Daftar Masyarakat</h3>
    <p class="mb-4">Jumlah masyarakat : {{ $users->count() }}</p>

    <div class="overflow-x-auto bg-white rounded shadow">
      <table class="min-w-full border-collapse">
        <thead class="bg-lime-800 text-white">
          <tr>
             <th class="py-3 px-4 text-left">No</th>
            <th class="py-3 px-4 text-left">Nama</th>
            <th class="py-3 px-4 text-left">NIK</th>
            <th class="py-3 px-4 text-left">Email</th>
            <th class="py-3 px-4 text-left">Tanggal Lahir</th>
            <th class="py-3 px-4 text-left">Umur</th>
             <th class="py-3 px-4 text-left">Aksi</th>
            {{-- <th class="py-3 px-4 text-left">Password</th> --}}
          </tr>
        </thead>
        <tbody>
          @foreach ($users as $data)
            <tr class="border-t border-gray-200 hover:bg-gray-100">
              <td class="py-2 px-4">{{ $loop->iteration }}</td>
              <td class="py-2 px-4">{{ $data->name }}</td>
              <td class="py-2 px-4">{{ $data->nik }}</td>
              <td class="py-2 px-4">{{ $data->email }}</td>
              <td class="py-2 px-4">{{ $data->tgl_lahir }}</td>
              <td class="py-2 px-4">{{ $data->umur }} Tahun</td>
<td class="py-2 px-4 flex space-x-2">
  @if (auth()->user()->level === 'admin')


    <button 
      type="button"
      onclick="showConfirmModal({{ $data->id }})"
      class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm"
    >Hapus</button>
  @else
    <span class="text-gray-500 italic">Hanya diakses Admin</span>
  @endif
</td>

            
              {{-- <td class="py-2 px-4">{{ $data->password }}</td> --}}
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Modal Konfirmasi Hapus -->
  <div 
    id="confirmModal" 
    class="fixed inset-0 bg-white/30 backdrop-blur flex items-center justify-center z-50 hidden"
  >
    <div class="bg-red-500/80 p-6 rounded-lg w-full max-w-md shadow-lg text-center">
      <h2 class="text-xl font-semibold mb-4">Konfirmasi Hapus</h2>
      <p class="text-white mb-6">Apakah anda yakin ingin menghapus ini?</p>
      <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="flex justify-center gap-4">
          <button type="button" onclick="closeConfirmModal()" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
          <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const users = @json($users);

    window.openModal = function(id) {
      const u = users.find(user => user.id === id);
      if (!u) return;

      document.getElementById('edit_id').value = u.id;
      document.getElementById('edit_name').value = u.name;
      document.getElementById('edit_username').value = u.username;
      document.getElementById('edit_email').value = u.email;
      document.getElementById('edit_password').value = '';

      document.getElementById('editForm').action = `/petugas/${u.id}`;
      document.getElementById('editModal').classList.remove('hidden');
    }

    window.closeModal = function() {
      document.getElementById('editModal').classList.add('hidden');
    }

    window.showConfirmModal = function(id) {
      document.getElementById('deleteForm').action = `/petugas/${id}`;
      document.getElementById('confirmModal').classList.remove('hidden');
    }

    window.closeConfirmModal = function() {
      document.getElementById('confirmModal').classList.add('hidden');
    }
  });
</script>
