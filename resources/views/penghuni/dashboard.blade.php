@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')
<h4 class="mb-4 fw-bold">Selamat Datang, {{ auth()->user()->name }}</h4>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white fw-bold">Info Kamar Anda</div>
            <div class="card-body">
                @if($penghuni && $penghuni->kamar)
                    <h5 class="fw-bold">Kamar {{ $penghuni->kamar->nomor_kamar }} ({{ $penghuni->kamar->tipe }})</h5>
                    <p class="text-primary fw-bold mb-2">Rp {{ number_format($penghuni->kamar->harga_per_bulan, 0, ',', '.') }}/bulan</p>
                    <p class="mb-0"><strong>Fasilitas:</strong> {{ $penghuni->kamar->fasilitas }}</p>
                @else
                    <p class="text-muted mb-0">Anda belum ditempatkan ke kamar. Silakan hubungi admin kos.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-warning fw-bold">Tagihan Belum Lunas</div>
            <div class="card-body d-flex flex-column justify-content-between">
                <h3 class="fw-bold">{{ $tagihanBelumLunas }} Tagihan</h3>
                <a href="{{ route('penghuni.tagihan') }}" class="btn btn-sm btn-outline-primary mt-2">Lihat Tagihan</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white fw-bold">Pengaduan Fasilitas</div>
            <div class="card-body d-flex flex-column justify-content-between">
                <h3 class="fw-bold">{{ $pengaduanAktif > 0 ? $pengaduanAktif . ' Aktif' : 'Tidak Ada' }}</h3>
                <a href="{{ route('penghuni.pengaduan') }}" class="btn btn-sm btn-outline-primary mt-2">Lihat Pengaduan</a>
            </div>
        </div>
    </div>
</div>
@endsection
