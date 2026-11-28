<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FauzanKos') - Sistem Manajemen Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar-brand {
            letter-spacing: 0.5px;
        }
        .nav-link {
            border-radius: 6px;
            padding: 6px 12px !important;
            transition: background-color 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.18);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-house-heart-fill me-1"></i> FAUZANKOS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            @auth
                <ul class="navbar-nav me-auto gap-1">
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.kamars.*') ? 'active fw-bold' : '' }}" href="{{ route('admin.kamars.index') }}">
                                <i class="bi bi-door-open me-1"></i>Data Kamar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.penghunis.*') ? 'active fw-bold' : '' }}" href="{{ route('admin.penghunis.index') }}">
                                <i class="bi bi-people me-1"></i>Data Penghuni
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pembayarans.*') ? 'active fw-bold' : '' }}" href="{{ route('admin.pembayarans.index') }}">
                                <i class="bi bi-cash-coin me-1"></i>Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pengaduans.*') ? 'active fw-bold' : '' }}" href="{{ route('admin.pengaduans.index') }}">
                                <i class="bi bi-exclamation-diamond me-1"></i>Pengaduan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active fw-bold' : '' }}" href="{{ route('admin.laporan.index') }}">
                                <i class="bi bi-bar-chart-line me-1"></i>Laporan
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('penghuni.dashboard') ? 'active fw-bold' : '' }}" href="{{ route('penghuni.dashboard') }}">
                                <i class="bi bi-house-door me-1"></i>Dashboard & Fasilitas
                            </a>
                        </li>

                        {{-- Menu Tagihan & Pengaduan hanya untuk penghuni berstatus aktif --}}
                        @if(auth()->user()->penghuni?->status === 'aktif')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('penghuni.tagihan*') ? 'active fw-bold' : '' }}" href="{{ route('penghuni.tagihan') }}">
                                    <i class="bi bi-wallet2 me-1"></i>Tagihan Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('penghuni.pengaduan*') ? 'active fw-bold' : '' }}" href="{{ route('penghuni.pengaduan') }}">
                                    <i class="bi bi-tools me-1"></i>Pengaduan Saya
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('penghuni.profil*') ? 'active fw-bold' : '' }}" href="{{ route('penghuni.profil') }}">
                                <i class="bi bi-person-circle me-1"></i>Profil
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-2 text-white">
                    <span class="badge bg-light text-primary px-2 py-1">
                        <i class="bi bi-person-badge me-1"></i>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
            @else
                <div class="ms-auto d-flex gap-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Homepage Kos</a>
                    <a href="{{ route('login') }}" class="btn btn-light text-primary fw-bold btn-sm">Login</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-white border-top text-center text-muted py-3 mt-auto small">
    &copy; 2026 <strong>FAUZANKOS</strong> — Sistem Informasi Manajemen Kos
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>