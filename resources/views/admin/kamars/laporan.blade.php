@extends('layouts.app')

@section('title', 'Laporan Kondisi & Okupansi Kamar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Kondisi Kamar & Tingkat Hunian</h4>
    <button onclick="window.print()" class="btn btn-sm btn-outline-primary">Cetak Laporan</button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Total Kamar</small><h4 class="fw-bold mb-0">{{ $totalKamar }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Kamar Terisi</small><h4 class="fw-bold text-primary mb-0">{{ $kamarTerisi }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Kamar Kosong / Perbaikan</small><h4 class="fw-bold text-success mb-0">{{ $kamarKosong }} / {{ $kamarPerbaikan }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body"><small class="text-muted">Tingkat Hunian (Okupansi)</small><h4 class="fw-bold text-info mb-0">{{ $tingkatHunian }}%</h4></div></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Kamar</th>
                    <th>Tipe</th>
                    <th>Harga/Bulan</th>
                    <th>Status Kondisi</th>
                    <th>Penghuni Aktif</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kamars as $kamar)
                <tr>
                    <td class="fw-bold">{{ $kamar->nomor_kamar }}</td>
                    <td>{{ $kamar->tipe }}</td>
                    <td>Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}</td>
                    <td class="text-uppercase">{{ $kamar->status }}</td>
                    <td>
                        @if($kamar->penghunis->count() > 0)
                            {{ $kamar->penghunis->pluck('user.name')->join(', ') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
