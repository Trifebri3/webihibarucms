<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\User;
use App\Models\Partner;
use App\Models\Program;
use App\Models\OtherPublication;
use App\Models\PublicationDownload;
use App\Models\PublicationType;
use App\Models\CookieConsent;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{
    public function index()
    {
        $data = Berita::select('*')
            ->where('status', 'publish')
            ->orderBy('created_at', 'desc')
            ->get();

        $partners = Partner::orderBy('nama', 'asc')->get();
        $programs = Program::orderBy('nama', 'asc')->get();
        $galleries = Gallery::with('program')->orderBy('created_at', 'desc')->get();

        return view('index', [
            'data' => $data,
            'partners' => $partners,
            'programs' => $programs,
            'galleries' => $galleries
        ]);
    }

    public function viewLogin()
    {
        return view('admin.user.login');
    }

    public function login(Request $request)
    {
        $credential = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        if (Auth::attempt($credential)) {
            $request->session()->regenerate();
            return redirect()->route('viewDashboard');
        }

        return back()->with('error', 'Username atau Password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function tentangKami()
    {
        return view('tentang-kami');
    }

    public function tim()
    {
        $pimpinan = \App\Models\Pengurus::where('kode', 'pimpinan')->orderBy('id', 'asc')->get();
        $penggerak = \App\Models\Pengurus::where('kode', 'penggerak')->orderBy('id', 'asc')->get();

        return view('tim', compact('pimpinan', 'penggerak'));
    }

    public function galeri()
    {
        $galleries = Gallery::with('program')->orderBy('created_at', 'desc')->paginate(12);
        return view('galeri', [
            'galleries' => $galleries
        ]);
    }

    public function publikasi(Request $request)
    {
        $selectedProgram = $request->query('program');
        $selectedType = $request->query('type');
        $searchQuery = $request->query('search');

        // ---- 1. Query builder helper for other publications ----
        $pubQuery = OtherPublication::with(['type', 'program', 'subprogram']);

        if ($selectedProgram && $selectedProgram !== 'all') {
            $pubQuery->where('program_id', $selectedProgram);
        }
        if ($selectedType && $selectedType !== 'all') {
            $pubQuery->where('type_id', $selectedType);
        }
        if ($searchQuery) {
            $pubQuery->where(function($q) use ($searchQuery) {
                $q->where('title', 'like', "%{$searchQuery}%")
                  ->orWhere('description', 'like', "%{$searchQuery}%")
                  ->orWhere('content', 'like', "%{$searchQuery}%");
            });
        }

        // Pinned/Featured Reports
        $featuredReportsQuery = clone $pubQuery;
        $featuredReports = $featuredReportsQuery->whereHas('type', function($q){
            $q->where('slug', 'report');
        })->orderBy('is_pinned', 'desc')
          ->orderBy('is_featured', 'desc')
          ->orderBy('created_at', 'desc')
          ->take(4)
          ->get();

        // Reports
        $reportsQuery = clone $pubQuery;
        $reports = $reportsQuery->whereHas('type', function($q){
            $q->where('slug', 'report');
        })->orderBy('created_at', 'desc')
          ->paginate(6, ['*'], 'page_reports')
          ->withQueryString();

        // Media Coverages
        $coverageQuery = clone $pubQuery;
        $mediaCoverages = $coverageQuery->whereHas('type', function($q){
            $q->where('slug', 'media-coverage');
        })->orderBy('created_at', 'desc')
          ->paginate(6, ['*'], 'page_coverages')
          ->withQueryString();

        // Media Insights
        $insightQuery = clone $pubQuery;
        $mediaInsights = $insightQuery->whereHas('type', function($q){
            $q->where('slug', 'media-insight');
        })->orderBy('created_at', 'desc')
          ->paginate(6, ['*'], 'page_insights')
          ->withQueryString();

        // Books & Publications
        $booksQuery = clone $pubQuery;
        $booksPublications = $booksQuery->whereHas('type', function($q){
            $q->whereIn('slug', ['book', 'paper', 'module', 'panduan', 'handbook', 'e-book']);
        })->orderBy('created_at', 'desc')
          ->paginate(6, ['*'], 'page_books')
          ->withQueryString();

        // ---- 2. ARTICLES (Local Berita + API posts) ----
        $localArticles = Berita::where('status', 'publish')->get();
        $apiArticles = Cache::remember('api_articles_filtered', 60, function () {
            try {
                $response = Http::withoutVerifying()->timeout(5)->get('https://profil.instituthijauindonesia.or.id/api/articles');
                if ($response->successful()) {
                    return $response->json()['data'] ?? [];
                }
            } catch (\Exception $e) {
                // Fail silently
            }
            return [];
        });

        $articlesMerged = collect();
        foreach ($localArticles as $item) {
            $programName = $item->kategori;
            if ($programName === 'GLI') $programName = 'Green Leadership Indonesia';
            if ($programName === 'CIVIC') $programName = 'Civic Education';
            
            $articlesMerged->push([
                'id' => 'local_' . $item->id,
                'title' => $item->localized_judul,
                'slug' => $item->slug,
                'program' => $programName,
                'kategori' => 'Blog',
                'gambar' => $item->gambar_berita ? asset('storage/' . $item->gambar_berita) : asset('img/about.jpg'),
                'penulis' => $item->penulis,
                'tanggal' => $item->tanggal_rilis,
                'ringkasan' => $item->localized_ringkasan,
                'is_local' => true,
                'views' => $item->views ?? 0
            ]);
        }

        foreach ($apiArticles as $item) {
            $type = strtolower($item['type'] ?? '');
            if ($type !== 'post' && $type !== 'blog' && $type !== 'berita' && $type !== 'artikel') {
                continue;
            }
            $programName = $item['program']['name'] ?? 'Umum';
            $kategoriName = ucfirst($item['type'] ?? 'Post');
            if ($kategoriName === 'Post') $kategoriName = 'Blog';

            $articlesMerged->push([
                'id' => 'api_' . $item['id'],
                'title' => $item['title'],
                'slug' => $item['slug'],
                'program' => $programName,
                'kategori' => $kategoriName,
                'gambar' => !empty($item['cover_url']) ? $item['cover_url'] : (!empty($item['program']['logo_url']) ? $item['program']['logo_url'] : asset('img/about.jpg')),
                'penulis' => $item['author']['name'] ?? 'Admin',
                'tanggal' => $item['published_at'] ?? $item['created_at'],
                'ringkasan' => $item['preview_text'],
                'is_local' => false,
                'views' => 0
            ]);
        }

        // Sort by date descending
        $articlesMerged = $articlesMerged->sortByDesc(function ($item) {
            return strtotime($item['tanggal']);
        });

        // Filter articles by search or program
        if ($searchQuery) {
            $articlesMerged = $articlesMerged->filter(function ($item) use ($searchQuery) {
                return str_contains(strtolower($item['title']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['ringkasan']), strtolower($searchQuery));
            });
        }
        if ($selectedProgram && $selectedProgram !== 'all') {
            $progObj = Program::find($selectedProgram);
            if ($progObj) {
                $articlesMerged = $articlesMerged->filter(function ($item) use ($progObj) {
                    return strtolower($item['program']) === strtolower($progObj->nama);
                });
            }
        }

        // Paginate articles (6 per page)
        $currentPage = LengthAwarePaginator::resolveCurrentPage('page_articles');
        $perPage = 6;
        $currentItems = $articlesMerged->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedArticles = new LengthAwarePaginator(
            $currentItems,
            $articlesMerged->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'pageName' => 'page_articles', 'query' => $request->query()]
        );

        $allPrograms = Program::orderBy('nama', 'asc')->get();
        $allTypes = PublicationType::orderBy('name', 'asc')->get();

        return view('publikasi', [
            'latestArticles' => $paginatedArticles,
            'featuredReports' => $featuredReports,
            'latestReports' => $reports,
            'mediaInsights' => $mediaInsights,
            'mediaCoverages' => $mediaCoverages,
            'otherPublications' => $booksPublications,
            'programsList' => $allPrograms,
            'typesList' => $allTypes,
            'selectedProgram' => $selectedProgram ?? 'all',
            'selectedType' => $selectedType ?? 'all',
            'searchQuery' => $searchQuery
        ]);
    }

    public function viewDetailPublikasi($slug)
    {
        // 1. Check in other_publications first
        $pub = OtherPublication::with(['type', 'program', 'subprogram'])->where('slug', $slug)->first();
        if ($pub) {
            $pub->increment('views');

            // Find related publications
            $related = OtherPublication::where('type_id', $pub->type_id)
                ->where('id', '!=', $pub->id)
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();

            return view('detailPublikasiLainnya', [
                'pub' => $pub,
                'related' => $related,
                'og_title' => $pub->localized_title,
                'og_desc' => Str::limit($pub->localized_description, 160),
                'og_image' => asset('storage/' . $pub->banner)
            ]);
        }

        // 2. Check local database for Berita
        $local = Berita::where('slug', $slug)->where('status', 'publish')->first();
        if ($local) {
            $local->increment('views');
            
            $berita = (object)[
                'judul' => $local->localized_judul,
                'kategori' => $local->kategori,
                'penulis' => $local->penulis,
                'tanggal_rilis' => $local->tanggal_rilis,
                'views' => $local->views,
                'gambar_berita' => $local->gambar_berita,
                'isi_berita' => $local->localized_isi,
                'is_local' => true
            ];
            
            $latest = Berita::where('status', 'publish')->orderBy('created_at', 'desc')->limit(6)->get();
            return view('detailPublikasi', [
                'berita' => $berita, 
                'dataBerita' => $latest,
                'og_title' => $local->localized_judul,
                'og_desc' => Str::limit(strip_tags($local->localized_isi), 160),
                'og_image' => $local->gambar_berita ? asset('storage/' . $local->gambar_berita) : asset('img/logo-ihi.png')
            ]);
        }

        // 3. Fetch API Articles and search by slug
        $apiArticles = Cache::remember('api_articles', 60, function () {
            try {
                $response = Http::withoutVerifying()->timeout(5)->get('https://profil.instituthijauindonesia.or.id/api/articles');
                if ($response->successful()) {
                    return $response->json()['data'] ?? [];
                }
            } catch (\Exception $e) {
                // Fail silently
            }
            return [];
        });

        $foundApiItem = null;
        foreach ($apiArticles as $item) {
            if ($item['slug'] === $slug) {
                $type = strtolower($item['type'] ?? '');
                if ($type !== 'post' && $type !== 'blog' && $type !== 'berita' && $type !== 'artikel') {
                    continue;
                }
                $foundApiItem = $item;
                break;
            }
        }

        if ($foundApiItem) {
            $htmlContent = '';
            if (isset($foundApiItem['content_blocks'])) {
                foreach ($foundApiItem['content_blocks'] as $block) {
                    if ($block['type'] === 'text') {
                        if (!empty($block['heading'])) {
                            $htmlContent .= '<h3>' . e($block['heading']) . '</h3>';
                        }
                        if (!empty($block['body'])) {
                            $htmlContent .= '<p>' . nl2br(e($block['body'])) . '</p>';
                        }
                    }
                }
            }
            
            $programName = $foundApiItem['program']['name'] ?? 'Umum';
            $kategoriName = ucfirst($foundApiItem['type'] ?? 'Post');
            if ($kategoriName === 'Post') $kategoriName = 'Blog';

            $berita = (object)[
                'judul' => $foundApiItem['title'],
                'kategori' => $programName . ' (' . $kategoriName . ')',
                'penulis' => $foundApiItem['author']['name'] ?? 'Admin',
                'tanggal_rilis' => $foundApiItem['published_at'] ?? $foundApiItem['created_at'],
                'views' => 0,
                'gambar_berita' => !empty($foundApiItem['cover_url']) ? $foundApiItem['cover_url'] : null,
                'isi_berita' => $htmlContent,
                'is_local' => false,
                'api_logo' => $foundApiItem['program']['logo_url'] ?? null
            ];

            $latest = Berita::where('status', 'publish')->orderBy('created_at', 'desc')->limit(6)->get();
            return view('detailPublikasi', [
                'berita' => $berita, 
                'dataBerita' => $latest,
                'og_title' => $foundApiItem['title'],
                'og_desc' => Str::limit($foundApiItem['preview_text'] ?? '', 160),
                'og_image' => !empty($foundApiItem['cover_url']) ? $foundApiItem['cover_url'] : (!empty($foundApiItem['program']['logo_url']) ? $foundApiItem['program']['logo_url'] : asset('img/logo-ihi.png'))
            ]);
        }

        abort(404);
    }

    public function downloadPublication(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'institution' => 'nullable|string|max:255',
            'purpose' => 'nullable|string|max:1000'
        ]);

        $pub = OtherPublication::findOrFail($id);

        if (!$pub->pdf_file) {
            return redirect()->back()->with('error', 'File laporan tidak ditemukan.');
        }

        PublicationDownload::create([
            'publication_id' => $id,
            'name' => $request->name,
            'email' => $request->email,
            'institution' => $request->institution,
            'purpose' => $request->purpose
        ]);

        $pub->increment('downloads');

        $filePath = storage_path('app/public/' . $pub->pdf_file);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Dokumen fisik laporan tidak ditemukan di server.');
        }

        return response()->download($filePath);
    }

    public function kontakKami()
    {
        return view('kontak-kami');
    }

    public function greenLeadership()
    {

        return view('program-kami.green-leader.index');
    }

    public function civicEducation()
    {
        return view('program-kami.civic-edu.index');
    }

    public function youRings()
    {
        return view('program-kami.you-rings.index');
    }

    public function logCookieConsent(Request $request)
    {
        $request->validate([
            'page_url' => 'nullable|string',
            'consent_type' => 'nullable|string'
        ]);

        CookieConsent::create([
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'page_url' => $request->input('page_url'),
            'consent_type' => $request->input('consent_type', 'all'),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Consent logged successfully.']);
    }

    public function sitemap()
    {
        $posts = Berita::where('status', 'publish')->orderBy('updated_at', 'desc')->get();
        $publications = OtherPublication::orderBy('updated_at', 'desc')->get();

        $urls = [];

        // Static routes names
        $staticRoutes = [
            'viewHome',
            'viewTentangKami',
            'viewTim',
            'viewPublikasi',
            'viewKontakKami',
            'viewGreenLeadership',
            'viewCivicEducation',
            'viewYouRings'
        ];

        foreach ($staticRoutes as $route) {
            try {
                $urls[] = [
                    'loc' => route($route),
                    'lastmod' => now()->startOfDay()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => ($route === 'viewHome') ? '1.0' : '0.8',
                ];
            } catch (\Exception $e) {
                // Fail silently
            }
        }

        // Local dynamic news
        foreach ($posts as $post) {
            $loc = '';
            $kategori = strtoupper($post->kategori);
            if (in_array($kategori, ['GROW', 'GLI', 'SUAR'])) {
                $loc = route('viewDetailBerita', ['slug' => $post->slug]);
            } elseif ($kategori === 'CIVIC') {
                $loc = route('viewDetailBeritaCivic', ['slug' => $post->slug]);
            } else {
                $loc = route('viewDetailPublikasi', ['slug' => $post->slug]);
            }

            $urls[] = [
                'loc' => $loc,
                'lastmod' => $post->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        // Dynamic publications
        foreach ($publications as $pub) {
            $urls[] = [
                'loc' => route('viewDetailPublikasi', ['slug' => $pub->slug]),
                'lastmod' => $pub->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }

    public function switchLanguage($locale)
    {
        if (in_array($locale, ['en', 'id'])) {
            session()->put('locale', $locale);
        }
        return redirect()->back();
    }

    public function alumni()
    {
        $alumni = [
            [
                'nama' => 'Ahmad Fauzi',
                'program' => 'Green Leadership Indonesia',
                'angkatan' => 'Angkatan 3 (2023)',
                'provinsi' => 'Jawa Barat',
                'testimoni' => 'IHI membuka mata saya tentang pentingnya keadilan ekologis di atas sekadar menanam pohon.',
                'inisial' => 'AF'
            ],
            [
                'nama' => 'Siti Aminah',
                'program' => 'Green Youth Movement',
                'angkatan' => 'Angkatan 2 (2024)',
                'provinsi' => 'Sulawesi Selatan',
                'testimoni' => 'Program ini menghubungkan saya dengan pemuda-pemudi inspiratif di seluruh Indonesia untuk menjaga alam.',
                'inisial' => 'SA'
            ],
            [
                'nama' => 'Budi Santoso',
                'program' => 'Civic Education',
                'angkatan' => 'Angkatan 1 (2022)',
                'provinsi' => 'Sumatera Utara',
                'testimoni' => 'Pemberdayaan politik hijau membantu kami memperjuangkan hak atas tanah adat di komunitas lokal kami.',
                'inisial' => 'BS'
            ],
            [
                'nama' => 'Dewi Lestari',
                'program' => 'Green Public Interest Lawyer',
                'angkatan' => 'Angkatan 4 (2025)',
                'provinsi' => 'Papua',
                'testimoni' => 'Ilmu hukum lingkungan sangat krusial dalam mendampingi masyarakat adat menghadapi sengketa lahan.',
                'inisial' => 'DL'
            ],
            [
                'nama' => 'Rian Hidayat',
                'program' => 'Laboratorium Keadilan Sosial',
                'angkatan' => 'Angkatan 1 (2023)',
                'provinsi' => 'Kalimantan Timur',
                'testimoni' => 'Riset spasial konflik agraria memperkokoh advokasi lingkungan hidup berbasis data ilmiah.',
                'inisial' => 'RH'
            ],
            [
                'nama' => 'Larasati',
                'program' => 'Jurnal Peradaban Hijau',
                'angkatan' => 'Angkatan 2 (2024)',
                'provinsi' => 'D.I. Yogyakarta',
                'testimoni' => 'Menulis opini kritis membantu mengedukasi generasi muda tentang urgensi krisis iklim.',
                'inisial' => 'LR'
            ]
        ];

        return view('alumni', compact('alumni'));
    }

    public function logAdView($id)
    {
        $ad = \App\Models\Ad::findOrFail($id);
        $ad->increment('views');
        return response()->json(['success' => true]);
    }

    public function logAdClick($id)
    {
        $ad = \App\Models\Ad::findOrFail($id);
        $ad->increment('clicks');
        return response()->json(['success' => true]);
    }
}
