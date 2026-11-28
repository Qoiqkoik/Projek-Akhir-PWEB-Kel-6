@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')
@php
    $isAktif = $penghuni && $penghuni->status === 'aktif';
    $isPending = $penghuni && $penghuni->status === 'pending';
    $isNonaktif = !$penghuni || $penghuni->status === 'nonaktif';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Selamat Datang, {{ $user->name }}!</h4>
        <small class="text-muted">Informasi hunian, fasilitas kamar, dan ringkasan tagihan Anda</small>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-house-door me-1"></i>Lihat Halaman Utama Kos
    </a>
</div>

<!-- Banner Status Menunggu Konfirmasi -->
@if($isPending)
    <div class="alert alert-warning border-warning shadow-sm d-flex align-items-center">
        <i class="bi bi-hourglass-split fs-3 me-3 text-warning"></i>
        <div>
            <h6 class="fw-bold mb-1">Pendaftaran Anda Menunggu Konfirmasi Admin</h6>
            @if($penghuni->kamar)
                <small>Anda mengajukan booking untuk <strong>Kamar {{ $penghuni->kamar->nomor_kamar }}</strong>. Fitur tagihan dan pengaduan dapat digunakan setelah pendaftaran dikonfirmasi.</small>
            @else
                <small>Silakan pilih kamar pada form di bawah untuk mengajukan booking ke admin.</small>
            @endif
        </div>
    </div>
@endif

<!-- Banner Status Nonaktif -->
@if($isNonaktif)
    <div class="alert alert-secondary border-secondary shadow-sm d-flex align-items-center">
        <i class="bi bi-slash-circle fs-3 me-3 text-secondary"></i>
        <div>
            <h6 class="fw-bold mb-1">Akun Penghuni Nonaktif</h6>
            <small>Pendaftaran Anda ditolak atau masa hunian Anda telah berakhir, sehingga fitur penghuni tidak dapat digunakan. Hubungi admin jika ada pertanyaan.</small>
        </div>
    </div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Detail Kamar & Fasilitas Kamar -->
    <div class="col-lg-8">
        @if($penghuni && $penghuni->kamar)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-door-open-fill me-2"></i>Kamar Hunian Anda: {{ $penghuni->kamar->nomor_kamar }}</h5>
                    <span class="badge bg-light text-primary fs-6">{{ $penghuni->kamar->tipe }}</span>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-5 mb-3 mb-md-0">
                            @if($penghuni->kamar->foto)
                                <img src="{{ asset('storage/' . $penghuni->kamar->foto) }}" class="img-fluid rounded-3 shadow-sm" alt="Foto Kamar">
                            @else
                                <div class="bg-light border rounded-3 d-flex flex-column justify-content-center align-items-center text-muted" style="height: 170px;">
                                    <i class="bi bi-image fs-1"></i>
                                    <small>Foto Kamar {{ $penghuni->kamar->nomor_kamar }}</small>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" width="40%">Biaya Sewa</td>
                                    <td class="fw-bold text-primary fs-5">Rp {{ number_format($penghuni->kamar->harga_per_bulan, 0, ',', '.') }} <small class="text-muted fs-6 fw-normal">/ bulan</small></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kapasitas</td>
                                    <td class="fw-bold">{{ $penghuni->kamar->kapasitas }} Orang</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tanggal Masuk</td>
                                    <td>{{ \Carbon\Carbon::parse($penghuni->tanggal_masuk)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Status Hunian</td>
                                    <td>
                                        <span class="badge {{ $penghuni->status_badge }}">
                                            {{ $penghuni->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <!-- Highlight Fasilitas Pribadi Kamar -->
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-stars text-warning me-2"></i>Fasilitas di Dalam Kamar Anda</h6>
                    @php
                        $daftarFasilitas = $penghuni->kamar->fasilitas
                            ? array_map('trim', explode(',', $penghuni->kamar->fasilitas))
                            : ['Kasur Springbed', 'Lemari Pakaian', 'Meja & Kursi Belajar', 'Koneksi Wi-Fi'];
                    @endphp
                    <div class="row g-2 mb-3">
                        @foreach($daftarFasilitas as $item)
                            <div class="col-sm-6 col-md-4">
                                <div class="p-2 px-3 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                    <span class="small fw-semibold text-dark">{{ $item }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif($isPending)
            <!-- Penghuni pending yang belum punya kamar: tampilkan pilihan booking kamar -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-warning text-dark fw-bold py-3">
                    <i class="bi bi-bookmark-plus-fill me-2"></i>Anda Belum Memilih Kamar — Ajukan Booking Sekarang
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <form action="{{ route('penghuni.booking.kamar') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilih Kamar Tersedia</label>
                            <select name="kamar_id" class="form-select" required>
                                <option value="">-- Pilih Nomor & Tipe Kamar --</option>
                                @foreach($kamarTersedia as $kt)
                                    <option value="{{ $kt->id }}">
                                        Kamar {{ $kt->nomor_kamar }} ({{ $kt->tipe }}) - Rp {{ number_format($kt->harga_per_bulan, 0, ',', '.') }}/bln
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal Mulai Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Fasilitas Bersama Seluruh Penghuni -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-building-check text-success me-2"></i>Fasilitas Umum Gratis Untuk Semua Penghuni
            </div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <i class="bi bi-wifi fs-2 text-primary"></i>
                            <div class="small fw-bold mt-1">Wi-Fi 24 Jam</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <i class="bi bi-cup-hot-fill fs-2 text-danger"></i>
                            <div class="small fw-bold mt-1">Dapur & Kulkas</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <i class="bi bi-bicycle fs-2 text-success"></i>
                            <div class="small fw-bold mt-1">Parkir Motor</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <i class="bi bi-shield-check fs-2 text-info"></i>
                            <div class="small fw-bold mt-1">CCTV Keamanan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Ringkasan Tagihan & Akses Cepat -->
    <div class="col-lg-4">
        @if($isAktif)
            <div class="card border-0 shadow-sm rounded-4 mb-3 bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="opacity-75">Tagihan Belum Lunas</h6>
                    <h2 class="fw-bold mb-3">{{ $tagihanBelumLunas }} Tagihan</h2>
                    <a href="{{ route('penghuni.tagihan') }}" class="btn btn-light text-primary fw-bold w-100">
                        <i class="bi bi-wallet2 me-1"></i>Bayar / Cek Tagihan
                    </a>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold">Menu Cepat Penghuni</div>
            <div class="list-group list-group-flush">
                @if($isAktif)
                    <a href="{{ route('penghuni.tagihan') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span><i class="bi bi-receipt text-primary me-2"></i>Riwayat & Metode Pembayaran</span>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="{{ route('penghuni.pengaduan') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span><i class="bi bi-tools text-warning me-2"></i>Lapor Kerusakan Fasilitas</span>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                @endif
                <a href="{{ route('penghuni.profil') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-person-gear text-success me-2"></i>Edit Profil & No. WhatsApp</span>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection