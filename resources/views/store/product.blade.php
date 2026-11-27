@extends('layouts.store')
@section('title', $product->name)

@section('content')
@php
    $sizes = $product->sizes ?? [];
    $soldOut = $product->stock <= 0;
    $selectedSize = old('size', in_array('M', $sizes) ? 'M' : ($sizes[0] ?? null));
@endphp

<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> /
        <a href="{{ route('catalog') }}">Katalog</a> /
        <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <div class="grid items-center gap-12 md:grid-cols-2">
        {{-- Foto --}}
        <div class="relative flex aspect-square max-h-[480px] items-center justify-center overflow-hidden rounded-3xl bg-[linear-gradient(135deg,#EEF2FF,#C7D6FF)] font-semibold text-brand">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
            @else
                [Foto utama produk]
            @endif
            <span class="absolute left-4 top-4 rounded-full bg-white px-3 py-[3px] text-[11px]">{{ $product->category->name }}</span>
            @if ($product->is_bestseller)
                <span class="absolute right-4 top-4 rounded-full bg-brand px-3 py-[3px] text-[11px] text-white">Terlaris</span>
            @endif
        </div>

        {{-- Info & pembelian --}}
        <div>
            <h1 class="mb-2.5 text-[32px] font-extrabold leading-[1.15] tracking-[-.03em]">{{ $product->name }}</h1>
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-[28px] font-extrabold text-brand">{{ $product->price_formatted }}</span>
                <span class="rounded-full bg-soft px-3 py-[3px] text-xs font-semibold text-brand">
                    @if ($soldOut) Stok habis @else Stok tersedia: {{ $product->stock }} @endif
                </span>
            </div>

            @if ($product->description)
                <p class="mt-4 whitespace-pre-line text-sm leading-[1.7] text-ink-2">{{ $product->description }}</p>
            @endif

            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if (count($sizes))
                    <div class="mb-2.5 mt-5 text-[13px] font-semibold">Pilih ukuran</div>
                    <div class="flex gap-2">
                        @foreach ($sizes as $size)
                            <label class="cursor-pointer">
                                <input type="radio" name="size" value="{{ $size }}" class="peer sr-only"
                                       @checked($selectedSize === $size)>
                                <span class="inline-flex h-[34px] min-w-11 items-center justify-center rounded-full border border-field bg-white px-3.5 text-[13px] font-semibold transition hover:border-brand peer-checked:border-brand peer-checked:bg-brand-light peer-checked:text-brand peer-focus-visible:ring-[3px] peer-focus-visible:ring-mist">
                                    {{ $size }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('size') <p class="error-text mt-1.5">{{ $message }}</p> @enderror
                @endif

                <div class="mb-2.5 mt-5 text-[13px] font-semibold">Jumlah</div>
                <div id="stepper" data-max="{{ $available }}" class="flex items-center gap-3">
                    <button type="button" id="minus" class="pg disabled:opacity-40" aria-label="Kurangi" disabled>-</button>
                    <span id="qty-text" class="min-w-6 text-center font-bold">1</span>
                    <button type="button" id="plus" class="pg disabled:opacity-40" aria-label="Tambah" @disabled($available <= 1)>+</button>
                    <input type="hidden" name="qty" id="qty" value="1">
                </div>
                @error('qty') <p class="error-text mt-1.5">{{ $message }}</p> @enderror

                @if ($soldOut)
                    <button type="button" disabled class="btn btn-primary mt-6 h-10 w-full cursor-not-allowed opacity-50">Stok habis</button>
                @elseif ($available <= 0)
                    <button type="button" disabled class="btn btn-primary mt-6 h-10 w-full cursor-not-allowed opacity-50">Jumlah maksimal sudah ada di keranjang</button>
                    <p class="mt-2.5 text-center text-xs text-muted"><a href="{{ route('cart.index') }}" class="font-semibold text-brand">Lihat keranjang →</a></p>
                @else
                    <button class="btn btn-primary mt-6 h-10 w-full">Tambah ke keranjang</button>
                @endif
                <p class="mt-2.5 text-center text-xs text-muted">Pesanan diproses setelah bukti transfer diverifikasi admin.</p>
            </form>
        </div>
    </div>

    <section class="pt-14">
        <h2 class="mb-4 text-[22px] font-extrabold tracking-[-.02em]">Cara bayarnya gampang.</h2>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach ([
                ['01', 'Tambah ke keranjang', 'Pilih ukuran dan jumlah, lalu masukkan ke keranjang.'],
                ['02', 'Transfer sesuai total', 'Bayar ke rekening toko, lalu unggah bukti pembayaran.'],
                ['03', 'Tunggu verifikasi', 'Admin memeriksa bukti bayar dan memproses pesananmu.'],
            ] as $i => [$no, $title, $text])
                <div class="rounded-2xl border p-5 transition hover:-translate-y-1 hover:shadow-[0_14px_30px_rgba(15,37,115,.12)] {{ $i === 0 ? 'border-sky bg-soft' : 'border-line bg-white' }}">
                    <b class="text-[28px] font-extrabold text-brand">{{ $no }}</b>
                    <strong class="mb-1 mt-2 block text-sm">{{ $title }}</strong>
                    <p class="text-[13px] leading-relaxed text-ink-2">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>
</main>

<script>
    (function () {
        const stepper = document.getElementById('stepper');
        const max = Number(stepper.dataset.max);
        const qtyInput = document.getElementById('qty');
        const qtyText = document.getElementById('qty-text');
        const minus = document.getElementById('minus');
        const plus = document.getElementById('plus');
        let qty = 1;

        function render() {
            qtyInput.value = qty;
            qtyText.textContent = qty;
            minus.disabled = qty <= 1;
            plus.disabled = qty >= max;
        }
        minus.addEventListener('click', () => { if (qty > 1) { qty--; render(); } });
        plus.addEventListener('click', () => { if (qty < max) { qty++; render(); } });
        render();
    })();
</script>
@endsection