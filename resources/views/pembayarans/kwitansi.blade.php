<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran #INV-{{ str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }} - FauzanKos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #eef3fa;
            color: #1e293b;
        }
        .receipt-box {
            max-width: 760px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            position: relative;
        }
        .receipt-header {
            background: linear-gradient(135deg, #0b5ed7 0%, #0d6efd 100%);
            color: #ffffff;
            padding: 28px 36px;
        }
        .stamp-lunas {
            position: absolute;
            right: 45px;
            bottom: 95px;
            border: 4px solid #16a34a;
            color: #16a34a;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: 3px;
            padding: 6px 20px;
            border-radius: 10px;
            transform: rotate(-12deg);
            opacity: 0.22;
            pointer-events: none;
            user-select: none;
        }
        @media print {
            body {
                background: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .receipt-box {
                margin: 0;
                box-shadow: none;
                border: 1px solid #cbd5e1;
                max-width: 100%;
            }
            .receipt-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .stamp-lunas {
                opacity: 0.35;
            }
        }
    </style>
</head>
<body>

<!-- Tombol Aksi di Atas (Hilang saat dicetak/save PDF) -->
<div class="container no-print pt-4" style="max-width: 760px;">
    <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.pembayarans.index') : route('penghuni.tagihan') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold px-3">
                <i class="bi bi-printer-fill me-1"></i>Cetak / Simpan PDF
            </button>
        </div>
    </div>
</div>

<!-- Lembar Kwitansi Resmi -->
<div class="receipt-box">
    <div class="receipt-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-house-heart-fill me-2"></i>FAUZANKOS</h4>
            <div class="small opacity-85">Hunian Nyaman, Aman & Modern</div>
            <div class="small opacity-75">Jl. Mastrip No. 88, Jember — Telp/WA: 0812-3456-7890</div>
        </div>
        <div class="text-end">
            <span class="badge bg-white text-primary fw-bold px-3 py-2 mb-1">KWITANSI PEMBAYARAN</span>
            <div class="small fw-semibold">No: #INV-{{ str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}</div>
        </div>
    </div>

    <div class="p-4 p-md-5 position-relative">
        <div class="stamp-lunas">LUNAS</div>

        <!-- Informasi Penghuni & Tanggal -->
        <div class="row mb-4">
            <div class="col-sm-6 mb-3 mb-sm-0">
                <small class="text-muted text-uppercase fw-bold d-block mb-1">Diterima Dari:</small>
                <div class="fw-bold fs-5 text-dark">{{ $pembayaran->penghuni->user->name }}</div>
                <div class="small text-muted">Email: {{ $pembayaran->penghuni->user->email }}</div>
                @if($pembayaran->penghuni->no_hp)
                    <div class="small text-muted">No. HP/WA: {{ $pembayaran->penghuni->no_hp }}</div>
                @endif
            </div>
            <div class="col-sm-6 text-sm-end">
                <small class="text-muted text-uppercase fw-bold d-block mb-1">Detail Transaksi:</small>
                <div class="small">Tanggal Bayar: <strong>{{ $pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d F Y') : now()->format('d F Y') }}</strong></div>
                <div class="small">Metode: <strong class="text-uppercase">{{ $pembayaran->metode ?? 'TUNAI' }}</strong></div>
                <div class="small">Status: <span class="badge bg-success">LUNAS TERVERIFIKASI</span></div>
            </div>
        </div>

        <!-- Tabel Rincian Sewa -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Keterangan Pembayaran</th>
                        <th class="text-center" width="22%">Periode</th>
                        <th class="text-end" width="28%">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="fw-bold">Sewa Kamar Kos — Kamar {{ $pembayaran->penghuni->kamar->nomor_kamar ?? '-' }}</div>
                            <small class="text-muted">Tipe Kamar: {{ $pembayaran->penghuni->kamar->tipe ?? 'Reguler' }}</small>
                            @if($pembayaran->keterangan)
                                <div class="small text-muted fst-italic mt-1">Catatan: {{ $pembayaran->keterangan }}</div>
                            @endif
                        </td>
                        <td class="text-center fw-semibold">
                            {{ \Carbon\Carbon::create()->month($pembayaran->periode_bulan)->translatedFormat('F') }} {{ $pembayaran->periode_tahun }}
                        </td>
                        <td class="text-end fw-bold">
                            Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th colspan="2" class="text-end">TOTAL DIBAYAR</th>
                        <th class="text-end fs-5 text-primary">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Catatan & Tanda Tangan -->
        <div class="row align-items-end pt-3">
            <div class="col-7">
                <div class="bg-light p-3 rounded-3 small text-muted">
                    <i class="bi bi-shield-check text-success me-1"></i>
                    Kwitansi ini diterbitkan secara sah oleh sistem <strong>FAUZANKOS</strong> sebagai bukti pembayaran sewa kamar yang telah lunas.
                </div>
            </div>
            <div class="col-5 text-center">
                <div class="small text-muted mb-4">Pengelola FauzanKos,</div>
                <div class="fw-bold text-dark border-top d-inline-block px-4 pt-1">Admin FauzanKos</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
