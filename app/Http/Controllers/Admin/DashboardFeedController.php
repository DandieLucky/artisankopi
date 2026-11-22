<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Category;
use App\Models\Product;
use App\Models\RestaurantTable;
use Illuminate\Http\JsonResponse;

class DashboardFeedController extends Controller
{
    /**
     * Ringkasan untuk auto-refresh dashboard (dipanggil polling JS tiap 15 detik).
     * Sengaja ringan: hanya hitungan + 8 pesanan terakhir.
     */
    public function __invoke(): JsonResponse
    {
        $stats = [
            'total_orders'      => Order::count(),
            'pending_orders'    => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::whereIn('status', ['processing', 'ready'])->count(),
            'completed_orders'  => Order::where('status', 'completed')->count(),
            'total_revenue'     => (float) Order::where('payment_status', 'paid')->sum('total_amount'),
            'total_products'    => Product::count(),
            'total_categories'  => Category::count(),
            'total_tables'      => RestaurantTable::count(),
            'active_tables'     => RestaurantTable::where('is_active', true)->count(),
        ];

        $orders = Order::with('items')
            ->latest()
            ->take(8)
            ->get()
            ->map(fn (Order $o) => [
                'id'             => $o->id,
                'order_number'   => $o->order_number,
                'table_number'   => $o->table_number,
                'customer_name'  => $o->customer_name,
                'total_amount'   => (float) $o->total_amount,
                'formatted_total'=> $o->formatted_total,
                'status'         => $o->status,
                'payment_status' => $o->payment_status,
                'items_count'    => $o->items->count(),
                'created_at'     => $o->created_at?->toIso8601String(),
                'time_ago'       => $o->created_at?->diffForHumans(short: true),
                'url'            => route('admin.orders.show', $o),
            ]);

        return response()->json([
            'stats'      => $stats,
            'orders'     => $orders,
            'fetched_at' => now()->toIso8601String(),
        ]);
    }
}
