<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camping extends Model
{
    public const RENTAL_TENT_CAPACITY = 2;

    protected $table = 'camping';

    protected $primaryKey = 'id_camping';

    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'tarif',
        'tarif_sewa_tenda',
        'kapasitas_tenda',
        'status',
    ];

    protected $casts = [
        'tarif' => 'decimal:2',
        'tarif_sewa_tenda' => 'decimal:2',
        'kapasitas_tenda' => 'integer',
    ];

    public function reservasies(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_camping', 'id_camping');
    }
}
