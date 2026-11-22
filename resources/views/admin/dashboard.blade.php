@extends('layouts.admin')
@section('title', 'Dashboard - Admin')
@section('content')
<div class="admin-header"><h1>Dashboard</h1></div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-value">{{ $stats['total_products'] }}</div><div class="stat-label">Total Produk</div></div>
    <div class="stat-card"><div class="stat-value">{{ $stats['total_categories'] }}</div><div class="stat-label">Kategori</div></div>
    <div class="stat-card"><div class="stat-value">{{ $stats['total_orders'] }}</div><div class="stat-label">Total Pesanan</div></div>
    <div class="stat-card"><div class="stat-value">{{ $stats['pending_orders'] }}</div><div class="stat-label">Pesanan Pending</div></div>
    <div class="stat-card"><div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div><div class="stat-label">Total Pendapatan</div></div>
</div>
<h2 style="margin-bottom:16px">Pesanan Terbaru</h2>
<table class="admin-table">
    <thead><tr><th>Order #</th><th>Pemesan</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
    <tbody>
    @forelse($recentOrders as $order)
    <tr>
        <td><a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->order_number }}</strong></a></td>
        <td>{{ $order->customer_name }}</td>
        <td>{{ $order->formatted_total }}</td>
        <td><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
    </tr>
    @empty
    <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--text-light)">Belum ada pesanan</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
