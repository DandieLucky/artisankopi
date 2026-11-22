<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // Validasi dan simpan data meja dari scan QR code
        if ($request->has('table') && !empty($request->table)) {
            $table = RestaurantTable::where('token', $request->table)
                ->orWhere('table_number', $request->table)
                ->first();

            if (!$table || !$table->is_active) {
                return redirect()->route('menu')
                    ->with('error', 'Meja tidak ditemukan atau sedang tidak aktif. Silakan hubungi barista.');
            }

            session([
                'table_number' => $table->table_number,
                'table_id'     => $table->id,
                'table_token'  => $table->token,
                'table_name'   => $table->name,
            ]);
        }

        $tableNumber = session('table_number');
        $categories = Category::all();

        $query = Product::where('is_active', true)->with('category');

        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);

        return view('menu', compact('products', 'categories', 'tableNumber'));
    }

    

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->firstOrFail();

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('product-detail', compact('product', 'related'));
    }
}
