<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('admin.galeri.index', compact('galeris'))->with('title', 'Galeri');
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'keterangan' => 'required|string|max:255',
        ]);

        $path = $request->file('foto')->store('galeri', 'public');

        Galeri::create([
            'foto' => $path,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Foto berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'keterangan' => 'required|string|max:255',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            Storage::disk('public')->delete($galeri->foto);
            // Simpan foto baru
            $path = $request->file('foto')->store('galeri', 'public');
            $galeri->foto = $path;
        }

        $galeri->keterangan = $request->keterangan;
        $galeri->save();

        return back()->with('success', 'Foto berhasil diupdate.');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        Storage::disk('public')->delete($galeri->foto);
        $galeri->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    // Tampilkan galeri untuk publik di halaman home
public function publicGaleri()
{
    $galeris = Galeri::latest()->take(8)->get(); // ambil 8 data terbaru
    return view('home', compact('galeris'));
}

}
