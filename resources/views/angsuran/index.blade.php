@extends('layouts.app')

@section('title', 'Data Angsuran')
@section('page-title', 'Data Angsuran')
@section('page-description', 'Kelola data angsuran pinjaman anggota koperasi.')

@section('content')

<style>
    .angsuran-page {
        color: #243247;
    }

    .angsuran-stat {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .angsuran-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(30, 41, 59, .08);
    }

    .angsuran-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .angsuran-stat-label {
        color: #748094;
        font-size: 13px;
        font-weight: 500;
    }

    .angsuran-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .angsuran-icon-blue {
        color: #2563eb;
        background: #e8f0ff;
    }

    .angsuran-icon-yellow {
        color: #b7791f;
        background: #fff4d6;
    }

    .angsuran-icon-green {
        color: #15803d;
        background: #dcfce7;
    }

    .angsuran-icon-red {
        color: #dc2626;
        background: #fee2e2;
    }

    .angsuran-stat-value {
        color: #172033;
        font-size: 25px;
        font-weight: 750;
        margin: 15px 0 4px;
        overflow-wrap: anywhere;
    }

    .angsuran-stat-note {
        color: #8791a2;
        font-size: 12px;
        margin: 0;
    }

    .angsuran-panel {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .05);
        overflow: hidden;
    }

    .angsuran-panel-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }

    .angsuran-panel-header h5 {
        color: #172033;
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .angsuran-panel-header p {
        color: #8791a2;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .angsuran-panel-body {
        padding: 24px;
    }

    .angsuran-btn-primary {
        color: #fff;
        background: #1e3a8a;
        border: 1px solid #1e3a8a;
        border-radius: 9px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .angsuran-btn-primary:hover,
    .angsuran-btn-primary:focus {
        color: #fff;
        background: #172d6b;
        border-color: #172d6b;
    }

    .angsuran-filter {
        min-height: 40px;
        background: #f8fafc;
        border: 1px solid #e7ebf2;
        border-radius: 9px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .angsuran-filter:focus {
        border-color: #93b4f5;
    }

    .angsuran-filter-btn {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 15px;
    }

    .angsuran-table {
        color: #344054;
        margin-bottom: 0;
    }

    .angsuran-table thead th {
        background: #f5f7fb;
        color: #667085;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px 12px;
        border-top: 1px solid #edf0f5;
        border-bottom: 1px solid #e4e9f1;
        white-space: nowrap;
        vertical-align: middle;
    }

    .angsuran-table tbody td {
        font-size: 13px;
        padding: 15px 12px;
        border-color: #edf0f5;
        vertical-align: middle;
    }

    .angsuran-table tbody tr {
        transition: background .15s ease;
    }

    .angsuran-table tbody tr:hover {
        background: #f8faff;
    }

    .angsuran-pinjaman {
        color: #172033;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .angsuran-member {
        color: #8791a2;
        font-size: 11px;
    }

    .angsuran-amount {
        color: #243247;
        font-weight: 700;
        white-space: nowrap;
    }

    .angsuran-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .angsuran-badge-belum {
        color: #946200;
        background: #fff4d6;
    }

    .angsuran-badge-dibayar {
        color: #157347;
        background: #d9f8e7;
    }

    .angsuran-badge-terlambat {
        color: #b42318;
        background: #ffe1e1;
    }

    .angsuran-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }

    .angsuran-action {
        width: 31px;
        height: 31px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin: 2px;
        border-radius: 8px;
    }

    .angsuran-empty {
        text-align: center;
        color: #8791a2;
        padding: 45px 15px !important;
    }

    .angsuran-empty i {
        display: block;
        color: #c5cedb;
        font-size: 34px;
        margin-bottom: 10px;
    }

    .angsuran-pagination {
        padding: 18px 24px;
        border-top: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .angsuran-pagination-info {
        color: #8791a2;
        font-size: 12px;
        margin: 0;
    }

    .angsuran-pagination .pagination {
        margin: 0;
    }

    .angsuran-pagination .page-link {
        color: #1e3a8a;
        border-color: #e5eaf2;
        font-size: 12px;
    }

    .angsuran-pagination .page-item.active .page-link {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }

    .angsuran-alert {
        border: none;
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .angsuran-panel-header {
            padding: 18px 15px;
        }

        .angsuran-panel-body {
            padding: 15px;
        }

        .angsuran-pagination {
            padding: 15px;
        }

        .angsuran-stat {
            padding: 16px;
        }

        .angsuran-stat-value {
            font-size: 22px;
        }
    }
</style>

<div class="container-fluid px-0 angsuran-page">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show angsuran-alert" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show angsuran-alert" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show angsuran-alert" role="alert">
            <strong>Terjadi kesalahan.</strong>

            <ul class="mb-0 mt-2 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Statistik angsuran --}}
    <div class="row mb-4">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="angsuran-stat">
                <div class="angsuran-stat-top">
                    <span class="angsuran-stat-label">Total Angsuran</span>
                    <div class="angsuran-stat-icon angsuran-icon-blue">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>

                <div class="angsuran-stat-value">
                    {{ number_format($totalAngsuran ?? $angsuran->total(), 0, ',', '.') }}
                </div>

                <p class="angsuran-stat-note">Jumlah seluruh data angsuran</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="angsuran-stat">
                <div class="angsuran-stat-top">
                    <span class="angsuran-stat-label">Belum Bayar</span>
                    <div class="angsuran-stat-icon angsuran-icon-yellow">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>

                <div class="angsuran-stat-value">
                    {{ number_format($totalBelumBayar ?? 0, 0, ',', '.') }}
                </div>

                <p class="angsuran-stat-note">Angsuran menunggu pembayaran</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="angsuran-stat">
                <div class="angsuran-stat-top">
                    <span class="angsuran-stat-label">Sudah Dibayar</span>
                    <div class="angsuran-stat-icon angsuran-icon-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="angsuran-stat-value">
                    {{ number_format($totalDibayar ?? 0, 0, ',', '.') }}
                </div>

                <p class="angsuran-stat-note">Angsuran telah dibayar</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="angsuran-stat">
                <div class="angsuran-stat-top">
                    <span class="angsuran-stat-label">Terlambat</span>
                    <div class="angsuran-stat-icon angsuran-icon-red">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>

                <div class="angsuran-stat-value">
                    {{ number_format($totalTerlambat ?? 0, 0, ',', '.') }}
                </div>

                <p class="angsuran-stat-note">Angsuran melewati jatuh tempo</p>
            </div>
        </div>

    </div>

    {{-- Daftar angsuran --}}
    <div class="angsuran-panel">

        <div class="angsuran-panel-header">
            <div>
                <h5>
                    <i class="fas fa-money-check-alt text-primary mr-2"></i>
                    Daftar Angsuran
                </h5>
                <p>Informasi tagihan, pembayaran, dan status angsuran anggota.</p>
            </div>

            <a href="{{ route('angsuran.create') }}" class="btn angsuran-btn-primary">
                <i class="fas fa-plus mr-1"></i>
                Tambah Angsuran
            </a>
        </div>

        <div class="angsuran-panel-body">

            {{-- Pencarian dan filter --}}
            <form action="{{ route('angsuran.index') }}" method="GET" class="mb-4">
                <div class="row">

                    <div class="col-lg-5 col-md-6 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>

                            <input
                                type="text"
                                name="cari"
                                class="form-control angsuran-filter border-left-0"
                                placeholder="Cari nomor pinjaman atau nama anggota..."
                                value="{{ request('cari') }}"
                            >
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <select name="status" class="form-control angsuran-filter">
                            <option value="">Semua Status</option>

                            <option value="belum_bayar"
                                {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>
                                Belum Bayar
                            </option>

                            <option value="dibayar"
                                {{ request('status') === 'dibayar' ? 'selected' : '' }}>
                                Dibayar
                            </option>

                            <option value="terlambat"
                                {{ request('status') === 'terlambat' ? 'selected' : '' }}>
                                Terlambat
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-12 mb-2">
                        <button type="submit" class="btn angsuran-btn-primary angsuran-filter-btn">
                            <i class="fas fa-search mr-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('angsuran.index') }}"
                           class="btn btn-outline-secondary angsuran-filter-btn">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered angsuran-table">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th>Pinjaman</th>
                            <th>Angsuran Ke</th>
                            <th>Jatuh Tempo</th>
                            <th>Jumlah Tagihan</th>
                            <th>Jumlah Bayar</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($angsuran as $item)
                            <tr>
                                <td>
                                    {{ $angsuran->firstItem() !== null
                                        ? $angsuran->firstItem() + $loop->index
                                        : $loop->iteration }}
                                </td>

                                <td>
                                    <div class="angsuran-pinjaman">
                                        <i class="fas fa-file-alt text-primary mr-1"></i>
                                        Pinjaman #{{ $item->pinjaman_id }}
                                    </div>

                                    <div class="angsuran-member">
                                        <i class="fas fa-user mr-1"></i>
                                        {{ $item->pinjaman?->anggota?->nama ?? 'Anggota tidak tersedia' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge badge-light border">
                                        Ke-{{ $item->angsuran_ke }}
                                    </span>
                                </td>

                                <td>
                                    @if ($item->jatuh_tempo)
                                        {{ \Carbon\Carbon::parse($item->jatuh_tempo)->format('d-m-Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="angsuran-amount">
                                        Rp {{ number_format((float) $item->jumlah_tagihan, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="angsuran-amount">
                                        Rp {{ number_format((float) $item->jumlah_bayar, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($item->status === 'dibayar')
                                        <span class="angsuran-badge angsuran-badge-dibayar">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Dibayar
                                        </span>
                                    @elseif ($item->status === 'terlambat')
                                        <span class="angsuran-badge angsuran-badge-terlambat">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="angsuran-badge angsuran-badge-belum">
                                            <i class="fas fa-clock mr-1"></i>
                                            Belum Bayar
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="angsuran-actions">

                                        <a href="{{ route('angsuran.show', $item->id) }}"
                                           class="btn btn-outline-info angsuran-action"
                                           title="Detail"
                                           aria-label="Detail angsuran">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('angsuran.edit', $item->id) }}"
                                           class="btn btn-outline-warning angsuran-action"
                                           title="Edit"
                                           aria-label="Edit angsuran">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('angsuran.destroy', $item->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data angsuran ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger angsuran-action"
                                                    title="Hapus"
                                                    aria-label="Hapus angsuran">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="angsuran-empty">
                                    <i class="fas fa-folder-open"></i>
                                    <strong>Belum ada data angsuran</strong>
                                    <div class="mt-1">
                                        Data angsuran akan muncul setelah angsuran ditambahkan.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Pagination --}}
        <div class="angsuran-pagination">
            <p class="angsuran-pagination-info">
                Menampilkan
                <strong>{{ $angsuran->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $angsuran->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $angsuran->total() }}</strong>
                data
            </p>

            <div>
                {{ $angsuran->appends(request()->query())->links() }}
            </div>
        </div>

    </div>

</div>

@endsection