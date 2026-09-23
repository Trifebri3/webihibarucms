@extends('admin.layout.master')
@section('content')
<style>
    .conditional-group {
        display: none;
        border-left: 3px solid var(--accent);
        padding-left: 15px;
        margin-bottom: 20px;
        background-color: #fcfdfe;
        padding-top: 15px;
        padding-bottom: 5px;
        border-radius: 0 8px 8px 0;
    }
</style>

<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Edit Publikasi</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('publications.index')}}">Publikasi</a></li>
                    <li class="breadcrumb-item">Edit</li>
                </ul>
            </div>
        </div>
        <!-- [ page-header ] end -->
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-top-0">
                        <div class="card-body personal-info">
                            <div class="mb-4">
                                <h5 class="fw-bold mb-0">Edit Publikasi</h5>
                            </div>
                            
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <form action="{{ route('publications.update', $publication->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Title -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="title" class="fw-semibold">Judul Publikasi *</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="title" id="title" class="form-control" placeholder="Contoh: Laporan Penilaian Dampak Keadilan Sosial 2026" value="{{ old('title', $publication->title) }}" required>
                                    </div>
                                </div>

                                <!-- Title EN -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="title_en" class="fw-semibold text-success">Judul Publikasi (EN)</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="title_en" id="title_en" class="form-control" placeholder="Example: Social Justice Impact Assessment Report 2026" value="{{ old('title_en', $publication->title_en) }}">
                                        <small class="text-muted mt-1 d-block">Opsional. Biarkan kosong jika tidak memerlukan terjemahan.</small>
                                    </div>
                                </div>

                                <!-- Dynamic Type Select -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="type_id" class="fw-semibold">Tipe Publikasi *</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <select name="type_id" id="type_id" class="form-select" onchange="toggleFormFields()" required>
                                            <option value="" disabled>-- Pilih Tipe Publikasi --</option>
                                            @foreach($types as $t)
                                                <option value="{{ $t->id }}" data-slug="{{ $t->slug }}" {{ old('type_id', $publication->type_id) == $t->id ? 'selected' : '' }}>
                                                    {{ $t->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Program Select -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="program_id" class="fw-semibold">Program *</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <select name="program_id" id="program_id" class="form-select">
                                            <option value="">IHI (Official Institut / Umum)</option>
                                            @foreach($programs as $prog)
                                                <option value="{{ $prog->id }}" {{ old('program_id', $publication->program_id) == $prog->id ? 'selected' : '' }}>
                                                    {{ $prog->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Subprogram Select -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="subprogram_id" class="fw-semibold">Sub-Program (Opsional)</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <select name="subprogram_id" id="subprogram_id" class="form-select">
                                            <option value="">-- Pilih Sub-Program --</option>
                                            @foreach($subprograms as $sub)
                                                <option value="{{ $sub->id }}" {{ old('subprogram_id', $publication->subprogram_id) == $sub->id ? 'selected' : '' }}>
                                                    {{ $sub->name }} ({{ $sub->program->nama ?? 'Official IHI' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Year & Author -->
                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <div class="row align-items-center">
                                            <div class="col-lg-4">
                                                <label for="year" class="fw-semibold">Tahun Publikasi *</label>
                                            </div>
                                            <div class="col-lg-8">
                                                <input type="number" name="year" id="year" class="form-control" value="{{ old('year', $publication->year) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row align-items-center">
                                            <div class="col-lg-4">
                                                <label for="author" class="fw-semibold">Penulis / Sumber</label>
                                            </div>
                                            <div class="col-lg-8">
                                                <input type="text" name="author" id="author" class="form-control" placeholder="Contoh: Tim Research IHI, Penulis Opini" value="{{ old('author', $publication->author) }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description (Short) -->
                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="description" class="fw-semibold">Ringkasan Pendek *</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <textarea name="description" id="description" rows="3" class="form-control" placeholder="Ringkasan singkat 100-200 karakter..." required>{{ old('description', $publication->description) }}</textarea>
                                    </div>
                                </div>

                                <!-- Description EN -->
                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="description_en" class="fw-semibold text-success">Ringkasan Pendek (EN)</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <textarea name="description_en" id="description_en" rows="3" class="form-control" placeholder="Short English summary of 100-200 characters...">{{ old('description_en', $publication->description_en) }}</textarea>
                                        <small class="text-muted mt-1 d-block">Opsional. Biarkan kosong jika tidak memerlukan terjemahan.</small>
                                    </div>
                                </div>

                                <!-- Executive Summary / Full Content -->
                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="content" class="fw-semibold">Isi Lengkap / Ringkasan Eksekutif</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <textarea name="content" id="content" rows="6" class="form-control" placeholder="Detail executive summary laporan atau isi penuh opini publikasi...">{{ old('content', $publication->content) }}</textarea>
                                    </div>
                                </div>

                                <!-- Content EN -->
                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="content_en" class="fw-semibold text-success">Isi Lengkap / Ringkasan (EN)</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <textarea name="content_en" id="content_en" rows="6" class="form-control" placeholder="Detailed English executive summary or full content of publication...">{{ old('content_en', $publication->content_en) }}</textarea>
                                        <small class="text-muted mt-1 d-block">Opsional. Biarkan kosong jika tidak memerlukan terjemahan.</small>
                                    </div>
                                </div>

                                <!-- Cover Banner -->
                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="banner" class="fw-semibold">Banner Sampul</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="mb-3">
                                            <p class="text-muted mb-1">Banner Saat Ini:</p>
                                            <img src="{{ asset('storage/' . $publication->banner) }}" alt="Banner Current" style="max-height: 100px; width: 150px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; padding: 2px;">
                                        </div>
                                        <input type="file" name="banner" id="banner" class="form-control" accept="image/*">
                                        <small class="text-muted mt-1 d-block">Pilihlah file cover / banner baru jika ingin menggantinya (maks 3MB).</small>
                                    </div>
                                </div>

                                <!-- Pin & Feature Checkboxes -->
                                <div class="row mb-4">
                                    <div class="col-lg-10 offset-lg-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned" value="1" {{ $publication->is_pinned ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="is_pinned">Pin Report (Sematkan di atas)</label>
                                        </div>
                                        <div class="form-check form-check-inline ms-3">
                                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ $publication->is_featured ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="is_featured">Featured (Tampilkan di Unggulan)</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- CONDITIONAL FIELD: MEDIA COVERAGE -->
                                <div id="group_media_coverage" class="conditional-group">
                                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-bullhorn me-1"></i> Data Publikasi Liputan Media</h6>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-lg-2">
                                            <label for="media_name" class="fw-semibold">Nama Media</label>
                                        </div>
                                        <div class="col-lg-10">
                                            <input type="text" name="media_name" id="media_name" class="form-control" placeholder="Contoh: Tempo, Katadata, Mongabay" value="{{ old('media_name', $publication->metadata['media_name'] ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-start">
                                        <div class="col-lg-2 pt-2">
                                            <label for="media_logo" class="fw-semibold">Logo Media</label>
                                        </div>
                                        <div class="col-lg-10">
                                            @if(!empty($publication->metadata['media_logo']))
                                            <div class="mb-3">
                                                <p class="text-muted mb-1">Logo Media Saat Ini:</p>
                                                <img src="{{ asset('storage/' . $publication->metadata['media_logo']) }}" alt="Media Logo" style="max-height: 40px; border-radius: 4px; padding: 2px; border: 1px solid #ddd; background: #fff;">
                                            </div>
                                            @endif
                                            <input type="file" name="media_logo" id="media_logo" class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-lg-2">
                                            <label for="media_url" class="fw-semibold">URL Sumber Berita</label>
                                        </div>
                                        <div class="col-lg-10">
                                            <input type="url" name="media_url" id="media_url" class="form-control" placeholder="https://tempo.co/read/123..." value="{{ old('media_url', $publication->metadata['media_url'] ?? '') }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- CONDITIONAL FIELD: MEDIA INSIGHT -->
                                <div id="group_media_insight" class="conditional-group">
                                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-lightbulb me-1"></i> Data Media Insight</h6>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-lg-2">
                                            <label for="source_type" class="fw-semibold">Tipe Sumber</label>
                                        </div>
                                        <div class="col-lg-10">
                                            <select name="source_type" id="source_type" class="form-select">
                                                <option value="pdf" {{ (old('source_type', $publication->metadata['source_type'] ?? '') == 'pdf') ? 'selected' : '' }}>Dokumen PDF</option>
                                                <option value="article" {{ (old('source_type', $publication->metadata['source_type'] ?? '') == 'article') ? 'selected' : '' }}>Artikel Teks</option>
                                                <option value="api" {{ (old('source_type', $publication->metadata['source_type'] ?? '') == 'api') ? 'selected' : '' }}>API Data</option>
                                                <option value="dashboard" {{ (old('source_type', $publication->metadata['source_type'] ?? '') == 'dashboard') ? 'selected' : '' }}>Dashboard Interaktif</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- CONDITIONAL FIELD: REPORT / BOOK PREVIEWS -->
                                <div id="group_previews" class="conditional-group">
                                    <h6 class="fw-bold mb-3 text-primary"><i class="far fa-images me-1"></i> Halaman Pratinjau (Preview Pages)</h6>
                                    <div class="row mb-3 align-items-start">
                                        <div class="col-lg-2 pt-2">
                                            <label for="preview_pages" class="fw-semibold">Upload Halaman Preview</label>
                                        </div>
                                        <div class="col-lg-10">
                                            @if(!empty($publication->metadata['preview_pages']))
                                            <div class="mb-3">
                                                <p class="text-muted mb-2">Pratinjau Halaman Saat Ini:</p>
                                                <div class="d-flex gap-2 flex-wrap">
                                                    @foreach($publication->metadata['preview_pages'] as $prev)
                                                        <img src="{{ asset('storage/' . $prev) }}" alt="Preview" style="max-height: 80px; width: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; padding: 2px;">
                                                    @endforeach
                                                </div>
                                            </div>
                                            @endif
                                            <input type="file" name="preview_pages[]" id="preview_pages" class="form-control" accept="image/*" multiple>
                                            <small class="text-muted mt-1 d-block">Unggah file baru jika ingin mengganti seluruh halaman pratinjau (maks 3MB per file).</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- CONDITIONAL FIELD: PDF FILE ATTACHMENT -->
                                <div id="group_pdf" class="conditional-group">
                                    <h6 class="fw-bold mb-3 text-primary"><i class="far fa-file-pdf me-1"></i> File PDF Unduhan</h6>
                                    <div class="row mb-3 align-items-start">
                                        <div class="col-lg-2 pt-2">
                                            <label for="pdf_file" class="fw-semibold">Berkas Laporan (PDF)</label>
                                        </div>
                                        <div class="col-lg-10">
                                            @if($publication->pdf_file)
                                            <div class="mb-3">
                                                <p class="text-muted mb-1">File PDF Saat Ini:</p>
                                                <a href="{{ asset('storage/' . $publication->pdf_file) }}" target="_blank" class="btn btn-sm btn-light border text-dark fw-bold">
                                                    <i class="far fa-file-pdf text-danger me-1"></i> Lihat Dokumen
                                                </a>
                                            </div>
                                            @endif
                                            <input type="file" name="pdf_file" id="pdf_file" class="form-control" accept="application/pdf">
                                            <small class="text-muted mt-1 d-block">Berkas PDF ini akan diunduh secara resmi oleh pengunjung melalui gate form (maks 20MB).</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-10 offset-lg-2">
                                        <button class="btn btn-primary" type="submit">Perbarui Publikasi</button>
                                        <a href="{{ route('publications.index') }}" class="btn btn-light ms-2">Batal</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function toggleFormFields() {
        var select = document.getElementById('type_id');
        if (!select || select.selectedIndex === -1) return;
        
        var selectedOption = select.options[select.selectedIndex];
        var slug = selectedOption.getAttribute('data-slug') || '';
        slug = slug.toLowerCase().replace('_', '-');

        // Hide all conditional areas
        document.getElementById('group_media_coverage').style.display = 'none';
        document.getElementById('group_media_insight').style.display = 'none';
        document.getElementById('group_previews').style.display = 'none';
        document.getElementById('group_pdf').style.display = 'none';

        if (slug === 'media-coverage') {
            document.getElementById('group_media_coverage').style.display = 'block';
        } else if (slug === 'media-insight' || slug === 'insight') {
            document.getElementById('group_media_insight').style.display = 'block';
            document.getElementById('group_pdf').style.display = 'block';
        } else if (slug === 'report' || slug === 'book' || slug === 'paper') {
            document.getElementById('group_previews').style.display = 'block';
            document.getElementById('group_pdf').style.display = 'block';
        } else {
            // Default show PDF upload
            document.getElementById('group_pdf').style.display = 'block';
        }
    }

    // Call onload in case of validation errors with old input
    window.addEventListener('DOMContentLoaded', (event) => {
        toggleFormFields();
    });
</script>
@endsection
