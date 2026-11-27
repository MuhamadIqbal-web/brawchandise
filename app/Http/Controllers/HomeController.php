<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')->get();

        $latest = Product::active()->with('category')->latest()->take(4)->get();

        // 3 produk unggulan untuk kartu miring di hero: Terlaris dulu, lalu yang terbaru
        $featured = Product::active()->with('category')
            ->orderByDesc('is_bestseller')->latest()->take(3)->get();

        return view('store.home', compact('categories', 'latest', 'featured'));
    }
}