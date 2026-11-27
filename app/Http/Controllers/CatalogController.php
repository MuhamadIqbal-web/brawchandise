<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();
        $activeSlug = $request->query('kategori');
        $q = trim((string) $request->query('q'));

        $products = Product::active()->with('category')
            ->when($activeSlug, fn ($query) => $query->whereHas(
                'category', fn ($c) => $c->where('slug', $activeSlug)
            ))
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%'.$q.'%'))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('store.catalog', compact('categories', 'products', 'activeSlug', 'q'));
    }
}