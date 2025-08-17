<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SCM Application')</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bs-success-rgb: 25, 135, 84; /* Warna hijau utama Bootstrap */
            --sidebar-width: 280px;
        }
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f7f6;
        }
        .wrapper {
            display: flex;
            width: 100%;
        }
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #1a2e21; /* Warna hijau sangat gelap */
            color: #fff;
            transition: all 0.3s;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: #122017;
        }
        #sidebar .nav-link {
            padding: 10px 20px;
            font-size: 1.1em;
            color: #adb5bd;
            border-left: 3px solid transparent;
        }
        #sidebar .nav-link:hover {
            background: #2c4a38;
            color: #fff;
            border-left-color: #198754;
        }
        #sidebar .nav-link.active {
            color: #fff;
            background: #243e2e;
            border-left-color: #20c997;
        }
        #content {
            width: calc(100% - var(--sidebar-width));
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3><i class="bi bi-box-seam-fill"></i>Prima</h3>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"> <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}"> <i class="bi bi-box-fill me-2"></i> Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}" href="{{ route('supplier.index') }}"> <i class="bi bi-truck me-2"></i> Supplier</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pembelian.*') ? 'active' : '' }}" href="{{ route('pembelian.index') }}"> <i class="bi bi-cart-check-fill me-2"></i> Pembelian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gudang.*') ? 'active' : '' }}" href="{{ route('gudang.index') }}"> <i class="bi bi-house-door-fill me-2"></i> Gudang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('stok.*') ? 'active' : '' }}" href="{{ route('stok.index') }}"> <i class="bi bi-clipboard2-data-fill me-2"></i> Stok</a>
                </li>
            </ul>
        </nav>

        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded mb-4 shadow-sm">
                <div class="container-fluid">
                    {{-- Tombol untuk hide/show sidebar (opsional, untuk nanti) --}}
                    <button type="button" id="sidebarCollapse" class="btn btn-success">
                        <i class="bi bi-list"></i>
                    </button>
                    {{-- Menu Pengguna di kanan --}}
                    <div class="ms-auto">
                        @auth
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                            Log Out
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        @endauth
                    </div>
                </div>
            </nav>

            {{-- Di sinilah konten unik setiap halaman akan ditampilkan --}}
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>