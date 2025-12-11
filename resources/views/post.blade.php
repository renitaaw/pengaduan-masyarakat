
<div class="max-w-4xl mx-auto px-4 py-6">
  <!-- Kotak Utama -->
  <div class="bg-white shadow-md rounded-xl p-6">

    <!-- Judul -->
    <h2 class="text-center text-2xl font-bold mb-6">{{ $post->judul }}</h2>

    <!-- Info Penulis dan Status -->
    <p class="text-sm text-gray-600 mb-4">
      Dibuat oleh 
      <span class="font-semibold text-gray-800 italic">{{ $post->user->name }}</span>

      @if ($post->status)
        @php
          $badgeColors = [
            5 => 'bg-blue-100 text-blue-700',
            2 => 'bg-yellow-100 text-yellow-700',
            3 => 'bg-green-100 text-green-700',
            4 => 'bg-red-100 text-red-700',
          ];
        @endphp

        <span class="ml-2 px-2 py-1 text-xs font-semibold rounded {{ $badgeColors[$post->status->id] }}">
          {{ $post->status->name }}
        </span>
      @endif

      <span class="ml-4 text-gray-500 text-sm">{{ $post->created_at }}</span>
    </p>

    <!-- Gambar -->
    @if ($post->image)
      <div class="flex justify-center my-4">
        <img src="{{ asset('storage/images/' . $post->image) }}" alt="{{ $post->slug }}"
             class="rounded-md max-h-[300px] object-contain" />
      </div>
    @endif

    <!-- Isi Laporan -->
    <article class="prose max-w-none my-6 text-gray-800">
      {!! $post->isi !!}
    </article>

    

    <!-- Komentar -->
    @if ($comment)
      <div class="mt-10">
        <h4 class="text-lg font-semibold mb-4">Tanggapan</h4>
        <hr class="border-gray-300 mb-4">

        @foreach ($comment as $komen)
          <div class="bg-gray-100 rounded-lg p-4 mb-4">
            <div class="flex justify-between items-center mb-2">
              <h5 class="font-semibold text-gray-800">{{ $komen->user->name }}</h5>
              <span class="text-sm text-gray-500">{{ $komen->created_at }}</span>
            </div>
            <p class="text-gray-700">{{ $komen->comments }}</p>
          </div>
        @endforeach
      </div>
    @endif

  </div>
</div>



