<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Artisan Kopi')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .admin-nav-toggle {
            display: none;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 1.1rem;
            cursor: pointer;
            margin-bottom: 16px;
        }
        @media (max-width: 768px) {
            .admin-nav-toggle { display: inline-flex; align-items: center; gap: 6px; }
            .admin-sidebar {
                display: none;
                position: fixed;
                top: 0; left: 0; bottom: 0;
                width: 260px;
                z-index: 1000;
                box-shadow: 4px 0 20px rgba(0,0,0,0.3);
            }
            .admin-sidebar.open { display: block; }
            .admin-layout { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand"><x-icon name="cup" :size="20" /> Artisan<span>Kopi</span></div>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <x-icon name="chart" :size="17" /> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <x-icon name="box" :size="17" /> Pesanan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <x-icon name="cup" :size="17" /> Menu Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <x-icon name="folder" :size="17" /> Kategori
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
                    <x-icon name="qr" :size="17" /> QR Meja
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <x-icon name="gear" :size="17" /> Pengaturan
                </a>
            </li>
            <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 10px;">
                <a href="{{ route('home') }}" target="_blank">
                    <x-icon name="globe" :size="17" /> Lihat Website
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:rgba(255,255,255,0.8);padding:12px 24px;cursor:pointer;font-size:0.9rem;width:100%;text-align:left;display:flex;align-items:center;gap:8px;">
                        <x-icon name="logout" :size="17" /> Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="admin-content">
        <button class="admin-nav-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
            <x-icon name="menu" :size="20" /> Menu Admin
        </button>

        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error" style="margin-bottom: 20px;">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
