<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenghuniController extends Controller
{
    // 1. Daftar Semua Penghuni + Filter Status (Admin)
    public function index(Request $request)
    {
        $query = Penghuni::with(['user', 'kamar']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penghunis = $query->latest()->get();

        return view('admin.penghunis.index', compact('penghunis'));
    }

    // 2. Form Tambah Penghuni Baru oleh Admin
    public function create()
    {
        $kamars = Kamar::where('status', 'kosong')->orderBy('nomor_kamar')->get();
        return view('admin.penghunis.create', compact('kamars'));
    }

    // 3. Simpan Data Penghuni Baru + Otomatis Ubah Status Kamar Jadi Terisi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255|unique:users,name',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'no_hp'         => 'required|string|max:20',
            'password'      => 'required|string|min:6',
            'kamar_id'      => 'nullable|exists:kamars,id',
            'tanggal_masuk' => 'required|date',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'no_hp'    => $validated['no_hp'],
                'role'     => 'penghuni',
                'password' => Hash::make($validated['password']),
            ]);

            Penghuni::create([
                'user_id'       => $user->id,
                'kamar_id'      => $validated['kamar_id'] ?? null,
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status'        => $validated['status'],
            ]);

            if (!empty($validated['kamar_id']) && $validated['status'] === 'aktif') {
                Kamar::where('id', $validated['kamar_id'])->update(['status' => 'terisi']);
            }
        });

        return redirect()->route('admin.penghunis.index')->with('success', 'Data penghuni baru berhasil ditambahkan.');
    }

    // 4. Form Edit & Penempatan Kamar Penghuni
    public function edit(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kamar']);
        // Tampilkan kamar yang kosong ATAU kamar yang sedang ditempati penghuni ini
        $kamars = Kamar::where('status', 'kosong')
            ->orWhere('id', $penghuni->kamar_id)
            ->orderBy('nomor_kamar')
            ->get();

        return view('admin.penghunis.edit', compact('penghuni', 'kamars'));
    }

    // 5. Update Data Penghuni + Sinkronisasi Status Kamar Lama & Baru
    public function update(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255|unique:users,name,' . $penghuni->user_id,
            'email'          => 'required|string|email|max:255|unique:users,email,' . $penghuni->user_id,
            'no_hp'          => 'required|string|max:20',
            'kamar_id'       => 'nullable|exists:kamars,id',
            'tanggal_masuk'  => 'required|date',
            'tanggal_keluar' => 'nullable|date',
            'status'         => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($validated, $penghuni) {
            $kamarLamaId = $penghuni->kamar_id;
            $kamarBaruId = $validated['kamar_id'] ?? null;

            $penghuni->user->update([
                'name'  => $validated['name'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
            ]);

            $penghuni->update([
                'kamar_id'       => $validated['status'] === 'nonaktif' ? null : $kamarBaruId,
                'tanggal_masuk'  => $validated['tanggal_masuk'],
                'tanggal_keluar' => $validated['tanggal_keluar'] ?? ($validated['status'] === 'nonaktif' ? now()->toDateString() : null),
                'status'         => $validated['status'],
            ]);

            // Jika pindah kamar atau dinonaktifkan, kosongkan kamar lama jika tidak ada penghuni aktif lain
            if ($kamarLamaId && ($kamarLamaId != $kamarBaruId || $validated['status'] === 'nonaktif')) {
                $masihAda = Penghuni::where('kamar_id', $kamarLamaId)->where('status', 'aktif')->exists();
                if (!$masihAda) {
                    Kamar::where('id', $kamarLamaId)->update(['status' => 'kosong']);
                }
            }

            // Jika menempati kamar baru dan status aktif, ubah kamar baru jadi terisi
            if ($kamarBaruId && $validated['status'] === 'aktif') {
                Kamar::where('id', $kamarBaruId)->update(['status' => 'terisi']);
            }
        });

        return redirect()->route('admin.penghunis.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    // 6. Hapus Data Penghuni & Bebaskan Kamarnya
    public function destroy(Penghuni $penghuni)
    {
        DB::transaction(function () use ($penghuni) {
            $kamarId = $penghuni->kamar_id;
            $user = $penghuni->user;

            $penghuni->delete();
            if ($user) {
                $user->delete();
            }

            if ($kamarId) {
                $masihAda = Penghuni::where('kamar_id', $kamarId)->where('status', 'aktif')->exists();
                if (!$masihAda) {
                    Kamar::where('id', $kamarId)->update(['status' => 'kosong']);
                }
            }
        });

        return redirect()->route('admin.penghunis.index')->with('success', 'Data penghuni dan akun berhasil dihapus.');
    }

    // --- Bagian Profil Penghuni (Yang Sudah Dibuat Sebelumnya) ---
    public function profil()
    {
        $user = auth()->user();
        $penghuni = $user->penghuni()->with('kamar')->first();

        return view('penghuni.profil', compact('user', 'penghuni'));
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255|unique:users,name,' . $user->id,
            'email'    => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'no_hp'    => 'required|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $dataUpdate = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataUpdate);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
    public function konfirmasi(Request $request, Penghuni $penghuni)
    {
        $aksi = $request->input('aksi', 'terima');

        if ($aksi === 'terima') {
            $penghuni->update(['status' => 'aktif']);
            if ($penghuni->kamar_id) {
                Kamar::where('id', $penghuni->kamar_id)->update(['status' => 'terisi']);
            }
            return back()->with('success', "Pendaftaran {$penghuni->user->name} dikonfirmasi! Status aktif & kamar terisi.");
        }

        $penghuni->update(['status' => 'nonaktif', 'kamar_id' => null]);
        return back()->with('success', "Pengajuan booking {$penghuni->user->name} ditolak.");
    }

    public function bookingKamar(Request $request)
    {
        $penghuni = auth()->user()->penghuni;
        $validated = $request->validate([
            'kamar_id'      => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date',
        ]);

        $penghuni->update([
            'kamar_id'      => $validated['kamar_id'],
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'status'        => 'pending',
        ]);

        return back()->with('success', 'Permintaan booking kamar berhasil dikirim! Menunggu konfirmasi Admin.');
    }
}
