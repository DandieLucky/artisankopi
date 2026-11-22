<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    

    public function index()
    {
        $bestsellers = Product::where('is_bestseller', true)
            ->where('is_active', true)
            ->with('category')
            ->take(8)
            ->get();

        $categories = Category::withCount('products')->get();

        return view('home', compact('bestsellers', 'categories'));
    }
}
