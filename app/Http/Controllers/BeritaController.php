<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function viewDashboard()
    {
        $publishCount = Berita::where('status', 'publish')->count();
        $publikasiIHI = Berita::whereIn('kategori', ['After Class Report', 'Blog', 'Kotak Suara Lingkungan', 'Ekososlab'])->count();
        $beritaGLI = Berita::whereIn('kategori', ['GLI', 'GROW', 'SUAR'])->count();
        $beritaCivic = Berita::where('kategori', 'CIVIC')->count();

        // Visitor statistics
        $totalViews = \App\Models\VisitorLog::count();
        $uniqueVisitors = \App\Models\VisitorLog::distinct('session_id')->count('session_id');
        
        $todayViews = \App\Models\VisitorLog::whereDate('created_at', today())->count();
        $todayUnique = \App\Models\VisitorLog::whereDate('created_at', today())->distinct('session_id')->count('session_id');

        // Chart Data: Last 30 days daily counts
        $thirtyDaysAgo = now()->subDays(30);
        $dailyStats = \App\Models\VisitorLog::selectRaw('DATE(created_at) as date, COUNT(*) as views, COUNT(DISTINCT session_id) as visitors')
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $chartDates = [];
        $chartViews = [];
        $chartVisitors = [];
        
        // Fill dates to ensure no gaps in the chart
        for ($i = 30; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $dateLabel = now()->subDays($i)->format('d M');
            $chartDates[] = $dateLabel;
            
            $stat = $dailyStats->firstWhere('date', $dateStr);
            $chartViews[] = $stat ? $stat->views : 0;
            $chartVisitors[] = $stat ? $stat->visitors : 0;
        }

        // Top pages (limit 10)
        $topPages = \App\Models\VisitorLog::selectRaw('path, COUNT(*) as views')
            ->groupBy('path')
            ->orderBy('views', 'desc')
            ->limit(10)
            ->get();

        // Referrers (limit 10) - Grouped and cleaned up in PHP
        $referrersRaw = \App\Models\VisitorLog::selectRaw('referer, COUNT(*) as count')
            ->groupBy('referer')
            ->get();

        $referrerGroups = [];
        foreach ($referrersRaw as $row) {
            $ref = $row->referer;
            if (empty($ref)) {
                $host = 'Langsung / Ketik URL / WA';
            } else {
                $host = parse_url($ref, PHP_URL_HOST) ?? $ref;
                $host = str_replace('www.', '', $host);
                
                // Group common platforms
                if (strpos($host, 'google') !== false) {
                    $host = 'Google Search';
                } elseif (strpos($host, 'instagram') !== false) {
                    $host = 'Instagram';
                } elseif (strpos($host, 'facebook') !== false) {
                    $host = 'Facebook';
                } elseif (strpos($host, 'twitter') !== false || strpos($host, 't.co') !== false) {
                    $host = 'Twitter / X';
                } elseif (strpos($host, 'linkedin') !== false) {
                    $host = 'LinkedIn';
                }
            }

            if (!isset($referrerGroups[$host])) {
                $referrerGroups[$host] = 0;
            }
            $referrerGroups[$host] += $row->count;
        }

        // Sort descending and take top 10
        arsort($referrerGroups);
        $referrers = collect($referrerGroups)->map(function ($count, $host) {
            return (object) ['referer' => $host, 'count' => $count];
        })->take(10);

        // Device distribution
        $devices = \App\Models\VisitorLog::selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->orderBy('count', 'desc')
            ->get();
        $deviceLabels = $devices->pluck('device_type')->toArray();
        $deviceCounts = $devices->pluck('count')->toArray();

        // Browser distribution (limit 5)
        $browsers = \App\Models\VisitorLog::selectRaw('browser, COUNT(*) as count')
            ->groupBy('browser')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();
        $browserLabels = $browsers->pluck('browser')->toArray();
        $browserCounts = $browsers->pluck('count')->toArray();

        // OS distribution (limit 5)
        $platforms = \App\Models\VisitorLog::selectRaw('platform, COUNT(*) as count')
            ->groupBy('platform')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();
        $platformLabels = $platforms->pluck('platform')->toArray();
        $platformCounts = $platforms->pluck('count')->toArray();

        return view('admin.dashboard', compact(
            'publishCount', 'publikasiIHI', 'beritaGLI', 'beritaCivic',
            'totalViews', 'uniqueVisitors', 'todayViews', 'todayUnique',
            'chartDates', 'chartViews', 'chartVisitors',
            'topPages', 'referrers',
            'deviceLabels', 'deviceCounts',
            'browserLabels', 'browserCounts',
            'platformLabels', 'platformCounts'
        ));
    }

    public function viewBerita()
    {
        $berita = Berita::select('*')
            ->orderBy('tanggal_rilis', 'desc')
            ->get();
        return view('admin.tampilBerita', ['berita' => $berita]);
    }

    public function viewTambahBerita()
    {
        return view('admin.tambahBerita');
    }

    public function tambahBerita(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'judul' => 'required',
            'judul_en' => 'nullable|string',
            'penulis' => 'required',
            'ringkasan' => 'required',
            'ringkasan_en' => 'nullable|string',
            'tanggal' => 'required',
            'editor' => 'required',
            'editor_en' => 'nullable|string',
            'thumbnail' => 'required|image|max:2048',
            'status' => 'required'
        ]);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $folder = 'thumbnail/' . date('Y') . '/' . date('m');
            $file = $request->file('thumbnail');
            $originalName = $file->getClientOriginalName();
            $thumbnail = $file->storeAs(
                $folder,
                $originalName,
                'public'
            );
        }

        Berita::create([
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'judul_en' => $request->judul_en,
            'penulis' => $request->penulis,
            'slug' => Str::slug($request->judul),
            'ringkasan_berita' => $request->ringkasan,
            'ringkasan_berita_en' => $request->ringkasan_en,
            'tanggal_rilis' => $request->tanggal,
            'isi_berita' => $request->editor,
            'isi_berita_en' => $request->editor_en,
            'gambar_berita' => $thumbnail,
            'status' => $request->status
        ]);

        return redirect()
            ->route('viewBerita')
            ->with('success', 'Berita berhasil dibuat');
    }

    public function viewEditBerita($id)
    {
        $berita = Berita::FindOrFail($id);
        return view('admin.editBerita', ['berita' => $berita]);
    }

    public function updateBerita(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required',
            'judul' => 'required',
            'judul_en' => 'nullable|string',
            'penulis' => 'required',
            'ringkasan' => 'required',
            'ringkasan_en' => 'nullable|string',
            'tanggal' => 'required',
            'editor' => 'required',
            'editor_en' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:2048',
            'status' => 'required'
        ]);

        $berita = Berita::findOrFail($id);

        $thumbnail = $berita->gambar_berita;

        if ($request->hasFile('thumbnail')) {
            $folder = 'thumbnail/' . date('Y') . '/' . date('m');
            $file = $request->file('thumbnail');
            $originalName = $file->getClientOriginalName();
            $thumbnail = $file->storeAs(
                $folder,
                $originalName,
                'public'
            );
        }

        $berita->update([
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'judul_en' => $request->judul_en,
            'penulis' => $request->penulis,
            'slug' => Str::slug($request->judul),
            'ringkasan_berita' => $request->ringkasan,
            'ringkasan_berita_en' => $request->ringkasan_en,
            'tanggal_rilis' => $request->tanggal,
            'isi_berita' => $request->editor,
            'isi_berita_en' => $request->editor_en,
            'gambar_berita' => $thumbnail,
            'status' => $request->status
        ]);

        // dd($berita);

        return redirect()
            ->route('viewBerita')
            ->with('success', 'Berita berhasil diperbarui');
    }

    public function hapusBerita($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();

        return redirect()
            ->route('viewBerita')
            ->with('success', 'Berita berhasil dihapus');
    }
}
