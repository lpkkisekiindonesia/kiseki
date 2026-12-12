@extends('layouts.app')

@section('meta_title', __('LPK Kiseki Indonesia | Lembaga Pelatihan Kerja & Bahasa Jepang Bandung'))
@section('meta_description', __('Wujudkan karir di Jepang bersama LPK Kiseki Indonesia. Program Sekolah Bahasa di Shizuoka & Osaka, Magang (Ikuseishuro), Tokutei Ginou (SSW), dan Engineering resmi di Bandung.'))

@push('head_scripts')
@php
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Berapa lama masa pelatihan sebelum berangkat ke Jepang?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Lama pelatihan minimal 10 bulan hingga 1 tahun sesuai dengan tujuan kerja ke Jepang. Kami fokus pada kelulusan ujian JLPT/JFT dan kesiapan interview.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah disediakan asrama selama pelatihan?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Ya, kami menyediakan fasilitas asrama yang nyaman dan lengkap bagi siswa yang berasal dari luar kota untuk mendukung proses belajar yang lebih intensif.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah ada batas usia untuk mendaftar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Untuk program Sekolah Bahasa, batas usia disesuaikan dengan syarat pendaftaran. Sementara untuk program Tokutei Ginou (SSW), batas usianya maksimal 30 tahun, tergantung permintaan perusahaan di Jepang.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Untuk beasiswa Yomiuri, apakah ada batasan usia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Batas usia maksimal adalah 29 tahun saat mendaftar pada bulan Agustus setiap tahunnya. Semakin tinggi usia, pengalaman kerja sejak lulus juga akan menjadi bahan pertimbangan; kekosongan aktivitas kerja yang terlalu lama dapat memberikan nilai negatif di mata pewawancara.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Bagaimana cara pengambilan SIM Motor/Mobil di Jepang?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Peserta seleksi wajib sudah memiliki SIM dari Indonesia dan memperhatikan masa berlakunya (tidak boleh kurang dari 3 bulan sebelum keberangkatan ke Jepang). Disarankan mempelajari modul SIM sejak dari Indonesia (tersedia dalam Bahasa Jepang dan Inggris). Di Jepang akan ada ujian teori (tersedia pilihan Bahasa Jepang dan Inggris) serta ujian praktik mengemudi.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apabila lulus wawancara Yomiuri Shinbun, apakah nantinya harus mencari apartemen di Jepang sendiri atau harus homestay?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Tentu saja tidak. Setiap perusahaan koran pemberi beasiswa akan mengatur tempat tinggal penerima beasiswa. Setelah 1 tahun kuliah dan sudah memahami kehidupan di Jepang, Anda boleh mencari apartemen sendiri sesuai kemampuan finansial. Tidak ada program homestay karena seluruh peserta tinggal di apartemen umum selama 2 tahun di Jepang.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah LPK mencarikan apartemen di Jepang?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Tugas LPK adalah mendidik Bahasa Jepang, mempersiapkan kandidat menghadapi interview kerja maupun kuliah, serta menyalurkan ke jaringan job yang tersedia. Sementara pihak Jepang seperti Toroku Shien Kikan (TSK), Kumiai, atau Haken Kaisha yang melayani pekerja asing setibanya di Jepang: menjemput di bandara, konsultasi apartemen, pengurusan KTP Jepang, pembukaan rekening bank, hingga mengantar ke perusahaan/sekolah dan apartemen baru.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah sulit mendapatkan makanan halal di Jepang?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Justru sangat mudah mendapatkan daging dan bahan makanan berlabel halal. Di berbagai kota tersedia toko seperti Asian Halal Mart, Gyoumu Super (terutama dekat kampus negeri), dan Don Quijote yang menjual beragam makanan dari berbagai negara. Jika tinggal jauh dari kota besar, produk halal juga bisa dibeli dengan mudah melalui aplikasi belanja online.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah lulusan Hubungan Internasional di Indonesia bisa bekerja di Jepang?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Siapa pun bisa bekerja di Jepang asalkan memiliki kemampuan Bahasa Jepang sesuai syarat. Lulusan S1 Teknik wajib memiliki sertifikat JLPT/NAT-Test level N3, sedangkan lulusan S1 non-teknik wajib level N2 karena bekerja di bidang layanan. Peluang kerja lulusan Hubungan Internasional sangat luas, mulai dari perhotelan, staf lounge bandara di Jepang, staf marketing, pariwisata (tourism), dan lainnya.',
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <header class="hero">
        <img src="{{ asset('images/Homepage.jpg') }}" alt="Homepage Kiseki" class="hero-image" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; z-index: 0;">
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="zoom-in" data-aos-duration="1200">
            <h1 style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">{{ __('Meraih Masa Depan di Jepang') }}</h1>
            <p style="text-shadow: 0 1px 5px rgba(0,0,0,0.5);">{{ __('Menjadi lembaga pendidikan dan pelatihan yang membentuk sumber daya manusia Indonesia yang kompeten, berkarakter, mandiri, berbudaya, religius dan mampu hidup serta berkembang di lingkungan kerja global, khususnya Jepang.') }}</p>
            <a href="{{ route('programs') }}" class="btn">{{ __('Lihat Program Kami') }}</a>
        </div>
    </header>

    <section style="background-color: var(--light-bg); padding: 5rem 5%;">
        <div class="grid" style="align-items: center; gap: 3rem;">
            <!-- Left: Video -->
            <div data-aos="fade-right">
                <div style="border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); position: relative;">
                    <video controls muted loop playsinline preload="metadata" poster="{{ asset('images/Homepage.jpg') }}" style="width: 100%; display: block;">
                        <source src="{{ asset('video/lp_fiks.mp4') }}" type="video/mp4">
                        {{ __('Browser Anda tidak mendukung tag video.') }}
                    </video>
                </div>
            </div>
            
            <!-- Right: Explanation -->
            <div data-aos="fade-left">
                <h2 style="color: var(--dark-bg); font-size: clamp(1.65rem, 3.5vw, 2.2rem); margin-bottom: 1rem; font-weight: 700; line-height: 1.3;">
                    {{ __('Mengenal LPK Kiseki Indonesia') }}
                </h2>
                <div style="width: 60px; height: 3px; background-color: var(--primary-color); margin-bottom: 1.5rem;"></div>
                <p style="color: var(--text-muted); font-size: 1rem; line-height: 1.8; margin-bottom: 1.25rem;">
                    {{ __('LPK Kiseki Indonesia adalah lembaga pelatihan kerja yang berdedikasi tinggi dalam mempersiapkan tenaga kerja terampil Indonesia untuk meraih karir gemilang di Jepang. Kami tidak hanya mengajarkan bahasa Jepang secara komprehensif, tetapi juga menanamkan kedisiplinan, etos kerja, serta budaya Jepang.') }}
                </p>
                <p style="color: var(--text-muted); font-size: 1rem; line-height: 1.8; margin-bottom: 2rem;">
                    {{ __('Melalui program unggulan yang kami miliki, kami siap mewujudkan impian Anda untuk belajar, magang, maupun bekerja profesional di berbagai sektor industri Jepang.') }}
                </p>
                <a href="{{ route('about') }}" class="btn">{{ __('Tentang Kami') }}</a>
            </div>
        </div>
    </section>

    <section style="background-color: var(--white); padding-bottom: 3rem;">
        <style>
            .home-programs-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 2rem;
                align-items: stretch;
            }
            .home-program-card {
                display: flex;
                flex-direction: column;
                text-align: center;
                border: 1px solid #f1f5f9;
                border-radius: 24px;
                padding: 2.4rem 1.85rem 2rem;
                position: relative;
                overflow: hidden;
                box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
                transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
                background: #ffffff;
            }
            .home-program-card:hover {
                transform: translateY(-8px);
            }
            .home-program-card.card-green:hover {
                box-shadow: 0 22px 45px rgba(34, 197, 94, 0.14);
                border-color: rgba(34, 197, 94, 0.3);
            }
            .home-program-card.card-blue:hover {
                box-shadow: 0 22px 45px rgba(59, 130, 246, 0.14);
                border-color: rgba(59, 130, 246, 0.3);
            }
            .home-program-card.card-amber:hover {
                box-shadow: 0 22px 45px rgba(245, 158, 11, 0.14);
                border-color: rgba(245, 158, 11, 0.3);
            }
            .home-program-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 0.35rem 0.9rem;
                border-radius: 999px;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.6px;
                text-transform: uppercase;
                margin: 0 auto 0.85rem;
            }
            .home-program-title {
                font-family: 'Inter', sans-serif;
                font-size: 1.18rem;
                line-height: 1.45;
                font-weight: 800;
                margin-bottom: 1.35rem;
                color: #0f172a;
                min-height: 3.4rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .home-spec-box {
                background: #f8fafc;
                border: 1px solid #f1f5f9;
                border-radius: 16px;
                padding: 0.4rem 1.1rem;
                text-align: left;
                font-size: 0.92rem;
                color: #475569;
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            .home-spec-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 0.75rem;
                padding: 0.72rem 0;
                border-bottom: 1px dashed #e2e8f0;
            }
            .home-spec-row:last-child {
                border-bottom: none;
            }
            .home-spec-label {
                display: flex;
                align-items: center;
                gap: 9px;
                color: #64748b;
                font-weight: 500;
                flex-shrink: 0;
            }
            .home-spec-icon {
                width: 26px;
                height: 26px;
                border-radius: 8px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.8rem;
                flex-shrink: 0;
            }
            .home-spec-value {
                color: #0f172a;
                font-weight: 700;
                text-align: right;
                line-height: 1.3;
            }
            @media (max-width: 1080px) {
                .home-programs-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 1.5rem;
                }
            }
            @media (max-width: 768px) {
                .home-programs-grid {
                    grid-template-columns: 1fr;
                    gap: 1.5rem;
                }
                .home-program-card {
                    padding: 2rem 1.35rem 1.65rem;
                    border-radius: 20px;
                }
                .home-program-title {
                    font-size: 1.12rem;
                    min-height: auto;
                    margin-bottom: 1.15rem;
                }
                .home-spec-box {
                    padding: 0.35rem 0.95rem;
                    font-size: 0.88rem;
                }
                .home-spec-row {
                    padding: 0.65rem 0;
                }
            }
        </style>

        <h2 class="section-title" data-aos="fade-up">{{ __('Program Unggulan Kami') }}</h2>
        <div class="home-programs-grid">
            <!-- Card 1 -->
            <div class="home-program-card card-green" data-aos="fade-up" data-aos-delay="100">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, #22c55e, #16a34a);"></div>
                
                <div style="background: linear-gradient(135deg, #22c55e, #15803d); width: 72px; height: 72px; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.15rem; box-shadow: 0 10px 25px rgba(34, 197, 94, 0.3); transform: rotate(-4deg);">
                    <i class="fas fa-user-graduate" style="color: white; font-size: 1.85rem; transform: rotate(4deg);"></i>
                </div>

                <span class="home-program-badge" style="background: #dcfce7; color: #15803d;">
                    <i class="fas fa-school"></i> {{ __('Studi di Jepang') }}
                </span>
                
                <h3 class="home-program-title">{{ __('Sekolah Bahasa di Shizuoka dan Osaka (Mandiri/Beasiswa)') }}</h3>
                
                <div class="home-spec-box">
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-map-marker-alt"></i></span>
                            {{ __('Lokasi Sekolah') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Shizuoka & Osaka') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-clock"></i></span>
                            {{ __('Durasi Studi') }}
                        </span>
                        <strong class="home-spec-value">{{ __('2 Tahun di Jepang') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-graduation-cap"></i></span>
                            {{ __('Syarat Pendidikan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('SMA/SMK Sederajat') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-user-check"></i></span>
                            {{ __('Usia Minimal') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Min. 18 Tahun') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-certificate"></i></span>
                            {{ __('Level Bahasa') }}
                        </span>
                        <strong class="home-spec-value">{{ __('N4 - N1') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-chalkboard-teacher"></i></span>
                            {{ __('Pengajar') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Guru Native Jepang') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-award"></i></span>
                            {{ __('Jalur Program') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Mandiri / Beasiswa') }}</strong>
                    </div>
                </div>
                
                <a href="{{ route('register', ['program' => 'Sekolah Bahasa di Shizuoka dan Osaka (Mandiri/Beasiswa)']) }}" class="btn premium-btn" style="background: linear-gradient(135deg, #22c55e, #16a34a); border: none; width: 100%; padding: 0.95rem; margin-top: 1.35rem; border-radius: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.35); text-transform: uppercase; color: white;">{{ __('Pendaftaran') }}</a>
            </div>
    
            <!-- Card 2 -->
            <div class="home-program-card card-blue" data-aos="fade-up" data-aos-delay="200">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>

                <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); width: 72px; height: 72px; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.15rem; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); transform: rotate(4deg);">
                    <i class="fas fa-briefcase" style="color: white; font-size: 1.85rem; transform: rotate(-4deg);"></i>
                </div>

                <span class="home-program-badge" style="background: #dbeafe; color: #1d4ed8;">
                    <i class="fas fa-hands-helping"></i> {{ __('Pemagangan & SSW') }}
                </span>
                
                <h3 class="home-program-title">{{ __('MAGANG (Ikuseishuro) dan Pekerja Berketerampilan Khusus (TG)') }}</h3>
                
                <div class="home-spec-box">
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-money-bill-wave"></i></span>
                            {{ __('Gaji/Bulan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Rp 15-23 Juta') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-clock"></i></span>
                            {{ __('Durasi Kerja') }}
                        </span>
                        <strong class="home-spec-value">{{ __('3-5 Tahun') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-graduation-cap"></i></span>
                            {{ __('Syarat Pendidikan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Min. SMA/SMK') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-certificate"></i></span>
                            {{ __('Sertifikat') }}
                        </span>
                        <strong class="home-spec-value">{{ __('SSW + N4') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-calendar-alt"></i></span>
                            {{ __('Durasi Pelatihan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('4-10 Bulan') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-user-alt"></i></span>
                            {{ __('Usia Maksimal') }}
                        </span>
                        <strong class="home-spec-value">{{ __('30 Tahun') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-ruler-vertical"></i></span>
                            {{ __('Tinggi Badan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('P:150cm , L:160cm') }}</strong>
                    </div>
                </div>
                
                <a href="{{ route('register', ['program' => 'MAGANG (Ikuseishuro) dan Pekerja Berketerampilan Khusus (TG)']) }}" class="btn premium-btn" style="background: linear-gradient(135deg, #3b82f6, #2563eb); border: none; width: 100%; padding: 0.95rem; margin-top: 1.35rem; border-radius: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.35); text-transform: uppercase; color: white;">{{ __('Pendaftaran') }}</a>
            </div>
    
            <!-- Card 3 -->
            <div class="home-program-card card-amber" data-aos="fade-up" data-aos-delay="300">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>

                <div style="background: linear-gradient(135deg, #f59e0b, #b45309); width: 72px; height: 72px; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.15rem; box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3); transform: rotate(-4deg);">
                    <i class="fas fa-user-cog" style="color: white; font-size: 1.85rem; transform: rotate(4deg);"></i>
                </div>

                <span class="home-program-badge" style="background: #fef3c7; color: #b45309;">
                    <i class="fas fa-microchip"></i> {{ __('Visa Engineer') }}
                </span>
                
                <h3 class="home-program-title">{{ __('Engineering') }}</h3>
                
                <div class="home-spec-box">
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-money-bill-wave"></i></span>
                            {{ __('Gaji/Bulan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Rp 23-74 Juta') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-clock"></i></span>
                            {{ __('Durasi Kerja') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Hingga 5 Tahun+') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-graduation-cap"></i></span>
                            {{ __('Syarat Pendidikan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Min. D4/S1 (Teknik)') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-certificate"></i></span>
                            {{ __('Sertifikat') }}
                        </span>
                        <strong class="home-spec-value">{{ __('JLPT N4-N2') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-calendar-alt"></i></span>
                            {{ __('Durasi Pelatihan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('1-3 Bulan') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-user-alt"></i></span>
                            {{ __('Usia Maksimal') }}
                        </span>
                        <strong class="home-spec-value">{{ __('35 Tahun+') }}</strong>
                    </div>
                    <div class="home-spec-row">
                        <span class="home-spec-label">
                            <span class="home-spec-icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-ruler-vertical"></i></span>
                            {{ __('Tinggi Badan') }}
                        </span>
                        <strong class="home-spec-value">{{ __('Fleksibel') }}</strong>
                    </div>
                </div>
                
                <a href="{{ route('register', ['program' => 'Engineering']) }}" class="btn premium-btn" style="background: linear-gradient(135deg, #f59e0b, #d97706); border: none; width: 100%; padding: 0.95rem; margin-top: 1.35rem; border-radius: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.35); text-transform: uppercase; color: white;">{{ __('Pendaftaran') }}</a>
            </div>
        </div>
    </section>



    <section>
        <h2 class="section-title" data-aos="fade-up">{{ __('Mengapa Memilih LPK KISEKI INDONESIA?') }}</h2>
        <div class="grid">
            <div class="card" style="text-align: center; padding: 3rem 2rem;" data-aos="fade-up" data-aos-delay="100">
                <h3 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 1.5rem;">&#127891;</h3>
                <h3 style="font-size: 1.3rem;">{{ __('Pengajar Profesional') }}</h3>
                <p class="card-text">{{ __('Instruktur kami adalah penutur asli dan tenaga pengajar bersertifikat yang siap mendidik Anda dengan kurikulum standar Jepang.') }}</p>
            </div>
            <div class="card" style="text-align: center; padding: 3rem 2rem;" data-aos="fade-up" data-aos-delay="200">
                <h3 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 1.5rem;">&#128200;</h3>
                <h3 style="font-size: 1.3rem;">{{ __('Peluang Karir') }}</h3>
                <p class="card-text">{{ __('Kami memiliki jaringan luas dengan berbagai perusahaan di Jepang untuk menyalurkan tenaga kerja terampil Indonesia.') }}</p>
            </div>
            <div class="card" style="text-align: center; padding: 3rem 2rem;" data-aos="fade-up" data-aos-delay="300">
                <h3 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 1.5rem;">&#127963;</h3>
                <h3 style="font-size: 1.3rem;">{{ __('Fasilitas Lengkap') }}</h3>
                <p class="card-text">{{ __('Asrama yang nyaman dan ruang kelas yang mendukung proses pembelajaran intensif bahasa dan budaya Jepang.') }}</p>
            </div>
        </div>
    </section>

    <section style="background-color: var(--white); overflow: hidden; padding: 3.5rem 0 3rem;">
        <h2 class="section-title" data-aos="fade-up">{{ __('Mitra Kami') }}</h2>
        <p style="text-align: center; color: var(--text-muted); max-width: 600px; margin: -1.5rem auto 2rem; padding: 0 1rem;" data-aos="fade-up" data-aos-delay="100">
            {{ __('Kami bekerja sama dengan berbagai institusi dan perusahaan terkemuka di Jepang dan Indonesia untuk memastikan masa depan karir yang cerah bagi siswa kami.') }}
        </p>

        <style>
            .partners-marquee-wrapper {
                width: 100%;
                overflow: hidden;
                position: relative;
                padding: 1rem 0 1.5rem;
                mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
                -webkit-mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
            }
            .partners-marquee-track {
                display: flex;
                width: max-content;
                animation: partnersMarqueeScroll 32s linear infinite;
            }
            .partners-marquee-wrapper:hover .partners-marquee-track {
                animation-play-state: paused;
            }
            .partners-marquee-group {
                display: flex;
                align-items: center;
                gap: 2.2rem;
                padding-right: 2.2rem;
                flex-shrink: 0;
            }
            .partner-card-link {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                background: #ffffff;
                padding: 1.3rem 1.6rem;
                border-radius: 16px;
                border: 1px solid #e2e8f0;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
                text-decoration: none;
                transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                width: 260px;
                height: 160px;
                flex-shrink: 0;
                box-sizing: border-box;
                cursor: pointer;
            }
            .partner-card-link:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
                border-color: #3b82f6;
            }
            .partner-logo-box {
                height: 84px;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 0.6rem;
            }
            .partner-logo-box img {
                transition: transform 0.3s ease;
                object-fit: contain;
            }
            .partner-logo-box img.logo-dreamguide {
                height: 82px;
                width: auto;
                max-width: 95%;
            }
            .partner-logo-box img.logo-alpa {
                height: 72px;
                width: auto;
                max-width: 95%;
            }
            .partner-logo-box img.logo-wide {
                max-height: 70px;
                width: auto;
                max-width: 96%;
            }
            .partner-logo-box img.logo-emblem {
                height: 76px;
                width: auto;
                max-width: 95%;
            }
            .partner-card-link:hover .partner-logo-box img {
                transform: scale(1.06);
            }
            .partner-website-badge {
                font-size: 0.8rem;
                color: #64748b;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 0.45rem;
                transition: color 0.2s ease;
                text-align: center;
            }
            .partner-card-link:hover .partner-website-badge {
                color: #2563eb;
            }
            @keyframes partnersMarqueeScroll {
                0% {
                    transform: translateX(0);
                }
                100% {
                    transform: translateX(-50%);
                }
            }
            @media (max-width: 768px) {
                .partner-card-link {
                    width: 220px;
                    height: 145px;
                    padding: 1.1rem 1.2rem;
                }
                .partner-logo-box {
                    height: 70px;
                }
                .partner-logo-box img.logo-dreamguide {
                    height: 70px;
                }
                .partner-logo-box img.logo-alpa {
                    height: 62px;
                }
                .partner-logo-box img.logo-wide {
                    max-height: 58px;
                }
                .partner-logo-box img.logo-emblem {
                    height: 64px;
                }
                .partners-marquee-group {
                    gap: 1.5rem;
                    padding-right: 1.5rem;
                }
            }
        </style>

        <div class="partners-marquee-wrapper" data-aos="fade-up" data-aos-delay="200">
            <div class="partners-marquee-track">
                <!-- Group 1 -->
                <div class="partners-marquee-group">
                    {{--
                    <a href="https://miraiglobalpartners.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Mirai Global Partners (DreamGuide)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/dreamguide.png') }}" alt="DreamGuide - Mirai Global Partners" class="logo-dreamguide">
                        </div>
                        <span class="partner-website-badge">
                            miraiglobalpartners.id <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    --}}
                    <a href="https://www.instagram.com/alpa_indonesia/" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="ALPA INDONESIA (Perkumpulan Lembaga Pelatihan Bahasa Jepang Seluruh Indonesia)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/ALPA Indonesia.png') }}" alt="ALPA Indonesia - Perkumpulan Lembaga Pelatihan Bahasa Jepang" class="logo-alpa">
                        </div>
                        <span class="partner-website-badge">
                            @alpa_indonesia <i class="fab fa-instagram" style="font-size: 0.85rem;"></i>
                        </span>
                    </a>
                    <a href="https://www.fitalenta.co.id/" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Fitalenta - Empowering People">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/fitalenta.png') }}" alt="Fitalenta - Empowering People" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            fitalenta.co.id <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://kemnaker.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Kementerian Ketenagakerjaan Republik Indonesia (Kemnaker RI)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/kemnaker.png') }}" alt="Kementerian Ketenagakerjaan Republik Indonesia" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            KEMNAKER RI <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://bp2mi.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Kementerian Pelindungan Pekerja Migran Indonesia / BP2MI">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/kp2mi.png') }}" alt="Kementerian Pelindungan Pekerja Migran Indonesia / BP2MI" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            KP2MI / BP2MI <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://bnsp.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Badan Nasional Sertifikasi Profesi (BNSP)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/bnsp.png') }}" alt="Badan Nasional Sertifikasi Profesi (BNSP)" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            BNSP <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://kemenkumham.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Pengayoman - Kementerian Hukum RI">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/pengayoman.png') }}" alt="Pengayoman - Kementerian Hukum Republik Indonesia" class="logo-emblem">
                        </div>
                        <span class="partner-website-badge">
                            PENGAYOMAN <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                </div>

                <!-- Group 2 (Duplikasi untuk efek continuous infinite loop) -->
                <div class="partners-marquee-group" aria-hidden="true">
                    {{--
                    <a href="https://miraiglobalpartners.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Mirai Global Partners (DreamGuide)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/dreamguide.png') }}" alt="DreamGuide - Mirai Global Partners" class="logo-dreamguide">
                        </div>
                        <span class="partner-website-badge">
                            miraiglobalpartners.id <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    --}}
                    <a href="https://www.instagram.com/alpa_indonesia/" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="ALPA INDONESIA (Perkumpulan Lembaga Pelatihan Bahasa Jepang Seluruh Indonesia)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/ALPA Indonesia.png') }}" alt="ALPA Indonesia - Perkumpulan Lembaga Pelatihan Bahasa Jepang" class="logo-alpa">
                        </div>
                        <span class="partner-website-badge">
                            @alpa_indonesia <i class="fab fa-instagram" style="font-size: 0.85rem;"></i>
                        </span>
                    </a>
                    <a href="https://www.fitalenta.co.id/" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Fitalenta - Empowering People">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/fitalenta.png') }}" alt="Fitalenta - Empowering People" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            fitalenta.co.id <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://kemnaker.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Kementerian Ketenagakerjaan Republik Indonesia (Kemnaker RI)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/kemnaker.png') }}" alt="Kementerian Ketenagakerjaan Republik Indonesia" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            KEMNAKER RI <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://bp2mi.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Kementerian Pelindungan Pekerja Migran Indonesia / BP2MI">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/kp2mi.png') }}" alt="Kementerian Pelindungan Pekerja Migran Indonesia / BP2MI" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            KP2MI / BP2MI <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://bnsp.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Badan Nasional Sertifikasi Profesi (BNSP)">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/bnsp.png') }}" alt="Badan Nasional Sertifikasi Profesi (BNSP)" class="logo-wide">
                        </div>
                        <span class="partner-website-badge">
                            BNSP <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                    <a href="https://kemenkumham.go.id" target="_blank" rel="noopener noreferrer" class="partner-card-link" title="Pengayoman - Kementerian Hukum RI">
                        <div class="partner-logo-box">
                            <img src="{{ asset('images/partnership/pengayoman.png') }}" alt="Pengayoman - Kementerian Hukum Republik Indonesia" class="logo-emblem">
                        </div>
                        <span class="partner-website-badge">
                            PENGAYOMAN <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section (Kisah Sukses Alumni) -->
    @if(isset($testimonials) && $testimonials->count() > 0)
        <section style="background-color: var(--light-bg); padding: 4.5rem 5%;">
            <style>
                .alumni-grid {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 2rem;
                    max-width: 1200px;
                    margin: 0 auto;
                    align-items: stretch;
                }
                .alumni-card {
                    background: #ffffff;
                    border-radius: 22px;
                    overflow: hidden;
                    border: 1px solid #e2e8f0;
                    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
                    display: flex;
                    flex-direction: column;
                    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
                }
                .alumni-card:hover {
                    transform: translateY(-8px);
                    box-shadow: 0 22px 45px rgba(42, 61, 60, 0.14);
                    border-color: rgba(249, 166, 35, 0.45);
                }
                .alumni-photo-wrap {
                    position: relative;
                    width: 100%;
                    height: 250px;
                    overflow: hidden;
                    background: #1d2b2a;
                }
                .alumni-photo-wrap img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    object-position: center 20%;
                    transition: transform 0.45s ease;
                }
                .alumni-card:hover .alumni-photo-wrap img {
                    transform: scale(1.05);
                }
                .alumni-period-pill {
                    position: absolute;
                    top: 14px;
                    left: 14px;
                    background: rgba(29, 43, 42, 0.88);
                    color: #ffffff;
                    padding: 0.32rem 0.85rem;
                    border-radius: 999px;
                    font-size: 0.74rem;
                    font-weight: 700;
                    letter-spacing: 0.4px;
                    backdrop-filter: blur(6px);
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                }
                .alumni-card-body {
                    padding: 1.5rem 1.65rem 1.65rem;
                    display: flex;
                    flex-direction: column;
                    flex: 1;
                }
                .alumni-name {
                    font-family: 'Inter', sans-serif;
                    font-size: 1.2rem;
                    font-weight: 800;
                    color: #0f172a;
                    margin: 0 0 0.35rem 0;
                }
                .alumni-role {
                    font-size: 0.84rem;
                    font-weight: 600;
                    color: #2a3d3c;
                    background: #f0fdf4;
                    border: 1px solid #dcfce7;
                    border-radius: 10px;
                    padding: 0.45rem 0.75rem;
                    margin-bottom: 1rem;
                    line-height: 1.45;
                    display: flex;
                    align-items: flex-start;
                    gap: 7px;
                }
                .alumni-quote {
                    font-size: 0.93rem;
                    color: #475569;
                    line-height: 1.7;
                    font-style: italic;
                    margin: 0 0 1rem 0;
                    flex: 1;
                }
                .alumni-footer {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 0.75rem;
                    padding-top: 0.9rem;
                    border-top: 1px dashed #e2e8f0;
                    margin-top: auto;
                }
                .alumni-stars {
                    color: #f59e0b;
                    font-size: 0.85rem;
                    display: inline-flex;
                    gap: 2px;
                }
                .alumni-read-btn {
                    background: transparent;
                    border: 1px solid #2a3d3c;
                    color: #2a3d3c;
                    padding: 0.4rem 0.85rem;
                    border-radius: 999px;
                    font-size: 0.8rem;
                    font-weight: 700;
                    cursor: pointer;
                    transition: all 0.25s ease;
                    display: inline-flex;
                    align-items: center;
                    gap: 5px;
                }
                .alumni-read-btn:hover {
                    background: #2a3d3c;
                    color: #ffffff;
                }
                /* Alumni Full Story Modal */
                .alumni-modal-overlay {
                    display: none;
                    position: fixed;
                    inset: 0;
                    z-index: 99999;
                    background: rgba(15, 23, 42, 0.75);
                    backdrop-filter: blur(6px);
                    align-items: center;
                    justify-content: center;
                    padding: 1rem;
                }
                .alumni-modal-overlay.active {
                    display: flex;
                }
                .alumni-modal-box {
                    background: #ffffff;
                    border-radius: 22px;
                    max-width: 640px;
                    width: 100%;
                    max-height: 90vh;
                    overflow-y: auto;
                    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
                    position: relative;
                    animation: fadeInUp 0.25s ease;
                }
                .alumni-modal-close {
                    position: absolute;
                    top: 14px;
                    right: 14px;
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    border: none;
                    background: rgba(255, 255, 255, 0.92);
                    color: #0f172a;
                    font-size: 1.35rem;
                    line-height: 1;
                    cursor: pointer;
                    z-index: 5;
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
                }
                @media (max-width: 1024px) {
                    .alumni-grid {
                        grid-template-columns: repeat(2, 1fr);
                        gap: 1.5rem;
                    }
                }
                @media (max-width: 768px) {
                    .alumni-grid {
                        display: flex;
                        overflow-x: auto;
                        scroll-snap-type: x mandatory;
                        -webkit-overflow-scrolling: touch;
                        gap: 1rem;
                        padding: 0.25rem 0.25rem 1rem;
                        scrollbar-width: none;
                    }
                    .alumni-grid::-webkit-scrollbar {
                        display: none;
                    }
                    .alumni-card {
                        flex: 0 0 85%;
                        scroll-snap-align: start;
                    }
                    .alumni-photo-wrap {
                        height: 225px;
                    }
                    .alumni-card-body {
                        padding: 1.25rem 1.35rem 1.4rem;
                    }
                }
            </style>

            <h2 class="section-title" data-aos="fade-up">{{ __('Kisah Sukses Alumni') }}</h2>
            <p style="text-align: center; color: var(--text-muted); max-width: 640px; margin: -2.2rem auto 1.5rem; font-size: 1rem; line-height: 1.65;" data-aos="fade-up" data-aos-delay="100">
                {{ __('Cerita inspiratif para alumni LPK Kiseki Indonesia yang telah berhasil belajar dan bekerja di Jepang.') }}
            </p>

            <div class="alumni-grid no-scrollbar">
                @foreach($testimonials as $index => $t)
                    @php
                        $isJa = app()->getLocale() === 'ja';
                        $tRole = ($isJa && !empty($t->role_ja)) ? $t->role_ja : $t->role;
                        $tQuote = ($isJa && !empty($t->quote_ja)) ? $t->quote_ja : $t->quote;
                    @endphp
                    <div class="alumni-card" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                        <div class="alumni-photo-wrap">
                            <img src="{{ $t->photo_url }}" alt="{{ $t->name }}" loading="lazy">
                            @if($t->period)
                                <span class="alumni-period-pill">
                                    <i class="far fa-calendar-alt" style="color: #f9a623;"></i> {{ $t->period }}
                                </span>
                            @endif
                        </div>
                        <div class="alumni-card-body">
                            <h3 class="alumni-name">{{ $t->name }}</h3>
                            <div class="alumni-role">
                                <i class="fas fa-map-marker-alt" style="color: #16a34a; margin-top: 3px; flex-shrink: 0;"></i>
                                <span>{{ $tRole }}</span>
                            </div>
                            <p class="alumni-quote">
                                "{{ Str::limit($tQuote, 210) }}"
                            </p>
                            <div class="alumni-footer">
                                <div class="alumni-stars" aria-label="{{ $t->rating }} bintang">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="fas fa-star" style="opacity: {{ $s <= $t->rating ? '1' : '0.25' }};"></i>
                                    @endfor
                                </div>
                                <button type="button" class="alumni-read-btn"
                                    onclick="openAlumniModal(this)"
                                    data-name="{{ $t->name }}"
                                    data-period="{{ $t->period ?? '' }}"
                                    data-role="{{ $tRole }}"
                                    data-quote="{{ $tQuote }}"
                                    data-photo="{{ $t->photo_url }}">
                                    {{ __('Baca Cerita Lengkap') }} <i class="fas fa-arrow-right" style="font-size: 0.72rem;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Modal Baca Cerita Lengkap Alumni -->
            <div id="alumniModal" class="alumni-modal-overlay" onclick="closeAlumniModal(event)">
                <div class="alumni-modal-box" onclick="event.stopPropagation()">
                    <button type="button" class="alumni-modal-close" onclick="closeAlumniModal()" aria-label="Tutup">&times;</button>
                    <div style="background: linear-gradient(135deg, #1d2b2a, #2a3d3c); padding: 2rem 1.75rem 1.5rem; display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; color: white;">
                        <img id="alumniModalPhoto" src="" alt="" style="width: 84px; height: 84px; border-radius: 50%; object-fit: cover; object-position: center 20%; border: 3px solid #f9a623; flex-shrink: 0;">
                        <div style="flex: 1; min-width: 200px;">
                            <span id="alumniModalPeriod" style="display: inline-block; background: rgba(249, 166, 35, 0.2); color: #fde68a; padding: 0.2rem 0.7rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; margin-bottom: 0.45rem;"></span>
                            <h3 id="alumniModalName" style="color: #ffffff; margin: 0 0 0.25rem 0; font-family: 'Inter', sans-serif; font-size: 1.35rem; font-weight: 800;"></h3>
                            <p id="alumniModalRole" style="margin: 0; font-size: 0.88rem; color: #cbd5e1; line-height: 1.4;"></p>
                        </div>
                    </div>
                    <div style="padding: 1.75rem;">
                        <div style="font-size: 2rem; color: #f9a623; line-height: 1; margin-bottom: 0.5rem;">&ldquo;</div>
                        <p id="alumniModalQuote" style="color: #334155; font-size: 1rem; line-height: 1.85; white-space: pre-line; margin: 0;"></p>
                    </div>
                </div>
            </div>

            <script>
                function openAlumniModal(btn) {
                    document.getElementById('alumniModalName').textContent = btn.getAttribute('data-name') || '';
                    document.getElementById('alumniModalRole').textContent = btn.getAttribute('data-role') || '';
                    document.getElementById('alumniModalQuote').textContent = btn.getAttribute('data-quote') || '';
                    document.getElementById('alumniModalPhoto').src = btn.getAttribute('data-photo') || '';
                    const period = btn.getAttribute('data-period') || '';
                    const periodEl = document.getElementById('alumniModalPeriod');
                    if (period) {
                        periodEl.textContent = period;
                        periodEl.style.display = 'inline-block';
                    } else {
                        periodEl.style.display = 'none';
                    }
                    document.getElementById('alumniModal').classList.add('active');
                    document.body.style.overflow = 'hidden';
                }
                function closeAlumniModal(e) {
                    if (e && e.target && e.target !== document.getElementById('alumniModal')) return;
                    const modal = document.getElementById('alumniModal');
                    if (modal) {
                        modal.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                }
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') closeAlumniModal();
                });
            </script>
        </section>
    @endif

    @if(count($achievements) > 0)
        <section style="background-color: var(--light-bg);">
            <h2 class="section-title" data-aos="fade-up">{{ __('Pencapaian Kami') }}</h2>
            <div class="grid">
                @foreach($achievements as $index => $achievement)
                    <div class="card @if($achievement->created_at && $achievement->created_at->diffInDays(now()) <= 7) new-item-glow @endif" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="card-body">
                            <h3 class="card-title">
                                {{ app()->getLocale() == 'ja' && $achievement->title_ja ? $achievement->title_ja : $achievement->title }}
                                @if($achievement->created_at && $achievement->created_at->diffInDays(now()) <= 7)
                                    <span class="new-badge-public">BARU</span>
                                @endif
                            </h3>
                            @if($achievement->year)
                                <span class="card-date">{{ $achievement->year }}</span>
                            @endif
                            <p class="card-text">{{ Str::limit(app()->getLocale() == 'ja' && $achievement->description_ja ? $achievement->description_ja : $achievement->description, 100) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="text-align: center; margin-top: 3rem;">
                <a href="{{ route('achievements') }}" class="btn">{{ __('Lihat Semua Pencapaian') }}</a>
            </div>
        </section>
    @endif

    @if(count($galleries) > 0)
        <section style="background-color: var(--white);">
            <h2 class="section-title" data-aos="fade-up">{{ __('Galeri Event Terbaru') }}</h2>
            <div class="grid">
                @foreach($galleries as $index => $gallery)
                    <div class="card @if($gallery->created_at && $gallery->created_at->diffInDays(now()) <= 7) new-item-glow @endif" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <img src="{{ asset('storage/' . $gallery->image_path) }}" loading="lazy" alt="{{ app()->getLocale() == 'ja' && $gallery->title_ja ? $gallery->title_ja : $gallery->title }}" class="card-img" style="cursor: pointer;" onclick="openLightbox(this.src)">
                        <div class="card-body">
                            <h3 class="card-title">
                                {{ (app()->getLocale() == 'ja' && $gallery->title_ja ? $gallery->title_ja : $gallery->title) ?? __('Dokumentasi Event') }}
                                @if($gallery->created_at && $gallery->created_at->diffInDays(now()) <= 7)
                                    <span class="new-badge-public">BARU</span>
                                @endif
                            </h3>
                            @if($gallery->date)
                                <span class="card-date">{{ date('d M Y', strtotime($gallery->date)) }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="text-align: center; margin-top: 3rem;">
                <a href="{{ route('gallery') }}" class="btn">{{ __('Lihat Semua Galeri') }}</a>
            </div>
        </section>
    @endif

    <!-- FAQ Section -->
    <section style="background-color: var(--light-bg); padding: 4.5rem 5%;">
        <style>
            .faq-wrap {
                max-width: 860px;
                margin: 0 auto;
            }
            .faq-category-title {
                font-family: 'Inter', sans-serif;
                font-size: 0.92rem;
                font-weight: 800;
                letter-spacing: 0.6px;
                text-transform: uppercase;
                color: #2a3d3c;
                margin: 2rem 0 0.85rem;
                display: flex;
                align-items: center;
                gap: 0.6rem;
            }
            .faq-category-title:first-child {
                margin-top: 0;
            }
            .faq-item {
                background: #ffffff;
                border-radius: 14px;
                margin-bottom: 0.85rem;
                border: 1px solid #e2e8f0;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
                overflow: hidden;
                transition: border-color 0.25s ease, box-shadow 0.25s ease;
            }
            .faq-item:hover {
                border-color: rgba(249, 166, 35, 0.5);
                box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
            }
            .faq-item details {
                padding: 1.25rem 1.4rem;
            }
            .faq-item summary {
                font-weight: 700;
                color: var(--dark-bg);
                font-size: 1.02rem;
                line-height: 1.45;
                cursor: pointer;
                list-style: none;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                outline: none;
            }
            .faq-item summary::-webkit-details-marker {
                display: none;
            }
            .faq-chevron {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: #f8fafc;
                color: #2a3d3c;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.8rem;
                flex-shrink: 0;
                transition: transform 0.25s ease, background-color 0.25s ease, color 0.25s ease;
            }
            .faq-item details[open] .faq-chevron {
                transform: rotate(180deg);
                background: #f9a623;
                color: #ffffff;
            }
            .faq-answer {
                margin-top: 0.9rem;
                padding-top: 0.85rem;
                border-top: 1px dashed #e2e8f0;
                color: #475569;
                font-size: 0.95rem;
                line-height: 1.75;
                white-space: pre-line;
            }
            @media (max-width: 768px) {
                .faq-item details {
                    padding: 1.05rem 1.15rem;
                }
                .faq-item summary {
                    font-size: 0.96rem;
                }
                .faq-answer {
                    font-size: 0.91rem;
                }
            }
        </style>

        <h2 class="section-title" data-aos="fade-up">{{ __('Pertanyaan yang Sering Diajukan (FAQ)') }}</h2>
        <div class="faq-wrap" data-aos="fade-up" data-aos-delay="100">

            <!-- Kategori 1: Informasi Umum Pelatihan -->
            <div class="faq-category-title">
                <i class="fas fa-graduation-cap" style="color: #f9a623;"></i>
                <span>{{ __('Informasi Umum Pelatihan LPK') }}</span>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Berapa lama masa pelatihan sebelum berangkat ke Jepang?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __('Lama pelatihan minimal 10 bulan hingga 1 tahun sesuai dengan tujuan kerja ke Jepang. Kami fokus pada kelulusan ujian JLPT/JFT dan kesiapan interview.') }}</div>
                </details>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Apakah disediakan asrama selama pelatihan?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __('Ya, kami menyediakan fasilitas asrama yang nyaman dan lengkap bagi siswa yang berasal dari luar kota untuk mendukung proses belajar yang lebih intensif.') }}</div>
                </details>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Apakah ada batas usia untuk mendaftar?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __('Untuk program Sekolah Bahasa, batas usia disesuaikan dengan syarat pendaftaran. Sementara untuk program Tokutei Ginou (SSW), batas usianya maksimal 30 tahun, tergantung permintaan perusahaan di Jepang.') }}</div>
                </details>
            </div>

            <!-- Kategori 2: Beasiswa Yomiuri Shinbun -->
            <div class="faq-category-title">
                <i class="fas fa-newspaper" style="color: #16a34a;"></i>
                <span>{{ __('Beasiswa Yomiuri Shinbun') }}</span>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Untuk beasiswa Yomiuri, apakah ada batasan usia?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __('Batas usia maksimal adalah 29 tahun saat mendaftar pada bulan Agustus setiap tahun. Semakin tinggi usia, pengalaman kerja sejak lulus juga akan dilihat. Jika terlalu lama menganggur tanpa aktivitas produktif, hal tersebut dapat memberikan nilai negatif di mata pewawancara.') }}</div>
                </details>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Bagaimana cara pengambilan SIM Motor/Mobil di Jepang?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __("Untuk mengikuti seleksi, peserta wajib sudah memiliki SIM dari Indonesia terlebih dahulu dan masa berlakunya harus diperhatikan — apabila masa berlaku SIM tinggal 3 bulan lagi sebelum berangkat ke Jepang, maka tidak diperbolehkan.\n\nSemua yang akan mengambil SIM motor/mobil di Jepang sebaiknya mempelajari modulnya sejak dari tanah air (tersedia dalam Bahasa Jepang dan English). Ujian teori SIM di Jepang juga dapat diambil menggunakan Bahasa Jepang maupun English, dan selain ujian tertulis juga terdapat ujian praktik mengemudi.") }}</div>
                </details>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Apabila lulus wawancara Yomiuri Shinbun, apakah nantinya harus mencari apartemen di Jepang sendiri atau harus homestay?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __("Tentu saja tidak. Setiap perusahaan koran yang memberikan beasiswa ini akan mengatur di mana para calon penerima beasiswa tinggal, sehingga tidak perlu khawatir atau mencari sendiri.\n\nNamun, apabila kelak setelah 1 tahun berkuliah Anda sudah paham tentang kehidupan di Jepang, Anda boleh mencari apartemen sendiri sesuai kemampuan finansial. Tidak ada program homestay karena Anda akan tinggal selama 2 tahun di Jepang, sehingga semuanya tinggal di apartemen umum.") }}</div>
                </details>
            </div>

            <!-- Kategori 3: Pertanyaan Umum Bekerja & Tinggal di Jepang -->
            <div class="faq-category-title">
                <i class="fas fa-briefcase" style="color: #2563eb;"></i>
                <span>{{ __('Pertanyaan Umum Bekerja & Tinggal di Jepang') }}</span>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Apakah LPK mencarikan apartemen di Jepang?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __("Tugas LPK ialah mendidik Bahasa Jepang bagi calon pekerja atau mahasiswa ke Jepang, mempersiapkan kandidat menghadapi interview kerja maupun kuliah, serta memiliki jaringan untuk mendapatkan job dan memperkenalkannya kepada siswa.\n\nSebaliknya, pihak Jepang — dalam hal ini agensi perekrutan Jepang seperti Toroku Shien Kikan (TSK), Kumiai, atau Haken Kaisha — yang bertugas melayani pekerja asing setibanya di Jepang. Layanan tersebut meliputi penjemputan di bandara, konsultasi apartemen, pendampingan pengurusan KTP Jepang, pembukaan rekening bank di Jepang, hingga mengantar ke perusahaan/sekolah dan ke apartemen baru.") }}</div>
                </details>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Apakah sulit mendapatkan makanan halal di Jepang?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __("Sebenarnya saat sudah tinggal di Jepang, justru sangat mudah mendapatkan daging halal maupun bahan makanan berlabel halal. Di berbagai kota di Jepang tersedia toko seperti Asian Halal Mart dan Gyoumu Super (carilah yang berdekatan dengan kampus negeri karena biasanya banyak mahasiswa atau keluarga asing tinggal di sekitarnya, sehingga tersedia produk olahan daging sapi, ayam, dan camilan berlabel halal), atau bisa mengunjungi Don Quijote (dibaca \"Dongki Hote\") yang menjual berbagai makanan dari beragam negara.\n\nApabila tempat tinggal Anda tidak dekat dengan kota-kota besar, produk halal juga tetap mudah dibeli melalui aplikasi belanja online.") }}</div>
                </details>
            </div>

            <div class="faq-item">
                <details>
                    <summary>
                        <span>{{ __('Apakah lulusan Hubungan Internasional di Indonesia bisa bekerja di Jepang?') }}</span>
                        <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-answer">{{ __("Siapa pun bisa bekerja di Jepang asalkan memiliki kemampuan Bahasa Jepang sesuai syarat. Misalnya, lulusan S1 Teknik wajib memiliki sertifikat JLPT/NAT-Test setara level N3 (level bisnis), sedangkan lulusan S1 non-teknik wajib memiliki level N2 karena bekerja di bidang servis/layanan yang membutuhkan kemampuan Bahasa Jepang tinggi.\n\nPeluang kerja bagi lulusan Hubungan Internasional sangat banyak, antara lain di bidang perhotelan, staf lounge bandara di Jepang, staf marketing, pariwisata (tourism), dan masih banyak lagi.") }}</div>
                </details>
            </div>

        </div>
    </section>

@endsection

