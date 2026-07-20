<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="Civic Education, Pendidikan Kewargaan, Ekologi, Laporan, Publikasi, IHI">
    <meta name="description" content="{{ $seo_desc ?? 'Institut Hijau Indonesia' }}">
    <meta name="author" content="Institut Hijau Indonesia">
    <title>{{ $seo_title ?? 'Civic Education | Publikasi' }}</title>
    <link rel="canonical" href="{{ request()->url() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="{{ $seo_title ?? 'Civic Education | Publikasi' }}">
    <meta property="og:description" content="{{ $seo_desc ?? 'Institut Hijau Indonesia' }}">
    <meta property="og:image" content="{{ $seo_image ?? asset('img/logo-program/logo-civic-white.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ request()->url() }}">
    <meta property="twitter:title" content="{{ $seo_title ?? 'Civic Education | Publikasi' }}">
    <meta property="twitter:description" content="{{ $seo_desc ?? 'Institut Hijau Indonesia' }}">
    <meta property="twitter:image" content="{{ $seo_image ?? asset('img/logo-program/logo-civic-white.png') }}">

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{asset('img/logo-program/logo-civic-white.png')}}" type="image/png">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('css/LineIcons.css')}}">
    <link rel="stylesheet" href="{{asset('css/owl.carousel.css')}}">
    <link rel="stylesheet" href="{{asset('css/owl.theme.css')}}">
    <link rel="stylesheet" href="{{asset('css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('css/nivo-lightbox.css')}}">
    <link rel="stylesheet" href="{{asset('css/main.css')}}">
    <link rel="stylesheet" href="{{asset('css/responsive.css')}}">

</head>

