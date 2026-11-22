<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Artisan Coffee')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">☕ Artisan<span>Admin</span></div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">☕ Products</a></li>
            <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">📁 Categories</a></li>
            <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">📦 Orders</a></li>
            <li><a href="{{ route('admin.qr.index') }}" class="{{ request()->routeIs('admin.qr.*') ? 'active' : '' }}">📱 QR Meja (6 Meja)</a></li>
            <li><a href="{{ route('home') }}">🌐 View Site</a></li>
            <li><form action="{{ route('logout') }}" method="POST"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" style="background:none;border:none;color:rgba(255,255,255,0.8);padding:12px 24px;cursor:pointer;font-size:0.9rem;width:100%;text-align:left">🚪 Logout</button></form></li>
        </ul>
    </aside>
    <main class="admin-content">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>