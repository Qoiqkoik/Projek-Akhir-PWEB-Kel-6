<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        // 1. Data Laporan Keuangan / Pembayaran
        $pembayarans = Pembayaran::with(['penghuni.user', 'penghuni.kamar'])
            ->where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->get();

        $totalPemasukan = $pembayarans->where('status', 'lunas')->sum('jumlah');
        $totalTunggakan = $pembayarans->whereIn('status', ['belum_bayar', 'terlambat', 'menunggu_verifikasi'])->sum('jumlah');

        // 2. Data Laporan Kondisi Kamar & Tingkat Hunian (Okupansi)
        $kamars = Kamar::with(['penghunis' => function ($q) {
            $q->where('status', 'aktif')->with('user');
        }])->orderBy('nomor_kamar')->get();

        $totalKamar     = $kamars->count();
        $kamarKosong    = $kamars->where('status', 'kosong')->count();
        $kamarTerisi    = $kamars->where('status', 'terisi')->count();
        $kamarPerbaikan = $kamars->where('status', 'perbaikan')->count();
        $tingkatHunian  = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100, 1) : 0;

        // 3. Data Laporan Pengaduan Fasilitas
        $pengaduans = Pengaduan::with(['penghuni.user', 'kamar', 'admin'])
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->latest()
            ->get();

        $totalPengaduan   = $pengaduans->count();
        $pengaduanSelesai = $pengaduans->where('status', 'selesai')->count();

        $selesaiList = $pengaduans->where('status', 'selesai')->whereNotNull('tanggal_selesai');
        $rataRataJam = $selesaiList->count() > 0
            ? round($selesaiList->avg(fn($p) => $p->created_at->diffInHours($p->tanggal_selesai)), 1)
            : 0;

        return view('admin.laporan.index', compact(
            'bulan', 'tahun',
            'pembayarans', 'totalPemasukan', 'totalTunggakan',
            'kamars', 'totalKamar', 'kamarKosong', 'kamarTerisi', 'kamarPerbaikan', 'tingkatHunian',
            'pengaduans', 'totalPengaduan', 'pengaduanSelesai', 'rataRataJam'
        ));
    }
}
