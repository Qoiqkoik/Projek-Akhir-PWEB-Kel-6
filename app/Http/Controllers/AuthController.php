<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Penghuni pending / nonaktif tetap masuk ke dashboard untuk melihat status.
            // Pembatasan fitur dilakukan oleh middleware 'penghuni.aktif'.
            return redirect()->route('penghuni.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // Registrasi biasa (tanpa memilih kamar) -> status pending
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp'    => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'no_hp'    => $validated['no_hp'],
                'role'     => 'penghuni',
                'password' => Hash::make($validated['password']),
            ]);

            Penghuni::create([
                'user_id'       => $user->id,
                'kamar_id'      => null,
                'tanggal_masuk' => now()->toDateString(),
                'status'        => 'pending',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Pendaftaran berhasil! Silakan pilih kamar untuk diajukan ke admin.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Registrasi + booking kamar dari homepage -> khusus pengunjung yang belum login
    public function registerBooking(Request $request)
    {
        // Pengguna yang sudah login tidak boleh memakai form ini
        if ($request->user()) {
            $tujuan = $request->user()->role === 'admin' ? 'admin.dashboard' : 'penghuni.dashboard';

            return redirect()->route($tujuan)
                ->with('error', 'Anda sudah login. Booking kamar dilakukan melalui dashboard penghuni.');
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'no_hp'         => 'required|string|max:20',
            'password'      => 'required|string|min:6|confirmed',
            'kamar_id'      => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($validated) {
            // Kunci baris kamar supaya dua orang tidak bisa memesan kamar yang sama bersamaan
            $kamar = Kamar::lockForUpdate()->find($validated['kamar_id']);

            if (!Penghuni::kamarBisaDipesan($kamar)) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Kamar tidak tersedia. Hanya kamar berstatus kosong yang belum dipesan yang bisa dipilih.',
                ]);
            }

            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'no_hp'    => $validated['no_hp'],
                'role'     => 'penghuni',
                'password' => Hash::make($validated['password']),
            ]);

            Penghuni::create([
                'user_id'       => $user->id,
                'kamar_id'      => $kamar->id,
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status'        => 'pending',
            ]);
        });

        return redirect()->route('login')
            ->with('success', 'Booking kamar berhasil diajukan! Silakan login dan tunggu konfirmasi dari Admin.');
    }
}