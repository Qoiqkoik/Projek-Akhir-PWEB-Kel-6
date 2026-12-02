@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@push('styles')
<style>
    /* Header Banner Penghuni */
    .penghuni-welcome-banner {
        position: relative;
        background: linear-gradient(135deg, #0d6efd 0%, #0644a3 100%);
        border-radius: 18px;
        padding: 26px 30px;
        color: #ffffff;
        overflow: hidden;
    }
    .penghuni-welcome-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg stroke='%23ffffff' stroke-opacity='0.08' stroke-width='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .banner-building-svg {
        position: absolute;
        right: 230px;
        bottom: -5px;
        width: 130px;
        height: 95px;
        opacity: 0.14;
        pointer-events: none;
    }

    /* Placeholder Foto Kamar Penghuni */
    .kamar-thumb-placeholder {
        height: 180px;
        border-radius: 14px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #ffffff;
    }
    .kamar-thumb-placeholder::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5zM0 20h2v20H0V20zm4 0h2v20H4V20zm4 0h2v20H8V20zm4 0h2v20h-2V20zm4 0h2v20h-2V20zm4 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2z' fill='%23ffffff' fill-opacity='0.14' fill-rule='evenodd'/%3E%3C/svg%3E");
        pointer-events: none;
    }
    .theme-vip {
        background: linear-gradient(135deg, #0d6efd 0%, #3b82f6 100%);
    }
    .theme-eksekutif {
        background: linear-gradient(135deg, #1e293b 0%, #334155 60%, #b45309 100%);
    }
    .theme-reguler {
        background: linear-gradient(135deg, #0284c7 0%, #38bdf8 100%);
    }
    .thumb-building-svg {
        position: absolute;
        bottom: -4px;
        right: 8px;
        width: 85px;
        height: 70px;
        opacity: 0.22;
        pointer-events: none;
    }

    /* Kartu Tagihan Belum Lunas */
    .tagihan-hero-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0d6efd 0%, #1d4ed8 100%);
        border: none !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .tagihan-hero-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(13, 110, 253, 0.22) !important;
    }
    .tagihan-hero-card::before {
        content: "";
        position: absolute;
        top: -30px;
        right: -30px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        pointer-events: none;
    }
    .tagihan-watermark {
        position: absolute;
        right: 16px;
        top: 16px;
        font-size: 3.2rem;
        opacity: 0.16;
        line-height: 1;
        pointer-events: none;
    }

    /* Kartu Fasilitas Umum */
    .fasilitas-item-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        transition: all 0.22s ease;
    }
    .fasilitas-item-box:hover {
        background: #ffffff;
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
        border-color: rgba(13, 110, 253, 0.35);
    }
    .soft-icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
    }
</style>
@endpush

@section('content')
@php
    $isAktif = $penghuni && $penghuni->status === 'aktif';
    $isPending = $penghuni && $penghuni->status === 'pending';
    $isNonaktif = !$penghuni || $penghuni->status === 'nonaktif';
@endphp

<!-- Header Banner Penghuni -->
<div class="penghuni-welcome-banner shadow-sm mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative" style="z-index: 2;">
        <div>
            <span class="badge bg-white bg-opacity-25 text-white mb-2 px-3 py-1 rounded-pill fw-semibold">
                <i class="bi bi-house-heart-fill me-1"></i>Portal Penghuni FauzanKos
            </span>
            <h4 class="fw-bold mb-1">Selamat Datang, {{ $user->name }}!</h4>
            <small class="opacity-90">Informasi hunian, fasilitas kamar, dan ringkasan tagihan Anda</small>
        </div>
        <a href="{{ route('home') }}" class="btn btn-light text-primary fw-bold shadow-sm px-3">
            <i class="bi bi-house-door-fill me-1"></i>Lihat Halaman Utama Kos
        </a>
    </div>

    <!-- Ilustrasi Gedung Vector -->
    <svg class="banner-building-svg d-none d-lg-block" viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg">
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
    </svg>
</div>

