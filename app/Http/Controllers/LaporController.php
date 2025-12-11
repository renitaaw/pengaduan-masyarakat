<?php 

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Lapor;
use App\Models\Status;
use App\Models\Comment;
use App\Models\Dashboard;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StorePostRequest;
use App\Mail\Komentar;
use App\Models\Category;
use App\Models\User;
use Cviebrock\EloquentSluggable\Services\SlugService;

class LaporController extends Controller
{
    public function index()
    {
        return view('index', [
            'title' => 'Lapor',
            'statuses' => Status::all(),
            'categories' => Category::all()
        ]);
    }

    public function create()
    {
        return view('index', [
            'statuses' => Status::all()
        ]);
    }

    public function store(Request $request)
    {
        $isidata = $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'category_id' => 'required',
            'image' => 'required|image|file|max:2048',
        ]);

        if ($request->file('image')) {
            $image = $request->file('image');
            $imageName = $image->hashName();
            $image->storeAs('public/images', $imageName);
            $isidata['image'] = $imageName;
        }

        $isidata['user_id'] = auth()->user()->id;
        $isidata['excerpt'] = Str::limit(strip_tags($request->isi), 50);
        $isidata['status_id'] = 5; // Set otomatis status ke "Belum Diproses"

        Post::create($isidata);

        return redirect('/history')->with('success', 'Aduan telah diposting');
    }

    public function show(Lapor $post)
    {
        $comment = Comment::where('post_id', $post->id)->latest()->get();
        return view('admin.show', [
            'title' => 'Show',
            'post' => $post,
        ], compact('comment'));
    }

    public function edit(Lapor $post)
    {
        // belum digunakan
    }

    public function update(Request $request, Lapor $lapor)
    {
        // belum digunakan
    }

    public function destroy($id)
    {
        $comment = Comment::where('id', $id)->first();
        $comment->delete();
        return redirect()->back()->with('success', 'Komentar berhasil dihapus!');
    }

    public function checkSlug(Request $req)
    {
        $slug = SlugService::createSlug(Post::class, 'slug', $req->judul);
        return response()->json(['slug' => $slug]);
    }

    public function komen(Request $request, User $user, Post $post)
    {
        $find = Post::find($request->post_id);
        $users = $find->user->email;

        $request->request->add(['user_id' => auth()->user()->id]);
        $komentar = Comment::create($request->all());
        $komen = Comment::find($komentar);

        Mail::to($users)->send(new Komentar($komen));

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}
