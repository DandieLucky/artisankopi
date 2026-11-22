<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    private function sessionId(): string
    {
        return session()->getId();
    }

    private function setupMidtrans(): void
    {
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized  = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds        = config('midtrans.is_3ds');
    }

    public function index()
    {
        $cartItems = CartItem::where('session_id', $this->sessionId())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('menu')->with('error', 'Keranjang anda kosong.');
        }

        $total       = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);
        $tableNumber = session('table_number', '1');

        return view('checkout', compact('cartItems', 'total', 'tableNumber'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'notes'         => 'nullable|string|max:500',
        ]);

        $cartItems = CartItem::where('session_id', $this->sessionId())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('menu')->with('error', 'Keranjang anda kosong.');
        }

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return back()->with('error', "Stok {$item->product->name} tidak cukup. Hanya tersisa {$item->product->stock}.");
            }
        }

        try {
            DB::beginTransaction();

            $total       = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);
            $tableNumber = session('table_number', '1');
            $orderNumber = Order::generateOrderNumber();

            $order = Order::create([
                'order_number'     => $orderNumber,
                'table_number'     => $tableNumber,
                'customer_name'    => $request->customer_name,
                'customer_phone'   => null,
                'shipping_address' => null,
                'total_amount'     => $total,
                'status'           => 'pending',
                'payment_status'   => 'unpaid',
                'notes'            => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->product->name,
                    'product_price' => $item->product->price,
                    'quantity'      => $item->quantity,
                    'subtotal'      => $item->quantity * $item->product->price,
                ]);
                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::where('session_id', $this->sessionId())->delete();

            // Generate Midtrans Snap Token if configured
            $snapToken = null;
            $serverKey = config('midtrans.server_key');

            if (!empty($serverKey) && !str_contains($serverKey, 'XXXXXXXXXXXXXXXXXXXXXXXX')) {
                try {
                    $this->setupMidtrans();

                    $itemDetails = $order->items->map(fn($item) => [
                        'id'       => (string) $item->product_id,
                        'price'    => (int) $item->product_price,
                        'quantity' => $item->quantity,
                        'name'     => substr($item->product_name, 0, 50),
                    ])->toArray();

                    $params = [
                        'transaction_details' => [
                            'order_id'     => $order->order_number,
                            'gross_amount' => (int) $total,
                        ],
                        'item_details'    => $itemDetails,
                        'customer_details' => [
                            'first_name' => $request->customer_name,
                        ],
                        'custom_field1'   => 'Meja ' . $tableNumber,
                    ];

                    $snapToken = Snap::getSnapToken($params);
                } catch (\Exception $midtransEx) {
                    Log::warning('Midtrans Snap Notice: ' . $midtransEx->getMessage());
                    $snapToken = null;
                }
            }

            if ($snapToken) {
                $order->update(['snap_token' => $snapToken]);
            }

            DB::commit();

            return redirect()->route('checkout.payment', $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /** Halaman pembayaran Midtrans Snap */
    public function payment($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        $clientKey    = config('midtrans.client_key');
        $isProduction = config('midtrans.is_production');
        $hasRealMidtrans = !empty(config('midtrans.server_key')) && !str_contains(config('midtrans.server_key'), 'XXXXXXXXXXXXXXXXXXXXXXXX');

        return view('checkout-payment', compact('order', 'clientKey', 'isProduction', 'hasRealMidtrans'));
    }

    /** Redirect setelah pembayaran Midtrans Snap selesai */
    public function finishPayment(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $status = $request->query('status', 'success');

        if ($status === 'success') {
            $order->update([
                'payment_status' => 'paid',
                'status'         => 'processing',
            ]);
        } elseif ($status === 'pending') {
            $order->update([
                'payment_status' => 'pending',
                'status'         => 'pending',
            ]);
        }

        return redirect()->route('checkout.success', $order->order_number);
    }

    /** Simulasi Pembayaran untuk testing lokal / offline payment */
    public function simulatePayment($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $order->update([
            'payment_status' => 'paid',
            'payment_type'   => 'qris_simulasi',
            'status'         => 'processing',
        ]);

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! ☕');
    }

    /** Callback webhook dari Midtrans setelah pembayaran */
    public function notification(Request $request)
    {
        $this->setupMidtrans();

        try {
            $notification = new \Midtrans\Notification();
            $orderNumber  = $notification->order_id;
            $status       = $notification->transaction_status;
            $payType      = $notification->payment_type;
            $fraudStatus  = $notification->fraud_status ?? 'accept';
            $transId      = $notification->transaction_id;

            $order = Order::where('order_number', $orderNumber)->first();
            if (!$order) return response()->json(['status' => 'not found'], 404);

            if ($status === 'capture') {
                $payStatus   = $fraudStatus === 'challenge' ? 'challenge' : 'paid';
                $orderStatus = $fraudStatus === 'challenge' ? 'pending' : 'processing';
            } elseif ($status === 'settlement') {
                $payStatus   = 'paid';
                $orderStatus = 'processing';
            } elseif (in_array($status, ['cancel', 'deny', 'expire'])) {
                $payStatus   = $status;
                $orderStatus = 'cancelled';
            } elseif ($status === 'pending') {
                $payStatus   = 'pending';
                $orderStatus = 'pending';
            } else {
                $payStatus   = $status;
                $orderStatus = 'pending';
            }

            $order->update([
                'payment_status' => $payStatus,
                'payment_type'   => $payType,
                'transaction_id' => $transId,
                'status'         => $orderStatus,
            ]);

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /** Halaman sukses setelah bayar */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        return view('checkout-success', compact('order'));
    }

    /** Track order */
    public function trackForm()
    {
        return view('track-order');
    }

    public function trackResult(Request $request)
    {
        $request->validate(['order_number' => 'required|string']);

        $order = Order::where('order_number', $request->order_number)
            ->with('items')
            ->first();

        if (!$order) {
            return back()->with('error', 'Kode Pemesanan tidak ditemukan.')->withInput();
        }

        return view('track-order', compact('order'));
    }
}
