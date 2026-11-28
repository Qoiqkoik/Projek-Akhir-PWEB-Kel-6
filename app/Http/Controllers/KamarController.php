<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    // 1. Tampilkan daftar kamar + pencarian & filter (Admin)
    public function index(Request $request)
    {
        $query = Kamar::withCount(['penghunis as penghuni_aktif_count' => function ($q) {
            $q->where('status', 'aktif');
        }]);

        if ($request->filled('search')) {
            $query->where('nomor_kamar', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $kamars = $query->orderBy('nomor_kamar')->get();
        $daftarTipe = Kamar::select('tipe')->distinct()->pluck('tipe');

        return view('admin.kamars.index', compact('kamars', 'daftarTipe'));
    }

    // 2. Form tambah kamar
    public function create()
    {
        return view('admin.kamars.create');
    }

    // 3. Simpan kamar baru + validasi + upload foto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar'     => 'required|string|max:50|unique:kamars,nomor_kamar',
            'tipe'            => 'required|string|max:100',
            'harga_per_bulan' => 'required|integer|min:0',
            'kapasitas'       => 'required|integer|min:1|max:10',
            'fasilitas'       => 'nullable|string',
            'status'          => 'required|in:kosong,terisi,perbaikan',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kamars', 'public');
        }

        Kamar::create($validated);

        return redirect()->route('admin.kamars.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // 4. Detail kamar
    public function show(Kamar $kamar)
    {
        $kamar->load(['penghunis.user']);
        return view('admin.kamars.show', compact('kamar'));
    }

    // 5. Form edit kamar
    public function edit(Kamar $kamar)
    {
        return view('admin.kamars.edit', compact('kamar'));
    }

    // 6. Update data kamar + ganti foto lama
    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nomor_kamar'     => 'required|string|max:50|unique:kamars,nomor_kamar,' . $kamar->id,
            'tipe'            => 'required|string|max:100',
            'harga_per_bulan' => 'required|integer|min:0',
            'kapasitas'       => 'required|integer|min:1|max:10',
            'fasilitas'       => 'nullable|string',
            'status'          => 'required|in:kosong,terisi,perbaikan',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($kamar->foto) {
                Storage::disk('public')->delete($kamar->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kamars', 'public');
        }

        $kamar->update($validated);

        return redirect()->route('admin.kamars.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    // 7. Hapus kamar
    
public function destroy(Kamar $kamar)
{
    $tidakBisaDihapus = $kamar->penghunis()
        ->whereIn('status', ['pending', 'aktif'])
        ->exists();

    if ($tidakBisaDihapus) {
        return back()->with(
            'error',
            'Kamar tidak dapat dihapus karena masih memiliki penghuni aktif atau pengajuan booking yang menunggu konfirmasi.'
        );
    }

    if ($kamar->foto) {
        Storage::disk('public')->delete($kamar->foto);
    }

    $kamar->delete();

    return redirect()->route('admin.kamars.index')
        ->with('success', 'Data kamar berhasil dihapus.');
}


    // 8. Laporan Kondisi Kamar & Tingkat Hunian (Okupansi)
    public function laporan()
    {
        $kamars = Kamar::with(['penghunis' => function ($q) {
            $q->where('status', 'aktif')->with('user');
        }])->orderBy('nomor_kamar')->get();

        $totalKamar     = $kamars->count();
        $kamarKosong    = $kamars->where('status', 'kosong')->count();
        $kamarTerisi    = $kamars->where('status', 'terisi')->count();
        $kamarPerbaikan = $kamars->where('status', 'perbaikan')->count();
        $tingkatHunian  = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100, 1) : 0;

        return view('admin.kamars.laporan', compact(
            'kamars', 'totalKamar', 'kamarKosong', 'kamarTerisi', 'kamarPerbaikan', 'tingkatHunian'
        ));
    }

    // 9. Lihat Info Kamar (Sisi Penghuni)
    public function infoPenghuni()
    {
        $penghuni = auth()->user()->penghuni()->with('kamar')->first();
        $kamarLain = Penghuni::kamarTersedia()->orderBy('nomor_kamar')->get();

        return view('penghuni.kamar', compact('penghuni', 'kamarLain'));
    }

    public function homepage()
    {
        // Hitung penghuni pending/aktif di tiap kamar
        $kamars = Kamar::withCount(['penghunis as dipesan_count' => function ($q) {
            $q->whereIn('status', ['pending', 'aktif']);
        }])->orderBy('nomor_kamar')->get();

        // Kamar 'kosong' yang sudah dipesan (pending/aktif) ditampilkan sebagai tidak tersedia.
        // Hanya untuk tampilan, tidak disimpan ke database.
        foreach ($kamars as $kamar) {
            if ($kamar->status === 'kosong' && $kamar->dipesan_count > 0) {
                $kamar->status = 'terisi';
            }
        }

        return view('home', compact('kamars'));
    }
}