@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">
        Riwayat Pengaduan Saya
        @if($penghuni && $penghuni->kamar)
            <span class="text-primary">(Kamar: {{ $penghuni->kamar->nomor_kamar }})</span>
        @endif
    </h4>
    @if($penghuni && $penghuni->kamar)
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalPengaduan">
            + Ajukan Pengaduan
        </button>
    @endif
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="15%">Tanggal</th>
                    <th width="32%">Judul & Deskripsi</th>
                    <th width="12%">Kategori</th>
                    <th width="11%">Foto</th>
                    <th width="12%">Status</th>
                    <th width="18%">Tanggapan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                <tr>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="fw-bold">{{ $p->judul }}</div>
                        <small class="text-muted">{{ $p->deskripsi }}</small>
                    </td>
                    <td class="text-uppercase">{{ str_replace('_', ' ', $p->kategori) }}</td>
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
                        @if($p->tanggapan)
                            <div>{{ $p->tanggapan }}</div>
                            @if($p->tanggal_selesai)
                                <small class="text-success d-block">Selesai: {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y H:i') }}</small>
                            @endif
                        @else
                            <span class="text-muted small">Belum ada tanggapan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pengaduan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form Ajukan Pengaduan -->
<div class="modal fade" id="modalPengaduan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('penghuni.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Ajukan Pengaduan Fasilitas</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Pengaduan</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Kran Air Kamar Mandi Bocor" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="listrik">Listrik</option>
                            <option value="air">Air</option>
                            <option value="wifi">Wi-Fi</option>
                            <option value="kamar_mandi">Kamar Mandi</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Keluhan</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan detail kerusakan atau keluhan..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Bukti (Opsional, max 2MB)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
