@extends('layouts.app')

@section('title', 'Kelola Pembayaran Sewa')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-cash-coin text-primary me-2"></i>Kelola Tagihan & Pembayaran</h4>
        <small class="text-muted">Verifikasi bukti transfer, kirim pengingat WhatsApp, atau cetak kwitansi</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <!-- Tombol Generate Tagihan Massal 1-Klik -->
        <form action="{{ route('admin.pembayarans.store') }}" method="POST" class="d-inline" onsubmit="return confirm('Buat tagihan otomatis bulan {{ now()->translatedFormat('F Y') }} untuk SEMUA penghuni aktif yang belum ditagih?')">
            @csrf
            <input type="hidden" name="penghuni_id" value="semua">
            <input type="hidden" name="periode_bulan" value="{{ now()->month }}">
            <input type="hidden" name="periode_tahun" value="{{ now()->year }}">
            <input type="hidden" name="jatuh_tempo" value="{{ now()->addDays(7)->toDateString() }}">
            <input type="hidden" name="keterangan" value="Tagihan sewa bulanan otomatis">
            <button type="submit" class="btn btn-success btn-sm fw-bold shadow-sm">
                <i class="bi bi-lightning-charge-fill me-1"></i>Generate Tagihan Bulan Ini
            </button>
        </form>

        <a href="{{ route('admin.pembayarans.create') }}" class="btn btn-primary btn-sm fw-semibold">
            <i class="bi bi-plus-circle me-1"></i>Buat Manual
        </a>
        <a href="{{ route('admin.pembayarans.laporan') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-bar-chart-line me-1"></i>Laporan
        </a>
    </div>
</div>

<!-- Filter -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pembayarans.index') }}" class="row g-2">
            <div class="col-md-3">
                <select name="bulan" class="form-select">
                    <option value="">-- Semua Bulan --</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>Bulan {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="tahun" class="form-control" placeholder="Tahun (misal: 2026)" value="{{ request('tahun') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.pembayarans.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="card shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>Penghuni & Kamar</th>
                    <th>Periode</th>
                    <th>Jumlah</th>
                    <th>Jatuh Tempo</th>
                    <th>Metode / Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $p)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $p->penghuni->user->name }}</div>
                        <small class="text-muted">Kamar: {{ $p->penghuni->kamar->nomor_kamar ?? '-' }}</small>
                    </td>
                    <td>{{ str_pad($p->periode_bulan, 2, '0', STR_PAD_LEFT) }}/{{ $p->periode_tahun }}</td>
                    <td class="fw-semibold text-primary">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}</td>
                    <td>
                        @if($p->metode === 'transfer')
                            <span class="badge bg-info text-dark">Transfer / Online</span>
                            @if($p->bukti_bayar)
                                <br><a href="{{ asset('storage/' . $p->bukti_bayar) }}" target="_blank" class="small text-decoration-underline">Lihat Bukti</a>
                            @endif
                        @elseif($p->metode === 'tunai')
                            <span class="badge bg-success">Tunai (Langsung)</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'lunas')
                            <span class="badge bg-success">LUNAS</span>
                        @elseif($p->status === 'menunggu_verifikasi')
                            <span class="badge bg-warning text-dark">MENUNGGU VERIFIKASI</span>
                        @elseif($p->status === 'terlambat')
                            <span class="badge bg-danger">TERLAMBAT</span>
                        @else
                            <span class="badge bg-secondary">BELUM BAYAR</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @if($p->status === 'menunggu_verifikasi')
                                <form action="{{ route('admin.pembayarans.verifikasi', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="aksi" value="lunas">
                                    <button class="btn btn-sm btn-success" title="Terima & Lunaskan"><i class="bi bi-check-lg"></i> Terima</button>
                                </form>
                                <form action="{{ route('admin.pembayarans.verifikasi', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="aksi" value="tolak">
                                    <button class="btn btn-sm btn-outline-danger" title="Tolak Bukti">Tolak</button>
                                </form>
                            @elseif($p->status === 'lunas')
                                <!-- Tombol Cetak Kwitansi -->
                                <a href="{{ route('admin.pembayarans.kwitansi', $p) }}" target="_blank" class="btn btn-sm btn-outline-primary fw-semibold" title="Cetak Kwitansi">
                                    <i class="bi bi-printer-fill me-1"></i>Kwitansi
                                </a>
                            @else
                                <!-- Tombol Bayar Tunai -->
                                <form action="{{ route('admin.pembayarans.verifikasi', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Catat pembayaran tunai lunas?')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="aksi" value="tunai">
                                    <button class="btn btn-sm btn-primary">Bayar Tunai</button>
                                </form>

                                <!-- Tombol Pengingat WhatsApp 1-Klik -->
                                @php
                                    $rawHp = preg_replace('/[^0-9]/', '', $p->penghuni->no_hp ?? '');
                                    if (str_starts_with($rawHp, '0')) {
                                        $waNumber = '62' . substr($rawHp, 1);
                                    } else {
                                        $waNumber = $rawHp;
                                    }
                                    $namaBulan = \Carbon\Carbon::create()->month($p->periode_bulan)->translatedFormat('F');
                                    $pesanWa = "Halo Kak *{$p->penghuni->user->name}*, pengingat ramah dari *FAUZANKOS*.\n\n"
                                        . "Tagihan sewa *Kamar " . ($p->penghuni->kamar->nomor_kamar ?? '-') . "* untuk periode *{$namaBulan} {$p->periode_tahun}* "
                                        . "sebesar *Rp " . number_format($p->jumlah, 0, ',', '.') . "* jatuh tempo pada *" . \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') . "*.\n\n"
                                        . "Silakan lakukan pembayaran melalui portal penghuni FauzanKos. Terima kasih!";
                                @endphp
                                @if(!empty($waNumber))
                                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($pesanWa) }}" target="_blank" class="btn btn-sm btn-success fw-semibold" title="Kirim Pengingat Tagihan via WhatsApp">
                                        <i class="bi bi-whatsapp me-1"></i>Ingatkan WA
                                    </a>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Penghuni belum mengisi nomor WhatsApp di profil">
                                        <i class="bi bi-whatsapp"></i> No. HP Kosong
                                    </button>
                                @endif
                            @endif

                            <form action="{{ route('admin.pembayarans.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tagihan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Hapus Tagihan"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
