@extends('layouts.app')

@section('title', 'Buat Tagihan Sewa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">Buat Tagihan Sewa Bulanan</div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <form action="{{ route('admin.pembayarans.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Penghuni</label>
                        <select name="penghuni_id" class="form-select" required>
                            <option value="semua">-- Semua Penghuni Aktif (Generate Massal) --</option>
                            @foreach($penghunis as $p)
                                <option value="{{ $p->id }}">{{ $p->user->name }} (Kamar {{ $p->kamar->nomor_kamar }} - Rp {{ number_format($p->kamar->harga_per_bulan, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Nominal otomatis mengikuti tarif kamar masing-masing jika dikosongkan.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Periode Bulan</label>
                            <select name="periode_bulan" class="form-select" required>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ now()->month == $m ? 'selected' : '' }}>Bulan {{ $m }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Periode Tahun</label>
                            <input type="number" name="periode_tahun" class="form-control" value="{{ now()->year }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Jatuh Tempo</label>
                            <input type="date" name="jatuh_tempo" class="form-control" value="{{ now()->addDays(7)->toDateString() }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nominal Custom (Opsional)</label>
                            <input type="number" name="jumlah" class="form-control" placeholder="Otomatis sesuai kamar">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Tagihan sewa bulanan">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.pembayarans.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Terbitkan Tagihan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
