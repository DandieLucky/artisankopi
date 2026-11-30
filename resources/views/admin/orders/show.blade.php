@extends('layouts.admin')
@section('title', 'Detail Pesanan ' . $order->order_number . ' - Admin')
@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline">← Kembali ke Daftar Pesanan</a>
</div>

<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 24px;">
    <div>
        <h1>Pesanan #{{ $order->order_number }}</h1>
        <p style="color: var(--text-light); margin-top: 4px;">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
    </div>
    <div>
        <span class="badge" style="background: #EFE6DD; color: #6F4E37; font-size: 1.1rem; padding: 8px 18px; font-weight: 700;">
            <x-icon name="chair" :size="15" /> Meja {{ $order->table_number ?? '-' }}
        </span>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-bottom: 32px;">
    {{-- Info Pelanggan & Meja --}}
    <div style="background: var(--white); padding: 24px; border-radius: 12px; box-shadow: var(--shadow);">
        <h3 style="margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 8px;">Informasi Pesanan</h3>
        <p style="margin-bottom: 8px;"><strong>Nama Pelanggan:</strong> {{ $order->customer_name }}</p>
        <p style="margin-bottom: 8px;"><strong>Nomor Meja:</strong> <x-icon name="chair" :size="15" /> Meja {{ $order->table_number ?? '-' }} ({{ $order->table ? $order->table->name : 'Meja Dinamis' }})</p>
        <p style="margin-bottom: 8px;"><strong>Catatan Tambahan:</strong> {{ $order->notes ?: 'Tidak ada catatan' }}</p>
        <p style="margin-bottom: 8px;"><strong>Token Tracking:</strong> <code style="font-size: 0.8rem; background: #f4f4f4; padding: 2px 6px;">{{ $order->tracking_token ?? '-' }}</code></p>
        @if($order->payment_type)
            <p style="margin-bottom: 8px;"><strong>Metode Pembayaran:</strong> {{ strtoupper($order->payment_type) }}</p>
        @endif
    </div>

    {{-- Kelola Status Pesanan & Pembayaran --}}
    <div style="background: var(--white); padding: 24px; border-radius: 12px; box-shadow: var(--shadow);">
        <h3 style="margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 8px;">Pembaruan Status Operasional</h3>

        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
            @csrf
            @method('PATCH')

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Status Pengerjaan Pesanan</label>
                <select name="status" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem;">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>1. Menunggu (Pending)</option>
                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>2. Diproses Barista (Processing)</option>
                    <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>3. Siap Disajikan (Ready)</option>
                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>4. Selesai (Completed)</option>
                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>5. Dibatalkan (Cancelled)</option>
                </select>
                <small style="color: #666; font-size: 0.8rem; display: block; margin-top: 4px;">*Jika dibatalkan, kuantitas stok produk akan dikembalikan secara otomatis.</small>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Status Pembayaran</label>
                <select name="payment_status" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem;">
                    <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Bayar (Unpaid)</option>
                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi (Pending)</option>
                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                    <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Gagal (Failed)</option>
                    <option value="expired" {{ $order->payment_status === 'expired' ? 'selected' : '' }}>Kedaluwarsa (Expired)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Simpan Perubahan Status
            </button>
        </form>
    </div>
</div>

<h2 style="margin-bottom: 16px;"><x-icon name="cup" :size="18" /> Item Pesanan</h2>
<div style="background: var(--white); border-radius: 12px; box-shadow: var(--shadow); overflow-x: auto; margin-bottom: 30px;">
    <div class="admin-table-wrap"><table class="admin-table" style="width: 100%;">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga Satuan</th>
                <th style="text-align: center;">Kuantitas</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>
                <strong>{{ $item->product_name }}</strong>
                @if($item->product)
                    <div style="font-size: 0.8rem; color: var(--text-light);">{{ $item->product->category->name ?? '' }}</div>
                @endif
            </td>
            <td>Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
            <td style="text-align: center;">{{ $item->quantity }}x</td>
            <td style="text-align: right; font-weight: 600;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr style="background: #F9F6F0;">
            <td colspan="3" style="text-align: right; font-size: 1.05rem;"><strong>Grand Total:</strong></td>
            <td style="text-align: right; font-size: 1.15rem; color: #6F4E37;"><strong>{{ $order->formatted_total }}</strong></td>
        </tr>
        </tbody>
    </table></div>
</div>
@endsection
