@extends('layouts.app')

@section('title', 'Laporan Pengaduan Fasilitas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Pengaduan Fasilitas Kos</h4>
    <button onclick="window.print()" class="btn btn-sm btn-outline-primary">Cetak Laporan</button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Total Pengaduan</small><h4 class="fw-bold mb-0">{{ $totalPengaduan }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Diajukan / Diproses</small><h4 class="fw-bold text-warning mb-0">{{ $diajukan }} / {{ $diproses }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Selesai</small><h4 class="fw-bold text-success mb-0">{{ $selesai }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Rata-rata Waktu Selesai</small><h4 class="fw-bold text-info mb-0">{{ $rataRataJam }} Jam</h4></div></div>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pengaduans.laporan') }}" class="row g-2">
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    <option value="listrik" {{ request('kategori') == 'listrik' ? 'selected' : '' }}>Listrik</option>
                    <option value="air" {{ request('kategori') == 'air' ? 'selected' : '' }}>Air</option>
                    <option value="wifi" {{ request('kategori') == 'wifi' ? 'selected' : '' }}>Wi-Fi</option>
                    <option value="kamar_mandi" {{ request('kategori') == 'kamar_mandi' ? 'selected' : '' }}>Kamar Mandi</option>
                    <option value="lainnya" {{ request('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100">Filter Laporan</button>
                <a href="{{ route('admin.pengaduans.laporan') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal Lapor</th>
                    <th>Kamar & Penghuni</th>
                    <th>Kategori</th>
                    <th>Judul Keluhan</th>
                    <th>Status</th>
                    <th>Ditangani Oleh</th>
                    <th>Waktu Selesai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                <tr>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->kamar->nomor_kamar }} - {{ $p->penghuni->user->name }}</td>
                    <td class="text-uppercase">{{ str_replace('_', ' ', $p->kategori) }}</td>
                    <td>{{ $p->judul }}</td>
                    <td class="text-uppercase fw-bold">{{ $p->status }}</td>
                    <td>{{ $p->admin->name ?? '-' }}</td>
                    <td>{{ $p->tanggal_selesai ? \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y H:i') : '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada data pengaduan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
