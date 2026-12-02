<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FauzanKos - Hunian Kos Nyaman & Strategis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f7fb;
            background-image: radial-gradient(#cbd5e1 1.15px, transparent 1.15px);
            background-size: 24px 24px;
            color: #1e293b;
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(135deg, #0b5ed7 0%, #0d6efd 60%, #1d7afc 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        /* Hero Section dengan Motif Geometris Arsitektur + Wave Divider */
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, #0d6efd 0%, #0644a3 60%, #002d73 100%);
            color: white;
            padding: 85px 0 135px 0;
            overflow: hidden;
        }
        .hero-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg stroke='%23ffffff' stroke-opacity='0.08' stroke-width='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        .hero-glow-1 {
            position: absolute;
            top: -80px;
            right: -60px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 193, 7, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-glow-2 {
            position: absolute;
            bottom: 30px;
            left: -80px;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }
        .hero-wave svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 75px;
        }

        /* Kartu Keunggulan Hero */
        .hero-feature-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 40px rgba(0, 29, 77, 0.28);
        }

        /* Kartu Fasilitas */
        .card-fasilitas {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .card-fasilitas:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 28px rgba(13, 110, 253, 0.1);
            border-color: rgba(13, 110, 253, 0.35);
        }
        .icon-box-fasilitas {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        /* Kartu Kamar & Placeholder Ilustrasi Hunian */
        .card-kamar {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
        }
        .card-kamar:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.1) !important;
        }
        .kamar-placeholder {
            height: 200px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .kamar-placeholder::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5zM0 20h2v20H0V20zm4 0h2v20H4V20zm4 0h2v20H8V20zm4 0h2v20h-2V20zm4 0h2v20h-2V20zm4 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2z' fill='%23ffffff' fill-opacity='0.14' fill-rule='evenodd'/%3E%3C/svg%3E");
            pointer-events: none;
        }
        .theme-vip {
            background: linear-gradient(135deg, #0d6efd 0%, #3b82f6 100%);
            color: #ffffff;
        }
        .theme-eksekutif {
            background: linear-gradient(135deg, #1e293b 0%, #334155 60%, #b45309 100%);
            color: #ffffff;
        }
        .theme-reguler {
            background: linear-gradient(135deg, #0284c7 0%, #38bdf8 100%);
            color: #ffffff;
        }
        .building-illustration {
            position: absolute;
            bottom: -4px;
            right: 12px;
            opacity: 0.22;
            width: 110px;
            height: 90px;
            pointer-events: none;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}"><i class="bi bi-house-heart-fill me-2"></i>FAUZANKOS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navHome">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navHome">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="#fasilitas">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link active" href="#katalog-kamar">Pilih Kamar</a></li>
            </ul>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('penghuni.dashboard') }}" class="btn btn-light fw-bold text-primary">
                        <i class="bi bi-speedometer2 me-1"></i>Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light">Masuk / Login</a>
                    <a href="#katalog-kamar" class="btn btn-warning fw-bold text-dark">Booking Sekarang</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero Banner -->
<section class="hero-section">
    <div class="hero-glow-1"></div>
    <div class="hero-glow-2"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 fw-bold rounded-pill shadow-sm">
                    <i class="bi bi-building-check me-1"></i>Hunian Mahasiswa & Karyawan
                </span>
                <h1 class="display-5 fw-bold mb-3">Temukan Kamar Kos Nyaman, Aman & Fasilitas Lengkap</h1>
                <p class="lead mb-4 opacity-90">Cek ketersediaan kamar secara real-time, pilih tipe kamar sesuai kebutuhanmu, dan ajukan booking langsung dari rumah.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#katalog-kamar" class="btn btn-warning btn-lg fw-bold text-dark px-4 shadow-sm">
                        <i class="bi bi-search me-2"></i>Lihat Daftar Kamar
                    </a>
                    @auth
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('penghuni.dashboard') }}" class="btn btn-outline-light btn-lg px-4">
                            Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Login Penghuni</a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="card hero-feature-card text-dark p-4 rounded-4">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-stars me-2"></i>Kenapa Memilih FauzanKos?</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2 fs-5"></i><span>Wi-Fi Kencang 24 Jam & Listrik Stabil</span></li>
                        <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2 fs-5"></i><span>Pembayaran Fleksibel (Tunai / Transfer)</span></li>
                        <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2 fs-5"></i><span>Layanan Pengaduan Kerusakan Cepat Tanggap</span></li>
                        <li class="mb-0 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2 fs-5"></i><span>Lingkungan Aman, Bersih & Bebas Banjir</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Divider SVG -->
    <div class="hero-wave">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="#ffffff"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" fill="#ffffff"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" fill="#ffffff"></path>
        </svg>
    </div>
</section>

