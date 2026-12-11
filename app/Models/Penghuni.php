<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $fillable = [
        'user_id',
        'kamar_id',
        'nik',
        'kontak_darurat',
        'tanggal_masuk',
        'tanggal_jatuh_tempo',
        'aktif_sampai',
        'uang_deposit',
        'status_huni',
        'tanggal_checkout',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function tagihans()
    {
        return $this->hasMany(Tagihan::class)->latest();
    }

    public function keluhans()
    {
        return $this->hasMany(Keluhan::class)->latest();
    }
}