@extends('layouts.app')

@section('meta_title', __('Program Pelatihan | LPK Kiseki Indonesia'))
@section('meta_description', __('Pilihan program LPK Kiseki Indonesia: Sekolah Bahasa di Shizuoka & Osaka (Mandiri/Beasiswa), Magang (Ikuseishuro) & Pekerja Berketerampilan Khusus (TG/SSW), dan Visa Engineering Jepang.'))

@section('content')
    <div class="page-header"
        style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop');">
        <h1>{{ __('Program Pelatihan') }}</h1>
    </div>

    <section>
        <style>
            .programs-page-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 2.2rem;
                align-items: stretch;
            }
            .program-detail-card {
                display: flex;
                flex-direction: column;
                border: 1px solid #f1f5f9;
                border-radius: 24px;
                padding: 2rem 1.85rem;
                position: relative;
                overflow: hidden;
                box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
                transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
                background: #ffffff;
            }
            .program-detail-card:hover {
                transform: translateY(-8px);
            }
            .program-detail-card.theme-green:hover {
                box-shadow: 0 22px 45px rgba(34, 197, 94, 0.14);
                border-color: rgba(34, 197, 94, 0.3);
            }
            .program-detail-card.theme-blue:hover {
                box-shadow: 0 22px 45px rgba(59, 130, 246, 0.14);
                border-color: rgba(59, 130, 246, 0.3);
            }
            .program-detail-card.theme-amber:hover {
                box-shadow: 0 22px 45px rgba(245, 158, 11, 0.14);
                border-color: rgba(245, 158, 11, 0.3);
            }
            .program-img-wrap {
                position: relative;
                width: 100%;
                height: 205px;
                border-radius: 16px;
                overflow: hidden;
                margin-bottom: 1.35rem;
                box-shadow: 0 8px 22px rgba(15, 23, 42, 0.1);
            }
            .program-img-wrap img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.45s ease;
            }
            .program-detail-card:hover .program-img-wrap img {
                transform: scale(1.05);
            }
            .program-img-badge {
                position: absolute;
                top: 12px;
                left: 12px;
                padding: 0.35rem 0.85rem;
                border-radius: 999px;
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.5px;
                text-transform: uppercase;
                backdrop-filter: blur(8px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }
            .program-detail-title {
                font-family: 'Inter', sans-serif;
                font-size: 1.22rem;
                line-height: 1.42;
                font-weight: 800;
                margin-bottom: 0.9rem;
                color: #0f172a;
                text-align: center;
                min-height: 3.4rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .program-desc-text {
                color: #475569;
                font-size: 0.93rem;
                line-height: 1.65;
                margin-bottom: 1rem;
                text-align: left;
            }
            .program-check-list {
                list-style: none;
                padding: 0;
                margin: 0 0 1.2rem 0;
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                text-align: left;
            }
            .program-check-list li {
                display: flex;
                align-items: flex-start;
                gap: 9px;
                font-size: 0.91rem;
                color: #334155;
                line-height: 1.5;
                font-weight: 500;
            }
            .program-check-list li i {
                margin-top: 3px;
                flex-shrink: 0;
            }
            .program-info-box {
                border-radius: 16px;
                padding: 1.15rem 1.15rem;
                margin-top: auto;
                text-align: left;
            }
            .program-box-heading {
                font-family: 'Inter', sans-serif;
                font-size: 0.95rem;
                font-weight: 700;
                color: #0f172a;
                margin: 0 0 0.75rem 0;
                display: flex;
                align-items: center;
                gap: 7px;
            }
            .program-numbered-list {
                list-style: none;
                padding: 0;
                margin: 0;
                display: flex;
                flex-direction: column;
                gap: 0.6rem;
            }
            .program-numbered-list li {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                font-size: 0.89rem;
                line-height: 1.5;
                color: #334155;
                font-weight: 500;
            }
            .num-badge {
                width: 22px;
                height: 22px;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.75rem;
                font-weight: 800;
                flex-shrink: 0;
                margin-top: 1px;
            }
            .program-req-list {
                list-style: none;
                padding: 0;
                margin: 0;
                display: flex;
                flex-direction: column;
                gap: 0.48rem;
            }
            .program-req-list li {
                display: flex;
                align-items: flex-start;
                gap: 8px;
                font-size: 0.87rem;
                line-height: 1.5;
                color: #334155;
            }
            .program-req-list li::before {
                content: '•';
                color: #2563eb;
                font-weight: 800;
                font-size: 1.1rem;
                line-height: 1.2;
                flex-shrink: 0;
            }
            .engineer-fields-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 0.6rem;
                margin-bottom: 1.25rem;
            }
            .engineer-field-chip {
                display: flex;
                align-items: center;
                gap: 8px;
                background: #fffbeb;
                border: 1px solid #fde68a;
                border-radius: 12px;
                padding: 0.55rem 0.7rem;
                font-size: 0.86rem;
                font-weight: 600;
                color: #1e293b;
                line-height: 1.3;
                text-align: left;
            }
            .engineer-field-chip.full-span {
                grid-column: span 2;
            }
            @media (max-width: 1080px) {
                .programs-page-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 1.5rem;
                }
            }
            @media (max-width: 768px) {
                .programs-page-grid {
                    grid-template-columns: 1fr;
                    gap: 1.6rem;
                }
                .program-detail-card {
                    padding: 1.5rem 1.3rem;
                    border-radius: 20px;
                }
                .program-img-wrap {
                    height: 185px;
                    margin-bottom: 1.1rem;
                }
                .program-detail-title {
                    font-size: 1.14rem;
                    min-height: auto;
                    margin-bottom: 0.75rem;
                }
                .program-info-box {
                    padding: 1rem;
                }
            }
            @media (max-width: 420px) {
                .engineer-fields-grid {
                    grid-template-columns: 1fr;
                }
                .engineer-field-chip.full-span {
                    grid-column: span 1;
                }
            }
        </style>

        <h2 class="section-title" data-aos="fade-up">{{ __('Pilihan Program Kiseki') }}</h2>
        <div class="programs-page-grid">
            <!-- Card 1 -->
            <div class="program-detail-card theme-green" data-aos="fade-up" data-aos-delay="100">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, #22c55e, #16a34a);"></div>

                <div class="program-img-wrap">
                    <img src="https://images.unsplash.com/photo-1528164344705-47542687000d?q=80&w=2092&auto=format&fit=crop" alt="Sekolah Bahasa">
                    <span class="program-img-badge" style="background: rgba(255, 255, 255, 0.92); color: #15803d;">
                        <i class="fas fa-graduation-cap"></i> {{ __('Studi di Jepang') }}
                    </span>
                </div>

                <h3 class="program-detail-title">
                    {{ __('Sekolah Bahasa di Shizuoka dan Osaka (Mandiri/Beasiswa)') }}
                </h3>

                <div style="flex: 1; display: flex; flex-direction: column;">
                    <p class="program-desc-text">
                        {{ __('Belajar bahasa 2 tahun di Jepang untuk persiapan universitas atau bekerja di Jepang. Cocok bagi Anda yang ingin menguasai bahasa Jepang secara menyeluruh untuk keperluan studi maupun kerja.') }}
                    </p>

                    <ul class="program-check-list">
                        <li><i class="fas fa-check-circle" style="color: #22c55e;"></i>
                            <span>{{ __('Materi tata bahasa (Bunpou)') }}</span></li>
                        <li><i class="fas fa-check-circle" style="color: #22c55e;"></i>
                            <span>{{ __('Kosakata (Goi) & Huruf Kanji') }}</span></li>
                        <li><i class="fas fa-check-circle" style="color: #22c55e;"></i>
                            <span>{{ __('Percakapan (Kaiwa)') }}</span></li>
                        <li><i class="fas fa-check-circle" style="color: #22c55e;"></i>
                            <span>{{ __('Latihan pendengaran (Choukai)') }}</span></li>
                        <li><i class="fas fa-check-circle" style="color: #22c55e;"></i>
                            <span>{{ __('Kelas JLPT N3-N1 Online') }}</span></li>
                    </ul>

                    <div class="program-info-box" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <ol class="program-numbered-list" style="margin-bottom: 0.9rem;">
                            <li>
                                <span class="num-badge" style="background: #dcfce7; color: #15803d;">1</span>
                                <span>{{ __('Belajar bahasa Jepang sesuai dengan level (N4-N1)') }}</span>
                            </li>
                            <li>
                                <span class="num-badge" style="background: #dcfce7; color: #15803d;">2</span>
                                <span>{{ __('Materi pembelajaran N4-N3 dengan guru native Jepang') }}</span>
                            </li>
                            <li>
                                <span class="num-badge" style="background: #dcfce7; color: #15803d;">3</span>
                                <span>{{ __('Sekolah di Shizuoka dan Osaka') }}</span>
                            </li>
                        </ol>

                        <div style="background: #f0fdf4; border-left: 4px solid #22c55e; padding: 0.7rem 0.9rem; border-radius: 10px; font-size: 0.83rem; color: #166534; font-style: italic; line-height: 1.5;">
                            <i class="fas fa-info-circle" style="margin-right: 4px; font-style: normal;"></i>
                            {{ __('*Tersedia beasiswa koran untuk lulusan S1 Teknik (detail informasi bisa menghubungi LPK)') }}
                        </div>
                    </div>
                </div>

                <a href="{{ route('register', ['program' => 'Sekolah Bahasa di Shizuoka dan Osaka (Mandiri/Beasiswa)']) }}" class="btn premium-btn"
                    style="background: linear-gradient(135deg, #22c55e, #16a34a); border: none; width: 100%; padding: 0.95rem; margin-top: 1.35rem; border-radius: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.35); text-transform: uppercase; color: white; text-align: center;">{{ __('Pendaftaran') }}</a>
            </div>

            <!-- Card 2 -->
            <div class="program-detail-card theme-blue" data-aos="fade-up" data-aos-delay="200">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>

                <div class="program-img-wrap">
                    <img src="{{ asset('images/magang&tg.jpg') }}" alt="Magang & TG">
                    <span class="program-img-badge" style="background: rgba(255, 255, 255, 0.92); color: #1d4ed8;">
                        <i class="fas fa-briefcase"></i> {{ __('Pemagangan & SSW') }}
                    </span>
                </div>

                <h3 class="program-detail-title">
                    {{ __('MAGANG (Ikuseishuro) dan Pekerja Berketerampilan Khusus (TG)') }}
                </h3>

                <div style="flex: 1; display: flex; flex-direction: column;">
                    <p class="program-desc-text">
                        {{ __('Calon peserta magang dan pekerja berketerampilan khusus di Jepang. Kami melatih tidak hanya bahasa, tetapi juga fisik, mental, dan kedisiplinan kerja ala Jepang.') }}
                    </p>

                    <ul class="program-check-list">
                        <li><i class="fas fa-check-circle" style="color: #3b82f6;"></i>
                            <span>{{ __('Bahasa Jepang Dasar (N5-N3)') }}</span></li>
                        <li><i class="fas fa-check-circle" style="color: #3b82f6;"></i>
                            <span>{{ __('Pendidikan Fisik & Mental (FMD)') }}</span></li>
                        <li><i class="fas fa-check-circle" style="color: #3b82f6;"></i>
                            <span>{{ __('Budaya Kerja Jepang (Hourensou)') }}</span></li>
                        <li><i class="fas fa-check-circle" style="color: #3b82f6;"></i>
                            <span>{{ __('Persiapan Wawancara') }}</span></li>
                    </ul>

                    <div class="program-info-box" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <h4 class="program-box-heading">
                            <i class="fas fa-clipboard-check" style="color: #2563eb;"></i> {{ __('Syarat Pendaftaran:') }}
                        </h4>
                        <ul class="program-req-list">
                            <li><span>{{ __('Usia 18 - 35 tahun+') }}</span></li>
                            <li><span>{{ __('Pendidikan min. SMA/SMK sederajat') }}</span></li>
                            <li><span>{{ __('Lulus ujian JFT-Basic A2 atau JLPT N4-N2 (khusus TG/SSW)') }}</span></li>
                            <li><span>{{ __('Bagi eks-magang, melampirkan sertifikat JITCO/Senmonkyuu') }}</span></li>
                            <li><span>{{ __('Mengumpulkan dokumen asli Akta, KK, Ijazah SD - SMA') }}</span></li>
                            <li><span>{{ __('Tinggi badan min. 160cm (L) / 150cm (P) & BB ideal') }}</span></li>
                            <li><span>{{ __('Tidak bertato, tidak buta warna, serta sehat fisik, jasmani, dan rohani') }}</span></li>
                            <li><span>{{ __('Mendapat izin resmi dari orang tua / wali') }}</span></li>
                        </ul>
                    </div>
                </div>

                <a href="{{ route('register', ['program' => 'MAGANG (Ikuseishuro) dan Pekerja Berketerampilan Khusus (TG)']) }}" class="btn premium-btn"
                    style="background: linear-gradient(135deg, #3b82f6, #2563eb); border: none; width: 100%; padding: 0.95rem; margin-top: 1.35rem; border-radius: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.35); text-transform: uppercase; color: white; text-align: center;">{{ __('Pendaftaran') }}</a>
            </div>

            <!-- Card 3 -->
            <div class="program-detail-card theme-amber" data-aos="fade-up" data-aos-delay="300">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>

                <div class="program-img-wrap">
                    <img src="{{ asset('images/Engineering.jpg') }}" alt="Engineering">
                    <span class="program-img-badge" style="background: rgba(255, 255, 255, 0.92); color: #b45309;">
                        <i class="fas fa-user-cog"></i> {{ __('Visa Engineer') }}
                    </span>
                </div>

                <h3 class="program-detail-title">
                    {{ __('Engineering') }}
                </h3>

                <div style="flex: 1; display: flex; flex-direction: column;">
                    <p class="program-desc-text" style="font-weight: 600; color: #334155; margin-bottom: 0.75rem;">
                        {{ __('Program pelatihan khusus untuk pekerja visa engineer bidang :') }}
                    </p>

                    <div class="engineer-fields-grid">
                        <div class="engineer-field-chip">
                            <span class="num-badge" style="background: #fef3c7; color: #b45309;">1</span>
                            <span>{{ __('IT') }}</span>
                        </div>
                        <div class="engineer-field-chip">
                            <span class="num-badge" style="background: #fef3c7; color: #b45309;">2</span>
                            <span>{{ __('Otomotif') }}</span>
                        </div>
                        <div class="engineer-field-chip">
                            <span class="num-badge" style="background: #fef3c7; color: #b45309;">3</span>
                            <span>{{ __('Arsitek') }}</span>
                        </div>
                        <div class="engineer-field-chip">
                            <span class="num-badge" style="background: #fef3c7; color: #b45309;">4</span>
                            <span>{{ __('Sipil') }}</span>
                        </div>
                        <div class="engineer-field-chip">
                            <span class="num-badge" style="background: #fef3c7; color: #b45309;">5</span>
                            <span>{{ __('Elektro') }}</span>
                        </div>
                        <div class="engineer-field-chip full-span">
                            <span class="num-badge" style="background: #fef3c7; color: #b45309;">6</span>
                            <span>{{ __('Penerjemah Bahasa Jepang') }}</span>
                        </div>
                    </div>

                    <div class="program-info-box" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <h4 class="program-box-heading">
                            <i class="fas fa-user-check" style="color: #d97706;"></i> {{ __('Syarat:') }}
                        </h4>
                        <ol class="program-numbered-list">
                            <li>
                                <span class="num-badge" style="background: #fef3c7; color: #b45309;">1</span>
                                <span>{{ __('Freshgraduate (pengalaman PKL atau aktual di perusahaan)') }}</span>
                            </li>
                            <li>
                                <span class="num-badge" style="background: #fef3c7; color: #b45309;">2</span>
                                <span>{{ __('Eks magang HARUS S1') }}</span>
                            </li>
                            <li>
                                <span class="num-badge" style="background: #fef3c7; color: #b45309;">3</span>
                                <span>{{ __('Pendidikan minimal D4/S1 (Teknik)') }}</span>
                            </li>
                        </ol>
                    </div>
                </div>

                <a href="{{ route('register', ['program' => 'Engineering']) }}" class="btn premium-btn"
                    style="background: linear-gradient(135deg, #f59e0b, #d97706); border: none; width: 100%; padding: 0.95rem; margin-top: 1.35rem; border-radius: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.35); text-transform: uppercase; color: white; text-align: center;">{{ __('Pendaftaran') }}</a>
            </div>
        </div>
    </section>

    <section style="background-color: var(--light-bg); padding-top: 4rem; padding-bottom: 5rem;">
        <h2 class="section-title" data-aos="fade-up" style="margin-bottom: 3rem;">{{ __('Layanan Khusus Kami') }}</h2>

        <div style="display: flex; justify-content: center; padding: 0 0.5rem;" data-aos="fade-up" data-aos-delay="100">
            <div style="background: linear-gradient(135deg, #eab308 0%, #d97706 100%); border-radius: 24px; padding: clamp(2rem, 5vw, 3.5rem) clamp(1.25rem, 4vw, 2rem); text-align: center; color: white; max-width: 850px; width: 100%; box-shadow: 0 20px 40px rgba(234, 179, 8, 0.25); transition: transform 0.4s ease, box-shadow 0.4s ease; position: relative; overflow: hidden;"
                onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px rgba(234, 179, 8, 0.35)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 40px rgba(234, 179, 8, 0.25)';">

                <!-- Dekorasi background -->
                <div
                    style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;">
                </div>
                <div
                    style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;">
                </div>

                <div
                    style="background: rgba(255,255,255,0.2); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; backdrop-filter: blur(10px); border: 2px solid rgba(255,255,255,0.3); position: relative; z-index: 2; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                    <i class="fas fa-laptop-house" style="font-size: 2.5rem; color: white;"></i>
                </div>

                <span
                    style="display: inline-block; padding: 0.4rem 1.2rem; background: white; color: #d97706; font-size: 0.8rem; border-radius: 20px; font-weight: 800; margin-bottom: 1.5rem; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); position: relative; z-index: 2;">{{ __('EKSKLUSIF KELAS ONLINE') }}</span>

                <h3
                    style="font-size: clamp(1.8rem, 4vw, 2.2rem); color: white; margin-bottom: 1rem; font-weight: 800; position: relative; z-index: 2; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    {{ __('Persiapan JLPT N3 - N1') }}</h3>

                <p
                    style="font-size: 1.05rem; color: rgba(255,255,255,0.95); max-width: 650px; margin: 0 auto 2.5rem; line-height: 1.7; position: relative; z-index: 2;">
                    {{ __('Selain program reguler, KISEKI INDONESIA juga menyediakan kelas eksklusif tingkat lanjut. Dapatkan bimbingan intensif persiapan ujian JLPT N3 hingga N1 secara daring. Solusi sempurna untuk meraih skor tinggi di mana saja dengan waktu yang fleksibel.') }}
                </p>

                <div
                    style="display: flex; justify-content: center; flex-wrap: wrap; gap: 1rem; position: relative; z-index: 2;">
                    <div style="background: rgba(0,0,0,0.15); padding: 1.2rem; border-radius: 12px; backdrop-filter: blur(5px); flex: 1; min-width: 150px; border: 1px solid rgba(255,255,255,0.2); transition: transform 0.3s;"
                        onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                        <i class="fas fa-chalkboard-teacher"
                            style="font-size: 1.8rem; margin-bottom: 0.8rem; color: #fef08a;"></i>
                        <h4 style="font-size: 0.95rem; margin: 0; color: white; font-weight: 600;">{{ __('Tutor Expert') }}</h4>
                    </div>
                    <div style="background: rgba(0,0,0,0.15); padding: 1.2rem; border-radius: 12px; backdrop-filter: blur(5px); flex: 1; min-width: 150px; border: 1px solid rgba(255,255,255,0.2); transition: transform 0.3s;"
                        onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                        <i class="fas fa-book-open" style="font-size: 1.8rem; margin-bottom: 0.8rem; color: #fef08a;"></i>
                        <h4 style="font-size: 0.95rem; margin: 0; color: white; font-weight: 600;">{{ __('Materi Terpadu') }}</h4>
                    </div>
                    <div style="background: rgba(0,0,0,0.15); padding: 1.2rem; border-radius: 12px; backdrop-filter: blur(5px); flex: 1; min-width: 150px; border: 1px solid rgba(255,255,255,0.2); transition: transform 0.3s;"
                        onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                        <i class="fas fa-clock" style="font-size: 1.8rem; margin-bottom: 0.8rem; color: #fef08a;"></i>
                        <h4 style="font-size: 0.95rem; margin: 0; color: white; font-weight: 600;">{{ __('Waktu Fleksibel') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

