@extends('layouts.app')

@section('title', 'Pusat Laporan FauzanKos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Pusat Laporan & Rekapitulasi FauzanKos</h4>
    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">Cetak Laporan</button>
</div>

<!-- Filter Periode Bulan & Tahun -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Periode Bulan</label>
                <select name="bulan" class="form-select">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }} (Bulan {{ $m }})
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Periode Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ $tahun }}" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Tampilkan Laporan</button>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Utama 3 Modul -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-success border-4 h-100">
            <div class="card-body">
                <small class="text-muted">Pemasukan Lunas ({{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }})</small>
                <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-danger border-4 h-100">
            <div class="card-body">
                <small class="text-muted">Total Tunggakan ({{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }})</small>
                <h4 class="fw-bold text-danger mb-0">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-primary border-4 h-100">
            <div class="card-body">
                <small class="text-muted">Tingkat Hunian (Okupansi)</small>
                <h4 class="fw-bold text-primary mb-0">{{ $tingkatHunian }}%</h4>
                <small class="text-muted">{{ $kamarTerisi }} Terisi / {{ $totalKamar }} Kamar</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-warning border-4 h-100">
            <div class="card-body">
                <small class="text-muted">Pengaduan Bulan Ini</small>
                <h4 class="fw-bold text-dark mb-0">{{ $pengaduanSelesai }} / {{ $totalPengaduan }} Selesai</h4>
                <small class="text-muted">Rata-rata selesai: {{ $rataRataJam }} jam</small>
            </div>
        </div>
    </div>
</div>

<!-- 1. Laporan Keuangan & Pembayaran -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">1. Laporan Pembayaran & Tunggakan ({{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }})</span>
        <a href="{{ route('admin.pembayarans.laporan', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-sm btn-light">Detail Keuangan</a>
    </div>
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
                    <td class="fw-bold">{{ $p->penghuni->user->name }}</td>
                    <td>{{ $p->penghuni->kamar->nomor_kamar ?? '-' }}</td>
                    <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_bayar ? \Carbon\Carbon::parse($p->tanggal_bayar)->format('d/m/Y') : '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status === 'lunas' ? 'success' : ($p->status === 'terlambat' ? 'danger' : 'warning text-dark') }} text-uppercase">
                            {{ str_replace('_', ' ', $p->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi pembayaran pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 2. Laporan Kondisi Kamar & Okupansi -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">2. Laporan Kondisi Kamar & Okupansi</span>
        <a href="{{ route('admin.kamars.laporan') }}" class="btn btn-sm btn-light">Detail Kamar</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Kamar</th>
                    <th>Tipe</th>
                    <th>Tarif / Bulan</th>
                    <th>Status Kondisi</th>
                    <th>Penghuni Aktif</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kamars as $k)
                <tr>
                    <td class="fw-bold">{{ $k->nomor_kamar }}</td>
                    <td>{{ $k->tipe }}</td>
                    <td>Rp {{ number_format($k->harga_per_bulan, 0, ',', '.') }}</td>
                    <td class="text-uppercase fw-bold">{{ $k->status }}</td>
                    <td>{{ $k->penghunis->count() > 0 ? $k->penghunis->pluck('user.name')->join(', ') : '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 3. Laporan Pengaduan Fasilitas -->
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
        <span class="fw-bold">3. Laporan Pengaduan Fasilitas ({{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }})</span>
        <a href="{{ route('admin.pengaduans.laporan') }}" class="btn btn-sm btn-dark">Detail Pengaduan</a>
    </div>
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
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $pg)
                <tr>
                    <td>{{ $pg->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $pg->kamar->nomor_kamar ?? 'Umum' }} - {{ $pg->penghuni->user->name }}</td>
                    <td class="text-uppercase">{{ str_replace('_', ' ', $pg->kategori) }}</td>
                    <td>{{ $pg->judul }}</td>
                    <td class="text-uppercase fw-bold">{{ $pg->status }}</td>
                    <td>{{ $pg->admin->name ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada pengaduan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
