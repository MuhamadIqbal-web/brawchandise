<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') — @endif Brawchandise</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<script>
    (function () {
        function setOpen(open) {
            const btn = document.getElementById('menu-btn');
            const panel = document.getElementById('menu-panel');
            if (!btn || !panel) return;

            panel.classList.toggle('hidden', !open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');

            const iconOpen = btn.querySelector('[data-open]');
            const iconClose = btn.querySelector('[data-close]');
            if (iconOpen) iconOpen.classList.toggle('hidden', open);
            if (iconClose) iconClose.classList.toggle('hidden', !open);
        }

        // Satu pendengar untuk seluruh halaman, jadi tidak bergantung kapan tombol dibuat
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('#menu-btn');
            if (btn) {
                const panel = document.getElementById('menu-panel');
                setOpen(panel ? panel.classList.contains('hidden') : false);
                return;
            }

            // Klik di luar panel menutupnya
            const panel = document.getElementById('menu-panel');
            if (panel && !panel.classList.contains('hidden') && !e.target.closest('#menu-panel')) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });

        window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) {
            if (e.matches) setOpen(false);
        });
    })();
</script>
<body class="bg-white font-sans text-ink antialiased">
@php
    // Struktur keranjang di session (dipakai penuh di Tahap 4): [key => ['qty' => n, ...]]
    $cartCount = collect(session('cart', []))->sum('qty');
@endphp

<header class="sticky top-0 z-40 border-b border-[#E8EBF5] bg-white/90 backdrop-blur-md">
    <div class="wrap flex h-[60px] items-center justify-between gap-3">

        {{-- Kiri: hamburger (mobile) + logo --}}
        <div class="flex min-w-0 items-center gap-2">
            <button type="button" id="menu-btn" aria-controls="menu-panel" aria-expanded="false" aria-label="Buka menu"
                    class="flex h-9 w-9 flex-none items-center justify-center rounded-full border border-field text-brand lg:hidden">
                <svg data-open width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg data-close class="hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <a href="{{ route('home') }}" class="truncate text-xl font-extrabold tracking-tight text-brand">Brawchandise</a>
        </div>

        {{-- Tengah: menu (desktop) --}}
        <nav class="hidden gap-1 lg:flex">
            <a href="{{ route('catalog') }}"
               class="nav-link {{ request()->routeIs('catalog') ? 'bg-soft text-brand' : '' }}">Katalog</a>
            <a href="{{ route('home') }}#kategori" class="nav-link">Kategori</a>
            <a href="{{ route('track.create') }}"
               class="nav-link {{ request()->routeIs('track.*') ? 'bg-soft text-brand' : '' }}">Lacak Pesanan</a>
        </nav>

        {{-- Kanan: cari + akun (desktop) + keranjang --}}
        <div class="flex items-center gap-2">
            <form action="{{ route('catalog') }}" method="GET"
                  class="hidden h-9 w-[220px] items-center rounded-full border border-transparent bg-tint pl-3.5 pr-[3px] focus-within:border-brand lg:flex xl:w-[280px]">
                <label for="nav-q" class="sr-only">Cari merchandise</label>
                <input id="nav-q" name="q" value="{{ request('q') }}" placeholder="Cari topi, kaos, hoodie..."
                       class="min-w-0 flex-1 bg-transparent text-[13px] outline-none">
                <button class="flex h-[30px] w-[30px] items-center justify-center rounded-full bg-brand text-white" aria-label="Cari">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                </button>
            </form>

            @auth
                <a href="{{ route('account.index') }}" title="Akun saya"
                   class="hidden h-9 items-center gap-2 rounded-full border border-field pl-1 pr-3 text-[13px] font-semibold transition hover:border-brand lg:flex">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand text-xs font-bold text-white">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="max-w-[90px] truncate">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn hidden lg:inline-flex">Masuk</a>
            @endauth

            <a href="{{ route('cart.index') }}" class="btn btn-primary" aria-label="Keranjang">
                <svg class="sm:hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 7h12l-1 12H7L6 7z"/><path d="M9 7a3 3 0 016 0"/></svg>
                <span class="hidden sm:inline">Keranjang</span>
                <span id="cart-badge" class="inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-[9px] bg-white px-1 text-[11px] text-brand">{{ $cartCount }}</span>
            </a>
        </div>
    </div>

    {{-- Panel menu (mobile) --}}
    <div id="menu-panel"
         class="absolute inset-x-0 top-full hidden max-h-[calc(100vh-60px)] overflow-y-auto border-b border-line bg-white shadow-[0_14px_30px_rgba(15,37,115,.12)] lg:hidden">
        <div class="wrap flex flex-col gap-1 py-4">
            <form action="{{ route('catalog') }}" method="GET"
                  class="mb-2 flex h-11 items-center rounded-full border border-transparent bg-tint pl-4 pr-1 focus-within:border-brand">
                <label for="menu-q" class="sr-only">Cari merchandise</label>
                <input id="menu-q" name="q" value="{{ request('q') }}" placeholder="Cari topi, kaos, hoodie..."
                       class="min-w-0 flex-1 bg-transparent text-[14px] outline-none">
                <button class="flex h-9 w-9 items-center justify-center rounded-full bg-brand text-white" aria-label="Cari">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                </button>
            </form>

            @php
                $m = 'flex h-11 items-center rounded-xl px-3 text-[15px] font-semibold transition hover:bg-soft hover:text-brand';
            @endphp
            <a href="{{ route('catalog') }}" class="{{ $m }} {{ request()->routeIs('catalog') ? 'bg-soft text-brand' : '' }}">Katalog</a>
            <a href="{{ route('home') }}#kategori" class="{{ $m }}">Kategori</a>
            <a href="{{ route('track.create') }}" class="{{ $m }} {{ request()->routeIs('track.*') ? 'bg-soft text-brand' : '' }}">Lacak Pesanan</a>
            <a href="{{ route('pages.show', 'faq') }}" class="{{ $m }}">FAQ</a>
            <a href="{{ route('pages.show', 'tentang') }}" class="{{ $m }}">Tentang kami</a>

            <div class="my-2 border-t border-line"></div>

            @auth
                <a href="{{ route('account.index') }}" class="{{ $m }}">Akun saya ({{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }})</a>
                <a href="{{ route('account.orders') }}" class="{{ $m }}">Riwayat pesanan</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="{{ $m }} w-full text-left text-danger">Keluar</button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="btn h-11 justify-center">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary h-11 justify-center">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</header>

