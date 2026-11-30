<?php

namespace App\Services;

use App\Models\Pinjaman;
use App\Models\Angsuran;
use Illuminate\Support\Facades\Log;

class KoperasiWhatsAppService
{
    public function __construct(
        protected FonnteService $fonnte
    ) {}

    /**
     * Notifikasi status pinjaman.
     */
    public function notifikasiPinjaman(Pinjaman $pinjaman): void
    {
        try {
            $pinjaman->loadMissing('anggota');

            $anggota = $pinjaman->anggota;

            if (!$anggota || !$anggota->no_hp) {
                return;
            }

            $nama = $anggota->nama;
            $nominal = number_format(
                $pinjaman->jumlah_disetujui ?? $pinjaman->jumlah_pengajuan,
                0,
                ',',
                '.'
            );

            $status = strtolower($pinjaman->status);

            if ($status === 'disetujui') {
                $pesan = "Halo {$nama},

Informasi dari KoperasiKu.

Pengajuan pinjaman Anda telah DISETUJUI.

Jumlah pinjaman disetujui: Rp {$nominal}

Silakan hubungi pengurus koperasi untuk informasi selanjutnya.

Terima kasih.";
            } elseif ($status === 'ditolak') {
                $pesan = "Halo {$nama},

Informasi dari KoperasiKu.

Mohon maaf, pengajuan pinjaman Anda belum dapat disetujui.

Silakan hubungi pengurus koperasi untuk informasi lebih lanjut.

Terima kasih.";
            } elseif ($status === 'dicairkan') {
                $pesan = "Halo {$nama},

Informasi dari KoperasiKu.

Pinjaman Anda telah BERHASIL DICAIRKAN.

Jumlah pinjaman: Rp {$nominal}

Terima kasih telah menggunakan layanan KoperasiKu.";
            } else {
                return;
            }

            $this->fonnte->kirimPesan($anggota->no_hp, $pesan);

        } catch (\Throwable $e) {
            Log::error('Notifikasi pinjaman gagal dikirim', [
                'pinjaman_id' => $pinjaman->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Notifikasi pembayaran angsuran.
     */
    public function notifikasiAngsuran(Angsuran $angsuran): void
    {
        try {
            $angsuran->loadMissing('pinjaman.anggota');

            $anggota = $angsuran->pinjaman?->anggota;

            if (!$anggota || !$anggota->no_hp) {
                return;
            }

            $nama = $anggota->nama;
            $nomorAngsuran = $angsuran->angsuran_ke;

            $totalDibayar = number_format(
                $angsuran->total_dibayar,
                0,
                ',',
                '.'
            );

            $totalTagihan = number_format(
                $angsuran->total_tagihan,
                0,
                ',',
                '.'
            );

            $status = strtolower($angsuran->status);

            if ($status === 'lunas') {
                $pesan = "Halo {$nama},

Informasi dari KoperasiKu.

Angsuran ke-{$nomorAngsuran} Anda telah LUNAS.

Total pembayaran: Rp {$totalDibayar}
Total tagihan: Rp {$totalTagihan}

Terima kasih telah melakukan pembayaran.";
            } else {
                $pesan = "Halo {$nama},

Informasi dari KoperasiKu.

Pembayaran angsuran ke-{$nomorAngsuran} Anda berhasil dicatat.

Total dibayar: Rp {$totalDibayar}
Total tagihan: Rp {$totalTagihan}

Terima kasih.";
            }

            $this->fonnte->kirimPesan($anggota->no_hp, $pesan);

        } catch (\Throwable $e) {
            Log::error('Notifikasi angsuran gagal dikirim', [
                'angsuran_id' => $angsuran->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
