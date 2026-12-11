<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'no_wa',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function penghuni()
    {
        return $this->hasOne(Penghuni::class)->where('status_huni', 'aktif');
    }

    public function riwayatPenghuni()
    {
        return $this->hasMany(Penghuni::class);
    }
}