@extends('layout.master')
@section('title', 'Publikasi | IHI')
@section('content')

<style>
    .article-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 120px 20px 60px 20px;
    }
    
    .category-badge {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary);
        letter-spacing: 1.5px;
        display: inline-block;
        margin-bottom: 15px;
    }
    
    .article-title {
        font-family: 'Jost', sans-serif;
        font-weight: 800;
        font-size: 2.5rem;
        line-height: 1.25;
        color: var(--dark);
        margin-bottom: 20px;
        letter-spacing: -0.5px;
    }
    
    .article-meta {
        font-size: 0.95rem;
        color: #718096;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 25px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 20px;
    }
    
    .article-meta a {
        color: #718096;
        text-decoration: none;
    }
    
    .share-container {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 40px;
    }
    
    .share-label {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #718096;
        letter-spacing: 0.5px;
    }
    
    .share-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.95rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }
    
    .share-btn:hover {
        transform: translateY(-3px);
        color: #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }
    
    .share-fb { background-color: #3b5998; }
    .share-tw { background-color: #1da1f2; }
    .share-wa { background-color: #25d366; }
    .share-copy { background-color: #4a5568; }
    
    .featured-image-container {
        margin-bottom: 40px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .featured-image {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
    }
    
    .article-body {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #2d3748;
    }
    
    .article-body p {
        margin-bottom: 1.8rem;
        text-align: justify;
    }
    
    .article-body h2, .article-body h3, .article-body h4 {
        color: var(--dark);
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-family: 'Jost', sans-serif;
    }
    
    .article-body blockquote {
        border-left: 4px solid var(--primary);
        padding-left: 20px;
        margin: 30px 0;
        font-style: italic;
        color: #4a5568;
        background-color: #f7fafc;
        padding: 20px;
        border-radius: 0 8px 8px 0;
    }
    
    .article-body ul, .article-body ol {
        margin-bottom: 1.8rem;
        padding-left: 25px;
    }
    
    .article-body li {
        margin-bottom: 0.5rem;
    }
    
    .sidebar-title {
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 1.25rem;
        color: var(--dark);
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid var(--primary);
        padding-bottom: 10px;
        margin-bottom: 25px;
    }
    
    .recent-post-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        transition: transform 0.2s ease;
        text-decoration: none;
    }
    
    .recent-post-item:hover {
        transform: translateX(5px);
        text-decoration: none;
    }
    
    .recent-post-img {
        width: 80px;
        height: 80px;
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .recent-post-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .recent-post-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--dark);
        line-height: 1.4;
        margin-bottom: 5px;
        /* Line clamp to 2 lines */
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .recent-post-date {
        font-size: 0.8rem;
        color: #a0aec0;
    }
</style>

<div class="container article-container">
    <div class="row g-5">
        <!-- Main Content -->
        <div class="col-lg-8">
            <article>
                <div class="category-badge">{{ $berita->kategori }}</div>
                <h1 class="article-title">{{ $berita->judul }}</h1>
                
                <div class="article-meta">
                    <span><i class="far fa-user text-primary me-2"></i>{{ $berita->penulis }}</span>
                    <span><i class="far fa-calendar-alt text-primary me-2"></i>{{ \Carbon\Carbon::parse($berita->tanggal_rilis)->translatedFormat('d F Y') }}</span>
                    @if($berita->is_local)
                    <span><i class="far fa-eye text-primary me-2"></i>{{ number_format($berita->views) }} Kali Dilihat</span>
                    @endif
                </div>
                
                <div class="share-container">
                    <span class="share-label me-2">Bagikan:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="share-btn share-fb" title="Bagikan ke Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($berita->judul) }}" target="_blank" class="share-btn share-tw" title="Bagikan ke Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' - ' . request()->url()) }}" target="_blank" class="share-btn share-wa" title="Bagikan ke WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <button onclick="copyToClipboard()" class="share-btn share-copy" title="Salin Tautan">
                        <i class="fas fa-link"></i>
                    </button>
                    <span id="copy-success" class="text-success ms-2 fs-12 fw-bold" style="display: none;"><i class="fas fa-check me-1"></i> Tautan disalin!</span>
                </div>
                
                @if($berita->gambar_berita)
                <div class="featured-image-container">
                    @if($berita->is_local)
                    <img class="featured-image" src="{{ asset('storage/' . $berita->gambar_berita) }}" alt="{{ $berita->judul }}">
                    @else
                    <img class="featured-image" src="{{ $berita->gambar_berita }}" alt="{{ $berita->judul }}">
                    @endif
                </div>
                @endif
                
                <div class="article-body">
                    @if($berita->is_local)
                    {!! htmlspecialchars_decode($berita->isi_berita) !!}
                    @else
                    {!! $berita->isi_berita !!}
                    @endif
                </div>
            </article>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="mb-5">
                <h4 class="sidebar-title">Recent Posts</h4>
                @foreach ($dataBerita as $db)
                <a href="{{ route('viewDetailPublikasi', ['slug' => $db->slug]) }}" class="recent-post-item">
                    <img class="recent-post-img" src="{{ asset('storage/' . $db->gambar_berita) }}" alt="">
                    <div class="recent-post-info">
                        <span class="recent-post-title">{{ $db->localized_judul }}</span>
                        <span class="recent-post-date">{{ \Carbon\Carbon::parse($db->tanggal_rilis)->translatedFormat('d M Y') }}</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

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

@endsection