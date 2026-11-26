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
    // ... method CRUD penghuni untuk Admin ...

    // 1. Tampilkan Halaman Profil Penghuni
    public function profil()
    {
        $user = auth()->user();
        $penghuni = $user->penghuni()->with('kamar')->first();

        return view('penghuni.profil', compact('user', 'penghuni'));
    }

    // 2. Simpan Perubahan Data Profil & Password (Opsional)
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

        // Password hanya diubah jika penghuni mengisi kolom password baru
        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataUpdate);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
