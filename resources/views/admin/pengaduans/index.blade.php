@extends('layouts.app')

@section('title', 'Kelola Pengaduan Penghuni')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Pengaduan Penghuni</h4>
    <a href="{{ route('admin.pengaduans.laporan') }}" class="btn btn-outline-secondary btn-sm">Laporan Pengaduan</a>
</div>

<!-- Filter -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pengaduans.index') }}" class="row g-2">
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
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.pengaduans.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Pengaduan -->
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>Tanggal</th>
                    <th>Penghuni & Kamar</th>
                    <th>Judul & Keluhan</th>
                    <th>Foto</th>
                    <th>Status</th>
                    <th width="28%">Tindak Lanjut Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                <tr>
                    <td><small>{{ $p->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>
                        <div class="fw-bold">{{ $p->penghuni->user->name }}</div>
                        <span class="badge bg-secondary">Kamar {{ $p->kamar->nomor_kamar }}</span>
                        <span class="badge bg-light text-dark border text-uppercase">{{ str_replace('_', ' ', $p->kategori) }}</span>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $p->judul }}</div>
                        <small class="text-muted">{{ $p->deskripsi }}</small>
                    </td>
                    <td>
                        @if($p->foto)
                            <a href="{{ asset('storage/' . $p->foto) }}" target="_blank">
                                <img src="{{ asset('storage/' . $p->foto) }}" width="60" height="45" class="rounded object-fit-cover border">
                            </a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'diajukan')
                            <span class="badge bg-warning text-dark">Diajukan</span>
                        @elseif($p->status === 'diproses')
                            <span class="badge bg-info text-dark">Diproses</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.pengaduans.update', $p) }}" method="POST" class="bg-light p-2 rounded border">
                            @csrf
                            @method('PATCH')
                            <div class="mb-1">
                                <select name="status" class="form-select form-select-sm">
                                    <option value="diajukan" {{ $p->status == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                                    <option value="diproses" {{ $p->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ $p->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div class="mb-1">
                                <textarea name="tanggapan" class="form-control form-control-sm" rows="2" placeholder="Tulis tanggapan admin...">{{ $p->tanggapan }}</textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                        </form>
                                <form action="{{ route('admin.pengaduans.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus pengaduan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengaduan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
