<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $fillable = [
        'nama_kos',
        'grace_period_hari',
        'denda_per_hari',
        'info_rekening',
    ];
}