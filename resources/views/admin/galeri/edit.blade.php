@extends('layouts.admin')

@section('content')
<div class="p-4 max-w-xl mx-auto">
    <h1 class="text-xl font-semibold mb-4">Edit Galeri</h1>

    <form action="{{ route('galeris.update', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="keterangan" class="block font-medium">Keterangan</label>
            <input type="text" name="keterangan" id="keterangan" value="{{ old('keterangan', $galeri->keterangan) }}" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label for="foto" class="block font-medium">Ganti Foto (Opsional)</label>
            <input type="file" name="foto" id="foto" class="w-full border p-2 rounded">
            <img src="{{ asset('storage/' . $galeri->foto) }}" alt="foto" class="mt-2 w-48 h-auto rounded shadow">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update</button>
        </div>
    </form>
</div>git add README.md
@endsection
