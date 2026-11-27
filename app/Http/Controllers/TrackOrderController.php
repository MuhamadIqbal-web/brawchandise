<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{
    public function create()
    {
        return view('store.track');
    }

    public function search(Request $request)
    {
        $data = $request->validate([
            'invoice_number' => ['required', 'string', 'max:40'],
            'customer_phone' => ['required', 'string', 'max:20'],
        ], [
            'invoice_number.required' => 'Nomor invoice wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $order = Order::where('invoice_number', strtoupper(trim($data['invoice_number'])))->first();

        if (! $order || Order::normalizePhone($order->customer_phone) !== Order::normalizePhone($data['customer_phone'])) {
            return back()->withInput()->withErrors([
                'invoice_number' => 'Pesanan tidak ditemukan. Periksa nomor invoice dan nomor WhatsApp.',
            ]);
        }

        return redirect()->route('orders.show', $order);
    }
}