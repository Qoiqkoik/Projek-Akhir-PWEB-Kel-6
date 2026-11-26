@extends('layouts.app')

@section('title', 'Tagihan & Riwayat Pembayaran Saya')

@section('content')
<h4 class="fw-bold mb-3">Tagihan & Riwayat Pembayaran Saya</h4>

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
                    <th>Periode Tagihan</th>
                    <th>Jumlah</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Metode/Tanggal Bayar</th>
                    <th width="34%">Bukti & Pencatatan Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihans as $t)
                <tr>
                    <td class="fw-bold">{{ str_pad($t->periode_bulan, 2, '0', STR_PAD_LEFT) }}/{{ $t->periode_tahun }}</td>
                    <td>Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->jatuh_tempo)->format('d/m/Y') }}</td>
                    <td>
                        @if($t->status === 'lunas')
                            <span class="badge bg-success">LUNAS</span>
                        @elseif($t->status === 'menunggu_verifikasi')
                            <span class="badge bg-warning text-dark">MENUNGGU VERIFIKASI</span>
                        @elseif($t->status === 'terlambat')
                            <span class="badge bg-danger">TERLAMBAT</span>
                        @else
                            <span class="badge bg-secondary">BELUM BAYAR</span>
                        @endif
                    </td>
                    <td>
                        @if($t->tanggal_bayar)
                            {{ ucfirst($t->metode) }} ({{ \Carbon\Carbon::parse($t->tanggal_bayar)->format('d/m/Y') }})
                        @else
                            <span class="text-muted">Belum tercatat</span>
                        @endif
                    </td>
                    <td>
                        @if($t->status === 'lunas')
                            <span class="text-success small fw-bold">Pembayaran telah diverifikasi admin.</span>
                            @if($t->bukti_bayar)
                                <br><a href="{{ asset('storage/' . $t->bukti_bayar) }}" target="_blank" class="small">Lihat Bukti Transfer</a>
                            @endif
                        @elseif($t->status === 'menunggu_verifikasi')
                            <span class="text-warning small fw-bold">Menunggu verifikasi admin setelah dikirim.</span>
                            @if($t->bukti_bayar)
                                <br><a href="{{ asset('storage/' . $t->bukti_bayar) }}" target="_blank" class="small">Lihat Bukti Terunggah</a>
                            @endif
                        @else
                            <form action="{{ route('penghuni.tagihan.bayar', $t) }}" method="POST" enctype="multipart/form-data" class="bg-light p-2 rounded border">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Metode pembayaran</label>
                                    <select name="metode" class="form-select form-select-sm" required>
                                        <option value="transfer">Transfer</option>
                                        <option value="tunai">Tunai</option>
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Tanggal pembayaran</label>
                                    <input type="date" name="tanggal_bayar" class="form-control form-control-sm" value="{{ now()->toDateString() }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Bukti transfer (wajib untuk transfer)</label>
                                    <input type="file" name="bukti_bayar" class="form-control form-control-sm" accept="image/*">
                                    <small class="text-muted d-block" style="font-size: 11px;">Gambar JPG, PNG, atau WEBP, maksimal 2 MB. Menunggu verifikasi admin setelah dikirim.</small>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100">Kirim Pembayaran</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tagihan untuk Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
