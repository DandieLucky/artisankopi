<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;

class CheckoutController extends Controller
{
    private function sessionId(): string
    {
        return session()->getId();
    }

    private function setupMidtrans(): void
    {
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$clientKey    = config('midtrans.client_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized  = (bool) config('midtrans.is_sanitized', true);
        MidtransConfig::$is3ds        = (bool) config('midtrans.is_3ds', true);
    }

    public function index()
    {
        $cartItems = CartItem::where('session_id', $this->sessionId())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('menu')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Hitung total harga real dari database
        $total = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);
        $tableNumber = session('table_number', '1');
        $table = RestaurantTable::where('table_number', $tableNumber)->first();

        return view('checkout', compact('cartItems', 'total', 'tableNumber', 'table'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'notes'         => 'nullable|string|max:500',
        ]);

        $cartItems = CartItem::where('session_id', $this->sessionId())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('menu')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Validasi Meja
        $tableNumber = session('table_number', '1');
        $tableId = session('table_id');

        $table = null;
        if ($tableId) {
            $table = RestaurantTable::find($tableId);
        }
        if (!$table) {
            $table = RestaurantTable::where('table_number', $tableNumber)->first();
        }

        if ($table && !$table->is_active) {
            return redirect()->route('menu')->with('error', "Meja {$table->table_number} sedang tidak aktif. Silakan hubungi barista.");
        }

        try {
            DB::beginTransaction();

            // Lock products for update to avoid race conditions
            $productIds = $cartItems->pluck('product_id')->toArray();
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            // Validasi stok & hitung total dari database
            $total = 0;
            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);
                if (!$product || !$product->is_active) {
                    DB::rollBack();
                    return back()->with('error', "Produk '{$item->product->name}' tidak tersedia.");
                }

                if ($item->quantity > $product->stock) {
                    DB::rollBack();
                    return back()->with('error', "Stok '{$product->name}' tidak mencukupi (tersedia: {$product->stock}).");
                }

                $total += ($item->quantity * $product->price);
            }

            $orderNumber = Order::generateOrderNumber();
            $trackingToken = Str::random(32);

            $order = Order::create([
                'order_number'     => $orderNumber,
                'tracking_token'   => $trackingToken,
                'table_id'         => $table ? $table->id : null,
                'table_number'     => $table ? $table->table_number : $tableNumber,
                'customer_name'    => strip_tags($request->customer_name),
                'customer_phone'   => null,
                'shipping_address' => null,
                'total_amount'     => $total,
                'status'           => 'pending',     // 1. Menunggu
                'payment_status'   => 'unpaid',      // Belum bayar
                'notes'            => $request->notes ? strip_tags($request->notes) : null,
            ]);

            // Insert order items & kurangi stok
            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_price' => $product->price,
                    'quantity'      => $item->quantity,
                    'subtotal'      => $item->quantity * $product->price,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            // Kosongkan keranjang belanja
            CartItem::where('session_id', $this->sessionId())->delete();

            // Generate Midtrans Snap Token jika konfigurasi tersedia
            $serverKey = config('midtrans.server_key');
            $snapToken = null;

            if (!empty($serverKey) && !str_contains($serverKey, 'XXXXXXXXXXXXXXXXXXXXXXXX')) {
                $snapToken = $this->generateSnapToken($order);
            }

            if ($snapToken) {
                $order->update(['snap_token' => $snapToken]);
            }

            DB::commit();

            return redirect()->route('checkout.payment', $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Process Error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan sistem saat memproses pesanan: ' . $e->getMessage());
        }
    }

    /** Halaman pembayaran Midtrans Snap */
    public function payment($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product', 'table'])
            ->firstOrFail();

        $clientKey = config('midtrans.client_key');
        $isProduction = config('midtrans.is_production');
        $hasRealMidtrans = !empty(config('midtrans.server_key'))
            && !str_contains(config('midtrans.server_key'), 'XXXXXXXXXXXXXXXXXXXXXXXX');

        // Token dibuat saat checkout. Kalau panggilan ke Midtrans saat itu gagal
        // (timeout / jaringan), token tidak tersimpan dan order akan jatuh ke
        // Mode Demo selamanya. Jadi buat ulang di sini bila belum ada — untuk
        // order yang memang belum lunas.
        if ($hasRealMidtrans && empty($order->snap_token) && $order->payment_status !== 'paid') {
            $order->snap_token = $this->generateSnapToken($order);
            if ($order->snap_token) {
                $order->save();
            }
        }

        return view('checkout-payment', compact('order', 'clientKey', 'isProduction', 'hasRealMidtrans'));
    }

    /**
     * Buat Snap token untuk sebuah order. Mengembalikan null bila gagal,
     * tanpa melempar exception ke pemanggil.
     */
    private function generateSnapToken(Order $order): ?string
    {
        try {
            $this->setupMidtrans();

            $itemDetails = $order->items->map(fn($item) => [
                'id'       => (string) $item->product_id,
                'price'    => (int) $item->product_price,
                'quantity' => (int) $item->quantity,
                'name'     => substr($item->product_name, 0, 50),
            ])->toArray();

            $params = [
                'transaction_details' => [
                    'order_id'     => $order->order_number,
                    'gross_amount' => (int) $order->total_amount,
                ],
                'item_details'     => $itemDetails,
                'customer_details' => [
                    'first_name' => $order->customer_name,
                ],
                'custom_field1'    => 'Meja ' . $order->table_number,
            ];

            return Snap::getSnapToken($params);
        } catch (\Throwable $e) {
            Log::warning('Midtrans Snap Generation: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Redirect setelah pembayaran dari popup Midtrans Snap.
     * CATATAN KEAMANAN: Jangan mempercayai parameter URL sebagai bukti pembayaran!
     * Status riil diverifikasi via Midtrans Status API atau Webhook Notifikasi.
     */
    public function finishPayment(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $serverKey = config('midtrans.server_key');

        // Jika ada kredensial Midtrans riil, periksa status resmi transaksi ke server Midtrans
        if (!empty($serverKey) && !str_contains($serverKey, 'XXXXXXXXXXXXXXXXXXXXXXXX')) {
            try {
                $this->setupMidtrans();
                // Transaction::status() bertipe mixed menurut SDK; normalisasi ke object.
                $midtransStatus = (object) Transaction::status($order->order_number);

                if (in_array($midtransStatus->transaction_status, ['capture', 'settlement'])) {
                    if (($midtransStatus->fraud_status ?? 'accept') === 'accept') {
                        $order->update([
                            'payment_status' => 'paid',
                            'payment_type'   => $midtransStatus->payment_type ?? 'midtrans',
                            'transaction_id' => $midtransStatus->transaction_id ?? null,
                            'status'         => ($order->status === 'pending') ? 'processing' : $order->status,
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::info("Midtrans Status Check at Finish: " . $e->getMessage());
            }
        }

        return redirect()->route('checkout.success', $order->order_number);
    }

    /** Simulasi Pembayaran untuk Demo / Offline Testing */
    public function simulatePayment($orderNumber)
    {
        abort_if(config('midtrans.is_production') || filled(config('midtrans.server_key')), 403);
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'payment_type'   => 'qris_simulasi_demo',
                'status'         => ($order->status === 'pending') ? 'processing' : $order->status,
            ]);
        }

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Pembayaran demo berhasil dikonfirmasi! Pesanan Anda segera diproses barista. ☕');
    }

    /**
     * Webhook Notifikasi Midtrans:
     * - Verifikasi SHA512 signature
     * - Penanganan Idempoten (tidak memproses 2x)
     * - Pemisahan status pembayaran & pengerjaan
     * - Pengembalian stok otomatis jika pesanan batal/expired
     */
    public function notification(Request $request)
    {
        $this->setupMidtrans();
        $serverKey = config('midtrans.server_key');

        abort_unless(filled($serverKey), 503);
        $payload = $request->all();
        $orderNumber = $payload['order_id'] ?? null;
        $statusCode  = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signature   = $payload['signature_key'] ?? null;
        $transStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? 'accept';
        $paymentType = $payload['payment_type'] ?? null;
        $transId     = $payload['transaction_id'] ?? null;

        if (!$orderNumber || !$statusCode || !$grossAmount) {
            return response()->json(['status' => 'error', 'message' => 'Invalid payload format'], 400);
        }

        // 1. Verifikasi Signature Midtrans: SHA512(order_id + status_code + gross_amount + ServerKey)
        if (!empty($serverKey)) {
            $expectedSignature = hash('sha512', $orderNumber . $statusCode . $grossAmount . $serverKey);
            if ($signature !== $expectedSignature) {
                Log::warning("Midtrans Invalid Signature for Order {$orderNumber}");
                return response()->json(['status' => 'error', 'message' => 'Invalid signature key'], 403);
            }
        }

        $order = Order::where('order_number', $orderNumber)->with('items')->first();
        if (!$order) {
            return response()->json(['status' => 'not found'], 404);
        }

        // 2. Idempotency Check: Jika sudah dibayar, abaikan notifikasi berulang
        if ($order->payment_status === 'paid' && in_array($transStatus, ['capture', 'settlement'])) {
            return response()->json(['status' => 'ok', 'message' => 'Already settled']);
        }

        try {
            DB::beginTransaction();

            if ($transStatus === 'capture') {
                if ($fraudStatus === 'challenge') {
                    $order->payment_status = 'pending';
                } else {
                    $order->payment_status = 'paid';
                    if ($order->status === 'pending') {
                        $order->status = 'processing'; // 2. Diproses
                    }
                }
            } elseif ($transStatus === 'settlement') {
                $order->payment_status = 'paid';
                if ($order->status === 'pending') {
                    $order->status = 'processing';     // 2. Diproses
                }
            } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
                $order->payment_status = ($transStatus === 'expire') ? 'expired' : 'failed';

                // Kembalikan stok jika pesanan dibatalkan
                if ($order->status !== 'cancelled') {
                    $order->status = 'cancelled';      // 5. Dibatalkan
                    foreach ($order->items as $item) {
                        Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    }
                }
            } elseif ($transStatus === 'pending') {
                $order->payment_status = 'pending';
            }

            $order->payment_type   = $paymentType ?: $order->payment_type;
            $order->transaction_id = $transId ?: $order->transaction_id;
            $order->save();

            DB::commit();

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Midtrans Notification Processing Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /** Halaman sukses setelah bayar */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product', 'table'])
            ->firstOrFail();

        return view('checkout-success', compact('order'));
    }

    /** Halaman form tracking pesanan pelanggan */
    public function trackForm()
    {
        return view('track-order');
    }

    /**
     * Pelacakan pesanan aman:
     * Menerima order_number atau tracking_token acak.
     * Menampilkan status timeline pengerjaan tanpa membocorkan data sensitif.
     */
    public function trackResult(Request $request)
    {
        $request->validate(['order_number' => 'required|string|max:100']);
        $queryCode = trim($request->order_number);

        $order = Order::where('order_number', $queryCode)
            ->orWhere('tracking_token', $queryCode)
            ->with(['items.product', 'table'])
            ->first();

        if (!$order) {
            if ($request->expectsJson()) {
                return response()->json(['found' => false, 'message' => 'Kode pesanan tidak ditemukan.'], 404);
            }

            return back()->with('error', 'Kode pesanan atau token tracking tidak ditemukan. Periksa kembali struk/pesanan Anda.')->withInput();
        }

        // Pemanggilan dari tombol "Cek Status" / auto-refresh: cukup kembalikan
        // status terkini sebagai JSON, tanpa merender halaman penuh.
        if ($request->expectsJson()) {
            return response()->json([
                'found'          => true,
                'order_number'   => $order->order_number,
                'status'         => $order->status,
                'payment_status' => $order->payment_status,
                'status_label'   => $this->statusLabel($order->status),
                'updated_at'     => $order->updated_at?->toIso8601String(),
                'table_number'   => $order->table_number,
            ]);
        }

        return view('track-order', compact('order'));
    }

    private function statusLabel(?string $status): string
    {
        return match ($status) {
            'pending'    => 'Menunggu',
            'processing' => 'Diproses',
            'ready'      => 'Siap Disajikan',
            'completed'  => 'Selesai',
            'cancelled'  => 'Dibatalkan',
            default      => ucfirst((string) $status),
        };
    }
}
