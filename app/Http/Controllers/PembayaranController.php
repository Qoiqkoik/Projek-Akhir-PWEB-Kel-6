<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    // Helper: otomatis tandai tagihan yang lewat jatuh tempo menjadi 'terlambat'
    private function cekJatuhTempo()
    {
        Pembayaran::where('status', 'belum_bayar')
            ->whereDate('jatuh_tempo', '<', now()->toDateString())
            ->update(['status' => 'terlambat']);
    }

    // 1. Daftar Tagihan & Pembayaran (Admin)
    public function index(Request $request)
    {
        $this->cekJatuhTempo();

        $query = Pembayaran::with(['penghuni.user', 'penghuni.kamar']);

        if ($request->filled('bulan')) {
            $query->where('periode_bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pembayarans = $query->orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->latest()
            ->get();

        return view('admin.pembayarans.index', compact('pembayarans'));
    }

    // 2. Form Buat Tagihan Baru (Admin)
    public function create()
    {
        $penghunis = Penghuni::with(['user', 'kamar'])
            ->where('status', 'aktif')
            ->whereNotNull('kamar_id')
            ->get();

        return view('admin.pembayarans.create', compact('penghunis'));
    }

    // 3. Simpan Tagihan Baru (Mendukung per-penghuni atau semua penghuni aktif)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'penghuni_id'   => 'required', // bisa ID penghuni atau 'semua'
            'periode_bulan' => 'required|integer|min:1|max:12',
            'periode_tahun' => 'required|integer|min:2020|max:2100',
            'jatuh_tempo'   => 'required|date',
            'jumlah'        => 'nullable|integer|min:0',
            'keterangan'    => 'nullable|string',
        ]);

        if ($validated['penghuni_id'] === 'semua') {
            $penghunis = Penghuni::with('kamar')->where('status', 'aktif')->whereNotNull('kamar_id')->get();
            $created = 0;

            foreach ($penghunis as $p) {
                $exists = Pembayaran::where('penghuni_id', $p->id)
                    ->where('periode_bulan', $validated['periode_bulan'])
                    ->where('periode_tahun', $validated['periode_tahun'])
                    ->exists();

                if (!$exists) {
                    Pembayaran::create([
                        'penghuni_id'   => $p->id,
                        'periode_bulan' => $validated['periode_bulan'],
                        'periode_tahun' => $validated['periode_tahun'],
                        'jumlah'        => $p->kamar->harga_per_bulan,
                        'jatuh_tempo'   => $validated['jatuh_tempo'],
                        'status'        => 'belum_bayar',
                        'keterangan'    => $validated['keterangan'] ?? 'Tagihan sewa bulanan otomatis',
                    ]);
                    $created++;
                }
            }

            if ($created === 0) {
                return redirect()->route('admin.pembayarans.index')
                    ->with('error', 'Semua penghuni aktif sudah memiliki tagihan untuk periode tersebut.');
            }

            return redirect()->route('admin.pembayarans.index')
                ->with('success', "Berhasil membuat {$created} tagihan massal untuk penghuni aktif.");
        }

        $penghuni = Penghuni::with('kamar')->findOrFail($validated['penghuni_id']);
        $nominal = $validated['jumlah'] ?? $penghuni->kamar->harga_per_bulan;

        Pembayaran::create([
            'penghuni_id'   => $penghuni->id,
            'periode_bulan' => $validated['periode_bulan'],
            'periode_tahun' => $validated['periode_tahun'],
            'jumlah'        => $nominal,
            'jatuh_tempo'   => $validated['jatuh_tempo'],
            'status'        => 'belum_bayar',
            'keterangan'    => $validated['keterangan'],
        ]);

        return redirect()->route('admin.pembayarans.index')->with('success', 'Tagihan sewa berhasil dibuat.');
    }

    // 4. Verifikasi Transfer atau Catat Pembayaran Tunai oleh Admin
    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'aksi'   => 'required|in:lunas,tolak,tunai',
            'metode' => 'nullable|in:tunai,transfer',
        ]);

        if ($request->aksi === 'tunai') {
            $pembayaran->update([
                'metode'        => 'tunai',
                'tanggal_bayar' => now()->toDateString(),
                'status'        => 'lunas',
            ]);
            return back()->with('success', 'Pembayaran tunai berhasil dicatat dan dilunaskan.');
        }

        if ($request->aksi === 'lunas') {
            $pembayaran->update([
                'status' => 'lunas',
            ]);
            return back()->with('success', 'Bukti transfer diverifikasi. Status menjadi LUNAS.');
        }

        // Jika bukti transfer ditolak admin
        if ($pembayaran->bukti_bayar) {
            Storage::disk('public')->delete($pembayaran->bukti_bayar);
        }
        $pembayaran->update([
            'bukti_bayar'   => null,
            'tanggal_bayar' => null,
            'status'        => 'belum_bayar',
            'keterangan'    => 'Bukti transfer ditolak admin, silakan unggah ulang.',
        ]);

        return back()->with('success', 'Bukti transfer ditolak, penghuni diminta unggah ulang.');
    }

    // 5. Hapus Tagihan (Admin)
    public function destroy(Pembayaran $pembayaran)
    {
        if ($pembayaran->bukti_bayar) {
            Storage::disk('public')->delete($pembayaran->bukti_bayar);
        }
        $pembayaran->delete();

        return back()->with('success', 'Data tagihan berhasil dihapus.');
    }

    // 6. Laporan Pemasukan & Tunggakan (Admin)
    public function laporan(Request $request)
    {
        $this->cekJatuhTempo();

        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        $pembayarans = Pembayaran::with(['penghuni.user', 'penghuni.kamar'])
            ->where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->get();

        $totalPemasukan = $pembayarans->where('status', 'lunas')->sum('jumlah');
        $totalTunggakan = $pembayarans->whereIn('status', ['belum_bayar', 'terlambat', 'menunggu_verifikasi'])->sum('jumlah');

        return view('admin.pembayarans.laporan', compact('pembayarans', 'bulan', 'tahun', 'totalPemasukan', 'totalTunggakan'));
    }

    // 7. Halaman Tagihan Saya (Sisi Penghuni)
    public function tagihanPenghuni()
    {
        $this->cekJatuhTempo();

        $penghuni = auth()->user()->penghuni;
        $tagihans = $penghuni
            ? $penghuni->pembayarans()->orderByDesc('periode_tahun')->orderByDesc('periode_bulan')->get()
            : collect();

        return view('penghuni.tagihan', compact('tagihans'));
    }

    // 8. Upload Bukti Pembayaran oleh Penghuni
    public function uploadBukti(Request $request, Pembayaran $pembayaran)
    {
        $penghuni = auth()->user()->penghuni;
        if (!$penghuni || $pembayaran->penghuni_id !== $penghuni->id) {
            abort(403);
        }

        $validated = $request->validate([
            'metode'        => 'required|in:transfer,tunai',
            'tanggal_bayar' => 'required|date',
            'bukti_bayar'   => 'required_if:metode,transfer|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('bukti_bayar')) {
            if ($pembayaran->bukti_bayar) {
                Storage::disk('public')->delete($pembayaran->bukti_bayar);
            }
            $pembayaran->bukti_bayar = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }

        $pembayaran->metode        = $validated['metode'];
        $pembayaran->tanggal_bayar = $validated['tanggal_bayar'];
        $pembayaran->status        = 'menunggu_verifikasi';
        $pembayaran->save();

        return back()->with('success', 'Konfirmasi pembayaran terkirim! Menunggu verifikasi admin.');
    }

    // 9. Cetak / Download Kwitansi Resmi (Admin & Penghuni)
    public function kwitansi(Pembayaran $pembayaran)
    {
        $pembayaran->load(['penghuni.user', 'penghuni.kamar']);
        $user = auth()->user();

        // Pastikan penghuni hanya bisa melihat kwitansi miliknya sendiri
        if ($user->role !== 'admin') {
            if (!$user->penghuni || $pembayaran->penghuni_id !== $user->penghuni->id) {
                abort(403);
            }
        }

        if ($pembayaran->status !== 'lunas') {
            return back()->with('error', 'Kwitansi hanya tersedia untuk pembayaran yang sudah berstatus LUNAS.');
        }

        return view('pembayarans.kwitansi', compact('pembayaran'));
    }
}
