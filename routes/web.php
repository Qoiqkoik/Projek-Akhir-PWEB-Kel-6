<?php

use App\Http\Controllers\{AuthController, DashboardController, KamarController, PenghuniController, PembayaranController, PengaduanController, LaporanController};
use Illuminate\Support\Facades\Route;

Route::get('/', [KamarController::class, 'homepage'])->name('home');
Route::post('/booking', [AuthController::class, 'registerBooking'])->name('booking.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');

// Route Khusus ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('kamars', KamarController::class);
    Route::get('laporan/kamar', [KamarController::class, 'laporan'])->name('kamars.laporan');
    Route::resource('penghunis', PenghuniController::class);
    Route::resource('pembayarans', PembayaranController::class);
    Route::patch('pembayarans/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayarans.verifikasi');
    Route::get('pembayarans/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansi'])->name('pembayarans.kwitansi');
    Route::get('pengaduans', [PengaduanController::class, 'indexAdmin'])->name('pengaduans.index');
    Route::patch('pengaduans/{pengaduan}', [PengaduanController::class, 'updateAdmin'])->name('pengaduans.update');
    Route::delete('pengaduans/{pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduans.destroy');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::patch('penghunis/{penghuni}/konfirmasi', [PenghuniController::class, 'konfirmasi'])->name('penghunis.konfirmasi');
    Route::get('laporan/pembayaran', [PembayaranController::class, 'laporan'])->name('pembayarans.laporan');
    Route::get('laporan/pengaduan', [PengaduanController::class, 'laporan'])->name('pengaduans.laporan');
});

// Route Khusus PENGHUNI
Route::middleware(['auth', 'role:penghuni'])->prefix('penghuni')->name('penghuni.')->group(function () {
    // Bisa diakses penghuni pending, aktif, maupun nonaktif
    Route::get('/dashboard', [DashboardController::class, 'penghuni'])->name('dashboard');
    Route::get('/profil', [PenghuniController::class, 'profil'])->name('profil');
    Route::put('/profil', [PenghuniController::class, 'updateProfil'])->name('profil.update');
    Route::post('/booking-kamar', [PenghuniController::class, 'bookingKamar'])->name('booking.kamar');

    // Fitur khusus penghuni AKTIF
    Route::middleware('penghuni.aktif')->group(function () {
        Route::get('/kamar', [KamarController::class, 'infoPenghuni'])->name('kamar');
        Route::get('/tagihan', [PembayaranController::class, 'tagihanPenghuni'])->name('tagihan');
        Route::post('/tagihan/{pembayaran}/bayar', [PembayaranController::class, 'uploadBukti'])->name('tagihan.bayar');
        Route::get('/tagihan/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansi'])->name('tagihan.kwitansi');
        Route::get('/pengaduan', [PengaduanController::class, 'indexPenghuni'])->name('pengaduan');
        Route::post('/pengaduan', [PengaduanController::class, 'storePenghuni'])->name('pengaduan.store');
    });
});
