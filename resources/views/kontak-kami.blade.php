@extends('layout.master')
@section('title', 'Kontak Kami | IHI')
@section('content')

<style>
    .contact-container {
        max-width: 1100px;
        margin: 120px auto 60px auto;
        padding: 0 20px;
    }
    
    .contact-header {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .contact-badge {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary);
        letter-spacing: 1.5px;
        display: inline-block;
        margin-bottom: 12px;
    }
    
    .contact-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2.5rem;
        color: var(--dark);
    }
    
    .contact-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.04);
        border: 1px solid #edf2f7;
    }
    
    .contact-info-panel {
        background-color: #f8fafc;
        color: var(--dark);
        border-right: 1px solid #edf2f7;
        padding: 50px 40px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .contact-info-panel h3 {
        color: var(--dark);
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 30px;
    }
    
    .contact-detail-item {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        align-items: flex-start;
    }
    
    .contact-detail-icon {
        font-size: 1.25rem;
        color: var(--primary);
        margin-top: 3px;
    }
    
    .contact-detail-text {
        font-size: 1rem;
        line-height: 1.5;
        color: #475569;
    }
    
    .contact-detail-text a {
        color: #475569;
        text-decoration: none;
    }
    .contact-detail-text a:hover {
        color: var(--primary);
    }
    
    .contact-form-panel {
        padding: 50px 40px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-control {
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        padding: 14px 18px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #ffffff;
        height: auto;
    }
    
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        background-color: #fff;
        outline: none;
    }
    
    .map-container {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        margin-top: 50px;
        height: 450px;
        border: 1px solid #edf2f7;
    }
    .hover-primary:hover {
        color: var(--primary) !important;
    }
</style>

<div class="contact-container">
    <div class="contact-header">
        <span class="contact-badge">{{ __('Hubungi Kami') }}</span>
        <h1 class="contact-title">{{ __('Kontak Kami untuk Informasi Lebih Lanjut') }}</h1>
    </div>
    
    <div class="contact-card row g-0">
        <!-- Info Column -->
        <div class="col-lg-5">
            <div class="contact-info-panel">
                <div>
                    <h3>{{ __('Informasi Kontak') }}</h3>
                    
                    <div class="contact-detail-item">
                        <i class="fas fa-map-marker-alt contact-detail-icon"></i>
                        <span class="contact-detail-text">
                            Jl. Palapa XVII No.3 11, RT.11/RW.5, Ps. Minggu, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12520
                        </span>
                    </div>
                    
                    <div class="contact-detail-item">
                        <i class="fas fa-phone-alt contact-detail-icon"></i>
                        <span class="contact-detail-text">+62 822-4743-1493</span>
                    </div>
                    
                    <div class="contact-detail-item">
                        <i class="fas fa-envelope contact-detail-icon"></i>
                        <span class="contact-detail-text">
                            <a href="mailto:instituthijauindonesiaIHI@gmail.com">instituthijauindonesiaIHI@gmail.com</a>
                        </span>
                    </div>
                </div>
                
                <div class="pt-4 border-top border-light-subtle">
                    <span class="d-block mb-3 fw-bold text-uppercase fs-12 letter-spacing-1 text-muted">{{ __('Ikuti Kami') }}</span>
                    <div class="d-flex gap-3">
                        <a href="https://www.facebook.com/instituthijauindonesia" target="_blank" class="text-secondary hover-primary fs-5"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/instituthijau" target="_blank" class="text-secondary hover-primary fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/instituthijauindonesia/" target="_blank" class="text-secondary hover-primary fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/in/institut-hijau-indonesia-b270743ab/" target="_blank" class="text-secondary hover-primary fs-5"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.youtube.com/@instituthijauindonesia/videos" target="_blank" class="text-secondary hover-primary fs-5"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form Column -->
        <div class="col-lg-7">
            <div class="contact-form-panel">
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Pesan berhasil terkirim!');">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <input type="text" class="form-control" placeholder="{{ __('Nama Lengkap') }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <input type="text" class="form-control" placeholder="{{ __('Nomor Telepon') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" class="form-control" placeholder="{{ __('Alamat Email') }}" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="{{ __('Subjek Pesan') }}" required>
                    </div>
                    
                    <div class="form-group">
                        <textarea class="form-control" rows="5" placeholder="{{ __('Tulis pesan Anda disini...') }}" required></textarea>
                    </div>
                    
                    <button class="btn btn-luxury-accent w-100 py-3 mt-3" type="submit">{{ __('Kirim Pesan') }}</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Map Section -->
    <div class="map-container">
        <iframe class="h-100 w-100" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3831.552968408868!2d106.8361197748297!3d-6.288393693700583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3007740e4d7%3A0x33d807ebd395bc7d!2sInstitut%20Hijau%20Indonesia!5e1!3m2!1sid!2sid!4v1782428514572!5m2!1sid!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
</div>

@endsection