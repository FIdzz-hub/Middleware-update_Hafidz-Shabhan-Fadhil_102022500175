<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | My Gudang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="app-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                My Gudang
                <small>Sistem Inventaris</small>
            </div>

            <div class="sidebar-menu">
                <p class="menu-label">MENU UTAMA</p>

                <a href="{{ route('dashboard') }}"
                   class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <p class="menu-label mt-4">MANAJEMEN</p>

                <a href="{{ route('barang.index') }}"
                   class="menu-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    Katalog Barang
                </a>

                {{-- Sesuaikan link ini setelah route modul tersedia --}}
                <a href="#" class="menu-link">Data Vendor</a>
                <a href="#" class="menu-link">Zonasi & Rak</a>
                <a href="#" class="menu-link">Armada Gudang</a>
            </div>

            <div class="sidebar-footer">
                Sistem Inventaris<br>Gudang
            </div>
        </aside>

        <!-- AREA KONTEN -->
        <main class="main-area">

            <header class="topbar">
                <h6>@yield('page-title', 'Dashboard')</h6>

                <div class="topbar-user">
                    <span>
                        Hello, {{ auth()->user()->name ?? 'User' }} 👋
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-logout">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <section class="content-area">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

            </section>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
