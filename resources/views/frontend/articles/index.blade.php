@extends('layouts.app')

@section('meta_title', __('Berita & Artikel | LPK Kiseki Indonesia'))
@section('meta_description', __('Kabar terbaru, artikel edukasi bahasa Jepang, info beasiswa, dan pengumuman resmi dari LPK Kiseki Indonesia Bandung.'))

@section('content')
<div class="page-header" style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop');">
    <h1>{{ __('Berita & Artikel') }}</h1>
</div>

<section style="background-color: var(--light-bg);">
    <style>
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 380px));
            justify-content: center;
            gap: 2rem;
            max-width: 1240px;
            margin: 0 auto;
        }
        .articles-grid .card {
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        .articles-grid .card-body {
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .articles-grid .article-thumb {
            width: 100%;
            aspect-ratio: 16 / 10;
            height: auto;
            object-fit: cover;
            display: block;
        }
        @media (max-width: 768px) {
            .articles-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }
    </style>

    <h2 class="section-title" data-aos="fade-up">{{ __('Kabar Terbaru dari Kiseki') }}</h2>
    
    @if($articles->count() > 0)
    <div class="articles-grid">
        @foreach($articles as $index => $article)
        <div class="card @if($article->created_at && $article->created_at->diffInDays(now()) <= 7) new-item-glow @endif" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
            @if($article->image_path)
                <a href="{{ route('articles.show', $article->slug) }}" style="display: block; overflow: hidden;">
                    <img src="{{ asset('storage/' . $article->image_path) }}" loading="lazy" alt="{{ $article->title }}" class="card-img article-thumb">
                </a>
            @else
                <div style="aspect-ratio: 16 / 10; background-color: var(--dark-bg); display:flex; align-items:center; justify-content:center;">
                    <span style="color: var(--accent-color); font-size: 3rem;">&#128240;</span>
                </div>
            @endif
            <div class="card-body">
                <span class="card-date" style="margin-top: 0; margin-bottom: 0.5rem; display: block;">{{ $article->created_at->format('d M Y') }}</span>
                <a href="{{ route('articles.show', $article->slug) }}">
                    <h3 class="card-title" style="font-size: 1.2rem; line-height: 1.45; margin-bottom: 0.85rem;">
                        {{ app()->getLocale() == 'ja' && $article->title_ja ? $article->title_ja : $article->title }}
                        @if($article->created_at && $article->created_at->diffInDays(now()) <= 7)
                            <span class="new-badge-public">BARU</span>
                        @endif
                    </h3>
                </a>
                <p class="card-text" style="flex: 1;">{{ Str::limit(strip_tags(app()->getLocale() == 'ja' && $article->content_ja ? $article->content_ja : $article->content), 110) }}</p>
                <a href="{{ route('articles.show', $article->slug) }}" style="display: inline-block; margin-top: 1.15rem; font-weight: bold; color: var(--accent-color);">{{ __('Baca Selengkapnya') }} &rarr;</a>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Custom pagination (simplified) -->
    <div style="text-align: center; margin-top: 3.5rem;">
        {{ $articles->links('pagination::simple-default') }}
    </div>
    
    @else
    <p style="text-align: center; color: var(--text-muted); font-size: 1.2rem;">{{ __('Belum ada berita atau artikel saat ini.') }}</p>
    @endif
</section>
@endsection

