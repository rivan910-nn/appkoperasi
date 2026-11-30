<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\PembayaranAngsuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Services\KoperasiWhatsAppService;

class AngsuranController extends Controller
{
    // Menampilkan daftar angsuran
    public function index(Request $request)
    {
        $query = Angsuran::with('pinjaman.anggota')
            ->latest('jatuh_tempo');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->whereHas('pinjaman.anggota', function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%");
            });
        }

        $angsurans = $query->paginate(10)->withQueryString();

        $totalTagihan = Angsuran::sum('total_tagihan');
        $totalDibayar = Angsuran::sum('total_dibayar');

        $belumBayar = Angsuran::where('status', 'belum_bayar')->count();
        $sebagian = Angsuran::where('status', 'sebagian')->count();
        $lunas = Angsuran::where('status', 'lunas')->count();

        $tunggakan = Angsuran::whereDate('jatuh_tempo', '<', today())
            ->whereIn('status', ['belum_bayar', 'sebagian'])
            ->count();

        return view('angsuran.index', compact(
            'angsurans',
            'totalTagihan',
            'totalDibayar',
            'belumBayar',
            'sebagian',
            'lunas',
            'tunggakan'
        ));
    }

    // Menampilkan detail angsuran
    public function show(Angsuran $angsuran)
    {
        $angsuran->load([
            'pinjaman.anggota',
            'pembayarans.petugas'
        ]);

        return view('angsuran.show', compact('angsuran'));
    }

    // Menyimpan pembayaran angsuran
        
    public function pay(
        Request $request,
        Angsuran $angsuran,
        KoperasiWhatsAppService $whatsapp
    ) {
        $validated = $request->validate([
            'jumlah_bayar' => 'required|numeric|min:0.01',
            'tanggal_bayar' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        // Data yang akan digunakan untuk notifikasi setelah transaksi selesai.
        $angsuranLunas = false;
        $pinjamanLunas = false;

        DB::transaction(function () use (
            $angsuran,
            $validated,
            &$angsuranLunas,
            &$pinjamanLunas
        ) {
            // Mengunci data angsuran agar tidak terjadi pembayaran bersamaan.
            $data = Angsuran::whereKey($angsuran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pinjaman = Pinjaman::whereKey($data->pinjaman_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pinjaman->status !== 'dicairkan') {
                throw ValidationException::withMessages([
                    'angsuran' => 'Pinjaman tidak dalam status dapat diangsur.',
                ]);
            }

            if ($data->status === 'lunas') {
                throw ValidationException::withMessages([
                    'angsuran' => 'Angsuran ini sudah lunas.',
                ]);
            }

            // Mengubah nominal ke satuan sen untuk perhitungan.
            $tagihan = (int) round(
                (float) $data->total_tagihan * 100
            );

            $sudahDibayar = (int) round(
                (float) $data->total_dibayar * 100
            );

            $pembayaran = (int) round(
                (float) $validated['jumlah_bayar'] * 100
            );

            $sisa = $tagihan - $sudahDibayar;

            // Memeriksa jumlah pembayaran.
            if ($pembayaran <= 0 || $pembayaran > $sisa) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' =>
                        'Jumlah pembayaran melebihi sisa tagihan.',
                ]);
            }

            // Menghitung total bunga angsuran.
            $bungaTagihan = (int) round(
                (float) $data->bunga * 100
            );

            // Menghitung bunga yang sudah dibayar sebelumnya.
            $bungaSudahDibayar = (int) round(
                (float) $data->pembayarans()->sum('bunga_dibayar') * 100
            );

            // Menghitung sisa bunga yang belum dibayar.
            $sisaBunga = max(
                0,
                $bungaTagihan - $bungaSudahDibayar
            );

            // Pembayaran diprioritaskan untuk bunga terlebih dahulu.
            $pembayaranBunga = min(
                $pembayaran,
                $sisaBunga
            );

            // Sisa pembayaran digunakan untuk membayar pokok.
            $pembayaranPokok = $pembayaran - $pembayaranBunga;

            // Menyimpan riwayat pembayaran.
            PembayaranAngsuran::create([
                'angsuran_id' => $data->id,
                'kode_pembayaran' => 'BYR-' . strtoupper(
                    (string) Str::uuid()
                ),
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'jumlah_bayar' => $pembayaran / 100,
                'pokok_dibayar' => $pembayaranPokok / 100,
                'bunga_dibayar' => $pembayaranBunga / 100,
                'dibayar_oleh' => auth()->id(),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Menghitung total pembayaran terbaru.
            $totalBaru = $sudahDibayar + $pembayaran;

            $lunas = $totalBaru >= $tagihan;

            // Memperbarui status angsuran.
            $data->update([
                'total_dibayar' => $totalBaru / 100,
                'status' => $lunas ? 'lunas' : 'sebagian',
                'paid_at' => $lunas ? now() : null,
            ]);

            $angsuranLunas = $lunas;

            // Memeriksa apakah seluruh angsuran sudah lunas.
            $sisaAngsuran = Angsuran::where(
                'pinjaman_id',
                $pinjaman->id
            )
                ->where('status', '!=', 'lunas')
                ->exists();

            // Jika semua angsuran lunas, status pinjaman ikut berubah.
            if (!$sisaAngsuran) {
                $pinjaman->update([
                    'status' => 'lunas',
                    'lunas_at' => now(),
                ]);

                $pinjamanLunas = true;
            }
        });

        // Transaksi database sudah berhasil di-commit.
        // Ambil ulang data terbaru untuk notifikasi.
        $angsuran->refresh();

        // Kirim notifikasi pembayaran angsuran.
        $whatsapp->notifikasiAngsuran($angsuran);

        // Jika seluruh angsuran sudah lunas, kirim notifikasi pinjaman lunas.
        if ($pinjamanLunas) {
            $pinjaman = Pinjaman::find($angsuran->pinjaman_id);

            if ($pinjaman) {
                $whatsapp->notifikasiPinjaman($pinjaman);
            }
        }

    return redirect()
        ->route('angsuran.show', $angsuran->id)
        ->with('success', 'Pembayaran angsuran berhasil disimpan.');
}
}