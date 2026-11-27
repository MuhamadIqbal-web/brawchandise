@extends('layouts.store')
@section('title', 'Akun Saya')

@section('content')
<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> / <span class="text-ink">Akun</span>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-3">
        <h1 class="text-[34px] font-extrabold leading-[1.1] tracking-[-.03em] sm:text-[44px]">
            Halo, <span class="bg-[linear-gradient(transparent_62%,#C7D3F5_62%)] text-brand">{{ \Illuminate\Support\Str::before($user->name, ' ') }}.</span>
        </h1>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm">Keluar</button>
        </form>
    </div>

    @include('store.account._tabs')

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[380px_1fr]">
        {{-- Profil --}}
        <form action="{{ route('account.update') }}" method="POST"
              class="flex flex-col gap-4 rounded-[20px] border border-line bg-white p-6 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-extrabold tracking-[-.02em]">Data profil</h2>
            <a href="{{ route('account.password.edit') }}" class="text-[13px] font-semibold text-brand underline">Ubah password</a>

            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" class="input @error('name') input-error @enderror">
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" value="{{ $user->email }}" disabled class="input bg-tint text-muted">
            </div>
            <div class="field">
                <label for="phone">Nomor WhatsApp</label>
                <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="input @error('phone') input-error @enderror">
                @error('phone') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <button class="btn btn-primary">Simpan profil</button>
        </form>

        {{-- Ringkasan & pesanan terbaru --}}
        <div class="flex flex-col gap-4">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($stats as $label => $value)
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <div class="text-xs text-muted">{{ $label }}</div>
                        <div class="mt-1 text-[28px] font-extrabold text-brand">{{ $value }}</div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold tracking-[-.02em]">Pesanan terbaru</h2>
                <a href="{{ route('account.orders') }}" class="text-[13px] font-semibold text-brand">Lihat semua →</a>
            </div>

            @forelse ($recent as $order)
                <x-order-card :order="$order" />
            @empty
                <div class="rounded-2xl border border-line bg-surface px-6 py-12 text-center">
                    <p class="font-semibold">Belum ada pesanan.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary mt-4">Mulai belanja →</a>
                </div>
            @endforelse
        </div>
    </div>
</main>
@endsection