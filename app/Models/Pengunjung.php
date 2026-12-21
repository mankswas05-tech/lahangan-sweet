<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengunjung extends Model
{
    protected $table = 'pengunjung';

    protected $primaryKey = 'id_pengunjung';

    protected $fillable = [
        'nama',
        'email',
        'no_telepon',
    ];

    public function reservasies(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_pengunjung', 'id_pengunjung');
    }

    public function latestReservasi(): HasOne
    {
        return $this->hasOne(Reservasi::class, 'id_pengunjung', 'id_pengunjung')
            ->latestOfMany('id_reservasi');
    }

    public function latestKunjungan(): HasOne
    {
        return $this->hasOne(Reservasi::class, 'id_pengunjung', 'id_pengunjung')
            ->where('status_reservasi', '!=', 'Dibatalkan')
            ->whereDate('tanggal_checkin', '<=', today()->toDateString())
            ->latestOfMany('id_reservasi');
    }
}
