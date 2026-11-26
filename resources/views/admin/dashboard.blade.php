@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h4 class="mb-4 fw-bold">Dashboard Admin FauzanKos</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <small>Total Kamar</small>
                <h3 class="fw-bold mb-0">{{ $totalKamar }}</h3>
                <small>Kosong: {{ $kamarKosong }} | Terisi: {{ $kamarTerisi }} | Perbaikan: {{ $kamarPerbaikan }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <small>Penghuni Aktif</small>
                <h3 class="fw-bold mb-0">{{ $penghuniAktif }} Orang</h3>
                <small>Status aktif menghuni</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body">
                <small>Pemasukan Bulan Ini</small>
                <h3 class="fw-bold mb-0">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h3>
                <small>Tagihan belum lunas: {{ $tagihanBelumLunas }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <small>Pengaduan Belum Selesai</small>
                <h3 class="fw-bold mb-0">{{ $pengaduanAktif }}</h3>
                <small>Status diajukan / diproses</small>
            </div>
        </div>
    </div>
</div>
@endsection
