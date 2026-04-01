<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();
            
        $latestProducts = Product::with('category')
            ->latest()
            ->take(4)
            ->get();
            
        $categories = Category::withCount('products')->get();
        
        return view('home', compact('featuredProducts', 'latestProducts', 'categories'));
    }
}