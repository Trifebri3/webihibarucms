<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\PublicationSubprogram;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicationSubprogramController extends Controller
{
    public function index()
    {
        $subprograms = PublicationSubprogram::with('program')->orderBy('name', 'asc')->get();
        $programs = Program::orderBy('nama', 'asc')->get();
        return view('admin.publications.subprograms', compact('subprograms', 'programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'name' => 'required|string|max:255'
        ]);

        PublicationSubprogram::create([
            'program_id' => $request->program_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('publication-subprograms.index')->with('success', 'Sub-program publikasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $subprogram = PublicationSubprogram::findOrFail($id);
        $subprograms = PublicationSubprogram::with('program')->orderBy('name', 'asc')->get();
        $programs = Program::orderBy('nama', 'asc')->get();
        return view('admin.publications.subprograms', compact('subprogram', 'subprograms', 'programs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'name' => 'required|string|max:255'
        ]);

        $subprogram = PublicationSubprogram::findOrFail($id);
        $subprogram->update([
            'program_id' => $request->program_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('publication-subprograms.index')->with('success', 'Sub-program publikasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $subprogram = PublicationSubprogram::findOrFail($id);
        $subprogram->delete();

        return redirect()->route('publication-subprograms.index')->with('success', 'Sub-program publikasi berhasil dihapus.');
    }
}
