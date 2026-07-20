@extends('layout.master')
@section('title', 'Galeri Dokumentasi | IHI')
@section('content')

<style>
    .gal-hero {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.96) 100%), url("{{ asset('img/about.jpg') }}") no-repeat center center;
        background-size: cover;
        border-bottom: 1px solid #e2e8f0;
        padding: 150px 0 90px 0;
        color: var(--dark);
        text-align: center;
        position: relative;
    }
    .gal-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 3rem;
        margin-bottom: 12px;
        letter-spacing: -0.5px;
        color: var(--dark);
    }
    .gal-hero p {
        font-size: 1.15rem;
        color: #64748b;
    }
    .gal-card {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
    }
    .gal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(30, 61, 47, 0.1);
        border-color: var(--primary);
    }
    .gal-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 240px;
    }
    .gal-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .gal-card:hover .gal-img-wrapper img {
        transform: scale(1.05);
    }
    .gal-body {
        padding: 20px;
    }
</style>

<!-- Hero Section -->
<div class="gal-hero">
    <div class="container" data-aos="fade-up">
        <h1>Galeri Dokumentasi</h1>
        <p>Arsip foto dan catatan dokumentasi kegiatan dari berbagai program kerja Institut Hijau Indonesia.</p>
    </div>
</div>

<!-- Gallery Grid -->
<div class="container my-5">
    <div class="row g-4">
        @forelse($galleries as $gal)
        <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="gal-card">
                <div class="gal-img-wrapper">
                    <img src="{{ Str::startsWith($gal->gambar, 'http') || Str::startsWith($gal->gambar, 'img') ? asset($gal->gambar) : asset('storage/' . $gal->gambar) }}" alt="{{ $gal->title }}">
                </div>
                <div class="gal-body">
                    <span class="badge mb-2 text-uppercase" style="background-color: var(--primary); color: #fff; font-size: 0.7rem; padding: 4px 8px;">
                        {{ $gal->program->nama ?? 'Official IHI' }}
                    </span>
                    <h5 class="fw-bold text-dark mb-0" style="font-family: 'Outfit', sans-serif; font-size: 1.1rem; line-height: 1.4;">
                        {{ $gal->title }}
                    </h5>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="far fa-images fa-3x mb-3 text-light"></i>
            <p>Belum ada dokumentasi foto yang ditambahkan.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $galleries->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection