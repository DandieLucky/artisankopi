@extends('layouts.app')
@section('title', 'Lacak Status Pesanan - Artisan Kopi')
@section('content')
<section class="section">
<div class="container">
    <div class="section-header">
        <h2>Lacak Status Pesanan</h2>
        <p>Masukkan Nomor Pesanan atau Token Pelacakan dari struk digital Anda</p>
        <div class="divider"></div>
    </div>

    @if(session('error'))
        <div class="alert alert-error" style="max-width: 500px; margin: 0 auto 24px;">{{ session('error') }}</div>
    @endif

    <div style="max-width: 500px; margin: 0 auto 40px;">
        <form action="{{ route('track.result') }}" method="POST" style="display: flex; gap: 12px;">
            @csrf
            <input type="text" name="order_number" value="{{ old('order_number', request('order_number')) }}" placeholder="Contoh: ORD-1001 atau Token" required style="flex: 1; padding: 14px 20px; border: 2px solid var(--warm-gray); border-radius: var(--radius-sm); font-size: 1rem; font-weight: 600; letter-spacing: 1px; background: var(--white);">
            <button type="submit" class="btn btn-primary btn-lg">Lacak</button>
        </form>
    </div>

    @if(isset($order))
    <div style="max-width: 700px; margin: 0 auto;">
        <div style="background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow-lg); overflow: hidden;">
            <div style="background: var(--primary); color: var(--white); padding: 24px 28px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    <p style="font-size: 0.85rem; opacity: 0.8; margin-bottom: 2px;">Kode Pesanan</p>
                    <p style="font-size: 1.4rem; font-weight: 700; letter-spacing: 1px; margin: 0;">{{ $order->order_number }}</p>
                </div>
                <div style="text-align: right;">
                    <span class="badge" style="background: rgba(138,90,59,0.10); color: #74492D; font-size: 0.95rem; padding: 6px 14px; font-weight: 700;">
                        <x-icon name="chair" :size="15" /> Meja {{ $order->table_number ?? '-' }}
                    </span>
                </div>
            </div>

            <div style="padding: 28px;">
                {{-- Status Progress Bar Timeline --}}
                @php $currentStatus = $order->status; @endphp
                @if($order->status === 'cancelled')
                    <div style="background: rgba(163,58,50,0.07); border-left: 3px solid #A33A32; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; color: #8A3029;">
                        <strong>Pesanan Dibatalkan</strong>
                        <p style="margin: 4px 0 0; font-size: 0.85rem;">Pesanan ini telah dibatalkan. Silakan hubungi kasir/barista jika ada pertanyaan.</p>
                    </div>
                @else
                    @php
                        $steps = [
                            'pending'    => ['step' => 1, 'label' => 'Menunggu', 'desc' => 'Pesanan Diterima'],
                            'processing' => ['step' => 2, 'label' => 'Diproses', 'desc' => 'Sedang Diracik Barista'],
                            'ready'      => ['step' => 3, 'label' => 'Siap Disajikan', 'desc' => 'Minuman Siap / Diantar ke Meja'],
                            'completed'  => ['step' => 4, 'label' => 'Selesai', 'desc' => 'Selamat Menikmati!'],
                        ];
                        $currentStep = $steps[$order->status]['step'] ?? 1;
                    @endphp

                    <div class="track-status-label" data-status="{{ $order->status }}" style="margin-bottom: 30px;">
                        <div style="display: flex; justify-content: space-between; position: relative; margin-bottom: 12px;">
                            <div style="position: absolute; top: 14px; left: 20px; right: 20px; height: 3px; background: #ECE8E3; z-index: 1;"></div>
                            <div style="position: absolute; top: 14px; left: 20px; width: {{ ($currentStep - 1) * 33.3 }}%; height: 3px; background: #8A5A3B; z-index: 1; transition: width 0.3s ease;"></div>

                            @foreach($steps as $key => $s)
                            <div style="position: relative; z-index: 2; text-align: center; width: 80px;">
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: {{ $currentStep >= $s['step'] ? '#8A5A3B' : '#ECE8E3' }}; color: {{ $currentStep >= $s['step'] ? '#fff' : '#6B7280' }}; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px; font-weight: 700; font-size: 0.85rem;">
                                    {{ $s['step'] }}
                                </div>
                                <div style="font-size: 0.78rem; font-weight: {{ $currentStep === $s['step'] ? '700' : '500' }}; color: {{ $currentStep >= $s['step'] ? '#241C18' : '#AAAAA4' }};">
                                    {{ $s['label'] }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Ringkasan Pesanan (Data Pribadi Disamarkan) --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; background: #FAF7F2; padding: 16px; border-radius: 8px;">
                    <div>
                        <p style="font-size: 0.8rem; color: var(--text-light); margin-bottom: 2px;">Pemesan</p>
                        @php
                            $maskedName = preg_replace('/(?<=.)[a-zA-Z]/', '*', $order->customer_name);
                        @endphp
                        <p style="font-weight: 600; margin: 0;">{{ $maskedName }}</p>
                    </div>
                    <div>
                        <p style="font-size: 0.8rem; color: var(--text-light); margin-bottom: 2px;">Status Pembayaran</p>
                        <p style="font-weight: 600; margin: 0;">
                            @if($order->payment_status === 'paid')
                                <span style="color: #065F46; display:inline-flex; align-items:center; gap:4px;"><x-icon name="check" :size="14" /> Lunas</span>
                            @else
                                <span style="color: #D97706; display:inline-flex; align-items:center; gap:4px;"><x-icon name="clock" :size="14" /> Menunggu Pembayaran</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p style="font-size: 0.8rem; color: var(--text-light); margin-bottom: 2px;">Waktu Pemesanan</p>
                        <p style="font-weight: 600; margin: 0;">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <p style="font-size: 0.8rem; color: var(--text-light); margin-bottom: 2px;">Total Pembayaran</p>
                        <p style="font-weight: 700; color: var(--primary); font-size: 1.05rem; margin: 0;">{{ $order->formatted_total }}</p>
                    </div>
                </div>

                <h3 style="font-size: 1rem; margin-bottom: 12px; color: var(--primary);">Detail Menu Dipesan</h3>
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--warm-gray);">
                            <th style="text-align: left; padding: 8px 0; font-size: 0.85rem; color: var(--text-light);">Menu</th>
                            <th style="text-align: center; padding: 8px 0; font-size: 0.85rem; color: var(--text-light);">Qty</th>
                            <th style="text-align: right; padding: 8px 0; font-size: 0.85rem; color: var(--text-light);">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $item)
                    <tr style="border-bottom: 1px solid var(--warm-gray);">
                        <td style="padding: 10px 0; font-weight: 500;">{{ $item->product_name }}</td>
                        <td style="text-align: center; padding: 10px 0;">{{ $item->quantity }}x</td>
                        <td style="text-align: right; padding: 10px 0; font-weight: 600;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>

                <div style="text-align: center; margin-top: 20px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('menu', session('table_token') ? ['table' => session('table_token')] : (session('table_number') ? ['table' => session('table_number')] : [])) }}" class="btn btn-outline">
                        ← Tambah Pesanan Lain
                    </a>
                    @unless($order->status === 'completed' || $order->status === 'cancelled')
                    <button type="button" class="btn btn-primary" onclick="refreshTrack()" id="trackRefreshBtn">
                        <x-icon name="refresh" :size="15" /> Cek Status Terbaru
                    </button>
                    @endunless
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
</section>

