<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Brawchandise</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-sans text-ink antialiased">
@php
    $item = 'flex h-9 items-center justify-between rounded-full px-3 text-[13px] font-semibold transition';
    $on = 'bg-brand text-white';
    $off = 'text-ink-2 hover:bg-soft hover:text-brand';
@endphp
<div class="flex min-h-screen">
    <aside class="sticky top-0 flex h-screen w-[220px] flex-none flex-col justify-between border-r border-line bg-white px-3.5 py-5">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="block px-3 pb-5 text-lg font-extrabold tracking-tight text-brand">Brawchandise</a>
            <div class="px-3 pb-2 text-[11px] tracking-[.08em] text-muted">MENU</div>
            <nav class="flex flex-col gap-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ $item }} {{ request()->routeIs('admin.dashboard') ? $on : $off }}">Dashboard</a>

                <a href="{{ route('admin.categories.index') }}"
   class="{{ $item }} {{ request()->routeIs('admin.categories.*') ? $on : $off }}">Kategori</a>

                <a href="{{ route('admin.products.index') }}"
                   class="{{ $item }} {{ request()->routeIs('admin.products.*') ? $on : $off }}">Produk</a>

                <a href="{{ route('admin.orders.index') }}"
   class="{{ $item }} {{ request()->routeIs('admin.orders.*') ? $on : $off }}">Pesanan</a>
   <a href="{{ route('admin.customers.index') }}"
   class="{{ $item }} {{ request()->routeIs('admin.customers.*') ? $on : $off }}">Pelanggan</a>
   <a href="{{ route('admin.shipping.index') }}"
   class="{{ $item }} {{ request()->routeIs('admin.shipping.*') ? $on : $off }}">Ongkir</a>
            </nav>
        </div>

        <div class="px-3">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-brand text-[13px] font-bold text-white">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div class="min-w-0 text-xs">
                    <strong class="block truncate">{{ auth()->user()->name }}</strong>
                    <div class="text-muted">Admin</div>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="mt-3 text-xs font-semibold text-muted transition hover:text-brand">Keluar</button>
                <a href="{{ route('admin.password.edit') }}" class="mt-3 block text-xs font-semibold text-muted transition hover:text-brand">Ubah password</a>
            </form>

        </div>
    </aside>

    <main class="min-w-0 flex-1 p-8">
        @if (session('success'))
            <div role="status" class="mb-5 rounded-xl border border-sky bg-soft px-3.5 py-2.5 text-[13px] font-semibold text-brand">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-[13px] font-semibold text-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>