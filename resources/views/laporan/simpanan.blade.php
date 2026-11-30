@extends('layouts.app')

@section('title', 'Laporan Simpanan')
@section('page-title', 'Laporan Simpanan')
@section('page-description', 'Rekap transaksi simpanan anggota koperasi.')

@section('content')
<div class="container-fluid px-0">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-wallet mr-2"></i> Laporan Simpanan</h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('laporan.simpanan') }}" class="row">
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
                        @foreach(['menunggu', 'terverifikasi', 'ditolak', 'dibatalkan'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Jenis Simpanan</label>
                    <select name="jenis" class="form-control">
                        <option value="">Semua Jenis</option>
                        @foreach(['pokok', 'wajib', 'sukarela'] as $jenis)
                            <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>
                                {{ ucfirst($jenis) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>
                    <a href="{{ route('laporan.simpanan') }}" class="btn btn-secondary mr-2">Reset</a>
                    <a href="{{ route('laporan.simpanan.pdf', request()->query()) }}"
                       class="btn btn-danger mr-1"><i class="fas fa-file-pdf"></i> PDF</a>
                    <a href="{{ route('laporan.simpanan.excel', request()->query()) }}"
                       class="btn btn-success"><i class="fas fa-file-excel"></i> Excel</a>
                </div>
            </form>

            <div class="row">
                <div class="col-md-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ number_format($rekap->jumlah_transaksi ?? 0) }}</h3>
                            <p>Transaksi Terverifikasi</p>
                        </div>
                        <div class="icon"><i class="fas fa-wallet"></i></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>Rp {{ number_format($rekap->total_simpanan ?? 0, 0, ',', '.') }}</h3>
                            <p>Total Penerimaan Simpanan</p>
                        </div>
                        <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="bg-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}</td>
                                <td>{{ $item->anggota?->no_anggota ?? '-' }}</td>
                                <td>{{ $item->anggota?->nama ?? '-' }}</td>
                                <td>{{ ucfirst($item->jenis) }}</td>
                                <td>Rp {{ number_format($item->nominal ?? 0, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($item->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Data simpanan tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection