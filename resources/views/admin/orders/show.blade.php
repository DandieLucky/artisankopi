@extends('layouts.admin')
@section('title', 'Order Detail - Admin')
@section('content')
<div class="admin-header"><h1>Order {{ $order->order_number }}</h1></div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px">
    <div class="stat-card">
        <p><strong>Nama Pemesan:</strong> {{ $order->customer_name }}</p>
        @if($order->table_number)<p><strong>Nomor Meja:</strong> 🪑 Meja {{ $order->table_number }}</p>@endif
        @if($order->notes)<p><strong>Catatan:</strong> {{ $order->notes }}</p>@endif
    </div>
    <div class="stat-card">
        <p><strong>Tanggal Order:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
        <p><strong>Total:</strong> {{ $order->formatted_total }}</p>
        <p><strong>Status:</strong> <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></p>
        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" style="margin-top:12px">
            @csrf @method('PATCH')
            <div style="display:flex;gap:8px">
                <select name="status" style="padding:8px;border:2px solid var(--warm-gray);border-radius:8px">
                    @foreach(['pending','processing','completed','cancelled'] as $s)<option value="{{ $s }}" {{ $order->status==$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
                </select>
                <button class="btn btn-sm btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
<h2 style="margin-bottom:16px">Item Pesanan</h2>
<table class="admin-table">
    <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
    <tbody>
    @foreach($order->items as $item)
    <tr>
        <td>{{ $item->product_name }}</td>
        <td>Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
        <td>{{ $item->quantity }}</td>
        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endsection
