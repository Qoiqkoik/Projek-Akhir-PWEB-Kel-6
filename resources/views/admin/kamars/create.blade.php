@extends('layouts.app')

@section('title', 'Tambah Kamar Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">Tambah Data Kamar</div>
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

                <form action="{{ route('admin.kamars.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control" placeholder="Contoh: A-02" value="{{ old('nomor_kamar') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipe Kamar</label>
                            <select name="tipe" class="form-select" required>
                                <option value="">-- Pilih Tipe Kamar --</option>
                                <option value="Reguler" {{ old('tipe') == 'Reguler' ? 'selected' : '' }}>Reguler (Standar)</option>
                                <option value="VIP Non-AC" {{ old('tipe') == 'VIP Non-AC' ? 'selected' : '' }}>VIP Non-AC (Kamar Mandi Dalam)</option>
                                <option value="VIP AC" {{ old('tipe') == 'VIP AC' ? 'selected' : '' }}>VIP AC (AC + Kamar Mandi Dalam)</option>
                                <option value="Eksekutif" {{ old('tipe') == 'Eksekutif' ? 'selected' : '' }}>Eksekutif (Full Furnished + Water Heater)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga per Bulan (Rp)</label>
                            <input type="number" name="harga_per_bulan" class="form-control" min="10000" step="10000" placeholder="850000" value="{{ old('harga_per_bulan') }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', 1) }}" min="1" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="kosong" {{ old('status') == 'kosong' ? 'selected' : '' }}>Kosong</option>
                                <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                                <option value="perbaikan" {{ old('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fasilitas</label>
                        <textarea name="fasilitas" class="form-control" rows="3" placeholder="AC, Kasur, Lemari, Kamar Mandi Dalam, Wi-Fi">{{ old('fasilitas') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Kamar (Opsional, max 2MB)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kamars.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Kamar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
