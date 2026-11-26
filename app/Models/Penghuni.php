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
}
