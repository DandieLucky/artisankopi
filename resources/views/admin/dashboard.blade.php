@extends('layouts.admin')
@section('title', 'Dashboard - Artisan Kopi Admin')
@section('content')
<div class="admin-header" style="margin-bottom: 24px;">
    <h1><x-icon name="chart" :size="24" /> Dashboard Operasional</h1>
    <p style="color: var(--text-light); margin-top: 4px; display: flex; align-items: center; gap: 10px;">
        Informasi real-time dari database pesanan &amp; operasional kedai.
        <span id="liveIndicator" class="live-pill"><span class="live-dot"></span><span id="liveText">Memuat…</span></span>
    </p>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px;">
    <div class="stat-card" style="border-left: 4px solid #8A5A3B;">
        <div class="stat-value" data-stat="total_orders" style="font-size: 2rem;">{{ $stats['total_orders'] }}</div>
        <div class="stat-label">Total Pesanan</div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #F59E0B;">
        <div class="stat-value" data-stat="pending_orders" style="font-size: 2rem; color: #D97706;">{{ $stats['pending_orders'] }}</div>
        <div class="stat-label">Pesanan Menunggu</div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #3B82F6;">
        <div class="stat-value" data-stat="processing_orders" style="font-size: 2rem; color: #2563EB;">{{ $stats['processing_orders'] }}</div>
        <div class="stat-label">Pesanan Diproses / Siap</div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #10B981;">
        <div class="stat-value" data-stat="completed_orders" style="font-size: 2rem; color: #059669;">{{ $stats['completed_orders'] }}</div>
        <div class="stat-label">Pesanan Selesai</div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #8B5A2B;">
        <div class="stat-value" data-stat="total_revenue" style="font-size: 1.6rem; color: #8A5A3B;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        <div class="stat-label">Ringkasan Penjualan (Lunas)</div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #6366F1;">
        <div class="stat-value" data-stat="tables" style="font-size: 2rem;">{{ $stats['active_tables'] }} / {{ $stats['total_tables'] }}</div>
        <div class="stat-label">Meja Aktif</div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
    <h2><x-icon name="box" :size="19" /> Pesanan Terbaru</h2>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline">Lihat Semua Pesanan →</a>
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
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="recentOrdersBody">
        @forelse($recentOrders as $order)
        <tr>
            <td>
                <a href="{{ route('admin.orders.show', $order) }}">
                    <strong>{{ $order->order_number }}</strong>
                </a>
            </td>
            <td>
                <span class="badge" style="background: #EFE6DD; color: #8A5A3B; font-weight: 600;">
                    <x-icon name="chair" :size="14" /> Meja {{ $order->table_number }}
                </span>
            </td>
            <td>{{ $order->customer_name }}</td>
            <td><strong>{{ $order->formatted_total }}</strong></td>
            <td>
                @php
                    $statusColors = [
                        'pending'    => ['bg' => '#FEF3C7', 'color' => '#92400E', 'label' => 'Menunggu'],
                        'processing' => ['bg' => '#DBEAFE', 'color' => '#1E40AF', 'label' => 'Diproses'],
                        'ready'      => ['bg' => '#E0E7FF', 'color' => '#3730A3', 'label' => 'Siap Disajikan'],
                        'completed'  => ['bg' => '#D1FAE5', 'color' => '#065F46', 'label' => 'Selesai'],
                        'cancelled'  => ['bg' => '#FEE2E2', 'color' => '#991B1B', 'label' => 'Dibatalkan'],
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
                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline">Detail</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-light);">
                <span style="display:inline-flex;align-items:center;gap:8px;"><x-icon name="cup" :size="18" /> Belum ada pesanan yang masuk.</span>
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const FEED_URL = @json(route('admin.feed'));
    const POLL_MS  = 15000;
    const liveText = document.getElementById('liveText');
    const livePill = document.getElementById('liveIndicator');
    const tbody    = document.getElementById('recentOrdersBody');

    const statusMeta = {
        pending:    { bg: '#FEF3C7', color: '#92400E', label: 'Menunggu' },
        processing: { bg: '#DBEAFE', color: '#1E40AF', label: 'Diproses' },
        ready:      { bg: '#E0E7FF', color: '#3730A3', label: 'Siap Disajikan' },
        completed:  { bg: '#D1FAE5', color: '#065F46', label: 'Selesai' },
        cancelled:  { bg: '#FEE2E2', color: '#991B1B', label: 'Dibatalkan' }
    };
    const iconChair = '<svg class="ico" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 10V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v4"/><path d="M4 10h16v6H4z"/><path d="M7 16v4M17 16v4"/></svg>';
    const iconCheck = '<svg class="ico" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
    const iconCup = '<svg class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h13v6a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Z"/><path d="M16 9h1.5a3 3 0 0 1 0 6H16"/><path d="M6 3v2M9.5 3v2M13 3v2"/></svg>';

    function rupiah(n) {
        return 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
    }
    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function renderRow(o) {
        const st = statusMeta[o.status] || { bg: '#F3F4F6', color: '#374151', label: o.status };
        const paid = o.payment_status === 'paid'
            ? `<span style="background:rgba(47,107,79,0.10);color:#2F6B4F;padding:4px 10px;border-radius:999px;font-size:0.75rem;font-weight:600;display:inline-flex;align-items:center;gap:4px;">${iconCheck} Lunas</span>`
            : `<span style="background:rgba(154,107,33,0.10);color:#9A6B21;padding:4px 10px;border-radius:999px;font-size:0.75rem;font-weight:600;">${esc((o.payment_status || 'unpaid').charAt(0).toUpperCase() + (o.payment_status || 'unpaid').slice(1))}</span>`;

        return `<tr>
            <td><a href="${o.url}"><strong>${esc(o.order_number)}</strong></a></td>
            <td><span class="badge" style="background:rgba(138,90,59,0.10);color:#74492D;font-weight:600;border-radius:999px;">${iconChair} Meja ${esc(o.table_number ?? '-')}</span></td>
            <td>${esc(o.customer_name ?? '-')}</td>
            <td><strong>${esc(o.formatted_total)}</strong></td>
            <td><span style="background:${st.bg};color:${st.color};padding:4px 10px;border-radius:999px;font-size:0.8rem;font-weight:600;">${esc(st.label)}</span></td>
            <td>${paid}</td>
            <td style="color:var(--text-light);font-size:0.85rem;">${esc(o.time_ago)}</td>
            <td><a href="${o.url}" class="btn btn-sm btn-outline">Detail</a></td>
        </tr>`;
    }

    async function refresh() {
        try {
            const res = await fetch(FEED_URL, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            Object.entries(data.stats).forEach(([k, v]) => {
                if (k === 'total_revenue' || k === 'tables') return;
                const el = document.querySelector(`[data-stat="${k}"]`);
                if (el) el.textContent = v;
            });
            const rev = document.querySelector('[data-stat="total_revenue"]');
            if (rev) rev.textContent = rupiah(data.stats.total_revenue);
            const tbl = document.querySelector('[data-stat="tables"]');
            if (tbl) tbl.textContent = data.stats.active_tables + ' / ' + data.stats.total_tables;

            if (tbody) {
                tbody.innerHTML = data.orders.length
                    ? data.orders.map(renderRow).join('')
                    : `<tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-light);">
                         <span style="display:inline-flex;align-items:center;gap:8px;">${iconCup} Belum ada pesanan yang masuk.</span>
                       </td></tr>`;
            }

            const t = new Date(data.fetched_at);
            if (liveText) liveText.textContent = 'Live · ' + t.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            if (livePill) livePill.classList.remove('is-stale');
        } catch (e) {
            if (liveText) liveText.textContent = 'Gagal memuat · coba lagi';
            if (livePill) livePill.classList.add('is-stale');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        refresh();
        setInterval(refresh, POLL_MS);

        // Segarkan langsung saat tab kembali aktif (barista balik ke layar)
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) refresh();
        });
    });
})();
</script>
@endpush
