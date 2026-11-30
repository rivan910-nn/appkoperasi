<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\FonnteService;
use Illuminate\Support\Facades\Log;

class SimpananController extends Controller
{
    
public function index()
{
    $simpanan = Simpanan::with('anggota')
        ->latest()
        ->get();

    $totalSimpanan = Simpanan::where('status', 'disetujui')
        ->sum('nominal');

    $totalTransaksi = Simpanan::count();

    $totalMenunggu = Simpanan::where('status', 'menunggu')
        ->count();

    return view('simpanan.index', compact(
        'simpanan',
        'totalSimpanan',
        'totalTransaksi',
        'totalMenunggu'
    ));
}


    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();

        return view('simpanan.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => [
                'required',
                'exists:anggota,id',
            ],
            'jenis' => [
                'required',
                Rule::in(['pokok', 'wajib', 'sukarela']),
            ],
            'nominal' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999999.99',
            ],
            'tanggal_transaksi' => [
                'required',
                'date',
            ],
            'status' => [
                'required',
                Rule::in(['menunggu', 'disetujui', 'ditolak']),
            ],
        ]);

        $validated['created_by'] = auth()->id();

        Simpanan::create($validated);

        return redirect()
            ->route('simpanan.index')
            ->with('success', 'Data simpanan berhasil ditambahkan.');
    }

    public function show(Simpanan $simpanan)
    {
        $simpanan->load(['anggota', 'pembuat']);

        return view('simpanan.show', compact('simpanan'));
    }

    public function edit(Simpanan $simpanan)
    {
        $anggotas = Anggota::orderBy('nama')->get();

        return view('simpanan.edit', compact(
            'simpanan',
            'anggotas'
        ));
    }

    public function update(Request $request, Simpanan $simpanan)
{
    $validated = $request->validate([
        'anggota_id' => [
            'required',
            'exists:anggota,id',
        ],
        'jenis' => [
            'required',
            Rule::in(['pokok', 'wajib', 'sukarela']),
        ],
        'nominal' => [
            'required',
            'numeric',
            'min:0.01',
            'max:9999999999999.99',
        ],
        'tanggal_transaksi' => [
            'required',
            'date',
        ],
        'status' => [
            'required',
            Rule::in(['menunggu', 'disetujui', 'ditolak']),
        ],
    ]);

    // Periksa apakah status berubah menjadi disetujui
    $statusSebelumnya = $simpanan->status;

    $simpanan->update($validated);

    if (
        $statusSebelumnya !== 'disetujui' &&
        $simpanan->status === 'disetujui'
    ) {
        $simpanan->loadMissing('anggota');

        $nama = $simpanan->anggota->nama ?? 'Anggota';
        $nomor = $simpanan->anggota->no_hp ?? null;

        if ($nomor) {
            $pesan = "Halo {$nama},

Informasi dari KoperasiKu.

Simpanan Anda telah DISETUJUI.

Jenis Simpanan: {$simpanan->jenis}
Nominal: Rp " . number_format($simpanan->nominal, 0, ',', '.') . "

Terima kasih telah menggunakan layanan KoperasiKu.";

            try {
                app(FonnteService::class)->kirimPesan(
                    $nomor,
                    $pesan
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error(
                    'Gagal mengirim notifikasi Fonnte: ' . $e->getMessage()
                );
            }
        }
    }

    return redirect()
        ->route('simpanan.index')
        ->with('success', 'Data simpanan berhasil diperbarui.');
}

    public function destroy(Simpanan $simpanan)
    {
        $simpanan->delete();

        return redirect()
            ->route('simpanan.index')
            ->with('success', 'Data simpanan berhasil dihapus.');
    }

    
}
