<?php

namespace App\Services;

use App\Models\Pinjaman;
use App\Models\Angsuran;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AngsuranService
{
    public function generate(Pinjaman $pinjaman): void
    {
        DB::transaction(function () use ($pinjaman) {

            $data = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pinjaman harus disetujui
            if ($data->status !== 'disetujui') {
                throw ValidationException::withMessages([
                    'status' => 'Pinjaman harus disetujui sebelum pencairan.',
                ]);
            }

            // Memeriksa jumlah pinjaman
            if ($data->jumlah_disetujui <= 0) {
                throw ValidationException::withMessages([
                    'jumlah_disetujui' => 'Jumlah pinjaman tidak valid.',
                ]);
            }

            // Mencegah jadwal dibuat dua kali
            if ($data->angsuran()->exists()) {
                throw ValidationException::withMessages([
                    'angsuran' => 'Jadwal angsuran sudah pernah dibuat.',
                ]);
            }

            $jumlah = (int) round(
                (float) $data->jumlah_disetujui * 100
            );

            $tenor = (int) $data->tenor_bulan;

            $bungaTahunan = (float) $data->bunga_persen;

            // Menghitung bunga flat per bulan
            $bunga = (int) round(
                $jumlah * $bungaTahunan / 100 / 12
            );

            // Menghitung pokok setiap bulan
            $pokokDasar = intdiv($jumlah, $tenor);

            $sisaPokok = $jumlah;

            // Tanggal pencairan
            $tanggalAwal = now()->startOfDay();

            for ($i = 1; $i <= $tenor; $i++) {

                // Penyesuaian angsuran terakhir
                $pokok = $i === $tenor
                    ? $sisaPokok
                    : $pokokDasar;

                $sisaPokok -= $pokok;

                $total = $pokok + $bunga;

                // Jadwal pembayaran setiap bulan
                $jatuhTempo = $tanggalAwal
                    ->copy()
                    ->addMonthsNoOverflow($i);

                Angsuran::create([
                    'pinjaman_id' => $data->id,
                    'angsuran_ke' => $i,
                    'jatuh_tempo' => $jatuhTempo,
                    'pokok' => $pokok / 100,
                    'bunga' => $bunga / 100,
                    'total_tagihan' => $total / 100,
                    'total_dibayar' => 0,
                    'status' => 'belum_bayar',
                ]);
            }
        });
    }
}