<body>

    <!-- Header Section Start -->
    <header id="home" class="hero-area-civic">
        <div class="overlay">
            <span></span>
            <span></span>
        </div>
        <nav class="navbar navbar-expand-md bg-inverse fixed-top scrolling-navbar menu-bg-civic">
            <div class="container">
                <a href="{{route('viewCivicEducation')}}" class="navbar-brand">
                    <img src="{{asset('img/logo-program/logo-civic-white.png')}}" alt="" class="img-fluid" width="10%">
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="lni-menu"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav mr-auto w-100 justify-content-end">
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="{{route('viewCivicEducation')}}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#services">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="{{route('viewTimCivic')}}">Team</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll active" href="{{route('viewAllBeritaCivic')}}">Publikasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#contact">Contact</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="mx-3 btn btn-light text-dark" href="#">Login</a>
                        </li> -->
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- Header Section End -->

    <!-- Blog Section -->
    <section id="blog" class="section" style="padding-top: 180px;">
        <style>
            .article-card {
                background: #fff;
                padding: 0;
            }
            .category-badge-p {
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #dc3545;
                letter-spacing: 1.5px;
                display: inline-block;
                margin-bottom: 12px;
            }
            .article-title-p {
                font-family: 'Jost', sans-serif;
                font-weight: 800;
                font-size: 2.3rem;
                line-height: 1.25;
                color: #1d2a4d;
                margin-bottom: 15px;
            }
            .article-meta-p {
                font-size: 0.9rem;
                color: #718096;
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 15px;
                margin-bottom: 20px;
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: 15px;
            }
            .share-container-p {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 35px;
            }
            .share-label-p {
                font-size: 0.85rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #718096;
            }
            .share-btn-p {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                font-size: 0.85rem;
                text-decoration: none;
                transition: all 0.2s ease;
                border: none;
                cursor: pointer;
            }
            .share-btn-p:hover {
                transform: translateY(-2px);
                color: #fff;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
            }
            .share-fb-p { background-color: #3b5998; }
            .share-tw-p { background-color: #1da1f2; }
            .share-wa-p { background-color: #25d366; }
            .share-copy-p { background-color: #4a5568; }
            
            .featured-img-container-p {
                margin-bottom: 35px;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            }
            .featured-img-p {
                width: 100%;
                max-height: 450px;
                object-fit: cover;
            }
            .article-body-p {
                font-size: 1.1rem;
                line-height: 1.75;
                color: #2d3748;
            }
            .article-body-p p {
                margin-bottom: 1.6rem;
                text-align: justify;
            }
            .article-body-p blockquote {
                border-left: 4px solid #dc3545;
                padding: 15px 20px;
                margin: 25px 0;
                font-style: italic;
                color: #4a5568;
                background-color: #f7fafc;
                border-radius: 0 6px 6px 0;
            }
            .recent-post-link {
                text-decoration: none;
                transition: transform 0.2s ease;
            }
            .recent-post-link:hover {
                transform: translateX(3px);
                text-decoration: none;
            }
        </style>

        <div class="container">
            <div class="row g-5">
                <!-- Main Column -->
                <div class="col-lg-8">
                    @foreach ($berita as $d)
                    <div class="article-card">
                        <span class="category-badge-p">{{ $d->kategori }}</span>
                        <h1 class="article-title-p">{{ $d->localized_judul }}</h1>
                        
                        <div class="article-meta-p">
                            <span><i class="far fa-user text-danger me-2"></i>{{ $d->penulis }}</span>
                            <span><i class="far fa-calendar-alt text-danger me-2"></i>{{ \Carbon\Carbon::parse($d->tanggal_rilis)->translatedFormat('d F Y') }}</span>
                            <span><i class="far fa-eye text-danger me-2"></i>{{ number_format($d->views) }} Kali Dilihat</span>
                        </div>
                        
                        <div class="share-container-p">
                            <span class="share-label-p me-2">Bagikan:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="share-btn-p share-fb-p" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($d->localized_judul) }}" target="_blank" class="share-btn-p share-tw-p" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($d->localized_judul . ' - ' . request()->url()) }}" target="_blank" class="share-btn-p share-wa-p" title="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <button onclick="copyToClipboard()" class="share-btn-p share-copy-p" title="Salin Tautan">
                                <i class="fas fa-link"></i>
                            </button>
                            <span id="copy-success" class="text-success ms-2 fs-12 fw-bold" style="display: none;"><i class="fas fa-check me-1"></i> Tautan disalin!</span>
                        </div>

                        @if($d->gambar_berita)
                        <div class="featured-img-container-p">
                            <img class="featured-img-p" src="{{ asset('storage/' . $d->gambar_berita) }}" alt="{{ $d->judul }}">
                        </div>
                        @endif

                        <div class="article-body-p">
                            {!! htmlspecialchars_decode($d->localized_isi) !!}
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="mb-5">
                        <h4 class="d-inline-block text-danger text-uppercase border-bottom border-5 mb-4">Recent Posts</h4>
                        @foreach ($dataBerita as $db)
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <img class="img-fluid" src="{{ asset('storage/' . $db->gambar_berita) }}"
                                style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;" alt="">
                            <a href="{{ route('viewDetailBeritaCivic', ['slug' => $db->slug]) }}" class="h6 d-flex align-items-center bg-light px-3 mb-0 recent-post-link text-dark" style="font-size: 0.95rem; line-height: 1.4; width: 100%;">
                                {{ $db->localized_judul }}
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog Section End -->

    <!-- Footer Section Start -->
    <footer>
        <!-- Footer Area Start -->
        <section id="footer-Content">
            <div class="container">
                <!-- Start Row -->
                <div class="row">

                    <!-- Start Col -->
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 col-mb-12">

                        <div class="footer-logo">
                            <img src="img/footer-logo.png" alt="">
                        </div>
                    </div>
                    <!-- End Col -->
                    <!-- Start Col -->
                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6 col-mb-12">
                        <div class="widget">
                            <h3 class="block-title">Company</h3>
                            <ul class="menu">
                                <li><a href="#"> - About Us</a></li>
                                <li><a href="#">- Career</a></li>
                                <li><a href="#">- Blog</a></li>
                                <li><a href="#">- Press</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- End Col -->
                    <!-- Start Col -->
                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6 col-mb-12">
                        <div class="widget">
                            <h3 class="block-title">Product</h3>
                            <ul class="menu">
                                <li><a href="#"> - Customer Service</a></li>
                                <li><a href="#">- Enterprise</a></li>
                                <li><a href="#">- Price</a></li>
                                <li><a href="#">- Scurity</a></li>
                                <li><a href="#">- Why SLICK?</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- End Col -->
                    <!-- Start Col -->
                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6 col-mb-12">
                        <div class="widget">
                            <h3 class="block-title">Download App</h3>
                            <ul class="menu">
                                <li><a href="#">- Android App</a></li>
                                <li><a href="#">- IOS App</a></li>
                                <li><a href="#">- Windows App</a></li>
                                <li><a href="#">- Play Store</a></li>
                                <li><a href="#">- IOS Store</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- End Col -->
                    <!-- Start Col -->
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 col-mb-12">
                        <div class="widget">
                            <h3 class="block-title">Subscribe Now</h3>
                            <p>Appropriately implement calysts for change visa wireless catalysts for change. </p>
                            <div class="subscribe-area">
                                <input type="email" class="form-control" placeholder="Enter Email">
                                <span><i class="lni-chevron-right"></i></span>
                            </div>
                        </div>
                    </div>
                    <!-- End Col -->
                </div>
                <!-- End Row -->
            </div>
            <!-- Copyright Start  -->

            <div class="copyright">
                <div class="container">
                    <!-- Star Row -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="site-info text-center">
                                <p>Crafted by <a href="http://uideck.com" rel="nofollow">UIdeck</a></p>
                            </div>

                        </div>
                        <!-- End Col -->
                    </div>
                    <!-- End Row -->
                </div>
            </div>
            <!-- Copyright End -->
        </section>
        <!-- Footer area End -->

    </footer>
    <!-- Footer Section End -->


    <!-- Go To Top Link -->
    <a href="#" class="back-to-top">
        <i class="lni-chevron-up"></i>
    </a>

    <!-- Preloader -->
    <!-- <div id="preloader">
    <div class="loader" id="loader-1"></div>
  </div> -->
    <!-- End Preloader -->

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{asset('js/jquery-min.js')}}"></script>
    <script src="{{asset('js/popper.min.js')}}"></script>
    <script src="{{asset('js/bootstrap.min.js')}}"></script>
    <script src="{{asset('js/owl.carousel.js')}}"></script>
    <script src="{{asset('js/jquery.nav.js')}}"></script>
    <script src="{{asset('js/scrolling-nav.js')}}"></script>
    <script src="{{asset('js/jquery.easing.min.js')}}"></script>
    <script src="{{asset('js/nivo-lightbox.js')}}"></script>
    <script src="{{asset('js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{asset('js/form-validator.min.js')}}"></script>
    <script src="{{asset('js/contact-form-script.js')}}"></script>
    <script src="{{asset('js/main.js')}}"></script>

    <script>
    function copyToClipboard() {
        navigator.clipboard.writeText(window.location.href).then(function() {
            var msg = document.getElementById("copy-success");
            msg.style.display = "inline";
            setTimeout(function() {
                msg.style.display = "none";
            }, 2000);
        });
    }
    </script>
</body>

</html>