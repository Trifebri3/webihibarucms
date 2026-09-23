<div class="container-fluid sticky-top shadow-sm main-navbar-container">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light py-3 py-lg-0">
            <a href="{{ route('viewHome') }}" class="navbar-brand">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{asset('img/logo-ihi.png')}}"
                         alt="Logo Institut Hijau Indonesia"
                         class="logo-default"
                         style="height:70px; width:auto; object-fit:contain;"
                         loading="lazy">
                    <img src="{{asset('img/logoihi1.png')}}"
                         alt="Logo Institut Hijau Indonesia"
                         class="logo-dark-bg"
                         style="height:70px; width:auto; object-fit:contain;"
                         loading="lazy">
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0 align-items-center">
                    <a href="{{ route('viewHome') }}" class="nav-item nav-link {{ request()->routeIs('viewHome') ? 'active' : '' }}">{{ __('Beranda') }}</a>
                    <a href="{{ route('viewTentangKami') }}" class="nav-item nav-link {{ request()->routeIs('viewTentangKami') ? 'active' : '' }}">{{ __('Tentang Kami') }}</a>
                    
                    <!-- Program Kami Dropdown -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">{{ __('Program Kami') }}</a>
                        <div class="dropdown-menu m-0 border-0 shadow-lg">
                            @forelse ($programsNavbar as $p)
                                <a href="{{ $p->link }}" class="dropdown-item d-flex align-items-center gap-3">
                                    <img src="{{ asset('storage/' . $p->logo) }}" alt="{{ $p->localized_nama }}" class="w-6 h-6 object-contain rounded-full bg-[#eee] p-0.5 shrink-0">
                                    <span>{{ $p->localized_nama }}</span>
                                </a>
                            @empty
                                <a href="{{ route('viewGreenLeadership') }}" class="dropdown-item">Green Leadership Indonesia</a>
                                <a href="{{ route('viewGreenYouthMovement') }}" class="dropdown-item">Green Youth Movement</a>
                                <a href="{{ route('viewGreenPublicInterestLawyer') }}" class="dropdown-item">Green Public Interest Lawyer</a>
                                <a href="{{ route('viewLaboratoriumKeadilanSosialDanEkologis') }}" class="dropdown-item">Laboratorium Keadilan Sosial dan Ekologis</a>
                                <a href="{{ route('viewJurnalPeradabanHijau') }}" class="dropdown-item">Jurnal Peradaban Hijau</a>
                                <a href="{{ route('viewCivicEducation') }}" class="dropdown-item">Civic Education</a>
                                <a href="{{ route('viewYouRings') }}" class="dropdown-item">You-Rings</a>
                            @endforelse
                        </div>
                    </div>
                    
                    <!-- Layanan Gerakan Dropdown -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">{{ __('Layanan Gerakan') }}</a>
                        <div class="dropdown-menu m-0 border-0 shadow-lg">
                            <a href="https://program.instituthijauindonesia.or.id/register" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/sso.svg') }}" alt="SSO" class="w-5 h-5 object-contain shrink-0">
                                <span>{{ __('Daftar Akun SSO') }}</span>
                            </a>
                            <a href="https://alumni.instituthijauindonesia.or.id/" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/alumni.svg') }}" alt="Alumni" class="w-5 h-5 object-contain shrink-0">
                                <span>{{ __('Portal Alumni') }}</span>
                            </a>
                            <a href="https://program.instituthijauindonesia.or.id/public/program" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/data.svg') }}" alt="Statistik" class="w-5 h-5 object-contain shrink-0">
                                <span>{{ __('Sebaran & Statistik') }}</span>
                            </a>
                            <a href="https://e-learning.instituthijauindonesia.or.id/speakers" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/nasrum.svg') }}" alt="Narasumber" class="w-5 h-5 object-contain shrink-0">
                                <span>{{ __('Narasumber Program') }}</span>
                            </a>
                            <a href="https://e-learning.instituthijauindonesia.or.id/" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/lms.svg') }}" alt="LMS" class="w-5 h-5 object-contain shrink-0">
                                <span>{{ __('E-Learning') }}</span>
                            </a>
                        </div>
                    </div>
                    
                    <a href="{{ route('viewTim') }}" class="nav-item nav-link {{ request()->routeIs('viewTim') ? 'active' : '' }}">{{ __('Tim') }}</a>
                    <a href="{{ route('viewHome') }}/#galeri-kegiatan" class="nav-item nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}">{{ __('Galeri') }}</a>
                    <a href="{{ route('viewPublikasi') }}" class="nav-item nav-link {{ request()->routeIs('viewPublikasi') ? 'active' : '' }}">{{ __('Publikasi') }}</a>
                    <a href="{{ route('viewKontakKami') }}" class="nav-item nav-link {{ request()->routeIs('viewKontakKami') ? 'active' : '' }}">{{ __('Kontak Kami') }}</a>

                    <!-- Language Selector Dropdown -->
                    <div class="nav-item dropdown ms-lg-3 mt-2 mt-lg-0">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-dark py-2.5" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                            <i class="fas fa-globe text-primary"></i> 
                            <span class="fw-bold text-uppercase font-['Jost']">{{ app()->getLocale() }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end m-0 border-0 shadow-lg min-w-[120px]">
                            <a href="{{ route('switchLanguage', 'id') }}" class="dropdown-item py-2 d-flex align-items-center gap-2">
                                <span>🇮🇩</span> <span class="fw-medium">ID</span>
                            </a>
                            <a href="{{ route('switchLanguage', 'en') }}" class="dropdown-item py-2 d-flex align-items-center gap-2">
                                <span>🇺🇸</span> <span class="fw-medium">EN</span>
                            </a>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <a href="https://program.instituthijauindonesia.or.id/public/program" class="btn btn-success mt-3 mt-lg-0 ms-lg-3 px-4 py-2.5 text-white fw-bold d-flex align-items-center justify-content-center gap-2 main-cta-button" target="_blank">
                        <i class="fas fa-user-plus"></i> {{ __('Daftar Program') }}
                    </a>
                </div>
            </div>
        </nav>
    </div>
</div>