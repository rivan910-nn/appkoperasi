<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FonnteService
{
    public function kirimPesan(string $nomor, string $pesan): array
    {
        $token = config('services.fonnte.token');

        if (!$token) {
            throw new RuntimeException('Token Fonnte kosong.');
        }

        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $token,
            ])
            ->timeout(30)
            ->post('https://api.fonnte.com/send', [
                'target' => $nomor,
                'message' => $pesan,
                'countryCode' => '62',
            ]);

        Log::info('Fonnte HTTP Response', [
            'http_status' => $response->status(),
            'response' => $response->json(),
        ]);

        $response->throw();

        $hasil = $response->json() ?? [];

        if (($hasil['status'] ?? false) !== true) {
            throw new RuntimeException(
                'Pengiriman Fonnte gagal: ' . json_encode($hasil)
            );
        }

        return $hasil;
    }
}
