<?php

namespace App\Http\Controllers;

use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPengurusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Pengurus::query();

        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('jabatan', 'like', '%' . $search . '%');
        }

        $team = $query->orderBy('kode', 'asc')->orderBy('id', 'asc')->paginate(10);

        return view('admin.pengurus.index', compact('team', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengurus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kode' => 'required|in:pimpinan,penggerak',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
        ]);

        $data = $request->only(['nama', 'jabatan', 'kode']);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('tim', 'public');
            $data['foto'] = $path;
        }

        $sosmed = [
            'twitter' => $request->input('twitter'),
            'facebook' => $request->input('facebook'),
            'instagram' => $request->input('instagram'),
            'linkedin' => $request->input('linkedin'),
        ];
        $data['sosmed'] = array_filter($sosmed);

        Pengurus::create($data);

        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = Pengurus::findOrFail($id);
        return view('admin.pengurus.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = Pengurus::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kode' => 'required|in:pimpinan,penggerak',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
        ]);

        $data = $request->only(['nama', 'jabatan', 'kode']);

        if ($request->hasFile('foto')) {
            // Delete old photo if it is a storage upload
            if ($member->foto && !str_starts_with($member->foto, 'img/') && Storage::disk('public')->exists($member->foto)) {
                Storage::disk('public')->delete($member->foto);
            }
            $path = $request->file('foto')->store('tim', 'public');
            $data['foto'] = $path;
        }

        $sosmed = [
            'twitter' => $request->input('twitter'),
            'facebook' => $request->input('facebook'),
            'instagram' => $request->input('instagram'),
            'linkedin' => $request->input('linkedin'),
        ];
        $data['sosmed'] = array_filter($sosmed);

        $member->update($data);

        return redirect()->route('admin.teams.index')->with('success', 'Profil anggota tim berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = Pengurus::findOrFail($id);

        if ($member->foto && !str_starts_with($member->foto, 'img/')) {
            if (Storage::disk('public')->exists($member->foto)) {
                Storage::disk('public')->delete($member->foto);
            }
        }

        $member->delete();

        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim berhasil dihapus.');
    }
}
