<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $primaryKey = 'id_reservasi';

    public const UPDATED_AT = null;

    protected $fillable = [
        'id_pengunjung',
        'id_camping',
        'id_admin',
        'kode_reservasi',
        'tanggal_checkin',
        'tanggal_checkout',
        'jenis_tenda',
        'opsi_pembayaran',
        'jumlah_tenda_sewa',
        'jumlah_pengunjung',
        'status_reservasi',
        'alasan_pembatalan',
        'total_biaya',
    ];

    protected $casts = [
        'tanggal_checkin' => 'date',
        'tanggal_checkout' => 'date',
        'jumlah_tenda_sewa' => 'integer',
        'jumlah_pengunjung' => 'integer',
        'total_biaya' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function pengunjung(): BelongsTo
    {
        return $this->belongsTo(Pengunjung::class, 'id_pengunjung', 'id_pengunjung');
    }

    /** A reservation selects one camping package; a package can have many reservations. */
    public function camping(): BelongsTo
    {
        return $this->belongsTo(Camping::class, 'id_camping', 'id_camping');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_reservasi', 'id_reservasi');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function getJumlahDpAttribute(): float
    {
        return round((float) $this->total_biaya * 0.5, 2);
    }

    public function getJumlahTagihanAwalAttribute(): float
    {
        return $this->opsi_pembayaran === 'full'
            ? (float) $this->total_biaya
            : $this->jumlah_dp;
    }

    public function getLabelPembayaranAwalAttribute(): string
    {
        return $this->opsi_pembayaran === 'full' ? 'Bayar full' : 'DP 50%';
    }

    public function getKodeBookingAttribute(): string
    {
        return $this->kode_reservasi
            ?? 'LS-'.str_pad((string) $this->getKey(), 6, '0', STR_PAD_LEFT);
    }
}
