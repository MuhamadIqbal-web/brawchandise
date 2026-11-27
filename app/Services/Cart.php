<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    private const KEY = 'cart';

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function makeKey(int $productId, ?string $size): string
    {
        return $productId.'-'.($size ?? 'none');
    }

    public static function rupiah(int|float $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public function count(): int
    {
        return (int) collect($this->raw())->sum('qty');
    }

    public function has(string $key): bool
    {
        return isset($this->raw()[$key]);
    }

    /** Jumlah satu produk di keranjang (semua ukuran), boleh mengecualikan satu baris. */
    public function qtyOfProduct(int $productId, ?string $exceptKey = null): int
    {
        return (int) collect($this->raw())
            ->filter(fn ($row, $key) => (int) $row['product_id'] === $productId && $key !== $exceptKey)
            ->sum('qty');
    }

    /** @return Collection<int, array{key:string, product:Product, size:?string, qty:int, subtotal:int}> */
    public function items(): Collection
    {
        $raw = $this->raw();

        $products = Product::with('category')
            ->whereIn('id', collect($raw)->pluck('product_id'))
            ->get()
            ->keyBy('id');

        return collect($raw)
            ->map(function ($row, $key) use ($products) {
                $product = $products->get($row['product_id']);

                if (! $product) {
                    return null;
                }

                return [
                    'key' => $key,
                    'product' => $product,
                    'size' => $row['size'],
                    'qty' => (int) $row['qty'],
                    'subtotal' => $product->price * (int) $row['qty'],
                ];
            })
            ->filter()
            ->values();
    }

    public function add(Product $product, ?string $size, int $qty): void
    {
        $cart = $this->raw();
        $key = self::makeKey($product->id, $size);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = ['product_id' => $product->id, 'size' => $size, 'qty' => $qty];
        }

        session([self::KEY => $cart]);
    }

    public function setQty(string $key, int $qty): void
    {
        $cart = $this->raw();

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = $qty;
            session([self::KEY => $cart]);
        }
    }

    public function remove(string $key): void
    {
        $cart = $this->raw();
        unset($cart[$key]);
        session([self::KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }
}