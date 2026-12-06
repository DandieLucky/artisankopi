@extends('layouts.app')
@section('title', 'Pesanan Diterima - Artisan Kopi')
@section('content')
<section class="success-page" style="padding: 24px 0 60px;">
<div class="container" style="max-width: 500px; margin: 0 auto;">

    {{-- Nomor Meja & Urutan Pesanan (Fokus Utama) --}}
    <div class="success-table-hero">
        <div class="table-title"><x-icon name="chair" :size="16" /> Meja {{ $order->table_number ?? '1' }}</div>
        <div class="table-seq">Kode Pesanan: #{{ $order->order_number }}</div>
    </div>

    {{-- Pesan Berhasil --}}
    <div class="success-card text-center" style="margin-top: 16px;">
        <div class="success-icon success-pop"><x-icon name="check" :size="40" :stroke="2.2" /></div>
        <h2>Pesanan Berhasil Diterima!</h2>
        <p class="success-msg">
            Terima kasih, <strong>{{ $order->customer_name }}</strong>!<br>
            Pesanan Anda sedang disiapkan barista dan akan diantar langsung ke meja Anda.
        </p>
    </div>

    {{-- Rincian Item yang Dipesan --}}
    <div class="success-card">
        <h3 class="card-subtitle">Rincian Pesanan</h3>
        @foreach($order->items as $item)
        <div class="success-item-row">
            <div>
                <span class="item-name">{{ $item->product_name }}</span>
                <span class="item-qty">× {{ $item->quantity }}</span>
            </div>
            <span class="item-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
        @endforeach

        <div class="success-total-row">
            <span>Total Pembayaran</span>
            <span>{{ $order->formatted_total }}</span>
        </div>

        @if($order->notes)
        <div class="success-notes">
            <x-icon name="note" :size="14" /> Catatan: {{ $order->notes }}
        </div>
        @endif
    </div>

    {{-- Tombol Aksi --}}
    <div class="success-actions" style="display: flex; flex-direction: column; gap: 10px;">
        <form action="{{ route('track.result') }}" method="POST">
            @csrf
            <input type="hidden" name="order_number" value="{{ $order->tracking_token ?: $order->order_number }}">
            <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; padding: 12px;">
                Lacak Status Pesanan Realtime
            </button>
        </form>

        <a href="{{ route('menu', session('table_token') ? ['table' => session('table_token')] : (session('table_number') ? ['table' => session('table_number')] : [])) }}" class="btn btn-primary btn-lg" style="width:100%; justify-content:center; padding: 14px;">
            Pesan Menu Tambahan
        </a>
    </div>

</div>
</section>
@endsection

@section('styles')
<style>
.success-table-hero {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: var(--white);
    text-align: center;
    padding: 22px 20px;
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    border: 2px solid var(--accent);
}
.success-table-hero .table-title {
    font-size: 1.8rem;
    font-weight: 700;
    font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', system-ui, sans-serif;
    color: var(--accent-light);
    letter-spacing: 1px;
}
.success-table-hero .table-seq {
    font-size: 0.95rem;
    margin-top: 6px;
    color: var(--warm-gray);
    font-weight: 500;
}
.success-card {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 24px 20px;
    margin-top: 16px;
}
.success-icon {
    font-size: 3rem;
    line-height: 1;
    margin-bottom: 12px;
}
.success-msg {
    color: var(--text-light);
    font-size: 0.95rem;
    line-height: 1.5;
    margin-top: 8px;
}
.card-subtitle {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-light);
    margin-bottom: 14px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--warm-gray);
}
.success-item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid rgba(60,36,21,0.06);
}
.item-name {
    font-weight: 600;
    color: var(--text);
    font-size: 0.95rem;
}
.item-qty {
    color: var(--text-light);
    font-size: 0.85rem;
    margin-left: 6px;
}
.item-price {
    font-weight: 600;
    color: var(--primary);
    font-size: 0.95rem;
}
.success-total-row {
    display: flex;
    justify-content: space-between;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--primary);
    margin-top: 14px;
    padding-top: 12px;
    border-top: 2px dashed var(--warm-gray);
}
.success-notes {
    background: var(--cream);
    padding: 10px 14px;
    border-radius: var(--radius-sm);
    font-size: 0.88rem;
    color: var(--text);
    margin-top: 14px;
}
.success-actions {
    margin-top: 20px;
    text-align: center;
}
</style>
@endsection
