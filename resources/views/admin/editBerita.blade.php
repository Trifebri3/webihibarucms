@extends('admin.layout.master')
@section('content')

<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Dashboard</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('viewBerita')}}">Berita</a></li>
                    <li class="breadcrumb-item">Edit</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a href="{{ route('viewBerita') }}" class="btn btn-md btn-outline-secondary d-flex align-items-center gap-2">
                            <i class="fas fa-arrow-left fa-sm"></i>
                            <span>Kembali</span>
                        </a>
                        <button type="submit" form="formEditBerita" class="btn btn-md btn-primary d-flex align-items-center gap-2">
                            <i class="fas fa-save fa-sm"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>
                <div class="d-md-none d-flex align-items-center ms-2">
                    <a href="javascript:void(0)" class="page-header-right-open-toggle">
                        <i class="feather-align-right fs-20"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-top-0 shadow-sm">
                        <div class="card-body personal-info">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0">
                                    <span class="d-block mb-1">Edit Berita</span>
                                    <small class="text-muted fw-normal fs-12">Perbarui konten dan informasi berita.</small>
                                </h5>
                            </div>

                            @include('admin.layout.ai-assistant-modal')

                            <form id="formEditBerita" action="{{ route('updateBerita', $berita->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Informasi Dasar -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label class="fw-semibold">Kategori Berita: <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-lg-10">
                                        <select class="form-control" data-select2-selector="status" name="kategori" id="kategori" required>
                                            <option value="GLI" data-bg="bg-success" {{ $berita->kategori == 'GLI' ? 'selected' : '' }}>GLI</option>
                                            <option value="CIVIC" data-bg="bg-success" {{ $berita->kategori == 'CIVIC' ? 'selected' : '' }}>Civic</option>
                                            <option value="GROW" data-bg="bg-success" {{ $berita->kategori == 'GROW' ? 'selected' : '' }}>GROW</option>
                                            <option value="SUAR" data-bg="bg-success" {{ $berita->kategori == 'SUAR' ? 'selected' : '' }}>SUAR</option>
                                            <option value="Kotak Suara Lingkungan" data-bg="bg-success" {{ $berita->kategori == 'Kotak Suara Lingkungan' ? 'selected' : '' }}>Kotak Suara Lingkungan</option>
                                            <option value="Ekososlab" data-bg="bg-success" {{ $berita->kategori == 'Ekososlab' ? 'selected' : '' }}>Ekososlab</option>
                                            <option value="Blog" data-bg="bg-success" {{ $berita->kategori == 'Blog' ? 'selected' : '' }}>Blog</option>
                                            <option value="After Class Report" data-bg="bg-success" {{ $berita->kategori == 'After Class Report' ? 'selected' : '' }}>After Class Report</option>
                                            <option value="You Rings" data-bg="bg-success" {{ $berita->kategori == 'You Rings' ? 'selected' : '' }}>You Rings</option>
                                            <option value="GreenPil" data-bg="bg-success" {{ $berita->kategori == 'GreenPil' ? 'selected' : '' }}>GreenPil</option>
                                            <option value="GYM" data-bg="bg-success" {{ $berita->kategori == 'GYM' ? 'selected' : '' }}>GYM</option>
                                            <option value="JPH" data-bg="bg-success" {{ $berita->kategori == 'JPH' ? 'selected' : '' }}>JPH</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="penulis" class="fw-semibold">Penulis: <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="input-group">
                                            <div class="input-group-text"><i class="fa-solid fa-user"></i></div>
                                            <input type="text" name="penulis" id="penulis" class="form-control" value="{{$berita->penulis}}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="tanggal" class="fw-semibold">Tanggal Rilis: <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="input-group">
                                            <div class="input-group-text"><i class="fa-solid fa-calendar"></i></div>
                                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{$berita->tanggal_rilis}}" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab Navigasi Bahasa (ID & EN) -->
                                <div class="border rounded-3 p-3 p-md-4 mb-4 bg-white shadow-sm" style="border-color: #e2e8f0 !important;">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
                                        <div>
                                            <h6 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                                                <i class="fas fa-language text-success fs-5"></i>
                                                <span>Navigasi Bahasa Konten Berita</span>
                                            </h6>
                                            <p class="text-muted fs-12 mb-0">
                                                Hanya Bahasa Indonesia yang wajib diisi. Versi Bahasa Inggris bersifat opsional.
                                            </p>
                                        </div>
                                        <ul class="nav nav-pills" id="beritaLangTab" role="tablist">
                                            <li class="nav-item me-2" role="presentation">
                                                <button class="nav-link active fw-bold px-3 py-2 d-flex align-items-center gap-2 shadow-sm" 
                                                        id="tab-id-btn" data-bs-toggle="pill" data-bs-target="#tab-id-pane" 
                                                        type="button" role="tab" aria-controls="tab-id-pane" aria-selected="true" 
                                                        style="border-radius: 8px;">
                                                    <span>🇮🇩 Bahasa Indonesia</span>
                                                    <span class="badge bg-primary text-white fs-11">Wajib</span>
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link fw-bold px-3 py-2 d-flex align-items-center gap-2 shadow-sm" 
                                                        id="tab-en-btn" data-bs-toggle="pill" data-bs-target="#tab-en-pane" 
                                                        type="button" role="tab" aria-controls="tab-en-pane" aria-selected="false" 
                                                        style="border-radius: 8px;">
                                                    <span>🇬🇧 English</span>
                                                    @if(!empty($berita->judul_en) || !empty($berita->isi_berita_en))
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-11">Terisi</span>
                                                    @else
                                                        <span class="badge bg-light text-secondary border fs-11" id="badgeEnStatus">Opsional</span>
                                                    @endif
                                                </button>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="tab-content" id="beritaLangTabContent">
                                        <!-- Tab 1: Bahasa Indonesia (Wajib) -->
                                        <div class="tab-pane fade show active" id="tab-id-pane" role="tabpanel" aria-labelledby="tab-id-btn" tabindex="0">
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-2">
                                                    <label for="judul" class="fw-semibold">Judul Berita: <span class="text-danger">*</span></label>
                                                </div>
                                                <div class="col-lg-10">
                                                    <div class="input-group form-sm">
                                                        <div class="input-group-text"><i class="fa-solid fa-newspaper"></i></div>
                                                        <input type="text" name="judul" id="judul" class="form-control" value="{{$berita->judul}}" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-2">
                                                    <label for="ringkasan" class="fw-semibold">Ringkasan Berita: <span class="text-danger">*</span></label>
                                                </div>
                                                <div class="col-lg-10">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="fa-solid fa-clipboard-list"></i></div>
                                                        <input type="text" name="ringkasan" id="ringkasan" class="form-control" value="{{$berita->ringkasan_berita}}" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-2">
                                                    <label for="editor" class="fw-semibold">Konten Berita: <span class="text-danger">*</span></label>
                                                </div>
                                                <div class="col-lg-10">
                                                    <textarea id="editor" name="editor" class="form-control">{{$berita->isi_berita}}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tab 2: English (Opsional) -->
                                        <div class="tab-pane fade" id="tab-en-pane" role="tabpanel" aria-labelledby="tab-en-btn" tabindex="0">
                                            <div class="alert alert-info py-2 px-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background-color: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="fas fa-info-circle text-success fs-5"></i>
                                                    <span class="fs-13">Konten Bahasa Inggris <strong>bersifat opsional</strong>. Jika tidak diisi, sistem otomatis menampilkan versi Bahasa Indonesia saat pengunjung memilih bahasa Inggris.</span>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-success bg-white d-flex align-items-center gap-1 shadow-sm" onclick="$('#btnAutoTranslate').click();">
                                                    <i class="fas fa-magic"></i>
                                                    <span>Auto-Translate ke English (AI)</span>
                                                </button>
                                            </div>

                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-2">
                                                    <label for="judul_en" class="fw-semibold text-success">
                                                        Judul Berita (EN):
                                                        <span class="badge bg-light text-muted border ms-1 fs-11">Opsional</span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-10">
                                                    <div class="input-group form-sm">
                                                        <div class="input-group-text"><i class="fa-solid fa-newspaper text-success"></i></div>
                                                        <input type="text" name="judul_en" id="judul_en" class="form-control" value="{{$berita->judul_en}}" placeholder="News Title (English) - Opsional">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-2">
                                                    <label for="ringkasan_en" class="fw-semibold text-success">
                                                        Ringkasan (EN):
                                                        <span class="badge bg-light text-muted border ms-1 fs-11">Opsional</span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-10">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="fa-solid fa-clipboard-list text-success"></i></div>
                                                        <input type="text" name="ringkasan_en" id="ringkasan_en" class="form-control" value="{{$berita->ringkasan_berita_en}}" placeholder="News Summary (English) - Opsional">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-2">
                                                    <label for="editor_en" class="fw-semibold text-success">
                                                        Konten Berita (EN):
                                                        <span class="badge bg-light text-muted border ms-1 fs-11">Opsional</span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-10">
                                                    <textarea id="editor_en" name="editor_en" class="form-control">{{$berita->isi_berita_en}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pengaturan Tambahan (Thumbnail & Status) -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label class="fw-semibold" for="gambar">Thumbnail Berita: </label>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mb-2">
                                            @if($berita->gambar_berita)
                                                <img src="{{ asset('storage/' . $berita->gambar_berita) }}" alt="Thumbnail Berita" class="img-thumbnail rounded shadow-sm" style="max-height: 90px; object-fit: cover;">
                                            @else
                                                <span class="text-muted fs-12">Belum ada gambar</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="mb-2">
                                            <input class="file-upload form-control" type="file" name="thumbnail" id="thumbnail">
                                        </div>
                                        <p class="fs-11 text-gray-500 mb-0"># Upload Thumbnail Berita baru jika ingin mengganti # Max upload size 2MB # Format: PNG, JPG, JPEG</p>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label class="fw-semibold" for="status">Status Berita: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <select class="form-control" data-select2-selector="status" name="status" id="status">
                                            <option value="publish" data-bg="bg-success" {{ $berita->status == 'publish' ? 'selected' : '' }}>Publish</option>
                                            <option value="draft" data-bg="bg-warning" {{ $berita->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="archive" data-bg="bg-danger" {{ $berita->status == 'archive' ? 'selected' : '' }}>Archive</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Tombol Navigasi Bawah Form -->
                                <div class="row mb-3 pt-3 border-top">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-10 d-flex gap-2">
                                        <a href="{{route('viewBerita')}}" class="btn btn-outline-secondary px-4 d-flex align-items-center gap-2">
                                            <i class="fas fa-arrow-left"></i>
                                            <span>Kembali</span>
                                        </a>
                                        <button class="btn btn-primary px-4 d-flex align-items-center gap-2" type="submit">
                                            <i class="fas fa-save"></i>
                                            <span>Simpan Perubahan</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
    <!-- [ Footer ] start -->
    @include('admin.layout.footer')
    <!-- [ Footer ] end -->
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabEnBtn = document.getElementById('tab-en-btn');
        if (tabEnBtn) {
            tabEnBtn.addEventListener('shown.bs.tab', function () {
                window.dispatchEvent(new Event('resize'));
            });
        }
    });
</script>

@endsection