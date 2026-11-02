@extends('layouts.app')

@section('title', 'Data Simpanan')
@section('page-title', 'Data Simpanan')
@section('page-description', 'Kelola dan pantau transaksi simpanan anggota koperasi.')
@section('breadcrumb', 'Data Simpanan')

@section('content')

<style>
    /* Header */
    .simpanan-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .simpanan-heading-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #2563eb;
        background: #dbeafe;
        border-radius: 12px;
        font-size: 20px;
    }

    .simpanan-heading h5 {
        margin: 0 0 4px;
        color: #142b4a;
        font-size: 17px;
        font-weight: 700;
    }

    .simpanan-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* Statistik */
    .simpanan-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        height: 100%;
        min-height: 125px;
        padding: 21px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .simpanan-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .09);
    }

    .simpanan-stat-label {
        margin-bottom: 8px;
        color: #64748b;
        font-size: 13px;
    }

    .simpanan-stat h3 {
        margin: 0;
        color: #142b4a;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .simpanan-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 20px;
    }

    .simpanan-icon-green {
        color: #059669;
        background: #d1fae5;
    }

    .simpanan-icon-blue {
        color: #2563eb;
        background: #dbeafe;
    }

    .simpanan-icon-orange {
        color: #b45309;
        background: #fef3c7;
    }

    /* Panel utama */
    .simpanan-panel {
        margin-bottom: 22px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
    }

    .simpanan-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 22px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .simpanan-panel-body {
        padding: 22px;
    }

    /* Tombol tambah */
    .btn-tambah-simpanan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        color: #fff !important;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s ease;
    }

    .btn-tambah-simpanan:hover {
        color: #fff;
        background: #1d4ed8;
        border-color: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
    }

    /* Pencarian */
    .simpanan-filter {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }

    .simpanan-search {
        position: relative;
        width: 100%;
        max-width: 390px;
    }

    .simpanan-search i {
        position: absolute;
        top: 50%;
        left: 14px;
        color: #94a3b8;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .simpanan-search input {
        height: 42px;
        padding-left: 39px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
    }

    .simpanan-search input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .simpanan-search-info {
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Tabel */
    .simpanan-table-wrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .simpanan-table {
        width: 100%;
        margin: 0;
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }

    .simpanan-table thead th {
        padding: 15px 13px;
        color: #142b4a;
        background: #eff6ff;
        border-right: 1px solid #dbeafe;
        border-bottom: 2px solid #dbeafe;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }

    .simpanan-table thead th:last-child {
        border-right: 0;
    }

    .simpanan-table tbody td {
        padding: 14px 13px;
        color: #475569;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .simpanan-table tbody td:last-child {
        border-right: 0;
    }

    .simpanan-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .simpanan-table tbody tr:hover {
        background: #f8fbff;
    }

    .simpanan-nomor {
        color: #64748b;
        text-align: center;
    }

    .simpanan-nama {
        min-width: 145px;
        color: #142b4a;
        font-weight: 700;
    }

    .simpanan-sub {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 400;
    }

    .simpanan-jenis {
        display: inline-block;
        padding: 6px 9px;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .simpanan-nominal {
        color: #142b4a !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .simpanan-tanggal {
        white-space: nowrap;
    }

    /* Status */
    .simpanan-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .simpanan-badge i {
        font-size: 7px;
    }

    .badge-menunggu {
        color: #92400e;
        background: #fef3c7;
    }

    .badge-disetujui {
        color: #047857;
        background: #d1fae5;
    }

    .badge-ditolak {
        color: #b91c1c;
        background: #fee2e2;
    }

    .badge-status-lain {
        color: #475569;
        background: #f1f5f9;
    }

    /* Tombol aksi */
    .simpanan-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    .simpanan-actions .btn {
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

    .btn-detail-simpanan {
        color: #0284c7;
        background: #e0f2fe;
        border: 1px solid #bae6fd;
    }

    .btn-detail-simpanan:hover {
        color: #fff;
        background: #0284c7;
    }

    .btn-edit-simpanan {
        color: #b45309;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .btn-edit-simpanan:hover {
        color: #fff;
        background: #d97706;
    }

    .btn-hapus-simpanan {
        color: #dc2626;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    .btn-hapus-simpanan:hover {
        color: #fff;
        background: #dc2626;
    }

    .simpanan-disetujui-note {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #059669;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Tampilan kosong */
    .simpanan-empty {
        padding: 45px 20px !important;
        text-align: center;
    }

    .simpanan-empty-icon {
        margin-bottom: 12px;
        color: #94a3b8;
        font-size: 42px;
    }

    .simpanan-empty h6 {
        margin-bottom: 7px;
        color: #334155;
        font-size: 15px;
        font-weight: 700;
    }

    .simpanan-empty p {
        margin-bottom: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    /* Footer */
    .simpanan-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 18px;
    }

    .simpanan-footer-info {
        color: #64748b;
        font-size: 12px;
    }

    /* Notifikasi */
    .simpanan-alert {
        border: none;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .04);
    }

    @media (max-width: 767.98px) {
        .simpanan-panel-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 16px;
        }

        .simpanan-panel-body {
            padding: 14px;
        }

        .simpanan-filter {
            align-items: stretch;
            flex-direction: column;
        }

        .simpanan-search {
            max-width: 100%;
        }

        .simpanan-search-info {
            white-space: normal;
        }

        .simpanan-stat {
            padding: 16px;
        }

        .simpanan-stat h3 {
            font-size: 21px;
        }

        .simpanan-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="container-fluid px-0">

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show simpanan-alert" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show simpanan-alert" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show simpanan-alert" role="alert">
            <strong>
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Data belum berhasil diproses.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row mb-2">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="simpanan-stat">
                <div>
                    <div class="simpanan-stat-label">Total Simpanan Disetujui</div>
                    <h3>Rp {{ number_format((float) $totalSimpanan, 0, ',', '.') }}</h3>
                </div>

                <div class="simpanan-stat-icon simpanan-icon-green">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="simpanan-stat">
                <div>
                    <div class="simpanan-stat-label">Total Transaksi</div>
                    <h3>{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
                </div>

                <div class="simpanan-stat-icon simpanan-icon-blue">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="simpanan-stat">
                <div>
                    <div class="simpanan-stat-label">Transaksi Menunggu</div>
                    <h3>{{ number_format($totalMenunggu, 0, ',', '.') }}</h3>
                </div>

                <div class="simpanan-stat-icon simpanan-icon-orange">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Panel daftar simpanan --}}
    <div class="simpanan-panel">

        <div class="simpanan-panel-header">
            <div class="simpanan-heading">
                <div class="simpanan-heading-icon">
                    <i class="fas fa-money-check-alt"></i>
                </div>

                <div>
                    <h5>Daftar Transaksi Simpanan</h5>
                    <p>Kelola simpanan pokok, wajib, dan sukarela anggota.</p>
                </div>
            </div>

            <a href="{{ route('simpanan.create') }}" class="btn-tambah-simpanan">
                <i class="fas fa-plus"></i>
                Tambah Simpanan
            </a>
        </div>

        <div class="simpanan-panel-body">

            {{-- Pencarian --}}
            <div class="simpanan-filter">
                <div class="simpanan-search">
                    <i class="fas fa-search"></i>

                    <input
                        type="search"
                        id="cariSimpanan"
                        class="form-control"
                        placeholder="Cari anggota, jenis, nominal, atau status..."
                        aria-label="Cari transaksi simpanan"
                    >
                </div>

                <div class="simpanan-search-info" id="jumlahTransaksi">
                    Menampilkan {{ $simpanan->count() }} transaksi.
                </div>
            </div>

            {{-- Tabel transaksi --}}
            <div class="simpanan-table-wrap">
                <table class="simpanan-table" id="tabelSimpanan">

                    <thead>
                        <tr>
                            <th class="text-center" style="width:55px;">No.</th>
                            <th>Anggota</th>
                            <th>Jenis Simpanan</th>
                            <th>Nominal</th>
                            <th>Tanggal Transaksi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="min-width:135px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($simpanan as $item)

                            @php
                                $status = strtolower($item->status ?? 'menunggu');

                                $jenisLabel = [
                                    'pokok' => 'Simpanan Pokok',
                                    'wajib' => 'Simpanan Wajib',
                                    'sukarela' => 'Simpanan Sukarela',
                                ];

                                $badgeClass = match ($status) {
                                    'disetujui', 'berhasil' => 'badge-disetujui',
                                    'ditolak' => 'badge-ditolak',
                                    'menunggu' => 'badge-menunggu',
                                    default => 'badge-status-lain',
                                };

                                $statusLabel = match ($status) {
                                    'berhasil' => 'Berhasil',
                                    'disetujui' => 'Disetujui',
                                    'menunggu' => 'Menunggu',
                                    'ditolak' => 'Ditolak',
                                    default => ucfirst($status),
                                };

                                $sudahDisetujui = in_array($status, ['disetujui', 'berhasil']);
                            @endphp

                            <tr class="baris-simpanan">

                                <td class="simpanan-nomor">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="simpanan-nama">
                                        {{ $item->anggota->nama ?? 'Anggota tidak ditemukan' }}
                                    </div>

                                    <div class="simpanan-sub">
                                        <i class="fas fa-id-card mr-1"></i>
                                        {{ $item->anggota->no_anggota ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="simpanan-jenis">
                                        {{ $jenisLabel[$item->jenis] ?? ucfirst($item->jenis) }}
                                    </span>
                                </td>

                                <td class="simpanan-nominal">
                                    Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                                </td>

                                <td class="simpanan-tanggal">
                                    {{ $item->tanggal_transaksi?->format('d-m-Y H:i') ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <span class="simpanan-badge {{ $badgeClass }}">
                                        <i class="fas fa-circle"></i>
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="simpanan-actions">

                                        {{-- Detail --}}
                                        <a
                                            href="{{ route('simpanan.show', $item) }}"
                                            class="btn btn-detail-simpanan"
                                            title="Lihat detail"
                                            aria-label="Detail transaksi"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- Edit hanya jika belum disetujui --}}
                                        @if (in_array($status, ['menunggu', 'ditolak']))
                                            <a
                                                href="{{ route('simpanan.edit', $item) }}"
                                                class="btn btn-edit-simpanan"
                                                title="Edit transaksi"
                                                aria-label="Edit transaksi"
                                            >
                                                <i class="fas fa-pen"></i>
                                            </a>
                                        @endif

                                        {{-- Hapus hanya jika belum disetujui --}}
                                        @if (!$sudahDisetujui)
                                            <form
                                                action="{{ route('simpanan.destroy', $item) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus transaksi simpanan ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-hapus-simpanan"
                                                    title="Hapus transaksi"
                                                    aria-label="Hapus transaksi"
                                                >
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="simpanan-disetujui-note" title="Transaksi telah disetujui">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr id="barisKosong">
                                <td colspan="7" class="simpanan-empty">
                                    <div class="simpanan-empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>

                                    <h6>Belum Ada Transaksi Simpanan</h6>

                                    <p>
                                        Data transaksi simpanan anggota akan ditampilkan di sini.
                                    </p>

                                    <a href="{{ route('simpanan.create') }}" class="btn-tambah-simpanan mt-3">
                                        <i class="fas fa-plus"></i>
                                        Tambah Simpanan Pertama
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                        <tr id="hasilTidakDitemukan" style="display:none;">
                            <td colspan="7" class="simpanan-empty">
                                <div class="simpanan-empty-icon">
                                    <i class="fas fa-search"></i>
                                </div>

                                <h6>Transaksi Tidak Ditemukan</h6>

                                <p>Coba gunakan kata kunci pencarian yang berbeda.</p>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="simpanan-footer">
                <div class="simpanan-footer-info" id="infoTransaksi">
                    Menampilkan {{ $simpanan->count() }} transaksi simpanan.
                </div>
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('cariSimpanan');
    const tabel = document.getElementById('tabelSimpanan');
    const jumlahTransaksi = document.getElementById('jumlahTransaksi');
    const infoTransaksi = document.getElementById('infoTransaksi');
    const hasilTidakDitemukan = document.getElementById('hasilTidakDitemukan');
    const barisKosong = document.getElementById('barisKosong');

    if (!input || !tabel) {
        return;
    }

    input.addEventListener('input', function () {
        const kataKunci = this.value.toLowerCase().trim();

        const baris = Array.from(
            tabel.querySelectorAll('tbody tr.baris-simpanan')
        );

        let jumlahTampil = 0;

        baris.forEach(function (tr) {
            const cocok = tr.textContent.toLowerCase().includes(kataKunci);

            tr.style.display = cocok ? '' : 'none';

            if (cocok) {
                jumlahTampil++;
            }
        });

        if (hasilTidakDitemukan) {
            hasilTidakDitemukan.style.display =
                baris.length > 0 && jumlahTampil === 0 ? '' : 'none';
        }

        if (barisKosong && baris.length > 0) {
            barisKosong.style.display = 'none';
        }

        const teks = 'Menampilkan ' + jumlahTampil +
            ' dari ' + baris.length + ' transaksi.';

        if (jumlahTransaksi) {
            jumlahTransaksi.textContent = teks;
        }

        if (infoTransaksi) {
            infoTransaksi.textContent = teks;
        }
    });
});
</script>

@endsection