<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\OrderNotifier;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $status = (string) $request->query('status');

    $orders = $this->filtered($request)->withCount('items')->latest()->paginate(10)->withQueryString();

    // Hitungan per status mengikuti pencarian & tanggal, tapi tidak mengikuti filter status
    $counts = $this->filtered($request, withStatus: false)
        ->selectRaw('status, count(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    $sales = $this->filtered($request)->whereIn('status', ['processing', 'shipped', 'completed'])->sum('total_amount');

    return view('admin.orders.index', compact('orders', 'status', 'counts', 'sales'));
}

public function export(Request $request): StreamedResponse
{
    $orders = $this->filtered($request)->with('items')->latest()->get();

    return response()->streamDownload(function () use ($orders) {
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
        fputcsv($out, ['Invoice', 'Tanggal', 'Pembeli', 'WhatsApp', 'Penerimaan', 'Kota', 'Ongkir', 'Produk', 'Status', 'Total']);

        foreach ($orders as $order) {
            fputcsv($out, array_map([$this, 'csvSafe'], [
                $order->invoice_number,
                $order->created_at->format('Y-m-d H:i'),
                $order->customer_name,
                $order->customer_phone,
                $order->shipping_address,
                $order->shipping_city,
                $order->shipping_cost,
                $order->items
                    ->map(fn ($i) => $i->product_name.($i->size ? " ({$i->size})" : '')." x{$i->quantity}")
                    ->implode('; '),
                $order->status_label,
                $order->total_amount,
            ]));
        }

        fclose($out);
    }, 'pesanan-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
}
private function filtered(Request $request, bool $withStatus = true): Builder
{
    $status = (string) $request->query('status');
    $q = trim((string) $request->query('q'));
    $from = $this->validDate($request->query('dari'));
    $to = $this->validDate($request->query('sampai'));

    return Order::query()
        ->when($withStatus && isset(Order::STATUSES[$status]), fn ($query) => $query->where('status', $status))
        ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
            $w->where('invoice_number', 'like', "%{$q}%")
                ->orWhere('customer_name', 'like', "%{$q}%")
                ->orWhere('customer_phone', 'like', "%{$q}%");
        }))
        ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
        ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to));
}

private function validDate(mixed $value): ?string
{
    return is_string($value) && Carbon::hasFormat($value, 'Y-m-d') ? $value : null;
}

/** Cegah formula Excel dari teks yang diawali = + - @ */
private function csvSafe(mixed $value): string
{
    $value = (string) $value;

    return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
}

    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function proof(Order $order)
{
    abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
    $disk = Storage::disk('local');

    return $disk->response($order->payment_proof);
}

    public function verify(Order $order)
    {
        try {
            DB::transaction(function () use ($order) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== 'pending_verification') {
                    throw new \RuntimeException('Status pesanan sudah berubah. Muat ulang halaman.');
                }

                $locked->load('items');
                $needs = $locked->items->groupBy('product_id');

                $products = Product::whereIn('id', $needs->keys())->lockForUpdate()->get()->keyBy('id');

                foreach ($needs as $productId => $rows) {
                    $need = $rows->sum('quantity');
                    $product = $products->get($productId);

                    if (! $product || $product->stock < $need) {
                        $available = $product?->stock ?? 0;
                        throw new \RuntimeException(
                            "Stok {$rows->first()->product_name} tidak cukup (butuh {$need}, tersedia {$available}). "
                            .'Tambah stok produk atau batalkan pesanan.'
                        );
                    }
                }

                foreach ($needs as $productId => $rows) {
                    $products->get($productId)->decrement('stock', $rows->sum('quantity'));
                }

                $locked->update(['status' => 'processing']);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

                OrderNotifier::send($order->refresh(), 'verified');

        return back()->with('success', 'Pembayaran diverifikasi. Pesanan diproses dan stok dikurangi.');
    }

    public function reject(Request $request, Order $order)
{
    if ($order->status !== 'pending_verification') {
        return back()->with('error', 'Hanya pesanan berstatus Menunggu Verifikasi yang bisa ditolak.');
    }

    $data = $request->validate([
        'reason' => ['required', 'string', 'min:5', 'max:300'],
    ], [
        'reason.required' => 'Alasan penolakan wajib diisi.',
        'reason.min' => 'Alasan terlalu pendek (minimal 5 karakter).',
        'reason.max' => 'Alasan maksimal 300 karakter.',
    ]);

    if ($order->payment_proof) {
        Storage::disk('local')->delete($order->payment_proof);
    }

    $order->update([
        'payment_proof' => null,
        'status' => 'pending_payment',
        'rejection_reason' => $data['reason'],
    ]);

    OrderNotifier::send($order, 'rejected');

    return back()->with('success', 'Bukti ditolak. Pembeli dapat mengunggah ulang bukti transfer.');
}

public function ship(Request $request, Order $order)
{
    if ($order->status !== 'processing' || $order->is_pickup) {
        return back()->with('error', 'Hanya pesanan kirim berstatus Diproses yang bisa ditandai dikirim.');
    }

    $data = $request->validate([
        'courier' => ['required', 'string', 'max:50'],
        'tracking_number' => ['required', 'string', 'max:60'],
    ], [
        'courier.required' => 'Pilih kurir.',
        'tracking_number.required' => 'Nomor resi wajib diisi.',
    ]);

    $order->update([
        'status' => 'shipped',
        'shipping_courier' => $data['courier'],
        'tracking_number' => trim($data['tracking_number']),
        'shipped_at' => now(),
    ]);

    OrderNotifier::send($order, 'shipped');

    return back()->with('success', 'Pesanan ditandai dikirim.');
}

public function complete(Order $order)
{
    if (! in_array($order->status, ['processing', 'shipped'])) {
        return back()->with('error', 'Hanya pesanan yang sedang diproses atau dikirim yang bisa diselesaikan.');
    }

    $order->update(['status' => 'completed']);

    return back()->with('success', 'Pesanan ditandai selesai.');
}

    public function cancel(Order $order)
    {
        if (! in_array($order->status, ['pending_payment', 'pending_verification'])) {
            return back()->with('error', 'Pesanan ini tidak bisa dibatalkan.');
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Pesanan dibatalkan.');
    }
    public function refunded(Order $order)
{
    if (! $order->needs_refund) {
        return back()->with('error', 'Pesanan ini tidak membutuhkan refund.');
    }

    $order->update(['refunded_at' => now()]);

    return back()->with('success', 'Refund ditandai selesai.');
}
}