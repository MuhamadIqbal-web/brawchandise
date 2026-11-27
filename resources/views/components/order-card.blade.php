@props(['order'])

@php
    $shown = $order->items->take(2);
    $more = $order->items->count() - $shown->count();
@endphp

<article class="rounded-2xl border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-[0_10px_24px_rgba(15,37,115,.12)]">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <a href="{{ route('orders.show', $order) }}" class="font-extrabold text-brand">{{ $order->invoice_number }}</a>
            <div class="text-xs text-muted">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</div>
        </div>
        <x-order-status :order="$order" />
    </div>

    <ul class="mt-3 flex flex-col gap-1 text-[13px] text-ink-2">
        @foreach ($shown as $item)
            <li>{{ $item->product_name }}@if ($item->size) ({{ $item->size }})@endif × {{ $item->quantity }}</li>
        @endforeach
        @if ($more > 0)
            <li class="text-muted">+ {{ $more }} produk lainnya</li>
        @endif
    </ul>

    <div class="mt-4 flex items-center justify-between gap-2 border-t border-line pt-3">
    <div>
        <div class="text-xs text-muted">Total</div>
        <div class="font-extrabold">{{ \App\Services\Cart::rupiah($order->total_amount) }}</div>
    </div>
    <div class="flex items-center gap-2">
        @if (in_array($order->status, ['shipped', 'completed', 'cancelled']))
            <form action="{{ route('orders.reorder', $order) }}" method="POST">
                @csrf
                <button class="btn btn-sm">Beli lagi</button>
            </form>
        @endif
        <a href="{{ route('orders.show', $order) }}"
           class="btn btn-sm {{ $order->status === 'pending_payment' ? 'btn-primary border-brand' : '' }}">
            {{ $order->status === 'pending_payment' ? 'Bayar sekarang' : 'Lihat detail' }}
        </a>
    </div>
</div>
</article>