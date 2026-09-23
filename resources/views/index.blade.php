@extends('layout.master')
@section('title', 'Beranda | IHI')
@section('body-class', 'home-page')
@section('content')

<style>
    /* Custom Styling for Homepage matching CERAH aesthetic */
    .home-hero {
        position: relative;
        width: 100%;
        height: 100vh;
        overflow: hidden;
        background-color: #000;
    }
    
    .home-hero .hero-slide {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        transition: opacity 1.2s ease-in-out;
        display: flex;
        align-items: center;
    }
    
    .home-hero .hero-slide.active {
        opacity: 1;
        z-index: 2;
    }
    
    .hero-img-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.05);
        transition: transform 8s ease;
    }
    
    .home-hero .hero-slide.active .hero-img-bg {
        transform: scale(1);
    }
    
    .hero-dark-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.82) 0%, rgba(0, 0, 0, 0.82) 100%);
        z-index: 1;
    }
    
    .hero-content-wrapper {
        position: relative;
        z-index: 3;
        width: 100%;
        color: #fff;
        padding-top: 80px;
    }
    
    .hero-tagline {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #ffffff;
        background-color: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(4px);
        padding: 6px 14px;
        border-radius: 4px;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
        display: inline-block;
    }
    
    .hero-headline {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 3.5rem;
        line-height: 1.15;
        max-width: 900px;
        margin-bottom: 35px;
        letter-spacing: -1px;
        color: #ffffff !important;
        text-shadow: 0 3px 15px rgba(0,0,0,0.4);
    }
    
    @media (max-width: 768px) {
        .hero-headline {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        .home-hero {
            height: 85vh;
        }
        .about-collage-container {
            min-height: auto;
            margin-bottom: 30px;
        }
        .collage-img-main {
            width: 100%;
            height: auto;
            max-height: 320px;
        }
        .collage-img-sub1, .collage-img-sub2 {
            display: none !important;
        }
        .about-title {
            font-size: 1.85rem;
            margin-bottom: 15px;
        }
        .about-desc {
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .social-title {
            font-size: 1.85rem;
            line-height: 1.25;
            margin-bottom: 15px;
        }
        .social-desc {
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
        .updates-accent-bg {
            padding: 20px !important;
        }
        .program-nav-tab {
            width: 55px !important;
            height: 55px !important;
            padding: 6px !important;
        }
    }
    
    @media (max-width: 480px) {
        .hero-headline {
            font-size: 1.5rem;
            margin-bottom: 15px;
            line-height: 1.3;
        }
        .hero-tagline {
            font-size: 0.7rem;
            padding: 4px 10px;
            margin-bottom: 12px;
        }
        .btn-luxury-accent {
            padding: 12px 24px;
            font-size: 0.9rem;
        }
        .home-hero {
            height: 75vh;
        }
    }
    
    .btn-luxury-accent {
        background-color: var(--accent);
        color: #fff;
        padding: 16px 36px;
        border-radius: 4px;
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 1.05rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border: none;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
    }
    
    .btn-luxury-accent:hover {
        background-color: var(--accent-hover);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(71, 124, 89, 0.35);
        text-decoration: none;
    }
    
    /* About Us section overlapping collage */
    .about-collage-container {
        position: relative;
        min-height: 480px;
    }
    
    .collage-img-main {
        width: 80%;
        height: 380px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .collage-img-sub1 {
        position: absolute;
        top: -30px;
        right: 0;
        width: 45%;
        height: 220px;
        object-fit: cover;
        border-radius: 8px;
        border: 6px solid #fff;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
    
    .collage-img-sub2 {
        position: absolute;
        bottom: -20px;
        right: 40px;
        width: 40%;
        height: 180px;
        object-fit: cover;
        border-radius: 8px;
        border: 6px solid #fff;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
    
    .about-label {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--accent);
        letter-spacing: 1.5px;
        margin-bottom: 12px;
        display: inline-block;
    }
    
    .about-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2.75rem;
        color: var(--dark);
        line-height: 1.2;
        margin-bottom: 25px;
    }
    
    .about-desc {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4a5568;
        margin-bottom: 30px;
    }
    
    /* Programs Grid */
    .prog-section {
        background-color: #fafbfc;
        padding: 90px 0;
    }
    
    .prog-header-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        color: var(--dark);
        font-size: 2.5rem;
        margin-bottom: 15px;
    }
    
    .program-slider-wrapper {
        position: relative;
        height: 500px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        margin-bottom: 30px;
        border: 1px solid #e2e8f0;
    }

    .program-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        z-index: 1;
        transition: opacity 0.8s ease-in-out, transform 0.8s ease-in-out;
        transform: scale(1.02);
        display: flex;
        align-items: center;
    }

    .program-slide.active {
        opacity: 1;
        z-index: 2;
        transform: scale(1);
    }

    .program-slide-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
    }

    .program-slide-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.75) 50%, rgba(15, 23, 42, 0.4) 100%);
        z-index: 2;
    }

    .program-slide-content {
        position: relative;
        z-index: 3;
        color: #ffffff;
        padding: 60px;
        max-width: 720px;
    }

    .program-slide-logo-wrapper {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        padding: 5px;
        transition: all 0.4s ease;
    }

    .program-slide-logo {
        max-width: 60px;
        max-height: 60px;
        object-fit: contain;
    }

    .program-slide-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2.25rem;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }

    .program-slide-desc {
        font-size: 1.05rem;
        line-height: 1.7;
        opacity: 0.9;
        margin-bottom: 30px;
        text-align: justify;
    }

    .program-slide-btn {
        background-color: var(--primary);
        color: #ffffff;
        padding: 12px 30px;
        border-radius: 6px;
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .program-slide-btn:hover {
        background-color: var(--accent);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.2);
        color: #ffffff;
    }

    /* Logo Navigation Row */
    .program-nav-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }

    .program-nav-tab {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background-color: #ffffff;
        border: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 8px;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
    }

    .program-nav-tab img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .program-nav-tab:hover {
        transform: translateY(-4px);
        border-color: var(--primary);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .program-nav-tab.active {
        border-color: var(--primary);
        background-color: #ffffff;
        transform: translateY(-6px) scale(1.1);
        box-shadow: 0 10px 25px rgba(30, 61, 47, 0.12);
    }

    @media (max-width: 767.98px) {
        .program-slider-wrapper {
            height: auto;
            min-height: 560px;
        }
        .program-slide {
            position: relative;
            display: none;
            opacity: 1;
            transform: none;
        }
        .program-slide.active {
            display: flex;
            opacity: 1;
            transform: none;
        }
        .program-slide-content {
            padding: 40px 24px;
        }
        .program-slide-title {
            font-size: 1.75rem;
        }
        .program-slide-logo-wrapper {
            width: 70px;
            height: 70px;
            margin-bottom: 15px;
        }
        .program-slide-logo {
            max-width: 50px;
            max-height: 50px;
        }
    }
    }
    
    /* Latest Updates Section similar to CERAH */
    .updates-section {
        padding: 90px 0;
        background-color: #fff;
    }
    
    .updates-accent-bg {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 40px;
        position: relative;
        overflow: hidden;
    }
    
    .update-card-item {
        background: #fff;
        border-radius: 8px;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
    }
    
    .update-card-item:hover {
        transform: translateY(-5px);
    }
    
    .update-img-container {
        position: relative;
        padding-top: 56.25%;
    }
    
    .update-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .update-card-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    
    .update-tag {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }
    
    .update-card-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        line-height: 1.4;
        color: var(--dark);
        margin-bottom: 12px;
        text-decoration: none;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .update-card-title:hover {
        color: var(--primary);
        text-decoration: none;
    }
    
    .update-excerpt {
        font-size: 0.9rem;
        color: #718096;
        line-height: 1.5;
        margin-bottom: 15px;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .update-meta {
        font-size: 0.8rem;
        color: #a0aec0;
        display: flex;
        justify-content: space-between;
        border-top: 1px solid #edf2f7;
        padding-top: 15px;
    }
    
    /* Partners banner */
    .partners-banner {
        background-color: #f7f9fa;
        padding: 50px 0;
        border-top: 1px solid #edf2f7;
        border-bottom: 1px solid #edf2f7;
    }
    
    .partners-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 1.75rem;
        color: var(--dark);
        line-height: 1.3;
    }
    
    .logo-marquee-container {
        overflow: hidden;
        width: 100%;
        position: relative;
        padding: 10px 0;
    }
    
    .logo-marquee-container::before,
    .logo-marquee-container::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 50px;
        z-index: 2;
        pointer-events: none;
    }
    
    .logo-marquee-container::before {
        left: 0;
        background: linear-gradient(to right, #f7f9fa, transparent);
    }
    
    .logo-marquee-container::after {
        right: 0;
        background: linear-gradient(to left, #f7f9fa, transparent);
    }
    
    .logo-marquee-track {
        display: flex;
        gap: 60px;
        width: max-content;
        align-items: center;
        animation: scrollMarquee 25s linear infinite;
    }
    
    .logo-marquee-track:hover {
        animation-play-state: paused;
    }
    
    .partner-logo-item {
        flex-shrink: 0;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .partner-logo-img {
        max-height: 45px;
        max-width: 120px;
        object-fit: contain;
        filter: grayscale(100%);
        opacity: 0.6;
        transition: all 0.3s ease;
    }
    
    .partner-logo-item:hover .partner-logo-img {
        filter: grayscale(0%);
        opacity: 1;
        transform: scale(1.05);
    }
    
    @keyframes scrollMarquee {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    /* Slider Navigation Controls */
    .hero-prev-btn, .hero-next-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .hero-prev-btn {
        left: 30px;
    }
    
    .hero-next-btn {
        right: 30px;
    }
    
    .hero-prev-btn:hover, .hero-next-btn:hover {
        background-color: var(--accent);
        border-color: var(--accent);
        transform: translateY(-50%) scale(1.08);
        box-shadow: 0 5px 15px rgba(71, 124, 89, 0.4);
    }
    
    @media (max-width: 768px) {
        .hero-prev-btn, .hero-next-btn {
            display: none;
        }
    }
    
    .hero-dots-container {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 12px;
        z-index: 10;
    }
    
    .hero-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    /* Luxury Gallery Showcase Slider */
    .luxury-gallery-showcase {
        padding: 80px 0;
        background-color: #ffffff;
    }
    
    .gallery-slider-box {
        display: flex;
        height: 420px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        position: relative;
    }

    .gallery-info-panel {
        width: 35%;
        background-color: #f8fafc;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        border-right: 1px solid #e2e8f0;
    }

    .gallery-info-slide {
        position: absolute;
        left: 50px;
        right: 50px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        pointer-events: none;
    }

    .gallery-info-slide.active {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
        position: relative;
        left: 0;
        right: 0;
    }

    .gallery-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary);
        letter-spacing: 1px;
        margin-bottom: 15px;
    }

    .gallery-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 1.65rem;
        line-height: 1.4;
        color: var(--dark);
        margin-bottom: 25px;
    }

    .gallery-photo-panel {
        width: 65%;
        position: relative;
        overflow: hidden;
        background-color: #0f172a;
    }

    .gallery-photo-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
        z-index: 1;
    }

    .gallery-photo-slide.active {
        opacity: 1;
        z-index: 2;
    }

    .gallery-photo-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.02);
        transition: transform 6s ease-in-out;
    }

    .gallery-photo-slide.active img {
        transform: scale(1.08);
    }

    .gallery-indicators {
        display: flex;
        gap: 8px;
        margin-top: auto;
    }

    .gallery-indicator-dot {
        width: 32px;
        height: 3px;
        background-color: #cbd5e1;
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 2px;
        position: relative;
        overflow: hidden;
    }

    .gallery-indicator-dot.active {
        background-color: var(--primary);
        width: 48px;
    }

    .gallery-indicator-dot.active::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 0;
        background-color: var(--accent);
        animation: indicatorProgress 5.7s linear forwards;
    }

    @keyframes indicatorProgress {
        0% { width: 0; }
        100% { width: 100%; }
    }

    @media (max-width: 991.98px) {
        .gallery-slider-box {
            flex-direction: column-reverse;
            height: auto;
        }
        .gallery-info-panel {
            width: 100%;
            padding: 35px 25px;
            border-right: none;
            border-top: 1px solid #e2e8f0;
        }
        .gallery-photo-panel {
            width: 100%;
            height: 280px;
        }
        .gallery-info-slide {
            position: relative;
            left: 0;
            right: 0;
            opacity: 0;
            display: none;
        }
        .gallery-info-slide.active {
            display: block;
            opacity: 1;
        }
    }

    /* Iconic Social Connect Section */
    .social-connect-section {
        padding: 100px 0;
        background-color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .social-tag {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary); /* Luxury Forest Green */
        letter-spacing: 2px;
        display: block;
        margin-bottom: 15px;
    }

    .social-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 3rem;
        line-height: 1.15;
        color: var(--dark);
        margin-bottom: 24px;
    }

    .social-desc {
        font-size: 1.05rem;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 35px;
    }

    /* Circular Social Buttons */
    .social-icon-row {
        display: flex;
        gap: 12px;
    }

    .social-icon-btn {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
    }

    .social-icon-btn:hover {
        background-color: var(--primary);
        color: #ffffff;
        transform: scale(1.15) translateY(-3px);
        box-shadow: 0 10px 20px rgba(30, 61, 47, 0.15);
    }

    /* Right Overlapping Cards Wrapper */
    .social-stacked-cards {
        position: relative;
        display: flex;
        gap: 24px;
        padding: 20px;
    }

    .iconic-social-card {
        flex: 1;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 380px;
        position: relative;
        z-index: 1;
    }

    /* Rotating/floating effect */
    .card-instagram {
        transform: rotate(-1.8deg) translateY(10px);
        background-color: #fafbfc;
    }

    .card-twitter {
        transform: rotate(1.8deg) translateY(-10px);
        background-color: var(--primary); /* Full Luxury Green */
        color: #ffffff;
        border-color: var(--primary);
    }

    .social-stacked-cards:hover .iconic-social-card {
        transform: rotate(0deg) translateY(0);
        z-index: 2;
    }

    .card-instagram:hover {
        box-shadow: 0 25px 50px rgba(0,0,0,0.06);
        border-color: var(--primary);
    }

    .card-twitter:hover {
        box-shadow: 0 25px 50px rgba(30, 61, 47, 0.2);
    }

    /* Card Details */
    .card-head-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.8;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-head-label i {
        font-size: 1rem;
    }

    .card-twitter .card-head-label {
        color: var(--accent);
    }

    .card-instagram .card-head-label {
        color: var(--primary);
    }

    .card-content-statement {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.45rem;
        line-height: 1.4;
        margin: 25px 0;
    }

    .card-instagram .card-content-statement {
        color: var(--dark);
    }

    .card-instagram-img-wrapper {
        border-radius: 12px;
        overflow: hidden;
        margin: 15px 0;
        height: 160px;
        border: 1px solid #edf2f7;
    }

    .card-instagram-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .card-instagram:hover .card-instagram-img-wrapper img {
        transform: scale(1.06);
    }

    .card-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-top: auto;
    }

    .card-instagram .card-action-btn {
        color: var(--primary);
    }

    .card-instagram .card-action-btn:hover {
        color: var(--accent);
        transform: translateX(4px);
    }

    .card-twitter .card-action-btn {
        color: #ffffff;
        background-color: rgba(255, 255, 255, 0.15);
        padding: 10px 20px;
        border-radius: 30px;
        width: fit-content;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .card-twitter .card-action-btn:hover {
        background-color: #ffffff;
        color: var(--primary);
        transform: translateY(-2px);
    }

    @media (max-width: 991.98px) {
        .social-stacked-cards {
            flex-direction: column;
            gap: 30px;
            padding: 0;
        }
        .iconic-social-card {
            transform: none !important;
            min-height: auto;
        }
    }

    /* Program & E-Learning Hub Section */
    .hub-section {
        padding: 100px 0;
        background-color: #f8fafc;
        position: relative;
    }
    
    .hub-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 30px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }
    
    .hub-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    .hub-ill-wrapper {
        width: 100%;
        height: 140px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 12px;
        background-color: #e6fbf4;
        padding: 15px;
    }
    
    .hub-ill-img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
    }
    
    .hub-card:hover .hub-ill-img {
        transform: scale(1.05);
    }
    
    .hub-card-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.35rem;
        color: var(--dark);
        margin-bottom: 12px;
    }
    
    .hub-card-desc {
        font-size: 0.88rem;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 25px;
        flex-grow: 1;
    }
    
    .hub-card-btn {
        background-color: var(--primary);
        color: #ffffff;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        width: 100%;
        justify-content: center;
    }
    
    .hub-card-btn:hover {
        background-color: var(--accent);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }
    
    .hub-btn-outline {
        background-color: transparent;
        border: 2px solid var(--primary);
        color: var(--primary);
    }
    
    .hub-btn-outline:hover {
        background-color: var(--primary);
        color: #ffffff;
    }

    @media (max-width: 768px) {
        .hub-section {
            padding: 60px 0;
        }
        .hub-card {
            padding: 24px;
        }
        .hub-ill-wrapper {
            height: 150px;
        }
    }
