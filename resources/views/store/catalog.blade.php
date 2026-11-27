@extends('layouts.store')
@section('title', 'Katalog')

@section('content')
<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> / <span class="text-ink">Katalog</span>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-8">
        <h1 class="text-[34px] font-extrabold leading-[1.1] tracking-[-.03em] sm:text-[44px]">
            Semua <span class="bg-[linear-gradient(transparent_62%,#C7D3F5_62%)] text-brand">merch.</span>
        </h1>
        <p class="max-w-[300px] text-[13px] leading-relaxed text-muted">
            Cari berdasarkan nama atau pilih kategori. Semua barang baru, stok selalu diperbarui.
        </p>
    </div>

    <form id="cari" action="{{ route('catalog') }}" method="GET"
          class="mt-6 flex items-center gap-2 rounded-full border border-[#E3E6F0] bg-tint py-1.5 pl-4 pr-1.5 focus-within:border-brand">
        @if ($activeSlug) <input type="hidden" name="kategori" value="{{ $activeSlug }}"> @endif
        <label for="q" class="sr-only">Cari produk</label>
        <input id="q" name="q" value="{{ $q }}" placeholder="Cari kaos, hoodie, tumbler..."
               class="min-w-0 flex-1 bg-transparent text-[13px] outline-none">
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('catalog', array_filter(['q' => $q])) }}"
           class="chip {{ $activeSlug ? '' : 'chip-on' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('catalog', array_filter(['kategori' => $category->slug, 'q' => $q])) }}"
               class="chip {{ $activeSlug === $category->slug ? 'chip-on' : '' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="mb-3 mt-5 text-xs text-muted">Menampilkan {{ $products->total() }} produk</div>

    @if ($products->count())
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-line bg-surface px-6 py-14 text-center">
            <p class="font-semibold">Produk tidak ditemukan.</p>
            <p class="mt-1 text-[13px] text-muted">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
            <a href="{{ route('catalog') }}" class="btn mt-4">Lihat semua produk</a>
        </div>
    @endif

    <div class="mt-8 flex justify-center">{{ $products->links() }}</div>
</main>
@endsection