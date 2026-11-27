@extends('layouts.store')
@section('title', 'Pesanan '.$order->invoice_number)

@section('content')
@php
    $bank = config('shop.bank');
    $subtotal = $order->items->sum('subtotal');
    $shipping = (int) $order->shipping_cost;
    $code = $order->total_amount - $subtotal - $shipping;
    $canPay = in_array($order->status, ['pending_payment', 'pending_verification']);
    $isOwner = auth()->check() && $order->user_id !== null && $order->user_id === auth()->id();
    $banner = [
        'pending_payment' => 'Selesaikan pembayaran, lalu unggah bukti transfer di bawah.',
        'pending_verification' => 'Bukti pembayaran diterima. Admin sedang memeriksanya.',
        'processing' => 'Pembayaran terverifikasi. Pesananmu sedang diproses.',
        'shipped' => 'Pesananmu sudah dikirim. Cek nomor resi di bawah.',
        'completed' => 'Pesanan selesai. Terima kasih sudah belanja di Brawchandise!',
        'cancelled' => 'Pesanan ini dibatalkan.',
    ][$order->status];
@endphp

<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> / <span class="text-ink">Pesanan</span>
    </nav>

    <div class="mb-6 flex flex-wrap items-center gap-3">
        <h1 class="text-[28px] font-extrabold tracking-[-.03em] sm:text-[34px]">{{ $order->invoice_number }}</h1>
        <x-order-status :order="$order" />
    </div>

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[1fr_340px]">
        <div class="flex min-w-0 flex-col gap-4">
            <div class="rounded-xl border border-sky bg-soft px-4 py-3 text-[13px] font-semibold text-brand">{{ $banner }}</div>

            {{-- Batas waktu bayar --}}
            @if ($order->status === 'pending_payment' && config('shop.order_expiry_hours') > 0)
                <p class="text-xs text-muted">
                    Bayar sebelum <b>{{ $order->updated_at->copy()->addHours(config('shop.order_expiry_hours'))->format('d/m/Y H:i') }} WIB</b>,
                    atau pesanan dibatalkan otomatis.
                </p>
            @endif

            {{-- Alasan penolakan bukti --}}
            @if ($order->status === 'pending_payment' && $order->rejection_reason)
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-danger">
                    <b>Bukti transfer ditolak.</b> Alasan: {{ $order->rejection_reason }}.
                    Silakan unggah ulang bukti yang benar.
                </div>
            @endif

            {{-- Pengiriman --}}
            @if ($order->tracking_number)
                <section class="rounded-[20px] border border-line bg-white p-4 sm:p-6">
                    <h2 class="text-lg font-extrabold tracking-[-.02em]">Pengiriman</h2>
                    <dl class="mt-3 grid gap-3 text-[13px] sm:grid-cols-3">
                        <div><dt class="text-muted">Kurir</dt><dd class="font-semibold">{{ $order->shipping_courier }}</dd></div>
                        <div><dt class="text-muted">Nomor resi</dt><dd class="font-semibold">{{ $order->tracking_number }}</dd></div>
                        <div><dt class="text-muted">Dikirim</dt><dd class="font-semibold">{{ $order->shipped_at?->format('d/m/Y H:i') }}</dd></div>
                    </dl>
                </section>
            @endif

            {{-- Tindakan pembeli --}}
            <div class="flex flex-wrap items-start gap-3">
                @if (in_array($order->status, ['shipped', 'completed', 'cancelled']))
                    <form action="{{ route('orders.reorder', $order) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm">Beli lagi</button>
                    </form>
                @endif

                @if ($canPay)
                    <form action="{{ route('orders.cancel', $order) }}" method="POST" class="flex flex-wrap items-start gap-2"
                          onsubmit="return confirm('{{ $order->status === 'pending_verification'
                              ? 'Bukti transfer sudah terkirim. Jika kamu sudah transfer, pengembalian dana diproses manual lewat WhatsApp. Batalkan pesanan?'
                              : 'Batalkan pesanan ini?' }}')">
                        @csrf
                        @unless ($isOwner)
                            <input name="customer_phone" placeholder="WhatsApp pemesan (konfirmasi)"
                                   class="input h-8 w-full sm:w-56 text-xs @error('customer_phone') input-error @enderror">
                        @endunless
                        <button class="btn btn-sm text-danger hover:border-danger">Batalkan pesanan</button>
                    </form>
                @endif

                <a class="btn btn-sm" target="_blank" rel="noopener"
                   href="https://wa.me/{{ config('shop.contact.whatsapp') }}?text={{ rawurlencode('Halo Brawchandise, saya ingin bertanya tentang pesanan '.$order->invoice_number) }}">
                    Butuh bantuan? Chat WhatsApp
                </a>
            </div>
            @error('customer_phone') <span class="error-text">{{ $message }}</span> @enderror

            {{-- Tambahkan pesanan tamu ke akun --}}
            @auth
                @if (! $order->user_id)
                    @include('store.account._claim', ['invoice' => $order->invoice_number])
                @endif
            @endauth

            @if ($canPay)
                {{-- Instruksi transfer --}}
                <section class="rounded-[20px] border border-line bg-white p-6">
                    <h2 class="text-lg font-extrabold tracking-[-.02em]">Instruksi transfer</h2>
                    <p class="mt-1 text-[13px] text-muted">Transfer <b>tepat</b> sesuai total agar mudah diverifikasi.</p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-surface p-4">
                            <div class="text-[11px] tracking-[.08em] text-muted">TOTAL TRANSFER</div>
                            <div class="mt-1 text-2xl font-extrabold text-brand">{{ \App\Services\Cart::rupiah($order->total_amount) }}</div>
                        </div>
                        <div class="rounded-2xl bg-surface p-4">
                            <div class="text-[11px] tracking-[.08em] text-muted">{{ strtoupper($bank['name']) }}</div>
                           <div class="mt-1 flex flex-wrap items-center gap-2">
    <span id="rek" class="break-all text-xl font-extrabold tracking-wide sm:text-2xl">{{ $bank['number'] }}</span>
    <button type="button" id="copy-rek" class="btn btn-sm flex-none">Salin</button>
</div>
                            <div class="mt-1 text-xs text-muted">a.n. {{ $bank['holder'] }}</div>
                        </div>
                    </div>
                </section>

                {{-- Unggah bukti --}}
                <section class="rounded-[20px] border border-line bg-white p-6">
                    <h2 class="text-lg font-extrabold tracking-[-.02em]">
                        {{ $order->status === 'pending_verification' ? 'Ganti bukti transfer' : 'Unggah bukti transfer' }}
                    </h2>
                    <form action="{{ route('orders.proof', $order) }}" method="POST" enctype="multipart/form-data"
                          class="flex w-full flex-wrap items-start gap-2 sm:w-auto">
                        @csrf
                        <label for="payment_proof"
                               class="flex min-h-[140px] cursor-pointer flex-col items-center justify-center gap-1.5 rounded-2xl border-2 border-dashed border-sky bg-surface p-4 text-center text-[13px] text-muted transition hover:border-brand hover:bg-soft">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand text-xl text-white">+</span>
                            <strong id="proof-name" class="text-ink">Pilih file bukti transfer</strong>
                            JPG, PNG, atau PDF, maks. 2 MB
                        </label>
                        <input id="payment_proof" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" class="sr-only">
                        @error('payment_proof') <p class="error-text mt-1.5">{{ $message }}</p> @enderror
                        <button class="btn btn-primary mt-4">Kirim bukti</button>
                    </form>
                </section>
            @endif

            {{-- Penerima --}}
            <section class="rounded-[20px] border border-line bg-white p-6">
                <h2 class="text-lg font-extrabold tracking-[-.02em]">Data penerima</h2>
                <dl class="mt-3 grid gap-3 text-[13px] sm:grid-cols-2">
                    <div><dt class="text-muted">Nama</dt><dd class="font-semibold">{{ $order->customer_name }}</dd></div>
                    <div><dt class="text-muted">WhatsApp</dt><dd class="font-semibold">{{ $order->customer_phone }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-muted">Penerimaan</dt><dd class="whitespace-pre-line font-semibold">{{ $order->shipping_address }}</dd></div>
                    @if ($order->notes)
                        <div class="sm:col-span-2"><dt class="text-muted">Catatan</dt><dd class="whitespace-pre-line font-semibold">{{ $order->notes }}</dd></div>
                    @endif
                </dl>
            </section>
        </div>

        {{-- Ringkasan --}}
        <aside class="rounded-3xl bg-[linear-gradient(135deg,#0F2573,#1E3FA3_65%,#6C92F0)] p-5 sm:p-6 text-white lg:sticky lg:top-[76px]">
            <div class="text-lg font-extrabold tracking-[-.02em]">Ringkasan pesanan</div>
            <ul class="mt-4 flex flex-col gap-2.5 text-[13px]">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-3">
                        <span class="opacity-90">{{ $item->product_name }}@if ($item->size) ({{ $item->size }})@endif × {{ $item->quantity }}</span>
                        <span class="flex-none">{{ \App\Services\Cart::rupiah($item->subtotal) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 flex justify-between border-t border-white/30 pt-3.5 text-[13px] opacity-90">
                <span>Subtotal</span><span>{{ \App\Services\Cart::rupiah($subtotal) }}</span>
            </div>
            @if ($order->shipping_city)
                <div class="mt-2 flex justify-between text-[13px] opacity-90">
                    <span>Ongkir ({{ $order->shipping_city }})</span><span>{{ \App\Services\Cart::rupiah($shipping) }}</span>
                </div>
            @endif
            @if ($code > 0)
                <div class="mt-2 flex justify-between text-[13px] opacity-90">
                    <span>Kode unik</span><span>{{ \App\Services\Cart::rupiah($code) }}</span>
                </div>
            @endif
            <div class="mt-3.5 border-t border-white/30 pt-3.5">
                <div class="text-[11px] tracking-[.08em] opacity-85">TOTAL</div>
                <div class="mt-1 text-[28px] font-extrabold">{{ \App\Services\Cart::rupiah($order->total_amount) }}</div>
            </div>
            <p class="mt-3 text-xs leading-normal opacity-90">Simpan tautan halaman ini untuk memantau status pesananmu.</p>
        </aside>
    </div>
</main>

<script>
    (function () {
        const copy = document.getElementById('copy-rek');
        if (copy) {
            copy.addEventListener('click', async function () {
                const number = document.getElementById('rek').textContent.trim();
                try {
                    await navigator.clipboard.writeText(number);
                    copy.textContent = 'Tersalin ✓';
                } catch (e) {
                    copy.textContent = 'Salin manual';
                }
                setTimeout(() => copy.textContent = 'Salin', 2000);
            });
        }

        const file = document.getElementById('payment_proof');

// Kecilkan foto (maks. sisi 1600 px, JPEG) supaya ringan dan lolos batas ukuran
function compressImage(f) {
    return new Promise((resolve, reject) => {
        const img = new Image();
        const url = URL.createObjectURL(f);

        img.onload = () => {
            const max = 1600;
            const ratio = Math.min(1, max / Math.max(img.width, img.height));
            const w = Math.round(img.width * ratio);
            const h = Math.round(img.height * ratio);

            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, w, h);
            ctx.drawImage(img, 0, 0, w, h);

            canvas.toBlob(blob => {
                URL.revokeObjectURL(url);
                blob
                    ? resolve(new File([blob], f.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }))
                    : reject();
            }, 'image/jpeg', 0.82);
        };

        img.onerror = () => { URL.revokeObjectURL(url); reject(); };
        img.src = url;
    });
}

if (file) {
    file.addEventListener('change', async function () {
        const label = document.getElementById('proof-name');
        let f = file.files[0];

        if (!f) {
            label.textContent = 'Pilih file bukti transfer';
            return;
        }

        if (f.type.startsWith('image/') && f.size > 1024 * 1024) {
            try {
                f = await compressImage(f);
                const dt = new DataTransfer();
                dt.items.add(f);
                file.files = dt.files;
            } catch (e) { /* biarkan file asli, server yang memvalidasi */ }
        }

        const mb = (f.size / 1024 / 1024).toFixed(1);
        label.textContent = f.name + ' (' + mb + ' MB)' + (f.size > 2 * 1024 * 1024 ? ' — terlalu besar, maks. 2 MB' : '');
    });
}
    })();
</script>
@endsection
