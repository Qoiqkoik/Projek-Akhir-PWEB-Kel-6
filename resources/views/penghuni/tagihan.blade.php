@extends('layouts.app')

@section('title', 'Tagihan & Pembayaran Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-wallet2 text-primary me-2"></i>Tagihan & Pembayaran Kos</h4>
        <small class="text-muted">Pilih metode pembayaran yang paling nyaman untuk Anda</small>
    </div>
</div>

<!-- Info 2 Metode Pembayaran -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-primary border-opacity-50 shadow-sm h-100 rounded-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-primary p-2 me-2"><i class="bi bi-phone-fill fs-5"></i></span>
                    <h6 class="fw-bold mb-0">Metode 1: Bayar Dimana Saja (Transfer / E-Wallet)</h6>
                </div>
                <p class="small text-muted mb-2">Transfer dari rumah atau mana saja, lalu unggah foto/screenshot bukti bayar pada tagihan di bawah:</p>
                <div class="bg-light p-2 rounded-3 small">
                    <div><strong>BCA:</strong> 1234567890 (a.n. Pengelola FauzanKos)</div>
                    <div><strong>BRI:</strong> 098701001234509 (a.n. Pengelola FauzanKos)</div>
                    <div><strong>DANA / GoPay / ShopeePay:</strong> 0812-3456-7890</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-success border-opacity-50 shadow-sm h-100 rounded-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-success p-2 me-2"><i class="bi bi-cash-stack fs-5"></i></span>
                    <h6 class="fw-bold mb-0">Metode 2: Bayar Langsung (Tunai di Kos)</h6>
                </div>
                <p class="small text-muted mb-2">Bayar langsung menggunakan uang tunai kepada Admin/Penjaga Kos:</p>
                <ul class="small text-muted mb-0 ps-3">
                    <li>Pilih <strong>Bayar Langsung (Tunai di Tempat)</strong> pada tagihan Anda.</li>
                    <li>Serahkan uang tunai sesuai nominal tagihan kepada Admin.</li>
                    <li>Admin akan memverifikasi dan mengubah status menjadi <strong>LUNAS</strong>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Tabel Daftar Tagihan -->
<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>Periode</th>
                    <th>Kamar</th>
                    <th>Total Tagihan</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Pilih Metode & Aksi Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihans as $t)
                <tr>
                    <td class="fw-bold">{{ str_pad($t->periode_bulan, 2, '0', STR_PAD_LEFT) }}/{{ $t->periode_tahun }}</td>
                    <td>Kamar {{ $t->penghuni->kamar->nomor_kamar ?? '-' }}</td>
                    <td class="fw-bold text-primary">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->jatuh_tempo)->format('d/m/Y') }}</td>
                    <td>
                        @if($t->status === 'lunas')
                            <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>LUNAS</span>
                        @elseif($t->status === 'menunggu_verifikasi')
                            <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-hourglass-split me-1"></i>MENUNGGU VERIFIKASI</span>
                        @elseif($t->status === 'terlambat')
                            <span class="badge bg-danger px-3 py-2">TERLAMBAT</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">BELUM BAYAR</span>
                        @endif
                    </td>
                    <td style="min-width: 300px;">
                        @if($t->status === 'lunas')
                            <div class="small text-success fw-bold mb-2">
                                Lunas via {{ strtoupper($t->metode ?? 'TUNAI') }}
                                ({{ $t->tanggal_bayar ? \Carbon\Carbon::parse($t->tanggal_bayar)->format('d/m/Y') : '-' }})
                            </div>
                            <a href="{{ route('penghuni.tagihan.kwitansi', $t) }}" target="_blank" class="btn btn-outline-primary btn-sm fw-bold">
                                <i class="bi bi-printer-fill me-1"></i>Cetak / Download Kwitansi
                            </a>
                        @else
                            <form action="{{ route('penghuni.tagihan.bayar', $t) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="tanggal_bayar" value="{{ now()->toDateString() }}">
                                <div class="mb-2">
                                    <select name="metode" class="form-select form-select-sm fw-semibold" onchange="toggleInputBukti(this, {{ $t->id }})" required>
                                        <option value="transfer">Bayar Dimana Saja (Transfer / E-Wallet)</option>
                                        <option value="tunai">Bayar Langsung (Tunai di Tempat)</option>
                                    </select>
                                </div>

                                <div id="box-bukti-{{ $t->id }}" class="mb-2">
                                    <input type="file" name="bukti_bayar" class="form-control form-control-sm" accept="image/*">
                                    <small class="text-muted" style="font-size: 11px;">Unggah foto/screenshot bukti transfer (JPG/PNG, max 2MB)</small>
                                </div>

                                <div id="box-tunai-{{ $t->id }}" class="alert alert-success py-1 px-2 mb-2 d-none" style="font-size: 11px;">
                                    <i class="bi bi-info-circle me-1"></i>Tidak perlu upload foto. Klik kirim lalu serahkan tunai ke Admin.
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                                    <i class="bi bi-send-check me-1"></i>{{ $t->status === 'menunggu_verifikasi' ? 'Perbarui Metode / Bukti' : 'Kirim Konfirmasi Bayar' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tagihan sewa untuk akun Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleInputBukti(selectEl, id) {
    const boxBukti = document.getElementById('box-bukti-' + id);
    const boxTunai = document.getElementById('box-tunai-' + id);

    if (selectEl.value === 'tunai') {
        boxBukti.classList.add('d-none');
        boxTunai.classList.remove('d-none');
    } else {
        boxBukti.classList.remove('d-none');
        boxTunai.classList.add('d-none');
    }
}
</script>
@endsection
