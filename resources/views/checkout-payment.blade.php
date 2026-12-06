@extends('layouts.app')
@section('title', 'Pembayaran Online - Artisan Kopi')
@section('content')
<section class="checkout-page" style="padding: 24px 0 60px;">
<div class="container" style="max-width:500px;margin:0 auto">

    {{-- Header Info Meja --}}
    @if($order->table_number)
    <div class="table-pill"><x-icon name="chair" :size="15" /> Meja {{ $order->table_number }}</div>
    @endif

    <div class="payment-card">
        <div class="payment-icon"><x-icon name="card" :size="34" :stroke="1.5" /></div>
        <h2>Pembayaran Online</h2>
        <p class="payment-sub">Pesanan #{{ $order->order_number }} atas nama <strong>{{ $order->customer_name }}</strong></p>

        {{-- Ringkasan Order --}}
        <div class="payment-summary">
            @foreach($order->items as $item)
            <div class="pay-item">
                <span>{{ $item->product_name }} <small>×{{ $item->quantity }}</small></span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="pay-total">
                <span>Total Tagihan</span>
                <span>{{ $order->formatted_total }}</span>
            </div>
        </div>

        {{-- Metode Pembayaran yang Didukung --}}
        <div class="gateway-methods-banner">
            <span class="methods-label">Metode yang Didukung:</span>
            <div class="methods-badges">
                <span class="badge-method">QRIS</span>
                <span class="badge-method">GoPay</span>
                <span class="badge-method">ShopeePay</span>
                <span class="badge-method">OVO / Dana</span>
                <span class="badge-method">BCA / Mandiri / BNI VA</span>
            </div>
        </div>

        @if($order->snap_token)
        {{-- Midtrans Snap Button --}}
        <button id="pay-button" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;font-size:1.05rem;padding:16px;">
            Bayar dengan Midtrans (Snap)
        </button>

        <div id="pay-loading" style="display:none;text-align:center;padding:14px;color:var(--text-light)">
            ⏳ Membuka halaman pembayaran Midtrans...
        </div>
        @elseif($order->payment_status === 'paid')
        <div class="gateway-unconfigured-notice" style="background: rgba(47,107,79,0.08); border: 1px solid rgba(47,107,79,0.26); padding: 18px; border-radius: 10px; text-align: center;">
            <p style="margin: 0 0 6px; font-weight: 600; color: #235440;">Pesanan ini sudah dibayar</p>
            <p style="font-size:0.82rem;margin:0;color:var(--text-light); line-height: 1.4;">
                Tidak perlu melakukan pembayaran lagi. Pesanan sedang diproses barista.
            </p>
        </div>
        @elseif($hasRealMidtrans)
        {{-- Kunci Midtrans ADA, tapi token gagal dibuat (mis. timeout saat checkout) --}}
        <div class="gateway-unconfigured-notice" style="background: rgba(246,244,241,0.6); border: 1px dashed var(--accent-line); padding: 18px; border-radius: 10px; text-align: center;">
            <p style="margin: 0 0 6px; font-weight: 600; color: #92400E;">Gagal menyiapkan pembayaran</p>
            <p style="font-size:0.82rem;margin:0 0 14px;color:var(--text-light); line-height: 1.4;">
                Koneksi ke Midtrans terputus saat menyiapkan transaksi ini. Coba muat ulang halaman beberapa saat lagi.
            </p>
            <a href="{{ route('checkout.payment', $order->order_number) }}" class="btn btn-primary btn-sm" style="width:100%;justify-content:center; padding: 12px;">
                Coba Lagi
            </a>
        </div>
        @else
        {{-- Jika API Key Midtrans belum diisi di .env --}}
        <div class="gateway-unconfigured-notice" style="background: rgba(246,244,241,0.6); border: 1px dashed var(--accent-line); padding: 18px; border-radius: 10px; text-align: center;">
            <p style="margin: 0 0 6px; font-weight: 600; color: #92400E;">Mode Demo / Simulasi Pembayaran</p>
            <p style="font-size:0.82rem;margin:0 0 14px;color:var(--text-light); line-height: 1.4;">
                Kunci Midtrans Sandbox dapat diisi melalui <code>.env</code> (MIDTRANS_SERVER_KEY). Untuk keperluan demo & review, Anda dapat mengonfirmasi pembayaran instan di bawah ini.
            </p>
            <a href="{{ route('checkout.simulate', $order->order_number) }}" class="btn btn-primary btn-sm" style="width:100%;justify-content:center; padding: 12px;">
                Konfirmasi Pembayaran Demo (Simulasi Lunas)
            </a>
        </div>
        @endif

    </div>

    <div style="text-align:center;margin-top:20px">
        <a href="{{ route('menu', session('table_token') ? ['table' => session('table_token')] : (session('table_number') ? ['table' => session('table_number')] : [])) }}" style="color:var(--text-light);font-size:0.85rem">
            ← Kembali ke Menu
        </a>
    </div>
</div>
</section>
@endsection

@section('styles')
<style>
.table-pill {
    background: var(--accent);
    color: white;
    text-align: center;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 1rem;
    margin: 0 auto 16px;
    display: table;
    box-shadow: var(--shadow);
}
.payment-card {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    padding: 24px 20px;
    text-align: center;
}
.payment-icon { font-size: 2.8rem; margin-bottom: 8px; }
.payment-card h2 { font-size: 1.4rem; margin-bottom: 6px; }
.payment-sub { color: var(--text-light); font-size: 0.9rem; margin-bottom: 20px; }
.payment-summary {
    background: var(--warm-gray);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    margin-bottom: 18px;
    text-align: left;
}
.pay-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 6px 0;
    border-bottom: 1px solid rgba(60,36,21,0.08);
    font-size: 0.9rem;
}
.pay-item small { color: var(--text-light); font-size: 0.8rem; }
.pay-total {
    display: flex;
    justify-content: space-between;
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--primary);
    margin-top: 10px;
    padding-top: 10px;
}
.gateway-methods-banner {
    background: #F6F4F1;
    border: 1px solid var(--accent);
    border-radius: var(--radius-sm);
    padding: 12px;
    margin-bottom: 20px;
    text-align: center;
}
.methods-label {
    display: block;
    font-size: 0.78rem;
    color: var(--text-light);
    font-weight: 600;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.methods-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
}
.badge-method {
    background: var(--white);
    color: var(--primary);
    border: 1px solid var(--warm-gray);
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}
.gateway-unconfigured-notice {
    background: #FFF3E0;
    border: 1px solid #FFE082;
    border-radius: var(--radius-sm);
    padding: 16px;
    text-align: center;
}
</style>
@endsection

@section('scripts')
@if($order->snap_token)
<script src="https://app.{{ $isProduction ? '' : 'sandbox.' }}midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
<script>
document.getElementById('pay-button')?.addEventListener('click', function() {
    this.style.display = 'none';
    document.getElementById('pay-loading').style.display = 'block';

    snap.pay('{{ $order->snap_token }}', {
        onSuccess: function(result) {
            window.location.href = '{{ route("checkout.finish", $order->order_number) }}?status=success';
        },
        onPending: function(result) {
            window.location.href = '{{ route("checkout.finish", $order->order_number) }}?status=pending';
        },
        onError: function(result) {
            document.getElementById('pay-button').style.display = 'block';
            document.getElementById('pay-loading').style.display = 'none';
            alert('Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
        },
        onClose: function() {
            document.getElementById('pay-button').style.display = 'block';
            document.getElementById('pay-loading').style.display = 'none';
        }
    });
});
</script>
@endif
@endsection
