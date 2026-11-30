<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Pinjaman;

class Angsuran extends Model
{
    protected $table = 'angsuran';

    protected $fillable = [
        'pinjaman_id',
        'angsuran_ke',
        'jatuh_tempo',
        'pokok',
        'bunga',
        'total_tagihan',
        'total_dibayar',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'jatuh_tempo' => 'date',
        'paid_at' => 'datetime',
        'pokok' => 'decimal:2',
        'bunga' => 'decimal:2',
        'total_tagihan' => 'decimal:2',
        'total_dibayar' => 'decimal:2',
    ];

    // Relasi ke Pinjaman
    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class, 'pinjaman_id');
    }

    // Relasi ke PembayaranAngsuran
    public function pembayarans(): HasMany
    {
        return $this->hasMany(
            PembayaranAngsuran::class,
            'angsuran_id'
        );
    }

    // Menghitung sisa tagihan
    public function getSisaTagihanAttribute(): float
    {
        return max(
            0,
            (float) $this->total_tagihan -
            (float) $this->total_dibayar
        );
    }
}