<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FauzanKos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #05368a 60%, #002159 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1.25px, transparent 1.25px);
            background-size: 26px 26px;
            pointer-events: none;
        }
        .bg-orb-1 {
            position: fixed;
            top: -100px;
            left: -80px;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, transparent 70%);
            pointer-events: none;
        }
        .bg-orb-2 {
            position: fixed;
            bottom: -120px;
            right: -80px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 193, 7, 0.18) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Panel Kiri Branding dengan Motif Arsitektur & Ilustrasi Gedung */
        .login-brand-panel {
            position: relative;
            background: linear-gradient(160deg, #0b5ed7 0%, #06357a 100%);
            overflow: hidden;
        }
        .login-brand-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg stroke='%23ffffff' stroke-opacity='0.08' stroke-width='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        .login-building-svg {
            position: absolute;
            right: -10px;
            bottom: 45px;
            width: 175px;
            height: 140px;
            opacity: 0.15;
            pointer-events: none;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body>
<div class="bg-orb-1"></div>
<div class="bg-orb-2"></div>

<div class="container py-4 position-relative" style="z-index: 2;">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="row g-0">
                    <!-- Panel Kiri: Branding & Informasi Kos -->
                    <div class="col-md-5 login-brand-panel text-white p-4 p-lg-5 d-flex flex-column justify-content-between">
                        <div class="position-relative" style="z-index: 2;">
                            <a href="{{ route('home') }}" class="text-white text-decoration-none fw-bold fs-4 d-inline-block mb-4">
                                <i class="bi bi-house-heart-fill me-2"></i>FAUZANKOS
                            </a>
                            <h4 class="fw-bold mb-3">Selamat Datang Kembali!</h4>
                            <p class="small opacity-85 mb-4">Masuk untuk mengelola hunian, cek tagihan bulanan, pilih metode pembayaran, atau ajukan keluhan fasilitas.</p>

                            <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-3 p-3 small">
                                <div class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Akses Tagihan & Bukti Bayar</div>
                                <div class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Laporan Perbaikan Cepat</div>
                                <div><i class="bi bi-check-circle-fill text-warning me-2"></i>Info Kamar & Fasilitas Lengkap</div>
                            </div>
                        </div>

                        <!-- Ilustrasi Gedung Hunian Vector -->
                        <svg class="login-building-svg" viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="15" y="25" width="42" height="75" rx="3" fill="#ffffff"/>
                            <rect x="63" y="10" width="45" height="90" rx="3" fill="#ffffff"/>
                            <rect x="23" y="35" width="8" height="8" rx="1" fill="#0d6efd"/>
                            <rect x="39" y="35" width="8" height="8" rx="1" fill="#0d6efd"/>
                            <rect x="23" y="50" width="8" height="8" rx="1" fill="#0d6efd"/>
                            <rect x="39" y="50" width="8" height="8" rx="1" fill="#0d6efd"/>
                            <rect x="72" y="22" width="9" height="9" rx="1" fill="#0d6efd"/>
                            <rect x="90" y="22" width="9" height="9" rx="1" fill="#0d6efd"/>
                            <rect x="72" y="38" width="9" height="9" rx="1" fill="#0d6efd"/>
                            <rect x="90" y="38" width="9" height="9" rx="1" fill="#0d6efd"/>
                            <rect x="72" y="54" width="9" height="9" rx="1" fill="#0d6efd"/>
                            <rect x="90" y="54" width="9" height="9" rx="1" fill="#0d6efd"/>
                            <rect x="80" y="76" width="12" height="24" fill="#0d6efd"/>
                        </svg>

                        <div class="mt-4 position-relative" style="z-index: 2;">
                            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm w-100 rounded-3">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>

                    <!-- Panel Kanan: Form Login -->
                    <div class="col-md-7 bg-white p-4 p-lg-5">
                        <div class="mb-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold mb-2">PORTAL AKUN</span>
                            <h4 class="fw-bold text-dark mb-1">Masuk ke Akun</h4>
                            <p class="text-muted small mb-0">Silakan masukkan Email dan Password Anda</p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success small py-2 rounded-3">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger small py-2 rounded-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                                    <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Masukkan password" required>
                                    <button class="btn btn-light border" type="button" onclick="togglePassword()" title="Lihat/Sembunyikan Password">
                                        <i class="bi bi-eye text-muted" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3 rounded-3 shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                            </button>
                        </form>

                        <hr class="opacity-50">
                        <div class="text-center">
                            <small class="text-muted d-block mb-2">Calon penghuni baru?</small>
                            <div class="d-grid gap-2">
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm fw-semibold rounded-3">
                                    <i class="bi bi-person-plus me-1"></i>Daftar Akun Dulu (Pilih Kamar Nanti)
                                </a>
                                <a href="{{ route('home') }}#katalog-kamar" class="btn btn-light border btn-sm text-primary fw-semibold rounded-3">
                                    <i class="bi bi-calendar-check me-1"></i>Lihat & Booking Kamar di Homepage
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('loginPassword');
    const icon = document.getElementById('toggleIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>
