<div class="container-fluid sticky-top shadow-sm main-navbar-container">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light py-3 py-lg-0">
            <a href="{{route('viewHome')}}" class="navbar-brand">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <img src="{{asset('img/logo-ihi.png')}}" alt="" style="max-width: 80px;">
                    <!-- <span class="brand-text">
                        <h3 class="m-0 text-uppercase text-white">INSTITUT HIJAU INDONESIA</h3>
                    </span> -->
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0 align-items-center">
                    <a href="{{route('viewHome')}}" class="nav-item nav-link {{ request()->routeIs('viewHome') ? 'active' : '' }}">{{ __('Beranda') }}</a>
                    <a href="{{ route('viewTentangKami') }}" class="nav-item nav-link {{ request()->routeIs('viewTentangKami') ? 'active' : '' }}">{{ __('Tentang Kami') }}</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">{{ __('Program Kami') }}</a>
                        <div class="dropdown-menu m-0">
                            @forelse ($programsNavbar as $p)
                            <a href="{{ $p->link }}" class="dropdown-item d-flex align-items-center gap-3">
                                <img src="{{ asset('storage/' . $p->logo) }}" alt="" style="width: 24px; height: 24px; object-fit: contain; border-radius: 50%; background-color: #eee; padding: 2px; flex-shrink: 0;">
                                <span>{{ $p->localized_nama }}</span>
                            </a>
                            @empty
                            <a href="{{route('viewGreenLeadership')}}" class="dropdown-item">Green Leadership Indonesia</a>
                            <a href="{{route('viewGreenYouthMovement')}}" class="dropdown-item">Green Youth Movement</a>
                            <a href="{{route('viewGreenPublicInterestLawyer')}}" class="dropdown-item">Green Public Interest Lawyer</a>
                            <a href="{{route('viewLaboratoriumKeadilanSosialDanEkologis')}}" class="dropdown-item">Laboratorium Keadilan Sosial dan Ekologis</a>
                            <a href="{{route('viewJurnalPeradabanHijau')}}" class="dropdown-item">Jurnal Peradaban Hijau</a>
                            <a href="{{route('viewCivicEducation')}}" class="dropdown-item">Civic Education</a>
                            <a href="{{route('viewYouRings')}}" class="dropdown-item">You-Rings</a>
                            @endforelse
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">{{ __('Layanan Gerakan') }}</a>
                        <div class="dropdown-menu m-0">
                            <a href="https://program.instituthijauindonesia.or.id/register" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/sso.svg') }}" alt="" style="width: 20px; height: 20px; object-fit: contain; flex-shrink: 0;">
                                <span>{{ __('Daftar Akun SSO') }}</span>
                            </a>
                            <a href="https://alumni.instituthijauindonesia.or.id/" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/alumni.svg') }}" alt="" style="width: 20px; height: 20px; object-fit: contain; flex-shrink: 0;">
                                <span>{{ __('Portal Alumni') }}</span>
                            </a>
                            <a href="https://program.instituthijauindonesia.or.id/public/program" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/data.svg') }}" alt="" style="width: 20px; height: 20px; object-fit: contain; flex-shrink: 0;">
                                <span>{{ __('Sebaran & Statistik') }}</span>
                            </a>
                            <a href="https://e-learning.instituthijauindonesia.or.id/speakers" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/nasrum.svg') }}" alt="" style="width: 20px; height: 20px; object-fit: contain; flex-shrink: 0;">
                                <span>{{ __('Narasumber Program') }}</span>
                            </a>
                            <a href="https://e-learning.instituthijauindonesia.or.id/" class="dropdown-item d-flex align-items-center gap-3" target="_blank">
                                <img src="{{ asset('img/fitur/lms.svg') }}" alt="" style="width: 20px; height: 20px; object-fit: contain; flex-shrink: 0;">
                                <span>{{ __('E-Learning') }}</span>
                            </a>
                        </div>
                    </div>
                    <a href="{{route('viewTim')}}" class="nav-item nav-link {{ request()->routeIs('viewTim') ? 'active' : '' }}">{{ __('Tim') }}</a>
                    <a href="{{route('viewHome')}}/#galeri-kegiatan" class="nav-item nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}">{{ __('Galeri') }}</a>
                    <a href="{{route('viewPublikasi')}}" class="nav-item nav-link {{ request()->routeIs('viewPublikasi') ? 'active' : '' }}">{{ __('Publikasi') }}</a>
                    <a href="{{route('viewKontakKami')}}" class="nav-item nav-link {{ request()->routeIs('viewKontakKami') ? 'active' : '' }}">{{ __('Kontak Kami') }}</a>

                    <!-- Language Selector Toggle -->
                    <div class="nav-item dropdown ms-lg-3 mt-2 mt-lg-0">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-1 text-dark" data-bs-toggle="dropdown" style="padding: 10px 0;">
                            <i class="fas fa-globe text-success" style="color: var(--primary) !important;"></i> 
                            <span class="fw-bold">{{ strtoupper(app()->getLocale()) }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end m-0" style="min-width: 110px;">
                            <a href="{{ route('switchLanguage', 'id') }}" class="dropdown-item py-2 d-flex align-items-center gap-2">
                                <span>🇮🇩</span> <span style="font-size: 0.9rem;">ID</span>
                            </a>
                            <a href="{{ route('switchLanguage', 'en') }}" class="dropdown-item py-2 d-flex align-items-center gap-2">
                                <span>🇺🇸</span> <span style="font-size: 0.9rem;">EN</span>
                            </a>
                        </div>
                    </div>

                    <!-- Register to Program CTA Button -->
                    <a href="https://program.instituthijauindonesia.or.id/public/program" class="btn btn-success mt-3 mt-lg-0 ms-lg-3 px-4 py-2 text-white fw-bold d-flex align-items-center justify-content-center gap-2" style="background-color: var(--primary); border: none; border-radius: 8px; font-size: 0.9rem;" target="_blank">
                        <i class="fas fa-user-plus"></i> {{ __('Daftar Program') }}
                    </a>
                </div>
            </div>
        </nav>
    </div>
</div>