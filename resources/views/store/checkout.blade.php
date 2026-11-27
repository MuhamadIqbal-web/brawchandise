@extends('layouts.store')
@section('title', 'Checkout')

@section('content')
<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> /
        <a href="{{ route('cart.index') }}">Keranjang</a> /
        <span class="text-ink">Checkout</span>
    </nav>

    <h1 class="mb-6 text-[34px] font-extrabold leading-[1.1] tracking-[-.03em] sm:text-[44px]">
        Checkout<span class="text-brand">.</span>
    </h1>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[1fr_340px]">
        @csrf

        {{-- Data penerima --}}
        <div class="flex flex-col gap-4 rounded-[20px] border border-line bg-white p-5 sm:p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
            <div class="field">
                <div class="field">
    <label for="customer_email">Email <span class="font-normal text-muted">(opsional, untuk kabar pesanan)</span></label>
    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', auth()->user()?->email) }}"
           placeholder="nama@email.com"
           class="input @error('customer_email') input-error @enderror">
    @error('customer_email') <span class="error-text">{{ $message }}</span> @enderror
</div>
                <label for="customer_name">Nama lengkap</label>
                <input id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}"
                       class="input @error('customer_name') input-error @enderror">
                @error('customer_name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="customer_phone">Nomor WhatsApp</label>
                <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}"
                       placeholder="081234567890"
                       class="input @error('customer_phone') input-error @enderror">
                @error('customer_phone') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <span>Cara penerimaan</span>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['kirim', 'Kirim ke alamat', 'Ongkir flat sesuai kota tujuan.'],
                        ['ambil', 'Ambil di kampus', 'COD area Universitas Brawijaya.'],
                    ] as [$value, $title, $text])
                        <label class="cursor-pointer">
                            <input type="radio" name="delivery" value="{{ $value }}" class="peer sr-only"
                                   @checked(old('delivery', 'kirim') === $value)>
                            <span class="block rounded-xl border border-field bg-white px-4 py-3 text-[13px] font-normal transition peer-checked:border-brand peer-checked:bg-soft peer-focus-visible:ring-[3px] peer-focus-visible:ring-mist">
                                <strong class="block font-semibold">{{ $title }}</strong>
                                <span class="text-muted">{{ $text }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('delivery') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div id="address-wrap" class="flex flex-col gap-4">
                <div class="field">
                    <label for="shipping_city">Kota tujuan</label>
                    <select id="shipping_city" name="shipping_city"
                            class="input @error('shipping_city') input-error @enderror">
                        <option value="">Pilih kota…</option>
                        @foreach ($rates as $rate)
                            <option value="{{ $rate->city }}" data-cost="{{ $rate->cost }}"
                                    @selected(old('shipping_city') === $rate->city)>
                                {{ $rate->city }} — {{ \App\Services\Cart::rupiah($rate->cost) }}
                            </option>
                        @endforeach
                    </select>
                    @error('shipping_city') <span class="error-text">{{ $message }}</span> @enderror
                    <span class="text-xs text-muted">
                        Kota belum ada? Hubungi kami lewat
                        <a class="text-brand underline" target="_blank" rel="noopener"
                           href="https://wa.me/{{ config('shop.contact.whatsapp') }}">WhatsApp</a>.
                    </span>
                </div>

                <div class="field">
                    <label for="shipping_address">Alamat lengkap</label>
                    <textarea id="shipping_address" name="shipping_address" rows="4" placeholder="Jalan, nomor, kecamatan, kode pos"
                              class="input h-auto resize-y py-2.5 @error('shipping_address') input-error @enderror">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field">
                <label for="notes">Catatan <span class="font-normal text-muted">(opsional)</span></label>
                <textarea id="notes" name="notes" rows="3" class="input h-auto resize-y py-2.5">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- Ringkasan --}}
        <aside class="rounded-3xl bg-[linear-gradient(135deg,#0F2573,#1E3FA3_65%,#6C92F0)] p-6 text-white lg:sticky lg:top-[76px]">
            <div class="text-lg font-extrabold tracking-[-.02em]">Ringkasan pesanan</div>

            <ul class="mt-4 flex flex-col gap-2.5 text-[13px]">
                @foreach ($items as $item)
                    <li class="flex justify-between gap-3">
                        <span class="opacity-90">
                            {{ $item['product']->name }}@if ($item['size']) ({{ $item['size'] }})@endif × {{ $item['qty'] }}
                        </span>
                        <span class="flex-none">{{ \App\Services\Cart::rupiah($item['subtotal']) }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 flex justify-between border-t border-white/30 pt-3.5 text-[13px] opacity-90">
                <span>Subtotal</span><span>{{ \App\Services\Cart::rupiah($subtotal) }}</span>
            </div>

            <div class="mt-2 flex justify-between text-[13px] opacity-90">
                <span>Ongkir</span><span id="ship-val">Pilih kota</span>
            </div>

            @if ($code > 0)
                <div class="mt-2 flex justify-between text-[13px] opacity-90">
                    <span>Kode unik</span><span>{{ \App\Services\Cart::rupiah($code) }}</span>
                </div>
            @endif

            <div class="mt-3.5 border-t border-white/30 pt-3.5">
                <div class="text-[11px] tracking-[.08em] opacity-85">TOTAL TRANSFER</div>
                <div id="total-val" class="mt-1 text-[28px] font-extrabold">{{ \App\Services\Cart::rupiah($total) }}</div>
            </div>

            <button class="btn mt-5 h-10 w-full border-white">Buat pesanan →</button>
            <p class="mt-3 text-xs leading-normal opacity-90">Pembayaran lewat transfer bank. Rekening tujuan tampil setelah pesanan dibuat.</p>
            <p class="mt-2 text-xs leading-normal opacity-90">
    Dengan membuat pesanan, kamu menyetujui
    <a href="{{ route('pages.show', 'syarat-ketentuan') }}" target="_blank" class="underline">Syarat &amp; Ketentuan</a> dan
    <a href="{{ route('pages.show', 'kebijakan-privasi') }}" target="_blank" class="underline">Kebijakan Privasi</a>.
</p>
        </aside>
    </form>
</main>

<script>
    (function () {
        const base = {{ (int) ($subtotal + $code) }};
        const wrap = document.getElementById('address-wrap');
        const city = document.getElementById('shipping_city');
        const shipVal = document.getElementById('ship-val');
        const totalVal = document.getElementById('total-val');
        const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

        function update() {
            const ambil = document.querySelector('input[name=delivery]:checked')?.value === 'ambil';
            wrap.classList.toggle('hidden', ambil);

            const opt = city.options[city.selectedIndex];
            const cost = ambil ? 0 : Number(opt?.dataset.cost || 0);

            shipVal.textContent = ambil ? 'Gratis' : (opt?.dataset.cost ? rp(cost) : 'Pilih kota');
            totalVal.textContent = rp(base + cost);
        }

        document.querySelectorAll('input[name=delivery]').forEach(r => r.addEventListener('change', update));
        city.addEventListener('change', update);
        update();
    })();
</script>
@endsection