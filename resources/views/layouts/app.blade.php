<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Peminjaman Lab TEFA PPLG')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
        }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, #1a1f36 0%, #2d3561 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding-top: 0;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.2);
        }

        .sidebar-brand {
            padding: 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
            margin: 0;
        }

        .sidebar-brand small {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.75rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 8px;
        }

        .sidebar-section {
            padding: 15px 20px 5px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.35);
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 0;
        }

        .topbar {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .page-content {
            padding: 25px;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
            border-radius: 12px 12px 0 0 !important;
            padding: 16px 20px;
            font-weight: 600;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: #fff;
            border: none;
        }

        .stat-card .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 700;
        }

        /* Table */
        .table th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            border-top: none;
            background: #f8f9fa;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        /* Badge */
        .badge {
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 6px;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            font-size: 0.875rem;
        }

        .btn-sm {
            padding: 5px 12px;
        }

        /* Alert */
        .alert {
            border-radius: 10px;
            border: none;
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="bi bi-laptop me-2"></i>Lab TEFA PPLG</h5>
            <small>Sistem Peminjaman Peralatan</small>
        </div>

        <div class="pt-2">
            <div class="sidebar-section">Menu Utama</div>

            <a href="{{ route('loans.index') }}" class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Peminjaman
            </a>

            <div class="sidebar-section">Master Data</div>

            <a href="{{ route('equipments.index') }}"
                class="nav-link {{ request()->routeIs('equipments.*') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Peralatan
            </a>

            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Pengguna
            </a>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        {{-- TOPBAR --}}
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-semibold">@yield('page-title', 'Dashboard')</h6>
                <small class="text-muted">@yield('page-subtitle', 'Lab TEFA PPLG')</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary">
                    <i class="bi bi-circle-fill me-1" style="font-size:0.5rem"></i>Online
                </span>
            </div>
        </div>

        {{-- PAGE CONTENT --}}
        <div class="page-content">

            {{-- Alert Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
