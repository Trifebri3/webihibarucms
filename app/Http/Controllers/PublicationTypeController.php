<?php

namespace App\Http\Controllers;

use App\Models\PublicationType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicationTypeController extends Controller
{
    public function index()
    {
        $types = PublicationType::orderBy('name', 'asc')->get();
        return view('admin.publications.types', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        PublicationType::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('publication-types.index')->with('success', 'Tipe publikasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $type = PublicationType::findOrFail($id);
        $types = PublicationType::orderBy('name', 'asc')->get();
        return view('admin.publications.types', compact('type', 'types'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $type = PublicationType::findOrFail($id);
        $type->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('publication-types.index')->with('success', 'Tipe publikasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $type = PublicationType::findOrFail($id);
        $type->delete();

        return redirect()->route('publication-types.index')->with('success', 'Tipe publikasi berhasil dihapus.');
    }
}
