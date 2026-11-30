
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Koperasi')
@section('page-description', 'Ringkasan informasi dan aktivitas KoperasiKu.')

@section('content')

@php
    // Nilai default jika data belum dikirim oleh controller
    $jumlahAnggota = $jumlahAnggota ?? 0;
    $totalSimpanan = $totalSimpanan ?? 0;
    $totalTransaksi = $totalTransaksi ?? 0;
    $transaksiMenunggu = $transaksiMenunggu ?? 0;
    $totalAngsuran = $totalAngsuran ?? 0;
    $angsuranMenunggu = $angsuranMenunggu ?? 0;
    $transaksiTerbaru = $transaksiTerbaru ?? collect();
@endphp

<style>
    .dashboard-welcome {
        padding: 24px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(120deg, #17478d, #2563eb);
        box-shadow: 0 10px 28px rgba(37, 99, 235, .13);
    }

    .dashboard-welcome h3 {
        font-weight: 750;
    }

    .dashboard-welcome p {
        color: rgba(255, 255, 255, .82);
        margin-bottom: 0;
    }

    .dashboard-stat,
    .dashboard-panel {
        height: 100%;
        padding: 22px;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 6px 22px rgba(31, 50, 81, .045);
    }

    .stat-label {
        color: #718096;
        font-size: 14px;
    }

    .stat-value {
        color: #172b4d;
        font-size: clamp(22px, 2vw, 29px);
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 14px;
        font-size: 22px;
    }

    .icon-blue {
        background: #e0ecff;
        color: #2059c8;
    }

    .icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .icon-yellow {
        background: #fef3c7;
        color: #a16207;
    }

    .icon-purple {
        background: #f0e7ff;
        color: #7e22ce;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        border: 1px solid #e9eef6;
        border-radius: 12px;
        color: #263449;
        text-decoration: none;
        transition: .2s ease;
    }

    .quick-link:hover {
        border-color: #93b4f8;
        background: #f7faff;
        color: #2059c8;
        transform: translateY(-1px);
    }

    .quick-link-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #e8f0ff;
        color: #2059c8;
        font-size: 20px;
    }

    .dashboard-table th {
        color: #6b7b91;
        background: #f7f9fc;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dashboard-table td {
        vertical-align: middle;
    }

    .empty-state {
        padding: 28px 12px;
        color: #778399;
        text-align: center;
    }
</style>

{{-- Bagian sambutan --}}
<div class="dashboard-welcome mb-4">
    <div class="d-flex flex-column flex-md-row
                justify-content-between align-items-md-center gap-3">

        <div>
            <h3 class="mb-2">
                Selamat datang,
                {{ auth()->user()->name ?? 'Pengguna' }}! 👋
            </h3>

            <p>
                Pantau data anggota, simpanan, dan angsuran
                koperasi dari satu halaman.
            </p>
        </div>

        <div class="small text-white-50">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
</div>

