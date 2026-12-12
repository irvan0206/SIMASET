<!DOCTYPE html>
<html lang="id" class="light-style layout-menu-fixed" data-theme="theme-default">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - SIMASET</title>

    {{-- Font Sneat --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Ikon --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}">

    {{-- CSS Sneat (samakan dengan yang sudah jalan di proyekmu) --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        {{-- ================= SIDEBAR ================= --}}
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <div class="app-brand demo">
                <a href="{{ route('dashboard') }}" class="app-brand-link">
                    <span class="app-brand-text demo menu-text fw-bold ms-2">SIMASET</span>
                </a>
            </div>

            <div class="menu-inner-shadow"></div>

            <ul class="menu-inner py-1">
                <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-home-circle"></i>
                        <div>Dashboard</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <a href="{{ route('categories.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-category"></i>
                        <div>Kategori Aset</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                    <a href="{{ route('locations.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-map"></i>
                        <div>Lokasi / Ruangan</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <a href="{{ route('suppliers.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-store"></i>
                        <div>Supplier</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('assets.*') ? 'active' : '' }}">
                    <a href="{{ route('assets.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-package"></i>
                        <div>Aset Inventaris</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
                    <a href="{{ route('maintenances.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-wrench"></i>
                        <div>Pemeliharaan</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-user"></i>
                        <div>Pengguna</div>
                    </a>
                </li>
            </ul>
        </aside>

        {{-- ================= HALAMAN ================= --}}
        <div class="layout-page">

            {{-- NAVBAR ATAS --}}
            <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                <div class="navbar-nav-right d-flex align-items-center w-100">
                    <span class="fw-semibold">Sistem Manajemen Inventaris &amp; Pemeliharaan Aset</span>

                    <ul class="navbar-nav flex-row align-items-center ms-auto">
                        <li class="nav-item navbar-dropdown dropdown-user dropdown">
                            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                <div class="avatar avatar-online">
                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <div class="dropdown-item">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar avatar-online">
                                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <span class="fw-semibold d-block">{{ Auth::user()->name }}</span>
                                                <small class="text-muted">{{ Auth::user()->email }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li><div class="dropdown-divider"></div></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bx bx-power-off me-2"></i>
                                            <span class="align-middle">Logout</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            {{-- KONTEN --}}
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">

                     @if (session('success'))
                        <x-alert type="success">{{ session('success') }}</x-alert>
                    @endif

                    @if (session('error'))
                        <x-alert type="danger">{{ session('error') }}</x-alert>
                    @endif

                    @yield('content')
                </div>

                {{-- FOOTER --}}
                <footer class="content-footer footer bg-footer-theme">
                    <div class="container-xxl py-3 text-center">
                        &copy; {{ date('Y') }} SIMASET
                    </div>
                </footer>
            </div>
        </div>
    </div>
</div>

{{-- JS Sneat (samakan dengan yang sudah jalan) --}}
<script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>