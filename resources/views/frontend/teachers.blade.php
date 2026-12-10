@extends('layouts.app')

@section('meta_title', __('Profil Staff & Pengajar | LPK Kiseki Indonesia'))
@section('meta_description', __('Tim pimpinan, instruktur bahasa Jepang bersertifikat, dan staff profesional LPK Kiseki Indonesia Bandung.'))

@section('content')
    <div class="page-header" style="background: #1a1a1a;">
        <h1>{{ __('Profil Staff Kami') }}</h1>
    </div>

    <style>
        .bg-staff {
            background-image: linear-gradient(rgba(249, 249, 249, 0.85), rgba(249, 249, 249, 0.85)), url('{{ asset('images/Foto Staff.JPG') }}');
            background-size: cover, contain;
            background-position: center top;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-color: #f9f9f9;
            padding: 5rem 0;
            position: relative;
        }
        /* Perbaikan khusus layar HP Android/iOS */
        @media (max-width: 768px) {
            .bg-staff {
                background-attachment: scroll !important;
                background-size: cover, 100% auto !important;
                background-position: center top !important;
                padding: 3rem 0 !important;
            }
            .staff-container {
                padding: 0 1.25rem !important;
            }
            .staff-section-heading {
                font-size: 1.45rem !important;
                margin-bottom: 1.35rem !important;
            }
            .staff-modal {
                width: 94% !important;
                max-height: 88dvh !important;
                border-radius: 18px !important;
            }
        }
    </style>
    <section class="bg-staff">
        <div class="staff-container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem; position: relative;">

            <!-- Header Bagan seperti referensi -->
            <div
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; flex-wrap: wrap; gap: 1rem;">
                <div style="text-align: left;" data-aos="fade-right">
                    <h2
                        style="font-size: clamp(1.8rem, 5vw, 2.5rem); font-weight: 800; color: #000; line-height: 1.2; margin: 0;">
                        {{ __('STRUKTUR') }}</h2>
                    <h2
                        style="font-size: clamp(1.8rem, 5vw, 2.5rem); font-weight: 800; color: #000; line-height: 1.2; margin: 0;">
                        {{ __('ORGANISASI') }}</h2>
                </div>
                <div data-aos="fade-left" style="margin-left: auto;">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Kiseki"
                        style="width: clamp(80px, 15vw, 120px); height: clamp(80px, 15vw, 120px); border-radius: 50%; border: 4px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                </div>
            </div>

            <!-- Dewan Pimpinan -->
            <h3 class="staff-section-heading" style="text-align: center; font-size: 2rem; color: var(--dark-bg); margin-bottom: 2rem;" data-aos="fade-up">
                {{ __('Dewan Pimpinan') }}</h3>
            <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 2rem; margin-bottom: 4rem;">
                <!-- Pembina -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2.5rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="100"
                    onclick="openStaffModal('PROF. DR. APT. DIKY MUDHAKIR S.SI, M.SI, Ph.D', '{{ __('PEMBINA') }}', '{{ asset('images/Profil guru/Profil Diky.jpeg') }}', '<ul style=\'text-align:left; margin-top:0px; padding-left:20px;\'><li>{{ __('Lulusan Program Doktoral (S3), Fakultas Farmasi, Universitas Hokkaido') }}</li><li>{{ __('Dekan Fakultas Farmasi, Institut Teknologi Bandung (ITB)') }}</li><li>{{ __('Auditor Internal, Universitas Indonesia') }}</li><li>{{ __('Direktur Klinik yang dimiliki oleh Institut Teknologi Bandung (ITB)') }}</li><li>{{ __('Sejak tahun 2025 menjabat sebagai Dekan Fakultas Farmasi, Institut Teknologi Bandung (ITB)') }}</li></ul>')">
                    <div
                        style="width: 140px; height: 140px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Sachou Diky.jpeg') }}" alt="Prof. Dr. Diky Mudhakir"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: #475569; color: white; border-radius: 20px; font-size: 0.75rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('PEMBINA (理事長)') }}</span>
                    <h4 style="font-size: 1.2rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">PROF. DR. APT. DIKY MUDHAKIR
                        S.SI, M.SI, Ph.D</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;"><i class="fas fa-hand-pointer"></i>
                        {{ __('Klik untuk info profil') }}</p>
                </div>

                <!-- Direktur Utama -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2.5rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="200"
                    onclick="openStaffModal('ELLNOVIANTY NINE, M.HUM', '{{ __('DIREKTUR') }}', '{{ asset('images/Profil guru/Profil Novi.jpg') }}', '<ul style=\'text-align:left; margin-top:0px; padding-left:20px;\'><li>{{ __('Peneliti Program Doktoral (S3) Ilmu Lingkungan, Universitas Kyoto') }}</li><li>{{ __('Lulusan Program Pascasarjana Ilmu Lingkungan, Universitas Seika Kyoto') }}</li><li>{{ __('Lulusan Sekolah Bahasa Jepang, Shizuoka City International Kotoba Gakuin') }}</li><li>{{ __('Lulusan Fakultas Bahasa Jepang, Universitas Padjadjaran, Bandung') }}</li><li>{{ __('Lulus N1 sebanyak 3 kali') }}</li><li>{{ __('Anggota Steering Komite Pemkot Kyoto (2002-2004)') }}</li><li>{{ __('Penerjemah profesional Bahasa Jepang–Indonesia') }}</li><li>{{ __('Mantan staf JICA Indonesia') }}</li><li>{{ __('Sertifikasi BNSP: Kualifikasi 3 Bidang Pelatihan Kerja Dan Sertifikasi') }}</li></ul>')">
                    <div
                        style="width: 140px; height: 140px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Sachou Novi.jpg') }}" alt="Ellnovianty Nine, M.Hum"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: var(--accent-color); color: white; border-radius: 20px; font-size: 0.75rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('DIREKTUR LPK (社長)') }}</span>
                    <h4 style="font-size: 1.2rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">ELLNOVIANTY NINE, M.HUM</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;"><i class="fas fa-hand-pointer"></i>
                        {{ __('Klik untuk info profil') }}</p>
                </div>
            </div>

            <!-- Perekrutan -->
            <h3 class="staff-section-heading" style="text-align: center; font-size: 2rem; color: var(--dark-bg); margin-bottom: 2rem;" data-aos="fade-up">
                {{ __('Perekrutan') }}</h3>
            <div style="display: flex; justify-content: center; margin-bottom: 4rem;">
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="100"
                    onclick="openStaffModal('AWALUDIN', '{{ __('KABID. PEREKRUTAN DALAM NEGERI') }}', '{{ asset('images/Profil guru/Profil Awaludin.jpeg') }}', '{{ __('Bertugas melakukan sosialisasi dan perekrutan kandidat potensial dari berbagai sekolah, LPK binaan, maupun masyarakat umum.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Mantan peserta Program Pemagangan/Keterampilan Teknis di Jepang Tahun 1998–2001 Kyoto, Jepang') }}</li><li>{{ __('Bidang Elektronika dan Kelistrikan') }}</li><li>{{ __('Saat ini bekerja sebagai Manajer di PT PARAMOUNT') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Awaludin.jpeg') }}" alt="Awaludin"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: var(--primary-color); color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('KABID PEREKRUTAN (採用部長)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">AWALUDIN</h4>
                </div>
            </div>

            <!-- Tim Pendidikan -->
            <h3 class="staff-section-heading" style="text-align: center; font-size: 2rem; color: var(--dark-bg); margin-bottom: 2rem;" data-aos="fade-up">
                {{ __('Tim Pendidikan Bahasa Jepang') }}</h3>

            <div style="display: flex; justify-content: center; margin-bottom: 2rem;">
                <!-- Kepala Instruktur -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="100"
                    onclick="openStaffModal('TASHAISMIA PUSPITAWATI SUMITRA, S.S', '{{ __('KEPALA INSTRUKTUR BAHASA JEPANG') }}', '{{ asset('images/Profil guru/Profil Tasha.jpg') }}', '{{ __('Berpengalaman mengajar bahasa Jepang untuk program magang (Ginou Jisshuu) dan Tokutei Ginou. Fokus pada tata bahasa (Bunpou) dan percakapan praktis (Kaiwa).') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Certified JLPT N3') }}</li><li>{{ __('Sertifikasi BNSP: Kualifikasi 3 Bidang Pelatihan Kerja Dan Sertifikasi') }}</li><li>{{ __('Lulusan Sastra Jepang UNIKOM') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Tasha.jpeg') }}" alt="Tashaismia"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: var(--primary-color); color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('KEPALA INSTRUKTUR (主任講師)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">TASHAISMIA P.S., S.S</h4>
                </div>
            </div>

            <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 2rem; margin-bottom: 4rem;">
                <!-- Instruktur 3 - Ajeng -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 250px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="200"
                    onclick="openStaffModal('AJENG BELLA PRATIWI S.S', '{{ __('TIM PENDIDIKAN BAHASA JEPANG') }}', '{{ asset('images/Profil guru/Profil Ajeng.jpg') }}', '{{ __('Melatih huruf Kanji dan memperbanyak kosa kata (Goi) kandidat lewat metode yang mudah diingat.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Certified N4') }}</li><li>{{ __('Lulusan Sastra Jepang UNIKOM') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Ajeng.jpg') }}" alt="Ajeng"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: #9ca3af; color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('INSTRUKTUR (講師)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">AJENG BELLA PRATIWI S.S</h4>
                </div>

                <!-- Instruktur 2 - Keysha -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 250px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="300"
                    onclick="openStaffModal('KEYSHA AMANDA RAMDHANI', '{{ __('TIM PENDIDIKAN BAHASA JEPANG') }}', '{{ asset('images/Profil guru/Profil Kesha.jpeg') }}', '{{ __('Berfokus pada pengajaran pendengaran (Choukai) dan pemahaman budaya kerja Jepang (Hourensou) agar kandidat siap mental.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Certified JFT-Basic A2') }}</li><li>{{ __('Sertifikasi SSW Kaigo') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Kesha.jpeg') }}" alt="Keysha"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: #9ca3af; color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('INSTRUKTUR (講師)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">KEYSHA AMANDA R.</h4>
                </div>

                <!-- Instruktur 1 - Faiz -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 250px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="400"
                    onclick="openStaffModal('TUBAGUS FAIZ AFIF', '{{ __('TIM PENDIDIKAN BAHASA JEPANG') }}', '{{ asset('images/Profil guru/Profil Faiz.jpg') }}', '{{ __('Membantu persiapan siswa dalam menghadapi ujian JLPT/JFT-Basic serta membimbing latihan simulasi wawancara dengan User Jepang.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Certified N3') }}</li><li>{{ __('Sertifikasi SSW Perhotelan') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Faiz.jpeg') }}" alt="Tubagus Faiz"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: #9ca3af; color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('INSTRUKTUR (講師)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">TUBAGUS FAIZ AFIF</h4>
                </div>
            </div>

            <!-- Administrasi & Humas -->
            <h3 class="staff-section-heading" style="text-align: center; font-size: 2rem; color: var(--dark-bg); margin-bottom: 2rem;" data-aos="fade-up">
                {{ __('Administrasi & IT') }}</h3>

            <div style="display: flex; justify-content: center; margin-bottom: 2rem;">
                <!-- Kepala Admin -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="100"
                    onclick="openStaffModal('ELZA PUTRI KHOIRUNNISA, S.M', '{{ __('KEPALA ADMINISTRASI-KEUANGAN') }}', '{{ asset('images/Profil guru/Profil Elza.jpg') }}', '{{ __('Mengatur seluruh lalu lintas keuangan lembaga dan memastikan administrasi siswa tercatat secara rapi dan profesional.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Sertifikasi BNSP Metedologi Pelatihan (Penyelenggara Pelatihan)') }}</li><li>{{ __('Lulusan UNISBA - Jurusan Akuntansi Perusahaan') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Elza.png') }}" alt="Elza"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: var(--primary-color); color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('KEPALA ADMIN (管理主任)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">ELZA PUTRI K., S.M</h4>
                </div>
            </div>

            <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 2rem; margin-bottom: 4rem;">
                <!-- Admin Humas 2 - Mulki -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="200"
                    onclick="openStaffModal('MUHAMAD MULKI MUALIM', '{{ __('TIM ADMIN-HUMAS') }}', '{{ asset('images/Profil guru/Profil Mulki.jpeg') }}', '{{ __('Mengelola konten foto dan video untuk media sosial Instagram Kiseki Indonesia.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Certified JFT-Basic A2') }}</li><li>{{ __('Sertifikasi SSW Kaigo') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Mulki.jpeg') }}" alt="Mulki"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: #9ca3af; color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('TIM ADMIN (管理スタッフ)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">MUHAMAD MULKI M.</h4>
                </div>

                <!-- IT - Rizki -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="300"
                    onclick="openStaffModal('RIZKI ABI YUZA S.I', '{{ __('TIM IT') }}', '{{ asset('images/Profil guru/Profile Yuza.jpeg') }}', '{{ __('Menangani pengelolaan infrastruktur teknologi informasi, pengembangan sistem, dan dukungan teknis operasional lembaga.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Certified JFT-Basic A2') }}</li><li>{{ __('Certified Ethical Hacker') }}</li><li>{{ __('Lulusan Universitas Gunadarma') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Yuza.jpeg') }}" alt="Yuza"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: #9ca3af; color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('TIM IT (ITチーム)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">RIZKI ABI YUZA S.I</h4>
                </div>

                <!-- Admin Humas 1 - Esa -->
                <div style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 280px;"
                    onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';"
                    data-aos="fade-up" data-aos-delay="400"
                    onclick="openStaffModal('EEP SAEPULOH', '{{ __('TIM ADMIN-HUMAS') }}', '{{ asset('images/Profil guru/Profil Esa.jpeg') }}', '{{ __('Menjembatani komunikasi antara Kiseki dengan pihak luar, menyebarkan informasi publik, dan mengelola media sosial lembaga.') }}<ul style=\'text-align:left; margin-top:10px; padding-left:20px;\'><li>{{ __('Certified JFT-Basic A2') }}</li><li>{{ __('Sertifikasi SSW Kaigo') }}</li></ul>')">
                    <div
                        style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1.5rem; border: 4px solid var(--light-bg); box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/Profil guru/Esa.jpeg') }}" alt="Eep"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span
                        style="display: inline-block; padding: 0.3rem 1rem; background: #9ca3af; color: white; border-radius: 20px; font-size: 0.7rem; font-weight: bold; margin-bottom: 1rem; letter-spacing: 1px;">{{ __('TIM HUMAS (広報チーム)') }}</span>
                    <h4 style="font-size: 1.1rem; margin: 0 0 0.5rem 0; color: var(--dark-bg);">EEP SAEPULOH</h4>
                </div>
            </div>

        </div>
    </section>

    <!-- Modal Struktur Organisasi -->
    <div class="staff-modal-overlay" id="staffModal" onclick="closeStaffModal(event)">
        <div class="staff-modal" onclick="event.stopPropagation()">
            <button class="staff-modal-close" onclick="closeStaffModal()">&times;</button>
            <div class="staff-modal-left">
                <img id="modalImg" src="" alt="Foto Staf" style="display: none;">
                <div id="modalEmptyImg" style="width: 100%; height: 100%; background: #f0f0f0; display: none;"></div>
            </div>
            <div class="staff-modal-right">
                <h3 id="modalName">Nama Staf</h3>
                <p class="staff-role" id="modalRole">JABATAN</p>
                <p class="staff-desc" id="modalDesc">Deskripsi profil akan ditampilkan di sini.</p>
            </div>
        </div>
    </div>

    <script>
        function openStaffModal(name, role, imgSrc, desc) {
            document.getElementById('modalName').textContent = name;
            document.getElementById('modalRole').textContent = role;
            document.getElementById('modalDesc').innerHTML = desc;

            const imgEl = document.getElementById('modalImg');
            const emptyEl = document.getElementById('modalEmptyImg');

            if (imgSrc && imgSrc.trim() !== '') {
                imgEl.src = imgSrc;
                imgEl.style.display = 'inline-block';
                emptyEl.style.display = 'none';
            } else {
                imgEl.style.display = 'none';
                emptyEl.style.display = 'block';
            }

            const modal = document.getElementById('staffModal');
            modal.classList.add('active');
        }

        function closeStaffModal(e) {
            if (e && e.target !== document.getElementById('staffModal') && e.target.className !== 'staff-modal-close') {
                return; // Klik di dalam kotak tidak menutup
            }
            document.getElementById('staffModal').classList.remove('active');
        }
    </script>
@endsection

