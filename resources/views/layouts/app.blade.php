<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1d2b2a">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('meta_title', 'LPK Kiseki Indonesia | Pelatihan Bahasa & Kerja di Jepang')</title>
    <meta name="description"
        content="@yield('meta_description', 'LPK Kiseki Indonesia adalah Lembaga Pelatihan Kerja (LPK) Bahasa Jepang resmi di Bandung untuk program Sekolah Bahasa, Magang (Ikuseishuro), Tokutei Ginou (SSW), dan Engineering di Jepang.')">
    <meta name="keywords"
        content="@yield('meta_keywords', 'LPK Jepang, LPK Kiseki Indonesia, LPK Bandung, Magang Jepang, Tokutei Ginou, SSW Jepang, Sekolah Bahasa Jepang, Visa Engineer Jepang, Kursus Bahasa Jepang')">
    <meta name="google-site-verification" content="jHICuUBkIvjGLGvKkd-6mx3IQ6RvL8Xd_IobeEU31bQ" />
    <link rel="canonical" href="{{ url()->current() }}" />

    <!-- Open Graph Tags (For WhatsApp, Facebook, etc) -->
    <meta property="og:title"
        content="@yield('meta_title', 'LPK Kiseki Indonesia | Pelatihan Bahasa & Kerja di Jepang')">
    <meta property="og:description"
        content="@yield('meta_description', 'LPK Kiseki Indonesia - Lembaga Pelatihan Kerja Bahasa Jepang Profesional di Bandung. Wujudkan mimpimu belajar, magang, dan bekerja di Jepang.')">
    <meta property="og:image" content="@yield('meta_image', asset('images/Homepage.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LPK Kiseki Indonesia">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title"
        content="@yield('meta_title', 'LPK Kiseki Indonesia | Pelatihan Bahasa & Kerja di Jepang')">
    <meta name="twitter:description"
        content="@yield('meta_description', 'LPK Kiseki Indonesia - Lembaga Pelatihan Kerja Bahasa Jepang Profesional di Bandung.')">
    <meta name="twitter:image" content="@yield('meta_image', asset('images/Homepage.jpg'))">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
    <link rel="shortcut icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @php
        $cssPath = public_path('css/style.css');
        $cssVer = file_exists($cssPath) ? filemtime($cssPath) : '20261208';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ $cssVer }}">
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Structured Data (JSON-LD SEO) -->
    @php
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => 'LPK Kiseki Indonesia',
            'alternateName' => 'Yayasan & LPK Kiseki Indonesia',
            'url' => url('/'),
            'logo' => asset('images/logo.jpeg'),
            'image' => asset('images/Homepage.jpg'),
            'description' => 'Lembaga Pelatihan Kerja (LPK) Bahasa Jepang resmi di Bandung yang menyelenggarakan program Sekolah Bahasa di Shizuoka & Osaka, Magang (Ikuseishuro), Tokutei Ginou (SSW), dan Engineering di Jepang.',
            'email' => 'japan.edu.kiseki@gmail.com',
            'telephone' => '+62-823-1167-7114',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Terusan Tubagus Ismail Raya No.1, Sekeloa, Kecamatan Coblong',
                'addressLocality' => 'Kota Bandung',
                'addressRegion' => 'Jawa Barat',
                'postalCode' => '40132',
                'addressCountry' => 'ID',
            ],
            'sameAs' => [
                'https://www.instagram.com/kisein1',
            ],
        ];
    @endphp
    <script
        type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('head_scripts')
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo LPK Kiseki"
                style="height: 45px; width: 45px; border-radius: 50%; object-fit: cover;">
            LPK KISEKI <span>INDONESIA</span>
        </a>
        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'active' : '' }}">{{ __('Home') }}</a></li>

            <li class="dropdown">
                <a href="#"
                    class="{{ request()->routeIs('about') || request()->routeIs('staff') || request()->routeIs('achievements') ? 'active' : '' }}"
                    onclick="event.preventDefault()">{{ __('Profil Kami') }} &nbsp;<i class="fas fa-chevron-down"
                        style="font-size: 0.7rem;"></i></a>
                <div class="dropdown-content">
                    <a href="{{ route('about') }}">{{ __('Tentang Kami') }}</a>
                    <a href="{{ route('staff') }}">{{ __('Staff') }}</a>
                    <a href="{{ route('achievements') }}">{{ __('Pencapaian') }}</a>
                </div>
            </li>

            <li><a href="{{ route('programs') }}"
                    class="{{ request()->routeIs('programs') ? 'active' : '' }}">{{ __('Program') }}</a></li>

            <li class="dropdown">
                <a href="#"
                    class="{{ request()->routeIs('articles.*') || request()->routeIs('gallery') ? 'active' : '' }}"
                    onclick="event.preventDefault()">{{ __('Informasi') }} &nbsp;<i class="fas fa-chevron-down"
                        style="font-size: 0.7rem;"></i></a>
                <div class="dropdown-content">
                    <a href="{{ route('articles.index') }}">{{ __('Berita') }}</a>
                    <a href="{{ route('gallery') }}">{{ __('Galeri Event') }}</a>
                    <a href="{{ route('loker') }}">{{ __('Info Loker') }}</a>
                </div>
            </li>
            <li><a href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('Kontak') }}</a></li>
            <li><a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}"
                    style="color: var(--accent-color); font-weight: bold;">{{ __('Pendaftaran') }}</a></li>
            <li class="lang-switcher">
                <a href="{{ route('lang.switch', 'id') }}" title="Bahasa Indonesia">
                    <img src="https://flagcdn.com/w40/id.png" width="24" alt="Indonesia">
                </a>
                <a href="{{ route('lang.switch', 'ja') }}" title="日本語">
                    <img src="https://flagcdn.com/w40/jp.png" width="24" alt="Japan">
                </a>
            </li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="footer-content">
            <div>
                <h3>LPK KISEKI INDONESIA</h3>
                <p>{{ __('Membuka jalan masa depan cerah Anda di Jepang melalui pelatihan bahasa dan keterampilan profesional.') }}
                </p>
            </div>
            <div>
                <h3>{{ __('Tautan Singkat') }}</h3>
                <p><a href="{{ route('about') }}">{{ __('Tentang Kami') }}</a></p>
                <p><a href="{{ route('programs') }}">{{ __('Program Pelatihan') }}</a></p>
                <p><a href="{{ route('gallery') }}">{{ __('Galeri') }}</a></p>
                <p><a href="{{ route('staff') }}">{{ __('Staff') }}</a></p>
                <p><a href="{{ route('loker') }}">{{ __('Info Loker') }}</a></p>
                <p><a href="{{ route('register') }}">{{ __('Pendaftaran') }}</a></p>
            </div>
            <div>
                <h3>{{ __('Kontak Kami') }}</h3>
                <p>{{ __('Email') }}: <a href="mailto:japan.edu.kiseki@gmail.com">japan.edu.kiseki@gmail.com</a></p>
                <p>{{ __('Telepon') }}:
                    <a href="https://wa.me/6282311677114" target="_blank">+62 823 1167 7114 (Indonesia)</a> /
                    <a href="https://wa.me/6281321149892" target="_blank">+62 813-2114-9892 (Jepang)</a>
                </p>
                <p>{{ __('Alamat') }}: Jl. Terusan Tubagus Ismail Raya No.1, Sekeloa, Kecamatan Coblong, Kota Bandung,
                    Jawa Barat 40132
                </p>
                <p style="margin-top: 1rem;">
                    <a href="https://www.instagram.com/kisein1" target="_blank"
                        style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; color: inherit; transition: color 0.3s;"
                        onmouseover="this.style.color='#E1306C'" onmouseout="this.style.color='inherit'">
                        <i class="fab fa-instagram" style="font-size: 1.5rem;"></i> {{ __('@kisein1') }}
                    </a>
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} LPK KISEKI INDONESIA. {{ __('All rights reserved.') }}
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightbox"
        style="display:none; position:fixed; z-index:9999; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.92); align-items:center; justify-content:center;"
        onclick="closeLightbox(event)">
        <span
            style="position:absolute; top:20px; right:40px; color:white; font-size:40px; font-weight:bold; cursor:pointer; line-height: 1; z-index: 10001;"
            onclick="document.getElementById('lightbox').style.display='none'">&times;</span>
        <div id="lightbox-content"
            style="max-width: 850px; width: 92%; max-height: 90vh; overflow-y: auto; background: transparent; border-radius: 12px; padding: 0; text-align: center; cursor: default; position: relative;"
            onclick="event.stopPropagation()">

            <div id="lightbox-media-wrapper" style="position: relative; display: inline-block; max-width: 100%;">
                <img id="lightbox-img" src=""
                    style="max-width:100%; max-height:60vh; border-radius:10px; box-shadow:0 5px 25px rgba(0,0,0,0.5); display:none; margin: 0 auto; object-fit: contain;">

                <button type="button" id="lightbox-prev" onclick="lightboxNav(-1)"
                    style="display: none; position: absolute; left: 10px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.65); color: white; border: none; width: 44px; height: 44px; border-radius: 50%; font-size: 1.3rem; cursor: pointer; align-items: center; justify-content: center; z-index: 10;">
                    &#10094;
                </button>
                <button type="button" id="lightbox-next" onclick="lightboxNav(1)"
                    style="display: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.65); color: white; border: none; width: 44px; height: 44px; border-radius: 50%; font-size: 1.3rem; cursor: pointer; align-items: center; justify-content: center; z-index: 10;">
                    &#10095;
                </button>

                <div id="lightbox-counter"
                    style="display: none; position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                    1 / 1
                </div>
            </div>

            <!-- Thumbnails strip when multiple images -->
            <div id="lightbox-thumbs"
                style="display: none; gap: 8px; justify-content: center; margin-top: 10px; flex-wrap: wrap; padding: 0 10px;">
            </div>

            <div id="lightbox-text-wrapper" style="padding: 0 1rem;">
                <h3 id="lightbox-title"
                    style="margin-top: 1rem; margin-bottom: 0.5rem; color: var(--dark-bg); font-size: 1.5rem; display: none;">
                </h3>
                <p id="lightbox-desc"
                    style="color: #444; font-size: 1rem; line-height: 1.6; text-align: left; display: none;"></p>
            </div>
        </div>
    </div>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6282311677114" target="_blank" class="floating-wa"
        title="{{ __('Hubungi kami via WhatsApp') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="35" height="35" fill="currentColor">
            <path
                d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
        </svg>
    </a>

    <script>
        let lightboxImages = [];
        let lightboxCurrentIndex = 0;

        function openLightbox(src, title = '', desc = '', allImages = []) {
            const img = document.getElementById('lightbox-img');
            const titleEl = document.getElementById('lightbox-title');
            const descEl = document.getElementById('lightbox-desc');
            const contentDiv = document.getElementById('lightbox-content');

            // Determine image list
            if (Array.isArray(allImages) && allImages.length > 0) {
                lightboxImages = allImages;
            } else if (Array.isArray(src)) {
                lightboxImages = src;
            } else if (src) {
                lightboxImages = [src];
            } else {
                lightboxImages = [];
            }

            lightboxCurrentIndex = 0;
            if (typeof src === 'string' && lightboxImages.includes(src)) {
                lightboxCurrentIndex = lightboxImages.indexOf(src);
            }

            updateLightboxDisplay();

            if (title || desc) {
                contentDiv.style.background = 'white';
                contentDiv.style.padding = '1.5rem 1rem';
                img.style.boxShadow = 'none';
            } else {
                contentDiv.style.background = 'transparent';
                contentDiv.style.padding = '0';
                img.style.boxShadow = '0 5px 25px rgba(0,0,0,0.5)';
            }

            if (title) {
                titleEl.textContent = title;
                titleEl.style.display = 'block';
            } else {
                titleEl.style.display = 'none';
            }

            if (desc) {
                descEl.innerHTML = desc;
                descEl.style.display = 'block';
            } else {
                descEl.style.display = 'none';
            }

            document.getElementById('lightbox').style.display = 'flex';
        }

        function updateLightboxDisplay() {
            const img = document.getElementById('lightbox-img');
            const prevBtn = document.getElementById('lightbox-prev');
            const nextBtn = document.getElementById('lightbox-next');
            const counter = document.getElementById('lightbox-counter');
            const thumbsContainer = document.getElementById('lightbox-thumbs');

            if (lightboxImages.length > 0) {
                img.src = lightboxImages[lightboxCurrentIndex];
                img.style.display = 'block';
            } else {
                img.src = '';
                img.style.display = 'none';
            }

            if (lightboxImages.length > 1) {
                prevBtn.style.display = 'flex';
                nextBtn.style.display = 'flex';
                counter.style.display = 'block';
                counter.textContent = (lightboxCurrentIndex + 1) + ' / ' + lightboxImages.length;

                thumbsContainer.innerHTML = '';
                thumbsContainer.style.display = 'flex';
                lightboxImages.forEach((imgUrl, i) => {
                    const thumb = document.createElement('img');
                    thumb.src = imgUrl;
                    thumb.style.width = '48px';
                    thumb.style.height = '48px';
                    thumb.style.objectFit = 'cover';
                    thumb.style.borderRadius = '4px';
                    thumb.style.cursor = 'pointer';
                    thumb.style.border = i === lightboxCurrentIndex ? '2px solid #3b82f6' : '2px solid transparent';
                    thumb.style.opacity = i === lightboxCurrentIndex ? '1' : '0.6';
                    thumb.onclick = function () {
                        lightboxCurrentIndex = i;
                        updateLightboxDisplay();
                    };
                    thumbsContainer.appendChild(thumb);
                });
            } else {
                prevBtn.style.display = 'none';
                nextBtn.style.display = 'none';
                counter.style.display = 'none';
                thumbsContainer.style.display = 'none';
            }
        }

        function lightboxNav(dir) {
            if (lightboxImages.length <= 1) return;
            lightboxCurrentIndex = (lightboxCurrentIndex + dir + lightboxImages.length) % lightboxImages.length;
            updateLightboxDisplay();
        }

        function closeLightbox(e) {
            if (e.target.id === 'lightbox') {
                document.getElementById('lightbox').style.display = 'none';
            }
        }

        document.addEventListener('keydown', function (e) {
            const lb = document.getElementById('lightbox');
            if (lb && lb.style.display === 'flex') {
                if (e.key === 'ArrowLeft') {
                    lightboxNav(-1);
                } else if (e.key === 'ArrowRight') {
                    lightboxNav(1);
                } else if (e.key === 'Escape') {
                    lb.style.display = 'none';
                }
            }
        });
    </script>

    <!-- Scroll to Top Button -->
    <button id="scrollToTop" title="Kembali ke atas" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <style>
        /* Floating Action Buttons Positioning */
        #scrollToTop {
            position: fixed;
            bottom: 115px;
            right: 45px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--primary-color, #1f2937);
            color: white;
            border: none;
            outline: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: opacity 0.3s ease, visibility 0.3s ease, transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, box-shadow 0.2s ease;
        }

        #scrollToTop.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #scrollToTop:hover {
            background-color: #0f172a;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
        }

        @media (max-width: 768px) {
            .floating-wa {
                display: none !important;
            }

            #scrollToTop {
                bottom: 84px !important;
                right: 16px !important;
                width: 44px !important;
                height: 44px !important;
                font-size: 0.95rem !important;
            }
        }
    </style>

    <!-- Android / Mobile Sticky Bottom Action Bar (Tailwind CSS v4) -->
    <div id="mobileStickyBar" class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-[0_-6px_24px_rgba(15,23,42,0.1)] px-3 pt-2.5 pb-[max(0.65rem,env(safe-area-inset-bottom))] transition-transform duration-200">
        <div class="flex items-center gap-2.5 max-w-md mx-auto">
            <a href="{{ route('register') }}"
                class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#f9a623] to-[#d97706] text-white font-bold text-sm shadow-sm active:scale-[0.98] transition-transform">
                <i class="fas fa-user-plus text-xs"></i>
                <span>{{ __('Daftar Sekarang') }}</span>
            </a>
            <a href="https://wa.me/6282311677114" target="_blank" rel="noopener noreferrer"
                class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-2 rounded-xl bg-[#25D366] text-white font-bold text-sm shadow-sm active:scale-[0.98] transition-transform">
                <i class="fab fa-whatsapp text-base"></i>
                <span>{{ __('Chat WhatsApp') }}</span>
            </a>
        </div>
    </div>

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 50
        });

        document.addEventListener('DOMContentLoaded', function () {
            // Mobile Menu Toggle
            const mobileMenu = document.getElementById('mobile-menu');
            const navLinks = document.querySelector('.nav-links');
            const navbar = document.querySelector('.navbar');

            mobileMenu.addEventListener('click', function () {
                mobileMenu.classList.toggle('is-active');
                navLinks.classList.toggle('active');
            });

            // Dropdown Toggle
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function (e) {
                    if (window.innerWidth <= 1024) {
                        if (e.target.closest('.dropdown-content')) return;
                        this.classList.toggle('show-dropdown');
                    }
                });
            });

            // Scroll to Top & Navbar Scrolled
            const scrollTopBtn = document.getElementById("scrollToTop");
            window.addEventListener('scroll', function () {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                    if (window.innerWidth > 1024 && mobileMenu.classList.contains('is-active')) {
                        mobileMenu.classList.remove('is-active');
                        navLinks.classList.remove('active');
                    }
                }

                // Show/Hide Scroll to Top Button
                if (window.scrollY > 300) {
                    scrollTopBtn.classList.add("show");
                } else {
                    scrollTopBtn.classList.remove("show");
                }
            });

            scrollTopBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // Sembunyikan Sticky Bottom Bar saat keyboard HP terbuka (sedang mengetik form)
            const stickyBar = document.getElementById('mobileStickyBar');
            if (stickyBar) {
                document.addEventListener('focusin', function (e) {
                    if (e.target.matches('input, textarea, select')) {
                        stickyBar.style.transform = 'translateY(120%)';
                    }
                });
                document.addEventListener('focusout', function () {
                    setTimeout(() => {
                        if (!document.activeElement || !document.activeElement.matches('input, textarea, select')) {
                            stickyBar.style.transform = 'translateY(0)';
                        }
                    }, 120);
                });
            }

            // Loading Indicator on Form Submit
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        if (submitBtn.disabled) {
                            e.preventDefault();
                            return;
                        }
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                        submitBtn.style.cursor = 'wait';
                        submitBtn.style.opacity = '0.8';
                    }
                });
            });
        });
    </script>
</body>

</html>