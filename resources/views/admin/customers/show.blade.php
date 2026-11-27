@extends('layouts.admin')
@section('title', $customer->name)

@section('content')
<a href="{{ route('admin.customers.index') }}" class="text-[13px] font-semibold text-brand hover:underline">← Kembali ke pelanggan</a>
<h1 class="mb-5 mt-3 text-[28px] font-extrabold tracking-[-.03em]">{{ $customer->name }}</h1>

<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Email', $customer->email],
        ['WhatsApp', $customer->phone ?? '—'],
        ['Total pesanan', $orders->total()],
        ['Total belanja', 'Rp '.number_format($spent, 0, ',', '.')],
    ] as [$label, $value])
        <div class="rounded-2xl border border-line bg-white p-4">
            <div class="text-xs text-muted">{{ $label }}</div>
            <div class="mt-1 break-all text-lg font-extrabold text-brand">{{ $value }}</div>
        </div>
    @endforeach
</div>
<p class="mt-2 text-xs text-muted">Bergabung {{ $customer->created_at->translatedFormat('d M Y') }}. Total belanja menghitung pesanan berstatus Diproses dan Selesai.</p>

<h2 class="mb-3 mt-6 text-lg font-extrabold tracking-[-.02em]">Riwayat pesanan</h2>
<div class="overflow-hidden rounded-2xl border border-line bg-white">
    <table class="w-full border-collapse text-[13px]">
        <thead class="bg-tint text-left text-[11px] tracking-[.06em] text-muted">
            <tr>
                <th class="px-4 py-2.5">INVOICE</th><th class="px-4 py-2.5">ITEM</th>
                <th class="px-4 py-2.5">TOTAL</th><th class="px-4 py-2.5">STATUS</th>
                <th class="px-4 py-2.5">TANGGAL</th><th class="px-4 py-2.5">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr class="transition hover:bg-[#F8FAFF]">
                    <td class="border-t border-line px-4 py-2.5 font-semibold">{{ $order->invoice_number }}</td>
                    <td class="border-t border-line px-4 py-2.5">{{ $order->items_count }} produk</td>
                    <td class="border-t border-line px-4 py-2.5"><b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b></td>
                    <td class="border-t border-line px-4 py-2.5"><x-order-status :order="$order" /></td>
                    <td class="border-t border-line px-4 py-2.5 text-muted">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td class="border-t border-line px-4 py-2.5"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="border-t border-line px-4 py-10 text-center text-muted">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="flex items-center justify-between border-t border-line px-4 py-3 text-xs text-muted">
        <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
        {{ $orders->links() }}
    </div>
</div>
@endsection