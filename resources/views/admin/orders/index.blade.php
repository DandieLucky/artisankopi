@extends('layouts.admin')
@section('title', 'Orders - Admin')
@section('content')
<div class="admin-header"><h1>Pesanan</h1></div>
<table class="admin-table">
    <thead><tr><th>Order #</th><th>Meja</th><th>Pemesan</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($orders as $order)
    <tr>
        <td><a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->order_number }}</strong></a></td>
        <td>{{ $order->table_number ? '🪑 Meja '.$order->table_number : '-' }}</td>
        <td>{{ $order->customer_name }}</td>
        <td>{{ $order->formatted_total }}</td>
        <td><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-accent">Detail</a></td>
    </tr>
    @empty
    <tr><td colspan="7" style="text-align:center;padding:32px">Belum ada pesanan</td></tr>
    @endforelse
    </tbody>
</table>
<div class="pagination">{{ $orders->links('pagination') }}</div>
@endsection
