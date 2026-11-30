<?php

namespace App\Http\Controllers;


use App\Models\Pinjaman;
use App\Models\Angsuran;
use App\Models\PembayaranAngsuran;
use App\Models\Simpanan;

use App\Exports\LaporanPinjamanExport;
use App\Exports\LaporanSimpananExport;
use App\Exports\LaporanAngsuranExport;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    // =====================================================
    // VALIDASI PERIODE
    // =====================================================

    private function validasiPeriode(Request $request): void
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai'
            ],
            'status' => ['nullable', 'string', 'max:30'],
            'jenis' => ['nullable', 'string', 'max:30'],
        ]);
    }


    // =====================================================
    // QUERY LAPORAN PINJAMAN
    // =====================================================

    private function queryPinjaman(Request $request)
    {
        $this->validasiPeriode($request);

        return Pinjaman::with(['anggota', 'angsuran'])
            ->whereIn('status', ['dicairkan', 'lunas'])

            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate(
                    'disbursed_at',
                    '>=',
                    $request->tanggal_mulai
                );
            })

            ->when($request->filled('tanggal_akhir'), function ($query) use ($request) {
                $query->whereDate(
                    'disbursed_at',
                    '<=',
                    $request->tanggal_akhir
                );
            })

            ->latest('disbursed_at');
    }


    // =====================================================
    // QUERY LAPORAN SIMPANAN
    // =====================================================

    private function querySimpanan(Request $request, bool $filterStatus = true)
    {
        $this->validasiPeriode($request);

        return Simpanan::with('anggota')

            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate(
                    'tanggal_transaksi',
                    '>=',
                    $request->tanggal_mulai
                );
            })

            ->when($request->filled('tanggal_akhir'), function ($query) use ($request) {
                $query->whereDate(
                    'tanggal_transaksi',
                    '<=',
                    $request->tanggal_akhir
                );
            })

            ->when($filterStatus && $request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })

            ->when($request->filled('jenis'), function ($query) use ($request) {
                $query->where('jenis', $request->jenis);
            })

            ->latest('tanggal_transaksi');
    }


    // =====================================================
    // QUERY LAPORAN ANGSURAN
    // =====================================================

    private function queryAngsuran(Request $request)
    {
        $this->validasiPeriode($request);

        return Angsuran::with('pinjaman.anggota')

            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate(
                    'jatuh_tempo',
                    '>=',
                    $request->tanggal_mulai
                );
            })

            ->when($request->filled('tanggal_akhir'), function ($query) use ($request) {
                $query->whereDate(
                    'jatuh_tempo',
                    '<=',
                    $request->tanggal_akhir
                );
            })

            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })

            ->latest('jatuh_tempo');
    }


    // =====================================================
    // LAPORAN PINJAMAN
    // =====================================================

    // Mempertahankan method index() lama.
    public function index(Request $request)
    {
        $query = $this->queryPinjaman($request);

        $pinjamanIds = (clone $query)->pluck('id');

        $pinjamans = (clone $query)
            ->paginate(15)
            ->withQueryString();

        $rekap = [
            'total_pinjaman' => Pinjaman::whereIn('id', $pinjamanIds)
                ->sum('jumlah_disetujui'),

            'total_pokok' => Angsuran::whereIn('pinjaman_id', $pinjamanIds)
                ->sum('pokok'),

            'total_bunga' => Angsuran::whereIn('pinjaman_id', $pinjamanIds)
                ->sum('bunga'),

            'total_dibayar' => PembayaranAngsuran::whereHas(
                'angsuran',
                fn ($q) => $q->whereIn('pinjaman_id', $pinjamanIds)
            )->sum('jumlah_bayar'),

            'sisa_piutang' => Angsuran::whereIn('pinjaman_id', $pinjamanIds)
                ->selectRaw(
                    'COALESCE(SUM(total_tagihan - total_dibayar), 0) as total'
                )
                ->value('total'),
        ];

        $tunggakan = Angsuran::with('pinjaman.anggota')
            ->whereIn('pinjaman_id', $pinjamanIds)
            ->whereDate('jatuh_tempo', '<', today())
            ->where('status', '!=', 'lunas')
            ->orderBy('jatuh_tempo')
            ->get();

        return view('laporan.pinjaman', compact(
            'pinjamans',
            'rekap',
            'tunggakan'
        ));
    }


    // Method laporan pinjaman baru.
    public function pinjaman(Request $request)
    {
        $query = $this->queryPinjaman($request);

        $data = (clone $query)
            ->paginate(15)
            ->withQueryString();

        $rekap = (clone $query)
            ->reorder()
            ->selectRaw('
                COUNT(*) as jumlah_transaksi,
                COALESCE(SUM(jumlah_pengajuan), 0) as total_pengajuan,
                COALESCE(SUM(jumlah_disetujui), 0) as total_disetujui
            ')
            ->first();

        return view('laporan.pinjaman', compact(
            'data',
            'rekap'
        ));
    }


    // =====================================================
    // LAPORAN SIMPANAN
    // =====================================================

    public function simpanan(Request $request)
    {
        $query = $this->querySimpanan($request);

        $data = (clone $query)
            ->paginate(15)
            ->withQueryString();

        $rekap = $this->querySimpanan($request, false)
            ->where('status', 'terverifikasi')
            ->reorder()
            ->selectRaw('
                COUNT(*) as jumlah_transaksi,
                COALESCE(SUM(nominal), 0) as total_simpanan
            ')
            ->first();

        return view('laporan.simpanan', compact(
            'data',
            'rekap'
        ));
    }


    // =====================================================
    // LAPORAN ANGSURAN
    // =====================================================

    public function angsuran(Request $request)
    {
        $query = $this->queryAngsuran($request);

        $data = (clone $query)
            ->paginate(15)
            ->withQueryString();

        $rekap = (clone $query)
            ->reorder()
            ->selectRaw('
                COUNT(*) as jumlah_transaksi,
                COALESCE(SUM(total_tagihan), 0) as total_tagihan,
                COALESCE(SUM(total_dibayar), 0) as total_bayar
            ')
            ->first();

        return view('laporan.angsuran', compact(
            'data',
            'rekap'
        ));
    }


    // =====================================================
    // KARTU ANGSURAN PDF
    // =====================================================

    public function kartuAngsuran(Pinjaman $pinjaman)
    {
        $pinjaman->load([
            'anggota',
            'angsuran.pembayarans',
        ]);

        abort_unless(
            in_array($pinjaman->status, ['dicairkan', 'lunas']),
            404,
            'Kartu angsuran belum tersedia.'
        );

        $pdf = Pdf::loadView(
            'laporan.kartu-angsuran',
            compact('pinjaman')
        )->setPaper('a4', 'portrait');

        return $pdf->stream(
            'kartu-angsuran-' . $pinjaman->id . '.pdf'
        );
    }


    // =====================================================
    // KWITANSI PEMBAYARAN PDF
    // =====================================================

    public function kwitansi(PembayaranAngsuran $pembayaran)
    {
        $pembayaran->load([
            'angsuran.pinjaman.anggota',
            'petugas',
        ]);

        $pdf = Pdf::loadView(
            'laporan.kwitansi',
            compact('pembayaran')
        )->setPaper('a5', 'landscape');

        return $pdf->stream(
            'kwitansi-' . $pembayaran->kode_pembayaran . '.pdf'
        );
    }


    // =====================================================
    // CETAK LAPORAN PINJAMAN PDF (LAMA)
    // =====================================================

    public function cetakLaporan(Request $request)
    {
        $query = $this->queryPinjaman($request);

        $pinjamans = $query
            ->orderBy('disbursed_at')
            ->get();

        $rekap = [
            'total_pinjaman' => $pinjamans->sum('jumlah_disetujui'),

            'total_pokok' => $pinjamans->sum(
                fn ($p) => $p->angsuran->sum('pokok')
            ),

            'total_bunga' => $pinjamans->sum(
                fn ($p) => $p->angsuran->sum('bunga')
            ),

            'total_dibayar' => $pinjamans->sum(
                fn ($p) => $p->angsuran->sum('total_dibayar')
            ),

            'sisa_piutang' => $pinjamans->sum(
                fn ($p) => $p->angsuran->sum(
                    fn ($a) => (float) $a->total_tagihan -
                        (float) $a->total_dibayar
                )
            ),
        ];

        $periode = [
            'mulai' => $request->tanggal_mulai,
            'akhir' => $request->tanggal_akhir,
        ];

        $pdf = Pdf::loadView(
            'laporan.cetak-pinjaman',
            compact('pinjamans', 'rekap', 'periode')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-pinjaman.pdf');
    }


    // =====================================================
    // PDF LAPORAN BARU
    // =====================================================

    public function pinjamanPdf(Request $request)
    {
        $data = $this->queryPinjaman($request)->get();

        return Pdf::loadView(
            'laporan.pdf.pinjaman',
            compact('data')
        )
            ->setPaper('a4', 'landscape')
            ->download('laporan-pinjaman.pdf');
    }


    public function simpananPdf(Request $request)
    {
        $data = $this->querySimpanan($request)->get();

        return Pdf::loadView(
            'laporan.pdf.simpanan',
            compact('data')
        )
            ->setPaper('a4', 'landscape')
            ->download('laporan-simpanan.pdf');
    }


    public function angsuranPdf(Request $request)
    {
        $data = $this->queryAngsuran($request)->get();

        return Pdf::loadView(
            'laporan.pdf.angsuran',
            compact('data')
        )
            ->setPaper('a4', 'landscape')
            ->download('laporan-angsuran.pdf');
    }


    // =====================================================
    // EXPORT EXCEL
    // =====================================================

    public function pinjamanExcel(Request $request)
    {
        return Excel::download(
            new LaporanPinjamanExport(
                $this->queryPinjaman($request)->get()
            ),
            'laporan-pinjaman.xlsx'
        );
    }


    public function simpananExcel(Request $request)
    {
        return Excel::download(
            new LaporanSimpananExport(
                $this->querySimpanan($request)->get()
            ),
            'laporan-simpanan.xlsx'
        );
    }


    public function angsuranExcel(Request $request)
    {
        return Excel::download(
            new LaporanAngsuranExport(
                $this->queryAngsuran($request)->get()
            ),
            'laporan-angsuran.xlsx'
        );
    }
}
