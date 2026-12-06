@extends('layouts.admin')
@section('title', 'Manajemen Pesanan - Admin')
@section('content')
<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 24px;">
    <div>
        <h1><x-icon name="box" :size="24" /> Manajemen Pesanan</h1>
        <p style="color: var(--text-light); margin-top: 4px;">Kelola antrean dan status pengerjaan pesanan barista.</p>
    </div>
</div>

{{-- Filters --}}
<div style="background: var(--white); padding: 16px 20px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 24px;">
    <form action="{{ route('admin.orders.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 1; min-width: 200px;">
            <input type="text" name="search" class="form-control" placeholder="Cari No Order, Nama, atau Meja..." value="{{ request('search') }}" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div>
            <select name="status" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" onchange="this.form.submit()">
                <option value="">Semua Status Pengerjaan</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Siap Disajikan</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div>
            <select name="payment_status" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" onchange="this.form.submit()">
                <option value="">Semua Status Pembayaran</option>
                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Gagal / Expired</option>
            </select>
        </div>

        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        @if(request()->hasAny(['search', 'status', 'payment_status']))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline">Reset</a>
        @endif
    </form>
</div>

<div style="background: var(--white); border-radius: 12px; box-shadow: var(--shadow);" class="admin-table-wrap">
    <table class="admin-table" style="width: 100%;">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Meja</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status Pengerjaan</th>
                <th>Pembayaran</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
        <tr>
            <td>
                <a href="{{ route('admin.orders.show', $order) }}">
                    <strong>{{ $order->order_number }}</strong>
                </a>
            </td>
            <td>
                <span class="badge" style="background: #EFE6DD; color: #8A5A3B; font-weight: 600;">
                    <x-icon name="chair" :size="14" /> Meja {{ $order->table_number ?? '-' }}
                </span>
            </td>
            <td>{{ $order->customer_name }}</td>
            <td><strong>{{ $order->formatted_total }}</strong></td>
            <td>
                @php
                    $statusColors = [
                        'pending'    => ['bg' => '#FEF3C7', 'color' => '#92400E', 'label' => '1. Menunggu'],
                        'processing' => ['bg' => '#DBEAFE', 'color' => '#1E40AF', 'label' => '2. Diproses'],
                        'ready'      => ['bg' => '#E0E7FF', 'color' => '#3730A3', 'label' => '3. Siap Disajikan'],
                        'completed'  => ['bg' => '#D1FAE5', 'color' => '#065F46', 'label' => '4. Selesai'],
                        'cancelled'  => ['bg' => '#FEE2E2', 'color' => '#991B1B', 'label' => '5. Dibatalkan'],
                    ];
                    $st = $statusColors[$order->status] ?? ['bg' => '#F3F4F6', 'color' => '#374151', 'label' => ucfirst($order->status)];
                @endphp
                <span style="background: {{ $st['bg'] }}; color: {{ $st['color'] }}; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600;">
                    {{ $st['label'] }}
                </span>
            </td>
            <td>
                @if($order->payment_status === 'paid')
                    <span style="background: #D1FAE5; color: #065F46; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: 600; display:inline-flex; align-items:center; gap:4px;"><x-icon name="check" :size="12" /> Lunas</span>
                @else
                    <span style="background: #FEF3C7; color: #92400E; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">{{ ucfirst($order->payment_status ?? 'unpaid') }}</span>
                @endif
            </td>
            <td style="color: var(--text-light); font-size: 0.85rem;">{{ $order->created_at->format('d M Y H:i') }}</td>
            <td>
                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline">Detail & Kelola</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align: center; padding: 32px; color: var(--text-light);">
                Tidak ada data pesanan yang cocok.
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="pagination" style="margin-top: 20px;">
    {{ $orders->links('pagination') }}
</div>
@endsection
