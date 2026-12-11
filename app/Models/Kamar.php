<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'harga_bulanan',
        'fasilitas',
        'status',
    ];

    public function penghuniAktif()
    {
        return $this->hasOne(Penghuni::class)->where('status_huni', 'aktif');
    }

    public function tagihans()
    {
        return $this->hasMany(Tagihan::class);
    }

    public function keluhans()
    {
        return $this->hasMany(Keluhan::class);
    }
}