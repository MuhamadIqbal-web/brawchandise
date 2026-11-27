<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\ShippingRate;
use App\Services\OrderNotifier;

class CheckoutController extends Controller
{
    public function create(Cart $cart)
{
    $items = $cart->items();

    if ($items->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
    }

    if ($problems = $this->stockProblems($items)) {
        return redirect()->route('cart.index')->with('error', implode(' ', $problems));
    }

    $subtotal = $items->sum('subtotal');
    $code = $this->uniqueCode();

    return view('store.checkout', [
        'items' => $items,
        'subtotal' => $subtotal,
        'code' => $code,
        'total' => $subtotal + $code,
        'rates' => ShippingRate::where('is_active', true)->orderBy('city')->get(),
    ]);
}

public function store(Request $request, Cart $cart)
{
    $items = $cart->items();

    if ($items->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
    }

    $request->merge([
        'customer_phone' => preg_replace('/[\s\-]/', '', (string) $request->input('customer_phone')),
    ]);

    $data = $request->validate([
        'customer_name' => ['required', 'string', 'max:100'],
        'customer_phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        'customer_email' => ['nullable', 'email', 'max:150'],
        'delivery' => ['required', 'in:kirim,ambil'],
        'shipping_city' => ['required_if:delivery,kirim', 'nullable', 'string', 'max:100'],
        'shipping_address' => ['required_if:delivery,kirim', 'nullable', 'string', 'max:500'],
        'notes' => ['nullable', 'string', 'max:500'],
    ], [
        'customer_name.required' => 'Nama lengkap wajib diisi.',
        'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
        'customer_phone.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
        'customer_email.email' => 'Format email tidak valid.',
        'delivery.required' => 'Pilih cara penerimaan.',
        'shipping_city.required_if' => 'Pilih kota tujuan.',
        'shipping_address.required_if' => 'Alamat pengiriman wajib diisi.',
    ]);

    // Ongkir selalu dihitung ulang di server, bukan dipercaya dari form
    $shippingCity = null;
    $shippingCost = 0;

    if ($data['delivery'] === 'kirim') {
        $rate = ShippingRate::where('city', $data['shipping_city'])->where('is_active', true)->first();

        if (! $rate) {
            return back()->withInput()->withErrors(['shipping_city' => 'Kota tujuan tidak tersedia.']);
        }

        $shippingCity = $rate->city;
        $shippingCost = $rate->cost;
    }

    if ($problems = $this->stockProblems($items)) {
        return redirect()->route('cart.index')->with('error', implode(' ', $problems));
    }

    $total = $items->sum('subtotal') + $this->uniqueCode() + $shippingCost;

    $order = DB::transaction(function () use ($data, $items, $total, $shippingCity, $shippingCost) {
        $order = Order::create([
            'invoice_number' => $this->newInvoiceNumber(),
            'user_id' => Auth::id(),
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_email' => $data['customer_email'] ?? Auth::user()?->email,
            'shipping_address' => $data['delivery'] === 'ambil'
                ? 'Ambil di kampus (COD area UB)'
                : $data['shipping_address'],
            'shipping_city' => $shippingCity,
            'shipping_cost' => $shippingCost,
            'notes' => $data['notes'] ?? null,
            'total_amount' => $total,
            'status' => 'pending_payment',
        ]);

        foreach ($items as $item) {
            $order->items()->create([
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'size' => $item['size'],
                'price' => $item['product']->price,
                'quantity' => $item['qty'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        return $order;
    });

    $cart->clear();
    session()->forget('checkout_code');
    OrderNotifier::send($order, 'created');

    return redirect()->route('orders.show', $order)
        ->with('success', 'Pesanan dibuat. Silakan transfer dan unggah bukti pembayaran.');
}

    /** @return string[] */
    private function stockProblems(Collection $items): array
    {
        $problems = [];

        foreach ($items->groupBy(fn ($item) => $item['product']->id) as $rows) {
            $product = $rows->first()['product'];
            $qty = $rows->sum('qty');

            if (! $product->is_active) {
                $problems[] = "{$product->name} sudah tidak tersedia.";
            } elseif ($product->stock < $qty) {
                $problems[] = "Stok {$product->name} tersisa {$product->stock}, di keranjang {$qty}.";
            }
        }

        return $problems;
    }

    private function uniqueCode(): int
    {
        if (! config('shop.unique_code')) {
            return 0;
        }

        if (! session()->has('checkout_code')) {
            session(['checkout_code' => random_int(101, 999)]);
        }

        return (int) session('checkout_code');
    }

    private function newInvoiceNumber(): string
    {
        do {
            $number = 'BRW-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('invoice_number', $number)->exists());

        return $number;
    }
}