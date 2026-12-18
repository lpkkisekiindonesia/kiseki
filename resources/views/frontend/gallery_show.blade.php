@extends('layouts.app')

@section('title', (app()->getLocale() == 'ja' && $gallery->title_ja ? $gallery->title_ja : $gallery->title) . ' - Galeri')

@section('content')
<div class="page-header" style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('{{ $gallery->image_path ? asset('storage/' . $gallery->image_path) : 'https://images.unsplash.com/photo-1511556820780-d912e42b4980?q=80&w=2070&auto=format&fit=crop' }}'); background-position: center; background-size: cover;">
    <h1>{{ app()->getLocale() == 'ja' && $gallery->title_ja ? $gallery->title_ja : ($gallery->title ?? __('Detail Galeri')) }}</h1>
</div>

<section style="max-width: 1200px; margin: 0 auto; padding: 4rem 1rem;">
    <div style="background: white; border-radius: 15px; padding: 3rem; box-shadow: var(--shadow); margin-bottom: 3rem;" data-aos="fade-up">
        
        <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; align-items: center;">
            <span style="background: var(--accent-color); color: white; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.9rem; font-weight: bold;">
                <i class="far fa-calendar-alt" style="margin-right: 0.5rem;"></i>
                {{ $gallery->date ? date('d F Y', strtotime($gallery->date)) : $gallery->created_at->format('d F Y') }}
            </span>
            <span style="color: var(--text-muted); font-size: 0.9rem;">
                <i class="far fa-images" style="margin-right: 0.5rem;"></i>
                {{ is_array($gallery->images) ? count($gallery->images) : ($gallery->image_path ? 1 : 0) }} {{ __('Media') }}
            </span>
        </div>

        <h2 style="font-size: 2rem; color: var(--dark-bg); margin-bottom: 1.5rem;">
            {{ app()->getLocale() == 'ja' && $gallery->title_ja ? $gallery->title_ja : ($gallery->title ?? __('Dokumentasi Kegiatan')) }}
        </h2>

        @php
            $desc = app()->getLocale() == 'ja' && $gallery->description_ja ? $gallery->description_ja : $gallery->description;
        @endphp
        
        @if($desc)
            <div style="font-size: 1.1rem; line-height: 1.8; color: var(--text-main); margin-bottom: 3rem; border-left: 4px solid var(--accent-color); padding-left: 1.5rem;">
                {!! nl2br(e($desc)) !!}
            </div>
        @endif

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            @php
                $mediaItems = is_array($gallery->images) && count($gallery->images) > 0
                    ? array_values($gallery->images)
                    : ($gallery->image_path ? [$gallery->image_path] : []);

                // Jika item pertama menunjuk ke file lama yang sudah diganti/terhapus, gunakan image_path terbaru
                if (
                    count($mediaItems) > 0 &&
                    $gallery->image_path &&
                    $mediaItems[0] !== $gallery->image_path &&
                    !\Illuminate\Support\Facades\Storage::disk('public')->exists($mediaItems[0]) &&
                    \Illuminate\Support\Facades\Storage::disk('public')->exists($gallery->image_path)
                ) {
                    $mediaItems[0] = $gallery->image_path;
                }
            @endphp
            
            @foreach($mediaItems as $media)
                @php
                    $extension = strtolower(pathinfo($media, PATHINFO_EXTENSION));
                    $isVideo = in_array($extension, ['mp4', 'mov', 'avi']);
                @endphp
                
                <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: #000;">
                    @if($isVideo)
                        <video src="{{ asset('storage/' . $media) }}" style="width: 100%; height: 250px; object-fit: contain; display: block;" controls></video>
                    @else
                        <img src="{{ asset('storage/' . $media) }}" style="width: 100%; height: 250px; object-fit: cover; display: block; cursor: pointer; transition: 0.3s;" onmouseover="this.style.opacity=0.8;" onmouseout="this.style.opacity=1;" onclick="openLightbox(this.src)">
                    @endif
                </div>
            @endforeach
        </div>

        <div style="margin-top: 4rem; text-align: center;">
            <a href="{{ route('gallery') }}" class="btn" style="background: var(--primary-color);">
                <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> {{ __('Kembali ke Galeri') }}
            </a>
        </div>
    </div>
</section>
@endsection


