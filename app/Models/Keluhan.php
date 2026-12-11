<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
    protected $fillable = [
        'penghuni_id',
        'kamar_id',
        'judul',
        'deskripsi',
        'prioritas',
        'foto_keluhan',
        'status',
        'biaya_perbaikan',
        'catatan_pemilik',
    ];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}