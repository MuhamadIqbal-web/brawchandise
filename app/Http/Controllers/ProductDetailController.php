<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;

class ProductDetailController extends Controller
{
    public function show(Product $product, Cart $cart)
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $inCart = $cart->qtyOfProduct($product->id);
        $available = max($product->stock - $inCart, 0);

        return view('store.product', compact('product', 'inCart', 'available'));
    }
}