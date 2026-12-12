<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login - Fleet Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('template/css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .auth-card {
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04);
            background: #ffffff;
        }
        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
        }
        .form-control {
            border-radius: 10px;
            padding: 0.55rem 0.85rem;
            font-size: 0.875rem;
            border-color: #cbd5e1;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        /* Sembunyikan ikon mata bawaan browser agar tidak dobel */
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }
        .pw-wrapper {
            position: relative;
        }
        .pw-wrapper .form-control {
            padding-right: 2.6rem;
        }
        .pw-toggle-btn {
            position: absolute;
            top: 50%;
            right: 0.75rem;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            padding: 0.25rem;
            cursor: pointer;
            line-height: 1;
        }
        .pw-toggle-btn:hover {
            color: #2563eb;
        }
        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.65rem 1rem;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="text-center mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 mb-2" style="width: 42px; height: 42px;">
                        <i class="fas fa-truck-moving"></i>
                    </span>
                    <h4 class="fw-bold mb-1">Fleet & Maintenance Tracker</h4>
                    <p class="text-muted small">Masuk untuk mengelola armada dan jadwal perawatan.</p>
                </div>

                <div class="auth-card p-4 p-md-5">
                    @if (session('status'))
                        <div class="alert alert-success small rounded-3 mb-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="username">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password" class="form-label mb-1">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="small text-muted text-decoration-none">Lupa password?</a>
                                @endif
                            </div>
                            <div class="pw-wrapper">
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
                                <button type="button" class="pw-toggle-btn" onclick="togglePassword('password', this)" aria-label="Tampilkan atau sembunyikan password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                            <label class="form-check-label small text-muted" for="remember_me">
                                Ingat sesi saya
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk
                            </button>
                        </div>

                        @if (Route::has('register'))
                            <div class="text-center mt-4 pt-3 border-top small text-muted">
                                Sopir baru belum punya akun?
                                <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Daftar sebagai Sopir</a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<i class="fas fa-eye"></i>';
            }
        }
    </script>
</body>
</html>