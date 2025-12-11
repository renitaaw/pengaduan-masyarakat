<div class="flex flex-col space-y-2"> 
  <a href="/posts/{{ $post->slug }}" class="bg-blue-600 hover:bg-blue-700 text-white rounded px-2 py-1 text-sm shadow inline-flex justify-center items-center" title="Lihat">
    <i class="bi bi-eye"></i>
  </a>

  <button 
    type="button"
    onclick="showDeleteModal('{{ $post->slug }}')"
    class="bg-red-600 hover:bg-red-700 text-white rounded px-2 py-1 text-sm shadow flex justify-center items-center"
    title="Hapus"
  >
    <i class="bi bi-trash"></i>
  </button>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center">
  <!-- Overlay -->
  <div class="absolute inset-0 bg-white/30 backdrop-blur" onclick="closeDeleteModal()"></div>

  <!-- Modal box -->
  <div class="relative bg-red-500/80  rounded-xl shadow-xl p-6 w-full max-w-sm text-center z-50 animate-fade-in-up">
    <h2 class="text-lg font-semibold text-gray-800 mb-2">Konfirmasi Hapus</h2>
    <p class="text-sm text-black mb-6">Apakah Anda yakin ingin menghapus data ini?</p>
    <form id="deleteForm" method="POST">
      @csrf
      @method('DELETE')
      <div class="flex justify-center gap-3">
        <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-sm bg-gray-200 rounded hover:bg-gray-300">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
      </div>
    </form>
  </div>
</div>

<!-- Tambahkan animasi di Tailwind -->
<style>
  @keyframes fade-in-up {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .animate-fade-in-up {
    animation: fade-in-up 0.3s ease-out;
  }
</style>

<script>
  function showDeleteModal(slug) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    form.action = `/admin/posts/${slug}`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
  }
</script>
