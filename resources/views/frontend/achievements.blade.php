@extends('layouts.app')

@section('meta_title', __('Pencapaian & Kelulusan Siswa | LPK Kiseki Indonesia'))
@section('meta_description', __('Rekam jejak prestasi, kelulusan ujian JLPT/JFT-Basic, dan kelulusan wawancara kerja Jepang siswa LPK Kiseki Indonesia.'))

@section('content')
<div class="page-header" style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('{{ asset('images/Chourei.jpg') }}');">
    <h1>{{ __('Pencapaian') }}</h1>
</div>

<section>
    <h2 class="section-title">{{ __('Prestasi & Rekam Jejak') }}</h2>
    @if(count($achievements) > 0)
    <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(310px, 380px)); justify-content: center; max-width: 1240px; margin: 0 auto;">
        @foreach($achievements as $index => $achievement)
        @php
            $title = app()->getLocale() == 'ja' && $achievement->title_ja ? $achievement->title_ja : $achievement->title;
            $desc = app()->getLocale() == 'ja' && $achievement->description_ja ? $achievement->description_ja : $achievement->description;
            $allImgs = array_map(function($path) {
                return asset('storage/' . $path);
            }, $achievement->all_images);
            $imageSrc = count($allImgs) > 0 ? $allImgs[0] : '';
            // Escape quotes for javascript
            $jsTitle = htmlspecialchars($title, ENT_QUOTES);
            $jsDesc = preg_replace("/\r|\n/", "<br>", htmlspecialchars($desc, ENT_QUOTES));
        @endphp
        <div class="card @if($achievement->created_at && $achievement->created_at->diffInDays(now()) <= 7) new-item-glow @endif" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}" onclick="openLightbox('{{ $imageSrc }}', '{{ $jsTitle }}', '{{ $jsDesc }}', {{ json_encode($allImgs) }})" style="cursor: pointer; display: flex; flex-direction: column;">
            @if(count($allImgs) > 0)
            <div style="position: relative; width: 100%; height: 200px; overflow: hidden; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                <img src="{{ $imageSrc }}" alt="{{ $title }}" style="width: 100%; height: 100%; object-fit: cover;">
                @if(count($allImgs) > 1)
                <span style="position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.7); color: #fff; font-size: 0.75rem; font-weight: 600; padding: 3px 8px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;">
                    <i class="fas fa-images"></i> {{ count($allImgs) }} {{ __('Foto') }}
                </span>
                @endif
            </div>
            @endif
            <div class="card-body" style="flex: 1; display: flex; flex-direction: column;">
                <h3 class="card-title">
                    {{ $title }}
                    @if($achievement->created_at && $achievement->created_at->diffInDays(now()) <= 7)
                        <span class="new-badge-public">BARU</span>
                    @endif
                </h3>
                @if($achievement->year)
                <span class="card-date">{{ $achievement->year }}</span>
                @endif
                <p class="card-text" style="flex: 1;">{{ Str::limit($desc, 120) }}</p>
                @if(strlen($desc) > 120)
                <span style="color: var(--primary-color); font-weight: 500; font-size: 0.9rem; margin-top: 0.5rem; display: inline-block;">Show more &raquo;</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="text-align: center; color: var(--text-muted); font-size: 1.2rem;">{{ __('Belum ada data pencapaian saat ini.') }}</p>
    @endif
</section>
@endsection


