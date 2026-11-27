<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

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

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'role' => 'penghuni',
                'password' => Hash::make($validated['password']),
            ]);

            Penghuni::create([
                'user_id' => $user->id,
                'kamar_id' => null,
                'tanggal_masuk' => now()->toDateString(),
                'status' => 'aktif',
            ]);

            Auth::login($user);
        });

    return redirect()->route('penghuni.dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di FauzanKos.');
    }

        public function logout(Request $request)
        {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        public function registerBooking(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255|unique:users,name',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'no_hp'         => 'required|string|max:20',
            'password'      => 'required|string|min:6|confirmed',
            'kamar_id'      => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $user = \App\Models\User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'no_hp'    => $validated['no_hp'],
                'role'     => 'penghuni',
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            ]);

            \App\Models\Penghuni::create([
                'user_id'       => $user->id,
                'kamar_id'      => $validated['kamar_id'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status'        => 'pending',
            ]);
        });

        return redirect()->route('login')->with('success', 'Booking kamar berhasil diajukan! Silakan login dan tunggu konfirmasi dari Admin.');
    }
}
