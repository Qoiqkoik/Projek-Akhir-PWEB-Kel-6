@extends('layouts.app')

@section('title', 'Kelola Data Kamar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Data Kamar</h4>
    <div>
        <a href="{{ route('admin.kamars.laporan') }}" class="btn btn-outline-secondary btn-sm me-2">Laporan Okupansi</a>
        <a href="{{ route('admin.kamars.create') }}" class="btn btn-primary btn-sm">+ Tambah Kamar</a>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Form Pencarian & Filter -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.kamars.index') }}" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nomor kamar (misal: A-01)..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="kosong" {{ request('status') == 'kosong' ? 'selected' : '' }}>Kosong</option>
                    <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="tipe" class="form-select">
                    <option value="">-- Semua Tipe --</option>
                    @foreach($daftarTipe as $tipe)
                        <option value="{{ $tipe }}" {{ request('tipe') == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.kamars.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Kamar -->
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>Foto</th>
                    <th>No. Kamar</th>
                    <th>Tipe</th>
                    <th>Harga / Bulan</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kamars as $kamar)
                <tr>
                    <td>
                        @if($kamar->foto)
                            <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Foto Kamar" width="60" height="45" class="rounded object-fit-cover">
                        @else
                            <span class="badge bg-secondary">No Image</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $kamar->nomor_kamar }}</td>
                    <td>{{ $kamar->tipe }}</td>
                    <td>Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}</td>
                    <td>{{ $kamar->penghuni_aktif_count }} / {{ $kamar->kapasitas }} Orang</td>
                    <td>
                        @if($kamar->status === 'kosong')
                            <span class="badge bg-success">Kosong</span>
                        @elseif($kamar->status === 'terisi')
                            <span class="badge bg-primary">Terisi</span>
                        @else
                            <span class="badge bg-warning text-dark">Perbaikan</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.kamars.show', $kamar) }}" class="btn btn-sm btn-info text-white">Detail</a>
                        <a href="{{ route('admin.kamars.edit', $kamar) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.kamars.destroy', $kamar) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kamar {{ $kamar->nomor_kamar }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data kamar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
