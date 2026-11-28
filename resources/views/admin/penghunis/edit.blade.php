@extends('layouts.app')

@section('title', 'Edit Data Penghuni')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning fw-bold">Edit Penghuni: {{ $penghuni->user->name }}</div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <form action="{{ route('admin.penghunis.update', $penghuni) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $penghuni->user->name) }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $penghuni->user->email) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $penghuni->user->no_hp) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penempatan Kamar</label>
                        <select name="kamar_id" class="form-select">
                            <option value="">-- Belum Ditempatkan / Kosongkan --</option>
                            @foreach($kamars as $k)
                                <option value="{{ $k->id }}" {{ old('kamar_id', $penghuni->kamar_id) == $k->id ? 'selected' : '' }}>
                                    Kamar {{ $k->nomor_kamar }} ({{ $k->tipe }} - Rp {{ number_format($k->harga_per_bulan, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $penghuni->tanggal_masuk) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Keluar</label>
                            <input type="date" name="tanggal_keluar" class="form-control" value="{{ old('tanggal_keluar', $penghuni->tanggal_keluar) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ old('status', $penghuni->status) == 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                <option value="aktif" {{ old('status', $penghuni->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $penghuni->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.penghunis.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection