@extends('layout.master')
@section('title', 'Publications Center | IHI')
@section('body-class', 'other-page')
@section('content')

<style>
    .pub-hero {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.96) 100%), url("{{ asset('img/about.jpg') }}") no-repeat center center;
        background-size: cover;
        border-bottom: 1px solid #e2e8f0;
        padding: 150px 0 90px 0;
        color: var(--dark);
        text-align: center;
        position: relative;
    }
    .pub-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 3rem;
        margin-bottom: 12px;
        letter-spacing: -0.5px;
        color: var(--dark);
    }
    .pub-hero p {
        font-size: 1.15rem;
        color: #64748b;
        max-width: 650px;
        margin: 0 auto;
        line-height: 1.6;
    }
    
    .search-filter-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.05);
        margin-top: -30px;
        position: relative;
        z-index: 10;
        padding: 24px;
    }

    .pub-section-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 1.85rem;
        color: var(--dark);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .pub-section-title::after {
        content: '';
        flex-grow: 1;
        height: 1px;
        background-color: #e2e8f0;
    }

    .featured-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background-color: #e53e3e;
        color: #fff;
        font-weight: 700;
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 1px;
        z-index: 2;
    }

    .pub-card {
        background: #fff;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.04);
        position: relative;
    }
    .pub-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(30, 54, 41, 0.08);
    }
    .pub-img-container {
        position: relative;
        padding-top: 56.25%;
        background-color: #f7f9fa;
        overflow: hidden;
    }
    .pub-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .pub-card:hover .pub-img {
        transform: scale(1.03);
    }
    .pub-body {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .pub-meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: #718096;
        margin-bottom: 10px;
        font-weight: 600;
    }
    .pub-meta-prog {
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .pub-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.15rem;
        line-height: 1.4;
        margin-bottom: 10px;
        color: var(--dark);
        text-decoration: none;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .pub-title:hover {
        color: var(--accent);
        text-decoration: none;
    }
    .pub-desc {
        font-size: 0.88rem;
        color: #718096;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .pub-btn-row {
        display: flex;
        gap: 10px;
    }
    .btn-pub-read {
        flex: 1;
        background-color: var(--light);
        color: var(--dark);
        font-weight: 700;
        font-size: 0.8rem;
        text-align: center;
        padding: 8px 0;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .btn-pub-read:hover {
        background-color: #edf2f7;
        color: var(--dark);
    }
    .btn-pub-download {
        flex: 1;
        background-color: var(--accent);
        color: #fff;
        font-weight: 700;
        font-size: 0.8rem;
        text-align: center;
        padding: 8px 0;
        border-radius: 6px;
        border: none;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-pub-download:hover {
        background-color: var(--accent-hover);
        color: #fff;
    }

    /* Media Coverage custom */
    .coverage-media-logo {
        height: 30px;
        max-width: 100px;
        object-fit: contain;
        margin-bottom: 12px;
    }
    .coverage-title {
        font-size: 1.05rem;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 8px;
    }
    .coverage-excerpt {
        font-size: 0.85rem;
        color: #4a5568;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    /* Media Insight tagging */
    .insight-badge {
        font-size: 0.65rem;
        font-weight: 700;
        color: #fff;
        padding: 2px 8px;
        border-radius: 4px;
        text-transform: uppercase;
    }
    .badge-pdf { background-color: #e53e3e; }
    .badge-article { background-color: #3182ce; }
    .badge-api { background-color: #805ad5; }
    .badge-dashboard { background-color: #319795; }

    /* Category Pill browse */
    .browse-pill {
        background-color: #fff;
        border: 1px solid #e2e8f0;
        color: #4a5568;
        padding: 10px 20px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-block;
        margin: 5px;
    }
    .browse-pill:hover, .browse-pill.active {
        background-color: var(--accent);
        border-color: var(--accent);
        color: #fff;
        text-decoration: none;
    }

    /* Modal lead capture style */
    .modal-premium {
        border-radius: 16px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }
    .modal-header-premium {
        background: linear-gradient(135deg, #1e3629 0%, #2b4c39 100%);
        color: #fff;
        border: none;
        padding: 20px 24px;
    }
    .modal-input-premium {
        border: 1px solid #cbd5e0;
        padding: 10px 14px;
        border-radius: 6px;
    }
    .modal-input-premium:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(71, 124, 89, 0.1);
    }
</style>

<!-- 1. Hero Publications -->
<div class="pub-hero">
    <div class="container" data-aos="fade-up">
        <h1>Publications Center</h1>
        <p>Repository pengetahuan, riset mandiri, laporan ekologi, analisis kebijakan, dan dokumentasi pergerakan hijau IHI.</p>
    </div>
</div>

<div class="container my-5">
    
    <!-- Top Filter & Search Quick Bar -->
    <div class="search-filter-card shadow-sm mb-5" data-aos="fade-up">
        <form action="{{ route('viewPublikasi') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-lg border-light-subtle shadow-none" placeholder="Cari judul laporan, buku, atau kata kunci..." value="{{ $searchQuery }}">
            </div>
            <div class="col-md-3">
                <select name="program" class="form-select form-select-lg border-light-subtle shadow-none" onchange="this.form.submit()">
                    <option value="all">Semua Program</option>
                    @foreach($programsList as $prog)
                        <option value="{{ $prog->id }}" {{ $selectedProgram == $prog->id ? 'selected' : '' }}>{{ $prog->localized_nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-lg border-light-subtle shadow-none" onchange="this.form.submit()">
                    <option value="all">Semua Tipe</option>
                    @foreach($typesList as $type)
                        <option value="{{ $type->id }}" {{ $selectedType == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-success btn-lg fw-bold" style="background-color: var(--accent); border: none;">Cari</button>
            </div>
        </form>
    </div>

    @if(session('error'))
    <div class="alert alert-danger mb-4">
        {{ session('error') }}
    </div>
    @endif

    <!-- 2. Featured Reports (Pinned / Featured) -->
    @if($featuredReports->isNotEmpty())
    <div class="mb-5 py-3" data-aos="fade-up">
        <h3 class="pub-section-title"><i class="fas fa-thumbtack text-danger me-2"></i> Featured Reports</h3>
        @foreach($featuredReports as $rep)
        <div class="row align-items-center g-5 py-4 {{ !$loop->last ? 'border-bottom' : '' }}">
            <!-- Left Text Column -->
            <div class="col-lg-7">
                <div class="mb-2 text-muted fw-bold text-uppercase fs-12 letter-spacing-1">
                    <span>Tahun {{ $rep->year }}</span> &bull; 
                    <span style="color: var(--primary);">{{ $rep->program->localized_nama ?? 'Official IHI' }}</span>
                </div>
                <h2 class="fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif; font-size: 2.1rem; line-height: 1.3;">
                    {{ $rep->localized_title }}
                </h2>
                <p class="text-secondary" style="font-size: 1rem; line-height: 1.7; text-align: justify; margin-bottom: 0;">
                    {{ $rep->localized_description }}
                </p>
            </div>
            <!-- Right Image and Buttons Column -->
            <div class="col-lg-5">
                <div class="p-2 bg-light rounded-3 mb-3" style="border: 1px solid #e2e8f0; background-color: #f8fafc !important;">
                    <img src="{{ asset('storage/' . $rep->banner) }}" alt="{{ $rep->title }}" class="img-fluid rounded-3" style="width: 100%; max-height: 280px; object-fit: cover;">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        @if($rep->pdf_file)
                        <button type="button" class="btn btn-warning w-100 py-3 fw-bold text-white shadow-sm" onclick="openDownloadModal({{ $rep->id }}, '{{ $rep->title }}')" style="background-color: #f28f3b; border: none; border-radius: 6px; font-size: 0.88rem; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-file-pdf"></i> Download Report
                        </button>
                        @else
                        <button type="button" class="btn btn-secondary w-100 py-3 fw-bold disabled" style="border-radius: 6px; font-size: 0.88rem; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-file-pdf"></i> No File
                        </button>
                        @endif
                    </div>
                    <div class="col-6">
                        <a href="{{ route('viewDetailPublikasi', $rep->slug) }}" class="btn btn-dark w-100 py-3 fw-bold" style="background-color: #0f172a; border: none; border-radius: 6px; font-size: 0.88rem; display: flex; align-items: center; justify-content: center; gap: 8px; color: #fff;">
                            <i class="far fa-eye"></i> Read More
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- 3. Latest Reports -->
    <div class="mb-5" data-aos="fade-up">
        <h3 class="pub-section-title"><i class="fas fa-file-invoice text-success me-2"></i> Latest Reports</h3>
        <div class="row g-4">
            @forelse($latestReports as $rep)
            <div class="col-lg-4 col-md-6">
                <div class="pub-card">
                    <div class="pub-img-container">
                        <img src="{{ asset('storage/' . $rep->banner) }}" class="pub-img" alt="">
                    </div>
                    <div class="pub-body">
                        <div class="pub-meta">
                            <span class="pub-meta-prog">{{ $rep->program->localized_nama ?? 'Official IHI' }}</span>
                            <span>Tahun {{ $rep->year }}</span>
                        </div>
                        <a href="{{ route('viewDetailPublikasi', $rep->slug) }}" class="pub-title">{{ $rep->localized_title }}</a>
                        <p class="pub-desc">{{ $rep->localized_description }}</p>
                        <div class="pub-btn-row mt-auto">
                            <a href="{{ route('viewDetailPublikasi', $rep->slug) }}" class="btn-pub-read">Read More</a>
                            @if($rep->pdf_file)
                            <button type="button" class="btn-pub-download" onclick="openDownloadModal({{ $rep->id }}, '{{ $rep->title }}')">
                                <i class="fas fa-download"></i> Unduh
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-3 text-muted text-center card border-light-subtle bg-light">Belum ada laporan dirilis.</div>
            @endforelse
        </div>
        @if($latestReports->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $latestReports->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

    <!-- 4. Latest Articles (Blog/Berita) -->
    <div class="mb-5" data-aos="fade-up">
        <h3 class="pub-section-title"><i class="far fa-newspaper text-success me-2"></i> Latest Articles</h3>
        <div class="row g-4">
            @forelse($latestArticles as $art)
            <div class="col-lg-4 col-md-6">
                <div class="pub-card">
                    <div class="pub-img-container">
                        <img src="{{ $art['gambar'] }}" class="pub-img" alt="">
                    </div>
                    <div class="pub-body">
                        <div class="pub-meta">
                            <span class="pub-meta-prog">{{ $art['program'] }}</span>
                            <span>{{ \Carbon\Carbon::parse($art['tanggal'])->translatedFormat('d M Y') }}</span>
                        </div>
                        <a href="{{ route('viewDetailPublikasi', $art['slug']) }}" class="pub-title">{{ $art['title'] }}</a>
                        <p class="pub-desc">{{ $art['ringkasan'] }}</p>
                        <a href="{{ route('viewDetailPublikasi', $art['slug']) }}" class="btn btn-pub-read mt-auto" style="display: block;">Read More</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-3 text-muted text-center card border-light-subtle bg-light">Belum ada artikel publikasi.</div>
            @endforelse
        </div>
        @if($latestArticles->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $latestArticles->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

    <!-- 5. Media Coverage -->
    <div class="mb-5" data-aos="fade-up">
        <h3 class="pub-section-title"><i class="fas fa-bullhorn text-success me-2"></i> Media Coverage</h3>
        <div class="row g-4">
            @forelse($mediaCoverages as $cov)
            <div class="col-lg-4 col-md-6">
                <div class="pub-card">
                    <div class="pub-img-container" style="padding-top: 45%;">
                        <img src="{{ asset('storage/' . $cov->banner) }}" class="pub-img" alt="">
                    </div>
                    <div class="pub-body">
                        @if(!empty($cov->metadata['media_logo']))
                            <img src="{{ asset('storage/' . $cov->metadata['media_logo']) }}" class="coverage-media-logo" alt="">
                        @else
                            <h6 class="fw-bold text-muted text-uppercase mb-2" style="font-size: 0.75rem;">{{ $cov->metadata['media_name'] ?? 'Media News' }}</h6>
                        @endif
                        <h4 class="coverage-title text-dark">{{ $cov->localized_title }}</h4>
                        <p class="coverage-excerpt">{{ $cov->localized_description }}</p>
                        
                        @if(!empty($cov->metadata['media_url']))
                            <a href="{{ $cov->metadata['media_url'] }}" target="_blank" class="btn btn-success w-100 mt-auto fw-bold" style="background-color: var(--primary); border: none; font-size: 0.8rem; padding: 10px 0; border-radius: 6px;">
                                Baca Selengkapnya <i class="fas fa-external-link-alt ms-1 text-white-50" style="font-size: 0.7rem;"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-3 text-muted text-center card border-light-subtle bg-light">Belum ada liputan pers dari media luar.</div>
            @endforelse
        </div>
        @if($mediaCoverages->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $mediaCoverages->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

    <!-- 6. Media Insight -->
    <div class="mb-5" data-aos="fade-up">
        <h3 class="pub-section-title"><i class="fas fa-lightbulb text-success me-2"></i> Media Insight</h3>
        <div class="row g-4">
            @forelse($mediaInsights as $ins)
            <div class="col-lg-4 col-md-6">
                <div class="pub-card">
                    <div class="pub-img-container">
                        <img src="{{ asset('storage/' . $ins->banner) }}" class="pub-img" alt="">
                    </div>
                    <div class="pub-body">
                        <div class="pub-meta">
                            <span class="pub-meta-prog">{{ $ins->program->localized_nama ?? 'Official IHI' }}</span>
                            <!-- Source type badge mapping -->
                            @php 
                                $srcType = $ins->metadata['source_type'] ?? 'article';
                            @endphp
                            <span class="insight-badge badge-{{ $srcType }}">{{ $srcType }}</span>
                        </div>
                        <h4 class="pub-title mb-2">{{ $ins->localized_title }}</h4>
                        <p class="pub-desc">{{ $ins->localized_description }}</p>
                        <div class="pub-btn-row mt-auto">
                            <a href="{{ route('viewDetailPublikasi', $ins->slug) }}" class="btn-pub-read">Read Details</a>
                            @if($ins->pdf_file)
                            <button type="button" class="btn-pub-download" onclick="openDownloadModal({{ $ins->id }}, '{{ $ins->title }}')">
                                <i class="fas fa-download"></i> Unduh
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-3 text-muted text-center card border-light-subtle bg-light">Belum ada media insight diunggah.</div>
            @endforelse
        </div>
        @if($mediaInsights->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $mediaInsights->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

    <!-- 7. Books & Publications -->
    <div class="mb-5" data-aos="fade-up">
        <h3 class="pub-section-title"><i class="fas fa-book text-success me-2"></i> Books & Publications</h3>
        <div class="row g-4">
            @forelse($otherPublications as $book)
            <div class="col-lg-4 col-md-6">
                <div class="pub-card">
                    <div class="pub-img-container" style="padding-top: 75%; background-color: #edf2f7;">
                        <img src="{{ asset('storage/' . $book->banner) }}" class="pub-img" alt="" style="object-fit: contain; padding: 15px;">
                    </div>
                    <div class="pub-body">
                        <div class="pub-meta">
                            <span class="pub-meta-prog">{{ $book->program->localized_nama ?? 'Official IHI' }}</span>
                            <span>{{ $book->year }}</span>
                        </div>
                        <a href="{{ route('viewDetailPublikasi', $book->slug) }}" class="pub-title">{{ $book->localized_title }}</a>
                        <div class="small text-muted mb-2">Penulis: <span class="fw-semibold text-dark">{{ $book->author ?? 'Institut Hijau Indonesia' }}</span></div>
                        <p class="pub-desc">{{ $book->localized_description }}</p>
                        <div class="pub-btn-row mt-auto">
                            <a href="{{ route('viewDetailPublikasi', $book->slug) }}" class="btn-pub-read">Read More</a>
                            @if($book->pdf_file)
                            <button type="button" class="btn-pub-download" onclick="openDownloadModal({{ $book->id }}, '{{ $book->title }}')">
                                <i class="fas fa-download"></i> Unduh
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-3 text-muted text-center card border-light-subtle bg-light">Belum ada terbitan buku/panduan.</div>
            @endforelse
        </div>
        @if($otherPublications->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $otherPublications->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

    <!-- 8. Browse by Program -->
    <div class="mb-5 py-4 border-top text-center" data-aos="fade-up">
        <h5 class="fw-bold mb-3 text-dark text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Browse by Program</h5>
        <div class="d-flex flex-wrap justify-content-center">
            <a href="{{ route('viewPublikasi', ['program' => 'all', 'type' => $selectedType, 'search' => $searchQuery]) }}" class="browse-pill {{ $selectedProgram == 'all' ? 'active' : '' }}">Semua Program</a>
            @foreach($programsList as $prog)
                <a href="{{ route('viewPublikasi', ['program' => $prog->id, 'type' => $selectedType, 'search' => $searchQuery]) }}" class="browse-pill {{ $selectedProgram == $prog->id ? 'active' : '' }}">{{ $prog->localized_nama }}</a>
            @endforeach
        </div>
    </div>

    <!-- 9. Browse by Type -->
    <div class="mb-5 pb-4 border-bottom text-center" data-aos="fade-up">
        <h5 class="fw-bold mb-3 text-dark text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Browse by Type</h5>
        <div class="d-flex flex-wrap justify-content-center">
            <a href="{{ route('viewPublikasi', ['program' => $selectedProgram, 'type' => 'all', 'search' => $searchQuery]) }}" class="browse-pill {{ $selectedType == 'all' ? 'active' : '' }}">Semua Tipe</a>
            @foreach($typesList as $type)
                <a href="{{ route('viewPublikasi', ['program' => $selectedProgram, 'type' => $type->id, 'search' => $searchQuery]) }}" class="browse-pill {{ $selectedType == $type->id ? 'active' : '' }}">{{ $type->name }}</a>
            @endforeach
        </div>
    </div>

</div>

<!-- Download Lead Capture Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-premium">
            <div class="modal-header modal-header-premium">
                <h5 class="modal-title fw-bold" id="downloadModalLabel"><i class="fas fa-file-download me-2"></i> Unduh Publikasi Digital</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="downloadForm" action="" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted mb-4 small">
                        Mohon lengkapi data profil di bawah ini untuk mengunduh dokumen:
                        <br><strong class="text-dark d-block mt-1" id="modalPublicationTitle" style="font-size: 1rem;">Nama Laporan</strong>
                    </p>
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold text-dark mb-1">Nama Lengkap *</label>
                        <input type="text" class="form-control modal-input-premium" name="name" id="name" placeholder="Masukkan nama lengkap Anda" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold text-dark mb-1">Alamat Email *</label>
                        <input type="email" class="form-control modal-input-premium" name="email" id="email" placeholder="Masukkan alamat email aktif" required>
                    </div>
                    <div class="mb-3">
                        <label for="institution" class="form-label fw-bold text-dark mb-1">Institusi / Lembaga <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" class="form-control modal-input-premium" name="institution" id="institution" placeholder="Contoh: Universitas, NGO, Umum">
                    </div>
                    <div class="mb-4">
                        <label for="purpose" class="form-label fw-bold text-dark mb-1">Tujuan Penggunaan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control modal-input-premium" name="purpose" id="purpose" rows="2" placeholder="Contoh: Riset Akademis, Bahan Kajian Kebijakan..."></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success py-2 fw-bold" style="background-color: var(--accent); border: none;" onclick="submitDownloadForm()">
                            Mulai Unduh
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openDownloadModal(id, title) {
        document.getElementById('downloadForm').action = "/publikasi/download/" + id;
        document.getElementById('modalPublicationTitle').innerText = title;
        
        var myModal = new bootstrap.Modal(document.getElementById('downloadModal'));
        myModal.show();
    }

    function submitDownloadForm() {
        setTimeout(function() {
            var modalEl = document.getElementById('downloadModal');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) {
                modal.hide();
                // Clear fields
                document.getElementById('name').value = '';
                document.getElementById('email').value = '';
                document.getElementById('institution').value = '';
                document.getElementById('purpose').value = '';
            }
        }, 1500);
    }
</script>

@endsection