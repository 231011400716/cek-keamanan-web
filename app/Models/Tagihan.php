<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $fillable = [
        'kode_tagihan',
        'penghuni_id',
        'kamar_id',
        'periode_bulan',
        'jatuh_tempo',
        'nominal_sewa',
        'nominal_denda',
        'total_bayar',
        'status',
        'bukti_bayar',
        'tanggal_bayar',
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