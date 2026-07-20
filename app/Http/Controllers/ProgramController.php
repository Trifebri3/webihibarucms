<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function viewPrograms()
    {
        $programs = Program::orderBy('nama', 'asc')->get();
        return view('admin.programs.index', compact('programs'));
    }

    public function viewTambahProgram()
    {
        return view('admin.programs.create');
    }

    public function tambahProgram(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nama_en' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'deskripsi_en' => 'required|string',
            'logo' => 'required|image|max:2048',
            'gambar' => 'required|image|max:3072',
            'link' => 'required|string|max:255'
        ]);

        $logoPath = null;
        $gambarPath = null;

        if ($request->hasFile('logo')) {
            $folderLogo = 'program_logos/' . date('Y');
            $fileLogo = $request->file('logo');
            $logoName = time() . '_logo_' . $fileLogo->getClientOriginalName();
            $logoPath = $fileLogo->storeAs($folderLogo, $logoName, 'public');
        }

        if ($request->hasFile('gambar')) {
            $folderGambar = 'program_images/' . date('Y');
            $fileGambar = $request->file('gambar');
            $gambarName = time() . '_bg_' . $fileGambar->getClientOriginalName();
            $gambarPath = $fileGambar->storeAs($folderGambar, $gambarName, 'public');
        }

        Program::create([
            'nama' => $request->nama,
            'nama_en' => $request->nama_en,
            'deskripsi' => $request->deskripsi,
            'deskripsi_en' => $request->deskripsi_en,
            'logo' => $logoPath,
            'gambar' => $gambarPath,
            'link' => $request->link,
        ]);

        return redirect()->route('viewPrograms')->with('success', 'Program baru berhasil ditambahkan!');
    }

    public function viewEditProgram($id)
    {
        $program = Program::findOrFail($id);
        return view('admin.programs.edit', compact('program'));
    }

    public function updateProgram(Request $request, $id)
    {
        $program = Program::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nama_en' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'deskripsi_en' => 'required|string',
            'logo' => 'nullable|image|max:2048',
            'gambar' => 'nullable|image|max:3072',
            'link' => 'required|string|max:255'
        ]);

        $logoPath = $program->logo;
        $gambarPath = $program->gambar;

        if ($request->hasFile('logo')) {
            if ($program->logo) {
                Storage::disk('public')->delete($program->logo);
            }
            $folderLogo = 'program_logos/' . date('Y');
            $fileLogo = $request->file('logo');
            $logoName = time() . '_logo_' . $fileLogo->getClientOriginalName();
            $logoPath = $fileLogo->storeAs($folderLogo, $logoName, 'public');
        }

        if ($request->hasFile('gambar')) {
            if ($program->gambar) {
                Storage::disk('public')->delete($program->gambar);
            }
            $folderGambar = 'program_images/' . date('Y');
            $fileGambar = $request->file('gambar');
            $gambarName = time() . '_bg_' . $fileGambar->getClientOriginalName();
            $gambarPath = $fileGambar->storeAs($folderGambar, $gambarName, 'public');
        }

        $program->update([
            'nama' => $request->nama,
            'nama_en' => $request->nama_en,
            'deskripsi' => $request->deskripsi,
            'deskripsi_en' => $request->deskripsi_en,
            'logo' => $logoPath,
            'gambar' => $gambarPath,
            'link' => $request->link,
        ]);

        return redirect()->route('viewPrograms')->with('success', 'Program berhasil diperbarui!');
    }

    public function hapusProgram($id)
    {
        $program = Program::findOrFail($id);

        if ($program->logo) {
            Storage::disk('public')->delete($program->logo);
        }

        if ($program->gambar) {
            Storage::disk('public')->delete($program->gambar);
        }

        $program->delete();

        return redirect()->route('viewPrograms')->with('success', 'Program berhasil dihapus!');
    }
}
