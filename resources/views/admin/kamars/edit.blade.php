@extends('layouts.app')

@section('title', 'Edit Data Kamar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-warning fw-bold">Edit Kamar {{ $kamar->nomor_kamar }}</div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.kamars.update', $kamar) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipe Kamar</label>
                            <select name="tipe" class="form-select" required>
                                @foreach(['Reguler', 'VIP Non-AC', 'VIP AC', 'Eksekutif'] as $tipeOption)
                                    <option value="{{ $tipeOption }}" {{ old('tipe', $kamar->tipe) == $tipeOption ? 'selected' : '' }}>
                                        {{ $tipeOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga per Bulan (Rp)</label>
                            <input type="number" name="harga_per_bulan" class="form-control" min="10000" step="10000" value="{{ old('harga_per_bulan', $kamar->harga_per_bulan) }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', $kamar->kapasitas) }}" min="1" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="kosong" {{ old('status', $kamar->status) == 'kosong' ? 'selected' : '' }}>Kosong</option>
                                <option value="terisi" {{ old('status', $kamar->status) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                                <option value="perbaikan" {{ old('status', $kamar->status) == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fasilitas</label>
                        <textarea name="fasilitas" class="form-control" rows="3">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ganti Foto Kamar (Biarkan kosong jika tidak ingin mengganti)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kamars.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning fw-bold">Update Kamar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
