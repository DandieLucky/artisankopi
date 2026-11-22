<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\RestaurantTable;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'     => Order::count(),
            'pending_orders'   => Order::where('status', 'pending')->count(),
            'processing_orders'=> Order::whereIn('status', ['processing', 'ready'])->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue'    => Order::where('payment_status', 'paid')->sum('total_amount'),
            'total_products'   => Product::count(),
            'total_categories' => Category::count(),
            'total_tables'     => RestaurantTable::count(),
            'active_tables'    => RestaurantTable::where('is_active', true)->count(),
        ];

        $recentOrders = Order::with(['items', 'table'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
