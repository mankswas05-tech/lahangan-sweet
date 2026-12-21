<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_admin', 'id_admin');
    }

    public function reservasies(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_admin', 'id_admin');
    }

    public function kontenBeranda(): HasMany
    {
        return $this->hasMany(KontenBeranda::class, 'id_admin', 'id_admin');
    }
}