</style>

<!-- Hero Section -->
<section class="home-hero">
    @forelse ($data->take(3) as $berita)
    <div class="hero-slide {{ $loop->first ? 'active' : '' }}">
        <img src="{{ asset('storage/' . $berita->gambar_berita) }}" class="hero-img-bg" alt="">
        <div class="hero-dark-overlay"></div>
        <div class="container hero-content-wrapper">
            <div class="row">
                <div class="col-lg-10">
                    <span class="hero-tagline">{{ $berita->kategori }}</span>
                    <h1 class="hero-headline">{{ $berita->localized_judul }}</h1>
                    <a href="{{ route('viewDetailPublikasi', $berita->slug) }}" class="btn-luxury-accent">
                        {{ __('Baca Selengkapnya') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="hero-slide active">
        <img src="{{ asset('img/about.jpg') }}" class="hero-img-bg" alt="">
        <div class="hero-dark-overlay"></div>
        <div class="container hero-content-wrapper">
            <div class="row">
                <div class="col-lg-10">
                    <span class="hero-tagline">Welcome</span>
                    <h1 class="hero-headline">{{ __('Membangun Peradaban Hijau Indonesia') }}</h1>
                    <a href="{{ route('viewTentangKami') }}" class="btn-luxury-accent">
                        {{ __('Mengenal Kami') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforelse

    <!-- Slide Navigation Arrows -->
    <button class="hero-prev-btn" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></button>
    <button class="hero-next-btn" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></button>
    
    <!-- Slide Dots Indicator -->
    <div class="hero-dots-container"></div>
</section>

<!-- About Section -->
<section class="py-5 my-5" id="tentang-kami">
    <div class="container py-4">
        <div class="row align-items-center gx-5">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <div class="about-collage-container">
                    <img src="{{ asset('img/about/about1.jpg') }}" class="collage-img-main" alt="IHI Portfolio 1">
                    <img src="{{ asset('img/about/about2.JPG') }}" class="collage-img-sub1" alt="IHI Portfolio 2">
                    <img src="{{ asset('img/about/about3.jpg') }}" class="collage-img-sub2" alt="IHI Portfolio 3">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="about-label">{{ __('Tentang Kami') }}</span>
                <h2 class="about-title">{{ __('Institut Hijau Indonesia') }}</h2>
                <p class="about-desc">{{ __('Institut Hijau Indonesia didirikan pada tahun 2008, lembaga ini sengaja dihadirkan untuk menguatkan narasi-narasi tentang keadilan sosial dan keadilan lingkungan hidup. Kemudian memfasilitasi lahirnya pemimpin-pemimpin hijau yang memiliki perspektif keadilan sosial dan ekologis di berbagai wilayah Indonesia.') }}</p>
                <p class="about-desc mb-4">{{ __('Di bawah Yayasan Peradaban Hijau Indonesia, IHI menjadi wadah edukasi dan advokasi menuju peradaban Indonesia yang lebih adil dan lestari.') }}</p>
                <a href="{{ route('viewTentangKami') }}" class="btn-luxury-accent">{{ __('Selengkapnya') }}</a>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="partners-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <h3 class="partners-title mb-0">{{ __('Kolaborasi bersama organisasi & komunitas untuk dampak yang nyata') }}</h3>
            </div>
            <div class="col-lg-7">
                <div class="logo-marquee-container">
                    <div class="logo-marquee-track">
                        <!-- First Set -->
                        @forelse ($partners as $partner)
                        <div class="partner-logo-item">
                            @if($partner->link)
                            <a href="{{ $partner->link }}" target="_blank">
                                <img src="{{ asset('storage/' . $partner->logo) }}" class="partner-logo-img" alt="{{ $partner->nama }}">
                            </a>
                            @else
                            <img src="{{ asset('storage/' . $partner->logo) }}" class="partner-logo-img" alt="{{ $partner->nama }}">
                            @endif
                        </div>
                        @empty
                        <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-GLI.png') }}" class="partner-logo-img" alt="GLI"></div>
                        <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-GYM.png') }}" class="partner-logo-img" alt="GYM"></div>
                        <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-Civic.png') }}" class="partner-logo-img" alt="Civic"></div>
                        <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-You Rings.png') }}" class="partner-logo-img" alt="YouRings"></div>
                        @endforelse
                        
                        <!-- Second Set for Infinite Loop Effect -->
                        @if($partners->isNotEmpty())
                            @foreach ($partners as $partner)
                            <div class="partner-logo-item">
                                @if($partner->link)
                                <a href="{{ $partner->link }}" target="_blank">
                                    <img src="{{ asset('storage/' . $partner->logo) }}" class="partner-logo-img" alt="{{ $partner->nama }}">
                                </a>
                                @else
                                <img src="{{ asset('storage/' . $partner->logo) }}" class="partner-logo-img" alt="{{ $partner->nama }}">
                                @endif
                            </div>
                            @endforeach
                        @else
                            <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-GLI.png') }}" class="partner-logo-img" alt="GLI"></div>
                            <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-GYM.png') }}" class="partner-logo-img" alt="GYM"></div>
                            <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-Civic.png') }}" class="partner-logo-img" alt="Civic"></div>
                            <div class="partner-logo-item"><img src="{{ asset('img/logo-program/Logo-You Rings.png') }}" class="partner-logo-img" alt="YouRings"></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
@php
    $programsListForSlider = [];
    if ($programs->isNotEmpty()) {
        foreach ($programs as $prog) {
            $programsListForSlider[] = [
                'nama' => $prog->localized_nama,
                'gambar' => asset('storage/' . $prog->gambar),
                'logo' => asset('storage/' . $prog->logo),
                'deskripsi' => $prog->localized_deskripsi,
                'link' => $prog->link
            ];
        }
    } else {
        // Fallback default programs
        $programsListForSlider = [
            [
                'nama' => __('Green Leadership Indonesia'),
                'gambar' => asset('img/about.jpg'),
                'logo' => asset('img/logo-program/Logo-GLI.png'),
                'deskripsi' => __('Edukasi kepemimpinan berorientasi pada keadilan sosial dan keadilan lingkungan hidup bagi generasi muda.'),
                'link' => route('viewGreenLeadership')
            ],
            [
                'nama' => __('Green Youth Movement'),
                'gambar' => asset('img/portfolio/ihi1.JPG'),
                'logo' => asset('img/logo-program/Logo-GYM.png'),
                'deskripsi' => __('Gerakan pemuda nasional berjejaring untuk menginisiasi aksi nyata kepedulian lingkungan hidup di daerah.'),
                'link' => '#'
            ],
            [
                'nama' => __('Green Public Interest Lawyer'),
                'gambar' => asset('img/portfolio/ihi2.JPG'),
                'logo' => asset('img/logo-program/Logo-Greenpil.png'),
                'deskripsi' => __('Pendidikan dan pembekalan hukum lingkungan bagi para advokat dan pembela hak-hak keadilan ekologis masyarakat.'),
                'link' => '#'
            ],
            [
                'nama' => __('Laboratorium Keadilan Sosial dan Ekologis'),
                'gambar' => asset('img/portfolio/ihi3.JPG'),
                'logo' => asset('img/logo-program/Logo-Ekososlab.png'),
                'deskripsi' => __('Kajian saintifik, pemetaan spasial konflik agraria, dan eksperimen restorasi lingkungan hidup.'),
                'link' => '#'
            ],
            [
                'nama' => __('Jurnal Peradaban Hijau'),
                'gambar' => asset('img/about.jpg'),
                'logo' => asset('img/logo-program/Logo-JPH.png'),
                'deskripsi' => __('Riset ilmiah, publikasi kajian kritis berkala tentang tata kelola SDA dan krisis iklim global.'),
                'link' => '#'
            ],
            [
                'nama' => __('Civic Education'),
                'gambar' => asset('img/portfolio/ihi1.JPG'),
                'logo' => asset('img/logo-program/Logo-Civic.png'),
                'deskripsi' => __('Pemberdayaan masyarakat sipil melalui kelas-kelas edukasi politik hijau dan kedaulatan komunitas lokal.'),
                'link' => route('viewCivicEducation')
            ]
        ];
    }
@endphp

<section class="program-showcase py-5" id="program-kami">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <span class="about-label">{{ __('Program Kami') }}</span>
            <h2 class="prog-header-title">{{ __('Kegiatan Institut Hijau Indonesia') }}</h2>
        </div>

        <!-- Big Banner Showcase -->
        <div class="program-slider-wrapper">
            @foreach($programsListForSlider as $index => $pSlide)
            <div class="program-slide {{ $index == 0 ? 'active' : '' }}" id="prog-slide-{{ $index }}">
                <img src="{{ $pSlide['gambar'] }}" class="program-slide-bg" alt="">
                <div class="program-slide-overlay"></div>
                <div class="program-slide-content">
                    <div class="program-slide-logo-wrapper">
                        <img src="{{ $pSlide['logo'] }}" class="program-slide-logo" alt="">
                    </div>
                    <h3 class="program-slide-title"
    style="color:#ffffff !important; font-weight:700; font-size:clamp(1.8rem,3vw,2.8rem); line-height:1.2; text-shadow:0 3px 12px rgba(0,0,0,.45); margin-bottom:1rem;">
    {{ $pSlide['nama'] }}
</h3>
                    <p class="program-slide-desc">{{ $pSlide['deskripsi'] }}</p>
                    <a href="{{ $pSlide['link'] }}" class="program-slide-btn">
                        {{ __('Lihat Selengkapnya') }} <i class="fas fa-arrow-right ms-2" style="font-size: 0.8rem;"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Horizontal Logo Navigation Tabs below -->
        <div class="program-nav-container">
            @foreach($programsListForSlider as $index => $pSlide)
            <div class="program-nav-tab {{ $index == 0 ? 'active' : '' }}" onclick="changeProgram({{ $index }})" title="{{ $pSlide['nama'] }}">
                <img src="{{ $pSlide['logo'] }}" alt="">
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelectorAll('.program-slide');
        const tabs = document.querySelectorAll('.program-nav-tab');
        let activeIndex = 0;
        let slideInterval;

        function showProgram(index) {
            slides.forEach((slide, idx) => {
                if (idx === index) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            tabs.forEach((tab, idx) => {
                if (idx === index) {
                    tab.classList.add('active');
                } else {
                    tab.classList.remove('active');
                }
            });

            activeIndex = index;
        }

        window.changeProgram = function(index) {
            clearInterval(slideInterval);
            showProgram(index);
            startAutoSlide();
        }

        function startAutoSlide() {
            slideInterval = setInterval(() => {
                let nextIndex = (activeIndex + 1) % slides.length;
                showProgram(nextIndex);
            }, 6000);
        }

        if (slides.length > 0) {
            startAutoSlide();
        }
    });
</script>

<!-- Program & E-Learning Hub Section -->
<section class="hub-section">
    <div class="container" data-aos="fade-up">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <span class="about-label">{{ __('Pusat Program & E-Learning') }}</span>
            <h2 class="prog-header-title">{{ __('Program Pendidikan & Pembelajaran Mandiri') }}</h2>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Card 1: Daftar Akun SSO -->
            <div class="col-lg col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                <div class="hub-card">
                    <div class="hub-ill-wrapper">
                        <img src="{{ asset('img/fitur/sso.svg') }}" class="hub-ill-img" alt="SSO Account">
                    </div>
                    <h4 class="hub-card-title">{{ __('Daftar Akun SSO') }}</h4>
                    <p class="hub-card-desc">{{ __('Buat akun SSO terintegrasi untuk mengakses semua layanan program pendidikan dan pembelajaran di Institut Hijau Indonesia.') }}</p>
                    <a href="https://program.instituthijauindonesia.or.id/register" class="hub-card-btn" target="_blank">
                        <i class="fas fa-user-plus"></i> {{ __('Daftar Akun') }}
                    </a>
                </div>
            </div>

            <!-- Card 2: Alumni -->
            <div class="col-lg col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                <div class="hub-card">
                    <div class="hub-ill-wrapper">
                        <img src="{{ asset('img/fitur/alumni.svg') }}" class="hub-ill-img" alt="Alumni Portal">
                    </div>
                    <h4 class="hub-card-title">{{ __('Portal Alumni') }}</h4>
                    <p class="hub-card-desc">{{ __('Terhubung dengan jaringan alumni pemimpin hijau dari berbagai angkatan dan wilayah di seluruh Indonesia.') }}</p>
                    <a href="https://alumni.instituthijauindonesia.or.id/" class="hub-card-btn hub-btn-outline" target="_blank">
                        <i class="fas fa-users"></i> {{ __('Alumni') }}
                    </a>
                </div>
            </div>

            <!-- Card 3: Sebaran & Statistik -->
            <div class="col-lg col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="300">
                <div class="hub-card">
                    <div class="hub-ill-wrapper">
                        <img src="{{ asset('img/fitur/data.svg') }}" class="hub-ill-img" alt="Statistics">
                    </div>
                    <h4 class="hub-card-title">{{ __('Sebaran & Statistik') }}</h4>
                    <p class="hub-card-desc">{{ __('Lihat persebaran wilayah dan data statistik peserta yang berpartisipasi dalam program gerakan ekologis kami.') }}</p>
                    <a href="https://program.instituthijauindonesia.or.id/public/program" class="hub-card-btn hub-btn-outline" target="_blank">
                        <i class="fas fa-chart-bar"></i> {{ __('Statistik') }}
                    </a>
                </div>
            </div>

            <!-- Card 4: Narasumber -->
            <div class="col-lg col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="400">
                <div class="hub-card">
                    <div class="hub-ill-wrapper">
                        <img src="{{ asset('img/fitur/nasrum.svg') }}" class="hub-ill-img" alt="Speakers">
                    </div>
                    <h4 class="hub-card-title">{{ __('Narasumber Program') }}</h4>
                    <p class="hub-card-desc">{{ __('Belajar langsung dari para ahli, aktivis lingkungan senior, akademisi, dan praktisi hukum lingkungan terpercaya.') }}</p>
                    <a href="https://e-learning.instituthijauindonesia.or.id/speakers" class="hub-card-btn hub-btn-outline" target="_blank">
                        <i class="fas fa-microphone"></i> {{ __('Narasumber') }}
                    </a>
                </div>
            </div>

            <!-- Card 5: E-Learning -->
            <div class="col-lg col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="500">
                <div class="hub-card">
                    <div class="hub-ill-wrapper">
                        <img src="{{ asset('img/fitur/lms.svg') }}" class="hub-ill-img" alt="E-Learning Portal">
                    </div>
                    <h4 class="hub-card-title">{{ __('E-Learning') }}</h4>
                    <p class="hub-card-desc">{{ __('Akses materi kelas, rekaman materi, modul bacaan, dan sertifikat kelulusan program belajar secara daring.') }}</p>
                    <a href="https://e-learning.instituthijauindonesia.or.id/" class="hub-card-btn hub-btn-outline" target="_blank">
                        <i class="fas fa-graduation-cap"></i> {{ __('E-Learning') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Updates Section -->
<section class="updates-section">
    <div class="container">
        <div class="row g-5">
            <!-- Info Column (Sticky Look) -->
            <div class="col-lg-4">
                <div class="pe-lg-4">
                    <span class="about-label">{{ __('Kabar & Artikel') }}</span>
                    <h2 class="about-title mb-4">{{ __('Terbitan Terbaru') }}</h2>
                    <p class="text-muted mb-5">{{ __('Temukan pembaruan kegiatan terbaru, ulasan riset ilmiah, dan publikasi isu-isu keadilan lingkungan hidup yang diadvokasi oleh Institut Hijau Indonesia.') }}</p>
                    <a href="{{ route('viewPublikasi') }}" class="btn-luxury-accent">{{ __('Lihat Semua Berita') }}</a>
                </div>
            </div>
            
            <!-- Cards Column on Accent Background block -->
            <div class="col-lg-8">
                <div class="updates-accent-bg">
                    <div class="row g-4">
                        @forelse ($data->take(2) as $berita)
                        <div class="col-md-6">
                            <div class="update-card-item">
                                @if($berita->gambar_berita)
                                <div class="update-img-container">
                                    <img src="{{ asset('storage/' . $berita->gambar_berita) }}" class="update-img" alt="">
                                </div>
                                @endif
                                <div class="update-card-body">
                                    <span class="update-tag">{{ $berita->kategori }}</span>
                                    <a href="{{ route('viewDetailPublikasi', $berita->slug) }}" class="update-card-title">{{ $berita->localized_judul }}</a>
                                    <p class="update-excerpt">{{ Str::limit($berita->localized_ringkasan, 90) }}</p>
                                    <div class="update-meta">
                                        <span><i class="far fa-user me-1"></i>{{ $berita->penulis }}</span>
                                        <span>{{ \Carbon\Carbon::parse($berita->tanggal_rilis)->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center text-muted py-4">
                            <p class="mb-0">{{ __('Belum ada publikasi terbaru.') }}</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Galeri Kegiatan Section -->
<section class="luxury-gallery-showcase" id="galeri-kegiatan" data-aos="fade-up">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <span class="about-label">{{ __('Galeri Foto') }}</span>
            <h2 class="prog-header-title">{{ __('Dokumentasi Kegiatan') }}</h2>
        </div>

        <div class="gallery-slider-box">
            <!-- Left Info Panel -->
            <div class="gallery-info-panel">
                @forelse($galleries as $index => $gal)
                <div class="gallery-info-slide {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}">
                    <span class="gallery-badge">{{ $gal->program->localized_nama ?? 'Official IHI' }}</span>
                    <h3 class="gallery-title">{{ $gal->title }}</h3>
                </div>
                @empty
                <div class="gallery-info-slide active" data-index="0">
                    <span class="gallery-badge">Official IHI</span>
                    <h3 class="gallery-title">{{ __('Dokumentasi Kegiatan Gerakan Hijau') }}</h3>
                </div>
                @endforelse

                <!-- Minimalist Line Indicators -->
                <div class="gallery-indicators mt-4">
                    @foreach($galleries as $index => $gal)
                    <span class="gallery-indicator-dot {{ $index === 0 ? 'active' : '' }}" onclick="gotoGallerySlide({{ $index }})" data-index="{{ $index }}"></span>
                    @endforeach
                </div>

                <!-- View All Gallery Button -->
                <div class="mt-4 pt-2">
                    <a href="{{ route('viewGaleri') }}" class="btn btn-outline-success px-4 py-2.5 fw-bold d-inline-flex align-items-center gap-2" style="border-radius: 8px; border-width: 2px; font-family: 'Jost', sans-serif; transition: all 0.3s ease;">
                        <span>{{ __('Lihat Semua Galeri') }}</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Right Photo Panel -->
            <div class="gallery-photo-panel">
                @forelse($galleries as $index => $gal)
                <div class="gallery-photo-slide {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}">
                    <img src="{{ Str::startsWith($gal->gambar, 'http') || Str::startsWith($gal->gambar, 'img') ? asset($gal->gambar) : asset('storage/' . $gal->gambar) }}" alt="{{ $gal->title }}">
                </div>
                @empty
                <div class="gallery-photo-slide active" data-index="0">
                    <img src="{{ asset('img/portfolio/gli1.JPG') }}" alt="Default">
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Social Connect Section -->
<section class="social-connect-section">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Info Panel -->
            <div class="col-lg-4 mb-5 mb-lg-0" data-aos="fade-right">
                <span class="social-tag">{{ __('Ikuti Gerakan') }}</span>
                <h2 class="social-title">{{ __('Mari Terhubung di Ruang Digital') }}</h2>
                <p class="social-desc">{{ __('Dapatkan pembaruan langsung, edukasi ekologis, dan suarakan keadilan lingkungan bersama komunitas kami di media sosial.') }}</p>
                <div class="social-icon-row">
                    <a href="https://www.instagram.com/instituthijauindonesia/" target="_blank" class="social-icon-btn"><i class="fab fa-instagram"></i></a>
                    <a href="https://x.com/instituthijau" target="_blank" class="social-icon-btn"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.facebook.com/instituthijauindonesia" target="_blank" class="social-icon-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.linkedin.com/in/institut-hijau-indonesia-b270743ab/" target="_blank" class="social-icon-btn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.youtube.com/@instituthijauindonesia/videos" target="_blank" class="social-icon-btn"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <!-- Right Overlapping/Stacked Cards Block -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="social-stacked-cards">
                    <!-- Instagram Iconic Card -->
                    <div class="iconic-social-card card-instagram">
                        <div class="card-head-label">
                            <i class="fab fa-instagram"></i>
                            <span>Instagram / @instituthijauindonesia</span>
                        </div>
                        <div class="card-instagram-img-wrapper">
                            <img src="{{ asset('img/portfolio/ihi1.JPG') }}" alt="Aktivitas IHI">
                        </div>
                        <div class="card-content-statement" style="font-size: 1.15rem; margin: 15px 0;">
                            {{ __('Edukasi publik & dokumentasi langsung gerakan pemuda penjaga kelestarian ekologi.') }}
                        </div>
                        <a href="https://www.instagram.com/instituthijauindonesia/" target="_blank" class="card-action-btn">
                            <span>{{ __('Kunjungi Instagram') }}</span> <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
 
                    <!-- Twitter Iconic Card (Forest Green Accent) -->
                    <div class="iconic-social-card card-twitter">
                        <div class="card-head-label">
                            <i class="fab fa-twitter"></i>
                            <span>X (Twitter) / @instituthijau</span>
                        </div>
                        <div class="card-content-statement">
                            {{ __('"Mendorong lahirnya pemimpin-pemimpin hijau baru untuk kelestarian bumi dan keadilan ekologis."') }}
                        </div>
                        <a href="https://x.com/instituthijau" target="_blank" class="card-action-btn">
                            <span>{{ __('Ikuti Diskusi') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const infoSlides = document.querySelectorAll('.gallery-info-slide');
        const photoSlides = document.querySelectorAll('.gallery-photo-slide');
        const dots = document.querySelectorAll('.gallery-indicator-dot');
        let currentGalIndex = 0;
        let galleryTimer;

        function showGallerySlide(index) {
            infoSlides.forEach((slide, idx) => {
                if (idx === index) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            photoSlides.forEach((slide, idx) => {
                if (idx === index) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            dots.forEach((dot, idx) => {
                if (idx === index) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });

            currentGalIndex = index;
        }

        window.gotoGallerySlide = function(index) {
            clearInterval(galleryTimer);
            showGallerySlide(index);
            startGalleryTimer();
        }

        function startGalleryTimer() {
            galleryTimer = setInterval(() => {
                if (infoSlides.length > 0) {
                    let nextIndex = (currentGalIndex + 1) % infoSlides.length;
                    showGallerySlide(nextIndex);
                }
            }, 6000);
        }

        if (infoSlides.length > 0) {
            startGalleryTimer();
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const heroSlides = document.querySelectorAll('.home-hero .hero-slide');
        const dotsContainer = document.querySelector('.hero-dots-container');
        let heroIndex = 0;
        let slideTimer;

        function updateSlides() {
            heroSlides.forEach((slide, idx) => {
                if (idx === heroIndex) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            const dots = document.querySelectorAll('.hero-dot');
            dots.forEach((dot, idx) => {
                if (idx === heroIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }

        window.nextSlide = function() {
            resetTimer();
            heroIndex = (heroIndex + 1) % heroSlides.length;
            updateSlides();
        };

        window.prevSlide = function() {
            resetTimer();
            heroIndex = (heroIndex - 1 + heroSlides.length) % heroSlides.length;
            updateSlides();
        };

        window.gotoSlide = function(idx) {
            resetTimer();
            heroIndex = idx;
            updateSlides();
        };

        function startTimer() {
            slideTimer = setInterval(() => {
                heroIndex = (heroIndex + 1) % heroSlides.length;
                updateSlides();
            }, 6000);
        }

        function resetTimer() {
            clearInterval(slideTimer);
            startTimer();
        }

        if (heroSlides.length > 0) {
            if (dotsContainer) {
                dotsContainer.innerHTML = '';
                heroSlides.forEach((_, idx) => {
                    const dot = document.createElement('span');
                    dot.className = `hero-dot ${idx === 0 ? 'active' : ''}`;
                    dot.onclick = () => gotoSlide(idx);
                    dotsContainer.appendChild(dot);
                });
            }
            startTimer();
        }
    });
</script>
@endsection