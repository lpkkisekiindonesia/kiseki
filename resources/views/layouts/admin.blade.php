<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - LPK KISEKI INDONESIA</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
        }

        /* Memaksa sidebar selalu di kiri dan konten di kanan di semua ukuran layar */
        .admin-layout {
            display: flex !important;
            flex-direction: row !important;
        }
        
        .admin-sidebar {
            width: 250px !important;
            min-height: 100vh !important;
            position: sticky !important;
            top: 0;
            flex-shrink: 0;
        }

        .admin-content {
            flex-grow: 1;
            width: calc(100% - 250px);
            overflow-x: auto; /* Memungkinkan konten digeser jika layar terlalu sempit */
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 200px !important;
                padding: 1.5rem 1rem !important;
            }
            .admin-sidebar h2 {
                font-size: 1.2rem !important;
            }
            .admin-sidebar img {
                width: 60px !important;
                height: 60px !important;
            }
            .admin-content {
                width: calc(100% - 200px);
            }
        }

        .alert {
            margin: 1rem 2rem;
        }
        
        .new-row {
            background-color: #fffde7 !important;
        }
        .new-row td:first-child {
            border-left: 4px solid #fbc02d !important;
        }
        .new-badge {
            background: #fbc02d;
            color: #000;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 0.5rem;
            vertical-align: middle;
            animation: pulse-badge 2s infinite;
        }
        @keyframes pulse-badge {
            0% { opacity: 1; }
            50% { opacity: 0.6; }
            100% { opacity: 1; }
        }
        td a[href*="edit"] {
            background-color: #3b82f6 !important;
            color: white !important;
            padding: 0.4rem 0.8rem !important;
            border-radius: 6px !important;
            text-decoration: none !important;
            font-size: 0.85rem !important;
            font-weight: bold !important;
            display: inline-block !important;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3) !important;
            transition: 0.2s !important;
        }
        td a[href*="edit"]:hover {
            background-color: #2563eb !important;
            transform: translateY(-2px) !important;
        }

        td form button[type="submit"] {
            background-color: #ef4444 !important;
            color: white !important;
            padding: 0.4rem 0.8rem !important;
            border-radius: 6px !important;
            text-decoration: none !important;
            font-size: 0.85rem !important;
            font-weight: bold !important;
            display: inline-block !important;
            border: none !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3) !important;
            transition: 0.2s !important;
            margin-left: 0.5rem !important;
        }
        td form button[type="submit"]:hover {
            background-color: #dc2626 !important;
            transform: translateY(-2px) !important;
        }
    </style>
</head>

<body>

    <div class="admin-layout">
        <aside class="admin-sidebar" style="display: flex; flex-direction: column; min-height: 100vh; position: sticky; top: 0; padding: 2rem 1.5rem;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Kiseki Logo" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem; border: 3px solid rgba(255,255,255,0.2);">
                <h2 style="color:white; margin: 0; font-size: 1.5rem; letter-spacing: 1px;">Kiseki Admin</h2>
            </div>
            
            <nav style="flex: 1; display: flex; flex-direction: column; gap: 0.2rem;">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.registrations.index') }}" class="{{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">Pendaftaran Baru</a>
                <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">Pesan Kontak</a>
                <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">Kelola Berita</a>
                <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">Kelola Galeri</a>
                <a href="{{ route('admin.achievements.index') }}" class="{{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">Kelola Pencapaian</a>
                <a href="{{ route('admin.lokers.index') }}" class="{{ request()->routeIs('admin.lokers.*') ? 'active' : '' }}">Kelola Info Loker</a>
                <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">Kelola Testimoni</a>
            </nav>
            
            <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid #333;">
                <a href="{{ route('home') }}" style="display: block; text-align: center; width:100%; padding: 0.8rem; background: rgba(255,255,255,0.05); color: #ccc; text-decoration: none; border-radius: 8px; margin-bottom: 0.8rem; font-size: 0.9rem;">&#8592; Ke Website Utama</a>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="width: 100%; padding: 0.8rem; background-color: #e74c3c; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 0.9rem; transition: 0.3s;">Logout Admin</button>
                </form>
            </div>
        </aside>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="background: #fef2f2; color: #991b1b; padding: 1rem; border-left: 4px solid #ef4444; margin-bottom: 1rem; border-radius: 4px;">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="background: #fef2f2; color: #991b1b; padding: 1rem; border-left: 4px solid #ef4444; margin-bottom: 1rem; border-radius: 4px;">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Mencegah double-submit pada semua form admin dan beri indikator loading
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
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
    </script>
</body>
</html>
