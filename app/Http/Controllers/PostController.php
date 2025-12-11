<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

class PostController extends Controller
{
    public function index()
    {
        return view('history', [
            "title" => "Riwayat Pengaduan",
            "allpost" => Post::all(),
            "posts" => Post::where('user_id', auth()->user()->id)->with(['user', 'status'])->latest()->get(),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|max:255',
        'isi' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Simpan gambar jika ada
    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('images', 'public');
    }

    $validated['user_id'] = auth()->id();
    $validated['excerpt'] = Str::limit(strip_tags($validated['isi']), 100);
    $validated['slug'] = Str::slug($validated['judul']);

    // Set langsung ke status_id 5 (Belum Diproses)
    $validated['status_id'] = 5;

    Post::create($validated);

    return redirect('/history')->with('success', 'Pengaduan berhasil dikirim!');
}


    public function show(Post $post)
    {
        $comment = Comment::where('post_id', $post->id)->latest()->get();
        return view('post', [
            "title" => "Laporan Anda",
            "post" => $post
        ], compact('comment'));
    }

    public function edit(Post $post)
    {
        //
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        //
    }

    public function destroy(Post $post)
    {
        //
    }

    public function cari()
    {
        return view('history', [
            "title" => "History",
            "allpost" => Post::latest()->filter()->get(),
            "users" => User::latest()->filter()->get()
        ]);
    }
}
