<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PenghuniController extends Controller
{
    // Helper: kosongkan kamar jika sudah tidak ada penghuni aktif di dalamnya
    private function bebaskanKamar(?int $kamarId): void
    {
        if (!$kamarId) {
            return;
        }

        $masihAda = Penghuni::where('kamar_id', $kamarId)->where('status', 'aktif')->exists();

        if (!$masihAda) {
            // Hanya kamar berstatus 'terisi' yang dikembalikan ke 'kosong' (kamar 'perbaikan' tidak diubah)
            Kamar::where('id', $kamarId)->where('status', 'terisi')->update(['status' => 'kosong']);
        }
    }

    // Helper: buat tagihan otomatis bulan pertama jika belum ada
    private function buatTagihanOtomatis(Penghuni $penghuni, Kamar $kamar): void
    {
        $tanggalMasuk = $penghuni->tanggal_masuk ? Carbon::parse($penghuni->tanggal_masuk) : now();

        $sudahAda = Pembayaran::where('penghuni_id', $penghuni->id)
            ->where('periode_bulan', $tanggalMasuk->month)
            ->where('periode_tahun', $tanggalMasuk->year)
            ->exists();

        if (!$sudahAda) {
            Pembayaran::create([
                'penghuni_id'   => $penghuni->id,
                'periode_bulan' => $tanggalMasuk->month,
                'periode_tahun' => $tanggalMasuk->year,
                'jumlah'        => $kamar->harga_per_bulan,
                'jatuh_tempo'   => $tanggalMasuk->copy()->addDays(3)->toDateString(),
                'status'        => 'belum_bayar',
                'keterangan'    => 'Tagihan otomatis sewa bulan pertama',
            ]);
        }
    }

    // 1. Daftar Semua Penghuni + Filter Status + Urutan Prioritas (Admin)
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

        $penghunis = $query
            ->orderByRaw("FIELD(status, 'pending', 'aktif', 'nonaktif')")
            ->latest()
            ->get();

        return view('admin.penghunis.index', compact('penghunis'));
    }

    // 2. Form Tambah Penghuni Baru oleh Admin
    public function create()
    {
        $kamars = Penghuni::kamarTersedia()->orderBy('nomor_kamar')->get();
        return view('admin.penghunis.create', compact('kamars'));
    }

    // 3. Simpan Data Penghuni Baru + Otomatis Ubah Status Kamar Jadi Terisi + Tagihan Pertama
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'no_hp'         => 'required|string|max:20',
            'password'      => 'required|string|min:6',
            'kamar_id'      => 'nullable|exists:kamars,id',
            'tanggal_masuk' => 'required|date',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($validated) {
            // Penghuni nonaktif tidak boleh memegang kamar
            $kamarId = $validated['status'] === 'aktif' ? ($validated['kamar_id'] ?? null) : null;
            $kamar = null;

            if ($kamarId) {
                $kamar = Kamar::lockForUpdate()->find($kamarId);

                if (!Penghuni::kamarBisaDipesan($kamar)) {
                    throw ValidationException::withMessages([
                        'kamar_id' => 'Kamar tidak tersedia. Pilih kamar berstatus kosong yang belum dipesan.',
                    ]);
                }
            }

            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'no_hp'    => $validated['no_hp'],
                'role'     => 'penghuni',
                'password' => Hash::make($validated['password']),
            ]);

            $penghuni = Penghuni::create([
                'user_id'       => $user->id,
                'kamar_id'      => $kamarId,
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status'        => $validated['status'],
            ]);

            if ($kamar) {
                $kamar->update(['status' => 'terisi']);
                $this->buatTagihanOtomatis($penghuni, $kamar);
            }
        });

        return redirect()->route('admin.penghunis.index')->with('success', 'Data penghuni baru berhasil ditambahkan & tagihan pertama dibuat.');
    }

    // 4. Form Edit & Penempatan Kamar Penghuni
    public function edit(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kamar']);

        // Tampilkan kamar yang tersedia ATAU kamar yang sedang dipegang penghuni ini
        $kamars = Penghuni::kamarTersedia()
            ->orWhere('id', $penghuni->kamar_id)
            ->orderBy('nomor_kamar')
            ->get();

        return view('admin.penghunis.edit', compact('penghuni', 'kamars'));
    }

    // 5. Update Data Penghuni + Sinkronisasi Status Kamar Lama & Baru
    public function update(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:users,email,' . $penghuni->user_id,
            'no_hp'          => 'required|string|max:20',
            'kamar_id'       => 'nullable|exists:kamars,id',
            'tanggal_masuk'  => 'required|date',
            'tanggal_keluar' => 'nullable|date',
            'status'         => 'required|in:pending,aktif,nonaktif',
        ]);

        DB::transaction(function () use ($validated, $penghuni) {
            $kamarLamaId = $penghuni->kamar_id;
            $status = $validated['status'];

            $kamarBaruId = $status === 'nonaktif'
                ? null
                : ($validated['kamar_id'] ?? null);

            $idsKamar = collect([$kamarLamaId, $kamarBaruId])
                ->filter()
                ->unique()
                ->sort()
                ->values();

            $kamars = Kamar::whereIn('id', $idsKamar)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $kamarBaru = $kamarBaruId
                ? $kamars->get($kamarBaruId)
                : null;

            if ($kamarBaruId) {
                if (!$kamarBaru || $kamarBaru->status === 'perbaikan') {
                    throw ValidationException::withMessages([
                        'kamar_id' => 'Kamar sedang dalam perbaikan dan tidak bisa digunakan.',
                    ]);
                }

                $adaPenghuniLain = Penghuni::where('kamar_id', $kamarBaruId)
                    ->whereIn('status', ['pending', 'aktif'])
                    ->where('id', '!=', $penghuni->id)
                    ->exists();

                if ($adaPenghuniLain) {
                    throw ValidationException::withMessages([
                        'kamar_id' => 'Kamar sudah dipesan atau ditempati penghuni lain.',
                    ]);
                }

                $masihMenempatiKamarAktif =
                    $kamarBaruId == $kamarLamaId &&
                    $penghuni->status === 'aktif' &&
                    $kamarBaru->status === 'terisi';

                if (!$masihMenempatiKamarAktif &&
                    !Penghuni::kamarBisaDipesan($kamarBaru, $penghuni->id)) {
                    throw ValidationException::withMessages([
                        'kamar_id' => 'Kamar tidak tersedia. Pilih kamar kosong yang belum dipesan.',
                    ]);
                }
            }

            $penghuni->user->update([
                'name'  => $validated['name'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
            ]);

            $penghuni->update([
                'kamar_id'       => $kamarBaruId,
                'tanggal_masuk'  => $validated['tanggal_masuk'],
                'tanggal_keluar' => $validated['tanggal_keluar']
                    ?? ($status === 'nonaktif' ? now()->toDateString() : null),
                'status'         => $status,
            ]);

            if ($kamarLamaId &&
                ($kamarLamaId != $kamarBaruId || $status !== 'aktif')) {
                $this->bebaskanKamar($kamarLamaId);
            }

            if ($kamarBaruId && $status === 'aktif') {
                $kamarBaru->update([
                    'status' => 'terisi',
                ]);
                $this->buatTagihanOtomatis($penghuni, $kamarBaru);
            }
        });

        return redirect()->route('admin.penghunis.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    // 6. Nonaktifkan Penghuni + Kosongkan Kembali Kamar yang Ditempati
    public function destroy(Penghuni $penghuni)
    {
        DB::transaction(function () use ($penghuni) {
            $kamarLamaId = $penghuni->kamar_id;

            $penghuni->update([
                'status'         => 'nonaktif',
                'kamar_id'       => null,
                'tanggal_keluar' => $penghuni->tanggal_keluar ?? now()->toDateString(),
            ]);

            if ($kamarLamaId) {
                $this->bebaskanKamar($kamarLamaId);
            }
        });

        return redirect()->route('admin.penghunis.index')
            ->with('success', "Penghuni {$penghuni->user->name} berhasil dinonaktifkan dan kamar dikosongkan kembali.");
    }

    // --- Bagian Profil Penghuni ---
    public function profil(Request $request)
    {
        $user = $request->user();
        $penghuni = $user->penghuni()->with('kamar')->first();

        return view('penghuni.profil', compact('user', 'penghuni'));
    }

    public function updateProfil(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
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

    // 7. Admin menerima / menolak pendaftaran yang berstatus pending
    public function konfirmasi(Request $request, Penghuni $penghuni)
    {
        $request->validate([
            'aksi' => 'required|in:terima,tolak',
        ]);

        if ($penghuni->status !== 'pending') {
            return back()->with('error', 'Hanya pendaftaran berstatus Menunggu Konfirmasi yang bisa diproses.');
        }

        $nama = $penghuni->user->name;

        // Tolak: penghuni nonaktif, kamar tetap kosong (status kamar tidak diubah)
        if ($request->aksi === 'tolak') {
            $penghuni->update(['status' => 'nonaktif', 'kamar_id' => null]);

            return back()->with('success', "Pengajuan booking {$nama} ditolak.");
        }

        // Terima: penghuni harus sudah memilih kamar
        if (!$penghuni->kamar_id) {
            return back()->with('error', "{$nama} belum memilih kamar. Atur kamar lewat tombol Edit terlebih dahulu.");
        }

        $berhasil = DB::transaction(function () use ($penghuni) {
            $kamar = Kamar::lockForUpdate()->find($penghuni->kamar_id);

            if (!Penghuni::kamarBisaDipesan($kamar, $penghuni->id)) {
                return false;
            }

            $penghuni->update(['status' => 'aktif']);
            $kamar->update(['status' => 'terisi']);
            $this->buatTagihanOtomatis($penghuni, $kamar);

            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Kamar yang dipilih sudah tidak kosong. Atur ulang kamar lewat tombol Edit.');
        }

        return back()->with('success', "Pendaftaran {$nama} dikonfirmasi! Status aktif, kamar terisi, & tagihan pertama otomatis dibuat.");
    }

    // 8. Penghuni (pending, belum punya kamar) memilih kamar
    public function bookingKamar(Request $request)
    {
        $penghuni = $request->user()->penghuni;

        if (!$penghuni || $penghuni->status !== 'pending') {
            return back()->with('error', 'Booking kamar hanya bisa diajukan oleh penghuni berstatus Menunggu Konfirmasi.');
        }

        if ($penghuni->kamar_id) {
            return back()->with('error', 'Anda sudah mengajukan booking kamar. Silakan tunggu konfirmasi admin.');
        }

        $validated = $request->validate([
            'kamar_id'      => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date|after_or_equal:today',
        ]);

        $berhasil = DB::transaction(function () use ($validated, $penghuni) {
            // Kunci baris kamar supaya tidak dipesan dua orang bersamaan
            $kamar = Kamar::lockForUpdate()->find($validated['kamar_id']);

            if (!Penghuni::kamarBisaDipesan($kamar)) {
                return false;
            }

            $penghuni->update([
                'kamar_id'      => $kamar->id,
                'tanggal_masuk' => $validated['tanggal_masuk'],
            ]);

            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Kamar tidak tersedia. Hanya kamar berstatus kosong yang belum dipesan yang bisa dipilih.');
        }

        return back()->with('success', 'Permintaan booking kamar berhasil dikirim! Menunggu konfirmasi Admin.');
    }
}
