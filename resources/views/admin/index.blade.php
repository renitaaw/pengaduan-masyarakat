@extends('admin.layouts.main') 
@vite(['resources/css/app.css', 'resources/js/app.js'])

@include('admin.layouts.navbar')

<div class="flex min-h-screen bg-gradient-to-br from-lime-100 to-lime-200 font-[Poppins]">
  {{-- Sidebar --}}
  <aside class="w-64 bg-white shadow-md border-r border-gray-200">
    @include('admin.layouts.link')
  </aside>

  {{-- Main Content --}}
  <main class="w-full">

    {{-- Hero Section --}}
    <div class="relative w-full h-[250px] overflow-hidden shadow-md ">
      <img src="{{ asset('img/admin.jpg') }}" alt="Welcome Admin"
  class="absolute inset-0 w-full h-full object-top object-cover opacity-70">
<div class="absolute inset-0 bg-black/40"></div>
      <div class="relative z-10 flex flex-col justify-center items-center h-full text-center px-2">
        <h2 class="text-xl md:text-2xl font-bold text-white mb-1 drop-shadow-sm">Selamat Datang, Admin Desa Wonosari!</h2>
        <p class="text-xs text-gray-300 "> 
      Mari kelola dan tanggapi setiap aduan dengan baik demi kemajuan Desa Wonosari. </p>
        <p class="text-xs text-gray-300 mt-1">
          {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </p>
      </div>
    </div>

    

    {{-- Statistik Kotak --}}
    <div class="relative z-20 -mt-15 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mx-4">
      {{-- Total --}}
      <div class="bg-white/40 backdrop-blur-md border border-white/30 rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
        <div class="bg-indigo-600 text-white p-4 rounded-full mb-3 shadow-md">
          <i class="bi bi-person-circle text-2xl"></i>
        </div>
        <h6 class="text-gray-700 font-semibold text-sm">Jumlah Aduan</h6>
        <h2 class="text-2xl font-extrabold text-gray-900">{{ $postcount }}</h2>
      </div>

      {{-- Diproses --}}
      <a href="/proses" class="bg-yellow-100/40 backdrop-blur-md border border-yellow-300/50 rounded-xl p-6 text-center shadow-lg hover:scale-[1.03] flex flex-col items-center">
        <div class="bg-yellow-400 text-white p-4 rounded-full mb-3 shadow-md">
          <i class="bi bi-arrow-left-right text-2xl"></i>
        </div>
        <h6 class="text-yellow-800 font-semibold text-sm">Diproses</h6>
        <h2 class="text-2xl font-extrabold text-yellow-900">{{ $status2->count() }}</h2>
      </a>

      {{-- Selesai --}}
      <a href="/selesai" class="bg-green-100/40 backdrop-blur-md border border-green-300/50 rounded-xl p-6 text-center shadow-lg hover:scale-[1.03] flex flex-col items-center">
        <div class="bg-green-500 text-white p-4 rounded-full mb-3 shadow-md">
          <i class="bi bi-patch-check text-2xl"></i>
        </div>
        <h6 class="text-green-800 font-semibold text-sm">Selesai</h6>
        <h2 class="text-2xl font-extrabold text-green-900">{{ $status3->count() }}</h2>
      </a>

      {{-- Ditolak --}}
      <a href="/tolak" class="bg-red-100/40 backdrop-blur-md border border-red-300/50 rounded-xl p-6 text-center shadow-lg hover:scale-[1.03] flex flex-col items-center">
        <div class="bg-red-600 text-white p-4 rounded-full mb-3 shadow-md">
          <i class="bi bi-x-circle text-2xl"></i>
        </div>
        <h6 class="text-red-800 font-semibold text-sm">Ditolak</h6>
        <h2 class="text-2xl font-extrabold text-red-900">{{ $status4->count() }}</h2>
      </a>
    </div>

    {{-- Container Chart --}}
<div class="flex flex-col lg:flex-row gap-4 mt-6 mx-4 mb-8">

  {{-- Chart Kategori --}}
  <div class="flex-1 bg-green-100/60 backdrop-blur-md border border-green-300/30 rounded-xl shadow-md p-4">
    <h4 class="text-base font-semibold mb-3 text-gray-700 text-center">Statistik Aduan per Kategori</h4>
    <div class="relative w-full h-[200px]">
      <canvas id="kategoriChart"></canvas>
    </div>
  </div>

  {{-- Chart Status --}}
  <div class="flex-1 bg-green-100/70 backdrop-blur-md border border-green-300/30 rounded-xl shadow-md p-4">
    <h4 class="text-base font-semibold mb-3 text-gray-700 text-center">Statistik Aduan per Status</h4>
    <div class="relative w-full h-[200px]">
      <canvas id="statusChart"></canvas>
    </div>
  </div>

</div>


  </main>
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const greenVariants = (count) => {
  const greens = [
    'rgba(34, 197, 94, 0.8)',   // emerald-500
    'rgba(21, 128, 61, 0.8)',   // emerald-700
    'rgba(20, 83, 45, 0.8)',    // emerald-800
    'rgba(5, 46, 22, 0.8)',     // custom very dark green
  ];
  return Array.from({ length: count }, (_, i) => greens[i % greens.length]);
};


  // Chart Kategori
  const kategoriLabels = {!! json_encode($kategoriChart->pluck('name')) !!};
  const kategoriData = {!! json_encode($kategoriChart->pluck('posts_count')) !!};

  new Chart(document.getElementById('kategoriChart'), {
    type: 'bar',
    data: {
      labels: kategoriLabels,
      datasets: [{
        label: 'Jumlah Aduan',
        data: kategoriData,
        backgroundColor: greenVariants(kategoriLabels.length),
        borderColor: 'rgba(0,0,0,0.1)',
        borderWidth: 1,
        borderRadius: 4,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            precision: 0,
            font: { size: 10 }
          },
          title: {
            display: true,
            text: 'Jumlah Aduan',
            font: { size: 12 }
          }
        },
        x: {
          ticks: {
            font: { size: 10 }
          },
          title: {
            display: true,
            text: 'Kategori',
            font: { size: 12 }
          }
        }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          bodyFont: { size: 10 },
          titleFont: { size: 11 }
        }
      }
    }
  });

  // Chart Status
  const statusLabels = {!! json_encode($statusChart->pluck('name')) !!};
  const statusData = {!! json_encode($statusChart->pluck('posts_count')) !!};

  new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
      labels: statusLabels,
      datasets: [{
        label: 'Jumlah Aduan',
        data: statusData,
        backgroundColor: greenVariants(statusLabels.length),
        borderColor: 'rgba(0,0,0,0.1)',
        borderWidth: 1,
        borderRadius: 4,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            precision: 0,
            font: { size: 10 }
          },
          title: {
            display: true,
            text: 'Jumlah Aduan',
            font: { size: 12 }
          }
        },
        x: {
          ticks: {
            font: { size: 10 }
          },
          title: {
            display: true,
            text: 'Status',
            font: { size: 12 }
          }
        }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          bodyFont: { size: 10 },
          titleFont: { size: 11 }
        }
      }
    }
  });
</script>
