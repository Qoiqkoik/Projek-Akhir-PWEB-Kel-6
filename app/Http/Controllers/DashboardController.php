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
        $totalKamar = Kamar::count();
        $kamarKosong = Kamar::where('status', 'kosong')->count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        $kamarPerbaikan = Kamar::where('status', 'perbaikan')->count();
        $penghuniAktif = Penghuni::where('status', 'aktif')->count();

        $pemasukanBulanIni = Pembayaran::where('status', 'lunas')
            ->where('periode_bulan', now()->month)
            ->where('periode_tahun', now()->year)
            ->sum('jumlah');

        $tagihanBelumLunas = Pembayaran::whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'terlambat'])->count();
        $pengaduanAktif = Pengaduan::whereIn('status', ['diajukan', 'diproses'])->count();

        return view('admin.dashboard', compact(
            'totalKamar', 'kamarKosong', 'kamarTerisi', 'kamarPerbaikan',
            'penghuniAktif', 'pemasukanBulanIni', 'tagihanBelumLunas', 'pengaduanAktif'
        ));
    }

    public function penghuni()
    {
        $penghuni = auth()->user()->penghuni()->with('kamar')->first();
        $tagihanBelumLunas = $penghuni
            ? $penghuni->pembayarans()->whereIn('status', ['belum_bayar', 'terlambat'])->count()
            : 0;
        $pengaduanAktif = $penghuni
            ? $penghuni->pengaduans()->whereIn('status', ['diajukan', 'diproses'])->count()
            : 0;

        return view('penghuni.dashboard', compact('penghuni', 'tagihanBelumLunas', 'pengaduanAktif'));
    }
}
