<?php

namespace App\Http\Controllers;

use App\Models\OtherPublication;
use App\Models\PublicationDownload;
use App\Models\PublicationType;
use App\Models\PublicationSubprogram;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class OtherPublicationController extends Controller
{
    public function index()
    {
        $publications = OtherPublication::with(['type', 'program', 'subprogram'])->orderBy('created_at', 'desc')->get();
        return view('admin.publications.index', compact('publications'));
    }

    public function create()
    {
        $types = PublicationType::orderBy('name', 'asc')->get();
        $programs = Program::orderBy('nama', 'asc')->get();
        $subprograms = PublicationSubprogram::orderBy('name', 'asc')->get();
        return view('admin.publications.create', compact('types', 'programs', 'subprograms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_en' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'banner' => 'required|image|max:3072', // max 3MB
            'pdf_file' => 'nullable|mimes:pdf|max:10240', // max 10MB
            'type_id' => 'required|exists:publication_types,id',
            'program_id' => 'nullable|exists:programs,id',
            'subprogram_id' => 'nullable|exists:publication_subprograms,id',
            'year' => 'required|integer',
            'author' => 'nullable|string|max:255',
            'media_logo' => 'nullable|image|max:1024',
            'media_url' => 'nullable|url',
            'preview_pages.*' => 'nullable|image|max:3072'
        ]);

        $slug = Str::slug($request->title);
        $count = OtherPublication::where('slug', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }

        // Upload banner cover
        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $yearDir = date('Y');
            $bannerPath = $request->file('banner')->store("publication_banners/{$yearDir}", 'public');
        }

        // Upload PDF Document
        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $yearDir = date('Y');
            $pdfPath = $request->file('pdf_file')->store("publication_pdfs/{$yearDir}", 'public');
        }

        // Upload media coverage logo if present
        $mediaLogoPath = null;
        if ($request->hasFile('media_logo')) {
            $yearDir = date('Y');
            $mediaLogoPath = $request->file('media_logo')->store("media_logos/{$yearDir}", 'public');
        }

        // Upload page previews if present
        $previewPaths = [];
        if ($request->hasFile('preview_pages')) {
            $yearDir = date('Y');
            foreach ($request->file('preview_pages') as $file) {
                $previewPaths[] = $file->store("publication_previews/{$yearDir}", 'public');
            }
        }

        // Construct metadata object
        $metadata = [];
        if ($request->filled('media_name') || $request->filled('media_url') || $mediaLogoPath) {
            $metadata['media_name'] = $request->media_name;
            $metadata['media_url'] = $request->media_url;
            if ($mediaLogoPath) {
                $metadata['media_logo'] = $mediaLogoPath;
            }
        }
        if ($request->filled('source_type')) {
            $metadata['source_type'] = $request->source_type;
        }
        if (!empty($previewPaths)) {
            $metadata['preview_pages'] = $previewPaths;
        }

        OtherPublication::create([
            'title' => $request->title,
            'title_en' => $request->title_en,
            'slug' => $slug,
            'description' => $request->description,
            'description_en' => $request->description_en,
            'content' => $request->content,
            'content_en' => $request->content_en,
            'banner' => $bannerPath,
            'pdf_file' => $pdfPath,
            'type_id' => $request->type_id,
            'program_id' => $request->program_id,
            'subprogram_id' => $request->subprogram_id,
            'year' => $request->year,
            'author' => $request->author,
            'is_pinned' => $request->has('is_pinned'),
            'is_featured' => $request->has('is_featured'),
            'views' => 0,
            'downloads' => 0,
            'metadata' => $metadata
        ]);

        return redirect()->route('publications.index')->with('success', 'Publikasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $publication = OtherPublication::findOrFail($id);
        $types = PublicationType::orderBy('name', 'asc')->get();
        $programs = Program::orderBy('nama', 'asc')->get();
        $subprograms = PublicationSubprogram::orderBy('name', 'asc')->get();
        return view('admin.publications.edit', compact('publication', 'types', 'programs', 'subprograms'));
    }

    public function update(Request $request, $id)
    {
        $publication = OtherPublication::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_en' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'banner' => 'nullable|image|max:3072',
            'pdf_file' => 'nullable|mimes:pdf|max:10240',
            'type_id' => 'required|exists:publication_types,id',
            'program_id' => 'nullable|exists:programs,id',
            'subprogram_id' => 'nullable|exists:publication_subprograms,id',
            'year' => 'required|integer',
            'author' => 'nullable|string|max:255',
            'media_logo' => 'nullable|image|max:1024',
            'media_url' => 'nullable|url',
            'preview_pages.*' => 'nullable|image|max:3072'
        ]);

        if ($request->title !== $publication->title) {
            $slug = Str::slug($request->title);
            $count = OtherPublication::where('slug', $slug)->where('id', '!=', $id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . time();
            }
            $publication->slug = $slug;
        }

        $publication->title = $request->title;
        $publication->title_en = $request->title_en;
        $publication->description = $request->description;
        $publication->description_en = $request->description_en;
        $publication->content = $request->content;
        $publication->content_en = $request->content_en;
        $publication->type_id = $request->type_id;
        $publication->program_id = $request->program_id;
        $publication->subprogram_id = $request->subprogram_id;
        $publication->year = $request->year;
        $publication->author = $request->author;
        $publication->is_pinned = $request->has('is_pinned');
        $publication->is_featured = $request->has('is_featured');

        // Handle cover banner replacement
        if ($request->hasFile('banner')) {
            if ($publication->banner) {
                Storage::disk('public')->delete($publication->banner);
            }
            $yearDir = date('Y');
            $publication->banner = $request->file('banner')->store("publication_banners/{$yearDir}", 'public');
        }

        // Handle PDF document replacement
        if ($request->hasFile('pdf_file')) {
            if ($publication->pdf_file) {
                Storage::disk('public')->delete($publication->pdf_file);
            }
            $yearDir = date('Y');
            $publication->pdf_file = $request->file('pdf_file')->store("publication_pdfs/{$yearDir}", 'public');
        }

        // Handle JSON metadata variables
        $metadata = $publication->metadata ?? [];

        // Media coverage elements
        if ($request->filled('media_name')) {
            $metadata['media_name'] = $request->media_name;
        }
        if ($request->filled('media_url')) {
            $metadata['media_url'] = $request->media_url;
        }
        if ($request->hasFile('media_logo')) {
            if (!empty($metadata['media_logo'])) {
                Storage::disk('public')->delete($metadata['media_logo']);
            }
            $yearDir = date('Y');
            $metadata['media_logo'] = $request->file('media_logo')->store("media_logos/{$yearDir}", 'public');
        }

        // Media Insight elements
        if ($request->filled('source_type')) {
            $metadata['source_type'] = $request->source_type;
        }

        // Report preview pages
        if ($request->hasFile('preview_pages')) {
            if (!empty($metadata['preview_pages'])) {
                foreach ($metadata['preview_pages'] as $oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $previewPaths = [];
            $yearDir = date('Y');
            foreach ($request->file('preview_pages') as $file) {
                $previewPaths[] = $file->store("publication_previews/{$yearDir}", 'public');
            }
            $metadata['preview_pages'] = $previewPaths;
        }

        $publication->metadata = $metadata;
        $publication->save();

        return redirect()->route('publications.index')->with('success', 'Publikasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $publication = OtherPublication::findOrFail($id);

        if ($publication->banner) {
            Storage::disk('public')->delete($publication->banner);
        }
        if ($publication->pdf_file) {
            Storage::disk('public')->delete($publication->pdf_file);
        }
        
        $metadata = $publication->metadata ?? [];
        if (!empty($metadata['media_logo'])) {
            Storage::disk('public')->delete($metadata['media_logo']);
        }
        if (!empty($metadata['preview_pages'])) {
            foreach ($metadata['preview_pages'] as $oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $publication->delete();

        return redirect()->route('publications.index')->with('success', 'Publikasi berhasil dihapus.');
    }

    public function viewLeads($id)
    {
        $publication = OtherPublication::findOrFail($id);
        $leads = PublicationDownload::where('publication_id', $id)->orderBy('created_at', 'desc')->get();
        return view('admin.publications.downloads', compact('publication', 'leads'));
    }

    public function analytics()
    {
        $totalViews = OtherPublication::sum('views');
        $totalDownloads = OtherPublication::sum('downloads');
        
        // Top downloaded reports
        $topDownloaded = OtherPublication::whereHas('type', function($q) {
            $q->where('slug', 'report');
        })->orderBy('downloads', 'desc')->limit(5)->get();

        // Downloads per Program category
        $downloadsPerProgram = OtherPublication::join('programs', 'other_publications.program_id', '=', 'programs.id')
            ->select('programs.nama as program_name', DB::raw('SUM(other_publications.downloads) as total_downloads'))
            ->groupBy('programs.id', 'programs.nama')
            ->orderBy('total_downloads', 'desc')
            ->get();
            
        $ihiDownloads = OtherPublication::whereNull('program_id')->sum('downloads');

        // Downloads grouped per Year
        $downloadsPerYear = OtherPublication::select('year', DB::raw('SUM(downloads) as total_downloads'))
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->get();

        // Most viewed records
        $mostViewed = OtherPublication::with('type')->orderBy('views', 'desc')->limit(5)->get();

        // Complete Leads list
        $leads = PublicationDownload::with('publication')->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.publications.analytics', compact(
            'totalViews',
            'totalDownloads',
            'topDownloaded',
            'downloadsPerProgram',
            'ihiDownloads',
            'downloadsPerYear',
            'mostViewed',
            'leads'
        ));
    }
}
