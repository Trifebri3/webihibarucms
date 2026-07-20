<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', $og_title ?? 'Institut Hijau Indonesia')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="@yield('meta_keywords', $og_keywords ?? 'Institut Hijau Indonesia, Keadilan Ekologis, Pemimpin Hijau, Ekosistem, Organisasi Lingkungan')" name="keywords">
    <meta content="@yield('meta_description', $og_desc ?? 'Institut Hijau Indonesia didirikan untuk menguatkan narasi tentang keadilan sosial dan keadilan lingkungan hidup di Indonesia.')" name="description">
    <link rel="canonical" href="{{ request()->url() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="@yield('title', $og_title ?? 'Institut Hijau Indonesia')">
    <meta property="og:description" content="@yield('meta_description', $og_desc ?? 'Institut Hijau Indonesia didirikan untuk menguatkan narasi tentang keadilan sosial dan keadilan lingkungan hidup di Indonesia.')">
    <meta property="og:image" content="{{ $og_image ?? asset('img/logo-ihi.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ request()->url() }}">
    <meta property="twitter:title" content="@yield('title', $og_title ?? 'Institut Hijau Indonesia')">
    <meta property="twitter:description" content="@yield('meta_description', $og_desc ?? 'Institut Hijau Indonesia didirikan untuk menguatkan narasi tentang keadilan sosial dan keadilan lingkungan hidup di Indonesia.')">
    <meta property="twitter:image" content="{{ $og_image ?? asset('img/logo-ihi.png') }}">

    <!-- JSON-LD Structured Data Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "Institut Hijau Indonesia",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('img/logo-ihi.png') }}",
      "description": "Institut Hijau Indonesia didirikan untuk menguatkan narasi tentang keadilan sosial dan keadilan lingkungan hidup di Indonesia.",
      "sameAs": [
        "https://www.facebook.com/instituthijauindonesia",
        "https://www.instagram.com/instituthijauindonesia/",
        "https://x.com/instituthijau",
        "https://www.linkedin.com/in/institut-hijau-indonesia-b270743ab/",
        "https://www.youtube.com/@instituthijauindonesia/videos"
      ]
    }
    </script>

    <!-- Favicons -->
    <link href="{{asset('img/logo-ihi.png')}}" rel="icon">
    <link href="{{asset('img/logo-ihi.png')}}" rel="apple-touch-icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{asset('lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('vendors/aos/aos.css')}}">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{asset('css/style.css')}}" rel="stylesheet">
    <style>
        @media (max-width: 400px) {
            .brand-text {
                display: none;
            }
        }

        @media (max-width: 991.98px) {
            .navbar-brand {
                margin-right: auto;
            }
        }
    </style>
</head>

