@extends('layouts.app')
@section('title', 'Checkout - Artisan Kopi')
@section('content')
<section class="checkout-page" style="padding: 24px 0 60px;">
<div class="container" style="max-width: 600px; margin: 0 auto;">
    <div class="section-header" style="margin-bottom: 24px;">
        <h2>Checkout Pesanan</h2>
        <div class="divider"></div>
    </div>

    @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <div class="checkout-container">
        {{-- Banner Nomor Meja dari Scan QR --}}
        <div class="table-banner-card">
            <div class="table-badge-large"><x-icon name="chair" :size="18" /> Meja {{ $tableNumber }}</div>
            <p class="table-hint">Pesanan kamu akan diantar langsung ke meja ini</p>
        </div>

        <form class="checkout-form" action="{{ route('checkout.process') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="customer_name">Nama Pemesan <span style="color:var(--danger)">*</span></label>
                <input 
                    type="text" 
                    id="customer_name"
                    name="customer_name" 
                    value="{{ old('customer_name') }}" 
                    required 
                    placeholder="Masukkan nama Anda (misal: Rian)"
                    autocomplete="name"
                    style="font-size: 1rem; padding: 14px 16px;"
                >
            </div>

            <div class="form-group">
                <label for="notes">Catatan Khusus <small style="color:var(--text-light); font-weight:normal">(Opsional)</small></label>
                <textarea 
                    id="notes"
                    name="notes" 
                    rows="2"
                    placeholder="Contoh: Es sedikit, gula dipisah, tidak pakai sedotan..."
                    style="font-size: 0.95rem; padding: 12px 16px;"
                >{{ old('notes') }}</textarea>
            </div>

            <div class="order-summary" style="margin: 20px 0;">
                <h3 style="font-size: 1rem; margin-bottom: 12px; color: var(--primary);">Ringkasan Pesanan</h3>
                @foreach($cartItems as $item)
                <div class="order-item" style="padding: 8px 0; border-bottom: 1px solid var(--warm-gray); display:flex; justify-content:space-between;">
                    <span>{{ $item->product->name }} <small style="color:var(--text-light)">× {{ $item->quantity }}</small></span>
                    <span style="font-weight:600">Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}</span>
                </div>
                @endforeach
                <div class="summary-total" style="display:flex; justify-content:space-between; padding-top:14px; font-weight:700; font-size:1.15rem; color:var(--primary);">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%; justify-content:center; padding: 16px; font-size: 1.05rem;">
                Lanjut ke Pembayaran
            </button>
        </form>

        <div style="text-align:center; margin-top: 16px;">
            <a href="{{ route('menu') }}" style="color: var(--text-light); font-size: 0.9rem;">
                ← Tambah Menu Lainnya
            </a>
        </div>
    </div>
</div>
</section>
@endsection

@section('styles')
<style>
.table-banner-card {
    background: linear-gradient(135deg, var(--warm-gray) 0%, #F6F4F1 100%);
    border: 2px solid var(--accent);
    border-radius: var(--radius);
    padding: 18px;
    text-align: center;
    margin-bottom: 20px;
    box-shadow: var(--shadow);
}
.table-badge-large {
    display: inline-block;
    background: var(--primary);
    color: var(--accent);
    padding: 8px 24px;
    border-radius: 20px;
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
}
.table-hint {
    font-size: 0.88rem;
    color: var(--text-light);
    margin: 0;
}
.checkout-form {
    background: var(--white);
    border-radius: var(--radius);
    padding: 24px 20px;
    box-shadow: var(--shadow);
}
</style>
@endsection
