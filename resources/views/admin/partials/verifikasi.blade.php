<div class="flex flex-col space-y-2">
  <form action="/admin/posts/{{ $post->slug }}" method="get" class="">
    @csrf
    <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-white rounded px-2 py-1 text-sm shadow" title="Reload">
      <i class="bi bi-arrow-repeat"></i>
    </button>
  </form>

  <form action="/admin/posts/{{ $post->slug }}" method="post" class="">
    @method('patch')
    @csrf
    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white rounded px-2 py-1 text-sm shadow" title="Verify">
      <i class="bi bi-patch-check"></i>
    </button>
  </form>

  <form action="/admin/posts/{{ $post->slug }}/edit" method="get" class="">
    @csrf
    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white rounded px-2 py-1 text-sm shadow" title="Reject">
      <i class="bi bi-x-circle"></i>
    </button>
  </form>
</div>
