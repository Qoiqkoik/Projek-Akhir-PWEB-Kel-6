@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    /* Header Banner Admin */
    .admin-welcome-banner {
        position: relative;
        background: linear-gradient(135deg, #0d6efd 0%, #0644a3 100%);
        border-radius: 18px;
        padding: 26px 30px;
        color: #ffffff;
        overflow: hidden;
    }
    .admin-welcome-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg stroke='%23ffffff' stroke-opacity='0.08' stroke-width='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .banner-building-svg {
        position: absolute;
        right: 220px;
        bottom: -5px;
        width: 130px;
        height: 95px;
        opacity: 0.14;
        pointer-events: none;
    }

    /* Kartu Statistik dengan Motif & Watermark */
    .stat-card {
        position: relative;
        overflow: hidden;
        border: none !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.14) !important;
    }
    .stat-card::before {
        content: "";
        position: absolute;
        top: -25px;
        right: -25px;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        pointer-events: none;
    }
    .stat-card::after {
        content: "";
        position: absolute;
        bottom: -35px;
        right: 25px;
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }
    .stat-watermark {
        position: absolute;
        right: 14px;
        bottom: 8px;
        font-size: 3.4rem;
        opacity: 0.16;
        line-height: 1;
        pointer-events: none;
    }
    .stat-blue {
        background: linear-gradient(135deg, #0d6efd 0%, #2563eb 100%);
    }
    .stat-green {
        background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
    }
    .stat-cyan {
        background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);
    }
    .stat-amber {
        background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
    }
</style>
@endpush

@section('content')
<!-- Header Banner Admin -->
<div class="admin-welcome-banner shadow-sm mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative" style="z-index: 2;">
        <div>
            <span class="badge bg-white bg-opacity-25 text-white mb-2 px-3 py-1 rounded-pill fw-semibold">
                <i class="bi bi-shield-check me-1"></i>Panel Kontrol Pengelola
            </span>
            <h4 class="fw-bold mb-1">Dashboard Admin FauzanKos</h4>
            <small class="opacity-90">Ringkasan operasional, grafik pemasukan, dan aktivitas penghuni terbaru</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.kamars.create') }}" class="btn btn-light text-primary fw-bold shadow-sm px-3">
                <i class="bi bi-plus-circle-fill me-1"></i>Tambah Kamar
            </a>
            <a href="{{ route('admin.pembayarans.create') }}" class="btn btn-warning text-dark fw-bold shadow-sm px-3">
                <i class="bi bi-receipt-cutoff me-1"></i>Buat Tagihan
            </a>
        </div>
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

<!-- 4 Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card stat-blue text-white shadow-sm rounded-4 h-100">
            <div class="card-body position-relative" style="z-index: 2;">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-85 fw-semibold">Total Kamar</small>
                    <span class="badge bg-white bg-opacity-25 rounded-pill"><i class="bi bi-door-open-fill"></i></span>
                </div>
                <h2 class="fw-bold my-2">{{ $totalKamar }}</h2>
                <small class="opacity-90">Kosong: {{ $kamarKosong }} | Terisi: {{ $kamarTerisi }} | Perbaikan: {{ $kamarPerbaikan }}</small>
            </div>
            <i class="bi bi-door-open-fill stat-watermark"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card stat-green text-white shadow-sm rounded-4 h-100">
            <div class="card-body position-relative" style="z-index: 2;">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-85 fw-semibold">Penghuni Aktif</small>
                    <span class="badge bg-white bg-opacity-25 rounded-pill"><i class="bi bi-people-fill"></i></span>
                </div>
                <h2 class="fw-bold my-2">{{ $penghuniAktif }} Orang</h2>
                <small class="opacity-90">Menunggu konfirmasi: <strong>{{ $penghuniPending }}</strong></small>
            </div>
            <i class="bi bi-people-fill stat-watermark"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card stat-cyan text-white shadow-sm rounded-4 h-100">
            <div class="card-body position-relative" style="z-index: 2;">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-85 fw-semibold">Pemasukan Bulan Ini</small>
                    <span class="badge bg-white bg-opacity-25 rounded-pill"><i class="bi bi-cash-stack"></i></span>
                </div>
                <h2 class="fw-bold my-2">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h2>
                <small class="opacity-90">Tagihan belum lunas: {{ $tagihanBelumLunas }}</small>
            </div>
            <i class="bi bi-cash-stack stat-watermark"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card stat-amber text-dark shadow-sm rounded-4 h-100">
            <div class="card-body position-relative" style="z-index: 2;">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-85 fw-semibold">Pengaduan Aktif</small>
                    <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill"><i class="bi bi-tools"></i></span>
                </div>
                <h2 class="fw-bold my-2">{{ $pengaduanAktif }}</h2>
                <small class="opacity-90">Status diajukan / diproses</small>
            </div>
            <i class="bi bi-tools stat-watermark"></i>
        </div>
    </div>
