<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function viewPartners()
    {
        $partners = Partner::orderBy('nama', 'asc')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function viewTambahPartner()
    {
        return view('admin.partners.create');
    }

    public function tambahPartner(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'logo' => 'required|image|max:2048',
            'link' => 'nullable|url'
        ]);

        $logoPath = null;

        if ($request->hasFile('logo')) {
            $folder = 'partners/' . date('Y');
            $file = $request->file('logo');
            $originalName = time() . '_' . $file->getClientOriginalName();
            $logoPath = $file->storeAs(
                $folder,
                $originalName,
                'public'
            );
        }

        Partner::create([
            'nama' => $request->nama,
            'logo' => $logoPath,
            'link' => $request->link,
        ]);

        return redirect()->route('viewPartners')->with('success', 'Partner berhasil ditambahkan!');
    }

    public function viewEditPartner($id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.partners.edit', compact('partner'));
    }

    public function updatePartner(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'link' => 'nullable|url'
        ]);

        $logoPath = $partner->logo;

        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }

            $folder = 'partners/' . date('Y');
            $file = $request->file('logo');
            $originalName = time() . '_' . $file->getClientOriginalName();
            $logoPath = $file->storeAs(
                $folder,
                $originalName,
                'public'
            );
        }

        $partner->update([
            'nama' => $request->nama,
            'logo' => $logoPath,
            'link' => $request->link,
        ]);

        return redirect()->route('viewPartners')->with('success', 'Partner berhasil diperbarui!');
    }

    public function hapusPartner($id)
    {
        $partner = Partner::findOrFail($id);
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();

        return redirect()->route('viewPartners')->with('success', 'Partner berhasil dihapus!');
    }
}
