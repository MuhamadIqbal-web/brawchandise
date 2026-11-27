@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <h1 class="text-[32px] font-extrabold tracking-[-.03em]">Dashboard</h1>
    <p class="mt-1 text-[13px] text-muted">Ringkasan toko Brawchandise.</p>

    {{-- Perlu tindakan --}}
    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['Menunggu verifikasi', $toVerify, route('admin.orders.index', ['status' => 'pending_verification']), 'Periksa bukti transfer'],
            ['Siap dikirim / diserahkan', $toShip, route('admin.orders.index', ['status' => 'processing']), 'Isi resi atau tandai selesai'],
            ['Perlu refund', $toRefund, route('admin.orders.index', ['status' => 'cancelled']), 'Dibatalkan setelah transfer'],
        ] as [$label, $value, $url, $hint])
            <a href="{{ $url }}"
               class="block rounded-2xl border p-5 transition hover:-translate-y-0.5 {{ $value > 0 ? 'border-brand bg-soft' : 'border-line bg-white' }}">
                <p class="text-xs text-muted">{{ $label }}</p>
                <p class="mt-1 text-[32px] font-extrabold text-brand">{{ $value }}</p>
                <p class="text-xs text-muted">{{ $hint }}</p>
            </a>
        @endforeach
    </div>

    {{-- Ringkasan --}}
    <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Omzet bulan ini', \App\Services\Cart::rupiah($monthSales)],
            ['Pesanan hari ini', $todayCount],
            ['Total pesanan', $orderCount],
            ['Produk (habis: '.$outOfStock.')', $productCount],
        ] as [$label, $value])
            <div class="rounded-2xl border border-line bg-white p-5">
                <p class="text-xs text-muted">{{ $label }}</p>
                <p class="mt-1 text-[26px] font-extrabold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[1.6fr_1fr]">
        {{-- Pesanan terbaru --}}
        <section class="overflow-hidden rounded-2xl border border-line bg-white">
            <div class="flex items-center justify-between px-5 py-4">
                <h2 class="font-extrabold">Pesanan terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat semua</a>
            </div>
            <table class="w-full border-collapse text-[13px]">
                <tbody>
                    @forelse ($recent as $order)
                        <tr class="transition hover:bg-[#F8FAFF]">
                            <td class="border-t border-line px-5 py-2.5">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-brand hover:underline">{{ $order->invoice_number }}</a>
                                <div class="text-xs text-muted">{{ $order->customer_name }}</div>
                            </td>
                            <td class="border-t border-line px-3 py-2.5"><b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b></td>
                            <td class="border-t border-line px-5 py-2.5 text-right">
                                <x-order-status :order="$order" />
                                @if ($order->needs_refund)
                                    <span class="pill ml-1 bg-amber-100 text-amber-800">Perlu refund</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="border-t border-line px-5 py-8 text-center text-muted">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        {{-- Stok menipis --}}
        <section class="rounded-2xl border border-line bg-white p-5">
            <h2 class="font-extrabold">Stok menipis</h2>
            <p class="text-xs text-muted">Produk aktif dengan stok 5 atau kurang.</p>

            <ul class="mt-3 flex flex-col gap-2.5 text-[13px]">
                @forelse ($lowStock as $product)
                    <li class="flex items-center justify-between gap-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="min-w-0 truncate font-semibold hover:text-brand">{{ $product->name }}</a>
                        <span class="pill flex-none {{ $product->stock === 0 ? 'bg-red-100 text-danger' : 'bg-amber-100 text-amber-800' }}">
                            {{ $product->stock === 0 ? 'Habis' : 'Sisa '.$product->stock }}
                        </span>
                    </li>
                @empty
                    <li class="text-muted">Semua stok aman.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection