@extends('layouts.store')

@section('content')
@php
    $tileStyles = [
        'bg-[linear-gradient(135deg,#0F2573,#1E3FA3)] text-white',
        'bg-soft text-brand',
        'bg-brand-mid text-white',
        'bg-mist text-brand',
        'bg-brand text-white',
    ];
    $floatPos = ['--r:-7deg;left:0;top:50px', '--r:5deg;left:140px;top:0', '--r:-3deg;left:270px;top:96px'];
@endphp

{{-- HERO --}}
<section class="wrap pt-6">
    <div class="relative grid items-center gap-8 overflow-hidden rounded-3xl bg-[linear-gradient(120deg,#0F2573_0%,#1E3FA3_45%,#6C92F0_100%)] px-6 py-10 text-white sm:px-12 lg:grid-cols-[1.1fr_1fr]">
        <div class="absolute -right-20 -top-24 h-[360px] w-[360px] rounded-full bg-[radial-gradient(circle,rgba(255,255,255,.28),rgba(255,255,255,0)_70%)]"></div>

        <div class="relative">
            <span class="eyebrow bg-white/20 text-white">MERCHANDISE UNIVERSITAS BRAWIJAYA</span>
            <h1 class="my-4 text-[34px] font-extrabold leading-[1.12] tracking-[-.03em] sm:text-[44px]">
                Tampil <span class="bg-[linear-gradient(transparent_62%,rgba(255,255,255,.3)_62%)]">Brawijaya,</span> setiap hari.
            </h1>
            <p class="mb-6 max-w-[440px] text-[15px] leading-relaxed opacity-90">
                Topi, kaos, hoodie, jaket, dan tumbler untuk mahasiswa, alumni, dan keluarga besar UB.
            </p>
            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('catalog') }}" class="btn h-10 border-white px-5 hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(0,0,0,.25)]">Belanja Sekarang →</a>
                <a href="{{ route('home') }}#kategori" class="btn h-10 border-white/60 bg-transparent px-5 text-white hover:bg-white/15">Lihat Koleksi</a>
            </div>
        </div>

        <div class="relative hidden h-[310px] lg:block">
            @foreach ($featured as $i => $p)
                <a href="{{ route('product.show', $p) }}" class="float-card" style="{{ $floatPos[$i] }}">
                    <span class="flex aspect-square items-center justify-center overflow-hidden rounded-xl bg-[linear-gradient(135deg,#EEF2FF,#DCE5FF)] font-semibold text-brand">
                        @if ($p->image_url)
                            <img src="{{ $p->image_url }}" alt="" class="h-full w-full object-cover">
                        @else
                            Foto
                        @endif
                    </span>
                    <span>{{ \Illuminate\Support\Str::limit($p->name, 22) }}<br><b>{{ $p->price_formatted }}</b></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- MARQUEE --}}
<div class="mt-8 overflow-hidden bg-brand py-2.5 text-[13px] font-bold tracking-[.05em] text-white" aria-hidden="true">
    <div class="marquee">
        @for ($i = 0; $i < 16; $i++)
            <span>#KitaSatuBrawijaya</span>
        @endfor
    </div>
</div>

{{-- KATEGORI (BENTO) --}}
<section id="kategori" class="wrap pt-12">
    <span class="eyebrow">KATEGORI</span>
    <h2 class="mt-2 text-[22px] font-extrabold tracking-[-.02em]">Pilih gayamu.</h2>

    <div class="mt-4 grid auto-rows-[190px] grid-cols-2 gap-3.5 lg:grid-cols-4">
        @foreach ($categories as $i => $category)
            @php $style = $tileStyles[$i % count($tileStyles)]; $big = $i === 0; @endphp
            <a href="{{ route('catalog', ['kategori' => $category->slug]) }}"
               class="group relative flex flex-col justify-between overflow-hidden rounded-[20px] p-[18px] font-bold transition hover:-translate-y-1 hover:shadow-[0_14px_30px_rgba(15,37,115,.18)] {{ $style }} {{ $big ? 'col-span-2 row-span-2 text-[22px]' : 'text-base' }}">
                @if ($category->image_url)
                    <img src="{{ $category->image_url }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30">
                @endif
                <span class="relative">{{ $category->name }}</span>
                <div class="relative flex items-end justify-between">
                    <i class="flex h-[30px] w-[30px] items-center justify-center rounded-full bg-white text-sm not-italic text-brand transition group-hover:translate-x-1.5">→</i>
                    @unless ($category->image_url)
                        <small class="text-xs font-semibold opacity-80">{{ $big ? 'Foto kategori' : 'Foto' }}</small>
                    @endunless
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- TERBARU --}}
<section class="wrap pt-12">
    <div class="mb-4 flex items-end justify-between">
        <div>
            <span class="eyebrow">TERBARU</span>
            <h2 class="mt-2 text-[22px] font-extrabold tracking-[-.02em]">Baru datang.</h2>
        </div>
        <a href="{{ route('catalog') }}" class="text-[13px] font-semibold text-brand">Buka katalog →</a>
    </div>
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($latest as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

{{-- CARA BELI --}}
<section id="cara-beli" class="wrap pt-12">
    <div class="rounded-3xl bg-soft p-9">
        <span class="eyebrow bg-white">CARA BELI</span>
        <h2 class="mb-6 mt-2.5 text-[22px] font-extrabold tracking-[-.02em]">Tiga langkah, selesai.</h2>
        <div class="grid gap-7 md:grid-cols-3">
            @foreach ([
                ['01', 'Pilih & masukkan keranjang', 'Telusuri katalog, pilih ukuran dan jumlah, lalu masukkan ke keranjang.'],
                ['02', 'Transfer sesuai total', 'Bayar lewat transfer bank sesuai total, lalu unggah bukti pembayaran.'],
                ['03', 'Pesanan diverifikasi', 'Admin memeriksa bukti bayar, lalu pesananmu diproses.'],
            ] as [$no, $title, $text])
                <div class="border-t-2 border-sky pt-3.5">
                    <b class="text-[32px] font-extrabold text-brand">{{ $no }}</b>
                    <strong class="mb-1 mt-2 block text-sm">{{ $title }}</strong>
                    <p class="text-[13px] leading-relaxed text-ink-2">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="wrap py-12">
    <div class="relative flex flex-wrap items-center justify-between gap-4 overflow-hidden rounded-3xl bg-[linear-gradient(120deg,#0F2573,#1E3FA3_60%,#6C92F0)] px-6 py-10 text-white sm:px-12">
        <div class="absolute -right-14 -top-20 h-[280px] w-[280px] rounded-full bg-[radial-gradient(circle,rgba(255,255,255,.25),rgba(255,255,255,0)_70%)]"></div>
        <h2 class="relative text-[32px] font-extrabold leading-tight tracking-[-.03em]">Siap tampil <span class="text-[#BFD0FF]">bangga</span>?</h2>
        <a href="{{ route('catalog') }}" class="btn relative h-10 border-white px-5">Mulai belanja →</a>
    </div>
</section>
@endsection