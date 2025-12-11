@extends('admin.layouts.main')   
@vite(['resources/css/app.css', 'resources/js/app.js'])
@include('admin.layouts.navbar')

<head>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>

<div class="flex min-h-screen bg-gray-100 font-[Poppins]">
  <aside class="w-64 bg-white border-r border-gray-200">
    @include('admin.layouts.link')
  </aside>

  <main class="flex-1 px-6 py-10">
    <h1 class="text-2xl font-semibold text-gray-700 mb-8">Statistik Pengaduan</h1>
    <div class="flex flex-wrap justify-center gap-8">
      <div class="w-[400px] h-[300px] bg-white rounded-xl shadow-md p-4">
        <div id="hari" class="w-full h-full"></div>
      </div>
      <div class="w-[400px] h-[300px] bg-white rounded-xl shadow-md p-4">
        <div id="kategori" class="w-full h-full"></div>
      </div>
      <div class="w-[400px] h-[300px] bg-white rounded-xl shadow-md p-4">
        <div id="umur" class="w-full h-full"></div>
      </div>
    </div>
  </main>
</div>

<script src="js/admin.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>
  AOS.init();

  Highcharts.setOptions({
    colors: ['#6366F1', '#10B981', '#FBBF24', '#3B82F6', '#EF4444'],
    chart: {
      style: {
        fontFamily: 'Poppins, sans-serif'
      }
    }
  });

  Highcharts.chart('hari', {
    chart: { type: 'column' },
    title: { text: 'Data Pengaduan Harian' },
    xAxis: { categories: {!! json_encode($p) !!}, crosshair: true },
    yAxis: { min: 0, title: { text: 'Jumlah Aduan' }},
    tooltip: {
      headerFormat: '<span style="font-size:10px">Tanggal {point.key}</span><table>',
      pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                   '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
      footerFormat: '</table>',
      shared: true, useHTML: true
    },
    plotOptions: { column: { pointPadding: 0.2, borderWidth: 0 }},
    series: [
      { name: 'Total', data: [{{ $p }}] },
      { name: 'Terima', data: [{{ $p_terima }}] },
      { name: 'Proses', data: [{{ $p_proses }}] },
      { name: 'Selesai', data: [{{ $p_selesai }}] },
      { name: 'Tolak', data: [{{ $p_tolak }}] }
    ]
  });

  Highcharts.chart('kategori', {
    chart: { type: 'column' },
    title: { text: 'Data Pengaduan Berdasarkan Kategori' },
    xAxis: { categories: {!! json_encode($p) !!}, crosshair: true },
    yAxis: { min: 0, title: { text: 'Jumlah Aduan' }},
    tooltip: {
      headerFormat: '<span style="font-size:10px">Tanggal {point.key}</span><table>',
      pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                   '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
      footerFormat: '</table>',
      shared: true, useHTML: true
    },
    plotOptions: { column: { pointPadding: 0.2, borderWidth: 0 }},
    series: [
      { name: 'Total', data: [{{ $p }}] },
      { name: 'Pelayanan', data: [{{ $kat_satu }}] },
      { name: 'Infrastruktur', data: [{{ $kat_dua }}] },
      { name: 'Lainnya', data: [{{ $kat_tiga }}] }
    ]
  });

  Highcharts.chart('umur', {
    chart: { type: 'column' },
    title: { text: 'Range user berdasarkan Umur' },
    xAxis: { categories: {!! json_encode($u) !!}, crosshair: true },
    yAxis: { min: 0, title: { text: 'Jumlah Aduan' }},
    tooltip: {
      headerFormat: '<span style="font-size:10px">Usia {point.key}</span><table>',
      pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                   '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
      footerFormat: '</table>',
      shared: true, useHTML: true
    },
    plotOptions: { column: { pointPadding: 0.2, borderWidth: 0 }},
    series: [
      { name: 'Total user', data: [{{ $u }}] },
      { name: '20-30 tahun', data: [{{ $u_dua }}] },
      { name: '30-40 tahun', data: [{{ $u_tiga }}] },
      { name: '40-50 tahun', data: [{{ $u_empat }}] },
      { name: 'Lebih dari 50 tahun', data: [{{ $u_lima }}] }
    ]
  });
</script>