@yield('scripts')
@endsection

@push('scripts')
@if(isset($order) && $order->status !== 'completed' && $order->status !== 'cancelled')
<script>
(function () {
    const CODE = @json($order->tracking_token ?: $order->order_number);
    const btn = document.getElementById('trackRefreshBtn');

    async function refreshTrack() {
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'Memeriksa…';
        }
        try {
            const res = await fetch('{{ route('track.result') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ order_number: CODE })
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            // Halaman menampilkan status dari database saat ini —
            // jika berubah, reload supaya timeline ikut update.
            const badgeNow = document.querySelector('.track-status-label');
            if (data.status && badgeNow && badgeNow.dataset.status !== data.status) {
                window.location.reload();
                return;
            }
            if (data.payment_status_changed) {
                window.location.reload();
                return;
            }
            if (btn) btn.innerHTML = '<x-icon name="check" :size="15" /> Status terbaru';
        } catch (e) {
            if (btn) btn.innerHTML = 'Gagal — coba lagi';
        } finally {
            setTimeout(() => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<x-icon name="refresh" :size="15" /> Cek Status Terbaru';
                }
            }, 2000);
        }
    }
    window.refreshTrack = refreshTrack;
    // Auto-check tiap 20 detik
    setInterval(refreshTrack, 20000);
})();
</script>
@endif
@endpush
