<style>
    /* Clean Minimalist Footer Styles */
    .main-footer {
        background-color: #f8fafc;
        color: #475569;
        font-family: 'Outfit', sans-serif;
        font-size: 0.95rem;
        border-top: 1px solid #e2e8f0;
    }
    
    .footer-top {
        padding: 80px 0 50px 0;
    }
    
    .footer-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.15rem;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 12px;
    }
    
    .footer-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 35px;
        height: 3px;
        background-color: var(--primary);
        border-radius: 2px;
    }
    
    .footer-desc {
        line-height: 1.7;
        margin-bottom: 20px;
        font-size: 0.95rem;
        color: #64748b;
    }
    
    .footer-contact-info p {
        margin-bottom: 12px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 0.95rem;
    }
    
    .footer-contact-icon {
        color: var(--primary);
        font-size: 1.1rem;
        margin-top: 3px;
    }
    
    .footer-links-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-link-item {
        margin-bottom: 10px;
    }
    
    .footer-link-item a {
        color: #475569;
        text-decoration: none;
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .footer-link-item a:hover {
        color: var(--primary);
        padding-left: 6px;
    }
    
    /* Newsletter styling */
    .newsletter-box {
        margin-top: 15px;
    }
    
    .newsletter-desc {
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 20px;
        color: #64748b;
    }
    
    .newsletter-form-group {
        display: flex;
        background-color: #ffffff;
        border: 1px solid #cbd5e0;
        border-radius: 8px;
        padding: 5px;
        transition: all 0.3s ease;
    }
    
    .newsletter-form-group:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    
    .newsletter-form-input {
        background: transparent !important;
        border: none !important;
        outline: none !important;
        color: #1e293b !important;
        padding: 10px 15px;
        font-size: 0.9rem;
        width: 100%;
    }
    
    .newsletter-form-input::placeholder {
        color: #94a3b8;
    }
    
    .newsletter-btn-submit {
        background-color: var(--primary) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 6px !important;
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        padding: 10px 24px !important;
        transition: all 0.25s ease;
        cursor: pointer;
    }
    
    .newsletter-btn-submit:hover {
        background-color: var(--accent) !important;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }
    
    /* Social media links */
    .footer-social-links {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }
    
    .footer-social-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid #cbd5e0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .footer-social-btn:hover {
        background-color: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }
    
    .footer-bottom {
        background-color: #ffffff;
        padding: 25px 0;
        font-size: 0.85rem;
        border-top: 1px solid #e2e8f0;
    }
    
    @media (max-width: 767.98px) {
        .footer-top {
            padding: 40px 15px 20px 15px !important;
        }
        .footer-bottom {
            padding: 20px 15px !important;
        }
        .footer-contact-info a {
            word-wrap: break-word;
            word-break: break-all;
        }
        .footer-title {
            margin-top: 15px;
            margin-bottom: 15px;
        }
    }
    
    @media (max-width: 991.98px) {
        .newsletter-form-group {
            flex-direction: column;
            background-color: transparent;
            border: none;
            padding: 0;
            gap: 10px;
        }
        
        .newsletter-form-input {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e0 !important;
            border-radius: 6px !important;
        }
        
        .newsletter-btn-submit {
            width: 100%;
            text-align: center;
        }
    }
</style>

<footer class="main-footer">
    <div class="container footer-top">
        <div class="row g-5">
            <!-- Column 1: Brand & Contact Info -->
            <div class="col-lg-4 col-md-4">
<div class="d-flex align-items-center gap-3 mb-4">
    <img src="https://program.instituthijauindonesia.or.id/images/logo.webp"
         alt="Logo Institut Hijau Indonesia"
         style="height:60px; width:auto; object-fit:contain;">
</div>
                <p class="footer-desc">{{ __('Wadah edukasi, advokasi, dan perjuangan bersama menuju peradaban Indonesia yang adil, demokratis, dan lestari secara ekologis.') }}</p>
                <div class="footer-contact-info">
                    <p>
                        <i class="fas fa-map-marker-alt footer-contact-icon"></i>
                        <span>Jl. Palapa XVII No.3 11, RT.11/RW.5, Ps. Minggu, Jakarta Selatan, 12520</span>
                    </p>
                    <p>
                        <i class="fas fa-envelope footer-contact-icon"></i>
                        <a href="mailto:instituthijauindonesiaIHI@gmail.com" class="text-secondary">instituthijauindonesiaIHI@gmail.com</a>
                    </p>
                </div>
            </div>
            
            <!-- Column 2: Quick Links -->
            <div class="col-lg-4 col-md-4">
                <h4 class="footer-title">{{ __('Tautan Cepat') }}</h4>
                <ul class="footer-links-list">
                    <li class="footer-link-item">
                        <a href="{{ route('viewHome') }}">
                            <i class="fas fa-chevron-right text-xs text-primary"></i>
                            {{ __('Beranda') }}
                        </a>
                    </li>
                    <li class="footer-link-item">
                        <a href="{{ route('viewTentangKami') }}">
                            <i class="fas fa-chevron-right text-xs text-primary"></i>
                            {{ __('Tentang Kami') }}
                        </a>
                    </li>
                    <li class="footer-link-item">
                        <a href="{{ route('viewHome') }}/#program-kami">
                            <i class="fas fa-chevron-right text-xs text-primary"></i>
                            {{ __('Program Gerakan') }}
                        </a>
                    </li>
                    <li class="footer-link-item">
                        <a href="{{ route('viewTim') }}">
                            <i class="fas fa-chevron-right text-xs text-primary"></i>
                            {{ __('Tim Kami') }}
                        </a>
                    </li>
                    <li class="footer-link-item">
                        <a href="{{ route('viewPublikasi') }}">
                            <i class="fas fa-chevron-right text-xs text-primary"></i>
                            {{ __('Kabar & Publikasi') }}
                        </a>
                    </li>
                    <li class="footer-link-item">
                        <a href="{{ route('viewKontakKami') }}">
                            <i class="fas fa-chevron-right text-xs text-primary"></i>
                            {{ __('Kontak Kami') }}
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Column 3: Newsletter & Socials -->
            <div class="col-lg-4 col-md-4">
                <h4 class="footer-title">Newsletter</h4>
                <div class="newsletter-box">
                    <p class="newsletter-desc">{{ __('Dapatkan rilisan pers, pembaruan kegiatan, dan opini publik langsung ke inbox Anda.') }}</p>
                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan!');">
                        <div class="newsletter-form-group">
                            <input type="email" class="newsletter-form-input" placeholder="{{ __('Masukkan alamat email') }}" required>
                            <button class="newsletter-btn-submit" type="submit">{{ __('Daftar') }}</button>
                        </div>
                    </form>
                </div>
                
                <div class="footer-social-links">
                    <a class="footer-social-btn" href="https://www.facebook.com/instituthijauindonesia" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a class="footer-social-btn" href="https://x.com/instituthijau" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a class="footer-social-btn" href="https://www.instagram.com/instituthijauindonesia/" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a class="footer-social-btn" href="https://www.linkedin.com/in/institut-hijau-indonesia-b270743ab/" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a class="footer-social-btn" href="https://www.youtube.com/@instituthijauindonesia/videos" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Copyright Panel -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <p class="mb-0 text-muted">&copy; {{ date('Y') }} <span class="fw-bold text-dark">Institut Hijau Indonesia</span>. {{ __('Hak Cipta Dilindungi.') }}</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-muted">{{ __('Developed by') }} <span class="fw-bold text-dark">{{ __('Tim IT Institut Hijau Indonesia') }}</span></p>
                </div>
            </div>
        </div>
    </div>
</footer>