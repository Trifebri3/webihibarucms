<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Gallery::with('program');

        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        $galleries = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.galleries.index', compact('galleries', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::orderBy('nama', 'asc')->get();
        return view('admin.galleries.create', compact('programs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'program_id' => 'nullable|integer|exists:programs,id',
        ]);

        $data = $request->only(['title', 'program_id']);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('galleries', 'public');
            $data['gambar'] = $path;
        }

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gallery = Gallery::findOrFail($id);
        $programs = Program::orderBy('nama', 'asc')->get();
        return view('admin.galleries.edit', compact('gallery', 'programs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'program_id' => 'nullable|integer|exists:programs,id',
        ]);

        $data = $request->only(['title', 'program_id']);

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($gallery->gambar && !str_starts_with($gallery->gambar, 'img/') && Storage::disk('public')->exists($gallery->gambar)) {
                Storage::disk('public')->delete($gallery->gambar);
            }
            $path = $request->file('gambar')->store('galleries', 'public');
            $data['gambar'] = $path;
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gallery = Gallery::findOrFail($id);

        // Delete image file from storage if it is a storage file (not fallback asset)
        if ($gallery->gambar && !str_starts_with($gallery->gambar, 'img/')) {
            if (Storage::disk('public')->exists($gallery->gambar)) {
                Storage::disk('public')->delete($gallery->gambar);
            }
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
