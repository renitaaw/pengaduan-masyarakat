@extends('admin.layouts.main') 
@vite(['resources/css/app.css', 'resources/js/app.js'])

@include('admin.layouts.navbar')

<div class="flex min-h-screen bg-lime-300/30 backdrop-blur-sm">
  <aside class="w-64 bg-white border-r border-gray-300">
    @include('admin.layouts.link')
  </aside>

  <main class="flex-1 p-6">
    <div class="flex flex-wrap justify-between items-center border-b pb-3 mb-6">
      <h1 class="text-2xl font-semibold text-gray-800">Daftar Semua Laporan Pengaduan</h1>
      <div class="flex items-center space-x-2">
        @can('admin')
          @include('admin.partials.pdf')
        @endcan
      </div>
    </div>

    @if (session()->has('success'))
      <div class="mb-4 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded relative">
        {{ session('success') }}
        <button type="button" class="absolute top-2 right-2 text-green-800" onclick="this.parentElement.remove()">
          &times;
        </button>
      </div>
    @endif
    
    <h3 class="text-gray-600 mb-4">Total Laporan Pengaduan : {{ $posts->count() }}</h3>

    <div class="overflow-auto bg-white shadow rounded">
      @include('admin.partials.table')
    </div>
  </main>
</div>

<!-- Modal Styles -->
<style>
  #myImg {
    border-radius: 5px;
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
    padding: 100px;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.9);
  }
  @keyframes zoom {
    from {transform:scale(0.4)}
    to {transform:scale(1)}
  }
  @keyframes zoom-out {
    from {transform:scale(1)}
    to {transform:scale(0)}
  }
  .modal-content, #caption {
    animation: zoom 1s;
  }
  .out {
    animation: zoom-out 0.6s;
  }
</style>

<!-- Modal Script -->
<script>
  var modal = document.getElementById('myModal');
  var img = document.getElementById('myImg');
  var modalImg = document.getElementById("img01");

  img.onclick = function() {
    modal.style.display = "block";
    modalImg.src = this.src;
    modalImg.alt = this.alt;
  }

  modal.onclick = function() {
    modalImg.classList.add("out");
    setTimeout(function() {
      modal.style.display = "none";
      modalImg.classList.remove("out");
    }, 400);
  }
</script>
