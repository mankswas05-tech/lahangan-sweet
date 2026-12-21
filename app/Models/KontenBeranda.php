<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KontenBeranda extends Model
{
    protected $table = 'konten_beranda';

    protected $primaryKey = 'id_konten';

    public const CREATED_AT = null;

    public const UPDATED_AT = 'updated_at';

    /** Stable key shared by the homepage seeder, controller, and Blade sections. */
    protected $fillable = [
        'section_key',
        'id_admin',
        'judul',
        'isi_konten',
        'gambar',
        'status_tampil',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
