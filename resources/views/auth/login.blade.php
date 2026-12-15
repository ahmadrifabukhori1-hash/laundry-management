<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ $pengaturanLaundry->nama_laundry ?? 'Laundry Kiloan' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #f4f7fb;
            color: #0f172a;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            background:
                radial-gradient(600px circle at 18% 20%, rgba(56, 189, 248, 0.2), transparent 60%),
                radial-gradient(520px circle at 82% 25%, rgba(99, 102, 241, 0.16), transparent 58%),
                radial-gradient(640px circle at 50% 90%, rgba(168, 85, 247, 0.14), transparent 62%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(148, 163, 184, 0.28);
            border-radius: 1.1rem;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }
        .brand-icon {
            width: 56px;
            height: 56px;
            border-radius: 1rem;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        }
        .btn-aurora {
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            border: none;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.24);
        }
        .btn-aurora:hover {
            background: linear-gradient(135deg, #1d4ed8, #0284c7);
        }
    </style>
</head>
<body class="d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-9 col-md-6 col-lg-4">
            <div class="card glass-card">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="brand-icon mb-3">
                            <i class="bi bi-basket2-fill fs-3"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">{{ $pengaturanLaundry->nama_laundry ?? 'Laundry Kiloan' }}</h4>
                        <p class="text-muted small mb-0">Login Karyawan (Shift 1 / Shift 2)</p>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-info small">{{ session('status') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label small fw-semibold">Username atau Email</label>
                            <input id="login" type="text" name="login" value="{{ old('login') }}" class="form-control" placeholder="contoh: shift1 atau shift2" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Password</label>
                            <input id="password" type="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-aurora py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center text-muted small mt-3 mb-0">
                <i class="bi bi-clock me-1"></i>Jam Operasional: {{ $pengaturanLaundry->jam_operasional ?? '07.00 - 21.00' }}
            </p>
        </div>
    </div>
</div>
</body>
</html>
