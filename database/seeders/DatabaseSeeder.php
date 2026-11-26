<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $admin = \App\Models\User::create([
        'name' => 'Admin FauzanKos',
        'email' => 'admin@fauzankos.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
        'no_hp' => '081234567890',
    ]);

    $userFirdhan = \App\Models\User::create([
        'name' => 'Firdhan Andhika',
        'email' => 'firdhan@fauzankos.com',
        'password' => bcrypt('password'),
        'role' => 'penghuni',
        'no_hp' => '089876543210',
    ]);

    $kamarA01 = \App\Models\Kamar::create([
        'nomor_kamar' => 'A-01',
        'tipe' => 'VIP AC',
        'harga_per_bulan' => 850000,
        'kapasitas' => 1,
        'fasilitas' => 'AC, Kasur Springbed, Lemari, Meja Belajar, Kamar Mandi Dalam, Wi-Fi',
        'status' => 'terisi',
    ]);

    $penghuni = \App\Models\Penghuni::create([
    'user_id' => $userFirdhan->id,
    'kamar_id' => $kamarA01->id,
    'tanggal_masuk' => '2026-10-29',
    'status' => 'aktif',
    ]);

    \App\Models\Pembayaran::create([
        'penghuni_id' => $penghuni->id,
        'periode_bulan' => 11,
        'periode_tahun' => 2026,
        'jumlah' => 850000,
        'jatuh_tempo' => '2026-11-29',
        'status' => 'belum_bayar',
    ]);

    \App\Models\Pengaduan::create([
        'penghuni_id' => $penghuni->id,
        'kamar_id' => $kamarA01->id,
        'judul' => 'Kran Air Kamar Mandi Bocor',
        'kategori' => 'air',
        'deskripsi' => 'Kran air di wastafel kamar mandi terus menetes meskipun sudah ditutup rapat.',
        'status' => 'diajukan',
    ]);
}
}
