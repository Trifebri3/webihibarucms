@extends('layout.master')
@section('title', __('Alumni') . ' | IHI')
@section('content')

<style>
    /* Hero Banner */
    .alumni-hero {
        background: linear-gradient(180deg, rgba(16, 185, 129, 0.1) 0%, rgba(255, 255, 255, 1) 100%), 
                    url("{{ asset('img/about.jpg') }}") no-repeat center center;
        background-size: cover;
        padding: 150px 0 80px 0;
        position: relative;
        text-align: center;
    }
    
    .alumni-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.4);
        z-index: 1;
    }
    
    .alumni-hero-content {
        position: relative;
        z-index: 2;
        color: #ffffff;
    }

    .alumni-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 3rem;
        margin-bottom: 15px;
    }

    .alumni-hero p {
        font-size: 1.15rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Stats Panel */
    .stats-card {
        background-color: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 16px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.04);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .stats-num {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2.25rem;
        color: var(--primary);
        margin-bottom: 5px;
    }

    .stats-label {
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 600;
    }

    /* Filter & Search */
    .filter-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        margin-top: -50px;
        position: relative;
        z-index: 3;
    }

    .filter-input-group {
        position: relative;
    }

    .filter-search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .filter-control {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        padding: 12px 15px 12px 40px !important;
        font-size: 0.9rem !important;
    }
    
    .filter-select {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        padding: 12px 15px !important;
        font-size: 0.9rem !important;
        height: auto !important;
    }

    /* Alumni Cards */
    .alumni-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }

    .alumni-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .alumni-avatar-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.15);
    }

    .alumni-name {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.15rem;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .alumni-meta {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .alumni-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .alumni-program-badge {
        font-size: 0.72rem;
        font-weight: 700;
        background-color: #e6fbf4;
        color: var(--primary);
        padding: 4px 10px;
        border-radius: 30px;
        display: inline-block;
        width: fit-content;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .alumni-testimonial {
        font-size: 0.85rem;
        color: #475569;
        line-height: 1.5;
        font-style: italic;
        margin-top: auto;
        position: relative;
        padding-left: 15px;
        border-left: 2px solid #e2e8f0;
    }

    @media (max-width: 768px) {
        .alumni-hero {
            padding: 100px 0 50px 0;
        }
        .alumni-hero h1 {
            font-size: 2.2rem;
        }
        .filter-card {
            margin-top: -20px;
            padding: 16px;
        }
    }
</style>

<!-- Alumni Hero Banner -->
<section class="alumni-hero">
    <div class="alumni-hero-overlay"></div>
    <div class="container alumni-hero-content">
        <h1 data-aos="fade-up">{{ __('Alumni') }}</h1>
        <p data-aos="fade-up" data-aos-delay="100">{{ __('Menampilkan Profil Alumni Gerakan Hijau') }}</p>
    </div>
</section>

<!-- Filter Section -->
<section class="mb-5">
    <div class="container">
        <div class="filter-card" data-aos="fade-up">
            <form id="alumni-filter-form" onsubmit="event.preventDefault();">
                <div class="row g-3">
                    <div class="col-lg-5 col-md-12">
                        <div class="filter-input-group">
                            <i class="fas fa-search filter-search-icon"></i>
                            <input type="text" id="search-name" class="form-control filter-control" placeholder="{{ __('Cari Alumni...') }}" onkeyup="filterAlumni()">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <select id="filter-program" class="form-select filter-select" onchange="filterAlumni()">
                            <option value="">{{ __('Semua Program') }}</option>
                            <option value="green leadership indonesia">Green Leadership Indonesia</option>
                            <option value="green youth movement">Green Youth Movement</option>
                            <option value="civic education">Civic Education</option>
                            <option value="green public interest lawyer">Green Public Interest Lawyer</option>
                            <option value="laboratorium keadilan sosial">Laboratorium Keadilan Sosial</option>
                            <option value="jurnal peradaban hijau">Jurnal Peradaban Hijau</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select id="filter-provinsi" class="form-select filter-select" onchange="filterAlumni()">
                            <option value="">{{ __('Provinsi') }}</option>
                            <option value="jawa barat">Jawa Barat</option>
                            <option value="sulawesi selatan">Sulawesi Selatan</option>
                            <option value="sumatera utara">Sumatera Utara</option>
                            <option value="papua">Papua</option>
                            <option value="kalimantan timur">Kalimantan Timur</option>
                            <option value="d.i. yogyakarta">D.I. Yogyakarta</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Stats counters section -->
<section class="py-4 mb-5">
    <div class="container" data-aos="fade-up">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-num">1.500+</div>
                    <div class="stats-label">{{ __('Peserta Terdaftar') }}</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-num">34</div>
                    <div class="stats-label">{{ __('Provinsi Terjangkau') }}</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-num">50+</div>
                    <div class="stats-label">{{ __('Mentor & Narasumber') }}</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-num">12+</div>
                    <div class="stats-label">{{ __('Angkatan Berjalan') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Alumni Grid -->
<section class="py-4 mb-5">
    <div class="container">
        <div class="row g-4" id="alumni-grid">
            @forelse ($alumni as $a)
            <div class="col-lg-4 col-md-6 alumni-item-col" 
                 data-name="{{ strtolower($a['nama']) }}" 
                 data-program="{{ strtolower($a['program']) }}" 
                 data-provinsi="{{ strtolower($a['provinsi']) }}" 
                 data-aos="fade-up">
                <div class="alumni-card">
                    <div class="alumni-avatar-wrapper">
                        {{ $a['inisial'] }}
                    </div>
                    <div class="alumni-program-badge">
                        {{ $a['program'] }}
                    </div>
                    <h4 class="alumni-name">{{ $a['nama'] }}</h4>
                    <div class="alumni-meta">
                        <span><i class="fas fa-calendar-alt text-success me-1"></i> {{ $a['angkatan'] }}</span>
                        <span><i class="fas fa-map-marker-alt text-success me-1"></i> {{ $a['provinsi'] }}</span>
                    </div>
                    <p class="alumni-testimonial">
                        "{{ $a['testimoni'] }}"
                    </p>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">
                <p>Belum ada data alumni.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Filter Script -->
<script>
    function filterAlumni() {
        const searchVal = document.getElementById("search-name").value.toLowerCase();
        const programVal = document.getElementById("filter-program").value.toLowerCase();
        const provinsiVal = document.getElementById("filter-provinsi").value.toLowerCase();
        
        const items = document.querySelectorAll(".alumni-item-col");
        
        items.forEach(item => {
            const name = item.getAttribute("data-name");
            const program = item.getAttribute("data-program");
            const provinsi = item.getAttribute("data-provinsi");
            
            const matchesSearch = name.includes(searchVal);
            const matchesProgram = !programVal || program.includes(programVal);
            const matchesProvinsi = !provinsiVal || provinsi.includes(provinsiVal);
            
            if (matchesSearch && matchesProgram && matchesProvinsi) {
                item.style.display = "block";
            } else {
                item.style.display = "none";
            }
        });
    }
</script>

@endsection
