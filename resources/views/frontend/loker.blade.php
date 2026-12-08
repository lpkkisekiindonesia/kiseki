@extends('layouts.app')

@section('meta_title', __('Info Lowongan Kerja Jepang | LPK Kiseki Indonesia'))
@section('meta_description', __('Informasi lowongan kerja resmi di Jepang terbaru (Tokutei Ginou / SSW, Magang Ikuseishuro, dan Engineering) dari LPK Kiseki Indonesia Bandung.'))

@section('content')
    <div class="page-header"
        style="background-image: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), url('https://images.unsplash.com/photo-1542744173-8e7e53415bb0?q=80&w=2070&auto=format&fit=crop');">
        <h1>{{ __('Informasi Lowongan Kerja') }}</h1>
    </div>

    <section style="background-color: var(--light-bg); padding: 5rem 5%;">
        <div style="max-width: 1200px; margin: 0 auto;">

            @if($lokers->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 380px)); justify-content: center; gap: 2rem;">
                    @foreach($lokers as $loker)
                        @php
                            $isJa = app()->getLocale() === 'ja';
                            $displayTitle = ($isJa && !empty($loker->title_ja)) ? $loker->title_ja : $loker->title;
                            $displayLocation = ($isJa && !empty($loker->location_ja)) ? $loker->location_ja : $loker->location;
                            $displayDesc = ($isJa && !empty($loker->description_ja)) ? $loker->description_ja : $loker->description;
                            $displayReq = ($isJa && !empty($loker->requirements_ja)) ? $loker->requirements_ja : ($loker->requirements ?? __('Tidak ada persyaratan khusus.'));
                            $displayType = __($loker->type);
                            $perMonthLabel = $isJa ? ' / 月' : ' / Bulan';
                            $displaySalary = $loker->salary ? (Str::contains(strtolower($loker->salary), ['bulan', 'month', '月']) ? $loker->salary : $loker->salary . $perMonthLabel) : '-';
                        @endphp
                        <div class="@if($loker->created_at && $loker->created_at->diffInDays(now()) <= 7) new-item-glow @endif"
                            style="background: var(--white); border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; display: flex; flex-direction: column; transition: transform 0.3s, box-shadow 0.3s;"
                            onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.12)';"
                            onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';">

                            <div
                                style="background: linear-gradient(135deg, #1f2937, #111827); color: white; padding: 2rem 1.5rem; position: relative; overflow: hidden;">
                                <div
                                    style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.05); border-radius: 50%;">
                                </div>

                                <span
                                    style="display: inline-block; padding: 0.3rem 1rem; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 20px; font-size: 0.75rem; font-weight: bold; letter-spacing: 0.5px; margin-bottom: 1rem; backdrop-filter: blur(5px);">{{ $displayType }}</span>

                                <h3
                                    style="font-size: 1.6rem; margin: 0 0 0.5rem 0; color: white !important; font-family: 'Inter', sans-serif; font-weight: 700; line-height: 1.3;">
                                    {{ $displayTitle }}
                                    @if($loker->created_at && $loker->created_at->diffInDays(now()) <= 7)
                                        <span class="new-badge-public"
                                            style="background-color: #f59e0b; font-size: 0.6rem; padding: 0.2rem 0.5rem; vertical-align: top;">{{ __('BARU') }}</span>
                                    @endif
                                </h3>

                                @if($loker->company)
                                    <p style="margin: 0; color: #ffffff; opacity: 0.95; font-size: 0.95rem; display: flex; align-items: center; word-break: break-all;"><i
                                            class="fas fa-building"
                                            style="margin-right: 0.5rem; color: #ffffff; opacity: 0.9;"></i>{{ $loker->company }}</p>
                                @endif
                            </div>

                            <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column; gap: 1rem;">
                                @if($displayLocation)
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div
                                            style="width: 40px; height: 40px; border-radius: 50%; background: rgba(239, 68, 68, 0.1); display: flex; align-items: center; justify-content: center; color: #ef4444; flex-shrink: 0;">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <div
                                                style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">
                                                {{ __('Lokasi') }}</div>
                                            <div style="color: var(--dark-bg); font-weight: 500;">{{ $displayLocation }}</div>
                                        </div>
                                    </div>
                                @endif

                                @if($loker->salary)
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div
                                            style="width: 40px; height: 40px; border-radius: 50%; background: rgba(34, 197, 94, 0.1); display: flex; align-items: center; justify-content: center; color: #22c55e; flex-shrink: 0;">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div>
                                            <div
                                                style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">
                                                {{ __('Gaji') }}</div>
                                            <div style="color: var(--dark-bg); font-weight: 500;">{{ $displaySalary }}</div>
                                        </div>
                                    </div>
                                @endif

                                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed #e5e7eb;">
                                    <p
                                        style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 0; line-height: 1.6; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word;">
                                        {{ Str::limit($displayDesc, 100) }}
                                    </p>
                                </div>
                            </div>

                            @php
                                $waLokerText = "Halo Admin LPK Kiseki Indonesia, saya tertarik dengan lowongan kerja \"{$displayTitle}\" ({$displayType})" . ($displayLocation ? " di {$displayLocation}" : "") . ". Mohon informasi persyaratan dan cara pendaftarannya.";
                                $waLokerUrl = "https://wa.me/6282311677114?text=" . urlencode($waLokerText);
                            @endphp
                            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex; flex-direction: column; gap: 0.65rem;">
                                <button type="button" class="btn premium-btn"
                                    style="width: 100%; text-align: center; border: none; cursor: pointer; background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 0.9rem 1rem; border-radius: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);"
                                    onclick="openLokerModal(this)" data-title="{{ $displayTitle }}"
                                    data-company="{{ $loker->company ?? '-' }}" data-type="{{ $displayType }}"
                                    data-location="{{ $displayLocation ?? '-' }}"
                                    data-salary="{{ $displaySalary }}"
                                    data-description="{{ $displayDesc }}"
                                    data-requirements="{{ $displayReq }}"
                                    data-wa-url="{{ $waLokerUrl }}">
                                    <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i> {{ __('Info Lebih Lanjut') }}
                                </button>
                                <a href="{{ $waLokerUrl }}" target="_blank" rel="noopener noreferrer"
                                    style="width: 100%; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; background: #25D366; color: white; padding: 0.8rem 1rem; border-radius: 10px; font-weight: 700; font-size: 0.88rem; text-decoration: none; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.25); transition: transform 0.2s ease, background 0.2s ease;"
                                    onmouseover="this.style.background='#1da851'; this.style.transform='translateY(-2px)'"
                                    onmouseout="this.style.background='#25D366'; this.style.transform='none'">
                                    <i class="fab fa-whatsapp" style="font-size: 1.1rem;"></i> {{ __('Tanya via WhatsApp') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 4rem 2rem;" data-aos="fade-up">
                    <div style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;">
                        <i class="fas fa-search"></i>
                    </div>
                    <h2 style="font-size: 2rem; color: var(--dark-bg); margin-bottom: 1rem;">{{ __('Belum Ada Lowongan') }}</h2>
                    <p style="font-size: 1.1rem; color: var(--text-muted); max-width: 600px; margin: 0 auto 2rem;">
                        {{ __('Saat ini belum ada informasi lowongan pekerjaan terbaru yang tersedia. Silakan kunjungi kembali halaman ini nanti.') }}
                    </p>
                    <a href="{{ route('home') }}" class="btn">{{ __('Kembali ke Beranda') }}</a>
                </div>
            @endif

        </div>
    </section>

    <!-- Modal Info Loker -->
    <div class="loker-modal-overlay" id="lokerModal" onclick="closeLokerModal(event)">
        <div class="loker-modal-dialog" onclick="event.stopPropagation()">
            
            <!-- Header Modal -->
            <div class="loker-modal-header">
                <button type="button" class="loker-modal-close" onclick="closeLokerModal()" aria-label="Close">&times;</button>
                <div class="loker-modal-badge" id="modalLokerType">Tipe Pekerjaan</div>
                <h3 class="loker-modal-title" id="modalLokerTitle">Judul Loker</h3>
                <p class="loker-modal-company" id="modalLokerCompany">
                    <i class="fas fa-building"></i> <span>Nama Perusahaan</span>
                </p>
            </div>

            <!-- Body Modal (Scrollable) -->
            <div class="loker-modal-body">
                <!-- Info Grid (Lokasi & Gaji) -->
                <div class="loker-info-grid">
                    <div class="loker-info-card loker-info-location">
                        <div class="loker-info-icon" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="loker-info-text">
                            <span class="loker-info-label">{{ __('Lokasi') }}</span>
                            <span class="loker-info-val" id="modalLokerLocation">Lokasi</span>
                        </div>
                    </div>
                    <div class="loker-info-card loker-info-salary">
                        <div class="loker-info-icon" style="background: rgba(34, 197, 94, 0.12); color: #16a34a;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="loker-info-text">
                            <span class="loker-info-label">{{ __('Gaji') }}</span>
                            <span class="loker-info-val" id="modalLokerSalary">Gaji</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Pekerjaan -->
                <div class="loker-section">
                    <h4 class="loker-section-title">
                        <i class="fas fa-file-alt" style="color: #3b82f6;"></i>
                        <span>{{ __('Deskripsi Pekerjaan') }}</span>
                    </h4>
                    <div class="loker-section-content" id="modalLokerDesc">
                        Deskripsi akan muncul di sini
                    </div>
                </div>

                <!-- Persyaratan -->
                <div class="loker-section">
                    <h4 class="loker-section-title">
                        <i class="fas fa-clipboard-check" style="color: #f59e0b;"></i>
                        <span>{{ __('Persyaratan') }}</span>
                    </h4>
                    <div class="loker-section-content loker-req-content" id="modalLokerReq">
                        Persyaratan akan muncul di sini
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="loker-modal-footer">
                <button type="button" class="btn-loker-close" onclick="closeLokerModal()">{{ __('Tutup') }}</button>
                <a href="https://wa.me/6282311677114" target="_blank" rel="noopener noreferrer" id="modalLokerWaBtn"
                    style="background: #25D366; color: white; padding: 0.75rem 1.25rem; border-radius: 10px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.45rem;">
                    <i class="fab fa-whatsapp" style="font-size: 1.05rem;"></i> {{ __('Tanya via WA') }}
                </a>
                <a href="{{ route('register') }}" class="btn-loker-apply">
                    <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i> {{ __('Lamar Pekerjaan Ini') }}
                </a>
            </div>

        </div>
    </div>

    <style>
        /* Loker Modal Custom Styles */
        .loker-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .loker-modal-overlay.active {
            display: flex;
            opacity: 1;
            visibility: visible;
        }

        .loker-modal-dialog {
            background: #ffffff;
            border-radius: 20px;
            width: 100%;
            max-width: 650px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            transform: scale(0.92) translateY(20px);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            text-align: left;
        }

        .loker-modal-overlay.active .loker-modal-dialog {
            transform: scale(1) translateY(0);
        }

        .loker-modal-header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: white;
            padding: 2rem 2.2rem 1.5rem 2.2rem;
            position: relative;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .loker-modal-close {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            cursor: pointer;
            line-height: 1;
            transition: all 0.2s ease;
            z-index: 10;
        }

        .loker-modal-close:hover {
            background: rgba(239, 68, 68, 0.85);
            transform: rotate(90deg);
            color: white;
        }

        .loker-modal-badge {
            display: inline-block;
            padding: 0.3rem 0.9rem;
            background: rgba(245, 158, 11, 0.2);
            border: 1px solid rgba(245, 158, 11, 0.4);
            color: #fbbf24;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
        }

        .loker-modal-title {
            font-size: 1.45rem;
            margin: 0 0 0.5rem 0;
            color: #ffffff !important;
            font-weight: 700;
            line-height: 1.35;
            word-break: break-word;
        }

        .loker-modal-company {
            margin: 0;
            color: #ffffff !important;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            word-break: break-all;
        }

        .loker-modal-company i {
            color: #ffffff !important;
            opacity: 0.95;
        }

        .loker-modal-company span {
            color: #ffffff !important;
        }

        .loker-modal-company a {
            color: #ffffff !important;
            text-decoration: underline;
            text-underline-offset: 3px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .loker-modal-company a:hover {
            color: #fbbf24 !important;
        }

        .loker-modal-body {
            padding: 1.75rem 2.2rem;
            overflow-y: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            background: #ffffff;
        }

        .loker-modal-body::-webkit-scrollbar {
            width: 6px;
        }
        .loker-modal-body::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .loker-modal-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .loker-modal-body::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .loker-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .loker-info-card {
            border-radius: 12px;
            padding: 1rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .loker-info-location {
            background: #fef2f2;
            border: 1px solid #fee2e2;
        }

        .loker-info-salary {
            background: #f0fdf4;
            border: 1px solid #dcfce7;
        }

        .loker-info-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .loker-info-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .loker-info-label {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .loker-info-val {
            font-size: 0.95rem;
            color: #1e293b;
            font-weight: 700;
            word-break: break-word;
        }

        .loker-section {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .loker-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .loker-section-content {
            font-size: 0.95rem;
            line-height: 1.7;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .loker-req-content {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            color: #92400e;
        }

        .loker-modal-footer {
            padding: 1.2rem 2.2rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        .btn-loker-close {
            padding: 0.75rem 1.4rem;
            background: #e2e8f0;
            color: #475569;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-loker-close:hover {
            background: #cbd5e1;
            color: #1e293b;
        }

        .btn-loker-apply {
            padding: 0.75rem 1.75rem;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff !important;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
            transition: all 0.2s ease;
        }

        .btn-loker-apply:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.45);
            transform: translateY(-1px);
        }

        @media (max-width: 576px) {
            .loker-info-grid {
                grid-template-columns: 1fr;
            }
            .loker-modal-header {
                padding: 1.5rem 1.5rem 1.25rem 1.5rem;
            }
            .loker-modal-body {
                padding: 1.25rem 1.5rem;
            }
            .loker-modal-footer {
                padding: 1rem 1.5rem;
                flex-direction: column-reverse;
            }
            .btn-loker-close, .btn-loker-apply {
                width: 100%;
                text-align: center;
            }
            .loker-modal-title {
                font-size: 1.25rem;
            }
        }
    </style>

    <script>
        function openLokerModal(btn) {
            const title = btn.getAttribute('data-title') || '-';
            const company = btn.getAttribute('data-company') || '-';
            const type = btn.getAttribute('data-type') || '-';
            const location = btn.getAttribute('data-location') || '-';
            const salary = btn.getAttribute('data-salary') || '-';
            const desc = btn.getAttribute('data-description') || '-';
            const req = btn.getAttribute('data-requirements') || '-';
            const waUrl = btn.getAttribute('data-wa-url') || 'https://wa.me/6282311677114';

            document.getElementById('modalLokerTitle').textContent = title;
            document.getElementById('modalLokerType').textContent = type;
            document.getElementById('modalLokerLocation').textContent = location;
            document.getElementById('modalLokerSalary').textContent = salary;
            document.getElementById('modalLokerDesc').textContent = desc;
            document.getElementById('modalLokerReq').textContent = req;
            const waBtn = document.getElementById('modalLokerWaBtn');
            if (waBtn) waBtn.setAttribute('href', waUrl);

            const companyEl = document.getElementById('modalLokerCompany');
            if (company.startsWith('http://') || company.startsWith('https://')) {
                companyEl.innerHTML = '<i class="fas fa-building" style="margin-right: 0.5rem; color: #ffffff;"></i><a href="' + company + '" target="_blank" rel="noopener noreferrer" style="color: #ffffff; text-decoration: underline;">' + company + ' <i class="fas fa-external-link-alt" style="font-size: 0.75rem; margin-left: 0.25rem; color: #ffffff;"></i></a>';
            } else {
                companyEl.innerHTML = '<i class="fas fa-building" style="margin-right: 0.5rem; color: #ffffff;"></i><span style="color: #ffffff;">' + company + '</span>';
            }

            const modal = document.getElementById('lokerModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }

        function closeLokerModal(e) {
            if (e && e.target && e.target !== document.getElementById('lokerModal') && !e.target.closest('.loker-modal-close') && !e.target.closest('.btn-loker-close')) {
                return;
            }
            const modal = document.getElementById('lokerModal');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 250);
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLokerModal();
            }
        });
    </script>
@endsection

