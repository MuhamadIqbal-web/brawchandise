@extends('layouts.admin')
@section('title', 'Pesanan')

@section('content')
@php
    $keep = array_filter(request()->only('q', 'dari', 'sampai'));
@endphp

<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <h1 class="text-[32px] font-extrabold tracking-[-.03em]">Pesanan</h1>
        <p class="mt-1 text-[13px] text-muted">Riwayat semua pesanan. Periksa bukti transfer dan proses pesanan masuk.</p>
    </div>
    <a href="{{ route('admin.orders.export', array_filter(request()->only('q', 'dari', 'sampai', 'status'))) }}" class="btn">Ekspor CSV</a>
</div>

<form action="{{ route('admin.orders.index') }}" method="GET" class="mt-5 flex flex-wrap items-end gap-3">
    @if ($status !== '') <input type="hidden" name="status" value="{{ $status }}"> @endif
    <div class="field w-64">
        <label for="q">Cari</label>
        <input id="q" name="q" value="{{ request('q') }}" placeholder="Invoice, nama, atau WhatsApp" class="input">
    </div>
    <div class="field">
        <label for="dari">Dari tanggal</label>
        <input id="dari" type="date" name="dari" value="{{ request('dari') }}" class="input">
    </div>
    <div class="field">
        <label for="sampai">Sampai tanggal</label>
        <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}" class="input">
    </div>
    <button class="btn btn-primary">Terapkan</button>
    @if ($keep)
        <a href="{{ route('admin.orders.index', array_filter(['status' => $status])) }}" class="btn">Reset</a>
    @endif
</form>

<div class="mt-4 flex flex-wrap gap-2">
    <a href="{{ route('admin.orders.index', $keep) }}" class="chip {{ $status === '' ? 'chip-on' : '' }}">Semua ({{ $counts->sum() }})</a>
    @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a href="{{ route('admin.orders.index', $keep + ['status' => $key]) }}" class="chip {{ $status === $key ? 'chip-on' : '' }}">
            {{ $label }} ({{ $counts[$key] ?? 0 }})
        </a>
    @endforeach
</div>

<div class="mb-2 mt-4 text-xs text-muted">
    {{ $orders->total() }} pesanan · Penjualan (diproses + selesai): <b class="text-ink">Rp {{ number_format($sales, 0, ',', '.') }}</b>
</div>

<div class="overflow-hidden rounded-2xl border border-line bg-white">
    <table class="w-full border-collapse text-[13px]">
        <thead class="bg-tint text-left text-[11px] tracking-[.06em] text-muted">
            <tr>
                <th class="px-4 py-2.5">INVOICE</th>
                <th class="px-4 py-2.5">PEMBELI</th>
                <th class="px-4 py-2.5">TOTAL</th>
                <th class="px-4 py-2.5">STATUS</th>
                <th class="px-4 py-2.5">TANGGAL</th>
                <th class="px-4 py-2.5">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr class="transition hover:bg-[#F8FAFF]">
                    <td class="border-t border-line px-4 py-2.5 font-semibold">{{ $order->invoice_number }}</td>
                    <td class="border-t border-line px-4 py-2.5">
                        {{ $order->customer_name }}
                        @if ($order->user_id)
                            <a href="{{ route('admin.customers.show', $order->user_id) }}" class="ml-1 text-xs font-semibold text-brand hover:underline">akun</a>
                        @else
                            <span class="ml-1 text-xs text-muted">tamu</span>
                        @endif
                    </td>
                    <td class="border-t border-line px-4 py-2.5"><b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b></td>
                                        <td class="border-t border-line px-4 py-2.5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <x-order-status :order="$order" />
                            @if ($order->needs_refund)
                                <span class="pill bg-amber-100 text-amber-800">Perlu refund</span>
                            @endif
                        </div>
                    </td>
                    <td class="border-t border-line px-4 py-2.5 text-muted">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td class="border-t border-line px-4 py-2.5">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="border-t border-line px-4 py-10 text-center text-muted">Tidak ada pesanan yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="flex items-center justify-between border-t border-line px-4 py-3 text-xs text-muted">
        <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
        {{ $orders->links() }}
    </div>
</div>
@endsection