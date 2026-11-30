@extends('layouts.app')

@section('title', 'Laporan Angsuran')
@section('page-title', 'Laporan Angsuran')
@section('page-description', 'Rekap jadwal tagihan dan pembayaran angsuran pinjaman.')

@section('content')
<div class="container-fluid px-0">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-money-check-alt mr-2"></i> Laporan Angsuran</h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('laporan.angsuran') }}" class="row">
                <div class="col-md-3 mb-3">
                    <label>Tanggal Mulai Jatuh Tempo</label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Tanggal Akhir Jatuh Tempo</label>
                    <input type="date" name="tanggal_akhir" class="form-control"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach(['belum_bayar', 'sebagian', 'lunas', 'terlambat'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucwords(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>
                    <a href="{{ route('laporan.angsuran') }}" class="btn btn-secondary">Reset</a>
                </div>

                <div class="col-12 mb-3">
                    <a href="{{ route('laporan.angsuran.pdf', request()->query()) }}"
                       class="btn btn-danger mr-1"><i class="fas fa-file-pdf"></i> PDF</a>
                    <a href="{{ route('laporan.angsuran.excel', request()->query()) }}"
                       class="btn btn-success"><i class="fas fa-file-excel"></i> Excel</a>
                </div>
            </form>

            <div class="row">
                <div class="col-md-4">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ number_format($rekap->jumlah_transaksi ?? 0) }}</h3>
                            <p>Jumlah Angsuran</p>
                        </div>
                        <div class="icon"><i class="fas fa-list"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>Rp {{ number_format($rekap->total_tagihan ?? 0, 0, ',', '.') }}</h3>
                            <p>Total Tagihan</p>
                        </div>
                        <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>Rp {{ number_format($rekap->total_bayar ?? 0, 0, ',', '.') }}</h3>
                            <p>Total Dibayar</p>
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
                            <th>Jatuh Tempo</th>
                            <th>Anggota</th>
                            <th>Angsuran Ke</th>
                            <th>Pokok</th>
                            <th>Bunga</th>
                            <th>Total Tagihan</th>
                            <th>Total Dibayar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($item->jatuh_tempo)->format('d-m-Y') }}</td>
                                <td>{{ $item->pinjaman?->anggota?->nama ?? '-' }}</td>
                                <td>{{ $item->angsuran_ke }}</td>
                                <td>Rp {{ number_format($item->pokok ?? 0, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->bunga ?? 0, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->total_tagihan ?? 0, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->total_dibayar ?? 0, 0, ',', '.') }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $item->status)) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center">Data angsuran tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection