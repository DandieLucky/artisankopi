@extends('layouts.app')
@section('title', 'Cek Pesanan - Foodie Coffee')
@section('content')
<section class="section">
<div class="container">
    <div class="section-header"><h2>Cek Status Pesanan</h2><p>Masukkan Kode Pemesanan untuk melihat status pesanan kamu</p><div class="divider"></div></div>

    @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif

    <div style="max-width:500px;margin:0 auto 40px">
        <form action="{{ route('track.result') }}" method="POST" style="display:flex;gap:12px">
            @csrf
            <input type="text" name="order_number" value="{{ old('order_number') }}" placeholder="Contoh: 1001" required style="flex:1;padding:14px 20px;border:2px solid var(--warm-gray);border-radius:var(--radius-sm);font-size:1rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;background:var(--white)">
            <button type="submit" class="btn btn-primary btn-lg">Cari</button>
        </form>
    </div>

    @if(isset($order))
    <div style="max-width:700px;margin:0 auto">
        <div style="background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow-lg);overflow:hidden">
            <div style="background:var(--primary);color:var(--white);padding:24px 28px;display:flex;justify-content:space-between;align-items:center">
                <div>
                    <p style="font-size:0.85rem;opacity:0.8">Kode Pemesanan</p>
                    <p style="font-size:1.4rem;font-weight:700;letter-spacing:1px">{{ $order->order_number }}</p>
                </div>
                <span class="status-badge status-{{ $order->status }}" style="font-size:0.9rem;padding:8px 16px">{{ ucfirst($order->status) }}</span>
            </div>
            <div style="padding:28px">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
                    <div><p style="font-size:0.8rem;color:var(--text-light)">Nama Pemesan</p><p style="font-weight:600">{{ $order->customer_name }}</p></div>
                    <div><p style="font-size:0.8rem;color:var(--text-light)">Nomor HP</p><p style="font-weight:600">{{ $order->customer_phone }}</p></div>
                    <div><p style="font-size:0.8rem;color:var(--text-light)">Tanggal Pesan</p><p style="font-weight:600">{{ $order->created_at->format('d M Y, H:i') }}</p></div>
                    <div><p style="font-size:0.8rem;color:var(--text-light)">Total</p><p style="font-weight:700;color:var(--primary);font-size:1.1rem">{{ $order->formatted_total }}</p></div>
                </div>

                @if($order->shipping_address)
                <div style="margin-bottom:24px"><p style="font-size:0.8rem;color:var(--text-light)">Alamat Pengiriman</p><p>{{ $order->shipping_address }}</p></div>
                @endif

                <h3 style="font-size:1rem;margin-bottom:12px;color:var(--primary)">Detail Pesanan</h3>
                <table style="width:100%;border-collapse:collapse">
                    <thead><tr style="border-bottom:2px solid var(--warm-gray)">
                        <th style="text-align:left;padding:8px 0;font-size:0.85rem;color:var(--text-light)">Produk</th>
                        <th style="text-align:center;padding:8px 0;font-size:0.85rem;color:var(--text-light)">Qty</th>
                        <th style="text-align:right;padding:8px 0;font-size:0.85rem;color:var(--text-light)">Subtotal</th>
                    </tr></thead>
                    <tbody>
                    @foreach($order->items as $item)
                    <tr style="border-bottom:1px solid var(--warm-gray)">
                        <td style="padding:10px 0">{{ $item->product_name }}</td>
                        <td style="text-align:center;padding:10px 0">{{ $item->quantity }}</td>
                        <td style="text-align:right;padding:10px 0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
</section>
@endsection
