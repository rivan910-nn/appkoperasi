<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KoperasiKu') | AdminLTE</title>

    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- AdminLTE 3 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --navy: #142b4a;
            --navy-light: #1e3a5f;
            --blue: #2563eb;
            --blue-hover: #1d4ed8;
            --background: #f4f7fb;
            --border: #e2e8f0;
            --text: #334155;
        }

        body {
            font-family: 'Source Sans Pro', sans-serif;
            color: var(--text);
            background: var(--background);
        }

        .content-wrapper {
            background: var(--background) !important;
        }

        /* Navbar atas */
        .main-header {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .main-header .nav-link {
            color: #64748b;
        }

        .main-header .nav-link:hover {
            color: var(--blue);
        }

        /* Sidebar */
        .main-sidebar {
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-light) 100%) !important;
        }

        .main-sidebar .brand-link {
            display: flex !important;
            align-items: center;
            gap: 10px;
            min-height: 66px;
            padding: 12px 16px;
            color: #ffffff !important;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .4px;
            white-space: nowrap;
            overflow: hidden;
            border-bottom: 1px solid rgba(255,255,255,.12) !important;
        }

        .main-sidebar .brand-link .brand-image {
            float: none !important;
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            max-height: none;
            margin: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.15);
            border-radius: 10px;
            color: #ffffff;
            opacity: 1;
            font-size: 17px;
        }

        .main-sidebar .brand-link .brand-text {
            display: inline-block;
            color: #ffffff;
            font-weight: 700;
            white-space: nowrap;
        }

        .sidebar {
            padding-top: 8px;
        }

        /* Panel pengguna/admin - transparan, bukan kotak putih */
        .main-sidebar .sidebar .user-panel {
            display: flex !important;
            align-items: center !important;
            width: auto !important;
            min-height: 0 !important;
            margin: 12px 10px 16px !important;
            padding: 12px 8px 16px !important;
            background: transparent !important;
            background-color: transparent !important;
            border: 0 !important;
            border-bottom: 1px solid rgba(255,255,255,.15) !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            overflow: hidden !important;
            box-sizing: border-box;
        }

        .main-sidebar .sidebar .user-panel .image {
            flex: 0 0 42px;
            width: 42px;
            padding-left: 0 !important;
        }

        .main-sidebar .sidebar .user-panel .image > div {
            width: 38px !important;
            height: 38px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: rgba(255,255,255,.15) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 50% !important;
            box-shadow: none !important;
        }

        .main-sidebar .sidebar .user-panel .info {
            position: static !important;
            flex: 1 1 auto;
            min-width: 0;
            height: auto !important;
            margin: 0 !important;
            padding: 0 0 0 8px !important;
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            color: #ffffff !important;
            white-space: nowrap;
            overflow: hidden;
        }

        .main-sidebar .sidebar .user-panel .info a {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .main-sidebar .sidebar .user-panel .info small {
            display: block !important;
            margin-top: 4px !important;
            padding: 0 !important;
            background: transparent !important;
            color: #cbd5e1 !important;
            font-size: 12px;
        }

        /* Menu sidebar */
        .nav-sidebar .nav-header {
            padding: 16px 18px 8px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .nav-sidebar .nav-item > .nav-link {
            margin: 4px 10px;
            padding: 11px 13px;
            color: #dbeafe !important;
            border-radius: 9px;
            transition: background .2s ease, color .2s ease;
        }

        .nav-sidebar .nav-item > .nav-link .nav-icon {
            margin-right: 5px;
            font-size: 15px;
        }

        .nav-sidebar .nav-item > .nav-link:hover {
            background: rgba(255,255,255,.12) !important;
            color: #ffffff !important;
        }

        .nav-sidebar .nav-item > .nav-link.active {
            background: var(--blue) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0,0,0,.15);
        }

        .content-header {
            padding: 22px 20px 12px;
        }

        .content-header h1 {
            margin: 0;
            color: var(--navy);
            font-size: 25px;
            font-weight: 700;
        }

        .page-description {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .breadcrumb {
            padding: 8px 0 0;
            margin-bottom: 0;
            background: transparent;
            font-size: 13px;
        }

        .breadcrumb-item a {
            color: var(--blue);
            text-decoration: none;
        }

        .content {
            padding: 12px 20px 24px;
        }

        /* Kartu */
        .card {
            margin-bottom: 22px;
            border: 1px solid rgba(226,232,240,.8);
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15,23,42,.05);
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
        }

        .card-title {
            margin: 0;
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
        }

        .card-body {
            padding: 20px;
        }

        .card-footer {
            background: #ffffff;
            border-top: 1px solid var(--border);
        }

        /* Kartu statistik */
        .small-box {
            margin-bottom: 22px;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 16px rgba(15,23,42,.07);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .small-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(15,23,42,.12);
        }

        .small-box .inner {
            padding: 22px;
        }

        .small-box h3 {
            font-size: 30px;
            font-weight: 700;
        }

        .small-box p {
            font-size: 15px;
        }

        .small-box .icon > i {
            top: 20px;
            right: 15px;
            font-size: 60px;
            transition: transform .2s ease;
        }

        .small-box:hover .icon > i {
            transform: scale(1.08);
        }

        .small-box.bg-info {
            background: linear-gradient(135deg,#0284c7,#38bdf8) !important;
        }

        .small-box.bg-success {
            background: linear-gradient(135deg,#059669,#34d399) !important;
        }

        .small-box.bg-primary {
            background: linear-gradient(135deg,#4338ca,#818cf8) !important;
        }

        .small-box.bg-warning {
            background: linear-gradient(135deg,#d97706,#fbbf24) !important;
            color: #ffffff !important;
        }

        .small-box.bg-warning .icon {
            color: rgba(255,255,255,.25);
        }

        .small-box-footer {
            background: rgba(0,0,0,.09) !important;
        }

        /* Tombol */
        .btn {
            padding: 7px 14px;
            border-radius: 8px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: var(--blue-hover);
            border-color: var(--blue-hover);
        }

        /* Form */
        .form-control,
        .custom-select {
            min-height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: none;
        }

        .form-control:focus,
        .custom-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        label {
            color: var(--navy);
            font-weight: 600;
        }

        /* Tabel */
        .table-responsive {
            border-radius: 8px;
        }

        .table {
            margin-bottom: 0;
            background: #ffffff;
        }

        .table thead th {
            color: var(--navy);
            background: #eff6ff;
            border: 1px solid #d1d5db;
            border-bottom: 2px solid #dbeafe;
            font-weight: 700;
            white-space: nowrap;
        }

        .table td,
        .table th {
            padding: 12px 14px;
            vertical-align: middle;
            border: 1px solid #d1d5db;
        }

        .table tbody tr:hover {
            background: #f8fbff;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Alert dan pagination */
        .alert {
            border: none;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(15,23,42,.04);
        }

        .pagination .page-link {
            color: var(--blue);
            border-color: var(--border);
        }

        .pagination .page-item.active .page-link {
            color: #ffffff;
            background: var(--blue);
            border-color: var(--blue);
        }

        /* Dropdown */
        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(15,23,42,.1);
        }

        .dropdown-item {
            padding: 9px 16px;
        }

        .dropdown-item:hover {
            color: var(--blue);
            background: var(--background);
        }

        /* Footer */
        .main-footer {
            padding: 15px 20px;
            color: #64748b;
            background: #ffffff;
            border-top: 1px solid var(--border);
            font-size: 13px;
        }

        /* RESPONSIVE SIDEBAR:
           saat ditutup, logo dan panel admin ikut mengecil */
        .main-sidebar,
        .main-sidebar .brand-link,
        .main-sidebar .brand-image,
        .main-sidebar .brand-text,
        .main-sidebar .user-panel,
        .main-sidebar .user-panel .info {
            transition: all .3s ease;
        }

        @media (min-width: 992px) {
            .sidebar-mini.sidebar-collapse .main-sidebar .brand-link {
                justify-content: center;
                gap: 0;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .sidebar-mini.sidebar-collapse .main-sidebar .brand-text {
                display: none !important;
            }

            .sidebar-mini.sidebar-collapse .main-sidebar .brand-image {
                flex: 0 0 36px;
                margin: 0 !important;
            }

            .sidebar-mini.sidebar-collapse .main-sidebar .user-panel {
                justify-content: center;
                margin-left: 4px !important;
                margin-right: 4px !important;
                padding: 12px 0 !important;
                border-bottom-color: transparent !important;
            }

            .sidebar-mini.sidebar-collapse .main-sidebar .user-panel .image {
                flex: 0 0 38px;
                width: 38px;
                padding: 0 !important;
            }

            .sidebar-mini.sidebar-collapse .main-sidebar .user-panel .info {
                display: none !important;
            }
        }

        @media (max-width: 991.98px) {
            .main-sidebar {
                z-index: 1050;
            }

            .sidebar-mini.sidebar-collapse .main-sidebar .brand-link {
                justify-content: center;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .sidebar-mini.sidebar-collapse .main-sidebar .brand-text,
            .sidebar-mini.sidebar-collapse .main-sidebar .user-panel .info {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .content-header {
                padding: 18px 14px 8px;
            }

            .content-header h1 {
                font-size: 22px;
            }

            .content {
                padding: 10px 14px 20px;
            }

            .card-body {
                padding: 14px;
            }

            .card-header {
                padding: 14px;
            }

            .small-box .inner {
                padding: 18px;
            }

            .small-box h3 {
                font-size: 25px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar atas -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link"
                   data-widget="pushmenu"
                   href="#"
                   role="button"
                   aria-label="Buka atau tutup sidebar">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="fas fa-user-circle mr-1"></i>
                        {{ Auth::user()->name }}
                        <i class="fas fa-chevron-down ml-1" style="font-size:10px;"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <span class="dropdown-item-text text-muted">
                            <i class="fas fa-user-shield mr-2"></i>
                            {{ Auth::user()->role ?? 'Pengguna' }}
                        </span>

                        <div class="dropdown-divider"></div>

                        @if (Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <i class="fas fa-user-edit mr-2"></i>
                                Profil Saya
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </li>
            @endauth
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-image">
                <i class="fas fa-landmark"></i>
            </span>
            <span class="brand-text">KoperasiKu</span>
        </a>

        <div class="sidebar">
            <!-- Panel pengguna/admin -->
            @auth
                <div class="user-panel mt-3 pb-3 mb-3">
                    <div class="image">
                        <div>
                            <i class="fas fa-user"></i>
                        </div>
                    </div>

                    <div class="info">
                        <a href="{{ Route::has('profile.edit') ? route('profile.edit') : route('dashboard') }}">
                            {{ Auth::user()->name }}
                        </a>
                        <small>{{ Auth::user()->role ?? 'Pengguna' }}</small>
                    </div>
                </div>
            @endauth

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu"
                    data-accordion="false">

                    {{-- DASHBOARD --}}
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    {{-- ADMIN DAN PENGURUS --}}
                    @if(auth()->user()->hasAnyRole(['admin', 'pengurus']))

                        <li class="nav-header sidebar-section">MANAJEMEN KOPERASI</li>

                        <li class="nav-item">
                            <a href="{{ route('anggota.index') }}"
                            class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Data Anggota</p>
                            </a>
                        </li>

                        <li class="nav-header sidebar-section">TRANSAKSI KOPERASI</li>

                        <li class="nav-item">
                            <a href="{{ route('simpanan.index') }}"
                            class="nav-link {{ request()->routeIs('simpanan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-wallet"></i>
                                <p>Simpanan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('pinjaman.index') }}"
                            class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-hand-holding-usd"></i>
                                <p>Manajemen Pinjaman</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('angsuran.index') }}"
                            class="nav-link {{ request()->routeIs('angsuran.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-money-check-alt"></i>
                                <p>Manajemen Angsuran</p>
                            </a>
                        </li>

                        <li class="nav-header sidebar-section">LAPORAN</li>

                        <li class="nav-item has-treeview {{ request()->routeIs('laporan.*') ? 'menu-open' : '' }}">
                            <a href="#"
                            class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>
                                    Laporan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('laporan.pinjaman') }}"
                                    class="nav-link {{ request()->routeIs('laporan.pinjaman') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Laporan Pinjaman</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('laporan.simpanan') }}"
                                    class="nav-link {{ request()->routeIs('laporan.simpanan') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Laporan Simpanan</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('laporan.angsuran') }}"
                                    class="nav-link {{ request()->routeIs('laporan.angsuran') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Laporan Angsuran</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    {{-- ADMIN SAJA --}}
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-header sidebar-section">PENGATURAN SISTEM</li>

                        <li class="nav-item">
                            <a href="{{ route('users.index') }}"
                            class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-cog"></i>
                                <p>Manajemen User</p>
                            </a>
                        </li>
                    @endif

                    {{-- USER --}}
                    @if(auth()->user()->role === 'user')
                        <li class="nav-header sidebar-section">AREA ANGGOTA</li>
                        <li class="nav-item">
                            <span class="nav-link">
                                <i class="nav-icon fas fa-info-circle"></i>
                                <p>Akses anggota akan ditambahkan setelah relasi akun ditentukan</p>
                            </span>
                        </li>
                    @endif

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Konten utama -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-8">
                        <h1>@yield('page-title', 'Dashboard')</h1>

                        @hasSection('page-description')
                            <p class="page-description">@yield('page-description')</p>
                        @endif
                    </div>

                    <div class="col-sm-4">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">
                                    <i class="fas fa-home mr-1"></i>
                                    Beranda
                                </a>
                            </li>

                            @if (!request()->routeIs('dashboard'))
                                <li class="breadcrumb-item active">
                                    @if (trim($__env->yieldContent('breadcrumb')) !== '')
                                        @yield('breadcrumb')
                                    @else
                                        @yield('page-title', 'Halaman')
                                    @endif
                                </li>
                            @endif
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Periksa kembali data yang kamu masukkan.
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

                @yield('content')
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <strong>
                    <span style="color:#2563eb;">M RIVAN</span>.
                </strong>
                (2430407023).
            </div>

            <div class="mt-1 mt-sm-0">
                <i class="fas fa-shield-alt mr-1"></i>
                Sistem Informasi Koperasi
                <span class="ml-2 badge badge-primary">v1.0</span>
            </div>
        </div>
    </footer>
</div>

<!-- JavaScript: urutan penting untuk AdminLTE 3 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

@stack('scripts')

</body>
</html>
