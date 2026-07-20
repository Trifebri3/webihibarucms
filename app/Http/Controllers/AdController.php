<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public function index()
    {
        $ads = Ad::orderBy('created_at', 'desc')->get();
        return view('admin.ads.index', compact('ads'));
    }

    public function create()
    {
        return view('admin.ads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'text' => 'nullable|string',
            'banner' => 'required|image|max:3072',
            'link' => 'required|url|max:255',
            'is_active' => 'nullable'
        ]);

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $bannerName = time() . '_ad_' . $file->getClientOriginalName();
            $bannerPath = $file->storeAs('ads', $bannerName, 'public');
        }

        Ad::create([
            'title' => $request->title,
            'text' => $request->text,
            'banner' => $bannerPath,
            'link' => $request->link,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.ads.index')->with('success', 'Iklan baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $ad = Ad::findOrFail($id);
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(Request $request, $id)
    {
        $ad = Ad::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'text' => 'nullable|string',
            'banner' => 'nullable|image|max:3072',
            'link' => 'required|url|max:255',
            'is_active' => 'nullable'
        ]);

        $bannerPath = $ad->banner;
        if ($request->hasFile('banner')) {
            // Delete old banner if exists
            if ($ad->banner && Storage::disk('public')->exists($ad->banner)) {
                Storage::disk('public')->delete($ad->banner);
            }
            
            $file = $request->file('banner');
            $bannerName = time() . '_ad_' . $file->getClientOriginalName();
            $bannerPath = $file->storeAs('ads', $bannerName, 'public');
        }

        $ad->update([
            'title' => $request->title,
            'text' => $request->text,
            'banner' => $bannerPath,
            'link' => $request->link,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.ads.index')->with('success', 'Iklan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);

        if ($ad->banner && Storage::disk('public')->exists($ad->banner)) {
            Storage::disk('public')->delete($ad->banner);
        }

        $ad->delete();

        return redirect()->route('admin.ads.index')->with('success', 'Iklan berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->is_active = !$ad->is_active;
        $ad->save();

        return redirect()->back()->with('success', 'Status iklan berhasil diubah!');
    }
}
