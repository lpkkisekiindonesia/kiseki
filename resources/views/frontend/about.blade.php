@extends('layouts.app')

@section('meta_title', __('Tentang Kami | LPK Kiseki Indonesia'))
@section('meta_description', __('Mengenal Yayasan & LPK Kiseki Indonesia di Bandung: sejarah, visi misi, legalitas resmi, dan komitmen pelatihan bahasa serta penempatan kerja ke Jepang.'))

@section('content')
    <div class="page-header"
        style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('{{ asset('images/Kiseki.png') }}');">
        <h1>{{ __('Tentang LPK Kiseki  Indonesia') }}</h1>
    </div>

    <section style="max-width: 1200px; margin: 0 auto; text-align: center;" data-aos="fade-up">
        <h2 class="section-title" style="margin-bottom: 1rem;">{{ __('YAYASAN & LPK KISEKI INDONESIA') }}</h2>

        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 1.5rem; margin-bottom: 2.5rem;">
            <!-- Instagram Box -->
            <a href="https://www.instagram.com/kisein1" target="_blank"
                style="background: white; padding: 1rem 1.5rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; gap: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; text-decoration: none; transition: 0.3s;"
                onmouseover="this.style.borderColor='#E1306C'; this.style.boxShadow='0 4px 15px rgba(225,48,108,0.2)'"
                onmouseout="this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.05)'">
                <i class="fab fa-instagram" style="font-size: 3rem; color: #E1306C;"></i>
                <div style="text-align: left;">
                    <p
                        style="margin: 0 0 0.2rem 0; color: #000; font-size: 1.1rem; font-weight: bold; font-family: sans-serif;">
                        {{ __('Ikuti Kami') }}
                    </p>
                    <p style="margin: 0; color: #E1306C; font-size: 1rem; font-family: sans-serif;">
                        @kisein1
                    </p>
                </div>
            </a>

            <!-- Sertifikat Box -->
            <div
                style="background: var(--light-bg); padding: 1.5rem 2rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; text-align: center;">
                <div>
                    <p
                        style="margin: 0 0 0.5rem 0; color: #000; font-weight: bold; font-size: 1.2rem; font-family: sans-serif;">
                        {{ __('PERIZINAN BERUSAHA BERBASIS RISIKO') }}
                    </p>
                    <p style="margin: 0; color: #000; font-weight: bold; font-size: 1.2rem; font-family: sans-serif;">
                        {{ __('SERTIFIKAT STANDAR : 12540002522290002') }}
                    </p>
                </div>
            </div>

            <!-- VIN Box -->
            <div
                style="background: white; padding: 1rem 1.5rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; gap: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; text-align: left;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=2307327303&color=18436B"
                    alt="Barcode VIN" style="width: 75px; height: 75px;">
                <div>
                    <p style="margin: 0 0 0.2rem 0; color: #002244; font-size: 1.3rem; font-family: sans-serif;">
                        {{ __('Nomor VIN') }}
                    </p>
                    <p style="margin: 0; color: #8F9BA6; font-size: 1.3rem; font-family: sans-serif;">
                        2307327303
                    </p>
                </div>
            </div>
        </div>

        <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); margin-bottom: 2rem;">
            {{ __('LPK KISEKI INDONESIA (Lembaga Pelatihan Kerja) didirikan dengan dedikasi penuh untuk menjembatani tenaga kerja berbakat Indonesia dengan peluang luar biasa di Jepang. Kanji dari KISEKI yang benar adalah 奇跡 (きせき) = keajaiban / mukjizat / miracle. Contoh: 奇跡が起きる (きせきがおきる) = terjadi sebuah keajaiban. Kami percaya bahwa melalui usaha keras, setiap siswa kami dapat menciptakan keajaiban kesuksesan mereka sendiri.') }}
        </p>
        <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted);">
            {{ __('Dengan kurikulum yang disusun khusus sesuai standar bahasa dan budaya kerja Jepang, kami tidak hanya mengajarkan tata bahasa, tetapi juga etos kerja, disiplin, dan pemahaman budaya yang mendalam.') }}
        </p>
    </section>

    <section style="background-color: var(--light-bg); padding-top: 2rem;">
        <div style="max-width: 1000px; margin: 0 auto;" data-aos="fade-up">
            <div
                style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: var(--shadow); margin-bottom: 4rem;">
                <h3 style="font-size: 1.5rem; color: var(--dark-bg); margin-bottom: 1rem;">{{ __('Sejarah & Pengalaman') }}
                </h3>
                <p
                    style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); text-align: justify; margin-bottom: 1.2rem;">
                    {{ __('Pada tahun 2019, virus corona mulai menyebar dan banyak orang di seluruh dunia kehilangan pekerjaan serta terpaksa tinggal di rumah. Banyak orang yang kehilangan nyawa, keluarga, dan pekerjaan akibat penyakit ini.') }}
                </p>

                <p
                    style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); text-align: justify; margin-bottom: 1.2rem;">
                    {{ __('Untuk membantu masyarakat dan agar waktu di rumah dapat digunakan secara menyenangkan dan bermanfaat, kami memulai kelas online bahasa Jepang bagi berbagai kalangan, mulai dari siswa sekolah dasar hingga orang dewasa yang memiliki minat terhadap bahasa Jepang. Program ini mendapat respons yang sangat baik. Selain itu, setelah kami membagikan informasi mengenai pembelajaran bahasa Jepang online ini melalui media sosial, kami juga melayani berbagai peserta, mulai dari pelajar Indonesia yang belajar di Jepang hingga peserta magang yang sedang menjalani program pelatihan kerja di Jepang yang ingin meningkatkan kemampuan bahasa Jepang mereka.') }}
                </p>

                <p
                    style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); text-align: justify; margin-bottom: 1.2rem;">
                    {{ __('Sejak tahun berikutnya, yaitu 2022, ketika situasi pandemi mulai mereda hingga saat ini, kami terus mengembangkan kegiatan sebagai lembaga pelatihan kerja luar negeri secara lebih profesional. Sebagai bentuk kontribusi kepada masyarakat, kami berupaya melatih lebih banyak generasi muda Indonesia agar memiliki keterampilan bahasa Jepang yang sangat bermanfaat, sehingga di masa depan mereka dapat mengembangkan kemampuan mereka di Jepang.') }}
                </p>

                <p
                    style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); text-align: justify; margin-bottom: 1.2rem;">
                    {{ __('Pada tahun 2015, Pimpinan Kiseki Indonesia menjalin kerja sama bisnis dengan PT. B-cause, Co., Ltd., sebuah perusahaan HRD terkemuka di Tokyo. Melalui kerja sama ini, perusahaan melakukan rekrutmen tenaga kerja di berbagai bidang profesional di Jepang, khususnya di bidang IT dan bahasa Jepang.') }}
                </p>

                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); text-align: justify;">
                    {{ __('Setelah itu, sejak tahun 2019 hingga saat ini, Kiseki Indonesia juga menyelenggarakan pelatihan terkait program Tokutei Ginou (Keahlian Khusus), dengan tujuan mengembangkan sumber daya manusia yang mampu berperan sebagai tenaga semi-profesional di Jepang.') }}
                </p>
            </div>

            <h2 class="section-title" style="margin-bottom: 3rem;">{{ __('Profil Pimpinan') }}</h2>
            <div class="grid" style="gap: 2.5rem;">
                <!-- Pembina -->
                <div class="card" style="padding: 2.5rem 2rem; border-top: 5px solid #475569;" data-aos="fade-up"
                    data-aos-delay="100">
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <img src="{{ asset('images/Profil guru/Sachou Diky.jpeg') }}" alt="Prof. Dr. Apt. Diky Mudhakir"
                            style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #f1f5f9; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    </div>
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <span
                            style="background-color: #475569; color: white; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; letter-spacing: 1px;">{{ __('PEMBINA (理事長)') }}</span>
                        <h3 style="font-size: 1.2rem; color: var(--dark-bg); margin-top: 1rem; margin-bottom: 0;">PROF. DR.
                            APT. DIKY MUDHAKIR S.SI, M.SI, Ph.D</h3>
                    </div>
                    <ul style="color: var(--text-muted); padding-left: 1.2rem; line-height: 1.8; font-size: 0.95rem;">
                        <li>{{ __('Dosen SF ITB') }}</li>
                        <li>{{ __('Lulusan Program Doktor dari Universitas Hokkaido (Hokudai)') }}</li>
                    </ul>
                </div>

                <!-- Direktur -->
                <div class="card" style="padding: 2.5rem 2rem; border-top: 5px solid var(--accent-color);"
                    data-aos="fade-up" data-aos-delay="200">
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <img src="{{ asset('images/Profil guru/Sachou Novi.jpg') }}" alt="Ellnovianty Nine, M.Hum"
                            style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #fff8e1; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    </div>
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <span
                            style="background-color: var(--accent-color); color: white; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; letter-spacing: 1px;">{{ __('DIREKTUR LPK (社長)') }}</span>
                        <h3 style="font-size: 1.2rem; color: var(--dark-bg); margin-top: 1rem; margin-bottom: 0;">
                            ELLNOVIANTY NINE, M.HUM</h3>
                    </div>
                    <ul style="color: var(--text-muted); padding-left: 1.2rem; line-height: 1.8; font-size: 0.95rem;">
                        <li>{{ __('Lulusan D3 Sastra Jepang Unpad \'93') }}</li>
                        <li>{{ __('Magister Manajemen Lingkungan Universitas Kyoto Seika, Jepang') }}</li>
                        <li>{{ __('Profesional Interpreter') }}</li>
                        <li>{{ __('Wakil Ketua ALPA INDONESIA (Perkumpulan Lembaga Pelatihan Bahasa Jepang Se-Indonesia)') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section
        style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a2a29 100%); color: white; padding: 6rem 2rem; text-align: center; position: relative; overflow: hidden;">
        <!-- Decorative subtle shapes -->
        <div
            style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; border-radius: 50%; background: radial-gradient(circle, rgba(249,166,35,0.1) 0%, rgba(249,166,35,0) 70%);">
        </div>
        <div
            style="position: absolute; bottom: -100px; right: -50px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0) 70%);">
        </div>

        <div style="max-width: 1000px; margin: 0 auto; position: relative; z-index: 1;" data-aos="fade-up">
            <h2
                style="font-size: clamp(1.2rem, 4vw, 3.5rem); font-weight: 800; margin-bottom: 0.5rem; letter-spacing: 1px; color: white !important; text-shadow: 0 5px 15px rgba(0,0,0,0.3); font-family: 'Inter', sans-serif; white-space: nowrap;">
                "Preparing People, Building Futures"
            </h2>
            <h3
                style="font-size: 1.8rem; font-weight: 400; margin-bottom: 3rem; color: var(--accent-color) !important; font-family: 'Noto Serif JP', serif; letter-spacing: 3px;">
                人を育て、未来を創る
            </h3>

            <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 4rem;">
                <span
                    style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 0.8rem 1.8rem; border-radius: 50px; font-weight: 600; font-size: 0.95rem; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s;"
                    onmouseover="this.style.background='var(--accent-color)'; this.style.borderColor='var(--accent-color)'; this.style.transform='translateY(-3px)';"
                    onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(255, 255, 255, 0.2)'; this.style.transform='none';">
                    {{ __('MEMAHAMI BUDAYANYA') }}
                </span>
                <span
                    style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 0.8rem 1.8rem; border-radius: 50px; font-weight: 600; font-size: 0.95rem; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s;"
                    onmouseover="this.style.background='var(--accent-color)'; this.style.borderColor='var(--accent-color)'; this.style.transform='translateY(-3px)';"
                    onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(255, 255, 255, 0.2)'; this.style.transform='none';">
                    {{ __('MEMBENTUK KARAKTERNYA') }}
                </span>
                <span
                    style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 0.8rem 1.8rem; border-radius: 50px; font-weight: 600; font-size: 0.95rem; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s;"
                    onmouseover="this.style.background='var(--accent-color)'; this.style.borderColor='var(--accent-color)'; this.style.transform='translateY(-3px)';"
                    onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(255, 255, 255, 0.2)'; this.style.transform='none';">
                    {{ __('MENYIAPKAN KEHIDUPANNYA') }}
                </span>
            </div>

            <div
                style="background: rgba(0, 0, 0, 0.2); border-radius: 20px; padding: 3rem 2rem; border: 1px solid rgba(255, 255, 255, 0.05);">
                <h3
                    style="font-size: 2rem; margin-bottom: 1.5rem; color: white !important; display: inline-block; position: relative;">
                    {{ __('VISI') }}
                    <div
                        style="position: absolute; bottom: -5px; left: 50%; transform: translateX(-50%); width: 40px; height: 3px; background-color: var(--accent-color); border-radius: 2px;">
                    </div>
                </h3>
                <p
                    style="font-size: 1.25rem; line-height: 1.9; color: rgba(255, 255, 255, 0.9); max-width: 750px; margin: 0 auto; font-weight: 300;">
                    {{ __('Menjadi lembaga pendidikan dan pelatihan yang membentuk sumber daya manusia Indonesia yang kompeten, berkarakter, mandiri, berbudaya, religius dan mampu hidup serta berkembang di lingkungan kerja global, khususnya Jepang.') }}
                </p>
            </div>
        </div>
    </section>

    <section style="background-color: white; padding-top: 4rem; padding-bottom: 4rem;">
        <div style="text-align: center; margin-bottom: 3rem;" data-aos="fade-up">
            <h2 class="section-title" style="margin-bottom: 0.5rem;">{{ __('MISI') }}</h2>
            <p style="color: var(--text-muted); font-size: 1.1rem;">{{ __('4 Pilar Utama LPK Kiseki Indonesia') }}</p>
        </div>

        <div class="grid"
            style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
            <!-- Pilar 1 -->
            <div class="card" style="padding: 2rem; border-top: 5px solid var(--accent-color); text-align: center;"
                data-aos="fade-up" data-aos-delay="100">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🗣️</div>
                <h3 style="font-size: 1.3rem; color: var(--dark-bg); margin-bottom: 1rem;">{{ __('BAHASA & KOMPETENSI') }}</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">
                    {{ __('Kemampuan berbahasa Jepang baik menulis, membaca, mendengar dan berbicara sehingga siap berkomunikasi untuk bekerja.') }}
                </p>
            </div>

            <!-- Pilar 2 -->
            <div class="card"
                style="padding: 2rem; border-top: 5px solid var(--accent-color); text-align: center; grid-column: span 1;"
                data-aos="fade-up" data-aos-delay="200">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🤝</div>
                <h3 style="font-size: 1.3rem; color: var(--dark-bg); margin-bottom: 1rem;">{{ __('KARAKTER & BUDAYA') }}</h3>
                <p style="color: var(--text-muted); line-height: 1.7; margin-bottom: 1.5rem;">
                    {{ __('Penerapan pembiasaan karakter sopan santun Islami dan ala orang Jepang meliputi:') }}
                </p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; justify-content: center;">
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Bahasa Jepang">日本語</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Sopan santun & tata krama">礼儀 (Reigi)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Disiplin">規律 (Kiritsu)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Tanggung jawab">責任 (Sekinin)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Komunikasi & koordinasi">報連相 (Hō-Ren-Sō)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Kepedulian & pelayanan tulus">おもてなし (Omotenashi)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Kerja sama">協力 (Kyōryoku)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Kemandirian">自立 (Jiritsu)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Empati & kepedulian terhadap orang lain">思いやり (Omoiyari)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Kepercayaan">信頼 (Shinrai)</span>
                    <span
                        style="background: var(--light-bg); color: var(--dark-bg); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: bold;"
                        title="Rasa syukur">感謝 (Kansha)</span>
                </div>
            </div>

            <!-- Pilar 3 -->
            <div class="card" style="padding: 2rem; border-top: 5px solid var(--accent-color); text-align: center;"
                data-aos="fade-up" data-aos-delay="300">
                <div style="font-size: 3rem; margin-bottom: 1rem;">💪</div>
                <h3 style="font-size: 1.3rem; color: var(--dark-bg); margin-bottom: 1rem;">{{ __('MENTAL & FISIK') }}</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">
                    {{ __('Ketangguhan mental, olahraga, kesehatan, disiplin diri') }}
                </p>
            </div>

            <!-- Pilar 4 -->
            <div class="card" style="padding: 2rem; border-top: 5px solid var(--accent-color); text-align: center;"
                data-aos="fade-up" data-aos-delay="400">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🕌</div>
                <h3 style="font-size: 1.3rem; color: var(--dark-bg); margin-bottom: 1rem;">{{ __('SPIRITUAL & NILAI') }}</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">
                    {{ __('Pembiasaan memulai kegiatan kelas dengan berdoa, kewajiban solat di mesjid, dan rutinitas tilawah bersama.') }}
                </p>
            </div>
        </div>
    </section>
@endsection

