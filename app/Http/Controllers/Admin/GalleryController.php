<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $galleries = Gallery::when($request->search, fn ($q, $v) => $q->where('judul', 'like', "%{$v}%"))
            ->latest('id')->get();

        return view('admin.galleries', ['galleries' => $galleries]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['judul' => 'required|max:150', 'deskripsi' => 'nullable|string', 'gambar' => 'required|image|max:8192']);
        $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        Gallery::create($data);

        return back()->with('ok', 'Foto ditambahkan.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate(['judul' => 'required|max:150', 'deskripsi' => 'nullable|string', 'gambar' => 'nullable|image|max:8192']);
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($gallery->gambar);
            $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        }
        $gallery->update($data);

        return back()->with('ok', 'Foto diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->gambar);
        $gallery->delete();

        return back()->with('ok', 'Foto dihapus.');
    }
}
