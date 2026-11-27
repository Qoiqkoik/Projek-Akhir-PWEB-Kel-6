<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FauzanKos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #002b80 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="row g-0">
                    <!-- Panel Kiri: Branding & Informasi Kos -->
                    <div class="col-md-5 bg-primary text-white p-4 p-lg-5 d-flex flex-column justify-content-between" style="background: linear-gradient(160deg, #0b5ed7 0%, #06357a 100%);">
                        <div>
                            <a href="{{ route('home') }}" class="text-white text-decoration-none fw-bold fs-4 d-inline-block mb-4">
                                <i class="bi bi-house-heart-fill me-2"></i>FAUZANKOS
                            </a>
                            <h4 class="fw-bold mb-3">Selamat Datang Kembali!</h4>
                            <p class="small opacity-75">Masuk untuk mengelola hunian, cek tagihan bulanan, pilih metode pembayaran, atau ajukan keluhan fasilitas.</p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm w-100">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>

                    <!-- Panel Kanan: Form Login -->
                    <div class="col-md-7 bg-white p-4 p-lg-5">
                        <h4 class="fw-bold text-dark mb-1">Masuk ke Akun</h4>
                        <p class="text-muted small mb-4">Silakan masukkan Email dan Password Anda</p>

                        @if(session('success'))
                            <div class="alert alert-success small py-2">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger small py-2">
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
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                            </button>
                        </form>

                        <hr>
                        <div class="text-center">
                            <small class="text-muted d-block mb-2">Belum punya kamar / calon penghuni baru?</small>
                            <a href="{{ route('home') }}#katalog-kamar" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                                <i class="bi bi-calendar-check me-1"></i>Pilih & Booking Kamar di Homepage
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
