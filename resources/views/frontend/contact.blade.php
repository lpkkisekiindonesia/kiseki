@extends('layouts.app')

@section('meta_title', __('Hubungi Kami | LPK Kiseki Indonesia'))
@section('meta_description', __('Hubungi LPK Kiseki Indonesia di Bandung untuk konsultasi program Sekolah Bahasa di Jepang, Magang (Ikuseishuro), Tokutei Ginou (SSW), dan Engineering.'))

@section('content')
    <div class="page-header"
        style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=2070&auto=format&fit=crop');">
        <h1>{{ app()->getLocale() == 'ja' ? 'お問い合わせ' : 'Hubungi Kami' }}</h1>
    </div>

    <section class="contact-section">
        <div class="contact-container">

            <!-- Kolom Informasi & Peta -->
            <div data-aos="fade-right">
                <h2 style="color: var(--dark-bg); margin-bottom: 1.5rem;">
                    {{ app()->getLocale() == 'ja' ? '連絡先情報' : 'Informasi Kontak' }}
                </h2>
                <p style="color: #666; margin-bottom: 2rem; line-height: 1.6;">
                    {{ app()->getLocale() == 'ja' ? 'プログラムに関するご質問やご相談がございましたら、お気軽にお問い合わせください。' : 'Ada pertanyaan mengenai program kami atau ingin berkonsultasi? Silakan hubungi kami melalui informasi di bawah ini.' }}
                </p>

                <div style="margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 1rem;">
                    <i class="fas fa-map-marker-alt"
                        style="color: var(--primary-color); font-size: 1.5rem; margin-top: 0.2rem;"></i>
                    <div>
                        <strong
                            style="display: block; margin-bottom: 0.3rem;">{{ app()->getLocale() == 'ja' ? '住所' : 'Alamat' }}</strong>
                        <span style="color: #555;">Jl. Terusan Tubagus Ismail Raya No.1, Sekeloa, Kecamatan Coblong, Kota
                            Bandung, Jawa Barat 40132</span>
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 1rem;">
                    <i class="fas fa-phone-alt"
                        style="color: var(--primary-color); font-size: 1.5rem; margin-top: 0.2rem;"></i>
                    <div>
                        <strong
                            style="display: block; margin-bottom: 0.3rem;">{{ app()->getLocale() == 'ja' ? '電話番号' : 'Telepon' }}</strong>
                        <span style="color: #555;">
                            <a href="https://wa.me/6282311677114" target="_blank" style="color: inherit; text-decoration: none;">+62 823 1167 7114 (Indonesia)</a> / 
                            <a href="https://wa.me/6281321149892" target="_blank" style="color: inherit; text-decoration: none;">+62 813-2114-9892 (Jepang)</a>
                        </span>
                    </div>
                </div>

                <div style="margin-bottom: 2rem; display: flex; align-items: flex-start; gap: 1rem;">
                    <i class="fas fa-envelope"
                        style="color: var(--primary-color); font-size: 1.5rem; margin-top: 0.2rem;"></i>
                    <div>
                        <strong
                            style="display: block; margin-bottom: 0.3rem;">{{ app()->getLocale() == 'ja' ? 'メール' : 'Email' }}</strong>
                        <span style="color: #555;">japan.edu.kiseki@gmail.com</span>
                    </div>
                </div>

                <div style="margin-bottom: 2.5rem;">
                    <strong
                        style="display: block; margin-bottom: 1rem;">{{ app()->getLocale() == 'ja' ? 'ソーシャルメディア' : 'Media Sosial' }}</strong>
                    <div style="display: flex; gap: 1rem;">
                        <a href="https://www.instagram.com/kisein1" target="_blank"
                            style="display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; background-color: #f0f0f0; border-radius: 50%; color: #E1306C; text-decoration: none; transition: 0.3s; font-size: 1.5rem;"
                            onmouseover="this.style.background='#E1306C'; this.style.color='white'"
                            onmouseout="this.style.background='#f0f0f0'; this.style.color='#E1306C'">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://linkedin.com/company/kiseki-indonesia" target="_blank"
                            style="display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; background-color: #f0f0f0; border-radius: 50%; color: #0077B5; text-decoration: none; transition: 0.3s; font-size: 1.5rem;"
                            onmouseover="this.style.background='#0077B5'; this.style.color='white'"
                            onmouseout="this.style.background='#f0f0f0'; this.style.color='#0077B5'">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Google Maps -->
                <div style="border-radius: 12px; overflow: hidden; box-shadow: var(--shadow);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.5640840216005!2d107.62358003295294!3d-6.8875675611369696!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e70060299d6f%3A0xe05694d18648ca79!2sKJA%20Via%20Oktaviani%20Kusnadi!5e0!3m2!1sen!2sid!4v1789662985342!5m2!1sen!2sid"
                        width="100%" height="300" style="border:0; display: block;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <!-- Kolom Form Pesan -->
            <div data-aos="fade-left">
                <div class="contact-form-card">
                    <h2 style="color: var(--dark-bg); margin-bottom: 1.75rem;">
                        {{ app()->getLocale() == 'ja' ? 'メッセージを送る' : 'Tinggalkan Pesan' }}
                    </h2>

                    @if(session('success'))
                        <div class="alert alert-success"
                            style="margin-bottom: 2rem; background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 8px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" style="max-width: 100%;">
                        @csrf
                        <!-- Honeypot Anti-Spam (Tersembunyi untuk pengguna asli) -->
                        <div style="position: absolute; left: -9999px; top: -9999px;" aria-hidden="true">
                            <label for="website_url">Website</label>
                            <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="form-group" style="margin-bottom: 1.5rem; text-align: left;">
                            <label for="name"
                                style="display: block; margin-bottom: 0.5rem; font-weight: 500;">{{ app()->getLocale() == 'ja' ? '氏名' : 'Nama Lengkap' }}</label>
                            <input type="text" name="name" id="name"
                                style="width: 100%; padding: 0.85rem; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;"
                                required>
                        </div>
                        <div class="form-group" style="margin-bottom: 1.5rem; text-align: left;">
                            <label for="email"
                                style="display: block; margin-bottom: 0.5rem; font-weight: 500;">{{ app()->getLocale() == 'ja' ? 'メールアドレス' : 'Alamat Email' }}</label>
                            <input type="email" name="email" id="email"
                                style="width: 100%; padding: 0.85rem; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;"
                                required>
                        </div>
                        <div class="form-group" style="margin-bottom: 1.5rem; text-align: left;">
                            <label for="subject"
                                style="display: block; margin-bottom: 0.5rem; font-weight: 500;">{{ app()->getLocale() == 'ja' ? '件名' : 'Subjek / Keperluan' }}</label>
                            <input type="text" name="subject" id="subject"
                                style="width: 100%; padding: 0.85rem; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;">
                        </div>
                        <div class="form-group" style="margin-bottom: 2rem; text-align: left;">
                            <label for="message"
                                style="display: block; margin-bottom: 0.5rem; font-weight: 500;">{{ app()->getLocale() == 'ja' ? 'メッセージ' : 'Pesan Anda' }}</label>
                            <textarea name="message" id="message" rows="5"
                                style="width: 100%; padding: 0.85rem; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;"
                                required></textarea>
                        </div>
                        <button type="submit" class="btn"
                            style="width: 100%; padding: 1rem; border-radius: 8px; font-size: 1.05rem; border: none; cursor: pointer; transition: 0.3s; background-color: var(--primary-color); color: white;"
                            onmouseover="this.style.backgroundColor='var(--primary-hover)'"
                            onmouseout="this.style.backgroundColor='var(--primary-color)'">{{ app()->getLocale() == 'ja' ? '送信する' : 'Kirim Pesan' }}</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <style>
        .contact-section {
            background-color: white;
            padding: 4rem 5%;
        }
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
            align-items: start;
        }
        .contact-form-card {
            background: var(--light-bg);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            box-sizing: border-box;
        }
        @media (max-width: 900px) {
            .contact-section {
                padding: 3rem 5%;
            }
            .contact-container {
                grid-template-columns: 1fr;
                gap: 2.25rem;
            }
            .contact-form-card {
                padding: 1.75rem 1.35rem;
            }
        }
    </style>
@endsection

