@extends('layouts.app')

@section('meta_title', __('Galeri Kegiatan | LPK Kiseki Indonesia'))
@section('meta_description', __('Dokumentasi foto dan video kegiatan pelatihan bahasa Jepang, pembinaan fisik & mental (FMD), wawancara, dan keberangkatan siswa LPK Kiseki Indonesia.'))

@section('content')
<div class="page-header" style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('https://images.unsplash.com/photo-1511556820780-d912e42b4980?q=80&w=2070&auto=format&fit=crop');">
    <h1>{{ __('Galeri Event') }}</h1>
</div>

<section>
    <h2 class="section-title" data-aos="fade-up">{{ __('Dokumentasi Kegiatan Kiseki') }}</h2>
    @if(count($galleries) > 0)
    <div class="grid-gallery">
        @foreach($galleries as $index => $gallery)
        <div class="card @if($gallery->created_at && $gallery->created_at->diffInDays(now()) <= 7) new-item-glow @endif" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
            <a href="{{ route('gallery.show', $gallery->id) }}" style="display: block; position: relative; overflow: hidden; border-radius: 12px 12px 0 0;">
                @php
                    $extension = strtolower(pathinfo($gallery->image_path, PATHINFO_EXTENSION));
                    $isVideo = in_array($extension, ['mp4', 'mov', 'avi']);
                @endphp
                @if($isVideo)
                    <video src="{{ asset('storage/' . $gallery->image_path) }}" class="card-img" style="object-fit: cover; width: 100%; height: 250px; background-color: #000;" muted></video>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.5); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-play"></i>
                    </div>
                @else
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ app()->getLocale() == 'ja' && $gallery->title_ja ? $gallery->title_ja : $gallery->title }}" class="card-img" style="object-fit: cover; width: 100%; height: 250px; transition: transform 0.3s;">
                @endif
                <div style="position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.6); color: white; padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">
                    <i class="far fa-images"></i> {{ is_array($gallery->images) ? count($gallery->images) : 1 }}
                </div>
            </a>
            <div class="card-body">
                <h3 class="card-title" style="margin-bottom: 0.5rem; font-size: 1.3rem;">
                    {{ (app()->getLocale() == 'ja' && $gallery->title_ja ? $gallery->title_ja : $gallery->title) ?? __('Kegiatan LPK') }}
                    @if($gallery->created_at && $gallery->created_at->diffInDays(now()) <= 7)
                        <span class="new-badge-public">BARU</span>
                    @endif
                </h3>
                <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="far fa-calendar-alt"></i>
                    <span>{{ $gallery->date ? date('d M Y', strtotime($gallery->date)) : $gallery->created_at->format('d M Y') }}</span>
                </div>
                
                <a href="{{ route('gallery.show', $gallery->id) }}" style="display: flex; justify-content: space-between; align-items: center; color: var(--primary-color); font-weight: 600; text-decoration: none; border-top: 1px solid #eee; padding-top: 1rem;">
                    {{ __('View Gallery') }}
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="text-align: center; color: var(--text-muted); font-size: 1.2rem;">{{ __('Belum ada foto kegiatan saat ini.') }}</p>
    @endif
</section>
@endsection


