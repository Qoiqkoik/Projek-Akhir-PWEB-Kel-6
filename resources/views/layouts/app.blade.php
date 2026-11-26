<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAUZANKOS - @yield('title', 'Sistem Manajemen Kos')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">FAUZANKOS</a>
            @auth
            <ul class="navbar-nav me-auto">
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.kamars.index') }}">Data Kamar</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.penghunis.index') }}">Data Penghuni</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.pembayarans.index') }}">Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.pengaduans.index') }}">Pengaduan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.laporan.index') }}">Laporan</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('penghuni.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('penghuni.tagihan') }}">Tagihan Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('penghuni.pengaduan') }}">Pengaduan Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('penghuni.profil') }}">Profil</a></li>
                @endif
            </ul>
            <div class="d-flex align-items-center text-white gap-3">
                <small>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</small>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
