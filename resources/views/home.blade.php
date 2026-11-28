
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FauzanKos - Hunian Kos Nyaman & Strategis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%);
            color: white;
            padding: 80px 0;
        }
        .card-kamar {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-kamar:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12) !important;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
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
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-2 px-3 py-2 fw-bold">Hunian Mahasiswa & Karyawan</span>
                <h1 class="display-5 fw-bold mb-3">Temukan Kamar Kos Nyaman, Aman & Fasilitas Lengkap</h1>
                <p class="lead mb-4 opacity-75">Cek ketersediaan kamar secara real-time, pilih tipe kamar sesuai kebutuhanmu, dan ajukan booking langsung dari rumah.</p>
                <div class="d-flex gap-3">
                    <a href="#katalog-kamar" class="btn btn-warning btn-lg fw-bold text-dark px-4">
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
                <div class="card border-0 shadow-lg text-dark p-4 rounded-4">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-stars me-2"></i>Kenapa Memilih FauzanKos?</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Wi-Fi Kencang 24 Jam & Listrik Stabil</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Pembayaran Fleksibel (Tunai / Transfer)</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Layanan Pengaduan Kerusakan Cepat Tanggap</li>
                        <li class="mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i>Lingkungan Aman, Bersih & Bebas Banjir</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas Unggulan -->
<section id="fasilitas" class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Fasilitas Umum & Kamar</h3>
            <p class="text-muted">Semua fasilitas penunjang aktivitas harian sudah tersedia untuk seluruh penghuni</p>
        </div>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 h-100 bg-light">
                    <i class="bi bi-wifi fs-1 text-primary"></i>
                    <h6 class="fw-bold mt-2">Free Wi-Fi High Speed</h6>
                    <small class="text-muted">Akses internet 24 jam di seluruh area kos</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 h-100 bg-light">
                    <i class="bi bi-shield-lock-fill fs-1 text-success"></i>
                    <h6 class="fw-bold mt-2">Keamanan & CCTV</h6>
                    <small class="text-muted">Area parkir motor luas & gerbang terkunci</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 h-100 bg-light">
                    <i class="bi bi-droplet-fill fs-1 text-info"></i>
                    <h6 class="fw-bold mt-2">Air Bersih & Dapur</h6>
                    <small class="text-muted">Dapur bersama, kulkas, dan area jemuran</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 h-100 bg-light">
                    <i class="bi bi-snow2 fs-1 text-warning"></i>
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
                <h3 class="fw-bold mb-0">Daftar Kamar FauzanKos</h3>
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
            <div class="col-md-4">
                <div class="card card-kamar shadow-sm border-0 h-100 rounded-4 overflow-hidden">
                    @if($k->foto)
                        <img src="{{ asset('storage/' . $k->foto) }}" class="card-img-top object-fit-cover" height="200" alt="Kamar {{ $k->nomor_kamar }}">
                    @else
                        <div class="bg-secondary bg-opacity-25 d-flex flex-column justify-content-center align-items-center text-muted" style="height: 200px;">
                            <i class="bi bi-door-open fs-1"></i>
                            <span>Kamar {{ $k->nomor_kamar }}</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">Kamar {{ $k->nomor_kamar }}</h5>

                            @if($k->status === 'kosong')
                                @guest
                                    <button type="button" class="btn btn-primary w-100 fw-bold mt-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalBooking"
                                        onclick="setKamarBooking('{{ $k->id }}', '{{ $k->nomor_kamar }} ({{ $k->tipe }})')">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        Booking Kamar Ini
                                    </button>
                                @else
                                    <button class="btn btn-outline-secondary w-100 mt-2" disabled>
                                        Login Aktif - Booking melalui Dashboard
                                    </button>
                                @endguest
                            @else
                                <button class="btn btn-outline-secondary w-100 mt-2" disabled>
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>

                        <div class="mb-2">
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">{{ $k->tipe }}</span>
                            <span class="badge bg-light text-dark border"><i class="bi bi-people-fill me-1"></i>Kapasitas {{ $k->kapasitas }} Orang</span>
                        </div>

                        <h5 class="text-primary fw-bold my-2">Rp {{ number_format($k->harga_per_bulan, 0, ',', '.') }} <small class="text-muted fw-normal fs-6">/ bulan</small></h5>

                        <p class="small text-muted flex-grow-1">
                            <strong>Fasilitas:</strong> {{ $k->fasilitas ?? 'Kasur, Lemari Pakaian, Meja Belajar, Wi-Fi' }}
                        </p>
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
        <div class="modal-content">
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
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