<!-- Banner Status Menunggu Konfirmasi -->
@if($isPending)
    <div class="alert alert-warning border-warning shadow-sm rounded-4 d-flex align-items-center">
        <i class="bi bi-hourglass-split fs-3 me-3 text-warning"></i>
        <div>
            <h6 class="fw-bold mb-1">Pendaftaran Anda Menunggu Konfirmasi Admin</h6>
            @if($penghuni->kamar)
                <small>Anda mengajukan booking untuk <strong>Kamar {{ $penghuni->kamar->nomor_kamar }}</strong>. Fitur tagihan dan pengaduan dapat digunakan setelah pendaftaran dikonfirmasi.</small>
            @else
                <small>Silakan pilih kamar pada form di bawah untuk mengajukan booking ke admin.</small>
            @endif
        </div>
    </div>
@endif

<!-- Banner Status Nonaktif -->
@if($isNonaktif)
    <div class="alert alert-secondary border-secondary shadow-sm rounded-4 d-flex align-items-center">
        <i class="bi bi-slash-circle fs-3 me-3 text-secondary"></i>
        <div>
            <h6 class="fw-bold mb-1">Akun Penghuni Nonaktif</h6>
            <small>Pendaftaran Anda ditolak atau masa hunian Anda telah berakhir, sehingga fitur penghuni tidak dapat digunakan. Hubungi admin jika ada pertanyaan.</small>
        </div>
    </div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Detail Kamar & Fasilitas Kamar -->
    <div class="col-lg-8">
        @if($penghuni && $penghuni->kamar)
            @php
                $themeClass = 'theme-reguler';
                if (str_contains(strtolower($penghuni->kamar->tipe), 'eksekutif')) {
                    $themeClass = 'theme-eksekutif';
                } elseif (str_contains(strtolower($penghuni->kamar->tipe), 'vip')) {
                    $themeClass = 'theme-vip';
                }
            @endphp
            <div class="card shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-door-open-fill me-2"></i>Kamar Hunian Anda: {{ $penghuni->kamar->nomor_kamar }}</h5>
                    <span class="badge bg-light text-primary fs-6 rounded-pill px-3">{{ $penghuni->kamar->tipe }}</span>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-5 mb-3 mb-md-0">
                            @if($penghuni->kamar->foto)
                                <img src="{{ asset('storage/' . $penghuni->kamar->foto) }}" class="img-fluid rounded-4 shadow-sm w-100 object-fit-cover" style="height: 180px;" alt="Foto Kamar">
                            @else
                                <div class="kamar-thumb-placeholder {{ $themeClass }} shadow-sm">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-2 mb-1">
                                        <i class="bi bi-door-open-fill fs-3 text-white"></i>
                                    </div>
                                    <span class="fw-bold">Kamar {{ $penghuni->kamar->nomor_kamar }}</span>
                                    <small class="opacity-75">{{ $penghuni->kamar->tipe }}</small>

                                    <svg class="thumb-building-svg" viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="15" y="25" width="42" height="75" rx="3" fill="#ffffff"/>
                                        <rect x="63" y="10" width="45" height="90" rx="3" fill="#ffffff"/>
                                        <rect x="23" y="35" width="8" height="8" rx="1" fill="#0d6efd"/>
                                        <rect x="39" y="35" width="8" height="8" rx="1" fill="#0d6efd"/>
                                        <rect x="72" y="22" width="9" height="9" rx="1" fill="#0d6efd"/>
                                        <rect x="90" y="22" width="9" height="9" rx="1" fill="#0d6efd"/>
                                        <rect x="72" y="38" width="9" height="9" rx="1" fill="#0d6efd"/>
                                        <rect x="90" y="38" width="9" height="9" rx="1" fill="#0d6efd"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" width="40%">Biaya Sewa</td>
                                    <td class="fw-bold text-primary fs-5">Rp {{ number_format($penghuni->kamar->harga_per_bulan, 0, ',', '.') }} <small class="text-muted fs-6 fw-normal">/ bulan</small></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kapasitas</td>
                                    <td class="fw-bold">{{ $penghuni->kamar->kapasitas }} Orang</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tanggal Masuk</td>
                                    <td>{{ \Carbon\Carbon::parse($penghuni->tanggal_masuk)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Status Hunian</td>
                                    <td>
                                        <span class="badge {{ $penghuni->status_badge }}">
                                            {{ $penghuni->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr class="opacity-50">

                    <!-- Highlight Fasilitas Pribadi Kamar -->
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-stars text-warning me-2"></i>Fasilitas di Dalam Kamar Anda</h6>
                    @php
                        $daftarFasilitas = $penghuni->kamar->fasilitas
                            ? array_map('trim', explode(',', $penghuni->kamar->fasilitas))
                            : ['Kasur Springbed', 'Lemari Pakaian', 'Meja & Kursi Belajar', 'Koneksi Wi-Fi'];
                    @endphp
                    <div class="row g-2 mb-2">
                        @foreach($daftarFasilitas as $item)
                            <div class="col-sm-6 col-md-4">
                                <div class="p-2 px-3 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                    <span class="small fw-semibold text-dark">{{ $item }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif($isPending)
            <!-- Penghuni pending yang belum punya kamar: tampilkan pilihan booking kamar -->
            <div class="card shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-warning text-dark fw-bold py-3">
                    <i class="bi bi-bookmark-plus-fill me-2"></i>Anda Belum Memilih Kamar — Ajukan Booking Sekarang
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <form action="{{ route('penghuni.booking.kamar') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilih Kamar Tersedia</label>
                            <select name="kamar_id" class="form-select" required>
                                <option value="">-- Pilih Nomor & Tipe Kamar --</option>
                                @foreach($kamarTersedia as $kt)
                                    <option value="{{ $kt->id }}">
                                        Kamar {{ $kt->nomor_kamar }} ({{ $kt->tipe }}) - Rp {{ number_format($kt->harga_per_bulan, 0, ',', '.') }}/bln
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal Mulai Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Fasilitas Bersama Seluruh Penghuni -->
        <div class="card shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold py-3 border-bottom-0">
                <i class="bi bi-building-check text-success me-2"></i>Fasilitas Umum Gratis Untuk Semua Penghuni
            </div>
            <div class="card-body pt-0">
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 fasilitas-item-box h-100">
                            <div class="soft-icon-circle bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-wifi fs-4"></i>
                            </div>
                            <div class="small fw-bold mt-1">Wi-Fi 24 Jam</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 fasilitas-item-box h-100">
                            <div class="soft-icon-circle bg-danger bg-opacity-10 text-danger">
                                <i class="bi bi-cup-hot-fill fs-4"></i>
                            </div>
                            <div class="small fw-bold mt-1">Dapur & Kulkas</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 fasilitas-item-box h-100">
                            <div class="soft-icon-circle bg-success bg-opacity-10 text-success">
                                <i class="bi bi-bicycle fs-4"></i>
                            </div>
                            <div class="small fw-bold mt-1">Parkir Motor</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 fasilitas-item-box h-100">
                            <div class="soft-icon-circle bg-info bg-opacity-10 text-info">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div class="small fw-bold mt-1">CCTV Keamanan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Ringkasan Tagihan & Akses Cepat -->
    <div class="col-lg-4">
        @if($isAktif)
            <div class="card tagihan-hero-card shadow-sm rounded-4 mb-3 text-white">
                <div class="card-body p-4 position-relative" style="z-index: 2;">
                    <small class="opacity-85 fw-semibold">Tagihan Belum Lunas</small>
                    <h2 class="fw-bold my-2">{{ $tagihanBelumLunas }} Tagihan</h2>
                    <a href="{{ route('penghuni.tagihan') }}" class="btn btn-light text-primary fw-bold w-100 mt-2 shadow-sm rounded-3">
                        <i class="bi bi-wallet2 me-1"></i>Bayar / Cek Tagihan
                    </a>
                </div>
                <i class="bi bi-wallet2 tagihan-watermark"></i>
            </div>
        @endif

        <div class="card shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-grid-fill text-primary me-2"></i>Menu Cepat Penghuni
            </div>
            <div class="list-group list-group-flush">
                @if($isAktif)
                    <a href="{{ route('penghuni.tagihan') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span><i class="bi bi-receipt text-primary me-2"></i>Riwayat & Metode Pembayaran</span>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="{{ route('penghuni.pengaduan') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span><i class="bi bi-tools text-warning me-2"></i>Lapor Kerusakan Fasilitas</span>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                @endif
                <a href="{{ route('penghuni.profil') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-person-gear text-success me-2"></i>Edit Profil & No. WhatsApp</span>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
