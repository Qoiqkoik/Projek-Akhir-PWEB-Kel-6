<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FauzanKos') - Sistem Manajemen Kos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #eef3fa;
            /* Kombinasi Corak Topografi/Geometris + Dot Grid + Aura Cahaya */
            background-image:
                /* 1. Aura cahaya sudut (Mesh Glow) */
                radial-gradient(at 88% 12%, rgba(13, 110, 253, 0.13) 0px, transparent 42%),
                radial-gradient(at 8% 55%, rgba(6, 182, 212, 0.11) 0px, transparent 40%),
                radial-gradient(at 92% 88%, rgba(245, 158, 11, 0.09) 0px, transparent 38%),
                /* 2. Corak Garis Arsitektur & Gelombang Abstrak */
                url("data:image/svg+xml,%3Csvg width='180' height='180' viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230d6efd' stroke-opacity='0.065' stroke-width='1.2'%3E%3Cpath d='M-20 40 C 40 10, 80 70, 140 40 S 220 10, 260 40'/%3E%3Cpath d='M-20 90 C 40 60, 80 120, 140 90 S 220 60, 260 90'/%3E%3Cpath d='M-20 140 C 40 110, 80 170, 140 140 S 220 110, 260 140'/%3E%3Ccircle cx='145' cy='35' r='18' stroke-dasharray='4 4'/%3E%3Cpolygon points='35,125 48,145 22,145'/%3E%3C/g%3E%3C/svg%3E"),
                /* 3. Pola Titik Grid Halus */
                radial-gradient(#94a3b8 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 220px 220px, 24px 24px;
            background-attachment: fixed;
            color: #1e293b;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #0b5ed7 0%, #0d6efd 60%, #1d7afc 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }
        .navbar-brand {
            letter-spacing: 0.5px;
        }
        .nav-link {
            border-radius: 8px;
            padding: 6px 12px !important;
            transition: all 0.2s ease;
        }
        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
        }
        /* Efek Kartu Glassmorphism Halus agar Corak Belakang Terlihat Artistik */
        .card {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .card:hover {
            box-shadow: 0 12px 28px rgba(13, 110, 253, 0.08) !important;
        }
        .card-header.bg-white {
            background-color: rgba(255, 255, 255, 0.65) !important;
        }
        .table thead th {
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        .footer-custom {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm sticky-top">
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

<footer class="footer-custom border-top text-center text-muted py-3 mt-auto small">
    &copy; 2026 <strong>FAUZANKOS</strong> — Sistem Informasi Manajemen Kos
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
