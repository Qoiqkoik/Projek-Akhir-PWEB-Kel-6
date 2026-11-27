@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Admin FauzanKos</h4>
        <small class="text-muted">Ringkasan operasional, grafik pemasukan, dan aktivitas penghuni terbaru</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.kamars.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Kamar
        </a>
        <a href="{{ route('admin.pembayarans.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-receipt me-1"></i>Buat Tagihan
        </a>
    </div>
</div>

<!-- 4 Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-75 fw-semibold">Total Kamar</small>
                    <i class="bi bi-door-open-fill fs-4 opacity-75"></i>
                </div>
                <h2 class="fw-bold my-2">{{ $totalKamar }}</h2>
                <small class="opacity-90">Kosong: {{ $kamarKosong }} | Terisi: {{ $kamarTerisi }} | Perbaikan: {{ $kamarPerbaikan }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-75 fw-semibold">Penghuni Aktif</small>
                    <i class="bi bi-people-fill fs-4 opacity-75"></i>
                </div>
                <h2 class="fw-bold my-2">{{ $penghuniAktif }} Orang</h2>
                <small class="opacity-90">Menunggu konfirmasi: <strong>{{ $penghuniPending }}</strong></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-75 fw-semibold">Pemasukan Bulan Ini</small>
                    <i class="bi bi-cash-stack fs-4 opacity-75"></i>
                </div>
                <h2 class="fw-bold my-2">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h2>
                <small class="opacity-90">Tagihan belum lunas: {{ $tagihanBelumLunas }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="opacity-75 fw-semibold">Pengaduan Aktif</small>
                    <i class="bi bi-tools fs-4 opacity-75"></i>
                </div>
                <h2 class="fw-bold my-2">{{ $pengaduanAktif }}</h2>
                <small class="opacity-90">Status diajukan / diproses</small>
            </div>
        </div>
    </div>
</div>

<!-- Baris Grafik (Chart.js) -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-graph-up-arrow text-primary me-2"></i>Grafik Pemasukan Sewa (6 Bulan Terakhir)
            </div>
            <div class="card-body">
                <canvas id="chartPemasukan" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-pie-chart-fill text-success me-2"></i>Proporsi Okupansi Kamar
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartKamar" height="210"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Baris Tabel Aktivitas Terbaru -->
<div class="row g-4">
    <!-- Tabel Penghuni / Pengajuan Booking Terbaru -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>Pendaftar & Penghuni Terbaru</span>
                <a href="{{ route('admin.penghunis.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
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
                                    <a href="{{ route('admin.penghunis.edit', $pt) }}" class="text-decoration-none">Detail</a>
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
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold"><i class="bi bi-receipt-cutoff text-success me-2"></i>Tagihan & Pembayaran Terbaru</span>
                <a href="{{ route('admin.pembayarans.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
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
                            <td>Rp {{ number_format($tt->jumlah, 0, ',', '.') }}</td>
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
    // 1. Grafik Batang Pemasukan
    new Chart(document.getElementById('chartPemasukan'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pemasukan Lunas (Rp)',
                data: @json($chartPemasukan),
                backgroundColor: 'rgba(13, 110, 253, 0.8)',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true }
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
                backgroundColor: ['#198754', '#0d6efd', '#ffc107']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
