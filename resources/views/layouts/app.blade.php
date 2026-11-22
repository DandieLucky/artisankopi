<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Foodie Coffee - Pesan dari Meja')</title>
    <meta name="description" content="@yield('meta_description', 'Pesan kopi dan makanan langsung dari meja Anda')">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')
</head>
<body>
    
    <nav class="navbar" id="navbar">
        <div class="container navbar-container">
            <a href="{{ route('menu', session('table_number') ? ['table' => session('table_number')] : []) }}" class="nav-brand">
                <svg viewBox="0 0 24 24"><path d="M2,21V19H20V21H2M20,8V5H18V8H20M20,3A2,2 0 0,1 22,5V8A2,2 0 0,1 20,10H18V13A4,4 0 0,1 14,17H8A4,4 0 0,1 4,13V3H20M16,5H6V13A2,2 0 0,0 8,15H14A2,2 0 0,0 16,13V5Z"/></svg>
                Foodie<span>Coffee</span>
            </a>

            <div class="nav-right-cluster">
                @if(session('table_number'))
                <div class="table-badge">🪑 Meja {{ session('table_number') }}</div>
                @endif

                <a href="{{ route('cart.index') }}" class="cart-btn" id="cartBtn" aria-label="Keranjang">
                    <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0"/></svg>
                    <span class="cart-badge" id="cartBadge">0</span>
                </a>

                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline logout-btn">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    
    <div class="toast" id="toast"></div>

    @if(session('success'))
        <script>document.addEventListener('DOMContentLoaded',()=>showToast("{{ session('success') }}",'success'))</script>
    @endif
    @if(session('error'))
        <script>document.addEventListener('DOMContentLoaded',()=>showToast("{{ session('error') }}",'error'))</script>
    @endif

    <main class="main-content">
        @yield('content')
    </main>

    {{-- Floating Cart Bar on Mobile (muncul otomatis saat ada item di keranjang) --}}
    @if(!request()->routeIs('cart.*') && !request()->routeIs('checkout.*'))
    <div class="mobile-floating-bar" id="mobileFloatingBar" style="display: none;">
        <div class="floating-bar-inner">
            <div class="floating-bar-left">
                <span class="floating-icon">🛒</span>
                <div>
                    <strong id="floatingBarCount">0 Item</strong>
                    <div id="floatingBarTotal" style="font-size:0.85rem;opacity:0.9;">Rp 0</div>
                </div>
            </div>
            <a href="{{ route('cart.index') }}" class="floating-bar-btn">
                <span>Lihat Keranjang</span>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
    @endif

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>☕ Foodie Coffee</h3>
                    <p>Sistem pemesanan scan QR barcode meja makan. Cepat, mudah, dan higienis langsung dari smartphone Anda.</p>
                </div>
                <div>
                    <h3>Menu & Meja</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('menu', session('table_number') ? ['table' => session('table_number')] : []) }}">Daftar Menu</a></li>
                        <li><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Info Restoran</h3>
                    <p>📍 Jl. Coffee Lovers No. 42<br>📞 +62 812-3456-7890<br>Jam Buka: 08:00 - 22:00 WIB</p>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} Foodie Coffee. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        if (!toast) return;
        toast.textContent = message;
        toast.className = 'toast toast-' + type + ' show';
        setTimeout(() => toast.classList.remove('show'), 3500);
    }

    function updateCartUI(data) {
        const count = data.count !== undefined ? data.count : (data.cartCount || 0);
        const formattedTotal = data.formatted_total || '';

        const badge = document.getElementById('cartBadge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }

        const floatingBar = document.getElementById('mobileFloatingBar');
        const countEl = document.getElementById('floatingBarCount');
        const totalEl = document.getElementById('floatingBarTotal');

        if (floatingBar) {
            if (count > 0) {
                if (countEl) countEl.textContent = count + ' Item';
                if (totalEl && formattedTotal) totalEl.textContent = formattedTotal;
                floatingBar.style.display = 'block';
            } else {
                floatingBar.style.display = 'none';
            }
        }
    }

    function updateCartBadge() {
        fetch('{{ route("cart.count") }}', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => updateCartUI(data))
            .catch(() => {});
    }

    function addToCart(productId, qty = 1) {
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ product_id: productId, quantity: parseInt(qty) })
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            showToast(data.message, ok ? 'success' : 'error');
            if (ok) {
                updateCartUI(data);
            }
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    }

    document.addEventListener('DOMContentLoaded', updateCartBadge);
    </script>
    @yield('scripts')
</body>
</html>