</div>

<!-- Baris Grafik (Chart.js) -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3 border-bottom-0">
                <i class="bi bi-graph-up-arrow text-primary me-2"></i>Grafik Pemasukan Sewa (6 Bulan Terakhir)
            </div>
            <div class="card-body pt-0">
                <canvas id="chartPemasukan" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3 border-bottom-0">
                <i class="bi bi-pie-chart-fill text-success me-2"></i>Proporsi Okupansi Kamar
            </div>
            <div class="card-body d-flex align-items-center justify-content-center pt-0">
                <canvas id="chartKamar" height="210"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Baris Tabel Aktivitas Terbaru -->
<div class="row g-4">
    <!-- Tabel Penghuni / Pengajuan Booking Terbaru -->
    <div class="col-lg-6">
        <div class="card shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>Pendaftar & Penghuni Terbaru</span>
                <a href="{{ route('admin.penghunis.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Kamar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penghuniTerbaru as $pt)
                        <tr>
                            <td class="fw-bold">{{ $pt->user->name }}</td>
                            <td>{{ $pt->kamar ? 'Kamar ' . $pt->kamar->nomor_kamar : '-' }}</td>
                            <td>
                                @if($pt->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($pt->status === 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                @if($pt->status === 'pending')
                                    <form action="{{ route('admin.penghunis.konfirmasi', $pt) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="aksi" value="terima">
                                        <button class="btn btn-xs btn-success py-0 px-2" style="font-size: 11px;">Konfirmasi</button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.penghunis.edit', $pt) }}" class="text-decoration-none fw-semibold">Detail</a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data penghuni.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Tagihan & Pembayaran Terbaru -->
    <div class="col-lg-6">
        <div class="card shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold"><i class="bi bi-receipt-cutoff text-success me-2"></i>Tagihan & Pembayaran Terbaru</span>
                <a href="{{ route('admin.pembayarans.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Penghuni</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tagihanTerbaru as $tt)
                        <tr>
                            <td class="fw-bold">{{ $tt->penghuni->user->name }}</td>
                            <td>{{ str_pad($tt->periode_bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tt->periode_tahun }}</td>
                            <td class="fw-semibold text-primary">Rp {{ number_format($tt->jumlah, 0, ',', '.') }}</td>
                            <td>
                                @if($tt->status === 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($tt->status === 'menunggu_verifikasi')
                                    <span class="badge bg-warning text-dark">Verifikasi</span>
                                @elseif($tt->status === 'terlambat')
                                    <span class="badge bg-danger">Terlambat</span>
                                @else
                                    <span class="badge bg-secondary">Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    // 1. Grafik Batang Pemasukan
    new Chart(document.getElementById('chartPemasukan'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pemasukan Lunas (Rp)',
                data: @json($chartPemasukan),
                backgroundColor: 'rgba(13, 110, 253, 0.85)',
                hoverBackgroundColor: '#0b5ed7',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(203, 213, 225, 0.4)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // 2. Grafik Donat Status Kamar
    new Chart(document.getElementById('chartKamar'), {
        type: 'doughnut',
        data: {
            labels: ['Kosong', 'Terisi', 'Perbaikan'],
            datasets: [{
                data: [{{ $kamarKosong }}, {{ $kamarTerisi }}, {{ $kamarPerbaikan }}],
                backgroundColor: ['#16a34a', '#0d6efd', '#f59e0b'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            cutout: '68%',
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
