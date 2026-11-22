<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    

    private function sessionId(): string
    {
        return session()->getId();
    }

    

    public function index()
    {
        $cartItems = CartItem::where('session_id', $this->sessionId())
            ->with('product.category')
            ->get();

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);

        return view('cart', compact('cartItems', 'total'));
    }

    

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = $request->quantity ?? 1;

        if ($product->stock < $qty) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, stok tidak cukup.'
            ], 422);
        }

        $cartItem = CartItem::where('session_id', $this->sessionId())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $qty;
            if ($newQty > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak bisa menambah lagi. Stok terbatas.'
                ], 422);
            }
            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'session_id' => $this->sessionId(),
                'product_id' => $request->product_id,
                'quantity' => $qty,
            ]);
        }

        $cartItems = CartItem::where('session_id', $this->sessionId())->with('product')->get();
        $cartCount = $cartItems->sum('quantity');
        $total = $cartItems->sum(fn($i) => $i->quantity * $i->product->price);

        return response()->json([
            'success' => true,
            'message' => 'Ditambahkan ke keranjang! ☕',
            'cartCount' => $cartCount,
            'total' => $total,
            'formatted_total' => 'Rp ' . number_format($total, 0, ',', '.'),
        ]);
    }

    

    public function update(Request $request, CartItem $cartItem)
    {
        
        if ($cartItem->session_id !== $this->sessionId()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $product = $cartItem->product;

        if ($request->quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya tersedia ' . $product->stock . ' item.'
            ], 422);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $subtotal = $cartItem->quantity * $product->price;
        $cartItems = CartItem::where('session_id', $this->sessionId())->with('product')->get();
        $total = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);
        $cartCount = $cartItems->sum('quantity');

        return response()->json([
            'success' => true,
            'subtotal' => $subtotal,
            'total' => $total,
            'cartCount' => $cartCount,
            'formatted_subtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            'formatted_total' => 'Rp ' . number_format($total, 0, ',', '.'),
        ]);
    }

    

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->session_id !== $this->sessionId()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $cartItem->delete();

        $cartItems = CartItem::where('session_id', $this->sessionId())->with('product')->get();
        $total = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);
        $cartCount = $cartItems->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Item dihapus dari keranjang.',
            'total' => $total,
            'cartCount' => $cartCount,
            'formatted_total' => 'Rp ' . number_format($total, 0, ',', '.'),
            'itemCount' => $cartItems->count(),
        ]);
    }

    

    public function count()
    {
        $cartItems = CartItem::where('session_id', $this->sessionId())->with('product')->get();
        $count = $cartItems->sum('quantity');
        $total = $cartItems->sum(fn($i) => $i->quantity * $i->product->price);

        return response()->json([
            'count' => $count,
            'total' => $total,
            'formatted_total' => 'Rp ' . number_format($total, 0, ',', '.'),
        ]);
    }
}
