<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = $this->getCartItems();
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('cart.index', compact('cartItems', 'total'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available!'
            ], 400);
        }
        
        $cartItem = $this->getCartItem($request->product_id);
        
        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + $request->quantity
            ]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'session_id' => session()->getId(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart!'
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $cartItem = Cart::findOrFail($id);
        
        if ($cartItem->user_id != Auth::id() && $cartItem->session_id != session()->getId()) {
            abort(403);
        }
        
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        $cartItem->update(['quantity' => $request->quantity]);
        
        return response()->json(['success' => true]);
    }
    
    public function remove($id)
    {
        $cartItem = Cart::findOrFail($id);
        
        if ($cartItem->user_id != Auth::id() && $cartItem->session_id != session()->getId()) {
            abort(403);
        }
        
        $cartItem->delete();
        
        return response()->json(['success' => true]);
    }
    
    public function count()
    {
        $count = 0;
        
        if (Auth::check()) {
            $count = Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            $count = Cart::where('session_id', session()->getId())->sum('quantity');
        }
        
        return response()->json(['count' => $count]);
    }
    
    private function getCartItems()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())
                ->with('product')
                ->get();
        }
        
        return Cart::where('session_id', session()->getId())
            ->with('product')
            ->get();
    }
    
    private function getCartItem($productId)
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->first();
        }
        
        return Cart::where('session_id', session()->getId())
            ->where('product_id', $productId)
            ->first();
    }
}