<body class="@yield('body-class')"">
    <!-- Topbar Start -->
    <!-- <div class=" container-fluid py-2 border-bottom d-none d-lg-block">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center">
                    <a class="text-decoration-none text-body pe-3" href="#!"><i
                            class="bi bi-telephone me-2"></i>+012
                        345 6789</a>
                    <span class="text-body">|</span>
                    <a class="text-decoration-none text-body px-3" href="#!"><i
                            class="bi bi-envelope me-2"></i>info@example.com</a>
                </div>
            </div>
            <div class="col-md-6 text-center text-lg-end">
                <div class="d-inline-flex align-items-center">
                    <a class="text-body px-2" href="#!">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a class="text-body px-2" href="#!">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a class="text-body px-2" href="#!">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a class="text-body px-2" href="#!">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a class="text-body ps-2" href="#!">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    </div> -->
    <!-- Topbar End -->


    <!-- Navbar Start -->
    @include('layout.header')
    <!-- Navbar End -->


    @yield('content')


    <!-- Footer Start -->
    @include('layout.footer')
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#hero" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('lib/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{asset('lib/tempusdominus/js/moment.min.js')}}"></script>
    <script src="{{asset('lib/tempusdominus/js/moment-timezone.min.js')}}"></script>
    <script src="{{asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js')}}"></script>
    <script src="{{asset('vendors/aos/aos.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{asset('js/main.js')}}"></script>
    <script>
        AOS.init({
            duration: 1000, // durasi animasi
            once: false, // animasi akan muncul setiap kali discroll
            mirror: true // animasi aktif saat scroll naik dan turun
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Navbar scroll class
            const nav = document.querySelector('.main-navbar-container');
            if (nav) {
                const handleScroll = () => {
                    if (window.scrollY > 50) {
                        nav.classList.add('scrolled');
                    } else {
                        nav.classList.remove('scrolled');
                    }
                };
                window.addEventListener("scroll", handleScroll);
                handleScroll(); // Initial check
            }

            const sections = document.querySelectorAll("section[id]");
            const navLinks = document.querySelectorAll(".nav-link");

            window.addEventListener("scroll", () => {
                let current = "";

                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 100;
                    const sectionHeight = section.offsetHeight;

                    if (window.scrollY >= sectionTop &&
                        window.scrollY < sectionTop + sectionHeight) {
                        current = section.getAttribute("id");
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove("active");

                    if (link.getAttribute("href").includes("#" + current)) {
                        link.classList.add("active");
                    }
                });
            });

        });
    </script>
    <!-- Cookie Consent Banner -->
    <div id="cookieConsentBanner" class="card shadow-lg border-light" style="display: none; position: fixed; bottom: 24px; right: 24px; max-width: 380px; z-index: 9999; border-radius: 12px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid #edf2f7; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-circle p-2 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0; background-color: #e6fbf4;">
                    <i class="fas fa-cookie-bite" style="color: #10b981; font-size: 1.2rem;"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Kebijakan Cookies</h6>
                    <p class="text-muted mb-3" style="font-size: 0.8rem; line-height: 1.5; font-family: 'Jost', sans-serif;">Kami menggunakan cookies untuk meningkatkan pengalaman penelusuran Anda dan menyajikan konten yang relevan. Dengan melanjutkan, Anda menyetujui penggunaan cookies kami.</p>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-sm btn-light border text-dark px-3 py-1.5 fw-bold" onclick="dismissCookieConsent()" style="font-size: 0.75rem; border-radius: 6px;">Tolak</button>
                        <button type="button" class="btn btn-sm btn-success px-3 py-1.5 fw-bold" onclick="acceptCookieConsent()" style="background-color: var(--primary); border: none; font-size: 0.75rem; border-radius: 6px; color: #fff;">Setujui Semua</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 575.98px) {
            #cookieConsentBanner {
                bottom: 12px !important;
                right: 12px !important;
                left: 12px !important;
                max-width: calc(100% - 24px) !important;
            }
            #cookieConsentBanner .card-body {
                padding: 20px !important;
            }
            #cookieConsentBanner .d-flex.align-items-start {
                flex-direction: column !important;
                align-items: center !important;
                text-align: center !important;
                gap: 15px !important;
            }
            #cookieConsentBanner .d-flex.justify-content-end {
                justify-content: center !important;
                width: 100% !important;
                margin-top: 5px;
            }
            #cookieConsentBanner .d-flex.justify-content-end button {
                flex: 1 !important;
            }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (!localStorage.getItem('cookies_accepted')) {
                setTimeout(function() {
                    const banner = document.getElementById('cookieConsentBanner');
                    if (banner) {
                        banner.style.display = 'block';
                    }
                }, 1000);
            }
        });

        function acceptCookieConsent() {
            localStorage.setItem('cookies_accepted', 'true');
            const banner = document.getElementById('cookieConsentBanner');
            if (banner) banner.style.display = 'none';

            // Send consent details to server for visitor logging & analytics
            fetch('/cookie-consent/log', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    page_url: window.location.href,
                    consent_type: 'all'
                })
            }).then(response => response.json())
              .then(data => console.log('Cookie consent logged:', data))
              .catch(err => console.error('Cookie consent log failed:', err));
        }

        function dismissCookieConsent() {
            const banner = document.getElementById('cookieConsentBanner');
            if (banner) banner.style.display = 'none';
        }
    </script>

    @php
        $activeAd = \App\Models\Ad::where('is_active', true)->latest()->first();
    @endphp

    @if($activeAd)
    <!-- Ad Campaign Popup Modal -->
    <div class="modal fade" id="adCampaignModal" tabindex="-1" aria-labelledby="adCampaignModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                <div class="modal-header border-0 bg-success text-white py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #10b981, #047857) !important;">
                    <h5 class="modal-title text-white font-semibold mb-0" id="adCampaignModalLabel">
                        {{ $activeAd->title ?? __('Informasi Penting') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 text-center">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $activeAd->banner) }}" alt="Banner" class="img-fluid w-100" style="max-height: 480px; object-fit: contain; background: #fafafa;">
                    </div>
                    @if($activeAd->text)
                    <div class="p-4 bg-light text-dark text-start border-top">
                        <p class="mb-0 lead fs-6 text-secondary" style="line-height: 1.6;">
                            {!! nl2br(e($activeAd->text)) !!}
                        </p>
                    </div>
                    @endif
                </div>
                <div class="modal-footer border-0 bg-white py-3 px-4 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Tutup') }}</button>
                    <a href="{{ $activeAd->link }}" id="btnAdAction" target="_blank" class="btn btn-success px-4 py-2 d-flex align-items-center gap-2" style="border-radius: 8px; background: #10b981; border-color: #10b981; font-weight: 600;">
                        <span>{{ __('Selengkapnya') }}</span>
                        <i class="fas fa-external-link-alt" style="font-size: 0.8rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const adId = "{{ $activeAd->id }}";
            // Check if user has already seen this specific ad campaign ID
            if (!localStorage.getItem('ad_campaign_shown_' + adId)) {
                // Initialize Bootstrap modal instance
                const adModalEl = document.getElementById('adCampaignModal');
                const adModal = new bootstrap.Modal(adModalEl, {
                    backdrop: 'static',
                    keyboard: true
                });

                // Show modal after 1.5s delay
                setTimeout(function() {
                    adModal.show();
                    
                    // Log view/impression statistic
                    fetch("{{ route('ads.logView', $activeAd->id) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).then(response => response.json())
                      .then(data => console.log('Ad impression logged:', data))
                      .catch(err => console.error('Ad impression log failed:', err));
                      
                    // Mark as shown in localStorage so they don't see it again
                    localStorage.setItem('ad_campaign_shown_' + adId, 'true');
                }, 1500);

                // Add action click event to log click count before navigating
                const btnAction = document.getElementById('btnAdAction');
                if (btnAction) {
                    btnAction.addEventListener('click', function(e) {
                        fetch("{{ route('ads.logClick', $activeAd->id) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        }).then(response => response.json())
                          .then(data => console.log('Ad click logged:', data))
                          .catch(err => console.error('Ad click log failed:', err));
                    });
                }
            }
        });
    </script>
    @endif
</body>

</html>