@props(['product'])

@php
    $soldOut = $product->stock <= 0;
    $hasSizes = count($product->sizes ?? []) > 0;
    $url = route('product.show', $product);
@endphp

<article class="group relative overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-[0_14px_30px_rgba(15,37,115,.16)]">
    <a href="{{ $url }}"
       class="flex aspect-square items-center justify-center overflow-hidden bg-[linear-gradient(135deg,#EEF2FF,#DCE5FF)] text-xs font-semibold text-brand transition group-hover:bg-[linear-gradient(135deg,#E2EAFF,#BFD0FF)]">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
        @else
            Foto produk
        @endif
    </a>

    <span class="absolute left-2.5 top-2.5 rounded-full bg-white px-2.5 py-[3px] text-[11px] font-semibold text-brand shadow-[0_2px_6px_rgba(15,37,115,.12)]">
        {{ $product->category->name }}
    </span>
    @if ($soldOut)
        <span class="pill absolute right-2.5 top-2.5 bg-ink-2 text-white">Habis</span>
    @endif

    <div class="px-3.5 pb-3.5 pt-3">
        <a href="{{ $url }}" class="mb-1.5 block text-[13px] leading-snug hover:text-brand">{{ $product->name }}</a>
        <div class="flex items-center justify-between">
            <span class="text-[15px] font-bold text-brand">{{ $product->price_formatted }}</span>

            @if ($soldOut)
                <span class="ad cursor-not-allowed opacity-40 hover:rotate-0 hover:scale-100 hover:bg-brand" aria-label="Stok habis">+</span>
            @elseif ($hasSizes)
                <a href="{{ $url }}" class="ad" aria-label="Pilih ukuran {{ $product->name }}">+</a>
            @else
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="qty" value="1">
                    <input type="hidden" name="stay" value="1">
                    <button class="ad cursor-pointer" aria-label="Tambah {{ $product->name }} ke keranjang">+</button>
                </form>
            @endif
        </div>
    </div>
</article>