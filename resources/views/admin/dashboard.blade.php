@extends('layouts.admin')

@section('content')
    <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: var(--shadow);">
        <h1 style="color: var(--dark-bg); margin-bottom: 1rem;">Selamat Datang, Admin</h1>
        <p style="color: var(--text-muted); font-size: 1.1rem;">Ini adalah dasbor kontrol Anda. Gunakan menu di sebelah kiri
            untuk mengelola konten Galeri Event, data Pencapaian, dan melihat pesan dari form Kontak.</p>

        <!-- Statistics Summary -->
        <div class="grid" style="margin-top: 2rem; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
            <div
                style="background: var(--white); padding: 1.5rem; border-radius: 8px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <h3 style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Pengunjung Hari Ini</h3>
                <p style="font-size: 2rem; font-weight: bold; color: var(--dark-bg);">{{ $todayVisitors ?? 0 }}</p>
            </div>
            <div
                style="background: var(--white); padding: 1.5rem; border-radius: 8px; border-left: 4px solid #22c55e; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <h3 style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Total Pengunjung</h3>
                <p style="font-size: 2rem; font-weight: bold; color: var(--dark-bg);">{{ $totalVisitors ?? 0 }}</p>
            </div>
            <div
                style="background: var(--white); padding: 1.5rem; border-radius: 8px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <h3 style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Total Kunjungan Halaman</h3>
                <p style="font-size: 2rem; font-weight: bold; color: var(--dark-bg);">{{ $totalHits ?? 0 }}</p>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="grid"
            style="margin-top: 2rem; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 1.5rem;">
            <div
                style="background: var(--white); padding: 1.5rem; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
                <h3 style="text-align: center; color: var(--dark-bg); margin-bottom: 1rem;">Tren Pengunjung (14 Hari
                    Terakhir)</h3>
                <canvas id="visitorChart"></canvas>
            </div>
            <div
                style="background: var(--white); padding: 1.5rem; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
                <h3 style="text-align: center; color: var(--dark-bg); margin-bottom: 1rem;">Statistik Pendaftar (Tahun Ini)
                </h3>
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

        <!-- Quick Links Grid -->
        <div class="grid"
            style="margin-top: 3rem; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary-color);">
                <h3>Kelola Galeri</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Unggah foto dokumentasi kegiatan terbaru LPK.</p>
                <a href="{{ route('admin.gallery.index') }}" class="btn" style="padding: 0.5rem 1rem;">Buka</a>
            </div>
            <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary-color);">
                <h3>Kelola Pencapaian</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Tambahkan penghargaan atau riwayat prestasi.</p>
                <a href="{{ route('admin.achievements.index') }}" class="btn" style="padding: 0.5rem 1rem;">Buka</a>
            </div>
            <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary-color);">
                <h3>Kelola Berita</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Kelola artikel berita terbaru.</p>
                <a href="{{ route('admin.articles.index') }}" class="btn" style="padding: 0.5rem 1rem;">Buka</a>
            </div>
            <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary-color);">
                <h3>Kelola Info Loker</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Tambah dan perbarui informasi lowongan kerja di Jepang.
                </p>
                <a href="{{ route('admin.lokers.index') }}" class="btn" style="padding: 0.5rem 1rem;">Buka</a>
            </div>
            <div class="card" style="padding: 1.5rem; border-left: 4px solid #f59e0b;">
                <h3>Kelola Testimoni</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Kelola kisah sukses dan testimoni alumni yang berangkat
                    ke Jepang.</p>
                <a href="{{ route('admin.testimonials.index') }}" class="btn" style="padding: 0.5rem 1rem;">Buka</a>
            </div>
            <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary-color);">
                <h3>Data Pendaftaran</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Lihat data calon peserta didik.</p>
                <a href="{{ route('admin.registrations.index') }}" class="btn" style="padding: 0.5rem 1rem;">Buka</a>
            </div>
            <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary-color);">
                <h3>Pesan Kontak</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Baca pesan pertanyaan dari pengunjung website.</p>
                <a href="{{ route('admin.contacts.index') }}" class="btn" style="padding: 0.5rem 1rem;">Buka</a>
            </div>
            <!--<div class="card" style="padding: 1.5rem; border-left: 4px solid #8b5cf6;">
                <h3>Update Database & Cache</h3>
                <p style="color: var(--text-muted); margin: 1rem 0;">Jalankan migrasi tabel database dan bersihkan cache setelah upload kode baru ke hosting.</p>
                <form action="{{ route('admin.run.migrations') }}" method="POST" onsubmit="return confirm('Jalankan migrasi database sekarang?');">
                    @csrf
                    <button type="submit" class="btn" style="background: #8b5cf6; padding: 0.5rem 1rem; border: none; cursor: pointer; color: white; border-radius: 4px;">Update Database</button>
                </form>
            </div>-->
        </div>
    </div>

    @php
        $registrations = \App\Models\Registration::whereYear('created_at', date('Y'))->get();
        $regData = [];
        foreach ($registrations as $reg) {
            $month = (int) $reg->created_at->format('m');
            $regData[$month] = ($regData[$month] ?? 0) + 1;
        }

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $regData[$i] ?? 0;
        }
    @endphp

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. Grafik Tren Pengunjung (14 Hari Terakhir)
        const visitorCtx = document.getElementById('visitorChart').getContext('2d');
        new Chart(visitorCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($visitorDays ?? []) !!},
                datasets: [
                    {
                        label: 'Pengunjung Unik',
                        data: {!! json_encode($visitorUniqueData ?? []) !!},
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2,
                        pointRadius: 4,
                        pointBackgroundColor: '#3b82f6'
                    },
                    {
                        label: 'Halaman Dilihat (Hits)',
                        data: {!! json_encode($visitorHitsData ?? []) !!},
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.05)',
                        fill: false,
                        tension: 0.3,
                        borderWidth: 2,
                        pointRadius: 4,
                        pointBackgroundColor: '#f59e0b'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });

        // 2. Data Pendaftar dari Database
        const regCtx = document.getElementById('registrationChart').getContext('2d');
        new Chart(regCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Jumlah Pendaftar Baru',
                    data: {!! json_encode($chartData) !!},
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    borderColor: 'rgba(34, 197, 94, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    </script>
@endsection