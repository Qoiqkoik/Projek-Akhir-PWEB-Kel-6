@extends('layouts.app')

@section('title', 'Profil Saya - FauzanKos')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Info Status Hunian (Read-Only) -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                Informasi Hunian
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Status Penghuni</small>
                    @if($penghuni)
                        <span class="badge {{ $penghuni->status_badge }}">{{ $penghuni->status_label }}</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block">Kamar Saat Ini</small>
                    @if($penghuni && $penghuni->kamar)
                        <span class="fw-bold">Kamar {{ $penghuni->kamar->nomor_kamar }} ({{ $penghuni->kamar->tipe }})</span>
                    @else
                        <span class="text-warning fw-bold">Belum ditempatkan</span>
                    @endif
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block">Tanggal Masuk</small>
                    <span class="fw-bold">
                        {{ $penghuni && $penghuni->tanggal_masuk ? \Carbon\Carbon::parse($penghuni->tanggal_masuk)->format('d/m/Y') : '-' }}
                    </span>
                </div>

                @if($penghuni && $penghuni->tanggal_keluar)
                <div class="mb-0">
                    <small class="text-muted d-block">Tanggal Keluar</small>
                    <span class="fw-bold">{{ \Carbon\Carbon::parse($penghuni->tanggal_keluar)->format('d/m/Y') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Edit Data Akun & Password -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                Edit Profil & Keamanan Akun
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('penghuni.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email (Digunakan untuk Login)</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $user->no_hp) }}" required>
                        </div>
                    </div>

                    <hr class="my-3">
                    <h6 class="fw-bold text-muted mb-3">Ubah Password (Kosongkan jika tidak ingin mengganti)</h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection