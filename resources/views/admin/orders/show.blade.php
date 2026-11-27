@extends('layouts.admin')
@section('title', $order->invoice_number)

@section('content')
@php
    $subtotal = $order->items->sum('subtotal');
    $shipping = (int) $order->shipping_cost;
$code = $order->total_amount - $subtotal - $shipping;
    $isPdf = $order->payment_proof && str_ends_with(strtolower($order->payment_proof), '.pdf');
@endphp

<a href="{{ route('admin.orders.index') }}" class="text-[13px] font-semibold text-brand hover:underline">← Kembali ke pesanan</a>
<div class="mb-5 mt-3 flex flex-wrap items-center gap-3">
    <h1 class="text-[28px] font-extrabold tracking-[-.03em]">{{ $order->invoice_number }}</h1>
    <x-order-status :order="$order" />
</div>

<div class="grid items-start gap-6 xl:grid-cols-[1fr_340px]">
    <div class="flex flex-col gap-4">
        {{-- Item --}}
        <section class="overflow-hidden rounded-2xl border border-line bg-white">
            <table class="w-full border-collapse text-[13px]">
                <thead class="bg-tint text-left text-[11px] tracking-[.06em] text-muted">
                    <tr>
                        <th class="px-4 py-2.5">PRODUK</th><th class="px-4 py-2.5">HARGA</th>
                        <th class="px-4 py-2.5">JUMLAH</th><th class="px-4 py-2.5 text-right">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="border-t border-line px-4 py-2.5 font-semibold">
                                {{ $item->product_name }}@if ($item->size) <span class="font-normal text-muted">· {{ $item->size }}</span>@endif
                            </td>
                            <td class="border-t border-line px-4 py-2.5">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="border-t border-line px-4 py-2.5">{{ $item->quantity }}</td>
                            <td class="border-t border-line px-4 py-2.5 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="flex flex-col items-end gap-1 border-t border-line px-4 py-3 text-[13px]">
                <span class="text-muted">Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                @if ($order->shipping_city)
    <span class="text-muted">Ongkir ({{ $order->shipping_city }}): Rp {{ number_format($shipping, 0, ',', '.') }}</span>
@endif
                @if ($code > 0) <span class="text-muted">Kode unik: Rp {{ number_format($code, 0, ',', '.') }}</span> @endif
                <b class="text-base text-brand">Total transfer: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b>
            </div>
        </section>

        {{-- Penerima --}}
        <section class="rounded-2xl border border-line bg-white p-5">
            <h2 class="font-extrabold">Data penerima</h2>
            <dl class="mt-3 grid gap-3 text-[13px] sm:grid-cols-2">
                <div><dt class="text-muted">Nama</dt><dd class="font-semibold">{{ $order->customer_name }}</dd></div>
                <div>
                    <dt class="text-muted">WhatsApp</dt>
                    <dd class="font-semibold">
                        <a class="text-brand hover:underline" target="_blank" rel="noopener"
                           href="https://wa.me/{{ preg_replace('/^(\+62|62|0)/', '62', $order->customer_phone) }}">{{ $order->customer_phone }}</a>
                    </dd>
                </div>
                <div class="sm:col-span-2"><dt class="text-muted">Penerimaan</dt><dd class="whitespace-pre-line font-semibold">{{ $order->shipping_address }}</dd></div>
                @if ($order->notes)
                    <div class="sm:col-span-2"><dt class="text-muted">Catatan</dt><dd class="whitespace-pre-line font-semibold">{{ $order->notes }}</dd></div>
                @endif
                <div><dt class="text-muted">Dibuat</dt><dd class="font-semibold">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
            </dl>
        </section>

        {{-- Bukti --}}
        <section class="rounded-2xl border border-line bg-white p-5">
            <h2 class="font-extrabold">Bukti transfer</h2>
            @if ($order->payment_proof)
                @if ($isPdf)
                    <a href="{{ route('admin.orders.proof', $order) }}" target="_blank" class="btn mt-3">Buka PDF bukti transfer</a>
                @else
                    <a href="{{ route('admin.orders.proof', $order) }}" target="_blank">
                        <img src="{{ route('admin.orders.proof', $order) }}" alt="Bukti transfer"
                             class="mt-3 max-h-[420px] rounded-xl border border-line object-contain">
                    </a>
                @endif
            @else
                <p class="mt-2 text-[13px] text-muted">Pembeli belum mengunggah bukti.</p>
            @endif
        </section>
    </div>

    {{-- Aksi --}}
    @php
    $waPhone = \App\Models\Order::normalizePhone($order->customer_phone);
    $link = route('orders.show', $order);
    $waText = match ($order->status) {
        'pending_payment' => $order->rejection_reason
            ? "Halo {$order->customer_name}, bukti transfer pesanan {$order->invoice_number} belum bisa kami terima: {$order->rejection_reason}. Mohon unggah ulang di {$link}"
            : "Halo {$order->customer_name}, kami menunggu pembayaran pesanan {$order->invoice_number}. Detail dan rekening: {$link}",
        'pending_verification' => "Halo {$order->customer_name}, bukti transfer pesanan {$order->invoice_number} sedang kami periksa.",
        'processing' => "Halo {$order->customer_name}, pembayaran pesanan {$order->invoice_number} sudah kami verifikasi dan sedang diproses.",
        'shipped' => "Halo {$order->customer_name}, pesanan {$order->invoice_number} sudah dikirim via {$order->shipping_courier}, resi {$order->tracking_number}. Detail: {$link}",
        'completed' => "Halo {$order->customer_name}, terima kasih sudah belanja di Brawchandise!",
        default => "Halo {$order->customer_name}, terkait pesanan {$order->invoice_number}.",
    };
@endphp

<aside class="rounded-2xl border border-line bg-white p-5 xl:sticky xl:top-8">
    <h2 class="font-extrabold">Tindakan</h2>
    <div class="mt-3 flex flex-col gap-2.5">
        @if ($order->status === 'pending_verification')
            <form action="{{ route('admin.orders.verify', $order) }}" method="POST"
                  onsubmit="return confirm('Verifikasi pembayaran dan kurangi stok?')">
                @csrf
                <button class="btn btn-primary w-full">Verifikasi &amp; Proses Pesanan</button>
            </form>

            <form action="{{ route('admin.orders.reject', $order) }}" method="POST" class="flex flex-col gap-2"
                  onsubmit="return confirm('Tolak bukti ini? Pembeli harus mengunggah ulang.')">
                @csrf
                <textarea name="reason" rows="2" maxlength="300" required
                          placeholder="Alasan penolakan, mis. nominal tidak sesuai"
                          class="input h-auto resize-y py-2.5 @error('reason') input-error @enderror">{{ old('reason') }}</textarea>
                @error('reason') <span class="error-text">{{ $message }}</span> @enderror
                <button class="btn w-full">Tolak Bukti</button>
            </form>

        @elseif ($order->status === 'processing')
            @if (! $order->is_pickup)
                <form action="{{ route('admin.orders.ship', $order) }}" method="POST" class="flex flex-col gap-2">
                    @csrf
                    <select name="courier" class="input @error('courier') input-error @enderror">
                        <option value="">Pilih kurir…</option>
                        @foreach (['JNE', 'J&T', 'SiCepat', 'AnterAja', 'Pos Indonesia', 'GoSend / Grab', 'Lainnya'] as $courier)
                            <option value="{{ $courier }}" @selected(old('courier') === $courier)>{{ $courier }}</option>
                        @endforeach
                    </select>
                    @error('courier') <span class="error-text">{{ $message }}</span> @enderror

                    <input name="tracking_number" value="{{ old('tracking_number') }}" maxlength="60" placeholder="Nomor resi"
                           class="input @error('tracking_number') input-error @enderror">
                    @error('tracking_number') <span class="error-text">{{ $message }}</span> @enderror

                    <button class="btn btn-primary w-full">Tandai Dikirim</button>
                </form>
            @endif

            <form action="{{ route('admin.orders.complete', $order) }}" method="POST"
                  onsubmit="return confirm('Tandai pesanan selesai?')">
                @csrf
                <button class="btn {{ $order->is_pickup ? 'btn-primary' : '' }} w-full">Tandai Selesai</button>
            </form>

        @elseif ($order->status === 'shipped')
            <div class="rounded-xl bg-surface p-3 text-[13px]">
                <div class="text-muted">{{ $order->shipping_courier }}</div>
                <div class="font-semibold">Resi: {{ $order->tracking_number }}</div>
            </div>
            <form action="{{ route('admin.orders.complete', $order) }}" method="POST"
                  onsubmit="return confirm('Tandai pesanan selesai?')">
                @csrf
                <button class="btn btn-primary w-full">Tandai Selesai</button>
            </form>
        @endif

        @if (in_array($order->status, ['pending_payment', 'pending_verification']))
            <form action="{{ route('admin.orders.cancel', $order) }}" method="POST"
                  onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                <button class="btn w-full text-danger hover:border-danger">Batalkan Pesanan</button>
            </form>
        @endif
@if ($order->needs_refund)
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-[13px] text-amber-800">
        Pembeli sudah mengunggah bukti transfer. Kembalikan dana secara manual, lalu tandai selesai.
    </div>
    <form action="{{ route('admin.orders.refunded', $order) }}" method="POST"
          onsubmit="return confirm('Tandai refund sudah diselesaikan?')">
        @csrf
        <button class="btn btn-primary w-full">Tandai refund selesai</button>
    </form>
@elseif ($order->refunded_at)
    <p class="text-[13px] text-muted">Refund selesai pada {{ $order->refunded_at->format('d/m/Y H:i') }}.</p>
@endif
        @if (in_array($order->status, ['completed', 'cancelled']))
            <p class="text-[13px] text-muted">Tidak ada tindakan lagi untuk pesanan ini.</p>
        @endif

        <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode($waText) }}" target="_blank" rel="noopener"
           class="btn w-full">Kabari via WhatsApp</a>
    </div>

    @if ($order->customer_email)
        <p class="mt-3 text-xs text-muted">Email: {{ $order->customer_email }}</p>
    @endif

    <a href="{{ route('orders.show', $order) }}" target="_blank" class="mt-4 block text-xs font-semibold text-brand hover:underline">Lihat halaman pembeli →</a>
</aside>
</div>
@endsection