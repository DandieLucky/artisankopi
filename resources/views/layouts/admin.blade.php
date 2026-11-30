<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Artisan Kopi')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .admin-nav-toggle { display: none; }
        .admin-backdrop { display: none; }

        @media (max-width: 768px) {
            .admin-nav-toggle {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: var(--primary);
                color: #fff;
                border: none;
                padding: 10px 16px;
                border-radius: 8px;
                font-size: 0.9rem;
                font-weight: 600;
                cursor: pointer;
                position: fixed;
                top: 12px;
                left: 12px;
                z-index: 1100;
                box-shadow: 0 4px 14px rgba(60, 36, 21, 0.25);
            }

            /* Drawer geser dari kiri, bukan appbar yang mendorong layout */
            .admin-sidebar {
                display: block;
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 250px;
                z-index: 1200;
                transform: translateX(-100%);
                transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.3);
                height: 100vh;
                overflow-y: auto;
            }

            .admin-sidebar.open { transform: translateX(0); }

            .admin-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.45);
                z-index: 1150;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.28s ease;
            }

            .admin-backdrop.open { opacity: 1; pointer-events: auto; }

            .admin-layout { grid-template-columns: 1fr; }

            .admin-content {
                padding: 68px 14px 28px;
                overflow-x: hidden;
            }

            .admin-header { margin-bottom: 18px; }
            .admin-header h1 { font-size: 1.3rem; line-height: 1.35; }
            .admin-header h1 .ico { width: 20px; height: 20px; }

            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)) !important;
                gap: 10px !important;
                margin-bottom: 22px !important;
            }

            .stat-card { padding: 14px 16px; }
            .stat-card .stat-value { font-size: 1.5rem !important; }
            .stat-card .stat-label { font-size: 0.76rem; }

            /* Tabel admin: bisa digeser horizontal, bukan memaksa halaman melebar */
            .admin-table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border-radius: 12px;
            }

            .admin-table { min-width: 640px; }
            .admin-table th, .admin-table td { padding: 10px 12px; font-size: 0.82rem; }
            .admin-table td img { width: 38px; height: 38px; }

            .admin-form { padding: 18px 16px; max-width: 100%; }

            /* Cegah iOS auto-zoom saat fokus input */
            input[type="text"], input[type="email"], input[type="password"],
            input[type="number"], input[type="search"], select, textarea {
                font-size: 16px !important;
            }

            /* Baris filter di daftar pesanan: tumpuk vertikal */
            .admin-content form[method="GET"] {
                flex-direction: column;
                align-items: stretch !important;
            }
            .admin-content form[method="GET"] select,
            .admin-content form[method="GET"] input { width: 100% !important; }

            .admin-table .btn { padding: 6px 10px; font-size: 0.76rem; white-space: nowrap; }

            /* Grid dua kolom di dalam konten admin jadi satu kolom */
            .admin-content [style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }

            .live-pill { font-size: 0.72rem; padding: 3px 9px; }
        }

        @media (max-width: 480px) {
            .admin-content { padding: 62px 10px 24px; }
            .admin-header h1 { font-size: 1.15rem; }
            .stats-grid { grid-template-columns: 1fr 1fr !important; }
            .stat-card .stat-value { font-size: 1.3rem !important; }
        }

        @media print {
            .admin-nav-toggle, .admin-backdrop, .admin-sidebar { display: none !important; }
            .admin-content { padding: 0 !important; }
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

    <div class="admin-backdrop" id="adminBackdrop"></div>

    <main class="admin-content">
        <button class="admin-nav-toggle" id="adminNavToggle" aria-label="Buka menu admin" aria-expanded="false">
            <x-icon name="menu" :size="20" /> Menu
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

<script>
(function () {
    const sidebar  = document.getElementById('adminSidebar');
    const toggle   = document.getElementById('adminNavToggle');
    const backdrop = document.getElementById('adminBackdrop');
    if (!sidebar || !toggle) return;

    function setOpen(open) {
        sidebar.classList.toggle('open', open);
        if (backdrop) backdrop.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = (open && window.innerWidth <= 768) ? 'hidden' : '';
    }

    toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('open')));
    if (backdrop) backdrop.addEventListener('click', () => setOpen(false));

    // Tutup drawer setelah memilih menu (di HP)
    sidebar.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => {
            if (window.innerWidth <= 768) setOpen(false);
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) setOpen(false);
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') setOpen(false);
    });
})();
</script>

@stack('scripts')
</body>
</html>
