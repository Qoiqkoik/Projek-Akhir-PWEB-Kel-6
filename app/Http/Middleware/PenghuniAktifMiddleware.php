<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PenghuniAktifMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $penghuni = $request->user()->penghuni;

        if ($penghuni && $penghuni->status === 'aktif') {
            return $next($request);
        }

        if ($penghuni && $penghuni->status === 'pending') {
            $pesan = 'Fitur ini baru bisa digunakan setelah pendaftaran Anda dikonfirmasi admin.';
        } else {
            $pesan = 'Akun penghuni Anda nonaktif, sehingga tidak dapat mengakses fitur ini.';
        }

        return redirect()->route('penghuni.dashboard')->with('error', $pesan);
    }
}