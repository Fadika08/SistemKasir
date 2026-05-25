<!doctype html>
<html lang="en"
      data-layout="horizontal"
      data-layout-style=""
      data-layout-position="fixed"
      data-topbar="light">

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Sistem Kasir')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    {{-- Plugin CSS --}}
    <link href="{{ asset('assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- Layout config JS --}}
    <script src="{{ asset('assets/js/layout.js') }}"></script>

    {{-- Bootstrap CSS --}}
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- Icons CSS --}}
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- App CSS --}}
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- Custom CSS --}}
    <link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body>

<div id="layout-wrapper">

    {{-- TOPBAR --}}
    <header id="page-topbar">
        <div class="layout-width">
            <div class="navbar-header">

                <div class="d-flex">
                    {{-- LOGO --}}
                    <div class="navbar-brand-box horizontal-logo">
                        <a href="{{ route('pos.index') }}" class="logo logo-dark">
                            <span class="logo-sm">
                                <strong>SK</strong>
                            </span>
                            <span class="logo-lg">
                                <strong>Sistem Kasir</strong>
                            </span>
                        </a>

                        <a href="{{ route('pos.index') }}" class="logo logo-light">
                            <span class="logo-sm">
                                <strong>SK</strong>
                            </span>
                            <span class="logo-lg">
                                <strong>Sistem Kasir</strong>
                            </span>
                        </a>
                    </div>

                    <button type="button"
                            class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                            id="topnav-hamburger-icon">
                        <span class="hamburger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>

                <div class="d-flex align-items-center">

                    {{-- FULLSCREEN --}}
                    <div class="ms-1 header-item d-none d-sm-flex">
                        <button type="button"
                                class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                                data-toggle="fullscreen">
                            <i class="bx bx-fullscreen fs-22"></i>
                        </button>
                    </div>

                    {{-- DARK MODE --}}
                    <div class="ms-1 header-item d-none d-sm-flex">
                        <button type="button"
                                class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                            <i class="bx bx-moon fs-22"></i>
                        </button>
                    </div>

                    {{-- USER --}}
                    @auth
                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button"
                                    class="btn"
                                    id="page-header-user-dropdown"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <span class="rounded-circle header-profile-user d-flex align-items-center justify-content-center bg-primary text-white">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>

                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-semibold user-name-text">
                                            {{ auth()->user()->name }}
                                        </span>
                                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">
                                            {{ strtoupper(auth()->user()->role) }}
                                        </span>
                                    </span>
                                </span>
                            </button>

                            <div class="dropdown-menu dropdown-menu-end">
                                <h6 class="dropdown-header">
                                    Halo, {{ auth()->user()->name }}
                                </h6>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                </div>
            </div>
        </div>
    </header>

    {{-- MENU --}}
    <div class="app-menu navbar-menu">
        <div class="navbar-brand-box">
            <a href="{{ route('pos.index') }}" class="logo logo-dark">
                <span class="logo-sm"><strong>SK</strong></span>
                <span class="logo-lg"><strong>Sistem Kasir</strong></span>
            </a>

            <a href="{{ route('pos.index') }}" class="logo logo-light">
                <span class="logo-sm"><strong>SK</strong></span>
                <span class="logo-lg"><strong>Sistem Kasir</strong></span>
            </a>

            <button type="button"
                    class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                <i class="ri-record-circle-line"></i>
            </button>
        </div>

        <div id="scrollbar">
            <div class="container-fluid">

                <div id="two-column-menu"></div>

                <ul class="navbar-nav" id="navbar-nav">
                    <li class="menu-title">
                        <span>Menu</span>
                    </li>

                    @auth
                        {{-- KASIR --}}
                        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'kasir')
                            <li class="nav-item">
                                <a class="nav-link menu-link {{ request()->routeIs('pos.*') ? 'active' : '' }}"
                                   href="{{ route('pos.index') }}">
                                    <i class="ri-shopping-cart-2-line"></i>
                                    <span>Kasir / POS</span>
                                </a>
                            </li>
                        @endif

                        {{-- MASTER DATA --}}
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#sidebarMasterData"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="false"
                                   aria-controls="sidebarMasterData">
                                    <i class="ri-database-2-line"></i>
                                    <span>Master Data</span>
                                </a>

                                <div class="collapse menu-dropdown" id="sidebarMasterData">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="{{ route('categories.index') }}"
                                               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                                Kategori
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="{{ route('suppliers.index') }}"
                                               class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                                                Supplier
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="{{ route('products.index') }}"
                                               class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                                                Produk
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            {{-- STOK --}}
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#sidebarStock"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="false"
                                   aria-controls="sidebarStock">
                                    <i class="ri-archive-line"></i>
                                    <span>Stok</span>
                                </a>

                                <div class="collapse menu-dropdown" id="sidebarStock">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="{{ route('stocks.in.create') }}"
                                               class="nav-link {{ request()->routeIs('stocks.in.*') ? 'active' : '' }}">
                                                Stok Masuk
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif

                        {{-- LAPORAN --}}
                        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#sidebarReports"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="false"
                                   aria-controls="sidebarReports">
                                    <i class="ri-file-chart-line"></i>
                                    <span>Laporan</span>
                                </a>

                                <div class="collapse menu-dropdown" id="sidebarReports">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="{{ route('reports.sales') }}"
                                               class="nav-link {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                                                Laporan Penjualan
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="{{ route('reports.stocks') }}"
                                               class="nav-link {{ request()->routeIs('reports.stocks') ? 'active' : '' }}">
                                                Laporan Stok
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="{{ route('reports.stock-movements') }}"
                                               class="nav-link {{ request()->routeIs('reports.stock-movements') ? 'active' : '' }}">
                                                Riwayat Stok
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif
                    @endauth

                </ul>
            </div>
        </div>

        <div class="sidebar-background"></div>
    </div>

    {{-- CONTENT --}}
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                {{-- PAGE TITLE --}}
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">@yield('page-title', 'Dashboard')</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('pos.index') }}">Sistem Kasir</a>
                                    </li>
                                    <li class="breadcrumb-item active">
                                        @yield('page-title', 'Dashboard')
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ALERT SUCCESS --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- ALERT ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

            </div>
        </div>

        {{-- FOOTER --}}
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        {{ date('Y') }} © Sistem Kasir.
                    </div>
                    <div class="col-sm-6">
                        <div class="text-sm-end d-none d-sm-block">
                            Laravel POS Application
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

</div>

{{-- JAVASCRIPT --}}
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
<script src="{{ asset('assets/js/plugins.js') }}"></script>

{{-- Apexcharts --}}
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

{{-- Vector map --}}
<script src="{{ asset('assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
<script src="{{ asset('assets/libs/jsvectormap/maps/world-merc.js') }}"></script>

{{-- App JS --}}
<script src="{{ asset('assets/js/app.js') }}"></script>

@stack('scripts')

</body>
</html>
