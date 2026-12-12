<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Daftar Akun Sopir - Fleet Tracker</title>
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
            <div class="col-lg-6 col-md-8">
                <div class="text-center mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 mb-2" style="width: 42px; height: 42px;">
                        <i class="fas fa-truck-moving"></i>
                    </span>
                    <h4 class="fw-bold mb-1">Registrasi Sopir Armada</h4>
                    <p class="text-muted small">Lengkapi data diri dan informasi SIM untuk mengakses portal operasional.</p>
                </div>

                <div class="auth-card p-4 p-md-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Ahmad Fauzi" required autofocus>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Handphone / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="081234567890" required>
                                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nomor SIM <span class="text-danger">*</span></label>
                                <input type="text" name="no_sim" class="form-control @error('no_sim') is-invalid @enderror" value="{{ old('no_sim') }}" placeholder="Nomor SIM aktif" required>
                                @error('no_sim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Masa Berlaku SIM <span class="text-danger">*</span></label>
                                <input type="date" name="masa_berlaku_sim" class="form-control @error('masa_berlaku_sim') is-invalid @enderror" value="{{ old('masa_berlaku_sim') }}" required>
                                @error('masa_berlaku_sim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="pw-wrapper">
                                    <input id="reg_password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                                    <button type="button" class="pw-toggle-btn" onclick="togglePassword('reg_password', this)" aria-label="Tampilkan atau sembunyikan password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                <div class="pw-wrapper">
                                    <input id="reg_password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                                    <button type="button" class="pw-toggle-btn" onclick="togglePassword('reg_password_confirmation', this)" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i> Daftar Sekarang
                            </button>
                        </div>

                        <div class="text-center mt-3 small text-muted">
                            Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Login di sini</a>
                        </div>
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