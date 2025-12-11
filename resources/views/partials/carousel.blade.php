

<!-- Prosedur Kerja -->
<section id="pengaduan" class="py-16 bg-white px-6 md:px-20">
  <h2 class="text-center text-2xl font-bold mb-12">
    PROSEDUR KERJA <span class="text-yellow-400">LAYANAN PENGADUAN</span>
  </h2>
  <div class="bg-gray-100 p-8 rounded-2xl">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      @foreach ([
        ['img' => 'cara1.svg', 'label' => 'KIRIM PENGADUAN'],
        ['img' => 'cara2.svg', 'label' => 'VERIFIKASI ADMIN'],
        ['img' => 'cara3.svg', 'label' => 'TINDAK LANJUT'],
        ['img' => 'cara4.svg', 'label' => 'PENGADUAN SELESAI']
      ] as $step)
        <div>
          <img src="{{ asset('img/' . $step['img']) }}" class="mx-auto w-16 h-16 mb-4" alt="{{ $step['label'] }}">
          <p class="font-semibold text-base">{{ $step['label'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Detail Prosedur -->
<div class="space-y-12 max-w-3xl mx-auto">
  @php
    $details = [
      ['img' => 'cara1.svg', 'title' => 'KIRIM PENGADUAN', 'desc' => 'Warga menyampaikan keluhan melalui formulir yang tersedia di website. Klik form <span class="font-bold">Ajukan Pengaduan</span>.'],
      ['img' => 'cara2.svg', 'title' => 'VERIFIKASI ADMIN', 'desc' => 'Admin desa memeriksa keabsahan dan kelengkapan laporan yang masuk.'],
      ['img' => 'cara3.svg', 'title' => 'DIPROSES', 'desc' => 'Pengaduan diteruskan ke pihak terkait untuk ditindaklanjuti sesuai jenis kasus.'],
      ['img' => 'cara4.svg', 'title' => 'PENGADUAN SELESAI', 'desc' => 'Setelah diselesaikan, warga dapat melihat status pengaduan dan memberikan tanggapan.']
    ];
  @endphp

  @foreach ($details as $item)
    <div class="flex items-start">
      <img src="{{ asset('img/' . $item['img']) }}" class="w-16 h-16 mr-6" alt="{{ $item['title'] }}">
      <div>
        <h3 class="font-bold text-green-600 text-lg mb-2">{{ $item['title'] }}</h3>
        <p class="text-gray-700 text-base">{!! $item['desc'] !!}</p>
      </div>
    </div>
  @endforeach
</div>

<!-- Struktur Organisasi -->
<section class="py-16 px-6 md:px-20">
  <div class="border rounded-xl p-8 bg-white">
    <h2 class="text-center text-2xl font-bold mb-8">STRUKTUR ORGANISASI DAN TATA KERJA</h2>
    <img src="{{ asset('img/strukturdesa.svg') }}" alt="Struktur Organisasi" class="w-full rounded-lg mx-auto">
  </div>
</section>