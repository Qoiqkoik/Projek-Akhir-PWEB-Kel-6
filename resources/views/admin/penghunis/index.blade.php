@extends('layouts.app')

@section('title', 'Kelola Data Penghuni')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Data Penghuni</h4>
    <a href="{{ route('admin.penghunis.create') }}" class="btn btn-primary btn-sm">+ Tambah Penghuni</a>
</div>

<!-- Filter & Pencarian -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.penghunis.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, email, atau no. HP..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.penghunis.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data Penghuni -->
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>Nama Penghuni</th>
                    <th>Email & No. HP</th>
                    <th>Kamar</th>
                    <th>Tanggal Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penghunis as $p)
                <tr class="{{ $p->status === 'nonaktif' ? 'table-light text-muted' : '' }}">
                    <td class="fw-bold">{{ $p->user->name }}</td>
                    <td>
                        <div>{{ $p->user->email }}</div>
                        <small class="text-muted">{{ $p->user->no_hp }}</small>
                    </td>
                    <td>
                        @if($p->kamar)
                            <span class="badge bg-info text-dark">Kamar {{ $p->kamar->nomor_kamar }} ({{ $p->kamar->tipe }})</span>
                        @elseif($p->status === 'nonaktif')
                            <span class="badge bg-secondary">Tidak Menyewa / Keluar</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Ditempatkan</span>
                        @endif
                    </td>
                    <td>
                        <div>{{ \Carbon\Carbon::parse($p->tanggal_masuk)->format('d/m/Y') }}</div>
                        @if($p->status === 'nonaktif' && $p->tanggal_keluar)
                            <small class="text-danger">Keluar: {{ \Carbon\Carbon::parse($p->tanggal_keluar)->format('d/m/Y') }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $p->status_badge }}">{{ $p->status_label }}</span>
                    </td>
                    <td>
                        @if($p->status === 'pending')
                            @if($p->kamar_id)
                                <form action="{{ route('admin.penghunis.konfirmasi', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="aksi" value="terima">
                                    <button class="btn btn-sm btn-success fw-bold">Konfirmasi</button>
                                </form>
                            @else
                                <small class="text-muted d-block">Belum memilih kamar</small>
                            @endif
                            <form action="{{ route('admin.penghunis.konfirmasi', $p) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="aksi" value="tolak">
                                <button class="btn btn-sm btn-outline-danger">Tolak</button>
                            </form>
                        @endif
                        <a href="{{ route('admin.penghunis.edit', $p) }}" class="btn btn-sm btn-warning">Edit / Atur Kamar</a>
                        @if($p->status !== 'nonaktif')
                            <form action="{{ route('admin.penghunis.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan penghuni {{ $p->user->name }}? Riwayat pembayaran dan pengaduan tetap tersimpan.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Nonaktifkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data penghuni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
