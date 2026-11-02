@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')
@section('page-description', 'Kelola dan pantau informasi anggota koperasi dengan mudah.')
@section('breadcrumb', 'Data Anggota')

@section('content')

<style>
    /* Header halaman */
    .anggota-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .anggota-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #2563eb;
        background: #dbeafe;
        border-radius: 12px;
        font-size: 21px;
    }

    .anggota-heading h5 {
        margin: 0 0 4px;
        color: #142b4a;
        font-size: 17px;
        font-weight: 700;
    }

    .anggota-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* Statistik */
    .anggota-stat {
        height: 100%;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .anggota-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 20px;
    }

    .anggota-stat-icon.blue {
        color: #2563eb;
        background: #dbeafe;
    }

    .anggota-stat-icon.green {
        color: #059669;
        background: #d1fae5;
    }

    .anggota-stat-icon.gray {
        color: #64748b;
        background: #f1f5f9;
    }

    .anggota-stat-label {
        margin-bottom: 3px;
        color: #64748b;
        font-size: 13px;
    }

    .anggota-stat-value {
        margin: 0;
        color: #142b4a;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.2;
    }

    /* Kartu utama */
    .anggota-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
        overflow: hidden;
    }

    .anggota-card .card-header {
        padding: 18px 22px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .anggota-card .card-body {
        padding: 22px;
    }

    /* Pencarian */
    .anggota-filter {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) 160px auto auto;
        gap: 10px;
        margin-bottom: 22px;
    }

    .anggota-search {
        position: relative;
    }

    .anggota-search i {
        position: absolute;
        top: 50%;
        left: 14px;
        color: #94a3b8;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .anggota-search input {
        padding-left: 38px;
    }

    .anggota-filter .form-control,
    .anggota-filter .custom-select {
        height: 42px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
    }

    .anggota-filter .form-control:focus,
    .anggota-filter .custom-select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .anggota-filter .btn {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
    }

    .btn-tambah-anggota {
        padding: 10px 16px;
        color: #fff !important;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .btn-tambah-anggota:hover {
        color: #fff;
        background: #1d4ed8;
        border-color: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
    }

    /* Tabel */
    .anggota-table-wrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .anggota-table {
        width: 100%;
        margin-bottom: 0;
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }

    .anggota-table thead th {
        padding: 15px 13px;
        color: #142b4a;
        background: #eff6ff;
        border-right: 1px solid #dbeafe;
        border-bottom: 2px solid #dbeafe;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }

    .anggota-table thead th:last-child {
        border-right: 0;
    }

    .anggota-table tbody td {
        padding: 14px 13px;
        color: #475569;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .anggota-table tbody td:last-child {
        border-right: 0;
    }

    .anggota-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .anggota-table tbody tr:hover {
        background: #f8fbff;
    }

    .anggota-nomor {
        color: #2563eb !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .anggota-nama {
        min-width: 145px;
        color: #142b4a !important;
        font-weight: 700;
    }

    .anggota-nik {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .anggota-tanggal {
        white-space: nowrap;
    }

    /* Badge status */
    .anggota-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .anggota-status.aktif {
        color: #047857;
        background: #d1fae5;
    }

    .anggota-status.nonaktif {
        color: #64748b;
        background: #f1f5f9;
    }

    .anggota-status i {
        font-size: 7px;
    }

    /* Tombol aksi */
    .anggota-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .anggota-actions .btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 7px;
        font-size: 12px;
        transition: .2s ease;
    }

    .btn-detail-anggota {
        color: #0284c7;
        background: #e0f2fe;
        border: 1px solid #bae6fd;
    }

    .btn-detail-anggota:hover {
        color: #fff;
        background: #0284c7;
    }

    .btn-edit-anggota {
        color: #b45309;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .btn-edit-anggota:hover {
        color: #fff;
        background: #d97706;
    }

    .btn-hapus-anggota {
        color: #dc2626;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    .btn-hapus-anggota:hover {
        color: #fff;
        background: #dc2626;
    }

    /* Kondisi kosong */
    .anggota-empty {
        padding: 50px 20px !important;
        text-align: center;
    }

    .anggota-empty i {
        margin-bottom: 13px;
        color: #94a3b8;
        font-size: 42px;
    }

    .anggota-empty h6 {
        color: #334155;
        font-size: 15px;
        font-weight: 700;
    }

    .anggota-empty p {
        margin-bottom: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    /* Footer tabel dan pagination */
    .anggota-table-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
    }

    .anggota-table-info {
        color: #64748b;
        font-size: 12px;
    }

    .anggota-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .anggota-pagination .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
    }

    .anggota-pagination .page-link {
        padding: 7px 12px;
        color: #2563eb;
        border-color: #e2e8f0;
        font-size: 12px;
    }

    .anggota-pagination .page-item.active .page-link {
        color: #fff;
        background: #2563eb;
        border-color: #2563eb;
    }

    .anggota-pagination .page-item.disabled .page-link {
        color: #94a3b8;
    }

    /* Responsif */
    @media (max-width: 991.98px) {
        .anggota-filter {
            grid-template-columns: minmax(0, 1fr) 160px;
        }

        .anggota-filter .btn {
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .anggota-card .card-body {
            padding: 14px;
        }

        .anggota-card .card-header {
            padding: 16px;
        }

        .anggota-filter {
            grid-template-columns: 1fr;
        }

        .anggota-table-footer {
            align-items: flex-start;
        }

        .anggota-pagination nav {
            justify-content: flex-start;
            max-width: 100%;
            overflow-x: auto;
        }

        .anggota-stat {
            padding: 15px;
        }
    }
</style>

<div class="container-fluid px-0">

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Ringkasan data anggota --}}
    <div class="row mb-2">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="anggota-stat">
                <div class="anggota-stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>

                <div>
                    <div class="anggota-stat-label">Total Anggota</div>
                    <h4 class="anggota-stat-value">{{ $anggota->total() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="anggota-stat">
                <div class="anggota-stat-icon green">
                    <i class="fas fa-user-check"></i>
                </div>

                <div>
                    <div class="anggota-stat-label">Anggota Aktif</div>
                    <h4 class="anggota-stat-value">
                        {{ \App\Models\Anggota::where('status', 'aktif')->count() }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="anggota-stat">
                <div class="anggota-stat-icon gray">
                    <i class="fas fa-user-slash"></i>
                </div>

                <div>
                    <div class="anggota-stat-label">Anggota Nonaktif</div>
                    <h4 class="anggota-stat-value">
                        {{ \App\Models\Anggota::where('status', 'nonaktif')->count() }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel data anggota --}}
    <div class="card anggota-card">

        <div class="card-header">
            <div class="anggota-heading mb-0">
                <div class="anggota-heading-icon">
                    <i class="fas fa-address-book"></i>
                </div>

                <div>
                    <h5>Daftar Anggota Koperasi</h5>
                    <p>Informasi dan pengelolaan data anggota KoperasiKu.</p>
                </div>
            </div>
        </div>

        <div class="card-body">

            {{-- Pencarian, filter, dan tombol tambah --}}
            <form action="{{ route('anggota.index') }}" method="GET" class="anggota-filter">

                <div class="anggota-search">
                    <i class="fas fa-search"></i>

                    <input
                        type="search"
                        name="cari"
                        value="{{ request('cari') }}"
                        class="form-control"
                        placeholder="Cari nama, nomor anggota, atau NIK..."
                        aria-label="Cari anggota"
                    >
                </div>

                <select name="status" class="custom-select" aria-label="Filter status anggota">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>
                        Aktif
                    </option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>
                        Nonaktif
                    </option>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Cari
                </button>

                <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt"></i>
                    Reset
                </a>

            </form>

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                <div class="text-muted small mb-2">
                    <i class="fas fa-list-ul mr-1"></i>
                    Daftar anggota terdaftar
                </div>

                <a href="{{ route('anggota.create') }}" class="btn-tambah-anggota mb-2">
                    <i class="fas fa-user-plus mr-1"></i>
                    Tambah Anggota
                </a>

            </div>

            {{-- Tabel --}}
            <div class="anggota-table-wrap">
                <table class="anggota-table">

                    <thead>
                        <tr>
                            <th class="text-center" style="width: 55px;">No.</th>
                            <th>Nomor Anggota</th>
                            <th>NIK</th>
                            <th>Nama Anggota</th>
                            <th>Jenis Kelamin</th>
                            <th>No. HP</th>
                            <th>Tanggal Bergabung</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="min-width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($anggota as $item)

                            <tr>
                                <td class="text-center">
                                    {{ $anggota->firstItem() + $loop->index }}
                                </td>

                                <td class="anggota-nomor">
                                    {{ $item->no_anggota }}
                                </td>

                                <td class="anggota-nik">
                                    {{ $item->nik }}
                                </td>

                                <td class="anggota-nama">
                                    {{ $item->nama }}
                                </td>

                                <td>
                                    @if ($item->jenis_kelamin === 'L')
                                        <i class="fas fa-mars text-primary mr-1"></i>
                                        Laki-laki
                                    @elseif ($item->jenis_kelamin === 'P')
                                        <i class="fas fa-venus mr-1" style="color:#db2777;"></i>
                                        Perempuan
                                    @else
                                        -
                                    @endif
                                </td>

                                <td style="white-space: nowrap;">
                                    <i class="fas fa-phone-alt text-muted mr-1" style="font-size:11px;"></i>
                                    {{ $item->no_hp ?: '-' }}
                                </td>

                                <td class="anggota-tanggal">
                                    {{ $item->tanggal_bergabung?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td class="text-center">
                                    @if ($item->status === 'aktif')
                                        <span class="anggota-status aktif">
                                            <i class="fas fa-circle"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="anggota-status nonaktif">
                                            <i class="fas fa-circle"></i>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="anggota-actions">

                                        <a
                                            href="{{ route('anggota.show', $item) }}"
                                            class="btn btn-detail-anggota"
                                            title="Lihat detail"
                                            aria-label="Lihat detail {{ $item->nama }}"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a
                                            href="{{ route('anggota.edit', $item) }}"
                                            class="btn btn-edit-anggota"
                                            title="Edit anggota"
                                            aria-label="Edit {{ $item->nama }}"
                                        >
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        <form
                                            action="{{ route('anggota.destroy', $item) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data anggota {{ $item->nama }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-hapus-anggota"
                                                title="Hapus anggota"
                                                aria-label="Hapus {{ $item->nama }}"
                                            >
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="anggota-empty">
                                    <i class="fas fa-folder-open d-block"></i>

                                    <h6>Data Anggota Tidak Ditemukan</h6>

                                    <p>
                                        @if (request()->filled('cari') || request()->filled('status'))
                                            Coba ubah kata kunci pencarian atau filter status.
                                        @else
                                            Belum ada data anggota yang terdaftar.
                                        @endif
                                    </p>

                                    @if (request()->filled('cari') || request()->filled('status'))
                                        <a href="{{ route('anggota.index') }}" class="btn btn-sm btn-outline-primary mt-3">
                                            <i class="fas fa-sync-alt mr-1"></i>
                                            Tampilkan Semua
                                        </a>
                                    @endif
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Informasi jumlah data dan pagination --}}
            <div class="anggota-table-footer">

                <div class="anggota-table-info">
                    Menampilkan
                    <strong>{{ $anggota->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $anggota->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $anggota->total() }}</strong>
                    anggota
                </div>

                <div class="anggota-pagination">
                    {{ $anggota->withQueryString()->links() }}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection