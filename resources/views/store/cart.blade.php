@extends('layouts.store')
@section('title', 'Keranjang')

@section('content')
<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> / <span class="text-ink">Keranjang</span>
    </nav>

    <h1 class="mb-6 text-[34px] font-extrabold leading-[1.1] tracking-[-.03em] sm:text-[44px]">
        Keranjang
        <span class="bg-[linear-gradient(transparent_62%,#C7D3F5_62%)] text-brand" data-count>{{ $count }}</span>
    </h1>

    @if ($items->isEmpty())
        <div class="rounded-2xl border border-line bg-surface px-6 py-16 text-center">
            <p class="text-lg font-bold">Keranjangmu masih kosong.</p>
            <p class="mt-1 text-[13px] text-muted">Yuk, pilih merchandise Brawijaya favoritmu.</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary mt-5">Mulai belanja →</a>
        </div>
    @else
        <div id="cart-msg" role="alert" class="mb-3 hidden rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-[13px] font-semibold text-danger"></div>

        <div class="grid items-start gap-6 lg:grid-cols-[1fr_340px]">
            {{-- Daftar item --}}
            <div class="flex flex-col gap-3">
                @foreach ($items as $item)
                    @php
                        $product = $item['product'];
                        $max = max($product->stock - collect($items)->where('product.id', $product->id)->where('key', '!=', $item['key'])->sum('qty'), 0);
                    @endphp
                    <div data-item class="flex flex-wrap items-center gap-4 rounded-2xl border border-line bg-white p-3.5 transition hover:-translate-y-0.5 hover:shadow-[0_10px_24px_rgba(15,37,115,.12)]">
                        <a href="{{ route('product.show', $product) }}"
                           class="flex h-[72px] w-[72px] flex-none items-center justify-center overflow-hidden rounded-[14px] bg-[linear-gradient(135deg,#EEF2FF,#DCE5FF)]">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="" class="h-full w-full object-cover">
                            @endif
                        </a>

                        <div class="min-w-[160px] flex-1">
                            <span class="inline-block rounded-full bg-soft px-2.5 py-0.5 text-[11px] font-semibold text-brand">{{ $product->category->name }}</span>
                            <a href="{{ route('product.show', $product) }}" class="mt-1.5 block text-sm font-semibold hover:text-brand">{{ $product->name }}</a>
                            <div class="mt-0.5 text-xs text-muted">
                                @if ($item['size']) Ukuran {{ $item['size'] }} · @endif{{ $product->price_formatted }} per pcs
                            </div>
                            <form action="{{ route('cart.remove', $item['key']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="cursor-pointer pt-1.5 text-xs font-semibold text-muted transition hover:text-brand">Hapus</button>
                            </form>
                        </div>

                        <form action="{{ route('cart.update', $item['key']) }}" method="POST" data-qty-form data-qty="{{ $item['qty'] }}" data-max="{{ $max }}"
                              class="flex items-center gap-2.5">
                            @csrf
                            @method('PATCH')
                            <button name="qty" value="{{ $item['qty'] - 1 }}" data-minus class="pg disabled:opacity-40" aria-label="Kurangi" @disabled($item['qty'] <= 1)>-</button>
                            <span data-qty-text class="min-w-5 text-center font-bold">{{ $item['qty'] }}</span>
                            <button name="qty" value="{{ $item['qty'] + 1 }}" data-plus class="pg disabled:opacity-40" aria-label="Tambah" @disabled($item['qty'] >= $max)>+</button>
                        </form>

                        <strong data-subtotal class="min-w-24 text-right text-brand">{{ \App\Services\Cart::rupiah($item['subtotal']) }}</strong>
                    </div>
                @endforeach

                <a href="{{ route('catalog') }}" class="mt-2 text-[13px] font-semibold text-brand">← Lanjut belanja</a>
            </div>

            {{-- Ringkasan --}}
            <aside class="rounded-3xl bg-[linear-gradient(135deg,#0F2573,#1E3FA3_65%,#6C92F0)] p-6 text-white lg:sticky lg:top-[76px]">
                <div class="text-lg font-extrabold tracking-[-.02em]">Ringkasan pesanan</div>
                <div class="mb-3.5 mt-5 flex justify-between text-[13px] opacity-90">
                    <span>Subtotal (<span data-count>{{ $count }}</span> barang)</span>
                    <span data-total>{{ \App\Services\Cart::rupiah($total) }}</span>
                </div>
                <div class="border-t border-white/30 pt-3.5">
                    <div class="text-[11px] tracking-[.08em] opacity-85">TOTAL BAYAR</div>
                    <div data-total class="mt-1 text-[28px] font-extrabold">{{ \App\Services\Cart::rupiah($total) }}</div>
                </div>
                <a href="{{ route('checkout.create') }}" class="btn mt-5 h-10 w-full border-white">{{ auth()->check() || ! config('shop.require_login') ? 'Checkout →' : 'Masuk & checkout →' }}</a>
                <p class="mt-3 text-xs leading-normal opacity-90">Pembayaran lewat transfer bank. Unggah bukti setelah checkout.</p>
            </aside>
        </div>

        <script>
            (function () {
                const msg = document.getElementById('cart-msg');
                const badge = document.getElementById('cart-badge');

                function showMsg(text) {
                    msg.textContent = text;
                    msg.classList.remove('hidden');
                }

                function sync(form, qty, max) {
                    form.dataset.qty = qty;
                    form.dataset.max = max;
                    const minus = form.querySelector('[data-minus]');
                    const plus = form.querySelector('[data-plus]');
                    minus.value = qty - 1;
                    plus.value = qty + 1;
                    minus.disabled = qty <= 1;
                    plus.disabled = qty >= max;
                    form.querySelector('[data-qty-text]').textContent = qty;
                }

                document.querySelectorAll('[data-qty-form]').forEach(function (form) {
                    form.addEventListener('submit', async function (e) {
                        e.preventDefault();
                        const btn = e.submitter;
                        if (!btn || btn.disabled) return;

                        const qty = Number(btn.value);
                        const row = form.closest('[data-item]');
                        const buttons = form.querySelectorAll('button');
                        buttons.forEach(b => b.disabled = true);
                        msg.classList.add('hidden');

                        try {
                            const res = await fetch(form.action, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value,
                                },
                                body: JSON.stringify({ qty: qty }),
                            });
                            const data = await res.json();

                            if (!res.ok) {
                                showMsg(data.message || 'Gagal memperbarui jumlah.');
                                sync(form, Number(form.dataset.qty), Number(form.dataset.max));
                                return;
                            }

                            sync(form, data.qty, data.max);
                            row.querySelector('[data-subtotal]').textContent = data.subtotal;
                            document.querySelectorAll('[data-count]').forEach(el => el.textContent = data.count);
                            document.querySelectorAll('[data-total]').forEach(el => el.textContent = data.total);
                            if (badge) badge.textContent = data.count;
                        } catch (err) {
                            showMsg('Terjadi kesalahan. Muat ulang halaman lalu coba lagi.');
                            sync(form, Number(form.dataset.qty), Number(form.dataset.max));
                        }
                    });
                });
            })();
        </script>
    @endif
</main>
@endsection