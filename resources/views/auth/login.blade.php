<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIMASET</title>

    {{-- Samakan dengan link CSS di layouts/app.blade.php --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">

    <style>
        .authentication-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1rem;
            background: #f5f5f9;
        }
        .authentication-inner { width: 100%; max-width: 420px; }
        .app-brand-text { font-size: 1.75rem; font-weight: 700; color: #696cff; letter-spacing: .5px; }
    </style>
</head>
<body>
<div class="authentication-wrapper">
    <div class="authentication-inner">
        <div class="card shadow-sm">
            <div class="card-body p-4">

                {{-- Brand --}}
                <div class="text-center mb-4">
                    <span class="app-brand-text">SIMASET</span>
                    <p class="text-muted mt-1 mb-0">Sistem Manajemen Inventaris &amp; Pemeliharaan Aset</p>
                </div>

                <h5 class="mb-1">Selamat datang! 👋</h5>
                <p class="text-muted mb-4">Silakan login untuk melanjutkan.</p>

                {{-- Flash message --}}
                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="admin@simaset.test" autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary d-grid w-100">Masuk</button>
                </form>

            </div>
        </div>

        <p class="text-center text-muted mt-3 mb-0">&copy; {{ date('Y') }} SIMASET</p>
    </div>
</div>
</body>
</html>