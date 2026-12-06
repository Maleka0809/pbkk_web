<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIAKAD Akademik — Laravel 12')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --lrv-red: #EF4444;
            --lrv-red-dark: #DC2626;
            --lrv-slate: #0F172A;
            --lrv-slate-2: #1E293B;
            --lrv-bg: #F1F5F9;
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--lrv-bg);
            color: #1E293B;
        }
        .sidebar {
            width: 265px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%);
            color: #ffffff;
            flex-shrink: 0;
        }
        .brand-laravel {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: #ffffff;
            font-weight: 800;
            padding: 6px 11px;
            border-radius: 9px;
            letter-spacing: 0.4px;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            padding: 10px 16px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 0.92rem;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(239, 68, 68, 0.16);
            color: #ffffff;
            font-weight: 600;
            border-left: 3px solid var(--lrv-red);
        }
        .sidebar .nav-link i {
            width: 22px;
            display: inline-block;
            color: #F87171;
        }
        .card-panel {
            background: #ffffff;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .btn-laravel {
            background-color: var(--lrv-red-dark);
            color: #ffffff;
            font-weight: 600;
            border: none;
        }
        .btn-laravel:hover {
            background-color: #B91C1C;
            color: #ffffff;
        }
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FEE2E2, #FECACA);
            color: #B91C1C;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2 mb-4 px-2 pt-1">
            <span class="brand-laravel"><i class="bi bi-mortarboard-fill me-1"></i>SIAKAD</span>
            <div>
                <div class="fw-bold small lh-1">Laravel 12</div>
                <span class="text-white-50" style="font-size: 11px;">Academic MVC</span>
            </div>
        </a>

        <div class="px-2 mb-3">
            <div class="p-2 px-3 rounded-3" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);">
                <div class="small text-white-50" style="font-size: 11px;">SEMESTER AKTIF</div>
                <div class="fw-bold small text-white">2026/2027 Gasal</div>
            </div>
        </div>

        <nav class="nav flex-column flex-grow-1">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard Akademik
            </a>
            <a class="nav-link {{ request()->routeIs('mahasiswa.index') || request()->routeIs('mahasiswa.show') || request()->routeIs('mahasiswa.edit') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                <i class="bi bi-people-fill"></i> Data Mahasiswa (CRUD)
            </a>
            <a class="nav-link {{ request()->routeIs('mahasiswa.create') ? 'active' : '' }}" href="{{ route('mahasiswa.create') }}">
                <i class="bi bi-person-plus-fill"></i> Tambah Mahasiswa
            </a>
            <a class="nav-link {{ request()->routeIs('prodi.*') ? 'active' : '' }}" href="{{ route('prodi.index') }}">
                <i class="bi bi-building-fill"></i> Master Program Studi
            </a>
            <a class="nav-link {{ request()->routeIs('matakuliah.*') ? 'active' : '' }}" href="{{ route('matakuliah.index') }}">
                <i class="bi bi-journal-bookmark-fill"></i> Mata Kuliah & SKS
            </a>
        </nav>

        <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 px-2 small text-white-50">
            <div class="fw-semibold text-white">Latihan 12 PBKK</div>
            <div>Maleka Ghaniya &bull; 5025241189</div>
            <div class="mt-1"><span class="badge bg-danger">Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span></div>
        </div>
    </aside>

    <div class="flex-grow-1 p-4" style="min-width: 0;">
        <header class="card-panel p-3 px-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-dark">@yield('page_heading', 'Sistem Informasi Akademik Mahasiswa')</h5>
                <small class="text-muted">@yield('page_subtitle', 'Implementasi Eloquent ORM, Migration, Seeder, Blade, & Resource Controller')</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                    <i class="bi bi-lightning-charge-fill me-1"></i>Eloquent ORM + MySQL
                </span>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <div class="fw-bold small mb-1"><i class="bi bi-x-octagon-fill me-1"></i>Validasi Gagal — Periksa kembali isian form:</div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
