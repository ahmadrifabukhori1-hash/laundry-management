<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $pengaturanLaundry->nama_laundry ?? 'Laundry Kiloan')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.82);
            --glass-border: rgba(148, 163, 184, 0.28);
            --ink-main: #0f172a;
            --ink-muted: #64748b;
        }

        body {
            min-height: 100vh;
            background-color: #f4f7fb;
            color: var(--ink-main);
            overflow-x: hidden;
            position: relative;
        }

        /* Soft Light Aurora Glow Backdrop */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                radial-gradient(620px circle at 10% 8%, rgba(56, 189, 248, 0.16), transparent 60%),
                radial-gradient(580px circle at 90% 12%, rgba(99, 102, 241, 0.14), transparent 58%),
                radial-gradient(680px circle at 50% 95%, rgba(168, 85, 247, 0.11), transparent 62%);
        }

        /* Light Glass Navbar */
        .glass-navbar {
            background: rgba(255, 255, 255, 0.82) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        }
        .glass-navbar .navbar-brand {
            color: #0f172a !important;
            letter-spacing: -0.2px;
        }
        .glass-navbar .nav-link {
            color: #475569 !important;
            border-radius: 0.55rem;
            padding: 0.42rem 0.72rem !important;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all .16s ease;
            white-space: nowrap;
        }
        .glass-navbar .nav-link:hover {
            color: #0d6efd !important;
            background: rgba(13, 110, 253, 0.08);
        }
        .glass-navbar .nav-link.active {
            color: #0d6efd !important;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.12), rgba(56, 189, 248, 0.14));
            border: 1px solid rgba(13, 110, 253, 0.22);
            font-weight: 600;
        }

        /* Profile Pill */
        .profile-pill {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--glass-border);
            border-radius: 999px;
            padding: 0.22rem 0.75rem 0.22rem 0.28rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: #fff;
            font-weight: 700;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Light Glass Cards */
        .card {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--glass-border) !important;
            border-radius: 0.9rem !important;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05) !important;
        }
        .card-header {
            background: rgba(255, 255, 255, 0.65) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.2) !important;
            border-top-left-radius: 0.9rem !important;
            border-top-right-radius: 0.9rem !important;
        }
        .card.text-bg-primary {
            background: linear-gradient(135deg, #2563eb, #0ea5e9) !important;
            border: none !important;
        }
        .card.text-bg-warning {
            background: linear-gradient(135deg, #f59e0b, #fbbf24) !important;
            border: none !important;
            color: #1e293b !important;
        }
        .card.text-bg-success {
            background: linear-gradient(135deg, #10b981, #06b6d4) !important;
            border: none !important;
        }
        .card.text-bg-dark {
            background: linear-gradient(135deg, #334155, #4f46e5) !important;
            border: none !important;
        }

        .table thead th {
            color: var(--ink-muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .service-card {
            background: rgba(255, 255, 255, 0.92) !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
        }
        .service-card:hover {
            border-color: #2563eb !important;
            background: #f0f7ff !important;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.12) !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            border: none;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.22);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #0284c7);
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-md navbar-light glass-navbar sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <i class="bi bi-basket2-fill text-primary"></i>
            <span>{{ $pengaturanLaundry->nama_laundry ?? 'Laundry Kiloan' }}</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto ms-md-3 gap-1 mt-2 mt-md-0">
                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}"><i class="bi bi-receipt me-1"></i>Order</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}"><i class="bi bi-people me-1"></i>Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}"><i class="bi bi-tags me-1"></i>Layanan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tarif-jarak.*') ? 'active' : '' }}" href="{{ route('tarif-jarak.index') }}"><i class="bi bi-truck me-1"></i>Tarif Jarak</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('laporan') ? 'active' : '' }}" href="{{ route('laporan') }}"><i class="bi bi-graph-up-arrow me-1"></i>Laporan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}" href="{{ route('pengaturan.index') }}"><i class="bi bi-gear me-1"></i>Pengaturan</a></li>
                @endauth
            </ul>

            @auth
                @php
                    $words = preg_split('/\s+/', trim(auth()->user()->name));
                    $initials = strtoupper(substr($words[0] ?? 'K', 0, 1) . substr($words[1] ?? '', 0, 1));
                @endphp
                <div class="d-flex align-items-center gap-2 mt-3 mt-md-0">
                    <div class="profile-pill d-flex align-items-center gap-2">
                        <span class="avatar-circle">{{ $initials }}</span>
                        <div class="lh-sm">
                            <div class="small fw-semibold text-dark">{{ auth()->user()->name }}</div>
                            <div style="font-size: 0.7rem;" class="text-primary fw-semibold">{{ auth()->user()->shift }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" title="Keluar">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function() {
    try {
        const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
        const serverTz = @json(config('app.timezone'));
        if (tz && tz !== serverTz) {
            document.cookie = 'user_timezone=' + encodeURIComponent(tz) + '; path=/; max-age=31536000; SameSite=Lax';
            if (!sessionStorage.getItem('tz_synced_' + tz)) {
                sessionStorage.setItem('tz_synced_' + tz, '1');
                window.location.reload();
            }
        }
    } catch (e) {}
})();
</script>
@stack('scripts')
</body>
</html>
