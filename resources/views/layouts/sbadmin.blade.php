<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>@yield('title', 'Fleet Tracker') - Manajemen Armada</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('template/css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        :root {
            --ft-bg: #f8fafc;
            --ft-sidebar: #0f172a;
            --ft-sidebar-hover: rgba(255, 255, 255, 0.06);
            --ft-sidebar-active: rgba(59, 130, 246, 0.16);
            --ft-primary: #2563eb;
            --ft-border: #e2e8f0;
            --ft-text: #0f172a;
            --ft-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--ft-bg);
            color: var(--ft-text);
        }

        /* Top Navbar */
        .sb-topnav {
            background-color: #ffffff !important;
            border-bottom: 1px solid var(--ft-border);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .sb-topnav .navbar-brand {
            color: var(--ft-text) !important;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .sb-topnav .btn-link,
        .sb-topnav .nav-link {
            color: #334155 !important;
            font-weight: 500;
        }

        /* Sidebar */
        .sb-sidenav-dark {
            background-color: var(--ft-sidebar);
        }
        .sb-sidenav-dark .sb-sidenav-menu {
            padding-bottom: 1.5rem;
        }
        .sb-sidenav-dark .sb-sidenav-menu .sb-sidenav-menu-heading {
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            padding: 1.25rem 1.25rem 0.5rem;
        }
        .sb-sidenav-dark .sb-sidenav-menu .nav-link {
            color: #cbd5e1;
            font-size: 0.875rem;
            font-weight: 500;
            margin: 0.15rem 0.75rem;
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            transition: all 0.15s ease;
        }
        .sb-sidenav-dark .sb-sidenav-menu .nav-link:hover {
            color: #ffffff;
            background-color: var(--ft-sidebar-hover);
        }
        .sb-sidenav-dark .sb-sidenav-menu .nav-link.active {
            color: #ffffff;
            background-color: var(--ft-sidebar-active);
            font-weight: 600;
        }
        .sb-sidenav-dark .sb-sidenav-menu .nav-link .sb-nav-link-icon {
            color: #94a3b8;
            width: 1.25rem;
            text-align: center;
            margin-right: 0.65rem;
        }
        .sb-sidenav-dark .sb-sidenav-menu .nav-link.active .sb-nav-link-icon {
            color: #60a5fa;
        }
        .sb-sidenav-dark .sb-sidenav-footer {
            background-color: #090f1d;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.8rem;
            color: #94a3b8;
            padding: 0.85rem 1.25rem;
        }

        /* Page Header */
        .ft-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ft-primary);
            margin-bottom: 0.25rem;
        }
        .ft-page-title {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ft-text);
            margin-bottom: 0.2rem;
        }
        .ft-page-subtitle {
            font-size: 0.875rem;
            color: var(--ft-muted);
        }

        /* Modern Cards */
        .card {
            border: 1px solid var(--ft-border);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            background-color: #ffffff;
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 1rem 1.35rem;
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--ft-text);
        }
        .card-body {
            padding: 1.35rem;
        }

        /* Modern Tables */
        .table {
            margin-bottom: 0;
            font-size: 0.875rem;
        }
        .table thead th {
            background-color: #f8fafc !important;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-top: none;
            border-bottom: 1px solid var(--ft-border);
            padding: 0.85rem 1rem;
        }
        .table tbody td {
            padding: 0.9rem 1rem;
            border-color: #f1f5f9;
            vertical-align: middle;
        }
        .table-bordered > :not(caption) > * > * {
            border-width: 0 0 1px 0;
        }
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Soft Badges & Buttons */
        .badge {
            font-weight: 600;
            padding: 0.42em 0.75em;
            border-radius: 999px;
            font-size: 0.72rem;
        }
        .badge-soft-success { background-color: #dcfce7; color: #15803d; }
        .badge-soft-warning { background-color: #fef3c7; color: #b45309; }
        .badge-soft-danger  { background-color: #fee2e2; color: #b91c1c; }
        .badge-soft-primary { background-color: #dbeafe; color: #1d4ed8; }
        .badge-soft-info    { background-color: #e0f2fe; color: #0369a1; }
        .badge-soft-secondary { background-color: #f1f5f9; color: #475569; }

        .btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.5rem 1rem;
        }
        .btn-sm {
            border-radius: 8px;
            padding: 0.35rem 0.65rem;
            font-size: 0.78rem;
        }
        .btn-primary {
            background-color: var(--ft-primary);
            border-color: var(--ft-primary);
        }

        /* Form Inputs */
        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 0.55rem 0.85rem;
            font-size: 0.875rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--ft-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .breadcrumb {
            font-size: 0.82rem;
        }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-light">
        <a class="navbar-brand ps-3" href="{{ route('dashboard') }}">
            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 me-2" style="width: 32px; height: 32px;">
                <i class="fas fa-truck-moving fa-sm"></i>
            </span>
            Fleet Tracker
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="navbar-nav ms-auto me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown">
                    <span class="d-inline-flex align-items-center justify-content-center bg-light border rounded-circle text-primary fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                    <span class="badge badge-soft-primary text-uppercase">{{ Auth::user()->role }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="fas fa-user-cog me-2 text-muted"></i>Profil Akun</a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu Utama</div>
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>

                        <div class="sb-sidenav-menu-heading">Operasional Armada</div>
                        @if(Auth::user()->role === 'admin')
                            <a class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-car"></i></div>
                                Data Armada
                            </a>
                        @endif
                        <a class="nav-link {{ request()->routeIs('inspections.*') ? 'active' : '' }}" href="{{ route('inspections.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                            Inspeksi Harian (P2H)
                        </a>
                        <a class="nav-link {{ request()->routeIs('trips.*') ? 'active' : '' }}" href="{{ route('trips.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-route"></i></div>
                            Log Perjalanan
                        </a>
                        <a class="nav-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}" href="{{ route('schedules.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                            Jadwal Berkala
                        </a>
                        <a class="nav-link {{ request()->routeIs('fuels.*') ? 'active' : '' }}" href="{{ route('fuels.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-gas-pump"></i></div>
                            Konsumsi BBM
                        </a>

                        <div class="sb-sidenav-menu-heading">Perawatan & Servis</div>
                        <a class="nav-link {{ request()->routeIs('workshops.*') ? 'active' : '' }}" href="{{ route('workshops.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                            Mitra Bengkel
                        </a>
                        <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-wrench"></i></div>
                            Pengajuan & Riwayat Servis
                        </a>
                        @if(Auth::user()->role === 'admin')
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                Laporan Biaya
                            </a>

                            <div class="sb-sidenav-menu-heading">Manajemen Pengguna</div>
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Data Sopir & Pengguna
                            </a>
                            <a class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}" href="{{ route('activities.index') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-history"></i></div>
                                Log Aktivitas
                            </a>
                        @endif

                        <div class="sb-sidenav-menu-heading">Akun Saya</div>
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-id-card"></i></div>
                            Profil & Data SIM
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;">Login sebagai</div>
                    <div class="text-white text-truncate fw-semibold">{{ Auth::user()->email }}</div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main class="pb-5">
                <div class="container-fluid px-4">
                    @yield('content')
                </div>
            </main>
            <footer class="py-3 bg-white border-top mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small text-muted">
                        <div>Copyright &copy; Fleet & Maintenance Tracker {{ date('Y') }}</div>
                        <div>Sistem Manajemen Armada</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('template/js/scripts.js') }}"></script>
    @stack('scripts')
</body>
</html>