@extends('layouts.app')

@section('title', 'Laporan Pinjaman')
@section('page-title', 'Laporan Pinjaman')
@section('page-description', 'Rekap pengajuan dan persetujuan pinjaman anggota koperasi.')

@section('content')
<div class="container-fluid px-0">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar mr-2"></i> Laporan Pinjaman</h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('laporan.pinjaman') }}" class="row">
                <div class="col-md-3 mb-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach(['diajukan', 'disetujui', 'ditolak', 'dicairkan', 'lunas'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>
                    <a href="{{ route('laporan.pinjaman') }}" class="btn btn-secondary">Reset</a>
                </div>

                <div class="col-12 mb-3">
                    <a href="{{ route('laporan.pinjaman.pdf', request()->query()) }}"
                       class="btn btn-danger mr-1">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="{{ route('laporan.pinjaman.excel', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </form>

            <div class="row">
                <div class="col-md-4">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ number_format($rekap->jumlah_transaksi ?? 0) }}</h3>
                            <p>Jumlah Pinjaman</p>
                        </div>
                        <div class="icon"><i class="fas fa-file-alt"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>Rp {{ number_format($rekap->total_pengajuan ?? 0, 0, ',', '.') }}</h3>
                            <p>Total Pengajuan</p>
                        </div>
                        <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>Rp {{ number_format($rekap->total_disetujui ?? 0, 0, ',', '.') }}</h3>
                            <p>Total Disetujui</p>
                        </div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="bg-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Anggota</th>
                            <th>Pengajuan</th>
                            <th>Disetujui</th>
                            <th>Tenor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>{{ $item->created_at?->format('d-m-Y') }}</td>
                                <td>{{ $item->anggota?->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($item->jumlah_pengajuan ?? 0, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->jumlah_disetujui ?? 0, 0, ',', '.') }}</td>
                                <td>{{ $item->tenor_bulan ?? 0 }} bulan</td>
                                <td>{{ ucfirst($item->status ?? '-') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Data pinjaman tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection