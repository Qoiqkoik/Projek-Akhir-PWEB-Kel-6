@extends('layouts.app')

@section('title', 'Laporan Pembayaran & Tunggakan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Pembayaran, Pemasukan & Tunggakan</h4>
    <button onclick="window.print()" class="btn btn-sm btn-outline-primary">Cetak Laporan</button>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pembayarans.laporan') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Bulan</label>
                <select name="bulan" class="form-select">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>Bulan {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ $tahun }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Tampilkan Laporan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-success border-4">
            <div class="card-body">
                <small class="text-muted">Total Pemasukan Lunas ({{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }})</small>
                <h3 class="fw-bold text-success mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-danger border-4">
            <div class="card-body">
                <small class="text-muted">Total Tunggakan Belum Lunas ({{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }})</small>
                <h3 class="fw-bold text-danger mb-0">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Penghuni</th>
                    <th>Kamar</th>
                    <th>Nominal</th>
                    <th>Jatuh Tempo</th>
                    <th>Tanggal Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $p)
                <tr>
                    <td>{{ $p->penghuni->user->name }}</td>
                    <td>{{ $p->penghuni->kamar->nomor_kamar ?? '-' }}</td>
                    <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_bayar ? \Carbon\Carbon::parse($p->tanggal_bayar)->format('d/m/Y') : '-' }}</td>
                    <td class="text-uppercase fw-bold">{{ str_replace('_', ' ', $p->status) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
