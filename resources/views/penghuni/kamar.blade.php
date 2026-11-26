@extends('layouts.app')

@section('title', 'Info Kamar Saya')

@section('content')
<h4 class="fw-bold mb-3">Informasi Kamar Anda</h4>

@if($penghuni && $penghuni->kamar)
<div class="card shadow-sm mb-4">
    <div class="card-body row">
        <div class="col-md-4">
            @if($penghuni->kamar->foto)
                <img src="{{ asset('storage/' . $penghuni->kamar->foto) }}" class="img-fluid rounded border">
            @else
                <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height: 180px;">
                    <span class="text-muted">Foto kamar belum tersedia</span>
                </div>
            @endif
        </div>
        <div class="col-md-8">
            <h5 class="fw-bold">Kamar {{ $penghuni->kamar->nomor_kamar }} ({{ $penghuni->kamar->tipe }})</h5>
            <p class="text-primary fw-bold fs-5">Rp {{ number_format($penghuni->kamar->harga_per_bulan, 0, ',', '.') }} / bulan</p>
            <p class="mb-1"><strong>Kapasitas:</strong> {{ $penghuni->kamar->kapasitas }} Orang</p>
            <p class="mb-1"><strong>Fasilitas:</strong> {{ $penghuni->kamar->fasilitas }}</p>
            <p class="mb-0"><strong>Tanggal Masuk:</strong> {{ $penghuni->tanggal_masuk }}</p>
        </div>
    </div>
</div>
@else
<div class="alert alert-warning">
    Anda belum ditempatkan di kamar mana pun. Berikut daftar kamar yang masih tersedia di FauzanKos:
</div>
@endif

<h5 class="fw-bold mb-3">Daftar Kamar Kosong Tersedia</h5>
<div class="row g-3">
    @forelse($kamarLain as $k)
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold">Kamar {{ $k->nomor_kamar }} ({{ $k->tipe }})</h6>
                <p class="text-primary fw-bold mb-1">Rp {{ number_format($k->harga_per_bulan, 0, ',', '.') }}/bulan</p>
                <small class="text-muted d-block">Fasilitas: {{ $k->fasilitas ?? '-' }}</small>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><p class="text-muted">Semua kamar saat ini sudah terisi.</p></div>
    @endforelse
</div>
@endsection
