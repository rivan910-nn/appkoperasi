@extends('layouts.app')

@section('title', 'Data Pinjaman')
@section('page-title', 'Data Pinjaman')
@section('page-description', 'Kelola pengajuan dan persetujuan pinjaman anggota koperasi.')

@section('content')

<style>
    .pinjaman-page {
        color: #243247;
    }

    .pinjaman-panel {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .05);
        overflow: hidden;
    }

    .pinjaman-panel-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .pinjaman-panel-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #172033;
    }

    .pinjaman-panel-header p {
        margin: 5px 0 0;
        color: #8791a2;
        font-size: 13px;
    }

    .pinjaman-panel-body {
        padding: 24px;
    }

    .pinjaman-stat {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 16px rgba(30, 41, 59, .04);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .pinjaman-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(30, 41, 59, .08);
    }

    .pinjaman-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .pinjaman-stat-label {
        font-size: 13px;
        color: #748094;
        font-weight: 500;
    }

    .pinjaman-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .pinjaman-stat-value {
        font-size: 25px;
        font-weight: 750;
        color: #172033;
        margin-top: 15px;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .pinjaman-stat-note {
        color: #8791a2;
        font-size: 12px;
        margin: 0;
    }

    .pinjaman-icon-blue {
        color: #2563eb;
        background: #e8f0ff;
    }

    .pinjaman-icon-green {
        color: #15803d;
        background: #dcfce7;
    }

    .pinjaman-icon-yellow {
        color: #b7791f;
        background: #fff4d6;
    }

    .pinjaman-icon-red {
        color: #dc2626;
        background: #fee2e2;
    }

    .pinjaman-btn-primary {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
        border-radius: 9px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pinjaman-btn-primary:hover,
    .pinjaman-btn-primary:focus {
        background: #172d6b;
        border-color: #172d6b;
        color: #fff;
    }

    .pinjaman-filter {
        background: #f8fafc;
        border: 1px solid #e7ebf2;
        border-radius: 10px;
        min-height: 40px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .pinjaman-filter:focus {
        border-color: #93b4f5;
    }

    .pinjaman-filter-btn {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 15px;
    }

    .pinjaman-table {
        margin-bottom: 0;
        color: #344054;
    }

    .pinjaman-table thead th {
        background: #f5f7fb;
        color: #667085;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 15px 13px;
        border-top: 1px solid #edf0f5;
        border-bottom: 1px solid #e4e9f1;
        white-space: nowrap;
        vertical-align: middle;
    }

    .pinjaman-table tbody td {
        padding: 15px 13px;
        font-size: 13px;
        border-color: #edf0f5;
        vertical-align: middle;
    }

    .pinjaman-table tbody tr {
        transition: background .15s ease;
    }

    .pinjaman-table tbody tr:hover {
        background: #f8faff;
    }

    .pinjaman-member-name {
        color: #172033;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .pinjaman-member-number {
        color: #8791a2;
        font-size: 11px;
    }

    .pinjaman-amount {
        font-weight: 700;
        color: #243247;
        white-space: nowrap;
    }

    .pinjaman-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pinjaman-badge-diajukan {
        color: #946200;
        background: #fff4d6;
    }

    .pinjaman-badge-disetujui {
        color: #157347;
        background: #d9f8e7;
    }

    .pinjaman-badge-ditolak {
        color: #b42318;
        background: #ffe1e1;
    }

    .pinjaman-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        padding: 0;
        border-radius: 8px;
        margin: 2px;
    }

    .pinjaman-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        white-space: nowrap;
    }

    .pinjaman-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #8791a2;
    }

    .pinjaman-empty i {
        display: block;
        font-size: 34px;
        color: #c5cedb;
        margin-bottom: 10px;
    }

    .pinjaman-pagination {
        padding: 18px 24px;
        border-top: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .pinjaman-pagination-info {
        color: #8791a2;
        font-size: 12px;
        margin: 0;
    }

    .pinjaman-pagination .pagination {
        margin: 0;
    }

    .pinjaman-pagination .page-link {
        color: #1e3a8a;
        border-color: #e5eaf2;
        font-size: 12px;
    }

    .pinjaman-pagination .page-item.active .page-link {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }

    .pinjaman-alert {
        border: none;
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .pinjaman-panel-body {
            padding: 15px;
        }

        .pinjaman-panel-header {
            padding: 18px 15px;
        }

        .pinjaman-pagination {
            padding: 15px;
        }

        .pinjaman-stat {
            padding: 16px;
        }

        .pinjaman-stat-value {
            font-size: 22px;
        }
    }
</style>

<div class="container-fluid px-0 pinjaman-page">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show pinjaman-alert" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show pinjaman-alert" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show pinjaman-alert" role="alert">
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

    {{-- Ringkasan data --}}
    <div class="row mb-4">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pinjaman-stat">
                <div class="pinjaman-stat-top">
                    <span class="pinjaman-stat-label">Total Pinjaman</span>
                    <div class="pinjaman-stat-icon pinjaman-icon-blue">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
                <div class="pinjaman-stat-value">
                    {{ number_format($totalPinjaman ?? $pinjaman->total(), 0, ',', '.') }}
                </div>
                <p class="pinjaman-stat-note">Jumlah seluruh pengajuan</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pinjaman-stat">
                <div class="pinjaman-stat-top">
                    <span class="pinjaman-stat-label">Menunggu Persetujuan</span>
                    <div class="pinjaman-stat-icon pinjaman-icon-yellow">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="pinjaman-stat-value">
                    {{ number_format($totalDiajukan ?? 0, 0, ',', '.') }}
                </div>
                <p class="pinjaman-stat-note">Pengajuan belum diputuskan</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pinjaman-stat">
                <div class="pinjaman-stat-top">
                    <span class="pinjaman-stat-label">Disetujui</span>
                    <div class="pinjaman-stat-icon pinjaman-icon-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="pinjaman-stat-value">
                    {{ number_format($totalDisetujui ?? 0, 0, ',', '.') }}
                </div>
                <p class="pinjaman-stat-note">Pengajuan telah disetujui</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pinjaman-stat">
                <div class="pinjaman-stat-top">
                    <span class="pinjaman-stat-label">Ditolak</span>
                    <div class="pinjaman-stat-icon pinjaman-icon-red">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
                <div class="pinjaman-stat-value">
                    {{ number_format($totalDitolak ?? 0, 0, ',', '.') }}
                </div>
                <p class="pinjaman-stat-note">Pengajuan tidak disetujui</p>
            </div>
        </div>

    </div>

    {{-- Tabel data pinjaman --}}
    <div class="pinjaman-panel">

        <div class="pinjaman-panel-header">
            <div>
                <h5><i class="fas fa-file-invoice-dollar mr-2 text-primary"></i>Daftar Pinjaman</h5>
                <p>Informasi pengajuan dan status pinjaman anggota.</p>
            </div>

            <a href="{{ route('pinjaman.create') }}" class="btn pinjaman-btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Pinjaman
            </a>
        </div>

        <div class="pinjaman-panel-body">

            {{-- Pencarian dan filter --}}
            <form action="{{ route('pinjaman.index') }}" method="GET" class="mb-4">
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
                                class="form-control pinjaman-filter border-left-0"
                                placeholder="Cari nama atau nomor anggota..."
                                value="{{ request('cari') }}"
                            >
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <select name="status" class="form-control pinjaman-filter">
                            <option value="">Semua Status</option>
                            <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>
                                Diajukan
                            </option>
                            <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>
                            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-12 mb-2">
                        <button type="submit" class="btn pinjaman-btn-primary pinjaman-filter-btn">
                            <i class="fas fa-search mr-1"></i> Cari
                        </button>

                        <a href="{{ route('pinjaman.index') }}"
                           class="btn btn-outline-secondary pinjaman-filter-btn">
                            <i class="fas fa-sync-alt mr-1"></i> Reset
                        </a>
                    </div>

                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered pinjaman-table">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th>Anggota</th>
                            <th>Jumlah Pengajuan</th>
                            <th>Jumlah Disetujui</th>
                            <th>Bunga</th>
                            <th>Tenor</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pinjaman as $item)
                            <tr>
                                <td>
                                    {{ $pinjaman->firstItem() !== null ? $pinjaman->firstItem() + $loop->index : $loop->iteration }}
                                </td>

                                <td>
                                    <div class="pinjaman-member-name">
                                        {{ $item->anggota?->nama ?? 'Anggota tidak tersedia' }}
                                    </div>
                                    <div class="pinjaman-member-number">
                                        No. Anggota: {{ $item->anggota?->no_anggota ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="pinjaman-amount">
                                        Rp {{ number_format((float) $item->jumlah_pengajuan, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($item->jumlah_disetujui !== null)
                                        <span class="pinjaman-amount">
                                            Rp {{ number_format((float) $item->jumlah_disetujui, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    {{ number_format((float) $item->bunga_persen, 2, ',', '.') }}%
                                </td>

                                <td>{{ $item->tenor_bulan }} bulan</td>

                                <td>
                                    @if ($item->status === 'disetujui')
                                        <span class="pinjaman-badge pinjaman-badge-disetujui">
                                            <i class="fas fa-check-circle mr-1"></i> Disetujui
                                        </span>
                                    @elseif ($item->status === 'ditolak')
                                        <span class="pinjaman-badge pinjaman-badge-ditolak">
                                            <i class="fas fa-times-circle mr-1"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="pinjaman-badge pinjaman-badge-diajukan">
                                            <i class="fas fa-clock mr-1"></i> Diajukan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="pinjaman-actions">
                                        <a href="{{ route('pinjaman.show', $item->id) }}"
                                           class="btn btn-outline-info pinjaman-action"
                                           title="Detail"
                                           aria-label="Detail pinjaman">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('pinjaman.edit', $item->id) }}"
                                           class="btn btn-outline-warning pinjaman-action"
                                           title="Edit"
                                           aria-label="Edit pinjaman">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('pinjaman.destroy', $item->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus pinjaman ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger pinjaman-action"
                                                    title="Hapus"
                                                    aria-label="Hapus pinjaman">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="pinjaman-empty">
                                    <i class="fas fa-folder-open"></i>
                                    <strong>Belum ada data pinjaman</strong>
                                    <div class="mt-1">Data pinjaman akan muncul setelah pengajuan ditambahkan.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Pagination --}}
        <div class="pinjaman-pagination">
            <p class="pinjaman-pagination-info">
                Menampilkan
                <strong>{{ $pinjaman->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $pinjaman->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $pinjaman->total() }}</strong>
                data
            </p>

            <div>
                {{ $pinjaman->appends(request()->query())->links() }}
            </div>
        </div>

    </div>
</div>

@endsection