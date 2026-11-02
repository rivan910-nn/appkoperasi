@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('page-description', 'Kelola akun pengguna dan hak akses sistem KoperasiKu.')

@section('content')

<style>
    .user-page {
        color: #243247;
    }

    .user-stat {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        padding: 21px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .user-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(30, 41, 59, .08);
    }

    .user-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .user-stat-label {
        color: #748094;
        font-size: 13px;
        font-weight: 500;
    }

    .user-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .user-stat-value {
        color: #172033;
        font-size: 27px;
        font-weight: 750;
        margin-top: 13px;
        margin-bottom: 4px;
    }

    .user-stat-note {
        color: #8791a2;
        font-size: 12px;
        margin: 0;
    }

    .user-icon-blue {
        background: #e8f0ff;
        color: #2563eb;
    }

    .user-icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .user-icon-red {
        background: #fee2e2;
        color: #dc2626;
    }

    .user-icon-purple {
        background: #eee5ff;
        color: #6941c6;
    }

    .user-panel {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .05);
        overflow: hidden;
    }

    .user-panel-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }

    .user-panel-header h5 {
        color: #172033;
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .user-panel-header p {
        color: #8791a2;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .user-panel-body {
        padding: 24px;
    }

    .user-btn-primary {
        background: #1e3a8a;
        border: 1px solid #1e3a8a;
        color: #fff;
        border-radius: 9px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .user-btn-primary:hover,
    .user-btn-primary:focus {
        background: #172d6b;
        border-color: #172d6b;
        color: #fff;
    }

    .user-filter {
        background: #f8fafc;
        border: 1px solid #e7ebf2;
        border-radius: 12px;
        padding: 17px;
    }

    .user-filter label {
        color: #475467;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .user-filter-control {
        background: #fff;
        border: 1px solid #e1e7ef;
        border-radius: 9px;
        height: 40px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .user-filter-control:focus {
        border-color: #93b4f5;
    }

    .user-table {
        margin-bottom: 0;
        color: #344054;
    }

    .user-table thead th {
        background: #f5f7fb;
        color: #667085;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
        padding: 15px 13px;
        border-top: 1px solid #edf0f5;
        border-bottom: 1px solid #e4e9f1;
        vertical-align: middle;
    }

    .user-table tbody td {
        padding: 14px 13px;
        font-size: 13px;
        border-color: #edf0f5;
        vertical-align: middle;
    }

    .user-table tbody tr {
        transition: background .15s ease;
    }

    .user-table tbody tr:hover {
        background: #f8faff;
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e5edff;
        color: #3159b7;
        font-size: 14px;
        font-weight: 750;
        flex-shrink: 0;
    }

    .user-name {
        color: #172033;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .user-subtitle {
        color: #8791a2;
        font-size: 11px;
        margin-top: 4px;
    }

    .user-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .user-active {
        background: #d9f8e7;
        color: #157347;
    }

    .user-inactive {
        background: #ffe1e1;
        color: #b42318;
    }

    .role-admin {
        background: #eee5ff;
        color: #6941c6;
    }

    .role-pengurus {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .role-bendahara {
        background: #fff0d9;
        color: #a15c00;
    }

    .role-anggota {
        background: #e7f5ed;
        color: #247348;
    }

    .role-default {
        background: #eef2f6;
        color: #475467;
    }

    .user-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }

    .user-action {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        text-decoration: none !important;
        border: 0;
        padding: 0;
        margin: 2px;
        transition: transform .15s ease, filter .15s ease;
    }

    .user-action:hover {
        filter: brightness(.96);
        transform: translateY(-1px);
    }

    .user-action-detail {
        color: #2563eb;
        background: #eff6ff;
    }

    .user-action-edit {
        color: #a16207;
        background: #fef3c7;
    }

    .user-action-delete {
        color: #dc2626;
        background: #fee2e2;
    }

    .user-empty {
        text-align: center;
        padding: 45px 15px !important;
        color: #8791a2;
    }

    .user-empty-icon {
        width: 62px;
        height: 62px;
        margin: 0 auto 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: #f1f5f9;
        color: #94a3b8;
        font-size: 25px;
    }

    .user-pagination {
        padding: 18px 24px;
        border-top: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .user-pagination-info {
        color: #8791a2;
        font-size: 12px;
        margin: 0;
    }

    .user-pagination .pagination {
        margin: 0;
    }

    .user-pagination .page-link {
        color: #1e3a8a;
        border-color: #e5eaf2;
        font-size: 12px;
    }

    .user-pagination .page-item.active .page-link {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }

    .user-alert {
        border: none;
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .user-panel-header {
            padding: 18px 15px;
        }

        .user-panel-body {
            padding: 15px;
        }

        .user-pagination {
            padding: 15px;
        }

        .user-stat {
            padding: 16px;
        }

        .user-stat-value {
            font-size: 23px;
        }
    }
</style>

@php
    $totalUser = \App\Models\User::count();

    $totalAktif = \App\Models\User::where('is_active', true)->count();

    $totalNonaktif = \App\Models\User::where('is_active', false)->count();

    $totalAdmin = \App\Models\User::where('role', 'admin')->count();
@endphp

<div class="container-fluid px-0 user-page">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show user-alert" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show user-alert" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row mb-4">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="user-stat">
                <div class="user-stat-top">
                    <span class="user-stat-label">Total User</span>
                    <div class="user-stat-icon user-icon-blue">
                        <i class="fas fa-users"></i>
                    </div>
                </div>

                <div class="user-stat-value">
                    {{ number_format($totalUser, 0, ',', '.') }}
                </div>

                <p class="user-stat-note">Seluruh akun pengguna</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="user-stat">
                <div class="user-stat-top">
                    <span class="user-stat-label">User Aktif</span>
                    <div class="user-stat-icon user-icon-green">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>

                <div class="user-stat-value">
                    {{ number_format($totalAktif, 0, ',', '.') }}
                </div>

                <p class="user-stat-note">Akun berstatus aktif</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="user-stat">
                <div class="user-stat-top">
                    <span class="user-stat-label">User Nonaktif</span>
                    <div class="user-stat-icon user-icon-red">
                        <i class="fas fa-user-slash"></i>
                    </div>
                </div>

                <div class="user-stat-value">
                    {{ number_format($totalNonaktif, 0, ',', '.') }}
                </div>

                <p class="user-stat-note">Akun berstatus nonaktif</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="user-stat">
                <div class="user-stat-top">
                    <span class="user-stat-label">Administrator</span>
                    <div class="user-stat-icon user-icon-purple">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                <div class="user-stat-value">
                    {{ number_format($totalAdmin, 0, ',', '.') }}
                </div>

                <p class="user-stat-note">Akun dengan role admin</p>
            </div>
        </div>

    </div>

    {{-- Panel daftar pengguna --}}
    <div class="user-panel">

        <div class="user-panel-header">
            <div>
                <h5>
                    <i class="fas fa-users text-primary mr-2"></i>
                    Daftar Pengguna
                </h5>
                <p>Kelola informasi akun, role, dan status pengguna.</p>
            </div>

            <a href="{{ route('users.create') }}" class="btn user-btn-primary">
                <i class="fas fa-plus mr-1"></i>
                Tambah User
            </a>
        </div>

        <div class="user-panel-body">

            {{-- Pencarian dan filter --}}
            <form method="GET"
                  action="{{ route('users.index') }}"
                  class="user-filter mb-4">

                <div class="row">

                    <div class="col-lg-5 col-md-6 mb-3 mb-lg-0">
                        <label for="search-user">
                            <i class="fas fa-search mr-1"></i>
                            Cari Pengguna
                        </label>

                        <input
                            id="search-user"
                            type="text"
                            name="search"
                            class="form-control user-filter-control"
                            placeholder="Masukkan nama atau email..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                        <label for="filter-role">
                            <i class="fas fa-user-tag mr-1"></i>
                            Filter Role
                        </label>

                        <select id="filter-role"
                                name="role"
                                class="form-control user-filter-control">
                            <option value="">Semua Role</option>

                            @foreach (['admin', 'pengurus', 'bendahara', 'anggota'] as $role)
                                <option value="{{ $role }}"
                                    {{ request('role') === $role ? 'selected' : '' }}>
                                    {{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        <label class="d-none d-lg-block">&nbsp;</label>

                        <button type="submit" class="btn user-btn-primary mr-1">
                            <i class="fas fa-search mr-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('users.index') }}"
                           class="btn btn-outline-secondary"
                           style="border-radius:9px;font-size:13px;padding:9px 15px;">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>

            {{-- Tabel pengguna --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover user-table">

                    <thead>
                        <tr>
                            <th style="width:60px;">No.</th>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-center" style="width:140px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $item)

                            @php
                                $nama = trim($item->name ?? '');

                                $inisial = collect(explode(' ', $nama))
                                    ->filter()
                                    ->take(2)
                                    ->map(function ($kata) {
                                        return mb_strtoupper(mb_substr($kata, 0, 1));
                                    })
                                    ->implode('');

                                $roleClass = match ($item->role) {
                                    'admin' => 'role-admin',
                                    'pengurus' => 'role-pengurus',
                                    'bendahara' => 'role-bendahara',
                                    'anggota' => 'role-anggota',
                                    default => 'role-default',
                                };
                            @endphp

                            <tr>
                                <td>
                                    {{ ($users->firstItem() ?? 1) + $loop->index }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">

                                        <div class="user-avatar mr-3">
                                            {{ $inisial ?: '?' }}
                                        </div>

                                        <div>
                                            <div class="user-name">
                                                {{ $item->name }}
                                            </div>

                                            <div class="user-subtitle">
                                                ID User: {{ $item->id }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    {{ $item->email }}
                                </td>

                                <td>
                                    <span class="user-badge {{ $roleClass }}">
                                        {{ ucfirst($item->role ?? 'lainnya') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($item->is_active)
                                        <span class="user-badge user-active">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="user-badge user-inactive">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="user-actions">

                                        <a href="{{ route('users.show', $item) }}"
                                           class="user-action user-action-detail"
                                           title="Detail pengguna"
                                           aria-label="Detail pengguna">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('users.edit', $item) }}"
                                           class="user-action user-action-edit"
                                           title="Edit pengguna"
                                           aria-label="Edit pengguna">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if (auth()->id() !== $item->id)
                                            <form action="{{ route('users.destroy', $item) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="user-action user-action-delete"
                                                        title="Hapus pengguna"
                                                        aria-label="Hapus pengguna">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="user-empty">

                                    <div class="user-empty-icon">
                                        <i class="fas fa-users"></i>
                                    </div>

                                    <h6 class="font-weight-bold mb-2">
                                        Data User Belum Tersedia
                                    </h6>

                                    <p class="small mb-3">
                                        Belum ada pengguna yang sesuai dengan pencarian.
                                    </p>

                                    <a href="{{ route('users.create') }}"
                                       class="btn user-btn-primary">
                                        <i class="fas fa-plus mr-1"></i>
                                        Tambah User
                                    </a>

                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Pagination --}}
        <div class="user-pagination">

            <p class="user-pagination-info">
                @if ($users->total() > 0)
                    Menampilkan
                    <strong>{{ $users->firstItem() }}</strong>
                    sampai
                    <strong>{{ $users->lastItem() }}</strong>
                    dari
                    <strong>{{ $users->total() }}</strong>
                    pengguna.
                @else
                    Belum ada pengguna untuk ditampilkan.
                @endif
            </p>

            <div>
                {{ $users->withQueryString()->links() }}
            </div>

        </div>

    </div>

</div>

@endsection