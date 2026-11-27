<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        $items = $cart->items();

        return view('store.cart', [
            'items' => $items,
            'count' => $items->sum('qty'),
            'total' => $items->sum('subtotal'),
        ]);
    }

    public function store(Request $request, Cart $cart)
    {
        $productId = $request->validate(['product_id' => ['required', 'integer']])['product_id'];
        $product = Product::active()->findOrFail($productId);
        $sizes = $product->sizes ?? [];

        $data = $request->validate([
            'size' => [count($sizes) ? 'required' : 'nullable', Rule::in($sizes)],
            'qty' => ['required', 'integer', 'min:1'],
        ], [
            'size.required' => 'Pilih ukuran terlebih dahulu.',
            'size.in' => 'Ukuran tidak tersedia.',
            'qty.required' => 'Jumlah harus berupa angka, minimal 1.',
            'qty.integer' => 'Jumlah harus berupa angka, minimal 1.',
            'qty.min' => 'Jumlah harus berupa angka, minimal 1.',
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini habis.');
        }

        $inCart = $cart->qtyOfProduct($product->id);

        if ($inCart + $data['qty'] > $product->stock) {
            $left = max($product->stock - $inCart, 0);

            return back()->withInput()->with('error',
                "Stok tidak cukup. Stok {$product->stock}, sudah ada {$inCart} di keranjang, "
                ."sisa yang bisa ditambahkan: {$left}."
            );
        }

        $cart->add($product, count($sizes) ? $data['size'] : null, (int) $data['qty']);

        // Tombol "+" cepat di kartu produk: tetap di halaman yang sama
        if ($request->boolean('stay')) {
            return back()->with('success', $product->name.' ditambahkan ke keranjang.');
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart, string $key)
    {
        abort_unless($cart->has($key), 404);

        $qty = (int) $request->validate(['qty' => ['required', 'integer', 'min:1']])['qty'];

        $row = $cart->raw()[$key];
        $product = Product::active()->find($row['product_id']);
        abort_unless($product, 404);

        $max = max($product->stock - $cart->qtyOfProduct($product->id, $key), 0);

        if ($qty > $max) {
            $message = "Jumlah melebihi stok. Maksimal {$max} untuk produk ini.";

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $cart->setQty($key, $qty);

        if ($request->expectsJson()) {
            return response()->json([
                'qty' => $qty,
                'max' => $max,
                'subtotal' => Cart::rupiah($product->price * $qty),
                'count' => $cart->count(),
                'total' => Cart::rupiah($cart->items()->sum('subtotal')),
            ]);
        }

        return back();
    }

    public function destroy(Cart $cart, string $key)
    {
        $cart->remove($key);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}