@extends('layout.master')
@section('title', __('Tim Kami') . ' | IHI')
@section('content')

<style>
    .team-hero {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.96) 100%), url("{{ asset('img/about.jpg') }}") no-repeat center center;
        background-size: cover;
        border-bottom: 1px solid #e2e8f0;
        padding: 160px 0 100px 0;
        color: var(--dark);
        text-align: center;
        position: relative;
    }
    .team-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 3rem;
        margin-bottom: 12px;
        letter-spacing: -0.5px;
        color: var(--dark);
    }
    .team-hero p {
        font-size: 1.15rem;
        color: #64748b;
        max-width: 700px;
        margin: 0 auto;
    }
    .team-section-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2rem;
        color: var(--dark);
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }
    .team-section-title::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background-color: var(--primary);
        margin: 12px auto 0 auto;
        border-radius: 2px;
    }
    .team-card {
        background-color: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .team-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(30, 61, 47, 0.08);
        border-color: var(--primary);
    }
    .team-img-wrapper {
        position: relative;
        overflow: hidden;
        padding-top: 110%; /* Elegant portrait crop */
        background-color: #f1f5f9;
    }
    .team-img-wrapper img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: grayscale(100%);
        transition: all 0.5s ease;
    }
    .team-card:hover .team-img-wrapper img {
        filter: grayscale(0%);
        transform: scale(1.03);
    }
    .team-info {
        padding: 24px;
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .team-name {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.15rem;
        color: var(--dark);
        margin-bottom: 6px;
    }
    .team-role {
        font-size: 0.88rem;
        font-style: italic;
        color: var(--primary);
        margin-bottom: 0;
    }
    .team-socials {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 15px;
        border-top: 1px solid #f1f5f9;
        padding-top: 15px;
    }
    .team-social-link {
        color: #94a3b8;
        font-size: 0.95rem;
        transition: color 0.3s ease;
        text-decoration: none;
    }
    .team-social-link:hover {
        color: var(--primary);
    }
</style>

<!-- Hero Banner -->
<div class="team-hero">
    <div class="container" data-aos="fade-up">
        <h1>{{ __('Pimpinan & Penggerak') }}</h1>
        <p>{{ __('Orang-orang di balik perjuangan dan dedikasi pembangunan peradaban hijau ekologis di Indonesia.') }}</p>
    </div>
</div>

<div class="container my-5 py-5">
    <!-- 1. Pimpinan Section -->
    <div class="mb-5" data-aos="fade-up">
        <h2 class="team-section-title">{{ __('Pimpinan & Dewan') }}</h2>
        <div class="row g-4 justify-content-center">
            @forelse($pimpinan as $p)
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="team-card">
                    <div class="team-img-wrapper">
                        <img src="{{ Str::startsWith($p->foto, 'http') || Str::startsWith($p->foto, 'img') ? asset($p->foto) : asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}">
                    </div>
                    <div class="team-info">
                        <h4 class="team-name">{{ $p->nama }}</h4>
                        <p class="team-role">{{ $p->jabatan }}</p>
                        @if($p->sosmed)
                        <div class="team-socials">
                            @if(isset($p->sosmed['twitter']) && $p->sosmed['twitter'])
                            <a href="{{ $p->sosmed['twitter'] }}" target="_blank" class="team-social-link"><i class="fab fa-twitter"></i></a>
                            @endif
                            @if(isset($p->sosmed['facebook']) && $p->sosmed['facebook'])
                            <a href="{{ $p->sosmed['facebook'] }}" target="_blank" class="team-social-link"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if(isset($p->sosmed['instagram']) && $p->sosmed['instagram'])
                            <a href="{{ $p->sosmed['instagram'] }}" target="_blank" class="team-social-link"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if(isset($p->sosmed['linkedin']) && $p->sosmed['linkedin'])
                            <a href="{{ $p->sosmed['linkedin'] }}" target="_blank" class="team-social-link"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4">
                <span class="text-muted">{{ __('Belum ada data pimpinan.') }}</span>
            </div>
            @endforelse
        </div>
    </div>

    <!-- 2. Penggerak Section -->
    <div class="mt-5 pt-4" data-aos="fade-up">
        <h2 class="team-section-title">{{ __('Tim Operasional & Penggerak') }}</h2>
        <div class="row g-4 justify-content-center">
            @forelse($penggerak as $p)
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="team-card">
                    <div class="team-img-wrapper">
                        <img src="{{ Str::startsWith($p->foto, 'http') || Str::startsWith($p->foto, 'img') ? asset($p->foto) : asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}">
                    </div>
                    <div class="team-info">
                        <h4 class="team-name" style="font-size: 1.05rem;">{{ $p->nama }}</h4>
                        <p class="team-role" style="font-size: 0.82rem; line-height: 1.4;">{{ $p->jabatan }}</p>
                        @if($p->sosmed)
                        <div class="team-socials">
                            @if(isset($p->sosmed['twitter']) && $p->sosmed['twitter'])
                            <a href="{{ $p->sosmed['twitter'] }}" target="_blank" class="team-social-link"><i class="fab fa-twitter"></i></a>
                            @endif
                            @if(isset($p->sosmed['facebook']) && $p->sosmed['facebook'])
                            <a href="{{ $p->sosmed['facebook'] }}" target="_blank" class="team-social-link"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if(isset($p->sosmed['instagram']) && $p->sosmed['instagram'])
                            <a href="{{ $p->sosmed['instagram'] }}" target="_blank" class="team-social-link"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if(isset($p->sosmed['linkedin']) && $p->sosmed['linkedin'])
                            <a href="{{ $p->sosmed['linkedin'] }}" target="_blank" class="team-social-link"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4">
                <span class="text-muted">{{ __('Belum ada data tim penggerak.') }}</span>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection