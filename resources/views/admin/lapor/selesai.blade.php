@extends('admin.layouts.main')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@include('admin.layouts.navbar')

<div class="flex min-h-screen bg-lime-300/30">
  <!-- Sidebar -->
  <aside class="w-64 bg-white border-r border-gray-300">
    @include('admin.layouts.link')
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6">
    <div class="flex flex-wrap items-center justify-between border-b border-gray-300 pb-4 mb-6">
      <h1 class="text-2xl font-semibold text-gray-800">Selesai</h1>
      @can('admin')
        @include('admin.partials.pdf')
      @endcan
    </div>

    <!-- Alerts -->
    @if (session()->has('success'))
      <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-700 px-4 py-3 relative">
        {{ session('success') }}
        <button type="button" class="absolute top-2 right-2 text-green-800" onclick="this.parentElement.remove()">
          ✕
        </button>
      </div>
    @endif

    @if (session()->has('sukses'))
      <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-700 px-4 py-3 relative">
        {{ session('sukses') }}
        <button type="button" class="absolute top-2 right-2 text-green-800" onclick="this.parentElement.remove()">
          ✕
        </button>
      </div>
    @endif

    <!-- Main Table Content -->
    <h3 class="text-xl font-medium mb-2">Laporan Selesai</h3>
    <p class="mb-4 text-gray-600">Jumlah laporan selesai : {{ $posts->count() }}</p>

    <div class="overflow-x-auto">
      @include('admin.partials.table')
    </div>
  </main>
</div>

<!-- Modal Styles -->
<style>
  #myImg {
    border-radius: 0.375rem;
    cursor: pointer;
    transition: 0.5s;
    display: block;
    margin-left: auto;
    margin-right: auto;
  }

  #myImg:hover {
    opacity: 0.7;
  }

  .modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 50;
    padding: 100px;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.9);
  }

  @keyframes zoom {
    from { transform: scale(0.4); }
    to { transform: scale(1); }
  }

  @keyframes zoom-out {
    from { transform: scale(1); }
    to { transform: scale(0); }
  }

  .modal-content {
    animation: zoom 0.6s;
    margin: auto;
    display: block;
    max-width: 80%;
  }

  .out {
    animation: zoom-out 0.6s;
  }
</style>

<!-- Modal Script -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById('myModal');
    const img = document.getElementById('myImg');
    const modalImg = document.getElementById("img01");

    if (img) {
      img.onclick = function () {
        modal.style.display = "block";
        modalImg.src = this.src;
        modalImg.alt = this.alt;
      };
    }

    if (modal) {
      modal.onclick = function () {
        modalImg.classList.add("out");
        setTimeout(() => {
          modal.style.display = "none";
          modalImg.classList.remove("out");
        }, 400);
      };
    }
  });
</script>
