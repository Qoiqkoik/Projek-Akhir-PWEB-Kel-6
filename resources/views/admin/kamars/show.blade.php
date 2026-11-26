@extends('layouts.app')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Detail Kamar {{ $kamar->nomor_kamar }}</span>
        <a href="{{ route('admin.kamars.index') }}" class="btn btn-sm btn-light">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                @if($kamar->foto)
                    <img src="{{ asset('storage/' . $kamar->foto) }}" class="img-fluid rounded border" alt="Foto Kamar">
                @else
                    <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                        <span class="text-muted">Tidak ada foto kamar</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr><th width="30%">Nomor Kamar</th><td>{{ $kamar->nomor_kamar }}</td></tr>
                    <tr><th>Tipe</th><td>{{ $kamar->tipe }}</td></tr>
                    <tr><th>Harga per Bulan</th><td>Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}</td></tr>
                    <tr><th>Kapasitas</th><td>{{ $kamar->kapasitas }} Orang</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-info text-dark text-uppercase">{{ $kamar->status }}</span></td></tr>
                    <tr><th>Fasilitas</th><td>{{ $kamar->fasilitas ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <h6 class="fw-bold mt-3">Daftar Penghuni di Kamar Ini</h6>
        <table class="table table-sm table-striped">
            <thead>
                <tr>
                    <th>Nama Penghuni</th>
                    <th>No. HP</th>
                    <th>Tanggal Masuk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kamar->penghunis as $p)
                <tr>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->user->no_hp }}</td>
                    <td>{{ $p->tanggal_masuk }}</td>
                    <td><span class="badge bg-{{ $p->status == 'aktif' ? 'success' : 'secondary' }}">{{ $p->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada penghuni di kamar ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
