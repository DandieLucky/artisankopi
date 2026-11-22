@extends('layouts.app')
@section('title', 'Keranjang Pesanan - Artisan Kopi')
@section('content')
<section class="cart-page" style="padding: 24px 0 60px;">
<div class="container" style="max-width: 800px; margin: 0 auto;">
    
    @if(session('table_number'))
    <div style="display:flex; justify-content:space-between; align-items:center; background:var(--warm-gray); padding:10px 16px; border-radius:var(--radius-sm); margin-bottom:20px;">
        <span style="font-weight:600; color:var(--primary); display:inline-flex; align-items:center; gap:6px;"><x-icon name="chair" :size="16" /> Meja {{ session('table_number') }}</span>
        <a href="{{ route('menu') }}" style="color:var(--accent); font-size:0.88rem; font-weight:600;">+ Tambah Menu</a>
    </div>
    @endif

    <div class="section-header" style="margin-bottom: 20px;">
        <h2>Keranjang Pesanan</h2>
        <div class="divider"></div>
    </div>

    @if($cartItems->count())
    <div class="cart-items-wrapper">
        @foreach($cartItems as $item)
        <div class="cart-card-item" id="row-{{ $item->id }}">
            <div class="cart-card-img">
                @if($item->product->image_url)
                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" loading="lazy">
                @else
                    <div class="placeholder-sm"><x-icon name="cup" :size="26" :stroke="1.5" /></div>
                @endif
            </div>

            <div class="cart-card-details">
                <div class="cart-card-header">
                    <div>
                        <h4 class="cart-item-title">{{ $item->product->name }}</h4>
                        <span class="cart-item-cat">{{ $item->product->category->name }}</span>
                    </div>
                    <button class="cart-del-btn" onclick="removeItem({{ $item->id }})" title="Hapus"><x-icon name="close" :size="15" /></button>
                </div>

                <div class="cart-card-bottom">
                    <span class="cart-item-price" id="sub-{{ $item->id }}">
                        Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}
                    </span>

                    {{-- Stepper Control --}}
                    <div class="qty-stepper">
                        <button type="button" class="stepper-btn" onclick="stepQty({{ $item->id }}, -1)">−</button>
                        <input type="number" id="qty-{{ $item->id }}" class="stepper-input" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" readonly>
                        <button type="button" class="stepper-btn" onclick="stepQty({{ $item->id }}, 1)">+</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Cart Summary Box --}}
    <div class="cart-summary-card">
        <div class="summary-line">
            <span>Total Pesanan</span>
            <span id="cartTotal" class="summary-total-val">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg" style="width:100%; justify-content:center; padding:16px; margin-top:16px; font-size:1.05rem;">
            Lanjut ke Checkout
        </a>
        <div style="text-align:center; margin-top:12px;">
            <a href="{{ route('menu') }}" style="color:var(--text-light); font-size:0.88rem;">
                ← Pilih menu lainnya
            </a>
        </div>
    </div>

    @else
    <div class="empty-cart">
        <div class="icon cart-bounce"><x-icon name="cart" :size="52" :stroke="1.4" /></div>
        <h2>Keranjang Anda masih kosong</h2>
        <p>Silakan pilih kopi dan menu favorit Anda terlebih dahulu</p>
        <a href="{{ route('menu') }}" class="btn btn-primary btn-lg" style="margin-top:16px">Lihat Menu</a>
    </div>
    @endif
</div>
</section>
@endsection

@section('styles')
<style>
.cart-items-wrapper {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 24px;
}
.cart-card-item {
    background: var(--white);
    border-radius: var(--radius);
    padding: 14px 16px;
    box-shadow: var(--shadow);
    display: flex;
    gap: 14px;
    align-items: center;
}
.cart-card-img {
    width: 72px;
    height: 72px;
    border-radius: var(--radius-sm);
    overflow: hidden;
    flex-shrink: 0;
    background: var(--warm-gray);
    display: flex;
    align-items: center;
    justify-content: center;
}
.cart-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.cart-card-details {
    flex: 1;
    min-width: 0;
}
.cart-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 8px;
}
.cart-item-title {
    font-size: 0.98rem;
    font-weight: 600;
    color: var(--primary);
    margin: 0;
    line-height: 1.3;
}
.cart-item-cat {
    font-size: 0.78rem;
    color: var(--accent);
    font-weight: 500;
}
.cart-del-btn {
    background: none;
    border: none;
    color: #999;
    font-size: 1.1rem;
    cursor: pointer;
    padding: 2px 6px;
    border-radius: 4px;
    line-height: 1;
}
.cart-del-btn:hover {
    color: var(--danger);
    background: #ffeeee;
}
.cart-card-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.cart-item-price {
    font-weight: 700;
    color: var(--primary);
    font-size: 1rem;
}
.qty-stepper {
    display: inline-flex;
    align-items: center;
    border: 1.5px solid var(--warm-gray);
    border-radius: 20px;
    background: var(--cream);
    overflow: hidden;
}
.stepper-btn {
    background: none;
    border: none;
    width: 32px;
    height: 32px;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--primary);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.stepper-btn:active {
    background: var(--warm-gray);
}
.stepper-input {
    width: 36px;
    border: none;
    background: transparent;
    text-align: center;
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--primary);
    -moz-appearance: textfield;
}
.stepper-input::-webkit-outer-spin-button,
.stepper-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.cart-summary-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
}
.summary-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--primary);
}
.summary-total-val {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary);
}
</style>
@endsection

@section('scripts')
<script>
function stepQty(id, delta) {
    const input = document.getElementById('qty-' + id);
    if (!input) return;
    let current = parseInt(input.value) || 1;
    let next = current + delta;
    if (next < 1) {
        removeItem(id);
        return;
    }
    input.value = next;
    updateQty(id, next);
}

function updateQty(id, qty) {
    fetch('/cart/' + id, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify({ quantity: parseInt(qty) })
    }).then(r => r.json().then(d => ({ ok: r.ok, d })))
    .then(({ ok, d }) => {
        if (ok) {
            document.getElementById('sub-' + id).textContent = d.formatted_subtotal;
            document.getElementById('cartTotal').textContent = d.formatted_total;
            updateCartUI(d);
        } else {
            showToast(d.message, 'error');
        }
    });
}

function removeItem(id) {
    fetch('/cart/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
    }).then(r => r.json())
    .then(d => {
        document.getElementById('row-' + id)?.remove();
        document.getElementById('cartTotal').textContent = d.formatted_total;
        updateCartUI(d);
        showToast(d.message, 'success');
        if (d.itemCount === 0) location.reload();
    });
}
</script>
@endsection
