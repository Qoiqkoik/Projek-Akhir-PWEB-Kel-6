<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $guarded = ['id'];

    // Penghuni ini milik akun User siapa? (FK: user_id)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Penghuni ini menempati Kamar mana? (FK: kamar_id)
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    // 1 Penghuni bisa punya banyak Pembayaran
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    // 1 Penghuni bisa mengajukan banyak Pengaduan
    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class);
    }

    // Teks status untuk ditampilkan: aktif / pending / nonaktif
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'aktif'   => 'Aktif',
            'pending' => 'Menunggu Konfirmasi',
            default   => 'Nonaktif',
        };
    }

    // Warna badge Bootstrap untuk status
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'aktif'   => 'bg-success',
            'pending' => 'bg-warning text-dark',
            default   => 'bg-secondary',
        };
    }

    // Daftar kamar yang benar-benar tersedia untuk dipesan:
    // status 'kosong' DAN belum dipegang penghuni berstatus pending/aktif.
    // Dipakai di homepage, dashboard penghuni, dan form admin agar konsisten.
    public static function kamarTersedia()
    {
        return Kamar::where('status', 'kosong')
            ->whereDoesntHave('penghunis', function ($q) {
                $q->whereIn('status', ['pending', 'aktif']);
            });
    }

    // Validasi satu kamar saat booking (aturannya sama dengan kamarTersedia).
    // $kecualiPenghuniId dipakai agar penghuni itu sendiri tidak dihitung.
    public static function kamarBisaDipesan(?Kamar $kamar, ?int $kecualiPenghuniId = null): bool
    {
        if (!$kamar || $kamar->status !== 'kosong') {
            return false;
        }

        $query = self::where('kamar_id', $kamar->id)
            ->whereIn('status', ['pending', 'aktif']);

        if ($kecualiPenghuniId) {
            $query->where('id', '!=', $kecualiPenghuniId);
        }

        return !$query->exists();
    }
}