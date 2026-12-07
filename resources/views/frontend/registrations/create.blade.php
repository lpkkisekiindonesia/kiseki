@extends('layouts.app')

@section('meta_title', __('Pendaftaran Online | LPK Kiseki Indonesia'))
@section('meta_description', __('Daftar online program pelatihan bahasa Jepang, Sekolah Bahasa di Shizuoka & Osaka, Magang (Ikuseishuro), Tokutei Ginou (SSW), dan Engineering di LPK Kiseki Indonesia Bandung.'))

@section('content')
<div class="page-header" style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?q=80&w=1788&auto=format&fit=crop');">
    <h1>{{ __('Formulir Pendaftaran') }}</h1>
</div>

<section style="background-color: var(--light-bg);">
    <div style="max-width: 700px; margin: 0 auto; background: var(--white); padding: clamp(1.5rem, 5vw, 3rem); border-radius: 20px; box-shadow: var(--shadow);" data-aos="fade-up">
        
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="color: var(--dark-bg); font-size: clamp(1.5rem, 4vw, 2rem);">{{ __('Daftar Sekarang') }}</h2>
            <p style="color: var(--text-muted); font-size: 0.95rem;">{{ __('Bergabunglah dengan program pelatihan bahasa Jepang Kiseki dan wujudkan impian karir Anda.') }}</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>{{ __('Nama Lengkap') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            
            <div class="form-group">
                <label>{{ __('Alamat Email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            
            <div class="form-group">
                <label>{{ __('Nomor Telepon / WhatsApp') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>
            
            <div class="form-group">
                <label>{{ __('Program Pilihan') }}</label>
                @php
                    $selectedProgram = old('program', request('program'));
                @endphp
                <select name="program" class="form-control" required style="cursor: pointer;">
                    <option value="">-- {{ __('Pilih Program') }} --</option>
                    <option value="Sekolah Bahasa di Shizuoka dan Osaka (Mandiri/Beasiswa)" {{ $selectedProgram == 'Sekolah Bahasa di Shizuoka dan Osaka (Mandiri/Beasiswa)' ? 'selected' : '' }}>{{ __('Sekolah Bahasa di Shizuoka dan Osaka (Mandiri/Beasiswa)') }}</option>
                    <option value="MAGANG (Ikuseishuro) dan Pekerja Berketerampilan Khusus (TG)" {{ $selectedProgram == 'MAGANG (Ikuseishuro) dan Pekerja Berketerampilan Khusus (TG)' ? 'selected' : '' }}>{{ __('MAGANG (Ikuseishuro) dan Pekerja Berketerampilan Khusus (TG)') }}</option>
                    <option value="Engineering" {{ $selectedProgram == 'Engineering' ? 'selected' : '' }}>{{ __('Engineering') }}</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>{{ __('Pesan Tambahan (Opsional)') }}</label>
                <textarea name="message" class="form-control" rows="4">{{ old('message') }}</textarea>
            </div>

            <!-- Google reCAPTCHA v2 -->
            <div class="form-group" style="text-align: center;">
                <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY', 'YOUR_SITE_KEY') }}" style="display: inline-block;"></div>
            </div>
            
            <button type="submit" class="btn btn-submit" style="margin-top: 1rem; width: 100%;">{{ __('Kirim Pendaftaran') }}</button>
        </form>
    </div>
</section>

<!-- Include Google reCAPTCHA JS -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection

