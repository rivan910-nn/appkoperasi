```php
@extends('layouts.app')

@section('page-title', 'Detail Pinjaman')
@section('page-description', 'Informasi lengkap pengajuan pinjaman anggota.')

@section('content')

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-file-invoice-dollar mr-2"></i>
            Detail Pengajuan Pinjaman
        </h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">
            <tr>
                <th width="30%">Nama Anggota</th>
                <td>{{ $pinjaman->anggota?->nama ?? '-' }}</td>
            </tr>

            <tr>
                <th>Jumlah Pengajuan</th>
                <td>
                    <strong class="text-primary">
                        Rp {{ number_format($pinjaman->jumlah_pengajuan, 0, ',', '.') }}
                    </strong>
                </td>
            </tr>

            <tr>
                <th>Jumlah Disetujui</th>
                <td>
                    @if($pinjaman->jumlah_disetujui !== null)
                        Rp {{ number_format($pinjaman->jumlah_disetujui, 0, ',', '.') }}
                    @else
                        <span class="text-muted">Belum disetujui</span>
                    @endif
                </td>
            </tr>

            <tr>
                <th>Bunga</th>
                <td>{{ $pinjaman->bunga_persen }}%</td>
            </tr>

            <tr>
                <th>Tenor</th>
                <td>{{ $pinjaman->tenor_bulan }} Bulan</td>
            </tr>

            <tr>
                <th>Tujuan</th>
                <td>{{ $pinjaman->tujuan }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    <span class="badge badge-info">
                        {{ ucfirst($pinjaman->status) }}
                    </span>
                </td>
            </tr>

            <tr>
                <th>Pengurus</th>
                <td>{{ $pinjaman->pengurus?->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Catatan Persetujuan</th>
                <td>{{ $pinjaman->catatan_persetujuan ?? '-' }}</td>
            </tr>
        </table>

        <hr>

        {{-- FORM PERSETUJUAN --}}
        @if($pinjaman->status === 'diajukan')

            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-circle mr-2"></i>
                        Persetujuan Pinjaman
                    </h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('pinjaman.approve', $pinjaman->id) }}"
                          method="POST"
                          class="mb-3">

                        @csrf

                        <div class="form-group">
                            <label>Jumlah yang Disetujui (Rp)</label>

                            <input type="number"
                                   name="jumlah_disetujui"
                                   id="jumlah_disetujui"
                                   class="form-control"
                                   value="{{ old('jumlah_disetujui', $pinjaman->jumlah_pengajuan) }}"
                                   min="1"
                                   max="{{ $pinjaman->jumlah_pengajuan }}"
                                   step="0.01"
                                   required>

                            <small class="text-muted">
                                Jumlah otomatis mengikuti pengajuan.
                                Admin dapat mengubah nominal jika diperlukan.
                            </small>

                            @error('jumlah_disetujui')
                                <div class="text-danger mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Catatan Persetujuan</label>

                            <textarea name="catatan_persetujuan"
                                      class="form-control"
                                      rows="2">{{ old('catatan_persetujuan') }}</textarea>
                        </div>

                        <button type="submit"
                                class="btn btn-success"
                                onclick="return confirm('Setujui pengajuan pinjaman ini?')">

                            <i class="fas fa-check"></i>
                            Setujui Pinjaman
                        </button>

                    </form>

                </div>
            </div>

            {{-- FORM PENOLAKAN --}}
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-times-circle mr-2"></i>
                        Penolakan Pinjaman
                    </h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('pinjaman.reject', $pinjaman->id) }}"
                          method="POST"
                          class="mb-3">

                        @csrf

                        <div class="form-group">
                            <label>Alasan Penolakan</label>

                            <textarea name="catatan_persetujuan"
                                      class="form-control"
                                      rows="2"
                                      required>{{ old('catatan_persetujuan') }}</textarea>
                        </div>

                        <button type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Tolak pengajuan pinjaman ini?')">

                            <i class="fas fa-times"></i>
                            Tolak Pinjaman
                        </button>

                    </form>

                </div>
            </div>

        @endif

        {{-- FORM PENCAIRAN --}}
        @if($pinjaman->status === 'disetujui')

            <form action="{{ route('pinjaman.disburse', $pinjaman->id) }}"
                  method="POST"
                  class="mb-3">

                @csrf

                <button type="submit"
                        class="btn btn-primary"
                        onclick="return confirm('Cairkan pinjaman ini?')">

                    <i class="fas fa-money-bill-wave"></i>
                    Cairkan Pinjaman
                </button>

            </form>

        @endif

        {{-- FORM PELUNASAN --}}
        @if($pinjaman->status === 'dicairkan')

            {{-- Fitur pelunasan dapat ditambahkan di sini --}}

        @endif

        {{-- FORM PEMBATALAN --}}
        @if(in_array($pinjaman->status, ['diajukan', 'disetujui']))

            <form action="{{ route('pinjaman.cancel', $pinjaman->id) }}"
                  method="POST"
                  class="mb-3">

                @csrf

                <button type="submit"
                        class="btn btn-secondary"
                        onclick="return confirm('Batalkan pengajuan ini?')">

                    <i class="fas fa-ban"></i>
                    Batalkan Pinjaman
                </button>

            </form>

        @endif

        @if(in_array($pinjaman->status, ['dicairkan', 'lunas']))

            <a href="{{ route('laporan.kartu', $pinjaman->id) }}"
            class="btn btn-danger"
            target="_blank">

                <i class="fas fa-file-pdf"></i>
                Cetak Kartu Angsuran

            </a>

        @endif
        <hr>
        
        <a href="{{ route('pinjaman.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

    </div>
</div>

@endsection