@if (session('success') || session('error'))
    <div class="wrap pt-4">
        @if (session('success'))
            <div role="status" class="rounded-xl border border-sky bg-soft px-3.5 py-2.5 text-[13px] font-semibold text-brand">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-[13px] font-semibold text-danger">{{ session('error') }}</div>
        @endif
    </div>
@endif

@yield('content')

<footer class="mt-16 bg-brand text-white">
    <div class="wrap grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">

        {{-- Brand --}}
        <div>
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight">Brawchandise</a>
            <p class="mt-3 max-w-xs text-[13px] leading-relaxed text-white/75">
                Merchandise resmi untuk civitas Universitas Brawijaya. Kaos, hoodie, tumbler, dan banyak lagi,
                dibuat untuk dipakai dengan bangga.
            </p>
            <div class="mt-4 flex gap-2">
                <a href="https://wa.me/{{ config('shop.contact.whatsapp') }}" target="_blank" rel="noopener"
                   class="flex h-9 items-center rounded-full border border-white/30 px-4 text-xs font-semibold transition hover:bg-white hover:text-brand">
                    WhatsApp
                </a>
                <a href="https://instagram.com/{{ config('shop.contact.instagram') }}" target="_blank" rel="noopener"
                   class="flex h-9 items-center rounded-full border border-white/30 px-4 text-xs font-semibold transition hover:bg-white hover:text-brand">
                    Instagram
                </a>
            </div>
        </div>

        {{-- Belanja --}}
        <div>
            <div class="text-[11px] font-semibold tracking-[.08em] text-white/60">BELANJA</div>
            <ul class="mt-3.5 flex flex-col gap-2.5 text-[13px]">
                <li><a class="text-white/85 transition hover:text-white" href="{{ route('catalog') }}">Katalog</a></li>
                <li><a class="text-white/85 transition hover:text-white" href="{{ route('cart.index') }}">Keranjang</a></li>
                <li><a class="text-white/85 transition hover:text-white" href="{{ route('track.create') }}">Lacak Pesanan</a></li>
            </ul>
        </div>

        {{-- Akun --}}
        <div>
            <div class="text-[11px] font-semibold tracking-[.08em] text-white/60">AKUN</div>
            <ul class="mt-3.5 flex flex-col gap-2.5 text-[13px]">
                @auth
                    <li><a class="text-white/85 transition hover:text-white" href="{{ route('account.index') }}">Akun saya</a></li>
                    <li><a class="text-white/85 transition hover:text-white" href="{{ route('account.orders') }}">Riwayat pesanan</a></li>
                @else
                    <li><a class="text-white/85 transition hover:text-white" href="{{ route('login') }}">Masuk</a></li>
                    <li><a class="text-white/85 transition hover:text-white" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>

        {{-- Kontak --}}
        <div>
            <div class="text-[11px] font-semibold tracking-[.08em] text-white/60">HUBUNGI KAMI</div>
            <ul class="mt-3.5 flex flex-col gap-2.5 text-[13px] text-white/85">
                <li>
                    <a class="transition hover:text-white" target="_blank" rel="noopener"
                       href="https://wa.me/{{ config('shop.contact.whatsapp') }}">
                        +{{ config('shop.contact.whatsapp') }}
                    </a>
                </li>
                <li>
                    <a class="transition hover:text-white" href="mailto:{{ config('shop.contact.email') }}">
                        {{ config('shop.contact.email') }}
                    </a>
                </li>
                <li class="leading-relaxed">{{ config('shop.contact.address') }}</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="wrap flex flex-col items-center justify-between gap-2 py-5 text-xs text-white/60 sm:flex-row">
            <span>© {{ date('Y') }} Brawchandise. Seluruh hak cipta dilindungi.</span>
            <nav class="flex flex-wrap justify-center gap-x-5 gap-y-1">
    <a class="transition hover:text-white" href="{{ route('pages.show', 'tentang') }}">Tentang</a>
    <a class="transition hover:text-white" href="{{ route('pages.show', 'faq') }}">FAQ</a>
    <a class="transition hover:text-white" href="{{ route('pages.show', 'syarat-ketentuan') }}">Syarat &amp; Ketentuan</a>
    <a class="transition hover:text-white" href="{{ route('pages.show', 'kebijakan-privasi') }}">Kebijakan Privasi</a>
</nav>
        </div>
    </div>
</footer>
</body>
</html>