@extends('admin.layouts.main')  
@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="overflow-x-auto">
  
  <table class="min-w-full divide-y divide-gray-300 border border-gray-300 text-sm">
    <thead class="bg-lime-800 text-white">
      <tr>
        <th class="px-4 py-2 text-left">Aduan</th>
        <th class="px-4 py-2 text-left">Nama</th>
        <th class="px-4 py-2 text-left">Gambar</th>
        <th class="px-4 py-2 text-left">Kategori</th> 
        <th class="px-4 py-2 text-left">Tanggal Aduan</th>
        <th class="px-4 py-2 text-left">Status</th>
        <th class="px-4 py-2 text-left">
          Action
          <button @click="actionModal = true" class="ml-2 text-gray-200 hover:text-white">
            <i class="bi bi-question-circle text-base"></i>
          </button>
        </th>
        <th class="px-4 py-2 text-left">
          Verifikasi
          <button @click="verifikasiModal = true" class="ml-2 text-gray-200 hover:text-white">
            <i class="bi bi-question-circle text-base"></i>
          </button>
        </th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200 bg-white">
      @foreach ($posts as $post)
      <tr>
        <td class="px-4 py-2">{{ $post->excerpt }}</td>
        <td class="px-4 py-2">{{ $post->user->name }}</td>
        <td class="px-4 py-2">
          @if ($post->image)
  <img
    id="myImg"
    src="{{ asset('storage/images/' . $post->image) }}"
    class="w-36 mx-auto cursor-pointer rounded shadow"
    alt="Bukti Gambar"
  />
@else
  <span class="text-gray-500">Gambar tidak ada</span>
@endif

        </td>
        <td class="px-4 py-2">{{ $post->category->name }}</td>
        <td class="px-4 py-2">{{ $post->created_at->format('d M Y') }}</td>

        @include('admin.partials.loop')

        <td class="px-4 py-2">
          @include('admin.partials.crud')
        </td>
        <td class="px-4 py-2">
          @include('admin.partials.verifikasi')
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

</div>