<!-- Fasilitas Unggulan -->
<section id="fasilitas" class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold mb-2">KENYAMANAN TERJAMIN</span>
            <h3 class="fw-bold">Fasilitas Umum & Kamar</h3>
            <p class="text-muted">Semua fasilitas penunjang aktivitas harian sudah tersedia untuk seluruh penghuni</p>
        </div>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="p-4 card-fasilitas h-100">
                    <div class="icon-box-fasilitas bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-wifi fs-2"></i>
                    </div>
                    <h6 class="fw-bold mt-2">Free Wi-Fi High Speed</h6>
                    <small class="text-muted">Akses internet 24 jam di seluruh area kos</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-4 card-fasilitas h-100">
                    <div class="icon-box-fasilitas bg-success bg-opacity-10 text-success">
                        <i class="bi bi-shield-lock-fill fs-2"></i>
                    </div>
                    <h6 class="fw-bold mt-2">Keamanan & CCTV</h6>
                    <small class="text-muted">Area parkir motor luas & gerbang terkunci</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-4 card-fasilitas h-100">
                    <div class="icon-box-fasilitas bg-info bg-opacity-10 text-info">
                        <i class="bi bi-droplet-fill fs-2"></i>
                    </div>
                    <h6 class="fw-bold mt-2">Air Bersih & Dapur</h6>
                    <small class="text-muted">Dapur bersama, kulkas, dan area jemuran</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-4 card-fasilitas h-100">
                    <div class="icon-box-fasilitas bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-snow2 fs-2"></i>
                    </div>
                    <h6 class="fw-bold mt-2">Pilihan Reguler & VIP AC</h6>
                    <small class="text-muted">Kasur, lemari, meja belajar, hingga AC & KM dalam</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Katalog Kamar & Booking -->
<section id="katalog-kamar" class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Daftar Kamar FauzanKos</h3>
                <small class="text-muted">Pilih kamar berstatus <strong>Tersedia</strong> untuk langsung melakukan booking</small>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="row g-4">
            @forelse($kamars as $k)
            @php
                $themeClass = 'theme-reguler';
                if (str_contains(strtolower($k->tipe), 'eksekutif')) {
                    $themeClass = 'theme-eksekutif';
                } elseif (str_contains(strtolower($k->tipe), 'vip')) {
                    $themeClass = 'theme-vip';
                }
            @endphp
            <div class="col-md-4">
                <div class="card card-kamar shadow-sm h-100 rounded-4 overflow-hidden">
                    <div class="position-relative">
                        @if($k->foto)
                            <img src="{{ asset('storage/' . $k->foto) }}" class="card-img-top object-fit-cover" height="200" alt="Kamar {{ $k->nomor_kamar }}">
                        @else
                            <div class="kamar-placeholder {{ $themeClass }}">
                                <div class="bg-white bg-opacity-25 rounded-circle p-3 mb-2">
                                    <i class="bi bi-door-open-fill fs-2 text-white"></i>
                                </div>
                                <span class="fw-bold fs-5">Kamar {{ $k->nomor_kamar }}</span>
                                <small class="opacity-75">{{ $k->tipe }}</small>

                                <!-- Ilustrasi Gedung Hunian Vector -->
                                <svg class="building-illustration" viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                            </div>
                        @endif

                        <!-- Badge Status di Pojok Kanan Atas Gambar -->
                        <div class="position-absolute top-0 end-0 m-3">
                            @if($k->status === 'kosong')
                                <span class="badge bg-success shadow-sm px-3 py-2 rounded-pill">
                                    <i class="bi bi-check-circle-fill me-1"></i>Tersedia
                                </span>
                            @elseif($k->status === 'terisi')
                                <span class="badge bg-danger shadow-sm px-3 py-2 rounded-pill">Terisi</span>
                            @else
                                <span class="badge bg-warning text-dark shadow-sm px-3 py-2 rounded-pill">Perbaikan</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">Kamar {{ $k->nomor_kamar }}</h5>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">{{ $k->tipe }}</span>
                        </div>

                        <div class="mb-2">
                            <span class="badge bg-light text-dark border"><i class="bi bi-people-fill me-1 text-primary"></i>Kapasitas {{ $k->kapasitas }} Orang</span>
                        </div>

                        <h5 class="text-primary fw-bold my-2">Rp {{ number_format($k->harga_per_bulan, 0, ',', '.') }} <small class="text-muted fw-normal fs-6">/ bulan</small></h5>

                        <p class="small text-muted flex-grow-1 mb-3">
                            <strong>Fasilitas:</strong> {{ $k->fasilitas ?? 'Kasur, Lemari Pakaian, Meja Belajar, Wi-Fi' }}
                        </p>

                        <div class="mt-auto">
                            @if($k->status === 'kosong')
                                @guest
                                    <button type="button" class="btn btn-primary w-100 fw-bold py-2 rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalBooking"
                                        onclick="setKamarBooking('{{ $k->id }}', '{{ $k->nomor_kamar }} ({{ $k->tipe }})')">
                                        <i class="bi bi-calendar-check me-1"></i>Booking Kamar Ini
                                    </button>
                                @else
                                    <button class="btn btn-outline-secondary w-100 py-2 rounded-3" disabled>
                                        Login Aktif - Booking via Dashboard
                                    </button>
                                @endguest
                            @else
                                <button class="btn btn-light text-muted border w-100 py-2 rounded-3" disabled>
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">Belum ada data kamar yang ditampilkan.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Modal Form Pendaftaran & Booking Kamar -->
@guest
<div class="modal fade" id="modalBooking" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="bi bi-bookmark-check me-2"></i>Form Booking Kamar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="kamar_id" id="booking_kamar_id">
                    <div class="alert alert-info py-2 small">
                        Kamar dipilih: <strong id="booking_kamar_nama">-</strong>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nama Lengkap (Digunakan untuk Login)</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08..." required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Rencana Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">Password Akun</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">Ulangi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Kirim Pengajuan Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endguest

<footer class="bg-dark text-white text-center py-3 mt-5">
    <small>&copy; 2026 FauzanKos Management System. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function setKamarBooking(id, nama) {
        document.getElementById('booking_kamar_id').value = id;
        document.getElementById('booking_kamar_nama').innerText = nama;
    }

    @guest
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                const modalElement = document.getElementById('modalBooking');

                if (modalElement) {
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                }
            });
        @endif
    @endguest
</script>
</body>
</html>
