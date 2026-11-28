<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengaduan;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        // 1. Statistik Kartu Atas
        $totalKamar      = Kamar::count();
        $kamarKosong     = Kamar::where('status', 'kosong')->count();
        $kamarTerisi     = Kamar::where('status', 'terisi')->count();
        $kamarPerbaikan  = Kamar::where('status', 'perbaikan')->count();

        $penghuniAktif   = Penghuni::where('status', 'aktif')->count();
        $penghuniPending = Penghuni::where('status', 'pending')->count();

        $pemasukanBulanIni = Pembayaran::where('status', 'lunas')
            ->where('periode_bulan', now()->month)
            ->where('periode_tahun', now()->year)
            ->sum('jumlah');

        $tagihanBelumLunas = Pembayaran::whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'terlambat'])->count();
        $pengaduanAktif    = Pengaduan::whereIn('status', ['diajukan', 'diproses'])->count();

        // 2. Data Grafik Pemasukan 6 Bulan Terakhir
        $chartLabels = [];
        $chartPemasukan = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $chartLabels[] = $date->translatedFormat('M Y');
            $chartPemasukan[] = Pembayaran::where('status', 'lunas')
                ->where('periode_bulan', $date->month)
                ->where('periode_tahun', $date->year)
                ->sum('jumlah');
        }

        // 3. Data Tabel Ringkasan Terbaru di Dashboard
        $penghuniTerbaru = Penghuni::with(['user', 'kamar'])
            ->latest()
            ->take(5)
            ->get();

        $tagihanTerbaru = Pembayaran::with(['penghuni.user', 'penghuni.kamar'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKamar', 'kamarKosong', 'kamarTerisi', 'kamarPerbaikan',
            'penghuniAktif', 'penghuniPending', 'pemasukanBulanIni',
            'tagihanBelumLunas', 'pengaduanAktif',
            'chartLabels', 'chartPemasukan',
            'penghuniTerbaru', 'tagihanTerbaru'
        ));
    }

    public function penghuni()
    {
        $user = auth()->user();
        $penghuni = $user->penghuni()->with('kamar')->first();

        // Hanya kamar kosong yang belum dipesan penghuni pending/aktif
        $kamarTersedia = Penghuni::kamarTersedia()->orderBy('nomor_kamar')->get();

        $tagihanBelumLunas = $penghuni
            ? Pembayaran::where('penghuni_id', $penghuni->id)->where('status', '!=', 'lunas')->count()
            : 0;

        return view('penghuni.dashboard', compact('user', 'penghuni', 'kamarTersedia', 'tagihanBelumLunas'));
    }
}