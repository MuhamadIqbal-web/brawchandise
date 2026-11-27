<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Services\Cart;
use App\Services\OrderNotifier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    public function show(Order $order)
    {
        $order->load('items');

        return view('store.order', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        abort_unless(in_array($order->status, ['pending_payment', 'pending_verification']), 403);

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'payment_proof.required' => 'Pilih file bukti transfer.',
            'payment_proof.file' => 'File tidak valid.',
            'payment_proof.mimes' => 'Bukti harus berformat JPG, PNG, atau PDF.',
            'payment_proof.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        if ($order->payment_proof) {
            Storage::disk('local')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'local');

        $order->update([
            'payment_proof' => $path,
            'status' => 'pending_verification',
            'rejection_reason' => null,
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Admin akan segera memeriksanya.');
    }
    public function reorder(Order $order, Cart $cart)
{
    $order->load('items');

    $added = 0;
    $skipped = [];

    foreach ($order->items as $item) {
        $product = $item->product_id ? Product::active()->find($item->product_id) : null;

        if (! $product) {
            $skipped[] = "{$item->product_name} (tidak tersedia)";
            continue;
        }

        $sizes = $product->sizes ?? [];
        $size = $item->size;

        if (count($sizes)) {
            if (! in_array($size, $sizes, true)) {
                $skipped[] = "{$item->product_name} (ukuran {$size} tidak tersedia)";
                continue;
            }
        } else {
            $size = null;
        }

        $left = $product->stock - $cart->qtyOfProduct($product->id);

        if ($left < 1) {
            $skipped[] = "{$item->product_name} (stok habis)";
            continue;
        }

        $qty = min($item->quantity, $left);
        $cart->add($product, $size, $qty);
        $added++;

        if ($qty < $item->quantity) {
            $skipped[] = "{$item->product_name} (hanya {$qty} dari {$item->quantity}, stok terbatas)";
        }
    }

    if ($added === 0) {
        return back()->with('error', 'Produk pada pesanan ini sedang tidak tersedia.');
    }

    $response = redirect()->route('cart.index')->with('success', "{$added} produk ditambahkan ke keranjang.");

    if ($skipped) {
        $response->with('error', 'Sebagian tidak masuk: '.implode('; ', $skipped).'.');
    }

    return $response;
}

public function cancel(Request $request, Order $order)
{
    $cancellable = ['pending_payment', 'pending_verification'];

    if (! in_array($order->status, $cancellable)) {
        return back()->with('error', 'Pesanan ini tidak bisa dibatalkan sendiri. Hubungi kami lewat WhatsApp.');
    }

    $isOwner = Auth::check() && $order->user_id !== null && $order->user_id === Auth::id();

    if (! $isOwner) {
        $request->validate([
            'customer_phone' => ['required', 'string', 'max:20'],
        ], [
            'customer_phone.required' => 'Isi nomor WhatsApp pemesan untuk konfirmasi.',
        ]);

        if (Order::normalizePhone($request->input('customer_phone')) !== Order::normalizePhone($order->customer_phone)) {
            return back()->withErrors(['customer_phone' => 'Nomor WhatsApp tidak cocok dengan pesanan.']);
        }
    }

    // Kunci baris supaya tidak bentrok dengan verifikasi admin di saat yang sama
    $cancelled = DB::transaction(function () use ($order, $cancellable) {
        $locked = Order::whereKey($order->id)->lockForUpdate()->first();

        if (! $locked || ! in_array($locked->status, $cancellable)) {
            return false;
        }

        $locked->update(['status' => 'cancelled']); // bukti transfer sengaja dipertahankan

        return true;
    });

    if (! $cancelled) {
        return redirect()->route('orders.show', $order)
            ->with('error', 'Pesanan sudah diverifikasi admin sehingga tidak bisa dibatalkan sendiri. Hubungi kami lewat WhatsApp.');
    }

    OrderNotifier::send($order->refresh(), 'cancelled');

    return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibatalkan.');
}
}