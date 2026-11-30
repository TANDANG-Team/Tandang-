<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Talenta Muda') - TANDANG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/talent.css') }}?v=4">
    <link rel="stylesheet" href="{{ asset('css/tandang-features.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/tandang-dialog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/talent-redesign.css') }}?v=8">
    <link rel="stylesheet" href="{{ asset('css/talent-solid.css') }}?v=4">
    @stack('styles')
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
</head>
<body>
    @php
        $tUser = Auth::user();
        $tInitial = strtoupper(substr($tUser->name ?? 'T', 0, 1));
        $mainNav = [
            ['route' => 'talent.beranda',     'match' => 'talent.beranda',     'label' => 'Beranda'],
            ['route' => 'talent.cari',        'match' => 'talent.cari',        'label' => 'Cari Proyek'],
            ['route' => 'talent.rekomendasi', 'match' => 'talent.rekomendasi', 'label' => 'Rekomendasi'],
            ['route' => 'talent.lamaran',     'match' => 'talent.lamaran',     'label' => 'Lamaran Saya'],
            ['route' => 'talent.riwayat',     'match' => 'talent.riwayat*',    'label' => 'Riwayat'],
        ];
    @endphp
    <div class="app-shell">
        <!-- Top Navigation -->
        <header class="app-topnav">
            <a href="{{ route('talent.beranda') }}" class="sidebar-logo topnav-logo">
                <div class="logo-bars">
                    <span class="logo-bar bar-1"></span>
                    <span class="logo-bar bar-2"></span>
                    <span class="logo-bar bar-3"></span>
                </div>
                <span class="logo-text">TANDANG</span>
            </a>

            <nav class="topnav-links" aria-label="Navigasi utama">
                @foreach($mainNav as $item)
                    <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) || ($item['route'] === 'talent.beranda' && request()->is('talent/beranda')) ? 'active' : '' }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="topnav-actions">
                <a href="{{ route('talent.verifikasi') }}" class="topnav-icon {{ request()->routeIs('talent.verifikasi*') ? 'active' : '' }}" title="Verifikasi" aria-label="Verifikasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/></svg>
                </a>
                <a href="{{ route('talent.asesmen') }}" class="topnav-icon {{ request()->routeIs('talent.asesmen*') ? 'active' : '' }}" title="Asesmen Gaya Kerja" aria-label="Asesmen Gaya Kerja">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="M9 14h6"/><path d="M9 18h6"/><path d="M9 10h6"/></svg>
                </a>
                <a href="{{ route('talent.profil') }}" class="topnav-icon {{ request()->routeIs('talent.profil*') ? 'active' : '' }}" title="Profil & Portofolio" aria-label="Profil & Portofolio">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="14" rx="1.5"/><rect width="7" height="7" x="3" y="14" rx="1.5"/></svg>
                </a>

                <span class="topnav-divider" aria-hidden="true"></span>

                <details class="topnav-user">
                    <summary aria-label="Menu akun">
                        <span class="user-avatar">{{ $tInitial }}</span>
                    </summary>
                    <div class="topnav-menu">
                        <div class="user-snippet">
                            <div class="user-avatar">{{ $tInitial }}</div>
                            <div class="user-info">
                                <div class="name">{{ $tUser->name }}</div>
                                <div class="role">Talenta Muda</div>
                            </div>
                        </div>
                        <a href="{{ route('talent.profil') }}">Profil & Portofolio</a>
                        <a href="{{ route('talent.verifikasi') }}">Verifikasi</a>
                        <a href="{{ route('talent.asesmen') }}">Asesmen Gaya Kerja</a>
                        <form action="{{ route('logout') }}" method="POST"
                              data-confirm="Apakah Anda yakin ingin keluar dari sesi akun Talenta Muda saat ini?"
                              data-confirm-title="Keluar dari Akun?"
                              data-confirm-type="danger"
                              data-confirm-btn="Ya, Keluar Akun">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </header>

        <!-- Main Content -->
        <main class="app-main">
            <div class="app-surface @yield('surface_class')">
            @if(session('success'))
                <div class="alert alert-success">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('js/tandang-dialog.js') }}"></script>
    <script>
        // Tutup menu akun saat klik di luar.
        document.addEventListener('click', function (e) {
            document.querySelectorAll('.topnav-user[open]').forEach(function (d) {
                if (!d.contains(e.target)) d.removeAttribute('open');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>

