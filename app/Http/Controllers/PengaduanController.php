<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    // 1. Halaman Riwayat & Form Pengaduan Saya (Sisi Penghuni - sesuai mockup PDF)
    public function indexPenghuni()
    {
        $penghuni = auth()->user()->penghuni()->with('kamar')->first();
        $pengaduans = $penghuni
            ? $penghuni->pengaduans()->with(['kamar', 'admin'])->latest()->get()
            : collect();

        return view('penghuni.pengaduan', compact('penghuni', 'pengaduans'));
    }

    // 2. Simpan Pengaduan Baru dari Penghuni
    public function storePenghuni(Request $request)
    {
        $penghuni = auth()->user()->penghuni;

        if (!$penghuni || !$penghuni->kamar_id) {
            return back()->with('error', 'Anda belum memiliki kamar aktif sehingga belum dapat mengajukan pengaduan.');
        }

        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|in:listrik,air,wifi,kamar_mandi,lainnya',
            'deskripsi' => 'required|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduans', 'public');
        }

        Pengaduan::create([
            'penghuni_id' => $penghuni->id,
            'kamar_id'    => $penghuni->kamar_id,
            'judul'       => $validated['judul'],
            'kategori'    => $validated['kategori'],
            'deskripsi'   => $validated['deskripsi'],
            'foto'        => $fotoPath,
            'status'      => 'diajukan',
        ]);

        return back()->with('success', 'Pengaduan berhasil dikirim dan menunggu tindak lanjut admin.');
    }

    // 3. Daftar Semua Pengaduan + Filter (Sisi Admin)
    public function indexAdmin(Request $request)
    {
        $query = Pengaduan::with(['penghuni.user', 'kamar', 'admin']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $pengaduans = $query->latest()->get();

        return view('admin.pengaduans.index', compact('pengaduans'));
    }

    // 4. Update Status & Tanggapan Pengaduan oleh Admin
    public function updateAdmin(Request $request, Pengaduan $pengaduan)
    {
        $validated = $request->validate([
            'status'    => 'required|in:diajukan,diproses,selesai',
            'tanggapan' => 'nullable|string',
        ]);

        $dataUpdate = [
            'status'         => $validated['status'],
            'tanggapan'      => $validated['tanggapan'],
            'ditangani_oleh' => auth()->id(),
        ];

        if ($validated['status'] === 'selesai' && !$pengaduan->tanggal_selesai) {
            $dataUpdate['tanggal_selesai'] = now();
        } elseif ($validated['status'] !== 'selesai') {
            $dataUpdate['tanggal_selesai'] = null;
        }

        $pengaduan->update($dataUpdate);

        return back()->with('success', 'Status dan tanggapan pengaduan berhasil diperbarui.');
    }

    // 5. Hapus Pengaduan (Admin)
    public function destroy(Pengaduan $pengaduan)
    {
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }
        $pengaduan->delete();

        return back()->with('success', 'Data pengaduan berhasil dihapus.');
    }

    // 6. Laporan Pengaduan Berdasarkan Status, Kategori & Waktu Penyelesaian (Admin)
    public function laporan(Request $request)
    {
        $query = Pengaduan::with(['penghuni.user', 'kamar', 'admin']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $pengaduans = $query->latest()->get();

        $totalPengaduan = $pengaduans->count();
        $diajukan       = $pengaduans->where('status', 'diajukan')->count();
        $diproses       = $pengaduans->where('status', 'diproses')->count();
        $selesai        = $pengaduans->where('status', 'selesai')->count();

        // Hitung rata-rata jam penyelesaian untuk pengaduan yang sudah selesai
        $selesaiList = $pengaduans->where('status', 'selesai')->whereNotNull('tanggal_selesai');
        $rataRataJam = $selesaiList->count() > 0
            ? round($selesaiList->avg(fn($p) => $p->created_at->diffInHours($p->tanggal_selesai)), 1)
            : 0;

        return view('admin.pengaduans.laporan', compact(
            'pengaduans', 'totalPengaduan', 'diajukan', 'diproses', 'selesai', 'rataRataJam'
        ));
    }
}
