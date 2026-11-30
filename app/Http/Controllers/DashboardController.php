<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Angsuran;

class DashboardController extends Controller
{
    public function index()
    {
        // Total anggota
        $jumlahAnggota = Anggota::count();

        // Total nominal simpanan yang berhasil
        $totalSimpanan = Simpanan::where('status', 'disetujui')
            ->sum('nominal');

        // Total seluruh transaksi simpanan
        $totalTransaksi = Simpanan::count();

        // Transaksi simpanan yang menunggu
        $transaksiMenunggu = Simpanan::where('status', 'menunggu')
            ->count();

        // Total seluruh data angsuran
        $totalAngsuran = Angsuran::count();

        // Angsuran yang belum dibayar
        $angsuranMenunggu = Angsuran::where('status', 'belum_bayar')
            ->count();

        // Lima transaksi simpanan terbaru
        $transaksiTerbaru = Simpanan::with('anggota')
            ->latest('tanggal_transaksi')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'jumlahAnggota',
            'totalSimpanan',
            'totalTransaksi',
            'transaksiMenunggu',
            'totalAngsuran',
            'angsuranMenunggu',
            'transaksiTerbaru'
        ));
    }
}
