@extends('layout.master')
@section('title', $pub->localized_title . ' | IHI')
@section('body-class', 'other-page')
@section('content')

<style>
    .detail-hero {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 140px 0 80px 0;
        color: var(--dark);
    }
    .detail-type-badge {
        background-color: var(--primary);
        color: #fff;
        font-weight: 700;
        font-size: 0.75rem;
        padding: 5px 12px;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        margin-bottom: 15px;
    }
    .detail-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2.5rem;
        line-height: 1.3;
        max-width: 900px;
        color: var(--dark);
    }

    .meta-card {
        background-color: #fff;
        border-radius: 12px;
        border: 1px solid #edf2f7;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        padding: 24px;
    }
    .meta-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #edf2f7;
        font-size: 0.9rem;
    }
    .meta-item:last-child {
        border-bottom: none;
    }
    .meta-label {
        color: #718096;
        font-weight: 600;
    }
    .meta-val {
        color: var(--dark);
        font-weight: 700;
        text-align: right;
    }

    .btn-main-download {
        background-color: var(--accent);
        color: #fff;
        font-weight: 700;
        width: 100%;
        padding: 14px 0;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 20px;
        font-size: 0.95rem;
    }
    .btn-main-download:hover {
        background-color: var(--accent-hover);
        box-shadow: 0 4px 15px rgba(71, 124, 89, 0.3);
        color: #fff;
    }

    .exec-summary {
        font-size: 1.05rem;
        line-height: 1.8;
        color: #2d3748;
    }
    .exec-summary h3 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 1.45rem;
        margin-top: 30px;
        margin-bottom: 15px;
        color: var(--dark);
    }
    .exec-summary p {
        margin-bottom: 20px;
    }

    /* Page preview carousel */
    .preview-carousel-container {
        background-color: #f7fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 30px;
        margin-top: 40px;
        margin-bottom: 40px;
        text-align: center;
    }
    .preview-slider-img {
        max-height: 480px;
        object-fit: contain;
        border-radius: 4px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin: 0 auto;
        background: #fff;
    }
</style>

<!-- Hero Section -->
<div class="detail-hero">
    <div class="container" data-aos="fade-up">
        <span class="detail-type-badge">{{ $pub->type->name ?? 'Repository' }}</span>
        <h1>{{ $pub->localized_title }}</h1>
    </div>
</div>

<div class="container my-5">
    <div class="row g-5">
        <!-- Main Content -->
        <div class="col-lg-8" data-aos="fade-up">
            
            <div class="exec-summary">
                <h3 class="mt-0"><i class="fas fa-file-alt text-success me-2"></i> Ringkasan Eksekutif / Deskripsi</h3>
                {!! nl2br(e($pub->localized_content ?? $pub->localized_description)) !!}
            </div>

            <!-- Page Previews Carousel -->
            @if(!empty($pub->metadata['preview_pages']))
            <div class="preview-carousel-container">
                <h5 class="fw-bold text-dark mb-4"><i class="far fa-images text-success me-2"></i> Pratinjau Dokumen (Preview Pages)</h5>
                
                <div id="previewCarousel" class="carousel carousel-dark slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($pub->metadata['preview_pages'] as $index => $page)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $page) }}" class="d-block preview-slider-img" alt="Page {{ $index + 1 }}">
                        </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#previewCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#previewCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                
                <div class="mt-4 p-3 bg-white border rounded shadow-sm">
                    <p class="mb-0 text-muted small">
                        Untuk mengakses laporan lengkap beserta data analisis mendalam, silakan unduh dokumen PDF secara penuh.
                    </p>
                </div>
            </div>
            @endif

            @if($pub->pdf_file)
            <button class="btn btn-main-download d-lg-none my-4" onclick="openDownloadModal({{ $pub->id }}, '{{ $pub->localized_title }}')">
                <i class="fas fa-file-download"></i> Unduh Dokumen Lengkap (PDF)
            </button>
            @endif
        </div>

        <!-- Sidebar Metadata -->
        <div class="col-lg-4" data-aos="fade-up">
            <div class="meta-card">
                <h5 class="fw-bold text-dark mb-4"><i class="fas fa-info-circle text-success me-2"></i> Detail Publikasi</h5>
                <div class="meta-item">
                    <span class="meta-label">Program</span>
                    <span class="meta-val">{{ $pub->program->localized_nama ?? 'Official IHI (Umum)' }}</span>
                </div>
                @if($pub->subprogram)
                <div class="meta-item">
                    <span class="meta-label">Sub-Program</span>
                    <span class="meta-val">{{ $pub->subprogram->name }}</span>
                </div>
                @endif
                <div class="meta-item">
                    <span class="meta-label">Tahun Terbit</span>
                    <span class="meta-val">{{ $pub->year }}</span>
                </div>
                @if($pub->author)
                <div class="meta-item">
                    <span class="meta-label">Penulis</span>
                    <span class="meta-val">{{ $pub->author }}</span>
                </div>
                @endif
                <div class="meta-item">
                    <span class="meta-label">Tayangan</span>
                    <span class="meta-val"><i class="far fa-eye text-primary me-1"></i> {{ $pub->views }} Kali</span>
                </div>
                @if($pub->pdf_file)
                <div class="meta-item">
                    <span class="meta-label">Diunduh</span>
                    <span class="meta-val"><i class="fas fa-download text-success me-1"></i> {{ $pub->downloads }} Kali</span>
                </div>
                @endif

                @if($pub->pdf_file)
                <button class="btn btn-main-download" onclick="openDownloadModal({{ $pub->id }}, '{{ $pub->localized_title }}')">
                    <i class="fas fa-file-download"></i> Unduh Laporan Lengkap
                </button>
                @endif
            </div>

            <!-- Share Buttons widget -->
            <div class="card mt-4 border-light-subtle shadow-none">
                <div class="card-body p-4 text-center">
                    <h6 class="fw-bold mb-3 text-dark">Bagikan Publikasi</h6>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($pub->localized_title . ' - ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-success border-0 px-3" style="background-color: #25d366;">
                            <i class="fab fa-whatsapp me-1 text-white"></i> WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-primary border-0 px-3" style="background-color: #1877f2;">
                            <i class="fab fa-facebook-f me-1 text-white"></i> Facebook
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Publications -->
    @if($related->isNotEmpty())
    <div class="mt-5 pt-4 border-top" data-aos="fade-up">
        <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-list text-success me-2"></i> Publikasi Terkait</h4>
        <div class="row g-4">
            @foreach($related as $rel)
            <div class="col-md-4">
                <div class="pub-card" style="box-shadow: none; border: 1px solid #e2e8f0;">
                    <div class="pub-img-container" style="padding-top: 50%;">
                        <img src="{{ asset('storage/' . $rel->banner) }}" class="pub-img" alt="">
                    </div>
                    <div class="pub-body p-3">
                        <h5 class="pub-title mb-2" style="font-size: 1rem;"><a href="{{ route('viewDetailPublikasi', $rel->slug) }}" class="text-dark">{{ $rel->localized_title }}</a></h5>
                        <div class="pub-meta mt-auto mb-0 pt-2 border-top">
                            <span class="pub-meta-prog">{{ $rel->program->localized_nama ?? 'Official IHI' }}</span>
                            <span class="text-muted small">Tahun {{ $rel->year }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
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