{{-- Kartu statistik --}}
<div class="row g-3 mb-4">

    {{-- Total Anggota --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="dashboard-stat">
            <div class="d-flex justify-content-between
                        align-items-start gap-2">

                <div>
                    <div class="stat-label mb-2">
                        Total Anggota
                    </div>

                    <div class="stat-value">
                        {{ number_format($jumlahAnggota, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-icon icon-blue">
                    <i class="fas fa-users"></i>
                </div>
            </div>

            <div class="small text-muted mt-3">
                Jumlah anggota terdaftar
            </div>
        </div>
    </div>

    {{-- Total Simpanan --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="dashboard-stat">
            <div class="d-flex justify-content-between
                        align-items-start gap-2">

                <div>
                    <div class="stat-label mb-2">
                        Total Simpanan
                    </div>

                    <div class="stat-value">
                        Rp {{ number_format($totalSimpanan, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-icon icon-green">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>

            <div class="small text-muted mt-3">
                Akumulasi nominal simpanan
            </div>
        </div>
    </div>

    {{-- Total Transaksi --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="dashboard-stat">
            <div class="d-flex justify-content-between
                        align-items-start gap-2">

                <div>
                    <div class="stat-label mb-2">
                        Total Transaksi
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-icon icon-purple">
                    <i class="fas fa-exchange-alt"></i>
                </div>
            </div>

            <div class="small text-muted mt-3">
                Jumlah transaksi simpanan
            </div>
        </div>
    </div>

    {{-- Transaksi Menunggu --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="dashboard-stat">
            <div class="d-flex justify-content-between
                        align-items-start gap-2">

                <div>
                    <div class="stat-label mb-2">
                        Transaksi Menunggu
                    </div>

                    <div class="stat-value">
                        {{ number_format($transaksiMenunggu, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-icon icon-yellow">
                    <i class="fas fa-clock"></i>
                </div>
            </div>

            <div class="small text-muted mt-3">
                Transaksi yang perlu diproses
            </div>
        </div>
    </div>

</div>

{{-- Akses cepat dan ringkasan angsuran --}}
<div class="row g-3 mb-4">

    {{-- Menu akses cepat --}}
    <div class="col-12 col-lg-7">
        <section class="dashboard-panel">

            <h5 class="fw-bold mb-1">
                Akses Cepat
            </h5>

            <p class="text-muted small mb-3">
                Pilih menu untuk melanjutkan pekerjaan.
            </p>

            <div class="row g-3">

                {{-- Anggota --}}
                <div class="col-12 col-md-6">
                    <a class="quick-link"
                       href="{{ route('anggotas.index') }}">

                        <span class="quick-link-icon">
                            <i class="fas fa-users"></i>
                        </span>

                        <span>
                            <strong class="d-block">
                                Data Anggota
                            </strong>
                            <small class="text-muted">
                                Lihat dan kelola anggota
                            </small>
                        </span>
                    </a>
                </div>

                {{-- Simpanan --}}
                <div class="col-12 col-md-6">
                    <a class="quick-link"
                       href="{{ route('simpanans.index') }}">

                        <span class="quick-link-icon">
                            <i class="fas fa-wallet"></i>
                        </span>

                        <span>
                            <strong class="d-block">
                                Simpanan
                            </strong>
                            <small class="text-muted">
                                Pantau transaksi simpanan
                            </small>
                        </span>
                    </a>
                </div>

                {{-- Pinjaman --}}
                <div class="col-12 col-md-6">
                    <a class="quick-link"
                       href="{{ route('pinjaman.index') }}">

                        <span class="quick-link-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </span>

                        <span>
                            <strong class="d-block">
                                Pinjaman
                            </strong>
                            <small class="text-muted">
                                Kelola pinjaman anggota
                            </small>
                        </span>
                    </a>
                </div>

                {{-- Angsuran --}}
                <div class="col-12 col-md-6">
                    <a class="quick-link"
                       href="{{ route('angsuran.index') }}">

                        <span class="quick-link-icon">
                            <i class="fas fa-money-check-alt"></i>
                        </span>

                        <span>
                            <strong class="d-block">
                                Angsuran
                            </strong>
                            <small class="text-muted">
                                Kelola angsuran pinjaman
                            </small>
                        </span>
                    </a>
                </div>

                {{-- Manajemen User khusus admin --}}
                @if(auth()->user()?->role === 'admin')
                    <div class="col-12 col-md-6">
                        <a class="quick-link"
                           href="{{ route('users.index') }}">

                            <span class="quick-link-icon">
                                <i class="fas fa-user-cog"></i>
                            </span>

                            <span>
                                <strong class="d-block">
                                    Manajemen User
                                </strong>
                                <small class="text-muted">
                                    Kelola akun pengguna
                                </small>
                            </span>
                        </a>
                    </div>
                @endif

            </div>
        </section>
    </div>

    {{-- Ringkasan angsuran --}}
    <div class="col-12 col-lg-5">
        <section class="dashboard-panel">

            <h5 class="fw-bold mb-1">
                Ringkasan Angsuran
            </h5>

            <p class="text-muted small mb-3">
                Informasi angsuran koperasi.
            </p>

            <div class="d-flex justify-content-between
                        align-items-center p-3 rounded-3 mb-3"
                 style="background: #f7f9fc;">

                <span class="text-muted">
                    Total angsuran
                </span>

                <strong class="fs-5">
                    {{ number_format($totalAngsuran, 0, ',', '.') }}
                </strong>
            </div>

            <div class="d-flex justify-content-between
                        align-items-center p-3 rounded-3"
                 style="background: #fff8e5;">

                <span class="text-muted">
                    Angsuran menunggu
                </span>

                <strong class="fs-5">
                    {{ number_format($angsuranMenunggu, 0, ',', '.') }}
                </strong>
            </div>

            <a href="{{ route('angsuran.index') }}"
               class="btn btn-outline-primary btn-sm mt-3">
                Lihat Data Angsuran
            </a>

        </section>
    </div>

</div>

{{-- Tabel transaksi terbaru --}}
<section class="dashboard-panel">

    <div class="d-flex flex-column flex-sm-row
                justify-content-between align-items-sm-center
                gap-2 mb-3">

        <div>
            <h5 class="fw-bold mb-1">
                Transaksi Simpanan Terbaru
            </h5>

            <p class="text-muted small mb-0">
                Daftar lima transaksi simpanan terbaru.
            </p>
        </div>

        <a href="{{ route('simpanans.index') }}"
           class="btn btn-outline-primary btn-sm">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered dashboard-table
                      align-middle mb-0">

            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Anggota</th>
                    <th>Jenis Simpanan</th>
                    <th>Nominal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksiTerbaru as $transaksi)
                    <tr>

                        {{-- Tanggal transaksi --}}
                        <td>
                            @if(!empty($transaksi->tanggal_transaksi))
                                {{ \Illuminate\Support\Carbon::parse(
                                    $transaksi->tanggal_transaksi
                                )->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </td>

                        {{-- Nama anggota --}}
                        <td>
                            {{ $transaksi->anggota->nama ?? '-' }}
                        </td>

                        {{-- Jenis simpanan --}}
                        <td>
                            {{ ucfirst($transaksi->jenis ?? '-') }}
                        </td>

                        {{-- Nominal --}}
                        <td>
                            Rp {{ number_format(
                                (float) ($transaksi->nominal ?? 0),
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        {{-- Status transaksi --}}
                        <td>
                            @php
                                $status = strtolower(
                                    $transaksi->status ?? 'menunggu'
                                );
                            @endphp

                            <span class="badge rounded-pill
                                {{ $status === 'berhasil'
                                    ? 'text-bg-success'
                                    : ($status === 'menunggu'
                                        ? 'text-bg-warning'
                                        : 'text-bg-secondary') }}">

                                {{ ucfirst($status) }}
                            </span>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            Belum ada transaksi untuk ditampilkan.

                            <div class="mt-2">
                                <a href="{{ route('simpanans.index') }}">
                                    Tambahkan transaksi simpanan
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</section>

{{-- Pesan selamat datang --}}
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            Selamat Datang
        </h3>
    </div>

    <div class="card-body">
        Selamat datang,
        <strong>{{ auth()->user()->name }}</strong>,
        di aplikasi KoperasiKu.
    </div>
</div>

@endsection
