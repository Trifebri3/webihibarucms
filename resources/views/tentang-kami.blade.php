@extends('layout.master')
@section('title', 'Tentang Kami | IHI')
@section('content')

<style>
    .ngo-header {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.97) 100%), url("{{ asset('img/portfolio/ihi1.JPG') }}") no-repeat center center;
        background-size: cover;
        border-bottom: 1px solid #e2e8f0;
        padding: 160px 0 100px 0;
        color: var(--dark);
        text-align: center;
        position: relative;
    }
    .ngo-header h1 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 3rem;
        letter-spacing: -0.5px;
        color: var(--dark);
    }
    .ngo-header p {
        font-size: 1.15rem;
        color: #64748b;
        max-width: 700px;
        margin: 0 auto;
    }
    .badge-ngo {
        background-color: var(--primary);
        color: #fff;
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 15px;
        letter-spacing: 1px;
    }
    .about-section {
        padding: 80px 0;
    }
    .about-text p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4a5568;
    }
    .vision-mission-box {
        background-color: #ffffff;
        border-left: 5px solid var(--primary);
        border-top: 1px solid #edf2f7;
        border-right: 1px solid #edf2f7;
        border-bottom: 1px solid #edf2f7;
        padding: 30px;
        border-radius: 0 12px 12px 0;
        height: 100%;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        transition: transform 0.3s ease;
    }
    .vision-mission-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(30, 61, 47, 0.08);
    }
    .pillar-card {
        border: 1px solid #edf2f7;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
        overflow: hidden;
        background: #fff;
        height: 100%;
    }
    .pillar-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 30px rgba(30, 61, 47, 0.08);
    }
    .pillar-icon-wrapper {
        width: 60px;
        height: 60px;
        background-color: #e8f5e9;
        color: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 1.5rem;
    }
    .video-container {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }
</style>

<div class="ngo-header text-center">
    <div class="container">
        <span class="badge-ngo">{{ __('Mengenal Lebih Dekat') }}</span>
        <h1>{{ __('Tentang Kami') }}</h1>
        <p>{{ __('Institut Hijau Indonesia secara sungguh-sungguh berkomitmen membangun peradaban hijau Indonesia yang lebih adil dan lestari.') }}</p>
    </div>
</div>

<div class="about-section">
    <div class="container">
        <div class="row align-items-center gx-5">
            <!-- Left Column: Photos Grid -->
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="row g-3">
                    <div class="col-6">
                        <img class="img-fluid rounded shadow-sm w-100" src="{{asset('img/portfolio/ihi1.JPG')}}" style="object-fit: cover; height: 280px;" alt="">
                    </div>
                    <div class="col-6">
                        <img class="img-fluid rounded shadow-sm w-100 mt-4" src="{{asset('img/portfolio/ihi2.JPG')}}" style="object-fit: cover; height: 280px;" alt="">
                    </div>
                </div>
            </div>
            <!-- Right Column: Text Info -->
            <div class="col-lg-6 about-text">
                <h2 class="fw-bold mb-4" style="color: var(--dark); font-family: 'Outfit', sans-serif; font-size: 2.25rem;">{{ __('Institut Hijau Indonesia (IHI)') }}</h2>
                <p class="mb-4 text-justify">{{ __('Institut Hijau Indonesia didirikan pada tahun 2008, lembaga ini sengaja dihadirkan untuk menguatkan narasi-narasi tentang keadilan sosial dan keadilan lingkungan hidup.') }}</p>
                <p class="mb-4 text-justify">{{ __('Di bawah Yayasan Peradaban Hijau Indonesia, Institut Hijau Indonesia menjadi wadah perjuangan, edukasi, dan advokasi untuk menuju peradaban Indonesia yang lebih adil, demokratis, dan lestari secara ekologis.') }}</p>
            </div>
        </div>

        <!-- Center Column: Video Showcase -->
        <div class="row mt-5 pt-4 justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-4">
                    <h4 class="fw-bold mb-0" style="color: var(--dark); font-family: 'Outfit', sans-serif;">{{ __('Video Profil Institusi') }}</h4>
                </div>
                <div class="video-container">
                    <iframe class="w-100" src="https://www.youtube.com/embed/1Tx2Do7HzTQ" style="height: 480px; border: none; display: block;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
        
        <div class="row mt-5 pt-4 g-4">
            <div class="col-md-6">
                <div class="vision-mission-box">
                    <h3 class="fw-bold mb-3" style="color: var(--dark);"><i class="fas fa-eye me-2" style="color: var(--primary);"></i> {{ __('Visi Kami') }}</h3>
                    <p class="mb-0 text-muted" style="font-size: 1.05rem; line-height: 1.7; text-align: justify;">{{ __('Membangun peradaban hijau Indonesia yang adil dan lestari, berdasarkan prinsip-prinsip keadilan sosial dan keadilan lingkungan hidup bagi seluruh makhluk.') }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vision-mission-box">
                    <h3 class="fw-bold mb-3" style="color: var(--dark);"><i class="fas fa-bullseye me-2" style="color: var(--primary);"></i> {{ __('Misi Kami') }}</h3>
                    <ul class="text-muted ps-3 mb-0" style="font-size: 1.05rem; line-height: 1.7;">
                        <li class="mb-2">{{ __('Menguatkan narasi-narasi tentang keadilan sosial dan keadilan lingkungan hidup di Indonesia.') }}</li>
                        <li class="mb-2">{{ __('Memfasilitasi lahirnya dan tumbuhnya pemimpin-pemimpin hijau yang berintegritas di beragam wilayah dan sektor.') }}</li>
                        <li>{{ __('Mengembangkan strategi kampanye populer agar bisa menjangkau publik luas yang memiliki kepedulian terhadap kelestarian bumi.') }}</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="mt-5 pt-5 text-center mb-5">
            <h5 class="text-uppercase fw-bold" style="letter-spacing: 1px; color: var(--primary);">{{ __('Pilar Gerakan') }}</h5>
            <h2 class="fw-bold" style="color: var(--dark); font-family: 'Outfit', sans-serif;">{{ __('Fokus Utama Kami') }}</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card p-4">
                    <div class="pillar-icon-wrapper">
                        <i class="fas fa-globe-asia"></i>
                    </div>
                    <h5 class="fw-bold mb-3">{{ __('Keadilan Ekologis') }}</h5>
                    <p class="text-muted mb-0">{{ __('Mendorong kelestarian lingkungan hidup dan pemenuhan hak-hak alam demi keberlanjutan masa depan.') }}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card p-4">
                    <div class="pillar-icon-wrapper">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5 class="fw-bold mb-3">{{ __('Keadilan Sosial') }}</h5>
                    <p class="text-muted mb-0">{{ __('Memastikan pemanfaatan sumber daya alam dilakukan secara adil dan merata bagi seluruh masyarakat.') }}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card p-4">
                    <div class="pillar-icon-wrapper">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h5 class="fw-bold mb-3">{{ __('Kepemimpinan Hijau') }}</h5>
                    <p class="text-muted mb-0">{{ __('Mendidik dan melahirkan generasi pemimpin muda yang memiliki perspektif kelestarian ekologi.') }}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card p-4">
                    <div class="pillar-icon-wrapper">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h5 class="fw-bold mb-3">{{ __('Kampanye Publik') }}</h5>
                    <p class="text-muted mb-0">{{ __('Menyebarluaskan kesadaran lingkungan melalui kampanye kreatif yang mudah dijangkau masyarakat luas.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection