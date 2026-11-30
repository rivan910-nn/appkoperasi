<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Angsuran;
use App\Models\Anggota;


class Pinjaman extends Model
{
    protected $table = 'pinjaman';

    // Kolom yang boleh diisi
    protected $fillable = [
        'anggota_id',
        'jumlah_pengajuan',
        'jumlah_disetujui',
        'bunga_persen',
        'tenor_bulan',
        'tujuan',
        'status',
        'approved_by',
        'approved_at',
        'catatan_persetujuan',
        'disbursed_at',
        'lunas_at',
    ];

    // Mengatur tipe data
    protected function casts(): array
    {
        return [
            'jumlah_pengajuan' => 'decimal:2',
            'jumlah_disetujui' => 'decimal:2',
            'bunga_persen' => 'decimal:2',
            'approved_at' => 'datetime',
            'disbursed_at' => 'datetime',
            'lunas_at' => 'datetime',
        ];
    }

    // Relasi dengan anggota
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    // Relasi dengan pengurus
    public function pengurus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Relasi Pinjaman dengan Angsuran
    public function angsuran(): HasMany
    {
        return $this->hasMany(Angsuran::class, 'pinjaman_id');
    }
}
