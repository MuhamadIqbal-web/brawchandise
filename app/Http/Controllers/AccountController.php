<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;


class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $counts = $user->orders()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'Total pesanan' => $counts->sum(),
            'Belum dibayar' => $counts['pending_payment'] ?? 0,
            'Dalam proses' => ($counts['pending_verification'] ?? 0) + ($counts['processing'] ?? 0) + ($counts['shipped'] ?? 0),
            'Selesai' => $counts['completed'] ?? 0,
        ];

        $recent = $user->orders()->with('items')->latest()->take(3)->get();

        return view('store.account.index', compact('user', 'stats', 'recent'));
    }

    public function update(Request $request)
    {
        $request->merge([
            'phone' => preg_replace('/[\s\-]/', '', (string) $request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function orders(Request $request)
    {
        $status = (string) $request->query('status');

        $orders = $request->user()->orders()
            ->with('items')
            ->when(isset(Order::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('store.account.orders', compact('orders', 'status'));
    }

    public function claim(Request $request)
{
    $data = $request->validateWithBag('claim', [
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
        ], 'claim');
    }

    $userId = $request->user()->id;

    if ($order->user_id === $userId) {
        return redirect()->route('account.orders')->with('success', 'Pesanan ini sudah ada di akunmu.');
    }

    if ($order->user_id !== null) {
        return back()->withInput()->withErrors([
            'invoice_number' => 'Pesanan ini sudah terhubung ke akun lain.',
        ], 'claim');
    }

    $order->update(['user_id' => $userId]);

    return redirect()->route('account.orders')
        ->with('success', "Pesanan {$order->invoice_number} ditambahkan ke akunmu.");
}
}