<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranAngsuran extends Model
{
    protected $table = 'pembayaran_angsurans';

    protected $fillable = [
        'angsuran_id',
        'kode_pembayaran',
        'tanggal_bayar',
        'jumlah_bayar',
        'pokok_dibayar',
        'bunga_dibayar',
        'dibayar_oleh',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'jumlah_bayar' => 'decimal:2',
            'pokok_dibayar' => 'decimal:2',
            'bunga_dibayar' => 'decimal:2',
        ];
    }

    public function angsuran()
    {
        return $this->belongsTo(Angsuran::class, 'angsuran_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'dibayar_oleh');
    }
    public function pembayaran()
    {
        return $this->hasMany(PembayaranAngsuran::class, 'angsuran_id');
    }

}

